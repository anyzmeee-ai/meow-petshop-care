<?php

namespace App\Http\Controllers;

use App\Models\Booking;
use App\Models\Order;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class CustomerPortalController extends Controller
{
    /**
     * Display the customer portal with orders and booking schedule tabs.
     */
    public function index(Request $request): View
    {
        $user = Auth::user();
        $tab = $request->input('tab', 'orders');

        $orders = Order::with('items.product')
            ->where(function ($q) use ($user) {
                $q->where('user_id', $user->id);
                if (! empty($user->phone)) {
                    $q->orWhere('customer_phone', $user->phone);
                }
            })
            ->latest()
            ->get();

        $bookings = Booking::with('servicePackage')
            ->where(function ($q) use ($user) {
                $q->where('user_id', $user->id);
                if (! empty($user->phone)) {
                    $q->orWhere('customer_phone', $user->phone);
                }
            })
            ->latest()
            ->get();

        return view('pages.public.account.orders', compact('user', 'tab', 'orders', 'bookings'));
    }

    /**
     * Display the specified order details and payment instructions.
     */
    public function showOrder(Order $order): View
    {
        $user = Auth::user();

        // Authorize: customer must own the order or phone must match
        if ($order->user_id !== $user->id && (empty($user->phone) || $order->customer_phone !== $user->phone)) {
            abort(403, 'Anda tidak memiliki akses ke pesanan ini.');
        }

        $order->load('items.product');

        return view('pages.public.account.order-detail', compact('order', 'user'));
    }

    /**
     * Update customer profile data (username, email, phone, name, avatar).
     */
    public function updateProfile(Request $request): RedirectResponse
    {
        $user = Auth::user();

        $validated = $request->validate([
            'name' => 'required|string|max:100',
            'username' => 'nullable|string|max:50|unique:users,username,'.$user->id,
            'email' => 'required|email|max:150|unique:users,email,'.$user->id,
            'phone' => 'nullable|string|max:25',
            'avatar_file' => 'nullable|image|mimes:jpeg,jpg,png,webp|max:2048',
        ], [
            'name.required' => 'Nama lengkap wajib diisi.',
            'email.required' => 'Alamat email wajib diisi.',
            'email.email' => 'Format email tidak valid.',
            'email.unique' => 'Email ini sudah digunakan oleh akun lain.',
            'username.unique' => 'Username ini sudah digunakan oleh akun lain.',
            'avatar_file.image' => 'File foto profil harus berupa gambar.',
            'avatar_file.mimes' => 'Format foto profil yang didukung: JPG, PNG, WEBP.',
            'avatar_file.max' => 'Ukuran foto maksimal 2 MB.',
        ]);

        $user->name = $validated['name'];
        if (! empty($validated['username'])) {
            $user->username = $validated['username'];
        }
        $user->email = $validated['email'];
        $user->phone = $validated['phone'] ?? null;

        if ($request->hasFile('avatar_file')) {
            $path = $request->file('avatar_file')->store('avatars', 'public');
            $user->avatar = 'storage/'.$path;
        }

        $user->save();

        return redirect()->route('account.orders', ['tab' => 'profile'])
            ->with('status', 'Profil akun Anda berhasil diperbarui!');
    }
}
