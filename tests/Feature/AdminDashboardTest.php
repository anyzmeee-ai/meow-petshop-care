<?php

namespace Tests\Feature;

use App\Models\Booking;
use App\Models\Category;
use App\Models\HotelRoom;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Product;
use App\Models\ServicePackage;
use App\Models\User;
use Carbon\Carbon;
use Tests\TestCase;

class AdminDashboardTest extends TestCase
{
    protected User $adminUser;

    protected function setUp(): void
    {
        parent::setUp();
        $this->adminUser = User::where('role', 'admin')->first() ?? User::factory()->create(['role' => 'admin']);
    }

    public function test_admin_dashboard_can_be_rendered(): void
    {
        $response = $this->actingAs($this->adminUser)->get(route('admin.dashboard'));

        $response->assertStatus(200);
        $response->assertSee('Dashboard Utama', false);
        $response->assertSee('Dashboard', false);
        $response->assertSee('Okupansi Hotel Ber-AC', false);
        $response->assertDontSee('Antrean Booking Layanan Terkini', false);
        $response->assertDontSee('Transaksi Produk Terbaru', false);
    }

    public function test_admin_subpages_can_be_rendered(): void
    {
        $routes = [
            'admin.orders.index',
            'admin.bookings.index',
            'admin.products.index',
            'admin.services.index',
            'admin.reports.index',
            'admin.blogs.index',
        ];

        foreach ($routes as $routeName) {
            $response = $this->actingAs($this->adminUser)->get(route($routeName));
            $response->assertStatus(200);
        }
    }

    public function test_customer_cannot_access_admin_dashboard(): void
    {
        $customer = User::where('role', 'pelanggan')->first() ?? User::factory()->create(['role' => 'pelanggan']);

        $response = $this->actingAs($customer)->get(route('admin.dashboard'));

        $response->assertRedirect(route('home'));
        $response->assertSessionHas('error');
    }

    public function test_customer_cannot_access_superadmin_route(): void
    {
        $customer = User::where('role', 'pelanggan')->first() ?? User::factory()->create(['role' => 'pelanggan']);

        $response = $this->actingAs($customer)->get('/superadmin');

        $response->assertRedirect(route('home'));
        $response->assertSessionHas('error');
    }

    public function test_guest_cannot_access_admin_or_superadmin(): void
    {
        $responseAdmin = $this->get(route('admin.dashboard'));
        $responseAdmin->assertRedirect(route('login'));

        $responseSuperadmin = $this->get('/superadmin');
        $responseSuperadmin->assertRedirect(route('login'));
    }

