<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Booking;
use Carbon\Carbon;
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
                if ($serviceType === 'hotel') {
                    $q->whereIn('service_type', ['boarding', 'hotel']);
                } else {
                    $q->where('service_type', $serviceType);
                }
            });
        }

        $bookingDate = trim((string) $request->input('booking_date', ''));
        $datePreset = trim((string) $request->input('date_preset', ''));

        if ($bookingDate !== '') {
            try {
                $parsedDate = Carbon::createFromFormat('Y-m-d', $bookingDate);
                if ($parsedDate && $parsedDate->format('Y-m-d') === $bookingDate) {
                    $query->whereDate('booking_date', $parsedDate->toDateString());
                }
            } catch (\Throwable) {
                // Abaikan format tanggal tidak valid agar tidak memicu error 500
            }
        } elseif ($datePreset !== '') {
            if ($datePreset === 'today') {
                $query->whereDate('booking_date', Carbon::today()->toDateString());
            } elseif ($datePreset === 'tomorrow') {
                $query->whereDate('booking_date', Carbon::tomorrow()->toDateString());
            } elseif ($datePreset === 'this_week') {
                $query->whereBetween('booking_date', [
                    Carbon::now()->startOfWeek()->toDateString(),
                    Carbon::now()->endOfWeek()->toDateString(),
                ]);
            }
        }

        $bookings = $query->paginate(10)->withQueryString();

        $totalBookingsCount = Booking::count();
        $pendingCount = Booking::where('status', 'pending')->count();
        $confirmedCount = Booking::where('status', 'confirmed')->count();
        $activeProcessCount = Booking::whereIn('status', ['confirmed', 'picked_up', 'in_progress', 'delivering'])->count();
        $completedCount = Booking::where('status', 'completed')->count();
        $cancelledCount = Booking::where('status', 'cancelled')->count();
        $todayScheduleCount = Booking::whereDate('booking_date', Carbon::today()->toDateString())->count();

        return view('pages.admin.bookings.index', compact(
            'bookings',
            'totalBookingsCount',
            'pendingCount',
            'confirmedCount',
            'activeProcessCount',
            'completedCount',
            'cancelledCount',
            'todayScheduleCount'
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

        // Transisi hanya maju; completed/cancelled adalah status akhir.
        $allowedTransitions = [
            'pending' => ['confirmed', 'picked_up', 'in_progress', 'delivering', 'completed', 'cancelled'],
            'confirmed' => ['picked_up', 'in_progress', 'delivering', 'completed', 'cancelled'],
            'picked_up' => ['in_progress', 'delivering', 'completed', 'cancelled'],
            'in_progress' => ['delivering', 'completed', 'cancelled'],
            'delivering' => ['completed', 'cancelled'],
            'completed' => [],
            'cancelled' => [],
        ];

        if ($status !== $booking->status
            && ! in_array($status, $allowedTransitions[$booking->status] ?? [], true)) {
            return redirect()->back()
                ->with('status', "Status reservasi #{$booking->booking_code} tidak dapat diubah dari {$booking->status} ke {$status}.");
        }

        $updateData = ['status' => $status];

        // Jika reservasi diselesaikan dan belum lunas, otomatis tandai lunas
        if ($status === 'completed' && $booking->payment_status !== 'paid') {
            $updateData['payment_status'] = 'paid';
        }

        $booking->update($updateData);

        $label = Booking::STATUS_LABELS[$status] ?? $status;

        return redirect()->back()
            ->with('status', "Status reservasi #{$booking->booking_code} berhasil diubah menjadi: {$label}");
    }

    /**
     * Verify and approve payment for the specified booking.
     */
    public function verifyPayment(Booking $booking): RedirectResponse
    {
        if ($booking->payment_status !== 'pending_verification'
            || in_array($booking->status, ['completed', 'cancelled'], true)) {
            return redirect()->back()
                ->with('status', "Pembayaran reservasi #{$booking->booking_code} tidak sedang menunggu verifikasi.");
        }

        $booking->update([
            'payment_status' => 'paid',
            'status' => $booking->status === 'pending' ? 'confirmed' : $booking->status,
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
        if ($booking->payment_status !== 'pending_verification'
            || in_array($booking->status, ['completed', 'cancelled'], true)) {
            return redirect()->back()
                ->with('status', "Pembayaran reservasi #{$booking->booking_code} tidak sedang menunggu verifikasi.");
        }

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
