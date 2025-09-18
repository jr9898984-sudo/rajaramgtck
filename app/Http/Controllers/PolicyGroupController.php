<?php

namespace App\Http\Controllers;

use App\Models\PolicyGroup;
use App\Models\PolicyGroupLeaveType;
use App\Models\CompanyLeavePolicy;
use App\Models\CompanyBranch;
use Illuminate\Http\Request;

class PolicyGroupController extends Controller
{
    // AJAX endpoint to get leave policies for a branch

    // List all policy groups
    public function index()
    {
        $groups = PolicyGroup::with('leaveTypes.companyLeavePolicy')->get();
        return view('admin-main-view', [
            'page' => 'policy_groups.index',
            'groups' => $groups
        ]);
    }

    // Show form to create a new policy group
    public function create()
    {
        $CompanyHierarchyController = new CompanyHierarchyController();
        $data['StatesData'] = $CompanyHierarchyController->getStateWiseCompanyHierarchy();
        $leavePolicies = CompanyLeavePolicy::with('leaveType')->get();

        return view('admin-main-view', [
            'page' => 'policy_groups.create',
            'StatesData' => $data['StatesData'],
            'leavePolicies' => $leavePolicies
        ]);
    }


    public function getBranchLeavePolicies(Request $request)
    {
        $branchId = $request->input('branch_id');
        $leavePolicies = CompanyLeavePolicy::with('leaveType')->where('branch_id', $branchId)->get();
        return response()->json($leavePolicies);
    }

    // Store a new policy group
    public function store(Request $request)
    {

        $validated = $request->validate([
            'branch' => 'required|integer|exists:company_branch,branch_entity_id',
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'leave_policy_ids' => 'required|array',
            'leave_policy_ids.*' => 'integer|exists:company_leave_policies,id',
        ]);


        $group = PolicyGroup::create([
            'branch_id' => $validated['branch'],
            'name' => $validated['name'],
            'description' => $validated['description'] ?? null,
        ]);

        foreach ($validated['leave_policy_ids'] as $policyId) {
            PolicyGroupLeaveType::create([
                'policy_group_id' => $group->id,
                'company_leave_policy_id' => $policyId,
            ]);
        }

        return redirect()->route('policy-groups.index')->with('success', 'Policy group created successfully!');
    }

    // Show form to edit a policy group
    public function edit($id)
    {
        $group = PolicyGroup::with('leaveTypes')->findOrFail($id);
        $branches = CompanyBranch::all();
        $leavePolicies  = CompanyLeavePolicy::with('leaveType')->where('branch_id', $group->branch_id)->get();
        return view('admin-main-view', [
            'page' => 'policy_groups.edit',
            'group' => $group,
            'branches' => $branches,
            'leavePolicies' => $leavePolicies
        ]);
    }

    // Update a policy group
    public function update(Request $request, $id)
    {
        $validated = $request->validate([
            'branch_id' => 'required|integer|exists:company_branch,branch_entity_id',
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'leave_policy_ids' => 'required|array',
            'leave_policy_ids.*' => 'integer|exists:company_leave_policies,id',
        ]);

        $group = PolicyGroup::findOrFail($id);
        $group->update([
            'branch_id' => $validated['branch_id'],
            'name' => $validated['name'],
            'description' => $validated['description'] ?? null,
        ]);

        // Sync leave policies
        PolicyGroupLeaveType::where('policy_group_id', $group->id)->delete();
        foreach ($validated['leave_policy_ids'] as $policyId) {
            PolicyGroupLeaveType::create([
                'policy_group_id' => $group->id,
                'company_leave_policy_id' => $policyId,
            ]);
        }

        return redirect()->route('policy-groups.index')->with('success', 'Policy group updated successfully!');
    }
}
