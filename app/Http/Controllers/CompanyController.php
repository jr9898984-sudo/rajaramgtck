<?php

namespace App\Http\Controllers;

use App\Models\CompanyModel;
use Illuminate\Http\Request;

class CompanyController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(){

        $data['page']="company.companies_list";
        $data['companies'] = [
            ['id' => 1, 'name' => 'GreenTick HR Solutions'],
            ['id' => 2, 'name' => 'GreenTick HR Solutions Private Limited'],
            ['id' => 3, 'name' => 'GTick Compliance Solutions Private Limited'],
        ];
        // $data['company_name']=["GreenTick HR Solutions","GreenTick HR Solutions Private Limited","GTick Compliance Solutions Private Limited"];
        return view('admin-main-view')->with($data);
    }

    public function addCompany()
    {
        echo 'sss';
        $data['page']="company.add_company";
        
        return view('admin-main-view')->with($data);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $data['page']="company.add_company";
        return view('admin-main-view')->with($data);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        CompanyModel::createOrFirst([
            'company_name' =>  $request->post('company'), # declared as fillable on Product model
            'created_at' => now(),
            'updated_at'=>now()
        ]);
       return redirect('/company/create')->with('success', 'Item successfully created!');
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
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
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        //
    }
}
