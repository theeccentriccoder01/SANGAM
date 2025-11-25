<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Club;

class DummyClubsSeeder extends Seeder
{
    public function run(): void
    {
        if (Club::count() > 0) { return; }
        $data = [
            [ 'name' => 'Robotics & AI Society', 'short_description' => 'Building intelligent machines & campus innovation.', 'description' => 'A community for aspiring roboticists and AI enthusiasts collaborating on projects, workshops, and competitions.', 'is_active' => true ],
            [ 'name' => 'Green Earth Initiative', 'short_description' => 'Sustainability, environment & campus ecology.', 'description' => 'Driving sustainability awareness and hands-on eco projects: cleanups, audits, and green campaigns.', 'is_active' => true ],
            [ 'name' => 'Literature & Arts Circle', 'short_description' => 'Creative writing, performance & cultural expression.', 'description' => 'Fostering literary appreciation, poetry slams, storytelling and interdisciplinary arts showcases.', 'is_active' => true ],
            [ 'name' => 'Entrepreneurship Cell', 'short_description' => 'Startup ideas, incubation & pitch practice.', 'description' => 'Supporting student founders with ideation sessions, mentorship, pitch refinement and networking.', 'is_active' => true ],
        ];
        foreach ($data as $c) { Club::create($c); }
    }
}
