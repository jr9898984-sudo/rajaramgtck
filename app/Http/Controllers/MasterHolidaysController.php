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
use App\Exports\MasterHolidaysSampleExcel;
use App\Models\ContentRegister;
use Illuminate\Support\Facades\Log;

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
    $request->validate([
        'file' => 'required|mimes:csv,xlsx,xls|max:2048',
    ]);

    // Check if the file is uploaded
    if (!$request->hasFile('file')) {
        return back()->with('error', 'No file selected.');
    }

    // Get the uploaded file and its details
    $file = $request->file('file');
    $fileName = $file->getClientOriginalName();
    $extension = $file->getClientOriginalExtension();

    // Store the uploaded file
    $filePath = $file->storeAs('uploads', $fileName, 'public');
    $fullPath = storage_path('app/public/uploads/' . $fileName);

    // Load the Excel file into an array
    $rows = Excel::toArray([], $file);
    $sheet = $rows[0] ?? []; // Assuming single sheet

    // Validate sheet content
    if (count($sheet) < 2) {
        return back()->with('error', 'The file must contain a header row and at least one data row.');
    }
    
    // Extract headers (First row)
    $headers = array_map('trim', $sheet[0]);     
        
     // Filter date and non-date columns
     $dateColumnsExcel = array_filter($headers, fn($header) => preg_match('/^\d{2}-\d{2}-\d{4}$/', $header));
     $nonDateColumnsExcel = array_diff($headers, $dateColumnsExcel);
     
     // Merge headers: non-date first, followed by date columns
     $totalHeaders = array_merge($nonDateColumnsExcel, $dateColumnsExcel);
    $contentRegisterValues = [];
        $contentRegister = ContentRegister::where('page_name', 'master-holidays')
            ->where('is_active', '1')
            ->first();
        
        if ($contentRegister) {
            // Convert model to array and store values
            foreach ($contentRegister->toArray() as $key => $value) {
                $contentRegisterValues[] = $value;
            }
        }
        
        $decodedContents = [];
        
        // Decode JSON content and store in the array
        foreach ($contentRegisterValues as $content) {
            $decodedContent = json_decode($content, true);
            $decodedContents[] = $decodedContent;
        }
        
        $decodedOneContents = [];
        
        // Process the third entry from decoded contents (assuming it's a multidimensional array)
        foreach ($decodedContents[2] as $contentOne) {
            $decodedOneContents[] = $contentOne;
        }
        
        $decodedContentsValues = [];
        $decodedHeaders = [];
        
        // Loop through the decoded content and extract headers and values
        foreach ($decodedOneContents as $index => $value) {
            if ($index === 0) {
                $decodedHeaders = array_keys($value); // Get the headers (keys)
            }
            $decodedContentsValues[] = $value; // Store the entire row of values
        }
        
        // Separate keys and values for better handling
        $separatedKeys = [];
        $separatedValues = [];
        
        foreach ($decodedContentsValues as $entry) {
            $separatedKeys[] = array_keys($entry);   // Get the keys (headers)
            $separatedValues[] = array_values($entry); // Get the values for that entry
        }
        
        // Ensure decoded headers are not empty
        if (empty($decodedHeaders)) {
            return back()->with('error', 'No headers found in the sample file.');
        }
        
        $mismatchedColumns = array_diff($nonDateColumnsExcel, $decodedHeaders);
        $mismatchedColumns = array_filter($mismatchedColumns, function($value) {
            return !empty($value);
        });

        if ($mismatchedColumns) {
            return back()->with('error', 'Invalid header format. Mismatched columns: ' . implode(',', $mismatchedColumns));
        }

   
    

    try {
        foreach (array_slice($sheet, 1) as $row) {
            $rowData = array_combine($headers, $row); // Combine headers with row data

            $holidayState = DB::table('states')
                ->where('state_name', $rowData['STATE'])
                ->value('id');

            
            if (!empty($rowData['DATE'])) {
                // Check if DATE is in DD-MM-YYYY format (e.g., 31-12-2024)
                if (preg_match('/^\d{2}-\d{2}-\d{4}$/', $rowData['DATE'])) {
                    $date = Carbon::createFromFormat('d-m-Y', $rowData['DATE'])->format('Y-m-d'); // Convert to YYYY-MM-DD
                } elseif (is_numeric($rowData['DATE'])) {
                    // Convert from Excel serial number
                    $timestamp = ($rowData['DATE'] - 25569) * 86400;
                    $date = Carbon::createFromTimestampUTC($timestamp)->format('Y-m-d'); // Ensure YYYY-MM-DD format
                }
            }

            // Prepare data for insertion or updating
            $master_holiday_details = [
                'state_id' => $holidayState,
                'holiday_name' => $rowData['HOLIDAY'],
                'date' => $date, // Date converted to Y-m-d format
                'holiday_type' => $rowData['TYPE'],
            ];
            // Check if record exists and update, otherwise insert
            $exists = DB::table('master_holidays')
                ->where('state_id', $holidayState)
                ->where('holiday_name', $rowData['HOLIDAY'])
                ->where('date', $date)
                ->exists();

            if ($exists) {
                // Update the existing record
                DB::table('master_holidays')
                    ->where('state_id', $holidayState)
                    ->where('holiday_name', $rowData['HOLIDAY'])
                    ->where('date', $date)
                    ->update($master_holiday_details);
            } else {
                // Insert the new record
                DB::table('master_holidays')->insert($master_holiday_details);
            }
        }

        // Redirect with success message
        return redirect()->back()->with('success', 'File uploaded and processed successfully.');

    } catch (\Exception $e) {
        Log::error('Error during processing: ' . $e->getMessage());
        return redirect()->back()->withErrors(['error' => 'An unexpected error occurred. Please try again later.']);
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
    
    public function downloadHolidayMaster()
    {
        return Excel::download(new MasterHolidaysSampleExcel, 'sample_holiday_master_format.xlsx');
    }



    
    
}
