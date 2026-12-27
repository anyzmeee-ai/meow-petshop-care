<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Booking;
use App\Models\HotelRoom;
use App\Models\ServicePackage;
use Carbon\Carbon;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\View\View;

class BookingController extends Controller
{
    /**
     * Display a listing of bookings.
     */
    public function index(Request $request): View
    {
        $query = Booking::with(['servicePackage', 'hotelRoom']);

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

        $allowedPaymentStatuses = ['unpaid', 'pending_verification', 'paid', 'rejected'];
        if (in_array($paymentStatus = (string) $request->input('payment_status', ''), $allowedPaymentStatuses, true)) {
            $query->where('payment_status', $paymentStatus);
        }

        $allowedMethods = ['in_store', 'pickup_delivery'];
        if (in_array($serviceMethod = (string) $request->input('service_method', ''), $allowedMethods, true)) {
            $query->where('service_method', $serviceMethod);
        }

        $allowedSessions = ['pagi', 'siang', 'sore'];
        if (in_array($sessionTime = (string) $request->input('session_time', ''), $allowedSessions, true)) {
            $query->where('session_time', $sessionTime);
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
        $dateFrom = trim((string) $request->input('date_from', ''));
        $dateTo = trim((string) $request->input('date_to', ''));
        $datePreset = trim((string) $request->input('date_preset', ''));

        if ($dateFrom !== '' || $dateTo !== '') {
            if ($dateFrom !== '' && preg_match('/^\d{4}-\d{2}-\d{2}$/', $dateFrom)) {
                try {
                    $parsedFrom = Carbon::createFromFormat('Y-m-d', $dateFrom);
                    if ($parsedFrom && $parsedFrom->format('Y-m-d') === $dateFrom) {
                        $query->whereDate('booking_date', '>=', $parsedFrom->toDateString());
                    }
                } catch (\Throwable) {
                }
            }
            if ($dateTo !== '' && preg_match('/^\d{4}-\d{2}-\d{2}$/', $dateTo)) {
                try {
                    $parsedTo = Carbon::createFromFormat('Y-m-d', $dateTo);
                    if ($parsedTo && $parsedTo->format('Y-m-d') === $dateTo) {
                        $query->whereDate('booking_date', '<=', $parsedTo->toDateString());
                    }
                } catch (\Throwable) {
                }
            }
        } elseif ($bookingDate !== '') {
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

        $sort = (string) $request->input('sort', 'latest');
        match ($sort) {
            'schedule_asc' => $query->orderBy('booking_date')->orderBy('session_time')->orderBy('id'),
            'total_desc' => $query->orderByRaw('CASE WHEN final_amount > 0 THEN final_amount ELSE total_price END DESC')->orderByDesc('id'),
            'total_asc' => $query->orderByRaw('CASE WHEN final_amount > 0 THEN final_amount ELSE total_price END ASC')->orderBy('id'),
            default => $query->latest()->orderByDesc('id'),
        };

        $bookings = $query->paginate(10)->withQueryString();

        $totalBookingsCount = Booking::count();
        $pendingCount = Booking::where('status', 'pending')->count();
        $confirmedCount = Booking::where('status', 'confirmed')->count();
        $activeProcessCount = Booking::whereIn('status', ['confirmed', 'picked_up', 'in_progress', 'delivering'])->count();
        $completedCount = Booking::where('status', 'completed')->count();
        $cancelledCount = Booking::where('status', 'cancelled')->count();
        $todayScheduleCount = Booking::whereDate('booking_date', Carbon::today()->toDateString())->count();
        $hotelRooms = HotelRoom::query()->active()->ordered()->get(['id', 'code', 'label', 'tier']);
        $isStaff = Auth::check() && Auth::user()->isStaff();
        $servicePackages = $isStaff
            ? collect()
            : ServicePackage::where('is_active', true)
                ->orderBy('service_type')
                ->orderBy('name')
                ->get(['id', 'name', 'service_type', 'price', 'duration_label']);
        $flatDeliveryFee = $isStaff
            ? 0
            : max(0, (int) store_setting('shipping_flat_fee', 15000));

        return view('pages.admin.bookings.index', compact(
            'bookings',
            'totalBookingsCount',
            'pendingCount',
            'confirmedCount',
            'activeProcessCount',
            'completedCount',
            'cancelledCount',
            'todayScheduleCount',
            'hotelRooms',
            'isStaff',
            'servicePackages',
            'flatDeliveryFee'
        ));
    }

    /**
     * Store a manual walk-in or WhatsApp booking created by Admin/Super Admin.
     */
    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'customer_name' => 'required|string|max:100',
            'customer_phone' => 'required|string|max:25',
            'pet_name' => 'required|string|max:100',
            'pet_type' => 'required|in:kucing,anjing,lainnya',
            'pet_weight' => 'nullable|numeric|min:0.1|max:200',
            'service_package_id' => 'required|integer|exists:service_packages,id',
            'booking_date' => 'required|date',
            'check_out_date' => 'nullable|date|after:booking_date',
            'session_time' => 'required|in:pagi,siang,sore',
            'hotel_room_id' => 'nullable|integer|exists:hotel_rooms,id',
            'service_method' => 'required|in:walk_in,pickup_delivery',
            'pickup_address' => 'required_if:service_method,pickup_delivery|nullable|string|max:1000',
            'payment_method' => 'required|in:pay_on_site,qris,bank_transfer',
            'status' => 'required|in:pending,confirmed,completed',
            'payment_status' => 'nullable|in:unpaid,paid',
            'special_notes' => 'nullable|string|max:1000',
        ], [
            'customer_name.required' => 'Nama pemilik wajib diisi.',
            'customer_phone.required' => 'Nomor WhatsApp / telepon pemilik wajib diisi.',
            'pet_name.required' => 'Nama anabul wajib diisi.',
            'service_package_id.required' => 'Paket layanan wajib dipilih.',
            'booking_date.required' => 'Tanggal jadwal / check-in wajib diisi.',
            'check_out_date.after' => 'Tanggal check-out harus minimal 1 hari setelah tanggal check-in.',
            'pickup_address.required_if' => 'Alamat penjemputan wajib diisi jika memilih Antar-Jemput.',
        ]);

