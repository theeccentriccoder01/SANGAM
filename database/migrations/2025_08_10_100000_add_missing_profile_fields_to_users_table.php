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

            if (! Schema::hasColumn('users', 'linkedin_url')) {
                $table->string('linkedin_url')->nullable()->after('website');
            }

            if (! Schema::hasColumn('users', 'github_url')) {
                $table->string('github_url')->nullable()->after('linkedin_url');
            }

            if (! Schema::hasColumn('users', 'twitter_url')) {
                $table->string('twitter_url')->nullable()->after('github_url');
            }

            if (! Schema::hasColumn('users', 'profile_visibility')) {
                $table->enum('profile_visibility', ['public', 'friends', 'private'])->default('public')->after('password');
            }

            if (! Schema::hasColumn('users', 'email_notifications')) {
                $table->boolean('email_notifications')->default(true)->after('profile_visibility');
            }

            if (! Schema::hasColumn('users', 'push_notifications')) {
                $table->boolean('push_notifications')->default(true)->after('email_notifications');
            }

            if (! Schema::hasColumn('users', 'current_city')) {
                $table->string('current_city')->nullable()->after('location');
            }

            if (! Schema::hasColumn('users', 'hometown')) {
                $table->string('hometown')->nullable()->after('current_city');
            }
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            foreach (['profile_picture', 'bio', 'date_of_birth', 'gender', 'location', 'website', 'linkedin_url', 'github_url', 'twitter_url', 'profile_visibility', 'email_notifications', 'push_notifications', 'current_city', 'hometown'] as $col) {
                if (Schema::hasColumn('users', $col)) {
                    $table->dropColumn($col);
                }
            }
        });
    }
};
