<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class StateWiseAllFormsDataSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $stateWiseAllData = [
            ['form_name' => '6-2023,Ease of compliance(Central),FORM B,Various Acts,Granary-0040 - 2111-3b', 'state_id' => '31','form_prefix' => 'TNEC','html_form_name' => 'tn_form_b_lwf_pdf_form','directory_name' => 'TNPdfForms','is_active' => 1],
            ['form_name' => '6-2023,LeaveRegister,Form - X,S&E Act,Granary-0040 - 2111-3', 'state_id' => '31','form_prefix' => 'TNLR','html_form_name' => 'tn_form_x_leave_register_pdf_form','directory_name' => 'TNPdfForms','is_active' => 1],
            ['form_name' => '6-2023,MusterRoll,Form - V,S&E Act,Granary-0040 - 2111-3', 'state_id' => '31','form_prefix' => 'TNAR','html_form_name' => 'tn_attendance_pdf_form','directory_name' => 'TNPdfForms','is_active' => 1],
            ['form_name' => '6-2023,OT,Form - IV,MW Act,Granary-0040 - 2111-3', 'state_id' => '31','form_prefix' => 'TNOT','html_form_name' => 'tn_overtime_register_pdf_form','directory_name' => 'TNPdfForms','is_active' => 1],
            ['form_name' => '6-2023,Register of Child Labour,Form 2,CL(P&R Act),Granary-0040 - 2111-3', 'state_id' => '31','form_prefix' => 'TNCL','html_form_name' => 'tn_child_labour_pdf_form','directory_name' => 'TNPdfForms','is_active' => 1],
            ['form_name' => '6-2023,Suspension,Form - I,Sub_Allow_Act,Granary-0040 - 2111-3', 'state_id' => '31','form_prefix' => 'TNSF','html_form_name' => 'tn_suspension_pdf_form','directory_name' => 'TNPdfForms','is_active' => 1],
            ['form_name' => '6-2023,WageRegister,FORM-W,S&E Act,Granary-0040 - 2111-3', 'state_id' => '31','form_prefix' => 'TNPR','html_form_name' => 'tn_pay_register_pdf_form','directory_name' => 'TNPdfForms','is_active' => 1],
            ['form_name' => '2023,LWF-Quarterly,Form C,LWF Act,Granary-0040 - 2111-3', 'state_id' => '31','form_prefix' => 'TNQF','html_form_name' => 'tn_lwf_form_c_pdf_form','directory_name' => 'TNPdfForms','is_active' => 1],
            ['form_name' => '2023,LWF,Form B,LWF Act,Granary-0040 - 2111-3', 'state_id' => '31','form_prefix' => 'TNLW','html_form_name' => 'tn_lwf_form_b_granary_pdf_form','directory_name' => 'TNPdfForms','is_active' => 1],
            ['form_name' => '2023,LWF,Form B,LWF Act,Granary-0040 - 2111-3', 'state_id' => '31','form_prefix' => 'TNLJ','html_form_name' => 'tn_lwf_form_b_half_year_granary_pdf_form','directory_name' => 'TNPdfForms','is_active' => 1],
            ['form_name' => '2023,Maternity,Form A,MB Act,Granary-0040 - 2111-3', 'state_id' => '31','form_prefix' => 'TNMF','html_form_name' => 'tn_maternity_pdf_form','directory_name' => 'TNPdfForms','is_active' => 1],
            ['form_name' => '2023,N&F Holiday,Form - VI,TN-N&F-Act,Granary-0040 - 2111-3', 'state_id' => '31','form_prefix' => 'TNNF','html_form_name' => 'tn_nf_holiday_pdf_form','directory_name' => 'TNPdfForms','is_active' => 1],
            ['form_name' => '2023,RegisterofEmployees,FORM-U,S&E Act,Granary-0040 - 2111-3', 'state_id' => '31','form_prefix' => 'TNFU','html_form_name' => 'tn_form_u_emp_register_pdf_form','directory_name' => 'TNPdfForms','is_active' => 1],
            ['form_name' => '2023,Workmen,Form - 1,TNIE(CP) Act,Granary-0040 - 2111-3', 'state_id' => '31','form_prefix' => 'TNWM','html_form_name' => 'tn_workmen_pdf_form','directory_name' => 'TNPdfForms','is_active' => 1],
            ['form_name' => '6-2023, Muster CumWage, Form T (Part I), S&E Act, Granary-0061-GW-1234', 'state_id' => '29','form_prefix' => 'KAAR','html_form_name' => 'pdfform1','directory_name' => 'PDFformat1','is_active' => 1],
            ['form_name' => '6-2023, Muster Cum Wage, Form T (Part II), S&E Act, Granary-0061-GW-1234', 'state_id' => '29','form_prefix' => 'KAPR','html_form_name' => 'formT_pay_roll','directory_name' => 'PDFformat1','is_active' => 1],
            ['form_name' => '2023,LWF-Quarterly, Form B,LWF Act, Granary-0061-GW-1234', 'state_id' => '29','form_prefix' => 'KAQF','html_form_name' => 'pdfform3','directory_name' => 'PDFformat1','is_active' => 1],
            ['form_name' => '2023, LeaveRegister, Form F,S&E Act, Granary-0061 GW-1234', 'state_id' => '29','form_prefix' => 'KALR','html_form_name' => 'pdfform4','directory_name' => 'PDFformat1','is_active' => 1],
            ['form_name' => '6-2023, Register of Child Labour, Form A,CL (P&R Act), Granary-0061-GW-1234', 'state_id' => '29','form_prefix' => 'KACL','html_form_name' => 'form_5','directory_name' => 'pdfFormate','is_active' => 1],
            ['form_name' => '6-2023, Ease of compliance(Central), FORM B, Various Acts, Granary-0061-GW-1234', 'state_id' => '29','form_prefix' => 'KAEC','html_form_name' => 'form_6','directory_name' => 'pdfFormate','is_active' => 1],
            ['form_name' => '6-2023, Suspension, Form-1,Sub_Allow_Act, Granary-0061-GW-1234', 'state_id' => '29','form_prefix' => 'KASF','html_form_name' => 'form_7','directory_name' => 'pdfFormate','is_active' => 1],
            ['form_name' => '6-2023, Advance, Form III, PoW Act, Granary-0061-GW-1234', 'state_id' => '29','form_prefix' => 'KAAD','html_form_name' => 'form_8','directory_name' => 'pdfFormate','is_active' => 1],
            ['form_name' => '6-2023,LWF, Form A,LWF Act, Granary-0061-GW-1234', 'state_id' => '29','form_prefix' => 'KALW','html_form_name' => 'form_9','directory_name' => 'pdfFormate','is_active' => 1],
            ['form_name' => '2023, Maternity, Form A,MB Act, Granary-0061-GW-1234', 'state_id' => '29','form_prefix' => 'KAMF','html_form_name' => 'form_10','directory_name' => 'pdfFormate','is_active' => 1],
            ['form_name' => '2023,LeaveRegister, Form H,S&E Act, Granary-0061-GW-1234', 'state_id' => '29','form_prefix' => 'KALH','html_form_name' => 'form_11','directory_name' => 'pdfFormate','is_active' => 1],
            ['form_name' => 'FORM-U Combined Annual Return Karnataka Shops and Establishment', 'state_id' => '29','form_prefix' => 'KAFU','html_form_name' => 'pdfformU','directory_name' => 'pdfFormate','is_active' => 1],
            ['form_name' => 'ESIC Accident Register Form-11', 'state_id' => '29','form_prefix' => 'KAAC','html_form_name' => 'accident_register','directory_name' => 'PDFformat1','is_active' => 1],
        ];
        

        // Loop through service types and insert or update
        foreach ($stateWiseAllData as $stateWiseAllDatas) {
            DB::table('state_wise_forms')->updateOrInsert(
                $stateWiseAllDatas // Data to insert or update
            );
        }
    }
}