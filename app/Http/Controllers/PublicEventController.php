<?php

namespace App\Http\Controllers;

use App\Models\Event;
use App\Services\Publishing\QrCodeService;
use App\Services\Studio\SlugService;
use App\Services\TemplateEngine\TemplateEngine;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\Cache;
use Illuminate\View\View;

class PublicEventController extends Controller
{
    public function __construct(
        protected SlugService $slugService,
        protected TemplateEngine $templateEngine,
        protected QrCodeService $qrCodeService
    ) {}

    /**
     * Resolve and render public celebration microsite (/e/{slug}).
     */
    public function show(Request $request, string $slug): View|Response
    {
        // 1. Reserved Keyword Security Check
        if ($this->slugService->isReserved($slug)) {
            abort(404, 'Invalid celebration link.');
        }

        // 2. Resolve Event
        $event = Event::where('slug', $slug)->with('template')->first();

        if (! $event) {
            abort(404, 'Celebration not found or link has expired.');
        }

        // 3. Suspended Event Moderation Gate
        if ($event->isSuspended()) {
            return response()->view('events.suspended', ['event' => $event], 200);
        }

        // 4. Draft Mode Visibility Gate
        $isDraftPreview = false;
        if ($event->isDraft()) {
            $user = auth()->user();
            $canPreview = $user && ($user->id === $event->user_id || $user->isAdmin());

            if (! $canPreview) {
                abort(404, 'This celebration is currently unpublished.');
            }

            $isDraftPreview = true;
        }

        // 4. Increment View Count for Published Events
        if ($event->isPublished()) {
            $event->increment('view_count');
        }

        // 5. High-Performance Template Rendering (Cache-Warmed)
        $cacheKey = "public_event_html_{$event->slug}_{$event->updated_at->timestamp}";
        $rendered = Cache::remember($cacheKey, 3600, function () use ($event) {
            return $this->templateEngine->render($event->template, $event->payload_data ?? []);
        });

        // 6. Social OpenGraph Description Resolution
        $heroContent = [];
        foreach ($event->payload_data['sections'] ?? [] as $section) {
            if (($section['type'] ?? '') === 'hero_header') {
                $heroContent = $section['content'] ?? [];
                break;
            }
        }

        $honorees = $heroContent['honorees'] ?? '';
        $dateStr = $heroContent['date'] ?? ($event->primary_date ? $event->primary_date->format('l, F j, Y') : '');
        $venueStr = $heroContent['venue'] ?? '';

        $descParts = [];
        if (! empty($honorees)) {
            $descParts[] = "Honoring {$honorees}";
        }
        if (! empty($dateStr)) {
            $descParts[] = "on {$dateStr}";
        }
        if (! empty($venueStr)) {
            $descParts[] = "at {$venueStr}";
        }

        $metaDescription = ! empty($descParts)
            ? implode(' ', $descParts) . '. You are warmly invited to view details and RSVP online.'
            : "You are warmly invited to celebrate {$event->title}. View full invitation details and RSVP online.";

        $publicUrl = url("/e/{$event->slug}");
        $ogImageUrl = $event->og_image_url ?: asset('images/default-og.jpg');

        // Share text for guests
        $shareText = "✨ *{$event->title}*\n\nView celebration details & RSVP here:\n{$publicUrl}";
        $whatsappUrl = "https://api.whatsapp.com/send?text=" . rawurlencode($shareText);
        $qrDataUri = $this->qrCodeService->generateDataUri($publicUrl);

        // Ambient Audio Resolution
        $audioUrl = null;
        $ambient = $event->payload_data['ambient_audio'] ?? [];
        if (! empty($ambient['id'])) {
            if ($ambient['id'] === 'custom' && ! empty($ambient['file_name'])) {
                $audioAsset = \App\Models\MediaAsset::where('event_id', $event->id)->where('asset_type', 'audio')->latest()->first();
                $audioUrl = $audioAsset?->url;
            } else {
                $preset = collect((new \App\Services\Media\MediaService())->getAmbientLibrary())->firstWhere('id', $ambient['id']);
                $audioUrl = $preset['preview_url'] ?? '/audio/ambient/shehnai-sitar.mp3';
            }
        }

        return view('events.public', [
            'event' => $event,
            'template' => $event->template,
            'renderedHtml' => $rendered['html'],
            'cssVariables' => $rendered['css_variables'],
            'inlineStyle' => $rendered['inline_style'] ?? '',
            'metaDescription' => $metaDescription,
            'ogImageUrl' => $ogImageUrl,
            'publicUrl' => $publicUrl,
            'whatsappUrl' => $whatsappUrl,
            'qrDataUri' => $qrDataUri,
            'audioUrl' => $audioUrl,
            'isDraftPreview' => $isDraftPreview,
        ]);
    }
}
