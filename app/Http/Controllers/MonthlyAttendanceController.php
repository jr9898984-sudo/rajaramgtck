<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Models\AttendanceRegister;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Maatwebsite\Excel\Facades\Excel;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\DB;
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
    $request->merge([
        'company_id' => $request->input('companySelect'),
        'company_entity_id' => $request->input('entitySelect'),
        'company_branch_id' => $request->input('branchSelect'),
    ])->validate([
        'company_id' => 'required|integer',
        'company_entity_id' => 'required|integer',
        'company_branch_id' => 'required|integer',
        'starting_date' => 'required|date',
        'ending_date' => 'required|date',
        'file' => 'required|mimes:csv,xlsx,xls|max:2048',
    ]);

    // Extract company, entity, and branch from the form
    $companyId = $request->input('company_id');
    $entityId = $request->input('company_entity_id');
    $branchId = $request->input('company_branch_id');

    // Check if file is uploaded
    if (!$request->hasFile('file')) {
        return back()->with('error', 'No file selected.');
    }

    // Get the uploaded file and its details
    $file = $request->file('file');
    $fileName = $file->getClientOriginalName();
    $extension = pathinfo($fileName, PATHINFO_EXTENSION);

    // Handle file storage
    $filePath = $file->storeAs('uploads', $fileName, 'public');  // Save the file to public storage
    $fullPath = storage_path('app/public/uploads/' . $fileName);  // Get the full path of the uploaded file

    // Check if file exists after upload
    if (!file_exists($fullPath)) {
        return back()->with('error', 'File not found.');
    }

    // Read the uploaded file
    try {
        $data['excelList'] = Excel::toArray([], $fullPath);
    } catch (\Exception $e) {
        return back()->with('error', 'Error reading the file. Please check the file format.');
    }
    // Process Excel files (XLSX, XLS)
    if (in_array($extension, ["xlsx", "xls"])) {
        foreach ($data['excelList'][0] as $key => $row) {
            // Skip header row
            if ($key == 0) continue;
        }
    }
     // Prepare the file path for the sample Excel file
     $sampleFilePath = 'uploads/attendance master.xlsx';
    
     // Check if sample file exists and process it
     if (Storage::disk('public')->exists($sampleFilePath)) {
         $sampleFilePath = Storage::disk('public')->path($sampleFilePath);
         $data['sampleexcelList'] = Excel::toArray([], $sampleFilePath);
 
         // Format dates in the sample Excel data
         foreach ($data['sampleexcelList'][0] as $key => $row) {
             if ($key == 0) continue; // Skip header row
         }
     }
 
     // Compare headers between uploaded file and sample file
     $excelListHeaders = $data['excelList'][0][0] ?? null;
     $sampleExcelListHeaders = $data['sampleexcelList'][0][0] ?? null;
     
     if ($excelListHeaders && $sampleExcelListHeaders) {
         if ($excelListHeaders !== $sampleExcelListHeaders) {
             $errorMessage = 'Invalid header format. Please make sure the headers match.';
             return redirect()->back()->with('error', $errorMessage);
         }
     } else {
         return redirect()->back()->with('error', 'Missing headers in one or both sheets.');
     }
 
    // Extract headers and prepare formatted data
    $excelHeaders = [];
    $formattedData = [];
    foreach ($data['excelList'][0] as $key => $row) {
        // Extract headers from the first row
        if ($key == 0) {
            $excelHeaders = $row;
            continue;
        }

        // Map each header to the corresponding value in the row
        $formattedRow = [];
        foreach ($excelHeaders as $index => $header) {
            $formattedRow[$header] = $row[$index] ?? null;
        }

        // Add formatted row to the data array
        $formattedData[] = $formattedRow;
    }
    // Initialize arrays to hold insert and error data
    $insert_arrays = [];
    $error_lists = [];
    $headers = $data['excelList'][0][0]; // Extract headers from the Excel file (first row)

    // Process each row in the data
    $allData = $data['excelList'][0];  // Get the actual Excel data
    
    $employees = DB::table('emp_company_table')
    ->where('company_id', $companyId)
    ->where('company_entity_id', $entityId)
    ->where('company_branch_id', $branchId)
    ->select('employee_id', 'emp_comapny_job_id')
    ->get()
    ->toArray();   
     
    foreach ($allData as $key => $attendance) {
        // Skip header row
        if ($key == 0) continue;

        $employee = collect($employees)->firstWhere('employee_id', $attendance[0]);



        if ($employee) {
                // Initialize dateStatusMapping with employee details first
        $dateStatusMapping = [
            'Employee ID' => $attendance[0] ?? null,          // Employee ID from the Excel row
            'Employee Name' => $attendance[1] ?? null,         // Employee Name from the Excel row
        ];
        // Loop through the headers to map the dates and attendance status
        foreach ($headers as $index => $header) {
            // Skip non-date headers (like "Employee ID", "Employee Name", etc.)
            if (is_numeric($header)) {
                // Convert Excel serial number to a date (assuming it's in Excel serial format)
                $date = Carbon::createFromFormat('Y-m-d', '1900-01-01')->addDays($header - 2)->format('d-m-Y');
                
                // Add the date and corresponding attendance status to the mapping
                $dateStatusMapping[$date] = $attendance[$index] ?? null; // Handle missing attendance status
            }
        }
       
        // Add the remaining fields at the end
        $dateStatusMapping['Date of suspension if any'] = $attendance[33] ?? null;  // Default to '-' if no value
        $dateStatusMapping['No. of payable days'] = $attendance[34] ?? null;         // Default to 31 if no value
        $dateStatusMapping['Total Of Hours Worked'] = $attendance[35] ?? null;  // Default to '=-AI10' if no value

        // Encode the final structure to JSON
        $attendanceData = json_encode($dateStatusMapping);

            // Insert valid data into insert_arrays
            $insert_arrays[] = [
                'employee_id' => $employee->emp_comapny_job_id,  // Employee's ID from the Excel row
                'monthly_start_date' => $request->input('starting_date'),  // Starting date from the request
                'monthly_end_date' => $request->input('ending_date'),      // Ending date from the request
                'emp_details' => $attendanceData, // Date-status mapping as JSON
            ];
                
            
        } else {
            // If employee doesn't exist, add the row to the error list
            $error_lists[] = $attendance;
        }
    }
     // If there are any errors, return them with a message
    if (!empty($error_lists)) {
        // Extract the employee IDs from the error list
        $missingEmployeeIds = array_map(function($attendance) {
            return $attendance[0];  // Assuming the employee ID is in the first column (index 0)
        }, $error_lists);

        // Return an error with the missing employee IDs
        return back()->with('error', 'The following employee IDs do not exist in the specified branch: ' . implode(', ', $missingEmployeeIds));
    }


    // Insert valid data into the database
    if (!empty($insert_arrays)) {
        foreach ($insert_arrays as $data) {
            // Insert attendance record into the database
            AttendanceRegister::create([
                'employee_id' => $data['employee_id'],
                'monthly_start_date' => $data['monthly_start_date'],
                'monthly_end_date' => $data['monthly_end_date'],
                'emp_details' => $data['emp_details'],  // Save the full data in JSON format
            ]);
        }
    }

    // Handle error lists: You can save them to a file or return them to the user
    if (!empty($error_lists)) {
        // Save error data to a file or handle as needed
        Storage::disk('public')->put('error_list.json', json_encode($error_lists, JSON_PRETTY_PRINT));
    }

    // Return to the upload form with success message
    return redirect('/attendance')->with('success', 'Attendance records successfully inserted!');
}

    
}
