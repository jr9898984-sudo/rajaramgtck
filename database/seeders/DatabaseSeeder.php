<?php

namespace Database\Seeders;

use App\Models\User;
// use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Str;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // User::factory(10)->create();

          // Create or update user with John Doe
          User::updateOrCreate(
            ['email' => 'admin@greentickhr.com'], // Match by email
            [
                'name' => 'Admin GreenTickHR',
                'email_verified_at' => now(),
                'password' => 'greentickhr', // Plain text password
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
                'password' => '12345', // Plain text password
                'remember_token' => Str::random(10),
                'created_at' => now(),
                'updated_at' => now(),
            ]
        );
    }
}
