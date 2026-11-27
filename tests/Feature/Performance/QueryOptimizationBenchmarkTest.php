<?php

namespace Tests\Feature\Performance;

use App\Models\Category;
use App\Models\Event;
use App\Models\GuestbookEntry;
use App\Models\Rsvp;
use App\Models\Template;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Tests\TestCase;

class QueryOptimizationBenchmarkTest extends TestCase
{
    use RefreshDatabase;

    protected User $creator;
    protected Template $template;

    protected function setUp(): void
    {
        parent::setUp();

        $this->creator = User::factory()->create([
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

        $this->template = Template::create([
            'category_id' => $category->id,
            'slug' => 'royal-heritage-perf',
            'name' => 'Royal Heritage Perf',
            'is_active' => true,
        ]);
    }

    public function test_creator_dashboard_prevents_n_plus_one_query_regressions(): void
    {
        // Seed 5 separate celebrations
        for ($i = 1; $i <= 5; $i++) {
            $event = Event::create([
                'user_id' => $this->creator->id,
                'template_id' => $this->template->id,
                'slug' => "perf-celebration-{$i}",
                'title' => "Celebration {$i}",
                'status' => 'published',
                'published_at' => now(),
                'payload_data' => ['sections' => []],
            ]);

            Rsvp::create([
                'event_id' => $event->id,
                'guest_name' => "Guest {$i}",
                'attendance_status' => 'attending',
                'total_headcount' => 2,
            ]);

            GuestbookEntry::create([
                'event_id' => $event->id,
                'author_name' => "Wellwisher {$i}",
                'message' => 'Blessings!',
                'status' => 'approved',
            ]);
        }

        DB::enableQueryLog();

        $response = $this->actingAs($this->creator)->get(route('dashboard'));

        $response->assertOk();
        $queries = DB::getQueryLog();
        DB::disableQueryLog();

        // With 5 events, queries must be strictly bounded (< 15 queries)
        // rather than 5 * N individual queries
        $this->assertLessThan(15, count($queries), 'Dashboard query count exceeded SLA, possible N+1 query issue.');
    }

    public function test_public_event_page_executes_within_bounded_queries(): void
    {
        $event = Event::create([
            'user_id' => $this->creator->id,
            'template_id' => $this->template->id,
            'slug' => 'grand-reception-perf',
            'title' => 'Grand Reception Perf',
            'status' => 'published',
            'published_at' => now(),
            'payload_data' => ['sections' => []],
        ]);

        DB::enableQueryLog();

        $response = $this->get(route('events.public', $event->slug));

        $response->assertOk();
        $queries = DB::getQueryLog();
        DB::disableQueryLog();

        // Rendering a public event page must take under 10 database queries
        $this->assertLessThan(10, count($queries), 'Public event page queries exceeded 10 query limit.');
    }

    public function test_host_rsvp_analytics_executes_efficiently(): void
    {
        $event = Event::create([
            'user_id' => $this->creator->id,
            'template_id' => $this->template->id,
            'slug' => 'host-rsvp-perf-event',
            'title' => 'Host RSVP Perf Event',
            'status' => 'published',
            'published_at' => now(),
            'payload_data' => ['sections' => []],
        ]);

        // Bulk insert 50 RSVPs
        for ($i = 1; $i <= 50; $i++) {
            Rsvp::create([
                'event_id' => $event->id,
                'guest_name' => "Guest {$i}",
                'attendance_status' => $i % 4 === 0 ? 'declined' : 'attending',
                'total_headcount' => $i % 4 === 0 ? 0 : ($i % 3 + 1),
            ]);
        }

        DB::enableQueryLog();

        $startTime = microtime(true);
        $response = $this->actingAs($this->creator)->get(route('studio.rsvps.index', $event->slug));
        $elapsedMs = (microtime(true) - $startTime) * 1000;

        $response->assertOk();
        $queries = DB::getQueryLog();
        DB::disableQueryLog();

        // Queries must be bounded
        $this->assertLessThan(15, count($queries));
        $stats = $response->viewData('stats');
        $this->assertEquals(50, $stats['total_responses']);
    }
}
