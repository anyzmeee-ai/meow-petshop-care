<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\Order;
use App\Models\Product;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class OrderPaymentTest extends TestCase
{
    use RefreshDatabase;

    protected function createSampleOrder(array $attributes = []): Order
    {
        $category = Category::firstOrCreate(
            ['slug' => 'kategori-pakan'],
            ['name' => 'Kategori Pakan']
        );
        $product = Product::firstOrCreate(
            ['slug' => 'royal-canin-mbc'],
            [
                'category_id' => $category->id,
                'name' => 'Royal Canin Mother & Babycat',
                'description' => 'Makanan kucing',
                'price' => 50000,
                'stock' => 10,
                'is_active' => true,
            ]
        );

        $order = Order::create(array_merge([
            'order_code' => 'ORD-TESTPAY01',
            'customer_name' => 'Ahmad Pelanggan',
            'customer_phone' => '081234567890',
            'delivery_method' => 'pickup',
            'shipping_address' => null,
            'shipping_notes' => null,
            'shipping_cost' => 0,
            'total_amount' => 100000,
            'unique_code' => 321,
            'final_amount' => 100321,
            'payment_method' => 'qris',
            'payment_status' => 'unpaid',
            'status' => 'pending',
        ], $attributes));

        $order->items()->create([
            'product_id' => $product->id,
            'quantity' => 2,
            'unit_price' => 50000,
            'subtotal' => 100000,
        ]);

        return $order;
    }

    public function test_customer_can_view_payment_instruction_page_for_their_order(): void
    {
        $user = User::factory()->create(['role' => 'pelanggan', 'phone' => '081234567890']);
        $order = $this->createSampleOrder(['user_id' => $user->id]);

        $response = $this->actingAs($user)->get(route('orders.payment', $order->id));

        $response->assertOk();
        $response->assertSee('ORD-TESTPAY01');
        $response->assertSee('100.321');
        $response->assertSee('321');
        $response->assertSee('Scan Kode QRIS Toko');
        $response->assertSee('Kirim Bukti Pembayaran');
    }

    public function test_customer_cannot_view_another_customers_payment_page(): void
    {
        $owner = User::factory()->create(['role' => 'pelanggan', 'phone' => '0811111111']);
        $otherUser = User::factory()->create(['role' => 'pelanggan', 'phone' => '0822222222']);
        $order = $this->createSampleOrder(['user_id' => $owner->id]);

        $response = $this->actingAs($otherUser)->get(route('orders.payment', $order->id));

        $response->assertForbidden();
    }

    public function test_customer_can_upload_payment_proof(): void
    {
        Storage::fake('public');

        $user = User::factory()->create(['role' => 'pelanggan', 'phone' => '081234567890']);
        $order = $this->createSampleOrder(['user_id' => $user->id]);

        $file = UploadedFile::fake()->image('struk_transfer.jpg', 600, 800)->size(500);

        $response = $this->actingAs($user)->post(route('orders.payment.upload', $order->id), [
            'payment_proof' => $file,
        ]);

        $response->assertRedirect(route('orders.payment', $order->id));
        $response->assertSessionHas('status');

        $order->refresh();
        $this->assertEquals('pending_verification', $order->payment_status);
        $this->assertNotNull($order->payment_proof);
        Storage::disk('public')->assertExists($order->payment_proof);
    }

    public function test_uploading_new_proof_deletes_old_proof_file(): void
    {
        Storage::fake('public');

        $user = User::factory()->create(['role' => 'pelanggan', 'phone' => '081234567890']);
        $order = $this->createSampleOrder(['user_id' => $user->id]);

        // First upload
        $firstFile = UploadedFile::fake()->image('bukti1.png', 400, 400)->size(300);
        $this->actingAs($user)->post(route('orders.payment.upload', $order->id), [
            'payment_proof' => $firstFile,
        ]);

        $order->refresh();
        $oldPath = $order->payment_proof;
        Storage::disk('public')->assertExists($oldPath);

        // Second upload
        $secondFile = UploadedFile::fake()->image('bukti2.jpg', 500, 500)->size(400);
        $this->actingAs($user)->post(route('orders.payment.upload', $order->id), [
            'payment_proof' => $secondFile,
        ]);

        $order->refresh();
        $newPath = $order->payment_proof;
        $this->assertNotEquals($oldPath, $newPath);
        Storage::disk('public')->assertMissing($oldPath);
        Storage::disk('public')->assertExists($newPath);
    }

    public function test_proof_upload_validation_rejects_non_image_and_oversized_files(): void
    {
        Storage::fake('public');

        $user = User::factory()->create(['role' => 'pelanggan', 'phone' => '081234567890']);
        $order = $this->createSampleOrder(['user_id' => $user->id]);

        // Non-image file (PDF)
        $pdf = UploadedFile::fake()->create('document.pdf', 500, 'application/pdf');
        $response = $this->actingAs($user)->post(route('orders.payment.upload', $order->id), [
            'payment_proof' => $pdf,
        ]);
        $response->assertSessionHasErrors('payment_proof');

        // Oversized image (> 2MB = 2048 KB)
        $oversized = UploadedFile::fake()->image('huge.jpg')->size(3000);
        $response = $this->actingAs($user)->post(route('orders.payment.upload', $order->id), [
            'payment_proof' => $oversized,
        ]);
        $response->assertSessionHasErrors('payment_proof');
    }

    public function test_admin_can_view_orders_filtered_by_pending_verification(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);
        $orderPending = $this->createSampleOrder([
            'order_code' => 'ORD-VERIF-01',
            'payment_status' => 'pending_verification',
        ]);
        $orderPaid = $this->createSampleOrder([
            'order_code' => 'ORD-PAID-01',
            'payment_status' => 'paid',
        ]);

        $response = $this->actingAs($admin)->get(route('admin.orders.index', [
            'payment_status' => 'pending_verification',
        ]));

        $response->assertOk();
        $response->assertSee('ORD-VERIF-01');
        $response->assertDontSee('ORD-PAID-01');
    }

    public function test_admin_can_approve_payment(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);
        $order = $this->createSampleOrder([
            'payment_status' => 'pending_verification',
            'status' => 'pending',
            'payment_notes' => 'Old note',
        ]);

        $response = $this->actingAs($admin)->post(route('admin.orders.verify-payment', $order->id));

        $response->assertRedirect();
        $response->assertSessionHas('status');

        $order->refresh();
        $this->assertEquals('paid', $order->payment_status);
        $this->assertEquals('processing', $order->status);
        $this->assertNull($order->payment_notes);
    }

    public function test_admin_can_reject_payment_with_reason(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);
        $order = $this->createSampleOrder([
            'payment_status' => 'pending_verification',
            'status' => 'pending',
        ]);

        $response = $this->actingAs($admin)->post(route('admin.orders.reject-payment', $order->id), [
            'payment_notes' => 'Nominal transfer kurang Rp 5.000',
        ]);

        $response->assertRedirect();
        $response->assertSessionHas('status');

        $order->refresh();
        $this->assertEquals('rejected', $order->payment_status);
        $this->assertEquals('Nominal transfer kurang Rp 5.000', $order->payment_notes);
    }

    public function test_customer_cannot_call_admin_verify_or_reject_routes(): void
    {
        $customer = User::factory()->create(['role' => 'pelanggan']);
        $order = $this->createSampleOrder();

        $resVerify = $this->actingAs($customer)->post(route('admin.orders.verify-payment', $order->id));
        $resVerify->assertRedirect(route('home'));
        $resVerify->assertSessionHas('error');

        $resReject = $this->actingAs($customer)->post(route('admin.orders.reject-payment', $order->id), [
            'payment_notes' => 'Test',
        ]);
        $resReject->assertRedirect(route('home'));
        $resReject->assertSessionHas('error');
    }
}
