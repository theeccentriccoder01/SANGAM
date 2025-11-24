<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::table('club_applications', function (Blueprint $table) {
            if (!Schema::hasColumn('club_applications','can_participate')) {
                $table->boolean('can_participate')->nullable()->after('motivation');
            }
            if (!Schema::hasColumn('club_applications','whatsapp_opt_in')) {
                $table->boolean('whatsapp_opt_in')->default(false)->after('can_participate');
            }
        });
    }

    public function down(): void
    {
        Schema::table('club_applications', function (Blueprint $table) {
            if (Schema::hasColumn('club_applications','whatsapp_opt_in')) {
                $table->dropColumn('whatsapp_opt_in');
            }
            if (Schema::hasColumn('club_applications','can_participate')) {
                $table->dropColumn('can_participate');
            }
        });
    }
};
