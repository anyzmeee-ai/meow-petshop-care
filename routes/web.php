<?php

use App\Http\Controllers\Admin\BlogController as AdminBlogController;
use App\Http\Controllers\Admin\BookingController as AdminBookingController;
use App\Http\Controllers\Admin\CustomerController as AdminCustomerController;
use App\Http\Controllers\Admin\HotelRoomController as AdminHotelRoomController;
use App\Http\Controllers\Admin\OrderController as AdminOrderController;
use App\Http\Controllers\Admin\ProductController as AdminProductController;
use App\Http\Controllers\Admin\ProfileController as AdminProfileController;
use App\Http\Controllers\Admin\ReportController as AdminReportController;
use App\Http\Controllers\Admin\ServicePackageController as AdminServicePackageController;
use App\Http\Controllers\Admin\UserController as AdminUserController;
use App\Http\Controllers\Admin\WebsiteContentController as AdminWebsiteContentController;
use App\Http\Controllers\Auth\GoogleAuthController;
use App\Http\Controllers\BookingPaymentController;
use App\Http\Controllers\CustomerPortalController;
use App\Http\Controllers\OrderCheckoutController;
use App\Http\Controllers\OrderPaymentController;
use App\Http\Controllers\ShopController;
use App\Models\Booking;
use App\Models\Category;
use App\Models\HotelRoom;
use App\Models\Order;
use App\Models\Post;
use App\Models\Product;
use App\Models\ServicePackage;
use App\Models\User;
use App\Support\WebsiteContent;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;

Route::get('/', function () {
    $featuredProducts = Product::with('category')
        ->where('is_active', true)
        ->where('is_featured', true)
        ->take(8)
        ->get();

    if ($featuredProducts->isEmpty()) {
        $featuredProducts = Product::with('category')
            ->where('is_active', true)
            ->take(8)
            ->get();
    }

    $categories = Category::withCount('products')->get();
    $latestPosts = Post::with('user')
        ->where('is_published', true)
        ->latest('published_at')
        ->take(3)
        ->get();

    $homeBanners = WebsiteContent::activeHomeBanners();

    return view('pages.public.home', compact('featuredProducts', 'categories', 'latestPosts', 'homeBanners'));
})->name('home');

Route::get('/about', function () {
    $aboutContent = WebsiteContent::about();

    return view('pages.public.about', compact('aboutContent'));
})->name('about');

Route::get('/catalog', [ShopController::class, 'index'])->name('catalog');
Route::get('/shop', [ShopController::class, 'index'])->name('shop');
Route::get('/catalog/{product:slug}', [ShopController::class, 'show'])->name('catalog.show');
Route::get('/shop/{product:slug}', [ShopController::class, 'show'])->name('shop.show');
Route::post('/cart/add', [ShopController::class, 'addToCart'])->name('cart.add');

$getClinicalVetServices = static fn (): array => [
    [
        'id' => 'vet-konsultasi',
        'name' => 'Konsultasi & Pemeriksaan Umum',
        'description' => 'Pemeriksaan fisik lengkap oleh dokter hewan, pengecekan suhu, auskultasi, dan konsultasi gejala kesehatan anabul.',
        'price' => 50000,
    ],
    [
        'id' => 'vet-vaksinasi',
        'name' => 'Vaksinasi Lengkap',
        'description' => 'Program vaksinasi berkala kucing (F3/F4) atau anjing lengkap dengan pemeriksaan kesehatan pra-vaksin & buku vaksin.',
        'price' => 125000,
    ],
    [
        'id' => 'vet-sterilisasi',
        'name' => 'Sterilisasi / Tindakan Medis',
        'description' => 'Layanan sterilisasi jantan/betina, penanganan luka, jahit luka, dan tindakan bedah minor oleh tim dokter hewan.',
        'price' => 350000,
    ],
    [
        'id' => 'vet-lab',
        'name' => 'Cek Darah & Lab',
        'description' => 'Pemeriksaan hematologi darah, tes kit virus cepat (Panleukopenia/Parvo/FIV), serta cek mikroskopik jamur & parasit.',
        'price' => 150000,
    ],
];

Route::get('/booking', function () use ($getClinicalVetServices) {
    $servicePackages = ServicePackage::where('is_active', true)->get();

    $clinicalVetServices = collect($getClinicalVetServices())->map(function (array $svc): array {
        $svc['formatted_price'] = 'Rp '.number_format($svc['price'], 0, ',', '.');

        return $svc;
    })->all();

    $operationalSlots = [
        ['value' => 'Pagi 09:00 WIB', 'time' => '09:00 WIB', 'session' => 'pagi', 'minutes' => 9 * 60],
        ['value' => 'Pagi 11:00 WIB', 'time' => '11:00 WIB', 'session' => 'pagi', 'minutes' => 11 * 60],
        ['value' => 'Siang 13:30 WIB', 'time' => '13:30 WIB', 'session' => 'siang', 'minutes' => (13 * 60) + 30],
        ['value' => 'Sore 15:30 WIB', 'time' => '15:30 WIB', 'session' => 'sore', 'minutes' => (15 * 60) + 30],
        ['value' => 'Sore 17:00 WIB', 'time' => '17:00 WIB', 'session' => 'sore', 'minutes' => 17 * 60],
        ['value' => 'Malam 18:30 WIB', 'time' => '18:30 WIB', 'session' => 'sore', 'minutes' => (18 * 60) + 30],
    ];

    $appTz = config('app.timezone', 'Asia/Jakarta');
    $nowWib = Carbon::now($appTz);
    $todayIso = $nowWib->toDateString();
    $currentMinutesWib = ($nowWib->hour * 60) + $nowWib->minute;

    $upcomingBookings = Booking::query()
        ->where('status', '!=', 'cancelled')
        ->whereDate('booking_date', '>=', $todayIso)
        ->get(['booking_date', 'session_time', 'special_notes']);

    $bookedSlotsByDate = [];
    foreach ($upcomingBookings->groupBy(fn (Booking $booking): string => $booking->booking_date->toDateString()) as $dateKey => $dayBookings) {
        $fullSlots = [];
        foreach ($operationalSlots as $slot) {
            $exactMatches = $dayBookings->filter(function (Booking $booking) use ($slot): bool {
                $notes = (string) ($booking->special_notes ?? '');

                return str_contains($notes, $slot['value']) || str_contains($notes, $slot['time']);
            })->count();

            if ($exactMatches >= 1) {
                $fullSlots[] = $slot['value'];
            }
        }

        if ($fullSlots !== []) {
            $bookedSlotsByDate[$dateKey] = array_values(array_unique($fullSlots));
        }
    }

    $bookedSlots = $bookedSlotsByDate[$todayIso] ?? [];
    $pastSlotsToday = collect($operationalSlots)
        ->filter(fn (array $slot): bool => $slot['minutes'] <= $currentMinutesWib)
        ->pluck('value')
        ->values()
        ->all();

    // Ketersediaan kamar / kandang hotel untuk Boarding & Paket Kombo
    $dbRooms = Schema::hasTable('hotel_rooms')
        ? HotelRoom::query()->active()->ordered()->get(['id', 'code', 'tier'])
        : collect();

    $activeRooms = $dbRooms->isNotEmpty()
        ? $dbRooms->map(static fn (HotelRoom $room): array => [
            'id' => $room->id,
            'code' => $room->code,
            'tier' => $room->tier === 'vip' ? 'vip' : 'standard',
        ])->values()
        : collect(config('store.hotel_rooms', []))->map(static fn (array $room): array => [
            'id' => null,
            'code' => $room['code'],
            'tier' => ($room['tier'] ?? 'standard') === 'vip' ? 'vip' : 'standard',
        ])->values();

    $hotelRoomInventory = [
        'total' => $activeRooms->count(),
        'vip' => $activeRooms->where('tier', 'vip')->count(),
        'standard' => $activeRooms->where('tier', 'standard')->count(),
    ];

    $activeStayRanges = Booking::with(['servicePackage:id,name,service_type', 'hotelRoom:id,tier'])
        ->whereIn('status', ['pending', 'confirmed', 'picked_up', 'in_progress', 'delivering'])
        ->where(function ($query): void {
            $query->whereHas('servicePackage', function ($q): void {
                $q->whereIn('service_type', ['boarding', 'hotel', 'combo']);
            })->orWhereNotNull('hotel_room_id')
                ->orWhereNotNull('check_out_date')
                ->orWhere('special_notes', 'like', '%Paket Kombo:%');
        })
        ->get(['id', 'service_package_id', 'hotel_room_id', 'booking_date', 'check_out_date', 'duration_nights', 'duration_days', 'special_notes'])
        ->map(function (Booking $booking): array {
            $start = Carbon::parse($booking->booking_date)->startOfDay();
            if ($booking->check_out_date) {
                $end = Carbon::parse($booking->check_out_date)->startOfDay();
            } else {
                $nights = max(1, (int) ($booking->duration_nights ?? $booking->duration_days ?? 1));
                $end = $start->copy()->addDays($nights);
            }
            if ($end->lessThanOrEqualTo($start)) {
                $end = $start->copy()->addDay();
            }

            $tier = $booking->hotelRoom?->tier
                ?? (str_contains(strtolower((string) ($booking->servicePackage?->name ?? '')), 'vip') ? 'vip' : 'standard');

            return [
                'start' => $start->toDateString(),
                'end' => $end->toDateString(),
                'tier' => $tier === 'vip' ? 'vip' : 'standard',
            ];
        })
        ->filter(fn (array $range): bool => $range['end'] > $todayIso)
        ->values()
        ->all();

    $pickupDeliveryFee = max(0, (int) store_setting('shipping_flat_fee', 15000));

    return view('pages.public.booking', compact(
        'servicePackages',
        'clinicalVetServices',
        'operationalSlots',
        'bookedSlots',
        'bookedSlotsByDate',
        'pastSlotsToday',
        'todayIso',
        'currentMinutesWib',
        'hotelRoomInventory',
        'activeStayRanges',
        'pickupDeliveryFee'
    ));
})->name('booking');

