<?php

namespace App\Services\TemplateEngine;

class ThemeCompiler
{
    /**
     * Default fallback theme values.
     */
    protected array $defaultTheme = [
        'colors' => [
            'primary' => '#4A1521',
            'secondary' => '#D4AF37',
            'accent' => '#8E2800',
            'background' => '#FFFDF9',
            'surface' => '#FFFFFF',
            'text_main' => '#1A1A24',
            'text_muted' => '#6B7280',
        ],
        'typography' => [
            'display_font_latin' => "'Playfair Display', Georgia, serif",
            'display_font_bengali' => "'Noto Serif Bengali', 'Tiro Bangla', serif",
            'body_font_latin' => "'Plus Jakarta Sans', system-ui, sans-serif",
            'body_font_bengali' => "'Hind Siliguri', 'Kalpurush', sans-serif",
        ],
        'layout' => [
            'border_radius' => '16px',
            'container_max_width' => '680px',
            'shadow_elevation' => '0 12px 28px -6px rgba(74, 21, 33, 0.12)',
        ],
    ];

    /**
     * Compile theme tokens into an associative map of CSS variables.
     *
     * @param array<string, mixed> $theme
     * @return array<string, string>
     */
    public function getTokens(array $theme = []): array
    {
        $colors = array_merge($this->defaultTheme['colors'], $theme['colors'] ?? []);
        $typography = array_merge($this->defaultTheme['typography'], $theme['typography'] ?? []);
        $layout = array_merge($this->defaultTheme['layout'], $theme['layout'] ?? []);

        // Also support flat theme definitions (e.g. 'primary_color', 'accent_color')
        if (isset($theme['primary_color'])) $colors['primary'] = $theme['primary_color'];
        if (isset($theme['accent_color'])) $colors['secondary'] = $theme['accent_color'];
        if (isset($theme['paper_color'])) $colors['background'] = $theme['paper_color'];
        if (isset($theme['text_color'])) $colors['text_main'] = $theme['text_color'];

        return [
            '--utsob-color-primary' => $this->sanitizeHex($colors['primary'] ?? '#4A1521', $this->defaultTheme['colors']['primary']),
            '--utsob-color-secondary' => $this->sanitizeHex($colors['secondary'] ?? '#D4AF37', $this->defaultTheme['colors']['secondary']),
            '--utsob-color-accent' => $this->sanitizeHex($colors['accent'] ?? '#8E2800', $this->defaultTheme['colors']['accent']),
            '--utsob-color-background' => $this->sanitizeHex($colors['background'] ?? '#FFFDF9', $this->defaultTheme['colors']['background']),
            '--utsob-color-surface' => $this->sanitizeHex($colors['surface'] ?? '#FFFFFF', $this->defaultTheme['colors']['surface']),
            '--utsob-color-text-main' => $this->sanitizeHex($colors['text_main'] ?? '#1A1A24', $this->defaultTheme['colors']['text_main']),
            '--utsob-color-text-muted' => $this->sanitizeHex($colors['text_muted'] ?? '#6B7280', $this->defaultTheme['colors']['text_muted']),

            '--utsob-font-display-latin' => $this->sanitizeFont($typography['display_font_latin'] ?? "'Playfair Display', serif"),
            '--utsob-font-display-bengali' => $this->sanitizeFont($typography['display_font_bengali'] ?? "'Noto Serif Bengali', serif"),
            '--utsob-font-body-latin' => $this->sanitizeFont($typography['body_font_latin'] ?? "'Plus Jakarta Sans', sans-serif"),
            '--utsob-font-body-bengali' => $this->sanitizeFont($typography['body_font_bengali'] ?? "'Hind Siliguri', sans-serif"),

            '--utsob-border-radius' => $layout['border_radius'] ?? '16px',
            '--utsob-container-max-width' => $layout['container_max_width'] ?? '680px',
            '--utsob-shadow-elevation' => $layout['shadow_elevation'] ?? '0 12px 28px -6px rgba(74, 21, 33, 0.12)',
        ];
    }

    /**
     * Compile theme tokens into a CSS selector block.
     *
     * @param array<string, mixed> $theme
     * @param string $selector
     * @return string
     */
    public function compileToCssVariables(array $theme = [], string $selector = ':root'): string
    {
        $tokens = $this->getTokens($theme);
        $cssLines = [];

        foreach ($tokens as $varName => $value) {
            $cssLines[] = "  {$varName}: {$value};";
        }

        $body = implode("\n", $cssLines);

        return "{$selector} {\n{$body}\n}";
    }

    /**
     * Compile theme tokens into an inline style string for HTML elements.
     *
     * @param array<string, mixed> $theme
     * @return string
     */
    public function compileToInlineStyle(array $theme = []): string
    {
        $tokens = $this->getTokens($theme);
        $styles = [];

        foreach ($tokens as $varName => $value) {
            $styles[] = "{$varName}: {$value}";
        }

        return implode('; ', $styles) . ';';
    }

    /**
     * Sanitize hex code safely.
     */
    protected function sanitizeHex(string $color, string $fallback = '#4A1521'): string
    {
        $clean = trim($color);
        if (preg_match('/^#([A-Fa-f0-9]{3}|[A-Fa-f0-9]{6}|[A-Fa-f0-9]{8})$/', $clean)) {
            return $clean;
        }

        return $fallback;
    }

    /**
     * Sanitize font family name safely.
     */
    protected function sanitizeFont(string $font): string
    {
        // Strip dangerous characters (curly braces, semicolons, script tags)
        return str_replace(['{', '}', ';', '<', '>', '"', '\\'], '', trim($font));
    }
}
