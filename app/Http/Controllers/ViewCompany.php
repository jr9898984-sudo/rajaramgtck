<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class ViewCompany extends Controller
{


    public function index(){
        $data['page']="companies_list";
        return view('admin-main-view')->with($data);
    }

    public function addCompany()
    {
        $data['page']="company.add_company";
        return view('admin-main-view')->with($data);
    }
}
