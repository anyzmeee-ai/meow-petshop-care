@extends('layouts.admin')

@section('title', 'Transaksi Layanan & Reservasi')
@section('page_title', 'Transaksi Layanan')
@section('page_subtitle', 'Pantau jadwal reservasi grooming, konsultasi dokter hewan, dan penitipan hotel anabul.')

@section('content')
@php
    $isStaff = $isStaff ?? (auth()->check() && auth()->user()->isStaff());
    $isSuperAdmin = auth()->check() && auth()->user()->isSuperAdmin();
@endphp
<div class="space-y-6">

@if($errors->any())
    <div class="p-4 rounded-2xl bg-rose-50 border border-rose-200 text-rose-800 flex items-start justify-between gap-3 shadow-xs">
        <div class="flex items-start gap-3">
            <div class="w-8 h-8 rounded-xl bg-rose-100 flex items-center justify-center text-rose-600 shrink-0">
                <i data-lucide="alert-circle" class="w-5 h-5"></i>
            </div>
            <ul class="text-xs sm:text-sm font-semibold space-y-0.5 list-disc list-inside">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
        <button type="button" onclick="this.parentElement.remove()" class="text-rose-400 hover:text-rose-600 p-1">
            <i data-lucide="x" class="w-4 h-4"></i>
        </button>
    </div>
    @endif

    <!-- 4 Quick Stat Cards -->
    <div class="grid grid-cols-2 lg:grid-cols-4 gap-3 sm:gap-4">
        <div class="bg-white rounded-2xl sm:rounded-3xl p-3.5 sm:p-5 border border-stone-200/90 shadow-xs flex items-start sm:items-center justify-between gap-2 group hover:shadow-md transition-all">
            <div class="min-w-0">
                <span class="text-[10px] sm:text-[11px] font-bold text-stone-500 uppercase tracking-wider leading-tight block">Total Booking</span>
                <span class="text-xl sm:text-2xl font-black text-[#131b2e] mt-1 block">{{ $totalBookingsCount }}</span>
                <span class="text-[10px] sm:text-[11px] text-stone-500 font-medium leading-snug block">Semua reservasi masuk</span>
            </div>
            <div class="w-8 h-8 sm:w-10 sm:h-10 rounded-xl sm:rounded-2xl bg-stone-100 text-stone-600 flex items-center justify-center shrink-0 border border-stone-200/60 group-hover:bg-orange-50 group-hover:text-[#f97316] group-hover:border-orange-200 transition-colors">
                <i data-lucide="calendar" class="w-4 h-4 sm:w-5 sm:h-5"></i>
            </div>
        </div>

        <div class="bg-white rounded-2xl sm:rounded-3xl p-3.5 sm:p-5 border border-stone-200/90 shadow-xs flex items-start sm:items-center justify-between gap-2 group hover:shadow-md transition-all">
            <div class="min-w-0">
                <span class="text-[10px] sm:text-[11px] font-bold text-stone-500 uppercase tracking-wider leading-tight block">Menunggu Konfirmasi</span>
                <span class="text-xl sm:text-2xl font-black text-[#131b2e] mt-1 block">{{ $pendingCount }}</span>
                <span class="text-[10px] sm:text-[11px] text-stone-500 font-medium leading-snug block">Perlu cek ketersediaan slot</span>
            </div>
            <div class="w-8 h-8 sm:w-10 sm:h-10 rounded-xl sm:rounded-2xl bg-stone-100 text-stone-600 flex items-center justify-center shrink-0 border border-stone-200/60 group-hover:bg-orange-50 group-hover:text-[#f97316] group-hover:border-orange-200 transition-colors">
                <i data-lucide="clock" class="w-4 h-4 sm:w-5 sm:h-5"></i>
            </div>
        </div>

        <div class="bg-white rounded-2xl sm:rounded-3xl p-3.5 sm:p-5 border border-stone-200/90 shadow-xs flex items-start sm:items-center justify-between gap-2 group hover:shadow-md transition-all">
            <div class="min-w-0">
                <span class="text-[10px] sm:text-[11px] font-bold text-stone-500 uppercase tracking-wider leading-tight block">Aktif / Diproses</span>
                <span class="text-xl sm:text-2xl font-black text-[#131b2e] mt-1 block">{{ $activeProcessCount ?? 0 }}</span>
                <span class="text-[10px] sm:text-[11px] text-stone-500 font-medium leading-snug block">Dikonfirmasi, dijemput &amp; dilayani</span>
            </div>
            <div class="w-8 h-8 sm:w-10 sm:h-10 rounded-xl sm:rounded-2xl bg-stone-100 text-stone-600 flex items-center justify-center shrink-0 border border-stone-200/60 group-hover:bg-orange-50 group-hover:text-[#f97316] group-hover:border-orange-200 transition-colors">
                <i data-lucide="activity" class="w-4 h-4 sm:w-5 sm:h-5"></i>
            </div>
        </div>

        <div class="bg-white rounded-2xl sm:rounded-3xl p-3.5 sm:p-5 border border-stone-200/90 shadow-xs flex items-start sm:items-center justify-between gap-2 group hover:shadow-md transition-all">
            <div class="min-w-0">
                <span class="text-[10px] sm:text-[11px] font-bold text-stone-500 uppercase tracking-wider leading-tight block">Selesai Dilayani</span>
                <span class="text-xl sm:text-2xl font-black text-[#131b2e] mt-1 block">{{ $completedCount }}</span>
                <span class="text-[10px] sm:text-[11px] text-stone-500 font-medium leading-snug block">
                    Anabul sudah selesai
                    @if(($cancelledCount ?? 0) > 0)
                        • {{ $cancelledCount }} dibatalkan
                    @endif
                </span>
            </div>
            <div class="w-8 h-8 sm:w-10 sm:h-10 rounded-xl sm:rounded-2xl bg-stone-100 text-stone-600 flex items-center justify-center shrink-0 border border-stone-200/60 group-hover:bg-orange-50 group-hover:text-[#f97316] group-hover:border-orange-200 transition-colors">
                <i data-lucide="sparkles" class="w-4 h-4 sm:w-5 sm:h-5"></i>
            </div>
        </div>
    </div>

    <!-- Main Table Container -->
    <div class="bg-white rounded-3xl border border-stone-200/90 shadow-xs overflow-hidden">

        <!-- Quick Schedule Date Filter Pills -->
        <div class="px-4 sm:px-6 py-3 border-b border-stone-100 flex flex-col lg:flex-row lg:items-center justify-between gap-2.5 text-xs font-semibold bg-stone-50/40">
            <div class="flex items-center gap-2 overflow-x-auto pb-0.5 [scrollbar-width:none] [&::-webkit-scrollbar]:hidden">
                <span class="hidden sm:flex text-stone-400 text-[11px] uppercase tracking-wider shrink-0 mr-1 items-center gap-1 whitespace-nowrap">
                    <i data-lucide="calendar-range" class="w-3 h-3"></i> Filter Jadwal:
                </span>
                <a href="{{ route('admin.bookings.index', request()->except('date_preset', 'booking_date', 'date_from', 'date_to', 'page')) }}"
                   class="px-3 py-1.5 rounded-xl transition-colors shrink-0 whitespace-nowrap {{ !request('date_preset') && !request('booking_date') && !request('date_from') && !request('date_to') ? 'bg-[#131b2e] text-white font-bold shadow-xs' : 'bg-stone-100 text-stone-600 hover:bg-stone-200' }}">
                    Semua Jadwal
                </a>
                <a href="{{ route('admin.bookings.index', array_merge(request()->except('date_preset', 'booking_date', 'date_from', 'date_to', 'page'), ['date_preset' => 'today'])) }}"
                   class="px-3 py-1.5 rounded-xl transition-colors shrink-0 whitespace-nowrap flex items-center gap-1.5 {{ request('date_preset') === 'today' && !request('booking_date') && !request('date_from') && !request('date_to') ? 'bg-[#f97316] text-white font-bold shadow-xs' : 'bg-orange-50 text-orange-800 hover:bg-orange-100 border border-orange-200' }}">
                    <span>Hari Ini</span>
                    @if(($todayScheduleCount ?? 0) > 0)
                        <span class="px-1.5 py-0.2 rounded-full text-[10px] font-black {{ request('date_preset') === 'today' && !request('booking_date') && !request('date_from') && !request('date_to') ? 'bg-white text-[#f97316]' : 'bg-[#f97316] text-white' }}">{{ $todayScheduleCount }}</span>
                    @endif
                </a>
                <a href="{{ route('admin.bookings.index', array_merge(request()->except('date_preset', 'booking_date', 'date_from', 'date_to', 'page'), ['date_preset' => 'tomorrow'])) }}"
                   class="px-3 py-1.5 rounded-xl transition-colors shrink-0 whitespace-nowrap {{ request('date_preset') === 'tomorrow' && !request('booking_date') && !request('date_from') && !request('date_to') ? 'bg-[#131b2e] text-white font-bold shadow-xs' : 'bg-stone-100 text-stone-600 hover:bg-stone-200' }}">
                    Besok
                </a>
                <a href="{{ route('admin.bookings.index', array_merge(request()->except('date_preset', 'booking_date', 'date_from', 'date_to', 'page'), ['date_preset' => 'this_week'])) }}"
                   class="px-3 py-1.5 rounded-xl transition-colors shrink-0 whitespace-nowrap {{ request('date_preset') === 'this_week' && !request('booking_date') && !request('date_from') && !request('date_to') ? 'bg-[#131b2e] text-white font-bold shadow-xs' : 'bg-stone-100 text-stone-600 hover:bg-stone-200' }}">
                    Minggu Ini
                </a>
            </div>

            <form method="GET" action="{{ route('admin.bookings.index') }}" class="flex items-center gap-2 w-full sm:w-auto shrink-0">
                @if(request('search'))
                    <input type="hidden" name="search" value="{{ request('search') }}">
                @endif
                @if(request('status'))
                    <input type="hidden" name="status" value="{{ request('status') }}">
                @endif
                @if(request('service_type'))
                    <input type="hidden" name="service_type" value="{{ request('service_type') }}">
                @endif
                @if(request('payment_status'))
                    <input type="hidden" name="payment_status" value="{{ request('payment_status') }}">
                @endif
                @if(request('service_method'))
                    <input type="hidden" name="service_method" value="{{ request('service_method') }}">
                @endif
                @if(request('session_time'))
                    <input type="hidden" name="session_time" value="{{ request('session_time') }}">
                @endif
                @if(request('sort'))
                    <input type="hidden" name="sort" value="{{ request('sort') }}">
                @endif
                <x-admin.date-range-picker
                    start-name="date_from"
                    end-name="date_to"
                    :start-value="request('date_from', request('booking_date', ''))"
                    :end-value="request('date_to', request('booking_date', ''))"
                    placeholder="Pilih tanggal / rentang"
                />
            </form>
        </div>
        
        <!-- Filter and Search Header -->
        <div class="p-4 sm:p-5 border-b border-stone-100">
            <form method="GET" action="{{ route('admin.bookings.index') }}" class="space-y-3">
                @if(request('date_preset'))
                    <input type="hidden" name="date_preset" value="{{ request('date_preset') }}">
                @endif
                @if(request('booking_date'))
                    <input type="hidden" name="booking_date" value="{{ request('booking_date') }}">
                @endif
                @if(request('date_from'))
                    <input type="hidden" name="date_from" value="{{ request('date_from') }}">
                @endif
                @if(request('date_to'))
                    <input type="hidden" name="date_to" value="{{ request('date_to') }}">
                @endif

                <!-- Baris 1: Pencarian, Reset & Tambah Manual -->
                <div class="flex flex-col lg:flex-row lg:items-center gap-2.5">
                    <div class="relative w-full lg:flex-1 lg:min-w-[220px]">
                        <input type="text" name="search" value="{{ request('search') }}" placeholder="Cari Kode, pemilik, anabul..."
                               class="w-full pl-9 pr-4 py-2 rounded-xl border border-stone-200 bg-stone-50 text-xs text-[#131b2e] focus:outline-none focus:ring-2 focus:ring-[#f97316] focus:bg-white transition-all">
                        <i data-lucide="search" class="w-4 h-4 text-stone-400 absolute left-3 top-2.5"></i>
                    </div>

                    <div class="flex items-center justify-between lg:justify-end gap-2.5 shrink-0">
                        @if(request('search') || request('status') || request('payment_status') || request('service_type') || request('service_method') || request('session_time') || (request('sort') && request('sort') !== 'latest') || request('date_preset') || request('booking_date') || request('date_from') || request('date_to'))
                        <a href="{{ route('admin.bookings.index') }}" class="px-2.5 py-1.5 text-xs font-semibold text-rose-500 hover:text-rose-700 inline-flex items-center gap-1 whitespace-nowrap">
                            <i data-lucide="rotate-ccw" class="w-3.5 h-3.5"></i> Reset
                        </a>
                        @endif

                        <span class="text-xs text-stone-400 font-medium whitespace-nowrap">
                            Total <strong class="text-stone-700">{{ $bookings->total() }}</strong> reservasi
                        </span>
                    </div>

                    @unless($isStaff)
                    <button type="button"
                            onclick="openCreateBookingModal()"
                            class="w-full lg:w-auto inline-flex items-center justify-center gap-1.5 px-4 py-2.5 lg:py-2 rounded-xl bg-[#f97316] hover:bg-[#ea580c] text-white text-xs font-bold transition-colors shadow-xs whitespace-nowrap cursor-pointer shrink-0">
                        <i data-lucide="plus" class="w-4 h-4"></i>
                        <span>Tambah Reservasi Manual</span>
                    </button>
                    @endunless
                </div>

                <!-- Baris 2: 6 Dropdown Filter Sejajar Simetris -->
                <div class="grid grid-cols-2 md:grid-cols-3 lg:grid-cols-6 gap-2">
                    <select name="status" onchange="this.form.submit()"
                            class="w-full min-w-0 px-2.5 py-2 rounded-xl border border-stone-200 bg-stone-50 text-xs text-stone-700 font-medium focus:outline-none focus:ring-2 focus:ring-[#f97316] focus:bg-white">
                        <option value="">Semua Status</option>
                        <option value="pending" {{ request('status') === 'pending' ? 'selected' : '' }}>Menunggu Konfirmasi</option>
                        <option value="confirmed" {{ request('status') === 'confirmed' ? 'selected' : '' }}>Dikonfirmasi</option>
                        <option value="picked_up" {{ request('status') === 'picked_up' ? 'selected' : '' }}>Anabul Dijemput</option>
                        <option value="in_progress" {{ request('status') === 'in_progress' ? 'selected' : '' }}>Sedang Dilayani</option>
                        <option value="delivering" {{ request('status') === 'delivering' ? 'selected' : '' }}>Sedang Diantar Pulang</option>
                        <option value="completed" {{ request('status') === 'completed' ? 'selected' : '' }}>Selesai</option>
                        <option value="cancelled" {{ request('status') === 'cancelled' ? 'selected' : '' }}>Dibatalkan</option>
                    </select>

                    <select name="payment_status" onchange="this.form.submit()"
                            aria-label="Status pembayaran"
                            class="w-full min-w-0 px-2.5 py-2 rounded-xl border border-stone-200 bg-stone-50 text-xs text-stone-700 font-medium focus:outline-none focus:ring-2 focus:ring-[#f97316] focus:bg-white">
                        <option value="">Status Bayar</option>
                        <option value="unpaid" {{ request('payment_status') === 'unpaid' ? 'selected' : '' }}>Belum Lunas</option>
                        <option value="pending_verification" {{ request('payment_status') === 'pending_verification' ? 'selected' : '' }}>Menunggu Verifikasi</option>
                        <option value="paid" {{ request('payment_status') === 'paid' ? 'selected' : '' }}>Lunas</option>
                        <option value="rejected" {{ request('payment_status') === 'rejected' ? 'selected' : '' }}>Ditolak</option>
                    </select>

                    <select name="service_type" onchange="this.form.submit()"
                            class="w-full min-w-0 px-2.5 py-2 rounded-xl border border-stone-200 bg-stone-50 text-xs text-stone-700 font-medium focus:outline-none focus:ring-2 focus:ring-[#f97316] focus:bg-white">
                        <option value="">Semua Layanan</option>
                        <option value="grooming" {{ request('service_type') === 'grooming' ? 'selected' : '' }}>Grooming Salon</option>
                        <option value="vet" {{ request('service_type') === 'vet' ? 'selected' : '' }}>Dokter Hewan</option>
                        <option value="hotel" {{ request('service_type') === 'hotel' ? 'selected' : '' }}>Pet Hotel</option>
                    </select>

                    <select name="service_method" onchange="this.form.submit()"
                            aria-label="Metode layanan"
                            class="w-full min-w-0 px-2.5 py-2 rounded-xl border border-stone-200 bg-stone-50 text-xs text-stone-700 font-medium focus:outline-none focus:ring-2 focus:ring-[#f97316] focus:bg-white">
                        <option value="">Semua Metode</option>
                        <option value="in_store" {{ request('service_method') === 'in_store' ? 'selected' : '' }}>Datang ke Toko</option>
                        <option value="pickup_delivery" {{ request('service_method') === 'pickup_delivery' ? 'selected' : '' }}>Antar-Jemput</option>
                    </select>

                    <select name="session_time" onchange="this.form.submit()"
                            aria-label="Sesi reservasi"
                            class="w-full min-w-0 px-2.5 py-2 rounded-xl border border-stone-200 bg-stone-50 text-xs text-stone-700 font-medium focus:outline-none focus:ring-2 focus:ring-[#f97316] focus:bg-white">
                        <option value="">Semua Sesi</option>
                        <option value="pagi" {{ request('session_time') === 'pagi' ? 'selected' : '' }}>Sesi Pagi</option>
                        <option value="siang" {{ request('session_time') === 'siang' ? 'selected' : '' }}>Sesi Siang</option>
                        <option value="sore" {{ request('session_time') === 'sore' ? 'selected' : '' }}>Sesi Sore</option>
                    </select>

                    <select name="sort" onchange="this.form.submit()"
                            aria-label="Urutkan reservasi"
                            class="w-full min-w-0 px-2.5 py-2 rounded-xl border border-stone-200 bg-stone-50 text-xs text-stone-700 font-medium focus:outline-none focus:ring-2 focus:ring-[#f97316] focus:bg-white">
                        <option value="latest" {{ request('sort', 'latest') === 'latest' ? 'selected' : '' }}>Urutkan: Terbaru</option>
                        <option value="schedule_asc" {{ request('sort') === 'schedule_asc' ? 'selected' : '' }}>Jadwal Terdekat</option>
                        <option value="total_desc" {{ request('sort') === 'total_desc' ? 'selected' : '' }}>Biaya Tertinggi</option>
                        <option value="total_asc" {{ request('sort') === 'total_asc' ? 'selected' : '' }}>Biaya Terendah</option>
                    </select>
                </div>
            </form>
        </div>

        <!-- Bookings Table -->
        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse">
                <thead>
                    <tr class="bg-stone-50/70 border-b border-stone-200 text-[11px] font-bold text-stone-400 uppercase tracking-wider">
                        <th class="py-3 px-3.5 whitespace-nowrap">ID &amp; Jadwal</th>
                        <th class="py-3 px-2 whitespace-nowrap">Pemilik &amp; Anabul</th>
                        <th class="py-3 px-2 whitespace-nowrap">Paket Layanan</th>
                        <th class="py-3 px-2 whitespace-nowrap">Antar-Jemput</th>
                        <th class="py-3 px-2 whitespace-nowrap">Biaya &amp; Metode</th>
                        <th class="py-3 px-2 whitespace-nowrap">Status &amp; Bayar</th>
                        <th class="py-3 px-3.5 whitespace-nowrap">Detail & Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-stone-100 text-xs text-stone-600">
                    @forelse($bookings as $booking)
                    <tr class="hover:bg-stone-50/50 transition-colors">
                        
                        <!-- Booking Code & Scheduled Date -->
                        <td class="py-3 px-3.5 align-middle whitespace-nowrap">
                            @php
                                $sessionLabel = preg_match('/^\d{2}:\d{2}$/', (string) $booking->session_time)
                                    ? $booking->session_time . ' WIB'
                                    : $booking->session_time;
                            @endphp
                            <span class="font-extrabold text-[#131b2e] block text-xs whitespace-nowrap">#{{ $booking->booking_code }}</span>
                            <span class="text-[11px] text-stone-500 font-bold flex items-center justify-start gap-1 mt-0.5 whitespace-nowrap">
                                <i data-lucide="calendar" class="w-3 h-3 text-[#f97316] shrink-0"></i>
                                {{ \Carbon\Carbon::parse($booking->booking_date)->locale('id')->translatedFormat('d M Y') }}
                                <span class="uppercase text-[10px] px-1.5 py-0.5 rounded-md bg-stone-100 text-stone-600 font-semibold whitespace-nowrap">{{ $sessionLabel }}</span>
                            </span>
                            @if($booking->created_at)
                                <span class="text-[10px] text-stone-400 flex items-center justify-start gap-1 mt-0.5 whitespace-nowrap">
                                    <i data-lucide="clock" class="w-2.5 h-2.5 shrink-0"></i>
                                    {{ $booking->created_at->timezone(config('app.timezone', 'Asia/Jakarta'))->locale('id')->translatedFormat('d M Y, H:i') }} WIB
                                </span>
                            @endif
                        </td>

                        <!-- Customer & Pet -->
                        <td class="py-3 px-2 align-middle max-w-[160px]">
                            @php
                                $formattedPetWeight = null;
                                if ($booking->pet_weight !== null && $booking->pet_weight !== '') {
                                    if (is_numeric($booking->pet_weight)) {
                                        $formattedPetWeight = rtrim(rtrim(number_format((float) $booking->pet_weight, 2, ',', '.'), '0'), ',') . ' kg';
                                    } else {
                                        $formattedPetWeight = trim((string) $booking->pet_weight);
                                    }
                                }
                                $petInfoParts = array_filter([
                                    $booking->pet_type ? ucfirst($booking->pet_type) : null,
                                    $formattedPetWeight,
                                ]);
                                $petSummaryText = implode(', ', $petInfoParts);

                                $rawPhone = (string) ($booking->customer_phone ?? '');
                                $cleanPhone = preg_replace('/[^0-9]/', '', $rawPhone);
                                if (str_starts_with($cleanPhone, '0')) {
                                    $cleanPhone = '62' . substr($cleanPhone, 1);
                                } elseif ($cleanPhone !== '' && str_starts_with($cleanPhone, '8')) {
                                    $cleanPhone = '62' . $cleanPhone;
                                }
                                $bookingWaText = rawurlencode('Halo kak ' . $booking->customer_name . ', konfirmasi reservasi #' . $booking->booking_code . ' untuk ' . $booking->pet_name . '.');
                            @endphp
                            <div class="flex flex-col items-start gap-0.5 min-w-0">
                                <div class="font-semibold text-slate-800 leading-snug truncate max-w-full" title="{{ $booking->customer_name }}">{{ $booking->customer_name }}</div>
                                <div class="text-[11px] text-stone-500 leading-snug truncate max-w-full" title="{{ $booking->pet_name }}@if($petSummaryText !== '') • {{ $petSummaryText }}@endif">
                                    <span class="font-semibold text-stone-700">{{ $booking->pet_name }}</span>@if($petSummaryText !== '')<span> • {{ $petSummaryText }}</span>@endif
                                </div>
                                @if($cleanPhone !== '')
                                    <a href="https://wa.me/{{ $cleanPhone }}?text={{ $bookingWaText }}"
                                       target="_blank"
                                       rel="noopener noreferrer"
                                       class="inline-flex items-center gap-1.5 text-[11px] text-emerald-600 font-semibold hover:underline whitespace-nowrap w-fit">
                                        <svg class="w-3.5 h-3.5 fill-current text-emerald-600 shrink-0" viewBox="0 0 24 24" aria-hidden="true">
                                            <path d="M.057 24l1.687-6.163c-1.041-1.804-1.588-3.849-1.587-5.946.003-6.556 5.338-11.891 11.893-11.891 3.181.001 6.167 1.24 8.413 3.488 2.245 2.248 3.481 5.236 3.48 8.414-.003 6.557-5.338 11.892-11.893 11.892-1.99-.001-3.951-.5-5.688-1.448l-6.305 1.654zm6.597-3.807c1.676.995 3.276 1.591 5.392 1.592 5.448 0 9.886-4.434 9.889-9.885.002-5.462-4.415-9.89-9.881-9.892-5.452 0-9.887 4.434-9.889 9.884-.001 2.225.651 3.891 1.746 5.634l-.999 3.648 3.742-.981zm11.387-5.464c-.074-.124-.272-.198-.57-.347-.297-.149-1.758-.868-2.031-.967-.272-.099-.47-.149-.669.149-.198.297-.768.967-.941 1.165-.173.198-.347.223-.644.074-.297-.149-1.255-.462-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.297-.347.446-.521.151-.172.2-.296.3-.495.099-.198.05-.372-.025-.521-.075-.148-.669-1.611-.916-2.206-.242-.579-.487-.501-.669-.51l-.57-.01c-.198 0-.52.074-.792.372s-1.04 1.016-1.04 2.479 1.065 2.876 1.213 3.074c.149.198 2.095 3.2 5.076 4.487.709.306 1.263.489 1.694.626.712.226 1.36.194 1.872.118.571-.085 1.758-.719 2.006-1.413.248-.695.248-1.29.173-1.414z"/>
                                        </svg>
                                        <span>{{ $booking->customer_phone }}</span>
                                    </a>
                                @else
                                    <span class="text-[11px] text-stone-400">-</span>
                                @endif
                            </div>
                        </td>

                        <!-- Service Package -->
                        <td class="py-3 px-2 align-middle min-w-[130px] max-w-[155px]">
                            <span class="font-bold text-[#131b2e] leading-snug block">
                                {{ $booking->servicePackage ? $booking->servicePackage->name : 'Layanan MEOW' }}
                            </span>
                            @if($booking->servicePackage)
                                <span class="text-[10px] text-stone-400 font-medium block mt-0.5">
                                    {{ ucfirst($booking->servicePackage->service_type) }} 
                                    @if($booking->duration_days > 1)
                                        ({{ $booking->duration_days }} Hari)
                                    @endif
                                </span>
                            @endif
                            @if($booking->hotelRoom)
                                <span class="inline-flex items-center gap-1 mt-1 px-2 py-0.5 rounded-full text-[10px] font-bold bg-amber-50 text-amber-800 border border-amber-200 whitespace-nowrap">
                                    <i data-lucide="hotel" class="w-3 h-3 shrink-0"></i>
                                    Kandang {{ $booking->hotelRoom->code }}
                                </span>
                            @endif
                        </td>

                        <!-- Delivery / Service Method -->
                        <td class="py-3 px-2 align-middle whitespace-nowrap">
                            @if($booking->service_method === 'pickup_delivery')
                                @php
                                    $bookingMapsUrl = $booking->pickup_maps_link;
                                    if (! $bookingMapsUrl && $booking->pickup_address && preg_match('/https:\/\/www\.google\.com\/maps\S+/i', (string) $booking->pickup_address, $mapsMatch)) {
                                        $bookingMapsUrl = rtrim($mapsMatch[0], ')');
                                    }
                                @endphp
                                <div class="flex flex-col items-start">
                                    <span class="inline-flex items-center gap-1 px-2 py-0.5 rounded-full text-[10px] font-bold bg-blue-50 text-blue-700 border border-blue-200 whitespace-nowrap">
                                        <i data-lucide="truck" class="w-3 h-3 shrink-0"></i> Antar-Jemput
                                    </span>
                                    @if($bookingMapsUrl)
                                        <a href="{{ $bookingMapsUrl }}"
                                           target="_blank"
                                           rel="noopener noreferrer"
                                           class="text-[11px] text-orange-600 hover:underline inline-flex items-center gap-1 mt-1 font-semibold whitespace-nowrap">
                                            <i data-lucide="map-pin" class="w-3 h-3 shrink-0"></i>
                                            <span>Maps ↗</span>
                                        </a>
                                    @endif
                                </div>
                            @else
                                <span class="inline-flex items-center gap-1 px-2 py-0.5 rounded-full text-[10px] font-bold bg-amber-50 text-amber-700 border border-amber-200 whitespace-nowrap">
                                    <i data-lucide="user" class="w-3 h-3 shrink-0"></i> Datang Sendiri
                                </span>
                            @endif
                        </td>

                        <!-- Total Price & Method -->
                        <td class="py-3 px-2 align-middle whitespace-nowrap">
                            <span class="font-black text-[#131b2e] block text-xs whitespace-nowrap">
                                Rp {{ number_format($booking->final_amount ?: $booking->total_price, 0, ',', '.') }}
                            </span>
                            @if($booking->unique_code)
                                <span class="text-[10px] text-[#f97316] font-semibold block whitespace-nowrap">
                                    Kode unik: +{{ $booking->unique_code }}
                                </span>
                            @endif
                            <span class="text-[10px] text-stone-500 font-medium block whitespace-nowrap">
                                {{ $booking->payment_method_label }}
                            </span>
                        </td>

                        <!-- Status Badge (Reservasi & Pembayaran - Sinkron dengan Portal Pelanggan) -->
                        <td class="py-3 px-2 align-middle whitespace-nowrap">
                            @php
                                $bookingStatusStyles = [
                                    'pending' => 'bg-amber-50 text-amber-700 border-amber-200',
                                    'confirmed' => 'bg-sky-50 text-sky-700 border-sky-200',
                                    'picked_up' => 'bg-indigo-50 text-indigo-700 border-indigo-200',
                                    'in_progress' => 'bg-purple-50 text-purple-700 border-purple-200',
                                    'delivering' => 'bg-blue-50 text-blue-700 border-blue-200',
                                    'completed' => 'bg-emerald-50 text-emerald-700 border-emerald-200',
                                    'cancelled' => 'bg-rose-50 text-rose-700 border-rose-200',
                                ];
                                $bookingStatusClass = $bookingStatusStyles[$booking->status] ?? $bookingStatusStyles['pending'];

                                $bookingPayState = $booking->payment_status ?? 'unpaid';
                                if ($bookingPayState === 'paid' || ($booking->status === 'completed' && $bookingPayState !== 'rejected')) {
                                    $payBadgeClass = 'bg-emerald-50 text-emerald-700 border border-emerald-200';
                                    $payBadgeLabel = 'Lunas';
                                } elseif ($bookingPayState === 'pending_verification') {
                                    $payBadgeClass = 'bg-sky-50 text-sky-700 border border-sky-200';
                                    $payBadgeLabel = 'Menunggu Verifikasi';
                                } elseif ($bookingPayState === 'rejected') {
                                    $payBadgeClass = 'bg-rose-50 text-rose-700 border border-rose-200';
                                    $payBadgeLabel = 'Ditolak';
                                } else {
                                    $payBadgeClass = 'bg-amber-50 text-amber-700 border border-amber-200';
                                    $payBadgeLabel = 'Belum Lunas';
                                }
                            @endphp
                            <div class="flex flex-col items-start gap-1">
                                <!-- Status Reservasi -->
                                <span class="inline-flex items-center px-2.5 py-1 rounded-full text-[10px] font-bold border whitespace-nowrap {{ $bookingStatusClass }}">
                                    {{ $booking->status_label }}
                                </span>

                                <!-- Status Pembayaran -->
                                <div class="flex items-center justify-start gap-1.5 flex-nowrap">
                                    <span class="inline-flex items-center gap-1 px-2 py-0.5 rounded-full text-[10px] font-bold whitespace-nowrap {{ $payBadgeClass }}">
                                        {{ $payBadgeLabel }}
                                    </span>

                                    @if($booking->payment_proof)
                                        <span class="inline-flex items-center gap-1 px-1.5 py-0.5 rounded-md text-[10px] font-bold bg-blue-50 text-blue-700 border border-blue-200 whitespace-nowrap" title="Ada foto bukti transfer">
                                            <i data-lucide="image" class="w-3 h-3 shrink-0"></i> Bukti
                                        </span>
                                    @endif
                                </div>
                            </div>
                        </td>

                        <!-- Action Button -->
                        <td class="py-3 px-3.5 align-middle whitespace-nowrap">
                            <button type="button"
                                    onclick="openBookingDetailModal({{ json_encode($booking) }})"
                                    class="inline-flex items-center gap-1 px-2.5 py-1.5 rounded-xl bg-stone-100 hover:bg-orange-50 text-stone-700 hover:text-[#f97316] font-bold text-[11px] transition-colors whitespace-nowrap cursor-pointer">
                                <i data-lucide="eye" class="w-3.5 h-3.5 shrink-0"></i>
                                <span>Kelola Status</span>
                            </button>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="7" class="py-12 text-center text-stone-400">
                            <i data-lucide="inbox" class="w-12 h-12 mx-auto stroke-1 mb-2"></i>
                            <p class="font-medium">Tidak ada data reservasi booking yang ditemukan.</p>
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <!-- Pagination -->
        @if($bookings->hasPages())
        <div class="p-4 border-t border-stone-100">
            {{ $bookings->links() }}
        </div>
        @endif

    </div>

