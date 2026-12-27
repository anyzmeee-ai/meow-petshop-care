@extends('layouts.public')

@section('title', 'Reservasi Layanan Dokter, Grooming & Boarding | MEOW Pet Shop n Care Purwokerto')
@section('meta_description', 'Formulir reservasi resmi klinik dokter hewan, salon grooming, dan hotel penitipan ber-AC MEOW Pet Shop n Care Purwokerto. Jadwalkan perawatan anabul kesayangan dengan mudah.')

@push('styles')
<link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" />
@endpush

@section('content')
@php
    $operationalSlots = $operationalSlots ?? [
        ['value' => 'Pagi 09:00 WIB', 'time' => '09:00 WIB', 'session' => 'pagi', 'minutes' => 9 * 60],
        ['value' => 'Pagi 11:00 WIB', 'time' => '11:00 WIB', 'session' => 'pagi', 'minutes' => 11 * 60],
        ['value' => 'Siang 13:30 WIB', 'time' => '13:30 WIB', 'session' => 'siang', 'minutes' => (13 * 60) + 30],
        ['value' => 'Sore 15:30 WIB', 'time' => '15:30 WIB', 'session' => 'sore', 'minutes' => (15 * 60) + 30],
        ['value' => 'Sore 17:00 WIB', 'time' => '17:00 WIB', 'session' => 'sore', 'minutes' => 17 * 60],
        ['value' => 'Malam 18:30 WIB', 'time' => '18:30 WIB', 'session' => 'sore', 'minutes' => (18 * 60) + 30],
    ];
    $bookedSlots = $bookedSlots ?? [];
    $bookedSlotsByDate = $bookedSlotsByDate ?? [];
    $pastSlotsToday = $pastSlotsToday ?? [];
    $nowWibFallback = \Carbon\Carbon::now(config('app.timezone', 'Asia/Jakarta'));
    $todayIso = $todayIso ?? $nowWibFallback->toDateString();
    $currentMinutesWib = $currentMinutesWib ?? (($nowWibFallback->hour * 60) + $nowWibFallback->minute);
    $hotelRoomInventory = $hotelRoomInventory ?? ['total' => 0, 'vip' => 0, 'standard' => 0];
    $activeStayRanges = $activeStayRanges ?? [];
    $pickupDeliveryFee = $pickupDeliveryFee ?? max(0, (int) store_setting('shipping_flat_fee', 15000));
    $dbVetPackages = isset($servicePackages) ? $servicePackages->where('service_type', 'vet')->values() : collect();
    $vetPackages = $dbVetPackages->isNotEmpty()
        ? $dbVetPackages->map(fn ($pkg): array => [
            'id' => $pkg->id,
            'name' => $pkg->name,
            'description' => $pkg->description,
            'price' => $pkg->price,
            'formatted_price' => $pkg->formatted_price,
        ])->all()
        : ($clinicalVetServices ?? []);
    $hotelPackages = isset($servicePackages)
        ? $servicePackages->whereIn('service_type', ['boarding', 'hotel'])->values()
        : collect();
    $summaryRows = [
        ['key' => 'service', 'label' => 'Layanan:', 'default' => 'Grooming Salon', 'class' => 'font-semibold text-slate-800'],
        ['key' => 'package', 'label' => 'Paket:', 'default' => 'Basic Grooming Sehat', 'class' => 'font-semibold text-slate-800'],
        ['key' => 'pet-name', 'label' => 'Nama Anabul:', 'default' => '-', 'class' => 'font-normal text-slate-400'],
        ['key' => 'pet-type', 'label' => 'Jenis & Ras:', 'default' => 'Kucing', 'class' => 'font-semibold text-slate-800'],
        ['key' => 'date', 'label' => 'Jadwal:', 'default' => '-', 'class' => 'font-normal text-slate-400'],
        ['key' => 'pickup', 'label' => 'Antar-Jemput:', 'default' => 'Tidak', 'class' => 'font-semibold text-slate-800'],
        ['key' => 'owner', 'label' => 'Pemilik:', 'default' => '-', 'class' => 'font-normal text-slate-400'],
        ['key' => 'payment', 'label' => 'Metode Bayar:', 'default' => 'Bayar di Kasir', 'class' => 'font-semibold text-[#f97316]'],
    ];
