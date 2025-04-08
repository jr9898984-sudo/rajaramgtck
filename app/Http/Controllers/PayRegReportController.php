<?php


namespace App\Http\Controllers;

use Illuminate\Http\Request;

use App\Http\Controllers\Controller;
use App\Models\PayRegister;
use App\Models\SubPayRegister;
use App\Models\AttendanceRegister;
use App\Models\ContentRegister;
use Carbon\Carbon;
use DateTime;
use Maatwebsite\Excel\Facades\Excel;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;


class PayRegReportController extends Controller
{
        
    public function processUpload(Request $request)
    {
        // Step 1: Validate the incoming file upload request
        $this->validateUploadRequest($request);
    
        // Step 2: Process the uploaded file and format the data
        $formattedData = $this->handleFileProcessing($request);
            if (!empty($formattedData['error'])) {
                return back()->with('error', $formattedData['error']);
            }

            if (empty($formattedData['data'])) {
                return back()->with('error', 'Uploaded file is empty or invalid.');
            }


        // Step 3: Retrieve employees associated with the branch
        $employees = $this->getEmployeesByBranch($request); // This returns a Collection of employees
    
        // Step 4: Compare the formatted data with existing employees
        $comparisonResults = $this->compareEmployees($formattedData['data'], $employees);

        // Separate matched employees based on status
        $matchedResults = array_filter($comparisonResults, fn($result) => $result['status'] === 'EmployeeFound');
    

        // Step 5: Check if the payReg can be uploaded based on the comparison
        $payCheck = $this->isPayregUploadAllowed($formattedData, $employees, $matchedResults);
        if (!empty($payCheck['error'])) {
            return back()->with('error', $payCheck['error']);
        }
        $validEmployees = collect($payCheck['data'])->where('checkedstatus', 2);

        if ($validEmployees->isNotEmpty()) {
            $branchEntityId = $employees->first()->company_branch_id ?? null;
            $startingDate   = $formattedData['start_date'] ?? null;
            $endingDate     = $formattedData['end_date'] ?? null;
            $timestamp      = now();
        
            $subPayRegRecords = [];
        
            foreach ($validEmployees as $emp) {
                $employeeId = $emp['emp_company_job_id'] ?? null;
        
                // Clean employee data for PayRegister JSON
                $empData = $emp;
                unset(
                    $empData['checkedstatus'], $empData['status'], $empData['emp_company_job_id'],
                    $empData['BASIC'], $empData['H_R_A'], $empData['ESI'], $empData['PF'],
                    $empData['PT'], $empData['SAL_ADV'], $empData['NET_PAYABLE']
                );
        
                // Insert into PayRegister
                $payRegister = PayRegister::create([
                    'employee_id'        => $employeeId,
                    'emp_details'        => json_encode($empData, JSON_THROW_ON_ERROR),
                    'monthly_start_date' => $startingDate,
                    'monthly_end_date'   => $endingDate,
                    'branch_entity_id'   => $branchEntityId,
                    'created_at'         => $timestamp,
                    'updated_at'         => $timestamp,
                ]);
        
                if (!$payRegister) {
                    return back()->with('error', "Failed to insert PayRegister for employee ID: $employeeId");
                }
        
                // Prepare SubPayRegister entry
                $subPayRegRecords[] = [
                    'employee_id'      => $employeeId,
                    'pay_reg_id'       => $payRegister->pay_reg_id,
                    'basic'            => $emp['BASIC'] ?? null,
                    'hra'              => $emp['H_R_A'] ?? null,
                    'esi'              => $emp['ESI'] ?? null,
                    'pf'               => $emp['PF'] ?? null,
                    'pt'               => $emp['PT'] ?? null,
                    'salary_advance'   => $emp['SAL_ADV'] ?? null,
                    'net_payable'      => $emp['NET_PAYABLE'] ?? null,
                    'branch_entity_id' => $branchEntityId,
                    'created_at'       => $timestamp,
                    'updated_at'       => $timestamp,
                ];
            }
        
            // Bulk insert SubPayRegister records
            $subInserted = SubPayRegister::insert($subPayRegRecords);
        
            if (!$subInserted) {
                return back()->with('error', 'Failed to insert SubPayRegister records.');
            }
        
        }
        

        // Step 6 & 7: Export employees with checkedstatus == 1 (already have payReg) and handle unmatched records
        $employeesWithAttendance = collect($payCheck['data'])->where('checkedstatus', 1);
        $filteredResults = array_filter($comparisonResults, fn($r) => in_array($r['status'], ['DuplicateEmployeeFound', 'EmployeeNotFound', 'MissingEmployee']));
    
        if ($employeesWithAttendance->isNotEmpty() || !empty($filteredResults)) {
            // Prepare export data
            $exportData = [['S.No', 'EMPLOYEE_ID', 'Status']]; // Header row
    
            // Add already uploaded employees
            foreach ($employeesWithAttendance as $index => $emp) {
                $exportData[] = [$index + 1, $emp['EMPLOYEE_ID'] ?? 'N/A', 'Already has PayReg'];
            }
    
            // Add unmatched records
            foreach ($filteredResults as $index => $r) {
                $exportData[] = [count($exportData), $r['EMPLOYEE_ID'] ?? 'N/A', $r['status']];
            }
    
            // Store export data in session
            session()->put('exportData', $exportData);
    
            // Return response with success and warnings
            return back()->with([
                'success' => 'Data successfully inserted for matched employees only.',
                'danger'  => 'Some employees already have PayReg, and others are unmatched or duplicate. Please review the export data.'
            ]);
        }
    
        // Step 8: If all records are successfully matched, confirm the upload
        return back()->with('success', 'Pay Reg data successfully uploaded for all matched employees.');
    }
    
    
    
    
        private function validateUploadRequest(Request $request)
        {
            $request->validate([
                'file' => 'required|mimes:csv,xlsx,xls|max:2048',
                'companySelect' => 'required',
                'entitySelect' => 'required',
                'branchSelect' => 'required',
                'date_range' => [
                    'required',
                    function ($attribute, $value, $fail) {
                        if (count(explode(' - ', str_replace(' to ', ' - ', $value))) !== 2) {
                            $fail('Invalid date range format. Use "dd-mm-yyyy - dd-mm-yyyy".');
                        }
                    }
                ]
            ]);
        }
        
