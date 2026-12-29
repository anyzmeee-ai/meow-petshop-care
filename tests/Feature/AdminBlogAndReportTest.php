<?php

namespace Tests\Feature;

use App\Models\Booking;
use App\Models\Category;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Post;
use App\Models\Product;
use App\Models\ServicePackage;
use App\Models\User;
use Illuminate\Support\Facades\Route;
use Tests\TestCase;

class AdminBlogAndReportTest extends TestCase
{
    protected function setUp(): void
    {
        parent::setUp();
        $admin = User::where('role', 'admin')->first() ?? User::factory()->create(['role' => 'admin']);
        $this->actingAs($admin);
    }

    /**
     * Test admin can view blog management page with stats and article list.
     */
    public function test_admin_can_view_blog_management_page(): void
    {
        $response = $this->get(route('admin.blogs.index'));

        $response->assertStatus(200);
        $response->assertSee('Artikel Blog', false);
        $response->assertSee('Total Artikel', false);
        $response->assertSee('Tulis Artikel Baru', false);
    }

    /**
     * Test admin can create a new blog post.
     */
    public function test_admin_can_create_a_new_blog_post(): void
    {
        $admin = User::where('role', 'admin')->first() ?? User::first();
        $this->actingAs($admin);

        $response = $this->post(route('admin.blogs.store'), [
            'title' => 'Cara Merawat Kucing Anggora Agar Bulu Lebat Berkilau',
            'category' => 'Tips & Perawatan',
            'excerpt' => 'Panduan lengkap menyisir bulu dan asupan omega 3 untuk kucing anggora.',
            'content' => "Kucing anggora memiliki bulu semi-longhair yang membutuhkan perawatan rutin setiap hari.\n\nGunakan sisir deshedding seminggu 2 kali dan berikan pakan tinggi protein.",
            'thumbnail' => 'images/rc-babycat.jpg',
            'is_published' => 1,
        ]);

        $response->assertRedirect(route('admin.blogs.index'));
        $this->assertDatabaseHas('posts', [
            'title' => 'Cara Merawat Kucing Anggora Agar Bulu Lebat Berkilau',
            'category' => 'Tips & Perawatan',
            'is_published' => true,
        ]);
    }

    /**
     * Test admin can update an existing blog post.
     */
    public function test_admin_can_update_a_blog_post(): void
    {
        $admin = User::where('role', 'admin')->first() ?? User::first();
        $this->actingAs($admin);

        $post = Post::first();

        $response = $this->put(route('admin.blogs.update', $post), [
            'title' => 'Judul Artikel Diperbarui Oleh Admin MEOW',
            'category' => 'Kesehatan Medis',
            'excerpt' => 'Ringkasan artikel yang baru diperbarui.',
            'content' => 'Konten artikel edukasi baru yang telah diperbarui dengan tips medis dokter hewan.',
            'thumbnail' => 'images/vet-examination.jpg',
            'is_published' => 1,
        ]);

        $response->assertRedirect(route('admin.blogs.index'));
        $this->assertDatabaseHas('posts', [
            'id' => $post->id,
            'title' => 'Judul Artikel Diperbarui Oleh Admin MEOW',
            'category' => 'Kesehatan Medis',
        ]);
    }

    /**
     * Test admin can toggle publish status of a blog post.
     */
    public function test_admin_can_toggle_blog_post_publish_status(): void
    {
        $post = Post::first();
        $originalStatus = $post->is_published;

        $response = $this->patch(route('admin.blogs.update-status', $post));

        $response->assertRedirect();
        $this->assertDatabaseHas('posts', [
            'id' => $post->id,
            'is_published' => ! $originalStatus,
        ]);
    }

    /**
     * Test admin can delete a blog post.
     */
    public function test_admin_can_delete_a_blog_post(): void
    {
        $post = Post::create([
            'user_id' => User::first()->id,
            'title' => 'Artikel Uji Coba Hapus',
            'slug' => 'artikel-uji-coba-hapus-'.time(),
            'category' => 'Tips & Perawatan',
            'thumbnail' => 'images/rc-babycat.jpg',
            'content' => 'Isi artikel sementara untuk tes hapus.',
            'is_published' => false,
        ]);

        $response = $this->delete(route('admin.blogs.destroy', $post));

        $response->assertRedirect(route('admin.blogs.index'));
        $this->assertDatabaseMissing('posts', [
            'id' => $post->id,
        ]);
    }

