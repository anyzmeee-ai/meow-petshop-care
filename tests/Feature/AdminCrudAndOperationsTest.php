<?php

namespace Tests\Feature;

use App\Models\Booking;
use App\Models\Category;
use App\Models\Order;
use App\Models\Product;
use App\Models\ServicePackage;
use App\Models\User;
use Tests\TestCase;

class AdminCrudAndOperationsTest extends TestCase
{
    protected function setUp(): void
    {
        parent::setUp();
        $admin = User::where('role', 'admin')->first() ?? User::factory()->create(['role' => 'admin']);
        $this->actingAs($admin);
    }

    /**
     * Test admin can view product catalog page.
     */
    public function test_admin_can_view_product_catalog_page(): void
    {
        $response = $this->get(route('admin.products.index'));

        $response->assertStatus(200);
        $response->assertSee('Kelola Katalog Produk', false);
        $response->assertSee('Total Produk', false);
        $response->assertSee('Tambah Produk Baru', false);
    }

    /**
     * Test admin can create a new product.
     */
    public function test_admin_can_create_a_new_product(): void
    {
        $category = Category::first();

        $response = $this->post(route('admin.products.store'), [
            'category_id' => $category->id,
            'name' => 'Whiskas Ocean Fish 1kg Test',
            'price' => 75000,
            'stock' => 25,
            'description' => 'Makanan kucing bergizi rasa ikan laut segar.',
            'image' => 'https://images.unsplash.com/photo-1589924691995-400dc9ecc119?w=600&auto=format&fit=crop&q=80',
            'is_featured' => 1,
            'is_active' => 1,
        ]);

        $response->assertRedirect(route('admin.products.index'));
        $this->assertDatabaseHas('products', [
            'name' => 'Whiskas Ocean Fish 1kg Test',
            'price' => 75000,
            'stock' => 25,
        ]);
    }

    /**
     * Test admin can update an existing product.
     */
    public function test_admin_can_update_product(): void
    {
        $product = Product::first();

        $response = $this->put(route('admin.products.update', $product), [
            'category_id' => $product->category_id,
            'name' => 'Updated Product Name Test',
            'price' => 99000,
            'stock' => 40,
            'description' => 'Deskripsi produk baru yang telah diupdate.',
            'is_active' => 1,
        ]);

        $response->assertRedirect(route('admin.products.index'));
        $this->assertDatabaseHas('products', [
            'id' => $product->id,
            'name' => 'Updated Product Name Test',
            'price' => 99000,
            'stock' => 40,
        ]);
    }

    /**
     * Test admin can delete a product.
     */
    public function test_admin_can_delete_product(): void
    {
        $category = Category::first();
        $product = Product::create([
            'category_id' => $category->id,
            'name' => 'Product To Be Deleted',
            'slug' => 'product-to-be-deleted',
            'description' => 'Test',
            'price' => 50000,
            'stock' => 10,
            'is_active' => true,
        ]);

        $response = $this->delete(route('admin.products.destroy', $product));

        $response->assertRedirect(route('admin.products.index'));
        $this->assertDatabaseMissing('products', [
            'id' => $product->id,
        ]);
    }

    /**
     * Test admin can view services management page.
     */
    public function test_admin_can_view_services_page(): void
    {
        $response = $this->get(route('admin.services.index'));

        $response->assertStatus(200);
        $response->assertSee('Kelola Layanan Pet Care', false);
        $response->assertSee('Tambah Paket Layanan', false);
    }

    /**
     * Test admin can create a new service package.
     */
    public function test_admin_can_create_service_package(): void
    {
        $response = $this->post(route('admin.services.store'), [
            'name' => 'Spa Aroma Kucing Anggora Test',
            'service_type' => 'grooming',
            'price' => 85000,
            'duration_label' => 'per sesi 90 menit',
            'description' => 'Spa aromaterapi menenangkan untuk anabul.',
            'is_active' => 1,
        ]);

        $response->assertRedirect(route('admin.services.index'));
        $this->assertDatabaseHas('service_packages', [
            'name' => 'Spa Aroma Kucing Anggora Test',
            'service_type' => 'grooming',
            'price' => 85000,
        ]);
    }

    /**
     * Test admin can update a service package.
     */
    public function test_admin_can_update_service_package(): void
    {
        $service = ServicePackage::first();

        $response = $this->put(route('admin.services.update', $service), [
            'name' => 'Updated Service Name Test',
            'service_type' => 'boarding',
            'price' => 125000,
            'duration_label' => 'Per Malam',
            'description' => 'Kamar VIP deluxe ber-AC.',
            'is_active' => 1,
        ]);

        $response->assertRedirect(route('admin.services.index'));
        $this->assertDatabaseHas('service_packages', [
            'id' => $service->id,
            'name' => 'Updated Service Name Test',
            'price' => 125000,
        ]);
    }

    /**
     * Test admin can delete an unbooked service package.
     */
    public function test_admin_can_delete_unbooked_service_package(): void
    {
        $service = ServicePackage::create([
            'name' => 'Layanan Uji Coba Hapus',
            'slug' => 'layanan-uji-coba-hapus',
            'service_type' => 'grooming',
            'price' => 45000,
            'description' => 'Untuk test hapus',
            'duration_label' => 'per sesi',
            'is_active' => true,
        ]);

        $response = $this->delete(route('admin.services.destroy', $service));

        $response->assertRedirect(route('admin.services.index'));
        $this->assertDatabaseMissing('service_packages', [
            'id' => $service->id,
        ]);
    }

    /**
     * Test admin can view order transactions page.
     */
    public function test_admin_can_view_order_transactions_page(): void
    {
        $response = $this->get(route('admin.orders.index'));

        $response->assertStatus(200);
        $response->assertSee('Operasional Toko: Transaksi Produk', false);
        $response->assertSee('Total Transaksi', false);
        $response->assertSee('Omzet Selesai', false);
    }

    /**
     * Test admin can update order transaction status.
     */
    public function test_admin_can_update_order_status(): void
    {
        $order = Order::create([
            'order_code' => 'ORD-STATUS-'.strtoupper(substr(uniqid(), -5)),
            'customer_name' => 'Pelanggan Status Uji',
            'customer_phone' => '081234567890',
            'delivery_method' => 'delivery',
            'shipping_cost' => 15000,
            'total_amount' => 100000,
            'unique_code' => 0,
            'final_amount' => 100000,
            'payment_method' => 'qris',
            'payment_status' => 'paid',
            'status' => 'processing',
        ]);

        $response = $this->patch(route('admin.orders.update-status', $order), [
            'status' => 'shipping',
        ]);

        $response->assertSessionHas('status');
        $this->assertDatabaseHas('orders', [
            'id' => $order->id,
            'status' => 'shipping',
        ]);
    }

    /**
     * Test admin can view bookings operational page.
     */
    public function test_admin_can_view_bookings_page(): void
    {
        $response = $this->get(route('admin.bookings.index'));

        $response->assertStatus(200);
        $response->assertSee('Operasional Toko: Transaksi Layanan', false);
        $response->assertSee('Total Booking', false);
    }

    /**
     * Test admin can update booking status.
     */
    public function test_admin_can_update_booking_status(): void
    {
        $booking = Booking::first();

        $response = $this->patch(route('admin.bookings.update-status', $booking), [
            'status' => 'confirmed',
        ]);

        $response->assertSessionHas('status');
        $this->assertDatabaseHas('bookings', [
            'id' => $booking->id,
            'status' => 'confirmed',
        ]);
    }
}
