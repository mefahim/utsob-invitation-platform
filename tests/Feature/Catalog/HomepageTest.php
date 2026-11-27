<?php

namespace Tests\Feature\Catalog;

use App\Models\Category;
use App\Models\Template;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class HomepageTest extends TestCase
{
    use RefreshDatabase;

    public function test_homepage_can_be_rendered(): void
    {
        $category = Category::create([
            'slug' => 'weddings',
            'name_en' => 'Wedding & Nuptials',
            'name_bn' => 'বিয়ে ও বিবাহ উৎসব',
            'display_order' => 1,
            'is_active' => true,
        ]);

        $template = Template::create([
            'category_id' => $category->id,
            'slug' => 'royal-heritage-wedding',
            'name' => 'Royal Heritage & Golden Arch',
            'version' => '1.0.0',
            'description' => 'Opulent royal wedding suite with hand-drawn golden arch motifs.',
            'is_active' => true,
        ]);

        $response = $this->get('/');

        $response->assertStatus(200);
        $response->assertSee('UTSOB');
        $response->assertSee('Life’s Greatest Moments Deserve More Than a Text Message');
        $response->assertSee('Wedding &amp; Nuptials', false);
        $response->assertSee('Royal Heritage &amp; Golden Arch', false);
        $response->assertSee(route('templates.index'));
        $response->assertSee(route('register'));
    }

    public function test_homepage_shows_categories_in_display_order(): void
    {
        Category::create([
            'slug' => 'second',
            'name_en' => 'Second Category',
            'name_bn' => 'দ্বিতীয় ক্যাটাগরি',
            'display_order' => 2,
            'is_active' => true,
        ]);

        Category::create([
            'slug' => 'first',
            'name_en' => 'First Category',
            'name_bn' => 'প্রথম ক্যাটাগরি',
            'display_order' => 1,
            'is_active' => true,
        ]);

        $response = $this->get('/');

        $response->assertStatus(200);
        $response->assertSeeInOrder(['First Category', 'Second Category']);
    }
}
