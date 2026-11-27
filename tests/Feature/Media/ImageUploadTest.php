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

class ImageUploadTest extends TestCase
{
    use RefreshDatabase;

    protected User $creator;
    protected Event $event;

    protected function setUp(): void
    {
        parent::setUp();
        Storage::fake('public');

        $this->creator = User::factory()->create([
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

    public function test_valid_image_is_converted_to_webp_and_stored(): void
    {
        $file = UploadedFile::fake()->image('test-photo.jpg', 600, 400);

        $response = $this->actingAs($this->creator)
            ->postJson("/studio/{$this->event->slug}/media/upload-image", [
                'image' => $file,
            ]);

        $response->assertOk()
            ->assertJson([
                'success' => true,
                'asset' => [
                    'file_name' => 'test-photo.webp',
                    'width' => 600,
                    'height' => 400,
                ],
            ]);

        $asset = MediaAsset::first();
        $this->assertNotNull($asset);
        $this->assertEquals('image/webp', $asset->mime_type);
        $this->assertEquals('image', $asset->asset_type);
        $this->assertTrue(Storage::disk('public')->exists($asset->file_path));
    }

    public function test_exif_metadata_is_stripped_cleanly(): void
    {
        $file = UploadedFile::fake()->image('exif-photo.jpg', 200, 200);

        $response = $this->actingAs($this->creator)
            ->postJson("/studio/{$this->event->slug}/media/upload-image", [
                'image' => $file,
            ]);

        $response->assertOk();

        $asset = MediaAsset::first();
        $storedFullPath = Storage::disk('public')->path($asset->file_path);

        // Verify that exif_read_data returns false or empty for the re-encoded clean WebP
        if (function_exists('exif_read_data')) {
            $exif = @exif_read_data($storedFullPath);
            $this->assertFalse($exif, 'EXIF data was not stripped from uploaded image.');
        }

        // Verify that WebP file can be decoded cleanly by GD
        $gd = @imagecreatefromwebp($storedFullPath);
        $this->assertNotFalse($gd, 'Stored WebP file is corrupted or unreadable.');
        imagedestroy($gd);
    }

    public function test_image_exceeding_5mb_is_rejected(): void
    {
        // 6MB image
        $oversizedFile = UploadedFile::fake()->create('huge-photo.jpg', 6 * 1024);

        $response = $this->actingAs($this->creator)
            ->postJson("/studio/{$this->event->slug}/media/upload-image", [
                'image' => $oversizedFile,
            ]);

        $response->assertStatus(422);
    }

    public function test_non_image_spoofed_file_is_rejected(): void
    {
        $spoofedFile = UploadedFile::fake()->createWithContent('malicious.jpg', '<?php echo "evil"; ?>');

        $response = $this->actingAs($this->creator)
            ->postJson("/studio/{$this->event->slug}/media/upload-image", [
                'image' => $spoofedFile,
            ]);

        $response->assertStatus(422);
    }
}
