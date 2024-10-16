<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Models\ServiceType;
use Illuminate\Http\Request;

class ServiceTypeController extends Controller
{
    public function index()
    {
        // Retrieve all active cities with their associated states using a join
        $data['page'] = "servicetypes.service_types_list";
        $data['types'] = ServiceType::where('is_active', 1)->orderBy('service_type_name', 'asc')->get(); 
        return view('admin-main-view')->with($data);
    }
}
