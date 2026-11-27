<?php

namespace Tests\Feature\Admin;

use App\Models\AuditLog;
use App\Models\User;
use App\Services\Auth\TotpService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AdminMfaTest extends TestCase
{
    use RefreshDatabase;

    public function test_guest_is_redirected_to_login_when_accessing_admin_mfa(): void
    {
        $response = $this->get('/admin/mfa');
        $response->assertRedirect('/login');
    }

    public function test_creator_cannot_access_admin_mfa(): void
    {
        $creator = User::factory()->create([
            'role' => 'creator',
            'approval_status' => 'approved',
        ]);

        $response = $this->actingAs($creator)->get('/admin/mfa');
        $response->assertStatus(403);
    }

    public function test_admin_without_mfa_is_redirected_to_mfa_gate(): void
    {
        $admin = User::factory()->create([
            'role' => 'admin',
            'approval_status' => 'approved',
        ]);

        $response = $this->actingAs($admin)->get('/admin');
        $response->assertRedirect('/admin/mfa');
    }

    public function test_admin_can_view_mfa_setup_view_when_totp_not_configured(): void
    {
        $admin = User::factory()->create([
            'role' => 'admin',
            'approval_status' => 'approved',
            'totp_secret' => null,
            'totp_enabled_at' => null,
        ]);

        $response = $this->actingAs($admin)->get('/admin/mfa');

        $response->assertStatus(200);
        $response->assertSee('Setup Two-Factor MFA');
        $response->assertSee('Step 1: Scan with Authenticator App');
        $this->assertNotNull(session('totp_setup_secret'));
    }

    public function test_admin_can_verify_totp_code_and_unlock_admin_portal(): void
    {
        $totpService = app(TotpService::class);
        $secret = $totpService->generateSecret();

        $admin = User::factory()->create([
            'role' => 'admin',
            'approval_status' => 'approved',
            'totp_secret' => $secret,
            'totp_enabled_at' => now(),
        ]);

        $validCode = $totpService->getTotpCode($secret);

        $response = $this->actingAs($admin)->post('/admin/mfa', [
            'code' => $validCode,
        ]);

        $response->assertRedirect(route('admin.dashboard'));
        $this->assertTrue(session('admin_mfa_verified'));

        $this->assertDatabaseHas('audit_logs', [
            'action' => 'admin.mfa.verified',
            'user_id' => $admin->id,
        ]);
    }

    public function test_admin_entering_invalid_totp_code_is_rejected(): void
    {
        $totpService = app(TotpService::class);
        $secret = $totpService->generateSecret();

        $admin = User::factory()->create([
            'role' => 'admin',
            'approval_status' => 'approved',
            'totp_secret' => $secret,
            'totp_enabled_at' => now(),
        ]);

        $response = $this->actingAs($admin)->post('/admin/mfa', [
            'code' => '000000',
        ]);

        $response->assertSessionHasErrors('code');
        $this->assertFalse(session('admin_mfa_verified', false));

        $this->assertDatabaseHas('audit_logs', [
            'action' => 'admin.mfa.failed',
            'user_id' => $admin->id,
        ]);
    }

    public function test_admin_can_lock_session(): void
    {
        $admin = User::factory()->create([
            'role' => 'admin',
            'approval_status' => 'approved',
        ]);

        $response = $this->actingAs($admin)
            ->withSession(['admin_mfa_verified' => true])
            ->post('/admin/mfa/lock');

        $response->assertRedirect('/admin/mfa');
        $this->assertFalse(session('admin_mfa_verified', false));
    }
}
