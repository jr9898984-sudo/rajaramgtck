<?php

namespace App\Http\Controllers;

use App\Http\Controllers\CompanyHierarchyController;
use App\Models\LeavePolicy;
use App\Models\LeaveTypes;
use Illuminate\Http\Request;

class LeavePolicyController extends Controller
{
    protected $CompanyHierarchyController;

    public function __construct(CompanyHierarchyController $CompanyHierarchyController)
    {
        $this->CompanyHierarchyController = $CompanyHierarchyController;
    }

    /**
     * Display a list of leave policies.
     */
    public function index()
    {
        // Fetch all leave policies with branch and leave type relations
        $data['leavePolicies'] = \App\Models\CompanyLeavePolicy::with(['branch', 'leaveType', 'earnedAccrualRules'])
           //->where('is_active', 1)
            ->get();

         $data['page'] = 'leave.branch-leave-policies-table';

        return view('admin-main-view')->with($data);
    }



    public function create(Request $request)
    {
        $data['StatesData'] = $this->CompanyHierarchyController->getStateWiseCompanyHierarchy();

        $data['leaveTypes'] = LeaveTypes::all();

        $data['page'] = "leave.create-leave-policy";
        return view('admin-main-view')->with($data);
    }


    public function storeOrUpdate(Request $request, $policy_id = null)
    {
       
        $validated = $request->validate([
            'branch' => 'required',
            'leave_policies' => 'required|array',
            'leave_policies.*.leave_type_id' => 'required|integer',
            'leave_policies.*.working_days' => 'required|integer',
            'leave_policies.*.credit_method' => 'required|string',
            'leave_policies.*.leave_credit_timing' => 'required|string',
            'leave_policies.*.credit_for_new_joiner' => 'required|string',
            'leave_policies.*.total_leave' => 'required|numeric',
            'leave_policies.*.min_service_days' => 'nullable|integer',
            'leave_policies.*.min_service_months' => 'nullable|integer',
            'leave_policies.*.probation_excluded' => 'nullable|boolean',
            'leave_policies.*.carry_forward' => 'required|boolean',
            'leave_policies.*.carry_forward_limit' => 'nullable|numeric',
        ]);

        $branchId = $request->input('branch');
        $created = 0;
        foreach ($request->input('leave_policies') as $policyInput) {
            $policyData = [
                'branch_id' => $branchId,
                'leave_type_id' => $policyInput['leave_type_id'],
                'working_days' => $policyInput['working_days'],
                'credit_method' => $policyInput['credit_method'],
                'leave_credit_timing' => $policyInput['leave_credit_timing'],
                'credit_for_new_joiner' => $policyInput['credit_for_new_joiner'],
                'min_service_days' => $policyInput['min_service_days'] ?? null,
                'min_service_months' => $policyInput['min_service_months'] ?? null,
                'probation_excluded' => $policyInput['probation_excluded'] ?? 0,
                'total_leave' => $policyInput['total_leave'],
                'carry_forward' => $policyInput['carry_forward'],
                'carry_forward_limit' => $policyInput['carry_forward_limit'] ?? null,
            ];

            $policy = \App\Models\CompanyLeavePolicy::create($policyData);
            $created++;

            // Handle accrual rules
            if (!empty($policyInput['accrual_rules']) && is_array($policyInput['accrual_rules'])) {
                foreach ($policyInput['accrual_rules'] as $rule) {
                    $policy->earnedAccrualRules()->create([
                        'min_working_days' => $rule['min_working_days'] ?? null,
                        'earned_leave' => $rule['earned_leave'] ?? null,
                    ]);
                }
            }
        }

        $message = $created > 1 ? 'Leave Policies created successfully!' : 'Leave Policy created successfully!';
        return redirect()->route('leave-policies.index')->with('success', $message);
    }

    /**
     * Delete a leave policy.
     */
    public function destroy($leavePolicy)
    {
        try {
            // Find the leave policy by ID
            $leavePolicy = LeavePolicy::findOrFail($leavePolicy);

            // Check if the policy is already inactive
            if ($leavePolicy->is_active == 0) {
                // If the policy is already inactive, redirect with a success message
                return redirect()->route('leave-policies.index')->with('success', 'The leave policy is already inactive.');
            }

            // Mark the leave policy as inactive
            $leavePolicy->is_active = 0;
            $leavePolicy->save();

            // Redirect to the leave policies index with a success message
            return redirect()->route('leave-policies.index')->with('success', 'The leave policy has been deactivated successfully.');

        } catch (\Illuminate\Database\Eloquent\ModelNotFoundException $e) {
            // If the policy is not found, redirect with an error message
            return redirect()->route('leave-policies.index')->with('error', 'Leave policy not found.');
        } catch (\Illuminate\Database\QueryException $e) {
            // If there is a database error, redirect with an error message
            return redirect()->route('leave-policies.index')->with('error', 'Database error: ' . $e->getMessage());
        } catch (\Exception $e) {
            // Catch any other exceptions
            return redirect()->route('leave-policies.index')->with('error', 'An unexpected error occurred: ' . $e->getMessage());
        }
    }

}
