<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::table('club_applications', function (Blueprint $table) {
            if (!Schema::hasColumn('club_applications','year_of_study')) {
                // Add without specifying position to avoid referencing non-existent columns
                $table->string('year_of_study')->nullable();
            }
        });
    }

    public function down(): void
    {
        Schema::table('club_applications', function (Blueprint $table) {
            if (Schema::hasColumn('club_applications','year_of_study')) {
                $table->dropColumn('year_of_study');
            }
        });
    }
};
