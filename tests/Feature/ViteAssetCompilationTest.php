<?php

namespace Tests\Feature;

use Tests\TestCase;

class ViteAssetCompilationTest extends TestCase
{
    /**
     * Test that production Vite manifest exists and lists required assets.
     */
    public function test_vite_manifest_exists_and_is_valid(): void
    {
        $manifestPath = public_path('build/manifest.json');
        $this->assertFileExists($manifestPath, 'Vite manifest.json must exist in public/build/');

        $content = json_decode(file_get_contents($manifestPath), true);
        $this->assertIsArray($content, 'Manifest must be valid JSON');

        $this->assertArrayHasKey('resources/css/app.css', $content);
        $this->assertArrayHasKey('resources/js/app.js', $content);

        // Verify compiled files actually exist on disk
        $cssFile = public_path('build/' . $content['resources/css/app.css']['file']);
        $jsFile = public_path('build/' . $content['resources/js/app.js']['file']);

        $this->assertFileExists($cssFile, 'Compiled CSS asset file must exist');
        $this->assertFileExists($jsFile, 'Compiled JS asset file must exist');
    }
}
