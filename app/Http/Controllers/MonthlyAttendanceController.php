<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Models\AttendanceRegister;
use App\Models\ContentRegister;
use Carbon\Carbon;
use DateTime;
use Illuminate\Http\Request;
use Maatwebsite\Excel\Facades\Excel;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use App\Exports\MismatchedEmployeeExport;
use App\Exports\SampleEmployeeExport;
use App\Exports\EmployeeAttendanceExport;


use PhpOffice\PhpSpreadsheet\Shared\Date;

class MonthlyAttendanceController extends Controller
{

    protected $CompanyHierarchyController;

    public function __construct(CompanyHierarchyController $CompanyHierarchyController)
    {
        $this->CompanyHierarchyController = $CompanyHierarchyController;
    }

        public function attendanceregisterdetails($attendanceRegId)
        {
            $attendanceData = $this->getAttendanceDetails($attendanceRegId);

            $data = [
                'attendanceDetails' => $attendanceData['attendanceDetails'],
            ];
            return view('admin-main-view', array_merge(
                ['page' => 'AttendanceRegister.attendance_register_view_all'],
                $data
            ));
        }

    public function showUploadForm(Request $request)
    {
        // Setting the page for the view
        $data['page'] = "AttendanceRegister.attendance_register_list";
        $data['StatesData'] = $this->CompanyHierarchyController->getStateWiseCompanyHierarchy();
        $data['companies'] = $this->CompanyHierarchyController->getCompanyHierarchy();
    
        // Extracting filters from request
        $month = $request->input('month');  // Format: YYYY-MM
        $branch = $request->input('branch'); 
    
        // Fetching filtered attendance data based on month and branch
        $query = DB::table('monthly_attendance_records as ag')
            ->join('emp_company_table as ec', 'ag.employee_id', '=', 'ec.emp_comapny_job_id')
            ->join('employee_personal_details as ep', 'ep.emp_per_id', '=', 'ec.employee_personal_id')
            ->join('company_branch as eb', 'ec.company_branch_id', '=', 'eb.branch_entity_id')
            ->join('company_entity as ce', 'ec.company_entity_id', '=', 'ce.company_entity_id') // Get entity details
            ->join('company as c', 'ec.company_id', '=', 'c.company_id')
            ->join('states', 'eb.branch_state_id', '=', 'states.id')
            ->where('ag.branch_entity_id', $branch)
            ->where('ag.is_active', 1)
            ->select(
                DB::raw("CONCAT(
                    IFNULL(ep.first_name, ''), ' ',
                    IFNULL(ep.middle_name, ''), ' ',
                    IFNULL(ep.last_name, '')
                ) as fullname"),
               'ag.*',
                'ec.employee_id',
                'eb.branch_name',
                'eb.branch_entity_id',
                'c.company_name',  // Fetch company name
                'ce.entity_name'   // Fetch entity name
            );
    
        // Apply filters if provided
        if ($month) {
            $query->whereYear('ag.monthly_start_date', \Carbon\Carbon::parse($month)->year)
                  ->whereMonth('ag.monthly_start_date', \Carbon\Carbon::parse($month)->month);
        }
    
        // Get the filtered records
        $employees = $query->get();
    
        // Define status categories
        $nonPayable = ['A', 'L', '0'];
        $halfDayStatuses = ['P/A', 'A/P', 'H/P', 'P/H', 'P:A', 'A:P'];
    
        // Iterate over the employees to decode 'emp_details' and calculate attendance metrics
        foreach ($employees as $employee) {
            $empDetails = !empty($employee->emp_details) ? json_decode($employee->emp_details, true) : [];
    
            // Filter to only date keys in DD-MM-YYYY format
            $attendanceData = array_filter($empDetails, function ($key) {
                return preg_match('/^\d{2}-\d{2}-\d{4}$/', $key);
            }, ARRAY_FILTER_USE_KEY);
    
            $presentCount = 0;
            $absentCount = 0;
            $payableDays = 0;
    
            foreach ($attendanceData as $status) {
                if ($status === 'P') {
                    $presentCount++;
                } elseif ($status === 'A') {
                    $absentCount++;
                }
    
                if (in_array($status, $nonPayable)) {
                    continue;
                } elseif (in_array($status, $halfDayStatuses)) {
                    $payableDays += 0.5;
                } else {
                    $payableDays += 1;
                }
            }
    
            $employee->PRESENT_COUNT = $presentCount;
            $employee->ABSENT_COUNT = $absentCount;
            $employee->NO_OF_PAYABLE_DAYS = $payableDays;
        }
    
        // Pass the filtered data to the view
        $data['attendance'] = $employees;
        return view('admin-main-view', $data);
    }
    

    


