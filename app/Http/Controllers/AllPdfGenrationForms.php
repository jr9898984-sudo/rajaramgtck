<?php

namespace App\Http\Controllers;

use App\Models\PayRegister;
use App\Models\AttendanceRegister;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Http\Request;
use Barryvdh\DomPDF\Facade\Pdf;

class AllPdfGenrationForms extends Controller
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

    public function generatePdforms()
    {
        $data['page'] = "ALLPdfGenForm.all_pdf_generation_form";
        
        $data['payRegisters'] = PayRegister::active()
            ->with(['empCompanyTable', 'company', 'branchEntity'])
            ->get();
        $data['companies'] = $this->CompanyHierarchyController->getCompanyHierarchy();

        return view('admin-main-view')->with($data);
    }

    public function SetgeneratePdforms(Request $request)
    {
        // Extract inputs
        $generateFormName = $request->input('generate_form_name');
        $companySelect = $request->input('companySelect');
        $entitySelect = $request->input('entitySelect');
        $branchSelect = $request->input('branchSelect');
        $dateRange = str_replace(' to ', ' - ', $request->input('date_range'));

        $dateParts = explode(' - ', $dateRange);
        
        
        // Validate date range
        if (count($dateParts) !== 2) {
            return back()->with('error', 'Invalid date range format. Please use the format "dd-mm-yyyy - dd-mm-yyyy".');
        }

        [$startDateCycle, $endDateCycle] = array_map('trim', $dateParts);
        // Parse the start and end dates using Carbon
            $startDate = Carbon::parse($startDateCycle);
            $endDate = Carbon::parse($endDateCycle);

            // Initialize an array to store all dates in the range
            $dates = [];

            // Loop through each date in the range and add to the dates array
            while ($startDate <= $endDate) {
                $dates[] = $startDate->format('d-m-Y');  // Store the date in 'dd-mm-yyyy' format
                $startDate->addDay();  // Increment the date
            }
        // Validate form type and check data existence
        if ($generateFormName === "attendance-register" || $generateFormName === "pay-register") {
            $exists = $this->checkDataExists($generateFormName, $startDateCycle, $endDateCycle, $branchSelect);

            if (!$exists) {
                return redirect()->route('pdf-generation-forms')
                    ->with('error', ucfirst(str_replace('-', ' ', $generateFormName)) . " for the selected branch and cycle (from {$startDateCycle} to {$endDateCycle}) does not exist.");
            }

            // Fetch data for the specified form
            $detailsData = $this->fetchJoinData($generateFormName, $branchSelect, $startDateCycle, $endDateCycle);
            
            if ($detailsData) {
                 // Store parameters in the session for later use in the PDF generation
            session([
                'generateFormName' => $generateFormName,
                'branchSelect' => $branchSelect,
                'startDateCycle' => $startDateCycle,
                'endDateCycle' => $endDateCycle,
                'dates' => $dates,
                'details' => $detailsData,
            ]);
                $data = [
                    'details' => $detailsData,
                    'dates' => $dates,
                    'page' => $generateFormName === "attendance-register" 
                        ? "PDFformat1.pdfform1" 
                        : "PDFformat1.formT_pay_roll",
                ];
                return view('admin-main-view')->with($data);
            }
        }

        return back()->with('error', 'Invalid form selection.');
    }

    private function checkDataExists($generateFormName, $startDateCycle, $endDateCycle, $branchSelect)
    {
        if ($generateFormName === "attendance-register") {
            return AttendanceRegister::where('monthly_start_date', $startDateCycle)
                ->where('monthly_end_date', $endDateCycle)
                ->where('branch_entity_id', $branchSelect)
                ->where('is_active', 1)
                ->exists();
        } elseif ($generateFormName === "pay-register") {
            return PayRegister::where('monthly_start_date', $startDateCycle)
                ->where('monthly_end_date', $endDateCycle)
                ->where('branch_entity_id', $branchSelect)
                ->where('is_active', 1)
                ->exists();
        }

        return false;
    }

    private function fetchJoinData($generateFormName, $branchSelect, $startDateCycle, $endDateCycle)
{
    
    if ($generateFormName === "attendance-register") {
        return AttendanceRegister::join('emp_company_table', 'emp_company_table.emp_comapny_job_id', '=', 'attendance_register.employee_id')
            ->join('employee_personal_details', 'employee_personal_details.emp_per_id', '=', 'emp_company_table.employee_personal_id')
            ->join('company', 'company.company_id', '=', 'emp_company_table.company_id')
            ->join('company_branch', 'company_branch.branch_entity_id', '=', 'emp_company_table.company_branch_id')
            ->join('emp_jobs_dept_detail as ej', 'emp_company_table.employee_personal_id', '=', 'ej.employee_personal_id')
            ->leftJoin('designation', 'designation.designation_id', '=', 'ej.designation')
            ->leftJoin('states', 'company_branch.branch_state_id', '=', 'states.id')
            ->where('attendance_register.branch_entity_id', $branchSelect)
            ->where('attendance_register.is_active', 1)
            ->where('attendance_register.monthly_start_date', $startDateCycle)
            ->where('attendance_register.monthly_end_date', $endDateCycle)
            ->select(
                DB::raw("CONCAT(
                              IFNULL(employee_personal_details.first_name, ''), ' ', 
                              IFNULL(employee_personal_details.middle_name, ''), ' ', 
                              IFNULL(employee_personal_details.last_name, '')
                          ) as fullname"),
                'emp_company_table.employee_id',
                'attendance_register.attendance_reg_id',
                'attendance_register.monthly_start_date',
                'attendance_register.emp_details',
                'company.company_name',
                'company_branch.branch_address',
                'company_branch.emp_name',
                'company_branch.location_code',
                'states.state_name',
                'employee_personal_details.father_name',
                'employee_personal_details.gender',
                'ej.group_date_of_joining',
                'designation.designation_name',             
            )
            ->groupBy('emp_company_table.employee_id')
            ->get();
    } elseif ($generateFormName === "pay-register") {
        $payRegisterDetails = PayRegister::join('emp_company_table', 'emp_company_table.emp_comapny_job_id', '=', 'pay_register.employee_id')
            ->join('employee_personal_details', 'employee_personal_details.emp_per_id', '=', 'emp_company_table.employee_personal_id')
            ->join('company', 'company.company_id', '=', 'emp_company_table.company_id')
            ->join('company_branch', 'company_branch.branch_entity_id', '=', 'emp_company_table.company_branch_id')
            ->leftJoin('states', 'company_branch.branch_state_id', '=', 'states.id')
            ->where('pay_register.branch_entity_id', $branchSelect)
            ->where('emp_company_table.is_active', 1)
            ->where('pay_register.monthly_start_date', $startDateCycle)
            ->where('pay_register.monthly_end_date', $endDateCycle)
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
                'pay_register.monthly_start_date'
            )
            ->groupBy('emp_company_table.employee_id')
            ->get();
            return $payRegisterDetails->map(function ($item) use ($generateFormName, $branchSelect, $startDateCycle, $endDateCycle) {
                $empDetails = json_decode($item->emp_details, true);
                return [
                    'generate_form_name' => $generateFormName,
                    'branchSelect' => $branchSelect,
                    'startDateCycle' => $startDateCycle,
                    'endDateCycle' => $endDateCycle,
                    'employee_id' => $item->employee_id,
                    'fullname' => $item->fullname,
                    'pay_reg_id' => $item->pay_reg_id,
                    'emp_details' => $empDetails,
                    'total_basic' => $empDetails['BASIC'] ?? 0,
                    'total_special_allowance' => $empDetails['SPECIAL_ALLOWANCE'] ?? 0,
                    'hra' => $empDetails['H_R_A'] ?? 0,
                    'total_gross' => $empDetails['TOTAL_GROSS'] ?? 0,
                    'esic' => $empDetails['ESIC'] ?? 0,
                    'pf_wages' => $empDetails['PF_WAGES'] ?? 0,
                    'prof_tax' => $empDetails['PROF_TAX'] ?? 0,
                    'other_earnings' => $empDetails['OTHER_EARNINGS'] ?? 0,
                    'net_salary' => $empDetails['NET_SALARY'] ?? 0,
                    'company_name' => $item->company_name,
                    'branch_address' => $item->branch_address,
                    'emp_name' => $item->emp_name,
                    'monthly_start_date' => $item->monthly_start_date,
                    'location_code' => $item->location_code,
                    'state_name' => $item->state_name,
                ];
            });
        }            
    
    return null;
}
public function payregisterpdfgenerate()
{
    // Retrieve stored data from the session
    $generateFormName = session('generateFormName');
    $branchSelect = session('branchSelect');
    $startDateCycle = session('startDateCycle');
    $endDateCycle = session('endDateCycle');
    $dates = session('dates');
    $detailsData = session('details');

    // Ensure all required data is available
    if (!$generateFormName || !$branchSelect || !$startDateCycle || !$endDateCycle || !$dates || !$detailsData) {
        return response()->json(['error' => 'Missing required data for PDF generation'], 400);
    }

    // Prepare the data for the PDF view
    $data = [
        'details' => $detailsData,
        'dates' => $dates,
        'page' => $generateFormName === "attendance-register" 
            ? "PDFformat1.pdfform1" 
            : "PDFformat1.formT_pay_roll",
        'is_pdf' => true,
    ];
    // Generate the PDF using DomPDF
    $pdf = PDF::loadView($data['page'], $data)->setPaper('a2', 'landscape');

    // Return the PDF as a stream
    return $pdf->stream('pdf-generation.pdf');
}






}
