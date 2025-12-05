<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Schema;

use App\Models\State;
use App\Models\AdvanceAmountModel;
use App\Models\PayRegister;
use App\Models\AttendanceRegister;
use App\Models\CompanyModel;
use App\Models\Maternity_Benefit;
use App\Models\SuspensionModel;
use App\Models\ChildLabour;
use App\Models\ContractorLabour;
use App\Models\EmployeeStatus;
use App\Models\StateWiseAllForms;
use App\Models\FormPrefixMapping;
use App\Models\UnpaidAccumulation;
use App\Models\ContentRegister;
use App\Models\DailyAttendanceRegister;
use App\Models\User;
use App\Models\EmpCompanyTable;
use Barryvdh\DomPDF\Facade\Pdf;
use Maatwebsite\Excel\Facades\Excel;

use Carbon\Carbon;
use DateTime;
use DatePeriod;
use DateInterval;

class HaryanaController extends Controller
{
    protected $GeographicEntityController;
    protected $CompanyHierarchyController;
    protected $FormUController;
    protected $S3FileUploadController;

    public function __construct(
        GeographicEntityController $GeographicEntityController,
        CompanyHierarchyController $CompanyHierarchyController,
        FormUController $FormUController,
        S3FileUploadController $S3FileUploadController
    ) {
        $this->GeographicEntityController = $GeographicEntityController;
        $this->CompanyHierarchyController = $CompanyHierarchyController;
        $this->S3FileUploadController = $S3FileUploadController;
    }


    /**
     * ----------------------------------------------------------
     * Festival / Casual / Sick Leave Listing Page
     * ----------------------------------------------------------
     */
    public function FestivalCausalSickLeaveList(Request $request)
    {
        $StatesData = $this->CompanyHierarchyController->getStateWiseCompanyHierarchy();

        $state     = $request->input('state');
        $branch    = $request->input('branch');

        // Check if monthly attendance exists
        $attendanceRegExists = $this->checkDataExists($state, $branch);
        return view('admin-main-view')->with([
            'attendanceRegExists' => $attendanceRegExists,
            'StatesData'          => $StatesData,
            'page'                => "HaryanaForms.Haryan_FSC_listing",
            'selectedState'       => $state,
            'selectedBranch'      => $branch,
        ]);
    }



        public function EmployeeRegListingForm6List(Request $request)
    {
        $StatesData = $this->CompanyHierarchyController->getStateWiseCompanyHierarchy();

        $state     = $request->input('state');
        $branch    = $request->input('branch');
        // Check if monthly attendance exists
        $attendanceRegExists = $this->QueterlycheckDataExists($state, $branch);

        return view('admin-main-view')->with([
            'attendanceRegExists' => $attendanceRegExists,
            'StatesData'          => $StatesData,
            'page'                => "HaryanaForms.Haryan_Form6_listing",
            'selectedState'       => $state,
            'selectedBranch'      => $branch,
        ]);
    }
    
private function QueterlycheckDataExists($state = null, $branchSelect = null)
    {
        $rows = DB::table('monthly_attendance_records as mar')
            ->join('company_branch as cb', 'cb.branch_entity_id', '=', 'mar.branch_entity_id')
            ->join('company as c', 'c.company_id', '=', 'cb.company_id')
            ->join('states as s', 'cb.branch_state_id', '=', 's.id')
            ->join('state_wise_forms as swf', function($j) {
                $j->on('swf.state_id', '=', 's.id')
                ->where('swf.form_prefix', 'like', '%F6%');
            })
            ->leftJoin('pdf_registrations as pg', function ($join) {
                $join->on('pg.branch_id', '=', 'cb.branch_entity_id')
                    ->where('pg.formtype', 'Haryan_Form6')
                    ->where('pg.is_active', 1);
            })
            ->when($state, fn($q) => $q->where('cb.branch_state_id', $state))
            ->when($branchSelect, fn($q) => $q->where('cb.branch_entity_id', $branchSelect))
            ->where('mar.is_active', 1)
            ->select([
                'mar.monthly_start_date',
                'mar.branch_entity_id',
                'cb.branch_name',
                'cb.branch_prefix',
                'c.company_name',
                's.id as state_id',
                'swf.form_name',
                'pg.registered_url',
                'pg.formdate',
                'pg.update_record_date',
                'pg.insert_record_date',
            ])
            ->get()
            ->map(function($r){
                $c = Carbon::parse($r->monthly_start_date);
                $r->year     = $c->year;
                $r->month_no = $c->month;
                return $r;
            });

        $rows = $rows->unique(fn($i) => $i->branch_entity_id.'-'.$i->year.'-'.$i->month_no);

        $grouped = $rows->groupBy(['year','state_id','company_name','branch_entity_id']);

        $result = [];

        foreach ($grouped as $year => $states) {
            foreach ($states as $stateId => $companies) {
                foreach ($companies as $companyName => $branches) {
                    foreach ($branches as $branchId => $items) {
                        $first = $items->first();

                        $aprToSepUrl = null;
                        $octToMarUrl = null;

                    
                            if ($first->month_no >= 4 && $first->month_no <= 9) {
                                $aprToSepUrl = $first->registered_url;
                            } elseif ($first->month_no == 10 || $first->month_no <= 3) {
                                $octToMarUrl = $first->registered_url;
                            }
                        

                             // ✔ APRIL → SEPTEMBER (4–9)
                            $aprilSep = $items->contains(fn($r) => $r->month_no >= 4 && $r->month_no <= 9)
                                ? 4
                                : null;

                            // ✔ OCTOBER → MARCH (10–12 or 1–3)
                            $octMar = $items->contains(fn($r) => $r->month_no >= 10 || $r->month_no <= 3)
                                ? 10
                                : null;

                            // ✔ separate year variable
                            $finalYear = $year;

                        $result[$year][$companyName][$branchId] = [
                            'state_id'         => $stateId,
                            'branch_id'        => $branchId,
                            'branch_name'      => $first->branch_name,
                            'branch_prefix'    => $first->branch_prefix,
                            'form_name'        => $first->form_name,
                            'april_to_sep'   => $aprilSep,
                            'oct_to_mar'     => $octMar,
                            'april_to_sep_url' => $aprToSepUrl,
                            'oct_to_mar_url'   => $octToMarUrl,
                            'year'             => $year,
                        ];
                    }
                }
            }
        }

        return $result;
    }

