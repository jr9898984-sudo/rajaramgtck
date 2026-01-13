<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Models\PayRegister;
use Illuminate\Http\Request;
use App\Models\StateWiseAllForms;

use Illuminate\Support\Facades\DB;
use Barryvdh\DomPDF\Facade\Pdf;

use Carbon\Carbon;
use Carbon\CarbonPeriod;
use App\Models\EaseComplianceLWFModel;
use Illuminate\Support\Facades\Validator;


use App\Http\Controllers\S3FileUploadController;

class EaseCompliancePdfController extends Controller
{
    protected $CompanyHierarchyController;

    public function __construct(CompanyHierarchyController $CompanyHierarchyController, S3FileUploadController $S3FileUploadController)
    {
        $this->CompanyHierarchyController = $CompanyHierarchyController;
        $this->S3FileUploadController = $S3FileUploadController;



    }

        public function easeComplianceData(Request $request)
        {
            $data['companies'] = $this->CompanyHierarchyController->getCompanyHierarchy();
            $data['StatesData'] = $this->CompanyHierarchyController->getStateWiseCompanyHierarchy();

            $state = $request->input('state');
            $branchSelect = $request->input('branch');

            // 1️⃣ Get latest Ease Compliance cycles per branch
            $latestCycles = EaseComplianceLWFModel::whereIn('ease_compliance_id', function ($query) {
                    $query->select(DB::raw('MAX(ease_compliance_id)'))
                        ->from('ease_compliance_lwf')
                        ->where('is_active', 1)
                        ->groupBy('branch_entity_id');
                })
                ->join('company_branch as cb', 'cb.branch_entity_id', '=', 'ease_compliance_lwf.branch_entity_id')
                ->join('states', 'cb.branch_state_id', '=', 'states.id')
                ->join('company', 'company.company_id', '=', 'cb.company_id')
                ->leftJoin('pdf_registrations as pg', function ($join) {
                    $join->on('pg.branch_id', '=', 'cb.branch_entity_id')
                        ->where('pg.formtype', 'ease_compliance')
                        ->where('pg.is_active', 1);
                })
                ->select(
                    'ease_compliance_lwf.branch_entity_id',
                    'ease_compliance_lwf.esc_start_date',
                    'ease_compliance_lwf.esc_end_date',
                    'cb.branch_name',
                    'cb.branch_prefix',
                    'company.company_name',
                    'cb.branch_state_id',
                    'states.id as state_id',
                    'states.state_name',
                    'pg.registered_url'
                )
                ->when($branchSelect, fn($q) => $q->where('cb.branch_entity_id', $branchSelect))
                ->when($state, fn($q) => $q->where('cb.branch_state_id', $state))
                ->orderBy('esc_start_date', 'desc')
                ->get();

            // 2️⃣ Get state-wise forms
            $stateIds = $latestCycles->pluck('state_id')->unique()->toArray();
            $stateWiseForms = StateWiseAllForms::whereIn('state_id', $stateIds)
                ->where('form_prefix', 'LIKE', '%__EC%')
                ->select('state_id', 'form_prefix', 'form_name')
                ->get()
                ->groupBy('state_id');

            // 3️⃣ Group by cycle (start_date_to_end_date)
            $data['compliance_by_cycle'] = $latestCycles
                ->groupBy(fn($r) => $r->esc_start_date . '_to_' . $r->esc_end_date)
                ->map(function ($cycleBranches) use ($stateWiseForms) {
                    return $cycleBranches->map(function ($record) use ($stateWiseForms) {
                        $stateForms = $stateWiseForms[$record->state_id] ?? collect();
                        $firstForm = $stateForms->first();

                        return [
                            'form_prefix'       => $firstForm->form_prefix ?? null,
                            'form_name'         => $firstForm->form_name ?? 'N/A',
                            'branch_entity_id'  => $record->branch_entity_id,
                            'branch_name'       => $record->branch_name ?? 'N/A',
                            'branch_code'       => $record->branch_code ?? 'N/A',
                            'branch_prefix'     => $record->branch_prefix ?? 'N/A',
                            'company_name'      => $record->company_name,
                            'esc_start_date'    => $record->esc_start_date,
                            'esc_end_date'      => $record->esc_end_date,
                            'state_id'          => $record->state_id,
                            'state_name'        => $record->state_name,
                            'registered_url'    => $record->registered_url
                                ? ltrim(parse_url($record->registered_url, PHP_URL_PATH), '/')
                                : null,
                        ];
                    })->values();
                });

            $data['page'] = "complianceRegister.ease_compliance_lwf_pdf_list";

            return view('admin-main-view', $data);
        }


