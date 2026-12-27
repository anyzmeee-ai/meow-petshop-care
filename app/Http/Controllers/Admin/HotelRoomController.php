<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Booking;
use App\Models\HotelRoom;
use Carbon\Carbon;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class HotelRoomController extends Controller
{
    /**
     * Display a listing of hotel rooms with live occupancy status for today.
     */
    public function index(Request $request): View
    {
        $query = HotelRoom::query()->withCount('bookings')->ordered();

        if ($search = trim((string) $request->input('search', ''))) {
            $query->where(function ($q) use ($search): void {
                $q->where('code', 'like', "%{$search}%")
                    ->orWhere('label', 'like', "%{$search}%")
                    ->orWhere('notes', 'like', "%{$search}%");
            });
        }

        if (in_array($tier = (string) $request->input('tier', ''), ['vip', 'standard'], true)) {
            $query->where('tier', $tier);
        }

        if (in_array($status = (string) $request->input('status', ''), ['active', 'maintenance'], true)) {
            $query->where('status', $status);
        }

        $today = Carbon::today();
        $todayDate = $today->toDateString();

        $activeOccupants = Booking::query()
            ->whereNotNull('hotel_room_id')
            ->whereIn('status', ['confirmed', 'picked_up', 'in_progress', 'delivering'])
            ->whereDate('booking_date', '<=', $todayDate)
            ->get()
            ->filter(static function (Booking $booking) use ($today): bool {
                $checkIn = Carbon::parse($booking->booking_date)->startOfDay();
                $checkOut = $booking->check_out_date
                    ? Carbon::parse($booking->check_out_date)->startOfDay()
                    : $checkIn->copy()->addDays(max(1, (int) ($booking->duration_nights ?? $booking->duration_days ?? 1)));

                return $today->greaterThanOrEqualTo($checkIn) && $today->lessThanOrEqualTo($checkOut);
            })
            ->keyBy('hotel_room_id');

        $occupiedRoomIds = $activeOccupants->keys()->all();
        $occupancy = (string) $request->input('occupancy', '');
        if ($occupancy === 'occupied') {
            $query->whereIn('id', $occupiedRoomIds !== [] ? $occupiedRoomIds : [0]);
        } elseif ($occupancy === 'vacant') {
            if ($occupiedRoomIds !== []) {
                $query->whereNotIn('id', $occupiedRoomIds);
            }
        }

        $rooms = $query->paginate(12)->withQueryString();

        $totalRooms = HotelRoom::count();
        $vipCount = HotelRoom::where('tier', 'vip')->count();
        $standardCount = HotelRoom::where('tier', 'standard')->count();
        $activeCount = HotelRoom::where('status', 'active')->count();
        $occupiedTodayCount = $activeOccupants->count();

        return view('pages.admin.hotel-rooms.index', compact(
            'rooms',
            'activeOccupants',
            'totalRooms',
            'vipCount',
            'standardCount',
            'activeCount',
            'occupiedTodayCount'
        ));
    }

    /**
     * Store a newly created hotel room.
     */
    public function store(Request $request): RedirectResponse
    {
        $request->merge([
            'code' => strtoupper(trim((string) $request->input('code', ''))),
        ]);

        $validated = $request->validate([
            'code' => 'required|string|max:20|unique:hotel_rooms,code',
            'label' => 'required|string|max:60',
            'tier' => 'required|in:vip,standard',
            'status' => 'required|in:active,maintenance',
            'notes' => 'nullable|string|max:255',
        ], [
            'code.required' => 'Kode kandang wajib diisi (contoh: V-06 atau STD-06).',
            'code.unique' => 'Kode kandang ini sudah digunakan.',
            'label.required' => 'Nama/label kandang wajib diisi.',
        ]);

        $room = HotelRoom::create([
            'code' => $validated['code'],
            'label' => trim($validated['label']),
            'tier' => $validated['tier'],
            'status' => $validated['status'],
            'notes' => trim((string) ($validated['notes'] ?? '')) ?: null,
        ]);

        return redirect()->route('admin.hotel-rooms.index')
            ->with('status', "Kandang {$room->code} ({$room->label}) berhasil ditambahkan!");
    }

    /**
     * Update the specified hotel room.
     */
    public function update(Request $request, HotelRoom $hotelRoom): RedirectResponse
    {
        $request->merge([
            'code' => strtoupper(trim((string) $request->input('code', ''))),
        ]);

        $validated = $request->validate([
            'code' => ['required', 'string', 'max:20', Rule::unique('hotel_rooms', 'code')->ignore($hotelRoom->id)],
            'label' => 'required|string|max:60',
            'tier' => 'required|in:vip,standard',
            'status' => 'required|in:active,maintenance',
            'notes' => 'nullable|string|max:255',
        ], [
            'code.required' => 'Kode kandang wajib diisi.',
            'code.unique' => 'Kode kandang ini sudah digunakan.',
            'label.required' => 'Nama/label kandang wajib diisi.',
        ]);

        $hotelRoom->update([
            'code' => $validated['code'],
            'label' => trim($validated['label']),
            'tier' => $validated['tier'],
            'status' => $validated['status'],
            'notes' => trim((string) ($validated['notes'] ?? '')) ?: null,
        ]);

        return redirect()->route('admin.hotel-rooms.index')
            ->with('status', "Kandang {$hotelRoom->code} berhasil diperbarui!");
    }

    /**
     * Remove or set maintenance on a hotel room if it has booking history.
     */
    public function destroy(HotelRoom $hotelRoom): RedirectResponse
    {
        $code = $hotelRoom->code;

        if ($hotelRoom->bookings()->exists()) {
            $hotelRoom->update(['status' => 'maintenance']);

            return redirect()->route('admin.hotel-rooms.index')
                ->with('status', "Kandang {$code} memiliki riwayat booking, sehingga diubah ke status Perawatan (Maintenance).");
        }

        $hotelRoom->delete();

        return redirect()->route('admin.hotel-rooms.index')
            ->with('status', "Kandang {$code} berhasil dihapus!");
    }
}
