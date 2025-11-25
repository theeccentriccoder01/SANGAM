<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::table('mentorship_requests', function (Blueprint $table) {
            // Speed up lookups used on student and mentor pages
            $table->index(['student_id','status'], 'mr_student_status_idx');
            $table->index(['program_id','status'], 'mr_program_status_idx');
        });

        Schema::table('mentorship_programs', function (Blueprint $table) {
            // Speed up available programs query and mentor listings
            $table->index(['status','is_closed','created_at'], 'mp_status_closed_created_idx');
            $table->index(['mentor_id','created_at'], 'mp_mentor_created_idx');
        });
    }

    public function down(): void
    {
        Schema::table('mentorship_requests', function (Blueprint $table) {
            $table->dropIndex('mr_student_status_idx');
            $table->dropIndex('mr_program_status_idx');
        });

        Schema::table('mentorship_programs', function (Blueprint $table) {
            $table->dropIndex('mp_status_closed_created_idx');
            $table->dropIndex('mp_mentor_created_idx');
        });
    }
};
