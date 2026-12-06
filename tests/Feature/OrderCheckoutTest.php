<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\Order;
use App\Models\Product;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class OrderCheckoutTest extends TestCase
{
    use RefreshDatabase;

    public function test_guest_is_redirected_to_login_when_accessing_checkout(): void
    {
        $response = $this->get(route('checkout.index'));
        $response->assertRedirect(route('login'));
    }

    public function test_authenticated_user_can_place_order_successfully(): void
    {
        $user = User::factory()->create([
            'name' => 'Budi Pelanggan',
            'email' => 'budi@example.com',
            'role' => 'pelanggan',
        ]);

        $category = Category::create([
            'name' => 'Makanan Kucing',
            'slug' => 'makanan-kucing',
        ]);

        $product = Product::create([
            'category_id' => $category->id,
            'name' => 'Whiskas Ocean Fish 1kg',
            'slug' => 'whiskas-ocean-fish-1kg',
            'description' => 'Makanan kucing bergizi',
            'price' => 50000,
            'stock' => 10,
            'is_active' => true,
        ]);

        $payload = [
            'customer_name' => 'Budi Santoso',
            'customer_phone' => '081234567890',
            'delivery_method' => 'delivery',
            'shipping_address' => 'Jl. Lowokwaru No. 12, Malang',
            'shipping_notes' => 'Tolong taruh depan pagar',
            'payment_method' => 'transfer',
            'items' => [
                [
                    'id' => $product->id,
                    'quantity' => 2,
                ],
            ],
        ];

        $response = $this->actingAs($user)->post(route('checkout.store'), $payload);

        $order = Order::where('customer_name', 'Budi Santoso')->latest('id')->first();
        $this->assertNotNull($order);
        $this->assertEquals($user->id, $order->user_id);
        $this->assertEquals('Budi Santoso', $order->customer_name);
        $this->assertEquals(15000, $order->shipping_cost);
        $this->assertEquals(115000, $order->total_amount); // 2 x 50.000 + 15.000
        $this->assertEquals('pending', $order->status);
        $this->assertEquals('transfer', $order->payment_method);

        $this->assertDatabaseHas('order_items', [
            'order_id' => $order->id,
            'product_id' => $product->id,
            'quantity' => 2,
            'unit_price' => 50000,
            'subtotal' => 100000,
        ]);

        // Stock decreased
        $this->assertEquals(8, $product->fresh()->stock);

        $this->assertGreaterThanOrEqual(100, $order->unique_code);
        $this->assertEquals($order->total_amount + $order->unique_code, $order->final_amount);
        $this->assertEquals('unpaid', $order->payment_status);

        $response->assertRedirect(route('orders.payment', $order->id));
    }

    public function test_checkout_fails_when_product_stock_is_insufficient(): void
    {
        $user = User::factory()->create(['role' => 'pelanggan']);
        $category = Category::create(['name' => 'Aksesoris', 'slug' => 'aksesoris']);
        $product = Product::create([
            'category_id' => $category->id,
            'name' => 'Kalung Kucing Lonceng',
            'slug' => 'kalung-kucing-lonceng',
            'description' => 'Aksesoris kucing lucu',
            'price' => 15000,
            'stock' => 1,
            'is_active' => true,
        ]);

        $payload = [
            'customer_name' => 'Budi',
            'customer_phone' => '081234567890',
            'delivery_method' => 'pickup',
            'payment_method' => 'cod',
            'items' => [
                [
                    'id' => $product->id,
                    'quantity' => 5, // melebihi stok 1
                ],
            ],
        ];

        $initialCount = Order::count();

        $response = $this->actingAs($user)->post(route('checkout.store'), $payload);

        $response->assertSessionHasErrors('items');
        $this->assertEquals($initialCount, Order::count());
        $this->assertEquals(1, $product->fresh()->stock);
    }

    public function test_checkout_calculates_zero_shipping_cost_for_pickup(): void
    {
        $user = User::factory()->create(['role' => 'pelanggan']);
        $category = Category::create(['name' => 'Pasir Kucing', 'slug' => 'pasir-kucing']);
        $product = Product::create([
            'category_id' => $category->id,
            'name' => 'Pasir Gumpal Wangi 5L',
            'slug' => 'pasir-gumpal-wangi-5l',
            'description' => 'Pasir wangi menyerap bau',
            'price' => 35000,
            'stock' => 5,
            'is_active' => true,
        ]);

        $payload = [
            'customer_name' => 'Siti',
            'customer_phone' => '08987654321',
            'delivery_method' => 'pickup',
            'payment_method' => 'qris',
            'items' => [
                [
                    'id' => $product->id,
                    'quantity' => 1,
                ],
            ],
        ];

        $response = $this->actingAs($user)->post(route('checkout.store'), $payload);

        $order = Order::where('customer_name', 'Siti')->latest('id')->first();
        $this->assertNotNull($order);
        $this->assertEquals(0, $order->shipping_cost);
        $this->assertEquals(35000, $order->total_amount);
        $this->assertEquals('qris', $order->payment_method);
    }

    public function test_checkout_handles_items_passed_as_json_string_and_with_qty_key(): void
    {
        $user = User::factory()->create(['role' => 'pelanggan']);
        $category = Category::create(['name' => 'Kategori Tes', 'slug' => 'kategori-tes']);
        $product = Product::create([
            'category_id' => $category->id,
            'name' => 'Royal Canin Babycat',
            'slug' => 'royal-canin-babycat',
            'description' => 'Makanan anak kucing',
            'price' => 34500,
            'stock' => 10,
            'is_active' => true,
        ]);

        $payload = [
            'customer_name' => 'Risa Checkout Test',
            'customer_phone' => '081234567890',
            'delivery_method' => 'pickup',
            'payment_method' => 'cod',
            'items' => json_encode([
                [
                    'id' => $product->id,
                    'qty' => 1,
                ],
            ]),
        ];

        $response = $this->actingAs($user)->post(route('checkout.store'), $payload);

        $order = Order::where('customer_name', 'Risa Checkout Test')->first();
        $this->assertNotNull($order);
        $this->assertEquals(34500, $order->total_amount);
        $this->assertDatabaseHas('order_items', [
            'order_id' => $order->id,
            'product_id' => $product->id,
            'quantity' => 1,
            'unit_price' => 34500,
        ]);
        $response->assertRedirect(route('account.orders.show', $order->order_code));
    }

    public function test_checkout_handles_items_with_slug_id_and_resolves_to_product_id(): void
    {
        $user = User::factory()->create(['role' => 'pelanggan']);
        $product = Product::where('slug', 'royal-canin-mother-babycat-195g')->first();
        if (! $product) {
            $category = Category::create(['name' => 'Kategori Makanan', 'slug' => 'kategori-makanan']);
            $product = Product::create([
                'category_id' => $category->id,
                'name' => 'Royal Canin Mother & Babycat Ultra Soft 195g',
                'slug' => 'royal-canin-mother-babycat-195g',
                'description' => 'Makanan kucing',
                'price' => 34500,
                'stock' => 10,
                'is_active' => true,
            ]);
        }

        $payload = [
            'customer_name' => 'Admin Toko MEOWbhj',
            'customer_phone' => '089098987676',
            'delivery_method' => 'pickup',
            'payment_method' => 'cod',
            'items' => [
                [
                    'id' => 'royal-canin-mother-babycat-195g',
                    'quantity' => 1,
                ],
            ],
        ];

        $response = $this->actingAs($user)->post(route('checkout.store'), $payload);

        $order = Order::where('customer_name', 'Admin Toko MEOWbhj')->first();
        $this->assertNotNull($order);
        $this->assertEquals(34500, $order->total_amount);
        $this->assertDatabaseHas('order_items', [
            'order_id' => $order->id,
            'product_id' => $product->id,
            'quantity' => 1,
        ]);
        $response->assertRedirect(route('account.orders.show', $order->order_code));
    }

    public function test_cod_order_workflow_does_not_require_payment_proof(): void
    {
        $user = User::factory()->create(['role' => 'pelanggan']);
        $category = Category::create(['name' => 'Snack Kucing', 'slug' => 'snack-kucing']);
        $product = Product::create([
            'category_id' => $category->id,
            'name' => 'Temptations Salmon 85g',
            'slug' => 'temptations-salmon-85g',
            'description' => 'Snack renyah',
            'price' => 25000,
            'stock' => 10,
            'is_active' => true,
        ]);

        // 1. Checkout dengan COD
        $payload = [
            'customer_name' => 'Rian COD Test',
            'customer_phone' => '081234567888',
            'delivery_method' => 'delivery',
            'shipping_address' => 'Jl. Anggrek No. 5',
            'payment_method' => 'cod',
            'items' => [
                [
                    'id' => $product->id,
                    'quantity' => 1,
                ],
            ],
        ];

        $checkoutResponse = $this->actingAs($user)->post(route('checkout.store'), $payload);
        $order = Order::where('customer_name', 'Rian COD Test')->first();
        $this->assertNotNull($order);
        $this->assertEquals('cod', $order->payment_method);
        $this->assertEquals(0, $order->unique_code);
        $checkoutResponse->assertRedirect(route('account.orders.show', $order->order_code));

        // 2. Akses halaman invoice: ada info Bayar Tunai ke Kurir, bukan form upload bukti
        $invoiceResponse = $this->actingAs($user)->get(route('account.orders.show', $order->order_code));
        $invoiceResponse->assertOk();
        $invoiceResponse->assertSee('Bayar di Tempat (COD)');
        $invoiceResponse->assertSee('Bayar Tunai ke Kurir saat Pesanan Tiba');
        $invoiceResponse->assertDontSee('Buka Halaman Pembayaran & Upload Bukti');

        // 3. Akses halaman daftar pesanan: tidak ada tombol "Bayar / Unggah Bukti"
        $ordersListResponse = $this->actingAs($user)->get(route('account.orders', ['tab' => 'orders']));
        $ordersListResponse->assertOk();
        $ordersListResponse->assertSee('Bayar di Tempat (COD)');
        $ordersListResponse->assertDontSee('Bayar / Unggah Bukti');

        // 4. Jika mencoba membuka rute payment untuk pesanan COD, dialihkan ke invoice
        $paymentPageResponse = $this->actingAs($user)->get(route('orders.payment', $order->id));
        $paymentPageResponse->assertRedirect(route('account.orders.show', $order->order_code));

        // 5. Admin mengubah status pesanan COD menjadi completed -> otomatis payment_status menjadi paid
        $admin = User::factory()->create(['role' => 'admin']);
        $updateStatusResponse = $this->actingAs($admin)->patch(route('admin.orders.update-status', $order->id), [
            'status' => 'completed',
        ]);
        $updateStatusResponse->assertRedirect();
        $this->assertEquals('completed', $order->fresh()->status);
        $this->assertEquals('paid', $order->fresh()->payment_status);
    }
}
