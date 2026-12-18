<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Config;
use Tests\TestCase;

class StoreConsistencyTest extends TestCase
{
    use RefreshDatabase;

    public function test_store_config_has_required_single_source_of_truth_keys(): void
    {
        $store = config('store');

        $this->assertIsArray($store);
        $this->assertArrayHasKey('name', $store);
        $this->assertArrayHasKey('address', $store);
        $this->assertArrayHasKey('address_full', $store);
        $this->assertArrayHasKey('phone_display', $store);
        $this->assertArrayHasKey('whatsapp_number', $store);
        $this->assertArrayHasKey('email', $store);
        $this->assertArrayHasKey('open_hours', $store);
        $this->assertMatchesRegularExpression('/^\d+$/', (string) $store['whatsapp_number']);
    }

    public function test_overriding_store_config_updates_public_pages_and_wa_links(): void
    {
        Config::set('store.name', 'MEOW Purwokerto Uji');
        Config::set('store.address', 'Jl. Sudirman No. 99, Purwokerto');
        Config::set('store.address_full', 'Jl. Sudirman No. 99, Purwokerto Timur, Banyumas 53111');
        Config::set('store.phone_display', '0899-1234-5678');
        Config::set('store.whatsapp_number', '6289912345678');
        Config::set('store.email', 'uji@meowpetshop.test');
        Config::set('store.open_hours', 'Senin - Minggu 08.00 - 21.00 WIB');
        Config::set('store.open_hours_time', '08.00 - 21.00 WIB');

        foreach (['home', 'booking', 'location', 'about', 'blog', 'login'] as $routeName) {
            $response = $this->get(route($routeName));

            $response->assertStatus(200);
            $response->assertDontSee('628112688848', false);
            $response->assertDontSee('0811-2688-848', false);
            $response->assertDontSee('https://wa.me/?', false);
            $response->assertSee('6289912345678', false);
        }

        $locationResponse = $this->get(route('location'));
        $locationResponse->assertSee('0899-1234-5678', false);
        $locationResponse->assertSee('Jl. Sudirman No. 99, Purwokerto', false);

        $bookingResponse = $this->get(route('booking'));
        $bookingResponse->assertSee('0899-1234-5678', false);
        $bookingResponse->assertSee('Senin - Minggu 08.00 - 21.00 WIB', false);
    }

    public function test_navbar_cart_badge_is_hidden_when_empty_and_displays_dynamic_quantity_from_session(): void
    {
        $emptyResponse = $this->get(route('home'));
        $emptyResponse->assertStatus(200);
        $emptyResponse->assertSee('id="header-cart-btn"', false);
        $emptyResponse->assertDontSee('id="header-cart-badge"', false);
        $emptyResponse->assertSee('meow:cart-updated', false);

        $filledResponse = $this->withSession([
            'cart' => [
                ['id' => 10, 'qty' => 2],
                ['id' => 11, 'quantity' => 3],
            ],
        ])->get(route('home'));

        $filledResponse->assertStatus(200);
        $filledResponse->assertSee('id="header-cart-badge"', false);
        $filledResponse->assertSee('>5</span>', false);
    }

    public function test_booking_page_uses_indonesian_date_formatter_while_preserving_iso_date_inputs(): void
    {
        $response = $this->get(route('booking'));

        $response->assertStatus(200);
        $response->assertSee('function formatDateIndonesian(dateStr)', false);
        $response->assertSee("['Jan', 'Feb', 'Mar', 'Apr', 'Mei', 'Jun', 'Jul', 'Agu', 'Sep', 'Okt', 'Nov', 'Des']", false);
        $response->assertSee('function formatSlotTimeLabel(slotValue)', false);
        $response->assertSee('type="date" id="booking_date"', false);
        $response->assertSee('type="date" id="checkout_date"', false);
    }
}
