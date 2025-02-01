<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class TnRegisterEmpPdfFormController extends Controller
{
    //
    public function index(Request $request)
    {
        $data['page'] = "TNPdfForms.tn_form_u_emp_register_pdf_form";
    
        // Fetch company hierarchy
       
        // Return the view with the data
        return view('admin-main-view', $data);
    }
}
