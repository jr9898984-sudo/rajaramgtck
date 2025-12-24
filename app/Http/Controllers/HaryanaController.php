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
        S3FileUploadController $S3FileUploadController,
        AllPdfGenrationForms $AllPdfGenrationForms
    ) {
        $this->GeographicEntityController = $GeographicEntityController;
        $this->CompanyHierarchyController = $CompanyHierarchyController;
        $this->S3FileUploadController = $S3FileUploadController;
        $this->AllPdfGenrationForms = $AllPdfGenrationForms;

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
       //    dd($attendanceRegExists);
        return view('admin-main-view')->with([
            'attendanceRegExists' => $attendanceRegExists,
            'StatesData'          => $StatesData,
            'page'                => "HaryanaForms.Haryan_FSC_listing",
            'selectedState'       => $state,
            'selectedBranch'      => $branch,
        ]);
    }



        public function EmployeeRegFormCList(Request $request)
        { 

            $StatesData = $this->CompanyHierarchyController->getStateWiseCompanyHierarchy();

            // Extract inputs
            $state = $request->input('state');
            $branchSelect = $request->input('branch');

            // Check if attendance and pay registers exist
            $attendanceRegExists = $this->checkDataExistsFormC($state, $branchSelect);
            $data = [
                'attendanceRegExists' => $attendanceRegExists,
                'StatesData' => $StatesData,
                'page' => "HaryanaForms.Haryan_formC_listing",
            ];
            // Return the view with the data
            return view('admin-main-view')->with($data);

        }

            public function EmployeeRegListingForm6List(Request $request)
        {
            $StatesData = $this->CompanyHierarchyController->getStateWiseCompanyHierarchy();

            $state     = $request->input('state');
            $branch    = $request->input('branch');
            // Check if monthly attendance exists
            $groupedDataWithPdf = $this->getQuarterlyDataWithPDFs($stateId ?? null, $branchId ?? null);

            return view('admin-main-view')->with([
                'attendanceRegExists' => $groupedDataWithPdf,
                'StatesData'          => $StatesData,
                'page'                => "HaryanaForms.Haryan_Form6_listing",
                'selectedState'       => $state,
                'selectedBranch'      => $branch,
            ]);
        }


        public function checkDataExistsFormC($state, $branchSelect)
        {
        // ✅ 1. Fetch all attendance records with relations
            $attendanceReg = DB::table('monthly_attendance_records as mar')
                ->join('company_branch as cb', 'cb.branch_entity_id', '=', 'mar.branch_entity_id')
                ->join('company as c', 'c.company_id', '=', 'cb.company_id')
                ->join('states as s', 'cb.branch_state_id', '=', 's.id')
                ->when($state, fn($q) => $q->where('cb.branch_state_id', $state))
                ->when($branchSelect, fn($q) => $q->where('cb.branch_entity_id', $branchSelect))
                ->where('mar.is_active', 1)
                ->select([
                    'mar.employee_id',
                    'mar.monthly_start_date',
                    'mar.monthly_end_date',
                    'mar.branch_entity_id',
                    'cb.branch_name',
                    'cb.branch_prefix',
                    'c.company_name',
                    's.state_name',
                    's.id as state_id',
                ])
                ->get();

            // ✅ 2. Split irregular cycles into full months
            $attendanceReg = $this->splitMonthlyCycles($attendanceReg);

            // ✅ 3. Get all PDF registrations (monthly_attendance only)
            $pdfRegistration = DB::table('pdf_registrations')
                ->where('formtype', 'Haryan_FormCE')
                ->where('is_active', 1)
                ->select('branch_id', 'state_id', 'formdate', 'todate', 'registered_url')
                ->get();

            // ✅ 4. Match exact form date range (only exact match, no overlap)
            foreach ($attendanceReg as $rec) {
                $formMatch = $pdfRegistration->first(function ($f) use ($rec) {
                    return $f->formdate === $rec->monthly_start_date &&
                        $f->todate === $rec->monthly_end_date &&
                        $f->branch_id === $rec->branch_entity_id &&
                        $f->state_id === $rec->state_id;
                });

                $rec->registered_url = $formMatch
                    ? ltrim(parse_url($formMatch->registered_url ?? '', PHP_URL_PATH), '/')
                    : null;
            }

            // ✅ 5. Group by state
            $grouped = $attendanceReg->groupBy('state_id');

            // ✅ 6. Fetch forms per state
            $stateForms = StateWiseAllForms::whereIn('state_id', $grouped->keys())
                ->where('form_prefix', 'LIKE', '%__CE%')
                ->select('state_id', 'form_name', 'form_prefix')
                ->get()
                ->groupBy('state_id');

            // ✅ 7. Structure final grouped output
            return $grouped->map(function ($stateGroup, $stateId) use ($stateForms) {
                return [
                    'state_id' => $stateId,
                    'state_name' => $stateGroup->first()->state_name,
                    'branches' => $stateGroup->groupBy('branch_prefix')->map(function ($branchGroup) use ($stateForms, $stateId) {
                        $first = $branchGroup->first();
                        $forms = $stateForms->get($stateId, collect());

                        return [
                            'branch_name' => $first->branch_name,
                            'branch_prefix' => $first->branch_prefix,
                            'branch_entity_id' => $first->branch_entity_id,
                            'company_name' => $first->company_name,
                            'monthly_attendance_recordss' => $branchGroup
                                ->map(function ($item) use ($forms) {
                                    return [
                                        'start_date' => $item->monthly_start_date,
                                        'end_date' => $item->monthly_end_date,
                                        'forms' => $forms,
                                        'registered_url' => $item->registered_url,
                                    ];
                                })
                                ->unique(fn($item) => $item['start_date'] . $item['end_date'])
                                ->sortBy('start_date')
                                ->values(),
                        ];
                    })->values(),
                ];
            })->values();
        }

            public function CheckFormgeneratepdf($stateId, $branchId, $year, $startDateCycle, $endDateCycle)
        {
            $month = date('m', strtotime($startDateCycle));
            $year  = date('Y', strtotime($startDateCycle));

            // 1. Get daily attendance for the branch in the date range
            $attendance = DB::table('daily_attendance_register as dar')
                ->join('monthly_attendance_records as mar', 'dar.employee_id', '=', 'mar.employee_id')
                ->where('mar.branch_entity_id', $branchId)
                ->whereBetween('dar.attendance_date', [$startDateCycle, $endDateCycle])
                ->select(
                    'dar.employee_id as employee_personal_id',
                    'dar.attendance_date',
                    'dar.attendance_status'
                )
                ->orderBy('dar.employee_id')
                ->orderBy('dar.attendance_date')
                ->get();

            // 2. Unique employee IDs
            $employeeIds = $attendance->pluck('employee_personal_id')->unique()->toArray();

            // 3. Format attendance by date
            $formattedAttendance = [];
            foreach ($attendance as $row) {
                $formattedDate = Carbon::parse($row->attendance_date)->format('d F Y');
                $formattedAttendance[$row->employee_personal_id][$formattedDate] = $row->attendance_status;
            }

            // 4. Leave types
            $leaveTypes = ['PL','CL','SL','FH','ML','AL'];

            // 5. OT details
            $otDetails = DB::table('monthly_attendance_records as mar')
                ->whereIn('mar.employee_id', $employeeIds)
                ->whereYear('mar.monthly_start_date', $year)
                ->whereMonth('mar.monthly_start_date', $month)
                ->where('mar.branch_entity_id', $branchId)
                ->select(
                    'mar.employee_id as employee_personal_id',
                    'mar.ot_from_time',
                    'mar.ot_to_time',
                    'mar.total_ot_hours_worked'
                )
                ->get()
                ->keyBy('employee_personal_id');

            // 6. Payroll data
            $payData = DB::table('sub_pay_reg as spr')
                ->join('pay_register as pay', 'spr.pay_reg_id', '=', 'pay.pay_reg_id')
                ->whereIn('spr.employee_id', $employeeIds)
                ->whereYear('pay.monthly_start_date', $year)
                ->whereMonth('pay.monthly_start_date', $month)
                ->where('pay.branch_entity_id', $branchId)
                ->select(
                    'spr.employee_id as employee_personal_id',
                    'spr.EARNED_WAGES_TOTAL',
                    'spr.DEDUCTIONS_TOTAL'
                )
                ->get()
                ->keyBy('employee_personal_id');

            // 7. Employee & company details
            $employeeDetails = DB::table('employee_personal_details as epd')
                ->join('emp_company_table as ect', 'ect.employee_personal_id', '=', 'epd.emp_per_id')
                ->join('company_branch as cb', 'cb.branch_entity_id', '=', 'ect.company_branch_id')
                ->join('company as c', 'c.company_id', '=', 'ect.company_id')
                ->join('states as s', 's.id', '=', 'cb.branch_state_id')
                ->leftJoin('emp_jobs_dept_detail as ej', 'ej.employee_personal_id', '=', 'epd.emp_per_id')
                ->leftJoin('designation as ds', 'ds.designation_id', '=', 'ej.designation')
                ->whereIn('epd.emp_per_id', $employeeIds)
                ->select(
                    'epd.emp_per_id as employee_personal_id',
                    'ect.employee_id',
                    'c.company_name',
                    'cb.branch_name',
                    'cb.branch_address',
                    'cb.emp_name as branch_emp_name',
                    'cb.location_code',
                    's.state_name',
                    's.id as state_id',
                    'epd.father_name',
                    'epd.spouse_name',
                    'epd.gender',
                    'epd.date_of_birth',
                    'ej.group_date_of_joining',
                    'cb.branch_manager',
                    'ej.shift_start_time',
                    'ej.shift_end_time',
                    'ej.esi_no',
                    'ds.designation_name',
                    DB::raw("TRIM(CONCAT(COALESCE(epd.title,''),' . ', COALESCE(epd.first_name,''),' ',COALESCE(epd.middle_name,''),' ',COALESCE(epd.last_name,''))) as fullname")
                )
                ->get()
                ->keyBy('employee_personal_id');

            foreach ($employeeDetails as $row) {
                $row->group_date_of_joining = $row->group_date_of_joining
                    ? Carbon::parse($row->group_date_of_joining)->format('d F Y')
                    : null;
            }

            // 8. Build final data
            $allData = [];

            foreach ($employeeIds as $empId) {

                $shiftStart = isset($employeeDetails[$empId]->shift_start_time)
                            ? Carbon::parse($employeeDetails[$empId]->shift_start_time)
                            : null;

                $shiftEnd = isset($employeeDetails[$empId]->shift_end_time)
                            ? Carbon::parse($employeeDetails[$empId]->shift_end_time)
                            : null;

                $workingHours = null;
                $breakStart = null;
                $breakEnd = null;

                if ($shiftStart && $shiftEnd) {
                    $breakStart = $shiftStart->copy()->addHours(4);
                    $breakEnd   = $breakStart->copy()->addHour();

                    $totalShiftMinutes = $shiftEnd->diffInMinutes($shiftStart);
                    $breakMinutes = $breakEnd->diffInMinutes($breakStart);
                    $workingMinutes = $totalShiftMinutes - $breakMinutes;
                    $workingHours = round($workingMinutes / 60, 2);
                }

                // Initialize leaves and holidays
                $leaves = ['PL'=>[], 'CL'=>[], 'SL'=>[], 'FH'=>[], 'ML'=>[], 'AL'=>[], 'total_leaves'=>0];
                $holidays = ['H'=>[], 'FH'=>[], 'NFH'=>[], 'PH'=>[], 'RH'=>[], 'total_Holidaylist'=>0];

                // Populate leave & holiday counts
                if (!empty($formattedAttendance[$empId])) {
                    foreach ($formattedAttendance[$empId] as $date => $status) {
                        if (in_array($status, $leaveTypes)) {
                            $leaves[$status][] = $date;
                            $leaves['total_leaves']++;
                        }
                        // Holiday counting
                        if (in_array($status, ['H','FH','NFH','PH','RH'])) {
                            $holidays[$status][] = $date;
                            $holidays['total_Holidaylist']++;
                        }
                    }
                }

                $allData[$empId] = [
                    'attendance' => $formattedAttendance[$empId] ?? [],
                    'leaves' => $leaves,
                    'holidays' => $holidays,
                    'ot_from_time' => $otDetails[$empId]->ot_from_time ?? null,
                    'ot_to_time' => $otDetails[$empId]->ot_to_time ?? null,
                    'total_ot_hours_worked' => $otDetails[$empId]->total_ot_hours_worked ?? 0,
                    'earned_wages_total' => $payData[$empId]->EARNED_WAGES_TOTAL ?? 0,
                    'deductions_total' => $payData[$empId]->DEDUCTIONS_TOTAL ?? 0,
                    'working_hours' => $workingHours,
                    'break_start' => $breakStart ? $breakStart->format('H:i') : null,
                    'break_end'   => $breakEnd ? $breakEnd->format('H:i') : null,
                    'employee_details' => $employeeDetails[$empId] ?? []
                ];
            }
        return $allData;

            // $pdf = PDF::loadView('HaryanaForms.haryan_formC_reg_emp', [
            //     'finalData' => $allData,
            //     'year' => $year,
            //     'month' => Carbon::parse($startDateCycle)->format('F')
            // ])->setPaper('a3', 'landscape');

            // return $pdf->stream('FormC.pdf');
        }


        public function ProcessdfgenerateformC(Request $request)
            {
                $branch_wise_download = $request->input('branch_wise_downoload', 0); // default 0 if not passed
                $state_id = $request->input('state_id');
                $branch_entity_id = $request->input('branch_entity_id');
                $fromdate = $request->input('start_date');
                $todate = $request->input('end_date');
                $month = $fromdate ? date('m', strtotime($fromdate)) : $request->month;
                $year  = $fromdate ? date('Y', strtotime($fromdate)) : $request->year;

                   $allData   = $this->CheckFormgeneratepdf($state_id, $branch_entity_id, $year, $fromdate, $todate);
                    $form = $this->getFirstActiveAttendanceForm($state_id, "CE");
                    if (!$form) {
                        return back()->withErrors(['error' => 'No active forms found for this state.']);
                    }

                    $pdfViewName = "{$form->directory_name}.{$form->html_form_name}";
                    $paperSize = $form->paper_size;
                    $orientation = $form->orientation;

                    $data = [

                        'finalData' => $allData,
                        'year' => $year,
                        'month' => Carbon::parse($fromdate)->format('F'),
                        'is_pdf' => true,
                    ];

                    if (!empty($pdfViewName)) {
                        // Generate PDF
                        $pdfContent = \PDF::loadView($pdfViewName, $data)
                            ->setPaper($paperSize, $orientation)
                            ->output();

                        $filename = "{$month}_{$year}.pdf";
                        $folderPath = "state/{$state_id}/{$branch_entity_id}/Haryan_FormCE/";

                        // Upload PDF to S3
                        $uploadedFiles = $this->S3FileUploadController->uploadRawFile([
                            [
                                'content' => $pdfContent,
                                'foldername' => $folderPath,
                                'fileName' => $filename,
                                'document_type' => 'Haryan_FormCE',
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
                            $formType = 'Haryan_FormCE';
                            $existingPdf = DB::table('pdf_registrations')
                                ->where('branch_id', $branch_entity_id)
                                ->where('formtype', $formType)
                                ->whereDate('formdate', $fromdate)
                                ->whereDate('todate', $todate)
                                ->first();

                            $registrationData = [
                                'branch_id' => $branch_entity_id,
                                'formtype' => $formType,
                                'registered_url' => $pdfPath,
                                'state_id' => $state_id,
                                'formdate' => $fromdate,
                                'todate' => $todate,
                                'is_active' => 1,
                            
                            ];

                            if ($existingPdf) {
                                $registrationData['update_record_date'] = Carbon::now()->format('Y-m-d');
                                $registrationData['updated_at'] = now();
                                DB::table('pdf_registrations')
                                    ->where('pdf_registration_id', $existingPdf->pdf_registration_id)
                                    ->update($registrationData);
                            } else {
                                $registrationData['created_at'] = now();
                                $registrationData['insert_record_date'] = Carbon::now()->format('Y-m-d');
                                DB::table('pdf_registrations')->insert($registrationData);
                            }
                        
                            return [
                                'status' => true,
                                'message' => 'Haryan_FormCE generated successfully.',
                            ];
                        }
                    }
                }








    public function getQuarterlyDataWithPDFs($state = null, $branchSelect = null)
    {
        /*
        |--------------------------------------------------------------------------
        | STEP 1: FETCH MONTHLY ATTENDANCE DATA
        |--------------------------------------------------------------------------
        */
        $rows = DB::table('monthly_attendance_records as mar')
            ->join('company_branch as cb', 'cb.branch_entity_id', '=', 'mar.branch_entity_id')
            ->join('company as c', 'c.company_id', '=', 'cb.company_id')
            ->join('states as s', 'cb.branch_state_id', '=', 's.id')
            ->join('state_wise_forms as swf', function ($j) {
                $j->on('swf.state_id', '=', 's.id')
                ->where('swf.form_prefix', 'like', '%__F6%');
            })
            ->when($state, fn ($q) => $q->where('cb.branch_state_id', $state))
            ->when($branchSelect, fn ($q) => $q->where('cb.branch_entity_id', $branchSelect))
            ->where('mar.is_active', 1)
            ->select([
                'mar.monthly_start_date',
                'mar.branch_entity_id',
                'cb.branch_name',
                'cb.branch_prefix',
                'c.company_name',
                's.id as state_id',
                'swf.form_name',
            ])
            ->get()
            ->map(function ($r) {
                $c = Carbon::parse($r->monthly_start_date);

                $r->year     = $c->year;
                $r->month_no = $c->month;

                if ($r->month_no >= 4 && $r->month_no <= 9) {
                    $r->quarter_part = 'Apr-Sep';
                    $r->monthnum     = 4;
                } else {
                    $r->quarter_part = 'Oct-Mar';
                    $r->monthnum     = 10;
                }

                return $r;
            });

        /*
        |--------------------------------------------------------------------------
        | STEP 2: ENSURE UNIQUE MONTH PER BRANCH/YEAR
        |--------------------------------------------------------------------------
        */
        $rows = $rows->unique(fn ($i) =>
            $i->branch_entity_id . '-' . $i->year . '-' . $i->month_no
        );

        /*
        |--------------------------------------------------------------------------
        | STEP 3: GROUP DATA
        |--------------------------------------------------------------------------
        */
        $grouped = $rows->groupBy([
            'year',
            'quarter_part',
            'state_id',
            'company_name',
            'branch_entity_id',
        ])->map(function ($yearGroups) {
            return $yearGroups->map(function ($quarterGroups) {
                return $quarterGroups->map(function ($stateGroups) {
                    return $stateGroups->map(function ($companyGroups) {
                        return $companyGroups->map(function ($branchRecords) {
                            $record = $branchRecords->first();
                            $record->all_months = $branchRecords
                                ->pluck('monthly_start_date')
                                ->values();
                            return $record;
                        });
                    });
                });
            });
        });

        /*
        |--------------------------------------------------------------------------
        | STEP 4: EXTRACT REQUIRED YEAR + QUARTER MONTHS
        |--------------------------------------------------------------------------
        */
        $yearMonthPairs = $rows->map(function ($r) {
            return [
                'year'     => $r->year,
                'monthnum' => $r->monthnum,
            ];
        })->unique()->values();

        /*
        |--------------------------------------------------------------------------
        | STEP 5: FETCH PDF REGISTRATIONS
        |--------------------------------------------------------------------------
        */
        $pdfs = DB::table('pdf_registrations')
            ->when($branchSelect, fn ($q) => $q->where('branch_id', $branchSelect))
            ->when($state, fn ($q) => $q->where('state_id', $state))
            ->where('formtype', 'Haryan_Form6')
            ->where('is_active', 1)
            ->where(function ($q) use ($yearMonthPairs) {
                foreach ($yearMonthPairs as $pair) {
                    $q->orWhere(function ($qq) use ($pair) {
                        $qq->whereYear('formdate', $pair['year'])
                        ->whereMonth('formdate', $pair['monthnum']);
                    });
                }
            })
            ->get();

        /*
        |--------------------------------------------------------------------------
        | STEP 6: MAP PDFs INTO GROUPED STRUCTURE
        |--------------------------------------------------------------------------
        */
        $grouped->each(function ($yearGroups, $year) use ($pdfs) {
            $yearGroups->each(function ($quarterGroups, $quarter) use ($pdfs, $year) {
                $quarterGroups->each(function ($stateGroups) use ($pdfs, $quarter, $year) {
                    $stateGroups->each(function ($companyGroups) use ($pdfs, $quarter, $year) {
                        $companyGroups->each(function ($record, $branchId) use ($pdfs, $quarter, $year) {

                            $monthnum = ($quarter === 'Apr-Sep') ? 4 : 10;

                            $branchPdfs = $pdfs->filter(function ($pdf) use ($branchId, $year, $monthnum) {
                                $d = Carbon::parse($pdf->formdate);
                                return $pdf->branch_id == $branchId
                                    && $d->year == $year
                                    && $d->month == $monthnum;
                            });

                            $record->pdf_urls = $branchPdfs
                                ->pluck('registered_url')
                                ->values();

                            $record->pdf_formdates = $branchPdfs
                                ->pluck('formdate')
                                ->values();
                        });
                    });
                });
            });
        });

        return $grouped;
    }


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
                        // ✅ Correct YEAR & MONTH comparison
                        ->whereRaw('YEAR(pg.formdate) = YEAR(mar.monthly_start_date)')
                        ->whereRaw('MONTH(pg.formdate) = MONTH(mar.monthly_start_date)')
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
            // Fetch employee attendance & wages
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
                // ESI mandatory
                ->whereNotNull('ejd.esi_no')
                ->when($month == 4, fn($q) => $q->whereBetween(DB::raw('MONTH(mar.monthly_start_date)'), [4, 9])->whereYear('mar.monthly_start_date', $year))
                ->when($month == 10, fn($q) => $q->where(function($q2) use ($year) {
                    $q2->whereBetween(DB::raw('MONTH(mar.monthly_start_date)'), [10, 12])
                    ->whereYear('mar.monthly_start_date', $year)
                    ->orWhere(function($q3) use ($year) {
                        $q3->whereBetween(DB::raw('MONTH(mar.monthly_start_date)'), [1, 3])
                            ->whereYear('mar.monthly_start_date', $year + 1);
                    });
                }))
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

            // If no data, fetch branch & company info
            $branchInfo = DB::table('company_branch as cb')
                ->leftJoin('company_entity as ce', 'ce.company_entity_id', '=', 'cb.company_entity_id')
                ->leftJoin('company as c', 'c.company_id', '=', 'ce.company_id')
                ->where('cb.branch_state_id', $stateId)
                ->where('cb.branch_entity_id', $branchId)
                ->select([
                    'cb.branch_name',
                    'cb.branch_prefix',
                    'cb.branch_address',
                    'c.company_name',
                    'c.company_address',
                    'cb.location_code',
                    'ce.esic_number as esi_code'
                ])
                ->first();


            // Contribution period
            $fromValue = $month == 4 ? "April {$year}" :($month == 10 ? "October {$year}" : Carbon::createFromDate($year, 4, 1)->format('F Y') );
            $toValue   = $month == 4 ? "September {$year}" :  ($month == 10 ? "March " . ($year + 1) : Carbon::createFromDate($year, 10, 1)->format('F Y') );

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
        


            $periodMonths = [];
            $current = Carbon::parse($fromValue);
            $end = Carbon::parse($toValue);
            while ($current->lessThanOrEqualTo($end)) {
                $periodMonths[] = $current->format('F');
                $current->addMonth();
            }
            // Employees array
            $employees = [];
            if (!$usedLeavesRaw->isEmpty()) {
                $grouped = [];
                foreach ($usedLeavesRaw as $row) {
                    $empId = $row->employee_id;
                    $monthName = Carbon::parse($row->monthly_start_date)->format('F');
                    $grouped[$empId]['info'] = [
                        'employee_id' => $row->employee_id,
                        'fullname' => $row->fullname,
                        'employee_esi' => $row->employee_esi,
                        'group_date_of_joining' => Carbon::parse($row->group_date_of_joining)->format('d F Y'),
                        'department_name' => $row->department_name,
                        'designation_name' => $row->designation_name,
                        'eages_fixed_including_vda' => $row->eages_fixed_including_vda,
                        'employeeshareContribution' => round($row->eages_fixed_including_vda * 0.0075, 2),
                    ];
                    $grouped[$empId]['months'][$monthName] = [
                        'no_of_payable_days' => $row->no_of_payable_days,
                        'earned_wages_total' => $row->EARNED_WAGES_TOTAL,
                        'employeeshareContribution' => round($row->EARNED_WAGES_TOTAL * 0.0075, 2),
                    ];
                }

                foreach ($grouped as $emp) {
                    $months = $emp['months'];
                    $employees[] = array_merge($emp['info'], [
                        'months' => $months,
                        'totalPayableDays' => array_sum(array_column($months, 'no_of_payable_days')),
                        'totalWages' => array_sum(array_column($months, 'earned_wages_total')),
                        'totalContribution' => array_sum(array_column($months, 'employeeshareContribution')),
                    ]);
                }
            }

            // Branch totals
            $branchTotalPayableDays = array_sum(array_column($employees, 'totalPayableDays'));
            $branchTotalWages = array_sum(array_column($employees, 'totalWages'));
            $branchTotalContribution = array_sum(array_column($employees, 'totalContribution'));
            $branchEmployeerContribution = round($branchTotalWages * 0.0325, 2);
            $branchGrandtotal = $branchTotalContribution + $branchEmployeerContribution;

            // Month-wise totals
            $monthWiseTotals = [];
            $monthwiseEmployeeShare = [];
            $employerTotals = [];
            $employerShare = [];
            $grandTotalWagesPerMonth = [];
            $grandTotalEmployeeSharePerMonth = [];
            foreach ($periodMonths as $pMonth) {
                $monthWiseTotals[$pMonth] = array_sum(array_map(fn($emp) => $emp['months'][$pMonth]['earned_wages_total'] ?? 0, $employees));
                $monthwiseEmployeeShare[$pMonth] = array_sum(array_map(fn($emp) => $emp['months'][$pMonth]['employeeshareContribution'] ?? 0, $employees));
                $employerTotals[$pMonth] = $monthWiseTotals[$pMonth];
                $employerShare[$pMonth] = round($monthWiseTotals[$pMonth] * 0.0325, 2);
                $grandTotalWagesPerMonth[$pMonth] = $monthWiseTotals[$pMonth] + $employerTotals[$pMonth];
                $grandTotalEmployeeSharePerMonth[$pMonth] = $monthwiseEmployeeShare[$pMonth] + $employerShare[$pMonth];
            }

            return [[
                'branch_name' => $branchInfo->branch_name ?? null,
                'branch_prefix' => $branchInfo->branch_prefix ?? null,
                'branch_address' => $branchInfo->branch_address ?? null,
                'company_name' => $branchInfo->company_name ?? null,
                'company_address' => $branchInfo->company_address ?? null,
                'location_code' => $branchInfo->location_code ?? null,
                'esi_code' => $branchInfo->esi_code ?? null,
                'periodMonths' => $periodMonths,
                'Contribution_Period_From' => $fromValue,
                'Contribution_Period_To' => $toValue,
                'employees' => $employees,
                'branchTotalPayableDays' => $branchTotalPayableDays,
                'branchTotalWages' => $branchTotalWages,
                'branchTotalContribution' => $branchTotalContribution,
                'branchEmployeerContribution' => $branchEmployeerContribution,
                'branchGrandtotal' => $branchGrandtotal,
                'monthWiseTotals' => $monthWiseTotals,
                'monthwiseEmployeeShare' => $monthwiseEmployeeShare,
                'employerTotals' => $employerTotals,
                'employerShare' => $employerShare,
                'grandTotalWages' => $grandTotalWagesPerMonth,
                'grandTotalEmployeeShare' => $grandTotalEmployeeSharePerMonth,
            ]];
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
                    $branch_wise_download = $request->input('branch_wise_downoload', 0); // default 0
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
                        // Generate PDF
                        $pdfContent = \PDF::loadView($pdfViewName, $data)
                            ->setPaper($paperSize, $orientation)
                            ->output();

                        $filename = "{$month}_{$year}.pdf";
                        $folderPath = "state/{$state_id}/{$branch_entity_id}/Haryan_Form6/";

                        // Upload PDF to S3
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
                    $fromdate = Carbon::create($year, $month, 1)->format('Y-m-d');
                    $formType = 'Haryan_Form6';
                    // Check if PDF already exists for this branch/month/year
                    $existingPdf = DB::table('pdf_registrations')
                        ->where('branch_id', $branch_entity_id)
                        ->where('formtype', $formType)
                        ->where('state_id', $state_id)
                        ->whereYear('formdate', $year)
                        ->whereMonth('formdate', $month)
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

            return [
                'status' => true,
                'message' => 'Haryan_Form6 generated successfully.',
            ];
        }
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


                        $formType = 'Haryan_FormBSFC';
                      $existingPdf = DB::table('pdf_registrations')
                                    ->where('branch_id', $branch_entity_id)
                                    ->where('formtype', $formType)
                                    ->whereYear('formdate', $year)
                                    ->whereMonth('formdate', $month)
                                    ->first();


                        $registrationData = [
                            'branch_id' => $branch_entity_id,
                            'formtype' => $formType,
                            'registered_url' => $pdfPath,
                            'state_id' => $state_id,
                            'formdate' => Carbon::createFromDate($year, $month, 1)->format('Y-m-d'),
                            'is_active' => 1,
                            'updated_at' => now(),
                            'update_record_date' => null,
                            'insert_record_date' => null,
                        ];
                        if (isset($existingPdf) && $existingPdf != null && !empty($existingPdf)) {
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
 

             private function splitMonthlyCycles($records)
                {
                    $result = collect();

                    foreach ($records as $rec) {
                        $start = Carbon::parse($rec->monthly_start_date)->startOfMonth();
                        $end   = Carbon::parse($rec->monthly_end_date)->endOfMonth();

                        for ($date = $start->copy(); $date <= $end; $date->addMonth()) {
                            $new = clone $rec;
                            $new->monthly_start_date = $date->copy()->startOfMonth()->toDateString();
                            $new->monthly_end_date   = $date->copy()->endOfMonth()->toDateString();
                            $result->push($new);
                        }
                    }

                    return $result;
                }
        }

    