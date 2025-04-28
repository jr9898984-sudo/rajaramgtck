<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Calendar;
use Illuminate\Support\Facades\Storage;
use Carbon\Carbon;
use App\Models\ContentRegister;
use App\Models\State;
use App\Models\City;
use Maatwebsite\Excel\Facades\Excel;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\DB; // Add this import
use PhpOffice\PhpSpreadsheet\Shared\Date;
use App\Exports\CalendarsampleExport;
use Illuminate\Support\Facades\Log;


class CalendarController extends Controller
{
    protected $CompanyHierarchyController;
    protected $GeographicEntityController;

    // Single constructor that injects both controllers
    public function __construct(GeographicEntityController $GeographicEntityController, CompanyHierarchyController $CompanyHierarchyController)
    {
        // Initialize both controllers
        $this->GeographicEntityController = $GeographicEntityController;
        $this->CompanyHierarchyController = $CompanyHierarchyController;
    }
    public function index(Request $request)
    {
        // Fetch active calendar entries
        $calenderdata = Calendar::where('status', 1)->distinct()->get(['id', 'type_of_act', 'stateId', 'activity_type', 'period', 'due_date', 'type']);


        // Fetch unique state IDs
        $stateIds = $calenderdata->pluck('stateId')->unique()->filter(); // Remove null values
        $states = State::whereIn('id', $stateIds)->pluck('state_name', 'id');
    
        // Process data: Group by Activity Type and then State-wise count
        $data['calenderData'] = $calenderdata->groupBy('activity_type')->map(function ($items, $activityType) use ($states) {
            return $items->groupBy('stateId')->map(function ($stateItems, $stateId) use ($states, $activityType) {
                return [
                    'stateId' => $stateId,  // State ID (keep it intact)
                    'state_name' => $stateId == 0 ? 'All' : ($states[$stateId] ?? 'Unknown'), // Get name or fallback
                    'activity_type' => $activityType,
                    'count' => $stateItems->count(),
                ];
            })->values();
        })->flatten(1); // Convert nested collections to a flat list
     
        // Additional modal popup view files
        $data['modelPopFiles'] = [
            'Calender.calender_data_uploadFile_pop_up',
        ];
    
        // Fetch state-wise company hierarchy
        $data['StatesData'] = app(CompanyHierarchyController::class)->getStateWiseCompanyHierarchy();
        // Define page view
        $data['page'] = "Calender.calender_list";
    
        return view('admin-main-view')->with($data);
    }
    
