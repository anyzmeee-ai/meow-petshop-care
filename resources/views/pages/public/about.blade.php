@extends('layouts.public')

@section('title', 'Tentang Kami | MEOW Pet Shop n Care Purwokerto')
@section('meta_description', 'Profil lengkap MEOW Pet Shop n Care Purwokerto. Pusat dokter hewan terpercaya, salon grooming, penitipan ber-AC, dan perlengkapan hewan terlengkap di Banyumas.')

@section('content')
    @php
        $about = $aboutContent ?? \App\Support\WebsiteContent::about();
    @endphp

    <!-- Kisah Kami & Filosofi -->
    <section class="py-12 sm:py-16 lg:py-20 bg-gradient-to-b from-orange-100/50 via-[#faf8ff] to-[#faf8ff] border-b border-orange-100/80 overflow-hidden">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            
            <!-- Judul di Atas -->
            <div class="text-center max-w-4xl mx-auto space-y-3 mb-12 sm:mb-16 reveal-on-scroll">
                <h1 class="text-3xl sm:text-4xl lg:text-5xl font-extrabold text-[#131b2e] tracking-tight leading-tight">
                    {{ $about['hero_title_line1'] }} <br class="hidden sm:inline">
                    {{ $about['hero_title_line2'] }}
                </h1>
            </div>

            <div class="grid grid-cols-1 lg:grid-cols-12 gap-12 items-center">
                
                <!-- Left: Story Narrative -->
                <div class="lg:col-span-7 space-y-6">
                    <div class="space-y-4 text-stone-600 text-sm sm:text-base leading-relaxed reveal-on-scroll">
                        @foreach ($about['paragraphs'] as $paragraph)
                            <p>{{ $paragraph }}</p>
                        @endforeach
                    </div>

                    <!-- Stats Highlight with Interactive Animated Counters -->
                    <div class="grid grid-cols-2 gap-3 sm:gap-4 pt-2">
                        @foreach ($about['stats'] as $sIdx => $stat)
                        <div class="reveal-on-scroll reveal-delay-{{ ($sIdx % 4) + 1 }} hover-lift p-4 sm:p-5 rounded-2xl bg-white border border-stone-200/80 shadow-xs hover:border-orange-300 hover:shadow-lg transition-all duration-300 group">
                            <div class="flex items-baseline gap-1">
                                <span class="text-2xl sm:text-4xl font-extrabold text-[#f97316] tracking-tight stat-counter" data-target="{{ (int) $stat['target'] }}" data-suffix="{{ $stat['suffix'] }}">0</span>
                            </div>
                            <h4 class="font-bold text-sm text-[#131b2e] mt-1 group-hover:text-[#f97316] transition-colors">{{ $stat['label'] }}</h4>
                            <p class="text-xs text-stone-500 mt-0.5">{{ $stat['subtitle'] }}</p>
                        </div>
                        @endforeach
                    </div>
                </div>

                <!-- Right: Visual Image with Floating Decorative Badge -->
                <div class="lg:col-span-5 reveal-on-scroll reveal-delay-2">
                    <div class="relative">
                        <div class="rounded-3xl overflow-hidden shadow-xl group border-2 border-white bg-stone-100">
                            <img src="{{ \App\Support\WebsiteContent::imageUrl($about['hero_image'], 'images/hero-pets.jpg') }}" 
                                 alt="{{ config('store.name') }}" 
                                 class="w-full h-80 sm:h-96 lg:h-[420px] object-cover object-center group-hover:scale-105 transition-transform duration-700">
                        </div>

                        <!-- Floating Decorative Badge -->
                        <div class="absolute bottom-3 left-3 sm:bottom-6 sm:-left-6 bg-white/95 backdrop-blur-md rounded-2xl p-3.5 sm:p-4 shadow-xl border border-stone-200/90 flex items-center gap-3 sm:gap-3.5 animate-float-gentle max-w-[calc(100%-1.5rem)] sm:max-w-[270px]">
                            <div class="w-10 h-10 rounded-xl bg-orange-100 flex items-center justify-center text-[#f97316] shrink-0 shadow-xs">
                                <i data-lucide="shield-check" class="w-5 h-5"></i>
                            </div>
                            <div>
                                <p class="text-xs font-bold text-stone-900 leading-tight">{{ $about['hero_badge_title'] }}</p>
                                <p class="text-[11px] text-stone-500 mt-0.5">{{ $about['hero_badge_subtitle'] }}</p>
                            </div>
                        </div>
                    </div>
                </div>

            </div>
        </div>
    </section>

    <!-- Visi & Misi -->
    <section class="py-16 sm:py-20 bg-[#faf8ff] border-t border-stone-200/80">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            
            <div class="text-center max-w-3xl mx-auto space-y-3 mb-14 reveal-on-scroll">
                <h2 class="text-3xl sm:text-4xl font-extrabold text-[#131b2e] tracking-tight">
                    {{ $about['vision_mission_title'] }}
                </h2>
                <p class="text-stone-600 text-sm sm:text-base leading-relaxed">
                    {{ $about['vision_mission_subtitle'] }}
                </p>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-8 items-stretch">
                
                <!-- Card Visi -->
                <div class="reveal-on-scroll reveal-delay-1 hover-lift p-8 sm:p-10 rounded-3xl bg-white border border-stone-200 shadow-sm hover:border-orange-300 hover:shadow-xl hover:shadow-orange-500/5 group transition-all duration-300 space-y-5 flex flex-col justify-between">
                    <div>
                        <span class="text-xs font-bold text-[#f97316] tracking-wider uppercase block">{{ $about['vision_label'] }}</span>
                        <h3 class="text-2xl font-extrabold text-[#131b2e] mt-2 group-hover:text-[#f97316] transition-colors">
                            {{ $about['vision_title'] }}
                        </h3>
                        <p class="text-stone-600 text-sm leading-relaxed mt-4">
                            {{ $about['vision_body'] }}
                        </p>
                    </div>

                    <div class="pt-4 border-t border-stone-100 flex items-center gap-2 text-xs font-bold text-[#f97316]">
                        <i data-lucide="sparkles" class="w-4 h-4"></i>
                        <span>{{ $about['vision_footer'] }}</span>
                    </div>
                </div>

                <!-- Card Misi -->
                <div class="reveal-on-scroll reveal-delay-2 hover-lift p-8 sm:p-10 rounded-3xl bg-white border border-stone-200 shadow-sm hover:border-orange-300 hover:shadow-xl hover:shadow-orange-500/5 group transition-all duration-300 space-y-5">
                    <div>
                        <span class="text-xs font-bold text-[#f97316] tracking-wider uppercase block">{{ $about['mission_label'] }}</span>
                        <h3 class="text-2xl font-extrabold text-[#131b2e] mt-2 group-hover:text-[#f97316] transition-colors">
                            {{ $about['mission_title'] }}
                        </h3>
                    </div>
                    
                    <ul class="space-y-2.5 text-stone-600 text-sm">
                        @foreach ($about['mission_items'] as $mIdx => $missionItem)
                        <li class="flex items-start gap-3 p-2 rounded-xl transition-colors hover:bg-orange-50/60">
                            <span class="w-6 h-6 rounded-lg bg-orange-100 text-[#f97316] text-xs font-bold flex items-center justify-center shrink-0 mt-0.5 group-hover:bg-[#f97316] group-hover:text-white transition-colors">{{ $mIdx + 1 }}</span>
                            <span>{{ $missionItem }}</span>
                        </li>
                        @endforeach
                    </ul>
                </div>

            </div>
        </div>
    </section>

    <!-- Nilai Utama Kami (Core Values) -->
    <section class="py-16 sm:py-20 bg-white">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            
            <div class="text-center max-w-3xl mx-auto space-y-3 mb-14 reveal-on-scroll">
                <h2 class="text-3xl sm:text-4xl font-extrabold text-[#131b2e] tracking-tight">
                    {{ $about['values_title'] }}
                </h2>
                <p class="text-stone-600 text-sm sm:text-base leading-relaxed">
                    {{ $about['values_subtitle'] }}
                </p>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">
                @foreach ($about['values'] as $vIdx => $val)
                <div class="reveal-on-scroll reveal-delay-{{ ($vIdx % 4) + 1 }} hover-lift p-6 rounded-3xl bg-[#faf8ff] hover:bg-white border border-stone-200 shadow-xs hover:border-orange-300 hover:shadow-xl group transition-all duration-300 flex flex-col justify-between">
                    <div>
                        <div class="flex items-center gap-3.5 mb-3.5">
                            <div class="w-12 h-12 rounded-2xl bg-orange-100 text-[#f97316] flex items-center justify-center shrink-0 group-hover:scale-110 group-hover:bg-[#f97316] group-hover:text-white group-hover:rotate-3 transition-all duration-300 shadow-xs">
                                <i data-lucide="{{ $val['icon'] ?? 'heart' }}" class="w-5 h-5"></i>
                            </div>
                            <h3 class="text-base font-bold text-[#131b2e] leading-snug group-hover:text-[#f97316] transition-colors">{{ $val['title'] }}</h3>
                        </div>
                        <p class="text-xs text-stone-600 leading-relaxed">
                            {{ $val['description'] }}
                        </p>
                    </div>
                </div>
                @endforeach
            </div>
        </div>
    </section>

    <!-- Tim Dokter & Ahli Kami -->
    <section class="py-16 sm:py-20 bg-[#faf8ff] border-t border-stone-200/80">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            
            <div class="text-center max-w-3xl mx-auto space-y-3 mb-14 reveal-on-scroll">
                <h2 class="text-3xl sm:text-4xl font-extrabold text-[#131b2e] tracking-tight">
                    {{ $about['team_title'] }}
                </h2>
                <p class="text-stone-600 text-sm sm:text-base leading-relaxed">
                    {{ $about['team_subtitle'] }}
                </p>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
                @foreach ($about['team'] as $tIdx => $member)
                <div class="reveal-on-scroll reveal-delay-{{ ($tIdx % 3) + 1 }} hover-lift rounded-3xl bg-white border border-stone-200 overflow-hidden shadow-xs hover:border-orange-300 hover:shadow-xl group transition-all duration-300 flex flex-col justify-between">
                    <div>
                        <div class="h-64 overflow-hidden bg-stone-100 relative">
                            <img src="{{ \App\Support\WebsiteContent::imageUrl($member['image'], 'images/avatar-risa.jpg') }}" 
                                 alt="{{ $member['name'] }}" 
                                 class="w-full h-full object-cover object-top group-hover:scale-108 transition-transform duration-700 ease-out">
                            @if (! empty($member['badge']))
                            <div class="absolute top-3 right-3 bg-white/90 backdrop-blur-xs px-3 py-1 rounded-full text-[11px] font-bold text-[#9d4300] shadow-xs group-hover:bg-[#f97316] group-hover:text-white transition-colors">
                                {{ $member['badge'] }}
                            </div>
                            @endif
                        </div>
                        <div class="p-6 space-y-2">
                            <h3 class="text-lg font-bold text-[#131b2e] group-hover:text-[#f97316] transition-colors">{{ $member['name'] }}</h3>
                            @if (! empty($member['role']))
                                <p class="text-xs font-semibold text-[#f97316]">{{ $member['role'] }}</p>
                            @endif
                            <p class="text-xs text-stone-600 leading-relaxed pt-1">
                                {{ $member['bio'] }}
                            </p>
                        </div>
                    </div>
                </div>
                @endforeach
            </div>
        </div>
    </section>

    <!-- Galeri Fasilitas Kami -->
    <section class="py-16 sm:py-20 bg-white">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            
            <div class="text-center max-w-3xl mx-auto space-y-3 mb-14 reveal-on-scroll">
                <h2 class="text-3xl sm:text-4xl font-extrabold text-[#131b2e] tracking-tight">
                    {{ $about['gallery_title'] }}
                </h2>
                <p class="text-stone-600 text-sm sm:text-base leading-relaxed">
                    {{ $about['gallery_subtitle'] }}
                </p>
            </div>

            <div class="grid grid-cols-2 lg:grid-cols-4 gap-3 sm:gap-6">
                @foreach ($about['gallery'] as $gIdx => $photo)
                <div class="reveal-on-scroll reveal-delay-{{ ($gIdx % 4) + 1 }} hover-lift rounded-2xl overflow-hidden border border-stone-200 shadow-xs hover:border-orange-300 hover:shadow-xl group relative h-44 sm:h-64 transition-all duration-300">
                    <img src="{{ \App\Support\WebsiteContent::imageUrl($photo['image']) }}" alt="{{ $photo['title'] }}" class="w-full h-full object-cover group-hover:scale-110 transition-transform duration-700 ease-out">
                    <div class="absolute inset-0 bg-gradient-to-t from-black/75 via-black/20 to-transparent flex items-end p-4">
                        <div class="transform group-hover:-translate-y-1 transition-transform duration-300">
                            <p class="text-xs font-bold text-white">{{ $photo['title'] }}</p>
                            <p class="text-[11px] text-stone-200">{{ $photo['subtitle'] }}</p>
                        </div>
                    </div>
                </div>
                @endforeach
            </div>
        </div>
    </section>

    <!-- Bottom CTA Banner -->
    <section class="py-16 bg-gradient-to-r from-orange-500 via-[#f97316] to-amber-600 text-white">
        <div class="max-w-5xl mx-auto px-4 sm:px-6 lg:px-8 text-center space-y-6 reveal-on-scroll">
            <h2 class="text-3xl sm:text-4xl font-extrabold tracking-tight">
                Siap Memanjakan Anabul Anda Hari Ini?
            </h2>
            <p class="text-orange-100 text-sm sm:text-base max-w-2xl mx-auto leading-relaxed">
                Kunjungi toko kami di {{ config('store.address') }} atau hubungi tim customer service kami untuk konsultasi kesehatan hewan, reservasi grooming, dan delivery pakan langsung.
            </p>
            <div class="flex flex-col sm:flex-row items-center justify-center gap-4 pt-2">
                <a href="https://wa.me/{{ config('store.whatsapp_number') }}?text=Halo%20MEOW%20Pet%20Shop%20Purwokerto,%20saya%20ingin%20tanya%20layanan"
                   target="_blank"
                   class="inline-flex items-center gap-2 px-8 py-3.5 rounded-full bg-white hover:bg-stone-100 text-stone-900 font-extrabold text-sm shadow-xl hover:shadow-2xl hover:-translate-y-0.5 active:translate-y-0 active:scale-95 transition-all duration-300">
                    <i data-lucide="message-circle" class="w-5 h-5 text-[#f97316]"></i>
                    <span>Hubungi WhatsApp Kami</span>
                </a>
                <a href="{{ route('location') }}"
                   class="inline-flex items-center gap-2 px-8 py-3.5 rounded-full bg-orange-700/50 hover:bg-orange-700/80 text-white font-bold text-sm border border-white/30 backdrop-blur-xs hover:shadow-xl hover:-translate-y-0.5 active:translate-y-0 transition-all duration-300">
                    <i data-lucide="map-pin" class="w-4 h-4"></i>
                    <span>Lihat Lokasi & Jam Buka</span>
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

        // Smooth Animated Number Counters for Stats
        const counterElements = document.querySelectorAll('.stat-counter');
        if (counterElements.length > 0) {
            const animateCounter = (el) => {
                const target = parseInt(el.getAttribute('data-target'), 10);
                const suffix = el.getAttribute('data-suffix') || '';
                const duration = 1600; // ms
                const startTime = performance.now();

                const updateCount = (currentTime) => {
                    const elapsed = currentTime - startTime;
                    const progress = Math.min(elapsed / duration, 1);
                    // Ease-out exponential formula for polished feel
                    const easeOutProgress = progress === 1 ? 1 : 1 - Math.pow(2, -10 * progress);
                    const currentVal = Math.floor(easeOutProgress * target);

                    // Indonesian number formatting (e.g. 2.500)
                    el.textContent = currentVal.toLocaleString('id-ID') + suffix;

                    if (progress < 1) {
                        requestAnimationFrame(updateCount);
                    } else {
                        el.textContent = target.toLocaleString('id-ID') + suffix;
                    }
                };

                requestAnimationFrame(updateCount);
            };

            if ('IntersectionObserver' in window) {
                const counterObserver = new IntersectionObserver((entries, observer) => {
                    entries.forEach(entry => {
                        if (entry.isIntersecting) {
                            animateCounter(entry.target);
                            counterObserver.unobserve(entry.target);
                        }
                    });
                }, { threshold: 0.25 });

                counterElements.forEach(el => counterObserver.observe(el));
            } else {
                counterElements.forEach(el => {
                    const target = parseInt(el.getAttribute('data-target'), 10);
                    const suffix = el.getAttribute('data-suffix') || '';
                    el.textContent = target.toLocaleString('id-ID') + suffix;
                });
            }
        }
    });
</script>
@endpush
