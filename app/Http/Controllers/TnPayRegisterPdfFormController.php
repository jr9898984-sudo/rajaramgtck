<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class TnPayRegisterPdfFormController extends Controller
{
    //
    public function index(Request $request)
    {
        $data['page'] = "TNPdfForms.tn_pay_register_pdf_form";
    
        // Fetch company hierarchy
       
        // Return the view with the data
        return view('admin-main-view', $data);
    }
}
