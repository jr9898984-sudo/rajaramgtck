<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\BranchEntity;
use App\Models\CompanyModel;
use App\Models\CompanyEntity;

use App\Models\State;
use App\Models\City;
use App\Models\Zone;

use App\Models\ServiceType;

class BranchController extends Controller
{
    public function index()
    {
        $data['page'] = "branch.branch_list";

        $data['companies'] = CompanyModel::where('status', 1)->orderBy('company_name','asc')->get();
        $data['entities'] = CompanyEntity::select('company_entity_id', 'entity_name')->get();
        if (isset($_GET['company_entity_id']))
        {
            $data['brachentity'] = BranchEntity::select(['company_branch.*', 'company_entity.company_id'])->join('company_entity', 'company_entity.company_entity_id', '=', 'company_branch.company_entity_id')->where('company_branch.company_entity_id', $_GET['company_entity_id'])->get();
            if(sizeof($data['brachentity'])>0)
            {
                $data['entities']=CompanyEntity::select(['company_entity_id','entity_name'])->where('company_id',$data['brachentity'][0]->company_id)->get();
            }

            else{

            }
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
        $data['servicetype'] = ServiceType::all()->where('is_active',1);

        // Initialize cities as an empty array
        return view('admin-main-view')->with($data);
    }
            


    public function store(Request $request)
    {
        // Validate the incoming request
        $validated = $request->validate([
            'company_id' => 'required|integer',
            'company_entity_id' => 'required|integer',
            'branch_name' => 'required|string',
            'branch_code' => 'required|string',
            'branch_city_id' => 'required|exists:cityes,id',
            'branch_state_id' => 'required|exists:states,id',  // Ensure the state exists in the states table
            'branch_address' => 'required|string',
            'commencement_date' => 'required|date',
            'branch_category_id'=>'required|integer',
            'location_code' => 'required|string',
        ]);
      //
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
    // public function show(string $id)
    // {
    //     $data['page'] = "branch.add_branch";
    //     $data['edit'] = 1;
    //     $data['states'] = State::select('id as state_id', 'state_name')->get();

    //     $data['servicetype'] =ServiceType::all()->where('is_active',1);

    //     $data['companies'] = CompanyModel::where('status', 1)->get();

    //     $data['branchData'] = BranchEntity::select(['company_branch.*','company.company_id'])
    //         ->join('company_entity', 'company_entity.company_entity_id', '=','company_branch.company_entity_id')
    //         ->join('company','company.company_id','=','company_entity.company_id')
    //         ->join('states','states.id','=','company_branch.branch_state_id')
    //         ->join('cityes','cityes.id','=','company_branch.branch_city_id')
    //         ->where('branch_entity_id',$id)->first();

    //         $data['entities']=CompanyEntity::select(['company_entity_id','entity_name'])->where('company_id',$data['branchData']->company_id)->get();
    //         $data['cities']=City::select(['id','city_name'])->where('state_id',$data['branchData']->branch_state_id)->get();
    //     return view('admin-main-view')->with($data);
    // }



    
     public function show(string $id)
    {
        $data['page'] = "branch.add_branch";
        $data['edit'] = 1;
    
        // Get the list of all states for dropdown
        $data['states'] = State::select('id as state_id', 'state_name')->get();
    
        // Get active service types for dropdown
        $data['servicetype'] = ServiceType::where('is_active', 1)->get();
         
        // Get the list of companies for dropdown
        
        $data['companies'] = CompanyModel::where('status', 1)->orderBy('company_name','asc')->get();

        // Fetch branch details with the necessary joins
       
            $data['branchData'] = BranchEntity::select(['company_branch.*', 'company.company_name', 'states.state_name', 'cityes.city_name','company_entity.entity_name','service_types.service_type_name'])
            ->join('company_entity', 'company_entity.company_entity_id', '=', 'company_branch.company_entity_id')
            ->join('company', 'company.company_id', '=', 'company_entity.company_id')
            ->join('states', 'states.id', '=', 'company_branch.branch_state_id')
            ->join('cityes', 'cityes.id', '=', 'company_branch.branch_city_id') // Use correct table name
            ->join('service_types', 'service_types.service_type_id', '=', 'company_branch.branch_category_id') 
            ->where('branch_entity_id', $id)
            ->first();
    
        // Check if branch data exists
        if (!$data['branchData']) {
            return redirect()->back()->withErrors(['Branch not found.']);
        }
        // dd($data['branchData']);
        // Fetch the list of entities for the selected company
       $data['entities'] = CompanyEntity::select('company_entity_id', 'entity_name')->get();


        // Fetch cities based on the selected state
        $data['cities'] = City::select('id', 'city_name')
            ->where('state_id', $data['branchData']->branch_state_id)
            ->get();
    
        // Return the view with the data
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
        $data['servicetype'] = ServiceType::select('id as service_type_id', 'service_type_name')->get();

        $data['page'] = "branch.edit_branch";

        return view('admin-main-view')->with($data);
    }
    public function getCities($state_id)
    {
        $cities = City::where('state_id', $state_id)->get(['id as city_id', 'city_name']);
        return response()->json($cities);
    }
    public function showUploadForm()
    {
        $data['page'] = "branch.upload_branch";
        $data['companies'] = CompanyModel::where('status', 1)->get();
        return view('admin-main-view')->with($data);
    }
    public function getBranches($entityId)
    {
        // Fetch branches associated with the given entity ID
        $branches = BranchEntity::where('company_entity_id', $entityId)->get();

        // Return branches as a JSON response
        return response()->json($branches);
    }

   
    public function showCompanyEntity($id)
{
    // Set the view page
    $data['page'] = "branch.view_branches";

    // Fetch all states for dropdown
    $data['states'] = State::select('id as state_id', 'state_name')->get();

    // Fetch active service types
    $data['servicetype'] = ServiceType::where('is_active', 1)->get();

    // Fetch active companies
    $data['companies'] = CompanyModel::where('status', 1)->get();

    // Retrieve branch data with joins
    $data['branchData'] = BranchEntity::select(['company_branch.*', 'company.company_name', 'states.state_name', 'cityes.city_name','company_entity.entity_name','service_types.service_type_name'])
        ->join('company_entity', 'company_entity.company_entity_id', '=', 'company_branch.company_entity_id')
        ->join('company', 'company.company_id', '=', 'company_entity.company_id')
        ->join('states', 'states.id', '=', 'company_branch.branch_state_id')
        ->join('cityes', 'cityes.id', '=', 'company_branch.branch_city_id') // Use correct table name
        ->join('service_types', 'service_types.service_type_id', '=', 'company_branch.branch_category_id') 
        ->where('branch_entity_id', $id)
        ->first();

    // Check if branch data exists
    if (!$data['branchData']) {
        return redirect()->back()->withErrors(['Branch not found.']);
    }

    // Retrieve associated entities
    $data['entities'] = CompanyEntity::select(['company_entity_id', 'entity_name'])
        ->where('company_id', $data['branchData']->company_id)
        ->get();

    // Fetch cities based on the branch's state
    $data['cities'] = City::select(['id', 'city_name'])
        ->where('state_id', $data['branchData']->branch_state_id)
        ->get();

    // Render the view with data
    return view('admin-main-view')->with($data);
}

    
    
    }





