<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class BloodGroupSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        $bloodGroups = [
            ['blood_group_name' => 'A+', 'is_active' => 1],
            ['blood_group_name' => 'A-', 'is_active' => 1],
            ['blood_group_name' => 'B+', 'is_active' => 1],
            ['blood_group_name' => 'B-', 'is_active' => 1],
            ['blood_group_name' => 'AB+', 'is_active' => 1],
            ['blood_group_name' => 'AB-', 'is_active' => 1],
            ['blood_group_name' => 'O+', 'is_active' => 1],
            ['blood_group_name' => 'O-', 'is_active' => 1],
        ];

        foreach ($bloodGroups as $bloodGroup) {
            DB::table('blood_group')->updateOrInsert(
                ['blood_group_name' => $bloodGroup['blood_group_name']], // Unique identifier
                $bloodGroup // Data to insert or update
            );
        }
    }
}
