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
 protected $CompanyHierarchyController;

    public function __construct(CompanyHierarchyController $CompanyHierarchyController)
    {
        $this->CompanyHierarchyController = $CompanyHierarchyController;
    }
    // List all employees with assigned policy group
    public function index(Request $request)
    {
        $companies = $this->CompanyHierarchyController->getCompanyHierarchy();

        $query = EmpCompanyTable::leftJoin('employee_personal_details', 'emp_company_table.employee_personal_id', '=', 'employee_personal_details.emp_per_id')
            ->leftJoin('company_branch', 'emp_company_table.company_branch_id', '=', 'company_branch.branch_entity_id')
            ->leftJoin('policy_groups', 'emp_company_table.policy_group_id', '=', 'policy_groups.id');

        if ($request->filled('branchSelect')) {
            $query->where('emp_company_table.company_branch_id', $request->get('branchSelect'));
        }

        $employees = $query->get([
            'emp_company_table.employee_id',
            'emp_company_table.employee_personal_id',
            'employee_personal_details.first_name as employee_name',
            'company_branch.branch_name',
            'policy_groups.name as policy_group_name',
            'emp_company_table.policy_group_id',
        ]);

        return view('admin-main-view', [
            'page' => 'leave.employee-assigned-leave',
            'employees' => $employees,
            'companies' => $companies
        ]);
    }

    // Show edit form for a single employee
    public function edit($employee_personal_id)
    {
        $employee = EmpCompanyTable::leftJoin('employee_personal_details', 'emp_company_table.employee_personal_id', '=', 'employee_personal_details.emp_per_id')
            ->leftJoin('company_branch', 'emp_company_table.company_branch_id', '=', 'company_branch.branch_entity_id')
            ->where('emp_company_table.employee_personal_id', $employee_personal_id)
            ->first([
                'emp_company_table.employee_id',
                'emp_company_table.employee_personal_id',
                'employee_personal_details.first_name as employee_name',
                'company_branch.branch_name',
                'emp_company_table.policy_group_id',
            ]);
        $policyGroups = \App\Models\PolicyGroup::all();
        return view('admin-main-view', [
            'page' => 'leave.edit-employee-assigned-leave',
            'employee' => $employee,
            'policyGroups' => $policyGroups
        ]);
    }

    // Update assigned policy group for an employee
    public function update(Request $request, $employee_personal_id)
    {
        $request->validate([
            'policy_group_id' => 'required|exists:policy_groups,id',
        ]);
        $emp = EmpCompanyTable::where('employee_personal_id', $employee_personal_id)->firstOrFail();
        $emp->policy_group_id = $request->policy_group_id;
        $emp->save();
        return redirect()->route('employee-assigned-leave.index')->with('success', 'Policy group updated for employee!');
    }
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
            'branch' => 'required|exists:company_branch,branch_entity_id',
            'employee_ids' => 'required|array',
            'employee_ids.*' => 'required|integer',
            'policy_group_id' => 'required|exists:policy_groups,id',
        ]);

        // Custom validation: employee_personal_id must exist in emp_company_table for the selected branch
        $branchId = $request->branch;
        $employeeIds = $request->employee_ids;
        $invalidEmployees = EmpCompanyTable::where('company_branch_id', $branchId)
            ->whereIn('employee_personal_id', $employeeIds)
            ->pluck('employee_personal_id')->toArray();
        if (count($invalidEmployees) !== count($employeeIds)) {
            return redirect()->back()->withErrors(['employee_ids' => 'One or more selected employees do not belong to the selected branch.'])->withInput();
        }

        $branchId = $request->branch;
        $employeeIds = $request->employee_ids;
        $leavePolicyId = $request->policy_group_id;

        // Assign leave policy to selected employees in the branch
        DB::table('emp_company_table')
            ->whereIn('employee_personal_id', $employeeIds)
            ->where('company_branch_id', $branchId)
            ->update(['policy_group_id' => $leavePolicyId]);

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
        $policyGroups = \App\Models\PolicyGroup::where('branch_id', $branchId)->get();
        return response()->json([
            'employees' => $employees,
            'policyGroups' => $policyGroups,
        ]);
    }
}
