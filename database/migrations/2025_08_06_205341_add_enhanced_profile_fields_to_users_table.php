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
        Schema::table('users', function (Blueprint $table) {
            // Social media profile enhancements - only add if not exists
            if (! Schema::hasColumn('users', 'cover_photo')) {
                $table->string('cover_photo')->nullable()->after('profile_picture');
            }

            if (! Schema::hasColumn('users', 'current_city')) {
                $table->string('current_city')->nullable()->after('location');
            }

            if (! Schema::hasColumn('users', 'hometown')) {
                $table->string('hometown')->nullable()->after('current_city');
            }

            // Academic Information
            if (! Schema::hasColumn('users', 'university')) {
                $table->string('university')->default('Shoolini University')->after('gender');
            }

            if (! Schema::hasColumn('users', 'degree')) {
                $table->string('degree')->nullable()->after('university');
            }

            if (! Schema::hasColumn('users', 'field_of_study')) {
                $table->string('field_of_study')->nullable()->after('degree');
            }

            if (! Schema::hasColumn('users', 'graduation_year')) {
                $table->year('graduation_year')->nullable()->after('field_of_study');
            }

            if (! Schema::hasColumn('users', 'gpa')) {
                $table->decimal('gpa', 3, 2)->nullable()->after('graduation_year');
            }

            if (! Schema::hasColumn('users', 'student_id')) {
                $table->string('student_id')->nullable()->after('gpa');
            }

            // Professional Information
            if (! Schema::hasColumn('users', 'current_company')) {
                $table->string('current_company')->nullable()->after('student_id');
            }

            if (! Schema::hasColumn('users', 'current_position')) {
                $table->string('current_position')->nullable()->after('current_company');
            }

            if (! Schema::hasColumn('users', 'industry')) {
                $table->string('industry')->nullable()->after('current_position');
            }

            if (! Schema::hasColumn('users', 'work_experience')) {
                $table->text('work_experience')->nullable()->after('industry');
            }

            if (! Schema::hasColumn('users', 'skills')) {
                $table->text('skills')->nullable()->after('work_experience');
            }

            // Contact Information - add phone if not exists
            if (! Schema::hasColumn('users', 'phone_number')) {
                $table->string('phone_number')->nullable()->after('skills');
            }

            // Additional social URLs
            if (! Schema::hasColumn('users', 'instagram_url')) {
                $table->string('instagram_url')->nullable()->after('twitter_url');
            }

            if (! Schema::hasColumn('users', 'website_url')) {
                $table->string('website_url')->nullable()->after('instagram_url');
            }

            // Additional Profile Fields
            if (! Schema::hasColumn('users', 'interests')) {
                $table->text('interests')->nullable()->after('website_url');
            }

            if (! Schema::hasColumn('users', 'languages_spoken')) {
                $table->text('languages_spoken')->nullable()->after('interests');
            }

            if (! Schema::hasColumn('users', 'relationship_status')) {
                $table->enum('relationship_status', ['single', 'in_relationship', 'married', 'complicated', 'prefer_not_to_say'])->nullable()->after('languages_spoken');
            }

            if (! Schema::hasColumn('users', 'looking_for_job')) {
                $table->boolean('looking_for_job')->default(false)->after('relationship_status');
            }

            if (! Schema::hasColumn('users', 'open_to_mentor')) {
                $table->boolean('open_to_mentor')->default(false)->after('looking_for_job');
            }

            if (! Schema::hasColumn('users', 'available_to_mentor')) {
                $table->boolean('available_to_mentor')->default(false)->after('open_to_mentor');
            }

            // Add indexes for better query performance
            $table->index(['university']);
            $table->index(['graduation_year']);
            $table->index(['current_company']);
            $table->index(['industry']);
            $table->index(['looking_for_job']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn([
                'cover_photo', 'current_city', 'hometown',
                'university', 'degree', 'field_of_study', 'graduation_year', 'gpa', 'student_id',
                'current_company', 'current_position', 'industry', 'work_experience', 'skills',
                'phone_number', 'instagram_url', 'website_url',
                'interests', 'languages_spoken', 'relationship_status', 'looking_for_job', 'open_to_mentor', 'available_to_mentor',
            ]);
        });
    }
};
