<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Tests\TestCase;

class DatabaseConnectionTest extends TestCase
{
    use RefreshDatabase;

    /**
     * Test active database connection.
     */
    public function test_database_connection_is_active(): void
    {
        $result = DB::select('SELECT 1 as is_connected');
        $this->assertNotEmpty($result);
        $this->assertEquals(1, $result[0]->is_connected);
    }

    /**
     * Test that required core migrations created the expected tables.
     */
    public function test_core_tables_exist_in_schema(): void
    {
        $this->assertTrue(Schema::hasTable('users'), 'Users table must exist');
        $this->assertTrue(Schema::hasTable('sessions'), 'Sessions table must exist');
        $this->assertTrue(Schema::hasTable('cache'), 'Cache table must exist');
        $this->assertTrue(Schema::hasTable('jobs'), 'Jobs table must exist');
        $this->assertTrue(Schema::hasTable('failed_jobs'), 'Failed jobs table must exist');
    }

    /**
     * Test users table column structure.
     */
    public function test_users_table_has_utsob_columns(): void
    {
        $expectedColumns = [
            'id', 'name', 'email', 'phone', 'email_verified_at',
            'password', 'role', 'approval_status', 'rejection_reason',
            'approved_at', 'approved_by', 'suspended_at', 'suspended_by',
            'avatar_url', 'remember_token', 'created_at', 'updated_at', 'deleted_at',
        ];

        foreach ($expectedColumns as $col) {
            $this->assertTrue(Schema::hasColumn('users', $col), "Users table must have column: {$col}");
        }
    }
}
