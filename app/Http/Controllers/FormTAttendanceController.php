<?php

namespace App\Http\Controllers;

use App\Http\Controllers\AllPdfGenrationForms;
use App\Models\AttendanceRegister;
use Barryvdh\DomPDF\Facade\Pdf; // Ensure DomPDF is imported
use Illuminate\Http\Request;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;

class FormTAttendanceController extends Controller
{
    // Single constructor that injects AllPdfGenrationForms controller
    public function __construct(AllPdfGenrationForms $AllPdfGenrationForms)
    {
        // Initialize the AllPdfGenrationForms controller
        $this->AllPdfGenrationForms = $AllPdfGenrationForms;
    }
    public function index()
    { 
        $attendanceRegister = DB::table('monthly_attendance_records')
        ->select('monthly_start_date', 'monthly_end_date') // Select start_date and end_date
        ->first();
        $dates = []; // Initialize the dates array to avoid undefined variable errors

        if ($attendanceRegister && $attendanceRegister->monthly_start_date && $attendanceRegister->monthly_end_date) {
            $startDate = Carbon::parse($attendanceRegister->monthly_start_date);
            $endDate = Carbon::parse($attendanceRegister->monthly_end_date);
        
            // Generate dates between start and end dates
            while ($startDate <= $endDate) {
                $dates[] = $startDate->format('d-m-Y'); // Add date to the array in desired format
                $startDate->addDay(); // Increment by one day
            }
        } else {
            // Optional: Log or handle missing attendanceRegister or dates
            // Example: echo 'Start date or end date is missing.';
        }
        
        // Assign the generated dates to the $data array
        $data['dates'] = $dates;
        
        // Now you can use $data['dates'] as needed
            // Data to pass to the view (if any)
        
        $attendanceDetails =  DB::table('monthly_attendance_records')
        ->join('emp_company_table', 'monthly_attendance_records.employee_id', '=', 'emp_company_table.emp_comapny_job_id') // Join with employee-company table
        ->join('employee_personal_details', 'employee_personal_details.emp_per_id', '=', 'emp_company_table.employee_personal_id')
            ->join('company', 'company.company_id', '=', 'emp_company_table.company_id')
            ->join('company_branch', 'company_branch.branch_entity_id', '=', 'emp_company_table.company_branch_id')
            ->join('emp_jobs_dept_detail as ej', 'emp_company_table.employee_personal_id', '=', 'ej.employee_personal_id')
            ->leftJoin('designation', 'designation.designation_id', '=', 'ej.designation')
            ->where('monthly_attendance_records.branch_entity_id', 1)
            ->where('monthly_attendance_records.is_active', 1)
            ->select(
                DB::raw("CONCAT(
                              IFNULL(employee_personal_details.first_name, ''), ' ', 
                              IFNULL(employee_personal_details.middle_name, ''), ' ', 
                              IFNULL(employee_personal_details.last_name, '')
                          ) as fullname"),
                'emp_company_table.employee_id',
                'monthly_attendance_records.attendance_reg_id',
                'monthly_attendance_records.monthly_start_date',
                'monthly_attendance_records.emp_details',
                'company.company_name',
                'company_branch.branch_address',
                'company_branch.emp_name',
                'employee_personal_details.father_name',
                'employee_personal_details.gender',
                'ej.group_date_of_joining',
                'designation.designation_name',
                

            )
            ->groupBy('emp_company_table.employee_id')
            ->get();
            $data['page'] = "PDFformat1.pdfform1";
            $data['attendanceDetails'] =$attendanceDetails;    
            $data['dates'] =$dates; 
            // Return the view with the attendance details
            return view('admin-main-view')->with($data);
        
    }

    public function generateTablePdf()
{
    $attendanceRegister = DB::table('monthly_attendance_records')
        ->select('monthly_start_date', 'monthly_end_date') // Select start_date and end_date
        ->first();
        
        $dates = []; // Initialize the dates array to avoid undefined variable errors

        if ($attendanceRegister && $attendanceRegister->monthly_start_date && $attendanceRegister->monthly_end_date) {
            $startDate = Carbon::parse($attendanceRegister->monthly_start_date);
            $endDate = Carbon::parse($attendanceRegister->monthly_end_date);
        
            // Generate dates between start and end dates
            while ($startDate <= $endDate) {
                $dates[] = $startDate->format('d-m-Y'); // Add date to the array in desired format
                $startDate->addDay(); // Increment by one day
            }
        } else {
            // Optional: Log or handle missing attendanceRegister or dates
            // Example: echo 'Start date or end date is missing.';
        }
        
        // Assign the generated dates to the $data array
        $data['dates'] = $dates;
        
        // Now you can use $data['dates'] as needed
            // Data to pass to the view (if any)
        
        $attendanceDetails =  DB::table('monthly_attendance_records')
            ->join('emp_company_table', 'monthly_attendance_records.employee_id', '=', 'emp_company_table.emp_comapny_job_id') // Join with employee-company table
            ->join('employee_personal_details', 'employee_personal_details.emp_per_id', '=', 'emp_company_table.employee_personal_id')
            ->join('company', 'company.company_id', '=', 'emp_company_table.company_id')
            ->join('company_branch', 'company_branch.branch_entity_id', '=', 'emp_company_table.company_branch_id')
            ->join('emp_jobs_dept_detail as ej', 'emp_company_table.employee_personal_id', '=', 'ej.employee_personal_id')
            ->leftJoin('designation', 'designation.designation_id', '=', 'ej.designation')
            ->leftJoin('states', 'company_branch.branch_state_id', '=', 'states.id')
            ->where('monthly_attendance_records.branch_entity_id', 1)
            ->where('monthly_attendance_records.is_active', 1)
            ->select(
                DB::raw("CONCAT(
                              IFNULL(employee_personal_details.first_name, ''), ' ', 
                              IFNULL(employee_personal_details.middle_name, ''), ' ', 
                              IFNULL(employee_personal_details.last_name, '')
                          ) as fullname"),
                'emp_company_table.employee_id',
                'monthly_attendance_records.attendance_reg_id',
                'monthly_attendance_records.monthly_start_date',
                'monthly_attendance_records.emp_details',
                'company.company_name',
                'company_branch.branch_address',
                'company_branch.emp_name',
                'company_branch.location_code',
                'states.state_name',
                'employee_personal_details.father_name',
                'employee_personal_details.gender',
                'ej.group_date_of_joining',
                'designation.designation_name',
            )
            ->groupBy('emp_company_table.employee_id')
            ->get();

    // Return response if no attendance details are found
    if ($attendanceDetails->isEmpty()) {
        return response()->json(['error' => 'No attendance records found'], 404);
    }

    // Prepare data for the PDF
    $data = [
        'details' => $attendanceDetails,
        'dates' => $dates // Ensure $dates is passed correctly
    ];
    $data['is_pdf'] = true;  // Pass this variable to indicate the PDF view

    // Generate the PDF
    $pdf = Pdf::loadView('PDFformat1.pdfform1', $data)->setPaper('a2', 'landscape');
    return $pdf->stream('table1.pdf');
}

}
