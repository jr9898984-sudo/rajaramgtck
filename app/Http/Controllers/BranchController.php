<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\BranchEntity;
use App\Models\CompanyModel;
use App\Models\CompanyEntity;


class BranchController extends Controller
{
    public function index()
    {
        $data['page'] = "branch.branch_list";
        $data['companies'] = CompanyModel::where('status', 1)->get();
        if (isset($_GET['company_entity_id']))
            $data['brachentity'] = BranchEntity::select(['company_branch.*','company_entity.company_entity_id'])->withCount('branches')->join('company_entity','company_entity.company_entity_id','=','company_branch.company_entity_id')->where('company_branch.company_entity_id', $_GET['company_entity_id'])->get();
        else
            $data['brachentity'] = BranchEntity::select(['company_branch.*','company_entity.company_entity_id'])->withCount('branches')->join('company_entity','company_entity.company_entity_id','=','company_branch.company_entity_id')->get();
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
            'company_id' => 'required|string',
            'company_entity_id' => 'required|string',
            'registered_office_address' => 'required|string',
            'branch_name' => 'required|string',
            'branch_code' => 'required|string',
            'branch_city' => 'required|string',
            'branch_state' => 'required|string',
            'branch_address' => 'required|string',
            'number_of_states' => 'required|integer',
            'number_of_branch_offices' => 'required|integer',
            'gst_number' => 'required|regex:/^[0-9]{2}[A-Z]{5}[0-9]{4}[A-Z]{1}[1-9A-Z]{1}Z[0-9A-Z]{1}$/',
            'pf_code_number' => 'required|nullable|regex:/^[A-Z]{2}[A-Z]{3}[0-9]{7}[A-Z0-9]{0,3}$/',
            'pan' => 'required|nullable|regex:/^[A-Z]{5}[0-9]{4}[A-Z]{1}$/',
            'lin_number' => 'required|nullable|regex:/^[A-Z]{1}[0-9]{7}$/',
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

        // Redirect or return a response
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
        $data['page']="branch.add_branch";
        $data['edit']=1;
        $data['branchData']=BranchEntity::find($id);
        $data['companies'] = CompanyModel::where('status', 1)->get();

        return view('admin-main-view')->with($data);
    }
}
