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
    
        $query = AttendanceRegister::join('company_branch', 'company_branch.branch_entity_id', '=', 'attendance_register.branch_entity_id')
            ->join('states', 'states.id', '=', 'company_branch.branch_state_id') // Join with states table
            ->leftJoin('pay_register', function($join) {
                $join->on('pay_register.branch_entity_id', '=', 'attendance_register.branch_entity_id')
                     ->whereRaw('YEAR(pay_register.monthly_start_date) = YEAR(attendance_register.monthly_start_date)'); // Compare the year
            })
            ->select(
                'attendance_register.branch_entity_id',
                'company_branch.branch_name',
                'company_branch.branch_state_id',
                'states.state_name',
                'attendance_register.monthly_start_date',
                'pay_register.monthly_start_date as pay_monthly_start_date'
            )
            ->where('attendance_register.is_active', 1)
            ->whereNotNull('pay_register.monthly_start_date') // Exclude NULL pay_register records
            ->groupBy(
                'attendance_register.branch_entity_id',
                'company_branch.branch_name',
                'company_branch.branch_state_id',
                'states.state_name',
                'attendance_register.monthly_start_date',
                'pay_register.monthly_start_date'
            );
    
        // Apply additional filters based on user input
        if ($branchSelect) {
            $query->where('company_branch.branch_entity_id', $branchSelect); // Correct column name here
        }
        if ($state_id) {
            $query->where('company_branch.branch_state_id', $state_id);
        }
        if ($month_data) {
            $query->whereYear('attendance_register.monthly_start_date', $year)
                  ->whereMonth('attendance_register.monthly_start_date', $month); // Add month filtering
        }
        
        // Execute the query and fetch the results
        $data['formu'] = $query->get();
        
        // Return the view with the data
        return view('admin-main-view', $data);
    }
}    