    /**
     * ----------------------------------------------------------
     * Check Attendance Data Exist
     * ----------------------------------------------------------
     */

            private function checkDataExists($state = null, $branchSelect = null)
        {
            // Fetch attendance records
            $attendanceReg = DB::table('monthly_attendance_records as mar')
                ->join('company_branch as cb', 'cb.branch_entity_id', '=', 'mar.branch_entity_id')
                ->join('company as c', 'c.company_id', '=', 'cb.company_id')
                ->join('states as s', 'cb.branch_state_id', '=', 's.id')
                ->leftJoin('state_wise_forms as swf', function($join) {
                    $join->on('swf.state_id', '=', 's.id')
                        ->where('swf.form_prefix', 'LIKE', '%__CF%'); // only FC forms
                })
                ->leftJoin('pdf_registrations as pg', function ($join) {
                    $join->on('pg.branch_id', '=', 'cb.branch_entity_id')
                        ->where('pg.formtype', 'Haryan_FormBSFC')
                        ->where('pg.is_active', 1);
                })
                ->when($state, fn($q) => $q->where('cb.branch_state_id', $state))
                ->when($branchSelect, fn($q) => $q->where('cb.branch_entity_id', $branchSelect))
                ->where('mar.is_active', 1)
                ->select([
                    'mar.monthly_start_date',
                    'mar.branch_entity_id',
                    'cb.branch_name',
                    'cb.branch_prefix',
                    'c.company_name',
                    's.state_name',
                    's.id as state_id',
                    'swf.form_name',
                    'swf.form_prefix',
                    'pg.registered_url',
                    'pg.update_record_date',
                    'pg.insert_record_date',
                ])
                ->get();

            // Add month-year field (YYYY-MM)
            $attendanceReg = $attendanceReg->map(function($row){
                $row->month_year = Carbon::parse($row->monthly_start_date)->format('Y-m');
                return $row;
            });

            // Remove duplicates by branch + month-year
            $unique = $attendanceReg->unique(fn($item) => $item->branch_entity_id . '-' . $item->month_year);

            // Group by state
            $grouped = $unique->groupBy('state_id');

            // Build final structure
            $result = $grouped->map(function ($stateGroup, $stateId) {

                return [
                    'state_id'   => $stateId,
                    'state_name' => $stateGroup->first()->state_name,

                    'branches' => $stateGroup->groupBy('branch_entity_id')->map(function ($branchGroup) {

                        $first = $branchGroup->first();

                        $monthlyRecords = $branchGroup->groupBy('month_year')->map(function ($monthGroup) {

                            $item = $monthGroup->first();
                            $monthYear = $item->month_year;

                            // Keep FC forms only
                            $forms = $monthGroup->filter(fn($x) => str_contains($x->form_prefix, 'CF'))
                                ->map(fn($x) => [
                                    'form_name'   => $x->form_name,
                                    'form_prefix' => $x->form_prefix,
                                ])
                                ->unique('form_prefix')
                                ->values();

                            // Month-wise registered URL
                            $registeredUrl = !empty($item->registered_url)
                                ? ltrim(parse_url($item->registered_url, PHP_URL_PATH), '/')
                                : null;

                            return [
                                'month_year'      => $monthYear,
                                'formatted_month' => Carbon::createFromFormat('Y-m', $monthYear)->format('F Y'),
                                'forms'           => $forms,
                                'registered_url'  => $registeredUrl,
                            ];
                        })->sortKeys()->values();

                        return [
                            'branch_entity_id' => $first->branch_entity_id,
                            'branch_name'      => $first->branch_name,
                            'branch_prefix'    => $first->branch_prefix,
                            'company_name'     => $first->company_name,
                            'monthly_attendance_records' => $monthlyRecords,
                        ];

                    })->values(),
                ];
            })->values();

            return $result;
        }


