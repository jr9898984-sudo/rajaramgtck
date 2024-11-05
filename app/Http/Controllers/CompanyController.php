<?php

namespace App\Http\Controllers;

use App\Models\CompanyModel;
use App\Models\CompanyEntity;
use App\Models\Tracker;

use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class CompanyController extends Controller
{

    public function index()
    {
        $data['userDetails'] = session('user_details');
        $data['page'] = "company.companies_list";
    
        // Get companies that have at least one active entity and count the entities
        $data['companies'] = CompanyModel::withCount(['entities' => function ($query) {
            $query->where('is_active', 1); // Filter active entities only
        }])->where('status', 1)->whereHas('entities', function ($query) {
            $query->where('is_active', 1); // Ensure the company has at least one active entity
        })->get();
    
        return view('admin-main-view')->with($data);
    }
    



    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $data['userDetails'] = session('user_details');
        $data['page'] = "company.add_company";
        return view('admin-main-view')->with($data);
    }

    public function store(Request $request)
    {
        // Validate the incoming request data
        $request->validate([
            'company' => 'required|string|max:255',
            'company_registered_date' => 'required|date',
            'company_address' => 'required|string|max:255',
            'prefix' => 'required|string|min:4|max:4|' . Rule::unique('company')->whereNot('company_id', $request->post('company_id')),
        ]);
    
        // Check if we're creating a new company or updating an existing one
        if ($request->post('company_id') == 0) {
            // Creating a new company
            $company = CompanyModel::create([
                'company_name' => $request->post('company'),
                'company_registered_date' => $request->post('company_registered_date'),
                'company_address' => $request->post('company_address'),
                'prefix' => $request->post('prefix'),
                'created_at' => now(),
                'updated_at' => now(),
            ]);
    
            $insertedId = $company->company_id; // Assuming 'company_id' is the primary key in your CompanyModel
            $user_id = $request->user_id; // Get the user ID from the request
            $action = 'ADDED'; // Define the action
            $module = 'Company'; // Define the module
            $details = [
                'message' => 'Company added',
                'company_name' => $company->company_name,
                'company_id' => $insertedId,
                'added_by' => $user_id,
                'timestamp' => now()->toString(),
            ];
    
            // Log the action in the Tracker model for company creation
            Tracker::create([
                'action' => $action,        // Set the action
                'model' => $module,         // Set the module name
                'record_id' => $insertedId, // Set the ID of the newly created company
                'user_id' => $user_id,      // Set the user ID who performed the action
                'details' => json_encode($details), // Convert details to JSON
                'created_at' => now(),      // Timestamp for when the action was logged
                'updated_at' => now(),      // Timestamp for when the action was logged
            ]);
    
            return redirect('/companies')->with('message', 'Company successfully created');
        } else {
            // Updating an existing company
            $companyId = $request->post('company_id');
            $company = CompanyModel::find($companyId); // Fetch the existing company to log the details
    
            // Update the company information
            CompanyModel::where('company_id', $companyId)->update([
                'company_name' => $request->post('company'),
                'company_registered_date' => $request->post('company_registered_date'),
                'company_address' => $request->post('company_address'),
                'updated_at' => now(),
            ]);
    
            // Prepare details for logging
            $user_id = $request->user_id; // Get the user ID from the request
            $action = 'UPDATED'; // Define the action for update
            $module = 'Company'; // Define the module
            $details = [
                'message' => 'Company updated',
                'company_name' => $company->company_name, // Use the original name before update
                'company_id' => $companyId,
                'updated_name' => $request->post('company'),
                'updated_by' => $user_id,
                'timestamp' => now()->toString(),
            ];
    
            // Log the action in the Tracker model for company update
            Tracker::create([
                'action' => $action,        // Set the action
                'model' => $module,         // Set the module name
                'record_id' => $companyId,  // Set the ID of the updated company
                'user_id' => $user_id,      // Set the user ID who performed the action
                'details' => json_encode($details), // Convert details to JSON
                'created_at' => now(),      // Timestamp for when the action was logged
                'updated_at' => now(),      // Timestamp for when the action was logged
            ]);
    
            return redirect('/companies')->with('success', 'Company information successfully updated!');
        }
    }
    
    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        $data['userDetails'] = session('user_details');

        // Define the page for the view
        $data['page'] = "company.add_company";
        $data['edit']=1;
        // Retrieve CompanyEntity records based on the company_id and eager load the company relationship
        $data['companyData'] = CompanyModel::find($id);

        // Return the view with the data
        return view('admin-main-view')->with($data);
    }




    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        CompanyModel::where('company_id', $id)->update([
            'company_name' => $request->post('company'),
            'company_registered_date' => $request->post('company_registered_date'),
            'company_address' => $request->post('company_address'),
            'prefix' => $request->post('companyshortform'),
            'updated_at' => now()
        ]);
    }

    public function checkShortcode(Request $request)
    {
        $companyShortForm = $request->input('companyshortform');
        $companyId = $request->input('company_id');

        $query = CompanyModel::where('prefix', $companyShortForm);

        // Exclude the current company in case of editing
        if ($companyId != 0) {
            $query->where('company_id', '!=', $companyId);
        }

        $exists = $query->exists();

        return response()->json(['exists' => $exists]);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Request $request, string $id)
{
    // Attempt to find the company by its ID and check if it is active
    $company = CompanyModel::where('company_id', $id)->where('is_active', 1)->first();

    if ($company) {
        // Update the is_active status to 0 to deactivate the company
        $company->update(['is_active' => 0]);
        CompanyEntity::where('company_id', $id)->where('is_active', 1)->update(['is_active' => 0]);


        // Get necessary details for logging
        $user_id = $request->user()->id; // Get the user ID from the authenticated user
        $action = 'DELETED'; // Define the action
        $module = 'Company'; // Define the module

        // Prepare details for logging
        $details = [
            'message' => 'Company deactivated', // Change to deactivated for clarity
            'company_name' => $company->company_name,
            'company_id' => $company->company_id, // Use the correct variable
            'deactivated_by' => $user_id, // Record who deactivated the company
            'timestamp' => now()->toString(),
        ];

        // Log the action in the Tracker model
        Tracker::create([
            'action' => $action,        // Set the action
            'model' => $module,         // Set the module name
            'record_id' => $company->company_id, // Set the ID of the deactivated company
            'user_id' => $user_id,      // Set the user ID who performed the action
            'details' => json_encode($details), // Convert details to JSON
            'created_at' => now(),      // Timestamp for when the action was logged
            'updated_at' => now(),      // Timestamp for when the action was logged
        ]);

        return redirect()->route('companies.index')->with('success', 'Company deactivated successfully.');
    }

    // Redirect with an error message if the company is not found or already inactive
    return redirect()->route('companies.index')->with('error', 'Company not found or already deactivated.');
}

    

}
