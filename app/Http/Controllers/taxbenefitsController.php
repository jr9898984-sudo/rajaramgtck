<?php

namespace App\Http\Controllers;

use App\Models\TaxBenefits;
use Illuminate\Http\Request;

class taxbenefitsController extends Controller
{
    //
    protected $CompanyHierarchyController;

    public function __construct(CompanyHierarchyController $CompanyHierarchyController)
    {
        $this->CompanyHierarchyController = $CompanyHierarchyController;
    }

    public function index()
    {
        $data['companies'] = $this->CompanyHierarchyController->getCompanyHierarchy();
        $data['page'] = "leave management.tax_benefits_list";
        $query = TaxBenefits::with(['company'])
        ->where('is_active', 1);
        $data['taxbenefits'] = $query->get();
        return view('admin-main-view')->with($data);
    }

    // public function create(Request $request)
    // {  
    //     $data['companies'] = $this->CompanyHierarchyController->getCompanyHierarchy();
    
    //     $tax_id = $request->query('tax_id');
    //     if ($tax_id) {
    //         $data['taxbenefits'] = TaxBenefits::where('tax_id', $tax_id)->first();
    //         // Ensure no extra spaces in column names
    //         $data['edit'] = true; 
    //     } else {
    //         $data['edit'] = false; 
    //     }
    
    //     $data['page'] = "leave management.add_tax_benefits";
    
    //     return view('admin-main-view')->with($data);
    // }
    public function create(Request $request)
    {
        $data['companies'] = $this->CompanyHierarchyController->getCompanyHierarchy();
        
        $tax_id = $request->query('tax_id');
        if ($tax_id) {
            $query = TaxBenefits::select(
                'tax_benefits.*',
                'emp_company_table.*'
            )
            ->leftJoin('emp_company_table', 'tax_benefits.company_id', '=', 'emp_company_table.company_id')
            ->where('tax_benefits.tax_id', $tax_id);
        
            $data['taxbenefits'] = $query->first(); // Fetch a single record
            $data['edit'] = true; 
        } else {
            $data['edit'] = false; 
        }

        
        $data['page'] = "leave management.add_tax_benefits";
        return view('admin-main-view')->with($data);
    }
    
    public function storeOrUpdate(Request $request, $tax_id = null)
    {
        
        $validated = $request->merge([
            'company_id' => $request->input('companySelect'),
           
        ])->validate([
            'company_id'=> 'required',
            'tax_name' => 'required|string|max:50',  
            'rate' => 'required|',   
            
        ]);
        
        if ($tax_id) {

            $taxbenefits = TaxBenefits::findOrFail($tax_id);
            $taxbenefits->update($validated);
            $message = 'Tax Benefits updated successfully!';
        } else {
            TaxBenefits::create($validated);
            $message = 'Tax Benefits created successfully!';
        }

        return redirect()->route('taxbenefits.index')->with('success', $message);
    }
    
    public function destroy($taxbenefits)
    {
        try {
            // Find the leave policy by ID
            $taxbenefits = TaxBenefits::findOrFail($taxbenefits);
            // Check if the policy is already inactive
            if ($taxbenefits->is_active == 0) {
                // If the policy is already inactive, redirect with a success message
                return redirect()->route('taxbenefits.index')->with('success', 'The  taxbenefits is already inactive.');
            }
  
            // Mark the leave policy as inactive
            $taxbenefits->is_active = 0;
            $taxbenefits->save();
    
            // Redirect to the leave policies index with a success message
            return redirect()->route('taxbenefits.index')->with('success', 'The taxbenefits has been deactivated successfully.');
    
        } catch (\Illuminate\Database\Eloquent\ModelNotFoundException $e) {
            // If the policy is not found, redirect with an error message
            return redirect()->route('taxbenefits.index')->with('error', 'taxbenefits not found.');
        } catch (\Illuminate\Database\QueryException $e) {
            // If there is a database error, redirect with an error message
            return redirect()->route('taxbenefits.index')->with('error', 'Database error: ' . $e->getMessage());
        } catch (\Exception $e) {
            // Catch any other exceptions
            return redirect()->route('taxbenefits.index')->with('error', 'An unexpected error occurred: ' . $e->getMessage());
        }
    }
}
