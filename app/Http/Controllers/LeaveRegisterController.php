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
        CompanyHierarchyController $CompanyHierarchyController
    ) {
        $this->GeographicEntityController = $GeographicEntityController;
        $this->CompanyHierarchyController = $CompanyHierarchyController;
    }




    public function leaveRegisterData(Request $request = null, $returnDataOnly = false)
    {
    $data['page'] = "leaveRegister.leave_register_list";
    $data['StatesData'] = $this->CompanyHierarchyController->getStateWiseCompanyHierarchy();
    
    $state = $request?->input('state');
    $branchSelect = $request?->input('branch');
    $year = $request?->get('year');

    
    // Fetch company hierarchy
    $data['companies'] = $this->CompanyHierarchyController->getCompanyHierarchy();

    // Start the query for fetching the attendance data
    $query = AttendanceRegister::join('emp_company_table', 'emp_company_table.emp_comapny_job_id', '=', 'attendance_register.employee_id')
            ->join('employee_personal_details', 'employee_personal_details.emp_per_id', '=', 'emp_company_table.employee_personal_id')
            ->join('company', 'company.company_id', '=', 'emp_company_table.company_id')
            ->join('company_branch', 'company_branch.branch_entity_id', '=', 'emp_company_table.company_branch_id')
            ->join('states', 'company_branch.branch_state_id', '=', 'states.id')
            ->where('attendance_register.is_active', 1)
            ->select(
                DB::raw("CONCAT(
                              IFNULL(employee_personal_details.first_name, ''), ' ', 
                              IFNULL(employee_personal_details.middle_name, ''), ' ', 
                              IFNULL(employee_personal_details.last_name, '')
                          ) as fullname"),
                'emp_company_table.employee_id',
                'attendance_register.attendance_reg_id',
                'attendance_register.monthly_start_date',
                'company_branch.branch_name',
                'company_branch.branch_entity_id',
                'company_branch.branch_prefix',
                'states.state_name',
                'states.id as state_id', 
                DB::raw('YEAR(attendance_register.monthly_start_date) as year') );
    
    if ($branchSelect) {
        $query->where('company_branch.branch_entity_id', $branchSelect);
    }
    $query->groupBy(
        'company.company_id',
        'attendance_register.employee_id',
        DB::raw('YEAR(attendance_register.monthly_start_date)')
    );
    // Execute query and get results
    $attendanceData = $query->get();
// dd($attendanceData);
    // Fetch state-wise form prefixes
    $stateIds = $attendanceData->pluck('state_id')->toArray();
   
    $forms = StateWiseAllForms::where(function ($query) {
        $query->where('form_prefix', 'LIKE', 'KALH%')
              ->orWhere('form_prefix', 'LIKE', 'KALR%');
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

    $query = AttendanceRegister::join('emp_company_table', 'emp_company_table.emp_comapny_job_id', '=', 'attendance_register.employee_id')
    ->join('employee_personal_details', 'employee_personal_details.emp_per_id', '=', 'emp_company_table.employee_personal_id')
    ->join('company', 'company.company_id', '=', 'emp_company_table.company_id')
    ->join('company_branch', 'company_branch.branch_entity_id', '=', 'emp_company_table.company_branch_id')
    ->join('states', 'company_branch.branch_state_id', '=', 'states.id')
    ->join('state_wise_forms', 'state_wise_forms.state_id', '=', 'states.id') // Add the join for state_wise_forms
    ->where('attendance_register.is_active', 1)
    ->where('states.state_name', '!=', 'Karnataka') // Exclude Karnataka state
    ->whereNotIn('state_wise_forms.form_prefix', ['KALR', 'KALH']) ->select(
        'emp_company_table.employee_id',
        'attendance_register.attendance_reg_id',
        'attendance_register.monthly_start_date',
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
    DB::raw('YEAR(attendance_register.monthly_start_date)'),
    DB::raw('MONTH(attendance_register.monthly_start_date)')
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
    $karnatakaData = $this->leaveRegisterData($request, true);
    $otherStatesData = $this->leaveRegisterAllStatesExceptKarnataka($request, true);

    $combined = $karnatakaData->mergeRecursive($otherStatesData);

    return view('admin-main-view', [
        'page' => 'leaveRegister.leave_register_list',
        'leave_register' => $combined,
        'StatesData' => $this->CompanyHierarchyController->getStateWiseCompanyHierarchy(),
    ]);
}


public function fetchLeaveRegister($branchSelect, $employeeId, $date)
{
    return AttendanceRegister::join('emp_company_table', 'emp_company_table.emp_comapny_job_id', '=', 'attendance_register.employee_id')
        ->join('employee_personal_details', 'employee_personal_details.emp_per_id', '=', 'emp_company_table.employee_personal_id')
        ->join('company', 'company.company_id', '=', 'emp_company_table.company_id')
        ->join('company_branch', 'company_branch.branch_entity_id', '=', 'emp_company_table.company_branch_id')
        ->join('emp_jobs_dept_detail as ej', 'emp_company_table.employee_personal_id', '=', 'ej.employee_personal_id')
        ->leftJoin('designation', 'designation.designation_id', '=', 'ej.designation')
        ->leftJoin('states', 'company_branch.branch_state_id', '=', 'states.id')
        ->where('attendance_register.branch_entity_id', $branchSelect)
        ->whereYear('attendance_register.monthly_start_date', $date)
        ->where('attendance_register.is_active', 1)

        ->select(
            DB::raw("CONCAT(
                IFNULL(employee_personal_details.first_name, ''), ' ', 
                IFNULL(employee_personal_details.middle_name, ''), ' ', 
                IFNULL(employee_personal_details.last_name, '')
            ) as fullname"),
            'emp_company_table.employee_id',
            'attendance_register.attendance_reg_id',
            'attendance_register.monthly_start_date',
            'attendance_register.monthly_end_date',
            'attendance_register.emp_details',
            'company.company_name',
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
        ->groupBy('attendance_register.monthly_start_date','emp_company_table.employee_id')
        ->get();
}



public function generateLeaveRegisterFormH($name,$branchId,$employeeId,$date,$month)
    {  
        
    if ($name !== 'leaveFormH') {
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
    // Filter for id == 29 (Yearly data)
    $filteredDataYearly = $detailsData->where('employee_id', $employeeId)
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
        $templateName = "pdfFormate.form_11"; 
    } else {
        return back()->withErrors(['error' => 'Invalid form name specified.']);
    }

    // Prepare the data for the PDF view
    $data = [
        'details' => $filteredDataYearly, // Yearly data
        'tnDetails' => $filteredDataMonthly, // Monthly data
        'page' => $templateName,
        'is_pdf' => true,
    ];

    // Generate the PDF using DomPDF
    $pdf = PDF::loadView($data['page'], $data)->setPaper('a3', 'landscape');

    // Return the PDF as a stream
    return $pdf->stream('pdf-generation.pdf');
}
public function generateLeaveRegisterFormF($name, $branchId, $employeeId, $date, $month)
{  
    if ($name !== 'leaveFormF') {
        return back()->withErrors(['error' => 'Invalid form name specified.']);
    }

    // Fetch Attendance Data
    $detailsData = $this->fetchLeaveRegister($branchId, $employeeId, $date);
    
    if (empty($detailsData)) {
        return back()->withErrors(['error' => 'No records found for the given date range.']);
    }

    $detailsData = collect($detailsData);
    
    // Store leave data for all months
    $allLeaveData = [];

    // Initialize PL, SL, and CL balances
    $plBalances = [];
    $previousSLBalances = [];
    $previousCLBalances = [];

    // Get all unique months in the data and sort them
    $months = $detailsData->map(function ($item) {
        return Carbon::parse($item['monthly_start_date'])->format('m');
    })->unique()->sort();

    // Initialize carry forward leave storage (for January)
    $carryForwardLeaves = [];

    foreach ($months as $currentMonth) {
        // Filter data for the current month
        $currentMonthData = $detailsData->filter(function ($item) use ($currentMonth) {
            return Carbon::parse($item['monthly_start_date'])->format('m') == $currentMonth;
        });

        // Calculate leave for the current month using previous month's balances
// Ensure all required parameters are passed to calculatePL
list($monthlyLeaveData, $plBalances) = $this->calculatePL(
    $currentMonthData, 
    $currentMonth, 
    $employeeId, 
    $plBalances, 
    $previousSLBalances,  // Add previous SL balances
    $previousCLBalances   // Add previous CL balances
);

        // Store calculated leave data
        $allLeaveData[$currentMonth] = $monthlyLeaveData;

        // If December, extract carry_forward_leave from emp_details JSON
        if ($currentMonth == '12') {
            foreach ($currentMonthData as $item) {
                $empDetails = json_decode($item->emp_details, true);
                $carryForwardLeaves[$item->employee_id] = $empDetails['CARRY_FORWARD_LEAVE'] ?? 0;
            }
        }
    }

    // Get only the selected month's leave data
    $selectedMonthLeaveData = $allLeaveData[$month] ?? [];

    // Calculate previous month
    $previousMonth = Carbon::parse($date)->subMonth()->format('m');

    // Get previous month's leave data (if exists)
    $previousMonthLeaveData = $allLeaveData[$previousMonth] ?? [];
    // Map previous month's PL, SL, and CL balances to employee IDs
    $previousPLBalances = [];
    $previousSLBalances = [];
    $previousCLBalances = [];

    foreach ($previousMonthLeaveData as $leave) {
        $previousPLBalances[$leave['employee_id']] = $leave['pl_balance'] ?? 0;
        $previousSLBalances[$leave['employee_id']] = $leave['sl_balance'] ?? 0;
        $previousCLBalances[$leave['employee_id']] = $leave['cl_balance'] ?? 0;
    }

    // Get filtered data for yearly and monthly PDFs
    $filteredDataYearly = $detailsData->where('employee_id', $employeeId)->where('id', 29)->values();
    $filteredDataMonthly = $detailsData->filter(function ($item) use ($month) {
        return isset($item['monthly_start_date']) && $item['id'] == 31 && Carbon::parse($item['monthly_start_date'])->format('m') == $month;
    })->values();

    // Determine the correct template
    $templateName = $filteredDataMonthly->isNotEmpty() ? 
        "TNPdfForms.tn_form_x_leave_register_pdf_form" : 
        ($filteredDataYearly->isNotEmpty() ? "PDFformat1.pdfform4" : null);

    if (!$templateName) {
        return back()->withErrors(['error' => 'Invalid form name specified.']);
    }

    // Prepare the data for the PDF view
    $data = [
        'details' => $filteredDataYearly,
        'tnDetails' => $filteredDataMonthly,
        'leaveData' => $selectedMonthLeaveData, // Only pass selected month’s leave data
        'previousPLBalances' => $previousPLBalances, // Previous month's PL balance
        'previousSLBalances' => $previousSLBalances, // Previous month's SL balance
        'previousCLBalances' => $previousCLBalances, // Previous month's CL balance
        'carryForwardLeaves' => $carryForwardLeaves, // Carry forward leave for January
        'month' => $month,
        'page' => $templateName,
        'is_pdf' => true,
    ];
    // Generate the PDF
    $pdf = PDF::loadView($data['page'], $data)->setPaper('a3', 'landscape');
    return $pdf->stream('pdf-generation.pdf');
}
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


}
