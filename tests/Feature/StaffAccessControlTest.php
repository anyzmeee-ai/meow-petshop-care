<?php

namespace Tests\Feature;

use App\Models\Booking;
use App\Models\Category;
use App\Models\Order;
use App\Models\Product;
use App\Models\ServicePackage;
use App\Models\User;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class StaffAccessControlTest extends TestCase
{
    public function test_staff_is_blocked_from_admin_only_routes_and_allowed_on_operational_routes(): void
    {
        $staff = User::factory()->create(['role' => 'staff']);
        $customer = User::factory()->create(['role' => 'pelanggan']);

        $order = Order::create([
            'order_code' => 'ORD-STF-01',
            'user_id' => $customer->id,
            'customer_name' => $customer->name,
            'customer_phone' => '081211110000',
            'delivery_method' => 'delivery',
            'shipping_address' => 'Purwokerto',
            'shipping_cost' => 15000,
            'total_amount' => 100000,
            'unique_code' => 0,
            'final_amount' => 100000,
            'payment_method' => 'qris',
            'payment_status' => 'pending_verification',
            'status' => 'pending',
        ]);

        // Blocked GET routes -> 403
        foreach ([
            route('admin.products.index'),
            route('admin.services.index'),
            route('admin.customers.index'),
            route('admin.blogs.index'),
            route('admin.reports.index'),
            route('admin.users.index'),
        ] as $url) {
            $this->actingAs($staff)->get($url)->assertForbidden();
        }

        // Blocked payment verify/reject & mutating routes -> 403
        $this->actingAs($staff)->post(route('admin.orders.verify-payment', $order))->assertForbidden();
        $this->actingAs($staff)->post(route('admin.orders.reject-payment', $order), [
            'payment_notes' => 'Uji tolak oleh staff',
        ])->assertForbidden();
        $this->actingAs($staff)->post(route('admin.products.store'), [])->assertForbidden();

        // Allowed operational GET routes -> 200
        foreach ([
            route('admin.dashboard'),
            route('admin.orders.index'),
            route('admin.bookings.index'),
            route('admin.settings.index'),
        ] as $url) {
            $this->actingAs($staff)->get($url)->assertOk();
        }

        // Staff CAN update order processing/shipping status
        $this->actingAs($staff)
            ->patch(route('admin.orders.update-status', $order), ['status' => 'processing'])
            ->assertRedirect();
        $this->assertSame('processing', $order->fresh()->status);
    }

    public function test_staff_sidebar_dashboard_orders_and_notifications_hide_financial_and_locked_items(): void
    {
        Order::query()->delete();
        Booking::query()->delete();
        Product::query()->update(['stock' => 20]);

        $staff = User::factory()->create(['role' => 'staff']);
        $customer = User::factory()->create(['role' => 'pelanggan']);
        $category = Category::first() ?? Category::create(['name' => 'Kat Staff', 'slug' => 'kat-staff']);

        Product::create([
            'category_id' => $category->id,
            'name' => 'Produk Stok Tipis Staff',
            'slug' => 'produk-stok-tipis-staff',
            'description' => 'Stok rendah untuk uji notifikasi staff',
            'price' => 50000,
            'stock' => 2,
            'is_active' => true,
        ]);

        Order::create([
            'order_code' => 'ORD-STF-PAID',
            'user_id' => $customer->id,
            'customer_name' => 'Pembeli Lunas',
            'customer_phone' => '081233334444',
            'delivery_method' => 'pickup',
            'shipping_cost' => 0,
            'total_amount' => 275000,
            'unique_code' => 0,
            'final_amount' => 275000,
            'payment_method' => 'qris',
            'payment_status' => 'paid',
            'status' => 'completed',
        ]);

        Order::create([
            'order_code' => 'ORD-STF-VERIF',
            'user_id' => $customer->id,
            'customer_name' => 'Pembeli Verif',
            'customer_phone' => '081255556666',
            'delivery_method' => 'pickup',
            'shipping_cost' => 0,
            'total_amount' => 95000,
            'unique_code' => 0,
            'final_amount' => 95000,
            'payment_method' => 'transfer',
            'payment_status' => 'pending_verification',
            'status' => 'pending',
        ]);

        Order::create([
            'order_code' => 'ORD-STF-NEW',
            'user_id' => $customer->id,
            'customer_name' => 'Pembeli Baru',
            'customer_phone' => '081277778888',
            'delivery_method' => 'pickup',
            'shipping_cost' => 0,
            'total_amount' => 60000,
            'unique_code' => 0,
            'final_amount' => 60000,
            'payment_method' => 'cod',
            'payment_status' => 'unpaid',
            'status' => 'pending',
        ]);

        $package = ServicePackage::first() ?? ServicePackage::create([
            'name' => 'Grooming Staff Uji',
            'slug' => 'grooming-staff-uji',
            'service_type' => 'grooming',
            'price' => 70000,
            'is_active' => true,
        ]);

        Booking::create([
            'booking_code' => 'BK-STF-01',
            'user_id' => $customer->id,
            'service_package_id' => $package->id,
            'customer_name' => 'Pemilik Kucing',
            'customer_phone' => '081277778888',
            'pet_name' => 'Milo',
            'pet_type' => 'kucing',
            'pet_weight' => 4,
            'booking_date' => now()->toDateString(),
            'session_time' => '09:00',
            'service_method' => 'walk_in',
            'total_price' => 70000,
            'final_amount' => 70000,
            'payment_method' => 'pay_on_site',
            'payment_status' => 'unpaid',
            'status' => 'pending',
        ]);

        // 1. Dashboard view data & UI for staff
        $dashboard = $this->actingAs($staff)->get(route('admin.dashboard'));
        $dashboard->assertOk();
        $dashboard->assertViewHas('totalRevenue', null);
        $dashboard->assertViewHas('revenueSevenDayTotal', null);
        $dashboard->assertViewHas('maxDailyRevenue', null);
        $dashboard->assertViewHas('revenueChartDays', fn ($days): bool => $days->isEmpty());

        // Sidebar headers & locked links hidden
        $dashboard->assertDontSee('>Master Data</p>', false);
        $dashboard->assertDontSee('>Konten Website</p>', false);
        $dashboard->assertDontSee('>Laporan</p>', false);
        $dashboard->assertDontSee('<span>Katalog Produk</span>', false);
        $dashboard->assertDontSee('<span>Kelola Layanan</span>', false);
        $dashboard->assertDontSee('<span>Pelanggan & Anabul</span>', false);
        $dashboard->assertDontSee('<span>Kelola Blog</span>', false);
        $dashboard->assertDontSee('<span>Laporan & Omzet</span>', false);
        $dashboard->assertDontSee('<span>Kelola Akun</span>', false);

        // Allowed sidebar links remain visible
        $dashboard->assertSee('<span>Dashboard Utama</span>', false);
        $dashboard->assertSee('<span>Transaksi Produk</span>', false);
        $dashboard->assertSee('<span>Transaksi Layanan</span>', false);
        $dashboard->assertSee('<span>Pengaturan</span>', false);

        // Financial widgets & locked links hidden on dashboard
        $dashboard->assertDontSee('Total Pendapatan', false);
        $dashboard->assertDontSee('Grafik Pendapatan 7 Hari Terakhir', false);
        $dashboard->assertDontSee('Laporan →', false);
        $dashboard->assertDontSee('Rp 275.000', false);
        $dashboard->assertDontSee('>Kelola</a>', false);

        // Operational widgets remain visible on dashboard
        $dashboard->assertSee('Booking Hari Ini', false);
        $dashboard->assertSee('Pesanan Produk', false);
        $dashboard->assertSee('Peringatan Stok', false);
        $dashboard->assertSee('Okupansi Hotel Ber-AC', false);
        $dashboard->assertSee('Dokter Hewan Jaga', false);
        $dashboard->assertSee('Aktivitas Terbaru', false);

        // Notification bell hides Katalog Produk & Verifikasi Pembayaran Produk, keeps pending order & booking
        $dashboard->assertDontSee('Verifikasi Pembayaran Produk', false);
        $dashboard->assertDontSee('Stok Produk Menipis', false);
        $dashboard->assertDontSee('Katalog Produk (', false);
        $dashboard->assertSee('Pesanan Produk Menunggu Konfirmasi', false);
        $dashboard->assertSee('Reservasi Layanan Menunggu Konfirmasi', false);
        $dashboard->assertSee('2 Perlu Tindak Lanjut', false);

        // 2. Transaksi Produk view data & UI for staff
        $ordersPage = $this->actingAs($staff)->get(route('admin.orders.index'));
        $ordersPage->assertOk();
        $ordersPage->assertViewHas('totalSalesAmount', null);
        $ordersPage->assertViewHas('pendingVerificationCount', 0);
        $ordersPage->assertDontSee('Omzet Selesai', false);
        $ordersPage->assertDontSee('Panel Verifikasi Pembayaran Admin', false);
        $ordersPage->assertDontSee('Setujui Pembayaran (Lunas)', false);
        $ordersPage->assertDontSee('Tolak Pembayaran...', false);
        $ordersPage->assertDontSee('Verifikasi Sekarang', false);
        $ordersPage->assertSee('Ubah Status Transaksi', false);
    }

    public function test_admin_and_superadmin_retain_full_access_and_financial_data_while_customer_is_redirected(): void
    {
        $superadmin = User::firstOrCreate(
            ['username' => 'superadmin'],
            [
                'name' => 'Super Administrator',
                'email' => 'superadmin@meowpetshop.com',
                'password' => Hash::make('password123'),
                'role' => 'admin',
            ]
        );
        $admin = User::factory()->create(['role' => 'admin']);
        $customer = User::factory()->create(['role' => 'pelanggan']);

        // Regular admin keeps access to management pages + financial widgets (still blocked from users)
        foreach ([
            route('admin.dashboard'),
            route('admin.orders.index'),
            route('admin.products.index'),
            route('admin.services.index'),
            route('admin.customers.index'),
            route('admin.blogs.index'),
            route('admin.reports.index'),
        ] as $url) {
            $this->actingAs($admin)->get($url)->assertOk();
        }
        $this->actingAs($admin)->get(route('admin.users.index'))->assertForbidden();

        $adminDashboard = $this->actingAs($admin)->get(route('admin.dashboard'));
        $adminDashboard->assertSee('Total Pendapatan', false);
        $adminDashboard->assertSee('Grafik Pendapatan 7 Hari Terakhir', false);
        $adminDashboard->assertSee('Master Data', false);
        $adminDashboard->assertSee('Konten Website', false);
        $adminDashboard->assertSee('Laporan', false);

        $adminOrders = $this->actingAs($admin)->get(route('admin.orders.index'));
        $adminOrders->assertSee('Omzet Selesai', false);
        $adminOrders->assertSee('Panel Verifikasi Pembayaran Admin', false);

        // Super Admin retains access to admin.users.index and all admin pages
        $this->actingAs($superadmin)->get(route('admin.users.index'))->assertOk();
        $this->actingAs($superadmin)->get(route('admin.reports.index'))->assertOk();

        // Pelanggan stays redirected to home
        $this->actingAs($customer)->get(route('admin.dashboard'))->assertRedirect(route('home'));
    }
}
