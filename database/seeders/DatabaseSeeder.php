<?php

namespace Database\Seeders;

use App\Models\User;
// use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        $this->call([
            AdminUserSeeder::class,
            UserSeeder::class,
            // Seed official clubs from JSON if available
            ClubSeeder::class,
            DummyClubsSeeder::class,
            EventsSeeder::class,
        ]);

        // Ensure an example test user exists without violating unique email constraints
        User::firstOrCreate(
            ['email' => 'test@example.com'],
            ['name' => 'Test User']
        );

    // AdminUserSeeder already called; avoid duplicate extra calls
    }
}
