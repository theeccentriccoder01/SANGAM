<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\Community;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;

class NormalizeCommunityImages extends Command
{
    protected $signature = 'communities:normalize-images {--dry-run}';
    protected $description = 'Normalize legacy community cover_image URLs to asset(/storage/...) format';

    public function handle()
    {
        $dryRun = $this->option('dry-run');
        $updated = 0;
        $skipped = 0;
        $report = [];
        $communities = Community::withTrashed()->get();
        foreach ($communities as $community) {
            $orig = $community->cover_image;
            $new = $this->normalizeImage($orig);
            if ($orig === $new) {
                $skipped++;
                continue;
            }
            $report[] = [
                'id' => $community->id,
                'name' => $community->name,
                'old' => $orig,
                'new' => $new,
            ];
            if (!$dryRun) {
                $community->cover_image = $new;
                $community->save();
                $updated++;
            }
        }
        $this->info(($dryRun ? '[DRY RUN] ' : '') . "Normalized $updated images, $skipped skipped.");
        if (!empty($report)) {
            $this->table(['ID','Name','Old','New'], $report);
        }
        return self::SUCCESS;
    }

    private function normalizeImage($image)
    {
        if (!$image) return $image;
        $image = trim($image);

        // If it's an absolute URL to our /storage path, strip host to canonical "/storage/..."
        $hostPattern = '#^(https?:)?//[^/]+/(storage/.*)$#i';
        if (preg_match($hostPattern, $image, $m)) {
            // $m[2] contains the 'storage/...' portion
            $storagePath = $m[2] ?? '';
            // Collapse any repeated storage prefixes (e.g., storage/storage/foo -> storage/foo)
            $storagePath = preg_replace('#^storage/(?:storage/)+#i', 'storage/', $storagePath);
            return '/' . ltrim($storagePath, '/');
        }

        // Legacy: handle spaces, leading slash, and known bad prefixes
        $image = str_replace(' ', '%20', $image);
        $path = ltrim($image, '/');

        if (stripos($path, 'Shoolini Social/') === 0) {
            $path = 'storage/' . $path;
        }
        if (stripos($path, 'public/') === 0) {
            $path = substr($path, 7);
        }
        if (stripos($path, 'storage/') !== 0) {
            $path = 'storage/' . ltrim($path, '/');
        }
        // Collapse any repeated storage prefixes just in case
        $path = preg_replace('#^storage/(?:storage/)+#i', 'storage/', $path);

        // Return canonical web path used by Laravel's public disk symlink
        return '/' . ltrim($path, '/');
    }
}
