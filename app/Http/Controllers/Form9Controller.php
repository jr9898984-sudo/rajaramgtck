<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;

class Form9Controller extends Controller
{
    public function index(){
        $data['page'] = "pdfFormate.form_9";
        return view('admin-main-view')->with($data);
    }

    public function generateTablePdf()
    {
        // Sample data to populate the table
        $data['page'] = "pdfFormate.form_9";
        
        // Load the Blade view and pass the data to it
        $pdf = Pdf::loadView('pdfFormate.form_9', compact('data'))->setPaper('a3', 'landscape');
        
        // Return the generated PDF to the browser
        return $pdf->stream('table.pdf'); // Use ->download('table.pdf') to force download
    }
}
