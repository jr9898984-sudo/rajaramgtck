<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;

class Form10Controller extends Controller
{
    public function index(){
        $data['page'] = "pdfFormate.form_10";
        return view('admin-main-view')->with($data);
    }

    public function generateTablePdf()
    {
        // Sample data to populate the table
        $data['page'] = "pdfFormate.form_10";
        
        // Load the Blade view and pass the data to it
        $pdf = Pdf::loadView('pdfFormate.form_10', compact('data'))->setPaper('a4', 'landscape');
        
        // Return the generated PDF to the browser
        return $pdf->stream('table.pdf'); // Use ->download('table.pdf') to force download
    }
}
