<?php

namespace App\Http\Controllers;

use App\Models\Rsvp;
use Illuminate\Http\Request;
use Illuminate\View\View;

class DashboardController extends Controller
{
    /**
     * Display the creator's personal dashboard with live analytics and celebration cards.
     */
    public function index(Request $request): View
    {
        $user = $request->user();

        $events = $user->events()
            ->with('template')
            ->withCount(['rsvps', 'guestbookEntries'])
            ->latest()
            ->get();

        $eventIds = $events->pluck('id');

        $totalHeadcount = (int) Rsvp::whereIn('event_id', $eventIds)
            ->where('attendance_status', 'attending')
            ->sum('total_headcount');

        $totalConfirmedRsvps = Rsvp::whereIn('event_id', $eventIds)
            ->where('attendance_status', 'attending')
            ->count();

        $totalViews = $events->sum('view_count');

        $recentRsvps = Rsvp::whereIn('event_id', $eventIds)
            ->with('event')
            ->latest()
            ->take(5)
            ->get();

        return view('dashboard', [
            'user' => $user,
            'events' => $events,
            'stats' => [
                'total_events' => $events->count(),
                'published_events' => $events->where('status', 'published')->count(),
                'draft_events' => $events->where('status', 'draft')->count(),
                'total_headcount' => $totalHeadcount,
                'total_confirmed_rsvps' => $totalConfirmedRsvps,
                'total_views' => $totalViews,
            ],
            'recentRsvps' => $recentRsvps,
        ]);
    }
}
