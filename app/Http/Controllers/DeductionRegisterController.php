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

use App\Http\Controllers\S3FileUploadController;

use Illuminate\Support\Facades\Mail;
use ZipArchive;
use App\Models\User;
use App\Exports\UnmatchedEmployeesExport;
use App\Http\Controllers\UploadNotificationController;
use Barryvdh\DomPDF\Facade\Pdf;

use App\Models\StateWiseAllForms;
use App\Services\PdfRegistrationService;


class DeductionRegisterController extends Controller
{
    protected $CompanyHierarchyController;
    protected $S3FileUploadController;
    protected $PdfRegistrationService;


    public function __construct(CompanyHierarchyController $CompanyHierarchyController, S3FileUploadController $S3FileUploadController, PdfRegistrationService $PdfRegistrationService)
    {
        $this->CompanyHierarchyController = $CompanyHierarchyController;
        $this->S3FileUploadController = $S3FileUploadController;
        $this->PdfRegistrationService = $PdfRegistrationService;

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
                   
                ),
            
                'page' => 'DeductionRegister.deduction_bonus_reg_pdf_list',
            ]);
        }
          
        public function DeductionBonusRegData($state, $branch)
        {
            return $deductionBonusRows = $this->getDeductionBonusRowsByBranch($state, $branch);
        }
       
        

            public function getDeductionBonusRowsByBranch($state = null, $branch = null)
    {
        $branches = DeductionRegister::from('deduction_registers as dr')
            ->join('company_branch as cb', 'cb.branch_entity_id', 'dr.branch_id')
            ->join('company', 'company.company_id', 'cb.company_id')
            ->join('states', 'cb.branch_state_id', 'states.id')
            ->leftJoin('pdf_registrations as pg', function ($join) {
                $join->on('pg.branch_id', '=', 'dr.branch_id')
                    ->where('pg.is_active', 1)
                    ->where(function ($q) {
                        $q->where(function ($q2) {
                            $q2->where('pg.formtype', 'DeductionReg')
                                ->whereRaw('YEAR(pg.formdate) = YEAR(dr.wage_start_date)')
                                ->whereRaw('MONTH(pg.formdate) = MONTH(dr.wage_start_date)')
                                ->whereRaw('MONTH(pg.todate) = MONTH(dr.wage_end_date)');
                        })->orWhere(function ($q2) {
                            $q2->where('pg.formtype', 'BonusReg')
                                ->whereRaw('YEAR(pg.formdate) = YEAR(dr.wage_start_date)');
                        });
                    });
            })
            ->where('dr.is_active', 1)
            ->when($state, fn($q) => $q->where('cb.branch_state_id', $state))
            ->when($branch, fn($q) => $q->where('cb.branch_entity_id', $branch))
            ->select(
                'cb.branch_entity_id',
                'cb.branch_name',
                'cb.branch_prefix',
                'company.company_name',
                'states.state_name',
                'states.id as state_id',
                'dr.wage_start_date',
                'dr.wage_end_date',
                'pg.formdate as pdf_fromdate',
                'pg.todate as pdf_todate',
                'pg.insert_record_date as pdf_insert_record_date',
                'pg.update_record_date as pdf_update_record_date',
                'pg.registered_url as pdf_registered_url',
                'pg.formtype as formtype',
                \DB::raw('YEAR(dr.wage_start_date) as year')
            )
            ->orderBy('cb.branch_entity_id')
            ->get();

        $stateIds = $branches->pluck('state_id')->unique()->toArray();

        $stateWiseForms = StateWiseAllForms::whereIn('state_id', $stateIds)
            ->where(function ($q) {
                $q->where('form_prefix', 'LIKE', '%BR%')
                    ->orWhere('form_prefix', 'LIKE', '%RD%');
            })
            ->select('state_id', 'form_prefix', 'form_name')
            ->get()
            ->groupBy('state_id');

        $result = $branches->groupBy('branch_entity_id')->map(function ($branchRows) use ($stateWiseForms) {
            $branch = $branchRows->first();
            $formsByState = $stateWiseForms->get($branch->state_id, collect());

            $bonusForm = $formsByState->first(fn($f) => str_contains($f->form_prefix, 'BR'));

            // Collect all unique years in branchRows (from wage_start_date)
            $years = $branchRows->pluck('year')->unique()->sortDesc();

            // Map each year to registered_url if exists, null if not
            $bonusRegisters = $years->map(function ($year) use ($branchRows, $bonusForm) {
                $row = $branchRows->first(fn($r) => $r->formtype === 'BonusReg' && date('Y', strtotime($r->wage_start_date)) == $year);
                return [
                    'year' => $year,
                    'form_name' => $bonusForm?->form_name ?? null,
                    'form_prefix' => $bonusForm?->form_prefix ?? null,
                    'registered_url' => $row?->pdf_registered_url ? ltrim(parse_url($row->pdf_registered_url, PHP_URL_PATH), '/') : null,
                ];
            });

            // Deduction Registers (RD) - same as before
            $deductionRegisters = $branchRows
                ->groupBy(fn($r) => date('Y-m', strtotime($r->wage_start_date)))
                ->map(function ($monthlyRows) use ($formsByState) {
                    $form = $formsByState->first(fn($f) => str_contains($f->form_prefix, 'RD'));
                    $row = $monthlyRows->firstWhere('formtype', 'DeductionReg'); 
                    return [
                        'monthly' => [
                            [
                                'wage_start_date' => $row->wage_start_date ?? $monthlyRows->first()->wage_start_date,
                                'wage_end_date' => $row->wage_end_date ?? $monthlyRows->first()->wage_end_date,
                                'form_name' => $form?->form_name ?? null,
                                'form_prefix' => $form?->form_prefix ?? null,
                                'registered_url' => $row?->pdf_registered_url ? ltrim(parse_url($row->pdf_registered_url, PHP_URL_PATH), '/') : null,
                            ]
                        ]
                    ];
                })
                ->values();

            return [
                'branch_entity_id' => $branch->branch_entity_id,
                'branch_name' => $branch->branch_name,
                'branch_prefix' => $branch->branch_prefix,
                'company_name' => $branch->company_name,
                'state_name' => $branch->state_name,
                'state_id' => $branch->state_id,
                'bonus_registers' => $bonusRegisters->values(),
                'deduction_registers' => $deductionRegisters->values()
            ];
        })->values();

        return $result;
    }






