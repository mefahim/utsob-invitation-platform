<?php

namespace Tests\Feature\Auth;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Tests\TestCase;

class EnsureAccountApprovedMiddlewareTest extends TestCase
{
    use RefreshDatabase;

    public function test_unauthenticated_user_cannot_access_dashboard_or_studio(): void
    {
        $this->get('/dashboard')->assertRedirect(route('login'));
        $this->get('/studio')->assertRedirect(route('login'));
    }

    public function test_pending_user_is_blocked_from_dashboard_and_redirected_to_approval_pending(): void
    {
        $pendingUser = User::factory()->create([
            'role' => 'creator',
            'approval_status' => 'pending',
        ]);

        $response = $this->actingAs($pendingUser)->get('/dashboard');
        $response->assertRedirect(route('approval.pending'));

        $studioResponse = $this->actingAs($pendingUser)->get('/studio');
        $studioResponse->assertRedirect(route('approval.pending'));
    }

    public function test_rejected_user_is_blocked_from_dashboard_and_redirected_to_account_rejected(): void
    {
        $rejectedUser = User::factory()->create([
            'role' => 'creator',
            'approval_status' => 'rejected',
            'rejection_reason' => 'Invalid identity proof.',
        ]);

        $response = $this->actingAs($rejectedUser)->get('/dashboard');
        $response->assertRedirect(route('account.rejected'));
    }

    public function test_suspended_user_session_is_terminated_immediately_and_redirected_to_suspended(): void
    {
        $suspendedUser = User::factory()->create([
            'role' => 'creator',
            'approval_status' => 'suspended',
            'rejection_reason' => 'Spamming invitation links.',
        ]);

        $response = $this->actingAs($suspendedUser)->get('/dashboard');

        $response->assertRedirect(route('account.suspended'));
        $this->assertGuest();
    }

    public function test_approved_creator_can_access_dashboard(): void
    {
        $approvedUser = User::factory()->create([
            'role' => 'creator',
            'approval_status' => 'approved',
        ]);

        $response = $this->actingAs($approvedUser)->get('/dashboard');
        $response->assertStatus(200);
        $response->assertSee('Welcome back');
    }

    public function test_admin_can_access_dashboard(): void
    {
        $admin = User::factory()->create([
            'role' => 'admin',
            'approval_status' => 'approved',
        ]);

        $response = $this->actingAs($admin)->get('/dashboard');
        $response->assertStatus(200);
    }
}