        /**
         * Handles file processing, validation, and comparison.
         */
         
         private function handleFileProcessing(Request $request)
         {
             $file = $request->file('file');
         
             // Read the uploaded Excel file
             $uploadsheet = Excel::toArray([], $file)[0] ?? [];
         
             if (empty($uploadsheet)) {
                 return back()->with('error', 'Uploaded file is empty');
             }
         
             // Parse selected date range
             [$selectedstartDate, $selectedendDate] = explode(' - ', str_replace(' to ', ' - ', $request->date_range));
             $selectedstartDate = Carbon::parse($selectedstartDate)->format('Y-m-d');
             $selectedendDate = Carbon::parse($selectedendDate)->format('Y-m-d');
             
         
             // Fetch required headers from ContentRegister
             $contentRegister = ContentRegister::where('page_name', 'pay-register')
                 ->where('is_active', '1')
                 ->value('header_details');
         
             if (!$contentRegister) {
                 return ['error' => 'No active payReg register found'];
             }
         
             // Decode headers and filter required ones
             $requiredHeaders = array_keys(
                 collect(json_decode($contentRegister, true))
                     ->filter(fn($v) => $v === 'required')
                     ->all()
             );
         
             if (empty($requiredHeaders)) {
                 return ['error' => 'No required headers found in the register'];
             }
         
             // Extract headers from the uploaded file
             $uploadedHeaders = array_map('trim', $uploadsheet[0] ?? []);
             $missingHeaders = array_diff($requiredHeaders, $uploadedHeaders);
         
             if ($missingHeaders) {
                 return ['error' => 'Missing required headers: ' . implode(', ', $missingHeaders)];
             }
         
             // Process the data (excluding header row)
             $processedData = array_map(
                 fn($row) => array_combine($uploadedHeaders, $row),
                 array_slice($uploadsheet, 1)
             );
         
             return [
                 'start_date' => $selectedstartDate,
                 'end_date'   => $selectedendDate,
                 'data'       => $processedData
             ];
         }
         
