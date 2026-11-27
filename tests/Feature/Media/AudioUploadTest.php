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

class AudioUploadTest extends TestCase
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

    public function test_ambient_library_endpoint_returns_curated_tracks(): void
    {
        $response = $this->getJson('/api/media/ambient-library');

        $response->assertOk()
            ->assertJson([
                'success' => true,
            ])
            ->assertJsonStructure([
                'tracks' => [
                    '*' => ['id', 'title', 'title_bn', 'category', 'preview_url'],
                ],
            ]);

        $tracks = $response->json('tracks');
        $this->assertGreaterThanOrEqual(3, count($tracks));
    }

    public function test_valid_mp3_audio_upload_is_accepted_and_stored(): void
    {
        // Create fake MP3 with valid ID3v2 header
        $mp3Header = "ID3\x04\x00\x00\x00\x00\x00\x00" . str_repeat("\xFF\xFB\x90\x00", 100);
        $file = UploadedFile::fake()->createWithContent('celebration-song.mp3', $mp3Header);

        $response = $this->actingAs($this->creator)
            ->postJson("/studio/{$this->event->slug}/media/upload-audio", [
                'audio' => $file,
            ]);

        $response->assertOk()
            ->assertJson([
                'success' => true,
                'asset' => [
                    'file_name' => 'celebration-song.mp3',
                ],
            ]);

        $asset = MediaAsset::where('asset_type', 'audio')->first();
        $this->assertNotNull($asset);
        $this->assertEquals('audio', $asset->asset_type);
        $this->assertTrue(Storage::disk('public')->exists($asset->file_path));
    }

    public function test_corrupted_audio_file_is_rejected(): void
    {
        $corruptedFile = UploadedFile::fake()->createWithContent('corrupted.mp3', 'NOT_AN_AUDIO_HEADER_XYZ');

        $response = $this->actingAs($this->creator)
            ->postJson("/studio/{$this->event->slug}/media/upload-audio", [
                'audio' => $corruptedFile,
            ]);

        $response->assertStatus(422)
            ->assertJson([
                'success' => false,
            ]);
    }

    public function test_oversized_audio_file_is_rejected(): void
    {
        // 6MB audio
        $oversizedFile = UploadedFile::fake()->create('huge-audio.mp3', 6 * 1024);

        $response = $this->actingAs($this->creator)
            ->postJson("/studio/{$this->event->slug}/media/upload-audio", [
                'audio' => $oversizedFile,
            ]);

        $response->assertStatus(422);
    }
}
