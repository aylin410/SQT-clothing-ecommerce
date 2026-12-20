<?php

namespace Tests\Feature\Admin;

use App\Models\ContactMessage;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AdminContactMessageTest extends TestCase
{
    use RefreshDatabase;

    public function test_admin_can_list_filter_and_toggle_read_state(): void
    {
        $admin = User::factory()->admin()->create();
        $unread = ContactMessage::factory()->create([
            'name' => 'Ada Guest',
            'email' => 'ada@example.com',
            'subject' => 'Sizing question',
        ]);
        $read = ContactMessage::factory()->read()->create([
            'subject' => 'Already seen',
        ]);

        $this->actingAs($admin, 'admin')
            ->get(route('admin.messages.index'))
            ->assertOk()
            ->assertSee('Sizing question')
            ->assertSee('Already seen')
            ->assertSee('Messages (1)');

        $this->actingAs($admin, 'admin')
            ->get(route('admin.messages.index', ['status' => 'unread']))
            ->assertOk()
            ->assertSee('Sizing question')
            ->assertDontSee('Already seen');

        $this->actingAs($admin, 'admin')
            ->get(route('admin.messages.show', $unread))
            ->assertOk()
            ->assertSee($unread->body)
            ->assertSee('Sizing question');

        $this->assertNotNull($unread->fresh()->read_at);

        $this->actingAs($admin, 'admin')
            ->patch(route('admin.messages.unread', $unread))
            ->assertRedirect();

        $this->assertNull($unread->fresh()->read_at);
    }

    public function test_customer_cannot_open_admin_messages(): void
    {
        $customer = User::factory()->create();
        $message = ContactMessage::factory()->create();

        $this->actingAs($customer)
            ->get(route('admin.messages.index'))
            ->assertRedirect(route('admin.login'));

        $this->actingAs($customer)
            ->get(route('admin.messages.show', $message))
            ->assertRedirect(route('admin.login'));
    }
}
