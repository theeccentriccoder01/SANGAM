<?php

namespace App\Console\Commands;

use App\Models\User;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\File;

class SecurityCheck extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'security:check {--fix : Attempt to fix issues automatically}';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Check for common security issues in the application';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $this->info('🔍 Running Security Check...');
        $this->line('');

        $issues = 0;
        $warnings = 0;

        // Check 1: Environment configuration
        $issues += $this->checkEnvironmentSecurity();

        // Check 2: Admin users
        $warnings += $this->checkAdminUsers();

        // Check 3: File permissions
        $warnings += $this->checkFilePermissions();

        // Check 4: Configuration files
        $issues += $this->checkConfigurationSecurity();

        // Check 5: Debug mode
        $issues += $this->checkDebugMode();

        $this->line('');
        $this->info('🔍 Security Check Complete');

        if ($issues === 0 && $warnings === 0) {
            $this->info('✅ No security issues found!');
        } else {
            if ($issues > 0) {
                $this->error("❌ Found {$issues} critical security issue(s)");
            }
            if ($warnings > 0) {
                $this->warn("⚠️  Found {$warnings} security warning(s)");
            }
        }

        return $issues > 0 ? 1 : 0;
    }

    private function checkEnvironmentSecurity(): int
    {
        $issues = 0;
        $this->line('📋 Checking Environment Configuration...');

        // Check if default admin login is enabled
        if (config('app_settings.admin.allow_default_login', false)) {
            if (config('app.env') === 'production') {
                $this->error('   ❌ CRITICAL: Default admin login is enabled in production!');
                $issues++;

                if ($this->option('fix')) {
                    $this->info('   🔧 Disabling default admin login...');
                    $this->updateEnvFile('ADMIN_ALLOW_DEFAULT_LOGIN', 'false');
                }
            } else {
                $this->warn('   ⚠️  Default admin login is enabled (OK for development)');
            }
        }

        // Check if debug is enabled in production
        if (config('app.debug', false) && config('app.env') === 'production') {
            $this->error('   ❌ CRITICAL: Debug mode is enabled in production!');
            $issues++;

            if ($this->option('fix')) {
                $this->info('   🔧 Disabling debug mode...');
                $this->updateEnvFile('APP_DEBUG', 'false');
            }
        }

        // Check APP_KEY
        if (empty(config('app.key'))) {
            $this->error('   ❌ CRITICAL: APP_KEY is not set!');
            $issues++;

            if ($this->option('fix')) {
                $this->info('   🔧 Generating APP_KEY...');
                $this->call('key:generate');
            }
        }

        return $issues;
    }

    private function checkAdminUsers(): int
    {
        $warnings = 0;
        $this->line('👤 Checking Admin Users...');

        $adminCount = User::where('is_admin', true)->count();

        if ($adminCount === 0) {
            $this->warn('   ⚠️  No admin users found!');
            $this->line('   💡 Create one with: php artisan admin:create-user');
            $warnings++;
        } else {
            $this->info("   ✅ Found {$adminCount} admin user(s)");

            // Check for default admin user with weak password
            $defaultAdmin = User::where('email', config('app_settings.admin.default_email'))->first();
            if ($defaultAdmin && $defaultAdmin->is_admin) {
                $this->warn('   ⚠️  Default admin user exists - ensure it has a strong password');
                $warnings++;
            }
        }

        return $warnings;
    }

    private function checkFilePermissions(): int
    {
        $warnings = 0;
        $this->line('📁 Checking File Permissions...');

        $criticalPaths = [
            '.env' => 'Environment file should be protected',
            'storage' => 'Storage directory should be writable',
            'bootstrap/cache' => 'Cache directory should be writable',
        ];

        foreach ($criticalPaths as $path => $description) {
            $fullPath = base_path($path);

            if (! File::exists($fullPath)) {
                $this->warn("   ⚠️  {$path} not found");
                $warnings++;

                continue;
            }

            if ($path === '.env') {
                $perms = substr(sprintf('%o', fileperms($fullPath)), -4);
                if ($perms !== '0600' && $perms !== '0644') {
                    $this->warn("   ⚠️  {$path} permissions: {$perms} (should be 600 or 644)");
                    $warnings++;
                }
            }
        }

        return $warnings;
    }

    private function checkConfigurationSecurity(): int
    {
        $issues = 0;
        $this->line('⚙️  Checking Configuration Security...');

        // Check session configuration
        if (config('session.secure') === false && config('app.env') === 'production') {
            $this->warn('   ⚠️  Session cookies should be secure in production');
            $issues++;
        }

        // Check if HTTPS is enforced
        if (! config('app_settings.security.force_https', false) && config('app.env') === 'production') {
            $this->warn('   ⚠️  Consider enforcing HTTPS in production');
        }

        return $issues;
    }

    private function checkDebugMode(): int
    {
        $issues = 0;
        $this->line('🐛 Checking Debug Configuration...');

        if (config('app_settings.security.show_debug_info', false) && config('app.env') === 'production') {
            $this->error('   ❌ CRITICAL: Debug info is enabled in production!');
            $issues++;

            if ($this->option('fix')) {
                $this->info('   🔧 Disabling debug info...');
                $this->updateEnvFile('SECURITY_SHOW_DEBUG', 'false');
            }
        }

        return $issues;
    }

    private function updateEnvFile(string $key, string $value): void
    {
        $envPath = base_path('.env');

        if (! File::exists($envPath)) {
            return;
        }

        $envContent = File::get($envPath);

        if (preg_match("/^{$key}=/m", $envContent)) {
            $envContent = preg_replace("/^{$key}=.*/m", "{$key}={$value}", $envContent);
        } else {
            $envContent .= "\n{$key}={$value}";
        }

        File::put($envPath, $envContent);
    }
}
