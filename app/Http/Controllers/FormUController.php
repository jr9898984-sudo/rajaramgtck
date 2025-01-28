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
        $data['companies'] = $this->CompanyHierarchyController->getCompanyHierarchy();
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
    
        // Base query for fetching attendance register and related data
        $query = AttendanceRegister::join('emp_company_table', 'emp_company_table.emp_comapny_job_id', '=', 'attendance_register.employee_id')
            ->join('employee_personal_details', 'employee_personal_details.emp_per_id', '=', 'emp_company_table.employee_personal_id')
            ->join('company_branch', 'company_branch.branch_entity_id', '=', 'attendance_register.branch_entity_id')
            ->join('states', 'states.id', '=', 'company_branch.branch_state_id') // Join with states table
            ->where('attendance_register.is_active', 1)
            ->select(
                DB::raw("CONCAT(
                              IFNULL(employee_personal_details.first_name, ''), ' ', 
                              IFNULL(employee_personal_details.middle_name, ''), ' ', 
                              IFNULL(employee_personal_details.last_name, '')
                          ) as fullname"),
                'attendance_register.*',
                'attendance_register.branch_entity_id',
                'attendance_register.emp_details',
                'emp_company_table.employee_id',
                'company_branch.branch_name',
                'company_branch.branch_address',
                'states.state_name' ,// Include state name
                'states.id' // Include state name

            );
        // Apply filters if they are provided
        if ($companySelect) {
            $query->where('emp_company_table.company_id', $companySelect);
        }
        if ($entitySelect) {
            $query->where('emp_company_table.company_entity_id', $entitySelect);
        }
        if ($branchSelect) {
            $query->where('emp_company_table.company_branch_id', $branchSelect);
        }
        if ($state_id) {
            $query->where('company_branch.branch_state_id', $state_id);
        }
        if ($month_data) {
            $query->whereYear('attendance_register.monthly_start_date', $year)
                  ->whereMonth('attendance_register.monthly_start_date', $month);
        }
        
        // Execute the query and fetch the results
        $payRecords = $query->get();
        
        // Assign the results to the formU data
        $data['formu'] = $payRecords;
        // Get filtered states
        $states = State::where('id', $state_id)
                       ->where('is_active', 1)
                       ->select('id', 'state_name')
                       ->get();
                //    dd( $data['formu']); 
        $data['states'] = $states;
        
        // Return the view with the data
        return view('admin-main-view', $data);
    }
    
    
}
