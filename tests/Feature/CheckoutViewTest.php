<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class CheckoutViewTest extends TestCase
{
    use RefreshDatabase;

    public function test_checkout_page_renders_successfully_for_authenticated_user(): void
    {
        $user = User::factory()->create(['role' => 'pelanggan', 'name' => 'Ahmad Pelanggan']);

        $response = $this->actingAs($user)->get(route('checkout.index'));

        $response->assertStatus(200);
        $response->assertSee('Formulir Checkout', false);
        $response->assertSee('Metode Pengiriman', false);
        $response->assertSee('Metode Pembayaran', false);
        $response->assertSee('Kurir Antar Toko', false);
        $response->assertSee('Ambil di Toko', false);
        $response->assertSee('Transfer Bank', false);
    }

    public function test_cart_drawer_has_link_to_checkout(): void
    {
        $response = $this->get(route('home'));

        $response->assertStatus(200);
        $response->assertSee(route('checkout.index'), false);
    }

    public function test_checkout_page_uses_meow_petshop_cart_storage_key(): void
    {
        $user = User::factory()->create(['role' => 'pelanggan']);

        $response = $this->actingAs($user)->get(route('checkout.index'));

        $response->assertStatus(200);
        $response->assertSee('const MEOW_CART_KEY = \'meow_petshop_cart\';', false);
        $response->assertSee('getCheckoutCart', false);
    }
}
