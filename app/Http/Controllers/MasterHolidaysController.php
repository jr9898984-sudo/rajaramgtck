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
use Illuminate\Support\Facades\Storage;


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
        // Fetch holiday data, joined with states
        $data['insertedData'] = HolidayModel::join('states', 'master_holidays.state_id', '=', 'states.id')
        ->select('master_holidays.*', 'states.state_name as state_name')
        ->where('master_holidays.is_active', 1)  // Only get active holidays
        ->orderBy('states.state_name', 'asc')  // First order by state_name
        ->orderBy('master_holidays.date', 'asc')  // Then order by date
        ->get();
    
    
        // Specify files for modal pop-ups
        $data['modelPopFiles'] = ['masterHoliday.master-holiday-UploadFile-pop-up', 'masterHoliday.master-holiday-AddNew-pop-up'];
    
        // Fetch state data
        $data['stateData'] = State::orderBy('state_name', 'asc')->get(['id', 'state_name']);
    
        // Add current date and time using Carbon
        $data['carbon'] = Carbon::now();  // Current date and time
    
        // Pass the data to the view
        $data['page'] = "masterHoliday.master-holiday";
        return view('admin-main-view')->with($data);
    }
    
    public function uploadFile(Request $request)
    {
        // Check if file is uploaded
        if (!$request->hasFile('file')) {
            return back()->with('error', 'No file selected.');
        }
    
        // Validate the uploaded file
        $request->validate([
            'file' => 'required|mimes:csv,xlsx,xls|max:2048',
        ]);
    
        $file = $request->file('file');
        $fileName = $file->getClientOriginalName();
        $extension = pathinfo($fileName, PATHINFO_EXTENSION);
    
        // Handle file storage
        $filePath = $file->storeAs('uploads', $fileName, 'public');  // Save the file to public storage
        $fullPath = storage_path('app/public/uploads/' . $fileName);  // Get the full path of the uploaded file
    
        // Check if file exists after upload
        if (!file_exists($fullPath)) {
            return back()->with('error', 'File not found.');
        }
    
        // Load Excel or CSV
        try {
            $data['excelList'] = Excel::toArray([], $fullPath);
        } catch (\Exception $e) {
            return back()->with('error', 'Error reading the file. Please check the file format.');
        }
    
        // Process Excel files (XLSX, XLS)
        if (in_array($extension, ["xlsx", "xls"])) {
            foreach ($data['excelList'][0] as $key => $row) {
                // Skip header row
                if ($key == 0) continue;
    
                // Convert Excel date to readable format
                $dateSerial = $row[2];  // Assuming the date is in the third column
                $formattedDate = Carbon::createFromFormat('Y-m-d', '1900-01-01')
                    ->addDays($dateSerial - 2)  // Adjust for Excel's leap year bug
                    ->format('d-m-Y');
    
                // Replace the date serial with formatted date
                $data['excelList'][0][$key][2] = $formattedDate;
            }
        }
    
        // Prepare the file path for the sample Excel file
        $sampleFilePath = 'uploads/Holidays.xlsx';
    
        // Check if sample file exists and process it
        if (Storage::disk('public')->exists($sampleFilePath)) {
            $sampleFilePath = Storage::disk('public')->path($sampleFilePath);
            $data['sampleexcelList'] = Excel::toArray([], $sampleFilePath);
    
            // Format dates in the sample Excel data
            foreach ($data['sampleexcelList'][0] as $key => $row) {
                if ($key == 0) continue; // Skip header row
                $dateSerial = $row[2];  // Assuming date is in the third column
                $formattedDate = Carbon::createFromFormat('Y-m-d', '1900-01-01')
                    ->addDays($dateSerial - 2)
                    ->format('d-m-Y');
                $data['sampleexcelList'][0][$key][2] = $formattedDate;
            }
        }
    
        // Compare headers between uploaded file and sample file
        $excelListHeaders = $data['excelList'][0][0] ?? null;
        $sampleExcelListHeaders = $data['sampleexcelList'][0][0] ?? null;
    
        if ($excelListHeaders && $sampleExcelListHeaders) {
            if ($excelListHeaders !== $sampleExcelListHeaders) {
                $errorMessage = 'Invalid header format. Please make sure the headers match.';
                return redirect()->back()->with('error', $errorMessage);
            }
        } else {
            return redirect()->back()->with('error', 'Missing headers in one or both sheets.');
        }
    
        // Initialize arrays to hold insert and error data
        $insert_arrays = [];
        $error_lists = [];
        $allData = $data['excelList'][0];  // Get the actual Excel data
    
        // Get all states for matching
        $states = State::all(['id', 'state_name'])->toArray();
    
        // Process each row in the data
                foreach ($allData as $holiday) {

                    if ($key == 0) {
                        continue;
                    }
                
                    // Find the state ID based on the state name
                    $stateId_index = array_search($holiday[0], array_column($states, 'state_name'));
            
                    if ($stateId_index >= 0) {
                        $checkdatetime = strtotime($holiday[2]);
                        
                        if ($checkdatetime) {
                            $insert_array = [
                                'state_id' => $states[$stateId_index]['id'],
                                'holiday_name' => $holiday[1], // Assuming column 1 is the holiday name
                                'date' => date('d-m-Y', strtotime($holiday[2])), // Assuming column 2 is the holiday date
                                'holiday_type' => $holiday[3], // Assuming column 4 is the holiday type
                            ];
            
                            array_push($insert_arrays, $insert_array);
                        } else {
                            $error_lists[] = $holiday;
                        }
                    }

                }
            
    
        // Insert valid data into the database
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
    

    
        // Return to the upload form or a success page
        return $this->showUploadForm();
    }



    public function deactivateHoliday($holiday_id)
    {
        try {
            // Find the holiday by its ID, or throw a ModelNotFoundException if not found
            $holiday = HolidayModel::findOrFail($holiday_id);
    
            // Check if the holiday is already inactive
            if ($holiday->is_active == 0) {
                return response()->json([
                    'success' => false,
                    'message' => 'The holiday is already inactive.'
                ], 400);
            }
    
            // Mark the holiday as inactive (set is_active to 0)
            $holiday->is_active = 0;
            $holiday->save();
    
            // Respond with a success message
            return response()->json([
                'success' => true,
                'message' => 'The holiday has been marked as inactive successfully.'
            ]);
    
        } catch (\Illuminate\Database\Eloquent\ModelNotFoundException $e) {
            // Handle the case where the holiday is not found
            return response()->json([
                'success' => false,
                'message' => 'Holiday not found.'
            ], 404);
        } catch (\Illuminate\Database\QueryException $e) {
            // Handle any database-related exceptions
            return response()->json([
                'success' => false,
                'message' => 'Database error: ' . $e->getMessage()
            ], 500);
        } catch (\Exception $e) {
            // Handle any other unexpected exceptions
            return response()->json([
                'success' => false,
                'message' => 'An unexpected error occurred: ' . $e->getMessage()
            ], 500);
        }
    }
    



    
    
}
