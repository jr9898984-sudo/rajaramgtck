<?php
namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\EmpCompanyTable;
use App\Models\Designation;
use App\Models\Department;
use App\Models\EmployeePersonalDetail;

class EmpJobDetailController extends Controller
{
    public function getJobDetails($employeeId)
    {
       
        return  EmpCompanyTable::select(
            'emp_company_table.*',
            'emp_jobs_dept_detail.*',
            'emp_work_location.*',
            'company_entity.entity_name as entity_name', // Company entity name
            'company_branch.branch_name as branch_name', // Branch name
            'company.company_name as company_name', // Company name
            'working_zone.id as working_zone_id',
            'working_states.id as working_state_id',
            'working_cityes.id as working_city_id',
            'statutory_zone.id as statutory_zone_id', 
            'statutory_states.id as statutory_state_id', // Statutory state
            'statutory_cityes.id as statutory_city_id',
            'statutory_zone.zone_name as statutory_zone_name', // Statutory zone
            'working_zone.zone_name as working_zone_name', // Working zone
            'working_states.state_name as working_state_name', // Working state
            'working_cityes.city_name as working_city_name', // Working city
            'statutory_states.state_name as statutory_state_name', // Statutory state
            'statutory_cityes.city_name as statutory_city_name', // Statutory city
            'department.department_name as department_name', // Department name
            'designation.designation_name as designation_name', // Designation name
            'employee_personal_details.title', // Title
            'employee_personal_details.first_name', // First Name
            'employee_personal_details.middle_name', // Middle Name
            'employee_personal_details.last_name' // Last Name
        )
        ->join('emp_jobs_dept_detail', 'emp_jobs_dept_detail.employee_personal_id', '=', 'emp_company_table.employee_personal_id')
        ->join('emp_work_location', 'emp_work_location.employee_personal_id', '=', 'emp_company_table.employee_personal_id')
        ->join('company', 'emp_company_table.company_id', '=', 'company.company_id')
        ->join('company_entity', 'emp_company_table.company_entity_id', '=', 'company_entity.company_entity_id')
        ->join('company_branch', 'emp_company_table.company_branch_id', '=', 'company_branch.branch_entity_id')
        ->leftJoin('zones as statutory_zone', 'emp_work_location.statutory_zone', '=', 'statutory_zone.id') // Statutory zone
        ->leftJoin('zones as working_zone', 'emp_work_location.working_zone', '=', 'working_zone.id') // Working zone
        ->leftJoin('states as working_states', 'emp_work_location.working_state', '=', 'working_states.id') // Working state
        ->leftJoin('cityes as working_cityes', 'emp_work_location.working_city', '=', 'working_cityes.id') // Working city
        ->leftJoin('states as statutory_states', 'emp_work_location.statutory_state', '=', 'statutory_states.id') // Statutory state
        ->leftJoin('cityes as statutory_cityes', 'emp_work_location.statutory_city', '=', 'statutory_cityes.id') // Statutory city
        ->leftJoin('department', 'emp_jobs_dept_detail.department', '=', 'department.department_id') // Department
        ->leftJoin('designation', 'emp_jobs_dept_detail.designation', '=', 'designation.designation_id') // Designation
        // Join for personal details
        ->join('employee_personal_details', 'emp_company_table.employee_personal_id', '=', 'employee_personal_details.emp_per_id') // Personal details join
        // Filter by employee ID
        ->where('emp_company_table.employee_personal_id', $employeeId)
        ->first();


    }
}
