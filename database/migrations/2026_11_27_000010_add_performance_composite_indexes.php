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
        Schema::table('events', function (Blueprint $table) {
            $table->index(['user_id', 'status'], 'idx_events_user_status');
            $table->index(['status', 'published_at'], 'idx_events_status_published');
        });

        Schema::table('rsvps', function (Blueprint $table) {
            $table->index(['event_id', 'attendance_status'], 'idx_rsvps_event_attendance');
            $table->index(['event_id', 'created_at'], 'idx_rsvps_event_created');
        });

        Schema::table('media_assets', function (Blueprint $table) {
            $table->index(['event_id', 'asset_type'], 'idx_media_event_type');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('events', function (Blueprint $table) {
            $table->dropIndex('idx_events_user_status');
            $table->dropIndex('idx_events_status_published');
        });

        Schema::table('rsvps', function (Blueprint $table) {
            $table->dropIndex('idx_rsvps_event_attendance');
            $table->dropIndex('idx_rsvps_event_created');
        });

        Schema::table('media_assets', function (Blueprint $table) {
            $table->dropIndex('idx_media_event_type');
        });
    }
};
