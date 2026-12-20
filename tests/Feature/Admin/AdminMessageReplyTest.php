<?php

namespace Tests\Feature\Admin;

use App\Models\ContactMessage;
use App\Models\ContactMessageReply;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AdminMessageReplyTest extends TestCase
{
    use RefreshDatabase;

    public function test_admin_can_save_multiple_replies_and_filter_replied_messages(): void
    {
        $admin = User::factory()->admin()->create();
        $message = ContactMessage::factory()->create([
            'subject' => 'Need sizing help',
            'body' => 'Does this run small?',
        ]);
        ContactMessage::factory()->create(['subject' => 'Still waiting']);

        $this->actingAs($admin, 'admin')
            ->post(route('admin.messages.reply', $message), [
                'body' => 'True to size. This reply is stored locally.',
            ])
            ->assertRedirect(route('admin.messages.show', $message))
            ->assertSessionHas('status', fn (string $status): bool => str_contains($status, 'not emailed'));

        $this->actingAs($admin, 'admin')
            ->post(route('admin.messages.reply', $message), [
                'body' => 'A second stored reply for the same thread.',
            ])
            ->assertRedirect();

        $this->assertSame(2, ContactMessageReply::query()->where('contact_message_id', $message->id)->count());

        $this->actingAs($admin, 'admin')
            ->get(route('admin.messages.show', $message))
            ->assertOk()
            ->assertSee('True to size')
            ->assertSee('second stored reply')
            ->assertSee('Not emailed');

        $this->actingAs($admin, 'admin')
            ->get(route('admin.messages.index', ['status' => 'replied']))
            ->assertOk()
            ->assertSee('Need sizing help')
            ->assertSee('Replied')
            ->assertDontSee('Still waiting');

        $this->actingAs($admin, 'admin')
            ->get(route('admin.messages.index', ['status' => 'awaiting']))
            ->assertOk()
            ->assertSee('Still waiting')
            ->assertDontSee('Need sizing help');
    }
}