    /**
     * ----------------------------------------------------------
     * FORM-B / FSC PDF GENERATION (EMPTY SHELL)
     * ----------------------------------------------------------
     */
            public function generateFomBSFC($stateId, $branchId, $month, $year)
        {
            // 1) GET ELIGIBLE LEAVE TYPES (who is eligible for SL/CL/FH)
            $eligibleLeavesRaw = EmpCompanyTable::join('company_branch','emp_company_table.company_branch_id','=','company_branch.branch_entity_id')
                ->join('policy_groups','emp_company_table.policy_group_id','=','policy_groups.id')
                ->join('policy_group_leave_types as pglts','policy_groups.id','=','pglts.policy_group_id')
                ->join('company_leave_policies as clp','pglts.company_leave_policy_id','=','clp.id')
                ->join('leave_types as lt','clp.leave_type_id','=','lt.id')
                ->join('company as c', 'emp_company_table.company_id', '=', 'c.company_id')
                ->join('employee_personal_details as epd', 'epd.emp_per_id', '=', 'emp_company_table.employee_personal_id')
                ->join('emp_jobs_dept_detail as ejd', 'ejd.employee_personal_id', '=', 'epd.emp_per_id')
                ->where('company_branch.branch_state_id', $stateId)
                ->where('emp_company_table.company_branch_id', $branchId)
                ->where('emp_company_table.is_active', 1)
                ->whereIn('lt.name', ['Festival Holiday','Casual Leave','Sick Leave'])
                ->select(
                    'emp_company_table.employee_id',
                    'lt.name as leave_type',
                    'emp_company_table.company_id',
                    'c.company_name',
                    'emp_company_table.company_branch_id',
                    'company_branch.branch_name',
                    'company_branch.branch_address',
                    'company_branch.location_code',
                    'ejd.group_date_of_joining'
                )
                ->get();

            // Map eligible leaves to simple format: [ employee_id => ['SL'=>1,'CL'=>1,'FH'=>1] ]
            $eligibleLeaves = $eligibleLeavesRaw
                ->groupBy('employee_id')
                ->map(function($items) {
                    $map = [];
                    foreach ($items as $it) {
                        if (stripos($it->leave_type, 'sick') !== false) $map['SL'] = 1;
                        if (stripos($it->leave_type, 'casual') !== false) $map['CL'] = 1;
                        if (stripos($it->leave_type, 'festival') !== false) $map['FH'] = 1;
                    }
                    // ensure keys exist even if not present
                    $map += ['SL' => 0, 'CL' => 0, 'FH' => 0];
                    return $map;
                });

            // 2) GET USED LEAVES FROM ATTENDANCE (for the requested month/year)
            $usedLeavesRaw = DB::table('monthly_attendance_records as mar')
                ->join('company_branch as cb', 'mar.branch_entity_id', '=', 'cb.branch_entity_id')
                ->join('daily_attendance_register as dar', 'dar.employee_id', '=', 'mar.employee_id')
                ->join('emp_company_table as ect', 'ect.employee_personal_id', '=', 'mar.employee_id')
                ->join('company as c', 'ect.company_id', '=', 'c.company_id')
                ->join('employee_personal_details as epd', 'epd.emp_per_id', '=', 'mar.employee_id')
                ->join('emp_jobs_dept_detail as ejd', 'ejd.employee_personal_id', '=', 'epd.emp_per_id')
                ->where('cb.branch_state_id', $stateId)
                ->where('cb.branch_entity_id', $branchId)
                ->whereMonth('mar.monthly_start_date', $month)
                ->whereYear('mar.monthly_start_date', $year)
                ->whereIn('dar.attendance_status', ['CL', 'SL', 'FH'])
                ->select(
                    'ect.employee_id',
                    'dar.attendance_status as leave_code',
                    DB::raw("DATE_FORMAT(dar.attendance_date, '%Y-%m-%d') as attendance_date"),
                    'mar.remarks',
                    'mar.eages_fixed_including_vda',
                    'ect.company_id',
                    'c.company_name',
                    'ect.company_branch_id',
                    'cb.branch_name',
                    'cb.branch_address',
                    'cb.location_code',
                    DB::raw("TRIM(CONCAT(COALESCE(epd.title,''),' . ', COALESCE(epd.first_name,''),' ',COALESCE(epd.middle_name,''),' ',COALESCE(epd.last_name,''))) as fullname")
                )
                ->get()
                ->groupBy('employee_id');

            // Normalize used leaves per employee into a helper array
            $usedLeaves = [];
            foreach ($usedLeavesRaw as $empId => $records) {
                $slDates = $records->where('leave_code', 'SL')->pluck('attendance_date')->filter()->values()->toArray();
                $clDates = $records->where('leave_code', 'CL')->pluck('attendance_date')->filter()->values()->toArray();
                $fhDates = $records->where('leave_code', 'FH')->pluck('attendance_date')->filter()->values()->toArray();
                $allDates = array_values(array_unique(array_merge($slDates, $clDates, $fhDates)));
                sort($allDates);

                $lastRecord = $records->last();
                $last_remark = $lastRecord->remarks ?? 'NIL';
                $eages_fixed = $lastRecord->eages_fixed_including_vda ?? null;
                $eages_flag = is_null($eages_fixed) ? 'NIL' : (is_numeric($eages_fixed) ? (($eages_fixed > 21000) ? 'NO' : 'YES') : ($eages_fixed ?: 'NIL'));
                $fullname = $lastRecord->fullname ?? 'NIL';

                $usedLeaves[$empId] = [
                    'dateswith_employeedate' => !empty($allDates) ? implode(',', $allDates) : '',
                    'SLdates' => !empty($slDates) ? implode(',', $slDates) : '',
                    'CLdates' => !empty($clDates) ? implode(',', $clDates) : '',
                    'FHdates' => !empty($fhDates) ? implode(',', $fhDates) : '',
                    'last_remark' => $last_remark ?: 'NIL',
                    'eages_fixed_including_vda' => $eages_flag,
                    'fullname' => $fullname,
                ];
            }

            // 3) BUILD FINAL HIERARCHICAL STRUCTURE (company -> branch -> employees)
            $finalData = [];
            $sampleRow = $eligibleLeavesRaw->first() ?? $usedLeavesRaw->first();

            foreach ($eligibleLeaves as $empId => $leaveTypes) {
                $used = $usedLeaves[$empId] ?? [
                    'dateswith_employeedate' => '',
                    'SLdates' => '',
                    'CLdates' => '',
                    'FHdates' => '',
                    'last_remark' => 'NIL',
                    'eages_fixed_including_vda' => 'NIL',
                    'fullname' => $sampleRow ? ($sampleRow->fullname ?? 'NIL') : 'NIL',
                ];

                // Fetch company/branch info from eligible leaves
                $sample = $eligibleLeavesRaw->firstWhere('employee_id', $empId) ?: $eligibleLeavesRaw->first();
                $companyId = $sample->company_id ?? 'NIL';
                $branchIdSample = $sample->company_branch_id ?? 'NIL';

                // Get DOJ from eligible employee details
                $date_of_joining = isset($sample->group_date_of_joining) ? Carbon::parse($sample->group_date_of_joining)->format('d M Y') : 'NIL';

                // Initialize company container
                if (!isset($finalData[$companyId])) {
                    $finalData[$companyId] = [
                        'company_name' => $sample->company_name ?? 'NIL',
                        'company_address' => $sample->branch_address ?? 'NIL',
                        'branches' => []
                    ];
                }

                // Initialize branch container
                if (!isset($finalData[$companyId]['branches'][$branchIdSample])) {
                    $finalData[$companyId]['branches'][$branchIdSample] = [
                        'branch_name' => $sample->branch_name ?? 'NIL',
                        'branch_address' => $sample->branch_address ?? 'NIL',
                        'location_code' => $sample->location_code ?? 'NIL',
                        'year' => $year ?? 'NIL',
                        'month' => Carbon::createFromDate($year, $month, 1)->format('F'),
                        'employees' => []
                    ];
                }

                // Add employee entry with eligible and used leaves
                $finalData[$companyId]['branches'][$branchIdSample]['employees'][$empId] = [
                    'eligible' => $leaveTypes + ['SL' => 0, 'CL' => 0, 'FH' => 0],
                    'used' => [
                        'dateswith_employeedate' => $used['dateswith_employeedate'],
                        'SLdates' => $used['SLdates'],
                        'CLdates' => $used['CLdates'],
                        'FHdates' => $used['FHdates'],
                        'last_remark' => $used['last_remark'],
                        'eages_fixed_including_vda' => $used['eages_fixed_including_vda'],
                        'fullname' => $used['fullname'],
                        'date_of_joining' => $date_of_joining, // now from eligibleLeavesRaw
                    ]
                ];
            }

            // Convert branches from associative by id to indexed array
            foreach ($finalData as $cId => $cData) {
                $finalData[$cId]['branches'] = array_values($finalData[$cId]['branches']);
                foreach ($finalData[$cId]['branches'] as $bIndex => $branch) {
                    $finalData[$cId]['branches'][$bIndex]['employees'] = (object) $branch['employees'];
                }
            }

            // Generate PDF
            $pdf = PDF::loadView('HaryanaForms.haryan_form_B', [
                'finalData' => $finalData
            ])->setPaper('a4', 'landscape');

            return $pdf->stream('FormB.pdf');
        }


