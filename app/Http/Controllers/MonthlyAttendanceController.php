<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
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
        $data['companies'] = $this->CompanyHierarchyController->getCompanyHierarchy();

        $data['page'] = "AttendanceRegister.attendance_register_list";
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

    // Get the uploaded file
    $file = $request->file('file');
    $fileName = $file->getClientOriginalName();
    $extension = pathinfo($fileName, PATHINFO_EXTENSION);

    // Handle file storage
    $filePath = $file->storeAs('uploads', $fileName, 'public');
    $fullPath = storage_path('app/public/uploads/' . $fileName);

    // Check if file exists after upload
    if (!file_exists($fullPath)) {
        return back()->with('error', 'File not found.');
    }

    // Load Excel or CSV file
    try {
        $data['excelList'] = Excel::toArray([], $fullPath);
    } catch (\Exception $e) {
        return back()->with('error', 'Error reading the file. Please check the file format.');
    }

    // Format the Excel data (assuming $data['excelList'][0] contains the rows)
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
    
    // Query the employees for the selected company, entity, and branch
    $employees = DB::table('emp_company_table as ec')
        ->join('employee_personal_details as ep', 'ec.employee_personal_id', '=', 'ep.emp_per_id')
        ->join('emp_jobs_dept_detail as ej', 'ec.employee_personal_id', '=', 'ej.employee_personal_id')
        ->join('department as ed', 'ed.department_id', '=', 'ej.department')
        ->join('designation as des', 'des.designation_id', '=', 'ej.designation')
        ->where('ec.company_id', $companyId)
        ->where('ec.company_entity_id', $entityId)
        ->where('ec.company_branch_id', $branchId)
        ->select(
            'ec.employee_id',
            'ep.first_name',  // This is the alias you need to use
            'ep.place_of_birth',
            'ed.department_name',
            'des.designation_name',
            'ej.entity_date_of_joining'
        )
        ->get();

    // Count the number of employees in the database for the selected company, entity, and branch
    $employeeCountInDB = $employees->count();
    $employeeIdsInExcel = array_column($formattedData, 'Employee No');  // Extract employee IDs from the Excel file

    // Count the number of unique employee IDs from the Excel file
    $uniqueEmployeeIdsInExcel = count(array_unique($employeeIdsInExcel));

    // Error check: if the number of employees in Excel exceeds the employees in the database, show an error
    if ($uniqueEmployeeIdsInExcel > $employeeCountInDB) {
        return back()->with('error', "Mismatch: Excel file has $uniqueEmployeeIdsInExcel employees, but only $employeeCountInDB employees exist for the selected branch.");
    }

    // Compare employee counts (ensure they match)
    if ($uniqueEmployeeIdsInExcel != $employeeCountInDB) {
        return back()->with('error', "Mismatch: Excel file has $uniqueEmployeeIdsInExcel employees, but expected $employeeCountInDB employees for the selected branch.");
    }
    
    // Process each row in the Excel data and prepare for insertion
    $insert_arrays = [];
    $error_lists = [];
    foreach ($formattedData as $attendance) {
        $employeeId = $attendance['Employee No'] ?? null;  // Assuming "Employee No" is the field in Excel

        // Check if the Employee No is present
        if (!$employeeId) {
            $error_lists[] = "Missing Employee No in row.";
            continue;
        }

        // Check if the employee exists in the database based on employee_id
        $employee = collect($employees)->firstWhere('employee_id', $employeeId);

        if ($employee) {
            $match = true;
            $errors = [];

        // Convert Excel DOJ to proper format
        $excelDOJ = $attendance['DOJ'] ?? null;
        
        if ($excelDOJ) {
            if (is_numeric($excelDOJ)) {
                // Convert numeric Excel date to Y-m-d format
                $excelDOJ = Date::excelToDateTimeObject($excelDOJ)->format('Y-m-d');
                
            } else {
                // If it's already a string, standardize the date format
                $excelDOJ = date('Y-m-d', strtotime($excelDOJ));
            }
        }
       

        // Compare Date of Joining
        if (isset($employee->entity_date_of_joining) && $excelDOJ != $employee->entity_date_of_joining) {
            $errors[] = "Date of Joining mismatch for Employee ID {$employeeId}: {$excelDOJ} != {$employee->entity_date_of_joining}";
        }

        // Log errors if any mismatch
        if (!empty($errors)) {
            $error_lists = array_merge($error_lists, $errors);
            continue; // Skip further processing for this employee
        }
            // Compare employee fields
            if (strtolower(trim($employee->first_name)) != strtolower(trim($attendance['Employee Name']))) {
                $error_lists[] = "Employee Name mismatch for Employee ID {$employeeId}: {$employee->first_name} != {$attendance['Employee Name']}";
                $match = false;
            }

            if (strtolower(trim($employee->place_of_birth)) != strtolower(trim($attendance['Location']))) {
                $error_lists[] = "Location mismatch for Employee ID {$employeeId}: {$employee->place_of_birth} != {$attendance['Location']}";
                $match = false;
            }

            if (strtolower(trim($employee->designation_name)) != strtolower(trim($attendance['Designation']))) {
                $error_lists[] = "Designation mismatch for Employee ID {$employeeId}: {$employee->designation_name} != {$attendance['Designation']}";
                $match = false;
            }

            if (strtolower(trim($employee->department_name)) != strtolower(trim($attendance['Department']))) {
                $error_lists[] = "Department mismatch for Employee ID {$employeeId}: {$employee->department_name} != {$attendance['Department']}";
                $match = false;
            }
           

            // If all comparisons are true, prepare for insertion
            if ($match) {
                $insert_array = [
                    'employee_id' => $employee->employee_id,
                    'employee_name' => $employee->first_name,
                    'location' => $employee->place_of_birth,
                    'designation_name' => $employee->designation_name,
                    'department_name' => $employee->department_name,
                ];
                array_push($insert_arrays, $insert_array);
            }
           
        } else {
            // Add row to error list if no match found for Employee ID
            $error_lists[] = "Employee ID {$employeeId} not found for the selected company, entity, and branch.";
        }
    }
    
    // Check if there were any errors
    if (!empty($error_lists)) {
        // Output errors in a user-friendly format
        $errorMessages = implode('<br>', $error_lists);
        return back()->with('error', $errorMessages); // Return the errors to the form view
    }

    // Insert valid data into the database
    if (!empty($insert_arrays)) {
        // Here you would perform the database insert for attendance records
        // AttendanceRecord::insert($insert_arrays);
        return back()->with('success', 'Attendance records successfully inserted!');
    }

    return back()->with('error', 'No valid attendance records to insert.');
}
    
    
}
