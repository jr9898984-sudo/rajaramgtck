<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Models\AttendanceRegister;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Maatwebsite\Excel\Facades\Excel;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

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
            
            foreach ($employees as $employee) {
                // Decode the 'emp_details' field
                $empDetails = json_decode($employee->emp_details, true);
            
                // Check if 'emp_details' is a valid array and contains 'No. of payable days'
                if (is_array($empDetails) && isset($empDetails['No. of payable days'])) {
                    // Add payable days to the employee record
                    $employee->payable_days = $empDetails['No. of payable days'];
                } else {
                    // If the 'No. of payable days' is not found, set a default value
                    $employee->payable_days = 'N/A';
                }
            }
        $data['attendance'] = $employees;
        
         $data['modelPopFiles'] = ['AttendanceRegister.attendance_register_upload_pop_up'];
        return view('admin-main-view')->with($data);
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


    // Check sample file
    $sampleFilePath = 'uploads/ARS4.xlsx';
    if (Storage::disk('public')->exists($sampleFilePath)) {
        // Load the sample Excel file into an array
        $sampleData = Excel::toArray([], Storage::disk('public')->path($sampleFilePath));
        $sampleHeaders = array_map('trim', $sampleData[0][0] ?? []);

        // Convert and categorize sample headers
        $convertedSampleHeaders = $convertAndCategorizeHeaders($sampleHeaders);
        $dateColumnsSampleExcel = array_filter($convertedSampleHeaders, fn($header) => preg_match('/^\d{2}-\d{2}-\d{4}$/', $header));
        $nonDateColumnsSampleExcel = array_diff($convertedSampleHeaders, $dateColumnsSampleExcel);

        // Check if the non-date columns match
        $mismatchedColumns = array_diff($nonDateColumnsExcel, $nonDateColumnsSampleExcel);

        if ($mismatchedColumns) {
            return back()->with('error', 'Invalid header format. Mismatched columns: ' . implode(', ', $mismatchedColumns));
        }
    } else {
        return back()->with('error', 'Sample file not found.');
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
        return back()->with('error', 'Selected Dates Range do not match the Provided Excel dates. Cycle Dates: ' . $startDateCycle . ' - ' . $endDateCycle . ', Excel Dates: ' . $startDateExcel . ' - ' . $endDateExcel);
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

        $totalHeaders = array_merge($nonDateColumnsExcel, $dateColumnsExcel);

        // Format data rows
        $formattedData = [];
        foreach (array_slice($sheet, 1) as $row) {
            // Use $totalHeaders instead of $headers
            $combinedRow = array_combine($totalHeaders, $row);
            
            // Only add the row to formattedData if it contains non-null values
            if (array_filter($combinedRow, fn($value) => !is_null($value))) {
                $formattedData[] = $combinedRow;
            }
        }

        dd($totalHeaders,$formattedData);



        // Compare and format results
        $comparisonResults = [];
        $notFoundEmployees = [];

        foreach ($formattedData as $row) {
        $employeeId = $row['EMPLOYEE_ID'] ?? null;

        if ($employeeId && isset($employees[$employeeId])) {
            $employee = $employees[$employeeId];

            // Format dates
            foreach (['D_O_J', 'L_W_D'] as $field) {
                if (!empty($row[$field])) {
                    try {
                        $dateSerial = (int) $row[$field];
                        $formattedDate = Carbon::createFromFormat('Y-m-d', '1900-01-01')
                            ->addDays($dateSerial - 2)
                            ->format('d-m-Y');
                        $row[$field] = $formattedDate;
                    } catch (\Exception $e) {
                        $row[$field] = 'Invalid Date';
                    }
                }
            }

            $comparisonResults[] = array_merge($row, [
                'status' => 'Match',
                'emp_company_job_id' => $employee->emp_comapny_job_id,
            ]);
        } else {
            $comparisonResults[] = array_merge($row, ['status' => 'Employee not found']);
            $notFoundEmployees[] = $employeeId ?? 'Unknown';
        }
        }

        // Handle employee count mismatch
        if (count($comparisonResults) !== $employees->count()) {
        return back()->with(
            'error',
            'Employee(s) count mismatch. Found ' . $employees->count() .
            ' employees for the Branch, but received ' . count($comparisonResults) . '.'
        );
        }


        $mismatchedResults = array_filter($comparisonResults, fn($result) => $result['status'] !== 'Match');

        if (!empty($mismatchedResults)) {
            return back()->with(
                'error',
                count($mismatchedResults) . ' employee(s) details do not match. Please review the data provided.'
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
                // Insert attendance data
                foreach ($comparisonResults as $result) {

                    AttendanceRegister::create([
                        'employee_id' => $result['emp_company_job_id'] ?? null,
                        'emp_details' => json_encode($result),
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





}
