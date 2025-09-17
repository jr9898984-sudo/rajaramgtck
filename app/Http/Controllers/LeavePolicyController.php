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
        // Fetch the company hierarchy data
        $data['companies'] = $this->CompanyHierarchyController->getCompanyHierarchy();

        // Initialize the query with relations and base filter
        $query = LeavePolicy::with(['company', 'companyEntity', 'branchEntity'])
            ->where('is_active', 1);

        // Optional filtering by branch_entity_id if provided in the request
        if (!empty(request('branchSelect'))) {
            $query->where('branch_entity_id', request('branchSelect'));
        }

        // Execute the query and fetch results
        $data['leavePolicies'] = $query->get();

        // Set the page for the view
        $data['page'] = "LeavePolicies.leave_policies_list";

        // Return the main admin view with the data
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
            'working_days' => 'required|integer',
            'leave_type_id' => 'required|integer',
            'credit_method' => 'required|string',
            'leave_credit_timing' => 'required|string',
            'credit_for_new_joiner' => 'required|string',
            'total_leave' => 'required|numeric',
            'min_service_days' => 'nullable|integer',
            'min_service_months' => 'nullable|integer',
            'probation_excluded' => 'nullable|boolean',
            'carry_forward' => 'required|boolean',
            'carry_forward_limit' => 'nullable|numeric',
        ]);

        $policyData = [
            'branch_id' => $request->input('branch'),
            'leave_type_id' => $request->input('leave_type_id'),
            'credit_method' => $request->input('credit_method'),
            'leave_credit_timing' => $request->input('leave_credit_timing'),
            'credit_for_new_joiner' => $request->input('credit_for_new_joiner'),
            'min_service_days' => $request->input('min_service_days'),
            'min_service_months' => $request->input('min_service_months'),
            'probation_excluded' => $request->input('probation_excluded', 0),
            'total_leave' => $request->input('total_leave'),
            'carry_forward' => $request->input('carry_forward'),
            'carry_forward_limit' => $request->input('carry_forward_limit'),
        ];

        if ($policy_id) {
            $policy = \App\Models\CompanyLeavePolicy::findOrFail($policy_id);
            $policy->update($policyData);
            $message = 'Leave Policy updated successfully!';
        } else {
            //dd($policyData);
            $policy = \App\Models\CompanyLeavePolicy::create($policyData);
            $message = 'Leave Policy created successfully!';
        }

        // Handle earned leave rules
        if ($request->has('earned_leave_rules')) {
            $policy->earnedAccrualRules()->delete(); // Remove old rules if updating
            foreach ($request->input('earned_leave_rules') as $rule) {
                $policy->earnedAccrualRules()->create([
                    'min_working_days' => $rule['min_working_days'] ?? null,
                    'earned_leave' => $rule['earned_leave'] ?? null,
                ]);
            }
        }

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
