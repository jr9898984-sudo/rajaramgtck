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

    public function leaveRegisterData(Request $request)
{
    $companies = $this->CompanyHierarchyController->getCompanyHierarchy();
    $companySelect = $request->input('company');
    $entitySelect = $request->input('entity');
    $branchSelect = $request->input('branch');

    // Build the base query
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
            'states.id'
        );

    // Apply conditional filters
    if ($branchSelect) {
        $query->where('company_branch.branch_entity_id', $branchSelect);
    }

    // Check state_id and apply grouping accordingly
    if ($request->input('state_id') == 31) {
        $query->groupBy(
            DB::raw('YEAR(attendance_register.monthly_start_date)'),
            DB::raw('MONTH(attendance_register.monthly_start_date)')
        );
    } 
    if($request->input('state_id') == 29) {
        $query->groupBy(
            'emp_company_table.employee_id',
            DB::raw('YEAR(attendance_register.monthly_start_date)')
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

    // ✅ Step 1: Fetch Previous Month's Data
    $previousMonth = Carbon::parse($date)->subMonth()->format('m');
    $previousMonthData = $detailsData->filter(function ($item) use ($previousMonth) {
        return Carbon::parse($item['monthly_start_date'])->format('m') == $previousMonth;
    });

    // ✅ Step 2: Extract Previous PL Balances
    $previousMonthPLBalances = [];
    foreach ($previousMonthData as $item) {
        $empId = $item['employee_id'];
        $previousMonthPLBalances[$empId] = $item['pl_balance'] ?? 0; // Ensure correct carry forward
    }

    // ✅ Step 3: Filter Current Month's Data
    $filteredData = $detailsData->filter(function ($item) use ($month) {
        return Carbon::parse($item['monthly_start_date'])->format('m') == $month;
    });

    // ✅ Step 4: Calculate Leave Balances & Carry Forward
    list($leaveData, $updatedPLBalances) = $this->calculatePL($filteredData, $month, $employeeId, $previousMonthPLBalances);

    // ✅ Step 5: Filter for Yearly & Monthly Data
    $filteredDataYearly = $detailsData->where('employee_id', $employeeId)
                                       ->where('id', 29)
                                       ->values();
    $filteredDataMonthly = $filteredData->filter(function ($item) use ($month) {
        return isset($item['monthly_start_date']) 
            && $item['id'] == 31 
            && Carbon::parse($item['monthly_start_date'])->format('m') == $month;
    })->values();

    // ✅ Step 6: Determine the PDF Template
    $templateName = $filteredDataMonthly->isNotEmpty() ? 
        "TNPdfForms.tn_form_x_leave_register_pdf_form" : 
        ($filteredDataYearly->isNotEmpty() ? "PDFformat1.pdfform4" : null);

    if (!$templateName) {
        return back()->withErrors(['error' => 'Invalid form name specified.']);
    }

    // ✅ Step 7: Prepare PDF Data
    $data = [
        'details' => $filteredDataYearly,
        'tnDetails' => $filteredDataMonthly,
        'leaveData' => $leaveData,
        'page' => $templateName,
        'is_pdf' => true,
    ];

    // ✅ Step 8: Generate & Stream PDF
    $pdf = PDF::loadView($data['page'], $data)->setPaper('a3', 'landscape');
    return $pdf->stream('pdf-generation.pdf');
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
    $leaveData = $this->calculatePL($filteredData, $month, $employeeId);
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
private function calculatePL($detailsData, $month, $employeeId, $previousMonthPLBalances)
{
    $leaveResults = [];
    $employeePLBalances = $previousMonthPLBalances; // ✅ Use previous month's PL balance

    // Sort detailsData by date to ensure sequential processing
    $sortedDetails = $detailsData->sortBy('monthly_start_date');

    foreach ($sortedDetails as $detail) {
        $startDate = Carbon::parse($detail['monthly_start_date']);
        $currentMonth = $startDate->format('m'); 
        $empDetails = json_decode($detail['emp_details'], true);
        $empId = $detail['employee_id'];

        if (!isset($employeePLBalances[$empId])) {
            $employeePLBalances[$empId] = 0; // If no previous data, default to 0
        }

        // Leave Counters
        $totalWorkedDays = 0;
        $totalPLDays = 0;
        $totalSLDays = 0;
        $totalCLDays = 0;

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

        // ✅ Earned Leave Calculation
        $earnedLeave = 0;
        if ($totalWorkedDays >= 30) {
            $earnedLeave = 1.5;
        } elseif ($totalWorkedDays >= 20) {
            $earnedLeave = 1;
        }

        // ✅ Calculate PL Balance (Including Carry Forward)
        $plBalance = $employeePLBalances[$empId] + $earnedLeave - $totalPLDays;

        // ✅ Reset SL & CL Every Month Except Dec → Jan
        $slBalance = $totalSLDays;
        $clBalance = $totalCLDays;
        if ($currentMonth == "01") { // January Reset
            $slBalance = 0;
            $clBalance = 0;
        }

        // ✅ Store Calculation Results
        $leaveResults[] = [
            'employee_id' => $empId,
            'month' => $currentMonth,
            'pl_balance' => $plBalance,
            'sl_balance' => $slBalance,
            'cl_balance' => $clBalance,
            'total_worked_days' => $totalWorkedDays,
            'total_pl_days' => $totalPLDays,
            'earned_leave' => $earnedLeave,
        ];

        // ✅ Update PL Balance for Next Month
        $employeePLBalances[$empId] = $plBalance;
    }

    return [$leaveResults, $employeePLBalances]; // Return updated PL balances
}




}
