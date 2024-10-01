<?php

namespace App\Http\Controllers;

use App\Models\CompanyEntity; // Import the model
use App\Models\CompanyModel;
use Illuminate\Http\Request;

class Entity_controller extends Controller
{
    function index()
    {
        $data['page'] = "entity.entity_list";
        $data['companies'] = CompanyModel::all()->where('status',1);
        $data['entity'] = CompanyEntity::all();
        return view('admin-main-view')->with($data);
    }

    function create()
    {
        $data['page'] = "entity.add_entity";
        $data['companies'] = CompanyModel::all()->where('status',1);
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
            'branch_state' => 'required',
            'number_of_states' => 'required|integer',
            'number_of_branch_offices' => 'required|integer',
            'gst_number' => 'required',
            'pf_code_number' => 'nullable',
            'pan' => 'nullable',
            'lin_number' => 'nullable',
            'tan' => 'nullable',
            'incorporation_date' => 'nullable|date',
            'commencement_date' => 'nullable|date',
            'entity_type' => 'nullable',
            'entity_category' => 'nullable',
            'number_of_employees' => 'nullable|integer',
            'number_of_contractors' => 'nullable|integer',
            'number_of_contract_employees' => 'nullable|integer',
            'nature_of_work' => 'nullable',
            'director_name' => 'nullable',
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

        // Save the entity to the database
        $entity->save();

        // Flash success message
        session()->flash('success', 'Entity added successfully!');

        // Redirect back to the form
        return redirect()->route('add-Entity.create');
    }

    public function addEntity()
    {
        $data['page'] = "entity.entity_name";
        return view('admin-main-view')->with($data);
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
        $data['companies'] = CompanyModel::all()->where('status',1);
        $data['entity'] = CompanyEntity::all();
        return view('admin-main-view')->with($data);

    }
}