public function gettingDataforBonus($branchEntityId, $stateId, $year)
{
    $fyYear   = (int) $year;       // e.g. 2025
    $prevYear = $fyYear - 1;       // 2024


      $data = DeductionRegister::from('deduction_registers as dr')

        /* ===============================
           Monthly Attendance
        =============================== */
        ->join('monthly_attendance_records as mtr', function ($join) use ($branchEntityId, $prevYear, $fyYear) {
            $join->on('mtr.employee_id', '=', 'dr.employee_personal_id')
                 ->where('mtr.branch_entity_id', $branchEntityId)
                 ->where(function ($q) use ($prevYear, $fyYear) {

                     $q->where(function ($q1) use ($prevYear) {
                         $q1->whereYear('mtr.monthly_start_date', $prevYear)
                            ->whereMonth('mtr.monthly_start_date', '>=', 4);
                     })
                     ->orWhere(function ($q2) use ($fyYear) {
                         $q2->whereYear('mtr.monthly_start_date', $fyYear)
                            ->whereMonth('mtr.monthly_start_date', '<=', 3);
                     });
                 });
        })

        /* ===============================
           Employee Master Joins
        =============================== */
        ->join('emp_company_table as ect', 'ect.employee_personal_id', '=', 'dr.employee_personal_id')
        ->join('employee_personal_details as epd', 'epd.emp_per_id', '=', 'ect.employee_personal_id')
        ->join('emp_jobs_dept_detail as ej', 'ej.employee_personal_id', '=', 'ect.employee_personal_id')
        ->leftJoin('designation as d', 'd.designation_id', '=', 'ej.designation')

        /* ===============================
           Pay Register
        =============================== */
        ->join('pay_register as pr', function ($join) use ($branchEntityId, $prevYear, $fyYear) {
            $join->on('pr.employee_id', '=', 'dr.employee_personal_id')
                 ->where('pr.branch_entity_id', $branchEntityId)
                 ->where(function ($q) use ($prevYear, $fyYear) {

                     $q->where(function ($q1) use ($prevYear) {
                         $q1->whereYear('pr.monthly_start_date', $prevYear)
                            ->whereMonth('pr.monthly_start_date', '>=', 4);
                     })
                     ->orWhere(function ($q2) use ($fyYear) {
                         $q2->whereYear('pr.monthly_start_date', $fyYear)
                            ->whereMonth('pr.monthly_start_date', '<=', 3);
                     });
                 });
        })

        /* ===============================
           Sub Pay Register
        =============================== */
        ->leftJoin('sub_pay_reg as spr', 'spr.pay_reg_id', '=', 'pr.pay_reg_id')

        ->where('dr.is_active', 1)
        ->where('dr.branch_id', $branchEntityId)
        ->whereNotNull('dr.total_bonus_paid')

        /* ===============================
           SELECT
        =============================== */
        ->select([
            'dr.employee_personal_id',
            'ect.employee_id',
            DB::raw("CONCAT(
                IFNULL(epd.first_name,''),' ',
                IFNULL(epd.middle_name,''),' ',
                IFNULL(epd.last_name,'')
            ) as fullname"),

            'epd.father_name',
            'epd.spouse_name',
            'epd.date_of_birth',
            'd.designation_name',

            'dr.remarks',
            'dr.bonus_exgratia_amount',
            'dr.other_bonus_paid',
            'dr.total_bonus_paid',
            'dr.bonus_paid_date',
            'dr.bonus_advance_amount',
            'dr.bonus_advance_date',
            'dr.income_tax_deducted',
            'dr.amount_deducted',
            'pr.pay_reg_id',
            'pr.monthly_start_date',
            'pr.monthly_end_date',

            DB::raw('SUM(mtr.no_of_payable_days) as payable_days'),
            DB::raw('SUM(spr.EARNED_WAGES_TOTAL) as earned_wages_total'),
        ])

        ->groupBy(
            'dr.employee_personal_id',
            'pr.pay_reg_id',
            'pr.monthly_start_date',
            'pr.monthly_end_date'
        )

        ->orderBy('pr.monthly_start_date')
        ->get();

    /* ===============================
       GROUP BY EMPLOYEE
    =============================== */
    $result = $data
        ->groupBy('employee_personal_id')
        ->map(function ($rows, $employeeId) {

            $first = $rows->first();

            return [
                'employee_id' => $first->employee_id,

                'employee_personal_id' => $employeeId,
                'fullname'             => $first->fullname,
                'father_name'          => $first->father_name,
                'spouse_name'          => $first->spouse_name,
                'designation_name'     => $first->designation_name,
                'age' => (!empty($first->date_of_birth) && \Carbon\Carbon::parse($first->date_of_birth)->age >= 15) ? 'Yes' : 'No',
                'remarks'               => $first->remarks,
                'bonus_exgratia_amount' => $first->bonus_exgratia_amount,
                'other_bonus_paid'      => $first->other_bonus_paid,
                'total_bonus_paid'      => $first->total_bonus_paid,
                'bonus_advance_amount'  => $first->bonus_advance_amount,
                'bonus_advance_date'    => $first->bonus_advance_date,
                'income_tax_deducted'   => $first->income_tax_deducted,
                'amount_deducted'   => $first->amount_deducted,
                

                'total_sum_deducted_paid'  => $first->other_bonus_paid + $first->bonus_advance_amount + $first->income_tax_deducted + $first->amount_deducted,
                'total_payable_days' => $rows->sum('payable_days'),
                'total_earned_wages' => $rows->sum('earned_wages_total'),
                'netpayble'  =>  $rows->sum('earned_wages_total') - $first->amount_deducted + $first->other_bonus_paid + $first->bonus_advance_amount + $first->income_tax_deducted ,
                'bonus_paid_date'       => ($first->bonus_paid_date && $first->bonus_paid_date !== '0000-00-00')
                                                ? Carbon::parse($first->bonus_paid_date)->format('d F Y')
                                                : null, // or 'NIL'
                'months' => $rows->map(function ($row) {
                    return [
                        'pay_reg_id'         => $row->pay_reg_id,
                        'monthly_start_date' => $row->monthly_start_date,
                        'monthly_end_date'   => $row->monthly_end_date,
                        'payable_days'       => $row->payable_days,
                        'earned_wages_total' => $row->earned_wages_total,
                    ];
                })->values(),
            ];
        });
        return $result;
}
 
