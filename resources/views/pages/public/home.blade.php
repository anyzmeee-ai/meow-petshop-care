@extends('layouts.public')

@section('title', 'MEOW Pet Shop n Care Purwokerto | Dokter, Grooming, Boarding & Pet Food')
@section('meta_description', 'Lengkap & terpercaya untuk semua kebutuhan anabul di Purwokerto. Dokter hewan, grooming sehat, pet hotel ber-AC, vaksinasi, pakan berkualitas, dan layanan delivery langsung ke rumah.')

@section('content')

    <!-- Hero Banner Slider (Full-Width Edge-to-Edge, Zero Gap on Top, Left, Right) -->
    <section id="tentang" class="w-full p-0 m-0 bg-[#f99b21] overflow-hidden relative select-none">
        <div class="relative w-full overflow-hidden aspect-[1920/800]" id="hero-carousel">
            
            <!-- Slides Wrapper -->
            <div id="carousel-track" class="flex w-full h-full transition-transform duration-700 ease-in-out">
                
                <!-- Slide 1: Official MEOW Banner (Uploaded by User) -->
                <div class="w-full min-w-full max-w-full basis-full flex-none h-full relative overflow-hidden">
                    <div class="w-full h-full relative">
                        <img src="{{ asset('images/banner-slide-1.jpg') }}" 
                             alt="MEOW Pet Shop n Care Purwokerto - Pet Food, Grooming, Doctor, Boarding, Accessories, Vaccination & Delivery" 
                             class="w-full h-full object-contain object-center bg-[#f99b21] pointer-events-none select-none"
                             loading="eager">
                    </div>
                </div>

                <!-- Slide 2: Official MEOW Promo Banner (Tempat Terbaik untuk si Kesayangan) -->
                <div class="w-full min-w-full max-w-full basis-full flex-none h-full relative overflow-hidden">
                    <div class="w-full h-full relative">
                        <img src="{{ asset('images/banner-slide-2.png') }}" 
                             alt="MEOW Pet Shop n Care - Tempat Terbaik untuk si Kesayangan - Lengkap Untuk Kebutuhan Hewan Kesayanganmu" 
                             class="w-full h-full object-cover object-center bg-[#fdecd5] pointer-events-none select-none"
                             loading="lazy">
                    </div>
                </div>

                <!-- Slide 3: Official MEOW Storefront Purwokerto -->
                <div class="w-full min-w-full max-w-full basis-full flex-none h-full relative overflow-hidden">
                    <div class="w-full h-full relative">
                        <img src="{{ asset('images/banner-slide-3.png') }}" 
                             alt="Toko {{ config('store.name') }} Purwokerto - {{ config('store.address') }}" 
                             class="w-full h-full object-cover object-center bg-stone-900 pointer-events-none select-none"
                             loading="lazy">
                    </div>
                </div>

            </div>

            <!-- Navigation Arrows (Always clearly visible on left and right) -->
            <button type="button" 
                    id="carousel-prev" 
                    class="absolute left-2.5 sm:left-5 lg:left-7 top-1/2 -translate-y-1/2 w-10 h-10 sm:w-12 sm:h-12 lg:w-14 lg:h-14 rounded-full bg-white/90 hover:bg-[#f97316] text-stone-800 hover:text-white backdrop-blur-md flex items-center justify-center transition-all duration-200 shadow-xl hover:scale-110 active:scale-95 z-30 cursor-pointer border border-stone-200/60"
                    aria-label="Slide Sebelumnya"
                    title="Slide Sebelumnya">
                <i data-lucide="chevron-left" class="w-5 h-5 sm:w-6 sm:h-6 lg:w-7 lg:h-7 stroke-[2.5]"></i>
            </button>

            <button type="button" 
                    id="carousel-next" 
                    class="absolute right-2.5 sm:right-5 lg:right-7 top-1/2 -translate-y-1/2 w-10 h-10 sm:w-12 sm:h-12 lg:w-14 lg:h-14 rounded-full bg-white/90 hover:bg-[#f97316] text-stone-800 hover:text-white backdrop-blur-md flex items-center justify-center transition-all duration-200 shadow-xl hover:scale-110 active:scale-95 z-30 cursor-pointer border border-stone-200/60"
                    aria-label="Slide Selanjutnya"
                    title="Slide Selanjutnya">
                <i data-lucide="chevron-right" class="w-5 h-5 sm:w-6 sm:h-6 lg:w-7 lg:h-7 stroke-[2.5]"></i>
            </button>

            <!-- Indicator Dots -->
            <div class="absolute bottom-2 sm:bottom-3.5 left-1/2 -translate-x-1/2 flex items-center gap-1.5 sm:gap-2 z-30 bg-black/50 backdrop-blur-md px-3 py-1 rounded-full shadow-md">
                <button type="button" class="carousel-dot h-2 sm:h-2.5 rounded-full transition-all duration-300 w-6 sm:w-7 bg-[#f97316] cursor-pointer" data-slide="0" aria-label="Slide 1"></button>
                <button type="button" class="carousel-dot h-2 sm:h-2.5 rounded-full transition-all duration-300 w-2 sm:w-2.5 bg-white/60 hover:bg-white cursor-pointer" data-slide="1" aria-label="Slide 2"></button>
                <button type="button" class="carousel-dot h-2 sm:h-2.5 rounded-full transition-all duration-300 w-2 sm:w-2.5 bg-white/60 hover:bg-white cursor-pointer" data-slide="2" aria-label="Slide 3"></button>
            </div>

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
                <div class="flex items-center gap-2 overflow-x-auto pb-1">
                    <a href="{{ route('catalog') }}" class="px-4 py-2 rounded-full text-xs font-bold bg-[#f97316] text-white shadow-xs active:scale-95 transition-all">
                        Semua
                    </a>
                    @if(isset($categories))
                        @foreach($categories as $cat)
                            <a href="{{ route('catalog', ['category' => $cat->slug]) }}" class="px-4 py-2 rounded-full text-xs font-bold bg-stone-100 hover:bg-stone-200 text-stone-700 active:scale-95 transition-all whitespace-nowrap">
                                {{ $cat->name }}
                            </a>
                        @endforeach
                    @endif
                </div>
            </div>

            <!-- Products Grid (Dynamic from Database) -->
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">
                @forelse($featuredProducts ?? [] as $index => $product)
                <div class="reveal-on-scroll reveal-delay-{{ ($index % 4) + 1 }} hover-lift bg-white rounded-3xl p-5 border border-stone-200/90 shadow-xs hover:shadow-xl hover:border-orange-300 flex flex-col justify-between group">
                    <div>
                        <!-- Stock Status -->
                        <div class="flex items-center justify-between gap-2 mb-3">
                            @if($product->stock > 0)
                                <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-[10px] font-bold bg-emerald-50 text-emerald-700 border border-emerald-200/60">
                                    In Stock ({{ $product->stock }})
                                </span>
                            @else
                                <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-[10px] font-bold bg-slate-200 text-slate-600">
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
                        <div class="aspect-square w-full rounded-2xl overflow-hidden mb-4 bg-stone-50 border border-stone-100 relative group/img">
                            <img src="{{ $product->image_url }}" alt="{{ $product->name }}" loading="lazy" decoding="async" onerror="this.onerror=null;this.src='{{ \App\Models\Product::fallbackImageUrl() }}';" class="w-full h-full object-cover transition-transform duration-500 ease-out {{ $product->stock > 0 ? 'group-hover:scale-105' : 'opacity-60 grayscale-[30%]' }}">
                            <button type="button" 
                                    class="wishlist-toggle-btn absolute top-3 right-3 w-9 h-9 rounded-full bg-white/90 hover:bg-white text-stone-400 hover:text-rose-500 shadow-sm flex items-center justify-center transition-all z-10 hover:scale-110 active:scale-90 cursor-pointer"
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
                        <h4 class="font-bold text-[#131b2e] text-sm mt-0.5 group-hover:text-[#f97316] transition-colors">{{ $product->name }}</h4>
                        <div class="flex items-center gap-1 text-xs text-stone-500 mt-2">
                            <span>⭐ {{ $product->rating }}</span>
                            <span>({{ $product->sold_count }}+ Terjual)</span>
                        </div>

                        @if($product->is_vet_recommended)
                            <div class="mt-2 space-y-1">
                                <span title="Konsultasikan dosis pemakaian dengan dokter hewan kami."
                                      class="inline-flex items-center gap-1.5 px-2.5 py-0.5 rounded-full bg-sky-50 text-sky-700 border border-sky-200 text-[11px] font-medium">
                                    <i data-lucide="stethoscope" class="w-3 h-3 shrink-0"></i>
                                    <span>Rekomendasi Dokter</span>
                                </span>
                                <p class="text-[11px] text-slate-500 leading-snug">
                                    Konsultasikan dosis pemakaian dengan dokter hewan kami.
                                </p>
                            </div>
                        @endif
                    </div>

                    <div class="pt-4 mt-4 border-t border-stone-100 flex items-center justify-between">
                        <div>
                            @if($product->original_price)
                                <span class="text-[10px] text-stone-400 line-through">Rp {{ number_format($product->original_price, 0, ',', '.') }}</span>
                            @endif
                            <span class="text-base font-extrabold text-[#131b2e] block">{{ $product->formatted_price }}</span>
                        </div>
                        @if($product->stock > 0)
                            <button type="button"
                                    class="add-to-cart-btn w-10 h-10 rounded-full bg-[#f97316] hover:bg-[#ea580c] text-white flex items-center justify-center shadow-md shadow-orange-500/20 hover:scale-105 active:scale-90 hover:shadow-lg hover:shadow-orange-500/30 transition-all cursor-pointer"
                                    data-id="{{ $product->id }}"
                                    data-slug="{{ $product->slug }}"
                                    data-name="{{ $product->name }}"
                                    data-price="{{ $product->price }}"
                                    data-price-label="{{ $product->formatted_price }}"
                                    data-image="{{ $product->image_url }}"
                                    title="Tambah ke Keranjang"
                                    aria-label="Tambah ke Keranjang">
                                <i data-lucide="shopping-bag" class="w-4 h-4 pointer-events-none"></i>
                            </button>
                        @else
                            <button type="button"
                                    disabled
                                    aria-disabled="true"
                                    class="w-10 h-10 rounded-full bg-slate-300 text-white flex items-center justify-center cursor-not-allowed"
                                    title="Stok Habis"
                                    aria-label="Stok Habis">
                                <i data-lucide="shopping-bag" class="w-4 h-4 pointer-events-none"></i>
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
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6 lg:gap-8">
                
                <!-- 01: Shop / Retail -->
                <a href="{{ Route::has('catalog') ? route('catalog') : url('/catalog') }}" 
                   class="reveal-on-scroll reveal-delay-1 bg-white rounded-3xl p-7 sm:p-8 border border-stone-200/80 border-b-4 border-b-orange-500 shadow-xs hover:shadow-xl hover:shadow-orange-500/10 hover:-translate-y-2 transition-all duration-300 flex flex-col items-center text-center justify-between group">
                    <div class="flex flex-col items-center w-full">
                        <div class="w-16 h-16 rounded-full bg-orange-100 text-[#f97316] flex items-center justify-center mb-5 group-hover:scale-110 group-hover:rotate-3 group-hover:bg-[#f97316] group-hover:text-white transition-all duration-300 shadow-xs">
                            <i data-lucide="store" class="w-8 h-8"></i>
                        </div>
                        <h3 class="text-xl font-bold text-[#131b2e] group-hover:text-[#f97316] transition-colors mb-2">
                            Shop / Retail
                        </h3>
                        <p class="text-xs sm:text-sm text-stone-500 leading-relaxed">
                            Belanja kebutuhan harian, pakan original & nutrisi anabul
                        </p>
                    </div>
                    <div class="mt-7 pt-2">
                        <span class="inline-flex items-center gap-1.5 text-xs sm:text-sm font-bold text-[#f97316] group-hover:gap-2.5 transition-all">
                            <span>Beli Sekarang</span>
                            <i data-lucide="arrow-right" class="w-4 h-4 group-hover:translate-x-1 transition-transform"></i>
                        </span>
                    </div>
                </a>

                <!-- 02: Klinik Hewan -->
                <a href="{{ Route::has('booking') ? route('booking') : url('/booking') }}" 
                   class="reveal-on-scroll reveal-delay-2 bg-white rounded-3xl p-7 sm:p-8 border border-stone-200/80 border-b-4 border-b-orange-500 shadow-xs hover:shadow-xl hover:shadow-orange-500/10 hover:-translate-y-2 transition-all duration-300 flex flex-col items-center text-center justify-between group">
                    <div class="flex flex-col items-center w-full">
                        <div class="w-16 h-16 rounded-full bg-orange-100 text-[#f97316] flex items-center justify-center mb-5 group-hover:scale-110 group-hover:rotate-3 group-hover:bg-[#f97316] group-hover:text-white transition-all duration-300 shadow-xs">
                            <i data-lucide="stethoscope" class="w-8 h-8"></i>
                        </div>
                        <h3 class="text-xl font-bold text-[#131b2e] group-hover:text-[#f97316] transition-colors mb-2">
                            Klinik Hewan
                        </h3>
                        <p class="text-xs sm:text-sm text-stone-500 leading-relaxed">
                            Layanan medis dokter, pengobatan & konsultasi kesehatan
                        </p>
                    </div>
                    <div class="mt-7 pt-2">
                        <span class="inline-flex items-center gap-1.5 text-xs sm:text-sm font-bold text-[#f97316] group-hover:gap-2.5 transition-all">
                            <span>Booking Layanan</span>
                            <i data-lucide="arrow-right" class="w-4 h-4 group-hover:translate-x-1 transition-transform"></i>
                        </span>
                    </div>
                </a>

                <!-- 03: Pet Grooming -->
                <a href="{{ Route::has('booking') ? route('booking') : url('/booking') }}" 
                   class="reveal-on-scroll reveal-delay-3 bg-white rounded-3xl p-7 sm:p-8 border border-stone-200/80 border-b-4 border-b-orange-500 shadow-xs hover:shadow-xl hover:shadow-orange-500/10 hover:-translate-y-2 transition-all duration-300 flex flex-col items-center text-center justify-between group">
                    <div class="flex flex-col items-center w-full">
                        <div class="w-16 h-16 rounded-full bg-orange-100 text-[#f97316] flex items-center justify-center mb-5 group-hover:scale-110 group-hover:rotate-3 group-hover:bg-[#f97316] group-hover:text-white transition-all duration-300 shadow-xs">
                            <i data-lucide="scissors" class="w-8 h-8"></i>
                        </div>
                        <h3 class="text-xl font-bold text-[#131b2e] group-hover:text-[#f97316] transition-colors mb-2">
                            Pet Grooming
                        </h3>
                        <p class="text-xs sm:text-sm text-stone-500 leading-relaxed">
                            Salon, mandi sehat, medicated kutu/jamur & styling bulu
                        </p>
                    </div>
                    <div class="mt-7 pt-2">
                        <span class="inline-flex items-center gap-1.5 text-xs sm:text-sm font-bold text-[#f97316] group-hover:gap-2.5 transition-all">
                            <span>Booking Grooming</span>
                            <i data-lucide="arrow-right" class="w-4 h-4 group-hover:translate-x-1 transition-transform"></i>
                        </span>
                    </div>
                </a>

                <!-- 04: Pet Hotel -->
                <a href="{{ Route::has('booking') ? route('booking') : url('/booking') }}" 
                   class="reveal-on-scroll reveal-delay-4 bg-white rounded-3xl p-7 sm:p-8 border border-stone-200/80 border-b-4 border-b-orange-500 shadow-xs hover:shadow-xl hover:shadow-orange-500/10 hover:-translate-y-2 transition-all duration-300 flex flex-col items-center text-center justify-between group">
                    <div class="flex flex-col items-center w-full">
                        <div class="w-16 h-16 rounded-full bg-orange-100 text-[#f97316] flex items-center justify-center mb-5 group-hover:scale-110 group-hover:rotate-3 group-hover:bg-[#f97316] group-hover:text-white transition-all duration-300 shadow-xs">
                            <i data-lucide="hotel" class="w-8 h-8"></i>
                        </div>
                        <h3 class="text-xl font-bold text-[#131b2e] group-hover:text-[#f97316] transition-colors mb-2">
                            Pet Hotel
                        </h3>
                        <p class="text-xs sm:text-sm text-stone-500 leading-relaxed">
                            Penitipan anabul ber-AC yang nyaman, aman & steril
                        </p>
                    </div>
                    <div class="mt-7 pt-2">
                        <span class="inline-flex items-center gap-1.5 text-xs sm:text-sm font-bold text-[#f97316] group-hover:gap-2.5 transition-all">
                            <span>Reservasi Kamar</span>
                            <i data-lucide="arrow-right" class="w-4 h-4 group-hover:translate-x-1 transition-transform"></i>
                        </span>
                    </div>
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

                <a href="{{ route('blog') }}" class="inline-flex items-center gap-2 px-5 py-2.5 rounded-full bg-white hover:bg-[#f97316] text-stone-700 hover:text-white border border-stone-200/80 hover:border-orange-500 text-xs font-bold transition-all shadow-xs active:scale-95 group shrink-0">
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
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-8 lg:gap-0">
                
                <!-- 1. Produk Terlengkap -->
                <div class="reveal-on-scroll reveal-delay-1 relative flex items-center justify-start lg:justify-center gap-4 px-4 lg:px-8 group cursor-default">
                    <div class="guarantee-circle w-14 h-14 sm:w-16 sm:h-16 rounded-full flex items-center justify-center shrink-0 text-stone-900 group-hover:-translate-y-1.5 group-hover:scale-105">
                        <i data-lucide="package" class="w-6 h-6 sm:w-7 sm:h-7 stroke-[1.6]"></i>
                    </div>
                    <div>
                        <h4 class="text-xs sm:text-sm font-black uppercase tracking-wider text-stone-900 leading-tight group-hover:text-[#f97316] transition-colors duration-200">
                            PRODUK<br>TERLENGKAP
                        </h4>
                    </div>
                    <!-- Vertical Divider (Desktop) -->
                    <div class="hidden lg:block absolute right-0 top-1/2 -translate-y-1/2 h-12 w-[1px] bg-stone-300" aria-hidden="true"></div>
                </div>

                <!-- 2. Pengiriman Aman -->
                <div class="reveal-on-scroll reveal-delay-2 relative flex items-center justify-start lg:justify-center gap-4 px-4 lg:px-8 group cursor-default">
                    <div class="guarantee-circle w-14 h-14 sm:w-16 sm:h-16 rounded-full flex items-center justify-center shrink-0 text-stone-900 group-hover:-translate-y-1.5 group-hover:scale-105">
                        <i data-lucide="gift" class="w-6 h-6 sm:w-7 sm:h-7 stroke-[1.6]"></i>
                    </div>
                    <div>
                        <h4 class="text-xs sm:text-sm font-black uppercase tracking-wider text-stone-900 leading-tight group-hover:text-[#f97316] transition-colors duration-200">
                            PENGIRIMAN<br>AMAN
                        </h4>
                    </div>
                    <!-- Vertical Divider (Desktop) -->
                    <div class="hidden lg:block absolute right-0 top-1/2 -translate-y-1/2 h-12 w-[1px] bg-stone-300" aria-hidden="true"></div>
                </div>

                <!-- 3. Pengembalian Mudah -->
                <div class="reveal-on-scroll reveal-delay-3 relative flex items-center justify-start lg:justify-center gap-4 px-4 lg:px-8 group cursor-default">
                    <div class="guarantee-circle w-14 h-14 sm:w-16 sm:h-16 rounded-full flex items-center justify-center shrink-0 text-stone-900 group-hover:-translate-y-1.5 group-hover:scale-105">
                        <i data-lucide="rotate-ccw" class="w-6 h-6 sm:w-7 sm:h-7 stroke-[1.6]"></i>
                    </div>
                    <div>
                        <h4 class="text-xs sm:text-sm font-black uppercase tracking-wider text-stone-900 leading-tight group-hover:text-[#f97316] transition-colors duration-200">
                            PENGEMBALIAN<br>MUDAH
                        </h4>
                    </div>
                    <!-- Vertical Divider (Desktop) -->
                    <div class="hidden lg:block absolute right-0 top-1/2 -translate-y-1/2 h-12 w-[1px] bg-stone-300" aria-hidden="true"></div>
                </div>

                <!-- 4. Produk Terjamin -->
                <div class="reveal-on-scroll reveal-delay-4 relative flex items-center justify-start lg:justify-center gap-4 px-4 lg:px-8 group cursor-default">
                    <div class="guarantee-circle w-14 h-14 sm:w-16 sm:h-16 rounded-full flex items-center justify-center shrink-0 text-stone-900 group-hover:-translate-y-1.5 group-hover:scale-105">
                        <i data-lucide="badge-check" class="w-6 h-6 sm:w-7 sm:h-7 stroke-[1.6]"></i>
                    </div>
                    <div>
                        <h4 class="text-xs sm:text-sm font-black uppercase tracking-wider text-stone-900 leading-tight group-hover:text-[#f97316] transition-colors duration-200">
                            PRODUK<br>TERJAMIN
                        </h4>
                    </div>
                </div>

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
                    dot.className = 'carousel-dot h-2.5 rounded-full transition-all duration-300 w-7 bg-[#f97316]';
                } else {
                    dot.className = 'carousel-dot h-2.5 rounded-full transition-all duration-300 w-2.5 bg-white/60 hover:bg-white';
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
