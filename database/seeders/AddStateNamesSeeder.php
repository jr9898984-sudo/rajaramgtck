<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Zone;
use App\Models\State;

class AddStateNamesSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Fetching zones
        $eastZone = Zone::where('zone_name', 'East Zone')->first();
        $westZone = Zone::where('zone_name', 'West Zone')->first();

        // Adding states for East Zone
        if ($eastZone) {
            if (!State::where('zone_id', $eastZone->id)
                      ->where('state_name', 'Andaman and Nicobar Islands')
                      ->exists()) {
                State::create([
                    'zone_id' => $eastZone->id,
                    'state_name' => 'Andaman and Nicobar Islands',
                ]);
            }
        } else {
            $this->command->error("East Zone not found. Please ensure it exists in the database.");
        }

        // Adding states for West Zone
        if ($westZone) {
            if (!State::where('zone_id', $westZone->id)
                      ->where('state_name', 'Dadra and Nagar Haveli and Daman and Diu')
                      ->exists()) {
                State::create([
                    'zone_id' => $westZone->id,
                    'state_name' => 'Dadra and Nagar Haveli and Daman and Diu',
                ]);
            }
        } else {
            $this->command->error("West Zone not found. Please ensure it exists in the database.");
        }


        // Deleting specific states by ID
        State::where('id', 26)->delete();
        State::where('id', 27)->delete();
    }
}
