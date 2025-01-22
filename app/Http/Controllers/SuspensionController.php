<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Models\SuspensionModel;
use Illuminate\Http\Request;

class SuspensionController extends Controller
{
    protected $CompanyHierarchyController;

    public function __construct(CompanyHierarchyController $CompanyHierarchyController)
    {
        $this->CompanyHierarchyController = $CompanyHierarchyController;
    }
   
    public function index(Request $request)
    {
        $data['companies'] = $this->CompanyHierarchyController->getCompanyHierarchy();
        $query = SuspensionModel::with(['company', 'companyEntity', 'branchEntity'])
        ->join('emp_company_table', 'emp_company_table.emp_comapny_job_id', '=', 'suspension.employee_id') // Join emp_company_table
        ->join('employee_personal_details', 'employee_personal_details.emp_per_id', '=', 'emp_company_table.employee_personal_id') // Join employee_personal_details
        ->where('suspension.is_active', 1)
        ->select('suspension.*', 
            'employee_personal_details.first_name',
            'employee_personal_details.middle_name',
            'employee_personal_details.last_name',
            'emp_company_table.employee_id',
        ); // Select employee name along with suspension data
        if ($request->filled('branchSelectFilter')) {
            $query->where('suspension.branch_entity_id', $request->get('branchSelectFilter'));
        }
        $data['suspension'] = $query->get();
        
        $data['page'] = "suspension.suspension_list";
        return view('admin-main-view')->with($data);
    }

    public function create(Request $request)
    {
        $data['companies'] = $this->CompanyHierarchyController->getCompanyHierarchy();

        $suspension_id = $request->query('suspension_id');
        if ($suspension_id) {
            $query = SuspensionModel::with(['company', 'companyEntity', 'branchEntity'])
            ->join('emp_company_table', 'emp_company_table.emp_comapny_job_id', '=', 'suspension.employee_id') // Join emp_company_table
            ->join('employee_personal_details', 'employee_personal_details.emp_per_id', '=', 'emp_company_table.employee_personal_id') // Join employee_personal_details
            ->where('suspension.suspension_id', $suspension_id)
            ->where('suspension.is_active', 1)
            ->select('suspension.*',
                'employee_personal_details.first_name',
                'employee_personal_details.middle_name',
                'employee_personal_details.last_name',
                'emp_company_table.employee_id',
                'emp_company_table.emp_comapny_job_id',
            );
            $data['suspension'] = $query->first();
            $data['edit'] = true; 
        } else {

            $data['edit'] = false; 

        }

        $data['page'] = "suspension.add_suspension";
        return view('admin-main-view')->with($data);
    }

    public function storeOrUpdate(Request $request, $suspension_id = null)
    {
        $validated = $request->merge([
            'company_id' => $request->input('companySelect'),
            'company_entity_id' => $request->input('entitySelect'),
            'branch_entity_id' => $request->input('branchSelect'),
        ])->validate([
            'employee_id' => 'required|exists:emp_company_table,emp_comapny_job_id',
            'company_id' => 'required',
            'company_entity_id' => 'required',
            'branch_entity_id' => 'required',
            'nature_of_misconduct' => 'required|string|max:50',
            'date_of_suspension' => 'required|date|min:0',
            'commencement_start_date' => 'nullable|date|min:0',
            'commencement_end_date' => 'nullable|date|min:0',
            'result_of_enquiry' => 'nullable|string|min:0',
            'percentage_subsistance_allowance' => 'nullable|string|min:0',
            'amount_of_subsistance_allowance_paid' => 'nullable|string|min:0',
            'suspension_remarks' => 'nullable|string|min:0',
        ]);
        if ($suspension_id) {
            $suspension = SuspensionModel::findOrFail($suspension_id);
            $suspension->update($validated);
            $message = 'Leave Policy updated successfully!';
        } else {
            SuspensionModel::create($validated);
            $message = 'Suspension details successfully!';
        }

        return redirect()->route('suspension.index')->with('success', $message);
    }

    public function destroy($suspension)
    {
        try {
            // Find the leave policy by ID
            $suspension = SuspensionModel::findOrFail($suspension);
    
            // Check if the policy is already inactive
            if ($suspension->is_active == 0) {
                // If the policy is already inactive, redirect with a success message
                return redirect()->route('suspension.index')->with('success', 'The Suspension is already inactive.');
            }
    
            // Mark the leave policy as inactive
            $suspension->is_active = 0;
            $suspension->save();
    
            // Redirect to the leave policies index with a success message
            return redirect()->route('suspension.index')->with('success', 'The Suspension record has been deactivated successfully.');
    
        } catch (\Illuminate\Database\Eloquent\ModelNotFoundException $e) {
            // If the policy is not found, redirect with an error message
            return redirect()->route('suspension.index')->with('error', 'Suspension record not found.');
        } catch (\Illuminate\Database\QueryException $e) {
            // If there is a database error, redirect with an error message
            return redirect()->route('suspension.index')->with('error', 'Database error: ' . $e->getMessage());
        } catch (\Exception $e) {
            // Catch any other exceptions
            return redirect()->route('suspension.index')->with('error', 'An unexpected error occurred: ' . $e->getMessage());
        }
    }

public function getSuspensionDetails(Request $request)
{
    $suspension_id = $request->query('suspension_id');

    // Retrieve the suspension by ID
    $suspension = SuspensionModel::with(['company', 'companyEntity', 'branchEntity'])
    ->join('emp_company_table', 'emp_company_table.emp_comapny_job_id', '=', 'suspension.employee_id') // Join emp_company_table
    ->join('employee_personal_details', 'employee_personal_details.emp_per_id', '=', 'emp_company_table.employee_personal_id') // Join employee_personal_details
    ->where('suspension.suspension_id', $suspension_id)
    ->where('suspension.is_active', 1)
    ->select('suspension.*',
        'employee_personal_details.first_name',
        'employee_personal_details.middle_name',
        'employee_personal_details.last_name',
        'emp_company_table.employee_id',
        'emp_company_table.emp_comapny_job_id',
    )->first();

    if (!$suspension) {
        return response()->json(['message' => 'Suspension details not found'], 404);
    }

    return response()->json($suspension);
}


}
