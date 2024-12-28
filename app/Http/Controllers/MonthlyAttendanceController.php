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
        $data['page'] = "AttendanceRegister.attendance_register_list";
        $data['companies'] = $this->CompanyHierarchyController->getCompanyHierarchy();
    
        // Fetching employee data from the database
        $employees = DB::table('attendance_register as ag')
            ->join('emp_company_table as ec', 'ag.employee_id', '=', 'ec.emp_comapny_job_id')
            ->join('company_branch as eb', 'ec.company_branch_id', '=', 'eb.branch_entity_id')
            ->where('ag.is_active', 1)
            ->select(
                'ag.attendance_reg_id',
                'ag.emp_details',
                'ag.monthly_start_date',
                'ag.monthly_end_date',
                'ec.employee_id',
                'eb.branch_name'
            )
            ->get();
    
        // Map over the employees to decode and add payable_days
        foreach ($employees as $employee) {
            // Decode the 'emp_details' field into an associative array
            $empDetails = json_decode($employee->emp_details, true); 
    
            // Check if 'emp_details' is a valid array and contains 'PAYABLE_DAYS'
            if (is_array($empDetails) && isset($empDetails['PAYABLE_DAYS']) && is_array($empDetails['PAYABLE_DAYS'])) {
                // Assign the first value of 'PAYABLE_DAYS' (assuming it's an array) to the employee record
                $employee->payable_days = $empDetails['PAYABLE_DAYS'][0];  
            } else {
                // If 'PAYABLE_DAYS' does not exist, set it to 'N/A'
                $employee->payable_days = 'N/A';
            }
        }
    
        // Pass the mapped data to the view
        $data['attendance'] = $employees;
    
        // Include any additional popup files
        $data['modelPopFiles'] = ['AttendanceRegister.attendance_register_upload_pop_up'];
    
        // Return the view with the data
        return view('admin-main-view')->with($data);
    }
    

    public function attendanceregisterdetails($attendanceRegId)
    {
        // Retrieve the attendance record by ID, along with the branch name using the joins
        $attendanceDetails = DB::table('attendance_register')
        ->join('emp_company_table', 'attendance_register.employee_id', '=', 'emp_company_table.emp_comapny_job_id') // Join with emp_company_table
        ->join('company_branch', 'emp_company_table.company_branch_id', '=', 'company_branch.branch_entity_id') // Join with company_branch
        ->join('employee_personal_details as ep', 'emp_company_table.employee_personal_id', '=', 'ep.emp_per_id') // Join with employee personal details to get the name fields
        ->leftJoin('designation', 'designation.company_branch_id', '=', 'company_branch.branch_entity_id') // Join with designation
        ->where('attendance_register.attendance_reg_id', $attendanceRegId)  // Filter by attendance register ID
        ->where('attendance_register.is_active', 1)  // Ensure the record is active
        ->select(
            'attendance_register.attendance_reg_id',  // Attendance register ID
            'attendance_register.emp_details',       // Employee details
            'emp_company_table.employee_id',         // Employee ID
            'company_branch.branch_name',            // Branch name
            DB::raw('COALESCE(designation.designation_name, "No Designation") as designation_name'), // Designation name with fallback
            DB::raw('CONCAT(COALESCE(ep.first_name, ""), " ", COALESCE(ep.middle_name, ""), " ", COALESCE(ep.last_name, "")) as full_name')
            )
        ->first(); // Retrieve the first matching record
    
    
    
    
        // Check if attendance details are found
        if ($attendanceDetails) {
            // Decode the emp_details JSON into an array (assuming emp_details is a JSON field)
           
            // Prepare data for the view
            $data['userDetails'] = session('user_details');
            $data['attendanceDetails'] = $attendanceDetails;
            $data['empDetails'] = json_decode($attendanceDetails->emp_details); // Add decoded employee details to the data array
            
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
    $dateColumnsExcel = array_filter($convertedHeaders, fn($header) => preg_match('/^\d{2}-\d{2}-\d{4}$/', $header));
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
    $dateColumnsSampleExcel = array_filter($convertedSampleHeaders, fn($header) => preg_match('/^\d{2}-[A-Za-z]{3}-\d{2}$/', $header));
    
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
    
    // Compare the cycle dates with the Excel dates
    if ($startDateCycle !== $startDateExcel || $endDateCycle !== $endDateExcel) {
        return back()->with('error', 'Selected Dates Range do not match the Provided Excel dates. ( Cycle Dates: ' . $startDateCycle . ' - ' . $endDateCycle . ', Excel Dates: ' . $startDateExcel . ' - ' . $endDateExcel.')');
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
            unset($formattedRow['EMPLOYEE_ID']);
            unset($formattedRow['EMPLOYEE_NAME']);
            unset($formattedRow['DESIGNATION']);
            unset($formattedRow['LOCATION']);
            unset($formattedRow['DEPARTMENT']);
            unset($formattedRow['D_O_J']);
            unset($formattedRow['STATUS']);
            unset($formattedRow['L_W_D']);
            unset($formattedRow['ABSENT']);
            unset($formattedRow['SL/PL/CL']);
            unset($formattedRow['PRESENT']);
            unset($formattedRow['HD']);
            unset($formattedRow['PAYABLE_DAYS']);
            unset($formattedRow['DAYS_IN_MONTH']);

            // Add the formatted row to the final formatted data array
            $formattedData[] = $formattedRow;
        }

        // Assuming $attendance is an array of attendance codes for multiple employees
        // and $dates is an array of corresponding dates
        // Initialize an empty array to accumulate the merged data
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
            return array_filter($array, function ($value) {
                return $value !== null; // Remove entries with null values
            });
        }, $formattedData);

        // Remove any empty arrays from the filtered data
        $filteredDataformattedData = array_filter($filteredDataformattedData, function ($array) {
            return !empty($array); // Keep only non-empty arrays
        });
        
        $comparisonResults = [];
        $notFoundEmployees = [];
        $duplicateEmployeeIds = [];
        $processedEmployeeIds = [];
        
        foreach ($filteredDataformattedData as $row) {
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

       
     
                $mergedResults = [];
                foreach ($filteredData as $key => $value) {
                    // Ensuring that both values are arrays before merging
                    $payableDays = is_array($comparisonResults[$key]['PAYABLE_DAYS']) ? $comparisonResults[$key]['PAYABLE_DAYS'] : [$comparisonResults[$key]['PAYABLE_DAYS'] ?? []];
                    $daysInMonth = is_array($comparisonResults[$key]['DAYS_IN_MONTH']) ? $comparisonResults[$key]['DAYS_IN_MONTH'] : [$comparisonResults[$key]['DAYS_IN_MONTH'] ?? []];
                    
                    // Merging the arrays
                    $mergedResults[] = array_merge($value, ['PAYABLE_DAYS' => $payableDays, 'DAYS_IN_MONTH' => $daysInMonth]);
                }
                
                
                 
                foreach ($mergedResults as $key => $result) {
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