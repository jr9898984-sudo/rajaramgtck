<?php

namespace App\Http\Controllers;

use App\Models\State;
use App\Models\City;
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

            // Initialize an empty array to store all data
            $allData = [];
            
            // Loop through each sheet in the Excel file
            foreach ($data['excelList'] as $sheetIndex) {
                // Iterate through each row in the sheet
                foreach ($sheetIndex as $main) {
                    // Initialize $i for each row to ensure it starts from 5
                    $i = 0; // Starting from index 5 (zero-based index)
                    
                    // Iterate through each cell in the row (main)
                    foreach ($main as $index => &$mainDate) {
                        // Check if the current index is one of the positions you're interested in (5th, 10th, 15th, etc.)
                        if ($index == $i) {
                            // Store the value at the 5th, 10th, 15th, etc. positions
                            $allData[] = $mainDate;

                          
                        }
                    }
                }
            }
            $states = State::all(['id', 'state_name'])->toArray();
            

            $excelData = array_filter($allData, function($value) {
                return $value !== "State"; // Remove the "State" header
            });
            $excelData = array_values($excelData); // Re-index the array after filtering
            
            // Optionally, output the complete data at the end
            dd($excelData);  // This will dump the modified data array




            // Optionally, output the complete data at the end
            

            // ['state_id' => $stateId, 'state_name' => $stateName] = $data[array_search("New Delhi", array_column($data, 'state_name'))];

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
