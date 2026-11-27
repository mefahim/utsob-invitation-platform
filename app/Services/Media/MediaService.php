<?php

namespace App\Services\Media;

use App\Models\Event;
use App\Models\MediaAsset;
use App\Models\User;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use InvalidArgumentException;
use RuntimeException;

class MediaService
{
    /**
     * Max allowed upload size in bytes (5MB).
     */
    public const MAX_FILE_SIZE_BYTES = 5 * 1024 * 1024; // 5,242,880 bytes

    /**
     * Allowed image MIME types.
     */
    protected array $allowedImageMimes = [
        'image/jpeg',
        'image/png',
        'image/webp',
    ];

    /**
     * Allowed audio MIME types.
     */
    protected array $allowedAudioMimes = [
        'audio/mpeg',
        'audio/mp3',
        'audio/wav',
        'audio/x-wav',
        'audio/ogg',
    ];

    /**
     * Curated royalty-free ambient audio library.
     */
    protected array $ambientLibrary = [
        [
            'id' => 'shehnai-sitar-harmony',
            'title' => 'Shehnai & Sitar Harmony',
            'title_bn' => 'সানাই ও সেতারের সুর',
            'category' => 'Traditional Wedding / বিবাহ উৎসব',
            'preview_url' => '/audio/ambient/shehnai-sitar.mp3',
            'duration' => '3:24',
        ],
        [
            'id' => 'acoustic-morning-flute',
            'title' => 'Acoustic Morning Flute',
            'title_bn' => 'সকালের মোহন বাঁশি',
            'category' => 'Morning Rituals / গায়ে হলুদ',
            'preview_url' => '/audio/ambient/morning-flute.mp3',
            'duration' => '2:48',
        ],
        [
            'id' => 'royal-orchestral-procession',
            'title' => 'Royal Celebration Orchestral',
            'title_bn' => 'রাজকীয় সমারোহ অর্কেস্ট্রাল',
            'category' => 'Grand Reception / সংবর্ধনা',
            'preview_url' => '/audio/ambient/royal-orchestral.mp3',
            'duration' => '4:10',
        ],
        [
            'id' => 'gentle-sarod-sunset',
            'title' => 'Gentle Sarod Sunset',
            'title_bn' => 'শান্ত সরোদ সুর',
            'category' => 'Anniversary & Milestones',
            'preview_url' => '/audio/ambient/gentle-sarod.mp3',
            'duration' => '3:15',
        ],
        [
            'id' => 'modern-lofi-celebration',
            'title' => 'Modern Lo-Fi Celebration',
            'title_bn' => 'মডার্ন লো-ফাই মেলোডি',
            'category' => 'Birthday & Social Gala',
            'preview_url' => '/audio/ambient/modern-lofi.mp3',
            'duration' => '2:30',
        ],
    ];

    /**
     * Strip EXIF/GPS metadata and convert image to optimized WebP.
     *
     * @param UploadedFile|string $file
     * @param User $user
     * @param Event|null $event
     * @param string $disk
     * @return MediaAsset
     */
    public function processAndStoreImage(
        UploadedFile|string $file,
        User $user,
        ?Event $event = null,
        string $disk = 'public'
    ): MediaAsset {
        $sourcePath = $file instanceof UploadedFile ? $file->getRealPath() : $file;
        $originalName = $file instanceof UploadedFile ? $file->getClientOriginalName() : basename($file);
        $fileSize = filesize($sourcePath);

        // 1. Validate file size (<= 5MB)
        if ($fileSize > self::MAX_FILE_SIZE_BYTES) {
            throw new InvalidArgumentException(__('Image file size exceeds 5MB limit.'));
        }

        // 2. Validate MIME type using finfo
        $finfo = finfo_open(FILEINFO_MIME_TYPE);
        $detectedMime = finfo_file($finfo, $sourcePath);
        finfo_close($finfo);

        if (! in_array($detectedMime, $this->allowedImageMimes, true)) {
            throw new InvalidArgumentException(__('Invalid image format. Allowed formats: JPEG, PNG, WebP.'));
        }

        // 3. Load into GD resource
        $sourceImage = match ($detectedMime) {
            'image/jpeg' => @imagecreatefromjpeg($sourcePath),
            'image/png' => @imagecreatefrompng($sourcePath),
            'image/webp' => @imagecreatefromwebp($sourcePath),
            default => null,
        };

        if (! $sourceImage) {
            throw new RuntimeException(__('Failed to decode image data. The file may be corrupted.'));
        }

        $width = imagesx($sourceImage);
        $height = imagesy($sourceImage);

        // 4. Re-encode onto clean canvas (Strips ALL EXIF, GPS location tags, device metadata)
        $cleanCanvas = imagecreatetruecolor($width, $height);

        // Enable alpha transparency
        imagealphablending($cleanCanvas, false);
        imagesavealpha($cleanCanvas, true);
        $transparent = imagecolorallocatealpha($cleanCanvas, 0, 0, 0, 127);
        imagefilledrectangle($cleanCanvas, 0, 0, $width, $height, $transparent);

        // Copy pixels into fresh canvas
        imagecopyresampled($cleanCanvas, $sourceImage, 0, 0, 0, 0, $width, $height, $width, $height);

        // 5. Save as optimized WebP to storage
        $storedFileName = Str::random(32) . '.webp';
        $relativeDir = 'media/images/' . date('Y/m');
        $fullStorageDir = Storage::disk($disk)->path($relativeDir);

        if (! is_dir($fullStorageDir)) {
            mkdir($fullStorageDir, 0755, true);
        }

        $fullDestinationPath = $fullStorageDir . '/' . $storedFileName;
        $saved = imagewebp($cleanCanvas, $fullDestinationPath, 85);

        // Clean up memory
        imagedestroy($sourceImage);
        imagedestroy($cleanCanvas);

        if (! $saved || ! file_exists($fullDestinationPath)) {
            throw new RuntimeException(__('Failed to write optimized WebP image to disk.'));
        }

        $processedSize = filesize($fullDestinationPath);
        $relativePath = $relativeDir . '/' . $storedFileName;

        // 6. Record MediaAsset in database
        return MediaAsset::create([
            'event_id' => $event?->id,
            'user_id' => $user->id,
            'file_name' => pathinfo($originalName, PATHINFO_FILENAME) . '.webp',
            'disk' => $disk,
            'file_path' => $relativePath,
            'mime_type' => 'image/webp',
            'file_size_bytes' => $processedSize,
            'width' => $width,
            'height' => $height,
            'asset_type' => 'image',
        ]);
    }