Route::post('/booking', function (Request $request) use ($getClinicalVetServices) {
    $serviceType = $request->input('service_type', 'grooming');
    $isStayService = in_array($serviceType, ['hotel', 'combo'], true);
    $isPickup = $request->boolean('pickup_service') || in_array($request->input('service_method'), ['pickup_delivery', 'pickup'], true);

    if (! $request->filled('check_out_date') && $request->filled('checkout_date')) {
        $request->merge(['check_out_date' => $request->input('checkout_date')]);
    }

    $request->validate([
        'terms_accepted' => 'accepted',
        'service_type' => 'nullable|in:grooming,vet,hotel,combo,boarding',
        'booking_date' => 'nullable|date|after_or_equal:today',
        'booking_slot' => 'nullable|string|max:50',
        'customer_name' => 'nullable|string|max:100',
        'owner_name' => 'nullable|string|max:100',
        'customer_phone' => 'nullable|string|max:20',
        'owner_phone' => 'nullable|string|max:20',
        'pet_name' => 'nullable|string|max:100',
        'pet_weight' => 'nullable|numeric|min:0.1|max:200',
        'duration_days' => 'nullable|integer|min:1|max:60',
        'duration_nights' => 'nullable|integer|min:1|max:60',
        'check_out_date' => $isStayService ? 'nullable|date|after:booking_date' : 'nullable|date',
        'pickup_address' => $isPickup ? 'required|string|max:1000' : 'nullable|string|max:1000',
        'pickup_maps_link' => 'nullable|url|max:500',
    ], [
        'terms_accepted.accepted' => 'Anda wajib menyetujui Ketentuan Reservasi MEOW Purwokerto sebelum menyelesaikan reservasi.',
        'terms_accepted.required' => 'Anda wajib menyetujui Ketentuan Reservasi MEOW Purwokerto sebelum menyelesaikan reservasi.',
        'booking_date.after_or_equal' => 'Tanggal reservasi tidak boleh di masa lalu.',
        'check_out_date.date' => 'Format tanggal check-out tidak valid.',
        'check_out_date.after' => 'Tanggal check-out harus minimal 1 hari setelah tanggal check-in.',
        'pickup_address.required' => 'Alamat lengkap penjemputan wajib diisi jika memilih layanan antar-jemput.',
        'pickup_maps_link.url' => 'Format tautan Google Maps penjemputan tidak valid.',
    ]);

    $clinicalVetMap = collect($getClinicalVetServices())->keyBy('id');

    $packageId = $request->input('service_package_id');
    $selectedVetOption = null;

    if ($serviceType === 'vet') {
        $vetKey = (string) ($request->input('selected_vet_package') ?? $packageId ?? '');
        $dbVetPackage = null;
        if (is_numeric($vetKey)) {
            $dbVetPackage = ServicePackage::where('service_type', 'vet')->find((int) $vetKey);
        } elseif ($vetKey !== '') {
            $dbVetPackage = ServicePackage::where('service_type', 'vet')->where('slug', $vetKey)->first();
        }

        if ($dbVetPackage !== null) {
            $packageId = $dbVetPackage->id;
            $selectedVetOption = [
                'id' => $dbVetPackage->slug,
                'name' => $dbVetPackage->name,
                'price' => (int) $dbVetPackage->price,
            ];
        } elseif ($vetKey !== '' && $clinicalVetMap->has($vetKey)) {
            $selectedVetOption = $clinicalVetMap->get($vetKey);
            $packageId = ServicePackage::where('is_active', true)->value('id') ?? ServicePackage::first()?->id;
        }
    }

    if (! $packageId || ! is_numeric($packageId)) {
        $selectedPackageRaw = match ($serviceType) {
            'vet' => $request->input('selected_vet_package'),
            'hotel' => $request->input('selected_hotel_package') ?? $request->input('hotel_package_id'),
            default => $request->input('selected_grooming_package') ?? $request->input('grooming_package_id'),
        };

        if (is_numeric($selectedPackageRaw)) {
            $packageId = (int) $selectedPackageRaw;
        } else {
            $lookupType = match ($serviceType) {
                'hotel' => 'boarding',
                'combo', 'vet' => 'grooming',
                default => $serviceType,
            };
            $packageId = ServicePackage::where('service_type', $lookupType)
                ->where('is_active', true)
                ->value('id') ?? ServicePackage::first()?->id;
        }
    }

    $petTypeRaw = strtolower((string) $request->input('pet_type', 'kucing'));
    $petType = 'lainnya';
    if (str_contains($petTypeRaw, 'kucing')) {
        $petType = 'kucing';
    } elseif (str_contains($petTypeRaw, 'anjing')) {
        $petType = 'anjing';
    }

    $slotRaw = strtolower((string) $request->input('booking_slot', $request->input('session_time', 'pagi')));
    $sessionTime = 'pagi';
    if (str_contains($slotRaw, 'siang') || str_contains($slotRaw, '13:') || str_contains($slotRaw, '14:')) {
        $sessionTime = 'siang';
    } elseif (str_contains($slotRaw, 'sore') || str_contains($slotRaw, 'malam') || str_contains($slotRaw, '15:') || str_contains($slotRaw, '16:') || str_contains($slotRaw, '17:') || str_contains($slotRaw, '18:')) {
        $sessionTime = 'sore';
    }

    $serviceMethod = $isPickup ? 'pickup_delivery' : 'walk_in';

    $customerName = $request->input('customer_name') ?? $request->input('owner_name') ?? 'Pelanggan Meow';
    $customerPhone = $request->input('customer_phone') ?? $request->input('owner_phone') ?? '081234567890';
    $petName = $request->input('pet_name') ?? 'Anabul';
    $bookingDate = $request->input('booking_date', now()->addDay()->toDateString());

    $checkOutDate = null;
    $durationNights = null;
    if ($isStayService) {
        $rawCheckOut = $request->input('check_out_date');
        if ($rawCheckOut) {
            $checkOutDate = Carbon::parse($rawCheckOut)->toDateString();
            $diffNights = (int) Carbon::parse($bookingDate)->diffInDays(Carbon::parse($checkOutDate), false);
            $durationNights = max(1, $diffNights);
        } else {
            $durationNights = max(1, (int) ($request->input('duration_nights') ?? $request->input('duration_days') ?? 1));
            $checkOutDate = Carbon::parse($bookingDate)->addDays($durationNights)->toDateString();
        }
    }

    $pickupAddress = trim((string) $request->input('pickup_address', ''));
    $pickupLandmark = trim((string) $request->input('pickup_landmark', ''));
    $pickupMapsLink = $isPickup ? trim((string) $request->input('pickup_maps_link', '')) : '';
    if ($isPickup && $pickupLandmark !== '') {
        $pickupAddress = $pickupAddress !== ''
            ? $pickupAddress.' (Patokan: '.$pickupLandmark.')'
            : 'Patokan: '.$pickupLandmark;
    }
    $pickupAddress = $pickupAddress !== '' ? $pickupAddress : null;
    $pickupMapsLink = $pickupMapsLink !== '' ? $pickupMapsLink : null;

    $package = ServicePackage::find($packageId) ?? ServicePackage::firstOrFail();

    if (! $package->is_active) {
        throw ValidationException::withMessages([
            'service_package_id' => 'Paket layanan yang dipilih sedang tidak tersedia. Silakan pilih paket lain.',
        ]);
    }
    $deliveryFee = ($serviceMethod === 'pickup_delivery')
        ? max(0, (int) store_setting('shipping_flat_fee', 15000))
        : 0;
    $durationDays = $durationNights ?? max(1, (int) ($request->input('duration_days', 1)));

    $comboSummaryNote = null;
    if ($serviceType === 'combo') {
        $groomingPkg = ServicePackage::find($request->input('grooming_package_id') ?? $request->input('selected_grooming_package'))
            ?? ServicePackage::where('service_type', 'grooming')->where('is_active', true)->first();
        $hotelPkg = ServicePackage::find($request->input('hotel_package_id') ?? $request->input('selected_hotel_package'))
            ?? ServicePackage::where('service_type', 'boarding')->where('is_active', true)->first();

        if (($groomingPkg && ! $groomingPkg->is_active) || ($hotelPkg && ! $hotelPkg->is_active)) {
            throw ValidationException::withMessages([
                'service_package_id' => 'Paket kombo yang dipilih sedang tidak tersedia. Silakan pilih paket lain.',
            ]);
        }

        if ($hotelPkg) {
            $package = $hotelPkg;
        }

        $groomingPrice = $groomingPkg?->price ?? 0;
        $hotelPricePerNight = $hotelPkg?->price ?? 0;
        $baseServicePrice = $groomingPrice + ($hotelPricePerNight * $durationDays);
        $comboSummaryNote = 'Paket Kombo: '.($groomingPkg?->name ?? 'Grooming').' + '.($hotelPkg?->name ?? 'Boarding')." ({$durationDays} malam)";
    } elseif ($serviceType === 'vet' && $selectedVetOption !== null) {
        $baseServicePrice = (int) $selectedVetOption['price'];
    } elseif ($serviceType === 'vet' && is_string($request->input('vet_service_name')) && $request->input('vet_service_name') !== '') {
        $matchedByName = $clinicalVetMap->firstWhere('name', $request->input('vet_service_name'));
        if ($matchedByName !== null) {
            $selectedVetOption = $matchedByName;
            $baseServicePrice = (int) $matchedByName['price'];
        } else {
            $baseServicePrice = $package->price * $durationDays;
        }
    } else {
        $baseServicePrice = $package->price * $durationDays;
    }

    $rawNotes = trim((string) ($request->input('special_notes') ?? $request->input('notes') ?? ''));
    $noteParts = [];
    if ($selectedVetOption !== null) {
        $noteParts[] = 'Layanan Klinik: '.$selectedVetOption['name'];
    }
    if ($comboSummaryNote !== null) {
        $noteParts[] = $comboSummaryNote;
    }
    $petBreed = trim((string) $request->input('pet_breed', ''));
    if ($petBreed !== '') {
        $noteParts[] = 'Ras: '.$petBreed;
    }
    if ($request->filled('booking_slot')) {
        $noteParts[] = 'Slot Jam: '.trim((string) $request->input('booking_slot'));
    }
    if ($rawNotes !== '') {
        $noteParts[] = $rawNotes;
    }
    $specialNotes = $noteParts !== [] ? implode(' | ', $noteParts) : null;

    $petAge = $request->input('pet_age');
    $petWeight = $request->filled('pet_weight')
        ? (float) $request->input('pet_weight')
        : 3.5;
    if (! $request->filled('pet_weight') && $petAge && preg_match('/([0-9]+(\.[0-9]+)?)\s*kg/i', (string) $petAge, $matches)) {
        $petWeight = (float) $matches[1];
    }

    $totalPrice = $baseServicePrice + $deliveryFee;

    $paymentMethod = $request->input('payment_method', 'pay_on_site');
    if (! in_array($paymentMethod, ['pay_on_site', 'qris', 'transfer', 'bank_transfer'])) {
        $paymentMethod = 'pay_on_site';
    }

    if ($paymentMethod !== 'pay_on_site' && ! Auth::check()) {
        $loginMessage = 'Silakan masuk ke akun terlebih dahulu untuk melakukan reservasi dengan metode QRIS atau Transfer Bank.';
        if ($request->wantsJson()) {
            return response()->json([
                'success' => false,
                'message' => $loginMessage,
                'redirect_url' => route('login'),
            ], 401);
        }

        return redirect()->route('login')->with('error', $loginMessage);
    }

    $uniqueCode = in_array($paymentMethod, ['qris', 'transfer', 'bank_transfer']) ? random_int(100, 999) : 0;
    $finalAmount = $totalPrice + $uniqueCode;

    $bookingCode = 'BK-'.strtoupper(Str::random(6));

    // Validasi slot jam yang sudah terlewat untuk hari ini (timezone WIB / Asia/Jakarta).
    $appTz = config('app.timezone', 'Asia/Jakarta');
    $nowWib = Carbon::now($appTz);
    $slotValue = trim((string) $request->input('booking_slot', ''));
    if ($slotValue !== '' && $bookingDate === $nowWib->toDateString() && preg_match('/(\d{2}):(\d{2})/', $slotValue, $timeMatch)) {
        $slotMinutes = ((int) $timeMatch[1] * 60) + (int) $timeMatch[2];
        $nowMinutes = ($nowWib->hour * 60) + $nowWib->minute;
        if ($slotMinutes <= $nowMinutes) {
            throw ValidationException::withMessages([
                'booking_slot' => 'Slot '.$slotValue.' untuk hari ini sudah terlewat. Silakan pilih slot jam berikutnya atau tanggal lain.',
            ]);
        }
    }

    // Validasi ketersediaan kamar / kandang hotel untuk layanan menginap.
    if ($isStayService && $checkOutDate !== null) {
        $totalActiveRooms = Schema::hasTable('hotel_rooms')
            ? HotelRoom::query()->active()->count()
            : count(config('store.hotel_rooms', []));

        if ($totalActiveRooms > 0) {
            $stayStart = Carbon::parse($bookingDate)->startOfDay();
            $stayEnd = Carbon::parse($checkOutDate)->startOfDay();

            $occupiedCount = Booking::query()
                ->whereIn('status', ['pending', 'confirmed', 'picked_up', 'in_progress', 'delivering'])
                ->where(function ($query): void {
                    $query->whereHas('servicePackage', function ($q): void {
                        $q->whereIn('service_type', ['boarding', 'hotel', 'combo']);
                    })->orWhereNotNull('hotel_room_id')
                        ->orWhereNotNull('check_out_date')
                        ->orWhere('special_notes', 'like', '%Paket Kombo:%');
                })
                ->get(['booking_date', 'check_out_date', 'duration_nights', 'duration_days'])
                ->filter(function (Booking $other) use ($stayStart, $stayEnd): bool {
                    $otherStart = Carbon::parse($other->booking_date)->startOfDay();
                    $otherEnd = $other->check_out_date
                        ? Carbon::parse($other->check_out_date)->startOfDay()
                        : $otherStart->copy()->addDays(max(1, (int) ($other->duration_nights ?? $other->duration_days ?? 1)));
                    if ($otherEnd->lessThanOrEqualTo($otherStart)) {
                        $otherEnd = $otherStart->copy()->addDay();
                    }

                    return $otherStart->lessThan($stayEnd) && $otherEnd->greaterThan($stayStart);
                })
                ->count();

            if ($occupiedCount >= $totalActiveRooms) {
                throw ValidationException::withMessages([
                    'check_out_date' => 'Mohon maaf, seluruh kamar penitipan pada rentang tanggal tersebut sudah penuh. Silakan pilih tanggal lain.',
                ]);
            }
        }
    }

    // Kapasitas slot ditegakkan di server (sebelumnya hanya tampilan):
    // satu slot jam per tanggal. Kunci cache menahan dua request bersamaan
    // sampai booking pertama tersimpan, jadi tidak bisa double-booking.
    $slotLock = null;
    if ($slotValue !== '') {
        $slotLock = Cache::lock('booking-slot:'.$bookingDate.':'.md5($slotValue), 10);
        $slotLock->block(5);

        $slotTaken = Booking::query()
            ->where('status', '!=', 'cancelled')
            ->whereDate('booking_date', $bookingDate)
            ->where('special_notes', 'like', '%Slot Jam: '.$slotValue.'%')
            ->exists();

        if ($slotTaken) {
            $slotLock->release();

            throw ValidationException::withMessages([
                'booking_slot' => 'Slot '.$slotValue.' pada tanggal tersebut sudah penuh. Silakan pilih slot lain.',
            ]);
        }
    }

    try {
        $booking = Booking::create([
            'booking_code' => $bookingCode,
            'user_id' => Auth::id(),
            'service_package_id' => $package->id,
            'customer_name' => $customerName,
            'customer_phone' => $customerPhone,
            'pet_name' => $petName,
            'pet_type' => $petType,
            'pet_weight' => $petWeight,
            'special_notes' => $specialNotes,
            'booking_date' => $bookingDate,
            'check_out_date' => $checkOutDate,
            'session_time' => $sessionTime,
            'duration_days' => $durationDays,
            'duration_nights' => $durationNights,
            'service_method' => $serviceMethod,
            'pickup_address' => $pickupAddress,
            'pickup_maps_link' => $pickupMapsLink,
            'delivery_fee' => $deliveryFee,
            'total_price' => $totalPrice,
            'payment_method' => $paymentMethod,
            'unique_code' => $uniqueCode,
            'final_amount' => $finalAmount,
            'payment_status' => 'unpaid',
            'status' => 'pending',
        ]);
    } finally {
        $slotLock?->release();
    }

    if ($paymentMethod !== 'pay_on_site') {
        $redirectUrl = route('bookings.payment', $booking->id);
        $statusMessage = "Reservasi #{$bookingCode} berhasil dibuat! Silakan selesaikan pembayaran.";
    } else {
        $redirectUrl = Auth::check() ? route('account.orders', ['tab' => 'bookings']) : null;
        $statusMessage = "Reservasi #{$bookingCode} berhasil dibuat dengan metode Bayar di Kasir! Silakan bayar saat anabul tiba di toko atau selesai treatment.";
    }

    if ($request->wantsJson()) {
        return response()->json([
            'success' => true,
            'message' => $statusMessage,
            'booking_code' => $bookingCode,
            'booking' => $booking,
            'redirect_url' => $redirectUrl,
        ]);
    }

    if ($paymentMethod !== 'pay_on_site') {
        return redirect()->route('bookings.payment', $booking->id)
            ->with('status', $statusMessage);
    }

    if (Auth::check()) {
        return redirect()->route('account.orders', ['tab' => 'bookings'])
            ->with('status', $statusMessage);
    }

    return back()->with('status', $statusMessage);
})->middleware('throttle:20,1')->name('booking.post');

