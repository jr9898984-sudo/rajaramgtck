<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Models\DeductionRegister;
use Illuminate\Http\Request;
use App\Exports\DeductionRegisterExport;
use Maatwebsite\Excel\Facades\Excel;
use App\Models\ContentRegister;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;
use PhpOffice\PhpSpreadsheet\Shared\Date;
use App\Exports\MismatchedEmployeeExport;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Schema;


use Illuminate\Support\Facades\Mail;
use ZipArchive;
use App\Models\User;
use App\Exports\UnmatchedEmployeesExport;
use App\Http\Controllers\UploadNotificationController;






use App\Models\StateWiseAllForms;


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
                'ec.company_branch_id as branch',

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
            // Map UI fields → DB fields
            $request->merge([
                'branch_id'            => $request->branch,
                'employee_personal_id' => $request->employee_id, 
            ]);

            // Validation
            $validated = $request->validate([
                'branch_id'       => 'required|integer',
                'employee_id'     => 'required|integer',
                'wage_start_date' => 'required|date',
                'wage_end_date'   => 'required|date|after_or_equal:wage_start_date',
                'wages_payable'   => 'nullable|numeric|min:0',

                // Deduction
                'amount_deducted'                   => 'nullable|numeric|min:0',
                'fault_for_which_deduction_made'     => 'nullable|string|max:255',
                'date_of_deduction'                 => 'nullable|date',
                'emp_cause'                         => 'nullable|string',
                'amount_deduction_utilized_purpose' => 'nullable|string',
                'date_of_utilization'               => 'nullable|date',
                'balance_employer'                  => 'nullable|numeric|min:0',
                'acts_approved'                     => 'nullable|string',
                'remarks'                           => 'nullable|string',

                // Bonus & Tax
                'bonus_exgratia_amount' => 'nullable|numeric|min:0',
                'other_bonus_paid'      => 'nullable|numeric|min:0',
                'total_bonus_paid'      => 'nullable|numeric|min:0',
                'bonus_paid_date'       => 'nullable|date',
                'bonus_advance_amount'  => 'nullable|numeric|min:0',
                'bonus_advance_date'    => 'nullable|date',
                'income_tax_deducted'   => 'nullable|numeric|min:0',
            ]);

            // Map employee_id → DB field
            $validated['employee_personal_id'] = $validated['employee_id'];
            unset($validated['employee_id']);

            // SAFE DEFAULTS (force 0 if null)
            $validated['amount_deducted']       = $validated['amount_deducted'] ?? 0;
            $validated['balance_employer']      = $validated['balance_employer'] ?? 0;
            $validated['bonus_exgratia_amount'] = $validated['bonus_exgratia_amount'] ?? 0;
            $validated['other_bonus_paid']      = $validated['other_bonus_paid'] ?? 0;
            $validated['bonus_advance_amount']  = $validated['bonus_advance_amount'] ?? 0;
            $validated['income_tax_deducted']   = $validated['income_tax_deducted'] ?? 0;
            $validated['wages_payable']         = $validated['wages_payable'] ?? 0;

            // Auto-calculate total bonus
            $validated['total_bonus_paid'] =
                ($validated['bonus_exgratia_amount'] ?? 0) +
                ($validated['other_bonus_paid'] ?? 0);

            // Check duplicate
            $existingRecord = DeductionRegister::where('employee_personal_id', $validated['employee_personal_id'])
                ->where('wage_start_date', $validated['wage_start_date'])
                ->where('wage_end_date', $validated['wage_end_date'])
                ->first();
            if ($existingRecord) {
                $existingRecord->update($validated);
                $message = 'Deduction & Bonus updated successfully!';
            } else {
                if ($ded_reg_id) {

                    DeductionRegister::findOrFail($ded_reg_id)->update($validated);
                    $message = 'Deduction & Bonus updated successfully!';
                } else {

                    DeductionRegister::create($validated);
                    $message = 'Deduction & Bonus added successfully!';
                }
            }

            return redirect()
                ->route('deduction-reg.index')
                ->with('success', $message);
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

        public function downloadDeductionSample()
        {
            return Excel::download(new DeductionRegisterExport, 'sample_deduction_registers_format.xlsx');
        }

        



            private function convertExcelDates(array $row): array
            {
                foreach ($row as $key => &$value) {
                    if (is_numeric($value) && str_contains(strtolower($key), 'date')) {
                        try {
                            $value = Date::excelToDateTimeObject($value)->format('Y-m-d');
                        } catch (\Exception $e) {}
                    }
                }
                return $row;
            }

            public function processUpload($filePath, $formData, $userId)
            {
                $path = public_path('storage/new_common_uploads/' . basename($filePath));
                abort_unless(file_exists($path), 404, 'File not found');

                $excel = collect(Excel::toArray([], $path))->flatten(1)->toArray();
                $headers = array_filter(array_map('trim', $excel[0]));

                $dbHeaders = array_keys(json_decode(
                    ContentRegister::where('page_name', 'deduction-register')
                        ->where('is_active', 1)
                        ->value('header_details'),
                    true
                ));

                if (array_diff($headers, $dbHeaders) || array_diff($dbHeaders, $headers)) {
                    return back()->withErrors(['error' => 'Excel header mismatch']);
                }

               $employees = DB::table('emp_company_table')
                            ->where([
                                'company_id'        => $formData['companySelect'],
                                'company_entity_id' => $formData['entitySelect'],
                                'company_branch_id' => $formData['branchSelect'],
                            ])
                            ->select('employee_id', 'employee_personal_id', 'company_branch_id')
                            ->get()
                            ->keyBy('employee_id');


                if ($employees->isEmpty()) {
                    return back()->with('error', 'No employees found');
                }

                $rows = collect($excel)->slice(1)->map(function ($row) use ($headers) {
                    $row = array_slice($row, 0, count($headers));
                    return array_combine($headers, array_map('trim', $row));
                })->filter(fn ($r) => array_filter($r));

                $processed = [];
                $comparisonResults = [];

                foreach ($rows as $row) {
                    $empId = $row['EMPLOYEE_ID'] ?? null;

                    if (!$empId) {
                        $comparisonResults[] = $row + ['status' => 'MissingEmployeeID'];
                        continue;
                    }

                    if (in_array($empId, $processed)) {
                        $comparisonResults[] = $row + ['status' => 'DuplicateEmployeeFound'];
                        continue;
                    }

                    if (!isset($employees[$empId])) {
                        $comparisonResults[] = $row + ['status' => 'EmployeeNotFound'];
                        continue;
                    }

                    $processed[] = $empId;

                    $comparisonResults[] = $row + [
                       'employee_personal_id' => $employees[$empId]->employee_personal_id,
                        'branch_id' => $employees[$empId]->company_branch_id,


                        'status' => 'EmployeeFound'
                    ];
                }
                    $employeeFound = [];
                    $duplicateRows = [];
                    $notFoundRows  = [];
                    $missingIdRows = [];

                    foreach ($comparisonResults as $row) {
                        match ($row['status']) {
                            'EmployeeFound'          => $employeeFound[] = $row,
                            'DuplicateEmployeeFound' => $duplicateRows[] = $row,
                            'EmployeeNotFound'       => $notFoundRows[]  = $row,
                            'MissingEmployeeID'      => $missingIdRows[] = $row,
                            default => null
                        };
                    }
                        $tableColumns = array_flip(Schema::getColumnListing('deduction_registers'));

                        foreach ($employeeFound as $row) {

                            $row = $this->convertExcelDates($row);

                            $where = [
                                'employee_personal_id' => $row['employee_personal_id'],
                                'wage_start_date'      => $row['wage_start_date'],
                                'wage_end_date'        => $row['wage_end_date'],
                            ];

                            unset($row['EMPLOYEE_ID'], $row['status']);

                            // Keep only DB columns
                            $saveData = array_intersect_key($row, $tableColumns);

                            // Remove empty values but KEEP 0
                            $saveData = array_filter($saveData, function ($value) {
                                return !(
                                    $value === null ||
                                    (is_string($value) && trim($value) === '')
                                );
                            });

                            if (empty($saveData)) {
                                continue; // nothing to save
                            }
                            $existing = DeductionRegister::where($where)->first();
                            if ($existing) {
                                $existing->update($saveData);
                            } else {
                                DeductionRegister::create(array_merge($where, $saveData));
                            }
                        }
                    /* ---------- Prepare Mismatch Data for Email / Job ---------- */
                    $mismatchResults = array_merge(
                        array_map(fn ($r) => [
                            'EMPLOYEE_ID' => $r['EMPLOYEE_ID'] ?? '',
                            'STATUS'      => 'DuplicateEmployeeFound'
                        ], $duplicateRows),

                        array_map(fn ($r) => [
                            'EMPLOYEE_ID' => $r['EMPLOYEE_ID'] ?? '',
                            'STATUS'      => 'EmployeeNotFound'
                        ], $notFoundRows),

                        array_map(fn ($r) => [
                            'EMPLOYEE_ID' => $r['EMPLOYEE_ID'] ?? '',
                            'STATUS'      => 'MissingEmployeeID'
                        ], $missingIdRows)
                    );

                    /* ---------- Send Notification / Email (Queue) ---------- */
                    (new UploadNotificationController())->sendNotificationWithReport(
                        $comparisonResults,
                        count($employeeFound),
                        0,
                        $userId,
                        'Deduction Register',
                        $formData['companySelect'],
                        $formData['entitySelect'],
                        $formData['branchSelect'],
                        $mismatchResults
                    );

                return back()->with('success', 'Deduction Register processed successfully (email sent)');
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
        
        
        
        public function DeductionBonusList(Request $request)
        {
            return view('admin-main-view', [
                'StatesData' => $this->CompanyHierarchyController
                    ->getStateWiseCompanyHierarchy(),

                'dedBonusRegExists' => $this->DeductionBonusRegData(
                    $request->state,
                    $request->branch,
                    ['DedutionReg', 'BonusReg'],
                    ['RD', 'BR']
                ),

                'page' => 'DeductionRegister.deduction_bonus_reg_pdf_list',
            ]);
        }


public function DeductionBonusRegData($state, $branch, $formTypes, $formPrefixes)
{
    $prefixMap = ['RD' => 'DedutionReg', 'BR' => 'BonusReg'];

    $rows = DeductionRegister::join('company_branch as cb', 'cb.branch_entity_id', 'deduction_registers.branch_id')
        ->join('company', 'company.company_id', 'cb.company_id')
        ->join('states', 'cb.branch_state_id', 'states.id')
        ->leftJoin('pdf_registrations as pg', function ($j) use ($formTypes) {
            $j->on('pg.branch_id', 'cb.branch_entity_id')
              ->whereColumn('pg.formdate', 'deduction_registers.wage_start_date')
              ->whereColumn('pg.todate', 'deduction_registers.wage_end_date')
              ->whereIn('pg.formtype', (array)$formTypes)
              ->where('pg.is_active', 1);
        })
        ->where('deduction_registers.is_active', 1)
        ->when($state, fn($q) => $q->where('cb.branch_state_id', $state))
        ->when($branch, fn($q) => $q->where('cb.branch_entity_id', $branch))
        ->select(
            'deduction_registers.wage_start_date',
            'deduction_registers.wage_end_date',
            'cb.branch_name',
            'cb.branch_prefix',
            'cb.branch_entity_id',
            'company.company_name',
            'states.state_name',
            'states.id as state_id',
            'pg.registered_url',
            'pg.formtype',
            'pg.insert_record_date',
            'pg.update_record_date'
        )->get();

    $formsByState = StateWiseAllForms::whereIn('state_id', $rows->pluck('state_id'))
        ->whereNotNull('form_name')
        ->where('form_name', '!=', '')
        ->where(fn($q) =>
            collect((array)$formPrefixes)->each(
                fn($p) => $q->orWhere('form_prefix', 'LIKE', "%__{$p}%")
            )
        )
        ->get()
        ->groupBy('state_id');

    return $rows->groupBy('state_id')->map(function ($stateRows, $stateId) use ($formsByState, $prefixMap) {

        return [
            'state_id'   => $stateId,
            'state_name' => $stateRows->first()->state_name ?? 'N/A',

            'branches' => $stateRows->groupBy('branch_prefix')->map(function ($branchRows) use ($stateId, $formsByState, $prefixMap) {

                $first = $branchRows->first();
                $allow = is_null($first->insert_record_date) && is_null($first->update_record_date);
                $forms = $formsByState->get($stateId, collect());

                $registers = $branchRows->groupBy(fn($r) =>
                    $r->wage_start_date . '_' . $r->wage_end_date
                )->map(function ($cycle) use ($forms, $allow, $prefixMap) {

                    $base = $cycle->first();

                    return [
                        'start_date' => $base->wage_start_date,
                        'end_date'   => $base->wage_end_date,
                        'forms'      => $forms->mapWithKeys(function ($f) use ($cycle, $allow, $prefixMap) {

                            $type = $prefixMap[substr($f->form_prefix, -2)] ?? null;

                            $pdf = $cycle->first(fn($r) =>
                                $r->formtype === $type && $r->registered_url
                            );

                            return [
                                $f->form_prefix => [
                                    'form_name' => str_replace(
                                        'Granary',
                                        $cycle->first()->company_name ?? 'Company',
                                        $f->form_name
                                    ),
                                    'registered_url' => ($allow && $pdf)
                                        ? ltrim(parse_url($pdf->registered_url, PHP_URL_PATH), '/')
                                        : null,
                                ]
                            ];
                        })
                    ];
                })->values();

                return [
                    'branch_name'   => $first->branch_name,
                    'branch_prefix' => $first->branch_prefix,
                    'branch_entity_id' => $first->branch_entity_id,
                    'company_name'  => $first->company_name,
                    'deduction_registers' => $registers,
                ];
            })->values(),
        ];
    })->values();
}


}
