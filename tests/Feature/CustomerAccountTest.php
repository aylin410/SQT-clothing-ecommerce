<?php

namespace Tests\Feature;

use Tests\TestCase;

class CustomerAccountTest extends TestCase
{
    public function test_account_routes_redirect_guests_to_login(): void
    {
        $this->get('/account')->assertRedirect(route('login'));
    }
}
