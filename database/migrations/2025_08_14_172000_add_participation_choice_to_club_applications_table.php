<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::table('club_applications', function (Blueprint $table) {
            if (!Schema::hasColumn('club_applications','participation_choice')) {
                $table->string('participation_choice', 10)->nullable()->after('motivation');
            }
        });
    }

    public function down(): void
    {
        Schema::table('club_applications', function (Blueprint $table) {
            if (Schema::hasColumn('club_applications','participation_choice')) {
                $table->dropColumn('participation_choice');
            }
        });
    }
};
