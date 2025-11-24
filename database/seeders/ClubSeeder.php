<?php

namespace Database\Seeders;

use App\Models\Club;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\File;

class ClubSeeder extends Seeder
{
    public function run(): void
    {
        $path = database_path('seeders/data/clubs_official.json');
        if (!File::exists($path)) {
            $this->command?->warn('clubs_official.json not found, skipping ClubSeeder.');
            return;
        }
        $json = json_decode(File::get($path), true);
        if (!is_array($json)) return;

        foreach ($json as $row) {
            $slug = $row['slug'] ?? null;
            if (!$slug && !empty($row['name'])) {
                $slug = \Illuminate\Support\Str::slug($row['name']);
            }
            if (!$slug) continue;

            Club::updateOrCreate(
                ['slug' => $slug],
                [
                    'name' => $row['name'] ?? $slug,
                    'short_description' => $row['short_description'] ?? null,
                    'description' => $row['description'] ?? null,
                    'logo_image' => $row['logo_image'] ?? null,
                    'cover_image' => $row['cover_image'] ?? null,
                    'faculty_name' => $row['faculty_name'] ?? null,
                    'is_active' => (bool)($row['is_active'] ?? true),
                ]
            );
        }
    }
}
