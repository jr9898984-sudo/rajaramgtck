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
        $companies = $this->CompanyHierarchyController->getCompanyHierarchy();
    
        // Fetch pay register records with branch, compliance, and state details
        $payRegQuery = PayRegister::join('company_branch', 'company_branch.branch_entity_id', '=', 'pay_register.branch_entity_id')
            ->join('states', 'company_branch.branch_state_id', '=', 'states.id') // Joining the states table
            ->join('ease_compliance_lwf', function ($join) {
                $join->on('ease_compliance_lwf.branch_entity_id', '=', 'pay_register.branch_entity_id')
                     ->whereRaw('MONTH(ease_compliance_lwf.ease_compliance_date) = MONTH(pay_register.monthly_start_date)')
                     ->whereRaw('YEAR(ease_compliance_lwf.ease_compliance_date) = YEAR(pay_register.monthly_start_date)');
            })
            ->where('pay_register.is_active', 1)
            ->select(
                'pay_register.*',
                'pay_register.emp_details->BRANCH_CODE as branch_code', // Extracting BRANCH_CODE from emp_details JSON
                'company_branch.branch_name',
                'company_branch.branch_entity_id',
                'ease_compliance_lwf.ease_compliance_date',
                'states.id',
                'states.state_name'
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
                return $record->branch_entity_id . '' . $record->ease_compliance_date . '' . $record->monthly_start_date;
            })->first(); // Get only one unique record per branch
        });
    
        // Fetch state-wise forms for the compliance records
        $collectid = collect($uniquePayRecords->pluck('id'));
        $stateWiseForms  = StateWiseAllForms::whereIn('state_id', $collectid)->get();
    
        // Group the forms by state_id and map to prefixes
        $stateWisePrefix = $stateWiseForms->groupBy('state_id')->map(function ($forms) {
            return $forms->pluck('form_prefix'); 
        });
        // Prepare data for view
        $data = [
            'companies' => $companies,
            'compliance' => $uniquePayRecords->values(), // Reset keys to ensure a simple array structure
            'stateswiseprefix' => $stateWisePrefix,
            'page' => "complianceRegister.compliance_pdf_generation",
        ];
    
        return view('admin-main-view', $data);
    }
    
    
    public function fetchPayData($branchSelect, $startDateCycle)
    {
        // Fetching pay register details with multiple joins
        $payRegisterDetails = PayRegister::join('emp_company_table', 'emp_company_table.emp_comapny_job_id', '=', 'pay_register.employee_id')
            ->join('employee_personal_details', 'employee_personal_details.emp_per_id', '=', 'emp_company_table.employee_personal_id')
            ->join('company', 'company.company_id', '=', 'emp_company_table.company_id')
            ->join('company_branch', 'company_branch.branch_entity_id', '=', 'emp_company_table.company_branch_id')
            ->join('company_entity', 'company_entity.company_entity_id', '=', 'company_branch.company_entity_id')
            ->leftJoin('states', 'company_branch.branch_state_id', '=', 'states.id')
            ->leftJoin('new_notification_skilled_wages', 'new_notification_skilled_wages.state_id', '=', 'states.id') // Join with new_notification_skilled_wages
            ->join('attendance_register as attendance_register_employee', 'attendance_register_employee.employee_id', '=', 'pay_register.employee_id') // Join attendance_register for employee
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
                'states.id',
                'company_branch.branch_address',
                'company_branch.emp_name',
                'company_entity.lin_number',
                'pay_register.monthly_start_date',
                'new_notification_skilled_wages.highly_skilled', // Include skilled wages data
                'new_notification_skilled_wages.skilled',
                'new_notification_skilled_wages.semi_skilled',
                'new_notification_skilled_wages.unskilled',
                'attendance_register_employee.emp_details as attendance_emp_details' // Get attendance details JSON
            )
            ->groupBy('emp_company_table.employee_id')
            ->get();
    
        $totalPCount = 0; // Total count of 'P' (Present)
    
        // Map and process the fetched data
        return $payRegisterDetails->map(function ($item) use ($branchSelect, $startDateCycle, &$totalPCount) {
            // Decode JSON data for employee details and attendance details
            $empDetails = json_decode($item->emp_details, true);
            $attendanceEmpDetails = json_decode($item->attendance_emp_details, true);

            // Check if attendance_emp_details is decoded correctly
            if (!$attendanceEmpDetails) {
                $item->p_count = 0;
                return $item;
            }

            // Step 1: Filter date keys that match dd-MM-yyyy format (e.g., "01-01-2025")
            $dateKeys = array_filter(array_keys($attendanceEmpDetails), function ($key) {
                return preg_match('/^\d{2}-\d{2}-\d{4}$/', $key); // Matches date format like 01-01-2025
            });
    
            // Step 2: Count occurrences of 'P' in filtered date keys
            $pCount = 0;
            foreach ($dateKeys as $dateKey) {
                $value = trim(strtoupper($attendanceEmpDetails[$dateKey])); // Normalize value to uppercase and trim spaces
                if ($value === 'P') {
                    $pCount++;
                }
            }
    
            // Step 3: Update total P count
            $totalPCount += $pCount;
    
            // Step 4: Add P count to the item
            $item->p_count = $pCount;
            // Retain only the filtered keys in attendance_emp_details
            $item->attendance_emp_details = array_intersect_key($attendanceEmpDetails, array_flip($dateKeys));
            // Step 5: Safely access the 'highly_skilled' field from new_notification_skilled_wages
            $highlySkilled = $empDetails['highly_skilled'] ?? 0; // Default to 0 if the key doesn't exist
            $skilled = $empDetails['skilled'] ?? 0;
            $semiSkilled = $empDetails['semi_skilled'] ?? 0;
            $unskilled = $empDetails['unskilled'] ?? 0;
    
            // Step 6: Return the mapped data, including all requested fields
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
                'highly_skilled' => $item->highly_skilled, // From skilled wages
                'skilled' => $item->skilled,
                'semi_skilled' => $item->semi_skilled,
                'unskilled' => $item->unskilled,
                'attendance_emp_details' => $item->attendance_emp_details,
                'p_count' => $item->p_count,
                'id' => $item->id,
            ];
        });
    
        // Return total P count after the map
        return $totalPCount;
    }
    
        
    public function generateCompliancePdf($branchId, $year, $month, $prefix)
    {
        // Fetch the company hierarchy
        $companies = $this->CompanyHierarchyController->getCompanyHierarchy();
    
        // Fetch compliance data based on branchId, year, and month
        $detailsData = $this->fetchPayData($branchId, $year, $month);  // Replace lwfFormData with the correct function to get compliance data
    
        if ($detailsData->isEmpty()) {
            return back()->withErrors(['error' => 'No form data available for the given parameters.']);
        }
    
        // Get the first record from the details data
        $data = $detailsData->first();
    
        // Ensure that the 'id' exists in the data
        if (!isset($data['id'])) {
            return back()->withErrors(['error' => 'Invalid data received.']);
        }
    
        // Fetch state-wise forms for the given state ID
        $stwa = StateWiseAllForms::where('state_id', $data['id'])
            ->where('form_prefix', $prefix)
            ->where('is_active', 1)
            ->first();
    
        if (!$stwa) {
            // Check if no active form exists for the given state
            return back()->withErrors(['error' => 'No active forms found for this state.']);
        }
    
        // Set the form name and directory name
        $pdfViewName = null;
        $form_name = $stwa->html_form_name;
        $directory_name = $stwa->directory_name;
    
        // Construct the PDF view name
        $pdfViewName = "{$directory_name}.{$form_name}";
    
        // Check if the form view name is valid
        if (!$pdfViewName) {
            return back()->withErrors(['error' => 'No matching form found.']);
        }
    
        // Convert detailsData to a collection if it's an array (in case it's not already a collection)
        $detailsData = collect($detailsData);
    
        if ($detailsData->isEmpty()) {
            return back()->withErrors(['error' => 'No records found for the given date range.']);
        }
    
        // Prepare data for the PDF view
        $data = [
            'details' => $detailsData,
            'companies' => $companies,
            'page' => $pdfViewName,
            'is_pdf' => true,
        ];
    
        // Generate PDF using DomPDF (or your preferred PDF library)
        $pdf = PDF::loadView($pdfViewName, $data)->setPaper('a3', 'landscape');
    
        // Return PDF as a stream
        return $pdf->stream('compliance-form.pdf');
    }
    
}