    public function attendanceMonthData(Request $request)
    {
        // Setting the page for the view
        $data['page'] = "AttendanceRegister.attendance_register_month_wise";
        $data['StatesData'] = $this->CompanyHierarchyController->getStateWiseCompanyHierarchy();

        // Fetching company hierarchy data
        $data['companies'] = $this->CompanyHierarchyController->getCompanyHierarchy();

        // Fetching employee data from the database
        $query = DB::table('monthly_attendance_records as ag')
        ->join('company_branch as eb', 'ag.branch_entity_id', '=', 'eb.branch_entity_id') 
        ->join('company_entity as ce', 'eb.company_entity_id', '=', 'ce.company_entity_id') // Get entity details
        ->join('company as c', 'ce.company_id', '=', 'c.company_id') // Get company details
        ->where('ag.is_active', 1)
        ->select(
            'ag.monthly_start_date',
            'eb.branch_entity_id',
            'eb.branch_name',
            'eb.branch_prefix',
            'c.company_name',  // Fetch company name
            'ce.entity_name',  // Fetch entity name
        )
        ->groupBy('ag.monthly_start_date','eb.branch_entity_id') ;


        // Apply filters if provided in the request
        if ($request->filled('state')) {
            $query->where('eb.branch_state_id', $request->get('state'));
        }

        if ($request->filled('branch')) {
            $query->where('eb.branch_entity_id', $request->get('branch'));
        }

        // Get the filtered records
        $employees = $query->get();

        // Pass the data to the view
        $data['attendance'] = $employees;
        $data['modelPopFiles'] = ['AttendanceRegister.attendance_register_upload_pop_up'];
        // Return the view with the populated data
        return view('admin-main-view', $data);
    }
    

        private function fetchAttendanceDetails($attendanceRegId)
        {
           // Step 1: Get Monthly Attendance Record
            $monthly = DB::table('monthly_attendance_records as a')
                ->join('emp_company_table as e', fn($j) => $j->on('a.employee_id', '=', 'e.emp_comapny_job_id'))
                ->join('company_branch as c', fn($j) => $j->on('e.company_branch_id', '=', 'c.branch_entity_id'))
                ->join('employee_personal_details as p', fn($j) => $j->on('e.employee_personal_id', '=', 'p.emp_per_id'))
                ->leftJoin('emp_jobs_dept_detail as j', fn($j) => $j->on('j.emp_comapny_job_id', '=', 'e.emp_comapny_job_id'))
                ->leftJoin('designation as d', fn($j) => $j->on('d.designation_id', '=', 'j.designation'))
                ->where([
                    ['a.id', '=', $attendanceRegId],
                    ['a.is_active', '=', 1],
                ])
                ->select([
                    'a.*',
                    'e.employee_id as system_employee_id',
                    'c.branch_name',
                    'd.designation_name',
                    DB::raw('TRIM(CONCAT(COALESCE(p.first_name, ""), " ", COALESCE(p.middle_name, ""), " ", COALESCE(p.last_name, ""))) AS full_name')
                ])
                ->first();

            if (!$monthly) {
                abort(404, 'No record found.');
            }

         // Step 2: Get Daily Attendance Data Separately
                $daily = DB::table('daily_attendance_register')
                    ->where('employee_id', $monthly->employee_id)
                    ->whereBetween('attendance_date', [$monthly->monthly_start_date, $monthly->monthly_end_date])
                    ->orderBy('attendance_date')
                    ->select([
                        'attendance_date',
                        'attendance_status',
                     
                    ])
                    ->get();

            // Return both to view or merge as needed
            return [
                'monthly_attendance' => $monthly,
                'daily_attendance' => $daily,
            ];

        }




    private function Pdetails($decodedEmpDetails)
    {
        return $this->processDetails($decodedEmpDetails);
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
            $startDateCycle = Carbon::createFromFormat('Y-m-d', $starting_date);
            $endDateCycle = Carbon::createFromFormat('Y-m-d', $ending_date);

        } catch (\Exception $e) {
            return back()->with('error', 'Invalid date format. Please ensure the dates are in "dd-mm-yyyy" format.');
        }
        $totalDays = $startDateCycle->diffInDays($endDateCycle) + 1;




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

// dd($row);
        $systemHeader = [];

        $ContentRegister = ContentRegister::where('page_name', 'attendance-register')
            ->where('is_active', '1')
            ->first()->toArray();


        // Convert the model to an array and store the values
        if ($ContentRegister) {
            $systemData = json_decode($ContentRegister['header_details'])[0];

            foreach ($systemData as $key => $value) {
                if (DateTime::createFromFormat('d-m-Y', $key) === false)
                    $systemHeader[] = $key; // Store the value
            }

            // adding date in systemheader
            for ($dateInc = 0; $dateInc < $totalDays; $dateInc++) {
                $systemHeader[] = date('d-m-Y', strtotime($starting_date . ' + ' . $dateInc . ' days'));
            }

        }


      
       
$headers = array_map('trim', $sheet[0]);

// Convert numeric headers to proper date format
foreach ($headers as $key => $header) {
    if (is_numeric($header)) {
        $headers[$key] = Date::excelToDateTimeObject($header)->format('d-m-Y'); // Convert Excel date to dd-mm-yyyy format
    }
}

// Debug the corrected headers
// dd($headers);
        $missing_column = [];

