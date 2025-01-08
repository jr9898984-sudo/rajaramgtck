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
                            'EAGES_fIXED_iNCLUDING_VDA' => '162667.00',
                            '27-Dec-24' => 'H',
                            '28-Dec-24' => 'P',
                            '29-Dec-24' => 'P',
                            '30-Dec-24' => 'H',
                            '31-Dec-24' => 'P',
                            '01-Jan-25' => 'P',
                            '02-Jan-25' => 'P',
                            '03-Jan-25' => 'P',
                            '04-Jan-25' => 'P',
                            '05-Jan-25' => 'P',
                            '06-Jan-25' => 'A',
                            '07-Jan-25' => 'P',
                            '08-Jan-25' => 'P',
                            '09-Jan-25' => 'P',
                            '10-Jan-25' => 'SL',
                            '11-Jan-25' => 'ML',
                            '12-Jan-25' => 'P',
                            '13-Jan-25' => 'SL',
                            '14-Jan-25' => 'P',
                            '15-Jan-25' => 'P',
                            '16-Jan-25' => 'P',
                            '17-Jan-25' => 'P',
                            '18-Jan-25' => 'P',
                            '19-Jan-25' => 'SL',
                            '20-Jan-25' => 'P',
                            '21-Jan-25' => 'PL',
                            '22-Jan-25' => 'P',
                            '23-Jan-25' => 'SL',
                            '24-Jan-25' => 'P',
                            '25-Jan-25' => 'P',
                            '26-Jan-25' => 'SL',
                            '27-Jan-25' => 'SL',
                            'ABSENT' => 2,
                            'PRESENT' => 22,
                            'LEAVES' => 'SL:2, PL:2, CL:1 ML:1',
                            'HD'=>2,
                            'NO_OF_PAYABLE_DAYS' => 22,
                            'TOTAL_OT_HOURS_WORKED' => '-',
                        ],
                        [
                            'EMPLOYEE_ID' => 'CI0103',
                            'EMPLOYEE_NAME' => 'Jayanthi Margaret',
                            'ESI_NO' => '-',
                            'PF_NO' => 'BGBNG207438300010040',
                            'EAGES_fIXED_iNCLUDING_VDA' => '39904.00',
                            '27-Dec-24' => 'H',
                            '28-Dec-24' => 'P',
                            '29-Dec-24' => 'P',
                            '30-Dec-24' => 'H',
                            '31-Dec-24' => 'P',
                            '01-Jan-25' => 'P',
                            '02-Jan-25' => 'P',
                            '03-Jan-25' => 'A',
                            '04-Jan-25' => 'ML',
                            '05-Jan-25' => 'ML',
                            '06-Jan-25' => 'ML',
                            '07-Jan-25' => 'SL',
                            '08-Jan-25' => 'P',
                            '09-Jan-25' => 'P',
                            '10-Jan-25' => 'SL',
                            '11-Jan-25' => 'P',
                            '12-Jan-25' => 'P',
                            '13-Jan-25' => 'SL',
                            '14-Jan-25' => 'P',
                            '15-Jan-25' => 'P',
                            '16-Jan-25' => 'P',
                            '17-Jan-25' => 'P',
                            '18-Jan-25' => 'P',
                            '19-Jan-25' => 'SL',
                            '20-Jan-25' => 'P',
                            '21-Jan-25' => 'P',
                            '22-Jan-25' => 'P',
                            '23-Jan-25' => 'SL',
                            '24-Jan-25' => 'P',
                            '25-Jan-25' => 'P',
                            '26-Jan-25' => 'SL',
                            '27-Jan-25' => 'SL',
                            'ABSENT' => 2,
                            'PRESENT' => 23,
                            'LEAVES' => 'SL:4, PL:0, CL:0 ML:3',
                            'HD'=>2,
                            'NO_OF_PAYABLE_DAYS' => 19,
                            'TOTAL_OT_HOURS_WORKED' => '-',
                        ]
                    ]),
                    'created_at' => Carbon::now(),
                    'updated_at' => Carbon::now(),
                ]);
            }
        }