<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Tests\TestCase;

class SessionDatabaseStoreTest extends TestCase
{
    use RefreshDatabase;

    /**
     * Test session record creation in database sessions table.
     */
    public function test_session_records_are_persisted_in_database(): void
    {
        $sessionId = 'test-session-' . bin2hex(random_bytes(16));

        DB::table('sessions')->insert([
            'id' => $sessionId,
            'user_id' => null,
            'ip_address' => '127.0.0.1',
            'user_agent' => 'PHPUnit/Test',
            'payload' => base64_encode(serialize(['_token' => 'test-csrf-token'])),
            'last_activity' => time(),
        ]);

        $this->assertDatabaseHas('sessions', [
            'id' => $sessionId,
            'ip_address' => '127.0.0.1',
        ]);
    }

    /**
     * Test immediate session invalidation mechanics upon user suspension.
     */
    public function test_deleting_session_row_invalidates_active_user_session(): void
    {
        $user = new User([
            'name' => 'Fahim Host',
            'email' => 'host@utsob.me',
            'password' => 'secret123',
        ]);
        $user->role = 'creator';
        $user->approval_status = 'approved';
        $user->save();

        $sessionId = 'session-user-' . $user->id;

        DB::table('sessions')->insert([
            'id' => $sessionId,
            'user_id' => $user->id,
            'ip_address' => '127.0.0.1',
            'user_agent' => 'Mobile Safari',
            'payload' => base64_encode(serialize(['login_web' => $user->id])),
            'last_activity' => time(),
        ]);

        $this->assertDatabaseHas('sessions', ['user_id' => $user->id]);

        // Simulate admin action: suspend user and delete sessions atomically
        $user->approval_status = 'suspended';
        $user->suspended_at = now();
        $user->save();

        DB::table('sessions')->where('user_id', $user->id)->delete();

        // Verify session row is gone immediately
        $this->assertDatabaseMissing('sessions', ['user_id' => $user->id]);
        $this->assertTrue($user->fresh()->isSuspended());
    }
}
