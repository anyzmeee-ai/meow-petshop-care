@extends('layouts.public')

@section('title', 'Lokasi & Kontak | MEOW Pet Shop n Care Purwokerto')
@section('meta_description', 'Alamat lengkap, peta Google Maps, nomor WhatsApp, dan jam buka ' . config('store.name') . ' di ' . config('store.address_full') . '. Buka ' . config('store.open_hours') . '.')

@section('content')

    <!-- Hero / Header Banner -->
    <section class="bg-gradient-to-b from-orange-100/50 via-[#faf8ff] to-[#faf8ff] py-12 lg:py-16 border-b border-orange-100/80 overflow-hidden">
        <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 text-center space-y-4 reveal-on-scroll">
            <h1 class="text-3xl sm:text-4xl lg:text-5xl font-extrabold text-[#131b2e] tracking-tight leading-tight">
                Kunjungi MEOW Pet Shop n Care <br class="hidden sm:inline">
                <span class="text-[#f97316]">Pusat Kota Purwokerto</span>
            </h1>

            <p class="text-stone-600 text-sm sm:text-base max-w-2xl mx-auto leading-relaxed">
                Toko dan klinik hewan kami beralamat di {{ config('store.address') }}. Lokasi sangat strategis di pusat kota, mudah diakses, berfasilitas parkir luas, ber-AC sejuk, dan siap melayani kebutuhan anabul Anda ({{ config('store.open_hours') }}).
            </p>
        </div>
    </section>

    <!-- Main Location & Contact Cards Grid -->
    <section class="py-16 sm:py-20 bg-white">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">
                
                <!-- Card 1: Alamat Lengkap -->
                <div class="reveal-on-scroll reveal-delay-1 hover-lift p-6 rounded-3xl bg-[#faf8ff] hover:bg-white border border-stone-200 shadow-xs hover:border-orange-300 hover:shadow-xl transition-all duration-300 flex flex-col group">
                    <div class="space-y-3">
                        <div class="w-12 h-12 rounded-2xl bg-orange-100 text-[#f97316] flex items-center justify-center shrink-0 group-hover:scale-110 group-hover:bg-[#f97316] group-hover:text-white group-hover:rotate-3 transition-all duration-300 shadow-xs">
                            <i data-lucide="map-pin" class="w-6 h-6"></i>
                        </div>
                        <span class="text-[11px] font-bold uppercase text-[#9d4300] tracking-wider block">ALAMAT TOKO & KLINIK</span>
                        <h3 class="text-lg font-bold text-[#131b2e] group-hover:text-[#f97316] transition-colors">{{ \Illuminate\Support\Str::before(config('store.address'), ',') }}</h3>
                        <p class="text-xs text-stone-600 leading-relaxed">
                            {{ config('store.address_full') }}.
                        </p>
                    </div>
                </div>

                <!-- Card 2: Jam Operasional -->
                <div class="reveal-on-scroll reveal-delay-2 hover-lift p-6 rounded-3xl bg-[#faf8ff] hover:bg-white border border-stone-200 shadow-xs hover:border-orange-300 hover:shadow-xl transition-all duration-300 flex flex-col group">
                    <div class="space-y-3">
                        <div class="w-12 h-12 rounded-2xl bg-orange-100 text-[#f97316] flex items-center justify-center shrink-0 group-hover:scale-110 group-hover:bg-[#f97316] group-hover:text-white group-hover:rotate-3 transition-all duration-300 shadow-xs">
                            <i data-lucide="clock" class="w-6 h-6"></i>
                        </div>
                        <span class="text-[11px] font-bold uppercase text-[#9d4300] tracking-wider block">JAM OPERASIONAL</span>
                        <h3 class="text-lg font-bold text-[#131b2e] group-hover:text-[#f97316] transition-colors">Buka Setiap Hari</h3>
                        
                        @php($openHoursShort = trim(str_ireplace('WIB', '', config('store.open_hours_time'))))
                        <div class="space-y-2 text-xs text-stone-600">
                            <div class="flex justify-between py-1 border-b border-stone-200/50">
                                <span>Toko Pet Shop:</span>
                                <strong class="text-stone-900">{{ $openHoursShort }}</strong>
                            </div>
                            <div class="flex justify-between py-1 border-b border-stone-200/50">
                                <span>Klinik Dokter:</span>
                                <strong class="text-stone-900">{{ $openHoursShort }}</strong>
                            </div>
                            <div class="flex justify-between py-1 border-b border-stone-200/50">
                                <span>Salon Grooming:</span>
                                <strong class="text-stone-900">{{ $openHoursShort }}</strong>
                            </div>
                            <div class="flex justify-between py-1 border-b border-stone-200/50">
                                <span>Check-in Hotel:</span>
                                <strong class="text-stone-900">{{ $openHoursShort }}</strong>
                            </div>
                            <div class="flex justify-between py-1">
                                <span>Kurir Delivery:</span>
                                <strong class="text-stone-900">{{ $openHoursShort }}</strong>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Card 3: Kontak & WhatsApp -->
                <div class="reveal-on-scroll reveal-delay-3 hover-lift p-6 rounded-3xl bg-[#faf8ff] hover:bg-white border border-stone-200 shadow-xs hover:border-orange-300 hover:shadow-xl transition-all duration-300 flex flex-col group">
                    <div class="space-y-3">
                        <div class="w-12 h-12 rounded-2xl bg-orange-100 text-[#f97316] flex items-center justify-center shrink-0 group-hover:scale-110 group-hover:bg-[#f97316] group-hover:text-white group-hover:rotate-3 transition-all duration-300 shadow-xs">
                            <i data-lucide="phone-call" class="w-6 h-6"></i>
                        </div>
                        <span class="text-[11px] font-bold uppercase text-[#9d4300] tracking-wider block">KONTAK & RESERVASI</span>
                        <h3 class="text-lg font-bold text-[#131b2e] group-hover:text-[#f97316] transition-colors">Nomor WhatsApp</h3>
                        
                        <div class="space-y-2 text-xs">
                            <a href="https://wa.me/{{ config('store.whatsapp_number') }}?text=Halo%20MEOW%20Pet%20Shop%20Purwokerto,%20saya%20ingin%20tanya%20layanan" target="_blank" class="block p-4 rounded-2xl bg-white border border-stone-200 hover:border-orange-300 hover:shadow-xs transition-all">
                                <strong class="text-[#f97316] font-extrabold text-lg block tracking-wide">{{ config('store.phone_display') }}</strong>
                            </a>
                        </div>
                    </div>
                </div>

                <!-- Card 4: Fasilitas Pengunjung -->
                <div class="reveal-on-scroll reveal-delay-4 hover-lift p-6 rounded-3xl bg-[#faf8ff] hover:bg-white border border-stone-200 shadow-xs hover:border-orange-300 hover:shadow-xl transition-all duration-300 flex flex-col group">
                    <div class="space-y-3">
                        <div class="w-12 h-12 rounded-2xl bg-orange-100 text-[#f97316] flex items-center justify-center shrink-0 group-hover:scale-110 group-hover:bg-[#f97316] group-hover:text-white group-hover:rotate-3 transition-all duration-300 shadow-xs">
                            <i data-lucide="car" class="w-6 h-6"></i>
                        </div>
                        <span class="text-[11px] font-bold uppercase text-[#9d4300] tracking-wider block">KENYAMANAN KUNJUNGAN</span>
                        <h3 class="text-lg font-bold text-[#131b2e] group-hover:text-[#f97316] transition-colors">Fasilitas Toko</h3>
                        
                        <ul class="space-y-2 text-xs text-stone-600">
                            <li class="flex items-center gap-2">
                                <i data-lucide="check" class="w-3.5 h-3.5 text-[#f97316] shrink-0"></i>
                                <span>Area Parkir Mobil & Motor (Gratis)</span>
                            </li>
                            <li class="flex items-center gap-2">
                                <i data-lucide="check" class="w-3.5 h-3.5 text-[#f97316] shrink-0"></i>
                                <span>Ruang Tunggu Sejuk Ber-AC</span>
                            </li>
                            <li class="flex items-center gap-2">
                                <i data-lucide="check" class="w-3.5 h-3.5 text-[#f97316] shrink-0"></i>
                                <span>Pembayaran QRIS, Debit & Transfer</span>
                            </li>
                            <li class="flex items-center gap-2">
                                <i data-lucide="check" class="w-3.5 h-3.5 text-[#f97316] shrink-0"></i>
                                <span>Aman & Ramah untuk Anabul Penakut</span>
                            </li>
                        </ul>
                    </div>
                </div>

            </div>
        </div>
    </section>

    <!-- Peta Interaktif & Google Maps -->
    <section class="py-12 sm:py-16 bg-[#faf8ff] border-t border-stone-200/80">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            
            <div class="reveal-on-scroll w-full rounded-3xl overflow-hidden border-2 border-stone-200 shadow-xl bg-stone-100 relative h-[480px] sm:h-[580px] lg:h-[640px]">
                <iframe 
                    src="https://maps.google.com/maps?q=H6HV%2BW6+Purwokerto+Lor,+Kabupaten+Banyumas,+Jawa+Tengah&t=&z=16&ie=UTF8&iwloc=&output=embed" 
                    width="100%" 
                    height="100%" 
                    style="border:0;" 
                    allowfullscreen="" 
                    loading="lazy" 
                    referrerpolicy="no-referrer-when-downgrade"
                    title="Peta Lokasi MEOW Pet Shop n Care Purwokerto">
                </iframe>
                
                <!-- Open in Maps di Pojok Kiri Atas (Style Web MEOW Pet Shop) -->
                <div class="absolute top-2.5 left-2.5 sm:top-3.5 sm:left-3.5 z-10 w-[250px] sm:w-[265px] bg-white rounded-2xl p-3.5 border border-stone-200/90 shadow-xl transition-all duration-300">
                    <div class="flex items-start gap-2.5">
                        <div class="w-8 h-8 rounded-xl bg-orange-100 text-[#f97316] flex items-center justify-center shrink-0 shadow-2xs mt-0.5">
                            <i data-lucide="map-pin" class="w-4 h-4"></i>
                        </div>
                        <div class="min-w-0 flex-1">
                            <h4 class="font-extrabold text-[#131b2e] text-xs sm:text-sm truncate">{{ config('store.name') }}</h4>
                            <p class="text-[11px] text-stone-500 leading-tight mt-0.5">{{ config('store.address') }}</p>
                        </div>
                    </div>
                    
                    <div class="mt-3 pt-2.5 border-t border-stone-100">
                        <a href="https://maps.google.com/?q=H6HV%2BW6+Purwokerto+Lor,+Kabupaten+Banyumas,+Jawa+Tengah" 
                           target="_blank" 
                           rel="noopener noreferrer" 
                           class="w-full flex items-center justify-center gap-1.5 py-2.5 px-3 rounded-xl bg-[#f97316] hover:bg-[#ea580c] text-white text-xs font-bold shadow-xs hover:shadow-md active:scale-95 transition-all group"
                           title="Buka rute di Google Maps">
                            <span>Open in Maps</span>
                            <i data-lucide="external-link" class="w-3.5 h-3.5 group-hover:translate-x-0.5 group-hover:-translate-y-0.5 transition-transform"></i>
                        </a>
                    </div>
                </div>
            </div>

        </div>
    </section>

    <!-- Area Jangkauan Delivery Purwokerto & Sekitarnya -->
    <section class="py-16 sm:py-20 bg-white">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            
            <div class="text-center max-w-3xl mx-auto space-y-3 mb-14 reveal-on-scroll">
                <h2 class="text-3xl sm:text-4xl font-extrabold text-[#131b2e] tracking-tight">
                    Jangkauan Pengantaran & Delivery Cepat
                </h2>
                <p class="text-stone-600 text-sm sm:text-base leading-relaxed">
                    Tidak sempat datang ke toko? Kurir kami siap mengantarkan pakan karungan, pasir wangi, obat kutu/jamur, dan aksesoris langsung ke depan pintu Anda.
                </p>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">
                
                <div class="reveal-on-scroll reveal-delay-1 hover-lift p-6 rounded-3xl bg-[#faf8ff] hover:bg-white border border-stone-200 shadow-xs hover:border-orange-300 hover:shadow-xl group transition-all duration-300 space-y-3">
                    <div class="w-10 h-10 rounded-xl bg-orange-100 text-[#f97316] flex items-center justify-center font-bold text-sm group-hover:scale-110 group-hover:bg-[#f97316] group-hover:text-white transition-all duration-300 shadow-xs">
                        01
                    </div>
                    <h3 class="font-bold text-[#131b2e] group-hover:text-[#f97316] transition-colors">Purwokerto Utara</h3>
                    <p class="text-xs text-stone-600 leading-relaxed">
                        Bancarkembar, Grendeng, Karangwangkal, Pabuaran, Sumampir, Bobosan.
                    </p>
                    <span class="inline-block text-[11px] font-bold text-[#f97316] bg-orange-50 px-2.5 py-1 rounded-lg border border-orange-100">Estimasi Tiba: 30-45 Menit</span>
                </div>

                <div class="reveal-on-scroll reveal-delay-2 hover-lift p-6 rounded-3xl bg-[#faf8ff] hover:bg-white border border-stone-200 shadow-xs hover:border-orange-300 hover:shadow-xl group transition-all duration-300 space-y-3">
                    <div class="w-10 h-10 rounded-xl bg-orange-100 text-[#f97316] flex items-center justify-center font-bold text-sm group-hover:scale-110 group-hover:bg-[#f97316] group-hover:text-white transition-all duration-300 shadow-xs">
                        02
                    </div>
                    <h3 class="font-bold text-[#131b2e] group-hover:text-[#f97316] transition-colors">Purwokerto Timur</h3>
                    <p class="text-xs text-stone-600 leading-relaxed">
                        Arcawinangun, Kranji, Mersi, Purwokerto Wetan, Purwokerto Lor, Sokanegara.
                    </p>
                    <span class="inline-block text-[11px] font-bold text-[#f97316] bg-orange-50 px-2.5 py-1 rounded-lg border border-orange-100">Estimasi Tiba: 30-60 Menit</span>
                </div>

                <div class="reveal-on-scroll reveal-delay-3 hover-lift p-6 rounded-3xl bg-[#faf8ff] hover:bg-white border border-stone-200 shadow-xs hover:border-orange-300 hover:shadow-xl group transition-all duration-300 space-y-3">
                    <div class="w-10 h-10 rounded-xl bg-orange-100 text-[#f97316] flex items-center justify-center font-bold text-sm group-hover:scale-110 group-hover:bg-[#f97316] group-hover:text-white transition-all duration-300 shadow-xs">
                        03
                    </div>
                    <h3 class="font-bold text-[#131b2e] group-hover:text-[#f97316] transition-colors">Purwokerto Barat & Selatan</h3>
                    <p class="text-xs text-stone-600 leading-relaxed">
                        Kedungwuluh, Kober, Pasirmuncang, Berkoh, Karangklesem, Karangpucung, Tanjung, Teluk.
                    </p>
                    <span class="inline-block text-[11px] font-bold text-[#f97316] bg-orange-50 px-2.5 py-1 rounded-lg border border-orange-100">Estimasi Tiba: 45-60 Menit</span>
                </div>

                <div class="reveal-on-scroll reveal-delay-4 hover-lift p-6 rounded-3xl bg-[#faf8ff] hover:bg-white border border-stone-200 shadow-xs hover:border-orange-300 hover:shadow-xl group transition-all duration-300 space-y-3">
                    <div class="w-10 h-10 rounded-xl bg-orange-100 text-[#f97316] flex items-center justify-center font-bold text-sm group-hover:scale-110 group-hover:bg-[#f97316] group-hover:text-white transition-all duration-300 shadow-xs">
                        04
                    </div>
                    <h3 class="font-bold text-[#131b2e] group-hover:text-[#f97316] transition-colors">Area Penyangga</h3>
                    <p class="text-xs text-stone-600 leading-relaxed">
                        Sokaraja, Baturraden, Sumbang, Karanglewas, Patikraja, Kembaran.
                    </p>
                    <span class="inline-block text-[11px] font-bold text-[#f97316] bg-orange-50 px-2.5 py-1 rounded-lg border border-orange-100">Jadwal Pengiriman Harian</span>
                </div>

            </div>

        </div>
    </section>

    <!-- Foto Toko & Klinik MEOW Purwokerto -->
    <section class="py-16 sm:py-20 bg-[#faf8ff] border-t border-stone-200/80">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            
            <div class="text-center max-w-3xl mx-auto space-y-3 mb-14 reveal-on-scroll">
                <h2 class="text-3xl sm:text-4xl font-extrabold text-[#131b2e] tracking-tight">
                    Tampak Bangunan & Interior Toko Kami
                </h2>
                <p class="text-stone-600 text-sm sm:text-base leading-relaxed">
                    Lihat suasana nyata MEOW Pet Shop n Care Purwokerto sebelum berkunjung langsung.
                </p>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                
                <div class="reveal-on-scroll reveal-delay-1 hover-lift rounded-3xl overflow-hidden border border-stone-200 shadow-xs hover:border-orange-300 hover:shadow-xl group relative h-72 transition-all duration-300">
                    <img src="{{ asset('images/store-banner.jpg') }}" alt="Tampak Depan Plang Toko MEOW Purwokerto" class="w-full h-full object-cover group-hover:scale-110 transition-transform duration-700 ease-out">
                    <div class="absolute inset-0 bg-gradient-to-t from-black/75 via-black/20 to-transparent flex items-end p-5">
                        <div class="transform group-hover:-translate-y-1 transition-transform duration-300">
                            <p class="text-sm font-bold text-white">Tampak Depan & Plang Toko</p>
                            <p class="text-xs text-stone-200">{{ config('store.address') }}</p>
                        </div>
                    </div>
                </div>

                <div class="reveal-on-scroll reveal-delay-2 hover-lift rounded-3xl overflow-hidden border border-stone-200 shadow-xs hover:border-orange-300 hover:shadow-xl group relative h-72 transition-all duration-300">
                    <img src="{{ asset('images/store-interior.jpg') }}" alt="Supermarket Pet Food & Aksesoris" class="w-full h-full object-cover group-hover:scale-110 transition-transform duration-700 ease-out">
                    <div class="absolute inset-0 bg-gradient-to-t from-black/75 via-black/20 to-transparent flex items-end p-5">
                        <div class="transform group-hover:-translate-y-1 transition-transform duration-300">
                            <p class="text-sm font-bold text-white">Area Toko & Pakan Lengkap</p>
                            <p class="text-xs text-stone-200">Ruangan ber-AC sejuk & bersih</p>
                        </div>
                    </div>
                </div>

                <div class="reveal-on-scroll reveal-delay-3 hover-lift rounded-3xl overflow-hidden border border-stone-200 shadow-xs hover:border-orange-300 hover:shadow-xl group relative h-72 transition-all duration-300">
                    <img src="{{ asset('images/vet-examination.jpg') }}" alt="Klinik Dokter Hewan Purwokerto" class="w-full h-full object-cover group-hover:scale-110 transition-transform duration-700 ease-out">
                    <div class="absolute inset-0 bg-gradient-to-t from-black/75 via-black/20 to-transparent flex items-end p-5">
                        <div class="transform group-hover:-translate-y-1 transition-transform duration-300">
                            <p class="text-sm font-bold text-white">Ruang Klinik & Rawat Dokter</p>
                            <p class="text-xs text-stone-200">Peralatan medis steril & nyaman</p>
                        </div>
                    </div>
                </div>

            </div>
        </div>
    </section>

    <!-- Bottom Quick Form & CTA -->
    <section class="py-16 bg-gradient-to-r from-orange-500 via-[#f97316] to-amber-600 text-white">
        <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 text-center space-y-6 reveal-on-scroll">
            <h2 class="text-3xl sm:text-4xl font-extrabold tracking-tight">
                Ada Pertanyaan Seputar Lokasi atau Produk?
            </h2>
            <p class="text-orange-100 text-sm sm:text-base max-w-2xl mx-auto leading-relaxed">
                Staf ramah kami siap membantu menjawab pertanyaan Anda melalui WhatsApp ({{ config('store.open_hours') }}).
            </p>
            <div class="pt-2">
                <a href="https://wa.me/{{ config('store.whatsapp_number') }}?text=Halo%20MEOW%20Pet%20Shop%20Purwokerto,%20saya%20ingin%20tanya%20info%20toko"
                   target="_blank"
                   class="inline-flex items-center gap-2.5 px-8 py-4 rounded-full bg-white hover:bg-stone-100 text-stone-900 font-extrabold text-sm sm:text-base shadow-xl hover:shadow-2xl hover:-translate-y-0.5 active:translate-y-0 active:scale-95 transition-all duration-300">
                    <i data-lucide="message-circle" class="w-5 h-5 text-[#f97316]"></i>
                    <span>Hubungi WhatsApp Sekarang ({{ config('store.phone_display') }})</span>
                </a>
            </div>
        </div>
    </section>

@endsection

@push('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function () {
        if (window.createLucideIcons) {
            window.createLucideIcons();
        }

        // Minimalist Scroll-Reveal Animations with IntersectionObserver
        const revealElements = document.querySelectorAll('.reveal-on-scroll');
        if (revealElements.length > 0) {
            if ('IntersectionObserver' in window) {
                const revealObserver = new IntersectionObserver((entries, observer) => {
                    entries.forEach(entry => {
                        if (entry.isIntersecting) {
                            entry.target.classList.add('is-revealed');
                            observer.unobserve(entry.target);
                        }
                    });
                }, {
                    root: null,
                    rootMargin: '0px 0px -40px 0px',
                    threshold: 0.08
                });

                revealElements.forEach(el => {
                    const rect = el.getBoundingClientRect();
                    if (rect.top < window.innerHeight && rect.bottom > 0) {
                        el.classList.add('is-revealed');
                    } else {
                        revealObserver.observe(el);
                    }
                });
            } else {
                revealElements.forEach(el => el.classList.add('is-revealed'));
            }
        }
    });
</script>
@endpush
