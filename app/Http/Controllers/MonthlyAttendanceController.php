<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Models\AttendanceRegister;
use App\Models\ContentRegister;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Maatwebsite\Excel\Facades\Excel;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use App\Exports\MismatchedEmployeeExport;
use App\Exports\SampleEmployeeExport;


use PhpOffice\PhpSpreadsheet\Shared\Date;

class MonthlyAttendanceController extends Controller
{

    protected $CompanyHierarchyController;

    public function __construct(CompanyHierarchyController $CompanyHierarchyController)
    {
        $this->CompanyHierarchyController = $CompanyHierarchyController;
    }
    public function showUploadForm()
    {
        // Setting the page for the view
        $data['page'] = "AttendanceRegister.attendance_register_list";
    
        // Fetching company hierarchy data
        $data['companies'] = $this->CompanyHierarchyController->getCompanyHierarchy();
    
        // Fetching employee data from the database
        $employees = DB::table('attendance_register as ag')
            ->join('emp_company_table as ec', 'ag.employee_id', '=', 'ec.emp_comapny_job_id')
            ->join('company_branch as eb', 'ec.company_branch_id', '=', 'eb.branch_entity_id')
            ->join('states', 'eb.branch_state_id', '=', 'states.id')
            ->where('ag.is_active', 1)
            ->select(
                'ag.attendance_reg_id',
                'ag.emp_details',
                'ag.monthly_start_date',
                'ag.monthly_end_date',
                'ec.employee_id',
                'eb.branch_name',
                'eb.branch_prefix',
                'states.state_name'
            )
            ->get();

        // Iterate over the employees to decode 'emp_details' and add 'NO_OF_PAYABLE_DAYS'
        foreach ($employees as $employee) {
            // Decode the 'emp_details' JSON string if it exists
            $empDetails = isset($employee->emp_details) ? json_decode($employee->emp_details, true) : null;
    
            // Check if 'NO_OF_PAYABLE_DAYS' exists in the decoded data, else assign 'N/A'
            if ($empDetails && isset($empDetails['NO_OF_PAYABLE_DAYS'])) {
                $employee->NO_OF_PAYABLE_DAYS = is_array($empDetails['NO_OF_PAYABLE_DAYS']) 
                    ? $empDetails['NO_OF_PAYABLE_DAYS'] 
                    : $empDetails['NO_OF_PAYABLE_DAYS'];
            } else {
                $employee->NO_OF_PAYABLE_DAYS = 'N/A';
            }
        }
    
        // Pass the data to the view
        $data['attendance'] = $employees;

    
        // Include any additional popup files for the view
        $data['modelPopFiles'] = ['AttendanceRegister.attendance_register_upload_pop_up'];
    
        // Return the view with the populated data
        return view('admin-main-view')->with($data);
    }
    

    public function attendanceregisterdetails($attendanceRegId)
    {
       
    
        $attendanceDetails = DB::table('attendance_register')
        ->join('emp_company_table as ect', 'attendance_register.employee_id', '=', 'ect.emp_comapny_job_id') // Join with emp_company_table using alias 'ect'
        ->join('company_branch', 'ect.company_branch_id', '=', 'company_branch.branch_entity_id') // Join with company_branch
        ->join('employee_personal_details as ep', 'ect.employee_personal_id', '=', 'ep.emp_per_id') // Join with employee personal details to get the name fields
        ->leftJoin('emp_jobs_dept_detail as ejd', 'ejd.emp_comapny_job_id', '=', 'ect.emp_comapny_job_id') // Join with emp_jobs_dept_detail using alias 'ejd'
        ->leftJoin('designation', 'designation.designation_id', '=', 'ejd.designation') // Join with designation table based on emp_jobs_dept_detail
        ->where('attendance_register.attendance_reg_id', $attendanceRegId)  // Filter by attendance register ID
        ->where('attendance_register.is_active', 1)  // Ensure the record is active
        ->select(
            'attendance_register.attendance_reg_id',  
            'attendance_register.emp_details',        
            'ect.employee_id',                    
            'company_branch.branch_name',             // Branch name
            'designation.designation_name',           // Display the designation name
            DB::raw('CONCAT(COALESCE(ep.first_name, ""), " ", COALESCE(ep.middle_name, ""), " ", COALESCE(ep.last_name, "")) as full_name')  // Full name of employee
        )
        ->first(); // Retrieve the first matching record
    
 // Retrieve the first matching record
    
    
    
        // Check if attendance details are found
        if ($attendanceDetails) {
           
            // Prepare data for the view
            $data['userDetails'] = session('user_details');
            $data['attendanceDetails'] = $attendanceDetails;
            $data['empDetails'] = json_decode($attendanceDetails->emp_details); // Add decoded employee details to the data array
            // dd( $data['empDetails']);
            // Set the view page (this will be used to render the details view)
            $data['page'] = "AttendanceRegister.attendance_register_view_all";
           
            // Return the view with the attendance details
            return view('admin-main-view')->with($data);
        } else {
            // If no attendance details found, return an error message
            return redirect()->route('attendance.index')->with('error', 'Attendance record not found.');
        }
    }





    

