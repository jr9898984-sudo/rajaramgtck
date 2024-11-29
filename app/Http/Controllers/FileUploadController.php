<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Maatwebsite\Excel\Facades\Excel;

class FileUploadController extends Controller
{
    public function uploadFile(Request $request)
    {
        // Validate the uploaded file
        $request->validate([
            'file' => 'required|mimes:csv,xlsx,xls|max:2048',
        ]);

        // Store the file
        $file = $request->file('file');
        $fileName = $file->getClientOriginalName();
        $filePath = $file->storeAs('uploads', $fileName, 'public');

        // Get the full file path
        $fullPath = storage_path('app/public/uploads/' . $fileName);

        // Debugging: Check if the file exists
        if (!file_exists($fullPath)) {
            return back()->with('error', 'File not found.');
        }

        // Initialize an empty array to store the data
        $data = [];

        try {
            // Read the file and get the data as an array
            // Use the correct file path
            $data['excelList'] = Excel::toArray([], $fullPath);  // Corrected file path

            // Debug the data and ensure it's correct
        } catch (\Exception $e) {
            // Catch any exceptions and return the error message
            return back()->with('error', 'Error reading file: ' . $e->getMessage());
        }

        // Pass the data to the view
        $data['page'] = "file-display";
        return view('admin-main-view')->with($data);
    }

    public function showUploadForm()
    {
        // Pass the data to the view for the upload form
        $data['page'] = "file-display";
        return view('admin-main-view', compact('data'));      
    }
}
