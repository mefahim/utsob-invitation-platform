<?php

namespace Tests\Feature\Recipient;

use App\Models\Category;
use App\Models\Event;
use App\Models\GuestbookEntry;
use App\Models\Template;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class GuestbookTest extends TestCase
{
    use RefreshDatabase;

    protected Event $event;

    protected function setUp(): void
    {
        parent::setUp();

        $creator = User::factory()->create([
            'role' => 'creator',
            'approval_status' => 'approved',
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
            'user_id' => $creator->id,
            'template_id' => $template->id,
            'slug' => 'celebration-wall-event',
            'title' => 'Celebration Wall Event',
            'status' => 'published',
            'published_at' => now(),
            'payload_data' => [],
        ]);
    }

    public function test_guest_can_submit_message_to_guestbook_wall(): void
    {
        $response = $this->postJson(route('events.guestbook.store', $this->event->slug), [
            'author_name' => 'Nazia & Tariq',
            'message' => 'Wishing you both a blessed and joyful lifetime together!',
        ]);

        $response->assertOk()
            ->assertJson([
                'success' => true,
                'entry' => [
                    'author' => 'Nazia & Tariq',
                    'message' => 'Wishing you both a blessed and joyful lifetime together!',
                ],
            ]);

        $this->assertDatabaseHas('guestbook_entries', [
            'event_id' => $this->event->id,
            'author_name' => 'Nazia & Tariq',
            'message' => 'Wishing you both a blessed and joyful lifetime together!',
            'status' => 'approved',
        ]);
    }

    public function test_guestbook_submission_sanitizes_html_tags(): void
    {
        $response = $this->postJson(route('events.guestbook.store', $this->event->slug), [
            'author_name' => '<b>Hacker</b><script>alert(1)</script>',
            'message' => 'Hello <a href="http://spam.com">Click Here</a> alert()',
        ]);

        $response->assertOk();

        $this->assertDatabaseHas('guestbook_entries', [
            'event_id' => $this->event->id,
            'author_name' => 'Hackeralert(1)',
            'message' => 'Hello Click Here alert()',
        ]);
    }

    public function test_bot_honeypot_blocks_guestbook_spam(): void
    {
        $response = $this->postJson(route('events.guestbook.store', $this->event->slug), [
            'author_name' => 'Bot',
            'message' => 'Buy cheap stuff',
            'hp_guest_val' => 'bot-value',
        ]);

        $response->assertStatus(422);
        $this->assertEquals(0, GuestbookEntry::count());
    }

    public function test_guestbook_entries_can_be_retrieved(): void
    {
        GuestbookEntry::create([
            'event_id' => $this->event->id,
            'author_name' => 'Aunt Rehana',
            'message' => 'Congratulations to both families!',
            'status' => 'approved',
        ]);

        $response = $this->getJson(route('events.guestbook.index', $this->event->slug));

        $response->assertOk()
            ->assertJsonStructure(['success', 'entries'])
            ->assertJsonFragment([
                'author' => 'Aunt Rehana',
                'message' => 'Congratulations to both families!',
            ]);
    }
}
