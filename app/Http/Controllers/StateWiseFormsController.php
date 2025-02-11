<?php

namespace App\Http\Controllers;

use App\Models\StateWiseAllForms;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\DB;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;


class StateWiseFormsController extends Controller
{
    //
    protected $CompanyHierarchyController;

    public function __construct(CompanyHierarchyController $CompanyHierarchyController)
    {
        $this->CompanyHierarchyController = $CompanyHierarchyController;
    }
    // public function index(Request $request)
    // {
    //     $data['companies'] = $this->CompanyHierarchyController->getCompanyHierarchy();
    
    //     // Fetch state_wise_forms data
    //     $query = DB::table('state_wise_forms')
    //         ->select('state_wise_forms.*') // Select all columns from state_wise_forms
    //         ->where('state_wise_forms.is_active', 1); // Only get active records
    
    //     $data['statewise'] = $query->get();
    //     $data['page'] = "StateWisePdf.state_wise_list";
    
    //     return view('admin-main-view', $data);
    // }
    public function index(Request $request)
    {
        // Fetch only states that exist in state_wise_forms
        $data['states'] = DB::table('states')
            ->join('state_wise_forms', 'states.id', '=', 'state_wise_forms.state_id')
            ->where('state_wise_forms.is_active', 1)
            ->select('states.id', 'states.state_name')
            ->distinct()
            ->get();
    
        // Fetch only form names that exist in state_wise_forms
        $data['formNames'] = DB::table('state_wise_forms')
            ->where('is_active', 1)
            ->select('form_name')
            ->distinct()
            ->get();
    
        // Fetch companies if needed
        $data['companies'] = $this->CompanyHierarchyController->getCompanyHierarchy();
    
        // Query to fetch data with filters applied
        $query = DB::table('state_wise_forms')
            ->select('state_wise_forms.*', 'states.state_name')
            ->join('states', 'state_wise_forms.state_id', '=', 'states.id')
            ->where('state_wise_forms.is_active', 1);
    
        // Apply state_id filter if provided
        if ($request->filled('state_id')) {
            $query->where('state_wise_forms.state_id', $request->get('state_id'));
        }
    
        // Apply form_name filter if provided
        if ($request->filled('form_name')) {
            $query->where('state_wise_forms.form_name', 'like', '%' . $request->get('form_name') . '%');
        }
    
        // Execute the query and get the results
        $data['statewise'] = $query->get();
        $data['page'] = "StateWisePdf.state_wise_list";
    
        return view('admin-main-view', $data);
    }
    
    public function create(Request $request)
{
    // Fetch the companies for the view
    $data['companies'] = $this->CompanyHierarchyController->getCompanyHierarchy();

    // Fetch all states for the dropdown
    $data['states'] = DB::table('states')->get();  // Assuming you have a 'states' table

    $id = $request->query('id');

    if ($id) {
        // Fetch data only from state_wise_forms table
        $data['statewise'] = StateWiseAllForms::find($id);
        $data['edit'] = true;
    } else {
        $data['statewise'] = null; // Default to null if no id is provided
        $data['edit'] = false;
    }

    // Page identifier for the view
    $data['page'] = "StateWisePdf.add_state_wise_form";

    return view('admin-main-view')->with($data);
}

    public function storeOrUpdate(Request $request, $id = null)
    {
        // Set validation rules for 'form_prefix' field
        $formPrefixRules = ['required', 'string', 'min:4', 'max:4'];
    
        // If editing an existing record, exclude the current 'form_prefix' from unique validation
        if ($id) {
            $formPrefixRules[] = Rule::unique('state_wise_forms')->ignore($id);
        } else {
            // Apply unique validation if it's a new record
            $formPrefixRules[] = 'unique:state_wise_forms';
        }
    
        // Validate the request
        $validated = $request->validate([
            'form_name'   => 'required|string|max:255',
            'state_id'    => 'required|exists:states,id',
            'form_prefix' => $formPrefixRules,  // Apply conditional unique validation for form_prefix
            'html_form_name' => 'required|string|max:255'
        ]);
        if ($id) {
            // Update the state-wise form if ID is provided
            $statewise = StateWiseAllForms::findOrFail($id); // Ensure valid ID
            $statewise->update($validated); // Update the record with validated data
            $message = 'State wise form updated successfully!';
        } else {
            // Create a new state-wise form if no ID is provided
            StateWiseAllForms::create($validated); // Create a new record with validated data
            $message = 'State wise form created successfully!';
        }
    
        return redirect()->route('statewise-form.index')->with('success', $message);
    }
    
public function destroy($id)
{
    // Find the record and delete
    $statewiseForm = StateWiseAllForms::findOrFail($id); // Use your correct model
    $statewiseForm->delete();

    return redirect()->route('statewise-form.index')->with('success', 'State wise form deleted successfully!');
}
   
}    
