<?php

namespace Tests\Feature\Admin;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AdminAuthTest extends TestCase
{
    use RefreshDatabase;

    public function test_guest_is_redirected_from_admin_dashboard(): void
    {
        $this->get('/admin')->assertRedirect(route('admin.login'));
    }

    public function test_customer_cannot_access_admin(): void
    {
        $user = User::factory()->create();

        $this->actingAs($user)->get('/admin')->assertRedirect(route('admin.login'));
    }

    public function test_admin_can_login_and_logout_without_affecting_the_storefront_guard(): void
    {
        $admin = User::factory()->admin()->create([
            'email' => 'admin@example.com',
            'password' => 'secret-pass',
        ]);

        $this->post('/admin/login', [
            'email' => 'admin@example.com',
            'password' => 'secret-pass',
        ])->assertRedirect(route('admin.dashboard'));

        $this->assertAuthenticatedAs($admin, 'admin');
        $this->assertGuest('web');

        $this->get('/')->assertOk()->assertSee('Login')->assertDontSee('My Account');

        $this->post('/admin/logout')->assertRedirect(route('admin.login'));
        $this->assertGuest('admin');
        $this->assertGuest('web');
    }

    public function test_storefront_login_does_not_open_the_admin_panel(): void
    {
        $customer = User::factory()->create([
            'email' => 'ada@example.com',
            'password' => 'secret-pass',
        ]);

        $this->post('/login', [
            'email' => 'ada@example.com',
            'password' => 'secret-pass',
        ])->assertRedirect(route('account.dashboard'));

        $this->assertAuthenticatedAs($customer, 'web');
        $this->assertGuest('admin');
        $this->get('/admin')->assertRedirect(route('admin.login'));
    }

    public function test_invalid_login_is_rejected(): void
    {
        $this->from('/admin/login')->post('/admin/login', [
            'email' => 'nobody@example.com',
            'password' => 'wrong',
        ])->assertRedirect('/admin/login')->assertSessionHasErrors('email');
    }

    public function test_customer_credentials_cannot_open_admin(): void
    {
        User::factory()->create([
            'email' => 'shopper@example.com',
            'password' => 'secret-pass',
        ]);

        $this->from('/admin/login')->post('/admin/login', [
            'email' => 'shopper@example.com',
            'password' => 'secret-pass',
        ])->assertRedirect('/admin/login')->assertSessionHasErrors('email');

        $this->assertGuest('admin');
        $this->assertGuest('web');
    }

    public function test_admin_credentials_cannot_open_the_storefront_account(): void
    {
        User::factory()->admin()->create([
            'email' => 'admin@example.com',
            'password' => 'secret-pass',
        ]);

        $this->from('/login')->post('/login', [
            'email' => 'admin@example.com',
            'password' => 'secret-pass',
        ])->assertRedirect('/login')->assertSessionHasErrors('email');

        $this->assertGuest('web');
        $this->assertGuest('admin');
    }
}
