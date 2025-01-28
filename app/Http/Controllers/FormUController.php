<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class FormUController extends Controller
{
    //
    public function index(Request $request)
    {
        // Fetch company hierarchy
        // $data['companies'] = $this->CompanyHierarchyController->getCompanyHierarchy();
    
        // Build the compliance query

    
        // Specify the page for rendering
        $data['page'] = 'pdfformate.pdfformU';
    
        // Return the view with data
        return view('admin-main-view')->with($data);
    }
}
