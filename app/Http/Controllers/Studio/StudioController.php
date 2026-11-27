<?php

namespace App\Http\Controllers\Studio;

use App\Http\Controllers\Controller;
use App\Models\Event;
use App\Models\Template;
use App\Services\Studio\SlugService;
use App\Services\TemplateEngine\TemplateEngine;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class StudioController extends Controller
{
    public function __construct(
        protected SlugService $slugService,
        protected TemplateEngine $templateEngine
    ) {}

    /**
     * Initialize a new celebration draft from a template and redirect to the editor.
     */
    public function create(Request $request): RedirectResponse
    {
        $templateSlug = $request->query('template');
        $template = null;

        if ($templateSlug) {
            $template = Template::where('slug', $templateSlug)->where('is_active', true)->first();
        }

        if (! $template) {
            $template = Template::where('is_active', true)->firstOrFail();
        }

        $baseTitle = $template->name . ' Celebration';
        $slug = Event::generateUniqueSlug($baseTitle);

        $defaultSections = [
            [
                'type' => 'envelope_reveal',
                'order' => 1,
                'enabled' => true,
                'content' => [
                    'wax_monogram' => 'উ',
                    'hint_text' => 'Tap to Break Seal & Unfold',
                    'message' => 'An exclusive celebratory invitation awaits your presence',
                ],
            ],
            [
                'type' => 'hero_header',
                'order' => 2,
                'enabled' => true,
                'content' => [
                    'title' => $baseTitle,
                    'title_bn' => '',
                    'honorees' => auth()->user()?->name ?? 'Honored Hosts',
                    'date' => now()->addDays(30)->format('l, F j, Y'),
                    'time' => '7:00 PM onwards',
                    'venue' => 'Grand Ballroom, Dhaka',
                    'quote' => 'Together with our families, we joyfully invite you to celebrate with us.',
                ],
            ],
            [
                'type' => 'countdown_timer',
                'order' => 3,
                'enabled' => true,
                'content' => [
                    'target_date' => now()->addDays(30)->format('Y-m-d\T19:00:00'),
                    'label' => 'Countdown to the Auspicious Moment',
                    'label_bn' => 'শুভ মুহূর্তের কাউন্টডাউন',
                ],
            ],
            [
                'type' => 'multi_itinerary',
                'order' => 4,
                'enabled' => true,
                'content' => [
                    'itineraries' => [
                        [
                            'name' => 'Reception Ceremony',
                            'name_bn' => 'রিসেপশন অনুষ্ঠান',
                            'date' => now()->addDays(30)->format('F j, Y'),
                            'time' => '7:30 PM',
                            'venue' => 'Grand Ballroom',
                            'dress_code' => 'Festive Elegance / ঐতিহ্যবাহী পোশাক',
                        ],
                    ],
                ],
            ],
            [
                'type' => 'rsvp_form',
                'order' => 5,
                'enabled' => true,
                'content' => [
                    'deadline' => now()->addDays(20)->format('Y-m-d'),
                    'allow_plus_ones' => true,
                    'max_party_size' => 4,
                ],
            ],
            [
                'type' => 'guestbook_wall',
                'order' => 6,
                'enabled' => true,
                'content' => [
                    'allow_wishes' => true,
                ],
            ],
        ];

        $payload = [
            'template_id' => $template->slug,
            'template_version' => $template->version ?? '1.0.0',
            'locale_config' => ['primary_locale' => app()->getLocale()],
            'theme' => $template->default_theme ?? [],
            'sections' => $defaultSections,
        ];

        $event = Event::create([
            'user_id' => auth()->id(),
            'template_id' => $template->id,
            'slug' => $slug,
            'title' => $baseTitle,
            'primary_date' => now()->addDays(30),
            'status' => 'draft',
            'payload_data' => $payload,
        ]);

        return redirect()->route('studio.edit', ['event' => $event->slug]);
    }

    /**
     * Show the Creation Studio editor.
     */
    public function edit(Event $event): View
    {
        // Creator authorization
        if ($event->user_id !== auth()->id() && ! auth()->user()?->isAdmin()) {
            abort(403, 'Unauthorized access to this invitation draft.');
        }

        $event->load('template');

        return view('studio.editor', [
            'event' => $event,
            'template' => $event->template,
        ]);
    }

    /**
     * Debounced auto-save endpoint.
     */
    public function autosave(Request $request, Event $event): JsonResponse
    {
        if ($event->user_id !== auth()->id() && ! auth()->user()?->isAdmin()) {
            return response()->json(['success' => false, 'message' => 'Unauthorized.'], 403);
        }

        $validated = $request->validate([
            'title' => 'nullable|string|max:255',
            'primary_date' => 'nullable|date',
            'slug' => 'nullable|string|max:60',
            'payload_data' => 'nullable|array',
        ]);

        // If slug is changed, check availability
        if (! empty($validated['slug']) && $validated['slug'] !== $event->slug) {
            $slugCheck = $this->slugService->checkSlug($validated['slug'], $event->id);
            if (! $slugCheck['available']) {
                return response()->json([
                    'success' => false,
                    'message' => $slugCheck['message'],
                    'slug' => $event->slug,
                ], 422);
            }
            $event->slug = $slugCheck['normalized'];
        }

        if (isset($validated['title'])) {
            $event->title = $validated['title'];
        }

        if (isset($validated['primary_date'])) {
            $event->primary_date = $validated['primary_date'];
        }

        $event->payload_data = $validated['payload_data'];
        $event->save();

        return response()->json([
            'success' => true,
            'message' => __('Draft auto-saved successfully.'),
            'saved_at' => now()->toIso8601String(),
            'slug' => $event->slug,
            'title' => $event->title,
        ]);
    }

    /**
     * Render the live invitation inside the Studio iframe.
     */
    public function previewFrame(Event $event): View
    {
        if ($event->user_id !== auth()->id() && ! auth()->user()?->isAdmin() && $event->isDraft()) {
            abort(403, 'Unauthorized.');
        }

        $event->load('template');
        $rendered = $this->templateEngine->render($event->template, $event->payload_data ?? []);

        return view('studio.preview-frame', [
            'event' => $event,
            'template' => $event->template,
            'renderedHtml' => $rendered['html'],
            'cssVariables' => $rendered['css_variables'],
        ]);
    }
}
