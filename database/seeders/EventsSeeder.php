<?php

namespace Database\Seeders;

use App\Models\Event;
use App\Models\User;
use Illuminate\Database\Seeder;

class EventsSeeder extends Seeder
{
    public function run(): void
    {
        // Ensure we have a creator
        $creator = User::first() ?? User::factory()->create([
            'name' => 'Events Admin',
            'email' => 'events-admin@example.com',
        ]);

        // Only seed if table is empty to avoid duplicates
        if (Event::count() > 0) {
            return;
        }

        $now = now();
        $samples = [
            [
                'title' => 'Alumni Networking Night',
                'description' => 'Meet alumni across industries and expand your network.',
                'date' => $now->copy()->addDays(5)->toDateString(),
                'time' => '18:00',
                'location' => 'Student Center',
                'image_url' => null,
                'category' => 'personal',
                'status' => true,
            ],
            [
                'title' => 'Tech Symposium 2025',
                'description' => 'Talks and demos featuring cutting-edge technologies.',
                'date' => $now->copy()->addDays(12)->toDateString(),
                'time' => '10:00',
                'location' => 'Main Auditorium',
                'image_url' => null,
                'category' => 'work',
                'status' => true,
            ],
            [
                'title' => 'Winter Career Fair',
                'description' => 'Meet recruiters and explore internships and full-time roles.',
                'date' => $now->copy()->addDays(20)->toDateString(),
                'time' => '11:00',
                'location' => 'Gymnasium',
                'image_url' => null,
                'category' => 'study',
                'status' => true,
            ],
        ];

        foreach ($samples as $data) {
            Event::create(array_merge($data, [
                'created_by' => $creator->id,
            ]));
        }
    }
}
