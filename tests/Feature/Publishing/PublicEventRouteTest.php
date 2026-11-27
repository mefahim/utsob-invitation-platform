<?php

namespace Tests\Feature\Publishing;

use App\Models\Category;
use App\Models\Event;
use App\Models\Template;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class PublicEventRouteTest extends TestCase
{
    use RefreshDatabase;

    protected User $creator;
    protected User $otherUser;
    protected User $admin;
    protected Template $template;
    protected Event $publishedEvent;
    protected Event $draftEvent;

    protected function setUp(): void
    {
        parent::setUp();

        $this->creator = User::factory()->create([
            'role' => 'creator',
            'approval_status' => 'approved',
        ]);

        $this->otherUser = User::factory()->create([
            'role' => 'creator',
            'approval_status' => 'approved',
        ]);

        $this->admin = User::factory()->create([
            'role' => 'admin',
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
            'slug' => 'royal-heritage-wedding',
            'name' => 'Royal Heritage Wedding',
            'is_active' => true,
            'default_theme' => [
                'colors' => [
                    'primary' => '#4A1521',
                    'accent' => '#D4AF37',
                    'background' => '#FFFDF9',
                ],
            ],
        ]);

        $this->publishedEvent = Event::create([
            'user_id' => $this->creator->id,
            'template_id' => $this->template->id,
            'slug' => 'farhan-sadaf-celebration',
            'title' => 'Farhan & Sadaf Celebration',
            'primary_date' => now()->addDays(30),
            'status' => 'published',
            'published_at' => now(),
            'og_image_url' => 'http://localhost/storage/media/og/farhan-sadaf-celebration.jpg',
            'view_count' => 5,
            'payload_data' => [
                'theme' => [
                    'colors' => ['primary' => '#4A1521', 'accent' => '#D4AF37'],
                ],
                'sections' => [
                    [
                        'type' => 'hero_header',
                        'order' => 1,
                        'enabled' => true,
                        'content' => [
                            'title' => 'Farhan & Sadaf Celebration',
                            'title_bn' => 'ফারহান ও সাদাফের উৎসব',
                            'honorees' => 'Farhan & Sadaf',
                            'date' => 'Saturday, November 28, 2026',
                            'venue' => 'Dhaka Club, Dhaka',
                            'quote' => 'Together with our families, we invite you to share our joy.',
                        ],
                    ],
                ],
            ],
        ]);

        $this->draftEvent = Event::create([
            'user_id' => $this->creator->id,
            'template_id' => $this->template->id,
            'slug' => 'secret-surprise-party',
            'title' => 'Secret Surprise Party',
            'status' => 'draft',
            'payload_data' => [
                'theme' => ['colors' => ['primary' => '#123456']],
                'sections' => [],
            ],
        ]);
    }

    public function test_guest_can_access_published_event_without_authentication(): void
    {
        $response = $this->get(route('events.public', $this->publishedEvent->slug));

        $response->assertOk()
            ->assertSee('Farhan &amp; Sadaf Celebration', false)
            ->assertSee('Dhaka Club, Dhaka')
            ->assertSee('উ');
    }

    public function test_published_event_contains_opengraph_and_twitter_meta_tags(): void
    {
        $response = $this->get(route('events.public', $this->publishedEvent->slug));

        $response->assertOk()
            ->assertSee('<meta property="og:type" content="website">', false)
            ->assertSee('<meta property="og:title" content="Farhan &amp; Sadaf Celebration">', false)
            ->assertSee('<meta property="og:image" content="http://localhost/storage/media/og/farhan-sadaf-celebration.jpg">', false)
            ->assertSee('<meta name="twitter:card" content="summary_large_image">', false)
            ->assertSee('<meta name="twitter:title" content="Farhan &amp; Sadaf Celebration">', false);
    }

    public function test_published_event_increments_view_count_on_each_visit(): void
    {
        $initialViews = $this->publishedEvent->view_count;

        $this->get(route('events.public', $this->publishedEvent->slug));
        $this->get(route('events.public', $this->publishedEvent->slug));

        $this->publishedEvent->refresh();
        $this->assertEquals($initialViews + 2, $this->publishedEvent->view_count);
    }

    public function test_unauthenticated_guest_gets_404_for_draft_event(): void
    {
        $response = $this->get(route('events.public', $this->draftEvent->slug));

        $response->assertNotFound();
    }

    public function test_unrelated_user_gets_404_for_draft_event(): void
    {
        $response = $this->actingAs($this->otherUser)
            ->get(route('events.public', $this->draftEvent->slug));

        $response->assertNotFound();
    }

    public function test_event_owner_can_preview_draft_event_with_preview_banner(): void
    {
        $response = $this->actingAs($this->creator)
            ->get(route('events.public', $this->draftEvent->slug));

        $response->assertOk()
            ->assertSee('Draft Preview Mode');
    }

    public function test_admin_can_preview_draft_event_with_preview_banner(): void
    {
        $response = $this->actingAs($this->admin)
            ->get(route('events.public', $this->draftEvent->slug));

        $response->assertOk()
            ->assertSee('Draft Preview Mode');
    }

    public function test_reserved_slugs_return_404(): void
    {
        $this->get('/e/admin')->assertNotFound();
        $this->get('/e/login')->assertNotFound();
        $this->get('/e/api')->assertNotFound();
        $this->get('/e/studio')->assertNotFound();
    }

    public function test_nonexistent_slug_returns_404(): void
    {
        $response = $this->get('/e/non-existent-celebration-slug-999');

        $response->assertNotFound();
    }
}
