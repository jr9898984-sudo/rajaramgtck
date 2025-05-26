<?php

namespace App\Http\Controllers;

use App\Models\UnpaidAccumulation;
use Illuminate\Http\Request;
use App\Exports\UnpaidAccumulationsExport;
use Illuminate\Support\Facades\DB;
use Maatwebsite\Excel\Facades\Excel;
use Carbon\Carbon;


use App\Models\ContentRegister;
use App\Models\State;
use App\Models\AttendanceRegister;
use App\Models\PayRegister;
use App\Models\CompanyModel;
use App\Models\City;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\Storage;
use App\Exports\MismatchedEmployeeExport;
use PhpOffice\PhpSpreadsheet\Shared\Date;
use App\Exports\SamplePayRegEmployeeExport;
use Illuminate\Support\Arr;
use App\Models\SubPayReg;

class UnpaidAccumulationController extends Controller
{
    public function index(Request $request)
    {
        // Modal view files (for popups)
        $data['modelPopFiles'] = [
            'UnpaidAcc.unpaid_accumulation_UploadFile_pop_up',
            'UnpaidAcc.unpaid_accumulation_View_All_pop_up',
        ];

        // Get state-wise hierarchy (Assuming helper/controller available via trait or inheritance)
        $data['StatesData'] = app(CompanyHierarchyController::class)->getStateWiseCompanyHierarchy();

        // Main query to fetch unpaid accumulation data
        $query = DB::table('unpaid_accumulations as ua')
            ->join('company_branch as eb', 'ua.branch_entity_id', '=', 'eb.branch_entity_id')
            ->join('company_entity as ce', 'eb.company_entity_id', '=', 'ce.company_entity_id')
            ->join('company as c', 'ce.company_id', '=', 'c.company_id')
            ->select(
                DB::raw("DATE_FORMAT(ua.unpaid_monthly_start_date, '%Y-%m') as pay_month"),
                'eb.branch_entity_id',
                'eb.branch_name',
                'ua.unpaid_monthly_start_date',
                'ua.unpaid_monthly_end_date',
                'c.company_name',
                'ce.entity_name',
                DB::raw("COUNT(DISTINCT ua.unpaid_accumulation_id) as total_unpaid_records")
            )
            ->groupBy(
                'pay_month',
                'eb.branch_entity_id',
                'eb.branch_name',
                'ua.unpaid_monthly_start_date',
                'ua.unpaid_monthly_end_date',
                'c.company_name',
                'ce.entity_name'
            )
            ->orderBy('pay_month', 'asc')
            ->orderBy('eb.branch_name', 'asc');

        // Filters
        if ($request->filled('state')) {
            $query->where('eb.branch_state_id', $request->state);
        }

        if ($request->filled('branch')) {
            $query->where('eb.branch_entity_id', $request->branch);
        }

        $data['Unapaid_data'] = $query->get();

        // Load supporting data
        $data['companies'] = app(CompanyHierarchyController::class)->getCompanyHierarchy();
        $data['statesandcitiesandzones'] = app(GeographicEntityController::class)->geographicEntities();

        // Return to main admin view with unpaid_accumulation list page
        $data['page'] = "UnpaidAcc.unpaid_accumulation_list";
        return view('admin-main-view', $data);
    }