Route::get('/blog', function () {
    $posts = Post::with('user')
        ->where('is_published', true)
        ->latest('published_at')
        ->get();

    $featuredPost = $posts->first();

    return view('pages.public.blog', compact('featuredPost', 'posts'));
})->name('blog');

Route::get('/location', function () {
    $locationContent = WebsiteContent::location();

    return view('pages.public.location', compact('locationContent'));
})->name('location');

Route::get('/login', function () {
    return view('pages.auth.login');
})->name('login');

Route::get('/auth/google', [GoogleAuthController::class, 'redirect'])->name('google.login');
Route::get('/auth/google/callback', [GoogleAuthController::class, 'callback'])->name('google.callback');

Route::post('/login', function (Request $request) {
    $credentials = $request->validate([
        'username' => 'nullable|string',
        'email' => 'nullable|string',
        'password' => 'required|string',
    ], [
        'password.required' => 'Kata sandi wajib diisi.',
    ]);

    $identifier = trim((string) ($credentials['username'] ?? $credentials['email'] ?? ''));

    if ($identifier === '') {
        return back()->withErrors([
            'username' => 'Alamat email atau username wajib diisi.',
        ])->onlyInput('username');
    }

    $user = User::where('username', $identifier)
        ->orWhere('email', $identifier)
        ->first();

    if (! $user) {
        return back()->withErrors([
            'username' => 'Akun dengan email atau username tersebut belum terdaftar. Silakan periksa kembali atau daftar akun baru.',
        ])->onlyInput('username');
    }

    if (! Hash::check($credentials['password'], $user->password)) {
        $passwordError = ! empty($user->google_id)
            ? 'Kata sandi yang Anda masukkan salah. Jika akun ini dibuat melalui Google, silakan klik tombol "Masuk dengan Google".'
            : 'Kata sandi yang Anda masukkan salah. Silakan coba lagi atau hubungi admin jika lupa kata sandi.';

        return back()->withErrors([
            'password' => $passwordError,
        ])->onlyInput('username');
    }

    Auth::login($user, $request->boolean('remember'));
    $request->session()->regenerate();

    if ($user->isAdmin()) {
        return redirect()->route('admin.dashboard');
    }

    return redirect()->route('home')->with('status', 'Selamat datang kembali, '.$user->name.'! Berhasil masuk ke akun.');
})->middleware('throttle:10,1')->name('login.post');

