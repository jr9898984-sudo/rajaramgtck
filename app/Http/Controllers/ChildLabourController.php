<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\ChildLabour; // Assuming this is the model for child labour records

class ChildLabourController extends Controller
{
    protected $CompanyHierarchyController;

    public function __construct(CompanyHierarchyController $CompanyHierarchyController)
    {
        $this->CompanyHierarchyController = $CompanyHierarchyController;
    }
   

    // Display the list of child labour records
    public function index(Request $request)
{
    // Get company hierarchy
    $data['companies'] = $this->CompanyHierarchyController->getCompanyHierarchy();

    // Start building the query for ChildLabour with the required joins
    $query = ChildLabour::with(['company', 'branchEntity'])
        ->join('company_branch', 'company_branch.branch_entity_id', '=', 'child_labour.branch_entity_id') // Correct join with company_branch
        ->join('company', 'company.company_id', '=', 'company_branch.company_id') // Correct join with company
        ->where('child_labour.is_active', 1); // Filter by active child labour records

    // Apply additional filter for branch select if it is filled
    if ($request->filled('branchSelect')) {
        $query->where('child_labour.branch_entity_id', $request->get('branchSelect'));
    }

    // Get the filtered records
    $data['ChildLabour'] = $query->get();
    
    // Set page title or any other data if needed
    $data['page'] = "ChildLabourFormA.child_labour_form_a_list";

    // Return the view with the data
    return view('admin-main-view')->with($data);
}


    // Show the form to create a new child labour record
    public function create(Request $request)
    {
        $data['companies'] = $this->CompanyHierarchyController->getCompanyHierarchy();
    
        $child_labour_id = $request->query('suspension_id');
        if ($child_labour_id) {
            $query = ChildLabour::with(['company', 'branchEntity'])
                ->join('company_branch', 'company_branch.branch_entity_id', '=', 'child_labour.branch_entity_id') // Correct join with company_branch
                ->join('company', 'company.company_id', '=', 'company_branch.company_id') // Correct join with company
                ->where('child_labour.id', $child_labour_id)
                ->where('child_labour.is_active', 1);  // Added semicolon here
    
            $data['suspension'] = $query->first();
            $data['edit'] = true; 
        } else {
            $data['edit'] = false; 
        }
    
        $data['page'] = "ChildLabourFormA.add_child_labour_form_a";
        return view('admin-main-view')->with($data);
    }
    


    
    public function storeOrUpdate(Request $request, $child_labour_id = null)
    {

        // Merge the branch_entity_id with the request
        $request->merge([
            'branch_entity_id' => $request->input('branchSelect'),
        ]);
    
        // Validation rules
        $validatedData = $request->validate([
            'child_name' => 'required|string|max:255',
            'father_name' => 'required|string|max:255',
            'dob' => 'required|date',
            'date_of_joining' => 'nullable|date',
            'daily_work_hours' => 'nullable|string|max:50',
            'nature_of_work' => 'nullable|string|max:255',
            'rest_intervals' => 'nullable|string|max:255',
            'wages_paid' => 'nullable|string|max:255',
            'remarks' => 'nullable|string|max:255',
            'permanent_address' => 'nullable|string|max:500',
            'branch_entity_id' => 'required',  // Ensure branch_entity_id is validated after merge
        ]);
    
        // Check if it's an update or create operation
        if ($child_labour_id) {
            // Update existing child labour record
            $child_labour = ChildLabour::findOrFail($child_labour_id);
            $child_labour->update($validatedData);
            return redirect()->route('child_labour.index')->with('success', 'Child Labour information updated successfully.');
        } else {
            // Create new child labour record
            ChildLabour::create($validatedData);
            return redirect()->route('child_labour.index')->with('success', 'Child Labour information added successfully.');
        }
    }
    
    

    // Delete a record
    public function destroy($id)
    {
        $childLabour = ChildLabour::findOrFail($id);
        $childLabour->delete();

        return redirect()->route('child_labour.index')->with('success', 'Record deleted successfully.');
    }
}
