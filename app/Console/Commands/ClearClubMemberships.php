<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;

class ClearClubMemberships extends Command
{
    protected $signature = 'club:memberships:clear {--force : Run without confirmation}';
    protected $description = 'Delete all club membership records for a fresh start';

    public function handle(): int
    {
        if (!$this->option('force') && !$this->confirm('This will DELETE ALL club memberships. Continue?')) {
            $this->info('Aborted.');
            return self::SUCCESS;
        }
        $count = DB::table('club_memberships')->count();
        DB::table('club_memberships')->delete();
        // Reset auto increment (SQLite handled automatically, MySQL example included)
        try { DB::statement('DELETE FROM sqlite_sequence WHERE name = "club_memberships"'); } catch (\Throwable $e) {}
        $this->info("Deleted $count membership record(s). Table is now empty.");
        return self::SUCCESS;
    }
}
