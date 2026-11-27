<?php

namespace Tests\Feature\Studio;

use App\Models\Category;
use App\Models\Event;
use App\Models\Template;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class StudioSaveTest extends TestCase
{
    use RefreshDatabase;

    protected User $creator;
    protected Template $template;
    protected Event $event;

    protected function setUp(): void
    {
        parent::setUp();

        $this->creator = User::factory()->create([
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

        $this->template = Template::create([
            'category_id' => $category->id,
            'slug' => 'royal-heritage-wedding',
            'name' => 'Royal Heritage Wedding',
            'is_active' => true,
        ]);

        $this->event = Event::create([
            'user_id' => $this->creator->id,
            'template_id' => $this->template->id,
            'slug' => 'original-slug',
            'title' => 'Original Title',
            'status' => 'draft',
            'payload_data' => [
                'theme' => ['colors' => ['primary' => '#4A1521']],
                'sections' => [],
            ],
        ]);
    }

    public function test_autosave_updates_event_in_database(): void
    {
        $newPayload = [
            'theme' => ['colors' => ['primary' => '#123456']],
            'sections' => [
                ['type' => 'hero_header', 'order' => 1, 'content' => ['title' => 'Updated Title']],
            ],
        ];

        $response = $this->actingAs($this->creator)
            ->postJson("/studio/{$this->event->slug}/autosave", [
                'title' => 'Updated Event Title',
                'primary_date' => '2026-12-25',
                'slug' => 'new-custom-slug',
                'payload_data' => $newPayload,
            ]);

        $response->assertOk()
            ->assertJson([
                'success' => true,
                'slug' => 'new-custom-slug',
                'title' => 'Updated Event Title',
            ]);

        $this->event->refresh();
        $this->assertEquals('Updated Event Title', $this->event->title);
        $this->assertEquals('new-custom-slug', $this->event->slug);
        $this->assertEquals('2026-12-25 00:00:00', $this->event->primary_date->format('Y-m-d H:i:s'));
        $this->assertEquals('#123456', $this->event->payload_data['theme']['colors']['primary']);
    }

    public function test_autosave_with_taken_slug_is_rejected(): void
    {
        $otherEvent = Event::create([
            'user_id' => $this->creator->id,
            'template_id' => $this->template->id,
            'slug' => 'already-taken-slug',
            'title' => 'Other Event',
        ]);

        $response = $this->actingAs($this->creator)
            ->postJson("/studio/{$this->event->slug}/autosave", [
                'slug' => 'already-taken-slug',
                'payload_data' => [],
            ]);

        $response->assertStatus(422)
            ->assertJson([
                'success' => false,
                'slug' => 'original-slug',
            ]);

        $this->event->refresh();
        $this->assertEquals('original-slug', $this->event->slug);
    }

    public function test_unauthorized_user_cannot_autosave(): void
    {
        $otherUser = User::factory()->create([
            'role' => 'creator',
            'approval_status' => 'approved',
        ]);

        $response = $this->actingAs($otherUser)
            ->postJson("/studio/{$this->event->slug}/autosave", [
                'title' => 'Hacked Title',
                'payload_data' => [],
            ]);

        $response->assertForbidden();
    }
}