Route::post('/logout', function (Request $request) {
    Auth::logout();
    $request->session()->invalidate();
    $request->session()->regenerateToken();

    return redirect()->route('home')->with('status', 'Anda telah berhasil keluar dari akun.');
})->name('logout');

Route::get('/register', function () {
    return view('pages.auth.register');
})->name('register');

Route::post('/register', function (Request $request) {
    $validated = $request->validate([
        'name' => 'required|string|max:100',
        'phone' => ['nullable', 'string', 'max:25', 'regex:/^[0-9+\-\s()]{8,25}$/'],
        'email' => ['required', 'string', 'email', 'max:150', 'unique:users,email', User::reservedEmailRule()],
        'username' => ['nullable', 'string', 'max:50', 'unique:users,username', User::reservedUsernameRule()],
        'password' => 'required|string|min:8|confirmed',
    ], [
        'name.required' => 'Nama lengkap wajib diisi.',
        'name.max' => 'Nama lengkap maksimal 100 karakter.',
        'phone.max' => 'Nomor WhatsApp / HP maksimal 25 karakter.',
        'phone.regex' => 'Format nomor WhatsApp / HP tidak valid (minimal 8 digit angka).',
        'email.required' => 'Alamat email wajib diisi.',
        'email.email' => 'Format alamat email tidak valid (contoh: nama@email.com).',
        'email.max' => 'Alamat email maksimal 150 karakter.',
        'email.unique' => 'Alamat email tersebut sudah terdaftar. Silakan masuk atau gunakan email lain.',
        'username.max' => 'Username maksimal 50 karakter.',
        'username.unique' => 'Username tersebut sudah digunakan. Silakan pilih username lain.',
        'password.required' => 'Kata sandi wajib diisi.',
        'password.min' => 'Kata sandi minimal harus 8 karakter.',
        'password.confirmed' => 'Konfirmasi kata sandi tidak cocok dengan kata sandi yang dimasukkan.',
    ]);

    $user = User::create([
        'name' => $validated['name'],
        'phone' => ! empty($validated['phone']) ? trim($validated['phone']) : null,
        'email' => $validated['email'],
        'username' => ! empty($validated['username']) ? $validated['username'] : (Str::slug($validated['name']).rand(100, 999)),
        'password' => Hash::make($validated['password']),
        'role' => 'pelanggan',
    ]);

    Auth::login($user);
    $request->session()->regenerate();

    return redirect()->route('home')->with('status', 'Pendaftaran berhasil! Selamat datang di MEOW Pet Shop n Care, '.$user->name.'.');
})->middleware('throttle:10,1')->name('register.post');

