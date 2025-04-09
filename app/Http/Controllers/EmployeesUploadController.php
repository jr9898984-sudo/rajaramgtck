<?php

namespace App\Http\Controllers;
use Maatwebsite\Excel\Facades\Excel;
use Illuminate\Http\Request;
use App\Exports\PersonalandJobSampleExcel;
use Illuminate\Support\Facades\DB;
use App\Models\ContentRegister;
use Carbon\Carbon;
use App\Exports\MismatchedEmployeeExport;
use Illuminate\Support\Facades\Log;
use App\Exports\EmployeeEducationSampleExcel;
use App\Exports\EmployeeExperienceSampleExcel;
use PhpOffice\PhpSpreadsheet\Shared\Date;

class EmployeesUploadController extends Controller
{
    protected $CompanyHierarchyController;

    public function __construct(CompanyHierarchyController $CompanyHierarchyController)
    {
        $this->CompanyHierarchyController = $CompanyHierarchyController;
    }

    public function uploadEmployeeFile(Request $request)
{
    $data['companies'] = $this->CompanyHierarchyController->getCompanyHierarchy();

    // Validate the request
    $request->validate([
        'file' => 'required|mimes:csv,xlsx,xls|max:2048',
        'companySelect' => 'required',
        'entitySelect' => 'required',
        'branchSelect' => 'required',
    ]);

    // Extract company, entity, and branch from the form
    $companyId = $request->input('companySelect');
    $entityId = $request->input('entitySelect');
    $branchId = $request->input('branchSelect');
    // Check if the file is uploaded
    if (!$request->hasFile('file')) {
        return back()->with('error', 'No file selected.');
    }

    // Get the uploaded file and its details
    $file = $request->file('file');
    $fileName = $file->getClientOriginalName();

    // Store the uploaded file
    $filePath = $file->storeAs('uploads', $fileName, 'public');
    $fullPath = storage_path('app/public/uploads/' . $fileName);

    // Load the Excel file into an array
    $rows = Excel::toArray([], $file);
    $sheet = $rows[0] ?? []; // Assuming a single sheet

    // Validate sheet content
    if (count($sheet) < 2) {
        return back()->with('error', 'The file must contain a header row and at least one data row.');
    }

        // Extract headers (First row of Excel)
        $headers = array_map('strtoupper', array_map('trim', $sheet[1]));

        // Fetch all active ContentRegister entries for employee form sections
        $databaseHeaders = [];

        $contentRegisters = ContentRegister::where('is_active', '1')
            ->whereIn('page_name', [
                'personal-details',
                'contact-details',
                'address-details',
                'bank-details',
                'identity-information',
                'job-details'
            ])
            ->get();

        if ($contentRegisters->isEmpty()) {
            return back()->with('error', 'No active content register sections found for employee details.');
        }

        // Loop through each section and merge keys
        foreach ($contentRegisters as $register) {
            if (!empty($register->header_details)) {
                $sectionData = json_decode($register->header_details, true);

                if ($sectionData && is_array($sectionData)) {
                    $databaseHeaders = array_merge($databaseHeaders, array_keys($sectionData));
                }
            }
        }

        // Convert to uppercase to match Excel headers
        $databaseHeaders = array_map('strtoupper', array_map('trim', $databaseHeaders));


    // Convert database headers to uppercase and remove duplicates
    $databaseHeaders = array_unique(array_map('strtoupper', $databaseHeaders));

    if (empty($databaseHeaders)) {
        return back()->with('error', 'No headers found in the content register.');
    }

    // Validate headers
    $missingHeaders = array_diff($databaseHeaders, $headers);
    $extraHeaders = array_diff($headers, $databaseHeaders);
    if (!empty($missingHeaders)) {
        return back()->with('error', 'Missing headers in Excel file: ' . implode(', ', $missingHeaders));
    }

    if (!empty($extraHeaders)) {
        return back()->with('error', 'Unexpected headers in Excel file: ' . implode(', ', $extraHeaders));
    }

$duplicateEmployeeIds = []; // To track duplicate employee IDs in the file
$combinedResults = []; // Store duplicate results for the Excel file

try {
    function cleanData($data) {
        return array_map(function ($value) {
            return ($value === '' || $value === '-') ? null : $value;
        }, $data);
    }

    function convertToDate($dateValue) {
        if (empty($dateValue)) {
            return null; // If null or empty, return null
        }
    
        if (is_numeric($dateValue)) {
            // Convert from Excel serial number
            return Carbon::parse(\PhpOffice\PhpSpreadsheet\Shared\Date::excelToDateTimeObject($dateValue))->format('Y-m-d');
        } elseif (is_string($dateValue)) {
            if (Carbon::hasFormat($dateValue, 'd-m-Y')) {
                // Convert from DD-MM-YYYY format
                return Carbon::createFromFormat('d-m-Y', $dateValue)->format('Y-m-d');
            } elseif (Carbon::hasFormat($dateValue, 'Y-m-d')) {
                // Already in correct format, return as is
                return $dateValue;
            }
        }
    
        return null; // Handle invalid values
    }
    function formatShiftTime($time) {
        if (!empty($time)) {
            return is_numeric($time) 
                ? Date::excelToDateTimeObject($time)->format('H:i:s') 
                : Carbon::parse($time)->format('H:i:s');
        }
        return null;
    }
    foreach (array_slice($sheet, 2) as $row) {
        $rowData = array_combine($headers, $row); // Combine headers with row data
        $employeeId = $rowData['EMPLOYEE_ID'] ?? null;

        if (!$employeeId) {
            return redirect()->back()->with('error', 'Employee ID is missing in the Excel file.');
        }

        // Fetch branch prefix for validation
        $branchPrefix = DB::table('company_branch')
            ->where('branch_entity_id', $branchId)
            ->value('branch_prefix');
        
        // Step 1: Validate BRANCH_CODE first
        if (!isset($rowData['BRANCH_CODE']) || strpos($rowData['BRANCH_CODE'], $branchPrefix) !== 0) {
            return back()->with('error', 'Branch code not matching this Branch.');
        }

        // Step 3: Check for unique fields while excluding current employee (if updating)
        $duplicateErrors = [];

        $officialEmail = $rowData['OFFICIAL_EMAIL_ID'] ?? null;
        $bankAccount = $rowData['BANK_ACCOUNT_NUMBER'] ?? null;
        $aadhaarNumber = $rowData['AADHAAR_CARD_NUMBER'] ?? null;
        $panNumber = $rowData['PAN_CARD_NUMBER'] ?? null;
        
        $emp_personal_id = DB::table('emp_company_table')
            ->where('employee_id', $employeeId)
            ->value('employee_personal_id');
    
        // Query the database while excluding the current employee's record (using emp_personal_id)
        $existingRecords = [
            'official_email' => $officialEmail ? DB::table('emp_contact_info')
                ->where('official_email', $officialEmail)
                ->where('emp_personal_details_id', '!=', $emp_personal_id) // Exclude current record
                ->exists() : false,
        
            'bank_account_number' => $bankAccount ? DB::table('bank_detail')
                ->where('bank_account_number', $bankAccount)
                ->where('emp_personal_details_id', '!=', $emp_personal_id) // Exclude current record
                ->exists() : false,
        
            'aadhaar_card_number' => $aadhaarNumber ? DB::table('identity_information')
                ->where('aadhaar_card_number', $aadhaarNumber)
                ->where('emp_personal_details_id', '!=', $emp_personal_id) // Exclude current record
                ->exists() : false,
        
            'pan_card_number' => $panNumber ? DB::table('identity_information')
                ->where('pan_card_number', $panNumber)
                ->where('emp_personal_details_id', '!=', $emp_personal_id) // Exclude current record
                ->exists() : false,
        ];
        
        // Add errors dynamically based on existence
        if ($existingRecords['official_email']) {
            $duplicateErrors[] = "Official Email '{$officialEmail}' is already in use.";
        }
        if ($existingRecords['bank_account_number']) {
            $duplicateErrors[] = "Bank Account Number '{$bankAccount}' is already assigned to another employee.";
        }
        if ($existingRecords['aadhaar_card_number']) {
            $duplicateErrors[] = "Aadhaar Card Number '{$aadhaarNumber}' is already linked to another employee.";
        }
        if ($existingRecords['pan_card_number']) {
            $duplicateErrors[] = "PAN Card Number '{$panNumber}' is already linked to another employee.";
        }
        
        // Step 4: If any duplicates are found, store the error and skip insertion
        if (!empty($duplicateErrors)) {
            $combinedResults[] = [
                'EMPLOYEE_ID' => $employeeId, // Use emp_personal_id instead
                'status' => implode(" ", $duplicateErrors)
            ];
            continue;
        }

        // If employee does not exist, insert new personal details
        $dob = convertToDate($rowData['DATE_OF_BIRTH'] ?? null);

        $emp_personal_details = cleanData([
            'title' => $rowData['TITLE'],
            'first_name' => $rowData['FIRST_NAME'],
            'middle_name' => $rowData['MIDDLE_NAME'] ?? null,
            'last_name' => $rowData['LAST_NAME'],
            'date_of_birth' => $dob,
            'gender' => $rowData['GENDER'],
            'father_name' => $rowData['FATHER_NAME'],
            'mother_name' => $rowData['MOTHER_NAME'],
            'nationality' => $rowData['NATIONALITY'],
            'physical_handicapped' => $rowData['PHYSICAL_HANDICAPPED'],
            'religion' => $rowData['RELIGION'],
            'marital_status' => $rowData['MARITAL_STATUS'],
            'spouse_name' => $rowData['SPOUSE_NAME'],
            'blood_group' => $rowData['BLOOD_GROUP'],
        ]);

        if ($emp_personal_id) {
            // Employee exists, update personal details
            DB::table('employee_personal_details')
                ->where('emp_per_id', $emp_personal_id) // Ensure correct primary key column
                ->update($emp_personal_details);
        } else {
            // Employee does not exist, insert new record
            $emp_personal_id = DB::table('employee_personal_details')->insertGetId($emp_personal_details);
        }

        // Change 'emp_per_id' to the actual primary key column name
        if (!$emp_personal_id) {
            $combinedResults[] = ['EMPLOYEE_ID' => $employeeId, 'status' => 'Failed to insert personal details'];
            continue;
        }
        $emp_contact_table = cleanData([
            'emp_personal_details_id' => $emp_personal_id,
            'mobile_number' => strval($rowData['MOBILE_NUMBER']),
            'alternate_mobile_number' => !empty($rowData['ALTERNATE_MOBILE_NUMBER']) ? strval($rowData['ALTERNATE_MOBILE_NUMBER']) : null,
            'official_email' => $rowData['OFFICIAL_EMAIL_ID'],
            'personal_email' => $rowData['PERSONAL_EMAIL_ID'],
            'work_phone_number' => strval($rowData['WORK_PHONE_NUMBER']),
        ]);
        
            DB::table('emp_contact_info')->updateOrInsert(
                ['emp_personal_details_id' => $emp_personal_id],
                $emp_contact_table
            );
        
        
            $currentStateId = DB::table('states')->where('state_name', $rowData['CURRENT_STATE'])->value('id');
            $currentCityId = DB::table('cityes')->where('city_name', $rowData['CURRENT_CITY'])
            ->orWhere(function ($query) use ($rowData) {
                $query->whereNotNull('alternate_city_name')
                      ->where('alternate_city_name', $rowData['CURRENT_CITY']);
            })->value('id');
            $permanentStateId = DB::table('states')->where('state_name', $rowData['PERMANENT_STATE'])->value('id');
            $permanentCityId = DB::table('cityes')->where('city_name', $rowData['PERMANENT_CITY'])
                ->orWhere(function ($query) use ($rowData) {
                    $query->whereNotNull('alternate_city_name')
                          ->where('alternate_city_name', $rowData['CURRENT_CITY']);
                })->value('id');
            $emp_address_table = cleanData([
                'emp_personal_details_id' => $emp_personal_id,
                'current_address_line1' => $rowData['CURRENT_ADDRESS'],
                'current_country' => $rowData['CURRENT_COUNTRY'],
                'current_zip_code' => $rowData['CURRENT_PINCODE'],
                'current_state' => $currentStateId,
                'current_city' => $currentCityId,
                'permanent_address_line1' => $rowData['PERMANENT_ADDRESS'],
                'permanent_country' => $rowData['PERMANENT_COUNTRY'],
                'permanent_zip_code' => $rowData['PERMANENT_PINCODE'],
                'permanent_state' => $permanentStateId,
                'permanent_city' => $permanentCityId,
            ]);
            
        DB::table('address_details')->updateOrInsert(
            ['emp_personal_details_id' => $emp_personal_id],
            $emp_address_table
        );
        
            $emp_bank_table = cleanData([
                'emp_personal_details_id' => $emp_personal_id,
                'bank_name' => $rowData['BANK_NAME'] ?? null,
                'account_holder_name' => $rowData['ACCOUNT_HOLDER_NAME'] ?? null,
                'bank_account_number' => $rowData['BANK_ACCOUNT_NUMBER'] ?? null,
                'ifsc_code' => $rowData['IFSC_CODE'] ?? null,
            ]);
            
            DB::table('bank_detail')->updateOrInsert(
                ['emp_personal_details_id' => $emp_personal_id],
                $emp_bank_table
            );
            $emp_identity_table = cleanData([
                'emp_personal_details_id' => $emp_personal_id,
                'aadhaar_card_number' => $rowData['AADHAAR_CARD_NUMBER'] ?? null,
                'pan_card_number' => $rowData['PAN_CARD_NUMBER'] ?? null,
            ]);
            
            DB::table('identity_information')->updateOrInsert(
                ['emp_personal_details_id' => $emp_personal_id],
                $emp_identity_table
            );
        
        // Step 2: Insert into emp_company_table
        $emp_company_table = cleanData([
            'employee_id' => $employeeId,
            'employee_personal_id' => $emp_personal_id,
            'branch_code' => $rowData['BRANCH_CODE'],
            'company_id' => $companyId,
            'company_entity_id' => $entityId,
            'company_branch_id' => $branchId,
        ]);
        DB::table('emp_company_table')->updateOrInsert(
            ['employee_id' => $employeeId,'employee_personal_id' => $emp_personal_id],
            $emp_company_table
        );
        $SavedDataCompany = DB::table('emp_company_table')
            ->where('employee_id', $employeeId)
            ->value('emp_comapny_job_id');

        $departmentId = DB::table('department')
        ->where('department_name', $rowData['DEPARTMENT'])
        ->value('department_id'); // Replace 'name' and 'id' with your actual column names in the departments table

        $designationId = DB::table('designation')
        ->where('designation_name', $rowData['DESIGNATION'])
        ->value('designation_id');


        $shiftStartTime = null;
        $shiftEndTime = null;

        $shiftStartTime = formatShiftTime($rowData['SHIFT_START_TIME'] ?? null);
        $shiftEndTime = formatShiftTime($rowData['SHIFT_END_TIME'] ?? null);
        $entityJoiningDate = convertToDate($rowData['ENTITY_DATE_OF_JOINING'] ?? null);
        $groupJoiningDate = convertToDate($rowData['GROUP_DATE_OF_JOINING'] ?? null);
        $positionStartDate = convertToDate($rowData['POSITION_START_DATE'] ?? null);
        $positionEndDate = convertToDate($rowData['POSITION_END_DATE'] ?? null);
        // Step 3: Insert or update job and department-related data
        $emp_jobs_dept_detail = cleanData([
            'emp_comapny_job_id' => $SavedDataCompany,
            'employee_personal_id' => $emp_personal_id,
            'department' => $departmentId,
            'grade' => $rowData['GRADE'],
            'band' => $rowData['BAND'],
            'designation' => $designationId,
            'business_unit' => $rowData['BUSINESS_UNIT'],
            'reporting_manager_name' => $rowData['REPORTING_MANAGER_NAME'],
            'employment_type' => $rowData['EMPLOYMENT_TYPE'],
            'entity_date_of_joining' => $entityJoiningDate,
            'group_date_of_joining' => $groupJoiningDate,
            'position_start_date' => $positionStartDate,
            'position_end_date' => $positionEndDate,
            'shift_start_time' => $shiftStartTime,
            'shift_end_time' => $shiftEndTime,
            'total_break_hours' => $rowData['TOTAL_BREAK_HOURS'],
        ]);
        // Update or insert job and department data
        DB::table('emp_jobs_dept_detail')->updateOrInsert(
            ['emp_comapny_job_id' => $SavedDataCompany],
            $emp_jobs_dept_detail
        );

        // Step 4: Insert or update emp_work_location
        $workingStateId = DB::table('states')->where('state_name', $rowData['WORKING_STATE'])->value('id');
        $workingCityId = DB::table('cityes')->where('city_name', $rowData['WORKING_CITY'])
        ->orWhere(function ($query) use ($rowData) {
            $query->whereNotNull('alternate_city_name')
                  ->where('alternate_city_name', $rowData['WORKING_CITY']);
        })
        ->value('id');
        $workingZoneId = DB::table('zones')->where('zone_name', $rowData['WORKING_ZONE'])->value('id');

        $statutoryStateId = DB::table('states')
        ->where('state_name', $rowData['STATUTORY_STATE'])
        ->value('id'); // Replace 'name' and 'id' with the actual column names in your states table

        $statutoryCityId = DB::table('cityes')
        ->where('city_name', $rowData['STATUTORY_CITY'])
        ->orWhere(function ($query) use ($rowData) {
            $query->whereNotNull('alternate_city_name')
                  ->where('alternate_city_name', $rowData['STATUTORY_CITY']);
        })
        ->value('id'); // Replace 'name' and 'id' with the actual column names in your cities table

        $statutoryZoneId = DB::table('zones')
        ->where('zone_name', $rowData['STATUTORY_ZONE'])
        ->value('id');
        // Step 4: Insert or update work location data
        $emp_work_location = cleanData([
            'emp_comapny_job_id' => $SavedDataCompany,
            'employee_personal_id' => $emp_personal_id,
            'working_location_code' => $rowData['WORKING_LOCATION_CODE'],
            'working_location_name' => $rowData['WORKING_LOCATION_NAME'],
            'working_state' => $workingStateId,
            'working_city' => $workingCityId ,
            'working_zone' => $workingZoneId,
            'statutory_location_code' => $rowData['STATUTORY_LOCATION_CODE'],
            'statutory_location_name' => $rowData['STATUTORY_LOCATION_NAME'],
            'statutory_state' => $statutoryStateId,
            'statutory_city' => $statutoryCityId ,
            'statutory_zone' => $statutoryZoneId,
            'statutory_zone' => $statutoryZoneId,
        ]);

        // Update or insert work location data
        DB::table('emp_work_location')->updateOrInsert(
            ['emp_comapny_job_id' => $SavedDataCompany],
            $emp_work_location
        );

    }

    // Flash error message if duplicates exist
    if (!empty($combinedResults)) {
        session()->flash('error', 'Duplicate employee IDs found. Please check the report.');
    }
    if (!empty($combinedResults)) {
        $export = new MismatchedEmployeeExport($combinedResults);
        return Excel::download($export, 'duplicate_employees.xlsx');
    }

    // Redirect with success message if no duplicates exist
    return redirect()->route('view-employee')
    ->with('success', 'Employee Details saved successfully!');

    } catch (\Exception $e) {
        Log::error('Error during processing: ' . $e->getMessage());
        return redirect()->back()->withErrors(['error' => 'An unexpected error occurred. Please try again later.']);
    }
}

