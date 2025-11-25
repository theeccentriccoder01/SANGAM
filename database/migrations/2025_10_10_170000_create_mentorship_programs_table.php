<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('mentorship_programs', function (Blueprint $table) {
            $table->id();
            $table->foreignId('mentor_id')->constrained('users')->cascadeOnDelete();
            $table->string('title');
            $table->text('description')->nullable();
            $table->string('faculty')->nullable();
            $table->string('topic')->nullable();
            $table->string('mode')->default('Online'); // Online, On-campus, Both
            $table->unsignedTinyInteger('duration_weeks')->nullable();
            $table->unsignedTinyInteger('hours_per_week')->nullable();
            $table->unsignedSmallInteger('capacity')->nullable();
            $table->json('tags')->nullable();
            $table->enum('status', ['pending','approved','rejected'])->default('pending');
            $table->timestamp('approved_at')->nullable();
            $table->foreignId('approved_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('mentorship_programs');
    }
};
