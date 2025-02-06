<?php

namespace App\Http\Controllers;
use Barryvdh\DomPDF\Facade\Pdf;

use Illuminate\Http\Request;

class TnLwfFormBGranarayHalfPdfFormController extends Controller
{
    //
    public function index(Request $request)
    {
        $data['page'] = "TNPdfForms.tn_lwf_form_b_half_year_granary_pdf_form";
    
        // Fetch company hierarchy
       
        // Return the view with the data
        return view('admin-main-view', $data);
    }
    public function generateTablePdf()
    {
        // Sample data to populate the table
        $data['page'] = "TNPdfForms.tn_lwf_form_b_half_year_granary_pdf_form";
        
        // Load the Blade view and pass the data to it
        $pdf = Pdf::loadView('TNPdfForms.tn_lwf_form_b_half_year_granary_pdf_form', compact('data'))->setPaper('a1', 'landscape');
        
        // Return the generated PDF to the browser
        return $pdf->stream('table.pdf'); // Use ->download('table.pdf') to force download
    }
}