        $package = ServicePackage::where('is_active', true)->find($validated['service_package_id']);
        if (! $package) {
            return redirect()->back()
                ->withInput()
                ->withErrors(['service_package_id' => 'Paket layanan yang dipilih sedang tidak aktif atau tidak ditemukan.']);
        }

        $isStayService = in_array($package->service_type, ['boarding', 'hotel', 'combo'], true);
        $bookingDate = Carbon::parse($validated['booking_date'])->startOfDay();
        $checkOutDate = null;
        $durationNights = null;
        $durationDays = 1;
        $hotelRoomId = null;

        if ($isStayService) {
            if (! empty($validated['check_out_date'])) {
                $parsedCheckOut = Carbon::parse($validated['check_out_date'])->startOfDay();
                $durationNights = max(1, (int) $bookingDate->diffInDays($parsedCheckOut, false));
                $checkOutDate = $parsedCheckOut->toDateString();
            } else {
                $durationNights = 1;
                $checkOutDate = $bookingDate->copy()->addDay()->toDateString();
            }
            $durationDays = $durationNights;
            $basePrice = (int) $package->price * $durationNights;

            if (! empty($validated['hotel_room_id'])) {
                $hotelRoomId = (int) $validated['hotel_room_id'];
                $roomError = $this->findHotelRoomError(
                    $hotelRoomId,
                    $bookingDate,
                    Carbon::parse($checkOutDate)->startOfDay()
                );
                if ($roomError !== null) {
                    return redirect()->back()
                        ->withInput()
                        ->withErrors(['hotel_room_id' => $roomError]);
                }
            }
        } else {
            $basePrice = (int) $package->price;
        }

        $deliveryFee = $validated['service_method'] === 'pickup_delivery'
            ? max(0, (int) store_setting('shipping_flat_fee', 15000))
            : 0;
        $totalPrice = $basePrice + $deliveryFee;

        $status = $validated['status'];
        $paymentStatus = $status === 'completed'
            ? 'paid'
            : ($validated['payment_status'] ?? 'unpaid');

        do {
            $bookingCode = 'BK-'.strtoupper(Str::random(6));
        } while (Booking::where('booking_code', $bookingCode)->exists());

        $pickupAddress = $validated['service_method'] === 'pickup_delivery'
            ? trim((string) ($validated['pickup_address'] ?? ''))
            : null;
        $specialNotes = trim((string) ($validated['special_notes'] ?? ''));

        $booking = Booking::create([
            'booking_code' => $bookingCode,
            'user_id' => null,
            'service_package_id' => $package->id,
            'hotel_room_id' => $hotelRoomId,
            'customer_name' => trim($validated['customer_name']),
            'customer_phone' => trim($validated['customer_phone']),
            'pet_name' => trim($validated['pet_name']),
            'pet_type' => $validated['pet_type'],
            'pet_weight' => isset($validated['pet_weight']) && $validated['pet_weight'] !== ''
                ? (float) $validated['pet_weight']
                : 3.5,
            'special_notes' => $specialNotes !== '' ? $specialNotes : null,
            'booking_date' => $bookingDate->toDateString(),
            'check_out_date' => $checkOutDate,
            'session_time' => $validated['session_time'],
            'duration_days' => $durationDays,
            'duration_nights' => $durationNights,
            'service_method' => $validated['service_method'],
            'pickup_address' => $pickupAddress !== '' ? $pickupAddress : null,
            'pickup_maps_link' => null,
            'delivery_fee' => $deliveryFee,
            'total_price' => $totalPrice,
            'payment_method' => $validated['payment_method'],
            'unique_code' => 0,
            'final_amount' => $totalPrice,
            'payment_proof' => null,
            'payment_status' => $paymentStatus,
            'status' => $status,
        ]);

