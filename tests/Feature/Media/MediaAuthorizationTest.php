<?php

namespace Tests\Feature\Media;

use App\Models\Category;
use App\Models\Event;
use App\Models\MediaAsset;
use App\Models\Template;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class MediaAuthorizationTest extends TestCase
{
    use RefreshDatabase;

    protected User $creator;
    protected User $otherCreator;
    protected Event $event;

    protected function setUp(): void
    {
        parent::setUp();
        Storage::fake('public');

        $this->creator = User::factory()->create([
            'role' => 'creator',
            'approval_status' => 'approved',
        ]);

        $this->otherCreator = User::factory()->create([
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
            'user_id' => $this->creator->id,
            'template_id' => $template->id,
            'slug' => 'tahmid-wedding',
            'title' => 'Tahmid & Anika Wedding',
            'status' => 'draft',
        ]);
    }

    public function test_guest_cannot_upload_media(): void
    {
        $file = UploadedFile::fake()->image('photo.jpg');

        $response = $this->postJson("/studio/{$this->event->slug}/media/upload-image", [
            'image' => $file,
        ]);

        $response->assertUnauthorized();
    }

    public function test_creator_cannot_upload_to_another_creators_event(): void
    {
        $file = UploadedFile::fake()->image('photo.jpg');

        $response = $this->actingAs($this->otherCreator)
            ->postJson("/studio/{$this->event->slug}/media/upload-image", [
                'image' => $file,
            ]);

        $response->assertForbidden();
    }

    public function test_creator_can_delete_their_own_media_asset(): void
    {
        $asset = MediaAsset::create([
            'event_id' => $this->event->id,
            'user_id' => $this->creator->id,
            'file_name' => 'photo.webp',
            'disk' => 'public',
            'file_path' => 'media/images/2026/11/photo.webp',
            'mime_type' => 'image/webp',
            'file_size_bytes' => 1000,
            'asset_type' => 'image',
        ]);

        Storage::disk('public')->put('media/images/2026/11/photo.webp', 'dummy');

        $response = $this->actingAs($this->creator)
            ->deleteJson("/studio/{$this->event->slug}/media/{$asset->id}");

        $response->assertOk()
            ->assertJson([
                'success' => true,
            ]);

        $this->assertSoftDeleted('media_assets', ['id' => $asset->id]);
    }

    public function test_creator_cannot_delete_another_creators_media_asset(): void
    {
        $asset = MediaAsset::create([
            'event_id' => $this->event->id,
            'user_id' => $this->creator->id,
            'file_name' => 'photo.webp',
            'disk' => 'public',
            'file_path' => 'media/images/2026/11/photo.webp',
            'mime_type' => 'image/webp',
            'file_size_bytes' => 1000,
            'asset_type' => 'image',
        ]);

        $response = $this->actingAs($this->otherCreator)
            ->deleteJson("/studio/{$this->event->slug}/media/{$asset->id}");

        $response->assertForbidden();
    }
}
