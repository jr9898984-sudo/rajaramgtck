<?php

namespace App\Http\Controllers;
use App\Models\ContractLabour;
use Illuminate\Http\Request;

class ContractLabourController extends Controller
{
    protected $CompanyHierarchyController;

    public function __construct(CompanyHierarchyController $CompanyHierarchyController)
    {
        $this->CompanyHierarchyController = $CompanyHierarchyController;
    }
   
    public function index(Request $request)
    {
        $data['companies'] = $this->CompanyHierarchyController->getCompanyHierarchy();
        $query = ContractLabour::join('company', 'company.company_id', '=', 'contract_labour.company_id')
        ->join('company_entity', 'company_entity.company_entity_id', '=', 'contract_labour.company_entity_id')
        ->join('company_branch', 'company_branch.branch_entity_id', '=', 'contract_labour.branch_entity_id')
        ->where('contract_labour.is_active', 1)
        ->select(
            'contract_labour.*',
            'company.company_name',
            'company_entity.entity_name',
            'company_branch.branch_name',
            'company_branch.branch_entity_id',
        );
        if ($request->filled('branch')) {
            $query->where('contract_labour.branch_entity_id', $request->get('branch'));
        }
        $data['labour'] = $query->get();
        $data['page'] = "contractLabours.contract_labour_list";
        return view('admin-main-view')->with($data);
    }

    public function create(Request $request)
    {
        $data['companies'] = $this->CompanyHierarchyController->getCompanyHierarchy();

        $contract_labour_id = $request->query('contract_labour_id');
        
        if ($contract_labour_id) {
            $query = ContractLabour::join('company', 'company.company_id', '=', 'contract_labour.company_id')
            ->join('company_entity', 'company_entity.company_entity_id', '=', 'contract_labour.company_entity_id')
            ->join('company_branch', 'company_branch.branch_entity_id', '=', 'contract_labour.branch_entity_id')
            ->where('contract_labour.contract_labour_id', $contract_labour_id)
            ->where('contract_labour.is_active', 1)
            ->select(
                'contract_labour.*',
                'company.company_name',
                'company_entity.entity_name',
                'company_branch.branch_name'
            );
        
            $data['labour'] = $query->first();
            $data['edit'] = true; 
        } else {

            $data['edit'] = false; 

        }

        $data['page'] = "contractLabours.add_contract_labour";
        return view('admin-main-view')->with($data);
    }

    public function storeOrUpdate(Request $request, $contract_labour_id = null)
    {
        $validated = $request->merge([
            'company_id' => $request->input('company'),
            'company_entity_id' => $request->input('entity'),
            'branch_entity_id' => $request->input('branch'),
        ])->validate([
            'company_id' => 'required|integer',
            'company_entity_id' => 'required|integer',
            'branch_entity_id' => 'required|integer',
            'contract_labour_name' => 'nullable|string|max:255',
            'contract_labour_address' => 'nullable|string|max:255',
            'contract_start_date' => 'nullable|date',
            'contract_end_date' => 'nullable|date|after_or_equal:contract_start_date',
            'nature_of_work' => 'nullable|string|max:255',
            'no_of_contract_workmen_employed' => 'nullable|integer|min:0',
            'no_of_days_worked' => 'nullable|integer|min:0',
            'no_of_mandays_worked' => 'nullable|integer|min:0',
        ]);

        if ($contract_labour_id) {
            $labour = ContractLabour::findOrFail($contract_labour_id);
            $labour->update($validated);
            $message = 'Contract Labour updated successfully!';
        } else {
            ContractLabour::create($validated);
            $message = 'Contract Labour details Added successfully!';
        }

        return redirect()->route('contract-labour.index')->with('success', $message);
    }

    public function destroy($labour)
    {
        try {
            // Find the leave policy by ID
            $labour = ContractLabour::findOrFail($labour);
    
            // Check if the policy is already inactive
            if ($labour->is_active == 0) {
                // If the policy is already inactive, redirect with a success message
                return redirect()->route('contract-labour.index')->with('success', 'The Contract Labour is already inactive.');
            }
    
            // Mark the leave policy as inactive
            $labour->is_active = 0;
            $labour->save();
    
            // Redirect to the leave policies index with a success message
            return redirect()->route('contract-labour.index')->with('success', 'The Contract Labour record has been deactivated successfully.');
    
        } catch (\Illuminate\Database\Eloquent\ModelNotFoundException $e) {
            // If the policy is not found, redirect with an error message
            return redirect()->route('contract-labour.index')->with('error', 'Contract Labour record not found.');
        } catch (\Illuminate\Database\QueryException $e) {
            // If there is a database error, redirect with an error message
            return redirect()->route('contract-labour.index')->with('error', 'Contract Labour error: ' . $e->getMessage());
        } catch (\Exception $e) {
            // Catch any other exceptions
            return redirect()->route('contract-labour.index')->with('error', 'An unexpected error occurred: ' . $e->getMessage());
        }
    }


}
