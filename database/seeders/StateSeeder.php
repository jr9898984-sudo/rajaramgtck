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

        // firstOrCreate states for North Zone
        State::firstOrCreate(['zone_id' => $northZone->id, 'state_name' => 'Haryana']);
        State::firstOrCreate(['zone_id' => $northZone->id, 'state_name' => 'Himachal Pradesh']);
        State::firstOrCreate(['zone_id' => $northZone->id, 'state_name' => 'Punjab']);
        State::firstOrCreate(['zone_id' => $northZone->id, 'state_name' => 'Uttarakhand']);
        State::firstOrCreate(['zone_id' => $northZone->id, 'state_name' => 'Uttar Pradesh']);
        State::firstOrCreate(['zone_id' => $northZone->id, 'state_name' => 'Delhi']);
        State::firstOrCreate(['zone_id' => $northZone->id, 'state_name' => 'Jammu and Kashmir']);
        State::firstOrCreate(['zone_id' => $northZone->id, 'state_name' => 'Ladakh']);
        State::firstOrCreate(['zone_id' => $northZone->id, 'state_name' => 'Chandigarh']); // Adding Chandigarh

        // firstOrCreate states for East Zone
        State::firstOrCreate(['zone_id' => $eastZone->id, 'state_name' => 'Bihar']);
        State::firstOrCreate(['zone_id' => $eastZone->id, 'state_name' => 'Jharkhand']);
        State::firstOrCreate(['zone_id' => $eastZone->id, 'state_name' => 'Odisha']);
        State::firstOrCreate(['zone_id' => $eastZone->id, 'state_name' => 'West Bengal']);
        State::firstOrCreate(['zone_id' => $eastZone->id, 'state_name' => 'Sikkim']);
        State::firstOrCreate(['zone_id' => $eastZone->id, 'state_name' => 'Assam']);
        State::firstOrCreate(['zone_id' => $eastZone->id, 'state_name' => 'Arunachal Pradesh']);
        State::firstOrCreate(['zone_id' => $eastZone->id, 'state_name' => 'Nagaland']);
        State::firstOrCreate(['zone_id' => $eastZone->id, 'state_name' => 'Manipur']);
        State::firstOrCreate(['zone_id' => $eastZone->id, 'state_name' => 'Meghalaya']);
        State::firstOrCreate(['zone_id' => $eastZone->id, 'state_name' => 'Tripura']);
        State::firstOrCreate(['zone_id' => $eastZone->id, 'state_name' => 'Mizoram']);
        State::firstOrCreate(['zone_id' => $eastZone->id, 'state_name' => 'Andaman and Nicobar Islands']);


        // firstOrCreate states for West Zone
        State::firstOrCreate(['zone_id' => $westZone->id, 'state_name' => 'Goa']);
        State::firstOrCreate(['zone_id' => $westZone->id, 'state_name' => 'Gujarat']);
        State::firstOrCreate(['zone_id' => $westZone->id, 'state_name' => 'Maharashtra']);
        State::firstOrCreate(['zone_id' => $westZone->id, 'state_name' => 'Rajasthan']);
        State::firstOrCreate(['zone_id' => $westZone->id, 'state_name' => 'Dadra and Nagar Haveli']);
        State::firstOrCreate(['zone_id' => $westZone->id, 'state_name' => 'Daman and Diu']);
        State::firstOrCreate(['zone_id' => $westZone->id, 'state_name' => 'Dadra and Nagar Haveli and Daman and Diu']);


        // firstOrCreate states for South Zone 
        State::firstOrCreate(['zone_id' => $southZone->id, 'state_name' => 'Andhra Pradesh']);
        State::firstOrCreate(['zone_id' => $southZone->id, 'state_name' => 'Karnataka']);
        State::firstOrCreate(['zone_id' => $southZone->id, 'state_name' => 'Kerala']);
        State::firstOrCreate(['zone_id' => $southZone->id, 'state_name' => 'Tamil Nadu']);
        State::firstOrCreate(['zone_id' => $southZone->id, 'state_name' => 'Telangana']);
        State::firstOrCreate(['zone_id' => $southZone->id, 'state_name' => 'Puducherry']);
        State::firstOrCreate(['zone_id' => $southZone->id, 'state_name' => 'Lakshadweep']);

      

        // firstOrCreate states for Central Zone
        State::firstOrCreate(['zone_id' => $centralZone->id, 'state_name' => 'Chhattisgarh']);
        State::firstOrCreate(['zone_id' => $centralZone->id, 'state_name' => 'Madhya Pradesh']);
    }
}