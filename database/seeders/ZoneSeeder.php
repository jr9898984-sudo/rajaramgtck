<?php


namespace Database\Seeders;

use App\Models\Zone;
use Illuminate\Database\Seeder;

class ZoneSeeder extends Seeder
{
    public function run()
    {
        Zone::create(['zone_name' => 'North Zone']);
        Zone::create(['zone_name' => 'South Zone']);
        Zone::create(['zone_name' => 'East Zone']);
        Zone::create(['zone_name' => 'West Zone']);
        Zone::create(['zone_name' => 'Central Zone']); // Adding Central Zone
    }
}
