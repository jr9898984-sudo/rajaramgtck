<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Models\CompanyModel;
use App\Models\CompanyEntity;

use Illuminate\Http\Request;
use App\Models\employee_model;
class employee_controller extends Controller
{
    function create()
    {
        $data['page'] = "employees.add_employees"; 
        $data['company'] = CompanyModel::all()->where('status',1);
        // return view('admin-main-view')->with($data);
        
        $data['page'] = "employees.add_employees"; 
        $data['company'] = CompanyEntity::all()->where('status',1);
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
