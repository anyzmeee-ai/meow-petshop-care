<?php

namespace Tests\Feature;

use App\Models\Booking;
use App\Models\Order;
use App\Models\ServicePackage;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class OrderBookingModelRelationTest extends TestCase
{
    use RefreshDatabase;

    public function test_user_can_have_orders_and_bookings(): void
    {
        $user = User::factory()->create(['role' => 'pelanggan']);
        $package = ServicePackage::first() ?? ServicePackage::create([
            'name' => 'Grooming Regular',
            'slug' => 'grooming-regular',
            'service_type' => 'grooming',
            'price' => 75000,
            'is_active' => true,
        ]);

        $order = Order::create([
            'order_code' => 'ORD-TEST01',
            'user_id' => $user->id,
            'customer_name' => $user->name,
            'customer_phone' => '081234567890',
            'delivery_method' => 'delivery',
            'shipping_address' => 'Jl. Mawar No 1',
            'shipping_cost' => 15000,
            'total_amount' => 150000,
            'payment_method' => 'transfer',
            'status' => 'pending',
        ]);

        $booking = Booking::create([
            'booking_code' => 'BK-TEST01',
            'user_id' => $user->id,
            'service_package_id' => $package->id,
            'customer_name' => $user->name,
            'customer_phone' => '081234567890',
            'pet_name' => 'Milo',
            'pet_type' => 'kucing',
            'pet_weight' => 4.0,
            'booking_date' => now()->toDateString(),
            'session_time' => 'pagi',
            'total_price' => 75000,
            'status' => 'pending',
        ]);

        $this->assertTrue($user->orders->contains($order));
        $this->assertTrue($user->bookings->contains($booking));
        $this->assertEquals($user->id, $order->user->id);
        $this->assertEquals($user->id, $booking->user->id);
        $this->assertEquals('transfer', $order->payment_method);
    }
}
