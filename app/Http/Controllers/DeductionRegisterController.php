<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Models\DeductionRegister;
use Illuminate\Http\Request;
use App\Exports\DeductionAmountSampleExcel;
use Maatwebsite\Excel\Facades\Excel;
use App\Models\ContentRegister;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;
use PhpOffice\PhpSpreadsheet\Shared\Date;
use App\Exports\MismatchedEmployeeExport;
use Illuminate\Support\Facades\Log;


use Illuminate\Support\Facades\Mail;
use ZipArchive;
use App\Models\User;
use App\Exports\UnmatchedEmployeesExport;
use App\Http\Controllers\UploadNotificationController;


class DeductionRegisterController extends Controller
{
    protected $CompanyHierarchyController;

    public function __construct(CompanyHierarchyController $CompanyHierarchyController)
    {
        $this->CompanyHierarchyController = $CompanyHierarchyController;
    }
    
    public function index(Request $request)
    {
        $data['modelPopFiles'] = [
            'DeductionRegister.deduction_reg_uploadFile',
            'DeductionRegister.view_deduction_reg'
        ];

        $data['companies'] = $this->CompanyHierarchyController->getCompanyHierarchy();

        // Build query
        $query = DeductionRegister::with(['company', 'companyEntity', 'branchEntity'])
            ->join('company_branch', 'company_branch.branch_entity_id', '=', 'deduction_registers.branch_id') // Join branch
            ->join('states', 'company_branch.branch_state_id', '=', 'states.id') // Join states
            ->join('emp_company_table', 'emp_company_table.employee_personal_id', '=', 'deduction_registers.employee_personal_id') // Join emp_company_table
            ->join('employee_personal_details', 'employee_personal_details.emp_per_id', '=', 'emp_company_table.employee_personal_id') // Join employee_personal_details
            ->where('deduction_registers.is_active', 1) // Only active records
            ->select(
                'deduction_registers.*',
                'employee_personal_details.first_name',
                'employee_personal_details.middle_name',
                'employee_personal_details.last_name',
                'emp_company_table.employee_id',
                'states.state_name',
                'company_branch.branch_prefix',
                'company_branch.branch_name'
            );

        // Apply branch filter if provided
        if ($request->filled('branch')) {
            $query->where('deduction_registers.branch_id', $request->get('branch'));
        }

        // Fetch data
        $data['deduction'] = $query->get();

        // View data
        $data['page'] = "DeductionRegister.deduction_reg_list";
        return view('admin-main-view')->with($data);
    }

    public function create(Request $request)
    {
        $data['companies'] = $this->CompanyHierarchyController->getCompanyHierarchy();

        $ded_reg_id = $request->query('ded_reg_id');
        if ($ded_reg_id) {

            $query = DeductionRegister::query()
            ->join('emp_company_table as ec', 'ec.employee_personal_id', '=', 'deduction_registers.employee_personal_id')
            ->join('company_branch as cb', 'cb.branch_entity_id', '=', 'ec.company_branch_id')
            ->join('employee_personal_details as ep', 'ep.emp_per_id', '=', 'ec.employee_personal_id')
            ->where('deduction_registers.ded_reg_id', $ded_reg_id)
            ->where('deduction_registers.is_active', 1)
            ->select(
                'deduction_registers.*',

                // Company hierarchy (FROM emp_company_table)
                'ec.company_id',
                'ec.company_entity_id',
                'ec.company_branch_id as branch_entity_id',
                'ep.emp_per_id as employee_id',


                // Branch
                'cb.branch_prefix as branch_code',
                'cb.branch_prefix',
                // Employee
                'ec.employee_id',
                'ep.first_name',
                'ep.middle_name',
                'ep.last_name'
            );

            $data['deduction'] = $query->first();
            $data['edit'] = true; 
        } else {

            $data['edit'] = false; 

        }
//dd($data['deduction']);
        $data['page'] = "DeductionRegister.add_deduction_reg";
        return view('admin-main-view')->with($data);
    }

