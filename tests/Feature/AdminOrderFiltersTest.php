<?php

namespace Tests\Feature;

use App\Models\Order;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Carbon;
use Tests\TestCase;

class AdminOrderFiltersTest extends TestCase
{
    use RefreshDatabase;

    private function createOrder(array $overrides = [], ?Carbon $createdAt = null): Order
    {
        $order = Order::create(array_merge([
            'order_code' => 'ORD-'.strtoupper(substr(uniqid(), -6)),
            'customer_name' => 'Pelanggan Uji',
            'customer_phone' => '081234567890',
            'delivery_method' => 'delivery',
            'shipping_cost' => 15000,
            'total_amount' => 100000,
            'unique_code' => 0,
            'final_amount' => 100000,
            'payment_method' => 'qris',
            'payment_status' => 'paid',
            'status' => 'processing',
        ], $overrides));

        if ($createdAt !== null) {
            $order->created_at = $createdAt;
            $order->updated_at = $createdAt;
            $order->saveQuietly();
        }

        return $order;
    }

    public function test_admin_can_filter_orders_by_date_range_and_payment_method(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);

        $this->createOrder([
            'order_code' => 'ORD-OLD-QRIS',
            'payment_method' => 'qris',
        ], Carbon::parse('2026-11-01 10:00:00', 'Asia/Jakarta'));

        $this->createOrder([
            'order_code' => 'ORD-MID-TRANSFER',
            'payment_method' => 'transfer',
        ], Carbon::parse('2026-11-10 10:00:00', 'Asia/Jakarta'));

        $this->createOrder([
            'order_code' => 'ORD-MID-BANK',
            'payment_method' => 'bank_transfer',
        ], Carbon::parse('2026-11-12 10:00:00', 'Asia/Jakarta'));

        $this->createOrder([
            'order_code' => 'ORD-NEW-COD',
            'payment_method' => 'cod',
        ], Carbon::parse('2026-11-25 10:00:00', 'Asia/Jakarta'));

        $this->actingAs($admin)
            ->get(route('admin.orders.index', [
                'date_from' => '2026-11-05',
                'date_to' => '2026-11-15',
            ]))
            ->assertOk()
            ->assertSee('ORD-MID-TRANSFER')
            ->assertSee('ORD-MID-BANK')
            ->assertDontSee('ORD-OLD-QRIS')
            ->assertDontSee('ORD-NEW-COD');

        $this->actingAs($admin)
            ->get(route('admin.orders.index', ['payment_method' => 'bank_transfer']))
            ->assertOk()
            ->assertSee('ORD-MID-TRANSFER')
            ->assertSee('ORD-MID-BANK')
            ->assertDontSee('ORD-OLD-QRIS')
            ->assertDontSee('ORD-NEW-COD');
    }

    public function test_admin_can_sort_orders_and_invalid_parameters_fall_back_safely(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);

        $this->createOrder([
            'order_code' => 'ORD-SORT-A',
            'total_amount' => 50000,
            'final_amount' => 50000,
        ], Carbon::parse('2026-12-01 09:00:00', 'Asia/Jakarta'));

        $this->createOrder([
            'order_code' => 'ORD-SORT-B',
            'total_amount' => 250000,
            'final_amount' => 250000,
        ], Carbon::parse('2026-12-02 09:00:00', 'Asia/Jakarta'));

        $this->createOrder([
            'order_code' => 'ORD-SORT-C',
            'total_amount' => 120000,
            'final_amount' => 120000,
        ], Carbon::parse('2026-12-03 09:00:00', 'Asia/Jakarta'));

        $this->actingAs($admin)
            ->get(route('admin.orders.index', ['sort' => 'oldest', 'date_from' => '2026-12-01']))
            ->assertOk()
            ->assertSeeInOrder(['ORD-SORT-A', 'ORD-SORT-B', 'ORD-SORT-C']);

        $this->actingAs($admin)
            ->get(route('admin.orders.index', ['sort' => 'latest', 'date_from' => '2026-12-01']))
            ->assertOk()
            ->assertSeeInOrder(['ORD-SORT-C', 'ORD-SORT-B', 'ORD-SORT-A']);

        $this->actingAs($admin)
            ->get(route('admin.orders.index', ['sort' => 'total_desc', 'date_from' => '2026-12-01']))
            ->assertOk()
            ->assertSeeInOrder(['ORD-SORT-B', 'ORD-SORT-C', 'ORD-SORT-A']);

        $this->actingAs($admin)
            ->get(route('admin.orders.index', ['sort' => 'total_asc', 'date_from' => '2026-12-01']))
            ->assertOk()
            ->assertSeeInOrder(['ORD-SORT-A', 'ORD-SORT-C', 'ORD-SORT-B']);

        $response = $this->actingAs($admin)
            ->get(route('admin.orders.index', [
                'sort' => 'invalid_sql',
                'date_from' => 'bukan-tanggal',
                'per_page' => '999',
            ]))
            ->assertOk();

        $this->assertSame(10, $response->viewData('orders')->perPage());

        $perPageResponse = $this->actingAs($admin)
            ->get(route('admin.orders.index', ['per_page' => '25']))
            ->assertOk();

        $this->assertSame(25, $perPageResponse->viewData('orders')->perPage());
    }
}
