<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Rsvp extends Model
{
    use HasFactory;

    protected $fillable = [
        'event_id',
        'guest_name',
        'guest_phone',
        'guest_email',
        'normalized_phone',
        'normalized_email',
        'attendance_status',
        'total_headcount',
        'sub_events_selected',
        'dietary_notes',
        'guest_wish',
    ];

    protected $casts = [
        'total_headcount' => 'integer',
        'sub_events_selected' => 'array',
    ];

    public function event(): BelongsTo
    {
        return $this->belongsTo(Event::class);
    }

    public function isAttending(): bool
    {
        return $this->attendance_status === 'attending';
    }

    public function isDeclined(): bool
    {
        return $this->attendance_status === 'declined';
    }
}
