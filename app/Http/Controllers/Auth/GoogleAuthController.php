<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;
use Laravel\Socialite\Facades\Socialite;
use Throwable;

class GoogleAuthController extends Controller
{
    /**
     * Redirect the user to the Google authentication page.
     */
    public function redirect(): RedirectResponse
    {
        return Socialite::driver('google')->redirect();
    }

    /**
     * Obtain the user information from Google and authenticate.
     */
    public function callback(): RedirectResponse
    {
        try {
            $googleUser = Socialite::driver('google')->user();

            if (! $googleUser || ! $googleUser->getEmail()) {
                return redirect()->route('login')->with('error', 'Gagal mendapatkan data akun dari Google. Silakan coba kembali.');
            }

            $user = User::where('email', $googleUser->getEmail())->first();

            if ($user) {
                $user->update([
                    'google_id' => $googleUser->getId(),
                    'avatar' => $googleUser->getAvatar() ?? $user->avatar,
                    'name' => $user->name ?: ($googleUser->getName() ?: explode('@', $googleUser->getEmail())[0]),
                ]);

                // Pastikan user biasa tetap ber-role pelanggan (tidak mengubah akun admin yang dibuat manual)
                if (! $user->isAdmin()) {
                    $user->update(['role' => 'pelanggan']);
                }
            } else {
                $user = User::create([
                    'email' => $googleUser->getEmail(),
                    'name' => $googleUser->getName() ?: explode('@', $googleUser->getEmail())[0],
                    'google_id' => $googleUser->getId(),
                    'avatar' => $googleUser->getAvatar(),
                    'role' => 'pelanggan',
                    'email_verified_at' => now(),
                ]);
            }

            Auth::login($user, true);
            request()->session()->regenerate();

            // Jika akun merupakan admin (dibuat manual), arahkan ke admin dashboard
            if ($user->isAdmin()) {
                return redirect()->route('admin.dashboard')->with('status', 'Selamat datang kembali, '.$user->name.'! Berhasil masuk ke Admin Panel.');
            }

            // Pengguna Google umum ber-role pelanggan, diarahkan ke beranda toko
            return redirect()->route('home')->with('status', 'Selamat datang, '.$user->name.'! Berhasil masuk ke akun MEOW Pet Shop.');
        } catch (Throwable $e) {
            Log::error('Google OAuth Error: '.$e->getMessage(), [
                'exception' => $e,
            ]);

            return redirect()->route('login')->with('error', 'Gagal masuk menggunakan akun Google. Silakan coba kembali.');
        }
    }
}
