<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class LoginTest extends TestCase
{
    use RefreshDatabase;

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
        User::factory()->create([
            'username' => 'admin-login-test',
            'role' => 'admin',
            'password' => Hash::make('AdminPass!2026'),
        ]);

        $response = $this->post(route('login.post'), [
            'username' => 'admin-login-test',
            'password' => 'AdminPass!2026',
        ]);

        $response->assertRedirect(route('admin.dashboard'));
    }

    public function test_user_can_login_as_customer(): void
    {
        User::factory()->create([
            'username' => 'pelanggan-login-test',
            'role' => 'pelanggan',
            'password' => Hash::make('CustPass!2026'),
        ]);

        $response = $this->post(route('login.post'), [
            'username' => 'pelanggan-login-test',
            'password' => 'CustPass!2026',
        ]);

        $response->assertRedirect(route('home'));
        $response->assertSessionHas('status');
    }
}