    public function test_admin_layout_sticky_footer_dashboard_room_grid_and_transaction_tables_ui(): void
    {
        // 1. Dashboard: sticky footer layout & Okupansi Hotel Ber-AC grid
        $dashboard = $this->actingAs($this->adminUser)->get(route('admin.dashboard'));
        $dashboard->assertOk();
        $dashboard->assertSee('min-h-screen flex flex-col', false);
        $dashboard->assertSee('<footer class="mt-auto pt-8 shrink-0 print:hidden">', false);
        $dashboard->assertSee('grid grid-cols-2 sm:grid-cols-3 gap-2.5 pt-1', false);
        $dashboard->assertSee('p-2.5 rounded-xl bg-stone-50', false);
        $dashboard->assertSee('whitespace-nowrap">V-01</span>', false);
        $dashboard->assertSee('whitespace-nowrap">STD-05</span>', false);

        // 2. Transaksi Produk: nowrap cells, delivery badges, WhatsApp SVG & normalized link
        $customer = User::factory()->create(['role' => 'pelanggan']);
        $category = Category::first() ?? Category::create(['name' => 'Kategori UI Admin', 'slug' => 'kategori-ui-admin']);
        $product = Product::first() ?? Product::create([
            'category_id' => $category->id,
            'name' => 'Produk UI Admin',
            'slug' => 'produk-ui-admin',
            'description' => 'Produk uji tampilan tabel admin',
            'price' => 75000,
            'stock' => 10,
            'is_active' => true,
        ]);

        $deliveryOrder = Order::create([
            'order_code' => 'ORD-UI-001',
            'user_id' => $customer->id,
            'customer_name' => 'Siti Aminah',
            'customer_phone' => '0812-3456-7890',
            'delivery_method' => 'delivery',
            'shipping_address' => 'Purwokerto Timur',
            'shipping_cost' => 15000,
            'total_amount' => 90000,
            'unique_code' => 123,
            'final_amount' => 90123,
            'payment_method' => 'qris',
            'payment_status' => 'pending_verification',
            'status' => 'pending',
        ]);
        OrderItem::create([
            'order_id' => $deliveryOrder->id,
            'product_id' => $product->id,
            'quantity' => 1,
            'unit_price' => 75000,
            'subtotal' => 75000,
        ]);

        $pickupOrder = Order::create([
            'order_code' => 'ORD-UI-002',
            'user_id' => $customer->id,
            'customer_name' => 'Budi Santoso',
            'customer_phone' => '081398765432',
            'delivery_method' => 'pickup',
            'shipping_cost' => 0,
            'total_amount' => 75000,
            'unique_code' => 0,
            'final_amount' => 75000,
            'payment_method' => 'cod',
            'payment_status' => 'paid',
            'status' => 'completed',
        ]);
        OrderItem::create([
            'order_id' => $pickupOrder->id,
            'product_id' => $product->id,
            'quantity' => 1,
            'unit_price' => 75000,
            'subtotal' => 75000,
        ]);

        $ordersPage = $this->actingAs($this->adminUser)->get(route('admin.orders.index'));
        $ordersPage->assertOk();
        $ordersPage->assertSee('overflow-x-auto', false);
        $ordersPage->assertSee('whitespace-nowrap">#ORD-UI-001</span>', false);
        $ordersPage->assertSee('https://wa.me/6281234567890?text=', false);
        $ordersPage->assertSee('rel="noopener noreferrer"', false);
        $ordersPage->assertSee('w-3.5 h-3.5 fill-current text-emerald-600 shrink-0', false);
        $ordersPage->assertSee('Kurir Antar', false);
        $ordersPage->assertSee('Ambil di Toko', false);
        $ordersPage->assertSee('Detail & Status', false);

        // 3. Transaksi Layanan: vertical owner/pet stack, clean weight, min-w-[160px], WhatsApp SVG & normalized link
        $package = ServicePackage::first() ?? ServicePackage::create([
            'name' => 'Grooming Jamur & Kutu Lengkap',
            'slug' => 'grooming-jamur-kutu-lengkap',
            'service_type' => 'grooming',
            'price' => 110000,
            'is_active' => true,
        ]);

        Booking::create([
            'booking_code' => 'BK-UI-001',
            'user_id' => $customer->id,
            'service_package_id' => $package->id,
            'customer_name' => 'Rina Melati',
            'customer_phone' => '0856-7890-1234',
            'pet_name' => 'Mochi',
            'pet_type' => 'kucing',
            'pet_weight' => 5.00,
            'booking_date' => '2026-12-20',
            'session_time' => '09:00',
            'service_method' => 'pickup_delivery',
            'total_price' => 110000,
            'payment_method' => 'qris',
            'payment_status' => 'paid',
            'status' => 'confirmed',
        ]);

        Booking::create([
            'booking_code' => 'BK-UI-002',
            'user_id' => $customer->id,
            'service_package_id' => $package->id,
            'customer_name' => 'Dina Kartika',
            'customer_phone' => '087711223344',
            'pet_name' => 'Oyen',
            'pet_type' => 'kucing',
            'pet_weight' => 4.50,
            'booking_date' => '2026-12-21',
            'session_time' => '11:00',
            'service_method' => 'walk_in',
            'total_price' => 110000,
            'payment_method' => 'pay_on_site',
            'payment_status' => 'unpaid',
            'status' => 'pending',
        ]);

        $bookingsPage = $this->actingAs($this->adminUser)->get(route('admin.bookings.index'));
        $bookingsPage->assertOk();
        $bookingsPage->assertSee('overflow-x-auto', false);
        $bookingsPage->assertSee('min-w-[130px]', false);
        $bookingsPage->assertSee('whitespace-nowrap">#BK-UI-001</span>', false);
        $bookingsPage->assertSee('font-semibold text-slate-800', false);
        $bookingsPage->assertSee('<span class="font-semibold text-stone-700">Mochi</span><span> • Kucing, 5 kg</span>', false);
        $bookingsPage->assertSee('<span class="font-semibold text-stone-700">Oyen</span><span> • Kucing, 4,5 kg</span>', false);
        $bookingsPage->assertDontSee('5.00 kg', false);
        $bookingsPage->assertDontSee('4.50 kg', false);
        $bookingsPage->assertSee('https://wa.me/6285678901234?text=', false);
        $bookingsPage->assertSee('w-3.5 h-3.5 fill-current text-emerald-600 shrink-0', false);
        $bookingsPage->assertSee('Antar-Jemput', false);
        $bookingsPage->assertSee('Kelola Status', false);
    }

