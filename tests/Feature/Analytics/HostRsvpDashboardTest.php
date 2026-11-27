<?php

namespace Tests\Feature\Analytics;

use App\Models\Category;
use App\Models\Event;
use App\Models\GuestbookEntry;
use App\Models\Rsvp;
use App\Models\Template;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class HostRsvpDashboardTest extends TestCase
{
    use RefreshDatabase;

    protected User $creator;
    protected User $otherCreator;
    protected User $admin;
    protected Event $event;

    protected function setUp(): void
    {
        parent::setUp();

        $this->creator = User::factory()->create([
            'role' => 'creator',
            'approval_status' => 'approved',
        ]);

        $this->otherCreator = User::factory()->create([
            'role' => 'creator',
            'approval_status' => 'approved',
        ]);

        $this->admin = User::factory()->create([
            'role' => 'admin',
            'approval_status' => 'approved',
            'totp_secret' => 'TESTSECRET123456',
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
            'user_id' => $this->creator->id,
            'template_id' => $template->id,
            'slug' => 'anika-rahim-biye',
            'title' => 'Anika & Rahim Biye',
            'primary_date' => now()->addDays(20),
            'status' => 'published',
            'published_at' => now(),
            'payload_data' => ['sections' => []],
        ]);
    }

    public function test_host_can_view_rsvp_roster_with_accurate_headcount_stats(): void
    {
        // Add 2 attending RSVPs (headcount: 3 + 2 = 5)
        Rsvp::create([
            'event_id' => $this->event->id,
            'guest_name' => 'Kamal Hossain',
            'attendance_status' => 'attending',
            'total_headcount' => 3,
            'guest_phone' => '01711111111',
            'dietary_notes' => 'Vegetarian',
        ]);

        Rsvp::create([
            'event_id' => $this->event->id,
            'guest_name' => 'Nasreen Sultana',
            'attendance_status' => 'attending',
            'total_headcount' => 2,
            'guest_phone' => '01722222222',
        ]);

        // Add 1 declined RSVP
        Rsvp::create([
            'event_id' => $this->event->id,
            'guest_name' => 'Tariq Islam',
            'attendance_status' => 'declined',
            'total_headcount' => 1,
            'guest_phone' => '01733333333',
        ]);

        // Add 1 guestbook wish
        GuestbookEntry::create([
            'event_id' => $this->event->id,
            'author_name' => 'Farhana',
            'message' => 'Shubho Bibaho!',
            'status' => 'approved',
        ]);

        $response = $this->actingAs($this->creator)->get(route('studio.rsvps.index', $this->event->slug));

        $response->assertOk();
        $response->assertViewIs('studio.rsvps.index');
        $response->assertSee('Anika &amp; Rahim Biye', false);
        $response->assertSee('Kamal Hossain');
        $response->assertSee('Nasreen Sultana');
        $response->assertSee('Tariq Islam');
        $response->assertSee('Vegetarian');

        // Check stats in view data
        $stats = $response->viewData('stats');
        $this->assertEquals(3, $stats['total_responses']);
        $this->assertEquals(2, $stats['confirmed_rsvps']);
        $this->assertEquals(1, $stats['declined_rsvps']);
        $this->assertEquals(5, $stats['total_headcount']);
        $this->assertEquals(1, $stats['guestbook_wishes']);
    }

    public function test_non_owner_creator_is_forbidden_from_viewing_rsvps(): void
    {
        $response = $this->actingAs($this->otherCreator)->get(route('studio.rsvps.index', $this->event->slug));
        $response->assertForbidden();
    }

    public function test_admin_can_view_rsvp_roster(): void
    {
        $response = $this->actingAs($this->admin)->get(route('studio.rsvps.index', $this->event->slug));
        $response->assertOk();
    }

    public function test_host_can_filter_rsvps_by_attendance_status(): void
    {
        Rsvp::create([
            'event_id' => $this->event->id,
            'guest_name' => 'Attending Guest',
            'attendance_status' => 'attending',
            'total_headcount' => 2,
        ]);

        Rsvp::create([
            'event_id' => $this->event->id,
            'guest_name' => 'Declined Guest',
            'attendance_status' => 'declined',
            'total_headcount' => 1,
        ]);

        // Filter attending only
        $attendingResponse = $this->actingAs($this->creator)->get(route('studio.rsvps.index', [
            'event' => $this->event->slug,
            'status' => 'attending',
        ]));
        $attendingResponse->assertOk();
        $attendingResponse->assertSee('Attending Guest');
        $attendingResponse->assertDontSee('Declined Guest');

        // Filter declined only
        $declinedResponse = $this->actingAs($this->creator)->get(route('studio.rsvps.index', [
            'event' => $this->event->slug,
            'status' => 'declined',
        ]));
        $declinedResponse->assertOk();
        $declinedResponse->assertSee('Declined Guest');
        $declinedResponse->assertDontSee('Attending Guest');
    }

    public function test_host_can_search_rsvps(): void
    {
        Rsvp::create([
            'event_id' => $this->event->id,
            'guest_name' => 'Mahmudul Hasan',
            'guest_phone' => '01899999999',
            'attendance_status' => 'attending',
            'total_headcount' => 1,
            'dietary_notes' => 'Gluten-free please',
        ]);

        Rsvp::create([
            'event_id' => $this->event->id,
            'guest_name' => 'Sadia Chowdhury',
            'guest_phone' => '01788888888',
            'attendance_status' => 'attending',
            'total_headcount' => 2,
        ]);

        $searchResponse = $this->actingAs($this->creator)->get(route('studio.rsvps.index', [
            'event' => $this->event->slug,
            'q' => 'Mahmudul',
        ]));

        $searchResponse->assertOk();
        $searchResponse->assertSee('Mahmudul Hasan');
        $searchResponse->assertDontSee('Sadia Chowdhury');

        // Search by dietary notes
        $dietarySearch = $this->actingAs($this->creator)->get(route('studio.rsvps.index', [
            'event' => $this->event->slug,
            'q' => 'Gluten-free',
        ]));
        $dietarySearch->assertOk();
        $dietarySearch->assertSee('Mahmudul Hasan');
        $dietarySearch->assertDontSee('Sadia Chowdhury');
    }
}
