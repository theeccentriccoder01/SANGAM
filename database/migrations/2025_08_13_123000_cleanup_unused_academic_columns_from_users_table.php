<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Columns to remove (not used in forms/controllers)
     */
    private array $drop = [
        'expected_graduation','academic_interests','degree_completed','final_grade','achievements','position','years_experience','career_interests','internship_experience','projects','extracurricular','career_achievements','mentoring_available','academic_qualifications','conferences','profile_views_count','last_profile_view_at','about_yourself','mentoring_preference','networking_interests','event_interests','involvement_level'
    ];

    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            foreach ($this->drop as $col) {
                if (Schema::hasColumn('users', $col)) {
                    $table->dropColumn($col);
                }
            }
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            // Re-create columns (minimal types) to reverse drop; types mirror original migration intent
            if (!Schema::hasColumn('users','expected_graduation')) { $table->year('expected_graduation')->nullable(); }
            foreach (['academic_interests','achievements','career_interests','internship_experience','projects','extracurricular','career_achievements','academic_qualifications','conferences','about_yourself','mentoring_preference','networking_interests','event_interests'] as $tcol) {
                if (!Schema::hasColumn('users',$tcol)) { $table->text($tcol)->nullable(); }
            }
            foreach (['degree_completed','final_grade','position','involvement_level'] as $scol) {
                if (!Schema::hasColumn('users',$scol)) { $table->string($scol)->nullable(); }
            }
            foreach (['years_experience','publications','profile_views_count'] as $icol) {
                if ($icol === 'publications') { continue; } // publications kept, don't restore here
                if (!Schema::hasColumn('users',$icol)) { $table->unsignedInteger($icol)->nullable(); }
            }
            if (!Schema::hasColumn('users','last_profile_view_at')) { $table->timestamp('last_profile_view_at')->nullable(); }
            if (!Schema::hasColumn('users','mentoring_available')) { $table->boolean('mentoring_available')->default(false); }
        });
    }
};
