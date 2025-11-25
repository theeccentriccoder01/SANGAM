<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class AdminUserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Create admin user
        User::updateOrCreate(
            ['email' => 'admin@sangam.edu'],
            [
                'name' => 'admin', // allow login via identifier "admin"
                'password' => Hash::make('password123'),
                'user_type' => 'faculty',
                'is_admin' => true,
                'onboarding_completed' => true,
            ]
        );

    echo "Admin user ensured.\nCredentials -> identifier: admin  OR email: admin@sangam.edu | password: password123\n";
    }
}
