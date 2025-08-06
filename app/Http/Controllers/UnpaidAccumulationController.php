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
                'c.company_name',
                'ce.entity_name',
                DB::raw("COUNT(DISTINCT ua.employee_id) as total_unpaid_employees")
            )
            ->groupBy(
                'pay_month',
                'eb.branch_entity_id',
                'eb.branch_name',
                'c.company_name',
                'ce.entity_name'
            )
            ->orderBy('pay_month', 'asc')
            ->orderBy('eb.branch_name', 'asc');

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
        // dd($data);
        // Return to main admin view with unpaid_accumulation list page
        $data['page'] = "UnpaidAcc.unpaid_accumulation_list";
        return view('admin-main-view', $data);
    }



    
            public function processUpload($filePath, $formData, $userId)
            {

                $fileName = basename($filePath); // gets "1754121447_AFPL.xlsx"

                    // Build the real full path
                    $fullPath = public_path('storage/new_common_uploads/' . $fileName);

                    if (!file_exists($fullPath)) {
                        throw new \Exception("File not found at: $fullPath");
                    }

            // Read all sheets data from Excel file
            $allSheetsData = Excel::toArray([], $fullPath);

            // Flatten all sheets rows into a single array of rows
            $data = collect($allSheetsData)->flatten(1)->toArray();


                $request = Request::create('', 'POST', [
                        'file'          => $data,
                        'companySelect' => $formData['companySelect'],
                        'entitySelect'  => $formData['entitySelect'],
                        'branchSelect'  => $formData['branchSelect'],
                        'date_range'    => $formData['date_range'],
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
                // Trim to match headers
                $row = array_slice($row, 0, count($uploadedHeaders));
                $assoc = array_combine($uploadedHeaders, $row);

                // Convert Excel date if 'UNPAID_ACCUMULATION_DUE_DATE' exists and is numeric
                if (isset($assoc['UNPAID_ACCUMULATION_DUE_DATE']) && is_numeric($assoc['UNPAID_ACCUMULATION_DUE_DATE'])) {
                    $excelDate = (int)$assoc['UNPAID_ACCUMULATION_DUE_DATE'];
                    $baseDate = \DateTime::createFromFormat('Y-m-d', '1899-12-30'); // Excel base date
                    $assoc['UNPAID_ACCUMULATION_DUE_DATE'] = $baseDate->modify("+{$excelDate} days")->format('Y-m-d');
                }

                return $assoc;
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
                dd($comparisonResults);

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




        //     public function upload(Request $request)
        // {
        //     $request->validate([
        //         'file' => 'required|mimes:csv,xlsx,xls|max:2048',
        //         'companySelect' => 'required',
        //         'entitySelect' => 'required',
        //         'branchSelect' => 'required',
        //         'date_range' => 'required'
        //     ]);

        //     [$companyId, $entityId, $branchId, $dateRange] = [
        //         $request->input('companySelect'),
        //         $request->input('entitySelect'),
        //         $request->input('branchSelect'),
        //         $request->input('date_range')
        //     ];

        //     if (empty($dateRange) || count($dateParts = explode(' - ', str_replace(' to ', ' - ', $dateRange))) !== 2) {
        //         return back()->with('error', 'Invalid or empty date range. Use format "dd-mm-yyyy - dd-mm-yyyy".');
        //     }

        //     [$starting_date, $ending_date] = array_map('trim', $dateParts);

        //     try {
        //         $startDateCycle = Carbon::createFromFormat('d-m-Y', $starting_date)->format('Y-m-d');
        //         $endDateCycle = Carbon::createFromFormat('d-m-Y', $ending_date)->format('Y-m-d');
        //     } catch (\Exception $e) {
        //         return back()->with('error', 'Invalid date format. Use "dd-mm-yyyy".');
        //     }

        //     if ($request->hasFile('file')) {
        //         $path = $request->file('file')->store('uploads/unpaid_accumulation');

        //         // Dispatch the job
        //         ProcessUnpaidAccumulationUpload::dispatch($path, $companyId, $entityId, $branchId, $startDateCycle, $endDateCycle, optional($request->user())->email);

        //         return back()->with('success', 'Upload started. You will be notified once processing is complete.');
        //     }

        //     return back()->with('error', 'No file selected.');
        // }


            // public function upload(Request $request)
            // {
            //     // Validate inputs
            //     $request->validate([
            //         'file' => 'required|mimes:csv,xlsx,xls|max:2048',
            //         'companySelect' => 'required',
            //         'entitySelect' => 'required',
            //         'branchSelect' => 'required',
            //         'date_range' => 'required'
            //     ]);

            //     [$companyId, $entityId, $branchId, $dateRange] = [
            //         $request->input('companySelect'),
            //         $request->input('entitySelect'),
            //         $request->input('branchSelect'),
            //         $request->input('date_range')
            //     ];

            //     // Ensure the date range is valid
            //         if (empty($dateRange) || count($dateParts = explode(' - ', str_replace(' to ', ' - ', $dateRange))) !== 2) return back()->with('error', 'Invalid or empty date range. Please use the format "dd-mm-yyyy - dd-mm-yyyy".');
                
            //         // Extract start and end dates
            //         [$starting_date, $ending_date] = array_map('trim', $dateParts);
                
            //         try {
            //             // Convert date format to Y-m-d for database comparison
            //             [$startDateCycle, $endDateCycle] = array_map(fn($date) => Carbon::createFromFormat('Y-m-d', $date)->format('Y-m-d'), [$starting_date, $ending_date]);
            //         } catch (\Exception $e) {
            //             return back()->with('error', 'Invalid date format. Please ensure the dates are in "dd-mm-yyyy" format.');
            //         }

            //     // Check if file exists
            //     if (!$request->hasFile('file')) {
            //         return back()->with('error', 'No file selected.');
            //     }

            //     $file = $request->file('file');
            //     $data = Excel::toArray([], $file);
            //     $sheet = $data[0] ?? [];

            //     if (count($sheet) < 2) {
            //         return back()->with('error', 'File must contain header and at least one data row.');
            //     }

            //     // Get uploaded headers (trimmed and filtered non-empty)
            //     $uploadedHeaders = array_values(array_filter(array_map('trim', $sheet[0]), function ($value) {
            //         return $value !== null && $value !== '';
            //     }));

            //     // Fetch expected headers from DB
            //     $contentRegister = ContentRegister::where('page_name', 'unpaid-accumulations')
            //         ->where('is_active', '1')
            //         ->select('header_details')
            //         ->first();

            //     if (!$contentRegister || empty($contentRegister->header_details)) {
            //         return back()->with('error', 'Sample format data not available.');
            //     }

            //     $expectedHeaders = array_keys(json_decode($contentRegister->header_details, true) ?? []);

            //     // Validate header format
            //     $mismatchedColumns = array_diff($uploadedHeaders, $expectedHeaders);
            //     if (!empty($mismatchedColumns)) {
            //         return back()->with('error', 'Invalid header format. Mismatched columns: ' . implode(', ', $mismatchedColumns));
            //     }

            //     // Validate branch prefix from Excel matches DB
            //     $branchPrefixColumnIndex = array_search('BRANCH_CODE', $uploadedHeaders);
            //     $branchPrefixExcel = trim($sheet[1][$branchPrefixColumnIndex] ?? '');
            //     if (empty($branchPrefixExcel)) {
            //         return back()->with('error', 'Branch Prefix value is missing in Excel file.');
            //     }

            //     $validBranchPrefixes = DB::table('company_branch')
            //         ->where('branch_entity_id', $branchId)
            //         ->pluck('branch_prefix')
            //         ->toArray();

            //     if (!in_array($branchPrefixExcel, $validBranchPrefixes)) {
            //         return back()->with('error', 'Branch Code in Excel (' . $branchPrefixExcel . ') does not match for selected branch.');
            //     }

            //     // Fetch employees keyed by employee_id (you should implement getEmployees)
            //     $employees = $this->getEmployees($branchId, $branchPrefixExcel);

            //     // Initialize arrays
            //     $comparisonResults = [];
            //     $notFoundEmployees = [];
            //     $processedEmployeeIds = [];

            // // Step 1: Extract headers — trim and remove empty/null headers
            // $uploadedHeaders = array_values(array_filter(array_map('trim', $sheet[0]), fn($value) => $value !== null && $value !== ''));

            // // Step 2: Remove header row from $sheet
            // unset($sheet[0]);
            // $sheet1 = array_values($sheet); // reindex rows

            // // Step 3: For each data row, **don't filter elements**, only trim each cell to clean whitespace
            // foreach ($sheet1 as &$subArray) {
            //     $subArray = array_map('trim', $subArray);
            // }
            // unset($subArray); // break reference

            // // Step 4: Now combine headers and rows; slice $sheet1 to match header count if necessary
            //  $formattedData = array_map(function($row) use ($uploadedHeaders) {
            //     // Trim to match headers
            //     $row = array_slice($row, 0, count($uploadedHeaders));
            //     $assoc = array_combine($uploadedHeaders, $row);

            //     // Convert Excel date if 'UNPAID_ACCUMULATION_DUE_DATE' exists and is numeric
            //     if (isset($assoc['UNPAID_ACCUMULATION_DUE_DATE']) && is_numeric($assoc['UNPAID_ACCUMULATION_DUE_DATE'])) {
            //         $excelDate = (int)$assoc['UNPAID_ACCUMULATION_DUE_DATE'];
            //         $baseDate = \DateTime::createFromFormat('Y-m-d', '1899-12-30'); // Excel base date
            //         $assoc['UNPAID_ACCUMULATION_DUE_DATE'] = $baseDate->modify("+{$excelDate} days")->format('Y-m-d');
            //     }

            //     return $assoc;
            // }, $sheet1);

            // // Process each row
            //     foreach ($formattedData as $row) {
            //         $employeeId = $row['EMPLOYEE_ID'] ?? null;
            //         $status = 'EmployeeNotFound'; // default status

            //         if ($employeeId) {
            //             if ($employees->has($employeeId)) {
            //                 // Employee found, get employee details
            //                 $employee = $employees->get($employeeId);

            //                 // Add emp_company_job_id to row if needed
            //                 $row['emp_company_job_id'] = $employee->emp_comapny_job_id ?? null;

            //                 $status = 'EmployeeFound';
            //             } else {
            //                 // Employee ID not found in collection
            //                 $status = 'EmployeeNotFound';
            //             }
            //         } else {
            //             // Employee ID is null or missing in Excel row
            //             $status = 'InvalidEmployeeID';
            //         }

            //         $comparisonResults[] = array_merge($row, ['status' => $status]);
            //     }

            //     // Filter matched employees
            //     $matchedResults = array_filter($comparisonResults, fn($result) => $result['status'] === 'EmployeeFound');

            //     // Get branch entity id and name from first employee
            //     $branchEntityId = $employees->first()->company_branch_id ?? null;

            //     foreach ($matchedResults as $r) {
            //         // Remove unwanted keys before saving (like 'status')
            //         $excludedKeys = ['status'];
            //         $empDetailsData = array_diff_key($r, array_flip($excludedKeys));

            //         // Find existing record or create new instance by keys
            //         $record = UnpaidAccumulation::firstOrNew([
            //             'employee_id' => $r['emp_company_job_id'] ?? null,
            //             'unpaid_monthly_start_date' => $starting_date ?? null,
            //             'unpaid_monthly_end_date' => $ending_date ?? null,
            //             'branch_entity_id' => $branchEntityId ?? null,
            //         ]);

            //         // Decode existing unpaid_emp_details JSON or start with empty array
            //         $existingEmpDetails = $record->unpaid_emp_details ? json_decode($record->unpaid_emp_details, true) : [];

            //         // Merge existing details with new data (new keys overwrite old ones)
            //         $mergedEmpDetails = array_merge($existingEmpDetails, $empDetailsData);

            //         // Encode back to JSON and assign to the model
            //         $record->unpaid_emp_details = json_encode($mergedEmpDetails);

            //         // Save the record (insert or update)
            //         $record->save();
            //     }

            //     // Filter unmatched or problematic rows
            //     $filteredResults = array_filter($comparisonResults, fn($r) => in_array($r['status'], ['EmployeeNotFound']));

            //     if (!empty($filteredResults)) {
            //         // Prepare export data
            //         $exportData = array_merge(
            //             [['S.No', 'E_CODE', 'Status']],
            //             array_map(fn($r, $i) => [$i + 1, $r['EMPLOYEE_ID'] ?? 'N/A', $r['status']], array_values($filteredResults), array_keys($filteredResults))
            //         );

            //         // Store export data in session for download/export
            //         session()->put('exportData', $exportData);

            //         return back()->with([
            //             'success' => 'Data successfully inserted for matched employees only.',
            //             'danger' => 'But we found some mismatched employees.'
            //         ]);
            //     }

            //     return back()->with('success', 'Data successfully inserted.');
            // }
    
        private function getEmployees($branchId, $branchPrefix) { 
            return DB::table('emp_company_table as ec')->join('employee_personal_details as ep', 'ec.employee_personal_id', '=', 'ep.emp_per_id')->join('company_branch as cb', 'ec.company_branch_id', '=', 'cb.branch_entity_id')->join('emp_jobs_dept_detail as ej', 'ec.employee_personal_id', '=', 'ej.employee_personal_id')->join('emp_work_location as ewk', 'ec.employee_personal_id', '=', 'ewk.employee_personal_id')->join('states as sta', 'ewk.working_state', '=', 'sta.id')->join('cityes as city', 'ewk.working_city', '=', 'city.id')->leftJoin('department as ed', 'ed.department_id', '=', 'ej.department')->leftJoin('designation as des', 'des.designation_id', '=', 'ej.designation')->where([['ec.company_branch_id', $branchId], ['cb.branch_prefix', $branchPrefix]])->select('ec.emp_comapny_job_id', 'ec.employee_id', 'ec.company_branch_id', 'cb.branch_name', 'ed.department_name', 'sta.state_name', 'city.city_name')->get()->keyBy('employee_id'); 
        }


        public function showunpaidForm(Request $request)
        {
            $data['modelPopFiles'] = [
                'UnpaidAcc.unpaid_accumulation_View_All_pop_up',
            ];

            $query = DB::table('unpaid_accumulations as ua')
                ->join('emp_company_table as ec', 'ua.employee_id', '=', 'ec.emp_comapny_job_id')
                ->join('company_branch as eb', 'ec.company_branch_id', '=', 'eb.branch_entity_id')
                ->join('company_entity as ce', 'eb.company_entity_id', '=', 'ce.company_entity_id')
                ->join('company as c', 'ce.company_id', '=', 'c.company_id')
                ->join('states', 'eb.branch_state_id', '=', 'states.id')
                ->join('emp_jobs_dept_detail as ej', 'ec.employee_personal_id', '=', 'ej.employee_personal_id')
                ->join('employee_personal_details as epd', 'ej.employee_personal_id', '=', 'epd.emp_per_id')
                ->where('ua.is_active', 1)
                ->select(
                    'ua.unpaid_accumulation_id',
                    'ua.unpaid_monthly_start_date',
                    'ua.unpaid_monthly_end_date',
                    'ua.unpaid_emp_details',
                    'ec.employee_id',
                    'eb.branch_entity_id',
                    'c.company_name',
                    'ce.entity_name',
                    'eb.branch_name',
                    DB::raw("CONCAT(
                        IFNULL(epd.first_name, ''), ' ',
                        IFNULL(epd.middle_name, ''), ' ',
                        IFNULL(epd.last_name, '')
                    ) as full_name")
                );

            if ($request->filled('month')) {
                $query->whereRaw("DATE_FORMAT(ua.unpaid_monthly_start_date, '%Y-%m') = ?", [$request->month]);
            }

            if ($request->filled('branch_entity_id')) {
                $query->where('eb.branch_entity_id', $request->branch_entity_id);
            }

            $employees = $query->get();

            $data['employees'] = collect($employees)->map(function ($emp) {
                $emp = (array) $emp;

                $unpaidDetails = [];
                if (!empty($emp['unpaid_emp_details'])) {
                    $decoded = json_decode($emp['unpaid_emp_details'], true);

                    if (!empty($decoded['UNPAID_ACCUMULATION_DUE_DATE'])) {
                        $decoded['UNPAID_ACCUMULATION_DUE_DATE'] = Carbon::parse($decoded['UNPAID_ACCUMULATION_DUE_DATE'])->format('d M Y');
                    }

                    $unpaidDetails = [
                        'UNPAID_ACCUMULATION_BASIC_WAGES' => $decoded['UNPAID_ACCUMULATION_BASIC_WAGES'] ?? null,
                        'UNPAID_ACCUMULATION_FINES' => $decoded['UNPAID_ACCUMULATION_FINES'] ?? null,
                        'UNPAID_ACCUMULATION_DUE_DATE' => $decoded['UNPAID_ACCUMULATION_DUE_DATE'] ?? null,
                    ];
                }

                $emp = array_merge($emp, $unpaidDetails);

                // Trim keys (optional)
                $clean = [];
                foreach ($emp as $key => $value) {
                    $clean[trim($key)] = $value;
                }

                return (object) $clean;
            });

            $data['page'] = "UnpaidAcc.unpaid_accmulation_employee_list";

            return view('admin-main-view')->with($data);
        }


        public function edit(Request $request)
        {
            $id = $request->query('unpaid_accumulation_id');

            $query = UnpaidAccumulation::where('unpaid_accumulations.unpaid_accumulation_id', $id)
                ->join('emp_company_table', 'unpaid_accumulations.employee_id', '=', 'emp_company_table.emp_comapny_job_id')
                ->join('employee_personal_details', 'employee_personal_details.emp_per_id', '=', 'emp_company_table.employee_personal_id')
                ->select(
                    'unpaid_accumulations.*',
                    'emp_company_table.employee_id'
                )
                ->first();

            if ($query) {
                $unpaid = $query->toArray();

                $skipMainFields = [
                    'emp_comapny_job_id',
                    'branch_entity_id',
                    'created_at',
                    'updated_at',
                    'deleted_at',
                    'is_active'
                ];

                foreach ($skipMainFields as $field) {
                    unset($unpaid[$field]);
                }

                // Capture and remove unpaid_accumulation_id to avoid showing it in the form fields
                $unpaidId = $unpaid['unpaid_accumulation_id'] ?? null;
                unset($unpaid['unpaid_accumulation_id']);

                $decodedDetails = json_decode($unpaid['unpaid_emp_details'] ?? '{}', true) ?: [];
                unset($decodedDetails['emp_company_job_id']);
                unset($decodedDetails['EMPLOYEE_ID']);
                unset($unpaid['unpaid_emp_details']);

                $unpaid = array_merge($unpaid, $decodedDetails);

                if (!empty($unpaid['UNPAID_ACCUMULATION_DUE_DATE'])) {
                    try {
                        $unpaid['UNPAID_ACCUMULATION_DUE_DATE'] = \Carbon\Carbon::parse($unpaid['UNPAID_ACCUMULATION_DUE_DATE'])->format('Y-m-d');
                    } catch (\Exception $e) {
                        // ignore
                    }
                }

                $data['unpaidacc'] = $unpaid;
                $data['unpaid_accumulation_id'] = $unpaidId;
                $data['edit'] = true;
            } else {
                $data['unpaidacc'] = null;
                $data['unpaid_accumulation_id'] = null;
                $data['edit'] = false;
            }

            $data['page'] = "UnpaidAcc.unpaid_accmulation_edit";
            return view('admin-main-view')->with($data);
        }


        public function getunpaidEmployeeDetails($unpaid_accumulation_id)
        {
           $unpaid = DB::table('unpaid_accumulations as ua')
                ->join('emp_company_table as ec', 'ua.employee_id', '=', 'ec.emp_comapny_job_id') // <-- fix typo if needed
                ->join('company_branch as eb', 'ec.company_branch_id', '=', 'eb.branch_entity_id')
                ->where('ua.unpaid_accumulation_id', 1)
                ->where('ua.is_active', 1)
                ->select(
                    'ua.*',
                    'ec.employee_id',
                    'eb.branch_name'
                )
                ->first();

            if ($unpaid) {
                return response()->json($unpaid);
            } else {
                return response()->json(['error' => 'Employee details not found.'], 404);
            }
        }


    public function update(Request $request)
    {
        // ✅ Step 1: Validate
        $validated = $request->validate([
            'unpaid_accumulation_id' => 'required|exists:unpaid_accumulations,unpaid_accumulation_id',
            'emp_details' => 'required|array',
        ]);

        $empData = $validated['emp_details'];
        $unpaid_accumulation_id = $validated['unpaid_accumulation_id'];

        // ✅ Step 2: Fetch existing record
        $unpaid = UnpaidAccumulation::find($unpaid_accumulation_id);

        if (!$unpaid) {
            return back()->with('error', "Unpaid record not found for ID: $unpaid_accumulation_id");
        }

        // ✅ Step 3: Fields that should NOT be updated directly
        $readOnlyFields = ['employee_id', 'BRANCH_CODE', 'emp_comapny_job_id'];
        foreach ($readOnlyFields as $field) {
            unset($empData[$field]);
        }

        // ✅ Step 4: Separate normal DB fields and JSON fields
        $fillableFields = (new UnpaidAccumulation())->getFillable();
        $normalFields = Arr::only($empData, $fillableFields);
        $normalFields['updated_at'] = now(); // ⏱️ Force update timestamp

        $jsonFields = Arr::except($empData, array_keys($normalFields)); // rest go into JSON
        // ✅ Step 5: Update normal columns
        if (!empty($normalFields)) {
            $unpaid->fill($normalFields);
        }

        // ✅ Step 6: Update JSON column
        $existingJson = json_decode($unpaid->unpaid_emp_details ?? '{}', true);
        $updatedJson = array_merge($existingJson, $jsonFields);
        $unpaid->unpaid_emp_details = json_encode($updatedJson);

        // ✅ Step 7: Save everything
        $unpaid->save();

        return redirect()->route('unpaid-accumulations-list')
            ->with('success', 'Unpaid accumulation details updated successfully!');
    }

            
            
    public function downloadSampleUnpaidAcc()
    {
        return Excel::download(new UnpaidAccumulationsExport, 'sample_unpaid_acc_format.xlsx');
    }



}
