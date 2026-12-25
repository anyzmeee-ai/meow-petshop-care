<?php

namespace Tests\Feature;

use App\Models\Booking;
use App\Models\ServicePackage;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class BookingPaymentTest extends TestCase
{
    use RefreshDatabase;

    protected function createSamplePackage(): ServicePackage
    {
        return ServicePackage::create([
            'name' => 'Grooming Lengkap Mewah',
            'slug' => 'grooming-lengkap-mewah',
            'description' => 'Paket grooming lengkap anabul',
            'duration_label' => '60-90 menit',
            'service_type' => 'grooming',
            'price' => 120000,
            'is_active' => true,
        ]);
    }

    protected function createSampleBooking(array $attributes = []): Booking
    {
        $package = $this->createSamplePackage();

        return Booking::create(array_merge([
            'booking_code' => 'BK-TEST01',
            'service_package_id' => $package->id,
            'customer_name' => 'Rina Pelanggan',
            'customer_phone' => '081234567891',
            'pet_name' => 'Luna',
            'pet_type' => 'kucing',
            'pet_weight' => 3.5,
            'booking_date' => now()->addDays(2)->toDateString(),
            'session_time' => 'pagi',
            'service_method' => 'walk_in',
            'total_price' => 120000,
            'payment_method' => 'qris',
            'unique_code' => 250,
            'final_amount' => 120250,
            'payment_status' => 'unpaid',
            'status' => 'pending',
        ], $attributes));
    }

    public function test_customer_booking_with_pay_on_site_sets_correct_amounts_and_redirects(): void
    {
        $user = User::factory()->create(['role' => 'pelanggan']);
        $package = $this->createSamplePackage();

        $payload = [
            'service_package_id' => $package->id,
            'customer_name' => 'Rina Pelanggan',
            'customer_phone' => '081234567891',
            'pet_name' => 'Luna',
            'pet_type' => 'kucing',
            'pet_weight' => 3.5,
            'booking_date' => now()->addDays(2)->toDateString(),
            'session_time' => 'pagi',
            'service_method' => 'walk_in',
            'payment_method' => 'pay_on_site',
            'terms_accepted' => true,
        ];

        $response = $this->actingAs($user)->post(route('booking.post'), $payload);

        $response->assertRedirect(route('account.orders', ['tab' => 'bookings']));

        $booking = Booking::where('customer_name', 'Rina Pelanggan')->first();
        $this->assertNotNull($booking);
        $this->assertEquals('pay_on_site', $booking->payment_method);
        $this->assertEquals(0, $booking->unique_code);
        $this->assertEquals(120000, $booking->final_amount);
        $this->assertEquals('unpaid', $booking->payment_status);
        $this->assertEquals('pending', $booking->status);
    }

    public function test_customer_booking_with_transfer_generates_unique_code_and_redirects_to_payment_page(): void
    {
        $user = User::factory()->create(['role' => 'pelanggan']);
        $package = $this->createSamplePackage();

        $payload = [
            'service_package_id' => $package->id,
            'customer_name' => 'Budi Transfer',
            'customer_phone' => '081234567892',
            'pet_name' => 'Kuro',
            'pet_type' => 'kucing',
            'pet_weight' => 4.0,
            'booking_date' => now()->addDays(3)->toDateString(),
            'session_time' => 'siang',
            'service_method' => 'walk_in',
            'payment_method' => 'transfer',
            'terms_accepted' => true,
        ];

        $response = $this->actingAs($user)->post(route('booking.post'), $payload);

        $booking = Booking::where('customer_name', 'Budi Transfer')->first();
        $this->assertNotNull($booking);
        $this->assertEquals('transfer', $booking->payment_method);
        $this->assertGreaterThanOrEqual(100, $booking->unique_code);
        $this->assertLessThanOrEqual(999, $booking->unique_code);
        $this->assertEquals(120000 + $booking->unique_code, $booking->final_amount);

        $response->assertRedirect(route('bookings.payment', $booking->id));
    }

    public function test_json_booking_request_returns_payment_redirect_url(): void
    {
        $user = User::factory()->create(['role' => 'pelanggan']);
        $package = $this->createSamplePackage();

        $payload = [
            'service_package_id' => $package->id,
            'customer_name' => 'JSON Client',
            'customer_phone' => '081234567893',
            'pet_name' => 'Mimi',
            'pet_type' => 'kucing',
            'pet_weight' => 3.0,
            'booking_date' => now()->addDays(2)->toDateString(),
            'session_time' => 'pagi',
            'service_method' => 'walk_in',
            'payment_method' => 'qris',
            'terms_accepted' => true,
        ];

        $response = $this->actingAs($user)->postJson(route('booking.post'), $payload);

        $response->assertOk();
        $response->assertJsonStructure(['success', 'message', 'booking_code', 'booking', 'redirect_url']);
        $booking = Booking::where('customer_name', 'JSON Client')->first();
        $this->assertNotNull($booking);
        $response->assertJson([
            'redirect_url' => route('bookings.payment', $booking->id),
        ]);
    }

    public function test_customer_can_view_payment_instruction_page_for_their_booking(): void
    {
        $user = User::factory()->create(['role' => 'pelanggan']);
        $booking = $this->createSampleBooking(['user_id' => $user->id]);

        $response = $this->actingAs($user)->get(route('bookings.payment', $booking->id));

        $response->assertOk();
        $response->assertSee('BK-TEST01');
        $response->assertSee('120.250');
        $response->assertSee('250');
        $response->assertSee('Scan QRIS Resmi MEOW Pet Shop');
        $response->assertSee('Kirim Bukti Pembayaran');
    }

    public function test_visiting_payment_page_for_pay_on_site_redirects_to_orders_portal(): void
    {
        $user = User::factory()->create(['role' => 'pelanggan']);
        $booking = $this->createSampleBooking([
            'user_id' => $user->id,
            'payment_method' => 'pay_on_site',
        ]);

        $response = $this->actingAs($user)->get(route('bookings.payment', $booking->id));

        $response->assertRedirect(route('account.orders', ['tab' => 'bookings']));
    }

    public function test_paid_booking_redirects_away_from_payment_upload_and_rejects_new_proof(): void
    {
        Storage::fake('public');

        $user = User::factory()->create(['role' => 'pelanggan']);
        $booking = $this->createSampleBooking([
            'user_id' => $user->id,
            'payment_method' => 'qris',
            'payment_status' => 'paid',
            'status' => 'confirmed',
        ]);

        $this->actingAs($user)
            ->get(route('bookings.payment', $booking->id))
            ->assertRedirect(route('account.orders', ['tab' => 'bookings']));

        $this->actingAs($user)
            ->post(route('bookings.payment.upload', $booking->id), [
                'payment_proof' => UploadedFile::fake()->image('late.jpg', 400, 400),
            ])
            ->assertRedirect(route('account.orders', ['tab' => 'bookings']));

        $this->assertSame('paid', $booking->fresh()->payment_status);
    }

    public function test_customer_cannot_view_another_customers_booking_payment_page(): void
    {
        $owner = User::factory()->create(['role' => 'pelanggan']);
        $otherUser = User::factory()->create(['role' => 'pelanggan']);
        $booking = $this->createSampleBooking(['user_id' => $owner->id]);

        $response = $this->actingAs($otherUser)->get(route('bookings.payment', $booking->id));

        $response->assertForbidden();
    }

    public function test_customer_can_upload_payment_proof_for_booking(): void
    {
        Storage::fake('public');

        $user = User::factory()->create(['role' => 'pelanggan']);
        $booking = $this->createSampleBooking(['user_id' => $user->id]);

        $file = UploadedFile::fake()->image('struk_booking.jpg', 600, 800)->size(500);

        $response = $this->actingAs($user)->post(route('bookings.payment.upload', $booking->id), [
            'payment_proof' => $file,
        ]);

        $response->assertRedirect(route('bookings.payment', $booking->id));
        $response->assertSessionHas('status');

        $booking->refresh();
        $this->assertEquals('pending_verification', $booking->payment_status);
        $this->assertNotNull($booking->payment_proof);
        Storage::disk('public')->assertExists($booking->payment_proof);
    }

    public function test_uploading_new_booking_proof_deletes_old_file(): void
    {
        Storage::fake('public');

        $user = User::factory()->create(['role' => 'pelanggan']);
        $booking = $this->createSampleBooking(['user_id' => $user->id]);

        // Upload first file
        $firstFile = UploadedFile::fake()->image('proof1.png', 400, 400)->size(300);
        $this->actingAs($user)->post(route('bookings.payment.upload', $booking->id), [
            'payment_proof' => $firstFile,
        ]);

        $booking->refresh();
        $oldPath = $booking->payment_proof;
        Storage::disk('public')->assertExists($oldPath);

        // Upload second file
        $secondFile = UploadedFile::fake()->image('proof2.jpg', 500, 500)->size(400);
        $this->actingAs($user)->post(route('bookings.payment.upload', $booking->id), [
            'payment_proof' => $secondFile,
        ]);

        $booking->refresh();
        $newPath = $booking->payment_proof;
        $this->assertNotEquals($oldPath, $newPath);
        Storage::disk('public')->assertMissing($oldPath);
        Storage::disk('public')->assertExists($newPath);
    }

    public function test_admin_can_approve_booking_payment(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);
        $booking = $this->createSampleBooking([
            'payment_status' => 'pending_verification',
            'status' => 'pending',
            'payment_notes' => 'Catatan lama',
        ]);

        $response = $this->actingAs($admin)->post(route('admin.bookings.verify-payment', $booking->id));

        $response->assertRedirect();
        $response->assertSessionHas('status');

        $booking->refresh();
        $this->assertEquals('paid', $booking->payment_status);
        $this->assertEquals('confirmed', $booking->status);
        $this->assertNull($booking->payment_notes);
    }

    public function test_admin_can_reject_booking_payment_with_reason(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);
        $booking = $this->createSampleBooking([
            'payment_status' => 'pending_verification',
            'status' => 'pending',
        ]);

        $response = $this->actingAs($admin)->post(route('admin.bookings.reject-payment', $booking->id), [
            'payment_notes' => 'Struk tidak terbaca atau nominal tidak cocok',
        ]);

        $response->assertRedirect();
        $response->assertSessionHas('status');

        $booking->refresh();
        $this->assertEquals('rejected', $booking->payment_status);
        $this->assertEquals('Struk tidak terbaca atau nominal tidak cocok', $booking->payment_notes);
    }

    public function test_marking_booking_as_completed_auto_marks_it_as_paid(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);
        $booking = $this->createSampleBooking([
            'payment_method' => 'pay_on_site',
            'payment_status' => 'unpaid',
            'status' => 'in_progress',
        ]);

        $response = $this->actingAs($admin)->patch(route('admin.bookings.update-status', $booking->id), [
            'status' => 'completed',
        ]);

        $response->assertRedirect();
        $booking->refresh();
        $this->assertEquals('completed', $booking->status);
        $this->assertEquals('paid', $booking->payment_status);
    }

    public function test_non_admin_cannot_verify_or_reject_booking_payments(): void
    {
        $customer = User::factory()->create(['role' => 'pelanggan']);
        $booking = $this->createSampleBooking();

        $resVerify = $this->actingAs($customer)->post(route('admin.bookings.verify-payment', $booking->id));
        $resVerify->assertRedirect(route('home'));
        $resVerify->assertSessionHas('error');

        $resReject = $this->actingAs($customer)->post(route('admin.bookings.reject-payment', $booking->id), [
            'payment_notes' => 'Hack test',
        ]);
        $resReject->assertRedirect(route('home'));
        $resReject->assertSessionHas('error');
    }
}
