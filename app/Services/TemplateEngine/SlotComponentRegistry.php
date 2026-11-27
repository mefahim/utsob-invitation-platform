<?php

namespace App\Services\TemplateEngine;

use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\View;

class SlotComponentRegistry
{
    /**
     * Centralized map of slot types to Blade components.
     *
     * @var array<string, string>
     */
    protected array $registry = [
        'envelope_reveal' => 'components.templates.slots.envelope-reveal',
        'hero_header' => 'components.templates.slots.hero-header',
        'countdown_timer' => 'components.templates.slots.countdown-clock',
        'story_timeline' => 'components.templates.slots.story-timeline',
        'multi_itinerary' => 'components.templates.slots.multi-itinerary',
        'venue_map' => 'components.templates.slots.venue-map',
        'photo_gallery' => 'components.templates.slots.photo-gallery',
        'rsvp_form' => 'components.templates.slots.rsvp-form',
        'guestbook_wall' => 'components.templates.slots.guestbook-wall',
    ];

    /**
     * Cache of verified view existence to avoid repeated FileViewFinder disk stats.
     *
     * @var array<string, bool>
     */
    protected array $verifiedSlots = [];

    /**
     * Register or override a slot component mapping.
     */
    public function register(string $slotType, string $viewName): self
    {
        $this->registry[$slotType] = $viewName;
        unset($this->verifiedSlots[$slotType]);
        return $this;
    }

    /**
     * Check if a slot type is registered.
     */
    public function hasSlot(string $slotType): bool
    {
        if (! isset($this->registry[$slotType])) {
            return false;
        }

        if (! array_key_exists($slotType, $this->verifiedSlots)) {
            $this->verifiedSlots[$slotType] = View::exists($this->registry[$slotType]);
        }

        return $this->verifiedSlots[$slotType];
    }

    /**
     * Get the view name for a slot type.
     */
    public function getView(string $slotType): ?string
    {
        return $this->registry[$slotType] ?? null;
    }

    /**
     * Render an individual slot component.
     *
     * @param string $slotType
     * @param array<string, mixed> $data
     * @param array<string, mixed> $theme
     * @return string|null
     */
    public function renderSlot(string $slotType, array $data = [], array $theme = []): ?string
    {
        if (! $this->hasSlot($slotType)) {
            Log::debug("TemplateEngine: Unknown or missing slot component '{$slotType}', skipping gracefully.");
            return null;
        }

        $viewName = $this->registry[$slotType];

        return View::make($viewName, [
            'data' => $data,
            'theme' => $theme,
        ])->render();
    }

    /**
     * Render a sequence of sections from an event payload.
     *
     * @param array<int, array<string, mixed>> $sections
     * @param array<string, mixed> $theme
     * @return string
     */
    public function renderSections(array $sections, array $theme = []): string
    {
        // 1. Filter out disabled sections
        $activeSections = array_filter($sections, fn ($s) => ($s['enabled'] ?? true) !== false);

        // 2. Sort by 'order'
        usort($activeSections, fn ($a, $b) => ($a['order'] ?? 0) <=> ($b['order'] ?? 0));

        // 3. Render each slot and concatenate
        $htmlOutput = [];
        foreach ($activeSections as $section) {
            $slotType = $section['type'] ?? '';
            $content = $section['content'] ?? [];

            $rendered = $this->renderSlot($slotType, $content, $theme);
            if ($rendered !== null) {
                $htmlOutput[] = $rendered;
            }
        }

        return implode("\n", $htmlOutput);
    }
}
