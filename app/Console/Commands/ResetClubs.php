<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;

class ResetClubs extends Command
{
    protected $signature = 'club:reset {--force : Run without confirmation prompt}';
    protected $description = 'Clear all club applications and memberships in one command';

    public function handle(): int
    {
        if (!$this->option('force') && !$this->confirm('This will DELETE all club applications AND memberships. Continue?')) {
            $this->info('Aborted.');
            return self::SUCCESS;
        }

        $driver = DB::getDriverName();
        $apps = DB::table('club_applications')->count();
        $members = DB::table('club_memberships')->count();

        DB::table('club_applications')->delete();
        DB::table('club_memberships')->delete();

        try {
            if ($driver === 'sqlite') {
                DB::statement("DELETE FROM sqlite_sequence WHERE name='club_applications'");
                DB::statement("DELETE FROM sqlite_sequence WHERE name='club_memberships'");
            } elseif ($driver === 'mysql') {
                DB::statement('ALTER TABLE club_applications AUTO_INCREMENT = 1');
                DB::statement('ALTER TABLE club_memberships AUTO_INCREMENT = 1');
            }
        } catch (\Throwable $e) {
            $this->warn('Auto-increment reset skipped: '.$e->getMessage());
        }

        $this->info("Deleted $apps application record(s) and $members membership record(s). All cleared.");
        return self::SUCCESS;
    }
}
