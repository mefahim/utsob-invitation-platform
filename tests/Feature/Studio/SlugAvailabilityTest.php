<?php

namespace Tests\Feature\Studio;

use App\Models\Category;
use App\Models\Event;
use App\Models\Template;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class SlugAvailabilityTest extends TestCase
{
    use RefreshDatabase;

    public function test_available_slug_returns_true(): void
    {
        $response = $this->getJson('/api/slugs/check?slug=tahmid-anika-wedding');

        $response->assertOk()
            ->assertJson([
                'valid' => true,
                'available' => true,
                'normalized' => 'tahmid-anika-wedding',
            ]);
    }

    public function test_slug_shorter_than_3_characters_fails(): void
    {
        $response = $this->getJson('/api/slugs/check?slug=ab');

        $response->assertOk()
            ->assertJson([
                'valid' => false,
                'available' => false,
            ]);
    }

    public function test_slug_with_invalid_characters_fails(): void
    {
        $response = $this->getJson('/api/slugs/check?slug=wedding_celebration!');

        $response->assertOk()
            ->assertJson([
                'valid' => false,
                'available' => false,
            ]);
    }

    public function test_reserved_slug_is_rejected(): void
    {
        $reservedWords = ['admin', 'api', 'login', 'register', 'dashboard', 'studio', 'templates', 'terms'];

        foreach ($reservedWords as $word) {
            $response = $this->getJson("/api/slugs/check?slug={$word}");
            $response->assertOk()
                ->assertJson([
                    'valid' => true,
                    'available' => false,
                ]);
        }
    }

    public function test_existing_slug_collision_is_rejected(): void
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

        $event = Event::create([
            'user_id' => $user->id,
            'template_id' => $template->id,
            'slug' => 'occupied-slug',
            'title' => 'Occupied Event',
        ]);

        // Same slug checked without exclude ID
        $response = $this->getJson('/api/slugs/check?slug=occupied-slug');
        $response->assertOk()
            ->assertJson([
                'valid' => true,
                'available' => false,
            ]);

        // Same slug checked with its own exclude ID is allowed
        $responseWithExclude = $this->getJson("/api/slugs/check?slug=occupied-slug&event_id={$event->id}");
        $responseWithExclude->assertOk()
            ->assertJson([
                'valid' => true,
                'available' => true,
            ]);
    }
}
