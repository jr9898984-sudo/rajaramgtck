<?php

namespace Database\Seeders;

use App\Models\Zone;
use App\Models\State;
use Illuminate\Database\Seeder;

class StateSeeder extends Seeder
{
    public function run()
    {
        // Fetch existing zones
        $northZone = Zone::where('zone_name', 'North Zone')->first();
        $southZone = Zone::where('zone_name', 'South Zone')->first();
        $eastZone = Zone::where('zone_name', 'East Zone')->first();
        $westZone = Zone::where('zone_name', 'West Zone')->first();
        $centralZone = Zone::where('zone_name', 'Central Zone')->first(); // Central Zone

        // updateOrCreate states for North Zone
        State::updateOrCreate(['zone_id' => $northZone->id, 'state_name' => 'Haryana']);
        State::updateOrCreate(['zone_id' => $northZone->id, 'state_name' => 'Himachal Pradesh']);
        State::updateOrCreate(['zone_id' => $northZone->id, 'state_name' => 'Punjab']);
        State::updateOrCreate(['zone_id' => $northZone->id, 'state_name' => 'Uttarakhand']);
        State::updateOrCreate(['zone_id' => $northZone->id, 'state_name' => 'Uttar Pradesh']);
        State::updateOrCreate(['zone_id' => $northZone->id, 'state_name' => 'Delhi']);
        State::updateOrCreate(['zone_id' => $northZone->id, 'state_name' => 'Jammu and Kashmir']);
        State::updateOrCreate(['zone_id' => $northZone->id, 'state_name' => 'Ladakh']);
        State::updateOrCreate(['zone_id' => $northZone->id, 'state_name' => 'Chandigarh']); // Adding Chandigarh

        // updateOrCreate states for East Zone
        State::updateOrCreate(['zone_id' => $eastZone->id, 'state_name' => 'Bihar']);
        State::updateOrCreate(['zone_id' => $eastZone->id, 'state_name' => 'Jharkhand']);
        State::updateOrCreate(['zone_id' => $eastZone->id, 'state_name' => 'Odisha']);
        State::updateOrCreate(['zone_id' => $eastZone->id, 'state_name' => 'West Bengal']);
        State::updateOrCreate(['zone_id' => $eastZone->id, 'state_name' => 'Sikkim']);
        State::updateOrCreate(['zone_id' => $eastZone->id, 'state_name' => 'Assam']);
        State::updateOrCreate(['zone_id' => $eastZone->id, 'state_name' => 'Arunachal Pradesh']);
        State::updateOrCreate(['zone_id' => $eastZone->id, 'state_name' => 'Nagaland']);
        State::updateOrCreate(['zone_id' => $eastZone->id, 'state_name' => 'Manipur']);
        State::updateOrCreate(['zone_id' => $eastZone->id, 'state_name' => 'Meghalaya']);
        State::updateOrCreate(['zone_id' => $eastZone->id, 'state_name' => 'Tripura']);
        State::updateOrCreate(['zone_id' => $eastZone->id, 'state_name' => 'Mizoram']);

        // updateOrCreate states for West Zone
        State::updateOrCreate(['zone_id' => $westZone->id, 'state_name' => 'Goa']);
        State::updateOrCreate(['zone_id' => $westZone->id, 'state_name' => 'Gujarat']);
        State::updateOrCreate(['zone_id' => $westZone->id, 'state_name' => 'Maharashtra']);
        State::updateOrCreate(['zone_id' => $westZone->id, 'state_name' => 'Rajasthan']);
        State::updateOrCreate(['zone_id' => $westZone->id, 'state_name' => 'Dadra and Nagar Haveli']);
        State::updateOrCreate(['zone_id' => $westZone->id, 'state_name' => 'Daman and Diu']);

        // updateOrCreate states for South Zone
        State::updateOrCreate(['zone_id' => $southZone->id, 'state_name' => 'Andhra Pradesh']);
        State::updateOrCreate(['zone_id' => $southZone->id, 'state_name' => 'Karnataka']);
        State::updateOrCreate(['zone_id' => $southZone->id, 'state_name' => 'Kerala']);
        State::updateOrCreate(['zone_id' => $southZone->id, 'state_name' => 'Tamil Nadu']);
        State::updateOrCreate(['zone_id' => $southZone->id, 'state_name' => 'Telangana']);
        State::updateOrCreate(['zone_id' => $southZone->id, 'state_name' => 'Puducherry']);
        State::updateOrCreate(['zone_id' => $southZone->id, 'state_name' => 'Lakshadweep']);

        // updateOrCreate states for Central Zone
        State::updateOrCreate(['zone_id' => $centralZone->id, 'state_name' => 'Chhattisgarh']);
        State::updateOrCreate(['zone_id' => $centralZone->id, 'state_name' => 'Madhya Pradesh']);
    }
}