    /**
     * Test admin can view reports and omzet page.
     */
    public function test_admin_can_view_reports_and_omzet_page(): void
    {
        $response = $this->get(route('admin.reports.index'));

        $response->assertStatus(200);
        $response->assertSee('Laporan Keuangan', false);
        $response->assertSee('Total Omzet Masuk', false);
        $response->assertSee('Omzet Produk Toko', false);
        $response->assertSee('Omzet Layanan & Hotel', false);
        $response->assertSee('Komposisi & Distribusi Sumber Omzet', false);
        $response->assertSee('Rincian Buku Transaksi & Omzet Terkini', false);
    }

    /**
     * Test admin can filter reports by period.
     */
    public function test_admin_can_filter_reports_by_period(): void
    {
        $periods = ['today', 'this_week', 'this_month', 'this_year', 'all'];

        foreach ($periods as $period) {
            $response = $this->get(route('admin.reports.index', ['period' => $period]));
            $this->assertEquals(200, $response->status(), "Failed asserting status 200 for period {$period}");
            $this->assertTrue(str_contains($response->getContent(), 'Laporan Keuangan'), "Failed asserting content for period {$period}");
        }

        // Custom Date Range filter
        $customResponse = $this->get(route('admin.reports.index', [
            'start_date' => now()->subDays(7)->toDateString(),
            'end_date' => now()->toDateString(),
        ]));
        $customResponse->assertStatus(200);
    }

    /**
     * Test upgraded financial report separates vet revenue, reconciles fees/payment methods, fixes statuses, and exports CSV.
     */
    public function test_reports_breakdowns_status_labels_and_csv_export(): void
    {
        OrderItem::query()->delete();
        Order::query()->delete();
        Booking::query()->delete();

        $customer = User::where('role', 'pelanggan')->first() ?? User::factory()->create(['role' => 'pelanggan']);

        $vetPackage = ServicePackage::where('service_type', 'vet')->first() ?? ServicePackage::create([
            'name' => 'Vaksinasi Laporan Test',
            'slug' => 'vaksinasi-laporan-test',
            'service_type' => 'vet',
            'description' => 'Vaksin lengkap',
            'price' => 125000,
            'duration_label' => 'Per Kunjungan',
            'is_active' => true,
        ]);

        Order::create([
            'order_code' => 'ORD-RPT-001',
            'user_id' => $customer->id,
            'customer_name' => '=Budi Laporan',
            'customer_phone' => '081200001234',
            'delivery_method' => 'delivery',
            'shipping_cost' => 15000,
            'total_amount' => 115000,
            'unique_code' => 234,
            'final_amount' => 115234,
            'payment_method' => 'qris',
            'payment_status' => 'paid',
            'status' => 'completed',
        ]);

        Booking::create([
            'booking_code' => 'BKG-RPT-VET',
            'user_id' => $customer->id,
            'service_package_id' => $vetPackage->id,
            'customer_name' => 'Siti Dokter',
            'customer_phone' => '081200005678',
            'pet_name' => 'MiloVet',
            'pet_type' => 'kucing',
            'pet_weight' => 4.2,
            'booking_date' => now()->toDateString(),
            'session_time' => 'pagi',
            'duration_days' => 1,
            'service_method' => 'pickup_delivery',
            'delivery_fee' => 20000,
            'total_price' => 145000,
            'unique_code' => 111,
            'final_amount' => 145111,
            'payment_method' => 'bank_transfer',
            'payment_status' => 'paid',
            'status' => 'completed',
        ]);

        Booking::create([
            'booking_code' => 'BKG-RPT-CXL',
            'user_id' => $customer->id,
            'service_package_id' => $vetPackage->id,
            'customer_name' => 'Rudi Batal',
            'customer_phone' => '081200009999',
            'pet_name' => 'OyenBatal',
            'pet_type' => 'kucing',
            'pet_weight' => 3.5,
            'booking_date' => now()->toDateString(),
            'session_time' => 'siang',
            'duration_days' => 1,
            'service_method' => 'in_store',
            'delivery_fee' => 0,
            'total_price' => 125000,
            'unique_code' => 0,
            'final_amount' => 125000,
            'payment_method' => 'cod',
            'payment_status' => 'unpaid',
            'status' => 'cancelled',
        ]);

        Booking::create([
            'booking_code' => 'BKG-RPT-PKP',
            'user_id' => $customer->id,
            'service_package_id' => $vetPackage->id,
            'customer_name' => 'Dina Jemput',
            'customer_phone' => '081200007777',
            'pet_name' => 'LunaJemput',
            'pet_type' => 'kucing',
            'pet_weight' => 3.9,
            'booking_date' => now()->toDateString(),
            'session_time' => 'sore',
            'duration_days' => 1,
            'service_method' => 'pickup_delivery',
            'delivery_fee' => 20000,
            'total_price' => 145000,
            'unique_code' => 0,
            'final_amount' => 145000,
            'payment_method' => 'cod',
            'payment_status' => 'unpaid',
            'status' => 'picked_up',
        ]);

        $response = $this->get(route('admin.reports.index', ['period' => 'this_month']));
        $response->assertOk()
            ->assertSee('Dokter Hewan', false)
            ->assertSee('Rekap Metode Pembayaran', false)
            ->assertSee('Rincian Omzet Bersih vs Biaya Tambahan', false)
            ->assertSee('Ekspor CSV', false)
            ->assertSee('Anabul Dijemput', false)
            ->assertSee('Dibatalkan', false)
            ->assertSee('BKG-RPT-VET', false)
            ->assertSee('Rp 145.111', false)
            ->assertSee('Rp 115.234', false)
            ->assertSee('Rp 225.000', false)
            ->assertSee('Rp 15.000', false)
            ->assertSee('Rp 20.000', false)
            ->assertSee('Rp 345', false)
            ->assertSee('Rp 125.000', false);

        // CSV Export includes matching records and sanitizes formula-prefixed values
        $csvResponse = $this->get(route('admin.reports.export', ['period' => 'this_month']));
        $csvResponse->assertOk();
        $this->assertStringContainsString('text/csv', (string) $csvResponse->headers->get('content-type'));
        $csvContent = $csvResponse->streamedContent();
        $this->assertStringContainsString('ORD-RPT-001', $csvContent);
        $this->assertStringContainsString("'=Budi Laporan", $csvContent);
        $this->assertStringContainsString('BKG-RPT-VET', $csvContent);
        $this->assertStringContainsString('Dokter Hewan', $csvContent);
        $this->assertStringContainsString('Anabul Dijemput', $csvContent);

        // Customer cannot export reports
        $this->actingAs($customer)
            ->get(route('admin.reports.export'))
            ->assertRedirect(route('home'));
    }

