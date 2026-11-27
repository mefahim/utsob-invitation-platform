<?php

namespace Tests\Feature\Catalog;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class LocaleToggleTest extends TestCase
{
    use RefreshDatabase;
    public function test_user_can_switch_locale_to_bengali(): void
    {
        $response = $this->get('/lang/bn');

        $response->assertRedirect();
        $response->assertSessionHas('locale', 'bn');

        // Subsequent request uses Bengali translations
        $followUp = $this->withSession(['locale' => 'bn'])->get('/');
        $followUp->assertStatus(200);
        $followUp->assertSee('উৎসবের আনন্দে জড়িয়ে থাকুক আভিজাত্য');
    }

    public function test_user_can_switch_locale_to_english(): void
    {
        $response = $this->get('/lang/en');

        $response->assertRedirect();
        $response->assertSessionHas('locale', 'en');

        $followUp = $this->withSession(['locale' => 'en'])->get('/');
        $followUp->assertStatus(200);
        $followUp->assertSee('Life’s Greatest Moments Deserve More Than a Text Message');
    }

    public function test_invalid_locale_is_ignored(): void
    {
        $response = $this->get('/lang/invalid-locale');

        $response->assertRedirect();
        $response->assertSessionMissing('locale');
    }
}
