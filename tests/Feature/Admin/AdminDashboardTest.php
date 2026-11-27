<?php

namespace Tests\Feature\Admin;

use App\Models\Event;
use App\Models\GuestbookEntry;
use App\Models\Rsvp;
use App\Models\Template;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AdminDashboardTest extends TestCase
{
    use RefreshDatabase;

    public function test_admin_can_view_governance_dashboard_with_kpi_counters(): void
    {
        $admin = User::factory()->create([
            'role' => 'superadmin',
            'approval_status' => 'approved',
        ]);

        // Create sample data for KPIs
        User::factory()->count(3)->create(['approval_status' => 'approved', 'role' => 'creator']);
        User::factory()->count(2)->create(['approval_status' => 'pending', 'role' => 'creator']);
        User::factory()->count(1)->create(['approval_status' => 'suspended', 'role' => 'creator']);

        $response = $this->actingAs($admin)
            ->withSession(['admin_mfa_verified' => true])
            ->get('/admin');

        $response->assertStatus(200);
        $response->assertSee('Governance Overview &amp; KPIs', false);
        $response->assertSee('Total Users');
        $response->assertSee('Pending Review');
        $response->assertSee('Approved');
        $response->assertSee('Operational');
    }
}
