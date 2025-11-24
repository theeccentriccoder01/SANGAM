<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::table('club_applications', function (Blueprint $table) {
            if (!Schema::hasColumn('club_applications','withdrawn_at')) {
                $table->timestamp('withdrawn_at')->nullable()->after('processed_at');
            }
        });

    }

    public function down(): void
    {
        Schema::table('club_applications', function (Blueprint $table) {
            if (Schema::hasColumn('club_applications','withdrawn_at')) {
                $table->dropColumn('withdrawn_at');
            }
        });
    // We no longer manage an events table here; only withdraw column rollback.
    }
};
