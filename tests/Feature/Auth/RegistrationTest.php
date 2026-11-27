<?php

namespace Tests\Feature\Auth;

use App\Models\AuditLog;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Crypt;
use Tests\TestCase;

class RegistrationTest extends TestCase
{
    use RefreshDatabase;

    public function test_registration_screen_can_be_rendered(): void
    {
        $response = $this->get('/register');

        $response->assertStatus(200);
        $response->assertSee('Apply for Creator Access');
        $response->assertSee('hp_account_val');
        $response->assertSee('form_rendered_at');
    }

    public function test_prospective_creator_can_register_with_valid_timing_and_honeypot(): void
    {
        // Simulate form rendered 5 seconds ago (exceeding 3.0s requirement)
        $renderedToken = Crypt::encryptString((string) (microtime(true) - 5.0));

        $response = $this->post('/register', [
            'name' => 'Farhan Ahmed',
            'email' => 'farhan@example.com',
            'phone' => '+8801712345678',
            'password' => 'SecurePass123!',
            'password_confirmation' => 'SecurePass123!',
            'hp_account_val' => '', // Honeypot left empty
            'form_rendered_at' => $renderedToken,
        ]);

        $response->assertRedirect(route('approval.pending'));
        $this->assertAuthenticated();

        $user = User::where('email', 'farhan@example.com')->first();
        $this->assertNotNull($user);
        $this->assertEquals('creator', $user->role);
        $this->assertEquals('pending', $user->approval_status);
        $this->assertNull($user->email_verified_at);

        // Verify Audit Log creation
        $this->assertDatabaseHas('audit_logs', [
            'action' => 'user.registered',
            'user_id' => $user->id,
        ]);
    }

    public function test_honeypot_traps_automated_bots(): void
    {
        $renderedToken = Crypt::encryptString((string) (microtime(true) - 5.0));

        $response = $this->from('/register')->post('/register', [
            'name' => 'Spambot 3000',
            'email' => 'spambot@example.com',
            'password' => 'SpamPass123!',
            'password_confirmation' => 'SpamPass123!',
            'hp_account_val' => 'http://malicious-spam-url.com', // Bot filled honeypot
            'form_rendered_at' => $renderedToken,
        ]);

        $response->assertRedirect('/register');
        $response->assertSessionHasErrors(['hp_account_val']);
        $this->assertGuest();
        $this->assertDatabaseMissing('users', ['email' => 'spambot@example.com']);
    }

    public function test_submission_faster_than_3_seconds_is_rejected(): void
    {
        // Simulate instant submission (< 3.0 seconds elapsed)
        $renderedToken = Crypt::encryptString((string) (microtime(true) - 0.5));

        $response = $this->from('/register')->post('/register', [
            'name' => 'Speedy Bot',
            'email' => 'speedy@example.com',
            'password' => 'SpeedyPass123!',
            'password_confirmation' => 'SpeedyPass123!',
            'hp_account_val' => '',
            'form_rendered_at' => $renderedToken,
        ]);

        $response->assertRedirect('/register');
        $response->assertSessionHasErrors(['submission_time']);
        $this->assertGuest();
        $this->assertDatabaseMissing('users', ['email' => 'speedy@example.com']);
    }

    public function test_duplicate_email_registration_is_rejected(): void
    {
        User::factory()->create(['email' => 'existing@example.com']);

        $renderedToken = Crypt::encryptString((string) (microtime(true) - 5.0));

        $response = $this->from('/register')->post('/register', [
            'name' => 'Duplicate User',
            'email' => 'existing@example.com',
            'password' => 'Password123!',
            'password_confirmation' => 'Password123!',
            'hp_account_val' => '',
            'form_rendered_at' => $renderedToken,
        ]);

        $response->assertRedirect('/register');
        $response->assertSessionHasErrors(['email']);
    }
}
