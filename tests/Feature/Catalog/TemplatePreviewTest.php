<?php

namespace Tests\Feature\Catalog;

use App\Models\Category;
use App\Models\Template;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class TemplatePreviewTest extends TestCase
{
    use RefreshDatabase;

    public function test_interactive_preview_renders_iphone_15_sandbox(): void
    {
        $category = Category::create([
            'slug' => 'weddings',
            'name_en' => 'Wedding & Nuptials',
            'name_bn' => 'বিয়ে ও বিবাহ উৎসব',
            'is_active' => true,
        ]);

        $template = Template::create([
            'category_id' => $category->id,
            'slug' => 'royal-heritage-wedding',
            'name' => 'Royal Heritage & Golden Arch',
            'version' => '1.0.0',
            'description' => 'Opulent royal wedding suite with golden arches.',
            'default_theme' => [
                'primary_color' => '#4A1521',
                'accent_color' => '#D4AF37',
                'paper_color' => '#FFFDF9',
                'sample_event' => [
                    'title' => 'Tania & Farhan’s Royal Wedding',
                    'honorees' => 'Tania Sultana & Farhan Ahmed',
                    'date' => 'Friday, December 18, 2026',
                    'venue' => 'Radisson Blu Dhaka',
                ],
            ],
            'is_active' => true,
        ]);

        $response = $this->get('/templates/royal-heritage-wedding/preview');

        $response->assertStatus(200);
        $response->assertSee('Royal Heritage &amp; Golden Arch', false);
        $response->assertSee('Interactive iPhone 15 Sandbox');
        $response->assertSee('Tania &amp; Farhan’s Royal Wedding', false);
        $response->assertSee('Radisson Blu Dhaka');
        $response->assertSee('Tap to Open Seal');
    }

    public function test_non_existent_template_preview_returns_404(): void
    {
        $response = $this->get('/templates/non-existent-template/preview');

        $response->assertStatus(404);
    }

    public function test_inactive_template_preview_returns_404(): void
    {
        $category = Category::create([
            'slug' => 'test-cat',
            'name_en' => 'Test',
            'name_bn' => 'টেস্ট',
            'is_active' => true,
        ]);

        Template::create([
            'category_id' => $category->id,
            'slug' => 'draft-template',
            'name' => 'Draft Template',
            'is_active' => false,
        ]);

        $response = $this->get('/templates/draft-template/preview');

        $response->assertStatus(404);
    }
}
