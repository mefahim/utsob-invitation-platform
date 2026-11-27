<?php

namespace Tests\Unit;

use App\Models\Category;
use App\Models\Template;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class TemplateModelTest extends TestCase
{
    use RefreshDatabase;

    public function test_template_casts_json_attributes_correctly(): void
    {
        $category = Category::create([
            'slug' => 'weddings',
            'name_en' => 'Weddings',
            'name_bn' => 'বিয়ে',
            'is_active' => true,
        ]);

        $manifest = [
            'slots' => ['EnvelopeReveal', 'HeroHeader'],
            'has_audio' => true,
        ];

        $theme = [
            'primary_color' => '#4A1521',
            'accent_color' => '#D4AF37',
        ];

        $template = Template::create([
            'category_id' => $category->id,
            'slug' => 'royal-heritage',
            'name' => 'Royal Heritage',
            'manifest_schema' => $manifest,
            'default_theme' => $theme,
            'is_active' => true,
        ]);

        $fresh = $template->fresh();

        $this->assertIsArray($fresh->manifest_schema);
        $this->assertEquals(['EnvelopeReveal', 'HeroHeader'], $fresh->manifest_schema['slots']);
        $this->assertTrue($fresh->manifest_schema['has_audio']);
        $this->assertEquals('#4A1521', $fresh->default_theme['primary_color']);
        $this->assertEquals($category->id, $fresh->category->id);
    }

    public function test_template_active_scope_filters_inactive(): void
    {
        $category = Category::create([
            'slug' => 'test-cat',
            'name_en' => 'Test',
            'name_bn' => 'টেস্ট',
            'is_active' => true,
        ]);

        Template::create([
            'category_id' => $category->id,
            'slug' => 'active-tmpl',
            'name' => 'Active Template',
            'is_active' => true,
        ]);

        Template::create([
            'category_id' => $category->id,
            'slug' => 'inactive-tmpl',
            'name' => 'Inactive Template',
            'is_active' => false,
        ]);

        $active = Template::active()->get();

        $this->assertCount(1, $active);
        $this->assertEquals('active-tmpl', $active->first()->slug);
    }
}
