<?php

namespace App\Http\Controllers;


use App\Models\State;
use App\Models\AdvanceAmountModel;
use App\Models\PayRegister;
use App\Models\AttendanceRegister;
use App\Models\BranchEntity;
use App\Models\CompanyModel;
use App\Models\Maternity_Benefit;
use App\Models\SuspensionModel;
use App\Models\ChildLabour;
use App\Models\ContractorLabour;
use App\Models\EmployeeStatus;
use App\Models\StateWiseAllForms;
use App\Models\FormPrefixMapping;
use DateTime;
use DatePeriod;
use DateInterval;
use Carbon\Carbon;
use Carbon\CarbonPeriod;
use App\Models\UnpaidAccumulation;

use Illuminate\Support\Facades\DB;
use Illuminate\Http\Request;
use Barryvdh\DomPDF\Facade\Pdf;



use App\Http\Controllers\S3FileUploadController;


use App\Models\ContentRegister;
use Maatwebsite\Excel\Facades\Excel;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Log;
use App\Models\DailyAttendanceRegister;
use PhpOffice\PhpSpreadsheet\Shared\Date;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Schema;
use App\Http\Controllers\AllPdfGenrationForms;
use App\Models\User;


class AllPdfGenrationForms extends Controller
{
    protected $CompanyHierarchyController;
    protected $GeographicEntityController;
    protected  $FormUController;

    public function __construct(
        GeographicEntityController $GeographicEntityController,
        CompanyHierarchyController $CompanyHierarchyController,
        FormUController $FormUController,
        S3FileUploadController $S3FileUploadController,

        

    ) {
        $this->GeographicEntityController = $GeographicEntityController;
        $this->CompanyHierarchyController = $CompanyHierarchyController;
        $this->S3FileUploadController = $S3FileUploadController;

    }

    public function generatePdforms()
    {
        $data['page'] = "ALLPdfGenForm.all_pdf_generation_form";

        $data['payRegisters'] = PayRegister::active()
            ->with(['empCompanyTable', 'company', 'branchEntity'])
            ->get();
        $data['companies'] = $this->CompanyHierarchyController->getCompanyHierarchy();

        return view('admin-main-view')->with($data);
    }




    public function StateWiseFormGeneration(Request $request)
    {
        $data['page'] = "ALLPdfGenForm.state_wise_form_genration";

        $data['StatesData'] = $this->CompanyHierarchyController->getStateWiseCompanyHierarchy();

        $companySelect = $request->input('company');
        $entitySelect = $request->input('entity');
        $branchSelect = $request->input('branch');
        $state_id = $request->input('state');

        $data['FormsData'] = $this->statewiseallforms($state_id, $branchSelect);

        return view('admin-main-view')->with($data);
    }


    public function SetStateWiseFormGeneration(Request $request)
    {
        // Extract inputs
        $companySelect = $request->input('company');
        $entitySelect = $request->input('entity');
        $branchSelect = $request->input('branch');
        $state_id = $request->input('state');
        $month_data = $request->input('month');

        // Parse the month data to get the year and month
        $date = Carbon::parse($month_data);
        $year = $date->year;
        $month = $date->month;
        $states = State::where('id', $state_id)
        ->where('is_active', 1)
        ->select('id', 'state_name')
        ->get();

        $registers = $this->StateWisecheckDataExists($branchSelect,$year, $month );

        $data = [
            'state' => $states,
            'attendanceRegister' => $registers['attendanceRegister'],
            'payRegister' => $registers['payRegister'],
            'suspensionRegister' => $registers['suspensionRegister'],
            'childLabourRegister' => $registers['childLabourRegister'],
            'advanceAmountRegister' => $registers['advanceAmountRegister'],
            'maternityRegister' => $registers['maternityRegister'],
        ];

        $data['page'] = "ALLPdfGenForm.state_wise_pdf_generation_list";

        // Return the view with the data
        return view('admin-main-view')->with($data);
    }



    public function SetgeneratePdforms(Request $request)
    {
        $StatesData = $this->CompanyHierarchyController->getStateWiseCompanyHierarchy();

        // Extract inputs
        $state = $request->input('state');
        $branchSelect = $request->input('branch');

        // Check if attendance and pay registers exist
        $attendanceRegExists = $this->checkDataExists($state,$branchSelect) ;
        $data = [
            'attendanceRegExists' => $attendanceRegExists,
            'StatesData' => $StatesData,
            'page' => "ALLPdfGenForm.all_pdf_generation_form_list",
        ];
        // Return the view with the data
        return view('admin-main-view')->with($data);
    }
    
            private function checkDataExists($state, $branchSelect)
        {
            $attendanceReg = DB::table('monthly_attendance_records as mar')
                ->join('company_branch as cb', 'cb.branch_entity_id', '=', 'mar.branch_entity_id')
                ->join('company as c', 'c.company_id', '=', 'cb.company_id')
                ->join('states as s', 'cb.branch_state_id', '=', 's.id')
                ->leftJoin('pdf_registrations as pg', function ($join) {
                    $join->on('pg.branch_id', '=', 'cb.branch_entity_id')
                        ->whereColumn('pg.formdate', '=', 'mar.monthly_start_date')
                        ->whereColumn('pg.todate', '=', 'mar.monthly_end_date')
                        ->where('pg.formtype', 'monthly_attendance')
                        ->where('pg.is_active', 1);
                })
                ->where('mar.is_active', 1);

            if (!empty($state)) {
                $attendanceReg->where('cb.branch_state_id', $state);
            }

            if (!empty($branchSelect)) {
                $attendanceReg->where('cb.branch_entity_id', $branchSelect);
            }

            $attendanceReg = $attendanceReg->select([
                'mar.employee_id',
                'mar.monthly_start_date',
                'mar.monthly_end_date',
                'mar.branch_entity_id',
                'cb.branch_name',
                'cb.branch_prefix',
                'c.company_name',
                's.state_name',
                's.id as state_id',
                'pg.registered_url',
                'pg.update_record_date',
                'pg.insert_record_date'

            ])->get();


            // Group by state_id
            $grouped = $attendanceReg->groupBy('state_id');

            // Fetch state-wise AR forms
            $stateForms = StateWiseAllForms::whereIn('state_id', $grouped->keys())
                ->where('form_prefix', 'LIKE', '%__AR%')
                ->select('state_id', 'form_name', 'form_prefix')
                ->get()
                ->groupBy('state_id');

            // Structure the final output
            return $grouped->map(function ($stateGroup, $stateId) use ($stateForms) {
                return [
                    'state_id'   => $stateId,
                    'state_name' => $stateGroup->first()->state_name,
                    'branches'   => $stateGroup->groupBy('branch_prefix')->map(function ($branchGroup) use ($stateForms, $stateId) {
                        $first = $branchGroup->first();
                        $forms = $stateForms->get($stateId, collect());

                        // MAR count = unique employees in this branch group
                        $marCount = $branchGroup->pluck('employee_id')->unique()->count();

                        // PDF count = directly from the `employee_record` column
                        $update_record_date =  $first->update_record_date;
                        $insert_record_date = $first->insert_record_date;


                            $allowRegisteredUrl = is_null($insert_record_date) && is_null($update_record_date);

                            return [
                                'branch_name' => $first->branch_name,
                                'branch_prefix' => $first->branch_prefix,
                                'branch_entity_id' => $first->branch_entity_id,
                                'company_name' => $first->company_name,                    
                                'monthly_attendance_recordss' => $branchGroup->map(function ($item) use ($forms, $allowRegisteredUrl) {
                                    return [
                                        'start_date' => $item->monthly_start_date,
                                        'end_date' => $item->monthly_end_date,
                                        'forms' => $forms,
                                        'registered_url' => ($allowRegisteredUrl === true)
                                            ? ltrim(parse_url($item->registered_url, PHP_URL_PATH), '/')
                                            : null,


                                    ];
                                })->unique(fn($item) => json_encode($item['forms']) . $item['start_date'])->values(),
                            ];
                        })->values(),
                    ];
                })->values();
            }


    public function SetPayreg(Request $request)
    {
        $StatesData = $this->CompanyHierarchyController->getStateWiseCompanyHierarchy();

        // Extract inputs
        $state = $request->input('state');
        $branchSelect = $request->input('branch');

        // Check if attendance and pay registers exist
        $PayRegExists = $this->PayregData($state,$branchSelect) ;
        $data = [
            'PayRegExists' => $PayRegExists,
            'StatesData' => $StatesData,
            'page' => "ALLPdfGenForm.payroll_pdf_list",
        ];
        // Return the view with the data
        return view('admin-main-view')->with($data);
    }

        private function PayregData($state, $branchSelect)
    {
        $payReg = PayRegister::join('company_branch as cb', 'cb.branch_entity_id', '=', 'pay_register.branch_entity_id')
            ->join('company', 'company.company_id', '=', 'cb.company_id')
            ->join('states', 'cb.branch_state_id', '=', 'states.id')
            ->leftJoin('pdf_registrations as pg', function ($join) {
                $join->on('pg.branch_id', '=', 'cb.branch_entity_id')
                    ->whereColumn('pg.formdate', '=', 'pay_register.monthly_start_date')
                    ->whereColumn('pg.todate', '=', 'pay_register.monthly_end_date')
                    ->where('pg.formtype', 'Pay_Register')
                    ->where('pg.is_active', 1);
            })
            ->where('pay_register.is_active', 1);

        if ($state) {
            $payReg->where('cb.branch_state_id', $state);
        }

        if ($branchSelect) {
            $payReg->where('cb.branch_entity_id', $branchSelect);
        }

        $payReg = $payReg->select([
            'pay_register.monthly_start_date',
            'pay_register.monthly_end_date',
            'pay_register.branch_entity_id',
            'cb.branch_name',
            'cb.branch_prefix',
            'company.company_name',
            'states.state_name',
            'states.id as state_id',
            'pg.registered_url',
            'pg.update_record_date',
            'pg.insert_record_date'
        ])->get();

        // Group Pay Register by state_id
        $grouped = $payReg->groupBy('state_id');

        // Fetch forms only for those states present in the results
        $formsByState = StateWiseAllForms::whereIn('state_id', $grouped->keys())
            ->where('form_prefix', 'LIKE', '%__PR%')
            ->select('state_id', 'form_name', 'form_prefix')
            ->get()
            ->groupBy('state_id');

        // Format output
        return $grouped->map(function ($stateGroup, $stateId) use ($formsByState) {
            return [
                'state_id' => $stateId,
                'state_name' => optional($stateGroup->first())->state_name ?? 'N/A',
                'branches' => $stateGroup->groupBy('branch_prefix')->map(function ($branchGroup) use ($stateId, $formsByState) {
                    $first = $branchGroup->first();
                    $forms = $formsByState->get($stateId, collect());

                    $update_record_date = $first->update_record_date;
                    $insert_record_date = $first->insert_record_date;

                    // ✅ Allow only when both dates are present (change this logic if needed)
                    $allowRegisteredUrl = is_null($insert_record_date) && is_null($update_record_date);

                    return [
                        'branch_name' => $first->branch_name,
                        'branch_prefix' => $first->branch_prefix,
                        'branch_entity_id' => $first->branch_entity_id,
                        'company_name' => $first->company_name,
                        'pay_registers' => $branchGroup->map(function ($item) use ($forms, $allowRegisteredUrl) {
                            $mappedForms = $forms->map(function ($form) use ($item) {
                                $form->form_name = str_replace('Granary', $item->company_name, $form->form_name);
                                return $form;
                            })->values();

                            return [
                                'start_date' => $item->monthly_start_date,
                                'end_date' => $item->monthly_end_date,
                                'forms' => $mappedForms,
                                'registered_url' => ($allowRegisteredUrl === true)
                                    ? ltrim(parse_url($item->registered_url, PHP_URL_PATH), '/')
                                    : null,
                            ];
                        })->unique(fn($item) => json_encode($item['forms']) . $item['start_date'])->values(),
                    ];
                })->values(),
            ];
        })->values();
    }



        public function Processdfgenerate(Request $request)
                {
                    $state_id = $request->input('state_id');
                    $branchId = $request->input('branch_entity_id');
                    $fromdate = $request->input('start_date');
                    $todate = $request->input('end_date');

                    ini_set('max_execution_time', 300); // 5 minutes

                        $dataFetched = $this->fetchAttendanceData('attendance', $branchId, $fromdate, $todate);
                        $detailsData = $dataFetched['attendanceData'];
                        $employeeIds = $detailsData->pluck('emp_comapny_job_id')->toArray();
                        $month = date('m', strtotime($fromdate));
                        $year = date('Y', strtotime($fromdate));
                        $employee_record   = count($employeeIds);
                        $period = CarbonPeriod::create(Carbon::parse($fromdate), Carbon::parse($todate));
                        $dates = collect($period)->map(fn($d) => $d->format('Y-m-d'))->toArray();

                        $dailyAttendance = DB::table('daily_attendance_register')
                            ->whereIn('employee_id', $employeeIds)
                            ->whereBetween('attendance_date', [$fromdate, $todate])
                            ->orderBy('employee_id')
                            ->orderBy('attendance_date')
                            ->get()    
                            ->groupBy('employee_id');  

                        $maleCount = $detailsData->where('gender', 'male')->count();
                        $femaleCount = $detailsData->where('gender', 'female')->count();

                        $data = [  
                            'details' => $detailsData,
                            'malecount' => $maleCount,
                            'femalecount' => $femaleCount,
                            'dates' => $dates,
                            'dailyAttendance' => $dailyAttendance,
                            'dailyPCounts' => $dataFetched['dailyPCounts'],
                            'totalPayableDays' => $dataFetched['totalPayableDays'],
                            'salaryData' => $dataFetched['salaryData'],
                            'totalOtHours' => $dataFetched['totalOtHours'],
                            'totalLeaveCount' => $dataFetched['totalLeaveCount'],
                            'calculateTotalOvertime' => $dataFetched['calculateTotalOvertime'],
                        ];

                        $form = $this->getFirstActiveAttendanceForm($state_id,"AR");

                        if (!$form) {
                            return back()->withErrors(['error' => 'No active forms found for this state.']);
                        }

                        $pdfViewName = "{$form->directory_name}.{$form->html_form_name}";


                        if (!empty($pdfViewName)) {
                            $pdfContent = PDF::loadView($pdfViewName, $data)
                                ->setPaper('a1', 'landscape')
                                ->output();

                            $filename = "monthly_attendance_{$branchId}_{$year}_{$month}.pdf";
                            $folderPath = "state_{$state_id}/entity_{$branchId}/attendance_register/";

                            $uploadedFiles = $this->S3FileUploadController->uploadRawFile([
                                [
                                    'content' => $pdfContent,
                                    'foldername' => $folderPath,
                                    'fileName' => $filename,
                                    'document_type' => 'monthly_attendance',
                                ]
                            ], 'Attdenceform', $branchId);

                            if (empty($uploadedFiles[0]['url'])) {
                                return back()->withErrors(['error' => 'PDF upload to S3 failed.']);
                            }

                            $pdfUrl = $uploadedFiles[0]['url'];
                            $pdfPath = ltrim(parse_url($pdfUrl, PHP_URL_PATH), '/');

                            $formType = 'monthly_attendance';
                            $existingPdf = DB::table('pdf_registrations')
                                ->where('branch_id', $branchId)
                                ->where('formtype', $formType)
                                ->whereDate('formdate', $fromdate)
                                ->whereDate('todate', $todate)
                                ->first();

                                $registrationData = [
                                    'branch_id'          => $branchId,
                                    'formtype'           => $formType,
                                    'registered_url'     => $pdfPath,
                                    'state_id'           => $state_id,
                                    'formdate'           => $fromdate,
                                    'todate'             => $todate,
                                    'employee_record'    => $employee_record,
                                    'is_active'          => 1,
                                    'updated_at'         => now(),
                                    'update_record_date' => null , 
                                    'insert_record_date' => null 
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
                            'message' => 'Attendance',
                        ];

                 
                }


    //     public function AttdencePdfgenerate($stateId, $branchId, $fromdate, $todate)
    //     {
    //         ini_set('max_execution_time', 300); // 5 minutes
          
    //         // Fetch required employee and attendance data
    //         $dataFetched = $this->fetchAttendanceData('attendance', $branchId, $fromdate, $todate);
    //         $detailsData = $dataFetched['attendanceData'];
    //         $dailyPCounts = $dataFetched['dailyPCounts'];
    //         $totalPayableDays = $dataFetched['totalPayableDays'];
    //         $salaryData = $dataFetched['salaryData'];
    //         $totalOtHours = $dataFetched['totalOtHours'];
    //         $totalLeaveCount = $dataFetched['totalLeaveCount'];
    //         $calculateTotalOvertime = $dataFetched['calculateTotalOvertime'];
    //         $employeeIds = $detailsData->pluck('emp_comapny_job_id')->toArray();
    //         $month = date('m', strtotime($fromdate));
    //         $year = date('Y', strtotime($fromdate));

    //         // Create list of dates between fromdate and todate
    //         $period = CarbonPeriod::create(Carbon::parse($fromdate), Carbon::parse($todate));
    //         $dates = [];
    //         foreach ($period as $date) {
    //             $dates[] = $date->format('Y-m-d');
    //         }
    //         // Get daily attendance grouped by employee
    //         $dailyAttendance = DB::table('daily_attendance_register')
    //             ->whereIn('employee_id', $employeeIds)
    //             ->whereBetween('attendance_date', [$fromdate, $todate])
    //             ->orderBy('employee_id')
    //             ->orderBy('attendance_date')
    //             ->get()
    //             ->groupBy('employee_id');
    //         // Gender-wise count
    //         $maleCount = $detailsData->where('gender', 'male')->count();
    //         $femaleCount = $detailsData->where('gender', 'female')->count();

    //         // Prepare view data
    //         $data = [
    //             'details' => $detailsData,
    //             'malecount' => $maleCount,
    //             'femalecount' => $femaleCount,
    //             'dates' => $dates,
    //             'dailyAttendance' => $dailyAttendance,
    //             'dailyPCounts' => $dailyPCounts,
    //             'totalPayableDays' => $totalPayableDays,
    //             'salaryData' => $salaryData,
    //             'totalOtHours' => $totalOtHours,
    //             'totalLeaveCount' => $totalLeaveCount,
    //             'calculateTotalOvertime' => $calculateTotalOvertime,
    //         ];

    //         // Get active form
    //         $form = $this->getFirstActiveAttendanceForm($stateId);

    //         if (!$form) {
    //             return back()->withErrors(['error' => 'No active forms found for this state.']);
    //         }

    //         $pdfViewName = "{$form->directory_name}.{$form->html_form_name}";
    //         // Generate and stream PDF
    //         dd($data);
    //         $pdf = PDF::loadView($pdfViewName, $data)
    //             ->setPaper('a1', 'landscape');

    //         return $pdf->stream('attendance-report.pdf');
    //   }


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


 public function AttendanceDataCollect($stateId, $branchId, $fromdate, $todate)
{
    $month = \Carbon\Carbon::parse($fromdate)->month;
    $year = \Carbon\Carbon::parse($fromdate)->year;

    $attendanceData = DB::table('monthly_attendance_records as ar')
        ->join('emp_company_table as ect', 'ect.emp_comapny_job_id', '=', 'ar.employee_id')
        ->join('employee_personal_details as epd', 'epd.emp_per_id', '=', 'ect.employee_personal_id')
        ->join('company as c', 'c.company_id', '=', 'ect.company_id')
        ->join('company_entity as ce', 'ce.company_id', '=', 'c.company_id')
        ->join('company_branch as cb', 'cb.branch_entity_id', '=', 'ect.company_branch_id')
        ->join('emp_jobs_dept_detail as ej', 'ej.employee_personal_id', '=', 'ect.employee_personal_id')
        ->leftJoin('designation as d', 'd.designation_id', '=', 'ej.designation')
        ->leftJoin('states as s', 'cb.branch_state_id', '=', 's.id')
        ->leftJoin('master_holidays as mh', function ($join) use ($month, $year) {
            $join->on(function ($query) {
                $query->on('mh.state_id', '=', DB::raw('s.id'))
                    ->orWhere('mh.state_id', '=', 0);
            })
            ->whereMonth('mh.date', $month)
            ->whereYear('mh.date', $year);
        })
        ->leftJoin('company_holidays_list as chl1', function ($join) use ($branchId) {
            $join->on('chl1.holiday_id', '=', 'mh.holiday_id')
                ->where('chl1.branch_id', '=', $branchId);
        })
        ->where('ar.branch_entity_id', $branchId)
        ->where('ar.is_active', 1)
        ->where('ar.monthly_start_date', $fromdate)
        ->where('ar.monthly_end_date', $todate)
        ->select([
            DB::raw("CONCAT(IFNULL(epd.first_name, ''), ' ', IFNULL(epd.middle_name, ''), ' ', IFNULL(epd.last_name, '')) AS fullname"),
            'ect.employee_id',
            'ect.emp_comapny_job_id',
            'ar.id as attendance_reg_id',
            'ar.monthly_start_date',
            'ar.monthly_end_date',
            'c.company_name',
            'cb.branch_name',
            'cb.branch_address',
            'cb.emp_name',
            'cb.location_code',
            'cb.reg_no',
            'cb.working_from_time',
            'cb.working_to_time',
            'cb.interval_from_time',
            'cb.interval_to_time',
            's.state_name',
            's.id as state_id',
            'epd.father_name',
            'epd.spouse_name',
            'epd.gender',
            'epd.date_of_birth',
            'ej.group_date_of_joining',
            'd.designation_name',
            'ce.nature_of_work',
            'cb.branch_prefix',
            'cb.registration_date',
            'cb.branch_manager',
            'ej.shift_start_time',
            'ej.shift_end_time',
            'ej.total_break_hours',
            'ej.esi_no',
            'ej.pf_no',
            DB::raw("GROUP_CONCAT(DISTINCT
                IF(chl1.holiday_id IS NOT NULL,
                    CONCAT(DATE_FORMAT(mh.date, '%d-%m-%Y'), ' - ', mh.holiday_name, ' - ', mh.holiday_type),
                    NULL
                )
                ORDER BY mh.date ASC SEPARATOR ', '
            ) as holiday_details")
        ])
        ->groupBy('ect.employee_id')
        ->get();

    // ✅ Get emp_comapny_job_id list
    $employeeIds = $attendanceData->pluck('emp_comapny_job_id')->toArray();

    // ✅ Fetch daily attendance for these employees
    $dailyAttendanceData = DB::table('daily_attendance_register')
        ->whereIn('employee_id', $employeeIds)
        ->whereBetween('attendance_date', [$fromdate, $todate])
        ->get();

    // ✅ Return both
    return [
        'attendanceData' => $attendanceData,
        'dailyAttendanceData' => $dailyAttendanceData
    ];
}





    private function fetchJoinData($generateFormName, $branchSelect, $startDateCycle, $endDateCycle)
    {
        $attendanceData = null;
        $payData = null;

        if (isset($generateFormName)) {
            // Check for specific form names and assign boolean values
            $one = ($generateFormName === "attendance");
            $two = ($generateFormName === "pay");
            $three = ($generateFormName === "combinedAttendancePay");
            $four = ($generateFormName === "formBQuaterly");
        }

        // Fetch attendance data if the form name matches
        if ($one || $three) {
            $attendanceData = $this->fetchAttendanceData($generateFormName, $branchSelect, $startDateCycle, $endDateCycle);

        }

        // Fetch pay data if the form name matches
        if ($two || $three) {
            $payData = $this->fetchPayData( $branchSelect, $startDateCycle, $endDateCycle);
        }
        // Fetch pay data if the form name matches
        if ($four) {
           return $this->fetchFormBData($branchSelect);
        }

        // Combine attendance and pay data if both exist
        if (isset($attendanceData) && isset($payData)) {
            $combinedDataAttPay = [$attendanceData, $payData];
            return $combinedDataAttPay; // Return the combined data
        }


        return null; // Return null if no data was fetched
    }


    public function ProcessdfgeneratePayReg(Request $request)
    {
        // Uncomment after testing

        $branchId = $request->branch_entity_id;
        $startDateCycle = \Carbon\Carbon::parse($request->start_date);
        $endDateCycle = \Carbon\Carbon::parse($request->end_date);
        $state_id = $request->state_id;
        $fromdate = $startDateCycle->copy()->startOfMonth()->toDateString();
        $todate = $endDateCycle->copy()->endOfMonth()->toDateString();


        $detailsData = collect($this->fetchPayData($branchId, $startDateCycle, $endDateCycle));
        $detailsData = $this->harayaPayReg($detailsData);

        $totalPayableDays = 0;
        $salaryData = 0;
        $totalOtHours = 0;
        $totalLeaveCount = 0;
        $calculateTotalOvertime = 0;

        $data = $detailsData->first();

        $month = $startDateCycle->format('m');
        $year = $startDateCycle->format('Y');
        $employeeIds = $detailsData->pluck('emp_comapny_job_id');

     
        $maleCount = $detailsData->where('gender', 'male')->count() ?? 0;
        $femaleCount = $detailsData->where('gender', 'female')->count() ?? 0;

        $form = $this->getFirstActiveAttendanceForm($state_id,"PR");
        if (!$form) {
            return back()->withErrors(['error' => 'No active forms found for this state.']);
        }

        $pdfViewName = "{$form->directory_name}.{$form->html_form_name}";

        $data = [
            'details' => $detailsData,
            'malecount' => $maleCount,
            'femalecount' => $femaleCount,
            'dailyPCounts' => $dailyPCounts ?? 0,
            'totalPayableDays' => $totalPayableDays,
            'salaryData' => $salaryData,
            'totalOtHours' => $totalOtHours,
            'totalLeaveCount' => $totalLeaveCount,
            'calculateTotalOvertime' => $calculateTotalOvertime,
            'page' => $pdfViewName,
            'is_pdf' => true,
        ];

        if (!empty($pdfViewName)) {
            $pdfContent = \PDF::loadView($pdfViewName, $data)
                ->setPaper('a1', 'landscape')
                ->output();

            $filename = "monthly_payReg_{$branchId}_{$year}_{$month}.pdf";
            $folderPath = "state_{$state_id}/entity_{$branchId}/Pay_register/";

            $uploadedFiles = $this->S3FileUploadController->uploadRawFile([
                [
                    'content' => $pdfContent,
                    'foldername' => $folderPath,
                    'fileName' => $filename,
                    'document_type' => 'monthly_attendance',
                ]
            ], 'PayRegform', $branchId);

            if (empty($uploadedFiles[0]['url'])) {
                return back()->withErrors(['error' => 'PDF upload to S3 failed.']);
            }

            $pdfUrl = $uploadedFiles[0]['url'];
            $pdfPath = ltrim(parse_url($pdfUrl, PHP_URL_PATH), '/');


            $formType = 'Pay_Register';
            $existingPdf = DB::table('pdf_registrations')
                ->where('branch_id', $branchId)
                ->where('formtype', $formType)
                ->whereDate('formdate', $fromdate)
                ->whereDate('todate', $todate)
                ->first();

                 $registrationData = [
                    'branch_id'          => $branchId,
                    'formtype'           => $formType,
                    'registered_url'     => $pdfPath,
                    'state_id'           => $state_id,
                    'formdate'           => $fromdate,
                    'todate'             => $todate,
                    'is_active'          => 1,
                    'updated_at'         => now(),
                    'update_record_date' => null , 
                    'insert_record_date' => null 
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
            'message' => 'Pay Register',
        ];
    }



    public function allPdfGenerate($name = null, $branchId = null, $date = null, $branchCode = null, $prefix = null)
    {
        // Ensure all required parameters are provided
        if (!$name || !$branchId || !$date || !$branchCode || !$prefix) {
            return back()->withErrors(['error' => 'Missing required parameters.']);
        }

        // Replace 'to' with ' - ' for better readability
        $dateRange = str_replace('to', ' - ', $date);
        $dateParts = explode(' - ', $dateRange);

        if (count($dateParts) !== 2) {
            return back()->withErrors(['error' => 'Invalid date range format.']);
        }


        // Trim and parse dates
        try {
            [$startDateCycle, $endDateCycle] = array_map(fn($d) => Carbon::parse(trim($d)), $dateParts);
        } catch (\Exception $e) {
            return back()->withErrors(['error' => 'Invalid date format provided.']);
        }

        // Fetch data based on form type
        switch ($name) {
            case 'attendance':
                $dataFetched = $this->fetchAttendanceData($name, $branchId, $startDateCycle, $endDateCycle, $branchCode);
                $detailsData = $dataFetched['attendanceData'];
                $dailyPCounts = $dataFetched['dailyPCounts'];
                $totalPayableDays = $dataFetched['totalPayableDays'];
                $salaryData = $dataFetched['salaryData'];
                $totalOtHours = $dataFetched['totalOtHours'];
                $totalLeaveCount = $dataFetched['totalLeaveCount'];
                $calculateTotalOvertime = $dataFetched['calculateTotalOvertime'];

                break;
            case 'pay':
             $detailsData = collect($this->fetchPayData( $branchId, $startDateCycle, $endDateCycle));

             $detailsData = $this->harayaPayReg($detailsData);

            //  dd(  $detailsData);
                $totalPayableDays = 0;
                $salaryData = 0;
                $totalOtHours = 0;
                $totalLeaveCount = 0;
                $calculateTotalOvertime = 0;

                break;
            default:
                return back()->withErrors(['error' => 'Invalid form name provided.']);
        }

        if ($detailsData->isEmpty()) {
            return back()->withErrors(['error' => 'No data found for the given criteria.']);
        }

        $data = $detailsData->first();

        // if (!isset($data['id'])) {
        //     return back()->withErrors(['error' => 'Invalid data received.']);
        // }
        // Fetch active state-wise forms based on state ID and prefix
        $stwa = StateWiseAllForms::where([
            ['state_id', '=', $data->state_id],
            ['form_prefix', '=', $prefix],
            ['is_active', '=', 1]
        ])->first();
        if (!$stwa) {
            return back()->withErrors(['error' => 'No active forms found for this state.']);
        }

        $pdfViewName = "{$stwa->directory_name}.{$stwa->html_form_name}";

        // Generate dates array for PDF
        $dates = [];
        $tempDate = clone $startDateCycle;
        while ($tempDate <= $endDateCycle) {
            $dates[] = $tempDate->format('d-m-Y');
            $tempDate->addDay();
        }

        $month = $startDateCycle->format('m');
        $year = $startDateCycle->format('Y');
        $employeeIds = $detailsData->pluck('emp_comapny_job_id');

        $dailyAttendance = DB::table('daily_attendance_register')
            ->whereIn('employee_id', $employeeIds)
            ->whereMonth('attendance_date', $month)
            ->whereYear('attendance_date', $year)
            ->orderBy('employee_id')
            ->orderBy('attendance_date')
            ->get()
            ->groupBy('employee_id');

         $maleCount = $detailsData->where('gender', 'male')->count() ?? 0;
         $femaleCount = $detailsData->where('gender', 'female')->count() ?? 0;
        // Prepare data for PDF view
        $data = [
            'details' => $detailsData,
            'malecount' =>$maleCount ,
             'femalecount' =>$femaleCount,
            'dates' => $dates,
            'dailyAttendance' => $dailyAttendance,
            'dailyPCounts' => isset($dailyPCounts) ? $dailyPCounts : 0,
            'totalPayableDays' => $totalPayableDays,
            'salaryData' => $salaryData,
            'totalOtHours' => $totalOtHours,
            'totalLeaveCount' =>$totalLeaveCount,
            'calculateTotalOvertime'=>$calculateTotalOvertime,
            'page' => $pdfViewName,
            'is_pdf' => true,
        ];

        //dd($data);
        // $pdf = PDF::loadView($data['page'], $data)
        //   ->setPaper('a1', 'landscape');
        // return $pdf->download('pdf-generation.pdf');
        // Generate and return the PDF
        $pdf = PDF::loadView($data['page'], $data)
        ->setPaper( 'a1' ,'landscape');
        return $pdf->stream('pdf-generation.pdf');
    }


    public function harayaPayReg($detailsData)
    {
        return $detailsData->map(function ($item) {
            // Salary calculation
            $earned = floatval($item->EARNED_WAGES_TOTAL);
            $deductions = floatval($item->DEDUCTIONS_TOTAL);
            $net = floatval($item->NET_PAYABLE);
            $expectedNet = $earned - $deductions;
            $diff = round($expectedNet - $net, 2);
            $item->balance_amount = ($diff == 0.00) ? 0 : $diff;

            return $item;
        });
    }



    public function fetchAttendanceData($generateFormName, $branchSelect, $startDateCycle, $endDateCycle,)
    {
        $month = date('m', strtotime($startDateCycle));
        $year = date('Y', strtotime($startDateCycle));


           $attendanceData = DB::table('monthly_attendance_records as ar')
                ->join('daily_attendance_register as dar', 'dar.employee_id', '=', 'ar.employee_id') // ✅ Correct alias for daily
                ->join('emp_company_table as ect', 'ect.emp_comapny_job_id', '=', 'ar.employee_id')
                ->join('employee_personal_details as epd', 'epd.emp_per_id', '=', 'ect.employee_personal_id')
                ->join('company as c', 'c.company_id', '=', 'ect.company_id')
                ->join('company_entity as ce', 'ce.company_id', '=', 'c.company_id')
                ->join('company_branch as cb', 'cb.branch_entity_id', '=', 'ect.company_branch_id')
                ->join('emp_jobs_dept_detail as ej', 'ej.employee_personal_id', '=', 'ect.employee_personal_id')
                ->leftJoin('designation as d', 'd.designation_id', '=', 'ej.designation')
                ->leftJoin('states as s', 'cb.branch_state_id', '=', 's.id')
                ->leftJoin('master_holidays as mh', function ($join) use ($month, $year) {
                    $join->on(function ($query) {
                        $query->on('mh.state_id', '=', DB::raw('s.id'))
                            ->orWhere('mh.state_id', '=', 0);
                    })
                    ->whereMonth('mh.date', $month)
                    ->whereYear('mh.date', $year);
                })
                ->leftJoin('company_holidays_list as chl1', function ($join) use ($branchSelect) {
                    $join->on('chl1.holiday_id', '=', 'mh.holiday_id')
                        ->where('chl1.branch_id', '=', $branchSelect);
                })
                ->where('ar.branch_entity_id', $branchSelect)
                ->where('ar.is_active', 1)
                ->where('ar.monthly_start_date', $startDateCycle)
                ->where('ar.monthly_end_date', $endDateCycle)
                // ->where('cb.branch_prefix', $branchCode)
                ->select([
                    DB::raw("CONCAT(IFNULL(epd.first_name, ''), ' ', IFNULL(epd.middle_name, ''), ' ', IFNULL(epd.last_name, '')) AS fullname"),
                    'ect.employee_id',
                    'ect.emp_comapny_job_id',
                    'ar.id as attendance_reg_id',
                    'ar.monthly_start_date',
                    'ar.monthly_end_date',
                    'c.company_name',
                    'cb.branch_name',
                    'cb.branch_address',
                    'cb.emp_name',
                    'cb.location_code',
                    'cb.reg_no',
                    'cb.working_from_time',
                    'cb.working_to_time',
                    'cb.interval_from_time',
                    'cb.interval_to_time',
                    's.state_name',
                    's.id as state_id',
                    'epd.father_name',
                    'epd.spouse_name',
                    'epd.gender',
                    'epd.date_of_birth',
                    'ej.group_date_of_joining',
                    'd.designation_name',
                    'ce.nature_of_work',
                    'cb.branch_prefix',
                    'cb.registration_date',
                    'cb.branch_manager',
                    'ej.shift_start_time',
                    'ej.shift_end_time',
                    'ej.total_break_hours',
                    'ej.esi_no',
                    'ej.pf_no',
                    DB::raw("GROUP_CONCAT(DISTINCT
                        IF(chl1.holiday_id IS NOT NULL,
                            CONCAT(DATE_FORMAT(mh.date, '%d-%m-%Y'), ' - ', mh.holiday_name, ' - ', mh.holiday_type),
                            NULL
                        )
                        ORDER BY mh.date ASC SEPARATOR ', '
                    ) as holiday_details")
                ])
                ->groupBy('ect.employee_id')
                ->get();



         $calculateTotalOvertime =   $this->calculateTotalOvertime($attendanceData);


    $employeeIds = $attendanceData->pluck('emp_comapny_job_id');
    $dailyAttendance = DB::table('daily_attendance_register')
        ->whereIn('employee_id', $employeeIds)
        ->whereMonth('attendance_date', $month)
        ->whereYear('attendance_date', $year)
        ->orderBy('employee_id')
        ->orderBy('attendance_date')
        ->get()
        ->groupBy('employee_id');

        $attendanceData = $attendanceData->map(function ($record) use ($dailyAttendance) {
            $employeeId = $record->emp_comapny_job_id;  // Assuming emp_comapny_job_id is the unique ID for the employee

            // Get the comp-off count for this employee
            $compOffCount = $dailyAttendance[$employeeId]->where('attendance_status', 'comp-off')->count();

            // Get the comp-off dates for this employee
            $compOffDates = $dailyAttendance[$employeeId]->where('attendance_status', 'comp-off')->pluck('attendance_date');

            // Format the comp-off dates for this employee
            $formattedCompOffDates = $compOffDates->map(function ($date) {
                return Carbon::parse($date)->format('d-m-Y');
            })->unique()->values(); // Optional: remove duplicates if needed

            // Add comp-off count and dates to the record
            $record->comp_off_count = $compOffCount;
            $record->comp_off_dates = $formattedCompOffDates->toArray();

            return $record;
        });

        // Step 1: Fetch comp_off_remuneration details grouped by employee_id
        $payRegisterDetails = PayRegister::whereIn('pay_register.employee_id', $employeeIds)
            ->join('sub_pay_reg', 'pay_register.employee_id', '=', 'sub_pay_reg.employee_id')
            ->whereMonth('pay_register.monthly_start_date', $month)
            ->whereYear('pay_register.monthly_start_date', $year)
            ->orderBy('pay_register.employee_id')
            ->orderBy('pay_register.monthly_start_date')
            ->select(
                'pay_register.employee_id',
                'sub_pay_reg.comp_off_remuneration'
            )
            ->get()
            ->groupBy('employee_id'); // Result: Collection with employee_id as key

        // Step 2: Merge comp_off_remuneration into attendanceData
        $attendanceData = $attendanceData->map(function ($record) use ($payRegisterDetails) {
            $employeeId = $record->emp_comapny_job_id;

            $record->comp_off_remuneration = 0; // Default value

            if (isset($payRegisterDetails[$employeeId])) {
                // Use sum if there are multiple comp_off_remuneration records for this employee
                $record->comp_off_remuneration = $payRegisterDetails[$employeeId]->sum('comp_off_remuneration');
                // Or use first() if you're expecting only one
                // $record->comp_off_remuneration = $payRegisterDetails[$employeeId]->first()->comp_off_remuneration;
            }

            return $record;
        });


        $dailyPCounts = collect();
        $current = Carbon::parse($startDateCycle);
        $end = Carbon::parse($endDateCycle);

        while ($current <= $end) {
            $dateKey = $current->format('d-m-Y');
            $dailyPCounts->put($dateKey, 0);
            $current->addDay();
        }

        $totalLeaveCount = $dailyAttendance->reduce(function ($carry, $attendances) {
            return $carry + $attendances->where('attendance_status', 'L')->count();
        }, 0);



        $partialStatuses = ['P/A', 'A/P', 'H/P', 'P/H', 'P:A', 'A:P'];
        foreach ($dailyAttendance as $employeeId => $attendances) {
            foreach ($attendances as $attendance) {



                $dateKey = Carbon::parse($attendance->attendance_date)->format('d-m-Y');
                $currentCount = $dailyPCounts->get($dateKey, 0);

                if ($attendance->attendance_status === 'P') {
                    $dailyPCounts->put($dateKey, $currentCount + 1);
                } elseif (in_array($attendance->attendance_status, $partialStatuses)) {
                    $dailyPCounts->put($dateKey, $currentCount + 0.5);
                }



            }
        }

        $payableDaysPerEmployee = [];
        $workingHoursPerDay = 8;
        $nonPayable = ['A', 'L', '0', 'E', '-'];
        $halfDayStatuses = ['P/A', 'A/P', 'H/P', 'P/H', 'P:A', 'A:P'];

        foreach ($dailyAttendance as $employeeId => $attendances) {
            $payable = 0;

            foreach ($attendances as $attendance) {
                $status = $attendance->attendance_status;

                if (in_array($status, $nonPayable)) {
                    continue;
                } elseif (in_array($status, $halfDayStatuses)) {
                    $payable += 0.5;
                } else {
                    $payable += 1;
                }
            }

            $payableDaysPerEmployee[$employeeId] = $payable;
        }

        foreach ($attendanceData as $data) {
            $empId = $data->emp_comapny_job_id;
            $data->noOfPayableDays = $payableDaysPerEmployee[$empId] ?? 0;
        }

        $salaryData = DB::table('sub_pay_reg')
            ->join('pay_register', 'sub_pay_reg.pay_reg_id', '=', 'pay_register.pay_reg_id')
            ->where('pay_register.branch_entity_id',$branchSelect)
            ->whereMonth('pay_register.monthly_start_date',$month)
            ->whereYear('pay_register.monthly_start_date',$year)
            ->select(
                'sub_pay_reg.employee_id',
                DB::raw('YEAR(pay_register.monthly_start_date) as year'),
                DB::raw('MONTH(pay_register.monthly_start_date) as month'),
                DB::raw('SUM(
                    COALESCE(sub_pay_reg.BASIC, 0) +
                    COALESCE(sub_pay_reg.DA_VDA, 0) +
                    COALESCE(sub_pay_reg.H_R_A, 0) +
                    COALESCE(sub_pay_reg.SPL_ALL, 0) +
                    COALESCE(sub_pay_reg.OTHERS, 0)
                ) as total_salary'),
                DB::raw('SUM(COALESCE(sub_pay_reg.OT, 0)) as total_ot_amount')
            )
            ->groupBy('sub_pay_reg.employee_id', 'year', 'month')
            ->orderBy('sub_pay_reg.employee_id')
            ->orderBy('year')
            ->orderBy('month')
            ->get();
        $salaryMap = $salaryData->keyBy('employee_id');

        foreach ($attendanceData as $data) {
            $empId = $data->emp_comapny_job_id;

            $salary = $salaryMap[$empId] ?? null;

            if ($salary) {
                $noOfPayableDays = $data->noOfPayableDays ?? 0;
                $totalSalary = $salary->total_salary ?? 0;
                $perDaySalary = ($noOfPayableDays > 0) ? $totalSalary / $noOfPayableDays : 0;
                $perHourSalary = ($workingHoursPerDay > 0) ? $perDaySalary / $workingHoursPerDay : 0;

                $otAmount = $salary->total_ot_amount ?? 0;
                $otHours = ($perHourSalary > 0) ? round($otAmount / $perHourSalary, 2) : 0;

                $data->ot_hours = round($otHours, 2);
            } else {
                $data->ot_hours = 0;
            }
        }
        $absentDaysPerEmployee = [];

        foreach ($dailyAttendance as $employeeId => $attendances) {
            $absent = 0;

            foreach ($attendances as $attendance) {
                if ($attendance->attendance_status === 'A') {
                    $absent++;
                }
            }

            $absentDaysPerEmployee[$employeeId] = $absent;
        }
        foreach ($attendanceData as $data) {
            $empId = $data->emp_comapny_job_id;
            $data->noOfAbsentDays = $absentDaysPerEmployee[$empId] ?? 0;
        }




        $salaryMap = $salaryData->keyBy('employee_id');
        foreach ($attendanceData as $data) {
            $empId = $data->emp_comapny_job_id;
            $year = date('Y', strtotime($startDateCycle));
            $month = date('m', strtotime($startDateCycle));
            $totalDaysInMonth = cal_days_in_month(CAL_GREGORIAN, $month, $year);

            // Retrieve the salary entry from the salaryMap
            $salaryEntry = $salaryMap->get($empId);
            $employeeSalary = $salaryEntry ? $salaryEntry->total_salary : 0;
            $perDayWage = $totalDaysInMonth > 0 ? $employeeSalary / $totalDaysInMonth : 0;

            $totalWagesForNationalHolidays = 0;
            $totalWagesForRegionalHolidays = 0;
            $totalWagesForOptionalHolidays = 0;

            // Extract holiday details
            $holidayDetails = explode(', ', $data->holiday_details);
            foreach ($holidayDetails as $holidayDetail) {
                $holidayParts = explode(' - ', $holidayDetail);
                if (count($holidayParts) !== 3) {
                    error_log("Skipping invalid holiday detail: " . $holidayDetail);
                    continue;
                }

                list($holidayDate, $holidayName, $holidayType) = $holidayParts;
                $holiday = \DateTime::createFromFormat('d-m-Y', $holidayDate);
                if (!$holiday) {
                    error_log("Invalid date format for holiday: " . $holidayDate);
                    continue;
                }

                $startDate = new \DateTime($startDateCycle);
                $endDate = new \DateTime($endDateCycle);
                if ($holiday >= $startDate && $holiday <= $endDate) {
                    $formattedHoliday = $holiday->format('Y-m-d');
                    // Get the daily attendance record for this employee on the holiday date.
                    $attendanceForEmp = $dailyAttendance[$empId] ?? collect();
                    $attendanceOnHoliday = $attendanceForEmp->firstWhere('attendance_date', $formattedHoliday);
                    if ($attendanceOnHoliday) {
                        $status = $attendanceOnHoliday->attendance_status;
                        $isPresent = $status === 'P' || in_array($status, $partialStatuses);
                        if ($isPresent) {
                            switch (strtolower(trim($holidayType))) {
                                case 'national':
                                    $totalWagesForNationalHolidays += ($perDayWage * 2);
                                    break;
                                case 'regional':
                                    $totalWagesForRegionalHolidays += ($perDayWage * 2);
                                    break;
                                case 'optional':
                                    $totalWagesForOptionalHolidays += ($perDayWage * 2);
                                    break;
                                default:
                                    \Log::warning("Unknown holiday type for employee $empId: $holidayType");
                            }

                        }
                    }
                }
            }
                $totalWagesForRegionalAndOptionalHolidays = $totalWagesForRegionalHolidays + $totalWagesForOptionalHolidays;

                // Attach the calculated holiday wages to the attendance record.
                $data->totalWagesForNationalHolidays = $totalWagesForNationalHolidays;
                $data->totalWagesForRegionalAndOptionalHolidays = $totalWagesForRegionalAndOptionalHolidays;
            }
                    $totalPayableDays = collect($attendanceData)->sum('noOfPayableDays');
                    $totalOtHours = collect($attendanceData)->sum('ot_hours');


                    return [
                        'totalLeaveCount' =>$totalLeaveCount,
                        'attendanceData' => $attendanceData,
                        'dailyPCounts' => collect($dailyPCounts),
                        'totalPayableDays' => $totalPayableDays,
                        'salaryData' => $salaryData,
                        'totalOtHours' => $totalOtHours,
                        'calculateTotalOvertime' => $calculateTotalOvertime,

                    ];
                }



    public function fetchPayData( $branchSelect, $startDateCycle, $endDateCycle)
    {
        $year = date('Y', strtotime($startDateCycle));
        $month = date('m', strtotime($startDateCycle));

        $payRegisterDetails = PayRegister::join('emp_company_table', 'emp_company_table.emp_comapny_job_id', '=', 'pay_register.employee_id')
            ->join('sub_pay_reg as spr', 'spr.pay_reg_id', '=', 'pay_register.pay_reg_id')
            ->join('employee_personal_details', 'employee_personal_details.emp_per_id', '=', 'emp_company_table.employee_personal_id')
            ->join('emp_jobs_dept_detail', 'emp_jobs_dept_detail.employee_personal_id', '=', 'employee_personal_details.emp_per_id')
            ->join('company', 'company.company_id', '=', 'emp_company_table.company_id')
            ->join('company_branch', 'company_branch.branch_entity_id', '=', 'emp_company_table.company_branch_id')
            ->join('monthly_attendance_records', 'monthly_attendance_records.employee_id', '=', 'pay_register.employee_id')
            ->leftJoin('states', 'company_branch.branch_state_id', '=', 'states.id')
            ->leftJoin('master_holidays', function ($join) use ($month, $year) {
                $join->on(function ($query) {
                    $query->on('master_holidays.state_id', '=', DB::raw('states.id'))
                          ->orWhere('master_holidays.state_id', '=', 0); // Global holidays
                })
                ->whereMonth('master_holidays.date', '=', $month)
                ->whereYear('master_holidays.date', '=', $year);
            })
            ->leftJoin('company_holidays_list as chl1', function($join) use ($branchSelect) {
                $join->on('chl1.holiday_id', '=', 'master_holidays.holiday_id')
                     ->where('chl1.branch_id', '=', $branchSelect);
            })
            ->where('pay_register.branch_entity_id', $branchSelect)
            ->where('emp_company_table.is_active', 1)
            ->where('pay_register.is_active', 1)
            ->where('pay_register.monthly_start_date', $startDateCycle)
            ->where('pay_register.monthly_end_date', $endDateCycle)
            ->select(
                DB::raw("CONCAT(
                            IFNULL(employee_personal_details.first_name, ''), ' ',
                            IFNULL(employee_personal_details.middle_name, ''), ' ',
                            IFNULL(employee_personal_details.last_name, '')
                        ) as fullname"),

                'employee_personal_details.father_name',
                'employee_personal_details.spouse_name',
                'emp_jobs_dept_detail.designation',

                'emp_company_table.employee_id as employee_ids',
                'emp_company_table.emp_comapny_job_id',
                'pay_register.pay_reg_id',
                'spr.*',
                'monthly_attendance_records.*',
                'company.company_name',
                'company_branch.location_code',
                'states.state_name',
                'states.id as state_id',
                'company_branch.branch_name',
                'company_branch.branch_address',
                'company_branch.emp_name',
                'pay_register.monthly_start_date',
                'company_branch.branch_prefix',
                'company_branch.reg_no',
                'company_branch.registration_date',
                'company_branch.branch_manager',
                'employee_personal_details.gender',
                'spr.DATE_OF_PAYMENT',
                DB::raw('YEAR(CURDATE()) - YEAR(employee_personal_details.date_of_birth) AS age'),
                DB::raw('(SELECT COUNT(*) FROM employee_personal_details
                        JOIN emp_company_table ect ON ect.employee_personal_id = employee_personal_details.emp_per_id
                        WHERE employee_personal_details.gender = "male"
                        AND ect.is_active = 1
                        AND TIMESTAMPDIFF(YEAR, employee_personal_details.date_of_birth, CURDATE()) BETWEEN 14 AND 18
                        AND ect.company_branch_id = company_branch.branch_entity_id
                        ) AS male_over_14'),
                DB::raw('(SELECT COUNT(*) FROM employee_personal_details
                        JOIN emp_company_table ect ON ect.employee_personal_id = employee_personal_details.emp_per_id
                        WHERE employee_personal_details.gender = "female"
                        AND ect.is_active = 1
                        AND TIMESTAMPDIFF(YEAR, employee_personal_details.date_of_birth, CURDATE()) BETWEEN 14 AND 18
                        AND ect.company_branch_id = company_branch.branch_entity_id
                        ) AS female_over_14'),
                        DB::raw('GROUP_CONCAT(DISTINCT
                        IF(chl1.holiday_id IS NOT NULL,
                            CONCAT(DATE_FORMAT(master_holidays.date, "%d-%m-%Y"), " - ", master_holidays.holiday_name, " - ", master_holidays.holiday_type),
                            NULL
                        )
                        ORDER BY master_holidays.date ASC SEPARATOR ", ") as holiday_details')
                                )
            ->groupBy('emp_company_table.employee_id')
            ->get();
            $employeeIds = $payRegisterDetails->pluck('employee_id');
        $dailyAttendance = DB::table('daily_attendance_register')
            ->whereIn('employee_id', $employeeIds)
            ->whereMonth('attendance_date', $month)
            ->whereYear('attendance_date', $year)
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
                DB::raw('YEAR(pay_register.monthly_start_date) as year'),
                DB::raw('MONTH(pay_register.monthly_start_date) as month'),
                DB::raw('SUM(
                    COALESCE(sub_pay_reg.BASIC, 0) +
                    COALESCE(sub_pay_reg.DA_VDA, 0) +
                    COALESCE(sub_pay_reg.H_R_A, 0) +
                    COALESCE(sub_pay_reg.SPL_ALL, 0) +
                    COALESCE(sub_pay_reg.OTHERS, 0)
                ) as total_salary'),
                DB::raw('SUM(COALESCE(sub_pay_reg.OT, 0)) as total_ot_amount')
            )
            ->groupBy('sub_pay_reg.employee_id', 'year', 'month')
            ->orderBy('sub_pay_reg.employee_id')
            ->orderBy('year')
            ->orderBy('month')
            ->get();
            $dailyPCounts = collect();
                $current = Carbon::parse($startDateCycle);
                $end = Carbon::parse($endDateCycle);

                while ($current <= $end) {
                    $dateKey = $current->format('d-m-Y');
                    $dailyPCounts->put($dateKey, 0);
                    $current->addDay();
                }


        $salaryMap = $salaryData->keyBy('employee_id');
        $partialStatuses = ['P/A', 'A/P', 'H/P', 'P/H', 'P:A', 'A:P'];

        foreach ($dailyAttendance as $employeeId => $attendances) {
            foreach ($attendances as $attendance) {
                $dateKey = Carbon::parse($attendance->attendance_date)->format('d-m-Y');
                $currentCount = $dailyPCounts->get($dateKey, 0);

                if ($attendance->attendance_status === 'P') {
                    $dailyPCounts->put($dateKey, $currentCount + 1);
                } elseif (in_array($attendance->attendance_status, $partialStatuses)) {
                    $dailyPCounts->put($dateKey, $currentCount + 0.5);
                }
            }
        }

            foreach ($payRegisterDetails as $data) {
            $empId = $data->emp_comapny_job_id;

            $year = date('Y', strtotime($startDateCycle));
            $month = date('m', strtotime($startDateCycle));
            $totalDaysInMonth = cal_days_in_month(CAL_GREGORIAN, $month, $year);

            // Retrieve the salary entry from the salaryMap
            $salaryEntry = $salaryMap->get($empId);
            $employeeSalary = $salaryEntry ? $salaryEntry->total_salary : 0;
            $perDayWage = $totalDaysInMonth > 0 ? $employeeSalary / $totalDaysInMonth : 0;

            $totalWagesForNationalHolidays = 0;
            $totalWagesForRegionalHolidays = 0;
            $totalWagesForOptionalHolidays = 0;

            // Extract holiday details
            $holidayDetails = explode(', ', $data->holiday_details);
            foreach ($holidayDetails as $holidayDetail) {
                $holidayParts = explode(' - ', $holidayDetail);
                if (count($holidayParts) !== 3) {
                    error_log("Skipping invalid holiday detail: " . $holidayDetail);
                    continue;
                }

                list($holidayDate, $holidayName, $holidayType) = $holidayParts;
                $holiday = \DateTime::createFromFormat('d-m-Y', $holidayDate);
                if (!$holiday) {
                    error_log("Invalid date format for holiday: " . $holidayDate);
                    continue;
                }

                $startDate = new \DateTime($startDateCycle);
                $endDate = new \DateTime($endDateCycle);
                if ($holiday >= $startDate && $holiday <= $endDate) {
                    $formattedHoliday = $holiday->format('Y-m-d');
                    // Get the daily attendance record for this employee on the holiday date.
                    $attendanceForEmp = $dailyAttendance[$empId] ?? collect();
                    $attendanceOnHoliday = $attendanceForEmp->firstWhere('attendance_date', $formattedHoliday);
                    if ($attendanceOnHoliday) {
                        $status = $attendanceOnHoliday->attendance_status;
                        $isPresent = $status === 'P' || in_array($status, $partialStatuses);
                        if ($isPresent) {
                            switch (strtolower(trim($holidayType))) {
                                case 'national':
                                    $totalWagesForNationalHolidays += ($perDayWage * 2);
                                    break;
                                case 'regional':
                                    $totalWagesForRegionalHolidays += ($perDayWage * 2);
                                    break;
                                case 'optional':
                                    $totalWagesForOptionalHolidays += ($perDayWage * 2);
                                    break;
                                default:
                                    \Log::warning("Unknown holiday type for employee $empId: $holidayType");
                            }

                        }
                    }
                }
            }
            // Attach the calculated holiday wages to the attendance record.
            $data->totalWagesForNationalHolidays = $totalWagesForNationalHolidays;
        }
        return $payRegisterDetails->map(function ($item) use ($startDateCycle, $endDateCycle) {
            $current_salary_advance = isset($item->SAL_ADV) && is_numeric($item->SAL_ADV) ? (float)$item->SAL_ADV : 0;
            $current_damages = isset($item->DAMAGES_LOSS) && is_numeric($item->DAMAGES_LOSS) ? (float)$item->DAMAGES_LOSS : 0;
            $current_fines = isset($item->FINES) && is_numeric($item->FINES) ? (float)$item->FINES : 0;

            $current_damages = ($current_damages == 0 && $current_fines == 0) ? "Nill" : ($current_fines + $current_damages);

            $previousMonthStart = date('Y-m-d', strtotime($startDateCycle . ' -1 month'));
            $previousMonthEnd = date('Y-m-d', strtotime($endDateCycle . ' -1 month'));

            $previousMonthData = PayRegister::join('emp_company_table', 'emp_company_table.emp_comapny_job_id', '=', 'pay_register.employee_id')
                ->join('sub_pay_reg as spr', 'spr.pay_reg_id', '=', 'pay_register.pay_reg_id')
                ->where('emp_company_table.employee_id', $item->employee_id)
                ->where('pay_register.monthly_start_date', $previousMonthStart)
                ->where('pay_register.monthly_end_date', $previousMonthEnd)
                ->select('spr.*')
                ->first();

            $previous_salary_advance = 0;
            $previous_all_damages = 0;

            if ($previousMonthData) {
                $previous_salary_advance = is_numeric($previousMonthData->SAL_ADV) ? (float)$previousMonthData->SAL_ADV : 0;
                $previous_damages = is_numeric($previousMonthData->DAMAGES_LOSS) ? (float)$previousMonthData->DAMAGES_LOSS : 0;
                $previous_fines = is_numeric($previousMonthData->FINES) ? (float)$previousMonthData->FINES : 0;

                $previous_all_damages = ($previous_damages == 0 && $previous_fines == 0) ? "Nill" : ($previous_damages + $previous_fines);
            }

            $recovery = max(0, $previous_salary_advance - $current_salary_advance);
            $pending = ($current_salary_advance == 0) ? "Nill" : $current_salary_advance;
            $beginingOfMonth = $pending;

            $recovery_damages = (is_numeric($previous_all_damages) && is_numeric($current_damages)) ? max(0, $previous_all_damages - $current_damages) : "Nill";
            $pending_damages = $current_damages;
            $beginingOfMonth_damages = $pending_damages;

            $totalPCount = 0;

            if (isset($item->attendance_details)) {
                $decodedDetails = json_decode($item->attendance_details, true);
                if (json_last_error() === JSON_ERROR_NONE) {
                    $dateKeys = array_filter(array_keys($decodedDetails), fn($key) => preg_match('/^\d{2}-\d{2}-\d{4}$/', $key));

                    foreach ($dateKeys as $dateKey) {
                        if ($decodedDetails[$dateKey] === 'P') {
                            $totalPCount++;
                        }
                    }
                }
            }

            // Add calculated values to each item
            $item->recovery = $recovery;
            $item->pending = $pending;
            $item->beginingOfMonth = $beginingOfMonth;

            $item->recovery_damages = $recovery_damages;
            $item->pending_damages = $pending_damages;
            $item->beginingOfMonth_damages = $beginingOfMonth_damages;
            $item->p_count = $totalPCount;

            $item->current_damages = $current_damages;
            return $item;
        });
    }

            public function fetchFormBData($branchSelect, $year)
        {
            $quarterMonths = [
                'Quarter_ending_march'     => [1, 2, 3],
                'Quarter_ending_june'      => [4, 5, 6],
                'Quarter_ending_september' => [7, 8, 9],
                'Quarter_ending_december'  => [10, 11, 12],
            ];

           $UnpaidAccumulationresults = CompanyModel::join('emp_company_table', 'emp_company_table.company_id', '=', 'company.company_id')
                ->join('company_branch', 'company_branch.branch_entity_id', '=', 'emp_company_table.company_branch_id')
                ->leftJoin('states', 'company_branch.branch_state_id', '=', 'states.id')
                ->where('company_branch.branch_entity_id', '=', $branchSelect)
                ->leftJoin('unpaid_accumulations', function ($join) use ($branchSelect, $year) {
                    $join->on('unpaid_accumulations.employee_id', '=', 'emp_company_table.emp_comapny_job_id');

                    if ($branchSelect) {

                        $join->where(function ($q) use ($branchSelect) {
                            $q->where('unpaid_accumulations.branch_entity_id', $branchSelect)
                            ->orWhereNull('unpaid_accumulations.branch_entity_id');
                        });
                    }

                    if ($year) {
                        $join->where(function ($q) use ($year) {
                            $q->whereYear('unpaid_accumulations.unpaid_monthly_start_date', $year)
                            ->orWhereNull('unpaid_accumulations.unpaid_monthly_start_date');
                        });
                    }
                })
                ->where('emp_company_table.is_active', 1)
                ->select(
                       'company_branch.branch_name',
                    'company_branch.branch_address',
                    'company_branch.location_code',
                    'company.company_name',
                    'states.id as state_id',
                    'states.state_name',
                    'unpaid_accumulations.employee_id',
                    'unpaid_accumulations.unpaid_monthly_start_date',
                    'unpaid_accumulations.unpaid_emp_details'
                )
                ->get();


            $hasData = $UnpaidAccumulationresults->isNotEmpty();

            if ($hasData) {
                $firstRecord     = $UnpaidAccumulationresults->first();
                $company_name    = $firstRecord->company_name ?? null;
                $branch_name     = $firstRecord->branch_name;
                $branch_address  = $firstRecord->branch_address;
                $location_code   = $firstRecord->location_code;
                $state_name      = $firstRecord->state_name;
                $state_id        = $firstRecord->state_id;
            }

            $totals = [];


            foreach ($quarterMonths as $quarterKey => $months) {
                // Filter records for this quarter's months
                $filtered = $UnpaidAccumulationresults->filter(function ($item) use ($months) {
                    $month = (int) date('n', strtotime($item->unpaid_monthly_start_date));
                    return in_array($month, $months);
                });

                foreach ($filtered as $item) {
                    $details = json_decode($item->unpaid_emp_details, true);
                    if (!$details) {
                        continue; // skip if JSON decode fails
                    }

                    // Safely cast fields to float, defaulting to 0
                    $basic = (float) ($details['UNPAID_ACCUMULATION_BASIC_WAGES'] ?? 0);
                    $ot = (float) ($details['UNPAID_ACCUMULATION_OT'] ?? 0);
                    $daVda = (float) ($details['UNPAID_ACCUMULATION_DA_VDA'] ?? 0);
                    $lwf = (float) ($details['UNPAID_ACCUMULATION_LWF'] ?? 0);
                    $gratuity = (float) ($details['UNPAID_ACCUMULATION_GRATUITY_AMOUNT'] ?? 0);
                    $pt = (float) ($details['UNPAID_ACCUMULATION_PT'] ?? 0);
                    $pf = (float) ($details['UNPAID_ACCUMULATION_PF'] ?? 0);
                    $esi = (float) ($details['UNPAID_ACCUMULATION_ESI'] ?? 0);
                    $tds = (float) ($details['UNPAID_ACCUMULATION_TDS'] ?? 0);
                    $fines = (float) ($details['UNPAID_ACCUMULATION_FINES'] ?? 0);
                    $damages = (float) ($details['UNPAID_ACCUMULATION_DAMAGES_LOSS'] ?? 0);
                    $otherDeduction = (float) ($details['UNPAID_ACCUMULATION_OTHER_DEDUCTION'] ?? 0);
                    $bonus = (float) ($details['UNPAID_ACCUMULATION_ATTENDANCE_BONUS'] ?? 0);

                    $totals["{$quarterKey}_total"] = ($totals["{$quarterKey}_total"] ?? 0) + $basic + $ot + $daVda + $lwf + $pt + $pf + $esi + $tds + $fines + $damages + $otherDeduction;
                    $totals["{$quarterKey}_total_basic"] = ($totals["{$quarterKey}_total_basic"] ?? 0) + $basic;
                    $totals["{$quarterKey}_total_OT"] = ($totals["{$quarterKey}_total_OT"] ?? 0) + $ot;
                    $totals["{$quarterKey}_total_DA_VDA"] = ($totals["{$quarterKey}_total_DA_VDA"] ?? 0) + $daVda;
                    $totals["{$quarterKey}_total_LWF"] = ($totals["{$quarterKey}_total_LWF"] ?? 0) + $lwf;
                    $totals["{$quarterKey}_total_gratuity"] = ($totals["{$quarterKey}_total_gratuity"] ?? 0) + $gratuity;
                    $totals["{$quarterKey}_total_standard_order"] = ($totals["{$quarterKey}_total_standard_order"] ?? 0) + $pt + $pf + $esi + $tds + $lwf;
                    $totals["{$quarterKey}_total_deduction_wages"] = ($totals["{$quarterKey}_total_deduction_wages"] ?? 0) + $fines + $damages + $otherDeduction;
                    $totals["{$quarterKey}_total_bonus"] = ($totals["{$quarterKey}_total_bonus"] ?? 0) + $bonus;
                    $totals["{$quarterKey}_total_unpaid_accumulations"] = ($totals["{$quarterKey}_total_unpaid_accumulations"] ?? 0) + $otherDeduction;
                }
            }

            $quartersMap = [
                'Quarter_ending_march'     => 'q1',
                'Quarter_ending_june'      => 'q2',
                'Quarter_ending_september' => 'q3',
                'Quarter_ending_december'  => 'q4',
            ];

            $groupedQuarters = [];

            foreach ($quartersMap as $quarterPrefix => $quarterKey) {
                foreach ($totals as $key => $value) {
                    if (str_starts_with($key, $quarterPrefix)) {
                        $groupedQuarters[$quarterKey][$key] = $value;
                    }
                }
            }

            $returnData = [
                'quarterly_totals' => $groupedQuarters,
            ];

            if ($hasData) {
                $returnData = array_merge($returnData, [
                    'company_name'    => $company_name ?? null,
                     'branch_name'   => $branch_name,
                    'branch_address'  => $branch_address,
                    'location_code'   => $location_code,
                    'state_name'      => $state_name,
                    'state_id'        => $state_id,
                ]);
            }

            return $returnData;
        }


        // public function fetchFormBData($branchSelect, $year)
        // {
        //     // Fetch pay register details with necessary joins
        //     $payRegisterDetails = PayRegister::join('emp_company_table', 'emp_company_table.emp_comapny_job_id', '=', 'pay_register.employee_id')
        //         ->join('sub_pay_reg as spr', 'spr.pay_reg_id', '=', 'pay_register.pay_reg_id')
        //         ->join('company', 'company.company_id', '=', 'emp_company_table.company_id')
        //         ->join('company_branch', 'company_branch.branch_entity_id', '=', 'emp_company_table.company_branch_id')
        //         ->leftJoin('states', 'company_branch.branch_state_id', '=', 'states.id')
        //         ->where('pay_register.branch_entity_id', $branchSelect)
        //         ->whereYear('pay_register.monthly_start_date', $year)

        //         ->where('emp_company_table.is_active', 1)
        //         ->select(
        //             'pay_register.employee_id',
        //             'company.company_name',
        //             'company_branch.location_code',
        //             'states.state_name',
        //             'spr.*',
        //             'states.id',
        //                'company_branch.branch_name',
       // 'company_branch.branch_address',
        //             'company_branch.branch_entity_id',
        //             'pay_register.monthly_start_date',
        //             'pay_register.monthly_end_date'
        //         )
        //         ->selectRaw('YEAR(pay_register.monthly_start_date) as year')
        //         ->groupBy('pay_register.employee_id', 'company.company_name', 'company_branch.location_code', 'states.state_name', 'company_branch.branch_address')
        //         ->get();

        //     // Initialize totals
        //     $totals = [
        //         'Quarter_ending_march_total' => 0,
        //         'Quarter_ending_june_total' => 0,
        //         'Quarter_ending_september_total' => 0,
        //         'Quarter_ending_december_total' => 0,
        //         'Quarter_ending_march_OT' => 0,
        //         'Quarter_ending_june_OT' => 0,
        //         'Quarter_ending_september_OT' => 0,
        //         'Quarter_ending_december_OT' => 0,
        //         'Quarter_ending_marchtotal_DA_VDA' => 0,
        //         'Quarter_ending_june_DA_VDA' => 0,
        //         'Quarter_ending_september_DA_VDA' => 0,
        //         'Quarter_ending_december_DA_VDA' => 0,
        //         'Quarter_ending_marchtotal_basic' => 0,
        //         'Quarter_ending_june_total_basic' => 0,
        //         'Quarter_ending_september_total_basic' => 0,
        //         'Quarter_ending_december_total_basic' => 0,
        //         'Quarter_ending_marchtotal_LWF' => 0,
        //         'Quarter_ending_june_LWF' => 0,
        //         'Quarter_ending_september_LWF' => 0,
        //         'Quarter_ending_december_LWF' => 0,
        //         'Quarter_ending_marchtotal_gratuity' =>0,
        //         'Quarter_ending_june_gratuity' =>0,
        //         'Quarter_ending_september_gratuity' =>0,
        //         'Quarter_ending_december_gratuity' =>0,
        //         'Quarter_ending_march_standard_order' =>0,
        //         'Quarter_ending_june_standard_order' =>0,
        //         'Quarter_ending_september_standard_order' =>0,
        //         'Quarter_ending_december_standard_order' =>0,
        //         'Quarter_ending_march_deduction_wages' =>0,
        //         'Quarter_ending_june_deduction_wages' =>0,
        //         'Quarter_ending_september_deduction_wages' =>0,
        //         'Quarter_ending_december_deduction_wages' =>0,
        //         'Quarter_ending_march_bonus' =>0,
        //         'Quarter_ending_june_bonus' =>0,
        //         'Quarter_ending_september_bonus' =>0,
        //         'Quarter_ending_december_bonus' =>0,
        //         'Quarter_ending_march_unpaid_accumulations' =>0,
        //         'Quarter_ending_june_unpaid_accumulations' =>0,
        //         'Quarter_ending_september_unpaid_accumulations' =>0,
        //         'Quarter_ending_december_unpaid_accumulations' =>0,

        //     ];

        //     // Iterate over each pay register detail to calculate totals
        //     foreach ($payRegisterDetails as $payRegister) {
        //             $basic = (float) ($payRegister->BASIC ?? 0);
        //             $ot = (float) ($payRegister->OT ?? 0);
        //             $daVda = (float) ($payRegister->DA_VDA ?? 0);
        //             $lwf = (float) ($payRegister->UNPAID_LWF ?? 0);
        //             $gratuity = (float) ($payRegister->GRATUITY_AMOUNT ?? 0);
        //             $pt = (float) ($payRegister->PT ?? 0);
        //             $pf = (float) ($payRegister->PF ?? 0);
        //             $esi = (float) ($payRegister->ESI ?? 0);
        //             $tds = (float) ($payRegister->TDS ?? 0);
        //             $fines = (float) ($payRegister->FINES ?? 0);
        //             $damages = (float) ($payRegister->DAMAGES_LOSS ?? 0);
        //             $otherDeduction = (float) ($payRegister->OTHER_DEDUCTION ?? 0);
        //             $bonus = (float) ($payRegister->ATTENDANCE_BONUS ?? 0);

        //         // Determine which quarter the entry belongs to
        //         $startMonth = \Carbon\Carbon::parse($payRegister->monthly_start_date)->month;
        //         $endMonth = \Carbon\Carbon::parse($payRegister->monthly_end_date)->month;

        //         // Accumulate totals based on the quarter
        //         if ($startMonth <= 3 && $endMonth >= 3) {
        //             $totals['Quarter_ending_march_total'] += $basic + $ot + $daVda + $lwf + $pt + $pf + $esi + $tds + $fines + $damages + $otherDeduction;
        //             $totals['Quarter_ending_marchtotal_basic'] += $basic;
        //             $totals['Quarter_ending_march_OT'] += $ot;
        //             $totals['Quarter_ending_marchtotal_DA_VDA'] += $daVda;
        //             $totals['Quarter_ending_marchtotal_LWF'] += $lwf;
        //             $totals['Quarter_ending_marchtotal_gratuity'] += $gratuity;
        //             $totals['Quarter_ending_march_standard_order'] += $pt + $pf + $esi + $tds + $lwf;
        //             $totals['Quarter_ending_march_deduction_wages'] += $fines + $damages + $otherDeduction;
        //             $totals['Quarter_ending_march_bonus'] += $bonus;
        //             $totals['Quarter_ending_march_unpaid_accumulations'] += $otherDeduction;
        //         }

        //         if ($startMonth <= 6 && $endMonth >= 6) {
        //             $totals['Quarter_ending_june_total'] += $basic + $ot + $daVda + $lwf + $pt + $pf + $esi + $tds + $fines + $damages + $otherDeduction;
        //             $totals['Quarter_ending_june_total_basic'] += $basic;
        //             $totals['Quarter_ending_june_OT'] += $ot;
        //             $totals['Quarter_ending_june_DA_VDA'] += $daVda;
        //             $totals['Quarter_ending_june_LWF'] += $lwf;
        //             $totals['Quarter_ending_june_gratuity'] += $gratuity;
        //             $totals['Quarter_ending_june_standard_order'] += $pt + $pf + $esi + $tds + $lwf;
        //             $totals['Quarter_ending_june_deduction_wages'] += $fines + $damages + $otherDeduction;
        //             $totals['Quarter_ending_june_bonus'] += $bonus;
        //             $totals['Quarter_ending_june_unpaid_accumulations'] += $otherDeduction;
        //         }

        //         if ($startMonth <= 9 && $endMonth >= 9) {
        //             $totals['Quarter_ending_september_total'] += $basic + $ot + $daVda + $lwf + $pt + $pf + $esi + $tds + $fines + $damages + $otherDeduction;
        //             $totals['Quarter_ending_september_total_basic'] += $basic;
        //             $totals['Quarter_ending_september_OT'] += $ot;
        //             $totals['Quarter_ending_september_DA_VDA'] += $daVda;
        //             $totals['Quarter_ending_september_LWF'] += $lwf;
        //             $totals['Quarter_ending_september_gratuity'] += $gratuity;
        //             $totals['Quarter_ending_september_standard_order'] += $pt + $pf + $esi + $tds + $lwf;
        //             $totals['Quarter_ending_september_deduction_wages'] += $fines + $damages + $otherDeduction;
        //             $totals['Quarter_ending_september_bonus'] += $bonus;
        //             $totals['Quarter_ending_september_unpaid_accumulations'] += $otherDeduction;
        //         }

        //         if ($startMonth <= 12 && $endMonth >= 12) {
        //             $totals['Quarter_ending_december_total'] += $basic + $ot + $daVda + $lwf + $pt + $pf + $esi + $tds + $fines + $damages + $otherDeduction;
        //             $totals['Quarter_ending_december_total_basic'] += $basic;
        //             $totals['Quarter_ending_december_OT'] += $ot;
        //             $totals['Quarter_ending_december_DA_VDA'] += $daVda;
        //             $totals['Quarter_ending_december_LWF'] += $lwf;
        //             $totals['Quarter_ending_december_gratuity'] += $gratuity;
        //             $totals['Quarter_ending_december_standard_order'] += $pt + $pf + $esi + $tds + $lwf;
        //             $totals['Quarter_ending_december_deduction_wages'] += $fines + $damages + $otherDeduction;
        //             $totals['Quarter_ending_december_bonus'] += $bonus;
        //             $totals['Quarter_ending_december_unpaid_accumulations'] += $otherDeduction;
        //         }
        //     }


        //     // Return the results along with totals
        //     return [
        //         'pay_register_details' => $payRegisterDetails,
        //         'totals' => $totals,
        //     ];
        // }
        public function generateFormB($branch_entity_id, $year, $prefix)
{
    // Fetch the data for form B
    $detailsData = $this->fetchFormBData($branch_entity_id, $year);
    // Fetch state-wise forms for the given state ID and prefix
    $stwa = StateWiseAllForms::where('state_id', $detailsData['state_id'])
            ->where('form_prefix', $prefix)
            ->where('is_active', 1)
            ->first();

    if (!$stwa) {
        return back()->withErrors(['error' => 'No active forms found for this state.']);
    }

    // Construct the PDF view name
    $pdfViewName = "{$stwa->directory_name}.{$stwa->html_form_name}";

    // Prepare data for the PDF view
    $data = [
        'detailsData' => $detailsData,
        'year' =>$year,
        'page' => $pdfViewName,
        'is_pdf' => true,
    ];
    // dd($data);
    // Generate the PDF using DomPDF
    $pdf = PDF::loadView($data['page'], $data)->setPaper('a4', 'landscape');

    // Return the PDF as a stream
    return $pdf->stream('pdf-generation.pdf');
}


            public function ProcessdfgenerateformB(Request $request)
            {
                $branch_entity_id = $request->branch_entity_id;
                $year             = $request->year;
                $state_id         = $request->state_id;

                // Fetch the data for form B
                $detailsData = $this->fetchFormBData($branch_entity_id, $year);

                $form = $this->getFirstActiveAttendanceForm($state_id, "QF");
                if (!$form) {
                    return back()->withErrors(['error' => 'No active forms found for this state.']);
                }

                $pdfViewName = "{$form->directory_name}.{$form->html_form_name}";

                $data = [
                    'detailsData' => $detailsData,
                    'year'        => $year,
                    'is_pdf'      => true,
                ];

                if (!empty($pdfViewName)) {
                    $pdfContent = \PDF::loadView($pdfViewName, $data)
                        ->setPaper('a4', 'landscape')
                        ->output();

                    $filename   = "formb_qf{$branch_entity_id}_{$year}.pdf";
                    $folderPath = "state_{$state_id}/entity_{$branch_entity_id}/formb_qf/";

                    $uploadedFiles = $this->S3FileUploadController->uploadRawFile([
                        [
                            'content'        => $pdfContent,
                            'foldername'     => $folderPath,
                            'fileName'       => $filename,
                            'document_type'  => 'formb_qf',
                        ]
                    ], 'formb_qf', $branch_entity_id);

                    if (empty($uploadedFiles[0]['url'])) {
                        return back()->withErrors(['error' => 'PDF upload to S3 failed.']);
                    }

                    $pdfUrl  = $uploadedFiles[0]['url'];
                    $pdfPath = ltrim(parse_url($pdfUrl, PHP_URL_PATH), '/');

                    // Store as YYYY-00-00 so month/day are ignored
                    $fromdate = "{$year}-00-00";

                    $formType = 'formb_qf';
                    $existingPdf = DB::table('pdf_registrations')
                        ->where('branch_id', $branch_entity_id)
                        ->where('formtype', $formType)
                        ->whereYear('formdate', $year) // Valid Laravel method
                        ->first();

                    $registrationData = [
                        'branch_id'          => $branch_entity_id,
                        'formtype'           => $formType,
                        'registered_url'     => $pdfPath,
                        'state_id'           => $state_id,
                        'formdate'           => $fromdate,
                        'is_active'          => 1,
                        'updated_at'         => now(),
                        'update_record_date' => null,
                        'insert_record_date' => null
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
                    'status'  => true,
                    'message' => 'Form B QF generated successfully.',
                ];
            }



    public function leaveRegister($branchSelect){
        return CompanyModel::join('company_branch', 'company_branch.company_id', '=', 'company.company_id')
        ->leftJoin('states', 'company_branch.branch_state_id', '=', 'states.id')
        ->select(
            'company.company_name', // This is inferred from CompanyModel
               'company_branch.branch_name',
        'company_branch.branch_address',
            'company_branch.emp_name',
            'company_branch.location_code',
            'states.state_name',
            'company_branch.branch_entity_id'
        )
        ->groupBy(
            'company.company_name',
               'company_branch.branch_name',
        'company_branch.branch_address',
            'company_branch.emp_name',
            'company_branch.location_code',
            'states.state_name',
            'company_branch.branch_entity_id'

        )
        ->get();
    }


    public function childLabour($branch_entity_id, $month_year, $state_id)
    {
        $month_year_check = Carbon::parse($month_year)->format('Y-m');

        // Step 1: Fetch Child Labour Data (<14 years old)
                $data = DB::table('monthly_attendance_records')
                ->join('emp_company_table', 'emp_company_table.emp_comapny_job_id', '=', 'monthly_attendance_records.employee_id')
                ->join('company_branch as cb1', 'cb1.branch_entity_id', '=', 'monthly_attendance_records.branch_entity_id')
                ->join('employee_personal_details', 'employee_personal_details.emp_per_id', '=', 'emp_company_table.employee_personal_id')
                ->leftJoin('child_labour', 'child_labour.branch_entity_id', '=', 'cb1.branch_entity_id')
                ->join('company', 'company.company_id', '=', 'cb1.company_id')
                ->join('company_entity', 'company_entity.company_entity_id', '=', 'cb1.company_entity_id')
                ->join('states', 'states.id', '=', 'cb1.branch_state_id')
                ->join('cityes', 'cityes.id', '=', 'cb1.branch_city_id')
                ->where('monthly_attendance_records.branch_entity_id', $branch_entity_id)
                ->whereRaw("DATE_FORMAT(monthly_attendance_records.monthly_start_date, '%Y-%m') = ?", [$month_year_check])
                ->where('cb1.branch_state_id', $state_id)
                ->whereRaw("TIMESTAMPDIFF(YEAR, employee_personal_details.date_of_birth, ?) < 14", [$month_year_check . '-01'])
                ->select(
                    DB::raw("CONCAT(
                        IFNULL(employee_personal_details.first_name, ''), ' ',
                        IFNULL(employee_personal_details.middle_name, ''), ' ',
                        IFNULL(employee_personal_details.last_name, '')
                    ) as fullname"),
                    'employee_personal_details.date_of_birth',
                    DB::raw("TIMESTAMPDIFF(YEAR, employee_personal_details.date_of_birth, '$month_year_check-01') as calculated_age"),
                    'employee_personal_details.father_name',
                    'company.company_name',
                    'company_entity.entity_name',
                    'cb1.branch_name',
                    'cb1.branch_entity_id',
                    'cb1.branch_address',
                    'cb1.location_code',
                    'cb1.emp_name',
                    'company_entity.nature_of_work',
                    'child_labour.nature_of_work as work',
                    'child_labour.daily_hours_of_work',
                    'child_labour.intervals_of_rest',
                    'child_labour.wages_paid',
                    'child_labour.remarks',
                    'child_labour.permanent_address',
                    'child_labour.date_of_joining',
                    'cityes.city_name',
                    'states.state_name',
                    'states.id',
                    'monthly_attendance_records.monthly_start_date'
                )
                ->get();


            if ($data->isEmpty()) {
                $data = DB::table('emp_company_table')
                    ->join('company', 'company.company_id', '=', 'emp_company_table.company_id')
                    ->join('company_branch', 'company_branch.branch_entity_id', '=', 'emp_company_table.company_branch_id')
                    ->join('monthly_attendance_records', 'monthly_attendance_records.branch_entity_id', '=', 'emp_company_table.company_branch_id')
                    ->join('company_entity', 'company_entity.company_entity_id', '=', 'emp_company_table.company_entity_id')
                    ->join('emp_jobs_dept_detail as ej', 'emp_company_table.employee_personal_id', '=', 'ej.employee_personal_id')
                    ->leftJoin('states', 'company_branch.branch_state_id', '=', 'states.id')
                    ->join('cityes', 'cityes.id', '=', 'company_branch.branch_city_id')
                    ->whereRaw("DATE_FORMAT(monthly_attendance_records.monthly_start_date, '%Y-%m') = ?", [$month_year_check])
                    ->where('monthly_attendance_records.branch_entity_id', $branch_entity_id)
                    ->select(
                        'company.company_name',
                           'company_branch.branch_name',
                        'company_branch.branch_address',
                        'company_branch.location_code',
                        'states.state_name',
                        'cityes.city_name',
                        'company_branch.emp_name',
                        'emp_company_table.employee_id',
                        'company_entity.nature_of_work',
                        'monthly_attendance_records.monthly_start_date'

                    )
                    ->distinct()
                    ->get();
            }

        return $data;
    }
    
    
             public function ProcessdfgenerateChildLabour(Request $request)
             
                {
                    $branchId   = $request->branch_entity_id; // consistent name
                    $month_year = $request->month_year;       // format: YYYY-MM
                    $state_id   = $request->state_id;

                    // Fetch data for PDF
                    $detailsData = $this->childLabour($branchId, $month_year, $state_id);

                    // Get form info
                    $form = $this->getFirstActiveAttendanceForm($state_id, "CL");
                    if (!$form) {
                        return back()->withErrors(['error' => 'No active forms found for this state.']);
                    }

                    $pdfViewName = "{$form->directory_name}.{$form->html_form_name}";

                    if (!empty($pdfViewName)) {
                        // Generate PDF (pass as array to avoid DomPDF error)
                        $pdfContent = \PDF::loadView($pdfViewName, [
                                'details' => $detailsData
                            ])
                            ->setPaper('a4', 'landscape')
                            ->output();

                        // Extract year & month for filename
                        [$year, $month] = explode('-', $month_year);
                        $filename   = "childlabour_{$branchId}_{$year}_{$month}.pdf";
                        $folderPath = "state_{$state_id}/entity_{$branchId}/childlabour/";

                        // Upload PDF to S3
                        $uploadedFiles = $this->S3FileUploadController->uploadRawFile([
                            [
                                'content'        => $pdfContent,
                                'foldername'     => $folderPath,
                                'fileName'       => $filename,
                                'document_type'  => 'childlabour',
                            ]
                        ], 'childlabourform', $branchId);

                        if (empty($uploadedFiles[0]['url'])) {
                            return back()->withErrors(['error' => 'PDF upload to S3 failed.']);
                        }

                        $pdfUrl  = $uploadedFiles[0]['url'];
                        $pdfPath = ltrim(parse_url($pdfUrl, PHP_URL_PATH), '/');

                        $formType      = 'childlabour';
                        $formattedDate = $month_year . '-00'; // save as YYYY-MM-00

                        // Check if record already exists
                        $existingPdf = DB::table('pdf_registrations')
                            ->where('branch_id', $branchId)
                            ->where('formtype', $formType)
                            ->where('formdate', $formattedDate)
                            ->first();

                        // Prepare data for insert/update
                        $registrationData = [
                            'branch_id'          => $branchId,
                            'formtype'           => $formType,
                            'registered_url'     => $pdfPath,
                            'state_id'           => $state_id,
                            'formdate'           => $formattedDate,
                            'is_active'          => 1,
                            'updated_at'         => now(),
                            'update_record_date' => null,
                            'insert_record_date' => null
                        ];

                        // Update if exists, else insert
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
                        'status'  => true,
                        'message' => 'Childlabour PDF generated successfully.',
                    ];
         }



     public function generateChildLabourForm($prefix, $branch_entity_id, $month_year, $state_id)
    {
        $detailsData = $this->childLabour($branch_entity_id, $month_year, $state_id);
        // dd($detailsData);

        $stwa = StateWiseAllForms::where('state_id', $state_id)
            ->where('form_prefix', $prefix)
            ->where('is_active', 1)
            ->first();

        if (!$stwa) {
            return back()->withErrors(['error' => 'No active forms found for this state.']);
        }

        $form_name = $stwa->html_form_name;
        $directory_name = $stwa->directory_name;
        $pdfViewName = "{$directory_name}.{$form_name}";

        if (!view()->exists($pdfViewName)) {
            return back()->withErrors(['error' => "The view '{$pdfViewName}' does not exist."]);
        }

        $data = [
            'details' => $detailsData,
            'title_name' => $stwa->form_name ?? '',
            'page' => $pdfViewName,
            'is_pdf' => true,
        ];

        $pdf = PDF::loadView($data['page'], $data)->setPaper('a4', 'landscape');
        return $pdf->stream('child-labour-report.pdf');
    }
        public function childLabourPdfList(Request $request)
        {
            $data['page'] = "ChildLabourFormA.child_labour_pdf_form_list";
            $data['StatesData'] = $this->CompanyHierarchyController->getStateWiseCompanyHierarchy();
            $state = $request->input('state');

            // Fetch company hierarchy
            $data['companies'] = $this->CompanyHierarchyController->getCompanyHierarchy();
            $branch = $request->query('branch', null);

            // Start the query for fetching the attendance data
            $query = DB::table('monthly_attendance_records')
                ->join('emp_company_table', 'emp_company_table.emp_comapny_job_id', '=', 'monthly_attendance_records.employee_id')
                ->join('employee_personal_details', 'employee_personal_details.emp_per_id', '=', 'emp_company_table.employee_personal_id')
                ->join('company_branch as cb1', 'cb1.branch_entity_id', '=', 'monthly_attendance_records.branch_entity_id')
                ->join('company', 'company.company_id', '=', 'cb1.company_id')
                ->leftJoin('child_labour', 'child_labour.branch_entity_id', '=', 'cb1.branch_entity_id')
                ->leftJoin('states', 'cb1.branch_state_id', '=', 'states.id')
                ->leftJoin('pdf_registrations as pg', function ($join) {
                    $join->on('pg.branch_id', '=', 'cb1.branch_entity_id')
                        ->whereRaw("YEAR(pg.formdate) = YEAR(monthly_attendance_records.monthly_start_date)")
                        ->whereRaw("MONTH(pg.formdate) = MONTH(monthly_attendance_records.monthly_start_date)")
                        ->where('pg.formtype', 'childlabour')
                        ->where('pg.is_active', 1);
                })
                ->select(
                    'monthly_attendance_records.branch_entity_id',
                    'monthly_attendance_records.monthly_start_date',
                    DB::raw("DATE_FORMAT(monthly_attendance_records.monthly_start_date, '%Y-%m') as month_year"),
                    DB::raw("MONTH(monthly_attendance_records.monthly_start_date) as month"),
                    DB::raw("YEAR(monthly_attendance_records.monthly_start_date) as year"),
                    'cb1.branch_name',
                    'cb1.branch_prefix',
                    'states.id as state_id',
                    'company.company_name',
                    'states.state_name',
                    'pg.registered_url',
                    'pg.update_record_date',
                    'pg.insert_record_date',
                    DB::raw("CONCAT(
                        IFNULL(employee_personal_details.first_name, ''), ' ',
                        IFNULL(employee_personal_details.middle_name, ''), ' ',
                        IFNULL(employee_personal_details.last_name, '')
                    ) as fullname"),
                    'emp_company_table.employee_id'
                );

            // Apply branch filter if provided
            if ($branch) {
                $query->where('monthly_attendance_records.branch_entity_id', $branch);
            }

            // Apply state filter if provided
            if (!empty($state)) {
                $query->where('cb1.branch_state_id', $state);
            }

            // Execute query and get results
            $attendanceData = $query
                ->groupBy(
                    'monthly_attendance_records.branch_entity_id',
                    'monthly_attendance_records.monthly_start_date'
                )
                ->orderBy('monthly_attendance_records.monthly_start_date', 'desc')
                ->get();

            // Fetch state-wise form prefixes
            $stateIds = $attendanceData->pluck('state_id')->toArray();
            $stateWiseForms = StateWiseAllForms::whereIn('state_id', $stateIds)
                ->where('form_prefix', 'LIKE', '%CL%')
                ->select('state_id', 'form_prefix', 'form_name')
                ->get()
                ->groupBy('state_id');

            // Merge data and group by state and branch
            $data['ChildLabour'] = $attendanceData->groupBy('state_id')->map(function ($branches, $stateId) use ($stateWiseForms) {
                $stateForms = $stateWiseForms[$stateId] ?? collect();
                $firstForm = $stateForms->first();

                return [
                    'state_id' => $stateId,
                    'state_name' => $branches->first()->state_name,
                    'branches' => $branches->groupBy('branch_entity_id')->map(function ($branchData) use ($firstForm, $stateId, $branches) {
                        return $branchData->map(function ($child) use ($firstForm, $stateId, $branches) {  // ✅ $stateId added here
                            $allowRegisteredUrl = is_null($child->insert_record_date) && is_null($child->update_record_date);

                            $formName = $firstForm->form_name ?? null;
                            $companyName = $child->company_name ?? '';

                            if (!empty($formName) && strpos($formName, 'Granary') !== false) {
                                $formName = str_replace('Granary', $companyName, $formName);
                            }

                            return [
                                'form_prefix'    => $firstForm->form_prefix ?? null,
                                'form_name'      => $formName,
                                'company_name'   => $companyName,
                                'branch_entity_id' => $child->branch_entity_id,
                                'branch_name'    => $child->branch_name,
                                'branch_prefix'  => $child->branch_prefix,
                                'month_year'     => $child->month_year,
                                'month'          => $child->month,
                                'year'           => $child->year,
                                'state_id'       => $stateId,
                                'state_name'     => $branches->first()->state_name,
                                'registered_url' => ($allowRegisteredUrl === true)
                                    ? ltrim(parse_url($child->registered_url, PHP_URL_PATH), '/')
                                    : null,
                            ];
                        });
                    }),
                ];
            });

            return view('admin-main-view', $data);
        }


    public function generateChildLabour($name,$branchId)
    {
        // Fetching data based on form name (attendance or pay)
        if ($name === 'childLabour') {
        $detailsData = $this->childLabour($branchId);
        } else {
        return back()->withErrors(['error' => 'Invalid form name specified.']);
    }

    // Check if $detailsData is null before calling isEmpty()
    if (is_null($detailsData) || $detailsData->isEmpty()) {
        return back()->withErrors(['error' => 'No records found for the given date range.']);
    }
    // Prepare the data for the PDF view
    $data = [
        'details' => $detailsData,
        'page' => "pdfFormate.form_5",
        'is_pdf' => true,
        ];

    // Generate the PDF using DomPDF
    $pdf = PDF::loadView($data['page'], $data)->setPaper('a2', 'landscape');

    // Return the PDF as a stream
    return $pdf->stream('pdf-generation.pdf');
    }

    public function supensionData($branchSelect, $supensionDate) {
        // Parse date from "YYYY-MM" format
        $date = $supensionDate
            ? Carbon::createFromFormat('Y-m', $supensionDate)
            : Carbon::now(); // Default to current date if not provided

        return SuspensionModel::join('emp_company_table', 'emp_company_table.emp_comapny_job_id', '=', 'suspension.employee_id')
            ->join('employee_personal_details', 'employee_personal_details.emp_per_id', '=', 'emp_company_table.employee_personal_id')
            ->join('company', 'company.company_id', '=', 'suspension.company_id')
            ->join('company_branch', 'company_branch.branch_entity_id', '=', 'suspension.branch_entity_id')
            ->join('emp_jobs_dept_detail as ej', 'emp_company_table.employee_personal_id', '=', 'ej.employee_personal_id')
            ->join('address_details', 'address_details.emp_personal_details_id', '=', 'emp_company_table.employee_personal_id')
            ->join('pay_register', 'pay_register.employee_id', '=', 'suspension.employee_id')
            ->join('sub_pay_reg as spr', 'spr.pay_reg_id', '=', 'pay_register.pay_reg_id')
            ->leftJoin('designation', 'designation.designation_id', '=', 'ej.designation')
            ->leftJoin('department', 'department.department_id', '=', 'ej.department')
            ->leftJoin('states', 'company_branch.branch_state_id', '=', 'states.id')
            ->where('suspension.branch_entity_id', $branchSelect)
            ->where('suspension.is_active', 1)
            ->whereMonth('suspension.date_of_suspension', $date->format('m')) // ✅ Corrected month format
            ->whereYear('suspension.date_of_suspension', $date->format('Y')) // ✅ Corrected year format
            ->select(
                DB::raw("CONCAT(
                              IFNULL(employee_personal_details.first_name, ''), ' ',
                              IFNULL(employee_personal_details.middle_name, ''), ' ',
                              IFNULL(employee_personal_details.last_name, '')
                          ) as fullname"),
                'suspension.*',
                'company.company_name',
                'spr.BASIC',
                'emp_company_table.employee_id',
                'company_branch.branch_name',
                'company_branch.branch_address',
                'company_branch.location_code',
                'states.state_name',
                'states.id',
                'designation.designation_name',
                'department.department_name',
                'company_branch.emp_name',
                'address_details.current_address_line1'
            )
            ->groupBy(DB::raw('YEAR(suspension.date_of_suspension), MONTH(suspension.date_of_suspension)'), 'emp_company_table.employee_id') // ✅ Group by year & month
            ->get();


    }


    public function supensionNillData($branchId, $stateID)
    {
        return  DB::table('company_branch')
            ->join('company_entity', 'company_branch.company_entity_id', '=', 'company_entity.company_entity_id')
            ->join('company', 'company.company_id', '=', 'company_entity.company_id')
            ->join('states', 'company_branch.branch_state_id', '=', 'states.id') // Fixed alias issue
            ->select(
                'company.company_name',
                   'company_branch.branch_name',
                    'company_branch.branch_address',
                'company_branch.location_code',
                'company_branch.emp_name',
                'states.state_name'
            )
            ->where('company_branch.branch_entity_id', $branchId)
            ->where('company_branch.branch_state_id', $stateID)
            ->get()
            ->map(function ($item) { // Fixed misplaced '->'
                return [
                    'company_name'   => $item->company_name ?? 'No company name available',
                    'branch_name'   => $item->branch_name ?? 'No company name available',
                    'branch_address' => $item->branch_address ?? 'No branch name available',
                    'location_code'  => $item->location_code ?? 'No location code available',
                    'state_name'     => $item->state_name ?? 'No State available',
                    'emp_name'     => $item->emp_name ?? 'No State available',

                ];
            });
        }


                public function Processdfgeneratesuspension(Request $request)
                {
                    $suspensionDate = $request->month_year; // format: YYYY-MM
                    $stateId        = $request->state_id;
                    $branchId       = $request->branch_entity_id;

                    // Fetch suspension data
                    $detailsData = $this->supensionData($branchId, $suspensionDate);
                    if ($detailsData->isEmpty()) {
                        $detailsData = collect($this->supensionNillData($branchId, $stateId));
                    } else {
                        $detailsData = collect($detailsData);
                    }

                    $data = ['details' => $detailsData];

                    // Get suspension form
                    $form = $this->getFirstActiveAttendanceForm($stateId, "SF");
                    if (!$form) {
                        return back()->withErrors(['error' => 'No active forms found for this state.']);
                    }

                    $pdfViewName = "{$form->directory_name}.{$form->html_form_name}";

                    if (!empty($pdfViewName)) {
                        // Generate PDF
                        $pdfContent = \PDF::loadView($pdfViewName, $data)
                            ->setPaper('a4', 'landscape')
                            ->output();

                        [$year, $month] = explode('-', $suspensionDate);
                        $filename   = "suspension_{$branchId}_{$year}_{$month}.pdf";
                        $folderPath = "state_{$stateId}/entity_{$branchId}/suspension/";

                        // Upload to S3
                        $uploadedFiles = $this->S3FileUploadController->uploadRawFile([
                            [
                                'content'       => $pdfContent,
                                'foldername'    => $folderPath,
                                'fileName'      => $filename,
                                'document_type' => 'suspension',
                            ]
                        ], 'suspension', $branchId);

                        if (empty($uploadedFiles[0]['url'])) {
                            return back()->withErrors(['error' => 'PDF upload to S3 failed.']);
                        }

                        $pdfUrl  = $uploadedFiles[0]['url'];
                        $pdfPath = ltrim(parse_url($pdfUrl, PHP_URL_PATH), '/');

                        // Save as YYYY-MM-00
                        $formattedDate = "{$suspensionDate}-00";
                        $formType      = 'suspension';

                        // Check if record exists for this branch & month
                        $existingPdf = DB::table('pdf_registrations')
                            ->whereRaw("LEFT(formdate, 7) = ?", [$suspensionDate])
                            ->where('branch_id', $branchId)
                            ->where('formtype', $formType)
                            ->first();

                        $registrationData = [
                            'branch_id'          => $branchId,
                            'formtype'           => $formType,
                            'registered_url'     => $pdfPath,
                            'state_id'           => $stateId,
                            'formdate'           => $formattedDate,
                            'is_active'          => 1,
                            'updated_at'         => now(),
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
                        'status'  => true,
                        'message' => 'Suspension PDF generated successfully',
                    ];
        }







     public function generateSuspesion($branchId, $stateID, $supensionDate, $prefix)
        {
            // dd($supensionDate);
            // Fetch data based on form name (attendance or pay)
            $detailsData = $this->supensionData($branchId, $supensionDate);
            $data = $detailsData->first();

            if ($data) {
                $detailsData = collect($detailsData);
                $data = ['details' => $detailsData]; // ✅ Fixed missing semicolon
            } else {
                $detailsnillData = $this->supensionNillData($branchId, $stateID);
                $detailsnillData = collect($detailsnillData);
                $data = ['details' => $detailsnillData]; // ✅ Fixed missing semicolon
            }
            // Fetch state-wise forms for the given state ID
            $stwa = StateWiseAllForms::where('state_id', $stateID)
                ->where('form_prefix', $prefix)
                ->where('is_active', 1)
                ->first();

            if (!$stwa) {
                return back()->withErrors(['error' => 'No active forms found for this state.']);
            }

            $form_name = $stwa->html_form_name;
            $directory_name = $stwa->directory_name;
            $pdfViewName = "{$directory_name}.{$form_name}";

            if (!$pdfViewName) {
                return back()->withErrors(['error' => 'No matching form found.']);
            }

            // Merge additional data for PDF generation
            $data = array_merge($data, [
                'monthyear' => $supensionDate,
                'page' => $pdfViewName,
                'is_pdf' => true,
            ]);

            // Generate PDF using DomPDF
            $pdf = PDF::loadView($pdfViewName, $data)->setPaper('a4', 'landscape');

            // Return PDF as a stream
            return $pdf->stream('pdf-generation.pdf');
    }




    public function advanceAmountData($branchSelect, $advanceDate) {
        // If no date is provided, default to the current month and year
        $data = PayRegister::with(['company', 'companyEntity', 'branchEntity'])
            ->join('emp_company_table', 'emp_company_table.emp_comapny_job_id', '=', 'pay_register.employee_id')
            ->join('company_branch as cb1', 'cb1.branch_entity_id', '=', 'pay_register.branch_entity_id')
            ->join('sub_pay_reg as spr', 'spr.pay_reg_id', '=', 'pay_register.pay_reg_id')
            ->join('employee_personal_details', 'employee_personal_details.emp_per_id', '=', 'emp_company_table.employee_personal_id')
            ->join('emp_jobs_dept_detail', 'emp_jobs_dept_detail.employee_personal_id', '=', 'emp_company_table.employee_personal_id')
            ->join('company', 'company.company_id', '=', 'cb1.company_id')
            ->join('company_entity', 'company_entity.company_entity_id', '=', 'cb1.company_entity_id')
            ->join('states', 'states.id', '=', 'cb1.branch_state_id')
            ->join('cityes', 'cityes.id', '=', 'cb1.branch_city_id')
            ->leftJoin('department', 'department.department_id', '=', 'emp_jobs_dept_detail.department')
            ->leftJoin('advance_amount', function($join) use ($advanceDate) {
                $join->on('advance_amount.branch_entity_id', '=', 'cb1.branch_entity_id')
                     ->on('advance_amount.employee_id', '=', 'pay_register.employee_id')
                     ->where('advance_amount.is_active', 1)
                     ->where("advance_amount.month", $advanceDate);
            })
            ->where('pay_register.branch_entity_id', $branchSelect)
            ->whereRaw("DATE_FORMAT(pay_register.monthly_start_date, '%Y-%m') = ?", [$advanceDate])
            ->whereRaw("CAST(spr.SAL_ADV AS DECIMAL(10,2)) > 0")
            ->select(
                DB::raw("CONCAT(
                    IFNULL(employee_personal_details.first_name, ''), ' ',
                    IFNULL(employee_personal_details.middle_name, ''), ' ',
                    IFNULL(employee_personal_details.last_name, '')
                ) as fullname"),
                'employee_personal_details.father_name',
                'company.company_name',
                'emp_company_table.employee_id',
                'cb1.branch_name',
                'cb1.branch_entity_id',
                'cb1.branch_address',
                'cb1.location_code',
                'advance_amount.month',
                'advance_amount.advance_purpose',
                'advance_amount.advance_amount_paid',
                'advance_amount.advance_amount_date',
                'advance_amount.no_of_advance_installment',
                'advance_amount.postponements_advance_date',
                'advance_amount.postponements_granted',
                'advance_amount.date_of_total_amount_repaid',
                'advance_amount.remarks',
                'cityes.city_name',
                'states.state_name',
                'states.id',
                'department.department_name',
                'pay_register.monthly_start_date',
            )
            ->get();
            if ($data->isEmpty()) {
                $companyData = DB::table('emp_company_table')
                    ->join('company', 'company.company_id', '=', 'emp_company_table.company_id')
                    ->join('company_branch', 'company_branch.branch_entity_id', '=', 'emp_company_table.company_branch_id')
                    ->join('pay_register', 'pay_register.branch_entity_id', '=', 'emp_company_table.company_branch_id')
                    ->join('company_entity', 'company_entity.company_entity_id', '=', 'emp_company_table.company_entity_id')
                    ->leftJoin('states', 'company_branch.branch_state_id', '=', 'states.id')
                    ->join('cityes', 'cityes.id', '=', 'company_branch.branch_city_id')
                    ->whereRaw("DATE_FORMAT(pay_register.monthly_start_date, '%Y-%m') = ?", [$advanceDate])
                    ->where('pay_register.branch_entity_id', $branchSelect)
                    ->select(
                        'company.company_name',
                           'company_branch.branch_name',
                        'company_branch.branch_address',
                        'company_branch.location_code',
                        'states.state_name',
                        'cityes.city_name',
                        'states.id',
                        'pay_register.monthly_start_date'
                    )
                    ->distinct()
                    ->first(); // Fetch a single record instead of a collection

                if ($companyData) {
                    // Convert object to array and add missing fields with default values
                    $data = collect([array_merge((array) $companyData, [
                        'fullname' => 'Nil',
                        'employee_id' => 'Nil',
                        'month' => 'Nil',
                        'advance_purpose' => 'Nil',
                        'advance_amount_paid' => 'Nil',
                        'advance_amount_date' => 'Nil',
                        'no_of_advance_installment' => 'Nil',
                        'postponements_advance_date' => 'Nil',
                        'postponements_granted' => 'Nil',
                        'date_of_total_amount_repaid' => 'Nil',
                        'remarks' => 'Nil',
                    ])]);
                }
            }

            return $data;

        }

        public function generateadvanceAmount($branchId,$advanceDate,$prefix)
        {

            $detailsData = $this->advanceAmountData($branchId,$advanceDate);
            if ($detailsData->isEmpty()) {
                return back()->withErrors(['error' => 'No form data available for the given parameters.']);
            }

            $data = $detailsData->first();
            if (!isset($data['id'])) {
                return back()->withErrors(['error' => 'Invalid data received.']);
            }

            // Fetch state-wise forms for the given state ID
            $stwa = StateWiseAllForms::where('state_id', $data['id'])
            ->where('form_prefix', $prefix)
            ->where('is_active', 1)
            ->first();

            if (!$stwa) { // Check if no active form exists
                return back()->withErrors(['error' => 'No active forms found for this state.']);
            }

            $pdfViewName = null;

            $form_name = $stwa->html_form_name;
            $directory_name = $stwa->directory_name;

            $pdfViewName = "{$directory_name}.{$form_name}";



            if (!$pdfViewName) {
                return back()->withErrors(['error' => 'No matching form found.']);
            }

            // Convert detailsData to collection if it's an array
            $detailsData = collect($detailsData);

            if ($detailsData->isEmpty()) {
                return back()->withErrors(['error' => 'No records found for the given date range.']);
            }

            // Prepare data for the PDF view
            $data = [
                'details' => $detailsData,
                'page' => $pdfViewName,
                'is_pdf' => true,
            ];

            // Generate PDF using DomPDF
            $pdf = PDF::loadView($pdfViewName, $data)->setPaper('a4', 'landscape');

            // Return PDF as a stream
            return $pdf->stream('pdf-generation.pdf');

         }


            public function Processdfgenerateadvance(Request $request)
            {
                $branchId = $request->branch_entity_id;
                $state_id = $request->state_id;

                // Validate
                if (empty($branchId) || empty($state_id) || empty($request->start_date)) {
                    return back()->withErrors(['error' => 'Branch, State, and Start Date are required.']);
                }

                $advanceDate = Carbon::parse($request->start_date);
                $year  = $advanceDate->year;
                $month = $advanceDate->format('m');  // "08"
                $yearMonth = $advanceDate->format('Y-m');

                // Fetch data
                $detailsData = $this->advanceAmountData($branchId, $yearMonth);
                if ($detailsData->isEmpty()) {
                    return back()->withErrors(['error' => 'No form data available for the given parameters.']);
                }

                // Get active template
                $form = $this->getFirstActiveAttendanceForm($state_id, "AD");
                if (!$form) {
                    return back()->withErrors(['error' => 'No active forms found for this state.']);
                }

                $pdfViewName = "{$form->directory_name}.{$form->html_form_name}";

                if (!empty($pdfViewName)) {
                    $data = ['details' => $detailsData];

                    $pdfContent = PDF::loadView($pdfViewName, $data)
                        ->setPaper('a4', 'landscape')
                        ->output();

                    $filename   = "advance_{$branchId}_{$year}_{$month}.pdf";
                    $folderPath = "state_{$state_id}/entity_{$branchId}/advance/";

                    // Upload to S3
                    $uploadedFiles = $this->S3FileUploadController->uploadRawFile([
                        [
                            'content'       => $pdfContent,
                            'foldername'    => $folderPath,
                            'fileName'      => $filename,
                            'document_type' => 'advance',
                        ]
                    ], 'AdvanceForm', $branchId);

                    if (empty($uploadedFiles[0]['url'])) {
                        return back()->withErrors(['error' => 'PDF upload to S3 failed.']);
                    }

                    $pdfUrl  = $uploadedFiles[0]['url'];
                    $pdfPath = ltrim(parse_url($pdfUrl, PHP_URL_PATH), '/');

                    // DB Insert/Update
                    $formType = 'advance';
                    $fromdate = "{$year}-00-00"; // "2025-00-00"

                    $registrationData = [
                        'branch_id'          => $branchId,
                        'formtype'           => $formType,
                        'registered_url'     => $pdfPath,
                        'state_id'           => $state_id,
                        'formdate'           => $fromdate,
                        'is_active'          => 1,
                        'updated_at'         => now(),
                        'update_record_date' => null,
                        'insert_record_date' => null
                    ];

                    $existingPdf = DB::table('pdf_registrations')
                        ->where('branch_id', $branchId)
                        ->where('formtype', $formType)
                        ->whereDate('formdate', $fromdate)
                        ->first();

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
                    'status'  => true,
                    'message' => 'Advance PDF generated successfully.',
                ];
            }





            public function formblwfdetail(Request $request)
            {
                $data['page'] = "FormBLWF.form_b_lwf_list";
                $branch = $request->query('branch', null);

                $data['companies'] = $this->CompanyHierarchyController->getCompanyHierarchy();

                $query = PayRegister::join('company_branch', 'company_branch.branch_entity_id', '=', 'pay_register.branch_entity_id')
                    ->join('company', 'company.company_id', '=', 'company_branch.company_id')
                    ->join('states', 'company_branch.branch_state_id', '=', 'states.id')
                    ->leftJoin('pdf_registrations as pg', function ($join) {
                        $join->on('pg.branch_id', '=', 'company_branch.branch_entity_id')
                            ->whereYear('pg.formdate', DB::raw('YEAR(pay_register.monthly_start_date)'))
                            ->where('pg.formtype', 'formb_qf')
                            ->where('pg.is_active', 1);
                    })
                    ->where('pay_register.is_active', 1);

                if ($branch) {
                    $query->where('pay_register.branch_entity_id', $branch);
                }

                $payRegisterDetails = $query
                    ->select(
                        'pay_register.branch_entity_id',
                        'company_branch.branch_name',
                        'company.company_name',
                        'company_branch.branch_prefix',
                        'states.state_name',
                        'states.id as state_id',
                        'pg.registered_url',
                        'pg.update_record_date',
                        'pg.insert_record_date'
                    )
                    ->selectRaw('YEAR(pay_register.monthly_start_date) as year')
                    ->groupBy('pay_register.branch_entity_id', 'year')
                    ->orderBy('year', 'desc')
                    ->get();

                $stateIds = $payRegisterDetails->pluck('state_id')->toArray();
                $stateWiseForms = StateWiseAllForms::whereIn('state_id', $stateIds)
                    ->where('form_prefix', 'LIKE', '%__QF%')
                    ->select('state_id', 'form_prefix', 'form_name', 'function_url_name')
                    ->get()
                    ->groupBy('state_id');

                $data['formblwfdata'] = $payRegisterDetails
                    ->filter(function ($item) use ($stateWiseForms) {
                        $stateForms = $stateWiseForms[$item->state_id] ?? collect();
                        $firstForm = $stateForms->first();
                        return !empty($firstForm?->form_prefix) && !empty($firstForm?->form_name);
                    })
                    ->groupBy('state_id')
                    ->map(function ($branches, $stateId) use ($stateWiseForms) {
                        $stateForms = $stateWiseForms[$stateId];
                        $firstForm = $stateForms->first();

                        return [
                            'state_id'   => $stateId,
                            'state_name' => $branches->first()->state_name,
                            'branches'   => $branches->groupBy('branch_entity_id')->map(function ($branchData) use ($firstForm, $stateId) {
                                return $branchData->map(function ($formblwf) use ($firstForm, $stateId) {
                                    $formName = $firstForm->form_name;
                                    if (strpos($formName, 'Granary') !== false) {
                                        $formName = str_replace('Granary', $formblwf->company_name, $formName);
                                    }

                                    $allowRegisteredUrl = is_null($formblwf->insert_record_date) && is_null($formblwf->update_record_date);

                                    return [
                                        'form_prefix'        => $firstForm->form_prefix,
                                        'form_name'          => $formName,
                                        'function_url_name'  => $firstForm->function_url_name,
                                        'branch_entity_id'   => $formblwf->branch_entity_id,
                                        'company_name'       => $formblwf->company_name,
                                        'branch_name'        => $formblwf->branch_name,
                                        'branch_prefix'      => $formblwf->branch_prefix,
                                        'year'               => $formblwf->year,
                                        'state_id'           => $stateId,
                                        'state_name'         => $formblwf->state_name,
                                        'registered_url'     => $allowRegisteredUrl
                                            ? ltrim(parse_url($formblwf->registered_url, PHP_URL_PATH), '/')
                                            : null,
                                    ];
                                });
                            }),
                        ];
                    });

                return view('admin-main-view', $data);
            }

            //     public function maternityFormData($branchSelect, $employeeId, $year, $state_id)
            //     {
               




            //         $maternitydata = DB::table('monthly_attendance_records as ar')
            //             ->join('emp_company_table as ect', 'ect.emp_comapny_job_id', '=', 'ar.employee_id')
            //             ->join('employee_personal_details as epd', 'epd.emp_per_id', '=', 'ect.employee_personal_id')
            //             ->join('company_branch as cb', 'cb.branch_entity_id', '=', 'ar.branch_entity_id')
            //             ->join('company as c', 'c.company_id', '=', 'cb.company_id')
            //             ->join('company_entity as ce', 'ce.company_entity_id', '=', 'cb.company_entity_id')
            //             ->join('emp_jobs_dept_detail as ej', 'ect.employee_personal_id', '=', 'ej.employee_personal_id')
            //             ->leftJoin('designation as d', 'd.designation_id', '=', 'ej.designation')
            //             ->leftJoin('states as s', 'cb.branch_state_id', '=', 's.id')
            //             ->leftJoin('maternity_benefit as mb', function ($join) use ($year) {
            //                 $join->on('mb.employee_id', '=', 'ar.employee_id')
            //                     ->on('mb.branch_entity_id', '=', 'ar.branch_entity_id')
            //                     ->whereYear('mb.maternity_start_date', $year)
            //                     ->where('mb.is_active', 1);
            //             })
                        
            //             ->where('ar.branch_entity_id', $branchSelect)
            //             ->where('ect.employee_id', $employeeId)
            //             ->whereYear('ar.monthly_start_date', $year)
            //             ->where('ar.is_active', 1)
            //             ->select(
            //                 DB::raw("CONCAT(IFNULL(epd.first_name, ''), ' ', IFNULL(epd.middle_name, ''), ' ', IFNULL(epd.last_name, '')) as fullname"),
            //                 'mb.*',
            //                 'epd.father_name',
            //                 'epd.spouse_name',
            //                 'epd.date_of_birth',
            //                 'ce.nature_of_work',
            //                 'ar.*',
            //                 'ar.is_active as attendance_status',
            //                 'ej.group_date_of_joining',
            //                 'c.company_name',
            //                 'ect.employee_id',
            //                 'cb.branch_name',
            //                 'cb.branch_address',
            //                 'cb.location_code',
            //                 's.id as state_id',
            //                 's.state_name',
            //                 'd.designation_name',
            //                 'ar.monthly_start_date',
            //                 DB::raw('YEAR(ar.monthly_start_date) as year'),
            //                 DB::raw('MONTH(ar.monthly_start_date) as month')
            //             )
            //             ->groupBy(
            //                 'ect.employee_id',
            //                 'mb.maternity_start_date',
            //                 'mb.women_notice_date',
            //                 'mb.maternity_remarks',
            //                 'mb.discharge_date',
            //                 'mb.pregnancy_proof_date',
            //                 'mb.child_birth_date',
            //                 'mb.proof_of_delivery_date',
            //                 'mb.proof_illness_date',
            //                 'mb.maternit_benefit_paid_date',
            //                 'mb.benefit_amount_paid',
            //                 'mb.subsequent_payment_date',
            //                 'mb.subsequent_amount_paid',
            //                 'mb.bonus_date',
            //                 'mb.bonus_paid',
            //                 'mb.wages_paid_date',
            //                 'mb.wages_paid_sec_9',
            //                 'mb.leave_granted_date',
            //                 'mb.wages_paid_sec_10',
            //                 'mb.nominated_person_name',
            //                 'mb.join_benefit_one_name',
            //                 'epd.first_name',
            //                 'epd.middle_name',
            //                 'epd.last_name',
            //                 'epd.spouse_name',
            //                 'epd.date_of_birth',
            //                 'ce.nature_of_work',
            //                 'ej.group_date_of_joining',
            //                 'c.company_name',
            //                 'cb.branch_name',
            //                 'cb.branch_address',
            //                 'cb.location_code',
            //                 's.state_name',
            //                 's.id',
            //                 'd.designation_name',
            //                 'ar.employee_id',
            //                 'ar.branch_entity_id',
            //                 'ar.monthly_start_date',
            //                 'ar.monthly_end_date',
            //                 'ar.present',
            //                 'ar.absent',
            //                 'ar.leaves',
            //                 'ar.total_ot_hours_worked',
            //                 'ar.is_active'
            //             )
            //             ->get();

            //         $grouped = $maternitydata->groupBy(function ($item) {
            //             return date('M Y', strtotime($item->monthly_start_date));
            //         });

            //         $result = [];

            //         foreach ($grouped as $monthYear => $records) {
            //             $statusCounts = [];
            //             $first = $records->first();

            //             // Count totals from monthly_attendance_records
            //             $statusCounts['present'] = $records->sum('present');
            //             $statusCounts['absent'] = $records->sum('absent');
            //             $statusCounts['leaves'] = $records->sum('leaves');
            //             $statusCounts['ot_hours'] = $records->sum('total_ot_hours_worked');
            //             $statusCounts['maternity_remarks'] = $first->maternity_remarks;
            //             $statusCounts['no_of_payable_days'] = $first->no_of_payable_days;
            // $laidOffDays = ((isset($monthly['ML']) && $monthly['ML'] > 0) ? $monthly['ML'] + $pCount : 0);


            //             if (empty($result)) {
            //                 $result = [
            //                     'employee_id' => $first->employee_id,
            //                     'fullname' => $first->fullname,
            //                     'father_name' => $first->father_name,
            //                     'spouse_name' => $first->spouse_name,
            //                     'designation' => $first->designation_name,
            //                     'company' => $first->company_name,
            //                     'branch_name' => $first->branch_name,
            //                     'branch_address' => $first->branch_address,
            //                     'location_code' => $first->location_code,
            //                     'state' => $first->state_name,
            //                     'date_of_birth' => $first->date_of_birth,
            //                     'age' => \Carbon\Carbon::parse($first->date_of_birth)->age,
            //                     'maternity_start_date' => $first->maternity_start_date,
            //                     'women_notice_date' => $first->women_notice_date,
            //                     'discharge_date' => $first->discharge_date,
            //                     'pregnancy_proof_date' => $first->pregnancy_proof_date,
            //                     'child_birth_date' => $first->child_birth_date,
            //                     'proof_of_delivery_date' => $first->proof_of_delivery_date,
            //                     'proof_illness_date' => $first->proof_illness_date,
            //                     'maternit_benefit_paid_date' => $first->maternit_benefit_paid_date,
            //                     'benefit_amount_paid' => $first->benefit_amount_paid,
            //                     'subsequent_payment_date' => $first->subsequent_payment_date,
            //                     'subsequent_amount_paid' => $first->subsequent_amount_paid,
            //                     'bonus_date' => $first->bonus_date,
            //                     'bonus_paid' => $first->bonus_paid,
            //                     'wages_paid_date' => $first->wages_paid_date,
            //                     'wages_paid_sec_9' => $first->wages_paid_sec_9,
            //                     'leave_granted_date' => $first->leave_granted_date,
            //                     'wages_paid_sec_10' => $first->wages_paid_sec_10,
            //                     'nominated_person_name' => $first->nominated_person_name,
            //                     'join_benefit_one_name' => $first->join_benefit_one_name,
            //                     'group_date_of_joining' => $first->group_date_of_joining,
            //                     'nature_of_work' => $first->nature_of_work,
            //                     'attendance_year' => date('Y', strtotime($first->monthly_start_date)),
            //                     'monthly_attendance' => [],
            //                     'details' => $records,
            //                 ];
            //             }

            //             $result['monthly_attendance'][$monthYear] = $statusCounts;
            //         }

            //         return $result;
            //     }

        public function maternityFormData($branchSelect, $employeeId, $year, $state_id)
        {
            $maternitydata = DB::table('monthly_attendance_records as ar')
                ->join('emp_company_table as ect', 'ect.emp_comapny_job_id', '=', 'ar.employee_id')
                ->join('employee_personal_details as epd', 'epd.emp_per_id', '=', 'ect.employee_personal_id')
                ->join('company_branch as cb', 'cb.branch_entity_id', '=', 'ar.branch_entity_id')
                ->join('company as c', 'c.company_id', '=', 'cb.company_id')
                ->join('company_entity as ce', 'ce.company_entity_id', '=', 'cb.company_entity_id')
                ->join('emp_jobs_dept_detail as ej', 'ect.employee_personal_id', '=', 'ej.employee_personal_id')
                ->leftJoin('designation as d', 'd.designation_id', '=', 'ej.designation')
                ->leftJoin('states as s', 'cb.branch_state_id', '=', 's.id')
                ->leftJoin('maternity_benefit as mb', function ($join) use ($year) {
                    $join->on('mb.employee_id', '=', 'ar.employee_id')
                        ->on('mb.branch_entity_id', '=', 'ar.branch_entity_id')
                        ->whereYear('mb.maternity_start_date', $year)
                        ->where('mb.is_active', 1);
                })
                ->where('ar.branch_entity_id', $branchSelect)
                ->where('ect.employee_id', $employeeId)
                ->whereYear('ar.monthly_start_date', $year)
                ->where('ar.is_active', 1)
                ->select(
                    'ar.no_of_payable_days',
                    'ar.present',
                    'ar.absent',
                    'ar.leaves',
                    'ar.total_ot_hours_worked',
                    'ar.monthly_start_date',
                    'ar.monthly_end_date',
                    DB::raw("DATE_FORMAT(ar.monthly_start_date, '%M %Y') as month_year"),
                    'ect.employee_id',
                    DB::raw("CONCAT(IFNULL(epd.first_name, ''), ' ', IFNULL(epd.middle_name, ''), ' ', IFNULL(epd.last_name, '')) as fullname"),
                    'epd.father_name',
                    'epd.spouse_name',
                    'epd.date_of_birth',
                    'ej.group_date_of_joining',
                    'ce.nature_of_work',
                    'd.designation_name',
                    'c.company_name',
                    'cb.branch_name',
                    'cb.branch_address',
                    'cb.location_code',
                    's.state_name',
                    'mb.*'
                )
                ->orderBy('ar.monthly_start_date')
                ->get();

            if ($maternitydata->isEmpty()) {
                return []; // no data
            }

            $first = $maternitydata->first();

            // ✅ Group data by month and calculate mlDays
            $maternityGrouped = $maternitydata->groupBy('month_year')->map(function ($items, $month) use ($employeeId) {
                $first = $items->first();

                $mlDays = DB::table('daily_attendance_register')
                    ->where('employee_id', $employeeId)
                    ->whereBetween('attendance_date', [
                        $first->monthly_start_date,
                        $first->monthly_end_date
                    ])
                    ->whereIn('attendance_status', ['ML', 'P'])
                    ->count();

                return [
                    'month_year'         => $month,
                    'no_of_payable_days' => $first->no_of_payable_days,
                    'remarks'  => $first->remarks ?? null,
                    'mlDays'             => $mlDays,
                ];
            });

            // ✅ Ensure all 12 months are present
            $allMonths = collect(range(1, 12))->mapWithKeys(function ($m) use ($year, $maternityGrouped) {
                $monthName = \Carbon\Carbon::create($year, $m, 1)->format('F Y');
                $isFutureMonth = ($year == now()->year && $m > now()->month);
                $defaultValue = $isFutureMonth ? '-' : null;

                return [
                    $monthName => $maternityGrouped->get($monthName, [
                        'month_year'         => $monthName,
                        'no_of_payable_days' => $defaultValue,
                        'remarks'  => $defaultValue,
                        'mlDays'             => $defaultValue,
                    ])
                ];
            });

            // ✅ Final result with employee + maternity details
            $result = [
                'employee_id'           => $employeeId,
                'fullname'              => $first->fullname,
                'father_name'           => $first->father_name,
                'spouse_name'           => $first->spouse_name,
                'designation'           => $first->designation_name,
                'company'               => $first->company_name,
                'branch_name'           => $first->branch_name,
                'branch_address'        => $first->branch_address,
                'location_code'         => $first->location_code,
                'state'                 => $first->state_name,
                'date_of_birth'         => $first->date_of_birth,
                'age'                   => \Carbon\Carbon::parse($first->date_of_birth)->age,
                'maternity_start_date'  => $first->maternity_start_date,
                'women_notice_date'     => $first->women_notice_date,
                'discharge_date'        => $first->discharge_date,
                'pregnancy_proof_date'  => $first->pregnancy_proof_date,
                'child_birth_date'      => $first->child_birth_date,
                'proof_of_delivery_date'=> $first->proof_of_delivery_date,
                'proof_illness_date'    => $first->proof_illness_date,
                'maternit_benefit_paid_date' => $first->maternit_benefit_paid_date,
                'benefit_amount_paid'   => $first->benefit_amount_paid,
                'subsequent_payment_date' => $first->subsequent_payment_date,
                'subsequent_amount_paid' => $first->subsequent_amount_paid,
                'bonus_date'            => $first->bonus_date,
                'bonus_paid'            => $first->bonus_paid,
                'wages_paid_date'       => $first->wages_paid_date,
                'wages_paid_sec_9'      => $first->wages_paid_sec_9,
                'leave_granted_date'    => $first->leave_granted_date,
                'wages_paid_sec_10'     => $first->wages_paid_sec_10,
                'nominated_person_name' => $first->nominated_person_name,
                'join_benefit_one_name' => $first->join_benefit_one_name,
                'join_benefit_two_name' => $first->join_benefit_two_name,

                'group_date_of_joining' => $first->group_date_of_joining,
                'nature_of_work'        => $first->nature_of_work,
                'maternity_remarks'        => $first->maternity_remarks,
                'attendance_year'       => $year,
                'monthly_attendance'    => $allMonths,
            ];

            return $result;
        }


        public function generatematernitypdf($prefix, $branch_entity_id, $employeeId,$year, $state_id)
        {


            $detailsData = $this->maternityFormData($branch_entity_id, $employeeId, $year,$state_id);
            // Fetch the active form details
            $stwa = StateWiseAllForms::where('state_id', $state_id)
                ->where('form_prefix', $prefix)
                ->where('is_active', 1)
                ->first();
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
                'title_name' => $stwa->form_name ?? '',
                'page' => $pdfViewName,
                'is_pdf' => true,
            ];

            $pdf = PDF::loadView($data['page'], $data)->setPaper('a4', 'landscape');

            // Return PDF as a stream
            return $pdf->stream('maternity-report.pdf');
        }


            public function Processdfgeneratematernity(Request $request)
            {
                $branchId    = $request->branch_entity_id;
                $stateId     = $request->state_id;
                $year        = $request->year;
                $employeeId  = $request->employee_id;

                // Fetch the maternity form data
                $detailsData = $this->maternityFormData($branchId, $employeeId, $year, $stateId);


                // Get the active form for maternity
                $form = $this->getFirstActiveAttendanceForm($stateId, "MF");
                if (!$form) {
                    return back()->withErrors(['error' => 'No active forms found for this state.']);
                }

                $pdfViewName = "{$form->directory_name}.{$form->html_form_name}";

                $data = [
                    'details'    => $detailsData,
                    'title_name' => $form->form_name ?? '',
                    'is_pdf'     => true,
                ];

                if (!empty($pdfViewName)) {
                    // Generate PDF
                    $pdfContent = \PDF::loadView($pdfViewName, $data)
                        ->setPaper('a4', 'landscape')
                        ->output();

                    $filename   = "{$employeeId}/maternity_{$branchId}_{$year}.pdf";
                    $folderPath = "state_{$stateId}/entity_{$branchId}/maternity/";

                    $uploadedFiles = $this->S3FileUploadController->uploadRawFile([
                        [
                            'content'       => $pdfContent,
                            'foldername'    => $folderPath,
                            'fileName'      => $filename,
                            'document_type' => 'maternity',
                        ]
                    ], 'maternity', $branchId);

                    if (empty($uploadedFiles[0]['url'])) {
                        return back()->withErrors(['error' => 'PDF upload to S3 failed.']);
                    }

                    $pdfUrl  = $uploadedFiles[0]['url'];
                    $pdfPath = ltrim(parse_url($pdfUrl, PHP_URL_PATH), '/');

                    // Store as YYYY-00-00 to mark month as N/A
                    $formattedDate = "{$year}-00-00";

                   $formType = 'maternity';
                    // dd($stateId,$formattedDate,$employeeId,$branchId,$pdfPath);

                // Check if PDF record already exists
                $existingPdf = DB::table('pdf_registrations')
                    ->where('branch_id', $branchId)
                    ->where('formtype', $formType)
                    ->where('formdate', $formattedDate)   // e.g., "2025-00-00"
                    ->where('employee_id', $employeeId)
                    ->where('state_id', $stateId)
                    ->first();

                // Prepare data to insert/update
                $registrationData = [
                    'branch_id'          => $branchId,
                    'formtype'           => $formType,
                    'registered_url'     => $pdfPath,
                    'state_id'           => $stateId,
                    'formdate'           => $formattedDate, // Year only "YYYY-00-00"
                    'is_active'          => 1,
                    'updated_at'         => now(),
                    'update_record_date' => null,
                    'insert_record_date' => null,
                ];

                if ($existingPdf) {
                    // Update existing record
                    DB::table('pdf_registrations')
                        ->where('pdf_registration_id', $existingPdf->pdf_registration_id)
                        ->update($registrationData);
                } else {
                    // Insert new record
                    DB::table('pdf_registrations')->insert($registrationData);
                }

                // Return success response
                return [
                    'status'  => true,
                    'message' => 'Maternity PDF generated successfully',
                ];

            }

        }

                        
            // public function maternitylist(Request $request)
            // {
            //     $data['page'] = "Maternity.maternity_list";
            //     $data['companies'] = $this->CompanyHierarchyController->getCompanyHierarchy();
            //     $data['StatesData'] = $this->CompanyHierarchyController->getStateWiseCompanyHierarchy();

            //     $state = $request->input('state');
            //     $branchSelect = $request->input('branch');

            //     // Step 1: Subquery to get latest month per employee for each year
            //     $subQuery = DB::table('monthly_attendance_records')
            //         ->select(
            //             'employee_id',
            //             DB::raw('YEAR(monthly_start_date) as year'),
            //             DB::raw('MAX(monthly_start_date) as latest_month')
            //         )
            //         ->groupBy('employee_id', DB::raw('YEAR(monthly_start_date)'))
            //         ->havingRaw('MAX(monthly_start_date) >= "2024-01-01"');

            //     // Step 2: Main query
            //     $maternityRecords = DB::table('monthly_attendance_records')
            //         ->joinSub($subQuery, 'latest_attendance', function ($join) {
            //             $join->on('monthly_attendance_records.employee_id', '=', 'latest_attendance.employee_id')
            //                 ->on(DB::raw('YEAR(monthly_attendance_records.monthly_start_date)'), '=', 'latest_attendance.year')
            //                 ->on('monthly_attendance_records.monthly_start_date', '=', 'latest_attendance.latest_month');
            //         })
            //         // Join employee company table first
            //         ->join('emp_company_table', 'emp_company_table.emp_comapny_job_id', '=', 'monthly_attendance_records.employee_id')
            //         ->join('employee_personal_details', 'employee_personal_details.emp_per_id', '=', 'emp_company_table.employee_personal_id')
            //         ->join('company_branch', 'company_branch.branch_entity_id', '=', 'monthly_attendance_records.branch_entity_id')
            //         ->join('company', 'company.company_id', '=', 'company_branch.company_id')
            //         ->leftJoin('states', 'company_branch.branch_state_id', '=', 'states.id')
            //         // Left join pdf registrations and match employee_id
            //         ->leftJoin('pdf_registrations as pg', function ($join) {
            //             $join->on('pg.branch_id', '=', 'monthly_attendance_records.branch_entity_id')
            //                 ->whereRaw('YEAR(pg.formdate) = YEAR(monthly_attendance_records.monthly_start_date)')
            //                 ->where('pg.formtype', 'maternity')
            //                 ->where('pg.is_active', 1)
            //                 ->whereColumn('pg.employee_id', '=', 'emp_company_table.employee_id'); // Compare columns
            //         })
            //         ->where('employee_personal_details.gender', 'Female')
            //         ->select(
            //             DB::raw("CONCAT(
            //                 IFNULL(employee_personal_details.first_name, ''), ' ',
            //                 IFNULL(employee_personal_details.middle_name, ''), ' ',
            //                 IFNULL(employee_personal_details.last_name, '')
            //             ) as fullname"),
            //             'employee_personal_details.gender',
            //             'company_branch.branch_prefix',
            //             'company_branch.branch_name',
            //             'company_branch.branch_entity_id',
            //             'states.state_name',
            //             'states.id as state_id',
            //             'company.company_name',
            //             'monthly_attendance_records.monthly_start_date',
            //             'monthly_attendance_records.branch_entity_id',
            //             'emp_company_table.employee_id',
            //             'pg.registered_url',
            //             'pg.update_record_date',
            //             'pg.insert_record_date'
            //         )
            //         ->groupBy(
            //             'employee_personal_details.first_name',
            //             'employee_personal_details.middle_name',
            //             'employee_personal_details.last_name',
            //             'employee_personal_details.gender',
            //             'company_branch.branch_prefix',
            //             'company_branch.branch_name',
            //             'company_branch.branch_entity_id',
            //             'states.state_name',
            //             'states.id',
            //             'company.company_name',
            //             'monthly_attendance_records.monthly_start_date',
            //             'monthly_attendance_records.branch_entity_id',
            //             'emp_company_table.employee_id',
            //             'pg.registered_url',
            //             'pg.update_record_date',
            //             'pg.insert_record_date'
            //         )
            //         ->get();

            //     // Step 3: Get unique state IDs
            //     $stateIds = $maternityRecords->pluck('state_id')->unique();

            //     // Step 4: Fetch state-wise forms with 'MF' prefix
            //     $stateWiseForms = StateWiseAllForms::whereIn('state_id', $stateIds)
            //         ->where('form_prefix', 'LIKE', '%MF%')
            //         ->select('state_id', 'form_prefix', 'form_name')
            //         ->get()
            //         ->groupBy('state_id');

            //     // Step 5: Organize data
            //     $data['maternity'] = $maternityRecords->groupBy('state_id')->map(function ($stateGroup, $stateId) use ($stateWiseForms) {
            //         $stateForms = $stateWiseForms[$stateId] ?? collect();
            //         $firstForm = $stateForms->first();

            //         return [
            //             'state_id' => $stateId,
            //             'state_name' => $stateGroup->first()->state_name,
            //             'branches' => $stateGroup->groupBy('branch_entity_id')->map(function ($branchGroup) use ($firstForm) {
            //                 return $branchGroup->map(function ($record) use ($firstForm) {
            //                     $formName = $firstForm->form_name ?? null;
            //                     $companyName = $record->company_name ?? '';

            //                     // Replace 'Granary' with actual company name
            //                     if (!empty($formName) && str_contains($formName, 'Granary')) {
            //                         $formName = str_replace('Granary', $companyName, $formName);
            //                     }

            //                     $allowRegisteredUrl = is_null($record->insert_record_date) && is_null($record->update_record_date);

            //                     return [
            //                         'form_prefix' => $firstForm->form_prefix ?? null,
            //                         'form_name' => $formName,
            //                         'branch_entity_id' => $record->branch_entity_id,
            //                         'company_name' => $record->company_name,
            //                         'branch_name' => $record->branch_name,
            //                         'branch_prefix' => $record->branch_prefix,
            //                         'employee_id' => $record->employee_id,
            //                         'employee_name' => $record->fullname,
            //                         'monthly_start_date' => $record->monthly_start_date,
            //                         'state_id' => $record->state_id,
            //                         'state_name' => $record->state_name,
            //                         'registered_url' => $allowRegisteredUrl
            //                             ? ltrim(parse_url($record->registered_url, PHP_URL_PATH), '/')
            //                             : null,
            //                     ];
            //                 });
            //             }),
            //         ];
            //     });

            //     // Step 6: Return view
            //     return view('admin-main-view', $data);
            // }



            
        public function maternitylist(Request $request)
        {
            $data['page'] = "Maternity.maternity_list";
            $data['companies'] = $this->CompanyHierarchyController->getCompanyHierarchy();
            $data['StatesData'] = $this->CompanyHierarchyController->getStateWiseCompanyHierarchy();
                        
          
                $data['page'] = "Maternity.maternity_list";
                $data['companies'] = $this->CompanyHierarchyController->getCompanyHierarchy();
                $data['StatesData'] = $this->CompanyHierarchyController->getStateWiseCompanyHierarchy();

                $state = $request->input('state');
                $branchSelect = $request->input('branch');

                // Step 1: Subquery to get latest month per employee for each year
                $subQuery = DB::table('monthly_attendance_records')
                    ->select(
                        'employee_id',
                        DB::raw('YEAR(monthly_start_date) as year'),
                        DB::raw('MAX(monthly_start_date) as latest_month')
                    )
                    ->groupBy('employee_id', DB::raw('YEAR(monthly_start_date)'))
                    ->havingRaw('MAX(monthly_start_date) >= "2024-01-01"');

                // Step 2: Main query
                $maternityRecords = DB::table('monthly_attendance_records')
                    ->joinSub($subQuery, 'latest_attendance', function ($join) {
                        $join->on('monthly_attendance_records.employee_id', '=', 'latest_attendance.employee_id')
                            ->on(DB::raw('YEAR(monthly_attendance_records.monthly_start_date)'), '=', 'latest_attendance.year')
                            ->on('monthly_attendance_records.monthly_start_date', '=', 'latest_attendance.latest_month');
                    })
                    // Join employee company table first
                    ->join('emp_company_table', 'emp_company_table.emp_comapny_job_id', '=', 'monthly_attendance_records.employee_id')
                    ->join('employee_personal_details', 'employee_personal_details.emp_per_id', '=', 'emp_company_table.employee_personal_id')
                    ->join('company_branch', 'company_branch.branch_entity_id', '=', 'monthly_attendance_records.branch_entity_id')
                    ->join('company', 'company.company_id', '=', 'company_branch.company_id')
                    ->leftJoin('states', 'company_branch.branch_state_id', '=', 'states.id')
                    // Left join pdf registrations and match employee_id
                    ->leftJoin('pdf_registrations as pg', function ($join) {
                        $join->on('pg.branch_id', '=', 'monthly_attendance_records.branch_entity_id')
                            ->whereRaw('YEAR(pg.formdate) = YEAR(monthly_attendance_records.monthly_start_date)')
                            ->where('pg.formtype', 'maternity')
                            ->where('pg.is_active', 1)
                            ->whereColumn('pg.employee_id', '=', 'emp_company_table.employee_id'); // Compare columns
                    })
                    ->where('employee_personal_details.gender', 'Female')
                    ->select(
                        DB::raw("CONCAT(
                            IFNULL(employee_personal_details.first_name, ''), ' ',
                            IFNULL(employee_personal_details.middle_name, ''), ' ',
                            IFNULL(employee_personal_details.last_name, '')
                        ) as fullname"),
                        'employee_personal_details.gender',
                        'company_branch.branch_prefix',
                        'company_branch.branch_name',
                        'company_branch.branch_entity_id',
                        'states.state_name',
                        'states.id as state_id',
                        'company.company_name',
                        'monthly_attendance_records.monthly_start_date',
                        'monthly_attendance_records.branch_entity_id',
                        'emp_company_table.employee_id',
                        'pg.registered_url',
                        'pg.update_record_date',
                        'pg.insert_record_date'
                    )
                    ->groupBy(
                        'employee_personal_details.first_name',
                        'employee_personal_details.middle_name',
                        'employee_personal_details.last_name',
                        'employee_personal_details.gender',
                        'company_branch.branch_prefix',
                        'company_branch.branch_name',
                        'company_branch.branch_entity_id',
                        'states.state_name',
                        'states.id',
                        'company.company_name',
                        'monthly_attendance_records.monthly_start_date',
                        'monthly_attendance_records.branch_entity_id',
                        'emp_company_table.employee_id',
                        'pg.registered_url',
                        'pg.update_record_date',
                        'pg.insert_record_date'
                    )
                    ->get();

                // Step 3: Get unique state IDs
                $stateIds = $maternityRecords->pluck('state_id')->unique();

                // Step 4: Fetch state-wise forms with 'MF' prefix
                $stateWiseForms = StateWiseAllForms::whereIn('state_id', $stateIds)
                    ->where('form_prefix', 'LIKE', '%MF%')
                    ->select('state_id', 'form_prefix', 'form_name')
                    ->get()
                    ->groupBy('state_id');

                // Step 5: Organize data
                $data['maternity'] = $maternityRecords->groupBy('state_id')->map(function ($stateGroup, $stateId) use ($stateWiseForms) {
                    $stateForms = $stateWiseForms[$stateId] ?? collect();
                    $firstForm = $stateForms->first();

                    return [
                        'state_id' => $stateId,
                        'state_name' => $stateGroup->first()->state_name,
                        'branches' => $stateGroup->groupBy('branch_entity_id')->map(function ($branchGroup) use ($firstForm) {
                            return $branchGroup->map(function ($record) use ($firstForm) {
                                $formName = $firstForm->form_name ?? null;
                                $companyName = $record->company_name ?? '';

                                // Replace 'Granary' with actual company name
                                if (!empty($formName) && str_contains($formName, 'Granary')) {
                                    $formName = str_replace('Granary', $companyName, $formName);
                                }

                                $allowRegisteredUrl = is_null($record->insert_record_date) && is_null($record->update_record_date);

                                return [
                                    'form_prefix' => $firstForm->form_prefix ?? null,
                                    'form_name' => $formName,
                                    'branch_entity_id' => $record->branch_entity_id,
                                    'company_name' => $record->company_name,
                                    'branch_name' => $record->branch_name,
                                    'branch_prefix' => $record->branch_prefix,
                                    'employee_id' => $record->employee_id,
                                    'employee_name' => $record->fullname,
                                    'monthly_start_date' => $record->monthly_start_date,
                                    'state_id' => $record->state_id,
                                    'state_name' => $record->state_name,
                                    'registered_url' => $allowRegisteredUrl
                                        ? ltrim(parse_url($record->registered_url, PHP_URL_PATH), '/')
                                        : null,
                                ];
                            });
                        }),
                    ];
                });

                // Step 6: Return view
                return view('admin-main-view', $data);
            }

public function leaveRegisterData(Request $request)
{
    $companies = $this->CompanyHierarchyController->getCompanyHierarchy();
    $companySelect = $request->input('company');
    $entitySelect = $request->input('entity');
    $branchSelect = $request->input('branch');

    // Build the base query
    $query = AttendanceRegister::join('emp_company_table', 'emp_company_table.emp_comapny_job_id', '=', 'monthly_attendance_records.employee_id')
        ->join('employee_personal_details', 'employee_personal_details.emp_per_id', '=', 'emp_company_table.employee_personal_id')
        ->join('company', 'company.company_id', '=', 'emp_company_table.company_id')
        ->join('company_branch', 'company_branch.branch_entity_id', '=', 'emp_company_table.company_branch_id')
        ->join('states', 'company_branch.branch_state_id', '=', 'states.id')
        ->where('monthly_attendance_records.is_active', 1)
        ->select(
            DB::raw("CONCAT(
                          IFNULL(employee_personal_details.first_name, ''), ' ',
                          IFNULL(employee_personal_details.middle_name, ''), ' ',
                          IFNULL(employee_personal_details.last_name, '')
                      ) as fullname"),
            'emp_company_table.employee_id',
            'monthly_attendance_records.attendance_reg_id',
            'monthly_attendance_records.monthly_start_date',
            'company_branch.branch_name',
            'company_branch.branch_entity_id',
            'company_branch.branch_prefix',
            'states.state_name',
            'states.id'
        );

    // Apply conditional filters
    if ($branchSelect) {
        $query->where('company_branch.branch_entity_id', $branchSelect);
    }

    // Check state_id and apply grouping accordingly
    if ($request->input('state_id') == 31) {
        $query->groupBy(
            DB::raw('YEAR(monthly_attendance_records.monthly_start_date)'),
            DB::raw('MONTH(monthly_attendance_records.monthly_start_date)')
        );
    }
    if($request->input('state_id') == 29) {
        $query->groupBy(
            'emp_company_table.employee_id',
            DB::raw('YEAR(monthly_attendance_records.monthly_start_date)')
        );
    }

    $detailsData = $query->get();

    // Prepare data for the view
    $data = [
        'detailsData' => $detailsData,
        'companies' => $companies,
        'page' => "leaveRegister.leave_register_list",
    ];
    return view('admin-main-view')->with($data);
}


public function fetchLeaveRegister($branchSelect, $employeeId, $date)
{
    return DB::table('monthly_attendance_records')
    ->join('emp_company_table', 'emp_company_table.emp_comapny_job_id', '=', 'monthly_attendance_records.employee_id')
        ->join('employee_personal_details', 'employee_personal_details.emp_per_id', '=', 'emp_company_table.employee_personal_id')
        ->join('company', 'company.company_id', '=', 'emp_company_table.company_id')
        ->join('company_branch', 'company_branch.branch_entity_id', '=', 'emp_company_table.company_branch_id')
        ->join('emp_jobs_dept_detail as ej', 'emp_company_table.employee_personal_id', '=', 'ej.employee_personal_id')
        ->leftJoin('designation', 'designation.designation_id', '=', 'ej.designation')
        ->leftJoin('states', 'company_branch.branch_state_id', '=', 'states.id')
        ->where('monthly_attendance_records.branch_entity_id', $branchSelect)
        ->whereYear('monthly_attendance_records.monthly_start_date', $date)
        ->where('monthly_attendance_records.is_active', 1)

        ->select(
            DB::raw("CONCAT(
                IFNULL(employee_personal_details.first_name, ''), ' ',
                IFNULL(employee_personal_details.middle_name, ''), ' ',
                IFNULL(employee_personal_details.last_name, '')
            ) as fullname"),
            'emp_company_table.employee_id',
            'monthly_attendance_records.attendance_reg_id',
            'monthly_attendance_records.monthly_start_date',
            'monthly_attendance_records.monthly_end_date',
            'monthly_attendance_records.*',
            'company.company_name',
               'company_branch.branch_name',
        'company_branch.branch_address',
            'company_branch.emp_name',
            'company_branch.location_code',
            'states.state_name',
            'states.id',
            'employee_personal_details.father_name',
            'employee_personal_details.gender',
            'ej.group_date_of_joining',
            'designation.designation_name'
        )
        ->groupBy('monthly_attendance_records.monthly_start_date')
        ->get();
}

public function generateLeaveRegisterFormF($name, $branchId, $employeeId, $date, $month)
{
    if ($name !== 'leaveFormF') {
        return back()->withErrors(['error' => 'Invalid form name specified.']);
    }

    // Fetch Attendance Data
    $detailsData = $this->fetchLeaveRegister($branchId, $employeeId, $date);

    // Check if no records are found
    if (empty($detailsData)) {
        return back()->withErrors(['error' => 'No records found for the given date range.']);
    }

    // Ensure $detailsData is a collection
    $detailsData = collect($detailsData);

    // Filter data based on the selected month
    $filteredData = $detailsData->filter(function ($item) use ($month) {
        return Carbon::parse($item['monthly_start_date'])->format('m') == $month;
    });

    // Call the calculatePL function to get the PL data
    $leaveData = $this->calculatePL($filteredData, $month, $employeeId);
    // Filter for id == 29 (Yearly data)
    $filteredDataYearly = $filteredData->where('employee_id', $employeeId)
                                       ->where('id', 29)
                                       ->values();

    // Filter for id == 31 (Monthly data)
    $filteredDataMonthly = $filteredData->filter(function ($item) use ($month) {
        return isset($item['monthly_start_date'])
            && $item['id'] == 31
            && Carbon::parse($item['monthly_start_date'])->format('m') == $month;
    })->values();

    // Determine template name based on available data
    if ($filteredDataMonthly->isNotEmpty()) {
        $templateName = "TNPdfForms.tn_form_x_leave_register_pdf_form";
    } elseif ($filteredDataYearly->isNotEmpty()) {
        $templateName = "PDFformat1.pdfform4";
    } else {
        return back()->withErrors(['error' => 'Invalid form name specified.']);
    }

    // Prepare the data for the PDF view
    $data = [
        'details' => $filteredDataYearly, // Yearly data
        'tnDetails' => $filteredDataMonthly, // Monthly data
        'leaveData' => $leaveData, // PL Calculation results
        'page' => $templateName,
        'is_pdf' => true,
    ];

    // Generate the PDF using DomPDF
    $pdf = PDF::loadView($data['page'], $data)->setPaper('a3', 'landscape');

    // Return the PDF as a stream
    return $pdf->stream('pdf-generation.pdf');
}

/**
 * Calculate PL (Privilege Leave) Carry Forward and Reset SL & CL
 */
private function calculatePL($detailsData, $month, $employeeId)
{
    $previousPLBalance = 0; // Store PL balance to carry forward
    $leaveResults = [];

    $decemberCarryForwardLeave = 0; // Store December's carry forward leave

    foreach ($detailsData as $index => $detail) {
        $startDate = Carbon::parse($detail['monthly_start_date']);
        $currentMonth = $startDate->format('m');
        $isJanuary = ($currentMonth == '01'); // Check if it's January
        $isDecember = ($currentMonth == '12'); // Check if it's December

        // Fetch employee leave details (stored as a JSON string)
        $empDetails = json_decode($detail['emp_details'], true);

        // If it's December, store the CARRY_FORWARD_LEAVE from emp_details for future use in January
        if ($isJanuary && isset($empDetails['CARRY_FORWARD_LEAVE'])) {
            $carryForwardLeave = $empDetails['CARRY_FORWARD_LEAVE'];  // Example: "PL:15"
            // Check if it's in the format "PL:15"
            if (is_string($carryForwardLeave) && strpos($carryForwardLeave, 'PL:') !== false) {
                // Extract the numeric part from "PL:15"
                $decemberCarryForwardLeave = (int) filter_var($carryForwardLeave, FILTER_SANITIZE_NUMBER_INT);
            } else {
                // If it's already a number, directly assign it
                $decemberCarryForwardLeave = (int) $carryForwardLeave;
            }
        }

        // Now, calculate the leave data for the current month
        $totalWorkedDays = 0;
        $totalPLDays = 0;
        $totalSLDays = 0;
        $totalCLDays = 0;

        // Calculate total worked days and leave days (PL, SL, CL)
        foreach ($empDetails as $date => $status) {
            if ($status === "P") {
                $totalWorkedDays++;
            } elseif ($status === "PL") {
                $totalPLDays++;
            } elseif ($status === "SL") {
                $totalSLDays++;
            } elseif ($status === "CL") {
                $totalCLDays++;
            }
        }

        // Carry Forward Logic for January (using December's PL balance)
        if ($isJanuary) {
            // If we are in January, use the December carry forward leave
            $previousPLBalance = $decemberCarryForwardLeave;
        }

        // Earned Leave Calculation
        $earnedLeave = 0;
        if ($totalWorkedDays >= 30) {
            $earnedLeave = 1.5;
        } elseif ($totalWorkedDays >= 20) {
            $earnedLeave = 1;
        }

        // Calculate the total PL balance for the current month (including carry forward)
        $plBalance = $previousPLBalance + $earnedLeave - $totalPLDays;

        // Reset SL & CL every month except from Dec -> Jan
        $slBalance = ($isJanuary) ? $totalSLDays : 0;
        $clBalance = ($isJanuary) ? $totalCLDays : 0;

        // Store the calculated values for the month
        $leaveResults[] = [
            'employee_id' => $employeeId,
            'month' => $currentMonth,
            'pl_balance' => $plBalance,
            'sl_balance' => $slBalance,
            'cl_balance' => $clBalance,
            'total_worked_days' => $totalWorkedDays,
            'total_pl_days' => $totalPLDays,
            'earned_leave' => $earnedLeave,
        ];

        // Update the previous PL balance for the next iteration
        $previousPLBalance = $plBalance;
    }

    // Return the final leave results array
    return $leaveResults;
}



    //   public function formdlist(Request $request)
    // {
    //     $data['page'] = "FormD.form_d_lists";
    //     // Fetch filter inputs
    //     $state = $request->input('state');
    //     $branchSelect = $request->input('branch');

    //     // Fetch required data for filters
    //     $data['StatesData'] = $this->CompanyHierarchyController->getStateWiseCompanyHierarchy();
    //     $data['companies'] = $this->CompanyHierarchyController->getCompanyHierarchy();
    //     $data['states'] = DB::table('states')->select('id', 'state_name')->get();

    //     // Main query to fetch branch-wise monthly data
    //     $query = PayRegister::with(['company', 'companyEntity', 'branchEntity'])
    //         ->join('emp_company_table', 'emp_company_table.emp_comapny_job_id', '=', 'pay_register.employee_id')
    //         ->join('employee_personal_details', 'employee_personal_details.emp_per_id', '=', 'emp_company_table.employee_personal_id')
    //         ->join('company_branch', 'company_branch.branch_entity_id', '=', 'pay_register.branch_entity_id')
    //         ->join('company', 'company.company_id', '=', 'company_branch.company_id')
    //         ->join('states', 'company_branch.branch_state_id', '=', 'states.id')
    //         ->leftJoin('monthly_attendance_records', function ($join) {
    //             $join->on('monthly_attendance_records.employee_id', '=', 'pay_register.employee_id')
    //                 ->on('monthly_attendance_records.monthly_start_date', '=', 'pay_register.monthly_start_date');
    //         })
            
    //         ->where('pay_register.is_active', 1)
    //         ->selectRaw('
    //             pay_register.branch_entity_id,
    //             COALESCE(monthly_attendance_records.monthly_start_date, pay_register.monthly_start_date) as monthly_start_date,
    //             COALESCE(monthly_attendance_records.monthly_end_date, pay_register.monthly_end_date) as monthly_end_date,
    //             company_branch.branch_name,
    //             company_branch.branch_state_id,
    //             company.company_name,
    //             states.id as state_id,
    //             states.state_name,
    //             company_branch.branch_prefix
    //         ')
    //         ->groupBy(
    //             'pay_register.branch_entity_id',
    //             'monthly_start_date',
    //             'company.company_name',
    //             'company_branch.branch_name',
    //             'states.id',
    //             'states.state_name',
    //             'company_branch.branch_prefix'
    //         )
    //         ->orderBy('monthly_start_date', 'asc');

    //     // Apply filters
    //     if (!empty($branchSelect)) {
    //         $query->where('pay_register.branch_entity_id', $branchSelect);
    //     }

    //     if (!empty($state)) {
    //         $query->where('company_branch.branch_state_id', $state);
    //     }

    //     // Execute query
    //     $fromdregister = $query->get();

    //     // Get state-wise form prefix and name for 'Form D'
    //     $stateWiseForms = StateWiseAllForms::whereIn('state_id', $fromdregister->pluck('state_id')->toArray())
    //         ->where('form_prefix', 'LIKE', '%FD%')
    //         ->select('state_id', 'form_prefix', 'form_name')
    //         ->get()
    //         ->groupBy('state_id')
    //         ->map(fn($forms) => $forms->first());

    //     // Attach form info to register results
    //     $data['formdvalbel'] = $fromdregister->map(function ($register) use ($stateWiseForms) {
    //         $register->has_formd = isset($stateWiseForms[$register->state_id]);

    //         if ($register->has_formd) {
    //             $form = $stateWiseForms[$register->state_id];
    //             $register->formd_name = str_replace($register->company_name, '', $form->form_name);
    //             $register->formd_form_prefix = $form->form_prefix;
    //         } else {
    //             $register->formd_name = 'N/A';
    //             $register->formd_form_prefix = 'N/A';
    //         }

    //         return $register;
    //     });

    //     $data['stateswiseprefix'] = $stateWiseForms;

    //     return view('admin-main-view', $data);
    // }



            public function formdlist(Request $request)
        {
            $data['page'] = "FormD.form_d_lists";

            // Filters
            $state        = $request->input('state');
            $branchSelect = $request->input('branch');

            // Required data for filters
            $data['StatesData'] = $this->CompanyHierarchyController->getStateWiseCompanyHierarchy();
            $data['companies']  = $this->CompanyHierarchyController->getCompanyHierarchy();
            $data['states']     = DB::table('states')->select('id', 'state_name')->get();

            // Main query
            $query = PayRegister::with(['company', 'companyEntity', 'branchEntity'])
                ->join('emp_company_table', 'emp_company_table.emp_comapny_job_id', '=', 'pay_register.employee_id')
                ->join('employee_personal_details', 'employee_personal_details.emp_per_id', '=', 'emp_company_table.employee_personal_id')
                ->join('company_branch as cb', 'cb.branch_entity_id', '=', 'pay_register.branch_entity_id')
                ->join('company', 'company.company_id', '=', 'cb.company_id')
                ->join('states', 'cb.branch_state_id', '=', 'states.id')
                ->leftJoin('monthly_attendance_records', function ($join) {
                    $join->on('monthly_attendance_records.employee_id', '=', 'pay_register.employee_id')
                        ->on('monthly_attendance_records.monthly_start_date', '=', 'pay_register.monthly_start_date');
                })
                ->leftJoin('pdf_registrations as pg', function ($join) {
                    $join->on('pg.branch_id', '=', 'cb.branch_entity_id')
                        ->whereColumn('pg.formdate', '=', 'monthly_attendance_records.monthly_start_date')
                        ->whereColumn('pg.todate', '=', 'monthly_attendance_records.monthly_end_date')
                        ->where('pg.formtype', 'regformd')
                        ->where('pg.is_active', 1);
                })
                ->where('pay_register.is_active', 1)
                ->selectRaw('
                    pay_register.branch_entity_id,
                    COALESCE(monthly_attendance_records.monthly_start_date, pay_register.monthly_start_date) as monthly_start_date,
                    COALESCE(monthly_attendance_records.monthly_end_date, pay_register.monthly_end_date) as monthly_end_date,
                    cb.branch_name,
                    cb.branch_state_id,
                    company.company_name,
                    states.id as state_id,
                    states.state_name,
                    cb.branch_prefix,
                    pg.registered_url,
                    pg.update_record_date,
                    pg.insert_record_date
                ')
                ->groupBy(
                    'pay_register.branch_entity_id',
                    'monthly_start_date',
                    'monthly_end_date',
                    'company.company_name',
                    'cb.branch_name',
                    'states.id',
                    'states.state_name',
                    'cb.branch_prefix',
                    'pg.registered_url',
                    'pg.update_record_date',
                    'pg.insert_record_date'
                )
                ->orderBy('monthly_start_date', 'asc');

            // Apply filters
            if (!empty($branchSelect)) {
                $query->where('pay_register.branch_entity_id', $branchSelect);
            }

            if (!empty($state)) {
                $query->where('cb.branch_state_id', $state);
            }

            // Execute query
            $fromdregister = $query->get();

            // State-wise Form D mapping
            $stateWiseForms = StateWiseAllForms::whereIn('state_id', $fromdregister->pluck('state_id')->toArray())
                ->where('form_prefix', 'LIKE', '%FD%')
                ->select('state_id', 'form_prefix', 'form_name')
                ->get()
                ->groupBy('state_id')
                ->map(fn($forms) => $forms->first());

            // Attach form info + pdf info to each record
            $data['formdvalbel'] = $fromdregister->map(function ($register) use ($stateWiseForms) {
                $register->has_formd = isset($stateWiseForms[$register->state_id]);

                // Extract PDF tracking info
                $insertRecordDate = $register->insert_record_date;
                $updateRecordDate = $register->update_record_date;
                $allowRegisteredUrl = is_null($insertRecordDate) && is_null($updateRecordDate);

                // Add form name/prefix
                if ($register->has_formd) {
                    $form = $stateWiseForms[$register->state_id];
                    $register->formd_name = str_replace($register->company_name, '', $form->form_name);
                    $register->formd_form_prefix = $form->form_prefix;
                } else {
                    $register->formd_name = 'N/A';
                    $register->formd_form_prefix = 'N/A';
                }

                // Clean registered_url if allowed
                $register->registered_url = ($allowRegisteredUrl && $register->registered_url)
                    ? ltrim(parse_url($register->registered_url, PHP_URL_PATH), '/')
                    : null;

                return $register;
            });

            $data['stateswiseprefix'] = $stateWiseForms;

            return view('admin-main-view', $data);
        }



        public function collectFormddata($branchId, $state_id, $fromdate, $todate)
        {
            // Step 1: Fetch pay register details
            $payRegisterDetails = PayRegister::join('emp_company_table', 'emp_company_table.emp_comapny_job_id', '=', 'pay_register.employee_id')
                ->join('sub_pay_reg as spr', 'spr.pay_reg_id', '=', 'pay_register.pay_reg_id')
                ->join('employee_personal_details', 'employee_personal_details.emp_per_id', '=', 'emp_company_table.employee_personal_id')
                ->join('company', 'company.company_id', '=', 'emp_company_table.company_id')
                ->join('company_branch', 'company_branch.branch_entity_id', '=', 'emp_company_table.company_branch_id')
                ->join('emp_jobs_dept_detail as ej', 'emp_company_table.employee_personal_id', '=', 'ej.employee_personal_id')
                ->leftJoin('states', 'company_branch.branch_state_id', '=', 'states.id')
                ->leftJoin('designation', 'designation.designation_id', '=', 'ej.designation')
                ->leftJoin('monthly_attendance_records', function ($join) use ($fromdate, $todate) {
                    $join->on('monthly_attendance_records.employee_id', '=', 'pay_register.employee_id')
                        ->whereDate('monthly_attendance_records.monthly_start_date', $fromdate)
                        ->whereDate('monthly_attendance_records.monthly_end_date', $todate);
                })
                ->where('pay_register.branch_entity_id', $branchId)
                ->where('company_branch.branch_state_id', $state_id)
                ->where('emp_company_table.is_active', 1)
                ->whereDate('pay_register.monthly_start_date', $fromdate)
                ->whereDate('pay_register.monthly_end_date', $todate)
                ->select(
                    DB::raw("CONCAT(
                        IFNULL(employee_personal_details.first_name, ''), ' ',
                        IFNULL(employee_personal_details.middle_name, ''), ' ',
                        IFNULL(employee_personal_details.last_name, '')
                    ) as fullname"),
                    'emp_company_table.emp_comapny_job_id',
                    'pay_register.pay_reg_id',
                    'company.company_name',
                    'company_branch.location_code',
                    'states.id as state_id',
                    'spr.BASIC',
                    'spr.H_R_A',
                    'spr.DA_VDA',
                    'spr.OTHERS',
                    'spr.EARNED_WAGES_TOTAL',
                    'spr.NET_PAYABLE',
                    'company_branch.branch_name',
                    'states.state_name',
                    'company_branch.branch_address',
                    'employee_personal_details.gender',
                    'employee_personal_details.father_name',
                    'company_branch.emp_name',
                    'pay_register.monthly_start_date',
                    'designation.designation_name',
                    'emp_company_table.employee_id',
                    'ej.employment_type'
                )
                ->orderBy('employee_personal_details.first_name')
                ->get();

            // Step 2: Return fallback if no records found
            if ($payRegisterDetails->isEmpty()) {
                $companyDetails = DB::table('company_branch')
                    ->join('company', 'company.company_id', '=', 'company_branch.company_id')
                    ->leftJoin('states', 'company_branch.branch_state_id', '=', 'states.id')
                    ->where('company_branch.branch_entity_id', $branchId)
                    ->select(
                        'company.company_name',
                        'company_branch.branch_name',
                        'company_branch.branch_address',
                        'company_branch.location_code',
                        'states.state_name'
                    )
                    ->first();

                return [
                    'data' => [],
                    'male_count' => 0,
                    'female_count' => 0,
                    'total_count' => 0,
                    'employment_summary' => [],
                    'company_info' => $companyDetails,
                ];
            }

            // Step 3: Gender counts
            $maleCount = $payRegisterDetails->where('gender', 'male')->count();
            $femaleCount = $payRegisterDetails->where('gender', 'female')->count();
            $totalCount = $payRegisterDetails->count();

            // Step 4: Grouped summary by employment type and designation
            $groupedSummary = $payRegisterDetails
                ->groupBy('employment_type')
                ->map(function ($employmentGroup) {
                    return $employmentGroup
                        ->groupBy('designation_name')
                        ->filter(function ($group, $designation) {
                            return !empty(trim($designation)) && $group->count() > 0;
                        })
                        ->map(function ($group) {
                            return [
                                'male' => $group->where('gender', 'male')->count(),
                                'female' => $group->where('gender', 'female')->count(),
                                'total' => $group->count(),
                                'BASIC' => $group->sum('BASIC'),
                                'H_R_A' => $group->sum('H_R_A'),
                                'DA_VDA' => $group->sum('DA_VDA'),
                                'OTHERS' => $group->sum('OTHERS'),
                                'EARNED_WAGES_TOTAL' => $group->sum('EARNED_WAGES_TOTAL'),
                                'NET_PAYABLE' => $group->sum('NET_PAYABLE'),
                            ];
                        });
                })
                ->filter(function ($group) {
                    return $group->isNotEmpty();
                });

            // Step 5: Final return
            return [
                'company_info' => $payRegisterDetails->first(),
                'male_count' => $maleCount,
                'female_count' => $femaleCount,
                'total_count' => $totalCount,
                'employment_summary' => $groupedSummary,
            ];
        }




    public function generateLeaveRegisterFormH($name,$branchId,$employeeId,$date)
    {
        // Fetching data based on form name (attendance or pay)
        if ($name === 'leaveFormH') {
        $detailsData = $this->fetchLeaveRegister($branchId,$employeeId,$date);
        } else {
        return back()->withErrors(['error' => 'Invalid form name specified.']);
    }

    // Check if $detailsData is null before calling isEmpty()
    if (is_null($detailsData) || $detailsData->isEmpty()) {
        return back()->withErrors(['error' => 'No records found for the given date range.']);
    }
    // Prepare the data for the PDF view
    $data = [
        'details' => $detailsData,
        'page' => "pdfFormate.form_11",
        'is_pdf' => true,
        ];
    // Generate the PDF using DomPDF
    $pdf = PDF::loadView($data['page'], $data)->setPaper('a4', 'landscape');

    // Return the PDF as a stream
    return $pdf->stream('pdf-generation.pdf');
            }


        public function suspensionRegisterData(Request $request)
        {
            $StatesData = $this->CompanyHierarchyController->getStateWiseCompanyHierarchy();
            $companies = $this->CompanyHierarchyController->getCompanyHierarchy();

            // Get request filters
            $company = $request->query('company', null);
            $entity = $request->query('entity', null);
            $state = $request->input('state');
            $monthYear = $request->input('month');
            $branch = $request->query('branch', null);

            // Parse current or selected month/year
            $currentMonth = now()->month;
            $currentYear = now()->year;
            if ($monthYear) {
                $parsedDate = Carbon::createFromFormat('Y-m', $monthYear);
                $currentMonth = $parsedDate->month;
                $currentYear = $parsedDate->year;
            }

            // Base suspension query
            $query = SuspensionModel::join('company_branch', 'company_branch.branch_entity_id', '=', 'suspension.branch_entity_id')
                ->join('states', 'states.id', '=', 'company_branch.branch_state_id')
                ->where('suspension.is_active', 1)
                ->leftJoin('pdf_registrations as pg', function ($join) {
                    $join->on('pg.branch_id', '=', 'suspension.branch_entity_id')
                        ->where('pg.formtype', 'suspension')
                        ->where('pg.is_active', 1);
                })
                ->select(
                    'suspension.date_of_suspension',
                    'suspension.branch_entity_id',
                    'company_branch.branch_name',
                    'company_branch.company_entity_id',
                    'company_branch.branch_prefix',
                    'company_branch.registration_date',
                    'states.state_name',
                    'states.id as state_id',
                    'pg.registered_url',
                    'pg.update_record_date',
                    'pg.insert_record_date',
                    'pg.formdate'
                )
                ->selectRaw('MONTH(suspension.date_of_suspension) as month')
                ->selectRaw('YEAR(suspension.date_of_suspension) as year')
                ->selectRaw("DATE_FORMAT(suspension.date_of_suspension, '%Y-%m') as month_year")
                ->groupBy('suspension.branch_entity_id', 'month', 'year');

            // Apply filters
            if ($entity) $query->where('company_branch.company_entity_id', $entity);
            if ($branch) $query->where('suspension.branch_entity_id', $branch);
            if ($state) $query->where('states.id', $state);

            $detailsData = $query->get();

            // Get state-wise forms
            $stateIds = $detailsData->pluck('state_id')->unique();
            $stateWiseForms = StateWiseAllForms::whereIn('state_id', $stateIds)
                ->where('form_prefix', 'LIKE', '%SF%')
                ->select('state_id', 'form_prefix', 'form_name', 'function_url_name')
                ->get()
                ->groupBy('state_id');

            // Handle Tamil Nadu branches
            $tamilNaduState = DB::table('states')
                ->whereRaw("LOWER(REPLACE(TRIM(state_name), ' ', '')) = 'tamilnadu'")
                ->first();

            if ($tamilNaduState) {
                $tamilNaduBranches = DB::table('company_branch')
                    ->join('company', 'company.company_id', '=', 'company_branch.company_id')
                    ->where('branch_state_id', $tamilNaduState->id)
                    ->select(
                        'company_branch.branch_entity_id',
                        'company_branch.branch_name',
                        'company_branch.branch_prefix',
                        'company_branch.registration_date',
                        'company.company_id',
                        'company.company_name'
                    )
                    ->get();

                // Preload all PDF registrations for Tamil Nadu branches
                $tamilNaduPdfRecords = DB::table('pdf_registrations')
                    ->whereIn('branch_id', $tamilNaduBranches->pluck('branch_entity_id'))
                    ->where('formtype', 'suspension')
                    ->where('is_active', 1)
                    ->get()
                    ->groupBy('branch_id');

                $firstForm = StateWiseAllForms::where('state_id', $tamilNaduState->id)
                    ->where('form_prefix', 'LIKE', '%SF%')
                    ->first();

                foreach ($tamilNaduBranches as $branch) {
                    $period = Carbon::parse($branch->registration_date)->startOfMonth();
                    $endPeriod = now()->startOfMonth();

                    while ($period <= $endPeriod) {
                        $monthYear = $period->format('Y-m');

                        // Check if PDF exists for this branch and month-year (ignore day)
                        $pdfExists = isset($tamilNaduPdfRecords[$branch->branch_entity_id])
                            ? $tamilNaduPdfRecords[$branch->branch_entity_id]->first(function($pdf) use ($monthYear) {
                                return substr($pdf->formdate, 0, 7) === $monthYear; // Compare YYYY-MM only
                            })
                            : null;

                        // Only push if not already exists in detailsData
                        $exists = $detailsData->where('branch_entity_id', $branch->branch_entity_id)
                                            ->where('month_year', $monthYear)
                                            ->first();

                        if (!$exists) {
                            $detailsData->push((object)[
                                'form_prefix'       => $firstForm->form_prefix ?? null,
                                'form_name'         => $firstForm->form_name ?? null,
                                'function_url_name' => $firstForm->function_url_name ?? null,
                                'date_of_suspension'=> null,
                                'branch_entity_id'  => $branch->branch_entity_id,
                                'branch_name'       => $branch->branch_name,
                                'branch_prefix'     => $branch->branch_prefix,
                                'registration_date' => $branch->registration_date,
                                'state_id'          => $tamilNaduState->id,
                                'state_name'        => $tamilNaduState->state_name,
                                'month_year'        => $monthYear,
                                'registered_url'    => $pdfExists ? ltrim(parse_url($pdfExists->registered_url, PHP_URL_PATH), '/') : null,
                                'insert_record_date'=> $pdfExists->insert_record_date ?? null,
                                'update_record_date'=> $pdfExists->update_record_date ?? null,
                            ]);
                        }

                        $period->addMonth();
                    }
                }

                if (!$stateWiseForms->has($tamilNaduState->id) && $firstForm) {
                    $stateWiseForms->put($tamilNaduState->id, collect([$firstForm]));
                }
            }

            // Final formatting
            $suspensionData = $detailsData->groupBy('state_id')->map(function ($branches, $stateId) use ($stateWiseForms) {
                $stateForms = $stateWiseForms[$stateId] ?? collect();
                $firstForm = $stateForms->first();

                return [
                    'state_id' => $stateId,
                    'state_name' => $branches->first()->state_name,
                    'branches' => $branches->groupBy('branch_entity_id')->map(function ($branchData) use ($firstForm, $stateId) {
                        return $branchData->map(function ($suspension) use ($firstForm, $stateId) {
                            $allowRegisteredUrl = is_null($suspension->insert_record_date) && is_null($suspension->update_record_date);

                            return [
                                'form_prefix' => $firstForm->form_prefix ?? null,
                                'function_url_name' => $firstForm->function_url_name ?? null,
                                'form_name' => $firstForm->form_name ?? null,
                                'branch_entity_id' => $suspension->branch_entity_id,
                                'branch_name' => $suspension->branch_name,
                                'branch_prefix' => $suspension->branch_prefix,
                                'date_of_suspension' => $suspension->date_of_suspension,
                                'registered_url' => $allowRegisteredUrl 
                                    ? ltrim(parse_url($suspension->registered_url ?? '', PHP_URL_PATH), '/') 
                                    : null,
                                'state_id' => $stateId,
                                'state_name' => $suspension->state_name,
                                'month_year' => $suspension->month_year ?? null,
                            ];
                        });
                    }),
                ];
            });


            $data = [
                'SuspensionData' => $suspensionData,
                'companies' => $companies,
                'StatesData' => $StatesData,
                'page' => "suspension.suspension_pdf_generation",
            ];

    return view('admin-main-view')->with($data);
}


        public function advanceRegisterData(Request $request)
        {
            $currentMonth = now()->format('Y-m');
            $StatesData   = $this->CompanyHierarchyController->getStateWiseCompanyHierarchy();
            $companies    = $this->CompanyHierarchyController->getCompanyHierarchy();

            $companySelect = $request->input('company');
            $entitySelect  = $request->input('entity');
            $branchSelect  = $request->input('branch');

            $query = DB::table('pay_register as pr')
                ->join('company_branch as cb', 'cb.branch_entity_id', '=', 'pr.branch_entity_id')
                ->join('company', 'company.company_id', '=', 'cb.company_id')
                ->join('states as s', 's.id', '=', 'cb.branch_state_id')
                ->where('pr.is_active', 1)
                ->leftJoin('pdf_registrations as pg', function ($join) {
                    $join->on('pg.branch_id', '=', 'cb.branch_entity_id')
                        ->whereRaw('YEAR(pg.formdate) = YEAR(pr.monthly_start_date)')
                        ->where('pg.formtype', 'advance')
                        ->where('pg.is_active', 1);
                })
                ->select(
                    'pr.monthly_start_date',
                    'pr.branch_entity_id',
                    'cb.branch_name',
                    'company.company_name',
                    'cb.branch_prefix',
                    's.state_name',
                    's.id as state_id',
                    'pg.registered_url',
                    'pg.update_record_date',
                    'pg.insert_record_date'
                )
                ->groupBy('pr.branch_entity_id', 'pr.monthly_start_date');

            if ($branchSelect) {
                $query->where('cb.branch_entity_id', $branchSelect);
            }

            $detailsData = $query->get();

            $stateIds = $detailsData->pluck('state_id')->toArray();
            $stateWiseForms = StateWiseAllForms::whereIn('state_id', $stateIds)
                ->where('form_prefix', 'LIKE', '%AD%')
                ->select('state_id', 'form_prefix', 'form_name', 'function_url_name')
                ->get()
                ->groupBy('state_id');

            $advanceamountData = $detailsData->groupBy('state_id')->map(function ($branches, $stateId) use ($stateWiseForms) {
                $stateForms = $stateWiseForms[$stateId] ?? collect();
                $firstForm  = $stateForms->first();

                if ($firstForm && $firstForm->form_name) {
                    return [
                        'state_id'   => $stateId,
                        'state_name' => $branches->first()->state_name,
                        'branches'   => $branches->groupBy('branch_entity_id')->map(function ($branchData) use ($firstForm) {
                            return $branchData->map(function ($advanceamount) use ($firstForm) {
                                $allowRegisteredUrl = is_null($advanceamount->insert_record_date) && is_null($advanceamount->update_record_date);

                                return [
                                    'form_prefix'       => $firstForm->form_prefix ?? null,
                                    'form_name'         => str_replace('Granary', $advanceamount->company_name, $firstForm->form_name),
                                    'function_url_name' => $firstForm->function_url_name ?? null,
                                    'branch_entity_id'  => $advanceamount->branch_entity_id,
                                    'company_name'      => $advanceamount->company_name,
                                    'branch_name'       => $advanceamount->branch_name,
                                    'branch_prefix'     => $advanceamount->branch_prefix,
                                    'monthly_start_date'=> $advanceamount->monthly_start_date,
                                    'state_id'          => $advanceamount->state_id,
                                    'state_name'        => $advanceamount->state_name,
                                    'registered_url'    => $allowRegisteredUrl
                                        ? ltrim(parse_url($advanceamount->registered_url ?? '', PHP_URL_PATH), '/')
                                        : null,
                                ];
                            });
                        }),
                    ];
                }

                return null;
            })->filter();

            $data = [
                'StatesData'    => $StatesData,
                'companies'     => $companies,
                'advanceamount' => $advanceamountData,
                'page'          => "advanceAmount.advance_pdf_generation",
            ];

            return view('admin-main-view')->with($data);
    }



    public function lwfFormData($branchSelect, $year, $month,$state_id)
    {
        // Fetch employee details
        $payRegisterDetails = PayRegister::join('emp_company_table', 'emp_company_table.emp_comapny_job_id', '=', 'pay_register.employee_id')
            ->join('sub_pay_reg as spr', 'spr.pay_reg_id', '=', 'pay_register.pay_reg_id')
            ->join('employee_personal_details', 'employee_personal_details.emp_per_id', '=', 'emp_company_table.employee_personal_id')
            ->join('company', 'company.company_id', '=', 'emp_company_table.company_id')
            ->join('company_branch', 'company_branch.branch_entity_id', '=', 'emp_company_table.company_branch_id')
            ->join('emp_jobs_dept_detail as ej', 'emp_company_table.employee_personal_id', '=', 'ej.employee_personal_id')
            ->leftJoin('states', 'company_branch.branch_state_id', '=', 'states.id')
            ->leftJoin('designation', 'designation.designation_id', '=', 'ej.designation')
            ->where('pay_register.branch_entity_id', $branchSelect)
            ->where('emp_company_table.is_active', 1)
            ->whereYear('pay_register.monthly_start_date', $year)
            ->whereMonth('pay_register.monthly_start_date', $month)
            ->select(
                DB::raw("CONCAT(
                            IFNULL(employee_personal_details.first_name, ''), ' ',
                            IFNULL(employee_personal_details.middle_name, ''), ' ',
                            IFNULL(employee_personal_details.last_name, '')
                        ) as fullname"),
                'pay_register.pay_reg_id',
                'spr.*',
                // 'pay_register.emp_details',
                'company.company_name',
                'company_branch.location_code',
                'states.id',
                'states.state_name',
                'company_branch.branch_name',
                'company_branch.branch_address',
                'company_branch.emp_name',
                'pay_register.monthly_start_date',
                'designation.designation_name',
                'emp_company_table.employee_id',
            )
            ->groupBy('emp_company_table.employee_id')
            ->get();

        // Initialize totals
                $totalEmolumentsPayable = 0;
                $totalFines = 0;
                $totalDeductions = 0;
                $totalnetpayable = 0;  // New total for earned wages
                $countEmployeesWithDeductions = 0;

        // Loop through employees and compute totals
              // Loop through employees and compute totals
            $payRegisterDetails->each(function ($item) use (&$totalEmolumentsPayable, &$totalFines, &$totalDeductions, &$totalnetpayable, &$countEmployeesWithDeductions) {
                $empDetails = $item->emp_details;

                // Add to total emoluments payable
                $totalEmolumentsPayable += (is_numeric($item['BASIC'] ?? 0) ? (float) $item['BASIC'] : 0)
                    + (is_numeric($item['DA_VDA'] ?? 0) ? (float) $item['DA_VDA'] : 0)
                    + (is_numeric($item['OT'] ?? 0) ? (float) $item['OT'] : 0)
                    + (is_numeric($item['ATTENDANCE_BONUS'] ?? 0) ? (float) $item['ATTENDANCE_BONUS'] : 0);

                // Add to total fines (ensure it's numeric)
                $totalFines += (is_numeric($item['FINES'] ?? 0) ? (float) $item['FINES'] : 0);

                // Add to total deductions (ensure it's numeric)
                $totalDeductions += (is_numeric($item['DEDUCTIONS_TOTAL'] ?? 0) ? (float) $item['DEDUCTIONS_TOTAL'] : 0);

                // Add to total net payable (ensure it's numeric)
                $totalnetpayable += (is_numeric($item['NET_PAYABLE'] ?? 0) ? (float) $item['NET_PAYABLE'] : 0);

                // Count employees with non-zero deductions
                if (($item['DEDUCTIONS_TOTAL'] ?? 0) > 0) {
                    $countEmployeesWithDeductions++;
                }
            });


        // Get total employee count for the given state and month
        $employeeCountForState = PayRegister::join('emp_company_table', 'emp_company_table.emp_comapny_job_id', '=', 'pay_register.employee_id')
            ->join('company_branch', 'company_branch.branch_entity_id', '=', 'emp_company_table.company_branch_id')
            ->join('states', 'company_branch.branch_state_id', '=', 'states.id')
            ->whereYear('pay_register.monthly_start_date', $year)
            ->whereMonth('pay_register.monthly_start_date', $month)
            ->where('states.state_name', $payRegisterDetails->first()->state_name ?? '')
            ->count();

        // Process & return transformed data
        return $payRegisterDetails->map(function ($item) use ($branchSelect, $year, $month, $totalEmolumentsPayable, $employeeCountForState, $totalFines, $totalDeductions, $totalnetpayable, $countEmployeesWithDeductions) {
            // $empDetails = json_decode($item->emp_details, true);
            $totalAllowance = ($item['DA_VDA'] ?? 0) + ($item['OTHERS'] ?? 0) + ($item['H_R_A'] ?? 0) + ($item['CONV.'] ?? 0)
                            + ($item['MED_ALLOW'] ?? 0) + ($item['ATTENDANCE_BONUS'] ?? 0) + ($item['SPL_ALL'] ?? 0)
                            + ($item['OT'] ?? 0) + ($item['NFT'] ?? 0) + ($item['MATERNITY_BENEFIT'] ?? 0) + ($item['SUSBSITENCE_ALLOWANCE_IF_ANY'] ?? 0);

            $totalDeductions = $totalAllowance - ($item['DEDUCTIONS_TOTAL'] ?? 0);

            $basicwagesbalance = ($item['NET_PAYABLE'] ?? 0) < 0 ? ($item['BASIC'] ?? 0) :'Nil' ;
            $otbalance = ($item['NET_PAYABLE'] ?? 0) < 0 ? ($item['OT'] ?? 0) : 'Nil';
            $bonusbalance = ($item['NET_PAYABLE'] ?? 0) < 0 ? 0 : 'Nil';
            $daVdabalance = isset($item['NET_PAYABLE']) && $item['NET_PAYABLE'] < 0 ? $totalAllowance : 'Nil';


            return [
                'year' => $year,
                'branchSelect' => $branchSelect,
                'employee_id' => $item->employee_id,
                'fullname' => $item->fullname,
                'id' => $item->id,
                'pay_reg_id' => $item->pay_reg_id,
                'emp_details' => $item,
                'total_basic' => $item['BASIC'] ?? 0,
                'da_vda' => $item['DA_VDA'] ?? 0,
                'hra' => $item['H_R_A'] ?? 0,
                'conv' => $item['CONV.'] ?? 0,
                'med_allow' => $item['MED_ALLOW'] ?? 0,
                'attendance_bonus' => $item['ATTENDANCE_BONUS'] ?? 0,
                'spl_all' => $item['SPL_ALL'] ?? 0,
                'ot' => $item['OT'] ?? 0,
                'nft' => $item['NFT'] ?? 0,
                'maternity_benefit' => $item['MATERNITY_BENEFIT'] ?? 0,
                'others' => $item['OTHERS'] ?? 0,
                'subsistence_allow' => $item['SUSBSITENCE_ALLOWANCE_IF_ANY'] ?? 0,
                'earned_wages_total' => $item['EARNED_WAGES_TOTAL'] ?? 0,
                'esi' => $item['ESI'] ?? 0,
                'pf' => $item['PF'] ?? 0,
                'pt' => $item['PT'] ?? 0,
                'tds' => $item['TDS'] ?? 0,
                'society' => $item['SOCIETY'] ?? 0,
                'insurance' => $item['INSURANCE'] ?? 0,
                'sal_adv' => $item['SAL_ADV'] ?? 0,
                'fines' => $item['FINES'] ?? 0,
                'DAMAGES_LOSS' => $item['DAMAGES_LOSS'] ?? 0,
                'deductions_total' => $item['DEDUCTIONS_TOTAL'] ?? 0,
                'other_deduction' => $item['OTHER_DEDUCTION'] ?? 0,
                'net_payable' => $item['NET_PAYABLE'] ?? 0,
                'company_name' => $item->company_name,
                'branch_name' => $item->branch_name,
                'branch_address' => $item->branch_address,
                'emp_name' => $item->emp_name,
                'monthly_start_date' => $item->monthly_start_date,
                'location_code' => $item->location_code,
                'state_name' => $item->state_name,
                'designation_name' => $item->designation_name,
                'basicwagesbalance'=> $basicwagesbalance,
                'otbalance'=> $otbalance,
                'bonusbalance'=> $bonusbalance,
                'daVdabalance'=> $daVdabalance,
                'employee_count_for_state' => $employeeCountForState,
                'total_emoluments_payable' => $totalEmolumentsPayable,
                'total_fines' => $totalFines, // Total fines added
                'total_deductions' => $totalDeductions, // Total deductions added
                'total_net_payable' => $totalnetpayable, // New field for earned wages
                'count_employees_with_deductions' => $countEmployeesWithDeductions, // Count of employees with deductions
                'allowance' => $totalAllowance,
                'total_allowance_deductions' => $totalDeductions, // Total deductions added
            ];
        });
    }

        // public function lwflist(Request $request) {
        //     $data['page'] = "FormBLWF.lwf_monthly_pdf_list";

        //     // Fetch the branch parameter from the request
        //     $branch = $request->query('branch', null);
        //     $data['StatesData'] = $this->CompanyHierarchyController->getStateWiseCompanyHierarchy();
        //     // Fetch company hierarchy
        //      $data['companies'] = $this->CompanyHierarchyController->getCompanyHierarchy();

        //     // Base query for fetching pay register and related data
        //     $query = PayRegister::join('emp_company_table', 'emp_company_table.emp_comapny_job_id', '=', 'pay_register.employee_id')
        //         ->join('employee_personal_details', 'employee_personal_details.emp_per_id', '=', 'emp_company_table.employee_personal_id')
        //         ->join('company_branch', 'company_branch.branch_entity_id', '=', 'pay_register.branch_entity_id')
        //         ->join('company', 'company.company_id', '=', 'company_branch.company_id')
        //         ->join('states', 'company_branch.branch_state_id', '=', 'states.id')
        //         ->where('pay_register.is_active', 1)
        //         ->select(
        //             DB::raw("CONCAT(
        //                         IFNULL(employee_personal_details.first_name, ''), ' ',
        //                         IFNULL(employee_personal_details.middle_name, ''), ' ',
        //                         IFNULL(employee_personal_details.last_name, '')
        //                     ) as fullname"),
        //             'pay_register.*',
        //             'pay_register.branch_entity_id',
        //             // 'pay_register.emp_details',
        //             'pay_register.monthly_start_date',
        //             'company.company_name',
        //             'emp_company_table.employee_id',
        //             'company_branch.branch_name',
        //             'company_branch.branch_prefix',

        //             'states.id as state_id',
        //             'states.state_name',
        //             // DB::raw("JSON_UNQUOTE(JSON_EXTRACT(pay_register.emp_details, '$.BRANCH_CODE')) AS branch_code")
        //         )
        //         ->groupBy('pay_register.monthly_start_date', 'pay_register.branch_entity_id');

        //     // Apply branch filter if provided
        //     if ($branch) {
        //         $query->where('pay_register.branch_entity_id', $branch);
        //     }

        //     // Execute the query and fetch the results
        //     $payRecords = $query->get();
        //     // Fetch state-wise form prefixes
        //     $stateIds = $payRecords->pluck('state_id')->toArray();
        //     $stateWiseForms = StateWiseAllForms::whereIn('state_id', $stateIds)
        //     ->where(function ($query) {
        //         $query->where('form_prefix', 'LIKE', '%LW%')
        //               ->orWhere('form_prefix', 'LIKE', '%LJ%');
        //     })
        //     ->select('state_id', 'form_prefix', 'form_name')
        //     ->get()
        //     ->groupBy('state_id');

        // $data['lwfwages'] = $payRecords->groupBy('state_id')->map(function ($branches, $stateId) use ($stateWiseForms) {
        //     $stateForms = $stateWiseForms[$stateId] ?? collect();
        //     return [
        //         'state_id' => $stateId,
        //         'state_name' => $branches->first()->state_name,
        //         'branches' => $branches->groupBy('branch_entity_id')->map(function ($branchData) use ($stateForms) {
        //             return $branchData->map(function ($payRecord) use ($stateForms) {
        //                 $matchingForms = $stateForms->pluck('form_prefix')->toArray();
        //                 $matchingFormNames = $stateForms->pluck('form_name')->toArray(); // Fetch form names

        //                 return [
        //                     'branch_entity_id' => $payRecord->branch_entity_id,
        //                     'branch_name'      => $payRecord->branch_name,
        //                     'company_name'      => $payRecord->company_name,
        //                     'branch_code'      => $payRecord->branch_prefix,
        //                     'state_id'         => $payRecord->state_id,
        //                     'state_name'       => $payRecord->state_name,
        //                     'monthly_start_date' => $payRecord->monthly_start_date,
        //                     'form_prefixes'    => $matchingForms,
        //                     'form_name'        => implode(', ', $matchingFormNames), // Ensure form_name is available
        //                 ];
        //             });
        //         }),
        //     ];
        // });

        //     // Return the view with the data
        //     return view('admin-main-view', $data);
        // }


       


// public function lwflist(Request $request)
// {
//     $data['page'] = "FormBLWF.lwf_monthly_pdf_list";
//     $branch = $request->query('branch', null);

//     // Load hierarchies
//     $data['StatesData'] = $this->CompanyHierarchyController->getStateWiseCompanyHierarchy();
//     $data['companies'] = $this->CompanyHierarchyController->getCompanyHierarchy();

//     $groupingRules = [
//         'tamil nadu' => 'year',
//         'karnataka' => 'month',
//     ];

//     // Base Query
//     $query = PayRegister::join('emp_company_table', 'emp_company_table.emp_comapny_job_id', '=', 'pay_register.employee_id')
//         ->join('company_branch', 'company_branch.branch_entity_id', '=', 'pay_register.branch_entity_id')
//         ->join('company', 'company.company_id', '=', 'company_branch.company_id')
//         ->join('states', 'company_branch.branch_state_id', '=', 'states.id')
//         ->where('pay_register.is_active', 1)
//         ->select(
//             'pay_register.*',
//             'pay_register.branch_entity_id',
//             'pay_register.monthly_start_date',
//             'company.company_name',
//             'company_branch.branch_name',
//             'company_branch.branch_prefix',
//             'states.id as state_id',
//             'states.state_name'
//         )
//         ->groupBy('pay_register.monthly_start_date', 'pay_register.branch_entity_id');

//     if ($branch) {
//         $query->where('pay_register.branch_entity_id', $branch);
//     }

//     $payRecords = $query->get();

//     // State-wise LWF forms
//     $stateIds = $payRecords->pluck('state_id')->toArray();
//     $branchIds = $payRecords->pluck('branch_entity_id')->toArray();

//     $stateWiseForms = StateWiseAllForms::whereIn('state_id', $stateIds)
//         ->where('form_prefix', 'LIKE', '%LW%')
//         ->select('state_id', 'form_prefix', 'form_name')
//         ->get()
//         ->groupBy('state_id');

//     // PDF registrations
//     $pdfRegistrations = DB::table('pdf_registrations')
//         ->whereIn('state_id', $stateIds)
//         ->whereIn('branch_id', $branchIds)
//         ->whereIn('formtype', ['lwfform', 'lwfform_jan-jun', 'lwfform_jul-dec'])
//         ->where('is_active', 1)
//         ->get();

//     // Map PDF URLs for Tamil Nadu by branch + year + half
//     $pdfMapped = [];
//     foreach ($pdfRegistrations as $pdf) {
//         $branchId = $pdf->branch_id;
//         $stateId = $pdf->state_id;
//         $formType = $pdf->formtype;
//         $formDate = $pdf->formdate;

//         [$year, $month, $day] = explode('-', $formDate);
//         if ($month == '00') {
//             if ($formType == 'lwfform_jan-jun') $month = '01';
//             elseif ($formType == 'lwfform_jul-dec') $month = '07';
//         }

//         // Key: branch-state-year-half
//         $key = $stateId . '-' . $branchId . '-' . $year;
//         if (!isset($pdfMapped[$key])) $pdfMapped[$key] = [];
//         if ($formType == 'lwfform_jan-jun') $pdfMapped[$key]['jan-jun'] = $pdf->registered_url;
//         if ($formType == 'lwfform_jul-dec') $pdfMapped[$key]['jul-dec'] = $pdf->registered_url;
//         if ($formType == 'lwfform') $pdfMapped[$key]['full'] = $pdf->registered_url;
//     }

//     // Group LWF wages
//     $data['lwfwages'] = $payRecords->groupBy('state_id')->map(function ($branches, $stateId) use ($stateWiseForms, $groupingRules, $pdfMapped) {
//         $stateForms = $stateWiseForms[$stateId] ?? collect();
//         $stateName = strtolower($branches->first()->state_name);
//         $groupBy = $groupingRules[$stateName] ?? 'all';

//         $groupedData = match ($groupBy) {
//             'year' => $branches->groupBy(fn($r) => \Carbon\Carbon::parse($r->monthly_start_date)->format('Y')),
//             'month' => $branches->groupBy(fn($r) => \Carbon\Carbon::parse($r->monthly_start_date)->format('Y-m')),
//             default => collect(['all' => $branches])
//         };

//         return [
//             'state_id' => $stateId,
//             'state_name' => $branches->first()->state_name,
//             'grouped_data' => $groupedData->map(function ($groupItems, $groupKey) use ($stateForms, $pdfMapped, $stateId, $stateName) {
//                 return [
//                     'group_key' => $groupKey,
//                     'records' => $groupItems->groupBy('branch_entity_id')->map(function ($branchData) use ($stateForms, $pdfMapped, $groupKey, $stateId, $stateName) {
//                         return $branchData->map(function ($payRecord) use ($stateForms, $pdfMapped, $groupKey, $stateId, $stateName) {
//                             $matchingFormNames = $stateForms->pluck('form_name')->toArray();
//                             $formNamesWithCompany = array_map(fn($f) => str_replace('Granary', $payRecord->company_name, $f), $matchingFormNames);

//                             $registeredUrl = null;

//                             if (is_null($payRecord->insert_record_date) && is_null($payRecord->update_record_date)) {
//                                 $key = $stateId . '-' . $payRecord->branch_entity_id . '-' . \Carbon\Carbon::parse($payRecord->monthly_start_date)->format('Y');

//                                 if ($stateName == 'tamil nadu') {
//                                     $month = (int)\Carbon\Carbon::parse($payRecord->monthly_start_date)->format('m');
//                                     $registeredUrl = ($month <= 6) 
//                                         ? ($pdfMapped[$key]['jan-jun'] ?? null) 
//                                         : ($pdfMapped[$key]['jul-dec'] ?? null);
//                                 } else {
//                                     $registeredUrl = $pdfMapped[$key]['full'] ?? null;
//                                 }
//                             }

//                             return [
//                                 'branch_entity_id' => $payRecord->branch_entity_id,
//                                 'branch_name' => $payRecord->branch_name,
//                                 'company_name' => $payRecord->company_name,
//                                 'branch_code' => $payRecord->branch_prefix,
//                                 'state_id' => $payRecord->state_id,
//                                 'state_name' => $payRecord->state_name,
//                                 'monthly_start_date' => $payRecord->monthly_start_date,
//                                 'form_name' => implode(', ', $formNamesWithCompany),
//                                 'registered_url' => $registeredUrl ? ltrim(parse_url($registeredUrl, PHP_URL_PATH), '/') : null,
//                             ];
//                         });
//                     }),
//                 ];
//             }),
//         ];
//     });

//     return view('admin-main-view', $data);
// }



        public function lwflist(Request $request)
        {
            $data['page'] = "FormBLWF.lwf_monthly_pdf_list";
            $branch = $request->query('branch', null);

            $data['StatesData'] = $this->CompanyHierarchyController->getStateWiseCompanyHierarchy();
            $data['companies'] = $this->CompanyHierarchyController->getCompanyHierarchy();

            $payRecords = $this->getPayRegisterData($branch);

            // Example: Call year-wise grouping
            $data['lwfwages_yearwise'] = $this->groupPayRegisterYearWise($payRecords);


            // Example: Call month-wise grouping
            $data['lwfwages_monthwise'] = $this->groupPayRegisterMonthWise($payRecords);

            
            return view('admin-main-view', $data);
        }




protected function getPayRegisterData($branch = null)
{
    $query = PayRegister::join('emp_company_table', 'emp_company_table.emp_comapny_job_id', '=', 'pay_register.employee_id')
        ->join('company_branch', 'company_branch.branch_entity_id', '=', 'pay_register.branch_entity_id')
        ->join('company', 'company.company_id', '=', 'company_branch.company_id')
        ->join('states', 'company_branch.branch_state_id', '=', 'states.id')
        ->where('pay_register.is_active', 1)
        ->select(
            'pay_register.*',
            'pay_register.branch_entity_id',
            'pay_register.monthly_start_date',
            'company.company_name',
            'company_branch.branch_name',
            'company_branch.branch_prefix',
            'states.id as state_id',
            'states.state_name'
        )
        ->groupBy('pay_register.monthly_start_date', 'pay_register.branch_entity_id');

    if ($branch) {
        $query->where('pay_register.branch_entity_id', $branch);
    }

    return $query->get();

}



protected function groupPayRegisterYearWise($payRecords)
{
    // Filter only Tamil Nadu records
    $tnRecords = $payRecords->filter(fn($r) => strtolower($r->state_name) === 'tamil nadu');

    // Collect unique state and branch IDs
    $stateIds = $tnRecords->pluck('state_id')->unique()->toArray();
    $branchIds = $tnRecords->pluck('branch_entity_id')->unique()->toArray();

    // Fetch PDF registrations that are active and have at least one date
    $pdfRegistrations = DB::table('pdf_registrations')
        ->whereIn('state_id', $stateIds)
        ->whereIn('branch_id', $branchIds)
        ->whereIn('formtype', ['lwfform_jan-jun', 'lwfform_jul-dec'])
        ->where('is_active', 1)
        ->get();

    // Fetch form names for LW forms
    $stateWiseForms = StateWiseAllForms::whereIn('state_id', $stateIds)
        ->where('form_prefix', 'LIKE', '%LW%')
        ->select('state_id', 'form_prefix', 'form_name')
        ->get()
        ->groupBy('state_id');

    // Map PDF URLs by branch + year + half
    $pdfMapped = [];
    foreach ($pdfRegistrations as $pdf) {
        $branchId = $pdf->branch_id;
        $stateId = $pdf->state_id;
        $formType = $pdf->formtype;
        $formDate = $pdf->formdate;

        [$year, $month, $day] = explode('-', $formDate);
        if ($month === '00') {
            $month = $formType === 'lwfform_jan-jun' ? '01' : '07';
        }

        $key = $stateId . '-' . $branchId . '-' . $year;

        if (!isset($pdfMapped[$key])) $pdfMapped[$key] = [];

        if ($formType === 'lwfform_jan-jun' && is_null($pdf->update_record_date) && is_null($pdf->insert_record_date)) {
            $pdfMapped[$key]['jan-jun'] = $pdf->registered_url;
        }

        if ($formType === 'lwfform_jul-dec' && is_null($pdf->update_record_date) && is_null($pdf->insert_record_date)) {
            $pdfMapped[$key]['jul-dec'] = $pdf->registered_url;
        }
    }

    // Group records by state and then by year
    $grouped = $tnRecords->groupBy('state_id')->map(function ($branches, $stateId) use ($pdfMapped, $stateWiseForms) {
        $groupedData = $branches->groupBy(fn($r) => $r->monthly_start_date ? \Carbon\Carbon::parse($r->monthly_start_date)->format('Y') : 'unknown')
            ->map(function ($branchRecords, $year) use ($stateId, $pdfMapped, $stateWiseForms) {

                // Map PDF URLs for each branch
                $branchPdfUrls = [];
                foreach ($branchRecords as $record) {
                    $key = $stateId . '-' . $record->branch_entity_id . '-' . $year;
                    $branchPdfUrls[$record->branch_entity_id] = [
                        'jan-jun' => $pdfMapped[$key]['jan-jun'] ?? null,
                        'jul-dec' => $pdfMapped[$key]['jul-dec'] ?? null,
                    ];
                }

                return $branchRecords->map(function ($payRecord) use ($branchPdfUrls, $stateWiseForms, $stateId) {
                    $urls = $branchPdfUrls[$payRecord->branch_entity_id] ?? ['jan-jun' => null, 'jul-dec' => null];

                    // Get the form name for this state
                    $formsForState = $stateWiseForms[$stateId] ?? collect();
                    $lwFormName = $formsForState->first()->form_name ?? null;

                    return [
                        'branch_entity_id' => $payRecord->branch_entity_id,
                        'branch_name' => $payRecord->branch_name,
                        'company_name' => $payRecord->company_name,
                        'branch_code' => $payRecord->branch_prefix ?? null,
                        'monthly_start_date' => $payRecord->monthly_start_date,
                        'form_name' => $lwFormName,
                        'pdf_jan_jun' => $urls['jan-jun'] ?? null,
                        'pdf_jul_dec' => $urls['jul-dec'] ?? null,
                    ];
                });
            });

        return [
            'state_id' => $stateId,
            'state_name' => $branches->first()->state_name,
            'grouped_data' => $groupedData,
        ];
    });

    return $grouped;
}

protected function groupPayRegisterMonthWise($payRecords)
{
    // Filter only Karnataka records
    $karnatakaRecords = $payRecords->filter(fn($r) => strtolower($r->state_name) === 'karnataka');

    // Collect unique state and branch IDs
    $stateIds = $karnatakaRecords->pluck('state_id')->unique()->toArray();
    $branchIds = $karnatakaRecords->pluck('branch_entity_id')->unique()->toArray();

    // Fetch PDF registrations that are active
    $pdfRegistrations = DB::table('pdf_registrations')
        ->whereIn('state_id', $stateIds)
        ->whereIn('branch_id', $branchIds)
        ->whereIn('formtype', ['lwfform'])
        ->where('is_active', 1)
        ->get();

    // Fetch form names for LW forms
    $stateWiseForms = StateWiseAllForms::whereIn('state_id', $stateIds)
        ->where('form_prefix', 'LIKE', '%LW%')
        ->select('state_id', 'form_prefix', 'form_name')
        ->get()
        ->groupBy('state_id');

    // Map PDF URLs by branch + year-month
    $pdfMapped = [];
    foreach ($pdfRegistrations as $pdf) {
        $branchId = $pdf->branch_id;
        $stateId = $pdf->state_id;
        $formDate = $pdf->formdate;

        [$year, $month, $day] = explode('-', $formDate);

        // Only map PDF if both update_record_date and insert_record_date are null
        if (is_null($pdf->update_record_date) && is_null($pdf->insert_record_date)) {
            $key = $stateId . '-' . $branchId . '-' . $year . '-' . $month;
            $pdfMapped[$key] = $pdf->registered_url;
        }
    }

    // Group records by state and then by year-month
    $grouped = $karnatakaRecords->groupBy('state_id')->map(function ($branches, $stateId) use ($pdfMapped, $stateWiseForms) {
        $groupedData = $branches->groupBy(fn($r) => \Carbon\Carbon::parse($r->monthly_start_date)->format('Y-m'))
            ->map(function ($monthRecords, $yearMonth) use ($stateId, $pdfMapped, $stateWiseForms) {
                return $monthRecords->map(function ($payRecord) use ($yearMonth, $stateId, $pdfMapped, $stateWiseForms) {
                    [$year, $month] = explode('-', $yearMonth);
                    $key = $stateId . '-' . $payRecord->branch_entity_id . '-' . $year . '-' . $month;

                    $formsForState = $stateWiseForms[$stateId] ?? collect();
                    $lwFormName = $formsForState->first()->form_name ?? null;

                    return [
                        'branch_entity_id' => $payRecord->branch_entity_id,
                        'branch_name' => $payRecord->branch_name,
                        'company_name' => $payRecord->company_name,
                        'branch_code' => $payRecord->branch_prefix,
                        'monthly_start_date' => $payRecord->monthly_start_date,
                        'form_name' => $lwFormName,
                       
                        'pdf_url' => $pdfMapped[$key] ?? null,
                    ];
                });
            });

        return [
            'state_id' => $stateId,
            'state_name' => $branches->first()->state_name,
            'grouped_data' => $groupedData,
        ];
    });

    return $grouped;
}

    public function generatelwfpdf ($branchId, $year, $month,$prefix,$state_id)
    {

        // Ensure $state_id is valid before proceeding
        if (!$state_id) {
            return back()->withErrors(['error' => 'State ID not found for the given branch.']);
        }

        // Fetch LWF form data
        $detailsData = $this->lwfFormData($branchId, $year, $month, $state_id); // Use $branchId instead of $branch_entity_id
        // Validate if data exists
        if ($detailsData->isEmpty()) {
            $detailsData = DB::table('company_branch as cb')
            ->join('company_entity as ce', 'cb.company_entity_id', '=', 'ce.company_entity_id')
            ->join('company as c', 'ce.company_id', '=', 'c.company_id')
            ->join('states as s', 'c.state_id', '=', 's.id')
            ->where('cb.branch_entity_id', $branchId) // Replace with actual variable
            ->where('s.id', $State)          // Replace with actual variable
            ->select(
                'c.company_name',
                 'cb.branch_name',
                    'cb.branch_address',
                'cb.location_code',
                's.state_name',
                'cb.reg_no'
            )
            ->get();


        }


        // Fetch the active form details
        $stwa = StateWiseAllForms::where('state_id', $state_id)
            ->where('form_prefix', $prefix)
            ->where('is_active', 1)
            ->first();

        if (!$stwa) {
            return back()->withErrors(['error' => 'No active forms found for this state.']);
        }

        // Construct view name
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
        $pdf = PDF::loadView($data['page'], $data)->setPaper('a4', 'landscape');

        // Return PDF as a stream
        return $pdf->stream('lwf-report.pdf');
    }




                public function Processdfgeneratelwfmonthly(Request $request)
            {
                $branchId = $request->branch_entity_id;
                $state_id = $request->state_id;
                $start_date = $request->start_date;

                // Validate inputs
                if (!$branchId || !$state_id || !$start_date) {
                    return back()->withErrors(['error' => 'Branch, State, or Start Date missing.']);
                }

                $lwfdate = Carbon::parse($start_date);
                $year  = $lwfdate->year;
                $month = $lwfdate->format('m');  // "08"
                $yearMonth = $lwfdate->format('Y-m');

                // Fetch LWF form data
                $detailsData = $this->lwfFormData($branchId, $year, $month, $state_id);

                // If no data found, fallback to basic branch/company info
                if ($detailsData->isEmpty()) {
                    $detailsData = DB::table('company_branch as cb')
                        ->join('company_entity as ce', 'cb.company_entity_id', '=', 'ce.company_entity_id')
                        ->join('company as c', 'ce.company_id', '=', 'c.company_id')
                        ->join('states as s', 'c.state_id', '=', 's.id')
                        ->where('cb.branch_entity_id', $branchId)
                        ->where('s.id', $state_id)
                        ->select(
                            'c.company_name',
                            'cb.branch_name',
                            'cb.branch_address',
                            'cb.location_code',
                            's.state_name',
                            'cb.reg_no'
                        )
                        ->get();
                }

                // Get active template
                $form = $this->getFirstActiveAttendanceForm($state_id, "LW");

                if (!$form) {
                    return back()->withErrors(['error' => 'No active forms found for this state.']);
                }

                $pdfViewName = "{$form->directory_name}.{$form->html_form_name}";

                if (!empty($pdfViewName)) {
                    $data = ['details' => $detailsData];

                    $pdfContent = PDF::loadView($pdfViewName, $data)
                        ->setPaper('a4', 'landscape')
                        ->output();

                    $filename   = "lwf_{$branchId}_{$year}_{$month}.pdf";
                    $folderPath = "state_{$state_id}/entity_{$branchId}/lwfform/";

                    // Upload to S3
                    $uploadedFiles = $this->S3FileUploadController->uploadRawFile([
                        [
                            'content'       => $pdfContent,
                            'foldername'    => $folderPath,
                            'fileName'      => $filename,
                            'document_type' => 'lwfform',
                        ]
                    ], 'lwfform', $branchId);

                    if (empty($uploadedFiles[0]['url'])) {
                        return back()->withErrors(['error' => 'PDF upload to S3 failed.']);
                    }

                    $pdfUrl  = $uploadedFiles[0]['url'];
                    $pdfPath = ltrim(parse_url($pdfUrl, PHP_URL_PATH), '/');

                    // DB Insert/Update
                    $formType = 'lwfform';
                    $fromdate = "{$year}-{$month}-00"; // safer date

                    $registrationData = [
                        'branch_id'          => $branchId,
                        'formtype'           => $formType,
                        'registered_url'     => $pdfPath,
                        'state_id'           => $state_id,
                        'formdate'           => $fromdate,
                        'is_active'          => 1,
                        'updated_at'         => now(),
                        'update_record_date' => null,
                        'insert_record_date' => null
                    ];

                    $existingPdf = DB::table('pdf_registrations')
                        ->where('branch_id', $branchId)
                        ->where('formtype', $formType)
                        ->whereDate('formdate', $fromdate)
                        ->first();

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
                    'status'  => true,
                    'message' => 'LWF PDF generated successfully.',
                ];
            }









    public function generateMultipulePdf($branchId, $year, $month, $prefix, $state_id)
    {
        // Step 1: Fetch active form details
        $stwa = StateWiseAllForms::where('state_id', $state_id)
            ->where('form_prefix', $prefix)
            ->where('is_active', 1)
            ->first();

        if (!$stwa) {
            return back()->withErrors(['error' => 'No active forms found for this state.']);
        }

        $form_name = $stwa->html_form_name;
        $directory_name = $stwa->directory_name;
        $pdfViewName = "{$directory_name}.{$form_name}";

        if (!view()->exists($pdfViewName)) {
            return back()->withErrors(['error' => "The view '{$pdfViewName}' does not exist."]);
        }
        // Step 2: Get data for PDF
        $reportData = $this->generatelwfpdftn($branchId, $year, $month, $state_id);

        // Step 3: Prepare data for PDF view
        $data = [
            'common_info' => $reportData['commonInfo'],
            'month_data' => $reportData['monthData'],
            'page' => $pdfViewName,
            'is_pdf' => true,
        ];

        // Step 4: Generate and return PDF
        $pdf = PDF::loadView($pdfViewName, $data)->setPaper('a4', 'landscape');
        return $pdf->stream('lwf-report.pdf');
    }




                    public function Processdfgeneratelwfmonthlytn(Request $request)
                {
                    $branchId   = $request->branch_entity_id;
                    $state_id   = $request->state_id;
                    $start_date = $request->start_date; // typically year like 2025
                    $month_name = $request->month_name; // jan-june or july-dec

                    // Parse year and month for PDF filename and DB storage
                    try {
                        $lwfdate = Carbon::parse($start_date . '-01'); // convert year to a date
                        $year  = $lwfdate->year;
                        $month = $lwfdate->format('m');  // "01" as default month
                        $yearMonth = $lwfdate->format('Y-m');
                    } catch (\Exception $e) {
                        return back()->withErrors(['error' => 'Invalid start date provided.']);
                    }

                    // Step 1: Fetch report data for Tamil Nadu PDF
                    $reportData = $this->generatelwfpdftn($branchId, $year, $month_name, $state_id);

                    // Step 2: Get active template
                    $form = $this->getFirstActiveAttendanceForm($state_id, "LW");

                    if (!$form) {
                        return back()->withErrors(['error' => 'No active forms found for this state.']);
                    }

                    $pdfViewName = "{$form->directory_name}.{$form->html_form_name}";

                    // Step 3: Prepare data for PDF view
                    $data = [
                        'common_info' => $reportData['commonInfo'] ?? [],
                        'month_data'  => $reportData['monthData'] ?? [],
                    ];

                    // Step 4: Generate PDF content
                    $pdfContent = PDF::loadView($pdfViewName, $data)
                        ->setPaper('a4', 'landscape')
                        ->output();

                    $filename   = "lwf_{$branchId}_{$year}_{$month_name}.pdf";
                    $folderPath = "state_{$state_id}/entity_{$branchId}/lwfform/{$month_name}/";

                    // Step 5: Upload to S3
                    $uploadedFiles = $this->S3FileUploadController->uploadRawFile([
                        [
                            'content'       => $pdfContent,
                            'foldername'    => $folderPath,
                            'fileName'      => $filename,
                            'document_type' => "lwfform_{$month_name}",
                        ]
                    ], "lwfform_{$month_name}", $branchId);

                    if (empty($uploadedFiles[0]['url'])) {
                        return back()->withErrors(['error' => 'PDF upload to S3 failed.']);
                    }

                    $pdfUrl  = $uploadedFiles[0]['url'];
                    $pdfPath = ltrim(parse_url($pdfUrl, PHP_URL_PATH), '/');

                    // Step 6: Insert/Update PDF registration in DB
                    $formType = "lwfform_{$month_name}";
                    $fromdate = "{$year}-00-00"; // using 00 as placeholder for day

                    $registrationData = [
                        'branch_id'          => $branchId,
                        'formtype'           => $formType,
                        'registered_url'     => $pdfPath,
                        'state_id'           => $state_id,
                        'formdate'           => $fromdate,
                        'is_active'          => 1,
                        'updated_at'         => now(),
                        'update_record_date' => null,
                        'insert_record_date' => null
                    ];

                    $existingPdf = DB::table('pdf_registrations')
                        ->where('branch_id', $branchId)
                        ->where('formtype', $formType)
                        ->whereDate('formdate', $fromdate)
                        ->first();

                    if ($existingPdf) {
                        DB::table('pdf_registrations')
                            ->where('pdf_registration_id', $existingPdf->pdf_registration_id)
                            ->update($registrationData);
                    } else {
                        $registrationData['created_at'] = now();
                        DB::table('pdf_registrations')->insert($registrationData);
                    }

                    // Step 7: Return success response
                    return [
                        'status'  => true,
                        'message' => "LWF {$month_name} PDF generated successfully.",
                    ];
                }

        public function generatelwfpdftn($branchId, $year, $month, $state_id)
        {
            $payRegisterDetails = PayRegister::join('emp_company_table', 'emp_company_table.emp_comapny_job_id', '=', 'pay_register.employee_id')
                ->join('sub_pay_reg as spr', 'spr.pay_reg_id', '=', 'pay_register.pay_reg_id')
                ->join('employee_personal_details', 'employee_personal_details.emp_per_id', '=', 'emp_company_table.employee_personal_id')
                ->join('company', 'company.company_id', '=', 'emp_company_table.company_id')
                ->join('company_branch', 'company_branch.branch_entity_id', '=', 'emp_company_table.company_branch_id')
                ->join('emp_jobs_dept_detail as ej', 'emp_company_table.employee_personal_id', '=', 'ej.employee_personal_id')
                ->leftJoin('states', 'company_branch.branch_state_id', '=', 'states.id')
                ->leftJoin('designation', 'designation.designation_id', '=', 'ej.designation')
                ->where('pay_register.branch_entity_id', $branchId)
                ->where('emp_company_table.is_active', 1)
                ->whereYear('pay_register.monthly_start_date', $year)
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
                    'company_branch.branch_name',
                    'company_branch.branch_address',
                    'company_branch.emp_name',
                    'pay_register.monthly_start_date',
                    'designation.designation_name',
                    'emp_company_table.employee_id'
                )
                ->groupBy('emp_company_table.employee_id', 'spr.id')
                ->get();

            $groupedByMonth = $payRegisterDetails->groupBy(function ($item) {
                return strtolower(Carbon::parse($item->monthly_start_date)->format('M'));
            });

            $janToJunKeys = ['jan', 'feb', 'mar', 'apr', 'may', 'jun'];
            $julToDecKeys = ['jul', 'aug', 'sep', 'oct', 'nov', 'dec'];

            $calculateTotals = function ($monthRecords) {
                return [
                    'total_gross' => $monthRecords->sum('EARNED_WAGES_TOTAL'),
                    'total_fines' => $monthRecords->sum('FINES'),
                    'total_deduction' => $monthRecords->sum('DEDUCTIONS_TOTAL'),
                    'next_wages' => $monthRecords->sum('NET_PAYABLE'),
                    'balance_Due' => $monthRecords->sum('WAGE_DUE'),
                    'unique_employee_count' => $monthRecords->unique('employee_id')->count(),
                ];
            };

            $monthData = collect();

            if ($month === 'jan-june') {
                foreach ($janToJunKeys as $monthKey) {
                    $monthData[$monthKey] = $calculateTotals($groupedByMonth->get($monthKey, collect()));
                }
            } elseif ($month === 'july-dec') {
                foreach ($julToDecKeys as $monthKey) {
                    $monthData[$monthKey] = $calculateTotals($groupedByMonth->get($monthKey, collect()));
                }
            } else {
                $monthKey = strtolower($month);
                $monthData[$monthKey] = $calculateTotals($groupedByMonth->get($monthKey, collect()));
            }

            $firstRecord = $payRegisterDetails->first();

            $commonInfo = [
                'company_name'     => $firstRecord->company_name ?? '',
                'location_code'    => $firstRecord->location_code ?? '',
                'branch_name'      => $firstRecord->branch_name ?? '',
                'branch_address'   => $firstRecord->branch_address ?? '',
                'state_name'       => $firstRecord->state_name ?? '',
                'branch_manager'   => $firstRecord->emp_name ?? '',
                'year'             => $year,
            ];

            return [
                'commonInfo' => $commonInfo,
                'monthData' => $monthData,
            ];
        }





            private function StateWisecheckDataExists($branchSelect, $year, $month)
            {
                // Common query parameters for Attendance Register
                $attendanceRegister = AttendanceRegister::join('company_branch', 'monthly_attendance_records.branch_entity_id', '=', 'company_branch.branch_entity_id')
                    ->where('monthly_attendance_records.branch_entity_id', $branchSelect)
                    ->where('monthly_attendance_records.is_active', 1)
                    ->whereYear('monthly_attendance_records.monthly_start_date', $year)
                    ->whereMonth('monthly_attendance_records.monthly_start_date', $month)
                    ->select(
                        'monthly_attendance_records.monthly_start_date',
                        'monthly_attendance_records.monthly_end_date',
                        'monthly_attendance_records.branch_entity_id',
                        'company_branch.branch_name' // Joining company_branch to fetch branch_name
                    )
                    ->groupBy('company_branch.branch_name', 'monthly_attendance_records.monthly_start_date', 'monthly_attendance_records.monthly_end_date', 'monthly_attendance_records.branch_entity_id')
                    ->get();

                // Common query parameters for Pay Register
                $payRegister = PayRegister::join('company_branch', 'pay_register.branch_entity_id', '=', 'company_branch.branch_entity_id')
                    ->where('pay_register.branch_entity_id', $branchSelect)
                    ->where('pay_register.is_active', 1)
                    ->whereYear('pay_register.monthly_start_date', $year)
                    ->whereMonth('pay_register.monthly_start_date', $month)
                    ->select(
                        'pay_register.monthly_start_date',
                        'pay_register.monthly_end_date',
                        'pay_register.branch_entity_id',
                        'company_branch.branch_name'
                    )
                    ->groupBy('company_branch.branch_name', 'pay_register.monthly_start_date', 'pay_register.monthly_end_date', 'pay_register.branch_entity_id')
                    ->get();

                // Suspension Register
                $suspensionRegister = SuspensionModel::join('company_branch', 'suspension.branch_entity_id', '=', 'company_branch.branch_entity_id')
                    ->where('suspension.branch_entity_id', $branchSelect)
                    ->where('suspension.is_active', 1)
                    ->whereYear('suspension.date_of_suspension', $year)
                    ->whereMonth('suspension.date_of_suspension', $month)
                    ->select('suspension.date_of_suspension', 'suspension.branch_entity_id', 'company_branch.branch_name') // Joining company_branch to fetch branch_name
                    ->get();

                // Child Labour Register
                $childLabourRegister = ChildLabour::join('company_branch', 'child_labour.branch_entity_id', '=', 'company_branch.branch_entity_id')
                    ->where('child_labour.branch_entity_id', $branchSelect)
                    ->where('child_labour.is_active', 1)
                    ->whereYear('child_labour.month_year', $year)
                    ->whereMonth('child_labour.month_year', $month)
                    ->select('child_labour.month_year', 'child_labour.branch_entity_id', 'company_branch.branch_name') // Joining company_branch to fetch branch_name
                    ->get();

                // Advance Amount Register
                $advanceAmountRegister = AdvanceAmountModel::join('company_branch', 'advance_amount.branch_entity_id', '=', 'company_branch.branch_entity_id')
                    ->where('advance_amount.branch_entity_id', $branchSelect)
                    ->where('advance_amount.is_active', 1)
                    ->whereYear('advance_amount.month', $year)
                    ->whereMonth('advance_amount.month', $month)
                    ->select('advance_amount.month', 'advance_amount.branch_entity_id', 'company_branch.branch_name') // Joining company_branch to fetch branch_name
                    ->get();

                // Maternity Benefit Register
                $maternityRegister = Maternity_Benefit::join('company_branch', 'maternity_benefit.branch_entity_id', '=', 'company_branch.branch_entity_id')
                    ->where('maternity_benefit.branch_entity_id', $branchSelect)
                    ->where('maternity_benefit.is_active', 1)
                    ->whereYear('maternity_benefit.maternity_start_date', $year)
                    ->whereMonth('maternity_benefit.maternity_start_date', $month)
                    ->select('maternity_benefit.maternity_start_date', 'maternity_benefit.branch_entity_id', 'company_branch.branch_name') // Joining company_branch to fetch branch_name
                    ->get();

                // Return the fetched data as an array
                return [
                    'attendanceRegister' => $attendanceRegister->isEmpty() ? null : $attendanceRegister,
                    'payRegister' => $payRegister->isEmpty() ? null : $payRegister,
                    'suspensionRegister' => $suspensionRegister->isEmpty() ? null : $suspensionRegister,
                    'childLabourRegister' => $childLabourRegister->isEmpty() ? null : $childLabourRegister,
                    'advanceAmountRegister' => $advanceAmountRegister->isEmpty() ? null : $advanceAmountRegister,
                    'maternityRegister' => $maternityRegister->isEmpty() ? null : $maternityRegister,
                ];
            }



                public function generateformUpdf($prefix, $branchId, $year, $State)
                {

                $collectedData = $this->formUData($State, $branchId, $year);

                    $holidayCount = DB::table('company_holidays_list')
                        ->join('master_holidays', 'master_holidays.holiday_id', '=', 'company_holidays_list.holiday_id')
                        ->where('company_holidays_list.branch_id', $branchId)
                        ->where('company_holidays_list.is_active', 1)
                        ->whereYear('master_holidays.date', $year)
                        ->count();

                    $totalHolidays = $holidayCount;
                    $isLeapYear = Carbon::createFromDate($year, 1, 1)->isLeapYear();
                    $totalDays = $isLeapYear ? 366 : 365;


                    $totalSundays = 0;
                    $totalSaturdays = 0;
                    $sundays = [];
                    $saturdays = [];

                    for ($month = 1; $month <= 12; $month++) {
                        $daysInMonth = cal_days_in_month(CAL_GREGORIAN, $month, $year);

                        for ($day = 1; $day <= $daysInMonth; $day++) {
                            $date = Carbon::createFromDate($year, $month, $day);
                            $dayName = $date->format('l');

                            if ($dayName == 'Sunday') {
                                $totalSundays++;
                                $sundays[] = $date->format('Y-m-d');
                            } elseif ($dayName == 'Saturday') {
                                $totalSaturdays++;
                                $saturdays[] = $date->format('Y-m-d');
                            }
                        }
                    }

                    // Fetch all holiday dates for the given branch and year
                    $holidayDates = DB::table('company_holidays_list')
                        ->join('master_holidays', 'master_holidays.holiday_id', '=', 'company_holidays_list.holiday_id')
                        ->where('company_holidays_list.branch_id', $branchId)
                        ->where('company_holidays_list.is_active', 1)
                        ->whereYear('master_holidays.date', $year)
                        ->pluck('master_holidays.date')
                        ->map(fn($date) => Carbon::parse($date)->toDateString())
                        ->toArray();

                    // Calculate working days (excluding weekends and holidays)
                    $workingDays = [];
                    for ($dayNumber = 0; $dayNumber < $totalDays; $dayNumber++) {
                        $date = Carbon::createFromDate($year, 1, 1)->addDays($dayNumber);

                        if (!in_array($date->toDateString(), $holidayDates) && !$date->isWeekend()) {
                            $workingDays[] = $date->format('Y-m-d');
                        }
                    }

                    $totalWorkingDays = count($workingDays);
                    $totalNonWorkingDays = $totalDays - $totalWorkingDays;

                    // Initialize counters for total absences for the year
                    $totalMaleAbsencesYear = 0;
                    $totalFemaleAbsencesYear = 0;

                    $total_male_ot = 0;
                    $total_female_ot = 0;

                    // Merging Payroll and Attendance Data
                    $mergedData = [];

                    foreach ($collectedData['payrollData'] as $month => $monthData) {
                        foreach ($monthData as $day => $payroll) {
                            $attendance = $collectedData['attendanceData'][$month][$day] ?? null;

                            // If attendance data exists, track male and female absences separately
                            if ($attendance) {
                                // Add male and female absences for the current day to the yearly total
                                $totalMaleAbsencesYear += $attendance['totalMaleAbsences'] ?? 0;
                                $totalFemaleAbsencesYear += $attendance['totalFemaleAbsences'] ?? 0;
                                $total_male_ot += $attendance['total_male_ot'] ?? 0;
                                $total_female_ot += $attendance['total_female_ot'] ?? 0;
                            }

                            $maternityBenefitmGSSum = $collectedData['maternityBenefitmGSSum'][$month] ?? 0;

                            // Merging payroll and attendance data for each day
                            $mergedData[$month][$day] = [
                                'total_male_count' => $payroll['total_male_count'] ?? 0,
                                'total_female_count' => $payroll['total_female_count'] ?? 0,
                                'total_male_earned_wages' => $payroll['total_male_earned_wages'] ?? 0,
                                'total_female_earned_wages' => $payroll['total_female_earned_wages'] ?? 0,
                                'total_attendance_male' => $attendance['total_male_count'] ?? 0,
                                'total_attendance_female' => $attendance['total_female_count'] ?? 0,
                                'total_attendance_records' => $attendance['total_records'] ?? 0,
                                'total_payroll_records' => $payroll['total_records'] ?? 0,
                                'maternity_sum' => $maternityBenefitmGSSum,
                                'details' => $payroll['details'] ?? collect(),
                                'main_attendance_male' => $attendance['main_male_attendance'] ?? 0,
                                'main_attendance_female' => $attendance['main_female_attendance'] ?? 0,


                            ];
                        }
                    }

                    // Ensure Attendance records not in Payroll are included
                    foreach ($collectedData['attendanceData'] as $month => $monthData) {
                        foreach ($monthData as $day => $attendance) {
                            // If attendance is not in merged data, add it
                            if (!isset($mergedData[$month][$day])) {
                                $mergedData[$month][$day] = [
                                    'total_male_count' => 0,
                                    'total_female_count' => 0,
                                    'total_male_earned_wages' => 0,
                                    'total_female_earned_wages' => 0,
                                    'total_attendance_male' => $attendance['total_male_count'] ?? 0,
                                    'total_attendance_female' => $attendance['total_female_count'] ?? 0,
                                    'total_attendance_records' => $attendance['total_records'] ?? 0,
                                    'total_payroll_records' => 0,
                                    'maternity_sum' => 0,
                                    'details' => $attendance['details'] ?? collect(),
                                    'main_attendance_male' => $attendance['main_male_attendance'] ?? 0,
                                    'main_attendance_female' => $attendance['main_female_attendance'] ?? 0,
                                ];

                                // Add to total absences
                                $totalMaleAbsencesYear += $attendance['totalMaleAbsences'] ?? 0;
                                $totalFemaleAbsencesYear += $attendance['totalFemaleAbsences'] ?? 0;

                                // Add to total absences
                                $total_male_ot += $attendance['total_male_ot'] ?? 0;
                                $total_female_ot += $attendance['total_female_ot'] ?? 0;
                            }
                        }
                    }
                    $finalDeductions =$collectedData['finalDeductions'] ;
                    $contractorLabourData =$collectedData['contractorLabourData'] ;
                    $finalSuspendedandCompensationData =$collectedData['finalSuspendedandCompensationData'] ;
                    $payrollDataonlyforearned =$collectedData['payrollDataonlyforearned'] ;
                    $womenworkers160daysAfter =$collectedData['womenworkers160daysAfter'] ;
                    $dischargedDismissedWomenWorkersCount =$collectedData['dischargedDismissedWomenWorkersCount'] ;
                    $AdditionalLeaveANDMaternitybenefitpaid =$collectedData['AdditionalLeaveANDMaternitybenefitpaid'] ;
                    $Establishmentdetails =$collectedData['Establishmentdetails'] ;

                    $data = [
                        'Establishmentdetails' =>$Establishmentdetails,
                        'AdditionalLeaveANDMaternitybenefitpaid' =>$AdditionalLeaveANDMaternitybenefitpaid,
                        'womenworkers160daysAfter' =>$womenworkers160daysAfter,
                        'dischargedDismissedWomenWorkersCount'=>$dischargedDismissedWomenWorkersCount,
                        'payrollDataonlyforearned' =>$payrollDataonlyforearned,
                        'finalSuspendedandCompensationData' =>$finalSuspendedandCompensationData,
                        'finalDeductions' => $finalDeductions,
                        'contractorLabourData' => $contractorLabourData,
                        'mergedData' => $mergedData,
                        'year' => $year,
                        'totalMaleAbsencesYear' => $totalMaleAbsencesYear,
                        'totalFemaleAbsencesYear' => $totalFemaleAbsencesYear,
                        'total_male_ot' => $total_male_ot,
                        'total_female_ot' => $total_female_ot,
                        'totalDays' => $totalDays,
                        'totalSundays' => $totalSundays,
                        'totalSaturdays' => $totalSaturdays,
                        'totalWorkingDays' => $totalWorkingDays,
                        'totalHolidays' => $totalHolidays,
                        'page' => 'pdfFormate.pdfformU',
                        'is_pdf' => true,
                    ];

                   // dd($data);
                    // Generate the PDF
                    $pdf = PDF::loadView($data['page'], $data)->setPaper('a4', 'landscape');

                    return $pdf->stream('pdf-generation.pdf');
                }




                  public function Processdfgenerateformu(Request $request)
                    {
                        $branchId = $request->branch_entity_id;
                        $stateId  = $request->state_id;
                        $year     = $request->start_date; // This is actually the year

                        // ✅ Validate input
                        if (empty($branchId) || empty($stateId) || empty($year)) {
                            return back()->withErrors(['error' => 'Missing required input parameters.']);
                        }

                        // Collect payroll + attendance + other data
                        $collectedData = $this->formUData($stateId, $branchId, $year);

                        // Count holidays
                        $holidayCount = DB::table('company_holidays_list')
                            ->join('master_holidays', 'master_holidays.holiday_id', '=', 'company_holidays_list.holiday_id')
                            ->where('company_holidays_list.branch_id', $branchId)
                            ->where('company_holidays_list.is_active', 1)
                            ->whereYear('master_holidays.date', $year)
                            ->count();

                        $totalHolidays = $holidayCount;
                        $isLeapYear = Carbon::createFromDate($year, 1, 1)->isLeapYear();
                        $totalDays = $isLeapYear ? 366 : 365;

                        // Weekend counters
                        $totalSundays = 0;
                        $totalSaturdays = 0;
                        $sundays = [];
                        $saturdays = [];

                        for ($month = 1; $month <= 12; $month++) {
                            $daysInMonth = cal_days_in_month(CAL_GREGORIAN, $month, $year);
                            for ($day = 1; $day <= $daysInMonth; $day++) {
                                $date = Carbon::createFromDate($year, $month, $day);
                                $dayName = $date->format('l');
                                if ($dayName == 'Sunday') {
                                    $totalSundays++;
                                    $sundays[] = $date->format('Y-m-d');
                                } elseif ($dayName == 'Saturday') {
                                    $totalSaturdays++;
                                    $saturdays[] = $date->format('Y-m-d');
                                }
                            }
                        }

                        // Holiday dates
                        $holidayDates = DB::table('company_holidays_list')
                            ->join('master_holidays', 'master_holidays.holiday_id', '=', 'company_holidays_list.holiday_id')
                            ->where('company_holidays_list.branch_id', $branchId)
                            ->where('company_holidays_list.is_active', 1)
                            ->whereYear('master_holidays.date', $year)
                            ->pluck('master_holidays.date')
                            ->map(fn($date) => Carbon::parse($date)->toDateString())
                            ->toArray();

                        // Working days
                        $workingDays = [];
                        for ($dayNumber = 0; $dayNumber < $totalDays; $dayNumber++) {
                            $date = Carbon::createFromDate($year, 1, 1)->addDays($dayNumber);
                            if (!in_array($date->toDateString(), $holidayDates) && !$date->isWeekend()) {
                                $workingDays[] = $date->format('Y-m-d');
                            }
                        }

                        $totalWorkingDays = count($workingDays);
                        $totalNonWorkingDays = $totalDays - $totalWorkingDays;

                        // Init absence counters
                        $totalMaleAbsencesYear = 0;
                        $totalFemaleAbsencesYear = 0;
                        $total_male_ot = 0;
                        $total_female_ot = 0;

                        // Merge payroll + attendance
                        $mergedData = [];
                        foreach ($collectedData['payrollData'] as $month => $monthData) {
                            foreach ($monthData as $day => $payroll) {
                                $attendance = $collectedData['attendanceData'][$month][$day] ?? null;
                                if ($attendance) {
                                    $totalMaleAbsencesYear += $attendance['totalMaleAbsences'] ?? 0;
                                    $totalFemaleAbsencesYear += $attendance['totalFemaleAbsences'] ?? 0;
                                    $total_male_ot += $attendance['total_male_ot'] ?? 0;
                                    $total_female_ot += $attendance['total_female_ot'] ?? 0;
                                }
                                $maternityBenefitmGSSum = $collectedData['maternityBenefitmGSSum'][$month] ?? 0;

                                $mergedData[$month][$day] = [
                                    'total_male_count'          => $payroll['total_male_count'] ?? 0,
                                    'total_female_count'        => $payroll['total_female_count'] ?? 0,
                                    'total_male_earned_wages'   => $payroll['total_male_earned_wages'] ?? 0,
                                    'total_female_earned_wages' => $payroll['total_female_earned_wages'] ?? 0,
                                    'total_attendance_male'     => $attendance['total_male_count'] ?? 0,
                                    'total_attendance_female'   => $attendance['total_female_count'] ?? 0,
                                    'total_attendance_records'  => $attendance['total_records'] ?? 0,
                                    'total_payroll_records'     => $payroll['total_records'] ?? 0,
                                    'maternity_sum'             => $maternityBenefitmGSSum,
                                    'details'                   => $payroll['details'] ?? collect(),
                                    'main_attendance_male'      => $attendance['main_male_attendance'] ?? 0,
                                    'main_attendance_female'    => $attendance['main_female_attendance'] ?? 0,
                                ];
                            }
                        }

                        // Add extra attendance-only records
                        foreach ($collectedData['attendanceData'] as $month => $monthData) {
                            foreach ($monthData as $day => $attendance) {
                                if (!isset($mergedData[$month][$day])) {
                                    $mergedData[$month][$day] = [
                                        'total_male_count'          => 0,
                                        'total_female_count'        => 0,
                                        'total_male_earned_wages'   => 0,
                                        'total_female_earned_wages' => 0,
                                        'total_attendance_male'     => $attendance['total_male_count'] ?? 0,
                                        'total_attendance_female'   => $attendance['total_female_count'] ?? 0,
                                        'total_attendance_records'  => $attendance['total_records'] ?? 0,
                                        'total_payroll_records'     => 0,
                                        'maternity_sum'             => 0,
                                        'details'                   => $attendance['details'] ?? collect(),
                                        'main_attendance_male'      => $attendance['main_male_attendance'] ?? 0,
                                        'main_attendance_female'    => $attendance['main_female_attendance'] ?? 0,
                                    ];
                                    $totalMaleAbsencesYear += $attendance['totalMaleAbsences'] ?? 0;
                                    $totalFemaleAbsencesYear += $attendance['totalFemaleAbsences'] ?? 0;
                                    $total_male_ot += $attendance['total_male_ot'] ?? 0;
                                    $total_female_ot += $attendance['total_female_ot'] ?? 0;
                                }
                            }
                        }

                        // Build data for PDF
                        $data = [
                            'Establishmentdetails'             => $collectedData['Establishmentdetails'],
                            'AdditionalLeaveANDMaternitybenefitpaid' => $collectedData['AdditionalLeaveANDMaternitybenefitpaid'],
                            'womenworkers160daysAfter'         => $collectedData['womenworkers160daysAfter'],
                            'dischargedDismissedWomenWorkersCount' => $collectedData['dischargedDismissedWomenWorkersCount'],
                            'payrollDataonlyforearned'         => $collectedData['payrollDataonlyforearned'],
                            'finalSuspendedandCompensationData'=> $collectedData['finalSuspendedandCompensationData'],
                            'finalDeductions'                  => $collectedData['finalDeductions'],
                            'contractorLabourData'             => $collectedData['contractorLabourData'],
                            'mergedData'                       => $mergedData,
                            'year'                             => $year,
                            'totalMaleAbsencesYear'            => $totalMaleAbsencesYear,
                            'totalFemaleAbsencesYear'          => $totalFemaleAbsencesYear,
                            'total_male_ot'                    => $total_male_ot,
                            'total_female_ot'                  => $total_female_ot,
                            'totalDays'                        => $totalDays,
                            'totalSundays'                     => $totalSundays,
                            'totalSaturdays'                   => $totalSaturdays,
                            'totalWorkingDays'                 => $totalWorkingDays,
                            'totalHolidays'                    => $totalHolidays,
                            'page'                             => 'pdfFormate.pdfformU',
                            'is_pdf'                           => true,
                        ];

                        // Active form
                        $form = $this->getFirstActiveAttendanceForm($stateId, "FU");
                        if (!$form) {
                            return back()->withErrors(['error' => 'No active forms found for this state.']);
                        }

                        $pdfViewName = "{$form->directory_name}.{$form->html_form_name}";

                        // Generate PDF
                        $pdfContent = PDF::loadView($pdfViewName, $data)
                                        ->setPaper('a4', 'landscape')
                                        ->output();

                        $filename   = "formu_{$branchId}_{$year}.pdf";
                        $folderPath = "state_{$stateId}/entity_{$branchId}/formu/";

                        // Upload to S3
                        $uploadedFiles = $this->S3FileUploadController->uploadRawFile([[
                            'content'       => $pdfContent,
                            'foldername'    => $folderPath,
                            'fileName'      => $filename,
                            'document_type' => 'formu',
                        ]], 'WorkmenForm', $branchId);

                        if (empty($uploadedFiles[0]['url'])) {
                            return back()->withErrors(['error' => 'PDF upload to S3 failed.']);
                        }

                        $pdfPath = ltrim(parse_url($uploadedFiles[0]['url'], PHP_URL_PATH), '/');

                        // ✅ Store into DB
                        $fromDate = "{$year}-00-00"; // safer than YYYY-00-00
                        $registrationData = [
                            'branch_id'          => $branchId,
                            'formtype'           => 'formU',
                            'registered_url'     => $pdfPath,
                            'state_id'           => $stateId,
                            'formdate'           => $fromDate,
                            'is_active'          => 1,
                            'updated_at'         => null,
                            'update_record_date' => null,
                        ];

                        $existingPdf = DB::table('pdf_registrations')
                            ->where('branch_id', $branchId)
                            ->where('formtype', 'formU')
                            ->whereDate('formdate', $fromDate)
                            ->first();

                        if ($existingPdf) {
                            DB::table('pdf_registrations')
                                ->where('pdf_registration_id', $existingPdf->pdf_registration_id)
                                ->update($registrationData);
                        } else {
                            $registrationData['created_at'] = now();
                            DB::table('pdf_registrations')->insert($registrationData);
                        }

                        return [
                            'status'  => true,
                            'message' => ' Form-U PDF generated successfully.',
                        ];
                    }




                    
            public function Processdfgenerateformutn(Request $request)
            {
                $branchId = $request->branch_entity_id;
                $stateId  = $request->state_id;
                $year     = $request->start_date; // This is actually the year

                // ✅ Validate input
                if (empty($branchId) || empty($stateId) || empty($year)) {
                    return back()->withErrors(['error' => 'Missing required input parameters.']);
                }

                // Get TNFU data
                $FHEDCData = $this->getDetailsTNFU($branchId, $year, $stateId);

                // If empty, fallback to company details
                if ($FHEDCData->isEmpty()) {
                    $FHEDCData = DB::table('company_branch as cb')
                        ->join('company_entity as ce', 'cb.company_entity_id', '=', 'ce.company_entity_id')
                        ->join('company as c', 'ce.company_id', '=', 'c.company_id')
                        ->join('states as s', 'c.state_id', '=', 's.id')
                        ->where('cb.branch_entity_id', $branchId)
                        ->where('s.id', $stateId)
                        ->select(
                            'c.company_name',
                            'cb.branch_name',
                            'cb.branch_address',
                            'cb.location_code',
                            's.state_name',
                            'cb.reg_no'
                        )
                        ->get();
                }

                // ✅ Active form for FU
                $form = $this->getFirstActiveAttendanceForm($stateId, "FU");
                if (!$form) {
                    return back()->withErrors(['error' => 'No active forms found for this state.']);
                }

                $pdfViewName = "{$form->directory_name}.{$form->html_form_name}";

                // Prepare data for PDF
                $data = [
                    'page' => $pdfViewName,
                    'FHEDCData' => $FHEDCData->toArray(),
                    'is_pdf' => true,
                ];

                // Generate PDF
                $pdfContent = PDF::loadView($pdfViewName, $data)
                    ->setPaper('a2', 'landscape')
                    ->output();

                // ✅ Use tnfu specific file naming
                $filename   = "formu_tnfu_{$branchId}_{$year}.pdf";
                $folderPath = "state_{$stateId}/entity_{$branchId}/formu_tnfu/";

                // Upload to S3
                $uploadedFiles = $this->S3FileUploadController->uploadRawFile([[
                    'content'       => $pdfContent,
                    'foldername'    => $folderPath,
                    'fileName'      => $filename,
                    'document_type' => 'formu_tnfu',
                ]], 'WorkmenForm', $branchId);

                if (empty($uploadedFiles[0]['url'])) {
                    return back()->withErrors(['error' => 'PDF upload to S3 failed.']);
                }

                $pdfPath = ltrim(parse_url($uploadedFiles[0]['url'], PHP_URL_PATH), '/');

                // ✅ Store into DB
                $fromDate = "{$year}-00-00"; // safer than 00-00
                $registrationData = [
                    'branch_id'          => $branchId,
                    'formtype'           => 'formu_tnfu',   // distinguish from normal FU
                    'registered_url'     => $pdfPath,
                    'state_id'           => $stateId,
                    'formdate'           => $fromDate,
                    'is_active'          => 1,
                    'updated_at'         => null,
                    'update_record_date' => null,
                ];

                $existingPdf = DB::table('pdf_registrations')
                    ->where('branch_id', $branchId)
                    ->where('formtype', 'formU_TNFU')
                    ->whereDate('formdate', $fromDate)
                    ->first();

                if ($existingPdf) {
                    DB::table('pdf_registrations')
                        ->where('pdf_registration_id', $existingPdf->pdf_registration_id)
                        ->update($registrationData);
                } else {
                    $registrationData['created_at'] = now();
                    DB::table('pdf_registrations')->insert($registrationData);
                }

                return [
                    'status'  => true,
                    'message' => 'Form-U TNFU PDF generated successfully.',
                ];
            }


                

                public function generateforformTNFUDate($prefix, $branchId, $year, $State)
                {
                    $stwa = StateWiseAllForms::where('state_id', $State)
                        ->where('form_prefix', $prefix)
                        ->where('is_active', 1)
                        ->first();

                    if (!$stwa) {
                        return back()->withErrors(['error' => 'No active forms found for this state.']);
                    }

                    $form_name = $stwa->html_form_name;
                    $directory_name = $stwa->directory_name;
                    $pdfViewName = "{$directory_name}.{$form_name}";

                    if (!$pdfViewName) {
                        return back()->withErrors(['error' => 'No matching form found.']);
                    }

                    $FHEDCData = collect();
                    if ($prefix === "TNFU") {
                        $FHEDCData = $this->getDetailsTNFU( $branchId, $year, $State);
                    }

                     if ($FHEDCData->isEmpty()) {
                        $FHEDCData = DB::table('company_branch as cb')
                        ->join('company_entity as ce', 'cb.company_entity_id', '=', 'ce.company_entity_id')
                        ->join('company as c', 'ce.company_id', '=', 'c.company_id')
                        ->join('states as s', 'c.state_id', '=', 's.id')
                        ->where('cb.branch_entity_id', $branchId) // Replace with actual variable
                        ->where('s.id', $State)          // Replace with actual variable
                        ->select(
                            'c.company_name',
                             'cb.branch_name',
                    'cb.branch_address',
                            'cb.location_code',
                            's.state_name',
                            'cb.reg_no'
                        )
                        ->get();


                    }

                    // Convert collection to array for PDF generation
                    $data = [
                        'page' => $pdfViewName,
                        'FHEDCData' => $FHEDCData->toArray(),
                        'is_pdf' => true,
                    ];

                    // Generate PDF
                    $pdf = PDF::loadView($pdfViewName, $data)->setPaper('a2', 'landscape');

                    return $pdf->stream('pdf-generation.pdf');
                }


                     public function getDetailsTNFU( $branchId, $year, $State)
                        {
                            $lastMonthStartDate = Carbon::now()->subMonth()->startOfMonth()->format('Y-m-d');
                            $minJoiningDate = Carbon::parse($lastMonthStartDate)->subDays(480)->format('Y-m-d');

                            $FHEDCData = DB::table('monthly_attendance_records')
                                ->join('company_branch', 'company_branch.branch_entity_id', '=', 'monthly_attendance_records.branch_entity_id')
                                ->join('company', 'company.company_id', '=', 'company_branch.company_id')
                                ->join('service_types', 'service_types.service_type_id', '=', 'company_branch.branch_category_id')
                                ->join('emp_company_table', 'emp_company_table.emp_comapny_job_id', '=', 'monthly_attendance_records.employee_id')
                                ->join('employee_personal_details', 'employee_personal_details.emp_per_id', '=', 'emp_company_table.employee_personal_id')
                                ->join('emp_jobs_dept_detail', 'employee_personal_details.emp_per_id', '=', 'emp_jobs_dept_detail.employee_personal_id')
                                ->join('states', 'states.id', '=', 'company_branch.branch_state_id')
                                ->leftJoin('employee_status', 'employee_status.employee_id', '=', 'emp_company_table.emp_comapny_job_id')
                                ->leftJoin('emp_contact_info', 'emp_contact_info.emp_personal_details_id', '=', 'employee_personal_details.emp_per_id')
                                ->leftJoin('address_details', 'address_details.emp_personal_details_id', '=', 'employee_personal_details.emp_per_id')
                                ->leftJoin('bank_detail', 'bank_detail.emp_personal_details_id', '=', 'employee_personal_details.emp_per_id')
                                ->leftJoin('identity_information', 'identity_information.emp_personal_details_id', '=', 'employee_personal_details.emp_per_id')
                                ->leftJoin('designation', 'designation.designation_id', '=', 'emp_jobs_dept_detail.designation')
                                ->leftJoin('suspension', 'suspension.employee_id', '=', 'emp_company_table.employee_id')

                                ->where('monthly_attendance_records.is_active', 1)
                                ->where(function ($query) {
                                    $query->whereNull('employee_status.is_active')
                                        ->orWhere('employee_status.is_active', '<>', 1);
                                })

                                ->whereNotIn(DB::raw('LOWER(service_types.service_type_name)'), ['factory', 'industry', 'manufacturing unit'])
                                ->where('monthly_attendance_records.branch_entity_id', $branchId)
                                ->where('company_branch.branch_entity_id', $branchId)
                                ->whereYear('monthly_attendance_records.monthly_start_date', $year)
                                ->where('company_branch.branch_state_id', $State)
                                ->whereRaw("emp_jobs_dept_detail.entity_date_of_joining <= ?", [$minJoiningDate])
                                ->whereRaw("DATE(monthly_attendance_records.monthly_start_date) = ?", [$lastMonthStartDate])

                                ->selectRaw("
                                    COALESCE(company_branch.location_code, '') AS location_code,
                                    COALESCE(company_branch.branch_address, '') AS branch_address,
                                    COALESCE(company_branch.reg_no, '') AS reg_no,
                                    COALESCE(company_branch.branch_name, '') AS branch_name,
                                    COALESCE(company.company_name, '') AS company_name,
                                    COALESCE(states.state_name, '') AS state_name,
                                    COALESCE(states.id, 0) AS state_id,
                                    emp_company_table.employee_id,
                                    employee_personal_details.first_name,
                                    employee_personal_details.middle_name,
                                    employee_personal_details.last_name,
                                    employee_personal_details.gender,
                                    employee_personal_details.spouse_name,
                                    employee_personal_details.date_of_birth,
                                    employee_personal_details.father_name,
                                    emp_jobs_dept_detail.entity_date_of_joining,
                                    designation.designation_name,
                                    address_details.*,
                                    monthly_attendance_records.remarks AS remarks,
                                    identity_information.aadhaar_card_number,
                                    DATE_ADD(emp_jobs_dept_detail.entity_date_of_joining, INTERVAL 480 DAY) AS completion_480_days,
                                    monthly_attendance_records.monthly_start_date,
                                    monthly_attendance_records.monthly_end_date,
                                    CASE
                                        WHEN DATE_ADD(emp_jobs_dept_detail.entity_date_of_joining, INTERVAL 480 DAY)
                                        BETWEEN monthly_attendance_records.monthly_start_date AND monthly_attendance_records.monthly_end_date
                                        THEN DATE_ADD(emp_jobs_dept_detail.entity_date_of_joining, INTERVAL 480 DAY)
                                        ELSE NULL
                                    END AS completion_date_within_range,
                                    suspension.date_of_suspension,
                                    bank_detail.bank_account_number,
                                    bank_detail.bank_name,
                                    bank_detail.ifsc_code,
                                    emp_contact_info.mobile_number,
                                    emp_contact_info.official_email,
                                    employee_status.employee_status_date,
                                    employee_status.employee_status
                                ")
                                ->get();

                            return $FHEDCData;
                        }



        public function formUData($State, $branchId, $year)
        {
            $Establishmentdetails = BranchEntity::join('company', 'company.company_id', '=', 'company_branch.company_id')
            ->join('states', 'states.id', '=', 'company_branch.branch_state_id')
            ->where('company_branch.branch_entity_id', $branchId)
            ->where('company_branch.is_active', 1)
            ->select([
                'company_branch.location_code',
                'company_branch.branch_name',
                'company_branch.branch_address',
                'company_branch.reg_no',
                'company.company_name',
                'states.state_name',
            ])
            ->get();


           $attendanceData = DB::table('monthly_attendance_records')
                    ->join('company_branch', 'company_branch.branch_entity_id', '=', 'monthly_attendance_records.branch_entity_id')
                    ->join('emp_company_table', 'emp_company_table.emp_comapny_job_id', '=', 'monthly_attendance_records.employee_id')
                    ->join('employee_personal_details', 'employee_personal_details.emp_per_id', '=', 'emp_company_table.employee_personal_id')
                    ->join('states', 'states.id', '=', 'company_branch.branch_state_id')
                    ->where('monthly_attendance_records.is_active', 1)
                    ->where('monthly_attendance_records.branch_entity_id', $branchId)
                    ->whereYear('monthly_attendance_records.monthly_start_date', $year)
                    ->where('company_branch.branch_state_id', $State)
                    ->select(
                        'monthly_attendance_records.*',
                        'company_branch.branch_name',
                        'states.state_name',
                        'employee_personal_details.gender',
                        'states.id as state_id'
                    )
                    ->get();

                // Collect employee IDs
                $employeeIds = $attendanceData->pluck('employee_id')->toArray();

                // Get all daily attendance records for selected employees
                $dailyAttendance = DB::table('daily_attendance_register')
                    ->select('daily_attendance_register.*') // all columns
                    ->whereIn('employee_id', $employeeIds)
                    ->whereYear('attendance_date', $year)
                    ->orderBy('employee_id')
                    ->orderBy('attendance_date')
                    ->get()
                    ->groupBy('employee_id');

                // Append daily attendance to each employee
                $attendanceData->transform(function ($item) use ($dailyAttendance) {
                    $item->daily_attendance = $dailyAttendance[$item->employee_id] ?? collect();
                    return $item;
                });

            // Fetch Payroll Data
            $payrollData = PayRegister::join('company_branch', 'company_branch.branch_entity_id', '=', 'pay_register.branch_entity_id')
                ->join('sub_pay_reg as spr', 'spr.pay_reg_id', '=', 'pay_register.pay_reg_id')
                ->join('emp_company_table', 'emp_company_table.emp_comapny_job_id', '=', 'pay_register.employee_id')
                ->join('employee_personal_details', 'employee_personal_details.emp_per_id', '=', 'emp_company_table.employee_personal_id')
                ->join('states', 'states.id', '=', 'company_branch.branch_state_id')
                ->where('pay_register.is_active', 1)
                ->where('pay_register.branch_entity_id', $branchId)
                ->whereYear('pay_register.monthly_start_date', $year)
                ->where('company_branch.branch_state_id', $State)
                ->select(
                    'pay_register.*',
                    'spr.*',
                    'company_branch.branch_name',
                    'states.state_name',
                    'employee_personal_details.gender',
                    'states.id as state_id'
                )
                ->get();


                            
            $mergedData = $attendanceData->map(function ($item) use ($dailyAttendance, $payrollData) {
                $empId = $item->employee_id;

                // Add daily attendance
                $item->daily_attendance = $dailyAttendance[$empId] ?? collect();

                // Add payroll data (as a collection, in case there are multiple records)
                $item->payroll = $payrollData[$empId] ?? collect();

                return $item;
            });

                $dischargedDismissedWomenWorkersCount = EmployeeStatus::leftJoin('company_branch', 'employee_status.branch_entity_id', '=', 'company_branch.branch_entity_id')
                ->leftJoin('maternity_benefit', 'employee_status.employee_id', '=', 'maternity_benefit.employee_id')
                ->where('maternity_benefit.branch_entity_id', $branchId)
                ->whereYear('maternity_benefit.maternity_start_date', $year)
                ->where('employee_status.branch_entity_id', $branchId)
                ->whereYear('employee_status.employee_status_date', $year)
                ->where('company_branch.branch_state_id', $State)
                ->whereIn('employee_status.employee_status', ['discharged', 'dismissed'])
                ->distinct('employee_status.employee_id')
                ->count('employee_status.employee_id');

            $womenworkers160daysAfter = Maternity_Benefit::leftJoin('monthly_attendance_records', function ($join) {
                    $join->on('maternity_benefit.employee_id', '=', 'monthly_attendance_records.employee_id')
                        ->whereRaw("
                            DATE_FORMAT(monthly_attendance_records.monthly_start_date, '%Y-%m') =
                            DATE_FORMAT(DATE_ADD(maternity_benefit.maternity_end_date, INTERVAL 1 MONTH), '%Y-%m')
                        ");
                })
                ->leftJoin('daily_attendance_register', function ($join) use ($year) {
                    $join->on('maternity_benefit.employee_id', '=', 'daily_attendance_register.employee_id')
                        ->whereYear('daily_attendance_register.attendance_date', $year);
                })
                ->where('maternity_benefit.branch_entity_id', $branchId)
                ->whereYear('maternity_benefit.maternity_end_date', $year)
                ->selectRaw("
                    -- Employees with no attendance record at all
                    COUNT(DISTINCT CASE
                        WHEN monthly_attendance_records.employee_id IS NULL THEN maternity_benefit.employee_id
                    END) as employees_with_missing_attendance,

                    -- Employees who were not present ('P') but had attendance
                    COUNT(DISTINCT CASE
                        WHEN daily_attendance_register.attendance_status != 'P'
                            AND monthly_attendance_records.employee_id IS NOT NULL
                            AND maternity_benefit.employee_id NOT IN (
                                SELECT DISTINCT maternity_benefit.employee_id
                                FROM maternity_benefit
                                LEFT JOIN monthly_attendance_records
                                ON maternity_benefit.employee_id = monthly_attendance_records.employee_id
                                WHERE monthly_attendance_records.employee_id IS NULL
                            )
                        THEN maternity_benefit.employee_id
                    END) as employees_not_present_but_had_attendance,

                    -- Women who died before or after delivery
                    COUNT(DISTINCT CASE
                        WHEN women_died_date IS NOT NULL AND women_died_date < proof_of_delivery_date THEN maternity_benefit.employee_id
                    END) as women_died_before_delivery,
                    COUNT(DISTINCT CASE
                        WHEN women_died_date IS NOT NULL AND women_died_date > proof_of_delivery_date THEN maternity_benefit.employee_id
                    END) as women_died_after_delivery,
                    COUNT(DISTINCT CASE
                        WHEN women_died_date IS NULL THEN maternity_benefit.employee_id
                    END) as women_still_alive,

                    -- Pre and Post Natal Confinement counts
                    COUNT(DISTINCT CASE
                        WHEN pre_natal_confinement_date IS NOT NULL THEN maternity_benefit.employee_id
                    END) as total_employee_pre_natal_count,
                    COUNT(DISTINCT CASE
                        WHEN post_natal_confinement_date IS NOT NULL THEN maternity_benefit.employee_id
                    END) as total_employee_post_natal_count,
                    COUNT(DISTINCT CASE
                        WHEN pre_natal_confinement_date IS NOT NULL OR post_natal_confinement_date IS NOT NULL
                        THEN maternity_benefit.employee_id
                    END) as total_pre_post_natal_employees
                ")
                ->first();

                $AdditionalLeaveANDMaternitybenefitpaid = Maternity_Benefit::join('pay_register as pr', function ($join) {
                    $join->on('maternity_benefit.employee_id', '=', 'pr.employee_id');

                })
                ->join('sub_pay_reg as spr', function ($join) {
                    $join->on('spr.pay_reg_id', '=', 'pr.pay_reg_id');
                })
                ->leftJoin('company_branch as cb', 'cb.branch_entity_id', '=', 'pr.branch_entity_id')
                ->where(function ($query) use ($branchId) {
                    $query->where('maternity_benefit.branch_entity_id', $branchId);
                })
                ->whereYear('maternity_benefit.maternity_end_date', $year)
                ->where('cb.branch_state_id', $State)
                ->selectRaw("
                    -- Miscarriage
                    COUNT(DISTINCT CASE WHEN miscarriage_leave_sanctioned_date IS NOT NULL THEN maternity_benefit.employee_id END) AS miscarriage_leaves_sanctioned,
                    GROUP_CONCAT(DISTINCT CASE WHEN miscarriage_leave_sanctioned_date IS NOT NULL THEN maternity_benefit.employee_id END) AS miscarriage_claimed_employees,
                    COUNT(DISTINCT CASE WHEN miscarriage_leave_rejected_date IS NOT NULL THEN maternity_benefit.employee_id END) AS miscarriage_claims_rejected,
                    SUM(IFNULL(miscarriage_leave_compensation_paid, 0)) AS miscarriage_total_compensation_paid,

                    -- Confinement
                    COUNT(DISTINCT CASE WHEN confinement_leave_sanctioned_date IS NOT NULL THEN maternity_benefit.employee_id END) AS confinement_leaves_sanctioned,
                    GROUP_CONCAT(DISTINCT CASE WHEN confinement_leave_sanctioned_date IS NOT NULL THEN maternity_benefit.employee_id END) AS confinement_claimed_employees,
                    COUNT(DISTINCT CASE WHEN confinement_leave_rejected_date IS NOT NULL THEN maternity_benefit.employee_id END) AS confinement_claims_rejected,
                    SUM(IFNULL(confinement_leave_compensation_paid, 0)) AS confinement_total_compensation_paid,

                    -- Illness
                    COUNT(DISTINCT CASE WHEN illness_leave_sanctioned_date IS NOT NULL THEN maternity_benefit.employee_id END) AS illness_leaves_sanctioned,
                    GROUP_CONCAT(DISTINCT CASE WHEN illness_leave_sanctioned_date IS NOT NULL THEN maternity_benefit.employee_id END) AS illness_claimed_employees,
                    COUNT(DISTINCT CASE WHEN illness_leave_rejected_date IS NOT NULL THEN maternity_benefit.employee_id END) AS illness_claims_rejected,
                    SUM(IFNULL(illness_leave_compensation_paid, 0)) AS illness_total_compensation_paid,

                    -- Total Claims Received (for all categories)
                    COUNT(DISTINCT maternity_benefit.employee_id) AS total_claims_received,
                    GROUP_CONCAT(DISTINCT maternity_benefit.employee_id) AS all_claims_received_employees,

                    -- Total Benefit Paid
                      COUNT(DISTINCT CASE WHEN spr.MATERNITY_BENEFIT IS NOT NULL AND spr.MATERNITY_BENEFIT != '' THEN maternity_benefit.employee_id END) AS medical_bonus_claimed_employees,
                        SUM(IFNULL(spr.MATERNITY_BENEFIT, 0)) AS total_compensation_medical_bonus_paid

                ")
                ->first();

                $payrollDataonlyforearned = PayRegister::join('company_branch', 'company_branch.branch_entity_id', '=', 'pay_register.branch_entity_id')
                    ->join('sub_pay_reg as spr', 'spr.pay_reg_id', '=', 'pay_register.pay_reg_id')
                    ->join('emp_company_table', 'emp_company_table.emp_comapny_job_id', '=', 'pay_register.employee_id')
                    ->join('employee_personal_details', 'employee_personal_details.emp_per_id', '=', 'emp_company_table.employee_personal_id')
                    ->join('emp_jobs_dept_detail', 'employee_personal_details.emp_per_id', '=', 'emp_jobs_dept_detail.employee_personal_id')
                    ->join('monthly_attendance_records', 'monthly_attendance_records.employee_id', '=', 'pay_register.employee_id')
                    ->leftJoin('daily_attendance_register', function ($join) {
                        $join->on('monthly_attendance_records.employee_id', '=', 'daily_attendance_register.employee_id');
                    })
                    ->leftJoin('maternity_benefit', 'maternity_benefit.employee_id', '=', 'pay_register.employee_id')

                    ->where('pay_register.is_active', 1)
                    ->where('pay_register.branch_entity_id', $branchId)
                    ->whereYear('pay_register.monthly_start_date', $year)
                    ->where('company_branch.branch_state_id', $State)
                    ->where('monthly_attendance_records.branch_entity_id', $branchId)
                    ->whereYear('monthly_attendance_records.monthly_start_date', $year)
                    ->whereNotNull('spr.Earned_Cashless_Forward')
                    ->where('spr.Earned_Cashless_Forward', '!=', '')
                    ->where('spr.Earned_Cashless_Forward', '!=', '0')

                    ->selectRaw("
                        COUNT(DISTINCT CASE
                            WHEN (daily_attendance_register.attendance_status IS NULL OR daily_attendance_register.attendance_status != 'P')
                                AND monthly_attendance_records.employee_id IS NOT NULL
                                AND maternity_benefit.employee_id NOT IN (
                                    SELECT DISTINCT maternity_benefit.employee_id
                                    FROM maternity_benefit
                                    LEFT JOIN monthly_attendance_records
                                    ON maternity_benefit.employee_id = monthly_attendance_records.employee_id
                                    WHERE monthly_attendance_records.employee_id IS NULL
                                )
                            THEN maternity_benefit.employee_id
                        END) as employees_not_present_but_had_attendance,

                        SUM(CASE WHEN LOWER(employee_personal_details.gender) = 'male'
                                AND daily_attendance_register.attendance_status = 'PL' THEN 1 ELSE 0 END) as male_pl_leaves_taken,

                        SUM(CASE WHEN LOWER(employee_personal_details.gender) = 'female'
                                AND daily_attendance_register.attendance_status = 'PL' THEN 1 ELSE 0 END) as female_pl_leaves_taken,

                        SUM(CASE WHEN LOWER(employee_personal_details.gender) = 'male'
                                THEN CAST(spr.Earned_Cashless_Forward AS DECIMAL(10,2)) ELSE 0 END) as male_total_compensation,

                        SUM(CASE WHEN LOWER(employee_personal_details.gender) = 'female'
                                THEN CAST(spr.Earned_Cashless_Forward AS DECIMAL(10,2)) ELSE 0 END) as female_total_compensation,

                        GROUP_CONCAT(DISTINCT CASE WHEN LOWER(employee_personal_details.gender) = 'male'
                                        THEN pay_register.monthly_start_date END ORDER BY pay_register.monthly_start_date ASC) as male_monthly_start_dates,

                        GROUP_CONCAT(DISTINCT CASE WHEN LOWER(employee_personal_details.gender) = 'female'
                                        THEN pay_register.monthly_start_date END ORDER BY pay_register.monthly_start_date ASC) as female_monthly_start_dates,

                        GROUP_CONCAT(DISTINCT CASE WHEN LOWER(employee_personal_details.gender) = 'male'
                                        THEN emp_jobs_dept_detail.entity_date_of_joining END ORDER BY emp_jobs_dept_detail.entity_date_of_joining ASC) as male_joining_dates,

                        GROUP_CONCAT(DISTINCT CASE WHEN LOWER(employee_personal_details.gender) = 'female'
                                        THEN emp_jobs_dept_detail.entity_date_of_joining END ORDER BY emp_jobs_dept_detail.entity_date_of_joining ASC) as female_joining_dates,

                        COUNT(CASE WHEN LOWER(employee_personal_details.gender) = 'male' THEN 1 END) as male_count,
                        COUNT(CASE WHEN LOWER(employee_personal_details.gender) = 'female' THEN 1 END) as female_count
                    ")
                    ->first();



            // Initialize Maternity and Contractor Labour Data (ensure they exist even if no data)
            $maternityData = collect();
            $contractorLabourData = collect();
            if (!$attendanceData->isEmpty() && !$payrollData->isEmpty()) {

                // Fetch Maternity Employee IDs
                $maternityEmployeeIds = Maternity_Benefit::where('is_active', 1)

                    ->where('branch_entity_id', $branchId)
                    ->whereYear('maternity_start_date', $year)
                    ->pluck('employee_id')
                    ->toArray();  // Make sure it's an array for easier comparison


                // Filter Payroll Data for Maternity Employees
                $filteredPayrollData = $payrollData->filter(function ($pay) use ($maternityEmployeeIds) {
                    return in_array($pay->employee_id, $maternityEmployeeIds);
                });



                // Summarize Payroll Data by Month (monthly-wise total)
                $monthlyGrossSalary = $filteredPayrollData->mapToGroups(function ($item) {
                    // Group by Year-Month (e.g., 2024-01, 2024-02)
                    $monthKey = \Carbon\Carbon::parse($item->monthly_start_date)->format('Y-m');

                    // Parse employee details JSON and get the earned wages (gross salary)
                    $earnedWagesTotal = $item['EARNED_WAGES_TOTAL'] ?? 0;

                    return [$monthKey => $earnedWagesTotal]; // Group each month with its gross salary
                });

                // Calculate Monthly-wise Gross Salary (Sum of Gross Salary for each month)
                $monthlyGrossSalarySum = $monthlyGrossSalary->map(function ($grossSalaries) {

                    return $grossSalaries->sum();
                });



                $totalYearlyGross = $monthlyGrossSalarySum->sum();

                $contractorLabourData = ContractorLabour::join('company_branch', 'company_branch.branch_entity_id', '=', 'contract_labour.branch_entity_id')
                ->where('contract_labour.is_active', 1)
                ->where('contract_labour.branch_entity_id', $branchId)
                ->whereYear('contract_labour.contract_start_date', $year)
                ->where('company_branch.branch_state_id', $State)
                ->select(
                    'contract_labour.contract_labour_name',
                    'contract_labour.contract_start_date',
                    'contract_labour.contract_end_date',
                    'contract_labour.nature_of_work',
                    'contract_labour.no_of_contract_workmen_employed',
                    'contract_labour.no_of_days_worked',
                    'contract_labour.no_of_mandays_worked'
                )
                ->get();
                $EmployeeStatusData = EmployeeStatus::join('company_branch', 'company_branch.branch_entity_id', '=', 'employee_status.branch_entity_id')
                ->where('employee_status.is_active', 1)
                ->where('employee_status.branch_entity_id', $branchId)
                ->whereYear('employee_status.employee_status_date', $year)
                ->where('company_branch.branch_state_id', $State)
                ->selectRaw('
                    YEAR(employee_status.employee_status_date) as year,
                    COUNT(*) as total_employees,
                    SUM(employee_status.compensation_amount) as total_compensation,
                    COUNT(CASE
                        WHEN employee_status.employee_status NOT IN ("died", "retired", "resigned")
                        THEN 1 ELSE NULL END) as total_not_died_retired_resigned,
                    SUM(CASE
                        WHEN employee_status.employee_status NOT IN ("died", "retired", "resigned")
                        THEN employee_status.compensation_amount ELSE 0 END) as total_not_died_retired_resigned_compensation
                ')
                ->groupBy('year')
                ->get()
                ->keyBy('year'); // Store by year for easy merging

            $SuspensionModelData = SuspensionModel::join('company_branch', 'company_branch.branch_entity_id', '=', 'suspension.branch_entity_id')
                ->where('suspension.is_active', 1)
                ->where('suspension.branch_entity_id', $branchId)
                ->whereYear('suspension.date_of_suspension', $year)
                ->where('company_branch.branch_state_id', $State)
                ->selectRaw('
                    YEAR(suspension.date_of_suspension) as year,
                    COUNT(*) as total_suspended,
                    SUM(suspension.amount_of_subsistance_allowance_paid) as total_amount_of_subsistance_allowance_paid
                ')
                ->groupBy('year')
                ->get()
                ->keyBy('year'); // Store by year for easy merging

            // **Merging both datasets**
            $finalData = [];

            // Collect unique years from both datasets
            $years = $EmployeeStatusData->keys()->merge($SuspensionModelData->keys())->unique();

            foreach ($years as $year) {
                $finalData[$year] = [
                    'year' => $year,
                    'total_not_died_retired_resigned' => $EmployeeStatusData[$year]->total_not_died_retired_resigned ?? 0,
                    'total_not_died_retired_resigned_compensation' => $EmployeeStatusData[$year]->total_not_died_retired_resigned_compensation ?? 0,
                    'total_employees' => $EmployeeStatusData[$year]->total_employees ?? 0,
                    'total_compensation' => $EmployeeStatusData[$year]->total_compensation ?? 0,
                    'total_suspended' => $SuspensionModelData[$year]->total_suspended ?? 0,
                    'total_amount_of_subsistance_allowance_paid' => $SuspensionModelData[$year]->total_amount_of_subsistance_allowance_paid ?? 0,
                ];
            }

            // Re-index array for proper formatting
            $finalSuspendedandCompensationData = array_values($finalData);




                }//pay & att conditin is true

            // Process Payroll Data: Gender counts and earned wages calculation
            $payrollDetails = $payrollData->map(function ($item) {
                $empDetails = $item->emp_details;
                $gender = strtolower($item->gender); // Normalize gender value to lowercase for consistency

                // Initialize gender counts and earned wages
                $maleCount = $gender === 'male' ? 1 : 0;
                $femaleCount = $gender === 'female' ? 1 : 0;

                $earnedWages = $item['EARNED_WAGES_TOTAL'] ?? 0;
                $maleWages = $gender === 'male' ? $earnedWages : 0;
                $femaleWages = $gender === 'female' ? $earnedWages : 0;

                // Extract the month (YYYY-MM) and full date (YYYY-MM-DD)
                $month = \Carbon\Carbon::parse($item->monthly_start_date)->format('Y-m');
                $fullDate = \Carbon\Carbon::parse($item->monthly_start_date)->format('Y-m-d');

                return [
                    'emp_details' => $item,
                    'total_basic' => $item['BASIC'] ?? 0,
                    'earned_wages_total' => $earnedWages,
                    'male_earned_wages_total' => $maleWages,
                    'female_earned_wages_total' => $femaleWages,
                    'female_count' => $femaleCount,
                    'male_count' => $maleCount,
                    'month' => $month,
                    'date' => $fullDate
                ];
            });
                // **Group by Month and Date**
                $groupedByMonthAndDate = $payrollDetails->groupBy(['month', 'date']);

                // **Aggregate gender counts per date and month**
                $finalGroupedDataPay = $groupedByMonthAndDate->map(function ($dates) {
                    return $dates->map(function ($items) {
                        return [
                            'total_male_count' => $items->sum('male_count'),
                            'total_female_count' => $items->sum('female_count'),
                            'total_male_earned_wages' => $items->sum('male_earned_wages_total'),
                            'total_female_earned_wages' => $items->sum('female_earned_wages_total'),
                            'total_records' => $items->count(),

                            // Employees with non-null, non-zero, non-empty FINES
                            'employees_with_fines' => $items->filter(function ($item) {
                                $item = $item['emp_details'];
                                return is_array($item) && !empty($item['FINES']) && $item['FINES'] != 0 && $item['FINES'] != 'Nil'&& $item['FINES'] != 'NIL';
                            })->count(),

                            // Employees with non-null, non-zero, non-empty DAMAGES_LOSS
                            'employees_with_damages' => $items->filter(function ($item) {
                                $item = $item['emp_details'];

                                return is_array($item) && !empty($item['DAMAGES_LOSS']) && $item['DAMAGES_LOSS'] != 0 && $item['DAMAGES_LOSS'] != 'Nil' && $item['DAMAGES_LOSS'] != 'NIL';
                            })->count(),

                            // Employees with non-null, non-zero, non-empty OTHERS
                            'employees_with_other_deductions' => $items->filter(function ($item) {
                                $item = $item['emp_details'];
                                return is_array($item) && !empty($item['OTHERS']) && $item['OTHERS'] != 0 && $item['OTHERS'] != 'Nil' && $item['OTHERS'] != 'NIL';
                            })->count(),

                            'details' => $items // Include detailed records
                        ];
                    });
                });

                    // **Group by Year for Fines, Damages, and Others (Ignoring Date)**
                $groupedByYear = $payrollDetails->map(function ($item) {
                    $item['year'] = substr($item['month'], 0, 4); // Extract year from the month (assuming month format is YYYY-MM)
                    return $item;
                })->groupBy('year'); // Only group by year
                // **Aggregate Fines, Damages, and Other Deductions Year-wise (Unique Employee Count)**
                $finalDeductions = $groupedByYear->map(function ($items) {
                    return [
                        // FINES
                        'employees_with_fines_count' => $items->filter(function ($item) {
                            $empDetails = is_array($item['emp_details']) ? $item['emp_details'] : json_decode($item['emp_details'], true);
                            $fine = $empDetails['FINES'] ?? null;
                            return $fine !== null && $fine !== 0 && $fine !== '0' && strtolower($fine) !== 'nil';
                        })->pluck('employee_id')->unique()->count(),

                        'total_fines_amount' => $items->sum(function ($item) {
                            $empDetails = is_array($item['emp_details']) ? $item['emp_details'] : json_decode($item['emp_details'], true);
                            $fine = $empDetails['FINES'] ?? 0;
                            return (is_numeric($fine)) ? (float) $fine : 0;
                        }),

                        // DAMAGES_LOSS
                        'employees_with_damages_count' => $items->filter(function ($item) {
                            $empDetails = is_array($item['emp_details']) ? $item['emp_details'] : json_decode($item['emp_details'], true);
                            $damage = $empDetails['DAMAGES_LOSS'] ?? null;
                            return $damage !== null && $damage !== 0 && $damage !== '0' && strtolower($damage) !== 'nil';
                        })->pluck('employee_id')->unique()->count(),

                        'total_damages_amount' => $items->sum(function ($item) {
                            $empDetails = is_array($item['emp_details']) ? $item['emp_details'] : json_decode($item['emp_details'], true);
                            $damage = $empDetails['DAMAGES_LOSS'] ?? 0;
                            return (is_numeric($damage)) ? (float) $damage : 0;
                        }),

                        // OTHERS
                        'employees_with_other_deductions_count' => $items->filter(function ($item) {
                            $empDetails = is_array($item['emp_details']) ? $item['emp_details'] : json_decode($item['emp_details'], true);
                            $other = $empDetails['OTHERS'] ?? null;
                            return $other !== null && $other !== 0 && $other !== '0' && strtolower($other) !== 'nil';
                        })->pluck('employee_id')->unique()->count(),

                        'total_others_amount' => $items->sum(function ($item) {
                            $empDetails = is_array($item['emp_details']) ? $item['emp_details'] : json_decode($item['emp_details'], true);
                            $other = $empDetails['OTHERS'] ?? 0;
                            return (is_numeric($other)) ? (float) $other : 0;
                        }),
                    ];
                });



                    $attendanceDetails = $mergedData->map(function ($item) {
                        // Normalize gender
                        $gender = strtolower($item->gender);

                        // Count gender
                        $maleCount = ($gender === 'male') ? 1 : 0;
                        $femaleCount = ($gender === 'female') ? 1 : 0;

                        // Get all attendance statuses
                        $attendanceStatuses = $item->daily_attendance->pluck('attendance_status')->toArray();
                        $statusCount = array_count_values($attendanceStatuses);

                        // Absence count by gender
                        $totalMaleAbsences = ($gender === 'male') ? ($statusCount['A'] ?? 0) : 0;
                        $totalFemaleAbsences = ($gender === 'female') ? ($statusCount['A'] ?? 0) : 0;

                        // Payroll - flatten first payroll record if exists
                        $payroll = $item->payroll->first();

                        // Month and Date
                        $month = \Carbon\Carbon::parse($item->monthly_start_date)->format('Y-m');
                        $fullDate = \Carbon\Carbon::parse($item->monthly_start_date)->format('Y-m-d');

                        return [
                            'emp_details' => [
                                'employee_id' => $item->employee_id,
                                'gender' => $gender,
                                'branch_name' => $item->branch_name,
                                'state_name' => $item->state_name,
                            ],
                            'total_basic' => isset($payroll->EAGES_fIXED_INCLUDING_VDA) ? (float) $payroll->EAGES_fIXED_INCLUDING_VDA : 0.0,
                            'earned_wages_total' => isset($payroll->EARNED_WAGES_TOTAL) ? (float) $payroll->EARNED_WAGES_TOTAL : 0.0,
                            'Male_TOTAL_OT_HOURS_WORKED' => ($gender === 'male') ? (float) ($payroll->TOTAL_OT_HOURS_WORKED ?? 0) : 0.0,
                            'FeMale_TOTAL_OT_HOURS_WORKED' => ($gender === 'female') ? (float) ($payroll->TOTAL_OT_HOURS_WORKED ?? 0) : 0.0,
                            'totalMaleAbsences' => (int) $totalMaleAbsences,
                            'totalFemaleAbsences' => (int) $totalFemaleAbsences,
                            'female_count' => $femaleCount,
                            'male_count' => $maleCount,
                            'month' => $month,
                            'date' => $fullDate,
                        ];
                    });

                // **Group by Month and Date**
                $groupedByAttendanceMonthAndDate = $attendanceDetails->groupBy(['month', 'date']);

                // **Aggregate gender counts per date and month**
                $finalGroupedDataAttendance = $groupedByAttendanceMonthAndDate->map(function ($dates) {
                    return $dates->map(function ($items) {
                        return [
                            'total_male_ot' => $items->sum(fn($item) => (float) $item['Male_TOTAL_OT_HOURS_WORKED']),
                            'total_female_ot' => $items->sum(fn($item) => (float) $item['FeMale_TOTAL_OT_HOURS_WORKED']),
                            'total_male_count' => $items->sum(fn($item) => (int) $item['male_count']),
                            'total_female_count' => $items->sum(fn($item) => (int) $item['female_count']),
                            'totalMaleAbsences' => $items->sum(fn($item) => (int) $item['totalMaleAbsences']),
                            'totalFemaleAbsences' => $items->sum(fn($item) => (int) $item['totalFemaleAbsences']),
                            'total_records' => $items->count(),
                            'details' => $items
                        ];
                    });
                });

                return [
                    'Establishmentdetails' => $Establishmentdetails ?? null,
                    'AdditionalLeaveANDMaternitybenefitpaid' => $collectedData['AdditionalLeaveANDMaternitybenefitpaid'] ?? null,
                    'womenworkers160daysAfter' => $collectedData['womenworkers160daysAfter'] ?? null,
                    'dischargedDismissedWomenWorkersCount' => $collectedData['dischargedDismissedWomenWorkersCount'] ?? null,
                    'payrollDataonlyforearned' => $collectedData['payrollDataonlyforearned'] ?? null,
                    'finalSuspendedandCompensationData' => $collectedData['finalSuspendedandCompensationData'] ?? null,
                    'finalDeductions' => $finalDeductions ?? null,
                    'payrollData' => $finalGroupedDataPay ?? null,
                    'attendanceData' => $finalGroupedDataAttendance ?? null,
                    'maternityBenefitmGSSum' => $monthlyGrossSalarySum ?? null,
                    'contractorLabourData' => $collectedData['contractorLabourData'] ?? null,
                ];

}




public function otFormData($branchSelect, $year, $month)
{
    $payRegisterDetails = PayRegister::join('emp_company_table', 'emp_company_table.emp_comapny_job_id', '=', 'pay_register.employee_id')
        ->join('sub_pay_reg as spr', 'spr.pay_reg_id', '=', 'pay_register.pay_reg_id')
        ->join('employee_personal_details', 'employee_personal_details.emp_per_id', '=', 'emp_company_table.employee_personal_id')
        ->join('company', 'company.company_id', '=', 'emp_company_table.company_id')
        ->join('company_branch', 'company_branch.branch_entity_id', '=', 'emp_company_table.company_branch_id')
        ->join('emp_jobs_dept_detail as ej', 'emp_company_table.employee_personal_id', '=', 'ej.employee_personal_id')
        ->leftJoin('states', 'company_branch.branch_state_id', '=', 'states.id')
        ->leftJoin('designation', 'designation.designation_id', '=', 'ej.designation')
        ->leftJoin('department', 'department.department_id', '=', 'ej.department')
        ->leftJoin('monthly_attendance_records', function ($join) use ($year, $month) {
            $join->on('monthly_attendance_records.employee_id', '=', 'pay_register.employee_id')
                ->whereYear('monthly_attendance_records.monthly_start_date', $year)
                ->whereMonth('monthly_attendance_records.monthly_start_date', $month);
        })
        ->leftJoin(DB::raw("(SELECT employee_id,
                                GROUP_CONCAT(attendance_status ORDER BY attendance_date SEPARATOR ',') as attendance_statuses,
                                GROUP_CONCAT(attendance_date ORDER BY attendance_date SEPARATOR ',') as attendance_dates
                            FROM daily_attendance_register
                            WHERE YEAR(attendance_date) = $year AND MONTH(attendance_date) = $month
                            GROUP BY employee_id) as dar"), 'dar.employee_id', '=', 'emp_company_table.emp_comapny_job_id')
        ->where('pay_register.branch_entity_id', $branchSelect)
        ->where('spr.OT', '>', 0)
        ->where('emp_company_table.is_active', 1)
        ->whereYear('pay_register.monthly_start_date', $year)
        ->whereMonth('pay_register.monthly_start_date', $month)
        ->select(
            DB::raw("CONCAT(
                IFNULL(employee_personal_details.first_name, ''), ' ',
                IFNULL(employee_personal_details.middle_name, ''), ' ',
                IFNULL(employee_personal_details.last_name, '')
            ) as fullname"),
            'emp_company_table.emp_comapny_job_id',
            'pay_register.pay_reg_id',
            'company.company_name',
            'company_branch.location_code',
            'states.id',
            'spr.*',
            'company_branch.branch_name',
            'states.state_name',
            'company_branch.branch_name',
            'company_branch.branch_address',
            'employee_personal_details.gender',
            'employee_personal_details.father_name',
            'company_branch.emp_name',
            'pay_register.monthly_start_date',
            'designation.designation_name',
            'department.department_name',
            'emp_company_table.employee_id',
            DB::raw('dar.attendance_statuses'),
            DB::raw('dar.attendance_dates')
        )
        ->orderBy('employee_personal_details.first_name')
        ->get();

    // Fallback in case no data is found
    if ($payRegisterDetails->isEmpty()) {
        $fallback = PayRegister::join('emp_company_table', 'emp_company_table.emp_comapny_job_id', '=', 'pay_register.employee_id')
            ->join('company', 'company.company_id', '=', 'emp_company_table.company_id')
            ->join('company_branch', 'company_branch.branch_entity_id', '=', 'emp_company_table.company_branch_id')
            ->leftJoin('states', 'company_branch.branch_state_id', '=', 'states.id')
            ->where('pay_register.branch_entity_id', $branchSelect)
            ->whereYear('pay_register.monthly_start_date', $year)
            ->whereMonth('pay_register.monthly_start_date', $month)
            ->select(
                'company_branch.branch_name',
                'company_branch.branch_address',
                'company.company_name',
                'company_branch.location_code',
                'pay_register.monthly_start_date',
                'states.state_name'

            )
            ->first();

        return collect([[
            'employee_name' => 'NIL',
            'branch_name' => $fallback->branch_name ?? 'NIL',
            'branch_address' => $fallback->branch_address ?? 'NIL',
            'designation' => 'NIL',
            'employee_id' => 'NIL',
            'company_name' => $fallback->company_name ?? 'NIL',
            'location_code' => $fallback->location_code ?? 'NIL',
            'department' => 'NIL',
            'earned_wages_total' => 'NIL',
            'payable_days' => 'NIL',
            'state_name' => $fallback->state_name ?? 'NIL',
            'monthly_start_date' => $fallback->monthly_start_date ?? 'NIL',
            'ot_hours' => 'NIL',
            'ot_dates' => [],
        ]]);
    }

    // Config
    $workingHoursPerDay = 8;
    $nonPayable = ['A', 'L', '0', 'E'];
    $halfDayStatuses = ['P/A', 'A/P', 'H/P', 'P/H', 'P:A', 'A:P'];

    // Filter and compute OT data
    $filteredEmployees = $payRegisterDetails->map(function ($item) use ($workingHoursPerDay, $nonPayable, $halfDayStatuses) {
        $otDates = [];
        $payableDays = 0;

        if (!empty($item->attendance_statuses) && !empty($item->attendance_dates)) {
            $statuses = explode(',', $item->attendance_statuses);
            $dates = explode(',', $item->attendance_dates);

            foreach ($statuses as $index => $statusRaw) {
                $status = trim($statusRaw);
                $date = isset($dates[$index]) ? trim($dates[$index]) : null;

                if ($status === 'P/OT' && $date) {
                    $otDates[] = $date;
                }

                if (in_array($status, $nonPayable)) {
                    $payableDays += 0;
                } elseif (in_array($status, $halfDayStatuses)) {
                    $payableDays += 0.5;
                } else {
                    $payableDays += 1;
                }
            }
        }

        $totalSalary =
            ($item->BASIC ?? 0) +
            ($item->DA_VDA ?? 0) +
            ($item->H_R_A ?? 0) +
            ($item->SPL_ALL ?? 0) +
            ($item->OTHERS ?? 0);

        $otAmount = $item->OT ?? 0;
        $earnedWages = $item->EARNED_WAGES_TOTAL ?? 0;

        $perDaySalary = ($payableDays > 0) ? $totalSalary / $payableDays : 0;
        $perHourSalary = ($workingHoursPerDay > 0) ? $perDaySalary / $workingHoursPerDay : 0;
        $otHours = ($perHourSalary > 0) ? round($otAmount / $perHourSalary, 2) : 0;

        return [
            'employee_name' => $item->fullname,
            'branch_name' => $item->branch_name,
            'branch_address' => $item->branch_address,
            'designation' => $item->designation_name,
            'employee_id' => $item->employee_id,
            'company_name' => $item->company_name,
            'location_code' => $item->location_code,
            'department' => $item->department_name,
            'earned_wages_total' => $earnedWages,
            'payable_days' => round($payableDays, 2),
            'state_name' => $item->state_name,
            'gender' => $item->gender,
            'father_name' => $item->father_name,
            'monthly_start_date' => $item->monthly_start_date,
            'ot_hours' => $otHours > 0 ? $otHours : 'NIL',
            'ot_dates' => $otDates,
        ];
    });
// dd($filteredEmployees);
    return $filteredEmployees->values();
}

        public function otlist(Request $request)
        {
            $data['page'] = "OTRegister.ot_list";

            // Fetch filters
            $data['StatesData'] = $this->CompanyHierarchyController->getStateWiseCompanyHierarchy();
            $state = $request->input('state');
            $branchSelect = $request->input('branch');

            // Fetch company hierarchy
            $data['companies'] = $this->CompanyHierarchyController->getCompanyHierarchy();
            $data['states'] = DB::table('states')->select('id', 'state_name')->get();

            // Query to fetch required data
            $query = PayRegister::with(['company', 'companyEntity', 'branchEntity'])
                ->join('emp_company_table', 'emp_company_table.emp_comapny_job_id', '=', 'pay_register.employee_id')
                ->join('employee_personal_details', 'employee_personal_details.emp_per_id', '=', 'emp_company_table.employee_personal_id')
                ->join('company_branch', 'company_branch.branch_entity_id', '=', 'pay_register.branch_entity_id')
                ->join('company', 'company.company_id', '=', 'company_branch.company_id')
                ->join('states', 'company_branch.branch_state_id', '=', 'states.id')
                ->leftJoin('monthly_attendance_records', function ($join) {
                    $join->on('monthly_attendance_records.employee_id', '=', 'pay_register.employee_id')
                        ->on('monthly_attendance_records.monthly_start_date', '=', 'pay_register.monthly_start_date');
                })
                ->leftJoin('pdf_registrations as pg', function ($join) {
                    $join->on('pg.branch_id', '=', 'company_branch.branch_entity_id')
                        ->whereRaw("DATE_FORMAT(pg.formdate, '%Y-%m') = DATE_FORMAT(pay_register.monthly_start_date, '%Y-%m')")
                        ->where('pg.formtype', 'OTform')
                        ->where('pg.is_active', 1);
                })
                ->where('pay_register.is_active', 1)
                ->selectRaw('
                    pay_register.branch_entity_id,
                    COALESCE(monthly_attendance_records.monthly_start_date, pay_register.monthly_start_date) as monthly_start_date,
                    company_branch.branch_name,
                    company_branch.branch_state_id,
                    company.company_name,
                    states.id as state_id,
                    states.state_name,
                    company_branch.branch_prefix,
                    pg.registered_url,
                    pg.update_record_date,
                    pg.insert_record_date
                ')
                ->groupBy(
                    'pay_register.branch_entity_id',
                    'monthly_start_date',
                    'company.company_name',
                    'company_branch.branch_name',
                    'states.id',
                    'states.state_name',
                    'company_branch.branch_prefix',
                    'pg.registered_url',
                    'pg.update_record_date',
                    'pg.insert_record_date'
                )
                ->orderBy('monthly_start_date', 'asc');

            if (!empty($branchSelect)) {
                $query->where('pay_register.branch_entity_id', $branchSelect);
            }

            if (!empty($state)) {
                $query->where('company_branch.branch_state_id', $state);
            }

            // Retrieve data
            $otregister = $query->get();

            // Fetch state-wise OT form prefixes and names
            $stateWiseForms = StateWiseAllForms::whereIn('state_id', $otregister->pluck('state_id')->toArray())
                ->where('form_prefix', 'LIKE', '%OT%')
                ->select('state_id', 'form_prefix', 'form_name')
                ->get()
                ->groupBy('state_id')
                ->map(fn($forms) => $forms->first()); // Get the first form per state

            // Process data and check if OT form exists
            $data['otregister'] = $otregister->map(function ($register) use ($stateWiseForms) {
                $register->has_ot_form = isset($stateWiseForms[$register->state_id]);
                $allowRegisteredUrl = is_null($register->insert_record_date) && is_null($register->update_record_date);

                if ($register->has_ot_form) {
                    $register->ot_form_name = str_replace(
                        'Granary',
                        $register->company_name,
                        $stateWiseForms[$register->state_id]->form_name
                    );
                    $register->ot_form_prefix = $stateWiseForms[$register->state_id]->form_prefix;
                    $register->registered_url = $allowRegisteredUrl
                        ? ltrim(parse_url($register->registered_url, PHP_URL_PATH), '/')
                        : null;
                } else {
                    $register->ot_form_name = 'N/A';
                    $register->ot_form_prefix = 'N/A';
                    $register->registered_url = null;
                }
                return $register;
            });

            // Assign state-wise prefixes and names
            $data['stateswiseprefix'] = $stateWiseForms;

            return view('admin-main-view', $data);
        }


    public function generateotpdf($branchId, $year, $month, $prefix, $state_id) {
            // Fetch OT form data
            $detailsData = $this->otFormData($branchId, $year, $month, $state_id);
           // dd($detailsData);
            // If no data, return error
            if ($detailsData->isEmpty()) {
                return back()->withErrors(['error' => 'No form data available for the given parameters.']);
            }
            // Get first record for details
            $data = $detailsData->first();

            // Fetch active OT form for the state
            $stwa = StateWiseAllForms::where('state_id', $state_id)
                ->where('form_prefix', 'LIKE', '%OT%')
                ->where('is_active', 1)
                ->first();

            if (!$stwa) {
                return back()->withErrors(['error' => 'No active forms found for this state.']);
            }

            // Generate PDF view name
            $pdfViewName = "{$stwa->directory_name}.{$stwa->html_form_name}";

            // Prepare data for the PDF view
            $pdfData = [
                'details' => $detailsData,
                'page' => $pdfViewName,
                'is_pdf' => true,
            ];

    // Generate PDF using DomPDF
    return PDF::loadView($pdfViewName, $pdfData)->setPaper('a3', 'landscape')->stream('ot-form-generation.pdf');
}






        public function Processdfgenerateotform(Request $request) 
        {
            $branchId  = $request->branch_entity_id;
            $stateId   = $request->state_id;
            $startDate = $request->start_date;

            // Validate
            if (empty($branchId) || empty($stateId) || empty($startDate)) {
                return back()->withErrors(['error' => 'Branch, State, and Start Date are required.']);
            }

            $dateObj   = Carbon::parse($startDate);
            $year      = $dateObj->year;
            $month     = $dateObj->format('m');

            // Fetch OT form data
            $detailsData = $this->otFormData($branchId, $year, $month, $stateId);

            if ($detailsData->isEmpty()) {
                return back()->withErrors(['error' => 'No form data available for the given parameters.']);
            }

            // Get the first active attendance form for this state
            $form = $this->getFirstActiveAttendanceForm($stateId, "OT");
            if (!$form) {
                return back()->withErrors(['error' => 'No active OT forms found for this state.']);
            }

            $pdfViewName = "{$form->directory_name}.{$form->html_form_name}";

            // Generate PDF
            $pdfContent = PDF::loadView($pdfViewName, ['details' => $detailsData])
                ->setPaper('a3', 'landscape')
                ->output();

            $filename   = "OT_{$branchId}_{$year}_{$month}.pdf";
            $folderPath = "state_{$stateId}/entity_{$branchId}/OT/";

            // Upload PDF to S3
            $uploadedFiles = $this->S3FileUploadController->uploadRawFile([
                [
                    'content'       => $pdfContent,
                    'foldername'    => $folderPath,
                    'fileName'      => $filename,
                    'document_type' => 'OTform',
                ]
            ], 'OTForm', $branchId);

            if (empty($uploadedFiles[0]['url'])) {
                return back()->withErrors(['error' => 'PDF upload to S3 failed.']);
            }

            $pdfPath = ltrim(parse_url($uploadedFiles[0]['url'], PHP_URL_PATH), '/');

            // Insert/Update DB
            $fromDate = "{$year}-{$month}-00"; // ✅ Fixed invalid date
            $registrationData = [
                'branch_id'          => $branchId,
                'formtype'           => 'OTform',
                'registered_url'     => $pdfPath,
                'state_id'           => $stateId,
                'formdate'           => $fromDate,
                'is_active'          => 1,
                'updated_at'         => now(),
                'update_record_date' => null,
                'insert_record_date' => null
            ];

            $existingPdf = DB::table('pdf_registrations')
                ->where('branch_id', $branchId)
                ->where('formtype', 'OTform') // ✅ Fixed
                ->whereDate('formdate', $fromDate)
                ->first();

            if ($existingPdf) {
                DB::table('pdf_registrations')
                    ->where('pdf_registration_id', $existingPdf->pdf_registration_id)
                    ->update($registrationData);
            } else {
                $registrationData['created_at'] = now();
                DB::table('pdf_registrations')->insert($registrationData);
            }

            return [
                'status'  => true,
                'message' => 'OT PDF generated successfully.', // ✅ Fixed
            ];
  }




    //    public function generateformd($branchId, $state_id, $fromdate, $todate)
    //         {
    //             // Step 1: Fetch OT form data
    //             $detailsData = $this->collectFormddata($branchId, $state_id, $fromdate, $todate);
    //             // Step 4: Fetch active OT form for the state
    //             $stwa = StateWiseAllForms::where('state_id', $state_id)
    //                 ->where('form_prefix', 'LIKE', '%FD%')
    //                 ->where('is_active', 1)
    //                 ->first();

    //             if (!$stwa) {
    //                 return back()->withErrors(['error' => 'No active forms found for this state.']);
    //             }

    //             // Step 5: Generate PDF view name
    //             $pdfViewName = "{$stwa->directory_name}.{$stwa->html_form_name}";

    //             // Step 6: Prepare data for the PDF view
    //             $pdfData = [
    //                 'details' => $detailsData['company_info'],
    //                 'male_count' => $detailsData['male_count'],
    //                 'female_count' => $detailsData['female_count'],
    //                 'total_count' => $detailsData['total_count'],
    //                 'employment_summary' => $detailsData['employment_summary'],
    //                 'page' => $pdfViewName,
    //                 'is_pdf' => true,
    //             ];
    //             //dd($pdfData['details']['branch_name']);
    //             // Step 7: Generate PDF
    //             return PDF::loadView($pdfViewName, $pdfData)
    //                 ->setPaper('a3', 'landscape')
    //                 ->stream('formd-generation.pdf');
    //         }


          public function Processdfgenerateformd(Request $request)
        {
            $branchEntityId = $request->input('branch_entity_id');
            $stateId        = $request->input('state_id');
            $fromDate       = $request->input('start_date');
            $toDate         = $request->input('end_date');

            // Validation
            if (empty($branchEntityId) || empty($stateId) || empty($fromDate) || empty($toDate)) {
                return back()->withErrors([
                    'error' => 'Branch Entity, State, From Date, and To Date are required.'
                ]);
            }

            // Step 1: Fetch Form-D data
            $detailsData = $this->collectFormddata($branchEntityId, $stateId, $fromDate, $toDate);

            // Step 2: Fetch active Form-D template
            $form = $this->getFirstActiveAttendanceForm($stateId, "FD");
            if (!$form) {
                return back()->withErrors(['error' => 'No active forms found for this state.']);
            }

            $pdfViewName = "{$form->directory_name}.{$form->html_form_name}";

            // Step 3: Prepare data for the PDF view
            $pdfData = [
                'details'            => $detailsData['company_info'],
                'male_count'         => $detailsData['male_count'],
                'female_count'       => $detailsData['female_count'],
                'total_count'        => $detailsData['total_count'],
                'employment_summary' => $detailsData['employment_summary'],
                'page'               => $pdfViewName,
                'is_pdf'             => true,
            ];

            // Step 4: Generate PDF
            if (!empty($pdfViewName)) {
                $pdfContent = PDF::loadView($pdfViewName, $pdfData)
                    ->setPaper('a3', 'landscape')
                    ->output();

                // Extract Year & Month from start_date
                $year  = \Carbon\Carbon::parse($fromDate)->format('Y');
                $month = \Carbon\Carbon::parse($fromDate)->format('m');

                $filename   = "regformd_{$branchEntityId}_{$year}_{$month}.pdf";
                $folderPath = "state_{$stateId}/entity_{$branchEntityId}/regformd/";

                // Step 5: Upload to S3
                $uploadedFiles = $this->S3FileUploadController->uploadRawFile([
                    [
                        'content'       => $pdfContent,
                        'foldername'    => $folderPath,
                        'fileName'      => $filename,
                        'document_type' => 'regformd',
                    ]
                ], 'RegFormdform', $branchEntityId);

                if (empty($uploadedFiles[0]['url'])) {
                    return back()->withErrors(['error' => 'PDF upload to S3 failed.']);
                }

                $pdfUrl  = $uploadedFiles[0]['url'];
                $pdfPath = ltrim(parse_url($pdfUrl, PHP_URL_PATH), '/');

                // Step 6: Save or update pdf_registrations table
                $formType    = 'regformd';
                $existingPdf = DB::table('pdf_registrations')
                    ->where('branch_id', $branchEntityId)
                    ->where('formtype', $formType)
                    ->whereDate('formdate', $fromDate)
                    ->whereDate('todate', $toDate)
                    ->first();

                $registrationData = [
                    'branch_id'          => $branchEntityId,
                    'formtype'           => $formType,
                    'registered_url'     => $pdfPath,
                    'state_id'           => $stateId,
                    'formdate'           => $fromDate,
                    'todate'             => $toDate,
                    'is_active'          => 1,
                    'updated_at'         => now(),
                    'update_record_date' => null,
                    'insert_record_date' => null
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
                'status'  => true,
                'message' => 'Form-D generated successfully',
            ];
        }


            public function NFlist(Request $request)
        {
            $data['page'] = "TNNFRegister.tn_national_holidays_pdf_form";
            $data['StatesData'] = $this->CompanyHierarchyController->getStateWiseCompanyHierarchy();

            $state = $request->input('state');
            $branchSelect = $request->input('branch');

            $data['companies'] = $this->CompanyHierarchyController->getCompanyHierarchy();

            // Query to fetch NF register data
            $query = PayRegister::with(['company', 'companyEntity', 'branchEntity'])
                ->join('emp_company_table', 'emp_company_table.emp_comapny_job_id', '=', 'pay_register.employee_id')
                ->join('employee_personal_details', 'employee_personal_details.emp_per_id', '=', 'emp_company_table.employee_personal_id')
                ->join('company_branch', 'company_branch.branch_entity_id', '=', 'pay_register.branch_entity_id')
                ->join('company', 'company.company_id', '=', 'company_branch.company_id')
                ->join('states', 'company_branch.branch_state_id', '=', 'states.id')
                ->leftJoin('monthly_attendance_records', function ($join) {
                    $join->on('monthly_attendance_records.employee_id', '=', 'pay_register.employee_id')
                        ->on('monthly_attendance_records.monthly_start_date', '=', 'pay_register.monthly_start_date');
                })
                ->leftJoin('pdf_registrations as pg', function ($join) {
                    $join->on('pg.branch_id', '=', 'company_branch.branch_entity_id')
                        ->whereRaw("DATE_FORMAT(pg.formdate, '%Y-%m') = DATE_FORMAT(pay_register.monthly_start_date, '%Y-%m')")
                        ->where('pg.formtype', 'nfform')
                        ->where('pg.is_active', 1);
                })
                ->where('pay_register.is_active', 1)
                ->selectRaw('
                    pay_register.branch_entity_id,
                    COALESCE(monthly_attendance_records.monthly_start_date, pay_register.monthly_start_date) as monthly_start_date,
                    company_branch.branch_name,
                    states.id as state_id,
                    states.state_name,
                    company.company_name,
                    company_branch.branch_state_id,
                    company_branch.branch_prefix,
                    pg.registered_url,
                    pg.update_record_date,
                    pg.insert_record_date
                ')
                ->groupBy(
                    'pay_register.branch_entity_id',
                    'monthly_start_date',
                    'company_branch.branch_name',
                    'states.id',
                    'states.state_name',
                    'company.company_name',
                    'company_branch.branch_state_id',
                    'company_branch.branch_prefix',
                    'pg.registered_url',
                    'pg.update_record_date',
                    'pg.insert_record_date'
                )
                ->orderBy('monthly_start_date', 'desc');

            if (!empty($branchSelect)) {
                $query->where('pay_register.branch_entity_id', $branchSelect);
            }

            if (!empty($state)) {
                $query->where('company_branch.branch_state_id', $state);
            }

            $nfregister = $query->get();

            // Fetch state-wise NF form prefixes and names
            $stateWiseForms = StateWiseAllForms::whereIn('state_id', $nfregister->pluck('state_id')->toArray())
                ->where('form_prefix', 'LIKE', '%NF%')
                ->select('state_id', 'form_prefix', 'form_name')
                ->get()
                ->groupBy('state_id')
                ->map(fn($forms) => $forms->first());

            // Process data
            $data['nfregister'] = $nfregister->map(function ($register) use ($stateWiseForms) {
                $register->has_nf_form = isset($stateWiseForms[$register->state_id]);

                $allowRegisteredUrl = is_null($register->insert_record_date) && is_null($register->update_record_date);

                $register->nf_form_name = $register->has_nf_form
                    ? str_replace('Granary', $register->company_name, $stateWiseForms[$register->state_id]->form_name)
                    : null;

                $register->nf_form_prefix = $register->has_nf_form
                    ? $stateWiseForms[$register->state_id]->form_prefix
                    : null;

                $register->registered_url = $allowRegisteredUrl
                    ? ltrim(parse_url($register->registered_url, PHP_URL_PATH), '/')
                    : null;

                return $register;
            });

            $data['stateswiseprefix'] = $stateWiseForms;


            return view('admin-main-view', $data);
        }


            public function LeaveAndHoliday(Request $request)
            {
                $data['page'] = "LeaveAndHoliday.leave_and_holiday_list";
                $data['StatesData'] = $this->CompanyHierarchyController->getStateWiseCompanyHierarchy();
                $state = $request->input('state');
                $branchSelect = $request->input('branch');
                $data['companies'] = $this->CompanyHierarchyController->getCompanyHierarchy();

                // Start building the query
                $query = DB::table('monthly_attendance_records')
                    ->join('emp_company_table', 'emp_company_table.emp_comapny_job_id', '=', 'monthly_attendance_records.employee_id')
                    ->join('company_branch', 'company_branch.branch_entity_id', '=', 'emp_company_table.company_branch_id')
                    ->join('state_wise_forms', 'state_wise_forms.state_id', '=', 'company_branch.branch_state_id')
                    ->join('states', 'states.id', '=', 'state_wise_forms.state_id')
                    ->leftJoin('pdf_registrations as pg', function ($join) {
                        $join->on('pg.branch_id', '=', 'company_branch.branch_entity_id')
                            ->whereRaw("YEAR(pg.formdate) = YEAR(monthly_attendance_records.monthly_start_date)")
                            ->whereIn('pg.formtype', ['leaveholidayform']) // ✅ fixed
                            ->where('pg.is_active', 1);
                    })
                    ->where('monthly_attendance_records.is_active', 1)
                    ->where('state_wise_forms.form_prefix', 'like', '%LB%');

                // Apply filters if provided
                if (!empty($branchSelect)) {
                    $query->where('company_branch.branch_entity_id', $branchSelect);
                }

                if (!empty($state)) {
                    $query->where('company_branch.branch_state_id', $state);
                }

                // Select and group
                $attendanceData = $query->select(
                        DB::raw('YEAR(monthly_attendance_records.monthly_start_date) as year'),
                        'company_branch.branch_name',
                        'company_branch.branch_prefix',
                        'company_branch.branch_entity_id',
                        'states.state_name',
                        'states.id as state_id',
                        'state_wise_forms.form_prefix',
                        'state_wise_forms.form_name',
                        'pg.registered_url',
                        'pg.update_record_date',
                        'pg.insert_record_date'
                    )
                    ->groupBy(
                        DB::raw('YEAR(monthly_attendance_records.monthly_start_date)'),
                        'company_branch.branch_name',
                        'company_branch.branch_entity_id',
                        'company_branch.branch_prefix',
                        'states.state_name',
                        'states.id',
                        'state_wise_forms.form_prefix',
                        'state_wise_forms.form_name',
                        'pg.registered_url',
                        'pg.update_record_date',
                        'pg.insert_record_date'
                    )
                    ->orderBy('year')
                    ->get();

                // Assign to view
                $data['LeaveAndHoliday'] = $attendanceData;

                return view('admin-main-view', $data);
          }

           public function EmpPayReg(Request $request)
                {
                    $data['page'] = "EmpReg.emp_pay_reg_list";
                    $data['StatesData'] = $this->CompanyHierarchyController->getStateWiseCompanyHierarchy();
                    $data['companies'] = $this->CompanyHierarchyController->getCompanyHierarchy();

                    $state = $request->input('state');
                    $branchSelect = $request->input('branch');

                    // Build query
                    $query = DB::table('monthly_attendance_records')
                        ->join('emp_company_table', 'emp_company_table.emp_comapny_job_id', '=', 'monthly_attendance_records.employee_id')
                        ->join('company_branch', 'company_branch.branch_entity_id', '=', 'emp_company_table.company_branch_id')
                        ->join('state_wise_forms', 'state_wise_forms.state_id', '=', 'company_branch.branch_state_id')
                        ->join('states', 'states.id', '=', 'state_wise_forms.state_id')
                        ->leftJoin('pdf_registrations as pg', function ($join) {
                            $join->on('pg.branch_id', '=', 'company_branch.branch_entity_id')
                                ->where('pg.is_active', 1)
                                ->whereIn('pg.formtype', ['emppayregform'])
                                ->whereRaw('YEAR(pg.formdate) = YEAR(monthly_attendance_records.monthly_start_date)')
                                ->whereRaw('MONTH(pg.formdate) = MONTH(monthly_attendance_records.monthly_start_date)')
                                ->whereColumn('pg.state_id', 'state_wise_forms.state_id'); // ✅ Ensure state matches
                        })
                        ->where('monthly_attendance_records.is_active', 1)
                        ->where('state_wise_forms.form_prefix', 'like', '%__EP%');

                    // Apply branch filter
                    if (!empty($branchSelect)) {
                        $query->where('company_branch.branch_entity_id', $branchSelect);
                    }

                    // Apply state filter
                    if (!empty($state)) {
                        $query->where('company_branch.branch_state_id', $state);
                    }

                    // Select & group
                    $attendanceData = $query->select(
                            DB::raw('YEAR(monthly_attendance_records.monthly_start_date) as year'),
                            DB::raw('MONTH(monthly_attendance_records.monthly_start_date) as month'),
                            DB::raw('MONTHNAME(monthly_attendance_records.monthly_start_date) as month_name'),
                            'company_branch.branch_name',
                            'company_branch.branch_prefix',
                            'company_branch.branch_entity_id',
                            'states.state_name',
                            'states.id as state_id',
                            'state_wise_forms.form_prefix',
                            'state_wise_forms.form_name',
                            'pg.registered_url',
                            'pg.update_record_date',
                            'pg.insert_record_date'
                        )
                        ->groupBy(
                            DB::raw('YEAR(monthly_attendance_records.monthly_start_date)'),
                            DB::raw('MONTH(monthly_attendance_records.monthly_start_date)'),
                            'company_branch.branch_name',
                            'company_branch.branch_prefix',
                            'company_branch.branch_entity_id',
                            'states.state_name',
                            'states.id',
                            'state_wise_forms.form_prefix',
                            'state_wise_forms.form_name',
                            'pg.registered_url',
                            'pg.update_record_date',
                            'pg.insert_record_date'
                        )
                        ->orderBy('year')
                        ->orderBy('month')
                        ->get();

                    $data['LeaveAndHoliday'] = $attendanceData;

                    return view('admin-main-view', $data);
                }



        public function generateLeaveHoliday( $branch_entity_id, $year,$prefix, $state_id)
        {

            // Fetch the required data
            $detailsData = $this->LeaveHolidayFormData($branch_entity_id, $year, $state_id);
            // Fetch the active form details
            $stwa = StateWiseAllForms::where('state_id', $state_id)
                ->where('form_prefix', $prefix)
                ->where('is_active', 1)
                ->first();

            if (!$stwa) {
                return back()->withErrors(['error' => 'No active forms found for this state.']);
            }

            $form_name = $stwa->html_form_name;
            $directory_name = $stwa->directory_name;
            $pdfViewName = "{$directory_name}.{$form_name}";

            // Debugging: Ensure the view file exists
            if (!view()->exists($pdfViewName)) {
                return back()->withErrors(['error' => "The view '{$pdfViewName}' does not exist."]);
            }

            // Prepare data for PDF
            $data = [
                'details' => $detailsData,
                'page' => $pdfViewName,
                'is_pdf' => true,
            ];
            //dd($data);
            // Generate PDF using DomPDF
            $pdf = PDF::loadView($data['page'], $data)->setPaper('a4', 'landscape');

            // Return PDF as a stream
            return $pdf->stream('nf-form-report.pdf');
        }



        public function Processdfgeneratleaveholoday(Request $request)
        {
            $branchId = $request->branch_entity_id;
            $stateId  = $request->state_id;
            $year     = $request->year;

            // Validate inputs
            if (empty($branchId) || empty($stateId) || empty($year)) {
                return back()->withErrors(['error' => 'Branch, State, and Year are required.']);
            }

            // Fetch the required data
            $detailsData = $this->LeaveHolidayFormData($branchId, $year, $stateId);

            if (empty($detailsData)) {
                return back()->withErrors(['error' => 'No form data available for the given parameters.']);
            }

            // Fetch the active form details
            $form = $this->getFirstActiveAttendanceForm($stateId, "LB");
            if (!$form) {
                return back()->withErrors(['error' => 'No active forms found for this state.']);
            }

            $pdfViewName = "{$form->directory_name}.{$form->html_form_name}";

            // Generate PDF
            $pdfContent = PDF::loadView($pdfViewName, ['details' => $detailsData])
                ->setPaper('a4', 'landscape')
                ->output();

            $filename   = "leaveholidayform_{$branchId}_{$year}.pdf"; // fixed
            $folderPath = "state_{$stateId}/entity_{$branchId}/leaveholiday/"; // better naming

            // Upload PDF to S3
            $uploadedFiles = $this->S3FileUploadController->uploadRawFile([
                [
                    'content'       => $pdfContent,
                    'foldername'    => $folderPath,
                    'fileName'      => $filename,
                    'document_type' => 'LeaveHolidayForm',
                ]
            ], 'LeaveHolidayForm', $branchId);

            if (empty($uploadedFiles[0]['url'])) {
                return back()->withErrors(['error' => 'PDF upload to S3 failed.']);
            }

            $pdfPath = ltrim(parse_url($uploadedFiles[0]['url'], PHP_URL_PATH), '/');

            // Insert/Update DB
            $fromDate = "{$year}-00-00"; // ✅ valid date
            $registrationData = [
                'branch_id'          => $branchId,
                'formtype'           => 'leaveholidayform',
                'registered_url'     => $pdfPath,
                'state_id'           => $stateId,
                'formdate'           => $fromDate,
                'is_active'          => 1,
                'updated_at'         => now(),
            ];

            $existingPdf = DB::table('pdf_registrations')
                ->where('branch_id', $branchId)
                ->where('formtype', 'leaveholidayform')
                ->whereDate('formdate', $fromDate)
                ->first();

            if ($existingPdf) {
                $registrationData['update_record_date'] = null;
                DB::table('pdf_registrations')
                    ->where('pdf_registration_id', $existingPdf->pdf_registration_id)
                    ->update($registrationData);
            } else {
                $registrationData['created_at'] = now();
                $registrationData['insert_record_date'] = null;
                DB::table('pdf_registrations')->insert($registrationData);
            }

            return [
                'status'  => true,
                'message' => 'Leave Holiday Form PDF generated successfully.',
            ];
        }



     public function Processdfgeneratemppayreg(Request $request)
            {
                $branchId = $request->branch_entity_id;
                $stateId  = $request->state_id;
                $year     = $request->year;
                $month    = $request->month;

                // Validate inputs
                if (empty($branchId) || empty($stateId) || empty($year) || empty($month)) {
                    return back()->withErrors(['error' => 'Branch, State, Year, and Month are required.']);
                }

                // Fetch data
                $detailsData = $this->EmppaymentRegdata($branchId, $year, $month, $stateId);

                if (empty($detailsData)) {
                    return back()->withErrors(['error' => 'No data available for the given parameters.']);
                }

                // Fetch the active form
                $form = $this->getFirstActiveAttendanceForm($stateId, "EP");
                if (!$form) {
                    return back()->withErrors(['error' => 'No active forms found for this state.']);
                }

                $pdfViewName = "{$form->directory_name}.{$form->html_form_name}";

                // Generate PDF
                $pdfContent = PDF::loadView($pdfViewName, ['details' => $detailsData])
                    ->setPaper('a2', 'landscape')
                    ->output();

                $filename   = "emppayregform{$branchId}_{$year}_{$month}.pdf";
                $folderPath = "state_{$stateId}/entity_{$branchId}/emppayregform/";

                // Upload PDF to S3
                $uploadedFiles = $this->S3FileUploadController->uploadRawFile([
                    [
                        'content'       => $pdfContent,
                        'foldername'    => $folderPath,
                        'fileName'      => $filename,
                        'document_type' => 'emppayregform',
                    ]
                ], 'emppayregform', $branchId);

                if (empty($uploadedFiles[0]['url'])) {
                    return back()->withErrors(['error' => 'PDF upload to S3 failed.']);
                }

                $pdfPath = ltrim(parse_url($uploadedFiles[0]['url'], PHP_URL_PATH), '/');

                // Insert/Update DB
                $fromDate = "{$year}-{$month}-00"; // ✅ valid day
                $registrationData = [
                    'branch_id'      => $branchId,
                    'formtype'       => 'emppayregform',
                    'registered_url' => $pdfPath,
                    'state_id'       => $stateId,
                    'formdate'       => $fromDate,
                    'is_active'      => 1,
                    'updated_at'     => now(),
                ];

                $existingPdf = DB::table('pdf_registrations')
                    ->where('branch_id', $branchId)
                    ->where('formtype', 'emppayregform')
                    ->whereDate('formdate', $fromDate)
                    ->first();

                if ($existingPdf) {
                    $registrationData['update_record_date'] = null;
                    DB::table('pdf_registrations')
                        ->where('pdf_registration_id', $existingPdf->pdf_registration_id)
                        ->update($registrationData);
                } else {
                    $registrationData['created_at'] = now();
                    $registrationData['insert_record_date'] = null;
                    DB::table('pdf_registrations')->insert($registrationData);
                }

                return [
                    'status'  => true,
                    'message' => 'emppayregform PDF generated successfully.',
                ];
            }






    public function generateEmpReg( $branch_entity_id, $year, $month, $prefix, $state_id)
        {

            // Fetch the required data
            $detailsData = $this->EmppaymentRegdata($branch_entity_id, $year, $month,$state_id);
            // Fetch the active form details
            $stwa = StateWiseAllForms::where('state_id', $state_id)
                ->where('form_prefix', $prefix)
                ->where('is_active', 1)
                ->first();

            if (!$stwa) {
                return back()->withErrors(['error' => 'No active forms found for this state.']);
            }

            $form_name = $stwa->html_form_name;
            $directory_name = $stwa->directory_name;
            $pdfViewName = "{$directory_name}.{$form_name}";

            // Debugging: Ensure the view file exists
            if (!view()->exists($pdfViewName)) {
                return back()->withErrors(['error' => "The view '{$pdfViewName}' does not exist."]);
            }
            

            // Prepare data for PDF
            $data = [
                'details' => $detailsData,
                'page' => $pdfViewName,
                'is_pdf' => true,
            ];
            //dd($data);
            // Generate PDF using DomPDF
            $pdf = PDF::loadView($data['page'], $data)->setPaper('a2', 'landscape');

            // Return PDF as a stream
            return $pdf->stream('nf-form-report.pdf');
        }

        public function LeaveHolidayFormData($branchSelect, $year, $state_id)
        {
            // Step 1: Fetch attendance data
            $attendanceData = DB::table('monthly_attendance_records')
                ->join('emp_company_table', 'emp_company_table.emp_comapny_job_id', '=', 'monthly_attendance_records.employee_id')
                ->join('employee_personal_details', 'employee_personal_details.emp_per_id', '=', 'emp_company_table.employee_personal_id')
                ->join('company', 'company.company_id', '=', 'emp_company_table.company_id')
                ->join('company_branch', 'company_branch.branch_entity_id', '=', 'emp_company_table.company_branch_id')
                ->join('emp_jobs_dept_detail as ej', 'emp_company_table.employee_personal_id', '=', 'ej.employee_personal_id')
                ->leftJoin('states', 'company_branch.branch_state_id', '=', 'states.id')
                ->where('monthly_attendance_records.branch_entity_id', $branchSelect)
                ->where('monthly_attendance_records.is_active', 1)
                ->whereYear('monthly_attendance_records.monthly_start_date', $year)
                ->select([
                    DB::raw("CONCAT(
                        IFNULL(employee_personal_details.first_name, ''), ' ',
                        IFNULL(employee_personal_details.middle_name, ''), ' ',
                        IFNULL(employee_personal_details.last_name, '')
                    ) as fullname"),
                    'emp_company_table.employee_id',
                    'monthly_attendance_records.*',
                    'ej.esi_no',
                    'ej.group_date_of_joining',
                    'company.company_name',
                    'company_branch.branch_name',
                    'company_branch.branch_address',
                    'company_branch.branch_prefix',
                    'company_branch.location_code',
                    'states.state_name',
                    'states.id as state_id',
                ])
                ->get();

            // Step 2: Prepare common branch info
            $common = $attendanceData->first() ? collect([
                'company_name'   => $attendanceData->first()->company_name,
                'branch_name'    => $attendanceData->first()->branch_name,
                'branch_address' => $attendanceData->first()->branch_address,
                'branch_prefix'  => $attendanceData->first()->branch_prefix,
                'location_code'  => $attendanceData->first()->location_code,
                'state_name'     => $attendanceData->first()->state_name,
                'state_id'       => $attendanceData->first()->state_id,
            ]) : collect();

            // Step 3: Group by employee ID and process monthly data
            $grouped = $attendanceData
                ->groupBy('employee_id')
                ->map(function ($empRows, $empId) {
                    $first = $empRows->first();
                    $year = Carbon::parse($first->monthly_start_date)->format('Y');

                    $months = $empRows->sortBy(function ($row) {
                        return Carbon::parse($row->monthly_start_date)->month;
                    })->mapWithKeys(function ($row) {
                        $monthName = Carbon::parse($row->monthly_start_date)->format('F');

                        $dateOfApplicationSl = '';
                        $dateOfApplicationCl = '';
                        $dateOfApplicationNfh = '';

                        $rawDates = $row->date_of_application_status ?? '';
                        $splitDates = explode(',', $rawDates);

                        foreach ($splitDates as $line) {
                            $parts = array_map('trim', explode('=', $line));
                            if (count($parts) === 2) {
                                $key = strtolower($parts[0]);
                                $value = $parts[1];

                                if ($key === 'sl_date') {
                                    $dateOfApplicationSl = $value;
                                } elseif ($key === 'cl_date') {
                                    $dateOfApplicationCl = $value;
                                } elseif ($key === 'nfh_date') {
                                    $dateOfApplicationNfh = $value;
                                }
                            }
                        }

                        return [$monthName => [
                            'attendance'                     => $row,
                            'DATE_OF_APPLICATION_SL'         => $dateOfApplicationSl,
                            'DATE_OF_APPLICATION_CL'         => $dateOfApplicationCl,
                            'DATE_OF_APPLICATION_NFH'        => $dateOfApplicationNfh,
                            'DATE_OF_APPLICATION_STATUS'     => $row->date_of_application_status ?? '',
                            'LEAVE_DUE_AT_BEGINNING_OF_YEAR' => $row->leave_due_at_beginning_of_year ?? '',
                            'REMARKS'                         => $row->remarks ?? '',
                        ]];
                    });

                    return [
                        'fullname'        => $first->fullname,
                        'date_of_joining' => $first->group_date_of_joining ?? '',
                        'esi_covered'     => $first->esi_no ? 'Yes' : 'No',
                        'year'            => $year,
                        'months'          => $months,
                    ];
                });

            // Step 4: Final result structure
            $finalData = [
                'branchData' => $common,
                'data'       => $grouped,
            ];

            return $finalData;
        }



public function EmppaymentRegdata($branchSelect, $year, $month, $state_id)
{
    // Step 1: Fetch monthly attendance and employee/pay details
    $attendanceData = DB::table('monthly_attendance_records')
        ->join('emp_company_table', 'emp_company_table.emp_comapny_job_id', '=', 'monthly_attendance_records.employee_id')
        ->join('pay_register', 'pay_register.employee_id', '=', 'monthly_attendance_records.employee_id')
        ->join('sub_pay_reg', 'sub_pay_reg.pay_reg_id', '=', 'pay_register.pay_reg_id')
        ->join('employee_personal_details', 'employee_personal_details.emp_per_id', '=', 'emp_company_table.employee_personal_id')
        ->join('company', 'company.company_id', '=', 'emp_company_table.company_id')
        ->join('company_entity', 'company_entity.company_id', '=', 'company.company_id')
        ->join('emp_jobs_dept_detail', 'emp_jobs_dept_detail.employee_personal_id', '=', 'employee_personal_details.emp_per_id')
        ->join('company_branch', 'company_branch.company_entity_id', '=', 'company_entity.company_entity_id')
        ->join('emp_jobs_dept_detail as ej', 'emp_company_table.employee_personal_id', '=', 'ej.employee_personal_id')
        ->leftJoin('states', 'company_branch.branch_state_id', '=', 'states.id')
        ->where('monthly_attendance_records.branch_entity_id', $branchSelect)
        ->where('monthly_attendance_records.is_active', 1)
        ->whereYear('monthly_attendance_records.monthly_start_date', $year)
        ->whereMonth('monthly_attendance_records.monthly_start_date', $month)
        ->where('states.id', $state_id)
        ->select([
            DB::raw("CONCAT(IFNULL(employee_personal_details.first_name, ''), ' ', IFNULL(employee_personal_details.middle_name, ''), ' ', IFNULL(employee_personal_details.last_name, '')) as fullname"),
            'employee_personal_details.father_name',
            'emp_jobs_dept_detail.*',
            'sub_pay_reg.*',
            'emp_company_table.employee_id',
            'monthly_attendance_records.*',
            DB::raw('YEAR(monthly_attendance_records.monthly_start_date) as year'),
            DB::raw('MONTH(monthly_attendance_records.monthly_start_date) as month'),
            DB::raw('MONTHNAME(monthly_attendance_records.monthly_start_date) as month_name'),
            'ej.esi_no',
            'ej.group_date_of_joining',
            'company.company_name',
            'company_entity.nature_of_work',
            'company_branch.branch_name',
            'company_branch.branch_address',
            'company_branch.branch_prefix',
            'company_branch.location_code',
            'states.state_name',
            'states.id as state_id',
        ])
        ->orderBy('year')
        ->orderBy('month')
        ->get();

    // Step 2: Attach daily attendance for each employee
    foreach ($attendanceData as $employee) {
        $dailyAttendance = DB::table('daily_attendance_register')
            ->where('employee_id', $employee->employee_id)
            ->whereMonth('attendance_date', $month)
            ->whereYear('attendance_date', $year)
            ->select('attendance_date', 'attendance_status')
            ->get();

        $employee->daily_attendance = $dailyAttendance;
    }

    // Step 3: Collect common branch info
    $common = $attendanceData->first() ? collect([
        'branch_name'    => $attendanceData->first()->branch_name,
        'branch_address' => $attendanceData->first()->branch_address,
        'location_code'  => $attendanceData->first()->location_code,
        'state_name'     => $attendanceData->first()->state_name,
        'nature_of_work' => $attendanceData->first()->nature_of_work,
    ]) : collect();

    // Step 4: Group data by employee
    $grouped = $attendanceData->groupBy('employee_id')->map(function ($empRows, $empId) {
        $first = $empRows->first();
        $fatherName = $first->father_name ?? 'NIL';
        $dateOfJoining = $first->group_date_of_joining ?? 'NIL';

        $months = $empRows->sortBy(function ($row) {
            return Carbon::parse($row->monthly_start_date)->month;
        })->mapWithKeys(function ($row) {
            $monthName = Carbon::parse($row->monthly_start_date)->format('F');

            // ✅ Calculate leave counts from daily attendance
            $leaveTypesUsed = ['CL' => 0, 'SL' => 0, 'PL' => 0];
            if (!empty($row->daily_attendance)) {
                foreach ($row->daily_attendance as $day) {
                    if (in_array($day->attendance_status, ['CL', 'SL', 'PL'])) {
                        $leaveTypesUsed[$day->attendance_status]++;
                    }
                }
            }

            $plUsed = $leaveTypesUsed['PL'];
            $leaveDuePl = 0;          // Optionally fetch from database if required
            $carryForwardLeave = 0;   // Optionally fetch from database if required
            $totalEntitledPL = $leaveDuePl + $carryForwardLeave;
            $plBalance = max($totalEntitledPL - $plUsed, 0);

            // ✅ Calculate shift hours
            $shiftStart = $row->shift_start_time ?: '09:00';
            $shiftEnd = $row->shift_end_time ?: '17:30';
            try {
                $start = Carbon::createFromFormat('H:i', $shiftStart);
                $end = Carbon::createFromFormat('H:i', $shiftEnd);
                if ($end->lessThan($start)) $end->addDay();
                $totalMinutes = $start->diffInMinutes($end);
                $hours = floor($totalMinutes / 60);
                $minutes = $totalMinutes % 60;
                $totalHoursFormatted = "{$hours} hours {$minutes} minutes";

                $lunchFrom = $start->copy()->addHours(4)->format('H:i');
                $lunchTo = $start->copy()->addHours(4)->addMinutes(30)->format('H:i');
            } catch (\Exception $e) {
                $totalHoursFormatted = "NIL";
                $lunchFrom = $lunchTo = 'NIL';
            }

            return [$monthName => [
                'attendance'           => $row,
                'fullname'             => $row->fullname ?? 'NIL',
                'father_name'          => $row->father_name ?? 'NIL',
                'date_of_joining'      => $row->group_date_of_joining ?? 'NIL',
                'month_year'           => $monthName . ' & ' . Carbon::parse($row->monthly_start_date)->format('Y'),
                'monthly_start_date'   => $row->monthly_start_date ? Carbon::parse($row->monthly_start_date)->format('d-m-Y') : 'NIL',
                'monthly_end_date'     => $row->monthly_end_date ? Carbon::parse($row->monthly_end_date)->format('d-m-Y') : 'NIL',
                'shift_start_time'     => $shiftStart,
                'shift_end_time'       => $shiftEnd,
                'total_hours_worked'   => $totalHoursFormatted,
                'lunch_from'           => $lunchFrom,
                'lunch_to'             => $lunchTo,
                'total_break_hours'    => $row->total_break_hours ?? 'NIL',
                'total_ot_hours'       => $row->TOTAL_OT_HOURS_WORKED ?? 'NIL',
                'EARNED_WAGES_TOTAL'   => $row->EARNED_WAGES_TOTAL ?? 'NIL',
                'NET_PAYABLE'          => $row->NET_PAYABLE ?? 'NIL',
                'WAGE_DUE'             => $row->WAGE_DUE ?? '0',
                'OT_ARREARS'           => $row->OT_ARREARS ?? '0',
                'other_allowance_due'  => $row->other_allowance_due ?? '0',
                'total_due'            => $row->total_due ?? '0',
                'OTHER_DEDUCTION'      => $row->OTHER_DEDUCTION ?? 0,
                'DEDUCTIONS_TOTAL'     => $row->DEDUCTIONS_TOTAL ?? 0,
                'SAL_ADV'              => $row->SAL_ADV ?? 0,
                'SAL_ADV_DATE'         => $row->SAL_ADV_DATE ?? 'NIL',
                'alldecution'          => ($row->FINES ?? 0) + ($row->DAMAGES_LOSS ?? 0) + ($row->DEDUCTIONS_TOTAL ?? 0),
                'DATE_OF_PAYMENT'      => $row->DATE_OF_PAYMENT ?? 'NIL',
                'REMARKS'              => $row->REMARKS ?? 'NIL',

                // ✅ Leave info from daily attendance
                'LEAVE_CL_USED'        => $leaveTypesUsed['CL'],
                'LEAVE_SL_USED'        => $leaveTypesUsed['SL'],
                'LEAVE_PL_USED'        => $plUsed,
                'PL_ENTITLED'          => $leaveDuePl,
                'PL_CARRY_FORWARD'     => $carryForwardLeave,
                'PL_TOTAL_ENTITLED'    => $totalEntitledPL,
                'PL_BALANCE'           => $plBalance,
            ]];
        });

        $firstMonth = $months->first();

        return [
            'fullname'           => $first->fullname,
            'date_of_joining'    => $dateOfJoining,
            'father_name'        => $fatherName,
            'month_year'         => $firstMonth['month_year'] ?? '',
            'EARNED_WAGES_TOTAL' => $firstMonth['EARNED_WAGES_TOTAL'] ?? '',
            'months'             => $months,
        ];
    });

    return [
        'branchData' => $common,
        'data'       => $grouped,
    ];
}

        public function nfFormData($branchSelect, $year, $month, $state_id)
        {
            // Get branch info
            $branchData = DB::table('company')
                ->join('company_entity', 'company.company_id', '=', 'company_entity.company_id')
                ->join('company_branch', 'company_entity.company_entity_id', '=', 'company_branch.branch_entity_id')
                ->join('states', 'company_branch.branch_state_id', '=', 'states.id')
                ->where('company_branch.branch_entity_id', $branchSelect)
                ->where('company_branch.branch_state_id', $state_id)
                ->select(
                    'company_branch.branch_name',
                    'company_branch.branch_address',
                    'states.state_name',
                    'company_branch.location_code'
                )
                ->first();

            // Main attendance query
            $attendanceData = DB::table('monthly_attendance_records')
                ->join('emp_company_table', 'emp_company_table.emp_comapny_job_id', '=', 'monthly_attendance_records.employee_id')
                ->join('employee_personal_details', 'employee_personal_details.emp_per_id', '=', 'emp_company_table.employee_personal_id')
                ->join('company', 'company.company_id', '=', 'emp_company_table.company_id')
                ->join('company_branch', 'company_branch.branch_entity_id', '=', 'emp_company_table.company_branch_id')
                ->join('emp_jobs_dept_detail as ej', 'emp_company_table.employee_personal_id', '=', 'ej.employee_personal_id')
                ->leftJoin('designation', 'designation.designation_id', '=', 'ej.designation')
                ->leftJoin('states', 'company_branch.branch_state_id', '=', 'states.id')
                ->leftJoin('daily_attendance_register', function ($join) use ($month, $year) {
                    $join->on('daily_attendance_register.employee_id', '=', 'monthly_attendance_records.employee_id')
                        ->whereMonth('daily_attendance_register.attendance_date', $month)
                        ->whereYear('daily_attendance_register.attendance_date', $year);
                })
                ->leftJoin('master_holidays', function ($join) use ($month, $year) {
                    $join->on('master_holidays.state_id', '=', 'states.id')
                        ->on(DB::raw('MONTH(master_holidays.date)'), '=', DB::raw($month))
                        ->on(DB::raw('YEAR(master_holidays.date)'), '=', DB::raw($year));
                })
                ->where('monthly_attendance_records.branch_entity_id', $branchSelect)
                ->where('monthly_attendance_records.is_active', 1)
                ->whereMonth('monthly_attendance_records.monthly_start_date', $month)
                ->whereYear('monthly_attendance_records.monthly_start_date', $year)
                ->select(
                    DB::raw("CONCAT(
                        IFNULL(employee_personal_details.first_name, ''), ' ',
                        IFNULL(employee_personal_details.middle_name, ''), ' ',
                        IFNULL(employee_personal_details.last_name, '')
                    ) as fullname"),
                    'emp_company_table.employee_id',
                    'monthly_attendance_records.id',
                    'monthly_attendance_records.*',
                    'daily_attendance_register.*',
                    'company.company_name',
                    'company_branch.branch_name',
                    'company_branch.branch_address',
                    'company_branch.branch_prefix',
                    'company_branch.location_code',
                    'states.state_name',
                    'employee_personal_details.father_name',
                    'states.id',
                    'designation.designation_name',
                    DB::raw('GROUP_CONCAT(
                        DISTINCT CONCAT(
                            DATE_FORMAT(master_holidays.date, "%d-%m-%Y"), " - ",
                            master_holidays.holiday_name, " - ",
                            master_holidays.holiday_type
                        ) 
                        ORDER BY master_holidays.date ASC SEPARATOR ", "
                    ) as holiday_details')
                )
                ->groupBy('emp_company_table.employee_id')
                ->get();

            // Process each employee's holiday classification
            foreach ($attendanceData as $data) {
                $holidayClassification = [];

                if (!empty($data->holiday_details)) {
                    $holidays = explode(', ', $data->holiday_details);

                    foreach ($holidays as $holidayDetail) {
                        $holidayParts = explode(' - ', $holidayDetail);

                        if (count($holidayParts) !== 3) continue;

                        list($holidayDate, $holidayName, $holidayType) = $holidayParts;
                        $holidayDateObj = \DateTime::createFromFormat('d-m-Y', trim($holidayDate));

                        if (!$holidayDateObj) continue;

                        $formattedHoliday = $holidayDateObj->format('Y-m-d'); // match DB format

                        // JSON column check (if daily attendance is JSON)
                        $attendanceStatus = null;

                        if (!empty($data->attendance_status)) {
                            $statusArray = json_decode($data->attendance_status, true);
                            if (is_array($statusArray) && isset($statusArray[$formattedHoliday])) {
                                $attendanceStatus = $statusArray[$formattedHoliday];
                            }
                        }

                        if (in_array($attendanceStatus, ['H', 'W/D', 'W/H', 'N/E'])) {
                            $holidayClassification[$formattedHoliday] = $attendanceStatus;
                        }
                    }
                }

                $data->holiday_classification = $holidayClassification;
            }

            return [
                'attendanceData' => $attendanceData,
                'branchData'     => $branchData,
            ];
        }


public function generatenfpdf( $branch_entity_id, $year, $month,$prefix, $state_id)
{
    // Fetch the required data
    $detailsData = $this->nfFormData($branch_entity_id, $year, $month, $state_id);
    // Fetch the active form details
    $stwa = StateWiseAllForms::where('state_id', $state_id)
        ->where('form_prefix', $prefix)
        ->where('is_active', 1)
        ->first();

    if (!$stwa) {
        return back()->withErrors(['error' => 'No active forms found for this state.']);
    }

    $form_name = $stwa->html_form_name;
    $directory_name = $stwa->directory_name;
    $pdfViewName = "{$directory_name}.{$form_name}";

    // Debugging: Ensure the view file exists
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
    $pdf = PDF::loadView($data['page'], $data)->setPaper('a4', 'landscape');

    // Return PDF as a stream
    return $pdf->stream('nf-form-report.pdf');
}

            public function Processdfgeneratenfform(Request $request)
            {
                // dd($request->all()); // For debugging

                $branchId  = $request->branch_entity_id;
                $stateId   = $request->state_id;
                $startDate = $request->start_date;

                // Validate inputs
                if (empty($branchId) || empty($stateId) || empty($startDate)) {
                    return back()->withErrors(['error' => 'Branch, State, and Start Date are required.']);
                }

                $dateObj   = Carbon::parse($startDate);
                $year      = $dateObj->year;
                $month     = $dateObj->format('m');
                $yearMonth = $dateObj->format('Y-m');

                // Fetch required data
                $detailsData = $this->nfFormData($branchId, $year, $month, $stateId);

                // Fetch the active form details
                $form = $this->getFirstActiveAttendanceForm($stateId, "NF");
                if (!$form) {
                    return back()->withErrors(['error' => 'No active forms found for this state.']);
                }

                $pdfViewName = "{$form->directory_name}.{$form->html_form_name}";

                // Generate PDF
                $pdfContent = PDF::loadView($pdfViewName, ['details' => $detailsData])
                    ->setPaper('a4', 'landscape')
                    ->output();

                $filename   = "nf_{$branchId}_{$year}_{$month}.pdf";
                $folderPath = "state_{$stateId}/entity_{$branchId}/accident/";

                // Upload PDF to S3
                $uploadedFiles = $this->S3FileUploadController->uploadRawFile([
                    [
                        'content'       => $pdfContent,
                        'foldername'    => $folderPath,
                        'fileName'      => $filename,
                        'document_type' => 'nfform',
                    ]
                ], 'NFForm', $branchId);

                if (empty($uploadedFiles[0]['url'])) {
                    return back()->withErrors(['error' => 'PDF upload to S3 failed.']);
                }

                $pdfPath = ltrim(parse_url($uploadedFiles[0]['url'], PHP_URL_PATH), '/');

                // Insert/Update DB
                $fromDate = "{$year}-{$month}-00"; // ✅ use day as 01, not 00
                $registrationData = [
                    'branch_id'          => $branchId,
                    'formtype'           => 'nfform',
                    'registered_url'     => $pdfPath,
                    'state_id'           => $stateId,
                    'formdate'           => $fromDate,
                    'is_active'          => 1,
                    'updated_at'         => now(),
                    'update_record_date' => null,
                    'insert_record_date' => null
                ];

                $existingPdf = DB::table('pdf_registrations')
                    ->where('branch_id', $branchId)
                    ->where('formtype', 'nfform')
                    ->whereDate('formdate', $fromDate)
                    ->first();

                if ($existingPdf) {
                    DB::table('pdf_registrations')
                        ->where('pdf_registration_id', $existingPdf->pdf_registration_id)
                        ->update($registrationData);
                } else {
                    $registrationData['created_at'] = now();
                    DB::table('pdf_registrations')->insert($registrationData);
                }

                return [
                    'status'  => true,
                    'message' => 'NF Form PDF generated successfully.',
                ];
            }



public function statewiseallforms($state_id = null, $branchSelect = null)
    {

    $StateWiseAllForms = StateWiseAllForms::join('company_branch', 'state_wise_forms.state_id', '=', 'company_branch.branch_state_id')
        ->leftJoin('states', 'states.id', '=', 'company_branch.branch_state_id')
        ->where('state_wise_forms.is_active', 1)
        ->where('company_branch.is_active', 1);

        if ($state_id) {
            $StateWiseAllForms->where('company_branch.branch_state_id', $state_id);
        }

        if ($branchSelect) {
            $StateWiseAllForms->where('company_branch.branch_entity_id', $branchSelect);
        }
        $StateWiseAllForms = $StateWiseAllForms->distinct()
        ->get()
        ->groupBy('state_id')
        ->map(function ($forms) {
            return $forms->map(function ($form) {
                return [
                    'form_name'         => $form->form_name,
                    'view_file_name'    => $form->view_file_name,
                    'under_the_form_id' => $form->under_the_form_id,
                    'form_prefix'       => $form->form_prefix,
                    'branch_name'       => $form->branch_name,
                    'branch_prefix'     => $form->branch_prefix,
                    'branch_entity_id'  => $form->branch_entity_id,
                    'branch_state_id'   => $form->branch_state_id,
                    'state_name'        => $form->state_name,
                ];
            });
        })->values();

        return $StateWiseAllForms;
    }


    public function calculateTotalOvertime($attendanceData)
{
    $totalOvertimeMinutes = 0;

    foreach ($attendanceData as $employee) {
        // Handle object or array input
        $overtimeWorked = is_array($employee) ? ($employee['total_ot_hours_worked'] ?? '') : ($employee->total_ot_hours_worked ?? '');

        if (!$overtimeWorked) {
            continue; // Skip if empty/null
        }

        // Normalize input
        $overtimeWorked = strtolower($overtimeWorked); // Ensure lowercase for matching
        // Extract hours and minutes using regex
        preg_match('/(\d+)\s*[-]?\s*hour/', $overtimeWorked, $hoursMatches);
        preg_match('/(\d+)\s*[-]?\s*minute/', $overtimeWorked, $minutesMatches);

        $hours = isset($hoursMatches[1]) ? (int) $hoursMatches[1] : 0;
        $minutes = isset($minutesMatches[1]) ? (int) $minutesMatches[1] : 0;

        $totalOvertimeMinutes += ($hours * 60) + $minutes;
    }

    $totalOvertimeHours = floor($totalOvertimeMinutes / 60);
    $remainingMinutes = $totalOvertimeMinutes % 60;

    return "{$totalOvertimeHours} hours {$remainingMinutes} minutes";
}



}
