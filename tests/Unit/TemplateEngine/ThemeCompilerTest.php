<?php

namespace Tests\Unit\TemplateEngine;

use App\Services\TemplateEngine\ThemeCompiler;
use Tests\TestCase;

class ThemeCompilerTest extends TestCase
{
    protected ThemeCompiler $compiler;

    protected function setUp(): void
    {
        parent::setUp();
        $this->compiler = new ThemeCompiler();
    }

    public function test_compile_to_css_variables_generates_valid_css_block(): void
    {
        $theme = [
            'colors' => [
                'primary' => '#5C1D24',
                'secondary' => '#E5C158',
                'background' => '#FAF7F2',
                'text_main' => '#212121',
            ],
        ];

        $css = $this->compiler->compileToCssVariables($theme, '.utsob-theme-scope');

        $this->assertStringContainsString('.utsob-theme-scope {', $css);
        $this->assertStringContainsString('--utsob-color-primary: #5C1D24;', $css);
        $this->assertStringContainsString('--utsob-color-secondary: #E5C158;', $css);
        $this->assertStringContainsString('--utsob-color-background: #FAF7F2;', $css);
        $this->assertStringContainsString('--utsob-color-text-main: #212121;', $css);
        $this->assertStringContainsString('--utsob-border-radius: 16px;', $css);
    }

    public function test_compile_to_inline_style(): void
    {
        $theme = [
            'colors' => [
                'primary' => '#123456',
            ],
        ];

        $style = $this->compiler->compileToInlineStyle($theme);

        $this->assertStringContainsString('--utsob-color-primary: #123456;', $style);
        $this->assertStringContainsString('--utsob-border-radius: 16px;', $style);
    }

    public function test_sanitizes_hex_colors_against_injection(): void
    {
        $maliciousTheme = [
            'colors' => [
                'primary' => '#123456; background-image: url("evil.png");',
                'secondary' => 'invalid-color',
            ],
        ];

        $tokens = $this->compiler->getTokens($maliciousTheme);

        // Invalid hex colors should fall back to safe default
        $this->assertEquals('#4A1521', $tokens['--utsob-color-primary']);
        $this->assertEquals('#D4AF37', $tokens['--utsob-color-secondary']);
    }

    public function test_sanitizes_font_names_against_css_injection(): void
    {
        $maliciousTheme = [
            'typography' => [
                'display_font_latin' => "Arial; } body { display:none }",
            ],
        ];

        $tokens = $this->compiler->getTokens($maliciousTheme);

        $this->assertStringNotContainsString(';', $tokens['--utsob-font-display-latin']);
        $this->assertStringNotContainsString('{', $tokens['--utsob-font-display-latin']);
        $this->assertStringNotContainsString('}', $tokens['--utsob-font-display-latin']);
    }

    public function test_theme_compilation_executes_under_5_milliseconds(): void
    {
        $theme = [
            'colors' => [
                'primary' => '#FF0055',
                'secondary' => '#00FF55',
                'accent' => '#0055FF',
                'background' => '#111111',
                'surface' => '#222222',
                'text_main' => '#FFFFFF',
                'text_muted' => '#AAAAAA',
            ],
        ];

        $start = microtime(true);
        for ($i = 0; $i < 50; $i++) {
            $this->compiler->compileToCssVariables($theme);
            $this->compiler->compileToInlineStyle($theme);
        }
        $duration = (microtime(true) - $start) * 1000;
        $avgMs = $duration / 50;

        $this->assertLessThan(5.0, $avgMs, "Theme compilation average ({$avgMs}ms) exceeded 5ms limit.");
    }
}