// Pelanggan: Alur Checkout & Customer Portal
Route::middleware('auth')->group(function () {
    Route::get('/checkout', [OrderCheckoutController::class, 'index'])->name('checkout.index');
    Route::post('/checkout', [OrderCheckoutController::class, 'store'])->name('checkout.store');

    Route::get('/orders/{order}/payment', [OrderPaymentController::class, 'show'])->name('orders.payment');
    Route::post('/orders/{order}/payment-proof', [OrderPaymentController::class, 'uploadProof'])->name('orders.payment.upload');

    Route::get('/bookings/{booking}/payment', [BookingPaymentController::class, 'show'])->name('bookings.payment');
    Route::post('/bookings/{booking}/payment-proof', [BookingPaymentController::class, 'uploadProof'])->name('bookings.payment.upload');

    Route::get('/account', function () {
        return redirect()->route('account.orders', ['tab' => 'profile']);
    })->name('account.index');
    Route::put('/account/profile', [CustomerPortalController::class, 'updateProfile'])->name('account.profile.update');
    Route::put('/account/password', [CustomerPortalController::class, 'updatePassword'])->name('account.password.update');
    Route::get('/account/orders', [CustomerPortalController::class, 'index'])->name('account.orders');
    Route::patch('/account/orders/{order:order_code}/confirm-received', [CustomerPortalController::class, 'confirmOrderReceived'])->name('account.orders.confirm-received');
    Route::get('/orders', function () {
        return redirect()->route('account.orders', ['tab' => 'orders']);
    })->name('orders.index');
    Route::get('/account/orders/{order:order_code}', [CustomerPortalController::class, 'showOrder'])->name('account.orders.show');
});

