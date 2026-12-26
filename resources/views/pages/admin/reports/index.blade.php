@extends('layouts.admin')

@section('title', 'Laporan & Rekapitulasi Omzet')
@section('page_title', 'Laporan Keuangan')
@section('page_subtitle', 'Pantau akumulasi omzet penjualan produk, pendapatan layanan salon & hotel, dan rincian transaksi.')

@section('content')
<div class="space-y-8">

    <!-- Print Only Header (Visible exclusively when printing or exporting PDF) -->
    <div class="hidden print:block pb-6 mb-6 border-b-2 border-stone-800">
        <div class="flex items-center justify-between">
            <div class="flex items-center gap-4">
                <img src="{{ asset('images/logo-horizontal.png') }}" alt="MEOW Pet Shop" class="h-12 w-auto">
                <div>
                    <h1 class="text-xl font-black text-black">{{ strtoupper(config('store.name')) }} PURWOKERTO</h1>
                    <p class="text-xs text-stone-600">{{ config('store.address_full') }}</p>
                    <p class="text-xs text-stone-600">WhatsApp: {{ config('store.phone_display') }} | Email: {{ config('store.email') }}</p>
                </div>
            </div>
            <div class="text-right">
                <p class="text-xs font-bold uppercase text-stone-600">Laporan Keuangan & Omzet</p>
                <p class="text-sm font-black text-black">{{ $periodLabel }}</p>
                <p class="text-[10px] text-stone-500">Dicetak: {{ now()->timezone(config('app.timezone', 'Asia/Jakarta'))->locale('id')->translatedFormat('d F Y, H:i') }} WIB</p>
            </div>
        </div>
    </div>

    <!-- Filter & Action Toolbar (Hidden on Print) -->
    <div class="bg-white rounded-2xl sm:rounded-3xl p-4 sm:p-5 border border-stone-200/90 shadow-xs space-y-3 print:hidden">
        
        <!-- Row 1: Period Quick Filter Pills & Print -->
        <div class="flex flex-col lg:flex-row lg:items-center justify-between gap-2.5">
            <div class="flex items-center gap-1.5 sm:gap-2 overflow-x-auto pb-0.5 [scrollbar-width:none] [&::-webkit-scrollbar]:hidden">
                <span class="hidden sm:inline text-xs font-bold text-stone-400 mr-1 uppercase tracking-wider shrink-0">Periode:</span>
                
                @foreach (['all' => 'Semua Waktu', 'today' => 'Hari Ini', 'this_week' => 'Minggu Ini', 'this_month' => 'Bulan Ini', 'this_year' => 'Tahun Ini'] as $periodKey => $periodText)
                    <a href="{{ route('admin.reports.index', array_filter(['period' => $periodKey, 'source' => $source !== 'all' ? $source : null, 'payment_method' => $paymentMethod !== 'all' ? $paymentMethod : null])) }}" 
                       class="whitespace-nowrap shrink-0 px-3.5 py-1.5 rounded-full text-xs font-bold transition-all {{ $period === $periodKey ? 'bg-[#f97316] text-white shadow-md shadow-orange-500/20' : 'bg-stone-100 hover:bg-stone-200 text-stone-700' }}">
                        {{ $periodText }}
                    </a>
                @endforeach
            </div>

            <button type="button" onclick="window.print()"
                    class="w-full lg:w-auto inline-flex items-center justify-center gap-2 px-4 py-2 bg-emerald-600 hover:bg-emerald-700 text-white rounded-xl text-xs font-bold transition-all shadow-md shadow-emerald-600/20 active:scale-95 cursor-pointer whitespace-nowrap shrink-0">
                <i data-lucide="printer" class="w-4 h-4"></i>
                <span>Cetak / Ekspor PDF</span>
            </button>
        </div>

        <!-- Row 2: Source, Payment Method, Date Picker & Reset -->
        <form method="GET" action="{{ route('admin.reports.index') }}" class="flex flex-col sm:flex-row sm:flex-wrap sm:items-center gap-2 pt-3 border-t border-stone-100">
            @if($period && $period !== 'custom' && $period !== 'all')
                <input type="hidden" name="period" value="{{ $period }}">
            @endif
            <div class="grid grid-cols-2 sm:flex sm:items-center gap-2 w-full sm:w-auto">
                <select name="source" onchange="this.form.submit()" aria-label="Sumber omzet"
                        class="w-full sm:w-auto min-w-0 px-2.5 sm:px-3 py-2 sm:py-1.5 rounded-xl border border-stone-200 bg-stone-50 text-xs text-stone-700 font-medium focus:outline-none focus:ring-2 focus:ring-[#f97316] focus:bg-white">
                    <option value="all" {{ $source === 'all' ? 'selected' : '' }}>Semua Sumber</option>
                    <option value="product" {{ $source === 'product' ? 'selected' : '' }}>Produk Saja</option>
                    <option value="service" {{ $source === 'service' ? 'selected' : '' }}>Layanan Saja</option>
                </select>

                <select name="payment_method" onchange="this.form.submit()" aria-label="Metode pembayaran"
                        class="w-full sm:w-auto min-w-0 px-2.5 sm:px-3 py-2 sm:py-1.5 rounded-xl border border-stone-200 bg-stone-50 text-xs text-stone-700 font-medium focus:outline-none focus:ring-2 focus:ring-[#f97316] focus:bg-white">
                    <option value="all" {{ $paymentMethod === 'all' ? 'selected' : '' }}>Semua Pembayaran</option>
                    <option value="qris" {{ $paymentMethod === 'qris' ? 'selected' : '' }}>QRIS (Toko)</option>
                    <option value="bank_transfer" {{ $paymentMethod === 'bank_transfer' ? 'selected' : '' }}>Transfer Bank</option>
                    <option value="cod" {{ $paymentMethod === 'cod' ? 'selected' : '' }}>COD / Bayar Kasir</option>
                </select>
            </div>

            <x-admin.date-range-picker
                start-name="start_date"
                end-name="end_date"
                :start-value="$startDate ?? ''"
                :end-value="$endDate ?? ''"
                placeholder="Pilih tanggal / rentang"
            />

            @if($source !== 'all' || $paymentMethod !== 'all' || $period !== 'all' || $startDate || $endDate)
                <a href="{{ route('admin.reports.index') }}" class="px-2.5 py-1.5 text-xs font-semibold text-rose-500 hover:text-rose-700 inline-flex items-center gap-1 self-start sm:self-center whitespace-nowrap">
                    <i data-lucide="rotate-ccw" class="w-3.5 h-3.5"></i> Reset
                </a>
            @endif
        </form>

    </div>

    <!-- Active Period Banner -->
    <div class="flex flex-wrap items-center justify-between gap-2 px-1 print:hidden">
        <div class="flex items-center gap-2 text-xs text-stone-500">
            <i data-lucide="calendar" class="w-4 h-4 text-[#f97316]"></i>
            <span>Rentang Laporan: <strong class="text-[#131b2e]">{{ $periodLabel }}</strong></span>
        </div>
        <span class="text-xs font-semibold text-emerald-600 bg-emerald-50 px-2.5 py-0.5 rounded-full border border-emerald-200/60">
            ● Data Sinkron Real-Time
        </span>
    </div>

    <!-- 4 Key Financial KPI Cards -->
    <div class="grid grid-cols-2 lg:grid-cols-4 gap-3 sm:gap-5 print:grid-cols-4 print:gap-3">
        
        <!-- Card 1: Total Realized Revenue -->
        <div class="bg-white rounded-2xl sm:rounded-3xl p-3.5 sm:p-6 border border-stone-200/90 shadow-xs hover:shadow-md transition-all group">
            <div class="flex items-start sm:items-center justify-between gap-2 mb-2.5 sm:mb-3.5">
                <span class="text-[10px] sm:text-[11px] font-bold text-stone-500 uppercase tracking-wider leading-tight">Total Omzet Masuk</span>
                <div class="w-8 h-8 sm:w-10 sm:h-10 rounded-xl sm:rounded-2xl bg-stone-100 text-stone-600 flex items-center justify-center shrink-0 border border-stone-200/60 group-hover:bg-orange-50 group-hover:text-[#f97316] group-hover:border-orange-200 transition-colors">
                    <i data-lucide="wallet" class="w-4 h-4 sm:w-5 sm:h-5"></i>
                </div>
            </div>
            <div class="space-y-1">
                <h3 class="text-base sm:text-2xl font-black text-[#131b2e] tracking-tight leading-tight break-words">Rp {{ number_format($totalRevenue, 0, ',', '.') }}</h3>
                <p class="flex items-start sm:items-center gap-1 text-[10px] sm:text-xs font-medium text-stone-500 leading-snug">
                    <i data-lucide="check" class="w-3 h-3 sm:w-3.5 sm:h-3.5 text-stone-400 shrink-0 mt-0.5 sm:mt-0"></i>
                    <span>{{ $totalCompletedCount }} Transaksi Lunas / Selesai</span>
                </p>
            </div>
        </div>

        <!-- Card 2: Product Revenue -->
        <div class="bg-white rounded-2xl sm:rounded-3xl p-3.5 sm:p-6 border border-stone-200/90 shadow-xs hover:shadow-md transition-all group">
            <div class="flex items-start sm:items-center justify-between gap-2 mb-2.5 sm:mb-3.5">
                <span class="text-[10px] sm:text-[11px] font-bold text-stone-500 uppercase tracking-wider leading-tight">Omzet Produk Toko</span>
                <div class="w-8 h-8 sm:w-10 sm:h-10 rounded-xl sm:rounded-2xl bg-stone-100 text-stone-600 flex items-center justify-center shrink-0 border border-stone-200/60 group-hover:bg-orange-50 group-hover:text-[#f97316] group-hover:border-orange-200 transition-colors">
                    <i data-lucide="shopping-bag" class="w-4 h-4 sm:w-5 sm:h-5"></i>
                </div>
            </div>
            <div class="space-y-1">
                <h3 class="text-base sm:text-2xl font-black text-[#131b2e] tracking-tight leading-tight break-words">Rp {{ number_format($productRevenue, 0, ',', '.') }}</h3>
                <p class="text-[10px] sm:text-xs text-stone-500 font-medium leading-snug">
                    <span class="font-semibold text-stone-700">{{ $completedOrdersCount }} Pesanan Lunas</span> • {{ $productSharePercent }}% porsi
                </p>
            </div>
        </div>

        <!-- Card 3: Service Revenue -->
        <div class="bg-white rounded-2xl sm:rounded-3xl p-3.5 sm:p-6 border border-stone-200/90 shadow-xs hover:shadow-md transition-all group">
            <div class="flex items-start sm:items-center justify-between gap-2 mb-2.5 sm:mb-3.5">
                <span class="text-[10px] sm:text-[11px] font-bold text-stone-500 uppercase tracking-wider leading-tight">Omzet Layanan & Hotel</span>
                <div class="w-8 h-8 sm:w-10 sm:h-10 rounded-xl sm:rounded-2xl bg-stone-100 text-stone-600 flex items-center justify-center shrink-0 border border-stone-200/60 group-hover:bg-orange-50 group-hover:text-[#f97316] group-hover:border-orange-200 transition-colors">
                    <i data-lucide="sparkles" class="w-4 h-4 sm:w-5 sm:h-5"></i>
                </div>
            </div>
            <div class="space-y-1">
                <h3 class="text-base sm:text-2xl font-black text-[#131b2e] tracking-tight leading-tight break-words">Rp {{ number_format($serviceRevenue, 0, ',', '.') }}</h3>
                <p class="text-[10px] sm:text-xs text-stone-500 font-medium leading-snug">
                    <span class="font-semibold text-stone-700">{{ $completedBookingsCount }} Reservasi Selesai</span> • {{ $serviceSharePercent }}% porsi
                </p>
            </div>
        </div>

        <!-- Card 4: Potential / Pipeline Revenue -->
        <div class="bg-white rounded-2xl sm:rounded-3xl p-3.5 sm:p-6 border border-stone-200/90 shadow-xs hover:shadow-md transition-all group">
            <div class="flex items-start sm:items-center justify-between gap-2 mb-2.5 sm:mb-3.5">
                <span class="text-[10px] sm:text-[11px] font-bold text-stone-500 uppercase tracking-wider leading-tight">Potensi Omzet Berjalan</span>
                <div class="w-8 h-8 sm:w-10 sm:h-10 rounded-xl sm:rounded-2xl bg-stone-100 text-stone-600 flex items-center justify-center shrink-0 border border-stone-200/60 group-hover:bg-orange-50 group-hover:text-[#f97316] group-hover:border-orange-200 transition-colors">
                    <i data-lucide="clock" class="w-4 h-4 sm:w-5 sm:h-5"></i>
                </div>
            </div>
            <div class="space-y-1">
                <h3 class="text-base sm:text-2xl font-black text-[#131b2e] tracking-tight leading-tight break-words">Rp {{ number_format($potentialRevenue, 0, ',', '.') }}</h3>
                <p class="text-[10px] sm:text-xs text-stone-500 font-medium leading-snug">
                    <span class="font-semibold text-stone-700">{{ $pendingOrdersCount + $activeBookingsCount }}</span> Pesanan/Booking aktif
                </p>
            </div>
        </div>

    </div>

    <!-- Revenue Streams Composition Grid -->
    <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 items-start print:grid-cols-12 print:gap-4 print:break-inside-avoid">
        
        <!-- Left: Composition & Detailed Metrics (Col Span 7) -->
        <div class="lg:col-span-7 bg-white rounded-3xl p-6 sm:p-7 border border-stone-200/90 shadow-xs space-y-6">
            <div class="flex items-center justify-between">
                <div>
                    <h3 class="font-extrabold text-[#131b2e] text-base sm:text-lg flex items-center gap-2">
                        <i data-lucide="pie-chart" class="w-5 h-5 text-stone-700"></i>
                        <span>Komposisi & Distribusi Sumber Omzet</span>
                    </h3>
                    <p class="text-xs text-stone-500 mt-0.5">Perbandingan kontribusi produk retail vs layanan grooming & pet hotel</p>
                </div>
            </div>

            <!-- Proportional Bar -->
            <div class="space-y-2">
                <div class="h-3.5 w-full bg-stone-100 rounded-full overflow-hidden flex shadow-inner">
                    <div style="width: {{ $totalRevenue > 0 ? $productSharePercent : 50 }}%" 
                         class="bg-stone-700 transition-all duration-700" 
                         title="Penjualan Produk ({{ $productSharePercent }}%)"></div>
                    <div style="width: {{ $totalRevenue > 0 ? $serviceSharePercent : 50 }}%" 
                         class="bg-[#f97316] transition-all duration-700" 
                         title="Layanan & Hotel ({{ $serviceSharePercent }}%)"></div>
                </div>
                <div class="flex items-center justify-between text-xs font-semibold">
                    <span class="flex items-center gap-1.5 text-stone-700">
                        <span class="w-2.5 h-2.5 rounded-full bg-stone-700"></span>
                        <span>Produk Retail: {{ $productSharePercent }}%</span>
                    </span>
                    <span class="flex items-center gap-1.5 text-stone-700">
                        <span class="w-2.5 h-2.5 rounded-full bg-[#f97316]"></span>
                        <span>Layanan Grooming & Hotel: {{ $serviceSharePercent }}%</span>
                    </span>
                </div>
            </div>

            <!-- Breakdown Stream Cards -->
            <div class="grid grid-cols-1 sm:grid-cols-3 gap-3 pt-2">
                <div class="p-4 rounded-2xl bg-stone-50 border border-stone-200/80 space-y-1">
                    <span class="text-[11px] font-bold text-stone-500 uppercase">Produk Pet Shop</span>
                    <p class="text-lg font-black text-[#131b2e]">Rp {{ number_format($productRevenue, 0, ',', '.') }}</p>
                    <span class="text-[10px] text-stone-400 block">{{ $completedOrdersCount }} pesanan selesai</span>
                </div>

                <div class="p-4 rounded-2xl bg-stone-50 border border-stone-200/80 space-y-1">
                    <span class="text-[11px] font-bold text-stone-500 uppercase">Salon Grooming</span>
                    <p class="text-lg font-black text-[#131b2e]">Rp {{ number_format($groomingRevenue, 0, ',', '.') }}</p>
                    <span class="text-[10px] text-stone-400 block">Mandi & perawatan</span>
                </div>

                <div class="p-4 rounded-2xl bg-stone-50 border border-stone-200/80 space-y-1">
                    <span class="text-[11px] font-bold text-stone-500 uppercase">Pet Hotel Inap</span>
                    <p class="text-lg font-black text-[#131b2e]">Rp {{ number_format($boardingRevenue, 0, ',', '.') }}</p>
                    <span class="text-[10px] text-stone-400 block">Kamar AC & VIP</span>
                </div>
            </div>

            <!-- Quick Operational Summary -->
            <div class="pt-4 border-t border-stone-100 grid grid-cols-2 sm:grid-cols-4 gap-4 text-center">
                <div>
                    <span class="text-[11px] font-semibold text-stone-400 block">Rata-rata Nilai Order</span>
                    <span class="text-sm font-extrabold text-[#131b2e] mt-0.5 block">
                        Rp {{ number_format($totalCompletedCount > 0 ? (int)($totalRevenue / $totalCompletedCount) : 0, 0, ',', '.') }}
                    </span>
                </div>
                <div>
                    <span class="text-[11px] font-semibold text-stone-400 block">Total Pesanan Masuk</span>
                    <span class="text-sm font-extrabold text-[#131b2e] mt-0.5 block">{{ $totalOrdersCount }} Order</span>
                </div>
                <div>
                    <span class="text-[11px] font-semibold text-stone-400 block">Total Booking Masuk</span>
                    <span class="text-sm font-extrabold text-[#131b2e] mt-0.5 block">{{ $totalBookingsCount }} Reservasi</span>
                </div>
                <div>
                    <span class="text-[11px] font-semibold text-stone-400 block">Konversi Selesai</span>
                    <span class="text-sm font-extrabold text-emerald-600 mt-0.5 block">
                        {{ ($totalOrdersCount + $totalBookingsCount) > 0 ? round(($totalCompletedCount / ($totalOrdersCount + $totalBookingsCount)) * 100, 0) : 0 }}%
                    </span>
                </div>
            </div>

        </div>

        <!-- Right: Top Selling Products & Services (Col Span 5) -->
        <div class="lg:col-span-5 space-y-6">
            
            <!-- Top Products -->
            <div class="bg-white rounded-3xl p-6 border border-stone-200/90 shadow-xs space-y-4">
                <div class="flex items-center justify-between border-b border-stone-100 pb-3">
                    <h4 class="font-extrabold text-sm text-[#131b2e] flex items-center gap-2">
                        <i data-lucide="trending-up" class="w-4 h-4 text-stone-700"></i>
                        <span>Produk Paling Laris</span>
                    </h4>
                    <span class="text-[10px] text-stone-400 font-bold uppercase">Terjual</span>
                </div>

                <div class="space-y-3">
                    @forelse($topProducts as $idx => $item)
                    <div class="flex items-center justify-between text-xs">
                        <div class="flex items-center gap-2.5 min-w-0">
                            <span class="w-5 h-5 rounded-full bg-stone-100 text-stone-700 flex items-center justify-center font-bold text-[10px] shrink-0">
                                {{ $idx + 1 }}
                            </span>
                            <div class="truncate">
                                <p class="font-bold text-[#131b2e] truncate">{{ $item->product?->name ?? 'Produk Toko' }}</p>
                                <span class="text-[10px] text-stone-400">{{ $item->total_qty }} pcs terjual</span>
                            </div>
                        </div>
                        <span class="font-black text-[#131b2e] shrink-0 ml-2">
                            Rp {{ number_format($item->total_sales, 0, ',', '.') }}
                        </span>
                    </div>
                    @empty
                    <p class="text-xs text-stone-400 py-3 text-center">Belum ada transaksi produk selesai pada periode ini.</p>
                    @endforelse
                </div>
            </div>

            <!-- Top Services -->
            <div class="bg-white rounded-3xl p-6 border border-stone-200/90 shadow-xs space-y-4">
                <div class="flex items-center justify-between border-b border-stone-100 pb-3">
                    <h4 class="font-extrabold text-sm text-[#131b2e] flex items-center gap-2">
                        <i data-lucide="sparkles" class="w-4 h-4 text-stone-700"></i>
                        <span>Paket Layanan Terfavorit</span>
                    </h4>
                    <span class="text-[10px] text-stone-400 font-bold uppercase">Total Booking</span>
                </div>

                <div class="space-y-3">
                    @forelse($topServices as $idx => $svc)
                    <div class="flex items-center justify-between text-xs">
                        <div class="flex items-center gap-2.5 min-w-0">
                            <span class="w-5 h-5 rounded-full bg-stone-100 text-stone-700 flex items-center justify-center font-bold text-[10px] shrink-0">
                                {{ $idx + 1 }}
                            </span>
                            <div class="truncate">
                                <p class="font-bold text-[#131b2e] truncate">{{ $svc->servicePackage?->name ?? 'Paket Layanan' }}</p>
                                <span class="text-[10px] text-stone-400">{{ $svc->booking_count }} kali dipesan</span>
                            </div>
                        </div>
                        <span class="font-black text-[#131b2e] shrink-0 ml-2">
                            Rp {{ number_format($svc->total_revenue, 0, ',', '.') }}
                        </span>
                    </div>
                    @empty
                    <p class="text-xs text-stone-400 py-3 text-center">Belum ada reservasi layanan selesai pada periode ini.</p>
                    @endforelse
                </div>
            </div>

        </div>

    </div>

    <!-- Detailed Transactions Ledger Table -->
    <div class="bg-white rounded-3xl border border-stone-200/90 shadow-xs overflow-hidden print:border-stone-300 print:rounded-2xl print:mt-6">
        
        <div class="p-5 sm:p-6 border-b border-stone-100 flex flex-col sm:flex-row sm:items-center justify-between gap-4">
            <div>
                <h3 class="font-extrabold text-base text-[#131b2e] flex items-center gap-2">
                    <i data-lucide="receipt" class="w-5 h-5 text-stone-700"></i>
                    <span>Rincian Buku Transaksi & Omzet Terkini</span>
                </h3>
                <p class="text-xs text-stone-500 mt-0.5">Daftar transaksi pesanan produk dan reservasi anabul masuk</p>
            </div>

            <div class="flex items-center gap-2 text-xs">
                <span class="text-stone-400 font-medium">Menampilkan {{ $recentTransactions->count() }} transaksi terakhir</span>
            </div>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full text-left text-xs text-[#131b2e]">
                <thead class="bg-stone-50/80 text-stone-500 font-extrabold uppercase tracking-wider text-[10px] border-b border-stone-100">
                    <tr>
                        <th class="px-5 py-3.5">Tanggal / Jam</th>
                        <th class="px-5 py-3.5">Kode Transaksi</th>
                        <th class="px-5 py-3.5">Kategori</th>
                        <th class="px-5 py-3.5">Pelanggan</th>
                        <th class="px-5 py-3.5">Rincian Pembelian / Anabul</th>
                        <th class="px-5 py-3.5">Status</th>
                        <th class="px-5 py-3.5 text-right">Nilai Omzet</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-stone-100 font-medium">
                    @forelse($recentTransactions as $tx)
                    <tr class="hover:bg-stone-50/60 transition-colors">
                        
                        <!-- Col 1: Date -->
                        <td class="px-5 py-4 whitespace-nowrap text-stone-500 text-[11px]">
                            <span>{{ $tx['date']->timezone(config('app.timezone', 'Asia/Jakarta'))->locale('id')->translatedFormat('d M Y') }}</span>
                            <span class="block text-[10px] text-stone-400">{{ $tx['date']->timezone(config('app.timezone', 'Asia/Jakarta'))->translatedFormat('H:i') }} WIB</span>
                        </td>

                        <!-- Col 2: Code -->
                        <td class="px-5 py-4 whitespace-nowrap font-mono font-bold text-stone-700">
                            {{ $tx['code'] }}
                        </td>

                        <!-- Col 3: Category Badge -->
                        <td class="px-5 py-4 whitespace-nowrap">
                            @if($tx['type'] === 'order')
                                <span class="inline-flex items-center gap-1 px-2.5 py-0.5 rounded-full text-[10px] font-bold bg-sky-50 text-sky-700 border border-sky-200">
                                    <i data-lucide="package" class="w-3 h-3"></i>
                                    <span>Produk</span>
                                </span>
                            @elseif($tx['category'] === 'Pet Hotel')
                                <span class="inline-flex items-center gap-1 px-2.5 py-0.5 rounded-full text-[10px] font-bold bg-amber-50 text-amber-700 border border-amber-200">
                                    <i data-lucide="hotel" class="w-3 h-3"></i>
                                    <span>Pet Hotel</span>
                                </span>
                            @else
                                <span class="inline-flex items-center gap-1 px-2.5 py-0.5 rounded-full text-[10px] font-bold bg-orange-50 text-[#f97316] border border-orange-200">
                                    <i data-lucide="scissors" class="w-3 h-3"></i>
                                    <span>Grooming</span>
                                </span>
                            @endif
                        </td>

                        <!-- Col 4: Customer -->
                        <td class="px-5 py-4 whitespace-nowrap">
                            <span class="font-bold text-[#131b2e] block">{{ $tx['customer_name'] }}</span>
                            <span class="text-[10px] text-stone-400">{{ $tx['customer_phone'] }}</span>
                        </td>

                        <!-- Col 5: Details -->
                        <td class="px-5 py-4 max-w-xs text-stone-600">
                            <p class="truncate leading-relaxed">{{ $tx['details'] }}</p>
                            <span class="text-[10px] text-stone-400 capitalize">{{ str_replace('_', ' ', $tx['delivery_method']) }}</span>
                        </td>

                        <!-- Col 6: Status -->
                        <td class="px-5 py-4 whitespace-nowrap">
                            @if($tx['status'] === 'completed')
                                <span class="inline-flex items-center gap-1 px-2.5 py-0.5 rounded-full text-[10px] font-bold bg-emerald-50 text-emerald-700 border border-emerald-200">
                                    <span class="w-1.5 h-1.5 rounded-full bg-emerald-500"></span>
                                    <span>Selesai / Lunas</span>
                                </span>
                            @elseif(in_array($tx['status'], ['shipping', 'in_progress', 'confirmed', 'processing']))
                                <span class="inline-flex items-center gap-1 px-2.5 py-0.5 rounded-full text-[10px] font-bold bg-sky-50 text-sky-700 border border-sky-200">
                                    <span class="w-1.5 h-1.5 rounded-full bg-sky-500"></span>
                                    <span class="capitalize">{{ $tx['status'] }}</span>
                                </span>
                            @else
                                <span class="inline-flex items-center gap-1 px-2.5 py-0.5 rounded-full text-[10px] font-bold bg-amber-50 text-amber-700 border border-amber-200">
                                    <span class="w-1.5 h-1.5 rounded-full bg-amber-500"></span>
                                    <span>Menunggu</span>
                                </span>
                            @endif
                        </td>

                        <!-- Col 7: Amount -->
                        <td class="px-5 py-4 whitespace-nowrap text-right font-black {{ $tx['status'] === 'completed' ? 'text-emerald-700 font-extrabold' : 'text-[#131b2e]' }}">
                            Rp {{ number_format($tx['amount'], 0, ',', '.') }}
                        </td>

                    </tr>
                    @empty
                    <tr>
                        <td colspan="7" class="px-6 py-12 text-center text-stone-400">
                            <p class="font-bold text-sm text-[#131b2e]">Belum ada transaksi</p>
                            <p class="text-xs text-stone-500 mt-1">Data penjualan produk atau booking layanan akan otomatis terdata di sini.</p>
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

    </div>

    <!-- Print Only Signature & Notes Block -->
    <div class="hidden print:block pt-10 mt-10 border-t border-stone-300 print:break-inside-avoid">
        <div class="grid grid-cols-2 gap-8 text-center text-xs">
            <div>
                <p class="text-stone-500 mb-16">Dibuat oleh (Admin Toko):</p>
                <p class="font-bold underline text-black">{{ auth()->user()->name ?? 'Administrator Toko' }}</p>
                <p class="text-stone-500 text-[10px]">Staff MEOW Pet Shop n Care</p>
            </div>
            <div>
                <p class="text-stone-500 mb-16">Disetujui oleh (Owner / Manajer):</p>
                <p class="font-bold underline text-black">( ............................................ )</p>
                <p class="text-stone-500 text-[10px]">MEOW Pet Shop n Care Purwokerto</p>
            </div>
        </div>
    </div>

</div>
@endsection