    public function getfetchPayData($branch_entity_id, $start_date, $end_date, $state_id)
    {
        /*---------------------------------------------------------
        | 1️⃣ Ease Compliance LWF Data
        ---------------------------------------------------------*/
        $lwfData = EaseComplianceLWFModel::where('branch_entity_id', $branch_entity_id)
            ->whereDate('esc_start_date', $start_date)
            ->whereDate('esc_end_date', $end_date)
            ->where('is_active', 1)
            ->get();

        /*---------------------------------------------------------
        | 2️⃣ Pay Register + Sub Pay Register
        ---------------------------------------------------------*/
        $payRegisterDetails = PayRegister::join('sub_pay_reg as spg', 'spg.pay_reg_id', '=', 'pay_register.pay_reg_id')
        ->join('emp_company_table', 'emp_company_table.employee_personal_id', '=', 'pay_register.employee_id')
        ->join('employee_personal_details', 'employee_personal_details.emp_per_id', '=', 'emp_company_table.employee_personal_id')
        ->leftJoin('monthly_attendance_records as mar', 'mar.employee_id', '=', 'pay_register.employee_id')
        ->where('pay_register.branch_entity_id', $branch_entity_id)
        ->whereDate('pay_register.monthly_start_date', $start_date)
        ->whereDate('pay_register.monthly_end_date', $end_date)
        ->where('pay_register.is_active', 1)
        ->select(
            'spg.*',
            'emp_company_table.employee_personal_id',
            'emp_company_table.employee_id',
            'mar.eages_fixed_including_vda',
            DB::raw("CONCAT(IFNULL(employee_personal_details.first_name,''),' ',IFNULL(employee_personal_details.middle_name,''),' ',IFNULL(employee_personal_details.last_name,'')) as fullname")
        )
        ->distinct('emp_company_table.employee_id') // ensures unique employees
        ->get();

        /*---------------------------------------------------------
        | 3️⃣ Index Pay Register by employee_personal_id
        ---------------------------------------------------------*/
        $payRegisterByEmployee = $payRegisterDetails->groupBy('employee_personal_id');

        /*---------------------------------------------------------
        | 4️⃣ Match Ease Compliance Employees with Pay Data
        ---------------------------------------------------------*/
        $matchedData = [];
        foreach ($lwfData as $lwf) {
            if ($payRegisterByEmployee->has($lwf->employee_id)) { // ensure LWF employee_id = employee_personal_id
                $matchedData[] = [
                    'employee_id'   => $lwf->employee_id,
                    'category'      => $lwf->category,
                    'esc_start_date'=> $lwf->esc_start_date,
                    'esc_end_date'  => $lwf->esc_end_date,
                    'pay_registers' => $payRegisterByEmployee[$lwf->employee_id],
                ];
            }
        }

        /*---------------------------------------------------------
        | 5️⃣ Company & Branch Details
        ---------------------------------------------------------*/
        $companydata = DB::table('company_branch')
            ->join('company_entity', 'company_entity.company_entity_id', '=', 'company_branch.company_entity_id')
            ->join('company', 'company.company_id', '=', 'company_branch.company_id')
            ->leftJoin('states', 'company_branch.branch_state_id', '=', 'states.id')
            ->where('company_branch.branch_entity_id', $branch_entity_id)
            ->where('company_branch.is_active', 1)
            ->first();

        /*---------------------------------------------------------
        | 6️⃣ Latest Skilled Wage Notification (Year-wise)
        ---------------------------------------------------------*/
        $newnsw = DB::table('new_notification_skilled_wages')
            ->where('state_id', $state_id)
            ->where('is_active', 1)
            ->whereYear('notification_date', Carbon::parse($start_date)->year)
            ->orderBy('notification_date', 'desc')
            ->first();

        /*---------------------------------------------------------
        | 7️⃣ Final Return (for PDF / View / API)
        ---------------------------------------------------------*/
        
        return [
            'company'        => $companydata,
            'skilled_wages'  => $newnsw,
            'matched_count'  => count($matchedData),
            'employees'      => $matchedData,
            'month'          => Carbon::parse($start_date)->format('F'),
            'year'           => Carbon::parse($start_date)->year,
            'period'         => [
                'start_date' => $start_date,
                'end_date'   => $end_date,
            ],
        ];
    }



