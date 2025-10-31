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
use PhpOffice\PhpSpreadsheet\Shared\Date as ExcelDate;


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

        $headers = array_filter(
            array_map('trim', $sheet[1]),
            function ($header) {
                return $header !== '';
            }
        );
        
        $contentRegister = ContentRegister::select('header_details')
            ->whereIn('page_name', [
                'personal-details',
                'contact-details',
                'address-details',
                'bank-details',
                'identity-information',
                'job-details'
            ])
            ->where('is_active', 1)
            ->get();
        
        if ($contentRegister->isEmpty()) {
            return back()->with('error', 'Content register not found or inactive.');
        }
        
        // Collect all keys from all header_details
        $allKeys = [];
        
        foreach ($contentRegister as $register) {
            $decoded = json_decode($register->header_details, true);
            if (is_array($decoded)) {
                $allKeys = array_merge($allKeys, array_keys($decoded));
            }
        }
        
        // Remove duplicates and reindex
        $databaseHeaders = array_unique($allKeys);

        // Check for differences
        $missingInExcel = array_diff($databaseHeaders, $headers); // Expected but not found in Excel
        $extraInExcel = array_diff($headers, $databaseHeaders);   // Found in Excel but not expected
        
        if (!empty($missingInExcel) || !empty($extraInExcel)) {
            $message = 'Excel headers do not match expected format.';
        
            if (!empty($missingInExcel)) {
                $message .= ' Missing headers in Excel: ' . implode(', ', $missingInExcel) . '.';
            }
        
            if (!empty($extraInExcel)) {
                $message .= ' Unexpected headers in Excel: ' . implode(', ', $extraInExcel) . '.';
            }
        
            return back()->with('error', $message);
        }
        
        $missingEmployees = [];
        $formattedData = [];

        foreach (array_slice($sheet, 2) as $row) {
            $row = array_map(function ($value) {
                return trim((string) $value);
            }, array_slice($row, 0, count($headers)));

            if (!array_filter($row)) continue;

            $formattedData[] = array_combine($headers, $row);
        }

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

            function insertOrUpdateFiltered($tableName, $data, $where)
            {
                $filteredData = array_filter($data, fn($v) => !is_null($v) && $v !== '');
                if (empty($filteredData)) return;

                $exists = DB::table($tableName)->where($where)->exists();

                if ($exists) {
                    DB::table($tableName)->where($where)->update($filteredData);
                } else {
                    DB::table($tableName)->insert(array_merge($filteredData, $where));
                }
            }


        foreach ($formattedData as $rowData) {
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

            $bankAccount = $rowData['BANK_ACCOUNT_NUMBER'] ?? null;
            $aadhaarNumber = $rowData['AADHAAR_CARD_NUMBER'] ?? null;
            $panNumber = $rowData['PAN_CARD_NUMBER'] ?? null;
            
            $emp_personal_id = DB::table('emp_company_table')
                ->where('employee_id', $employeeId)
                ->value('employee_personal_id');

        
            // Query the database while excluding the current employee's record (using emp_personal_id)
            $existingRecords = [
                
            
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
            $exists = $emp_personal_id && DB::table('employee_personal_details')->where('emp_per_id', $emp_personal_id)->exists();

            $emp_personal_details += ['updated_at' => now()];

            $emp_personal_id = $exists
                ? (DB::table('employee_personal_details')->where('emp_per_id', $emp_personal_id)
                    ->update(array_filter($emp_personal_details, fn($v) => !is_null($v) && $v !== ''))) ? $emp_personal_id : null
                : DB::table('employee_personal_details')->insertGetId($emp_personal_details + ['created_at' => now()]);

            if (!$emp_personal_id) {
                $combinedResults[] = ['EMPLOYEE_ID' => $employeeId, 'status' => 'Failed to save personal details'];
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


             insertOrUpdateFiltered('emp_contact_info', $emp_contact_table, ['emp_personal_details_id' => $emp_personal_id]);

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
            
                        // Filter out null or empty string values
            insertOrUpdateFiltered('address_details', $emp_address_table, ['emp_personal_details_id' => $emp_personal_id]);

            
            $emp_bank_table = cleanData([
                'emp_personal_details_id' => $emp_personal_id,
                'bank_name' => $rowData['BANK_NAME'] ?? null,
                'account_holder_name' => $rowData['ACCOUNT_HOLDER_NAME'] ?? null,
                'bank_account_number' => $rowData['BANK_ACCOUNT_NUMBER'] ?? null,
                'ifsc_code' => $rowData['IFSC_CODE'] ?? null,
            ]);
            
            insertOrUpdateFiltered('bank_detail', $emp_bank_table, ['emp_personal_details_id' => $emp_personal_id]);


            $emp_identity_table = cleanData([
                'emp_personal_details_id' => $emp_personal_id,
                'aadhaar_card_number' => $rowData['AADHAAR_CARD_NUMBER'] ?? null,
                'pan_card_number' => $rowData['PAN_CARD_NUMBER'] ?? null,
            ]);
            
                    // Filter out null or empty string values
            insertOrUpdateFiltered('identity_information', $emp_identity_table, ['emp_personal_details_id' => $emp_personal_id]);

        // --- Company ---
        $emp_company_table = cleanData([
            'employee_id' => $employeeId,
            'employee_personal_id' => $emp_personal_id,
            'branch_code' => $rowData['BRANCH_CODE'],
            'company_id' => $companyId,
            'company_entity_id' => $entityId,
            'company_branch_id' => $branchId,
        ]);
        insertOrUpdateFiltered('emp_company_table', $emp_company_table, [
            'employee_id' => $employeeId,
            'employee_personal_id' => $emp_personal_id
        ]);
        // Step 2: Insert into emp_company_table
        $emp_company_table = cleanData([
            'employee_id' => $employeeId,
            'employee_personal_id' => $emp_personal_id,
            'branch_code' => $rowData['BRANCH_CODE'],
            'company_id' => $companyId,
            'company_entity_id' => $entityId,
            'company_branch_id' => $branchId,
        ]);
       // Filter out null or empty string values
            $filteredCompany = array_filter($emp_company_table, function ($value) {
                return !is_null($value) && $value !== '';
            });

            if ($employeeId && $emp_personal_id) {
                // Update only non-empty fields
                if (!empty($filteredCompany)) {
                    DB::table('emp_company_table')
                        ->where('employee_id', $employeeId)
                        ->where('employee_personal_id', $emp_personal_id)
                        ->update($filteredCompany);
                }
            } else {
                // Insert new record if not found
                DB::table('emp_company_table')->insert($filteredCompany);
            }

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
        insertOrUpdateFiltered('emp_jobs_dept_detail', $emp_jobs_dept_detail, ['emp_comapny_job_id' => $SavedDataCompany]);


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

        insertOrUpdateFiltered('emp_work_location', $emp_work_location, ['emp_comapny_job_id' => $SavedDataCompany]);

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
    
        // Extract headers (Assuming second row contains headers)
        $headers = array_filter(array_map('trim', $sheet[1]), function ($header) {
            return $header !== '';
        });
    
        // Fetch expected headers from ContentRegister
        $contentRegister = ContentRegister::select('header_details')
            ->where('page_name', 'employee-education-details')
            ->where('is_active', 1)
            ->first();
    
        if (!$contentRegister) {
            return back()->with('error', 'Content register not found or inactive.');
        }
    
        $decoded = json_decode($contentRegister->header_details, true);
        $databaseHeaders = array_keys($decoded['education_details'] ?? []);
    
        if (array_diff($databaseHeaders, $headers) || array_diff($headers, $databaseHeaders)) {
            return back()->with('error', 'Excel headers do not match expected format.');
        }
    
        // Uncomment if you want to inspect matched headers
        // dd($databaseHeaders);
    
        $missingEmployees = [];
        $formattedData = [];
    
        // Process data rows (starting from row 3)
        foreach (array_slice($sheet, 2) as $row) {
            $row = array_map(function ($value) {
                return trim((string) $value);
            }, array_slice($row, 0, count($headers)));
    
            if (!array_filter($row)) continue;
    
            $formattedData[] = array_combine($headers, $row);
        }
    
        foreach ($formattedData as $row) {
            $rowData = array_combine($headers, $row);
            $employeeId = $rowData['EMPLOYEE_ID'] ?? null;
    
            $employeeRecord = DB::table('emp_company_table')
                ->where('employee_id', $employeeId)
                ->where('company_branch_id', $branchId)
                ->first();
    
            if (!$employeeRecord) {
                $missingEmployees[] = $employeeId;
                continue;
            }
    
            // Fetch emp_personal_id
            $emp_personal_id = $employeeRecord->employee_personal_id;
    
            // Convert DEGREE_JOINING_DATE
            $degreeJoiningDate = null;
            if (!empty($rowData['DEGREE_JOINING_DATE'])) {
                $dateVal = $rowData['DEGREE_JOINING_DATE'];
                if (is_numeric($dateVal)) {
                    $degreeJoiningDate = \PhpOffice\PhpSpreadsheet\Shared\Date::excelToDateTimeObject($dateVal)->format('Y-m-d');
                } else {
                    try {
                        $degreeJoiningDate = Carbon::parse($dateVal)->format('Y-m-d');
                    } catch (\Exception $e) {
                        $degreeJoiningDate = null;
                    }
                }
            }
    
            // Convert DEGREE_ENDING_DATE
            $degreeEndingDate = null;
            if (!empty($rowData['DEGREE_ENDING_DATE'])) {
                $dateVal = $rowData['DEGREE_ENDING_DATE'];
                if (is_numeric($dateVal)) {
                    $degreeEndingDate = \PhpOffice\PhpSpreadsheet\Shared\Date::excelToDateTimeObject($dateVal)->format('Y-m-d');
                } else {
                    try {
                        $degreeEndingDate = Carbon::parse($dateVal)->format('Y-m-d');
                    } catch (\Exception $e) {
                        $degreeEndingDate = null;
                    }
                }
            }
                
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

            // Use insertOrUpdateFiltered helper
            // Assuming combination of employee_personal_id + degree_name + college_name is unique
            $uniqueWhere = [
                'employee_personal_id' => $emp_personal_id,
                'degree_name' => $rowData['DEGREE'],
                'college_name' => $rowData['COLLEGE'],
            ];

            insertOrUpdateFiltered('emp_education_details', $educationData, $uniqueWhere);

        }
    
        if (!empty($missingEmployees)) {
            return back()->with('error', 'Employee ID(s) ' . implode(', ', $missingEmployees) . ' not found in the selected branch.');
        }
    
        if (!empty($educationData)) {
            return redirect()->route('view-employee')->with('success', 'Employee Education details saved successfully!');
        }
    
        return redirect()->route('view-employee')->with('error', 'Employee Education details save failed.');
    }
    
    
    public function uploadEmployeeExperience(Request $request)
    {
        $data['companies'] = $this->CompanyHierarchyController->getCompanyHierarchy();
    
        $request->validate([
            'file' => 'required|mimes:csv,xlsx,xls|max:2048',
            'companyName' => 'required',
            'entityName' => 'required',
            'branchName' => 'required',
        ]);
    
        $companyId = $request->input('companyName');
        $entityId = $request->input('entityName');
        $branchId = $request->input('branchName');
    
        if (!$request->hasFile('file')) {
            return back()->with('error', 'No file selected.');
        }
    
        $file = $request->file('file');
        $fileName = $file->getClientOriginalName();
        $filePath = $file->storeAs('uploads', $fileName, 'public');
    
        $rows = Excel::toArray([], $file);
        $sheet = $rows[0] ?? [];
    
        if (count($sheet) < 2) {
            return back()->with('error', 'The file must contain a header row and at least one data row.');
        }
    
        $headers = array_filter(array_map('trim', $sheet[1]), function ($header) {
            return $header !== '';
        });
    
        $contentRegister = ContentRegister::select('header_details')
            ->where('page_name', 'employee-experience-details')
            ->where('is_active', 1)
            ->first();
    
        if (!$contentRegister) {
            return back()->with('error', 'Content register not found or inactive.');
        }
    
        $decoded = json_decode($contentRegister->header_details, true);
        $databaseHeaders = array_keys($decoded['experience_details'] ?? []);
    
        if (array_diff($databaseHeaders, $headers) || array_diff($headers, $databaseHeaders)) {
            return back()->with('error', 'Excel headers do not match expected format.');
        }
    
        $missingEmployees = [];
        $formattedData = [];
    
        foreach (array_slice($sheet, 2) as $row) {
            $row = array_map(function ($value) {
                return trim((string) $value);
            }, array_slice($row, 0, count($headers)));
    
            if (!array_filter($row)) continue;
    
            $formattedData[] = array_combine($headers, $row);
        }
    
        foreach ($formattedData as $rowData) {
            $employeeId = $rowData['EMPLOYEE_ID'] ?? null;
    
            $employeeRecord = DB::table('emp_company_table')
                ->where('employee_id', $employeeId)
                ->where('company_branch_id', $branchId)
                ->first();
    
            if (!$employeeRecord) {
                $missingEmployees[] = $employeeId;
                continue;
            }
    
            $emp_personal_id = $employeeRecord->employee_personal_id;
    
            $expStateId = DB::table('states')->where('state_name', $rowData['STATE'])->value('id');
            $expCityId = DB::table('cityes')
                ->where('city_name', $rowData['CITY'])
                ->orWhere(function ($query) use ($rowData) {
                    $query->whereNotNull('alternate_city_name')
                          ->where('alternate_city_name', $rowData['CITY']);
                })
                ->value('id');
    
            // Convert DATE_OF_JOINING
            $JoiningDate = null;
            if (!empty($rowData['DATE_OF_JOINING'])) {
                $dateVal = $rowData['DATE_OF_JOINING'];
                if (is_numeric($dateVal)) {
                    $JoiningDate = ExcelDate::excelToDateTimeObject($dateVal)->format('Y-m-d');
                } else {
                    try {
                        $JoiningDate = Carbon::parse($dateVal)->format('Y-m-d');
                    } catch (\Exception $e) {
                        $JoiningDate = null;
                    }
                }
            }
    
            // Convert DATE_OF_RELIEVING
            $relievingDate = null;
            if (!empty($rowData['DATE_OF_RELIEVING'])) {
                $dateVal = $rowData['DATE_OF_RELIEVING'];
                if (is_numeric($dateVal)) {
                    $relievingDate = ExcelDate::excelToDateTimeObject($dateVal)->format('Y-m-d');
                } else {
                    try {
                        $relievingDate = Carbon::parse($dateVal)->format('Y-m-d');
                    } catch (\Exception $e) {
                        $relievingDate = null;
                    }
                }
            }
    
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

            // Use the combination of unique columns for the where condition
            $uniqueWhere = [
                'employee_personal_id' => $emp_personal_id,
                'company_name' => $rowData['COMPANY_NAME'],
                'job_title' => $rowData['JOB_TITLE'],
            ];

            insertOrUpdateFiltered('emp_experience_details', $emp_experience_table, $uniqueWhere);

        }
    
        if (!empty($missingEmployees)) {
            return back()->with('error', 'Employee ID(s) ' . implode(', ', $missingEmployees) . ' not found in the selected branch.');
        }
    
        if ($emp_experience_table) {
            return redirect()->route('view-employee')->with('success', 'Employee Experience details saved successfully!');
        }
    
        return redirect()->route('view-employee')->with('error', 'Employee Experience details saved successfully!');
    }

                
        function insertOrUpdateFiltered($tableName, $data, $where)
        {
            // Filter out null or empty values
            $filteredData = array_filter($data, fn($v) => !is_null($v) && $v !== '');

            if (empty($filteredData)) return;

            // Check if record exists
            $exists = DB::table($tableName)->where($where)->exists();

            if ($exists) {
                DB::table($tableName)->where($where)->update($filteredData);
            } else {
                DB::table($tableName)->insert(array_merge($filteredData, $where));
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