    public function create()
    {
        return view('unpaid_accumulations.create');
    }
public function upload(Request $request)
{
    // Validate inputs
    $request->validate([
        'file' => 'required|mimes:csv,xlsx,xls|max:2048',
        'companySelect' => 'required',
        'entitySelect' => 'required',
        'branchSelect' => 'required',
        'date_range' => 'required'
    ]);

    [$companyId, $entityId, $branchId, $dateRange] = [
        $request->input('companySelect'),
        $request->input('entitySelect'),
        $request->input('branchSelect'),
        $request->input('date_range')
    ];

    // Ensure the date range is valid
        if (empty($dateRange) || count($dateParts = explode(' - ', str_replace(' to ', ' - ', $dateRange))) !== 2) return back()->with('error', 'Invalid or empty date range. Please use the format "dd-mm-yyyy - dd-mm-yyyy".');
    
        // Extract start and end dates
        [$starting_date, $ending_date] = array_map('trim', $dateParts);
    
        try {
            // Convert date format to Y-m-d for database comparison
            [$startDateCycle, $endDateCycle] = array_map(fn($date) => Carbon::createFromFormat('Y-m-d', $date)->format('Y-m-d'), [$starting_date, $ending_date]);
        } catch (\Exception $e) {
            return back()->with('error', 'Invalid date format. Please ensure the dates are in "dd-mm-yyyy" format.');
        }

    // Check if file exists
    if (!$request->hasFile('file')) {
        return back()->with('error', 'No file selected.');
    }

    $file = $request->file('file');
    $data = Excel::toArray([], $file);
    $sheet = $data[0] ?? [];

    if (count($sheet) < 2) {
        return back()->with('error', 'File must contain header and at least one data row.');
    }

    // Get uploaded headers (trimmed and filtered non-empty)
    $uploadedHeaders = array_values(array_filter(array_map('trim', $sheet[0]), function ($value) {
        return $value !== null && $value !== '';
    }));

    // Fetch expected headers from DB
    $contentRegister = ContentRegister::where('page_name', 'unpaid-accumulations')
        ->where('is_active', '1')
        ->select('header_details')
        ->first();

    if (!$contentRegister || empty($contentRegister->header_details)) {
        return back()->with('error', 'Sample format data not available.');
    }

    $expectedHeaders = array_keys(json_decode($contentRegister->header_details, true) ?? []);

    // Validate header format
    $mismatchedColumns = array_diff($uploadedHeaders, $expectedHeaders);
    if (!empty($mismatchedColumns)) {
        return back()->with('error', 'Invalid header format. Mismatched columns: ' . implode(', ', $mismatchedColumns));
    }

    // Validate branch prefix from Excel matches DB
    $branchPrefixColumnIndex = array_search('BRANCH_CODE', $uploadedHeaders);
    $branchPrefixExcel = trim($sheet[1][$branchPrefixColumnIndex] ?? '');
    if (empty($branchPrefixExcel)) {
        return back()->with('error', 'Branch Prefix value is missing in Excel file.');
    }

    $validBranchPrefixes = DB::table('company_branch')
        ->where('branch_entity_id', $branchId)
        ->pluck('branch_prefix')
        ->toArray();

    if (!in_array($branchPrefixExcel, $validBranchPrefixes)) {
        return back()->with('error', 'Branch Code in Excel (' . $branchPrefixExcel . ') does not match for selected branch.');
    }

    // Fetch employees keyed by employee_id (you should implement getEmployees)
    $employees = $this->getEmployees($branchId, $branchPrefixExcel);

    // Initialize arrays
    $comparisonResults = [];
    $notFoundEmployees = [];
    $processedEmployeeIds = [];

   // Step 1: Extract headers — trim and remove empty/null headers
$uploadedHeaders = array_values(array_filter(array_map('trim', $sheet[0]), fn($value) => $value !== null && $value !== ''));

// Step 2: Remove header row from $sheet
unset($sheet[0]);
$sheet1 = array_values($sheet); // reindex rows

            // Step 3: For each data row, **don't filter elements**, only trim each cell to clean whitespace
            foreach ($sheet1 as &$subArray) {
                $subArray = array_map('trim', $subArray);
            }
            unset($subArray); // break reference

            // Step 4: Now combine headers and rows; slice $sheet1 to match header count if necessary
            $formattedData = array_map(function($row) use ($uploadedHeaders) {
                // Trim row to number of headers to avoid warning if extra data
                $row = array_slice($row, 0, count($uploadedHeaders));
                return array_combine($uploadedHeaders, $row);
            }, $sheet1);


            // Process each row
                foreach ($formattedData as $row) {
                    $employeeId = $row['EMPLOYEE_ID'] ?? null;
                    $status = 'EmployeeNotFound'; // default status

                    if ($employeeId) {
                        if ($employees->has($employeeId)) {
                            // Employee found, get employee details
                            $employee = $employees->get($employeeId);

                            // Add emp_company_job_id to row if needed
                            $row['emp_company_job_id'] = $employee->emp_comapny_job_id ?? null;

                            $status = 'EmployeeFound';
                        } else {
                            // Employee ID not found in collection
                            $status = 'EmployeeNotFound';
                        }
                    } else {
                        // Employee ID is null or missing in Excel row
                        $status = 'InvalidEmployeeID';
                    }

                    $comparisonResults[] = array_merge($row, ['status' => $status]);
                }

                // Filter matched employees
                $matchedResults = array_filter($comparisonResults, fn($result) => $result['status'] === 'EmployeeFound');

                // Get branch entity id and name from first employee
                $branchEntityId = $employees->first()->company_branch_id ?? null;

                foreach ($matchedResults as $r) {
                    // Remove unwanted keys before saving (like 'status')
                    $excludedKeys = ['status'];
                    $empDetailsData = array_diff_key($r, array_flip($excludedKeys));

                    // Find existing record or create new instance by keys
                    $record = UnpaidAccumulation::firstOrNew([
                        'employee_id' => $r['emp_company_job_id'] ?? null,
                        'unpaid_monthly_start_date' => $starting_date ?? null,
                        'unpaid_monthly_end_date' => $ending_date ?? null,
                        'branch_entity_id' => $branchEntityId ?? null,
                    ]);

                    // Decode existing unpaid_emp_details JSON or start with empty array
                    $existingEmpDetails = $record->unpaid_emp_details ? json_decode($record->unpaid_emp_details, true) : [];

                    // Merge existing details with new data (new keys overwrite old ones)
                    $mergedEmpDetails = array_merge($existingEmpDetails, $empDetailsData);

                    // Encode back to JSON and assign to the model
                    $record->unpaid_emp_details = json_encode($mergedEmpDetails);

                    // Save the record (insert or update)
                    $record->save();
                }

                // Filter unmatched or problematic rows
                $filteredResults = array_filter($comparisonResults, fn($r) => in_array($r['status'], ['EmployeeNotFound']));

                if (!empty($filteredResults)) {
                    // Prepare export data
                    $exportData = array_merge(
                        [['S.No', 'E_CODE', 'Status']],
                        array_map(fn($r, $i) => [$i + 1, $r['EMPLOYEE_ID'] ?? 'N/A', $r['status']], array_values($filteredResults), array_keys($filteredResults))
                    );

                    // Store export data in session for download/export
                    session()->put('exportData', $exportData);

                    return back()->with([
                        'success' => 'Data successfully inserted for matched employees only.',
                        'danger' => 'But we found some mismatched employees.'
                    ]);
                }

                return back()->with('success', 'Data successfully inserted.');
            }
    
