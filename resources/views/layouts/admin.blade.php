<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="min-h-full bg-stone-100">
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

    <!-- Prevent Dark Mode & Sidebar State FOUC before first paint -->
    <script>
        (function () {
            try {
                if (localStorage.getItem('admin_theme') === 'dark') {
                    document.documentElement.classList.add('dark', 'admin-dark-theme');
                }
                if (window.innerWidth >= 1024 && localStorage.getItem('admin_sidebar_collapsed') === 'true') {
                    document.documentElement.classList.add('admin-sidebar-collapsed');
                }
            } catch (e) {}
        })();
    </script>

    <!-- Vite Assets -->
    @vite(['resources/css/app.css', 'resources/js/app.js'])

    @stack('styles')

    <style>
        html.admin-dark-theme,
        html.admin-dark-theme body,
        body.admin-dark-theme {
            background-color: #0d1322 !important;
            color: #f1f5f9 !important;
        }
        html.admin-dark-theme header,
        body.admin-dark-theme header {
            background-color: #131b2e !important;
            border-color: #1e293b !important;
        }
        html.admin-dark-theme header h1,
        body.admin-dark-theme header h1 {
            color: #f8fafc !important;
        }
        html.admin-dark-theme header p,
        body.admin-dark-theme header p {
            color: #94a3b8 !important;
        }
        html.admin-dark-theme .admin-footer-bar,
        body.admin-dark-theme .admin-footer-bar {
            background-color: #131b2e !important;
            border-color: #1e293b !important;
            color: #94a3b8 !important;
        }
        html.admin-dark-theme .bg-\[\#FCFAF6\],
        html.admin-dark-theme .bg-white,
        body.admin-dark-theme .bg-\[\#FCFAF6\],
        body.admin-dark-theme .bg-white {
            background-color: #162035 !important;
            border-color: #243254 !important;
            color: #f8fafc !important;
        }
        html.admin-dark-theme .text-\[\#2D2E31\],
        html.admin-dark-theme .text-\[\#131b2e\],
        html.admin-dark-theme .text-slate-800,
        html.admin-dark-theme .text-stone-800,
        html.admin-dark-theme .text-stone-900,
        body.admin-dark-theme .text-\[\#2D2E31\],
        body.admin-dark-theme .text-\[\#131b2e\],
        body.admin-dark-theme .text-slate-800,
        body.admin-dark-theme .text-stone-800,
        body.admin-dark-theme .text-stone-900 {
            color: #f8fafc !important;
        }
        html.admin-dark-theme .text-stone-700,
        body.admin-dark-theme .text-stone-700 {
            color: #cbd5e1 !important;
        }
        html.admin-dark-theme .text-\[\#6A6C70\],
        html.admin-dark-theme .text-\[\#8C8E92\],
        html.admin-dark-theme .text-stone-400,
        html.admin-dark-theme .text-stone-500,
        html.admin-dark-theme .text-stone-600,
        body.admin-dark-theme .text-\[\#6A6C70\],
        body.admin-dark-theme .text-\[\#8C8E92\],
        body.admin-dark-theme .text-stone-400,
        body.admin-dark-theme .text-stone-500,
        body.admin-dark-theme .text-stone-600 {
            color: #94a3b8 !important;
        }
        html.admin-dark-theme thead,
        html.admin-dark-theme .bg-stone-50\/40,
        html.admin-dark-theme .bg-stone-50\/50,
        html.admin-dark-theme .bg-stone-50\/70,
        body.admin-dark-theme thead,
        body.admin-dark-theme .bg-stone-50\/40,
        body.admin-dark-theme .bg-stone-50\/50,
        body.admin-dark-theme .bg-stone-50\/70 {
            background-color: #111827 !important;
            border-color: #243254 !important;
        }
        html.admin-dark-theme tbody tr:hover,
        html.admin-dark-theme .hover\:bg-\[\#F2EFE9\]:hover,
        html.admin-dark-theme .hover\:bg-\[\#E5E4DE\]:hover,
        body.admin-dark-theme tbody tr:hover,
        body.admin-dark-theme .hover\:bg-\[\#F2EFE9\]:hover,
        body.admin-dark-theme .hover\:bg-\[\#E5E4DE\]:hover {
            background-color: #1c2742 !important;
        }
        html.admin-dark-theme .bg-\[\#F7F6F2\],
        html.admin-dark-theme .bg-stone-50,
        body.admin-dark-theme .bg-\[\#F7F6F2\],
        body.admin-dark-theme .bg-stone-50 {
            background-color: #111827 !important;
            border-color: #243254 !important;
        }
        html.admin-dark-theme .bg-\[\#EFEFEA\],
        html.admin-dark-theme .bg-stone-100,
        body.admin-dark-theme .bg-\[\#EFEFEA\],
        body.admin-dark-theme .bg-stone-100 {
            background-color: #1e293b !important;
            border-color: #334155 !important;
            color: #e2e8f0 !important;
        }
        html.admin-dark-theme .divide-\[\#EAE8E1\] > :not(:last-child),
        html.admin-dark-theme .divide-\[\#E8E6DF\] > :not(:last-child),
        html.admin-dark-theme .divide-stone-100 > :not(:last-child),
        body.admin-dark-theme .divide-\[\#EAE8E1\] > :not(:last-child),
        body.admin-dark-theme .divide-\[\#E8E6DF\] > :not(:last-child),
        body.admin-dark-theme .divide-stone-100 > :not(:last-child) {
            border-color: #243254 !important;
        }
        html.admin-dark-theme .border-\[\#E2E0D8\],
        html.admin-dark-theme .border-\[\#EAE8E1\],
        html.admin-dark-theme .border-\[\#E8E6DF\],
        html.admin-dark-theme .border-stone-100,
        html.admin-dark-theme .border-stone-200,
        html.admin-dark-theme .border-stone-200\/90,
        html.admin-dark-theme .border-stone-200\/80,
        html.admin-dark-theme .border-stone-200\/60,
        body.admin-dark-theme .border-\[\#E2E0D8\],
        body.admin-dark-theme .border-\[\#EAE8E1\],
        body.admin-dark-theme .border-\[\#E8E6DF\],
        body.admin-dark-theme .border-stone-100,
        body.admin-dark-theme .border-stone-200,
        body.admin-dark-theme .border-stone-200\/90,
        body.admin-dark-theme .border-stone-200\/80,
        body.admin-dark-theme .border-stone-200\/60 {
            border-color: #243254 !important;
        }
        html.admin-dark-theme input:not([type="checkbox"]):not([type="radio"]),
        html.admin-dark-theme select,
        html.admin-dark-theme textarea,
        body.admin-dark-theme input:not([type="checkbox"]):not([type="radio"]),
        body.admin-dark-theme select,
        body.admin-dark-theme textarea {
            background-color: #0f172a !important;
            border-color: #334155 !important;
            color: #f8fafc !important;
            color-scheme: dark;
        }
        html.admin-dark-theme input::placeholder,
        html.admin-dark-theme textarea::placeholder,
        body.admin-dark-theme input::placeholder,
        body.admin-dark-theme textarea::placeholder {
            color: #64748b !important;
        }
        html.admin-dark-theme .bg-amber-50\/40,
        html.admin-dark-theme .bg-amber-50\/30,
        html.admin-dark-theme .bg-orange-50\/50,
        html.admin-dark-theme .bg-orange-50\/40,
        body.admin-dark-theme .bg-amber-50\/40,
        body.admin-dark-theme .bg-amber-50\/30,
        body.admin-dark-theme .bg-orange-50\/50,
        body.admin-dark-theme .bg-orange-50\/40 {
            background-color: rgba(249, 115, 22, 0.1) !important;
            border-color: rgba(249, 115, 22, 0.28) !important;
        }
        html.admin-dark-theme .ring-\[\#EFEFEA\],
        body.admin-dark-theme .ring-\[\#EFEFEA\] {
            --tw-ring-color: #131b2e !important;
        }

        /* Sidebar Independent Scrollbar & Desktop Collapse */
        .admin-sidebar-scroll {
            scrollbar-width: thin;
            scrollbar-color: rgba(148, 163, 184, 0.35) transparent;
        }
        .admin-sidebar-scroll::-webkit-scrollbar {
            width: 6px;
        }
        .admin-sidebar-scroll::-webkit-scrollbar-track {
            background: transparent;
        }
        .admin-sidebar-scroll::-webkit-scrollbar-thumb {
            background-color: rgba(148, 163, 184, 0.3);
            border-radius: 9999px;
        }
        .admin-sidebar-scroll::-webkit-scrollbar-thumb:hover {
            background-color: rgba(249, 115, 22, 0.65);
        }

        @media (min-width: 1024px) {
            html.admin-sidebar-collapsed #admin-sidebar {
                margin-left: -16rem;
                transform: translateX(-100%);
                pointer-events: none;
            }
        }

        /* Print Stylesheet for Clean Report & PDF Generation */
        @media print {
            @page {
                size: auto;
                margin: 10mm 12mm;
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

            html.admin-dark-theme,
            html.admin-dark-theme body,
            body.admin-dark-theme,
            html.admin-dark-theme .bg-white,
            body.admin-dark-theme .bg-white,
            html.admin-dark-theme .bg-\[\#FCFAF6\],
            body.admin-dark-theme .bg-\[\#FCFAF6\] {
                background-color: #ffffff !important;
                color: #111827 !important;
                border-color: #e7e5e4 !important;
            }

            html.admin-dark-theme .bg-stone-50,
            html.admin-dark-theme .bg-stone-100,
            html.admin-dark-theme thead,
            body.admin-dark-theme .bg-stone-50,
            body.admin-dark-theme .bg-stone-100,
            body.admin-dark-theme thead {
                background-color: #f5f5f4 !important;
                border-color: #e7e5e4 !important;
            }

            html.admin-dark-theme .text-\[\#131b2e\],
            html.admin-dark-theme .text-slate-800,
            html.admin-dark-theme .text-stone-800,
            html.admin-dark-theme .text-stone-900,
            body.admin-dark-theme .text-\[\#131b2e\],
            body.admin-dark-theme .text-slate-800,
            body.admin-dark-theme .text-stone-800,
            body.admin-dark-theme .text-stone-900 {
                color: #111827 !important;
            }

            #admin-sidebar,
            #sidebar-backdrop,
            #adminDialogModal,
            header,
            footer,
            .print\:hidden {
                display: none !important;
            }

            .h-full,
            .min-h-screen,
            .overflow-hidden,
            .overflow-x-clip,
            .overflow-y-auto,
            .min-h-0 {
                height: auto !important;
                min-height: 0 !important;
                overflow: visible !important;
                max-height: none !important;
            }

            .admin-layout-shell,
            .admin-main-column {
                display: block !important;
                height: auto !important;
                min-height: 0 !important;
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
<body class="min-h-screen font-sans antialiased text-[#2D2E31] selection:bg-[#D95D28] selection:text-white bg-[#F7F6F2]">

    <div class="admin-layout-shell min-h-screen flex overflow-x-clip">
        
        <!-- Mobile Sidebar Backdrop Overlay -->
        <div id="sidebar-backdrop" 
             onclick="toggleSidebar()" 
             class="fixed inset-0 bg-[#2D2E31]/40 backdrop-blur-xs z-40 hidden lg:hidden transition-opacity duration-300 print:hidden">
        </div>

        <!-- Sidebar Navigation (Collapsible on Desktop & Mobile) -->
        <aside id="admin-sidebar" 
               class="fixed inset-y-0 left-0 z-50 w-64 h-dvh lg:h-screen bg-[#131b2e] text-white flex flex-col overflow-hidden transition-[margin,transform] duration-300 ease-in-out -translate-x-full lg:translate-x-0 lg:inset-auto lg:sticky lg:top-0 lg:shrink-0 shadow-2xl lg:shadow-none border-r border-stone-800 print:hidden">
            
            <!-- Brand Logo & Header with Brand Orange Background -->
            <div class="relative h-20 flex items-center justify-center px-4 sm:px-5 bg-gradient-to-r from-[#ea580c] via-[#f97316] to-[#ea580c] border-b border-orange-600/40 shadow-xs shrink-0">
                <a href="{{ route('admin.dashboard') }}" class="flex items-center justify-center group" title="MEOW Pet Shop n Care Purwokerto">
                    <img src="{{ asset('images/logo-horizontal.png') }}" 
                         alt="MEOW Pet Shop n Care Purwokerto" 
                         class="h-10 sm:h-11 w-auto max-w-[185px] object-contain transition-transform duration-300 group-hover:scale-105 drop-shadow-xs">
                </a>
                <button type="button"
                        onclick="toggleSidebar()"
                        class="lg:hidden absolute right-3 top-1/2 -translate-y-1/2 p-2 rounded-xl text-white/90 hover:text-white hover:bg-black/15 transition-colors cursor-pointer"
                        aria-label="Tutup Sidebar">
                    <i data-lucide="x" class="w-5 h-5"></i>
                </button>
            </div>

            <!-- Navigation Links -->
            <div class="admin-sidebar-scroll flex-1 min-h-0 overflow-y-auto overscroll-contain px-3 py-4 space-y-4 text-sm">
                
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

                @php
                    $isStaffSidebar = auth()->check() && auth()->user()->isStaff();
                @endphp

                @unless($isStaffSidebar)
                <!-- Group 3: Master Data -->
                <div class="space-y-1">
                    <p class="px-3 text-[11px] font-extrabold uppercase tracking-wider text-stone-400 mb-2">Master Data</p>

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

                    <a href="{{ route('admin.hotel-rooms.index') }}" 
                       class="flex items-center gap-3 px-3.5 py-2.5 rounded-xl font-medium transition-all {{ request()->routeIs('admin.hotel-rooms*') ? 'bg-[#f97316] text-white font-bold shadow-md shadow-orange-500/20' : 'text-stone-300 hover:bg-stone-800/60 hover:text-white' }}">
                        <i data-lucide="hotel" class="w-5 h-5"></i>
                        <span>Kandang Penitipan</span>
                    </a>

                    @if (!auth()->check() || auth()->user()->isSuperAdmin() || auth()->user()->role === 'admin')
                    <a href="{{ route('admin.customers.index') }}" 
                       class="flex items-center gap-3 px-3.5 py-2.5 rounded-xl font-medium transition-all {{ request()->routeIs('admin.customers*') ? 'bg-[#f97316] text-white font-bold shadow-md shadow-orange-500/20' : 'text-stone-300 hover:bg-stone-800/60 hover:text-white' }}">
                        <i data-lucide="paw-print" class="w-5 h-5"></i>
                        <span>Pelanggan & Anabul</span>
                    </a>
                    @endif
                </div>

                <!-- Group 4: Konten Website -->
                <div class="space-y-1">
                    <p class="px-3 text-[11px] font-extrabold uppercase tracking-wider text-stone-400 mb-2">Konten Website</p>

                    <a href="{{ route('admin.blogs.index') }}" 
                       class="flex items-center gap-3 px-3.5 py-2.5 rounded-xl font-medium transition-all {{ request()->routeIs('admin.blogs*') ? 'bg-[#f97316] text-white font-bold shadow-md shadow-orange-500/20' : 'text-stone-300 hover:bg-stone-800/60 hover:text-white' }}">
                        <i data-lucide="file-text" class="w-5 h-5"></i>
                        <span>Kelola Blog</span>
                    </a>

                    <a href="{{ route('admin.content.index') }}" 
                       class="flex items-center gap-3 px-3.5 py-2.5 rounded-xl font-medium transition-all {{ request()->routeIs('admin.content*') ? 'bg-[#f97316] text-white font-bold shadow-md shadow-orange-500/20' : 'text-stone-300 hover:bg-stone-800/60 hover:text-white' }}">
                        <i data-lucide="layout-template" class="w-5 h-5"></i>
                        <span>Kelola Halaman</span>
                    </a>
                </div>

                <!-- Group 5: Laporan -->
                <div class="space-y-1">
                    <p class="px-3 text-[11px] font-extrabold uppercase tracking-wider text-stone-400 mb-2">Laporan</p>

                    <a href="{{ route('admin.reports.index') }}" 
                       class="flex items-center gap-3 px-3.5 py-2.5 rounded-xl font-medium transition-all {{ request()->routeIs('admin.reports*') ? 'bg-[#f97316] text-white font-bold shadow-md shadow-orange-500/20' : 'text-stone-300 hover:bg-stone-800/60 hover:text-white' }}">
                        <i data-lucide="bar-chart-3" class="w-5 h-5"></i>
                        <span>Laporan & Omzet</span>
                    </a>
                </div>
                @endunless

                <!-- Group 6: Pengaturan & Sistem -->
                <div class="space-y-1 pt-2 border-t border-stone-800/70">
                    <p class="px-3 text-[11px] font-extrabold uppercase tracking-wider text-stone-400 mb-2">Pengaturan & Sistem</p>

                    @if (!auth()->check() || (auth()->check() && auth()->user()->isSuperAdmin()))
                    <a href="{{ route('admin.users.index') }}" 
                       class="flex items-center gap-3 px-3.5 py-2.5 rounded-xl font-medium transition-all {{ request()->routeIs('admin.users*') ? 'bg-[#f97316] text-white font-bold shadow-md shadow-orange-500/20' : 'text-stone-300 hover:bg-stone-800/60 hover:text-white' }}">
                        <i data-lucide="users" class="w-5 h-5"></i>
                        <span>Kelola Akun</span>
                    </a>
                    @endif

                    <!-- 1. Pengaturan (Pengaturan Akun: Profil, Biodata, Password) -->
                    <a href="{{ route('admin.settings.index') }}" 
                       class="flex items-center gap-3 px-3.5 py-2.5 rounded-xl font-medium transition-all {{ request()->routeIs('admin.settings*') ? 'bg-[#f97316] text-white font-bold shadow-md shadow-orange-500/20' : 'text-stone-300 hover:bg-stone-800/60 hover:text-white' }}"
                       title="Pengaturan Akun, Foto Profil, Biodata & Kata Sandi">
                        <i data-lucide="settings" class="w-5 h-5"></i>
                        <span>Pengaturan</span>
                    </a>

                    <!-- 2. Lihat Website -->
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
        <div class="admin-main-column flex-1 min-w-0 min-h-screen flex flex-col transition-all duration-300">
            
            <!-- Topbar Header -->
            <header class="h-20 shrink-0 bg-[#EFEFEA] border-b border-[#E2E0D8] sticky top-0 z-30 flex items-center justify-between px-4 sm:px-6 lg:px-8 shadow-xs print:hidden">
                
                <!-- Left: Single Hamburger Toggle & Page Title / Breadcrumbs -->
                <div class="flex items-center gap-2.5 sm:gap-4 min-w-0 flex-1 pr-2">
                    <button type="button" 
                            id="admin-sidebar-toggle"
                            onclick="toggleSidebar()" 
                            class="p-2.5 rounded-xl text-[#6A6C70] hover:text-[#2D2E31] hover:bg-[#E5E4DE] transition-colors focus:outline-none cursor-pointer shrink-0"
                            aria-label="Buka/Tutup Navigasi"
                            aria-controls="admin-sidebar"
                            aria-expanded="true"
                            title="Buka / Sembunyikan Sidebar">
                        <i data-lucide="menu" class="w-6 h-6"></i>
                    </button>

                    <div class="min-w-0">
                        <h1 class="text-base sm:text-xl font-extrabold text-[#2D2E31] tracking-tight truncate">
                            @yield('page_title', 'Dashboard')
                        </h1>
                        <p class="hidden sm:block text-xs text-[#6A6C70] font-medium truncate">
                            @yield('page_subtitle', 'Sistem Manajemen Toko & Klinik MEOW Pet Shop')
                        </p>
                    </div>
                </div>

                <!-- Right: Theme Toggle, Notifications & Profile -->
                <div class="flex items-center gap-1.5 sm:gap-2.5 shrink-0">

                    <!-- Dark / Light Mode Toggle -->
                    <button type="button"
                            id="theme-toggle-btn"
                            onclick="toggleThemeMode()"
                            aria-label="Ganti ke Mode Gelap"
                            title="Ganti ke Mode Gelap"
                            class="p-2.5 rounded-xl text-[#6A6C70] hover:text-[#2D2E31] hover:bg-[#E5E4DE] transition-colors cursor-pointer flex items-center justify-center">
                        <span id="theme-icon-sun"><i data-lucide="sun" class="w-5 h-5"></i></span>
                        <span id="theme-icon-moon" class="hidden"><i data-lucide="moon" class="w-5 h-5"></i></span>
                    </button>
                    
                    <!-- Dynamic Notification Bell Dropdown -->
                    @php
                        $notifCount = (int) ($adminNotificationCount ?? 0);
                        $notifList = $adminNotifications ?? collect();
                    @endphp
                    <div class="relative">
                        <button type="button" 
                                id="admin-notification-btn"
                                onclick="toggleNotificationMenu()"
                                aria-label="Notifikasi Operasional"
                                class="relative p-2.5 rounded-xl text-[#6A6C70] hover:text-[#2D2E31] hover:bg-[#E5E4DE] transition-colors cursor-pointer">
                            <i data-lucide="bell" class="w-5 h-5"></i>
                            @if($notifCount > 0)
                                <span id="admin-notification-badge"
                                      class="absolute -top-0.5 -right-0.5 min-w-[18px] h-[18px] px-1 rounded-full bg-rose-600 text-white text-[10px] font-extrabold leading-none flex items-center justify-center ring-2 ring-[#EFEFEA]">
                                    {{ $notifCount > 99 ? '99+' : $notifCount }}
                                </span>
                            @endif
                        </button>

                        <div id="notification-menu" 
                             class="hidden absolute right-0 mt-2 w-80 sm:w-96 bg-[#FCFAF6] rounded-2xl shadow-xl border border-[#E2E0D8] py-3 z-50">
                            <div class="px-4 py-2 border-b border-[#E8E6DF] flex items-center justify-between gap-2">
                                <span class="font-bold text-xs text-[#2D2E31]">Notifikasi Operasional</span>
                                @if($notifCount > 0)
                                    <span class="text-[10px] text-[#D95D28] font-bold bg-orange-50 px-2 py-0.5 rounded-full whitespace-nowrap">
                                        {{ $notifCount }} Perlu Tindak Lanjut
                                    </span>
                                @else
                                    <span class="text-[10px] text-emerald-700 font-bold bg-emerald-50 px-2 py-0.5 rounded-full whitespace-nowrap">
                                        Terkendali
                                    </span>
                                @endif
                            </div>

                            @if($notifCount > 0)
                                <div class="px-4 py-2 border-b border-[#E8E6DF] flex flex-wrap items-center gap-1.5 text-[10px] font-bold">
                                    @if(($adminAttentionOrdersCount ?? 0) > 0)
                                        <a href="{{ route('admin.orders.index') }}" class="px-2 py-1 rounded-lg bg-amber-50 text-amber-800 border border-amber-200 hover:bg-amber-100 transition-colors">
                                            Transaksi Produk ({{ $adminAttentionOrdersCount }})
                                        </a>
                                    @endif
                                    @if(($adminPendingBookingsCount ?? 0) > 0)
                                        <a href="{{ route('admin.bookings.index', ['status' => 'pending']) }}" class="px-2 py-1 rounded-lg bg-sky-50 text-sky-800 border border-sky-200 hover:bg-sky-100 transition-colors">
                                            Transaksi Layanan ({{ $adminPendingBookingsCount }})
                                        </a>
                                    @endif
                                    @if(($adminLowStockCount ?? 0) > 0)
                                        <a href="{{ route('admin.products.index') }}" class="px-2 py-1 rounded-lg bg-rose-50 text-rose-800 border border-rose-200 hover:bg-rose-100 transition-colors">
                                            Katalog Produk ({{ $adminLowStockCount }})
                                        </a>
                                    @endif
                                </div>

                                <div class="divide-y divide-[#E8E6DF] max-h-72 overflow-y-auto">
                                    @foreach($notifList as $notif)
                                        <a href="{{ $notif['url'] }}" class="flex items-start gap-3 p-3.5 hover:bg-[#F2EFE9] transition-colors">
                                            <div class="w-8 h-8 rounded-full {{ $notif['icon_class'] }} flex items-center justify-center shrink-0 mt-0.5">
                                                <i data-lucide="{{ $notif['icon'] }}" class="w-4 h-4"></i>
                                            </div>
                                            <div class="text-xs min-w-0 flex-1">
                                                <div class="flex items-center justify-between gap-2">
                                                    <p class="font-bold text-[#2D2E31] truncate">{{ $notif['title'] }}</p>
                                                    <span class="px-1.5 py-0.5 rounded-full text-[10px] font-black bg-[#EFEFEA] text-[#2D2E31] shrink-0">{{ $notif['count'] }}</span>
                                                </div>
                                                <p class="text-[#6A6C70] text-[11px] mt-0.5">{{ $notif['subtitle'] }}</p>
                                                <p class="text-[10px] font-bold text-[#D95D28] mt-1">{{ $notif['target_label'] }}</p>
                                            </div>
                                        </a>
                                    @endforeach
                                </div>
                            @else
                                <div class="px-5 py-7 text-center space-y-2">
                                    <div class="w-10 h-10 rounded-full bg-emerald-50 text-emerald-600 flex items-center justify-center mx-auto">
                                        <i data-lucide="check-circle-2" class="w-5 h-5"></i>
                                    </div>
                                    <p class="text-xs font-medium text-[#6A6C70]">
                                        Semua operasional terkendali, tidak ada notifikasi baru.
                                    </p>
                                </div>
                            @endif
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
            <footer class="mt-auto pt-8 shrink-0 print:hidden">
                <div class="admin-footer-bar bg-[#EFEFEA] border-t border-[#E2E0D8] px-6 py-4 text-center sm:text-left text-xs text-[#6A6C70]">
                    <p>© {{ date('Y') }} <strong>MEOW Pet Shop n Care Purwokerto</strong>. Hak cipta dilindungi.</p>
                </div>
            </footer>

        </div>

    </div>

    <!-- Scripts -->
    <script>
        function syncSidebarAria() {
            const btn = document.getElementById('admin-sidebar-toggle');
            const sidebar = document.getElementById('admin-sidebar');
            if (!btn || !sidebar) return;

            const isDesktop = window.innerWidth >= 1024;
            const expanded = isDesktop
                ? !document.documentElement.classList.contains('admin-sidebar-collapsed')
                : !sidebar.classList.contains('-translate-x-full');

            btn.setAttribute('aria-expanded', expanded ? 'true' : 'false');
        }

        function toggleSidebar() {
            const sidebar = document.getElementById('admin-sidebar');
            const backdrop = document.getElementById('sidebar-backdrop');
            const isMobile = window.innerWidth < 1024;
            
            if (isMobile) {
                if (sidebar.classList.contains('-translate-x-full')) {
                    sidebar.classList.remove('-translate-x-full');
                    if (backdrop) backdrop.classList.remove('hidden');
                } else {
                    sidebar.classList.add('-translate-x-full');
                    if (backdrop) backdrop.classList.add('hidden');
                }
            } else {
                const isCollapsed = document.documentElement.classList.toggle('admin-sidebar-collapsed');
                localStorage.setItem('admin_sidebar_collapsed', isCollapsed ? 'true' : 'false');
            }
            syncSidebarAria();
        }

        window.addEventListener('resize', function () {
            const sidebar = document.getElementById('admin-sidebar');
            const backdrop = document.getElementById('sidebar-backdrop');
            if (window.innerWidth >= 1024) {
                if (sidebar) sidebar.classList.add('-translate-x-full');
                if (backdrop) backdrop.classList.add('hidden');
                if (localStorage.getItem('admin_sidebar_collapsed') === 'true') {
                    document.documentElement.classList.add('admin-sidebar-collapsed');
                }
            } else {
                document.documentElement.classList.remove('admin-sidebar-collapsed');
            }
            syncSidebarAria();
        });

        document.addEventListener('keydown', function (event) {
            if (event.key === 'Escape' && window.innerWidth < 1024) {
                const sidebar = document.getElementById('admin-sidebar');
                const backdrop = document.getElementById('sidebar-backdrop');
                if (sidebar && !sidebar.classList.contains('-translate-x-full')) {
                    sidebar.classList.add('-translate-x-full');
                    if (backdrop) backdrop.classList.add('hidden');
                    syncSidebarAria();
                }
            }
        });

        // Apply saved desktop sidebar state & theme on page load
        document.addEventListener('DOMContentLoaded', function() {
            if (window.innerWidth >= 1024 && localStorage.getItem('admin_sidebar_collapsed') === 'true') {
                document.documentElement.classList.add('admin-sidebar-collapsed');
            }
            syncSidebarAria();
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
            const root = document.documentElement;
            const body = document.body;
            const themeToggleBtn = document.getElementById('theme-toggle-btn');
            const sunIcon = document.getElementById('theme-icon-sun');
            const moonIcon = document.getElementById('theme-icon-moon');

            if (theme === 'dark') {
                root.classList.add('dark', 'admin-dark-theme');
                body.classList.add('admin-dark-theme');
                if (sunIcon) sunIcon.classList.add('hidden');
                if (moonIcon) moonIcon.classList.remove('hidden');
                if (themeToggleBtn) {
                    themeToggleBtn.setAttribute('aria-label', 'Ganti ke Mode Terang');
                    themeToggleBtn.setAttribute('title', 'Ganti ke Mode Terang');
                }
            } else {
                root.classList.remove('dark', 'admin-dark-theme');
                body.classList.remove('admin-dark-theme');
                if (sunIcon) sunIcon.classList.remove('hidden');
                if (moonIcon) moonIcon.classList.add('hidden');
                if (themeToggleBtn) {
                    themeToggleBtn.setAttribute('aria-label', 'Ganti ke Mode Gelap');
                    themeToggleBtn.setAttribute('title', 'Ganti ke Mode Gelap');
                }
            }
        }
    </script>

    <!-- Global Admin Confirmation & Alert Dialog -->
    <div id="adminDialogModal"
         class="fixed inset-0 z-[100] hidden flex items-center justify-center p-4"
         role="dialog"
         aria-modal="true"
         aria-labelledby="admin-dialog-title"
         aria-describedby="admin-dialog-message">
        <div id="admin-dialog-backdrop"
             class="fixed inset-0 bg-[#131b2e]/60 backdrop-blur-xs"></div>
        <div id="admin-dialog-panel"
             class="relative z-10 w-full max-w-sm bg-white rounded-3xl border border-stone-200 shadow-2xl p-6 text-center space-y-4">
            <div id="admin-dialog-icon-wrap"
                 class="w-12 h-12 rounded-2xl mx-auto flex items-center justify-center shrink-0"></div>
            <div class="space-y-1.5">
                <h3 id="admin-dialog-title" class="text-base font-extrabold text-[#131b2e] leading-snug"></h3>
                <p id="admin-dialog-message" class="text-xs text-stone-500 leading-relaxed whitespace-pre-line"></p>
            </div>
            <div class="flex items-center justify-center gap-2.5 pt-1">
                <button type="button"
                        id="admin-dialog-cancel-btn"
                        class="flex-1 px-4 py-2.5 rounded-xl border border-stone-200 bg-stone-100 hover:bg-stone-200 text-stone-700 text-xs font-bold transition-colors cursor-pointer">
                    Batal
                </button>
                <button type="button"
                        id="admin-dialog-confirm-btn"
                        class="flex-1 px-4 py-2.5 rounded-xl text-white text-xs font-bold shadow-xs transition-colors cursor-pointer">
                    OK
                </button>
            </div>
        </div>
    </div>

    <script>
        (function () {
            const VARIANT_CONFIG = {
                danger: {
                    iconBg: 'bg-rose-50 text-rose-600 border border-rose-200/70',
                    btn: 'bg-rose-600 hover:bg-rose-700',
                    svg: '<svg class="w-6 h-6" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="m21.73 18-8-14a2 2 0 0 0-3.48 0l-8 14A2 2 0 0 0 4 21h16a2 2 0 0 0 1.73-3Z"/><path d="M12 9v4"/><path d="M12 17h.01"/></svg>',
                },
                success: {
                    iconBg: 'bg-emerald-50 text-emerald-600 border border-emerald-200/70',
                    btn: 'bg-emerald-600 hover:bg-emerald-700',
                    svg: '<svg class="w-6 h-6" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="10"/><path d="m9 12 2 2 4-4"/></svg>',
                },
                warning: {
                    iconBg: 'bg-amber-50 text-amber-600 border border-amber-200/70',
                    btn: 'bg-amber-600 hover:bg-amber-700',
                    svg: '<svg class="w-6 h-6" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="10"/><path d="M12 8v4"/><path d="M12 16h.01"/></svg>',
                },
                primary: {
                    iconBg: 'bg-orange-50 text-[#f97316] border border-orange-200/70',
                    btn: 'bg-[#f97316] hover:bg-[#ea580c]',
                    svg: '<svg class="w-6 h-6" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="10"/><path d="M12 16v-4"/><path d="M12 8h.01"/></svg>',
                },
            };

            const modal = document.getElementById('adminDialogModal');
            const backdrop = document.getElementById('admin-dialog-backdrop');
            const panel = document.getElementById('admin-dialog-panel');
            const iconWrap = document.getElementById('admin-dialog-icon-wrap');
            const titleEl = document.getElementById('admin-dialog-title');
            const messageEl = document.getElementById('admin-dialog-message');
            const cancelBtn = document.getElementById('admin-dialog-cancel-btn');
            const confirmBtn = document.getElementById('admin-dialog-confirm-btn');

            let activeResolve = null;
            let closeTimer = null;
            let lastFocusedEl = null;

            function finishDialog(result) {
                if (!modal || modal.classList.contains('hidden')) return;
                const resolver = activeResolve;
                activeResolve = null;

                backdrop.classList.remove('modal-backdrop-in');
                panel.classList.remove('modal-panel-in');
                backdrop.classList.add('modal-backdrop-out');
                panel.classList.add('modal-panel-out');

                clearTimeout(closeTimer);
                closeTimer = setTimeout(function () {
                    modal.classList.add('hidden');
                    backdrop.classList.remove('modal-backdrop-out');
                    panel.classList.remove('modal-panel-out');
                    if (lastFocusedEl && typeof lastFocusedEl.focus === 'function') {
                        lastFocusedEl.focus();
                    }
                    lastFocusedEl = null;
                    if (typeof resolver === 'function') resolver(result);
                }, 140);
            }

            function openDialog(opts, isAlert) {
                if (!modal) {
                    return Promise.resolve(isAlert ? undefined : true);
                }
                if (activeResolve) {
                    activeResolve(isAlert ? undefined : false);
                    activeResolve = null;
                }
                clearTimeout(closeTimer);
                lastFocusedEl = document.activeElement;

                const variant = VARIANT_CONFIG[opts.variant] || VARIANT_CONFIG.primary;
                iconWrap.className = 'w-12 h-12 rounded-2xl mx-auto flex items-center justify-center shrink-0 ' + variant.iconBg;
                iconWrap.innerHTML = variant.svg;

                titleEl.textContent = opts.title || (isAlert ? 'Informasi' : 'Konfirmasi Tindakan');
                messageEl.textContent = opts.message || '';

                cancelBtn.textContent = opts.cancelText || 'Batal';
                cancelBtn.classList.toggle('hidden', isAlert);

                confirmBtn.textContent = opts.confirmText || opts.okText || (isAlert ? 'Mengerti' : 'Ya, Lanjutkan');
                confirmBtn.className = (isAlert ? 'w-full' : 'flex-1') + ' px-4 py-2.5 rounded-xl text-white text-xs font-bold shadow-xs transition-colors cursor-pointer ' + variant.btn;

                backdrop.classList.remove('modal-backdrop-out');
                panel.classList.remove('modal-panel-out');
                modal.classList.remove('hidden');
                void panel.offsetWidth;
                backdrop.classList.add('modal-backdrop-in');
                panel.classList.add('modal-panel-in');

                setTimeout(function () {
                    if (!isAlert && opts.variant === 'danger') {
                        cancelBtn.focus();
                    } else {
                        confirmBtn.focus();
                    }
                }, 20);

                return new Promise(function (resolve) {
                    activeResolve = resolve;
                });
            }

            window.adminConfirm = function (options) {
                return openDialog(options || {}, false);
            };

            window.adminAlert = function (options) {
                return openDialog(options || {}, true);
            };

            window.adminConfirmForm = function (event, form, options) {
                if (event && typeof event.preventDefault === 'function') {
                    event.preventDefault();
                }
                window.adminConfirm(options).then(function (confirmed) {
                    if (confirmed && form && typeof form.submit === 'function') {
                        form.submit();
                    }
                });
                return false;
            };

            if (cancelBtn) {
                cancelBtn.addEventListener('click', function () { finishDialog(false); });
            }
            if (confirmBtn) {
                confirmBtn.addEventListener('click', function () { finishDialog(true); });
            }
            if (backdrop) {
                backdrop.addEventListener('click', function () { finishDialog(false); });
            }
            document.addEventListener('keydown', function (event) {
                if (event.key === 'Escape' && modal && !modal.classList.contains('hidden')) {
                    event.stopPropagation();
                    finishDialog(false);
                }
            });
        })();
    </script>

    @stack('scripts')
</body>
</html>