     // Show the form to create a new child labour record
     public function create(Request $request)
     {
 
        $data['states'] = State::where('is_active', 1)->select('state_name', 'id')->get();

         $data['page'] = "Calender.calender_data_add";
         return view('admin-main-view')->with($data);
     }


public function storeOrUpdate(Request $request)
{
    // Get the calendar ID from the request
    $calendar_id = $request->calender_id;


    // Validation rules
    $validatedData = $request->validate([
        'name_of_act' => 'sometimes|string|max:255',
        'type_of_act' => 'sometimes|string|max:255',
        'description' => 'sometimes|string|max:255',
        'form_name_number' => 'sometimes|string|max:255',
        'stateId' => 'sometimes|integer',
        'activity_type' => 'sometimes|string|max:255',
        'frequency' => 'sometimes|string|max:255',
        'due_date' => 'sometimes|date',
        'applicability' => 'sometimes|string|max:255',
        'payment_mode' => 'sometimes|string|max:255',
        'type' => 'sometimes|string|max:255',
        'remarks' => 'nullable|string|max:255',
    ]);

    // Concatenate start and end periods only if they exist
    if ($request->has('start_period') && $request->has('end_period')) {
        $validatedData['period'] = "{$request->start_period} to {$request->end_period}";
    }

    // Ensure stateId is always treated as an integer
    if (isset($validatedData['stateId'])) {
        $validatedData['stateId'] = (int) $validatedData['stateId'];
    }

    if ($calendar_id) {
        $calendar = DB::table('calendar_data')->where('id', $calendar_id)->first();

        if ($calendar) {
            // Ensure only **non-null values** are updated
            $filteredData = array_filter($validatedData, function ($value) {
                return $value !== null && $value !== "";
            });

            DB::table('calendar_data')->where('id', $calendar_id)->update($filteredData);

            return redirect()->route('calendar.list')->with('success', 'Calendar data updated successfully.');
        } else {
            return redirect()->route('calendar.list')->with('error', 'Calendar record not found.');
        }
    } else {
        // Insert new record
        DB::table('calendar_data')->insert($validatedData);
        return redirect()->route('calendar.list')->with('success', 'Calendar data added successfully.');
    }
}

    
     public function uploadFile(Request $request)
     {
         $request->validate([
             'file' => 'required|mimes:csv,xlsx,xls|max:2048',
         ]);
     
         if (!$request->hasFile('file')) {
             return back()->with('error', 'No file selected.');
         }
     
         $file = $request->file('file');
         $fileName = $file->getClientOriginalName();
     
         // Store file
         $file->storeAs('uploads', $fileName, 'public');
     
         // Load Excel data
         $rows = Excel::toArray([], $file);
         $sheet = $rows[0] ?? []; // Get first sheet data
     
         if (empty($sheet) || empty($sheet[0])) {
             return back()->with('error', 'Uploaded file is empty or has invalid format.');
         }
     
     // Step 1: Extract and clean headers from the uploaded file
        $fileHeaders = array_values(array_filter(array_map('trim', $sheet[0]), fn($value) => !empty($value)));

        // Step 2: Retrieve expected headers from the database
        $contentRegister = ContentRegister::where('page_name', 'calender')
            ->where('is_active', '1')
            ->select('header_details')
            ->first();

        $expectedHeaders = $contentRegister ? json_decode($contentRegister->header_details, true) : [];

        $expectedKeys = array_keys($expectedHeaders);
        
        // Step 3: Identify any mismatched headers
        $mismatchedColumns = array_diff($fileHeaders, $expectedKeys);

        if (!empty($mismatchedColumns)) {
            return back()->with('error', 'Invalid header format. Mismatched columns: ' . implode(', ', $mismatchedColumns));
        }

        // Step 4: Map the data rows to the corresponding headers
        $filevalues = array_map(function ($row) use ($fileHeaders) {
            // Trim and filter out empty values
            $filteredRow = array_values(array_filter(array_map('trim', $row), fn($value) => $value !== ''));

            // Pad the row if it has fewer values than headers
            $paddedRow = array_pad($filteredRow, count($fileHeaders), null);

            // Combine headers with row values
            return array_combine($fileHeaders, $paddedRow);
        }, array_slice($sheet, 1));
        
         try {
             foreach ($filevalues as &$row) {
                 // Convert Excel date format to "YYYY-MM-DD"
                 foreach (['PERIOD', 'DUE_DATE'] as $dateField) {
                     if (isset($row[$dateField]) && is_numeric($row[$dateField])) {
                         $row[$dateField] = Date::excelToDateTimeObject($row[$dateField])->format('Y-m-d');
                     }
                 }
     
                 // Convert "All States" to 0, otherwise find state ID
                 $row['Stateid'] = strcasecmp($row['STATE'], 'All States') === 0 
                     ? 0 
                     : (DB::table('states')->whereRaw('LOWER(state_name) = ?', [strtolower($row['STATE'])])->value('id') ?? 0);
     
                 // Rename keys to match database column names
                 $row = [
                    'name_of_act' => isset($row['NAME_OF_ACT']) && trim($row['NAME_OF_ACT']) !== '' && trim($row['NAME_OF_ACT']) !== '-' ? trim($row['NAME_OF_ACT']) : null,
                    'type_of_act' => isset($row['TYPE_OF_ACT']) && trim($row['TYPE_OF_ACT']) !== '' && trim($row['TYPE_OF_ACT']) !== '-' ? trim($row['TYPE_OF_ACT']) : null,
                    'description' => isset($row['DESCRIPTION']) && trim($row['DESCRIPTION']) !== '' && trim($row['DESCRIPTION']) !== '-' ? trim($row['DESCRIPTION']) : null,
                    'form_name_number' => isset($row['FORM_NAME_OR_NUMBER']) && trim($row['FORM_NAME_OR_NUMBER']) !== '' && trim($row['FORM_NAME_OR_NUMBER']) !== '-' ? trim($row['FORM_NAME_OR_NUMBER']) : null,
                    'stateId' => isset($row['Stateid']) && trim($row['Stateid']) !== '' && trim($row['Stateid']) !== '-' ? trim($row['Stateid']) : null,
                    'activity_type' => isset($row['ACTIVITY_TYPE']) && trim($row['ACTIVITY_TYPE']) !== '' && trim($row['ACTIVITY_TYPE']) !== '-' ? trim($row['ACTIVITY_TYPE']) : null,
                    'frequency' => isset($row['FREQUENCY_OR_PERIODICITY']) && trim($row['FREQUENCY_OR_PERIODICITY']) !== '' && trim($row['FREQUENCY_OR_PERIODICITY']) !== '-' ? trim($row['FREQUENCY_OR_PERIODICITY']) : null,
                    'period' => isset($row['PERIOD']) && trim($row['PERIOD']) !== '' && trim($row['PERIOD']) !== '-' ? trim($row['PERIOD']) : null,
                    'due_date' => isset($row['DUE_DATE']) && trim($row['DUE_DATE']) !== '' && trim($row['DUE_DATE']) !== '-' ? trim($row['DUE_DATE']) : null,
                    'applicability' => isset($row['APPLICABILITY']) && trim($row['APPLICABILITY']) !== '' && trim($row['APPLICABILITY']) !== '-' ? trim($row['APPLICABILITY']) : null,
                    'payment_mode' => isset($row['DONE_THROUGH']) && trim($row['DONE_THROUGH']) !== '' && trim($row['DONE_THROUGH']) !== '-' ? trim($row['DONE_THROUGH']) : null,
                    'type' => isset($row['TYPE']) && trim($row['TYPE']) !== '' && trim($row['TYPE']) !== '-' ? trim($row['TYPE']) : null,
                    'remarks' => isset($row['REMARKS']) && trim($row['REMARKS']) !== '' && trim($row['REMARKS']) !== '-' ? trim($row['REMARKS']) : null,
                ];
                
             }
     
             // Debug final output
             Calendar::insert($filevalues);
     
             // Redirect with success message
             return redirect()->back()->with('success', 'File uploaded and processed successfully.');
         } catch (\Exception $e) {
             Log::error('Error during processing: ' . $e->getMessage());
             return redirect()->back()->withErrors(['error' => 'An unexpected error occurred. Please try again later.']);
         }
         return redirect()->back()->withErrors(['error' => 'An unexpected error occurred. Please try again later.']);

     }
     public function getCalenderData(Request $request)
     {
         $request->validate([
             'stateId' => 'required|integer',
             'activityType' => 'required|string'
         ]);
     
         // Fetch calendar data based on filters
         $calendarData = Calendar::where('activity_type', $request->activityType)
             ->where('stateId', $request->stateId)
             ->where('status', 1)
             ->get();
     
         // Extract unique state IDs
         $stateIds = $calendarData->pluck('stateId')->unique()->filter(); // Removes duplicates & nulls
     
         // Fetch corresponding state names
         $states = State::whereIn('id', $stateIds)->pluck('state_name', 'id');
     
     
         if ($states->isEmpty()) {
             $stateName = 'All';
         } else {
             $stateName = $states[$request->stateId] ?? 'Unknown';
         }

         $states = State::where('is_active', 1)->select('state_name', 'id')->get();
 
     
         // Prepare data for the view
         $data = [
             'states'       =>    $states,
             'calendarData' => $calendarData,
             'state_name'   => $stateName,
             'stateId'      => $request->stateId,
             'page'         => "Calender.calender_data_view_all_pop_up"
         ];
     
         return view('admin-main-view')->with($data);
     }
     
     
     public function delete($id)
     {
         try {
             $calendar = Calendar::findOrFail($id);
             $calendar->status = 0; // Set as inactive instead of deleting
             $calendar->save();
     
             return response()->json(['success' => true, 'message' => 'Calendar entry deactivated successfully.']);
         } catch (\Exception $e) {
             \Log::error("Error deactivating calendar entry: " . $e->getMessage());
             return response()->json(['success' => false, 'message' => 'Error deactivating calendar entry.'], 500);
         }
     }
     
     


     public function downloadSampleCalender()
     {
         return Excel::download(new CalendarsampleExport, 'sample_calendar.xlsx');
     }
     


  
}
