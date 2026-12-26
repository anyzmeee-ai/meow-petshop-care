<?php

namespace Tests\Feature;

use App\Models\Booking;
use App\Models\Category;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Product;
use App\Models\ServicePackage;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class AdminTransactionDeleteTest extends TestCase
{
    use RefreshDatabase;

    private function createOrder(array $overrides = []): Order
    {
        return Order::create(array_merge([
            'order_code' => 'ORD-DEL-'.strtoupper(substr(uniqid(), -6)),
            'customer_name' => 'Uji Hapus',
            'customer_phone' => '081234567890',
            'delivery_method' => 'pickup',
            'shipping_cost' => 0,
            'total_amount' => 50000,
            'unique_code' => 0,
            'final_amount' => 50000,
            'payment_method' => 'cod',
            'payment_status' => 'unpaid',
            'status' => 'pending',
        ], $overrides));
    }

    private function createBooking(array $overrides = []): Booking
    {
        $package = ServicePackage::where('is_active', true)->firstOrFail();

        return Booking::create(array_merge([
            'booking_code' => 'BK-DEL-'.strtoupper(substr(uniqid(), -5)),
            'service_package_id' => $package->id,
            'customer_name' => 'Uji Hapus Booking',
            'customer_phone' => '081234567890',
            'pet_name' => 'Mochi',
            'pet_type' => 'kucing',
            'pet_weight' => 4.0,
            'booking_date' => now()->addDay()->toDateString(),
            'session_time' => 'pagi',
            'duration_days' => 1,
            'service_method' => 'walk_in',
            'total_price' => 65000,
            'final_amount' => 65000,
            'payment_method' => 'pay_on_site',
            'payment_status' => 'unpaid',
            'status' => 'pending',
        ], $overrides));
    }

    public function test_only_superadmin_can_see_and_call_transaction_delete(): void
    {
        $superadmin = User::factory()->create(['role' => 'superadmin']);
        $admin = User::factory()->create(['role' => 'admin']);
        $staff = User::factory()->create(['role' => 'staff']);

        $order = $this->createOrder(['status' => 'cancelled']);
        $booking = $this->createBooking(['status' => 'cancelled']);

        foreach ([$admin, $staff] as $user) {
            $this->actingAs($user)
                ->get(route('admin.orders.index'))
                ->assertOk()
                ->assertDontSee('Hapus Permanen (Super Admin)');

            $this->actingAs($user)
                ->get(route('admin.bookings.index'))
                ->assertOk()
                ->assertDontSee('Hapus Permanen (Super Admin)');

            $this->actingAs($user)
                ->delete(route('admin.orders.destroy', $order))
                ->assertForbidden();

            $this->actingAs($user)
                ->delete(route('admin.bookings.destroy', $booking))
                ->assertForbidden();
        }

        $this->actingAs($superadmin)
            ->get(route('admin.orders.index'))
            ->assertOk()
            ->assertSee('Hapus Permanen (Super Admin)');

        $this->actingAs($superadmin)
            ->get(route('admin.bookings.index'))
            ->assertOk()
            ->assertSee('Hapus Permanen (Super Admin)');

        $this->assertDatabaseHas('orders', ['id' => $order->id]);
        $this->assertDatabaseHas('bookings', ['id' => $booking->id]);
    }

    public function test_superadmin_can_only_delete_cancelled_or_pending_unpaid_orders_and_stock_is_restored_once(): void
    {
        Storage::fake('public');
        $superadmin = User::factory()->create(['role' => 'superadmin']);
        $category = Category::create(['name' => 'Cat Del', 'slug' => 'cat-del']);
        $product = Product::create([
            'category_id' => $category->id,
            'name' => 'Produk Del',
            'slug' => 'produk-del',
            'description' => 'Produk uji hapus.',
            'price' => 50000,
            'stock' => 10,
            'is_active' => true,
        ]);

        // Paid / processing / completed / pending_verification orders must be blocked.
        $blockedCases = [
            ['status' => 'completed', 'payment_status' => 'paid'],
            ['status' => 'processing', 'payment_status' => 'paid'],
            ['status' => 'pending', 'payment_status' => 'pending_verification'],
            ['status' => 'pending', 'payment_status' => 'paid'],
        ];

        foreach ($blockedCases as $attrs) {
            $blocked = $this->createOrder($attrs);
            $this->actingAs($superadmin)
                ->delete(route('admin.orders.destroy', $blocked))
                ->assertSessionHasErrors('delete');
            $this->assertDatabaseHas('orders', ['id' => $blocked->id]);
        }

        // Pending + unpaid: deletes order & items, restores stock, removes proof file.
        Storage::disk('public')->put('payment_proofs/order-pending.jpg', 'img');
        $pendingOrder = $this->createOrder([
            'status' => 'pending',
            'payment_status' => 'unpaid',
            'payment_proof' => 'payment_proofs/order-pending.jpg',
        ]);
        OrderItem::create([
            'order_id' => $pendingOrder->id,
            'product_id' => $product->id,
            'quantity' => 3,
            'unit_price' => 50000,
            'subtotal' => 150000,
        ]);

        $this->actingAs($superadmin)
            ->delete(route('admin.orders.destroy', $pendingOrder))
            ->assertRedirect(route('admin.orders.index'))
            ->assertSessionHas('status');

        $this->assertDatabaseMissing('orders', ['id' => $pendingOrder->id]);
        $this->assertSame(0, OrderItem::where('order_id', $pendingOrder->id)->count());
        $this->assertSame(13, $product->fresh()->stock);
        Storage::disk('public')->assertMissing('payment_proofs/order-pending.jpg');

        // Cancelled: deletes order & items WITHOUT double-restoring stock.
        $cancelledOrder = $this->createOrder([
            'status' => 'cancelled',
            'payment_status' => 'unpaid',
        ]);
        OrderItem::create([
            'order_id' => $cancelledOrder->id,
            'product_id' => $product->id,
            'quantity' => 2,
            'unit_price' => 50000,
            'subtotal' => 100000,
        ]);

        $this->actingAs($superadmin)
            ->delete(route('admin.orders.destroy', $cancelledOrder))
            ->assertRedirect(route('admin.orders.index'))
            ->assertSessionHas('status');

        $this->assertDatabaseMissing('orders', ['id' => $cancelledOrder->id]);
        $this->assertSame(13, $product->fresh()->stock);
    }

    public function test_superadmin_can_only_delete_cancelled_or_pending_unpaid_bookings(): void
    {
        Storage::fake('public');
        $superadmin = User::factory()->create(['role' => 'superadmin']);

        $blockedCases = [
            ['status' => 'completed', 'payment_status' => 'paid'],
            ['status' => 'confirmed', 'payment_status' => 'unpaid'],
            ['status' => 'pending', 'payment_status' => 'pending_verification'],
            ['status' => 'pending', 'payment_status' => 'paid'],
        ];

        foreach ($blockedCases as $attrs) {
            $blocked = $this->createBooking($attrs);
            $this->actingAs($superadmin)
                ->delete(route('admin.bookings.destroy', $blocked))
                ->assertSessionHasErrors('delete');
            $this->assertDatabaseHas('bookings', ['id' => $blocked->id]);
        }

        Storage::disk('public')->put('payment_proofs/bk-del.jpg', 'img');
        $deletablePending = $this->createBooking([
            'status' => 'pending',
            'payment_status' => 'unpaid',
            'payment_proof' => 'payment_proofs/bk-del.jpg',
        ]);
        $deletableCancelled = $this->createBooking([
            'status' => 'cancelled',
            'payment_status' => 'unpaid',
        ]);

        $this->actingAs($superadmin)
            ->delete(route('admin.bookings.destroy', $deletablePending))
            ->assertRedirect(route('admin.bookings.index'))
            ->assertSessionHas('status');
        $this->assertDatabaseMissing('bookings', ['id' => $deletablePending->id]);
        Storage::disk('public')->assertMissing('payment_proofs/bk-del.jpg');

        $this->actingAs($superadmin)
            ->delete(route('admin.bookings.destroy', $deletableCancelled))
            ->assertRedirect(route('admin.bookings.index'))
            ->assertSessionHas('status');
        $this->assertDatabaseMissing('bookings', ['id' => $deletableCancelled->id]);
    }
}