        return redirect()->route('admin.bookings.index')
            ->with('status', "Reservasi manual #{$booking->booking_code} berhasil dibuat.");
    }

    /**
     * Update the status of the specified booking.
     */
    public function updateStatus(Request $request, Booking $booking): RedirectResponse
    {
        $validated = $request->validate([
            'status' => 'required|in:pending,confirmed,picked_up,in_progress,delivering,completed,cancelled',
            'hotel_room_id' => 'nullable|integer|exists:hotel_rooms,id',
        ]);

        $status = $validated['status'];
        $hasRoomInput = $request->has('hotel_room_id');
        $roomId = $hasRoomInput ? ($validated['hotel_room_id'] ? (int) $validated['hotel_room_id'] : null) : $booking->hotel_room_id;

        if ($roomId !== null && $roomId !== $booking->hotel_room_id) {
            $stayStart = Carbon::parse($booking->booking_date)->startOfDay();
            $stayEnd = $booking->check_out_date
                ? Carbon::parse($booking->check_out_date)->startOfDay()
                : $stayStart->copy()->addDays(max(1, (int) ($booking->duration_nights ?? $booking->duration_days ?? 1)));

            $roomError = $this->findHotelRoomError($roomId, $stayStart, $stayEnd, $booking->id);
            if ($roomError !== null) {
                return redirect()->back()
                    ->withErrors(['hotel_room_id' => $roomError]);
            }
        }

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
                ->withErrors(['status' => "Status reservasi #{$booking->booking_code} tidak dapat diubah dari {$booking->status} ke {$status}."]);
        }

        $updateData = ['status' => $status];

        if ($hasRoomInput) {
            $updateData['hotel_room_id'] = $roomId;
        }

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

    /**
     * Permanently delete a cancelled or pending+unpaid booking (Super Admin only).
     */
    public function destroy(Booking $booking): RedirectResponse
    {
        $errorMessage = null;
        $bookingCode = $booking->booking_code;
        $proofPath = null;

        DB::transaction(function () use ($booking, &$errorMessage, &$bookingCode, &$proofPath): void {
            $lockedBooking = Booking::query()->lockForUpdate()->findOrFail($booking->id);
            $bookingCode = $lockedBooking->booking_code;

            $isDeletable = $lockedBooking->status === 'cancelled'
                || ($lockedBooking->status === 'pending' && ($lockedBooking->payment_status ?? 'unpaid') === 'unpaid');

            if (! $isDeletable) {
                $errorMessage = "Reservasi #{$bookingCode} tidak dapat dihapus karena sudah dibayar, menunggu verifikasi, atau sedang diproses/selesai. Gunakan status Dibatalkan terlebih dahulu jika diperlukan.";

                return;
            }

            $proofPath = $lockedBooking->payment_proof;
            $lockedBooking->delete();
        });

        if ($errorMessage !== null) {
            return redirect()->back()->withErrors(['delete' => $errorMessage]);
        }

        if (! empty($proofPath) && Storage::disk('public')->exists($proofPath)) {
            Storage::disk('public')->delete($proofPath);
        }

        return redirect()->route('admin.bookings.index')
            ->with('status', "Reservasi #{$bookingCode} berhasil dihapus permanen.");
    }

    /**
     * Validate whether a hotel room can be assigned for the given date range.
     */
    private function findHotelRoomError(int $roomId, Carbon $stayStart, Carbon $stayEnd, ?int $excludeBookingId = null): ?string
    {
        $room = HotelRoom::find($roomId);
        if (! $room || $room->status !== 'active') {
            return 'Kandang yang dipilih sedang dalam perawatan dan tidak dapat ditetapkan.';
        }

        $conflictQuery = Booking::query()
            ->where('hotel_room_id', $roomId)
            ->whereIn('status', ['confirmed', 'picked_up', 'in_progress', 'delivering']);

        if ($excludeBookingId !== null) {
            $conflictQuery->where('id', '!=', $excludeBookingId);
        }

        $conflict = $conflictQuery->get()
            ->first(static function (Booking $other) use ($stayStart, $stayEnd): bool {
                $otherStart = Carbon::parse($other->booking_date)->startOfDay();
                $otherEnd = $other->check_out_date
                    ? Carbon::parse($other->check_out_date)->startOfDay()
                    : $otherStart->copy()->addDays(max(1, (int) ($other->duration_nights ?? $other->duration_days ?? 1)));

                return $stayStart->lessThanOrEqualTo($otherEnd) && $stayEnd->greaterThanOrEqualTo($otherStart);
            });

        if ($conflict !== null) {
            return "Kandang {$room->code} sudah terpakai oleh reservasi #{$conflict->booking_code} ({$conflict->pet_name}) pada rentang tanggal yang sama.";
        }

        return null;
    }
}
