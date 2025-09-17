<?php

namespace App\Http\Controllers;

use App\Models\CompanyLeavePolicy;
use Illuminate\Http\Request;
use App\Models\LeavePolicy;
use App\Models\EmpCompanyTable;
use App\Models\CompanyBranch;
use Illuminate\Support\Facades\DB;

class AssignBranchLeaveController extends Controller
{
    public function create()
    {
        $companyHierarchyController = new CompanyHierarchyController();

        $data['StatesData'] = $companyHierarchyController->getStateWiseCompanyHierarchy();

        return view('admin-main-view', [
            'page' => 'leave.assign-branch-leave',
            'StatesData' => $data['StatesData']
        ]);
    }

    public function store(Request $request)
    {
        $request->validate([
            'branch_id' => 'required|exists:company_branches,id',
            'employee_ids' => 'required|array',
            'employee_ids.*' => 'exists:emp_company_table,employee_id',
            'leave_policy_id' => 'required|exists:leave_policies,id',
        ]);

        $branchId = $request->branch_id;
        $employeeIds = $request->employee_ids;
        $leavePolicyId = $request->leave_policy_id;

        // Assign leave policy to selected employees in the branch
        DB::table('emp_company_table')
            ->whereIn('employee_id', $employeeIds)
            ->where('company_branch_id', $branchId)
            ->update(['leave_policy_id' => $leavePolicyId]);

        return redirect()->back()->with('success', 'Leave policy assigned successfully!');
    }

    // View employees per branch grouped by leave policy
    public function viewBranchLeave($branchId)
    {
        $branch = CompanyBranch::findOrFail($branchId);
        $leavePolicies = LeavePolicy::where('branch_id', $branchId)->get();
        $employees = EmpCompanyTable::where('company_branch_id', $branchId)
            ->with('leavePolicy')
            ->get();

        // Group employees by leave policy
        $grouped = [];
        foreach ($leavePolicies as $policy) {
            $grouped[$policy->id] = [
                'policy' => $policy,
                'employees' => $employees->where('leave_policy_id', $policy->id)
            ];
        }

        return view('admin-main-view', [
            'page' => 'leave.view-branch-leave',
            'branch' => $branch,
            'grouped' => $grouped
        ]);
    }


    public function getBranchData(Request $request)
    {
        $branchId = $request->input('branch_id');
        $employees = EmpCompanyTable::where('company_branch_id', $branchId)
            ->join('employee_personal_details', 'emp_company_table.employee_personal_id', '=', 'employee_personal_details.emp_per_id')
            ->get([
                'emp_company_table.employee_id as emp_company_id',
                'emp_company_table.employee_personal_id as employee_id',
                DB::raw("CONCAT(employee_personal_details.first_name, IFNULL(CONCAT(' ', employee_personal_details.last_name), '')) as employee_name")
            ]);
        $leavePolicies = CompanyLeavePolicy::where('branch_id', $branchId)->get();
        return response()->json([
            'employees' => $employees,
            'leavePolicies' => $leavePolicies,
        ]);
    }
}
