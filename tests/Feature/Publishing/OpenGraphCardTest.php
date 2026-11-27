<?php

namespace Tests\Feature\Publishing;

use App\Models\Category;
use App\Models\Event;
use App\Models\Template;
use App\Models\User;
use App\Services\Publishing\OpenGraphCardGenerator;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class OpenGraphCardTest extends TestCase
{
    use RefreshDatabase;

    protected Event $event;
    protected OpenGraphCardGenerator $generator;

    protected function setUp(): void
    {
        parent::setUp();
        Storage::fake('public');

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

        $this->event = Event::create([
            'user_id' => $user->id,
            'template_id' => $template->id,
            'slug' => 'og-test-event',
            'title' => 'Tahmid & Anika Wedding',
            'primary_date' => now()->addDays(30),
            'status' => 'draft',
            'payload_data' => [
                'theme' => [
                    'colors' => [
                        'primary' => '#4A1521',
                        'accent' => '#D4AF37',
                    ],
                ],
                'sections' => [
                    [
                        'type' => 'hero_header',
                        'content' => [
                            'title' => 'Tahmid & Anika Wedding',
                            'title_bn' => 'তাহমিদ ও অনিকার শুভ বিবাহ',
                            'honorees' => 'Tahmid Rahman & Anika Tabassum',
                            'date' => 'Friday, December 18, 2026',
                            'venue' => 'Grand Ballroom, Dhaka',
                        ],
                    ],
                ],
            ],
        ]);

        $this->generator = new OpenGraphCardGenerator();
    }

    public function test_generator_creates_1200x630_jpeg_image(): void
    {
        $url = $this->generator->generate($this->event);

        $this->assertStringContainsString('og-test-event.jpg', $url);

        $filePath = storage_path("app/public/media/og/{$this->event->slug}.jpg");
        $this->assertFileExists($filePath);

        $imageInfo = getimagesize($filePath);
        $this->assertNotFalse($imageInfo);
        $this->assertEquals(1200, $imageInfo[0], 'Card width must be exactly 1200px.');
        $this->assertEquals(630, $imageInfo[1], 'Card height must be exactly 630px.');
        $this->assertEquals('image/jpeg', $imageInfo['mime']);
    }

    public function test_generator_handles_minimal_or_empty_event_data_gracefully(): void
    {
        $minimalEvent = new Event([
            'title' => '',
            'slug' => 'empty-test-slug',
            'payload_data' => [],
        ]);

        $url = $this->generator->generate($minimalEvent);

        $filePath = storage_path("app/public/media/og/empty-test-slug.jpg");
        $this->assertFileExists($filePath);

        $imageInfo = getimagesize($filePath);
        $this->assertEquals(1200, $imageInfo[0]);
        $this->assertEquals(630, $imageInfo[1]);
    }
}
