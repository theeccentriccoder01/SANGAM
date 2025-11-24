<?php
namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\File;

class ClearSessions extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'session:clear {--driver= : Optional driver to override config}';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Clear session storage (file or database) safely for local development';

    /**
     * Execute the console command.
     *
     * @return int
     */
    public function handle()
    {
        $driver = $this->option('driver') ?: config('session.driver');

        $this->info("Clearing sessions for driver: {$driver}");

        try {
            switch ($driver) {
                case 'file':
                    $path = storage_path('framework/sessions');
                    if (!File::isDirectory($path)) {
                        $this->warn("Session directory not found: {$path}");
                        return 0;
                    }

                    $files = File::files($path);
                    $deleted = 0;
                    foreach ($files as $f) {
                        if (File::isFile($f)) {
                            File::delete($f);
                            $deleted++;
                        }
                    }

                    $this->info("Deleted {$deleted} session files.");
                    break;

                case 'database':
                    $table = config('session.table', 'sessions');
                    DB::table($table)->truncate();
                    $this->info("Truncated session table: {$table}");
                    break;

                default:
                    $this->warn("Session driver '{$driver}' is not handled by this helper. Manually clear sessions for that driver.");
                    break;
            }
        } catch (\Exception $e) {
            $this->error('Failed to clear sessions: ' . $e->getMessage());
            return 1;
        }

        $this->info('Session clear complete.');
        return 0;
    }
}
