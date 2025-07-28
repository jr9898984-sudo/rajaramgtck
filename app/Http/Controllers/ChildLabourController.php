<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\ChildLabour; 
use Maatwebsite\Excel\Facades\Excel;
use App\Exports\SampleDataExport;
use Carbon\Carbon;
use App\Models\ContentRegister;
use PhpOffice\PhpSpreadsheet\Shared\Date as ExcelDate;
use App\Models\User;


use Illuminate\Support\Facades\Mail;
use ZipArchive;
use App\Exports\UnmatchedEmployeesExport;



use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;



class ChildLabourController extends Controller
{
    protected $CompanyHierarchyController;

    public function __construct(CompanyHierarchyController $CompanyHierarchyController)
    {
        $this->CompanyHierarchyController = $CompanyHierarchyController;
    }
   

    public function index(Request $request)
{
    // Get company hierarchy
    $data['companies'] = $this->CompanyHierarchyController->getCompanyHierarchy();
    $data['StatesData'] = $this->CompanyHierarchyController->getStateWiseCompanyHierarchy();
    $state = $request->input('state');
    $branchSelect = $request->input('branch');


    // Start building the query for ChildLabour with the required joins
    $query = ChildLabour::with(['company', 'branchEntity'])
        ->join('company_branch', 'company_branch.branch_entity_id', '=', 'child_labour.branch_entity_id') // Correct join with company_branch
        ->join('states', 'company_branch.branch_state_id', '=', 'states.id') // Correct join with company_branch
        ->join('company', 'company.company_id', '=', 'company_branch.company_id') // Correct join with company
        ->where('child_labour.is_active', 1)
        ->select('states.state_name','company_branch.branch_prefix','company_branch.branch_name','child_labour.*'); 

   
    if (!empty($branchSelect)) {
        $query->where('child_labour.branch_entity_id', $branchSelect);
    }

    if (!empty($state)) {
        $query->where('company_branch.branch_state_id', $state);
    }
    // Get the filtered records
    $data['ChildLabour'] = $query->get();
   

    // Set page title or any other data if needed
    $data['page'] = "ChildLabourFormA.child_labour_form_a_list";

    // Return the view with the data
    return view('admin-main-view')->with($data);
}


