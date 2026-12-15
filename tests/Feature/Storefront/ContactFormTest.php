<?php

namespace Tests\Feature\Storefront;

use App\Models\ContactMessage;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ContactFormTest extends TestCase
{
    use RefreshDatabase;

    public function test_guest_can_submit_a_contact_message(): void
    {
        $this->from(route('contact'))
            ->post(route('contact.store'), [
                'name' => 'Ada Guest',
                'email' => 'ada@example.com',
                'subject' => 'Sizing question',
                'message' => 'Does the oxford run large?',
            ])
            ->assertRedirect(route('contact'))
            ->assertSessionHas('status');

        $this->assertDatabaseHas('contact_messages', [
            'name' => 'Ada Guest',
            'email' => 'ada@example.com',
            'subject' => 'Sizing question',
            'user_id' => null,
        ]);

        $this->get(route('contact'))
            ->assertOk()
            ->assertSee('stored for the store administrators')
            ->assertDontSee('Coming Soon');
    }

    public function test_signed_in_customer_is_prefilling_and_linked_on_submit(): void
    {
        $user = User::factory()->create([
            'name' => 'Ada Shopper',
            'email' => 'ada@example.com',
        ]);

        $this->actingAs($user)
            ->get(route('contact'))
            ->assertOk()
            ->assertSee('value="Ada Shopper"', false)
            ->assertSee('value="ada@example.com"', false);

        $this->actingAs($user)
            ->post(route('contact.store'), [
                'name' => 'Ada Shopper',
                'email' => 'ada@example.com',
                'subject' => 'Order help',
                'message' => 'Where is my order?',
            ]);

        $this->assertSame($user->id, ContactMessage::query()->first()->user_id);
    }

    public function test_invalid_contact_payload_is_rejected(): void
    {
        $this->from(route('contact'))
            ->post(route('contact.store'), [])
            ->assertRedirect(route('contact'))
            ->assertSessionHasErrors(['name', 'email', 'subject', 'message']);

        $this->assertDatabaseCount('contact_messages', 0);
    }

    public function test_informational_pages_no_longer_describe_a_preview_catalog(): void
    {
        $this->get(route('about'))->assertOk()->assertDontSee('CatalogPreview')->assertDontSee('UI preview only');
        $this->get(route('faq'))->assertOk()->assertDontSee('CatalogPreview')->assertSee('Yes. The shop');
        $this->get(route('shipping'))->assertOk()->assertDontSee('Coming Soon');
    }
}
