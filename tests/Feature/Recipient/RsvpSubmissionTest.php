<?php

namespace Tests\Feature\Recipient;

use App\Models\Category;
use App\Models\Event;
use App\Models\GuestbookEntry;
use App\Models\Rsvp;
use App\Models\Template;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class RsvpSubmissionTest extends TestCase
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
            'slug' => 'farhan-sadaf-wedding',
            'title' => 'Farhan & Sadaf Wedding',
            'primary_date' => now()->addDays(30),
            'status' => 'published',
            'published_at' => now(),
            'payload_data' => [
                'theme' => ['colors' => ['primary' => '#4A1521']],
                'sections' => [],
            ],
        ]);
    }

    public function test_guest_can_submit_rsvp_attending_with_headcount(): void
    {
        $response = $this->postJson(route('events.rsvp', $this->event->slug), [
            'guest_name' => 'Tanvir Ahmed',
            'attendance_status' => 'attending',
            'total_headcount' => 3,
            'guest_phone' => '01712345678',
            'guest_email' => 'tanvir@example.com',
            'dietary_notes' => 'No beef',
        ]);

        $response->assertOk()
            ->assertJson([
                'success' => true,
                'is_update' => false,
                'attendance_status' => 'attending',
                'total_headcount' => 3,
            ]);

        $this->assertDatabaseHas('rsvps', [
            'event_id' => $this->event->id,
            'guest_name' => 'Tanvir Ahmed',
            'normalized_phone' => '+8801712345678',
            'normalized_email' => 'tanvir@example.com',
            'attendance_status' => 'attending',
            'total_headcount' => 3,
        ]);
    }

    public function test_guest_can_submit_rsvp_declined_with_zero_headcount(): void
    {
        $response = $this->postJson(route('events.rsvp', $this->event->slug), [
            'guest_name' => 'Rahim Chowdhury',
            'attendance_status' => 'declined',
            'guest_phone' => '+8801819999999',
        ]);

        $response->assertOk()
            ->assertJson([
                'success' => true,
                'attendance_status' => 'declined',
                'total_headcount' => 0,
            ]);

        $this->assertDatabaseHas('rsvps', [
            'event_id' => $this->event->id,
            'guest_name' => 'Rahim Chowdhury',
            'attendance_status' => 'declined',
            'total_headcount' => 0,
        ]);
    }

    public function test_phone_is_normalized_to_e164_format(): void
    {
        $this->postJson(route('events.rsvp', $this->event->slug), [
            'guest_name' => 'Local Number Guest',
            'attendance_status' => 'attending',
            'total_headcount' => 2,
            'guest_phone' => '01912-345 678',
        ])->assertOk();

        $this->assertDatabaseHas('rsvps', [
            'event_id' => $this->event->id,
            'normalized_phone' => '+8801912345678',
        ]);
    }

    public function test_requires_either_phone_or_email(): void
    {
        $response = $this->postJson(route('events.rsvp', $this->event->slug), [
            'guest_name' => 'Incomplete Guest',
            'attendance_status' => 'attending',
            'total_headcount' => 1,
        ]);

        $response->assertStatus(422)
            ->assertJsonValidationErrors(['guest_phone', 'guest_email']);
    }

    public function test_submitting_duplicate_phone_updates_existing_rsvp_without_inflating_headcount(): void
    {
        // First submission
        $this->postJson(route('events.rsvp', $this->event->slug), [
            'guest_name' => 'Sabbir Rahman',
            'attendance_status' => 'attending',
            'total_headcount' => 2,
            'guest_phone' => '01811223344',
        ])->assertOk();

        $this->assertEquals(1, Rsvp::where('event_id', $this->event->id)->count());
        $this->assertEquals(2, Rsvp::where('event_id', $this->event->id)->first()->total_headcount);

        // Second submission with updated headcount
        $response = $this->postJson(route('events.rsvp', $this->event->slug), [
            'guest_name' => 'Sabbir Rahman & Family',
            'attendance_status' => 'attending',
            'total_headcount' => 4,
            'guest_phone' => '+8801811223344',
        ]);

        $response->assertOk()
            ->assertJson([
                'success' => true,
                'is_update' => true,
                'total_headcount' => 4,
            ]);

        // Still only 1 record exists!
        $this->assertEquals(1, Rsvp::where('event_id', $this->event->id)->count());
        $this->assertEquals(4, Rsvp::where('event_id', $this->event->id)->first()->total_headcount);
        $this->assertEquals('Sabbir Rahman & Family', Rsvp::where('event_id', $this->event->id)->first()->guest_name);
    }

    public function test_rsvp_with_guest_wish_creates_guestbook_entry(): void
    {
        $this->postJson(route('events.rsvp', $this->event->slug), [
            'guest_name' => 'Uncle Mahfuz',
            'attendance_status' => 'attending',
            'total_headcount' => 2,
            'guest_email' => 'mahfuz@example.com',
            'guest_wish' => 'May your marriage be blessed with endless happiness!',
        ])->assertOk();

        $this->assertDatabaseHas('guestbook_entries', [
            'event_id' => $this->event->id,
            'author_name' => 'Uncle Mahfuz',
            'message' => 'May your marriage be blessed with endless happiness!',
            'status' => 'approved',
        ]);
    }

    public function test_bot_honeypot_rejects_spam_submissions(): void
    {
        $response = $this->postJson(route('events.rsvp', $this->event->slug), [
            'guest_name' => 'Spam Bot',
            'attendance_status' => 'attending',
            'guest_phone' => '01700000000',
            'hp_guest_val' => 'bot-filled-honeypot',
        ]);

        $response->assertStatus(422);
        $this->assertEquals(0, Rsvp::count());
    }
}