        if (!empty(array_diff($systemHeader, $headers))) {
            foreach ($systemHeader as $value)
                if (!in_array($value, $headers)) {
                    $missing_column[] = $value;
                }
            return back()->with('error', 'Invalid header format. Mismatched columns: ' . implode(', ', $missing_column));
        }

        $branchPrefixColumnIndex = array_search('BRANCH_CODE', $headers);

        $branchPrefixExcel = trim($sheet[1][$branchPrefixColumnIndex]);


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
            ->leftJoin('states as sta', 'ewk.working_state', '=', 'sta.id')
            ->leftJoin('cityes as city', 'ewk.working_city', '=', 'city.id')
            ->leftJoin('department as ed', 'ed.department_id', '=', 'ej.department')
            ->leftJoin('designation as des', 'des.designation_id', '=', 'ej.designation')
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
// dd($employees);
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
                $formattedDataValues[] = [$keys => $value];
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
                if (
                    ($starting_date >= $monthly_start_date && $starting_date <= $monthly_end_date) ||
                    ($ending_date >= $monthly_start_date && $ending_date <= $monthly_end_date)
                ) {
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


    public function getAttendanceDetails($attendanceRegId)
    {
        $details = $this->fetchAttendanceDetails($attendanceRegId);
        return [
            'attendanceDetails' => $details,
        ];
    }

    public function downloadSampleEmployee()
    {
        return Excel::download(new SampleEmployeeExport, 'sample_Attdence_format.xlsx');
    }

    private function processDetails($empDetails)
    {
        return array_reduce(
            array_keys($empDetails),
            function ($carry, $key) use ($empDetails) {
                $carry[preg_match('/^\d{2}-\d{2}-\d{4}$/', $key) ? 'dateColumns' : 'nonDateColumns'][$key] = $empDetails[$key];
                return $carry;
            },
            ['dateColumns' => [], 'nonDateColumns' => []]
        );
    }





    public function edit($id)
{
    $attendance = AttendanceRegister::findOrFail($id);

    // Decode the JSON data
    $empDetails = json_decode($attendance->emp_details, true);

    $employee = DB::table('emp_company_table')
        ->where('emp_comapny_job_id', $attendance->employee_id)
        ->select('employee_id')
        ->first();


    return view('admin-main-view', [
        'attendance' => $attendance, // Make sure this is passed
        'empDetails' => $empDetails,
        'employee' =>$employee,
        'page' => "AttendanceRegister.edit_attendance_register"
    ]);
}


public function update(Request $request, $id)
{
    $attendance = AttendanceRegister::findOrFail($id);

    // Decode existing and new details
    $oldDetails = json_decode($attendance->emp_details, true);
    $newDetails = $request->input('emp_details');

    // Variables for validation
    $calculatedHD = 0;
    $calculatedPayableDays = 0;

    foreach ($newDetails as $key => $value) {
        if (preg_match('/\d{2}-\d{2}-\d{4}/', $key)) { // key is a date
            if ($value === 'H') {
                $calculatedHD++;
            }
            if ($value === 'P:A' || $value === 'A:P') {
                $calculatedPayableDays += 0.5;
            } elseif (!in_array($value, ['A', 'E', '0', '-'])) {
                $calculatedPayableDays++;
            }
        }
    }

    

    // Update daily attendance if date entries changed
    $employeeId = $newDetails['EMPLOYEE_ID'];

    $employee = DB::table('emp_company_table')
        ->where('employee_id', $employeeId)
        ->select('emp_comapny_job_id')
        ->first();

    $empJobId = $employee->emp_comapny_job_id ?? null;

    if ($empJobId) {
        foreach ($newDetails as $key => $newStatus) {
            if (preg_match('/\d{2}-\d{2}-\d{4}/', $key)) {
                $oldStatus = $oldDetails[$key] ?? null;
                if ($oldStatus !== $newStatus) {
                    // Convert date format to Y-m-d
                    $date = \Carbon\Carbon::createFromFormat('d-m-Y', $key)->format('Y-m-d');

                    \DB::table('daily_attendance_register')->updateOrInsert(
                        [
                            'employee_id' => $empJobId,
                            'attendance_date' => $date,
                        ],
                        [
                            'attendance_status' => $newStatus,
                            'updated_at' => now()
                        ]
                    );
                }
            }
        }
    }


    // Save the updated attendance register
    $attendance->emp_details = json_encode($newDetails);
    $attendance->save();

    return redirect()->route('file-display-view-month')->with('success', 'Attendance updated successfully.');
}

    

}
