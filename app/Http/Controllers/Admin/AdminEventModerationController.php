<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\AuditLog;
use App\Models\Event;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class AdminEventModerationController extends Controller
{
    /**
     * Display a listing of all invitations and celebrations for moderation.
     */
    public function index(Request $request): View
    {
        $status = $request->query('status', 'all');
        $search = trim((string) $request->query('q'));

        $events = Event::with(['user', 'template'])
            ->when($status !== 'all', fn ($query) => $query->where('status', $status))
            ->when(! empty($search), function ($query) use ($search) {
                $query->where(function ($sub) use ($search) {
                    $sub->where('title', 'like', "%{$search}%")
                        ->orWhere('slug', 'like', "%{$search}%")
                        ->orWhereHas('user', function ($uq) use ($search) {
                            $uq->where('name', 'like', "%{$search}%")
                                ->orWhere('email', 'like', "%{$search}%");
                        });
                });
            })
            ->withCount(['rsvps', 'guestbookEntries'])
            ->latest()
            ->paginate(15)
            ->withQueryString();

        $counts = [
            'all' => Event::count(),
            'published' => Event::where('status', 'published')->count(),
            'draft' => Event::where('status', 'draft')->count(),
            'suspended' => Event::where('status', 'suspended')->count(),
        ];

        return view('admin.events.index', [
            'events' => $events,
            'currentStatus' => $status,
            'search' => $search,
            'counts' => $counts,
        ]);
    }

    /**
     * Suspend an individual celebration event for policy violations.
     */
    public function suspend(Request $request, Event $event): RedirectResponse
    {
        $validated = $request->validate([
            'suspension_reason' => ['required', 'string', 'max:500'],
        ]);

        $oldStatus = $event->status;

        $event->forceFill([
            'status' => 'suspended',
        ])->save();

        AuditLog::record(
            action: 'event.suspended',
            userId: $request->user()->id,
            target: $event,
            oldValues: ['status' => $oldStatus],
            newValues: [
                'status' => 'suspended',
                'reason' => $validated['suspension_reason'],
            ],
            ip: $request->ip(),
            userAgent: $request->userAgent()
        );

        return back()->with('success', "Celebration '{$event->title}' has been suspended from public viewing.");
    }

    /**
     * Restore a suspended celebration event back to active status.
     */
    public function restore(Request $request, Event $event): RedirectResponse
    {
        $oldStatus = $event->status;
        $targetStatus = $event->published_at ? 'published' : 'draft';

        $event->forceFill([
            'status' => $targetStatus,
        ])->save();

        AuditLog::record(
            action: 'event.restored',
            userId: $request->user()->id,
            target: $event,
            oldValues: ['status' => $oldStatus],
            newValues: [
                'status' => $targetStatus,
            ],
            ip: $request->ip(),
            userAgent: $request->userAgent()
        );

        return back()->with('success', "Celebration '{$event->title}' has been restored to '{$targetStatus}' status.");
    }
}
