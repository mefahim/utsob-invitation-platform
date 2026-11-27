<?php

namespace Tests\Feature\Analytics;

use App\Models\Category;
use App\Models\Event;
use App\Models\Rsvp;
use App\Models\Template;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class CsvExportTest extends TestCase
{
    use RefreshDatabase;

    protected User $creator;
    protected User $otherCreator;
    protected User $admin;
    protected Event $event;

    protected function setUp(): void
    {
        parent::setUp();

        $this->creator = User::factory()->create([
            'role' => 'creator',
            'approval_status' => 'approved',
        ]);

        $this->otherCreator = User::factory()->create([
            'role' => 'creator',
            'approval_status' => 'approved',
        ]);

        $this->admin = User::factory()->create([
            'role' => 'admin',
            'approval_status' => 'approved',
            'totp_secret' => 'TESTSECRET123456',
        ]);

        $category = Category::create([
            'slug' => 'weddings',
            'name_en' => 'Weddings',
            'name_bn' => 'বিয়ে',
            'display_order' => 1,
            'is_active' => true,
        ]);

        $template = Template::create([
            'category_id' => $category->id,
            'slug' => 'royal-heritage-wedding',
            'name' => 'Royal Heritage Wedding',
            'is_active' => true,
        ]);

        $this->event = Event::create([
            'user_id' => $this->creator->id,
            'template_id' => $template->id,
            'slug' => 'farhan-sadaf-reception',
            'title' => 'Farhan & Sadaf Reception',
            'primary_date' => now()->addDays(15),
            'status' => 'published',
            'published_at' => now(),
            'payload_data' => ['sections' => []],
        ]);
    }

    public function test_host_can_export_csv_with_utf8_bom_and_bengali_characters(): void
    {
        Rsvp::create([
            'event_id' => $this->event->id,
            'guest_name' => 'তানভীর রহমান',
            'guest_phone' => '01711223344',
            'guest_email' => 'tanvir@example.com',
            'attendance_status' => 'attending',
            'total_headcount' => 3,
            'dietary_notes' => 'ইলিশ মাছ পছন্দ',
            'guest_wish' => 'শুভ বিবাহ! সুখী ও আনন্দময় দাম্পত্য জীবন কামনা করি।',
        ]);

        $response = $this->actingAs($this->creator)->get(route('studio.rsvps.export', $this->event->slug));

        $response->assertOk();
        $this->assertStringContainsString('text/csv', $response->headers->get('Content-Type'));
        $this->assertStringContainsString('farhan-sadaf-reception-rsvps-', $response->headers->get('Content-Disposition'));

        $content = $response->streamedContent();

        // Verify UTF-8 BOM is present at byte offset 0
        $this->assertStringStartsWith("\xEF\xBB\xBF", $content);

        // Verify Bengali text is preserved
        $this->assertStringContainsString('তানভীর রহমান', $content);
        $this->assertStringContainsString('ইলিশ মাছ পছন্দ', $content);
        $this->assertStringContainsString('শুভ বিবাহ!', $content);
        $this->assertStringContainsString('Attending', $content);
        $this->assertStringContainsString('3', $content);
    }

    public function test_csv_export_prevents_formula_injection_cwe_1236(): void
    {
        // Malicious inputs attempting CSV formula execution
        Rsvp::create([
            'event_id' => $this->event->id,
            'guest_name' => '=1+1',
            'guest_phone' => '+8801700000000',
            'guest_email' => '-cmd|/C calc!A0',
            'attendance_status' => 'attending',
            'total_headcount' => 1,
            'dietary_notes' => '@SUM(1,2)',
            'guest_wish' => "\t=2+5",
        ]);

        $response = $this->actingAs($this->creator)->get(route('studio.rsvps.export', $this->event->slug));

        $response->assertOk();
        $content = $response->streamedContent();

        // All malicious characters at index 0 must be prefixed with a single quote (')
        $this->assertStringContainsString("'=1+1", $content);
        $this->assertStringContainsString("'+8801700000000", $content);
        $this->assertStringContainsString("'-cmd|/C calc!A0", $content);
        $this->assertStringContainsString("'@SUM(1,2)", $content);
        $this->assertStringContainsString("'\t=2+5", $content);
    }

    public function test_non_owner_creator_is_forbidden_from_exporting_csv(): void
    {
        $response = $this->actingAs($this->otherCreator)->get(route('studio.rsvps.export', $this->event->slug));
        $response->assertForbidden();
    }

    public function test_admin_can_export_csv(): void
    {
        $response = $this->actingAs($this->admin)->get(route('studio.rsvps.export', $this->event->slug));
        $response->assertOk();
    }
}
