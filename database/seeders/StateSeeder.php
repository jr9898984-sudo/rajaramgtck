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

        // Create states for North Zone
        State::create(['zone_id' => $northZone->id, 'state_name' => 'Haryana']);
        State::create(['zone_id' => $northZone->id, 'state_name' => 'Himachal Pradesh']);
        State::create(['zone_id' => $northZone->id, 'state_name' => 'Punjab']);
        State::create(['zone_id' => $northZone->id, 'state_name' => 'Uttarakhand']);
        State::create(['zone_id' => $northZone->id, 'state_name' => 'Uttar Pradesh']);
        State::create(['zone_id' => $northZone->id, 'state_name' => 'Delhi']);
        State::create(['zone_id' => $northZone->id, 'state_name' => 'Jammu and Kashmir']);
        State::create(['zone_id' => $northZone->id, 'state_name' => 'Ladakh']);
        State::create(['zone_id' => $northZone->id, 'state_name' => 'Chandigarh']); // Adding Chandigarh

        // Create states for East Zone
        State::create(['zone_id' => $eastZone->id, 'state_name' => 'Bihar']);
        State::create(['zone_id' => $eastZone->id, 'state_name' => 'Jharkhand']);
        State::create(['zone_id' => $eastZone->id, 'state_name' => 'Odisha']);
        State::create(['zone_id' => $eastZone->id, 'state_name' => 'West Bengal']);
        State::create(['zone_id' => $eastZone->id, 'state_name' => 'Sikkim']);
        State::create(['zone_id' => $eastZone->id, 'state_name' => 'Assam']);
        State::create(['zone_id' => $eastZone->id, 'state_name' => 'Arunachal Pradesh']);
        State::create(['zone_id' => $eastZone->id, 'state_name' => 'Nagaland']);
        State::create(['zone_id' => $eastZone->id, 'state_name' => 'Manipur']);
        State::create(['zone_id' => $eastZone->id, 'state_name' => 'Meghalaya']);
        State::create(['zone_id' => $eastZone->id, 'state_name' => 'Tripura']);
        State::create(['zone_id' => $eastZone->id, 'state_name' => 'Mizoram']);

        // Create states for West Zone
        State::create(['zone_id' => $westZone->id, 'state_name' => 'Goa']);
        State::create(['zone_id' => $westZone->id, 'state_name' => 'Gujarat']);
        State::create(['zone_id' => $westZone->id, 'state_name' => 'Maharashtra']);
        State::create(['zone_id' => $westZone->id, 'state_name' => 'Rajasthan']);
        State::create(['zone_id' => $westZone->id, 'state_name' => 'Dadra and Nagar Haveli']);
        State::create(['zone_id' => $westZone->id, 'state_name' => 'Daman and Diu']);
        
        // Create states for South Zone
        State::create(['zone_id' => $southZone->id, 'state_name' => 'Andhra Pradesh']);
        State::create(['zone_id' => $southZone->id, 'state_name' => 'Karnataka']);
        State::create(['zone_id' => $southZone->id, 'state_name' => 'Kerala']);
        State::create(['zone_id' => $southZone->id, 'state_name' => 'Tamil Nadu']);
        State::create(['zone_id' => $southZone->id, 'state_name' => 'Telangana']);
        State::create(['zone_id' => $southZone->id, 'state_name' => 'Puducherry']);
        State::create(['zone_id' => $southZone->id, 'state_name' => 'Lakshadweep']);
        
        // Create states for Central Zone
        State::create(['zone_id' => $centralZone->id, 'state_name' => 'Chhattisgarh']);
        State::create(['zone_id' => $centralZone->id, 'state_name' => 'Madhya Pradesh']);
    }
}
