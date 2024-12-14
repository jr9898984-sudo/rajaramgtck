<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class Format3Controller extends Controller
{
    //
    public function index()
    {
        // Retrieve all active cities with their associated states using a join
        $data['page'] = "PDFformat1.pdfform3";
      

      

        return view('admin-main-view')->with($data);
    }
}
