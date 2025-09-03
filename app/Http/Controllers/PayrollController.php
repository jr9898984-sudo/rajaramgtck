<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Models\EmpJobDetail;
use App\Models\PayrollModel;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class PayrollController extends Controller
{
    protected $CompanyHierarchyController;

    public function __construct(CompanyHierarchyController $CompanyHierarchyController)
    {
        $this->CompanyHierarchyController = $CompanyHierarchyController;
    }
    public function index(Request $request)
    {
        // Initialize data
        $data['companies'] = $this->CompanyHierarchyController->getCompanyHierarchy();
    
        // Set the page for the view
        $data['page'] = "payrolls.payroll_list";
    
        // Start building the query for payroll list
        $query = PayrollModel::select(
                'payrolls.*',
                'emp_company_table.employee_id',
                'emp_company_table.company_branch_id'  // Include company_branch_id from emp_company_table
            )
            ->leftJoin('emp_company_table', 'payrolls.employee_id', '=', 'emp_company_table.employee_personal_id')
            ->where('payrolls.is_active', 1);
    
        // Apply branch filter if provided
        if ($request->has('branchSelect') && !empty($request->branchSelect)) {
            $query->where('emp_company_table.company_branch_id', $request->branchSelect); // Filter by company_branch_id
        }
    
        // Execute the query and get payroll data
        $data['payroll'] = $query->get();
    
        return view('admin-main-view')->with($data);
    }
    

    public function create(Request $request)
    {
        $data['companies'] = $this->CompanyHierarchyController->getCompanyHierarchy();
        
        $payroll_id = $request->query('payroll_id');
        if ($payroll_id) {
            $query = PayrollModel::select(
                'payrolls.*',
                'emp_company_table.*'
            )
            ->leftJoin('emp_company_table', 'payrolls.employee_id', '=', 'emp_company_table.employee_personal_id')
            ->where('payrolls.payroll_id', $payroll_id);
        
            $data['payroll'] = $query->first(); // Fetch a single record
            $data['edit'] = true; 
        } else {
            $data['edit'] = false; 
        }
        
        $data['page'] = "payrolls.add_payroll";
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

    
    public function storeOrUpdate(Request $request, $payroll_id = null)
    {     
        $validated = $request->validate([
            'employee_id' => 'required',
            'payroll_month' => 'required|date_format:Y-m',
            'gross_salary' => 'required',
            'deductions' => 'required|string|max:50',
            'net_salary' => 'required|integer',
            'pay_date' => 'nullable|date',
        ]);
        if ($payroll_id) {
            $payroll = PayrollModel::findOrFail($payroll_id);
            $payroll->update($validated);
            $message = 'Payroll updated successfully!';
        } else {
            PayrollModel::create($validated);
            $message = 'Payroll created successfully!';
        }
        return redirect()->route('payroll.index')->with('success', $message);
    }

    public function destroy($payroll)
    {
        try {
            // Find the leave policy by ID
            $payroll = PayrollModel::findOrFail($payroll);
    
            // Check if the policy is already inactive
            if ($payroll->is_active == 0) {
                // If the policy is already inactive, redirect with a success message
                return redirect()->route('leave-policies.index')->with('success', 'The payroll is already inactive.');
            }
    
            // Mark the leave policy as inactive
            $payroll->is_active = 0;
            $payroll->save();
    
            // Redirect to the leave policies index with a success message
            return redirect()->route('payroll.index')->with('success', 'The payroll has been deactivated successfully.');
    
        } catch (\Illuminate\Database\Eloquent\ModelNotFoundException $e) {
            // If the policy is not found, redirect with an error message
            return redirect()->route('payroll.index')->with('error', 'payroll not found.');
        } catch (\Illuminate\Database\QueryException $e) {
            // If there is a database error, redirect with an error message
            return redirect()->route('payroll.index')->with('error', 'Database error: ' . $e->getMessage());
        } catch (\Exception $e) {
            // Catch any other exceptions
            return redirect()->route('payroll.index')->with('error', 'An unexpected error occurred: ' . $e->getMessage());
        }
    }
}