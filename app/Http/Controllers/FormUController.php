<?php

namespace App\Http\Controllers;

use App\Models\AttendanceRegister;
use App\Models\PayRegister;
use Illuminate\Http\Request;
use Carbon\Carbon;
use App\Models\State;


use Illuminate\Support\Facades\DB;


class FormUController extends Controller
{
     protected $CompanyHierarchyController;

    public function __construct(CompanyHierarchyController $CompanyHierarchyController)
    {
        $this->CompanyHierarchyController = $CompanyHierarchyController;
    }
   
    public function formU(Request $request)
    {
        $data['page'] = "FormU.formU_list";
    
        // Fetch company hierarchy
        $data['StatesData'] = $this->CompanyHierarchyController->getStateWiseCompanyHierarchy();
    
        // Get the filter inputs
        $companySelect = $request->input('company');
        $entitySelect = $request->input('entity');
        $branchSelect = $request->input('branch');
        $state_id = $request->input('state');
        $month_data = $request->input('month');
    
        // Parse the month data to get the year and month
        $date = Carbon::parse($month_data);
        $year = $date->year;
        $month = $date->month;
    
        // Start the query with the necessary joins and initial filters
        $query = AttendanceRegister::join('pay_register', 'pay_register.branch_entity_id', '=', 'attendance_register.branch_entity_id')   
                                    ->join('contract_labour', 'contract_labour.branch_entity_id', '=', 'company_branch.branch_entity_id') // Join with states table
                                    ->join('maternity_benefit', 'contract_labour.branch_entity_id', '=', 'company_branch.branch_entity_id') // Join with states table

                                     ->join('company_branch', 'company_branch.branch_entity_id', '=', 'pay_register.branch_entity_id')

            ->join('states', 'states.id', '=', 'company_branch.branch_state_id') // Join with states table
            ->where('attendance_register.is_active', 1)  // Correctly chain where method
            ->whereYear('attendance_register.is_active', 1)  // Correctly chain where method

            ->select(
                'states.state_name',   // Select state_name from the states table
                'states.id as state_id',  // Select id as state_id (in case you want to use it in your result)
                'company_branch.branch_name',  // Select branch_name from the company_branch table
                'attendance_register.branch_entity_id',  // Select branch_entity_id from the attendance_register table
                'attendance_register.monthly_start_date'  // Select monthly_start_date from the attendance_register table
            )
            ->groupBy(
                \DB::raw('YEAR(attendance_register.monthly_start_date)'),  // Group by year dynamically
                'attendance_register.branch_entity_id',  // Group by branch_entity_id as well
                'states.state_name',   // Include state_name in the groupBy
                'company_branch.branch_name'  // Include branch_name in the groupBy
            );
    
        // Apply filters based on the request
        if ($branchSelect) {
            $query->where('company_branch.branch_entity_id', $branchSelect); // Filter by branch_entity_id
        }
        if ($state_id) {
            $query->where('company_branch.branch_state_id', $state_id); // Filter by branch_state_id (state_id)
        }
        if ($month_data) {
            $query->whereYear('attendance_register.monthly_start_date', $year); // Filter by the year of monthly_start_date
        }
    
        // Execute the query and fetch the results
        $data['formu'] = $query->get();
    
        // Return the view with the data
        return view('admin-main-view', $data);
    }
}    
