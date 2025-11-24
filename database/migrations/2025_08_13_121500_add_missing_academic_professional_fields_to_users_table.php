<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $after = 'available_to_mentor';
            $addString = function($name) use ($table, &$after) {
                if (!Schema::hasColumn('users', $name)) {
                    $table->string($name)->nullable()->after($after);
                    $after = $name;
                } else {
                    $after = $name; // move chain anyway
                }
            };
            $addText = function($name) use ($table, &$after) {
                if (!Schema::hasColumn('users', $name)) {
                    $table->text($name)->nullable()->after($after);
                    $after = $name;
                } else {
                    $after = $name;
                }
            };
            $addInteger = function($name) use ($table, &$after) {
                if (!Schema::hasColumn('users', $name)) {
                    $table->unsignedInteger($name)->nullable()->after($after);
                    $after = $name;
                } else {
                    $after = $name;
                }
            };
            $addYear = function($name) use ($table, &$after) {
                if (!Schema::hasColumn('users', $name)) {
                    $table->year($name)->nullable()->after($after);
                    $after = $name;
                } else { $after = $name; }
            };
            $addDecimal = function($name, $precision=4, $scale=2) use ($table, &$after) {
                if (!Schema::hasColumn('users', $name)) {
                    $table->decimal($name, $precision, $scale)->nullable()->after($after);
                    $after = $name;
                } else { $after = $name; }
            };

            // Academic progression & specialization
            $addString('department');
            $addString('current_course');
            $addString('year_of_study');
            $addYear('expected_graduation');
            $addDecimal('cgpa', 4, 2); // allow values like 9.25
            $addString('specialization');
            $addText('academic_interests');
            $addString('degree_completed');
            $addString('final_grade');
            $addText('achievements');

            // Professional / faculty specific
            $addString('position');
            $addInteger('years_experience');
            $addText('subjects_teaching');
            $addText('research_areas');
            $addInteger('publications');
            $addText('career_interests');
            $addText('internship_experience');
            $addText('projects');
            $addText('extracurricular');
            $addString('current_job_title');
            $addText('career_achievements');
            $addBoolean = function($name) use ($table, &$after) {
                if (!Schema::hasColumn('users', $name)) {
                    $table->boolean($name)->default(false)->after($after);
                    $after = $name;
                } else { $after = $name; }
            };
            $addBoolean('mentoring_available');
            $addText('academic_qualifications');
            $addText('conferences');
            $addText('administrative_roles');

            // Engagement / analytics
            $addInteger('profile_views_count');
            if (!Schema::hasColumn('users', 'last_profile_view_at')) {
                $table->timestamp('last_profile_view_at')->nullable()->after('profile_views_count');
                $after = 'last_profile_view_at';
            } else { $after = 'last_profile_view_at'; }

            // Extended about / preferences
            $addText('about_yourself');
            $addText('mentoring_preference');
            $addText('networking_interests');
            $addText('event_interests');
            $addString('involvement_level');
        });
    }

    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $cols = [
                'department','current_course','year_of_study','expected_graduation','cgpa','specialization','academic_interests','degree_completed','final_grade','achievements','position','years_experience','subjects_teaching','research_areas','publications','career_interests','internship_experience','projects','extracurricular','current_job_title','career_achievements','mentoring_available','academic_qualifications','conferences','administrative_roles','profile_views_count','last_profile_view_at','about_yourself','mentoring_preference','networking_interests','event_interests','involvement_level'
            ];
            foreach($cols as $c) {
                if (Schema::hasColumn('users', $c)) {
                    $table->dropColumn($c);
                }
            }
        });
    }
};
