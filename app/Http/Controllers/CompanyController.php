<?php

namespace App\Http\Controllers;

use App\Models\CompanyModel;
use App\Models\CompanyEntity;

use Illuminate\Http\Request;

class CompanyController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {

        $data['page'] = "company.companies_list";
        $data['companies'] = CompanyModel::all()->where('status', 1);
        $data['companies'] = CompanyModel::withCount('entities')->get();
        return view('admin-main-view')->with($data);
    }



    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $data['page'] = "company.add_company";
        return view('admin-main-view')->with($data);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        // Validate the incoming request data
        $request->validate([
            'company' => 'required|string|max:255',
            'company_registered_date' => 'required|date',
            'company_address' => 'required|string|max:255',
            'prefix' => 'required|unique:company|string|min:4|max:4',
        ]);


        if ($request->post('company_id') == 0) {
            // If it doesn't exist, create the new record
            CompanyModel::create([
                'company_name' => $request->post('company'),
                'company_registered_date' => $request->post('company_registered_date'),
                'company_address' => $request->post('company_address'),
                'prefix' => $request->post('companyshortform'),
                'created_at' => now(),
                'updated_at' => now(),
            ]);


            return redirect('/company')->with('message', 'Company successfully created');

        } else {
            // If company ID is not 0, update the existing company
            CompanyModel::where('company_id', $request->post('company_id'))->update([
                'company_name' => $request->post('company'),
                'company_registered_date' => $request->post('company_registered_date'),
                'company_address' => $request->post('company_address'),
                'updated_at' => now(),
            ]);
            return redirect('/company')->with('success', 'Company information successfully updated!');
        }


    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        // Define the page for the view
        $data['page'] = "entity.entity_list";
        
        // Retrieve CompanyEntity records based on the company_id and eager load the company relationship
        $data['companies'] = CompanyEntity::with('company')->where('company_id', $id)->get();
        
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
    public function destroy(string $id)
    {
        //
    }


}
