<?php

namespace App\Http\Controllers;

use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;

class Format2Controller extends Controller
{
    //
    public function index()
    {
        // Retrieve all active cities with their associated states using a join
        $data['page'] = "PDFformat1.pdfform2";
      

      

        return view('admin-main-view')->with($data);
    }
    public function generateTablePdf()
    {
        // Sample data to populate the table
        $data['page'] = "PDFformat1.pdfform2";
        
        // Load the Blade view and pass the data to it
        $pdf = Pdf::loadView('PDFformat1.pdfform2', compact('data'))->setPaper('a2', 'landscape');
        return $pdf->stream('table2.pdf');
        
        // Return the generated PDF to the browser
        return $pdf->stream('table2.pdf'); // Use ->download('table.pdf') to force download
    }
}
