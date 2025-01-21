<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Models\AdvanceAmountModel;
use Illuminate\Http\Request;

class AdvanceAmountController extends Controller
{
    protected $CompanyHierarchyController;

    public function __construct(CompanyHierarchyController $CompanyHierarchyController)
    {
        $this->CompanyHierarchyController = $CompanyHierarchyController;
    }
   
    public function index(Request $request)
    {
        $data['companies'] = $this->CompanyHierarchyController->getCompanyHierarchy();

        $query = AdvanceAmountModel::with(['company', 'companyEntity', 'branchEntity'])
        ->join('emp_company_table', 'emp_company_table.emp_comapny_job_id', '=', 'advance_amount.employee_id') // Join emp_company_table
        ->join('employee_personal_details', 'employee_personal_details.emp_per_id', '=', 'emp_company_table.employee_personal_id') // Join employee_personal_details
        ->where('advance_amount.is_active', 1)
        ->select('advance_amount.*', 
            'employee_personal_details.first_name',
            'employee_personal_details.middle_name',
            'employee_personal_details.last_name',
            'emp_company_table.employee_id',
        ); // Select employee name along with suspension data
        if ($request->filled('branchSelectFilter')) {
            $query->where('advance_amount.branch_entity_id', $request->get('branchSelectFilter'));
        }
        $data['advance'] = $query->get();
        
        $data['page'] = "advanceAmount.advance_amount_list";
        return view('admin-main-view')->with($data);
    }

    public function create(Request $request)
    {
        $data['companies'] = $this->CompanyHierarchyController->getCompanyHierarchy();

        $advance_amount_id = $request->query('advance_amount_id');
        if ($advance_amount_id) {
            $query = AdvanceAmountModel::with(['company', 'companyEntity', 'branchEntity'])
            ->join('emp_company_table', 'emp_company_table.emp_comapny_job_id', '=', 'advance_amount.employee_id') // Join emp_company_table
            ->join('employee_personal_details', 'employee_personal_details.emp_per_id', '=', 'emp_company_table.employee_personal_id') // Join employee_personal_details
            ->where('advance_amount.advance_amount_id', $advance_amount_id)
            ->where('advance_amount.is_active', 1)
            ->select('advance_amount.*',
                'employee_personal_details.first_name',
                'employee_personal_details.middle_name',
                'employee_personal_details.last_name',
                'emp_company_table.employee_id',
                'emp_company_table.emp_comapny_job_id',
            );
            $data['advance'] = $query->first();
            $data['edit'] = true; 
        } else {

            $data['edit'] = false; 

        }

        $data['page'] = "advanceAmount.add_advance_amount";
        return view('admin-main-view')->with($data);
    }

    public function storeOrUpdate(Request $request, $advance_amount_id = null)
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
            'month' => 'required|date_format:Y-m',
            'advance_amount_paid' => 'required',
            'advance_amount_date' => 'required|date',
            'advance_purpose' => 'nullable|String',
            'no_of_advance_installment' => 'nullable|String',
            'postponements_advance_date' => 'nullable|date',
            'postponements_granted' => 'nullable|string',
            'date_of_total_amount_repaid' => 'nullable|date',
            'remarks' => 'nullable|string|min:0',
        ]);

        if ($advance_amount_id) {
            $advance = AdvanceAmountModel::findOrFail($advance_amount_id);
            $advance->update($validated);
            $message = 'Advance Amount updated successfully!';
        } else {
            AdvanceAmountModel::create($validated);
            $message = 'Advance Amount details Added successfully!';
        }

        return redirect()->route('advance-amount.index')->with('success', $message);
    }

    public function destroy($advance)
    {
        try {
            // Find the leave policy by ID
            $advance = AdvanceAmountModel::findOrFail($advance);
    
            // Check if the policy is already inactive
            if ($advance->is_active == 0) {
                // If the policy is already inactive, redirect with a success message
                return redirect()->route('advance-amount.index')->with('success', 'The Advance Amount is already inactive.');
            }
    
            // Mark the leave policy as inactive
            $advance->is_active = 0;
            $advance->save();
    
            // Redirect to the leave policies index with a success message
            return redirect()->route('advance-amount.index')->with('success', 'The Advance Amount record has been deactivated successfully.');
    
        } catch (\Illuminate\Database\Eloquent\ModelNotFoundException $e) {
            // If the policy is not found, redirect with an error message
            return redirect()->route('advance-amount.index')->with('error', 'Advance Amount record not found.');
        } catch (\Illuminate\Database\QueryException $e) {
            // If there is a database error, redirect with an error message
            return redirect()->route('advance-amount.index')->with('error', 'Advance Amount error: ' . $e->getMessage());
        } catch (\Exception $e) {
            // Catch any other exceptions
            return redirect()->route('advance-amount.index')->with('error', 'An unexpected error occurred: ' . $e->getMessage());
        }
    }
    public function getAdvanceDetails(Request $request)
    {
        $advance_amount_id = $request->query('advance_amount_id');
        // Retrieve the advance amount details by ID
        $advance = AdvanceAmountModel::with(['company', 'companyEntity', 'branchEntity'])
            ->join('emp_company_table', 'emp_company_table.emp_comapny_job_id', '=', 'advance_amount.employee_id') // Join emp_company_table
            ->join('employee_personal_details', 'employee_personal_details.emp_per_id', '=', 'emp_company_table.employee_personal_id') // Join employee_personal_details
            ->where('advance_amount.advance_amount_id', $advance_amount_id) // Correct ID column
            ->where('advance_amount.is_active', 1)
            ->select(
                'advance_amount.*',
                'employee_personal_details.first_name',
                'employee_personal_details.middle_name',
                'employee_personal_details.last_name',
                'emp_company_table.employee_id',
                'emp_company_table.emp_comapny_job_id',
            )->first();
    
        if (!$advance) {
            return response()->json(['message' => 'Advance details not found'], 404);
        }
    
        return response()->json($advance);
    }
    

}
