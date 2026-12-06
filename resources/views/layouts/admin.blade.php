<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="h-full bg-stone-100">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>@yield('title', 'Admin Panel') | MEOW Pet Shop n Care Purwokerto</title>
    <meta name="description" content="Dashboard Administrasi Resmi MEOW Pet Shop n Care Purwokerto">

    <!-- Favicon -->
    <link rel="icon" type="image/x-icon" href="{{ asset('favicon.ico') }}?v=3">
    <link rel="icon" type="image/png" sizes="32x32" href="{{ asset('images/favicon.png') }}?v=3">

    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=plus-jakarta-sans:400,500,600,700,800|inter:400,500,600,700" rel="stylesheet" />

    <!-- Vite Assets -->
    @vite(['resources/css/app.css', 'resources/js/app.js'])

    @stack('styles')

    <style>
        body.admin-dark-theme {
            background-color: #0d1322 !important;
            color: #f1f5f9 !important;
        }
        body.admin-dark-theme header {
            background-color: #131b2e !important;
            border-color: #1e293b !important;
        }
        body.admin-dark-theme header h1 {
            color: #f8fafc !important;
        }
        body.admin-dark-theme header p {
            color: #94a3b8 !important;
        }
        body.admin-dark-theme footer {
            background-color: #131b2e !important;
            border-color: #1e293b !important;
            color: #94a3b8 !important;
        }
        body.admin-dark-theme .bg-\[\#FCFAF6\],
        body.admin-dark-theme .bg-white {
            background-color: #162035 !important;
            border-color: #243254 !important;
            color: #f8fafc !important;
        }
        body.admin-dark-theme .text-\[\#2D2E31\],
        body.admin-dark-theme .text-\[\#131b2e\] {
            color: #f8fafc !important;
        }
        body.admin-dark-theme .text-\[\#6A6C70\],
        body.admin-dark-theme .text-stone-500,
        body.admin-dark-theme .text-stone-600 {
            color: #94a3b8 !important;
        }
        body.admin-dark-theme thead {
            background-color: #111827 !important;
            border-color: #243254 !important;
        }
        body.admin-dark-theme tr:hover {
            background-color: #1c2742 !important;
        }
        body.admin-dark-theme .bg-\[\#F7F6F2\],
        body.admin-dark-theme .bg-stone-50 {
            background-color: #111827 !important;
            border-color: #243254 !important;
        }
        body.admin-dark-theme .bg-\[\#EFEFEA\],
        body.admin-dark-theme .bg-stone-100 {
            background-color: #1e293b !important;
            border-color: #334155 !important;
            color: #e2e8f0 !important;
        }
        body.admin-dark-theme .divide-\[\#EAE8E1\],
        body.admin-dark-theme .divide-stone-100 {
            border-color: #243254 !important;
        }
        body.admin-dark-theme .border-\[\#E2E0D8\],
        body.admin-dark-theme .border-\[\#EAE8E1\],
        body.admin-dark-theme .border-stone-100 {
            border-color: #243254 !important;
        }

        /* Print Stylesheet for Clean Report & PDF Generation */
        @media print {
            @page {
                size: auto;
                margin: 15mm 15mm 15mm 15mm;
            }

            html, body {
                height: auto !important;
                min-height: 0 !important;
                overflow: visible !important;
                background-color: #ffffff !important;
                background: #ffffff !important;
                color: #111827 !important;
                -webkit-print-color-adjust: exact !important;
                print-color-adjust: exact !important;
            }

            #admin-sidebar,
            #sidebar-backdrop,
            header,
            footer,
            .print\:hidden {
                display: none !important;
            }

            .h-full,
            .overflow-hidden,
            .overflow-y-auto,
            .min-h-0 {
                height: auto !important;
                overflow: visible !important;
                max-height: none !important;
            }

            div.h-full.flex.overflow-hidden,
            div.flex-1.flex.flex-col.min-w-0.h-full.overflow-hidden,
            div.flex-1.overflow-y-auto.flex.flex-col.min-h-0 {
                display: block !important;
                height: auto !important;
                overflow: visible !important;
            }

            main {
                padding: 0 !important;
                margin: 0 !important;
                width: 100% !important;
                display: block !important;
            }

            .shadow-xs,
            .shadow-sm,
            .shadow-md,
            .shadow-lg,
            .shadow-xl,
            .shadow-2xl {
                box-shadow: none !important;
            }

            table {
                width: 100% !important;
                border-collapse: collapse !important;
                page-break-inside: auto;
            }

            tr {
                page-break-inside: avoid !important;
                page-break-after: auto;
            }

            thead {
                display: table-header-group !important;
            }

            tfoot {
                display: table-footer-group !important;
            }
        }
    </style>
</head>
<body class="h-full overflow-hidden font-sans antialiased text-[#2D2E31] selection:bg-[#D95D28] selection:text-white bg-[#F7F6F2]">

    <div class="h-full flex overflow-hidden">
        
        <!-- Mobile Sidebar Backdrop Overlay -->
        <div id="sidebar-backdrop" 
             onclick="toggleSidebar()" 
             class="fixed inset-0 bg-[#2D2E31]/40 backdrop-blur-xs z-40 hidden lg:hidden transition-opacity duration-300 print:hidden">
        </div>

        <!-- Sidebar Navigation (Collapsible on Desktop & Mobile) -->
        <aside id="admin-sidebar" 
               class="fixed inset-y-0 left-0 z-50 w-72 h-full bg-[#131b2e] text-white flex flex-col transition-all duration-300 ease-in-out -translate-x-full lg:translate-x-0 lg:static lg:inset-auto lg:shrink-0 shadow-2xl lg:shadow-none border-r border-stone-800 print:hidden">
            
            <!-- Brand Logo & Header with Brand Orange Background -->
            <div class="h-20 flex items-center justify-center px-4 sm:px-5 bg-gradient-to-r from-[#ea580c] via-[#f97316] to-[#ea580c] border-b border-orange-600/40 shadow-xs shrink-0">
                <a href="{{ route('admin.dashboard') }}" class="flex items-center justify-center group" title="MEOW Pet Shop n Care Purwokerto">
                    <img src="{{ asset('images/logo-horizontal.png') }}" 
                         alt="MEOW Pet Shop n Care Purwokerto" 
                         class="h-11 sm:h-12 w-auto max-w-[215px] object-contain transition-transform duration-300 group-hover:scale-105 drop-shadow-xs">
                </a>
            </div>

            <!-- Navigation Links -->
            <div class="flex-1 overflow-y-auto px-4 py-6 space-y-6 text-sm scrollbar-thin scrollbar-thumb-stone-800">
                
                <!-- Group 1: Ringkasan Utama -->
                <div class="space-y-1">
                    <p class="px-3 text-[11px] font-extrabold uppercase tracking-wider text-stone-400 mb-2">Utama</p>
                    
                    <a href="{{ route('admin.dashboard') }}" 
                       class="flex items-center gap-3 px-3.5 py-2.5 rounded-xl font-medium transition-all {{ request()->routeIs('admin.dashboard') ? 'bg-[#f97316] text-white font-bold shadow-md shadow-orange-500/20' : 'text-stone-300 hover:bg-stone-800/60 hover:text-white' }}">
                        <i data-lucide="layout-dashboard" class="w-5 h-5"></i>
                        <span>Dashboard Utama</span>
                    </a>
                </div>

                <!-- Group 2: Operasional & Transaksi -->
                <div class="space-y-1">
                    <p class="px-3 text-[11px] font-extrabold uppercase tracking-wider text-stone-400 mb-2">Operasional Toko</p>

                    <a href="{{ route('admin.orders.index') }}" 
                       class="flex items-center gap-3 px-3.5 py-2.5 rounded-xl font-medium transition-all {{ request()->routeIs('admin.orders*') ? 'bg-[#f97316] text-white font-bold shadow-md shadow-orange-500/20' : 'text-stone-300 hover:bg-stone-800/60 hover:text-white' }}">
                        <i data-lucide="shopping-bag" class="w-5 h-5"></i>
                        <span>Transaksi Produk</span>
                    </a>

                    <a href="{{ route('admin.bookings.index') }}" 
                       class="flex items-center gap-3 px-3.5 py-2.5 rounded-xl font-medium transition-all {{ request()->routeIs('admin.bookings*') ? 'bg-[#f97316] text-white font-bold shadow-md shadow-orange-500/20' : 'text-stone-300 hover:bg-stone-800/60 hover:text-white' }}">
                        <i data-lucide="calendar-check" class="w-5 h-5"></i>
                        <span>Transaksi Layanan</span>
                    </a>
                </div>

                <!-- Group 3: Produk, Layanan & Blog -->
                <div class="space-y-1">
                    <p class="px-3 text-[11px] font-extrabold uppercase tracking-wider text-stone-400 mb-2">Produk & Layanan</p>

                    <a href="{{ route('admin.products.index') }}" 
                       class="flex items-center gap-3 px-3.5 py-2.5 rounded-xl font-medium transition-all {{ request()->routeIs('admin.products*') ? 'bg-[#f97316] text-white font-bold shadow-md shadow-orange-500/20' : 'text-stone-300 hover:bg-stone-800/60 hover:text-white' }}">
                        <i data-lucide="package" class="w-5 h-5"></i>
                        <span>Katalog Produk</span>
                    </a>

                    <a href="{{ route('admin.services.index') }}" 
                       class="flex items-center gap-3 px-3.5 py-2.5 rounded-xl font-medium transition-all {{ request()->routeIs('admin.services*') ? 'bg-[#f97316] text-white font-bold shadow-md shadow-orange-500/20' : 'text-stone-300 hover:bg-stone-800/60 hover:text-white' }}">
                        <i data-lucide="sparkles" class="w-5 h-5"></i>
                        <span>Kelola Layanan</span>
                    </a>

                    <a href="{{ route('admin.blogs.index') }}" 
                       class="flex items-center gap-3 px-3.5 py-2.5 rounded-xl font-medium transition-all {{ request()->routeIs('admin.blogs*') ? 'bg-[#f97316] text-white font-bold shadow-md shadow-orange-500/20' : 'text-stone-300 hover:bg-stone-800/60 hover:text-white' }}">
                        <i data-lucide="file-text" class="w-5 h-5"></i>
                        <span>Kelola Blog</span>
                    </a>
                </div>

                <!-- Group 4: Laporan -->
                <div class="space-y-1">
                    <p class="px-3 text-[11px] font-extrabold uppercase tracking-wider text-stone-400 mb-2">Laporan</p>

                    <a href="{{ route('admin.reports.index') }}" 
                       class="flex items-center gap-3 px-3.5 py-2.5 rounded-xl font-medium transition-all {{ request()->routeIs('admin.reports*') ? 'bg-[#f97316] text-white font-bold shadow-md shadow-orange-500/20' : 'text-stone-300 hover:bg-stone-800/60 hover:text-white' }}">
                        <i data-lucide="bar-chart-3" class="w-5 h-5"></i>
                        <span>Laporan & Omzet</span>
                    </a>
                </div>

                <!-- Group 5: Superadmin (Khusus Superadmin) -->
                @if (!auth()->check() || (auth()->check() && auth()->user()->isSuperAdmin()))
                <div class="space-y-1">
                    <p class="px-3 text-[11px] font-extrabold uppercase tracking-wider text-stone-400 mb-2">Superadmin</p>

                    <a href="{{ route('admin.users.index') }}" 
                       class="flex items-center gap-3 px-3.5 py-2.5 rounded-xl font-medium transition-all {{ request()->routeIs('admin.users*') ? 'bg-[#f97316] text-white font-bold shadow-md shadow-orange-500/20' : 'text-stone-300 hover:bg-stone-800/60 hover:text-white' }}">
                        <i data-lucide="users" class="w-5 h-5"></i>
                        <span>Kelola Akun</span>
                    </a>
                </div>
                @endif

                <!-- Group 6: GENERAL (Setting, Mode Gelap/Terang, Lihat Website, Logout) -->
                <div class="space-y-1 pt-2 border-t border-stone-800/70">
                    <p class="px-3 text-[11px] font-extrabold uppercase tracking-wider text-stone-400 mb-2">GENERAL</p>

                    <!-- 1. Setting (Pengaturan Akun: Profil, Biodata, Password) -->
                    <a href="{{ route('admin.settings.index') }}" 
                       class="flex items-center gap-3 px-3.5 py-2.5 rounded-xl font-medium transition-all {{ request()->routeIs('admin.settings*') ? 'bg-[#f97316] text-white font-bold shadow-md shadow-orange-500/20' : 'text-stone-300 hover:bg-stone-800/60 hover:text-white' }}"
                       title="Pengaturan Akun, Foto Profil, Biodata & Kata Sandi">
                        <i data-lucide="settings" class="w-5 h-5"></i>
                        <span>Setting</span>
                    </a>

                    <!-- 2. Ganti Mode Gelap/Terang -->
                    <button type="button" 
                            onclick="toggleThemeMode()" 
                            class="w-full flex items-center justify-between px-3.5 py-2.5 rounded-xl font-medium text-stone-300 hover:bg-stone-800/60 hover:text-white transition-all text-left cursor-pointer group"
                            title="Ganti Mode Tampilan (Gelap / Terang)">
                        <span class="flex items-center gap-3">
                            <i id="theme-icon" data-lucide="moon" class="w-5 h-5 text-stone-400 group-hover:text-[#f97316] transition-colors"></i>
                            <span id="theme-label">Mode Gelap</span>
                        </span>
                        <span id="theme-switch" class="w-9 h-5 bg-stone-700 rounded-full flex items-center p-0.5 transition-colors">
                            <span id="theme-knob" class="w-4 h-4 bg-stone-300 rounded-full transition-transform duration-200"></span>
                        </span>
                    </button>

                    <!-- 3. Lihat Website -->
                    <a href="{{ route('home') }}" 
                       target="_blank" 
                       class="flex items-center justify-between px-3.5 py-2.5 rounded-xl font-medium text-stone-300 hover:bg-stone-800/60 hover:text-white transition-all group"
                       title="Buka Website Publik MEOW">
                        <span class="flex items-center gap-3">
                            <i data-lucide="globe" class="w-5 h-5 text-stone-400 group-hover:text-[#f97316] transition-colors"></i>
                            <span>Lihat Website</span>
                        </span>
                        <i data-lucide="external-link" class="w-4 h-4 text-stone-500 group-hover:text-stone-300 transition-colors"></i>
                    </a>

                    <!-- 4. Logout -->
                    <form action="{{ route('logout') }}" method="POST">
                        @csrf
                        <button type="submit" 
                                class="w-full flex items-center gap-3 px-3.5 py-2.5 rounded-xl font-medium text-stone-300 hover:text-red-400 hover:bg-red-500/10 transition-all text-left cursor-pointer group">
                            <i data-lucide="log-out" class="w-5 h-5 text-stone-400 group-hover:text-red-400 transition-colors"></i>
                            <span>Logout</span>
                        </button>
                    </form>
                </div>

            </div>

        </aside>

        <!-- Main Content Area -->
        <div class="flex-1 flex flex-col min-w-0 h-full overflow-hidden transition-all duration-300">
            
            <!-- Topbar Header -->
            <header class="h-20 shrink-0 bg-[#EFEFEA] border-b border-[#E2E0D8] sticky top-0 z-30 flex items-center justify-between px-4 sm:px-6 lg:px-8 shadow-xs print:hidden">
                
                <!-- Left: Single Hamburger Toggle & Page Title / Breadcrumbs -->
                <div class="flex items-center gap-3 sm:gap-4">
                    <button type="button" 
                            onclick="toggleSidebar()" 
                            class="p-2.5 rounded-xl text-[#6A6C70] hover:text-[#2D2E31] hover:bg-[#E5E4DE] transition-colors focus:outline-none cursor-pointer"
                            aria-label="Buka/Tutup Navigasi"
                            title="Buka / Sembunyikan Sidebar">
                        <i data-lucide="menu" class="w-6 h-6"></i>
                    </button>

                    <div>
                        <h1 class="text-lg sm:text-xl font-extrabold text-[#2D2E31] tracking-tight">
                            @yield('page_title', 'Dashboard')
                        </h1>
                        <p class="hidden sm:block text-xs text-[#6A6C70] font-medium">
                            @yield('page_subtitle', 'Sistem Manajemen Toko & Klinik MEOW Pet Shop')
                        </p>
                    </div>
                </div>

                <!-- Right: Notifications & Profile -->
                <div class="flex items-center gap-2 sm:gap-3">
                    
                    <!-- Notification Dropdown Mockup -->
                    <div class="relative">
                        <button type="button" 
                                onclick="toggleNotificationMenu()"
                                class="relative p-2.5 rounded-xl text-[#6A6C70] hover:text-[#2D2E31] hover:bg-[#E5E4DE] transition-colors cursor-pointer">
                            <i data-lucide="bell" class="w-5 h-5"></i>
                            <span class="absolute top-2 right-2 w-2 h-2 rounded-full bg-[#D95D28] ring-2 ring-[#EFEFEA] animate-pulse"></span>
                        </button>

                        <div id="notification-menu" 
                             class="hidden absolute right-0 mt-2 w-80 sm:w-96 bg-[#FCFAF6] rounded-2xl shadow-xl border border-[#E2E0D8] py-3 z-50">
                            <div class="px-4 py-2 border-b border-[#E8E6DF] flex items-center justify-between">
                                <span class="font-bold text-xs text-[#2D2E31]">Notifikasi Terbaru</span>
                                <span class="text-[10px] text-[#D95D28] font-bold bg-orange-50 px-2 py-0.5 rounded-full">2 Baru</span>
                            </div>
                            <div class="divide-y divide-[#E8E6DF] max-h-72 overflow-y-auto">
                                <a href="{{ route('admin.bookings.index') }}" class="flex items-start gap-3 p-3.5 hover:bg-[#F2EFE9] transition-colors">
                                    <div class="w-8 h-8 rounded-full bg-[#EFEFEA] text-[#2D2E31] flex items-center justify-center shrink-0 mt-0.5">
                                        <i data-lucide="calendar" class="w-4 h-4"></i>
                                    </div>
                                    <div class="text-xs">
                                        <p class="font-bold text-[#2D2E31]">Booking Grooming Baru #BK-1042</p>
                                        <p class="text-[#6A6C70] text-[11px]">Rina Melati • Kucing Persia</p>
                                        <p class="text-[10px] text-[#8C8E92] mt-1">10 menit yang lalu</p>
                                    </div>
                                </a>
                                <a href="{{ route('admin.products.index') }}" class="flex items-start gap-3 p-3.5 hover:bg-[#F2EFE9] transition-colors">
                                    <div class="w-8 h-8 rounded-full bg-[#EFEFEA] text-[#2D2E31] flex items-center justify-center shrink-0 mt-0.5">
                                        <i data-lucide="package" class="w-4 h-4"></i>
                                    </div>
                                    <div class="text-xs">
                                        <p class="font-bold text-[#2D2E31]">Stok Produk Menipis!</p>
                                        <p class="text-[#6A6C70] text-[11px]">Royal Canin Mother & Babycat sisa 2 pcs.</p>
                                        <p class="text-[10px] text-[#8C8E92] mt-1">1 jam yang lalu</p>
                                    </div>
                                </a>
                            </div>
                        </div>
                    </div>

                    <!-- Divider -->
                    <div class="h-6 w-px bg-[#E2E0D8]"></div>

                    <!-- Admin User Avatar & Name (Header Atas Kanan - Link ke Setting Akun) -->
                    <a href="{{ route('admin.settings.index') }}" 
                       class="flex items-center gap-3 pl-1 group cursor-pointer" 
                       title="Kelola Profil & Pengaturan Akun">
                        @if (auth()->check() && auth()->user()->avatar_url)
                            <img src="{{ auth()->user()->avatar_url }}" 
                                 alt="{{ auth()->user()->name }}" 
                                 class="w-10 h-10 rounded-xl object-cover shadow-xs border border-stone-200 group-hover:ring-2 group-hover:ring-[#D95D28] transition-all">
                        @else
                            <div class="w-10 h-10 rounded-xl bg-[#D95D28] text-white flex items-center justify-center font-bold text-sm shadow-xs group-hover:ring-2 group-hover:ring-[#D95D28] transition-all">
                                {{ auth()->check() ? strtoupper(substr(auth()->user()->name, 0, 2)) : 'AD' }}
                            </div>
                        @endif
                        <div class="hidden sm:block text-left">
                            <p class="text-xs font-bold text-[#2D2E31] group-hover:text-[#D95D28] transition-colors leading-tight">{{ auth()->check() ? auth()->user()->name : 'Admin Utama' }}</p>
                            <p class="text-[10px] text-[#6A6C70] font-medium">
                                {{ auth()->check() && auth()->user()->isSuperAdmin() ? 'Super Admin' : (auth()->check() ? (auth()->user()->role === 'staff' ? 'Staff Toko' : (auth()->user()->role === 'admin' ? 'Admin Toko' : 'Pelanggan')) : 'Super Admin') }}
                            </p>
                        </div>
                    </a>

                </div>

            </header>

            <!-- Scrollable Content & Footer Container -->
            <div class="flex-1 overflow-y-auto flex flex-col min-h-0">
                
                <!-- Main Body -->
                <main class="flex-1 p-4 sm:p-6 lg:p-8">
                    
                    <!-- Flash Status Notification if any -->
                    @if (session('status'))
                        <div class="mb-6 p-4 rounded-2xl bg-emerald-50 border border-emerald-200 text-emerald-800 flex items-center justify-between text-xs sm:text-sm font-semibold shadow-xs">
                            <div class="flex items-center gap-2.5">
                                <i data-lucide="check-circle" class="w-5 h-5 text-emerald-600 shrink-0"></i>
                                <span>{{ session('status') }}</span>
                            </div>
                            <button type="button" onclick="this.parentElement.remove()" class="text-emerald-500 hover:text-emerald-700">
                                <i data-lucide="x" class="w-4 h-4"></i>
                            </button>
                        </div>
                    @endif

                    @yield('content')

                </main>

                <!-- Admin Footer -->
                <footer class="bg-[#EFEFEA] border-t border-[#E2E0D8] px-6 py-4 text-center sm:text-left text-xs text-[#6A6C70] shrink-0 print:hidden">
                    <p>© {{ date('Y') }} <strong>MEOW Pet Shop n Care Purwokerto</strong>. Hak cipta dilindungi.</p>
                </footer>

            </div>

        </div>

    </div>

    <!-- Scripts -->
    <script>
        function toggleSidebar() {
            const sidebar = document.getElementById('admin-sidebar');
            const backdrop = document.getElementById('sidebar-backdrop');
            const isMobile = window.innerWidth < 1024;
            
            if (isMobile) {
                if (sidebar.classList.contains('-translate-x-full')) {
                    sidebar.classList.remove('-translate-x-full');
                    backdrop.classList.remove('hidden');
                } else {
                    sidebar.classList.add('-translate-x-full');
                    backdrop.classList.add('hidden');
                }
            } else {
                // Desktop toggle collapse/expand
                if (sidebar.classList.contains('lg:-ml-72')) {
                    sidebar.classList.remove('lg:-ml-72');
                    localStorage.setItem('admin_sidebar_collapsed', 'false');
                } else {
                    sidebar.classList.add('lg:-ml-72');
                    localStorage.setItem('admin_sidebar_collapsed', 'true');
                }
            }
        }

        // Apply saved desktop sidebar state on page load
        document.addEventListener('DOMContentLoaded', function() {
            if (window.innerWidth >= 1024 && localStorage.getItem('admin_sidebar_collapsed') === 'true') {
                const sidebar = document.getElementById('admin-sidebar');
                if (sidebar) {
                    sidebar.classList.add('lg:-ml-72');
                }
            }
            initTheme();
        });

        function toggleNotificationMenu() {
            const menu = document.getElementById('notification-menu');
            menu.classList.toggle('hidden');
        }

        // Close notifications when clicking outside
        document.addEventListener('click', function(event) {
            const menu = document.getElementById('notification-menu');
            const btn = event.target.closest('button[onclick="toggleNotificationMenu()"]');
            if (menu && !menu.contains(event.target) && !btn && !menu.classList.contains('hidden')) {
                menu.classList.add('hidden');
            }
        });

        // Dark / Light Theme Handlers
        function initTheme() {
            const savedTheme = localStorage.getItem('admin_theme') || 'light';
            applyTheme(savedTheme);
        }

        function toggleThemeMode() {
            const currentTheme = localStorage.getItem('admin_theme') || 'light';
            const newTheme = currentTheme === 'dark' ? 'light' : 'dark';
            localStorage.setItem('admin_theme', newTheme);
            applyTheme(newTheme);
        }

        function applyTheme(theme) {
            const body = document.body;
            const themeIcon = document.getElementById('theme-icon');
            const themeLabel = document.getElementById('theme-label');
            const themeKnob = document.getElementById('theme-knob');
            const themeSwitch = document.getElementById('theme-switch');

            if (theme === 'dark') {
                body.classList.add('admin-dark-theme');
                if (themeLabel) themeLabel.textContent = 'Mode Terang';
                if (themeIcon) themeIcon.setAttribute('data-lucide', 'sun');
                if (themeKnob) {
                    themeKnob.classList.add('translate-x-4', 'bg-[#f97316]');
                    themeKnob.classList.remove('bg-stone-300');
                }
                if (themeSwitch) {
                    themeSwitch.classList.add('bg-orange-950');
                    themeSwitch.classList.remove('bg-stone-700');
                }
            } else {
                body.classList.remove('admin-dark-theme');
                if (themeLabel) themeLabel.textContent = 'Mode Gelap';
                if (themeIcon) themeIcon.setAttribute('data-lucide', 'moon');
                if (themeKnob) {
                    themeKnob.classList.remove('translate-x-4', 'bg-[#f97316]');
                    themeKnob.classList.add('bg-stone-300');
                }
                if (themeSwitch) {
                    themeSwitch.classList.remove('bg-orange-950');
                    themeSwitch.classList.add('bg-stone-700');
                }
            }
            if (window.lucide) {
                lucide.createIcons();
            }
        }
    </script>

    @stack('scripts')
</body>
</html>
