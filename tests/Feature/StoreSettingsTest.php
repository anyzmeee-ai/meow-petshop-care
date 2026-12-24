<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\Order;
use App\Models\Product;
use App\Models\Setting;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class StoreSettingsTest extends TestCase
{
    use RefreshDatabase;

    private function createUserWithRole(string $role, string $emailPrefix = 'user'): User
    {
        return User::factory()->create([
            'role' => $role,
            'email' => $emailPrefix.'-'.uniqid().'@example.com',
        ]);
    }

    public function test_only_super_admin_sees_store_settings_tabs(): void
    {
        $superAdmin = $this->createUserWithRole('superadmin', 'super');
        $admin = $this->createUserWithRole('admin', 'admin');
        $staff = $this->createUserWithRole('staff', 'staff');

        $this->actingAs($superAdmin)
            ->get(route('admin.settings.index'))
            ->assertOk()
            ->assertSee('Akun Saya')
            ->assertSee('Profil & Toko', false)
            ->assertSee('Pembayaran')
            ->assertSee('Pengiriman & Layanan', false);

        foreach ([$admin, $staff] as $nonSuper) {
            $this->actingAs($nonSuper)
                ->get(route('admin.settings.index', ['tab' => 'store']))
                ->assertOk()
                ->assertSee('Akun Saya')
                ->assertDontSee('Profil & Toko', false)
                ->assertDontSee('Pengiriman & Layanan', false)
                ->assertDontSee('Simpan Profil & Toko', false);
        }
    }

    public function test_non_super_admin_and_guests_cannot_update_store_settings(): void
    {
        $admin = $this->createUserWithRole('admin', 'admin');
        $staff = $this->createUserWithRole('staff', 'staff');

        $routes = [
            route('admin.settings.store.profile'),
            route('admin.settings.store.payment'),
            route('admin.settings.store.shipping'),
        ];

        foreach ($routes as $url) {
            $this->put($url, [])->assertRedirect(route('login'));
        }

        foreach ($routes as $url) {
            $this->actingAs($admin)->put($url, [])->assertForbidden();
            $this->actingAs($staff)->put($url, [])->assertForbidden();
        }
    }

    public function test_store_setting_helper_falls_back_caches_and_refreshes_on_update(): void
    {
        Setting::flushCache();

        $this->assertSame(config('store.name'), store_setting('name', config('store.name')));
        $this->assertSame('fallback-value', store_setting('non_existent_key', 'fallback-value'));

        $superAdmin = $this->createUserWithRole('superadmin', 'super');

        $response = $this->actingAs($superAdmin)->put(route('admin.settings.store.profile'), [
            'name' => 'MEOW Pet Care Baru',
            'tagline' => 'Tagline Baru Toko',
            'address_full' => 'Jl. Jenderal Soedirman No. 99 Purwokerto',
            'email' => 'halo@meowbaru.id',
            'whatsapp_number' => '0812-3456-7899',
            'phone_display' => '0812-3456-7899',
            'maps_url' => 'https://maps.google.com/?q=-7.42,109.23',
            'store_lat' => '-7.4200',
            'store_lng' => '109.2300',
            'open_hours' => 'Setiap Hari 08.00 - 21.00 WIB',
            'store_is_open' => '1',
            'lead_vet_name' => 'drh. Budi Santoso',
            'lead_vet_hours' => 'Praktik: 10.00 - 18.00 WIB',
            'hotel_rooms_list' => 'V-01, V-02, STD-01',
            'low_stock_threshold' => '8',
        ]);

        $response->assertRedirect(route('admin.settings.index', ['tab' => 'store']));
        $response->assertSessionHas('status');

        $this->assertTrue(Cache::has(Setting::CACHE_KEY));
        $this->assertSame('MEOW Pet Care Baru', store_setting('name'));
        $this->assertSame('6281234567899', store_setting('whatsapp_number'));
        $this->assertSame('BS', config('store.lead_vet_initials'));
        $this->assertCount(3, config('store.hotel_rooms'));
        $this->assertSame(8, config('store.low_stock_threshold'));

        $category = Category::create(['name' => 'Pakan', 'slug' => 'pakan']);
        Product::create([
            'category_id' => $category->id,
            'name' => 'Pakan Stok Menipis',
            'slug' => 'pakan-stok-menipis',
            'description' => 'Test product',
            'price' => 45000,
            'stock' => 7,
            'is_active' => true,
        ]);

        $this->actingAs($superAdmin)
            ->get(route('admin.dashboard'))
            ->assertOk()
            ->assertSee('drh. Budi Santoso')
            ->assertSee('BS')
            ->assertSee('/ 3 Kamar')
            ->assertSee('Stok < 8 pcs (perlu restock)');

        $this->get(route('home'))
            ->assertOk()
            ->assertSee('MEOW Pet Care Baru')
            ->assertSee('6281234567899');
    }

    public function test_super_admin_can_upload_qris_image_and_it_validates_size(): void
    {
        Storage::fake('public');
        $superAdmin = $this->createUserWithRole('superadmin', 'super');

        $oversized = UploadedFile::fake()->image('qris-big.png')->size(2049);

        $this->actingAs($superAdmin)
            ->put(route('admin.settings.store.payment'), [
                'payment_qris_image' => $oversized,
                'payment_proof_deadline_hours' => 24,
            ])
            ->assertSessionHasErrors('payment_qris_image');

        $validFile = UploadedFile::fake()->image('qris-new.png', 300, 300)->size(500);

        $this->actingAs($superAdmin)
            ->put(route('admin.settings.store.payment'), [
                'payment_qris_enabled' => '1',
                'payment_bank_enabled' => '1',
                'payment_cod_enabled' => '1',
                'payment_qris_image' => $validFile,
                'payment_bank_name' => 'Mandiri',
                'payment_bank_account_number' => '9988776655',
                'payment_bank_account_holder' => 'MEOW Care Official',
                'payment_proof_deadline_hours' => 12,
            ])
            ->assertRedirect(route('admin.settings.index', ['tab' => 'payment']));

        $savedPath = (string) store_setting('payment_qris_image');
        $this->assertStringStartsWith('storage/qris/', $savedPath);
        Storage::disk('public')->assertExists(str_replace('storage/', '', $savedPath));

        $customer = $this->createUserWithRole('pelanggan', 'cust');
        $order = Order::create([
            'order_code' => 'ORD-TESTQR',
            'user_id' => $customer->id,
            'customer_name' => 'Pelanggan Uji',
            'customer_phone' => '081200001111',
            'delivery_method' => 'pickup',
            'shipping_cost' => 0,
            'total_amount' => 50000,
            'unique_code' => 0,
            'final_amount' => 50000,
            'payment_method' => 'qris',
            'payment_status' => 'unpaid',
            'status' => 'pending',
        ]);

        $this->actingAs($customer)
            ->get(route('orders.payment', $order->id))
            ->assertOk()
            ->assertSee($savedPath);
    }

    public function test_checkout_respects_dynamic_shipping_fee_and_unique_code_toggle(): void
    {
        $superAdmin = $this->createUserWithRole('superadmin', 'super');
        $customer = $this->createUserWithRole('pelanggan', 'buyer');

        $this->actingAs($superAdmin)->put(route('admin.settings.store.shipping'), [
            'shipping_courier_enabled' => '1',
            'shipping_pickup_enabled' => '1',
            'shipping_flat_fee' => 22000,
            'shipping_coverage_area' => 'Banyumas Kota',
            'service_pickup_enabled' => '1',
            'service_pickup_area' => 'Purwokerto Raya',
            'service_pickup_fee_note' => 'Dihitung per kilometer.',
            'booking_terms_text' => 'Wajib sehat.',
        ])->assertRedirect(route('admin.settings.index', ['tab' => 'shipping']));

        $this->actingAs($superAdmin)->put(route('admin.settings.store.payment'), [
            'payment_qris_enabled' => '1',
            'payment_bank_enabled' => '1',
            'payment_cod_enabled' => '1',
            'payment_proof_deadline_hours' => 24,
            // payment_unique_code_enabled intentionally omitted (unchecked => disabled)
        ])->assertRedirect(route('admin.settings.index', ['tab' => 'payment']));

        $category = Category::create(['name' => 'Aksesoris', 'slug' => 'aksesoris-uji']);
        $product = Product::create([
            'category_id' => $category->id,
            'name' => 'Kalung Kucing',
            'slug' => 'kalung-kucing-uji',
            'description' => 'Kalung uji',
            'price' => 30000,
            'stock' => 10,
            'is_active' => true,
        ]);

        $this->actingAs($customer)
            ->get(route('checkout.index'))
            ->assertOk()
            ->assertSee('Rp 22.000')
            ->assertSee('Banyumas Kota');

        $this->actingAs($customer)->post(route('checkout.store'), [
            'customer_name' => 'Pembeli Uji',
            'customer_phone' => '081234560000',
            'delivery_method' => 'delivery',
            'shipping_address' => 'Jl. Merdeka No. 1 Purwokerto',
            'payment_method' => 'qris',
            'items' => [
                ['id' => $product->id, 'quantity' => 2],
            ],
        ])->assertRedirect();

        $order = Order::where('customer_name', 'Pembeli Uji')->latest('id')->first();
        $this->assertNotNull($order);
        $this->assertSame(22000, (int) $order->shipping_cost);
        $this->assertSame(82000, (int) $order->total_amount);
        $this->assertSame(0, (int) $order->unique_code);
        $this->assertSame(82000, (int) $order->final_amount);
    }
}
