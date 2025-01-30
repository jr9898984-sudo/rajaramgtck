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
    
        $query = AttendanceRegister::join('pay_register', 'pay_register.branch_entity_id', '=', 'attendance_register.branch_entity_id')
        ->join('company_branch', 'company_branch.branch_entity_id', '=', 'pay_register.branch_entity_id')
        ->join('states', 'states.id', '=', 'company_branch.branch_state_id')
        ->where('attendance_register.is_active', 1)
        ->where('pay_register.is_active', 1)
        ->select(
            'states.state_name',
            'states.id as state_id',
            'company_branch.branch_name',
            'attendance_register.branch_entity_id',
            \DB::raw('YEAR(attendance_register.monthly_start_date) as attendance_year'),
            \DB::raw('YEAR(pay_register.monthly_start_date) as pay_register_year')
        )
        ->groupBy(
            'states.state_name',
            'states.id',
            'company_branch.branch_name',
            'attendance_register.branch_entity_id',
            \DB::raw('YEAR(attendance_register.monthly_start_date)'),
            \DB::raw('YEAR(pay_register.monthly_start_date)')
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
            $query->whereYear('pay_register.monthly_start_date', $year); // Filter by the year of monthly_start_date

        }
    
        // Execute the query and fetch the results
        $data['formu'] = $query->get();

    
        // Return the view with the data
        return view('admin-main-view', $data);
    }
}    
