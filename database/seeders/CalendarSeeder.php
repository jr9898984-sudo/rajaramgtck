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
                        'NAME_OF_ACT' => 'required',
                        'TYPE_OF_ACT' => 'required',
                        'DESCRIPTION' => '',
                        'FORM_NAME_OR_NUMBER' => '',
                        'STATE' => 'required',
                        'ACTIVITY_TYPE' => 'required',
                        'FREQUENCY_OR_PERIODICITY' => '',
                        'PERIOD' => '',
                        'DUE_DATE' => 'required',
                        'APPLICABILITY' => '',
                        'DONE_THROUGH' => '',
                        'TYPE' => 'required',
                        'REMARKS' => '-',
                    ],
                 
                ]),
                
            ],
        ];

        // Insert the data into the table
        DB::table('content_register')->insert($data);
    }
}
