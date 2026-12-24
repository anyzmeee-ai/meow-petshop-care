<?php

namespace Tests\Feature;

use App\Models\User;
use Exception;
use Illuminate\Support\Facades\Auth;
use Laravel\Socialite\Facades\Socialite;
use Laravel\Socialite\Two\User as SocialiteUser;
use Mockery;
use Tests\TestCase;

class GoogleAuthTest extends TestCase
{
    public function test_login_page_displays_google_sign_in_button(): void
    {
        $response = $this->get(route('login'));

        $response->assertStatus(200);
        $response->assertSee(route('google.login'), false);
        $response->assertSee('Masuk dengan Google', false);
    }

    public function test_register_page_displays_google_sign_up_button(): void
    {
        $response = $this->get(route('register'));

        $response->assertStatus(200);
        $response->assertSee(route('google.login'), false);
        $response->assertSee('Daftar dengan Google', false);
    }

    public function test_google_redirect_returns_redirect_response(): void
    {
        $response = $this->get(route('google.login'));

        $response->assertStatus(302);
        $this->assertStringContainsString('accounts.google.com', $response->headers->get('Location'));
    }

    public function test_google_callback_creates_and_authenticates_customer_user(): void
    {
        $abstractUser = Mockery::mock(SocialiteUser::class);
        $abstractUser->shouldReceive('getId')->andReturn('google_unique_id_999');
        $abstractUser->shouldReceive('getName')->andReturn('Google User Tester');
        $abstractUser->shouldReceive('getEmail')->andReturn('googletest@meowpetshop.com');
        $abstractUser->shouldReceive('getAvatar')->andReturn('https://lh3.googleusercontent.com/a/photo.jpg');

        $provider = Mockery::mock('Laravel\Socialite\Two\GoogleProvider');
        $provider->shouldReceive('user')->andReturn($abstractUser);

        Socialite::shouldReceive('driver')->with('google')->andReturn($provider);

        $response = $this->get(route('google.callback'));

        // Pengguna Google umum harus ber-role 'pelanggan' dan diarahkan ke beranda toko
        $response->assertRedirect(route('home'));
        $this->assertTrue(Auth::check());
        $this->assertEquals('googletest@meowpetshop.com', Auth::user()->email);
        $this->assertEquals('pelanggan', Auth::user()->role);
        $this->assertTrue(Auth::user()->isCustomer());
        $this->assertEquals('google_unique_id_999', Auth::user()->google_id);
        $this->assertEquals('https://lh3.googleusercontent.com/a/photo.jpg', Auth::user()->avatar);

        // Clean up test user
        User::where('email', 'googletest@meowpetshop.com')->delete();
    }

    public function test_google_callback_preserves_manually_created_admin_role(): void
    {
        $abstractUser = Mockery::mock(SocialiteUser::class);
        $abstractUser->shouldReceive('getId')->andReturn('google_admin_id_888');
        $abstractUser->shouldReceive('getName')->andReturn('Admin Toko MEOW');
        $abstractUser->shouldReceive('getEmail')->andReturn('admin@meowpetshop.com');
        $abstractUser->shouldReceive('getAvatar')->andReturn('https://lh3.googleusercontent.com/a/admin.jpg');

        $provider = Mockery::mock('Laravel\Socialite\Two\GoogleProvider');
        $provider->shouldReceive('user')->andReturn($abstractUser);

        Socialite::shouldReceive('driver')->with('google')->andReturn($provider);

        $response = $this->get(route('google.callback'));

        // Jika akun email memang sudah terdaftar manual sebagai admin, role admin tetap terjaga & diarahkan ke dashboard admin
        $response->assertRedirect(route('admin.dashboard'));
        $this->assertTrue(Auth::check());
        $this->assertEquals('admin', Auth::user()->role);
        $this->assertTrue(Auth::user()->isAdmin());
    }

    public function test_google_callback_handles_exception_and_redirects_to_login_with_error(): void
    {
        $provider = Mockery::mock('Laravel\Socialite\Two\GoogleProvider');
        $provider->shouldReceive('user')->andThrow(new Exception('OAuth authorization canceled'));

        Socialite::shouldReceive('driver')->with('google')->andReturn($provider);

        $response = $this->get(route('google.callback'));

        $response->assertRedirect(route('login'));
        $response->assertSessionHas('error');
    }
}
