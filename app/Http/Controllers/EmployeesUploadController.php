<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class EmployeesUploadController extends Controller
{
    protected $CompanyHierarchyController;

    public function __construct(CompanyHierarchyController $CompanyHierarchyController)
    {
        $this->CompanyHierarchyController = $CompanyHierarchyController;
    }

    public function uploadEmployeeFile(Request $request)
    {
        dd($request);
        $data['companies'] = $this->CompanyHierarchyController->getCompanyHierarchy();
        // Validate the form inputs
    $request->validate([
        'file' => 'required|mimes:csv,xlsx,xls|max:2048',
        'companySelect' => 'required',
        'entitySelect' => 'required',
        'branchSelect' => 'required',
    ]);
    dd($request);

    // Extract company, entity, and branch from the form
    $companyId = $request->input('companySelect');
    $entityId = $request->input('entitySelect');
    $branchId = $request->input('branchSelect');

    // Check if file is uploaded
    if (!$request->hasFile('file')) {
        return back()->with('error', 'No file selected.');
    }

    // Get the uploaded file and its details
    $file = $request->file('file');
    $fileName = $file->getClientOriginalName();
    $extension = pathinfo($fileName, PATHINFO_EXTENSION);

    // Handle file storage
    $filePath = $file->storeAs('uploads', $fileName, 'public');
    $fullPath = storage_path('app/public/uploads/' . $fileName);

    // Load the Excel file into an array
    $rows = Excel::toArray([], $fullPath);
    $sheet = $rows[0] ?? []; // Assuming single sheet

    // Validate sheet content
    if (count($sheet) < 2) {
        return back()->with('error', 'The file must contain a header row and at least one data row.');
    }

    // Extract headers
    $headers = array_map('trim', $sheet[0]);

    // Function to convert Excel numeric dates and categorize columns
    $convertAndCategorizeHeaders = function ($headers) {
        $dateColumns = [];
        $nonDateColumns = [];

        return array_map(function ($header) use (&$dateColumns, &$nonDateColumns) {
            if (is_numeric($header)) {
                // Convert Excel numeric date to a proper date format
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

    // Convert and categorize uploaded file headers
    $convertedHeaders = $convertAndCategorizeHeaders($headers);

    // Extract date columns using updated regex for 'DD-MMM-YY'
    $dateColumnsExcel = array_filter($convertedHeaders, fn($header) => preg_match('/^\d{2}-[a-zA-Z]{3}-\d{2}$/', $header));
    
    // Get non-date columns
    $nonDateColumnsExcel = array_diff($convertedHeaders, $dateColumnsExcel);
    

    $totalHeaders = array_merge($nonDateColumnsExcel,$dateColumnsExcel);

  
    $conetentregistevalues = [];

    $ContentRegister = ContentRegister::where('page_name', 'attendance-register')
        ->where('is_active', '1')
        ->first();
    
    if ($ContentRegister) {
        // Convert the model to an array and store the values
        foreach ($ContentRegister->toArray() as $key => $value) {
            $conetentregistevalues[] = $value; // Store the value
        }
    }
    
    $decodedContents = []; // Initialize an array to store decoded content

    // Loop through the values and process them with json_decode
    foreach ($conetentregistevalues as $content) {
        $decodedContent = json_decode($content, true); // Decode as an associative array
    
            $decodedContents[] = $decodedContent; // Append decoded content to the array
        
    }
    
    $decodedContentsValues = [];
    $decodedHeaders = [];
    
    foreach ($decodedContents[2][0] as $index => $value) {
        $decodedContentsValues[] = $value;
        $decodedHeaders[] = $index;
    }
    
    // Ensure that the decoded headers are not empty
    if (empty($decodedHeaders)) {
        return back()->with('error', 'No headers found in the sample file.');
    }
    
    // Process the headers using the convertAndCategorizeHeaders function
    $convertedSampleHeaders = $convertAndCategorizeHeaders($decodedHeaders);
    
    // Filter date columns by regex (assuming the date format is dd-mm-yyyy)
    $dateColumnsSampleExcel = array_filter($convertedSampleHeaders, fn($header) => preg_match('/^\d{2}-[A-Za-z]{3}-\d{2}$/', $header));
    
    // Get non-date columns by removing date columns from the headers
    $nonDateColumnsSampleExcel = array_diff($convertedSampleHeaders, $dateColumnsSampleExcel);
    // Check if the non-date columns match
    $mismatchedColumns = array_diff($nonDateColumnsExcel, $nonDateColumnsSampleExcel);
    
    if ($mismatchedColumns) {
        return back()->with('error', 'Invalid header format. Mismatched columns: ' . implode(', ', $mismatchedColumns));
    }
    
    
    

    $startDateExcel = reset($dateColumnsExcel);
    $endDateExcel = end($dateColumnsExcel);

    $dateCounts = array_count_values($dateColumnsExcel);

    // Filter out dates that occur more than once (duplicates)
    $duplicates = array_filter($dateCounts, function ($count) {
        return $count > 1;
    });
    
    // Get the duplicate dates (keys of the $duplicates array)
    $duplicateDates = array_keys($duplicates);

    if ($duplicateDates) {
        // Join the duplicate dates into a comma-separated string for display
        $duplicateDatesList = implode(', ', $duplicateDates);
    
        return back()->with('error', 'The provided Excel dates contain duplicates. Please recheck the uploaded file. Duplicate Dates: ' . $duplicateDatesList);
    }
        
        $branchEntityId = $employees->first()->company_branch_id ?? null;  // Assuming all employees in the branch have the same branch_entity_id
        $branch_name_value = $employees->first()->branch_name ?? null;  // Assuming all employees in the branch have the same branch_entity_id
        
        
           
                
                

                foreach ($mergedresult as $key => $result) {
                    // Ensure $key is being correctly used for reference in $comparisonResults
                    AttendanceRegister::create([
                        'employee_id' => $comparisonResults[$key]['emp_company_job_id'] ?? null,
                        'emp_details' => json_encode($result),  // Storing the entire result as JSON
                        'monthly_start_date' => $starting_date ?? null,
                        'monthly_end_date' => $ending_date ?? null,
                        'branch_entity_id' => $branchEntityId ?? null,
                    ]);
                }
        
                return back()->with('success', 'Data successfully uploaded.');
            }
        } 
        




