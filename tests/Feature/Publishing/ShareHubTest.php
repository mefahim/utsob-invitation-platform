<?php

namespace Tests\Feature\Publishing;

use App\Models\Category;
use App\Models\Event;
use App\Models\Template;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ShareHubTest extends TestCase
{
    use RefreshDatabase;

    protected User $creator;
    protected User $otherUser;
    protected Template $template;
    protected Event $event;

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
        ]);

        $this->event = Event::create([
            'user_id' => $this->creator->id,
            'template_id' => $this->template->id,
            'slug' => 'share-hub-celebration',
            'title' => 'Tahmid & Anika Wedding',
            'primary_date' => now()->addDays(30),
            'status' => 'published',
            'published_at' => now(),
            'og_image_url' => 'http://localhost/storage/media/og/share-hub-celebration.jpg',
            'payload_data' => [
                'theme' => ['colors' => ['primary' => '#4A1521']],
                'sections' => [
                    [
                        'type' => 'hero_header',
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

    public function test_share_data_returns_complete_sharing_payload(): void
    {
        $response = $this->actingAs($this->creator)
            ->getJson(route('studio.share-data', $this->event->slug));

        $response->assertOk()
            ->assertJson([
                'success' => true,
                'slug' => 'share-hub-celebration',
                'title' => 'Tahmid & Anika Wedding',
                'status' => 'published',
            ])
            ->assertJsonStructure([
                'public_url',
                'whatsapp_url',
                'share_text',
                'qr_data_uri',
                'og_image_url',
            ]);

        $data = $response->json();

        // Verify WhatsApp URL
        $this->assertStringStartsWith('https://api.whatsapp.com/send?text=', $data['whatsapp_url']);
        $this->assertStringContainsString(rawurlencode('Tahmid & Anika Wedding'), $data['whatsapp_url']);
        $this->assertStringContainsString(rawurlencode(url('/e/' . $this->event->slug)), $data['whatsapp_url']);

        // Verify QR Code Data URI
        $this->assertStringStartsWith('data:image/svg+xml;base64,', $data['qr_data_uri']);
    }

    public function test_unauthorized_user_cannot_fetch_share_data_for_draft(): void
    {
        $draftEvent = Event::create([
            'user_id' => $this->creator->id,
            'template_id' => $this->template->id,
            'slug' => 'private-draft-event',
            'title' => 'Private Draft',
            'status' => 'draft',
            'payload_data' => [],
        ]);

        $response = $this->actingAs($this->otherUser)
            ->getJson(route('studio.share-data', $draftEvent->slug));

        $response->assertForbidden();
    }
}
