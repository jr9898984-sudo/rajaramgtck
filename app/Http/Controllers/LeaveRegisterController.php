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
use Illuminate\Support\Facades\Log;

use Carbon\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Http\Request;
use Barryvdh\DomPDF\Facade\Pdf;

class LeaveRegisterController extends Controller
{
    protected $CompanyHierarchyController;
    protected $GeographicEntityController;

    public function __construct(
        GeographicEntityController $GeographicEntityController,
        CompanyHierarchyController $CompanyHierarchyController,
        S3FileUploadController $S3FileUploadController

    ) {
        $this->GeographicEntityController = $GeographicEntityController;
        $this->CompanyHierarchyController = $CompanyHierarchyController;
        $this->S3FileUploadController = $S3FileUploadController;

    }




    public function leaveRegisterDataOLD(Request $request = null, $returnDataOnly = false)
    {
        $data['page'] = "leaveRegister.leave_register_list";
        $data['StatesData'] = $this->CompanyHierarchyController->getStateWiseCompanyHierarchy();

        $state = $request?->input('state');

        $branch = $request->query('branch', null);

        $data['companies'] = $this->CompanyHierarchyController->getCompanyHierarchy();
        // Fetch company hierarchy

        // Start the query for fetching the attendance data
        $query = AttendanceRegister::join('emp_company_table', 'emp_company_table.employee_personal_id', '=', 'monthly_attendance_records.employee_id')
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
                'states.id as state_id',
                DB::raw('YEAR(monthly_attendance_records.monthly_start_date) as year')
            );

        // if ($branchSelect) {
        //     $query->where('company_branch.branch_entity_id', $branchSelect);
        $branch = $request->query('branch', null);
        // Apply branch filter if provided
        if ($branch) {
            $query->where('monthly_attendance_records.branch_entity_id', $branch);
        }

        if (!empty($state)) {
            $query->where('company_branch.branch_state_id', $state);
        }
        $query->groupBy(
            'company.company_id',
            'monthly_attendance_records.employee_id',
            DB::raw('YEAR(monthly_attendance_records.monthly_start_date)')
        );
        // Execute query and get results
        $attendanceData = $query->get();
        // dd($attendanceData);
        // Fetch state-wise form prefixes
        $stateIds = $attendanceData->pluck('state_id')->toArray();

        $forms = StateWiseAllForms::where(function ($query) {
            $query->where('form_prefix', 'LIKE', 'LH%')
                ->orWhere('form_prefix', 'LIKE', 'LR%');
        })
            ->select('state_id', 'form_prefix', 'form_name', 'view_file_name')
            ->get()
            ->groupBy('state_id');

        $data['leave_register'] = $attendanceData->groupBy('state_id')->map(function ($branches, $stateId) use ($forms) {
            // Skip if state has no KALH or KALR forms
            if (!isset($forms[$stateId]) || $forms[$stateId]->isEmpty()) {
                return null; // skip this state
            }

            $stateForms = $forms[$stateId];
            $stateName = $branches->first()->state_name;

            return [
                'state_id' => $stateId,
                'state_name' => $stateName,
                'branches' => $branches->groupBy('branch_entity_id')->map(function ($branchData) use ($stateForms, $stateId, $stateName) {
                    return $branchData->map(function ($child) use ($stateForms, $stateId, $stateName) {
                        $monthlyStartDate = Carbon::parse($child->monthly_start_date);

                        return [
                            'fullname' => $child->fullname,
                            'form_prefix' => $stateForms->pluck('form_prefix')->toArray(),
                            'form_name' => $stateForms->pluck('form_name')->toArray(),
                            'branch_entity_id' => $child->branch_entity_id,
                            'branch_name' => $child->branch_name,
                            'branch_prefix' => $child->branch_prefix,
                            'month_year' => $monthlyStartDate,
                            'month' => $monthlyStartDate->format('m'),
                            'year' => $monthlyStartDate->format('Y'),
                            'state_id' => $stateId,
                            'state_name' => $stateName,
                            'employee_id' => $child->employee_id,
                            'forms' => $stateForms,
                        ];
                    });
                }),
            ];
        })->filter(); // Remove null states

        if ($returnDataOnly) {
            return $data['leave_register'];
        }

