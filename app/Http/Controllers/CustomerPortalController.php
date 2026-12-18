<?php

namespace App\Http\Controllers;

use App\Models\Booking;
use App\Models\Order;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\View\View;

class CustomerPortalController extends Controller
{
    /**
     * Display the customer portal with orders, bookings, profile, and security tabs.
     */
    public function index(Request $request): View
    {
        $user = Auth::user();

        $tabInput = $request->input('tab', 'orders');
        $tab = is_string($tabInput) && in_array($tabInput, ['profile', 'security', 'orders', 'bookings'], true)
            ? $tabInput
            : 'orders';

        $bookingStatusInput = $request->input('status', 'all');
        $bookingStatusRaw = is_string($bookingStatusInput) ? strtolower(trim($bookingStatusInput)) : 'all';
        $bookingStatus = match ($bookingStatusRaw) {
            'pending', 'menunggu' => 'pending',
            'confirmed', 'dikonfirmasi' => 'confirmed',
            'in_progress', 'berlangsung' => 'in_progress',
            'picked_up', 'delivering' => $bookingStatusRaw,
            'completed', 'selesai' => 'completed',
            'cancelled', 'dibatalkan' => 'cancelled',
            default => 'all',
        };

        $ordersBaseQuery = Order::with('items.product')
            ->where(function ($q) use ($user): void {
                $q->where('user_id', $user->id);
                if (! empty($user->phone)) {
                    $q->orWhere('customer_phone', $user->phone);
                }
            });

        $totalOrdersCount = (clone $ordersBaseQuery)->count();
        $orders = (clone $ordersBaseQuery)->latest()->get();

        $bookingsBaseQuery = Booking::with('servicePackage')
            ->where(function ($q) use ($user): void {
                $q->where('user_id', $user->id);
                if (! empty($user->phone)) {
                    $q->orWhere('customer_phone', $user->phone);
                }
            });

        $totalBookingsCount = (clone $bookingsBaseQuery)->count();

        $bookingsQuery = clone $bookingsBaseQuery;
        if ($bookingStatus === 'in_progress') {
            $bookingsQuery->whereIn('status', ['picked_up', 'in_progress', 'delivering']);
        } elseif ($bookingStatus !== 'all') {
            $bookingsQuery->where('status', $bookingStatus);
        }

        $bookings = $bookingsQuery->latest()->get();

        return view('pages.public.account.orders', compact(
            'user',
            'tab',
            'orders',
            'bookings',
            'totalOrdersCount',
            'totalBookingsCount',
            'bookingStatus'
        ));
    }

    /**
     * Confirm that a shipped product order has been received by its owner.
     */
    public function confirmOrderReceived(Order $order): RedirectResponse
    {
        if ((int) $order->user_id !== (int) Auth::id()) {
            abort(403, 'Anda tidak memiliki akses untuk mengonfirmasi pesanan ini.');
        }

        if ($order->status !== 'shipping') {
            return redirect()->route('account.orders', ['tab' => 'orders'])
                ->with('error', 'Pesanan ini tidak sedang dalam pengiriman sehingga tidak dapat dikonfirmasi selesai.');
        }

        $updateData = ['status' => 'completed'];
        if ($order->payment_method === 'cod' && $order->payment_status !== 'paid') {
            $updateData['payment_status'] = 'paid';
        }

        $order->update($updateData);

        return redirect()->route('account.orders', ['tab' => 'orders'])
            ->with('status', "Terima kasih! Pesanan #{$order->order_code} telah dikonfirmasi diterima dan berstatus Selesai.");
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

    /**
     * Update the authenticated customer's password.
     */
    public function updatePassword(Request $request): RedirectResponse
    {
        $user = Auth::user();

        $rules = [
            'password' => ['required', 'string', 'min:8', 'confirmed'],
        ];
        if (! empty($user->password)) {
            $rules['current_password'] = ['required', 'current_password'];
        }

        $validated = $request->validate($rules, [
            'current_password.required' => 'Password saat ini wajib diisi.',
            'current_password.current_password' => 'Password saat ini tidak sesuai.',
            'password.required' => 'Password baru wajib diisi.',
            'password.min' => 'Password baru minimal harus 8 karakter.',
            'password.confirmed' => 'Konfirmasi password baru tidak cocok.',
        ]);

        $user->password = Hash::make($validated['password']);
        $user->save();

        return redirect()->route('account.orders', ['tab' => 'security'])
            ->with('status', 'Password akun Anda berhasil diperbarui!');
    }
}
