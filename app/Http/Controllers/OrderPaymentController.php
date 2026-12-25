<?php

namespace App\Http\Controllers;

use App\Models\Order;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;

class OrderPaymentController extends Controller
{
    /**
     * Resolve the order model from ID or order_code.
     */
    protected function resolveOrder(string|int|Order $order): Order
    {
        if ($order instanceof Order) {
            $order->loadMissing('items.product');

            return $order;
        }

        if (is_numeric($order)) {
            return Order::with('items.product')->findOrFail($order);
        }

        return Order::with('items.product')
            ->where('order_code', $order)
            ->firstOrFail();
    }

    /**
     * Authorize that the current user owns this order or is admin.
     */
    protected function authorizeOrderAccess(Order $order): void
    {
        $user = Auth::user();

        // Admin/staff selalu memiliki akses
        if ($user && $user->isAdmin()) {
            return;
        }

        // Selain admin, hanya pemilik record yang boleh mengakses.
        // Nomor HP tidak terverifikasi, jadi tidak dipakai sebagai bukti
        // kepemilikan; record guest (user_id kosong) hanya untuk admin.
        if (! $user || (int) $order->user_id !== (int) $user->id) {
            abort(403, 'Anda tidak memiliki hak akses untuk melihat pesanan ini.');
        }
    }

    /**
     * Show payment instructions and proof upload form.
     */
    public function show(string|int|Order $order): View|RedirectResponse
    {
        $orderModel = $this->resolveOrder($order);
        $this->authorizeOrderAccess($orderModel);

        if ($orderModel->payment_method === 'cod') {
            $message = $orderModel->delivery_method === 'pickup'
                ? 'Pesanan dengan metode Bayar di Kasir tidak memerlukan unggah bukti transfer. Silakan bayar saat mengambil pesanan di toko.'
                : 'Pesanan dengan metode Bayar di Tempat (COD) tidak memerlukan unggah bukti transfer. Silakan siapkan uang tunai saat kurir tiba.';

            return redirect()->route('account.orders.show', $orderModel->order_code)
                ->with('status', $message);
        }

        return view('pages.public.orders.payment', [
            'order' => $orderModel,
            'user' => Auth::user(),
        ]);
    }

    /**
     * Handle payment proof upload by customer.
     */
    public function uploadProof(Request $request, string|int|Order $order): RedirectResponse
    {
        $orderModel = $this->resolveOrder($order);
        $this->authorizeOrderAccess($orderModel);

        if ($orderModel->payment_method === 'cod') {
            return redirect()->route('account.orders.show', $orderModel->order_code)
                ->with('status', 'Pesanan COD tidak memerlukan bukti pembayaran.');
        }

        // Bukti hanya boleh diunggah saat pembayaran memang menunggu.
        // Tanpa penjagaan ini, order yang sudah lunas/selesai/dibatalkan
        // bisa diturunkan lagi ke pending_verification.
        if ($orderModel->payment_status === 'paid' || in_array($orderModel->status, ['completed', 'cancelled'], true)) {
            return redirect()->route('account.orders.show', $orderModel->order_code)
                ->with('status', 'Pembayaran pesanan ini sudah selesai atau pesanan sudah ditutup, bukti transfer tidak dapat diubah.');
        }

        $request->validate([
            'payment_proof' => 'required|image|mimes:jpeg,jpg,png,webp|max:2048',
        ], [
            'payment_proof.required' => 'Silakan pilih file foto bukti pembayaran terlebih dahulu.',
            'payment_proof.image' => 'File bukti pembayaran harus berupa gambar.',
            'payment_proof.mimes' => 'Format file yang didukung hanya JPG, JPEG, PNG, dan WEBP.',
            'payment_proof.max' => 'Ukuran file gambar maksimal 2 MB.',
        ]);

        // Hapus file lama jika ada
        if (! empty($orderModel->payment_proof) && Storage::disk('public')->exists($orderModel->payment_proof)) {
            Storage::disk('public')->delete($orderModel->payment_proof);
        }

        // Simpan file baru ke folder public/payment_proofs
        $path = $request->file('payment_proof')->store('payment_proofs', 'public');

        $orderModel->update([
            'payment_proof' => $path,
            'payment_status' => 'pending_verification',
        ]);

        return redirect()->route('orders.payment', $orderModel->id)
            ->with('status', 'Bukti pembayaran berhasil dikirim! Menunggu konfirmasi verifikasi dari tim admin MEOW.');
    }
}
