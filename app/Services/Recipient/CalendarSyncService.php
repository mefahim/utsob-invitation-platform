<?php

namespace App\Services\Recipient;

use App\Models\Event;
use Carbon\Carbon;
use Illuminate\Support\Str;

class CalendarSyncService
{
    /**
     * Generate standard iCalendar (.ics) format file contents.
     */
    public function generateIcs(Event $event): string
    {
        $startDate = $event->primary_date ?: now()->addDays(30);
        $endDate = $startDate->copy()->addHours(4);

        $dtStart = $startDate->setTimezone('UTC')->format('Ymd\THis\Z');
        $dtEnd = $endDate->setTimezone('UTC')->format('Ymd\THis\Z');
        $dtStamp = now()->setTimezone('UTC')->format('Ymd\THis\Z');

        $heroContent = $this->getHeroContent($event);
        $venue = $heroContent['venue'] ?? 'Celebration Venue';
        $summary = $this->escapeIcsText($event->title);
        $description = $this->escapeIcsText("You are cordially invited to celebrate with us. View complete invitation details: " . url("/e/{$event->slug}"));
        $location = $this->escapeIcsText($venue);
        $url = url("/e/{$event->slug}");
        $uid = "utsob-{$event->slug}-" . $startDate->timestamp . "@utsob.me";

        return "BEGIN:VCALENDAR\r\n" .
            "VERSION:2.0\r\n" .
            "PRODID:-//UTSOB//Digital Celebration Studio//EN\r\n" .
            "CALSCALE:GREGORIAN\r\n" .
            "METHOD:PUBLISH\r\n" .
            "BEGIN:VEVENT\r\n" .
            "UID:{$uid}\r\n" .
            "DTSTAMP:{$dtStamp}\r\n" .
            "DTSTART:{$dtStart}\r\n" .
            "DTEND:{$dtEnd}\r\n" .
            "SUMMARY:{$summary}\r\n" .
            "DESCRIPTION:{$description}\r\n" .
            "LOCATION:{$location}\r\n" .
            "URL:{$url}\r\n" .
            "STATUS:CONFIRMED\r\n" .
            "END:VEVENT\r\n" .
            "END:VCALENDAR\r\n";
    }

    /**
     * Generate a Google Calendar web invitation URL.
     */
    public function generateGoogleCalendarUrl(Event $event): string
    {
        $startDate = $event->primary_date ?: now()->addDays(30);
        $endDate = $startDate->copy()->addHours(4);

        $dates = $startDate->setTimezone('UTC')->format('Ymd\THis\Z') . '/' . $endDate->setTimezone('UTC')->format('Ymd\THis\Z');

        $heroContent = $this->getHeroContent($event);
        $venue = $heroContent['venue'] ?? '';
        $publicUrl = url("/e/{$event->slug}");
        $details = "You are cordially invited to celebrate: {$event->title}.\n\nView details & RSVP: {$publicUrl}";

        $params = [
            'action' => 'TEMPLATE',
            'text' => $event->title,
            'dates' => $dates,
            'details' => $details,
            'location' => $venue,
        ];

        return 'https://calendar.google.com/calendar/render?' . http_build_query($params);
    }

    protected function escapeIcsText(string $text): string
    {
        $text = str_replace('\\', '\\\\', $text);
        $text = str_replace(',', '\,', $text);
        $text = str_replace(';', '\;', $text);
        $text = str_replace("\n", '\n', $text);
        $text = str_replace("\r", '', $text);

        return $text;
    }

    protected function getHeroContent(Event $event): array
    {
        foreach ($event->payload_data['sections'] ?? [] as $section) {
            if (($section['type'] ?? '') === 'hero_header') {
                return $section['content'] ?? [];
            }
        }

        return [];
    }
}
