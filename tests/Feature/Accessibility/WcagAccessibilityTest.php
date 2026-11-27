<?php

namespace Tests\Feature\Accessibility;

use App\Models\Category;
use App\Models\Event;
use App\Models\Template;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class WcagAccessibilityTest extends TestCase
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
            'slug' => 'royal-heritage-a11y',
            'name' => 'Royal Heritage A11y',
            'is_active' => true,
        ]);

        $this->event = Event::create([
            'user_id' => $creator->id,
            'template_id' => $template->id,
            'slug' => 'a11y-verified-wedding',
            'title' => 'Accessible Celebration',
            'primary_date' => now()->addDays(30),
            'status' => 'published',
            'published_at' => now(),
            'payload_data' => ['sections' => []],
        ]);
    }

    public function test_homepage_includes_wcag_skip_link_and_semantic_landmarks(): void
    {
        $response = $this->get(route('home'));

        $response->assertOk();
        // Lang attribute on html tag
        $response->assertSee('<html lang="', false);

        // Skip to main content link
        $response->assertSee('href="#main-content"', false);
        $response->assertSee('Skip to main content');

        // Semantic landmarks
        $response->assertSee('role="banner"', false);
        $response->assertSee('role="main"', false);
        $response->assertSee('id="main-content"', false);
        $response->assertSee('role="contentinfo"', false);
        $response->assertSee('aria-label="Main navigation"', false);
    }

    public function test_public_event_microsite_includes_skip_link_and_main_target(): void
    {
        $response = $this->get(route('events.public', $this->event->slug));

        $response->assertOk();
        $response->assertSee('<html lang="', false);
        $response->assertSee('href="#utsobInvitationRoot"', false);
        $response->assertSee('Skip to invitation content');
        $response->assertSee('id="main-content"', false);
        $response->assertSee('role="main"', false);
    }

    public function test_auth_pages_have_accessible_form_labels(): void
    {
        $loginResponse = $this->get(route('login'));
        $loginResponse->assertOk();
        $loginResponse->assertSee('<label', false);
        $loginResponse->assertSee('for="email"', false);
        $loginResponse->assertSee('for="password"', false);

        $registerResponse = $this->get(route('register'));
        $registerResponse->assertOk();
        $registerResponse->assertSee('<label', false);
        $registerResponse->assertSee('for="name"', false);
        $registerResponse->assertSee('for="email"', false);
    }

    public function test_language_switcher_declares_accessible_labels(): void
    {
        $response = $this->get(route('home'));

        $response->assertOk();
        $response->assertSee('role="group"', false);
        $response->assertSee('aria-label="Language switcher"', false);
        $response->assertSee('aria-label="Switch to English"', false);
        $response->assertSee('aria-label="বাংলা ভাষায় পরিবর্তন করুন"', false);
    }
}
