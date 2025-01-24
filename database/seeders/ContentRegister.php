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
                    'OTHERS' => '0.00',
                    'DEDUCTIONS_TOTAL' => '666745.00',
                    'NET_PAYABLE' => '995922.00',
                    'MODE_OF_PAYMENT_CASH_CHEQUE_NO' => 'Through Bank OR Cheque No',
                    'UNPAID_LWF' => 'Nil',     

                ],
                [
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
                    'OTHERS' => '0.00',
                    'DEDUCTIONS_TOTAL' => '2000.00',
                    'NET_PAYABLE' => '37904.00',
                    'MODE_OF_PAYMENT_CASH_CHEQUE_NO' => 'Through Bank OR Cheque No',
                    'UNPAID_LWF' => 'Nil',     
     
                    
                    
                    ]
            ]),
            'created_at' => Carbon::now(),
            'updated_at' => Carbon::now(),
        ]);
        
        
        DB::table('content_register')->insert([
            'page_name' => 'attendance-register',
            'header_details' => json_encode([
                [
                    'EMPLOYEE_ID' => 'CI0062',
                    'EMPLOYEE_NAME' => 'Dilip Dhara',
                    'ESI_NO' => '-',
                    'PF_NO' => 'BGBNG207438300010035',
                    'EAGES_fIXED_INCLUDING_VDA' => '162667.00',
                    '01-Dec-24' => 'P',
                    '02-Dec-24' => 'A',
                    '03-Dec-24' => 'P',
                    '04-Dec-24' => 'SL',
                    '05-Dec-24' => 'P',
                    '06-Dec-24' => 'P',
                    '07-Dec-24' => 'P',
                    '08-Dec-24' => 'A',
                    '09-Dec-24' => 'PL',
                    '10-Dec-24' => 'P',
                    '11-Dec-24' => 'P',
                    '12-Dec-24' => 'P',
                    '13-Dec-24' => 'CL',
                    '14-Dec-24' => 'P',
                    '15-Dec-24' => 'P',
                    '16-Dec-24' => 'P',
                    '17-Dec-24' => 'ML',
                    '18-Dec-24' => 'P',
                    '19-Dec-24' => 'A',
                    '20-Dec-24' => 'P',
                    '21-Dec-24' => 'P',
                    '22-Dec-24' => 'P',
                    '23-Dec-24' => 'P',
                    '24-Dec-24' => 'PL',
                    '25-Dec-24' => 'H',
                    '26-Dec-24' => 'P',
                    '27-Dec-24' => 'H',
                    '28-Dec-24' => 'P',
                    '29-Dec-24' => 'P',
                    '30-Dec-24' => 'H',
                    '31-Dec-24' => 'P',
                    'ABSENT' => 3,
                    'PRESENT' => 20,
                    'LEAVES' => 'SL:1, PL:2, CL:1, ML:1',
                    'HD' => 0,
                    'NO_OF_PAYABLE_DAYS' => 22,
                    'TOTAL_OT_HOURS_WORKED' => '-',
                ],
                [
                    'EMPLOYEE_ID' => 'CI0103',
                    'EMPLOYEE_NAME' => 'Jayanthi Margaret',
                    'ESI_NO' => '-',
                    'PF_NO' => 'BGBNG207438300010040',
                    'EAGES_fIXED_INCLUDING_VDA' => '39904.00',
                    '01-Dec-24' => 'P',
                    '02-Dec-24' => 'SL',
                    '03-Dec-24' => 'P',
                    '04-Dec-24' => 'P',
                    '05-Dec-24' => 'A',
                    '06-Dec-24' => 'CL',
                    '07-Dec-24' => 'P',
                    '08-Dec-24' => 'P',
                    '09-Dec-24' => 'P',
                    '10-Dec-24' => 'P',
                    '11-Dec-24' => 'P',
                    '12-Dec-24' => 'P',
                    '13-Dec-24' => 'PL',
                    '14-Dec-24' => 'P',
                    '15-Dec-24' => 'A',
                    '16-Dec-24' => 'P',
                    '17-Dec-24' => 'ML',
                    '18-Dec-24' => 'P',
                    '19-Dec-24' => 'P',
                    '20-Dec-24' => 'P',
                    '21-Dec-24' => 'P',
                    '22-Dec-24' => 'H',
                    '23-Dec-24' => 'P',
                    '24-Dec-24' => 'P',
                    '25-Dec-24' => 'H',
                    '26-Dec-24' => 'P',
                    '27-Dec-24' => 'H',
                    '28-Dec-24' => 'P',
                    '29-Dec-24' => 'A',
                    '30-Dec-24' => 'H',
                    '31-Dec-24' => 'P',
                    'ABSENT' => 4,
                    'PRESENT' => 19,
                    'LEAVES' => 'SL:1, PL:1, CL:1, ML:1',
                    'HD' => 0,
                    'NO_OF_PAYABLE_DAYS' => 23,
                    'TOTAL_OT_HOURS_WORKED' => '-',
                ]
            ]),
            'created_at' => Carbon::now(),
            'updated_at' => Carbon::now(),
        ]);

        DB::table('content_register')->insert([
            'page_name' => 'child-labour',
            'header_details' => json_encode([
                [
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
                    'CHILD_NAME' => 'Rani Sharma',
                    'FATHER_NAME' => 'Mukesh Sharma',
                    'DATE_OF_BIRTH' => '05-08-2012',
                    'DATE_OF_JOINING' => '10-12-2024',
                    'DAILY_HOURS_OF_WORK' => '4',
                    'NATURE_OF_WORK' => 'Helper in kitchen',
                    'INTERVALS_OF_REST' => '1 hour',
                    'WAGES_PAID' => '12000',
                    'REMARKS' => 'Needs supervision',
                    'PERMANET_ADDRESS' => 'GUDIWADA-AP',
                ],
                [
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
                    'EMP_CODE' => 'CI0062',
                    'EMPLOYEE_NAME' => 'Dilip Dhara',
                    'CATEGORY' => 'High Skilled',
                ],
                [
                    'EMP_CODE' => 'CI003',
                    'EMPLOYEE_NAME' => 'Dilip Dhara',
                    'CATEGORY' => 'Skilled',
                ],
                [
                    'EMP_CODE' => 'CI002',
                    'EMPLOYEE_NAME' => 'Dilip Dhara',
                    'CATEGORY' => 'Semi Skilled',
                ],
                [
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
                        'RELIGION' => 'Hindu',
                        'NATIONALITY' => 'Indian',
                        'BLOOD_GROUP' => 'O+',
                        'PHYSICAL_HANDICAPPED' => 'Yes',
                    ],
                    'job_details' => [
                        'EMPLOYEE_ID' => 'CI0001',
                        'BUSINESS_UNIT' => 'SALES',
                        'DEPARTMENT' => 'HR',
                        'DESIGNATION' => 'ENGINEER',
                        'GRADE' => 'A',
                        'BAND' => 'ABC',
                        'REPORTING_MANAGER_NAME' => 'XYZ',
                        'ENTITY_DATE_OF_JOINING' => '01-04-2024',
                        'GROUP_DATE_OF_JOINING' => '07-09-2024',
                        'EMPLOYMENT_TYPE' => 'PART TIME',
                        'POSITION_START_DATE' => '02-07-2024',
                        'POSITION_END_DATE' => '07-09-2024',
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
                    ],
                    'contact_details' => [
                        'MOBILE_NUMBER' => '9876543212',
                        'ALTERNATE_MOBILE_NUMBER' => '9876543212',
                        'OFFICIAL_EMAIL_ID' => 'anusha123@gmail.com',
                        'PERSONAL_EMAIL_ID' => 'anusha123@gmail.com',
                        'WORK_PHONE_NUMBER' => '9845673218',
                    ],
                    'address_details' => [
                        'CURRENT_STREET_ADDRESS' => '123 Main Street',
                        'CURRENT_NATIONALITY' => 'Indian',
                        'CURRENT_PINCODE' => '560001',
                        'CURRENT_STATE' => 'Karnataka',
                        'CURRENT_CITY' => 'Bengaluru',
                        'PERMANENT_STREET_ADDRESS' => '456 Elm Street',
                        'PERMANENT_NATIONALITY' => 'Indian',
                        'PERMANENT_PINCODE' => '110001',
                        'PERMANENT_STATE' => 'Delhi',
                        'PERMANENT_CITY' => 'New Delhi',
                    ],
                    'bank_details' => [
                        'BANK_NAME' => 'XYZ Bank',
                        'ACCOUNT_HOLDER_NAME' => 'Anusha',
                        'BANK_ACCOUNT_NUMBER' => '1234567890123456',
                        'IFSC_CODE' => 'XYZB0001234',
                    ],
                    'identity_information' => [
                        'AADHAR_NUMBER' => '1234 5678 9012',
                        'PAN_NUMBER' => 'ABCDE1234F',
                    ],
                    'education_details' => [
                        'DEGREE' => 'B.Tech',
                        'COLLEGE' => 'XYZ University',
                        'BRANCH' => 'Computer Science',
                        'DEGREE_JOINING_DATE' => '2018-08-01',
                        'DEGREE_ENDING_DATE' => '2022-05-31',
                        'DEGREE_STATUS' => 'Completed',
                        'CGPA' => '8.5',
                    ],
                    'experience_details' => [
                        'COMPANY_NAME' => 'ABC Technologies',
                        'JOB_TITLE' => 'Software Engineer',
                        'DATE_OF_JOINING' => '2022-06-01',
                        'DATE_OF_RELIEVING' => '2024-01-15',
                        'PINCODE' => '560100',
                        'STATE' => 'Karnataka',
                        'CITY' => 'Bangalore',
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
                        'RELIGION' => 'Hindu',
                        'NATIONALITY' => 'Indian',
                        'BLOOD_GROUP' => 'A+',
                        'PHYSICAL_HANDICAPPED' => 'No',
                    ],
                    'job_details' => [
                        'EMPLOYEE_ID' => 'CI0002',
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
                    ],
                    'contact_details' => [
                        'MOBILE_NUMBER' => '9876543212',
                        'ALTERNATE_MOBILE_NUMBER' => '9876543212',
                        'OFFICIAL_EMAIL_ID' => 'anusha123@gmail.com',
                        'PERSONAL_EMAIL_ID' => 'anusha123@gmail.com',
                        'WORK_PHONE_NUMBER' => '3456789098',
                    ],
                    'address_details' => [
                        'CURRENT_STREET_ADDRESS' => '123 Main Street',
                        'CURRENT_NATIONALITY' => 'Indian',
                        'CURRENT_PINCODE' => '560001',
                        'CURRENT_STATE' => 'Karnataka',
                        'CURRENT_CITY' => 'Bengaluru',
                        'PERMANENT_STREET_ADDRESS' => '456 Elm Street',
                        'PERMANENT_NATIONALITY' => 'Indian',
                        'PERMANENT_PINCODE' => '110001',
                        'PERMANENT_STATE' => 'Delhi',
                        'PERMANENT_CITY' => 'New Delhi',
                    ],
                    'bank_details' => [
                        'BANK_NAME' => 'XYZ Bank',
                        'ACCOUNT_HOLDER_NAME' => 'Anusha',
                        'BANK_ACCOUNT_NUMBER' => '1234567890123456',
                        'IFSC_CODE' => 'XYZB0001234',
                    ],
                    'identity_information' => [
                        'AADHAR_NUMBER' => '1234 5678 9012',
                        'PAN_NUMBER' => 'ABCDE1234F',
                    ],
                    'education_details' => [
                        'DEGREE' => 'B.Tech',
                        'COLLEGE' => 'XYZ University',
                        'BRANCH' => 'Computer Science',
                        'DEGREE_JOINING_DATE' => '2018-08-01',
                        'DEGREE_ENDING_DATE' => '2022-05-31',
                        'DEGREE_STATUS' => 'Completed',
                        'CGPA' => '8.5',
                    ],
                    'experience_details' => [
                        'COMPANY_NAME' => 'ABC Technologies',
                        'JOB_TITLE' => 'Software Engineer',
                        'DATE_OF_JOINING' => '2022-06-01',
                        'DATE_OF_RELIEVING' => '2024-01-15',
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