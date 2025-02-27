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

    // Extract headers (First row)
    $headers = array_map('strtoupper', array_map('trim', $sheet[1])); // Convert to uppercase

    // Fetch the expected headers from ContentRegister
    $databaseHeaders = [];
    $contentRegister = ContentRegister::where('page_name', 'employee-details')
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

$duplicateEmployeeIds = []; // To track duplicate employee IDs in the file
$combinedResults = []; // Store duplicate results for the Excel file
$duplicateErrors = [];

try {
    foreach (array_slice($sheet, 2) as $row) {
        $rowData = array_combine($headers, $row); // Combine headers with row data
        $employeeId = $rowData['EMPLOYEE_ID'] ?? null;
        // Check for missing required fields
        $requiredFields = [
            'EMPLOYEE_ID','DESIGNATION',
            'EMPLOYMENT_TYPE', 'WORKING_STATE', 'WORKING_CITY', 'WORKING_ZONE',
            'STATUTORY_LOCATION_NAME',
            'STATUTORY_STATE', 'STATUTORY_CITY', 'STATUTORY_ZONE',
            'TITLE', 'FIRST_NAME', 'LAST_NAME', 'DATE_OF_BIRTH',
            'GENDER', 'NATIONALITY',
            'PHYSICAL_HANDICAPPED', 'RELIGION','OFFICIAL_EMAIL_ID'
        ];

        $missingFields = array_filter($requiredFields, function ($field) use ($rowData) {
            return !isset($rowData[$field]) || trim($rowData[$field]) === '';
        });

        if (!empty($missingFields)) {
            return redirect()->back()->withErrors([
                'error' => 'Missing required fields: ' . implode(', ', $missingFields)
            ]);
        }

        // Check for duplicates within the file
        if (in_array($employeeId, $duplicateEmployeeIds)) {
            $combinedResults[] = ['EMPLOYEE_ID' => $employeeId, 'status' => 'Duplicate in file'];
            continue;
        }

        $duplicateEmployeeIds[] = $employeeId;

        $duplicateErrors = []; // Initialize error array

        // Fetch branch prefix for validation
        $branchPrefix = DB::table('company_branch')
            ->where('branch_entity_id', $branchId)
            ->value('branch_prefix');
        
        // Step 1: Validate BRANCH_CODE first
        if (!isset($rowData['BRANCH_CODE']) || strpos($rowData['BRANCH_CODE'], $branchPrefix) !== 0) {
            return back()->with('error', 'Branch code not matching this Branch.');
        }
        
        // Step 2: Check if Employee ID already exists
        $existingEmployee = DB::table('emp_company_table')
            ->where('employee_id', $employeeId)
            ->exists();
        
        if ($existingEmployee) {
            $combinedResults[] = [
                'EMPLOYEE_ID' => $employeeId,
                'status' => 'Duplicate Employee Found'
            ];
            continue;
        }
        
        // Step 3: Check for unique fields
        if (DB::table('emp_contact_info')->where('official_email', $rowData['OFFICIAL_EMAIL_ID'])->exists()) {
            $duplicateErrors[] = "Official Email '{$rowData['OFFICIAL_EMAIL_ID']}' is already in use.";
        }     
        if (DB::table('bank_detail')->where('bank_account_number', $rowData['BANK_ACCOUNT_NUMBER'])->exists()) {
            $duplicateErrors[] = "Bank Account Number '{$rowData['BANK_ACCOUNT_NUMBER']}' is already assigned to another employee.";
        }     
        if (DB::table('identity_information')->where('aadhaar_card_number', $rowData['AADHAAR_CARD_NUMBER'])->exists()) {
            $duplicateErrors[] = "Aadhaar Card Number '{$rowData['AADHAAR_CARD_NUMBER']}' is already linked to another employee.";
        }      
        if (DB::table('identity_information')->where('pan_card_number', $rowData['PAN_CARD_NUMBER'])->exists()) {
            $duplicateErrors[] = "PAN Card Number '{$rowData['PAN_CARD_NUMBER']}' is already linked to another employee.";
        }
        
        // Step 4: If any duplicates are found, store the error and skip insertion
        if (!empty($duplicateErrors)) {
            $combinedResults[] = [
                'EMPLOYEE_ID' => $employeeId,
                'status' => implode(" ", $duplicateErrors)
            ];
            continue;
        }
        
        // Step 1: Insert into employee_personal_details
        $emp_personal_details = [
            'title' => $rowData['TITLE'],
            'first_name' => $rowData['FIRST_NAME'],
            'middle_name' => $rowData['MIDDLE_NAME'] ?? null,
            'last_name' => $rowData['LAST_NAME'],
            'date_of_birth' => isset($rowData['DATE_OF_BIRTH'])
                ? Carbon::createFromFormat('Y-m-d', date('Y-m-d', strtotime('1899-12-30') + ($rowData['DATE_OF_BIRTH'] * 86400)))->format('Y-m-d')
                : null,
            'gender' => $rowData['GENDER'],
            'father_name' => $rowData['FATHER_NAME'],
            'mother_name' => $rowData['MOTHER_NAME'],
            'nationality' => $rowData['NATIONALITY'],
            'physical_handicapped' => $rowData['PHYSICAL_HANDICAPPED'],
            'religion' => $rowData['RELIGION'],
            'marital_status' => $rowData['MARITAL_STATUS'],
            'spouse_name' => $rowData['SPOUSE_NAME'],
            'blood_group' => $rowData['BLOOD_GROUP'],
        ];
        $emp_personal_id = DB::table('employee_personal_details')->insertGetId($emp_personal_details);

        if (!$emp_personal_id) {
            $combinedResults[] = ['EMPLOYEE_ID' => $employeeId, 'status' => 'Failed to insert personal details'];
            continue;
        }

        $emp_contact_table = [
            'emp_personal_details_id' => $emp_personal_id,
            'mobile_number' => strval($rowData['MOBILE_NUMBER']),
            'alternate_mobile_number' => !empty($rowData['ALTERNATE_MOBILE_NUMBER']) ? strval($rowData['ALTERNATE_MOBILE_NUMBER']) : null,
            'official_email' => $rowData['OFFICIAL_EMAIL_ID'],
            'personal_email' => $rowData['PERSONAL_EMAIL_ID'],
            'work_phone_number' => strval($rowData['WORK_PHONE_NUMBER']),
        ];
        
            DB::table('emp_contact_info')->insert($emp_contact_table);
        
        
        $currentStateId = DB::table('states')->where('state_name', $rowData['CURRENT_STATE'])->value('id');
        $currentCityId = DB::table('cityes')->where('city_name', $rowData['CURRENT_CITY'])->value('id');
        $permanentStateId = DB::table('states')->where('state_name', $rowData['PERMANENT_STATE'])->value('id');
        $permanentCityId = DB::table('cityes')->where('city_name', $rowData['PERMANENT_CITY'])->value('id');
        $emp_address_table = [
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
        ];
        DB::table('address_details')->insert($emp_address_table);
        
        $emp_bank_table = [
            'emp_personal_details_id' => $emp_personal_id,
            'bank_name' => $rowData['BANK_NAME'],
            'account_holder_name' => $rowData['ACCOUNT_HOLDER_NAME'],
            'bank_account_number' => $rowData['BANK_ACCOUNT_NUMBER'],
            'ifsc_code' => $rowData['IFSC_CODE'],
        ];
        DB::table('bank_detail')->insert($emp_bank_table);
        
        $emp_identity_table = [
            'emp_personal_details_id' => $emp_personal_id,
            'aadhaar_card_number' => $rowData['AADHAAR_CARD_NUMBER'],
            'pan_card_number' => $rowData['PAN_CARD_NUMBER'],
        ];
        
        DB::table('identity_information')->insert($emp_identity_table);
        // Step 2: Insert into emp_company_table
        $emp_company_table = [
            'employee_id' => $employeeId,
            'employee_personal_id' => $emp_personal_id,
            'branch_code' => $rowData['BRANCH_CODE'],
            'company_id' => $companyId,
            'company_entity_id' => $entityId,
            'company_branch_id' => $branchId,
        ];

        $SavedDataCompany = DB::table('emp_company_table')->insertGetId($emp_company_table);

        $departmentId = DB::table('department')
        ->where('department_name', $rowData['DEPARTMENT'])
        ->value('department_id'); // Replace 'name' and 'id' with your actual column names in the departments table

        $designationId = DB::table('designation')
        ->where('designation_name', $rowData['DESIGNATION'])
        ->value('designation_id');

        $shiftStartTime = Carbon::createFromTimestamp(($rowData['SHIFT_START_TIME'] - 25569) * 86400)->format('H:i:s');
        $shiftEndTime = Carbon::createFromTimestamp(($rowData['SHIFT_END_TIME'] - 25569) * 86400)->format('H:i:s');

        // Step 3: Insert or update job and department-related data
        $emp_jobs_dept_detail = [
            'emp_comapny_job_id' => $SavedDataCompany,
            'employee_personal_id' => $emp_personal_id,
            'department' => $departmentId,
            'grade' => $rowData['GRADE'],
            'band' => $rowData['BAND'],
            'designation' => $designationId,
            'business_unit' => $rowData['BUSINESS_UNIT'],
            'reporting_manager_name' => $rowData['REPORTING_MANAGER_NAME'],
            'employment_type' => $rowData['EMPLOYMENT_TYPE'],
            'entity_date_of_joining' => Carbon::createFromFormat('Y-m-d', date('Y-m-d', strtotime('1899-12-30') + ($rowData['ENTITY_DATE_OF_JOINING'] * 86400)))->format('Y-m-d'),
            'group_date_of_joining' => Carbon::createFromFormat('Y-m-d', date('Y-m-d', strtotime('1899-12-30') + ($rowData['GROUP_DATE_OF_JOINING'] * 86400)))->format('Y-m-d'),
           'position_start_date' => !empty($rowData['POSITION_START_DATE'])
            ? Carbon::createFromFormat('Y-m-d', date('Y-m-d', strtotime('1899-12-30') + ($rowData['POSITION_START_DATE'] * 86400)))->format('Y-m-d')
            : null,

            'position_end_date' => !empty($rowData['POSITION_END_DATE'])
                ? Carbon::createFromFormat('Y-m-d', date('Y-m-d', strtotime('1899-12-30') + ($rowData['POSITION_END_DATE'] * 86400)))->format('Y-m-d')
                : null,

            'shift_start_time' => $shiftStartTime,
            'shift_end_time' => $shiftEndTime,
            'total_break_hours' => $rowData['TOTAL_BREAK_HOURS'],
        ];

        // Update or insert job and department data
        DB::table('emp_jobs_dept_detail')->updateOrInsert(
            ['emp_comapny_job_id' => $SavedDataCompany],
            $emp_jobs_dept_detail
        );

        // Step 4: Insert or update emp_work_location
        $workingStateId = DB::table('states')->where('state_name', $rowData['WORKING_STATE'])->value('id');
        $workingCityId = DB::table('cityes')->where('city_name', $rowData['WORKING_CITY'])->value('id');
        $workingZoneId = DB::table('zones')->where('zone_name', $rowData['WORKING_ZONE'])->value('id');

        $workingStateId = DB::table('states')
        ->where('state_name', $rowData['WORKING_STATE'])
        ->value('id'); // Replace 'name' and 'id' with the actual column names in your states table

        $workingCityId = DB::table('cityes')
        ->where('city_name', $rowData['WORKING_CITY'])
        ->value('id'); // Replace 'name' and 'id' with the actual column names in your cities table

        $workingZoneId = DB::table('zones')
        ->where('zone_name', $rowData['WORKING_ZONE'])
        ->value('id');
        $statutoryStateId = DB::table('states')
        ->where('state_name', $rowData['STATUTORY_STATE'])
        ->value('id'); // Replace 'name' and 'id' with the actual column names in your states table

        $statutoryCityId = DB::table('cityes')
        ->where('city_name', $rowData['STATUTORY_CITY'])
        ->value('id'); // Replace 'name' and 'id' with the actual column names in your cities table

        $statutoryZoneId = DB::table('zones')
        ->where('zone_name', $rowData['STATUTORY_ZONE'])
        ->value('id');
        // Step 4: Insert or update work location data
        $emp_work_location = [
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
        ];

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
    ->with('success', 'Personal and Job Information saved successfully!');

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

                // Convert Excel numeric dates properly
                $degreeJoiningDate = $rowData['DEGREE_JOINING_DATE'] ?? null;
                $degreeEndingDate = $rowData['DEGREE_ENDING_DATE'] ?? null;

                function convertToDate($dateValue) {
                    if (is_numeric($dateValue)) {
                        // Convert from Excel serial number
                        return Carbon::parse(\PhpOffice\PhpSpreadsheet\Shared\Date::excelToDateTimeObject($dateValue))->format('Y-m-d');
                    } elseif (Carbon::hasFormat($dateValue, 'd-m-Y')) {
                        // Convert from DD-MM-YYYY format
                        return Carbon::createFromFormat('d-m-Y', $dateValue)->format('Y-m-d');
                    } elseif (Carbon::hasFormat($dateValue, 'Y-m-d')) {
                        // Already in correct format, return as is
                        return $dateValue;
                    }
                    return null; // Handle invalid or empty values
                }
                
                
                $degreeJoiningDate = convertToDate($degreeJoiningDate);
                $degreeEndingDate = convertToDate($degreeEndingDate);
                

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
                $expCityId = DB::table('cityes') ->where('city_name', $rowData['CITY'])
                ->orWhere(function ($query) use ($rowData) {
                    $query->whereNotNull('alternate_city_name')
                          ->where('alternate_city_name', $rowData['CITY']);
                })
                ->value('id');
                
                $JoiningDate = $rowData['DATE_OF_JOINING'] ?? null;
                $relievingDate = $rowData['DATE_OF_RELIEVING'] ?? null;
                function convertToDate($dateValue) {
                    if (is_numeric($dateValue)) {
                        // Convert from Excel serial number
                        return Carbon::parse(\PhpOffice\PhpSpreadsheet\Shared\Date::excelToDateTimeObject($dateValue))->format('Y-m');
                    } elseif (Carbon::hasFormat($dateValue, 'm-Y')) {
                        // Convert from DD-MM-YYYY format
                        return Carbon::createFromFormat('m-Y', $dateValue)->format('Y-m');
                    } elseif(preg_match('/^[A-Za-z]+\-\d{4}$/', $dateValue)) {
                        return Carbon::createFromFormat('F-Y', $dateValue)->format('Y-m');
                    }elseif (Carbon::hasFormat($dateValue, 'Y-m')) {
                        // Already in correct format, return as is
                        return $dateValue;
                    }
                    return null; // Handle invalid or empty values
                }
                $JoiningDate = convertToDate($JoiningDate);
                $relievingDate = convertToDate($relievingDate);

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




