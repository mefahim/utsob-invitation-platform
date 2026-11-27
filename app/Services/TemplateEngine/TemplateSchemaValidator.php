<?php

namespace App\Services\TemplateEngine;

class TemplateSchemaValidator
{
    /**
     * @var array<string>
     */
    protected array $errors = [];

    /**
     * Validate a Template Definition manifest against the schema contract.
     *
     * @param array<string, mixed> $definition
     */
    public function validateTemplateDefinition(array $definition): bool
    {
        $this->errors = [];

        // 1. Required Top-Level Keys
        $requiredKeys = ['id', 'name', 'version', 'supported_locales', 'default_theme', 'supported_slots'];
        foreach ($requiredKeys as $key) {
            if (! array_key_exists($key, $definition)) {
                $this->errors[] = "Missing required template definition property: '{$key}'";
            }
        }

        if (! empty($this->errors)) {
            return false;
        }

        // 2. Validate Template ID / Slug Format
        if (! is_string($definition['id']) || ! preg_match('/^[a-z0-9]+(?:-[a-z0-9]+)*$/', $definition['id'])) {
            $this->errors[] = "Property 'id' must be a valid kebab-case identifier (e.g. 'royal-heritage-wedding').";
        }

        // 3. Validate Semantic Version
        if (! is_string($definition['version']) || ! preg_match('/^\d+\.\d+\.\d+$/', $definition['version'])) {
            $this->errors[] = "Property 'version' must follow semantic versioning (e.g. '1.0.0').";
        }

        // 4. Validate Supported Locales
        if (! is_array($definition['supported_locales']) || empty($definition['supported_locales'])) {
            $this->errors[] = "Property 'supported_locales' must be a non-empty array.";
        } else {
            foreach ($definition['supported_locales'] as $loc) {
                if (! in_array($loc, ['en', 'bn'], true)) {
                    $this->errors[] = "Unsupported locale '{$loc}'. Only 'en' and 'bn' are supported.";
                }
            }
        }

        // 5. Validate Default Theme Structure
        if (! is_array($definition['default_theme'])) {
            $this->errors[] = "Property 'default_theme' must be an object.";
        } else {
            $theme = $definition['default_theme'];
            if (! isset($theme['colors']) || ! is_array($theme['colors'])) {
                $this->errors[] = "Property 'default_theme.colors' is required.";
            } else {
                $this->validateColors($theme['colors']);
            }

            if (! isset($theme['typography']) || ! is_array($theme['typography'])) {
                $this->errors[] = "Property 'default_theme.typography' is required.";
            }
        }

        // 6. Validate Supported Slots
        if (! is_array($definition['supported_slots']) || empty($definition['supported_slots'])) {
            $this->errors[] = "Property 'supported_slots' must be a non-empty array of slot objects.";
        } else {
            foreach ($definition['supported_slots'] as $index => $slot) {
                if (! is_array($slot) || ! isset($slot['type'])) {
                    $this->errors[] = "Slot at index {$index} must specify a 'type'.";
                }
            }
        }

        return empty($this->errors);
    }

    /**
     * Validate an Event Instance payload against the event contract.
     *
     * @param array<string, mixed> $payload
     */
    public function validateEventPayload(array $payload): bool
    {
        $this->errors = [];

        $requiredKeys = ['template_id', 'template_version', 'locale_config', 'theme', 'sections'];
        foreach ($requiredKeys as $key) {
            if (! array_key_exists($key, $payload)) {
                $this->errors[] = "Missing required event payload property: '{$key}'";
            }
        }

        if (! empty($this->errors)) {
            return false;
        }

        // Validate Theme Colors in Event Payload
        if (isset($payload['theme']['colors']) && is_array($payload['theme']['colors'])) {
            $this->validateColors($payload['theme']['colors']);
        } else {
            $this->errors[] = "Event payload 'theme.colors' must be an object.";
        }

        // Validate Sections
        if (! is_array($payload['sections'])) {
            $this->errors[] = "Event payload 'sections' must be an array of section objects.";
        } else {
            foreach ($payload['sections'] as $index => $sec) {
                if (! is_array($sec) || ! isset($sec['type']) || ! isset($sec['order'])) {
                    $this->errors[] = "Section at index {$index} must have 'type' and 'order'.";
                }
            }
        }

        return empty($this->errors);
    }

    /**
     * Validate hex colors.
     *
     * @param array<string, mixed> $colors
     */
    protected function validateColors(array $colors): void
    {
        $requiredColors = ['primary', 'secondary', 'background', 'text_main'];
        foreach ($requiredColors as $colorKey) {
            if (! isset($colors[$colorKey])) {
                $this->errors[] = "Color key '{$colorKey}' is required.";
            } elseif (! is_string($colors[$colorKey]) || ! preg_match('/^#([A-Fa-f0-9]{3}|[A-Fa-f0-9]{6}|[A-Fa-f0-9]{8})$/', $colors[$colorKey])) {
                $this->errors[] = "Color '{$colorKey}' must be a valid hex code (received '{$colors[$colorKey]}').";
            }
        }
    }

    /**
     * Get the validation errors.
     *
     * @return array<string>
     */
    public function getErrors(): array
    {
        return $this->errors;
    }
}
