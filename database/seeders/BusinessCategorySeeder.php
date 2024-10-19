<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class BusinessCategorySeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Sample data for business categories
        $businessCategories = [
            ['category_name' => 'Food', 'is_active' => 1],
            ['category_name' => 'Beverages', 'is_active' => 1],
            ['category_name' => 'Services', 'is_active' => 1],
            ['category_name' => 'Pharma', 'is_active' => 1],
            ['category_name' => 'Others', 'is_active' => 1],
        ];

        // Insert sample data into the business_categories table
         DB::table('business_categories')->insertOrIgnore($businessCategories);
    }
}
