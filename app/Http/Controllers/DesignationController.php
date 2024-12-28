<?php

namespace App\Http\Controllers;

use App\Models\Designation;
use App\Models\CompanyModel;
use App\Models\CompanyEntity;

use Illuminate\Http\Request;
use App\Http\Controllers\CompanyHierarchyController;
class DesignationController extends Controller
{
    protected $CompanyHierarchyController;

    public function __construct(CompanyHierarchyController $CompanyHierarchyController)
    {
        $this->CompanyHierarchyController = $CompanyHierarchyController;
    }
    public function index()
    {
        $data['companies'] = $this->CompanyHierarchyController->getCompanyHierarchy();

        // Retrieve all active cities with their associated states using a join
        $data['userDetails'] = session('user_details');
        $data['page'] = "designation.designation_list";
        // $data['companies'] = CompanyModel::where('is_active', 1)->orderBy('company_name', 'asc')->get();
        $entities = CompanyEntity::all();
        $data['designations']= Designation::select(
            'designation.designation_name',
            'designation.designation_id', // Select the department name
            'company.company_name',        // Company name
            'company_entity.entity_name',  // Entity name
            'company_branch.branch_name'   // Branch name
        )
        ->leftJoin('company as company', 'designation.company_id', '=', 'company.company_id')
        ->leftJoin('company_entity as company_entity', 'designation.company_entity_id', '=', 'company_entity.company_entity_id')
        ->leftJoin('company_branch as company_branch', 'designation.company_branch_id', '=', 'company_branch.branch_entity_id')
        ->where('designation.is_active', 1)
        ->get();
    

        return view('admin-main-view')->with($data);
    }
    public function create()
{
    $data['companies'] = $this->CompanyHierarchyController->getCompanyHierarchy();

    $data['page'] = "designation.add_designation";
    // $data['companies'] = CompanyModel::where('is_active', 1)->orderBy('company_name', 'asc')->get();
    
    return view('admin-main-view')->with($data);
}


    public function store(Request $request)
{
    // Validate the incoming request data
    $validated = $request->merge([
        'company_id' => $request->input('companySelect'),
        'company_entity_id' => $request->input('entitySelect'),
        'company_branch_id' => $request->input('branchSelect'),
    ])->validate([
        'company_id' => 'required|integer',
        'company_entity_id' => 'required|integer',
        'company_branch_id' => 'required|integer',
        'designation_name' => 'required|string|max:255',
    ]);
    // Check if department_id is provided for updating
    if ($request->input('designation_id')) {
        // Find the existing department by ID and update it
        $designation = Designation::findOrFail($request->input('designation_id'));
        $designation->update($validated);

        return redirect()->route('designations.index')->with('success', 'Designation updated successfully.');
    } else {
        // Create a new department with the validated data
        Designation::create($validated + ['is_active' => 1]); // Default active status

        return redirect()->route('designations.index')->with('success', 'Designation created successfully.');
    }
}
public function show(string $id)
    {
        $data['userDetails'] = session('user_details');
        $data['page'] = "designation.add_designation"; 
        $data['edit'] = $id;
        $data['companies'] = $this->CompanyHierarchyController->getCompanyHierarchy();
        // Retrieve the zone with active status
        $designation = Designation::where('designation_id', $id)->first();

        if (!$designation) {
            return redirect()->route('designations.index')->withErrors(['msg' => 'User not found.']);
        }

        $data['designations'] = $designation; // Pass the active zone data to the view
        return view('admin-main-view')->with($data);
    }

    public function destroy(Designation $designation)
    {
        // Deactivate the zone instead of deleting
        $designation->update(['is_active' => 0]);

        return redirect()->route('designations.index')->with('success', 'Desigantion deactivated successfully.');
    }
}