    // Show the form to create a new child labour record
    public function create(Request $request)
    {
        $data['companies'] = $this->CompanyHierarchyController->getCompanyHierarchy();
    
        $child_labour_id = $request->query('child_labour_id');
        if ($child_labour_id) {
            $query = ChildLabour::with(['company', 'branchEntity'])
                ->join('company_branch', 'company_branch.branch_entity_id', '=', 'child_labour.branch_entity_id') // Correct join with company_branch
                ->join('company', 'company.company_id', '=', 'company_branch.company_id') // Correct join with company
                ->where('child_labour.id', $child_labour_id)
                ->where('child_labour.is_active', 1);  // Added semicolon here
    
            $data['childLabour'] = $query->first();
            $data['edit'] = true; 
        } else {
            $data['edit'] = false; 
        }


        $data['page'] = "ChildLabourFormA.add_child_labour_form_a";
        return view('admin-main-view')->with($data);
    }

    
    public function getBranchCodesByBranch(Request $request)
{
    $branchId = $request->input('branch_entity_id');

    // Ensure the branchId is provided
    if (!$branchId) {
        return response()->json(['error' => 'Branch ID is required'], 400);
    }

    // Fetch branch codes based on company branch ID
    $branchCodes = DB::table('company_branch')
        ->where('branch_entity_id', $branchId)
        ->get(['branch_prefix']);

    if ($branchCodes->isEmpty()) {
        return response()->json(['error' => 'No branch codes found for the given branch'], 404);
    }

    return response()->json($branchCodes);
}



    
    public function storeOrUpdate(Request $request, $child_labour_id = null)
    {
        // Merge the branch_entity_id with the request
        $request->merge([
            'branch_entity_id' => $request->input('branch'),
        ]);
    
        // Validation rules
        $validatedData = $request->validate([
            'child_name' => 'required|string|max:255',
            'father_name' => 'required|string|max:255',
            'month_year' => 'required',
            'branch_code' => 'required|string',
            'date_of_birth' => 'required|date',
            'date_of_joining' => 'nullable|date',
            'daily_hours_of_work' => 'nullable|string|max:50',
            'nature_of_work' => 'nullable|string|max:255',
            'intervals_of_rest' => 'nullable|string|max:255',
            'wages_paid' => 'nullable|string|max:255',
            'remarks' => 'nullable|string|max:255',
            'permanent_address' => 'nullable|string|max:500',
            'branch_entity_id' => 'required',  
        ]);
    
        // Check if it's an update or create operation
        if ($child_labour_id) {
            // Update existing child labour record
            $child_labour = ChildLabour::findOrFail($child_labour_id);
            $child_labour->update($validatedData);
            return redirect()->route('child_labour.index')->with('success', 'Child Labour information updated successfully.');
        } else {
            // Create new child labour record
            ChildLabour::create($validatedData);
            return redirect()->route('child_labour.index')->with('success', 'Child Labour information added successfully.');
        }
    }
    
    
    public function destroy($id)
    {
        try {
            // Find the leave policy by ID
            $child_labour = ChildLabour::findOrFail($id);
    
            // Check if the policy is already inactive
            if ($child_labour->is_active == 0) {
                // If the policy is already inactive, redirect with a success message
                return redirect()->route('child_labour.index')->with('success', 'The child Labour is already inactive.');
            }
    
            // Mark the leave policy as inactive
            $child_labour->is_active = 0;
            $child_labour->save();
    
            // Redirect to the leave policies index with a success message
            return redirect()->route('child_labour.index')->with('success', 'The child Labour record has been deactivated successfully.');
    
        } catch (\Illuminate\Database\Eloquent\ModelNotFoundException $e) {
            // If the policy is not found, redirect with an error message
            return redirect()->route('child_labour.index')->with('error', 'child Labour record not found.');
        } catch (\Illuminate\Database\QueryException $e) {
            // If there is a database error, redirect with an error message
            return redirect()->route('child_labour.index')->with('error', 'Database error: ' . $e->getMessage());
        } catch (\Exception $e) {
            // Catch any other exceptions
            return redirect()->route('child_labour.index')->with('error', 'An unexpected error occurred: ' . $e->getMessage());
        }
    }



