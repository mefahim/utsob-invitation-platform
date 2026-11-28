<?php

namespace Tests\Feature\TemplateEngine;

use App\Models\Category;
use App\Models\Event;
use App\Models\Template;
use App\Models\User;
use App\Services\TemplateEngine\TemplateEngine;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class Birthday1TemplateTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(\Database\Seeders\CategorySeeder::class);
        $this->seed(\Database\Seeders\TemplateSeeder::class);
    }

    public function test_birthday_1_template_is_seeded_and_active(): void
    {
        $template = Template::where('slug', 'birthday-1')->first();

        $this->assertNotNull($template);
        $this->assertTrue($template->is_active);
        $this->assertEquals('Vintage Birthday Epistle', $template->name);
        $this->assertEquals('birthdays', $template->category->slug);
        $this->assertFileExists(public_path('templates/birthday_1/cover.jpg'));
        $this->assertFileExists(public_path('templates/birthday_1/envelope.webp'));
        $this->assertFileExists(public_path('templates/birthday_1/music.mp3'));
    }

    public function test_template_engine_renders_birthday_1_with_high_fidelity_dom(): void
    {
        $engine = app(TemplateEngine::class);
        $result = $engine->render('birthday-1');

        $this->assertIsArray($result);
        $this->assertArrayHasKey('html', $result);
        $html = $result['html'];

        // 1. Cover & Ribbon Pull Interaction
        $this->assertStringContainsString('sc-cover', $html);
        $this->assertStringContainsString('pull-zone', $html);
        $this->assertStringContainsString('pull-arrow', $html);
        $this->assertStringContainsString('cover-for', $html);

        // 2. Polaroid Candle & Blow Interaction
        $this->assertStringContainsString('sc-wish', $html);
        $this->assertStringContainsString('pola-big', $html);
        $this->assertStringContainsString('pola-win', $html);
        $this->assertStringContainsString('hold', $html);
        $this->assertStringContainsString('wish-note', $html);

        // 3. Hero Section & Title Box
        $this->assertStringContainsString('s-title', $html);
        $this->assertStringContainsString('t-bow', $html);
        $this->assertStringContainsString('t-happy', $html);
        $this->assertStringContainsString('t-under', $html);
        $this->assertStringContainsString('t-seal', $html);

        // 4. Memory Spread & Milestone Counter
        $this->assertStringContainsString('s-memories', $html);
        $this->assertStringContainsString('spread', $html);
        $this->assertStringContainsString('stamp-card', $html);
        $this->assertStringContainsString('postmark', $html);

        // 5. Letter on Parchment & Fountain Pen Nib
        $this->assertStringContainsString('s-letters', $html);
        $this->assertStringContainsString('lpage', $html);
        $this->assertStringContainsString('env-seal', $html);
        $this->assertStringContainsString('pen-nib.png', $html);

        // 6. Open-When Envelopes
        $this->assertStringContainsString('ow-row', $html);
        $this->assertStringContainsString('owe', $html);

        // 7. Hanging Clothespin Tags
        $this->assertStringContainsString('s-notes', $html);
        $this->assertStringContainsString('clothespin.webp', $html);

        // 8. Peel-Off Gift Tickets
        $this->assertStringContainsString('s-gifts', $html);
        $this->assertStringContainsString('ticket', $html);
        $this->assertStringContainsString('sticker', $html);

        // 9. Reply Notecard & Envelope Flying
        $this->assertStringContainsString('s-reply', $html);
        $this->assertStringContainsString('card-form', $html);
        $this->assertStringContainsString('r-bouquet', $html);

        // 10. Floating Music Player
        $this->assertStringContainsString('music.mp3', $html);
        $this->assertStringContainsString('music__toggle', $html);
    }

    public function test_template_preview_route_renders_birthday_1_successfully(): void
    {
        $response = $this->get(route('templates.preview', ['slug' => 'birthday-1']));

        $response->assertOk();
        $response->assertSee('Vintage Birthday Epistle');
        $response->assertSee('Birthday Celebrations');
    }

    public function test_public_event_route_renders_birthday_1_invitation(): void
    {
        $user = User::factory()->create(['approval_status' => 'approved']);
        $template = Template::where('slug', 'birthday-1')->first();

        $event = Event::create([
            'user_id' => $user->id,
            'template_id' => $template->id,
            'slug' => 'nusrat-25th-birthday',
            'title' => 'নুসরাত-এর ২৫তম শুভ জন্মদিন',
            'status' => 'published',
            'published_at' => now(),
            'payload_data' => [
                'data' => [
                    'to' => 'নুসরাত',
                    'from' => 'রাহাত',
                    'birthday' => '2026-11-02',
                    'age' => '২৫',
                    'dedication' => 'আমার সবচেয়ে ভালোবাসার মানুষটাকে',
                ],
            ],
        ]);

        $response = $this->get("/e/{$event->slug}");

        $response->assertOk();
        $response->assertSee('নুসরাত');
        $response->assertSee('রাহাত');
        $response->assertSee('sc-cover');
        $response->assertSee('sc-wish');
        $response->assertSee('s-letters');
    }
}
