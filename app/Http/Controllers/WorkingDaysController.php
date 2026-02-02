<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
     use App\Models\BranchEntity;

use App\Http\Controllers\Controller;
use App\Models\CompanyEntity;
use App\Models\CompanyModel;
use App\Models\Department;
use App\Http\Controllers\CompanyHierarchyController;

class WorkingDaysController extends Controller
{
    protected $CompanyHierarchyController;

    public function __construct(CompanyHierarchyController $CompanyHierarchyController)
    {
        $this->CompanyHierarchyController = $CompanyHierarchyController;
    }
    public function index()
    {
        $data['page'] = "WorkingDays.working_days_list";
        $data['companies'] = $this->CompanyHierarchyController->getCompanyHierarchy();

        $data['branchQuery'] = BranchEntity::select([
                'company_branch.*',
                'company_entity.company_id',
                'company_entity.entity_name',
                'company.company_name'
            ])
            ->join('company_entity', 'company_entity.company_entity_id', '=', 'company_branch.company_entity_id')
            ->join('company', 'company_entity.company_id', '=', 'company.company_id')
            ->where('company_branch.is_active', 1)
            ->where('company_entity.is_active', 1)
            ->where('company.is_active', 1)
            ->whereNotNull('company_branch.working_days')   // Not null
            ->where('company_branch.working_days', '!=', '') // Not empty string
            ->get();


        return view('admin-main-view')->with($data);
    }
    public function create()
    {
        $data['page'] = "WorkingDays.add_working_days";
        // $data['companies'] = CompanyModel::where('is_active', 1)->orderBy('company_name', 'asc')->get();
        $data['companies'] = $this->CompanyHierarchyController->getCompanyHierarchy();

        $entities = CompanyEntity::all();
        return view('admin-main-view')->with($data);
    }
     
    public function store(Request $request)
    {
        // Validate request
        $validated = $request->merge([
            'company_branch_id' => $request->input('branch'),
        ])->validate([
            'company_branch_id' => 'required|integer',
            'working_days' => 'required|integer|min:0|max:31',
        ]);

        // Update working_days in company_branch table
        DB::table('company_branch')
            ->where('branch_entity_id', $validated['company_branch_id'])
            ->update([
                'working_days' => $validated['working_days']
            ]);

        return redirect()
            ->route('working-days.index')
            ->with('success', 'Working Days saved successfully.');
    }

    public function show(string $id)
    {
        $data['userDetails'] = session('user_details');
        $data['page'] = "WorkingDays.add_working_days"; 
        $data['edit'] = $id;
        $data['companies'] = $this->CompanyHierarchyController->getCompanyHierarchy();
        // Retrieve the zone with active status
        $workingDays = BranchEntity::where('branch_entity_id', $id)->first();

        if (!$workingDays) {
            return redirect()->route('working-days.index')->withErrors(['msg' => 'working-days not found.']);
        }

        $data['workingDays'] = $workingDays; // Pass the active zone data to the view
        return view('admin-main-view')->with($data);
    }

    public function destroy($branchId)
    {
        // Find the branch by ID
        $branch = BranchEntity::find($branchId);
        if (!$branch) {
            return redirect()->route('working-days.index')
                ->withErrors(['msg' => 'Branch not found.']);
        }

        // Set working_days to null instead of deleting
        $branch->update(['working_days' => null]);

        return redirect()->route('working-days.index')
            ->with('success', 'Working Days cleared successfully.');
    }

}
