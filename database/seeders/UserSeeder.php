<?php

namespace Database\Seeders;

use App\Models\User;
use Faker\Factory as Faker;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    public function run()
    {
        // Existing predefined users
        // Alumni User
        User::updateOrCreate(
            ['email' => 'alumni@example.com'],
            [
                'name' => 'Alumni User',
                'email' => 'alumni@example.com',
                'password' => Hash::make('password'),
                'user_type' => 'alumni',
                'registration_number' => 'ALM12345',
            ]
        );

        // Student User
        User::updateOrCreate(
            ['registration_number' => 'STU12345'],
            [
                'name' => 'Student User',
                'email' => 'student@example.com',
                'password' => Hash::make('password'),
                'user_type' => 'student',
                'registration_number' => 'STU12345',
            ]
        );

        // Faculty User
        User::updateOrCreate(
            ['email' => 'faculty@example.com'],
            [
                'name' => 'Faculty User',
                'email' => 'faculty@example.com',
                'password' => Hash::make('password'),
                'user_type' => 'faculty',
            ]
        );

        // Generate additional dummy users
        $faker = Faker::create();
        $userTypes = ['student', 'faculty', 'alumni'];

        for ($i = 0; $i < 50; $i++) {
            $userType = $faker->randomElement($userTypes);

            $userData = [
                'name' => $faker->name,
                'email' => $faker->unique()->safeEmail,
                'password' => Hash::make('password123'),
                'user_type' => $userType,
            ];

            // Add registration number for students
            if ($userType === 'student') {
                $userData['registration_number'] = 'STU'.$faker->unique()->numberBetween(10000, 99999);
            }

            User::updateOrCreate(
                ['email' => $userData['email']],
                $userData
            );
        }
    }
}
