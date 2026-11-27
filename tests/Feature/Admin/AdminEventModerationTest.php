<?php

namespace Tests\Feature\Admin;

use App\Models\Category;
use App\Models\Event;
use App\Models\Template;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AdminEventModerationTest extends TestCase
{
    use RefreshDatabase;

    protected function createSampleTemplate(): Template
    {
        $category = Category::create([
            'slug' => 'weddings-'.uniqid(),
            'name_en' => 'Weddings',
            'name_bn' => 'বিয়ে',
            'display_order' => 1,
            'is_active' => true,
        ]);

        return Template::create([
            'category_id' => $category->id,
            'slug' => 'tmpl-'.uniqid(),
            'name' => 'Royal Heritage',
            'version' => '1.0.0',
            'manifest_schema' => ['slots' => ['envelope-reveal']],
            'default_theme' => ['primary' => '#4A1521'],
            'is_active' => true,
        ]);
    }

    public function test_admin_can_view_event_moderation_feed_and_search(): void
    {
        $admin = User::factory()->create([
            'role' => 'admin',
            'approval_status' => 'approved',
        ]);

        $creator = User::factory()->create([
            'role' => 'creator',
            'approval_status' => 'approved',
        ]);

        $template = $this->createSampleTemplate();

        $event1 = Event::create([
            'user_id' => $creator->id,
            'template_id' => $template->id,
            'title' => 'Anika Birthday Bash',
            'slug' => 'anika-bash',
            'status' => 'published',
        ]);

        $event2 = Event::create([
            'user_id' => $creator->id,
            'template_id' => $template->id,
            'title' => 'Corporate Gala Night',
            'slug' => 'corporate-gala',
            'status' => 'draft',
        ]);

        $response = $this->actingAs($admin)
            ->withSession(['admin_mfa_verified' => true])
            ->get('/admin/events?q=Anika');

        $response->assertStatus(200);
        $response->assertSee('Anika Birthday Bash');
        $response->assertDontSee('Corporate Gala Night');
    }

    public function test_admin_can_suspend_individual_event_without_affecting_creator(): void
    {
        $admin = User::factory()->create([
            'role' => 'admin',
            'approval_status' => 'approved',
        ]);

        $creator = User::factory()->create([
            'role' => 'creator',
            'approval_status' => 'approved',
        ]);

        $template = $this->createSampleTemplate();

        $event = Event::create([
            'user_id' => $creator->id,
            'template_id' => $template->id,
            'title' => 'Flagged Invitation',
            'slug' => 'flagged-invitation',
            'status' => 'published',
        ]);

        $response = $this->actingAs($admin)
            ->withSession(['admin_mfa_verified' => true])
            ->post("/admin/events/{$event->id}/suspend", [
                'suspension_reason' => 'Copyright infringement on background audio.',
            ]);

        $response->assertRedirect();
        $this->assertTrue($event->fresh()->isSuspended());
        $this->assertTrue($creator->fresh()->isApproved()); // Creator unaffected

        $this->assertDatabaseHas('audit_logs', [
            'action' => 'event.suspended',
            'target_id' => $event->id,
        ]);

        // Verify public route returns polite suspended view
        $publicResponse = $this->get("/e/{$event->slug}");
        $publicResponse->assertStatus(200);
        $publicResponse->assertSee('Invitation Unavailable');
    }

    public function test_admin_can_restore_suspended_event(): void
    {
        $admin = User::factory()->create([
            'role' => 'admin',
            'approval_status' => 'approved',
        ]);

        $creator = User::factory()->create([
            'role' => 'creator',
            'approval_status' => 'approved',
        ]);

        $template = $this->createSampleTemplate();

        $event = Event::create([
            'user_id' => $creator->id,
            'template_id' => $template->id,
            'title' => 'Suspended Event',
            'slug' => 'suspended-event',
            'status' => 'suspended',
            'published_at' => now(),
        ]);

        $response = $this->actingAs($admin)
            ->withSession(['admin_mfa_verified' => true])
            ->post("/admin/events/{$event->id}/restore");

        $response->assertRedirect();
        $this->assertEquals('published', $event->fresh()->status);

        $this->assertDatabaseHas('audit_logs', [
            'action' => 'event.restored',
            'target_id' => $event->id,
        ]);
    }
}
