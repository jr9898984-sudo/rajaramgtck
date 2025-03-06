<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class ReligionSeeder extends Seeder
{
    public function run()
    {
        $religions = [
            ['name' => 'Hinduism', 'is_active' => 1],
            ['name' => 'Islam', 'is_active' => 1],
            ['name' => 'Christianity', 'is_active' => 1],
            ['name' => 'Buddhism', 'is_active' => 1],
            ['name' => 'Jainism', 'is_active' => 1],
            ['name' => 'Sikhism', 'is_active' => 1],
            ['name' => 'Zoroastrianism', 'is_active' => 1],
            ['name' => 'Judaism', 'is_active' => 1],
            ['name' => 'Baháʼí', 'is_active' => 1],
            ['name' => 'Tribal or Indigenous Religions', 'is_active' => 1],
        ];

        // Insert or update religions to prevent duplicates
        foreach ($religions as $religion) {
            DB::table('religions')->updateOrInsert(
                ['name' => $religion['name']], // Unique identifier
                $religion // Data to insert or update
            );
        }
    }
}