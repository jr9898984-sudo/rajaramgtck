<?php

namespace App\Http\Controllers;

use Carbon\Carbon;
use App\Models\State;
use App\Models\City;
use App\Models\HolidayModel;
use Illuminate\Http\Request;
use Maatwebsite\Excel\Facades\Excel;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\DB; // Add this import


class MasterHolidaysController extends Controller
{

    public function storeHolidays(Request $request)
    {
        // Validate the incoming data
        $validatedData = $request->validate([
            'state_id' => 'required|exists:states,id', // Ensure the state exists in the database
            'holiday_name' => 'required|string|max:255',
            'holiday_type' => 'required|string|max:50',
            'date' => 'required|date|', // Ensure date is unique per state
        ]);
        try {
            $holidayId = $request->holiday_id;
    
            if ($holidayId) {
                // Update an existing holiday record
                $holidayDetail = DB::table('master_holidays')->where('holiday_id', $holidayId)->first();
                if (!$holidayDetail) {
                    return redirect()->back()->with('error', 'Holiday not found.');
                }
    
                DB::table('master_holidays')
                    ->where('holiday_id', $holidayId)
                    ->update($validatedData);
                    return redirect()->back()->with('success', 'Holiday Updated saved successfully.');

            } else {
                // Insert a new holiday record
                DB::table('master_holidays')->insert([
                    'state_id' => $request->input('state_id'),
                    'holiday_name' => $request->input('holiday_name'),
                    'holiday_type' => $request->input('holiday_type'),
                    'date' => $request->input('date'),
                    'created_at' => now(),
                    'updated_at' => now(),
                ]);
                return redirect()->back()->with('success', 'Holiday information saved successfully.');

            }
    
        } catch (\Exception $e) {
            // Log error and return user-friendly message
            Log::error('Error saving holiday information: ' . $e->getMessage());
            return redirect()->back()->with('error', 'Failed to save holiday information: ' . $e->getMessage());
        }
    }
    

    public function showUploadForm()
    {
        $data['insertedData'] = HolidayModel::join('states', 'master_holidays.state_id', '=', 'states.id')
        ->select('master_holidays.*', 'states.state_name as state_name')
        ->orderBy('states.state_name', 'asc')  // First order by state_name
        ->orderBy('master_holidays.date', 'asc')  // Then order by date
        ->get();
    
   
        $data['modelPopFiles'] = ['masterHoliday.master-holiday-UploadFile-pop-up', 'masterHoliday.master-holiday-AddNew-pop-up'];
     
        $data['stateData'] = State::orderBy('state_name', 'asc')->get(['id', 'state_name']);

          // Pass the data to the view
          $data['page'] = "masterHoliday.master-holiday";
          return view('admin-main-view')->with($data);
    }

    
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

  
    
}
