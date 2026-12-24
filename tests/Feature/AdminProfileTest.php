<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class AdminProfileTest extends TestCase
{
    use RefreshDatabase;

    public function test_settings_page_can_be_rendered(): void
    {
        $admin = User::factory()->create([
            'role' => 'admin',
            'name' => 'Admin MEOW Test',
        ]);

        $response = $this->actingAs($admin)->get(route('admin.settings.index'));

        $response->assertStatus(200);
        $response->assertSee('Pengaturan Akun', false);
        $response->assertSee('Biodata & Data Diri Akun', false);
        $response->assertSee('Perbarui nama lengkap, email, dan nomor telepon kontak Anda.', false);
        $response->assertSee('Username bersifat permanen dan tidak dapat diubah.', false);
        $response->assertSee('bg-slate-100 text-slate-500 cursor-not-allowed', false);
        $response->assertSee('Nomor Telepon / WA Pribadi', false);
        $response->assertSee('Maksimal 2MB', false);
        $response->assertDontSee('Maksimal 3MB', false);
        $response->assertSee('Minimal 8 karakter', false);
        $response->assertDontSee('Minimal 6 karakter', false);
        $response->assertSee('Keamanan & Ganti Kata Sandi', false);
        $response->assertSee('Admin MEOW Test', false);
    }

    public function test_admin_can_update_profile_biodata(): void
    {
        Storage::fake('public');

        $admin = User::factory()->create([
            'role' => 'admin',
            'name' => 'Nama Lama',
            'email' => 'lama@meow.test',
            'username' => 'admin_lama',
        ]);

        $file = UploadedFile::fake()->image('avatar.jpg', 200, 200);

        $response = $this->actingAs($admin)->put(route('admin.settings.profile'), [
            'name' => 'Nama Baru Admin',
            'email' => 'baru@meow.test',
            'username' => 'admin_baru',
            'phone' => '081234567890',
            'bio' => 'Manajer Operasional Toko',
            'avatar_file' => $file,
        ]);

        $response->assertRedirect();
        $response->assertSessionHas('status');

        $admin->refresh();
        $this->assertSame('Nama Baru Admin', $admin->name);
        $this->assertSame('baru@meow.test', $admin->email);
        $this->assertSame('admin_lama', $admin->username);
        $this->assertSame('081234567890', $admin->phone);
        $this->assertSame('Manajer Operasional Toko', $admin->bio);
        $this->assertNotNull($admin->avatar);
    }

    public function test_admin_profile_rejects_avatar_over_2mb_and_password_under_8_chars(): void
    {
        Storage::fake('public');

        $admin = User::factory()->create([
            'role' => 'admin',
            'password' => Hash::make('old-password-123'),
        ]);

        $oversizedAvatar = UploadedFile::fake()->image('avatar-big.jpg', 200, 200)->size(2500);
        $this->actingAs($admin)->put(route('admin.settings.profile'), [
            'name' => $admin->name,
            'email' => $admin->email,
            'avatar_file' => $oversizedAvatar,
        ])->assertSessionHasErrors('avatar_file');

        $this->actingAs($admin)->put(route('admin.settings.password'), [
            'current_password' => 'old-password-123',
            'password' => '1234567',
            'password_confirmation' => '1234567',
        ])->assertSessionHasErrors('password');
    }

    public function test_admin_can_update_password(): void
    {
        $admin = User::factory()->create([
            'role' => 'admin',
            'password' => Hash::make('old-password-123'),
        ]);

        $response = $this->actingAs($admin)->put(route('admin.settings.password'), [
            'current_password' => 'old-password-123',
            'password' => 'new-password-456',
            'password_confirmation' => 'new-password-456',
        ]);

        $response->assertRedirect();
        $response->assertSessionHas('status');

        $admin->refresh();
        $this->assertTrue(Hash::check('new-password-456', $admin->password));
    }

    public function test_admin_cannot_update_password_with_incorrect_current_password(): void
    {
        $admin = User::factory()->create([
            'role' => 'admin',
            'password' => Hash::make('correct-password'),
        ]);

        $response = $this->actingAs($admin)->put(route('admin.settings.password'), [
            'current_password' => 'wrong-password',
            'password' => 'new-password-456',
            'password_confirmation' => 'new-password-456',
        ]);

        $response->assertRedirect();
        $response->assertSessionHasErrors(['current_password']);

        $admin->refresh();
        $this->assertTrue(Hash::check('correct-password', $admin->password));
    }
}