public function ProcessdfgenerateDeductionBonus(Request $request)
{
    $branchEntityId = $request->branch_entity_id;
    $stateId        = $request->state_id;
    $year           = $request->year ?? null;
    $startDate      = $request->start_date ?? null;
    $endDate        = $request->end_date ?? null;

    // Make sure form_prefix and formtype are arrays
    $formPrefixes = is_array($request->form_prefix) ? $request->form_prefix : [$request->form_prefix];
    $formTypes    = is_array($request->formtype) ? $request->formtype : [$request->formtype];

    $allGenerated = [];

    foreach ($formPrefixes as $index => $prefix) {

        $formtype = $formTypes[$index] ?? $formTypes[0] ?? null;
        if (!$prefix || !$formtype) continue;

        $short = substr($prefix, -2);
        $bonus = null;
        $deduction = null;
        $registrationData = [];
        $existingPdf = null;
        $filename = null;
        $folderPath = null;
        $pdfPath = null;
        $saved = false;

        /* ================= BONUS ================= */
        if ($formtype === 'BonusReg' && $short === 'BR') {

            $bonus = $this->gettingDataforBonus($branchEntityId, $stateId, $year);

            $filename   = "{$year}.pdf";
            $folderPath = "state/{$stateId}/{$branchEntityId}/{$formtype}/";
            $fromDate   = "{$year}-01-01";

            $registrationData = [
                'branch_id'  => $branchEntityId,
                'formtype'   => $formtype,
                'state_id'   => $stateId,
                'formdate'   => $fromDate,
                'is_active'  => 1,
                'updated_at' => now(),
            ];

            $existingPdf = DB::table('pdf_registrations')
                ->where('branch_id', $branchEntityId)
                ->where('formtype', $formtype)
                ->whereDate('formdate', $fromDate)
                ->first();

            // ---------- PDF GENERATION ----------
            $fromdate = $startDate ? \Carbon\Carbon::parse($startDate) : null;
            $details  = $this->getCompanyFormDetails($branchEntityId, $stateId, $year, $fromdate);
            $form     = $this->getFirstFormsData($stateId, $prefix);
            if (!$form) continue;

            $pdfViewName = "{$form->directory_name}.{$form->html_form_name}";

            $pdf = PDF::loadView($pdfViewName, [
                'details'          => $details,
                'stwa'             => $form,
                'bonus'            => $bonus,
                'deduction'        => null,
                'displayMonthYear' => $fromdate ? $fromdate->format('F Y') : null,
            ])->setPaper('a4', 'landscape');

            // ---------- S3 UPLOAD ----------
            $uploadedFiles = $this->S3FileUploadController->uploadRawFile([
                [
                    'content'       => $pdf->output(),
                    'foldername'    => $folderPath,
                    'fileName'      => $filename,
                    'document_type' => $formtype,
                ]
            ], "{$formtype}Form", $branchEntityId);

            if (!empty($uploadedFiles[0]['url'])) {
                $pdfPath = ltrim(parse_url($uploadedFiles[0]['url'], PHP_URL_PATH), '/');
                $registrationData['registered_url'] = $pdfPath;
                $saved = $this->PdfRegistrationService->saveOrUpdatePdfRegistration($registrationData, $existingPdf,$registrationData['formtype'], $formtype);
            }
        }

        /* ================= DEDUCTION ================= */
        elseif ($formtype === 'DeductionReg' && $short === 'RD') {

            if ($startDate && $endDate) {

                $deduction = $this->gettingDataforDeduction(
                    $formtype,
                    $branchEntityId,
                    $stateId,
                    $startDate,
                    $endDate
                );

                $filename   = date('Y-m-d', strtotime($startDate)) . '_' . date('Y-m-d', strtotime($endDate)) . '.pdf';
                $folderPath = "state/{$stateId}/{$branchEntityId}/{$formtype}/";

                $registrationData = [
                    'branch_id'  => $branchEntityId,
                    'formtype'   => $formtype,
                    'state_id'   => $stateId,
                    'formdate'   => $startDate,
                    'todate'     => $endDate,
                    'is_active'  => 1,
                    'updated_at' => now(),
                ];

                $existingPdf = DB::table('pdf_registrations')
                    ->where('branch_id', $branchEntityId)
                    ->where('formtype', $formtype)
                    ->whereDate('formdate', $startDate)
                    ->whereDate('todate', $endDate)
                    ->first();

                // ---------- PDF GENERATION ----------
                $fromdate = \Carbon\Carbon::parse($startDate);
                $details  = $this->getCompanyFormDetails($branchEntityId, $stateId, $year, $fromdate);
                $form     = $this->getFirstFormsData($stateId, $prefix);
                if (!$form) continue;

                $pdfViewName = "{$form->directory_name}.{$form->html_form_name}";

                $pdf = PDF::loadView($pdfViewName, [
                    'details'          => $details,
                    'stwa'             => $form,
                    'bonus'            => null,
                    'deduction'        => $deduction,
                    'displayMonthYear' => $fromdate->format('F Y'),
                ])->setPaper('a4', 'landscape');

                // ---------- S3 UPLOAD ----------
                $uploadedFiles = $this->S3FileUploadController->uploadRawFile([
                    [
                        'content'       => $pdf->output(),
                        'foldername'    => $folderPath,
                        'fileName'      => $filename,
                        'document_type' => $formtype,
                    ]
                ], "{$formtype}Form", $branchEntityId);

                if (!empty($uploadedFiles[0]['url'])) {
                    $pdfPath = ltrim(parse_url($uploadedFiles[0]['url'], PHP_URL_PATH), '/');
                    $registrationData['registered_url'] = $pdfPath;
                    $saved = $this->PdfRegistrationService->saveOrUpdatePdfRegistration($registrationData, $existingPdf,$registrationData['formtype'], $formtype);
                }
            }
        }

        /* ================= STORE RESULT ================= */
        if (!isset($allGenerated[$prefix])) {
            $allGenerated[$prefix] = [];
        }

        $allGenerated[$prefix]= [
             $prefix  => $pdfPath,
        ];
    }

    return $allGenerated;
}