    public function fetchPayData($branchSelect, $startDateCycle, $state_id)
    {
        $payRegisterDetails = PayRegister::join('emp_company_table', 'emp_company_table.employee_personal_id', '=', 'pay_register.employee_id')
            ->join('sub_pay_reg as spr', 'spr.pay_reg_id', '=', 'pay_register.pay_reg_id')
            ->join('employee_personal_details', 'employee_personal_details.emp_per_id', '=', 'emp_company_table.employee_personal_id')
            ->join('company', 'company.company_id', '=', 'emp_company_table.company_id')
            ->join('company_branch', 'company_branch.branch_entity_id', '=', 'emp_company_table.company_branch_id')
            ->join('company_entity', 'company_entity.company_entity_id', '=', 'company_branch.company_entity_id')
            ->leftJoin('states', 'company_branch.branch_state_id', '=', 'states.id')
            ->leftJoin('new_notification_skilled_wages as wages', function ($join) use ($state_id) {
                $join->on('wages.state_id', '=', 'states.id')
                    ->where('wages.state_id', '=', $state_id)
                    ->where('wages.is_active', 1);
            })
            ->join('monthly_attendance_records', 'monthly_attendance_records.employee_id', '=', 'pay_register.employee_id')
            ->whereRaw("DATE_FORMAT(pay_register.monthly_start_date, '%Y-%m') = ?", [$startDateCycle])
            ->where('pay_register.branch_entity_id', $branchSelect)
            ->where('emp_company_table.is_active', 1)
            ->select(
                DB::raw("CONCAT(
                IFNULL(employee_personal_details.first_name, ''), ' ',
                IFNULL(employee_personal_details.middle_name, ''), ' ',
                IFNULL(employee_personal_details.last_name, '')
            ) as fullname"),
                'pay_register.pay_reg_id',
                'spr.*',
                'company.company_name',
                'company_branch.location_code',
                'states.state_name',
                'states.id as id',
                'company_branch.branch_name',
                'company_branch.branch_address',
                'company_branch.emp_name',
                'company_entity.lin_number',
                'pay_register.monthly_start_date',
                'wages.highly_skilled',
                'wages.skilled',
                'wages.semi_skilled',
                'wages.unskilled',
                'emp_company_table.employee_id',
                'emp_company_table.employee_personal_id',
                'monthly_attendance_records.*'
            )
            ->groupBy('emp_company_table.employee_id')
            ->get();

        $totalPCount = 0;

        $employeeIds = $payRegisterDetails->pluck('employee_personal_id')->toArray();
        $month = date('m', strtotime($startDateCycle));
        $year = date('Y', strtotime($startDateCycle));

        $dailyAttendance = DB::table('daily_attendance_register')
                        ->whereIn('employee_id', $employeeIds)
                        ->where('attendance_date', [$startDateCycle,])
                        ->orderBy('employee_id')
                        ->orderBy('attendance_date')
                        ->get()
                        ->groupBy('employee_id');

        $salaryData = DB::table('sub_pay_reg')
            ->join('pay_register', 'sub_pay_reg.pay_reg_id', '=', 'pay_register.pay_reg_id')
            ->where('pay_register.branch_entity_id', $branchSelect)
            ->whereMonth('pay_register.monthly_start_date', $month)
            ->whereYear('pay_register.monthly_start_date', $year)
            ->select(
                'sub_pay_reg.employee_id',
                DB::raw('SUM(COALESCE(sub_pay_reg.BASIC, 0) + COALESCE(sub_pay_reg.DA_VDA, 0) + COALESCE(sub_pay_reg.H_R_A, 0) + COALESCE(sub_pay_reg.SPL_ALL, 0) + COALESCE(sub_pay_reg.OTHERS, 0)) as total_salary'),
                DB::raw('SUM(COALESCE(sub_pay_reg.OT, 0)) as total_ot_amount')
            )
            ->groupBy('sub_pay_reg.employee_id')
            ->get()
            ->keyBy('employee_id');

        $nonPayableStatuses = ['A', 'L', '0', 'E', '-'];
        $halfDayStatuses = ['P/A', 'A/P', 'H/P', 'P/H', 'P:A', 'A:P'];
        $payableDaysPerEmployee = [];

        foreach ($dailyAttendance as $employeeId => $attendances) {
            $payable = 0;
            foreach ($attendances as $attendance) {
                $status = $attendance->attendance_status;

                if (in_array($status, $nonPayableStatuses)) {
                    continue;
                } elseif (in_array($status, $halfDayStatuses)) {
                    $payable += 0.5;
                } else {
                    $payable += 1;
                }
            }
            $payableDaysPerEmployee[$employeeId] = $payable;
        }

        return $payRegisterDetails->map(function ($item) use ($branchSelect, $startDateCycle, &$totalPCount, $state_id, $payableDaysPerEmployee, $salaryData) {
            $attendanceEmpDetails = (array) $item;

            $month = date('M', strtotime($startDateCycle));
            $year = date('Y', strtotime($startDateCycle));

            $dateKeys = array_filter(array_keys($attendanceEmpDetails), function ($key) {
                return preg_match('/^\d{2}-\d{2}-\d{4}$/', $key);
            });

            $pCount = 0;
            foreach ($dateKeys as $dateKey) {
                if (trim(strtoupper($attendanceEmpDetails[$dateKey])) === 'P') {
                    $pCount++;
                }
            }

            $totalPCount += $pCount;

            $monthlyStartDate = $item->monthly_start_date;

            $recentNotification = DB::table('new_notification_skilled_wages')
                ->where('state_id', $state_id)
                ->where('notification_date', '<=', $monthlyStartDate)
                ->orderBy('notification_date', 'desc')
                ->first();

            $nextNotification = DB::table('new_notification_skilled_wages')
                ->where('state_id', $state_id)
                ->where('notification_date', '>', $monthlyStartDate)
                ->orderBy('notification_date', 'asc')
                ->first();

            $selectedNotification = ($nextNotification && date('Y-m', strtotime($nextNotification->notification_date)) == date('Y-m', strtotime($monthlyStartDate)))
                ? $nextNotification
                : $recentNotification;

            $item->highly_skilled = $selectedNotification->highly_skilled ?? 0;
            $item->skilled = $selectedNotification->skilled ?? 0;
            $item->semi_skilled = $selectedNotification->semi_skilled ?? 0;
            $item->unskilled = $selectedNotification->unskilled ?? 0;

            $salary = $salaryData[$item->employee_personal_id] ?? null;

            if ($salary) {
                $noOfPayableDays = $payableDaysPerEmployee[$item->employee_personal_id] ?? 0;
                $totalSalary = $salary->total_salary ?? 0;
                $perDaySalary = ($noOfPayableDays > 0) ? $totalSalary / $noOfPayableDays : 0;
                $perHourSalary = ($perDaySalary > 0) ? $perDaySalary / 8 : 0;
                $otAmount = $salary->total_ot_amount ?? 0;
                $otHours = ($perHourSalary > 0) ? round($otAmount / $perHourSalary, 2) : 0;
            } else {
                $otHours = 0;
            }

            return [
                'branchSelect' => $branchSelect,
                'startDateCycle' => $startDateCycle,
                'employee_id' => $item->employee_id,
                'employee_personal_id' => $item->employee_personal_id,
                'fullname' => $item->fullname,
                'pay_reg_id' => $item->pay_reg_id,
                'total_basic' => $item->BASIC ?? 0,
                'da_vda' => $item->DA_VDA ?? 0,
                'hra' => $item->H_R_A ?? 0,
                'conv' => $item->CONV ?? 0,
                'med_allow' => $item->MED_ALLOW ?? 0,
                'attendance_bonus' => $item->ATTENDANCE_BONUS ?? 0,
                'spl_all' => $item->SPL_ALL ?? 0,
                'ot' => $item->OT ?? 0,
                'nft' => $item->NFT ?? 0,
                'maternity_benefit' => $item->MATERNITY_BENEFIT ?? 0,
                'others' => $item->OTHERS ?? 0,
                'subsistence_allow' => $item->SUSBSITENCE_ALLOWANCE_IF_ANY ?? 0,
                'earned_wages_total' => $item->EARNED_WAGES_TOTAL ?? 0,
                'payment_cash_cheque' => $item->MODE_OF_PAYMENT_CASH_CHEQUE_NO ?? 0,
                'other_deduction' => $item->OTHER_DEDUCTION ?? 0,
                'esi' => $item->ESI ?? 0,
                'pf' => $item->PF ?? 0,
                'pt' => $item->PT ?? 0,
                'tds' => $item->TDS ?? 0,
                'dateofpayment' => $item->DATE_OF_PAYMENT ?? 0,
                'society' => $item->SOCIETY ?? 0,
                'insurance' => $item->INSURANCE ?? 0,
                'sal_adv' => $item->SAL_ADV ?? 0,
                'fines' => $item->FINES ?? 0,
                'remarks' => $item->REMARKS ?? 0,
                'damages_loss' => $item->DAMAGES_LOSS ?? 0,
                'deductions_total' => $item->DEDUCTIONS_TOTAL ?? 0,
                'net_payable' => $item->NET_PAYABLE ?? 0,
                'company_name' => $item->company_name,
                'branch_name' => $item->branch_name,
                'branch_address' => $item->branch_address,
                'emp_name' => $item->emp_name,
                'month' => $month,
                'year' => $year,
                'monthly_start_date' => $item->monthly_start_date,
                'location_code' => $item->location_code,
                'state_name' => $item->state_name,
                'lin_number' => $item->lin_number,
                'highly_skilled' => $item->highly_skilled,
                'skilled' => $item->skilled,
                'semi_skilled' => $item->semi_skilled,
                'unskilled' => $item->unskilled,
                'p_count' => $pCount,
                'id' => $item->id,
                'noOfPayableDays' => $payableDaysPerEmployee[$item->employee_personal_id] ?? 0,
                'otHours' => $otHours
            ];
        });
    }


