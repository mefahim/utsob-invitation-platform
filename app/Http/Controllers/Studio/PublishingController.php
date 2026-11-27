<?php

namespace App\Http\Controllers\Studio;

use App\Http\Controllers\Controller;
use App\Models\Event;
use App\Services\Publishing\OpenGraphCardGenerator;
use App\Services\Publishing\QrCodeService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;

class PublishingController extends Controller
{
    public function __construct(
        protected OpenGraphCardGenerator $ogGenerator,
        protected QrCodeService $qrCodeService
    ) {}

    /**
     * Publish celebration instantly (100% free, zero payment forms).
     */
    public function publish(Request $request, Event $event): JsonResponse
    {
        if ($event->user_id !== auth()->id() && ! auth()->user()?->isAdmin()) {
            return response()->json(['success' => false, 'message' => 'Unauthorized.'], 403);
        }

        // 1. Update Status & Timestamps
        $event->status = 'published';
        $event->published_at = now();

        if (! $event->expires_at) {
            $event->expires_at = $event->primary_date
                ? $event->primary_date->copy()->addMonths(6)
                : now()->addYear();
        }

        // 2. Generate Automated OpenGraph Social Card (1200x630 JPEG via GD)
        try {
            $ogImageUrl = $this->ogGenerator->generate($event);
            $event->og_image_url = $ogImageUrl;
        } catch (\Throwable $e) {
            // Graceful logging, still allow publishing
            logger()->error("OpenGraph card generation failed for event {$event->slug}: {$e->getMessage()}");
        }

        $event->save();

        // 3. Invalidate/warm caches
        Cache::forget("public_event_render_{$event->slug}");
        Cache::forget("public_event_cache_{$event->slug}");

        $publicUrl = url("/e/{$event->slug}");

        return response()->json([
            'success' => true,
            'message' => __('Your celebration is live! Share your invitation with family and friends.'),
            'status' => 'published',
            'slug' => $event->slug,
            'public_url' => $publicUrl,
            'og_image_url' => $event->og_image_url,
            'published_at' => $event->published_at->toIso8601String(),
        ]);
    }

    /**
     * Revert celebration back to draft status.
     */
    public function unpublish(Request $request, Event $event): JsonResponse
    {
        if ($event->user_id !== auth()->id() && ! auth()->user()?->isAdmin()) {
            return response()->json(['success' => false, 'message' => 'Unauthorized.'], 403);
        }

        $event->status = 'draft';
        $event->save();

        Cache::forget("public_event_render_{$event->slug}");
        Cache::forget("public_event_cache_{$event->slug}");

        return response()->json([
            'success' => true,
            'message' => __('Celebration has been reverted to draft. It is no longer publicly visible.'),
            'status' => 'draft',
        ]);
    }

    /**
     * Get share hub data (WhatsApp link, QR code, URLs).
     */
    public function shareData(Request $request, Event $event): JsonResponse
    {
        // Must be owner, admin, or published event
        if ($event->user_id !== auth()->id() && ! auth()->user()?->isAdmin() && ! $event->isPublished()) {
            return response()->json(['success' => false, 'message' => 'Unauthorized.'], 403);
        }

        $publicUrl = url("/e/{$event->slug}");

        // Compose WhatsApp share message
        $heroContent = [];
        foreach ($event->payload_data['sections'] ?? [] as $section) {
            if (($section['type'] ?? '') === 'hero_header') {
                $heroContent = $section['content'] ?? [];
                break;
            }
        }

        $dateStr = $heroContent['date'] ?? ($event->primary_date ? $event->primary_date->format('l, F j, Y') : '');
        $venueStr = $heroContent['venue'] ?? '';

        $messageLines = [
            "✨ *{$event->title}*",
        ];

        if (! empty($heroContent['title_bn'])) {
            $messageLines[] = "_{$heroContent['title_bn']}_";
        }

        if (! empty($heroContent['honorees'])) {
            $messageLines[] = "Honoring: {$heroContent['honorees']}";
        }

        if (! empty($dateStr)) {
            $messageLines[] = "📅 Date: {$dateStr}";
        }

        if (! empty($venueStr)) {
            $messageLines[] = "📍 Venue: {$venueStr}";
        }

        $messageLines[] = "";
        $messageLines[] = "View your personalized invitation & RSVP here:";
        $messageLines[] = $publicUrl;

        $shareText = implode("\n", $messageLines);
        $whatsappUrl = "https://api.whatsapp.com/send?text=" . rawurlencode($shareText);

        $qrDataUri = $this->qrCodeService->generateDataUri($publicUrl);

        return response()->json([
            'success' => true,
            'title' => $event->title,
            'slug' => $event->slug,
            'status' => $event->status,
            'public_url' => $publicUrl,
            'whatsapp_url' => $whatsappUrl,
            'share_text' => $shareText,
            'qr_data_uri' => $qrDataUri,
            'og_image_url' => $event->og_image_url,
        ]);
    }
}
