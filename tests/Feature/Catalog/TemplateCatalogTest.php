<?php

namespace Tests\Feature\Catalog;

use App\Models\Category;
use App\Models\Template;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class TemplateCatalogTest extends TestCase
{
    use RefreshDatabase;

    public function test_catalog_can_be_rendered(): void
    {
        $response = $this->get('/templates');

        $response->assertStatus(200);
        $response->assertSee('Templates');
    }

    public function test_catalog_can_be_filtered_by_category(): void
    {
        $weddingCat = Category::create([
            'slug' => 'weddings',
            'name_en' => 'Wedding & Nuptials',
            'name_bn' => 'বিয়ে ও বিবাহ উৎসব',
            'is_active' => true,
        ]);

        $birthdayCat = Category::create([
            'slug' => 'birthdays',
            'name_en' => 'Birthday Celebrations',
            'name_bn' => 'জন্মদিন উদযাপন',
            'is_active' => true,
        ]);

        $weddingTemplate = Template::create([
            'category_id' => $weddingCat->id,
            'slug' => 'wedding-luxury',
            'name' => 'Royal Wedding Suite',
            'is_active' => true,
        ]);

        $birthdayTemplate = Template::create([
            'category_id' => $birthdayCat->id,
            'slug' => 'birthday-cake',
            'name' => 'Kids Birthday Party',
            'is_active' => true,
        ]);

        $response = $this->get('/templates/weddings');

        $response->assertStatus(200);
        $response->assertSee('Royal Wedding Suite');
        $response->assertDontSee('Kids Birthday Party');
    }

    public function test_invalid_category_slug_defaults_to_all_with_warning(): void
    {
        $response = $this->get('/templates/non-existent-category');

        $response->assertStatus(200);
        $response->assertSessionHas('warning');
        $response->assertSee('Showing all celebration designs');
    }

    public function test_inactive_templates_are_hidden_from_catalog(): void
    {
        $category = Category::create([
            'slug' => 'weddings',
            'name_en' => 'Wedding',
            'name_bn' => 'বিয়ে',
            'is_active' => true,
        ]);

        Template::create([
            'category_id' => $category->id,
            'slug' => 'hidden-design',
            'name' => 'Secret Unpublished Design',
            'is_active' => false,
        ]);

        $response = $this->get('/templates');

        $response->assertStatus(200);
        $response->assertDontSee('Secret Unpublished Design');
    }

    public function test_search_query_filters_templates_by_name(): void
    {
        $category = Category::create([
            'slug' => 'general',
            'name_en' => 'General',
            'name_bn' => 'সাধারণ',
            'is_active' => true,
        ]);

        Template::create([
            'category_id' => $category->id,
            'slug' => 'golden-arch',
            'name' => 'Golden Arch Elegance',
            'is_active' => true,
        ]);

        Template::create([
            'category_id' => $category->id,
            'slug' => 'silver-glow',
            'name' => 'Silver Glow Minimal',
            'is_active' => true,
        ]);

        $response = $this->get('/templates?q=Golden');

        $response->assertStatus(200);
        $response->assertSee('Golden Arch Elegance');
        $response->assertDontSee('Silver Glow Minimal');
    }
}
