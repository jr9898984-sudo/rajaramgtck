<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Models\PayRegister;
use Illuminate\Http\Request;
use App\Models\StateWiseAllForms; 

use Illuminate\Support\Facades\DB;
use Barryvdh\DomPDF\Facade\Pdf;

class EaseCompliancePdfController extends Controller
{
    protected $CompanyHierarchyController;

    public function __construct(CompanyHierarchyController $CompanyHierarchyController)
    {
        $this->CompanyHierarchyController = $CompanyHierarchyController;
    }
 
    public function easeComplianceData(Request $request)
    {
        // Fetch company hierarchy
        $data['companies'] = $this->CompanyHierarchyController->getCompanyHierarchy();
        $data['StatesData'] = $this->CompanyHierarchyController->getStateWiseCompanyHierarchy();
        $state = $request->input('state');
        $branchSelect = $request->input('branch');   
        // Query to fetch pay register records with relevant joins
        $query = PayRegister::join('company_branch', 'company_branch.branch_entity_id', '=', 'pay_register.branch_entity_id')
            ->join('states', 'company_branch.branch_state_id', '=', 'states.id')
            ->join('company', 'company.company_id', '=', 'company_branch.company_id')
            ->leftJoin('ease_compliance_lwf', function ($join) {
                $join->on('ease_compliance_lwf.branch_entity_id', '=', 'pay_register.branch_entity_id')
                    ->whereRaw('MONTH(ease_compliance_lwf.ease_compliance_date) = MONTH(pay_register.monthly_start_date)');
                    // ->whereRaw('YEAR(ease_compliance_lwf.ease_compliance_date) = YEAR(pay_register.monthly_start_date)'); 
            })
            ->where('pay_register.is_active', 1)
            ->select(
                'pay_register.branch_entity_id',
                'pay_register.monthly_start_date',
                'company_branch.branch_name',
                'company.company_name',
                'company_branch.branch_entity_id',
                'company_branch.branch_state_id',
                'states.id as state_id',
                'states.state_name',
                'company_branch.branch_prefix',
                // 'ease_compliance_lwf.ease_compliance_date',
            );
        if (!empty($branchSelect)) {
            $query->where('pay_register.branch_entity_id', $branchSelect);
        }
    
        if (!empty($state)) {
            $query->where('company_branch.branch_state_id', $state);
        }  
        // Execute query and get results, ensuring unique records per branch per month
        $payRegData = $query
            ->groupBy('pay_register.branch_entity_id', 'pay_register.monthly_start_date')
            ->orderBy('pay_register.monthly_start_date', 'desc')
            ->get();
    
        // Fetch state-wise form prefixes
        $stateIds = $payRegData->pluck('state_id')->toArray();
        $stateWiseForms = StateWiseAllForms::whereIn('state_id', $stateIds)
            ->where('form_prefix', 'LIKE', '%EC%') // Apply filtering
            ->select('state_id', 'form_prefix', 'form_name')
            ->get()
            ->groupBy('state_id');
        
        // Organize data by state and branch
        $data['compliance'] = $payRegData->groupBy('state_id')->map(function ($branches, $stateId) use ($stateWiseForms) {
            $stateForms = $stateWiseForms[$stateId] ?? collect();
            
            return [
                'state_id' => $stateId,
                'state_name' => $branches->first()->state_name,
                'branches' => $branches->groupBy('branch_entity_id')->map(function ($branchData) use ($stateForms) {
                    $firstForm = $stateForms->first();
                    
                    return $branchData->map(function ($record) use ($firstForm) {
                        // Dynamically replace the word 'Granary' in form_name with the company's name
                        $formName = $firstForm->form_name ?? 'N/A';
                        if ($firstForm->form_name) {
                            $formName = str_replace('Granary', $record->company_name, $firstForm->form_name);
                        }
    
                        return [
                            'form_prefix' => $firstForm->form_prefix ?? null,
                            'form_name' => $formName,
                            'branch_entity_id' => $record->branch_entity_id,
                            'branch_name' => $record->branch_name ?? 'N/A',
                            'company_name' => $record->company_name,
                            'branch_prefix' => $record->branch_prefix ?? 'N/A',
                            'branch_code' => $record->branch_code ?? 'N/A',
                            'month_year' => $record->monthly_start_date ?? null, // Make sure this field is set
                            'state_id' => $record->state_id,
                            'state_name' => $record->state_name,
                        ];
                    });
                }),
            ];
        });
    
        // Define the view page
        $data['page'] = "complianceRegister.ease_compliance_lwf_pdf_list";
    
        // Return the view with data
        return view('admin-main-view', $data);
    }
    
        
    public function fetchPayData($branchSelect, $startDateCycle, $state_id)
{
    // dd($startDateCycle);
    // Fetch pay register details with multiple joins
    $payRegisterDetails = PayRegister::join('emp_company_table', 'emp_company_table.emp_comapny_job_id', '=', 'pay_register.employee_id')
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
        ->join('attendance_register as attendance_register_employee', 'attendance_register_employee.employee_id', '=', 'pay_register.employee_id')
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
            'emp_company_table.emp_comapny_job_id',
            'attendance_register_employee.emp_details as attendance_emp_details'
        )
        ->groupBy('emp_company_table.employee_id')
        ->get();
    $totalPCount = 0;

    $employeeIds = $payRegisterDetails->pluck('emp_comapny_job_id')->toArray();
    $month = date('m', strtotime($startDateCycle));
    $year = date('Y', strtotime($startDateCycle));

    // Step 1: Fetch daily attendance for the given month and year
    $dailyAttendance = DB::table('daily_attendance_register')
        ->whereIn('employee_id', $employeeIds)
        ->whereMonth('attendance_date', $month)
        ->whereYear('attendance_date', $year)
        ->orderBy('employee_id')
        ->orderBy('attendance_date')
        ->get()
        ->groupBy('employee_id');

