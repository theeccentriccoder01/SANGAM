<?php

namespace App\Console\Commands;

use App\Models\User;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;

class CreateAdminUser extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'admin:create-user
                           {--email= : Admin email address}
                           {--name= : Admin full name}
                           {--password= : Admin password (will prompt if not provided)}
                           {--force : Force creation even if user exists}';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Create a new admin user securely';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $this->info('🔐 Creating Admin User');
        $this->line('');

        // Get or prompt for email
        $email = $this->option('email') ?: $this->ask('Admin email address', config('app_settings.admin.default_email'));

        // Get or prompt for name
        $name = $this->option('name') ?: $this->ask('Admin full name', config('app_settings.admin.default_name'));

        // Get or prompt for password
        $password = $this->option('password') ?: $this->secret('Admin password (min 8 characters)');

        // Validate inputs
        $validator = Validator::make([
            'email' => $email,
            'name' => $name,
            'password' => $password,
        ], [
            'email' => 'required|email|max:255',
            'name' => 'required|string|max:255',
            'password' => 'required|string|min:8',
        ]);

        if ($validator->fails()) {
            $this->error('❌ Validation failed:');
            foreach ($validator->errors()->all() as $error) {
                $this->line("   • {$error}");
            }

            return 1;
        }

        // Check if user already exists
        $existingUser = User::where('email', $email)->first();

        if ($existingUser && ! $this->option('force')) {
            if ($existingUser->is_admin) {
                $this->warn("⚠️  Admin user with email '{$email}' already exists!");

                if ($this->confirm('Update existing user?', false)) {
                    $existingUser->update([
                        'name' => $name,
                        'password' => Hash::make($password),
                        'is_admin' => true,
                    ]);

                    $this->info("✅ Admin user '{$email}' updated successfully!");

                    return 0;
                }

                $this->line('Operation cancelled.');

                return 0;
            } else {
                $this->warn("⚠️  Regular user with email '{$email}' exists!");

                if ($this->confirm('Convert to admin user?', false)) {
                    $existingUser->update([
                        'name' => $name,
                        'password' => Hash::make($password),
                        'is_admin' => true,
                    ]);

                    $this->info("✅ User '{$email}' converted to admin successfully!");

                    return 0;
                }

                $this->line('Operation cancelled.');

                return 0;
            }
        }

        try {
            // Create new admin user
            $adminUser = User::create([
                'name' => $name,
                'email' => $email,
                'password' => Hash::make($password),
                'user_type' => 'faculty',
                'is_admin' => true,
                'email_verified_at' => now(),
                'is_active' => true,
                'profile_visibility' => 'private', // Admin profiles should be private
            ]);

            $this->info('✅ Admin user created successfully!');
            $this->line('');
            $this->line("📧 Email: {$email}");
            $this->line("👤 Name: {$name}");
            $this->line('🔑 Admin: Yes');
            $this->line('');
            $this->comment('🚀 You can now login at: '.url('/admin-login'));
            $this->line('');

            // Security reminder
            $this->warn('🔒 SECURITY REMINDER:');
            $this->line('   • Never share admin credentials');
            $this->line('   • Use strong, unique passwords');
            $this->line('   • Disable default login in production');

            return 0;

        } catch (\Exception $e) {
            $this->error("❌ Failed to create admin user: {$e->getMessage()}");

            return 1;
        }
    }
}
