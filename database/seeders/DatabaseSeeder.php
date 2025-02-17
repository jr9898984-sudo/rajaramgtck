<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;
use Database\Seeders\ZoneSeeder; // Import the ZoneSeeder
use Database\Seeders\StateSeeder; // Import the StateSeeder
use Database\Seeders\CitySeeder; // Import the CitySeeder
use Database\Seeders\BloodGroupSeeder; // Import the BloodGroupSeeder
use Database\Seeders\BusinessCategorySeeder; // Import the BusinessCategorySeeder
use Database\Seeders\ServiceTypeSeeder; // Import the ServiceTypeSeeder
use Database\Seeders\CompanyTypeSeeder; // Import the CompanyTypeSeeder
use Database\Seeders\ReligionSeeder;


class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // Create or update user with Admin GreenTickHR
        User::updateOrCreate(
            ['email' => 'admin@greentickhr.com'], // Match by email
            [
                'name' => 'Admin GreenTickHR',
                'email_verified_at' => now(),
                'password' => bcrypt('greentickhr'), // Hashing the password
                'remember_token' => Str::random(10),
                'created_at' => now(),
                'updated_at' => now(),
            ]
        );

        // Create or update user with Jane Smith
        User::updateOrCreate(
            ['email' => 'janesmith@example.com'], // Match by email
            [
                'name' => 'Jane Smith',
                'email_verified_at' => now(),
                'password' => bcrypt('12345'), // Hashing the password
                'remember_token' => Str::random(10),
                'created_at' => now(),
                'updated_at' => now(),
            ]
        );

        $this->call([
            ZoneSeeder::class,
            StateSeeder::class,
            CitySeeder::class,
            BloodGroupSeeder::class,
            BusinessCategorySeeder::class,
            ServiceTypeSeeder::class,
            CompanyTypeSeeder::class,
            NationalitySeeder::class,
            ReligionSeeder::class,
            AlterCityNamesSeeder::class,
            AddStateNamesSeeder::class,
            AddCityNamesSeeder::class,
            ContentRegister::class,
            StateWiseAllFormsDataSeeder::class,
        ]);

    }
}