      public function CollectDataFom6($stateId, $branchId, $month, $year)
{
    // Fetch data from multiple tables
    $usedLeavesRaw = DB::table('monthly_attendance_records as mar')
        ->leftJoin('pay_register as pr', 'pr.employee_id', '=', 'mar.employee_id')
        ->leftJoin('sub_pay_reg as spr', 'spr.employee_id', '=', 'pr.employee_id')
        ->leftJoin('company_branch as cb', 'mar.branch_entity_id', '=', 'cb.branch_entity_id')
        ->leftJoin('emp_company_table as ect', 'ect.employee_personal_id', '=', 'mar.employee_id')
        ->leftJoin('company_entity as ce', 'ce.company_entity_id', '=', 'cb.company_entity_id')
        ->leftJoin('company as c', 'ect.company_id', '=', 'c.company_id')
        ->leftJoin('employee_personal_details as epd', 'epd.emp_per_id', '=', 'mar.employee_id')
        ->leftJoin('emp_jobs_dept_detail as ejd', 'ejd.employee_personal_id', '=', 'epd.emp_per_id')
        ->leftJoin('department as dp', 'dp.department_id', '=', 'ejd.department')
        ->leftJoin('designation as ds', 'ds.designation_id', '=', 'ejd.designation')
        ->where('cb.branch_state_id', $stateId)
        ->where('cb.branch_entity_id', $branchId)
        ->when($month == 4, function($q) use ($year) {
            $q->whereBetween(DB::raw('MONTH(mar.monthly_start_date)'), [4, 9])
              ->whereYear('mar.monthly_start_date', $year);
        })
        ->when($month == 10, function($q) use ($year) {
            $q->where(function($q2) use ($year) {
                $q2->whereBetween(DB::raw('MONTH(mar.monthly_start_date)'), [10, 12])
                   ->whereYear('mar.monthly_start_date', $year)
                   ->orWhere(function($q3) use ($year) {
                       $q3->whereBetween(DB::raw('MONTH(mar.monthly_start_date)'), [1, 3])
                          ->whereYear('mar.monthly_start_date', $year + 1);
                   });
            });
        })
        ->select([
            'ect.employee_id',
            DB::raw("CONCAT_WS(' ', epd.first_name, epd.middle_name, epd.last_name) AS fullname"),
            'ejd.esi_no as employee_esi',
            'ejd.group_date_of_joining',
            'mar.eages_fixed_including_vda',
            'cb.branch_name',
            'cb.branch_prefix',
            'cb.branch_address',
            'dp.department_name',
            'ds.designation_name',
            'mar.monthly_start_date',
            'c.company_name',
            'c.company_address',
            'cb.location_code',
            'ce.esic_number as esi_code',
            'mar.no_of_payable_days',
            'spr.EARNED_WAGES_TOTAL',
        ])
        ->orderBy('ect.employee_id')
        ->orderBy('mar.monthly_start_date')
        ->get();

    $details = $usedLeavesRaw->groupBy('branch_name')->map(function ($branchItems) use ($month, $year) {

        $first = $branchItems->first();

        // Contribution period
        $fromValue = $month == 4 ? "April {$year}" :
                     ($month == 10 ? "October {$year}" :
                     Carbon::parse("{$year}-{$month}-01")->format('F Y'));

        $toValue   = $month == 4 ? "September {$year}" :
                     ($month == 10 ? "March " . ($year + 1) :
                     Carbon::parse("{$year}-{$month}-01")->format('F Y'));

        // Period months array
        $fromMonth = Carbon::parse($fromValue)->month;
        $toMonth   = Carbon::parse($toValue)->month;
        $fromYear  = Carbon::parse($fromValue)->year;
        $toYear    = Carbon::parse($toValue)->year;

        $periodMonths = [];
        $current = Carbon::create($fromYear, $fromMonth, 1);

        while ($current->lessThanOrEqualTo(Carbon::create($toYear, $toMonth, 1))) {
            $periodMonths[] = $current->format('F');
            $current->addMonth();
        }

        // EMPLOYEES
        $employees = $branchItems->groupBy('employee_id')->map(function ($empItems) {

            $firstEmp = $empItems->first();

            // Month-wise data
            $months = $empItems->groupBy(function($x){
                return Carbon::parse($x->monthly_start_date)->format('F');
            })->map(function($monthItems) {
                $m = $monthItems->first();
                $contribution = round($m->EARNED_WAGES_TOTAL * 0.0075, 2);
                return [
                    'monthly_start_date'        => $m->monthly_start_date,
                    'no_of_payable_days'        => $m->no_of_payable_days,
                    'earned_wages_total'        => $m->EARNED_WAGES_TOTAL,
                    'employeeshareContribution' => $contribution,
                ];
            });

            // Employee totals
            $totalPayableDays  = $months->sum(fn($m) => $m['no_of_payable_days']);
            $totalWages        = $months->sum(fn($m) => $m['earned_wages_total']);
            $totalContribution = $months->sum(fn($m) => $m['employeeshareContribution']);

            return [
                'employee_id'               => $firstEmp->employee_id,
                'fullname'                  => $firstEmp->fullname,
                'employee_esi'              => $firstEmp->employee_esi,
                'group_date_of_joining'     => Carbon::parse($firstEmp->group_date_of_joining)->format('d F Y'),
                'eages_fixed_including_vda' => $firstEmp->eages_fixed_including_vda,
                'employeeshareContribution' => round($firstEmp->eages_fixed_including_vda * 0.0075, 2),
                'department_name'           => $firstEmp->department_name,
                'designation_name'          => $firstEmp->designation_name,
                'months'                    => $months,
                'totalPayableDays'          => $totalPayableDays,
                'totalWages'                => $totalWages,
                'totalContribution'         => $totalContribution,
            ];

        })->values();

        // BRANCH totals
        $branchTotalPayableDays  = $employees->sum(fn($emp) => $emp['totalPayableDays']);
        $branchTotalWages        = $employees->sum(fn($emp) => $emp['totalWages']);
        $branchTotalContribution = $employees->sum(fn($emp) => $emp['totalContribution']);
        $branchEmployeerContribution = round($branchTotalWages * 0.0325, 2);
        $branchGrandtotal = $branchTotalContribution + $branchEmployeerContribution;
        $monthWiseTotals = [];
        $monthwiseEmployeeShare = [];
        $employerTotals = [];
        $employerShare = [];
        $grandTotalWagesPerMonth = [];
        $grandTotalEmployeeSharePerMonth = [];

        foreach ($periodMonths as $pMonth) {

            $monthWiseTotals[$pMonth] = $employees->sum(function($emp) use ($pMonth) {
                return $emp['months'][$pMonth]['earned_wages_total'] ?? 0;
            });

            $monthwiseEmployeeShare[$pMonth] = $employees->sum(function($emp) use ($pMonth) {
                return $emp['months'][$pMonth]['employeeshareContribution'] ?? 0;
            });

            $employerTotals[$pMonth] = $monthWiseTotals[$pMonth];

            $employerShare[$pMonth] = round($monthWiseTotals[$pMonth] * 0.0325, 2);

            $grandTotalWagesPerMonth[$pMonth] =
                $monthWiseTotals[$pMonth] + $employerTotals[$pMonth];

            $grandTotalEmployeeSharePerMonth[$pMonth] =
                $monthwiseEmployeeShare[$pMonth] + $employerShare[$pMonth];
        }

        return [
            'branch_name'              => $first->branch_name,
            'branch_prefix'            => $first->branch_prefix,
            'branch_address'           => $first->branch_address,
            'company_name'             => $first->company_name,
            'company_address'          => $first->company_address,
            'location_code'            => $first->location_code,
            'esi_code'                 => $first->esi_code,
            'periodMonths'             => $periodMonths,
            'Contribution_Period_From' => $fromValue,
            'Contribution_Period_To'   => $toValue,
            'employees'                => $employees,
            'branchTotalPayableDays'   => $branchTotalPayableDays,
            'branchTotalWages'         => $branchTotalWages,
            'branchTotalContribution'  => $branchTotalContribution,
            'branchEmployeerContribution' => $branchEmployeerContribution,
            'branchGrandtotal'         =>$branchGrandtotal,

            'monthWiseTotals'          => $monthWiseTotals,
            'monthwiseEmployeeShare'   => $monthwiseEmployeeShare,
            'employerTotals'           => $employerTotals,
            'employerShare'            => $employerShare,

            'grandTotalWages'          => $grandTotalWagesPerMonth,
            'grandTotalEmployeeShare'  => $grandTotalEmployeeSharePerMonth,
        ];

    })->values();

    return $details;
}


public function generateFom6($stateId, $branchId, $month, $year)
{
    $details = $this->CollectDataFom6($stateId, $branchId, $month, $year);

    $pdf = PDF::loadView('HaryanaForms.haryan_form6', [
        'details' => $details
    ])->setPaper('a1', 'landscape');

    return $pdf->stream('FormB.pdf');
}




