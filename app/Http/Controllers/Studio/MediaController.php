<?php

namespace App\Http\Controllers\Studio;

use App\Http\Controllers\Controller;
use App\Models\Event;
use App\Models\MediaAsset;
use App\Services\Media\MediaService;
use Exception;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use InvalidArgumentException;

class MediaController extends Controller
{
    public function __construct(
        protected MediaService $mediaService
    ) {}

    /**
     * Upload and optimize an image asset (Strips EXIF, converts to WebP).
     */
    public function uploadImage(Request $request, Event $event): JsonResponse
    {
        if ($event->user_id !== auth()->id() && ! auth()->user()?->isAdmin()) {
            return response()->json(['success' => false, 'message' => __('Unauthorized.')], 403);
        }

        $request->validate([
            'image' => 'required|file|max:5120', // 5MB max
        ]);

        $file = $request->file('image');

        try {
            $asset = $this->mediaService->processAndStoreImage($file, auth()->user(), $event);

            return response()->json([
                'success' => true,
                'message' => __('Image uploaded and optimized to WebP.'),
                'asset' => [
                    'id' => $asset->id,
                    'url' => $asset->url,
                    'file_name' => $asset->file_name,
                    'width' => $asset->width,
                    'height' => $asset->height,
                    'size' => $asset->file_size_bytes,
                ],
            ]);
        } catch (InvalidArgumentException $e) {
            return response()->json(['success' => false, 'message' => $e->getMessage()], 422);
        } catch (Exception $e) {
            return response()->json(['success' => false, 'message' => __('Failed to process image: ') . $e->getMessage()], 500);
        }
    }

    /**
     * Upload a custom MP3/WAV ambient audio file.
     */
    public function uploadAudio(Request $request, Event $event): JsonResponse
    {
        if ($event->user_id !== auth()->id() && ! auth()->user()?->isAdmin()) {
            return response()->json(['success' => false, 'message' => __('Unauthorized.')], 403);
        }

        $request->validate([
            'audio' => 'required|file|max:5120', // 5MB max
        ]);

        $file = $request->file('audio');

        try {
            $asset = $this->mediaService->processAndStoreAudio($file, auth()->user(), $event);

            return response()->json([
                'success' => true,
                'message' => __('Audio uploaded successfully.'),
                'asset' => [
                    'id' => $asset->id,
                    'url' => $asset->url,
                    'file_name' => $asset->file_name,
                    'size' => $asset->file_size_bytes,
                ],
            ]);
        } catch (InvalidArgumentException $e) {
            return response()->json(['success' => false, 'message' => $e->getMessage()], 422);
        } catch (Exception $e) {
            return response()->json(['success' => false, 'message' => __('Failed to process audio: ') . $e->getMessage()], 500);
        }
    }

    /**
     * Get the curated royalty-free ambient audio library.
     */
    public function ambientLibrary(): JsonResponse
    {
        return response()->json([
            'success' => true,
            'tracks' => $this->mediaService->getAmbientLibrary(),
        ]);
    }

    /**
     * Delete a media asset.
     */
    public function destroy(Event $event, MediaAsset $mediaAsset): JsonResponse
    {
        if ($event->user_id !== auth()->id() && ! auth()->user()?->isAdmin()) {
            return response()->json(['success' => false, 'message' => __('Unauthorized.')], 403);
        }

        if ($mediaAsset->event_id !== $event->id && $mediaAsset->user_id !== auth()->id()) {
            return response()->json(['success' => false, 'message' => __('Asset does not belong to this event.')], 403);
        }

        // Delete disk file
        Storage::disk($mediaAsset->disk)->delete($mediaAsset->file_path);
        $mediaAsset->delete();

        return response()->json([
            'success' => true,
            'message' => __('Asset deleted successfully.'),
        ]);
    }
}
