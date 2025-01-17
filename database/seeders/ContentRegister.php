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
    }
  }