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
use Tests\TestCase;

class CustomerPortalTest extends TestCase
{
    use RefreshDatabase;

    public function test_guest_cannot_access_customer_portal(): void
    {
        $response = $this->get(route('account.orders'));
        $response->assertRedirect(route('login'));
    }

    public function test_authenticated_customer_sees_their_orders_and_bookings(): void
    {
        $user1 = User::factory()->create(['role' => 'pelanggan', 'name' => 'User Satu']);
        $user2 = User::factory()->create(['role' => 'pelanggan', 'name' => 'User Dua']);

        $category = Category::create(['name' => 'Pakan', 'slug' => 'pakan-test']);
        $product = Product::create([
            'category_id' => $category->id,
            'name' => 'Makanan Kucing Spesial',
            'slug' => 'makanan-kucing-spesial',
            'description' => 'Pakan bergizi tinggi',
            'price' => 50000,
            'stock' => 20,
            'is_active' => true,
        ]);

        $orderUser1 = Order::create([
            'order_code' => 'ORD-USER1-AAA',
            'user_id' => $user1->id,
            'customer_name' => $user1->name,
            'customer_phone' => '0811111111',
            'delivery_method' => 'delivery',
            'shipping_address' => 'Alamat User 1',
            'shipping_cost' => 15000,
            'total_amount' => 65000,
            'payment_method' => 'transfer',
            'status' => 'pending',
        ]);

        OrderItem::create([
            'order_id' => $orderUser1->id,
            'product_id' => $product->id,
            'quantity' => 1,
            'unit_price' => 50000,
            'subtotal' => 50000,
        ]);

        $orderUser2 = Order::create([
            'order_code' => 'ORD-USER2-BBB',
            'user_id' => $user2->id,
            'customer_name' => $user2->name,
            'customer_phone' => '0822222222',
            'delivery_method' => 'pickup',
            'shipping_cost' => 0,
            'total_amount' => 50000,
            'payment_method' => 'cod',
            'status' => 'completed',
        ]);

        $package = ServicePackage::first() ?? ServicePackage::create([
            'name' => 'Grooming Salon',
            'slug' => 'grooming-salon',
            'service_type' => 'grooming',
            'price' => 65000,
            'is_active' => true,
        ]);

        $bookingUser1 = Booking::create([
            'booking_code' => 'BK-USER1-AAA',
            'user_id' => $user1->id,
            'service_package_id' => $package->id,
            'customer_name' => $user1->name,
            'customer_phone' => '0811111111',
            'pet_name' => 'MiloUser1',
            'pet_type' => 'kucing',
            'pet_weight' => 3.5,
            'booking_date' => now()->toDateString(),
            'session_time' => 'pagi',
            'total_price' => 65000,
            'status' => 'confirmed',
        ]);

        $bookingUser2 = Booking::create([
            'booking_code' => 'BK-USER2-BBB',
            'user_id' => $user2->id,
            'service_package_id' => $package->id,
            'customer_name' => $user2->name,
            'customer_phone' => '0822222222',
            'pet_name' => 'ChocoUser2',
            'pet_type' => 'anjing',
            'pet_weight' => 5.0,
            'booking_date' => now()->toDateString(),
            'session_time' => 'siang',
            'total_price' => 65000,
            'status' => 'pending',
        ]);

        // Access portal as User 1 (Orders tab)
        $responseOrders = $this->actingAs($user1)->get(route('account.orders', ['tab' => 'orders']));
        $responseOrders->assertStatus(200);
        $responseOrders->assertSee('ORD-USER1-AAA', false);
        $responseOrders->assertDontSee('ORD-USER2-BBB', false);

        // Access portal as User 1 (Bookings tab)
        $responseBookings = $this->actingAs($user1)->get(route('account.orders', ['tab' => 'bookings']));
        $responseBookings->assertStatus(200);
        $responseBookings->assertSee('BK-USER1-AAA', false);
        $responseBookings->assertSee('MiloUser1', false);
        $responseBookings->assertDontSee('BK-USER2-BBB', false);
        $responseBookings->assertDontSee('ChocoUser2', false);
    }

    public function test_customer_can_view_order_detail_invoice(): void
    {
        $user = User::factory()->create(['role' => 'pelanggan', 'name' => 'Rian']);
        $category = Category::create(['name' => 'Kucing', 'slug' => 'kucing-cat']);
        $product = Product::create([
            'category_id' => $category->id,
            'name' => 'Shampo Kutu Medicated',
            'slug' => 'shampo-kutu-medicated-test',
            'description' => 'Shampo obat jamur',
            'price' => 45000,
            'stock' => 15,
            'is_active' => true,
        ]);

        $order = Order::create([
            'order_code' => 'ORD-INVOICE-01',
            'user_id' => $user->id,
            'customer_name' => 'Rian',
            'customer_phone' => '0812345678',
            'delivery_method' => 'delivery',
            'shipping_address' => 'Jl. Cempaka No. 5',
            'shipping_cost' => 15000,
            'total_amount' => 60000,
            'payment_method' => 'transfer',
            'status' => 'pending',
        ]);

        OrderItem::create([
            'order_id' => $order->id,
            'product_id' => $product->id,
            'quantity' => 1,
            'unit_price' => 45000,
            'subtotal' => 45000,
        ]);

        $response = $this->actingAs($user)->get(route('account.orders.show', $order->order_code));
        $response->assertStatus(200);
        $response->assertSee('ORD-INVOICE-01', false);
        $response->assertSee('Shampo Kutu Medicated', false);
        $response->assertSee('Metode Pembayaran', false);
        $response->assertSee(route('orders.payment', $order->id), false);
    }

