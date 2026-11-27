<?php

namespace App\Http\Controllers\Recipient;

use App\Http\Controllers\Controller;
use App\Models\Event;
use App\Services\Recipient\CalendarSyncService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;

class CalendarController extends Controller
{
    public function __construct(
        protected CalendarSyncService $calendarService
    ) {}

    /**
     * Download .ics iCalendar file.
     */
    public function ics(Request $request, string $slug): Response
    {
        $event = Event::where('slug', $slug)->firstOrFail();

        $icsContent = $this->calendarService->generateIcs($event);

        return response($icsContent, 200, [
            'Content-Type' => 'text/calendar; charset=utf-8',
            'Content-Disposition' => "attachment; filename=\"celebration-{$event->slug}.ics\"",
            'Cache-Control' => 'no-cache, no-store, must-revalidate',
        ]);
    }

    /**
     * Redirect to Google Calendar Web Event creator.
     */
    public function google(Request $request, string $slug): RedirectResponse
    {
        $event = Event::where('slug', $slug)->firstOrFail();

        $url = $this->calendarService->generateGoogleCalendarUrl($event);

        return redirect()->away($url);
    }
}
