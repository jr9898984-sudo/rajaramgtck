<?php

namespace App\Http\Controllers;

use App\Models\ServiceType;
use Illuminate\Http\Request;

class ServiceType_Controller extends Controller
{
    public function show(string $id)
    {
        $data['page'] = "branch.add_branch";
        $data['servicetype'] = ServiceType::where('is_active',1);
        return view('admin-main-view')->with($data);
    }
}