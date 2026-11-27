<?php

namespace Tests\Unit\TemplateEngine;

use App\Services\TemplateEngine\TemplateSchemaValidator;
use Tests\TestCase;

class TemplateSchemaValidatorTest extends TestCase
{
    protected TemplateSchemaValidator $validator;

    protected function setUp(): void
    {
        parent::setUp();
        $this->validator = new TemplateSchemaValidator();
    }

    public function test_valid_template_definition_passes_validation(): void
    {
        $validDefinition = [
            'id' => 'royal-heritage-wedding',
            'name' => 'Royal Heritage Wedding',
            'version' => '1.0.0',
            'supported_locales' => ['en', 'bn'],
            'default_theme' => [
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
                    'display_font_latin' => "'Playfair Display', serif",
                    'display_font_bengali' => "'Noto Serif Bengali', serif",
                ],
            ],
            'supported_slots' => [
                ['type' => 'envelope_reveal'],
                ['type' => 'hero_header'],
            ],
        ];

        $this->assertTrue($this->validator->validateTemplateDefinition($validDefinition));
        $this->assertEmpty($this->validator->getErrors());
    }

    public function test_missing_required_keys_in_template_definition_fails(): void
    {
        $invalid = [
            'id' => 'test-template',
            // missing name, version, supported_locales, default_theme, supported_slots
        ];

        $this->assertFalse($this->validator->validateTemplateDefinition($invalid));
        $errors = $this->validator->getErrors();
        $this->assertNotEmpty($errors);
        $this->assertStringContainsString("Missing required template definition property: 'name'", implode(' ', $errors));
    }

    public function test_invalid_template_id_format_fails(): void
    {
        $definition = [
            'id' => 'Royal_Heritage_Wedding!',
            'name' => 'Royal Wedding',
            'version' => '1.0.0',
            'supported_locales' => ['en'],
            'default_theme' => [
                'colors' => [
                    'primary' => '#111111',
                    'secondary' => '#222222',
                    'background' => '#333333',
                    'text_main' => '#444444',
                ],
                'typography' => [],
            ],
            'supported_slots' => [['type' => 'hero_header']],
        ];

        $this->assertFalse($this->validator->validateTemplateDefinition($definition));
        $this->assertStringContainsString("kebab-case", implode(' ', $this->validator->getErrors()));
    }

    public function test_invalid_semver_fails(): void
    {
        $definition = [
            'id' => 'my-template',
            'name' => 'My Template',
            'version' => 'v1.0-alpha',
            'supported_locales' => ['en'],
            'default_theme' => [
                'colors' => [
                    'primary' => '#111111',
                    'secondary' => '#222222',
                    'background' => '#333333',
                    'text_main' => '#444444',
                ],
                'typography' => [],
            ],
            'supported_slots' => [['type' => 'hero_header']],
        ];

        $this->assertFalse($this->validator->validateTemplateDefinition($definition));
        $this->assertStringContainsString("semantic versioning", implode(' ', $this->validator->getErrors()));
    }

    public function test_invalid_hex_color_fails(): void
    {
        $definition = [
            'id' => 'my-template',
            'name' => 'My Template',
            'version' => '1.0.0',
            'supported_locales' => ['en'],
            'default_theme' => [
                'colors' => [
                    'primary' => 'red', // invalid hex
                    'secondary' => '#222222',
                    'background' => '#333333',
                    'text_main' => '#444444',
                ],
                'typography' => [],
            ],
            'supported_slots' => [['type' => 'hero_header']],
        ];

        $this->assertFalse($this->validator->validateTemplateDefinition($definition));
        $this->assertStringContainsString("valid hex code", implode(' ', $this->validator->getErrors()));
    }

    public function test_unsupported_locale_fails(): void
    {
        $definition = [
            'id' => 'my-template',
            'name' => 'My Template',
            'version' => '1.0.0',
            'supported_locales' => ['fr'],
            'default_theme' => [
                'colors' => [
                    'primary' => '#111111',
                    'secondary' => '#222222',
                    'background' => '#333333',
                    'text_main' => '#444444',
                ],
                'typography' => [],
            ],
            'supported_slots' => [['type' => 'hero_header']],
        ];

        $this->assertFalse($this->validator->validateTemplateDefinition($definition));
        $this->assertStringContainsString("Unsupported locale 'fr'", implode(' ', $this->validator->getErrors()));
    }

    public function test_valid_event_payload_passes_validation(): void
    {
        $validPayload = [
            'template_id' => 'royal-heritage-wedding',
            'template_version' => '1.0.0',
            'locale_config' => ['primary_locale' => 'bn'],
            'theme' => [
                'colors' => [
                    'primary' => '#4A1521',
                    'secondary' => '#D4AF37',
                    'background' => '#FFFDF9',
                    'text_main' => '#1A1A24',
                ],
            ],
            'sections' => [
                [
                    'type' => 'hero_header',
                    'order' => 1,
                    'enabled' => true,
                    'content' => ['title' => 'Wedding Celebration'],
                ],
            ],
        ];

        $this->assertTrue($this->validator->validateEventPayload($validPayload));
        $this->assertEmpty($this->validator->getErrors());
    }

    public function test_invalid_event_payload_missing_sections_fails(): void
    {
        $invalidPayload = [
            'template_id' => 'royal-heritage-wedding',
            'template_version' => '1.0.0',
            'locale_config' => ['primary_locale' => 'bn'],
            'theme' => ['colors' => ['primary' => '#4A1521']],
            // missing sections
        ];

        $this->assertFalse($this->validator->validateEventPayload($invalidPayload));
        $this->assertStringContainsString("Missing required event payload property: 'sections'", implode(' ', $this->validator->getErrors()));
    }

    public function test_invalid_event_payload_section_structure_fails(): void
    {
        $invalidPayload = [
            'template_id' => 'royal-heritage-wedding',
            'template_version' => '1.0.0',
            'locale_config' => ['primary_locale' => 'bn'],
            'theme' => [
                'colors' => [
                    'primary' => '#4A1521',
                    'secondary' => '#D4AF37',
                    'background' => '#FFFDF9',
                    'text_main' => '#1A1A24',
                ],
            ],
            'sections' => [
                ['bad_key' => 'no type or order'],
            ],
        ];

        $this->assertFalse($this->validator->validateEventPayload($invalidPayload));
        $this->assertStringContainsString("must have 'type' and 'order'", implode(' ', $this->validator->getErrors()));
    }
}
