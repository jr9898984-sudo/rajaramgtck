<?php

namespace App\Http\Controllers;

use App\Models\City;
use App\Models\CompanyModel;
use App\Models\CompanyEntity;
use App\Models\State;
use App\Models\Tracker;

use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class CompanyController extends Controller
{

    public function index()
    {
        $data['userDetails'] = session('user_details');
        $data['page'] = "company.companies_list";
        $data['companies'] = CompanyModel::withCount(['entities' => function ($query) {
            $query->where('is_active', 1); // Only count active entities
        }])
        ->with([
            'state:id,state_name', // Assuming a 'state' relationship exists
            'city:id,city_name',  // Assuming a 'city' relationship exists
        ])
        ->where('is_active', 1) // Only get active companies
        ->get();
        // dd($data['companies']);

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
    // public function store(Request $request)
    // {
    //     // Validate the incoming request data

    //     $state = State::where('state_name', $request->StatutoryStateSelect)->first();
    //     $city = City::where('city_name', $request->StatutoryCitySelect)->orWhere('alternate_city_name',$request->StatutoryCitySelect)->first();

    //    $validate= $request->merge([
    //         'state_id' => $state ? $state->id : null, // Assign the state ID
    //         'city_id' => $city ? $city->id : null,    // Assign the city ID
    //     ])->validate([
    //         'company' => 'required|string|max:255',
    //         'company_address' => 'required|string|max:255',
    //         'prefix' => 'required|string|min:4|max:4|' . Rule::unique('company')->whereNot('company_id', $request->post('company_id')),
    //         'pincode'=>'required|min:6|max:6',
    //         'state_id' => 'required|exists:states,id',
    //         'city_id' => 'required|exists:cityes,id',
    //     ]);


    //     // Initialize the message variable
    //     $message = '';

    //     // Check if we're creating a new company or updating an existing one
    //     if ($request->post('company_id') == 0) {
    //         // Creating a new company
    //         $company = CompanyModel::create([
    //             'company_name' => $request->post('company'),
    //             'company_registered_date' => $request->post('company_registered_date'),
    //             'company_address' => $request->post('company_address'),
    //             'pincode'=>$request->post('pincode'),
    //             'city_id'=>$validate['city_id'],
    //             'state_id'=>$validate['state_id'],
    //             'prefix' => $request->post('prefix'),
    //             'created_at' => now(),
    //             'updated_at' => now(),
    //         ]);

    //         // Set message for creation
    //         $message = 'Company successfully created';

    //         // Action logging for creation
    //         $insertedId = $company->company_id;
    //         $user_id = $request->user_id;
    //         $action = 'ADDED';
    //         $module = 'Company';
    //         $details = [
    //             'message' => 'Company added',
    //             'company_name' => $company->company_name,
    //             'company_id' => $insertedId,
    //             'added_by' => $user_id,
    //             'timestamp' => now()->toString(),
    //         ];



    //     } else {
    //         // Updating an existing company
    //         $companyId = $request->post('company_id');
    //         $company = CompanyModel::find($companyId);

    //         // Update the company
    //         CompanyModel::where('company_id', $companyId)->update([
    //             'company_name' => $request->post('company'),
    //             'company_registered_date' => $request->post('company_registered_date'),
    //             'company_address' => $request->post('company_address'),
    //             'pincode'=>$request->post('pincode'),
    //             'city_id'=>$request->post('city_id'),
    //             'state_id'=>$request->post('state_id'),
    //             'updated_at' => now(),
    //         ]);

    //         // Set message for update
    //         $message = 'Company successfully updated';

    //         // Action logging for update
    //         $user_id = $request->user_id;
    //         $action = 'UPDATED';
    //         $module = 'Company';
    //         $details = [
    //             'message' => 'Company updated',
    //             'company_name' => $company->company_name,
    //             'company_id' => $companyId,
    //             'updated_name' => $request->post('company'),
    //             'updated_by' => $user_id,
    //             'timestamp' => now()->toString(),
    //         ];


    //     }

    //     Tracker::create([
    //         'action' => $action,
    //         'model' => $module,
    //         'record_id' => $insertedId,
    //         'user_id' => $user_id,
    //         'details' => json_encode($details),
    //         'created_at' => now(),
    //         'updated_at' => now(),
    //     ]);

    //     // Redirect with success message
    //     return redirect('/companies')->with('success', $message);
    // }

    public function store(Request $request)
{
    // Validate the incoming request data
    $state = State::where('state_name', $request->StatutoryStateSelect)->first();
    $city = City::where('city_name', $request->StatutoryCitySelect)->orWhere('alternate_city_name', $request->StatutoryCitySelect)->first();

    $validate = $request->merge([
        'state_id' => $state ? $state->id : null, // Assign the state ID
        'city_id' => $city ? $city->id : null,    // Assign the city ID
    ])->validate([
        'company' => 'required|string|max:255',
        'company_address' => 'required|string|max:255',
        'prefix' => 'required|string|min:4|max:4|' . Rule::unique('company')->whereNot('company_id', $request->post('company_id')),
        'pincode' => 'required|min:6|max:6',
        'state_id' => 'required|exists:states,id',
        'city_id' => 'required|exists:cityes,id',
    ]);

    // Initialize the message variable
    $message = '';

    // Check if we're creating a new company or updating an existing one
    if ($request->post('company_id') == 0) {
        // Creating a new company
        $company = CompanyModel::create([
            'company_name' => $request->post('company'),
            'company_registered_date' => $request->post('company_registered_date'),
            'company_address' => $request->post('company_address'),
            'pincode' => $request->post('pincode'),
            'city_id' => $validate['city_id'],
            'state_id' => $validate['state_id'],
            'prefix' => $request->post('prefix'),
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        // Set message for creation
        $message = 'Company successfully created';

        // Set insertedId for tracker (created record's ID)
        $insertedId = $company->company_id;

        // Action logging for creation
        $user_id = $request->user_id;
        $action = 'ADDED';
        $module = 'Company';
        $details = [
            'message' => 'Company added',
            'company_name' => $company->company_name,
            'company_id' => $insertedId,
            'added_by' => $user_id,
            'timestamp' => now()->toString(),
        ];

    } else {
        // Updating an existing company
        $companyId = $request->post('company_id');
        $company = CompanyModel::find($companyId);

        // Update the company
        CompanyModel::where('company_id', $companyId)->update([
            'company_name' => $request->post('company'),
            'company_registered_date' => $request->post('company_registered_date'),
            'company_address' => $request->post('company_address'),
            'pincode' => $request->post('pincode'),
            'city_id' => $request->post('city_id'),
            'state_id' => $request->post('state_id'),
            'updated_at' => now(),
        ]);

        // Set message for update
        $message = 'Company successfully updated';

        // Set insertedId for tracker (updated record's ID)
        $insertedId = $companyId;

        // Action logging for update
        $user_id = $request->user_id;
        $action = 'UPDATED';
        $module = 'Company';
        $details = [
            'message' => 'Company updated',
            'company_name' => $company->company_name,
            'company_id' => $companyId,
            'updated_name' => $request->post('company'),
            'updated_by' => $user_id,
            'timestamp' => now()->toString(),
        ];
    }

    // Tracker logging
    Tracker::create([
        'action' => $action,
        'model' => $module,
        'record_id' => $insertedId,  // Now this will always be set, either from create or update
        'user_id' => $user_id,
        'details' => json_encode($details),
        'created_at' => now(),
        'updated_at' => now(),
    ]);

    // Redirect with success message
    return redirect('/companies')->with('success', $message);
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
        $data['companyData'] = CompanyModel::with([
            'state:id,state_name', // Assuming a 'state' relationship exists
            'city:id,city_name',   // Assuming a 'city' relationship exists
        ])->where('company_id', $id)->first();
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



public function deleteCompanies($company_id)
{
    try {
        // Query to check if the company exists
        $company = CompanyModel::findOrFail($company_id); // Assuming you have a Company model

        // Check if the company is already inactive
        if ($company->is_active == 0) {
            return response()->json([
                'success' => false,
                'message' => 'The company is already inactive.'
            ], 400);
        }

        // Mark the company as inactive
        $company->is_active = 0;
        $company->save();

        if (CompanyEntity::where('company_id', $company_id)
        ->where('is_active', 1)
        ->exists()) {

            CompanyEntity::where('company_id', $company_id)->update(['is_active' => 0]);
        }




        // Respond with success message
        return response()->json([
            'success' => true,
            'message' => 'The company has been marked as inactive successfully.'
        ]);

    } catch (\Illuminate\Database\Eloquent\ModelNotFoundException $e) {
        return response()->json([
            'success' => false,
            'message' => 'Company not found.'
        ], 404);
    } catch (\Illuminate\Database\QueryException $e) {
        return response()->json([
            'success' => false,
            'message' => 'Database error: ' . $e->getMessage()
        ], 500);
    } catch (\Exception $e) {
        return response()->json([
            'success' => false,
            'message' => 'An unexpected error occurred: ' . $e->getMessage()
        ], 500);
    }
}




}
