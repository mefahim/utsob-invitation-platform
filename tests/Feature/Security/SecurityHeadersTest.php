<?php

namespace Tests\Feature\Security;

use App\Models\Category;
use App\Models\Event;
use App\Models\Template;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class SecurityHeadersTest extends TestCase
{
    use RefreshDatabase;

    public function test_homepage_delivers_enterprise_security_headers(): void
    {
        $response = $this->get(route('home'));

        $response->assertOk();
        $response->assertHeader('X-Content-Type-Options', 'nosniff');
        $response->assertHeader('X-Frame-Options', 'SAMEORIGIN');
        $response->assertHeader('Referrer-Policy', 'strict-origin-when-cross-origin');
        $response->assertHeader('Permissions-Policy', 'camera=(), microphone=(), geolocation=()');
        $response->assertHeader('X-XSS-Protection', '1; mode=block');

        $csp = $response->headers->get('Content-Security-Policy');
        $this->assertNotNull($csp);
        $this->assertStringContainsString("default-src 'self'", $csp);
        $this->assertStringContainsString("frame-ancestors 'self'", $csp);
    }

    public function test_public_event_microsite_delivers_security_headers(): void
    {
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
            'slug' => 'royal-heritage-security',
            'name' => 'Royal Heritage Security',
            'is_active' => true,
        ]);

        $event = Event::create([
            'user_id' => $creator->id,
            'template_id' => $template->id,
            'slug' => 'security-hardened-event',
            'title' => 'Security Hardened Event',
            'primary_date' => now()->addDays(14),
            'status' => 'published',
            'published_at' => now(),
            'payload_data' => ['sections' => []],
        ]);

        $response = $this->get(route('events.public', $event->slug));

        $response->assertOk();
        $response->assertHeader('X-Content-Type-Options', 'nosniff');
        $response->assertHeader('X-Frame-Options', 'SAMEORIGIN');
        $response->assertHeader('Referrer-Policy', 'strict-origin-when-cross-origin');
        $response->assertHeader('Permissions-Policy', 'camera=(), microphone=(), geolocation=()');
    }

    public function test_studio_preview_frame_permits_same_origin_framing(): void
    {
        $creator = User::factory()->create([
            'role' => 'creator',
            'approval_status' => 'approved',
        ]);

        $category = Category::create([
            'slug' => 'birthdays',
            'name_en' => 'Birthdays',
            'name_bn' => 'জন্মদিন',
            'display_order' => 2,
            'is_active' => true,
        ]);

        $template = Template::create([
            'category_id' => $category->id,
            'slug' => 'birthday-preview',
            'name' => 'Birthday Preview',
            'is_active' => true,
        ]);

        $event = Event::create([
            'user_id' => $creator->id,
            'template_id' => $template->id,
            'slug' => 'frame-preview-event',
            'title' => 'Frame Preview Event',
            'status' => 'draft',
            'payload_data' => ['sections' => []],
        ]);

        $response = $this->actingAs($creator)->get(route('studio.preview-frame', $event->slug));

        $response->assertOk();
        // X-Frame-Options must be SAMEORIGIN so creator studio iframe renders without being blocked
        $this->assertEquals('SAMEORIGIN', $response->headers->get('X-Frame-Options'));
    }
}
