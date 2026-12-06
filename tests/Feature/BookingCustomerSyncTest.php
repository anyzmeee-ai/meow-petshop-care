<?php

namespace Tests\Feature;

use App\Models\Booking;
use App\Models\ServicePackage;
use App\Models\User;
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
        ];

        $response = $this->actingAs($user)->post(route('booking.post'), $payload);

        $booking = Booking::where('customer_name', 'Budi Pelanggan Baru')->latest('id')->first();
        $this->assertNotNull($booking);
        $this->assertEquals($user->id, $booking->user_id);
        $this->assertEquals('pending', $booking->status);
        $this->assertEquals('Milo', $booking->pet_name);

        $response->assertRedirect(route('account.orders', ['tab' => 'bookings']));
    }
}
