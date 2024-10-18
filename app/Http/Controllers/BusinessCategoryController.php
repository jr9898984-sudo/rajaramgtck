<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Models\BussinessCategory;
use Illuminate\Http\Request;

class BusinessCategoryController extends Controller
{
    public function index()
    {
        
        $data['page'] = "businessCategory.business_category_list";
        $data['categories'] = BussinessCategory::where('is_active', 1)->orderBy('category_name', 'asc')->get(); 
        return view('admin-main-view')->with($data);
    }
    public function create()
    {
        $data['page'] = "businessCategory.add_business_category";
        return view('admin-main-view')->with($data);
    }
    public function store(Request $request)
    {
        // Validate the incoming request data
        $request->validate([
            'category_name' => 'required|string|max:255|unique:business_categories,category_name,' . $request->input('business_category_id') . ',business_category_id', // Ensure company type name is unique, ignoring current record if updating
        ]);

        // Check if company_type_id is provided for updating
        if ($request->input('business_category_id')) {
            // Find the existing company type by ID and update it
            $category = BussinessCategory::findOrFail($request->input('business_category_id'));
            $category->update($request->all());

            return redirect()->route('business-category.index')->with('success', 'Business category updated successfully.');
        } else {
            // Create a new company type with the validated data
            BussinessCategory::create($request->all() + ['is_active' => 1]); // Set as active by default

            return redirect()->route('business-category.index')->with('success', 'Business category created successfully.');
        }
    }
    public function show(string $id)
    {
        $data['page'] = "businessCategory.add_business_category"; 
        $data['edit'] = $id;

        // Retrieve the zone with active status
        $business = BussinessCategory::where('business_category_id', $id)->where('is_active', 1)->first();

        if (!$business) {
            return redirect()->route('business-category.index')->withErrors(['msg' => 'Business category not found or is not active.']);
        }

        $data['businessData'] = $business; // Pass the active zone data to the view
        return view('admin-main-view')->with($data);
    }
    public function destroy( $business_category_id)
    {
    // Manually fetch the BussinessCategory
    $bussinessCategory = BussinessCategory::find($business_category_id);

    if ($bussinessCategory) {
        $bussinessCategory->update(['is_active' => 0]);
        return redirect()->route('business-category.index')->with('success', 'Business category deactivated successfully.');
    }

    return redirect()->route('business-category.index')->with('error', 'Business category not found.');
    }


}
