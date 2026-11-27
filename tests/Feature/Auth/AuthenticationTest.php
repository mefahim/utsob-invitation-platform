<?php

namespace Tests\Feature\Auth;

use App\Models\AuditLog;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class AuthenticationTest extends TestCase
{
    use RefreshDatabase;

    public function test_login_screen_can_be_rendered(): void
    {
        $response = $this->get('/login');

        $response->assertStatus(200);
        $response->assertSee('Sign In to UTSOB');
    }

    public function test_approved_user_can_authenticate_and_redirect_to_dashboard(): void
    {
        $user = User::factory()->create([
            'email' => 'approved@example.com',
            'password' => Hash::make('ValidPassword123!'),
            'role' => 'creator',
            'approval_status' => 'approved',
            'email_verified_at' => now(),
        ]);

        $response = $this->post('/login', [
            'email' => 'approved@example.com',
            'password' => 'ValidPassword123!',
        ]);

        $response->assertRedirect(route('dashboard'));
        $this->assertAuthenticatedAs($user);

        $this->assertDatabaseHas('audit_logs', [
            'action' => 'user.login',
            'user_id' => $user->id,
        ]);
    }

    public function test_pending_user_is_redirected_to_approval_pending_after_login(): void
    {
        $user = User::factory()->create([
            'email' => 'pending@example.com',
            'password' => Hash::make('ValidPassword123!'),
            'role' => 'creator',
            'approval_status' => 'pending',
        ]);

        $response = $this->post('/login', [
            'email' => 'pending@example.com',
            'password' => 'ValidPassword123!',
        ]);

        $response->assertRedirect(route('approval.pending'));
        $this->assertAuthenticatedAs($user);
    }

    public function test_rejected_user_is_redirected_to_account_rejected(): void
    {
        $user = User::factory()->create([
            'email' => 'rejected@example.com',
            'password' => Hash::make('ValidPassword123!'),
            'role' => 'creator',
            'approval_status' => 'rejected',
            'rejection_reason' => 'Ineligible portfolio.',
        ]);

        $response = $this->post('/login', [
            'email' => 'rejected@example.com',
            'password' => 'ValidPassword123!',
        ]);

        $response->assertRedirect(route('account.rejected'));
    }

    public function test_suspended_user_login_terminates_session_and_redirects_to_account_suspended(): void
    {
        $user = User::factory()->create([
            'email' => 'suspended@example.com',
            'password' => Hash::make('ValidPassword123!'),
            'role' => 'creator',
            'approval_status' => 'suspended',
            'rejection_reason' => 'Terms of Service violation.',
        ]);

        $response = $this->post('/login', [
            'email' => 'suspended@example.com',
            'password' => 'ValidPassword123!',
        ]);

        $response->assertRedirect(route('account.suspended'));
        $this->assertGuest();
    }

    public function test_user_can_logout_and_audit_log_is_created(): void
    {
        $user = User::factory()->create([
            'role' => 'creator',
            'approval_status' => 'approved',
        ]);

        $response = $this->actingAs($user)->post('/logout');

        $response->assertRedirect(route('login'));
        $this->assertGuest();

        $this->assertDatabaseHas('audit_logs', [
            'action' => 'user.logout',
            'user_id' => $user->id,
        ]);
    }
}
