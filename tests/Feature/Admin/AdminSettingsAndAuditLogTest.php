<?php

namespace Tests\Feature\Admin;

use App\Models\AuditLog;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AdminSettingsAndAuditLogTest extends TestCase
{
    use RefreshDatabase;

    public function test_admin_can_view_and_update_platform_settings(): void
    {
        $admin = User::factory()->create([
            'role' => 'superadmin',
            'approval_status' => 'approved',
        ]);

        $response = $this->actingAs($admin)
            ->withSession(['admin_mfa_verified' => true])
            ->get('/admin/settings');

        $response->assertStatus(200);
        $response->assertSee('Platform Configuration');
        $response->assertSee('Clear Application Cache');

        $updateResponse = $this->actingAs($admin)
            ->withSession(['admin_mfa_verified' => true])
            ->put('/admin/settings', [
                'platform_name' => 'UTSOB Studio Pro',
                'admin_notification_email' => 'governance@utsob.com',
                'default_event_expiry_days' => 120,
                'registration_open' => '1',
            ]);

        $updateResponse->assertRedirect();
        $this->assertDatabaseHas('audit_logs', [
            'action' => 'platform.settings_updated',
        ]);
    }

    public function test_admin_can_clear_application_cache(): void
    {
        $admin = User::factory()->create([
            'role' => 'admin',
            'approval_status' => 'approved',
        ]);

        $response = $this->actingAs($admin)
            ->withSession(['admin_mfa_verified' => true])
            ->post('/admin/settings/clear-cache');

        $response->assertRedirect();
        $this->assertDatabaseHas('audit_logs', [
            'action' => 'cache.cleared',
        ]);
    }

    public function test_admin_can_filter_audit_logs(): void
    {
        $admin = User::factory()->create([
            'role' => 'superadmin',
            'approval_status' => 'approved',
        ]);

        AuditLog::record(action: 'user.approved', userId: $admin->id);
        AuditLog::record(action: 'event.suspended', userId: $admin->id);

        $response = $this->actingAs($admin)
            ->withSession(['admin_mfa_verified' => true])
            ->get('/admin/audit-logs?action=user.approved');

        $response->assertStatus(200);
        $this->assertEquals(1, $response->viewData('logs')->total());
        $this->assertEquals('user.approved', $response->viewData('logs')->first()->action);
    }
}
