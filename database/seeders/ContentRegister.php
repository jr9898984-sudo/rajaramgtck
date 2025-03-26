<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class ContentRegister extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
     

        $this->seedContentRegister('pay-register', [
            'BRANCH_CODE' => 'required',
            'E_CODE' => 'required',
            'NAME_OF_THE_EMPLOYEE' => 'required',
            'BASIC' => 'required',
            'DA_VDA' => 'required',
            'H_R_A' => 'required',
            'CONV.' => 'required',
            'H_R_A_ARREARS' => 'required',
            'MED_ALLOW' => 'required',
            'ATTENDANCE_BONUS' => 'required',
            'SPL_ALL' => 'required',
            'OT' => 'required',
            'NFT' => 'required',
            'MATERNITY_BENEFIT' => 'required',
            'OTHERS' => 'required',
            'SUSBSITENCE_ALLOWANCE_IF_ANY' => 'required',
            'EARNED_WAGES_TOTAL' => 'required',
            'ESI' => 'required',
            'PF' => 'required',
            'PT' => 'required',
            'TDS' => 'required',
            'SOCIETY' => 'required',
            'INSURANCE' => 'required',
            'SAL_ADV' => 'required',
            'FINES' => 'required',
            'DAMAGES_LOSS' => 'required',
            'OTHER_DEDUCTION' => 'required',
            'DEDUCTIONS_TOTAL' => 'required',
            'NET_PAYABLE' => 'required',
            'MODE_OF_PAYMENT_CASH_CHEQUE_NO' => 'required',
            'UNPAID_LWF' => 'required',
            'EARNED_CASHLESS_FORWARD' => 'required',
            'DATE_OF_PAYMENT' => 'required',
            'GRATUITY_NOMINY_NMAE' => '',
            'GRATUITY_AMOUNT' => '',
            'REMARKS' => ''
        ]);
        
        $this->seedContentRegister('attendance-register', [
            'BRANCH_CODE' => 'required',
            'EMPLOYEE_ID' => 'required',
            'EMPLOYEE_NAME' => 'required',
            'ESI_NO' => '',
            'PF_NO' => '',
            'EAGES_fIXED_INCLUDING_VDA' => 'required',
            'ABSENT' => 'required',
            'PRESENT' => 'required',
            'LEAVES' => '',
            'HD' => 'required',
            'NO_OF_PAYABLE_DAYS' => 'required',
            'TOTAL_OT_HOURS_WORKED' => '',
            'CARRY_FORWARD_LEAVE' => '',
            'REMARKS' => ''
        ]);
        
        $this->seedContentRegister('child-labour', [
            'BRANCH_CODE' => 'required',
            'CHILD_NAME' => 'required',
            'FATHER_NAME' => 'required',
            'DATE_OF_BIRTH' => 'required',
            'DATE_OF_JOINING' => 'required',
            'DAILY_HOURS_OF_WORK' => 'required',
            'NATURE_OF_WORK' => 'required',
            'INTERVALS_OF_REST' => 'required',
            'WAGES_PAID' => 'required',
            'REMARKS' => '',
            'PERMANENT_ADDRESS' => 'required',
        ]);
        
        

        $this->seedContentRegister('ease-compliance-lwf', [
                'BRANCH_CODE' => 'required',
                'EMP_CODE' => 'required',
                'EMPLOYEE_NAME' => 'required',
                'CATEGORY' => 'required',
        ]);
        

    


                $this->seedContentRegister('personal-details', [
                    'TITLE' => '',
                    'FIRST_NAME' => 'required',
                    'MIDDLE_NAME' => '',
                    'LAST_NAME' => 'required',
                    'DATE_OF_BIRTH' => 'required',
                    'PLACE_OF_BIRTH' => '',
                    'GENDER' => 'required',
                    'FATHER_NAME' => '',
                    'MOTHER_NAME' => '',
                    'MARITAL_STATUS' => '',
                    'SPOUSE_NAME' => '',
                    'RELIGION' => 'required',
                    'NATIONALITY' => 'required',
                    'BLOOD_GROUP' => '',
                    'PHYSICAL_HANDICAPPED' => 'required',
                ]);

                $this->seedContentRegister('contact-details', [
                    'MOBILE_NUMBER' => '',
                    'ALTERNATE_MOBILE_NUMBER' => '',
                    'OFFICIAL_EMAIL_ID' => '',
                    'PERSONAL_EMAIL_ID' => '',
                    'WORK_PHONE_NUMBER' => '',
                 ]);

                $this->seedContentRegister('address-details', [
                'CURRENT_ADDRESS' => '',
                    'CURRENT_COUNTRY' => '',
                    'CURRENT_PINCODE' => '',
                    'CURRENT_STATE' => '',
                    'CURRENT_CITY' => '',
                    'PERMANENT_ADDRESS' => '',
                    'PERMANENT_COUNTRY' => '',
                    'PERMANENT_PINCODE' => '',
                    'PERMANENT_STATE' => '',
                    'PERMANENT_CITY' => '',
                 ]);

                    $this->seedContentRegister('bank-details', [
                        'BANK_NAME' => '',
                        'ACCOUNT_HOLDER_NAME' => '',
                        'BANK_ACCOUNT_NUMBER' => '',
                        'IFSC_CODE' => '',
                    ]);

                    $this->seedContentRegister('identity-information', [
                        'AADHAAR_CARD_NUMBER' => '',
                        'PAN_CARD_NUMBER' => '',
                    ]);

                    $this->seedContentRegister('job-details', [
                    'EMPLOYEE_ID' => 'required',
                        'BRANCH_CODE' => 'required',
                        'BUSINESS_UNIT' => '',
                        'DEPARTMENT' => '',
                        'DESIGNATION' => 'required',
                        'GRADE' => '',
                        'BAND' => '',
                        'REPORTING_MANAGER_NAME' => '',
                        'ENTITY_DATE_OF_JOINING' => 'required',
                        'GROUP_DATE_OF_JOINING' => 'required',
                        'EMPLOYMENT_TYPE' => 'required',
                        'POSITION_START_DATE' => '',
                        'POSITION_END_DATE' => '',
                        'WORKING_LOCATION_CODE' => '',
                        'WORKING_LOCATION_NAME' => '',
                        'WORKING_ZONE' => '',
                        'WORKING_STATE' => '',
                        'WORKING_CITY' => '',
                        'STATUTORY_LOCATION_CODE' => '',
                        'STATUTORY_LOCATION_NAME' => '',
                        'STATUTORY_ZONE' => '',
                        'STATUTORY_STATE' => '',
                        'STATUTORY_CITY' => '',
                        'SHIFT_START_TIME' => '',
                        'SHIFT_END_TIME' => '',
                        'TOTAL_BREAK_HOURS' => '',
                    ]);


        $this->seedContentRegister('master-holidays', [   
                    'STATE' => 'required',
                    'HOLIDAY' => 'required',
                    'DATE' => 'required',
                    'TYPE' => 'required',
        ]);

        $this->seedContentRegister('contract-labour', [
                    'BRANCH_CODE' => 'required',
                    'CONTRACT_LABOUR_NAME' => 'required',
                    'CONTRACT_LABOUR_ADDRESS' => 'required',
                    'CONTRACT_START_DATE' => 'required',
                    'CONTRACT_END_DATE' => '',
                    'NATURE_OF_WORK' => '',
                    'NO_OF_CONTRACT_WORKMEN_EMPLOYED' => 'required',
                    'NO_OF_DAYS_WORKED' => 'required',
                    'NO_OF_MANDAYS_WORKED' => 'required',
        ]);

    $this->seedContentRegister('maternity-benefit', [       
                'BRANCH_CODE' => 'required',
                'EMPLOYEE_ID' => 'required',
                'EMPLOYEE_NAME' => 'required',
                'MATERNITY_START_DATE' => 'required',
                'MATERNITY_END_DATE' => 'required',
                'DISCHARGE_DATE' => '',
                'WOMEN_NOTICE_DATE' => '',
                'CHILD_BIRTH_DATE' => '',
                'PROOF_OF_DELIVERY_DATE' => '',
                'PROOF_ILLNESS_DATE' => '',
                'MATERNITY_BENEFIT_PAID_DATE' => '',
                'SUBSEQUENT_PAYMENT_DATE' => '',
                'BONUS_DATE' => '',
                'WAGES_PAID_DATE' => '',
                'LEAVE_GRANTED_DATE' => '',
                'NOMINATED_PERSON_NAME' => '',
                'IF_WOMEN_DIES_MATERNITY_BENEFIT_PAID_TO_PERSON_ONE' => '',
                'IF_WOMEN_DIES_MATERNITY_BENEFIT_PAID_TO_PERSON_TWO' => '',
                'PREGNANCY_PROOF_DATE' => '',
                'DATE_OF_LEAVE_GRANTED' => '',
                'MATERNITY_REMARKS' => '',      
    ]);

    $this->seedContentRegister('maternity-benefit-paid', [
                'BRANCH_CODE' => 'required',
                'EMPLOYEE_ID' => 'required',
                'EMPLOYEE_NAME' => 'required',
                'CONFINEMENT_START_DATE' => '',
                'CONFINEMENT_END_DATE' => '',
                'MISCARRIAGE_START_DATE' => '',
                'MISCARRIAGE_END_DATE' => '',
                'ILLNESS_START_DATE' => '',
                'ILLNESS_END_DATE' => '',
    ]);

    $this->seedContentRegister('advance-amount', [
          
                'BRANCH_CODE' => 'required',
                'EMPLOYEE_ID' => 'required',
                'EMPLOYEE_NAME' => 'required',
                'ADVANCE_MONTH' => 'required',
                'ADVANCE_PURPOSE' => '',
                'ADVANCE_AMOUNT' => 'required',
                'ADVANCE_AMOUNT_PAID_DATE' => 'required',
                'NO_OF_INSTALLMENT' => '',
                'POSTPONEMENT_GRANTED' => '',
                'POSTPONEMENT_DATE' => '',
                'DATE_OF_TOTAL_AMOUNT_PAID' => '',
                'REMARKS' => '',
            
    ]);

    $this->seedContentRegister('suspension', [
           
                'BRANCH_CODE' => 'required',
                'EMPLOYEE_ID' => 'required',
                'EMPLOYEE_NAME' => 'required',
                'NATURE_MISCONDUCT' => 'required',
                'DATE_OF_SUSPENSION' => 'required',
                'COMMENCEMENT_START_DATE' => '',
                'COMMENCEMENT_END_DATE' => '',
                'RESULT_OF_ENQUIRY' => '',
                'PERCENTAGE_SUBSISTANCE_ALLOWANCE' => '',
                'AMOUNT_OF_SUBSISTANCE_ALLOWANCE_PAID' => '',
                'REMARKS' => '',
    ]);

    $this->seedContentRegister('compliance-skill-wages-range', [     
                'STATE' => 'required',
                'NOTIFICATION_DATE' => 'required',
                'HIGHLY_SKILLED_RANGE' => 'required',
                'SKILLED_RANGE' => 'required',
                'SEMI_SKILLED_RANGE' => 'required',
                'UNSKILLED_RANGE' => 'required',
    ]);
    
    $this->seedContentRegister('employee-education-details', [
                  'education_details' => [
                    'EMPLOYEE_ID' => 'required',
                    'DEGREE' => 'required',
                    'COLLEGE' => '',
                    'BRANCH' => '',
                    'DEGREE_JOINING_DATE' => '',
                    'DEGREE_ENDING_DATE' => '',
                    'DEGREE_STATUS' => '',
                    'CGPA' => '',
                ],      
    ]);

    $this->seedContentRegister('employee-experience-details', [
                 'experience_details' => [
                    'EMPLOYEE_ID' => 'required',
                    'COMPANY_NAME' => 'required',
                    'JOB_TITLE' => '',
                    'DATE_OF_JOINING' => '',
                    'DATE_OF_RELIEVING' => '',
                    'PINCODE' => '',
                    'STATE' => '',
                    'CITY' => '',
                ],
           
    ]);
    $this->seedContentRegister('accident-register', [
        'BRANCH_CODE' => 'required',
        'EMPLOYEE_ID' => 'required',
        'EMPLOYEE_NAME' => 'required',
        'DATE_OF_NOTICE' => 'required',
        'TIME_OF_NOTICE' => '',
        'INSURANCE_NUMBER' => 'required',
        'CAUSE_OF_INJURY' => '',
        'DATE_OF_INJURY' => 'required',
        'NATURE_OF_INJURY' => '',
        'TIME_OF_INJURY' => '',
        'PLACE_OF_INJURY' => '',
        'ACTIVITY_AT_THE_TIME_OF_ACCIDENT' => '',
        'THE_NAME_ADDRESS_AND_OCCUPATION_OF_PERSON_GIVING_NOTICE' => '',
        'THE_NAME_AND_OCCUPATION_OF_PERSON_ENTRY_TO_ACCIDENT_BOOK' => '',
        'THE_NAME_ADDRESS_AND_OCCUPATION_OF_FIRST_WITNESSES' => '',
        'THE_NAME_ADDRESS_AND_OCCUPATION_OF_SECOND_WITNESSES' => '',
        'REMARKS' => '',
    ]);
}

private function seedContentRegister(string $pageName, array $records): void
{
    DB::table('content_register')->updateOrInsert(
        ['page_name' => $pageName],
        [
            'page_name' => $pageName,
            'header_details' => json_encode($records),
            'created_at' => Carbon::now(),
            'updated_at' => Carbon::now(),
        ]
);
}
}