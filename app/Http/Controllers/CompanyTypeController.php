<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\CompanyType;

use function PHPSTORM_META\type;

class CompanyTypeController extends Controller
{
    public function index()
    {
        // Retrieve all active cities with their associated states using a join
        $data['page'] = "companyType.companyType_list";
        $data['types'] = CompanyType::where('is_active', 1)->orderBy('company_type_name', 'asc')->get(); 
        return view('admin-main-view')->with($data);
    }
    public function create()
    {
        $data['page'] = "companyType.add_company_type";
        return view('admin-main-view')->with($data); // Pass data to the view
    }
    
    public function store(Request $request)
    {
        // Validate the incoming request data
        $request->validate([
            'company_type_name' => 'required|string|max:255|unique:company_types,company_type_name,' . $request->input('company_type_id') . ',company_type_id', // Ensure company type name is unique, ignoring current record if updating
        ]);

        // Check if company_type_id is provided for updating
        if ($request->input('company_type_id')) {
            // Find the existing company type by ID and update it
            $type = CompanyType::findOrFail($request->input('company_type_id'));
            $type->update($request->all());

            return redirect()->route('company-types.index')->with('success', 'Company Type updated successfully.');
        } else {
            // Create a new company type with the validated data
            CompanyType::create($request->all() + ['is_active' => 1]); // Set as active by default

            return redirect()->route('company-types.index')->with('success', 'Company Type created successfully.');
        }
    }

    
    public function show(string $id)
    {
        $data['page'] = "companyType.add_company_type"; 
        $data['edit'] = $id;

        // Retrieve the zone with active status
        $companytype = CompanyType::where('company_type_id', $id)->where('is_active', 1)->first();

        if (!$companytype) {
            return redirect()->route('company-types.index')->withErrors(['msg' => 'Comapny Type not found or is not active.']);
        }

        $data['ComapnyTypeData'] = $companytype; // Pass the active zone data to the view
        return view('admin-main-view')->with($data);
    }
    public function destroy(CompanyType $companytype)
    {
        // Deactivate the zone instead of deleting
        $companytype->update(['is_active' => 0]);

        return redirect()->route('company-types.index')->with('success', 'Company Type deactivated successfully.');
    }

}
