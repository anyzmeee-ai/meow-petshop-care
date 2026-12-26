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
    <section id="catalog-top-anchor" class="py-10 lg:py-14 bg-[#faf8ff] min-h-[700px]">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">

            @php
                $selectedCategories = $selectedCategories ?? [];
                $selectedBrands = $selectedBrands ?? [];
                $search = $search ?? '';
                $minPrice = $minPrice ?? null;
                $maxPrice = $maxPrice ?? null;
                $sort = $sort ?? 'popular';
                $petType = $petType ?? 'all';

                $petTypeOptions = [
                    ['value' => 'all', 'label' => 'Semua'],
                    ['value' => 'cat', 'label' => 'Kucing'],
                    ['value' => 'dog', 'label' => 'Anjing'],
                ];
                $petTypeLabels = [
                    'cat' => 'Kucing',
                    'dog' => 'Anjing',
                ];

                $popularBrands = [
                    ['slug' => 'royal-canin', 'name' => 'Royal Canin', 'image' => 'images/brands/royal-canin.png'],
                    ['slug' => 'nature-bridge', 'name' => 'Nature Bridge', 'image' => 'images/brands/nature-bridge.png'],
                    ['slug' => 'pro-plan', 'name' => 'Pro Plan', 'image' => 'images/brands/pro-plan.png'],
                    ['slug' => 'whiskas', 'name' => 'Whiskas', 'image' => 'images/brands/whiskas.png'],
                    ['slug' => 'advocate', 'name' => 'Advocate', 'image' => 'images/brands/advocate.png'],
                    ['slug' => 'me-o', 'name' => 'Me-O', 'image' => 'images/brands/me-o.png'],
                    ['slug' => 'bravecto', 'name' => 'Bravecto', 'image' => 'images/brands/bravecto.png'],
                    ['slug' => 'bolt', 'name' => 'Bolt', 'image' => 'images/brands/bolt.png'],
                ];

                $brandNamesBySlug = collect($popularBrands)->pluck('name', 'slug')->all();
                $categoryNamesBySlug = $categories->pluck('name', 'slug')->all();

                $sliderMinBound = 0;
                $sliderMaxBound = 1000000;
                $initialMinPrice = $minPrice !== null ? max($sliderMinBound, min($sliderMaxBound, (int) $minPrice)) : $sliderMinBound;
                $initialMaxPrice = $maxPrice !== null ? max($sliderMinBound, min($sliderMaxBound, (int) $maxPrice)) : $sliderMaxBound;

                $isPresetLow = ($minPrice === null || $minPrice === 0) && $maxPrice === 50000;
                $isPresetMid = $minPrice === 50000 && $maxPrice === 150000;
                $isPresetHigh = $minPrice === 150000 && $maxPrice === null;

                $hasPriceFilter = $minPrice !== null || $maxPrice !== null;
                $activeFilterCount = ($petType !== 'all' ? 1 : 0)
                    + count($selectedCategories)
                    + count($selectedBrands)
                    + ($search !== '' ? 1 : 0)
                    + ($hasPriceFilter ? 1 : 0);
            @endphp

            <div class="flex flex-col lg:flex-row gap-8 items-start">

                <!-- Mobile Drawer Backdrop -->
                <div id="filter-drawer-backdrop" class="hidden fixed inset-0 z-50 bg-stone-900/50 backdrop-blur-xs lg:hidden"></div>

                <!-- Left Sidebar (Desktop) / Slide-Over Drawer (Mobile < lg) -->
                <aside class="contents lg:block lg:w-72 xl:w-80 shrink-0">
                    <div id="filter-card"
                         class="fixed inset-y-0 right-0 z-50 w-full max-w-sm bg-white shadow-2xl translate-x-full pointer-events-none transition-transform duration-300 flex flex-col lg:static lg:inset-auto lg:z-auto lg:w-full lg:max-w-none lg:translate-x-0 lg:pointer-events-auto lg:rounded-3xl lg:p-6 lg:border lg:border-stone-200/90 lg:shadow-sm lg:block"
                         aria-label="Panel Filter Produk">

                        <!-- Mobile Drawer Header -->
                        <div class="flex items-center justify-between p-5 border-b border-stone-100 lg:hidden shrink-0">
                            <div class="flex items-center gap-2.5">
                                <i data-lucide="sliders-horizontal" class="w-4 h-4 text-[#f97316]"></i>
                                <h3 class="font-extrabold text-[#131b2e] text-base">Filter &amp; Urutkan</h3>
                            </div>
                            <button type="button"
                                    id="close-filter-drawer-btn"
                                    class="w-9 h-9 rounded-full bg-stone-100 hover:bg-stone-200 text-stone-600 flex items-center justify-center transition-colors cursor-pointer"
                                    aria-label="Tutup panel filter">
                                <i data-lucide="x" class="w-4 h-4"></i>
                            </button>
                        </div>

                        <!-- Scrollable Filter Content -->
                        <div class="flex-1 overflow-y-auto p-5 space-y-6 lg:p-0 lg:space-y-6 lg:overflow-visible">

                            <!-- Desktop Header: Title & Reset -->
                            <div class="hidden lg:flex items-center justify-between">
                                <div class="flex items-center gap-2.5">
                                    <i data-lucide="sliders-horizontal" class="w-5 h-5 text-[#a24d10]"></i>
                                    <h3 class="font-extrabold text-[#131b2e] text-lg tracking-tight">Filter Produk</h3>
                                </div>
                                <button type="button" id="sidebar-reset-btn" class="text-xs font-bold text-[#a24d10] hover:text-[#ea580c] hover:underline transition-colors cursor-pointer active:scale-95">
                                    Reset
                                </button>
                            </div>

                            <!-- Mobile Only Sort Control Inside Drawer -->
                            <div class="lg:hidden space-y-2 pb-4 border-b border-stone-100">
                                <label for="mobile-product-sort" class="block font-bold text-[#131b2e] text-sm">Urutkan Produk</label>
                                <select id="mobile-product-sort"
                                        class="w-full px-3.5 py-2.5 rounded-xl border border-stone-200 bg-white text-sm font-semibold text-[#131b2e] focus:outline-none focus:ring-2 focus:ring-[#f97316]">
                                    <option value="popular" {{ $sort === 'popular' ? 'selected' : '' }}>Terpopuler</option>
                                    <option value="newest" {{ $sort === 'newest' ? 'selected' : '' }}>Terbaru</option>
                                    <option value="price_asc" {{ $sort === 'price_asc' ? 'selected' : '' }}>Harga Terendah</option>
                                    <option value="price_desc" {{ $sort === 'price_desc' ? 'selected' : '' }}>Harga Tertinggi</option>
                                </select>
                            </div>

                            <!-- 1. Jenis Hewan -->
                            <div>
                                <h4 class="font-bold text-[#131b2e] text-sm mb-3">Jenis Hewan</h4>
                                <div id="pet-type-filter-group" class="grid grid-cols-3 gap-2" role="radiogroup" aria-label="Filter Jenis Hewan">
                                    @foreach($petTypeOptions as $petOpt)
                                        @php
                                            $isPetSelected = $petType === $petOpt['value'];
                                        @endphp
                                        <button type="button"
                                                data-pet-type="{{ $petOpt['value'] }}"
                                                aria-pressed="{{ $isPetSelected ? 'true' : 'false' }}"
                                                @if($isPetSelected) data-active="true" @endif
                                                class="pet-type-filter-btn px-2 py-2 rounded-xl text-xs text-center whitespace-nowrap transition-all cursor-pointer active:scale-95 {{ $isPetSelected ? 'border-2 border-orange-500 bg-orange-50/40 text-orange-700 font-semibold ring-1 ring-orange-500/20' : 'border border-slate-200 bg-white text-slate-700 hover:border-orange-300 font-medium' }}">
                                            {{ $petOpt['label'] }}
                                        </button>
                                    @endforeach
                                </div>
                            </div>

                            <!-- 2. Kategori Produk -->
                            <div>
                                <h4 class="font-bold text-[#131b2e] text-sm mb-3">Kategori Produk</h4>
                                <div class="space-y-1">
                                    @forelse($categories as $category)
                                    <label class="flex items-center justify-between py-1.5 text-xs text-stone-700 font-medium cursor-pointer select-none hover:text-[#a24d10] transition-colors group">
                                        <span class="flex items-center gap-2.5">
                                            <input type="checkbox"
                                                   name="category[]"
                                                   value="{{ $category->slug }}"
                                                   {{ in_array($category->slug, $selectedCategories, true) ? 'checked' : '' }}
                                                   class="filter-cat w-4 h-4 rounded border-stone-300 accent-[#a24d10] cursor-pointer">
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
                            <div>
                                <h4 class="font-bold text-[#131b2e] text-sm mb-3">Brand Populer</h4>
                                <div class="grid grid-cols-2 gap-2" id="brand-filter-grid">
                                    @foreach($popularBrands as $brand)
                                    @php
                                        $isBrandSelected = in_array($brand['slug'], $selectedBrands, true);
                                    @endphp
                                    <button type="button" data-brand="{{ $brand['slug'] }}" title="{{ $brand['name'] }}"
                                            @if($isBrandSelected) data-active="true" @endif
                                            class="brand-filter-btn group relative h-14 w-full flex items-center justify-center rounded-xl border bg-white hover:shadow-xs transition-all cursor-pointer active:scale-95 shadow-2xs overflow-hidden {{ $isBrandSelected ? 'border-[#f97316] ring-2 ring-[#f97316] shadow-sm' : 'border-stone-200/90 hover:border-orange-300' }}">
                                        <span class="brand-check absolute top-1 right-1.5 w-4 h-4 rounded-full bg-[#f97316] text-white flex items-center justify-center text-[10px] font-bold transition-opacity z-10 shadow-xs {{ $isBrandSelected ? 'opacity-100' : 'opacity-0' }}">✓</span>
                                        <img src="{{ asset($brand['image']) }}" alt="{{ $brand['name'] }}" loading="lazy" decoding="async" class="w-full h-full object-cover pointer-events-none transition-transform duration-200 group-hover:scale-105">
                                    </button>
                                    @endforeach
                                </div>
                            </div>

                            <!-- 3. Rentang Harga (Min/Max Input + Slider + Preset Cepat) -->
                            <div class="space-y-3">
                                <div class="flex items-center justify-between">
                                    <h4 class="font-bold text-[#131b2e] text-sm">Rentang Harga</h4>
                                    <span id="price-range-label" class="text-xs font-bold text-[#a24d10]">Rp 0 - 1Jt+</span>
                                </div>

                                <!-- Dua Input Angka Min & Max -->
                                <div class="grid grid-cols-2 gap-2">
                                    <div>
                                        <label for="price-min-input" class="block text-[10px] font-bold text-stone-400 uppercase mb-1">Harga Min</label>
                                        <div class="relative flex items-center">
                                            <span class="absolute left-2.5 text-[11px] font-semibold text-stone-400 pointer-events-none">Rp</span>
                                            <input type="text"
                                                   inputmode="numeric"
                                                   id="price-min-input"
                                                   value="{{ $minPrice !== null && $minPrice > 0 ? number_format($minPrice, 0, ',', '.') : '' }}"
                                                   placeholder="0"
                                                   class="w-full pl-8 pr-2 py-1.5 rounded-xl border border-stone-200 bg-stone-50/70 focus:bg-white text-xs font-bold text-[#131b2e] focus:outline-none focus:ring-2 focus:ring-[#f97316]">
                                        </div>
                                    </div>
                                    <div>
                                        <label for="price-max-input" class="block text-[10px] font-bold text-stone-400 uppercase mb-1">Harga Max</label>
                                        <div class="relative flex items-center">
                                            <span class="absolute left-2.5 text-[11px] font-semibold text-stone-400 pointer-events-none">Rp</span>
                                            <input type="text"
                                                   inputmode="numeric"
                                                   id="price-max-input"
                                                   value="{{ $maxPrice !== null ? number_format($maxPrice, 0, ',', '.') : '' }}"
                                                   placeholder="1.000.000+"
                                                   class="w-full pl-8 pr-2 py-1.5 rounded-xl border border-stone-200 bg-stone-50/70 focus:bg-white text-xs font-bold text-[#131b2e] focus:outline-none focus:ring-2 focus:ring-[#f97316]">
                                        </div>
                                    </div>
                                </div>

                                <!-- Dual Slider Container -->
                                <div class="relative h-6 flex items-center my-1">
                                    <div class="absolute w-full h-1.5 bg-stone-200 rounded-lg"></div>
                                    <div id="slider-track" class="absolute h-1.5 bg-[#a24d10] rounded-lg pointer-events-none transition-all duration-75" style="left: 0%; width: 100%;"></div>

                                    <input type="range" id="price-min-slider" min="0" max="1000000" step="10000" value="{{ $initialMinPrice }}"
                                           class="absolute w-full appearance-none bg-transparent pointer-events-none cursor-pointer z-20
                                                  [&::-webkit-slider-thumb]:pointer-events-auto [&::-webkit-slider-thumb]:appearance-none [&::-webkit-slider-thumb]:w-6 [&::-webkit-slider-thumb]:h-6 [&::-webkit-slider-thumb]:rounded-full [&::-webkit-slider-thumb]:bg-[#a24d10] [&::-webkit-slider-thumb]:shadow-md [&::-webkit-slider-thumb]:cursor-pointer [&::-webkit-slider-thumb]:hover:scale-110 [&::-webkit-slider-thumb]:transition-transform
                                                  [&::-moz-range-thumb]:pointer-events-auto [&::-moz-range-thumb]:appearance-none [&::-moz-range-thumb]:w-6 [&::-moz-range-thumb]:h-6 [&::-moz-range-thumb]:rounded-full [&::-moz-range-thumb]:bg-[#a24d10] [&::-moz-range-thumb]:border-none [&::-moz-range-thumb]:shadow-md [&::-moz-range-thumb]:cursor-pointer [&::-moz-range-thumb]:hover:scale-110 [&::-moz-range-thumb]:transition-transform">

                                    <input type="range" id="price-max-slider" min="0" max="1000000" step="10000" value="{{ $initialMaxPrice }}"
                                           class="absolute w-full appearance-none bg-transparent pointer-events-none cursor-pointer z-20
                                                  [&::-webkit-slider-thumb]:pointer-events-auto [&::-webkit-slider-thumb]:appearance-none [&::-webkit-slider-thumb]:w-6 [&::-webkit-slider-thumb]:h-6 [&::-webkit-slider-thumb]:rounded-full [&::-webkit-slider-thumb]:bg-[#a24d10] [&::-webkit-slider-thumb]:shadow-md [&::-webkit-slider-thumb]:cursor-pointer [&::-webkit-slider-thumb]:hover:scale-110 [&::-webkit-slider-thumb]:transition-transform
                                                  [&::-moz-range-thumb]:pointer-events-auto [&::-moz-range-thumb]:appearance-none [&::-moz-range-thumb]:w-6 [&::-moz-range-thumb]:h-6 [&::-moz-range-thumb]:rounded-full [&::-moz-range-thumb]:bg-[#a24d10] [&::-moz-range-thumb]:border-none [&::-moz-range-thumb]:shadow-md [&::-moz-range-thumb]:cursor-pointer [&::-moz-range-thumb]:hover:scale-110 [&::-moz-range-thumb]:transition-transform">
                                </div>

                                <!-- 3 Tombol Pilihan Cepat Harga -->
                                <div class="flex flex-wrap gap-1.5 pt-1">
                                    <button type="button"
                                            data-min="0"
                                            data-max="50000"
                                            data-preset="low"
                                            class="price-preset-btn px-2.5 py-1.5 rounded-xl text-[11px] font-bold transition cursor-pointer {{ $isPresetLow ? 'border-2 border-orange-500 bg-orange-50/60 text-orange-700' : 'border border-stone-200 bg-stone-50 hover:border-orange-300 text-stone-600' }}">
                                        &lt; Rp 50rb
                                    </button>
                                    <button type="button"
                                            data-min="50000"
                                            data-max="150000"
                                            data-preset="mid"
                                            class="price-preset-btn px-2.5 py-1.5 rounded-xl text-[11px] font-bold transition cursor-pointer {{ $isPresetMid ? 'border-2 border-orange-500 bg-orange-50/60 text-orange-700' : 'border border-stone-200 bg-stone-50 hover:border-orange-300 text-stone-600' }}">
                                        Rp 50rb - 150rb
                                    </button>
                                    <button type="button"
                                            data-min="150000"
                                            data-max=""
                                            data-preset="high"
                                            class="price-preset-btn px-2.5 py-1.5 rounded-xl text-[11px] font-bold transition cursor-pointer {{ $isPresetHigh ? 'border-2 border-orange-500 bg-orange-50/60 text-orange-700' : 'border border-stone-200 bg-stone-50 hover:border-orange-300 text-stone-600' }}">
                                        &gt; Rp 150rb
                                    </button>
                                </div>
                            </div>

                        </div>

                        <!-- Mobile Drawer Footer -->
                        <div class="p-4 border-t border-stone-100 bg-white flex items-center gap-3 lg:hidden shrink-0">
                            <button type="button"
                                    id="mobile-drawer-reset-btn"
                                    class="px-4 py-2.5 rounded-xl border border-stone-200 text-stone-600 hover:bg-stone-50 font-bold text-xs cursor-pointer">
                                Reset
                            </button>
                            <button type="button"
                                    id="apply-mobile-filter-btn"
                                    class="flex-1 py-2.5 px-4 rounded-xl bg-[#f97316] hover:bg-[#ea580c] text-white font-bold text-xs shadow-md shadow-orange-500/20 cursor-pointer">
                                Terapkan Filter
                            </button>
                        </div>

                    </div>
                </aside>

                <!-- Right Main Column: Search, Sort, Chips & Product Grid -->
                <div class="flex-1 min-w-0 w-full">

                    <!-- Toolbar: Info Jumlah, Search Input & Sort Dropdown + Mobile Drawer Trigger -->
                    <div class="flex flex-col xl:flex-row xl:items-center justify-between gap-3.5 mb-4">
                        <div class="flex items-center justify-between gap-3">
                            @php
                                $productCountSummary = $products->total() > 0
                                    ? 'Menampilkan ' . $products->firstItem() . '–' . $products->lastItem() . ' dari ' . $products->total() . ' produk ready'
                                    : 'Menampilkan 0 produk ready';
                            @endphp
                            <span id="product-count" class="font-bold text-[#131b2e] text-sm sm:text-base">{{ $productCountSummary }}</span>

                            <!-- Mobile Drawer Trigger (< lg) -->
                            <button type="button" id="mobile-filter-toggle"
                                    class="lg:hidden inline-flex items-center gap-2 px-3.5 py-2 rounded-xl bg-white border border-stone-200/90 font-bold text-xs text-[#131b2e] shadow-xs hover:border-orange-300 active:scale-95 transition-all shrink-0 cursor-pointer">
                                <i data-lucide="sliders-horizontal" class="w-3.5 h-3.5 text-[#f97316]"></i>
                                <span>Filter &amp; Urutkan</span>
                                <span id="active-filter-indicator" class="{{ $activeFilterCount > 0 ? '' : 'hidden' }} px-1.5 py-0.5 rounded-full text-[10px] font-extrabold bg-orange-100 text-[#ea580c]">
                                    {{ $activeFilterCount }}
                                </span>
                            </button>
                        </div>

                        <div class="flex flex-col sm:flex-row items-stretch sm:items-center gap-2.5 w-full xl:w-auto">
                            <!-- Search Bar -->
                            <div class="relative flex-1 sm:w-64 xl:w-72">
                                <i data-lucide="search" class="w-4 h-4 text-stone-400 absolute left-3.5 top-1/2 -translate-y-1/2 pointer-events-none"></i>
                                <input type="text"
                                       id="product-search"
                                       name="search"
                                       value="{{ $search }}"
                                       placeholder="Cari nama produk, obat, atau merek..."
                                       class="w-full pl-10 pr-8 py-2.5 rounded-xl border border-stone-200 bg-white text-base sm:text-sm text-[#131b2e] placeholder:text-stone-400 focus:outline-none focus:ring-2 focus:ring-[#f97316] shadow-2xs transition-all">
                                <button type="button"
                                        id="clear-search-btn"
                                        class="{{ $search !== '' ? '' : 'hidden' }} absolute right-2.5 top-1/2 -translate-y-1/2 text-stone-400 hover:text-stone-700 p-1 cursor-pointer"
                                        aria-label="Hapus pencarian">
                                    <i data-lucide="x" class="w-3.5 h-3.5"></i>
                                </button>
                            </div>

                            <!-- Sort Dropdown (Desktop Only; Mobile uses drawer) -->
                            <div class="hidden lg:flex items-center gap-2 shrink-0">
                                <label for="product-sort" class="text-xs font-bold text-stone-500 whitespace-nowrap">Urutkan:</label>
                                <select id="product-sort"
                                        name="sort"
                                        class="px-3.5 py-2.5 rounded-xl border border-stone-200 bg-white text-xs sm:text-sm font-semibold text-[#131b2e] focus:outline-none focus:ring-2 focus:ring-[#f97316] shadow-2xs cursor-pointer">
                                    <option value="popular" {{ $sort === 'popular' ? 'selected' : '' }}>Terpopuler</option>
                                    <option value="newest" {{ $sort === 'newest' ? 'selected' : '' }}>Terbaru</option>
                                    <option value="price_asc" {{ $sort === 'price_asc' ? 'selected' : '' }}>Harga Terendah</option>
                                    <option value="price_desc" {{ $sort === 'price_desc' ? 'selected' : '' }}>Harga Tertinggi</option>
                                </select>
                            </div>
                        </div>
                    </div>

                    <!-- Dynamic Results Region (Swapped cleanly on filter/sort/pagination) -->
                    <div id="catalog-results-region" class="transition-opacity duration-150">

                        <!-- Active Filter Chips -->
                        @if($activeFilterCount > 0)
                        <div id="active-filter-chips" class="flex flex-wrap items-center gap-2 mb-5 p-3 rounded-2xl bg-white border border-stone-200/80 shadow-2xs">
                            @if($petType !== 'all')
                            <button type="button"
                                    data-chip-remove="pet_type"
                                    class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-xs font-semibold bg-orange-50 text-[#9d4300] border border-orange-200 hover:bg-orange-100 transition-colors cursor-pointer">
                                <span>Jenis Hewan: {{ $petTypeLabels[$petType] ?? ucfirst($petType) }}</span>
                                <span aria-hidden="true" class="font-bold text-orange-600">&times;</span>
                            </button>
                            @endif

                            @if($search !== '')
                            <button type="button"
                                    data-chip-remove="search"
                                    class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-xs font-semibold bg-orange-50 text-[#9d4300] border border-orange-200 hover:bg-orange-100 transition-colors cursor-pointer">
                                <span>Cari: "{{ $search }}"</span>
                                <span aria-hidden="true" class="font-bold text-orange-600">&times;</span>
                            </button>
                            @endif

                            @foreach($selectedCategories as $catSlug)
                            <button type="button"
                                    data-chip-remove="category"
                                    data-chip-value="{{ $catSlug }}"
                                    class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-xs font-semibold bg-orange-50 text-[#9d4300] border border-orange-200 hover:bg-orange-100 transition-colors cursor-pointer">
                                <span>Kategori: {{ $categoryNamesBySlug[$catSlug] ?? $catSlug }}</span>
                                <span aria-hidden="true" class="font-bold text-orange-600">&times;</span>
                            </button>
                            @endforeach

                            @foreach($selectedBrands as $brandSlug)
                            <button type="button"
                                    data-chip-remove="brand"
                                    data-chip-value="{{ $brandSlug }}"
                                    class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-xs font-semibold bg-orange-50 text-[#9d4300] border border-orange-200 hover:bg-orange-100 transition-colors cursor-pointer">
                                <span>Merek: {{ $brandNamesBySlug[$brandSlug] ?? $brandSlug }}</span>
                                <span aria-hidden="true" class="font-bold text-orange-600">&times;</span>
                            </button>
                            @endforeach

                            @if($hasPriceFilter)
                            @php
                                $priceChipText = match (true) {
                                    $isPresetLow => '< Rp 50rb',
                                    $isPresetMid => 'Rp 50rb - 150rb',
                                    $isPresetHigh => '> Rp 150rb',
                                    $minPrice !== null && $maxPrice !== null => 'Rp ' . number_format($minPrice, 0, ',', '.') . ' - Rp ' . number_format($maxPrice, 0, ',', '.'),
                                    $minPrice !== null => '>= Rp ' . number_format($minPrice, 0, ',', '.'),
                                    default => '<= Rp ' . number_format((int) $maxPrice, 0, ',', '.'),
                                };
                            @endphp
                            <button type="button"
                                    data-chip-remove="price"
                                    class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-xs font-semibold bg-orange-50 text-[#9d4300] border border-orange-200 hover:bg-orange-100 transition-colors cursor-pointer">
                                <span>Harga: {{ $priceChipText }}</span>
                                <span aria-hidden="true" class="font-bold text-orange-600">&times;</span>
                            </button>
                            @endif

                            <button type="button"
                                    id="chips-reset-all-btn"
                                    class="ml-auto text-xs font-bold text-[#f97316] hover:text-[#ea580c] hover:underline cursor-pointer">
                                Reset Semua
                            </button>
                        </div>
                        @endif

                        <!-- Grid Container -->
                        @if($products->isNotEmpty())
                        <div id="product-grid" class="grid grid-cols-2 xl:grid-cols-3 gap-3 sm:gap-6">
                            @foreach($products as $product)
                            <div class="product-card hover-lift reveal-on-scroll reveal-delay-1 bg-white rounded-2xl sm:rounded-3xl p-3 sm:p-5 border border-stone-200/90 shadow-xs hover:shadow-xl hover:border-orange-300 transition-all duration-300 flex flex-col h-full group"
                                 data-category="{{ $product->category->slug ?? '' }}"
                                 data-brand="{{ $product->brand_slug }}"
                                 data-pet-type="{{ $product->pet_type ?? 'all' }}"
                                 data-price="{{ $product->price }}"
                                 data-service="instant{{ $product->is_featured ? ',promo' : '' }}"
                                 data-name="{{ strtolower($product->name . ' ' . ($product->category->name ?? '') . ' ' . $product->description) }}">
                                <div>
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

                                    <div class="aspect-square bg-white rounded-xl p-2 sm:p-3 flex items-center justify-center overflow-hidden mb-2.5 sm:mb-4 border border-stone-100 relative group/img">
                                        <a href="{{ route('catalog.show', $product->slug) }}"
                                           class="w-full h-full flex items-center justify-center"
                                           aria-label="Lihat detail {{ $product->name }}">
                                            <img src="{{ $product->image_url }}" alt="{{ $product->name }}" loading="lazy" decoding="async" onerror="this.onerror=null;this.src='{{ \App\Models\Product::fallbackImageUrl() }}';" class="w-full h-full object-contain transition-transform duration-500 {{ $product->stock > 0 ? 'group-hover:scale-105' : 'opacity-60 grayscale-[30%]' }}">
                                        </a>
                                        <button type="button"
                                                class="wishlist-toggle-btn absolute top-2 right-2 sm:top-3 sm:right-3 w-8 h-8 sm:w-9 sm:h-9 rounded-full bg-white/90 hover:bg-white text-stone-400 hover:text-rose-500 shadow-sm flex items-center justify-center transition-all z-10 active:scale-90 hover:scale-110 cursor-pointer"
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
                                    <h3 class="font-bold text-[#131b2e] text-xs sm:text-sm mt-0.5 line-clamp-2 min-h-[2.25rem] sm:min-h-[2.5rem]">
                                        <a href="{{ route('catalog.show', $product->slug) }}" class="hover:text-[#f97316] transition-colors">
                                            {{ $product->name }}
                                        </a>
                                    </h3>

                                    <div class="flex flex-wrap items-center gap-1 text-[11px] sm:text-xs text-stone-500 mt-1.5 sm:mt-2 {{ $product->is_vet_recommended ? 'mb-2 sm:mb-2.5' : 'mb-3 sm:mb-4' }}">
                                        <span>⭐ {{ $product->rating }}</span>
                                        <span>({{ $product->sold_count }}+ Terjual)</span>
                                    </div>

                                    @if($product->is_vet_recommended)
                                        <div class="mb-3 sm:mb-4 space-y-1">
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

                                <div class="pt-3 sm:pt-4 mt-auto border-t border-stone-100 flex items-center justify-between gap-2">
                                    <div class="min-w-0">
                                        @if($product->original_price)
                                            <span class="text-[10px] text-stone-400 line-through block">Rp {{ number_format($product->original_price, 0, ',', '.') }}</span>
                                        @endif
                                        <span class="text-sm sm:text-base font-extrabold text-[#131b2e] block truncate">{{ $product->formatted_price }}</span>
                                    </div>
                                    @if($product->stock > 0)
                                        <button type="button"
                                                class="add-to-cart-btn w-8 h-8 sm:w-10 sm:h-10 shrink-0 rounded-full bg-[#f97316] hover:bg-[#ea580c] text-white flex items-center justify-center shadow-md shadow-orange-500/20 active:scale-90 hover:scale-110 hover:shadow-lg transition-all duration-200 cursor-pointer"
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
                            @endforeach
                        </div>
                        @else
                        <!-- Empty State -->
                        <div id="empty-state" class="text-center py-20 space-y-4">
                            <div class="w-16 h-16 rounded-full bg-orange-100 text-[#f97316] flex items-center justify-center mx-auto">
                                <i data-lucide="search-x" class="w-8 h-8"></i>
                            </div>
                            <h3 class="text-lg font-bold text-[#131b2e]">Produk tidak ditemukan</h3>
                            <p class="text-sm text-stone-500 max-w-sm mx-auto">
                                Coba sesuaikan filter kategori, brand, atau harga untuk menemukan produk yang Anda cari.
                            </p>
                            <button type="button" id="reset-filter-btn" class="px-6 py-2.5 rounded-full bg-[#f97316] hover:bg-[#ea580c] text-white font-bold text-xs shadow-md transition-all active:scale-95 cursor-pointer">
                                Reset Filter
                            </button>
                        </div>
                        @endif

                        @if($products->hasPages())
                        <div id="catalog-pagination" class="mt-8 pt-6 border-t border-stone-200/80">
                            {{ $products->onEachSide(1)->links('vendor.pagination.meow') }}
                        </div>
                        @endif

                    </div>

                </div>
            </div>
        </div>
    </section>

@endsection

@push('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function () {
        const CATALOG_URL = @json(request()->routeIs('shop') ? route('shop') : route('catalog'));
        const SLIDER_MIN = 0;
        const SLIDER_MAX = 1000000;

        const petTypeButtons = document.querySelectorAll('.pet-type-filter-btn');
        const categoryCheckboxes = document.querySelectorAll('.filter-cat');
        const brandButtons = document.querySelectorAll('.brand-filter-btn');
        const priceMinSlider = document.getElementById('price-min-slider');
        const priceMaxSlider = document.getElementById('price-max-slider');
        const priceMinInput = document.getElementById('price-min-input');
        const priceMaxInput = document.getElementById('price-max-input');
        const pricePresetButtons = document.querySelectorAll('.price-preset-btn');
        const sliderTrack = document.getElementById('slider-track');
        const priceRangeLabel = document.getElementById('price-range-label');
        const searchInput = document.getElementById('product-search');
        const clearSearchBtn = document.getElementById('clear-search-btn');
        const sortSelect = document.getElementById('product-sort');
        const mobileSortSelect = document.getElementById('mobile-product-sort');
        const sidebarResetBtn = document.getElementById('sidebar-reset-btn');
        const mobileDrawerResetBtn = document.getElementById('mobile-drawer-reset-btn');
        const mobileToggle = document.getElementById('mobile-filter-toggle');
        const filterDrawerBackdrop = document.getElementById('filter-drawer-backdrop');
        const filterCard = document.getElementById('filter-card');
        const closeFilterDrawerBtn = document.getElementById('close-filter-drawer-btn');
        const applyMobileFilterBtn = document.getElementById('apply-mobile-filter-btn');
        const activeFilterIndicator = document.getElementById('active-filter-indicator');

        let selectedPetType = @json($petType);
        const selectedCategories = new Set(@json($selectedCategories));
        const selectedBrands = new Set(@json($selectedBrands));
        let filterMinPrice = @json($minPrice);
        let filterMaxPrice = @json($maxPrice);
        let searchQuery = @json($search);
        let sortBy = @json($sort);
        let searchDebounceTimer = null;
        let currentAbortController = null;

        const activePetTypeClasses = ['border-2', 'border-orange-500', 'bg-orange-50/40', 'text-orange-700', 'font-semibold', 'ring-1', 'ring-orange-500/20'];
        const inactivePetTypeClasses = ['border', 'border-slate-200', 'bg-white', 'text-slate-700', 'hover:border-orange-300', 'font-medium'];
        const activeBrandClasses = ['border-[#f97316]', 'ring-2', 'ring-[#f97316]', 'shadow-sm'];
        const inactiveBrandClasses = ['border-stone-200/90', 'hover:border-orange-300'];
        const activePresetClasses = ['border-2', 'border-orange-500', 'bg-orange-50/60', 'text-orange-700'];
        const inactivePresetClasses = ['border', 'border-stone-200', 'bg-stone-50', 'hover:border-orange-300', 'text-stone-600'];

        function isDesktopViewport() {
            return window.innerWidth >= 1024;
        }

        function parseDigits(raw) {
            const digits = String(raw || '').replace(/\D+/g, '');
            return digits === '' ? null : parseInt(digits, 10);
        }

        function formatShortPrice(val) {
            if (val === null || val >= SLIDER_MAX) {
                return '1Jt+';
            }
            if (val === 0) {
                return '0';
            }
            if (val >= 1000) {
                return `${Math.round(val / 1000)}rb`;
            }
            return `${val}`;
        }

        function syncPetTypeButtons() {
            petTypeButtons.forEach(btn => {
                const isSelected = (btn.dataset.petType || 'all') === selectedPetType;
                btn.classList.remove(...(isSelected ? inactivePetTypeClasses : activePetTypeClasses));
                btn.classList.add(...(isSelected ? activePetTypeClasses : inactivePetTypeClasses));
                btn.setAttribute('aria-pressed', isSelected ? 'true' : 'false');
                if (isSelected) {
                    btn.setAttribute('data-active', 'true');
                } else {
                    btn.removeAttribute('data-active');
                }
            });
        }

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

        function syncPresetButtons() {
            pricePresetButtons.forEach(btn => {
                const pMin = btn.dataset.min === '' ? null : parseInt(btn.dataset.min, 10);
                const pMax = btn.dataset.max === '' ? null : parseInt(btn.dataset.max, 10);
                const isMatch = (filterMinPrice || 0) === (pMin || 0) && filterMaxPrice === pMax && (filterMinPrice !== null || filterMaxPrice !== null);

                btn.classList.remove(...(isMatch ? inactivePresetClasses : activePresetClasses));
                btn.classList.add(...(isMatch ? activePresetClasses : inactivePresetClasses));
            });
        }

        function syncPriceControls() {
            const sliderMin = filterMinPrice !== null ? Math.max(SLIDER_MIN, Math.min(SLIDER_MAX, filterMinPrice)) : SLIDER_MIN;
            const sliderMax = filterMaxPrice !== null ? Math.max(SLIDER_MIN, Math.min(SLIDER_MAX, filterMaxPrice)) : SLIDER_MAX;

            if (priceMinSlider) priceMinSlider.value = sliderMin;
            if (priceMaxSlider) priceMaxSlider.value = sliderMax;

            const percentMin = Math.max(0, Math.min(100, (sliderMin / SLIDER_MAX) * 100));
            const percentMax = Math.max(0, Math.min(100, (sliderMax / SLIDER_MAX) * 100));
            if (sliderTrack) {
                sliderTrack.style.left = `${percentMin}%`;
                sliderTrack.style.width = `${Math.max(0, percentMax - percentMin)}%`;
            }

            if (priceMinInput) {
                priceMinInput.value = (filterMinPrice !== null && filterMinPrice > 0) ? filterMinPrice.toLocaleString('id-ID') : '';
            }
            if (priceMaxInput) {
                priceMaxInput.value = filterMaxPrice !== null ? filterMaxPrice.toLocaleString('id-ID') : '';
            }

            if (priceRangeLabel) {
                const minLabel = formatShortPrice(filterMinPrice ?? 0);
                const maxLabel = filterMaxPrice !== null ? `Rp ${filterMaxPrice.toLocaleString('id-ID')}` : '1Jt+';
                priceRangeLabel.textContent = `Rp ${minLabel} - ${maxLabel}`;
            }

            syncPresetButtons();
        }

        function updateActiveFilterBadge() {
            const count = (selectedPetType && selectedPetType !== 'all' ? 1 : 0)
                + selectedCategories.size
                + selectedBrands.size
                + (searchQuery ? 1 : 0)
                + (filterMinPrice !== null || filterMaxPrice !== null ? 1 : 0);

            if (activeFilterIndicator) {
                activeFilterIndicator.textContent = `${count}`;
                activeFilterIndicator.classList.toggle('hidden', count === 0);
            }
        }

        function buildCatalogUrl(page = 1) {
            const params = new URLSearchParams();
            if (selectedPetType === 'cat') {
                params.set('animal', 'kucing');
            } else if (selectedPetType === 'dog') {
                params.set('animal', 'anjing');
            }
            if (selectedCategories.size > 0) {
                Array.from(selectedCategories).forEach(categorySlug => {
                    params.append('categories[]', categorySlug);
                });
            }
            if (selectedBrands.size > 0) {
                params.set('brand', Array.from(selectedBrands).join(','));
            }
            if (searchQuery) {
                params.set('search', searchQuery);
            }
            if (filterMinPrice !== null && filterMinPrice > 0) {
                params.set('min_price', String(filterMinPrice));
            }
            if (filterMaxPrice !== null && filterMaxPrice > 0) {
                params.set('max_price', String(filterMaxPrice));
            }
            if (sortBy && sortBy !== 'popular') {
                params.set('sort', sortBy);
            }
            if (page > 1) {
                params.set('page', String(page));
            }

            const queryStr = params.toString();
            return queryStr ? `${CATALOG_URL}?${queryStr}` : CATALOG_URL;
        }

        async function fetchCatalogResults(targetUrl, { scrollToGrid = false } = {}) {
            const region = document.getElementById('catalog-results-region');
            const countEl = document.getElementById('product-count');
            if (!region) {
                window.location.href = targetUrl;
                return;
            }

            if (currentAbortController) {
                currentAbortController.abort();
            }
            currentAbortController = new AbortController();

            region.classList.add('opacity-50');
            updateActiveFilterBadge();

            try {
                const response = await fetch(targetUrl, {
                    headers: {
                        'X-Requested-With': 'XMLHttpRequest'
                    },
                    signal: currentAbortController.signal
                });

                if (!response.ok) {
                    throw new Error(`HTTP ${response.status}`);
                }

                const htmlText = await response.text();
                const parsedDoc = new DOMParser().parseFromString(htmlText, 'text/html');
                const newRegion = parsedDoc.getElementById('catalog-results-region');
                const newCount = parsedDoc.getElementById('product-count');

                if (newRegion) {
                    region.innerHTML = newRegion.innerHTML;
                }
                if (newCount && countEl) {
                    countEl.textContent = newCount.textContent;
                }

                window.history.replaceState({}, '', targetUrl);

                if (window.createLucideIcons) window.createLucideIcons();
                if (window.initScrollReveal) window.initScrollReveal();
                if (window.MeowShop && typeof window.MeowShop.syncWishlistButtons === 'function') {
                    window.MeowShop.syncWishlistButtons();
                }

                if (scrollToGrid) {
                    document.getElementById('catalog-top-anchor')?.scrollIntoView({ behavior: 'smooth', block: 'start' });
                }
            } catch (err) {
                if (err && err.name === 'AbortError') {
                    return;
                }
                window.location.href = targetUrl;
            } finally {
                region.classList.remove('opacity-50');
            }
        }

        function applyFilters(page = 1, options = {}) {
            fetchCatalogResults(buildCatalogUrl(page), options);
        }

        let filterBackdropTimer = null;

        function openFilterDrawer() {
            if (filterDrawerBackdrop) {
                if (filterBackdropTimer) {
                    clearTimeout(filterBackdropTimer);
                    filterBackdropTimer = null;
                }
                filterDrawerBackdrop.classList.remove('hidden', 'drawer-fade-out');
                filterDrawerBackdrop.classList.add('drawer-fade-in');
            }
            if (filterCard) {
                filterCard.classList.remove('translate-x-full', 'pointer-events-none');
                filterCard.classList.add('translate-x-0');
            }
            document.body.style.overflow = 'hidden';
        }

        function closeFilterDrawer() {
            if (filterDrawerBackdrop) {
                if (filterBackdropTimer) {
                    clearTimeout(filterBackdropTimer);
                    filterBackdropTimer = null;
                }
                filterDrawerBackdrop.classList.remove('drawer-fade-in');
                filterDrawerBackdrop.classList.add('drawer-fade-out');
                filterBackdropTimer = setTimeout(() => {
                    filterDrawerBackdrop.classList.add('hidden');
                    filterDrawerBackdrop.classList.remove('drawer-fade-out');
                    filterBackdropTimer = null;
                }, 250);
            }
            if (filterCard) {
                filterCard.classList.add('translate-x-full', 'pointer-events-none');
                filterCard.classList.remove('translate-x-0');
            }
            document.body.style.overflow = '';
        }

        function resetAllFilters({ applyImmediately = true } = {}) {
            selectedPetType = 'all';
            syncPetTypeButtons();

            categoryCheckboxes.forEach(cb => cb.checked = false);
            selectedCategories.clear();

            brandButtons.forEach(btn => setBrandButtonActive(btn, false));
            selectedBrands.clear();

            filterMinPrice = null;
            filterMaxPrice = null;
            syncPriceControls();

            searchQuery = '';
            if (searchInput) searchInput.value = '';
            if (clearSearchBtn) clearSearchBtn.classList.add('hidden');

            sortBy = 'popular';
            if (sortSelect) sortSelect.value = 'popular';
            if (mobileSortSelect) mobileSortSelect.value = 'popular';

            updateActiveFilterBadge();
            if (applyImmediately) {
                applyFilters(1);
            }
        }

        // Pet type segmented pills
        petTypeButtons.forEach(btn => {
            btn.addEventListener('click', function () {
                const nextType = this.dataset.petType || 'all';
                if (selectedPetType === nextType) {
                    return;
                }
                selectedPetType = nextType;
                syncPetTypeButtons();
                updateActiveFilterBadge();
                if (isDesktopViewport()) {
                    applyFilters(1);
                }
            });
        });

        // Category checkboxes
        categoryCheckboxes.forEach(cb => {
            cb.addEventListener('change', function () {
                if (this.checked) {
                    selectedCategories.add(this.value);
                } else {
                    selectedCategories.delete(this.value);
                }
                updateActiveFilterBadge();
                if (isDesktopViewport()) {
                    applyFilters(1);
                }
            });
        });

        // Brand filter buttons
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
                updateActiveFilterBadge();
                if (isDesktopViewport()) {
                    applyFilters(1);
                }
            });
        });

        // Dual Price Sliders
        if (priceMinSlider) {
            priceMinSlider.addEventListener('input', function () {
                let val = parseInt(this.value, 10);
                const curMax = filterMaxPrice !== null ? filterMaxPrice : SLIDER_MAX;
                if (val > curMax) {
                    val = curMax;
                    this.value = val;
                }
                filterMinPrice = val > 0 ? val : null;
                priceMinSlider.style.zIndex = '25';
                if (priceMaxSlider) priceMaxSlider.style.zIndex = '20';
                syncPriceControls();
                updateActiveFilterBadge();
            });
            priceMinSlider.addEventListener('change', function () {
                if (isDesktopViewport()) {
                    applyFilters(1);
                }
            });
        }

        if (priceMaxSlider) {
            priceMaxSlider.addEventListener('input', function () {
                let val = parseInt(this.value, 10);
                const curMin = filterMinPrice !== null ? filterMinPrice : 0;
                if (val < curMin) {
                    val = curMin;
                    this.value = val;
                }
                filterMaxPrice = val < SLIDER_MAX ? val : null;
                priceMaxSlider.style.zIndex = '25';
                if (priceMinSlider) priceMinSlider.style.zIndex = '20';
                syncPriceControls();
                updateActiveFilterBadge();
            });
            priceMaxSlider.addEventListener('change', function () {
                if (isDesktopViewport()) {
                    applyFilters(1);
                }
            });
        }

        // Price numeric inputs (Min / Max synced with sliders)
        function handlePriceNumericInput() {
            let minVal = parseDigits(priceMinInput?.value);
            let maxVal = parseDigits(priceMaxInput?.value);

            if (minVal !== null && maxVal !== null && minVal > maxVal) {
                maxVal = minVal;
            }

            filterMinPrice = (minVal !== null && minVal > 0) ? minVal : null;
            filterMaxPrice = (maxVal !== null && maxVal > 0) ? maxVal : null;
            syncPriceControls();
            updateActiveFilterBadge();

            if (isDesktopViewport()) {
                clearTimeout(searchDebounceTimer);
                searchDebounceTimer = setTimeout(() => applyFilters(1), 350);
            }
        }

        if (priceMinInput) {
            priceMinInput.addEventListener('change', handlePriceNumericInput);
            priceMinInput.addEventListener('keydown', function (e) {
                if (e.key === 'Enter') {
                    e.preventDefault();
                    handlePriceNumericInput();
                }
            });
        }

        if (priceMaxInput) {
            priceMaxInput.addEventListener('change', handlePriceNumericInput);
            priceMaxInput.addEventListener('keydown', function (e) {
                if (e.key === 'Enter') {
                    e.preventDefault();
                    handlePriceNumericInput();
                }
            });
        }

        // Quick Price Preset Buttons (< Rp 50rb, Rp 50rb - 150rb, > Rp 150rb)
        pricePresetButtons.forEach(btn => {
            btn.addEventListener('click', function () {
                const pMin = this.dataset.min === '' ? null : parseInt(this.dataset.min, 10);
                const pMax = this.dataset.max === '' ? null : parseInt(this.dataset.max, 10);
                const alreadyActive = (filterMinPrice || 0) === (pMin || 0) && filterMaxPrice === pMax && (filterMinPrice !== null || filterMaxPrice !== null);

                if (alreadyActive) {
                    filterMinPrice = null;
                    filterMaxPrice = null;
                } else {
                    filterMinPrice = (pMin !== null && pMin > 0) ? pMin : null;
                    filterMaxPrice = pMax;
                }

                syncPriceControls();
                updateActiveFilterBadge();
                if (isDesktopViewport()) {
                    applyFilters(1);
                }
            });
        });

        // Quick Search bar
        if (searchInput) {
            searchInput.addEventListener('input', function (e) {
                searchQuery = e.target.value.trim();
                if (clearSearchBtn) {
                    clearSearchBtn.classList.toggle('hidden', searchQuery === '');
                }
                updateActiveFilterBadge();
                clearTimeout(searchDebounceTimer);
                searchDebounceTimer = setTimeout(() => applyFilters(1), 320);
            });
            searchInput.addEventListener('keydown', function (e) {
                if (e.key === 'Enter') {
                    e.preventDefault();
                    clearTimeout(searchDebounceTimer);
                    searchQuery = this.value.trim();
                    applyFilters(1);
                }
            });
        }

        if (clearSearchBtn) {
            clearSearchBtn.addEventListener('click', function () {
                searchQuery = '';
                if (searchInput) searchInput.value = '';
                clearSearchBtn.classList.add('hidden');
                updateActiveFilterBadge();
                applyFilters(1);
            });
        }

        // Sort Select (Desktop & Mobile synced)
        function handleSortChange(val) {
            sortBy = val || 'popular';
            if (sortSelect) sortSelect.value = sortBy;
            if (mobileSortSelect) mobileSortSelect.value = sortBy;
            if (isDesktopViewport()) {
                applyFilters(1);
            }
        }

        if (sortSelect) {
            sortSelect.addEventListener('change', function () {
                handleSortChange(this.value);
                if (!isDesktopViewport()) {
                    applyFilters(1);
                }
            });
        }

        if (mobileSortSelect) {
            mobileSortSelect.addEventListener('change', function () {
                handleSortChange(this.value);
            });
        }

        // Reset Buttons
        if (sidebarResetBtn) {
            sidebarResetBtn.addEventListener('click', () => resetAllFilters({ applyImmediately: true }));
        }
        if (mobileDrawerResetBtn) {
            mobileDrawerResetBtn.addEventListener('click', () => {
                resetAllFilters({ applyImmediately: false });
            });
        }

        // Mobile Slide-Over Drawer Listeners
        if (mobileToggle) {
            mobileToggle.addEventListener('click', openFilterDrawer);
        }
        if (closeFilterDrawerBtn) {
            closeFilterDrawerBtn.addEventListener('click', closeFilterDrawer);
        }
        if (filterDrawerBackdrop) {
            filterDrawerBackdrop.addEventListener('click', closeFilterDrawer);
        }
        if (applyMobileFilterBtn) {
            applyMobileFilterBtn.addEventListener('click', function () {
                closeFilterDrawer();
                applyFilters(1, { scrollToGrid: true });
            });
        }

        // Event Delegation inside #catalog-results-region (Chips ×, Reset Semua, Empty Reset, Pagination)
        const resultsRegion = document.getElementById('catalog-results-region');
        if (resultsRegion) {
            resultsRegion.addEventListener('click', function (event) {
                const chipBtn = event.target.closest('[data-chip-remove]');
                if (chipBtn) {
                    const type = chipBtn.dataset.chipRemove;
                    const value = chipBtn.dataset.chipValue || '';

                    if (type === 'pet_type') {
                        selectedPetType = 'all';
                        syncPetTypeButtons();
                    } else if (type === 'search') {
                        searchQuery = '';
                        if (searchInput) searchInput.value = '';
                        if (clearSearchBtn) clearSearchBtn.classList.add('hidden');
                    } else if (type === 'category') {
                        selectedCategories.delete(value);
                        categoryCheckboxes.forEach(cb => {
                            if (cb.value === value) cb.checked = false;
                        });
                    } else if (type === 'brand') {
                        selectedBrands.delete(value);
                        brandButtons.forEach(btn => {
                            if (btn.dataset.brand === value) setBrandButtonActive(btn, false);
                        });
                    } else if (type === 'price') {
                        filterMinPrice = null;
                        filterMaxPrice = null;
                        syncPriceControls();
                    }

                    updateActiveFilterBadge();
                    applyFilters(1);
                    return;
                }

                if (event.target.closest('#chips-reset-all-btn') || event.target.closest('#reset-filter-btn')) {
                    resetAllFilters({ applyImmediately: true });
                    return;
                }

                const pageLink = event.target.closest('#catalog-pagination a[href]');
                if (pageLink) {
                    event.preventDefault();
                    fetchCatalogResults(pageLink.href, { scrollToGrid: true });
                }
            });
        }

        syncPetTypeButtons();
        syncPriceControls();
        updateActiveFilterBadge();
    });
</script>
@endpush