        public function Processdfgenerateform6(Request $request)
            {

                $branch_wise_download = $request->input('branch_wise_downoload', 0); // default 0 if not passed
                $branch_entity_id = $request->branch_entity_id;
                $year = $request->year;
                $month = $request->month;
                $state_id = $request->state_id;

                $details = $this->CollectDataFom6($state_id, $branch_entity_id, $month, $year);
                $form = $this->getFirstActiveAttendanceForm($state_id, "F6");
                if (!$form) {
                    return back()->withErrors(['error' => 'No active forms found for this state.']);
                }

                $pdfViewName = "{$form->directory_name}.{$form->html_form_name}";
                $paperSize = $form->paper_size;
                $orientation = $form->orientation;

                $data = [
                    'details' => $details,
                    'is_pdf' => true,
                ];

                if (!empty($pdfViewName)) {
                    $pdfContent = \PDF::loadView($pdfViewName, $data)
                        ->setPaper($paperSize, $orientation)
                        ->output();

                    $filename = "{$month}_{$year}.pdf";
                    $folderPath = "state/{$state_id}/{$branch_entity_id}/Haryan_Form6/";

                    $uploadedFiles = $this->S3FileUploadController->uploadRawFile([
                        [
                            'content' => $pdfContent,
                            'foldername' => $folderPath,
                            'fileName' => $filename,
                            'document_type' => 'Haryan_Form6',
                        ]
                    ], 'Haryan_Form6', $branch_entity_id);

                    if ((int)$branch_wise_download === 1) {
                        return $uploadedFiles;
                    } else {
                        if (empty($uploadedFiles[0]['url'])) {
                            return back()->withErrors(['error' => 'PDF upload to S3 failed.']);
                        }
                        $pdfUrl = $uploadedFiles[0]['url'];
                        $pdfPath = ltrim(parse_url($pdfUrl, PHP_URL_PATH), '/');

                        // Store as YYYY-00-00 so month/day are ignored
                        $fromdate = "{$year}-{$month}-00";
                        $formType = 'Haryan_Form6';    
                        $existingPdf = DB::table('pdf_registrations')
                            ->where('branch_id', $branch_entity_id)
                            ->where('formtype', $formType)
                            ->whereYear('formdate', $year)
                            ->first();

                        $registrationData = [
                            'branch_id' => $branch_entity_id,
                            'formtype' => $formType,
                            'registered_url' => $pdfPath,
                            'state_id' => $state_id,
                            'formdate' => $fromdate,
                            'is_active' => 1,
                            'updated_at' => now(),
                            'update_record_date' => null,
                            'insert_record_date' => null,
                        ];

                        if ($existingPdf) {
                            DB::table('pdf_registrations')
                                ->where('pdf_registration_id', $existingPdf->pdf_registration_id)
                                ->update($registrationData);
                        } else {
                            $registrationData['created_at'] = now();
                            DB::table('pdf_registrations')->insert($registrationData);
                        }
                    }

                    return [
                        'status' => true,
                        'message' => 'Haryan_Form6 generated successfully.',
                    ];
                }
            }






