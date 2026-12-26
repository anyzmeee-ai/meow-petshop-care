<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class RegisterTest extends TestCase
{
    use RefreshDatabase;

    public function test_register_page_can_be_rendered(): void
    {
        $response = $this->get(route('register'));

        $response->assertStatus(200);
        $response->assertSee('Daftar Akun Baru', false);
        $response->assertSee('mascot-wrapper', false);
        $response->assertSee('toggle-password-btn', false);
        $response->assertSee('toggle-password-confirm-btn', false);
    }

    public function test_register_displays_clear_indonesian_errors_and_preserves_old_inputs(): void
    {
        User::factory()->create(['email' => 'terdaftar@example.com']);

        $response = $this->from(route('register'))
            ->followingRedirects()
            ->post(route('register.post'), [
                'name' => 'Siti Uji',
                'phone' => 'abc',
                'email' => 'terdaftar@example.com',
                'password' => 'pendek',
                'password_confirmation' => 'beda1234',
            ]);

        $response->assertOk();
        $response->assertSee('Pendaftaran belum berhasil. Periksa data berikut:', false);
        $response->assertSee('Format nomor WhatsApp / HP tidak valid', false);
        $response->assertSee('Alamat email tersebut sudah terdaftar.', false);
        $response->assertSee('Kata sandi minimal harus 8 karakter.', false);
        $response->assertSee('value="Siti Uji"', false);
        $response->assertSee('value="terdaftar@example.com"', false);
    }

    public function test_register_saves_phone_number_on_valid_submission(): void
    {
        $response = $this->post(route('register.post'), [
            'name' => 'Andi Baru',
            'phone' => '081234567899',
            'email' => 'andi-baru@example.com',
            'password' => 'AmanBanget!2026',
            'password_confirmation' => 'AmanBanget!2026',
        ]);

        $response->assertRedirect(route('home'));
        $user = User::where('email', 'andi-baru@example.com')->firstOrFail();
        $this->assertSame('081234567899', $user->phone);
    }
}