         public function PersonalandJobSampleExcel()
    {
        return Excel::download(new PersonalandJobSampleExcel, 'sample_Personal_Job_format.xlsx');
    }

    public function uploadEmployeeEducation(Request $request)
    {
        $data['companies'] = $this->CompanyHierarchyController->getCompanyHierarchy();
    
        // Validate the request
        $request->validate([
            'file' => 'required|mimes:csv,xlsx,xls|max:2048',
            'companyNames' => 'required',
            'entityNames' => 'required',
            'branchNames' => 'required',
        ]);
        // Extract company, entity, and branch from the form
        $companyId = $request->input('companyNames');
        $entityId = $request->input('entityNames');
        $branchId = $request->input('branchNames');
    
        // Check if the file is uploaded
        if (!$request->hasFile('file')) {
            return back()->with('error', 'No file selected.');
        }
    
        // Get the uploaded file
        $file = $request->file('file');
        $fileName = $file->getClientOriginalName();
    
        // Store the uploaded file
        $filePath = $file->storeAs('uploads', $fileName, 'public');
    
        // Load the Excel file into an array
        $rows = Excel::toArray([], $file);
        $sheet = $rows[0] ?? []; // Assuming a single sheet
    
        // Validate sheet content
        if (count($sheet) < 2) {
            return back()->with('error', 'The file must contain a header row and at least one data row.');
        }
    
        // Extract headers (First row)
        $headers = array_map('strtoupper', array_map('trim', $sheet[1])); // Convert to uppercase
    
        // Fetch the expected headers from ContentRegister
        $databaseHeaders = [];
        $contentRegister = ContentRegister::where('page_name', 'employee-education-details')
            ->where('is_active', '1')
            ->first();
    
        if (!$contentRegister) {
            return back()->with('error', 'Content register not found or inactive for the page "employee-details".');
        }
    
        if (!empty($contentRegister->header_details)) {
            $data = json_decode($contentRegister->header_details, true);
            if ($data) {
                foreach ($data as $entry) {
                    foreach ($entry as $section => $values) {
                        if (is_array($values)) {
                            $databaseHeaders = array_merge($databaseHeaders, array_keys($values));
                        }
                    }
                }
            }
        }
    
        // Convert database headers to uppercase and remove duplicates
        $databaseHeaders = array_unique(array_map('strtoupper', $databaseHeaders));
        if (empty($databaseHeaders)) {
            return back()->with('error', 'No headers found in the content register.');
        }
    
        // Validate headers
        $missingHeaders = array_diff($databaseHeaders, $headers);  
        $extraHeaders = array_diff($headers, $databaseHeaders);
        if (!empty($missingHeaders)) {
            return back()->with('error', 'Missing headers in Excel file: ' . implode(', ', $missingHeaders));
        }
        if (!empty($extraHeaders)) {
            return back()->with('error', 'Unexpected headers in Excel file: ' . implode(', ', $extraHeaders));
        }
    
        $errors = [];

        try {
            $missingEmployees = [];
            function convertToDate($dateValue) {
                if (empty($dateValue)) {
                    return null; // If null or empty, return null
                }
            
                if (is_numeric($dateValue)) {
                    // Convert from Excel serial number
                    return Carbon::parse(\PhpOffice\PhpSpreadsheet\Shared\Date::excelToDateTimeObject($dateValue))->format('Y-m-d');
                } elseif (is_string($dateValue)) {
                    if (Carbon::hasFormat($dateValue, 'd-m-Y')) {
                        // Convert from DD-MM-YYYY format
                        return Carbon::createFromFormat('d-m-Y', $dateValue)->format('Y-m-d');
                    } elseif (Carbon::hasFormat($dateValue, 'Y-m-d')) {
                        // Already in correct format, return as is
                        return $dateValue;
                    }
                }
            
                return null; // Handle invalid values
            }

            foreach (array_slice($sheet, 2) as $row) {
                $rowData = array_combine($headers, $row); // Combine headers with row data
                $employeeId = $rowData['EMPLOYEE_ID'] ?? null;

                $employeeRecord = DB::table('emp_company_table')
                    ->where('employee_id', $employeeId)
                    ->where('company_branch_id', $branchId) // Ensure employee belongs to the selected branch
                    ->first();

                if (!$employeeRecord) {
                    $missingEmployees[] = $employeeId;
                    continue;
                }

                // Fetch emp_personal_id from emp_company_table
                $emp_personal_id = $employeeRecord->employee_personal_id;
                
                $degreeJoiningDate = convertToDate($rowData['DEGREE_JOINING_DATE'] ?? null);
                $degreeEndingDate = convertToDate($rowData['DEGREE_ENDING_DATE'] ?? null);
                
                // Prepare education details array
                $educationData = [
                    'employee_personal_id' => $emp_personal_id,
                    'degree_name' => $rowData['DEGREE'],
                    'college_name' => $rowData['COLLEGE'],
                    'branch_name' => $rowData['BRANCH'],
                    'degree_joining_date' => $degreeJoiningDate,
                    'degree_ending_date' => $degreeEndingDate,
                    'degree_status' => $rowData['DEGREE_STATUS'],
                    'cgpa' => $rowData['CGPA'],
                ];
                // Insert or update the data
                DB::table('emp_education_details')->insert($educationData);
            }

            // Handle errors after processing all rows
            if (!empty($missingEmployees)) {
                return back()->with('error', 'Employee ID(s) ' . implode(', ', $missingEmployees) . ' not found in the selected branch.');
            }

            return redirect()->route('view-employee')
                ->with('success', 'Employee education details saved successfully!');

        } catch (\Exception $e) {
            return back()->with('error', 'An error occurred while processing the file: ' . $e->getMessage());
        }
    }

