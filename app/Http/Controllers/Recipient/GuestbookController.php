<?php

namespace App\Http\Controllers\Recipient;

use App\Http\Controllers\Controller;
use App\Models\Event;
use App\Models\GuestbookEntry;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class GuestbookController extends Controller
{
    /**
     * Submit a wish to the celebration guestbook.
     */
    public function store(Request $request, string $slug): JsonResponse
    {
        // Bot honeypot protection
        if ($request->filled('hp_guest_val')) {
            return response()->json(['success' => false, 'message' => 'Spam detected.'], 422);
        }

        $event = Event::where('slug', $slug)->firstOrFail();

        $validated = $request->validate([
            'author_name' => 'required|string|max:255',
            'message' => 'required|string|max:1000',
        ]);

        $entry = GuestbookEntry::create([
            'event_id' => $event->id,
            'author_name' => strip_tags(trim($validated['author_name'])),
            'message' => strip_tags(trim($validated['message'])),
            'status' => 'approved',
        ]);

        return response()->json([
            'success' => true,
            'message' => __('Thank you for your heartfelt wish! It is now posted on the celebration wall.'),
            'entry' => [
                'id' => $entry->id,
                'author' => $entry->author_name,
                'message' => $entry->message,
                'date' => 'Just now',
            ],
        ]);
    }

    /**
     * Fetch approved guestbook entries for the celebration.
     */
    public function index(Request $request, string $slug): JsonResponse
    {
        $event = Event::where('slug', $slug)->firstOrFail();

        $entries = GuestbookEntry::where('event_id', $event->id)
            ->approved()
            ->latest()
            ->take(50)
            ->get()
            ->map(fn($e) => [
                'id' => $e->id,
                'author' => $e->author_name,
                'message' => $e->message,
                'date' => $e->created_at->diffForHumans(),
            ]);

        return response()->json([
            'success' => true,
            'entries' => $entries,
        ]);
    }
}
