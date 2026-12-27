@extends('layouts.public')

@section('title', 'MEOW Pet Shop n Care Purwokerto | Dokter, Grooming, Boarding & Pet Food')
@section('meta_description', 'Lengkap & terpercaya untuk semua kebutuhan anabul di Purwokerto. Dokter hewan, grooming sehat, pet hotel ber-AC, vaksinasi, pakan berkualitas, dan layanan delivery langsung ke rumah.')

@section('content')

    <!-- Hero Banner Slider (Full-Width Edge-to-Edge, Zero Gap on Top, Left, Right) -->
    @php
        $sliderBanners = $homeBanners ?? \App\Support\WebsiteContent::activeHomeBanners();
    @endphp
    <section id="tentang" class="w-full p-0 m-0 overflow-hidden relative select-none" style="background-color: {{ $sliderBanners[0]['bg_color'] ?? '#f99b21' }}">
        <div class="relative w-full overflow-hidden aspect-[1920/800]" id="hero-carousel">
            
            <!-- Slides Wrapper -->
            <div id="carousel-track" class="flex w-full h-full transition-transform duration-700 ease-in-out">
                @foreach ($sliderBanners as $idx => $slide)
                <div class="w-full min-w-full max-w-full basis-full flex-none h-full relative overflow-hidden">
                    <div class="w-full h-full relative">
                        <img src="{{ \App\Support\WebsiteContent::imageUrl($slide['image']) }}" 
                             alt="{{ $slide['alt'] }}" 
                             style="background-color: {{ $slide['bg_color'] }}"
                             class="w-full h-full {{ ($slide['fit'] ?? 'cover') === 'contain' ? 'object-contain' : 'object-cover' }} object-center pointer-events-none select-none"
                             loading="{{ $idx === 0 ? 'eager' : 'lazy' }}">
                    </div>
                </div>
                @endforeach
            </div>

            @if (count($sliderBanners) > 1)
            <!-- Navigation Arrows (Always clearly visible on left and right) -->
            <button type="button" 
                    id="carousel-prev" 
                    class="absolute left-2 sm:left-5 lg:left-7 top-1/2 -translate-y-1/2 w-8 h-8 sm:w-12 sm:h-12 lg:w-14 lg:h-14 rounded-full bg-white/90 hover:bg-[#f97316] text-stone-800 hover:text-white backdrop-blur-md flex items-center justify-center transition-all duration-200 shadow-xl hover:scale-110 active:scale-95 z-30 cursor-pointer border border-stone-200/60"
                    aria-label="Slide Sebelumnya"
                    title="Slide Sebelumnya">
                <i data-lucide="chevron-left" class="w-4 h-4 sm:w-6 sm:h-6 lg:w-7 lg:h-7 stroke-[2.5]"></i>
            </button>

            <button type="button" 
                    id="carousel-next" 
                    class="absolute right-2 sm:right-5 lg:right-7 top-1/2 -translate-y-1/2 w-8 h-8 sm:w-12 sm:h-12 lg:w-14 lg:h-14 rounded-full bg-white/90 hover:bg-[#f97316] text-stone-800 hover:text-white backdrop-blur-md flex items-center justify-center transition-all duration-200 shadow-xl hover:scale-110 active:scale-95 z-30 cursor-pointer border border-stone-200/60"
                    aria-label="Slide Selanjutnya"
                    title="Slide Selanjutnya">
                <i data-lucide="chevron-right" class="w-4 h-4 sm:w-6 sm:h-6 lg:w-7 lg:h-7 stroke-[2.5]"></i>
            </button>

            <!-- Indicator Dots -->
            <div class="absolute bottom-2 sm:bottom-3.5 left-1/2 -translate-x-1/2 flex items-center gap-1.5 sm:gap-2 z-30 bg-black/50 backdrop-blur-md px-3 py-1 rounded-full shadow-md">
                @foreach ($sliderBanners as $idx => $slide)
                    <button type="button" class="carousel-dot h-2 sm:h-2.5 rounded-full transition-all duration-300 {{ $idx === 0 ? 'w-6 sm:w-7 bg-[#f97316]' : 'w-2 sm:w-2.5 bg-white/60 hover:bg-white' }} cursor-pointer" data-slide="{{ $idx }}" aria-label="Slide {{ $idx + 1 }}"></button>
                @endforeach
            </div>
            @endif

        </div>
    </section>


    <!-- Popular Products Section (Matching Screenshot) -->
    <section class="py-16 sm:py-20 bg-white border-t border-stone-200/80">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            
            <div class="flex flex-col md:flex-row md:items-end justify-between gap-6 mb-12 reveal-on-scroll">
                <div>
                    <h2 class="text-2xl sm:text-3xl lg:text-4xl font-extrabold text-[#131b2e] tracking-tight">
                        Pet Food, Nutrisi & Aksesoris Populer
                    </h2>
                </div>

                <!-- Product Filter Pills (Matching Screenshot) -->
                <div class="flex items-center gap-2 overflow-x-auto pb-1 [scrollbar-width:none] [&::-webkit-scrollbar]:hidden">
                    <a href="{{ route('catalog') }}" class="px-4 py-2 rounded-full text-xs font-bold bg-[#f97316] text-white shadow-xs active:scale-95 transition-all whitespace-nowrap shrink-0">
                        Semua
                    </a>
                    @if(isset($categories))
                        @foreach($categories as $cat)
                            <a href="{{ route('catalog', ['category' => $cat->slug]) }}" class="px-4 py-2 rounded-full text-xs font-bold bg-stone-100 hover:bg-stone-200 text-stone-700 active:scale-95 transition-all whitespace-nowrap shrink-0">
                                {{ $cat->name }}
                            </a>
                        @endforeach
                    @endif
                </div>
            </div>

            <!-- Products Grid (Dynamic from Database) -->
            <div class="grid grid-cols-2 lg:grid-cols-4 gap-3 sm:gap-6">
                @forelse($featuredProducts ?? [] as $index => $product)
                <div class="reveal-on-scroll reveal-delay-{{ ($index % 4) + 1 }} hover-lift bg-white rounded-2xl sm:rounded-3xl p-3 sm:p-5 border border-stone-200/90 shadow-xs hover:shadow-xl hover:border-orange-300 flex flex-col justify-between group">
                    <div>
                        <!-- Stock Status -->
                        <div class="flex flex-wrap items-center justify-between gap-1.5 sm:gap-2 mb-2 sm:mb-3">
                            @if($product->stock > 0)
                                <span class="inline-flex items-center px-2 sm:px-2.5 py-0.5 rounded-full text-[10px] font-bold bg-emerald-50 text-emerald-700 border border-emerald-200/60">
                                    In Stock ({{ $product->stock }})
                                </span>
                            @else
                                <span class="inline-flex items-center px-2 sm:px-2.5 py-0.5 rounded-full text-[10px] font-bold bg-slate-200 text-slate-600">
                                    Stok Habis
                                </span>
                            @endif

                            @if($product->is_featured)
                                <span class="inline-flex items-center px-2 py-0.5 rounded-full text-[10px] font-bold bg-amber-50 text-amber-700 border border-amber-200/60">
                                    Populer
                                </span>
                            @endif
                        </div>

                        <!-- Product Image Area -->
                        <div class="aspect-square w-full rounded-xl sm:rounded-2xl overflow-hidden mb-2.5 sm:mb-4 bg-stone-50 border border-stone-100 relative group/img">
                            <img src="{{ $product->image_url }}" alt="{{ $product->name }}" loading="lazy" decoding="async" onerror="this.onerror=null;this.src='{{ \App\Models\Product::fallbackImageUrl() }}';" class="w-full h-full object-cover transition-transform duration-500 ease-out {{ $product->stock > 0 ? 'group-hover:scale-105' : 'opacity-60 grayscale-[30%]' }}">
                            <button type="button" 
                                    class="wishlist-toggle-btn absolute top-2 right-2 sm:top-3 sm:right-3 w-8 h-8 sm:w-9 sm:h-9 rounded-full bg-white/90 hover:bg-white text-stone-400 hover:text-rose-500 shadow-sm flex items-center justify-center transition-all z-10 hover:scale-110 active:scale-90 cursor-pointer"
                                    data-id="{{ $product->id }}"
                                    data-slug="{{ $product->slug }}"
                                    data-name="{{ $product->name }}"
                                    data-price="{{ $product->price }}"
                                    data-price-label="{{ $product->formatted_price }}"
                                    data-image="{{ $product->image_url }}"
                                    title="Tambah ke Favorit"
                                    aria-label="Tambah ke Favorit">
                                <i data-lucide="heart" class="w-4 h-4 transition-colors"></i>
                            </button>
                        </div>

                        <span class="text-[10px] font-bold uppercase tracking-wider text-stone-400 block">{{ $product->category->name ?? 'PRODUK' }}</span>
                        <h4 class="font-bold text-[#131b2e] text-xs sm:text-sm mt-0.5 line-clamp-2 group-hover:text-[#f97316] transition-colors">{{ $product->name }}</h4>
                        <div class="flex flex-wrap items-center gap-1 text-[11px] sm:text-xs text-stone-500 mt-1.5 sm:mt-2">
                            <span>⭐ {{ $product->rating }}</span>
                            <span>({{ $product->sold_count }}+ Terjual)</span>
                        </div>

                        @if($product->is_vet_recommended)
                            <div class="mt-2 space-y-1">
                                <span title="Konsultasikan dosis pemakaian dengan dokter hewan kami."
                                      class="inline-flex items-center gap-1 px-2 sm:px-2.5 py-0.5 rounded-full bg-sky-50 text-sky-700 border border-sky-200 text-[10px] sm:text-[11px] font-medium">
                                    <i data-lucide="stethoscope" class="w-3 h-3 shrink-0"></i>
                                    <span>Rekomendasi Dokter</span>
                                </span>
                                <p class="hidden sm:block text-[11px] text-slate-500 leading-snug">
                                    Konsultasikan dosis pemakaian dengan dokter hewan kami.
                                </p>
                            </div>
                        @endif
                    </div>

                    <div class="pt-3 mt-3 sm:pt-4 sm:mt-4 border-t border-stone-100 flex items-center justify-between gap-2">
                        <div class="min-w-0">
                            @if($product->original_price)
                                <span class="text-[10px] text-stone-400 line-through block">Rp {{ number_format($product->original_price, 0, ',', '.') }}</span>
                            @endif
                            <span class="text-sm sm:text-base font-extrabold text-[#131b2e] block truncate">{{ $product->formatted_price }}</span>
                        </div>
                        @if($product->stock > 0)
                            <button type="button"
                                    class="add-to-cart-btn w-8 h-8 sm:w-10 sm:h-10 shrink-0 rounded-full bg-[#f97316] hover:bg-[#ea580c] text-white flex items-center justify-center shadow-md shadow-orange-500/20 hover:scale-105 active:scale-90 hover:shadow-lg hover:shadow-orange-500/30 transition-all cursor-pointer"
                                    data-id="{{ $product->id }}"
                                    data-slug="{{ $product->slug }}"
                                    data-name="{{ $product->name }}"
                                    data-price="{{ $product->price }}"
                                    data-price-label="{{ $product->formatted_price }}"
                                    data-image="{{ $product->image_url }}"
                                    title="Tambah ke Keranjang"
                                    aria-label="Tambah ke Keranjang">
                                <i data-lucide="shopping-bag" class="w-3.5 h-3.5 sm:w-4 sm:h-4 pointer-events-none"></i>
                            </button>
                        @else
                            <button type="button"
                                    disabled
                                    aria-disabled="true"
                                    class="w-8 h-8 sm:w-10 sm:h-10 shrink-0 rounded-full bg-slate-300 text-white flex items-center justify-center cursor-not-allowed"
                                    title="Stok Habis"
                                    aria-label="Stok Habis">
                                <i data-lucide="shopping-bag" class="w-3.5 h-3.5 sm:w-4 sm:h-4 pointer-events-none"></i>
                            </button>
                        @endif
                    </div>
                </div>
                @empty
                <div class="col-span-full py-12 text-center text-stone-400">
                    <p>Belum ada produk unggulan di database.</p>
                </div>
                @endforelse
            </div>

            <!-- Bottom CTA Button (Matching Screenshot) -->
            <div class="mt-12 text-center reveal-on-scroll">
                <a href="{{ Route::has('catalog') ? route('catalog') : url('/catalog') }}"
                   class="group inline-flex items-center gap-2 px-8 py-3.5 rounded-full bg-white hover:bg-stone-50 text-stone-800 font-bold text-sm border border-stone-200 shadow-xs hover:border-orange-300 hover:shadow-md hover:-translate-y-0.5 transition-all duration-300">
                    <span>Katalog Pakan, Pasir & Aksesoris Selengkapnya</span>
                    <i data-lucide="arrow-right" class="w-4 h-4 text-[#f97316] group-hover:translate-x-1.5 transition-transform duration-200"></i>
                </a>
            </div>

        </div>
    </section>

    <!-- 4 Layanan Utama MEOW Pet Shop n Care -->
    <section id="layanan-unggulan" class="py-16 sm:py-20 bg-white border-t border-stone-200/70">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            
            <div class="text-center max-w-3xl mx-auto space-y-3 mb-14 reveal-on-scroll">
                <h2 class="text-3xl sm:text-4xl font-extrabold text-[#131b2e] tracking-tight">
                    4 Layanan Utama MEOW Pet Shop n Care
                </h2>
                <p class="text-stone-600 text-sm sm:text-base leading-relaxed">
                    Solusi terpadu dan tepercaya untuk segala kebutuhan anabul kesayangan Anda, terintegrasi lengkap dalam satu atap di Purwokerto.
                </p>
            </div>

            <!-- 4 Core Services Grid (Simpel & Elegan) -->
            <div class="grid grid-cols-2 lg:grid-cols-4 gap-3 sm:gap-6 lg:gap-8">
                
                <!-- 01: Shop / Retail -->
                <a href="{{ Route::has('catalog') ? route('catalog') : url('/catalog') }}" 
                   class="reveal-on-scroll reveal-delay-1 relative overflow-hidden bg-white rounded-2xl sm:rounded-3xl p-4 sm:p-7 lg:p-8 pb-5 sm:pb-8 border border-stone-200/80 shadow-xs hover:border-orange-300 hover:shadow-xl hover:shadow-orange-500/10 hover:-translate-y-2 transition-all duration-300 flex flex-col items-center text-center justify-between group">
                    <div class="flex flex-col items-center w-full">
                        <div class="w-12 h-12 sm:w-16 sm:h-16 rounded-full bg-orange-100 text-[#f97316] flex items-center justify-center mb-3 sm:mb-5 group-hover:scale-110 group-hover:rotate-3 group-hover:bg-[#f97316] group-hover:text-white transition-all duration-300 shadow-xs">
                            <i data-lucide="store" class="w-6 h-6 sm:w-8 sm:h-8"></i>
                        </div>
                        <h3 class="text-base sm:text-xl font-bold text-[#131b2e] group-hover:text-[#f97316] transition-colors mb-1.5 sm:mb-2">
                            Shop / Retail
                        </h3>
                        <p class="text-[11px] sm:text-sm text-stone-500 leading-relaxed">
                            Belanja kebutuhan harian, pakan original & nutrisi anabul
                        </p>
                    </div>
                    <div class="mt-4 sm:mt-7 pt-1 sm:pt-2">
                        <span class="inline-flex items-center gap-1 sm:gap-1.5 text-[11px] sm:text-sm font-bold text-[#f97316] group-hover:gap-2.5 transition-all">
                            <span>Beli Sekarang</span>
                            <i data-lucide="arrow-right" class="w-3.5 h-3.5 sm:w-4 sm:h-4 group-hover:translate-x-1 transition-transform"></i>
                        </span>
                    </div>
                    <span class="absolute inset-x-0 bottom-0 h-1 bg-orange-500" aria-hidden="true"></span>
                </a>

                <!-- 02: Klinik Hewan -->
                <a href="{{ Route::has('booking') ? route('booking') : url('/booking') }}" 
                   class="reveal-on-scroll reveal-delay-2 relative overflow-hidden bg-white rounded-2xl sm:rounded-3xl p-4 sm:p-7 lg:p-8 pb-5 sm:pb-8 border border-stone-200/80 shadow-xs hover:border-orange-300 hover:shadow-xl hover:shadow-orange-500/10 hover:-translate-y-2 transition-all duration-300 flex flex-col items-center text-center justify-between group">
                    <div class="flex flex-col items-center w-full">
                        <div class="w-12 h-12 sm:w-16 sm:h-16 rounded-full bg-orange-100 text-[#f97316] flex items-center justify-center mb-3 sm:mb-5 group-hover:scale-110 group-hover:rotate-3 group-hover:bg-[#f97316] group-hover:text-white transition-all duration-300 shadow-xs">
                            <i data-lucide="stethoscope" class="w-6 h-6 sm:w-8 sm:h-8"></i>
                        </div>
                        <h3 class="text-base sm:text-xl font-bold text-[#131b2e] group-hover:text-[#f97316] transition-colors mb-1.5 sm:mb-2">
                            Klinik Hewan
                        </h3>
                        <p class="text-[11px] sm:text-sm text-stone-500 leading-relaxed">
                            Layanan medis dokter, pengobatan & konsultasi kesehatan
                        </p>
                    </div>
                    <div class="mt-4 sm:mt-7 pt-1 sm:pt-2">
                        <span class="inline-flex items-center gap-1 sm:gap-1.5 text-[11px] sm:text-sm font-bold text-[#f97316] group-hover:gap-2.5 transition-all">
                            <span>Booking Layanan</span>
                            <i data-lucide="arrow-right" class="w-3.5 h-3.5 sm:w-4 sm:h-4 group-hover:translate-x-1 transition-transform"></i>
                        </span>
                    </div>
                    <span class="absolute inset-x-0 bottom-0 h-1 bg-orange-500" aria-hidden="true"></span>
                </a>

                <!-- 03: Pet Grooming -->
                <a href="{{ Route::has('booking') ? route('booking') : url('/booking') }}" 
                   class="reveal-on-scroll reveal-delay-3 relative overflow-hidden bg-white rounded-2xl sm:rounded-3xl p-4 sm:p-7 lg:p-8 pb-5 sm:pb-8 border border-stone-200/80 shadow-xs hover:border-orange-300 hover:shadow-xl hover:shadow-orange-500/10 hover:-translate-y-2 transition-all duration-300 flex flex-col items-center text-center justify-between group">
                    <div class="flex flex-col items-center w-full">
                        <div class="w-12 h-12 sm:w-16 sm:h-16 rounded-full bg-orange-100 text-[#f97316] flex items-center justify-center mb-3 sm:mb-5 group-hover:scale-110 group-hover:rotate-3 group-hover:bg-[#f97316] group-hover:text-white transition-all duration-300 shadow-xs">
                            <i data-lucide="scissors" class="w-6 h-6 sm:w-8 sm:h-8"></i>
                        </div>
                        <h3 class="text-base sm:text-xl font-bold text-[#131b2e] group-hover:text-[#f97316] transition-colors mb-1.5 sm:mb-2">
                            Pet Grooming
                        </h3>
                        <p class="text-[11px] sm:text-sm text-stone-500 leading-relaxed">
                            Salon, mandi sehat, medicated kutu/jamur & styling bulu
                        </p>
                    </div>
                    <div class="mt-4 sm:mt-7 pt-1 sm:pt-2">
                        <span class="inline-flex items-center gap-1 sm:gap-1.5 text-[11px] sm:text-sm font-bold text-[#f97316] group-hover:gap-2.5 transition-all">
                            <span>Booking Grooming</span>
                            <i data-lucide="arrow-right" class="w-3.5 h-3.5 sm:w-4 sm:h-4 group-hover:translate-x-1 transition-transform"></i>
                        </span>
                    </div>
                    <span class="absolute inset-x-0 bottom-0 h-1 bg-orange-500" aria-hidden="true"></span>
                </a>

                <!-- 04: Pet Hotel -->
                <a href="{{ Route::has('booking') ? route('booking') : url('/booking') }}" 
                   class="reveal-on-scroll reveal-delay-4 relative overflow-hidden bg-white rounded-2xl sm:rounded-3xl p-4 sm:p-7 lg:p-8 pb-5 sm:pb-8 border border-stone-200/80 shadow-xs hover:border-orange-300 hover:shadow-xl hover:shadow-orange-500/10 hover:-translate-y-2 transition-all duration-300 flex flex-col items-center text-center justify-between group">
                    <div class="flex flex-col items-center w-full">
                        <div class="w-12 h-12 sm:w-16 sm:h-16 rounded-full bg-orange-100 text-[#f97316] flex items-center justify-center mb-3 sm:mb-5 group-hover:scale-110 group-hover:rotate-3 group-hover:bg-[#f97316] group-hover:text-white transition-all duration-300 shadow-xs">
                            <i data-lucide="hotel" class="w-6 h-6 sm:w-8 sm:h-8"></i>
                        </div>
                        <h3 class="text-base sm:text-xl font-bold text-[#131b2e] group-hover:text-[#f97316] transition-colors mb-1.5 sm:mb-2">
                            Pet Hotel
                        </h3>
                        <p class="text-[11px] sm:text-sm text-stone-500 leading-relaxed">
                            Penitipan anabul ber-AC yang nyaman, aman & steril
                        </p>
                    </div>
                    <div class="mt-4 sm:mt-7 pt-1 sm:pt-2">
                        <span class="inline-flex items-center gap-1 sm:gap-1.5 text-[11px] sm:text-sm font-bold text-[#f97316] group-hover:gap-2.5 transition-all">
                            <span>Reservasi Kandang</span>
                            <i data-lucide="arrow-right" class="w-3.5 h-3.5 sm:w-4 sm:h-4 group-hover:translate-x-1 transition-transform"></i>
                        </span>
                    </div>
                    <span class="absolute inset-x-0 bottom-0 h-1 bg-orange-500" aria-hidden="true"></span>
                </a>

            </div>

        </div>
    </section>



    <!-- Testimonials Section (Kepuasan Pemilik Anabul di Purwokerto) -->
    <section class="py-16 sm:py-20 bg-white border-t border-stone-200/80">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="text-center max-w-2xl mx-auto mb-14 space-y-3 reveal-on-scroll">
                <h2 class="text-3xl sm:text-4xl font-extrabold text-[#131b2e] tracking-tight">
                    Kepuasan Pemilik Anabul di Purwokerto
                </h2>
                <p class="text-stone-600 text-sm">
                    Koleksi nyata dari pemilik anabul yang mempercayakan kebutuhan hewan kesayangan di MEOW pet shop n care.
                </p>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                
                <!-- Review 1 -->
                <div class="reveal-on-scroll reveal-delay-1 hover-lift bg-[#faf8ff] hover:bg-white rounded-3xl p-6 border border-stone-200/80 hover:border-orange-200 shadow-xs hover:shadow-md space-y-4 flex flex-col justify-between transition-all duration-300">
                    <div class="space-y-3">
                        <div class="flex text-amber-400 text-sm">
                            ★★★★★
                        </div>
                        <p class="text-stone-700 text-xs sm:text-sm leading-relaxed italic">
                            "Sekarang anabul jadi jauh lebih terawat sejak langganan grooming dan dokter di sini. Groomernya sabar dan telaten banget sama kucing penakut saya. Harganya worth it!"
                        </p>
                    </div>
                    <div class="flex items-center gap-3 pt-3 border-t border-stone-200/60">
                        <img src="{{ asset('images/avatar-risa.jpg') }}" alt="Risa & Anabul" class="w-11 h-11 rounded-full object-cover border-2 border-orange-200 shadow-xs">
                        <div>
                            <h5 class="font-bold text-stone-900 text-xs sm:text-sm">Risa & Anabul</h5>
                            <p class="text-[11px] text-stone-500">Purwokerto Utara</p>
                        </div>
                    </div>
                </div>

                <!-- Review 2 -->
                <div class="reveal-on-scroll reveal-delay-2 hover-lift bg-[#faf8ff] hover:bg-white rounded-3xl p-6 border border-stone-200/80 hover:border-orange-200 shadow-xs hover:shadow-md space-y-4 flex flex-col justify-between transition-all duration-300">
                    <div class="space-y-3">
                        <div class="flex text-amber-400 text-sm">
                            ★★★★★
                        </div>
                        <p class="text-stone-700 text-xs sm:text-sm leading-relaxed italic">
                            "Gak pernah khawatir pas lagi dinas luar kota! Grooming dan boarding bener-bener steril dan ramah anabul. Setiap sore dikirim update video pas lagi makan dan main."
                        </p>
                    </div>
                    <div class="flex items-center gap-3 pt-3 border-t border-stone-200/60">
                        <img src="{{ asset('images/avatar-budi.jpg') }}" alt="Budi Santoso & Koko" class="w-11 h-11 rounded-full object-cover border-2 border-orange-200 shadow-xs">
                        <div>
                            <h5 class="font-bold text-stone-900 text-xs sm:text-sm">Budi Santoso & Koko</h5>
                            <p class="text-[11px] text-stone-500">Purwokerto Selatan</p>
                        </div>
                    </div>
                </div>

                <!-- Review 3 -->
                <div class="reveal-on-scroll reveal-delay-3 hover-lift bg-[#faf8ff] hover:bg-white rounded-3xl p-6 border border-stone-200/80 hover:border-orange-200 shadow-xs hover:shadow-md space-y-4 flex flex-col justify-between transition-all duration-300">
                    <div class="space-y-3">
                        <div class="flex text-amber-400 text-sm">
                            ★★★★★
                        </div>
                        <p class="text-stone-700 text-xs sm:text-sm leading-relaxed italic">
                            "Fasilitas boarding AC-nya bersih dan gak bau sama sekali. Beli pakan lewat WhatsApp juga fast response dan dianterin cepat sampai depan pintu rumah."
                        </p>
                    </div>
                    <div class="flex items-center gap-3 pt-3 border-t border-stone-200/60">
                        <div class="w-11 h-11 rounded-full bg-gradient-to-tr from-emerald-500 to-teal-400 text-white flex items-center justify-center font-bold text-base shadow-xs border-2 border-emerald-200">
                            🐱
                        </div>
                        <div>
                            <h5 class="font-bold text-stone-900 text-xs sm:text-sm">Cindy M. & Luna</h5>
                            <p class="text-[11px] text-stone-500">Banyumas, Purwokerto</p>
                        </div>
                    </div>
                </div>

            </div>
        </div>
    </section>

    <!-- Blog & Tips Edukasi Anabul (Dynamic from Database) -->
    @if(isset($latestPosts) && $latestPosts->isNotEmpty())
    <section class="py-16 sm:py-20 bg-[#faf8ff] border-t border-stone-200/80">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex flex-col sm:flex-row sm:items-end justify-between gap-6 mb-12 reveal-on-scroll">
                <div>
                    <h2 class="text-2xl sm:text-3xl lg:text-4xl font-extrabold text-[#131b2e] tracking-tight">
                        Tips Perawatan & Kesehatan Terkini
                    </h2>
                    <p class="text-stone-500 text-xs sm:text-sm mt-1 max-w-xl">
                        Panduan praktis langsung dari dokter hewan dan tim pet care berpengalaman MEOW Purwokerto.
                    </p>
                </div>

                <a href="{{ route('blog') }}" class="self-start sm:self-auto inline-flex items-center gap-2 px-5 py-2.5 rounded-full bg-white hover:bg-[#f97316] text-stone-700 hover:text-white border border-stone-200/80 hover:border-orange-500 text-xs font-bold transition-all shadow-xs active:scale-95 group shrink-0">
                    <span>Lihat Semua Artikel</span>
                    <i data-lucide="arrow-right" class="w-4 h-4 text-[#f97316] group-hover:text-white transition-colors"></i>
                </a>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
                @foreach($latestPosts as $index => $post)
                <article class="bg-white rounded-3xl overflow-hidden border border-stone-200/90 shadow-xs hover:shadow-xl hover:border-orange-300 hover-lift reveal-on-scroll reveal-delay-{{ $index + 1 }} transition-all duration-300 flex flex-col justify-between group">
                    <div>
                        <div class="relative h-48 overflow-hidden bg-stone-100">
                            <img src="{{ $post->thumbnail ? asset($post->thumbnail) : asset('images/rc-babycat.jpg') }}" alt="{{ $post->title }}" 
                                 class="w-full h-full object-cover group-hover:scale-110 transition-transform duration-500">
                            <span class="absolute top-4 left-4 px-3 py-1 rounded-full text-[11px] font-bold bg-[#f97316] text-white shadow-xs">
                                {{ $post->category }}
                            </span>
                        </div>

                        <div class="p-6 space-y-2.5">
                            <div class="flex items-center gap-2 text-[11px] text-stone-400 font-medium">
                                <span class="text-[#f97316] font-semibold">{{ $post->user->name ?? 'Tim MEOW' }}</span>
                                <span>•</span>
                                <span>{{ $post->published_at ? $post->published_at->format('d M Y') : now()->format('d M Y') }}</span>
                            </div>

                            <a href="{{ route('blog') }}" class="block">
                                <h3 class="font-extrabold text-[#131b2e] text-base leading-snug group-hover:text-[#f97316] transition-colors line-clamp-2">
                                    {{ $post->title }}
                                </h3>
                            </a>

                            <p class="text-xs text-stone-500 leading-relaxed line-clamp-2">
                                {{ $post->excerpt ?: Str::limit(strip_tags($post->content), 100) }}
                            </p>
                        </div>
                    </div>

                    <div class="p-6 pt-0 border-t border-stone-100 mt-2 flex items-center justify-between">
                        <span class="text-[11px] text-stone-400">Tips Anabul Sehat</span>
                        <a href="{{ route('blog') }}" class="inline-flex items-center gap-1.5 text-xs font-bold text-[#f97316] group-hover:translate-x-1.5 transition-transform">
                            <span>Baca Ulasan</span>
                            <i data-lucide="arrow-right" class="w-3.5 h-3.5"></i>
                        </a>
                    </div>
                </article>
                @endforeach
            </div>
        </div>
    </section>
    @endif

    <!-- 4 Jaminan Layanan & Belanja MEOW (Produk Terlengkap, Pengiriman Aman, Pengembalian Mudah, Produk Terjamin) -->
    <section class="py-12 sm:py-16 bg-white border-t border-stone-200/80">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="grid grid-cols-2 lg:grid-cols-4 gap-x-4 gap-y-7 sm:gap-8 lg:gap-0">
                
                <!-- 1. Produk Terlengkap -->
                <div class="reveal-on-scroll reveal-delay-1 relative flex flex-col items-center justify-center text-center lg:flex-row lg:text-left gap-2.5 sm:gap-3 lg:gap-4 px-2 sm:px-4 lg:px-8 group cursor-default">
                    <div class="guarantee-circle w-12 h-12 sm:w-16 sm:h-16 rounded-full flex items-center justify-center shrink-0 text-stone-900 group-hover:-translate-y-1.5 group-hover:scale-105">
                        <i data-lucide="package" class="w-5 h-5 sm:w-7 sm:h-7 stroke-[1.6]"></i>
                    </div>
                    <div class="min-w-0">
                        <h4 class="text-[11px] sm:text-sm font-black uppercase tracking-wide sm:tracking-wider text-stone-900 leading-tight group-hover:text-[#f97316] transition-colors duration-200">
                            PRODUK<br>TERLENGKAP
                        </h4>
                    </div>
                    <!-- Vertical Divider (Desktop) -->
                    <div class="hidden lg:block absolute right-0 top-1/2 -translate-y-1/2 h-12 w-[1px] bg-stone-300" aria-hidden="true"></div>
                </div>

                <!-- 2. Pengiriman Aman -->
                <div class="reveal-on-scroll reveal-delay-2 relative flex flex-col items-center justify-center text-center lg:flex-row lg:text-left gap-2.5 sm:gap-3 lg:gap-4 px-2 sm:px-4 lg:px-8 group cursor-default">
                    <div class="guarantee-circle w-12 h-12 sm:w-16 sm:h-16 rounded-full flex items-center justify-center shrink-0 text-stone-900 group-hover:-translate-y-1.5 group-hover:scale-105">
                        <i data-lucide="gift" class="w-5 h-5 sm:w-7 sm:h-7 stroke-[1.6]"></i>
                    </div>
                    <div class="min-w-0">
                        <h4 class="text-[11px] sm:text-sm font-black uppercase tracking-wide sm:tracking-wider text-stone-900 leading-tight group-hover:text-[#f97316] transition-colors duration-200">
                            PENGIRIMAN<br>AMAN
                        </h4>
                    </div>
                    <!-- Vertical Divider (Desktop) -->
                    <div class="hidden lg:block absolute right-0 top-1/2 -translate-y-1/2 h-12 w-[1px] bg-stone-300" aria-hidden="true"></div>
                </div>

                <!-- 3. Pengembalian Mudah -->
                <div class="reveal-on-scroll reveal-delay-3 relative flex flex-col items-center justify-center text-center lg:flex-row lg:text-left gap-2.5 sm:gap-3 lg:gap-4 px-2 sm:px-4 lg:px-8 group cursor-default">
                    <div class="guarantee-circle w-12 h-12 sm:w-16 sm:h-16 rounded-full flex items-center justify-center shrink-0 text-stone-900 group-hover:-translate-y-1.5 group-hover:scale-105">
                        <i data-lucide="rotate-ccw" class="w-5 h-5 sm:w-7 sm:h-7 stroke-[1.6]"></i>
                    </div>
                    <div class="min-w-0">
                        <h4 class="text-[11px] sm:text-sm font-black uppercase tracking-wide sm:tracking-wider text-stone-900 leading-tight group-hover:text-[#f97316] transition-colors duration-200">
                            PENGEMBALIAN<br>MUDAH
                        </h4>
                    </div>
                    <!-- Vertical Divider (Desktop) -->
                    <div class="hidden lg:block absolute right-0 top-1/2 -translate-y-1/2 h-12 w-[1px] bg-stone-300" aria-hidden="true"></div>
                </div>

                <!-- 4. Produk Terjamin -->
                <div class="reveal-on-scroll reveal-delay-4 relative flex flex-col items-center justify-center text-center lg:flex-row lg:text-left gap-2.5 sm:gap-3 lg:gap-4 px-2 sm:px-4 lg:px-8 group cursor-default">
                    <div class="guarantee-circle w-12 h-12 sm:w-16 sm:h-16 rounded-full flex items-center justify-center shrink-0 text-stone-900 group-hover:-translate-y-1.5 group-hover:scale-105">
                        <i data-lucide="badge-check" class="w-5 h-5 sm:w-7 sm:h-7 stroke-[1.6]"></i>
                    </div>
                    <div class="min-w-0">
                        <h4 class="text-[11px] sm:text-sm font-black uppercase tracking-wide sm:tracking-wider text-stone-900 leading-tight group-hover:text-[#f97316] transition-colors duration-200">
                            PRODUK<br>TERJAMIN
                        </h4>
                    </div>
                </div>

            </div>
        </div>
    </section>

    <!-- Bottom CTA Banner (Mobile & Desktop) -->
    <section class="py-12 sm:py-16 bg-gradient-to-r from-orange-500 via-[#f97316] to-amber-600 text-white">
        <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 text-center space-y-4 sm:space-y-6 reveal-on-scroll">
            <h2 class="text-2xl sm:text-3xl lg:text-4xl font-extrabold tracking-tight leading-tight">
                Siap Memberikan Perawatan Terbaik untuk Anabul Anda?
            </h2>
            <p class="text-orange-50/95 text-xs sm:text-base max-w-2xl mx-auto leading-relaxed">
                Belanja pakan original dengan pengiriman cepat se-Purwokerto, atau jadwalkan konsultasi dokter hewan, grooming, dan penitipan ber-AC langsung dari rumah.
            </p>
            <div class="flex flex-col sm:flex-row items-stretch sm:items-center justify-center gap-3 sm:gap-4 pt-2">
                <a href="{{ Route::has('booking') ? route('booking') : url('/booking') }}"
                   class="w-full sm:w-auto inline-flex items-center justify-center gap-2 px-7 py-3.5 rounded-full bg-white hover:bg-stone-100 text-stone-900 font-extrabold text-sm shadow-xl hover:shadow-2xl hover:-translate-y-0.5 active:translate-y-0 active:scale-95 transition-all duration-300">
                    <i data-lucide="calendar-check" class="w-4 h-4 sm:w-5 sm:h-5 text-[#f97316]"></i>
                    <span>Booking Layanan Sekarang</span>
                </a>
                <a href="{{ Route::has('catalog') ? route('catalog') : url('/catalog') }}"
                   class="w-full sm:w-auto inline-flex items-center justify-center gap-2 px-7 py-3.5 rounded-full bg-orange-700/50 hover:bg-orange-700/80 text-white font-bold text-sm border border-white/30 backdrop-blur-xs hover:shadow-xl hover:-translate-y-0.5 active:translate-y-0 active:scale-95 transition-all duration-300">
                    <i data-lucide="shopping-bag" class="w-4 h-4 sm:w-5 sm:h-5"></i>
                    <span>Belanja di Katalog</span>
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

        const track = document.getElementById('carousel-track');
        const prevBtn = document.getElementById('carousel-prev');
        const nextBtn = document.getElementById('carousel-next');
        const dots = document.querySelectorAll('.carousel-dot');
        const carousel = document.getElementById('hero-carousel');
        
        if (!track || dots.length === 0) return;

        let currentIndex = 0;
        const totalSlides = dots.length;
        let autoplayTimer = null;

        function updateSlider(index) {
            currentIndex = (index + totalSlides) % totalSlides;
            const slides = track.querySelectorAll(':scope > div');
            if (slides[currentIndex]) {
                track.style.transform = `translateX(-${slides[currentIndex].offsetLeft}px)`;
            } else {
                track.style.transform = `translateX(-${currentIndex * 100}%)`;
            }

            dots.forEach((dot, i) => {
                if (i === currentIndex) {
                    dot.className = 'carousel-dot h-2 sm:h-2.5 rounded-full transition-all duration-300 w-6 sm:w-7 bg-[#f97316] cursor-pointer';
                } else {
                    dot.className = 'carousel-dot h-2 sm:h-2.5 rounded-full transition-all duration-300 w-2 sm:w-2.5 bg-white/60 hover:bg-white cursor-pointer';
                }
            });
        }

        window.addEventListener('resize', () => {
            updateSlider(currentIndex);
        });

        function nextSlide() {
            updateSlider(currentIndex + 1);
        }

        function prevSlide() {
            updateSlider(currentIndex - 1);
        }

        function startAutoplay() {
            stopAutoplay();
            autoplayTimer = setInterval(nextSlide, 5000);
        }

        function stopAutoplay() {
            if (autoplayTimer) {
                clearInterval(autoplayTimer);
                autoplayTimer = null;
            }
        }

        if (nextBtn) {
            nextBtn.addEventListener('click', () => {
                nextSlide();
                startAutoplay();
            });
        }

        if (prevBtn) {
            prevBtn.addEventListener('click', () => {
                prevSlide();
                startAutoplay();
            });
        }

        dots.forEach((dot) => {
            dot.addEventListener('click', () => {
                const targetSlide = parseInt(dot.getAttribute('data-slide'), 10);
                updateSlider(targetSlide);
                startAutoplay();
            });
        });

        if (carousel) {
            carousel.addEventListener('mouseenter', stopAutoplay);
            carousel.addEventListener('mouseleave', startAutoplay);

            // Touch Swipe Support
            let startX = 0;
            let endX = 0;

            carousel.addEventListener('touchstart', (e) => {
                startX = e.touches[0].clientX;
                stopAutoplay();
            }, { passive: true });

            carousel.addEventListener('touchend', (e) => {
                endX = e.changedTouches[0].clientX;
                const diff = startX - endX;
                if (Math.abs(diff) > 40) {
                    if (diff > 0) nextSlide();
                    else prevSlide();
                }
                startAutoplay();
            }, { passive: true });
        }

        startAutoplay();
    });
</script>
@endpush
