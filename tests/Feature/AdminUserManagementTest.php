<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class AdminUserManagementTest extends TestCase
{
    /**
     * Test superadmin can view account management page with stats and users list.
     */
    public function test_superadmin_can_view_account_management_page(): void
    {
        $superadmin = User::firstOrCreate(
            ['username' => 'superadmin'],
            [
                'name' => 'Super Administrator',
                'email' => 'superadmin@meowpetshop.com',
                'password' => Hash::make('password123'),
                'role' => 'superadmin',
            ]
        );

        $response = $this->actingAs($superadmin)->get(route('admin.users.index'));

        $response->assertStatus(200);
        $response->assertSee('Kelola Akun', false);
        $response->assertSee('Total Akun', false);
        $response->assertSee('Tambah Akun Baru', false);
        $response->assertSee('Super Administrator', false);
        $response->assertSee('ID Akun: '.$superadmin->formatted_id, false);
        $response->assertSee('id="theme-toggle-btn"', false);
        $response->assertSee('overflow-x-auto', false);
        $response->assertSee('max-w-[220px] truncate', false);
        $response->assertSee('whitespace-nowrap', false);
        $response->assertSee('WIB', false);
    }

    /**
     * Test superadmin sidebar menu is rendered for superadmin.
     */
    public function test_superadmin_sidebar_is_visible_for_superadmin(): void
    {
        $superadmin = User::firstOrCreate(
            ['username' => 'superadmin'],
            [
                'name' => 'Super Administrator',
                'email' => 'superadmin@meowpetshop.com',
                'password' => Hash::make('password123'),
                'role' => 'superadmin',
            ]
        );

        $response = $this->actingAs($superadmin)->get(route('admin.dashboard'));

        $response->assertStatus(200);
        $response->assertSeeInOrder([
            'Master Data',
            'Pelanggan & Anabul',
            'Pengaturan & Sistem',
            'Kelola Akun',
            'Pengaturan',
        ], false);
        $response->assertSee(route('admin.users.index'), false);
        $response->assertDontSee('>Superadmin</p>', false);
    }

    /**
     * Test non-superadmin users get 403 forbidden when trying to access user management.
     */
    public function test_non_superadmin_gets_forbidden_when_accessing_account_management(): void
    {
        $regularAdmin = User::firstOrCreate(
            ['email' => 'regularadmin_test@meowpetshop.com'],
            [
                'name' => 'Regular Admin Toko',
                'username' => 'regular_admin_test',
                'password' => Hash::make('password123'),
                'role' => 'admin',
            ]
        );

        $response = $this->actingAs($regularAdmin)->get(route('admin.users.index'));

        $response->assertStatus(403);
    }

    /**
     * Test superadmin can create a new user account.
     */
    public function test_superadmin_can_create_a_new_user(): void
    {
        $superadmin = User::where('username', 'superadmin')->first()
            ?? User::where('email', 'superadmin@meowpetshop.com')->first();
        $this->actingAs($superadmin);

        $uniqueEmail = 'staff_baru_'.rand(1000, 9999).'@meowpetshop.com';
        $uniqueUsername = 'staff_baru_'.rand(1000, 9999);

        $response = $this->post(route('admin.users.store'), [
            'name' => 'Budi Santoso Staff',
            'username' => $uniqueUsername,
            'email' => $uniqueEmail,
            'password' => 'password123',
            'role' => 'staff',
        ]);

        $response->assertRedirect(route('admin.users.index'));
        $this->assertDatabaseHas('users', [
            'name' => 'Budi Santoso Staff',
            'username' => $uniqueUsername,
            'email' => $uniqueEmail,
            'role' => 'staff',
        ]);
    }

    /**
     * Test superadmin can update an existing user account.
     */
    public function test_superadmin_can_update_a_user(): void
    {
        $superadmin = User::where('username', 'superadmin')->first()
            ?? User::where('email', 'superadmin@meowpetshop.com')->first();
        $this->actingAs($superadmin);

        $targetUser = User::firstOrCreate(
            ['email' => 'edit_target_test@meowpetshop.com'],
            [
                'name' => 'Akun Lama Belum Diedit',
                'username' => 'akun_lama_test',
                'password' => Hash::make('password123'),
                'role' => 'pelanggan',
            ]
        );

        $response = $this->put(route('admin.users.update', $targetUser), [
            'name' => 'Akun Sudah Diperbarui Superadmin',
            'username' => 'akun_diedit_superadmin',
            'email' => 'edit_target_test@meowpetshop.com',
            'role' => 'staff',
            'password' => '', // keep password unchanged
        ]);

        $response->assertRedirect(route('admin.users.index'));
        $this->assertDatabaseHas('users', [
            'id' => $targetUser->id,
            'name' => 'Akun Sudah Diperbarui Superadmin',
            'username' => 'akun_diedit_superadmin',
            'role' => 'staff',
        ]);
    }

    /**
     * Test superadmin can delete a user account.
     */
    public function test_superadmin_can_delete_a_user(): void
    {
        $superadmin = User::where('username', 'superadmin')->first()
            ?? User::where('email', 'superadmin@meowpetshop.com')->first();
        $this->actingAs($superadmin);

        $userToDelete = User::create([
            'name' => 'Akun Dihapus Segera',
            'username' => 'delete_me_'.rand(1000, 9999),
            'email' => 'delete_me_'.rand(1000, 9999).'@test.com',
            'password' => Hash::make('password123'),
            'role' => 'pelanggan',
        ]);

        $response = $this->delete(route('admin.users.destroy', $userToDelete));

        $response->assertRedirect(route('admin.users.index'));
        $this->assertDatabaseMissing('users', [
            'id' => $userToDelete->id,
        ]);
    }

    /**
     * Test superadmin cannot delete their own active account.
     */
    public function test_superadmin_cannot_delete_own_active_account(): void
    {
        $superadmin = User::where('username', 'superadmin')->first()
            ?? User::where('email', 'superadmin@meowpetshop.com')->first();
        $this->actingAs($superadmin);

        $response = $this->delete(route('admin.users.destroy', $superadmin));

        $response->assertSessionHasErrors('error');
        $this->assertDatabaseHas('users', [
            'id' => $superadmin->id,
        ]);
    }

    /**
     * Test user search and role filtering.
     */
    public function test_user_filtering_by_role_and_search(): void
    {
        $superadmin = User::where('username', 'superadmin')->first()
            ?? User::where('email', 'superadmin@meowpetshop.com')->first();
        $this->actingAs($superadmin);

        // Filter by role staff
        $responseRole = $this->get(route('admin.users.index', ['role' => 'staff']));
        $responseRole->assertStatus(200);

        // Search by keyword
        $responseSearch = $this->get(route('admin.users.index', ['search' => 'Super Administrator']));
        $responseSearch->assertStatus(200);
        $responseSearch->assertSee('Super Administrator', false);
    }
}