@endphp

    <!-- Header Banner -->
    <section class="bg-gradient-to-b from-orange-100/50 via-[#faf8ff] to-[#faf8ff] py-12 lg:py-16 border-b border-orange-100/80">
        <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 text-center space-y-4 reveal-on-scroll">
            <h1 class="text-3xl sm:text-4xl lg:text-5xl font-extrabold text-[#131b2e] tracking-tight">
                Jadwalkan Dokter Hewan, Grooming & Penitipan Ber-AC
            </h1>
            <p class="text-stone-600 text-sm sm:text-base max-w-2xl mx-auto leading-relaxed">
                Pilih layanan terbaik untuk anabul kesayangan di {{ config('store.name') }} ({{ config('store.address') }}). Tim dokter, groomer ramah, dan staf hotel kami siap melayani dengan penuh kasih sayang.
            </p>
        </div>
    </section>

    <!-- Main Booking Section -->
    <section class="py-12 bg-[#faf8ff]">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="grid grid-cols-1 lg:grid-cols-12 gap-10 items-start">
                
                <!-- Left Column: Booking Form -->
                <div class="lg:col-span-8 bg-white rounded-3xl p-6 sm:p-10 border border-stone-200/90 shadow-sm space-y-8 reveal-on-scroll">
                    
                    <form id="booking-form" method="POST" action="{{ route('booking.post') }}" onsubmit="event.preventDefault(); submitBooking();">
                        @csrf
                        <div id="booking-draft-banner" class="hidden mb-4 p-3.5 rounded-2xl bg-sky-50 border border-sky-200 text-sky-900 text-xs flex flex-wrap items-center justify-between gap-2.5">
                            <div class="flex items-center gap-2 min-w-0">
                                <i data-lucide="history" class="w-4 h-4 text-sky-600 shrink-0"></i>
                                <span>Draft reservasi sebelumnya berhasil dipulihkan.</span>
                            </div>
                            <button type="button"
                                    onclick="resetBookingDraft()"
                                    class="px-3 py-1.5 rounded-xl bg-white border border-sky-300 hover:bg-sky-100 text-sky-800 font-bold text-[11px] transition-colors shrink-0 cursor-pointer">
                                Reset Form
                            </button>
                        </div>
                        <p class="mb-6 text-xs text-slate-600 bg-orange-50/60 border border-orange-200/80 rounded-2xl px-4 py-2.5 flex items-center gap-2">
                            <i data-lucide="asterisk" class="w-3.5 h-3.5 text-rose-500 shrink-0"></i>
                            <span>Kolom bertanda <span class="text-rose-500 font-bold">* (Wajib diisi)</span> harus dilengkapi sebelum menyelesaikan reservasi.</span>
                        </p>
                        
                        <!-- STEP 1: Pilih Tipe Layanan Utama -->
                        <div class="space-y-4">
                            <div class="flex items-center gap-3">
                                <span class="w-8 h-8 rounded-full bg-[#f97316] text-white font-extrabold text-xs flex items-center justify-center shadow-md shadow-orange-500/25">1</span>
                                <h3 class="text-lg font-bold text-[#131b2e]">Pilih Jenis Layanan Utama</h3>
                            </div>

                            <div class="grid grid-cols-2 md:grid-cols-4 gap-2.5 sm:gap-3">
                                
                                <label class="service-radio relative flex flex-col p-3 sm:p-4 rounded-2xl border-2 border-orange-500 bg-orange-50/40 ring-1 ring-orange-500/20 cursor-pointer transition hover-lift group" onclick="selectService('grooming')">
                                    <input type="radio" name="service_type" value="grooming" class="sr-only" checked onchange="updateFormContext()">
                                    <span class="selection-indicator absolute top-3 right-3 w-5 h-5 rounded-full flex items-center justify-center transition bg-orange-500 border border-orange-500 text-white">
                                        <span class="selection-check">
                                            <i data-lucide="check" class="w-3 h-3 stroke-[3]"></i>
                                        </span>
                                    </span>
                                    <div class="w-9 h-9 rounded-xl bg-orange-100 flex items-center justify-center text-[#f97316] mb-2 group-hover:scale-110 transition-transform duration-300">
                                        <i data-lucide="scissors" class="w-5 h-5"></i>
                                    </div>
                                    <span class="font-bold text-[#131b2e] text-sm">Grooming Salon</span>
                                    <span class="text-[11px] text-stone-500 mt-0.5">Mandi sehat, potong kuku, treatment jamur/kutu</span>
                                </label>

                                <label class="service-radio relative flex flex-col p-3 sm:p-4 rounded-2xl border border-slate-200 bg-white hover:border-orange-300 cursor-pointer transition hover-lift group" onclick="selectService('vet')">
                                    <input type="radio" name="service_type" value="vet" class="sr-only" onchange="updateFormContext()">
                                    <span class="selection-indicator absolute top-3 right-3 w-5 h-5 rounded-full flex items-center justify-center transition border border-slate-300 bg-white">
                                        <span class="selection-check hidden">
                                            <i data-lucide="check" class="w-3 h-3 stroke-[3]"></i>
                                        </span>
                                    </span>
                                    <div class="w-9 h-9 rounded-xl bg-orange-100 flex items-center justify-center text-[#f97316] mb-2 group-hover:scale-110 transition-transform duration-300">
                                        <i data-lucide="stethoscope" class="w-5 h-5"></i>
                                    </div>
                                    <span class="font-bold text-[#131b2e] text-sm">Dokter Hewan</span>
                                    <span class="text-[11px] text-stone-500 mt-0.5">Konsultasi medis, vaksinasi & resep obat</span>
                                </label>

                                <label class="service-radio relative flex flex-col p-3 sm:p-4 rounded-2xl border border-slate-200 bg-white hover:border-orange-300 cursor-pointer transition hover-lift group" onclick="selectService('hotel')">
                                    <input type="radio" name="service_type" value="hotel" class="sr-only" onchange="updateFormContext()">
                                    <span class="selection-indicator absolute top-3 right-3 w-5 h-5 rounded-full flex items-center justify-center transition border border-slate-300 bg-white">
                                        <span class="selection-check hidden">
                                            <i data-lucide="check" class="w-3 h-3 stroke-[3]"></i>
                                        </span>
                                    </span>
                                    <div class="w-9 h-9 rounded-xl bg-orange-100 flex items-center justify-center text-[#f97316] mb-2 group-hover:scale-110 transition-transform duration-300">
                                        <i data-lucide="home" class="w-5 h-5"></i>
                                    </div>
                                    <span class="font-bold text-[#131b2e] text-sm">Boarding (Penitipan)</span>
                                    <span class="text-[11px] text-stone-500 mt-0.5">Kandang ber-AC sejuk & video update harian</span>
                                </label>

                                <label class="service-radio relative flex flex-col p-3 sm:p-4 rounded-2xl border border-slate-200 bg-white hover:border-orange-300 cursor-pointer transition hover-lift group" onclick="selectService('combo')">
                                    <input type="radio" name="service_type" value="combo" class="sr-only" onchange="updateFormContext()">
                                    <span class="selection-indicator absolute top-3 right-3 w-5 h-5 rounded-full flex items-center justify-center transition border border-slate-300 bg-white">
                                        <span class="selection-check hidden">
                                            <i data-lucide="check" class="w-3 h-3 stroke-[3]"></i>
                                        </span>
                                    </span>
                                    <div class="w-9 h-9 rounded-xl bg-orange-100 flex items-center justify-center text-[#f97316] mb-2 group-hover:scale-110 transition-transform duration-300">
                                        <i data-lucide="sparkles" class="w-5 h-5"></i>
                                    </div>
                                    <span class="font-bold text-[#131b2e] text-sm">Paket Kombo</span>
                                    <span class="text-[11px] text-stone-500 mt-0.5">Penitipan ber-AC + Grooming sebelum pulang</span>
                                </label>

                            </div>
                        </div>

                        <hr class="border-stone-100 my-8">

                        <!-- STEP 2: Pilih Paket Spesifik -->
                        <div class="space-y-4">
                            <div class="flex items-center gap-3">
                                <span class="w-8 h-8 rounded-full bg-[#f97316] text-white font-extrabold text-xs flex items-center justify-center shadow-md shadow-orange-500/25">2</span>
                                <h3 class="text-lg font-bold text-[#131b2e]">Pilih Paket & Treatment</h3>
                            </div>

                            <!-- Grooming Packages (Visible if grooming or combo) -->
                            <div id="grooming-packages-container" class="space-y-3">
                                <p class="text-xs font-bold uppercase tracking-wider text-[#9d4300] flex items-center gap-1.5">
                                    <i data-lucide="sparkle" class="w-3.5 h-3.5"></i>
                                    <span>Pilihan Paket Salon Grooming:</span>
                                </p>
                                
                                <div class="grid grid-cols-1 sm:grid-cols-3 gap-3">
                                    @php
                                        $groomingPackages = isset($servicePackages) ? $servicePackages->where('service_type', 'grooming') : collect();
                                    @endphp
                                    @forelse($groomingPackages as $pkg)
                                    @php $isSelected = $loop->first; @endphp
                                    <label class="package-option relative flex flex-col justify-between p-4 rounded-2xl cursor-pointer transition hover-lift {{ $isSelected ? 'border-2 border-orange-500 bg-orange-50/40 ring-1 ring-orange-500/20' : 'border border-slate-200 bg-white hover:border-orange-300' }}">
                                        <input type="radio" name="selected_grooming_package" value="{{ $pkg->id }}" data-label="{{ $pkg->name }} ({{ $pkg->formatted_price }})" data-price="{{ $pkg->price }}" class="sr-only" {{ $isSelected ? 'checked' : '' }} onchange="syncPackageCards(); calculateSummary()">
                                        <span class="selection-indicator absolute top-3 right-3 w-5 h-5 rounded-full flex items-center justify-center transition {{ $isSelected ? 'bg-orange-500 border border-orange-500 text-white' : 'border border-slate-300 bg-white' }}">
                                            <span class="selection-check {{ $isSelected ? '' : 'hidden' }}">
                                                <i data-lucide="check" class="w-3 h-3 stroke-[3]"></i>
                                            </span>
                                        </span>
                                        <div class="space-y-1.5 pr-7">
                                            <span class="font-bold text-[#131b2e] text-sm block">{{ $pkg->name }}</span>
                                            <p class="text-xs text-stone-500">{{ $pkg->description }}</p>
                                        </div>
                                        <span class="mt-3 font-extrabold text-sm text-[#f97316] block">{{ $pkg->formatted_price }}</span>
                                    </label>
                                    @empty
                                    <p class="col-span-full text-xs text-stone-400">Belum ada paket grooming.</p>
                                    @endforelse
                                </div>
                            </div>

                            <!-- Vet Clinic Packages (Visible if vet) -->
                            <div id="vet-packages-container" class="space-y-3 hidden">
                                <p class="text-xs font-bold uppercase tracking-wider text-[#9d4300] flex items-center gap-1.5">
                                    <i data-lucide="stethoscope" class="w-3.5 h-3.5"></i>
                                    <span>Pilihan Layanan Dokter Hewan:</span>
                                </p>
                                
                                <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                                    @forelse($vetPackages as $pkg)
                                    @php $isSelected = $loop->first; @endphp
                                    <label class="package-option relative flex flex-col justify-between p-4 rounded-2xl cursor-pointer transition hover-lift {{ $isSelected ? 'border-2 border-orange-500 bg-orange-50/40 ring-1 ring-orange-500/20' : 'border border-slate-200 bg-white hover:border-orange-300' }}">
                                        <input type="radio" name="selected_vet_package" value="{{ $pkg['id'] }}" data-label="{{ $pkg['name'] }} (Mulai dari {{ $pkg['formatted_price'] }})" data-name="{{ $pkg['name'] }}" data-price="{{ $pkg['price'] }}" class="sr-only" {{ $isSelected ? 'checked' : '' }} onchange="syncPackageCards(); calculateSummary()">
                                        <span class="selection-indicator absolute top-3 right-3 w-5 h-5 rounded-full flex items-center justify-center transition {{ $isSelected ? 'bg-orange-500 border border-orange-500 text-white' : 'border border-slate-300 bg-white' }}">
                                            <span class="selection-check {{ $isSelected ? '' : 'hidden' }}">
                                                <i data-lucide="check" class="w-3 h-3 stroke-[3]"></i>
                                            </span>
                                        </span>
                                        <div class="space-y-1.5 pr-7">
                                            <span class="font-bold text-[#131b2e] text-sm block">{{ $pkg['name'] }}</span>
                                            <p class="text-xs text-stone-500">{{ $pkg['description'] }}</p>
                                        </div>
                                        <span class="mt-3 font-extrabold text-sm text-[#f97316] block">Mulai dari {{ $pkg['formatted_price'] }}</span>
                                    </label>
                                    @empty
                                    <p class="col-span-full text-xs text-stone-400">Belum ada paket klinik dokter.</p>
                                    @endforelse
                                </div>
                            </div>

                            <!-- Hotel Packages (Visible if hotel or combo) -->
                            <div id="hotel-packages-container" class="space-y-3 hidden">
                                <p class="text-xs font-bold uppercase tracking-wider text-[#9d4300] flex items-center gap-1.5">
                                    <i data-lucide="home" class="w-3.5 h-3.5"></i>
                                    <span>Pilihan Kandang Penitipan Ber-AC:</span>
                                </p>

                                <!-- Informasi Ketersediaan Kandang / Kamar Hotel Dinamis -->
                                <div id="hotel-room-availability-banner" class="hidden rounded-2xl border px-4 py-3 text-xs flex flex-wrap items-center justify-between gap-2">
                                    <div class="flex items-center gap-2 min-w-0">
                                        <i data-lucide="bed-double" class="w-4 h-4 shrink-0"></i>
                                        <span id="hotel-room-availability-text" class="font-bold">Memuat ketersediaan kandang...</span>
                                    </div>
                                    <span id="hotel-room-availability-detail" class="text-[11px] font-semibold"></span>
                                </div>
                                
                                <div class="grid grid-cols-1 sm:grid-cols-3 gap-3">
                                    @forelse($hotelPackages as $pkg)
                                    @php $isSelected = $loop->first; @endphp
                                    <label class="package-option relative flex flex-col justify-between p-4 rounded-2xl cursor-pointer transition hover-lift {{ $isSelected ? 'border-2 border-orange-500 bg-orange-50/40 ring-1 ring-orange-500/20' : 'border border-slate-200 bg-white hover:border-orange-300' }}">
                                        <input type="radio" name="selected_hotel_package" value="{{ $pkg->id }}" data-label="{{ $pkg->name }} ({{ $pkg->formatted_price }}/malam)" data-name="{{ $pkg->name }}" data-price="{{ $pkg->price }}" class="sr-only" {{ $isSelected ? 'checked' : '' }} onchange="syncPackageCards(); calculateSummary()">
                                        <span class="selection-indicator absolute top-3 right-3 w-5 h-5 rounded-full flex items-center justify-center transition {{ $isSelected ? 'bg-orange-500 border border-orange-500 text-white' : 'border border-slate-300 bg-white' }}">
                                            <span class="selection-check {{ $isSelected ? '' : 'hidden' }}">
                                                <i data-lucide="check" class="w-3 h-3 stroke-[3]"></i>
                                            </span>
                                        </span>
                                        <div class="space-y-1.5 pr-7">
                                            <span class="font-bold text-[#131b2e] text-sm block">{{ $pkg->name }}</span>
                                            <p class="text-xs text-stone-500">{{ $pkg->description }}</p>
                                        </div>
                                        <span class="mt-3 font-extrabold text-sm text-[#f97316] block">{{ $pkg->formatted_price }} / malam</span>
                                    </label>
                                    @empty
                                    <p class="col-span-full text-xs text-stone-400">Belum ada paket hotel penitipan.</p>
                                    @endforelse
                                </div>
                            </div>

                            <!-- Opsi Tambahan Antar-Jemput (Purwokerto Delivery) -->
                            <div class="p-4 rounded-2xl bg-orange-50/70 border border-orange-200 space-y-3 mt-4">
                                <div class="flex items-start gap-3">
                                    <input type="checkbox" id="pickup_service" name="pickup_service" value="Ya (Antar-Jemput Purwokerto)"
                                           class="mt-1 w-4 h-4 rounded text-[#f97316] focus:ring-[#f97316] border-stone-300 cursor-pointer"
                                           onchange="togglePickupField()">
                                    <label for="pickup_service" class="cursor-pointer text-xs leading-relaxed">
                                        <span class="font-bold text-[#131b2e] block text-sm">🛵 Butuh Layanan Antar-Jemput Anabul (Area Purwokerto &amp; Sekitarnya)? <span class="text-[#f97316] font-extrabold">(+Rp {{ number_format($pickupDeliveryFee, 0, ',', '.') }})</span></span>
                                        <span class="text-stone-600">Petugas kami siap menjemput anabul langsung ke rumah Anda di wilayah Bancarkembar, Purwokerto Timur/Barat/Utara/Selatan.</span>
                                    </label>
                                </div>

                                <!-- Panel Input Alamat Dinamis (Muncul saat checkbox dicentang) -->
                                <div id="pickup-address-wrapper" class="hidden pt-3 border-t border-orange-200/80 space-y-3">
                                    <div>
                                        <label for="pickup_address" class="block text-xs font-bold text-stone-700 mb-1">Alamat Lengkap Penjemputan <span class="text-rose-500">* (Wajib diisi)</span></label>
                                        <textarea id="pickup_address" name="pickup_address" rows="2"
                                                  placeholder="Klik peta, geser pin, atau tekan Gunakan Lokasi Saya untuk mengisi otomatis — atau ketik manual"
                                                  class="w-full px-4 py-2.5 rounded-2xl border border-stone-200 bg-white text-base sm:text-sm text-[#131b2e] focus:outline-none focus:ring-2 focus:ring-[#f97316]"></textarea>
                                    </div>

                                    <!-- Pemilih Titik Lokasi Peta Interaktif (Leaflet.js + OpenStreetMap) -->
                                    <div class="space-y-2.5">
                                        <div class="flex flex-wrap items-center justify-between gap-2">
                                            <div>
                                                <span class="block text-xs font-bold text-stone-700">
                                                    Pilih Lokasi di Peta <span class="text-stone-400 font-normal">(Opsional)</span>
                                                </span>
                                                <span class="text-[11px] text-stone-500">Klik peta atau geser pin — alamat lengkap di atas terisi otomatis.</span>
                                            </div>
                                            <button type="button"
                                                    id="pickup-gps-btn"
                                                    onclick="useCurrentPickupLocation()"
                                                    class="px-3.5 py-2 rounded-xl border border-orange-500 bg-white hover:bg-orange-50 text-orange-600 text-xs font-bold transition-colors shrink-0 inline-flex items-center justify-center gap-1.5 cursor-pointer disabled:opacity-60 disabled:cursor-not-allowed">
                                                <i data-lucide="crosshair" class="w-3.5 h-3.5"></i>
                                                <span id="pickup-gps-btn-label">Gunakan Lokasi Saya (GPS)</span>
                                            </button>
                                        </div>

                                        <p id="pickup-map-feedback" class="hidden text-[11px] font-medium rounded-xl px-3 py-2"></p>

                                        <div class="relative z-0 isolate">
                                            <div id="pickup-map" class="h-64 w-full rounded-xl border border-orange-200 overflow-hidden bg-stone-100"></div>
                                        </div>

                                        <input type="hidden" id="pickup_maps_link" name="pickup_maps_link" value="">
                                    </div>

                                    <div>
                                        <label for="pickup_landmark" class="block text-xs font-bold text-stone-700 mb-1">Patokan Lokasi <span class="text-stone-400 font-normal">(Opsional)</span></label>
                                        <input type="text" id="pickup_landmark" name="pickup_landmark"
                                               placeholder="Contoh: Dekat Alfamart Jatiwinangun, rumah pagar hitam"
                                               class="w-full px-4 py-2.5 rounded-2xl border border-stone-200 bg-white text-base sm:text-sm text-[#131b2e] focus:outline-none focus:ring-2 focus:ring-[#f97316]">
                                    </div>

                                    <p class="text-[11px] text-amber-800/90 flex items-start gap-1.5 leading-relaxed">
                                        <i data-lucide="info" class="w-3.5 h-3.5 text-[#f97316] shrink-0 mt-0.5"></i>
                                        <span>Biaya layanan antar-jemput flat area lokal Rp {{ number_format($pickupDeliveryFee, 0, ',', '.') }} otomatis ditambahkan ke estimasi biaya. Untuk jarak di luar area lokal, penyesuaian akan dikonfirmasi admin via WhatsApp.</span>
                                    </p>
                                </div>
                            </div>

                        </div>

                        <hr class="border-stone-100 my-8">

                        <!-- STEP 3: Data Anabul -->
                        <div class="space-y-4">
                            <div class="flex items-center gap-3">
                                <span class="w-8 h-8 rounded-full bg-[#f97316] text-white font-extrabold text-xs flex items-center justify-center shadow-md shadow-orange-500/25">3</span>
                                <h3 class="text-lg font-bold text-[#131b2e]">Informasi Anabul Kesayangan</h3>
                            </div>

                            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                                <div>
                                    <label for="pet_name" class="block text-xs font-bold text-stone-700 mb-1">Nama Anabul <span class="text-rose-500">* (Wajib diisi)</span></label>
                                    <input type="text" id="pet_name" name="pet_name" required placeholder="Contoh: Mochi / Oyen / Milo"
                                           class="w-full px-4 py-2.5 rounded-2xl border border-stone-200 text-base sm:text-sm focus:outline-none focus:ring-2 focus:ring-[#f97316]"
                                           oninput="calculateSummary()">
                                </div>

                                <div>
                                    <span class="block text-xs font-bold text-stone-700 mb-1">Jenis Hewan <span class="text-rose-500">* (Wajib diisi)</span></span>
                                    <div class="grid grid-cols-2 gap-2.5">
                                        <label class="pet-type-pill relative flex items-center justify-center gap-2 px-4 py-2.5 rounded-2xl border-2 border-orange-500 bg-orange-50/40 text-orange-700 font-semibold ring-1 ring-orange-500/20 text-sm cursor-pointer transition" onclick="selectPetType('kucing')">
                                            <input type="radio" name="pet_type" value="kucing" data-label="Kucing" class="sr-only" checked onchange="selectPetType('kucing')">
                                            <i data-lucide="cat" class="w-4 h-4 shrink-0"></i>
                                            <span>Kucing</span>
                                        </label>

                                        <label class="pet-type-pill relative flex items-center justify-center gap-2 px-4 py-2.5 rounded-2xl border border-slate-200 bg-white text-slate-700 hover:border-orange-300 text-sm cursor-pointer transition" onclick="selectPetType('anjing')">
                                            <input type="radio" name="pet_type" value="anjing" data-label="Anjing" class="sr-only" onchange="selectPetType('anjing')">
                                            <i data-lucide="dog" class="w-4 h-4 shrink-0"></i>
                                            <span>Anjing</span>
                                        </label>
                                    </div>
                                </div>

                                <div class="sm:col-span-2">
                                    <label for="pet_breed" class="block text-xs font-bold text-stone-700 mb-1">Ras / Breed <span class="text-stone-400 font-normal">(Opsional)</span></label>
                                    <input type="text" id="pet_breed" name="pet_breed" list="pet-breed-suggestions"
                                           placeholder="Contoh: Persia, Domestik/Kampung, British Shorthair"
                                           class="w-full px-4 py-2.5 rounded-2xl border border-stone-200 text-base sm:text-sm focus:outline-none focus:ring-2 focus:ring-[#f97316]"
                                           oninput="calculateSummary()">
                                    <datalist id="pet-breed-suggestions">
                                        <option value="Persia / Peaknose">
                                        <option value="Domestik / Kampung">
                                        <option value="British Shorthair">
                                        <option value="Anggora / Mix Domestic">
                                        <option value="Maine Coon">
                                        <option value="Ragdoll">
                                        <option value="Scottish Fold">
                                    </datalist>
                                </div>

                                <div>
                                    <label for="pet_age" class="block text-xs font-bold text-stone-700 mb-1">Perkiraan Usia</label>
                                    <input type="text" id="pet_age" name="pet_age" placeholder="Contoh: 1.5 tahun / 8 bulan"
                                           class="w-full px-4 py-2.5 rounded-2xl border border-stone-200 text-base sm:text-sm focus:outline-none focus:ring-2 focus:ring-[#f97316]"
                                           oninput="calculateSummary()">
                                </div>

                                <div>
                                    <label for="pet_weight" class="block text-xs font-bold text-stone-700 mb-1">Berat Badan</label>
                                    <div class="relative">
                                        <input type="number" step="0.1" min="0" id="pet_weight" name="pet_weight" placeholder="Contoh: 4.2"
                                               class="w-full pl-4 pr-12 py-2.5 rounded-2xl border border-stone-200 text-base sm:text-sm focus:outline-none focus:ring-2 focus:ring-[#f97316]"
                                               oninput="calculateSummary()">
                                        <span class="absolute right-4 top-2.5 text-xs font-bold text-stone-400">kg</span>
                                    </div>
                                </div>
                            </div>

                            <p class="text-xs text-slate-500 flex items-start gap-2 mt-3">
                                <i data-lucide="info" class="w-4 h-4 text-slate-400 shrink-0 mt-0.5"></i>
                                <span>Membawa lebih dari 1 anabul? Isi data anabul utama di atas, lalu tuliskan nama dan ras anabul lainnya di kolom catatan tambahan (Langkah 5).</span>
                            </p>
                        </div>

                        <hr class="border-stone-100 my-8">

                        <!-- STEP 4: Jadwal Kedatangan -->
                        <div class="space-y-4">
                            <div class="flex items-center gap-3">
                                <span class="w-8 h-8 rounded-full bg-[#f97316] text-white font-extrabold text-xs flex items-center justify-center shadow-md shadow-orange-500/25">4</span>
                                <h3 class="text-lg font-bold text-[#131b2e]">Jadwal &amp; Waktu Reservasi</h3>
                            </div>

                            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                                <div>
                                    <label for="booking_date" class="block text-xs font-bold text-stone-700 mb-1">Tanggal Kedatangan / Check-in <span class="text-rose-500">* (Wajib diisi)</span></label>
                                    <input type="date" id="booking_date" name="booking_date" required
                                           class="w-full px-4 py-2.5 rounded-2xl border border-stone-200 text-base sm:text-sm focus:outline-none focus:ring-2 focus:ring-[#f97316]"
                                           onchange="handleCheckinDateChange()">
                                </div>

                                <!-- Check out date for Hotel / Boarding -->
                                <div id="checkout-date-wrapper" class="hidden space-y-2">
                                    <div>
                                        <label for="checkout_date" class="block text-xs font-bold text-stone-700 mb-1">Tanggal Check-out / Penjemputan Boarding <span class="text-rose-500">* (Wajib diisi)</span></label>
                                        <input type="date" id="checkout_date" name="check_out_date"
                                               class="w-full px-4 py-2.5 rounded-2xl border border-stone-200 text-base sm:text-sm focus:outline-none focus:ring-2 focus:ring-[#f97316]"
                                               onchange="handleCheckoutDateChange()">
                                    </div>
                                    <div id="duration-badge" class="hidden inline-flex items-center gap-1.5 px-3 py-1 rounded-full bg-orange-50 border border-orange-200 text-[#9d4300] text-xs font-bold">
                                        <i data-lucide="moon" class="w-3.5 h-3.5 text-[#f97316]"></i>
                                        <span id="duration-badge-text">Durasi: 1 malam</span>
                                    </div>
                                </div>

                                <div class="sm:col-span-2 space-y-2">
                                    <div class="flex flex-wrap items-center justify-between gap-2">
                                        <label class="block text-xs font-bold text-stone-700">Pilihan Slot Jam <span class="text-rose-500">* (Wajib diisi)</span></label>
                                        <span class="text-[11px] text-slate-500">Pilih jam kedatangan operasional (09:00 - 18:30 WIB)</span>
                                    </div>

                                    <input type="hidden" id="booking_slot" name="booking_slot" value="{{ $operationalSlots[0]['value'] ?? 'Pagi 09:00 WIB' }}" required>

                                    <div id="booking-slots-grid" class="grid grid-cols-2 sm:grid-cols-4 gap-2.5">
                                        @php $defaultPicked = false; @endphp
                                        @foreach($operationalSlots as $slot)
                                        @php
                                            $isBooked = in_array($slot['value'], $bookedSlots, true);
                                            $isPast = in_array($slot['value'], $pastSlotsToday, true);
                                            $isDisabled = $isBooked || $isPast;
                                            $isDefaultSelected = false;
                                            if (! $isDisabled && ! $defaultPicked) {
                                                $isDefaultSelected = true;
                                                $defaultPicked = true;
                                            }
                                            $slotMinutes = $slot['minutes'] ?? 0;
                                        @endphp
                                        <button type="button"
                                                data-slot-value="{{ $slot['value'] }}"
                                                data-slot-time="{{ $slot['time'] }}"
                                                data-slot-minutes="{{ $slotMinutes }}"
                                                onclick="selectTimeSlot('{{ $slot['value'] }}')"
                                                {{ $isDisabled ? 'disabled' : '' }}
                                                class="time-slot-btn relative flex flex-col items-start justify-between p-3 rounded-2xl text-left transition {{ $isDisabled ? 'border border-slate-200 bg-slate-100 text-slate-400 cursor-not-allowed' : ($isDefaultSelected ? 'border-2 border-orange-500 bg-orange-50/40 text-orange-700 font-semibold cursor-pointer' : 'border border-slate-200 bg-white hover:border-orange-300 text-[#131b2e] cursor-pointer') }}">
                                            <span class="slot-time text-sm font-bold leading-tight">{{ $slot['time'] }}</span>
                                            <span class="slot-status text-[10px] font-semibold mt-1 {{ $isDisabled ? 'text-slate-400' : 'text-emerald-600' }}">
                                                {{ $isBooked ? 'Penuh' : ($isPast ? 'Sudah Lewat' : 'Tersedia') }}
                                            </span>
                                        </button>
                                        @endforeach
                                    </div>

                                    <p id="slots-full-notice" class="hidden text-xs text-rose-600 font-medium pt-1">
                                        Semua slot jam pada tanggal ini sudah terlewat atau penuh. Silakan pilih tanggal lain.
                                    </p>
                                </div>
                            </div>
                        </div>

                        <hr class="border-stone-100 my-8">

                        <!-- STEP 5: Data Pemilik & Kontak -->
                        <div class="space-y-4">
                            <div class="flex items-center gap-3">
                                <span class="w-8 h-8 rounded-full bg-[#f97316] text-white font-extrabold text-xs flex items-center justify-center shadow-md shadow-orange-500/25">5</span>
                                <h3 class="text-lg font-bold text-[#131b2e]">Data Pemilik (Paw Parent)</h3>
                            </div>

                            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                                <div>
                                    <label for="owner_name" class="block text-xs font-bold text-stone-700 mb-1">Nama Lengkap Pemilik <span class="text-rose-500">* (Wajib diisi)</span></label>
                                    <input type="text" id="owner_name" name="owner_name" required placeholder="Nama Anda"
                                           class="w-full px-4 py-2.5 rounded-2xl border border-stone-200 text-base sm:text-sm focus:outline-none focus:ring-2 focus:ring-[#f97316]"
                                           oninput="calculateSummary()">
                                </div>

                                <div>
                                    <label for="owner_phone" class="block text-xs font-bold text-stone-700 mb-1">Nomor WhatsApp Aktif <span class="text-rose-500">* (Wajib diisi)</span></label>
                                    <input type="tel" id="owner_phone" name="owner_phone" required placeholder="Contoh: 081234567890"
                                           class="w-full px-4 py-2.5 rounded-2xl border border-stone-200 text-base sm:text-sm focus:outline-none focus:ring-2 focus:ring-[#f97316]"
                                           oninput="calculateSummary()">
                                </div>

                                <div class="sm:col-span-2">
                                    <label for="notes" class="block text-xs font-bold text-stone-700 mb-1">Catatan Tambahan untuk Dokter / Groomer</label>
                                    <textarea id="notes" name="notes" rows="3" placeholder="Contoh: Bawa pakan sendiri merk Royal Canin, anabul tidak suka disentuh ekornya, atau info keluhan sakit."
                                              class="w-full px-4 py-2.5 rounded-2xl border border-stone-200 text-base sm:text-sm focus:outline-none focus:ring-2 focus:ring-[#f97316]"></textarea>
                                </div>
                            </div>
                        </div>

                        <hr class="border-stone-100 my-8">

                        <!-- STEP 6: Pilihan Metode Pembayaran -->
                        <div class="space-y-4">
                            <div class="flex items-center gap-3">
                                <span class="w-8 h-8 rounded-full bg-[#f97316] text-white font-extrabold text-xs flex items-center justify-center shadow-md shadow-orange-500/25">6</span>
                                <div>
                                    <h3 class="text-lg font-bold text-[#131b2e]">Pilihan Metode Pembayaran</h3>
                                    <p class="text-xs text-stone-500">Pilih kenyamanan cara pembayaran reservasi layanan Anda</p>
                                </div>
                            </div>

                            <div class="grid grid-cols-1 sm:grid-cols-3 gap-3 pt-1">
                                <!-- Bayar di Kasir Toko -->
                                <label class="relative flex flex-col p-4 rounded-2xl border-2 border-orange-500 bg-orange-50/40 ring-1 ring-orange-500/20 cursor-pointer transition hover-lift payment-method-card" id="card-pay-on-site" onclick="selectPaymentMethod('pay_on_site')">
                                    <input type="radio" name="payment_method" value="pay_on_site" checked class="sr-only" onchange="selectPaymentMethod('pay_on_site')">
                                    <span class="selection-indicator absolute top-3 right-3 w-5 h-5 rounded-full flex items-center justify-center transition bg-orange-500 border border-orange-500 text-white">
                                        <span class="selection-check">
                                            <i data-lucide="check" class="w-3 h-3 stroke-[3]"></i>
                                        </span>
                                    </span>
                                    <div class="payment-icon w-9 h-9 rounded-xl bg-orange-100 text-[#f97316] flex items-center justify-center mb-2 transition-colors">
                                        <i data-lucide="store" class="w-5 h-5"></i>
                                    </div>
                                    <h4 id="pay-on-site-title" class="font-extrabold text-sm text-[#131b2e]">Bayar di Kasir</h4>
                                    <p id="pay-on-site-desc" class="text-[11px] text-stone-500 mt-1 leading-snug">Bayar saat kedatangan / selesai treatment di toko MEOW.</p>
                                </label>

                                <!-- QRIS Toko -->
                                <label class="relative flex flex-col p-4 rounded-2xl border border-slate-200 bg-white hover:border-orange-300 cursor-pointer transition hover-lift payment-method-card" id="card-qris" onclick="selectPaymentMethod('qris')">
                                    <input type="radio" name="payment_method" value="qris" class="sr-only" onchange="selectPaymentMethod('qris')">
                                    <span class="selection-indicator absolute top-3 right-3 w-5 h-5 rounded-full flex items-center justify-center transition border border-slate-300 bg-white">
                                        <span class="selection-check hidden">
                                            <i data-lucide="check" class="w-3 h-3 stroke-[3]"></i>
                                        </span>
                                    </span>
                                    <div class="payment-icon w-9 h-9 rounded-xl bg-stone-100 text-stone-600 flex items-center justify-center mb-2 transition-colors">
                                        <i data-lucide="qr-code" class="w-5 h-5"></i>
                                    </div>
                                    <h4 class="font-extrabold text-sm text-[#131b2e]">QRIS (Toko)</h4>
                                    <p class="text-[11px] text-stone-500 mt-1 leading-snug">Scan via m-Banking atau E-Wallet (GoPay, OVO, Dana).</p>
                                </label>

                                <!-- Transfer Bank Manual -->
                                <label class="relative flex flex-col p-4 rounded-2xl border border-slate-200 bg-white hover:border-orange-300 cursor-pointer transition hover-lift payment-method-card" id="card-transfer" onclick="selectPaymentMethod('transfer')">
                                    <input type="radio" name="payment_method" value="transfer" class="sr-only" onchange="selectPaymentMethod('transfer')">
                                    <span class="selection-indicator absolute top-3 right-3 w-5 h-5 rounded-full flex items-center justify-center transition border border-slate-300 bg-white">
                                        <span class="selection-check hidden">
                                            <i data-lucide="check" class="w-3 h-3 stroke-[3]"></i>
                                        </span>
                                    </span>
                                    <div class="payment-icon w-9 h-9 rounded-xl bg-stone-100 text-stone-600 flex items-center justify-center mb-2 transition-colors">
                                        <i data-lucide="building-2" class="w-5 h-5"></i>
                                    </div>
                                    <h4 class="font-extrabold text-sm text-[#131b2e]">Transfer Bank</h4>
                                    <p class="text-[11px] text-stone-500 mt-1 leading-snug">Transfer manual rekening BCA / Mandiri resmi MEOW.</p>
                                </label>
                            </div>

                            <!-- Kotak Informasi Alur Pembayaran Dinamis -->
                            <div id="payment-info-box" class="bg-amber-50/80 border border-amber-200 text-amber-900 text-xs rounded-xl p-3.5 mt-3 flex items-start gap-2.5 leading-relaxed">
                                <i data-lucide="info" class="w-4 h-4 text-amber-600 shrink-0 mt-0.5"></i>
                                <div class="space-y-1.5">
                                    <p id="payment-info-text">
                                        Pembayaran dilakukan langsung di meja kasir MEOW Petshop &amp; Care saat kedatangan atau setelah layanan selesai.
                                    </p>
                                    <a id="payment-login-notice" href="{{ route('login') }}" class="hidden inline-flex items-center gap-1 font-bold text-[#f97316] hover:text-[#ea580c] underline decoration-orange-300">
                                        <span>Masuk ke akun terlebih dahulu →</span>
                                    </a>
                                </div>
                            </div>
                        </div>

                        <!-- Mobile Only Ringkasan Reservasi (Tampil tepat di atas tombol submit pada < lg) -->
                        <div class="block lg:hidden bg-slate-50/90 rounded-2xl p-5 border border-slate-200 space-y-4 mt-6">
                            <div class="flex items-center justify-between pb-3 border-b border-slate-200/80">
                                <h4 class="font-bold text-[#131b2e] text-sm">Ringkasan Reservasi</h4>
                                <span class="text-[10px] font-bold text-[#f97316]">Live Preview</span>
                            </div>

                            <div class="space-y-2.5 text-xs">
                                @foreach($summaryRows as $row)
                                <div class="flex items-start justify-between gap-4">
                                    <span class="text-slate-500 shrink-0">{{ $row['label'] }}</span>
                                    <span data-summary="{{ $row['key'] }}" class="text-right {{ $row['class'] }}">{{ $row['default'] }}</span>
                                </div>
                                @endforeach
                                <div data-summary-row="duration" class="hidden flex items-start justify-between gap-4">
                                    <span class="text-slate-500 shrink-0">Durasi Inap:</span>
                                    <span data-summary="duration" class="text-right font-semibold text-[#f97316]">Durasi: 1 malam</span>
                                </div>
                            </div>

                            <div class="pt-3 border-t border-slate-200/80">
                                <div class="flex items-baseline justify-between gap-2">
                                    <span class="text-xs font-semibold text-stone-600">Estimasi Biaya:</span>
                                    <span data-summary="price" class="text-xl font-extrabold text-[#f97316] text-right">Rp 65.000</span>
                                </div>
                                <span data-summary="price-note" class="text-[10px] text-stone-400 block mt-1">*Belum termasuk tindakan dokter / obat khusus resep jika diperlukan</span>
                            </div>
                        </div>

                        <!-- Checkbox Persetujuan Ketentuan Reservasi (Wajib) -->
                        <div class="pt-6 space-y-2">
                            <label for="terms_accepted" id="terms-consent-box" class="flex items-start gap-3 p-4 rounded-2xl border border-slate-200 bg-slate-50/70 hover:border-orange-300 transition cursor-pointer">
                                <input type="checkbox"
                                       id="terms_accepted"
                                       name="terms_accepted"
                                       value="1"
                                       required
                                       onchange="toggleTermsValidationState()"
                                       class="mt-0.5 w-4 h-4 rounded text-[#f97316] focus:ring-[#f97316] border-slate-300 shrink-0 cursor-pointer">
                                <span class="text-xs text-slate-700 leading-relaxed">
                                    <span id="terms-consent-text">Saya menyatakan anabul dalam kondisi sehat sesuai syarat, serta telah membaca dan menyetujui</span>
                                    <a href="#ketentuan-reservasi"
                                       onclick="scrollToTerms(event)"
                                       class="text-[#f97316] font-bold underline decoration-orange-300 hover:text-[#ea580c]">Ketentuan Reservasi MEOW Purwokerto</a>. <span class="text-rose-500 font-semibold">* (Wajib dicentang)</span>
                                </span>
                            </label>
                            <p id="terms-error-msg" class="hidden text-xs text-rose-600 font-medium pl-1">
                                Anda wajib menyetujui Ketentuan Reservasi MEOW Purwokerto sebelum melanjutkan.
                            </p>
                        </div>

                        <!-- Server Validation Error Banner -->
                        <div id="booking-form-error" class="hidden mt-4 p-3.5 rounded-2xl bg-rose-50 border border-rose-200 text-xs text-rose-700 font-medium"></div>

                        <!-- Submit Button -->
                        <div class="pt-4">
                            <button type="submit"
                                    id="btn-submit-booking"
                                    class="w-full py-4 rounded-full bg-[#f97316] hover:bg-[#ea580c] text-white font-extrabold text-base shadow-lg shadow-orange-500/25 hover:shadow-xl hover:-translate-y-0.5 active:scale-95 transition-all flex items-center justify-center gap-2.5 cursor-pointer">
                                <span id="submit-btn-label">Selesaikan &amp; Konfirmasi Reservasi</span>
                                <i data-lucide="arrow-right" class="w-5 h-5"></i>
                            </button>
                        </div>

                    </form>

                </div>

                <!-- Right Column: Live Summary & Clinic Info -->
                <div class="lg:col-span-4 self-start space-y-6">
                    
                    <!-- Live Summary Card (Desktop Only) -->
                    <div class="hidden lg:block bg-white rounded-3xl p-6 border border-stone-200/90 shadow-sm hover:shadow-xl hover-lift reveal-on-scroll transition-all duration-300 space-y-4">
                        <div class="flex items-center justify-between pb-3 border-b border-stone-100">
                            <h4 class="font-bold text-[#131b2e] text-sm">Ringkasan Reservasi</h4>
                            <span class="text-[10px] font-bold text-[#f97316]">Live Preview</span>
                        </div>

                        <div class="space-y-3 text-xs">
                            @foreach($summaryRows as $row)
                            <div class="flex items-start justify-between gap-4">
                                <span class="text-slate-500 shrink-0">{{ $row['label'] }}</span>
                                <span id="summary-{{ $row['key'] }}" data-summary="{{ $row['key'] }}" class="text-right {{ $row['class'] }}">{{ $row['default'] }}</span>
                            </div>
                            @endforeach
                            <div data-summary-row="duration" class="hidden flex items-start justify-between gap-4">
                                <span class="text-slate-500 shrink-0">Durasi Inap:</span>
                                <span id="summary-duration" data-summary="duration" class="text-right font-semibold text-[#f97316]">Durasi: 1 malam</span>
                            </div>
                        </div>

                        <div class="pt-4 border-t border-stone-100">
                            <div class="flex items-baseline justify-between gap-2">
                                <span class="text-xs font-semibold text-stone-600">Estimasi Biaya:</span>
                                <span id="summary-price" data-summary="price" class="text-2xl font-extrabold text-[#f97316] text-right">Rp 65.000</span>
                            </div>
                            <span data-summary="price-note" class="text-[10px] text-stone-400 block mt-1">*Belum termasuk tindakan dokter / obat khusus resep jika diperlukan</span>
                        </div>
                    </div>

                    <!-- Terms & Conditions Note -->
                    <div id="ketentuan-reservasi" class="scroll-mt-24 bg-orange-50/70 rounded-3xl p-6 border border-orange-200/80 space-y-3 hover-lift reveal-on-scroll reveal-delay-1 transition-all duration-300">
                        <div class="flex items-center gap-2 text-[#9d4300] font-bold text-sm">
                            <i data-lucide="info" class="w-4 h-4 text-[#f97316]"></i>
                            <h5>Ketentuan Reservasi MEOW Purwokerto:</h5>
                        </div>
                        <ul class="text-xs text-stone-600 space-y-2 list-disc list-inside leading-relaxed">
                            <li>Khusus <strong>Grooming &amp; Boarding</strong>, anabul tidak dalam kondisi hamil tua atau sakit virus menular (seperti Panleukopenia). Jika anabul sedang sakit, silakan pilih layanan <strong>Dokter Hewan</strong>.</li>
                            <li>Untuk penitipan hotel lebih dari 3 hari, wajib menyertakan buku vaksin.</li>
                            <li>Mohon hadir 10-15 menit sebelum slot waktu reservasi agar penanganan optimal.</li>
                            <li>Pembatalan atau perubahan jadwal mohon konfirmasi via WhatsApp minimal 2 jam sebelumnya.</li>
                        </ul>
                    </div>

                    <!-- Contact & Store Direct Box -->
                    <div class="bg-[#131b2e] text-stone-300 rounded-3xl p-6 space-y-3.5 shadow-md hover-lift reveal-on-scroll reveal-delay-2 transition-all duration-300">
                        <div class="flex items-center gap-2 text-white font-bold text-sm">
                            <i data-lucide="map-pin" class="w-4 h-4 text-[#f97316]"></i>
                            <span>{{ config('store.name') }}</span>
                        </div>
                        <p class="text-xs text-stone-400 leading-relaxed">
                            {{ config('store.address') }}.<br>
                            Buka: <strong>{{ config('store.open_hours') }}</strong>
                        </p>
                        <div class="pt-2 border-t border-stone-800">
                            <a href="https://wa.me/{{ config('store.whatsapp_number') }}?text=Halo%20MEOW%20Pet%20Shop%20Purwokerto,%20saya%20butuh%20bantuan%20reservasi" target="_blank"
                               class="inline-flex items-center gap-2 text-xs font-bold text-orange-400 hover:text-orange-300 transition-colors">
                                <i data-lucide="phone-call" class="w-3.5 h-3.5"></i>
                                <span>WhatsApp: {{ config('store.phone_display') }}</span>
                            </a>
                        </div>
                    </div>

                </div>

            </div>
        </div>
    </section>

    <!-- Pop-up Konfirmasi Reservasi Layanan -->
    <div id="booking-confirm-modal" class="hidden fixed inset-0 z-50 overflow-y-auto" role="dialog" aria-modal="true" aria-labelledby="booking-confirm-title">
        <div data-modal-backdrop class="fixed inset-0 bg-stone-900/60 backdrop-blur-xs" onclick="closeBookingConfirmModal()"></div>
        <div class="relative min-h-screen flex items-center justify-center p-4">
            <div data-modal-panel class="relative z-10 w-full max-w-md bg-white rounded-3xl shadow-2xl border border-stone-200 overflow-hidden">
                <div class="p-5 sm:p-6 border-b border-stone-100 flex items-center gap-3">
                    <div class="w-10 h-10 rounded-2xl bg-orange-100 text-[#f97316] flex items-center justify-center shrink-0">
                        <i data-lucide="calendar-check" class="w-5 h-5"></i>
                    </div>
                    <div class="min-w-0">
                        <h3 id="booking-confirm-title" class="font-extrabold text-[#131b2e] text-base">Konfirmasi Reservasi Layanan</h3>
                        <p class="text-xs text-stone-500">Pastikan data berikut sudah benar sebelum dikirim.</p>
                    </div>
                </div>
                <div class="p-5 sm:p-6 space-y-2.5 text-xs">
                    <div class="flex justify-between gap-3"><span class="text-stone-500 shrink-0">Layanan</span><span id="confirm-bk-service" class="font-bold text-[#131b2e] text-right">-</span></div>
                    <div class="flex justify-between gap-3"><span class="text-stone-500 shrink-0">Paket</span><span id="confirm-bk-package" class="font-bold text-[#131b2e] text-right">-</span></div>
                    <div class="flex justify-between gap-3"><span class="text-stone-500 shrink-0">Anabul</span><span id="confirm-bk-pet" class="font-bold text-[#131b2e] text-right">-</span></div>
                    <div class="flex justify-between gap-3"><span class="text-stone-500 shrink-0">Jadwal</span><span id="confirm-bk-schedule" class="font-bold text-[#131b2e] text-right">-</span></div>
                    <div class="flex justify-between gap-3"><span class="text-stone-500 shrink-0">Antar-Jemput</span><span id="confirm-bk-pickup" class="font-bold text-[#131b2e] text-right">-</span></div>
                    <div class="flex justify-between gap-3"><span class="text-stone-500 shrink-0">Metode Bayar</span><span id="confirm-bk-payment" class="font-bold text-[#f97316] text-right">-</span></div>
                    <div class="pt-2.5 mt-1 border-t border-stone-200 flex justify-between items-baseline gap-3">
                        <span class="font-bold text-stone-700">Estimasi Biaya</span>
                        <span id="confirm-bk-total" class="text-base font-black text-[#f97316] whitespace-nowrap">-</span>
                    </div>
                </div>
                <div class="p-4 sm:px-6 bg-stone-50 border-t border-stone-100 flex flex-col-reverse sm:flex-row gap-2.5">
                    <button type="button"
                            onclick="closeBookingConfirmModal()"
                            class="w-full sm:w-auto flex-1 px-4 py-2.5 rounded-xl border border-stone-200 bg-white hover:bg-stone-100 text-stone-700 font-bold text-xs transition-colors cursor-pointer">
                        Periksa Lagi
                    </button>
                    <button type="button"
                            id="confirm-booking-send-btn"
                            onclick="executeBookingSubmit()"
                            class="w-full sm:w-auto flex-1 px-4 py-2.5 rounded-xl bg-[#f97316] hover:bg-[#ea580c] text-white font-bold text-xs shadow-md shadow-orange-500/20 transition-all inline-flex items-center justify-center gap-1.5 cursor-pointer disabled:opacity-60 disabled:cursor-not-allowed">
                        <span id="confirm-booking-send-label">Ya, Konfirmasi Reservasi</span>
                        <i data-lucide="arrow-right" class="w-3.5 h-3.5"></i>
                    </button>
                </div>
            </div>
        </div>
    </div>

