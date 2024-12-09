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

    public function create(Request $request)
    {
        $data['companies'] = $this->CompanyHierarchyController->getCompanyHierarchy();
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
            'rate' => 'required',   
            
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
}
