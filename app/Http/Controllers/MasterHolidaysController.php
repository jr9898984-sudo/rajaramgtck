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
        // Fetch all holidays
            $holidays = HolidayModel::leftJoin('states', function ($join) {
                $join->on('master_holidays.state_id', '=', 'states.id');
            })
            ->select(
                'master_holidays.holiday_type', 
                'states.state_name', 
                'master_holidays.state_id'
            )
            ->where('master_holidays.is_active', 1)
            ->get();
        
        // Separate National Holidays
        $nationalCount = $holidays->where('holiday_type', 'National')->count();
        
        // Filter out National holidays to prevent state-wise duplication
        $filteredHolidays = $holidays->reject(fn($holiday) => $holiday->holiday_type === 'National');
        
        // Group only Regional & Optional holidays by holiday type & state
        $data['insertedData'] = $filteredHolidays->groupBy(['holiday_type', 'state_id']) // Grouping by state_id
            ->map(function ($stateGroup) {
                return $stateGroup->map(fn($items) => [
                    'count' => count($items), 
                    'state_name' => $items->first()->state_name, // Fetch state_name
                    'state_id' => $items->first()->state_id, // Fetch state_id
                ]);
            });
        
        // Add National Holidays separately (single entry)
        if ($nationalCount > 0) {
            $data['insertedData']['National'] = [
                'All' => [
                    'count' => $nationalCount,
                    'state_name' => 'All', // Since National is not state-wise
                    'state_id' => null // No specific state_id for National holidays
                ]
            ];
        }
        
        // Specify files for modal pop-ups
        $data['modelPopFiles'] = [
            'masterHoliday.master-holiday-UploadFile-pop-up',
            'masterHoliday.master-holiday-AddNew-pop-up',
                'masterHoliday.master-holiday-typecountstatewise-pop-up'
        ];
    
        // Fetch state data
        $data['stateData'] = State::orderBy('state_name', 'asc')->get(['id', 'state_name']);
    
        // Add current date and time using Carbon
        $data['carbon'] = Carbon::now();
    
        // Specify the view page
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
                $rowData = array_combine($headers, $row);
                $holidayType = strtolower(trim($rowData['TYPE']));
        
                $holidayState = strcasecmp($holidayType, 'national') === 0   ? 0 : (DB::table('states')->whereRaw('LOWER(state_name) = ?', [strtolower($rowData['STATE'])])->value('id') ?? 0);
                
                $holidayState = (int) $holidayState;
        
                if (!empty($rowData['DATE'])) {
                    if (preg_match('/^\d{2}-\d{2}-\d{4}$/', $rowData['DATE'])) {
                        $date = Carbon::createFromFormat('d-m-Y', $rowData['DATE'])->format('Y-m-d');
                    } elseif (is_numeric($rowData['DATE'])) {
                        $timestamp = ($rowData['DATE'] - 25569) * 86400;
                        $date = Carbon::createFromTimestampUTC($timestamp)->format('Y-m-d');
                    } else {
                        $date = null; 
                    }
                } else {
                    $date = null; 
                }
        
                $master_holiday_details = [
                    'state_id'      => $holidayState,  
                    'holiday_name'  => trim($rowData['HOLIDAY']),
                    'date'          => $date,
                    'holiday_type'  => ucfirst($holidayType),
                    'is_active'     => 1,
                    'created_at'    => now(),
                    'updated_at'    => now(),
                ];
        
        
                // Check if record exists
                $exists = DB::table('master_holidays')
                    ->when(strcasecmp($holidayType, 'National') === 0, 
                        fn($q) => $q->whereRaw('LOWER(holiday_name) = ?', [strtolower($rowData['HOLIDAY'])]), 
                        fn($q) => $q->where('holiday_name', $rowData['HOLIDAY'])->where('state_id', $holidayState)
                    )
                    ->where('date', $date)
                    ->exists();
        

                if ($exists) {

                    DB::table('master_holidays')
                        ->where('holiday_name', $rowData['HOLIDAY'])
                        ->where('date', $date)
                        ->when(strcasecmp($holidayType, 'National') !== 0, fn($q) => $q->where('state_id', $holidayState))
                        ->update($master_holiday_details);
                } else {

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

   
    public function getHolidayDetails($state_id, $holiday_type)
    {
        $holidays = HolidayModel::leftJoin('states', 'master_holidays.state_id', '=', 'states.id')
            ->select(
                'master_holidays.holiday_type', 
                'master_holidays.holiday_name', 
                'states.state_name', 
                'master_holidays.state_id',
                'master_holidays.holiday_id',
                'master_holidays.date'
            )
            ->where('master_holidays.is_active', 1)
            ->where('master_holidays.state_id', $state_id)
            ->whereRaw('LOWER(master_holidays.holiday_type) = LOWER(?)', [$holiday_type])
            ->get()
            ->map(function ($holiday) {
                return [
                    'holiday_id' => $holiday->holiday_id,
                    'holiday_type' => $holiday->holiday_type,
                    'holiday_name' => $holiday->holiday_name,
                    'state_name' => $holiday->state_name ?? 'All',
                    'holiday_date' => Carbon::parse($holiday->date)->format('d M Y'), // Format Date
                ];
            });
    
        if ($holidays->isEmpty()) {
            return response()->json([
                'message' => 'No holidays found',
                'directors' => []
            ]);
        }
    
        return response()->json([
            'message' => 'Success',
            'directors' => $holidays
        ]);
    }
    
    public function updateHoliday(Request $request, $holiday_id)
    {
        // Find holiday record
        $holiday = HolidayModel::find($holiday_id);
    
        if (!$holiday) {
            return response()->json([
                'success' => false,
                'message' => 'Holiday not found!'
            ], 404);
        }
    
        // Get holiday type
        $holidayType = strtolower(trim($request->input('holiday_type')));
    
        // If National, set state_id to 0
        if (strcasecmp($holidayType, 'national') === 0) {
            $stateId = 0;
        } else {
            $stateName = $request->input('state_name');
    
            // Get state_id from the database
            $stateId = State::where('state_name', $stateName)->value('id');
    
            if (!$stateId) {
                return response()->json([
                    'success' => false,
                    'message' => 'State not found!'
                ], 404);
            }
        }
    
        // Update the holiday
        $holiday->holiday_type = ucfirst($holidayType);
        $holiday->date = $request->input('holiday_date');
        $holiday->state_id = $stateId;
        $holiday->save();
    
        return response()->json([
            'success' => true,
            'message' => 'Holiday updated successfully!',
            'holiday' => $holiday
        ]);
    }
    
    
}
