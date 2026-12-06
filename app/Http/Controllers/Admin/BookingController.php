<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Booking;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class BookingController extends Controller
{
    /**
     * Display a listing of bookings.
     */
    public function index(Request $request): View
    {
        $query = Booking::with('servicePackage')->latest();

        if ($search = $request->input('search')) {
            $query->where(function ($q) use ($search) {
                $q->where('booking_code', 'like', "%{$search}%")
                    ->orWhere('customer_name', 'like', "%{$search}%")
                    ->orWhere('customer_phone', 'like', "%{$search}%")
                    ->orWhere('pet_name', 'like', "%{$search}%");
            });
        }

        if ($status = $request->input('status')) {
            $query->where('status', $status);
        }

        if ($serviceType = $request->input('service_type')) {
            $query->whereHas('servicePackage', function ($q) use ($serviceType) {
                $q->where('service_type', $serviceType);
            });
        }

        $bookings = $query->paginate(10)->withQueryString();

        $totalBookingsCount = Booking::count();
        $pendingCount = Booking::where('status', 'pending')->count();
        $confirmedCount = Booking::where('status', 'confirmed')->count();
        $completedCount = Booking::where('status', 'completed')->count();

        return view('pages.admin.bookings.index', compact(
            'bookings',
            'totalBookingsCount',
            'pendingCount',
            'confirmedCount',
            'completedCount'
        ));
    }

    /**
     * Update the status of the specified booking.
     */
    public function updateStatus(Request $request, Booking $booking): RedirectResponse
    {
        $validated = $request->validate([
            'status' => 'required|in:pending,confirmed,picked_up,in_progress,delivering,completed,cancelled',
        ]);

        $status = $validated['status'];
        $updateData = ['status' => $status];

        // Jika reservasi diselesaikan dan belum lunas, otomatis tandai lunas
        if ($status === 'completed' && $booking->payment_status !== 'paid') {
            $updateData['payment_status'] = 'paid';
        }

        $booking->update($updateData);

        $statusLabels = [
            'pending' => 'Menunggu Konfirmasi',
            'confirmed' => 'Dikonfirmasi',
            'picked_up' => 'Anabul Dijemput',
            'in_progress' => 'Sedang Dilayani',
            'delivering' => 'Sedang Diantar Pulang',
            'completed' => 'Selesai / Lunas',
            'cancelled' => 'Dibatalkan',
        ];

        $label = $statusLabels[$status] ?? $status;

        return redirect()->back()
            ->with('status', "Status reservasi #{$booking->booking_code} berhasil diubah menjadi: {$label}");
    }

    /**
     * Verify and approve payment for the specified booking.
     */
    public function verifyPayment(Booking $booking): RedirectResponse
    {
        $booking->update([
            'payment_status' => 'paid',
            'status' => 'confirmed',
            'payment_notes' => null,
        ]);

        return redirect()->back()
            ->with('status', "Pembayaran reservasi #{$booking->booking_code} berhasil disetujui (Lunas). Status reservasi kini 'Dikonfirmasi'.");
    }

    /**
     * Reject payment for the specified booking with a reason note.
     */
    public function rejectPayment(Request $request, Booking $booking): RedirectResponse
    {
        $validated = $request->validate([
            'payment_notes' => 'required|string|max:500',
        ], [
            'payment_notes.required' => 'Alasan penolakan pembayaran wajib diisi.',
            'payment_notes.max' => 'Alasan penolakan maksimal 500 karakter.',
        ]);

        $booking->update([
            'payment_status' => 'rejected',
            'payment_notes' => $validated['payment_notes'],
        ]);

        return redirect()->back()
            ->with('status', "Pembayaran reservasi #{$booking->booking_code} telah ditolak. Alasan: {$validated['payment_notes']}");
    }
}
