<?php

namespace Tests\Feature\Admin;

use App\Models\Category;
use App\Models\Template;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AdminTemplateAndCategoryTest extends TestCase
{
    use RefreshDatabase;

    public function test_admin_can_create_template_with_valid_json_manifest_and_theme(): void
    {
        $admin = User::factory()->create([
            'role' => 'superadmin',
            'approval_status' => 'approved',
        ]);

        $category = Category::create([
            'slug' => 'weddings-'.uniqid(),
            'name_en' => 'Weddings',
            'name_bn' => 'বিয়ে',
            'display_order' => 1,
            'is_active' => true,
        ]);

        $response = $this->actingAs($admin)
            ->withSession(['admin_mfa_verified' => true])
            ->post('/admin/templates', [
                'category_id' => $category->id,
                'name' => 'Celestial Midnight Gold',
                'slug' => 'celestial-midnight-gold',
                'version' => '1.0.0',
                'description' => 'Astronomical luxury celebration template.',
                'manifest_schema' => json_encode(['slots' => ['envelope-reveal', 'hero-header']]),
                'default_theme' => json_encode(['primary' => '#1A1A24', 'secondary' => '#D4AF37']),
                'is_active' => '1',
            ]);

        $response->assertRedirect(route('admin.templates.index'));
        $this->assertDatabaseHas('templates', [
            'slug' => 'celestial-midnight-gold',
            'name' => 'Celestial Midnight Gold',
        ]);

        $this->assertDatabaseHas('audit_logs', [
            'action' => 'template.created',
        ]);
    }

    public function test_admin_cannot_save_template_with_malformed_json(): void
    {
        $admin = User::factory()->create([
            'role' => 'superadmin',
            'approval_status' => 'approved',
        ]);

        $category = Category::create([
            'slug' => 'weddings-'.uniqid(),
            'name_en' => 'Weddings',
            'name_bn' => 'বিয়ে',
            'display_order' => 1,
            'is_active' => true,
        ]);

        $response = $this->actingAs($admin)
            ->withSession(['admin_mfa_verified' => true])
            ->post('/admin/templates', [
                'category_id' => $category->id,
                'name' => 'Broken JSON Template',
                'slug' => 'broken-json',
                'version' => '1.0.0',
                'manifest_schema' => '{not a valid json}',
                'default_theme' => json_encode(['primary' => '#000']),
            ]);

        $response->assertSessionHasErrors('manifest_schema');
    }

    public function test_admin_can_toggle_template_active_status(): void
    {
        $admin = User::factory()->create([
            'role' => 'admin',
            'approval_status' => 'approved',
        ]);

        $category = Category::create([
            'slug' => 'weddings-'.uniqid(),
            'name_en' => 'Weddings',
            'name_bn' => 'বিয়ে',
            'display_order' => 1,
            'is_active' => true,
        ]);

        $template = Template::create([
            'category_id' => $category->id,
            'slug' => 'tmpl-toggle-'.uniqid(),
            'name' => 'Toggle Template',
            'version' => '1.0.0',
            'manifest_schema' => ['slots' => ['envelope-reveal']],
            'default_theme' => ['primary' => '#4A1521'],
            'is_active' => true,
        ]);

        $response = $this->actingAs($admin)
            ->withSession(['admin_mfa_verified' => true])
            ->post("/admin/templates/{$template->id}/toggle");

        $response->assertRedirect();
        $this->assertFalse($template->fresh()->is_active);

        $this->assertDatabaseHas('audit_logs', [
            'action' => 'template.toggled',
            'target_id' => $template->id,
        ]);
    }

    public function test_admin_can_create_and_update_category(): void
    {
        $admin = User::factory()->create([
            'role' => 'superadmin',
            'approval_status' => 'approved',
        ]);

        $response = $this->actingAs($admin)
            ->withSession(['admin_mfa_verified' => true])
            ->post('/admin/categories', [
                'name_en' => 'Sangeet & Mehendi',
                'name_bn' => 'সঙ্গীত ও মেহেন্দি',
                'slug' => 'sangeet-mehendi',
                'display_order' => 5,
                'icon_name' => 'music',
                'is_active' => '1',
            ]);

        $response->assertRedirect(route('admin.categories.index'));
        $this->assertDatabaseHas('categories', [
            'slug' => 'sangeet-mehendi',
            'name_en' => 'Sangeet & Mehendi',
        ]);

        $category = Category::where('slug', 'sangeet-mehendi')->first();

        // Update category
        $updateResponse = $this->actingAs($admin)
            ->withSession(['admin_mfa_verified' => true])
            ->put("/admin/categories/{$category->id}", [
                'name_en' => 'Sangeet & Mehendi Night',
                'name_bn' => 'সঙ্গীত ও মেহেন্দি সন্ধ্যা',
                'slug' => 'sangeet-mehendi',
                'display_order' => 6,
                'is_active' => '1',
            ]);

        $updateResponse->assertRedirect(route('admin.categories.index'));
        $this->assertEquals('Sangeet & Mehendi Night', $category->fresh()->name_en);
    }
}
