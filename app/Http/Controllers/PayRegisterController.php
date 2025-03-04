<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Carbon\Carbon;
use App\Models\ContentRegister;
use App\Models\State;
use App\Models\AttendanceRegister;
use App\Models\PayRegister;
use App\Models\City;
use Maatwebsite\Excel\Facades\Excel;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\DB; // Add this import
use Illuminate\Support\Facades\Storage;
use App\Exports\MismatchedEmployeeExport;
use PhpOffice\PhpSpreadsheet\Shared\Date;
use App\Exports\SamplePayRegEmployeeExport;

class PayRegisterController extends Controller
{
    //

    protected $CompanyHierarchyController;
    protected $GeographicEntityController;

    // Single constructor that injects both controllers
    public function __construct(GeographicEntityController $GeographicEntityController, CompanyHierarchyController $CompanyHierarchyController)
    {
        // Initialize both controllers
        $this->GeographicEntityController = $GeographicEntityController;
        $this->CompanyHierarchyController = $CompanyHierarchyController;
    }


    public function showPayRegForm(Request $request)
    {
        // Specify files for modal pop-ups 
        $data['modelPopFiles'] = [
            'PayRegister.pay_register_UploadFile_pop_up',
            'PayRegister.pay_register_View_All_pop_up',

        ];
    
        $data['StatesData'] = $this->CompanyHierarchyController->getStateWiseCompanyHierarchy();

        // Fetch employee details related to the pay register
        $query = DB::table('pay_register as pg')
        ->join('emp_company_table as ec', 'pg.employee_id', '=', 'ec.emp_comapny_job_id')
        ->join('company_branch as eb', 'ec.company_branch_id', '=', 'eb.branch_entity_id')
        ->join('states', 'eb.branch_state_id', '=', 'states.id') // Adjust according to actual column names
        ->where('pg.is_active', 1)
        ->select(
            'pg.pay_reg_id',
            'pg.emp_details',
            'pg.monthly_start_date',
            'pg.monthly_end_date',
            'ec.employee_id',
            'eb.branch_name',
            'eb.branch_prefix',
            'states.state_name' // Include state name
        );
      
    
    
        if ($request->filled('state')) {
            $query->where('eb.branch_state_id', $request->get('state'));
        }

        if ($request->filled('branch')) {
            $query->where('eb.branch_entity_id', $request->get('branch'));
        }

        // Get the filtered records
        $data['employees']  = $query->get();

          // $data['companies'] = CompanyModel::where('is_active', 1)->orderBy('company_name', 'asc')->get();
          $data['companies'] = $this->CompanyHierarchyController->getCompanyHierarchy();

          $data['statesandcitiesandzones'] = $this->GeographicEntityController->geographicEntities();
  


          $data['page'] = "PayRegister.pay_register_list";
        return view('admin-main-view')->with($data);
    }


    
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

 



