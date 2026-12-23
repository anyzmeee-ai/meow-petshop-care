<?php

namespace Tests\Feature;

use App\Models\Booking;
use App\Models\Order;
use App\Models\ServicePackage;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class AdminCustomerDirectoryTest extends TestCase
{
    public function test_superadmin_and_admin_can_access_customers_page_while_customer_and_guest_cannot(): void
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

        $regularAdmin = User::factory()->create([
            'name' => 'Admin Biasa Uji',
            'username' => 'admin_biasa_uji',
            'email' => 'admin_biasa_uji@meowpetshop.com',
            'role' => 'admin',
        ]);

        $staff = User::factory()->create([
            'name' => 'Staff Toko Uji',
            'username' => 'staff_toko_uji',
            'email' => 'staff_toko_uji@meowpetshop.com',
            'role' => 'staff',
        ]);

        $customer = User::factory()->create([
            'name' => 'Pelanggan Uji Akses',
            'role' => 'pelanggan',
        ]);

        // Guest -> login
        $this->get(route('admin.customers.index'))->assertRedirect(route('login'));

        // Customer -> home with error
        $this->actingAs($customer)
            ->get(route('admin.customers.index'))
            ->assertRedirect(route('home'))
            ->assertSessionHas('error');

        // Superadmin -> OK & sees both Pelanggan & Anabul and Kelola Akun
        $superRes = $this->actingAs($superadmin)->get(route('admin.customers.index'));
        $superRes->assertOk();
        $superRes->assertSee('<span>Pelanggan & Anabul</span>', false);
        $superRes->assertSee(route('admin.customers.index'), false);
        $superRes->assertSee(route('admin.users.index'), false);

        // Regular admin -> OK & sees Pelanggan & Anabul, NOT Kelola Akun
        $adminRes = $this->actingAs($regularAdmin)->get(route('admin.customers.index'));
        $adminRes->assertOk();
        $adminRes->assertSee('<span>Pelanggan & Anabul</span>', false);
        $adminRes->assertDontSee(route('admin.users.index'), false);

        // Staff -> does NOT see Pelanggan & Anabul link in sidebar
        $staffDashboard = $this->actingAs($staff)->get(route('admin.dashboard'));
        $staffDashboard->assertOk();
        $staffDashboard->assertDontSee('<span>Pelanggan & Anabul</span>', false);
    }

    public function test_customers_directory_excludes_non_customer_roles_shows_unique_pets_wa_wib_and_is_read_only(): void
    {
        User::where('role', 'pelanggan')->delete();

        $superadmin = User::firstOrCreate(
            ['username' => 'superadmin'],
            [
                'name' => 'Rahasia Superadmin',
                'email' => 'superadmin@meowpetshop.com',
                'password' => Hash::make('password123'),
                'role' => 'admin',
            ]
        );
        $regularAdmin = User::factory()->create([
            'name' => 'Rahasia Admin Toko',
            'email' => 'rahasia_admin@meowpetshop.com',
            'role' => 'admin',
        ]);
        $staff = User::factory()->create([
            'name' => 'Rahasia Staff',
            'email' => 'rahasia_staff@meowpetshop.com',
            'role' => 'staff',
        ]);

        $customerWithPets = User::factory()->create([
            'name' => 'Nadia Kartika',
            'email' => 'nadia.kartika@example.com',
            'username' => 'nadia_k',
            'phone' => '0812-3456-7890',
            'role' => 'pelanggan',
        ]);
        $customerWithPets->created_at = Carbon::create(2026, 11, 5, 11, 20, 0, 'Asia/Jakarta');
        $customerWithPets->save();

        $customerWithoutBooking = User::factory()->create([
            'name' => 'Bagus Saputra',
            'email' => 'bagus.saputra@example.com',
            'username' => 'bagus_s',
            'phone' => null,
            'role' => 'pelanggan',
        ]);

        $package = ServicePackage::first() ?? ServicePackage::create([
            'name' => 'Grooming Uji Dir',
            'slug' => 'grooming-uji-dir',
            'service_type' => 'grooming',
            'price' => 75000,
            'is_active' => true,
        ]);

        // Two bookings for Mochi (older weight 4.00, latest weight 5.00 -> should show deduplicated "5 kg")
        $olderMochi = Booking::create([
            'booking_code' => 'BK-DIR-MOCHI-OLD',
            'user_id' => $customerWithPets->id,
            'service_package_id' => $package->id,
            'customer_name' => $customerWithPets->name,
            'customer_phone' => '0812-3456-7890',
            'pet_name' => 'Mochi',
            'pet_type' => 'kucing',
            'pet_weight' => 4.00,
            'booking_date' => '2026-10-01',
            'session_time' => '09:00',
            'service_method' => 'walk_in',
            'total_price' => 75000,
            'final_amount' => 75000,
            'payment_method' => 'qris',
            'payment_status' => 'paid',
            'status' => 'completed',
        ]);
        $olderMochi->created_at = Carbon::create(2026, 10, 1, 9, 0, 0, 'Asia/Jakarta');
        $olderMochi->save();

        $latestMochi = Booking::create([
            'booking_code' => 'BK-DIR-MOCHI-NEW',
            'user_id' => $customerWithPets->id,
            'service_package_id' => $package->id,
            'customer_name' => $customerWithPets->name,
            'customer_phone' => '0812-3456-7890',
            'pet_name' => 'Mochi',
            'pet_type' => 'kucing',
            'pet_weight' => 5.00,
            'booking_date' => '2026-11-10',
            'session_time' => '11:00',
            'service_method' => 'walk_in',
            'total_price' => 75000,
            'final_amount' => 75000,
            'payment_method' => 'qris',
            'payment_status' => 'paid',
            'status' => 'confirmed',
        ]);
        $latestMochi->created_at = Carbon::create(2026, 11, 10, 11, 0, 0, 'Asia/Jakarta');
        $latestMochi->save();

        Booking::create([
            'booking_code' => 'BK-DIR-OYEN',
            'user_id' => $customerWithPets->id,
            'service_package_id' => $package->id,
            'customer_name' => $customerWithPets->name,
            'customer_phone' => '0812-3456-7890',
            'pet_name' => 'Oyen',
            'pet_type' => 'kucing',
            'pet_weight' => 4.50,
            'booking_date' => '2026-11-12',
            'session_time' => '13:00',
            'service_method' => 'walk_in',
            'total_price' => 75000,
            'final_amount' => 75000,
            'payment_method' => 'pay_on_site',
            'payment_status' => 'unpaid',
            'status' => 'pending',
        ]);

        // Order for Bagus (fallback WA from order.customer_phone) and 2 orders for Nadia
        Order::create([
            'order_code' => 'ORD-DIR-01',
            'user_id' => $customerWithPets->id,
            'customer_name' => $customerWithPets->name,
            'customer_phone' => '0812-3456-7890',
            'delivery_method' => 'pickup',
            'shipping_cost' => 0,
            'total_amount' => 50000,
            'unique_code' => 0,
            'final_amount' => 50000,
            'payment_method' => 'cod',
            'payment_status' => 'paid',
            'status' => 'completed',
        ]);
        Order::create([
            'order_code' => 'ORD-DIR-02',
            'user_id' => $customerWithPets->id,
            'customer_name' => $customerWithPets->name,
            'customer_phone' => '0812-3456-7890',
            'delivery_method' => 'pickup',
            'shipping_cost' => 0,
            'total_amount' => 60000,
            'unique_code' => 0,
            'final_amount' => 60000,
            'payment_method' => 'qris',
            'payment_status' => 'unpaid',
            'status' => 'pending',
        ]);
        Order::create([
            'order_code' => 'ORD-DIR-BAGUS',
            'user_id' => $customerWithoutBooking->id,
            'customer_name' => $customerWithoutBooking->name,
            'customer_phone' => '085699887766',
            'delivery_method' => 'pickup',
            'shipping_cost' => 0,
            'total_amount' => 30000,
            'unique_code' => 0,
            'final_amount' => 30000,
            'payment_method' => 'cod',
            'payment_status' => 'paid',
            'status' => 'completed',
        ]);

        $response = $this->actingAs($regularAdmin)->get(route('admin.customers.index'));
        $response->assertOk();

        // Must NOT leak superadmin, admin, or staff
        $response->assertDontSee($superadmin->email, false);
        $response->assertDontSee($regularAdmin->email, false);
        $response->assertDontSee($staff->email, false);

        // Customer info, WIB date, WhatsApp SVG & normalized wa.me links
        $response->assertSee('Nadia Kartika', false);
        $response->assertSee('nadia.kartika@example.com', false);
        $response->assertSee('Gabung: 05 Nov 2026, 11:20 WIB', false);
        $response->assertSee('https://wa.me/6281234567890?text=', false);
        $response->assertSee('https://wa.me/6285699887766?text=', false);
        $response->assertSee('w-3.5 h-3.5 fill-current text-emerald-600 shrink-0', false);

        // Unique pets & clean weight formatting (no 5.00 / 4.50, no duplicate Mochi)
        $response->assertSee('Mochi', false);
        $response->assertSee('Kucing, 5 kg', false);
        $response->assertSee('Oyen', false);
        $response->assertSee('Kucing, 4,5 kg', false);
        $response->assertDontSee('Kucing, 4 kg', false);
        $response->assertDontSee('5.00 kg', false);
        $response->assertDontSee('4.50 kg', false);

        // Activity counts & read-only enforcement
        $response->assertSee('2 Pesanan Produk', false);
        $response->assertSee('3 Reservasi Layanan', false);
        $response->assertSee('Lihat Riwayat', false);
        $response->assertDontSee('Hapus Akun', false);
        $response->assertDontSee('Ubah Role', false);
        $response->assertDontSee(route('admin.users.destroy', $customerWithPets), false);
        $response->assertDontSee(route('admin.users.update', $customerWithPets), false);

        // Modal payload includes recent orders & bookings
        $response->assertSee('ORD-DIR-01', false);
        $response->assertSee('BK-DIR-MOCHI-NEW', false);
    }

    public function test_customers_directory_supports_search_and_pagination(): void
    {
        User::where('role', 'pelanggan')->delete();

        $admin = User::factory()->create(['role' => 'admin']);
        $package = ServicePackage::first() ?? ServicePackage::create([
            'name' => 'Grooming Cari',
            'slug' => 'grooming-cari',
            'service_type' => 'grooming',
            'price' => 75000,
            'is_active' => true,
        ]);

        for ($i = 1; $i <= 14; $i++) {
            User::factory()->create([
                'name' => "Pelanggan Paginasi {$i}",
                'email' => "paginasi{$i}@example.com",
                'username' => "paginasi_{$i}",
                'phone' => sprintf('0812000000%02d', $i),
                'role' => 'pelanggan',
            ]);
        }

        $target = User::factory()->create([
            'name' => 'Dina Target',
            'email' => 'dina.target@example.com',
            'username' => 'dina_target',
            'phone' => '087712349876',
            'role' => 'pelanggan',
        ]);
        Booking::create([
            'booking_code' => 'BK-SEARCH-PET',
            'user_id' => $target->id,
            'service_package_id' => $package->id,
            'customer_name' => $target->name,
            'customer_phone' => '087712349876',
            'pet_name' => 'KuroUnik',
            'pet_type' => 'kucing',
            'pet_weight' => 3.50,
            'booking_date' => '2026-12-01',
            'session_time' => '09:00',
            'service_method' => 'walk_in',
            'total_price' => 75000,
            'final_amount' => 75000,
            'payment_method' => 'pay_on_site',
            'payment_status' => 'unpaid',
            'status' => 'pending',
        ]);

        // Page 1 shows 12 items of 15 total
        $page1 = $this->actingAs($admin)->get(route('admin.customers.index'));
        $page1->assertOk();
        $page1->assertSee('dari <strong class="text-stone-700">15</strong> pelanggan', false);
        $page1->assertSee('page=2', false);

        // Search by pet name
        $byPet = $this->actingAs($admin)->get(route('admin.customers.index', ['search' => 'KuroUnik']));
        $byPet->assertOk();
        $byPet->assertSee('Dina Target', false);
        $byPet->assertDontSee('Pelanggan Paginasi 1', false);

        // Search by WhatsApp phone
        $byPhone = $this->actingAs($admin)->get(route('admin.customers.index', ['search' => '087712349876']));
        $byPhone->assertOk();
        $byPhone->assertSee('Dina Target', false);
        $byPhone->assertDontSee('Pelanggan Paginasi 2', false);

        // Search by email/username
        $byUsername = $this->actingAs($admin)->get(route('admin.customers.index', ['search' => 'dina_target']));
        $byUsername->assertOk();
        $byUsername->assertSee('Dina Target', false);
    }
}
