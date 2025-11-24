<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        // Drop duplicated academic snapshot columns (now sourced from users table)
        Schema::table('club_applications', function (Blueprint $table) {
            if (Schema::hasColumn('club_applications', 'course')) {
                $table->dropColumn('course');
            }
            if (Schema::hasColumn('club_applications', 'department')) {
                $table->dropColumn('department');
            }
            if (Schema::hasColumn('club_applications', 'year_of_study')) {
                $table->dropColumn('year_of_study');
            }
        });
    }

    public function down(): void
    {
        // Recreate the columns (nullable) if a rollback is performed
        Schema::table('club_applications', function (Blueprint $table) {
            if (!Schema::hasColumn('club_applications', 'course')) {
                $table->string('course')->nullable()->after('name_snapshot');
            }
            if (!Schema::hasColumn('club_applications', 'department')) {
                $table->string('department')->nullable()->after('course');
            }
            if (!Schema::hasColumn('club_applications', 'year_of_study')) {
                $table->string('year_of_study')->nullable()->after('department');
            }
        });
    }
};
