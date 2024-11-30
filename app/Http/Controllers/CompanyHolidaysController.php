<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Models\BranchEntity;
use App\Models\CompanyEntity;
use App\Models\CompanyHolidaysModel;
use App\Models\CompanyModel;
use App\Models\HolidayModel;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class CompanyHolidaysController extends Controller
{
    public function index(Request $request)
{
    $data['userDetails'] = session('user_details');
    $data['page'] = "holidays.company_holidays_list";

    // Fetch active companies, entities, and branches
    $data['companies'] = CompanyModel::where('is_active', 1)->orderBy('company_name', 'asc')->get();
    $data['entities'] = CompanyEntity::where('is_active', 1)->orderBy('entity_name', 'asc')->get();
    $data['branches'] = BranchEntity::where('is_active', 1)->orderBy('branch_name', 'asc')->get();

    // Query holidays
    $query = CompanyHolidaysModel::select(
        'master_holidays.holiday_name',
        'company.company_name',
        'company_entity.entity_name',
        'company_branch.branch_name'
    )
    ->leftJoin('company', 'company_holidays_list.company_id', '=', 'company.company_id')
    ->leftJoin('company_entity', 'company_holidays_list.entity_id', '=', 'company_entity.company_entity_id')
    ->leftJoin('company_branch', 'company_holidays_list.branch_id', '=', 'company_branch.branch_entity_id')
    ->leftJoin('master_holidays', 'company_holidays_list.holiday_id', '=', 'master_holidays.holiday_id')
    ->where('company_holidays_list.is_active', 1);

    // Apply filters if provided
    if ($request->has('company_id') && $request->company_id) {
        $query->where('company_holidays_list.company_id', $request->company_id);
    }
    if ($request->has('entity_id') && $request->entity_id) {
        $query->where('company_holidays_list.entity_id', $request->entity_id);
    }
    if ($request->has('branch_id') && $request->branch_id) {
        $query->where('company_holidays_list.branch_id', $request->branch_id);
    }

    $data['holiday'] = $query->get();

    return view('admin-main-view')->with($data);
}

    public function create()
    {
        $data['userDetails'] = session('user_details');
        $data['page'] = "holidays.add_company_holidays";
        $data['companies'] = CompanyModel::where('is_active', 1)->orderBy('company_name', 'asc')->get();
        $entities = CompanyEntity::all();
        $data['holiday'] = HolidayModel::all()->where('is_active',1);
        return view('admin-main-view')->with($data);
    }
    public function store(Request $request)
    {
        // Start a transaction for better error handling
        DB::beginTransaction();
    
        try {
            // Validate request
            $request->validate([
                'company_id' => 'required|exists:company,company_id',
                'company_entity_id' => 'required|exists:company_entity,company_entity_id',
                'company_branch_id' => 'required|exists:company_branch,branch_entity_id',
                'select_row' => 'array', // Ensure it's an array of selected IDs
            ]);
    
            $selectedHolidays = $request->input('select_row', []); // Get the selected holidays
    
            // Log the selected holidays for debugging
            \Log::info('Selected Holidays: ', $selectedHolidays); // This will log the selected holidays to the storage logs
    
            $companyId = $request->company_id;
            $entityId = $request->company_entity_id;
            $branchId = $request->company_branch_id;
    
            // Get all holiday IDs related to the current company, entity, and branch
            $existingHolidayIds = CompanyHolidaysModel::where('company_id', $companyId)
                ->where('entity_id', $entityId)
                ->where('branch_id', $branchId)
                ->pluck('holiday_id')
                ->toArray();
    
            // Identify holidays that are not yet added (i.e., not present in existing holidays)
            $holidaysToAdd = array_diff($selectedHolidays, $existingHolidayIds);
    
            // Add only the new holidays that are not yet in the database
            foreach ($holidaysToAdd as $holidayId) {
                CompanyHolidaysModel::create([
                    'company_id' => $companyId,
                    'entity_id' => $entityId,
                    'branch_id' => $branchId,
                    'holiday_id' => $holidayId,
                    'is_active' => true, // Set to true or another value as needed
                ]);
            }
    
            DB::commit(); // Commit the transaction
            return redirect()->route('company-holidays.index')->with('success', 'New holidays added successfully.');
        } catch (\Exception $e) {
            DB::rollBack(); // Rollback the transaction on error
            return redirect()->back()->withErrors(['error' => 'An unexpected error occurred: ' . $e->getMessage()]);
        }
    }
    

    
}



