<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class DashboardController extends Controller
{
    //
    public function index()
    {
    
        $data['userDetails'] = session('user_details');
       
        $data['page']="dashboard";
        return view('admin-main-view')->with($data); // Assuming you have a view called 'dashboard.blade.php'
    }
}