</div>

<!-- MODAL: Detail Booking & Update Status -->
<div id="bookingDetailModal" class="fixed inset-0 z-50 hidden bg-[#131b2e]/60 backdrop-blur-xs flex items-center justify-center p-4 overflow-y-auto">
    <div class="bg-white rounded-3xl w-full max-w-2xl shadow-2xl border border-stone-200 overflow-hidden my-8">
        
        <!-- Header -->
        <div class="p-6 border-b border-stone-100 flex items-center justify-between bg-stone-50/50">
            <div>
                <div class="flex items-center gap-2">
                    <span class="text-xs font-bold text-stone-400 uppercase tracking-wider">Detail Booking</span>
                    <span id="b_code_badge" class="px-2.5 py-0.5 rounded-full text-xs font-black bg-orange-100 text-[#f97316]">
                        #BK-XXXXXX
                    </span>
                </div>
                <h3 class="font-black text-lg text-[#131b2e] mt-1" id="b_customer_name">-</h3>
            </div>
            <button type="button" onclick="closeBookingDetailModal()" class="text-stone-400 hover:text-stone-600 p-1 cursor-pointer">
                <i data-lucide="x" class="w-5 h-5"></i>
            </button>
        </div>

        <div class="p-6 space-y-5 max-h-[80vh] overflow-y-auto">
            
            <!-- Anabul & Jadwal Grid -->
            <div class="grid grid-cols-2 gap-3 p-4 rounded-2xl bg-stone-50 border border-stone-100 text-xs">
                <div>
                    <span class="text-stone-400 font-bold uppercase tracking-wider text-[10px] block">Profil Anabul</span>
                    <span class="font-extrabold text-[#131b2e] text-sm block mt-0.5" id="b_pet_name">-</span>
                    <span class="text-stone-500 font-medium text-[11px]" id="b_pet_info">-</span>
                </div>
                <div>
                    <span class="text-stone-400 font-bold uppercase tracking-wider text-[10px] block">Jadwal Sesi</span>
                    <span class="font-extrabold text-[#131b2e] text-sm block mt-0.5" id="b_schedule">-</span>
                    <span class="text-[#f97316] font-bold text-[11px]" id="b_session_slot">-</span>
                </div>
            </div>

            <!-- Service Details -->
            <div class="p-4 rounded-2xl border border-stone-100 bg-white shadow-xs space-y-2 text-xs">
                <div class="flex justify-between items-center">
                    <span class="text-stone-500 font-medium">Paket Perawatan:</span>
                    <span class="font-extrabold text-[#131b2e]" id="b_package_name">-</span>
                </div>
                <div class="flex justify-between items-center">
                    <span class="text-stone-500 font-medium">Metode Layanan:</span>
                    <span class="font-bold text-stone-700" id="b_method">-</span>
                </div>
                <div id="b_address_wrapper" class="pt-1 text-[11px] text-stone-500 border-t border-stone-100 space-y-1.5">
                    <span class="font-bold block text-stone-700">Alamat Penjemputan:</span>
                    <span id="b_address" class="italic block">-</span>
                    <div id="b_maps_link_wrapper" class="hidden pt-1">
                        <a id="b_maps_link"
                           href="#"
                           target="_blank"
                           rel="noopener noreferrer"
                           class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-xl bg-orange-50 hover:bg-orange-100 text-[#f97316] border border-orange-200 font-bold text-[11px] transition-colors">
                            <i data-lucide="map-pin" class="w-3.5 h-3.5"></i>
                            <span>Buka Rute di Google Maps</span>
                            <i data-lucide="external-link" class="w-3 h-3"></i>
                        </a>
                    </div>
                </div>
                <div id="b_notes_wrapper" class="pt-1 text-[11px] text-stone-500">
                    <span class="font-bold block text-stone-700">Catatan Khusus:</span>
                    <span id="b_notes" class="italic">-</span>
                </div>
            </div>

            <!-- Payment Details Card -->
            <div id="b_payment_card" class="p-4 rounded-2xl border border-amber-200/70 bg-amber-50/30 space-y-3">
                <div class="flex items-center justify-between">
                    <span class="font-bold text-stone-700 uppercase tracking-wider text-[11px] flex items-center gap-1.5">
                        <i data-lucide="credit-card" class="w-4 h-4 text-orange-500"></i> Informasi Pembayaran
                    </span>
                    <span id="b_payment_status_badge" class="px-2.5 py-0.5 rounded-full text-[11px] font-bold">
                        -
                    </span>
                </div>

                <div class="grid grid-cols-2 sm:grid-cols-4 gap-3 pt-2 border-t border-amber-100 text-stone-700">
                    <div>
                        <span class="text-stone-400 block text-[10px] uppercase font-semibold">Metode Bayar</span>
                        <span class="font-bold text-[#131b2e] block text-xs mt-0.5" id="b_payment_method">-</span>
                    </div>
                    <div>
                        <span class="text-stone-400 block text-[10px] uppercase font-semibold">Tarif Layanan</span>
                        <span class="font-medium text-stone-700 block text-xs mt-0.5" id="b_subtotal">-</span>
                    </div>
                    <div>
                        <span class="text-stone-400 block text-[10px] uppercase font-semibold">Kode Unik</span>
                        <span class="font-mono font-bold text-orange-600 block text-xs mt-0.5" id="b_unique_code">-</span>
                    </div>
                    <div>
                        <span class="text-stone-400 block text-[10px] uppercase font-semibold">Total Tagihan</span>
                        <span class="font-black text-emerald-700 block text-xs mt-0.5" id="b_final_amount">-</span>
                    </div>
                </div>

                <!-- Proof of Payment Preview -->
                <div class="pt-3 border-t border-amber-100">
                    <span class="text-stone-600 font-bold block text-[11px] mb-2 flex items-center gap-1.5">
                        <i data-lucide="image" class="w-3.5 h-3.5 text-stone-500"></i> Struk / Bukti Transfer Pelanggan:
                    </span>
                    <div id="b_proof_available" class="hidden flex items-start gap-4">
                        <a id="b_proof_lightbox_link" href="#" target="_blank" class="block relative group overflow-hidden rounded-2xl border-2 border-amber-300 w-28 h-28 bg-stone-100 shrink-0 shadow-xs">
                            <img id="b_payment_proof_img" src="" alt="Bukti Transfer" class="w-full h-full object-cover group-hover:scale-105 transition-transform">
                            <div class="absolute inset-0 bg-black/40 opacity-0 group-hover:opacity-100 flex items-center justify-center text-white transition-opacity">
                                <i data-lucide="maximize-2" class="w-5 h-5"></i>
                            </div>
                        </a>
                        <div class="space-y-1.5 pt-1">
                            <p class="font-bold text-stone-800 text-xs">Foto bukti transfer berhasil diunggah.</p>
                            <p class="text-[11px] text-stone-500">Klik gambar di samping untuk melihat preview, atau klik tombol di bawah.</p>
                            <a id="b_proof_open_btn" href="#" target="_blank" 
                               class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-xl bg-white border border-stone-200 text-blue-700 hover:text-blue-800 font-bold text-xs shadow-2xs hover:bg-stone-50 transition-colors">
                                <i data-lucide="external-link" class="w-3.5 h-3.5"></i> Buka Gambar Ukuran Penuh
                            </a>
                        </div>
                    </div>
                    <div id="b_proof_unavailable" class="hidden text-xs text-stone-400 italic bg-amber-50/50 p-3 rounded-xl border border-dashed border-amber-200">
                        Belum ada bukti pembayaran yang diunggah oleh pelanggan untuk reservasi ini.
                    </div>
                </div>

                <!-- Rejection Notes (if any) -->
                <div id="b_rejection_notes_box" class="hidden p-3 rounded-xl bg-rose-50 border border-rose-200 text-rose-800 text-xs">
                    <span class="font-bold block text-[11px] flex items-center gap-1">
                        <i data-lucide="alert-circle" class="w-3.5 h-3.5 text-rose-600"></i> Alasan Penolakan Pembayaran Terakhir:
                    </span>
                    <p id="b_rejection_notes_text" class="mt-1 text-xs text-rose-700 font-medium"></p>
                </div>
            </div>

            <!-- Quick Action Verification Buttons -->
            <div id="b_payment_action_card" class="p-4 rounded-2xl bg-stone-50 border border-stone-200/80 space-y-3">
                <span class="font-bold text-stone-700 uppercase tracking-wider text-[11px] block">
                    Panel Verifikasi Pembayaran Admin
                </span>

                <div id="b_paid_notice" class="hidden p-3 rounded-xl bg-emerald-50 border border-emerald-200 text-emerald-800 text-xs font-semibold flex items-center gap-2">
                    <i data-lucide="check-circle-2" class="w-4 h-4 text-emerald-600 shrink-0"></i>
                    <span>Pembayaran reservasi ini sudah diverifikasi dan Lunas.</span>
                </div>

                <div id="b_cash_notice" class="hidden p-3 rounded-xl bg-stone-100 border border-stone-200 text-stone-700 text-xs font-medium flex items-center gap-2">
                    <i data-lucide="store" class="w-4 h-4 text-orange-500 shrink-0"></i>
                    <span>Pelanggan memilih <strong>Bayar di Kasir Toko</strong>. Tagihan akan otomatis lunas saat reservasi diselesaikan.</span>
                </div>

                <div id="b_action_buttons_container" class="flex flex-wrap items-center gap-2.5">
                    <!-- Approve Payment Form -->
                    <form id="verifyPaymentForm" method="POST"
                          onsubmit="return window.adminConfirmForm(event, this, { title: 'Setujui Pembayaran?', message: 'Status pembayaran reservasi ini akan ditandai LUNAS dan status reservasi menjadi Dikonfirmasi.', confirmText: 'Ya, Tandai Lunas', variant: 'success' })">
                        @csrf
                        <button type="submit"
                                class="inline-flex items-center gap-1.5 px-4 py-2.5 rounded-xl bg-emerald-600 hover:bg-emerald-700 text-white font-bold text-xs shadow-xs transition-colors cursor-pointer">
                            <i data-lucide="check-circle-2" class="w-4 h-4"></i>
                            <span>Setujui Pembayaran (Lunas)</span>
                        </button>
                    </form>

                    <!-- Toggle Reject Form Button -->
                    <button type="button"
                            onclick="toggleBookingRejectForm()"
                            class="inline-flex items-center gap-1.5 px-4 py-2.5 rounded-xl bg-rose-50 hover:bg-rose-100 text-rose-700 border border-rose-200 font-bold text-xs transition-colors cursor-pointer">
                            <i data-lucide="x-circle" class="w-4 h-4"></i>
                            <span>Tolak Pembayaran...</span>
                    </button>
                </div>

                <!-- Hidden Reject Payment Form -->
                <form id="rejectPaymentForm" method="POST" class="hidden pt-3 border-t border-stone-200 space-y-2.5"
                      onsubmit="return window.adminConfirmForm(event, this, { title: 'Tolak Pembayaran?', message: 'Bukti pembayaran akan ditolak dan alasan penolakan akan dikirimkan ke riwayat pelanggan.', confirmText: 'Ya, Tolak', variant: 'danger' })">
                    @csrf
                    <label class="block text-xs font-bold text-rose-900">
                        Alasan Penolakan Pembayaran (akan dikirimkan ke riwayat pelanggan):
                    </label>
                    <textarea name="payment_notes" required rows="2" placeholder="Contoh: Nominal transfer tidak sesuai (+kode unik), struk buram, dsb..."
                              class="w-full p-2.5 rounded-xl border border-rose-200 text-xs text-stone-800 focus:outline-none focus:ring-2 focus:ring-rose-500"></textarea>
                    <div class="flex items-center gap-2">
                        <button type="submit"
                                class="px-4 py-2 rounded-xl bg-rose-600 hover:bg-rose-700 text-white font-bold text-xs transition-colors cursor-pointer">
                            Kirim Penolakan
                        </button>
                        <button type="button" onclick="toggleBookingRejectForm()" class="px-3 py-2 text-xs font-semibold text-stone-500 hover:text-stone-700 cursor-pointer">
                            Batal
                        </button>
                    </div>
                </form>
            </div>

            <!-- WhatsApp Direct Link -->
            <div>
                <a id="b_wa_btn" href="#" target="_blank" rel="noopener noreferrer"
                   class="w-full py-2.5 px-4 rounded-xl bg-emerald-50 hover:bg-emerald-100 text-emerald-700 text-xs font-bold flex items-center justify-center gap-2 transition-colors">
                    <svg class="w-4 h-4 fill-current text-emerald-600 shrink-0" viewBox="0 0 24 24" aria-hidden="true">
                        <path d="M.057 24l1.687-6.163c-1.041-1.804-1.588-3.849-1.587-5.946.003-6.556 5.338-11.891 11.893-11.891 3.181.001 6.167 1.24 8.413 3.488 2.245 2.248 3.481 5.236 3.48 8.414-.003 6.557-5.338 11.892-11.893 11.892-1.99-.001-3.951-.5-5.688-1.448l-6.305 1.654zm6.597-3.807c1.676.995 3.276 1.591 5.392 1.592 5.448 0 9.886-4.434 9.889-9.885.002-5.462-4.415-9.89-9.881-9.892-5.452 0-9.887 4.434-9.889 9.884-.001 2.225.651 3.891 1.746 5.634l-.999 3.648 3.742-.981zm11.387-5.464c-.074-.124-.272-.198-.57-.347-.297-.149-1.758-.868-2.031-.967-.272-.099-.47-.149-.669.149-.198.297-.768.967-.941 1.165-.173.198-.347.223-.644.074-.297-.149-1.255-.462-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.297-.347.446-.521.151-.172.2-.296.3-.495.099-.198.05-.372-.025-.521-.075-.148-.669-1.611-.916-2.206-.242-.579-.487-.501-.669-.51l-.57-.01c-.198 0-.52.074-.792.372s-1.04 1.016-1.04 2.479 1.065 2.876 1.213 3.074c.149.198 2.095 3.2 5.076 4.487.709.306 1.263.489 1.694.626.712.226 1.36.194 1.872.118.571-.085 1.758-.719 2.006-1.413.248-.695.248-1.29.173-1.414z"/>
                    </svg>
                    <span>Chat WhatsApp Pelanggan</span>
                </a>
            </div>

            <!-- Status Form -->
            <form id="updateBookingStatusForm" method="POST" class="pt-4 border-t border-stone-100 space-y-3">
                @csrf
                @method('PATCH')

                <div id="b_hotel_room_wrapper" class="hidden">
                    <label for="b_select_hotel_room" class="block text-xs font-bold text-stone-700 uppercase tracking-wider mb-1.5">
                        Tetapkan Kandang Penitipan (Opsional)
                    </label>
                    <select name="hotel_room_id" id="b_select_hotel_room"
                            class="w-full px-4 py-2.5 rounded-xl border border-amber-200 bg-amber-50/40 text-xs font-semibold text-[#131b2e] focus:ring-2 focus:ring-[#f97316] focus:outline-none">
                        <option value="">— Belum ditentukan / Lepas kandang —</option>
                        @foreach ($hotelRooms ?? [] as $room)
                            <option value="{{ $room->id }}">{{ $room->code }} — {{ $room->label }} ({{ strtoupper($room->tier) }})</option>
                        @endforeach
                    </select>
                </div>
                
                <div>
                <label class="block text-xs font-bold text-stone-700 uppercase tracking-wider mb-2">
                    Update Status Reservasi
                </label>
                <div class="flex flex-col sm:flex-row items-stretch sm:items-center gap-3">
                    <select name="status" id="b_select_status" required
                            class="flex-1 px-4 py-2.5 rounded-xl border border-stone-200 text-xs font-semibold text-[#131b2e] focus:ring-2 focus:ring-[#f97316] focus:outline-none">
                        <option value="pending">Menunggu Konfirmasi (Pending)</option>
                        <option value="confirmed">Dikonfirmasi (Confirmed)</option>
                        <option value="picked_up">Anabul Dijemput (Picked Up)</option>
                        <option value="in_progress">Sedang Dilayani / Grooming (In Progress)</option>
                        <option value="delivering">Sedang Diantar Pulang (Delivering)</option>
                        <option value="completed">Selesai (Completed - Otomatis Lunas)</option>
                        <option value="cancelled">Batalkan Reservasi (Cancelled)</option>
                    </select>

                    <button type="submit"
                            id="b_submit_status_btn"
                            class="px-5 py-2.5 rounded-xl bg-[#f97316] hover:bg-[#ea580c] disabled:bg-stone-300 disabled:hover:bg-stone-300 disabled:cursor-not-allowed disabled:shadow-none text-white text-xs font-bold shadow-md shadow-[#f97316]/20 transition-all flex items-center justify-center gap-2 shrink-0 cursor-pointer">
                        <i data-lucide="check" class="w-4 h-4"></i>
                        Simpan Status
                    </button>
                </div>
                <div id="b_status_final_notice" class="hidden mt-2">
                    <p class="text-[11px] font-medium text-stone-500 flex items-center gap-1.5">
                        <i data-lucide="lock" class="w-3.5 h-3.5 text-stone-400 shrink-0"></i>
                        <span>Status akhir — reservasi yang sudah Selesai atau Dibatalkan tidak dapat diubah kembali.</span>
                    </p>
                </div>
                <p id="b_status_confirm_warning" class="hidden mt-2 text-[11px] font-semibold text-amber-800 bg-amber-50 border border-amber-200 rounded-xl px-3 py-2">
                    Perhatian: status Selesai dan Dibatalkan bersifat final dan tidak dapat diubah kembali. Pastikan pilihan sudah benar sebelum menyimpan.
                </p>
                </div>
            </form>

            @if($isSuperAdmin)
            <div class="pt-4 border-t border-stone-100">
                <div id="b_delete_allowed" class="hidden">
                    <div class="flex flex-wrap items-center justify-between gap-3 p-3.5 rounded-2xl bg-rose-50/70 border border-rose-200">
                        <div class="text-[11px] text-rose-800 leading-snug">
                            <strong class="font-bold block text-rose-900">Hapus Permanen (Super Admin)</strong>
                            <span>Hanya tersedia untuk reservasi <strong>Dibatalkan</strong> atau <strong>Menunggu &amp; Belum Lunas</strong>.</span>
                        </div>
                        <button type="button"
                                onclick="openDeleteBookingConfirmModal()"
                                class="inline-flex items-center gap-1.5 px-3.5 py-2 rounded-xl bg-rose-600 hover:bg-rose-700 text-white text-xs font-bold transition-colors shrink-0 cursor-pointer">
                            <i data-lucide="trash-2" class="w-3.5 h-3.5"></i>
                            <span>Hapus Reservasi</span>
                        </button>
                    </div>
                </div>
                <p id="b_delete_blocked" class="hidden text-[11px] text-stone-400 italic">
                    Reservasi yang sudah dibayar, menunggu verifikasi, atau sedang berjalan/selesai tidak dapat dihapus permanen.
                </p>
            </div>
            @endif

        </div>
    </div>
</div>

@if($isSuperAdmin)
<div id="deleteBookingConfirmModal" class="hidden fixed inset-0 z-[60] flex items-center justify-center p-4 bg-slate-900/70 backdrop-blur-xs">
    <div class="bg-white rounded-3xl w-full max-w-md shadow-2xl border border-rose-200 p-6 space-y-4">
        <div class="flex items-start gap-3">
            <div class="w-10 h-10 rounded-2xl bg-rose-100 text-rose-600 flex items-center justify-center shrink-0">
                <i data-lucide="alert-triangle" class="w-5 h-5"></i>
            </div>
            <div>
                <h4 class="text-base font-extrabold text-[#131b2e]">Hapus Reservasi Permanen?</h4>
                <p class="text-xs text-stone-600 mt-1 leading-relaxed">
                    Reservasi <strong id="delete_booking_code_label" class="text-rose-600">#BK-...</strong> beserta bukti bayarnya akan dihapus permanen. Tindakan ini tidak dapat dibatalkan.
                </p>
            </div>
        </div>
        <form id="deleteBookingForm" method="POST" class="flex items-center justify-end gap-2.5 pt-2">
            @csrf
            @method('DELETE')
            <button type="button"
                    onclick="closeDeleteBookingConfirmModal()"
                    class="px-4 py-2 rounded-xl border border-stone-200 bg-white hover:bg-stone-100 text-stone-600 font-bold text-xs cursor-pointer">
                Batal
            </button>
            <button type="submit"
                    class="px-4 py-2 rounded-xl bg-rose-600 hover:bg-rose-700 text-white font-bold text-xs cursor-pointer">
                Ya, Hapus Permanen
            </button>
        </form>
    </div>
</div>
@endif

<script>
    function formatRupiahBooking(num) {
        return 'Rp ' + (num || 0).toLocaleString('id-ID');
    }

    function toggleBookingRejectForm() {
        const form = document.getElementById('rejectPaymentForm');
        form.classList.toggle('hidden');
    }

    function formatPetWeight(weight) {
        if (weight === null || weight === undefined || weight === '') {
            return '';
        }
        const num = Number(weight);
        if (!Number.isNaN(num)) {
            return num.toLocaleString('id-ID', { maximumFractionDigits: 2 }) + ' kg';
        }
        return String(weight).trim();
    }

    function openBookingDetailModal(b) {
        document.getElementById('updateBookingStatusForm').action = '/admin/bookings/' + b.id + '/status';
        document.getElementById('verifyPaymentForm').action = '/admin/bookings/' + b.id + '/verify-payment';
        document.getElementById('rejectPaymentForm').action = '/admin/bookings/' + b.id + '/reject-payment';
        document.getElementById('rejectPaymentForm').classList.add('hidden');

        document.getElementById('b_code_badge').innerText = '#' + b.booking_code;
        document.getElementById('b_customer_name').innerText = b.customer_name;
        document.getElementById('b_pet_name').innerText = b.pet_name;
        const petTypeLabel = b.pet_type ? (b.pet_type.charAt(0).toUpperCase() + b.pet_type.slice(1)) : 'Hewan';
        const formattedWeight = formatPetWeight(b.pet_weight);
        document.getElementById('b_pet_info').innerText = formattedWeight ? (petTypeLabel + ', ' + formattedWeight) : petTypeLabel;
        const formattedDate = b.booking_date
            ? new Date(String(b.booking_date).substring(0, 10) + 'T00:00:00').toLocaleDateString('id-ID', { weekday: 'long', day: '2-digit', month: 'long', year: 'numeric' })
            : '-';
        document.getElementById('b_schedule').innerText = formattedDate;
        const slotRaw = String(b.session_time || 'pagi');
        document.getElementById('b_session_slot').innerText = /^\d{2}:\d{2}$/.test(slotRaw) ? ('Sesi: ' + slotRaw + ' WIB') : ('Sesi: ' + slotRaw.toUpperCase());

        let pkgName = b.service_package ? b.service_package.name : 'Paket Layanan';
        if (b.duration_days > 1) {
            pkgName += ' (' + b.duration_days + ' hari)';
        }
        document.getElementById('b_package_name').innerText = pkgName;

        let isPickup = b.service_method === 'pickup_delivery';
        document.getElementById('b_method').innerText = isPickup ? 'Layanan Antar-Jemput Anabul' : 'Pelanggan Datang Sendiri (Walk-in)';
        
        let addrWrapper = document.getElementById('b_address_wrapper');
        let mapsLinkWrapper = document.getElementById('b_maps_link_wrapper');
        let mapsLinkEl = document.getElementById('b_maps_link');
        let mapsUrl = b.pickup_maps_link || null;
        if (!mapsUrl && b.pickup_address) {
            const urlMatch = String(b.pickup_address).match(/https:\/\/www\.google\.com\/maps\S+/i);
            if (urlMatch) {
                mapsUrl = urlMatch[0].replace(/\)+$/, '');
            }
        }

        if (isPickup && (b.pickup_address || mapsUrl)) {
            addrWrapper.classList.remove('hidden');
            document.getElementById('b_address').innerText = b.pickup_address || 'Titik penjemputan ditandai via peta';
            if (mapsUrl && mapsLinkWrapper && mapsLinkEl) {
                mapsLinkEl.href = mapsUrl;
                mapsLinkWrapper.classList.remove('hidden');
            } else if (mapsLinkWrapper) {
                mapsLinkWrapper.classList.add('hidden');
            }
        } else {
            addrWrapper.classList.add('hidden');
            if (mapsLinkWrapper) {
                mapsLinkWrapper.classList.add('hidden');
            }
        }

        let notesWrapper = document.getElementById('b_notes_wrapper');
        if (b.special_notes) {
            notesWrapper.classList.remove('hidden');
            document.getElementById('b_notes').innerText = '"' + b.special_notes + '"';
        } else {
            notesWrapper.classList.add('hidden');
        }

        // Informasi Pembayaran
        document.getElementById('b_payment_method').innerText = b.payment_method_label || (b.payment_method === 'pay_on_site' ? 'Bayar di Kasir' : (b.payment_method || '-').toUpperCase());
        document.getElementById('b_subtotal').innerText = formatRupiahBooking(b.total_price);
        document.getElementById('b_unique_code').innerText = b.unique_code ? '+' + b.unique_code : '-';
        document.getElementById('b_final_amount').innerText = formatRupiahBooking(b.final_amount || b.total_price);

        // Badge Status Pembayaran (Sinkron dengan Tabel & Portal Pelanggan)
        const pBadge = document.getElementById('b_payment_status_badge');
        pBadge.className = 'px-2.5 py-0.5 rounded-full text-[11px] font-bold ';
        if (b.payment_status === 'paid' || (b.status === 'completed' && b.payment_status !== 'rejected')) {
            pBadge.className += 'bg-emerald-50 text-emerald-700 border border-emerald-200';
            pBadge.innerText = 'Lunas';
        } else if (b.payment_status === 'pending_verification') {
            pBadge.className += 'bg-sky-50 text-sky-700 border border-sky-200';
            pBadge.innerText = 'Menunggu Verifikasi';
        } else if (b.payment_status === 'rejected') {
            pBadge.className += 'bg-rose-50 text-rose-700 border border-rose-200';
            pBadge.innerText = 'Ditolak';
        } else {
            pBadge.className += 'bg-amber-50 text-amber-700 border border-amber-200';
            pBadge.innerText = 'Belum Lunas';
        }

        // Preview Bukti Transfer
        if (b.payment_proof_url) {
            document.getElementById('b_proof_available').classList.remove('hidden');
            document.getElementById('b_proof_unavailable').classList.add('hidden');
            document.getElementById('b_payment_proof_img').src = b.payment_proof_url;
            document.getElementById('b_proof_lightbox_link').href = b.payment_proof_url;
            document.getElementById('b_proof_open_btn').href = b.payment_proof_url;
        } else {
            document.getElementById('b_proof_available').classList.add('hidden');
            document.getElementById('b_proof_unavailable').classList.remove('hidden');
        }

        // Catatan Penolakan
        if (b.payment_status === 'rejected' && b.payment_notes) {
            document.getElementById('b_rejection_notes_box').classList.remove('hidden');
            document.getElementById('b_rejection_notes_text').innerText = b.payment_notes;
        } else {
            document.getElementById('b_rejection_notes_box').classList.add('hidden');
        }

        // Panel Aksi Verifikasi Admin
        const paidNotice = document.getElementById('b_paid_notice');
        const cashNotice = document.getElementById('b_cash_notice');
        const actionBtns = document.getElementById('b_action_buttons_container');

        if (b.payment_status === 'paid') {
            paidNotice.classList.remove('hidden');
            cashNotice.classList.add('hidden');
            actionBtns.classList.add('hidden');
        } else if (b.payment_method === 'pay_on_site' && !b.payment_proof_url) {
            paidNotice.classList.add('hidden');
            cashNotice.classList.remove('hidden');
            actionBtns.classList.add('hidden');
        } else {
            paidNotice.classList.add('hidden');
            cashNotice.classList.add('hidden');
            actionBtns.classList.remove('hidden');
        }

        // WhatsApp direct link
        let cleanPhone = (b.customer_phone || '').replace(/[^0-9]/g, '');
        if (cleanPhone.startsWith('0')) {
            cleanPhone = '62' + cleanPhone.substring(1);
        }
        document.getElementById('b_wa_btn').href = 'https://wa.me/' + cleanPhone + '?text=Halo%20kak%20' + encodeURIComponent(b.customer_name) + ',%20terkait%20jadwal%20booking%20%23' + b.booking_code + '%20di%20MEOW%20Petshop.';

        // Set status dropdown & hotel room selector
        const bStatusSelect = document.getElementById('b_select_status');
        const bSubmitBtn = document.getElementById('b_submit_status_btn');
        const bFinalNotice = document.getElementById('b_status_final_notice');
        const bConfirmWarning = document.getElementById('b_status_confirm_warning');
        const bStatusForm = document.getElementById('updateBookingStatusForm');
        const bookingAllowedMap = {
            pending: ['confirmed', 'picked_up', 'in_progress', 'delivering', 'completed', 'cancelled'],
            confirmed: ['picked_up', 'in_progress', 'delivering', 'completed', 'cancelled'],
            picked_up: ['in_progress', 'delivering', 'completed', 'cancelled'],
            in_progress: ['delivering', 'completed', 'cancelled'],
            delivering: ['completed', 'cancelled'],
            completed: [],
            cancelled: [],
        };
        const allowedBookingTargets = bookingAllowedMap[b.status] || [];
        const isBookingFinal = allowedBookingTargets.length === 0;

        if (bStatusSelect) {
            Array.from(bStatusSelect.options).forEach(opt => {
                opt.disabled = opt.value !== b.status && !allowedBookingTargets.includes(opt.value);
            });
            bStatusSelect.value = b.status;
            bStatusSelect.disabled = isBookingFinal;
            bStatusSelect.classList.toggle('bg-stone-100', isBookingFinal);
            bStatusSelect.classList.toggle('text-stone-500', isBookingFinal);
            bStatusSelect.classList.toggle('cursor-not-allowed', isBookingFinal);
            bStatusSelect.onchange = function () {
                if (bConfirmWarning) {
                    const showWarn = !isBookingFinal && this.value !== b.status && ['completed', 'cancelled'].includes(this.value);
                    bConfirmWarning.classList.toggle('hidden', !showWarn);
                }
            };
        }
        if (bSubmitBtn) bSubmitBtn.disabled = isBookingFinal;
        if (bFinalNotice) bFinalNotice.classList.toggle('hidden', !isBookingFinal);
        if (bConfirmWarning) bConfirmWarning.classList.add('hidden');
        if (bStatusForm) {
            bStatusForm.onsubmit = function (e) {
                if (isBookingFinal) return false;
                const nextStatus = bStatusSelect ? bStatusSelect.value : '';
                if (nextStatus !== b.status && ['completed', 'cancelled'].includes(nextStatus)) {
                    e.preventDefault();
                    const label = nextStatus === 'completed' ? 'Selesai' : 'Dibatalkan';
                    window.adminConfirm({
                        title: 'Ubah Status Reservasi?',
                        message: 'Ubah status reservasi #' + b.booking_code + ' menjadi "' + label + '"?\n\nStatus ini bersifat final dan tidak dapat diubah kembali.',
                        confirmText: 'Ya, ' + label,
                        variant: nextStatus === 'cancelled' ? 'danger' : 'warning',
                    }).then(function (confirmed) {
                        if (confirmed) bStatusForm.submit();
                    });
                    return false;
                }
                return true;
            };
        }

        const roomWrapper = document.getElementById('b_hotel_room_wrapper');
        const roomSelect = document.getElementById('b_select_hotel_room');
        const pkgType = b.service_package ? String(b.service_package.service_type || '') : '';
        const isStayBooking = ['boarding', 'hotel', 'combo'].includes(pkgType) || !!b.check_out_date || !!b.hotel_room_id || String(b.special_notes || '').includes('Paket Kombo:');
        if (roomWrapper && roomSelect) {
            if (isStayBooking) {
                roomWrapper.classList.remove('hidden');
                roomSelect.disabled = isBookingFinal;
                roomSelect.value = b.hotel_room_id ? String(b.hotel_room_id) : '';
            } else {
                roomWrapper.classList.add('hidden');
                roomSelect.disabled = true;
                roomSelect.value = '';
            }
        }

        const bDeleteAllowed = document.getElementById('b_delete_allowed');
        const bDeleteBlocked = document.getElementById('b_delete_blocked');
        const bDeleteForm = document.getElementById('deleteBookingForm');
        const bDeleteCodeLabel = document.getElementById('delete_booking_code_label');
        if (bDeleteAllowed && bDeleteBlocked && bDeleteForm && bDeleteCodeLabel) {
            const payStatus = b.payment_status || 'unpaid';
            const canDelete = b.status === 'cancelled' || (b.status === 'pending' && payStatus === 'unpaid');
            bDeleteForm.action = '/admin/bookings/' + b.id;
            bDeleteCodeLabel.textContent = '#' + b.booking_code;
            bDeleteAllowed.classList.toggle('hidden', !canDelete);
            bDeleteBlocked.classList.toggle('hidden', canDelete);
        }

        document.getElementById('bookingDetailModal').classList.remove('hidden');
        if (window.createLucideIcons) window.createLucideIcons();
    }

    function openDeleteBookingConfirmModal() {
        const modal = document.getElementById('deleteBookingConfirmModal');
        if (modal) modal.classList.remove('hidden');
    }

    function closeDeleteBookingConfirmModal() {
        const modal = document.getElementById('deleteBookingConfirmModal');
        if (modal) modal.classList.add('hidden');
    }

    function closeBookingDetailModal() {
        document.getElementById('bookingDetailModal').classList.add('hidden');
    }
