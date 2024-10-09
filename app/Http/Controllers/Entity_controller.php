<?php

namespace App\Http\Controllers;

use App\Models\BranchEntity;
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
        //echo CompanyEntity::select(['company_entity.*','company.prefix'])->withCount('branches')->join('company','company.company_id','=','company_entity.company_id')->where('company_entity.company_id', $_GET['company_id'])->toSql();
        if (isset($_GET['company_id']))
            $data['entity'] = CompanyEntity::select(['company_entity.*','company.prefix'])->withCount('branches')->join('company','company.company_id','=','company_entity.company_id')->where('company_entity.company_id', $_GET['company_id'])->get();
        else
            $data['entity'] = CompanyEntity::select(['company_entity.*','company.prefix'])->withCount('branches')->join('company','company.company_id','=','company_entity.company_id')->get();
        return view('admin-main-view')->with($data);
    }



    function create()
    {
        $data['page'] = "entity.add_entity";
        $data['companies'] = CompanyModel::all()->where('status', 1);
        $data['states'] = State::select('id as state_id', 'state_name')->get();
        return view('admin-main-view')->with($data);
    }
    public function show(string $id)
    {
        $data['page'] = "entity.add_entity";
        $data['edit'] = 1;
        $data['states'] = State::select('id as state_id', 'state_name')->get();

        $data['companies'] = CompanyModel::where('status', 1)->get();

        $data['companyData'] = CompanyEntity::find($id);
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
            'registered_office_address' => 'required', 
            'branch_address' => 'required',
            'branch_code' => 'required',
            'branch_name' => 'required',
            'branch_state' =>  'required|exists:states,id',
            'number_of_states' => 'required|integer',
            'number_of_branch_offices' => 'required|integer',
            'gst_number' => 'required|regex:/^[0-9]{2}[A-Z]{5}[0-9]{4}[A-Z]{1}[1-9A-Z]{1}Z[0-9A-Z]{1}$/',
            'pf_code_number' => 'required |nullable|regex:/^[A-Z]{2}[A-Z]{3}[0-9]{7}[A-Z0-9]{0,3}$/',
            'pan' => 'required|nullable|regex:/^[A-Z]{5}[0-9]{4}[A-Z]{1}$/',
            'lin_number' => 'required|nullable|regex:/^[A-Z]{1}[0-9]{7}$/',
            'tan' => 'required|nullable|regex:/^[A-Z]{4}[0-9]{5}[A-Z]{1}$/',
            'incorporation_date' => 'required|date',
            'commencement_date' => 'required|date',
            'agreement_date' => 'required|date',
            'entity_type' => 'required',
            'entity_category' => 'required',
            'number_of_employees' => 'required|integer',
            'number_of_contractors' => 'required|integer',
            'number_of_contract_employees' => 'required|integer',
            'nature_of_work' => 'required',
            'director_name' => 'required',

        ]);



        // Create and save the entity
        $entity = new CompanyEntity(); // Use the correct model

        // Fill the entity fields with the validated request data

        $entity->company_entity_id=$prefix->prefix.($entityCount+1);
        $entity->company_id = $request->company_id;
        $entity->entity_name = $request->entity_name;
        $entity->registered_office_address = $request->registered_office_address;
        $entity->branch_address = $request->branch_address;
        $entity->branch_code = $request->branch_code;
        $entity->branch_name = $request->branch_name;
        $entity->branch_state = $request->branch_state;
        $entity->number_of_states = $request->number_of_states;
        $entity->number_of_branch_offices = $request->number_of_branch_offices;
        $entity->gst_number = $request->gst_number;
        $entity->pf_code_number = $request->pf_code_number;
        $entity->pan = $request->pan;

        $entity->lin_number = $request->lin_number;
        $entity->tan = $request->tan;
        $entity->incorporation_date = $request->incorporation_date;
        $entity->commencement_date = $request->commencement_date;
        $entity->entity_type = $request->entity_type;
        $entity->entity_category = $request->entity_category;
        $entity->number_of_employees = $request->number_of_employees;
        $entity->number_of_contractors = $request->number_of_contractors;
        $entity->number_of_contract_employees = $request->number_of_contract_employees;
        $entity->nature_of_work = $request->nature_of_work;
        $entity->director_name = $request->director_name;
        $entity->save();

        // Flash success message
        return redirect('/company')->with('message', 'Company Entity successfully created');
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

}
