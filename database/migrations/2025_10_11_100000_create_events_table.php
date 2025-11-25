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
        if (!Schema::hasTable('events')) {
            Schema::create('events', function (Blueprint $table) {
                $table->id();
                $table->string('title', 255);
                $table->text('description')->nullable();
                $table->date('date');
                // Store time as HH:MM 24h format (validation enforces H:i)
                $table->string('time', 5);
                $table->string('location', 255)->nullable();
                $table->string('image_url', 500)->nullable();
                $table->boolean('status')->default(true);
                $table->foreignId('created_by')->constrained('users')->cascadeOnDelete();
                $table->timestamps();

                // Helpful indexes
                $table->index('date', 'events_date_index');
                $table->index('status', 'events_status_index');
                $table->index(['status', 'date'], 'events_status_date_index');
            });
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('events');
    }
};
