<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class WelcomePageTest extends TestCase
{
    use RefreshDatabase;

    /**
     * Test the welcome page renders successfully with UTSOB branding.
     */
    public function test_welcome_page_renders_with_utsob_branding(): void
    {
        $response = $this->get('/');

        $response->assertStatus(200);
        $response->assertSee('UTSOB');
        $response->assertSee('উৎসব');
        $response->assertSee('Phase A Foundation');
        $response->assertSee('100% Free Platform');
    }
}
