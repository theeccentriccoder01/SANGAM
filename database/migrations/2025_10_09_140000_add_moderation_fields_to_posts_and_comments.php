<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('posts', function (Blueprint $table) {
            if (!Schema::hasColumn('posts', 'is_hidden')) {
                $table->boolean('is_hidden')->default(false)->after('visibility');
            }
            if (!Schema::hasColumn('posts', 'moderation_status')) {
                $table->enum('moderation_status', ['clean','flagged','removed'])->default('clean')->after('is_hidden');
            }
            if (!Schema::hasColumn('posts', 'flagged_reason')) {
                $table->string('flagged_reason')->nullable()->after('moderation_status');
            }
            if (!Schema::hasColumn('posts', 'hidden_at')) {
                $table->timestamp('hidden_at')->nullable()->after('flagged_reason');
            }
            if (!Schema::hasColumn('posts', 'moderated_by')) {
                $table->foreignId('moderated_by')->nullable()->constrained('users')->nullOnDelete()->after('hidden_at');
            }
            if (!Schema::hasColumn('posts', 'moderated_at')) {
                $table->timestamp('moderated_at')->nullable()->after('moderated_by');
            }

            $table->index(['is_hidden', 'moderation_status']);
        });

        Schema::table('comments', function (Blueprint $table) {
            if (!Schema::hasColumn('comments', 'is_hidden')) {
                $table->boolean('is_hidden')->default(false)->after('likes_count');
            }
            if (!Schema::hasColumn('comments', 'flagged_reason')) {
                $table->string('flagged_reason')->nullable()->after('is_hidden');
            }
            if (!Schema::hasColumn('comments', 'moderated_by')) {
                $table->foreignId('moderated_by')->nullable()->constrained('users')->nullOnDelete()->after('flagged_reason');
            }
            if (!Schema::hasColumn('comments', 'moderated_at')) {
                $table->timestamp('moderated_at')->nullable()->after('moderated_by');
            }

            $table->index(['is_hidden']);
        });
    }

    public function down(): void
    {
        Schema::table('posts', function (Blueprint $table) {
            if (Schema::hasColumn('posts', 'moderated_by')) {
                $table->dropConstrainedForeignId('moderated_by');
            }
            $table->dropColumn(['is_hidden','moderation_status','flagged_reason','hidden_at','moderated_at']);
        });

        Schema::table('comments', function (Blueprint $table) {
            if (Schema::hasColumn('comments', 'moderated_by')) {
                $table->dropConstrainedForeignId('moderated_by');
            }
            $table->dropColumn(['is_hidden','flagged_reason','moderated_at']);
        });
    }
};
