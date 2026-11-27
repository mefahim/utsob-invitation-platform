<?php

namespace Tests\Feature\Recipient;

use App\Models\Category;
use App\Models\Event;
use App\Models\Template;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class CalendarSyncTest extends TestCase
{
    use RefreshDatabase;

    protected Event $event;

    protected function setUp(): void
    {
        parent::setUp();

        $creator = User::factory()->create([
            'role' => 'creator',
            'approval_status' => 'approved',
        ]);

        $category = Category::create([
            'slug' => 'weddings',
            'name_en' => 'Weddings',
            'name_bn' => 'বিয়ে',
            'display_order' => 1,
            'is_active' => true,
        ]);

        $template = Template::create([
            'category_id' => $category->id,
            'slug' => 'royal-heritage-wedding',
            'name' => 'Royal Heritage Wedding',
            'is_active' => true,
        ]);

        $this->event = Event::create([
            'user_id' => $creator->id,
            'template_id' => $template->id,
            'slug' => 'calendar-sync-event',
            'title' => 'Anika & Tahmid Gala Wedding',
            'primary_date' => now()->addDays(20),
            'status' => 'published',
            'published_at' => now(),
            'payload_data' => [
                'sections' => [
                    [
                        'type' => 'hero_header',
                        'content' => [
                            'venue' => 'Grand Ballroom, InterContinental Dhaka',
                        ],
                    ],
                ],
            ],
        ]);
    }

    public function test_guest_can_download_ics_calendar_file(): void
    {
        $response = $this->get(route('events.calendar.ics', $this->event->slug));

        $response->assertOk()
            ->assertHeader('Content-Type', 'text/calendar; charset=utf-8')
            ->assertHeader('Content-Disposition', 'attachment; filename="celebration-calendar-sync-event.ics"');

        $content = $response->getContent();
        $this->assertStringContainsString('BEGIN:VCALENDAR', $content);
        $this->assertStringContainsString('BEGIN:VEVENT', $content);
        $this->assertStringContainsString('SUMMARY:Anika & Tahmid Gala Wedding', $content);
        $this->assertStringContainsString('LOCATION:Grand Ballroom\, InterContinental Dhaka', $content);
        $this->assertStringContainsString('STATUS:CONFIRMED', $content);
        $this->assertStringContainsString('END:VCALENDAR', $content);
    }

    public function test_guest_is_redirected_to_google_calendar_creator(): void
    {
        $response = $this->get(route('events.calendar.google', $this->event->slug));

        $response->assertRedirect();
        $targetUrl = $response->headers->get('Location');

        $this->assertStringStartsWith('https://calendar.google.com/calendar/render?', $targetUrl);
        $this->assertStringContainsString('action=TEMPLATE', $targetUrl);
        $this->assertStringContainsString(urlencode('Anika & Tahmid Gala Wedding'), $targetUrl);
        $this->assertStringContainsString(urlencode('Grand Ballroom, InterContinental Dhaka'), $targetUrl);
    }
}
