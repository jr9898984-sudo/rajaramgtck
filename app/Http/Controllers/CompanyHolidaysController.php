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

            // Fetch data from the database
            $companies = DB::table('company')
            ->join('company_entity', 'company.company_id', '=', 'company_entity.company_id')
            ->join('company_branch', 'company_entity.company_entity_id', '=', 'company_branch.company_entity_id')
            ->select('company.company_name', 'company_entity.entity_name', 'company_branch.branch_name')
            ->where('company.is_active', 1)          // Filter only active companies
            ->where('company_entity.is_active', 1)   // Filter only active entities
            ->where('company_branch.is_active', 1)   // Filter only active branches
            ->get();
        
        
        // Initialize an array for the final structure
        $result = [];
        
        // Group data by company name and entity name
        $entities = [];
        foreach ($companies as $company) {
            // Check if the company already exists in the entities array, if not, create it
            if (!isset($entities[$company->company_name])) {
                $entities[$company->company_name] = [
                    'name' => $company->company_name,
                    'entity' => []
                ];
            }
        
            // Check if the entity already exists within the company
            if (!isset($entities[$company->company_name]['entity'][$company->entity_name])) {
                $entities[$company->company_name]['entity'][$company->entity_name] = [
                    'entity_name' => $company->entity_name,
                    'branch' => []
                ];
            }
        
            // Add the branch to the corresponding entity
            $entities[$company->company_name]['entity'][$company->entity_name]['branch'][] = [
                'branch_name' => $company->branch_name
            ];
        }
        
        // Convert to an indexed array
        $result['group_name'] = array_values($entities);
        
        // Assign the result to `$this->items`
        $this->items = $result;
        
        // Debug the output of `$this->items`
        



    // Fetch active companies, entities, and branches
    $data['companies'] = CompanyModel::where('is_active', 1)->orderBy('company_name', 'asc')->get();
    $data['entities'] = CompanyEntity::where('is_active', 1)->orderBy('entity_name', 'asc')->get();
    $data['branches'] = BranchEntity::where('is_active', 1)->orderBy('branch_name', 'asc')->get();

    // Query holidays
    $query = CompanyHolidaysModel::select(
         'company_holidays_list.*',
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

    $data['companyholiday'] = $query->get();
    $data['holidays'] = HolidayModel::all()->where('is_active',1);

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
            'select_row' => 'array', // Ensure it's an array of selected holiday IDs
        ]);

        // Get the selected holidays
        $selectedHolidays = $request->input('select_row', []);

        // Log the selected holidays for debugging
        \Log::info('Selected Holidays: ', $selectedHolidays);

        // Retrieve the request data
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

        // Identify holidays that were selected before but are no longer selected
        $holidaysToDeactivate = array_diff($existingHolidayIds, $selectedHolidays);

        // Identify holidays that are still selected, but need to be updated (e.g., to reactivate)
        $holidaysToUpdate = array_intersect($selectedHolidays, $existingHolidayIds);

        // Deactivate holidays that were selected before but are no longer selected
        CompanyHolidaysModel::whereIn('holiday_id', $holidaysToDeactivate)
            ->where('company_id', $companyId)
            ->where('entity_id', $entityId)
            ->where('branch_id', $branchId)
            ->update(['is_active' => false]);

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

        // Update holidays that are still selected but may need to be reactivated or modified
        foreach ($holidaysToUpdate as $holidayId) {
            CompanyHolidaysModel::where('holiday_id', $holidayId)
                ->where('company_id', $companyId)
                ->where('entity_id', $entityId)
                ->where('branch_id', $branchId)
                ->update(['is_active' => true]); // Reactivate or update other fields if necessary
        }

        DB::commit(); // Commit the transaction

        // Success message based on action
        $message = '';

        if (count($holidaysToAdd) > 0) {
            $message .= ' Company holiday added successfully. ';
        }

        if (count($holidaysToUpdate) > 0) {
            $message .= 'Company holiday updated successfully. ';
        }

        // Return success message
        return redirect()->route('company-holidays.index')->with('success', $message);

    } catch (\Exception $e) {
        DB::rollBack(); // Rollback the transaction on error
        return redirect()->back()->withErrors(['error' => 'An unexpected error occurred: ' . $e->getMessage()]);
    }
}

public function show(string $id)
{

    $data['userDetails'] = session('user_details');

    // Specify the page for the view
    $data['page'] = "holidays.company_holidays_list"; // Adjust to match your holiday editing view
    $data['edit'] = 1; // Indicate that this is an edit operation

    // Retrieve only active holidays for selection or other purposes
    $data['holidays'] = HolidayModel::where('is_active', 1)->get(); // Get active holidays

    // Retrieve the specific holiday record based on its ID
    $data['holidayData'] = CompanyHolidaysModel::find($id);

    
    // Check if the holiday record exists
    if (!$data['holidayData']) {
        return redirect()->route('company-holidays.index')->withErrors('Holiday not found.');
    }

    // Fetch related dropdown data if needed
    $data['companies'] = CompanyModel::where('is_active', 1)->orderBy('company_name', 'asc')->get();
    $data['branches'] = BranchEntity::where('company_id', $data['holidayData']->company_id)->get(); // Branches for the company

    // Return the view with the fetched data
    return view('admin-main-view')->with($data);
}


    
    public function deleteHoliday($company_holidays_id)
    {
        try {
            // Find the company holiday by its ID
            $companyHoliday = CompanyHolidaysModel::findOrFail($company_holidays_id);
            
            // Check if the holiday is already inactive (is_active = 0)
            if ($companyHoliday->is_active == 0) {
                return response()->json([
                    'success' => false,
                    'message' => 'The holiday is already inactive.'
                ], 400);
            }
    
            // Mark the holiday as inactive (is_active = 0)
            $companyHoliday->is_active = 0;
            $companyHoliday->update();
    
            return response()->json([
                'success' => true,
                'message' => 'The holiday has been successfully marked as inactive.'
            ]);
    
        } catch (\Illuminate\Database\Eloquent\ModelNotFoundException $e) {
            return response()->json([
                'success' => false,
                'message' => 'Holiday not found.'
            ], 404);
        } catch (\Illuminate\Database\QueryException $e) {
            return response()->json([
                'success' => false,
                'message' => 'Database error: ' . $e->getMessage()
            ], 500);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'An unexpected error occurred: ' . $e->getMessage()
            ], 500);
        }
    }
    

    

    
}



