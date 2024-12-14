<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class FormateController extends Controller
{
    public function index(){
        $data['page'] = "pdfFormate.form_5";
        // $data['page'] = "pdfFormate.form_6";
        // $data['page'] = "pdfFormate.form_7";
        // $data['page'] = "pdfFormate.form_8";
        // $data['page'] = "pdfFormate.form_9";
        // $data['page'] = "pdfFormate.form_10";
        // $data['page'] = "pdfFormate.form_11";
        return view('admin-main-view')->with($data);
    }
}
