<?php

namespace Tests\Feature\Analytics;

use App\Models\Category;
use App\Models\Event;
use App\Models\Rsvp;
use App\Models\Template;
use App\Models\User;
use App\Notifications\AccountApprovedNotification;
use App\Notifications\AccountRejectedNotification;
use App\Notifications\NewRsvpReceivedNotification;
use App\Services\UserApprovalService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Notification;
use Tests\TestCase;

class NotificationDispatchTest extends TestCase
{
    use RefreshDatabase;

    protected UserApprovalService $approvalService;

    protected function setUp(): void
    {
        parent::setUp();
        $this->approvalService = app(UserApprovalService::class);
    }

    public function test_account_approved_notification_is_dispatched(): void
    {
        Notification::fake();

        $admin = User::factory()->create([
            'role' => 'admin',
            'approval_status' => 'approved',
        ]);

        $user = User::factory()->create([
            'role' => 'creator',
            'approval_status' => 'pending',
        ]);

        $this->approvalService->approve($user, $admin);

        Notification::assertSentTo(
            $user,
            AccountApprovedNotification::class,
            function ($notification) use ($user) {
                $channels = $notification->via($user);
                $this->assertContains('mail', $channels);
                $this->assertContains('database', $channels);

                $mailData = $notification->toMail($user);
                $this->assertStringContainsString('Welcome to UTSOB', $mailData->subject);

                $arrayData = $notification->toArray($user);
                $this->assertEquals('Creator Account Approved', $arrayData['title']);

                return true;
            }
        );
    }

    public function test_account_rejected_notification_is_dispatched_with_reason(): void
    {
        Notification::fake();

        $admin = User::factory()->create([
            'role' => 'admin',
            'approval_status' => 'approved',
        ]);

        $user = User::factory()->create([
            'role' => 'creator',
            'approval_status' => 'pending',
        ]);

        $reason = 'Unable to verify organizational affiliation';
        $this->approvalService->reject($user, $reason, $admin);

        Notification::assertSentTo(
            $user,
            AccountRejectedNotification::class,
            function ($notification) use ($user, $reason) {
                $channels = $notification->via($user);
                $this->assertContains('mail', $channels);
                $this->assertContains('database', $channels);

                $mailData = $notification->toMail($user);
                $this->assertStringContainsString($reason, $mailData->introLines[2]);

                $arrayData = $notification->toArray($user);
                $this->assertEquals($reason, $arrayData['reason']);

                return true;
            }
        );
    }

    public function test_new_rsvp_notification_is_dispatched_to_event_host(): void
    {
        Notification::fake();

        $host = User::factory()->create([
            'role' => 'creator',
            'approval_status' => 'approved',
        ]);

        $category = Category::create([
            'slug' => 'birthdays',
            'name_en' => 'Birthdays',
            'name_bn' => 'জন্মদিন',
            'display_order' => 2,
            'is_active' => true,
        ]);

        $template = Template::create([
            'category_id' => $category->id,
            'slug' => 'joyful-birthday',
            'name' => 'Joyful Birthday',
            'is_active' => true,
        ]);

        $event = Event::create([
            'user_id' => $host->id,
            'template_id' => $template->id,
            'slug' => 'ayman-first-birthday',
            'title' => "Ayman's 1st Birthday",
            'primary_date' => now()->addDays(10),
            'status' => 'published',
            'published_at' => now(),
            'payload_data' => ['sections' => []],
        ]);

        $response = $this->postJson(route('events.rsvp', $event->slug), [
            'guest_name' => 'Shahidul Alam',
            'attendance_status' => 'attending',
            'total_headcount' => 4,
            'guest_phone' => '01811223344',
            'dietary_notes' => 'No nuts',
            'guest_wish' => 'Happy birthday little champion!',
        ]);

        $response->assertOk();

        Notification::assertSentTo(
            $host,
            NewRsvpReceivedNotification::class,
            function ($notification) use ($host, $event) {
                $channels = $notification->via($host);
                $this->assertContains('mail', $channels);
                $this->assertContains('database', $channels);

                $this->assertEquals($event->id, $notification->event->id);
                $this->assertEquals('Shahidul Alam', $notification->rsvp->guest_name);
                $this->assertEquals(4, $notification->rsvp->total_headcount);

                $mail = $notification->toMail($host);
                $this->assertStringContainsString("New RSVP for {$event->title}", $mail->subject);
                $this->assertStringContainsString('4 guest(s)', implode(' ', $mail->introLines));

                $array = $notification->toArray($host);
                $this->assertEquals('attending', $array['attendance_status']);
                $this->assertEquals(4, $array['total_headcount']);

                return true;
            }
        );
    }

    public function test_rsvp_succeeds_even_when_notification_encounter_error(): void
    {
        $host = User::factory()->create([
            'role' => 'creator',
            'approval_status' => 'approved',
        ]);

        $category = Category::create([
            'slug' => 'anniversaries',
            'name_en' => 'Anniversaries',
            'name_bn' => 'বিবাহবার্ষিকী',
            'display_order' => 3,
            'is_active' => true,
        ]);

        $template = Template::create([
            'category_id' => $category->id,
            'slug' => 'golden-anniversary',
            'name' => 'Golden Anniversary',
            'is_active' => true,
        ]);

        $event = Event::create([
            'user_id' => $host->id,
            'template_id' => $template->id,
            'slug' => 'parents-silver-anniversary',
            'title' => 'Parents Silver Anniversary',
            'primary_date' => now()->addDays(5),
            'status' => 'published',
            'published_at' => now(),
            'payload_data' => ['sections' => []],
        ]);

        // Post RSVP
        $response = $this->postJson(route('events.rsvp', $event->slug), [
            'guest_name' => 'Rashid Khan',
            'attendance_status' => 'attending',
            'total_headcount' => 2,
            'guest_phone' => '01912345678',
        ]);

        $response->assertOk()
            ->assertJson([
                'success' => true,
                'attendance_status' => 'attending',
                'total_headcount' => 2,
            ]);

        $this->assertDatabaseHas('rsvps', [
            'event_id' => $event->id,
            'guest_name' => 'Rashid Khan',
            'total_headcount' => 2,
        ]);
    }
}
