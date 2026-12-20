<?php

namespace Tests\Feature\Admin;

use App\Models\StoreSetting;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AdminStoreContentTest extends TestCase
{
    use RefreshDatabase;

    public function test_admin_can_edit_about_and_privacy_content(): void
    {
        $admin = User::factory()->admin()->create();

        $this->actingAs($admin, 'admin')
            ->put(route('admin.content.update'), [
                'about_body' => "Line one.\n\nLine two.",
                'privacy_policy_body' => "We respect your privacy.\n\nContact us with questions.",
            ])
            ->assertRedirect(route('admin.content.edit'));

        $settings = StoreSetting::query()->first();
        $this->assertNotNull($settings);
        $this->assertSame("Line one.\n\nLine two.", $settings->about_body);
        $this->assertSame("We respect your privacy.\n\nContact us with questions.", $settings->privacy_policy_body);

        $this->get(route('about'))
            ->assertOk()
            ->assertSee('Line one.', false)
            ->assertSee('Line two.', false);

        $this->get(route('privacy'))
            ->assertOk()
            ->assertSee('We respect your privacy.', false);

        $this->get(route('home'))
            ->assertOk()
            ->assertSee(route('privacy'), false)
            ->assertSee('Privacy policy', false);
    }

    public function test_storefront_uses_default_copy_when_database_is_empty(): void
    {
        $this->get(route('about'))
            ->assertOk()
            ->assertSee('modern clothing label', false)
            ->assertDontSee('educational clothing storefront', false);

        $this->get(route('privacy'))
            ->assertOk()
            ->assertSee('privacy policy explains', false);
    }
}