     public function storeOrUpdate(Request $request, $ded_reg_id = null)
    {
        // Merge inputs for DB columns
        $request->merge([
            'branch_id' => $request->input('branch'), 
            'employee_personal_id' => $request->input('employee_id'),
        ]);

        // Validation
        $validated = $request->validate([
            'branch_id' => 'required|integer',
            'employee_personal_id' => 'required|integer',
            'wage_start_date' => 'required|date',
            'wage_end_date' => 'required|date|after_or_equal:wage_start_date',
            'wages_payable' => 'required|numeric|min:0',
            'amount_deducted' => 'nullable|numeric|min:0',
            'fault_for_which_deduction_made' => 'nullable|string|max:255',
            'date_of_deduction' => 'nullable|date',
            'emp_cause' => 'nullable|string',
            'amount_deduction_utilized_purpose' => 'nullable|string',
            'date_of_utilization' => 'nullable|date',
            'balance_employer' => 'nullable|numeric|min:0',
            'acts_approved' => 'nullable|string',
            'remarks' => 'nullable|string',
        ]);

        // Check if a record already exists for the same employee and wage period
        $existingRecord = DeductionRegister::where('employee_personal_id', $validated['employee_personal_id'])
            ->where('wage_start_date', $validated['wage_start_date'])
            ->where('wage_end_date', $validated['wage_end_date'])
            ->first();

        if ($existingRecord) {
            // Update existing record instead of creating a new one
            $existingRecord->update($validated);
            $message = 'Deduction Register updated successfully!';
        } else {
            if ($ded_reg_id) {
                // Update by ID if provided
                $record = DeductionRegister::findOrFail($ded_reg_id);
                $record->update($validated);
                $message = 'Deduction Register updated successfully!';
            } else {
                // Create new record
                DeductionRegister::create($validated);
                $message = 'Deduction Register details added successfully!';
            }
        }

        return redirect()->route('deduction-reg.index')->with('success', $message);
    }


      public function getDeductionDetails(Request $request)
        {
            $ded_reg_id = $request->query('ded_reg_id');

           $deduction = DeductionRegister::with('branchEntity')
            ->join('emp_company_table as ec', 'ec.employee_personal_id', '=', 'deduction_registers.employee_personal_id')
            ->join('employee_personal_details as ep', 'ep.emp_per_id', '=', 'ec.employee_personal_id')
            ->where('deduction_registers.ded_reg_id', $ded_reg_id)
            ->where('deduction_registers.is_active', 1)
            ->select(
                'deduction_registers.*',
                'ep.first_name',
                'ep.middle_name',
                'ep.last_name',
                'ec.employee_id'
            )
            ->first();

        // Assign branch entity so it comes in JSON
        $deduction->branch_entity = $deduction->branchEntity;

        return response()->json($deduction);

        }

    public function downloadDeductionAmountSample()
    {
        return Excel::download(new DeductionAmountSampleExcel, 'sample_deduction_registers_format.xlsx');
    }



