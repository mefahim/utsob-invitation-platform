<?php

namespace Tests\Unit;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class UserModelTest extends TestCase
{
    use RefreshDatabase;

    /**
     * Test default role and approval status.
     */
    public function test_user_defaults_to_creator_and_pending(): void
    {
        $user = new User();
        $user->name = 'Tanvir Ahmed';
        $user->email = 'tanvir@example.com';
        $user->password = 'password123';
        $user->save();

        $this->assertEquals('creator', $user->role);
        $this->assertEquals('pending', $user->approval_status);
        $this->assertTrue($user->isCreator());
        $this->assertTrue($user->isPending());
        $this->assertFalse($user->isApproved());
        $this->assertFalse($user->isAdmin());
        $this->assertFalse($user->isSuperAdmin());
    }

    /**
     * Test that role and approval_status are guarded against mass assignment attacks.
     */
    public function test_role_and_approval_status_are_guarded(): void
    {
        $user = User::create([
            'name' => 'Malicious Actor',
            'email' => 'malicious@example.com',
            'password' => 'hacked123',
            'role' => 'superadmin', // Attempted privilege escalation
            'approval_status' => 'approved', // Attempted gate bypass
        ]);

        // Guarded attributes must retain default database values
        $this->assertEquals('creator', $user->role);
        $this->assertEquals('pending', $user->approval_status);
        $this->assertFalse($user->isSuperAdmin());
        $this->assertFalse($user->isApproved());
    }

    /**
     * Test helper methods for administrative roles.
     */
    public function test_admin_helper_methods(): void
    {
        $admin = new User([
            'name' => 'Admin User',
            'email' => 'admin@utsob.me',
            'password' => 'secret',
        ]);
        $admin->role = 'admin';
        $admin->approval_status = 'approved';
        $admin->save();

        $this->assertTrue($admin->isAdmin());
        $this->assertFalse($admin->isSuperAdmin());
        $this->assertTrue($admin->isApproved());

        $superadmin = new User([
            'name' => 'Super Admin',
            'email' => 'super@utsob.me',
            'password' => 'secret',
        ]);
        $superadmin->role = 'superadmin';
        $superadmin->approval_status = 'approved';
        $superadmin->save();

        $this->assertTrue($superadmin->isSuperAdmin());
        $this->assertTrue($superadmin->isAdmin());
    }
}
