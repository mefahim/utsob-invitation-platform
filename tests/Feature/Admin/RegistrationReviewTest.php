<?php

namespace Tests\Feature\Admin;

use App\Models\AuditLog;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Tests\TestCase;

class RegistrationReviewTest extends TestCase
{
    use RefreshDatabase;

    public function test_non_admin_cannot_access_admin_registration_queue(): void
    {
        $creator = User::factory()->create([
            'role' => 'creator',
            'approval_status' => 'approved',
        ]);

        $response = $this->actingAs($creator)->get('/admin/registrations');
        $response->assertStatus(403);
    }

    public function test_admin_can_view_registration_review_queue(): void
    {
        $admin = User::factory()->create([
            'role' => 'admin',
            'approval_status' => 'approved',
        ]);

        $pending = User::factory()->create([
            'name' => 'Pending Applicant',
            'role' => 'creator',
            'approval_status' => 'pending',
        ]);

        $response = $this->actingAs($admin)
            ->withSession(['admin_mfa_verified' => true])
            ->get('/admin/registrations');

        $response->assertStatus(200);
        $response->assertSee('Registration Review Queue');
        $response->assertSee('Pending Applicant');
    }

    public function test_admin_can_approve_pending_user(): void
    {
        $admin = User::factory()->create([
            'role' => 'superadmin',
            'approval_status' => 'approved',
        ]);

        $pending = User::factory()->create([
            'role' => 'creator',
            'approval_status' => 'pending',
        ]);

        $response = $this->actingAs($admin)
            ->withSession(['admin_mfa_verified' => true])
            ->post("/admin/registrations/{$pending->id}/approve");

        $response->assertRedirect();
        $this->assertTrue($pending->fresh()->isApproved());
        $this->assertEquals($admin->id, $pending->fresh()->approved_by);
        $this->assertNotNull($pending->fresh()->approved_at);

        $this->assertDatabaseHas('audit_logs', [
            'action' => 'user.approved',
            'target_id' => $pending->id,
        ]);
    }

    public function test_admin_can_reject_user_with_reason(): void
    {
        $admin = User::factory()->create([
            'role' => 'admin',
            'approval_status' => 'approved',
        ]);

        $pending = User::factory()->create([
            'role' => 'creator',
            'approval_status' => 'pending',
        ]);

        $response = $this->actingAs($admin)
            ->withSession(['admin_mfa_verified' => true])
            ->post("/admin/registrations/{$pending->id}/reject", [
            'rejection_reason' => 'Duplicate profile and unverified mobile number.',
        ]);

        $response->assertRedirect();
        $this->assertTrue($pending->fresh()->isRejected());
        $this->assertEquals('Duplicate profile and unverified mobile number.', $pending->fresh()->rejection_reason);

        $this->assertDatabaseHas('audit_logs', [
            'action' => 'user.rejected',
            'target_id' => $pending->id,
        ]);
    }

    public function test_admin_can_suspend_user_and_invalidate_sessions(): void
    {
        $admin = User::factory()->create([
            'role' => 'superadmin',
            'approval_status' => 'approved',
        ]);

        $creator = User::factory()->create([
            'role' => 'creator',
            'approval_status' => 'approved',
        ]);

        // Insert fake session in database sessions table
        DB::table('sessions')->insert([
            'id' => 'session_test_token_123',
            'user_id' => $creator->id,
            'ip_address' => '127.0.0.1',
            'user_agent' => 'PHPUnit Test Agent',
            'payload' => 'dummy_payload',
            'last_activity' => time(),
        ]);

        $this->assertDatabaseHas('sessions', ['id' => 'session_test_token_123']);

        $response = $this->actingAs($admin)
            ->withSession(['admin_mfa_verified' => true])
            ->post("/admin/registrations/{$creator->id}/suspend", [
            'suspension_reason' => 'Misuse of platform services.',
        ]);

        $response->assertRedirect();
        $this->assertTrue($creator->fresh()->isSuspended());
        $this->assertEquals('Misuse of platform services.', $creator->fresh()->rejection_reason);
        $this->assertEquals($admin->id, $creator->fresh()->suspended_by);

        // Verify session was purged from database
        $this->assertDatabaseMissing('sessions', ['id' => 'session_test_token_123']);

        $this->assertDatabaseHas('audit_logs', [
            'action' => 'user.suspended',
            'target_id' => $creator->id,
        ]);
    }
}
