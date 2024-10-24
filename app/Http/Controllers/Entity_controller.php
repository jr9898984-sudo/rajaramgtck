<?php

namespace App\Http\Controllers;
use App\Models\CompanyType;

use App\Models\BranchEntity;
use App\Models\City;
use App\Models\CompanyEntity; // Import the model
use App\Models\CompanyModel;
use Illuminate\Http\Request;
use App\Models\State;


class Entity_controller extends Controller
{
    function index()
    {
        $data['page'] = "entity.entity_list";
        $data['companies'] = CompanyModel::all()->where('status', 1);
        if (isset($_GET['company_id']))
            $data['entity'] = CompanyEntity::select(['company_entity.*', 'company.prefix'])->withCount('branches')->join('company', 'company.company_id', '=', 'company_entity.company_id')->where('company_entity.company_id', $_GET['company_id'])->get();
        else
            $data['entity'] = CompanyEntity::select(['company_entity.*', 'company.prefix'])->withCount('branches')->join('company', 'company.company_id', '=', 'company_entity.company_id')->get();
        return view('admin-main-view')->with($data);
    }



    function create()
    {
        $data['page'] = "entity.add_entity";
        $data['companies'] = CompanyModel::all()->where('status', 1);
        $data['companies_types'] = CompanyType::all()->where ('is_active',1);
        $data['states'] = State::select('id as state_id', 'state_name')->get();
        return view('admin-main-view')->with($data);
    }
  
    // public function show(string $id)
    // {
    //     $data['page'] = "entity.add_entity";
    //     $data['edit'] = 1;
    //     $data['states'] = State::select('id as state_id', 'state_name')->get();
    //     $data['cities'] = City::select('id as city_id', 'city_name')->get();
       

    //     $data['companies'] = CompanyModel::where('status', 1)->get();
    //     $data['companies_types'] = CompanyType::all()->where ('is_active',1);
    //     $data['companyData'] = CompanyEntity::all();
    //     // dd($data['companyData']);
    //     return view('admin-main-view')->with($data);

    // }


public function show(string $id)
{
    $data['page'] = "entity.add_entity";
    $data['edit'] = 1;

    // Fetch all states for dropdown
    $data['states'] = State::select('id as state_id', 'state_name')->get();

    // Fetch specific company entity based on $id
    $data['companyData'] = CompanyEntity::where('company_entity_id', $id)->first(); // Fetch a single entity

    // Check if the entity was found
    if (!$data['companyData']) {
        return redirect()->back()->withErrors(['Company entity not found.']);
    }

    // Fetch cities based on the entity's state_id
    $data['cities'] = City::select('id as city_id', 'city_name')
        ->where('state_id', $data['companyData']->entity_state_id) // Assuming 'branch_state_id' exists in CompanyEntity
        ->get();

    // Fetch active companies and company types
    $data['companies'] = CompanyModel::where('status', 1)->get();
    $data['companies_types'] = CompanyType::where('is_active', 1)->get();

    // Debugging output to check if branch_city_id and cities are correct
    // dd($data['companyData']->branch_city_id, $data['cities']);

    // Render the view with data
    return view('admin-main-view')->with($data);
}







