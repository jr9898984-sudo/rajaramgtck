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
        $data['companies'] = CompanyModel::all()->where('status',1);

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
        if($request->post(key: 'company_id')==0)
        {
            CompanyModel::createOrFirst([
                'company_name' =>  $request->post('company'),
                'company_registered_date'=>$request->post('company_registered_date'),
                'company_address'=>$request->post('company_address'),
                'prefix'=>$request->post('companyshortform'),
                'created_at' => now(),
                'updated_at'=>now()
            ]);
        }else{
            CompanyModel::where('company_id',$request->post(key: 'company_id'))->update(['company_name' =>  $request->post('company'),
            'company_registered_date'=>$request->post('company_registered_date'),
            'company_address'=>$request->post('company_address'),
            'prefix'=>$request->post('companyshortform'),
            'updated_at'=>now()]);
        }

       return redirect('/company')->with('success', 'Item successfully created!');
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        $data['page']="company.add_company";
        $data['edit']=1;
        $data['companyData']=CompanyModel::find($id);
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
        CompanyModel::where('company_id',$id)->update(['company_name' =>  $request->post('company'),
            'company_registered_date'=>$request->post('company_registered_date'),
            'company_address'=>$request->post('company_address'),
            'prefix'=>$request->post('companyshortform'),
            'updated_at'=>now()]);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        //
    }

    
}