    public function test_admin_dashboard_chart_recent_activities_booking_date_filters_maps_and_order_item_details(): void
    {
        OrderItem::query()->delete();
        Order::query()->delete();
        Booking::query()->delete();

        $customer = User::factory()->create(['role' => 'pelanggan']);
        $category = Category::first() ?? Category::create(['name' => 'Kategori UX Admin', 'slug' => 'kategori-ux-admin']);

        $prod1 = Product::create([
            'category_id' => $category->id,
            'name' => 'Advocate Cat Spot-On Obat Kutu',
            'slug' => 'advocate-cat-spot-on-ux-test',
            'description' => 'Produk medis kucing',
            'price' => 125000,
            'stock' => 15,
            'is_active' => true,
        ]);
        $prod2 = Product::create([
            'category_id' => $category->id,
            'name' => 'Royal Canin Hair & Skin 400g',
            'slug' => 'royal-canin-hair-skin-ux-test',
            'description' => 'Pakan kucing',
            'price' => 85000,
            'stock' => 15,
            'is_active' => true,
        ]);
        $prod3 = Product::create([
            'category_id' => $category->id,
            'name' => 'Me-O Creamy Treats Salmon',
            'slug' => 'me-o-creamy-treats-ux-test',
            'description' => 'Snack kucing',
            'price' => 25000,
            'stock' => 20,
            'is_active' => true,
        ]);

        // Paid order today with 3 items (total 4 pcs) + shipping_maps_link
        $paidOrder = Order::create([
            'order_code' => 'ORD-UX-001',
            'user_id' => $customer->id,
            'customer_name' => 'Nadia Putri',
            'customer_phone' => '081211112222',
            'delivery_method' => 'delivery',
            'shipping_address' => 'Jl. Jatiwinangun Purwokerto',
            'shipping_maps_link' => 'https://www.google.com/maps?q=-7.4250,109.2400',
            'shipping_cost' => 15000,
            'total_amount' => 125000,
            'unique_code' => 0,
            'final_amount' => 125000,
            'payment_method' => 'qris',
            'payment_status' => 'paid',
            'status' => 'completed',
        ]);
        OrderItem::create(['order_id' => $paidOrder->id, 'product_id' => $prod1->id, 'quantity' => 1, 'unit_price' => 125000, 'subtotal' => 125000]);
        OrderItem::create(['order_id' => $paidOrder->id, 'product_id' => $prod2->id, 'quantity' => 2, 'unit_price' => 85000, 'subtotal' => 170000]);
        OrderItem::create(['order_id' => $paidOrder->id, 'product_id' => $prod3->id, 'quantity' => 1, 'unit_price' => 25000, 'subtotal' => 25000]);

        // Cancelled order today should be excluded from 7-day paid revenue
        Order::create([
            'order_code' => 'ORD-UX-CANCEL',
            'user_id' => $customer->id,
            'customer_name' => 'Batal Uji',
            'customer_phone' => '081200009999',
            'delivery_method' => 'pickup',
            'shipping_cost' => 0,
            'total_amount' => 500000,
            'unique_code' => 0,
            'final_amount' => 500000,
            'payment_method' => 'cod',
            'payment_status' => 'paid',
            'status' => 'cancelled',
        ]);

        $package = ServicePackage::first() ?? ServicePackage::create([
            'name' => 'Grooming Sehat UX',
            'slug' => 'grooming-sehat-ux',
            'service_type' => 'grooming',
            'price' => 85000,
            'is_active' => true,
        ]);

        // Paid booking created 2 days ago, scheduled today with pickup_maps_link
        $todayBooking = Booking::create([
            'booking_code' => 'BK-UX-TODAY',
            'user_id' => $customer->id,
            'service_package_id' => $package->id,
            'customer_name' => 'Raka Pratama',
            'customer_phone' => '085611112222',
            'pet_name' => 'Bubu',
            'pet_type' => 'kucing',
            'pet_weight' => 4.2,
            'booking_date' => Carbon::today()->toDateString(),
            'session_time' => '09:00',
            'service_method' => 'pickup_delivery',
            'pickup_address' => 'Purwokerto Barat',
            'pickup_maps_link' => 'https://www.google.com/maps?q=-7.4243,109.2391',
            'total_price' => 85000,
            'payment_method' => 'qris',
            'payment_status' => 'paid',
            'status' => 'confirmed',
        ]);
        $todayBooking->created_at = Carbon::now()->subDays(2);
        $todayBooking->save();

        // Booking scheduled tomorrow
        Booking::create([
            'booking_code' => 'BK-UX-TOMORROW',
            'user_id' => $customer->id,
            'service_package_id' => $package->id,
            'customer_name' => 'Larasati',
            'customer_phone' => '085633334444',
            'pet_name' => 'Ciko',
            'pet_type' => 'kucing',
            'pet_weight' => 3.5,
            'booking_date' => Carbon::tomorrow()->toDateString(),
            'session_time' => '13:00',
            'service_method' => 'walk_in',
            'total_price' => 85000,
            'payment_method' => 'pay_on_site',
            'payment_status' => 'unpaid',
            'status' => 'pending',
        ]);

        // Booking scheduled 14 days from now
        $farDate = Carbon::today()->addDays(14)->toDateString();
        Booking::create([
            'booking_code' => 'BK-UX-FAR',
            'user_id' => $customer->id,
            'service_package_id' => $package->id,
            'customer_name' => 'Fajar Nugroho',
            'customer_phone' => '085655556666',
            'pet_name' => 'Kiki',
            'pet_type' => 'anjing',
            'pet_weight' => 7.0,
            'booking_date' => $farDate,
            'session_time' => '15:00',
            'service_method' => 'walk_in',
            'total_price' => 85000,
            'payment_method' => 'pay_on_site',
            'payment_status' => 'unpaid',
            'status' => 'pending',
        ]);

        // 1. Verify Dashboard 7-day chart & recent activities
        $dashboard = $this->actingAs($this->adminUser)->get(route('admin.dashboard'));
        $dashboard->assertOk();
        $dashboard->assertSee('Grafik Pendapatan 7 Hari Terakhir', false);
        $dashboard->assertSee('Aktivitas Terbaru', false);
        $dashboard->assertSee('Rp 210.000', false);
        $dashboard->assertSee('#ORD-UX-001', false);
        $dashboard->assertSee('Nadia Putri', false);
        $dashboard->assertSee(route('admin.orders.index', ['search' => 'ORD-UX-001']), false);
        $dashboard->assertSee(route('admin.bookings.index', ['search' => 'BK-UX-TOMORROW']), false);

        // 2. Verify Transaksi Produk RINCIAN ITEM & Maps ↗
        $ordersPage = $this->actingAs($this->adminUser)->get(route('admin.orders.index'));
        $ordersPage->assertOk();
        $ordersPage->assertSee('line-clamp-1 max-w-[140px] xl:max-w-[190px]">Advocate Cat Spot-On Obat Kutu</span>', false);
        $ordersPage->assertSee('(x1)', false);
        $ordersPage->assertSee('+2 produk lainnya (total 4 pcs)', false);
        $ordersPage->assertSee('https://www.google.com/maps?q=-7.4250,109.2400', false);
        $ordersPage->assertSee('Maps ↗', false);

        // 3. Verify Transaksi Layanan date picker & Maps ↗ (Filter Jadwal quick bar removed)
        $allBookingsPage = $this->actingAs($this->adminUser)->get(route('admin.bookings.index'));
        $allBookingsPage->assertOk();
        $allBookingsPage->assertDontSee('Filter Jadwal:', false);
        $allBookingsPage->assertDontSee('Semua Jadwal', false);
        $allBookingsPage->assertSee('Pilih tanggal / rentang', false);
        $allBookingsPage->assertSee('Hari Ini', false);
        $allBookingsPage->assertSee('name="booking_date"', false);
        $allBookingsPage->assertSee('https://www.google.com/maps?q=-7.4243,109.2391', false);
        $allBookingsPage->assertSee('Maps ↗', false);

        $todayPage = $this->actingAs($this->adminUser)->get(route('admin.bookings.index', ['date_preset' => 'today']));
        $todayPage->assertOk();
        $todayPage->assertSee('#BK-UX-TODAY', false);
        $todayPage->assertDontSee('#BK-UX-TOMORROW', false);
        $todayPage->assertDontSee('#BK-UX-FAR', false);

        $tomorrowPage = $this->actingAs($this->adminUser)->get(route('admin.bookings.index', ['date_preset' => 'tomorrow']));
        $tomorrowPage->assertOk();
        $tomorrowPage->assertSee('#BK-UX-TOMORROW', false);
        $tomorrowPage->assertDontSee('#BK-UX-TODAY', false);
        $tomorrowPage->assertDontSee('#BK-UX-FAR', false);

        $specificDatePage = $this->actingAs($this->adminUser)->get(route('admin.bookings.index', [
            'booking_date' => $farDate,
            'status' => 'pending',
        ]));
        $specificDatePage->assertOk();
        $specificDatePage->assertSee('#BK-UX-FAR', false);
        $specificDatePage->assertDontSee('#BK-UX-TODAY', false);
        $specificDatePage->assertSee('name="booking_date" value="'.$farDate.'"', false);

        // Malformed booking_date should degrade safely with 200 OK
        $invalidDatePage = $this->actingAs($this->adminUser)->get(route('admin.bookings.index', ['booking_date' => 'not-a-date']));
        $invalidDatePage->assertOk();
    }

