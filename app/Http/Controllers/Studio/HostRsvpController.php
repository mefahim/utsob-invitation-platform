<?php

namespace App\Http\Controllers\Studio;

use App\Http\Controllers\Controller;
use App\Models\Event;
use Illuminate\Foundation\Auth\Access\AuthorizesRequests;
use Illuminate\Http\Request;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\StreamedResponse;

class HostRsvpController extends Controller
{
    use AuthorizesRequests;

    /**
     * Display the creator's RSVP roster, attendance analytics, and dietary summary.
     */
    public function index(Request $request, Event $event): View
    {
        $this->authorize('viewAnalytics', $event);

        $status = $request->query('status', 'all');
        $search = trim((string) $request->query('q'));

        $stats = [
            'total_responses' => $event->rsvps()->count(),
            'confirmed_rsvps' => $event->rsvps()->where('attendance_status', 'attending')->count(),
            'declined_rsvps' => $event->rsvps()->where('attendance_status', 'declined')->count(),
            'total_headcount' => (int) $event->rsvps()->where('attendance_status', 'attending')->sum('total_headcount'),
            'guestbook_wishes' => $event->guestbookEntries()->count(),
        ];

        $rsvps = $event->rsvps()
            ->when($status !== 'all', fn ($query) => $query->where('attendance_status', $status))
            ->when(! empty($search), function ($query) use ($search) {
                $query->where(function ($sub) use ($search) {
                    $sub->where('guest_name', 'like', "%{$search}%")
                        ->orWhere('guest_phone', 'like', "%{$search}%")
                        ->orWhere('guest_email', 'like', "%{$search}%")
                        ->orWhere('dietary_notes', 'like', "%{$search}%");
                });
            })
            ->latest()
            ->paginate(20)
            ->withQueryString();

        return view('studio.rsvps.index', [
            'event' => $event,
            'stats' => $stats,
            'rsvps' => $rsvps,
            'currentStatus' => $status,
            'search' => $search,
        ]);
    }

    /**
     * Stream an exported CSV roster with UTF-8 BOM and formula injection protection (CWE-1236).
     */
    public function exportCsv(Request $request, Event $event): StreamedResponse
    {
        $this->authorize('exportRsvps', $event);

        $filename = "{$event->slug}-rsvps-".now()->format('Y-m-d').'.csv';

        $rsvps = $event->rsvps()->orderBy('created_at')->get();

        $headers = [
            'Content-Type' => 'text/csv; charset=UTF-8',
            'Content-Disposition' => "attachment; filename=\"{$filename}\"",
            'Pragma' => 'no-cache',
            'Cache-Control' => 'must-revalidate, post-check=0, pre-check=0',
            'Expires' => '0',
        ];

        $callback = function () use ($rsvps) {
            $handle = fopen('php://output', 'w');

            // UTF-8 Byte Order Mark (BOM) so Excel renders Bengali & Unicode characters properly
            fputs($handle, "\xEF\xBB\xBF");

            // CSV Column Headers
            fputcsv($handle, [
                'Response ID',
                'Guest Name',
                'Phone',
                'Email',
                'Status',
                'Headcount',
                'Dietary Notes',
                'Guest Wish',
                'Submitted Date (BST)',
            ]);

            foreach ($rsvps as $rsvp) {
                fputcsv($handle, [
                    $rsvp->id,
                    $this->sanitizeForCsv($rsvp->guest_name),
                    $this->sanitizeForCsv($rsvp->guest_phone ?? $rsvp->normalized_phone),
                    $this->sanitizeForCsv($rsvp->guest_email ?? $rsvp->normalized_email),
                    $rsvp->isAttending() ? 'Attending' : 'Declined',
                    $rsvp->isAttending() ? $rsvp->total_headcount : 0,
                    $this->sanitizeForCsv($rsvp->dietary_notes),
                    $this->sanitizeForCsv($rsvp->guest_wish),
                    $rsvp->created_at->timezone('Asia/Dhaka')->format('Y-m-d H:i:s'),
                ]);
            }

            fclose($handle);
        };

        return response()->stream($callback, 200, $headers);
    }

    /**
     * Prevent CSV Formula Injection (CWE-1236).
     * Prepend a single quote if the string begins with =, +, -, @, tab, or carriage return.
     */
    public function sanitizeForCsv(?string $value): string
    {
        if ($value === null || $value === '') {
            return '';
        }

        $firstChar = substr($value, 0, 1);
        if (in_array($firstChar, ['=', '+', '-', '@', "\t", "\r"], true)) {
            return "'".$value;
        }

        return $value;
    }
}
