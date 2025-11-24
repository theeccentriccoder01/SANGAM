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
        Schema::create('user_preferences', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->onDelete('cascade');

            // Privacy Settings
            $table->enum('profile_visibility', ['public', 'friends', 'private'])->default('public');
            $table->boolean('show_email')->default(false);
            $table->boolean('show_phone')->default(false);
            $table->boolean('show_birthday')->default(true);
            $table->boolean('allow_friend_requests')->default(true);
            $table->boolean('require_approval_for_posts')->default(false);

            // Notification Preferences
            $table->boolean('email_notifications')->default(true);
            $table->boolean('push_notifications')->default(true);
            $table->boolean('notify_on_follow')->default(true);
            $table->boolean('notify_on_like')->default(true);
            $table->boolean('notify_on_comment')->default(true);
            $table->boolean('notify_on_mention')->default(true);
            $table->boolean('notify_on_message')->default(true);

            // Content Preferences
            $table->enum('feed_algorithm', ['chronological', 'algorithmic'])->default('algorithmic');
            $table->boolean('show_sensitive_content')->default(false);
            $table->json('blocked_users')->nullable();
            $table->json('muted_keywords')->nullable();

            $table->timestamps();

            // Index for faster lookups
            $table->index(['user_id']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('user_preferences');
    }
};
