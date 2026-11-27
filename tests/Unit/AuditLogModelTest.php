<?php

namespace Tests\Unit;

use App\Models\AuditLog;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AuditLogModelTest extends TestCase
{
    use RefreshDatabase;

    public function test_audit_log_can_be_created_and_recorded(): void
    {
        $user = User::factory()->create();

        $log = AuditLog::record(
            action: 'custom.event',
            userId: $user->id,
            target: $user,
            oldValues: ['field' => 'old'],
            newValues: ['field' => 'new']
        );

        $this->assertDatabaseHas('audit_logs', [
            'id' => $log->id,
            'action' => 'custom.event',
            'user_id' => $user->id,
        ]);

        $this->assertEquals($user->id, $log->user->id);
        $this->assertEquals(['field' => 'old'], $log->old_values);
        $this->assertEquals(['field' => 'new'], $log->new_values);
    }

    public function test_audit_log_is_immutable_and_cannot_be_updated(): void
    {
        $user = User::factory()->create();

        $log = AuditLog::record(
            action: 'immutable.action',
            userId: $user->id
        );

        $result = $log->update(['action' => 'tampered.action']);
        $this->assertFalse($result);

        $this->assertEquals('immutable.action', $log->fresh()->action);
    }

    public function test_audit_log_is_immutable_and_cannot_be_deleted(): void
    {
        $user = User::factory()->create();

        $log = AuditLog::record(
            action: 'permanent.action',
            userId: $user->id
        );

        $result = $log->delete();
        $this->assertFalse($result);

        $this->assertDatabaseHas('audit_logs', ['id' => $log->id]);
    }
}
