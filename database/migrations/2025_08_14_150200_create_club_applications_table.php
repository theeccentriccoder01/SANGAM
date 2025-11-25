<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('club_applications', function (Blueprint $table) {
            $table->id();
            $table->foreignId('club_id')->constrained('clubs')->cascadeOnDelete();
            $table->foreignId('user_id')->constrained('users')->cascadeOnDelete();
            $table->string('name_snapshot'); // snapshot of name at time of applying
            $table->text('motivation')->nullable();
            $table->string('can_participate',10)->nullable(); // yes|no|maybe
            $table->boolean('whatsapp_opt_in')->default(false);
            $table->string('status')->default('pending'); // pending|approved|rejected
            $table->foreignId('processed_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamp('processed_at')->nullable();
            $table->timestamps();

            // Indexes for faster filtering / lookups
            $table->index(['club_id','status']);
            $table->index(['user_id','club_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('club_applications');
    }
};
