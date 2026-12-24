<?php

namespace Tests\Feature;

use App\Models\Booking;
use App\Models\Category;
use App\Models\HotelRoom;
use App\Models\Order;
use App\Models\Product;
use App\Models\ServicePackage;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AdminManualTransactionTest extends TestCase
{
    use RefreshDatabase;

    public function test_staff_cannot_access_manual_order_or_booking_creation(): void
    {
        $staff = User::factory()->create(['role' => 'staff']);
        $admin = User::factory()->create(['role' => 'admin']);
        $superadmin = User::factory()->create(['role' => 'superadmin']);

        $this->actingAs($staff)
            ->get(route('admin.orders.index'))
            ->assertOk()
            ->assertDontSee('Tambah Pesanan Manual')
            ->assertDontSee('id="createOrderModal"', false);

        $this->actingAs($staff)
            ->get(route('admin.bookings.index'))
            ->assertOk()
            ->assertDontSee('Tambah Reservasi Manual')
            ->assertDontSee('id="createBookingModal"', false);

        $this->actingAs($staff)
            ->post(route('admin.orders.store'), [])
            ->assertForbidden();

        $this->actingAs($staff)
            ->post(route('admin.bookings.store'), [])
            ->assertForbidden();

        foreach ([$admin, $superadmin] as $user) {
            $this->actingAs($user)
                ->get(route('admin.orders.index'))
                ->assertOk()
                ->assertSee('Tambah Pesanan Manual');

            $this->actingAs($user)
                ->get(route('admin.bookings.index'))
                ->assertOk()
                ->assertSee('Tambah Reservasi Manual');
        }
    }

    public function test_admin_can_create_manual_order_and_stock_is_safely_validated(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);
        $category = Category::create([
            'name' => 'Pakan Uji',
            'slug' => 'pakan-uji',
        ]);
        $product = Product::create([
            'category_id' => $category->id,
            'name' => 'Royal Canin Uji 1kg',
            'slug' => 'royal-canin-uji-1kg',
            'description' => 'Produk pengujian manual order.',
            'price' => 50000,
            'stock' => 5,
            'is_active' => true,
        ]);

        // Baris duplikat dengan total qty (3 + 3 = 6) melebihi stok (5) harus ditolak.
        $this->actingAs($admin)
            ->post(route('admin.orders.store'), [
                '_manual_order' => '1',
                'customer_name' => 'Budi Oversell',
                'customer_phone' => '081234567890',
                'delivery_method' => 'pickup',
                'payment_method' => 'cod',
                'items' => [
                    ['product_id' => $product->id, 'quantity' => 3],
                    ['product_id' => $product->id, 'quantity' => 3],
                ],
            ])
            ->assertSessionHasErrors('items');

        $this->assertSame(5, $product->fresh()->stock);
        $this->assertSame(0, Order::where('customer_name', 'Budi Oversell')->count());

        // Order valid dengan kurir antar + langsung Lunas & Selesai.
        $flatShipping = max(0, (int) store_setting('shipping_flat_fee', 15000));
        $this->actingAs($admin)
            ->post(route('admin.orders.store'), [
                '_manual_order' => '1',
                'customer_name' => 'Budi Walk-in',
                'customer_phone' => '081299990001',
                'delivery_method' => 'delivery',
                'shipping_address' => 'Jl. Sudirman No. 12 Purwokerto',
                'shipping_notes' => 'Order via WA',
                'payment_method' => 'qris',
                'mark_paid_completed' => '1',
                'items' => [
                    ['product_id' => $product->id, 'quantity' => 2],
                ],
            ])
            ->assertRedirect(route('admin.orders.index'));

        $order = Order::where('customer_name', 'Budi Walk-in')->firstOrFail();
        $this->assertNull($order->user_id);
        $this->assertSame('completed', $order->status);
        $this->assertSame('paid', $order->payment_status);
        $this->assertSame(0, $order->unique_code);
        $this->assertSame($flatShipping, $order->shipping_cost);
        $this->assertSame((50000 * 2) + $flatShipping, $order->final_amount);
        $this->assertSame(3, $product->fresh()->stock);
        $this->assertSame(1, $order->items()->count());
    }

    public function test_admin_can_create_manual_boarding_booking_with_room_validation(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);
        $boardingPkg = ServicePackage::where('service_type', 'boarding')->where('is_active', true)->firstOrFail();
        $roomV01 = HotelRoom::where('code', 'V-01')->firstOrFail();
        $roomMaint = HotelRoom::where('code', 'STD-05')->firstOrFail();
        $roomMaint->update(['status' => 'maintenance']);

        $checkIn = now()->toDateString();
        $checkOut = now()->addDays(3)->toDateString();
        $flatDelivery = max(0, (int) store_setting('shipping_flat_fee', 15000));

        // Kamar maintenance harus ditolak.
        $this->actingAs($admin)
            ->post(route('admin.bookings.store'), [
                '_manual_booking' => '1',
                'customer_name' => 'Rina Maint',
                'customer_phone' => '081300001111',
                'pet_name' => 'Ciko',
                'pet_type' => 'kucing',
                'service_package_id' => $boardingPkg->id,
                'booking_date' => $checkIn,
                'check_out_date' => $checkOut,
                'session_time' => 'pagi',
                'hotel_room_id' => $roomMaint->id,
                'service_method' => 'walk_in',
                'payment_method' => 'pay_on_site',
                'status' => 'confirmed',
            ])
            ->assertSessionHasErrors('hotel_room_id');

        // Booking valid 3 malam + antar-jemput + kamar V-01.
        $this->actingAs($admin)
            ->post(route('admin.bookings.store'), [
                '_manual_booking' => '1',
                'customer_name' => 'Rina Boarding',
                'customer_phone' => '081300002222',
                'pet_name' => 'Milo',
                'pet_type' => 'kucing',
                'pet_weight' => 4.2,
                'service_package_id' => $boardingPkg->id,
                'booking_date' => $checkIn,
                'check_out_date' => $checkOut,
                'session_time' => 'siang',
                'hotel_room_id' => $roomV01->id,
                'service_method' => 'pickup_delivery',
                'pickup_address' => 'Jl. Hr Bunyamin No. 5',
                'payment_method' => 'bank_transfer',
                'status' => 'confirmed',
                'payment_status' => 'unpaid',
            ])
            ->assertRedirect(route('admin.bookings.index'));

        $booking = Booking::where('customer_name', 'Rina Boarding')->firstOrFail();
        $this->assertNull($booking->user_id);
        $this->assertSame($roomV01->id, $booking->hotel_room_id);
        $this->assertSame(3, $booking->duration_nights);
        $this->assertSame(0, $booking->unique_code);
        $this->assertSame($flatDelivery, $booking->delivery_fee);
        $this->assertSame(($boardingPkg->price * 3) + $flatDelivery, $booking->final_amount);

        // Booking kedua yang bentrok tanggal di kamar V-01 harus ditolak.
        $this->actingAs($admin)
            ->post(route('admin.bookings.store'), [
                '_manual_booking' => '1',
                'customer_name' => 'Dina Bentrok',
                'customer_phone' => '081300003333',
                'pet_name' => 'Piko',
                'pet_type' => 'kucing',
                'service_package_id' => $boardingPkg->id,
                'booking_date' => now()->addDay()->toDateString(),
                'check_out_date' => now()->addDays(2)->toDateString(),
                'session_time' => 'pagi',
                'hotel_room_id' => $roomV01->id,
                'service_method' => 'walk_in',
                'payment_method' => 'pay_on_site',
                'status' => 'confirmed',
            ])
            ->assertSessionHasErrors('hotel_room_id');

        // Booking selesai otomatis berstatus lunas.
        $this->actingAs($admin)
            ->post(route('admin.bookings.store'), [
                '_manual_booking' => '1',
                'customer_name' => 'Tono Selesai',
                'customer_phone' => '081300004444',
                'pet_name' => 'Bobi',
                'pet_type' => 'anjing',
                'service_package_id' => $boardingPkg->id,
                'booking_date' => now()->addDays(5)->toDateString(),
                'session_time' => 'sore',
                'service_method' => 'walk_in',
                'payment_method' => 'pay_on_site',
                'status' => 'completed',
                'payment_status' => 'unpaid',
            ])
            ->assertRedirect(route('admin.bookings.index'));

        $completedBooking = Booking::where('customer_name', 'Tono Selesai')->firstOrFail();
        $this->assertSame('completed', $completedBooking->status);
        $this->assertSame('paid', $completedBooking->payment_status);
        $this->assertSame(1, $completedBooking->duration_nights);
    }
}
