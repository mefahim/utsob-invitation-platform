<?php

namespace Tests\Feature\TemplateEngine;

use App\Models\Category;
use App\Models\Template;
use App\Services\TemplateEngine\SlotComponentRegistry;
use App\Services\TemplateEngine\TemplateEngine;
use App\Services\TemplateEngine\TemplateSchemaValidator;
use App\Services\TemplateEngine\ThemeCompiler;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class TemplateEngineTest extends TestCase
{
    use RefreshDatabase;

    protected TemplateEngine $engine;

    protected function setUp(): void
    {
        parent::setUp();
        $this->engine = new TemplateEngine(
            new TemplateSchemaValidator(),
            new ThemeCompiler(),
            new SlotComponentRegistry()
        );
    }

    public function test_renders_template_with_scoped_css_and_active_slots(): void
    {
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
            'description' => 'Grand royal wedding.',
            'primary_color' => '#4A1521',
            'accent_color' => '#D4AF37',
            'paper_color' => '#FFFDF9',
            'text_color' => '#1A1A24',
            'is_active' => true,
            'is_premium' => false,
            'default_theme' => [
                'colors' => [
                    'primary' => '#4A1521',
                    'secondary' => '#D4AF37',
                    'accent' => '#8E2800',
                    'background' => '#FFFDF9',
                    'surface' => '#FFFFFF',
                    'text_main' => '#1A1A24',
                    'text_muted' => '#6B7280',
                ],
            ],
            'manifest_schema' => [
                'id' => 'royal-heritage-wedding',
                'name' => 'Royal Heritage Wedding',
                'version' => '1.0.0',
                'supported_locales' => ['en', 'bn'],
                'supported_slots' => [
                    ['type' => 'envelope_reveal'],
                    ['type' => 'hero_header'],
                    ['type' => 'countdown_timer'],
                ],
            ],
        ]);

        $result = $this->engine->render($template, [
            'sections' => [
                [
                    'type' => 'envelope_reveal',
                    'order' => 1,
                    'enabled' => true,
                    'content' => ['wax_monogram' => 'উ'],
                ],
                [
                    'type' => 'hero_header',
                    'order' => 2,
                    'enabled' => true,
                    'content' => [
                        'title' => 'Tahmid & Anika',
                        'honorees' => 'Tahmid Rahman & Anika Tabassum',
                        'date' => 'Friday, December 18, 2026',
                        'venue' => 'Sena Malancha, Dhaka',
                    ],
                ],
                [
                    'type' => 'countdown_timer',
                    'order' => 3,
                    'enabled' => false, // disabled section
                    'content' => ['target_date' => '2026-12-18T18:00:00'],
                ],
            ],
        ]);

        $this->assertArrayHasKey('html', $result);
        $this->assertArrayHasKey('css_variables', $result);
        $this->assertArrayHasKey('inline_style', $result);
        $this->assertArrayHasKey('render_time_ms', $result);

        // Check Scoped Container and Styles
        $this->assertStringContainsString('class="utsob-theme-scope"', $result['html']);
        $this->assertStringContainsString('--utsob-color-primary: #4A1521;', $result['css_variables']);
        $this->assertStringContainsString('class="utsob-template-canvas"', $result['html']);

        // Check active slots rendered
        $this->assertStringContainsString('utsob-slot-envelope', $result['html']);
        $this->assertStringContainsString('Tahmid Rahman &amp; Anika Tabassum', $result['html']);

        // Check disabled countdown is omitted
        $this->assertStringNotContainsString('countdown-grid', $result['html']);
    }

    public function test_gracefully_skips_unknown_slot_type(): void
    {
        $category = Category::create([
            'slug' => 'test-cat',
            'name_en' => 'Test',
            'name_bn' => 'টেস্ট',
            'display_order' => 1,
            'is_active' => true,
        ]);

        $template = Template::create([
            'category_id' => $category->id,
            'slug' => 'test-template',
            'name' => 'Test Template',
            'is_active' => true,
        ]);

        $result = $this->engine->render($template, [
            'sections' => [
                [
                    'type' => 'completely_unknown_slot_type_xyz',
                    'order' => 1,
                    'enabled' => true,
                    'content' => ['foo' => 'bar'],
                ],
                [
                    'type' => 'hero_header',
                    'order' => 2,
                    'enabled' => true,
                    'content' => ['title' => 'Valid Section'],
                ],
            ],
        ]);

        $this->assertNotEmpty($result['html']);
        $this->assertStringContainsString('Valid Section', $result['html']);
    }

    public function test_sub_25ms_performance_benchmark(): void
    {
        $category = Category::create([
            'slug' => 'weddings',
            'name_en' => 'Weddings',
            'name_bn' => 'বিয়ে',
            'display_order' => 1,
            'is_active' => true,
        ]);

        $template = Template::create([
            'category_id' => $category->id,
            'slug' => 'benchmark-template',
            'name' => 'Benchmark Template',
            'is_active' => true,
            'default_theme' => [
                'colors' => [
                    'primary' => '#4A1521',
                    'secondary' => '#D4AF37',
                    'accent' => '#8E2800',
                    'background' => '#FFFDF9',
                    'surface' => '#FFFFFF',
                    'text_main' => '#1A1A24',
                    'text_muted' => '#6B7280',
                ],
            ],
        ]);

        $payload = [
            'sections' => [
                ['type' => 'envelope_reveal', 'order' => 1, 'content' => []],
                ['type' => 'hero_header', 'order' => 2, 'content' => ['title' => 'Speed Test']],
                ['type' => 'countdown_timer', 'order' => 3, 'content' => ['target_date' => '2026-12-31']],
                ['type' => 'multi_itinerary', 'order' => 4, 'content' => []],
                ['type' => 'rsvp_form', 'order' => 5, 'content' => []],
                ['type' => 'guestbook_wall', 'order' => 6, 'content' => []],
            ],
        ];

        // Warm up blade view compilation
        $this->engine->render($template, $payload);

        // Benchmark runs
        $times = [];
        for ($i = 0; $i < 5; $i++) {
            $benchmarkResult = $this->engine->render($template, $payload);
            $times[] = $benchmarkResult['render_time_ms'];
        }
        $avgMs = array_sum($times) / count($times);

        $this->assertLessThan(25.0, $avgMs, "Average render time ({$avgMs}ms) exceeded 25ms SLA.");
    }

    public function test_all_six_seeded_templates_render_successfully(): void
    {
        $this->seed(\Database\Seeders\CategorySeeder::class);
        $this->seed(\Database\Seeders\TemplateSeeder::class);

        $templates = Template::all();
        $this->assertGreaterThanOrEqual(6, $templates->count());

        // Warm up Blade view cache on first template
        $this->engine->render($templates->first());

        foreach ($templates as $template) {
            $result = $this->engine->render($template);
            $this->assertNotEmpty($result['html'], "Template '{$template->slug}' produced empty HTML.");
            $this->assertStringContainsString('utsob-theme-scope', $result['html']);
            $this->assertStringContainsString('utsob-template-canvas', $result['html']);
            $this->assertLessThan(50.0, $result['render_time_ms']);
        }
    }
}