    public function uploadEmployeeExperience(Request $request)
    {
        $data['companies'] = $this->CompanyHierarchyController->getCompanyHierarchy();
    
        // Validate the request
        $request->validate([
            'file' => 'required|mimes:csv,xlsx,xls|max:2048',
            'companyName' => 'required',
            'entityName' => 'required',
            'branchName' => 'required',
        ]);
    
        // Extract company, entity, and branch from the form
        $companyId = $request->input('companyName');
        $entityId = $request->input('entityName');
        $branchId = $request->input('branchName');
    
        // Check if the file is uploaded
        if (!$request->hasFile('file')) {
            return back()->with('error', 'No file selected.');
        }
    
        // Get the uploaded file
        $file = $request->file('file');
        $fileName = $file->getClientOriginalName();
    
        // Store the uploaded file
        $filePath = $file->storeAs('uploads', $fileName, 'public');
    
        // Load the Excel file into an array
        $rows = Excel::toArray([], $file);
        $sheet = $rows[0] ?? []; // Assuming a single sheet
    
        // Validate sheet content
        if (count($sheet) < 2) {
            return back()->with('error', 'The file must contain a header row and at least one data row.');
        }
    
        // Extract headers (First row)
        $headers = array_map('strtoupper', array_map('trim', $sheet[1])); // Convert to uppercase
    
        // Fetch the expected headers from ContentRegister
        $databaseHeaders = [];
        $contentRegister = ContentRegister::where('page_name', 'employee-experience-details')
            ->where('is_active', '1')
            ->first();
        if (!$contentRegister) {
            return back()->with('error', 'Content register not found or inactive for the page "employee-details".');
        }
    
        if (!empty($contentRegister->header_details)) {
            $data = json_decode($contentRegister->header_details, true);
            if ($data) {
                foreach ($data as $entry) {
                    foreach ($entry as $section => $values) {
                        if (is_array($values)) {
                            $databaseHeaders = array_merge($databaseHeaders, array_keys($values));
                        }
                    }
                }
            }
        }
    
        // Convert database headers to uppercase and remove duplicates
        $databaseHeaders = array_unique(array_map('strtoupper', $databaseHeaders));
        if (empty($databaseHeaders)) {
            return back()->with('error', 'No headers found in the content register.');
        }
    
        // Validate headers
        $missingHeaders = array_diff($databaseHeaders, $headers);  
        $extraHeaders = array_diff($headers, $databaseHeaders);
        if (!empty($missingHeaders)) {
            return back()->with('error', 'Missing headers in Excel file: ' . implode(', ', $missingHeaders));
        }
        if (!empty($extraHeaders)) {
            return back()->with('error', 'Unexpected headers in Excel file: ' . implode(', ', $extraHeaders));
        }
    
        $errors = [];
    
        try {
            $missingEmployees = [];

            function convertToDate($dateValue) {
                if (empty($dateValue)) {
                    return null; // If null or empty, return null
                }
            
                if (is_numeric($dateValue)) {
                    // Convert from Excel serial number
                    return Carbon::parse(\PhpOffice\PhpSpreadsheet\Shared\Date::excelToDateTimeObject($dateValue))->format('Y-m-d');
                } elseif (is_string($dateValue)) {
                    if (Carbon::hasFormat($dateValue, 'd-m-Y')) {
                        // Convert from DD-MM-YYYY format
                        return Carbon::createFromFormat('d-m-Y', $dateValue)->format('Y-m-d');
                    } elseif (Carbon::hasFormat($dateValue, 'Y-m-d')) {
                        // Already in correct format, return as is
                        return $dateValue;
                    }
                }
            
                return null; // Handle invalid values
            }
        foreach (array_slice($sheet, 2) as $row) {
            $rowData = array_combine($headers, $row); // Combine headers with row data
            $employeeId = $rowData['EMPLOYEE_ID'] ?? null;

            $employeeRecord = DB::table('emp_company_table')
                ->where('employee_id', $employeeId)
                ->where('company_branch_id', $branchId) // Ensure employee belongs to the selected branch
                ->first();

            if (!$employeeRecord) {
                $missingEmployees[] = $employeeId;
                continue;
            }

            // Fetch emp_personal_id from emp_company_table
            $emp_personal_id = $employeeRecord->employee_personal_id;

            $expStateId = DB::table('states')->where('state_name', $rowData['STATE'])->value('id');
            $expCityId = DB::table('cityes')
                ->where('city_name', $rowData['CITY'])
                ->orWhere(function ($query) use ($rowData) {
                    $query->whereNotNull('alternate_city_name')
                          ->where('alternate_city_name', $rowData['CITY']);
                })
                ->value('id');

            $JoiningDate = convertToDate($rowData['DATE_OF_JOINING'] ?? null);
            $relievingDate = convertToDate($rowData['DATE_OF_RELIEVING'] ?? null);

            $emp_experience_table = [
                'employee_personal_id' => $emp_personal_id,
                'company_name' => $rowData['COMPANY_NAME'],
                'job_title' => $rowData['JOB_TITLE'],
                'date_of_joining' => $JoiningDate,
                'date_of_relieving' => $relievingDate,
                'pincode' => $rowData['PINCODE'],
                'state_id' => $expStateId,
                'city_id' => $expCityId,
            ];
            DB::table('emp_experience_details')->insert($emp_experience_table);
        }

            // Handle errors after processing all rows
            if (!empty($missingEmployees)) {
                return back()->with('error', 'Employee ID(s) ' . implode(', ', $missingEmployees) . ' not found in the selected branch.');
            }

            return redirect()->route('view-employee')
                ->with('success', 'Employee Experience details saved successfully!');

        } catch (\Exception $e) {
            return back()->with('error', 'An error occurred while processing the file: ' . $e->getMessage());
        }
    }

    public function educationSampleExcel()
    {
        return Excel::download(new EmployeeEducationSampleExcel, 'sample_employee_education_format.xlsx');
    }
    
    public function experienceSampleExcel()
    {
        return Excel::download(new EmployeeExperienceSampleExcel, 'sample_employee_experience_format.xlsx');
    }
}




