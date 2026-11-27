<?php

namespace Tests\Unit;

use App\Models\Category;
use App\Models\Event;
use App\Models\Template;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class EventModelTest extends TestCase
{
    use RefreshDatabase;

    public function test_event_can_be_created_with_json_payload_and_relations(): void
    {
        $user = User::factory()->create([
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

        $payload = [
            'theme' => ['colors' => ['primary' => '#4A1521']],
            'sections' => [
                ['type' => 'hero_header', 'order' => 1, 'content' => ['title' => 'Celebration']],
            ],
        ];

        $event = Event::create([
            'user_id' => $user->id,
            'template_id' => $template->id,
            'slug' => 'tahmid-anika-wedding',
            'title' => 'Tahmid & Anika Wedding',
            'primary_date' => '2026-12-18 19:00:00',
            'timezone' => 'Asia/Dhaka',
            'status' => 'draft',
            'payload_data' => $payload,
        ]);

        $this->assertDatabaseHas('events', [
            'slug' => 'tahmid-anika-wedding',
            'status' => 'draft',
        ]);

        $this->assertTrue($event->isDraft());
        $this->assertFalse($event->isPublished());
        $this->assertEquals($user->id, $event->user->id);
        $this->assertEquals($template->id, $event->template->id);
        $this->assertIsArray($event->payload_data);
        $this->assertEquals('#4A1521', $event->payload_data['theme']['colors']['primary']);
    }

    public function test_generate_unique_slug_creates_clean_kebab_slug(): void
    {
        $slug = Event::generateUniqueSlug('Tahmid & Anika Wedding 2026!');
        $this->assertEquals('tahmid-anika-wedding-2026', $slug);
    }

    public function test_generate_unique_slug_avoids_collisions(): void
    {
        $user = User::factory()->create();
        $category = Category::create([
            'slug' => 'weddings',
            'name_en' => 'Weddings',
            'name_bn' => 'বিয়ে',
            'display_order' => 1,
            'is_active' => true,
        ]);
        $template = Template::create([
            'category_id' => $category->id,
            'slug' => 'test-tmpl',
            'name' => 'Test',
            'is_active' => true,
        ]);

        Event::create([
            'user_id' => $user->id,
            'template_id' => $template->id,
            'slug' => 'my-celebration',
            'title' => 'My Celebration',
        ]);

        $newSlug = Event::generateUniqueSlug('My Celebration');
        $this->assertNotEquals('my-celebration', $newSlug);
        $this->assertStringStartsWith('my-celebration-', $newSlug);
    }
}
