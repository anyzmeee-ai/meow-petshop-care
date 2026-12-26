<?php

namespace Tests\Feature;

use App\Models\Booking;
use App\Models\HotelRoom;
use App\Models\ServicePackage;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class BookingCustomerSyncTest extends TestCase
{
    use RefreshDatabase;

    public function test_authenticated_user_booking_associates_user_id_and_redirects_to_portal(): void
    {
        $user = User::factory()->create([
            'role' => 'pelanggan',
            'name' => 'Budi Pelanggan Baru',
        ]);

        $package = ServicePackage::first() ?? ServicePackage::create([
            'name' => 'Grooming Regular',
            'slug' => 'grooming-regular-test',
            'service_type' => 'grooming',
            'price' => 75000,
            'is_active' => true,
        ]);

        $payload = [
            'service_package_id' => $package->id,
            'customer_name' => 'Budi Pelanggan Baru',
            'customer_phone' => '081234567899',
            'pet_name' => 'Milo',
            'pet_type' => 'kucing',
            'pet_weight' => 4.2,
            'booking_date' => now()->addDay()->toDateString(),
            'session_time' => 'pagi',
            'service_method' => 'walk_in',
            'terms_accepted' => true,
        ];

        $response = $this->actingAs($user)->post(route('booking.post'), $payload);

        $booking = Booking::where('customer_name', 'Budi Pelanggan Baru')->latest('id')->first();
        $this->assertNotNull($booking);
        $this->assertEquals($user->id, $booking->user_id);
        $this->assertEquals('pending', $booking->status);
        $this->assertEquals('Milo', $booking->pet_name);

        $response->assertRedirect(route('account.orders', ['tab' => 'bookings']));
    }

    public function test_booking_stores_pet_breed_pickup_landmark_and_slot_metadata(): void
    {
        $package = ServicePackage::first() ?? ServicePackage::create([
            'name' => 'Grooming Basic Test',
            'slug' => 'grooming-basic-test',
            'service_type' => 'grooming',
            'price' => 65000,
            'is_active' => true,
        ]);

        $response = $this->postJson(route('booking.post'), [
            'service_type' => 'grooming',
            'service_package_id' => $package->id,
            'payment_method' => 'pay_on_site',
            'customer_name' => 'Dina Wijaya',
            'customer_phone' => '081234567801',
            'pet_name' => 'Snowy',
            'pet_type' => 'anjing',
            'pet_breed' => 'Pomeranian',
            'pet_weight' => 3.1,
            'booking_date' => now()->addDay()->toDateString(),
            'booking_slot' => 'Pagi 11:00 WIB',
            'pickup_service' => true,
            'pickup_address' => 'Jl. Jend. Sudirman No. 10, Purwokerto',
            'pickup_landmark' => 'Dekat Alun-Alun Purwokerto',
            'notes' => 'Bulu gampang kusut',
            'terms_accepted' => true,
        ]);

        $response->assertStatus(200)->assertJson(['success' => true]);

        $booking = Booking::where('customer_name', 'Dina Wijaya')->latest('id')->first();
        $this->assertNotNull($booking);
        $this->assertEquals('anjing', $booking->pet_type);
        $this->assertEquals('pagi', $booking->session_time);
        $this->assertEquals('pickup_delivery', $booking->service_method);
        $this->assertStringContainsString('Jl. Jend. Sudirman No. 10, Purwokerto', (string) $booking->pickup_address);
        $this->assertStringContainsString('Dekat Alun-Alun Purwokerto', (string) $booking->pickup_address);
        $this->assertStringContainsString('Ras: Pomeranian', (string) $booking->special_notes);
        $this->assertStringContainsString('Slot Jam: Pagi 11:00 WIB', (string) $booking->special_notes);
        $this->assertStringContainsString('Bulu gampang kusut', (string) $booking->special_notes);
    }

    public function test_booking_page_marks_booked_active_slots_as_full_and_ignores_cancelled(): void
    {
        $package = ServicePackage::first() ?? ServicePackage::create([
            'name' => 'Grooming Slot Test',
            'slug' => 'grooming-slot-test',
            'service_type' => 'grooming',
            'price' => 65000,
            'is_active' => true,
        ]);

        Booking::create([
            'booking_code' => 'BK-FULL01',
            'service_package_id' => $package->id,
            'customer_name' => 'Rina',
            'customer_phone' => '08111111111',
            'pet_name' => 'Kiki',
            'pet_type' => 'kucing',
            'pet_weight' => 3.5,
            'booking_date' => now()->toDateString(),
            'session_time' => 'pagi',
            'special_notes' => 'Slot Jam: Pagi 09:00 WIB',
            'total_price' => 65000,
            'status' => 'confirmed',
        ]);

        Booking::create([
            'booking_code' => 'BK-CANC01',
            'service_package_id' => $package->id,
            'customer_name' => 'Batal',
            'customer_phone' => '08222222222',
            'pet_name' => 'Mimi',
            'pet_type' => 'kucing',
            'pet_weight' => 3.0,
            'booking_date' => now()->toDateString(),
            'session_time' => 'siang',
            'special_notes' => 'Slot Jam: Siang 13:30 WIB',
            'total_price' => 65000,
            'status' => 'cancelled',
        ]);

        $response = $this->get(route('booking'));

        $response->assertStatus(200);
        $response->assertViewHas('bookedSlots', function (array $bookedSlots): bool {
            return in_array('Pagi 09:00 WIB', $bookedSlots, true)
                && ! in_array('Siang 13:30 WIB', $bookedSlots, true);
        });
        $response->assertSee('Penuh', false);
        $response->assertSee('Tersedia', false);
    }

    public function test_booking_requires_terms_accepted_and_valid_checkout_date(): void
    {
        $package = ServicePackage::create([
            'name' => 'Boarding VIP Test',
            'slug' => 'boarding-vip-test',
            'service_type' => 'boarding',
            'description' => 'Kamar ber-AC',
            'duration_label' => 'Per Malam',
            'price' => 75000,
            'is_active' => true,
        ]);

        $missingTerms = $this->postJson(route('booking.post'), [
            'service_type' => 'grooming',
            'service_package_id' => $package->id,
            'customer_name' => 'Tanpa Centang',
            'customer_phone' => '081234567890',
            'pet_name' => 'Coco',
            'pet_type' => 'kucing',
            'booking_date' => now()->addDay()->toDateString(),
        ]);

        $missingTerms->assertStatus(422)
            ->assertJsonValidationErrors(['terms_accepted']);

        $invalidCheckout = $this->postJson(route('booking.post'), [
            'service_type' => 'hotel',
            'service_package_id' => $package->id,
            'customer_name' => 'Checkout Salah',
            'customer_phone' => '081234567890',
            'pet_name' => 'Coco',
            'pet_type' => 'kucing',
            'booking_date' => '2026-12-20',
            'check_out_date' => '2026-12-20',
            'terms_accepted' => true,
        ]);

        $invalidCheckout->assertStatus(422)
            ->assertJsonValidationErrors(['check_out_date']);
    }

    public function test_boarding_combo_and_vet_bookings_compute_prices_and_store_stay_fields(): void
    {
        $grooming = ServicePackage::create([
            'name' => 'Basic Grooming',
            'slug' => 'basic-grooming-logic',
            'service_type' => 'grooming',
            'description' => 'Mandi sehat',
            'duration_label' => '60 Menit',
            'price' => 65000,
            'is_active' => true,
        ]);

        $boarding = ServicePackage::create([
            'name' => 'Kamar Standar AC',
            'slug' => 'kamar-standar-logic',
            'service_type' => 'boarding',
            'description' => 'Kamar AC',
            'duration_label' => 'Per Malam',
            'price' => 45000,
            'is_active' => true,
        ]);

        // 1. Boarding 3 nights: 45.000 * 3 = 135.000
        $hotelCheckIn = now()->addDays(1)->toDateString();
        $hotelCheckOut = now()->addDays(4)->toDateString();
        $hotelRes = $this->postJson(route('booking.post'), [
            'service_type' => 'hotel',
            'service_package_id' => $boarding->id,
            'customer_name' => 'Hotel Guest',
            'customer_phone' => '08129000111',
            'pet_name' => 'Boba',
            'pet_type' => 'kucing',
            'booking_date' => $hotelCheckIn,
            'check_out_date' => $hotelCheckOut,
            'booking_slot' => 'Pagi 09:00 WIB',
            'terms_accepted' => true,
        ]);

        $hotelRes->assertOk()->assertJson(['success' => true]);
        $hotelBooking = Booking::where('customer_name', 'Hotel Guest')->firstOrFail();
        $this->assertEquals($hotelCheckOut, $hotelBooking->check_out_date->toDateString());
        $this->assertEquals(3, $hotelBooking->duration_nights);
        $this->assertEquals(135000, $hotelBooking->total_price);

        // 2. Combo 2 nights: 65.000 + (45.000 * 2) = 155.000
        $comboCheckIn = now()->addDays(5)->toDateString();
        $comboCheckOut = now()->addDays(7)->toDateString();
        $comboRes = $this->postJson(route('booking.post'), [
            'service_type' => 'combo',
            'grooming_package_id' => $grooming->id,
            'hotel_package_id' => $boarding->id,
            'customer_name' => 'Combo Guest',
            'customer_phone' => '08129000222',
            'pet_name' => 'Pudding',
            'pet_type' => 'kucing',
            'booking_date' => $comboCheckIn,
            'check_out_date' => $comboCheckOut,
            'booking_slot' => 'Pagi 11:00 WIB',
            'terms_accepted' => true,
        ]);

        $comboRes->assertOk()->assertJson(['success' => true]);
        $comboBooking = Booking::where('customer_name', 'Combo Guest')->firstOrFail();
        $this->assertEquals(2, $comboBooking->duration_nights);
        $this->assertEquals(155000, $comboBooking->total_price);
        $this->assertStringContainsString('Paket Kombo:', (string) $comboBooking->special_notes);

        // 3. Vet clinical service fallback tariff: vet-vaksinasi = 125.000
        $vetDate = now()->addDays(8)->toDateString();
        $vetRes = $this->postJson(route('booking.post'), [
            'service_type' => 'vet',
            'service_package_id' => 'vet-vaksinasi',
            'vet_service_name' => 'Vaksinasi Lengkap',
            'customer_name' => 'Vet Guest',
            'customer_phone' => '08129000333',
            'pet_name' => 'Chibi',
            'pet_type' => 'kucing',
            'booking_date' => $vetDate,
            'booking_slot' => 'Siang 13:30 WIB',
            'terms_accepted' => true,
        ]);

        $vetRes->assertOk()->assertJson(['success' => true]);
        $vetBooking = Booking::where('customer_name', 'Vet Guest')->firstOrFail();
        $this->assertNull($vetBooking->check_out_date);
        $this->assertNull($vetBooking->duration_nights);
        $this->assertEquals(125000, $vetBooking->total_price);
        $this->assertStringContainsString('Layanan Klinik: Vaksinasi Lengkap', (string) $vetBooking->special_notes);
    }

    public function test_booking_stores_and_validates_pickup_maps_link_and_renders_leaflet_picker(): void
    {
        $pageResponse = $this->get(route('booking'));

        $pageResponse->assertStatus(200);
        $pageResponse->assertSee('leaflet@1.9.4/dist/leaflet.css', false);
        $pageResponse->assertSee('leaflet@1.9.4/dist/leaflet.js', false);
        $pageResponse->assertSee('relative z-0 isolate', false);
        $pageResponse->assertSee('id="pickup-map"', false);
        $pageResponse->assertSee('id="pickup_maps_link"', false);
        $pageResponse->assertDontSee('id="pickup-map-search"', false);
        $pageResponse->assertDontSee('Cek di Google Maps', false);
        $pageResponse->assertSee('Gunakan Lokasi Saya (GPS)', false);
        $pageResponse->assertSee('invalidateSize()', false);
        $pageResponse->assertSee('nominatim.openstreetmap.org/reverse', false);
        $pageResponse->assertSee('https://www.google.com/maps?q=', false);
        $pageResponse->assertSee('lg:col-span-4 self-start space-y-6', false);
        $pageResponse->assertSee('hotel-room-availability-banner', false);
        $pageResponse->assertSee('(Wajib diisi)', false);
        $pageResponse->assertSee('Bayar ke Petugas / Kasir', false);
        $pageResponse->assertSee('menginformasikan kondisi/keluhan kesehatan anabul', false);
        $pageResponse->assertSee('PICKUP_DELIVERY_FEE =', false);
        $pageResponse->assertSee('(+Rp 15.000)', false);

        $package = ServicePackage::first() ?? ServicePackage::create([
            'name' => 'Grooming Maps Test',
            'slug' => 'grooming-maps-test',
            'service_type' => 'grooming',
            'price' => 65000,
            'is_active' => true,
        ]);

        $mapsUrl = 'https://www.google.com/maps?q=-7.424300,109.239100';

        $validPickup = $this->postJson(route('booking.post'), [
            'service_type' => 'grooming',
            'service_package_id' => $package->id,
            'customer_name' => 'Sari Maps',
            'customer_phone' => '081234567888',
            'pet_name' => 'Koko',
            'pet_type' => 'kucing',
            'booking_date' => now()->addDay()->toDateString(),
            'booking_slot' => 'Pagi 09:00 WIB',
            'pickup_service' => true,
            'pickup_address' => 'Jl. Jatiwinangun No. 27, Purwokerto Lor',
            'pickup_landmark' => 'Rumah pagar hitam',
            'pickup_maps_link' => $mapsUrl,
            'terms_accepted' => true,
        ]);

        $validPickup->assertOk()->assertJson(['success' => true]);
        $booking = Booking::where('customer_name', 'Sari Maps')->firstOrFail();
        $this->assertEquals($mapsUrl, $booking->pickup_maps_link);

        $invalidMaps = $this->postJson(route('booking.post'), [
            'service_type' => 'grooming',
            'service_package_id' => $package->id,
            'customer_name' => 'Maps Invalid',
            'customer_phone' => '081234567889',
            'pet_name' => 'Momo',
            'pet_type' => 'kucing',
            'booking_date' => now()->addDay()->toDateString(),
            'pickup_service' => true,
            'pickup_address' => 'Jl. Ringin Tirto',
            'pickup_maps_link' => 'bukan-url-valid',
            'terms_accepted' => true,
        ]);

        $invalidMaps->assertStatus(422)
            ->assertJsonValidationErrors(['pickup_maps_link']);

        $walkInBooking = $this->postJson(route('booking.post'), [
            'service_type' => 'grooming',
            'service_package_id' => $package->id,
            'customer_name' => 'Walk In Tanpa Maps',
            'customer_phone' => '081234567887',
            'pet_name' => 'Neko',
            'pet_type' => 'kucing',
            'booking_date' => now()->addDay()->toDateString(),
            'pickup_service' => false,
            'pickup_maps_link' => $mapsUrl,
            'terms_accepted' => true,
        ]);

        $walkInBooking->assertOk();
        $walkInRecord = Booking::where('customer_name', 'Walk In Tanpa Maps')->firstOrFail();
        $this->assertNull($walkInRecord->pickup_maps_link);

        $admin = User::factory()->create(['role' => 'admin']);
        $adminResponse = $this->actingAs($admin)->get(route('admin.bookings.index'));
        $adminResponse->assertOk();
        $adminResponse->assertSee($mapsUrl, false);
        $adminResponse->assertSee('Buka Rute di Google Maps', false);
    }

    public function test_booking_disables_and_rejects_past_slots_for_today_wib(): void
    {
        Carbon::setTestNow(Carbon::parse('2026-12-26 14:00:00', 'Asia/Jakarta'));
        try {
            $package = ServicePackage::where('service_type', 'grooming')->where('is_active', true)->firstOrFail();

            $page = $this->get(route('booking'));
            $page->assertOk();
            $page->assertSee('Sudah Lewat', false);

            $this->postJson(route('booking.post'), [
                'service_type' => 'grooming',
                'service_package_id' => $package->id,
                'customer_name' => 'Test Lewat',
                'customer_phone' => '081234567001',
                'pet_name' => 'Oyen',
                'pet_type' => 'kucing',
                'booking_date' => '2026-12-26',
                'booking_slot' => 'Pagi 09:00 WIB',
                'terms_accepted' => true,
            ])->assertStatus(422)->assertJsonValidationErrors(['booking_slot']);

            $this->postJson(route('booking.post'), [
                'service_type' => 'grooming',
                'service_package_id' => $package->id,
                'customer_name' => 'Test Nanti',
                'customer_phone' => '081234567002',
                'pet_name' => 'Milo',
                'pet_type' => 'kucing',
                'booking_date' => '2026-12-26',
                'booking_slot' => 'Sore 15:30 WIB',
                'terms_accepted' => true,
            ])->assertOk()->assertJson(['success' => true]);
        } finally {
            Carbon::setTestNow();
        }
    }

    public function test_booking_exposes_hotel_room_availability_and_rejects_when_all_rooms_full(): void
    {
        $boarding = ServicePackage::where('service_type', 'boarding')->where('is_active', true)->firstOrFail();
        $activeCount = HotelRoom::query()->active()->count();
        $this->assertGreaterThan(0, $activeCount);

        $checkIn = now()->addDays(2)->toDateString();
        $checkOut = now()->addDays(4)->toDateString();

        for ($i = 0; $i < $activeCount; $i++) {
            Booking::create([
                'booking_code' => 'BK-FULL-'.($i + 1),
                'service_package_id' => $boarding->id,
                'customer_name' => 'Tamu '.$i,
                'customer_phone' => '0812000000'.$i,
                'pet_name' => 'Pet '.$i,
                'pet_type' => 'kucing',
                'pet_weight' => 4.0,
                'booking_date' => $checkIn,
                'check_out_date' => $checkOut,
                'session_time' => 'pagi',
                'duration_days' => 2,
                'duration_nights' => 2,
                'service_method' => 'walk_in',
                'total_price' => 90000,
                'final_amount' => 90000,
                'payment_method' => 'pay_on_site',
                'payment_status' => 'unpaid',
                'status' => 'confirmed',
            ]);
        }

        $page = $this->get(route('booking'));
        $page->assertOk();
        $page->assertViewHas('hotelRoomInventory', fn (array $inv): bool => $inv['total'] === $activeCount);
        $page->assertViewHas('activeStayRanges', fn (array $ranges): bool => count($ranges) >= $activeCount);

        $this->postJson(route('booking.post'), [
            'service_type' => 'hotel',
            'service_package_id' => $boarding->id,
            'customer_name' => 'Tamu Kelebihan',
            'customer_phone' => '081299998888',
            'pet_name' => 'Luna',
            'pet_type' => 'kucing',
            'booking_date' => $checkIn,
            'check_out_date' => $checkOut,
            'booking_slot' => 'Pagi 09:00 WIB',
            'terms_accepted' => true,
        ])->assertStatus(422)->assertJsonValidationErrors(['check_out_date']);
    }

    public function test_guest_cannot_submit_non_cash_booking_without_login(): void
    {
        $package = ServicePackage::where('service_type', 'grooming')->where('is_active', true)->firstOrFail();

        $this->postJson(route('booking.post'), [
            'service_type' => 'grooming',
            'service_package_id' => $package->id,
            'customer_name' => 'Tamu QRIS',
            'customer_phone' => '081234560000',
            'pet_name' => 'Ciko',
            'pet_type' => 'kucing',
            'booking_date' => now()->addDay()->toDateString(),
            'booking_slot' => 'Pagi 09:00 WIB',
            'payment_method' => 'qris',
            'terms_accepted' => true,
        ])->assertStatus(401)->assertJson(['success' => false]);

        $this->assertSame(0, Booking::where('customer_name', 'Tamu QRIS')->count());

        $this->post(route('booking.post'), [
            'service_type' => 'grooming',
            'service_package_id' => $package->id,
            'customer_name' => 'Tamu Transfer',
            'customer_phone' => '081234560001',
            'pet_name' => 'Neko',
            'pet_type' => 'kucing',
            'booking_date' => now()->addDay()->toDateString(),
            'booking_slot' => 'Pagi 11:00 WIB',
            'payment_method' => 'transfer',
            'terms_accepted' => true,
        ])->assertRedirect(route('login'))->assertSessionHas('error');

        $this->assertSame(0, Booking::where('customer_name', 'Tamu Transfer')->count());
    }
}