    public function test_admin_business_logic_dynamic_dashboard_metrics_booking_kpis_payment_badges_and_synced_statuses(): void
    {
        OrderItem::query()->delete();
        Order::query()->delete();
        Booking::query()->delete();

        // 0. Guard against division-by-zero when hotel_rooms table and config are empty
        $defaultRooms = config('store.hotel_rooms');
        $savedDbRooms = HotelRoom::all()->map(static fn ($room): array => $room->only(['code', 'label', 'tier', 'status', 'notes']))->all();
        HotelRoom::query()->delete();
        config(['store.hotel_rooms' => []]);
        $zeroCapDashboard = $this->actingAs($this->adminUser)->get(route('admin.dashboard'));
        $zeroCapDashboard->assertOk();
        $zeroCapDashboard->assertSee('0 / 0 Kandang', false);
        $zeroCapDashboard->assertSee('0% Terisi', false);
        config(['store.hotel_rooms' => $defaultRooms]);
        foreach ($savedDbRooms as $roomData) {
            HotelRoom::create($roomData);
        }

        // 1. Empty state: 0 occupancy, 0 vet patients, lead vet drh. Ratih Pangestika (RP), no hardcoded dummy values
        $emptyDashboard = $this->actingAs($this->adminUser)->get(route('admin.dashboard'));
        $emptyDashboard->assertOk();
        $emptyDashboard->assertSee('drh. Ratih Pangestika', false);
        $emptyDashboard->assertSee('RP', false);
        $emptyDashboard->assertSee('0 Pasien Terjadwal Hari Ini', false);
        $emptyDashboard->assertSee('0 / 10 Kandang', false);
        $emptyDashboard->assertSee('0% Terisi', false);
        $emptyDashboard->assertSee('10 Kandang Kosong', false);
        $emptyDashboard->assertSee('Dari transaksi produk &amp; layanan lunas', false);
        $emptyDashboard->assertDontSee('drh. Maya Sartika', false);
        $emptyDashboard->assertDontSee('7 / 10 Kamar', false);
        $emptyDashboard->assertDontSee('5 Pasien Terjadwal Hari Ini', false);

        // 2. Seed realistic operational data
        $customer = User::factory()->create(['role' => 'pelanggan']);
        $today = Carbon::today();

        // Paid order still in 'processing' status (Rp 151.734) -> counts in Dashboard Total Pendapatan, NOT in Orders Omzet Selesai
        Order::create([
            'order_code' => 'ORD-BIZ-001',
            'user_id' => $customer->id,
            'customer_name' => $customer->name,
            'customer_phone' => '081299990001',
            'delivery_method' => 'delivery',
            'shipping_address' => 'Purwokerto',
            'shipping_cost' => 15000,
            'total_amount' => 151000,
            'unique_code' => 734,
            'final_amount' => 151734,
            'payment_method' => 'qris',
            'payment_status' => 'paid',
            'status' => 'processing',
        ]);

        $vipBoardingPkg = ServicePackage::where('slug', 'pet-hotel-kucing-vip-deluxe')->first() ?? ServicePackage::create([
            'name' => 'Pet Hotel Kucing VIP Deluxe Room',
            'slug' => 'pet-hotel-vip-biz-test',
            'service_type' => 'boarding',
            'price' => 100000,
            'is_active' => true,
        ]);

        $stdBoardingPkg = ServicePackage::where('slug', 'pet-hotel-kucing-standar-ac')->first() ?? ServicePackage::create([
            'name' => 'Pet Hotel Kucing Standar Room AC',
            'slug' => 'pet-hotel-std-biz-test',
            'service_type' => 'boarding',
            'price' => 50000,
            'is_active' => true,
        ]);

        $groomingPkg = ServicePackage::where('service_type', 'grooming')->first() ?? ServicePackage::create([
            'name' => 'Grooming Dasar Biz',
            'slug' => 'grooming-dasar-biz-test',
            'service_type' => 'grooming',
            'price' => 50000,
            'is_active' => true,
        ]);

        // Active VIP boarding today (confirmed, paid Rp 100.000) -> occupies 1 room
        Booking::create([
            'booking_code' => 'BK-BIZ-VIP',
            'user_id' => $customer->id,
            'service_package_id' => $vipBoardingPkg->id,
            'customer_name' => $customer->name,
            'customer_phone' => '081299990001',
            'pet_name' => 'LunaVIP',
            'pet_type' => 'kucing',
            'pet_weight' => 4.0,
            'booking_date' => $today->toDateString(),
            'check_out_date' => $today->copy()->addDays(2)->toDateString(),
            'duration_nights' => 2,
            'session_time' => 'pagi',
            'service_method' => 'walk_in',
            'total_price' => 100000,
            'final_amount' => 100000,
            'payment_method' => 'qris',
            'payment_status' => 'paid',
            'status' => 'confirmed',
        ]);

        // Active Standard boarding spanning yesterday -> tomorrow (picked_up, pay_on_site unpaid) -> occupies 2nd room
        Booking::create([
            'booking_code' => 'BK-BIZ-PICKED',
            'user_id' => $customer->id,
            'service_package_id' => $stdBoardingPkg->id,
            'customer_name' => $customer->name,
            'customer_phone' => '081299990001',
            'pet_name' => 'MochiJemput',
            'pet_type' => 'kucing',
            'pet_weight' => 5.0,
            'booking_date' => $today->copy()->subDay()->toDateString(),
            'check_out_date' => $today->copy()->addDay()->toDateString(),
            'duration_nights' => 2,
            'session_time' => 'siang',
            'service_method' => 'pickup_delivery',
            'total_price' => 100000,
            'final_amount' => 100000,
            'payment_method' => 'pay_on_site',
            'payment_status' => 'unpaid',
            'status' => 'picked_up',
        ]);

        // Active Vet patient today -> counts as 1 vet patient today
        Booking::create([
            'booking_code' => 'BK-BIZ-VET1',
            'user_id' => $customer->id,
            'service_package_id' => $groomingPkg->id,
            'customer_name' => $customer->name,
            'customer_phone' => '081299990001',
            'pet_name' => 'KikoKlinik',
            'pet_type' => 'kucing',
            'pet_weight' => 3.5,
            'special_notes' => 'Layanan Klinik: Konsultasi & Pemeriksaan Umum',
            'booking_date' => $today->toDateString(),
            'session_time' => 'sore',
            'service_method' => 'walk_in',
            'total_price' => 50000,
            'final_amount' => 50000,
            'payment_method' => 'transfer',
            'payment_status' => 'pending_verification',
            'status' => 'confirmed',
        ]);

        // Cancelled Vet patient today -> must NOT count in today vet patients
        Booking::create([
            'booking_code' => 'BK-BIZ-VETCANCEL',
            'user_id' => $customer->id,
            'service_package_id' => $groomingPkg->id,
            'customer_name' => $customer->name,
            'customer_phone' => '081299990001',
            'pet_name' => 'BatalKlinik',
            'pet_type' => 'kucing',
            'pet_weight' => 3.0,
            'special_notes' => 'Layanan Klinik: Vaksinasi Lengkap',
            'booking_date' => $today->toDateString(),
            'session_time' => 'pagi',
            'service_method' => 'walk_in',
            'total_price' => 125000,
            'final_amount' => 125000,
            'payment_method' => 'qris',
            'payment_status' => 'unpaid',
            'status' => 'cancelled',
        ]);

        // Pending booking + completed paid booking (Rp 50.000)
        Booking::create([
            'booking_code' => 'BK-BIZ-PEND',
            'user_id' => $customer->id,
            'service_package_id' => $groomingPkg->id,
            'customer_name' => $customer->name,
            'customer_phone' => '081299990001',
            'pet_name' => 'OyenTunggu',
            'pet_type' => 'kucing',
            'pet_weight' => 4.5,
            'booking_date' => $today->copy()->addDay()->toDateString(),
            'session_time' => 'pagi',
            'service_method' => 'walk_in',
            'total_price' => 50000,
            'final_amount' => 50000,
            'payment_method' => 'pay_on_site',
            'payment_status' => 'unpaid',
            'status' => 'pending',
        ]);

        Booking::create([
            'booking_code' => 'BK-BIZ-DONE',
            'user_id' => $customer->id,
            'service_package_id' => $groomingPkg->id,
            'customer_name' => $customer->name,
            'customer_phone' => '081299990001',
            'pet_name' => 'CikoSelesai',
            'pet_type' => 'kucing',
            'pet_weight' => 4.0,
            'booking_date' => $today->copy()->subDays(2)->toDateString(),
            'session_time' => 'pagi',
            'service_method' => 'walk_in',
            'total_price' => 50000,
            'final_amount' => 50000,
            'payment_method' => 'qris',
            'payment_status' => 'paid',
            'status' => 'completed',
        ]);

        // 3. Verify Dashboard live metrics (Total Pendapatan = 151.734 + 100.000 + 50.000 = 301.734, Hotel 2/10 = 20%, Vet = 1)
        $dashboard = $this->actingAs($this->adminUser)->get(route('admin.dashboard'));
        $dashboard->assertOk();
        $dashboard->assertSee('Rp 301.734', false);
        $dashboard->assertSee('2 / 10 Kandang', false);
        $dashboard->assertSee('20% Terisi', false);
        $dashboard->assertSee('8 Kandang Kosong', false);
        $dashboard->assertSee('1 Pasien Terjadwal Hari Ini', false);
        $dashboard->assertSee('title="VIP-01 (LunaVIP)"', false);
        $dashboard->assertSee('title="Standard-01 (MochiJemput)"', false);

        // 4. Verify Transaksi Produk Omzet Selesai stays scoped to completed orders with clear subtext
        $ordersPage = $this->actingAs($this->adminUser)->get(route('admin.orders.index'));
        $ordersPage->assertOk();
        $ordersPage->assertSee('0 pesanan tuntas (selesai)', false);

        // 5. Verify Transaksi Layanan KPIs (6 total = 1 pending + 3 aktif/diproses + 1 selesai + 1 dibatalkan),
        //    payment status badges without 'Bayar di Kasir' duplication, and synced status labels
        $bookingsPage = $this->actingAs($this->adminUser)->get(route('admin.bookings.index'));
        $bookingsPage->assertOk();
        $bookingsPage->assertSee('Aktif / Diproses', false);
        $bookingsPage->assertSee('1 dibatalkan', false);
        $bookingsPage->assertSee('Anabul Dijemput', false);
        $bookingsPage->assertDontSee('>Sedang Proses<', false);
        $bookingsPage->assertSee('Lunas', false);
        $bookingsPage->assertDontSee('✓ Lunas', false);
        $bookingsPage->assertSee('Belum Lunas', false);
        $bookingsPage->assertSee('Menunggu Verifikasi', false);
        $bookingsPage->assertDontSee('bg-stone-100 text-stone-700 border border-stone-200 whitespace-nowrap">'."\n".'                                            Bayar di Kasir', false);

        // 6. Verify Customer Portal displays the exact same 'Anabul Dijemput' label for BK-BIZ-PICKED
        $portalPage = $this->actingAs($customer)->get(route('account.orders', ['tab' => 'bookings']));
        $portalPage->assertOk();
        $portalPage->assertSee('BK-BIZ-PICKED', false);
        $portalPage->assertSee('Anabul Dijemput', false);
    }

