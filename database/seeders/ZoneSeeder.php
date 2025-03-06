<?php


namespace Database\Seeders;

use App\Models\Zone;
use Illuminate\Database\Seeder;

class ZoneSeeder extends Seeder
{
    public function run()
    {
        Zone::firstOrCreate(['zone_name' => 'North Zone']);
        Zone::firstOrCreate(['zone_name' => 'South Zone']);
        Zone::firstOrCreate(['zone_name' => 'East Zone']);
        Zone::firstOrCreate(['zone_name' => 'West Zone']);
        Zone::firstOrCreate(['zone_name' => 'Central Zone']);
    }
}