    public function store(Request $request)
    {
        // Validate the input data
        $entityCount=CompanyEntity::all()->where('company_id',$request->company_id)->count();
        $prefix=CompanyModel::find($request->company_id,'prefix');

        $request->validate([
            'company_id' => 'required',
            'entity_name' => 'required',
            'entity_reg_office_address' => 'required',

            'entity_state_id' =>  'required|exists:states,id',
            'entity_city_id' =>  'required|exists:cityes,id',
            'gst_number' => 'required|regex:/^[0-9]{2}[A-Z]{5}[0-9]{4}[A-Z]{1}[1-9A-Z]{1}Z[0-9A-Z]{1}$/',
            'pf_code_number' => 'required |nullable|regex:/^[A-Z]{2}[A-Z]{3}[0-9]{7}[A-Z0-9]{0,3}$/',
            'pan' => 'required|nullable|regex:/^[A-Z]{5}[0-9]{4}[A-Z]{1}$/',
            'lin_number' => 'required|nullable|regex:/^[A-Z]{1}[0-9]{7}$/',
            'tan' => 'required|nullable|regex:/^[A-Z]{4}[0-9]{5}[A-Z]{1}$/',
            'incorporation_date' => 'required|date',
            'commencement_date' => 'required|date',
          
             'entity_type_id' => 'required|integer',


            'director_name' => 'required',

        ]);



        // Create and save the entity
        $entity = new CompanyEntity(); // Use the correct model

        // Fill the entity fields with the validated request data

        $entity->company_id = $request->company_id;
        $entity->entity_name = $request->entity_name;
        $entity->entity_reg_office_address = $request->entity_reg_office_address;
        $entity->entity_state_id = $request->entity_state_id;
        $entity->entity_city_id = $request->entity_city_id;
       
        $entity->gst_number = $request->gst_number;
        $entity->pf_code_number = $request->pf_code_number;
        $entity->pan = $request->pan;

        $entity->lin_number = $request->lin_number;
        $entity->tan = $request->tan;
        $entity->incorporation_date = $request->incorporation_date;
        $entity->commencement_date = $request->commencement_date;
        $entity->entity_type_id = $request->entity_type_id;
       
        $entity->director_name = $request->director_name;
        $entity->save();







        // Flash success message
        return redirect('/company-entity')->with('message', 'Company Entity successfully created');
    }

    public function getCompanyEntities($company_id)
    {
        $entities = CompanyEntity::where('company_id', $company_id)->get();
        return response()->json($entities);
    }
    public function getAllCompany()
    {
        $companies = CompanyModel::all();
        return response()->json($companies);
    }
    public function view()
    {
        $data['page'] = "company.view_entity";
        $data['companies'] = CompanyModel::all()->where('status', 1);
        $data['entity'] = CompanyEntity::all();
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
    public function showUploadForm()
    {
        $data['page'] = "entity.upload_entity";
        $data['companies'] = CompanyModel::all()->where('status', 1);
        return view('admin-main-view')->with($data);
    }
    
    public function showCompanyEntity($id)
    {
        // Set the view page
        $data['page'] = "entity.view_entities";
    
        // Retrieve the company entity data with correct table and column names
        $data['companyData'] = CompanyEntity::select(
                'company_entity.*', 
                'states.state_name', 
                'cityes.city_name',  // Make sure 'cityes' is the correct table name
                'company_types.company_type_name',  // Adjust according to your table structure
                'company.company_name'
            )
            ->leftJoin('states', 'company_entity.entity_state_id', '=', 'states.id')
            ->leftJoin('cityes', 'company_entity.entity_city_id', '=', 'cityes.id') // Make sure this is correct
            ->leftJoin('company_types', 'company_entity.entity_type_id', '=', 'company_types.company_type_id') // Ensure you are using the correct column
            ->leftJoin('company', 'company_entity.company_id', '=', 'company.company_id')
            ->where('company_entity.company_entity_id', $id)  // Ensure the primary key is correct
            ->first();
    
        // Check if the entity was found
        if (!$data['companyData']) {
            return redirect()->back()->withErrors(['Entity not found.']);
        }
    
        // Retrieve other data for dropdowns (states, cities, companies, company types)
        $data['states'] = State::select('id as state_id', 'state_name')->get();
        $data['cities'] = City::select('id as city_id', 'city_name')->get();  // Ensure this is the correct model
        $data['companies'] = CompanyModel::where('status', 1)->get();
        $data['companies_types'] = CompanyType::where('is_active', 1)->get(); // Make sure this is correct
    
        // Render the view with the retrieved data
        return view('admin-main-view')->with($data);
    }
    
    }