    public function showDetails($child_labour_id)
    {
        // Fetch the child labour details along with related data
        $childLabour = ChildLabour::with(['company', 'branchEntity'])
            ->join('company_branch', 'company_branch.branch_entity_id', '=', 'child_labour.branch_entity_id')
            ->join('company', 'company.company_id', '=', 'company_branch.company_id')
            ->where('child_labour.id', $child_labour_id)
            ->where('child_labour.is_active', 1)
            ->first(); 
    
        // Check if the data exists and return as JSON
        if ($childLabour) {
            return response()->json($childLabour);
        } else {
            return response()->json(['error' => 'Child Labour not found'], 404);
        }
    }
    
   
        public function downloadSampleCl()
        {
            // Trigger the download of the sample CL Excel file with the name 'sample_CL_format.xlsx'
            return Excel::download(new SampleDataExport, 'sample_CL_format.xlsx');
        }
        public function uploadCLFile(Request $request)
    {
        // Validate the form inputs
        $request->validate([
            'file' => 'required|mimes:csv,xlsx,xls|max:2048',
            'companySelect' => 'required',
            'entitySelect' => 'required',
            'branchSelect' => 'required',
            'month_year' => 'required'
        ]);

        // Retrieve selected form inputs
        $companyId = $request->input('companySelect');
        $entityId = $request->input('entitySelect');
        $branchId = $request->input('branchSelect');
        $monthYear = $request->input('month_year');
        
        // Check if file is uploaded
        if (!$request->hasFile('file')) {
            return back()->with('error', 'No file selected.');
        }

        // Get the uploaded file and its details
        $file = $request->file('file');
        $fileName = time() . '_' . $file->getClientOriginalName(); // Ensure unique name
        $filePath = $file->storeAs('uploads', $fileName, 'public');
        $fullPath = storage_path('app/public/uploads/' . $fileName);

        // Load the Excel file into an array
        $rows = Excel::toArray([], $file);
        $sheet = $rows[0] ?? []; // Assuming a single sheet

        // Validate sheet content
        if (count($sheet) < 2) {
            return back()->with(['error' => 'The file must contain a header row and at least one data row.']);
        }

        $headers = array_map('trim', $sheet[0]);

        // Fetch expected headers
        $contentRegister = ContentRegister::where('page_name', 'child-labour')->where('is_active', 1)->first();
        if (!$contentRegister) {
            return back()->withErrors(['error' => 'Content register not found or inactive.']);
        }

        $databaseHeaders = array_keys(json_decode($contentRegister->header_details, true) ?? []);

        // Normalize header casing before comparing
        $normalizedSheetHeaders = array_map('strtoupper', $headers);
        $normalizedDBHeaders = array_map('strtoupper', $databaseHeaders);

        if (array_diff($normalizedDBHeaders, $normalizedSheetHeaders) || array_diff($normalizedSheetHeaders, $normalizedDBHeaders)) {
            return back()->withErrors(['error' => 'Excel headers do not match expected format.']);
        }

        // Convert sheet to mapped data using headers
        $mappedData = [];
        for ($i = 1; $i < count($sheet); $i++) {
            $row = array_map('trim', $sheet[$i]);
            if (count($row) !== count($headers)) {
                continue; // Skip malformed rows
            }
            $mappedData[] = array_combine($headers, $row);
        }
        
        $datainserted = false;

        foreach ($mappedData as $data) {



            // Check if a record with the same 'branch_entity_id', 'child_name', and 'month_year' already exists
            $existingRecord = DB::table('child_labour')
                ->where('branch_entity_id', $branchId)
                ->where('child_name', $data['CHILD_NAME'])
                ->where('month_year',   $monthYear)
                ->first();
                

            if ($existingRecord) {
                 // Return an error message if the record already exists
                return back()->with('error', 'This data already exists for the given child name, branch, and month/year.');
            }

            $dateOfBirth = null;
            if (!empty($data['DATE_OF_BIRTH'])) {
                $dateOfBirth = is_numeric($data['DATE_OF_BIRTH'])
                    ? ExcelDate::excelToDateTimeObject($data['DATE_OF_BIRTH'])->format('Y-m-d')
                    : Carbon::parse($data['DATE_OF_BIRTH'])->format('Y-m-d');
            }

            $dateOfJoining = null;
            if (!empty($data['DATE_OF_JOINING'])) {
                $dateOfJoining = is_numeric($data['DATE_OF_JOINING'])
                    ? ExcelDate::excelToDateTimeObject($data['DATE_OF_JOINING'])->format('Y-m-d')
                    : Carbon::parse($data['DATE_OF_JOINING'])->format('Y-m-d');
            }

            try {
                DB::table('child_labour')->insert([
                    'branch_code' => $data['BRANCH_CODE'],
                    'branch_entity_id' => $branchId,
                    'child_name' => $data['CHILD_NAME'] ?? null,
                    'father_name' => $data['FATHER_NAME'] ?? null,
                    'date_of_birth' => $dateOfBirth,
                    'date_of_joining' => $dateOfJoining,
                    'daily_hours_of_work' => $data['DAILY_HOURS_OF_WORK'] ?? null,
                    'nature_of_work' => $data['NATURE_OF_WORK'] ?? null,
                    'intervals_of_rest' => $data['INTERVALS_OF_REST'] ?? null,
                    'wages_paid' => $data['WAGES_PAID'] ?? null,
                    'remarks' => $data['REMARKS'] ?? null,
                    'month_year' => $monthYear ?? null,
                    'permanent_address' => $data['PERMANENT_ADDRESS'] ?? null,

                ]);

                $datainserted = true;

            } catch (\Exception $e) {
                return back()->with('error', 'Failed to insert data: ' . $e->getMessage());
            }
        }

        if ($datainserted) {
            // Return success message after processing
            return back()->with('success', 'File uploaded and data processed successfully.');
        }

        // If no data was inserted, return an error
        return back()->with('error', 'No data was inserted.');
    }
            


