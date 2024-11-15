<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Models\BussinessCategory;
use App\Models\Tracker;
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
    // public function store(Request $request)
    // {
    //     // Validate the incoming request data
    //     $request->validate([
    //         'category_name' => 'required|string|max:255|unique:business_categories,category_name,' . $request->input('business_category_id') . ',business_category_id', // Ensure company type name is unique, ignoring current record if updating
    //     ]);

    //     // Check if company_type_id is provided for updating
    //     if ($request->input('business_category_id')) {
    //         // Find the existing company type by ID and update it
    //         $category = BussinessCategory::findOrFail($request->input('business_category_id'));
    //         $category->update($request->all());

    //         return redirect()->route('business-category.index')->with('success', 'Business category updated successfully.');
    //     } else {
    //         // Create a new company type with the validated data
    //         BussinessCategory::create($request->all() + ['is_active' => 1]); // Set as active by default

    //         return redirect()->route('business-category.index')->with('success', 'Business category created successfully.');
    //     }
    // }

    public function store(Request $request)
{
    // Validate the incoming request data
    $validatedData = $request->validate([
        'category_name' => 'required|string|max:255|unique:business_categories,category_name,' . $request->input('business_category_id') . ',business_category_id',
    ]);

    // Get the user ID from the request
    $user_id = $request->user()->id; 
    $module = 'BusinessCategory';
    $action = $request->input('business_category_id') ? 'UPDATED' : 'CREATED';

    try {
        if ($request->input('business_category_id')) {
            // Update existing business category
            $category = BussinessCategory::findOrFail($request->input('business_category_id'));
            $oldData = $category->getAttributes(); // Capture old data for tracking
            $category->update($validatedData); // Update with validated data

            // Prepare details for tracking
            $details = [
                'message' => 'Business category updated',
                'business_category_id' => $category->business_category_id,
                'updated_by' => $user_id,
                'old_data' => $oldData,
                'new_data' => $validatedData,
                'timestamp' => now()->toString(),
            ];

            // Log the update action in Tracker
            Tracker::create([
                'action' => $action,
                'model' => $module,
                'record_id' => $category->business_category_id,
                'user_id' => $user_id,
                'details' => json_encode($details),
                'created_at' => now(),
                'updated_at' => now(),
            ]);

            return redirect()->route('business-category.index')->with('success', 'Business category updated successfully.');
        } else {
            // Create a new business category
            $category = BussinessCategory::create($validatedData + ['is_active' => 1]);

            // Prepare details for tracking
            $details = [
                'message' => 'Business category created',
                'business_category_id' => $category->business_category_id,
                'created_by' => $user_id,
                'new_data' => $validatedData,
                'timestamp' => now()->toString(),
            ];

            // Log the create action in Tracker
            Tracker::create([
                'action' => $action,
                'model' => $module,
                'record_id' => $category->business_category_id,
                'user_id' => $user_id,
                'details' => json_encode($details),
                'created_at' => now(),
                'updated_at' => now(),
            ]);

            return redirect()->route('business-category.index')->with('success', 'Business category created successfully.');
        }
    } catch (\Exception $e) {
        // Handle any exceptions that occur
        return redirect()->back()->withErrors(['error' => 'An unexpected error occurred: ' . $e->getMessage()]);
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
    // public function destroy( $business_category_id)
    // {
    // // Manually fetch the BussinessCategory
    // $bussinessCategory = BussinessCategory::find($business_category_id);

    // if ($bussinessCategory) {
    //     $bussinessCategory->update(['is_active' => 0]);
    //     return redirect()->route('business-category.index')->with('success', 'Business category deactivated successfully.');
    // }

    // return redirect()->route('business-category.index')->with('error', 'Business category not found.');
    // }

    public function destroy(Request $request, string $id)
{
    // Attempt to find the BusinessCategory by its ID and check if it is active
    $businessCategory = BussinessCategory::where('business_category_id', $id)->where('is_active', 1)->first();

    if ($businessCategory) {
        // Update the is_active status to 0 to deactivate the business category
        $businessCategory->update(['is_active' => 0]);

        // Get necessary details for logging
        $user_id = $request->user()->id; // Get the user ID from the authenticated user
        $action = 'DEACTIVATED'; // Define the action (DEACTIVATED instead of DELETED)
        $module = 'BusinessCategory'; // Define the module (BusinessCategory)

        // Prepare details for logging
        $details = [
            'message' => 'Business category deactivated', // Change to deactivated for clarity
            'business_category_name' => $businessCategory->name, // Assuming the category has a name
            'business_category_id' => $businessCategory->business_category_id, // Use the correct column
            'deactivated_by' => $user_id, // Record who deactivated the business category
            'timestamp' => now()->toString(),
        ];

        // Log the action in the Tracker model
        Tracker::create([
            'action' => $action,          // Set the action
            'model' => $module,           // Set the module name
            'record_id' => $businessCategory->business_category_id, // Set the ID of the deactivated business category
            'user_id' => $user_id,        // Set the user ID who performed the action
            'details' => json_encode($details), // Convert details to JSON
            'created_at' => now(),        // Timestamp for when the action was logged
            'updated_at' => now(),        // Timestamp for when the action was logged
        ]);

        // Redirect to the business category index page with a success message
        return redirect()->route('business-category.index')->with('success', 'Business category deactivated successfully.');
    }

    // Redirect with an error message if the business category is not found or already inactive
    return redirect()->route('business-category.index')->with('error', 'Business category not found or already deactivated.');
}

    
}
