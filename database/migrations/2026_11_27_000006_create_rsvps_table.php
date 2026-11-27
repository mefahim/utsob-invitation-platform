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
        Schema::create('rsvps', function (Blueprint $table) {
            $table->id();
            $table->foreignId('event_id')->constrained('events')->cascadeOnDelete();
            $table->string('guest_name', 255);
            $table->string('guest_phone', 50)->nullable();
            $table->string('guest_email', 255)->nullable();
            $table->string('normalized_phone', 30)->nullable();
            $table->string('normalized_email', 255)->nullable();
            $table->string('attendance_status', 20)->default('attending'); // 'attending' | 'declined'
            $table->unsignedInteger('total_headcount')->default(1);
            $table->json('sub_events_selected')->nullable();
            $table->text('dietary_notes')->nullable();
            $table->text('guest_wish')->nullable();
            $table->timestamps();

            $table->index(['event_id', 'normalized_phone'], 'idx_rsvps_event_phone');
            $table->index(['event_id', 'normalized_email'], 'idx_rsvps_event_email');
            $table->index('event_id');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('rsvps');
    }
};
