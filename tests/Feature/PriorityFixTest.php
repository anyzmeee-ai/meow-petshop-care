<?php

namespace Tests\Feature;

use App\Models\Booking;
use App\Models\Category;
use App\Models\Order;
use App\Models\Product;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class PriorityFixTest extends TestCase
{
    use RefreshDatabase;

    private function makeProduct(array $overrides = []): Product
    {
        $category = Category::create([
            'name' => 'Makanan Kucing',
            'slug' => 'makanan-kucing-'.uniqid(),
        ]);

        return Product::create(array_merge([
            'category_id' => $category->id,
            'name' => 'Whiskas Ocean Fish 1kg',
            'slug' => 'whiskas-'.uniqid(),
            'description' => 'Makanan kucing bergizi',
            'price' => 50000,
            'stock' => 10,
            'is_active' => true,
        ], $overrides));
    }

    private function makeOrder(User $owner, array $overrides = []): Order
    {
        return Order::create(array_merge([
            'order_code' => 'ORD-TEST-'.uniqid(),
            'user_id' => $owner->id,
            'customer_name' => $owner->name,
            'customer_phone' => '081234567890',
            'delivery_method' => 'pickup',
            'shipping_cost' => 0,
            'total_amount' => 50000,
            'unique_code' => 123,
            'final_amount' => 50123,
            'payment_method' => 'transfer',
            'payment_status' => 'unpaid',
            'status' => 'pending',
        ], $overrides));
    }

    public function test_paid_order_cannot_be_downgraded_by_new_payment_proof(): void
    {
        Storage::fake('public');
        $customer = User::factory()->create(['role' => 'pelanggan']);
        $order = $this->makeOrder($customer, [
            'payment_status' => 'paid',
            'status' => 'processing',
        ]);

        $this->actingAs($customer)->post(route('orders.payment.upload', $order->id), [
            'payment_proof' => UploadedFile::fake()->image('bukti.jpg'),
        ]);

        $this->assertSame('paid', $order->fresh()->payment_status);
        $this->assertNull($order->fresh()->payment_proof);
    }

    public function test_cancelling_order_restores_stock_only_once_and_cancelled_is_terminal(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);
        $customer = User::factory()->create(['role' => 'pelanggan']);
        $product = $this->makeProduct(['stock' => 8]);
        $order = $this->makeOrder($customer);
        $order->items()->create([
            'product_id' => $product->id,
            'quantity' => 2,
            'unit_price' => 50000,
            'subtotal' => 100000,
        ]);

        $this->actingAs($admin)->patch(route('admin.orders.update-status', $order), [
            'status' => 'cancelled',
        ]);
        $this->assertSame(10, $product->fresh()->stock);

        // Batal lagi (status sama) tidak boleh menambah stok dua kali.
        $this->actingAs($admin)->patch(route('admin.orders.update-status', $order), [
            'status' => 'cancelled',
        ]);
        $this->assertSame(10, $product->fresh()->stock);

        // Order batal tidak bisa dihidupkan lagi.
        $this->actingAs($admin)->patch(route('admin.orders.update-status', $order), [
            'status' => 'processing',
        ]);
        $this->assertSame('cancelled', $order->fresh()->status);

        // Verifikasi pembayaran juga tidak boleh menghidupkan order batal.
        $order->update(['payment_status' => 'pending_verification']);
        $this->actingAs($admin)->post(route('admin.orders.verify-payment', $order->id));
        $this->assertSame('cancelled', $order->fresh()->status);
        $this->assertSame('pending_verification', $order->fresh()->payment_status);
    }

    public function test_booking_slot_cannot_be_double_booked(): void
    {
        $payload = [
            'terms_accepted' => true,
            'service_type' => 'grooming',
            'booking_date' => now()->addDay()->toDateString(),
            'booking_slot' => 'Pagi 09:00 WIB',
            'customer_name' => 'Budi',
            'customer_phone' => '081234567890',
            'pet_name' => 'Milo',
        ];

        $this->post(route('booking.post'), $payload)->assertSessionHasNoErrors();
        $this->post(route('booking.post'), $payload)->assertSessionHasErrors('booking_slot');

        $this->assertSame(1, Booking::whereDate('booking_date', $payload['booking_date'])
            ->where('special_notes', 'like', '%Slot Jam: Pagi 09:00 WIB%')
            ->count());
    }

    public function test_booking_in_the_past_is_rejected(): void
    {
        $this->post(route('booking.post'), [
            'terms_accepted' => true,
            'service_type' => 'grooming',
            'booking_date' => now()->subDay()->toDateString(),
            'booking_slot' => 'Pagi 09:00 WIB',
        ])->assertSessionHasErrors('booking_date');
    }

    public function test_inactive_product_cannot_be_checked_out(): void
    {
        $customer = User::factory()->create(['role' => 'pelanggan']);
        $product = $this->makeProduct(['is_active' => false]);

        $this->actingAs($customer)->post(route('checkout.store'), [
            'customer_name' => 'Budi Santoso',
            'customer_phone' => '081234567890',
            'delivery_method' => 'pickup',
            'payment_method' => 'transfer',
            'items' => [['id' => $product->id, 'quantity' => 1]],
        ])->assertSessionHasErrors('items');

        $this->assertSame(10, $product->fresh()->stock);
    }
}
