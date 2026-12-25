<?php

namespace App\Http\Controllers;

use App\Models\Booking;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;

class BookingPaymentController extends Controller
{
    /**
     * Resolve the booking model from ID or booking_code.
     */
    protected function resolveBooking(string|int|Booking $booking): Booking
    {
        if ($booking instanceof Booking) {
            $booking->loadMissing('servicePackage');

            return $booking;
        }

        if (is_numeric($booking)) {
            return Booking::with('servicePackage')->findOrFail($booking);
        }

        return Booking::with('servicePackage')
            ->where('booking_code', $booking)
            ->firstOrFail();
    }

    /**
     * Authorize that the current user owns this booking or is admin.
     */
    protected function authorizeBookingAccess(Booking $booking): void
    {
        $user = Auth::user();

        // Admin/staff selalu memiliki akses
        if ($user && $user->isAdmin()) {
            return;
        }

        // Selain admin, hanya pemilik record yang boleh mengakses.
        // Nomor HP tidak terverifikasi, jadi tidak dipakai sebagai bukti
        // kepemilikan; record guest (user_id kosong) hanya untuk admin.
        if (! $user || (int) $booking->user_id !== (int) $user->id) {
            abort(403, 'Anda tidak memiliki hak akses untuk melihat reservasi ini.');
        }
    }

    /**
     * Show payment instructions and proof upload form for booking.
     */
    public function show(string|int|Booking $booking): View|RedirectResponse
    {
        $bookingModel = $this->resolveBooking($booking);
        $this->authorizeBookingAccess($bookingModel);

        // Sama seperti order: jangan turunkan booking lunas/selesai/batal
        // kembali ke pending_verification lewat unggah bukti baru.
        if ($bookingModel->payment_status === 'paid' || in_array($bookingModel->status, ['completed', 'cancelled'], true)) {
            return redirect()->route('account.orders', ['tab' => 'bookings'])
                ->with('status', 'Pembayaran reservasi ini sudah selesai atau reservasi sudah ditutup, bukti transfer tidak dapat diubah.');
        }

        if (in_array($bookingModel->payment_method, ['pay_on_site', 'cod'], true)) {
            return redirect()->route('account.orders', ['tab' => 'bookings'])
                ->with('status', 'Reservasi dengan metode Bayar di Kasir / Tempat tidak memerlukan unggah bukti transfer. Silakan bayar saat anabul tiba di toko.');
        }

        return view('pages.public.bookings.payment', [
            'booking' => $bookingModel,
            'user' => Auth::user(),
        ]);
    }

    /**
     * Handle payment proof upload by customer for booking.
     */
    public function uploadProof(Request $request, string|int|Booking $booking): RedirectResponse
    {
        $bookingModel = $this->resolveBooking($booking);
        $this->authorizeBookingAccess($bookingModel);

        if (in_array($bookingModel->payment_method, ['pay_on_site', 'cod'], true)) {
            return redirect()->route('account.orders', ['tab' => 'bookings'])
                ->with('status', 'Reservasi dengan metode Bayar di Kasir tidak memerlukan unggah bukti pembayaran.');
        }

        if ($bookingModel->payment_status === 'paid' || in_array($bookingModel->status, ['completed', 'cancelled'], true)) {
            return redirect()->route('account.orders', ['tab' => 'bookings'])
                ->with('status', 'Pembayaran reservasi ini sudah selesai atau reservasi sudah ditutup, bukti transfer tidak dapat diubah.');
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
        if (! empty($bookingModel->payment_proof) && Storage::disk('public')->exists($bookingModel->payment_proof)) {
            Storage::disk('public')->delete($bookingModel->payment_proof);
        }

        // Simpan file baru ke folder public/payment_proofs
        $path = $request->file('payment_proof')->store('payment_proofs', 'public');

        $bookingModel->update([
            'payment_proof' => $path,
            'payment_status' => 'pending_verification',
        ]);

        return redirect()->route('bookings.payment', $bookingModel->id)
            ->with('status', 'Bukti pembayaran berhasil dikirim! Menunggu konfirmasi verifikasi dari tim admin MEOW.');
    }
}