    /**
     * Validate and store an uploaded custom audio file (MP3/WAV/OGG).
     *
     * @param UploadedFile|string $file
     * @param User $user
     * @param Event|null $event
     * @param string $disk
     * @return MediaAsset
     */
    public function processAndStoreAudio(
        UploadedFile|string $file,
        User $user,
        ?Event $event = null,
        string $disk = 'public'
    ): MediaAsset {
        $sourcePath = $file instanceof UploadedFile ? $file->getRealPath() : $file;
        $originalName = $file instanceof UploadedFile ? $file->getClientOriginalName() : basename($file);
        $fileSize = filesize($sourcePath);

        // 1. Validate file size (<= 5MB)
        if ($fileSize > self::MAX_FILE_SIZE_BYTES) {
            throw new InvalidArgumentException(__('Audio file size exceeds 5MB limit.'));
        }

        // 2. Validate MIME type using finfo
        $finfo = finfo_open(FILEINFO_MIME_TYPE);
        $detectedMime = finfo_file($finfo, $sourcePath);
        finfo_close($finfo);

        if (! in_array($detectedMime, $this->allowedAudioMimes, true)) {
            throw new InvalidArgumentException(__('Invalid audio format. Allowed formats: MP3, WAV, OGG.'));
        }

        // 3. Validate audio magic bytes
        $this->validateAudioMagicBytes($sourcePath, $detectedMime);

        // 4. Store audio file safely
        $ext = strtolower(pathinfo($originalName, PATHINFO_EXTENSION));
        if (! in_array($ext, ['mp3', 'wav', 'ogg'], true)) {
            $ext = 'mp3';
        }

        $storedFileName = Str::random(32) . '.' . $ext;
        $relativeDir = 'media/audio/' . date('Y/m');
        $fullStorageDir = Storage::disk($disk)->path($relativeDir);

        if (! is_dir($fullStorageDir)) {
            mkdir($fullStorageDir, 0755, true);
        }

        $fullDestinationPath = $fullStorageDir . '/' . $storedFileName;
        copy($sourcePath, $fullDestinationPath);

        $relativePath = $relativeDir . '/' . $storedFileName;

        // 5. Record MediaAsset in database
        return MediaAsset::create([
            'event_id' => $event?->id,
            'user_id' => $user->id,
            'file_name' => $originalName,
            'disk' => $disk,
            'file_path' => $relativePath,
            'mime_type' => $detectedMime,
            'file_size_bytes' => $fileSize,
            'asset_type' => 'audio',
        ]);
    }

    /**
     * Validate audio file magic bytes against corruption or spoofing.
     */
    protected function validateAudioMagicBytes(string $path, string $mime): void
    {
        $handle = @fopen($path, 'rb');
        if (! $handle) {
            throw new RuntimeException(__('Cannot read audio file.'));
        }

        $header = fread($handle, 12);
        fclose($handle);

        if (strlen($header) < 4) {
            throw new InvalidArgumentException(__('Corrupted audio file: header too short.'));
        }

        // Check ID3 tag or sync frame for MP3
        $isId3 = str_starts_with($header, 'ID3');
        $isMp3Sync = (ord($header[0]) === 0xFF && (ord($header[1]) & 0xE0) === 0xE0);
        $isRiffWave = str_starts_with($header, 'RIFF') && str_contains($header, 'WAVE');
        $isOgg = str_starts_with($header, 'OggS');

        if (! ($isId3 || $isMp3Sync || $isRiffWave || $isOgg)) {
            throw new InvalidArgumentException(__('Corrupted or invalid audio file format.'));
        }
    }

    /**
     * Get the ambient audio catalog.
     *
     * @return array<int, array<string, string>>
     */
    public function getAmbientLibrary(): array
    {
        return $this->ambientLibrary;
    }
}
