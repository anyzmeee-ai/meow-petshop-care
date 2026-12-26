<?php

namespace Tests\Feature;

use App\Models\Booking;
use App\Models\Category;
use App\Models\HotelRoom;
use App\Models\Order;
use App\Models\Post;
use App\Models\Product;
use App\Models\ServicePackage;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AdminFiltersTest extends TestCase
{
    use RefreshDatabase;

    public function test_all_new_admin_filters_and_sorts_work_without_error(): void
    {
        $superadmin = User::factory()->create(['role' => 'superadmin']);
        $googleCustomer = User::factory()->create([
            'role' => 'pelanggan',
            'name' => 'Ani Google',
            'google_id' => 'google-12345',
        ]);
        $emailCustomer = User::factory()->create([
            'role' => 'pelanggan',
            'name' => 'Budi Email',
            'google_id' => null,
        ]);

        $category = Category::create(['name' => 'Pakan Filter', 'slug' => 'pakan-filter']);
        $activeProduct = Product::create([
            'category_id' => $category->id,
            'name' => 'Produk Kucing Murah',
            'slug' => 'produk-kucing-murah',
            'description' => 'Untuk kucing',
            'price' => 25000,
            'stock' => 2,
            'pet_type' => 'cat',
            'is_active' => true,
        ]);
        Product::create([
            'category_id' => $category->id,
            'name' => 'Produk Anjing Nonaktif',
            'slug' => 'produk-anjing-nonaktif',
            'description' => 'Untuk anjing',
            'price' => 95000,
            'stock' => 20,
            'pet_type' => 'dog',
            'is_active' => false,
        ]);

        $service = ServicePackage::create([
            'name' => 'Grooming Hemat',
            'slug' => 'grooming-hemat',
            'service_type' => 'grooming',
            'description' => 'Mandi bersih dan rapi',
            'duration_label' => '60 Menit',
            'price' => 60000,
            'is_active' => true,
        ]);
        ServicePackage::create([
            'name' => 'Klinik Nonaktif',
            'slug' => 'klinik-nonaktif',
            'service_type' => 'vet',
            'description' => 'Pemeriksaan dokter',
            'duration_label' => '30 Menit',
            'price' => 150000,
            'is_active' => false,
        ]);

        $occupiedRoom = HotelRoom::create(['code' => 'FLT-V1', 'label' => 'Filter VIP 1', 'tier' => 'vip', 'status' => 'active']);
        $vacantRoom = HotelRoom::create(['code' => 'FLT-S1', 'label' => 'Filter STD 1', 'tier' => 'standard', 'status' => 'active']);

        Order::create([
            'order_code' => 'ORD-FLT-01',
            'user_id' => $googleCustomer->id,
            'customer_name' => $googleCustomer->name,
            'customer_phone' => '081111111111',
            'delivery_method' => 'delivery',
            'shipping_address' => 'Jl. Jatiwinangun',
            'shipping_cost' => 15000,
            'total_amount' => 40000,
            'payment_method' => 'qris',
            'payment_status' => 'paid',
            'status' => 'completed',
        ]);

        Booking::create([
            'booking_code' => 'BK-FLT-01',
            'user_id' => $googleCustomer->id,
            'service_package_id' => $service->id,
            'hotel_room_id' => $occupiedRoom->id,
            'customer_name' => $googleCustomer->name,
            'customer_phone' => '081111111111',
            'pet_name' => 'Mochi',
            'pet_type' => 'kucing',
            'pet_weight' => 4,
            'booking_date' => now()->toDateString(),
            'session_time' => 'pagi',
            'service_method' => 'pickup_delivery',
            'total_price' => 60000,
            'payment_method' => 'bank_transfer',
            'payment_status' => 'unpaid',
            'status' => 'confirmed',
        ]);

        Post::create([
            'user_id' => $superadmin->id,
            'title' => 'Tips Kucing Filter',
            'slug' => 'tips-kucing-filter',
            'category' => 'Kesehatan',
            'excerpt' => 'Ringkasan',
            'content' => 'Isi artikel',
            'is_published' => true,
            'published_at' => now(),
        ]);

        $this->actingAs($superadmin);

        // Orders: payment_status
        $this->get(route('admin.orders.index', ['payment_status' => 'paid']))
            ->assertOk()
            ->assertSee('ORD-FLT-01', false);

        // Bookings: payment_status, service_method, session_time, date_from/date_to, sort
        $this->get(route('admin.bookings.index', [
            'payment_status' => 'unpaid',
            'service_method' => 'pickup_delivery',
            'session_time' => 'pagi',
            'date_from' => now()->toDateString(),
            'date_to' => now()->toDateString(),
            'sort' => 'schedule_asc',
        ]))->assertOk()->assertSee('BK-FLT-01', false);

        // Reports: source & payment_method
        $this->get(route('admin.reports.index', ['source' => 'product', 'payment_method' => 'qris']))
            ->assertOk()
            ->assertSee('ORD-FLT-01', false)
            ->assertDontSee('BK-FLT-01', false);

        // Products: pet_type, is_active, sort
        $this->get(route('admin.products.index', ['pet_type' => 'cat', 'is_active' => '1', 'sort' => 'stock_asc']))
            ->assertOk()
            ->assertSee($activeProduct->name, false)
            ->assertDontSee('Produk Anjing Nonaktif', false);

        // Services: is_active, sort
        $this->get(route('admin.services.index', ['is_active' => '1', 'sort' => 'price_asc']))
            ->assertOk()
            ->assertSee('Grooming Hemat', false)
            ->assertDontSee('Klinik Nonaktif', false);

        // Hotel Rooms: occupancy
        $this->get(route('admin.hotel-rooms.index', ['occupancy' => 'occupied']))
            ->assertOk()
            ->assertSee($occupiedRoom->code, false)
            ->assertDontSee($vacantRoom->code, false);

        $this->get(route('admin.hotel-rooms.index', ['occupancy' => 'vacant']))
            ->assertOk()
            ->assertSee($vacantRoom->code, false)
            ->assertDontSee($occupiedRoom->code, false);

        // Customers: activity & sorts (including transactions_desc and spend_desc)
        $this->get(route('admin.customers.index', ['activity' => 'active', 'sort' => 'transactions_desc']))
            ->assertOk()
            ->assertSee($googleCustomer->name, false)
            ->assertDontSee($emailCustomer->name, false);

        $this->get(route('admin.customers.index', ['activity' => 'none', 'sort' => 'spend_desc']))
            ->assertOk()
            ->assertSee($emailCustomer->name, false)
            ->assertDontSee($googleCustomer->name, false);

        // Blogs: sort & date_from/date_to
        $this->get(route('admin.blogs.index', [
            'sort' => 'oldest',
            'date_from' => now()->toDateString(),
            'date_to' => now()->toDateString(),
        ]))->assertOk()->assertSee('Tips Kucing Filter', false);

        // Users: auth_provider & sort
        $this->get(route('admin.users.index', ['auth_provider' => 'google', 'sort' => 'name_asc']))
            ->assertOk()
            ->assertSee($googleCustomer->name, false)
            ->assertDontSee($emailCustomer->name, false);
    }
}