    public function uploadDeductionFile(Request $request)
    {
        $request->validate([
            'file' => 'required|mimes:csv,xlsx,xls|max:2048',
            'companySelect' => 'required',
            'entitySelect' => 'required',
            'branchSelect' => 'required',
        ]);
    
        $companyId = $request->input('companySelect');
        $entityId = $request->input('entitySelect');
        $branchId = $request->input('branchSelect');
    
        if (!$request->hasFile('file')) {
            return back()->with('error', 'No file selected.');
        }
    
        $file = $request->file('file');
        $fileName = $file->getClientOriginalName();
        $filePath = $file->storeAs('uploads', $fileName, 'public');
        $fullPath = storage_path('app/public/uploads/' . $fileName);
    
        $rows = Excel::toArray([], $file);
        $sheet = $rows[0] ?? [];
    
        if (count($sheet) < 2) {
            return back()->with('error', 'The file must contain a header row and at least one data row.');
        }
    
        $headers = array_filter(array_map('trim', $sheet[0]), function ($header) {
            return $header !== '';
        });
    
        $contentRegister = ContentRegister::select('header_details')
            ->where('page_name', 'deduction-amount')
            ->where('is_active', 1)
            ->first();
    
        if (!$contentRegister) {
            return back()->withErrors(['error' => 'Content register not found or inactive.']);
        }
    
        $databaseHeaders = array_keys(json_decode($contentRegister->header_details, true) ?? []);
        if (array_diff($databaseHeaders, $headers) || array_diff($headers, $databaseHeaders)) {
            return back()->withErrors(['error' => 'Excel headers do not match expected format.']);
        }
    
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
        ->select('ec.employee_personal_id', 'ec.employee_id', 'ec.company_branch_id', 'cb.branch_name')
        ->get()
        ->keyBy('employee_id');

 
            if ($employees->isEmpty()) {
                return back()->with('error', 'No employees found for this branch.');
            }
    
            $processedEmployeeIds = [];
            $duplicateEmployeeIds = [];
            $notFoundEmployees = [];
            $comparisonResults = [];
    
            $formattedData = [];
            foreach (array_slice($sheet, 1) as $row) {
                $row = array_map(function ($value) {
                    return trim((string) $value);
                }, array_slice($row, 0, count($headers)));
                if (!array_filter($row)) continue; // Skip empty row
                $formattedData[] = array_combine($headers, $row);
            }
    
            foreach ($formattedData as $rowData) {
                $employeeId = $rowData['EMPLOYEE_ID'] ?? null;
                if ($employeeId) {
                    if (in_array($employeeId, $processedEmployeeIds)) {
                        $duplicateEmployeeIds[] = $employeeId;
                        continue;
                    }
                    $processedEmployeeIds[] = $employeeId;
                }
    
                if ($employeeId && isset($employees[$employeeId])) {
                    $employee = $employees[$employeeId];
                    $employee_personal_id = $employee->employee_personal_id;

                    $status = 'EmployeeFound';
                    $comparisonResults[] = array_merge($rowData, ['employee_personal_id' => $employee_personal_id, 'status' => $status]);
                } else {
                    $comparisonResults[] = array_merge($rowData, ['status' => 'EmployeeNotFound']);
                    $notFoundEmployees[] = $employeeId ?? 'Unknown';
                }
            }


    
            if (!empty($duplicateEmployeeIds) || !empty($notFoundEmployees)) {
                $combinedResults = array_merge(
                    array_map(fn($id) => ['EMPLOYEE_ID' => $id, 'status' => 'Duplicate'], $duplicateEmployeeIds),
                    array_map(fn($id) => ['EMPLOYEE_ID' => $id, 'status' => 'EmployeeNotFound'], $notFoundEmployees)
                );
    
                session()->flash('error', 'Duplicate or missing employees found.');
                return Excel::download(new MismatchedEmployeeExport($combinedResults), 'mismatched_employees.xlsx');
            }
    
            foreach ($formattedData as $rowData) {
                $employeeId = $rowData['EMPLOYEE_ID'] ?? null;
    
                if (!$employeeId || !isset($employees[$employeeId])) {
                    continue;
                }
                $deduction_registers_details = [
                    'employee_id' => $employee_personal_id,
                    'company_id' => $companyId,
                    'company_entity_id' => $entityId,
                    'branch_entity_id' => $branchId,
                    'branch_code' => $rowData['BRANCH_CODE'],
                    'deduction_registers_paid' => $rowData['ADVANCE_AMOUNT'],
                    'deduction_purpose' => $rowData['ADVANCE_PURPOSE'],
                    'no_of_deduction_installment' => $rowData['NO_OF_INSTALLMENT'],
                    'postponements_granted' => $rowData['POSTPONEMENT_GRANTED'],
                    'remarks' => $rowData['REMARKS'],
                ];
    
                if (!empty($rowData['ADVANCE_MONTH'])) {
                    if (is_numeric($rowData['ADVANCE_MONTH'])) {
                        $deduction_registers_details['month'] = Date::excelToDateTimeObject($rowData['ADVANCE_MONTH'])->format('Y-m');
                    } else {
                        try {
                            $deduction_registers_details['month'] = Carbon::parse($rowData['ADVANCE_MONTH'])->format('Y-m');
                        } catch (\Exception $e) {
                            $deduction_registers_details['month'] = null;
                        }
                    }
                } else {
                    $deduction_registers_details['month'] = null;
                }
    
                $dateFields = [
                    'ADVANCE_AMOUNT_PAID_DATE' => 'deduction_registers_date',
                    'POSTPONEMENT_DATE' => 'postponements_deduction_date',
                    'DATE_OF_TOTAL_AMOUNT_PAID' => 'date_of_total_amount_repaid',
                ];

                foreach ($dateFields as $excelKey => $dbColumn) {
                    if (!empty($rowData[$excelKey])) {
                        if (is_numeric($rowData[$excelKey])) {
                            $deduction_registers_details[$dbColumn] = Date::excelToDateTimeObject($rowData[$excelKey])->format('Y-m-d');
                        } else {
                            try {
                                $deduction_registers_details[$dbColumn] = Carbon::parse($rowData[$excelKey])->format('Y-m-d');
                            } catch (\Exception $e) {
                                $deduction_registers_details[$dbColumn] = null;
                            }
                        }
                    } else {
                        $deduction_registers_details[$dbColumn] = null;
                    }
                }

    
                DB::table('deduction_registers')->insert($deduction_registers_details);
            }
            
    
            return redirect()->back()->with('success', 'File uploaded and processed successfully.');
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

            $companyId = $request->input('companySelect');
            $entityId = $request->input('entitySelect');
            $branchId = $request->input('branchSelect');

            $file = $request->input('file');

            $headers = array_filter(array_map('trim', $file[0]), function ($header) {
                return $header !== '';
            });

            $contentRegister = ContentRegister::select('header_details')
                ->where('page_name', 'deduction-amount')
                ->where('is_active', 1)
                ->first();

            if (!$contentRegister) {
                return back()->withErrors(['error' => 'Content register not found or inactive.']);
            }

            $databaseHeaders = array_keys(json_decode($contentRegister->header_details, true) ?? []);
            if (array_diff($databaseHeaders, $headers) || array_diff($headers, $databaseHeaders)) {
                return back()->withErrors(['error' => 'Excel headers do not match expected format.']);
            }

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
                ->select('ec.employee_personal_id', 'ec.employee_id', 'ec.company_branch_id', 'cb.branch_name')
                ->get()
                ->keyBy('employee_id');

            if ($employees->isEmpty()) {
                return back()->with('error', 'No employees found for this branch.');
            }

            $processedEmployeeIds = [];
            $duplicateEmployeeIds = [];
            $notFoundEmployees = [];
            $comparisonResults = [];

            $insertCount = 0;
            $updateCount = 0;

            $formattedData = [];
            foreach (array_slice($file, 1) as $row) {
                $row = array_map(function ($value) {
                    return trim((string)$value);
                }, array_slice($row, 0, count($headers)));
                if (!array_filter($row)) continue;
                $formattedData[] = array_combine($headers, $row);
            }

            foreach ($formattedData as $rowData) {
                $employeeId = $rowData['EMPLOYEE_ID'] ?? null;

                if ($employeeId) {
                    if (in_array($employeeId, $processedEmployeeIds)) {
                        $duplicateEmployeeIds[] = $employeeId;
                        $comparisonResults[] = array_merge($rowData, ['status' => 'DuplicateEmployeeFound']);
                        continue;
                    }

                    $processedEmployeeIds[] = $employeeId;

                    if (isset($employees[$employeeId])) {
                        $employee = $employees[$employeeId];
                        $comparisonResults[] = array_merge($rowData, [
                            'employee_personal_id' => $employee->employee_personal_id,
                            'status' => 'EmployeeFound'
                        ]);
                    } else {
                        $notFoundEmployees[] = $employeeId;
                        $comparisonResults[] = array_merge($rowData, ['status' => 'EmployeeNotFound']);
                    }
                } else {
                    $comparisonResults[] = array_merge($rowData, ['status' => 'MissingEmployeeID']);
                }
            }

            // dd($comparisonResults); // Uncomment for debugging

            $matchedResults = array_filter($comparisonResults, fn($r) => $r['status'] === 'EmployeeFound');

            foreach ($matchedResults as $rowData) {
                $employeeId = $rowData['EMPLOYEE_ID'] ?? null;

                if (!$employeeId || !isset($employees[$employeeId])) {
                    continue;
                }

                $employee = $employees[$employeeId]; // Get employee object

                $deduction_registers_details = [
                    'employee_id' => $employee->employee_personal_id, // <- Fixed: you were using $employee_personal_id which was undefined
                    'company_id' => $companyId,
                    'company_entity_id' => $entityId,
                    'branch_entity_id' => $branchId,
                    'branch_code' => $rowData['BRANCH_CODE'],
                    'deduction_registers_paid' => $rowData['ADVANCE_AMOUNT'],
                    'deduction_purpose' => $rowData['ADVANCE_PURPOSE'],
                    'no_of_deduction_installment' => $rowData['NO_OF_INSTALLMENT'],
                    'postponements_granted' => $rowData['POSTPONEMENT_GRANTED'],
                    'remarks' => $rowData['REMARKS'],
                ];

                if (!empty($rowData['ADVANCE_MONTH'])) {
                    if (is_numeric($rowData['ADVANCE_MONTH'])) {
                        $deduction_registers_details['month'] = Date::excelToDateTimeObject($rowData['ADVANCE_MONTH'])->format('Y-m');
                    } else {
                        try {
                            $deduction_registers_details['month'] = Carbon::parse($rowData['ADVANCE_MONTH'])->format('Y-m');
                        } catch (\Exception $e) {
                            $deduction_registers_details['month'] = null;
                        }
                    }
                } else {
                    $deduction_registers_details['month'] = null;
                }

                $dateFields = [
                    'ADVANCE_AMOUNT_PAID_DATE' => 'deduction_registers_date',
                    'POSTPONEMENT_DATE' => 'postponements_deduction_date',
                    'DATE_OF_TOTAL_AMOUNT_PAID' => 'date_of_total_amount_repaid',
                ];

                foreach ($dateFields as $excelKey => $dbColumn) {
                    if (!empty($rowData[$excelKey])) {
                        if (is_numeric($rowData[$excelKey])) {
                            $deduction_registers_details[$dbColumn] = Date::excelToDateTimeObject($rowData[$excelKey])->format('Y-m-d');
                        } else {
                            try {
                                $deduction_registers_details[$dbColumn] = Carbon::parse($rowData[$excelKey])->format('Y-m-d');
                            } catch (\Exception $e) {
                                $deduction_registers_details[$dbColumn] = null;
                            }
                        }
                    } else {
                        $deduction_registers_details[$dbColumn] = null;
                    }
                }

                $affected = DB::table('deduction_registers')->updateOrInsert($deduction_registers_details);
                if ($affected) {
                    $insertCount++;
                } else {
                    $updateCount++;
                }
            }


              $notification = new UploadNotificationController();
            $notification->sendNotificationWithReport($comparisonResults, $insertCount, $updateCount, $userId, "Deduction Register", $companyId, $entityId, $branchId);
        }

            
        public function destroy(Request $request, $ded_reg_id)
        {
            try {
                $deduction = DeductionRegister::findOrFail($ded_reg_id);

                if ($deduction->is_active == 0) {
                    $message = 'The Deduction is already inactive.';
                    return $request->ajax()
                        ? response()->json(['success' => $message])
                        : redirect()->route('deduction-reg.index')->with('success', $message);
                }

                $deduction->is_active = 0;
                $deduction->save();

                $message = 'The Deduction Amount record has been deactivated successfully.';
                return $request->ajax()
                    ? response()->json(['success' => $message])
                    : redirect()->route('deduction-reg.index')->with('success', $message);

            } catch (\Illuminate\Database\Eloquent\ModelNotFoundException $e) {
                $message = 'Deduction Amount record not found.';
                return $request->ajax()
                    ? response()->json(['error' => $message], 404)
                    : redirect()->route('deduction-reg.index')->with('error', $message);
            } catch (\Exception $e) {
                $message = 'An unexpected error occurred: ' . $e->getMessage();
                return $request->ajax()
                    ? response()->json(['error' => $message], 500)
                    : redirect()->route('deduction-reg.index')->with('error', $message);
            }
        }


}
