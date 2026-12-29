@extends('layouts.admin')

@section('title', 'Laporan & Rekapitulasi Omzet')
@section('page_title', 'Laporan Keuangan')
@section('page_subtitle', 'Laporan penjualan harian, mingguan, bulanan, per produk, dan per layanan secara ringkas & mudah dibaca.')

@section('content')
@php
    $reportTabs = [
        'summary' => 'Ringkasan',
        'daily' => 'Harian',
        'weekly' => 'Mingguan',
        'monthly' => 'Bulanan',
        'product' => 'Per Produk',
        'service' => 'Per Layanan',
    ];
    $sharedFilterParams = array_filter([
        'period' => $period !== 'custom' && $period !== 'all' ? $period : null,
        'start_date' => $startDate,
        'end_date' => $endDate,
        'source' => $source !== 'all' ? $source : null,
        'payment_method' => $paymentMethod !== 'all' ? $paymentMethod : null,
    ]);
    $exportParams = array_merge($sharedFilterParams, [
        'report' => $reportType !== 'summary' ? $reportType : null,
    ]);
@endphp

<div class="space-y-6 print:space-y-4">

    <!-- Print Only Header (Visible exclusively when printing or exporting PDF) -->
    <div class="hidden print:block pb-4 mb-4 border-b-2 border-stone-800">
        <div class="flex items-start justify-between gap-4">
            <div class="flex items-center gap-3 min-w-0">
                <img src="{{ asset('images/logo-horizontal.png') }}" alt="MEOW Pet Shop" class="h-10 w-auto shrink-0">
                <div class="min-w-0">
                    <p class="text-[11px] text-stone-700 leading-snug">{{ config('store.address_full') }}</p>
                    <p class="text-[11px] text-stone-600">WhatsApp: {{ config('store.phone_display') }} | Email: {{ config('store.email') }}</p>
                </div>
            </div>
            <div class="text-right shrink-0">
                <p class="text-[11px] font-bold uppercase text-stone-700">{{ $reportTitle }}</p>
                <p class="text-xs font-black text-black">{{ $periodLabel }}</p>
                <p class="text-[10px] text-stone-500">Dicetak: {{ now()->timezone(config('app.timezone', 'Asia/Jakarta'))->locale('id')->translatedFormat('d F Y, H:i') }} WIB</p>
            </div>
        </div>
    </div>

    <!-- Navigation Tabs + Filter & Action Toolbar (Hidden on Print) -->
    <div class="bg-white rounded-2xl sm:rounded-3xl border border-stone-200/90 shadow-xs overflow-hidden print:hidden">

        <!-- 6 Jenis Laporan Tabs -->
        <div class="px-4 sm:px-5 pt-2 border-b border-stone-200 flex items-center gap-1 overflow-x-auto [scrollbar-width:none] [&::-webkit-scrollbar]:hidden">
            @foreach ($reportTabs as $tabKey => $tabLabel)
                @php
                    $isActiveTab = $reportType === $tabKey;
                    $tabParams = $sharedFilterParams;
                    if (in_array($tabKey, ['product', 'service'], true)) {
                        unset($tabParams['source']);
                    }
                    if ($tabKey !== 'summary') {
                        $tabParams['report'] = $tabKey;
                    }
                @endphp
                <a href="{{ route('admin.reports.index', $tabParams) }}"
                   class="whitespace-nowrap shrink-0 px-3.5 py-3 text-xs sm:text-sm font-bold border-b-2 transition-colors {{ $isActiveTab ? 'border-[#f97316] text-[#131b2e]' : 'border-transparent text-stone-500 hover:text-[#131b2e]' }}">
                    {{ $tabLabel }}
                </a>
            @endforeach
        </div>

        <!-- Single-Row Filter & Export Toolbar -->
        <div class="p-4 sm:p-5 flex flex-col xl:flex-row xl:items-center justify-between gap-3">
            @php
                $showSourceSelect = ! in_array($reportType, ['product', 'service'], true);
                $hasReportFilters = ($showSourceSelect && $source !== 'all') || $paymentMethod !== 'all' || $period !== 'all' || $startDate || $endDate;
            @endphp

            <form method="GET" action="{{ route('admin.reports.index') }}" class="flex flex-col sm:flex-row sm:flex-wrap sm:items-center gap-2 flex-1 min-w-0">
                @if($reportType !== 'summary')
                    <input type="hidden" name="report" value="{{ $reportType }}">
                @endif
                @if($period && $period !== 'custom' && $period !== 'all')
                    <input type="hidden" name="period" value="{{ $period }}">
                @endif

                <div class="{{ $showSourceSelect ? 'grid grid-cols-2 sm:flex' : 'flex' }} sm:items-center gap-2 w-full sm:w-auto">
                    @if($showSourceSelect)
                        <select name="source" onchange="this.form.submit()" aria-label="Sumber omzet"
                                class="w-full sm:w-auto min-w-0 px-3 py-2 sm:py-1.5 rounded-xl border border-stone-200 bg-stone-50 text-xs text-stone-700 font-medium focus:outline-none focus:ring-2 focus:ring-[#f97316] focus:bg-white">
                            <option value="all" {{ $source === 'all' ? 'selected' : '' }}>Semua Sumber</option>
                            <option value="product" {{ $source === 'product' ? 'selected' : '' }}>Produk Saja</option>
                            <option value="service" {{ $source === 'service' ? 'selected' : '' }}>Layanan Saja</option>
                        </select>
                    @endif

                    <select name="payment_method" onchange="this.form.submit()" aria-label="Metode pembayaran"
                            class="w-full sm:w-auto min-w-0 px-3 py-2 sm:py-1.5 rounded-xl border border-stone-200 bg-stone-50 text-xs text-stone-700 font-medium focus:outline-none focus:ring-2 focus:ring-[#f97316] focus:bg-white">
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

                @if($hasReportFilters)
                    <a href="{{ route('admin.reports.index', $reportType !== 'summary' ? ['report' => $reportType] : []) }}"
                       class="px-2.5 py-1.5 text-xs font-semibold text-stone-600 hover:text-[#131b2e] underline underline-offset-2 inline-flex items-center gap-1 self-start sm:self-center whitespace-nowrap">
                        <i data-lucide="rotate-ccw" class="w-3.5 h-3.5"></i> Reset Filter
                    </a>
                @endif
            </form>

            <div class="grid grid-cols-2 sm:flex sm:items-center gap-2 shrink-0">
                <a href="{{ route('admin.reports.export', array_filter($exportParams)) }}"
                   class="inline-flex items-center justify-center gap-2 px-4 py-2 bg-white hover:bg-stone-50 text-[#131b2e] border border-stone-300 rounded-xl text-xs font-bold transition-colors whitespace-nowrap shrink-0">
                    <i data-lucide="download" class="w-4 h-4 text-stone-600"></i>
                    <span>Ekspor CSV</span>
                </a>
                <button type="button" onclick="window.print()"
                        class="inline-flex items-center justify-center gap-2 px-4 py-2 bg-[#131b2e] hover:bg-stone-800 text-white rounded-xl text-xs font-bold transition-colors cursor-pointer whitespace-nowrap shrink-0">
                    <i data-lucide="printer" class="w-4 h-4"></i>
                    <span>Cetak / Ekspor PDF</span>
                </button>
            </div>
        </div>
    </div>

    <!-- Active Period Context Line -->
    <div class="flex flex-wrap items-center justify-between gap-2 px-1 print:hidden">
        <div class="flex items-center gap-2 text-xs sm:text-sm text-stone-600">
            <i data-lucide="calendar" class="w-4 h-4 text-stone-500 shrink-0"></i>
            <span>{{ $reportTitle }} — <strong class="text-[#131b2e]">{{ $periodLabel }}</strong></span>
        </div>
    </div>

    <!-- 4 Key Financial KPI Cards (Calm Neutral Readability) -->
    <div class="grid grid-cols-2 lg:grid-cols-4 gap-3 sm:gap-4 print:grid-cols-2 print:gap-3 print:break-inside-avoid">
        <div class="bg-white rounded-2xl p-4 sm:p-5 print:p-3.5 border border-stone-200/90 shadow-xs">
            <span class="text-xs font-bold text-stone-500 uppercase tracking-wider block">Total Omzet Masuk</span>
            <p class="text-lg sm:text-2xl font-black text-[#131b2e] tracking-tight tabular-nums mt-1.5 break-words">Rp {{ number_format($totalRevenue, 0, ',', '.') }}</p>
            <p class="text-xs text-stone-600 mt-1">{{ $totalCompletedCount }} transaksi lunas / selesai</p>
        </div>

        <div class="bg-white rounded-2xl p-4 sm:p-5 print:p-3.5 border border-stone-200/90 shadow-xs">
            <span class="text-xs font-bold text-stone-500 uppercase tracking-wider block">Omzet Produk Toko</span>
            <p class="text-lg sm:text-2xl font-black text-[#131b2e] tracking-tight tabular-nums mt-1.5 break-words">Rp {{ number_format($productRevenue, 0, ',', '.') }}</p>
            <p class="text-xs text-stone-600 mt-1">{{ $completedOrdersCount }} pesanan selesai ({{ $productSharePercent }}%)</p>
        </div>

        <div class="bg-white rounded-2xl p-4 sm:p-5 print:p-3.5 border border-stone-200/90 shadow-xs">
            <span class="text-xs font-bold text-stone-500 uppercase tracking-wider block">Omzet Layanan & Hotel</span>
            <p class="text-lg sm:text-2xl font-black text-[#131b2e] tracking-tight tabular-nums mt-1.5 break-words">Rp {{ number_format($serviceRevenue, 0, ',', '.') }}</p>
            <p class="text-xs text-stone-600 mt-1">{{ $completedBookingsCount }} reservasi selesai ({{ $serviceSharePercent }}%)</p>
        </div>

        <div class="bg-white rounded-2xl p-4 sm:p-5 print:p-3.5 border border-stone-200/90 shadow-xs">
            <span class="text-xs font-bold text-stone-500 uppercase tracking-wider block">Potensi Omzet Berjalan</span>
            <p class="text-lg sm:text-2xl font-black text-[#131b2e] tracking-tight tabular-nums mt-1.5 break-words">Rp {{ number_format($potentialRevenue, 0, ',', '.') }}</p>
            <p class="text-xs text-stone-600 mt-1">{{ $pendingOrdersCount + $activeBookingsCount }} transaksi masih aktif</p>
        </div>
    </div>

    {{-- ===================================================================== --}}
    {{-- TAB 1, 2, 3: LAPORAN PENJUALAN HARIAN / MINGGUAN / BULANAN             --}}
    {{-- ===================================================================== --}}
    @if (in_array($reportType, ['daily', 'weekly', 'monthly'], true))
        @php
            $periodicRows = match ($reportType) {
                'daily' => $dailySales,
                'weekly' => $weeklySales,
                default => $monthlySales,
            };
            $periodicColHeading = match ($reportType) {
                'daily' => 'Tanggal',
                'weekly' => 'Periode Minggu',
                default => 'Bulan',
            };
            $periodicSubtitle = match ($reportType) {
                'daily' => 'Rekap penjualan transaksi selesai/lunas yang dikelompokkan per tanggal.',
                'weekly' => 'Rekap penjualan transaksi selesai/lunas yang dikelompokkan per minggu (Senin–Minggu).',
                default => 'Rekap penjualan transaksi selesai/lunas yang dikelompokkan per bulan.',
            };
        @endphp

        <div class="bg-white rounded-2xl sm:rounded-3xl border border-stone-200/90 shadow-xs overflow-hidden print:border-stone-300 print:rounded-xl">
            <div class="p-5 sm:p-6 print:p-4 border-b border-stone-200 flex flex-col sm:flex-row sm:items-center justify-between gap-2">
                <div>
                    <h3 class="font-extrabold text-base sm:text-lg text-[#131b2e]">{{ $reportTitle }}</h3>
                    <p class="text-xs sm:text-sm text-stone-600 mt-0.5">{{ $periodicSubtitle }}</p>
                </div>
                <span class="text-xs sm:text-sm font-medium text-stone-600">{{ count($periodicRows) }} periode tercatat</span>
            </div>

            @if (count($periodicRows) > 0)
                @php
                    $chartRows = array_reverse(array_slice($periodicRows, 0, 12));
                    $chartMax = max(array_map(static fn (array $r): int => (int) $r['total_revenue'], $chartRows) ?: [1]);
                    $chartMax = max($chartMax, 1);
                @endphp
                <div class="p-5 sm:p-6 print:p-4 border-b border-stone-200 bg-stone-50/40 print:break-inside-avoid">
                    <div class="flex flex-wrap items-center justify-between gap-2 mb-4">
                        <span class="text-xs font-bold text-stone-600 uppercase tracking-wider">Diagram Perbandingan Omzet ({{ count($chartRows) }} Periode Terakhir)</span>
                        <div class="flex items-center gap-4 text-xs font-semibold text-stone-700">
                            <span class="inline-flex items-center gap-1.5"><span class="w-2.5 h-2.5 rounded-xs bg-slate-700"></span> Produk</span>
                            <span class="inline-flex items-center gap-1.5"><span class="w-2.5 h-2.5 rounded-xs bg-[#f97316]"></span> Layanan</span>
                        </div>
                    </div>
                    <div class="h-40 flex items-end gap-2 sm:gap-3 border-b border-stone-200 px-1 pt-4">
                        @foreach ($chartRows as $cRow)
                            @php
                                $totalPct = (int) round(($cRow['total_revenue'] / $chartMax) * 100);
                                $prodPct = $cRow['total_revenue'] > 0 ? (int) round(($cRow['product_revenue'] / $cRow['total_revenue']) * 100) : 0;
                                $svcPct = $cRow['total_revenue'] > 0 ? max(0, 100 - $prodPct) : 0;
                            @endphp
                            <div class="relative flex-1 h-full flex flex-col items-center justify-end group" tabindex="0">
                                <div class="pointer-events-none opacity-0 group-hover:opacity-100 group-focus:opacity-100 transition-opacity duration-150 absolute -top-1 left-1/2 -translate-x-1/2 -translate-y-full z-20 w-max rounded-xl bg-[#131b2e] text-white px-3 py-2 text-[11px] shadow-lg print:hidden">
                                    <p class="font-bold">{{ $cRow['label'] }}</p>
                                    <p class="font-black text-orange-300 tabular-nums">Rp {{ number_format($cRow['total_revenue'], 0, ',', '.') }}</p>
                                    <p class="text-stone-300 tabular-nums">Produk: Rp {{ number_format($cRow['product_revenue'], 0, ',', '.') }} · Layanan: Rp {{ number_format($cRow['service_revenue'], 0, ',', '.') }}</p>
                                </div>
                                <div class="w-full max-w-[42px] rounded-t-lg overflow-hidden flex flex-col justify-end bg-stone-200/70 transition-all duration-300"
                                     style="height: {{ $cRow['total_revenue'] > 0 ? max($totalPct, 6) : 3 }}%;">
                                    @if ($cRow['total_revenue'] > 0)
                                        <div class="w-full bg-[#f97316]" style="height: {{ $svcPct }}%;"></div>
                                        <div class="w-full bg-slate-700" style="height: {{ $prodPct }}%;"></div>
                                    @endif
                                </div>
                            </div>
                        @endforeach
                    </div>
                    <div class="flex items-center gap-2 sm:gap-3 px-1 pt-2">
                        @foreach ($chartRows as $cRow)
                            <span class="flex-1 text-center text-[11px] font-medium text-stone-600 truncate" title="{{ $cRow['label'] }}">
                                {{ \Illuminate\Support\Str::limit($cRow['label'], 12, '') }}
                            </span>
                        @endforeach
                    </div>
                </div>
            @endif

            <div class="overflow-x-auto print:overflow-visible">
                <table class="w-full text-left text-sm print:text-xs text-[#131b2e]">
                    <thead class="bg-stone-50 text-stone-600 font-bold uppercase tracking-wider text-xs print:text-[10px] border-b border-stone-200">
                        <tr>
                            <th class="px-5 py-3.5 print:px-3 print:py-2.5">{{ $periodicColHeading }}</th>
                            <th class="px-5 py-3.5 print:px-3 print:py-2.5">Transaksi Produk</th>
                            <th class="px-5 py-3.5 print:px-3 print:py-2.5">Transaksi Layanan</th>
                            <th class="px-5 py-3.5 print:px-3 print:py-2.5">Omzet Produk</th>
                            <th class="px-5 py-3.5 print:px-3 print:py-2.5">Omzet Layanan</th>
                            <th class="px-5 py-3.5 print:px-3 print:py-2.5">Total Omzet</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-stone-200/80">
                        @forelse ($periodicRows as $row)
                            <tr class="hover:bg-stone-50/70 transition-colors">
                                <td class="px-5 py-3.5 print:px-3 print:py-2 font-semibold text-[#131b2e]">{{ $row['label'] }}</td>
                                <td class="px-5 py-3.5 print:px-3 print:py-2 text-stone-700 tabular-nums">{{ $row['order_count'] }} pesanan</td>
                                <td class="px-5 py-3.5 print:px-3 print:py-2 text-stone-700 tabular-nums">{{ $row['booking_count'] }} reservasi</td>
                                <td class="px-5 py-3.5 print:px-3 print:py-2 text-stone-800 tabular-nums whitespace-nowrap">Rp {{ number_format($row['product_revenue'], 0, ',', '.') }}</td>
                                <td class="px-5 py-3.5 print:px-3 print:py-2 text-stone-800 tabular-nums whitespace-nowrap">Rp {{ number_format($row['service_revenue'], 0, ',', '.') }}</td>
                                <td class="px-5 py-3.5 print:px-3 print:py-2 font-bold text-[#131b2e] tabular-nums whitespace-nowrap">Rp {{ number_format($row['total_revenue'], 0, ',', '.') }}</td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="px-6 py-12 text-center text-stone-500 text-sm">
                                    Belum ada transaksi selesai pada periode ini.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                    @if (count($periodicRows) > 0)
                        <tfoot class="bg-stone-50 border-t-2 border-stone-300 font-bold text-[#131b2e]">
                            <tr>
                                <td class="px-5 py-3.5 print:px-3 print:py-2.5 uppercase text-xs tracking-wider">Total</td>
                                <td class="px-5 py-3.5 print:px-3 print:py-2.5 tabular-nums">{{ $completedOrdersCount }} pesanan</td>
                                <td class="px-5 py-3.5 print:px-3 print:py-2.5 tabular-nums">{{ $completedBookingsCount }} reservasi</td>
                                <td class="px-5 py-3.5 print:px-3 print:py-2.5 tabular-nums whitespace-nowrap">Rp {{ number_format($productRevenue, 0, ',', '.') }}</td>
                                <td class="px-5 py-3.5 print:px-3 print:py-2.5 tabular-nums whitespace-nowrap">Rp {{ number_format($serviceRevenue, 0, ',', '.') }}</td>
                                <td class="px-5 py-3.5 print:px-3 print:py-2.5 tabular-nums whitespace-nowrap">Rp {{ number_format($totalRevenue, 0, ',', '.') }}</td>
                            </tr>
                        </tfoot>
                    @endif
                </table>
            </div>
        </div>

    {{-- ===================================================================== --}}
    {{-- TAB 4: LAPORAN PENJUALAN PER PRODUK                                    --}}
    {{-- ===================================================================== --}}
    @elseif ($reportType === 'product')
        <div class="bg-white rounded-2xl sm:rounded-3xl border border-stone-200/90 shadow-xs overflow-hidden print:border-stone-300 print:rounded-xl">
            <div class="p-5 sm:p-6 print:p-4 border-b border-stone-200 flex flex-col sm:flex-row sm:items-center justify-between gap-2">
                <div>
                    <h3 class="font-extrabold text-base sm:text-lg text-[#131b2e]">Laporan Penjualan per Produk</h3>
                    <p class="text-xs sm:text-sm text-stone-600 mt-0.5">Daftar lengkap seluruh produk terjual dari pesanan selesai pada periode terpilih.</p>
                </div>
                <span class="text-xs sm:text-sm font-medium text-stone-600">{{ count($productSales) }} produk terjual</span>
            </div>

            <div class="overflow-x-auto print:overflow-visible">
                <table class="w-full text-left text-sm print:text-xs text-[#131b2e]">
                    <thead class="bg-stone-50 text-stone-600 font-bold uppercase tracking-wider text-xs print:text-[10px] border-b border-stone-200">
                        <tr>
                            <th class="px-5 py-3.5 print:px-3 print:py-2.5 w-12">No</th>
                            <th class="px-5 py-3.5 print:px-3 print:py-2.5">Nama Produk</th>
                            <th class="px-5 py-3.5 print:px-3 print:py-2.5">Kategori</th>
                            <th class="px-5 py-3.5 print:px-3 print:py-2.5">Qty Terjual</th>
                            <th class="px-5 py-3.5 print:px-3 print:py-2.5">Total Omzet</th>
                            <th class="px-5 py-3.5 print:px-3 print:py-2.5">Kontribusi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-stone-200/80">
                        @forelse ($productSales as $idx => $item)
                            <tr class="hover:bg-stone-50/70 transition-colors">
                                <td class="px-5 py-3.5 print:px-3 print:py-2 text-stone-500 tabular-nums">{{ $idx + 1 }}</td>
                                <td class="px-5 py-3.5 print:px-3 print:py-2 font-semibold text-[#131b2e]">{{ $item['name'] }}</td>
                                <td class="px-5 py-3.5 print:px-3 print:py-2 text-stone-700">{{ $item['category_name'] }}</td>
                                <td class="px-5 py-3.5 print:px-3 print:py-2 text-stone-800 tabular-nums whitespace-nowrap">{{ $item['total_qty'] }} pcs</td>
                                <td class="px-5 py-3.5 print:px-3 print:py-2 font-bold text-[#131b2e] tabular-nums whitespace-nowrap">Rp {{ number_format($item['total_sales'], 0, ',', '.') }}</td>
                                <td class="px-5 py-3.5 print:px-3 print:py-2 text-stone-700 tabular-nums whitespace-nowrap">
                                    <div class="flex items-center gap-2.5">
                                        <div class="w-20 h-2 bg-stone-100 rounded-full overflow-hidden shrink-0 hidden sm:block print:block">
                                            <div class="h-full bg-slate-700 rounded-full" style="width: {{ min(100, $item['share_percent']) }}%"></div>
                                        </div>
                                        <span>{{ $item['share_percent'] }}%</span>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="px-6 py-12 text-center text-stone-500 text-sm">
                                    Belum ada penjualan produk selesai pada periode ini.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                    @if (count($productSales) > 0)
                        <tfoot class="bg-stone-50 border-t-2 border-stone-300 font-bold text-[#131b2e]">
                            <tr>
                                <td colspan="3" class="px-5 py-3.5 print:px-3 print:py-2.5 uppercase text-xs tracking-wider">Total Penjualan Produk (Subtotal Item)</td>
                                <td class="px-5 py-3.5 print:px-3 print:py-2.5 tabular-nums whitespace-nowrap">{{ $productSalesTotalQty }} pcs</td>
                                <td class="px-5 py-3.5 print:px-3 print:py-2.5 tabular-nums whitespace-nowrap">Rp {{ number_format($productSalesTotalAmount, 0, ',', '.') }}</td>
                                <td class="px-5 py-3.5 print:px-3 print:py-2.5 tabular-nums">100%</td>
                            </tr>
                        </tfoot>
                    @endif
                </table>
            </div>
        </div>

    {{-- ===================================================================== --}}
    {{-- TAB 5: LAPORAN PENJUALAN PER LAYANAN                                   --}}
    {{-- ===================================================================== --}}
    @elseif ($reportType === 'service')
        <div class="bg-white rounded-2xl sm:rounded-3xl border border-stone-200/90 shadow-xs overflow-hidden print:border-stone-300 print:rounded-xl">
            <div class="p-5 sm:p-6 print:p-4 border-b border-stone-200 flex flex-col sm:flex-row sm:items-center justify-between gap-2">
                <div>
                    <h3 class="font-extrabold text-base sm:text-lg text-[#131b2e]">Laporan Penjualan per Layanan</h3>
                    <p class="text-xs sm:text-sm text-stone-600 mt-0.5">Daftar lengkap paket layanan Grooming, Dokter Hewan, dan Pet Hotel yang telah selesai.</p>
                </div>
                <span class="text-xs sm:text-sm font-medium text-stone-600">{{ count($serviceSales) }} paket dipesan</span>
            </div>

            <div class="overflow-x-auto print:overflow-visible">
                <table class="w-full text-left text-sm print:text-xs text-[#131b2e]">
                    <thead class="bg-stone-50 text-stone-600 font-bold uppercase tracking-wider text-xs print:text-[10px] border-b border-stone-200">
                        <tr>
                            <th class="px-5 py-3.5 print:px-3 print:py-2.5 w-12">No</th>
                            <th class="px-5 py-3.5 print:px-3 print:py-2.5">Nama Paket Layanan</th>
                            <th class="px-5 py-3.5 print:px-3 print:py-2.5">Jenis Layanan</th>
                            <th class="px-5 py-3.5 print:px-3 print:py-2.5">Jumlah Reservasi</th>
                            <th class="px-5 py-3.5 print:px-3 print:py-2.5">Biaya Antar-Jemput</th>
                            <th class="px-5 py-3.5 print:px-3 print:py-2.5">Total Omzet</th>
                            <th class="px-5 py-3.5 print:px-3 print:py-2.5">Kontribusi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-stone-200/80">
                        @forelse ($serviceSales as $idx => $svc)
                            <tr class="hover:bg-stone-50/70 transition-colors">
                                <td class="px-5 py-3.5 print:px-3 print:py-2 text-stone-500 tabular-nums">{{ $idx + 1 }}</td>
                                <td class="px-5 py-3.5 print:px-3 print:py-2 font-semibold text-[#131b2e]">{{ $svc['name'] }}</td>
                                <td class="px-5 py-3.5 print:px-3 print:py-2 text-stone-700">{{ $svc['type_label'] }}</td>
                                <td class="px-5 py-3.5 print:px-3 print:py-2 text-stone-800 tabular-nums whitespace-nowrap">{{ $svc['booking_count'] }} kali</td>
                                <td class="px-5 py-3.5 print:px-3 print:py-2 text-stone-700 tabular-nums whitespace-nowrap">Rp {{ number_format($svc['delivery_fee_total'], 0, ',', '.') }}</td>
                                <td class="px-5 py-3.5 print:px-3 print:py-2 font-bold text-[#131b2e] tabular-nums whitespace-nowrap">Rp {{ number_format($svc['total_revenue'], 0, ',', '.') }}</td>
                                <td class="px-5 py-3.5 print:px-3 print:py-2 text-stone-700 tabular-nums whitespace-nowrap">
                                    @php
                                        $svcBarColor = match ($svc['type_label']) {
                                            'Dokter Hewan' => 'bg-emerald-600',
                                            'Pet Hotel' => 'bg-amber-500',
                                            default => 'bg-[#f97316]',
                                        };
                                    @endphp
                                    <div class="flex items-center gap-2.5">
                                        <div class="w-20 h-2 bg-stone-100 rounded-full overflow-hidden shrink-0 hidden sm:block print:block">
                                            <div class="h-full {{ $svcBarColor }} rounded-full" style="width: {{ min(100, $svc['share_percent']) }}%"></div>
                                        </div>
                                        <span>{{ $svc['share_percent'] }}%</span>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="7" class="px-6 py-12 text-center text-stone-500 text-sm">
                                    Belum ada reservasi layanan selesai pada periode ini.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                    @if (count($serviceSales) > 0)
                        <tfoot class="bg-stone-50 border-t-2 border-stone-300 font-bold text-[#131b2e]">
                            <tr>
                                <td colspan="3" class="px-5 py-3.5 print:px-3 print:py-2.5 uppercase text-xs tracking-wider">Total Penjualan Layanan</td>
                                <td class="px-5 py-3.5 print:px-3 print:py-2.5 tabular-nums whitespace-nowrap">{{ $serviceSalesTotalCount }} kali</td>
                                <td class="px-5 py-3.5 print:px-3 print:py-2.5 tabular-nums whitespace-nowrap">Rp {{ number_format($serviceSalesTotalDelivery, 0, ',', '.') }}</td>
                                <td class="px-5 py-3.5 print:px-3 print:py-2.5 tabular-nums whitespace-nowrap">Rp {{ number_format($serviceSalesTotalAmount, 0, ',', '.') }}</td>
                                <td class="px-5 py-3.5 print:px-3 print:py-2.5 tabular-nums">100%</td>
                            </tr>
                        </tfoot>
                    @endif
                </table>
            </div>
        </div>

    {{-- ===================================================================== --}}
    {{-- DEFAULT TAB: RINGKASAN KEUANGAN & BUKU TRANSAKSI                       --}}
    {{-- ===================================================================== --}}
    @else
        <!-- Komposisi Omzet & Rekap Metode Pembayaran (Clean Neutral 2-Column Layout) -->
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-6 items-stretch print:grid-cols-1 print:gap-4">

            <!-- Left (7 cols): Komposisi & Rincian Omzet -->
            <div class="lg:col-span-7 print:col-span-1 bg-white rounded-2xl sm:rounded-3xl p-5 sm:p-6 print:p-4 border border-stone-200/90 shadow-xs space-y-5 print:break-inside-avoid">
                <div>
                    <h3 class="font-extrabold text-[#131b2e] text-base sm:text-lg">Komposisi & Distribusi Sumber Omzet</h3>
                    <p class="text-xs sm:text-sm text-stone-600 mt-0.5">Perbandingan kontribusi produk retail, grooming, dokter hewan, dan pet hotel.</p>
                </div>

                @php
                    $prodPctBar = $totalRevenue > 0 ? round(($productRevenue / $totalRevenue) * 100, 1) : 0;
                    $groomPctBar = $totalRevenue > 0 ? round(($groomingRevenue / $totalRevenue) * 100, 1) : 0;
                    $vetPctBar = $totalRevenue > 0 ? round(($vetRevenue / $totalRevenue) * 100, 1) : 0;
                    $hotelPctBar = $totalRevenue > 0 ? max(0, round(100 - $prodPctBar - $groomPctBar - $vetPctBar, 1)) : 0;
                @endphp

                <!-- Diagram Batang Proporsi 4 Sumber Omzet -->
                <div class="space-y-2.5">
                    <div class="h-3.5 w-full bg-stone-100 rounded-full overflow-hidden flex">
                        @if ($totalRevenue > 0)
                            @if ($prodPctBar > 0)
                                <div style="width: {{ $prodPctBar }}%" class="bg-slate-700 transition-all duration-500" title="Produk Toko ({{ $prodPctBar }}%)"></div>
                            @endif
                            @if ($groomPctBar > 0)
                                <div style="width: {{ $groomPctBar }}%" class="bg-[#f97316] transition-all duration-500" title="Grooming ({{ $groomPctBar }}%)"></div>
                            @endif
                            @if ($vetPctBar > 0)
                                <div style="width: {{ $vetPctBar }}%" class="bg-emerald-600 transition-all duration-500" title="Dokter Hewan ({{ $vetPctBar }}%)"></div>
                            @endif
                            @if ($hotelPctBar > 0)
                                <div style="width: {{ $hotelPctBar }}%" class="bg-amber-500 transition-all duration-500" title="Pet Hotel ({{ $hotelPctBar }}%)"></div>
                            @endif
                        @endif
                    </div>
                    <div class="flex flex-wrap items-center gap-x-4 gap-y-1.5 text-xs font-medium text-stone-700">
                        <span class="inline-flex items-center gap-1.5"><span class="w-2.5 h-2.5 rounded-full bg-slate-700 shrink-0"></span> Produk {{ $prodPctBar }}%</span>
                        <span class="inline-flex items-center gap-1.5"><span class="w-2.5 h-2.5 rounded-full bg-[#f97316] shrink-0"></span> Grooming {{ $groomPctBar }}%</span>
                        <span class="inline-flex items-center gap-1.5"><span class="w-2.5 h-2.5 rounded-full bg-emerald-600 shrink-0"></span> Dokter Hewan {{ $vetPctBar }}%</span>
                        <span class="inline-flex items-center gap-1.5"><span class="w-2.5 h-2.5 rounded-full bg-amber-500 shrink-0"></span> Pet Hotel {{ $hotelPctBar }}%</span>
                    </div>
                </div>

                <!-- Clean 4-Pillar Breakdown -->
                <div class="grid grid-cols-2 sm:grid-cols-4 gap-3">
                    <div class="p-3.5 rounded-2xl bg-stone-50 border border-stone-200/80 space-y-1 min-w-0">
                        <span class="text-xs font-semibold text-stone-600 flex items-center gap-1.5"><span class="w-2 h-2 rounded-full bg-slate-700 shrink-0"></span> Produk Toko</span>
                        <p class="text-sm sm:text-base font-black text-[#131b2e] tabular-nums break-words">Rp {{ number_format($productRevenue, 0, ',', '.') }}</p>
                        <span class="text-xs text-stone-500 block">{{ $completedOrdersCount }} pesanan</span>
                    </div>
                    <div class="p-3.5 rounded-2xl bg-stone-50 border border-stone-200/80 space-y-1 min-w-0">
                        <span class="text-xs font-semibold text-stone-600 flex items-center gap-1.5"><span class="w-2 h-2 rounded-full bg-[#f97316] shrink-0"></span> Grooming</span>
                        <p class="text-sm sm:text-base font-black text-[#131b2e] tabular-nums break-words">Rp {{ number_format($groomingRevenue, 0, ',', '.') }}</p>
                        <span class="text-xs text-stone-500 block">{{ $groomingCount }} reservasi</span>
                    </div>
                    <div class="p-3.5 rounded-2xl bg-stone-50 border border-stone-200/80 space-y-1 min-w-0">
                        <span class="text-xs font-semibold text-stone-600 flex items-center gap-1.5"><span class="w-2 h-2 rounded-full bg-emerald-600 shrink-0"></span> Dokter Hewan</span>
                        <p class="text-sm sm:text-base font-black text-[#131b2e] tabular-nums break-words">Rp {{ number_format($vetRevenue, 0, ',', '.') }}</p>
                        <span class="text-xs text-stone-500 block">{{ $vetCount }} pasien</span>
                    </div>
                    <div class="p-3.5 rounded-2xl bg-stone-50 border border-stone-200/80 space-y-1 min-w-0">
                        <span class="text-xs font-semibold text-stone-600 flex items-center gap-1.5"><span class="w-2 h-2 rounded-full bg-amber-500 shrink-0"></span> Pet Hotel</span>
                        <p class="text-sm sm:text-base font-black text-[#131b2e] tabular-nums break-words">Rp {{ number_format($boardingRevenue, 0, ',', '.') }}</p>
                        <span class="text-xs text-stone-500 block">{{ $boardingCount }} menginap</span>
                    </div>
                </div>

                <!-- Rincian Omzet Bersih vs Biaya Tambahan -->
                <div class="p-4 rounded-2xl bg-stone-50 border border-stone-200/80 space-y-3">
                    <div class="flex items-center justify-between">
                        <span class="text-xs font-bold text-stone-600 uppercase tracking-wider">Rincian Omzet Bersih vs Biaya Tambahan</span>
                        <span class="text-xs text-stone-500">Transaksi Lunas</span>
                    </div>
                    <div class="grid grid-cols-2 sm:grid-cols-4 gap-3 text-sm">
                        <div>
                            <span class="text-xs text-stone-500 block">Omzet Bersih</span>
                            <span class="font-bold text-[#131b2e] tabular-nums block mt-0.5">Rp {{ number_format($netProductAndServiceRevenue, 0, ',', '.') }}</span>
                        </div>
                        <div>
                            <span class="text-xs text-stone-500 block">Ongkir Kurir</span>
                            <span class="font-bold text-[#131b2e] tabular-nums block mt-0.5">Rp {{ number_format($shippingFeesTotal, 0, ',', '.') }}</span>
                        </div>
                        <div>
                            <span class="text-xs text-stone-500 block">Antar-Jemput</span>
                            <span class="font-bold text-[#131b2e] tabular-nums block mt-0.5">Rp {{ number_format($deliveryFeesTotal, 0, ',', '.') }}</span>
                        </div>
                        <div>
                            <span class="text-xs text-stone-500 block">Kode Unik</span>
                            <span class="font-bold text-[#131b2e] tabular-nums block mt-0.5">Rp {{ number_format($uniqueCodesTotal, 0, ',', '.') }}</span>
                        </div>
                    </div>
                </div>

                <!-- Ringkasan Operasional -->
                <div class="pt-4 border-t border-stone-200/80 grid grid-cols-2 sm:grid-cols-4 gap-4">
                    <div>
                        <span class="text-xs text-stone-500 block">Rata-rata Order</span>
                        <span class="text-sm sm:text-base font-bold text-[#131b2e] tabular-nums mt-0.5 block">
                            Rp {{ number_format($totalCompletedCount > 0 ? (int) ($totalRevenue / $totalCompletedCount) : 0, 0, ',', '.') }}
                        </span>
                    </div>
                    <div>
                        <span class="text-xs text-stone-500 block">Total Transaksi Masuk</span>
                        <span class="text-sm sm:text-base font-bold text-[#131b2e] tabular-nums mt-0.5 block">{{ $totalAllCount }} transaksi</span>
                    </div>
                    <div>
                        <span class="text-xs text-stone-500 block">Konversi Selesai</span>
                        <span class="text-sm sm:text-base font-bold text-emerald-700 tabular-nums mt-0.5 block">
                            {{ $totalAllCount > 0 ? round(($totalCompletedCount / $totalAllCount) * 100, 0) : 0 }}%
                        </span>
                    </div>
                    <div>
                        <span class="text-xs text-stone-500 block">Dibatalkan ({{ $cancelRatePercent }}%)</span>
                        <span class="text-sm sm:text-base font-bold {{ $totalCancelledCount > 0 ? 'text-rose-600' : 'text-[#131b2e]' }} tabular-nums mt-0.5 block">{{ $totalCancelledCount }} transaksi</span>
                        <span class="text-xs text-stone-500 tabular-nums block">Rp {{ number_format($cancelledRevenue, 0, ',', '.') }}</span>
                    </div>
                </div>
            </div>

            <!-- Right (5 cols): Rekap Metode Pembayaran -->
            <div class="lg:col-span-5 print:col-span-1 bg-white rounded-2xl sm:rounded-3xl p-5 sm:p-6 print:p-4 border border-stone-200/90 shadow-xs flex flex-col justify-between space-y-5 print:break-inside-avoid">
                <div class="space-y-4">
                    <div class="border-b border-stone-200/80 pb-3">
                        <h3 class="font-extrabold text-base text-[#131b2e]">Rekap Metode Pembayaran</h3>
                        <p class="text-xs text-stone-600 mt-0.5">Rekonsiliasi pemasukan QRIS, Transfer Bank, dan Kas Tunai.</p>
                    </div>

                    <div class="space-y-4">
                        @foreach($paymentBreakdown as $payKey => $payRow)
                            @php
                                $payBarColor = match ($payKey) {
                                    'qris' => 'bg-[#f97316]',
                                    'bank_transfer' => 'bg-sky-600',
                                    default => 'bg-emerald-600',
                                };
                            @endphp
                            <div class="space-y-1.5">
                                <div class="flex items-center justify-between text-sm gap-2">
                                    <div class="min-w-0 flex items-center gap-2">
                                        <span class="w-2.5 h-2.5 rounded-full {{ $payBarColor }} shrink-0"></span>
                                        <span class="font-semibold text-[#131b2e]">{{ $payRow['label'] }}</span>
                                        <span class="text-xs text-stone-500">({{ $payRow['count'] }})</span>
                                    </div>
                                    <span class="font-bold text-[#131b2e] tabular-nums whitespace-nowrap">Rp {{ number_format($payRow['amount'], 0, ',', '.') }}</span>
                                </div>
                                <div class="h-2.5 w-full bg-stone-100 rounded-full overflow-hidden">
                                    <div class="h-full {{ $payBarColor }} rounded-full transition-all duration-500" style="width: {{ $payRow['percent'] }}%"></div>
                                </div>
                                <p class="text-xs text-stone-500 text-right tabular-nums">{{ $payRow['percent'] }}% dari total omzet</p>
                            </div>
                        @endforeach
                    </div>
                </div>

                <div class="pt-4 border-t border-stone-200/80 flex items-center justify-between text-xs sm:text-sm">
                    <span class="font-semibold text-stone-600">Total Terkumpul</span>
                    <span class="font-black text-[#131b2e] tabular-nums">Rp {{ number_format($totalRevenue, 0, ',', '.') }}</span>
                </div>
            </div>
        </div>

        <!-- Detailed Transactions Ledger Table (Monochrome, High Readability) -->
        <div class="bg-white rounded-2xl sm:rounded-3xl border border-stone-200/90 shadow-xs overflow-hidden print:border-stone-300 print:rounded-xl print:mt-4">
            <div class="p-5 sm:p-6 print:p-3.5 border-b border-stone-200 flex flex-col sm:flex-row sm:items-center justify-between gap-2">
                <div>
                    <h3 class="font-extrabold text-base sm:text-lg text-[#131b2e]">Rincian Buku Transaksi & Omzet Terkini</h3>
                    <p class="text-xs sm:text-sm text-stone-600 mt-0.5">Daftar transaksi pesanan produk dan reservasi anabul pada periode terpilih.</p>
                </div>
                <span class="text-xs sm:text-sm text-stone-600 font-medium">Menampilkan {{ $recentTransactions->count() }} transaksi terakhir</span>
            </div>

            <div class="overflow-x-auto print:overflow-visible">
                <table class="w-full text-left text-sm print:text-[10px] text-[#131b2e]">
                    <thead class="bg-stone-50 text-stone-600 font-bold uppercase tracking-wider text-xs print:text-[9px] border-b border-stone-200">
                        <tr>
                            <th class="px-4 py-3.5 print:px-2 print:py-2">Tanggal</th>
                            <th class="px-4 py-3.5 print:px-2 print:py-2">Kode</th>
                            <th class="px-4 py-3.5 print:px-2 print:py-2">Kategori</th>
                            <th class="px-4 py-3.5 print:px-2 print:py-2">Pelanggan</th>
                            <th class="px-4 py-3.5 print:px-2 print:py-2">Rincian</th>
                            <th class="px-4 py-3.5 print:px-2 print:py-2">Status</th>
                            <th class="px-4 py-3.5 print:px-2 print:py-2">Nilai Omzet</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-stone-200/80">
                        @forelse($recentTransactions as $tx)
                            <tr class="hover:bg-stone-50/70 transition-colors">
                                <td class="px-4 py-3.5 print:px-2 print:py-2 whitespace-nowrap text-stone-700 text-xs print:text-[9px]">
                                    <span class="font-medium text-[#131b2e] block">{{ $tx['date']->timezone(config('app.timezone', 'Asia/Jakarta'))->locale('id')->translatedFormat('d M Y') }}</span>
                                    <span class="text-stone-500">{{ $tx['date']->timezone(config('app.timezone', 'Asia/Jakarta'))->translatedFormat('H:i') }} WIB</span>
                                </td>

                                <td class="px-4 py-3.5 print:px-2 print:py-2 whitespace-nowrap print:whitespace-normal font-mono text-xs print:text-[9px] font-semibold text-[#131b2e]">
                                    {{ $tx['code'] }}
                                </td>

                                <td class="px-4 py-3.5 print:px-2 print:py-2 whitespace-nowrap text-xs sm:text-sm print:text-[10px] font-medium text-stone-700">
                                    {{ $tx['category'] }}
                                </td>

                                <td class="px-4 py-3.5 print:px-2 print:py-2 whitespace-nowrap print:whitespace-normal print:max-w-[95px]">
                                    <span class="font-semibold text-[#131b2e] block print:leading-tight">{{ $tx['customer_name'] }}</span>
                                    <span class="text-xs print:text-[9px] text-stone-500">{{ $tx['customer_phone'] }}</span>
                                </td>

                                <td class="px-4 py-3.5 print:px-2 print:py-2 max-w-xs print:max-w-[140px] text-stone-700">
                                    <p class="truncate print:whitespace-normal print:leading-tight text-xs sm:text-sm print:text-[10px]">{{ $tx['details'] }}</p>
                                    <span class="text-xs print:text-[8.5px] text-stone-500">{{ $tx['delivery_method_label'] }} · {{ $tx['payment_method_label'] }}</span>
                                </td>

                                <td class="px-4 py-3.5 print:px-2 print:py-2 whitespace-nowrap text-xs sm:text-sm print:text-[10px]">
                                    @if($tx['status'] === 'completed')
                                        <span class="font-semibold text-[#131b2e]">Selesai / Lunas</span>
                                    @elseif($tx['status'] === 'cancelled')
                                        <span class="font-medium text-stone-500">Dibatalkan</span>
                                    @else
                                        <span class="font-medium text-stone-700">{{ $tx['status_label'] }}</span>
                                    @endif
                                </td>

                                <td class="px-4 py-3.5 print:px-2 print:py-2 whitespace-nowrap font-bold text-[#131b2e] tabular-nums">
                                    Rp {{ number_format($tx['amount'], 0, ',', '.') }}
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="7" class="px-6 py-12 text-center text-stone-500">
                                    <p class="font-bold text-sm text-[#131b2e]">Belum ada transaksi</p>
                                    <p class="text-xs text-stone-500 mt-1">Data penjualan produk atau booking layanan akan otomatis terdata di sini.</p>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    @endif

    <!-- Print Only Signature & Notes Block -->
    <div class="hidden print:block pt-8 mt-8 border-t border-stone-300 print:break-inside-avoid">
        <div class="grid grid-cols-2 gap-8 text-center text-xs">
            <div>
                <p class="text-stone-600 mb-16">Dibuat oleh (Admin Toko):</p>
                <p class="font-bold underline text-black">{{ auth()->user()->name ?? 'Administrator Toko' }}</p>
                <p class="text-stone-600 text-[10px]">Staff MEOW Pet Shop n Care</p>
            </div>
            <div>
                <p class="text-stone-600 mb-16">Disetujui oleh (Owner / Manajer):</p>
                <p class="font-bold underline text-black">( ............................................ )</p>
                <p class="text-stone-600 text-[10px]">MEOW Pet Shop n Care Purwokerto</p>
            </div>
        </div>
    </div>

</div>
@endsection
