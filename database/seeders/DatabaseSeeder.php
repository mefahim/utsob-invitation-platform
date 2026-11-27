<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // 1. Super Admin Account
        User::firstOrCreate(
            ['email' => 'admin@utsob.com'],
            [
                'name' => 'UTSOB Super Admin',
                'phone' => '+8801700000000',
                'password' => Hash::make('AdminPassword123!'),
                'role' => 'superadmin',
                'approval_status' => 'approved',
                'email_verified_at' => now(),
                'approved_at' => now(),
            ]
        );

        // 2. Sample Approved Creator Account
        User::firstOrCreate(
            ['email' => 'creator@utsob.com'],
            [
                'name' => 'Tania & Farhan',
                'phone' => '+8801711111111',
                'password' => Hash::make('CreatorPassword123!'),
                'role' => 'creator',
                'approval_status' => 'approved',
                'email_verified_at' => now(),
                'approved_at' => now(),
            ]
        );

        // 3. Sample Pending Creator Account
        User::firstOrCreate(
            ['email' => 'pending@utsob.com'],
            [
                'name' => 'Rafiqul Islam',
                'phone' => '+8801722222222',
                'password' => Hash::make('PendingPassword123!'),
                'role' => 'creator',
                'approval_status' => 'pending',
                'email_verified_at' => null,
            ]
        );

        // 4. Seed Celebration Categories & Core Templates
        $this->call([
            CategorySeeder::class,
            TemplateSeeder::class,
        ]);
    }
}
