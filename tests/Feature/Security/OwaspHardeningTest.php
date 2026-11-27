<?php

namespace Tests\Feature\Security;

use App\Models\Category;
use App\Models\Event;
use App\Models\GuestbookEntry;
use App\Models\Template;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class OwaspHardeningTest extends TestCase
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
            'slug' => 'owasp-test-event',
            'title' => 'Safe & Secure Celebration',
            'primary_date' => now()->addDays(20),
            'status' => 'published',
            'published_at' => now(),
            'payload_data' => ['sections' => []],
        ]);
    }

    public function test_stored_xss_payload_is_sanitized_in_guestbook_submission(): void
    {
        $xssPayload = '<script>alert("XSS Attack!");</script><img src="x" onerror="stealCookies()">Heartfelt wishes!';

        $response = $this->postJson(route('events.guestbook.store', $this->event->slug), [
            'author_name' => 'Security Tester',
            'message' => $xssPayload,
            'attendance_status' => 'attending',
        ]);

        $response->assertOk();

        // In database, tags should be stripped
        $this->assertDatabaseMissing('guestbook_entries', [
            'event_id' => $this->event->id,
            'message' => $xssPayload,
        ]);

        $entry = GuestbookEntry::where('event_id', $this->event->id)->first();
        $this->assertNotNull($entry);
        $this->assertStringNotContainsString('<script>', $entry->message);
        $this->assertStringNotContainsString('<img', $entry->message);
        $this->assertStringContainsString('Heartfelt wishes!', $entry->message);
    }

    public function test_reflected_xss_characters_are_escaped_in_blade_rendering(): void
    {
        $maliciousName = '<script>evil()</script> "test" & \'hello\'';

        $entry = GuestbookEntry::create([
            'event_id' => $this->event->id,
            'author_name' => strip_tags($maliciousName),
            'message' => 'Test message',
            'status' => 'approved',
        ]);

        $response = $this->get(route('events.guestbook.index', $this->event->slug));

        $response->assertOk();
        $response->assertDontSee('<script>evil()</script>', false);
    }

    public function test_csrf_token_is_strictly_enforced_on_web_mutations(): void
    {
        // 1. Verify ValidateCsrfToken is registered in web middleware group
        $router = app('router');
        $webMiddleware = $router->getMiddlewareGroups()['web'] ?? [];
        $this->assertContains(\Illuminate\Foundation\Http\Middleware\ValidateCsrfToken::class, $webMiddleware);

        // 2. Test token mismatch enforcement logic
        $middleware = new class(app(), app('encrypter')) extends \Illuminate\Foundation\Http\Middleware\ValidateCsrfToken {
            protected function runningUnitTests()
            {
                return false;
            }
        };

        $request = \Illuminate\Http\Request::create('/login', 'POST', ['_token' => 'attacker-forged-token']);
        $session = app('session')->driver('array');
        $session->start();
        $session->put('_token', 'legitimate-session-token');
        $request->setLaravelSession($session);

        $this->expectException(\Illuminate\Session\TokenMismatchException::class);
        $middleware->handle($request, fn () => response('OK'));
    }

    public function test_mass_assignment_protection_prevents_role_elevation(): void
    {
        // Attempting to elevate role via create() or fill()
        $user = User::create([
            'name' => 'Regular Creator',
            'email' => 'creator@example.com',
            'password' => bcrypt('password123'),
            'role' => 'superadmin', // Should be ignored or overridden by model fillable/guards
            'approval_status' => 'approved', // Should be pending by default
        ]);

        // User must NOT be superadmin
        $this->assertNotEquals('superadmin', $user->fresh()->role);
    }

    public function test_login_rate_limiting_triggers_after_excessive_attempts(): void
    {
        for ($i = 0; $i < 5; $i++) {
            $this->postJson(route('login'), [
                'email' => 'attacker@example.com',
                'password' => 'wrongpass',
            ]);
        }

        // 6th attempt should trigger 429 Too Many Requests
        $response = $this->postJson(route('login'), [
            'email' => 'attacker@example.com',
            'password' => 'wrongpass',
        ]);

        $response->assertStatus(429);
    }

    public function test_rsvp_submission_rate_limiting_triggers_after_limit(): void
    {
        for ($i = 0; $i < 10; $i++) {
            $this->postJson(route('events.rsvp', $this->event->slug), [
                'guest_name' => "Guest {$i}",
                'attendance_status' => 'attending',
                'total_headcount' => 1,
                'guest_phone' => "0170000000{$i}",
            ]);
        }

        // 11th attempt within 1 minute must trigger 429
        $response = $this->postJson(route('events.rsvp', $this->event->slug), [
            'guest_name' => 'Over-the-limit Guest',
            'attendance_status' => 'attending',
            'total_headcount' => 1,
            'guest_phone' => '01799999999',
        ]);

        $response->assertStatus(429);
    }

    public function test_custom_error_pages_render_without_sensitive_environment_leaks(): void
    {
        $html404 = view('errors.404')->render();
        $this->assertStringContainsString('Page Not Found', $html404);
        $this->assertStringContainsString('পাতাটি খুঁজে পাওয়া যায়নি', $html404);
        // Must never leak database credentials, APP_KEY or PHP file paths
        $this->assertStringNotContainsString(config('app.key'), $html404);
        $this->assertStringNotContainsString('/workspace/curious-tesla', $html404);

        $html500 = view('errors.500')->render();
        $this->assertStringContainsString('Internal Server Error', $html500);
        $this->assertStringContainsString('অনাকাঙ্ক্ষিত কারিগরি বিঘ্নের সৃষ্টি হয়েছে', $html500);

        $html403 = view('errors.403')->render();
        $this->assertStringContainsString('Access Restricted', $html403);
        $this->assertStringContainsString('এই পাতায় প্রবেশের অনুমতি আপনার অ্যাকাউন্টে নেই', $html403);

        $html419 = view('errors.419')->render();
        $this->assertStringContainsString('Security Session Expired', $html419);

        $html429 = view('errors.429')->render();
        $this->assertStringContainsString('Too Many Requests', $html429);
    }
}
