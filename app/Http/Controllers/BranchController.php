<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\BranchEntity;
use App\Models\CompanyModel;
use App\Models\CompanyEntity;

use App\Models\State;
use App\Models\City;
use App\Models\Zone;




class BranchController extends Controller
{
    public function index()
    {
        $data['page'] = "branch.branch_list";

        $data['companies'] = CompanyModel::where('status', 1)->get();
        if (isset($_GET['company_entity_id']))
        {
            $data['brachentity'] = BranchEntity::select(['company_branch.*', 'company_entity.company_id'])->join('company_entity', 'company_entity.company_entity_id', '=', 'company_branch.company_entity_id')->where('company_branch.company_entity_id', $_GET['company_entity_id'])->get();
            $data['entities']=CompanyEntity::select(['company_entity_id','entity_name'])->where('company_id',$data['brachentity'][0]->company_id)->get();
        }
        else
            $data['brachentity'] = BranchEntity::select(['company_branch.*', 'company_entity.company_id'])->join('company_entity', 'company_entity.company_entity_id', '=', 'company_branch.company_entity_id')->get();
        return view('admin-main-view')->with($data);
    }

    public function create()
    {
        $data['page'] = "branch.add_branch";
        $data['companies'] = CompanyModel::where('status', 1)->get();
        $data['states'] = State::select('id as state_id', 'state_name')->get();

        // Initialize cities as an empty array
        return view('admin-main-view')->with($data);
    }



    public function store(Request $request)
    {
        // Validate the incoming request
        $validated = $request->validate([
            'company_id' => 'required|string',
            'company_entity_id' => 'required|string',
            'registered_office_address' => 'required|string',
            'branch_name' => 'required|string',
            'branch_code' => 'required|string',
            'branch_city' => 'required|exists:cityes,id',
            'branch_state' => 'required|exists:states,id',  // Ensure the state exists in the states table
            'branch_address' => 'required|string',
            'number_of_states' => 'required|integer',
            'number_of_branch_offices' => 'required|integer',
            'gst_number' => 'required|regex:/^[0-9]{2}[A-Z]{5}[0-9]{4}[A-Z]{1}[1-9A-Z]{1}Z[0-9A-Z]{1}$/',
            'pf_code_number' => 'required|nullable|regex:/^[A-Z]{2}[A-Z]{3}[0-9]{7}[A-Z0-9]{0,3}$/',
            'pan' => 'nullable|regex:/^[A-Z]{5}[0-9]{4}[A-Z]{1}$/',
            'lin_number' => 'nullable|regex:/^[A-Z]{1}[0-9]{7}$/',
            'tan' => 'required|nullable|regex:/^[A-Z]{4}[0-9]{5}[A-Z]{1}$/',
            'incorporation_date' => 'required|date',
            'commencement_date' => 'required|date',
            'number_of_employees' => 'required|integer',
            'number_of_contractors' => 'required|integer',
            'number_of_contract_employees' => 'required|integer',
            'location_code' => 'required|string',
        ]);

        // Create and save the BranchEntity using mass assignment
        $branch = BranchEntity::create($validated);

        // Flash success message
        return redirect()->back()->with('success', 'Branch Entity has been added successfully.');
    }

    public function view()
    {
        $data['page'] = "branch.view_branch";
        $data['companies'] = CompanyModel::where('status', 1)->get();
        $data['brachentity'] = BranchEntity::all();
        return view('admin-main-view')->with($data);
    }
    public function getCompanyEntities($company_id)
    {
        $entities = CompanyEntity::where('company_id', $company_id)->get();
        return response()->json($entities);
    }
    public function show(string $id)
    {
        $data['page'] = "branch.add_branch";
        $data['edit'] = 1;
        $data['states'] = State::select('id as state_id', 'state_name')->get();

        $data['companies'] = CompanyModel::where('status', 1)->get();

        $data['branchData'] = BranchEntity::select(['company_branch.*','company.company_id'])
            ->join('company_entity', 'company_entity.company_entity_id', '=','company_branch.company_entity_id')
            ->join('company','company.company_id','=','company_entity.company_id')
            ->join('states','states.id','=','company_branch.branch_state')
            ->join('cityes','cityes.id','=','company_branch.branch_city')
            ->where('branch_entity_id',$id)->first();

            $data['entities']=CompanyEntity::select(['company_entity_id','entity_name'])->where('company_id',$data['branchData']->company_id)->get();
            $data['cities']=City::select(['id','city_name'])->where('state_id',$data['branchData']->branch_state)->get();
        return view('admin-main-view')->with($data);
    }


    public function createBranch()
    {
        // Fetch the companies and states
        $companies = CompanyModel::all();
        $states = State::select('id as state_id', 'state_name', 'zone_id')->get(); // Fetching state_id, state_name, and zone_id

        // Pass the data to the view
        return view('branch.create', compact('companies', 'states'));
    }
    public function edit($id)
    {
        $data['branchData'] = BranchEntity::findOrFail($id);
        $data['companies'] = CompanyModel::where('status', 1)->get();
        $data['states'] = State::select('id as state_id', 'state_name')->get(); // Fetching the states
        $data['cities'] = City::select('id as city_id', 'city_name')->get();
        $data['page'] = "branch.edit_branch";
        return view('admin-main-view')->with($data);
    }
    public function getCities($state_id)
    {
        $cities = City::where('state_id', $state_id)->get(['id as city_id', 'city_name']);
        return response()->json($cities);
    }


    public function getBranches($entityId)
    {
        // Fetch branches associated with the given entity ID
        $branches = BranchEntity::where('company_entity_id', $entityId)->get();

        // Return branches as a JSON response
        return response()->json($branches);
    }
    


}
