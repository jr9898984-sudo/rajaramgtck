<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Models\ContentRegister;
use App\Models\EaseComplianceLWFModel;
use Illuminate\Http\Request;
use Carbon\Carbon;
use Maatwebsite\Excel\Facades\Excel;
use Illuminate\Support\Facades\DB;
use App\Exports\MismatchedEmployeeExport;

class EaseOfComplianceLWFController extends Controller
{
    protected $CompanyHierarchyController;

    public function __construct(CompanyHierarchyController $CompanyHierarchyController)
    {
        $this->CompanyHierarchyController = $CompanyHierarchyController;
    }

    public function index()
    {
        $data['companies'] = $this->CompanyHierarchyController->getCompanyHierarchy();
        $data['compliance']= EaseComplianceLWFModel::
        join('emp_company_table', 'ease_compliance_lwf.employee_id', '=', 'emp_company_table.emp_comapny_job_id')
        ->select('ease_compliance_lwf.*','emp_company_table.employee_id') // Explicitly select 'state_name' from the 'states' table
        ->where('ease_compliance_lwf.is_active', 1) // Specify the table for 'is_active'
        ->get();
        $data['page'] = 'complianceRegister.compliance_lwf';
        return view('admin-main-view')->with($data);
    }

    public function uploadFile(Request $request)
{
    // Validate if the file is uploaded
    $request->validate([
        'file' => 'required|mimes:csv,xlsx,xls|max:2048',
        'companySelect' => 'required',
        'entitySelect' => 'required',
        'branchSelect' => 'required',
    ]);

    // Extract company, entity, and branch from the form
    $companyId = $request->input('companySelect');
    $entityId = $request->input('entitySelect');
    $branchId = $request->input('branchSelect');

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

    // Convert and categorize the headers into date and non-date columns
    $dateColumns = [];
    $nonDateColumns = [];

    foreach ($headers as $header) {
        if (preg_match('/^\d{2}-\d{2}-\d{4}$/', $header)) {
            $dateColumns[] = $header;
        } else {
            $nonDateColumns[] = $header;
        }
    }

    // Merge headers: non-date first, followed by date columns
    $totalHeaders = array_merge($nonDateColumns, $dateColumns);

    // Fetch the ContentRegister model for 'pay-register'
    $contentRegisterValues = [];
    $contentRegister = ContentRegister::where('page_name', 'ease-compliance-lwf')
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
    $mismatchedColumns = array_diff($nonDateColumns, $decodedHeaders);
    if ($mismatchedColumns) {
        return back()->with('error', 'Invalid header format. Mismatched columns: ' . implode(', ', $mismatchedColumns));
    }

    // Fetch employee details from the database
    $employees = DB::table('emp_company_table as ec')
        ->join('employee_personal_details as ep', 'ec.employee_personal_id', '=', 'ep.emp_per_id')
        ->join('company_branch as cb', 'ec.company_branch_id', '=', 'cb.branch_entity_id')
        ->join('emp_jobs_dept_detail as ej', 'ec.employee_personal_id', '=', 'ej.employee_personal_id')
        ->join('emp_work_location as ewk', 'ec.employee_personal_id', '=', 'ewk.employee_personal_id')
        ->where([
            ['ec.company_id', $request->companySelect],
            ['ec.company_entity_id', $request->entitySelect],
            ['ec.company_branch_id', $request->branchSelect],
        ])
        ->select(
            'ec.emp_comapny_job_id',
            'ec.employee_id',
            'ec.company_branch_id',
            'cb.branch_name',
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
        $employeeId = $row['EMP_CODE'] ?? null;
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
            array_map(fn($employeeId) => ['EMP_CODE' => $employeeId, 'status' => 'Duplicate'], $duplicateEmployeeIds),
            array_map(fn($employeeId) => ['EMP_CODE' => $employeeId, 'status' => 'EmployeeNotFound'], $notFoundEmployees)
        );

        // Filter out entries with 'EMPLOYEE_ID' as 'Unknown' or null
        $filteredResults = array_filter($combinedResults, fn($result) => $result['EMP_CODE'] !== 'Unknown' && $result['EMPLOYEE_ID'] !== null);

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

    if ($branchEntityId) {
        // Iterate through comparisonResults to store data
        foreach ($comparisonResults as $key => $result) {
            EaseComplianceLWFModel::create([
                'employee_id' => $result['emp_company_job_id'] ?? null,
                'category' => $result['CATEGORY'] ?? null,
                'branch_entity_id' => $branchEntityId ?? null,
            ]);
        }

        return back()->with('success', 'Data successfully uploaded.');
    } else {
        return back()->with('error', 'Data not uploaded.');
    }
}

}
