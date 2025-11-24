<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            // Only add if not exists to prevent conflicts
            if (! Schema::hasColumn('users', 'email_verified_at')) {
                $table->timestamp('email_verified_at')->nullable()->after('email');
            }

            // Add onboarding tracking fields
            if (! Schema::hasColumn('users', 'onboarding_completed')) {
                $table->boolean('onboarding_completed')->default(false)->after('push_notifications');
            }

            if (! Schema::hasColumn('users', 'onboarding_steps')) {
                $table->json('onboarding_steps')->nullable()->after('onboarding_completed');
            }

            if (! Schema::hasColumn('users', 'profile_completion_percentage')) {
                $table->integer('profile_completion_percentage')->default(0)->after('onboarding_steps');
            }

            // Add activity tracking - only if they don't exist
            if (! Schema::hasColumn('users', 'is_online')) {
                $table->boolean('is_online')->default(false)->after('login_count');
            }

            if (! Schema::hasColumn('users', 'last_activity_at')) {
                $table->timestamp('last_activity_at')->nullable()->after('is_online');
            }
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn([
                'onboarding_completed',
                'onboarding_steps',
                'profile_completion_percentage',
                'is_online',
                'last_activity_at',
            ]);
        });
    }
};
