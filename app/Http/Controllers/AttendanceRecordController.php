<?php

namespace App\Http\Controllers;

use App\Models\AttendanceRecord;
use Illuminate\Support\Facades\DB;
use Illuminate\Http\Request;

class AttendanceRecordController extends Controller
{
    protected $CompanyHierarchyController;

    public function __construct(CompanyHierarchyController $CompanyHierarchyController)
    {
        $this->CompanyHierarchyController = $CompanyHierarchyController;
    }
    // public function index()
    // {
    //     $data['companies'] = $this->CompanyHierarchyController->getCompanyHierarchy();

    //     // Set the page for the view
    //     $data['page'] = "attendence.attedence_record_list";
    //     $query = AttendanceRecord::select(
    //         'emp_attendance_records.*',
    //        'emp_company_table.employee_id',
    //        )
    //        ->leftJoin('emp_company_table', 'emp_attendance_records.employee_id', '=', 'emp_company_table.emp_comapny_job_id')
    //        ->where('emp_attendance_records.is_active', 1);
    //        $data['attendance'] = $query->get();
    //     return view('admin-main-view')->with($data);
    // }

    public function index(Request $request)
    {
        // Initialize data
        $data['companies'] = $this->CompanyHierarchyController->getCompanyHierarchy();
    
        // Set the page for the view
        $data['page'] = "attendence.attedence_record_list";
    
        // Start building the query for payroll list
        $query = AttendanceRecord::select(
                'emp_attendance_records.*',
                'emp_company_table.employee_id',
                'emp_company_table.company_branch_id'  // Include company_branch_id from emp_company_table
            )
            ->leftJoin('emp_company_table', 'emp_attendance_records.employee_id', '=', 'emp_company_table.emp_comapny_job_id')
            ->where('emp_attendance_records.is_active', 1);
    
        // Apply branch filter if provided
        if ($request->has('branchSelect') && !empty($request->branchSelect)) {
            $query->where('emp_company_table.company_branch_id', $request->branchSelect); // Filter by company_branch_id
        }
    
        // Execute the query and get payroll data
        $data['attendance'] = $query->get();
    
        return view('admin-main-view')->with($data);
    }
    public function create(Request $request)
    {
        $data['companies'] = $this->CompanyHierarchyController->getCompanyHierarchy();
        $emp_attendance_record_id = $request->query('emp_attendance_record_id');

        if ($emp_attendance_record_id) {
            $query = AttendanceRecord::select(
                'emp_attendance_records.*',
                'emp_company_table.*'
            )
            ->leftJoin('emp_company_table', 'emp_attendance_records.employee_id', '=', 'emp_company_table.emp_comapny_job_id')
            ->where('emp_attendance_records.emp_attendance_record_id', $emp_attendance_record_id);
        
            $data['attendance'] = $query->first(); // Fetch a single record
            $data['edit'] = true; 
        } else {
            $data['edit'] = false; 
        }
                $data['page'] = "attendence.add_attendence_record";
        return view('admin-main-view')->with($data);
    }

    public function getEmployeesByBranch(Request $request)
{
    $branchId = $request->branch_id;

    // Ensure you're getting the branchId
    if (!$branchId) {
        return response()->json(['error' => 'Branch ID is required'], 400);
    }

    // Fetch employees based on branch_id
    $employees = DB::table('emp_company_table')
        ->where('company_branch_id', $branchId)
        ->get(['emp_comapny_job_id', 'employee_id']);

    if ($employees->isEmpty()) {
        return response()->json(['error' => 'No employees found for the given branch'], 404);
    }

    return response()->json($employees);
}

    
    public function storeOrUpdate(Request $request, $emp_attendance_record_id = null)
    {     
        $validated = $request->validate([
            'employee_id' => 'required',
            'date' => 'required|date',
            'check_in' => 'required',
            'check_out' => 'required|string|max:50',
            'status' => 'required',
        ]);

        if ($emp_attendance_record_id) {
            $attendance = AttendanceRecord::findOrFail($emp_attendance_record_id);
            $attendance->update($validated);
            $message = 'attendance updated successfully!';
        } else {
            AttendanceRecord::create($validated);
            $message = 'attendance created successfully!';
        }
        return redirect()->route('attendence-record.index')->with('success', $message);
    }

    public function destroy($attendence)
    {
        try {
            // Find the leave policy by ID
            $attendence = AttendanceRecord::findOrFail($attendence);
    
            // Check if the policy is already inactive
            if ($attendence->is_active == 0) {
                // If the policy is already inactive, redirect with a success message
                return redirect()->route('leave-policies.index')->with('success', 'The payroll is already inactive.');
            }
    
            // Mark the leave policy as inactive
            $attendence->is_active = 0;
            $attendence->save();
    
            // Redirect to the leave policies index with a success message
            return redirect()->route('attendence-record.index')->with('success', 'The Attendence record has been deactivated successfully.');
    
        } catch (\Illuminate\Database\Eloquent\ModelNotFoundException $e) {
            // If the policy is not found, redirect with an error message
            return redirect()->route('attendence-record.index')->with('error', 'Attendence record not found.');
        } catch (\Illuminate\Database\QueryException $e) {
            // If there is a database error, redirect with an error message
            return redirect()->route('attendence-record.index')->with('error', 'Database error: ' . $e->getMessage());
        } catch (\Exception $e) {
            // Catch any other exceptions
            return redirect()->route('attendence-record.index')->with('error', 'An unexpected error occurred: ' . $e->getMessage());
        }
    }
}
