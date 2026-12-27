<?php

namespace Tests\Feature;

use App\Models\Booking;
use App\Models\HotelRoom;
use App\Models\ServicePackage;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class HotelRoomTest extends TestCase
{
    use RefreshDatabase;

    public function test_migration_seeds_default_rooms_and_restricts_staff(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);
        $superadmin = User::factory()->create(['role' => 'superadmin']);
        $staff = User::factory()->create(['role' => 'staff']);

        $this->assertSame(10, HotelRoom::count());
        $this->assertSame(5, HotelRoom::where('tier', 'vip')->count());
        $this->assertSame(5, HotelRoom::where('tier', 'standard')->count());

        foreach ([$admin, $superadmin] as $user) {
            $this->actingAs($user)
                ->get(route('admin.hotel-rooms.index'))
                ->assertOk()
                ->assertSee('V-01')
                ->assertSee('STD-01');
        }

        $this->actingAs($staff)
            ->get(route('admin.dashboard'))
            ->assertOk()
            ->assertDontSee('<span>Kandang Penitipan</span>', false);

        $this->actingAs($staff)->get(route('admin.hotel-rooms.index'))->assertForbidden();
        $this->actingAs($staff)->post(route('admin.hotel-rooms.store'), [])->assertForbidden();
    }

    public function test_admin_can_crud_rooms_and_assign_specific_room_without_double_booking(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);
        $customer = User::factory()->create(['role' => 'pelanggan']);
        $boardingPkg = ServicePackage::where('service_type', 'boarding')->firstOrFail();

        // Create room V-06
        $this->actingAs($admin)
            ->post(route('admin.hotel-rooms.store'), [
                'code' => 'v-06',
                'label' => 'VIP-06 Taman',
                'tier' => 'vip',
                'status' => 'active',
                'notes' => 'Dekat jendela',
            ])
            ->assertRedirect(route('admin.hotel-rooms.index'));

        $roomV06 = HotelRoom::where('code', 'V-06')->firstOrFail();
        $roomV02 = HotelRoom::where('code', 'V-02')->firstOrFail();

        // Maintenance room cannot be assigned
        $roomMaint = HotelRoom::where('code', 'STD-05')->firstOrFail();
        $this->actingAs($admin)
            ->put(route('admin.hotel-rooms.update', $roomMaint), [
                'code' => 'STD-05',
                'label' => 'Standard-05',
                'tier' => 'standard',
                'status' => 'maintenance',
                'notes' => 'Sterilisasi AC',
            ])
            ->assertRedirect(route('admin.hotel-rooms.index'));

        $booking1 = Booking::create([
            'booking_code' => 'BK-ROOM-01',
            'user_id' => $customer->id,
            'service_package_id' => $boardingPkg->id,
            'customer_name' => 'Risa',
            'customer_phone' => '081200001111',
            'pet_name' => 'MochiRoom',
            'pet_type' => 'kucing',
            'pet_weight' => 4.0,
            'booking_date' => now()->toDateString(),
            'check_out_date' => now()->addDays(2)->toDateString(),
            'session_time' => 'pagi',
            'duration_days' => 2,
            'duration_nights' => 2,
            'service_method' => 'walk_in',
            'total_price' => 150000,
            'final_amount' => 150000,
            'payment_method' => 'pay_on_site',
            'payment_status' => 'unpaid',
            'status' => 'pending',
        ]);

        // Reject maintenance room
        $this->actingAs($admin)
            ->patch(route('admin.bookings.update-status', $booking1), [
                'status' => 'confirmed',
                'hotel_room_id' => $roomMaint->id,
            ])
            ->assertSessionHasErrors('hotel_room_id');

        // Assign V-02 cleanly
        $this->actingAs($admin)
            ->patch(route('admin.bookings.update-status', $booking1), [
                'status' => 'confirmed',
                'hotel_room_id' => $roomV02->id,
            ])
            ->assertRedirect();

        $this->assertSame($roomV02->id, $booking1->fresh()->hotel_room_id);

        // Second overlapping booking cannot take V-02
        $booking2 = Booking::create([
            'booking_code' => 'BK-ROOM-02',
            'user_id' => $customer->id,
            'service_package_id' => $boardingPkg->id,
            'customer_name' => 'Budi',
            'customer_phone' => '081200002222',
            'pet_name' => 'OreoRoom',
            'pet_type' => 'kucing',
            'pet_weight' => 4.5,
            'booking_date' => now()->addDay()->toDateString(),
            'check_out_date' => now()->addDays(3)->toDateString(),
            'session_time' => 'pagi',
            'duration_days' => 2,
            'duration_nights' => 2,
            'service_method' => 'walk_in',
            'total_price' => 150000,
            'final_amount' => 150000,
            'payment_method' => 'pay_on_site',
            'payment_status' => 'unpaid',
            'status' => 'pending',
        ]);

        $this->actingAs($admin)
            ->patch(route('admin.bookings.update-status', $booking2), [
                'status' => 'confirmed',
                'hotel_room_id' => $roomV02->id,
            ])
            ->assertSessionHasErrors('hotel_room_id');

        // Dashboard reflects V-02 occupant and maintenance status on STD-05 (10 active rooms out of 11 total)
        $this->actingAs($admin)
            ->get(route('admin.dashboard'))
            ->assertOk()
            ->assertSee('MochiRoom')
            ->assertSee('/ 10 Kandang')
            ->assertSee('Rawat');

        // Deleting V-02 (has booking) switches to maintenance; deleting V-06 (unused) removes it
        $this->actingAs($admin)->delete(route('admin.hotel-rooms.destroy', $roomV02));
        $this->assertSame('maintenance', $roomV02->fresh()->status);

        $this->actingAs($admin)->delete(route('admin.hotel-rooms.destroy', $roomV06));
        $this->assertNull(HotelRoom::find($roomV06->id));
    }
}
