<?php

namespace Tests\Feature;

use App\Models\Booking;
use App\Models\Category;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Product;
use App\Models\ServicePackage;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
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

    public function test_customer_portal_ui_enhancements_hides_floating_wa_activates_account_icon_and_renders_steppers(): void
    {
        $user = User::factory()->create(['role' => 'pelanggan', 'name' => 'Sari']);
        $category = Category::create(['name' => 'Pakan Portal UI', 'slug' => 'pakan-portal-ui']);
        $product = Product::create([
            'category_id' => $category->id,
            'name' => 'Royal Canin Indoor UI Test',
            'slug' => 'rc-indoor-ui-test',
            'description' => 'Nutrisi harian',
            'price' => 120000,
            'stock' => 10,
            'is_active' => true,
        ]);

        $shippingOrder = Order::create([
            'order_code' => 'ORD-UI-SHIP-01',
            'user_id' => $user->id,
            'customer_name' => $user->name,
            'customer_phone' => '081234567890',
            'delivery_method' => 'delivery',
            'shipping_address' => 'Jl. Jatiwinangun No. 10',
            'shipping_cost' => 15000,
            'total_amount' => 135000,
            'payment_method' => 'qris',
            'status' => 'shipping',
        ]);

        OrderItem::create([
            'order_id' => $shippingOrder->id,
            'product_id' => $product->id,
            'quantity' => 1,
            'unit_price' => 120000,
            'subtotal' => 120000,
        ]);

        $package = ServicePackage::first() ?? ServicePackage::create([
            'name' => 'Full Salon UI Test',
            'slug' => 'full-salon-ui-test',
            'service_type' => 'grooming',
            'price' => 120000,
            'is_active' => true,
        ]);

        Booking::create([
            'booking_code' => 'BK-UI-PROG-01',
            'user_id' => $user->id,
            'service_package_id' => $package->id,
            'customer_name' => $user->name,
            'customer_phone' => '081234567890',
            'pet_name' => 'Cimoy',
            'pet_type' => 'kucing',
            'pet_weight' => 3.5,
            'booking_date' => now()->toDateString(),
            'session_time' => 'pagi',
            'total_price' => 120000,
            'status' => 'in_progress',
        ]);

        // 1. Homepage STILL shows Floating WhatsApp and keeps navbar account icon default
        $home = $this->actingAs($user)->get(route('home'));
        $home->assertOk();
        $home->assertSee('Chat Customer Service via WhatsApp', false);
        $this->assertMatchesRegularExpression('/id="header-account-btn"\s+class="[^"]*text-stone-700[^"]*"/s', $home->getContent());

        // 2. Profile tab hides Floating WA, highlights navbar account icon in orange, and uses rounded-full avatars
        $profileTab = $this->actingAs($user)->get(route('account.orders', ['tab' => 'profile']));
        $profileTab->assertOk();
        $profileTab->assertDontSee('Chat Customer Service via WhatsApp', false);
        $this->assertMatchesRegularExpression('/id="header-account-btn"\s+class="[^"]*text-orange-500[^"]*"/s', $profileTab->getContent());
        $profileTab->assertSee('w-11 h-11 lg:w-12 lg:h-12 rounded-full bg-gradient-to-tr', false);
        $profileTab->assertSee('w-24 h-24 rounded-full bg-gradient-to-tr', false);

        // 3. Orders tab hides Floating WA, renders distinct solid orange active filter tab, and colored stepper segments
        $ordersTab = $this->actingAs($user)->get(route('account.orders', ['tab' => 'orders']));
        $ordersTab->assertOk();
        $ordersTab->assertDontSee('Chat Customer Service via WhatsApp', false);
        $this->assertMatchesRegularExpression('/id="header-account-btn"\s+class="[^"]*text-orange-500[^"]*"/s', $ordersTab->getContent());
        $ordersTab->assertSee('bg-orange-500 text-white border-orange-500 font-semibold shadow-sm', false);
        $ordersTab->assertSee('bg-white text-slate-600 border-slate-200 hover:border-orange-300 hover:text-orange-600 transition', false);
        $ordersTab->assertSee('bg-emerald-500', false);
        $ordersTab->assertSee('bg-orange-400', false);
        $ordersTab->assertSee('bg-slate-200', false);

        // 4. Bookings tab hides Floating WA, highlights navbar account icon, and renders colored stepper segments
        $bookingsTab = $this->actingAs($user)->get(route('account.orders', ['tab' => 'bookings']));
        $bookingsTab->assertOk();
        $bookingsTab->assertDontSee('Chat Customer Service via WhatsApp', false);
        $this->assertMatchesRegularExpression('/id="header-account-btn"\s+class="[^"]*text-orange-500[^"]*"/s', $bookingsTab->getContent());
        $bookingsTab->assertSee('bg-emerald-500', false);
        $bookingsTab->assertSee('bg-orange-400', false);
        $bookingsTab->assertSee('bg-slate-200', false);

        // 5. Order Detail page also hides Floating WA, highlights navbar account icon, and uses segmented stepper
        $orderDetail = $this->actingAs($user)->get(route('account.orders.show', $shippingOrder->order_code));
        $orderDetail->assertOk();
        $orderDetail->assertDontSee('Chat Customer Service via WhatsApp', false);
        $this->assertMatchesRegularExpression('/id="header-account-btn"\s+class="[^"]*text-orange-500[^"]*"/s', $orderDetail->getContent());
        $orderDetail->assertSee('bg-emerald-500', false);
        $orderDetail->assertSee('bg-orange-400', false);
        $orderDetail->assertSee('bg-slate-200', false);
    }

    public function test_booking_status_filters_detail_modal_and_notes_work_in_customer_portal(): void
    {
        $user = User::factory()->create(['role' => 'pelanggan', 'name' => 'Rina Customer']);
        $package = ServicePackage::first() ?? ServicePackage::create([
            'name' => 'Grooming Komplit',
            'slug' => 'grooming-komplit-ux',
            'service_type' => 'grooming',
            'price' => 95000,
            'is_active' => true,
        ]);

        Booking::create([
            'booking_code' => 'BK-FILTER-PEND',
            'user_id' => $user->id,
            'service_package_id' => $package->id,
            'customer_name' => $user->name,
            'customer_phone' => '0811112222',
            'pet_name' => 'MochiPend',
            'pet_type' => 'kucing',
            'pet_weight' => 3.5,
            'special_notes' => 'Agak penakut suara blower',
            'booking_date' => now()->toDateString(),
            'session_time' => 'pagi',
            'service_method' => 'pickup_delivery',
            'pickup_address' => 'Jl. Jenderal Soedirman No. 88',
            'pickup_maps_link' => 'https://www.google.com/maps?q=-7.4243,109.2391',
            'delivery_fee' => 15000,
            'total_price' => 110000,
            'status' => 'pending',
        ]);

        Booking::create([
            'booking_code' => 'BK-FILTER-PROG',
            'user_id' => $user->id,
            'service_package_id' => $package->id,
            'customer_name' => $user->name,
            'customer_phone' => '0811112222',
            'pet_name' => 'KikiProg',
            'pet_type' => 'kucing',
            'pet_weight' => 4.0,
            'booking_date' => now()->toDateString(),
            'session_time' => 'siang',
            'total_price' => 95000,
            'status' => 'picked_up',
        ]);

        Booking::create([
            'booking_code' => 'BK-FILTER-DONE',
            'user_id' => $user->id,
            'service_package_id' => $package->id,
            'customer_name' => $user->name,
            'customer_phone' => '0811112222',
            'pet_name' => 'NekoDone',
            'pet_type' => 'kucing',
            'pet_weight' => 3.2,
            'booking_date' => now()->toDateString(),
            'session_time' => 'sore',
            'total_price' => 95000,
            'status' => 'completed',
        ]);

        // 1. All bookings show filter bar, Lihat Detail button, notes, and Maps link payload
        $all = $this->actingAs($user)->get(route('account.orders', ['tab' => 'bookings']));
        $all->assertOk();
        $all->assertSee('Semua', false);
        $all->assertSee('Menunggu', false);
        $all->assertSee('Dikonfirmasi', false);
        $all->assertSee('Berlangsung', false);
        $all->assertSee('Selesai', false);
        $all->assertSee('Dibatalkan', false);
        $all->assertSee('Lihat Detail', false);
        $all->assertSee('id="booking-detail-modal"', false);
        $all->assertSee('BK-FILTER-PEND', false);
        $all->assertSee('BK-FILTER-PROG', false);
        $all->assertSee('BK-FILTER-DONE', false);
        $all->assertSee('Agak penakut suara blower', false);
        $all->assertSee('https://www.google.com/maps?q=-7.4243,109.2391', false);

        // 2. Query ?status=pending shows only pending booking
        $pending = $this->actingAs($user)->get(route('account.orders', ['tab' => 'bookings', 'status' => 'pending']));
        $pending->assertOk();
        $pending->assertSee('BK-FILTER-PEND', false);
        $pending->assertDontSee('BK-FILTER-PROG', false);
        $pending->assertDontSee('BK-FILTER-DONE', false);

        // 3. Query ?status=in_progress (Berlangsung) includes picked_up / in_progress / delivering
        $ongoing = $this->actingAs($user)->get(route('account.orders', ['tab' => 'bookings', 'status' => 'in_progress']));
        $ongoing->assertOk();
        $ongoing->assertSee('BK-FILTER-PROG', false);
        $ongoing->assertDontSee('BK-FILTER-PEND', false);
        $ongoing->assertDontSee('BK-FILTER-DONE', false);

        // 4. Empty filtered tab renders contextual empty state & preserves sidebar badge count (3)
        $cancelled = $this->actingAs($user)->get(route('account.orders', ['tab' => 'bookings', 'status' => 'cancelled']));
        $cancelled->assertOk();
        $cancelled->assertSee('Tidak Ada Reservasi pada Status Ini', false);
        $cancelled->assertSee('>3</span>', false);
    }

    public function test_contextual_order_actions_and_confirm_received_security(): void
    {
        $owner = User::factory()->create(['role' => 'pelanggan']);
        $otherUser = User::factory()->create(['role' => 'pelanggan']);

        $category = Category::create(['name' => 'Aksesoris UX', 'slug' => 'aksesoris-ux']);
        $product = Product::create([
            'category_id' => $category->id,
            'name' => 'Sisir Anabul Premium UX',
            'slug' => 'sisir-anabul-premium-ux',
            'description' => 'Sisir halus anti rontok',
            'price' => 45000,
            'stock' => 15,
            'is_active' => true,
        ]);

        $pendingOrder = Order::create([
            'order_code' => 'ORD-CTX-PEND',
            'user_id' => $owner->id,
            'customer_name' => $owner->name,
            'customer_phone' => '081200001111',
            'delivery_method' => 'delivery',
            'shipping_address' => 'Purwokerto',
            'shipping_cost' => 15000,
            'total_amount' => 60000,
            'payment_method' => 'qris',
            'payment_status' => 'unpaid',
            'status' => 'pending',
        ]);

        $shippingOrder = Order::create([
            'order_code' => 'ORD-CTX-SHIP',
            'user_id' => $owner->id,
            'customer_name' => $owner->name,
            'customer_phone' => '081200001111',
            'delivery_method' => 'delivery',
            'shipping_address' => 'Purwokerto',
            'shipping_cost' => 15000,
            'total_amount' => 60000,
            'payment_method' => 'cod',
            'payment_status' => 'unpaid',
            'status' => 'shipping',
        ]);

        $completedOrder = Order::create([
            'order_code' => 'ORD-CTX-DONE',
            'user_id' => $owner->id,
            'customer_name' => $owner->name,
            'customer_phone' => '081200001111',
            'delivery_method' => 'pickup',
            'shipping_cost' => 0,
            'total_amount' => 45000,
            'payment_method' => 'cod',
            'payment_status' => 'paid',
            'status' => 'completed',
        ]);

        OrderItem::create([
            'order_id' => $completedOrder->id,
            'product_id' => $product->id,
            'quantity' => 1,
            'unit_price' => 45000,
            'subtotal' => 45000,
        ]);

        $page = $this->actingAs($owner)->get(route('account.orders', ['tab' => 'orders']));
        $page->assertOk();
        $page->assertSee('Bayar / Unggah Bukti', false);
        $page->assertSee('Pesanan Diterima', false);
        $page->assertSee('Beli Lagi', false);
        $page->assertSee(route('catalog.show', $product->slug), false);
        $page->assertSee(route('account.orders.confirm-received', $shippingOrder->order_code), false);

        // Unauthorized user cannot confirm receipt (403)
        $this->actingAs($otherUser)
            ->patch(route('account.orders.confirm-received', $shippingOrder->order_code))
            ->assertForbidden();

        // Owner cannot confirm non-shipping order
        $this->actingAs($owner)
            ->patch(route('account.orders.confirm-received', $pendingOrder->order_code))
            ->assertRedirect(route('account.orders', ['tab' => 'orders']))
            ->assertSessionHas('error');
        $this->assertEquals('pending', $pendingOrder->fresh()->status);

        // Owner can confirm shipping order -> becomes completed (and COD becomes paid)
        $this->actingAs($owner)
            ->patch(route('account.orders.confirm-received', $shippingOrder->order_code))
            ->assertRedirect(route('account.orders', ['tab' => 'orders']))
            ->assertSessionHas('status');

        $shippingOrder->refresh();
        $this->assertEquals('completed', $shippingOrder->status);
        $this->assertEquals('paid', $shippingOrder->payment_status);
    }

    public function test_profile_readonly_username_and_security_password_update(): void
    {
        $user = User::factory()->create([
            'role' => 'pelanggan',
            'username' => 'pelanggan_tetap',
            'password' => Hash::make('OldPassword123'),
        ]);

        // 1. Profile tab displays readonly styling on username and sidebar link to security tab
        $profilePage = $this->actingAs($user)->get(route('account.orders', ['tab' => 'profile']));
        $profilePage->assertOk();
        $profilePage->assertSee('bg-slate-100 text-slate-500 border-slate-200 cursor-not-allowed', false);
        $profilePage->assertSee('Username bersifat permanen dan tidak dapat diubah.', false);
        $profilePage->assertSee('readonly', false);
        $profilePage->assertSee('text-slate-800 placeholder:text-slate-400', false);
        $profilePage->assertSee('Keamanan / Ubah Password', false);
        $profilePage->assertSee(route('account.orders', ['tab' => 'security']), false);

        // 2. Security tab renders password change form
        $securityPage = $this->actingAs($user)->get(route('account.orders', ['tab' => 'security']));
        $securityPage->assertOk();
        $securityPage->assertSee('Password Saat Ini', false);
        $securityPage->assertSee('Password Baru', false);
        $securityPage->assertSee('Konfirmasi Password Baru', false);
        $securityPage->assertSee('Simpan Password Baru', false);

        // 3. Reject wrong current password and short password with Indonesian messages
        $wrongCurrent = $this->actingAs($user)
            ->from(route('account.orders', ['tab' => 'security']))
            ->put(route('account.password.update'), [
                'current_password' => 'SalahBanget',
                'password' => 'pendek',
                'password_confirmation' => 'berbeda',
            ]);
        $wrongCurrent->assertRedirect(route('account.orders', ['tab' => 'security']));
        $wrongCurrent->assertSessionHasErrors(['current_password', 'password']);

        // 4. Valid password update hashes new password and saves cleanly
        $success = $this->actingAs($user)
            ->from(route('account.orders', ['tab' => 'security']))
            ->put(route('account.password.update'), [
                'current_password' => 'OldPassword123',
                'password' => 'NewPassword123',
                'password_confirmation' => 'NewPassword123',
            ]);
        $success->assertRedirect(route('account.orders', ['tab' => 'security']));
        $success->assertSessionHas('status', 'Password akun Anda berhasil diperbarui!');

        $this->assertTrue(Hash::check('NewPassword123', $user->fresh()->password));
    }

    public function test_order_cost_breakdown_multi_item_cap_and_booking_payment_badges_and_weight_format(): void
    {
        $user = User::factory()->create(['role' => 'pelanggan']);
        $category = Category::create(['name' => 'Transparansi Uji', 'slug' => 'transparansi-uji']);

        $products = [];
        for ($i = 1; $i <= 4; $i++) {
            $products[] = Product::create([
                'category_id' => $category->id,
                'name' => "Produk Multi Uji {$i}",
                'slug' => "produk-multi-uji-{$i}",
                'description' => 'Produk uji multi item',
                'price' => 30000,
                'stock' => 10,
                'is_active' => true,
            ]);
        }

        // Order with shipping_cost + unique_code + 4 items
        $deliveryOrder = Order::create([
            'order_code' => 'ORD-TRN-DEL',
            'user_id' => $user->id,
            'customer_name' => $user->name,
            'customer_phone' => '081300001111',
            'delivery_method' => 'delivery',
            'shipping_address' => 'Purwokerto',
            'shipping_cost' => 15000,
            'total_amount' => 151000,
            'unique_code' => 734,
            'final_amount' => 151734,
            'payment_method' => 'qris',
            'payment_status' => 'unpaid',
            'status' => 'pending',
        ]);

        foreach ($products as $prod) {
            OrderItem::create([
                'order_id' => $deliveryOrder->id,
                'product_id' => $prod->id,
                'quantity' => 1,
                'unit_price' => 30000,
                'subtotal' => 30000,
            ]);
        }

        // Pickup order with 0 shipping_cost
        $pickupOrder = Order::create([
            'order_code' => 'ORD-TRN-PCK',
            'user_id' => $user->id,
            'customer_name' => $user->name,
            'customer_phone' => '081300001111',
            'delivery_method' => 'pickup',
            'shipping_cost' => 0,
            'total_amount' => 30000,
            'unique_code' => 0,
            'final_amount' => 30000,
            'payment_method' => 'cod',
            'payment_status' => 'paid',
            'status' => 'completed',
        ]);
        OrderItem::create([
            'order_id' => $pickupOrder->id,
            'product_id' => $products[0]->id,
            'quantity' => 1,
            'unit_price' => 30000,
            'subtotal' => 30000,
        ]);

        $ordersPage = $this->actingAs($user)->get(route('account.orders', ['tab' => 'orders']));
        $ordersPage->assertOk();
        $ordersPage->assertSee('Termasuk ongkir Rp 15.000 &amp; kode unik Rp 734', false);
        $ordersPage->assertSee('Gratis Ongkir (Ambil di Toko)', false);
        $ordersPage->assertSee('+2 produk lainnya', false);

        // Bookings covering all 3 payment statuses and clean pet weights (5.00 -> 5 kg, 4.50 -> 4,5 kg)
        $package = ServicePackage::first() ?? ServicePackage::create([
            'name' => 'Grooming Transparansi',
            'slug' => 'grooming-transparansi',
            'service_type' => 'grooming',
            'price' => 80000,
            'is_active' => true,
        ]);

        Booking::create([
            'booking_code' => 'BK-PAY-PAID',
            'user_id' => $user->id,
            'service_package_id' => $package->id,
            'customer_name' => $user->name,
            'customer_phone' => '081300001111',
            'pet_name' => 'MochiBulat',
            'pet_type' => 'kucing',
            'pet_weight' => 5.00,
            'booking_date' => now()->toDateString(),
            'session_time' => 'pagi',
            'total_price' => 80000,
            'payment_method' => 'qris',
            'payment_status' => 'paid',
            'status' => 'confirmed',
        ]);

        Booking::create([
            'booking_code' => 'BK-PAY-VERIF',
            'user_id' => $user->id,
            'service_package_id' => $package->id,
            'customer_name' => $user->name,
            'customer_phone' => '081300001111',
            'pet_name' => 'OyenKoma',
            'pet_type' => 'kucing',
            'pet_weight' => 4.50,
            'booking_date' => now()->toDateString(),
            'session_time' => 'siang',
            'total_price' => 80000,
            'payment_method' => 'transfer',
            'payment_status' => 'pending_verification',
            'status' => 'picked_up',
        ]);

        Booking::create([
            'booking_code' => 'BK-PAY-UNPAID',
            'user_id' => $user->id,
            'service_package_id' => $package->id,
            'customer_name' => $user->name,
            'customer_phone' => '081300001111',
            'pet_name' => 'BobaKasir',
            'pet_type' => 'anjing',
            'pet_weight' => 6.25,
            'booking_date' => now()->toDateString(),
            'session_time' => 'sore',
            'total_price' => 80000,
            'payment_method' => 'pay_on_site',
            'payment_status' => 'unpaid',
            'status' => 'pending',
        ]);

        $bookingsPage = $this->actingAs($user)->get(route('account.orders', ['tab' => 'bookings']));
        $bookingsPage->assertOk();
        $bookingsPage->assertSee('Informasi Anabul', false);
        $bookingsPage->assertDontSee('Anabul &amp; Pemilik', false);
        $bookingsPage->assertSee('kucing • 5 kg', false);
        $bookingsPage->assertSee('kucing • 4,5 kg', false);
        $bookingsPage->assertSee('anjing • 6,25 kg', false);
        $bookingsPage->assertDontSee('5.00 kg', false);
        $bookingsPage->assertDontSee('4.50 kg', false);

        $bookingsPage->assertSee('bg-emerald-50 text-emerald-700 border border-emerald-200', false);
        $bookingsPage->assertSee('✓ Lunas', false);
        $bookingsPage->assertSee('bg-sky-50 text-sky-700 border border-sky-200', false);
        $bookingsPage->assertSee('Menunggu Verifikasi', false);
        $bookingsPage->assertSee('bg-amber-50 text-amber-700 border border-amber-200', false);
        $bookingsPage->assertSee('Belum Lunas', false);
    }

    public function test_portal_localization_wib_timezone_stepper_and_unified_hubungi_cs_links(): void
    {
        $this->assertSame('Asia/Jakarta', config('app.timezone'));
        $this->assertSame('id', config('app.locale'));
        $this->assertSame('id', Carbon::getLocale());

        $user = User::factory()->create([
            'role' => 'pelanggan',
            'name' => 'Risa Ananda',
        ]);
        $category = Category::create(['name' => 'Lokal Uji', 'slug' => 'lokal-uji']);
        $product = Product::create([
            'category_id' => $category->id,
            'name' => 'Pakan Lokal Uji',
            'slug' => 'pakan-lokal-uji',
            'description' => 'Produk uji lokalisasi',
            'price' => 50000,
            'stock' => 10,
            'is_active' => true,
        ]);

        $order = Order::create([
            'order_code' => 'ORD-LOC-001',
            'user_id' => $user->id,
            'customer_name' => $user->name,
            'customer_phone' => '081300002222',
            'delivery_method' => 'pickup',
            'shipping_cost' => 0,
            'total_amount' => 50000,
            'unique_code' => 0,
            'final_amount' => 50000,
            'payment_method' => 'qris',
            'payment_status' => 'unpaid',
            'status' => 'pending',
        ]);
        $order->created_at = Carbon::create(2026, 11, 5, 11, 20, 0, 'Asia/Jakarta');
        $order->save();

        OrderItem::create([
            'order_id' => $order->id,
            'product_id' => $product->id,
            'quantity' => 1,
            'unit_price' => 50000,
            'subtotal' => 50000,
        ]);

        $package = ServicePackage::first() ?? ServicePackage::create([
            'name' => 'Grooming Lokal Uji',
            'slug' => 'grooming-lokal-uji',
            'service_type' => 'grooming',
            'price' => 80000,
            'is_active' => true,
        ]);

        $booking = Booking::create([
            'booking_code' => 'BK-LOC-001',
            'user_id' => $user->id,
            'service_package_id' => $package->id,
            'customer_name' => $user->name,
            'customer_phone' => '081300002222',
            'pet_name' => 'MiloLokal',
            'pet_type' => 'kucing',
            'pet_weight' => 4,
            'booking_date' => '2026-11-05',
            'session_time' => '09:00',
            'total_price' => 80000,
            'payment_method' => 'pay_on_site',
            'payment_status' => 'unpaid',
            'status' => 'pending',
        ]);
        $booking->created_at = Carbon::create(2026, 11, 5, 11, 33, 0, 'Asia/Jakarta');
        $booking->save();

        $waNumber = config('store.whatsapp_number');
        $sidebarText = rawurlencode("Halo Admin MEOW Petshop & Care, saya {$user->name} ingin bertanya mengenai akun/pesanan saya.");
        $orderText = rawurlencode("Halo Admin MEOW Petshop & Care, saya ingin menanyakan pesanan produk saya dengan kode {$order->order_code}.");
        $bookingText = rawurlencode("Halo Admin MEOW Petshop & Care, saya ingin menanyakan reservasi layanan saya dengan kode {$booking->booking_code}.");

        $ordersPage = $this->actingAs($user)->get(route('account.orders', ['tab' => 'orders']));
        $ordersPage->assertOk();
        $ordersPage->assertSee('05 Nov 2026, 11:20 WIB', false);
        $ordersPage->assertSee("https://wa.me/{$waNumber}?text={$sidebarText}", false);
        $ordersPage->assertSee("https://wa.me/{$waNumber}?text={$orderText}", false);
        $ordersPage->assertSee('Hubungi CS', false);
        $ordersPage->assertDontSee('Tanya CS', false);

        $bookingsPage = $this->actingAs($user)->get(route('account.orders', ['tab' => 'bookings']));
        $bookingsPage->assertOk();
        $bookingsPage->assertSee('Kamis, 05 November 2026', false);
        $bookingsPage->assertDontSee('Thursday, 05 November 2026', false);
        $bookingsPage->assertSee('Didaftarkan pada: 05 Nov 2026, 11:33 WIB', false);
        $bookingsPage->assertSee('Menunggu', false);
        $bookingsPage->assertDontSee('>Pending<', false);
        $bookingsPage->assertSee("https://wa.me/{$waNumber}?text={$bookingText}", false);
        $bookingsPage->assertDontSee('Chat Admin', false);

        $invoicePage = $this->actingAs($user)->get(route('account.orders.show', $order));
        $invoicePage->assertOk();
        $invoicePage->assertSee('05 Nov 2026, 11:20 WIB', false);
        $invoicePage->assertSee("https://wa.me/{$waNumber}?text={$orderText}", false);
        $invoicePage->assertSee('Hubungi CS', false);
    }
}
