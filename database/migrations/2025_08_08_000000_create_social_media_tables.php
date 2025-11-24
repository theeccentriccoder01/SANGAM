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
        // Posts table - Main content table
        Schema::create('posts', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->onDelete('cascade');
            $table->text('content')->nullable();
            $table->string('media_url')->nullable();
            $table->enum('media_type', ['image', 'video', 'document'])->nullable();
            $table->enum('post_type', ['text', 'image', 'video', 'poll'])->default('text');
            $table->unsignedInteger('likes_count')->default(0);
            $table->unsignedInteger('comments_count')->default(0);
            $table->unsignedInteger('shares_count')->default(0);
            $table->boolean('is_pinned')->default(false);
            $table->enum('visibility', ['public', 'friends', 'private'])->default('public');
            $table->timestamps();

            // Indexes for performance
            $table->index(['user_id', 'created_at']);
            $table->index(['visibility', 'created_at']);
            $table->index('is_pinned');
        });

        // Comments table - Post comments
        Schema::create('comments', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->onDelete('cascade');
            $table->foreignId('post_id')->constrained()->onDelete('cascade');
            $table->foreignId('parent_id')->nullable()->constrained('comments')->onDelete('cascade');
            $table->text('content');
            $table->unsignedInteger('likes_count')->default(0);
            $table->timestamps();

            // Indexes for performance
            $table->index(['post_id', 'created_at']);
            $table->index('parent_id');
        });

        // Likes table - Likes for posts and comments
        Schema::create('likes', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->onDelete('cascade');
            $table->morphs('likeable'); // This creates likeable_id and likeable_type columns
            $table->timestamps();

            // Unique constraint to prevent duplicate likes
            $table->unique(['user_id', 'likeable_id', 'likeable_type']);

            // Indexes for performance
            $table->index(['likeable_id', 'likeable_type']);
        });

        // Follows table - User connections/following system
        Schema::create('follows', function (Blueprint $table) {
            $table->id();
            $table->foreignId('follower_id')->constrained('users')->onDelete('cascade');
            $table->foreignId('following_id')->constrained('users')->onDelete('cascade');
            $table->enum('status', ['pending', 'accepted', 'blocked'])->default('accepted');
            $table->timestamps();

            // Unique constraint to prevent duplicate follows
            $table->unique(['follower_id', 'following_id']);

            // Indexes for performance
            $table->index('follower_id');
            $table->index('following_id');
            $table->index('status');
        });

        // Stories table - Story features (Instagram-like)
        Schema::create('stories', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->onDelete('cascade');
            $table->string('media_url');
            $table->enum('media_type', ['image', 'video'])->default('image');
            $table->text('caption')->nullable();
            $table->unsignedInteger('views_count')->default(0);
            $table->timestamp('expires_at');
            $table->timestamps();

            // Indexes for performance
            $table->index(['user_id', 'expires_at']);
            $table->index('expires_at');
        });

        // Story views table - Track who viewed stories
        Schema::create('story_views', function (Blueprint $table) {
            $table->id();
            $table->foreignId('story_id')->constrained()->onDelete('cascade');
            $table->foreignId('user_id')->constrained()->onDelete('cascade');
            $table->timestamps();

            // Unique constraint to track views properly
            $table->unique(['story_id', 'user_id']);

            // Indexes for performance
            $table->index('story_id');
        });

        // Notifications table - Real-time user notifications (SKIP - already exists)
        // Schema::create('notifications', function (Blueprint $table) {
        //     $table->id();
        //     $table->foreignId('user_id')->constrained()->onDelete('cascade');
        //     $table->enum('type', ['like', 'comment', 'follow', 'mention', 'story_view', 'post_share']);
        //     $table->string('notifiable_type');
        //     $table->unsignedBigInteger('notifiable_id');
        //     $table->json('data')->nullable();
        //     $table->timestamp('read_at')->nullable();
        //     $table->timestamps();

        //     // Indexes for performance
        //     $table->index(['user_id', 'read_at']);
        //     $table->index(['notifiable_type', 'notifiable_id']);
        //     $table->index(['type', 'created_at']);
        // });

        // Messages table - Direct messaging
        Schema::create('messages', function (Blueprint $table) {
            $table->id();
            $table->foreignId('sender_id')->constrained('users')->onDelete('cascade');
            $table->foreignId('receiver_id')->constrained('users')->onDelete('cascade');
            $table->text('message');
            $table->string('media_url')->nullable();
            $table->enum('media_type', ['image', 'video', 'document'])->nullable();
            $table->boolean('is_read')->default(false);
            $table->timestamps();

            // Indexes for performance
            $table->index(['sender_id', 'receiver_id', 'created_at']);
            $table->index('is_read');
        });

        // Post shares table - Track post shares
        Schema::create('post_shares', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->onDelete('cascade');
            $table->foreignId('post_id')->constrained()->onDelete('cascade');
            $table->text('comment')->nullable(); // Optional comment when sharing
            $table->timestamps();

            // Indexes for performance
            $table->index(['post_id', 'created_at']);
            $table->index('user_id');
        });

        // User connections table - More detailed connection management
        Schema::create('user_connections', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->onDelete('cascade');
            $table->foreignId('connected_user_id')->constrained('users')->onDelete('cascade');
            $table->enum('connection_type', ['colleague', 'classmate', 'mentor', 'student', 'friend']);
            $table->enum('status', ['pending', 'accepted', 'declined'])->default('pending');
            $table->text('message')->nullable(); // Connection request message
            $table->timestamps();

            // Unique constraint and indexes
            $table->unique(['user_id', 'connected_user_id']);
            $table->index(['user_id', 'status']);
            $table->index('connection_type');
        });

        // Add missing social fields to users table
        Schema::table('users', function (Blueprint $table) {
            if (! Schema::hasColumn('users', 'cover_photo')) {
                $table->string('cover_photo')->nullable()->after('profile_picture');
            }

            if (! Schema::hasColumn('users', 'followers_count')) {
                $table->unsignedInteger('followers_count')->default(0)->after('login_count');
            }

            if (! Schema::hasColumn('users', 'following_count')) {
                $table->unsignedInteger('following_count')->default(0)->after('followers_count');
            }

            if (! Schema::hasColumn('users', 'posts_count')) {
                $table->unsignedInteger('posts_count')->default(0)->after('following_count');
            }

            if (! Schema::hasColumn('users', 'headline')) {
                $table->string('headline')->nullable()->after('bio');
            }

            if (! Schema::hasColumn('users', 'online_status')) {
                $table->enum('online_status', ['online', 'away', 'offline'])->default('offline')->after('last_login_at');
            }
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        // Drop tables in reverse order to handle foreign key constraints
        Schema::dropIfExists('post_shares');
        Schema::dropIfExists('user_connections');
        Schema::dropIfExists('messages');
        Schema::dropIfExists('notifications');
        Schema::dropIfExists('story_views');
        Schema::dropIfExists('stories');
        Schema::dropIfExists('likes');
        Schema::dropIfExists('comments');
        Schema::dropIfExists('follows');
        Schema::dropIfExists('posts');

        // Remove added columns from users table
        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn([
                'cover_photo', 'followers_count', 'following_count',
                'posts_count', 'headline', 'online_status',
            ]);
        });
    }
};
