<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="scroll-smooth">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>@yield('title', 'MEOW Pet Shop n Care Purwokerto | Lengkap & Terpercaya untuk Semua Kebutuhan Anabul')</title>
    <meta name="description" content="@yield('meta_description', 'MEOW Pet Shop n Care Purwokerto: Dokter Hewan, Grooming, Boarding/Penitipan ber-AC, Pet Food, Vaksinasi, dan Antar-Jemput Delivery langsung ke rumah Anda di Purwokerto.')">

    <!-- Favicon -->
    <link rel="icon" type="image/x-icon" href="{{ asset('favicon.ico') }}?v=3">
    <link rel="icon" type="image/png" sizes="32x32" href="{{ asset('images/favicon.png') }}?v=3">
    <link rel="apple-touch-icon" href="{{ asset('apple-touch-icon.png') }}?v=3">

    <!-- Google Fonts: Plus Jakarta Sans & Inter from Bunny CDN -->
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=plus-jakarta-sans:400,500,600,700,800|inter:400,500,600,700" rel="stylesheet" />

    <!-- Vite Assets -->
    @vite(['resources/css/app.css', 'resources/js/app.js'])

    @stack('styles')
</head>
<body class="bg-[#faf8ff] text-[#131b2e] font-sans antialiased selection:bg-orange-500 selection:text-white min-h-screen flex flex-col">

    {{-- Top Running Marquee Announcement Bar (Temporarily Hidden)
    <div class="bg-gradient-to-r from-orange-500 via-[#f97316] to-amber-500 text-white py-2 overflow-hidden relative border-b border-orange-600/30 select-none z-50">
        <div class="animate-marquee items-center text-xs font-bold uppercase tracking-wider">
            <!-- Set 1 -->
            <div class="flex items-center shrink-0">
                <span class="inline-flex items-center gap-2 mx-6">
                    <i data-lucide="paw-print" class="w-4 h-4 text-amber-200"></i> Pet Food
                </span>
                <span class="text-white/40">•</span>
                <span class="inline-flex items-center gap-2 mx-6">
                    <i data-lucide="scissors" class="w-4 h-4 text-amber-200"></i> Grooming
                </span>
                <span class="text-white/40">•</span>
                <span class="inline-flex items-center gap-2 mx-6">
                    <i data-lucide="stethoscope" class="w-4 h-4 text-amber-200"></i> Dokter
                </span>
                <span class="text-white/40">•</span>
                <span class="inline-flex items-center gap-2 mx-6">
                    <i data-lucide="hotel" class="w-4 h-4 text-amber-200"></i> Boarding
                </span>
                <span class="text-white/40">•</span>
                <span class="inline-flex items-center gap-2 mx-6">
                    <i data-lucide="sparkles" class="w-4 h-4 text-amber-200"></i> Accessories
                </span>
                <span class="text-white/40">•</span>
                <span class="inline-flex items-center gap-2 mx-6">
                    <i data-lucide="syringe" class="w-4 h-4 text-amber-200"></i> Vaccination
                </span>
                <span class="text-white/40">•</span>
                <span class="inline-flex items-center gap-2 mx-6">
                    <i data-lucide="truck" class="w-4 h-4 text-amber-200"></i> Delivery
                </span>
                <span class="text-white/40">•</span>
            </div>

            <!-- Set 2 (Duplicate for seamless infinite loop) -->
            <div class="flex items-center shrink-0" aria-hidden="true">
                <span class="inline-flex items-center gap-2 mx-6">
                    <i data-lucide="paw-print" class="w-4 h-4 text-amber-200"></i> Pet Food
                </span>
                <span class="text-white/40">•</span>
                <span class="inline-flex items-center gap-2 mx-6">
                    <i data-lucide="scissors" class="w-4 h-4 text-amber-200"></i> Grooming
                </span>
                <span class="text-white/40">•</span>
                <span class="inline-flex items-center gap-2 mx-6">
                    <i data-lucide="stethoscope" class="w-4 h-4 text-amber-200"></i> Dokter
                </span>
                <span class="text-white/40">•</span>
                <span class="inline-flex items-center gap-2 mx-6">
                    <i data-lucide="hotel" class="w-4 h-4 text-amber-200"></i> Boarding
                </span>
                <span class="text-white/40">•</span>
                <span class="inline-flex items-center gap-2 mx-6">
                    <i data-lucide="sparkles" class="w-4 h-4 text-amber-200"></i> Accessories
                </span>
                <span class="text-white/40">•</span>
                <span class="inline-flex items-center gap-2 mx-6">
                    <i data-lucide="syringe" class="w-4 h-4 text-amber-200"></i> Vaccination
                </span>
                <span class="text-white/40">•</span>
                <span class="inline-flex items-center gap-2 mx-6">
                    <i data-lucide="truck" class="w-4 h-4 text-amber-200"></i> Delivery
                </span>
                <span class="text-white/40">•</span>
            </div>
        </div>
    </div>
    --}}

    <!-- Main Navigation Header -->
    <header id="main-header" class="sticky top-0 z-40 bg-white/95 backdrop-blur-md border-b border-stone-200/80 shadow-xs">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex items-center justify-between h-16 sm:h-20">
                
                <!-- Logo & Brand (Official MEOW Pet Shop n Care Logo) -->
                <a href="{{ Route::has('home') ? route('home') : url('/') }}" class="flex items-center group" title="MEOW Pet Shop n Care Purwokerto">
                    <img src="{{ asset('images/logo-transparent.png') }}" 
                         alt="MEOW Pet Shop n Care Purwokerto" 
                         class="h-10 sm:h-14 w-auto object-contain transition-transform duration-300 group-hover:scale-105">
                </a>

                <!-- Desktop Navigation Menu (Beranda, Shop, Layanan, Blog, Tentang, Lokasi & Kontak) -->
                <nav class="hidden lg:flex items-center gap-2 xl:gap-4">
                    @php
                        $isHome = request()->is('/') || request()->routeIs('home');
                        $isAbout = request()->is('about*') || request()->routeIs('about');
                        $isCatalog = request()->is('catalog*', 'shop*', 'product*', 'cart*', 'checkout*')
                            || request()->routeIs('catalog', 'catalog.*', 'shop', 'shop.*', 'product.*', 'cart.*', 'checkout.*', 'orders.payment');
                        $isBooking = request()->is('booking*') || request()->routeIs('booking');
                        $isBlog = request()->is('blog*') || request()->routeIs('blog*');
                        $isLocation = request()->is('location*') || request()->routeIs('location');
                        $isAccountPortal = request()->is('account*') || request()->routeIs('account.*', 'orders.index', 'customer.*', 'profile.*', 'portal.*');
                    @endphp

                    <a href="{{ Route::has('home') ? route('home') : url('/') }}"
                       class="px-3 py-2 text-base transition-colors duration-200 {{ $isHome ? 'text-[#f97316] font-bold' : 'text-stone-700 hover:text-[#f97316] font-medium' }}">
                        Beranda
                    </a>

                    <a href="{{ Route::has('catalog') ? route('catalog') : url('/catalog') }}"
                       class="px-3 py-2 text-base transition-colors duration-200 {{ $isCatalog ? 'text-[#f97316] font-bold' : 'text-stone-700 hover:text-[#f97316] font-medium' }}">
                        Shop
                    </a>

                    <a href="{{ Route::has('booking') ? route('booking') : (Route::has('home') ? route('home') . '#layanan-unggulan' : url('/#layanan-unggulan')) }}"
                       class="px-3 py-2 text-base transition-colors duration-200 {{ $isBooking ? 'text-[#f97316] font-bold' : 'text-stone-700 hover:text-[#f97316] font-medium' }}">
                        Layanan
                    </a>

                    <a href="{{ Route::has('blog') ? route('blog') : url('/blog') }}"
                       class="px-3 py-2 text-base transition-colors duration-200 {{ $isBlog ? 'text-[#f97316] font-bold' : 'text-stone-700 hover:text-[#f97316] font-medium' }}">
                        Blog
                    </a>

                    <a href="{{ Route::has('about') ? route('about') : url('/about') }}"
                       class="px-3 py-2 text-base transition-colors duration-200 {{ $isAbout ? 'text-[#f97316] font-bold' : 'text-stone-700 hover:text-[#f97316] font-medium' }}">
                        Tentang
                    </a>

                    <a href="{{ Route::has('location') ? route('location') : url('/location') }}"
                       class="px-3 py-2 text-base transition-colors duration-200 {{ $isLocation ? 'text-[#f97316] font-bold' : 'text-stone-700 hover:text-[#f97316] font-medium' }}">
                        Lokasi & Kontak
                    </a>
                </nav>

                <!-- Header Action Icons (Pencarian, Akun, Wishlist, Keranjang) & Mobile Menu -->
                <div class="flex items-center gap-1 sm:gap-2">
                    <!-- 1. Pencarian (Search) -->
                    <button type="button" 
                            id="header-search-btn"
                            class="relative p-2 text-stone-700 hover:text-[#f97316] active:scale-95 transition-colors focus:outline-none"
                            title="Pencarian Produk"
                            aria-label="Pencarian">
                        <i data-lucide="search" class="w-5 h-5"></i>
                    </button>

                    <!-- 2. Akun (Account) -->
                    <div class="relative">
                        <button type="button"
                                id="header-account-btn"
                                class="relative p-2 active:scale-90 transition-all duration-200 focus:outline-none cursor-pointer {{ $isAccountPortal ? 'text-orange-500' : 'text-stone-700 hover:text-[#f97316]' }}"
                                title="{{ auth()->check() ? 'Akun: ' . auth()->user()->name : 'Akun Saya' }}"
                                aria-label="Akun Saya"
                                aria-expanded="false">
                            <i data-lucide="user" class="w-5 h-5"></i>
                        </button>

                        <!-- Account Dropdown Menu -->
                        <div id="account-dropdown" 
                             class="hidden fixed left-3 right-3 top-[4.5rem] sm:absolute sm:left-auto sm:right-0 sm:top-full sm:mt-2 sm:w-80 bg-white rounded-3xl shadow-xl border border-stone-200/90 p-4 z-50 transform origin-top sm:origin-top-right">
                            @auth
                                <!-- Header Profil Mini -->
                                <div class="flex items-center gap-3 pb-3 border-b border-stone-100">
                                    <div class="w-11 h-11 rounded-full bg-gradient-to-tr from-[#f97316] to-amber-400 text-white flex items-center justify-center font-black text-base shadow-sm shrink-0 overflow-hidden">
                                        @if(auth()->user()->avatar)
                                            <img src="{{ asset(auth()->user()->avatar) }}" alt="{{ auth()->user()->name }}" class="w-full h-full object-cover">
                                        @else
                                            {{ strtoupper(substr(auth()->user()->name, 0, 1)) }}
                                        @endif
                                    </div>
                                    <div class="overflow-hidden flex-1 min-w-0">
                                        <h4 class="text-sm font-black text-[#131b2e] truncate">{{ auth()->user()->name }}</h4>
                                        <p class="text-xs text-stone-500 font-medium truncate">{{ auth()->user()->username ? '@' . auth()->user()->username : auth()->user()->email }}</p>
                                        @if(auth()->user()->phone)
                                            <p class="text-[11px] text-stone-400 font-medium truncate">{{ auth()->user()->phone }}</p>
                                        @endif
                                    </div>
                                </div>

                                <div class="py-2 space-y-1 text-sm">
                                    @if(auth()->user()->isAdmin())
                                        <a href="{{ route('admin.dashboard') }}" 
                                           class="flex items-center gap-2.5 px-3 py-2 rounded-xl text-amber-950 bg-amber-50 hover:bg-amber-100 font-bold transition-colors">
                                            <i data-lucide="layout-dashboard" class="w-4 h-4 text-amber-600"></i>
                                            <span>Masuk Panel Admin</span>
                                        </a>
                                    @else
                                        <!-- 1. Akun Saya (menuju halaman profil) -->
                                        <a href="{{ route('account.orders', ['tab' => 'profile']) }}" 
                                           class="flex items-center gap-2.5 px-3 py-2 rounded-xl text-stone-700 hover:bg-orange-50 hover:text-[#f97316] transition-colors font-medium">
                                            <i data-lucide="user" class="w-4 h-4 text-stone-400"></i>
                                            <span>Akun Saya</span>
                                        </a>

                                        <!-- 2. Pesanan produk saya -->
                                        <a href="{{ route('account.orders', ['tab' => 'orders']) }}" 
                                           class="flex items-center gap-2.5 px-3 py-2 rounded-xl text-stone-700 hover:bg-orange-50 hover:text-[#f97316] transition-colors font-medium">
                                            <i data-lucide="shopping-bag" class="w-4 h-4 text-stone-400"></i>
                                            <span>Pesanan produk saya</span>
                                        </a>

                                        <!-- 3. Pesanan layanan saya -->
                                        <a href="{{ route('account.orders', ['tab' => 'bookings']) }}" 
                                           class="flex items-center gap-2.5 px-3 py-2 rounded-xl text-stone-700 hover:bg-orange-50 hover:text-[#f97316] transition-colors font-medium">
                                            <i data-lucide="calendar" class="w-4 h-4 text-stone-400"></i>
                                            <span>Pesanan layanan saya</span>
                                        </a>

                                        <!-- 4. Hubungi CS -->
                                        <a href="https://wa.me/{{ config('store.whatsapp_number') }}?text=Halo%20Admin%20MEOW,%20saya%20butuh%20bantuan%20layanan%20pet%20shop"
                                            target="_blank"
                                            class="flex items-center gap-2.5 px-3 py-2 rounded-xl text-stone-700 hover:bg-emerald-50 hover:text-emerald-700 transition-colors font-medium">
                                            <i data-lucide="message-circle" class="w-4 h-4 text-emerald-500"></i>
                                            <span>Hubungi CS</span>
                                        </a>
                                    @endif

                                    <!-- 5. Logout -->
                                    <form action="{{ route('logout') }}" method="POST" class="pt-2 border-t border-stone-100">
                                        @csrf
                                        <button type="submit" 
                                                class="w-full flex items-center gap-2.5 px-3 py-2 rounded-xl text-rose-600 hover:bg-rose-50 font-semibold transition-colors cursor-pointer text-left">
                                            <i data-lucide="log-out" class="w-4 h-4 text-rose-500"></i>
                                            <span>Logout</span>
                                        </button>
                                    </form>
                                </div>
                            @else
                                <div class="flex items-center gap-3 pb-3 border-b border-stone-100">
                                    <div class="w-10 h-10 rounded-full bg-orange-50 flex items-center justify-center text-[#f97316]">
                                        <i data-lucide="user" class="w-5 h-5"></i>
                                    </div>
                                    <div class="overflow-hidden">
                                        <h4 class="text-sm font-bold text-[#131b2e] truncate">Akun Saya</h4>
                                        <p class="text-xs text-stone-500">Silakan masuk ke akun Anda</p>
                                    </div>
                                </div>
                                <div class="py-2 space-y-1 text-sm">
                                    <a href="{{ route('login') }}"
                                       class="flex items-center gap-2.5 px-3 py-2 rounded-xl text-stone-700 hover:bg-orange-50 hover:text-[#f97316] font-medium transition-colors">
                                        <i data-lucide="log-in" class="w-4 h-4 text-[#f97316]"></i>
                                        <span>Masuk ke Akun</span>
                                    </a>
                                    <a href="{{ route('register') }}"
                                       class="flex items-center gap-2.5 px-3 py-2 rounded-xl text-stone-700 hover:bg-orange-50 hover:text-[#f97316] font-medium transition-colors">
                                        <i data-lucide="user-plus" class="w-4 h-4 text-[#f97316]"></i>
                                        <span>Daftar Akun Baru</span>
                                    </a>
                                    <a href="{{ route('account.orders', ['tab' => 'orders']) }}" 
                                       class="flex items-center gap-2.5 px-3 py-2 rounded-xl text-stone-700 hover:bg-stone-50 hover:text-stone-900 transition-colors">
                                        <i data-lucide="shopping-bag" class="w-4 h-4 text-stone-400"></i>
                                        <span>Pesanan produk saya</span>
                                    </a>
                                    <a href="{{ route('account.orders', ['tab' => 'bookings']) }}" 
                                       class="flex items-center gap-2.5 px-3 py-2 rounded-xl text-stone-700 hover:bg-stone-50 hover:text-stone-900 transition-colors">
                                        <i data-lucide="calendar" class="w-4 h-4 text-stone-400"></i>
                                        <span>Pesanan layanan saya</span>
                                    </a>
                                    <a href="https://wa.me/{{ config('store.whatsapp_number') }}?text=Halo%20Admin%20MEOW,%20saya%20butuh%20bantuan%20layanan%20pet%20shop"
                                        target="_blank"
                                        class="flex items-center gap-2.5 px-3 py-2 rounded-xl text-stone-700 hover:bg-emerald-50 hover:text-emerald-700 transition-colors">
                                        <i data-lucide="message-circle" class="w-4 h-4 text-emerald-500"></i>
                                        <span>Hubungi CS</span>
                                    </a>
                                </div>
                            @endauth
                        </div>
                    </div>

                    <!-- 3. Wishlist (Favorit) -->
                    <button type="button" 
                            id="header-wishlist-btn"
                            class="relative p-2 text-stone-700 hover:text-[#f97316] active:scale-90 transition-all duration-200 focus:outline-none cursor-pointer"
                            title="Wishlist / Favorit"
                            aria-label="Wishlist Produk Favorit">
                        <i data-lucide="heart" class="w-5 h-5"></i>
                        <span id="header-wishlist-badge" class="hidden absolute -top-0.5 -right-0.5 w-4 h-4 bg-[#f97316] text-white text-[9px] font-bold rounded-full items-center justify-center shadow-xs">0</span>
                    </button>

                    <!-- 4. Keranjang (Cart) -->
                    <button type="button" 
                            id="header-cart-btn"
                            class="relative p-2 text-stone-700 hover:text-[#f97316] active:scale-90 transition-all duration-200 focus:outline-none cursor-pointer"
                            title="Keranjang Belanja"
                            aria-label="Keranjang Belanja">
                        <i data-lucide="shopping-bag" class="w-5 h-5"></i>
                        @if(($cartCount ?? 0) > 0)
                            <span id="header-cart-badge" class="absolute -top-0.5 -right-0.5 w-4 h-4 bg-[#f97316] text-white text-[9px] font-bold rounded-full flex items-center justify-center shadow-xs">{{ $cartCount }}</span>
                        @endif
                    </button>

                    <!-- Mobile Menu Hamburger Button -->
                    <button id="mobile-menu-btn" type="button" class="lg:hidden p-2 ml-1 text-stone-700 hover:text-[#f97316] focus:outline-none transition-colors" aria-label="Buka Menu">
                        <i id="hamburger-icon" data-lucide="menu" class="w-5 h-5"></i>
                        <i id="close-icon" data-lucide="x" class="w-5 h-5 hidden"></i>
                    </button>
                </div>
            </div>
        </div>

        <!-- Mobile Drawer Navigation -->
        <div id="mobile-menu" class="hidden lg:hidden border-t border-stone-200 bg-white px-4 pt-3 pb-6 space-y-1 shadow-lg">
            <a href="{{ Route::has('home') ? route('home') : url('/') }}"
               class="flex items-center gap-3 px-4 py-2.5 rounded-xl text-base transition-colors {{ $isHome ? 'text-[#f97316] bg-orange-50 font-bold' : 'text-stone-700 hover:bg-stone-50 hover:text-[#f97316] font-semibold' }}">
                <i data-lucide="paw-print" class="w-5 h-5 shrink-0 {{ $isHome ? 'text-[#f97316]' : 'text-stone-400' }}"></i>
                <span>Beranda</span>
            </a>
            <a href="{{ Route::has('catalog') ? route('catalog') : url('/catalog') }}"
               class="flex items-center gap-3 px-4 py-2.5 rounded-xl text-base transition-colors {{ $isCatalog ? 'text-[#f97316] bg-orange-50 font-bold' : 'text-stone-700 hover:bg-stone-50 hover:text-[#f97316] font-semibold' }}">
                <i data-lucide="shopping-bag" class="w-5 h-5 shrink-0 {{ $isCatalog ? 'text-[#f97316]' : 'text-stone-400' }}"></i>
                <span>Shop</span>
            </a>
            <a href="{{ Route::has('booking') ? route('booking') : (Route::has('home') ? route('home') . '#layanan-unggulan' : url('/#layanan-unggulan')) }}"
               class="flex items-center gap-3 px-4 py-2.5 rounded-xl text-base transition-colors {{ $isBooking ? 'text-[#f97316] bg-orange-50 font-bold' : 'text-stone-700 hover:bg-stone-50 hover:text-[#f97316] font-semibold' }}">
                <i data-lucide="scissors" class="w-5 h-5 shrink-0 {{ $isBooking ? 'text-[#f97316]' : 'text-stone-400' }}"></i>
                <span>Layanan</span>
            </a>
            <a href="{{ Route::has('blog') ? route('blog') : url('/blog') }}"
               class="flex items-center gap-3 px-4 py-2.5 rounded-xl text-base transition-colors {{ $isBlog ? 'text-[#f97316] bg-orange-50 font-bold' : 'text-stone-700 hover:bg-stone-50 hover:text-[#f97316] font-semibold' }}">
                <i data-lucide="newspaper" class="w-5 h-5 shrink-0 {{ $isBlog ? 'text-[#f97316]' : 'text-stone-400' }}"></i>
                <span>Blog &amp; Tips</span>
            </a>
            <a href="{{ Route::has('about') ? route('about') : url('/about') }}"
               class="flex items-center gap-3 px-4 py-2.5 rounded-xl text-base transition-colors {{ $isAbout ? 'text-[#f97316] bg-orange-50 font-bold' : 'text-stone-700 hover:bg-stone-50 hover:text-[#f97316] font-semibold' }}">
                <i data-lucide="info" class="w-5 h-5 shrink-0 {{ $isAbout ? 'text-[#f97316]' : 'text-stone-400' }}"></i>
                <span>Tentang</span>
            </a>
            <a href="{{ Route::has('location') ? route('location') : url('/location') }}"
               class="flex items-center gap-3 px-4 py-2.5 rounded-xl text-base transition-colors {{ $isLocation ? 'text-[#f97316] bg-orange-50 font-bold' : 'text-stone-700 hover:bg-stone-50 hover:text-[#f97316] font-semibold' }}">
                <i data-lucide="map-pin" class="w-5 h-5 shrink-0 {{ $isLocation ? 'text-[#f97316]' : 'text-stone-400' }}"></i>
                <span>Lokasi &amp; Kontak</span>
            </a>
            <div class="pt-3 mt-1 border-t border-stone-100 space-y-2">
                <a href="{{ Route::has('catalog') ? route('catalog') : url('/catalog') }}"
                   class="w-full inline-flex items-center justify-center gap-2 px-5 py-3 rounded-full bg-[#f97316] hover:bg-[#ea580c] text-white font-bold text-sm shadow-md transition-colors">
                    <i data-lucide="truck" class="w-4 h-4"></i>
                    <span>Order &amp; Delivery Sekarang</span>
                </a>
            </div>
        </div>
    </header>

    <!-- Main Content Area -->
    <main class="flex-grow">
        @yield('content')
    </main>

    @unless($isAccountPortal)
    <!-- Floating WhatsApp Quick Action Button -->
    <a href="https://wa.me/{{ config('store.whatsapp_number') }}?text=Halo%20MEOW%20Pet%20Shop%20n%20Care%20Purwokerto,%20saya%20ingin%20konsultasi%20atau%20pesan%20layanan" 
       target="_blank" 
       class="fixed bottom-4 right-4 sm:bottom-6 sm:right-6 z-40 bg-emerald-500 hover:bg-emerald-600 text-white p-3 sm:p-3.5 rounded-full shadow-lg shadow-emerald-500/30 hover:scale-110 active:scale-95 transition-all duration-300 flex items-center justify-center group"
       title="Chat Customer Service via WhatsApp">
        <i data-lucide="message-circle" class="w-5 h-5 sm:w-6 sm:h-6"></i>
        <span class="max-w-0 overflow-hidden whitespace-nowrap group-hover:max-w-xs transition-all duration-300 ease-in-out font-bold text-xs pl-0 group-hover:pl-2">
            Chat WhatsApp
        </span>
    </a>
    @endunless

    <!-- Footer -->
    <footer class="bg-[#131b2e] text-stone-300 pt-10 sm:pt-16 pb-10 sm:pb-12 border-t border-stone-800">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">

            <!-- Mobile Footer (< lg): Logo -> Ikon Sosial Media (tanpa label) -> Accordion -->
            <div class="lg:hidden space-y-6">
                <div class="flex flex-col items-center gap-5">
                    <a href="{{ Route::has('home') ? route('home') : url('/') }}" aria-label="{{ config('store.name') }}">
                        <img src="{{ asset('images/logo-dark.png') }}"
                             alt="{{ config('store.name') }}"
                             class="h-16 w-auto object-contain">
                    </a>

                    <div class="flex items-center justify-center gap-3 flex-wrap">
                        <a href="https://facebook.com" target="_blank" rel="noopener noreferrer"
                           class="w-10 h-10 rounded-full bg-white border border-stone-200 text-stone-800 flex items-center justify-center hover:bg-[#1877F2] hover:border-[#1877F2] hover:text-white shadow-sm transition-all"
                           title="Facebook MEOW Pet Shop" aria-label="Facebook">
                            <svg class="w-4 h-4 fill-current" viewBox="0 0 24 24">
                                <path d="M24 12.073c0-6.627-5.373-12-12-12s-12 5.373-12 12c0 5.99 4.388 10.954 10.125 11.854v-8.385H7.078v-3.47h3.047V9.43c0-3.007 1.792-4.669 4.533-4.669 1.312 0 2.686.235 2.686.235v2.953H15.83c-1.491 0-1.956.925-1.956 1.874v2.25h3.328l-.532 3.47h-2.796v8.385C19.612 23.027 24 18.062 24 12.073z"/>
                            </svg>
                        </a>
                        <a href="https://instagram.com/meowpetshop.pwt" target="_blank" rel="noopener noreferrer"
                           class="w-10 h-10 rounded-full bg-white border border-stone-200 text-stone-800 flex items-center justify-center hover:bg-gradient-to-tr hover:from-[#f09433] hover:via-[#dc2743] hover:to-[#bc1888] hover:border-transparent hover:text-white shadow-sm transition-all"
                           title="Instagram @meowpetshop.pwt" aria-label="Instagram">
                            <svg class="w-4 h-4 fill-current" viewBox="0 0 24 24">
                                <path d="M12 2.163c3.204 0 3.584.012 4.85.07 3.252.148 4.771 1.691 4.919 4.919.058 1.265.069 1.645.069 4.849 0 3.205-.012 3.584-.069 4.849-.149 3.225-1.664 4.771-4.919 4.919-1.266.058-1.644.07-4.85.07-3.204 0-3.584-.012-4.849-.07-3.26-.149-4.771-1.699-4.919-4.92-.058-1.265-.07-1.644-.07-4.849 0-3.204.013-3.583.07-4.849.149-3.227 1.664-4.771 4.919-4.919 1.266-.057 1.645-.069 4.849-.069zm0-2.163c-3.259 0-3.667.014-4.947.072-4.358.2-6.78 2.618-6.98 6.98-.059 1.281-.073 1.689-.073 4.948 0 3.259.014 3.668.072 4.948.2 4.358 2.618 6.78 6.98 6.98 1.281.058 1.689.072 4.948.072 3.259 0 3.668-.014 4.948-.072 4.354-.2 6.782-2.618 6.979-6.98.059-1.28.073-1.689.073-4.948 0-3.259-.014-3.667-.072-4.947-.196-4.354-2.617-6.78-6.979-6.98-1.281-.059-1.69-.073-4.949-.073zm0 5.838c-3.403 0-6.162 2.759-6.162 6.162s2.759 6.163 6.162 6.163 6.162-2.759 6.162-6.163c0-3.403-2.759-6.162-6.162-6.162zm0 10.162c-2.209 0-4-1.79-4-4 0-2.209 1.791-4 4-4s4 1.791 4 4c0 2.21-1.791 4-4 4zm6.406-11.845c-.796 0-1.441.645-1.441 1.44s.645 1.44 1.441 1.44c.795 0 1.439-.645 1.439-1.44s-.644-1.44-1.439-1.44z"/>
                            </svg>
                        </a>
                        <a href="https://wa.me/{{ config('store.whatsapp_number') }}" target="_blank" rel="noopener noreferrer"
                           class="w-10 h-10 rounded-full bg-white border border-stone-200 text-stone-800 flex items-center justify-center hover:bg-[#25D366] hover:border-[#25D366] hover:text-white shadow-sm transition-all"
                           title="WhatsApp MEOW Pet Shop" aria-label="WhatsApp">
                            <svg class="w-4 h-4 fill-current" viewBox="0 0 24 24">
                                <path d="M.057 24l1.687-6.163c-1.041-1.804-1.588-3.849-1.587-5.946.003-6.556 5.338-11.891 11.893-11.891 3.181.001 6.167 1.24 8.413 3.488 2.245 2.248 3.481 5.236 3.48 8.414-.003 6.557-5.338 11.892-11.893 11.892-1.99-.001-3.951-.5-5.688-1.448l-6.305 1.654zm6.597-3.807c1.676.995 3.276 1.591 5.392 1.592 5.448 0 9.886-4.434 9.889-9.885.002-5.462-4.415-9.89-9.881-9.892-5.452 0-9.887 4.434-9.889 9.884-.001 2.225.651 3.891 1.746 5.634l-.999 3.648 3.742-.981zm11.387-5.464c-.074-.124-.272-.198-.57-.347-.297-.149-1.758-.868-2.031-.967-.272-.099-.47-.149-.669.149-.198.297-.768.967-.941 1.165-.173.198-.347.223-.644.074-.297-.149-1.255-.462-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.297-.347.446-.521.151-.172.2-.296.3-.495.099-.198.05-.372-.025-.521-.075-.148-.669-1.611-.916-2.206-.242-.579-.487-.501-.669-.51l-.57-.01c-.198 0-.52.074-.792.372s-1.04 1.016-1.04 2.479 1.065 2.876 1.213 3.074c.149.198 2.095 3.2 5.076 4.487.709.306 1.263.489 1.694.626.712.226 1.36.194 1.872.118.571-.085 1.758-.719 2.006-1.413.248-.695.248-1.29.173-1.414z"/>
                            </svg>
                        </a>
                        <a href="https://youtube.com/@meowpetshop" target="_blank" rel="noopener noreferrer"
                           class="w-10 h-10 rounded-full bg-white border border-stone-200 text-stone-800 flex items-center justify-center hover:bg-[#FF0000] hover:border-[#FF0000] hover:text-white shadow-sm transition-all"
                           title="YouTube MEOW Pet Shop" aria-label="YouTube">
                            <svg class="w-4 h-4 fill-current" viewBox="0 0 24 24">
                                <path d="M23.498 6.186a3.016 3.016 0 0 0-2.122-2.136C19.505 3.545 12 3.545 12 3.545s-7.505 0-9.377.505A3.017 3.017 0 0 0 .502 6.186C0 8.07 0 12 0 12s0 3.93.502 5.814a3.016 3.016 0 0 0 2.122 2.136c1.871.505 9.376.505 9.376.505s7.505 0 9.377-.505a3.015 3.015 0 0 0 2.122-2.136C24 15.93 24 12 24 12s0-3.93-.502-5.814zM9.545 15.568V8.432L15.818 12l-6.273 3.568z"/>
                            </svg>
                        </a>
                        <a href="https://tiktok.com/@meowpetshop" target="_blank" rel="noopener noreferrer"
                           class="w-10 h-10 rounded-full bg-white border border-stone-200 text-stone-800 flex items-center justify-center hover:bg-black hover:border-black hover:text-white shadow-sm transition-all"
                           title="TikTok @meowpetshop" aria-label="TikTok">
                            <svg class="w-4 h-4 fill-current" viewBox="0 0 24 24">
                                <path d="M12.525.02c1.31-.02 2.61-.01 3.91-.02.08 1.53.63 3.09 1.75 4.17 1.12 1.11 2.7 1.62 4.24 1.79v4.03c-1.44-.05-2.89-.35-4.2-.97-.57-.26-1.1-.59-1.62-.93-.01 2.92.01 5.84-.02 8.75-.08 1.4-.54 2.79-1.35 3.94-1.31 1.92-3.58 3.17-5.91 3.21-1.43.08-2.86-.31-4.08-1.03-2.02-1.19-3.44-3.37-3.65-5.71-.02-.5-.03-1-.01-1.49.18-1.9 1.12-3.72 2.58-4.96 1.66-1.44 3.98-2.13 6.15-1.72.02 1.48-.04 2.96-.04 4.44-.99-.32-2.15-.23-3.02.37-.63.41-1.11 1.04-1.36 1.75-.21.51-.24 1.07-.14 1.61.24 1.64 1.82 3.02 3.5 2.87 1.12-.01 2.19-.66 2.77-1.61.19-.33.4-.67.41-1.06.1-1.79.06-3.57.07-5.36.01-4.03-.01-8.05.02-12.07z"/>
                            </svg>
                        </a>
                    </div>
                </div>

                <!-- Accordion Sections -->
                <div class="border-y border-stone-800 divide-y divide-stone-800">
                    <details class="footer-accordion group">
                        <summary class="flex items-center justify-between py-4 cursor-pointer list-none [&::-webkit-details-marker]:hidden text-sm font-bold tracking-wider uppercase text-[#f97316]">
                            <span>Kontak Kami</span>
                            <i data-lucide="chevron-down" class="w-4 h-4 text-stone-400 transition-transform duration-200 group-open:rotate-180"></i>
                        </summary>
                        <div class="pb-4 space-y-3 text-xs text-stone-400">
                            <a href="{{ Route::has('location') ? route('location') : url('/location') }}" class="flex items-start gap-2.5 hover:text-white transition-colors">
                                <i data-lucide="map-pin" class="w-4 h-4 text-[#f97316] shrink-0 mt-0.5"></i>
                                <span class="leading-relaxed">{{ config('store.address') }}</span>
                            </a>
                            <a href="https://wa.me/{{ config('store.whatsapp_number') }}" target="_blank" rel="noopener noreferrer" class="flex items-center gap-2.5 hover:text-white transition-colors">
                                <i data-lucide="phone" class="w-4 h-4 text-emerald-400 shrink-0"></i>
                                <span>{{ config('store.phone_display') }}</span>
                            </a>
                            <a href="mailto:{{ config('store.email') }}" class="flex items-center gap-2.5 hover:text-white transition-colors">
                                <i data-lucide="mail" class="w-4 h-4 text-sky-400 shrink-0"></i>
                                <span class="break-all">{{ config('store.email') }}</span>
                            </a>
                        </div>
                    </details>

                    <details class="footer-accordion group">
                        <summary class="flex items-center justify-between py-4 cursor-pointer list-none [&::-webkit-details-marker]:hidden text-sm font-bold tracking-wider uppercase text-[#f97316]">
                            <span>Menu</span>
                            <i data-lucide="chevron-down" class="w-4 h-4 text-stone-400 transition-transform duration-200 group-open:rotate-180"></i>
                        </summary>
                        <ul class="pb-4 space-y-2.5 text-xs text-stone-400">
                            <li><a href="{{ Route::has('home') ? route('home') : url('/') }}" class="hover:text-white transition-colors flex items-center gap-1.5"><span class="text-[#f97316]">›</span> Beranda</a></li>
                            <li><a href="{{ Route::has('about') ? route('about') : url('/about') }}" class="hover:text-white transition-colors flex items-center gap-1.5"><span class="text-[#f97316]">›</span> Tentang</a></li>
                            <li><a href="{{ Route::has('catalog') ? route('catalog') : url('/catalog') }}" class="hover:text-white transition-colors flex items-center gap-1.5"><span class="text-[#f97316]">›</span> Shop</a></li>
                            <li><a href="{{ Route::has('booking') ? route('booking') : url('/booking') }}" class="hover:text-white transition-colors flex items-center gap-1.5"><span class="text-[#f97316]">›</span> Layanan</a></li>
                            <li><a href="{{ Route::has('blog') ? route('blog') : url('/blog') }}" class="hover:text-white transition-colors flex items-center gap-1.5"><span class="text-[#f97316]">›</span> Blog</a></li>
                            <li><a href="{{ Route::has('location') ? route('location') : url('/location') }}" class="hover:text-white transition-colors flex items-center gap-1.5"><span class="text-[#f97316]">›</span> Lokasi & Kontak</a></li>
                        </ul>
                    </details>

                    <details class="footer-accordion group">
                        <summary class="flex items-center justify-between py-4 cursor-pointer list-none [&::-webkit-details-marker]:hidden text-sm font-bold tracking-wider uppercase text-[#f97316]">
                            <span>Jam Operasional</span>
                            <i data-lucide="chevron-down" class="w-4 h-4 text-stone-400 transition-transform duration-200 group-open:rotate-180"></i>
                        </summary>
                        <div class="pb-4 space-y-3 text-xs text-stone-400">
                            <div>
                                <span class="font-bold text-white block">Toko & Klinik</span>
                                <span>{{ config('store.open_hours') }}</span>
                            </div>
                            <div>
                                <span class="font-bold text-white block">Jadwal Delivery</span>
                                <span>{{ config('store.open_hours_time') }}</span>
                            </div>
                            <div>
                                <span class="font-bold text-white block">Area Pelayanan</span>
                                <span>Purwokerto & Sekitarnya</span>
                            </div>
                        </div>
                    </details>

                    <details class="footer-accordion group">
                        <summary class="flex items-center justify-between py-4 cursor-pointer list-none [&::-webkit-details-marker]:hidden text-sm font-bold tracking-wider uppercase text-[#f97316]">
                            <span>Bantuan</span>
                            <i data-lucide="chevron-down" class="w-4 h-4 text-stone-400 transition-transform duration-200 group-open:rotate-180"></i>
                        </summary>
                        <ul class="pb-4 space-y-2.5 text-xs text-stone-400">
                            <li><a href="#" class="hover:text-white transition-colors flex items-center gap-1.5"><span class="text-[#f97316]">›</span> FAQ’s</a></li>
                            <li><a href="#" class="hover:text-white transition-colors flex items-center gap-1.5"><span class="text-[#f97316]">›</span> Pengiriman</a></li>
                            <li><a href="#" class="hover:text-white transition-colors flex items-center gap-1.5"><span class="text-[#f97316]">›</span> Syarat & Ketentuan</a></li>
                            <li><a href="#" class="hover:text-white transition-colors flex items-center gap-1.5"><span class="text-[#f97316]">›</span> Kebijakan Privasi</a></li>
                            <li><a href="#" class="hover:text-white transition-colors flex items-center gap-1.5"><span class="text-[#f97316]">›</span> Retur & Refund</a></li>
                        </ul>
                    </details>
                </div>
            </div>

            <!-- Desktop Footer (lg+): 4 Kolom Terbuka -->
            <div class="hidden lg:flex lg:flex-row lg:justify-between items-start gap-8">
                
                <!-- Col 1: Kontak Kami -->
                <div class="min-w-0 space-y-4 lg:max-w-xs">
                    <h3 class="text-sm font-bold tracking-wider uppercase text-[#f97316]">Kontak Kami</h3>
                    <div class="space-y-3 text-xs sm:text-sm text-stone-400">
                        <a href="{{ Route::has('location') ? route('location') : url('/location') }}" class="flex items-start gap-2 hover:text-white transition-colors group">
                            <i data-lucide="map-pin" class="w-4 h-4 text-[#f97316] shrink-0 mt-0.5"></i>
                            <span class="leading-relaxed break-words">{{ config('store.address') }}</span>
                        </a>
                        <a href="https://wa.me/{{ config('store.whatsapp_number') }}" target="_blank" rel="noopener noreferrer" class="flex items-center gap-2 hover:text-white transition-colors group">
                            <i data-lucide="phone" class="w-4 h-4 text-emerald-400 shrink-0"></i>
                            <span class="break-words">{{ config('store.phone_display') }}</span>
                        </a>
                        <a href="mailto:{{ config('store.email') }}" class="flex items-start gap-2 hover:text-white transition-colors group">
                            <i data-lucide="mail" class="w-4 h-4 text-sky-400 shrink-0 mt-0.5"></i>
                            <span class="break-all">{{ config('store.email') }}</span>
                        </a>
                    </div>

                    <!-- Social Media Circular Buttons (Hover Brand Colors) -->
                    <div class="pt-2">
                        <span class="text-[11px] font-bold uppercase tracking-wider text-stone-400 block mb-2.5">Sosial Media</span>
                        <div class="flex items-center gap-2 sm:gap-2.5 flex-wrap">
                            <!-- Facebook -->
                            <a href="https://facebook.com" target="_blank" rel="noopener noreferrer" 
                               class="w-8 h-8 sm:w-10 sm:h-10 rounded-full bg-white border border-stone-200 text-stone-800 flex items-center justify-center hover:bg-[#1877F2] hover:border-[#1877F2] hover:text-white hover:scale-110 hover:-translate-y-0.5 shadow-sm hover:shadow-lg hover:shadow-blue-500/25 transition-all duration-300"
                               title="Facebook MEOW Pet Shop" aria-label="Facebook">
                                <svg class="w-3.5 h-3.5 sm:w-4 sm:h-4 fill-current" viewBox="0 0 24 24">
                                    <path d="M24 12.073c0-6.627-5.373-12-12-12s-12 5.373-12 12c0 5.99 4.388 10.954 10.125 11.854v-8.385H7.078v-3.47h3.047V9.43c0-3.007 1.792-4.669 4.533-4.669 1.312 0 2.686.235 2.686.235v2.953H15.83c-1.491 0-1.956.925-1.956 1.874v2.25h3.328l-.532 3.47h-2.796v8.385C19.612 23.027 24 18.062 24 12.073z"/>
                                </svg>
                            </a>

                            <!-- Instagram (with Gradient on Hover) -->
                            <a href="https://instagram.com/meowpetshop.pwt" target="_blank" rel="noopener noreferrer" 
                               class="w-8 h-8 sm:w-10 sm:h-10 rounded-full bg-white border border-stone-200 text-stone-800 flex items-center justify-center hover:bg-gradient-to-tr hover:from-[#f09433] hover:via-[#dc2743] hover:to-[#bc1888] hover:border-transparent hover:text-white hover:scale-110 hover:-translate-y-0.5 shadow-sm hover:shadow-lg hover:shadow-pink-500/25 transition-all duration-300"
                               title="Instagram @meowpetshop.pwt" aria-label="Instagram">
                                <svg class="w-3.5 h-3.5 sm:w-4 sm:h-4 fill-current" viewBox="0 0 24 24">
                                    <path d="M12 2.163c3.204 0 3.584.012 4.85.07 3.252.148 4.771 1.691 4.919 4.919.058 1.265.069 1.645.069 4.849 0 3.205-.012 3.584-.069 4.849-.149 3.225-1.664 4.771-4.919 4.919-1.266.058-1.644.07-4.85.07-3.204 0-3.584-.012-4.849-.07-3.26-.149-4.771-1.699-4.919-4.92-.058-1.265-.07-1.644-.07-4.849 0-3.204.013-3.583.07-4.849.149-3.227 1.664-4.771 4.919-4.919 1.266-.057 1.645-.069 4.849-.069zm0-2.163c-3.259 0-3.667.014-4.947.072-4.358.2-6.78 2.618-6.98 6.98-.059 1.281-.073 1.689-.073 4.948 0 3.259.014 3.668.072 4.948.2 4.358 2.618 6.78 6.98 6.98 1.281.058 1.689.072 4.948.072 3.259 0 3.668-.014 4.948-.072 4.354-.2 6.782-2.618 6.979-6.98.059-1.28.073-1.689.073-4.948 0-3.259-.014-3.667-.072-4.947-.196-4.354-2.617-6.78-6.979-6.98-1.281-.059-1.69-.073-4.949-.073zm0 5.838c-3.403 0-6.162 2.759-6.162 6.162s2.759 6.163 6.162 6.163 6.162-2.759 6.162-6.163c0-3.403-2.759-6.162-6.162-6.162zm0 10.162c-2.209 0-4-1.79-4-4 0-2.209 1.791-4 4-4s4 1.791 4 4c0 2.21-1.791 4-4 4zm6.406-11.845c-.796 0-1.441.645-1.441 1.44s.645 1.44 1.441 1.44c.795 0 1.439-.645 1.439-1.44s-.644-1.44-1.439-1.44z"/>
                                </svg>
                            </a>

                            <!-- WhatsApp -->
                            <a href="https://wa.me/{{ config('store.whatsapp_number') }}" target="_blank" rel="noopener noreferrer" 
                               class="w-8 h-8 sm:w-10 sm:h-10 rounded-full bg-white border border-stone-200 text-stone-800 flex items-center justify-center hover:bg-[#25D366] hover:border-[#25D366] hover:text-white hover:scale-110 hover:-translate-y-0.5 shadow-sm hover:shadow-lg hover:shadow-emerald-500/25 transition-all duration-300"
                               title="WhatsApp MEOW Pet Shop" aria-label="WhatsApp">
                                <svg class="w-3.5 h-3.5 sm:w-4 sm:h-4 fill-current" viewBox="0 0 24 24">
                                    <path d="M.057 24l1.687-6.163c-1.041-1.804-1.588-3.849-1.587-5.946.003-6.556 5.338-11.891 11.893-11.891 3.181.001 6.167 1.24 8.413 3.488 2.245 2.248 3.481 5.236 3.48 8.414-.003 6.557-5.338 11.892-11.893 11.892-1.99-.001-3.951-.5-5.688-1.448l-6.305 1.654zm6.597-3.807c1.676.995 3.276 1.591 5.392 1.592 5.448 0 9.886-4.434 9.889-9.885.002-5.462-4.415-9.89-9.881-9.892-5.452 0-9.887 4.434-9.889 9.884-.001 2.225.651 3.891 1.746 5.634l-.999 3.648 3.742-.981zm11.387-5.464c-.074-.124-.272-.198-.57-.347-.297-.149-1.758-.868-2.031-.967-.272-.099-.47-.149-.669.149-.198.297-.768.967-.941 1.165-.173.198-.347.223-.644.074-.297-.149-1.255-.462-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.297-.347.446-.521.151-.172.2-.296.3-.495.099-.198.05-.372-.025-.521-.075-.148-.669-1.611-.916-2.206-.242-.579-.487-.501-.669-.51l-.57-.01c-.198 0-.52.074-.792.372s-1.04 1.016-1.04 2.479 1.065 2.876 1.213 3.074c.149.198 2.095 3.2 5.076 4.487.709.306 1.263.489 1.694.626.712.226 1.36.194 1.872.118.571-.085 1.758-.719 2.006-1.413.248-.695.248-1.29.173-1.414z"/>
                                </svg>
                            </a>

                            <!-- YouTube -->
                            <a href="https://youtube.com/@meowpetshop" target="_blank" rel="noopener noreferrer" 
                               class="w-8 h-8 sm:w-10 sm:h-10 rounded-full bg-white border border-stone-200 text-stone-800 flex items-center justify-center hover:bg-[#FF0000] hover:border-[#FF0000] hover:text-white hover:scale-110 hover:-translate-y-0.5 shadow-sm hover:shadow-lg hover:shadow-red-500/25 transition-all duration-300"
                               title="YouTube MEOW Pet Shop" aria-label="YouTube">
                                <svg class="w-3.5 h-3.5 sm:w-4 sm:h-4 fill-current" viewBox="0 0 24 24">
                                    <path d="M23.498 6.186a3.016 3.016 0 0 0-2.122-2.136C19.505 3.545 12 3.545 12 3.545s-7.505 0-9.377.505A3.017 3.017 0 0 0 .502 6.186C0 8.07 0 12 0 12s0 3.93.502 5.814a3.016 3.016 0 0 0 2.122 2.136c1.871.505 9.376.505 9.376.505s7.505 0 9.377-.505a3.015 3.015 0 0 0 2.122-2.136C24 15.93 24 12 24 12s0-3.93-.502-5.814zM9.545 15.568V8.432L15.818 12l-6.273 3.568z"/>
                                </svg>
                            </a>

                            <!-- TikTok -->
                            <a href="https://tiktok.com/@meowpetshop" target="_blank" rel="noopener noreferrer" 
                               class="w-8 h-8 sm:w-10 sm:h-10 rounded-full bg-white border border-stone-200 text-stone-800 flex items-center justify-center hover:bg-black hover:border-black hover:text-white hover:scale-110 hover:-translate-y-0.5 shadow-sm hover:shadow-lg hover:shadow-stone-900/40 transition-all duration-300"
                               title="TikTok @meowpetshop" aria-label="TikTok">
                                <svg class="w-3.5 h-3.5 sm:w-4 sm:h-4 fill-current" viewBox="0 0 24 24">
                                    <path d="M12.525.02c1.31-.02 2.61-.01 3.91-.02.08 1.53.63 3.09 1.75 4.17 1.12 1.11 2.7 1.62 4.24 1.79v4.03c-1.44-.05-2.89-.35-4.2-.97-.57-.26-1.1-.59-1.62-.93-.01 2.92.01 5.84-.02 8.75-.08 1.4-.54 2.79-1.35 3.94-1.31 1.92-3.58 3.17-5.91 3.21-1.43.08-2.86-.31-4.08-1.03-2.02-1.19-3.44-3.37-3.65-5.71-.02-.5-.03-1-.01-1.49.18-1.9 1.12-3.72 2.58-4.96 1.66-1.44 3.98-2.13 6.15-1.72.02 1.48-.04 2.96-.04 4.44-.99-.32-2.15-.23-3.02.37-.63.41-1.11 1.04-1.36 1.75-.21.51-.24 1.07-.14 1.61.24 1.64 1.82 3.02 3.5 2.87 1.12-.01 2.19-.66 2.77-1.61.19-.33.4-.67.41-1.06.1-1.79.06-3.57.07-5.36.01-4.03-.01-8.05.02-12.07z"/>
                                </svg>
                            </a>
                        </div>
                    </div>
                </div>

                <!-- Col 2: Menu -->
                <div class="min-w-0 space-y-4">
                    <h3 class="text-sm font-bold tracking-wider uppercase text-[#f97316]">Menu</h3>
                    <ul class="space-y-2.5 text-xs sm:text-sm text-stone-400">
                        <li>
                            <a href="{{ Route::has('home') ? route('home') : url('/') }}" class="hover:text-white transition-colors flex items-center gap-1.5">
                                <span class="text-[#f97316]">›</span> Beranda
                            </a>
                        </li>
                        <li>
                            <a href="{{ Route::has('about') ? route('about') : url('/about') }}" class="hover:text-white transition-colors flex items-center gap-1.5">
                                <span class="text-[#f97316]">›</span> Tentang
                            </a>
                        </li>
                        <li>
                            <a href="{{ Route::has('catalog') ? route('catalog') : url('/catalog') }}" class="hover:text-white transition-colors flex items-center gap-1.5">
                                <span class="text-[#f97316]">›</span> Shop
                            </a>
                        </li>
                        <li>
                            <a href="{{ Route::has('booking') ? route('booking') : url('/booking') }}" class="hover:text-white transition-colors flex items-center gap-1.5">
                                <span class="text-[#f97316]">›</span> Layanan
                            </a>
                        </li>
                        <li>
                            <a href="{{ Route::has('blog') ? route('blog') : url('/blog') }}" class="hover:text-white transition-colors flex items-center gap-1.5">
                                <span class="text-[#f97316]">›</span> Blog
                            </a>
                        </li>
                        <li>
                            <a href="{{ Route::has('location') ? route('location') : url('/location') }}" class="hover:text-white transition-colors flex items-center gap-1.5">
                                <span class="text-[#f97316]">›</span> Lokasi & Kontak
                            </a>
                        </li>
                    </ul>
                </div>

                <!-- Col 3: Jam Operasional -->
                <div class="min-w-0 space-y-4">
                    <h3 class="text-sm font-bold tracking-wider uppercase text-[#f97316]">Jam Operasional</h3>
                    <div class="space-y-3.5 text-xs sm:text-sm text-stone-400">
                        <div>
                            <span class="font-bold text-white block">Toko & Klinik</span>
                            <span class="text-xs">{{ config('store.open_hours') }}</span>
                        </div>
                        <div>
                            <span class="font-bold text-white block">Jadwal Delivery</span>
                            <span class="text-xs">{{ config('store.open_hours_time') }}</span>
                        </div>
                        <div>
                            <span class="font-bold text-white block">Area Pelayanan</span>
                            <span class="text-xs">Purwokerto & Sekitarnya</span>
                        </div>
                    </div>
                </div>

                <!-- Col 4: Bantuan -->
                <div class="min-w-0 space-y-4">
                    <h3 class="text-sm font-bold tracking-wider uppercase text-[#f97316]">Bantuan</h3>
                    <ul class="space-y-2.5 text-xs sm:text-sm text-stone-400">
                        <li>
                            <a href="#" class="hover:text-white transition-colors flex items-center gap-1.5">
                                <span class="text-[#f97316]">›</span> FAQ’s
                            </a>
                        </li>
                        <li>
                            <a href="#" class="hover:text-white transition-colors flex items-center gap-1.5">
                                <span class="text-[#f97316]">›</span> Pengiriman
                            </a>
                        </li>
                        <li>
                            <a href="#" class="hover:text-white transition-colors flex items-center gap-1.5">
                                <span class="text-[#f97316]">›</span> Syarat & Ketentuan
                            </a>
                        </li>
                        <li>
                            <a href="#" class="hover:text-white transition-colors flex items-center gap-1.5">
                                <span class="text-[#f97316]">›</span> Kebijakan Privasi
                            </a>
                        </li>
                        <li>
                            <a href="#" class="hover:text-white transition-colors flex items-center gap-1.5">
                                <span class="text-[#f97316]">›</span> Retur & Refund
                            </a>
                        </li>
                    </ul>
                </div>

            </div>

            <!-- Bottom Bar -->
            <div class="mt-8 lg:mt-12 pt-2 lg:pt-8 pb-20 md:pb-0 md:pr-20 lg:border-t lg:border-stone-800 flex flex-col sm:flex-row items-center justify-between gap-2 sm:gap-4 text-[11px] sm:text-xs text-stone-500 text-center sm:text-left">
                <p>Copyright &copy; 2026 by {{ config('store.name') }}. All Rights Reserved.</p>
                <p class="text-stone-400">
                    Purwokerto • Banyumas • Jawa Tengah • Indonesia
                </p>
            </div>
        </div>
    </footer>

    <!-- Search Modal with Pop Animation from Search Icon -->
    <div id="search-modal" class="fixed inset-0 z-50 hidden" aria-hidden="true" role="dialog" aria-modal="true">
        <!-- Backdrop -->
        <div id="search-backdrop" class="fixed inset-0 bg-stone-900/60 backdrop-blur-xs transition-opacity duration-300"></div>
        
        <!-- Modal Card Wrapper -->
        <div class="fixed inset-0 z-10 overflow-y-auto p-3 sm:p-5 flex items-center justify-center min-h-screen">
            <div id="search-modal-card" 
                 class="relative bg-white w-full max-w-4xl rounded-2xl sm:rounded-3xl shadow-2xl border border-stone-200/90 p-4 sm:p-6 my-auto transition-all max-h-[92vh] flex flex-col">
                
                <!-- Close Button -->
                <button type="button" 
                        id="close-search-btn" 
                        class="absolute right-3.5 sm:right-5 top-3.5 sm:top-5 w-8 h-8 sm:w-9 sm:h-9 rounded-full bg-stone-100 hover:bg-stone-200 text-stone-500 hover:text-stone-900 flex items-center justify-center transition-all z-20 cursor-pointer" 
                        aria-label="Tutup pencarian">
                    <i data-lucide="x" class="w-4 h-4 sm:w-5 sm:h-5"></i>
                </button>

                <!-- Center Title matching user mockup -->
                <div class="text-center pt-1 mb-3 sm:mb-4">
                    <h2 class="text-xl sm:text-2xl md:text-3xl font-extrabold text-[#131b2e] tracking-tight">
                        Apa yang Anda cari?
                    </h2>
                </div>

                <!-- Search Pill Input Bar matching user mockup -->
                <div class="max-w-2xl mx-auto w-full mb-2 sm:mb-3">
                    <div class="relative flex items-center">
                        <input type="text" 
                               id="global-search-input" 
                               placeholder="Cari produk (contoh: royal, cat food, obat, box)..." 
                               class="w-full pl-5 pr-12 py-2.5 sm:py-3 rounded-full border-2 border-stone-300 bg-white text-stone-800 text-sm sm:text-base focus:outline-none focus:border-[#f97316] focus:ring-4 focus:ring-orange-100 transition-all shadow-xs placeholder:text-stone-400"
                               autocomplete="off">
                        
                        <!-- Clear Search Button -->
                        <button type="button" 
                                id="search-clear-btn" 
                                class="hidden absolute right-11 top-1/2 -translate-y-1/2 p-1.5 rounded-full text-stone-400 hover:text-stone-700 hover:bg-stone-100 transition-all cursor-pointer"
                                title="Hapus teks">
                            <i data-lucide="x" class="w-3.5 h-3.5"></i>
                        </button>

                        <!-- Search Icon Inside Right -->
                        <div class="absolute right-3.5 top-1/2 -translate-y-1/2 w-7 h-7 rounded-full flex items-center justify-center text-stone-600 pointer-events-none">
                            <i data-lucide="search" class="w-4 h-4 sm:w-5 sm:h-5"></i>
                        </div>
                    </div>

                    <!-- Quick Suggestions ("Paling banyak dicari:") matching mockup -->
                    <div class="flex flex-wrap items-center justify-center gap-1.5 sm:gap-2 mt-2.5 text-xs">
                        <span class="font-bold text-stone-800 mr-1 text-[11px] sm:text-xs">Paling banyak dicari:</span>
                        <button type="button" class="quick-search-tag px-3 sm:px-4 py-1 rounded-full border border-stone-200/90 bg-stone-50 hover:bg-orange-50 hover:border-orange-300 hover:text-[#f97316] text-stone-700 text-[11px] sm:text-xs font-semibold transition-all cursor-pointer shadow-2xs" data-query="Obat - Obatan">
                            Obat - Obatan
                        </button>
                        <button type="button" class="quick-search-tag px-3 sm:px-4 py-1 rounded-full border border-stone-200/90 bg-stone-50 hover:bg-orange-50 hover:border-orange-300 hover:text-[#f97316] text-stone-700 text-[11px] sm:text-xs font-semibold transition-all cursor-pointer shadow-2xs" data-query="Aksesoris">
                            Aksesoris
                        </button>
                        <button type="button" class="quick-search-tag px-3 sm:px-4 py-1 rounded-full border border-stone-200/90 bg-stone-50 hover:bg-orange-50 hover:border-orange-300 hover:text-[#f97316] text-stone-700 text-[11px] sm:text-xs font-semibold transition-all cursor-pointer shadow-2xs" data-query="Box">
                            Box
                        </button>
                        <button type="button" class="quick-search-tag px-3 sm:px-4 py-1 rounded-full border border-stone-200/90 bg-stone-50 hover:bg-orange-50 hover:border-orange-300 hover:text-[#f97316] text-stone-700 text-[11px] sm:text-xs font-semibold transition-all cursor-pointer shadow-2xs" data-query="Cat Food">
                            Cat Food
                        </button>
                    </div>
                </div>

                <!-- Result Section matching user mockup (Hidden by default when nothing typed) -->
                <div id="search-results-section" class="hidden pt-3 sm:pt-4 border-t border-stone-100 mt-2 overflow-hidden flex flex-col">
                    <div class="flex items-center justify-between mb-3">
                        <div class="flex items-center gap-2.5">
                            <h3 class="text-lg sm:text-xl font-bold text-[#131b2e]">Result</h3>
                            <span id="search-result-badge" class="px-2 py-0.5 rounded-full text-[11px] sm:text-xs font-bold bg-orange-100 text-[#f97316]">
                                0 produk
                            </span>
                        </div>
                        <a href="{{ route('catalog') }}" class="text-xs font-bold text-[#f97316] hover:text-[#ea580c] flex items-center gap-1">
                            <span>Buka Semua Katalog</span>
                            <i data-lucide="arrow-right" class="w-3 h-3"></i>
                        </a>
                    </div>

                    <!-- Products Grid Container -->
                    <div id="search-results-grid" class="grid grid-cols-2 sm:grid-cols-4 gap-2.5 sm:gap-3.5 max-h-[48vh] overflow-y-auto pr-1 pb-2 scrollbar-thin">
                        <!-- Injected dynamically by JS -->
                    </div>

                    <!-- Empty State -->
                    <div id="search-empty-state" class="hidden py-6 sm:py-8 text-center space-y-2">
                        <div class="w-12 h-12 rounded-full bg-orange-50 text-[#f97316] flex items-center justify-center mx-auto">
                            <i data-lucide="search-x" class="w-6 h-6"></i>
                        </div>
                        <h4 class="font-bold text-stone-800 text-sm sm:text-base">Produk Tidak Ditemukan</h4>
                        <p class="text-xs text-stone-500 max-w-md mx-auto">
                            Maaf, produk dengan kata kunci "<span id="empty-query-text" class="font-bold text-stone-700"></span>" belum tersedia. Coba gunakan kata kunci umum seperti <em>Royal Canin</em>, <em>Obat</em>, atau <em>Box</em>.
                        </p>
                    </div>
                </div>

            </div>
        </div>
    </div>

    <!-- Wishlist Slide-Over Modal -->
    <div id="wishlist-modal" class="fixed inset-0 z-50 hidden" aria-hidden="true" role="dialog" aria-modal="true">
        <div id="wishlist-backdrop" class="fixed inset-0 bg-stone-900/50 backdrop-blur-xs"></div>
        <div id="wishlist-drawer" class="fixed inset-y-0 right-0 max-w-md w-full bg-white shadow-2xl flex flex-col z-10">
            <div class="p-5 sm:p-6 border-b border-stone-100 flex items-center justify-between">
                <div class="flex items-center gap-2.5">
                    <div class="w-9 h-9 rounded-full bg-rose-100 flex items-center justify-center text-rose-500">
                        <i data-lucide="heart" class="w-5 h-5"></i>
                    </div>
                    <div>
                        <h3 class="font-bold text-[#131b2e] text-base">Wishlist Favorit Anabul</h3>
                        <p id="wishlist-header-count" class="text-xs text-stone-500">0 produk tersimpan</p>
                    </div>
                </div>
                <button type="button" id="close-wishlist-btn" class="p-2 rounded-full text-stone-400 hover:text-stone-700 hover:bg-stone-100 transition-colors" aria-label="Tutup wishlist">
                    <i data-lucide="x" class="w-5 h-5"></i>
                </button>
            </div>

            <!-- Wishlist Items List Container -->
            <div id="wishlist-items-container" class="flex-1 overflow-y-auto p-4 sm:p-6 space-y-3 hidden"></div>

            <!-- Wishlist Empty State -->
            <div id="wishlist-empty-state" class="flex-1 p-6 flex flex-col items-center justify-center text-center space-y-4">
                <div class="w-20 h-20 rounded-full bg-rose-50 border border-rose-100 flex items-center justify-center text-rose-400 shadow-inner">
                    <i data-lucide="heart" class="w-10 h-10"></i>
                </div>
                <div class="space-y-1">
                    <h4 class="font-bold text-[#131b2e] text-lg">Belum Ada Produk Favorit</h4>
                    <p class="text-xs sm:text-sm text-stone-500 max-w-xs leading-relaxed">
                        Klik ikon hati pada produk kesayangan anabul Anda agar tersimpan rapi dan mudah dipesan kapan saja.
                    </p>
                </div>
                <a href="{{ Route::has('catalog') ? route('catalog') : url('/catalog') }}" 
                   class="inline-flex items-center gap-2 px-6 py-3 rounded-full bg-[#f97316] hover:bg-[#ea580c] text-white font-bold text-sm shadow-md shadow-orange-500/25 active:scale-95 transition-all">
                    <i data-lucide="shopping-bag" class="w-4 h-4"></i>
                    <span>Jelajahi Produk Shop</span>
                </a>
            </div>
        </div>
    </div>

    <!-- Cart Slide-Over Modal -->
    <div id="cart-modal" class="fixed inset-0 z-50 hidden" aria-hidden="true" role="dialog" aria-modal="true">
        <div id="cart-backdrop" class="fixed inset-0 bg-stone-900/50 backdrop-blur-xs"></div>
        <div id="cart-drawer" class="fixed inset-y-0 right-0 max-w-md w-full bg-white shadow-2xl flex flex-col z-10">
            <div class="p-5 sm:p-6 border-b border-stone-100 flex items-center justify-between">
                <div class="flex items-center gap-2.5">
                    <div class="w-9 h-9 rounded-full bg-orange-100 flex items-center justify-center text-[#f97316]">
                        <i data-lucide="shopping-bag" class="w-5 h-5"></i>
                    </div>
                    <div>
                        <h3 class="font-bold text-[#131b2e] text-base">Keranjang Belanja</h3>
                        <p id="cart-header-count" class="text-xs text-stone-500">0 produk terpilih</p>
                    </div>
                </div>
                <button type="button" id="close-cart-btn" class="p-2 rounded-full text-stone-400 hover:text-stone-700 hover:bg-stone-100 transition-colors" aria-label="Tutup keranjang">
                    <i data-lucide="x" class="w-5 h-5"></i>
                </button>
            </div>

            <!-- Cart Select All Bar -->
            <div id="cart-select-all-bar" class="px-5 sm:px-6 py-2.5 border-b border-stone-100 bg-stone-50/70 hidden items-center justify-between text-xs">
                <label class="inline-flex items-center gap-2.5 font-semibold text-stone-700 cursor-pointer select-none">
                    <input type="checkbox"
                           id="cart-select-all-checkbox"
                           class="w-4 h-4 accent-[#f97316] rounded cursor-pointer"
                           onchange="window.MeowShop.toggleAllCartItems(this.checked)">
                    <span id="cart-select-all-label">Pilih Semua</span>
                </label>
                <span id="cart-selected-summary" class="text-[11px] font-medium text-stone-500">0/0 dipilih</span>
            </div>

            <!-- Cart Items List Container -->
            <div id="cart-items-container" class="flex-1 overflow-y-auto p-4 sm:p-6 space-y-3 hidden"></div>

            <!-- Cart Footer (Checkout & Subtotal) -->
            <div id="cart-footer" class="p-5 sm:p-6 border-t border-stone-100 bg-stone-50/80 hidden space-y-4">
                <div class="space-y-2 text-xs sm:text-sm">
                    <div class="flex items-center justify-between text-stone-500">
                        <span>Subtotal Produk</span>
                        <span id="cart-subtotal" class="font-bold text-[#131b2e]">Rp 0</span>
                    </div>
                    <div class="flex items-center justify-between text-stone-500">
                        <span class="flex items-center gap-1.5">
                            <i data-lucide="truck" class="w-3.5 h-3.5 text-emerald-600"></i>
                            <span>Layanan Pengiriman</span>
                        </span>
                        <span class="text-emerald-600 font-bold">Instant Delivery Purwokerto</span>
                    </div>
                    <div class="flex items-center justify-between text-base font-extrabold text-[#131b2e] pt-2.5 border-t border-stone-200/80">
                        <span>Total Tagihan</span>
                        <span id="cart-total" class="text-[#f97316]">Rp 0</span>
                    </div>
                </div>
                <div class="pt-1">
                    <a href="{{ route('checkout.index') }}"
                       id="cart-checkout-link"
                       class="w-full inline-flex items-center justify-center gap-2 px-6 py-3.5 rounded-full bg-[#f97316] hover:bg-[#ea580c] text-white font-extrabold text-sm shadow-md shadow-orange-500/25 active:scale-95 transition-all">
                        <span id="cart-checkout-label">Lanjut ke Checkout</span>
                        <i data-lucide="arrow-right" class="w-4 h-4"></i>
                    </a>
                </div>
            </div>

            <!-- Cart Empty State -->
            <div id="cart-empty-state" class="flex-1 p-6 flex flex-col items-center justify-center text-center space-y-4">
                <div class="w-20 h-20 rounded-full bg-orange-50 border border-orange-100 flex items-center justify-center text-[#f97316] shadow-inner">
                    <i data-lucide="shopping-bag" class="w-10 h-10"></i>
                </div>
                <div class="space-y-1">
                    <h4 class="font-bold text-[#131b2e] text-lg">Keranjang Masih Kosong</h4>
                    <p class="text-xs sm:text-sm text-stone-500 max-w-xs leading-relaxed">
                        Pilih produk berkualitas untuk hewan kesayangan Anda dan nikmati layanan delivery se-Purwokerto.
                    </p>
                </div>
                <div class="flex flex-col w-full max-w-xs gap-2 pt-2">
                    <a href="{{ Route::has('catalog') ? route('catalog') : url('/catalog') }}" 
                       class="inline-flex items-center justify-center gap-2 px-6 py-3 rounded-full bg-[#f97316] hover:bg-[#ea580c] text-white font-bold text-sm shadow-md shadow-orange-500/25 active:scale-95 transition-all">
                        <span>Lihat Semua Produk</span>
                    </a>
                </div>
            </div>
        </div>
    </div>

    <!-- Shop Floating Toast Notification -->
    <div id="shop-toast" class="fixed inset-x-4 bottom-20 sm:inset-x-auto sm:bottom-6 sm:right-6 z-50 flex items-center gap-3 px-4 py-3 rounded-2xl bg-[#131b2e] text-white text-xs sm:text-sm font-semibold shadow-2xl transition-all duration-300 translate-y-24 opacity-0 pointer-events-none border border-white/10">
        <div id="shop-toast-icon-wrap" class="w-7 h-7 rounded-full bg-emerald-500/20 text-emerald-400 flex items-center justify-center shrink-0">
            <i data-lucide="check" class="w-4 h-4"></i>
        </div>
        <span id="shop-toast-msg" class="truncate max-w-[200px] sm:max-w-xs">Produk ditambahkan</span>
        <button type="button" id="shop-toast-action" class="text-xs font-bold text-[#f97316] hover:underline ml-1 cursor-pointer">Lihat</button>
    </div>

    <!-- Header & Mobile Interactions Script -->
    <script>
        window.MeowUI = {
            prefersReducedMotion() {
                return window.matchMedia && window.matchMedia('(prefers-reduced-motion: reduce)').matches;
            },
            openModal(modal) {
                if (!modal) return;
                if (modal._closeTimer) {
                    clearTimeout(modal._closeTimer);
                    modal._closeTimer = null;
                }
                const backdrop = modal.querySelector('[data-modal-backdrop]');
                const panel = modal.querySelector('[data-modal-panel]');
                modal.classList.remove('hidden');
                if (backdrop) {
                    backdrop.classList.remove('modal-backdrop-out');
                    if (!this.prefersReducedMotion()) backdrop.classList.add('modal-backdrop-in');
                }
                if (panel) {
                    panel.classList.remove('modal-panel-out');
                    if (!this.prefersReducedMotion()) panel.classList.add('modal-panel-in');
                }
                document.body.style.overflow = 'hidden';
            },
            closeModal(modal, onDone) {
                if (!modal || modal.classList.contains('hidden')) {
                    if (typeof onDone === 'function') onDone();
                    return;
                }
                if (modal._closeTimer) {
                    clearTimeout(modal._closeTimer);
                    modal._closeTimer = null;
                }
                const backdrop = modal.querySelector('[data-modal-backdrop]');
                const panel = modal.querySelector('[data-modal-panel]');
                const finish = () => {
                    modal.classList.add('hidden');
                    if (backdrop) backdrop.classList.remove('modal-backdrop-in', 'modal-backdrop-out');
                    if (panel) panel.classList.remove('modal-panel-in', 'modal-panel-out');
                    document.body.style.overflow = '';
                    modal._closeTimer = null;
                    if (typeof onDone === 'function') onDone();
                };
                if (this.prefersReducedMotion() || (!backdrop && !panel)) {
                    finish();
                    return;
                }
                if (backdrop) {
                    backdrop.classList.remove('modal-backdrop-in');
                    backdrop.classList.add('modal-backdrop-out');
                }
                if (panel) {
                    panel.classList.remove('modal-panel-in');
                    panel.classList.add('modal-panel-out');
                }
                modal._closeTimer = setTimeout(finish, 150);
            }
        };

        document.addEventListener('DOMContentLoaded', function () {
            // Mobile Menu
            const btn = document.getElementById('mobile-menu-btn');
            const menu = document.getElementById('mobile-menu');
            const hamburger = document.getElementById('hamburger-icon');
            const close = document.getElementById('close-icon');
            let mobileMenuTimer = null;

            if (btn && menu) {
                btn.addEventListener('click', function () {
                    const isExpanded = !menu.classList.contains('hidden') && !menu.classList.contains('menu-slide-out');
                    if (mobileMenuTimer) {
                        clearTimeout(mobileMenuTimer);
                        mobileMenuTimer = null;
                    }
                    if (isExpanded) {
                        if (hamburger) hamburger.classList.remove('hidden');
                        if (close) close.classList.add('hidden');
                        if (window.MeowUI.prefersReducedMotion()) {
                            menu.classList.add('hidden');
                        } else {
                            menu.classList.remove('menu-slide-in');
                            menu.classList.add('menu-slide-out');
                            mobileMenuTimer = setTimeout(() => {
                                menu.classList.add('hidden');
                                menu.classList.remove('menu-slide-out');
                                mobileMenuTimer = null;
                            }, 150);
                        }
                    } else {
                        menu.classList.remove('hidden', 'menu-slide-out');
                        if (!window.MeowUI.prefersReducedMotion()) {
                            menu.classList.add('menu-slide-in');
                        }
                        if (hamburger) hamburger.classList.add('hidden');
                        if (close) close.classList.remove('hidden');
                    }
                });
            }

            // Search Modal & Live Product Search with Pop Animation
            const searchBtn = document.getElementById('header-search-btn');
            const searchModal = document.getElementById('search-modal');
            const searchModalCard = document.getElementById('search-modal-card');
            const searchBackdrop = document.getElementById('search-backdrop');
            const closeSearchBtn = document.getElementById('close-search-btn');
            const searchInput = document.getElementById('global-search-input');
            const searchClearBtn = document.getElementById('search-clear-btn');
            const searchResultsSection = document.getElementById('search-results-section');
            const searchResultsGrid = document.getElementById('search-results-grid');
            const searchEmptyState = document.getElementById('search-empty-state');
            const emptyQueryText = document.getElementById('empty-query-text');
            const searchResultBadge = document.getElementById('search-result-badge');
            const quickSearchTags = document.querySelectorAll('.quick-search-tag');
            let isSearchClosing = false;

            // Product Catalog Dataset matching User Mockup and Shop Inventory
            const searchProducts = [
                {
                    id: 1,
                    title: 'Royal Canin',
                    weight: '300gr',
                    fullName: 'Royal Canin Babycat Milk 300gr',
                    category: 'Milk',
                    store: 'JANGKI PETSHOP',
                    price: 'Rp 145.000',
                    image: '{{ asset("images/rc-milk-300g.jpg") }}',
                    keywords: 'royal canin milk 300gr babycat susu kaleng kitten kucing cat food',
                    link: 'https://wa.me/{{ config('store.whatsapp_number') }}?text=Halo%20MEOW%20Pet%20Shop%20Purwokerto,%20saya%20mau%20pesan%20Royal%20Canin%20Babycat%20Milk%20300gr'
                },
                {
                    id: 1,
                    title: 'Royal Canin',
                    weight: '2kg',
                    fullName: 'Royal Canin Babycat Milk 2kg Tub',
                    category: 'Milk',
                    store: 'JANGKI PETSHOP',
                    price: 'Rp 680.000',
                    image: '{{ asset("images/rc-milk-2kg.jpg") }}',
                    keywords: 'royal canin milk 2kg ember tub babycat susu kitten kucing cat food',
                    link: 'https://wa.me/{{ config('store.whatsapp_number') }}?text=Halo%20MEOW%20Pet%20Shop%20Purwokerto,%20saya%20mau%20pesan%20Royal%20Canin%20Babycat%20Milk%202kg'
                },
                {
                    id: 1,
                    title: 'Royal Canin',
                    weight: '100gr',
                    fullName: 'Royal Canin Babycat Milk 100gr Sachet',
                    category: 'Milk',
                    store: 'JANGKI PETSHOP',
                    price: 'Rp 55.000',
                    image: '{{ asset("images/rc-milk-100g.jpg") }}',
                    keywords: 'royal canin milk 100gr sachet babycat susu kitten kucing cat food',
                    link: 'https://wa.me/{{ config('store.whatsapp_number') }}?text=Halo%20MEOW%20Pet%20Shop%20Purwokerto,%20saya%20mau%20pesan%20Royal%20Canin%20Babycat%20Milk%20100gr'
                },
                {
                    id: 6,
                    title: 'Royal Canin',
                    weight: '400gr',
                    fullName: 'Royal Canin Skin & Coat 400gr',
                    category: 'dry food cat',
                    store: 'JANGKI PETSHOP',
                    price: 'Rp 75.000',
                    image: '{{ asset("images/rc-skin-coat-400g.jpg") }}',
                    keywords: 'royal canin 400gr skin coat dry food cat pakan kucing bulu rontok veterinary',
                    link: 'https://wa.me/{{ config('store.whatsapp_number') }}?text=Halo%20MEOW%20Pet%20Shop%20Purwokerto,%20saya%20mau%20pesan%20Royal%20Canin%20Skin%20Coat%20400gr'
                },
                {
                    id: 1,
                    title: 'Royal Canin',
                    weight: '195g',
                    fullName: 'Royal Canin Mother & Babycat Ultra Soft 195g',
                    category: 'wet food cat',
                    store: 'MEOW PETSHOP',
                    price: 'Rp 34.500',
                    image: '{{ asset("images/rc-babycat.jpg") }}',
                    keywords: 'royal canin mother babycat 195g kaleng mousse kitten cat food',
                    link: 'https://wa.me/{{ config('store.whatsapp_number') }}?text=Halo%20MEOW%20Pet%20Shop%20Purwokerto,%20saya%20mau%20pesan%20Royal%20Canin%20Mother%20Babycat%20195g'
                },
                {
                    id: 4,
                    title: 'Royal Canin',
                    weight: '800g',
                    fullName: 'Royal Canin Mini Adult Wet Food 85g Pouch',
                    category: 'dry food dog',
                    store: 'MEOW PETSHOP',
                    price: 'Rp 110.000',
                    image: '{{ asset("images/rc-mini-adult.jpg") }}',
                    keywords: 'royal canin mini adult complete dog dry food pakan anjing',
                    link: 'https://wa.me/{{ config('store.whatsapp_number') }}?text=Halo%20MEOW%20Pet%20Shop%20Purwokerto,%20saya%20mau%20pesan%20Royal%20Canin%20Mini%20Adult'
                },
                {
                    id: 3,
                    title: 'Advocate Spot-On',
                    weight: '40mg',
                    fullName: 'Advocate Cat Spot-On 40mg Kutu & Cacing',
                    category: 'Obat - Obatan',
                    store: 'MEOW PETSHOP',
                    price: 'Rp 136.000',
                    image: '{{ asset("images/advocate-cat.jpg") }}',
                    keywords: 'advocate obat kutu tetes cacing scabies kucing obat - obatan',
                    link: 'https://wa.me/{{ config('store.whatsapp_number') }}?text=Halo%20MEOW%20Pet%20Shop%20Purwokerto,%20saya%20mau%20pesan%20Advocate%20Cat%20Spot-On'
                },
                {
                    id: 2,
                    title: 'Nature Bridge',
                    weight: '1.5kg',
                    fullName: 'Nature Bridge Beauty All Shiny Cat 1.5kg',
                    category: 'Cat Food',
                    store: 'MEOW PETSHOP',
                    price: 'Rp 114.000',
                    image: '{{ asset("images/nature-bridge.jpg") }}',
                    keywords: 'nature bridge beauty all shiny cat grain free 1.5kg cat food pakan bulu',
                    link: 'https://wa.me/{{ config('store.whatsapp_number') }}?text=Halo%20MEOW%20Pet%20Shop%20Purwokerto,%20saya%20mau%20pesan%20Nature%20Bridge%20Beauty'
                },
                {
                    id: 15,
                    title: 'Pet Carrier Box',
                    weight: 'Size M',
                    fullName: 'Pet Carrier Jinjing Ventilasi Luas Travel Box',
                    category: 'Box',
                    store: 'MEOW PETSHOP',
                    price: 'Rp 165.000',
                    image: '{{ asset("images/pet-carrier-box.jpg") }}',
                    keywords: 'pet carrier travel box kandang jinjing kargo kucing anjing box aksesoris',
                    link: 'https://wa.me/{{ config('store.whatsapp_number') }}?text=Halo%20MEOW%20Pet%20Shop%20Purwokerto,%20saya%20mau%20pesan%20Pet%20Carrier%20Box'
                },
                {
                    id: 10,
                    title: 'Cat Litter Box',
                    weight: 'Jumbo',
                    fullName: 'Cat Litter Box Semi-Closed dengan Sekop Pasir',
                    category: 'Box',
                    store: 'MEOW PETSHOP',
                    price: 'Rp 85.000',
                    image: '{{ asset("images/cat-litter-box.jpg") }}',
                    keywords: 'cat litter box bak pasir toilet kucing sekop box aksesoris',
                    link: 'https://wa.me/{{ config('store.whatsapp_number') }}?text=Halo%20MEOW%20Pet%20Shop%20Purwokerto,%20saya%20mau%20pesan%20Cat%20Litter%20Box'
                }
            ];

            function renderSearchResults(items) {
                if (!searchResultsGrid) return;
                
                if (items.length === 0) {
                    searchResultsGrid.innerHTML = '';
                    searchResultsGrid.classList.add('hidden');
                    if (searchEmptyState) searchEmptyState.classList.remove('hidden');
                    if (emptyQueryText) emptyQueryText.textContent = searchInput ? searchInput.value.trim() : '';
                    if (searchResultBadge) searchResultBadge.textContent = '0 produk';
                    return;
                }

                if (searchEmptyState) searchEmptyState.classList.add('hidden');
                searchResultsGrid.classList.remove('hidden');
                if (searchResultBadge) searchResultBadge.textContent = `${items.length} produk`;

                searchResultsGrid.innerHTML = items.map(product => `
                    <div class="product-card bg-white rounded-xl sm:rounded-2xl p-2.5 sm:p-3 border border-stone-200/80 hover:border-orange-300 hover:shadow-md transition-all flex flex-col justify-between group">
                        <div>
                            <!-- Stock Badge matching mockup -->
                            <span class="inline-flex items-center px-2 py-0.5 rounded-full text-[9px] sm:text-[10px] font-bold bg-[#f97316] text-white shadow-2xs">
                                In Stock
                            </span>

                            <!-- Title & Weight/Subtitle matching mockup -->
                            <div class="mt-1.5 mb-1">
                                <h4 class="font-bold text-stone-900 text-xs sm:text-sm leading-tight truncate" title="${product.fullName}">
                                    ${product.title}
                                </h4>
                                <span class="text-[10px] sm:text-xs font-bold text-stone-500 block">
                                    ${product.weight}
                                </span>
                            </div>

                            <!-- Product Image Container -->
                            <div class="aspect-square w-full my-1.5 relative overflow-hidden bg-stone-50 rounded-xl border border-stone-100">
                                <img src="${product.image}" 
                                     alt="${product.fullName}" 
                                     loading="lazy"
                                     class="w-full h-full object-cover transition-transform duration-300 group-hover:scale-105">
                                <button type="button" 
                                        class="wishlist-toggle-btn absolute top-2 right-2 w-8 h-8 rounded-full bg-white/90 hover:bg-white text-stone-400 hover:text-rose-500 border border-stone-200/70 shadow-sm flex items-center justify-center transition-all z-20 active:scale-90 cursor-pointer"
                                        data-id="${product.id}"
                                        data-name="${product.fullName}"
                                        data-price="${parseInt(product.price.replace(/[^0-9]/g, '')) || 0}"
                                        data-price-label="${product.price}"
                                        data-image="${product.image}"
                                        title="Tambah ke Favorit"
                                        aria-label="Tambah ke Favorit">
                                    <i data-lucide="heart" class="w-4 h-4 transition-colors"></i>
                                </button>
                            </div>
                        </div>

                        <!-- Card Footer: Store & Category Line matching mockup -->
                        <div class="pt-1.5 border-t border-stone-100">
                            <div class="flex items-center justify-between text-[9px] sm:text-[10px] text-stone-500">
                                <span class="text-stone-400 font-bold uppercase tracking-wider text-[8px] sm:text-[9px] truncate max-w-[55%]">
                                    ${product.store}
                                </span>
                                <a href="{{ route('catalog') }}?q=${encodeURIComponent(product.category)}" 
                                   class="text-stone-700 underline underline-offset-2 hover:text-[#f97316] font-semibold truncate max-w-[45%] text-right" 
                                   title="Kategori ${product.category}">
                                    ${product.category}
                                </a>
                            </div>

                            <!-- Price & Add To Cart Button -->
                            <div class="mt-1.5 flex items-center justify-between pt-0.5">
                                <span class="font-extrabold text-[#131b2e] text-[11px] sm:text-xs">
                                    ${product.price}
                                </span>
                                <button type="button" 
                                        class="add-to-cart-btn inline-flex items-center gap-1 px-2 sm:px-2.5 py-1 rounded-full bg-[#f97316] hover:bg-[#ea580c] text-white text-[10px] sm:text-[11px] font-bold transition-all shadow-2xs active:scale-95 cursor-pointer"
                                        data-id="${product.id}"
                                        data-name="${product.fullName}"
                                        data-price="${parseInt(product.price.replace(/[^0-9]/g, '')) || 0}"
                                        data-price-label="${product.price}"
                                        data-image="${product.image}"
                                        title="Tambah ke Keranjang">
                                    <span>+ Keranjang</span>
                                    <i data-lucide="shopping-bag" class="w-2.5 h-2.5"></i>
                                </button>
                            </div>
                        </div>
                    </div>
                `).join('');

                if (window.createLucideIcons) window.createLucideIcons();
                syncWishlistButtons();
            }

            function filterSearch(query) {
                const q = (query || '').toLowerCase().trim();
                
                // Show/hide clear button
                if (searchClearBtn) {
                    if (q.length > 0) {
                        searchClearBtn.classList.remove('hidden');
                    } else {
                        searchClearBtn.classList.add('hidden');
                    }
                }

                // If query is empty, hide search results section completely (initial state requirement)
                if (!q) {
                    if (searchResultsSection) searchResultsSection.classList.add('hidden');
                    if (searchResultsGrid) searchResultsGrid.innerHTML = '';
                    if (searchEmptyState) searchEmptyState.classList.add('hidden');
                    return;
                }

                // When user types, reveal results section
                if (searchResultsSection) searchResultsSection.classList.remove('hidden');

                const filtered = searchProducts.filter(item => {
                    return item.title.toLowerCase().includes(q) ||
                           item.fullName.toLowerCase().includes(q) ||
                           item.weight.toLowerCase().includes(q) ||
                           item.category.toLowerCase().includes(q) ||
                           item.keywords.toLowerCase().includes(q);
                });

                renderSearchResults(filtered);
            }

            function openSearch() {
                if (!searchModal) return;
                
                // Micro animation on search icon button
                if (searchBtn) {
                    searchBtn.classList.add('scale-75', 'rotate-12');
                    setTimeout(() => searchBtn.classList.remove('scale-75', 'rotate-12'), 180);
                }

                isSearchClosing = false;
                searchModal.classList.remove('hidden');
                
                // Pop animation on modal card originating from search icon
                if (searchModalCard) {
                    searchModalCard.classList.remove('search-pop-out');
                    searchModalCard.classList.add('search-pop-in');
                }

                // Reset search state so it starts empty as requested
                if (searchInput) {
                    searchInput.value = '';
                }
                if (searchClearBtn) {
                    searchClearBtn.classList.add('hidden');
                }
                if (searchResultsSection) {
                    searchResultsSection.classList.add('hidden');
                }
                if (searchResultsGrid) {
                    searchResultsGrid.innerHTML = '';
                }
                if (searchEmptyState) {
                    searchEmptyState.classList.add('hidden');
                }

                // Focus input
                setTimeout(() => {
                    if (searchInput) {
                        searchInput.focus();
                    }
                }, 50);

                if (window.createLucideIcons) window.createLucideIcons();
            }

            function closeSearch() {
                if (!searchModal || searchModal.classList.contains('hidden') || isSearchClosing) return;
                isSearchClosing = true;

                if (searchModalCard) {
                    searchModalCard.classList.remove('search-pop-in');
                    searchModalCard.classList.add('search-pop-out');
                }

                setTimeout(() => {
                    searchModal.classList.add('hidden');
                    if (searchModalCard) searchModalCard.classList.remove('search-pop-out');
                    isSearchClosing = false;
                }, 200);
            }

            if (searchBtn) searchBtn.addEventListener('click', openSearch);
            if (searchBackdrop) searchBackdrop.addEventListener('click', closeSearch);
            if (closeSearchBtn) closeSearchBtn.addEventListener('click', closeSearch);

            if (searchInput) {
                searchInput.addEventListener('input', function (e) {
                    filterSearch(e.target.value);
                });
                searchInput.addEventListener('keydown', function (e) {
                    if (e.key === 'Escape') {
                        closeSearch();
                    }
                });
            }

            if (searchClearBtn) {
                searchClearBtn.addEventListener('click', function () {
                    if (searchInput) {
                        searchInput.value = '';
                        searchInput.focus();
                        filterSearch('');
                    }
                });
            }

            // Quick search tags click handling
            quickSearchTags.forEach(tag => {
                tag.addEventListener('click', function () {
                    const tagQuery = this.getAttribute('data-query') || '';
                    if (searchInput) {
                        searchInput.value = tagQuery;
                        searchInput.focus();
                        filterSearch(tagQuery);
                    }
                    // Highlight active tag
                    quickSearchTags.forEach(t => t.classList.remove('bg-orange-500', 'text-white', 'border-orange-500'));
                    this.classList.add('bg-orange-500', 'text-white', 'border-orange-500');
                    setTimeout(() => {
                        this.classList.remove('bg-orange-500', 'text-white', 'border-orange-500');
                    }, 1200);
                });
            });

            // Account Dropdown
            const accountBtn = document.getElementById('header-account-btn');
            const accountDropdown = document.getElementById('account-dropdown');
            let isAccountClosing = false;
            let accountCloseTimeout = null;

            function openAccountDropdown() {
                if (!accountDropdown) return;
                if (accountCloseTimeout) {
                    clearTimeout(accountCloseTimeout);
                    accountCloseTimeout = null;
                }
                isAccountClosing = false;

                // Tactile click micro-animation on account button
                if (accountBtn) {
                    accountBtn.classList.add('scale-75', '-rotate-6');
                    setTimeout(() => accountBtn.classList.remove('scale-75', '-rotate-6'), 180);
                    accountBtn.setAttribute('aria-expanded', 'true');
                }

                accountDropdown.classList.remove('hidden', 'account-pop-out');
                accountDropdown.classList.add('account-pop-in');
                if (window.createLucideIcons) window.createLucideIcons();
            }

            function closeAccountDropdown() {
                if (!accountDropdown || accountDropdown.classList.contains('hidden') || isAccountClosing) return;
                isAccountClosing = true;
                if (accountBtn) accountBtn.setAttribute('aria-expanded', 'false');

                accountDropdown.classList.remove('account-pop-in');
                accountDropdown.classList.add('account-pop-out');

                accountCloseTimeout = setTimeout(() => {
                    accountDropdown.classList.add('hidden');
                    accountDropdown.classList.remove('account-pop-out');
                    isAccountClosing = false;
                    accountCloseTimeout = null;
                }, 180);
            }

            function toggleAccountDropdown() {
                if (accountDropdown.classList.contains('hidden') || isAccountClosing) {
                    openAccountDropdown();
                } else {
                    closeAccountDropdown();
                }
            }

            if (accountBtn && accountDropdown) {
                accountBtn.addEventListener('click', function (e) {
                    e.stopPropagation();
                    toggleAccountDropdown();
                });

                document.addEventListener('click', function (e) {
                    if (!accountDropdown.contains(e.target) && !accountBtn.contains(e.target)) {
                        closeAccountDropdown();
                    }
                });
            }

            // Wishlist Slide-Over Modal
            const wishlistBtn = document.getElementById('header-wishlist-btn');
            const wishlistModal = document.getElementById('wishlist-modal');
            const wishlistBackdrop = document.getElementById('wishlist-backdrop');
            const wishlistDrawer = document.getElementById('wishlist-drawer');
            const closeWishlistBtn = document.getElementById('close-wishlist-btn');
            let isWishlistClosing = false;
            let wishlistCloseTimeout = null;

            function openWishlist() {
                if (!wishlistModal) return;
                if (wishlistCloseTimeout) {
                    clearTimeout(wishlistCloseTimeout);
                    wishlistCloseTimeout = null;
                }
                isWishlistClosing = false;

                // Tactile click micro-animation on wishlist button
                if (wishlistBtn) {
                    wishlistBtn.classList.add('scale-75', 'rotate-6');
                    setTimeout(() => wishlistBtn.classList.remove('scale-75', 'rotate-6'), 180);
                }

                wishlistModal.classList.remove('hidden');
                updateWishlistUI();
                if (window.createLucideIcons) window.createLucideIcons();

                // Trigger slide-in and backdrop fade-in via CSS keyframe classes
                if (wishlistBackdrop) {
                    wishlistBackdrop.classList.remove('drawer-fade-out');
                    wishlistBackdrop.classList.add('drawer-fade-in');
                }
                if (wishlistDrawer) {
                    wishlistDrawer.classList.remove('drawer-slide-out');
                    wishlistDrawer.classList.add('drawer-slide-in');
                }
            }

            function closeWishlist() {
                if (!wishlistModal || wishlistModal.classList.contains('hidden') || isWishlistClosing) return;
                isWishlistClosing = true;

                if (wishlistBackdrop) {
                    wishlistBackdrop.classList.remove('drawer-fade-in');
                    wishlistBackdrop.classList.add('drawer-fade-out');
                }
                if (wishlistDrawer) {
                    wishlistDrawer.classList.remove('drawer-slide-in');
                    wishlistDrawer.classList.add('drawer-slide-out');
                }

                wishlistCloseTimeout = setTimeout(() => {
                    wishlistModal.classList.add('hidden');
                    if (wishlistBackdrop) wishlistBackdrop.classList.remove('drawer-fade-out');
                    if (wishlistDrawer) wishlistDrawer.classList.remove('drawer-slide-out');
                    isWishlistClosing = false;
                    wishlistCloseTimeout = null;
                }, 280);
            }

            if (wishlistBtn) wishlistBtn.addEventListener('click', openWishlist);
            if (wishlistBackdrop) wishlistBackdrop.addEventListener('click', closeWishlist);
            if (closeWishlistBtn) closeWishlistBtn.addEventListener('click', closeWishlist);

            // Cart Slide-Over Modal
            const cartBtn = document.getElementById('header-cart-btn');
            const cartModal = document.getElementById('cart-modal');
            const cartBackdrop = document.getElementById('cart-backdrop');
            const cartDrawer = document.getElementById('cart-drawer');
            const closeCartBtn = document.getElementById('close-cart-btn');
            let isCartClosing = false;
            let cartCloseTimeout = null;

            function openCart() {
                if (!cartModal) return;
                if (cartCloseTimeout) {
                    clearTimeout(cartCloseTimeout);
                    cartCloseTimeout = null;
                }
                isCartClosing = false;

                // Tactile click micro-animation on cart button
                if (cartBtn) {
                    cartBtn.classList.add('scale-75', '-rotate-6');
                    setTimeout(() => cartBtn.classList.remove('scale-75', '-rotate-6'), 180);
                }

                cartModal.classList.remove('hidden');
                updateCartUI();
                if (window.createLucideIcons) window.createLucideIcons();

                // Trigger slide-in and backdrop fade-in via CSS keyframe classes
                if (cartBackdrop) {
                    cartBackdrop.classList.remove('drawer-fade-out');
                    cartBackdrop.classList.add('drawer-fade-in');
                }
                if (cartDrawer) {
                    cartDrawer.classList.remove('drawer-slide-out');
                    cartDrawer.classList.add('drawer-slide-in');
                }
            }

            function closeCart() {
                if (!cartModal || cartModal.classList.contains('hidden') || isCartClosing) return;
                isCartClosing = true;

                if (cartBackdrop) {
                    cartBackdrop.classList.remove('drawer-fade-in');
                    cartBackdrop.classList.add('drawer-fade-out');
                }
                if (cartDrawer) {
                    cartDrawer.classList.remove('drawer-slide-in');
                    cartDrawer.classList.add('drawer-slide-out');
                }

                cartCloseTimeout = setTimeout(() => {
                    cartModal.classList.add('hidden');
                    if (cartBackdrop) cartBackdrop.classList.remove('drawer-fade-out');
                    if (cartDrawer) cartDrawer.classList.remove('drawer-slide-out');
                    isCartClosing = false;
                    cartCloseTimeout = null;
                }, 280);
            }

            if (cartBtn) cartBtn.addEventListener('click', openCart);
            if (cartBackdrop) cartBackdrop.addEventListener('click', closeCart);
            if (closeCartBtn) closeCartBtn.addEventListener('click', closeCart);

            // --- CART & WISHLIST ENGINE ---
            const MEOW_CART_KEY = 'meow_petshop_cart';
            const MEOW_WISHLIST_KEY = 'meow_petshop_wishlist';
            const STORE_WHATSAPP_NUMBER = @json(config('store.whatsapp_number'));
            const STORE_NAME = @json(config('store.name'));
            const PRODUCT_FALLBACK_IMAGE = @json(\App\Models\Product::fallbackImageUrl());
            const HAS_SESSION_CART = @json(($cartCount ?? 0) > 0);

            function getCart() {
                try {
                    const raw = localStorage.getItem(MEOW_CART_KEY) || localStorage.getItem('meow_cart');
                    return JSON.parse(raw || '[]');
                } catch (e) {
                    return [];
                }
            }

            function saveCart(cart) {
                window.__meowCartMutated = true;
                localStorage.setItem(MEOW_CART_KEY, JSON.stringify(cart));
                localStorage.setItem('meow_cart', JSON.stringify(cart));
                updateCartUI();
                window.dispatchEvent(new CustomEvent('meow:cart-updated', { detail: { cart } }));
            }

            function clearCart() {
                window.__meowCartMutated = true;
                localStorage.removeItem(MEOW_CART_KEY);
                localStorage.removeItem('meow_cart');
                updateCartUI();
                window.dispatchEvent(new CustomEvent('meow:cart-updated', { detail: { cart: [] } }));
            }

            function removeOrderedCartItems(orderedIds) {
                if (!Array.isArray(orderedIds) || orderedIds.length === 0) return;
                const orderedSet = new Set(orderedIds.map(id => String(id)));
                const remaining = getCart().filter(item => !orderedSet.has(String(item.id)));
                if (remaining.length === 0) {
                    clearCart();
                } else {
                    saveCart(remaining);
                }
            }

            function getWishlist() {
                try {
                    return JSON.parse(localStorage.getItem(MEOW_WISHLIST_KEY) || '[]');
                } catch (e) {
                    return [];
                }
            }

            function saveWishlist(wishlist) {
                localStorage.setItem(MEOW_WISHLIST_KEY, JSON.stringify(wishlist));
                updateWishlistUI();
            }

            let toastTimeout = null;
            function showToast(msg, iconType = 'cart', actionCallback = null) {
                const toast = document.getElementById('shop-toast');
                const msgEl = document.getElementById('shop-toast-msg');
                const iconWrap = document.getElementById('shop-toast-icon-wrap');
                const actionBtn = document.getElementById('shop-toast-action');
                if (!toast || !msgEl) return;

                msgEl.textContent = msg;
                if (iconWrap) {
                    if (iconType === 'wishlist') {
                        iconWrap.className = 'w-7 h-7 rounded-full bg-rose-500/20 text-rose-400 flex items-center justify-center shrink-0';
                        iconWrap.innerHTML = '<i data-lucide="heart" class="w-4 h-4"></i>';
                    } else {
                        iconWrap.className = 'w-7 h-7 rounded-full bg-emerald-500/20 text-emerald-400 flex items-center justify-center shrink-0';
                        iconWrap.innerHTML = '<i data-lucide="shopping-bag" class="w-4 h-4"></i>';
                    }
                }

                if (actionBtn) {
                    if (actionCallback) {
                        actionBtn.classList.remove('hidden');
                        actionBtn.onclick = function() {
                            hideToast();
                            actionCallback();
                        };
                    } else {
                        actionBtn.classList.add('hidden');
                    }
                }

                if (window.createLucideIcons) window.createLucideIcons();

                toast.classList.remove('translate-y-24', 'opacity-0', 'pointer-events-none');
                toast.classList.add('translate-y-0', 'opacity-100', 'pointer-events-auto');

                clearTimeout(toastTimeout);
                toastTimeout = setTimeout(hideToast, 2800);
            }

            function hideToast() {
                const toast = document.getElementById('shop-toast');
                if (toast) {
                    toast.classList.add('translate-y-24', 'opacity-0', 'pointer-events-none');
                    toast.classList.remove('translate-y-0', 'opacity-100', 'pointer-events-auto');
                }
            }

            function formatRupiah(num) {
                return 'Rp ' + Number(num).toLocaleString('id-ID');
            }

            function addToCart(product, options = {}) {
                const qtyToAdd = Math.max(1, Number(options && options.qty) || 1);
                const cart = getCart();
                const existingIndex = cart.findIndex(item => String(item.id) === String(product.id));
                if (existingIndex > -1) {
                    cart[existingIndex].qty += qtyToAdd;
                    cart[existingIndex].selected = true;
                } else {
                    cart.push({
                        id: product.id,
                        name: product.name,
                        price: Number(product.price) || 0,
                        priceLabel: product.priceLabel || formatRupiah(product.price),
                        image: product.image || '',
                        qty: qtyToAdd,
                        selected: true
                    });
                }
                saveCart(cart);

                const cBtn = document.getElementById('header-cart-btn');
                if (cBtn) {
                    cBtn.classList.add('scale-125');
                    setTimeout(() => cBtn.classList.remove('scale-125'), 300);
                }

                showToast(`Berhasil ditambahkan ke keranjang (${product.name})`, 'cart', openCart);

                if (product && product.id && /^\d+$/.test(String(product.id))) {
                    const csrfToken = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || '';
                    fetch("{{ route('cart.add') }}", {
                        method: 'POST',
                        headers: {
                            'Content-Type': 'application/json',
                            'Accept': 'application/json',
                            'X-CSRF-TOKEN': csrfToken
                        },
                        body: JSON.stringify({
                            product_id: Number(product.id),
                            quantity: qtyToAdd
                        })
                    }).catch(() => {});
                }
            }

            function updateCartQty(id, delta) {
                let cart = getCart();
                const item = cart.find(i => String(i.id) === String(id));
                if (!item) return;

                item.qty += delta;
                if (item.qty <= 0) {
                    cart = cart.filter(i => String(i.id) !== String(id));
                }
                saveCart(cart);
            }

            function removeFromCart(id) {
                let cart = getCart();
                cart = cart.filter(i => String(i.id) !== String(id));
                saveCart(cart);
            }

            function toggleCartItem(id, isChecked) {
                const cart = getCart();
                const item = cart.find(i => String(i.id) === String(id));
                if (!item) return;
                item.selected = Boolean(isChecked);
                saveCart(cart);
            }

            function toggleAllCartItems(isChecked) {
                const cart = getCart().map(item => ({
                    ...item,
                    selected: Boolean(isChecked)
                }));
                saveCart(cart);
            }

            function syncCartBadgeCount(totalQty) {
                const cartBtnEl = document.getElementById('header-cart-btn');
                let badge = document.getElementById('header-cart-badge');

                if (totalQty > 0) {
                    if (!badge && cartBtnEl) {
                        badge = document.createElement('span');
                        badge.id = 'header-cart-badge';
                        badge.className = 'absolute -top-0.5 -right-0.5 w-4 h-4 bg-[#f97316] text-white text-[9px] font-bold rounded-full flex items-center justify-center shadow-xs';
                        cartBtnEl.appendChild(badge);
                    }
                    if (badge) {
                        badge.textContent = totalQty;
                        badge.style.display = 'flex';
                    }
                } else if (badge && (!HAS_SESSION_CART || window.__meowCartMutated)) {
                    badge.remove();
                }
            }

            function updateCartUI() {
                const cart = getCart();
                const totalQty = cart.reduce((sum, item) => sum + item.qty, 0);
                const selectedItems = cart.filter(item => item.selected !== false);
                const selectedQty = selectedItems.reduce((sum, item) => sum + item.qty, 0);
                const selectedPrice = selectedItems.reduce((sum, item) => sum + (item.price * item.qty), 0);

                syncCartBadgeCount(totalQty);

                const headerCount = document.getElementById('cart-header-count');
                if (headerCount) {
                    headerCount.textContent = selectedQty === totalQty
                        ? `${selectedQty} produk terpilih`
                        : `${selectedQty} dari ${totalQty} produk dipilih`;
                }

                const itemsContainer = document.getElementById('cart-items-container');
                const selectAllBar = document.getElementById('cart-select-all-bar');
                const selectAllCheckbox = document.getElementById('cart-select-all-checkbox');
                const selectAllLabel = document.getElementById('cart-select-all-label');
                const selectedSummary = document.getElementById('cart-selected-summary');
                const emptyState = document.getElementById('cart-empty-state');
                const footer = document.getElementById('cart-footer');
                const subtotalEl = document.getElementById('cart-subtotal');
                const totalEl = document.getElementById('cart-total');
                const checkoutLink = document.getElementById('cart-checkout-link');
                const checkoutLabel = document.getElementById('cart-checkout-label');
                const checkoutBtn = document.getElementById('cart-checkout-wa-btn');

                if (!itemsContainer || !emptyState) return;

                if (cart.length === 0) {
                    itemsContainer.classList.add('hidden');
                    itemsContainer.innerHTML = '';
                    if (selectAllBar) {
                        selectAllBar.classList.add('hidden');
                        selectAllBar.classList.remove('flex');
                    }
                    if (footer) footer.classList.add('hidden');
                    emptyState.classList.remove('hidden');
                    return;
                }

                emptyState.classList.add('hidden');
                if (selectAllBar) {
                    selectAllBar.classList.remove('hidden');
                    selectAllBar.classList.add('flex');
                }
                if (selectAllCheckbox) {
                    const allSelected = selectedItems.length === cart.length;
                    selectAllCheckbox.checked = allSelected;
                    selectAllCheckbox.indeterminate = selectedItems.length > 0 && !allSelected;
                }
                if (selectAllLabel) {
                    selectAllLabel.textContent = `Pilih Semua (${cart.length})`;
                }
                if (selectedSummary) {
                    selectedSummary.textContent = `${selectedItems.length}/${cart.length} dipilih`;
                }
                itemsContainer.classList.remove('hidden');
                if (footer) footer.classList.remove('hidden');

                if (subtotalEl) subtotalEl.textContent = formatRupiah(selectedPrice);
                if (totalEl) totalEl.textContent = formatRupiah(selectedPrice);

                if (checkoutLink) {
                    const hasSelection = selectedItems.length > 0;
                    checkoutLink.classList.toggle('opacity-50', !hasSelection);
                    checkoutLink.classList.toggle('pointer-events-none', !hasSelection);
                    checkoutLink.setAttribute('aria-disabled', hasSelection ? 'false' : 'true');
                    if (hasSelection) {
                        checkoutLink.removeAttribute('tabindex');
                    } else {
                        checkoutLink.setAttribute('tabindex', '-1');
                    }
                }
                if (checkoutLabel) {
                    checkoutLabel.textContent = selectedItems.length > 0
                        ? `Lanjut ke Checkout (${selectedQty})`
                        : 'Pilih Produk Dulu';
                }

                if (checkoutBtn) {
                    let msg = `Halo ${STORE_NAME} Purwokerto, saya ingin memesan:\n\n`;
                    selectedItems.forEach((item, idx) => {
                        msg += `${idx + 1}. ${item.name} (${item.qty}x) = ${formatRupiah(item.price * item.qty)}\n`;
                    });
                    msg += `\n*Total:* ${formatRupiah(selectedPrice)}\n\nMohon konfirmasi ketersediaan dan pengiriman ke alamat saya. Terima kasih!`;
                    checkoutBtn.href = `https://wa.me/${STORE_WHATSAPP_NUMBER}?text=${encodeURIComponent(msg)}`;
                }

                itemsContainer.innerHTML = cart.map(item => {
                    const isSelected = item.selected !== false;
                    return `
                    <div class="flex items-center gap-2.5 sm:gap-3 p-3 rounded-2xl border transition-all ${isSelected ? 'bg-stone-50 border-stone-200/80 hover:border-orange-200' : 'bg-stone-50/50 border-stone-200/50 opacity-65'}">
                        <label class="flex items-center justify-center p-1 -ml-1 cursor-pointer shrink-0">
                            <input type="checkbox"
                                   class="w-4 h-4 accent-[#f97316] rounded cursor-pointer"
                                   ${isSelected ? 'checked' : ''}
                                   onchange="window.MeowShop.toggleCartItem('${item.id}', this.checked)"
                                   aria-label="Pilih ${item.name}">
                        </label>
                        <div class="w-16 h-16 rounded-xl overflow-hidden bg-white border border-stone-200/80 shrink-0 flex items-center justify-center">
                            <img src="${item.image || PRODUCT_FALLBACK_IMAGE}" alt="${item.name}" loading="lazy" decoding="async" onerror="this.onerror=null;this.src='${PRODUCT_FALLBACK_IMAGE}';" class="w-full h-full object-cover">
                        </div>
                        <div class="flex-1 min-w-0">
                            <h4 class="font-bold text-[#131b2e] text-xs sm:text-sm truncate" title="${item.name}">${item.name}</h4>
                            <p class="text-xs font-semibold text-[#f97316] mt-0.5">${formatRupiah(item.price)}</p>
                            <div class="flex items-center justify-between gap-2 mt-2">
                                <div class="flex items-center border border-stone-200 rounded-lg bg-white overflow-hidden shadow-2xs">
                                    <button type="button" onclick="window.MeowShop.updateCartQty('${item.id}', -1)" class="w-8 h-8 flex items-center justify-center text-stone-500 hover:text-stone-900 hover:bg-stone-100 transition-colors cursor-pointer text-sm font-bold" aria-label="Kurang kuantitas">-</button>
                                    <span class="w-7 text-center text-xs font-bold text-stone-800">${item.qty}</span>
                                    <button type="button" onclick="window.MeowShop.updateCartQty('${item.id}', 1)" class="w-8 h-8 flex items-center justify-center text-stone-500 hover:text-stone-900 hover:bg-stone-100 transition-colors cursor-pointer text-sm font-bold" aria-label="Tambah kuantitas">+</button>
                                </div>
                                <span class="text-xs font-extrabold text-stone-900 whitespace-nowrap">${formatRupiah(item.price * item.qty)}</span>
                            </div>
                        </div>
                        <button type="button" onclick="window.MeowShop.removeFromCart('${item.id}')" class="p-1.5 sm:p-2 rounded-xl text-stone-400 hover:text-rose-500 hover:bg-rose-50 transition-colors cursor-pointer shrink-0" title="Hapus produk" aria-label="Hapus dari keranjang">
                            <i data-lucide="trash-2" class="w-4 h-4"></i>
                        </button>
                    </div>
                `;
                }).join('');

                if (window.createLucideIcons) window.createLucideIcons();
            }

            function toggleWishlist(product) {
                let wishlist = getWishlist();
                const existingIndex = wishlist.findIndex(i => i.id === product.id);

                if (existingIndex > -1) {
                    wishlist.splice(existingIndex, 1);
                    showToast(`${product.name} dihapus dari favorit`, 'wishlist');
                } else {
                    wishlist.push({
                        id: product.id,
                        name: product.name,
                        price: Number(product.price) || 0,
                        priceLabel: product.priceLabel || formatRupiah(product.price),
                        image: product.image || ''
                    });

                    const wBtn = document.getElementById('header-wishlist-btn');
                    if (wBtn) {
                        wBtn.classList.add('scale-125');
                        setTimeout(() => wBtn.classList.remove('scale-125'), 300);
                    }

                    showToast(`❤️ ${product.name} disimpan ke favorit!`, 'wishlist', openWishlist);
                }

                saveWishlist(wishlist);
                syncWishlistButtons();
            }

            function removeFromWishlist(id) {
                let wishlist = getWishlist();
                wishlist = wishlist.filter(i => i.id !== id);
                saveWishlist(wishlist);
                syncWishlistButtons();
            }

            function moveWishlistToCart(id) {
                const wishlist = getWishlist();
                const item = wishlist.find(i => i.id === id);
                if (!item) return;

                addToCart(item);
                removeFromWishlist(id);
            }

            function updateWishlistUI() {
                const wishlist = getWishlist();

                const badge = document.getElementById('header-wishlist-badge');
                if (badge) {
                    badge.textContent = wishlist.length;
                    badge.classList.toggle('hidden', wishlist.length === 0);
                    badge.classList.toggle('flex', wishlist.length > 0);
                }

                const headerCount = document.getElementById('wishlist-header-count');
                if (headerCount) {
                    headerCount.textContent = `${wishlist.length} produk tersimpan`;
                }

                const itemsContainer = document.getElementById('wishlist-items-container');
                const emptyState = document.getElementById('wishlist-empty-state');
                if (!itemsContainer || !emptyState) return;

                if (wishlist.length === 0) {
                    itemsContainer.classList.add('hidden');
                    itemsContainer.innerHTML = '';
                    emptyState.classList.remove('hidden');
                    return;
                }

                emptyState.classList.add('hidden');
                itemsContainer.classList.remove('hidden');

                itemsContainer.innerHTML = wishlist.map(item => `
                    <div class="flex items-center gap-3.5 p-3 rounded-2xl bg-stone-50 border border-stone-200/70 hover:border-orange-200 transition-all">
                        <div class="w-16 h-16 rounded-xl overflow-hidden bg-white border border-stone-200/80 shrink-0 flex items-center justify-center">
                            ${item.image ? `<img src="${item.image}" alt="${item.name}" class="w-full h-full object-cover">` : `<span class="text-2xl">📦</span>`}
                        </div>
                        <div class="flex-1 min-w-0">
                            <h4 class="font-bold text-[#131b2e] text-xs sm:text-sm truncate" title="${item.name}">${item.name}</h4>
                            <p class="text-xs font-semibold text-[#f97316] mt-0.5">${formatRupiah(item.price)}</p>
                            <div class="flex items-center gap-2 mt-2">
                                <button type="button" onclick="window.MeowShop.moveWishlistToCart('${item.id}')" class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full bg-[#f97316] hover:bg-[#ea580c] text-white text-[11px] font-bold shadow-2xs active:scale-95 transition-all cursor-pointer">
                                    <i data-lucide="shopping-bag" class="w-3 h-3"></i>
                                    <span>+ Keranjang</span>
                                </button>
                                <a href="https://wa.me/${STORE_WHATSAPP_NUMBER}?text=${encodeURIComponent('Halo MEOW Pet Shop, saya tertarik dengan produk favorit ' + item.name)}" target="_blank" class="inline-flex items-center gap-1 px-2.5 py-1 rounded-full bg-emerald-50 text-emerald-700 hover:bg-emerald-100 text-[11px] font-semibold transition-colors">
                                    <i data-lucide="message-circle" class="w-3 h-3"></i>
                                    <span>WA</span>
                                </a>
                            </div>
                        </div>
                        <button type="button" onclick="window.MeowShop.removeFromWishlist('${item.id}')" class="p-2 rounded-xl text-stone-400 hover:text-rose-500 hover:bg-rose-50 transition-colors cursor-pointer" title="Hapus dari favorit" aria-label="Hapus dari wishlist">
                            <i data-lucide="trash-2" class="w-4 h-4"></i>
                        </button>
                    </div>
                `).join('');

                if (window.createLucideIcons) window.createLucideIcons();
            }

            function syncWishlistButtons() {
                const wishlist = getWishlist();
                const ids = new Set(wishlist.map(i => i.id));

                document.querySelectorAll('.wishlist-toggle-btn').forEach(btn => {
                    const id = btn.dataset.id;
                    const icon = btn.querySelector('svg') || btn.querySelector('i');
                    if (ids.has(id)) {
                        btn.classList.add('text-rose-500', 'bg-rose-50', 'ring-1', 'ring-rose-300');
                        btn.classList.remove('text-stone-400', 'bg-white/90');
                        if (icon) {
                            icon.style.fill = 'currentColor';
                        }
                        btn.setAttribute('title', 'Hapus dari Favorit');
                    } else {
                        btn.classList.remove('text-rose-500', 'bg-rose-50', 'ring-1', 'ring-rose-300');
                        btn.classList.add('text-stone-400', 'bg-white/90');
                        if (icon) {
                            icon.style.fill = 'none';
                        }
                        btn.setAttribute('title', 'Tambah ke Favorit');
                    }
                });
            }

            // Expose globally
            window.MeowShop = {
                getCart,
                saveCart,
                clearCart,
                removeOrderedCartItems,
                updateCartUI,
                addToCart,
                updateCartQty,
                removeFromCart,
                toggleCartItem,
                toggleAllCartItems,
                toggleWishlist,
                removeFromWishlist,
                moveWishlistToCart,
                openCart,
                closeCart,
                openWishlist,
                closeWishlist,
                openAccountDropdown,
                closeAccountDropdown,
                syncWishlistButtons
            };

            // Global Click Delegation for Cart & Wishlist buttons
            document.addEventListener('click', function(e) {
                const cartBtn = e.target.closest('.add-to-cart-btn');
                if (cartBtn) {
                    e.preventDefault();
                    e.stopPropagation();
                    if (cartBtn.disabled || cartBtn.hasAttribute('disabled') || cartBtn.getAttribute('aria-disabled') === 'true') {
                        return;
                    }
                    const product = {
                        id: cartBtn.dataset.id,
                        name: cartBtn.dataset.name,
                        price: cartBtn.dataset.price,
                        priceLabel: cartBtn.dataset.priceLabel,
                        image: cartBtn.dataset.image
                    };
                    addToCart(product);
                    return;
                }

                const wishlistBtn = e.target.closest('.wishlist-toggle-btn');
                if (wishlistBtn) {
                    e.preventDefault();
                    e.stopPropagation();
                    const product = {
                        id: wishlistBtn.dataset.id,
                        name: wishlistBtn.dataset.name,
                        price: wishlistBtn.dataset.price,
                        priceLabel: wishlistBtn.dataset.priceLabel,
                        image: wishlistBtn.dataset.image
                    };
                    toggleWishlist(product);
                    return;
                }
            });

            // Initialize UI from localStorage & sync badge events
            updateCartUI();
            updateWishlistUI();
            syncWishlistButtons();
            window.addEventListener('meow:cart-updated', updateCartUI);
            window.addEventListener('storage', function (e) {
                if (!e.key || e.key === MEOW_CART_KEY || e.key === 'meow_cart') {
                    updateCartUI();
                }
            });

            // Header Auto-Hide on Scroll Down, Fade & Reveal on Scroll Up
            const mainHeader = document.getElementById('main-header');
            if (mainHeader) {
                let lastScrollY = window.pageYOffset || document.documentElement.scrollTop;
                let ticking = false;
                const scrollThreshold = 8; // Sensitivitas scroll dalam pixel agar transisi halus

                window.addEventListener('scroll', function () {
                    if (!ticking) {
                        window.requestAnimationFrame(function () {
                            const currentScrollY = window.pageYOffset || document.documentElement.scrollTop;
                            const mobileMenu = document.getElementById('mobile-menu');
                            const isMobileMenuOpen = mobileMenu && !mobileMenu.classList.contains('hidden');

                            // Jangan sembunyikan jika menu mobile sedang terbuka
                            if (isMobileMenuOpen) {
                                ticking = false;
                                return;
                            }

                            // Hanya aktif setelah melewati tinggi header (80px)
                            if (currentScrollY > 80) {
                                const diff = currentScrollY - lastScrollY;

                                if (diff > scrollThreshold) {
                                    // Scroll ke bawah -> Fade & slide ke atas (hilang)
                                    mainHeader.classList.add('header-hidden');
                                    mainHeader.classList.remove('header-visible');

                                    // Tutup dropdown akun jika sedang terbuka
                                    if (accountDropdown && !accountDropdown.classList.contains('hidden')) {
                                        closeAccountDropdown();
                                    }
                                } else if (diff < -scrollThreshold) {
                                    // Scroll ke atas -> Muncul kembali secara halus
                                    mainHeader.classList.remove('header-hidden');
                                    mainHeader.classList.add('header-visible');
                                }
                            } else {
                                // Kembali ke posisi paling atas -> Selalu tampilkan normal
                                mainHeader.classList.remove('header-hidden');
                                mainHeader.classList.add('header-visible');
                            }

                            lastScrollY = currentScrollY <= 0 ? 0 : currentScrollY;
                            ticking = false;
                        });
                        ticking = true;
                    }
                }, { passive: true });
            }

            // Global ESC key listener to close active overlays
            document.addEventListener('keydown', function (e) {
                if (e.key === 'Escape') {
                    closeSearch();
                    closeWishlist();
                    closeCart();
                    closeAccountDropdown();
                }
            });

            // Minimalist Scroll-Reveal Animations with IntersectionObserver (Global)
            window.initScrollReveal = function () {
                const revealElements = document.querySelectorAll('.reveal-on-scroll:not(.is-revealed)');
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
            };
            window.initScrollReveal();
        });
    </script>

    @if(session('clear_cart_ids'))
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            try {
                const orderedIds = @json(array_values(session('clear_cart_ids', [])));
                if (window.MeowShop && typeof window.MeowShop.removeOrderedCartItems === 'function') {
                    window.MeowShop.removeOrderedCartItems(orderedIds);
                } else {
                    const orderedSet = new Set(orderedIds.map(id => String(id)));
                    const raw = localStorage.getItem('meow_petshop_cart') || localStorage.getItem('meow_cart') || '[]';
                    const remaining = JSON.parse(raw).filter(item => !orderedSet.has(String(item.id)));
                    if (remaining.length === 0) {
                        localStorage.removeItem('meow_petshop_cart');
                        localStorage.removeItem('meow_cart');
                    } else {
                        localStorage.setItem('meow_petshop_cart', JSON.stringify(remaining));
                        localStorage.setItem('meow_cart', JSON.stringify(remaining));
                    }
                }
            } catch (e) {
                console.error('Error clearing ordered cart items:', e);
            }
        });
    </script>
    @elseif(session('clear_cart'))
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            try {
                if (window.MeowShop && typeof window.MeowShop.clearCart === 'function') {
                    window.MeowShop.clearCart();
                } else {
                    localStorage.removeItem('meow_petshop_cart');
                    localStorage.removeItem('meow_cart');
                }
            } catch (e) {
                console.error('Error clearing cart:', e);
            }
        });
    </script>
    @endif

    @if(session('error') || session('status'))
    <div id="flash-toast-notification" class="fixed inset-x-4 bottom-20 sm:inset-x-auto sm:bottom-6 sm:right-6 z-50 sm:w-full sm:max-w-sm bg-white rounded-2xl shadow-xl border {{ session('error') ? 'border-red-200' : 'border-orange-200' }} p-4 flex items-start gap-3 transition-all duration-300 transform translate-y-0 opacity-100">
        <div class="w-8 h-8 rounded-xl {{ session('error') ? 'bg-red-50 text-red-600' : 'bg-orange-50 text-[#f97316]' }} flex items-center justify-center shrink-0 mt-0.5">
            <i data-lucide="{{ session('error') ? 'alert-circle' : 'check-circle-2' }}" class="w-4 h-4"></i>
        </div>
        <div class="flex-1 text-xs">
            <p class="font-bold {{ session('error') ? 'text-red-900' : 'text-[#131b2e]' }}">{{ session('error') ? 'Pemberitahuan Akses' : 'Informasi' }}</p>
            <p class="text-stone-600 mt-0.5">{{ session('error') ?? session('status') }}</p>
        </div>
        <button type="button" onclick="document.getElementById('flash-toast-notification').remove()" class="text-stone-400 hover:text-stone-700 p-1 cursor-pointer">
            <i data-lucide="x" class="w-3.5 h-3.5"></i>
        </button>
    </div>
    <script>
        setTimeout(function() {
            const toast = document.getElementById('flash-toast-notification');
            if (toast) {
                toast.style.opacity = '0';
                toast.style.transform = 'translateY(10px)';
                setTimeout(() => toast.remove(), 300);
            }
        }, 5000);
    </script>
    @endif

    @stack('scripts')
</body>
</html>
