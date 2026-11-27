<?php

namespace Tests\Feature\Recipient;

use App\Models\Category;
use App\Models\Event;
use App\Models\Template;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class RecipientExperienceViewTest extends TestCase
{
    use RefreshDatabase;

    protected Event $event;

    protected function setUp(): void
    {
        parent::setUp();

        $creator = User::factory()->create([
            'role' => 'creator',
            'approval_status' => 'approved',
        ]);

        $category = Category::create([
            'slug' => 'weddings',
            'name_en' => 'Weddings',
            'name_bn' => 'বিয়ে',
            'display_order' => 1,
            'is_active' => true,
        ]);

        $template = Template::create([
            'category_id' => $category->id,
            'slug' => 'royal-heritage-wedding',
            'name' => 'Royal Heritage Wedding',
            'is_active' => true,
        ]);

        $this->event = Event::create([
            'user_id' => $creator->id,
            'template_id' => $template->id,
            'slug' => 'interactive-experience-event',
            'title' => 'Tania & Farhan Royal Wedding',
            'primary_date' => now()->addDays(25),
            'status' => 'published',
            'published_at' => now(),
            'payload_data' => [
                'theme' => [
                    'colors' => [
                        'primary' => '#4A1521',
                        'secondary' => '#D4AF37',
                    ],
                ],
                'ambient_audio' => [
                    'id' => 'shehnai-sitar-harmony',
                    'title' => 'Shehnai & Sitar Harmony',
                ],
                'sections' => [
                    [
                        'type' => 'envelope_reveal',
                        'order' => 1,
                        'enabled' => true,
                        'content' => [
                            'wax_monogram' => 'উ',
                            'hint_text' => 'Tap to Break Seal & Unfold',
                        ],
                    ],
                    [
                        'type' => 'hero_header',
                        'order' => 2,
                        'enabled' => true,
                        'content' => [
                            'title' => 'Tania & Farhan Royal Wedding',
                            'title_bn' => 'তানিয়া ও ফারহানের শুভ বিবাহ',
                            'honorees' => 'Tania & Farhan',
                            'date' => 'Friday, December 18, 2026',
                            'venue' => 'Grand Ballroom, Dhaka',
                            'quote' => 'Together with our families, we invite you to share our joy.',
                        ],
                    ],
                    [
                        'type' => 'countdown_timer',
                        'order' => 3,
                        'enabled' => true,
                        'content' => [
                            'target_date' => now()->addDays(25)->format('Y-m-d\TH:i:s'),
                            'label' => 'Countdown to the Auspicious Moment',
                        ],
                    ],
                    [
                        'type' => 'rsvp_form',
                        'order' => 4,
                        'enabled' => true,
                        'content' => [
                            'heading' => 'Confirm Your Presence',
                            'max_party_size' => 5,
                        ],
                    ],
                    [
                        'type' => 'guestbook_wall',
                        'order' => 5,
                        'enabled' => true,
                        'content' => [
                            'heading' => 'Celebration Guestbook',
                        ],
                    ],
                    [
                        'type' => 'venue_map',
                        'order' => 6,
                        'enabled' => true,
                        'content' => [
                            'venue_name' => 'Grand Ballroom, Dhaka',
                            'address' => 'Airport Road, Dhaka 1206',
                        ],
                    ],
                ],
            ],
        ]);
    }

    public function test_recipient_page_renders_complete_interactive_microsite(): void
    {
        $response = $this->get(route('events.public', $this->event->slug));

        $response->assertOk()
            ->assertSee('Tania &amp; Farhan Royal Wedding', false)
            ->assertSee('উ')
            ->assertSee('Tap to Break Seal &amp; Unfold', false)
            ->assertSee('utsob-slot-envelope')
            ->assertSee('utsob-slot-countdown')
            ->assertSee('utsob-slot-rsvp')
            ->assertSee('utsob-slot-guestbook')
            ->assertSee('utsob-slot-map')
            ->assertSee('Open in Google / Apple Maps')
            ->assertSee('Google Calendar')
            ->assertSee('Apple / Outlook (.ics)');
    }

    public function test_audio_widget_and_manager_are_initialized_when_audio_configured(): void
    {
        $response = $this->get(route('events.public', $this->event->slug));

        $response->assertOk()
            ->assertSee('utsobAudioWidget')
            ->assertSee('UtsobAudioManager')
            ->assertSee('Music On');
    }
}
