<?php

namespace Tests\Feature\Publishing;

use App\Models\Category;
use App\Models\Event;
use App\Models\Template;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class EventPublishingTest extends TestCase
{
    use RefreshDatabase;

    protected User $creator;
    protected User $otherUser;
    protected User $admin;
    protected Template $template;
    protected Event $event;

    protected function setUp(): void
    {
        parent::setUp();
        Storage::fake('public');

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

        $this->event = Event::create([
            'user_id' => $this->creator->id,
            'template_id' => $this->template->id,
            'slug' => 'tahmid-anika-wedding',
            'title' => 'Tahmid & Anika Wedding',
            'primary_date' => now()->addDays(45),
            'status' => 'draft',
            'payload_data' => [
                'theme' => [
                    'colors' => [
                        'primary' => '#4A1521',
                        'accent' => '#D4AF37',
                    ],
                ],
                'sections' => [
                    [
                        'type' => 'hero_header',
                        'order' => 2,
                        'enabled' => true,
                        'content' => [
                            'title' => 'Tahmid & Anika Wedding',
                            'title_bn' => 'তাহমিদ ও অনিকার শুভ বিবাহ',
                            'honorees' => 'Tahmid & Anika',
                            'date' => 'Friday, December 18, 2026',
                            'venue' => 'Grand Ballroom, Dhaka',
                        ],
                    ],
                ],
            ],
        ]);
    }

    public function test_creator_can_publish_draft_event(): void
    {
        $response = $this->actingAs($this->creator)
            ->postJson(route('studio.publish', $this->event->slug));

        $response->assertOk()
            ->assertJson([
                'success' => true,
                'status' => 'published',
                'slug' => 'tahmid-anika-wedding',
            ])
            ->assertJsonStructure([
                'public_url',
                'og_image_url',
                'published_at',
            ]);

        $this->event->refresh();
        $this->assertEquals('published', $this->event->status);
        $this->assertNotNull($this->event->published_at);
        $this->assertNotNull($this->event->expires_at);
        $this->assertNotNull($this->event->og_image_url);
    }

    public function test_publish_is_fast_under_one_second_with_zero_payment(): void
    {
        $start = microtime(true);

        $response = $this->actingAs($this->creator)
            ->postJson(route('studio.publish', $this->event->slug));

        $duration = (microtime(true) - $start) * 1000;

        $response->assertOk();
        $this->assertLessThan(1000, $duration, 'Publishing SLA must be under 1000ms.');
    }

    public function test_unauthorized_user_cannot_publish_others_event(): void
    {
        $response = $this->actingAs($this->otherUser)
            ->postJson(route('studio.publish', $this->event->slug));

        $response->assertForbidden();

        $this->event->refresh();
        $this->assertEquals('draft', $this->event->status);
    }

    public function test_admin_can_publish_any_event(): void
    {
        $response = $this->actingAs($this->admin)
            ->postJson(route('studio.publish', $this->event->slug));

        $response->assertOk();

        $this->event->refresh();
        $this->assertEquals('published', $this->event->status);
    }

    public function test_creator_can_unpublish_event_back_to_draft(): void
    {
        // First publish
        $this->event->update(['status' => 'published', 'published_at' => now()]);

        $response = $this->actingAs($this->creator)
            ->postJson(route('studio.unpublish', $this->event->slug));

        $response->assertOk()
            ->assertJson([
                'success' => true,
                'status' => 'draft',
            ]);

        $this->event->refresh();
        $this->assertEquals('draft', $this->event->status);
    }

    public function test_unauthenticated_request_cannot_publish(): void
    {
        $response = $this->postJson(route('studio.publish', $this->event->slug));

        $response->assertUnauthorized();
    }
}