    public function test_qris_order_invoice_does_not_display_bank_accounts_or_whatsapp(): void
    {
        $user = User::factory()->create(['role' => 'pelanggan', 'name' => 'Doni']);
        $category = Category::firstOrCreate(['name' => 'Kucing QRIS', 'slug' => 'kucing-qris-test']);
        $product = Product::create([
            'category_id' => $category->id,
            'name' => 'Whiskas Ocean Fish',
            'slug' => 'whiskas-ocean-fish-test-qris',
            'description' => 'Pakan basah',
            'price' => 20000,
            'stock' => 10,
            'is_active' => true,
        ]);

        $order = Order::create([
            'order_code' => 'ORD-QRIS-01',
            'user_id' => $user->id,
            'customer_name' => 'Doni',
            'customer_phone' => '081299998888',
            'delivery_method' => 'delivery',
            'shipping_address' => 'Jl. Merdeka 10',
            'shipping_cost' => 10000,
            'total_amount' => 30000,
            'unique_code' => 123,
            'final_amount' => 30123,
            'payment_method' => 'qris',
            'status' => 'pending',
            'payment_status' => 'unpaid',
        ]);

        OrderItem::create([
            'order_id' => $order->id,
            'product_id' => $product->id,
            'quantity' => 1,
            'unit_price' => 20000,
            'subtotal' => 20000,
        ]);

        $response = $this->actingAs($user)->get(route('account.orders.show', $order->order_code));
        $response->assertStatus(200);
        $response->assertSee('ORD-QRIS-01', false);
        $response->assertSee('QRIS (Toko)', false);
        $response->assertSee(route('orders.payment', $order->id), false);
        $response->assertDontSee('rek-bca', false);
        $response->assertDontSee('rek-mandiri', false);
        $response->assertDontSee('Kirim Bukti Pembayaran via WhatsApp', false);
    }

    public function test_customer_cannot_view_another_customer_order_detail(): void
    {
        $user1 = User::factory()->create(['role' => 'pelanggan']);
        $user2 = User::factory()->create(['role' => 'pelanggan']);

        $orderUser2 = Order::create([
            'order_code' => 'ORD-SECRET-999',
            'user_id' => $user2->id,
            'customer_name' => $user2->name,
            'customer_phone' => '0822999999',
            'delivery_method' => 'pickup',
            'shipping_cost' => 0,
            'total_amount' => 50000,
            'payment_method' => 'transfer',
            'status' => 'pending',
        ]);

        $response = $this->actingAs($user1)->get(route('account.orders.show', $orderUser2->order_code));
        $response->assertStatus(403);
    }

    public function test_navbar_links_point_to_account_orders_with_correct_tabs(): void
    {
        $user = User::factory()->create(['role' => 'pelanggan']);

        $response = $this->actingAs($user)->get(route('home'));

        $response->assertStatus(200);
        $response->assertSee(route('account.orders', ['tab' => 'orders']), false);
        $response->assertSee(route('account.orders', ['tab' => 'bookings']), false);
    }

    public function test_customer_can_view_profile_tab(): void
    {
        $uniqueUser = 'budi_'.uniqid();
        $user = User::factory()->create([
            'role' => 'pelanggan',
            'name' => 'Budi Santoso',
            'username' => $uniqueUser,
            'email' => $uniqueUser.'@example.com',
            'phone' => '081234567890',
        ]);

        $response = $this->actingAs($user)->get(route('account.orders', ['tab' => 'profile']));

        $response->assertStatus(200);
        $response->assertSee('Profil Saya', false);
        $response->assertSee('value="'.$uniqueUser.'"', false);
        $response->assertSee('value="'.$uniqueUser.'@example.com"', false);
        $response->assertSee('value="081234567890"', false);
        $response->assertSee('Pesanan Produk Saya', false);
        $response->assertSee('Pesanan Layanan Saya', false);
    }

    public function test_customer_can_update_profile_information(): void
    {
        $user = User::factory()->create([
            'role' => 'pelanggan',
            'name' => 'Budi Lama',
            'username' => 'budi_lama_'.uniqid(),
            'email' => 'budi_lama_'.uniqid().'@example.com',
            'phone' => '081111111111',
        ]);

        $newUsername = 'budi_baru_'.uniqid();
        $newEmail = $newUsername.'@example.com';

        $response = $this->actingAs($user)->put(route('account.profile.update'), [
            'name' => 'Budi Baru',
            'username' => $newUsername,
            'email' => $newEmail,
            'phone' => '082222222222',
        ]);

        $response->assertRedirect(route('account.orders', ['tab' => 'profile']));
        $response->assertSessionHas('status', 'Profil akun Anda berhasil diperbarui!');

        $this->assertDatabaseHas('users', [
            'id' => $user->id,
            'name' => 'Budi Baru',
            'username' => $newUsername,
            'email' => $newEmail,
            'phone' => '082222222222',
        ]);
    }
}
