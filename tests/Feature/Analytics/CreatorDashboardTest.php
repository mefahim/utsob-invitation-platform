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

class CreatorDashboardTest extends TestCase
{
    use RefreshDatabase;

    protected User $creator;
    protected Category $category;
    protected Template $template;

    protected function setUp(): void
    {
        parent::setUp();

        $this->creator = User::factory()->create([
            'name' => 'Farhana Kabir',
            'role' => 'creator',
            'approval_status' => 'approved',
        ]);

        $this->category = Category::create([
            'slug' => 'weddings',
            'name_en' => 'Weddings',
            'name_bn' => 'বিয়ে',
            'display_order' => 1,
            'is_active' => true,
        ]);

        $this->template = Template::create([
            'category_id' => $this->category->id,
            'slug' => 'royal-heritage',
            'name' => 'Royal Heritage',
            'is_active' => true,
        ]);
    }

    public function test_creator_can_view_dashboard_with_aggregated_metrics(): void
    {
        // 1 published event with 25 views
        $publishedEvent = Event::create([
            'user_id' => $this->creator->id,
            'template_id' => $this->template->id,
            'slug' => 'farhana-akash-biye',
            'title' => 'Farhana & Akash Biye',
            'status' => 'published',
            'published_at' => now(),
            'view_count' => 25,
            'payload_data' => ['sections' => []],
        ]);

        // 1 draft event with 5 views
        $draftEvent = Event::create([
            'user_id' => $this->creator->id,
            'template_id' => $this->template->id,
            'slug' => 'farhana-holud',
            'title' => 'Farhana Gaye Holud',
            'status' => 'draft',
            'view_count' => 5,
            'payload_data' => ['sections' => []],
        ]);

        // RSVPs on the published event
        Rsvp::create([
            'event_id' => $publishedEvent->id,
            'guest_name' => 'Tariq Anam',
            'attendance_status' => 'attending',
            'total_headcount' => 4,
        ]);

        Rsvp::create([
            'event_id' => $publishedEvent->id,
            'guest_name' => 'Rehana Maryam',
            'attendance_status' => 'attending',
            'total_headcount' => 2,
        ]);

        Rsvp::create([
            'event_id' => $publishedEvent->id,
            'guest_name' => 'Shakil Ahmed',
            'attendance_status' => 'declined',
            'total_headcount' => 1,
        ]);

        $response = $this->actingAs($this->creator)->get(route('dashboard'));

        $response->assertOk();
        $response->assertViewIs('dashboard');
        $response->assertSee('Welcome back, Farhana Kabir!');
        $response->assertSee('Farhana &amp; Akash Biye', false);
        $response->assertSee('Farhana Gaye Holud');
        $response->assertSee('Published');
        $response->assertSee('Draft');

        $stats = $response->viewData('stats');
        $this->assertEquals(2, $stats['total_events']);
        $this->assertEquals(1, $stats['published_events']);
        $this->assertEquals(1, $stats['draft_events']);
        $this->assertEquals(6, $stats['total_headcount']); // 4 + 2
        $this->assertEquals(2, $stats['total_confirmed_rsvps']);
        $this->assertEquals(30, $stats['total_views']); // 25 + 5
    }

    public function test_creator_can_see_recent_rsvp_activity_feed(): void
    {
        $event = Event::create([
            'user_id' => $this->creator->id,
            'template_id' => $this->template->id,
            'slug' => 'celebration-one',
            'title' => 'Celebration One',
            'status' => 'published',
            'published_at' => now(),
            'payload_data' => ['sections' => []],
        ]);

        Rsvp::create([
            'event_id' => $event->id,
            'guest_name' => 'Zubair Hossain',
            'attendance_status' => 'attending',
            'total_headcount' => 3,
            'guest_wish' => 'Congratulations to the couple!',
        ]);

        $response = $this->actingAs($this->creator)->get(route('dashboard'));

        $response->assertOk();
        $response->assertSee('Recent Guest RSVPs');
        $response->assertSee('Zubair Hossain');
        $response->assertSee('Attending (3)');
        $response->assertSee('Congratulations to the couple!');
    }

    public function test_empty_dashboard_renders_welcome_call_to_action(): void
    {
        $response = $this->actingAs($this->creator)->get(route('dashboard'));

        $response->assertOk();
        $response->assertSee('No celebrations created yet');
        $response->assertSee('Browse Templates');
        $response->assertSee('Quick Start Studio');
    }

    public function test_unapproved_user_is_redirected_away_from_dashboard(): void
    {
        $pendingUser = User::factory()->create([
            'role' => 'creator',
            'approval_status' => 'pending',
        ]);

        $response = $this->actingAs($pendingUser)->get(route('dashboard'));
        $response->assertRedirect(route('approval.pending'));
    }
}
