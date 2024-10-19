<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class ServiceTypeSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Sample data for service types
        $serviceTypes = [
            ['service_type_name' => 'Factort', 'is_active' => 1],
            ['service_type_name' => 'Office', 'is_active' => 1],
            ['service_type_name' => 'Manufacturing Unit', 'is_active' => 1],
            ['service_type_name' => 'Parking Space', 'is_active' => 1],
            ['service_type_name' => 'Warehouse', 'is_active' => 1],
            ['service_type_name' => 'Sales', 'is_active' => 1],
            ['service_type_name' => 'Unit', 'is_active' => 1],
            ['service_type_name' => 'Hub', 'is_active' => 1],
            ['service_type_name' => 'Processing Unit', 'is_active' => 1],
            ['service_type_name' => 'Transportation', 'is_active' => 1],
        ];

        // Insert sample data into the service_types table
        DB::table('service_types')->insertOrIgnore($serviceTypes);
    }
}
