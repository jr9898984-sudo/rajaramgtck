<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Models\PayRegister;
use Illuminate\Http\Request;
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
        $companies = $this->CompanyHierarchyController->getCompanyHierarchy();
    
        // Fetch pay register records with branch and compliance details
        $payRegQuery = PayRegister::join('company_branch', 'company_branch.branch_entity_id', '=', 'pay_register.branch_entity_id')
            ->join('ease_compliance_lwf', function ($join) {
                $join->on('ease_compliance_lwf.branch_entity_id', '=', 'pay_register.branch_entity_id')
                     ->whereRaw('MONTH(ease_compliance_lwf.ease_compliance_date) = MONTH(pay_register.monthly_start_date)')
                     ->whereRaw('YEAR(ease_compliance_lwf.ease_compliance_date) = YEAR(pay_register.monthly_start_date)');
            })
            ->where('pay_register.is_active', 1)
            ->select(
                'pay_register.*',
                'company_branch.branch_name',
                'company_branch.branch_entity_id',
                'ease_compliance_lwf.ease_compliance_date' // Include only existing columns from ease_compliance_lwf
            );
    
        // Apply branch filter if a branch is specified in the request
        if ($request->filled('branch')) {
            $payRegQuery->where('ease_compliance_lwf.branch_entity_id', $request->branch);
        }
    
        // Execute the query and get results
        $payRegExists = $payRegQuery->get();
    
        // Ensure branches are unique for each branch with respect to month and year
        $uniquePayRecords = $payRegExists->groupBy('branch_entity_id')->map(function ($branchRecords) {
            return $branchRecords->unique(function ($record) {
                return $record->branch_entity_id . '_' . $record->ease_compliance_date . '_' . $record->monthly_start_date;
            })->first(); // Get only one unique record per branch
        });
    
        $data = [
            'companies' => $companies,
            'compliance' => $uniquePayRecords->values(), // Reset keys to ensure a simple array structure
            'page' => "complianceRegister.compliance_pdf_generation",
        ];
    
        return view('admin-main-view')->with($data);
    }
    
    
    public function fetchPayData($branchSelect, $startDateCycle)
    { 
        $payRegisterDetails = PayRegister::join('emp_company_table', 'emp_company_table.emp_comapny_job_id', '=', 'pay_register.employee_id')
            ->join('employee_personal_details', 'employee_personal_details.emp_per_id', '=', 'emp_company_table.employee_personal_id')
            ->join('company', 'company.company_id', '=', 'emp_company_table.company_id')
            ->join('company_branch', 'company_branch.branch_entity_id', '=', 'emp_company_table.company_branch_id')
            ->join('company_entity', 'company_entity.company_entity_id', '=', 'company_branch.company_entity_id')
            ->leftJoin('states', 'company_branch.branch_state_id', '=', 'states.id')
            ->leftJoin('new_notification_skilled_wages', 'new_notification_skilled_wages.state_id', '=', 'states.id') // Join with new_notification_skilled_wages
            ->join('attendance_register as attendance_register_branch', 'attendance_register_branch.branch_entity_id', '=', 'pay_register.branch_entity_id') // Use an alias for the first attendance_register join
            ->join('attendance_register as attendance_register_employee', 'attendance_register_employee.employee_id', '=', 'pay_register.employee_id') // Use a different alias for the second attendance_register join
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
                'company_branch.branch_address',
                'company_branch.emp_name',
                'company_entity.lin_number',
                'pay_register.monthly_start_date',
                'new_notification_skilled_wages.highly_skilled', // Include skilled wages data
                'new_notification_skilled_wages.skilled',
                'new_notification_skilled_wages.semi_skilled',
                'new_notification_skilled_wages.unskilled',
                'attendance_register_employee.emp_details as attendance_emp_details' // Add attendance_emp_details from attendance_register_employee
            )
            ->groupBy('emp_company_table.employee_id')
            ->get();
            $totalPCount = 0;

            // Map and process the fetched data
            return $payRegisterDetails->map(function ($item) use ($branchSelect, $startDateCycle, &$totalPCount) {
                // Decode the JSON into an associative array for pay_register
                $empDetails = json_decode($item->emp_details, true);
            
                // Decode the JSON into an associative array for attendance_register_employee
                $attendanceEmpDetails = json_decode($item->attendance_emp_details, true);
                
                // Debug: Check if attendanceEmpDetails is decoded correctly
                if (!$attendanceEmpDetails) {
                    dd('Invalid JSON or empty attendance details for employee:', $item->employee_id);
                }
                dd($attendanceEmpDetails);
                // Handle attendance emp details and count 'P'
                if ($attendanceEmpDetails) {
                    // Filter keys that match date format (e.g., 'dd-MMM-yy')
                    $dateKeys = array_filter(
                        array_keys($attendanceEmpDetails),
                        fn($key) => preg_match('/^\d{2}-[a-zA-Z]{3}-\d{2}$/', $key)
                    );
                    dd($dateKeys);  // Check if the date keys are being matched
                    
                    
                    // Debug: Check filtered date keys
                   
            
                    // Count occurrences of 'P' in matching keys
                    $pCount = 0;
            
                    foreach ($dateKeys as $dateKey) {
                        if ($attendanceEmpDetails[$dateKey] === 'P') {
                            $pCount++;
                        }
                    }
            
                    // Update total P count
                    $totalPCount += $pCount;
            
                    // Add the P count to the item object
                    $item->p_count = $pCount;
            
                    // Retain only the filtered keys in attendance_emp_details
                    $item->attendance_emp_details = array_intersect_key($attendanceEmpDetails, array_flip($dateKeys));
                } else {
                    $item->attendance_emp_details = []; // Set as empty if not valid JSON
                    $item->p_count = 0; // Set P count to 0 if JSON is invalid
                }
            
                // Return the mapped item with P count included
                return [
                    'branchSelect' => $branchSelect,
                    'startDateCycle' => $startDateCycle,
                    'employee_id' => $item->employee_id,
                    'fullname' => $item->fullname,
                    'pay_reg_id' => $item->pay_reg_id,
                    'emp_details' => $empDetails,
                    // Check if 'BASIC' exists in the empDetails array
                    'total_basic' => array_key_exists('BASIC', $empDetails) ? $empDetails['BASIC'] : 0,  // Safely access 'BASIC'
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
                    'payment_cash-cheque'=> $empDetails['MODE_OF_PAYMENT_CASH_CHEQUE_NO'] ?? 0,
                    'esi' => $empDetails['ESI'] ?? 0,
                    'pf' => $empDetails['PF'] ?? 0,
                    'pt' => $empDetails['PT'] ?? 0,
                    'tds' => $empDetails['TDS'] ?? 0,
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
                    'highly_skilled' => $item->highly_skilled, // From skilled wages
                    'skilled' => $item->skilled,
                    'semi_skilled' => $item->semi_skilled,
                    'unskilled' => $item->unskilled,
                    'attendance_emp_details' => $item->attendance_emp_details, // Add filtered attendance data
                    'p_count' => $item->p_count, // Add P count for the employee
                ];
            });
            
            // Debugging the totalPCount after map
            
    }
    
    
    

        public function generateCompliancePdf($name,$branchId,$date)
    {  
        // Fetching data based on form name (attendance or pay)
        if ($name === 'complianceFormF') {
        $detailsData = $this->fetchPayData($branchId,$date);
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
        'page' => "pdfFormate.form_6",
        'is_pdf' => true,
        ];
    // Generate the PDF using DomPDF
    $pdf = PDF::loadView($data['page'], $data)->setPaper('a2', 'landscape');

    // Return the PDF as a stream
    return $pdf->stream('pdf-generation.pdf');
    }

}
