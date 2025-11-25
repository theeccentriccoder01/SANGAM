<?php

namespace App\Console\Commands;

use App\Models\User;
use Illuminate\Console\Command;

class CheckAdminUsers extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'admin:check';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Check admin users in the database';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $this->info('Checking admin users...');

        $admins = User::where('is_admin', true)->get(['id', 'name', 'email', 'user_type', 'is_admin']);

        if ($admins->count() > 0) {
            $this->info('Found '.$admins->count().' admin user(s):');

            foreach ($admins as $admin) {
                $this->line('ID: '.$admin->id.
                          ', Name: '.$admin->name.
                          ', Email: '.$admin->email.
                          ', Type: '.$admin->user_type.
                          ', Is Admin: '.($admin->is_admin ? 'Yes' : 'No'));
            }
        } else {
            $this->warn('No admin users found!');
        }

        // Also check all users to see what we have
        $allUsers = User::all(['id', 'name', 'email', 'user_type', 'is_admin']);
        $this->info('Total users in database: '.$allUsers->count());

        return 0;
    }
}