@endsection

@push('scripts')
<script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>
<script>
    let activeServiceType = null;
    const PURWOKERTO_CENTER = [-7.4243, 109.2391];
    let pickupMap = null;
    let pickupMarker = null;
    const STORE_WHATSAPP_NUMBER = @json(config('store.whatsapp_number'));
    const PICKUP_DELIVERY_FEE = {{ (int) $pickupDeliveryFee }};
    const IS_AUTHENTICATED = @json(auth()->check());
    const SHORT_MONTHS_ID = ['Jan', 'Feb', 'Mar', 'Apr', 'Mei', 'Jun', 'Jul', 'Agu', 'Sep', 'Okt', 'Nov', 'Des'];

    function formatDateIndonesian(dateStr) {
        if (!dateStr || typeof dateStr !== 'string') return '';
        const match = dateStr.trim().match(/^(\d{4})-(\d{2})-(\d{2})$/);
        if (!match) return dateStr;

        const year = match[1];
        const monthIndex = parseInt(match[2], 10) - 1;
        const day = parseInt(match[3], 10);
        if (monthIndex < 0 || monthIndex > 11 || Number.isNaN(day)) return dateStr;

        return `${day} ${SHORT_MONTHS_ID[monthIndex]} ${year}`;
    }

    function formatSlotTimeLabel(slotValue) {
        if (!slotValue) return '';
        const activeBtn = document.querySelector(`.time-slot-btn[data-slot-value="${CSS.escape(slotValue)}"]`);
        if (activeBtn && activeBtn.dataset.slotTime) {
            return activeBtn.dataset.slotTime;
        }
        const match = String(slotValue).match(/(\d{2}:\d{2}\s*WIB)/i);
        return match ? match[1].toUpperCase() : slotValue;
    }

    function addDaysToIsoDate(dateStr, days) {
        if (!dateStr) return '';
        const date = new Date(dateStr + 'T00:00:00');
        if (Number.isNaN(date.getTime())) return '';
        date.setDate(date.getDate() + days);
        const y = date.getFullYear();
        const m = String(date.getMonth() + 1).padStart(2, '0');
        const d = String(date.getDate()).padStart(2, '0');
        return `${y}-${m}-${d}`;
    }

    function syncCheckoutMinAndValue() {
        const checkinVal = document.getElementById('booking_date')?.value || '';
        const checkoutInput = document.getElementById('checkout_date');
        if (!checkoutInput || !checkinVal) return;

        const minCheckout = addDaysToIsoDate(checkinVal, 1);
        checkoutInput.min = minCheckout;
        if (!checkoutInput.value || checkoutInput.value <= checkinVal) {
            checkoutInput.value = minCheckout;
        }
    }

    function handleCheckinDateChange() {
        syncCheckoutMinAndValue();
        renderTimeSlotsForDate();
        updateHotelRoomAvailability();
    }

    function handleCheckoutDateChange() {
        calculateSummary();
        updateHotelRoomAvailability();
    }

    const SERVER_TODAY_WIB = @json($todayIso);
    const SERVER_MINUTES_WIB = {{ (int) $currentMinutesWib }};
    const HOTEL_ROOM_INVENTORY = @json($hotelRoomInventory);
    const ACTIVE_STAY_RANGES = @json($activeStayRanges);
    const BOOKING_DRAFT_KEY = 'meow_booking_draft_v1';
    let bookingDraftInitialized = false;
    let isRestoringBookingDraft = false;

    function collectBookingDraftData() {
        return {
            service_type: document.querySelector('input[name="service_type"]:checked')?.value || 'grooming',
            selected_grooming_package: document.querySelector('input[name="selected_grooming_package"]:checked')?.value || '',
            selected_vet_package: document.querySelector('input[name="selected_vet_package"]:checked')?.value || '',
            selected_hotel_package: document.querySelector('input[name="selected_hotel_package"]:checked')?.value || '',
            pickup_service: !!document.getElementById('pickup_service')?.checked,
            pickup_address: document.getElementById('pickup_address')?.value || '',
            pickup_maps_link: document.getElementById('pickup_maps_link')?.value || '',
            pickup_landmark: document.getElementById('pickup_landmark')?.value || '',
            pet_name: document.getElementById('pet_name')?.value || '',
            pet_type: document.querySelector('input[name="pet_type"]:checked')?.value || 'kucing',
            pet_breed: document.getElementById('pet_breed')?.value || '',
            pet_age: document.getElementById('pet_age')?.value || '',
            pet_weight: document.getElementById('pet_weight')?.value || '',
            booking_date: document.getElementById('booking_date')?.value || '',
            check_out_date: document.getElementById('checkout_date')?.value || '',
            booking_slot: document.getElementById('booking_slot')?.value || '',
            owner_name: document.getElementById('owner_name')?.value || '',
            owner_phone: document.getElementById('owner_phone')?.value || '',
            notes: document.getElementById('notes')?.value || '',
            payment_method: document.querySelector('input[name="payment_method"]:checked')?.value || 'pay_on_site'
        };
    }

    function hasMeaningfulBookingDraft(draft) {
        if (!draft || typeof draft !== 'object') return false;
        return !!(
            (draft.pet_name && draft.pet_name.trim()) ||
            (draft.pet_breed && draft.pet_breed.trim()) ||
            (draft.pet_age && draft.pet_age.trim()) ||
            (draft.pet_weight && String(draft.pet_weight).trim()) ||
            (draft.owner_name && draft.owner_name.trim()) ||
            (draft.owner_phone && draft.owner_phone.trim()) ||
            (draft.notes && draft.notes.trim()) ||
            (draft.pickup_address && draft.pickup_address.trim()) ||
            (draft.pickup_landmark && draft.pickup_landmark.trim()) ||
            draft.pickup_service ||
            (draft.service_type && draft.service_type !== 'grooming') ||
            (draft.pet_type && draft.pet_type !== 'kucing') ||
            (draft.payment_method && draft.payment_method !== 'pay_on_site')
        );
    }

    function saveBookingDraft() {
        if (!bookingDraftInitialized || isRestoringBookingDraft) return;
        try {
            const data = collectBookingDraftData();
            if (hasMeaningfulBookingDraft(data)) {
                localStorage.setItem(BOOKING_DRAFT_KEY, JSON.stringify(data));
            }
        } catch (e) {
            console.warn('Unable to save booking draft:', e);
        }
    }

    function clearBookingDraft() {
        try {
            localStorage.removeItem(BOOKING_DRAFT_KEY);
        } catch (e) {}
        document.getElementById('booking-draft-banner')?.classList.add('hidden');
    }

    function restoreBookingDraft(todayIso) {
        let draft = null;
        try {
            const raw = localStorage.getItem(BOOKING_DRAFT_KEY);
            draft = raw ? JSON.parse(raw) : null;
        } catch (e) {
            return false;
        }
        if (!hasMeaningfulBookingDraft(draft)) return false;

        isRestoringBookingDraft = true;
        try {
            if (draft.service_type) {
                const srvRadio = document.querySelector(`input[name="service_type"][value="${CSS.escape(draft.service_type)}"]`);
                if (srvRadio) srvRadio.checked = true;
            }
            if (draft.selected_grooming_package) {
                const g = document.querySelector(`input[name="selected_grooming_package"][value="${CSS.escape(String(draft.selected_grooming_package))}"]`);
                if (g) g.checked = true;
            }
            if (draft.selected_vet_package) {
                const v = document.querySelector(`input[name="selected_vet_package"][value="${CSS.escape(String(draft.selected_vet_package))}"]`);
                if (v) v.checked = true;
            }
            if (draft.selected_hotel_package) {
                const h = document.querySelector(`input[name="selected_hotel_package"][value="${CSS.escape(String(draft.selected_hotel_package))}"]`);
                if (h) h.checked = true;
            }

            const setVal = (id, val) => {
                const el = document.getElementById(id);
                if (el && typeof val === 'string') el.value = val;
            };
            setVal('pet_name', draft.pet_name);
            setVal('pet_breed', draft.pet_breed);
            setVal('pet_age', draft.pet_age);
            setVal('pet_weight', draft.pet_weight !== undefined && draft.pet_weight !== null ? String(draft.pet_weight) : '');
            setVal('owner_name', draft.owner_name);
            setVal('owner_phone', draft.owner_phone);
            setVal('notes', draft.notes);
            setVal('pickup_address', draft.pickup_address);
            setVal('pickup_landmark', draft.pickup_landmark);
            setVal('pickup_maps_link', draft.pickup_maps_link);

            if (draft.pet_type) {
                selectPetType(draft.pet_type);
            }
            if (draft.booking_date && draft.booking_date >= todayIso) {
                setVal('booking_date', draft.booking_date);
            }
            const effectiveCheckin = document.getElementById('booking_date')?.value || todayIso;
            if (draft.check_out_date && draft.check_out_date > effectiveCheckin) {
                setVal('checkout_date', draft.check_out_date);
            }
            if (draft.booking_slot) {
                setVal('booking_slot', draft.booking_slot);
            }
            const pickupCheckbox = document.getElementById('pickup_service');
            if (pickupCheckbox) {
                pickupCheckbox.checked = !!draft.pickup_service;
            }
            if (draft.payment_method) {
                const payRadio = document.querySelector(`input[name="payment_method"][value="${CSS.escape(draft.payment_method)}"]`);
                if (payRadio) payRadio.checked = true;
            }

            document.getElementById('booking-draft-banner')?.classList.remove('hidden');
            return true;
        } finally {
            isRestoringBookingDraft = false;
        }
    }

    function resetBookingDraft() {
        clearBookingDraft();
        const form = document.getElementById('booking-form');
        if (form) form.reset();

        const nowWib = getCurrentWibDateAndMinutes();
        const today = nowWib.date;
        const dateInput = document.getElementById('booking_date');
        if (dateInput) {
            const slotButtons = Array.from(document.querySelectorAll('.time-slot-btn'));
            const bookedToday = Array.isArray(BOOKED_SLOTS_BY_DATE[today]) ? BOOKED_SLOTS_BY_DATE[today] : [];
            const hasAnyOpenToday = slotButtons.some(b => {
                const val = b.dataset.slotValue || '';
                const mins = parseInt(b.dataset.slotMinutes || '0', 10);
                return !bookedToday.includes(val) && !isSlotPastForDate(today, mins);
            });
            dateInput.value = hasAnyOpenToday ? today : addDaysToIsoDate(today, 1);
        }
        const mapsInput = document.getElementById('pickup_maps_link');
        if (mapsInput) mapsInput.value = '';
        const termsCheckbox = document.getElementById('terms_accepted');
        if (termsCheckbox) termsCheckbox.checked = false;

        selectPetType('kucing');
        syncCheckoutMinAndValue();
        togglePickupField();
        renderTimeSlotsForDate();
        updateFormContext(true);
        selectPaymentMethod('pay_on_site');
        syncPackageCards();
        updateHotelRoomAvailability();
        toggleTermsValidationState();
        calculateSummary();
        clearFormError();
    }

    function getCurrentWibDateAndMinutes() {
        try {
            const now = new Date();
            const dateStr = new Intl.DateTimeFormat('en-CA', {
                timeZone: 'Asia/Jakarta',
                year: 'numeric',
                month: '2-digit',
                day: '2-digit'
            }).format(now);
            const parts = new Intl.DateTimeFormat('en-GB', {
                timeZone: 'Asia/Jakarta',
                hour: '2-digit',
                minute: '2-digit',
                hour12: false
            }).formatToParts(now);
            const hour = parseInt(parts.find(p => p.type === 'hour')?.value || '0', 10);
            const minute = parseInt(parts.find(p => p.type === 'minute')?.value || '0', 10);
            return {
                date: dateStr || SERVER_TODAY_WIB,
                minutes: Number.isNaN(hour) || Number.isNaN(minute) ? SERVER_MINUTES_WIB : (hour * 60) + minute
            };
        } catch (e) {
            return { date: SERVER_TODAY_WIB, minutes: SERVER_MINUTES_WIB };
        }
    }

    function isSlotPastForDate(dateVal, slotMinutes) {
        if (!dateVal) return false;
        const nowWib = getCurrentWibDateAndMinutes();
        if (dateVal < nowWib.date) return true;
        if (dateVal > nowWib.date) return false;
        return Number(slotMinutes) <= nowWib.minutes;
    }

    function computeAvailableHotelRooms(checkinDate, checkoutDate) {
        const total = Number(HOTEL_ROOM_INVENTORY.total || 0);
        const totalVip = Number(HOTEL_ROOM_INVENTORY.vip || 0);
        const totalStd = Number(HOTEL_ROOM_INVENTORY.standard || 0);

        if (total <= 0) {
            return { total: 0, available: 0, vipAvailable: 0, vipTotal: 0, stdAvailable: 0, stdTotal: 0 };
        }

        const effectiveStart = checkinDate || SERVER_TODAY_WIB;
        const effectiveEnd = checkoutDate && checkoutDate > effectiveStart
            ? checkoutDate
            : addDaysToIsoDate(effectiveStart, 1);

        let occupiedVip = 0;
        let occupiedStd = 0;
        ACTIVE_STAY_RANGES.forEach(range => {
            if (!range.start || !range.end) return;
            if (range.start < effectiveEnd && range.end > effectiveStart) {
                if (range.tier === 'vip') {
                    occupiedVip++;
                } else {
                    occupiedStd++;
                }
            }
        });

        const totalOccupied = occupiedVip + occupiedStd;
        const available = Math.max(0, total - totalOccupied);
        const vipAvailable = Math.max(0, totalVip - occupiedVip);
        const stdAvailable = Math.max(0, totalStd - occupiedStd);

        return { total, available, vipAvailable, vipTotal: totalVip, stdAvailable, stdTotal: totalStd };
    }

    function updateHotelRoomAvailability() {
        const banner = document.getElementById('hotel-room-availability-banner');
        const textEl = document.getElementById('hotel-room-availability-text');
        const detailEl = document.getElementById('hotel-room-availability-detail');
        if (!banner || !textEl || !detailEl) return;

        const selectedService = document.querySelector('input[name="service_type"]:checked')?.value || 'grooming';
        const isStayService = selectedService === 'hotel' || selectedService === 'combo';
        if (!isStayService) {
            banner.classList.add('hidden');
            return;
        }

        const checkinDate = document.getElementById('booking_date')?.value || SERVER_TODAY_WIB;
        const checkoutDate = document.getElementById('checkout_date')?.value || addDaysToIsoDate(checkinDate, 1);
        const stats = computeAvailableHotelRooms(checkinDate, checkoutDate);
        const rangeLabel = `${formatDateIndonesian(checkinDate)} - ${formatDateIndonesian(checkoutDate)}`;

        banner.classList.remove('hidden', 'bg-emerald-50', 'border-emerald-200', 'text-emerald-800', 'bg-amber-50', 'border-amber-200', 'text-amber-900', 'bg-rose-50', 'border-rose-200', 'text-rose-800');

        if (stats.total === 0) {
            banner.classList.add('bg-amber-50', 'border-amber-200', 'text-amber-900');
            textEl.textContent = 'Ketersediaan kandang akan dikonfirmasi oleh admin via WhatsApp.';
            detailEl.textContent = '';
            return;
        }

        if (stats.available === 0) {
            banner.classList.add('bg-rose-50', 'border-rose-200', 'text-rose-800');
            textEl.textContent = `Kandang penuh untuk ${rangeLabel} (0 dari ${stats.total} tersedia).`;
            detailEl.textContent = 'Silakan pilih tanggal lain';
        } else if (stats.available <= 2) {
            banner.classList.add('bg-amber-50', 'border-amber-200', 'text-amber-900');
            textEl.textContent = `Segera pesan! Sisa ${stats.available} dari ${stats.total} kandang (${rangeLabel})`;
            detailEl.textContent = `VIP: ${stats.vipAvailable}/${stats.vipTotal} • Standard: ${stats.stdAvailable}/${stats.stdTotal}`;
        } else {
            banner.classList.add('bg-emerald-50', 'border-emerald-200', 'text-emerald-800');
            textEl.textContent = `Kandang Tersedia (${rangeLabel}): ${stats.available} dari ${stats.total} kandang kosong`;
            detailEl.textContent = `VIP: ${stats.vipAvailable}/${stats.vipTotal} • Standard: ${stats.stdAvailable}/${stats.stdTotal}`;
        }
    }

    document.addEventListener('DOMContentLoaded', function() {
        const nowWib = getCurrentWibDateAndMinutes();
        const today = nowWib.date;
        const dateInput = document.getElementById('booking_date');
        if (dateInput) {
            dateInput.min = today;
            const slotButtons = Array.from(document.querySelectorAll('.time-slot-btn'));
            const bookedToday = Array.isArray(BOOKED_SLOTS_BY_DATE[today]) ? BOOKED_SLOTS_BY_DATE[today] : [];
            const hasAnyOpenToday = slotButtons.some(b => {
                const val = b.dataset.slotValue || '';
                const mins = parseInt(b.dataset.slotMinutes || '0', 10);
                return !bookedToday.includes(val) && !isSlotPastForDate(today, mins);
            });
            dateInput.value = hasAnyOpenToday ? today : addDaysToIsoDate(today, 1);
        }

        restoreBookingDraft(today);
        syncCheckoutMinAndValue();
        togglePickupField();
        renderTimeSlotsForDate();
        updateFormContext(false);
        selectPaymentMethod(document.querySelector('input[name="payment_method"]:checked')?.value || 'pay_on_site');
        syncPackageCards();
        updateHotelRoomAvailability();
        calculateSummary();

        const restoredMapsLink = document.getElementById('pickup_maps_link')?.value || '';
        const restoredCoordMatch = restoredMapsLink.match(/q=([-+]?\d+(?:\.\d+)?),([-+]?\d+(?:\.\d+)?)/);
        if (restoredCoordMatch && document.getElementById('pickup_service')?.checked) {
            setTimeout(() => {
                setPickupCoordinates(restoredCoordMatch[1], restoredCoordMatch[2], { zoom: 16, reverseGeocode: false });
            }, 250);
        }

        bookingDraftInitialized = true;
        const bookingForm = document.getElementById('booking-form');
        if (bookingForm) {
            bookingForm.addEventListener('input', saveBookingDraft);
            bookingForm.addEventListener('change', saveBookingDraft);
        }

        document.addEventListener('keydown', function (e) {
            if (e.key === 'Escape') {
                closeBookingConfirmModal();
            }
        });

        if (window.createLucideIcons) {
            window.createLucideIcons();
        }
    });

    const BOOKED_SLOTS_BY_DATE = @json($bookedSlotsByDate);
    const PAYMENT_INFO_MESSAGES = {
        qris: 'Kode QRIS resmi MEOW Petshop & Care dapat dipindai di kasir atau akan muncul pada halaman konfirmasi & pesan WhatsApp setelah Anda menyelesaikan reservasi.',
        transfer: 'Nomor rekening resmi MEOW Petshop & Care dan panduan pengiriman bukti transfer akan ditampilkan di halaman konfirmasi berikutnya serta dikirimkan melalui WhatsApp.',
        pay_on_site: 'Pembayaran dilakukan langsung di meja kasir MEOW Petshop & Care saat kedatangan atau setelah layanan selesai.',
        pay_on_site_pickup: 'Pembayaran dapat dilakukan tunai kepada petugas saat penjemputan/pengantaran anabul (termasuk biaya antar-jemput sesuai konfirmasi admin), atau pilih QRIS / Transfer Bank.'
    };
    const PET_BREED_CONFIG = {
        kucing: {
            placeholder: 'Contoh: Persia, Domestik/Kampung, British Shorthair',
            options: ['Persia / Peaknose', 'Domestik / Kampung', 'British Shorthair', 'Anggora / Mix Domestic', 'Maine Coon', 'Ragdoll', 'Scottish Fold']
        },
        anjing: {
            placeholder: 'Contoh: Golden Retriever, Pomeranian, Poodle',
            options: ['Golden Retriever', 'Pomeranian', 'Poodle', 'Shih Tzu', 'Corgi', 'Beagle', 'Chihuahua', 'Siberian Husky']
        }
    };

    const ACTIVE_CARD_CLASSES = ['border-2', 'border-orange-500', 'bg-orange-50/40', 'ring-1', 'ring-orange-500/20'];
    const DEFAULT_CARD_CLASSES = ['border', 'border-slate-200', 'bg-white', 'hover:border-orange-300'];

    function applyOptionCardState(card, isSelected) {
        if (!card) return;

        if (isSelected) {
            card.classList.remove(...DEFAULT_CARD_CLASSES);
            card.classList.add(...ACTIVE_CARD_CLASSES);
        } else {
            card.classList.remove(...ACTIVE_CARD_CLASSES);
            card.classList.add(...DEFAULT_CARD_CLASSES);
        }

        const indicator = card.querySelector('.selection-indicator');
        const checkIcon = card.querySelector('.selection-check');
        if (indicator) {
            if (isSelected) {
                indicator.classList.remove('border-slate-300', 'bg-white');
                indicator.classList.add('bg-orange-500', 'border', 'border-orange-500', 'text-white');
            } else {
                indicator.classList.remove('bg-orange-500', 'border-orange-500', 'text-white');
                indicator.classList.add('border', 'border-slate-300', 'bg-white');
            }
        }
        if (checkIcon) {
            checkIcon.classList.toggle('hidden', !isSelected);
        }
    }

    function syncPackageCards() {
        document.querySelectorAll('.package-option').forEach(label => {
            const input = label.querySelector('input[type="radio"]');
            applyOptionCardState(label, !!(input && input.checked));
        });
    }

    function selectPetType(type) {
        const input = document.querySelector(`input[name="pet_type"][value="${type}"]`);
        if (input) {
            input.checked = true;
        }

        document.querySelectorAll('.pet-type-pill').forEach(label => {
            const radio = label.querySelector('input[name="pet_type"]');
            const isSelected = !!(radio && radio.checked);
            if (isSelected) {
                label.classList.remove('border', 'border-slate-200', 'bg-white', 'text-slate-700', 'hover:border-orange-300');
                label.classList.add('border-2', 'border-orange-500', 'bg-orange-50/40', 'text-orange-700', 'font-semibold', 'ring-1', 'ring-orange-500/20');
            } else {
                label.classList.remove('border-2', 'border-orange-500', 'bg-orange-50/40', 'text-orange-700', 'font-semibold', 'ring-1', 'ring-orange-500/20');
                label.classList.add('border', 'border-slate-200', 'bg-white', 'text-slate-700', 'hover:border-orange-300');
            }
        });

        const breedInput = document.getElementById('pet_breed');
        const breedDatalist = document.getElementById('pet-breed-suggestions');
        const config = PET_BREED_CONFIG[type] || PET_BREED_CONFIG.kucing;
        if (breedInput) {
            breedInput.placeholder = config.placeholder;
        }
        if (breedDatalist) {
            breedDatalist.innerHTML = '';
            config.options.forEach(opt => {
                const optionEl = document.createElement('option');
                optionEl.value = opt;
                breedDatalist.appendChild(optionEl);
            });
        }

        calculateSummary();
    }

    function renderTimeSlotsForDate() {
        const dateVal = document.getElementById('booking_date')?.value || '';
        const slotInput = document.getElementById('booking_slot');
        const bookedForDate = Array.isArray(BOOKED_SLOTS_BY_DATE[dateVal]) ? BOOKED_SLOTS_BY_DATE[dateVal] : [];
        const buttons = Array.from(document.querySelectorAll('.time-slot-btn'));
        const fullNotice = document.getElementById('slots-full-notice');

        const isUnavailable = (btn) => {
            const val = btn.dataset.slotValue || '';
            const mins = parseInt(btn.dataset.slotMinutes || '0', 10);
            return bookedForDate.includes(val) || isSlotPastForDate(dateVal, mins);
        };

        let currentVal = slotInput ? slotInput.value : '';
        const currentIsValid = currentVal && buttons.some(b => b.dataset.slotValue === currentVal && !isUnavailable(b));

        if (!currentIsValid) {
            const firstAvailable = buttons.find(b => !isUnavailable(b));
            currentVal = firstAvailable ? firstAvailable.dataset.slotValue : '';
            if (slotInput) {
                slotInput.value = currentVal;
            }
        }

        let availableCount = 0;
        buttons.forEach(btn => {
            const slotVal = btn.dataset.slotValue || '';
            const slotMins = parseInt(btn.dataset.slotMinutes || '0', 10);
            const isBooked = bookedForDate.includes(slotVal);
            const isPast = !isBooked && isSlotPastForDate(dateVal, slotMins);
            const isDisabled = isBooked || isPast;
            const isSelected = !isDisabled && slotVal === currentVal;
            const statusEl = btn.querySelector('.slot-status');

            btn.disabled = isDisabled;
            if (!isDisabled) {
                availableCount++;
            }

            btn.className = 'time-slot-btn relative flex flex-col items-start justify-between p-3 rounded-2xl text-left transition ' + (
                isDisabled
                    ? 'border border-slate-200 bg-slate-100 text-slate-400 cursor-not-allowed'
                    : (isSelected
                        ? 'border-2 border-orange-500 bg-orange-50/40 text-orange-700 font-semibold cursor-pointer'
                        : 'border border-slate-200 bg-white hover:border-orange-300 text-[#131b2e] cursor-pointer')
            );

            if (statusEl) {
                statusEl.textContent = isBooked ? 'Penuh' : (isPast ? 'Sudah Lewat' : 'Tersedia');
                statusEl.className = 'slot-status text-[10px] font-semibold mt-1 ' + (isDisabled ? 'text-slate-400' : 'text-emerald-600');
            }
        });

        if (fullNotice) {
            fullNotice.classList.toggle('hidden', availableCount > 0);
        }

        calculateSummary();
    }

    function selectTimeSlot(slotValue) {
        const btn = document.querySelector(`.time-slot-btn[data-slot-value="${slotValue}"]`);
        if (!btn || btn.disabled) return;

        const slotInput = document.getElementById('booking_slot');
        if (slotInput) {
            slotInput.value = slotValue;
        }
        renderTimeSlotsForDate();
    }

    function showPickupMapFeedback(message, type = 'info') {
        const el = document.getElementById('pickup-map-feedback');
        if (!el) return;

        if (!message) {
            el.textContent = '';
            el.className = 'hidden text-[11px] font-medium rounded-xl px-3 py-2';
            return;
        }

        const palette = {
            info: 'bg-orange-50 text-amber-900 border border-orange-200',
            success: 'bg-emerald-50 text-emerald-800 border border-emerald-200',
            error: 'bg-rose-50 text-rose-700 border border-rose-200'
        };

        el.textContent = message;
        el.className = `text-[11px] font-medium rounded-xl px-3 py-2 ${palette[type] || palette.info}`;
    }

    async function reverseGeocodePickupAddress(lat, lng) {
        const addressInput = document.getElementById('pickup_address');
        if (!addressInput) return;

        showPickupMapFeedback('Mengambil alamat lengkap dari titik peta...', 'info');

        try {
            const url = `https://nominatim.openstreetmap.org/reverse?format=jsonv2&lat=${encodeURIComponent(lat)}&lon=${encodeURIComponent(lng)}&accept-language=id`;
            const response = await fetch(url, {
                headers: {
                    'Accept': 'application/json'
                }
            });

            if (!response.ok) {
                throw new Error(`HTTP ${response.status}`);
            }

            const data = await response.json();
            if (data && data.display_name) {
                addressInput.value = data.display_name;
                showPickupMapFeedback('Alamat lengkap berhasil diisi otomatis dari peta. Silakan tambahkan detail nomor rumah jika perlu.', 'success');
            } else {
                showPickupMapFeedback('Alamat tidak terdeteksi otomatis. Silakan lengkapi alamat penjemputan secara manual.', 'info');
            }
        } catch (err) {
            console.error('Nominatim reverse geocode error:', err);
            showPickupMapFeedback('Gagal mengambil alamat otomatis dari peta. Silakan ketik alamat penjemputan secara manual.', 'error');
        }
    }

    function setPickupCoordinates(lat, lng, options = {}) {
        const numericLat = Number(lat);
        const numericLng = Number(lng);
        if (Number.isNaN(numericLat) || Number.isNaN(numericLng)) return;

        const latFixed = numericLat.toFixed(6);
        const lngFixed = numericLng.toFixed(6);
        const mapsUrl = `https://www.google.com/maps?q=${latFixed},${lngFixed}`;

        if (pickupMarker) {
            pickupMarker.setLatLng([numericLat, numericLng]);
        }
        if (pickupMap && options.zoom) {
            pickupMap.setView([numericLat, numericLng], options.zoom);
        } else if (pickupMap && options.pan) {
            pickupMap.panTo([numericLat, numericLng]);
        }

        const mapsInput = document.getElementById('pickup_maps_link');
        if (mapsInput) {
            mapsInput.value = mapsUrl;
        }

        if (options.reverseGeocode !== false) {
            reverseGeocodePickupAddress(latFixed, lngFixed);
        }
        saveBookingDraft();
    }

    function initPickupMap() {
        const mapContainer = document.getElementById('pickup-map');
        if (!mapContainer) return;

        if (typeof L === 'undefined') {
            showPickupMapFeedback('Peta interaktif belum dapat dimuat (periksa koneksi internet Anda). Anda tetap dapat mengisi alamat dan patokan secara manual.', 'error');
            return;
        }

        if (pickupMap) {
            setTimeout(() => pickupMap.invalidateSize(), 150);
            return;
        }

        pickupMap = L.map(mapContainer, {
            center: PURWOKERTO_CENTER,
            zoom: 14
        });

        L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
            maxZoom: 19,
            attribution: '&copy; OpenStreetMap contributors'
        }).addTo(pickupMap);

        pickupMarker = L.marker(PURWOKERTO_CENTER, { draggable: true }).addTo(pickupMap);

        pickupMarker.on('dragend', function (event) {
            const pos = event.target.getLatLng();
            setPickupCoordinates(pos.lat, pos.lng);
        });

        pickupMap.on('click', function (event) {
            setPickupCoordinates(event.latlng.lat, event.latlng.lng, { pan: true });
        });

        setTimeout(() => {
            if (pickupMap) {
                pickupMap.invalidateSize();
            }
        }, 150);
    }

    function useCurrentPickupLocation() {
        const gpsBtn = document.getElementById('pickup-gps-btn');
        const gpsLabel = document.getElementById('pickup-gps-btn-label');

        if (!navigator.geolocation) {
            showPickupMapFeedback('Browser atau perangkat Anda tidak mendukung akses lokasi GPS. Silakan tandai titik langsung pada peta.', 'error');
            return;
        }

        initPickupMap();
        if (gpsBtn) gpsBtn.disabled = true;
        if (gpsLabel) gpsLabel.textContent = 'Mengambil Lokasi...';
        showPickupMapFeedback('Sedang mendeteksi koordinat lokasi Anda saat ini...', 'info');

        navigator.geolocation.getCurrentPosition(
            function (position) {
                if (gpsBtn) gpsBtn.disabled = false;
                if (gpsLabel) gpsLabel.textContent = 'Gunakan Lokasi Saya (GPS)';
                setPickupCoordinates(position.coords.latitude, position.coords.longitude, { zoom: 16 });
            },
            function (error) {
                if (gpsBtn) gpsBtn.disabled = false;
                if (gpsLabel) gpsLabel.textContent = 'Gunakan Lokasi Saya (GPS)';

                let message = 'Gagal mengambil lokasi GPS. Silakan tandai titik langsung pada peta.';
                if (error && error.code === error.PERMISSION_DENIED) {
                    message = 'Izin akses lokasi ditolak oleh browser. Aktifkan izin lokasi atau tandai titik langsung pada peta.';
                } else if (error && error.code === error.POSITION_UNAVAILABLE) {
                    message = 'Informasi lokasi tidak tersedia saat ini. Silakan geser pin langsung pada peta.';
                } else if (error && error.code === error.TIMEOUT) {
                    message = 'Permintaan lokasi GPS melebihi batas waktu. Coba lagi atau klik titik pada peta.';
                }
                showPickupMapFeedback(message, 'error');
            },
            {
                enableHighAccuracy: true,
                timeout: 10000,
                maximumAge: 60000
            }
        );
    }

    function syncPayOnSiteLabels() {
        const isPickup = !!document.getElementById('pickup_service')?.checked;
        const titleEl = document.getElementById('pay-on-site-title');
        const descEl = document.getElementById('pay-on-site-desc');
        if (titleEl) {
            titleEl.textContent = isPickup ? 'Bayar ke Petugas / Kasir' : 'Bayar di Kasir';
        }
        if (descEl) {
            descEl.textContent = isPickup
                ? 'Bayar tunai saat penjemputan/pengantaran anabul, atau saat melunasi di toko.'
                : 'Bayar saat kedatangan / selesai treatment di toko MEOW.';
        }

        const currentMethod = document.querySelector('input[name="payment_method"]:checked')?.value || 'pay_on_site';
        const paymentInfoText = document.getElementById('payment-info-text');
        const loginNotice = document.getElementById('payment-login-notice');
        const requiresLogin = !IS_AUTHENTICATED && currentMethod !== 'pay_on_site';
        if (paymentInfoText) {
            const key = currentMethod === 'pay_on_site' && isPickup ? 'pay_on_site_pickup' : currentMethod;
            const baseText = PAYMENT_INFO_MESSAGES[key] || PAYMENT_INFO_MESSAGES.pay_on_site;
            paymentInfoText.textContent = requiresLogin
                ? `${baseText} Metode ini wajib login agar Anda dapat mengunggah bukti pembayaran dan memantau verifikasi.`
                : baseText;
        }
        if (loginNotice) {
            loginNotice.classList.toggle('hidden', !requiresLogin);
        }
    }

    function togglePickupField() {
        const isPickup = document.getElementById('pickup_service').checked;
        const pickupWrapper = document.getElementById('pickup-address-wrapper');
        const pickupAddressInput = document.getElementById('pickup_address');

        if (isPickup) {
            pickupWrapper.classList.remove('hidden');
            if (pickupAddressInput) {
                pickupAddressInput.required = true;
            }
            initPickupMap();
            setTimeout(() => {
                if (pickupMap) {
                    pickupMap.invalidateSize();
                }
            }, 150);
        } else {
            pickupWrapper.classList.add('hidden');
            if (pickupAddressInput) {
                pickupAddressInput.required = false;
            }
        }

        syncPayOnSiteLabels();
        calculateSummary();
    }

    function resetPackageSelectionsForService(selectedService) {
        const selectorsToReset = [];
        if (selectedService === 'grooming' || selectedService === 'combo') {
            selectorsToReset.push('input[name="selected_grooming_package"]');
        }
        if (selectedService === 'vet') {
            selectorsToReset.push('input[name="selected_vet_package"]');
        }
        if (selectedService === 'hotel' || selectedService === 'combo') {
            selectorsToReset.push('input[name="selected_hotel_package"]');
        }

        selectorsToReset.forEach(selector => {
            const firstInput = document.querySelector(selector);
            if (firstInput) {
                firstInput.checked = true;
            }
        });
    }

    function selectService(serviceType) {
        const input = document.querySelector(`input[name="service_type"][value="${serviceType}"]`);
        if (input) {
            input.checked = true;
        }
        updateFormContext(true);
    }

    function updateFormContext(resetPackages = true) {
        const selectedServiceInput = document.querySelector('input[name="service_type"]:checked');
        const selectedService = selectedServiceInput ? selectedServiceInput.value : 'grooming';
        const isStayService = selectedService === 'hotel' || selectedService === 'combo';
        const groomingContainer = document.getElementById('grooming-packages-container');
        const vetContainer = document.getElementById('vet-packages-container');
        const hotelContainer = document.getElementById('hotel-packages-container');
        const checkoutWrapper = document.getElementById('checkout-date-wrapper');
        const checkoutInput = document.getElementById('checkout_date');

        if (resetPackages && activeServiceType !== null && activeServiceType !== selectedService) {
            resetPackageSelectionsForService(selectedService);
        }
        activeServiceType = selectedService;

        document.querySelectorAll('.service-radio').forEach(label => {
            const input = label.querySelector('input');
            applyOptionCardState(label, !!(input && input.checked));
        });

        if (groomingContainer) groomingContainer.classList.toggle('hidden', selectedService !== 'grooming' && selectedService !== 'combo');
        if (vetContainer) vetContainer.classList.toggle('hidden', selectedService !== 'vet');
        if (hotelContainer) hotelContainer.classList.toggle('hidden', !isStayService);
        if (checkoutWrapper) checkoutWrapper.classList.toggle('hidden', !isStayService);

        if (checkoutInput) {
            checkoutInput.required = isStayService;
            if (isStayService) {
                syncCheckoutMinAndValue();
            }
        }

        const termsTextEl = document.getElementById('terms-consent-text');
        if (termsTextEl) {
            if (selectedService === 'vet') {
                termsTextEl.textContent = 'Saya telah menginformasikan kondisi/keluhan kesehatan anabul dengan jujur untuk keperluan pemeriksaan medis, serta telah membaca dan menyetujui';
            } else {
                termsTextEl.textContent = 'Saya menyatakan anabul dalam kondisi sehat sesuai syarat, serta telah membaca dan menyetujui';
            }
        }

        syncPackageCards();
        updateHotelRoomAvailability();
        calculateSummary();

        if (window.createLucideIcons) {
            window.createLucideIcons();
        }
        if (window.initScrollReveal) {
            window.initScrollReveal();
        }
    }

    function selectPaymentMethod(method) {
        const input = document.querySelector(`input[name="payment_method"][value="${method}"]`);
        if (input) {
            input.checked = true;
        }

        const cards = [
            { id: 'card-pay-on-site', key: 'pay_on_site' },
            { id: 'card-qris', key: 'qris' },
            { id: 'card-transfer', key: 'transfer' }
        ];

        cards.forEach(item => {
            const card = document.getElementById(item.id);
            if (!card) return;

            const isSelected = item.key === method;
            applyOptionCardState(card, isSelected);

            const iconBox = card.querySelector('.payment-icon');
            if (iconBox) {
                if (isSelected) {
                    iconBox.classList.remove('bg-stone-100', 'text-stone-600');
                    iconBox.classList.add('bg-orange-100', 'text-[#f97316]');
                } else {
                    iconBox.classList.remove('bg-orange-100', 'text-[#f97316]');
                    iconBox.classList.add('bg-stone-100', 'text-stone-600');
                }
            }
        });

        syncPayOnSiteLabels();

        const submitBtnLabel = document.getElementById('submit-btn-label');
        if (submitBtnLabel) {
            if (method === 'pay_on_site') {
                submitBtnLabel.innerText = 'Kirim & Konfirmasi Reservasi via WhatsApp';
            } else {
                submitBtnLabel.innerText = 'Lanjut ke Pembayaran & Upload Bukti';
            }
        }

        calculateSummary();
    }

    function scrollToTerms(event) {
        if (event) {
            event.preventDefault();
            event.stopPropagation();
        }
        const target = document.getElementById('ketentuan-reservasi');
        if (target) {
            target.scrollIntoView({ behavior: 'smooth', block: 'start' });
            target.classList.add('ring-2', 'ring-orange-400');
            setTimeout(() => target.classList.remove('ring-2', 'ring-orange-400'), 1600);
        }
    }

    function toggleTermsValidationState() {
        const checkbox = document.getElementById('terms_accepted');
        const box = document.getElementById('terms-consent-box');
        const err = document.getElementById('terms-error-msg');
        if (!checkbox) return;

        if (checkbox.checked) {
            if (box) {
                box.classList.remove('border-rose-400', 'bg-rose-50/50');
                box.classList.add('border-slate-200', 'bg-slate-50/70');
            }
            if (err) {
                err.classList.add('hidden');
            }
        }
    }

    function showFormError(message) {
        const errEl = document.getElementById('booking-form-error');
        if (errEl) {
            errEl.textContent = message;
            errEl.classList.remove('hidden');
            errEl.scrollIntoView({ behavior: 'smooth', block: 'center' });
        } else {
            alert(message);
        }
    }

    function clearFormError() {
        const errEl = document.getElementById('booking-form-error');
        if (errEl) {
            errEl.textContent = '';
            errEl.classList.add('hidden');
        }
    }

    function setSummaryValue(key, value, { fallback = '-', isAccent = false } = {}) {
        document.querySelectorAll(`[data-summary="${key}"]`).forEach(el => {
            if (value) {
                el.textContent = value;
                if (!isAccent) {
                    el.classList.remove('text-slate-400', 'font-normal');
                    el.classList.add('text-slate-800', 'font-semibold');
                }
            } else {
                el.textContent = fallback;
                if (!isAccent) {
                    el.classList.remove('text-slate-800', 'font-semibold');
                    el.classList.add('text-slate-400', 'font-normal');
                }
            }
        });
    }

    function computeStayNights(checkinDate, checkoutDate) {
        if (!checkinDate || !checkoutDate) return 1;
        const startMs = Date.parse(checkinDate + 'T00:00:00');
        const endMs = Date.parse(checkoutDate + 'T00:00:00');
        if (Number.isNaN(startMs) || Number.isNaN(endMs) || endMs <= startMs) {
            return 1;
        }
        return Math.max(1, Math.round((endMs - startMs) / 86400000));
    }

    function calculateSummary() {
        const selectedServiceInput = document.querySelector('input[name="service_type"]:checked');
        const selectedService = selectedServiceInput ? selectedServiceInput.value : 'grooming';
        const isStayService = selectedService === 'hotel' || selectedService === 'combo';

        const bookingDate = document.getElementById('booking_date')?.value || '';
        const checkoutDate = document.getElementById('checkout_date')?.value || '';
        const nights = isStayService ? computeStayNights(bookingDate, checkoutDate) : 1;

        let serviceLabel = 'Grooming Salon';
        let packageLabel = '-';
        let totalPrice = 65000;

        if (selectedService === 'grooming') {
            serviceLabel = 'Grooming Salon';
            const pkg = document.querySelector('input[name="selected_grooming_package"]:checked');
            if (pkg) {
                packageLabel = (pkg.dataset.label || pkg.value).split(' (')[0];
                totalPrice = parseInt(pkg.dataset.price || 65000);
            }
        } else if (selectedService === 'vet') {
            serviceLabel = 'Dokter Hewan & Medis';
            const pkg = document.querySelector('input[name="selected_vet_package"]:checked');
            if (pkg) {
                packageLabel = pkg.dataset.name || (pkg.dataset.label || pkg.value).split(' (')[0];
                totalPrice = parseInt(pkg.dataset.price || 50000);
            }
        } else if (selectedService === 'hotel') {
            serviceLabel = 'Boarding (Penitipan AC)';
            const pkg = document.querySelector('input[name="selected_hotel_package"]:checked');
            if (pkg) {
                const pkgName = pkg.dataset.name || (pkg.dataset.label || pkg.value).split(' (')[0];
                const ratePerNight = parseInt(pkg.dataset.price || 45000);
                packageLabel = `${pkgName} (${nights} malam)`;
                totalPrice = ratePerNight * nights;
            }
        } else {
            serviceLabel = 'Paket Kombo (Grooming + Boarding)';
            const pkgG = document.querySelector('input[name="selected_grooming_package"]:checked');
            const pkgH = document.querySelector('input[name="selected_hotel_package"]:checked');
            const gPrice = pkgG ? parseInt(pkgG.dataset.price || 65000) : 65000;
            const hPricePerNight = pkgH ? parseInt(pkgH.dataset.price || 45000) : 45000;
            const gName = pkgG ? (pkgG.dataset.label || pkgG.value).split(' (')[0] : 'Grooming';
            const hName = pkgH ? (pkgH.dataset.name || (pkgH.dataset.label || pkgH.value).split(' (')[0]) : 'Boarding';
            packageLabel = `${gName} + ${hName} (${nights} malam)`;
            totalPrice = gPrice + (hPricePerNight * nights);
        }

        const durationBadge = document.getElementById('duration-badge');
        const durationBadgeText = document.getElementById('duration-badge-text');
        if (durationBadge) {
            durationBadge.classList.toggle('hidden', !isStayService);
        }
        if (durationBadgeText && isStayService) {
            durationBadgeText.textContent = `Durasi: ${nights} malam`;
        }
        document.querySelectorAll('[data-summary-row="duration"]').forEach(row => {
            row.classList.toggle('hidden', !isStayService);
        });
        setSummaryValue('duration', `Durasi: ${nights} malam`, { isAccent: true });

        const petName = document.getElementById('pet_name')?.value.trim() || '';
        const petTypeInput = document.querySelector('input[name="pet_type"]:checked');
        const petTypeLabel = petTypeInput?.dataset.label || 'Kucing';
        const petBreed = document.getElementById('pet_breed')?.value.trim() || '';
        const petWeight = document.getElementById('pet_weight')?.value.trim() || '';
        const bookingSlot = document.getElementById('booking_slot')?.value || '';
        const ownerName = document.getElementById('owner_name')?.value.trim() || '';

        const petTypeCombined = petBreed ? `${petTypeLabel} - ${petBreed}` : petTypeLabel;
        const petTypeDisplay = `${petTypeCombined}${petWeight ? ' • ' + petWeight + ' kg' : ''}`;
        const formattedCheckin = formatDateIndonesian(bookingDate);
        const formattedCheckout = formatDateIndonesian(checkoutDate);
        const slotTimeLabel = formatSlotTimeLabel(bookingSlot);
        let dateDisplay = '';
        if (isStayService) {
            if (formattedCheckin && formattedCheckout) {
                dateDisplay = `${formattedCheckin} - ${formattedCheckout} (${nights} malam)`;
            } else if (formattedCheckin) {
                dateDisplay = [formattedCheckin, slotTimeLabel].filter(Boolean).join(' | ');
            }
        } else {
            dateDisplay = [formattedCheckin, slotTimeLabel].filter(Boolean).join(' | ');
        }

        setSummaryValue('service', serviceLabel);
        setSummaryValue('package', packageLabel);
        setSummaryValue('pet-name', petName);
        setSummaryValue('pet-type', petTypeDisplay);
        setSummaryValue('date', dateDisplay);
        setSummaryValue('owner', ownerName);

        const isPickupChecked = !!document.getElementById('pickup_service')?.checked;
        const deliveryFee = isPickupChecked ? PICKUP_DELIVERY_FEE : 0;
        const grandTotalPrice = totalPrice + deliveryFee;

        setSummaryValue('pickup', isPickupChecked ? `Ya (+Rp ${PICKUP_DELIVERY_FEE.toLocaleString('id-ID')})` : 'Tidak');

        const formattedPrice = 'Rp ' + grandTotalPrice.toLocaleString('id-ID');
        setSummaryValue('price', selectedService === 'vet' ? `Mulai dari ${formattedPrice}` : formattedPrice, { isAccent: true });

        const priceNoteText = selectedService === 'vet'
            ? 'Biaya akhir menyesuaikan hasil pemeriksaan & tindakan medis dokter hewan.'
            : '*Belum termasuk tindakan dokter / obat khusus resep jika diperlukan';
        document.querySelectorAll('[data-summary="price-note"]').forEach(el => {
            el.textContent = priceNoteText;
        });

        const paymentInput = document.querySelector('input[name="payment_method"]:checked');
        const paymentVal = paymentInput ? paymentInput.value : 'pay_on_site';
        const paymentLabel = paymentVal === 'qris'
            ? 'QRIS (Toko)'
            : (paymentVal === 'transfer' ? 'Transfer Bank' : (isPickupChecked ? 'Bayar ke Petugas / Kasir' : 'Bayar di Kasir'));
        setSummaryValue('payment', paymentLabel, { isAccent: true });
        saveBookingDraft();
    }

    function openBookingConfirmModal() {
        const modal = document.getElementById('booking-confirm-modal');
        if (!modal) {
            executeBookingSubmit();
            return;
        }
        const getSummaryText = (key) => document.querySelector(`[data-summary="${key}"]`)?.textContent?.trim() || '-';
        document.getElementById('confirm-bk-service').textContent = getSummaryText('service');
        document.getElementById('confirm-bk-package').textContent = getSummaryText('package');
        document.getElementById('confirm-bk-pet').textContent = `${getSummaryText('pet-name')} (${getSummaryText('pet-type')})`;
        document.getElementById('confirm-bk-schedule').textContent = getSummaryText('date');
        document.getElementById('confirm-bk-pickup').textContent = getSummaryText('pickup');
        document.getElementById('confirm-bk-payment').textContent = getSummaryText('payment');
        document.getElementById('confirm-bk-total').textContent = getSummaryText('price');

        if (window.MeowUI) {
            window.MeowUI.openModal(modal);
        } else {
            modal.classList.remove('hidden');
            document.body.style.overflow = 'hidden';
        }
        if (window.createLucideIcons) window.createLucideIcons();
    }

    function closeBookingConfirmModal() {
        const modal = document.getElementById('booking-confirm-modal');
        if (window.MeowUI) {
            window.MeowUI.closeModal(modal);
            return;
        }
        if (modal) modal.classList.add('hidden');
        document.body.style.overflow = '';
    }

    function submitBooking() {
        clearFormError();

        const selectedService = document.querySelector('input[name="service_type"]:checked').value;
        const isStayService = selectedService === 'hotel' || selectedService === 'combo';
        const selectedPaymentMethod = document.querySelector('input[name="payment_method"]:checked')?.value || 'pay_on_site';
        const bookingDate = document.getElementById('booking_date').value;
        const bookingSlot = document.getElementById('booking_slot').value;
        const checkoutDate = document.getElementById('checkout_date')?.value || '';
        const termsCheckbox = document.getElementById('terms_accepted');

        if (!bookingSlot) {
            showFormError('Semua slot jam pada tanggal yang dipilih sudah terlewat atau penuh. Silakan pilih tanggal kedatangan lain.');
            return;
        }

        if (isStayService && (!checkoutDate || checkoutDate <= bookingDate)) {
            showFormError('Tanggal check-out wajib diisi minimal 1 hari setelah tanggal check-in.');
            return;
        }

        if (isStayService && Number(HOTEL_ROOM_INVENTORY.total || 0) > 0) {
            const roomStats = computeAvailableHotelRooms(bookingDate, checkoutDate);
            if (roomStats.available <= 0) {
                showFormError('Mohon maaf, seluruh kandang penitipan pada rentang tanggal tersebut sudah penuh. Silakan pilih tanggal lain.');
                return;
            }
        }

        if (!IS_AUTHENTICATED && selectedPaymentMethod !== 'pay_on_site') {
            showFormError('Silakan masuk ke akun terlebih dahulu untuk melakukan reservasi dengan metode QRIS atau Transfer Bank (agar bukti bayar & status verifikasi terhubung ke akun Anda).');
            return;
        }

        if (!termsCheckbox || !termsCheckbox.checked) {
            const box = document.getElementById('terms-consent-box');
            const err = document.getElementById('terms-error-msg');
            if (box) {
                box.classList.remove('border-slate-200', 'bg-slate-50/70');
                box.classList.add('border-rose-400', 'bg-rose-50/50');
            }
            if (err) {
                err.classList.remove('hidden');
            }
            termsCheckbox?.focus();
            return;
        }

        openBookingConfirmModal();
    }

    async function executeBookingSubmit() {
        const confirmBtn = document.getElementById('confirm-booking-send-btn');
        const confirmLabel = document.getElementById('confirm-booking-send-label');
        if (confirmBtn) confirmBtn.disabled = true;
        if (confirmLabel) confirmLabel.textContent = 'Mengirim...';

        clearFormError();

        const selectedService = document.querySelector('input[name="service_type"]:checked').value;
        const isStayService = selectedService === 'hotel' || selectedService === 'combo';
        const selectedPaymentMethod = document.querySelector('input[name="payment_method"]:checked')?.value || 'pay_on_site';
        const petName = document.getElementById('pet_name').value.trim();
        const petTypeInput = document.querySelector('input[name="pet_type"]:checked');
        const petType = petTypeInput ? petTypeInput.value : 'kucing';
        const petTypeLabel = petTypeInput?.dataset.label || 'Kucing';
        const petBreed = document.getElementById('pet_breed')?.value.trim() || '';
        const petAge = document.getElementById('pet_age')?.value.trim() || '';
        const petWeight = document.getElementById('pet_weight')?.value.trim() || '';
        const bookingDate = document.getElementById('booking_date').value;
        const bookingSlot = document.getElementById('booking_slot').value;
        const checkoutDate = document.getElementById('checkout_date')?.value || '';
        const isPickup = document.getElementById('pickup_service').checked;
        const pickupAddress = document.getElementById('pickup_address')?.value.trim() || '';
        const pickupLandmark = document.getElementById('pickup_landmark')?.value.trim() || '';
        const pickupMapsLink = document.getElementById('pickup_maps_link')?.value.trim() || '';
        const ownerName = document.getElementById('owner_name').value.trim();
        const ownerPhone = document.getElementById('owner_phone').value.trim();
        const notes = document.getElementById('notes').value.trim();

        const durationNights = isStayService ? computeStayNights(bookingDate, checkoutDate) : null;

        let pkgName = '';
        let pkgId = null;
        let groomingPkgId = null;
        let hotelPkgId = null;
        let vetServiceName = null;

        if (selectedService === 'grooming' || selectedService === 'combo') {
            const p = document.querySelector('input[name="selected_grooming_package"]:checked');
            if (p) {
                pkgName += p.dataset.label || p.value;
                pkgId = p.value;
                groomingPkgId = p.value;
            }
        }
        if (selectedService === 'vet') {
            const v = document.querySelector('input[name="selected_vet_package"]:checked');
            if (v) {
                pkgName += v.dataset.label || v.value;
                pkgId = v.value;
                vetServiceName = v.dataset.name || null;
            }
        }
        if (isStayService) {
            const h = document.querySelector('input[name="selected_hotel_package"]:checked');
            if (h) {
                pkgName += (pkgName ? ' + ' : '') + (h.dataset.label || h.value);
                hotelPkgId = h.value;
                pkgId = h.value;
            }
        }

        const formattedBookingDate = formatDateIndonesian(bookingDate) || bookingDate;
        const formattedCheckoutDate = formatDateIndonesian(checkoutDate) || checkoutDate;
        let scheduleInfo = `${formattedBookingDate} (${bookingSlot})`;
        if (isStayService && checkoutDate) {
            scheduleInfo += ` s/d Check-out: ${formattedCheckoutDate} (${durationNights} malam)`;
        }

        let bookingCode = 'BK-' + Math.random().toString(36).substring(2, 8).toUpperCase();
        let redirectUrl = null;

        try {
            const response = await fetch("{{ route('booking.post') }}", {
                method: "POST",
                credentials: "same-origin",
                headers: {
                    "Content-Type": "application/json",
                    "Accept": "application/json",
                    "X-CSRF-TOKEN": "{{ csrf_token() }}"
                },
                body: JSON.stringify({
                    service_type: selectedService,
                    service_package_id: pkgId,
                    grooming_package_id: groomingPkgId,
                    hotel_package_id: hotelPkgId,
                    vet_service_name: vetServiceName,
                    payment_method: selectedPaymentMethod,
                    customer_name: ownerName,
                    customer_phone: ownerPhone,
                    pet_name: petName,
                    pet_type: petType,
                    pet_breed: petBreed,
                    pet_age: petAge,
                    pet_weight: petWeight,
                    booking_date: bookingDate,
                    booking_slot: bookingSlot,
                    check_out_date: isStayService ? checkoutDate : null,
                    duration_nights: durationNights,
                    pickup_service: isPickup,
                    pickup_address: pickupAddress,
                    pickup_landmark: pickupLandmark,
                    pickup_maps_link: isPickup && pickupMapsLink ? pickupMapsLink : null,
                    notes: notes,
                    terms_accepted: true
                })
            });

            const result = await response.json();
            if (!response.ok) {
                if (confirmBtn) confirmBtn.disabled = false;
                if (confirmLabel) confirmLabel.textContent = 'Ya, Konfirmasi Reservasi';
                closeBookingConfirmModal();
                const firstError = result.errors ? Object.values(result.errors).flat()[0] : null;
                showFormError(firstError || result.message || 'Gagal menyimpan reservasi. Periksa kembali isian Anda.');
                return;
            }
            if (result.booking_code) {
                bookingCode = result.booking_code;
            }
            if (result.redirect_url) {
                redirectUrl = result.redirect_url;
            }
            clearBookingDraft();
        } catch (err) {
            if (confirmBtn) confirmBtn.disabled = false;
            if (confirmLabel) confirmLabel.textContent = 'Ya, Konfirmasi Reservasi';
            closeBookingConfirmModal();
            console.error("Booking save error:", err);
            showFormError('Terjadi kendala koneksi saat mengirim reservasi. Silakan coba lagi.');
            return;
        }

        const petTypeText = petBreed ? `${petTypeLabel} - ${petBreed}` : petTypeLabel;
        let pickupInfoText = 'Tidak (Datang Langsung)';
        if (isPickup) {
            pickupInfoText = `Ya\n  • Alamat: ${pickupAddress}`;
            if (pickupLandmark) {
                pickupInfoText += `\n  • Patokan: ${pickupLandmark}`;
            }
            if (pickupMapsLink) {
                pickupInfoText += `\n  • Titik Google Maps: ${pickupMapsLink}`;
            }
        }

        const message = 
`*RESERVASI LAYANAN - MEOW PET SHOP n CARE PURWOKERTO* 🐾
--------------------------------------------------
*Kode Reservasi:* #${bookingCode} (Tercatat di Database)
*Layanan Utama:* ${selectedService.toUpperCase()}
*Paket Layanan:* ${pkgName}
*Metode Bayar:* ${selectedPaymentMethod === 'pay_on_site' ? 'Bayar di Kasir Toko' : (selectedPaymentMethod === 'qris' ? 'QRIS (Toko)' : 'Transfer Bank')}
*Nama Anabul:* ${petName}
*Jenis / Ras:* ${petTypeText}
*Usia:* ${petAge ? petAge : '-'}
*Berat Badan:* ${petWeight ? petWeight + ' kg' : '-'}
*Jadwal Kedatangan:* ${scheduleInfo}
*Layanan Antar-Jemput:* ${pickupInfoText}
--------------------------------------------------
*Data Pemilik:*
*Nama:* ${ownerName}
*No. WhatsApp:* ${ownerPhone}
*Catatan Khusus:* ${notes ? notes : '-'}
--------------------------------------------------
Halo admin MEOW Pet Shop n Care Purwokerto, saya telah mengajukan reservasi di website dengan Kode #${bookingCode}. Mohon info dan konfirmasi jadwalnya. Terima kasih!`;

        if (selectedPaymentMethod === 'pay_on_site') {
            if (redirectUrl) {
                window.location.href = redirectUrl;
            } else {
                closeBookingConfirmModal();
                if (confirmBtn) confirmBtn.disabled = false;
                if (confirmLabel) confirmLabel.textContent = 'Ya, Konfirmasi Reservasi';
                const waUrl = `https://wa.me/${STORE_WHATSAPP_NUMBER}?text=${encodeURIComponent(message)}`;
                window.open(waUrl, '_blank', 'noopener,noreferrer');
            }
        } else {
            if (redirectUrl) {
                window.location.href = redirectUrl;
            } else {
                closeBookingConfirmModal();
                if (confirmBtn) confirmBtn.disabled = false;
                if (confirmLabel) confirmLabel.textContent = 'Ya, Konfirmasi Reservasi';
            }
        }
    }
</script>
@endpush
