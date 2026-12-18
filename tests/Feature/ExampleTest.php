<?php

namespace Tests\Feature;

// use Illuminate\Foundation\Testing\RefreshDatabase;
use App\Models\User;
use Tests\TestCase;

class ExampleTest extends TestCase
{
    /**
     * A basic test example.
     */
    public function test_the_application_returns_a_successful_response(): void
    {
        $response = $this->get('/');

        $response->assertStatus(200);
    }

    public function test_blog_page_returns_a_successful_response(): void
    {
        $response = $this->get('/blog');

        $response->assertStatus(200);
    }

    public function test_catalog_page_returns_a_successful_response(): void
    {
        $response = $this->get('/catalog');

        $response->assertStatus(200);
        $response->assertSee('Pilihan Nutrisi, Obat & Perlengkapan Anabul Terbaik', false);
    }

    public function test_booking_page_returns_a_successful_response(): void
    {
        $response = $this->get('/booking');

        $response->assertStatus(200);
        $response->assertSee('Pilih Jenis Layanan Utama', false);
    }

    public function test_booking_can_be_stored_into_database(): void
    {
        $response = $this->post(route('booking.post'), [
            'owner_name' => 'Aditya Pratama',
            'owner_phone' => '081234567890',
            'pet_name' => 'Choki',
            'pet_type' => 'kucing',
            'booking_date' => now()->addDays(2)->toDateString(),
            'booking_slot' => 'Pagi 09:00 WIB',
            'service_type' => 'grooming',
            'terms_accepted' => true,
        ]);

        $response->assertRedirect();
        $this->assertDatabaseHas('bookings', [
            'customer_name' => 'Aditya Pratama',
            'pet_name' => 'Choki',
            'pet_type' => 'kucing',
        ]);
    }

    public function test_user_can_logout_successfully(): void
    {
        $user = User::first();
        $response = $this->actingAs($user)->post(route('logout'));

        $response->assertRedirect(route('home'));
        $this->assertGuest();
    }
}
