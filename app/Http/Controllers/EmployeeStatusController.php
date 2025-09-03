<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\EmployeeStatus;


class EmployeeStatusController extends Controller
{
    protected $CompanyHierarchyController;

    public function __construct(CompanyHierarchyController $CompanyHierarchyController)
    {
        $this->CompanyHierarchyController = $CompanyHierarchyController;
    }
   
    public function index(Request $request)
    {
        $data['modelPopFiles'] = [
            'contractLabours.contract_labour_uploadFile_pop_up',

        ];
        $data['companies'] = $this->CompanyHierarchyController->getCompanyHierarchy();
        $query = EmployeeStatus::with(['company', 'companyEntity', 'branchEntity'])
        ->join('emp_company_table', 'emp_company_table.employee_personal_id', '=', 'employee_status.employee_id') // Join emp_company_table
        ->join('employee_personal_details', 'employee_personal_details.emp_per_id', '=', 'emp_company_table.employee_personal_id') // Join employee_personal_details
        ->where('employee_status.is_active', 1)
        ->select('employee_status.*', 
            'employee_personal_details.first_name',
            'employee_personal_details.middle_name',
            'employee_personal_details.last_name',
            'emp_company_table.employee_id',
        ); // Select employee name along with suspension data
        if ($request->filled('branch')) {
            $query->where('employee_status.branch_entity_id', $request->get('branch'));
        }
        $data['status'] = $query->get();
        $data['page'] = "employeeStatus.employee_status_list";
        return view('admin-main-view')->with($data);
    }

    public function create(Request $request)
    {
        $data['companies'] = $this->CompanyHierarchyController->getCompanyHierarchy();

        $employee_status_id = $request->query('employee_status_id');
        
        if ($employee_status_id) {
            $query = EmployeeStatus::
            join('company_branch', 'company_branch.branch_entity_id', '=', 'employee_status.branch_entity_id')
            ->join('emp_company_table', 'emp_company_table.employee_personal_id', '=', 'employee_status.employee_id') // Join emp_company_table
            ->join('company', 'company.company_id', '=', 'emp_company_table.company_id')
            ->join('company_entity', 'company_entity.company_entity_id', '=', 'emp_company_table.company_entity_id')
            ->join('employee_personal_details', 'employee_personal_details.emp_per_id', '=', 'emp_company_table.employee_personal_id') // Join employee_personal_details
            ->where('employee_status.employee_status_id', $employee_status_id)
            ->where('employee_status.is_active', 1)
            ->select('employee_status.*', 
                'employee_personal_details.first_name',
                'employee_personal_details.middle_name',
                'employee_personal_details.last_name',
                'emp_company_table.*',
                'emp_company_table.employee_personal_id',
                'employee_status.branch_code'
            ); 
        
            $data['status'] = $query->first();
            $data['edit'] = true; 
        } else {

            $data['edit'] = false; 

        }

        $data['page'] = "employeeStatus.add_employee_status";
        return view('admin-main-view')->with($data);
    }

    public function storeOrUpdate(Request $request, $employee_status_id = null)
    {
        $validated = $request->merge([
            'branch_entity_id' => $request->input('branch'),
        ])->validate([
            'employee_id' => 'required|exists:emp_company_table,employee_personal_id',
            'branch_entity_id' => 'required',
            'branch_code' => 'required|string',
            'employee_status' => 'required|string',
            'compensation_amount' => 'required|integer',
            'employee_status_date' => 'required|date',
        ]);

        if ($employee_status_id) {
            $labour = EmployeeStatus::findOrFail($employee_status_id);
            $labour->update($validated);
            $message = 'Employee Status updated successfully!';
        } else {
            EmployeeStatus::create($validated);
            $message = 'Employee Status details Added successfully!';
        }

        return redirect()->route('employee-status.index')->with('success', $message);
    }

    public function destroy($status)
    {
        try {
            // Find the leave policy by ID
            $status = EmployeeStatus::findOrFail($status);
    
            // Check if the policy is already inactive
            if ($status->is_active == 0) {
                // If the policy is already inactive, redirect with a success message
                return redirect()->route('employee-status.index')->with('success', 'The Contract Labour is already inactive.');
            }
    
            // Mark the leave policy as inactive
            $status->is_active = 0;
            $status->save();
    
            // Redirect to the leave policies index with a success message
            return redirect()->route('employee-status.index')->with('success', 'The Contract Labour record has been deactivated successfully.');
    
        } catch (\Illuminate\Database\Eloquent\ModelNotFoundException $e) {
            // If the policy is not found, redirect with an error message
            return redirect()->route('employee-status.index')->with('error', 'Contract Labour record not found.');
        } catch (\Illuminate\Database\QueryException $e) {
            // If there is a database error, redirect with an error message
            return redirect()->route('employee-status.index')->with('error', 'Contract Labour error: ' . $e->getMessage());
        } catch (\Exception $e) {
            // Catch any other exceptions
            return redirect()->route('employee-status-labour.index')->with('error', 'An unexpected error occurred: ' . $e->getMessage());
        }
    }
}