        public function processUpload($filePath, $formData, $userId)
        {
            $fullPath = public_path('storage/' . $filePath);

            // 1. File exists check
            if (!file_exists($fullPath)) {
                throw new \Exception("File not found at path: $fullPath");
            }

            // 2. Read Excel
            $allSheetsData = Excel::toArray([], $fullPath);
            $sheetData = collect($allSheetsData)->flatten(1)->toArray();

            if (empty($sheetData)) {
                return back()->with('error', 'Excel file is empty.');
            }

            // 3. Filter empty rows
            $sheetData = array_filter($sheetData, fn($row) => !empty(array_filter($row, fn($cell) => trim($cell) !== '')));
            $sheetData = array_values($sheetData);

            if (count($sheetData) < 2) {
                return back()->with('error', 'No data rows found in the Excel file.');
            }

            // 4. Normalize headers
            $headers = array_values(array_filter(array_map('trim', $sheetData[0]), fn($val) => $val !== ''));
            $normalizedSheetHeaders = array_map(fn($h) => strtoupper($h), $headers);

            // 5. Get expected headers from DB
            $contentRegister = ContentRegister::where('page_name', 'child-labour')->where('is_active', 1)->first();
            if (!$contentRegister) {
                return back()->with('error', 'Content register not found or inactive.');
            }

            $expectedHeaders = array_keys(json_decode($contentRegister->header_details, true) ?? []);
            $normalizedDBHeaders = array_map(fn($h) => strtoupper(trim($h)), $expectedHeaders);

            if (array_diff($normalizedDBHeaders, $normalizedSheetHeaders) || array_diff($normalizedSheetHeaders, $normalizedDBHeaders)) {
                return back()->with('error', 'Excel headers do not match the expected format.');
            }

            // 6. Simulate request
            $request = Request::create('', 'POST', [
                'file' => $sheetData,
                'companySelect' => $formData['companySelect'],
                'entitySelect'  => $formData['entitySelect'],
                'branchSelect'  => $formData['branchSelect'],
                'month_year'    => $formData['date_range'],
            ]);

            // 7. Extract form fields
            $companyId = $request->input('companySelect');
            $entityId = $request->input('entitySelect');
            $branchId = $request->input('branchSelect');
            $monthYear = $request->input('month_year');

            $mappedData = [];
            for ($i = 1; $i < count($sheetData); $i++) {
                $row = array_map('trim', $sheetData[$i]);
                if (count($row) >= count($headers)) {
                    $mappedData[] = array_combine($headers, array_slice($row, 0, count($headers)));
                }
            }

            // 8. Insert data
            $insertCount = 0;
            $existsData = [];

            foreach ($mappedData as $row) {
                $childName = $row['CHILD_NAME'];
                $exists = DB::table('child_labour')
                    ->where('branch_entity_id', $branchId)
                    ->where('child_name', $childName)
                    ->where('month_year', $monthYear)
                    ->exists();

                if ($exists) {
                    $existsData[] = [
                        'EMPLOYEE_ID' => $childName,
                        'status' => "Already exists for $monthYear"
                    ];
                    continue;
                }

                // Convert dates
                $dob = !empty($row['DATE_OF_BIRTH']) ? (is_numeric($row['DATE_OF_BIRTH']) ? ExcelDate::excelToDateTimeObject($row['DATE_OF_BIRTH'])->format('Y-m-d') : Carbon::parse($row['DATE_OF_BIRTH'])->format('Y-m-d')) : null;
                $doj = !empty($row['DATE_OF_JOINING']) ? (is_numeric($row['DATE_OF_JOINING']) ? ExcelDate::excelToDateTimeObject($row['DATE_OF_JOINING'])->format('Y-m-d') : Carbon::parse($row['DATE_OF_JOINING'])->format('Y-m-d')) : null;

                // Insert
                DB::table('child_labour')->insert([
                    'branch_code'         => $row['BRANCH_CODE'] ?? null,
                    'branch_entity_id'    => $branchId,
                    'child_name'          => $childName,
                    'father_name'         => $row['FATHER_NAME'] ?? null,
                    'date_of_birth'       => $dob,
                    'date_of_joining'     => $doj,
                    'daily_hours_of_work' => $row['DAILY_HOURS_OF_WORK'] ?? null,
                    'nature_of_work'      => $row['NATURE_OF_WORK'] ?? null,
                    'intervals_of_rest'   => $row['INTERVALS_OF_REST'] ?? null,
                    'wages_paid'          => $row['WAGES_PAID'] ?? null,
                    'remarks'             => $row['REMARKS'] ?? null,
                    'month_year'          => $monthYear,
                    'permanent_address'   => $row['PERMANENT_ADDRESS'] ?? null,
                ]);

                $insertCount++;
            }

            $user = User::find($userId);
            $email = optional($user)->email;

            // 9. If existsData found, create Excel + Zip + Mail
            if (!empty($existsData)) {
                $timestamp = now()->format('Ymd_His');
                $fileName = "unmatched_employees_{$timestamp}.xlsx";
                $zipFileName = "unmatched_employees_{$timestamp}.zip";
                $excelPath = storage_path("app/$fileName");
                $zipPath = storage_path("app/$zipFileName");

                $exportData = [['S.No', 'EMPLOYEE_ID', 'Status']];
                foreach ($existsData as $index => $r) {
                    $exportData[] = [$index + 1, $r['EMPLOYEE_ID'], $r['status']];
                }

                Excel::store(new UnmatchedEmployeesExport($exportData), $fileName, 'local');

                $zip = new ZipArchive;
                if ($zip->open($zipPath, ZipArchive::CREATE) === TRUE) {
                    if (file_exists($excelPath)) {
                        $zip->addFile($excelPath, $fileName);
                    }

                    $folderPath = storage_path('app/docs/unmatched');
                    if (file_exists($folderPath)) {
                        $files = new RecursiveIteratorIterator(new RecursiveDirectoryIterator($folderPath), RecursiveIteratorIterator::LEAVES_ONLY);
                        foreach ($files as $file) {
                            if (!$file->isDir()) {
                                $filePath = $file->getRealPath();
                                $relativePath = 'docs/unmatched/' . substr($filePath, strlen($folderPath) + 1);
                                $zip->addFile($filePath, $relativePath);
                            }
                        }
                    }

                    $zip->close();
                }

                if (!empty($email) && file_exists($zipPath)) {
                    Mail::raw('Child labour upload completed successfully. Please find attached the report of employees who were already registered.', function ($message) use ($zipPath, $email) {
                        $message->to($email)
                                ->subject('Child Labour Upload – Already Registered Employees Report')
                                ->attach($zipPath);
                    });
                


                    if (file_exists($excelPath)) {
                        unlink($excelPath);
                    }
                } else {
                    Log::warning('Email or ZIP missing', ['email' => $email, 'zip_exists' => file_exists($zipPath)]);
                }

            } else {
                // 10. Success email
                if (!empty($email)) {
                    Mail::raw("Child Labour upload completed successfully.\nInserted records: $insertCount", function ($message) use ($email) {
                        $message->to($email)->subject('Child Labour Upload Success');
                    });
                }
            }

            return back()->with('success', "Upload completed. Inserted: $insertCount. Duplicates: " . count($existsData));
        }

        
    }
    