    // Step 2: Fetch salary data for each employee for the given month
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
        ->keyBy('employee_id'); // Map by employee_id for easy lookup

    // Step 3: Define the logic for calculating payable days based on attendance status
    $nonPayableStatuses = ['A', 'L', '0', 'E', '-']; // Non-payable statuses
    $halfDayStatuses = ['P/A', 'A/P', 'H/P', 'P/H', 'P:A', 'A:P']; // Half day statuses
    $payableDaysPerEmployee = [];

    // Calculate payable days for each employee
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

    
    

    return $payRegisterDetails->map(function ($item) use ($branchSelect, $startDateCycle, &$totalPCount, $state_id, $payableDaysPerEmployee,$salaryData ) {
        $empDetails = json_decode($item->emp_details, true);
        $attendanceEmpDetails = json_decode($item->attendance_emp_details, true);

        if (!$attendanceEmpDetails) {
            $item->p_count = 0;
            return $item;
        }

            $month = date('M', strtotime($startDateCycle)); // e.g. "Jan", "Nov", "Feb"
            $year = date('Y', strtotime($startDateCycle));
        // Step 1: Filter date keys that match dd-MM-yyyy format
        $dateKeys = array_filter(array_keys($attendanceEmpDetails), function ($key) {
            return preg_match('/^\d{2}-\d{2}-\d{4}$/', $key);
        });

        // Step 2: Count occurrences of 'P'
        $pCount = 0;
        foreach ($dateKeys as $dateKey) {
            if (trim(strtoupper($attendanceEmpDetails[$dateKey])) === 'P') {
                $pCount++;
            }
        }

        $totalPCount += $pCount;
        $item->p_count = $pCount;
        $item->attendance_emp_details = array_intersect_key($attendanceEmpDetails, array_flip($dateKeys));

        // Fetch the most recent and next notification based on monthly_start_date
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

        // If next notification falls within the same month, use it instead
        if ($nextNotification && date('Y-m', strtotime($nextNotification->notification_date)) == date('Y-m', strtotime($monthlyStartDate))) {
            $selectedNotification = $nextNotification;
        } else {
            $selectedNotification = $recentNotification;
        }

        // Assign the selected notification wages
        $item->highly_skilled = $selectedNotification->highly_skilled ?? 0;
        $item->skilled = $selectedNotification->skilled ?? 0;
        $item->semi_skilled = $selectedNotification->semi_skilled ?? 0;
        $item->unskilled = $selectedNotification->unskilled ?? 0;

        $salary = $salaryData[$item->emp_comapny_job_id] ?? null;

        if ($salary) {
            $noOfPayableDays = $payableDaysPerEmployee[$item->emp_comapny_job_id] ?? 0;
            $totalSalary = $salary->total_salary ?? 0;
            $workingHoursPerDay = 8; // Assuming 8 working hours per day
    
            // Calculate per day salary and per hour salary
            $perDaySalary = ($noOfPayableDays > 0) ? $totalSalary / $noOfPayableDays : 0;
            $perHourSalary = ($workingHoursPerDay > 0) ? $perDaySalary / $workingHoursPerDay : 0;
    
            // Calculate OT hours based on OT amount and per hour salary
            $otAmount = $salary->total_ot_amount ?? 0;
            $otHours = ($perHourSalary > 0) ? round($otAmount / $perHourSalary, 2) : 0;
    
            // Update OT hours in the employee data
            $item->ot_hours = round($otHours, 2);
        } else {
            // If no salary data is found, set OT hours to 0
            $item->ot_hours = 0;
        }
    
        return [
            'branchSelect' => $branchSelect,
            'startDateCycle' => $startDateCycle,
            'employee_id' => $item->employee_id,
            'emp_comapny_job_id' => $item->emp_comapny_job_id,
            'fullname' => $item->fullname,
            'pay_reg_id' => $item->pay_reg_id,
            'emp_details' => $empDetails,
            'total_basic' => $item->BASIC ?? 0,
            'da_vda' => $item->DA_VDA ?? 0,
            'hra' => $item->H_R_A ?? 0,
            'conv' => $item->CONV ?? 0,
            'med_allow' => $item->MED_ALLOW ?? 0,
            'attendance_bonus' => $item->ATTENDANCE_BONUS ?? 0,
            'spl_all' => $item->SPL_ALL?? 0,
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
            'sal_adv' =>$item->SAL_ADV ?? 0,
            'fines' => $item->FINES ?? 0,
            'remarks' => $item->REMARKS ?? 0,
            'damages_loss' => $item->DAMAGES_LOSS ?? 0,
            'deductions_total' => $item->DEDUCTIONS_TOTAL ?? 0,
            'net_payable' => $item->NET_PAYABLE ?? 0,
            'company_name' => $item->company_name,
            'branch_name' => $item->branch_name,
            'branch_address' => $item->branch_address,
            'emp_name' => $item->emp_name,
            'month' =>$month,
            'year' =>$year,
            'monthly_start_date' => $item->monthly_start_date,
            'location_code' => $item->location_code,
            'state_name' => $item->state_name,
            'lin_number' => $item->lin_number,
            'highly_skilled' => $item->highly_skilled,
            'skilled' => $item->skilled,
            'semi_skilled' => $item->semi_skilled,
            'unskilled' => $item->unskilled,
            'attendance_emp_details' => $item->attendance_emp_details,
            'p_count' => $item->p_count,
            'id' => $item->id,
            'noOfPayableDays' => $payableDaysPerEmployee[$item->emp_comapny_job_id] ?? 0,
            'otHours'=> $otHours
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
        // dd($detailsData);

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
    
}