    public function generateCompliancePdf($branchId, $year, $month, $prefix, $state_id)
    {
        // Format month_year like "YYYY-MM"
        $month_year = $year . '-' . str_pad($month, 2, '0', STR_PAD_LEFT);

        // Fetch compliance data
        $detailsData = $this->fetchPayData($branchId, $month_year, $state_id);
        if ($detailsData->isEmpty()) {
            return back()->withErrors(['error' => 'No form data available for the given parameters.']);
        }

        // Fetch the active form details
        $stwa = StateWiseAllForms::where('state_id', $state_id)
            ->where('form_prefix', $prefix)
            ->where('is_active', 1)
            ->first();
        // dd($stwa);

        if (!$stwa) {
            return back()->withErrors(['error' => 'No active forms found for this state.']);
        }

        $form_name = $stwa->html_form_name;
        $directory_name = $stwa->directory_name;
        $pdfViewName = "{$directory_name}.{$form_name}";

        // Validate if the view exists
        if (!view()->exists($pdfViewName)) {
            return back()->withErrors(['error' => "The view '{$pdfViewName}' does not exist."]);
        }

        // Prepare data for PDF
        $data = [
            'details' => $detailsData,
            'page' => $pdfViewName,
            'is_pdf' => true,
        ];
        // Generate PDF using DomPDF
        $pdf = PDF::loadView($data['page'], $data)->setPaper('a2', 'landscape');

        // Return PDF as a stream
        return $pdf->stream('compliance-form.pdf');
    }

