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
        $data['states'] = DB::table('states')->select('id', 'state_name')->get();

        // Fetch branch filter from request
        $branch = $request->query('branch', null);
        $year = $request->get('year');

    
        // Query to fetch pay register records with relevant joins
        $query = PayRegister::join('company_branch', 'company_branch.branch_entity_id', '=', 'pay_register.branch_entity_id')
            ->join('states', 'company_branch.branch_state_id', '=', 'states.id')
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
                'company_branch.branch_entity_id',
                'states.id as state_id',
                'states.state_name',
                'company_branch.branch_prefix',
                // 'ease_compliance_lwf.ease_compliance_date',
                DB::raw("JSON_UNQUOTE(JSON_EXTRACT(pay_register.emp_details, '$.BRANCH_CODE')) as branch_code") // Extracting branch_code from emp_details JSON
            );
        if ($request->filled('State')) {
            $query->where('state_wise_forms.state_id', $request->get('State')); 
        }
        // Apply branch filter if provided
        if ($branch) {
            $query->where('ease_compliance_lwf.branch_entity_id', $branch);
        }
        if ($year) {
            $query->whereYear('pay_register.monthly_start_date', $year);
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
                        return [
                            'form_prefix' => $firstForm->form_prefix ?? null,
                            'form_name' => $firstForm->form_name ?? null,
                            'branch_entity_id' => $record->branch_entity_id,
                            'branch_name' => $record->branch_name ?? 'N/A',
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
    

    
    // public function fetchPayData($branchSelect,$startDateCycle,$state_id)
    // {
    //     // Fetching pay register details with multiple joins
    //     $payRegisterDetails = PayRegister::join('emp_company_table', 'emp_company_table.emp_comapny_job_id', '=', 'pay_register.employee_id')
    //         ->join('employee_personal_details', 'employee_personal_details.emp_per_id', '=', 'emp_company_table.employee_personal_id')
    //         ->join('company', 'company.company_id', '=', 'emp_company_table.company_id')
    //         ->join('company_branch', 'company_branch.branch_entity_id', '=', 'emp_company_table.company_branch_id')
    //         ->join('company_entity', 'company_entity.company_entity_id', '=', 'company_branch.company_entity_id')
    //         ->leftJoin('states', 'company_branch.branch_state_id', '=', 'states.id')
    //         ->leftJoin('new_notification_skilled_wages', 'new_notification_skilled_wages.state_id', '=', 'states.id') // Join with new_notification_skilled_wages
    //         ->join('attendance_register as attendance_register_employee', 'attendance_register_employee.employee_id', '=', 'pay_register.employee_id') // Join attendance_register for employee
    //         ->where('pay_register.branch_entity_id', $branchSelect)
    //         ->where('emp_company_table.is_active', 1)
    //         ->select(
    //             DB::raw("CONCAT(
    //                         IFNULL(employee_personal_details.first_name, ''), ' ', 
    //                         IFNULL(employee_personal_details.middle_name, ''), ' ', 
    //                         IFNULL(employee_personal_details.last_name, '')
    //                     ) as fullname"),
    //             'emp_company_table.employee_id',
    //             'pay_register.pay_reg_id',
    //             'pay_register.emp_details',
    //             'company.company_name',
    //             'company_branch.location_code',
    //             'states.state_name',
    //             'states.id',
    //             'company_branch.branch_address',
    //             'company_branch.emp_name',
    //             'company_entity.lin_number',
    //             'pay_register.monthly_start_date',
    //             'new_notification_skilled_wages.highly_skilled', // Include skilled wages data
    //             'new_notification_skilled_wages.skilled',
    //             'new_notification_skilled_wages.semi_skilled',
    //             'new_notification_skilled_wages.unskilled',
    //             'attendance_register_employee.emp_details as attendance_emp_details' // Get attendance details JSON
    //         )
    //         ->groupBy('emp_company_table.employee_id')
    //         ->get();
    //     $totalPCount = 0; // Total count of 'P' (Present)
    
    //     // Map and process the fetched data
    //     return $payRegisterDetails->map(function ($item) use ($branchSelect, $startDateCycle, &$totalPCount) {
    //         // Decode JSON data for employee details and attendance details
    //         $empDetails = json_decode($item->emp_details, true);
    //         $attendanceEmpDetails = json_decode($item->attendance_emp_details, true);

    //         // Check if attendance_emp_details is decoded correctly
    //         if (!$attendanceEmpDetails) {
    //             $item->p_count = 0;
    //             return $item;
    //         }

    //         // Step 1: Filter date keys that match dd-MM-yyyy format (e.g., "01-01-2025")
    //         $dateKeys = array_filter(array_keys($attendanceEmpDetails), function ($key) {
    //             return preg_match('/^\d{2}-\d{2}-\d{4}$/', $key); // Matches date format like 01-01-2025
    //         });
    
    //         // Step 2: Count occurrences of 'P' in filtered date keys
    //         $pCount = 0;
    //         foreach ($dateKeys as $dateKey) {
    //             $value = trim(strtoupper($attendanceEmpDetails[$dateKey])); // Normalize value to uppercase and trim spaces
    //             if ($value === 'P') {
    //                 $pCount++;
    //             }
    //         }
    
    //         // Step 3: Update total P count
    //         $totalPCount += $pCount;
    
    //         // Step 4: Add P count to the item
    //         $item->p_count = $pCount;
    //         // Retain only the filtered keys in attendance_emp_details
    //         $item->attendance_emp_details = array_intersect_key($attendanceEmpDetails, array_flip($dateKeys));
    //         // Step 5: Safely access the 'highly_skilled' field from new_notification_skilled_wages
    //         $highlySkilled = $empDetails['highly_skilled'] ?? 0; // Default to 0 if the key doesn't exist
    //         $skilled = $empDetails['skilled'] ?? 0;
    //         $semiSkilled = $empDetails['semi_skilled'] ?? 0;
    //         $unskilled = $empDetails['unskilled'] ?? 0;
    
    //         // Step 6: Return the mapped data, including all requested fields
    //         return [
    //             'branchSelect' => $branchSelect,
    //             'startDateCycle' => $startDateCycle,
    //             'employee_id' => $item->employee_id,
    //             'fullname' => $item->fullname,
    //             'pay_reg_id' => $item->pay_reg_id,
    //             'emp_details' => $empDetails,
    
    //             'total_basic' => $empDetails['BASIC'] ?? 0,
    //             'da_vda' => $empDetails['DA_VDA'] ?? 0,
    //             'hra' => $empDetails['H_R_A'] ?? 0,
    //             'conv' => $empDetails['CONV.'] ?? 0,
    //             'med_allow' => $empDetails['MED_ALLOW'] ?? 0,
    //             'attendance_bonus' => $empDetails['ATTENDANCE_BONUS'] ?? 0,
    //             'spl_all' => $empDetails['SPL_ALL'] ?? 0,
    //             'ot' => $empDetails['OT'] ?? 0,
    //             'nft' => $empDetails['NFT'] ?? 0,
    //             'maternity_benefit' => $empDetails['MATERNITY_BENEFIT'] ?? 0,
    //             'others' => $empDetails['OTHERS'] ?? 0,
    //             'subsistence_allow' => $empDetails['SUSBSITENCE_ALLOWANCE_IF_ANY'] ?? 0,
    //             'earned_wages_total' => $empDetails['EARNED_WAGES_TOTAL'] ?? 0,
    //             'payment_cash_cheque' => $empDetails['MODE_OF_PAYMENT_CASH_CHEQUE_NO'] ?? 0,
    //             'esi' => $empDetails['ESI'] ?? 0,
    //             'pf' => $empDetails['PF'] ?? 0,
    //             'pt' => $empDetails['PT'] ?? 0,
    //             'tds' => $empDetails['TDS'] ?? 0,
    //             'dateofpayment' => $empDetails['DATE_OF_PAYMENT'] ?? 0,
    //             'society' => $empDetails['SOCIETY'] ?? 0,
    //             'insurance' => $empDetails['INSURANCE'] ?? 0,
    //             'sal_adv' => $empDetails['SAL_ADV'] ?? 0,
    //             'fines' => $empDetails['FINES'] ?? 0,
    //             'damages_loss' => $empDetails['DAMAGES_LOSS'] ?? 0,
    //             'deductions_total' => $empDetails['DEDUCTIONS_TOTAL'] ?? 0,
    //             'net_payable' => $empDetails['NET_PAYABLE'] ?? 0,
    //             'company_name' => $item->company_name,
    //             'branch_address' => $item->branch_address,
    //             'emp_name' => $item->emp_name,
    //             'monthly_start_date' => $item->monthly_start_date,
    //             'location_code' => $item->location_code,
    //             'state_name' => $item->state_name,
    //             'lin_number' => $item->lin_number,
    //             'highly_skilled' => $item->highly_skilled, // From skilled wages
    //             'skilled' => $item->skilled,
    //             'semi_skilled' => $item->semi_skilled,
    //             'unskilled' => $item->unskilled,
    //             'attendance_emp_details' => $item->attendance_emp_details,
    //             'p_count' => $item->p_count,
    //             'id' => $item->id,
    //         ];
    //     });
    
    //     // Return total P count after the map
    //     return $totalPCount;
    // }
    
     
    public function fetchPayData($branchSelect, $startDateCycle, $state_id)
{
    // dd($startDateCycle);
    // Fetch pay register details with multiple joins
    $payRegisterDetails = PayRegister::join('emp_company_table', 'emp_company_table.emp_comapny_job_id', '=', 'pay_register.employee_id')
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
            'emp_company_table.employee_id',
            'pay_register.pay_reg_id',
            'pay_register.emp_details',
            'company.company_name',
            'company_branch.location_code',
            'states.state_name',
            'states.id as id',
            'company_branch.branch_address',
            'company_branch.emp_name',
            'company_entity.lin_number',
            'pay_register.monthly_start_date',
            'wages.highly_skilled',
            'wages.skilled',
            'wages.semi_skilled',
            'wages.unskilled',
            'attendance_register_employee.emp_details as attendance_emp_details'
        )
        ->groupBy('emp_company_table.employee_id')
        ->get();

    $totalPCount = 0;

    return $payRegisterDetails->map(function ($item) use ($branchSelect, $startDateCycle, &$totalPCount, $state_id) {
        $empDetails = json_decode($item->emp_details, true);
        $attendanceEmpDetails = json_decode($item->attendance_emp_details, true);

        if (!$attendanceEmpDetails) {
            $item->p_count = 0;
            return $item;
        }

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

        return [
            'branchSelect' => $branchSelect,
            'startDateCycle' => $startDateCycle,
            'employee_id' => $item->employee_id,
            'fullname' => $item->fullname,
            'pay_reg_id' => $item->pay_reg_id,
            'emp_details' => $empDetails,
            'total_basic' => $empDetails['BASIC'] ?? 0,
            'da_vda' => $empDetails['DA_VDA'] ?? 0,
            'hra' => $empDetails['H_R_A'] ?? 0,
            'conv' => $empDetails['CONV.'] ?? 0,
            'med_allow' => $empDetails['MED_ALLOW'] ?? 0,
            'attendance_bonus' => $empDetails['ATTENDANCE_BONUS'] ?? 0,
            'spl_all' => $empDetails['SPL_ALL'] ?? 0,
            'ot' => $empDetails['OT'] ?? 0,
            'nft' => $empDetails['NFT'] ?? 0,
            'maternity_benefit' => $empDetails['MATERNITY_BENEFIT'] ?? 0,
            'others' => $empDetails['OTHERS'] ?? 0,
            'subsistence_allow' => $empDetails['SUSBSITENCE_ALLOWANCE_IF_ANY'] ?? 0,
            'earned_wages_total' => $empDetails['EARNED_WAGES_TOTAL'] ?? 0,
            'payment_cash_cheque' => $empDetails['MODE_OF_PAYMENT_CASH_CHEQUE_NO'] ?? 0,
            'esi' => $empDetails['ESI'] ?? 0,
            'pf' => $empDetails['PF'] ?? 0,
            'pt' => $empDetails['PT'] ?? 0,
            'tds' => $empDetails['TDS'] ?? 0,
            'dateofpayment' => $empDetails['DATE_OF_PAYMENT'] ?? 0,
            'society' => $empDetails['SOCIETY'] ?? 0,
            'insurance' => $empDetails['INSURANCE'] ?? 0,
            'sal_adv' => $empDetails['SAL_ADV'] ?? 0,
            'fines' => $empDetails['FINES'] ?? 0,
            'damages_loss' => $empDetails['DAMAGES_LOSS'] ?? 0,
            'deductions_total' => $empDetails['DEDUCTIONS_TOTAL'] ?? 0,
            'net_payable' => $empDetails['NET_PAYABLE'] ?? 0,
            'company_name' => $item->company_name,
            'branch_address' => $item->branch_address,
            'emp_name' => $item->emp_name,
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
        $pdf = PDF::loadView($data['page'], $data)->setPaper('a3', 'landscape');
    
        // Return PDF as a stream
        return $pdf->stream('compliance-form.pdf');
    }
    
}
