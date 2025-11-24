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
        // Only add the column if it doesn't already exist (handles schema dumps + replays)
        if (!Schema::hasColumn('users', 'posts_count')) {
            Schema::table('users', function (Blueprint $table) {
                $table->integer('posts_count')->default(0)->after('email');
            });
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        // Drop only if it exists
        if (Schema::hasColumn('users', 'posts_count')) {
            Schema::table('users', function (Blueprint $table) {
                $table->dropColumn('posts_count');
            });
        }
    }
};
