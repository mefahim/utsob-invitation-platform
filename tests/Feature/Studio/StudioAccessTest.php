<?php

namespace Tests\Feature\Studio;

use App\Models\Category;
use App\Models\Event;
use App\Models\Template;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class StudioAccessTest extends TestCase
{
    use RefreshDatabase;

    protected User $approvedUser;
    protected User $pendingUser;
    protected Template $template;

    protected function setUp(): void
    {
        parent::setUp();

        $this->approvedUser = User::factory()->create([
            'role' => 'creator',
            'approval_status' => 'approved',
        ]);

        $this->pendingUser = User::factory()->create([
            'role' => 'creator',
            'approval_status' => 'pending',
        ]);

        $category = Category::create([
            'slug' => 'weddings',
            'name_en' => 'Weddings',
            'name_bn' => 'বিয়ে',
            'display_order' => 1,
            'is_active' => true,
        ]);

        $this->template = Template::create([
            'category_id' => $category->id,
            'slug' => 'royal-heritage-wedding',
            'name' => 'Royal Heritage Wedding',
            'is_active' => true,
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
            ],
        ]);
    }

    public function test_guest_is_redirected_to_login(): void
    {
        $response = $this->get('/studio/create');
        $response->assertRedirect('/login');
    }

    public function test_pending_user_is_redirected_to_approval_pending(): void
    {
        $response = $this->actingAs($this->pendingUser)->get('/studio/create');
        $response->assertRedirect('/approval-pending');
    }

    public function test_approved_user_can_initialize_draft_and_is_redirected_to_editor(): void
    {
        $response = $this->actingAs($this->approvedUser)
            ->get("/studio/create?template={$this->template->slug}");

        $response->assertRedirect();
        
        $event = Event::where('user_id', $this->approvedUser->id)->first();
        $this->assertNotNull($event);
        $this->assertEquals('draft', $event->status);
        $this->assertEquals($this->template->id, $event->template_id);

        $response->assertRedirect(route('studio.edit', ['event' => $event->slug]));
    }

    public function test_creator_can_access_their_own_editor(): void
    {
        $event = Event::create([
            'user_id' => $this->approvedUser->id,
            'template_id' => $this->template->id,
            'slug' => 'my-editor-test',
            'title' => 'My Celebration',
            'status' => 'draft',
            'payload_data' => ['sections' => []],
        ]);

        $response = $this->actingAs($this->approvedUser)->get("/studio/{$event->slug}");
        $response->assertOk()
            ->assertSee('Creation Studio')
            ->assertSee('My Celebration');
    }

    public function test_creator_cannot_access_another_creators_draft(): void
    {
        $otherUser = User::factory()->create([
            'role' => 'creator',
            'approval_status' => 'approved',
        ]);

        $event = Event::create([
            'user_id' => $otherUser->id,
            'template_id' => $this->template->id,
            'slug' => 'secret-celebration',
            'title' => 'Secret Celebration',
            'status' => 'draft',
            'payload_data' => ['sections' => []],
        ]);

        $response = $this->actingAs($this->approvedUser)->get("/studio/{$event->slug}");
        $response->assertForbidden();
    }
}
