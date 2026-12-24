<?php

namespace Tests\Feature;

use App\Models\Booking;
use App\Models\ServicePackage;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AdminVetServiceTest extends TestCase
{
    use RefreshDatabase;

    public function test_migration_seeds_four_vet_services_and_filter_works(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);

        $this->assertSame(4, ServicePackage::where('service_type', 'vet')->count());

        $this->actingAs($admin)
            ->get(route('admin.services.index', ['service_type' => 'vet']))
            ->assertOk()
            ->assertSee('Konsultasi & Pemeriksaan Umum')
            ->assertSee('Vaksinasi Lengkap')
            ->assertSee('Sterilisasi / Tindakan Medis')
            ->assertSee('Cek Darah & Lab')
            ->assertSee('Dokter Hewan & Vaksinasi', false);
    }

    public function test_admin_can_crud_vet_service_and_booking_uses_updated_db_price(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);
        $customer = User::factory()->create(['role' => 'pelanggan']);

        $this->actingAs($admin)
            ->post(route('admin.services.store'), [
                'name' => 'USG Kehamilan Anabul',
                'service_type' => 'vet',
                'price' => 210000,
                'description' => 'Pemeriksaan USG abdomen dan kehamilan.',
                'is_active' => '1',
            ])
            ->assertRedirect(route('admin.services.index'));

        $vetService = ServicePackage::where('name', 'USG Kehamilan Anabul')->first();
        $this->assertNotNull($vetService);
        $this->assertSame('vet', $vetService->service_type);
        $this->assertSame('Per Sesi / Kunjungan', $vetService->duration_label);

        $this->actingAs($admin)
            ->put(route('admin.services.update', $vetService), [
                'name' => 'USG Kehamilan Anabul Plus',
                'service_type' => 'vet',
                'price' => 240000,
                'duration_label' => 'Per Tindakan',
                'description' => 'Pemeriksaan USG abdomen lengkap.',
                'is_active' => '1',
            ])
            ->assertRedirect(route('admin.services.index'));

        $this->get(route('booking'))
            ->assertOk()
            ->assertSee('USG Kehamilan Anabul Plus')
            ->assertSee('240.000');

        $this->actingAs($customer)
            ->post(route('booking.post'), [
                'service_type' => 'vet',
                'selected_vet_package' => (string) $vetService->id,
                'pet_name' => 'Mochi',
                'pet_type' => 'kucing',
                'customer_name' => 'Risa Test',
                'customer_phone' => '081234567890',
                'booking_date' => now()->addDays(2)->toDateString(),
                'booking_slot' => 'Pagi 09:00 WIB',
                'payment_method' => 'cod',
                'terms_accepted' => '1',
            ])
            ->assertRedirect();

        $booking = Booking::where('pet_name', 'Mochi')->latest('id')->first();
        $this->assertNotNull($booking);
        $this->assertSame($vetService->id, $booking->service_package_id);
        $this->assertSame(240000, (int) $booking->total_price);

        $this->actingAs($admin)
            ->delete(route('admin.services.destroy', $vetService))
            ->assertRedirect(route('admin.services.index'));

        // Has booking history, so it is archived (is_active = false)
        $this->assertFalse((bool) $vetService->fresh()->is_active);
    }
}
