<?php

namespace Tests\Feature;

use App\Models\User;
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
        $response->assertSee('Dashboard Ringkasan', false);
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
}
