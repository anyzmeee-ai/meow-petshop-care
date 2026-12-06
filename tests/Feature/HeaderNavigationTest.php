<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class HeaderNavigationTest extends TestCase
{
    use RefreshDatabase;

    public function test_guest_sees_cart_and_wishlist_in_header(): void
    {
        $response = $this->get('/');

        $response->assertStatus(200);
        $response->assertSee('id="header-wishlist-btn"', false);
        $response->assertSee('id="header-cart-btn"', false);
        $response->assertSee('Lanjut ke Checkout', false);
        $response->assertDontSee('Pesan Cepat via WhatsApp', false);
    }

    public function test_customer_sees_cart_and_wishlist_in_header(): void
    {
        $customer = User::factory()->create([
            'role' => 'pelanggan',
            'phone' => '081234567890',
            'username' => 'pelanggan_meow',
        ]);

        $response = $this->actingAs($customer)->get('/');

        $response->assertStatus(200);
        $response->assertSee('id="header-wishlist-btn"', false);
        $response->assertSee('id="header-cart-btn"', false);
        $response->assertSee('Akun Saya', false);
        $response->assertSee('@pelanggan_meow', false);
        $response->assertSee('081234567890', false);
        $response->assertSee('Pesanan produk saya', false);
        $response->assertSee('Pesanan layanan saya', false);
        $response->assertSee('Hubungi CS', false);
        $response->assertSee('Logout', false);
        $response->assertDontSee('Masuk Panel Admin', false);
        $response->assertDontSee('user-check', false);
    }

    public function test_admin_also_sees_cart_and_wishlist_in_header_and_only_admin_panel_link(): void
    {
        $admin = User::factory()->create([
            'role' => 'admin',
        ]);

        $response = $this->actingAs($admin)->get('/');

        $response->assertStatus(200);
        $response->assertSee('id="header-wishlist-btn"', false);
        $response->assertSee('id="header-cart-btn"', false);
        $response->assertSee('Masuk Panel Admin', false);
        $response->assertDontSee('Pesanan produk saya', false);
        $response->assertDontSee('Pesanan layanan saya', false);
        $response->assertDontSee('Hubungi CS', false);
        $response->assertDontSee('user-check', false);
    }

    public function test_superadmin_sees_cart_and_wishlist_and_only_admin_panel_link(): void
    {
        $superadmin = User::where('email', 'superadmin@meowpetshop.com')->first();
        if (! $superadmin) {
            $superadmin = User::factory()->create([
                'role' => 'admin',
                'email' => 'superadmin_test@meowpetshop.com',
                'username' => 'superadmin_test',
            ]);
        }

        $response = $this->actingAs($superadmin)->get('/');

        $response->assertStatus(200);
        $response->assertSee('id="header-wishlist-btn"', false);
        $response->assertSee('id="header-cart-btn"', false);
        $response->assertSee('Masuk Panel Admin', false);
        $response->assertDontSee('Pesanan produk saya', false);
        $response->assertDontSee('Pesanan layanan saya', false);
        $response->assertDontSee('Hubungi CS', false);
        $response->assertDontSee('user-check', false);
    }
}
