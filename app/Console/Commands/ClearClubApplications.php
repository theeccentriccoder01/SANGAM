<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;

class ClearClubApplications extends Command
{
    protected $signature = 'club:applications:clear {--force : Skip confirmation prompt}';
    protected $description = 'Delete all club application records (use before production)';

    public function handle(): int
    {
        if (!$this->option('force') && !$this->confirm('This will permanently delete ALL club applications. Continue?')) {
            $this->info('Aborted.');
            return self::SUCCESS;
        }

        $count = DB::table('club_applications')->count();
        DB::table('club_applications')->delete();

        // Reset autoincrement if supported (SQLite / MySQL)
        $driver = DB::getDriverName();
        try {
            if ($driver === 'sqlite') {
                DB::statement("DELETE FROM sqlite_sequence WHERE name='club_applications'");
            } elseif ($driver === 'mysql') {
                DB::statement('ALTER TABLE club_applications AUTO_INCREMENT = 1');
            }
        } catch (\Throwable $e) {
            $this->warn('Auto-increment reset skipped: '.$e->getMessage());
        }

        $this->info("Deleted {$count} application record(s). Table is now empty.");
        return self::SUCCESS;
    }
}