        return view('admin-main-view', $data);
    }

    public function leaveRegisterAllStatesExceptKarnataka(Request $request = null, $returnDataOnly = false)
    {
        // Set page data
        $data['page'] = "leaveRegister.leave_register_list";
        $data['StatesData'] = $this->CompanyHierarchyController->getStateWiseCompanyHierarchy();

        $query = AttendanceRegister::join('emp_company_table', 'emp_company_table.employee_personal_id', '=', 'monthly_attendance_records.employee_id')
            ->join('employee_personal_details', 'employee_personal_details.emp_per_id', '=', 'emp_company_table.employee_personal_id')
            ->join('company', 'company.company_id', '=', 'emp_company_table.company_id')
            ->join('company_branch', 'company_branch.branch_entity_id', '=', 'emp_company_table.company_branch_id')
            ->join('states', 'company_branch.branch_state_id', '=', 'states.id')
            ->join('state_wise_forms', 'state_wise_forms.state_id', '=', 'states.id') // Add the join for state_wise_forms
            ->where('monthly_attendance_records.is_active', 1)
            ->where('states.state_name', '!=', 'Karnataka') // Exclude Karnataka state
            ->whereNotIn('state_wise_forms.form_prefix', ['KALR', 'KALH'])->select(
                'emp_company_table.employee_id',
                'monthly_attendance_records.attendance_reg_id',
                'monthly_attendance_records.monthly_start_date',
                'company_branch.branch_name',
                'company_branch.branch_entity_id',
                'company_branch.branch_prefix',
                'states.state_name',
                'states.id as state_id',
                'state_wise_forms.form_name', // You can select any columns from the state_wise_forms table you need
                'state_wise_forms.form_prefix' // Example column from state_wise_forms
            );
        $query->groupBy(
            'company.company_id',
            'company_branch.branch_entity_id',
            DB::raw('YEAR(monthly_attendance_records.monthly_start_date)'),
            DB::raw('MONTH(monthly_attendance_records.monthly_start_date)')
        );

        $attendanceData = $query->get();

        // dd($attendanceData);
        // Fetch forms excluding those with form_prefix containing 'KALR' or 'KALH' (i.e., Karnataka forms)
        $forms = StateWiseAllForms::where(function ($query) {
            // Fetch all forms with 'LH' or 'LR' in form_prefix
            $query->where('form_prefix', 'LIKE', '%LH%')
                ->orWhere('form_prefix', 'LIKE', '%LR%');
        })
            ->whereNotIn('form_prefix', ['KALR', 'KALH']) // Exclude KALR and KALH
            ->select('state_id', 'form_prefix', 'form_name', 'view_file_name')
            ->get()
            ->groupBy('state_id');

        // dd($forms);

        // Merge attendance data with the forms based on the state
        $data['leave_register'] = $attendanceData->groupBy('state_id')->map(function ($branches, $stateId) use ($forms) {
            // Get forms for the state, excluding KALR and KALH
            $stateForms = $forms[$stateId] ?? collect();
            $stateName = $branches->first()->state_name;

            // Return data for the state
            return [
                'state_id' => $stateId,
                'state_name' => $stateName,
                'branches' => $branches->groupBy('branch_entity_id')->map(function ($branchData) use ($stateForms, $stateId, $stateName) {
                    return $branchData->map(function ($child) use ($stateForms, $stateId, $stateName) {
                        $monthlyStartDate = Carbon::parse($child->monthly_start_date);

                        // Return the attendance data and forms for each branch
                        return [
                            'fullname' => $child->fullname,
                            'form_prefix' => $stateForms->pluck('form_prefix')->toArray(),
                            'form_name' => $stateForms->pluck('form_name')->toArray(),
                            'branch_entity_id' => $child->branch_entity_id,
                            'branch_name' => $child->branch_name,
                            'branch_prefix' => $child->branch_prefix,
                            'month_year' => $monthlyStartDate,
                            'month' => $monthlyStartDate->format('m'),
                            'year' => $monthlyStartDate->format('Y'),
                            'state_id' => $stateId,
                            'state_name' => $stateName,
                            'employee_id' => $child->employee_id,
                            'forms' => $stateForms,
                        ];
                    });
                }),
            ];
        })->filter();

        if ($returnDataOnly) {
            return $data['leave_register'];
        }

        return view('admin-main-view', $data);
    }

    public function combinedLeaveRegister(Request $request)
    {
        // Step 1: Get base data (companies + forms)
        $karnatakaData = $this->leaveRegisterData($request, true); // Returns ['companies' => [...], 'forms' => [...]];

        // Step 2: Get attendance year/month per branch
        $yearData = DB::table('daily_attendance_register as a')
            ->join('emp_company_table as ec', 'a.employee_id', '=', 'ec.employee_personal_id')
            ->join('company_branch as cb', 'ec.company_branch_id', '=', 'cb.branch_entity_id')
            ->select(
                'ec.company_entity_id',
                'ec.company_id',
                'ec.company_branch_id',
                'cb.branch_state_id as state_id',
                DB::raw('DATE_FORMAT(a.attendance_date,"%m-%Y") as attendance_year_month'),
                DB::raw('YEAR(a.attendance_date) as attendance_year')
            )
            ->distinct()
            ->get();

        // Step 3: Group attendance by branch_id
        $grouped = $yearData->groupBy('company_branch_id')->map(function ($items) {
            return [
                'branch_id' => $items->first()->company_branch_id,
                'entity_id' => $items->first()->company_entity_id,
                'company_id' => $items->first()->company_id,
                'state_id' => $items->first()->state_id,
                'attendance_month_year' => $items->pluck('attendance_year_month')->unique()->sort()->values()->all(),
            ];
        })->values();

        $formsByState = $karnatakaData['forms']; // array: [state_id => [forms]]

        $branchIds = $grouped->keys();
        $pdfQuery = \DB::table('pdf_registrations')
            ->whereIn('branch_id', $branchIds)
            ->whereIn('formtype', ['KALH', 'KALR', 'TNLR'])
            ->get()
            ->groupBy(function ($item) {
                return $item->branch_id;
            })
            ->map(function ($branchGroup) {
                return $branchGroup->groupBy('formtype');
            });


        // Build attendanceMap with form_type and month_year_dropdown
        $attendanceMap = collect($grouped)->mapWithKeys(function ($item) use ($formsByState, $pdfQuery) {
            $branchId = $item['branch_id'];
            $stateId = $item['state_id'];
            $formTypes = [];


            if ($stateId && isset($formsByState[$stateId])) {
                foreach ($formsByState[$stateId] as $form) {
                    $formType = [];
                    $type = $form['form_prefix'] ?? $form->form_prefix ?? null;

                    if ($type) {
                        $formType['type']['name'] = $type;
                        $formType['type']['month_year_dropdown'] = collect($item['attendance_month_year'])->map(function ($val) use ($pdfQuery, $branchId, $type) {
                            // Convert '01-2025' to '2025-01-00'
                            $parts = explode('-', $val);
                            $formdate = $parts[1] . '-' . $parts[0] . '-00';

                            $pdfs = $pdfQuery->get($branchId)?->get($type);
                            $pdf = null;
                            if ($pdfs) {
                                $pdf = $pdfs->first(function ($pdf) use ($formdate) {
                                    return $pdf->formdate === $formdate;
                                });
                            }
                            return [
                                'month' => $val,
                                'url' => $pdf ? ($pdf->registered_url ?? null) : null
                            ];
                        })->all();
                        $formType['type']['form_name'] = $form['form_name'] ?? $form->form_name ?? null;
                        $formType['type']['function_url_name'] = $form['function_url_name'] ?? $form->function_url_name ?? null;
                        $formType['type']['view_file_name'] = $form['view_file_name'] ?? $form->view_file_name ?? null;
                    }

                    $formTypes[] = $formType;
                }
            }
            $item['form_type'] = $formTypes;

            // Fetch all pdf_registrations for this branch and form_prefixes
            return [$branchId => $item];
        });


        // Step 4: Loop through companies → entities → branches

        foreach ($karnatakaData['companies'] as &$company) {
            foreach ($company['entities'] as &$entity) {
                foreach ($entity['branches'] as &$branch) {
                    $branchId = $branch['company_branch_id'];
                    // Set attendance to the form_type array or empty array if not found
                    $branch['attendance'] = $attendanceMap[$branchId]['form_type'] ?? [];
                }
                unset($branch);
            }
            unset($entity);
        }

        return view('admin-main-view', [
            'page' => 'leaveRegister.form_h_f_view',
            'companies' => $karnatakaData['companies'],
            'StatesData' => $this->CompanyHierarchyController->getStateWiseCompanyHierarchy(),
        ]);
    }



    public function leaveRegisterData(Request $request = null, $returnDataOnly = false)
    {
        $forms = StateWiseAllForms::where(function ($query) {
            $query->orWhere('form_prefix', 'LIKE', '%LH%')
                ->orWhere('form_prefix', 'LIKE', '%LR%');

        })
            ->select('state_id', 'form_prefix', 'form_name', 'view_file_name', 'function_url_name')
            ->get()
            ->groupBy('state_id')->toArray();
        return ['companies' => $this->CompanyHierarchyController->getCompanyHierarchy(), 'forms' => $forms];
    }

    public function combinedLeaveRegisterOLD(Request $request)
    {
        $karnatakaData = $this->leaveRegisterData($request, true);
        $otherStatesData = $this->leaveRegisterAllStatesExceptKarnataka($request, true);

        $combined = $karnatakaData->mergeRecursive($otherStatesData);

        return view('admin-main-view', [
            'page' => 'leaveRegister.leave_register_list',
            'leave_register' => $combined,
            'StatesData' => $this->CompanyHierarchyController->getStateWiseCompanyHierarchy(),
        ]);
    }


    public function fetchLeaveRegisterformI($branchSelect, $year, $month)
    {
        $formattedMonth = str_pad($month, 2, '0', STR_PAD_LEFT);

        // 1. Get Monthly Attendance Records
        $monthlyRecords = DB::table('monthly_attendance_records')
            ->join('emp_company_table', 'emp_company_table.employee_personal_id', '=', 'monthly_attendance_records.employee_id')
            ->join('employee_personal_details', 'employee_personal_details.emp_per_id', '=', 'emp_company_table.employee_personal_id')
            ->join('company', 'company.company_id', '=', 'emp_company_table.company_id')
            ->join('company_branch', 'company_branch.branch_entity_id', '=', 'emp_company_table.company_branch_id')
            ->join('emp_jobs_dept_detail as ej', 'emp_company_table.employee_personal_id', '=', 'ej.employee_personal_id')
            ->leftJoin('designation', 'designation.designation_id', '=', 'ej.designation')
            ->leftJoin('states', 'company_branch.branch_state_id', '=', 'states.id')
            ->where('monthly_attendance_records.branch_entity_id', $branchSelect)
            ->whereYear('monthly_attendance_records.monthly_start_date', $year)
            ->whereMonth('monthly_attendance_records.monthly_start_date', $month)
            ->where('monthly_attendance_records.is_active', 1)
            ->select(
                DB::raw("CONCAT(
                    IFNULL(employee_personal_details.first_name, ''), ' ',
                    IFNULL(employee_personal_details.middle_name, ''), ' ',
                    IFNULL(employee_personal_details.last_name, '')
                ) as fullname"),
                'emp_company_table.employee_id',
                'monthly_attendance_records.id as attendance_reg_id',
                'monthly_attendance_records.*',
                'company.company_name',
                'company.prefix',
                'company_branch.branch_name',
                'company_branch.emp_name',
                'company_branch.location_code',
                'company_branch.branch_address',
                'states.state_name',
                'states.id as state_id',
                'employee_personal_details.father_name',
                'employee_personal_details.gender',
                'ej.group_date_of_joining',
                'designation.designation_name'
            )
            ->orderBy('monthly_attendance_records.monthly_start_date')
            ->get();

        if ($monthlyRecords->isEmpty()) {
            return collect(); // Return empty collection if no records
        }

        $employeeIds = $monthlyRecords->pluck('employee_id')->unique()->toArray();

        $dailyRecords = DB::table('daily_attendance_register')
            ->whereIn('employee_id', $employeeIds)
            ->whereYear('attendance_date', $year)
            ->whereMonth('attendance_date', $month)
            ->get()
            ->groupBy('employee_id');

        // 3. Combine Monthly and Daily Attendance
        $combined = $monthlyRecords->map(function ($record) use ($dailyRecords) {
            $daily = $dailyRecords[$record->employee_id] ?? collect();

            // Count types of leaves in daily records
            $cl_count = $daily->where('attendance_status', 'CL')->count();
            $sl_count = $daily->where('attendance_status', 'SL')->count();
            $pl_count = $daily->where('attendance_status', 'PL')->count();

            return [
                'employee_id' => $record->employee_id,
                'employee_name' => $record->fullname,
                'designation' => $record->designation_name,
                'company_name' => $record->company_name,
                'branch_name' => $record->branch_name,
                'location_code' => $record->location_code,
                'branch_address' => $record->branch_address,
                'state_name' => $record->state_name,
                'father_name' => $record->father_name,
                'gender' => $record->gender,
                'date_of_joining' => $record->group_date_of_joining,
                'monthly_start_date' => \Carbon\Carbon::parse($record->monthly_start_date)->format('d-m-Y'),
                'monthly_end_date' => \Carbon\Carbon::parse($record->monthly_end_date)->format('d-m-Y'),
                'no_of_payable_days' => $record->no_of_payable_days,

                'cl_count' => $cl_count,
                'sl_count' => $sl_count,
                'pl_count' => $pl_count,
                'daily_attendance' => $daily->map(function ($d) {
                    return [
                        'date' => $d->attendance_date,
                        'status' => $d->attendance_status,
                    ];
                })->values(),
            ];
        });

        return $combined;
    }

    public function fetchLeaveRegister($branchSelect, $employeeId, $year, $month)
    {
        // Build date range for the selected year and month

        $startDate = date('Y-m-01', strtotime("$year-$month-01"));
        $endDate = date('Y-m-t', strtotime("$year-$month-01"));

        // Get employees who have monthly attendance records in the selected month and branch
        $getEmpForSelectedMonth = \DB::table('monthly_attendance_records as ar')
            ->where('ar.branch_entity_id', $branchSelect)
            
            ->whereBetween('ar.monthly_start_date', [$startDate, $endDate])
            ->select('ar.employee_id')

            ->get();

        $employeeIds = $getEmpForSelectedMonth->pluck('employee_id')->unique()->toArray();

        $startDateDailyAttendance = date('Y-01-01', strtotime("$year-$month-01"));
        $endDateDailyAttendance = date('Y-m-t', strtotime("$year-$month-01"));


        $attendance = DB::table('monthly_attendance_records')
            ->join('emp_company_table', 'emp_company_table.employee_personal_id', '=', 'monthly_attendance_records.employee_id')
            ->join('employee_personal_details', 'employee_personal_details.emp_per_id', '=', 'emp_company_table.employee_personal_id')
            ->join('company', 'company.company_id', '=', 'emp_company_table.company_id')
            ->join('company_branch', 'company_branch.branch_entity_id', '=', 'emp_company_table.company_branch_id')
            ->join('emp_jobs_dept_detail as ej', 'emp_company_table.employee_personal_id', '=', 'ej.employee_personal_id')
            ->leftJoin('designation', 'designation.designation_id', '=', 'ej.designation')
            ->leftJoin('states', 'company_branch.branch_state_id', '=', 'states.id')
            ->where('monthly_attendance_records.branch_entity_id', $branchSelect)
            ->whereBetween('monthly_attendance_records.monthly_start_date', [$startDateDailyAttendance, $endDateDailyAttendance])
            ->whereIn('monthly_attendance_records.employee_id', $employeeIds)
            ->where('monthly_attendance_records.is_active', 1)
            ->when($employeeId != 0, function ($query) use ($employeeId) {
                return $query->where('emp_company_table.employee_id', $employeeId);
            })
            ->select(
                DB::raw("CONCAT(
                        IFNULL(employee_personal_details.first_name, ''), ' ',
                        IFNULL(employee_personal_details.middle_name, ''), ' ',
                        IFNULL(employee_personal_details.last_name, '')
                    ) as fullname"),
                'emp_company_table.employee_id',
                'emp_company_table.employee_personal_id',
                'monthly_attendance_records.id',
                'monthly_attendance_records.monthly_start_date',
                'monthly_attendance_records.monthly_end_date',
                'company.company_name',
                'company_branch.branch_name',
                'company_branch.branch_address',
                'company.prefix',
                'company_branch.emp_name',
                'company_branch.location_code',
                'states.state_name',
                'states.id as state_id',
                'employee_personal_details.father_name',
                'employee_personal_details.gender',
                'ej.group_date_of_joining',
                'designation.designation_name'
            )
            ->orderBy('monthly_attendance_records.monthly_start_date')
            ->get();

        $grouped = [];

        foreach ($attendance as $row) {



            $empId = $row->employee_personal_id;
            $month = date('m', strtotime($row->monthly_start_date));
            $year = date('Y', strtotime($row->monthly_start_date));

            // Get PL and SL leave counts and dates for this employee/month/year
            $leaveData = \DB::table('daily_attendance_register')
                ->where('employee_id', $empId)
                ->whereMonth('attendance_date', $month)
                ->whereYear('attendance_date', $year)
                ->whereIn('attendance_status', ['PL', 'S'])
                ->select('attendance_status', 'attendance_date')
                ->get();

            $plDates = $leaveData->where('attendance_status', 'PL')->pluck('attendance_date')->map(function($d) {
                return date('d-m-Y', strtotime($d));
            })->toArray();
            $slDates = $leaveData->where('attendance_status', 'S')->pluck('attendance_date')->map(function($d) {
                return date('d-m-Y', strtotime($d));
            })->toArray();

            $plCount = count($plDates);
            $slCount = count($slDates);
            $plDatesStr = implode(',', $plDates);
            $slDatesStr = implode(',', $slDates);



            // Directly join employee_leave_balances to company_leave_policies and leave_types
            $leaveBalances = \DB::table('employee_leave_balances as elb')
                ->join('company_leave_policies as clp', 'elb.company_leave_policy_id', '=', 'clp.id')
                ->join('leave_types as lt', 'clp.leave_type_id', '=', 'lt.id')
                ->where('elb.employee_personal_id', $empId)
                ->where('elb.month', $month)
                ->where('elb.year', $year)
                ->select('lt.name as leave_type_name', 'elb.balance')
                ->get();

            $annualCredited = $leaveBalances->where('leave_type_name', 'Annual')->sum('balance');
            $casualCredited = $leaveBalances->where('leave_type_name', 'Casual')->sum('balance');

            if (!isset($grouped[$empId])) {
                $grouped[$empId] = [
                    'employee_id' => $row->employee_id,
                    'fullname' => $row->fullname,
                    'company_name' => $row->company_name,
                    'branch_name' => $row->branch_name,
                    'branch_address' => $row->branch_address,
                    'prefix' => $row->prefix,
                    'emp_name' => $row->emp_name,
                    'location_code' => $row->location_code,
                    'state_name' => $row->state_name,
                    'state_id' => $row->state_id,
                    'father_name' => $row->father_name,
                    'gender' => $row->gender,
                    'group_date_of_joining' => $row->group_date_of_joining,
                    'designation_name' => $row->designation_name,
                    'attendance_records' => []
                ];
            }

            $earnedCredited = $annualCredited;

            $grouped[$empId]['attendance_records'][] = [
                'attendance_reg_id' => $row->id,
                'monthly_start_date' => $row->monthly_start_date,
                'monthly_end_date' => $row->monthly_end_date,
                'pl_count' => $plCount,
                'sl_count' => $slCount,
                'pl_dates' => $plDatesStr,
                'sl_dates' => $slDatesStr,
                'earned_credited' => $earnedCredited,
                'casual_credited' => $casualCredited,
            ];
        }

        return array_values($grouped); // Reset array keys
    }


    public function Processdfgenerateformh(Request $request)
    {
        $branch_wise_downoload = $request->input('branch_wise_downoload', 0); // default 0 if not passed

        $branchId = $request->input('branch_entity_id');
        $stateId = $request->input('state_id');
        $employeeId = $request->input('employee_id'); // Default to 0 if not provided
        $date = $request->input('year');
        $month = $request->input('month');
        $formType = isset($month_name) && $month_name ? "lwfform_{$month_name}" : "lwfform";

        // Validate inputs
        if (!$branchId || !$stateId || !$date || !$month) {
            return back()->withErrors(['error' => 'Invalid input data.']);
        }


        // Fetch Attendance/Leave Register Data
        $detailsData = $this->fetchLeaveRegister($branchId, $employeeId, $date, $month);


          if ((int)$branch_wise_downoload === 1 && empty($detailsData)) {
                    // Fetch single object if no data
                    $detailsDataObj = $this->getCompanyData($stateId, $branchId)->first();

                    // Wrap in collection and normalize to array
                    $detailsData = collect([$detailsDataObj])
                        ->map(fn($item) => isset($item->items[0]) ? (array) $item->items[0] : (array) $item)
                        ->toArray();
                } else {
                    // If detailsData already exists, convert to collection
                    $detailsData = collect($detailsData);
                }

                // 2. Prepare data for PDF view
                $data = [
                    'details' => $detailsData,
                    'year' => $date,
                ];

            // Get active form for Leave Register Form H
        $form = $this->getFirstActiveAttendanceForm($stateId, "LH");
        if (!$form) {
            return back()->withErrors(['error' => 'No active forms found for this state.']);
        }

        $pdfViewName = "{$form->directory_name}.{$form->html_form_name}";

        // Extract year from input date
        $year = \Carbon\Carbon::parse($date)->year;

        // Generate PDF
        $pdfContent = \PDF::loadView($pdfViewName, $data)
            ->setPaper('a3', 'landscape')
            ->output();

        $filename = "{$month}_{$year}.pdf";
        $folderPath = "state/{$stateId}/{$branchId}/{$formType}/";

        // Upload to S3
        $uploadedFiles = $this->S3FileUploadController->uploadRawFile([
            [
                'content' => $pdfContent,
                'foldername' => $folderPath,
                'fileName' => $filename,
                'document_type' => $formType,
            ]
        ], $formType, $branchId);

        
            if ((int)$branch_wise_downoload === 1) {
                    return $uploadedFiles;
            }else{
        if (empty($uploadedFiles[0]['url'])) {
            return back()->withErrors(['error' => 'PDF upload to S3 failed.']);
        }

        $pdfUrl = $uploadedFiles[0]['url'];
        $pdfPath = ltrim(parse_url($pdfUrl, PHP_URL_PATH), '/');

        // Store formdate as YYYY-MM-00
        $fromdate = "{$year}-{$month}-00";

        // Check if the PDF record already exists
        $existingPdf = DB::table('pdf_registrations')
            ->where('branch_id', $branchId)
            ->where('formtype', $formType)
            ->where('formdate', $fromdate)
            ->first();

        $registrationData = [
            'branch_id' => $branchId,
            'formtype' => $formType,
            'registered_url' => $pdfPath,
            'state_id' => $stateId,
            'formdate' => $fromdate,
            'is_active' => 1,
            'updated_at' => now(),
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

        return [
            'status' => true,
            'message' => 'Leave Register Form H generated successfully.',
        ];
    }
}





    public function Processdfgenerateformf(Request $request)
    {
        $branch_wise_downoload = $request->input('branch_wise_downoload', 0); // default 0 if not passed
        $branchId = $request->input('branch_entity_id');
        $stateId = $request->input('state_id');
        $employeeId = $request->input('employee_id'); // Default to 0 if not provided
        $date = $request->input('year');
        $month = $request->input('month');
        $month_name = $request->input('month_name');
        $formType = isset($month_name) && $month_name ? "lwfform_{$month_name}" : "lwfform";


        // Validate inputs
        if (!$branchId || !$stateId || !$date || !$month) {
            return back()->withErrors(['error' => 'Invalid input data.']);
        }

        // 1. Fetch Attendance/Leave Register Data
        $detailsData = $this->fetchLeaveRegister($branchId, $employeeId, $date, $month);
        if ((int)$branch_wise_downoload === 1 && empty($detailsData)) {
                    // Fetch single object if no data
                    $detailsDataObj = $this->getCompanyData($stateId, $branchId)->first();

                    // Wrap in collection and normalize to array
                    $detailsData = collect([$detailsDataObj])
                        ->map(fn($item) => isset($item->items[0]) ? (array) $item->items[0] : (array) $item)
                        ->toArray();
                } else {
                    // If detailsData already exists, convert to collection
                    $detailsData = collect($detailsData);
                }

                // 2. Prepare data for PDF view
                $data = [
                    'details' => $detailsData,
                    'year' => $date,
                ];


        // 3. Get the active attendance form for this state
        $form = $this->getFirstActiveAttendanceForm($stateId, "LR");
        if (!$form) {
            return back()->withErrors(['error' => 'No active forms found for this state.']);
        }

        $pdfViewName = "{$form->directory_name}.{$form->html_form_name}";

        // 4. Extract year from the input date
        $year = Carbon::parse($date)->year;

        // 5. Generate PDF
        $pdfContent = \PDF::loadView($pdfViewName, $data)
            ->setPaper('a3', 'landscape')
            ->output();

        $filename = "{$month}_{$year}.pdf";
        $folderPath = "state/{$stateId}/{$branchId}/Lrlwf/";

        // 6. Upload PDF to S3
        $uploadedFiles = $this->S3FileUploadController->uploadRawFile([
            [
                'content' => $pdfContent,
                'foldername' => $folderPath,
                'fileName' => $filename,
                'document_type' => $formType,
            ]
        ], $formType, $branchId);

         if ((int)$branch_wise_downoload === 1) {
                    return $uploadedFiles;
            }else{
        if (empty($uploadedFiles[0]['url'])) {
            return back()->withErrors(['error' => 'PDF upload to S3 failed.']);
        }

        $pdfUrl = $uploadedFiles[0]['url'];
        $pdfPath = ltrim(parse_url($pdfUrl, PHP_URL_PATH), '/');

        // 7. Store formdate in YYYY-MM-00 format
        $fromdate = "{$year}-{$month}-00";


        // 8. Check if the PDF record already exists
        $existingPdf = DB::table('pdf_registrations')
            ->where('branch_id', $branchId)
            ->where('formtype', $formType)
            ->where('formdate', $fromdate)
            ->first();

        // 9. Prepare registration data
        $registrationData = [
            'branch_id' => $branchId,
            'formtype' => $formType,
            'registered_url' => $pdfPath,
            'state_id' => $stateId,
            'formdate' => $fromdate,
            'is_active' => 1,
            'updated_at' => now(),
            'update_record_date' => null,
            'insert_record_date' => null
        ];

        // 10. Insert or update record
        if ($existingPdf) {
            DB::table('pdf_registrations')
                ->where('pdf_registration_id', $existingPdf->pdf_registration_id)
                ->update($registrationData);
        } else {
            $registrationData['created_at'] = now();
            DB::table('pdf_registrations')->insert($registrationData);
        }

        // 11. Return success response
        return [
            'status' => true,
            'message' => 'Leave Register Form F generated successfully.',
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




    public function generateLeaveRegisterFormI($name, $branchId, $stateId, $year, $month)
    {
        // Step 1: Fetch Data
        $detailsData = $this->fetchLeaveRegisterformI($branchId, $year, $month);
        // Step 2: Ensure it's a collection
        $detailsData = collect($detailsData);
        // Step 3: Handle empty data
        if ($detailsData->isEmpty()) {
            return back()->withErrors(['error' => 'No records found for the given date range.']);
        }

        // Step 4: Get the state form details
        $stateForm = StateWiseAllForms::where('state_id', $stateId)
            ->where('form_prefix', 'LIKE', '%LR%') // Adjust form prefix if needed
            ->where('is_active', 1)
            ->first();

        if (!$stateForm) {
            return back()->withErrors(['error' => 'No active leave form found for this state.']);
        }

        // Step 5: Prepare Blade view path
        $templateName = "{$stateForm->directory_name}.{$stateForm->html_form_name}";

        // Step 6: Prepare data for the view
        $data = [
            'details' => $detailsData,
            'page' => $templateName,
            'is_pdf' => true,
            'month' => $month,
            'year' => $year,
            'branch_id' => $branchId
        ];
        // dd($data);

        // Step 7: Generate and return the PDF
        $pdf = \PDF::loadView($templateName, $data)
            ->setPaper('a2', 'landscape');

        return $pdf->stream('leave-register-form.pdf');
    }




    //  public function generateLeaveRegisterFormI($name, $branchId, $stateId, $date, $month)
    // {
    //     // // Fetch Attendance/Leave Register Data
    //      $detailsData = $this->fetchLeaveRegister($branchId, 0, $date,$month);
    //     //  dd(   $detailsData );

    //     // // Check if no records are found
    //      if (empty($detailsData)) {
    //        return back()->withErrors(['error' => 'No records found for the given date range.']);
    //  }

    //     // // Convert to collection if not already
    //      $detailsData = collect($detailsData);

    //     // // Filter data for selected month

    //     // // Optionally: filter data for year (if needed)
    //      $filteredDataYearly = $detailsData; // Adjust if you want to filter yearly


    //     $stateForm = StateWiseAllForms::where('state_id', $stateId)
    //         ->where('form_prefix', 'LIKE', '%LR%') // Adjust as needed
    //         ->where('is_active', 1)
    //         ->first();

    //     if (!$stateForm) {
    //         return back()->withErrors(['error' => 'No active leave form found for this state.']);
    //     }

    //     // Form view name from database
    //     $templateName = "{$stateForm->directory_name}.{$stateForm->html_form_name}";

    //     // Prepare data for the PDF
    //     $data = [
    //          'details' => $filteredDataYearly,
    //         'page' => $templateName,
    //         'is_pdf' => true,
    //     ];

    //     // Generate PDF
    //     $pdf = PDF::loadView($templateName, $data)->setPaper('a3', 'landscape');

    //     return $pdf->stream('leave-register-form.pdf');
    // }



    private function calculatePL($detailsData, $month, $employeeId, $previousMonthPLBalances, $previousMonthSLBalances, $previousMonthCLBalances)
    {
        $leaveResults = [];
        $employeePLBalances = $previousMonthPLBalances;
        $employeeSLBalances = $previousMonthSLBalances;
        $employeeCLBalances = $previousMonthCLBalances;

        // Sort detailsData by start date to ensure correct order
        $sortedDetails = $detailsData->sortBy('monthly_start_date');

        foreach ($sortedDetails as $detail) {
            $startDate = Carbon::parse($detail['monthly_start_date']);
            $currentMonth = $startDate->format('m');
            $empDetails = json_decode($detail['emp_details'], true);
            $empId = $detail['employee_id'];

            // Initialize balances if not set
            if (!isset($employeePLBalances[$empId])) {
                $employeePLBalances[$empId] = 0;
            }
            if (!isset($employeeSLBalances[$empId])) {
                $employeeSLBalances[$empId] = 0; // No +1, carry forward only
            }
            if (!isset($employeeCLBalances[$empId])) {
                $employeeCLBalances[$empId] = 0; // No +1, carry forward only
            }

            // 🚨 **Correct SL & CL Calculation**
            if ($currentMonth == "01") {
                // Reset SL & CL in January
                $slBalance = 1;
                $clBalance = 1;
            } else {
                // Carry forward SL & CL balances from previous month (NO ADDITION)
                $slBalance = $employeeSLBalances[$empId] ?? 0;
                $clBalance = $employeeCLBalances[$empId] ?? 0;
            }

            // Leave Counters
            $totalWorkedDays = 0;
            $totalPLDays = 0;
            $totalSLDays = 0;
            $totalCLDays = 0;
            $totalLeaveDays = 0;

            // Count leave types and worked days
            foreach ($empDetails as $date => $status) {
                if ($status === "P") {
                    $totalWorkedDays++;
                } elseif ($status === "PL") {
                    $totalPLDays++;
                    $totalLeaveDays++;
                } elseif ($status === "SL") {
                    $totalSLDays++;
                    $totalLeaveDays++;
                } elseif ($status === "CL") {
                    $totalCLDays++;
                    $totalLeaveDays++;
                }
            }

            // Calculate Earned Leave (EL)
            $earnedLeave = 0;
            if ($totalWorkedDays >= 30) {
                $earnedLeave = 1.5;
            } elseif ($totalWorkedDays >= 20) {
                $earnedLeave = 1;
            }

            // Adjust PL Balance (Carry Forward from Previous Month)
            $plBalance = ($employeePLBalances[$empId] ?? 0) + $earnedLeave - $totalPLDays;

            // 🚨 **Deduct SL & CL from Carried Forward Balance (NO ADDITION)**
            $slBalance -= $totalSLDays;
            $clBalance -= $totalCLDays;

            // 🚨 **Negative Balances Allowed**
            // Store new balances for carry forward
            $employeePLBalances[$empId] = $plBalance;
            $employeeSLBalances[$empId] = $slBalance; // **Negative values are possible**
            $employeeCLBalances[$empId] = $clBalance; // **Negative values are possible**

            // Store leave result
            $leaveResults[] = [
                'employee_id' => $empId,
                'month' => $currentMonth,
                'pl_balance' => $plBalance,
                'sl_balance' => $slBalance, // ✅ Now properly carries forward without +1
                'cl_balance' => $clBalance, // ✅ Now properly carries forward without +1
                'total_worked_days' => $totalWorkedDays,
                'total_leave_days' => $totalLeaveDays, // Total leave taken (PL+SL+CL)
                'total_pl_days' => $totalPLDays,
                'total_sl_days' => $totalSLDays,
                'total_cl_days' => $totalCLDays,
                'earned_leave' => $earnedLeave,
            ];
        }

        return [$leaveResults, $employeePLBalances];
    }



            public function Processdfgenerateformx(Request $request)
            {
                $branch_wise_downoload = $request->input('branch_wise_downoload', 0); // default 0 if not passed
                $branchId = $request->input('branch_entity_id');
                $stateId = $request->input('state_id');
                $employeeId = $request->input('employee_id'); // Default to 0 if not provided
                $year = $request->input('year');
                $month = $request->input('month');
                $formType = isset($month_name) && $month_name ? "lwfform_{$month_name}" : "lwfform";

                // Validate inputs
                if (!$branchId || !$stateId || !$year || !$month) {
                    return back()->withErrors(['error' => 'Invalid input data.']);
                }

                            // 1. Fetch Attendance Data for the selected month/year
                $detailsData = $this->fetchLeaveRegisterFormX($branchId, $year, $month);
                $daysInMonth = \Carbon\Carbon::create($year, $month, 1)->daysInMonth;

                // Helper to create empty monthly attendance
                $emptyMonthlyAttendance = function() use ($daysInMonth) {
                    $attendance = [];
                    for ($i = 1; $i <= $daysInMonth; $i++) {
                        $attendance[$i] = 0;
                    }
                    return $attendance;
                };

                if ((int)$branch_wise_downoload === 1 && empty($detailsData)) {
                    // Fetch single object if no data
                    $detailsDataObj = collect($this->getCompanyDetails($stateId, $branchId))
                        ->map(fn($item) => array_merge((array) $item, [
                            'monthly_start_date' => \Carbon\Carbon::create($year, $month, 1)->format('Y-m-d'),
                            'employee_data' => [] // ensure employee_data exists
                        ]))
                        ->first();

                    // Wrap in collection and normalize to array
                    $detailsData = collect([$detailsDataObj])
                        ->map(fn($item) => isset($item->items[0]) ? (array) $item->items[0] : (array) $item)
                        ->toArray();

                    $monthName = \Carbon\Carbon::createFromFormat('m', $month)->format('F');

                    // Prepare structured data using Collections correctly
                    $tnDetails = collect()->put($monthName, collect($detailsData)->map(function($companyData) use ($daysInMonth, $emptyMonthlyAttendance) {
                        if (!empty($companyData['employee_data']) && is_array($companyData['employee_data'])) {
                            foreach ($companyData['employee_data'] as $empId => $empData) {
                                $empData = array_merge($emptyMonthlyAttendance(), $empData ?? []);
                                ksort($empData);
                                $companyData['employee_data'][$empId] = $empData;
                            }
                        }
                        return $companyData;
                    })->toArray());

                    $data = [
                        'tnDetails' => $tnDetails,
                        'month' => $monthName,
                    ];

                } else {
                    // ELSE part: remain exactly as your original code
                    $detailsData = collect($detailsData);

                    // 2. Get month name
                    $monthName = \Carbon\Carbon::createFromFormat('m', $month)->format('F');

                    $filteredDetailsData = collect($detailsData); // no filtering, keep all data

                    $data = [
                        'tnDetails' => $filteredDetailsData->values(),
                        'month' => $monthName,
                    ];
                }

                        // 5. Get active form for Leave Register Form X
                $form = $this->getFirstActiveAttendanceForm($stateId, "LR"); // Adjust form type if needed
                if (!$form) {
                    return back()->withErrors(['error' => 'No active forms found for this state.']);
                }

                $pdfViewName = "{$form->directory_name}.{$form->html_form_name}";

                // 6. Generate PDF
                $pdfContent = \PDF::loadView($pdfViewName, $data)
                    ->setPaper('a3', 'landscape')
                    ->output();

                $filename = "{$month}_{$year}.pdf";
                $folderPath = "state/{$stateId}/{$branchId}/{$formType}/";

                // 7. Upload to S3
                $uploadedFiles = $this->S3FileUploadController->uploadRawFile([
                    [
                        'content' => $pdfContent,
                        'foldername' => $folderPath,
                        'fileName' => $filename,
                        'document_type' => $formType,
                    ]
                ], $formType, $branchId);

                if ((int)$branch_wise_downoload === 1) {
                            return $uploadedFiles;
                    }else{
                if (empty($uploadedFiles[0]['url'])) {
                    return back()->withErrors(['error' => 'PDF upload to S3 failed.']);
                }

                $pdfUrl = $uploadedFiles[0]['url'];
                $pdfPath = ltrim(parse_url($pdfUrl, PHP_URL_PATH), '/');

                // 8. Store formdate as YYYY-MM-00
                $fromdate = "{$year}-{$month}-00";


                // 9. Check if the PDF record already exists
                $existingPdf = DB::table('pdf_registrations')
                    ->where('branch_id', $branchId)
                    ->where('formtype', $formType)
                    ->where('formdate', $fromdate)
                    ->first();

                // 10. Prepare registration data
                $registrationData = [
                    'branch_id' => $branchId,
                    'formtype' => $formType,
                    'registered_url' => $pdfPath,
                    'state_id' => $stateId,
                    'formdate' => $fromdate,
                    'is_active' => 1,
                    'updated_at' => now(),
                    'update_record_date' => null,
                    'insert_record_date' => null
                ];

                // 11. Insert or update record
                if ($existingPdf) {
                    DB::table('pdf_registrations')
                        ->where('pdf_registration_id', $existingPdf->pdf_registration_id)
                        ->update($registrationData);
                } else {
                    $registrationData['created_at'] = now();
                    DB::table('pdf_registrations')->insert($registrationData);
                }

                // 12. Return success response
                return [
                    'status' => true,
                    'message' => 'Leave Register Form X generated successfully.',
                ];
            }
        }




    public function fetchLeaveRegisterFormX($branchSelect, $year)
    {
        $employees = DB::table('monthly_attendance_records')
            ->join('emp_company_table', 'emp_company_table.employee_personal_id', '=', 'monthly_attendance_records.employee_id')
            ->join('employee_personal_details', 'employee_personal_details.emp_per_id', '=', 'emp_company_table.employee_personal_id')
            ->join('company', 'company.company_id', '=', 'emp_company_table.company_id')
            ->join('company_branch', 'company_branch.branch_entity_id', '=', 'emp_company_table.company_branch_id')
            ->join('emp_jobs_dept_detail as ej', 'emp_company_table.employee_personal_id', '=', 'ej.employee_personal_id')
            ->leftJoin('designation', 'designation.designation_id', '=', 'ej.designation')
            ->leftJoin('sub_pay_reg', 'sub_pay_reg.employee_id', '=', 'emp_company_table.employee_id')
            ->leftJoin('pay_register', 'sub_pay_reg.pay_reg_id', '=', 'pay_register.pay_reg_id')
            ->leftJoin('maternity_benefit', 'monthly_attendance_records.employee_id', '=', 'maternity_benefit.employee_id')
            ->leftJoin('states', 'company_branch.branch_state_id', '=', 'states.id')
            ->where('monthly_attendance_records.branch_entity_id', $branchSelect)
            ->whereYear('monthly_attendance_records.monthly_start_date', $year)
            ->where(function ($query) use ($branchSelect, $year) {
                $query->whereNull('maternity_benefit.employee_id')
                    ->orWhere(function ($q) use ($branchSelect, $year) {
                        $q->where('maternity_benefit.branch_entity_id', $branchSelect)
                            ->whereYear('maternity_benefit.maternity_start_date', $year)
                            ->where('maternity_benefit.is_active', 1);
                    });
            })
            ->where('monthly_attendance_records.is_active', 1)
            ->select(
                DB::raw("CONCAT(
                        IFNULL(employee_personal_details.first_name, ''), ' ',
                        IFNULL(employee_personal_details.middle_name, ''), ' ',
                        IFNULL(employee_personal_details.last_name, '')
                    ) as fullname"),
                'emp_company_table.employee_id',
                'monthly_attendance_records.present',
                'monthly_attendance_records.absent',
                'monthly_attendance_records.leaves',
                'monthly_attendance_records.holiday',
                'monthly_attendance_records.no_of_payable_days',
                'monthly_attendance_records.id as attendance_reg_id',
                'monthly_attendance_records.monthly_start_date',
                'monthly_attendance_records.monthly_end_date',
                'company.company_name',
                'company_branch.branch_entity_id',
                'company_branch.branch_name',
                'company_branch.branch_address',
                'company_branch.emp_name',
                'company_branch.location_code',
                'states.state_name',
                'states.id as state_id',
                'sub_pay_reg.GRATUITY_AMOUNT',
                'maternity_benefit.maternity_start_date',
                'maternity_benefit.pregnancy_proof_date',
                'maternity_benefit.proof_of_delivery_date',
                'maternity_benefit.subsequent_payment_date',
                'maternity_benefit.subsequent_amount_paid',
                'maternity_benefit.benefit_amount_paid',
                'maternity_benefit.wages_paid_date',
                'maternity_benefit.wages_paid_sec_9',
                'maternity_benefit.wages_paid_sec_10'
            )
            ->orderBy('monthly_attendance_records.monthly_start_date')
            ->get();

        // Count employees per branch
        $employeesPerBranch = $employees
            ->groupBy('branch_entity_id')
            ->map(function ($group) {
                return $group->pluck('employee_id')->unique()->count();
            });

        $leaveDataByMonth = [];
        $plCarryForward = [];

        foreach ($employees as $employee) {
            $monthName = Carbon::parse($employee->monthly_start_date)->format('F');
            $monthIndex = Carbon::parse($employee->monthly_start_date)->format('n');
            $empId = $employee->employee_id;

            $pl_previous = $plCarryForward[$empId] ?? 0;

            // CL carry forward logic
            if ($monthIndex == 1) {
                $cl_previous = 1;
            } else {
                $prevMonthName = Carbon::parse($employee->monthly_start_date)->subMonth()->format('F');
                $cl_previous = ($leaveDataByMonth[$prevMonthName][$empId]['cl_balance_end_of_month'] ?? 0) + 1;
            }

            // Leave logic based on attendance
            $present = $employee->present ?? 0;
            $leaves = $employee->leaves ?? 0;

            $pl_earned = 1; // monthly earned PL
            $cl_used = $leaves;
            $pl_balance_end_of_month = $pl_previous + $pl_earned;
            $cl_balance_end_of_month = $cl_previous - $cl_used;

            $plCarryForward[$empId] = $pl_balance_end_of_month;
            $nominationReceived = ($employeesPerBranch[$employee->branch_entity_id] > 10) ? 'Yes' : 'No';

            $leaveDataByMonth[$monthName][$empId] = [
                'employee_id' => $empId,
                'fullname' => $employee->fullname,
                'maternity_start_date' => $employee->maternity_start_date,
                'pregnancy_proof_date' => $employee->pregnancy_proof_date,
                'proof_of_delivery_date' => $employee->proof_of_delivery_date,
                'subsequent_payment_date' => $employee->subsequent_payment_date,
                'subsequent_amount_paid' => $employee->subsequent_amount_paid,
                'benefit_amount_paid' => $employee->benefit_amount_paid,
                'wages_paid_date' => $employee->wages_paid_date,
                'wages_paid_sec_9' => $employee->wages_paid_sec_9,
                'wages_paid_sec_10' => $employee->wages_paid_sec_10,
                'company_name' => $employee->company_name,
                'branch_name' => $employee->branch_name,
                'branch_address' => $employee->branch_address,
                'emp_name' => $employee->emp_name,
                'location_code' => $employee->location_code,
                'state_name' => $employee->state_name,
                'state_id' => $employee->state_id,
                'attendance_reg_id' => $employee->attendance_reg_id,
                'monthly_start_date' => $employee->monthly_start_date,
                'monthly_end_date' => $employee->monthly_end_date,
                'gratuity_amount' => $employee->GRATUITY_AMOUNT,
                'nomination_received' => $nominationReceived,

                // Attendance Summary
                'present' => $present,
                'absent' => $employee->absent ?? 0,
                'leaves' => $leaves,
                'holiday' => $employee->holiday ?? 0,
                'payable_days' => $employee->no_of_payable_days ?? 0,

                // Leave Calculations
                'pl_earned' => $pl_earned,
                'pl_balance_end_of_month' => $pl_balance_end_of_month,
                'cl_balance_end_of_month' => $cl_balance_end_of_month,
            ];
        }

        return $leaveDataByMonth;
    }


    public function calculateLeaveFromJSON($empDetails, $pl_previous, $cl_previous)
    {
        $totalDaysWorked = 0;
        $plDays = 0;
        $clDays = 0;
        $slDays = 0;

        $nonPayable = ['A', 'L', '0', 'E'];
        $halfDayStatuses = ['P/A', 'A/P', 'H/P', 'P/H', 'P:A', 'A:P'];

        foreach ($empDetails as $date => $status) {
            if (!in_array($status, $nonPayable)) {
                $totalDaysWorked += in_array($status, $halfDayStatuses) ? 0.5 : 1;
            }

            if ($status === 'PL') {
                $plDays++;
            } elseif ($status === 'CL') {
                $clDays++;
            } elseif ($status === 'SL') {
                $slDays++;
            }
        }

        $pl_earned = ($totalDaysWorked >= 30) ? 1.5 : (($totalDaysWorked >= 20) ? 1 : 0);
        $pl_balance_end = $pl_previous + $pl_earned - $plDays;

        // ✅ SL reduces CL balance
        $cl_balance_end = $cl_previous - $clDays - $slDays;

        return [
            'pl_balance_previous_month' => $pl_previous,
            'pl_earned_current_month' => $pl_earned,
            'pl_availed_current_month' => $plDays,
            'pl_balance_end_of_month' => $pl_balance_end,
            'cl_balance_previous_month' => $cl_previous,
            'cl_availed_current_month' => $clDays,
            'sl_availed_current_month' => $slDays, // just for display
            'cl_balance_end_of_month' => $cl_balance_end
        ];
    }





    public function getLeaveBalances($empDetailsJson, $employeeId, $date)
    {
        // Decode the JSON to retrieve attendance data
        $empDetails = json_decode($empDetailsJson, true);
        $leaveDetails = [];

        // Initialize variables for leave balances
        $pl_balance_previous_month = 0;
        $cl_balance_previous_month = 1; // Assuming 1 CL at the start of the year
        $totalPLDays = 0;
        $totalDaysWorked = 0;
        $plDays = [];
        $clDays = [];

        // Loop through each day's attendance status in the employee details
        foreach ($empDetails as $date => $status) {
            $formattedDate = trim($date);  // Format date (e.g., "01-12-2024")
            $nonPayable = ['A', 'L', '0', 'E']; // Non-payable statuses
            $halfDayStatuses = ['P/A', 'A/P', 'H/P', 'P/H', 'P:A', 'A:P']; // Half-day statuses

            // Count the days worked, considering half-days
            if (!in_array($status, $nonPayable)) {
                $totalDaysWorked += in_array($status, $halfDayStatuses) ? 0.5 : 1;
            }

            // Track the PL and CL days
            if ($status === 'PL') {
                $totalPLDays++;
                $plDays[] = $formattedDate;
            } elseif ($status === 'CL') {
                $clDays[] = $formattedDate;
            }
        }

        // Calculate the earned PL for the current month based on days worked
        $pl_earned_current_month = ($totalDaysWorked >= 20) ? 1.5 : (($totalDaysWorked > 0) ? 1 : 0);
        $pl_availed_current_month = count($plDays);  // PL days availed in the month
        $pl_balance_end_of_month = $pl_balance_previous_month + $pl_earned_current_month - $pl_availed_current_month;

        // For CL, we assume it resets at the start of the year, so it's 1 for January.
        $cl_availed_current_month = count($clDays);
        $cl_balance_end_of_month = $cl_balance_previous_month - $cl_availed_current_month;

        // Prepare leave details for this employee
        $leaveDetails = [
            'employee_id' => $employeeId,
            'pl_balance_previous_month' => $pl_balance_previous_month,
            'pl_earned_current_month' => $pl_earned_current_month,
            'pl_availed_current_month' => $pl_availed_current_month,
            'pl_balance_end_of_month' => $pl_balance_end_of_month,
            'cl_balance_previous_month' => $cl_balance_previous_month,
            'cl_availed_current_month' => $cl_availed_current_month,
            'cl_balance_end_of_month' => $cl_balance_end_of_month,
        ];

        return $leaveDetails;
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
        
}
