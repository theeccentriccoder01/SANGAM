<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            // Ensure willing_to_mentor exists to align with the model/controller usage
            if (!Schema::hasColumn('users', 'willing_to_mentor')) {
                $table->boolean('willing_to_mentor')->default(false);
            }
            if (!Schema::hasColumn('users', 'mentorship_profile')) {
                // Avoid using AFTER on potentially missing columns
                $table->json('mentorship_profile')->nullable();
            }
            if (!Schema::hasColumn('users', 'onboarding_meta')) {
                $table->json('onboarding_meta')->nullable();
            }
        });
    }

    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            if (Schema::hasColumn('users', 'mentorship_profile')) {
                $table->dropColumn('mentorship_profile');
            }
            if (Schema::hasColumn('users', 'onboarding_meta')) {
                $table->dropColumn('onboarding_meta');
            }
            if (Schema::hasColumn('users', 'willing_to_mentor')) {
                $table->dropColumn('willing_to_mentor');
            }
        });
    }
};
