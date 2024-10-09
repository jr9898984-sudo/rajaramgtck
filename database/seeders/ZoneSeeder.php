<?php


namespace Database\Seeders;

use App\Models\Zone;
use Illuminate\Database\Seeder;

class ZoneSeeder extends Seeder
{
    public function run()
    {
        Zone::updateOrCreate(['zone_name' => 'North Zone']);
        Zone::updateOrCreate(['zone_name' => 'South Zone']);
        Zone::updateOrCreate(['zone_name' => 'East Zone']);
        Zone::updateOrCreate(['zone_name' => 'West Zone']);
        Zone::updateOrCreate(['zone_name' => 'Central Zone']);
    }
}