    public function getFirstActiveAttendanceForm($stateId, $shortcode)
    {
        $form = StateWiseAllForms::where([
            ['state_id', '=', $stateId],
            ['is_active', '=', 1],
        ])
            ->where('form_prefix', 'LIKE', "%__$shortcode")
            ->first();

        return $form;
    }

        public function Processdfgenerateeasecompliance(Request $request)
    {
         $validator = Validator::make($request->all(), [
                    'start_date' => 'required|date',
                    'end_date'   => 'required|date|after_or_equal:start_date',
                    ]);

                if ($validator->fails()) {
                    return null; // or custom response
                }
       // dd($request);
        // 1️⃣ Get inputs safely
        $branch_wise_download = (int) $request->input('branch_wise_downoload', 0);
        $state_id = $request->state_id;
        $branch_entity_id = $request->branch_entity_id;
        $start_date = \Carbon\Carbon::parse($request->start_date);
        $end_date = \Carbon\Carbon::parse($request->end_date);

        $year = $start_date->year;
        $month = $start_date->format('m');

        // 2️⃣ Fetch compliance data
        $detailsData = $this->getfetchPayData($branch_entity_id, $start_date, $end_date, $state_id);

        // 3️⃣ Get active form for this state and type
        $form = $this->getFirstActiveAttendanceForm($state_id, "EC");
        if (!$form) {
            return back()->withErrors(['error' => 'No active forms found for this state.']);
        }

        $pdfViewName = "{$form->directory_name}.{$form->html_form_name}";

        // 4️⃣ Generate PDF
        $pdfContent = \PDF::loadView($pdfViewName, [
            'details' => $detailsData,
        ])
        ->setPaper('a2', 'landscape')
        ->output();

        $filename = "{$start_date->format('Y_m_d')}_{$end_date->format('Y_m_d')}.pdf";
        $folderPath = "state/{$state_id}/{$branch_entity_id}/ease_compliance/";

        // 5️⃣ Upload to S3
        $uploadedFiles = $this->S3FileUploadController->uploadRawFile([
            [
                'content' => $pdfContent,
                'foldername' => $folderPath,
                'fileName' => $filename,
                'document_type' => 'ease_compliance',
            ]
        ], 'ease_compliance', $branch_entity_id);

        if (empty($uploadedFiles[0]['url'])) {
            return back()->withErrors(['error' => 'PDF upload to S3 failed.']);
        }

        // 6️⃣ Branch-wise download
        if ($branch_wise_download === 1) {
            return $uploadedFiles;
        }

        $pdfUrl = $uploadedFiles[0]['url'];
        $pdfPath = ltrim(parse_url($pdfUrl, PHP_URL_PATH), '/');

        // 7️⃣ Prepare PDF registration data
        $registrationData = [
            'branch_id' => $branch_entity_id,
            'formtype' => 'ease_compliance',
            'registered_url' => $pdfPath,
            'state_id' => $state_id,
            'formdate' => $start_date,
            'todate' => $end_date,
            'is_active' => 1,
            'updated_at' => now(),
            'update_record_date' => null,
            'insert_record_date' => null,
        ];

        // 8️⃣ Check if PDF already exists
        $existingPdf = DB::table('pdf_registrations')
            ->where('branch_id', $branch_entity_id)
            ->where('formtype', 'ease_compliance')
            ->where('formdate', $start_date)
            ->where('todate', $end_date)
            ->first();
      return $this->saveOrUpdatePdfRegistration($registrationData, $existingPdf,'EC');
    }

    
    private function getCompanyData($stateId, $branchId)
    {
        return DB::table('company as c')
            ->leftJoin('company_entity as ce', 'ce.company_id', '=', 'c.company_id')
            ->leftJoin('company_branch as cb', 'cb.company_entity_id', '=', 'ce.company_entity_id')
            ->leftJoin('states as st', 'st.id', '=', 'cb.branch_state_id')

            ->where('c.is_active', 1)
            ->where('st.id', $stateId)
            ->where('cb.branch_entity_id', $branchId)

            ->select('c.*', 'ce.*', 'cb.*', 'st.state_name')
            ->get();


    }