protected function getCompanyFormDetails($branchEntityId, $stateId,$year,$fromdate) {
    // Company
    $company = DB::table('company_branch as cb')
        ->join('company_entity as ce', 'ce.company_entity_id', '=', 'cb.company_entity_id')
        ->join('company as c', 'c.company_id', '=', 'ce.company_id')
        ->select('c.*', 'ce.*', 'cb.*')
        ->where('cb.branch_entity_id', $branchEntityId)
        ->where('cb.branch_state_id', $stateId)
        ->first();
  

    return [[
        'company_name'    => $company->company_name ?? 'NIL',
        'company_address' => $company->company_address ?? 'NIL',

        'branch_name'     => $company->branch_name ?? 'NIL',
        'branch_address'  => $company->branch_address ?? 'NIL',
        'location_code'   => $company->location_code ?? 'NIL',
        'state_name'      => $form->state_name ?? 'NIL',

        'year'            => $year ?? optional($fromdate)->format('Y'),
        'month'           => $fromdate ? $fromdate->format('F') : null,
    
    ]];
}






public function gettingDataforDeduction($type, $branchEntityId, $stateId, $startDate, $endDate)
{
  
           // 2024
$data = DeductionRegister::from('deduction_registers as dr')
    ->join('emp_company_table as ect', 'ect.employee_personal_id', '=', 'dr.employee_personal_id')
    ->join('employee_personal_details as epd', 'epd.emp_per_id', '=', 'ect.employee_personal_id')
    ->where('dr.is_active', 1)
    ->where('dr.branch_id', $branchEntityId)
    ->whereNotNull('dr.total_bonus_paid')
    ->when($startDate && $endDate, function ($q) use ($startDate, $endDate) {
        $q->where('dr.wage_start_date', $startDate)
          ->where('dr.wage_end_date', $endDate);
    })
    ->where(function($q) {
        // Exclude zero, empty, or null amount_deducted
        $q->whereNotNull('dr.amount_deducted')
          ->where('dr.amount_deducted', '!=', 0)
          ->where('dr.amount_deducted', '!=', '');
    })
    ->select([
        'dr.employee_personal_id',
        'ect.employee_id',
        DB::raw("CONCAT(
            IFNULL(epd.first_name,''),' ',
            IFNULL(epd.middle_name,''),' ',
            IFNULL(epd.last_name,'')
        ) as fullname"),
        'epd.father_name',
        'epd.spouse_name',
        'dr.*',
    ])
    ->get();

    return $data;

}





    public function getFirstFormsData($stateId, $shortcode)
    {
        $form = StateWiseAllForms::where([
            ['state_id', '=', $stateId],
            ['is_active', '=', 1],
        ])
            ->where('form_prefix', 'LIKE', "%$shortcode")
            ->first();

        return $form;
    }




public function saveOrUpdatePdfRegistration(array $registrationData, $existingPdf = null, $formType = null, $name = null)
{
    if ($existingPdf) {
        // Update
        $registrationData['update_record_date'] = Carbon::now()->format('Y-m-d');
        $registrationData['updated_at'] = now();

        DB::table('pdf_registrations')
            ->where('pdf_registration_id', $existingPdf->pdf_registration_id)
            ->update($registrationData);

        $pdfRegistrationId = $existingPdf->pdf_registration_id;
    } else {
        // Insert
        $registrationData['insert_record_date'] = Carbon::now()->format('Y-m-d');
        $registrationData['created_at'] = now();

        $pdfRegistrationId = DB::table('pdf_registrations')
            ->insertGetId($registrationData);
    }

    // Fetch registered_url
    $storagePath = DB::table('pdf_registrations')
        ->where('pdf_registration_id', $pdfRegistrationId)
        ->value('registered_url');

        return [
        'status'  => true,
        'message' => $formType . ' generated successfully',
        $name => $storagePath
    ];
}

}
