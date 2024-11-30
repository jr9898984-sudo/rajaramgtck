<?php

namespace App\Http\Controllers;

use Carbon\Carbon;
use App\Models\State;
use App\Models\City;
use App\Models\HolidayModel;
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
                    $allData[]=$main;
                    // Iterate through each cell in the row (main)

                }
            }
            $states = State::all(['id', 'state_name'])->toArray();
            $insert_arrays=array();
            $error_lists=array(); 
            $array_retreving = array();
           // dd($allData);
            foreach($allData as $holiday){
               // echo $holiday[0];
                    if($holiday[0] == "State"){
                        continue; // Skip the first row
                    }

               

             
                $stateId_index=array_search( $holiday[0], array_column($states, 'state_name'));
                if($stateId_index>=0)
                {
                

                    $insert_array = [
                        'state_id' => $states[$stateId_index]['id'],
                        'holiday_name' => $holiday[1], // Assuming column 1 is the holiday name
                        'date' => $holiday[2], // Assuming column 2 is the holiday date
                        'holiday_type' => $holiday[4], // Assuming column 4 is the holiday type
                    ];

                    array_push($insert_arrays, $insert_array);
                     


                }else{
                    $error_lists[]=$holiday;
                }
            }
         
            if (!empty($insert_arrays)) {
                foreach ($insert_arrays as $data) {
                    // Check if the record already exists
                    $exists = HolidayModel::where('state_id', $data['state_id'])
                        ->where('holiday_name', $data['holiday_name'])
                        ->where('date', $data['date'])
                        ->exists();
            
                    // Insert only if the record doesn't exist
                    if (!$exists) {
                        HolidayModel::insert($data);
                    }
                }
            }
            
     
     
            // ['state_id' => $stateId, 'state_name' => $stateName] = $data[array_search("New Delhi", array_column($data, 'state_name'))];

            // Debug the data and ensure it's correct
        } catch (\Exception $e) {
            // Catch any exceptions and return the error message
            return back()->with('error', 'Error reading file: ' . $e->getMessage());
        }


        // Pass the data to the view
        return $this->showUploadForm();
    }

    public function showUploadForm()
    {
        $data['insertedData'] = HolidayModel::join('states', 'master_holidays.state_id', '=', 'states.id')
        ->select('master_holidays.*', 'states.state_name as state_name')
        ->get();

        
          // Pass the data to the view
          $data['page'] = "file-display";
          return view('admin-main-view')->with($data);
    }
}
