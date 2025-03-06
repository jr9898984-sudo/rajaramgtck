<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class ServiceTypeSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        // Sample data for service types
        $serviceTypes = [
            ['service_type_name' => 'Factory', 'is_active' => 1],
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

        // Loop through service types and insert or update
        foreach ($serviceTypes as $serviceType) {
            DB::table('service_types')->updateOrInsert(
                ['service_type_name' => $serviceType['service_type_name']], // Unique identifier
                $serviceType // Data to insert or update
            );
        }
    }
}