    public function test_admin_dynamic_notifications_terminology_wib_timestamps_and_dark_mode_support(): void
    {
        OrderItem::query()->delete();
        Order::query()->delete();
        Booking::query()->delete();
        Product::query()->update(['stock' => 20]);

        // 1. Clean state: zero notifications -> no badge, empty message, Pengaturan label, FOUC-free dark mode script
        $cleanDashboard = $this->actingAs($this->adminUser)->get(route('admin.dashboard'));
        $cleanDashboard->assertOk();
        $cleanDashboard->assertDontSee('id="admin-notification-badge"', false);
        $cleanDashboard->assertSee('Semua operasional terkendali, tidak ada notifikasi baru.', false);
        $cleanDashboard->assertDontSee('#BK-1042', false);
        $cleanDashboard->assertSee('<span>Pengaturan</span>', false);
        $cleanDashboard->assertDontSee('<span>Setting</span>', false);
        $cleanDashboard->assertSeeInOrder([
            'Utama',
            'Dashboard Utama',
            'Operasional Toko',
            'Transaksi Produk',
            'Transaksi Layanan',
            'Master Data',
            'Katalog Produk',
            'Kelola Layanan',
            'Pelanggan & Anabul',
            'Konten Website',
            'Kelola Blog',
            'Laporan',
            'Laporan & Omzet',
            'Pengaturan & Sistem',
            'Pengaturan',
            'Lihat Website',
            'Logout',
            'id="theme-toggle-btn"',
        ], false);
        $cleanDashboard->assertDontSee('>Produk & Layanan</p>', false);
        $cleanDashboard->assertDontSee('>GENERAL</p>', false);
        $cleanDashboard->assertDontSee('>Superadmin</p>', false);
        $cleanDashboard->assertSee("if (localStorage.getItem('admin_theme') === 'dark')", false);
        $cleanDashboard->assertSee('color-scheme: dark;', false);
        $cleanDashboard->assertSee('lg:inset-auto lg:sticky lg:top-0 lg:shrink-0', false);
        $cleanDashboard->assertSee('admin-sidebar-scroll flex-1 min-h-0 overflow-y-auto overscroll-contain', false);
        $cleanDashboard->assertSee('html.admin-sidebar-collapsed #admin-sidebar', false);
        $cleanDashboard->assertDontSee('lg:-ml-72', false);

        // Public home page must NOT trigger the admin-only View Composer
        $publicHome = $this->get(route('home'));
        $publicHome->assertOk();
        $publicHome->assertViewMissing('adminNotificationCount');

        // 2. Seed 1 pending-verification order, 1 pending booking, and 1 low-stock product (total = 3 notifications)
        $customer = User::factory()->create(['role' => 'pelanggan']);
        $category = Category::first() ?? Category::create(['name' => 'Kategori Notif', 'slug' => 'kategori-notif']);

        Product::create([
            'category_id' => $category->id,
            'name' => 'Produk Stok Tipis Uji',
            'slug' => 'produk-stok-tipis-uji',
            'description' => 'Produk stok hampir habis',
            'price' => 45000,
            'stock' => 2,
            'is_active' => true,
        ]);

        $order = Order::create([
            'order_code' => 'ORD-NOTIF-01',
            'user_id' => $customer->id,
            'customer_name' => 'Lina Hartati',
            'customer_phone' => '081277778888',
            'delivery_method' => 'pickup',
            'shipping_cost' => 0,
            'total_amount' => 45000,
            'unique_code' => 0,
            'final_amount' => 45000,
            'payment_method' => 'qris',
            'payment_status' => 'pending_verification',
            'status' => 'pending',
        ]);
        $order->created_at = Carbon::create(2026, 11, 5, 11, 20, 0, 'Asia/Jakarta');
        $order->save();

        $package = ServicePackage::first() ?? ServicePackage::create([
            'name' => 'Grooming Notif',
            'slug' => 'grooming-notif',
            'service_type' => 'grooming',
            'price' => 70000,
            'is_active' => true,
        ]);

        $booking = Booking::create([
            'booking_code' => 'BK-NOTIF-01',
            'user_id' => $customer->id,
            'service_package_id' => $package->id,
            'customer_name' => 'Lina Hartati',
            'customer_phone' => '081277778888',
            'pet_name' => 'Cimol',
            'pet_type' => 'kucing',
            'pet_weight' => 3.5,
            'booking_date' => '2026-11-05',
            'session_time' => '09:00',
            'service_method' => 'walk_in',
            'total_price' => 70000,
            'final_amount' => 70000,
            'payment_method' => 'pay_on_site',
            'payment_status' => 'unpaid',
            'status' => 'pending',
        ]);
        $booking->created_at = Carbon::create(2026, 11, 5, 11, 33, 0, 'Asia/Jakarta');
        $booking->save();

        // 3. Dashboard shows active badge (3), all 3 notification categories, and full WIB timestamps in Aktivitas Terbaru
        $activeDashboard = $this->actingAs($this->adminUser)->get(route('admin.dashboard'));
        $activeDashboard->assertOk();
        $activeDashboard->assertSee('id="admin-notification-badge"', false);
        $activeDashboard->assertSee('3 Perlu Tindak Lanjut', false);
        $activeDashboard->assertSee('Transaksi Produk (1)', false);
        $activeDashboard->assertSee('Transaksi Layanan (1)', false);
        $activeDashboard->assertSee('Katalog Produk (1)', false);
        $activeDashboard->assertSee('Verifikasi Pembayaran Produk', false);
        $activeDashboard->assertSee('Reservasi Layanan Menunggu Konfirmasi', false);
        $activeDashboard->assertSee('Stok Produk Menipis', false);
        $activeDashboard->assertSee('1 produk aktif memiliki stok kurang dari 5 pcs.', false);
        $activeDashboard->assertSee('05 Nov 2026, 11:20 WIB', false);
        $activeDashboard->assertSee('05 Nov 2026, 11:33 WIB', false);

        // 4. Transaksi Produk uses uniform 'Detail & Aksi' header and WIB timestamp
        $ordersPage = $this->actingAs($this->adminUser)->get(route('admin.orders.index'));
        $ordersPage->assertOk();
        $ordersPage->assertSee('Detail & Aksi</th>', false);
        $ordersPage->assertDontSee('Rincian & Aksi</th>', false);
        $ordersPage->assertSee('05 Nov 2026, 11:20 WIB', false);

        // 5. Transaksi Layanan uses uniform 'Detail & Aksi' header and Indonesian WIB timestamps
        $bookingsPage = $this->actingAs($this->adminUser)->get(route('admin.bookings.index'));
        $bookingsPage->assertOk();
        $bookingsPage->assertSee('Detail & Aksi</th>', false);
        $bookingsPage->assertSee('05 Nov 2026', false);
        $bookingsPage->assertSee('09:00 WIB', false);
        $bookingsPage->assertSee('05 Nov 2026, 11:33 WIB', false);
    }
}
