<?php

namespace App\Services\TemplateEngine;

use App\Models\Template;
use InvalidArgumentException;

class TemplateEngine
{
    public function __construct(
        protected TemplateSchemaValidator $validator,
        protected ThemeCompiler $themeCompiler,
        protected SlotComponentRegistry $slotRegistry
    ) {}

    /**
     * Compile and render a complete template with dynamic theme and slot sections.
     *
     * @param Template|string $template
     * @param array<string, mixed> $payload
     * @return array{
     *     html: string,
     *     css_variables: string,
     *     inline_style: string,
     *     render_time_ms: float
     * }
     */
    public function render(Template|string $template, array $payload = []): array
    {
        $startTime = microtime(true);

        // Resolve template if slug passed
        if (is_string($template)) {
            $templateModel = Template::where('slug', $template)->first();
            if (! $templateModel) {
                throw new InvalidArgumentException("Template '{$template}' not found.");
            }
            $template = $templateModel;
        }

        // Dedicated custom experiential template view check (e.g. birthday_1)
        $normalizedSlug = str_replace('-', '_', $template->slug);
        $customView = null;
        if (\Illuminate\Support\Facades\View::exists("templates.{$normalizedSlug}")) {
            $customView = "templates.{$normalizedSlug}";
        } elseif (\Illuminate\Support\Facades\View::exists("templates.{$template->slug}")) {
            $customView = "templates.{$template->slug}";
        }

        if ($customView !== null) {
            $theme = array_merge(
                $template->default_theme ?? [],
                $payload['theme'] ?? []
            );

            $data = $payload['data'] ?? ($payload['sample_event'] ?? ($template->default_theme['sample_event'] ?? []));

            $customHtml = \Illuminate\Support\Facades\View::make($customView, [
                'template' => $template,
                'theme' => $theme,
                'payload' => $payload,
                'data' => $data,
                'isEmbed' => $payload['is_embed'] ?? false,
            ])->render();

            $finalHtml = <<<HTML
<div class="utsob-theme-scope">
    <div class="utsob-template-canvas">
{$customHtml}
    </div>
</div>
HTML;

            $renderTimeMs = (microtime(true) - $startTime) * 1000;

            return [
                'html' => $finalHtml,
                'css_variables' => '',
                'inline_style' => '',
                'render_time_ms' => round($renderTimeMs, 2),
            ];
        }

        // 1. Resolve Theme
        $theme = array_merge(
            $template->default_theme ?? [],
            $payload['theme'] ?? []
        );

        $cssVariables = $this->themeCompiler->compileToCssVariables($theme, '.utsob-theme-scope');
        $inlineStyle = $this->themeCompiler->compileToInlineStyle($theme);

        // 2. Resolve Sections / Slots
        $sections = $payload['sections'] ?? $this->getDefaultSectionsFromTemplate($template);

        // 3. Render Active Ordered Sections via Registry
        $renderedSections = $this->slotRegistry->renderSections($sections, $theme);

        // 4. Wrap inside Scoped Theme Container
        $finalHtml = <<<HTML
<div class="utsob-theme-scope" style="{$inlineStyle}">
    <style>
{$cssVariables}
    </style>
    <div class="utsob-template-canvas" style="background-color: var(--utsob-color-background); color: var(--utsob-color-text-main);">
{$renderedSections}
    </div>
</div>
HTML;

        $renderTimeMs = (microtime(true) - $startTime) * 1000;

        return [
            'html' => $finalHtml,
            'css_variables' => $cssVariables,
            'inline_style' => $inlineStyle,
            'render_time_ms' => round($renderTimeMs, 2),
        ];
    }

    /**
     * Fallback to template's manifest slots and sample data if no custom event sections provided.
     *
     * @param Template $template
     * @return array<int, array<string, mixed>>
     */
    protected function getDefaultSectionsFromTemplate(Template $template): array
    {
        $manifest = $template->manifest_schema ?? [];
        $sampleEvent = $template->default_theme['sample_event'] ?? [];
        $supportedSlots = $manifest['supported_slots'] ?? [
            ['type' => 'envelope_reveal'],
            ['type' => 'hero_header'],
            ['type' => 'countdown_timer'],
            ['type' => 'multi_itinerary'],
            ['type' => 'rsvp_form'],
            ['type' => 'guestbook_wall'],
        ];

        $sections = [];
        $order = 1;
        foreach ($supportedSlots as $slot) {
            $type = $slot['type'] ?? '';
            $sections[] = [
                'type' => $type,
                'order' => $order++,
                'enabled' => true,
                'content' => match ($type) {
                    'hero_header' => [
                        'title' => $sampleEvent['title'] ?? $template->name,
                        'title_bn' => $sampleEvent['title_bn'] ?? '',
                        'honorees' => $sampleEvent['honorees'] ?? '',
                        'date' => $sampleEvent['date'] ?? '',
                        'time' => $sampleEvent['time'] ?? '',
                        'venue' => $sampleEvent['venue'] ?? '',
                        'quote' => $sampleEvent['quote'] ?? '',
                    ],
                    default => [],
                },
            ];
        }

        return $sections;
    }

    public function getValidator(): TemplateSchemaValidator
    {
        return $this->validator;
    }

    public function getThemeCompiler(): ThemeCompiler
    {
        return $this->themeCompiler;
    }

    public function getSlotRegistry(): SlotComponentRegistry
    {
        return $this->slotRegistry;
    }
}