    public function CollectFomBSFC($stateId, $branchId, $month, $year)
        {
            // 1) GET ELIGIBLE LEAVE TYPES (who is eligible for SL/CL/FH)
            $eligibleLeavesRaw = EmpCompanyTable::join('company_branch','emp_company_table.company_branch_id','=','company_branch.branch_entity_id')
                ->join('policy_groups','emp_company_table.policy_group_id','=','policy_groups.id')
                ->join('policy_group_leave_types as pglts','policy_groups.id','=','pglts.policy_group_id')
                ->join('company_leave_policies as clp','pglts.company_leave_policy_id','=','clp.id')
                ->join('leave_types as lt','clp.leave_type_id','=','lt.id')
                ->join('company as c', 'emp_company_table.company_id', '=', 'c.company_id')
                ->join('employee_personal_details as epd', 'epd.emp_per_id', '=', 'emp_company_table.employee_personal_id')
                ->join('emp_jobs_dept_detail as ejd', 'ejd.employee_personal_id', '=', 'epd.emp_per_id')
                ->where('company_branch.branch_state_id', $stateId)
                ->where('emp_company_table.company_branch_id', $branchId)
                ->where('emp_company_table.is_active', 1)
                ->whereIn('lt.name', ['Festival Holiday','Casual Leave','Sick Leave'])
                ->select(
                    'emp_company_table.employee_id',
                    'lt.name as leave_type',
                    'emp_company_table.company_id',
                    'c.company_name',
                    'emp_company_table.company_branch_id',
                    'company_branch.branch_name',
                    'company_branch.branch_address',
                    'company_branch.location_code',
                    'ejd.group_date_of_joining'
                )
                ->get();

            // Map eligible leaves to simple format: [ employee_id => ['SL'=>1,'CL'=>1,'FH'=>1] ]
            $eligibleLeaves = $eligibleLeavesRaw
                ->groupBy('employee_id')
                ->map(function($items) {
                    $map = [];
                    foreach ($items as $it) {
                        if (stripos($it->leave_type, 'sick') !== false) $map['SL'] = 1;
                        if (stripos($it->leave_type, 'casual') !== false) $map['CL'] = 1;
                        if (stripos($it->leave_type, 'festival') !== false) $map['FH'] = 1;
                    }
                    // ensure keys exist even if not present
                    $map += ['SL' => 0, 'CL' => 0, 'FH' => 0];
                    return $map;
                });

            // 2) GET USED LEAVES FROM ATTENDANCE (for the requested month/year)
            $usedLeavesRaw = DB::table('monthly_attendance_records as mar')
                ->join('company_branch as cb', 'mar.branch_entity_id', '=', 'cb.branch_entity_id')
                ->join('daily_attendance_register as dar', 'dar.employee_id', '=', 'mar.employee_id')
                ->join('emp_company_table as ect', 'ect.employee_personal_id', '=', 'mar.employee_id')
                ->join('company as c', 'ect.company_id', '=', 'c.company_id')
                ->join('employee_personal_details as epd', 'epd.emp_per_id', '=', 'mar.employee_id')
                ->join('emp_jobs_dept_detail as ejd', 'ejd.employee_personal_id', '=', 'epd.emp_per_id')
                ->where('cb.branch_state_id', $stateId)
                ->where('cb.branch_entity_id', $branchId)
                ->whereMonth('mar.monthly_start_date', $month)
                ->whereYear('mar.monthly_start_date', $year)
                ->whereIn('dar.attendance_status', ['CL', 'SL', 'FH'])
                ->select(
                    'ect.employee_id',
                    'dar.attendance_status as leave_code',
                    DB::raw("DATE_FORMAT(dar.attendance_date, '%Y-%m-%d') as attendance_date"),
                    'mar.remarks',
                    'mar.eages_fixed_including_vda',
                    'ect.company_id',
                    'c.company_name',
                    'ect.company_branch_id',
                    'cb.branch_name',
                    'cb.branch_address',
                    'cb.location_code',
                    DB::raw("TRIM(CONCAT(COALESCE(epd.title,''),' . ', COALESCE(epd.first_name,''),' ',COALESCE(epd.middle_name,''),' ',COALESCE(epd.last_name,''))) as fullname")
                )
                ->get()
                ->groupBy('employee_id');

            // Normalize used leaves per employee into a helper array
            $usedLeaves = [];
            foreach ($usedLeavesRaw as $empId => $records) {
                $slDates = $records->where('leave_code', 'SL')->pluck('attendance_date')->filter()->values()->toArray();
                $clDates = $records->where('leave_code', 'CL')->pluck('attendance_date')->filter()->values()->toArray();
                $fhDates = $records->where('leave_code', 'FH')->pluck('attendance_date')->filter()->values()->toArray();
                $allDates = array_values(array_unique(array_merge($slDates, $clDates, $fhDates)));
                sort($allDates);

                $lastRecord = $records->last();
                $last_remark = $lastRecord->remarks ?? 'NIL';
                $eages_fixed = $lastRecord->eages_fixed_including_vda ?? null;
                $eages_flag = is_null($eages_fixed) ? 'NIL' : (is_numeric($eages_fixed) ? (($eages_fixed > 21000) ? 'NO' : 'YES') : ($eages_fixed ?: 'NIL'));
                $fullname = $lastRecord->fullname ?? 'NIL';

                $usedLeaves[$empId] = [
                    'dateswith_employeedate' => !empty($allDates) ? implode(',', $allDates) : '',
                    'SLdates' => !empty($slDates) ? implode(',', $slDates) : '',
                    'CLdates' => !empty($clDates) ? implode(',', $clDates) : '',
                    'FHdates' => !empty($fhDates) ? implode(',', $fhDates) : '',
                    'last_remark' => $last_remark ?: 'NIL',
                    'eages_fixed_including_vda' => $eages_flag,
                    'fullname' => $fullname,
                ];
            }

            // 3) BUILD FINAL HIERARCHICAL STRUCTURE (company -> branch -> employees)
            $finalData = [];
            $sampleRow = $eligibleLeavesRaw->first() ?? $usedLeavesRaw->first();

            foreach ($eligibleLeaves as $empId => $leaveTypes) {
                $used = $usedLeaves[$empId] ?? [
                    'dateswith_employeedate' => '',
                    'SLdates' => '',
                    'CLdates' => '',
                    'FHdates' => '',
                    'last_remark' => 'NIL',
                    'eages_fixed_including_vda' => 'NIL',
                    'fullname' => $sampleRow ? ($sampleRow->fullname ?? 'NIL') : 'NIL',
                ];

                // Fetch company/branch info from eligible leaves
                $sample = $eligibleLeavesRaw->firstWhere('employee_id', $empId) ?: $eligibleLeavesRaw->first();
                $companyId = $sample->company_id ?? 'NIL';
                $branchIdSample = $sample->company_branch_id ?? 'NIL';

                // Get DOJ from eligible employee details
                $date_of_joining = isset($sample->group_date_of_joining) ? Carbon::parse($sample->group_date_of_joining)->format('d M Y') : 'NIL';

                // Initialize company container
                if (!isset($finalData[$companyId])) {
                    $finalData[$companyId] = [
                        'company_name' => $sample->company_name ?? 'NIL',
                        'company_address' => $sample->branch_address ?? 'NIL',
                        'branches' => []
                    ];
                }

                // Initialize branch container
                if (!isset($finalData[$companyId]['branches'][$branchIdSample])) {
                    $finalData[$companyId]['branches'][$branchIdSample] = [
                        'branch_name' => $sample->branch_name ?? 'NIL',
                        'branch_address' => $sample->branch_address ?? 'NIL',
                        'location_code' => $sample->location_code ?? 'NIL',
                        'year' => $year ?? 'NIL',
                        'month' => Carbon::createFromDate($year, $month, 1)->format('F'),
                        'employees' => []
                    ];
                }

                // Add employee entry with eligible and used leaves
                $finalData[$companyId]['branches'][$branchIdSample]['employees'][$empId] = [
                    'eligible' => $leaveTypes + ['SL' => 0, 'CL' => 0, 'FH' => 0],
                    'used' => [
                        'dateswith_employeedate' => $used['dateswith_employeedate'],
                        'SLdates' => $used['SLdates'],
                        'CLdates' => $used['CLdates'],
                        'FHdates' => $used['FHdates'],
                        'last_remark' => $used['last_remark'],
                        'eages_fixed_including_vda' => $used['eages_fixed_including_vda'],
                        'fullname' => $used['fullname'],
                        'date_of_joining' => $date_of_joining, // now from eligibleLeavesRaw
                    ]
                ];
            }

            // Convert branches from associative by id to indexed array
            foreach ($finalData as $cId => $cData) {
                $finalData[$cId]['branches'] = array_values($finalData[$cId]['branches']);
                foreach ($finalData[$cId]['branches'] as $bIndex => $branch) {
                    $finalData[$cId]['branches'][$bIndex]['employees'] = (object) $branch['employees'];
                }
            }

         return $finalData;
        }




