<?php

namespace App\Http\Controllers\Recipient;

use App\Http\Controllers\Controller;
use App\Models\Event;
use App\Models\GuestbookEntry;
use App\Models\Rsvp;
use App\Services\Recipient\ContactNormalizer;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;

class RsvpController extends Controller
{
    public function __construct(
        protected ContactNormalizer $normalizer
    ) {}

    /**
     * Store or update an RSVP response with contact deduplication.
     */
    public function store(Request $request, string $slug): JsonResponse
    {
        // 1. Bot Honeypot Protection
        if ($request->filled('hp_guest_val')) {
            return response()->json(['success' => false, 'message' => 'Spam detected.'], 422);
        }

        // 2. Resolve Event
        $event = Event::where('slug', $slug)->firstOrFail();

        // 3. Validation
        $validated = $request->validate([
            'guest_name' => 'required|string|max:255',
            'attendance_status' => ['required', 'string', Rule::in(['attending', 'declined'])],
            'total_headcount' => 'nullable|integer|min:1|max:20',
            'guest_phone' => 'nullable|string|max:50|required_without:guest_email',
            'guest_email' => 'nullable|email|max:255|required_without:guest_phone',
            'sub_events_selected' => 'nullable|array',
            'dietary_notes' => 'nullable|string|max:500',
            'guest_wish' => 'nullable|string|max:1000',
        ]);

        $attendance = $validated['attendance_status'];
        $headcount = ($attendance === 'attending') ? (int) ($validated['total_headcount'] ?? 1) : 0;
        $normalizedPhone = $this->normalizer->normalizePhone($validated['guest_phone'] ?? null);
        $normalizedEmail = $this->normalizer->normalizeEmail($validated['guest_email'] ?? null);

        // Deduplication Transaction with Row-Level Locking
        $result = DB::transaction(function () use ($event, $validated, $attendance, $headcount, $normalizedPhone, $normalizedEmail) {
            $existing = Rsvp::where('event_id', $event->id)
                ->where(function ($query) use ($normalizedPhone, $normalizedEmail) {
                    if ($normalizedPhone) {
                        $query->where('normalized_phone', $normalizedPhone);
                    }
                    if ($normalizedEmail) {
                        if ($normalizedPhone) {
                            $query->orWhere('normalized_email', $normalizedEmail);
                        } else {
                            $query->where('normalized_email', $normalizedEmail);
                        }
                    }
                })
                ->lockForUpdate()
                ->first();

            $isUpdate = false;

            if ($existing) {
                $isUpdate = true;
                $existing->update([
                    'guest_name' => $validated['guest_name'],
                    'guest_phone' => $validated['guest_phone'] ?? $existing->guest_phone,
                    'guest_email' => $validated['guest_email'] ?? $existing->guest_email,
                    'normalized_phone' => $normalizedPhone ?? $existing->normalized_phone,
                    'normalized_email' => $normalizedEmail ?? $existing->normalized_email,
                    'attendance_status' => $attendance,
                    'total_headcount' => $headcount,
                    'sub_events_selected' => $validated['sub_events_selected'] ?? $existing->sub_events_selected,
                    'dietary_notes' => $validated['dietary_notes'] ?? null,
                    'guest_wish' => $validated['guest_wish'] ?? $existing->guest_wish,
                ]);
                $rsvp = $existing;
            } else {
                $rsvp = Rsvp::create([
                    'event_id' => $event->id,
                    'guest_name' => $validated['guest_name'],
                    'guest_phone' => $validated['guest_phone'] ?? null,
                    'guest_email' => $validated['guest_email'] ?? null,
                    'normalized_phone' => $normalizedPhone,
                    'normalized_email' => $normalizedEmail,
                    'attendance_status' => $attendance,
                    'total_headcount' => $headcount,
                    'sub_events_selected' => $validated['sub_events_selected'] ?? null,
                    'dietary_notes' => $validated['dietary_notes'] ?? null,
                    'guest_wish' => $validated['guest_wish'] ?? null,
                ]);
            }

            // If a heartfelt guest wish was submitted, save to guestbook wall
            if (! empty($validated['guest_wish'])) {
                GuestbookEntry::create([
                    'event_id' => $event->id,
                    'author_name' => $validated['guest_name'],
                    'message' => strip_tags(trim($validated['guest_wish'])),
                    'status' => 'approved',
                ]);
            }

            return ['rsvp' => $rsvp, 'is_update' => $isUpdate];
        });

        // Safely notify the celebration host without risking transaction abort
        try {
            if ($event->user) {
                $event->user->notify(new \App\Notifications\NewRsvpReceivedNotification($event, $result['rsvp']));
            }
        } catch (\Throwable $e) {
            report($e);
        }

        $message = $result['is_update']
            ? ($attendance === 'attending' 
                ? __("Your RSVP has been updated! Attending: Yes ({$headcount} guests)")
                : __('Your RSVP has been updated! Attending: Regretfully Declines'))
            : ($attendance === 'attending'
                ? __("Thank you! Your RSVP is confirmed for {$headcount} guest(s).")
                : __('Thank you for letting us know. You will be missed!'));

        return response()->json([
            'success' => true,
            'message' => $message,
            'is_update' => $result['is_update'],
            'attendance_status' => $attendance,
            'total_headcount' => $headcount,
            'guest_name' => $result['rsvp']->guest_name,
        ]);
    }
}
