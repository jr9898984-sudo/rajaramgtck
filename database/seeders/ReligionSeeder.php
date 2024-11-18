<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class ReligionSeeder extends Seeder
{
    public function run()
    {
        DB::table('religions')->insertOrIgnore([
            ['name' => 'Hinduism', 'is_active' => 1],
            ['name' => 'Islam', 'is_active' => 1],
            ['name' => 'Christianity', 'is_active' => 1],
            ['name' => 'Buddhism', 'is_active' => 1],
            ['name' => 'Jainism', 'is_active' => 1],
            ['name' => 'Sikhism', 'is_active' => 1],
            ['name' => 'Zoroastrianism', 'is_active' => 1],
            ['name' => 'Judaism', 'is_active' => 1],
            ['name' => 'Baháʼí', 'is_active' => 1],
            ['name' => 'Tribal or indigenous religions', 'is_active' => 1],
        ]);
    }
}
