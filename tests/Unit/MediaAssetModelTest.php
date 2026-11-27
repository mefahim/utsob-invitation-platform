<?php

namespace Tests\Unit;

use App\Models\Category;
use App\Models\Event;
use App\Models\MediaAsset;
use App\Models\Template;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class MediaAssetModelTest extends TestCase
{
    use RefreshDatabase;

    public function test_media_asset_can_be_created_with_attributes_and_url(): void
    {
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
            'slug' => 'test-tmpl',
            'name' => 'Test',
            'is_active' => true,
        ]);

        $event = Event::create([
            'user_id' => $user->id,
            'template_id' => $template->id,
            'slug' => 'test-event',
            'title' => 'Test Event',
        ]);

        $asset = MediaAsset::create([
            'event_id' => $event->id,
            'user_id' => $user->id,
            'file_name' => 'celebration-photo.webp',
            'disk' => 'public',
            'file_path' => 'media/images/2026/11/photo.webp',
            'mime_type' => 'image/webp',
            'file_size_bytes' => 150000,
            'width' => 1200,
            'height' => 800,
            'asset_type' => 'image',
        ]);

        $this->assertDatabaseHas('media_assets', [
            'id' => $asset->id,
            'mime_type' => 'image/webp',
            'asset_type' => 'image',
        ]);

        $this->assertTrue($asset->isImage());
        $this->assertFalse($asset->isAudio());
        $this->assertEquals($user->id, $asset->user->id);
        $this->assertEquals($event->id, $asset->event->id);
        $this->assertStringContainsString('media/images/2026/11/photo.webp', $asset->url);
    }
}
