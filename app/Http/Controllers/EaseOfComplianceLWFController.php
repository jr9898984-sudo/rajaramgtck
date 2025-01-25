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
    

    public function index(Request $request)
{
    // Fetch company hierarchy
    $data['companies'] = $this->CompanyHierarchyController->getCompanyHierarchy();

    // Build the compliance query
    $query = EaseComplianceLWFModel::join('emp_company_table', 'ease_compliance_lwf.employee_id', '=', 'emp_company_table.emp_comapny_job_id')
        ->join('company_branch', 'ease_compliance_lwf.branch_entity_id', '=', 'company_branch.branch_entity_id')
        ->select(
            'ease_compliance_lwf.*',
            'emp_company_table.employee_id',
            'company_branch.branch_name'
        )
        ->where('ease_compliance_lwf.is_active', 1);

    // Apply branch filter if the request has a branch parameter
    if ($request->filled('branch')) {
        $query->where('ease_compliance_lwf.branch_entity_id', $request->get('branch'));
    }

    // Get the filtered results
    $data['compliance'] = $query->get();

    // Specify the page for rendering
    $data['page'] = 'complianceRegister.compliance_lwf';

    // Return the view with data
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
            'ease_compliance_date'=> 'required',
        ]);
   
        // Extract company, entity, and branch from the form
        $companyId = $request->input('companySelect');
        $entityId = $request->input('entitySelect');
        $branchId = $request->input('branchSelect');
        $ease_compliance_date = $request->input('ease_compliance_date');
    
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
    
        // Fetch employee details from the database
        $employees = DB::table('emp_company_table as ec')
            ->join('employee_personal_details as ep', 'ec.employee_personal_id', '=', 'ep.emp_per_id')
            ->join('company_branch as cb', 'ec.company_branch_id', '=', 'cb.branch_entity_id')
            ->join('emp_jobs_dept_detail as ej', 'ec.employee_personal_id', '=', 'ej.employee_personal_id')
            ->join('emp_work_location as ewk', 'ec.employee_personal_id', '=', 'ewk.employee_personal_id')
            ->where([
                ['ec.company_id', $companyId],
                ['ec.company_entity_id', $entityId],
                ['ec.company_branch_id', $branchId],
            ])
            ->select(
                'ec.emp_comapny_job_id',
                'ec.employee_id',
                'ec.company_branch_id',
                'cb.branch_name',
            )
            ->get()
            ->keyBy('employee_id');
    
        // Prepare arrays for results
        $comparisonResults = [];
        $notFoundEmployees = [];
        $duplicateEmployeeIds = [];
        $processedEmployeeIds = [];
    
        // Format data rows
        $formattedData = [];
        foreach (array_slice($sheet, 1) as $row) {
            $formattedData[] = array_combine($headers, $row);
        }
    
        // Process the employee data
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
    
        // Flash message with counts of mismatched and duplicates
        if (!empty($duplicateEmployeeIds) || !empty($notFoundEmployees)) {
            // Prepare the message
            $duplicateCount = count($duplicateEmployeeIds);
            $notFoundCount = count($notFoundEmployees);
            $mismatchMessage = "Mismatched Employees: $notFoundCount, Duplicate Employees: $duplicateCount";
    
            // Flash the message with error or info
            session()->flash('error', $mismatchMessage);
            
            // Create Excel export for mismatched data (duplicates + not found)
            $combinedResults = array_merge(
                array_map(fn($employeeId) => ['EMPLOYEE_ID' => $employeeId, 'status' => 'Duplicate'], $duplicateEmployeeIds),
                array_map(fn($employeeId) => ['EMPLOYEE_ID' => $employeeId, 'status' => 'EmployeeNotFound'], $notFoundEmployees)
            );
    
            $export = new MismatchedEmployeeExport($combinedResults);
            return Excel::download($export, 'mismatched_and_duplicates_employees.xlsx');
        }
    
        // Filter matched results
        $matchedResults = array_filter($comparisonResults, fn($result) => $result['status'] === 'EmployeeFound');
    
        if (count($matchedResults) != $employees->count()) {
            return back()->with(
                'error',
                'Employee(s) count mismatch. Found ' . $employees->count() . 
                ' employees for the Branch, but matched ' . count($matchedResults) . '.'
            );
        }
    
        // Proceed with storing the data
        $branchEntityId = $employees->first()->company_branch_id ?? null;  // Assuming all employees in the branch have the same branch_entity_id
        $branch_name_value = $employees->first()->branch_name ?? null;  // Assuming all employees in the branch have the same branch_entity_id
    
        if ($branchEntityId) {
            // Iterate through comparisonResults to store data
            foreach ($comparisonResults as $key => $result) {
                EaseComplianceLWFModel::create([
                    'employee_id' => $result['emp_company_job_id'] ?? null,
                    'category' => $result['CATEGORY'] ?? null,
                    'branch_entity_id' => $branchEntityId ?? null,
                    'ease_compliance_date' => $ease_compliance_date ?? null,
                ]);
            }
    
            return back()->with('success', 'Data successfully uploaded.');
        } else {
            return back()->with('error', 'Data not uploaded.');
        }
    }
        
}
