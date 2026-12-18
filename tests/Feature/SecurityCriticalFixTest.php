<?php

namespace Tests\Feature;

use App\Models\Order;
use App\Models\User;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class SecurityCriticalFixTest extends TestCase
{
    public function test_superadmin_status_comes_from_role_not_username_or_email(): void
    {
        $impostor = new User([
            'name' => 'Peniru',
            'username' => 'superadmin',
            'email' => 'superadmin@meowpetshop.com',
            'role' => 'pelanggan',
        ]);

        $this->assertFalse($impostor->isSuperAdmin());
        $this->assertFalse($impostor->isAdmin());

        $realSuperadmin = new User(['role' => 'superadmin']);

        $this->assertTrue($realSuperadmin->isSuperAdmin());
        $this->assertTrue($realSuperadmin->isAdmin());
    }

    public function test_register_rejects_reserved_username_and_email(): void
    {
        $this->post(route('register.post'), [
            'name' => 'Peniru',
            'email' => 'peniru@example.com',
            'username' => 'SuperAdmin',
            'password' => 'rahasia123',
            'password_confirmation' => 'rahasia123',
        ])->assertSessionHasErrors('username');

        $this->post(route('register.post'), [
            'name' => 'Peniru',
            'email' => 'superadmin@meowpetshop.com',
            'username' => 'peniru',
            'password' => 'rahasia123',
            'password_confirmation' => 'rahasia123',
        ])->assertSessionHasErrors('email');

        $this->assertDatabaseMissing('users', ['username' => 'SuperAdmin']);
    }

    public function test_customer_cannot_access_another_customers_order_by_matching_phone(): void
    {
        $victim = User::factory()->create([
            'role' => 'pelanggan',
            'phone' => '081200001111',
        ]);
        $attacker = User::factory()->create([
            'role' => 'pelanggan',
            'phone' => '081200001111',
        ]);

        $order = Order::create([
            'order_code' => 'ORD-SECURITY-01',
            'user_id' => $victim->id,
            'customer_name' => $victim->name,
            'customer_phone' => '081200001111',
            'delivery_method' => 'pickup',
            'shipping_cost' => 0,
            'total_amount' => 50000,
            'final_amount' => 50123,
            'unique_code' => 123,
            'payment_method' => 'qris',
            'payment_status' => 'unpaid',
            'status' => 'pending',
        ]);

        $this->actingAs($attacker)
            ->get(route('account.orders.show', $order->order_code))
            ->assertForbidden();

        $this->actingAs($attacker)
            ->get(route('orders.payment', $order->id))
            ->assertForbidden();

        $this->actingAs($attacker)
            ->get(route('account.orders'))
            ->assertOk()
            ->assertDontSee('ORD-SECURITY-01');
    }

    public function test_seeded_superadmin_has_superadmin_role(): void
    {
        $superadmin = User::where('username', 'superadmin')->first();

        $this->assertNotNull($superadmin);
        $this->assertSame('superadmin', $superadmin->role);
        $this->assertTrue($superadmin->isSuperAdmin());
        $this->assertFalse(Hash::check('password123', $superadmin->password));
    }
}
