<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class branch_controller extends Controller
{
    public function index(){

        $data['page']="branch.branch_name";
        return view('admin-main-view')->with($data);
    }
}
