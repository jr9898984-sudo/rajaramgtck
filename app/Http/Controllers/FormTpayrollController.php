<?php

namespace App\Http\Controllers;

use Barryvdh\DomPDF\Facade\Pdf;
use App\Models\PayRegister;
use Illuminate\Support\Facades\DB;
use Illuminate\Http\Request;

class FormTpayrollController extends Controller
{
    
    // Fetch pay register details
    private function getPayRegisterDetails()
    {
        $payregDetails = PayRegister::join('emp_company_table', 'emp_company_table.company_branch_id', '=', 'pay_register.branch_entity_id')
            ->join('employee_personal_details', 'employee_personal_details.emp_per_id', '=', 'emp_company_table.employee_personal_id')
            ->join('company', 'company.company_id', '=', 'emp_company_table.company_id')
            ->join('company_branch', 'company_branch.branch_entity_id', '=', 'emp_company_table.company_branch_id')
            ->leftJoin('states', 'company_branch.branch_state_id', '=', 'states.id')
            ->where('pay_register.branch_entity_id', 1)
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
                'pay_register.monthly_start_date'
            )
            ->groupBy('emp_company_table.employee_id')
            ->get();

        // Mapping and processing details
        return $payregDetails->map(function ($item) {
            // Decode JSON details
            $empDetails = json_decode($item->emp_details, true);

            // Extract fields with fallback values
            $totalBasic = $empDetails['BASIC'] ?? 0;
            $totalSpecialAllowance = $empDetails['SPECIAL_ALLOWANCE'] ?? 0;
            $hra = $empDetails['H_R_A'] ?? 0;
            $totalGross = $empDetails['TOTAL_GROSS'] ?? 0;
            $esic = $empDetails['ESIC'] ?? 0;
            $pfWages = $empDetails['PF_WAGES'] ?? 0;
            $profTax = $empDetails['PROF_TAX'] ?? 0;
            $otherEarnings = $empDetails['OTHER_EARNINGS'] ?? 0;
            $netSalary = $empDetails['NET_SALARY'] ?? 0;

            return [
                'employee_id' => $item->employee_id,
                'fullname' => $item->fullname,
                'pay_reg_id' => $item->pay_reg_id,
                'emp_details' => $empDetails,
                'total_basic' => $totalBasic, // Total BASIC
                'totalSpecialAllowance' => $totalSpecialAllowance, // Total Special Allowance
                'hra' => $hra,
                'total_gross' => $totalGross,
                'esic' => $esic,
                'pf_wages' => $pfWages,
                'prof_tax' => $profTax,
                'other_earnings' => $otherEarnings,
                'net_salary' => $netSalary,
                'company_name' => $item->company_name,
                'branch_address' => $item->branch_address,
                'emp_name' => $item->emp_name,
                'monthly_start_date' => $item->monthly_start_date,
                'location_code' => $item->location_code,
                'state_name' => $item->state_name,

            ];
        });
    }

    // Index method
    public function index()
    {
        // Fetch pay register details
        $data['payregDetails'] = $this->getPayRegisterDetails();
        $data['page'] = "PDFformat1.formT_pay_roll";
        return view('admin-main-view')->with($data);
    }

    // Generate Form T Payroll PDF
    public function generateFormTPayRollPdf()
    {
        // Fetch pay register details
        $data['details'] = $this->getPayRegisterDetails();
        $data['page'] = "PDFformat1.formT_pay_roll";
        $data['is_pdf'] = true;  // Pass this variable to indicate the PDF view

        // Generate PDF using DomPDF
        $pdf = PDF::loadView('PDFformat1.formT_pay_roll', $data)->setPaper('a2', 'landscape'); // Set paper size to A2 in landscape orientation

        // Return the PDF as a stream
        return $pdf->stream('formT_Pay_Roll.pdf');

    }
}
