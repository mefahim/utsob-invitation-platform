<?php

namespace Tests\Feature\Admin;

use App\Models\Category;
use App\Models\Event;
use App\Models\Template;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Tests\TestCase;

class AdminUserManagementTest extends TestCase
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

    public function test_admin_can_list_users_and_search_by_keyword(): void
    {
        $admin = User::factory()->create([
            'role' => 'superadmin',
            'approval_status' => 'approved',
        ]);

        User::factory()->create([
            'name' => 'Farhan Chowdhury',
            'email' => 'farhan@test.com',
            'approval_status' => 'approved',
        ]);

        User::factory()->create([
            'name' => 'Tania Rahman',
            'email' => 'tania@test.com',
            'approval_status' => 'pending',
        ]);

        $response = $this->actingAs($admin)
            ->withSession(['admin_mfa_verified' => true])
            ->get('/admin/users?q=Farhan');

        $response->assertStatus(200);
        $response->assertSee('Farhan Chowdhury');
        $response->assertDontSee('Tania Rahman');
    }

    public function test_admin_can_suspend_user_and_cascade_suspend_their_events(): void
    {
        $admin = User::factory()->create([
            'role' => 'superadmin',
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
            'slug' => 'event-pub-'.uniqid(),
            'title' => 'Published Event',
            'status' => 'published',
        ]);

        $event2 = Event::create([
            'user_id' => $creator->id,
            'template_id' => $template->id,
            'slug' => 'event-dft-'.uniqid(),
            'title' => 'Draft Event',
            'status' => 'draft',
        ]);

        DB::table('sessions')->insert([
            'id' => 'sess_active_123',
            'user_id' => $creator->id,
            'ip_address' => '127.0.0.1',
            'user_agent' => 'Browser',
            'payload' => 'payload',
            'last_activity' => time(),
        ]);

        $this->assertDatabaseHas('sessions', ['id' => 'sess_active_123']);

        $response = $this->actingAs($admin)
            ->withSession(['admin_mfa_verified' => true])
            ->post("/admin/users/{$creator->id}/suspend", [
                'suspension_reason' => 'Violation of platform policies regarding abuse.',
            ]);

        $response->assertRedirect();
        $this->assertTrue($creator->fresh()->isSuspended());
        $this->assertEquals($admin->id, $creator->fresh()->suspended_by);

        // Verify session was purged
        $this->assertDatabaseMissing('sessions', ['id' => 'sess_active_123']);

        // Verify events were cascaded to suspended
        $this->assertEquals('suspended', $event1->fresh()->status);
        $this->assertEquals('suspended', $event2->fresh()->status);

        $this->assertDatabaseHas('audit_logs', [
            'action' => 'user.suspended',
            'target_id' => $creator->id,
        ]);
    }

    public function test_admin_cannot_suspend_their_own_account(): void
    {
        $admin = User::factory()->create([
            'role' => 'superadmin',
            'approval_status' => 'approved',
        ]);

        $response = $this->actingAs($admin)
            ->withSession(['admin_mfa_verified' => true])
            ->post("/admin/users/{$admin->id}/suspend", [
                'suspension_reason' => 'Self suspend attempt',
            ]);

        $response->assertSessionHas('error');
        $this->assertFalse($admin->fresh()->isSuspended());
    }

    public function test_regular_admin_cannot_suspend_superadmin(): void
    {
        $admin = User::factory()->create([
            'role' => 'admin',
            'approval_status' => 'approved',
        ]);

        $superadmin = User::factory()->create([
            'role' => 'superadmin',
            'approval_status' => 'approved',
        ]);

        $response = $this->actingAs($admin)
            ->withSession(['admin_mfa_verified' => true])
            ->post("/admin/users/{$superadmin->id}/suspend", [
                'suspension_reason' => 'Unauthorized attempt',
            ]);

        $response->assertSessionHas('error');
        $this->assertFalse($superadmin->fresh()->isSuspended());
    }

    public function test_admin_can_restore_suspended_account(): void
    {
        $admin = User::factory()->create([
            'role' => 'superadmin',
            'approval_status' => 'approved',
        ]);

        $suspended = User::factory()->create([
            'role' => 'creator',
            'approval_status' => 'suspended',
            'suspended_at' => now(),
            'rejection_reason' => 'Previous issue resolved.',
        ]);

        $response = $this->actingAs($admin)
            ->withSession(['admin_mfa_verified' => true])
            ->post("/admin/users/{$suspended->id}/restore");

        $response->assertRedirect();
        $this->assertTrue($suspended->fresh()->isApproved());
        $this->assertNull($suspended->fresh()->suspended_at);
        $this->assertNull($suspended->fresh()->rejection_reason);

        $this->assertDatabaseHas('audit_logs', [
            'action' => 'user.restored',
            'target_id' => $suspended->id,
        ]);
    }

    public function test_admin_can_reevaluate_rejected_account(): void
    {
        $admin = User::factory()->create([
            'role' => 'superadmin',
            'approval_status' => 'approved',
        ]);

        $rejected = User::factory()->create([
            'role' => 'creator',
            'approval_status' => 'rejected',
            'rejection_reason' => 'Incomplete phone details.',
        ]);

        $response = $this->actingAs($admin)
            ->withSession(['admin_mfa_verified' => true])
            ->post("/admin/users/{$rejected->id}/reevaluate");

        $response->assertRedirect();
        $this->assertTrue($rejected->fresh()->isPending());
        $this->assertNull($rejected->fresh()->rejection_reason);

        $this->assertDatabaseHas('audit_logs', [
            'action' => 'user.reevaluated',
            'target_id' => $rejected->id,
        ]);
    }
}
