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
    
        // Extract the start and end dates from the selected date range
        [$starting_date, $ending_date] = (count($date_parts = explode(" to ", $request->date_range)) === 2) ? $date_parts : [null, null];
    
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
    
        // Read the uploaded file
        try {
            $data['excelList'] = Excel::toArray([], $fullPath);
        } catch (\Exception $e) {
            return back()->with('error', 'Error reading the file. Please check the file format.');
        }
    
        // Get the total number of employees in the branch
        $employeeCount = DB::table('emp_company_table')
            ->where('company_id', $companyId)
            ->where('company_entity_id', $entityId)
            ->where('company_branch_id', $branchId)
            ->count();
    
        // Count the active/new joiners from the uploaded Excel file
        $activeCount = 0;
        $invalidEmployees = [];
        $insert_arrays = [];
    
        foreach ($data['excelList'][0] as $key => $attendance) {
            if ($key == 0) continue; // Skip header row
    
            // Find employee by ID
            Log::info('Checking employee ID: ' . $attendance[0]);
            $employee = DB::table('emp_company_table')
                ->where('company_id', $companyId)
                ->where('company_entity_id', $entityId)
                ->where('company_branch_id', $branchId)
                ->where('employee_id', $attendance[0]) // Assuming employee ID is in the first column
                ->first();
    
            if (!$employee) {
                // If the employee does not belong to the branch, add them to the error list
                $invalidEmployees[] = $attendance[1]; // Assuming name is in the second column
                continue; // Skip this employee and continue with the next row
            }
    
            // Assume status is in the third column (index 2) - adjust as needed
            $status = $attendance[2] ?? null; // Adjust this index based on your actual file structure
    
            // Count only active/new joiners
            if (in_array(strtolower($status), ['active', 'new joiner'])) {
                $activeCount++;
            }
    
            // Build dateStatusMapping
            $dateStatusMapping = [
                'Employee ID' => $attendance[0],
                'Employee Name' => $attendance[1],
            ];
    
            // Process each date column
            foreach ($attendance as $index => $value) {
                if (is_numeric($index)) {
                    // Format dates and map them to the status
                    $date = Carbon::createFromFormat('Y-m-d', '1900-01-01')->addDays($index - 2)->format('d-m-Y');
                    $dateStatusMapping[$date] = $value;
                }
            }
    
            // Insert data into the database
            $insert_arrays[] = [
                'employee_id' => $employee->emp_comapny_job_id,
                'monthly_start_date' => $starting_date,
                'monthly_end_date' => $ending_date,
                'emp_details' => json_encode($dateStatusMapping),
            ];
        }
    
        // Check if the active/new joiner count exceeds employee count
        if ($activeCount > $employeeCount) {
            return back()->with('error', 'The number of active/new joiners exceeds the total number of employees in the branch.');
        }
    
        // If there are invalid employees (not in the branch), show the error message
        if (!empty($invalidEmployees)) {
            $invalidEmployeeNames = implode(', ', $invalidEmployees);
            return back()->with('error', 'The following employees do not belong to this branch: ' . $invalidEmployeeNames);
        }
    
        // Process the file if no error
        if (!empty($insert_arrays)) {
            foreach ($insert_arrays as $data) {
                AttendanceRegister::create([
                    'employee_id' => $data['employee_id'],
                    'monthly_start_date' => $data['monthly_start_date'],
                    'monthly_end_date' => $data['monthly_end_date'],
                    'emp_details' => $data['emp_details'],
                ]);
            }
        }
    
        return redirect('/attendance')->with('success', 'Attendance records successfully inserted!');
    }  

   
//     public function attendanceregisterdetails($attendanceRegId)
// {
//     // Retrieve the attendance record by ID
//     $attendanceDetails = AttendanceRegister::findOrFail($attendanceRegId);
   
//     // Add additional data if needed (e.g., user details from session)
//     $data['userDetails'] = session('user_details');
//     $data['attendanceDetails'] = $attendanceDetails;
    
    
//     // Set the view page (this will be used to render the details view)
//     $data['page'] = "AttendanceRegister.attendance_register_view_all";
    
//     // Return the view with the attendance details
//     return view('admin-main-view')->with($data);
// }


// public function attendanceregisterdetails($attendanceRegId)
// {
//     // Retrieve the attendance record by ID, along with the branch name using the joins
//     $attendanceDetails = DB::table('attendance_register')
//     ->join('emp_company_table', 'attendance_register.employee_id', '=', 'emp_company_table.emp_comapny_job_id') // Join with emp_company_table to get the company branch id
//     ->join('company_branch', 'emp_company_table.company_branch_id', '=', 'company_branch.branch_entity_id') // Join with company_branch to get the branch name
//     ->where('attendance_register.attendance_reg_id', $attendanceRegId)  // Filter by attendance register ID
//     ->where('attendance_register.is_active', 1)  // Ensure the record is active
//     ->select(
//         'attendance_register.attendance_reg_id',  // Select attendance register ID
//         'attendance_register.emp_details',  // Select employee details (in JSON format)
//         'attendance_register.employee_id',  // Select employee ID
//         'company_branch.branch_name',  // Select branch name
//         // Combine first, middle, and last name into one field
//     )
//     ->first();  // Get the first matching record

//     // Check if attendance details are found
//     if ($attendanceDetails) {
//         // Decode the emp_details JSON into an array (assuming emp_details is a JSON field)
       
//         // Prepare data for the view
//         $data['userDetails'] = session('user_details');
//         $data['attendanceDetails'] = $attendanceDetails;
//         $data['empDetails'] = json_decode($attendanceDetails->emp_details); // Add decoded employee details to the data array
        
//         // Set the view page (this will be used to render the details view)
//         $data['page'] = "AttendanceRegister.attendance_register_view_all";
        
//         // Return the view with the attendance details
//         return view('admin-main-view')->with($data);
//     } else {
//         // If no attendance details found, return an error message
//         return redirect()->route('attendance.index')->with('error', 'Attendance record not found.');
//     }
// }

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
}
