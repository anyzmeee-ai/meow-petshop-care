@extends('layouts.admin')

@section('title', 'Dashboard Utama')
@section('page_title', 'Dashboard Ringkasan')
@section('page_subtitle', 'Pantau metrik penjualan produk, antrean booking layanan, dan kapasitas pet hotel hari ini.')

@section('content')
<div class="space-y-8">

    <!-- 4 Key Statistics Cards (Dynamic from Database) -->
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-5">
        
        <!-- Card 1: Omzet Total -->
        <div class="bg-[#FCFAF6] rounded-3xl p-6 border border-[#E2E0D8] shadow-xs hover:shadow-md transition-all group">
            <div class="flex items-center justify-between mb-3.5">
                <span class="text-[11px] font-bold text-[#6A6C70] uppercase tracking-wider">Total Pendapatan</span>
                <div class="w-10 h-10 rounded-2xl bg-[#EFEFEA] text-[#6A6C70] flex items-center justify-center border border-[#E2E0D8] group-hover:bg-orange-50 group-hover:text-[#D95D28] group-hover:border-orange-200 transition-colors">
                    <i data-lucide="wallet" class="w-5 h-5"></i>
                </div>
            </div>
            <div class="space-y-1">
                <h3 class="text-2xl font-black text-[#2D2E31] tracking-tight">Rp {{ number_format($totalRevenue ?? 0, 0, ',', '.') }}</h3>
                <p class="flex items-center gap-1.5 text-xs font-medium text-[#6A6C70]">
                    <i data-lucide="check" class="w-3.5 h-3.5 text-[#8C8E92]"></i>
                    <span>Tercatat di sistem MEOW</span>
                </p>
            </div>
        </div>

        <!-- Card 2: Booking Hari Ini -->
        <div class="bg-[#FCFAF6] rounded-3xl p-6 border border-[#E2E0D8] shadow-xs hover:shadow-md transition-all group">
            <div class="flex items-center justify-between mb-3.5">
                <span class="text-[11px] font-bold text-[#6A6C70] uppercase tracking-wider">Booking Hari Ini</span>
                <div class="w-10 h-10 rounded-2xl bg-[#EFEFEA] text-[#6A6C70] flex items-center justify-center border border-[#E2E0D8] group-hover:bg-orange-50 group-hover:text-[#D95D28] group-hover:border-orange-200 transition-colors">
                    <i data-lucide="calendar" class="w-5 h-5"></i>
                </div>
            </div>
            <div class="space-y-1">
                <h3 class="text-2xl font-black text-[#2D2E31] tracking-tight">{{ $todayBookingsCount ?? 0 }} Reservasi</h3>
                <p class="text-xs text-[#6A6C70] font-medium">
                    <span class="font-semibold text-[#2D2E31]">{{ $pendingBookingsCount ?? 0 }} Menunggu</span> • <span>{{ $confirmedBookingsCount ?? 0 }} Dikonfirmasi</span>
                </p>
            </div>
        </div>

        <!-- Card 3: Pesanan Produk -->
        <div class="bg-[#FCFAF6] rounded-3xl p-6 border border-[#E2E0D8] shadow-xs hover:shadow-md transition-all group">
            <div class="flex items-center justify-between mb-3.5">
                <span class="text-[11px] font-bold text-[#6A6C70] uppercase tracking-wider">Pesanan Produk</span>
                <div class="w-10 h-10 rounded-2xl bg-[#EFEFEA] text-[#6A6C70] flex items-center justify-center border border-[#E2E0D8] group-hover:bg-orange-50 group-hover:text-[#D95D28] group-hover:border-orange-200 transition-colors">
                    <i data-lucide="shopping-bag" class="w-5 h-5"></i>
                </div>
            </div>
            <div class="space-y-1">
                <h3 class="text-2xl font-black text-[#2D2E31] tracking-tight">{{ $totalOrdersCount ?? 0 }} Pesanan</h3>
                <p class="text-xs text-[#6A6C70] font-medium">
                    <span class="font-semibold text-[#2D2E31]">{{ $pendingOrdersCount ?? 0 }} Perlu Diproses</span>
                </p>
            </div>
        </div>

        <!-- Card 4: Stok Kritis Alert -->
        <div class="bg-[#FCFAF6] rounded-3xl p-6 border border-[#E2E0D8] shadow-xs hover:shadow-md transition-all group">
            <div class="flex items-center justify-between mb-3.5">
                <span class="text-[11px] font-bold text-[#6A6C70] uppercase tracking-wider">Peringatan Stok</span>
                <div class="w-10 h-10 rounded-2xl bg-[#EFEFEA] text-[#6A6C70] flex items-center justify-center border border-[#E2E0D8] group-hover:bg-orange-50 group-hover:text-[#D95D28] group-hover:border-orange-200 transition-colors">
                    <i data-lucide="alert-triangle" class="w-5 h-5"></i>
                </div>
            </div>
            <div class="space-y-1">
                <h3 class="text-2xl font-black text-[#2D2E31] tracking-tight">{{ isset($lowStockProducts) ? $lowStockProducts->count() : 0 }} Produk</h3>
                @if(isset($lowStockProducts) && $lowStockProducts->count() > 0)
                    <p class="text-xs text-amber-700 font-medium flex items-center gap-1.5">
                        <span class="w-1.5 h-1.5 rounded-full bg-amber-500"></span>
                        <span>Stok &lt; 5 pcs (perlu restock)</span>
                    </p>
                @else
                    <p class="text-xs text-[#6A6C70] font-medium flex items-center gap-1.5">
                        <i data-lucide="check" class="w-3.5 h-3.5 text-[#8C8E92]"></i>
                        <span>Semua stok aman</span>
                    </p>
                @endif
            </div>
        </div>

    </div>

    <!-- Main Content Widgets Grid (3 Columns) -->
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6 items-start">
        
        <!-- Widget 1: Kapasitas Pet Hotel (Boarding Ber-AC) -->
        <div class="bg-[#FCFAF6] rounded-3xl p-6 border border-[#E2E0D8] shadow-xs space-y-4">
            <div class="flex items-center justify-between">
                <h4 class="font-extrabold text-[#2D2E31] text-sm flex items-center gap-2">
                    <i data-lucide="hotel" class="w-4 h-4 text-[#6A6C70]"></i>
                    <span>Okupansi Hotel Ber-AC</span>
                </h4>
                <span class="text-xs font-bold text-[#2D2E31] bg-[#EFEFEA] px-2.5 py-0.5 rounded-full border border-[#E2E0D8]">7 / 10 Kamar</span>
            </div>

            <!-- Progress Bar -->
            <div class="space-y-1.5">
                <div class="w-full bg-[#EFEFEA] rounded-full h-2.5 overflow-hidden">
                    <div class="bg-[#D95D28] h-2.5 rounded-full transition-all duration-500" style="width: 70%"></div>
                </div>
                <div class="flex items-center justify-between text-[11px] text-[#6A6C70] font-medium">
                    <span>70% Terisi</span>
                    <span class="text-[#2D2E31] font-semibold">3 Kamar Kosong</span>
                </div>
            </div>

            <!-- Room Quick Badges -->
            <div class="grid grid-cols-5 gap-2 pt-1">
                <div class="p-2 rounded-xl bg-[#F7F6F2] border border-[#E2E0D8] text-center" title="VIP-01 (Mimi)">
                    <span class="block text-[10px] font-bold text-[#2D2E31]">V-01</span>
                    <span class="inline-flex items-center gap-1 text-[9px] text-[#6A6C70] mt-0.5">
                        <span class="w-1 h-1 rounded-full bg-[#D95D28]"></span> Terisi
                    </span>
                </div>
                <div class="p-2 rounded-xl bg-[#F7F6F2] border border-[#E2E0D8] text-center" title="VIP-02 (Mochi)">
                    <span class="block text-[10px] font-bold text-[#2D2E31]">V-02</span>
                    <span class="inline-flex items-center gap-1 text-[9px] text-[#6A6C70] mt-0.5">
                        <span class="w-1 h-1 rounded-full bg-[#D95D28]"></span> Terisi
                    </span>
                </div>
                <div class="p-2 rounded-xl bg-[#F7F6F2] border border-[#E2E0D8] text-center" title="VIP-03 (Kosong)">
                    <span class="block text-[10px] font-bold text-[#2D2E31]">V-03</span>
                    <span class="inline-flex items-center gap-1 text-[9px] text-[#6A6C70] mt-0.5">
                        <span class="w-1 h-1 rounded-full bg-emerald-500"></span> Kosong
                    </span>
                </div>
                <div class="p-2 rounded-xl bg-[#F7F6F2] border border-[#E2E0D8] text-center">
                    <span class="block text-[10px] font-bold text-[#2D2E31]">STD-1</span>
                    <span class="inline-flex items-center gap-1 text-[9px] text-[#6A6C70] mt-0.5">
                        <span class="w-1 h-1 rounded-full bg-[#D95D28]"></span> Terisi
                    </span>
                </div>
                <div class="p-2 rounded-xl bg-[#F7F6F2] border border-[#E2E0D8] text-center">
                    <span class="block text-[10px] font-bold text-[#2D2E31]">STD-2</span>
                    <span class="inline-flex items-center gap-1 text-[9px] text-[#6A6C70] mt-0.5">
                        <span class="w-1 h-1 rounded-full bg-emerald-500"></span> Kosong
                    </span>
                </div>
            </div>
        </div>

        <!-- Widget 2: Peringatan Stok Menipis (Dynamic) -->
        <div class="bg-[#FCFAF6] rounded-3xl p-6 border border-[#E2E0D8] shadow-xs space-y-4">
            <div class="flex items-center justify-between">
                <h4 class="font-extrabold text-[#2D2E31] text-sm flex items-center gap-2">
                    <i data-lucide="package" class="w-4 h-4 text-[#6A6C70]"></i>
                    <span>Produk Butuh Restock</span>
                </h4>
                <a href="{{ route('admin.products.index') }}" class="text-[11px] font-bold text-[#6A6C70] hover:text-[#D95D28] transition-colors">
                    Kelola
                </a>
            </div>

            <div class="space-y-2.5">
                @forelse($lowStockProducts ?? [] as $prod)
                <div class="p-3 rounded-2xl bg-[#F7F6F2] border border-[#E2E0D8] flex items-center justify-between gap-3">
                    <div class="min-w-0">
                        <p class="text-xs font-bold text-[#2D2E31] truncate">{{ $prod->name }}</p>
                        <p class="text-[10px] text-[#6A6C70]">{{ $prod->category->name ?? 'Produk' }}</p>
                    </div>
                    <span class="px-2.5 py-1 rounded-full text-xs font-bold bg-amber-50 text-amber-800 border border-amber-200 shrink-0">
                        Sisa {{ $prod->stock }}
                    </span>
                </div>
                @empty
                <div class="p-4 rounded-2xl bg-[#F7F6F2] border border-[#E2E0D8] text-center flex items-center justify-center gap-2">
                    <i data-lucide="check-circle-2" class="w-4 h-4 text-emerald-600"></i>
                    <p class="text-xs font-medium text-[#6A6C70]">Semua produk stok aman!</p>
                </div>
                @endforelse
            </div>
        </div>

        <!-- Widget 3: Jadwal Dokter Jaga Hari Ini -->
        <div class="bg-[#FCFAF6] rounded-3xl p-6 border border-[#E2E0D8] shadow-xs space-y-4">
            <div class="flex items-center justify-between">
                <h4 class="font-extrabold text-[#2D2E31] text-sm flex items-center gap-2">
                    <i data-lucide="stethoscope" class="w-4 h-4 text-[#6A6C70]"></i>
                    <span>Dokter Hewan Jaga</span>
                </h4>
                <span class="flex items-center gap-1.5 text-[11px] font-bold text-[#2D2E31] bg-[#EFEFEA] px-2.5 py-0.5 rounded-full border border-[#E2E0D8]">
                    <span class="w-1.5 h-1.5 rounded-full bg-emerald-500"></span>
                    Aktif
                </span>
            </div>

            <div class="flex items-center gap-3.5 p-3.5 rounded-2xl bg-[#F7F6F2] border border-[#E2E0D8]">
                <div class="w-11 h-11 rounded-xl bg-[#EFEFEA] text-[#2D2E31] flex items-center justify-center font-black text-sm shrink-0">
                    MS
                </div>
                <div class="min-w-0">
                    <p class="text-xs font-bold text-[#2D2E31]">drh. Maya Sartika</p>
                    <p class="text-[11px] text-[#6A6C70] font-medium">Praktik: 13.00 - 20.00 WIB</p>
                    <p class="text-[10px] text-[#6A6C70] font-semibold mt-0.5">5 Pasien Terjadwal Hari Ini</p>
                </div>
            </div>
        </div>

    </div>

</div>
@endsection