    public function uploadAttendanceFile(Request $request)
{
    // Validate the form inputs
    $request->validate([
        'file' => 'required|mimes:csv,xlsx,xls|max:2048',
        'companySelect' => 'required',
        'entitySelect' => 'required',
        'branchSelect' => 'required',
        'date_range' => 'required'
    ]);

    // Extract the date range input
    $dateRange = $request->input('date_range');
    if (!$dateRange) {
        return back()->with('error', 'Date range is required.');
    }

    // Replace 'to' with ' - ' if 'to' is used as the separator
    $dateRange = str_replace(' to ', ' - ', $dateRange);

    // Split the date range into start and end dates
    $dateParts = explode(' - ', $dateRange);

    // Check if we have both start and end date
    if (count($dateParts) !== 2) {
        return back()->with('error', 'Invalid date range format. Please use the format "dd-mm-yyyy - dd-mm-yyyy".');
    }

    // Assign start and end dates
    [$starting_date, $ending_date] = $dateParts;

    // Clean the dates (remove extra spaces)
    $starting_date = trim($starting_date);
    $ending_date = trim($ending_date);

    try {
        $startDateCycle = Carbon::createFromFormat('Y-m-d', $starting_date)->format('d-m-Y');
        $endDateCycle = Carbon::createFromFormat('Y-m-d', $ending_date)->format('d-m-Y');
    } catch (\Exception $e) {
        return back()->with('error', 'Invalid date format. Please ensure the dates are in "dd-mm-yyyy" format.');
    }

    // Extract company, entity, and branch from the form
    $companyId = $request->input('companySelect');
    $entityId = $request->input('entitySelect');
    $branchId = $request->input('branchSelect');

    // Check if file is uploaded
    if (!$request->hasFile('file')) {
        return back()->with('error', 'No file selected.');
    }

    // Get the uploaded file and its details
    $file = $request->file('file');
    $fileName = $file->getClientOriginalName();
    $extension = pathinfo($fileName, PATHINFO_EXTENSION);

    // Handle file storage
    $filePath = $file->storeAs('uploads', $fileName, 'public');
    $fullPath = storage_path('app/public/uploads/' . $fileName);

    // Load the Excel file into an array
    $rows = Excel::toArray([], $fullPath);
    $sheet = $rows[0] ?? []; // Assuming single sheet

    // Validate sheet content
    if (count($sheet) < 2) {
        return back()->with('error', 'The file must contain a header row and at least one data row.');
    }

    // Extract headers
    $headers = array_map('trim', $sheet[0]);

    // Function to convert Excel numeric dates and categorize columns
    $convertAndCategorizeHeaders = function ($headers) {
        $dateColumns = [];
        $nonDateColumns = [];

        return array_map(function ($header) use (&$dateColumns, &$nonDateColumns) {
            if (is_numeric($header)) {
                // Convert Excel numeric date to a proper date format
                $header = Carbon::createFromFormat('Y-m-d', '1900-01-01')
                    ->addDays($header - 2) // Adjusting Excel's 1900 date offset
                    ->format('d-m-Y');
            }

            // Categorize as date or non-date column
            if (preg_match('/^\d{2}-\d{2}-\d{4}$/', $header)) {
                $dateColumns[] = $header;
            } else {
                $nonDateColumns[] = $header;
            }

            return $header;
        }, $headers);
    };

    // Convert and categorize uploaded file headers
    $convertedHeaders = $convertAndCategorizeHeaders($headers);

    // Extract date columns using updated regex for 'DD-MMM-YY'
    $dateColumnsExcel = array_filter($convertedHeaders, fn($header) => preg_match('/^\d{2}-\d{2}-\d{4}$/', $header));
    
    // Get non-date columns
    $nonDateColumnsExcel = array_diff($convertedHeaders, $dateColumnsExcel);
    
    $totalHeaders = array_merge($nonDateColumnsExcel,$dateColumnsExcel);

  
    $conetentregistevalues = [];

    $ContentRegister = ContentRegister::where('page_name', 'attendance-register')
        ->where('is_active', '1')
        ->first();
    
    if ($ContentRegister) {
        // Convert the model to an array and store the values
        foreach ($ContentRegister->toArray() as $key => $value) {
            $conetentregistevalues[] = $value; // Store the value
        }
    }
    
    $decodedContents = []; // Initialize an array to store decoded content

    // Loop through the values and process them with json_decode
    foreach ($conetentregistevalues as $content) {
        $decodedContent = json_decode($content, true); // Decode as an associative array
    
            $decodedContents[] = $decodedContent; // Append decoded content to the array
        
    }
    
    $decodedContentsValues = [];
    $decodedHeaders = [];
    
    foreach ($decodedContents[2][0] as $index => $value) {
        $decodedContentsValues[] = $value;
        $decodedHeaders[] = $index;
    }
    
    // Ensure that the decoded headers are not empty
    if (empty($decodedHeaders)) {
        return back()->with('error', 'No headers found in the sample file.');
    }
    
    // Process the headers using the convertAndCategorizeHeaders function
    $convertedSampleHeaders = $convertAndCategorizeHeaders($decodedHeaders);
    
    // Filter date columns by regex (assuming the date format is dd-mm-yyyy)
    $dateColumnsSampleExcel = array_filter($convertedSampleHeaders, fn($header) => preg_match('/^\d{2}-\d{2}-\d{4}$/', $header));
    

    // Get non-date columns by removing date columns from the headers
    $nonDateColumnsSampleExcel = array_diff($convertedSampleHeaders, $dateColumnsSampleExcel);


    // Check if the non-date columns match
    $mismatchedColumns = array_diff($nonDateColumnsExcel, $nonDateColumnsSampleExcel);
    
    if ($mismatchedColumns) {
        return back()->with('error', 'Invalid header format. Mismatched columns: ' . implode(', ', $mismatchedColumns));
    }
    
    
    

    $startDateExcel = reset($dateColumnsExcel);
    $endDateExcel = end($dateColumnsExcel);

    $dateCounts = array_count_values($dateColumnsExcel);

    // Filter out dates that occur more than once (duplicates)
    $duplicates = array_filter($dateCounts, function ($count) {
        return $count > 1;
    });
    
    // Get the duplicate dates (keys of the $duplicates array)
    $duplicateDates = array_keys($duplicates);

    if ($duplicateDates) {
        // Join the duplicate dates into a comma-separated string for display
        $duplicateDatesList = implode(', ', $duplicateDates);
    
        return back()->with('error', 'The provided Excel dates contain duplicates. Please recheck the uploaded file. Duplicate Dates: ' . $duplicateDatesList);
    }
    $startDateCycleNormalized = Carbon::parse($startDateCycle)->format('Y-m-d');
    $endDateCycleNormalized = Carbon::parse($endDateCycle)->format('Y-m-d');
    $startDateExcelNormalized = Carbon::parse($startDateExcel)->format('Y-m-d');
    $endDateExcelNormalized = Carbon::parse($endDateExcel)->format('Y-m-d');
    
    // Compare the normalized dates
    if ($startDateCycleNormalized !== $startDateExcelNormalized || $endDateCycleNormalized !== $endDateExcelNormalized) {
        return back()->with('error', 'Selected Dates Range do not match the Provided Excel dates. ( Cycle Dates: ' . $startDateCycle . ' - ' . $endDateCycle . ', Excel Dates: ' . $startDateExcel . ' - ' . $endDateExcel . ')');
    }
    $branchPrefixColumnIndex = array_search('BRANCH_CODE', $headers);

    if ($branchPrefixColumnIndex === false) {
        return back()->with('error', 'Branch Prefix column not found in Excel file.');
    }

    // Extract the branch prefix value from the first row of data
    $branchPrefixExcel = trim($sheet[1][$branchPrefixColumnIndex]);

    if (empty($branchPrefixExcel)) {
        return back()->with('error', 'Branch Prefix value is missing in Excel file.');
    }
    $validBranchPrefixes = DB::table('company_branch')
    ->where([
        ['branch_entity_id', $branchId]
    ])
    ->pluck('branch_prefix') // Get an array of branch prefixes
    ->toArray();
    // Check if the extracted prefix exists in the database
    if (!in_array($branchPrefixExcel, $validBranchPrefixes)) {
        return back()->with('error', 'Branch Code in Excel (' . $branchPrefixExcel . ') does not match for Selected Branch.');
    }

    

                // Fetch employee details from the database
        $employees = DB::table('emp_company_table as ec')
        ->join('employee_personal_details as ep', 'ec.employee_personal_id', '=', 'ep.emp_per_id')
        ->join('company_branch as cb', 'ec.company_branch_id', '=', 'cb.branch_entity_id')
        ->join('emp_jobs_dept_detail as ej', 'ec.employee_personal_id', '=', 'ej.employee_personal_id')
        ->join('emp_work_location as ewk', 'ec.employee_personal_id', '=', 'ewk.employee_personal_id')
        ->join('states as sta', 'ewk.working_state', '=', 'sta.id')
        ->join('cityes as city', 'ewk.working_city', '=', 'city.id')
        ->join('department as ed', 'ed.department_id', '=', 'ej.department')
        ->join('designation as des', 'des.designation_id', '=', 'ej.designation')
        ->where([
            ['ec.company_id', $companyId],
            ['ec.company_entity_id', $entityId],
            ['ec.company_branch_id', $branchId],
            ['cb.branch_prefix', $branchPrefixExcel],
        ])
        ->select(
            'ec.emp_comapny_job_id',
            'ec.employee_id',
            'ec.company_branch_id',
            'cb.branch_name',
            'ed.department_name',
            'sta.state_name',
            'city.city_name'
        )
        ->get()
        ->keyBy('employee_id');

        if ($employees->isEmpty()) {
        return back()->with('error', 'No employees found for Branch.');
        }       
        


        // Format data rows
        $formattedData = [];
        foreach (array_slice($sheet, 1) as $index => $row) {
            // Combine the headers with the row data
            $formattedRow = array_combine($headers, $row);

            // Unset the specified keys from each row
            unset($formattedRow['BRANCH_CODE']);
            unset($formattedRow['EMPLOYEE_ID']);
            unset($formattedRow['EMPLOYEE_NAME']);
            unset($formattedRow['ESI_NO']);
            unset($formattedRow['PF_NO']);
            unset($formattedRow['EAGES_fIXED_INCLUDING_VDA']);
            unset($formattedRow['ABSENT']);
            unset($formattedRow['LEAVES']);
            unset($formattedRow['PRESENT']);
            unset($formattedRow['HD']);
            unset($formattedRow['NO_OF_PAYABLE_DAYS']);
            unset($formattedRow['TOTAL_OT_HOURS_WORKED']);

            // Add the formatted row to the final formatted data array
            $formattedData[] = $formattedRow;
        }
        $combinedArrayValues = []; 
        $combinedArrayValues1 = []; 

        foreach ($formattedData as $key => $values) {
            // Format the date from the serial number
            $formattedDataValues = []; // Initialize for each date iteration
            
            // Loop through the values array to format dates and associate data
            foreach ($values as $keys => $value) {
                // Convert the serial number to a date
                $dateSerial = (int) $keys;
                $formattedDate = Carbon::createFromFormat('Y-m-d', '1900-01-01')
                    ->addDays($dateSerial - 2)
                    ->format('d-m-Y');
                    
                // Create a new associative array with the formatted date as the key
                $formattedDataValues[] = [$formattedDate => $value];
            }

            // Merge the arrays from this iteration into the combined array
            $combinedArrayValues = array_merge($combinedArrayValues, ...$formattedDataValues);
            array_push($combinedArrayValues1, $combinedArrayValues);
        }


        // Filter out null values from the first element of $combinedArrayValues1

        $filteredData = array_map(function ($array) {
            return array_filter($array, function ($value) {
                return $value !== null; // Remove entries with null values
            });
        }, $combinedArrayValues1);

        // Remove any empty arrays from the filtered data
        $filteredData = array_filter($filteredData, function ($array) {
            return !empty($array); // Keep only non-empty arrays
        });



           // Format data rows
           $formattedData = [];
           foreach (array_slice($sheet, 1) as $row) {

               $formattedData[] = array_combine($headers, $row);
           }

           $filteredDataformattedData = array_map(function ($array) {
            return array_filter($array, function ($value, $key) {
                return $value !== null && !is_numeric($key); // Remove entries with numeric keys (dates)
            }, ARRAY_FILTER_USE_BOTH);
        }, $formattedData);
        



        // Remove any empty arrays from the filtered data
        $filteredDataformattedData = array_filter($filteredDataformattedData, function ($array) {
            return !empty($array); // Keep only non-empty arrays
        });

        $finalMergedData = [];

        foreach ($filteredDataformattedData as $index => $data) {
            $finalMergedData[$index] = array_merge($data, $filteredData[$index] ?? []);
        }
        


        $comparisonResults = [];
        $notFoundEmployees = [];
        $duplicateEmployeeIds = [];
        $processedEmployeeIds = [];
        
        foreach ($finalMergedData as $row) {
            $employeeId = $row['EMPLOYEE_ID'] ?? null;
            $status = 'EmployeeNotFound';
        
            // Handle duplicates
            if ($employeeId) {
                if (in_array($employeeId, $processedEmployeeIds)) {
                    $duplicateEmployeeIds[] = $employeeId;  // Track duplicate IDs
                    continue;  // Skip further processing for this row
                }
                $processedEmployeeIds[] = $employeeId;
            }
        
            // Check if employee exists
            if ($employeeId && isset($employees[$employeeId])) {
                $employee = $employees[$employeeId];
                $status = 'EmployeeFound';
                $comparisonResults[] = array_merge($row, ['emp_company_job_id' => $employee->emp_comapny_job_id, 'status' => $status]);
            } else {
                $comparisonResults[] = array_merge($row, ['status' => $status]);
                $notFoundEmployees[] = $employeeId ?? 'Unknown';
            }
        }
        
        $matchedResults = array_filter($comparisonResults, fn($result) => $result['status'] !== 'EmployeeNotFound');

 


        // Step 2: Handle duplicates and mismatches
        if (!empty($duplicateEmployeeIds) || !empty($notFoundEmployees)) {
            // Prepare the combined result for export (duplicates + mismatched)
            $combinedResults = array_merge(
                $mismatchedResults ?? [],
                array_map(fn($employeeId) => ['EMPLOYEE_ID' => $employeeId, 'status' => 'Duplicate'], $duplicateEmployeeIds),
                array_map(fn($employeeId) => ['EMPLOYEE_ID' => $employeeId, 'status' => 'EmployeeNotFound'], $notFoundEmployees)
            );
        
            // Flash error message if duplicates exist
            if (!empty($duplicateEmployeeIds)) {
                $duplicateIds = implode(', ', array_unique($duplicateEmployeeIds));
                session()->flash('error', 'Duplicate employee IDs found ');
            }
        
            // Generate Excel file and download
            $export = new MismatchedEmployeeExport($combinedResults);
            return Excel::download($export, 'mismatched_and_duplicates_employees.xlsx');
        }
                
        // Handle employee count mismatch
        if (count($matchedResults) !== $employees->count()) {
            return back()->with(
                'error',
                'Employee(s) count mismatch. Found ' . $employees->count() .
                ' employees for the Branch, but matched ' . count($matchedResults) . '.'
            );
        }
        
        
        $branchEntityId = $employees->first()->company_branch_id ?? null;  // Assuming all employees in the branch have the same branch_entity_id
        $branch_name_value = $employees->first()->branch_name ?? null;  // Assuming all employees in the branch have the same branch_entity_id
        
        if ($starting_date && $ending_date && $branchEntityId) {
            // Check if the dates already exist in PayRegister
            $checkingOnOneTimeUpload = AttendanceRegister::where('branch_entity_id', $branchEntityId)
                ->where('is_active', '1')
                ->select('monthly_start_date', 'monthly_end_date')
                ->first();
            
            if ($checkingOnOneTimeUpload) {
                $monthly_start_date = $checkingOnOneTimeUpload->monthly_start_date;
                $monthly_end_date = $checkingOnOneTimeUpload->monthly_end_date;
                
                // Check if the provided dates overlap with the already uploaded month
                if (($starting_date >= $monthly_start_date && $starting_date <= $monthly_end_date) || 
                    ($ending_date >= $monthly_start_date && $ending_date <= $monthly_end_date)) {
                    // Redirect back with an error message
                    return back()->with('error', "The dates fall within an already uploaded month. You cannot proceed for this month for this Branch: {$branch_name_value}.");
                }
            }
        
            // Check if attendance data already exists for the given dates and branch
            $existingData = AttendanceRegister::where('monthly_start_date', $starting_date)
                ->where('monthly_end_date', $ending_date)
                ->where('branch_entity_id', $branchEntityId)  
                ->where('is_active', '1')
                ->exists();
            
            if ($existingData) {
                return back()->with('error', "Attendance Register from {$starting_date} to {$ending_date} for this branch has already been uploaded.");
            } else {

                $mergedresult = array_map(function ($matchedResults) {
                    unset($matchedResults['status']);
                    unset($matchedResults['EMPLOYEE_ID']);
                    unset($matchedResults['EMPLOYEE_NAME']);
                    unset($matchedResults['ABSENT']);
                    unset($matchedResults['PRESENT']);
                    unset($matchedResults['LEAVES']);
                    unset($matchedResults['emp_company_job_id']);



                    return $matchedResults; // Return the modified array
                }, $matchedResults);


                foreach ($mergedresult as $key => $result) {
                    // Ensure $key is being correctly used for reference in $comparisonResults
                    AttendanceRegister::create([
                        'employee_id' => $comparisonResults[$key]['emp_company_job_id'] ?? null,
                        'emp_details' => json_encode($result),  // Storing the entire result as JSON
                        'monthly_start_date' => $starting_date ?? null,
                        'monthly_end_date' => $ending_date ?? null,
                        'branch_entity_id' => $branchEntityId ?? null,
                    ]);
                }
        
                return back()->with('success', 'Data successfully uploaded.');
            }
        } else {
            return back()->with('error', 'Data not uploaded. Missing required parameters.');
        }
        


    }


    public function downloadSampleEmployee()
    {
        return Excel::download(new SampleEmployeeExport, 'sample_employees_format.xlsx');
    }
    

}