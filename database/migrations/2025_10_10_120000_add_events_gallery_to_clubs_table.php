<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('clubs', function (Blueprint $table) {
            if (!Schema::hasColumn('clubs', 'events_json')) {
                $table->json('events_json')->nullable();
            }
            if (!Schema::hasColumn('clubs', 'gallery_json')) {
                $table->json('gallery_json')->nullable();
            }
        });
    }

    public function down(): void
    {
        Schema::table('clubs', function (Blueprint $table) {
            if (Schema::hasColumn('clubs', 'events_json')) {
                $table->dropColumn('events_json');
            }
            if (Schema::hasColumn('clubs', 'gallery_json')) {
                $table->dropColumn('gallery_json');
            }
        });
    }
};
