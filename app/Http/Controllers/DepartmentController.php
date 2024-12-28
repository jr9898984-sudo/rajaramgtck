<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Models\CompanyEntity;
use App\Models\CompanyModel;
use App\Models\Department;
use Illuminate\Http\Request;
use App\Http\Controllers\CompanyHierarchyController;

class DepartmentController extends Controller
{
    protected $CompanyHierarchyController;

    public function __construct(CompanyHierarchyController $CompanyHierarchyController)
    {
        $this->CompanyHierarchyController = $CompanyHierarchyController;
    }
    public function index()
    {
        // Retrieve all active cities with their associated states using a join
        $data['userDetails'] = session('user_details');
        $data['page'] = "department.department_list";
        // $data['companies'] = CompanyModel::where('is_active', 1)->orderBy('company_name', 'asc')->get();
        $data['companies'] = $this->CompanyHierarchyController->getCompanyHierarchy();

        $entities = CompanyEntity::all();
        $data['department']= Department::select(
            'department.department_name',
            'department.department_id', // Select the department name
            'company.company_name',        // Company name
            'company_entity.entity_name',  // Entity name
            'company_branch.branch_name'   // Branch name
        )
        ->leftJoin('company as company', 'department.company_id', '=', 'company.company_id')
        ->leftJoin('company_entity as company_entity', 'department.company_entity_id', '=', 'company_entity.company_entity_id')
        ->leftJoin('company_branch as company_branch', 'department.company_branch_id', '=', 'company_branch.branch_entity_id')
        ->where('department.is_active', 1)
        ->get();
    

        return view('admin-main-view')->with($data);
    }
    public function create()
    {
        $data['page'] = "department.add_department";
        // $data['companies'] = CompanyModel::where('is_active', 1)->orderBy('company_name', 'asc')->get();
        $data['companies'] = $this->CompanyHierarchyController->getCompanyHierarchy();

        $entities = CompanyEntity::all();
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
            'department_name' => 'required|string|max:255',
        ]);
       
        if ($request->input('department_id')) {
            // Find the existing department by ID and update it
            $department = Department::findOrFail($request->input('department_id'));
            $department->update($validated);

            return redirect()->route('departments.index')->with('success', 'Department updated successfully.');
        } else {
            // Create a new department with the validated data
            Department::create($validated + ['is_active' => 1]); // Default active status

            return redirect()->route('departments.index')->with('success', 'Department created successfully.');
        }
    }
    public function show(string $id)
    {
        $data['userDetails'] = session('user_details');
        $data['page'] = "department.add_department"; 
        $data['edit'] = $id;
        $data['companies'] = $this->CompanyHierarchyController->getCompanyHierarchy();

        // Retrieve the zone with active status
        $department = Department::where('department_id', $id)->first();

        if (!$department) {
            return redirect()->route('departments.index')->withErrors(['msg' => 'Department not found.']);
        }

        $data['department'] = $department; // Pass the active zone data to the view
        return view('admin-main-view')->with($data);
    }

    public function destroy(Department $department)
    {
        // Deactivate the zone instead of deleting
        $department->update(['is_active' => 0]);

        return redirect()->route('departments.index')->with('success', 'Department deactivated successfully.');
    }

}