    private function getCompanyDetails($stateId, $branchId)
    {
        $data = DB::table('company as c')
            ->leftJoin('company_entity as ce', 'ce.company_id', '=', 'c.company_id')
            ->leftJoin('company_branch as cb', 'cb.company_entity_id', '=', 'ce.company_entity_id')
            ->leftJoin('states as st', 'st.id', '=', 'cb.branch_state_id')
            ->where('c.is_active', 1)
            ->where('st.id', $stateId)
            ->where('cb.branch_entity_id', $branchId)

            ->select('c.*', 'ce.*', 'cb.*', 'st.state_name')
            ->get(); // returns collection

        // Convert to array of arrays
        return $data->map(fn($item) => (array) $item)->toArray();
    }
        private function prepareCompanyDetailsData($state_id, $branchId, $year, $month)
        {
            // Get company-level data
            $detailsData = collect($this->getCompanyData($state_id, $branchId))
                ->map(function ($item) use ($year, $month) {
                    $item->monthly_start_date = \Carbon\Carbon::create($year, $month, 1)->format('Y-m-d');
                    return $item;
                });

            // Generate date range for the month (1st to end)
            $dates = array_map(
                fn($d) => $d->format('Y-m-d'),
                iterator_to_array(
                    \Carbon\CarbonPeriod::create(
                        \Carbon\Carbon::create($year, $month, 1),
                        \Carbon\Carbon::create($year, $month, 1)->endOfMonth()
                    )
                )
            );

            return [
                'detailsData' => $detailsData,
                'dates' => $dates,
            ];
        }

    public function saveOrUpdatePdfRegistration(array $registrationData, $existingPdf = null, $name = null)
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
            $name => $storagePath
        ];
    }


}

