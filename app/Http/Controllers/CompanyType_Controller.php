<?php

namespace App\Http\Controllers;
use App\Models\CompanyType;

use Illuminate\Http\Request;

class CompanyType_Controller extends Controller
{
    
    function create()
    {
        $data['page'] = "entity.add_entity";
        $data['companies_types'] = CompanyType::where ('is_active',1);
       
        return view('admin-main-view')->with($data);
    }

}

