<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class CompanyTypeSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Sample data for company types
        $companyTypes = [
            ['company_type_name' => 'Private Limited', 'is_active' => 1],
            ['company_type_name' => 'Public Limited', 'is_active' => 1],
            ['company_type_name' => 'Partnership', 'is_active' => 1],
            ['company_type_name' => 'Cooperative', 'is_active' => 1],
            ['company_type_name' => 'Proprietorship', 'is_active' => 1],
            ['company_type_name' => 'Limited Liability Partnership', 'is_active' => 1],
            ['company_type_name' => 'One Person Company', 'is_active' => 1], // Added One Person Company
        ];

        // Insert sample data into the company_types table
        DB::table('company_types')->insertOrIgnore($companyTypes);
    }
}
