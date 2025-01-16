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
        ->where('child_labour.is_active', 1); 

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
    
        $child_labour_id = $request->query('child_labour_id');
        if ($child_labour_id) {
            $query = ChildLabour::with(['company', 'branchEntity'])
                ->join('company_branch', 'company_branch.branch_entity_id', '=', 'child_labour.branch_entity_id') // Correct join with company_branch
                ->join('company', 'company.company_id', '=', 'company_branch.company_id') // Correct join with company
                ->where('child_labour.id', $child_labour_id)
                ->where('child_labour.is_active', 1);  // Added semicolon here
    
            $data['childLabour'] = $query->first();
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
            'month_year' => 'required',
            'date_of_birth' => 'required|date',
            'date_of_joining' => 'nullable|date',
            'daily_hours_of_work' => 'nullable|string|max:50',
            'nature_of_work' => 'nullable|string|max:255',
            'intervals_of_rest' => 'nullable|string|max:255',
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
    
    
    public function destroy($id)
    {
        try {
            // Find the leave policy by ID
            $child_labour = ChildLabour::findOrFail($id);
    
            // Check if the policy is already inactive
            if ($child_labour->is_active == 0) {
                // If the policy is already inactive, redirect with a success message
                return redirect()->route('child_labour.index')->with('success', 'The child Labour is already inactive.');
            }
    
            // Mark the leave policy as inactive
            $child_labour->is_active = 0;
            $child_labour->save();
    
            // Redirect to the leave policies index with a success message
            return redirect()->route('child_labour.index')->with('success', 'The child Labour record has been deactivated successfully.');
    
        } catch (\Illuminate\Database\Eloquent\ModelNotFoundException $e) {
            // If the policy is not found, redirect with an error message
            return redirect()->route('child_labour.index')->with('error', 'child Labour record not found.');
        } catch (\Illuminate\Database\QueryException $e) {
            // If there is a database error, redirect with an error message
            return redirect()->route('child_labour.index')->with('error', 'Database error: ' . $e->getMessage());
        } catch (\Exception $e) {
            // Catch any other exceptions
            return redirect()->route('child_labour.index')->with('error', 'An unexpected error occurred: ' . $e->getMessage());
        }
    }



    public function showDetails($child_labour_id)
    {
        // Fetch the child labour details along with related data
        $childLabour = ChildLabour::with(['company', 'branchEntity'])
            ->join('company_branch', 'company_branch.branch_entity_id', '=', 'child_labour.branch_entity_id')
            ->join('company', 'company.company_id', '=', 'company_branch.company_id')
            ->where('child_labour.id', $child_labour_id)
            ->where('child_labour.is_active', 1)
            ->first(); 
    
        // Check if the data exists and return as JSON
        if ($childLabour) {
            return response()->json($childLabour);
        } else {
            return response()->json(['error' => 'Child Labour not found'], 404);
        }
    }
    
    
}