// Admin Panel Routes (Protected by AdminMiddleware)
Route::prefix('admin')->name('admin.')->middleware('admin')->group(function () {
    Route::get('/', function () {
        $appTz = config('app.timezone', 'Asia/Jakarta');
        $today = Carbon::now($appTz)->startOfDay();
        $todayDate = $today->toDateString();
        $isStaff = auth()->check() && auth()->user()->isStaff();

        // Total Pendapatan: hanya dihitung & dikirim untuk Admin & Super Admin (disembunyikan dari Staff)
        $totalRevenue = null;
        if (! $isStaff) {
            $paidOrdersTotalRevenue = (int) Order::where('status', '!=', 'cancelled')
                ->where(function ($query): void {
                    $query->where('payment_status', 'paid')
                        ->orWhere(function ($q): void {
                            $q->where('status', 'completed')
                                ->where('payment_status', '!=', 'rejected');
                        });
                })
                ->selectRaw('COALESCE(SUM(CASE WHEN final_amount > 0 THEN final_amount ELSE total_amount END), 0) as total')
                ->value('total');

            $paidBookingsTotalRevenue = (int) Booking::where('status', '!=', 'cancelled')
                ->where(function ($query): void {
                    $query->where('payment_status', 'paid')
                        ->orWhere(function ($q): void {
                            $q->where('status', 'completed')
                                ->where('payment_status', '!=', 'rejected');
                        });
                })
                ->selectRaw('COALESCE(SUM(CASE WHEN final_amount > 0 THEN final_amount ELSE total_price END), 0) as total')
                ->value('total');

            $totalRevenue = $paidOrdersTotalRevenue + $paidBookingsTotalRevenue;
        }

        $todayBookingsCount = Booking::whereDate('booking_date', $todayDate)
            ->where('status', '!=', 'cancelled')
            ->count();
        $pendingBookingsCount = Booking::where('status', 'pending')->count();
        $confirmedBookingsCount = Booking::where('status', 'confirmed')->count();

        // Dokter Hewan Jaga: pasien dokter hewan yang jadwalnya jatuh hari ini dan tidak dibatalkan
        $todayVetBookingsCount = Booking::whereDate('booking_date', $todayDate)
            ->where('status', '!=', 'cancelled')
            ->where(function ($query): void {
                $query->whereHas('servicePackage', function ($q): void {
                    $q->where('service_type', 'vet');
                })->orWhere('special_notes', 'like', '%Layanan Klinik:%');
            })
            ->count();

        // Okupansi Hotel Ber-AC dinamis dari tabel hotel_rooms + reservasi boarding/hotel/kombo aktif hari ini
        $dbRooms = Schema::hasTable('hotel_rooms')
            ? HotelRoom::query()->ordered()->get()
            : collect();

        $hotelRooms = $dbRooms->isNotEmpty()
            ? $dbRooms->map(static fn (HotelRoom $room): array => [
                'id' => $room->id,
                'code' => $room->code,
                'tier' => $room->tier,
                'label' => $room->label,
                'status' => $room->status,
                'occupied' => false,
                'pet_name' => null,
            ])->all()
            : collect(config('store.hotel_rooms', []))->map(static fn (array $room): array => [
                'id' => null,
                'code' => $room['code'],
                'tier' => $room['tier'] ?? 'standard',
                'label' => $room['label'] ?? $room['code'],
                'status' => 'active',
                'occupied' => false,
                'pet_name' => null,
            ])->all();

        $activeStayBookings = Booking::with('servicePackage:id,name,service_type')
            ->whereIn('status', ['confirmed', 'picked_up', 'in_progress', 'delivering'])
            ->whereDate('booking_date', '<=', $todayDate)
            ->where(function ($query): void {
                $query->whereHas('servicePackage', function ($q): void {
                    $q->whereIn('service_type', ['boarding', 'hotel', 'combo']);
                })->orWhereNotNull('hotel_room_id')
                    ->orWhereNotNull('check_out_date')
                    ->orWhere('special_notes', 'like', '%Paket Kombo:%');
            })
            ->orderBy('booking_date')
            ->get()
            ->filter(function (Booking $booking) use ($today): bool {
                $checkIn = Carbon::parse($booking->booking_date)->startOfDay();
                if ($booking->check_out_date) {
                    $checkOut = Carbon::parse($booking->check_out_date)->startOfDay();
                } else {
                    $nights = max(1, (int) ($booking->duration_nights ?? $booking->duration_days ?? 1));
                    $checkOut = $checkIn->copy()->addDays($nights);
                }

                return $today->greaterThanOrEqualTo($checkIn) && $today->lessThanOrEqualTo($checkOut);
            })
            ->values();

        // 1) Tempatkan booking yang sudah ditetapkan ke kamar spesifik terlebih dahulu
        $unassignedStays = collect();
        foreach ($activeStayBookings as $booking) {
            if ($booking->hotel_room_id !== null) {
                $matchedIdx = collect($hotelRooms)->search(
                    static fn (array $room): bool => (int) ($room['id'] ?? 0) === (int) $booking->hotel_room_id
                );
                if ($matchedIdx !== false && ! $hotelRooms[$matchedIdx]['occupied']) {
                    $hotelRooms[$matchedIdx]['occupied'] = true;
                    $hotelRooms[$matchedIdx]['pet_name'] = $booking->pet_name ?: 'Anabul';

                    continue;
                }
            }
            $unassignedStays->push($booking);
        }

        // 2) Booking lama tanpa hotel_room_id ditempatkan otomatis ke kamar aktif yang kosong
        $assignBookingToRoom = function (Booking $booking, string $preferredTier) use (&$hotelRooms): void {
            foreach ($hotelRooms as $idx => $room) {
                if (($room['status'] ?? 'active') === 'active' && ! $room['occupied'] && $room['tier'] === $preferredTier) {
                    $hotelRooms[$idx]['occupied'] = true;
                    $hotelRooms[$idx]['pet_name'] = $booking->pet_name ?: 'Anabul';

                    return;
                }
            }
            foreach ($hotelRooms as $idx => $room) {
                if (($room['status'] ?? 'active') === 'active' && ! $room['occupied']) {
                    $hotelRooms[$idx]['occupied'] = true;
                    $hotelRooms[$idx]['pet_name'] = $booking->pet_name ?: 'Anabul';

                    return;
                }
            }
        };

        $vipOccupants = $unassignedStays->filter(function (Booking $booking): bool {
            return str_contains(strtolower((string) ($booking->servicePackage?->name ?? '')), 'vip');
        })->values();
        $standardOccupants = $unassignedStays->reject(function (Booking $booking): bool {
            return str_contains(strtolower((string) ($booking->servicePackage?->name ?? '')), 'vip');
        })->values();

        foreach ($vipOccupants as $booking) {
            $assignBookingToRoom($booking, 'vip');
        }
        foreach ($standardOccupants as $booking) {
            $assignBookingToRoom($booking, 'standard');
        }

        $activeRoomsCollection = collect($hotelRooms)->where('status', 'active');
        $hotelTotalRooms = $activeRoomsCollection->count();
        $hotelOccupiedCount = $activeRoomsCollection->where('occupied', true)->count();
        $hotelVacantCount = max(0, $hotelTotalRooms - $hotelOccupiedCount);
        $hotelOccupancyPercent = $hotelTotalRooms > 0
            ? (int) round(($hotelOccupiedCount / $hotelTotalRooms) * 100)
            : 0;

        $totalOrdersCount = Order::count();
        $pendingOrdersCount = Order::whereIn('status', ['pending', 'processing'])->count();

        $lowStockThreshold = max(1, (int) store_setting('low_stock_threshold', 5));
        $lowStockProducts = Product::with('category')
            ->where('stock', '<', $lowStockThreshold)
            ->where('is_active', true)
            ->get();

        $totalProductsCount = Product::count();
        $totalCustomersCount = User::where('role', 'pelanggan')->count();

        // Grafik Pendapatan Lunas 7 Hari Terakhir (hanya untuk Admin & Super Admin)
        $revenueChartDays = collect();
        $revenueSevenDayTotal = null;
        $maxDailyRevenue = null;

        if (! $isStaff) {
            $chartStart = Carbon::now($appTz)->subDays(6)->startOfDay();
            $chartEnd = Carbon::now($appTz)->endOfDay();

            $paidOrdersLast7Days = Order::select('id', 'total_amount', 'final_amount', 'created_at')
                ->where('status', '!=', 'cancelled')
                ->where(function ($query): void {
                    $query->where('payment_status', 'paid')
                        ->orWhere(function ($q): void {
                            $q->where('status', 'completed')
                                ->where('payment_status', '!=', 'rejected');
                        });
                })
                ->whereBetween('created_at', [$chartStart, $chartEnd])
                ->get()
                ->groupBy(fn (Order $order): string => $order->created_at->timezone($appTz)->toDateString())
                ->map(fn ($items): int => (int) $items->sum(fn (Order $o): int => $o->final_amount > 0 ? $o->final_amount : $o->total_amount));

            $paidBookingsLast7Days = Booking::select('id', 'total_price', 'final_amount', 'created_at')
                ->where('status', '!=', 'cancelled')
                ->where(function ($query): void {
                    $query->where('payment_status', 'paid')
                        ->orWhere(function ($q): void {
                            $q->where('status', 'completed')
                                ->where('payment_status', '!=', 'rejected');
                        });
                })
                ->whereBetween('created_at', [$chartStart, $chartEnd])
                ->get()
                ->groupBy(fn (Booking $booking): string => $booking->created_at->timezone($appTz)->toDateString())
                ->map(fn ($items): int => (int) $items->sum(fn (Booking $b): int => $b->final_amount > 0 ? $b->final_amount : $b->total_price));

            $revenueChartDays = collect(range(6, 0))->map(function (int $daysAgo) use ($appTz, $paidOrdersLast7Days, $paidBookingsLast7Days): array {
                $day = Carbon::now($appTz)->subDays($daysAgo);
                $dateKey = $day->toDateString();
                $ordersRevenue = (int) ($paidOrdersLast7Days[$dateKey] ?? 0);
                $bookingsRevenue = (int) ($paidBookingsLast7Days[$dateKey] ?? 0);

                return [
                    'date' => $dateKey,
                    'day_short' => $day->locale('id')->translatedFormat('D'),
                    'date_short' => $day->locale('id')->translatedFormat('d M'),
                    'full_date' => $day->locale('id')->translatedFormat('l, d F Y'),
                    'orders_revenue' => $ordersRevenue,
                    'bookings_revenue' => $bookingsRevenue,
                    'total' => $ordersRevenue + $bookingsRevenue,
                    'is_today' => $daysAgo === 0,
                ];
            });

            $revenueSevenDayTotal = (int) $revenueChartDays->sum('total');
            $maxDailyRevenue = (int) max(1, (int) $revenueChartDays->max('total'));
            $revenueChartDays = $revenueChartDays->map(function (array $day) use ($maxDailyRevenue): array {
                $day['height_percent'] = $day['total'] > 0
                    ? max(10, (int) round(($day['total'] / $maxDailyRevenue) * 100))
                    : 0;

                return $day;
            })->values();
        }

        // Daftar 5 Aktivitas Terbaru (Gabungan Order Produk & Booking Layanan)
        $latestOrders = Order::select('id', 'order_code', 'customer_name', 'status', 'payment_status', 'total_amount', 'final_amount', 'created_at')
            ->latest()
            ->take(5)
            ->get()
            ->map(function (Order $order) use ($appTz, $isStaff): array {
                $statusMeta = match ($order->status) {
                    'completed' => ['label' => 'Selesai', 'class' => 'bg-emerald-50 text-emerald-700 border-emerald-200'],
                    'processing' => ['label' => 'Sedang Diproses', 'class' => 'bg-blue-50 text-blue-700 border-blue-200'],
                    'shipping' => ['label' => 'Dalam Pengiriman', 'class' => 'bg-indigo-50 text-indigo-700 border-indigo-200'],
                    'cancelled' => ['label' => 'Dibatalkan', 'class' => 'bg-rose-50 text-rose-700 border-rose-200'],
                    default => ['label' => 'Menunggu Konfirmasi', 'class' => 'bg-amber-50 text-amber-700 border-amber-200'],
                };

                return [
                    'type' => 'order',
                    'type_label' => 'Produk',
                    'code' => '#'.$order->order_code,
                    'customer_name' => $order->customer_name,
                    'subtitle' => $isStaff
                        ? 'Pesanan Produk'
                        : 'Pesanan Produk • Rp '.number_format($order->final_amount ?: $order->total_amount, 0, ',', '.'),
                    'status_label' => $statusMeta['label'],
                    'status_class' => $statusMeta['class'],
                    'created_at' => $order->created_at,
                    'time_label' => $order->created_at->timezone($appTz)->locale('id')->translatedFormat('d M Y, H:i').' WIB',
                    'detail_url' => route('admin.orders.index', ['search' => $order->order_code]),
                ];
            });

        $latestBookings = Booking::with('servicePackage:id,name')
            ->select('id', 'booking_code', 'service_package_id', 'customer_name', 'pet_name', 'status', 'payment_status', 'total_price', 'final_amount', 'created_at')
            ->latest()
            ->take(5)
            ->get()
            ->map(function (Booking $booking) use ($appTz): array {
                $statusClass = match ($booking->status) {
                    'completed' => 'bg-emerald-50 text-emerald-700 border-emerald-200',
                    'confirmed' => 'bg-sky-50 text-sky-700 border-sky-200',
                    'picked_up' => 'bg-indigo-50 text-indigo-700 border-indigo-200',
                    'in_progress' => 'bg-purple-50 text-purple-700 border-purple-200',
                    'delivering' => 'bg-blue-50 text-blue-700 border-blue-200',
                    'cancelled' => 'bg-rose-50 text-rose-700 border-rose-200',
                    default => 'bg-amber-50 text-amber-700 border-amber-200',
                };

                return [
                    'type' => 'booking',
                    'type_label' => 'Layanan',
                    'code' => '#'.$booking->booking_code,
                    'customer_name' => $booking->customer_name,
                    'subtitle' => ($booking->pet_name ?: 'Anabul').' • '.($booking->servicePackage?->name ?? 'Layanan MEOW'),
                    'status_label' => $booking->status_label,
                    'status_class' => $statusClass,
                    'created_at' => $booking->created_at,
                    'time_label' => $booking->created_at->timezone($appTz)->locale('id')->translatedFormat('d M Y, H:i').' WIB',
                    'detail_url' => route('admin.bookings.index', ['search' => $booking->booking_code]),
                ];
            });

        $recentActivities = $latestOrders
            ->concat($latestBookings)
            ->sortByDesc(fn (array $item): int => $item['created_at']?->getTimestamp() ?? 0)
            ->take(5)
            ->values();

        return view('pages.admin.dashboard', compact(
            'isStaff',
            'totalRevenue',
            'todayBookingsCount',
            'pendingBookingsCount',
            'confirmedBookingsCount',
            'todayVetBookingsCount',
            'hotelRooms',
            'hotelTotalRooms',
            'hotelOccupiedCount',
            'hotelVacantCount',
            'hotelOccupancyPercent',
            'totalOrdersCount',
            'pendingOrdersCount',
            'lowStockProducts',
            'lowStockThreshold',
            'totalProductsCount',
            'totalCustomersCount',
            'revenueChartDays',
            'revenueSevenDayTotal',
            'maxDailyRevenue',
            'recentActivities'
        ));
    })->name('dashboard');

    // Operasional Toko: Transaksi Produk
    Route::get('/orders', [AdminOrderController::class, 'index'])->name('orders.index');
    Route::patch('/orders/{order}/status', [AdminOrderController::class, 'updateStatus'])->name('orders.update-status');
    Route::post('/orders/{order}/verify-payment', [AdminOrderController::class, 'verifyPayment'])
        ->middleware('admin.only')
        ->name('orders.verify-payment');
    Route::post('/orders/{order}/reject-payment', [AdminOrderController::class, 'rejectPayment'])
        ->middleware('admin.only')
        ->name('orders.reject-payment');

    // Operasional Toko: Transaksi Layanan
    Route::get('/bookings', [AdminBookingController::class, 'index'])->name('bookings.index');
    Route::patch('/bookings/{booking}/status', [AdminBookingController::class, 'updateStatus'])->name('bookings.update-status');
    Route::post('/bookings/{booking}/verify-payment', [AdminBookingController::class, 'verifyPayment'])->name('bookings.verify-payment');
    Route::post('/bookings/{booking}/reject-payment', [AdminBookingController::class, 'rejectPayment'])->name('bookings.reject-payment');

    // Khusus Admin & Super Admin (Staff diblokir 403)
    Route::middleware('admin.only')->group(function () {
        // Tambah Transaksi Manual (Walk-in / WhatsApp)
        Route::post('/orders', [AdminOrderController::class, 'store'])->name('orders.store');
        Route::post('/bookings', [AdminBookingController::class, 'store'])->name('bookings.store');

        // Master Data: CRUD Katalog Produk
        Route::get('/products', [AdminProductController::class, 'index'])->name('products.index');
        Route::post('/products', [AdminProductController::class, 'store'])->name('products.store');
        Route::put('/products/{product}', [AdminProductController::class, 'update'])->name('products.update');
        Route::delete('/products/{product}', [AdminProductController::class, 'destroy'])->name('products.destroy');

        // Master Data: CRUD Kelola Layanan
        Route::get('/services', [AdminServicePackageController::class, 'index'])->name('services.index');
        Route::post('/services', [AdminServicePackageController::class, 'store'])->name('services.store');
        Route::put('/services/{service}', [AdminServicePackageController::class, 'update'])->name('services.update');
        Route::delete('/services/{service}', [AdminServicePackageController::class, 'destroy'])->name('services.destroy');

        // Master Data: CRUD Kamar Hotel
        Route::get('/hotel-rooms', [AdminHotelRoomController::class, 'index'])->name('hotel-rooms.index');
        Route::post('/hotel-rooms', [AdminHotelRoomController::class, 'store'])->name('hotel-rooms.store');
        Route::put('/hotel-rooms/{hotelRoom}', [AdminHotelRoomController::class, 'update'])->name('hotel-rooms.update');
        Route::delete('/hotel-rooms/{hotelRoom}', [AdminHotelRoomController::class, 'destroy'])->name('hotel-rooms.destroy');

        // Master Data: Pelanggan & Anabul (Read-only)
        Route::get('/customers', [AdminCustomerController::class, 'index'])->name('customers.index');

        // Laporan & Rekap Omzet
        Route::get('/reports', [AdminReportController::class, 'index'])->name('reports.index');

        // Konten Website: CRUD Kelola Blog
        Route::get('/blogs', [AdminBlogController::class, 'index'])->name('blogs.index');
        Route::post('/blogs', [AdminBlogController::class, 'store'])->name('blogs.store');
        Route::put('/blogs/{post}', [AdminBlogController::class, 'update'])->name('blogs.update');
        Route::delete('/blogs/{post}', [AdminBlogController::class, 'destroy'])->name('blogs.destroy');
        Route::patch('/blogs/{post}/status', [AdminBlogController::class, 'toggleStatus'])->name('blogs.update-status');

        // Konten Website: Kelola Halaman (Banner Beranda, Tentang Kami, Lokasi)
        Route::get('/website-content', [AdminWebsiteContentController::class, 'index'])->name('content.index');
        Route::put('/website-content/banners', [AdminWebsiteContentController::class, 'updateBanners'])->name('content.banners.update');
        Route::put('/website-content/about', [AdminWebsiteContentController::class, 'updateAbout'])->name('content.about.update');
        Route::put('/website-content/location', [AdminWebsiteContentController::class, 'updateLocation'])->name('content.location.update');
    });

    // Superadmin: Kelola Akun Pengguna
    Route::get('/users', [AdminUserController::class, 'index'])->name('users.index');
    Route::post('/users', [AdminUserController::class, 'store'])->name('users.store');
    Route::put('/users/{user}', [AdminUserController::class, 'update'])->name('users.update');
    Route::delete('/users/{user}', [AdminUserController::class, 'destroy'])->name('users.destroy');

    // Pengaturan Akun: Profil, Biodata & Password
    Route::get('/settings', [AdminProfileController::class, 'index'])->name('settings.index');
    Route::put('/settings/profile', [AdminProfileController::class, 'updateProfile'])->name('settings.profile');
    Route::put('/settings/password', [AdminProfileController::class, 'updatePassword'])->name('settings.password');
    Route::delete('/settings/avatar', [AdminProfileController::class, 'deleteAvatar'])->name('settings.avatar.delete');

    // Khusus Super Admin: Hapus Transaksi (hanya cancelled atau pending+unpaid)
    Route::middleware('superadmin')->group(function () {
        Route::delete('/orders/{order}', [AdminOrderController::class, 'destroy'])->name('orders.destroy');
        Route::delete('/bookings/{booking}', [AdminBookingController::class, 'destroy'])->name('bookings.destroy');
    });

    // Pengaturan Toko Dinamis (Khusus Super Admin)
    Route::middleware('superadmin')->prefix('settings/store')->name('settings.store.')->group(function () {
        Route::put('/profile', [AdminProfileController::class, 'updateStoreProfile'])->name('profile');
        Route::put('/payment', [AdminProfileController::class, 'updateStorePayment'])->name('payment');
        Route::put('/shipping', [AdminProfileController::class, 'updateStoreShipping'])->name('shipping');
    });
});

// Shortcut Route: /superadmin (Protected by AdminMiddleware)
Route::get('/superadmin', function () {
    if (auth()->check() && auth()->user()->isSuperAdmin()) {
        return redirect()->route('admin.users.index');
    }

    return redirect()->route('admin.dashboard');
})->middleware('admin')->name('superadmin');
