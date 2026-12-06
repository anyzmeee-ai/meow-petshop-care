@extends('layouts.public')

@section('title', 'Katalog & Etalase Produk Anabul | MEOW Pet Shop n Care Purwokerto')
@section('meta_description', 'Jelajahi etalase resmi MEOW Pet Shop n Care Purwokerto: pakan kucing dan anjing berkualitas, obat kutu, vitamin, pasir gumpal wangi, dan aksesoris lengkap. Siap delivery ke rumah Anda.')

@section('content')

    <!-- Catalog Hero / Header -->
    <section class="bg-gradient-to-b from-orange-100/50 via-[#faf8ff] to-[#faf8ff] py-12 lg:py-16 border-b border-orange-100/80">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 text-center space-y-4 reveal-on-scroll">
            <h1 class="text-3xl sm:text-4xl lg:text-5xl font-extrabold text-[#131b2e] tracking-tight">
                Pilihan Nutrisi, Obat & Perlengkapan Anabul Terbaik
            </h1>
            <p class="text-stone-600 text-sm sm:text-base max-w-2xl mx-auto leading-relaxed">
                Temukan aneka pakan premium, suplemen kesehatan rekomendasi dokter hewan, pasir higienis, dan aksesoris lengkap. 100% original dengan expired date selalu terjamin dan layanan delivery se-Purwokerto.
            </p>
        </div>
    </section>



    <!-- Product Catalog & Filter Section -->
    <section class="py-10 lg:py-14 bg-[#faf8ff] min-h-[700px]">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            
            <div class="flex flex-col lg:flex-row gap-8 items-start">
                
                <!-- Left Sidebar: Filter Widget (Matching Design Exactly) -->
                <aside class="w-full lg:w-72 xl:w-80 shrink-0">
                    <!-- Mobile Toggle Button -->
                    <button type="button" id="mobile-filter-toggle"
                            class="lg:hidden flex items-center justify-between w-full px-5 py-3.5 rounded-2xl bg-white border border-stone-200/90 font-bold text-sm text-[#131b2e] shadow-xs mb-4 active:scale-95 transition-all">
                        <span class="flex items-center gap-2.5">
                            <i data-lucide="sliders-horizontal" class="w-4 h-4 text-[#a24d10]"></i>
                            <span>Filter Produk</span>
                            <span id="active-filter-indicator" class="hidden px-2 py-0.5 rounded-full text-[10px] font-bold bg-orange-100 text-[#a24d10]">0 Aktif</span>
                        </span>
                        <i data-lucide="chevron-down" id="mobile-chevron" class="w-4 h-4 text-stone-400 transition-transform duration-200"></i>
                    </button>

                    <!-- Filter Card Container -->
                    <div id="filter-card" class="hidden lg:block bg-white rounded-3xl p-6 border border-stone-200/90 shadow-sm hover-lift reveal-on-scroll transition-all">
                        
                        <!-- Header: Title & Reset -->
                        <div class="flex items-center justify-between mb-5">
                            <div class="flex items-center gap-2.5">
                                <i data-lucide="sliders-horizontal" class="w-5 h-5 text-[#a24d10]"></i>
                                <h3 class="font-extrabold text-[#131b2e] text-lg tracking-tight">Filter Produk</h3>
                            </div>
                            <button type="button" id="sidebar-reset-btn" class="text-xs font-bold text-[#a24d10] hover:text-[#ea580c] hover:underline transition-colors cursor-pointer active:scale-95">
                                Reset
                            </button>
                        </div>

                        <!-- 1. Kategori Produk -->
                        <div class="mb-6">
                            <h4 class="font-bold text-[#131b2e] text-sm mb-3">Kategori Produk</h4>
                            <div class="space-y-1">
                                @forelse($categories as $category)
                                <label class="flex items-center justify-between py-1.5 text-xs text-stone-700 font-medium cursor-pointer select-none hover:text-[#a24d10] transition-colors group">
                                    <span class="flex items-center gap-2.5">
                                        <input type="checkbox" name="category" value="{{ $category->slug }}" class="filter-cat w-4 h-4 rounded border-stone-300 accent-[#a24d10] cursor-pointer">
                                        <span class="group-has-[:checked]:font-bold group-has-[:checked]:text-[#131b2e]">{{ $category->name }}</span>
                                    </span>
                                    <span class="text-xs font-bold text-orange-500">{{ $category->products_count }}</span>
                                </label>
                                @empty
                                <p class="text-xs text-stone-400">Tidak ada kategori.</p>
                                @endforelse
                            </div>
                        </div>

                        <!-- 2. Brand Populer -->
                        <div class="mb-6">
                            <h4 class="font-bold text-[#131b2e] text-sm mb-3">Brand Populer</h4>
                            <div class="grid grid-cols-2 gap-2" id="brand-filter-grid">
                                <button type="button" data-brand="royal-canin" title="Royal Canin"
                                        class="brand-filter-btn group relative h-14 w-full flex items-center justify-center rounded-xl border border-stone-200/90 bg-white hover:border-orange-300 hover:shadow-xs transition-all cursor-pointer active:scale-95 shadow-2xs overflow-hidden">
                                    <span class="brand-check absolute top-1 right-1.5 w-4 h-4 rounded-full bg-[#f97316] text-white flex items-center justify-center text-[10px] font-bold opacity-0 transition-opacity z-10 shadow-xs">✓</span>
                                    <img src="{{ asset('images/brands/royal-canin.png') }}" alt="Royal Canin" class="w-full h-full object-cover pointer-events-none transition-transform duration-200 group-hover:scale-105">
                                </button>
                                <button type="button" data-brand="nature-bridge" title="Nature Bridge"
                                        class="brand-filter-btn group relative h-14 w-full flex items-center justify-center rounded-xl border border-stone-200/90 bg-white hover:border-orange-300 hover:shadow-xs transition-all cursor-pointer active:scale-95 shadow-2xs overflow-hidden">
                                    <span class="brand-check absolute top-1 right-1.5 w-4 h-4 rounded-full bg-[#f97316] text-white flex items-center justify-center text-[10px] font-bold opacity-0 transition-opacity z-10 shadow-xs">✓</span>
                                    <img src="{{ asset('images/brands/nature-bridge.png') }}" alt="Nature Bridge" class="w-full h-full object-cover pointer-events-none transition-transform duration-200 group-hover:scale-105">
                                </button>
                                <button type="button" data-brand="pro-plan" title="Pro Plan"
                                        class="brand-filter-btn group relative h-14 w-full flex items-center justify-center rounded-xl border border-stone-200/90 bg-white hover:border-orange-300 hover:shadow-xs transition-all cursor-pointer active:scale-95 shadow-2xs overflow-hidden">
                                    <span class="brand-check absolute top-1 right-1.5 w-4 h-4 rounded-full bg-[#f97316] text-white flex items-center justify-center text-[10px] font-bold opacity-0 transition-opacity z-10 shadow-xs">✓</span>
                                    <img src="{{ asset('images/brands/pro-plan.png') }}" alt="Pro Plan" class="w-full h-full object-cover pointer-events-none transition-transform duration-200 group-hover:scale-105">
                                </button>
                                <button type="button" data-brand="whiskas" title="Whiskas"
                                        class="brand-filter-btn group relative h-14 w-full flex items-center justify-center rounded-xl border border-stone-200/90 bg-white hover:border-orange-300 hover:shadow-xs transition-all cursor-pointer active:scale-95 shadow-2xs overflow-hidden">
                                    <span class="brand-check absolute top-1 right-1.5 w-4 h-4 rounded-full bg-[#f97316] text-white flex items-center justify-center text-[10px] font-bold opacity-0 transition-opacity z-10 shadow-xs">✓</span>
                                    <img src="{{ asset('images/brands/whiskas.png') }}" alt="Whiskas" class="w-full h-full object-cover pointer-events-none transition-transform duration-200 group-hover:scale-105">
                                </button>
                                <button type="button" data-brand="advocate" title="Advocate"
                                        class="brand-filter-btn group relative h-14 w-full flex items-center justify-center rounded-xl border border-stone-200/90 bg-white hover:border-orange-300 hover:shadow-xs transition-all cursor-pointer active:scale-95 shadow-2xs overflow-hidden">
                                    <span class="brand-check absolute top-1 right-1.5 w-4 h-4 rounded-full bg-[#f97316] text-white flex items-center justify-center text-[10px] font-bold opacity-0 transition-opacity z-10 shadow-xs">✓</span>
                                    <img src="{{ asset('images/brands/advocate.png') }}" alt="Advocate" class="w-full h-full object-cover pointer-events-none transition-transform duration-200 group-hover:scale-105">
                                </button>
                                <button type="button" data-brand="me-o" title="Me-O"
                                        class="brand-filter-btn group relative h-14 w-full flex items-center justify-center rounded-xl border border-stone-200/90 bg-white hover:border-orange-300 hover:shadow-xs transition-all cursor-pointer active:scale-95 shadow-2xs overflow-hidden">
                                    <span class="brand-check absolute top-1 right-1.5 w-4 h-4 rounded-full bg-[#f97316] text-white flex items-center justify-center text-[10px] font-bold opacity-0 transition-opacity z-10 shadow-xs">✓</span>
                                    <img src="{{ asset('images/brands/me-o.png') }}" alt="Me-O" class="w-full h-full object-cover pointer-events-none transition-transform duration-200 group-hover:scale-105">
                                </button>
                                <button type="button" data-brand="bravecto" title="Bravecto"
                                        class="brand-filter-btn group relative h-14 w-full flex items-center justify-center rounded-xl border border-stone-200/90 bg-white hover:border-orange-300 hover:shadow-xs transition-all cursor-pointer active:scale-95 shadow-2xs overflow-hidden">
                                    <span class="brand-check absolute top-1 right-1.5 w-4 h-4 rounded-full bg-[#f97316] text-white flex items-center justify-center text-[10px] font-bold opacity-0 transition-opacity z-10 shadow-xs">✓</span>
                                    <img src="{{ asset('images/brands/bravecto.png') }}" alt="Bravecto" class="w-full h-full object-cover pointer-events-none transition-transform duration-200 group-hover:scale-105">
                                </button>
                                <button type="button" data-brand="bolt" title="Bolt"
                                        class="brand-filter-btn group relative h-14 w-full flex items-center justify-center rounded-xl border border-stone-200/90 bg-white hover:border-orange-300 hover:shadow-xs transition-all cursor-pointer active:scale-95 shadow-2xs overflow-hidden">
                                    <span class="brand-check absolute top-1 right-1.5 w-4 h-4 rounded-full bg-[#f97316] text-white flex items-center justify-center text-[10px] font-bold opacity-0 transition-opacity z-10 shadow-xs">✓</span>
                                    <img src="{{ asset('images/brands/bolt.png') }}" alt="Bolt" class="w-full h-full object-cover pointer-events-none transition-transform duration-200 group-hover:scale-105">
                                </button>
                            </div>
                        </div>

                        <!-- 3. Rentang Harga (Dua Knob) -->
                        <div>
                            <div class="flex items-center justify-between mb-3">
                                <h4 class="font-bold text-[#131b2e] text-sm">Rentang Harga</h4>
                                <span id="price-range-label" class="text-xs font-bold text-[#a24d10]">Rp 10rb - 1Jt+</span>
                            </div>

                            <!-- Dual Slider Container -->
                            <div class="relative h-6 flex items-center my-1">
                                <!-- Background Track -->
                                <div class="absolute w-full h-1.5 bg-stone-200 rounded-lg"></div>
                                <!-- Active Selected Track between Knobs -->
                                <div id="slider-track" class="absolute h-1.5 bg-[#a24d10] rounded-lg pointer-events-none transition-all duration-75" style="left: 0%; width: 100%;"></div>
                                
                                <!-- Min Knob Input -->
                                <input type="range" id="price-min-slider" min="10000" max="1000000" step="10000" value="10000"
                                       class="absolute w-full appearance-none bg-transparent pointer-events-none cursor-pointer z-20
                                              [&::-webkit-slider-thumb]:pointer-events-auto [&::-webkit-slider-thumb]:appearance-none [&::-webkit-slider-thumb]:w-4.5 [&::-webkit-slider-thumb]:h-4.5 [&::-webkit-slider-thumb]:rounded-full [&::-webkit-slider-thumb]:bg-[#a24d10] [&::-webkit-slider-thumb]:shadow-md [&::-webkit-slider-thumb]:cursor-pointer [&::-webkit-slider-thumb]:hover:scale-110 [&::-webkit-slider-thumb]:transition-transform
                                              [&::-moz-range-thumb]:pointer-events-auto [&::-moz-range-thumb]:appearance-none [&::-moz-range-thumb]:w-4.5 [&::-moz-range-thumb]:h-4.5 [&::-moz-range-thumb]:rounded-full [&::-moz-range-thumb]:bg-[#a24d10] [&::-moz-range-thumb]:border-none [&::-moz-range-thumb]:shadow-md [&::-moz-range-thumb]:cursor-pointer [&::-moz-range-thumb]:hover:scale-110 [&::-moz-range-thumb]:transition-transform">
                                
                                <!-- Max Knob Input -->
                                <input type="range" id="price-max-slider" min="10000" max="1000000" step="10000" value="1000000"
                                       class="absolute w-full appearance-none bg-transparent pointer-events-none cursor-pointer z-20
                                              [&::-webkit-slider-thumb]:pointer-events-auto [&::-webkit-slider-thumb]:appearance-none [&::-webkit-slider-thumb]:w-4.5 [&::-webkit-slider-thumb]:h-4.5 [&::-webkit-slider-thumb]:rounded-full [&::-webkit-slider-thumb]:bg-[#a24d10] [&::-webkit-slider-thumb]:shadow-md [&::-webkit-slider-thumb]:cursor-pointer [&::-webkit-slider-thumb]:hover:scale-110 [&::-webkit-slider-thumb]:transition-transform
                                              [&::-moz-range-thumb]:pointer-events-auto [&::-moz-range-thumb]:appearance-none [&::-moz-range-thumb]:w-4.5 [&::-moz-range-thumb]:h-4.5 [&::-moz-range-thumb]:rounded-full [&::-moz-range-thumb]:bg-[#a24d10] [&::-moz-range-thumb]:border-none [&::-moz-range-thumb]:shadow-md [&::-moz-range-thumb]:cursor-pointer [&::-moz-range-thumb]:hover:scale-110 [&::-moz-range-thumb]:transition-transform">
                            </div>

                            <!-- Bottom Price Displays: no background, text color orange -->
                            <div class="flex items-center justify-between text-xs pt-1.5 font-bold">
                                <span id="price-min-display" class="text-orange-500 font-extrabold tracking-tight">Rp 10.000</span>
                                <span class="text-stone-300 font-normal select-none">→</span>
                                <span id="price-max-display" class="text-orange-500 font-extrabold tracking-tight">Rp 1.000.000+</span>
                            </div>
                        </div>

                    </div>
                </aside>

                <!-- Right Main Column: Products Area -->
                <div class="flex-1 min-w-0 w-full">
                    
                    <!-- Result Meta -->
                    <div class="flex items-center justify-between mb-6 text-xs text-stone-500 font-medium reveal-on-scroll">
                        <span id="product-count" class="font-bold text-[#131b2e] text-sm sm:text-base">Menampilkan {{ $products->count() }} produk ready</span>
                    </div>

                    <!-- Grid Container -->
                    <div id="product-grid" class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-3 gap-6">
                @forelse($products as $product)
                <div class="product-card hover-lift reveal-on-scroll reveal-delay-1 bg-white rounded-3xl p-5 border border-stone-200/90 shadow-xs hover:shadow-xl hover:border-orange-300 transition-all duration-300 flex flex-col justify-between group"
                     data-category="{{ $product->category->slug ?? '' }}"
                     data-brand="{{ $product->brand_slug }}"
                     data-price="{{ $product->price }}"
                     data-service="instant{{ $product->is_featured ? ',promo' : '' }}"
                     data-name="{{ strtolower($product->name . ' ' . ($product->category->name ?? '') . ' ' . $product->description) }}">
                    <div>
                        <div class="flex items-center justify-between gap-2 mb-3">
                            @if($product->stock > 0)
                                <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-[10px] font-bold bg-emerald-50 text-emerald-700 border border-emerald-200/60">
                                    In Stock ({{ $product->stock }})
                                </span>
                            @else
                                <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-[10px] font-bold bg-rose-50 text-rose-700 border border-rose-200/60">
                                    Habis
                                </span>
                            @endif

                            @if($product->is_featured)
                                <span class="inline-flex items-center px-2 py-0.5 rounded-full text-[10px] font-bold bg-amber-50 text-amber-700 border border-amber-200/60">
                                    Populer
                                </span>
                            @endif
                        </div>

                        <div class="aspect-square w-full rounded-2xl overflow-hidden mb-4 bg-stone-50 border border-stone-100 relative group/img">
                            <img src="{{ $product->image ? asset($product->image) : asset('images/rc-babycat.jpg') }}" alt="{{ $product->name }}" class="w-full h-full object-cover group-hover:scale-110 transition-transform duration-500">
                            <button type="button" 
                                    class="wishlist-toggle-btn absolute top-3 right-3 w-9 h-9 rounded-full bg-white/90 hover:bg-white text-stone-400 hover:text-rose-500 shadow-sm flex items-center justify-center transition-all z-10 active:scale-90 hover:scale-110 cursor-pointer"
                                    data-id="{{ $product->id }}"
                                    data-slug="{{ $product->slug }}"
                                    data-name="{{ $product->name }}"
                                    data-price="{{ $product->price }}"
                                    data-price-label="{{ $product->formatted_price }}"
                                    data-image="{{ $product->image ? asset($product->image) : asset('images/rc-babycat.jpg') }}"
                                    title="Tambah ke Favorit"
                                    aria-label="Tambah ke Favorit">
                                <i data-lucide="heart" class="w-4 h-4 transition-colors"></i>
                            </button>
                        </div>

                        <span class="text-[10px] font-bold uppercase tracking-wider text-stone-400 block">{{ $product->category->name ?? 'PRODUK' }}</span>
                        <h3 class="font-bold text-[#131b2e] text-sm mt-0.5">{{ $product->name }}</h3>
                        
                        <div class="flex items-center gap-1 text-xs text-stone-500 mt-2">
                            <span>⭐ {{ $product->rating }}</span>
                            <span>({{ $product->sold_count }}+ Terjual)</span>
                        </div>
                    </div>

                    <div class="pt-4 mt-4 border-t border-stone-100 flex items-center justify-between">
                        <div>
                            @if($product->original_price)
                                <span class="text-[10px] text-stone-400 line-through">Rp {{ number_format($product->original_price, 0, ',', '.') }}</span>
                            @endif
                            <span class="text-base font-extrabold text-[#131b2e] block">{{ $product->formatted_price }}</span>
                        </div>
                        <button type="button"
                                class="add-to-cart-btn w-10 h-10 rounded-full bg-[#f97316] hover:bg-[#ea580c] text-white flex items-center justify-center shadow-md shadow-orange-500/20 active:scale-90 hover:scale-110 hover:shadow-lg transition-all duration-200 cursor-pointer"
                                data-id="{{ $product->id }}"
                                data-slug="{{ $product->slug }}"
                                data-name="{{ $product->name }}"
                                data-price="{{ $product->price }}"
                                data-price-label="{{ $product->formatted_price }}"
                                data-image="{{ $product->image ? asset($product->image) : asset('images/rc-babycat.jpg') }}"
                                title="Tambah ke Keranjang"
                                aria-label="Tambah ke Keranjang">
                            <i data-lucide="shopping-bag" class="w-4 h-4"></i>
                        </button>
                    </div>
                </div>
                @empty
                <div class="col-span-full py-16 text-center text-stone-500">
                    <p class="font-bold text-lg text-stone-700">Belum ada produk di database.</p>
                    <p class="text-xs text-stone-400 mt-1">Silakan tambahkan produk baru melalui seeder atau panel admin.</p>
                </div>
                @endforelse
            </div>

            <!-- Empty Search State -->
            <div id="empty-state" class="hidden text-center py-20 space-y-4">
                <div class="w-16 h-16 rounded-full bg-orange-100 text-[#f97316] flex items-center justify-center mx-auto">
                    <i data-lucide="search-x" class="w-8 h-8"></i>
                </div>
                <h3 class="text-lg font-bold text-[#131b2e]">Produk Tidak Ditemukan</h3>
                <p class="text-sm text-stone-500 max-w-sm mx-auto">
                    Coba sesuaikan filter kategori, brand, atau harga untuk menemukan produk yang Anda cari.
                </p>
                <button type="button" id="reset-filter-btn" class="px-6 py-2.5 rounded-full bg-[#f97316] hover:bg-[#ea580c] text-white font-bold text-xs shadow-md transition-all active:scale-95 cursor-pointer">
                    Reset Semua Filter
                </button>
            </div>

                    </div>
                </div>
        </div>
    </section>

@endsection

@push('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function () {
        // Elements
        const categoryCheckboxes = document.querySelectorAll('.filter-cat');
        const brandButtons = document.querySelectorAll('.brand-filter-btn');
        const priceMinSlider = document.getElementById('price-min-slider');
        const priceMaxSlider = document.getElementById('price-max-slider');
        const sliderTrack = document.getElementById('slider-track');
        const priceMinDisplay = document.getElementById('price-min-display');
        const priceMaxDisplay = document.getElementById('price-max-display');
        const priceRangeLabel = document.getElementById('price-range-label');
        const sidebarResetBtn = document.getElementById('sidebar-reset-btn');
        const emptyResetBtn = document.getElementById('reset-filter-btn');
        const mobileToggle = document.getElementById('mobile-filter-toggle');
        const filterCard = document.getElementById('filter-card');
        const mobileChevron = document.getElementById('mobile-chevron');
        const activeFilterIndicator = document.getElementById('active-filter-indicator');
        const cards = document.querySelectorAll('.product-card');
        const countSpan = document.getElementById('product-count');
        const emptyState = document.getElementById('empty-state');
        const searchInput = document.getElementById('product-search');

        // State
        const selectedCategories = new Set();
        const selectedBrands = new Set();
        const SLIDER_MIN = 10000;
        const SLIDER_MAX = 1000000;
        let minPrice = priceMinSlider ? parseInt(priceMinSlider.value, 10) : SLIDER_MIN;
        let maxPrice = priceMaxSlider ? parseInt(priceMaxSlider.value, 10) : SLIDER_MAX;
        let searchQuery = '';

        // Read query parameter from URL (e.g. search, category, brand)
        const urlParams = new URLSearchParams(window.location.search);
        const initialQuery = urlParams.get('q') || urlParams.get('search');
        if (initialQuery) {
            searchQuery = initialQuery;
            if (searchInput) {
                searchInput.value = initialQuery;
            }
        }

        const initialCat = urlParams.get('category');
        if (initialCat) {
            categoryCheckboxes.forEach(cb => {
                if (cb.value === initialCat) {
                    cb.checked = true;
                    selectedCategories.add(initialCat);
                }
            });
        }

        const initialBrand = urlParams.get('brand');
        if (initialBrand) {
            selectedBrands.add(initialBrand);
        }

        // Brand Button Styling Helpers
        const activeBrandClasses = ['border-[#f97316]', 'ring-2', 'ring-[#f97316]', 'shadow-sm'];
        const inactiveBrandClasses = ['border-stone-200/90', 'hover:border-orange-300'];

        function setBrandButtonActive(btn, isActive) {
            const checkEl = btn.querySelector('.brand-check');
            if (isActive) {
                btn.classList.remove(...inactiveBrandClasses);
                btn.classList.add(...activeBrandClasses);
                btn.setAttribute('data-active', 'true');
                if (checkEl) {
                    checkEl.classList.remove('opacity-0');
                    checkEl.classList.add('opacity-100');
                }
            } else {
                btn.classList.remove(...activeBrandClasses);
                btn.classList.add(...inactiveBrandClasses);
                btn.removeAttribute('data-active');
                if (checkEl) {
                    checkEl.classList.remove('opacity-100');
                    checkEl.classList.add('opacity-0');
                }
            }
        }

        // Initialize brand buttons
        brandButtons.forEach(btn => {
            const b = btn.dataset.brand;
            if (selectedBrands.has(b)) {
                setBrandButtonActive(btn, true);
            } else {
                setBrandButtonActive(btn, false);
            }
        });

        // Price formatting helpers
        function formatShortPrice(val) {
            if (val >= 1000000) {
                return '1Jt+';
            } else if (val >= 1000) {
                return `${Math.round(val / 1000)}rb`;
            }
            return `${val}`;
        }

        function updateSliderUI() {
            const percentMin = Math.max(0, Math.min(100, ((minPrice - SLIDER_MIN) / (SLIDER_MAX - SLIDER_MIN)) * 100));
            const percentMax = Math.max(0, Math.min(100, ((maxPrice - SLIDER_MIN) / (SLIDER_MAX - SLIDER_MIN)) * 100));

            if (sliderTrack) {
                sliderTrack.style.left = `${percentMin}%`;
                sliderTrack.style.width = `${percentMax - percentMin}%`;
            }

            if (priceMinDisplay) {
                priceMinDisplay.textContent = `Rp ${minPrice.toLocaleString('id-ID')}`;
            }

            if (priceMaxDisplay) {
                priceMaxDisplay.textContent = maxPrice >= 1000000 ? 'Rp 1.000.000+' : `Rp ${maxPrice.toLocaleString('id-ID')}`;
            }

            if (priceRangeLabel) {
                priceRangeLabel.textContent = `Rp ${formatShortPrice(minPrice)} - ${formatShortPrice(maxPrice)}`;
            }
        }

        // Update active filter count badge on mobile
        function updateActiveFilterBadge() {
            if (!activeFilterIndicator) return;
            const count = selectedCategories.size +
                          selectedBrands.size +
                          (minPrice > SLIDER_MIN || maxPrice < SLIDER_MAX ? 1 : 0) +
                          (searchQuery ? 1 : 0);

            if (count > 0) {
                activeFilterIndicator.textContent = `${count} Aktif`;
                activeFilterIndicator.classList.remove('hidden');
            } else {
                activeFilterIndicator.classList.add('hidden');
            }
        }

        // Filter Execution
        function filterProducts() {
            let visibleCount = 0;

            cards.forEach(card => {
                const cardCat = card.dataset.category || '';
                const cardBrand = card.dataset.brand || '';
                const cardPrice = parseInt(card.dataset.price || '0', 10);
                const cardName = (card.dataset.name || '').toLowerCase();

                // 1. Search Query
                const matchSearch = !searchQuery || cardName.includes(searchQuery.toLowerCase()) || cardBrand.includes(searchQuery.toLowerCase());

                // 2. Categories
                const matchCat = selectedCategories.size === 0 || selectedCategories.has(cardCat);

                // 3. Brands
                const matchBrand = selectedBrands.size === 0 || selectedBrands.has(cardBrand);

                // 4. Dual Price Range (min to max)
                const matchPrice = cardPrice >= minPrice && cardPrice <= maxPrice;

                if (matchSearch && matchCat && matchBrand && matchPrice) {
                    card.classList.remove('hidden');
                    visibleCount++;
                } else {
                    card.classList.add('hidden');
                }
            });

            if (countSpan) {
                countSpan.textContent = `Menampilkan ${visibleCount} produk ready`;
            }

            if (visibleCount === 0) {
                emptyState.classList.remove('hidden');
            } else {
                emptyState.classList.add('hidden');
            }

            updateActiveFilterBadge();

            if (window.lucide && window.lucide.createIcons) {
                window.lucide.createIcons();
            }

            if (window.initScrollReveal) {
                window.initScrollReveal();
            }

            if (window.MeowShop && typeof window.MeowShop.syncWishlistButtons === 'function') {
                window.MeowShop.syncWishlistButtons();
            }
        }

        // Event: Category Checkboxes
        categoryCheckboxes.forEach(cb => {
            cb.addEventListener('change', function () {
                if (this.checked) {
                    selectedCategories.add(this.value);
                } else {
                    selectedCategories.delete(this.value);
                }
                filterProducts();
            });
        });

        // Event: Brand Buttons
        brandButtons.forEach(btn => {
            btn.addEventListener('click', function () {
                const brand = this.dataset.brand;
                if (selectedBrands.has(brand)) {
                    selectedBrands.delete(brand);
                    setBrandButtonActive(this, false);
                } else {
                    selectedBrands.add(brand);
                    setBrandButtonActive(this, true);
                }
                filterProducts();
            });
        });

        // Event: Dual Price Slider Knobs
        if (priceMinSlider) {
            priceMinSlider.addEventListener('input', function () {
                minPrice = parseInt(this.value, 10);
                if (minPrice > maxPrice) {
                    minPrice = maxPrice;
                    this.value = minPrice;
                }
                priceMinSlider.style.zIndex = '25';
                if (priceMaxSlider) priceMaxSlider.style.zIndex = '20';
                updateSliderUI();
                filterProducts();
            });
        }

        if (priceMaxSlider) {
            priceMaxSlider.addEventListener('input', function () {
                maxPrice = parseInt(this.value, 10);
                if (maxPrice < minPrice) {
                    maxPrice = minPrice;
                    this.value = maxPrice;
                }
                priceMaxSlider.style.zIndex = '25';
                if (priceMinSlider) priceMinSlider.style.zIndex = '20';
                updateSliderUI();
                filterProducts();
            });
        }

        // Reset Filter Function
        function resetFilters() {
            categoryCheckboxes.forEach(cb => cb.checked = false);
            selectedCategories.clear();

            brandButtons.forEach(btn => setBrandButtonActive(btn, false));
            selectedBrands.clear();

            minPrice = SLIDER_MIN;
            maxPrice = SLIDER_MAX;
            if (priceMinSlider) priceMinSlider.value = SLIDER_MIN;
            if (priceMaxSlider) priceMaxSlider.value = SLIDER_MAX;
            updateSliderUI();

            if (searchInput) {
                searchInput.value = '';
            }
            searchQuery = '';

            filterProducts();
        }

        if (sidebarResetBtn) {
            sidebarResetBtn.addEventListener('click', resetFilters);
        }

        if (emptyResetBtn) {
            emptyResetBtn.addEventListener('click', resetFilters);
        }

        // Search Input Event
        if (searchInput) {
            searchInput.addEventListener('input', function (e) {
                searchQuery = e.target.value.trim();
                filterProducts();
            });
        }

        // Mobile Filter Accordion Toggle
        if (mobileToggle && filterCard) {
            mobileToggle.addEventListener('click', function () {
                filterCard.classList.toggle('hidden');
                if (mobileChevron) {
                    mobileChevron.classList.toggle('rotate-180');
                }
            });
        }

        // Initial setup
        updateSliderUI();
        filterProducts();
    });
</script>
@endpush
