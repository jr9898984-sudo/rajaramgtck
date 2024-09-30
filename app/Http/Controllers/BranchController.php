<?php
namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\BranchEntity;
use App\Models\CompanyModel;

class BranchController extends Controller
{
    public function index()
    {
        $data['page'] = "branch.branch_list";
        return view('admin-main-view')->with($data);
    }

    public function create()
    {
        $data['page'] = "branch.add_branch";
        $data['companies'] = CompanyModel::where('status', 1)->get();
        return view('admin-main-view')->with($data);
    }
    public function store(Request $request)
    {
       
        // Validate the incoming request
        $validated = $request->validate([
            'company_entity_id' => 'required|integer',
            'registered_office_address' => 'required|string|max:255',
            'branch_name' => 'required|string|max:255',
            'branch_code' => 'required|string|max:255',
            'branch_city' => 'required|string|max:255',
            'branch_state' => 'required|string|max:255',
            'branch_address' => 'required|string|max:255',
            'number_of_states' => 'required|integer',
            'number_of_branch_offices' => 'required|integer',
            'gst_number' => 'required|string|max:255',
            'pf_code_number' => 'nullable|string|max:255',
            'pan' => 'nullable|string|max:255',
            'lin_number' => 'nullable|string|max:255',
            'tan' => 'nullable|string|max:255',
            'incorporation_date' => 'required|date',
            'commencement_date' => 'required|date',
            'number_of_employees' => 'required|integer',
            'number_of_contractors' => 'required|integer',
            'number_of_contract_employees' => 'required|integer',
            'location_code' => 'required|string|max:255',
        ]);

        // Create a new BranchEntity record 
        // Create and save the entity

        // Fill the entity fields with the validated request data

        $branch = new BranchEntity();
        $branch->company_entity_id = $validated['company_entity_id'];
        $branch->registered_office_address = $validated['registered_office_address'];
        $branch->branch_name = $validated['branch_name'];
        $branch->branch_code = $validated['branch_code'];
        $branch->branch_city = $validated['branch_city'];
        $branch->branch_state = $validated['branch_state'];
        $branch->branch_address = $validated['branch_address'];
        $branch->number_of_states = $validated['number_of_states'];
        $branch->number_of_branch_offices = $validated['number_of_branch_offices'];
        $branch->gst_number = $validated['gst_number'];
        $branch->pf_code_number = $validated['pf_code_number'];
        $branch->pan = $validated['pan'];
        $branch->lin_number = $validated['lin_number'];
        $branch->tan = $validated['tan'];
        $branch->incorporation_date = $validated['incorporation_date'];
        $branch->commencement_date = $validated['commencement_date'];
        $branch->number_of_employees = $validated['number_of_employees'];
        $branch->number_of_contractors = $validated['number_of_contractors'];
        $branch->number_of_contract_employees = $validated['number_of_contract_employees'];
        $branch->location_code = $validated['location_code'];

        // Save the branch entity to the database
        $branch->save();
        // Flash success message
        session()->flash('success', 'Entity added successfully!');

        // Redirect or return a response
        return redirect()->back()->with('success', 'Branch Entity has been added successfully.');
    }
}