    public function uploadFile(Request $request)
{
    // Validate if the file is uploaded
    $request->validate([
        'file' => 'required|mimes:csv,xlsx,xls|max:2048',
        'companySelect' => 'required',
        'entitySelect' => 'required',
        'branchSelect' => 'required',
        'date_range' => 'required'
    ]);

    // Extract company, entity, and branch from the form
    $companyId = $request->input('companySelect');
    $entityId = $request->input('entitySelect');
    $branchId = $request->input('branchSelect');

    

    // Extract the date range input
    $dateRange = $request->input('date_range');
    if (!$dateRange) {
        return back()->with('error', 'Date range is required.');
    }

// Replace 'to' with ' - ' if 'to' is used as the separator
$dateRange = str_replace(' to ', ' - ', $dateRange);

// Split the date range into start and end dates
$dateParts = explode(' - ', $dateRange);

// Check if we have both start and end date
if (count($dateParts) !== 2) {
    return back()->with('error', 'Invalid date range format. Please use the format "dd-mm-yyyy - dd-mm-yyyy".');
}

// Assign start and end dates
[$starting_date, $ending_date] = $dateParts;

// Clean the dates (remove extra spaces)
$starting_date = trim($starting_date);
$ending_date = trim($ending_date);

try {
    $startDateCycle = Carbon::createFromFormat('Y-m-d', $starting_date)->format('Y-m-d');
    $endDateCycle = Carbon::createFromFormat('Y-m-d', $ending_date)->format('Y-m-d');
} catch (\Exception $e) {
    return back()->with('error', 'Invalid date format. Please ensure the dates are in "dd-mm-yyyy" format.');
}

if ($startDateCycle && $endDateCycle) {
    $existingData = AttendanceRegister::where('monthly_start_date', $startDateCycle)
        ->where('monthly_end_date', $endDateCycle)
        ->where('branch_entity_id', $branchId)
        ->where('is_active', 1)
        ->exists();

    if (!$existingData) {
        return back()->with('error', "Pay Register could not be uploaded for this {$startDateCycle} to {$endDateCycle} date as Attendance Register not available.");
    }
}


        // Check if file is uploaded
        if (!$request->hasFile('file')) {
            return back()->with('error', 'No file selected.');
        }

  
        $file = $request->file('file');
        $fileName = $file->getClientOriginalName();
        $filePath = $file->storeAs('uploads/PayRegister/', $fileName, 'public');
        $fullPath = storage_path('app/public/uploads/PayRegister/' . $fileName);

        // Load Excel data
        $rows = Excel::toArray([], $fullPath);
        $sheet = $rows[0] ?? []; // Assuming single sheet
   
        // Validate sheet content
        if (count($sheet) < 2) {
            return back()->with('error', 'The file must contain a header row and at least one data row.');
        }

        // Extract headers
        $headers = array_map('trim', $sheet[0]);


        // Function to convert and categorize headers
        $convertAndCategorizeHeaders = function ($headers) {
            $dateColumns = [];
            $nonDateColumns = [];
        
            // Process each header
            return array_map(function ($header) use (&$dateColumns, &$nonDateColumns) {
                // If the header is numeric, it may represent an Excel date
                if (is_numeric($header)) {
                    $header = Carbon::createFromFormat('Y-m-d', '1900-01-01')
                        ->addDays($header - 2) // Adjusting Excel's 1900 date offset
                        ->format('d-m-Y');
                }
        
                // Categorize as date or non-date column
                if (preg_match('/^\d{2}-\d{2}-\d{4}$/', $header)) {
                    $dateColumns[] = $header;
                } else {
                    $nonDateColumns[] = $header;
                }
        
                return $header;
            }, $headers);
        };
        
        // Convert and categorize the uploaded file headers
        $convertedHeaders = $convertAndCategorizeHeaders($headers);
        
        // Filter date and non-date columns
        $dateColumnsExcel = array_filter($convertedHeaders, fn($header) => preg_match('/^\d{2}-\d{2}-\d{4}$/', $header));
        $nonDateColumnsExcel = array_diff($convertedHeaders, $dateColumnsExcel);
        
        // Merge headers: non-date first, followed by date columns
        $totalHeaders = array_merge($nonDateColumnsExcel, $dateColumnsExcel);
        
        // Fetch the ContentRegister model for 'pay-register'
        $contentRegisterValues = [];
        $contentRegister = ContentRegister::where('page_name', 'pay-register')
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
        
        // Check for mismatched columns between the Excel data and the decoded content
        $mismatchedColumns = array_diff($nonDateColumnsExcel, $decodedHeaders);
        if ($mismatchedColumns) {
            return back()->with('error', 'Invalid header format. Mismatched columns: ' . implode(', ', $mismatchedColumns));
        }
        $branchPrefixColumnIndex = array_search('BRANCH_CODE', $headers);

    if ($branchPrefixColumnIndex === false) {
        return back()->with('error', 'Branch Prefix column not found in Excel file.');
    }

    // Extract the branch prefix value from the first row of data
    $branchPrefixExcel = trim($sheet[1][$branchPrefixColumnIndex]);

    if (empty($branchPrefixExcel)) {
        return back()->with('error', 'Branch Prefix value is missing in Excel file.');
    }
    $validBranchPrefixes = DB::table('company_branch')
    ->where([
        ['branch_entity_id', $request->branchSelect]
    ])
    ->pluck('branch_prefix') // Get an array of branch prefixes
    ->toArray();
    // Check if the extracted prefix exists in the database
    if (!in_array($branchPrefixExcel, $validBranchPrefixes)) {
        return back()->with('error', 'Branch Code in Excel (' . $branchPrefixExcel . ') does not match for Selected Branch.');
    }
        

        // Fetch employee details from the database
        $employees = DB::table('emp_company_table as ec')
        ->join('employee_personal_details as ep', 'ec.employee_personal_id', '=', 'ep.emp_per_id')
        ->join('company_branch as cb', 'ec.company_branch_id', '=', 'cb.branch_entity_id')
        ->join('emp_jobs_dept_detail as ej', 'ec.employee_personal_id', '=', 'ej.employee_personal_id')
        ->join('emp_work_location as ewk', 'ec.employee_personal_id', '=', 'ewk.employee_personal_id')
        ->join('states as sta', 'ewk.working_state', '=', 'sta.id')
        ->join('cityes as city', 'ewk.working_city', '=', 'city.id')
        ->leftJoin('department as ed', 'ed.department_id', '=', 'ej.department')
        ->leftJoin('designation as des', 'des.designation_id', '=', 'ej.designation')
        ->where([
            ['ec.company_id', $request->companySelect],
            ['ec.company_entity_id', $request->entitySelect],
            ['ec.company_branch_id', $request->branchSelect],
            ['cb.branch_prefix', $branchPrefixExcel],
        ])
        ->select(
            'ec.emp_comapny_job_id',
            'ec.employee_id',
            'ec.company_branch_id',
            'cb.branch_name',
            'ed.department_name',
            'sta.state_name',
            'city.city_name'
        )
        ->get()
        ->keyBy('employee_id');

        $comparisonResults = [];
        $notFoundEmployees = [];
        $duplicateEmployeeIds = [];
        $processedEmployeeIds = [];


        // Format data rows
        $formattedData = [];
        foreach (array_slice($sheet, 1) as $row) {
            $formattedData[] = array_combine($headers, $row);
        }
        
        
        foreach ($formattedData as $row) {
            $employeeId = $row['E_CODE'] ?? null;
            $status = 'EmployeeNotFound';
        
            // Handle duplicates
            if ($employeeId) {
                if (in_array($employeeId, $processedEmployeeIds)) {
                    $duplicateEmployeeIds[] = $employeeId;  // Track duplicate IDs
                    continue;  // Skip further processing for this row
                }
                $processedEmployeeIds[] = $employeeId;
            }
        
            // Check if employee exists
            if ($employeeId && isset($employees[$employeeId])) {
                $employee = $employees[$employeeId];
                $status = 'EmployeeFound';
                $comparisonResults[] = array_merge($row, ['emp_company_job_id' => $employee->emp_comapny_job_id, 'status' => $status]);
            } else {
                $comparisonResults[] = array_merge($row, ['status' => $status]);
                $notFoundEmployees[] = $employeeId;
            }
        }
        


        if (!empty($duplicateEmployeeIds) || !empty($notFoundEmployees)) {
            // Prepare the combined result for export (duplicates + mismatched)
            $combinedResults = array_merge(
                array_map(fn($employeeId) => ['EMPLOYEE_ID' => $employeeId, 'status' => 'Duplicate'], $duplicateEmployeeIds),
                array_map(fn($employeeId) => ['EMPLOYEE_ID' => $employeeId, 'status' => 'EmployeeNotFound'], $notFoundEmployees)
            );
        
            // Filter out entries with 'EMPLOYEE_ID' as 'Unknown' or null
            $filteredResults = array_filter($combinedResults, fn($result) => $result['EMPLOYEE_ID'] !== 'Unknown' && $result['EMPLOYEE_ID'] !== null);
        
            // Flash error message if duplicates or unknowns exist
            if (!empty($duplicateEmployeeIds)) {
                session()->flash('error', 'Duplicate employee IDs found.');
            }
        
            // Generate Excel file and download if filteredResults is not empty
            if (!empty($filteredResults)) {
                $export = new MismatchedEmployeeExport($filteredResults);
                return Excel::download($export, 'mismatched_and_duplicates_employees.xlsx');
            }
        
            // Flash message if nothing is exported
            session()->flash('info', 'No valid mismatches or duplicates to export.');
            return back();
        }
        
        $matchedResults = array_filter($comparisonResults, fn($result) => $result['status'] === 'EmployeeFound');

        if (count($matchedResults) != $employees->count()) {
            return back()->with(
                'error',
                'Employee(s) count mismatch. Found ' . $employees->count() .
                ' employees for the Branch, but matched ' . count($matchedResults) . '.'
            );
        }





        $branchEntityId = $employees->first()->company_branch_id ?? null;  // Assuming all employees in the branch have the same branch_entity_id

        $branch_name_value = $employees->first()->branch_name ?? null;  // Assuming all employees in the branch have the same branch_entity_id


        if ($starting_date && $ending_date && $branchEntityId) {
    // Step 1: Check for overlapping date ranges

            $checkingOnOneTimeUpload = PayRegister::where('branch_entity_id', $branchEntityId)
            ->where('is_active', '1')
            ->select('monthly_start_date', 'monthly_end_date')
            ->first();
        
                if($checkingOnOneTimeUpload ){
                  $monthly_start_date =  $checkingOnOneTimeUpload->monthly_start_date;
                  $monthly_end_date =  $checkingOnOneTimeUpload->monthly_end_date;
                  if (
                    ($starting_date >= $monthly_start_date && $starting_date <= $monthly_end_date) || 
                    ($ending_date >= $monthly_start_date && $ending_date <= $monthly_end_date)
                ) {
                    // Redirect back with an error message
                    return back()->with('error', "The Pay Register dates fall within {$starting_date} to {$ending_date}, which is an already uploaded month. You cannot proceed for this month for the Branch: {$branch_name_value}.");
                }


                }

           
                


            $existingData = PayRegister::where('monthly_start_date', $starting_date)
                ->where('monthly_end_date', $ending_date)
                ->where('branch_entity_id', $branchEntityId)  
                ->where('is_active', '1')
                ->exists();
        
            if ($existingData) {
                return back()->with('error', "Pay Register {$starting_date} TO {$ending_date} for these dates has already been uploaded.");
            }  else {
               
                $mergedresult = array_map(function ($matchedResults) {
                    unset($matchedResults['status']);
                    unset($matchedResults['E_CODE']);
                    unset($matchedResults['NAME_OF_THE_EMPLOYEE']);
                    unset($matchedResults['emp_company_job_id']);
                    return $matchedResults; // Return the modified array
                }, $matchedResults);

    

                    foreach ($mergedresult as $key => $result) {
                        PayRegister::create([
                            'employee_id' => $comparisonResults[$key]['emp_company_job_id'] ?? null,
                            'emp_details' => json_encode($result),
                            'monthly_start_date' => $starting_date ?? null,
                            'monthly_end_date' => $ending_date ?? null,
                            'branch_entity_id' => $branchEntityId ?? null,
                        ]);
                    }

                return back()->with('success', 'Data successfully uploaded.');
            }
        }else{
            return back()->with('error', 'Data Not uploaded.');

        }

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
    
    public function getEmployeeDetails($payRegId)
    {
        // Fetch the pay register details
        $payRegister = DB::table('pay_register as pg')
            ->join('emp_company_table as ec', 'pg.employee_id', '=', 'ec.emp_comapny_job_id')
            ->join('company_branch as eb', 'ec.company_branch_id', '=', 'eb.branch_entity_id')
            ->where('pg.pay_reg_id', $payRegId)
            ->where('pg.is_active', 1)
            ->select(
                'pg.pay_reg_id',
                'pg.emp_details',
                'ec.employee_id',
                'eb.branch_name'
            )
            ->first();
    
        // Check if data was found and return the result
        if ($payRegister) {
            return response()->json($payRegister); // Return the full result
        } else {
            return response()->json(['error' => 'Employee details not found.'], 404);
        }
    }
    

    
    public function downloadSamplePayreg()
    {
        return Excel::download(new SamplePayRegEmployeeExport, 'sample_payReg_format.xlsx');
    }
    

}
