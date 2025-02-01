<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class TnChildLabourRegisterPdfFormController extends Controller
{
    //
    public function index(Request $request)
    {
        $data['page'] = "TNPdfForms.tn_child_labour_pdf_form";
    
        // Fetch company hierarchy
       
        // Return the view with the data
        return view('admin-main-view', $data);
    }
}
