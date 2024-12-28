<?php
namespace App\Http\Controllers;

use Barryvdh\DomPDF\Facade\Pdf; // Ensure DomPDF is imported
use Illuminate\Http\Request;

class Format1Controller extends Controller
{
    public function index()
    {
        // Data to pass to the view (if any)
        $data['page'] = "PDFformat1.pdfform1";

        return view('admin-main-view')->with($data);
    }

    public function generateTablePdf()
    {
        // Sample data to populate the table
        $data['page'] = "PDFformat1.pdfform1";
        
        // Load the Blade view and pass the data to it
        $pdf = Pdf::loadView('PDFformat1.pdfform1', compact('data'))->setPaper('a2', 'landscape');
        return $pdf->stream('table1.pdf');
        
        // Return the generated PDF to the browser
        return $pdf->stream('table1.pdf'); // Use ->download('table.pdf') to force download
    }
}