        public function ProcessdfgenerateformBSFC(Request $request)
            {
                $branch_wise_download = $request->input('branch_wise_downoload', 0); // default 0 if not passed
                $branch_entity_id = $request->branch_entity_id;
                $year = $request->year;
                $month = $request->month;
                $state_id = $request->state_id;

                // Fetch the data for form B
                $finalData = $this->CollectFomBSFC($state_id, $branch_entity_id, $month, $year);
                $form = $this->getFirstActiveAttendanceForm($state_id, "CF");
                if (!$form) {
                    return back()->withErrors(['error' => 'No active forms found for this state.']);
                }

                $pdfViewName = "{$form->directory_name}.{$form->html_form_name}";
                $paperSize = $form->paper_size;
                $orientation = $form->orientation;

                $data = [
                    'finalData' => $finalData,
                    'is_pdf' => true,
                ];

                if (!empty($pdfViewName)) {
                    $pdfContent = \PDF::loadView($pdfViewName, $data)
                        ->setPaper($paperSize, $orientation)
                        ->output();

                    $filename = "{$month}_{$year}.pdf";
                    $folderPath = "state/{$state_id}/{$branch_entity_id}/Haryan_FormBSFC/";

                    $uploadedFiles = $this->S3FileUploadController->uploadRawFile([
                        [
                            'content' => $pdfContent,
                            'foldername' => $folderPath,
                            'fileName' => $filename,
                            'document_type' => 'Haryan_FormBSFC',
                        ]
                    ], 'Haryan_FormBSFC', $branch_entity_id);

                    if ((int)$branch_wise_download === 1) {
                        return $uploadedFiles;
                    } else {
                        if (empty($uploadedFiles[0]['url'])) {
                            return back()->withErrors(['error' => 'PDF upload to S3 failed.']);
                        }
                        $pdfUrl = $uploadedFiles[0]['url'];
                        $pdfPath = ltrim(parse_url($pdfUrl, PHP_URL_PATH), '/');

                        // Store as YYYY-00-00 so month/day are ignored
                        $fromdate = "{$year}-{$month}-00";
                        $formType = 'Haryan_FormBSFC';
                        $existingPdf = DB::table('pdf_registrations')
                            ->where('branch_id', $branch_entity_id)
                            ->where('formtype', $formType)
                            ->whereYear('formdate', $year)
                            ->first();

                        $registrationData = [
                            'branch_id' => $branch_entity_id,
                            'formtype' => $formType,
                            'registered_url' => $pdfPath,
                            'state_id' => $state_id,
                            'formdate' => $fromdate,
                            'is_active' => 1,
                            'updated_at' => now(),
                            'update_record_date' => null,
                            'insert_record_date' => null,
                        ];

                        if ($existingPdf) {
                            DB::table('pdf_registrations')
                                ->where('pdf_registration_id', $existingPdf->pdf_registration_id)
                                ->update($registrationData);
                        } else {
                            $registrationData['created_at'] = now();
                            DB::table('pdf_registrations')->insert($registrationData);
                        }
                    }

                    return [
                        'status' => true,
                        'message' => 'Haryan_FormBSFC generated successfully.',
                    ];
                }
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


        }
