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
            // Add missing essential fields for social media platform
            if (! Schema::hasColumn('users', 'profile_picture')) {
                $table->string('profile_picture')->nullable()->after('name');
            }

            if (! Schema::hasColumn('users', 'bio')) {
                $table->text('bio')->nullable()->after('profile_picture');
            }

            if (! Schema::hasColumn('users', 'date_of_birth')) {
                $table->date('date_of_birth')->nullable()->after('bio');
            }

            if (! Schema::hasColumn('users', 'gender')) {
                $table->enum('gender', ['male', 'female', 'other', 'prefer_not_to_say'])->nullable()->after('date_of_birth');
            }

            if (! Schema::hasColumn('users', 'location')) {
                $table->string('location')->nullable()->after('gender');
            }

            if (! Schema::hasColumn('users', 'website')) {
                $table->string('website')->nullable()->after('location');
            }

            // Social media links
            if (! Schema::hasColumn('users', 'linkedin_url')) {
                $table->string('linkedin_url')->nullable()->after('website');
            }

            if (! Schema::hasColumn('users', 'github_url')) {
                $table->string('github_url')->nullable()->after('linkedin_url');
            }

            if (! Schema::hasColumn('users', 'twitter_url')) {
                $table->string('twitter_url')->nullable()->after('github_url');
            }

            // Account status and verification
            if (! Schema::hasColumn('users', 'banned')) {
                $table->boolean('banned')->default(false)->after('is_admin');
            }

            if (! Schema::hasColumn('users', 'is_verified')) {
                $table->boolean('is_verified')->default(false)->after('banned');
            }

            if (! Schema::hasColumn('users', 'verified_at')) {
                $table->timestamp('verified_at')->nullable()->after('is_verified');
            }

            if (! Schema::hasColumn('users', 'last_login_at')) {
                $table->timestamp('last_login_at')->nullable()->after('verified_at');
            }

            if (! Schema::hasColumn('users', 'login_count')) {
                $table->unsignedInteger('login_count')->default(0)->after('last_login_at');
            }

            // Privacy settings
            if (! Schema::hasColumn('users', 'profile_visibility')) {
                $table->enum('profile_visibility', ['public', 'friends', 'private'])->default('public')->after('login_count');
            }

            if (! Schema::hasColumn('users', 'email_notifications')) {
                $table->boolean('email_notifications')->default(true)->after('profile_visibility');
            }

            if (! Schema::hasColumn('users', 'push_notifications')) {
                $table->boolean('push_notifications')->default(true)->after('email_notifications');
            }

            // Two-factor authentication
            if (! Schema::hasColumn('users', 'two_factor_enabled')) {
                $table->boolean('two_factor_enabled')->default(false)->after('push_notifications');
            }

            if (! Schema::hasColumn('users', 'two_factor_secret')) {
                $table->text('two_factor_secret')->nullable()->after('two_factor_enabled');
            }

            // Account recovery
            if (! Schema::hasColumn('users', 'security_question_1')) {
                $table->string('security_question_1')->nullable()->after('two_factor_secret');
            }

            if (! Schema::hasColumn('users', 'security_answer_1')) {
                $table->string('security_answer_1')->nullable()->after('security_question_1');
            }

            if (! Schema::hasColumn('users', 'backup_email')) {
                $table->string('backup_email')->nullable()->after('security_answer_1');
            }
        });

        // Add indexes for better performance
        Schema::table('users', function (Blueprint $table) {
            $table->index(['user_type', 'is_verified']);
            $table->index(['banned', 'is_admin']);
            $table->index('last_login_at');
            $table->index('profile_visibility');
            $table->index(['user_type', 'location']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn([
                'profile_picture', 'bio', 'date_of_birth', 'gender', 'location', 'website',
                'linkedin_url', 'github_url', 'twitter_url', 'is_verified', 'verified_at',
                'last_login_at', 'login_count', 'profile_visibility', 'email_notifications',
                'push_notifications', 'two_factor_enabled', 'two_factor_secret',
                'security_question_1', 'security_answer_1', 'backup_email',
            ]);
        });
    }
};
