<?php

namespace Tests\Feature;

use Tests\TestCase;

class LoginTest extends TestCase
{
    public function test_login_page_can_be_rendered(): void
    {
        $response = $this->get(route('login'));

        $response->assertStatus(200);
        $response->assertSee('Selamat datang kembali!', false);
        $response->assertSee('pet shop n care', false);
        $response->assertSee('mascot-wrapper', false);
        $response->assertSee('toggle-password-btn', false);
    }

    public function test_user_can_login_as_admin(): void
    {
        $response = $this->post(route('login.post'), [
            'username' => 'admin',
            'password' => 'password123',
        ]);

        $response->assertRedirect(route('admin.dashboard'));
    }

    public function test_user_can_login_as_customer(): void
    {
        $response = $this->post(route('login.post'), [
            'username' => 'pelanggan',
            'password' => 'password123',
        ]);

        $response->assertRedirect(route('home'));
        $response->assertSessionHas('status');
    }
}
