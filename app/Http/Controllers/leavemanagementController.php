<?php

namespace App\Http\Controllers;

use App\Models\Employee;
use App\Models\leave_management;
use Illuminate\Support\Facades\DB;

use App\Models\TaxBenefits;
use Illuminate\Http\Request;

class leavemanagementController extends Controller
{  protected $CompanyHierarchyController;

    public function __construct(CompanyHierarchyController $CompanyHierarchyController)
    {
        $this->CompanyHierarchyController = $CompanyHierarchyController;
    }
    //
    
/**
     * Display a list of leave policies.
     */
   
     

     public function index(Request $request)
    {
        // Initialize data
        $data['companies'] = $this->CompanyHierarchyController->getCompanyHierarchy();
    
        // Set the page for the view
        $data['page'] = "leave management.leave_management_list";
    
        // Start building the query for payroll list
        $query = leave_management::select(
                'leave_management.*',
                'emp_company_table.employee_id',
                'emp_company_table.company_branch_id'  // Include company_branch_id from emp_company_table
            )
            ->leftJoin('emp_company_table', 'leave_management.employee_id', '=', 'emp_company_table.employee_personal_id')
            ->where('leave_management.is_active', 1);
    
        // Apply branch filter if provided
        if ($request->has('branchSelect') && !empty($request->branchSelect)) {
            $query->where('emp_company_table.company_branch_id', $request->branchSelect); // Filter by company_branch_id
        }
    
        // Execute the query and get payroll data
        $data['leavemanagement'] = $query->get();
    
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
            ->get(['employee_personal_id', 'employee_id']);
    
        if ($employees->isEmpty()) {
            return response()->json(['error' => 'No employees found for the given branch'], 404);
        }
    
        return response()->json($employees);
    }
   
    public function create(Request $request)
    {
        $data['companies'] = $this->CompanyHierarchyController->getCompanyHierarchy();
        
        $leave_id = $request->query('leave_id');
        if ($leave_id) {
            // Fetch existing leave management record
            $query = leave_management::select(
                'leave_management.*',
                'emp_company_table.*'
            )
            ->leftJoin('emp_company_table', 'leave_management.employee_id', '=', 'emp_company_table.employee_personal_id')
            ->where('leave_management.leave_id', $leave_id);
    
            $data['leavemanagement'] = $query->first(); // Fetch a single record
            $data['edit'] = true; 
        } else {
            $data['edit'] = false; 
        }
        
        $data['page'] = "leave management.add_leave_management";
        return view('admin-main-view')->with($data);
    }
    
     // Make sure to import the DB facade

    public function storeOrUpdate(Request $request, $leave_id = null)
    {
        // Validate input data
        $validated = $request->validate([
            'employee_id' => 'required',  // Ensure employee_id is provided
            'leave_type' => 'required|string|max:50',  // Assuming leave_type is a string with a max length of 50
            'start_date' => 'required|date',    // Ensure start_date is a valid date
            'end_date' => 'required|date|after_or_equal:start_date', // Ensure end_date is a valid date and not earlier than start_date
            // 'approval_status' => 'required', // Assuming approval_status is an integer (0 or 1)
        ]);
    
        // Start a database transaction for safe operations
        DB::beginTransaction();
    
        try {
            // Add employee_id to the validated data
            $validated['employee_id'] = $request->employee_id;
    
            // Handle store or update logic using DB facade
            if ($leave_id) {
                // Update existing record using DB query builder
                DB::table('leave_management')
                    ->where('leave_id', $leave_id)
                    ->update($validated);  // Update record in the database
                $message = 'Leave management updated successfully!';
            } else {
                // Insert new record using DB query builder
                DB::table('leave_management')->insert($validated);  // Insert into the database
                $message = 'Leave management created successfully!';
            }
    
            // Commit the transaction
            DB::commit();
            
        } catch (\Exception $e) {
            // Rollback the transaction in case of error
            DB::rollBack();
            // Optionally log the error
            \Log::error('Error in storeOrUpdate: '.$e->getMessage());
            return redirect()->route('leavemanage.index')->with('error', 'There was an error processing your request.');
        }
    
        // Redirect back to the index with a success message
        return redirect()->route('leavemanage.index')->with('success', $message);
    }
    
    public function destroy($leavemanagement)
    {
        try {
            // Find the leave policy by ID
            $leavemanagement = leave_management::findOrFail($leavemanagement);
    
            // Check if the policy is already inactive
            if ($leavemanagement->is_active == 0) {
                // If the policy is already inactive, redirect with a success message
                return redirect()->route('leavemanage.index')->with('success', 'The leavemanage  is already inactive.');
            }

            // Mark the leave policy as inactive
            $leavemanagement->is_active = 0;
            $leavemanagement->save();
   
            // Redirect to the leave policies index with a success message
            return redirect()->route('leavemanage.index')->with('success', 'The leavemanage has been deactivated successfully.');
    
        } catch (\Illuminate\Database\Eloquent\ModelNotFoundException $e) {
            // If the policy is not found, redirect with an error message
            return redirect()->route('leavemanage.index')->with('error', 'leavemanage not found.');
        } catch (\Illuminate\Database\QueryException $e) {
            // If there is a database error, redirect with an error message
            return redirect()->route('leavemanage.index')->with('error', 'Database error: ' . $e->getMessage());
        } catch (\Exception $e) {
            // Catch any other exceptions
            return redirect()->route('leavemanage.index')->with('error', 'An unexpected error occurred: ' . $e->getMessage());
        }
    }
    
    
     }
