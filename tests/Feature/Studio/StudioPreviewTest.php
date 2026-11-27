<?php

namespace Tests\Feature\Studio;

use App\Models\Category;
use App\Models\Event;
use App\Models\Template;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class StudioPreviewTest extends TestCase
{
    use RefreshDatabase;

    protected User $creator;
    protected Template $template;
    protected Event $event;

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
            'slug' => 'royal-heritage-wedding',
            'name' => 'Royal Heritage Wedding',
            'is_active' => true,
            'default_theme' => [
                'colors' => [
                    'primary' => '#4A1521',
                    'secondary' => '#D4AF37',
                    'accent' => '#8E2800',
                    'background' => '#FFFDF9',
                    'surface' => '#FFFFFF',
                    'text_main' => '#1A1A24',
                    'text_muted' => '#6B7280',
                ],
            ],
            'manifest_schema' => [
                'id' => 'royal-heritage-wedding',
                'name' => 'Royal Heritage Wedding',
                'version' => '1.0.0',
                'supported_locales' => ['en', 'bn'],
                'supported_slots' => [
                    ['type' => 'envelope_reveal'],
                    ['type' => 'hero_header'],
                ],
            ],
        ]);

        $this->event = Event::create([
            'user_id' => $this->creator->id,
            'template_id' => $this->template->id,
            'slug' => 'tahmid-wedding',
            'title' => 'Tahmid & Anika Wedding',
            'status' => 'draft',
            'payload_data' => [
                'theme' => [
                    'colors' => [
                        'primary' => '#4A1521',
                        'secondary' => '#D4AF37',
                        'background' => '#FFFDF9',
                        'text_main' => '#1A1A24',
                    ],
                ],
                'sections' => [
                    [
                        'type' => 'hero_header',
                        'order' => 1,
                        'enabled' => true,
                        'content' => [
                            'title' => 'Tahmid & Anika Wedding',
                            'honorees' => 'Tahmid & Anika',
                            'date' => 'Friday, Dec 18',
                            'venue' => 'Sena Malancha',
                        ],
                    ],
                ],
            ],
        ]);
    }

    public function test_creator_can_access_preview_frame(): void
    {
        $response = $this->actingAs($this->creator)
            ->get("/studio/{$this->event->slug}/preview-frame");

        $response->assertOk()
            ->assertSee('utsob-theme-scope')
            ->assertSee('--utsob-color-primary: #4A1521;')
            ->assertSee('Tahmid & Anika Wedding')
            ->assertSee('UTSOB_STUDIO_UPDATE'); // postMessage listener script
    }

    public function test_unauthorized_user_cannot_view_draft_preview_frame(): void
    {
        $otherUser = User::factory()->create([
            'role' => 'creator',
            'approval_status' => 'approved',
        ]);

        $response = $this->actingAs($otherUser)
            ->get("/studio/{$this->event->slug}/preview-frame");

        $response->assertForbidden();
    }
}