</script>

@unless($isStaff)
<!-- Modal: Tambah Reservasi Manual (Walk-in / WhatsApp) -->
<div id="createBookingModal" class="hidden fixed inset-0 z-50 flex items-center justify-center p-4 bg-slate-900/60 backdrop-blur-xs">
    <div class="bg-white rounded-3xl w-full max-w-xl max-h-[90vh] flex flex-col shadow-2xl border border-stone-200 overflow-hidden">
        <div class="px-6 py-4 border-b border-stone-100 flex items-center justify-between shrink-0">
            <div>
                <h3 class="text-base font-extrabold text-[#131b2e]">Tambah Reservasi Manual</h3>
                <p class="text-[11px] text-stone-500">Catat jadwal grooming, dokter hewan, atau penitipan hotel dari walk-in / WA.</p>
            </div>
            <button type="button" onclick="closeCreateBookingModal()" class="p-1.5 rounded-xl text-stone-400 hover:bg-stone-100 hover:text-stone-700 transition-colors cursor-pointer">
                <i data-lucide="x" class="w-5 h-5"></i>
            </button>
        </div>

        <form method="POST" action="{{ route('admin.bookings.store') }}" class="flex flex-col flex-1 min-h-0">
            @csrf
            <input type="hidden" name="_manual_booking" value="1">

            <div class="p-5 sm:p-6 space-y-4 overflow-y-auto flex-1 min-h-0 text-xs">
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-3.5">
                    <div>
                        <label for="mb_customer_name" class="block font-bold text-stone-700 mb-1">Nama Pemilik <span class="text-rose-500">*</span></label>
                        <input type="text" id="mb_customer_name" name="customer_name" required maxlength="100"
                               value="{{ old('_manual_booking') ? old('customer_name') : '' }}"
                               placeholder="Contoh: Siti Aminah"
                               class="w-full px-3.5 py-2.5 rounded-xl border border-stone-200 bg-stone-50 text-xs text-[#131b2e] focus:outline-none focus:ring-2 focus:ring-[#f97316] focus:bg-white">
                    </div>
                    <div>
                        <label for="mb_customer_phone" class="block font-bold text-stone-700 mb-1">No. WhatsApp / HP <span class="text-rose-500">*</span></label>
                        <input type="text" id="mb_customer_phone" name="customer_phone" required maxlength="25"
                               value="{{ old('_manual_booking') ? old('customer_phone') : '' }}"
                               placeholder="0812xxxxxxxx"
                               class="w-full px-3.5 py-2.5 rounded-xl border border-stone-200 bg-stone-50 text-xs text-[#131b2e] focus:outline-none focus:ring-2 focus:ring-[#f97316] focus:bg-white">
                    </div>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-3 gap-3.5">
                    <div>
                        <label for="mb_pet_name" class="block font-bold text-stone-700 mb-1">Nama Anabul <span class="text-rose-500">*</span></label>
                        <input type="text" id="mb_pet_name" name="pet_name" required maxlength="100"
                               value="{{ old('_manual_booking') ? old('pet_name') : '' }}"
                               placeholder="Mochi"
                               class="w-full px-3.5 py-2.5 rounded-xl border border-stone-200 bg-stone-50 text-xs text-[#131b2e] focus:outline-none focus:ring-2 focus:ring-[#f97316] focus:bg-white">
                    </div>
                    <div>
                        <label for="mb_pet_type" class="block font-bold text-stone-700 mb-1">Jenis Hewan <span class="text-rose-500">*</span></label>
                        <select id="mb_pet_type" name="pet_type"
                                class="w-full px-3.5 py-2.5 rounded-xl border border-stone-200 bg-stone-50 text-xs text-[#131b2e] font-medium focus:outline-none focus:ring-2 focus:ring-[#f97316] focus:bg-white">
                            <option value="kucing" {{ (old('_manual_booking') ? old('pet_type', 'kucing') : 'kucing') === 'kucing' ? 'selected' : '' }}>Kucing</option>
                            <option value="anjing" {{ (old('_manual_booking') ? old('pet_type') : '') === 'anjing' ? 'selected' : '' }}>Anjing</option>
                            <option value="lainnya" {{ (old('_manual_booking') ? old('pet_type') : '') === 'lainnya' ? 'selected' : '' }}>Lainnya</option>
                        </select>
                    </div>
                    <div>
                        <label for="mb_pet_weight" class="block font-bold text-stone-700 mb-1">Berat (kg)</label>
                        <input type="number" id="mb_pet_weight" name="pet_weight" step="0.1" min="0.1" max="200"
                               value="{{ old('_manual_booking') ? old('pet_weight') : '' }}"
                               placeholder="3.5"
                               class="w-full px-3.5 py-2.5 rounded-xl border border-stone-200 bg-stone-50 text-xs text-[#131b2e] focus:outline-none focus:ring-2 focus:ring-[#f97316] focus:bg-white">
                    </div>
                </div>

                <div>
                    <label for="mb_service_package_id" class="block font-bold text-stone-700 mb-1">Paket Layanan <span class="text-rose-500">*</span></label>
                    <select id="mb_service_package_id" name="service_package_id" required onchange="syncManualBookingFields()"
                            class="w-full px-3.5 py-2.5 rounded-xl border border-stone-200 bg-stone-50 text-xs text-[#131b2e] font-medium focus:outline-none focus:ring-2 focus:ring-[#f97316] focus:bg-white">
                        <option value="">-- Pilih Paket Layanan --</option>
                        @foreach($servicePackages as $pkg)
                            @php
                                $typeLabel = match($pkg->service_type) {
                                    'grooming' => 'Grooming',
                                    'vet' => 'Dokter Hewan',
                                    'boarding', 'hotel' => 'Pet Hotel',
                                    default => ucfirst($pkg->service_type),
                                };
                            @endphp
                            <option value="{{ $pkg->id }}"
                                    data-type="{{ $pkg->service_type }}"
                                    data-price="{{ (int) $pkg->price }}"
                                    {{ (old('_manual_booking') && (string) old('service_package_id') === (string) $pkg->id) ? 'selected' : '' }}>
                                [{{ $typeLabel }}] {{ $pkg->name }} — Rp {{ number_format($pkg->price, 0, ',', '.') }}{{ in_array($pkg->service_type, ['boarding', 'hotel'], true) ? ' / malam' : '' }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-3.5">
                    <div>
                        <label for="mb_booking_date" class="block font-bold text-stone-700 mb-1">Tanggal Jadwal / Check-in <span class="text-rose-500">*</span></label>
                        <input type="date" id="mb_booking_date" name="booking_date" required onchange="recalcManualBookingTotal()"
                               value="{{ old('_manual_booking') ? old('booking_date', now()->toDateString()) : now()->toDateString() }}"
                               class="w-full px-3.5 py-2.5 rounded-xl border border-stone-200 bg-stone-50 text-xs text-[#131b2e] focus:outline-none focus:ring-2 focus:ring-[#f97316] focus:bg-white">
                    </div>
                    <div>
                        <label for="mb_session_time" class="block font-bold text-stone-700 mb-1">Sesi Kedatangan <span class="text-rose-500">*</span></label>
                        <select id="mb_session_time" name="session_time"
                                class="w-full px-3.5 py-2.5 rounded-xl border border-stone-200 bg-stone-50 text-xs text-[#131b2e] font-medium focus:outline-none focus:ring-2 focus:ring-[#f97316] focus:bg-white">
                            <option value="pagi" {{ (old('_manual_booking') ? old('session_time', 'pagi') : 'pagi') === 'pagi' ? 'selected' : '' }}>Pagi</option>
                            <option value="siang" {{ (old('_manual_booking') ? old('session_time') : '') === 'siang' ? 'selected' : '' }}>Siang</option>
                            <option value="sore" {{ (old('_manual_booking') ? old('session_time') : '') === 'sore' ? 'selected' : '' }}>Sore</option>
                        </select>
                    </div>
                </div>

                <!-- Khusus Boarding / Pet Hotel -->
                <div id="mb_stay_fields" class="hidden">
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-3.5 p-3.5 rounded-2xl bg-amber-50/40 border border-amber-200/80">
                        <div>
                            <label for="mb_check_out_date" class="block font-bold text-stone-700 mb-1">Tanggal Check-out</label>
                            <input type="date" id="mb_check_out_date" name="check_out_date" onchange="recalcManualBookingTotal()"
                                   value="{{ old('_manual_booking') ? old('check_out_date') : '' }}"
                                   class="w-full px-3.5 py-2 rounded-xl border border-stone-200 bg-white text-xs text-[#131b2e] focus:outline-none focus:ring-2 focus:ring-[#f97316]">
                            <p class="text-[10px] text-stone-500 mt-1">Kosongkan untuk default 1 malam.</p>
                        </div>
                        <div>
                            <label for="mb_hotel_room_id" class="block font-bold text-stone-700 mb-1">Pilih Kandang Penitipan</label>
                            <select id="mb_hotel_room_id" name="hotel_room_id"
                                    class="w-full px-3.5 py-2 rounded-xl border border-stone-200 bg-white text-xs text-[#131b2e] font-medium focus:outline-none focus:ring-2 focus:ring-[#f97316]">
                                <option value="">-- Belum Ditetapkan --</option>
                                @foreach($hotelRooms as $room)
                                    <option value="{{ $room->id }}" {{ (old('_manual_booking') && (string) old('hotel_room_id') === (string) $room->id) ? 'selected' : '' }}>
                                        {{ $room->code }} — {{ $room->label }} ({{ strtoupper($room->tier) }})
                                    </option>
                                @endforeach
                            </select>
                        </div>
                    </div>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-3.5">
                    <div>
                        <label for="mb_service_method" class="block font-bold text-stone-700 mb-1">Metode Layanan <span class="text-rose-500">*</span></label>
                        <select id="mb_service_method" name="service_method" onchange="syncManualBookingFields()"
                                class="w-full px-3.5 py-2.5 rounded-xl border border-stone-200 bg-stone-50 text-xs text-[#131b2e] font-medium focus:outline-none focus:ring-2 focus:ring-[#f97316] focus:bg-white">
                            <option value="walk_in" {{ (old('_manual_booking') ? old('service_method', 'walk_in') : 'walk_in') === 'walk_in' ? 'selected' : '' }}>Datang ke Toko (Gratis)</option>
                            <option value="pickup_delivery" {{ (old('_manual_booking') ? old('service_method') : '') === 'pickup_delivery' ? 'selected' : '' }}>Antar-Jemput (+Rp {{ number_format($flatDeliveryFee, 0, ',', '.') }})</option>
                        </select>
                    </div>
                    <div>
                        <label for="mb_payment_method" class="block font-bold text-stone-700 mb-1">Metode Pembayaran <span class="text-rose-500">*</span></label>
                        <select id="mb_payment_method" name="payment_method"
                                class="w-full px-3.5 py-2.5 rounded-xl border border-stone-200 bg-stone-50 text-xs text-[#131b2e] font-medium focus:outline-none focus:ring-2 focus:ring-[#f97316] focus:bg-white">
                            <option value="pay_on_site" {{ (old('_manual_booking') ? old('payment_method', 'pay_on_site') : 'pay_on_site') === 'pay_on_site' ? 'selected' : '' }}>Bayar di Kasir</option>
                            <option value="qris" {{ (old('_manual_booking') ? old('payment_method') : '') === 'qris' ? 'selected' : '' }}>QRIS (Toko)</option>
                            <option value="bank_transfer" {{ (old('_manual_booking') ? old('payment_method') : '') === 'bank_transfer' ? 'selected' : '' }}>Transfer Bank</option>
                        </select>
                    </div>
                </div>

                <div id="mb_pickup_address_wrapper" class="hidden">
                    <label for="mb_pickup_address" class="block font-bold text-stone-700 mb-1">Alamat Penjemputan <span class="text-rose-500">*</span></label>
                    <textarea id="mb_pickup_address" name="pickup_address" rows="2" maxlength="1000"
                              placeholder="Tulis alamat lengkap penjemputan & patokan..."
                              class="w-full px-3.5 py-2 rounded-xl border border-stone-200 bg-stone-50 text-xs text-[#131b2e] focus:outline-none focus:ring-2 focus:ring-[#f97316] focus:bg-white">{{ old('_manual_booking') ? old('pickup_address') : '' }}</textarea>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-3.5">
                    <div>
                        <label for="mb_status" class="block font-bold text-stone-700 mb-1">Status Awal <span class="text-rose-500">*</span></label>
                        <select id="mb_status" name="status" onchange="syncManualBookingPaymentStatus()"
                                class="w-full px-3.5 py-2.5 rounded-xl border border-stone-200 bg-stone-50 text-xs text-[#131b2e] font-medium focus:outline-none focus:ring-2 focus:ring-[#f97316] focus:bg-white">
                            <option value="pending" {{ (old('_manual_booking') ? old('status', 'pending') : 'pending') === 'pending' ? 'selected' : '' }}>Menunggu Konfirmasi</option>
                            <option value="confirmed" {{ (old('_manual_booking') ? old('status') : '') === 'confirmed' ? 'selected' : '' }}>Dikonfirmasi</option>
                            <option value="completed" {{ (old('_manual_booking') ? old('status') : '') === 'completed' ? 'selected' : '' }}>Selesai (Otomatis Lunas)</option>
                        </select>
                    </div>
                    <div>
                        <label for="mb_payment_status" class="block font-bold text-stone-700 mb-1">Status Pembayaran</label>
                        <select id="mb_payment_status" name="payment_status"
                                class="w-full px-3.5 py-2.5 rounded-xl border border-stone-200 bg-stone-50 text-xs text-[#131b2e] font-medium focus:outline-none focus:ring-2 focus:ring-[#f97316] focus:bg-white">
                            <option value="unpaid" {{ (old('_manual_booking') ? old('payment_status', 'unpaid') : 'unpaid') === 'unpaid' ? 'selected' : '' }}>Belum Lunas</option>
                            <option value="paid" {{ (old('_manual_booking') ? old('payment_status') : '') === 'paid' ? 'selected' : '' }}>Lunas</option>
                        </select>
                    </div>
                </div>

                <div>
                    <label for="mb_special_notes" class="block font-bold text-stone-700 mb-1">Catatan Khusus (Opsional)</label>
                    <input type="text" id="mb_special_notes" name="special_notes" maxlength="1000"
                           value="{{ old('_manual_booking') ? old('special_notes') : '' }}"
                           placeholder="Contoh: Riwayat alergi, booking via WA, dll."
                           class="w-full px-3.5 py-2.5 rounded-xl border border-stone-200 bg-stone-50 text-xs text-[#131b2e] focus:outline-none focus:ring-2 focus:ring-[#f97316] focus:bg-white">
                </div>

                <div class="p-3.5 rounded-2xl bg-amber-50/60 border border-amber-200/80 space-y-1.5">
                    <div class="flex items-center justify-between text-stone-600">
                        <span id="mb_preview_service_label">Biaya Layanan</span>
                        <span class="font-bold text-stone-800" id="mb_preview_service">Rp 0</span>
                    </div>
                    <div class="flex items-center justify-between text-stone-600">
                        <span>Biaya Antar-Jemput</span>
                        <span class="font-bold text-stone-800" id="mb_preview_delivery">Rp 0</span>
                    </div>
                    <div class="flex items-center justify-between pt-1.5 border-t border-amber-200/80 text-sm font-black text-[#131b2e]">
                        <span>Total Biaya</span>
                        <span class="text-[#f97316]" id="mb_preview_total">Rp 0</span>
                    </div>
                </div>
            </div>

            <div class="px-6 py-4 border-t border-stone-100 bg-stone-50/60 flex items-center justify-end gap-2.5 shrink-0">
                <button type="button" onclick="closeCreateBookingModal()"
                        class="px-4 py-2 rounded-xl border border-stone-200 bg-white hover:bg-stone-100 text-stone-600 font-bold text-xs transition-colors cursor-pointer">
                    Batal
                </button>
                <button type="submit"
                        class="px-5 py-2 rounded-xl bg-[#f97316] hover:bg-[#ea580c] text-white font-bold text-xs transition-colors shadow-xs cursor-pointer">
                    Simpan Reservasi
                </button>
            </div>
        </form>
    </div>
</div>

<script>
    const manualBookingFlatDelivery = {{ (int) $flatDeliveryFee }};

    function openCreateBookingModal() {
        const modal = document.getElementById('createBookingModal');
        if (!modal) return;
        syncManualBookingFields();
        syncManualBookingPaymentStatus();
        modal.classList.remove('hidden');
        if (window.createLucideIcons) window.createLucideIcons();
    }

    function closeCreateBookingModal() {
        const modal = document.getElementById('createBookingModal');
        if (modal) modal.classList.add('hidden');
    }

    function syncManualBookingFields() {
        const pkgSelect = document.getElementById('mb_service_package_id');
        const selectedOption = pkgSelect ? pkgSelect.options[pkgSelect.selectedIndex] : null;
        const serviceType = selectedOption?.dataset?.type || '';
        const isStay = ['boarding', 'hotel', 'combo'].includes(serviceType);

        const stayFields = document.getElementById('mb_stay_fields');
        const checkOutInput = document.getElementById('mb_check_out_date');
        const roomSelect = document.getElementById('mb_hotel_room_id');
        if (stayFields) {
            if (isStay) {
                stayFields.classList.remove('hidden');
                if (checkOutInput) checkOutInput.disabled = false;
                if (roomSelect) roomSelect.disabled = false;
            } else {
                stayFields.classList.add('hidden');
                if (checkOutInput) {
                    checkOutInput.disabled = true;
                    checkOutInput.value = '';
                }
                if (roomSelect) {
                    roomSelect.disabled = true;
                    roomSelect.value = '';
                }
            }
        }

        const method = document.getElementById('mb_service_method')?.value || 'walk_in';
        const pickupWrapper = document.getElementById('mb_pickup_address_wrapper');
        const pickupAddress = document.getElementById('mb_pickup_address');
        if (pickupWrapper && pickupAddress) {
            if (method === 'pickup_delivery') {
                pickupWrapper.classList.remove('hidden');
                pickupAddress.required = true;
            } else {
                pickupWrapper.classList.add('hidden');
                pickupAddress.required = false;
            }
        }

        recalcManualBookingTotal();
    }

    function syncManualBookingPaymentStatus() {
        const status = document.getElementById('mb_status')?.value || 'pending';
        const paymentSelect = document.getElementById('mb_payment_status');
        if (!paymentSelect) return;
        if (status === 'completed') {
            paymentSelect.value = 'paid';
        }
    }

    function recalcManualBookingTotal() {
        const pkgSelect = document.getElementById('mb_service_package_id');
        const selectedOption = pkgSelect ? pkgSelect.options[pkgSelect.selectedIndex] : null;
        const unitPrice = Number(selectedOption?.dataset?.price || 0);
        const serviceType = selectedOption?.dataset?.type || '';
        const isStay = ['boarding', 'hotel', 'combo'].includes(serviceType);

        let nights = 1;
        if (isStay) {
            const checkInVal = document.getElementById('mb_booking_date')?.value;
            const checkOutVal = document.getElementById('mb_check_out_date')?.value;
            if (checkInVal && checkOutVal) {
                const start = new Date(checkInVal + 'T00:00:00');
                const end = new Date(checkOutVal + 'T00:00:00');
                const diffDays = Math.round((end - start) / 86400000);
                nights = diffDays > 0 ? diffDays : 1;
            }
        }

        const serviceTotal = unitPrice * (isStay ? nights : 1);
        const method = document.getElementById('mb_service_method')?.value || 'walk_in';
        const deliveryFee = method === 'pickup_delivery' ? manualBookingFlatDelivery : 0;

        const labelEl = document.getElementById('mb_preview_service_label');
        if (labelEl) {
            labelEl.innerText = isStay && unitPrice > 0
                ? 'Biaya Layanan (' + nights + ' malam)'
                : 'Biaya Layanan';
        }

        document.getElementById('mb_preview_service').innerText = formatRupiahBooking(serviceTotal);
        document.getElementById('mb_preview_delivery').innerText = formatRupiahBooking(deliveryFee);
        document.getElementById('mb_preview_total').innerText = formatRupiahBooking(serviceTotal + deliveryFee);
    }

    @if(old('_manual_booking') && $errors->any())
    document.addEventListener('DOMContentLoaded', function () {
        openCreateBookingModal();
    });
    @endif
</script>
@endunless
@endsection
