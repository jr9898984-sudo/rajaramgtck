<?php

namespace App\Http\Controllers;

use App\Models\EmpFormDetails;
use Illuminate\Http\Request;

class empyformdetailsController extends Controller
{
    public function index()
    {
        $data['userDetails'] = session('user_details');
        $data['page'] = "forms.empy_form_details";

        $data['form'] = EmpFormDetails::where('is_active', 1)->orderBy('form_name', 'asc')->get();
       
                return view('admin-main-view')->with($data);
    }
}