    /**
     * Test daily, weekly, monthly, per-product, and per-service report tabs and CSV exports with neutral typography.
     */
    public function test_reports_support_daily_weekly_monthly_per_product_and_per_service_tabs(): void
    {
        OrderItem::query()->delete();
        Order::query()->delete();
        Booking::query()->delete();

        $customer = User::where('role', 'pelanggan')->first() ?? User::factory()->create(['role' => 'pelanggan']);
        $category = Category::first() ?? Category::create(['name' => 'Makanan Kucing', 'slug' => 'makanan-kucing-rpt']);
        $product = Product::first() ?? Product::create([
            'category_id' => $category->id,
            'name' => 'Whiskas Tuna 1kg',
            'slug' => 'whiskas-tuna-1kg-rpt',
            'description' => 'Makanan kucing dewasa',
            'price' => 55000,
            'stock' => 20,
            'is_active' => true,
        ]);
        $grooming = ServicePackage::where('service_type', 'grooming')->first() ?? ServicePackage::create([
            'name' => 'Grooming Komplit Rpt',
            'slug' => 'grooming-komplit-rpt',
            'service_type' => 'grooming',
            'description' => 'Mandi & sisir',
            'price' => 80000,
            'duration_label' => 'Per Sesi',
            'is_active' => true,
        ]);

        $order = Order::create([
            'order_code' => 'ORD-TAB-01',
            'user_id' => $customer->id,
            'customer_name' => 'Ayu Tab',
            'customer_phone' => '081234000001',
            'delivery_method' => 'pickup',
            'shipping_cost' => 0,
            'total_amount' => 110000,
            'unique_code' => 0,
            'final_amount' => 110000,
            'payment_method' => 'qris',
            'payment_status' => 'paid',
            'status' => 'completed',
        ]);
        OrderItem::create([
            'order_id' => $order->id,
            'product_id' => $product->id,
            'quantity' => 2,
            'unit_price' => 55000,
            'subtotal' => 110000,
        ]);

        Booking::create([
            'booking_code' => 'BKG-TAB-01',
            'user_id' => $customer->id,
            'service_package_id' => $grooming->id,
            'customer_name' => 'Ayu Tab',
            'customer_phone' => '081234000001',
            'pet_name' => 'MochiTab',
            'pet_type' => 'kucing',
            'pet_weight' => 4.0,
            'booking_date' => now()->toDateString(),
            'session_time' => 'pagi',
            'duration_days' => 1,
            'service_method' => 'in_store',
            'delivery_fee' => 0,
            'total_price' => 80000,
            'unique_code' => 0,
            'final_amount' => 80000,
            'payment_method' => 'cod',
            'payment_status' => 'paid',
            'status' => 'completed',
        ]);

        // Summary tab must not render colorful category pill badges
        $this->get(route('admin.reports.index'))
            ->assertOk()
            ->assertDontSee('rounded-full text-[10px] font-bold bg-sky-50 text-sky-700', false)
            ->assertDontSee('rounded-full text-[10px] font-bold bg-orange-50 text-[#f97316]', false)
            ->assertDontSee('rounded-full text-[10px] font-bold bg-amber-50 text-amber-700', false);

        // 1. Harian
        $this->get(route('admin.reports.index', ['report' => 'daily']))
            ->assertOk()
            ->assertSee('Laporan Penjualan Harian', false)
            ->assertSee('Rp 190.000', false);

        // 2. Mingguan
        $this->get(route('admin.reports.index', ['report' => 'weekly']))
            ->assertOk()
            ->assertSee('Laporan Penjualan Mingguan', false)
            ->assertSee('Rp 190.000', false);

        // 3. Bulanan
        $this->get(route('admin.reports.index', ['report' => 'monthly']))
            ->assertOk()
            ->assertSee('Laporan Penjualan Bulanan', false)
            ->assertSee('Rp 190.000', false);

        // 4. Per Produk
        $this->get(route('admin.reports.index', ['report' => 'product']))
            ->assertOk()
            ->assertSee('Laporan Penjualan per Produk', false)
            ->assertSee($product->name)
            ->assertSee('2 pcs', false)
            ->assertSee('Rp 110.000', false);

        // 5. Per Layanan
        $this->get(route('admin.reports.index', ['report' => 'service']))
            ->assertOk()
            ->assertSee('Laporan Penjualan per Layanan', false)
            ->assertSee($grooming->name)
            ->assertSee('1 kali', false)
            ->assertSee('Rp 80.000', false);

        // Tab-aware CSV exports
        $dailyCsv = $this->get(route('admin.reports.export', ['report' => 'daily']))->assertOk()->streamedContent();
        $this->assertStringContainsString('Tanggal', $dailyCsv);
        $this->assertStringContainsString('190000', $dailyCsv);

        $productCsv = $this->get(route('admin.reports.export', ['report' => 'product']))->assertOk()->streamedContent();
        $this->assertStringContainsString($product->name, $productCsv);
        $this->assertStringContainsString('110000', $productCsv);

        $serviceCsv = $this->get(route('admin.reports.export', ['report' => 'service']))->assertOk()->streamedContent();
        $this->assertStringContainsString($grooming->name, $serviceCsv);
        $this->assertStringContainsString('80000', $serviceCsv);
    }

    /**
     * Test read-only Pelanggan & Anabul directory replaces the removed legacy Data Pelanggan page.
     */
    public function test_customer_directory_page_is_available_as_read_only_pelanggan_dan_anabul(): void
    {
        $this->assertTrue(Route::has('admin.customers.index'));

        $response = $this->get(route('admin.customers.index'));
        $response->assertStatus(200);
        $response->assertSee('Pelanggan &amp; Anabul', false);
        $response->assertSee('Read-Only', false);

        $dashboardResponse = $this->get(route('admin.dashboard'));
        $dashboardResponse->assertStatus(200);
        $dashboardResponse->assertSee('Pelanggan & Anabul', false);
        $dashboardResponse->assertDontSee('Data Pelanggan', false);
    }

    /**
     * Test public home page and blog page display posts properly.
     */
    public function test_public_pages_display_posts(): void
    {
        $homeResponse = $this->get(route('home'));
        $homeResponse->assertStatus(200);
        $homeResponse->assertSee('Tips Perawatan & Kesehatan Terkini', false);

        $blogResponse = $this->get(route('blog'));
        $blogResponse->assertStatus(200);
        $blogResponse->assertSee('artikel edukasi', false);
    }
}
