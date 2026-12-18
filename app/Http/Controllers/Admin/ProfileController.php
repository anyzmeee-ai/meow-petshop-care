<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\View\View;

class ProfileController extends Controller
{
    /**
     * Display the admin profile & settings page.
     */
    public function index(): View
    {
        $user = Auth::user() ?? User::whereIn('role', ['admin', 'superadmin'])->first() ?? User::first();

        return view('pages.admin.profile', compact('user'));
    }

    /**
     * Update account biodata and profile photo.
     */
    public function updateProfile(Request $request): RedirectResponse
    {
        $user = Auth::user() ?? User::first();

        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => ['required', 'email', 'max:255', 'unique:users,email,'.$user->id, User::reservedEmailRule($user->email)],
            'username' => ['nullable', 'string', 'max:50', 'unique:users,username,'.$user->id, User::reservedUsernameRule($user->username)],
            'phone' => 'nullable|string|max:25',
            'bio' => 'nullable|string|max:500',
            'avatar_file' => 'nullable|image|mimes:jpeg,png,jpg,webp|max:3072',
        ], [
            'name.required' => 'Nama lengkap wajib diisi.',
            'email.required' => 'Alamat email wajib diisi.',
            'email.email' => 'Format email tidak valid.',
            'email.unique' => 'Email ini sudah digunakan oleh akun lain.',
            'username.unique' => 'Username ini sudah digunakan oleh akun lain.',
            'avatar_file.image' => 'File foto profil harus berupa gambar.',
            'avatar_file.mimes' => 'Format foto profil yang didukung: JPG, PNG, WEBP.',
            'avatar_file.max' => 'Ukuran foto profil maksimal 3MB.',
        ]);

        $user->name = $validated['name'];
        $user->email = $validated['email'];
        $user->username = $validated['username'] ?? null;
        $user->phone = $validated['phone'] ?? null;
        $user->bio = $validated['bio'] ?? null;

        if ($request->hasFile('avatar_file')) {
            $path = $request->file('avatar_file')->store('avatars', 'public');
            $user->avatar = 'storage/'.$path;
        }

        $user->save();

        return back()->with('status', 'Biodata profil dan informasi akun berhasil diperbarui!');
    }

    /**
     * Update account password.
     */
    public function updatePassword(Request $request): RedirectResponse
    {
        $user = Auth::user() ?? User::first();

        $request->validate([
            'current_password' => 'required|string',
            'password' => 'required|string|min:6|confirmed',
        ], [
            'current_password.required' => 'Kata sandi saat ini wajib diisi.',
            'password.required' => 'Kata sandi baru wajib diisi.',
            'password.min' => 'Kata sandi baru minimal harus 6 karakter.',
            'password.confirmed' => 'Konfirmasi kata sandi baru tidak cocok.',
        ]);

        if (! Hash::check($request->current_password, $user->password)) {
            return back()->withErrors(['current_password' => 'Kata sandi saat ini tidak sesuai.'])->withInput();
        }

        $user->password = Hash::make($request->password);
        $user->save();

        return back()->with('status', 'Kata sandi akun berhasil diperbarui dengan aman!');
    }

    /**
     * Remove custom profile photo and revert to initials.
     */
    public function deleteAvatar(): RedirectResponse
    {
        $user = Auth::user() ?? User::first();
        $user->avatar = null;
        $user->save();

        return back()->with('status', 'Foto profil berhasil dihapus. Akun sekarang menggunakan avatar inisial.');
    }
}
