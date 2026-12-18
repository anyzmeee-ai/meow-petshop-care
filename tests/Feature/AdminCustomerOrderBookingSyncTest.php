<?php

namespace Tests\Feature;

use App\Models\Booking;
use App\Models\Category;
use App\Models\Order;
use App\Models\Product;
use App\Models\ServicePackage;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AdminCustomerOrderBookingSyncTest extends TestCase
{
    use RefreshDatabase;

    public function test_customer_order_checkout_syncs_with_admin_and_status_update_reflects_in_customer_portal(): void
    {
        $customer = User::factory()->create([
            'name' => 'Doni Customer',
            'email' => 'doni@example.com',
            'role' => 'pelanggan',
        ]);

        $admin = User::factory()->create([
            'name' => 'Admin MEOW',
            'email' => 'admin@meow.com',
            'role' => 'admin',
        ]);

        $category = Category::create([
            'name' => 'Perawatan Kucing',
            'slug' => 'perawatan-kucing-sync',
        ]);

        $product = Product::create([
            'category_id' => $category->id,
            'name' => 'Sisir Bulu Kucing Grooming Pro',
            'slug' => 'sisir-bulu-kucing-grooming-pro',
            'description' => 'Sisir stainless steel anti rontok',
            'price' => 35000,
            'stock' => 15,
            'is_active' => true,
        ]);

        // 1. Customer places an order via POST /checkout
        $orderPayload = [
            'customer_name' => 'Doni Customer',
            'customer_phone' => '087712345678',
            'delivery_method' => 'delivery',
            'shipping_address' => 'Jl. Anggrek No. 10 Purwokerto',
            'payment_method' => 'transfer',
            'items' => [
                [
                    'id' => $product->id,
                    'quantity' => 2,
                ],
            ],
        ];

        $checkoutResponse = $this->actingAs($customer)->post(route('checkout.store'), $orderPayload);

        // Find the newly created order for Doni
        $order = Order::where('customer_phone', '087712345678')->latest()->firstOrFail();
        $this->assertEquals('pending', $order->status);
        $this->assertEquals($customer->id, $order->user_id);

        $checkoutResponse->assertRedirect(route('orders.payment', $order->id));

        // 2. Admin logs in and checks /admin/orders
        $adminOrdersResponse = $this->actingAs($admin)->get(route('admin.orders.index'));
        $adminOrdersResponse->assertStatus(200);
        $adminOrdersResponse->assertSee($order->order_code);
        $adminOrdersResponse->assertSee('Doni Customer');

        // 3. Admin updates order status to 'shipping'
        $updateStatusResponse = $this->actingAs($admin)->patch(route('admin.orders.update-status', $order), [
            'status' => 'shipping',
        ]);
        $updateStatusResponse->assertRedirect();

        $order->refresh();
        $this->assertEquals('shipping', $order->status);

        // 4. Customer views their orders in portal and sees the updated 'Dalam Pengiriman' status
        $customerPortalResponse = $this->actingAs($customer)->get(route('account.orders', ['tab' => 'orders']));
        $customerPortalResponse->assertStatus(200);
        $customerPortalResponse->assertSee($order->order_code);
        $customerPortalResponse->assertSee('Dalam Pengiriman');

        // 5. Customer views invoice detail and sees 'Dalam Pengiriman'
        $invoiceResponse = $this->actingAs($customer)->get(route('account.orders.show', $order->order_code));
        $invoiceResponse->assertStatus(200);
        $invoiceResponse->assertSee($order->order_code);
        $invoiceResponse->assertSee('Dalam Pengiriman');
        $invoiceResponse->assertSee('Sisir Bulu Kucing Grooming Pro');
    }

    public function test_customer_booking_syncs_with_admin_and_status_update_reflects_in_customer_portal(): void
    {
        $customer = User::factory()->create([
            'name' => 'Sari Customer',
            'email' => 'sari@example.com',
            'role' => 'pelanggan',
        ]);

        $admin = User::factory()->create([
            'name' => 'Admin MEOW 2',
            'email' => 'admin2@meow.com',
            'role' => 'admin',
        ]);

        $package = ServicePackage::first() ?? ServicePackage::create([
            'name' => 'Grooming Lengkap Mewah',
            'slug' => 'grooming-lengkap-mewah',
            'service_type' => 'grooming',
            'price' => 80000,
            'is_active' => true,
        ]);

        // 1. Customer books a service via POST /booking
        $bookingPayload = [
            'service_package_id' => $package->id,
            'customer_name' => 'Sari Customer',
            'customer_phone' => '089912345678',
            'pet_name' => 'Oyen Gemoy',
            'pet_type' => 'kucing',
            'pet_weight' => 4.2,
            'booking_date' => now()->addDay()->toDateString(),
            'session_time' => 'pagi',
            'service_method' => 'pickup',
            'pickup_address' => 'Jl. Melati No. 8 Purwokerto',
            'special_notes' => 'Takut air hangat',
            'terms_accepted' => true,
        ];

        $bookingResponse = $this->actingAs($customer)->post(route('booking.post'), $bookingPayload);
        $bookingResponse->assertRedirect(route('account.orders', ['tab' => 'bookings']));

        $booking = Booking::where('customer_phone', '089912345678')->latest()->firstOrFail();
        $this->assertEquals('pending', $booking->status);
        $this->assertEquals($customer->id, $booking->user_id);
        $this->assertEquals('Oyen Gemoy', $booking->pet_name);

        // 2. Admin views /admin/bookings and sees the new reservation
        $adminBookingsResponse = $this->actingAs($admin)->get(route('admin.bookings.index'));
        $adminBookingsResponse->assertStatus(200);
        $adminBookingsResponse->assertSee($booking->booking_code);
        $adminBookingsResponse->assertSee('Oyen Gemoy');

        // 3. Admin updates status to 'in_progress'
        $updateStatusResponse = $this->actingAs($admin)->patch(route('admin.bookings.update-status', $booking), [
            'status' => 'in_progress',
        ]);
        $updateStatusResponse->assertRedirect();

        $booking->refresh();
        $this->assertEquals('in_progress', $booking->status);

        // 4. Customer views their booking schedule and sees 'Sedang Dilayani' / in_progress step
        $customerPortalResponse = $this->actingAs($customer)->get(route('account.orders', ['tab' => 'bookings']));
        $customerPortalResponse->assertStatus(200);
        $customerPortalResponse->assertSee($booking->booking_code);
        $customerPortalResponse->assertSee('Sedang Dilayani');
        $customerPortalResponse->assertSee('Oyen Gemoy');
    }
}
