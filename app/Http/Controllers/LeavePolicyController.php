<?php

namespace App\Http\Controllers;

use App\Http\Controllers\CompanyHierarchyController;
use App\Models\LeavePolicy;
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
        $data['companies'] = $this->CompanyHierarchyController->getCompanyHierarchy();

        $policy_id = $request->query('policy_id');
        if ($policy_id) {
            $data['leavePolicy'] = LeavePolicy::with(['company', 'companyEntity', 'branchEntity'])->find($policy_id);
            $data['edit'] = true; 
        } else {

            $data['edit'] = false; 

        }

        $data['page'] = "LeavePolicies.add_leave_policies";
        return view('admin-main-view')->with($data);
    }


    public function storeOrUpdate(Request $request, $policy_id = null)
    {
        
        $validated = $request->merge([
            'company_id' => $request->input('companySelect'),
            'company_entity_id' => $request->input('entitySelect'),
            'branch_entity_id' => $request->input('branchSelect'),
        ])->validate([
            'company_id' => 'required',
            'company_entity_id' => 'required',
            'branch_entity_id' => 'required',
            'leave_type' => 'required|string|max:50',
            'allowed_days_per_year' => 'required|integer|min:0',
            'carry_over_days' => 'nullable|integer|min:0',
        ]);

        if ($policy_id) {

            $leavePolicy = LeavePolicy::findOrFail($policy_id);
            $leavePolicy->update($validated);
            $message = 'Leave Policy updated successfully!';
        } else {
            LeavePolicy::create($validated);
            $message = 'Leave Policy created successfully!';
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
