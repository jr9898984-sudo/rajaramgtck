<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\City;

class AlterCityNamesSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Array of cities and their alternate city names
        $alterCityNames = [
            'Mumbai' => 'Bombay',
            'Bengaluru' => 'Bangalore',
            'Chennai' => 'Madras',
            'Kolkata' => 'Calcutta',
            // Add more cities and their alternate names as needed
        ];

        // Loop through and update the alternate city names
        foreach ($alterCityNames as $cityName => $alterName) {
            // Check if the city exists before updating
            $city = City::where('city_name', $cityName)->first();
            if ($city) {
                // Update the city with the alternate name in the 'alternate_city_name' column
                $city->update(['alternate_city_name' => $alterName]);
            }
        }
    }
}
