<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class BusinessCategorySeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        // Sample data for business categories
        $businessCategories = [
            ['category_name' => 'Food', 'is_active' => 1],
            ['category_name' => 'Beverages', 'is_active' => 1],
            ['category_name' => 'Services', 'is_active' => 1],
            ['category_name' => 'Pharma', 'is_active' => 1],
            ['category_name' => 'Others', 'is_active' => 1],
        ];

        // Loop through the categories and insert or update
        foreach ($businessCategories as $category) {
            DB::table('business_categories')->updateOrInsert(
                ['category_name' => $category['category_name']], // Unique identifier
                $category // Data to insert or update
            );
        }
    }
}
