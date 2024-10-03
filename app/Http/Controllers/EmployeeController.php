<?php

namespace App\Http\Controllers;
use App\Http\Controllers\Controller;
use App\Models\CompanyModel;
use App\Models\CompanyEntity;

use Illuminate\Http\Request;
use App\Models\employee_model;


class EmployeeController extends Controller
{ 
    function edit(){
        $data['page'] = "employees.edit_employee"; 
        $data['company'] = CompanyModel::all()->where('status',1);        
        $data['company'] = CompanyEntity::all()->where('status',1);
        return view('admin-main-view')->with($data); 

    }
    
    function create()
    {
        $data['page'] = "employees.add_employee"; 
        $data['companies'] = CompanyModel::all()->where('status',1);        
        // $data['company'] = CompanyEntity::all()->where('status',1);
        return view('admin-main-view')->with($data); 
    }
    public function getAllEntities()
    {
        $entities = CompanyEntity::all();
        return response()->json($entities);
    }

    public function getAllCompany()
    {
        $companies = CompanyModel::all();
        return response()->json($companies);
    }

    
}
