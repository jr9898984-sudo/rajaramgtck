<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class CompanyTypeSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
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

        // Loop through the company types and insert or update
        foreach ($companyTypes as $companyType) {
            DB::table('company_types')->updateOrInsert(
                ['company_type_name' => $companyType['company_type_name']], // Unique identifier
                $companyType // Data to insert or update
            );
        }
    }
}
