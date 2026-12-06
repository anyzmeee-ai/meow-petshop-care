@extends('layouts.public')

@section('title', 'Reservasi Layanan Dokter, Grooming & Boarding | MEOW Pet Shop n Care Purwokerto')
@section('meta_description', 'Formulir reservasi resmi klinik dokter hewan, salon grooming, dan hotel penitipan ber-AC MEOW Pet Shop n Care Purwokerto. Jadwalkan perawatan anabul kesayangan dengan mudah.')

@section('content')

    <!-- Header Banner -->
    <section class="bg-gradient-to-b from-orange-100/50 via-[#faf8ff] to-[#faf8ff] py-12 lg:py-16 border-b border-orange-100/80">
        <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 text-center space-y-4 reveal-on-scroll">
            <h1 class="text-3xl sm:text-4xl lg:text-5xl font-extrabold text-[#131b2e] tracking-tight">
                Jadwalkan Dokter Hewan, Grooming & Penitipan Ber-AC
            </h1>
            <p class="text-stone-600 text-sm sm:text-base max-w-2xl mx-auto leading-relaxed">
                Pilih layanan terbaik untuk anabul kesayangan di MEOW Pet Shop n Care (Jl. Jatiwinangun No. 27 Purwokerto Lor). Tim dokter, groomer ramah, dan staf hotel kami siap melayani dengan penuh kasih sayang.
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
                        
                        <!-- STEP 1: Pilih Tipe Layanan Utama -->
                        <div class="space-y-4">
                            <div class="flex items-center gap-3">
                                <span class="w-8 h-8 rounded-full bg-[#f97316] text-white font-extrabold text-xs flex items-center justify-center shadow-md shadow-orange-500/25">1</span>
                                <h3 class="text-lg font-bold text-[#131b2e]">Pilih Jenis Layanan Utama</h3>
                            </div>

                            <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-4 gap-3">
                                
                                <label class="service-radio relative flex flex-col p-4 rounded-2xl border-2 border-[#f97316] bg-orange-50/50 cursor-pointer transition-all hover:border-[#f97316] hover-lift group" onclick="selectService('grooming')">
                                    <input type="radio" name="service_type" value="grooming" class="sr-only" checked onchange="updateFormContext()">
                                    <div class="w-9 h-9 rounded-xl bg-orange-100 flex items-center justify-center text-[#f97316] mb-2 group-hover:scale-110 transition-transform duration-300">
                                        <i data-lucide="scissors" class="w-5 h-5"></i>
                                    </div>
                                    <span class="font-bold text-[#131b2e] text-sm">Grooming Salon</span>
                                    <span class="text-[11px] text-stone-500 mt-0.5">Mandi sehat, potong kuku, treatment jamur/kutu</span>
                                </label>

                                <label class="service-radio relative flex flex-col p-4 rounded-2xl border-2 border-stone-200 bg-white cursor-pointer transition-all hover:border-orange-300 hover-lift group" onclick="selectService('vet')">
                                    <input type="radio" name="service_type" value="vet" class="sr-only" onchange="updateFormContext()">
                                    <div class="w-9 h-9 rounded-xl bg-orange-100 flex items-center justify-center text-[#f97316] mb-2 group-hover:scale-110 transition-transform duration-300">
                                        <i data-lucide="stethoscope" class="w-5 h-5"></i>
                                    </div>
                                    <span class="font-bold text-[#131b2e] text-sm">Dokter Hewan</span>
                                    <span class="text-[11px] text-stone-500 mt-0.5">Konsultasi medis, vaksinasi & resep obat</span>
                                </label>

                                <label class="service-radio relative flex flex-col p-4 rounded-2xl border-2 border-stone-200 bg-white cursor-pointer transition-all hover:border-orange-300 hover-lift group" onclick="selectService('hotel')">
                                    <input type="radio" name="service_type" value="hotel" class="sr-only" onchange="updateFormContext()">
                                    <div class="w-9 h-9 rounded-xl bg-orange-100 flex items-center justify-center text-[#f97316] mb-2 group-hover:scale-110 transition-transform duration-300">
                                        <i data-lucide="home" class="w-5 h-5"></i>
                                    </div>
                                    <span class="font-bold text-[#131b2e] text-sm">Boarding (Penitipan)</span>
                                    <span class="text-[11px] text-stone-500 mt-0.5">Kamar ber-AC sejuk & video update harian</span>
                                </label>

                                <label class="service-radio relative flex flex-col p-4 rounded-2xl border-2 border-stone-200 bg-white cursor-pointer transition-all hover:border-orange-300 hover-lift group" onclick="selectService('combo')">
                                    <input type="radio" name="service_type" value="combo" class="sr-only" onchange="updateFormContext()">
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
                                    @forelse($groomingPackages as $idx => $pkg)
                                    <label class="package-option flex flex-col justify-between p-4 rounded-2xl border-2 border-stone-200 hover:border-orange-300 hover-lift cursor-pointer bg-white transition-all">
                                        <div class="space-y-1">
                                            <div class="flex items-center justify-between">
                                                <span class="font-bold text-[#131b2e] text-sm">{{ $pkg->name }}</span>
                                                <input type="radio" name="selected_grooming_package" value="{{ $pkg->id }}" data-label="{{ $pkg->name }} ({{ $pkg->formatted_price }})" data-price="{{ $pkg->price }}" class="text-[#f97316] focus:ring-[#f97316]" {{ $idx === 0 ? 'checked' : '' }} onchange="calculateSummary()">
                                            </div>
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
                                
                                <div class="grid grid-cols-1 sm:grid-cols-3 gap-3">
                                    @php
                                        $vetPackages = isset($servicePackages) ? $servicePackages->where('service_type', 'vet') : collect();
                                    @endphp
                                    @forelse($vetPackages as $idx => $pkg)
                                    <label class="package-option flex flex-col justify-between p-4 rounded-2xl border-2 border-stone-200 hover:border-orange-300 hover-lift cursor-pointer bg-white transition-all">
                                        <div class="space-y-1">
                                            <div class="flex items-center justify-between">
                                                <span class="font-bold text-[#131b2e] text-sm">{{ $pkg->name }}</span>
                                                <input type="radio" name="selected_vet_package" value="{{ $pkg->id }}" data-label="{{ $pkg->name }} ({{ $pkg->formatted_price }})" data-price="{{ $pkg->price }}" class="text-[#f97316] focus:ring-[#f97316]" {{ $idx === 0 ? 'checked' : '' }} onchange="calculateSummary()">
                                            </div>
                                            <p class="text-xs text-stone-500">{{ $pkg->description }}</p>
                                        </div>
                                        <span class="mt-3 font-extrabold text-sm text-[#f97316] block">{{ $pkg->formatted_price }}</span>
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
                                    <span>Pilihan Kamar Hotel Penitipan Ber-AC:</span>
                                </p>
                                
                                <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                                    @php
                                        $hotelPackages = isset($servicePackages) ? $servicePackages->where('service_type', 'hotel') : collect();
                                    @endphp
                                    @forelse($hotelPackages as $idx => $pkg)
                                    <label class="package-option flex flex-col justify-between p-4 rounded-2xl border-2 border-stone-200 hover:border-orange-300 hover-lift cursor-pointer bg-white transition-all">
                                        <div class="space-y-1">
                                            <div class="flex items-center justify-between">
                                                <span class="font-bold text-[#131b2e] text-sm">{{ $pkg->name }}</span>
                                                <input type="radio" name="selected_hotel_package" value="{{ $pkg->id }}" data-label="{{ $pkg->name }} ({{ $pkg->formatted_price }}/hari)" data-price="{{ $pkg->price }}" class="text-[#f97316] focus:ring-[#f97316]" {{ $idx === 0 ? 'checked' : '' }} onchange="calculateSummary()">
                                            </div>
                                            <p class="text-xs text-stone-500">{{ $pkg->description }}</p>
                                        </div>
                                        <span class="mt-3 font-extrabold text-sm text-[#f97316] block">{{ $pkg->formatted_price }} / hari</span>
                                    </label>
                                    @empty
                                    <p class="col-span-full text-xs text-stone-400">Belum ada paket hotel penitipan.</p>
                                    @endforelse
                                </div>
                            </div>

                            <!-- Opsi Tambahan Antar-Jemput (Purwokerto Delivery) -->
                            <div class="p-4 rounded-2xl bg-orange-50/70 border border-orange-200 flex items-start gap-3 mt-4">
                                <input type="checkbox" id="pickup_service" name="pickup_service" value="Ya (Antar-Jemput Purwokerto)"
                                       class="mt-1 w-4 h-4 rounded text-[#f97316] focus:ring-[#f97316] border-stone-300"
                                       onchange="togglePickupField()">
                                <label for="pickup_service" class="cursor-pointer text-xs leading-relaxed">
                                    <span class="font-bold text-[#131b2e] block text-sm">🛵 Butuh Layanan Antar-Jemput Anabul (Area Purwokerto & Sekitarnya)?</span>
                                    <span class="text-stone-600">Petugas kami siap menjemput anabul langsung ke rumah Anda di wilayah Bancarkembar, Purwokerto Timur/Barat/Utara/Selatan.</span>
                                </label>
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
                                    <label for="pet_name" class="block text-xs font-bold text-stone-700 mb-1">Nama Anabul *</label>
                                    <input type="text" id="pet_name" name="pet_name" required placeholder="Contoh: Mochi / Oyen / Milo"
                                           class="w-full px-4 py-2.5 rounded-2xl border border-stone-200 text-sm focus:outline-none focus:ring-2 focus:ring-[#f97316]"
                                           oninput="calculateSummary()">
                                </div>

                                <div>
                                    <label for="pet_type" class="block text-xs font-bold text-stone-700 mb-1">Jenis & Ras *</label>
                                    <select id="pet_type" name="pet_type" required
                                            class="w-full px-4 py-2.5 rounded-2xl border border-stone-200 text-sm focus:outline-none focus:ring-2 focus:ring-[#f97316]"
                                            onchange="calculateSummary()">
                                        <option value="Kucing Persia / Peaknose">Kucing Persia / Peaknose</option>
                                        <option value="Kucing British Shorthair (BSH)">Kucing British Shorthair (BSH)</option>
                                        <option value="Kucing Anggora / Mix Domestic">Kucing Anggora / Mix Domestic</option>
                                        <option value="Kucing Domestik (Kampung)">Kucing Domestik (Kampung)</option>
                                        <option value="Kucing Maine Coon / Ragdoll">Kucing Maine Coon / Ragdoll</option>
                                        <option value="Anjing Ras Kecil (Pomeranian/Shih Tzu/Poodle)">Anjing Ras Kecil (Pomeranian/Shih Tzu/Poodle)</option>
                                        <option value="Anjing Ras Medium (Corgi/Beagle)">Anjing Ras Medium (Corgi/Beagle)</option>
                                        <option value="Lainnya">Lainnya</option>
                                    </select>
                                </div>

                                <div>
                                    <label for="pet_age" class="block text-xs font-bold text-stone-700 mb-1">Perkiraan Usia</label>
                                    <input type="text" id="pet_age" name="pet_age" placeholder="Contoh: 1.5 tahun / 8 bulan"
                                           class="w-full px-4 py-2.5 rounded-2xl border border-stone-200 text-sm focus:outline-none focus:ring-2 focus:ring-[#f97316]"
                                           oninput="calculateSummary()">
                                </div>

                                <div>
                                    <label for="pet_weight" class="block text-xs font-bold text-stone-700 mb-1">Berat Badan</label>
                                    <div class="relative">
                                        <input type="number" step="0.1" min="0" id="pet_weight" name="pet_weight" placeholder="Contoh: 4.2"
                                               class="w-full pl-4 pr-12 py-2.5 rounded-2xl border border-stone-200 text-sm focus:outline-none focus:ring-2 focus:ring-[#f97316]"
                                               oninput="calculateSummary()">
                                        <span class="absolute right-4 top-2.5 text-xs font-bold text-stone-400">kg</span>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <hr class="border-stone-100 my-8">

                        <!-- STEP 4: Jadwal Kedatangan -->
                        <div class="space-y-4">
                            <div class="flex items-center gap-3">
                                <span class="w-8 h-8 rounded-full bg-[#f97316] text-white font-extrabold text-xs flex items-center justify-center shadow-md shadow-orange-500/25">4</span>
                                <h3 class="text-lg font-bold text-[#131b2e]">Jadwal & Waktu Reservasi</h3>
                            </div>

                            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                                <div>
                                    <label for="booking_date" class="block text-xs font-bold text-stone-700 mb-1">Tanggal Kedatangan / Check-in *</label>
                                    <input type="date" id="booking_date" name="booking_date" required
                                           class="w-full px-4 py-2.5 rounded-2xl border border-stone-200 text-sm focus:outline-none focus:ring-2 focus:ring-[#f97316]"
                                           onchange="calculateSummary()">
                                </div>

                                <div>
                                    <label for="booking_slot" class="block text-xs font-bold text-stone-700 mb-1">Pilihan Slot Jam *</label>
                                    <select id="booking_slot" name="booking_slot" required
                                            class="w-full px-4 py-2.5 rounded-2xl border border-stone-200 text-sm focus:outline-none focus:ring-2 focus:ring-[#f97316]"
                                            onchange="calculateSummary()">
                                        <option value="Pagi 09:00 WIB">Pagi 09:00 WIB</option>
                                        <option value="Pagi 11:00 WIB">Pagi 11:00 WIB</option>
                                        <option value="Siang 13:30 WIB">Siang 13:30 WIB</option>
                                        <option value="Sore 15:30 WIB">Sore 15:30 WIB</option>
                                        <option value="Sore 17:00 WIB">Sore 17:00 WIB</option>
                                        <option value="Malam 18:30 WIB">Malam 18:30 WIB</option>
                                    </select>
                                </div>

                                <!-- Check out date for Hotel / Boarding -->
                                <div id="checkout-date-wrapper" class="hidden sm:col-span-2">
                                    <label for="checkout_date" class="block text-xs font-bold text-stone-700 mb-1">Tanggal Check-out / Penjemputan Boarding *</label>
                                    <input type="date" id="checkout_date" name="checkout_date"
                                           class="w-full px-4 py-2.5 rounded-2xl border border-stone-200 text-sm focus:outline-none focus:ring-2 focus:ring-[#f97316]"
                                           onchange="calculateSummary()">
                                </div>

                                <!-- Address for Pickup service -->
                                <div id="pickup-address-wrapper" class="hidden sm:col-span-2">
                                    <label for="pickup_address" class="block text-xs font-bold text-stone-700 mb-1">Alamat Penjemputan Anabul di Purwokerto *</label>
                                    <input type="text" id="pickup_address" name="pickup_address" placeholder="Contoh: Jl. Ringin Tirto No. 12, Kel. Bancarkembar, Purwokerto Utara"
                                           class="w-full px-4 py-2.5 rounded-2xl border border-stone-200 text-sm focus:outline-none focus:ring-2 focus:ring-[#f97316]">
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
                                    <label for="owner_name" class="block text-xs font-bold text-stone-700 mb-1">Nama Lengkap Pemilik *</label>
                                    <input type="text" id="owner_name" name="owner_name" required placeholder="Nama Anda"
                                           class="w-full px-4 py-2.5 rounded-2xl border border-stone-200 text-sm focus:outline-none focus:ring-2 focus:ring-[#f97316]"
                                           oninput="calculateSummary()">
                                </div>

                                <div>
                                    <label for="owner_phone" class="block text-xs font-bold text-stone-700 mb-1">Nomor WhatsApp Aktif *</label>
                                    <input type="tel" id="owner_phone" name="owner_phone" required placeholder="Contoh: 081234567890"
                                           class="w-full px-4 py-2.5 rounded-2xl border border-stone-200 text-sm focus:outline-none focus:ring-2 focus:ring-[#f97316]"
                                           oninput="calculateSummary()">
                                </div>

                                <div class="sm:col-span-2">
                                    <label for="notes" class="block text-xs font-bold text-stone-700 mb-1">Catatan Tambahan untuk Dokter / Groomer</label>
                                    <textarea id="notes" name="notes" rows="3" placeholder="Contoh: Bawa pakan sendiri merk Royal Canin, anabul tidak suka disentuh ekornya, atau info keluhan sakit."
                                              class="w-full px-4 py-2.5 rounded-2xl border border-stone-200 text-sm focus:outline-none focus:ring-2 focus:ring-[#f97316]"></textarea>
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
                                <label class="relative flex flex-col p-4 rounded-2xl border-2 border-[#f97316] bg-orange-50/40 cursor-pointer transition-all hover:bg-orange-50/60 payment-method-card" id="card-pay-on-site" onclick="selectPaymentMethod('pay_on_site')">
                                    <input type="radio" name="payment_method" value="pay_on_site" checked class="sr-only" onchange="selectPaymentMethod('pay_on_site')">
                                    <div class="flex items-center justify-between mb-2">
                                        <div class="w-9 h-9 rounded-xl bg-orange-100 text-[#f97316] flex items-center justify-center">
                                            <i data-lucide="store" class="w-5 h-5"></i>
                                        </div>
                                        <span class="w-4 h-4 rounded-full border-2 border-[#f97316] flex items-center justify-center radio-indicator">
                                            <span class="w-2 h-2 rounded-full bg-[#f97316]"></span>
                                        </span>
                                    </div>
                                    <h4 class="font-extrabold text-sm text-[#131b2e]">Bayar di Kasir</h4>
                                    <p class="text-[11px] text-stone-500 mt-1 leading-snug">Bayar saat kedatangan / selesai treatment di toko MEOW.</p>
                                </label>

                                <!-- QRIS Toko -->
                                <label class="relative flex flex-col p-4 rounded-2xl border-2 border-stone-200 bg-white cursor-pointer transition-all hover:border-stone-300 payment-method-card" id="card-qris" onclick="selectPaymentMethod('qris')">
                                    <input type="radio" name="payment_method" value="qris" class="sr-only" onchange="selectPaymentMethod('qris')">
                                    <div class="flex items-center justify-between mb-2">
                                        <div class="w-9 h-9 rounded-xl bg-stone-100 text-stone-600 flex items-center justify-center">
                                            <i data-lucide="qr-code" class="w-5 h-5"></i>
                                        </div>
                                        <span class="w-4 h-4 rounded-full border-2 border-stone-300 flex items-center justify-center radio-indicator">
                                            <span class="w-2 h-2 rounded-full bg-transparent"></span>
                                        </span>
                                    </div>
                                    <h4 class="font-extrabold text-sm text-[#131b2e]">QRIS (Toko)</h4>
                                    <p class="text-[11px] text-stone-500 mt-1 leading-snug">Scan via m-Banking atau E-Wallet (GoPay, OVO, Dana).</p>
                                </label>

                                <!-- Transfer Bank Manual -->
                                <label class="relative flex flex-col p-4 rounded-2xl border-2 border-stone-200 bg-white cursor-pointer transition-all hover:border-stone-300 payment-method-card" id="card-transfer" onclick="selectPaymentMethod('transfer')">
                                    <input type="radio" name="payment_method" value="transfer" class="sr-only" onchange="selectPaymentMethod('transfer')">
                                    <div class="flex items-center justify-between mb-2">
                                        <div class="w-9 h-9 rounded-xl bg-stone-100 text-stone-600 flex items-center justify-center">
                                            <i data-lucide="building-2" class="w-5 h-5"></i>
                                        </div>
                                        <span class="w-4 h-4 rounded-full border-2 border-stone-300 flex items-center justify-center radio-indicator">
                                            <span class="w-2 h-2 rounded-full bg-transparent"></span>
                                        </span>
                                    </div>
                                    <h4 class="font-extrabold text-sm text-[#131b2e]">Transfer Bank</h4>
                                    <p class="text-[11px] text-stone-500 mt-1 leading-snug">Transfer manual rekening BCA / Mandiri resmi MEOW.</p>
                                </label>
                            </div>
                        </div>

                        <!-- Submit Button -->
                        <div class="pt-6">
                            <button type="submit"
                                    id="btn-submit-booking"
                                    class="w-full py-4 rounded-full bg-[#f97316] hover:bg-[#ea580c] text-white font-extrabold text-base shadow-lg shadow-orange-500/25 hover:shadow-xl hover:-translate-y-0.5 active:scale-95 transition-all flex items-center justify-center gap-2.5">
                                <span id="submit-btn-label">Selesaikan &amp; Konfirmasi Reservasi</span>
                                <i data-lucide="arrow-right" class="w-5 h-5"></i>
                            </button>
                        </div>

                    </form>

                </div>

                <!-- Right Column: Live Summary & Clinic Info -->
                <div class="lg:col-span-4 space-y-6">
                    
                    <!-- Live Summary Card -->
                    <div class="bg-white rounded-3xl p-6 border border-stone-200/90 shadow-sm hover:shadow-xl hover-lift reveal-on-scroll transition-all duration-300 space-y-4">
                        <div class="flex items-center justify-between pb-3 border-b border-stone-100">
                            <h4 class="font-bold text-[#131b2e] text-sm">Ringkasan Reservasi</h4>
                            <span class="text-[10px] font-bold text-[#f97316]">Live Preview</span>
                        </div>

                        <div class="space-y-3 text-xs">
                            <div class="flex justify-between">
                                <span class="text-stone-500">Layanan:</span>
                                <span id="summary-service" class="font-bold text-[#131b2e]">Grooming Salon</span>
                            </div>
                            <div class="flex justify-between items-start">
                                <span class="text-stone-500">Paket:</span>
                                <span id="summary-package" class="font-bold text-[#131b2e] text-right max-w-[200px]">Basic Grooming Sehat</span>
                            </div>
                            <div class="flex justify-between items-start">
                                <span class="text-stone-500">Anabul:</span>
                                <span id="summary-pet" class="font-bold text-[#131b2e] text-right max-w-[200px]">-</span>
                            </div>
                            <div class="flex justify-between">
                                <span class="text-stone-500">Jadwal:</span>
                                <span id="summary-date" class="font-bold text-[#131b2e]">-</span>
                            </div>
                            <div class="flex justify-between">
                                <span class="text-stone-500">Antar-Jemput:</span>
                                <span id="summary-pickup" class="font-bold text-[#131b2e]">Tidak</span>
                            </div>
                            <div class="flex justify-between">
                                <span class="text-stone-500">Pemilik:</span>
                                <span id="summary-owner" class="font-bold text-[#131b2e]">-</span>
                            </div>
                            <div class="flex justify-between">
                                <span class="text-stone-500">Metode Bayar:</span>
                                <span id="summary-payment" class="font-bold text-[#f97316]">Bayar di Kasir</span>
                            </div>
                        </div>

                        <div class="pt-4 border-t border-stone-100">
                            <div class="flex items-baseline justify-between">
                                <span class="text-xs font-semibold text-stone-600">Estimasi Biaya:</span>
                                <span id="summary-price" class="text-2xl font-extrabold text-[#f97316]">Rp 65.000</span>
                            </div>
                            <span class="text-[10px] text-stone-400 block mt-1">*Belum termasuk tindakan dokter / obat khusus resep jika diperlukan</span>
                        </div>
                    </div>

                    <!-- Terms & Conditions Note -->
                    <div class="bg-orange-50/70 rounded-3xl p-6 border border-orange-200/80 space-y-3 hover-lift reveal-on-scroll reveal-delay-1 transition-all duration-300">
                        <div class="flex items-center gap-2 text-[#9d4300] font-bold text-sm">
                            <i data-lucide="info" class="w-4 h-4 text-[#f97316]"></i>
                            <h5>Ketentuan Reservasi MEOW Purwokerto:</h5>
                        </div>
                        <ul class="text-xs text-stone-600 space-y-2 list-disc list-inside leading-relaxed">
                            <li>Anabul tidak dalam kondisi hamil tua atau sakit virus menular (seperti Panleukopenia).</li>
                            <li>Untuk penitipan hotel lebih dari 3 hari, wajib menyertakan buku vaksin.</li>
                            <li>Mohon hadir 10-15 menit sebelum slot waktu reservasi agar penanganan optimal.</li>
                            <li>Pembatalan atau perubahan jadwal mohon konfirmasi via WhatsApp minimal 2 jam sebelumnya.</li>
                        </ul>
                    </div>

                    <!-- Contact & Store Direct Box -->
                    <div class="bg-[#131b2e] text-stone-300 rounded-3xl p-6 space-y-3.5 shadow-md hover-lift reveal-on-scroll reveal-delay-2 transition-all duration-300">
                        <div class="flex items-center gap-2 text-white font-bold text-sm">
                            <i data-lucide="map-pin" class="w-4 h-4 text-[#f97316]"></i>
                            <span>MEOW Pet Shop n Care</span>
                        </div>
                        <p class="text-xs text-stone-400 leading-relaxed">
                            Jl. Jatiwinangun No. 27, Purwokerto Lor, Purwokerto Timur.<br>
                            Buka Setiap Hari: <strong>07.00 - 20.00 WIB</strong>
                        </p>
                        <div class="pt-2 border-t border-stone-800">
                            <a href="https://wa.me/628112688848?text=Halo%20MEOW%20Pet%20Shop%20Purwokerto,%20saya%20butuh%20bantuan%20reservasi" target="_blank"
                               class="inline-flex items-center gap-2 text-xs font-bold text-orange-400 hover:text-orange-300 transition-colors">
                                <i data-lucide="phone-call" class="w-3.5 h-3.5"></i>
                                <span>WhatsApp: 0811-2688-848</span>
                            </a>
                        </div>
                    </div>

                </div>

            </div>
        </div>
    </section>

