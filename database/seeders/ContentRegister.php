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
     

        DB::table('content_register')->insert([
            'page_name' => 'pay-register',
            'header_details' => json_encode([
                [
                    'BRANCH_CODE' => 'TECH',
                    'E_CODE' => 'CI0062',
                    'NAME_OF_THE_EMPLOYEE' => 'Dilip Dhara',
                    'BASIC' => '666667.00',
                    'DA_VDA' => '0.00',
                    'H_R_A' => '333333.00',
                    'CONV.' => '0.00',
                    'H_R_A_ARREARS' => '0.00',
                    'MED_ALLOW' => '0.00',
                    'ATTENDANCE_BONUS' => '0.00',
                    'SPL_ALL' => '0.00',
                    'OT' => '0.00',
                    'NFT' => '0.00',
                    'MATERNITY_BENEFIT' => '0.00',
                    'OTHERS' => '662667.0',
                    'SUSBSITENCE_ALLOWANCE_IF_ANY' => '0.00',
                    'EARNED_WAGES_TOTAL' => '1662667.00',
                    'ESI' => '0.00',
                    'PF' => '68467.00',
                    'PT' => '200.00',
                    'TDS' => '5771010.00',
                    'SOCIETY' => 'Nil',
                    'INSURANCE' => '27068.00',
                    'SAL_ADV' => '0.00',
                    'FINES' => 'Nil',
                    'DAMAGES_LOSS' => 'Nil', 
                    'OTHER_DEDUCTION' =>'0',
                    'DEDUCTIONS_TOTAL' => '666745.00',
                    'NET_PAYABLE' => '995922.00',
                    'MODE_OF_PAYMENT_CASH_CHEQUE_NO' => 'Through Bank OR Cheque No',
                    'UNPAID_LWF' => 'Nil',  
                    'EARNED_CASHLESS_FORWARD' =>'Nil', 
                    'DATE_OF_PAYMENT' => '31-01-2025',
                    'GRATUITY_NOMINY_NMAE' => 'Bharath',
                    'GRATUITY_AMOUNT' => '10000',
                    'REMARKS' => 'Nill',   

                ],
                [
                    'BRANCH_CODE' => 'TECH',
                    'E_CODE' => 'CI0103',
                    'NAME_OF_THE_EMPLOYEE' => 'Dilip Dhara',
                    'BASIC' => '21100.00',
                    'DA_VDA' => '0.00',
                    'H_R_A' => '10550.00',
                    'CONV.' => '0.00',
                    'H_R_A_ARREARS' => '0.00',
                    'MED_ALLOW' => '0.00',
                    'ATTENDANCE_BONUS' => '0.00',
                    'SPL_ALL' => '0.00',
                    'OT' => '0.00',
                    'NFT' => '0.00',
                    'MATERNITY_BENEFIT' => '0.00',
                    'OTHERS' => '8254.0',
                    'SUSBSITENCE_ALLOWANCE_IF_ANY' => '0.00',
                    'EARNED_WAGES_TOTAL' => '39904.00',
                    'ESI' => '0.00',
                    'PF' => '1800.00',
                    'PT' => '200.00',
                    'TDS' => '0.00',
                    'SOCIETY' => 'Nil',
                    'INSURANCE' => '0.00',       
                    'SAL_ADV' => '0.00',
                    'FINES' => 'Nil',
                    'DAMAGES_LOSS' => 'Nil',
                    'OTHER_DEDUCTION' =>'0',
                    'DEDUCTIONS_TOTAL' => '2000.00',
                    'NET_PAYABLE' => '37904.00',
                    'MODE_OF_PAYMENT_CASH_CHEQUE_NO' => 'Through Bank OR Cheque No',
                    'UNPAID_LWF' => 'Nil',     
                    'EARNED_CASHLESS_FORWARD' =>'Nil', 
                    'DATE_OF_PAYMENT' => '31-01-2025',
                    'GRATUITY_NOMINY_NMAE' => 'Bharath',
                    'GRATUITY_AMOUNT' => '10000',
                    'REMARKS' => 'Nill',
                    
                    ]
            ]),
            'created_at' => Carbon::now(),
            'updated_at' => Carbon::now(),
        ]);
        
        
        DB::table('content_register')->insert([
            'page_name' => 'attendance-register',
            'header_details' => json_encode([
                [
                    'BRANCH_CODE' => 'TECH',
                    'EMPLOYEE_ID' => 'CI0062',
                    'EMPLOYEE_NAME' => 'Dilip Dhara',
                    'ESI_NO' => '-',
                    'PF_NO' => 'BGBNG207438300010035',
                    'EAGES_fIXED_INCLUDING_VDA' => '162667.00',
                    '01-01-2025' => 'P',
                    '02-01-2025' => 'A',
                    '03-01-2025' => 'P',
                    '04-01-2025' => 'SL',
                    '05-01-2025' => 'P',
                    '06-01-2025' => 'P',
                    '07-01-2025' => 'P',
                    '08-01-2025' => 'A',
                    '09-01-2025' => 'PL',
                    '10-01-2025' => 'P',
                    '11-01-2025' => 'P',
                    '12-01-2025' => 'P',
                    '13-01-2025' => 'CL',
                    '14-01-2025' => 'P',
                    '15-01-2025' => 'P',
                    '16-01-2025' => 'P',
                    '17-01-2025' => 'ML',
                    '18-01-2025' => 'P',
                    '19-01-2025' => 'A',
                    '20-01-2025' => 'P',
                    '21-01-2025' => 'P',
                    '22-01-2025' => 'P',
                    '23-01-2025' => 'P',
                    '24-01-2025' => 'PL',
                    '25-01-2025' => 'H',
                    '26-01-2025' => 'P',
                    '27-01-2025' => 'H',
                    '28-01-2025' => 'P',
                    '29-01-2025' => 'P',
                    '30-01-2025' => 'H',
                    '31-01-2025' => 'P',
                    'ABSENT' => 3,
                    'PRESENT' => 20,
                    'LEAVES' => 'SL:1, PL:2, CL:1, ML:1',
                    'HD' => 0,
                    'NO_OF_PAYABLE_DAYS' => 22,
                    'TOTAL_OT_HOURS_WORKED' => '-',
                    'CARRY_FORWARD_LEAVE' => 'PL:10',
                    'REMARKS' => 'Nill',
                ],
                [
                    'BRANCH_CODE' => 'TECH',
                    'EMPLOYEE_ID' => 'CI0103',
                    'EMPLOYEE_NAME' => 'Jayanthi Margaret',
                    'ESI_NO' => '-',
                    'PF_NO' => 'BGBNG207438300010040',
                    'EAGES_fIXED_INCLUDING_VDA' => '39904.00',
                    '01-01-2025' => 'P',
                    '02-01-2025' => 'SL',
                    '03-01-2025' => 'P',
                    '04-01-2025' => 'P',
                    '05-01-2025' => 'A',
                    '06-01-2025' => 'CL',
                    '07-01-2025' => 'P',
                    '08-01-2025' => 'P',
                    '09-01-2025' => 'P',
                    '10-01-2025' => 'P',
                    '11-01-2025' => 'P',
                    '12-01-2025' => 'P',
                    '13-01-2025' => 'PL',
                    '14-01-2025' => 'P',
                    '15-01-2025' => 'A',
                    '16-01-2025' => 'P',
                    '17-01-2025' => 'ML',
                    '18-01-2025' => 'P',
                    '19-01-2025' => 'P',
                    '20-01-2025' => 'P',
                    '21-01-2025' => 'P',
                    '22-01-2025' => 'H',
                    '23-01-2025' => 'P',
                    '24-01-2025' => 'P',
                    '25-01-2025' => 'H',
                    '26-01-2025' => 'P',
                    '27-01-2025' => 'H',
                    '28-01-2025' => 'P',
                    '29-01-2025' => 'A',
                    '30-01-2025' => 'H',
                    '31-01-2025' => 'P',
                    'ABSENT' => 4,
                    'PRESENT' => 19,
                    'LEAVES' => 'SL:1, PL:1, CL:1, ML:1',
                    'HD' => 0,
                    'NO_OF_PAYABLE_DAYS' => 23,
                    'TOTAL_OT_HOURS_WORKED' => '-',
                    'CARRY_FORWARD_LEAVE' => 'PL:15',
                    'REMARKS' => 'Nill',
                ]
            ]),
            'created_at' => Carbon::now(),
            'updated_at' => Carbon::now(),
        ]);

        DB::table('content_register')->insert([
            'page_name' => 'child-labour',
            'header_details' => json_encode([
                [
                    'BRANCH_CODE' => 'TECH',
                    'CHILD_NAME' => 'Amit Kumar',
                    'FATHER_NAME' => 'Rajesh Kumar',
                    'DATE_OF_BIRTH' => '12-02-2010',
                    'DATE_OF_JOINING' => '15-01-2025', // Capitalized key name
                    'DAILY_HOURS_OF_WORK' => '5', // Capitalized key name
                    'NATURE_OF_WORK' => 'Cleaning Assistant', // Capitalized key name
                    'INTERVALS_OF_REST' => '2 hours', // Capitalized key name
                    'WAGES_PAID' => '15000', // Capitalized key name
                    'REMARKS' => 'Good work ethic', // Capitalized key name
                    'PERMANET_ADDRESS' => 'KURNOOL-AP',

                ],
                [
                    'BRANCH_CODE' => 'TECH',
                    'CHILD_NAME' => 'Rani Sharma',
                    'FATHER_NAME' => 'Mukesh Sharma',
                    'DATE_OF_BIRTH' => '05-08-2012',
                    'DATE_OF_JOINING' => '10-12-2025',
                    'DAILY_HOURS_OF_WORK' => '4',
                    'NATURE_OF_WORK' => 'Helper in kitchen',
                    'INTERVALS_OF_REST' => '1 hour',
                    'WAGES_PAID' => '12000',
                    'REMARKS' => 'Needs supervision',
                    'PERMANET_ADDRESS' => 'GUDIWADA-AP',
                ],
                [
                    'BRANCH_CODE' => 'TECH',
                    'CHILD_NAME' => 'Suraj Verma',
                    'FATHER_NAME' => 'Kishan Verma',
                    'DATE_OF_BIRTH' => '22-04-2011',
                    'DATE_OF_JOINING' => '01-01-2025',
                    'DAILY_HOURS_OF_WORK' => '6',
                    'NATURE_OF_WORK' => 'Delivery helper',
                    'INTERVALS_OF_REST' => '30 minutes',
                    'WAGES_PAID' => '20000',
                    'REMARKS' => 'Excellent performance',
                    'PERMANET_ADDRESS' => 'Bangloure-Karnataka',

                ],
            ])
        ]);
        



        DB::table('content_register')->insert([
            'page_name' => 'ease-compliance-lwf',
            'header_details' => json_encode([
                [
                    'BRANCH_CODE' => 'TECH',
                    'EMP_CODE' => 'CI0062',
                    'EMPLOYEE_NAME' => 'Dilip Dhara',
                    'CATEGORY' => 'High Skilled',
                ],
                [
                    'BRANCH_CODE' => 'TECH',
                    'EMP_CODE' => 'CI003',
                    'EMPLOYEE_NAME' => 'Dilip Dhara',
                    'CATEGORY' => 'Skilled',
                ],
                [
                    'BRANCH_CODE' => 'TECH',
                    'EMP_CODE' => 'CI002',
                    'EMPLOYEE_NAME' => 'Dilip Dhara',
                    'CATEGORY' => 'Semi Skilled',
                ],
                [
                    'BRANCH_CODE' => 'TECH',
                    'EMP_CODE' => 'CI001',
                    'EMPLOYEE_NAME' => 'Dilip Dhara',
                    'CATEGORY' => 'UnSkilled',
                ]
            ]),
            'created_at' => Carbon::now(),
            'updated_at' => Carbon::now(),
        ]);

        DB::table('content_register')->insert([
            'page_name' => 'employee-details',
            'header_details' => json_encode([
                [
                    'personal_details' => [
                        'TITLE' => 'Mr',
                        'FIRST_NAME' => 'Dilip Dhara',
                        'MIDDLE_NAME' => 'M',
                        'LAST_NAME' => 'M R',
                        'DATE_OF_BIRTH' => '22-04-2011',
                        'PLACE_OF_BIRTH' => 'Bangalore',
                        'GENDER' => 'Female',
                        'FATHER_NAME' => 'Shiva',
                        'MOTHER_NAME' => 'Asha',
                        'MARITAL_STATUS' => 'Single',
                        'SPOUSE_NAME' => '',
                        'RELIGION' => 'Hindu',
                        'NATIONALITY' => 'Indian',
                        'BLOOD_GROUP' => 'O+',
                        'PHYSICAL_HANDICAPPED' => 'Yes',
                    ],
                    'contact_details' => [
                        'MOBILE_NUMBER' => '9753245678',
                        'ALTERNATE_MOBILE_NUMBER' => '8907646574',
                        'OFFICIAL_EMAIL_ID' => 'dilip123@gmail.com',
                        'PERSONAL_EMAIL_ID' => 'dilip123@gmail.com',
                        'WORK_PHONE_NUMBER' => '3456789098',
                    ],
                    'address_details' => [
                        'CURRENT_ADDRESS' => '123 Main Street',
                        'CURRENT_COUNTRY' => 'India',
                        'CURRENT_PINCODE' => '560001',
                        'CURRENT_STATE' => 'Karnataka',
                        'CURRENT_CITY' => 'Bengaluru',
                        'PERMANENT_ADDRESS' => '456 Elm Street',
                        'PERMANENT_COUNTRY' => 'India',
                        'PERMANENT_PINCODE' => '110001',
                        'PERMANENT_STATE' => 'Delhi',
                        'PERMANENT_CITY' => 'New Delhi',
                    ],
                    'bank_details' => [
                        'BANK_NAME' => 'XYZ Bank',
                        'ACCOUNT_HOLDER_NAME' => 'Dilip Dhara',
                        'BANK_ACCOUNT_NUMBER' => '1234567890123456',
                        'IFSC_CODE' => 'XYZB0001234',
                    ],
                    'identity_information' => [
                        'AADHAAR_CARD_NUMBER' => '345676568987',
                        'PAN_CARD_NUMBER' => 'ABCDE1234F',
                    ],
                    'job_details' => [
                        'EMPLOYEE_ID' => 'CI0001',
                        'BRANCH_CODE' => 'WMIS',
                        'BUSINESS_UNIT' => 'SALES',
                        'DEPARTMENT' => 'HR',
                        'DESIGNATION' => 'ENGINEER',
                        'GRADE' => 'A',
                        'BAND' => 'ABC',
                        'REPORTING_MANAGER_NAME' => 'XYZ',
                        'ENTITY_DATE_OF_JOINING' => '01-04-202025',
                        'GROUP_DATE_OF_JOINING' => '07-09-202025',
                        'EMPLOYMENT_TYPE' => 'PART TIME',
                        'POSITION_START_DATE' => '02-07-202025',
                        'POSITION_END_DATE' => '07-09-202025',
                        'WORKING_LOCATION_CODE' => '12344',
                        'WORKING_LOCATION_NAME' => 'CHEN',
                        'WORKING_ZONE' => 'SOUTH',
                        'WORKING_STATE' => 'KARNATAKA',
                        'WORKING_CITY' => 'DAVANAGERE',
                        'STATUTORY_LOCATION_CODE' => '577201',
                        'STATUTORY_LOCATION_NAME' => 'KARNATAKA',
                        'STATUTORY_ZONE' => 'SOUTH',
                        'STATUTORY_STATE' => 'KARNATAKA',
                        'STATUTORY_CITY' => 'SHIMOGA',
                        'SHIFT_START_TIME' => '9:30',
                        'SHIFT_END_TIME' => '17:30',
                        'TOTAL_BREAK_HOURS' => '2',

                    ],

                ],
                [
                    'personal_details' => [
                        'TITLE' => 'Mrs',
                        'FIRST_NAME' => 'Raj Kumar',
                        'MIDDLE_NAME' => 'S',
                        'LAST_NAME' => 'Sharma',
                        'DATE_OF_BIRTH' => '10-03-1985',
                        'PLACE_OF_BIRTH' => 'Delhi',
                        'GENDER' => 'Male',
                        'FATHER_NAME' => 'Mahesh',
                        'MOTHER_NAME' => 'Kavita',
                        'MARITAL_STATUS' => 'Married',
                        'SPOUSE_NAME' => 'Divya',
                        'RELIGION' => 'Hindu',
                        'NATIONALITY' => 'Indian',
                        'BLOOD_GROUP' => 'A+',
                        'PHYSICAL_HANDICAPPED' => 'No',
                    ],
                    'contact_details' => [
                        'MOBILE_NUMBER' => '9876543212',
                        'ALTERNATE_MOBILE_NUMBER' => '9876543212',
                        'OFFICIAL_EMAIL_ID' => 'raj123@gmail.com',
                        'PERSONAL_EMAIL_ID' => 'raj123@gmail.com',
                        'WORK_PHONE_NUMBER' => '8776444599',
                    ],
                    'address_details' => [
                        'CURRENT_ADDRESS' => '123 Main Street',
                        'CURRENT_COUNTRY' => 'India',
                        'CURRENT_PINCODE' => '560001',
                        'CURRENT_STATE' => 'Karnataka',
                        'CURRENT_CITY' => 'Bengaluru',
                        'PERMANENT_ADDRESS' => '456 Elm Street',
                        'PERMANENT_COUNTRY' => 'India',
                        'PERMANENT_PINCODE' => '110001',
                        'PERMANENT_STATE' => 'Delhi',
                        'PERMANENT_CITY' => 'New Delhi',
                    ],
                    'bank_details' => [
                        'BANK_NAME' => 'XYZ Bank',
                        'ACCOUNT_HOLDER_NAME' => 'Raj Kumar',
                        'BANK_ACCOUNT_NUMBER' => '1234567890123456',
                        'IFSC_CODE' => 'XYZB0001234',
                    ],
                    'identity_information' => [
                        'AADHAAR_CARD_NUMBER' => '977655446',
                        'PAN_CARD_NUMBER' => 'ABCDE1234F',
                    ],
                    'job_details' => [
                        'EMPLOYEE_ID' => 'CI0002',
                        'BRANCH_CODE' => 'WMIS',
                        'BUSINESS_UNIT' => 'FINANCE',
                        'DEPARTMENT' => 'ACCOUNTS',
                        'DESIGNATION' => 'MANAGER',
                        'GRADE' => 'B',
                        'BAND' => 'DEF',
                        'REPORTING_MANAGER_NAME' => 'ABC',
                        'ENTITY_DATE_OF_JOINING' => '15-05-2023',
                        'GROUP_DATE_OF_JOINING' => '20-06-2023',
                        'EMPLOYMENT_TYPE' => 'FULL TIME',
                        'POSITION_START_DATE' => '01-06-2023',
                        'POSITION_END_DATE' => 'NA',
                        'WORKING_LOCATION_CODE' => '67890',
                        'WORKING_LOCATION_NAME' => 'DEL',
                        'WORKING_ZONE' => 'NORTH',
                        'WORKING_STATE' => 'DELHI',
                        'WORKING_CITY' => 'NEW DELHI',
                        'STATUTORY_LOCATION_CODE' => '110001',
                        'STATUTORY_LOCATION_NAME' => 'DELHI',
                        'STATUTORY_ZONE' => 'NORTH',
                        'STATUTORY_STATE' => 'DELHI',
                        'STATUTORY_CITY' => 'NEW DELHI',
                        'SHIFT_START_TIME' => '9:30',
                        'SHIFT_END_TIME' => '17:30',
                        'TOTAL_BREAK_HOURS' => '2',
                    ],
                    
                ],
                // Add other records similarly
            ]),
            'created_at' => Carbon::now(),
            'updated_at' => Carbon::now(),
        ]);
           
        DB::table('content_register')->insert([
            'page_name' => 'master-holidays',
            'header_details' => json_encode([
                [
                    'STATE' => 'Karnataka',
                    'HOLIDAY' => 'Sankranthi',
                    'DATE' => '20-06-2023',
                    'TYPE' => 'National',
                ],
                [
                    'STATE' => 'Haryana',
                    'HOLIDAY' => 'Diwali',
                    'DATE' => '20-06-2023',
                    'TYPE' => 'Regional',
                ],
                [
                    'STATE' => 'Uttarakhand',
                    'HOLIDAY' => 'Navarathri',
                    'DATE' => '20-06-2023',
                    'TYPE' => 'Optional',
                ]
            ]),
            'created_at' => Carbon::now(),
            'updated_at' => Carbon::now(),
        ]);
        DB::table('content_register')->insert([
            'page_name' => 'contract-labour',
            'header_details' => json_encode([
                [
                    'BRANCH_CODE' => 'TECH',
                    'CONTRACT_LABOUR_NAME' => 'Anusha B V',
                    'CONTRACT_LABOUR_ADDRESS' => 'Bangalore',
                    'CONTRACT_START_DATE' => '12-06-2023',
                    'CONTRACT_END_DATE' => '12-06-2025',
                    'NATURE_OF_WORK' => 'Cleaner',
                    'NO_OF_CONTRACT_WORKMEN_EMPLOYED' => 2,
                    'NO_OF_DAYS_WORKED' => 2,
                    'NO_OF_MANDAYS_WORKED' => 5,
                ],
                [
                    'BRANCH_CODE' => 'TECH',
                    'CONTRACT_LABOUR_NAME' => 'Anjali C R',
                    'CONTRACT_LABOUR_ADDRESS' => 'Bangalore',
                    'CONTRACT_START_DATE' => '18-10-2023',
                    'CONTRACT_END_DATE' => '12-08-2025',
                    'NATURE_OF_WORK' => 'Cleaner',
                    'NO_OF_CONTRACT_WORKMEN_EMPLOYED' => 4,
                    'NO_OF_DAYS_WORKED' => 5,
                    'NO_OF_MANDAYS_WORKED' => 6,
                ]
            ]),
            'created_at' => Carbon::now(),
            'updated_at' => Carbon::now(),
        ]);
        DB::table('content_register')->insert([
            'page_name' => 'maternity-benefit',
            'header_details' => json_encode([
                [
                    'BRANCH_CODE' => 'TECH',
                    'EMPLOYEE_ID' => 'CI0062',
                    'EMPLOYEE_NAME' => 'Deepthi',
                    'MATERNITY_START_DATE' => '15-02-2024',
                    'MATERNITY_END_DATE' => '15-08-2024',
                    'DISCHARGE_DATE' => '06-08-2024',
                    'WOMEN_NOTICE_DATE' => '06-08-2024',
                    'CHILD_BIRTH_DATE' => '06-08-2024',
                    'PROOF_OF_DELIVERY_DATE' => '06-08-2024',
                    'PROOF_ILLNESS_DATE' => '06-08-2024',
                    'MATERNITY_BENEFIT_PAID_DATE' => '06-08-2024',
                    'SUBSEQUENT_PAYMENT_DATE' => '06-08-2024',
                    'BONUS_DATE' => '06-08-2024',
                    'WAGES_PAID_DATE' => '06-08-2024',
                    'LEAVE_GRANTED_DATE' => '06-08-2024',
                    'NOMINATED_PERSON_NAME' => 'Sunitha',
                    'IF_WOMEN_DIES_MATERNITY_BENEFIT_PAID_TO_PERSON_ONE' => 'Kavitha',
                    'IF_WOMEN_DIES_MATERNITY_BENEFIT_PAID_TO_PERSON_TWO' => 'Kavitha',
                    'PREGNANCY_PROOF_DATE' => '06-08-2024',
                    'DATE_OF_LEAVE_GRANTED' => '06-08-2024',
                    'MATERNITY_REMARKS' => '',
                ],
                [
                    'BRANCH_CODE' => 'TECH',
                    'EMPLOYEE_ID' => 'CI0063',
                    'EMPLOYEE_NAME' => 'Anita Sharma',
                    'MATERNITY_START_DATE' => '20-03-2024',
                    'MATERNITY_END_DATE' => '20-09-2024',
                    'DISCHARGE_DATE' => '10-09-2024',
                    'WOMEN_NOTICE_DATE' => '10-09-2024',
                    'CHILD_BIRTH_DATE' => '10-09-2024',
                    'PROOF_OF_DELIVERY_DATE' => '10-09-2024',
                    'PROOF_ILLNESS_DATE' => '10-09-2024',
                    'MATERNITY_BENEFIT_PAID_DATE' => '10-09-2024',
                    'SUBSEQUENT_PAYMENT_DATE' => '10-09-2024',
                    'BONUS_DATE' => '10-09-2024',
                    'WAGES_PAID_DATE' => '10-09-2024',
                    'LEAVE_GRANTED_DATE' => '10-09-2024',
                    'NOMINATED_PERSON_NAME' => 'Meera',
                    'IF_WOMEN_DIES_MATERNITY_BENEFIT_PAID_TO_PERSON_ONE' => 'Rita',
                    'IF_WOMEN_DIES_MATERNITY_BENEFIT_PAID_TO_PERSON_TWO' => 'Rita',
                    'PREGNANCY_PROOF_DATE' => '10-09-2024',
                    'DATE_OF_LEAVE_GRANTED' => '10-09-2024',
                    'MATERNITY_REMARKS' => '',
                ]
                
            ]),
            'created_at' => Carbon::now(),
            'updated_at' => Carbon::now(),
        ]);

        DB::table('content_register')->insert([
            'page_name' => 'maternity-benefit-paid',
            'header_details' => json_encode([
                [
                    'BRANCH_CODE' => 'TECH',
                    'EMPLOYEE_ID' => 'CI0062',
                    'EMPLOYEE_NAME' => 'Deepthi',
                    'CONFINEMENT_START_DATE' => '15-02-2024',
                    'CONFINEMENT_END_DATE' => '15-08-2024',
                    'MISCARRIAGE_START_DATE' => '06-08-2024',
                    'MISCARRIAGE_END_DATE' => '06-08-2024',
                    'ILLNESS_START_DATE' => '06-08-2024',
                    'ILLNESS_END_DATE' => '06-08-2024',
                ],
                [
                    'BRANCH_CODE' => 'TECH',
                    'EMPLOYEE_ID' => 'CI0063',
                    'EMPLOYEE_NAME' => 'Anita Sharma',
                    'CONFINEMENT_START_DATE' => '15-02-2024',
                    'CONFINEMENT_END_DATE' => '10-09-2024',
                    'MISCARRIAGE_START_DATE' => '06-08-2024',
                    'MISCARRIAGE_END_DATE' => '10-09-2024',
                    'ILLNESS_START_DATE' => '06-08-2024',
                    'ILLNESS_END_DATE' => '10-09-2024',
                ]
                
            ]),
            'created_at' => Carbon::now(),
            'updated_at' => Carbon::now(),
        ]);

        DB::table('content_register')->insert([
            'page_name' => 'advance-amount',
            'header_details' => json_encode([
                [
                    'BRANCH_CODE' => 'TECH',
                    'EMPLOYEE_ID' => 'CI0062',
                    'EMPLOYEE_NAME' => 'Deepthi',
                    'ADVANCE_MONTH' => '06-08-2024',
                    'ADVANCE_PURPOSE' => 'EMI',
                    'ADVANCE_AMOUNT' => '10000',
                    'ADVANCE_AMOUNT_PAID_DATE' => '06-08-2024',
                    'NO_OF_INSTALLMENT' => 2,
                    'POSTPONEMENT_GRANTED' => 'Yes',
                    'POSTPONEMENT_DATE' => '06-08-2024',
                    'DATE_OF_TOTAL_AMOUNT_PAID' => '06-08-2024',
                    'REMARKS' => '',
                ],
                [
                    'BRANCH_CODE' => 'TECH',
                    'EMPLOYEE_ID' => 'CI0063',
                    'EMPLOYEE_NAME' => 'Anita Sharma',
                    'ADVANCE_MONTH' => '06-10-2024',
                    'ADVANCE_PURPOSE' => 'EMI',
                    'ADVANCE_AMOUNT' => '15000',
                    'ADVANCE_AMOUNT_PAID_DATE' => '06-08-2024',
                    'NO_OF_INSTALLMENT' => 0,
                    'POSTPONEMENT_GRANTED' => 'No',
                    'POSTPONEMENT_DATE' => '',
                    'DATE_OF_TOTAL_AMOUNT_PAID' => '06-08-2024',
                    'REMARKS' => '',
                ]
                
            ]),
            'created_at' => Carbon::now(),
            'updated_at' => Carbon::now(),
        ]);

        DB::table('content_register')->insert([
            'page_name' => 'suspension',
            'header_details' => json_encode([
                [
                    'BRANCH_CODE' => 'TECH',
                    'EMPLOYEE_ID' => 'CI0005',
                    'EMPLOYEE_NAME' => 'Deepthi',
                    'NATURE_MISCONDUCT' => 'damaging company property.',
                    'DATE_OF_SUSPENSION' => '2021-02-12',
                    'COMMENCEMENT_START_DATE' => '2021-02-12',
                    'COMMENCEMENT_END_DATE' => '2021-02-17',
                    'RESULT_OF_ENQUIRY' => 'solve the problem',
                    'PERCENTAGE_SUBSISTANCE_ALLOWANCE' => 2,
                    'AMOUNT_OF_SUBSISTANCE_ALLOWANCE_PAID' => 2000,
                    'REMARKS' => '',
                ],
                [
                    'BRANCH_CODE' => 'TECH',
                    'EMPLOYEE_ID' => 'CI0062',
                    'EMPLOYEE_NAME' => 'Raj Kumar',
                    'NATURE_MISCONDUCT' => 'damaging company property.',
                    'DATE_OF_SUSPENSION' => '2021-05-02',
                    'COMMENCEMENT_START_DATE' => '2021-05-12',
                    'COMMENCEMENT_END_DATE' => '2021-07-20',
                    'RESULT_OF_ENQUIRY' => 'solve the problem',
                    'PERCENTAGE_SUBSISTANCE_ALLOWANCE' => 4,
                    'AMOUNT_OF_SUBSISTANCE_ALLOWANCE_PAID' => 1000,
                    'REMARKS' => '',
                ]
            ]),
            'created_at' => Carbon::now(),
            'updated_at' => Carbon::now(),
        ]);

        
        DB::table('content_register')->insert([
            'page_name' => 'compliance-skill-wages-range',
            'header_details' => json_encode([
                [
                    'STATE' => 'Karnakata',
                    'NOTIFICATION_DATE' => '2021-05-02',
                    'HIGHLY_SKILLED_RANGE' => '40000',
                    'SKILLED_RANGE' => '35000',
                    'SEMI_SKILLED_RANGE' => '30000',
                    'UNSKILLED_RANGE' => '20000',
                ],
                [
                    'STATE' => 'Haryana',
                    'NOTIFICATION_DATE' => '2022-01-02',
                    'HIGHLY_SKILLED_RANGE' => '45000',
                    'SKILLED_RANGE' => '38000',
                    'SEMI_SKILLED_RANGE' => '29000',
                    'UNSKILLED_RANGE' => '20000',             ]
            ]),
            'created_at' => Carbon::now(),
            'updated_at' => Carbon::now(),
        ]);
        
        DB::table('content_register')->insert([
            'page_name' => 'employee-education-details',
            'header_details' => json_encode([
                [
                    'education_details' => [
                        'EMPLOYEE_ID' => 'CI0001',
                        'DEGREE' => 'B.Tech',
                        'COLLEGE' => 'XYZ University',
                        'BRANCH' => 'Computer Science',
                        'DEGREE_JOINING_DATE' => '01-08-2018',
                        'DEGREE_ENDING_DATE' => '31-05-2022',
                        'DEGREE_STATUS' => 'Completed',
                        'CGPA' => '8.5',
                    ],

                ],
                [
                    'education_details' => [
                        'EMPLOYEE_ID' => 'CI0011',
                        'DEGREE' => 'B.Tech',
                        'COLLEGE' => 'XYZ University',
                        'BRANCH' => 'Computer Science',
                        'DEGREE_JOINING_DATE' => '01-01-2018',
                        'DEGREE_ENDING_DATE' => '31-05-2022',
                        'DEGREE_STATUS' => 'Completed',
                        'CGPA' => '8.5',
                    ],
                    
                ],
                // Add other records similarly
            ]),
            'created_at' => Carbon::now(),
            'updated_at' => Carbon::now(),
        ]);

        DB::table('content_register')->insert([
            'page_name' => 'employee-experience-details',
            'header_details' => json_encode([
                [
                    'experience_details' => [
                        'EMPLOYEE_ID' => 'CI0011',
                        'COMPANY_NAME' => 'ABC Technologies',
                        'JOB_TITLE' => 'Software Engineer',
                        'DATE_OF_JOINING' => 'September-2014',
                        'DATE_OF_RELIEVING' => 'January-2016',
                        'PINCODE' => '560100',
                        'STATE' => 'Karnataka',
                        'CITY' => 'Bangalore',
                    ],

                ],
                [
                    'experience_details' => [
                        'EMPLOYEE_ID' => 'CI0001',
                        'COMPANY_NAME' => 'ABC Technologies',
                        'JOB_TITLE' => 'Software Engineer',
                        'DATE_OF_JOINING' => 'February-2020',
                        'DATE_OF_RELIEVING' => 'June-2023',
                        'PINCODE' => '560100',
                        'STATE' => 'Karnataka',
                        'CITY' => 'Bangalore',
                    ],
                    
                ],
                // Add other records similarly
            ]),
            'created_at' => Carbon::now(),
            'updated_at' => Carbon::now(),
        ]);
    }
  }