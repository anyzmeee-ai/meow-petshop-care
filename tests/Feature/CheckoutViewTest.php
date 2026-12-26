<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Config;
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

    public function test_checkout_page_renders_unified_cards_active_shop_nav_and_whatsapp_svg(): void
    {
        $user = User::factory()->create(['role' => 'pelanggan']);

        $response = $this->actingAs($user)->get(route('checkout.index'));

        $response->assertStatus(200);
        $response->assertSee('class="sr-only"', false);
        $response->assertSee('selection-indicator absolute top-3 right-3', false);
        $response->assertSee('border-2 border-orange-500 bg-orange-50/40 ring-1 ring-orange-500/20', false);
        $response->assertSee('border border-slate-200 bg-white hover:border-orange-300', false);
        $response->assertSee('bg-white rounded-2xl border border-stone-200/80 p-6 pb-7 shadow-sm', false);
        $response->assertSee('fill-current text-emerald-600 shrink-0', false);
        $response->assertSee('Bantuan CS WhatsApp', false);
        $response->assertSee('text-[#f97316] font-bold', false);
        $response->assertDontSee('Scan Instan', false);
        $response->assertDontSee('Verifikasi Manual', false);
        $response->assertDontSee('Tunai / EDC', false);

        $html = $response->getContent();
        $this->assertMatchesRegularExpression(
            '/<a href="[^"]*\/catalog"\s+class="[^"]*text-\[#f97316\] font-bold[^"]*">\s*Shop\s*<\/a>/',
            $html
        );
    }

    public function test_checkout_page_renders_dynamic_pickup_info_leaflet_map_cart_edit_link_and_scrollable_items(): void
    {
        $user = User::factory()->create(['role' => 'pelanggan']);

        $response = $this->actingAs($user)->get(route('checkout.index'));

        $response->assertStatus(200);
        $response->assertSee('id="store-pickup-info-card"', false);
        $response->assertSee('Buka Lokasi Toko di Google Maps', false);
        $response->assertSee(config('store.address'), false);
        $response->assertSee(config('store.open_hours'), false);
        $response->assertSee('Catatan Pesanan / Estimasi Jam Ambil (Opsional)', false);

        $response->assertSee('leaflet@1.9.4/dist/leaflet.css', false);
        $response->assertSee('leaflet@1.9.4/dist/leaflet.js', false);
        $response->assertSee('relative z-0 isolate', false);
        $response->assertSee('id="shipping-map"', false);
        $response->assertSee('h-56 w-full rounded-xl border border-slate-200 overflow-hidden', false);
        $response->assertSee('id="shipping_maps_link"', false);
        $response->assertDontSee('id="shipping-map-search"', false);
        $response->assertDontSee('Cek di Google Maps', false);
        $response->assertSee('Gunakan Lokasi Saya (GPS)', false);
        $response->assertSee('invalidateSize()', false);
        $response->assertSee('nominatim.openstreetmap.org/reverse', false);
        $response->assertSee('(Wajib diisi)', false);

        $response->assertSee('id="checkout-edit-cart-btn"', false);
        $response->assertSee('openCheckoutCartEditor()', false);
        $response->assertSee('id="checkout-items-list" class="max-h-64 overflow-y-auto pr-1 space-y-3 mb-5"', false);
    }

    public function test_checkout_page_renders_dynamic_customer_defaults_coverage_note_payment_info_and_session_error(): void
    {
        $user = User::factory()->create([
            'role' => 'pelanggan',
            'name' => 'Ahmad Uji',
            'phone' => '081234500999',
        ]);

        $response = $this->actingAs($user)
            ->withSession(['error' => 'Stok tidak mencukupi untuk produk uji.'])
            ->get(route('checkout.index'));

        $response->assertStatus(200);
        $response->assertSee('placeholder="Contoh: Risa Ananda"', false);
        $response->assertSee('value="Ahmad Uji"', false);
        $response->assertSee('value="081234500999"', false);
        $response->assertSee('Tarif flat Rp 15.000 berlaku untuk area Purwokerto Timur, Barat, Utara, Selatan, dan sekitarnya.', false);
        $response->assertSee('id="checkout-payment-info-box"', false);
        $response->assertSee('Kode QRIS resmi MEOW Petshop &amp; Care beserta formulir unggah bukti pembayaran', false);
        $response->assertSee('Nomor rekening resmi BCA/Mandiri MEOW Petshop & Care', false);
        $response->assertSee('Pembayaran dapat dilakukan secara tunai atau debit saat kurir tiba', false);
        $response->assertSee('Stok tidak mencukupi untuk produk uji.', false);
    }

    public function test_checkout_whatsapp_help_link_and_store_info_use_centralized_config_with_dynamic_greeting(): void
    {
        Config::set('store.name', 'MEOW Outlet Sentral');
        Config::set('store.address', 'Jl. Jend. Ahmad Yani No. 88, Purwokerto');
        Config::set('store.phone_display', '0877-7000-111');
        Config::set('store.whatsapp_number', '628777000111');
        Config::set('store.open_hours', 'Setiap Hari 08.00 - 21.00 WIB');
        Config::set('store.maps_url', 'https://maps.google.com/?q=-7.4200,109.2300');

        $user = User::factory()->create(['role' => 'pelanggan']);

        $response = $this->actingAs($user)
            ->withSession([
                'cart' => [
                    ['id' => 1, 'qty' => 2, 'price' => 50000],
                    ['id' => 2, 'qty' => 1, 'price' => 35000],
                ],
            ])
            ->get(route('checkout.index'));

        $response->assertStatus(200);
        $response->assertDontSee('628112688848', false);
        $response->assertDontSee('0811-2688-848', false);
        $response->assertDontSee('Jl. Jatiwinangun No. 27', false);
        $response->assertDontSee('https://wa.me/?', false);

        $expectedGreeting = rawurlencode('Halo Admin MEOW Outlet Sentral, saya butuh bantuan terkait pesanan di halaman Checkout (3 produk, subtotal Rp 135.000).');
        $response->assertSee('href="https://wa.me/628777000111?text='.$expectedGreeting.'"', false);
        $response->assertSee('target="_blank"', false);
        $response->assertSee('rel="noopener noreferrer"', false);
        $response->assertSee('0877-7000-111', false);
        $response->assertSee('Jl. Jend. Ahmad Yani No. 88, Purwokerto', false);
        $response->assertSee('Setiap Hari 08.00 - 21.00 WIB', false);
        $response->assertSee('https://maps.google.com/?q=-7.4200,109.2300', false);
    }
}