@endsection

@push('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function() {
        const today = new Date().toISOString().split('T')[0];
        const dateInput = document.getElementById('booking_date');
        if (dateInput) {
            dateInput.min = today;
            dateInput.value = today;
        }

        const checkoutInput = document.getElementById('checkout_date');
        if (checkoutInput) {
            const tomorrow = new Date();
            tomorrow.setDate(tomorrow.getDate() + 1);
            checkoutInput.min = today;
            checkoutInput.value = tomorrow.toISOString().split('T')[0];
        }

        updateFormContext();
        calculateSummary();

        if (window.createLucideIcons) {
            window.createLucideIcons();
        }
    });

    function togglePickupField() {
        const isPickup = document.getElementById('pickup_service').checked;
        const pickupWrapper = document.getElementById('pickup-address-wrapper');
        const summaryPickup = document.getElementById('summary-pickup');

        if (isPickup) {
            pickupWrapper.classList.remove('hidden');
            summaryPickup.textContent = 'Ya (Antar-Jemput)';
        } else {
            pickupWrapper.classList.add('hidden');
            summaryPickup.textContent = 'Tidak';
        }
    }

    function selectService(serviceType) {
        const input = document.querySelector(`input[name="service_type"][value="${serviceType}"]`);
        if (input) {
            input.checked = true;
        }
        updateFormContext();
    }

    function updateFormContext() {
        const selectedServiceInput = document.querySelector('input[name="service_type"]:checked');
        const selectedService = selectedServiceInput ? selectedServiceInput.value : 'grooming';
        const groomingContainer = document.getElementById('grooming-packages-container');
        const vetContainer = document.getElementById('vet-packages-container');
        const hotelContainer = document.getElementById('hotel-packages-container');
        const checkoutWrapper = document.getElementById('checkout-date-wrapper');

        // Reset radio borders
        document.querySelectorAll('.service-radio').forEach(label => {
            const input = label.querySelector('input');
            if (input && input.checked) {
                label.classList.add('border-[#f97316]', 'bg-orange-50/50');
                label.classList.remove('border-stone-200', 'bg-white');
            } else {
                label.classList.remove('border-[#f97316]', 'bg-orange-50/50');
                label.classList.add('border-stone-200', 'bg-white');
            }
        });

        if (groomingContainer) groomingContainer.classList.toggle('hidden', selectedService !== 'grooming' && selectedService !== 'combo');
        if (vetContainer) vetContainer.classList.toggle('hidden', selectedService !== 'vet');
        if (hotelContainer) hotelContainer.classList.toggle('hidden', selectedService !== 'hotel' && selectedService !== 'combo');
        if (checkoutWrapper) checkoutWrapper.classList.toggle('hidden', selectedService !== 'hotel' && selectedService !== 'combo');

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
            const indicator = card.querySelector('.radio-indicator span');
            const indicatorRing = card.querySelector('.radio-indicator');

            if (item.key === method) {
                card.className = 'relative flex flex-col p-4 rounded-2xl border-2 border-[#f97316] bg-orange-50/40 cursor-pointer transition-all hover:bg-orange-50/60 payment-method-card';
                if (indicatorRing) indicatorRing.className = 'w-4 h-4 rounded-full border-2 border-[#f97316] flex items-center justify-center radio-indicator';
                if (indicator) indicator.className = 'w-2 h-2 rounded-full bg-[#f97316]';
            } else {
                card.className = 'relative flex flex-col p-4 rounded-2xl border-2 border-stone-200 bg-white cursor-pointer transition-all hover:border-stone-300 payment-method-card';
                if (indicatorRing) indicatorRing.className = 'w-4 h-4 rounded-full border-2 border-stone-300 flex items-center justify-center radio-indicator';
                if (indicator) indicator.className = 'w-2 h-2 rounded-full bg-transparent';
            }
        });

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

    function calculateSummary() {
        const selectedServiceInput = document.querySelector('input[name="service_type"]:checked');
        const selectedService = selectedServiceInput ? selectedServiceInput.value : 'grooming';

        const summaryService = document.getElementById('summary-service');
        const summaryPackage = document.getElementById('summary-package');
        const summaryPet = document.getElementById('summary-pet');
        const summaryDate = document.getElementById('summary-date');
        const summaryOwner = document.getElementById('summary-owner');
        const summaryPrice = document.getElementById('summary-price');

        let serviceLabel = 'Grooming Salon';
        let packageLabel = '';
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
                packageLabel = (pkg.dataset.label || pkg.value).split(' (')[0];
                totalPrice = parseInt(pkg.dataset.price || 60000);
            }
        } else if (selectedService === 'hotel') {
            serviceLabel = 'Boarding (Penitipan AC)';
            const pkg = document.querySelector('input[name="selected_hotel_package"]:checked');
            if (pkg) {
                packageLabel = (pkg.dataset.label || pkg.value).split(' (')[0];
                totalPrice = parseInt(pkg.dataset.price || 50000);
            }
        } else {
            serviceLabel = 'Paket Kombo (Grooming + Boarding)';
            const pkgG = document.querySelector('input[name="selected_grooming_package"]:checked');
            const pkgH = document.querySelector('input[name="selected_hotel_package"]:checked');
            let p1 = pkgG ? parseInt(pkgG.dataset.price || 65000) : 65000;
            let p2 = pkgH ? parseInt(pkgH.dataset.price || 50000) : 50000;
            packageLabel = `${pkgG ? (pkgG.dataset.label || pkgG.value).split(' (')[0] : 'Grooming'} + ${pkgH ? (pkgH.dataset.label || pkgH.value).split(' (')[0] : 'Boarding'}`;
            totalPrice = p1 + p2;
        }

        const petName = document.getElementById('pet_name')?.value || 'Nama belum diisi';
        const petType = document.getElementById('pet_type')?.value || '';
        const petWeight = document.getElementById('pet_weight')?.value || '';
        const bookingDate = document.getElementById('booking_date')?.value || '';
        const bookingSlot = document.getElementById('booking_slot')?.value || '';
        const ownerName = document.getElementById('owner_name')?.value || 'Nama belum diisi';

        summaryService.textContent = serviceLabel;
        summaryPackage.textContent = packageLabel;
        summaryPet.textContent = `${petName} (${petType}${petWeight ? ' • ' + petWeight + ' kg' : ''})`;
        summaryDate.textContent = `${bookingDate} | ${bookingSlot}`;
        summaryOwner.textContent = ownerName;
        summaryPrice.textContent = 'Rp ' + totalPrice.toLocaleString('id-ID');

        const paymentInput = document.querySelector('input[name="payment_method"]:checked');
        const paymentVal = paymentInput ? paymentInput.value : 'pay_on_site';
        const summaryPayment = document.getElementById('summary-payment');
        if (summaryPayment) {
            summaryPayment.textContent = paymentVal === 'qris' ? 'QRIS (Toko)' : (paymentVal === 'transfer' ? 'Transfer Bank' : 'Bayar di Kasir');
        }
    }

    async function submitBooking() {
        const selectedService = document.querySelector('input[name="service_type"]:checked').value;
        const selectedPaymentMethod = document.querySelector('input[name="payment_method"]:checked')?.value || 'pay_on_site';
        const petName = document.getElementById('pet_name').value.trim();
        const petType = document.getElementById('pet_type').value;
        const petAge = document.getElementById('pet_age')?.value.trim() || '';
        const petWeight = document.getElementById('pet_weight')?.value.trim() || '';
        const bookingDate = document.getElementById('booking_date').value;
        const bookingSlot = document.getElementById('booking_slot').value;
        const checkoutDate = document.getElementById('checkout_date')?.value;
        const isPickup = document.getElementById('pickup_service').checked;
        const pickupAddress = document.getElementById('pickup_address')?.value.trim();
        const ownerName = document.getElementById('owner_name').value.trim();
        const ownerPhone = document.getElementById('owner_phone').value.trim();
        const notes = document.getElementById('notes').value.trim();

        let pkgName = '';
        let pkgId = null;
        if (selectedService === 'grooming' || selectedService === 'combo') {
            const p = document.querySelector('input[name="selected_grooming_package"]:checked');
            if (p) {
                pkgName += p.dataset.label || p.value;
                pkgId = p.value;
            }
        }
        if (selectedService === 'vet') {
            const v = document.querySelector('input[name="selected_vet_package"]:checked');
            if (v) {
                pkgName += v.dataset.label || v.value;
                pkgId = v.value;
            }
        }
        if (selectedService === 'hotel' || selectedService === 'combo') {
            const h = document.querySelector('input[name="selected_hotel_package"]:checked');
            if (h) {
                pkgName += (pkgName ? ' + ' : '') + (h.dataset.label || h.value);
                if (!pkgId) pkgId = h.value;
            }
        }

        let scheduleInfo = `${bookingDate} (${bookingSlot})`;
        if ((selectedService === 'hotel' || selectedService === 'combo') && checkoutDate) {
            scheduleInfo += ` s/d Check-out: ${checkoutDate}`;
        }

        let bookingCode = 'BK-' + Math.random().toString(36).substring(2, 8).toUpperCase();
        let redirectUrl = null;

        try {
            const response = await fetch("{{ route('booking.post') }}", {
                method: "POST",
                headers: {
                    "Content-Type": "application/json",
                    "Accept": "application/json",
                    "X-CSRF-TOKEN": "{{ csrf_token() }}"
                },
                body: JSON.stringify({
                    service_type: selectedService,
                    service_package_id: pkgId,
                    payment_method: selectedPaymentMethod,
                    customer_name: ownerName,
                    customer_phone: ownerPhone,
                    pet_name: petName,
                    pet_type: petType,
                    pet_age: petAge,
                    pet_weight: petWeight,
                    booking_date: bookingDate,
                    booking_slot: bookingSlot,
                    checkout_date: checkoutDate,
                    pickup_service: isPickup,
                    pickup_address: pickupAddress,
                    notes: notes
                })
            });

            const result = await response.json();
            if (result.booking_code) {
                bookingCode = result.booking_code;
            }
            if (result.redirect_url) {
                redirectUrl = result.redirect_url;
            }
        } catch (err) {
            console.error("Booking save error:", err);
        }

        const message = 
`*RESERVASI LAYANAN - MEOW PET SHOP n CARE PURWOKERTO* 🐾
--------------------------------------------------
*Kode Reservasi:* #${bookingCode} (Tercatat di Database)
*Layanan Utama:* ${selectedService.toUpperCase()}
*Paket Layanan:* ${pkgName}
*Metode Bayar:* ${selectedPaymentMethod === 'pay_on_site' ? 'Bayar di Kasir Toko' : (selectedPaymentMethod === 'qris' ? 'QRIS (Toko)' : 'Transfer Bank')}
*Nama Anabul:* ${petName}
*Jenis / Ras:* ${petType}
*Usia:* ${petAge ? petAge : '-'}
*Berat Badan:* ${petWeight ? petWeight + ' kg' : '-'}
*Jadwal Kedatangan:* ${scheduleInfo}
*Layanan Antar-Jemput:* ${isPickup ? 'Ya (Alamat: ' + pickupAddress + ')' : 'Tidak (Datang Langsung)'}
--------------------------------------------------
*Data Pemilik:*
*Nama:* ${ownerName}
*No. WhatsApp:* ${ownerPhone}
*Catatan Khusus:* ${notes ? notes : '-'}
--------------------------------------------------
Halo admin MEOW Pet Shop n Care Purwokerto, saya telah mengajukan reservasi di website dengan Kode #${bookingCode}. Mohon info dan konfirmasi jadwalnya. Terima kasih!`;

        if (selectedPaymentMethod === 'pay_on_site') {
            const waUrl = `https://wa.me/628112688848?text=${encodeURIComponent(message)}`;
            window.open(waUrl, '_blank');
            if (redirectUrl) {
                window.location.href = redirectUrl;
            }
        } else {
            if (redirectUrl) {
                window.location.href = redirectUrl;
            }
        }
    }
</script>
@endpush
