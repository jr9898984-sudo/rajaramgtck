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
                'EMPLOYEE NO', 
                'NAME', 
                'Designation', 
                'Department', 
                'GRADE', 
                'GENDER', 
                'Grade Based Designation', 
                'PAN NO', 
                'Name - As per PAN No.', 
                'PAN Status', 
                'UAN No.', 
                'REGION', 
                'STATE', 
                'LOCATION/CITY', 
                'JOIN DATE', 
                'STATUS', 
                'LAST WORKING DAY', 
                'LOP', 
                'TOTAL WORKED DAYS', 
                'BASIC', 
                'BASIC Arrears', 
                'H R A', 
                'H R A Arrears', 
                'SPECIAL ALLOWANCE', 
                'SPECIAL ALLOWANCE Arrears', 
                'VARIABLE PAY', 
                'L T A', 
                'L T A Arrears', 
                'Other earnings', 
                'Ex-Gratia', 
                'Gross Salary', 
                'LEAVE ENCASHMENT', 
                'GRATUITY', 
                'BEAMACS Saving PAYABLE', 
                'Notice period Days', 
                'Notice period payable', 
                'Arrear Gross Pay', 
                'Total GROSS', 
                'EPF', 
                'EPF Arrears', 
                'ESIC', 
                'ESIC Arrears', 
                'PROF TAX', 
                'INCOME TAX', 
                'Ops Deduction', 
                'DEDUCTIONS', 
                'Net SALARY', 
                'PF Wages'
            ]),
            
            'created_at' => Carbon::now(),
            'updated_at' => Carbon::now(),
        ]);


        // Insert Attendance Register
        DB::table('content_register')->insert([
            'page_name' => 'attendence-register',
            'header_details' => json_encode([
                'Employee Name', 
                'Employee No', 
                'Designation', 
                'Location', 
                'Department', 
                'DOJ',               // Date of Joining
                'Status', 
                'LWDSL/PL/CL',       // Leave, Sick Leave, Casual Leave
                'HD',                 // Half Day
                'OFF',                // Off Days
                'Payable Days', 
                'Days in Month',
            ]),
            
            'created_at' => Carbon::now(),
            'updated_at' => Carbon::now(),
        ]);
    }
}