        private function getEmployeesByBranch($request)
        {
            $employees = DB::table('emp_company_table as ec')
                ->join('employee_personal_details as ep', 'ec.employee_personal_id', '=', 'ep.emp_per_id')
                ->join('company_branch as cb', 'ec.company_branch_id', '=', 'cb.branch_entity_id')
                ->join('emp_jobs_dept_detail as ej', 'ec.employee_personal_id', '=', 'ej.employee_personal_id')
                ->join('emp_work_location as ewk', 'ec.employee_personal_id', '=', 'ewk.employee_personal_id')
                ->leftJoin('states as sta', 'ewk.working_state', '=', 'sta.id')
                ->leftJoin('cityes as city', 'ewk.working_city', '=', 'city.id')
                ->leftJoin('department as ed', 'ed.department_id', '=', 'ej.department')
                ->leftJoin('designation as des', 'des.designation_id', '=', 'ej.designation')
                ->where([
                    ['ec.company_id', $request->input('companySelect')],
                    ['ec.company_entity_id', $request->input('entitySelect')],
                    ['ec.company_branch_id', $request->input('branchSelect')],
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
        
            return $employees;
        }
        
        private function compareEmployees(array $uploadedData, $employees)
    {
        $comparisonResults = [];
        $processedEmployeeIds = [];
    
        foreach ($uploadedData as $row) {
            $employeeId = $row['EMPLOYEE_ID'] ?? null;
            $status = 'EmployeeNotFound';
    
            // Handle duplicates
            if ($employeeId) {
                if (in_array($employeeId, $processedEmployeeIds)) {
                    $comparisonResults[] = array_merge($row, ['status' => 'DuplicateEmployeeFound']);
                    continue;  // Skip further processing for this row
                }
                $processedEmployeeIds[] = $employeeId;
            }
    
            // Find employee in the collection
            $employee = $employees->firstWhere('employee_id', $employeeId);
            if ($employee) {
                $status = 'EmployeeFound';
                $comparisonResults[] = array_merge(
                    $row,
                    [
                        'emp_company_job_id' => $employee->emp_comapny_job_id,
                        'status' => $status
                    ]
                );
            } else {
                $comparisonResults[] = array_merge($row, ['status' => $status]);
            }
        }
    
        return $comparisonResults;
    }
    
    
    
    private function isPayregUploadAllowed(array $formattedData, $employees, $matchedResults)
    {
        if (empty($formattedData['start_date']) || empty($formattedData['end_date'])) {
            return ['status' => false, 'message' => 'Missing required data.'];
        }
    
        // Extract employee IDs from matched results
        $employeeIds = collect($matchedResults)->pluck('emp_company_job_id');
    
        // Check if attendance records exist for the given dates
        $AttCheckingEmployeesPresent = AttendanceRegister::whereIn('monthly_start_date', [$formattedData['start_date'], $formattedData['end_date']])->exists();
        if ($AttCheckingEmployeesPresent) {
            // Find conflicting employees in PayRegister
            $conflictingEmployees = PayRegister::whereIn('employee_id', $employeeIds)
                ->where(function ($query) use ($formattedData) {
                    $query->whereBetween('monthly_start_date', [$formattedData['start_date'], $formattedData['end_date']])
                          ->orWhereBetween('monthly_end_date', [$formattedData['start_date'], $formattedData['end_date']])
                          ->orWhere(function ($query) use ($formattedData) {
                              $query->where('monthly_start_date', '<=', $formattedData['start_date'])
                                    ->where('monthly_end_date', '>=', $formattedData['end_date']);
                          })
                          ->orWhere(function ($query) use ($formattedData) {
                              $query->where('monthly_start_date', '>=', $formattedData['start_date'])
                                    ->where('monthly_end_date', '<=', $formattedData['end_date']);
                          });
                })
                ->pluck('employee_id');
    
            // Update matched results with check status
            $updatedMatchedResults = collect($matchedResults)->map(function ($item) use ($conflictingEmployees) {
                return array_merge($item, [
                    'checkedstatus' => in_array($item['emp_company_job_id'], $conflictingEmployees->toArray()) ? 1 : 2
                ]);
            });
    
            return [
                'message' => "PayReg check completed.",
                'data' => $updatedMatchedResults->toArray() // Return full matchedResults with status field
            ];
        } else {
            return [
                'error' => "Attendance data is not uploaded for the selected dates ({$formattedData['start_date']} to {$formattedData['end_date']})."
            ];
        }
    }
}
    
