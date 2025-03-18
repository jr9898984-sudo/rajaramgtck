<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class CalendarSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Define the data to insert
        $data = [
            [
                'page_name' => 'calender',
                'header_details' => json_encode([
                    [
                        'NAME_OF_ACT' => 'Employee Provident Fund And Miscellaneous Provisions Act, 1952',
                        'TYPE_OF_ACT' => 'PF',
                        'DESCRIPTION' => 'ECR Filing',
                        'FORM_NAME_OR_NUMBER' => 'ECR and Challan',
                        'STATE' => 'All States',
                        'ACTIVITY_TYPE' => 'Remittance',
                        'FREQUENCY_OR_PERIODICITY' => 'Monthly',
                        'PERIOD' => 'Jan-25',
                        'DUE_DATE' => '2025-02-15',
                        'APPLICABILITY' => 'Code wise',
                        'DONE_THROUGH' => 'Online',
                        'TYPE' => 'PCS',
                        'REMARKS' => '-',
                    ],
                    [
                        'NAME_OF_ACT' => 'Kerala Shops and Commercial Establishments Workers Welfare Fund Act, 2006',
                        'TYPE_OF_ACT'=> 'WWF',
                        'DESCRIPTION' => 'Remittance',
                        'FORM_NAME_OR_NUMBER' => 'ECR cum Return',
                        'STATE' => 'Kerala',
                        'ACTIVITY_TYPE' => 'Remittance',
                        'FREQUENCY_OR_PERIODICITY' => 'Monthly',
                        'PERIOD' => 'Dec-25',
                        'DUE_DATE' => '2026-01-05',
                        'APPLICABILITY' => 'Location',
                        'DONE_THROUGH' => 'Online',
                        'TYPE' => 'PCS',
                        'REMARKS' => '-',
                    ],
                    [
                        'NAME_OF_ACT' => 'The Contract Labour (Regulation and Abolition) Act',
                        'TYPE_OF_ACT'=> '-',
                        'DESCRIPTION' => '-',
                        'FORM_NAME_OR_NUMBER' => '-',
                        'STATE' => 'Karnataka',
                        'ACTIVITY_TYPE' => 'Combined',
                        'FREQUENCY_OR_PERIODICITY' => 'Yearly',
                        'PERIOD' => 'Jan-24 to Dec-24',
                        'DUE_DATE' => '2025-01-31',
                        'APPLICABILITY' => '20 or more Employees',
                        'DONE_THROUGH' => 'Online',
                        'TYPE' => 'ECS',
                        'REMARKS' => '-',
                    ],
                    [
                        'NAME_OF_ACT' => 'The Gujarat Panchayats, Municipal Corporations And State Tax On Professions, Traders, Callings And Employments Act, 1976',
                        'TYPE_OF_ACT'=> 'PT',
                        'DESCRIPTION' => 'Professional Tax',
                        'FORM_NAME_OR_NUMBER' => 'Employee',
                        'STATE' => 'Gujarat',
                        'ACTIVITY_TYPE' => 'Return',
                        'FREQUENCY_OR_PERIODICITY' => 'Monthly',
                        'PERIOD' => 'Jan-25',
                        'DUE_DATE' => '2025-02-15',
                        'APPLICABILITY' => 'Location',
                        'DONE_THROUGH' => 'Offline',
                        'TYPE' => 'PCS',
                        'REMARKS' => '-',
                    ],
                ]),
                
            ],
        ];

        // Insert the data into the table
        DB::table('content_register')->insert($data);
    }
}