    private function getEmployees($branchId, $branchPrefix) { 
        return DB::table('emp_company_table as ec')->join('employee_personal_details as ep', 'ec.employee_personal_id', '=', 'ep.emp_per_id')->join('company_branch as cb', 'ec.company_branch_id', '=', 'cb.branch_entity_id')->join('emp_jobs_dept_detail as ej', 'ec.employee_personal_id', '=', 'ej.employee_personal_id')->join('emp_work_location as ewk', 'ec.employee_personal_id', '=', 'ewk.employee_personal_id')->join('states as sta', 'ewk.working_state', '=', 'sta.id')->join('cityes as city', 'ewk.working_city', '=', 'city.id')->leftJoin('department as ed', 'ed.department_id', '=', 'ej.department')->leftJoin('designation as des', 'des.designation_id', '=', 'ej.designation')->where([['ec.company_branch_id', $branchId], ['cb.branch_prefix', $branchPrefix]])->select('ec.emp_comapny_job_id', 'ec.employee_id', 'ec.company_branch_id', 'cb.branch_name', 'ed.department_name', 'sta.state_name', 'city.city_name')->get()->keyBy('employee_id'); 
    }



    public function edit($id)
    {
        $unpaid = UnpaidAccumulation::findOrFail($id);
        return view('unpaid_accumulations.edit', compact('unpaid'));
    }

    public function update(Request $request, $id)
    {
        $unpaid = UnpaidAccumulation::findOrFail($id);

        $validated = $request->validate([
            'employee_id' => 'required|integer',
            'unpaid_emp_details' => 'nullable|string',
            'unpaid_monthly_start_date' => 'nullable|date',
            'unpaid_monthly_end_date' => 'nullable|date',
            'branch_entity_id' => 'nullable|integer',
        ]);

        $unpaid->update($validated);

        return redirect()->route('unpaid-accumulations.index')->with('success', 'Record updated successfully.');
    }

    public function destroy($id)
    {
        $unpaid = UnpaidAccumulation::findOrFail($id);
        $unpaid->delete();

        return redirect()->route('unpaid-accumulations.index')->with('success', 'Record deleted successfully.');
    }



    
   public function downloadSampleUnpaidAcc()
{
    return Excel::download(new UnpaidAccumulationsExport, 'sample_unpaid_acc_format.xlsx');
}



}
