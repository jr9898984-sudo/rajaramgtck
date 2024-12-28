<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\LeaveTypes;

class LeaveTypesController extends Controller
{
    protected $CompanyHierarchyController;

    public function __construct(CompanyHierarchyController $CompanyHierarchyController)
    {
        $this->CompanyHierarchyController = $CompanyHierarchyController;
    }

    /**
     * Display a listing of leave types.
     */
    public function index()
    {
      
        $data['companies'] = $this->CompanyHierarchyController->getCompanyHierarchy();

        // Retrieve active leave types with filters if applied
        $query = LeaveTypes::with(['company', 'companyEntity', 'branchEntity'])
            ->where('is_active', 1);

        if (request('branchSelect')) {
            $query->where('branch_entity_id', request('branchSelect'));
        }

        $data['leavetypes'] = $query->get();
        
        $data['page'] = 'LeavePolicies.list_leave_types';

        return view('admin-main-view')->with($data);
    }

    /**
     * Show the form for creating or editing a leave type.
     */
    public function create(Request $request)
    {
        
        $data['companies'] = $this->CompanyHierarchyController->getCompanyHierarchy();

        $leavetype_id = $request->query('leavetype_id');
        if ($leavetype_id) {
            $data['leavetypes'] = LeaveTypes::with(['company', 'companyEntity', 'branchEntity'])->find($leavetype_id);
            $data['edit'] = true;
        } else {
            $data['edit'] = false;
        }

        $data['page'] = 'LeavePolicies.add_leave_type';
        return view('admin-main-view')->with($data);
    }

    /**
     * Store a newly created leave type.
     */
    public function storeOrUpdate(Request $request, $leavetype_id = null)
    {
    
        $validated = $request->merge([
            'company_id' => $request->input('companySelect'),
            'company_entity_id' => $request->input('entitySelect'),
            'branch_entity_id' => $request->input('branchSelect'),
        ])->validate([
            
            'company_id' => 'required',
            'company_entity_id' => 'required',
            'branch_entity_id' => 'required',
            'leave_type_names' => 'required|string|max:255',
            
        ]);
     
      

        if ($leavetype_id) {

            $leaveType = LeaveTypes::findOrFail($leavetype_id);
            $leaveType->update($validated);
            $message = 'Leave type updated successfully!';
        } else {
            LeaveTypes::create($validated);
            $message = 'Leave type created successfully!';
        }
        return redirect()->route('leavetypes.index')->with('success', $message);
    }

    /**
     * Delete a leave type.
     */
  
    public function destroy($leavetypes)
    {
        try {
            // Find the leave policy by ID
            $leavetypes = LeaveTypes::findOrFail($leavetypes);
    
            // Check if the policy is already inactive
            if ($leavetypes->is_active == 0) {
                // If the policy is already inactive, redirect with a success message
                return redirect()->route('leavetypes.index')->with('success', 'The leave types is already inactive.');
            }
    
            // Mark the leave policy as inactive
            $leavetypes->is_active = 0;
            $leavetypes->save();
    
            // Redirect to the leave policies index with a success message
            return redirect()->route('leavetypes.index')->with('success', 'The leave types has been deactivated successfully.');
    
        } catch (\Illuminate\Database\Eloquent\ModelNotFoundException $e) {
            // If the policy is not found, redirect with an error message
            return redirect()->route('leavetypes.index')->with('error', 'Leave type not found.');
        } catch (\Illuminate\Database\QueryException $e) {
            // If there is a database error, redirect with an error message
            return redirect()->route('leavetypes.index')->with('error', 'Database error: ' . $e->getMessage());
        } catch (\Exception $e) {
            // Catch any other exceptions
            return redirect()->route('leavetypes.index')->with('error', 'An unexpected error occurred: ' . $e->getMessage());
        }
    }
}
