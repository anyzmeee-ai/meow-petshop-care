@extends('layouts.admin')

@section('title', 'Dashboard Utama')
@section('page_title', 'Dashboard')
@section('page_subtitle', 'Pantau metrik penjualan produk, antrean booking layanan, dan kapasitas pet hotel hari ini.')

@section('content')
@php
    $isStaff = $isStaff ?? (auth()->check() && auth()->user()->isStaff());
@endphp
<div class="space-y-8">

    <!-- Key Statistics Cards (Dynamic from Database) -->
    <div class="grid grid-cols-2 {{ $isStaff ? 'lg:grid-cols-3' : 'lg:grid-cols-4' }} gap-3 sm:gap-5">
        
        @unless($isStaff)
        <!-- Card 1: Omzet Total -->
        <div class="bg-white rounded-2xl sm:rounded-3xl p-3.5 sm:p-6 border border-stone-200/90 shadow-xs hover:shadow-md transition-all group">
            <div class="flex items-start sm:items-center justify-between gap-2 mb-2.5 sm:mb-3.5">
                <span class="text-[10px] sm:text-[11px] font-bold text-stone-500 uppercase tracking-wider leading-tight">Total Pendapatan</span>
                <div class="w-8 h-8 sm:w-10 sm:h-10 rounded-xl sm:rounded-2xl bg-stone-100 text-stone-600 flex items-center justify-center border border-stone-200/60 shrink-0 group-hover:bg-orange-50 group-hover:text-[#f97316] group-hover:border-orange-200 transition-colors">
                    <i data-lucide="wallet" class="w-4 h-4 sm:w-5 sm:h-5"></i>
                </div>
            </div>
            <div class="space-y-1">
                <h3 class="text-base sm:text-2xl font-black text-[#131b2e] tracking-tight leading-tight break-words">Rp {{ number_format($totalRevenue ?? 0, 0, ',', '.') }}</h3>
                <p class="text-[10px] sm:text-xs font-medium text-stone-500 leading-snug">
                    Dari transaksi produk &amp; layanan lunas
                </p>
            </div>
        </div>
        @endunless

        <!-- Card 2: Booking Hari Ini -->
        <div class="bg-white rounded-2xl sm:rounded-3xl p-3.5 sm:p-6 border border-stone-200/90 shadow-xs hover:shadow-md transition-all group">
            <div class="flex items-start sm:items-center justify-between gap-2 mb-2.5 sm:mb-3.5">
                <span class="text-[10px] sm:text-[11px] font-bold text-stone-500 uppercase tracking-wider leading-tight">Booking Hari Ini</span>
                <div class="w-8 h-8 sm:w-10 sm:h-10 rounded-xl sm:rounded-2xl bg-stone-100 text-stone-600 flex items-center justify-center border border-stone-200/60 shrink-0 group-hover:bg-orange-50 group-hover:text-[#f97316] group-hover:border-orange-200 transition-colors">
                    <i data-lucide="calendar" class="w-4 h-4 sm:w-5 sm:h-5"></i>
                </div>
            </div>
            <div class="space-y-1">
                <h3 class="text-base sm:text-2xl font-black text-[#131b2e] tracking-tight leading-tight">{{ $todayBookingsCount ?? 0 }} Reservasi</h3>
                <p class="text-[10px] sm:text-xs text-stone-500 font-medium leading-snug">
                    <span class="font-semibold text-[#131b2e]">{{ $pendingBookingsCount ?? 0 }} Menunggu</span> • <span>{{ $confirmedBookingsCount ?? 0 }} Dikonfirmasi</span>
                </p>
            </div>
        </div>

        <!-- Card 3: Pesanan Produk -->
        <div class="bg-white rounded-2xl sm:rounded-3xl p-3.5 sm:p-6 border border-stone-200/90 shadow-xs hover:shadow-md transition-all group">
            <div class="flex items-start sm:items-center justify-between gap-2 mb-2.5 sm:mb-3.5">
                <span class="text-[10px] sm:text-[11px] font-bold text-stone-500 uppercase tracking-wider leading-tight">Pesanan Produk</span>
                <div class="w-8 h-8 sm:w-10 sm:h-10 rounded-xl sm:rounded-2xl bg-stone-100 text-stone-600 flex items-center justify-center border border-stone-200/60 shrink-0 group-hover:bg-orange-50 group-hover:text-[#f97316] group-hover:border-orange-200 transition-colors">
                    <i data-lucide="shopping-bag" class="w-4 h-4 sm:w-5 sm:h-5"></i>
                </div>
            </div>
            <div class="space-y-1">
                <h3 class="text-base sm:text-2xl font-black text-[#131b2e] tracking-tight leading-tight">{{ $totalOrdersCount ?? 0 }} Pesanan</h3>
                <p class="text-[10px] sm:text-xs text-stone-500 font-medium leading-snug">
                    <span class="font-semibold text-[#131b2e]">{{ $pendingOrdersCount ?? 0 }} Perlu Diproses</span>
                </p>
            </div>
        </div>

        <!-- Card 4: Stok Kritis Alert -->
        <div class="bg-white rounded-2xl sm:rounded-3xl p-3.5 sm:p-6 border border-stone-200/90 shadow-xs hover:shadow-md transition-all group">
            <div class="flex items-start sm:items-center justify-between gap-2 mb-2.5 sm:mb-3.5">
                <span class="text-[10px] sm:text-[11px] font-bold text-stone-500 uppercase tracking-wider leading-tight">Peringatan Stok</span>
                <div class="w-8 h-8 sm:w-10 sm:h-10 rounded-xl sm:rounded-2xl bg-stone-100 text-stone-600 flex items-center justify-center border border-stone-200/60 shrink-0 group-hover:bg-orange-50 group-hover:text-[#f97316] group-hover:border-orange-200 transition-colors">
                    <i data-lucide="alert-triangle" class="w-4 h-4 sm:w-5 sm:h-5"></i>
                </div>
            </div>
            <div class="space-y-1">
                <h3 class="text-base sm:text-2xl font-black text-[#131b2e] tracking-tight leading-tight">{{ isset($lowStockProducts) ? $lowStockProducts->count() : 0 }} Produk</h3>
                @if(isset($lowStockProducts) && $lowStockProducts->count() > 0)
                    <p class="text-[10px] sm:text-xs text-amber-700 font-medium flex items-start sm:items-center gap-1 leading-snug">
                        <span class="w-1.5 h-1.5 rounded-full bg-amber-500 shrink-0 mt-1 sm:mt-0"></span>
                        <span>Stok &lt; {{ $lowStockThreshold ?? 5 }} pcs (perlu restock)</span>
                    </p>
                @else
                    <p class="text-[10px] sm:text-xs text-stone-500 font-medium leading-snug">
                        Semua stok aman
                    </p>
                @endif
            </div>
        </div>

    </div>

    <!-- Main Content Widgets Grid (3 Columns) -->
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6 items-stretch">
        
        <!-- Widget 1: Kapasitas Pet Hotel (Boarding Ber-AC) -->
        @php
            $roomsList = $hotelRooms ?? [];
            $totalRooms = (int) ($hotelTotalRooms ?? count($roomsList));
            $occupiedRooms = (int) ($hotelOccupiedCount ?? 0);
            $vacantRooms = (int) ($hotelVacantCount ?? max(0, $totalRooms - $occupiedRooms));
            $occupancyPct = (int) ($hotelOccupancyPercent ?? ($totalRooms > 0 ? round(($occupiedRooms / $totalRooms) * 100) : 0));
        @endphp
        <div class="bg-white rounded-3xl p-6 border border-stone-200/90 shadow-xs space-y-4">
            <div class="flex items-center justify-between gap-2">
                <h4 class="font-extrabold text-[#131b2e] text-sm flex items-center gap-2">
                    <i data-lucide="hotel" class="w-4 h-4 text-stone-500 shrink-0"></i>
                    <span>Okupansi Hotel Ber-AC</span>
                </h4>
                <span class="text-xs font-bold text-stone-700 tabular-nums whitespace-nowrap shrink-0">{{ $occupiedRooms }} / {{ $totalRooms }} Kandang</span>
            </div>

            <!-- Progress Bar -->
            <div class="space-y-1.5">
                <div class="w-full bg-stone-100 rounded-full h-2.5 overflow-hidden">
                    <div class="bg-[#f97316] h-2.5 rounded-full transition-all duration-500" style="width: {{ $occupancyPct }}%"></div>
                </div>
                <div class="flex items-center justify-between text-[11px] text-stone-500 font-medium">
                    <span>{{ $occupancyPct }}% Terisi</span>
                    <span class="text-[#131b2e] font-semibold">{{ $vacantRooms }} Kandang Kosong</span>
                </div>
            </div>

            <!-- Room Quick Badges -->
            <div class="grid grid-cols-2 sm:grid-cols-3 gap-2.5 pt-1">
                @foreach($roomsList as $room)
                @php
                    $isMaintenance = ($room['status'] ?? 'active') === 'maintenance';
                    $roomBoxClass = $isMaintenance
                        ? 'border-amber-200 bg-amber-50/40'
                        : ($room['occupied'] ? 'border-orange-200 bg-orange-50/40' : 'border-stone-200/80');
                    $roomTitle = $isMaintenance
                        ? $room['label'].' (Perawatan)'
                        : $room['label'].' ('.($room['occupied'] ? ($room['pet_name'] ?? 'Terisi') : 'Kosong').')';
                @endphp
                <div class="p-2.5 rounded-xl bg-stone-50 border {{ $roomBoxClass }} text-center"
                     title="{{ $roomTitle }}">
                    <span class="block text-xs font-bold text-[#131b2e] whitespace-nowrap">{{ $room['code'] }}</span>
                    <span class="inline-flex items-center justify-center gap-1 text-[10px] {{ $isMaintenance ? 'text-amber-700 font-semibold' : ($room['occupied'] ? 'text-[#f97316] font-semibold' : 'text-stone-500') }} whitespace-nowrap mt-1">
                        <span class="w-1.5 h-1.5 rounded-full {{ $isMaintenance ? 'bg-amber-500' : ($room['occupied'] ? 'bg-[#f97316]' : 'bg-emerald-500') }} shrink-0"></span>
                        {{ $isMaintenance ? 'Rawat' : ($room['occupied'] ? 'Terisi' : 'Kosong') }}
                    </span>
                </div>
                @endforeach
            </div>
        </div>

        <!-- Widget 2: Peringatan Stok Menipis (Dynamic) -->
        <div class="bg-white rounded-3xl p-6 border border-stone-200/90 shadow-xs h-full flex flex-col space-y-4">
            <div class="flex items-center justify-between">
                <h4 class="font-extrabold text-[#131b2e] text-sm flex items-center gap-2">
                    <i data-lucide="package" class="w-4 h-4 text-stone-500"></i>
                    <span>Produk Butuh Restock</span>
                </h4>
                @unless($isStaff)
                <a href="{{ route('admin.products.index') }}" class="text-[11px] font-bold text-stone-500 hover:text-[#f97316] transition-colors">
                    Kelola
                </a>
                @endunless
            </div>

            <div class="space-y-2.5">
                @forelse($lowStockProducts ?? [] as $prod)
                <div class="p-3 rounded-2xl bg-stone-50 border border-stone-200/80 flex items-center justify-between gap-3">
                    <div class="min-w-0">
                        <p class="text-xs font-bold text-[#131b2e] truncate">{{ $prod->name }}</p>
                        <p class="text-[10px] text-stone-500">{{ $prod->category->name ?? 'Produk' }}</p>
                    </div>
                    <span class="text-xs font-semibold text-amber-700 tabular-nums whitespace-nowrap shrink-0">
                        Sisa {{ $prod->stock }}
                    </span>
                </div>
                @empty
                <div class="p-4 rounded-2xl bg-stone-50 border border-stone-200/80 text-center flex items-center justify-center gap-2">
                    <i data-lucide="check-circle-2" class="w-4 h-4 text-emerald-600"></i>
                    <p class="text-xs font-medium text-stone-500">Semua produk stok aman!</p>
                </div>
                @endforelse
            </div>
        </div>

        <!-- Widget 3: Jadwal Dokter Jaga Hari Ini -->
        <div class="bg-white rounded-3xl p-6 border border-stone-200/90 shadow-xs h-full flex flex-col space-y-4">
            <div class="flex items-center justify-between">
                <h4 class="font-extrabold text-[#131b2e] text-sm flex items-center gap-2">
                    <i data-lucide="stethoscope" class="w-4 h-4 text-stone-500"></i>
                    <span>Dokter Hewan Jaga</span>
                </h4>
                <span class="text-xs font-semibold text-emerald-700 whitespace-nowrap">
                    Aktif
                </span>
            </div>

            <div class="flex items-center gap-3.5 p-3.5 rounded-2xl bg-stone-50 border border-stone-200/80">
                <div class="w-11 h-11 rounded-xl bg-stone-100 text-[#131b2e] border border-stone-200/70 flex items-center justify-center font-black text-sm shrink-0">
                    {{ config('store.lead_vet_initials', 'RP') }}
                </div>
                <div class="min-w-0">
                    <p class="text-xs font-bold text-[#131b2e]">{{ config('store.lead_vet_name', 'drh. Ratih Pangestika') }}</p>
                    <p class="text-[11px] text-stone-500 font-medium">{{ config('store.lead_vet_hours', 'Praktik: 13.00 - 20.00 WIB') }}</p>
                    <p class="text-[10px] text-stone-500 font-semibold mt-0.5">{{ $todayVetBookingsCount ?? 0 }} Pasien Terjadwal Hari Ini</p>
                </div>
            </div>
        </div>

    </div>

    <!-- Lower Dashboard Row: 7-Day Revenue Chart & Recent Activities -->
    <div class="grid grid-cols-1 xl:grid-cols-12 gap-6 items-stretch">

        @unless($isStaff)
        <!-- Left (7 cols): Grafik Pendapatan 7 Hari Terakhir -->
        <div class="xl:col-span-7 bg-white rounded-3xl p-6 border border-stone-200/90 shadow-xs space-y-5">
            <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3">
                <div class="min-w-0">
                    <h4 class="font-extrabold text-[#131b2e] text-sm flex items-center gap-2">
                        <i data-lucide="bar-chart-3" class="w-4 h-4 text-[#f97316] shrink-0"></i>
                        <span>Grafik Pendapatan 7 Hari Terakhir</span>
                    </h4>
                    <p class="text-[11px] text-stone-500 mt-0.5">Akumulasi omzet lunas harian dari penjualan produk dan layanan MEOW.</p>
                </div>
                <div class="flex items-center gap-2.5 self-start sm:self-center shrink-0">
                    <div class="px-3 py-1.5 rounded-2xl bg-stone-100 border border-stone-200/70 text-right shrink-0">
                        <span class="block text-[10px] font-bold text-stone-500 uppercase tracking-wider leading-none whitespace-nowrap">Total 7 Hari</span>
                        <span class="block text-xs font-black text-[#131b2e] mt-1 whitespace-nowrap tabular-nums">Rp {{ number_format($revenueSevenDayTotal ?? 0, 0, ',', '.') }}</span>
                    </div>
                    <a href="{{ route('admin.reports.index') }}" class="text-xs font-bold text-[#f97316] hover:underline whitespace-nowrap shrink-0">
                        Laporan →
                    </a>
                </div>
            </div>

            @php
                $chartDays = $revenueChartDays ?? collect();
                $chartMax = $maxDailyRevenue ?? 1;
                $midTick = (int) round($chartMax / 2);
            @endphp

            <div class="pt-4 pb-2">
                <div class="flex items-stretch gap-2 sm:gap-3 h-56">
                    <!-- Dedicated Y-Axis Labels (never covered by bars) -->
                    <div class="shrink-0 flex flex-col justify-between pb-9 text-right select-none">
                        <span class="text-[10px] font-medium text-stone-400 leading-none -mt-1 tabular-nums whitespace-nowrap">
                            Rp {{ number_format(($revenueSevenDayTotal ?? 0) > 0 ? $chartMax : 0, 0, ',', '.') }}
                        </span>
                        <span class="text-[10px] font-medium text-stone-400 leading-none tabular-nums whitespace-nowrap">
                            Rp {{ number_format(($revenueSevenDayTotal ?? 0) > 0 ? $midTick : 0, 0, ',', '.') }}
                        </span>
                        <span class="text-[10px] font-medium text-stone-400 leading-none -mb-1 tabular-nums whitespace-nowrap">
                            Rp 0
                        </span>
                    </div>

                    <!-- Plot Area (guide lines + 7 daily bars) -->
                    <div class="relative flex-1 min-w-0 flex items-end gap-1.5 sm:gap-3">
                        <!-- Horizontal Guide Lines -->
                        <div class="pointer-events-none absolute inset-x-0 top-0 bottom-9 flex flex-col justify-between">
                            <div class="border-t border-dashed border-stone-200"></div>
                            <div class="border-t border-dashed border-stone-200"></div>
                            <div class="border-t border-stone-200"></div>
                        </div>

                        <!-- 7 Daily Bars -->
                        @foreach($chartDays as $day)
                        @php
                            $isTallBar = $day['total'] > 0 && ($day['height_percent'] ?? 0) > 50;
                            $tooltipHorizontalClass = $loop->first
                                ? 'left-0'
                                : ($loop->last ? 'right-0' : 'left-1/2 -translate-x-1/2');
                            $tooltipVerticalClass = $isTallBar ? 'top-2' : '';
                            $tooltipVerticalStyle = $isTallBar
                                ? ''
                                : 'bottom: calc(' . ($day['total'] > 0 ? $day['height_percent'] : 4) . '% + 12px);';
                        @endphp
                        <div class="relative z-10 hover:z-30 focus:z-30 flex-1 flex flex-col items-center h-full justify-end group" tabindex="0">
                            <!-- Bar Track -->
                            <div class="relative w-full flex-1 flex items-end justify-center px-0.5 sm:px-2 pb-1">
                                <!-- Hover / Focus Tooltip (stays inside plot area) -->
                                <div class="pointer-events-none opacity-0 group-hover:opacity-100 group-focus:opacity-100 transition-opacity duration-150 absolute {{ $tooltipHorizontalClass }} {{ $tooltipVerticalClass }} z-30 w-max max-w-[190px] rounded-xl bg-[#131b2e] text-white px-3 py-2 text-[10px] shadow-lg"
                                     @if($tooltipVerticalStyle !== '') style="{{ $tooltipVerticalStyle }}" @endif>
                                    <p class="font-bold text-orange-300 whitespace-nowrap">{{ $day['full_date'] }}</p>
                                    <p class="font-black text-xs text-white mt-0.5 whitespace-nowrap">Rp {{ number_format($day['total'], 0, ',', '.') }}</p>
                                    <p class="text-stone-300 mt-0.5 whitespace-nowrap">
                                        Produk: Rp {{ number_format($day['orders_revenue'], 0, ',', '.') }}
                                    </p>
                                    <p class="text-stone-300 whitespace-nowrap">
                                        Layanan: Rp {{ number_format($day['bookings_revenue'], 0, ',', '.') }}
                                    </p>
                                </div>

                                @if($day['total'] > 0)
                                    <div class="w-full max-w-[38px] rounded-t-xl transition-all duration-300 {{ $day['is_today'] ? 'bg-gradient-to-t from-[#ea580c] to-[#fb923c] ring-2 ring-orange-200' : 'bg-gradient-to-t from-[#ea580c] to-[#f97316] group-hover:from-[#c2410c] group-hover:to-[#fb923c]' }}"
                                         style="height: {{ $day['height_percent'] }}%"
                                         title="{{ $day['full_date'] }} — Rp {{ number_format($day['total'], 0, ',', '.') }}">
                                    </div>
                                @else
                                    <div class="w-full max-w-[38px] h-1.5 rounded-full bg-stone-200 group-hover:bg-orange-200 transition-colors"
                                         title="{{ $day['full_date'] }} — Rp 0">
                                    </div>
                                @endif
                            </div>

                            <!-- X-Axis Day Label -->
                            <div class="text-center pt-1.5 leading-tight h-9 flex flex-col justify-center">
                                <span class="block text-[10px] font-bold {{ $day['is_today'] ? 'text-[#f97316]' : 'text-[#131b2e]' }} whitespace-nowrap">{{ $day['day_short'] }}</span>
                                <span class="block text-[10px] text-stone-500 whitespace-nowrap">{{ $day['date_short'] }}</span>
                            </div>
                        </div>
                        @endforeach
                    </div>
                </div>
            </div>

            <div class="flex flex-wrap items-center justify-between gap-2 pt-3 border-t border-stone-200/80 text-[11px] text-stone-500">
                <span class="flex items-center gap-1.5">
                    <span class="w-2.5 h-2.5 rounded-sm bg-[#f97316]"></span>
                    <span>Arahkan kursor pada batang untuk melihat rincian omzet produk &amp; layanan.</span>
                </span>
                <span class="font-semibold text-[#131b2e] whitespace-nowrap">Status Lunas / Selesai</span>
            </div>
        </div>
        @endunless

        <!-- Right: Daftar Aktivitas Terbaru -->
        <div class="{{ $isStaff ? 'xl:col-span-12' : 'xl:col-span-5' }} bg-white rounded-3xl p-6 border border-stone-200/90 shadow-xs h-full flex flex-col space-y-4">
            <div class="flex items-center justify-between gap-2">
                <div>
                    <h4 class="font-extrabold text-[#131b2e] text-sm flex items-center gap-2">
                        <i data-lucide="activity" class="w-4 h-4 text-[#f97316] shrink-0"></i>
                        <span>Aktivitas Terbaru</span>
                    </h4>
                    <p class="text-[11px] text-stone-500 mt-0.5">5 transaksi produk &amp; reservasi layanan terakhir.</p>
                </div>
                <div class="flex items-center gap-2 text-[11px] font-bold">
                    <a href="{{ route('admin.orders.index') }}" class="text-stone-500 hover:text-[#f97316] transition-colors whitespace-nowrap">Produk</a>
                    <span class="text-stone-300">•</span>
                    <a href="{{ route('admin.bookings.index') }}" class="text-stone-500 hover:text-[#f97316] transition-colors whitespace-nowrap">Layanan</a>
                </div>
            </div>

            <div class="space-y-2.5">
                @forelse($recentActivities ?? [] as $activity)
                <div class="p-3.5 rounded-2xl bg-stone-50 border border-stone-200/80 hover:border-orange-200 transition-colors flex items-center justify-between gap-3">
                    <div class="flex items-start gap-3 min-w-0">
                        <div class="w-9 h-9 rounded-xl flex items-center justify-center shrink-0 border {{ $activity['type'] === 'order' ? 'bg-orange-50 text-[#f97316] border-orange-200' : 'bg-blue-50 text-blue-600 border-blue-200' }}">
                            <i data-lucide="{{ $activity['type'] === 'order' ? 'shopping-bag' : 'calendar-check' }}" class="w-4 h-4"></i>
                        </div>
                        <div class="min-w-0">
                            <div class="flex items-center gap-1.5 flex-wrap">
                                <span class="text-xs font-extrabold text-[#131b2e] whitespace-nowrap">{{ $activity['code'] }}</span>
                                <span class="text-stone-300 text-[10px]">•</span>
                                <span class="text-[11px] font-semibold whitespace-nowrap {{ $activity['status_class'] }}">
                                    {{ $activity['status_label'] }}
                                </span>
                            </div>
                            <p class="text-xs font-semibold text-[#131b2e] truncate mt-0.5">{{ $activity['customer_name'] }}</p>
                            <p class="text-[11px] text-stone-500 truncate">{{ $activity['subtitle'] }}</p>
                            <p class="text-[10px] text-stone-400 mt-0.5">{{ $activity['time_label'] }}</p>
                        </div>
                    </div>
                    <a href="{{ $activity['detail_url'] }}"
                       class="inline-flex items-center gap-1 px-3 py-1.5 rounded-xl bg-white hover:bg-orange-50 text-[#131b2e] hover:text-[#f97316] border border-stone-200/80 hover:border-orange-200 text-[11px] font-bold transition-colors shrink-0 whitespace-nowrap">
                        <span>Detail</span>
                        <i data-lucide="arrow-up-right" class="w-3 h-3 shrink-0"></i>
                    </a>
                </div>
                @empty
                <div class="p-6 rounded-2xl bg-stone-50 border border-dashed border-stone-200 text-center space-y-2">
                    <i data-lucide="inbox" class="w-8 h-8 mx-auto text-stone-400 stroke-1"></i>
                    <p class="text-xs font-semibold text-stone-500">Belum ada transaksi produk atau reservasi layanan.</p>
                </div>
                @endforelse
            </div>
        </div>

    </div>

</div>
@endsection
