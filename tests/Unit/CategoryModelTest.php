<?php

namespace Tests\Unit;

use App\Models\Category;
use App\Models\Template;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class CategoryModelTest extends TestCase
{
    use RefreshDatabase;

    public function test_category_can_be_created_with_localized_attributes(): void
    {
        $category = Category::create([
            'slug' => 'weddings',
            'name_en' => 'Weddings & Nuptials',
            'name_bn' => 'বিয়ে ও বিবাহ উৎসব',
            'description_en' => 'Traditional wedding ceremonies.',
            'description_bn' => 'ঐতিহ্যবাহী বিয়ের আয়োজন।',
            'display_order' => 1,
            'is_active' => true,
        ]);

        $this->assertDatabaseHas('categories', ['slug' => 'weddings']);

        app()->setLocale('en');
        $this->assertEquals('Weddings & Nuptials', $category->name);
        $this->assertEquals('Traditional wedding ceremonies.', $category->description);

        app()->setLocale('bn');
        $this->assertEquals('বিয়ে ও বিবাহ উৎসব', $category->name);
        $this->assertEquals('ঐতিহ্যবাহী বিয়ের আয়োজন।', $category->description);
    }

    public function test_active_and_ordered_scopes(): void
    {
        Category::create([
            'slug' => 'cat-inactive',
            'name_en' => 'Inactive',
            'name_bn' => 'নিষ্ক্রিয়',
            'display_order' => 1,
            'is_active' => false,
        ]);

        Category::create([
            'slug' => 'cat-2',
            'name_en' => 'Order 2',
            'name_bn' => 'ক্রম ২',
            'display_order' => 2,
            'is_active' => true,
        ]);

        Category::create([
            'slug' => 'cat-1',
            'name_en' => 'Order 1',
            'name_bn' => 'ক্রম ১',
            'display_order' => 1,
            'is_active' => true,
        ]);

        $activeCategories = Category::active()->ordered()->get();

        $this->assertCount(2, $activeCategories);
        $this->assertEquals('cat-1', $activeCategories->first()->slug);
        $this->assertEquals('cat-2', $activeCategories->last()->slug);
    }

    public function test_category_has_many_templates(): void
    {
        $category = Category::create([
            'slug' => 'milestones',
            'name_en' => 'Milestones',
            'name_bn' => 'মাইলফলক',
            'is_active' => true,
        ]);

        Template::create([
            'category_id' => $category->id,
            'slug' => 'template-1',
            'name' => 'Template One',
            'is_active' => true,
        ]);

        $this->assertTrue($category->templates()->exists());
        $this->assertEquals(1, $category->templates->count());
    }
}
