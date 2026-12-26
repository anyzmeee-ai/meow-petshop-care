@extends('layouts.admin')

@section('title', 'Transaksi Pesanan Produk')
@section('page_title', 'Transaksi Produk')
@section('page_subtitle', 'Pantau pesanan produk masuk, verifikasi status pembayaran, kurir antar, dan riwayat pesanan pelanggan.')

@section('content')
@php
    $isStaff = $isStaff ?? (auth()->check() && auth()->user()->isStaff());
    $isSuperAdmin = auth()->check() && auth()->user()->isSuperAdmin();
@endphp
<div class="space-y-6">

@if($errors->any())
    <div class="p-4 rounded-2xl bg-rose-50 border border-rose-200 text-rose-800 flex items-start justify-between gap-3 shadow-xs">
        <div class="flex items-start gap-3">
            <div class="w-8 h-8 rounded-xl bg-rose-100 flex items-center justify-center text-rose-600 shrink-0">
                <i data-lucide="alert-circle" class="w-5 h-5"></i>
            </div>
            <ul class="text-xs sm:text-sm font-semibold space-y-0.5 list-disc list-inside">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
        <button type="button" onclick="this.parentElement.remove()" class="text-rose-400 hover:text-rose-600 p-1">
            <i data-lucide="x" class="w-4 h-4"></i>
        </button>
    </div>
    @endif

    <!-- Alert: Pembayaran Menunggu Verifikasi -->
    @if(!$isStaff && $pendingVerificationCount > 0)
    <div class="p-4 rounded-3xl bg-amber-50 border border-amber-200/90 text-amber-900 flex flex-col sm:flex-row sm:items-center justify-between gap-3 shadow-xs">
        <div class="flex items-center gap-3">
            <div class="w-10 h-10 rounded-2xl bg-amber-100 flex items-center justify-center text-amber-700 shrink-0 font-black">
                <i data-lucide="alert-triangle" class="w-5 h-5"></i>
            </div>
            <div>
                <h4 class="font-extrabold text-xs sm:text-sm text-amber-950">
                    Ada {{ $pendingVerificationCount }} Pembayaran Menunggu Verifikasi Admin!
                </h4>
                <p class="text-[11px] sm:text-xs text-amber-800">Pelanggan telah mengirim bukti transfer / QRIS toko dan menunggu konfirmasi pembayaran.</p>
            </div>
        </div>
        <a href="{{ route('admin.orders.index', ['payment_status' => 'pending_verification']) }}" 
           class="inline-flex items-center justify-center gap-1.5 px-4 py-2 rounded-xl bg-amber-600 hover:bg-amber-700 text-white font-bold text-xs transition-colors shrink-0 shadow-xs">
            <i data-lucide="check-circle" class="w-3.5 h-3.5"></i>
            <span>Verifikasi Sekarang</span>
        </a>
    </div>
    @endif

    <!-- Quick Stat Cards -->
    <div class="grid grid-cols-2 {{ $isStaff ? 'lg:grid-cols-3' : 'lg:grid-cols-4' }} gap-3 sm:gap-4">
        <div class="bg-white rounded-2xl sm:rounded-3xl p-3.5 sm:p-5 border border-stone-200/90 shadow-xs flex items-start sm:items-center justify-between gap-2 group hover:shadow-md transition-all">
            <div class="min-w-0">
                <span class="text-[10px] sm:text-[11px] font-bold text-stone-500 uppercase tracking-wider leading-tight block">Total Transaksi</span>
                <span class="text-xl sm:text-2xl font-black text-[#131b2e] mt-1 block">{{ $totalOrdersCount }}</span>
                <span class="text-[10px] sm:text-[11px] text-stone-500 font-medium leading-snug block">Semua riwayat pembelian</span>
            </div>
            <div class="w-8 h-8 sm:w-10 sm:h-10 rounded-xl sm:rounded-2xl bg-stone-100 text-stone-600 flex items-center justify-center shrink-0 border border-stone-200/60 group-hover:bg-orange-50 group-hover:text-[#f97316] group-hover:border-orange-200 transition-colors">
                <i data-lucide="shopping-bag" class="w-4 h-4 sm:w-5 sm:h-5"></i>
            </div>
        </div>

        <div class="bg-white rounded-2xl sm:rounded-3xl p-3.5 sm:p-5 border border-stone-200/90 shadow-xs flex items-start sm:items-center justify-between gap-2 group hover:shadow-md transition-all">
            <div class="min-w-0">
                <span class="text-[10px] sm:text-[11px] font-bold text-stone-500 uppercase tracking-wider leading-tight block">Menunggu Konfirmasi</span>
                <span class="text-xl sm:text-2xl font-black text-[#131b2e] mt-1 block">{{ $pendingOrdersCount }}</span>
                <span class="text-[10px] sm:text-[11px] text-stone-500 font-medium leading-snug block">Perlu konfirmasi admin</span>
            </div>
            <div class="w-8 h-8 sm:w-10 sm:h-10 rounded-xl sm:rounded-2xl bg-stone-100 text-stone-600 flex items-center justify-center shrink-0 border border-stone-200/60 group-hover:bg-orange-50 group-hover:text-[#f97316] group-hover:border-orange-200 transition-colors">
                <i data-lucide="clock" class="w-4 h-4 sm:w-5 sm:h-5"></i>
            </div>
        </div>

        <div class="bg-white rounded-2xl sm:rounded-3xl p-3.5 sm:p-5 border border-stone-200/90 shadow-xs flex items-start sm:items-center justify-between gap-2 group hover:shadow-md transition-all">
            <div class="min-w-0">
                <span class="text-[10px] sm:text-[11px] font-bold text-stone-500 uppercase tracking-wider leading-tight block">Proses / Dikirim</span>
                <span class="text-xl sm:text-2xl font-black text-[#131b2e] mt-1 block">{{ $processingOrdersCount }}</span>
                <span class="text-[10px] sm:text-[11px] text-stone-500 font-medium leading-snug block">Packing &amp; kurir antar</span>
            </div>
            <div class="w-8 h-8 sm:w-10 sm:h-10 rounded-xl sm:rounded-2xl bg-stone-100 text-stone-600 flex items-center justify-center shrink-0 border border-stone-200/60 group-hover:bg-orange-50 group-hover:text-[#f97316] group-hover:border-orange-200 transition-colors">
                <i data-lucide="truck" class="w-4 h-4 sm:w-5 sm:h-5"></i>
            </div>
        </div>

        @unless($isStaff)
        <div class="bg-white rounded-2xl sm:rounded-3xl p-3.5 sm:p-5 border border-stone-200/90 shadow-xs flex items-start sm:items-center justify-between gap-2 group hover:shadow-md transition-all">
            <div class="min-w-0">
                <span class="text-[10px] sm:text-[11px] font-bold text-stone-500 uppercase tracking-wider leading-tight block">Omzet Selesai</span>
                <span class="text-base sm:text-2xl font-black text-[#131b2e] mt-1 leading-tight break-words block">Rp {{ number_format($totalSalesAmount, 0, ',', '.') }}</span>
                <span class="text-[10px] sm:text-[11px] text-stone-500 font-medium leading-snug block">{{ $completedOrdersCount }} pesanan tuntas (selesai)</span>
            </div>
            <div class="w-8 h-8 sm:w-10 sm:h-10 rounded-xl sm:rounded-2xl bg-stone-100 text-stone-600 flex items-center justify-center shrink-0 border border-stone-200/60 group-hover:bg-orange-50 group-hover:text-[#f97316] group-hover:border-orange-200 transition-colors">
                <i data-lucide="banknote" class="w-4 h-4 sm:w-5 sm:h-5"></i>
            </div>
        </div>
        @endunless
    </div>

    <!-- Main Table Container -->
    <div class="bg-white rounded-3xl border border-stone-200/90 shadow-xs overflow-hidden">

        <!-- Filter and Search Header -->
        @php
            $hasActiveFilters = request('search')
                || request('status')
                || request('delivery_method')
                || request('payment_status')
                || request('payment_method')
                || request('date_from')
                || request('date_to')
                || (request('sort') && request('sort') !== 'latest')
                || (request('per_page') && (int) request('per_page') !== 10);
        @endphp
        <div class="p-4 sm:p-5 border-b border-stone-100 space-y-3">
            <form method="GET" action="{{ route('admin.orders.index') }}" class="space-y-3">
                <!-- Baris 1: Pencarian, Filter Status, Pembayaran, Pengiriman, Metode Bayar & Urutkan -->
                <div class="flex flex-col sm:flex-row sm:flex-wrap sm:items-center gap-2.5">
                    <!-- Search -->
                    <div class="relative w-full sm:w-60">
                        <input type="text" name="search" value="{{ request('search') }}" placeholder="Cari Kode Order, nama, no HP..."
                               class="w-full pl-9 pr-4 py-2 rounded-xl border border-stone-200 bg-stone-50 text-xs text-[#131b2e] focus:outline-none focus:ring-2 focus:ring-[#f97316] focus:bg-white transition-all">
                        <i data-lucide="search" class="w-4 h-4 text-stone-400 absolute left-3 top-2.5"></i>
                    </div>

                    <div class="grid grid-cols-2 sm:flex sm:flex-wrap items-center gap-2 sm:gap-2.5 w-full sm:w-auto">
                        <!-- Status Filter -->
                        <select name="status" onchange="this.form.submit()"
                                class="w-full sm:w-auto min-w-0 px-2.5 sm:px-3 py-2 rounded-xl border border-stone-200 bg-stone-50 text-xs text-stone-700 font-medium focus:outline-none focus:ring-2 focus:ring-[#f97316] focus:bg-white">
                            <option value="">Semua Status</option>
                            <option value="pending" {{ request('status') === 'pending' ? 'selected' : '' }}>Menunggu Konfirmasi</option>
                            <option value="processing" {{ request('status') === 'processing' ? 'selected' : '' }}>Sedang Diproses</option>
                            <option value="shipping" {{ request('status') === 'shipping' ? 'selected' : '' }}>Dalam Pengiriman</option>
                            <option value="completed" {{ request('status') === 'completed' ? 'selected' : '' }}>Selesai</option>
                            <option value="cancelled" {{ request('status') === 'cancelled' ? 'selected' : '' }}>Dibatalkan</option>
                        </select>

                        <!-- Payment Status Filter -->
                        <select name="payment_status" onchange="this.form.submit()"
                                aria-label="Status pembayaran"
                                class="w-full sm:w-auto min-w-0 px-2.5 sm:px-3 py-2 rounded-xl border border-stone-200 bg-stone-50 text-xs text-stone-700 font-medium focus:outline-none focus:ring-2 focus:ring-[#f97316] focus:bg-white">
                            <option value="">Semua Status Bayar</option>
                            <option value="unpaid" {{ request('payment_status') === 'unpaid' ? 'selected' : '' }}>Belum Lunas</option>
                            <option value="pending_verification" {{ request('payment_status') === 'pending_verification' ? 'selected' : '' }}>Menunggu Verifikasi</option>
                            <option value="paid" {{ request('payment_status') === 'paid' ? 'selected' : '' }}>Lunas</option>
                            <option value="rejected" {{ request('payment_status') === 'rejected' ? 'selected' : '' }}>Ditolak</option>
                        </select>

                        <!-- Delivery Method Filter -->
                        <select name="delivery_method" onchange="this.form.submit()"
                                class="w-full sm:w-auto min-w-0 px-2.5 sm:px-3 py-2 rounded-xl border border-stone-200 bg-stone-50 text-xs text-stone-700 font-medium focus:outline-none focus:ring-2 focus:ring-[#f97316] focus:bg-white">
                            <option value="">Semua Pengiriman</option>
                            <option value="pickup" {{ request('delivery_method') === 'pickup' ? 'selected' : '' }}>Ambil di Toko</option>
                            <option value="delivery" {{ request('delivery_method') === 'delivery' ? 'selected' : '' }}>Kurir Antar (Delivery)</option>
                        </select>

                        <!-- Payment Method Filter -->
                        <select name="payment_method" onchange="this.form.submit()"
                                class="w-full sm:w-auto min-w-0 px-2.5 sm:px-3 py-2 rounded-xl border border-stone-200 bg-stone-50 text-xs text-stone-700 font-medium focus:outline-none focus:ring-2 focus:ring-[#f97316] focus:bg-white">
                            <option value="">Semua Metode</option>
                            <option value="qris" {{ request('payment_method') === 'qris' ? 'selected' : '' }}>QRIS (Toko)</option>
                            <option value="bank_transfer" {{ request('payment_method') === 'bank_transfer' ? 'selected' : '' }}>Transfer Bank</option>
                            <option value="cod" {{ request('payment_method') === 'cod' ? 'selected' : '' }}>Bayar di Tempat (COD)</option>
                        </select>

                        <!-- Sort Filter -->
                        <select name="sort" onchange="this.form.submit()"
                                aria-label="Urutkan pesanan"
                                class="w-full sm:w-auto min-w-0 px-2.5 sm:px-3 py-2 rounded-xl border border-stone-200 bg-stone-50 text-xs text-stone-700 font-medium focus:outline-none focus:ring-2 focus:ring-[#f97316] focus:bg-white">
                            <option value="latest" {{ request('sort', 'latest') === 'latest' ? 'selected' : '' }}>Urutkan: Terbaru</option>
                            <option value="oldest" {{ request('sort') === 'oldest' ? 'selected' : '' }}>Urutkan: Terlama</option>
                            <option value="total_desc" {{ request('sort') === 'total_desc' ? 'selected' : '' }}>Total Tertinggi</option>
                            <option value="total_asc" {{ request('sort') === 'total_asc' ? 'selected' : '' }}>Total Terendah</option>
                        </select>

                        <!-- Per Page Filter -->
                        <select name="per_page" onchange="this.form.submit()"
                                aria-label="Jumlah baris per halaman"
                                class="w-full sm:w-auto min-w-0 px-2.5 sm:px-3 py-2 rounded-xl border border-stone-200 bg-stone-50 text-xs text-stone-700 font-medium focus:outline-none focus:ring-2 focus:ring-[#f97316] focus:bg-white">
                            <option value="10" {{ (int) request('per_page', 10) === 10 ? 'selected' : '' }}>10 / halaman</option>
                            <option value="25" {{ (int) request('per_page') === 25 ? 'selected' : '' }}>25 / halaman</option>
                            <option value="50" {{ (int) request('per_page') === 50 ? 'selected' : '' }}>50 / halaman</option>
                        </select>
                    </div>
                </div>

                <!-- Baris 2: Rentang Tanggal, Tombol Terapkan/Reset & Info Total -->
                <div class="flex flex-col lg:flex-row lg:items-center justify-between gap-2.5">
                    <div class="flex flex-col sm:flex-row sm:flex-wrap sm:items-center gap-2">
                        <x-admin.date-range-picker
                            start-name="date_from"
                            end-name="date_to"
                            :start-value="request('date_from', '')"
                            :end-value="request('date_to', '')"
                            placeholder="Pilih tanggal / rentang"
                        />

                        <div class="flex items-center gap-2 w-full sm:w-auto">
                            <button type="submit"
                                    class="flex-1 sm:flex-none px-4 py-2 sm:py-1.5 rounded-xl bg-[#131b2e] hover:bg-stone-800 text-white text-xs font-bold transition-colors cursor-pointer shrink-0">
                                Terapkan
                            </button>

                            @if($hasActiveFilters)
                            <a href="{{ route('admin.orders.index') }}" class="px-2.5 py-2 sm:py-1.5 text-xs font-semibold text-rose-500 hover:text-rose-700 flex items-center gap-1 whitespace-nowrap shrink-0">
                                <i data-lucide="rotate-ccw" class="w-3.5 h-3.5"></i> Reset
                            </a>
                            @endif
                        </div>
                    </div>

                    <div class="flex flex-col sm:flex-row sm:items-center justify-between lg:justify-end gap-2.5 pt-2.5 border-t border-stone-100 lg:border-0 lg:pt-0">
                        <span class="text-xs text-stone-400 font-medium whitespace-nowrap">
                            Menampilkan <strong class="text-stone-700">{{ $orders->total() }}</strong> total transaksi
                        </span>
                        @unless($isStaff)
                        <button type="button"
                                onclick="openCreateOrderModal()"
                                class="w-full sm:w-auto inline-flex items-center justify-center gap-1.5 px-3.5 py-2.5 sm:py-2 rounded-xl bg-[#f97316] hover:bg-[#ea580c] text-white text-xs font-bold transition-colors shadow-xs whitespace-nowrap cursor-pointer">
                            <i data-lucide="plus" class="w-4 h-4"></i>
                            <span>Tambah Pesanan Manual</span>
                        </button>
                        @endunless
                    </div>
                </div>
            </form>
        </div>

        <!-- Orders Table -->
        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse">
                <thead>
                    <tr class="bg-stone-50/70 border-b border-stone-200 text-[11px] font-bold text-stone-400 uppercase tracking-wider">
                        <th class="py-3 px-3 whitespace-nowrap">ID Pesanan & Waktu</th>
                        <th class="py-3 px-2.5 whitespace-nowrap">Nama Pelanggan</th>
                        <th class="py-3 px-2.5 whitespace-nowrap">Metode Kirim</th>
                        <th class="py-3 px-2.5 whitespace-nowrap">Rincian Item</th>
                        <th class="py-3 px-2.5 whitespace-nowrap">Total &amp; Metode</th>
                        <th class="py-3 px-2.5 whitespace-nowrap">Status & Pembayaran</th>
                        <th class="py-3 px-3 text-right whitespace-nowrap">Detail & Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-stone-100 text-xs text-stone-600">
                    @forelse($orders as $order)
                    <tr class="hover:bg-stone-50/50 transition-colors">
                        
                        <!-- Order Code & Date -->
                        <td class="py-3 px-3 whitespace-nowrap">
                            <span class="font-extrabold text-[#131b2e] block text-sm whitespace-nowrap">#{{ $order->order_code }}</span>
                            <span class="text-[11px] text-stone-400 flex items-center gap-1 mt-0.5 whitespace-nowrap">
                                <i data-lucide="calendar" class="w-3 h-3 shrink-0"></i>
                                {{ $order->created_at->timezone(config('app.timezone', 'Asia/Jakarta'))->locale('id')->translatedFormat('d M Y, H:i') }} WIB
                            </span>
                        </td>

                        <!-- Customer Details -->
                        <td class="py-3 px-2.5">
                            <h4 class="font-bold text-[#131b2e] whitespace-nowrap">{{ $order->customer_name }}</h4>
                            @php
                                $rawPhone = (string) ($order->customer_phone ?? '');
                                $cleanPhone = preg_replace('/[^0-9]/', '', $rawPhone);
                                if (str_starts_with($cleanPhone, '0')) {
                                    $cleanPhone = '62' . substr($cleanPhone, 1);
                                } elseif ($cleanPhone !== '' && str_starts_with($cleanPhone, '8')) {
                                    $cleanPhone = '62' . $cleanPhone;
                                }
                                $orderWaText = rawurlencode('Halo kak ' . $order->customer_name . ', kami dari MEOW Pet Shop n Care terkait pesanan #' . $order->order_code);
                            @endphp
                            @if($cleanPhone !== '')
                                <a href="https://wa.me/{{ $cleanPhone }}?text={{ $orderWaText }}"
                                   target="_blank"
                                   rel="noopener noreferrer"
                                   class="inline-flex items-center gap-1.5 text-[11px] text-emerald-600 font-semibold hover:underline mt-0.5 whitespace-nowrap">
                                    <svg class="w-3.5 h-3.5 fill-current text-emerald-600 shrink-0" viewBox="0 0 24 24" aria-hidden="true">
                                        <path d="M.057 24l1.687-6.163c-1.041-1.804-1.588-3.849-1.587-5.946.003-6.556 5.338-11.891 11.893-11.891 3.181.001 6.167 1.24 8.413 3.488 2.245 2.248 3.481 5.236 3.48 8.414-.003 6.557-5.338 11.892-11.893 11.892-1.99-.001-3.951-.5-5.688-1.448l-6.305 1.654zm6.597-3.807c1.676.995 3.276 1.591 5.392 1.592 5.448 0 9.886-4.434 9.889-9.885.002-5.462-4.415-9.89-9.881-9.892-5.452 0-9.887 4.434-9.889 9.884-.001 2.225.651 3.891 1.746 5.634l-.999 3.648 3.742-.981zm11.387-5.464c-.074-.124-.272-.198-.57-.347-.297-.149-1.758-.868-2.031-.967-.272-.099-.47-.149-.669.149-.198.297-.768.967-.941 1.165-.173.198-.347.223-.644.074-.297-.149-1.255-.462-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.297-.347.446-.521.151-.172.2-.296.3-.495.099-.198.05-.372-.025-.521-.075-.148-.669-1.611-.916-2.206-.242-.579-.487-.501-.669-.51l-.57-.01c-.198 0-.52.074-.792.372s-1.04 1.016-1.04 2.479 1.065 2.876 1.213 3.074c.149.198 2.095 3.2 5.076 4.487.709.306 1.263.489 1.694.626.712.226 1.36.194 1.872.118.571-.085 1.758-.719 2.006-1.413.248-.695.248-1.29.173-1.414z"/>
                                    </svg>
                                    <span>{{ $order->customer_phone }}</span>
                                </a>
                            @else
                                <span class="text-[11px] text-stone-400 mt-0.5 block">-</span>
                            @endif
                        </td>

                        <!-- Delivery Method -->
                        <td class="py-3 px-2.5 whitespace-nowrap">
                            @if($order->delivery_method === 'delivery')
                                <div class="flex flex-col items-start">
                                    <span class="inline-flex items-center gap-1 px-2.5 py-1 rounded-full text-[10px] font-bold bg-blue-50 text-blue-700 border border-blue-200 whitespace-nowrap">
                                        <i data-lucide="truck" class="w-3 h-3 shrink-0"></i> Kurir Antar
                                    </span>
                                    @if($order->shipping_maps_link)
                                        <a href="{{ $order->shipping_maps_link }}"
                                           target="_blank"
                                           rel="noopener noreferrer"
                                           class="text-xs text-orange-600 hover:underline inline-flex items-center gap-1 mt-1 font-semibold whitespace-nowrap">
                                            <i data-lucide="map-pin" class="w-3.5 h-3.5 shrink-0"></i>
                                            <span>Maps ↗</span>
                                        </a>
                                    @endif
                                </div>
                            @else
                                <span class="inline-flex items-center gap-1 px-2.5 py-1 rounded-full text-[10px] font-bold bg-amber-50 text-amber-700 border border-amber-200 whitespace-nowrap">
                                    <i data-lucide="store" class="w-3 h-3 shrink-0"></i> Ambil di Toko
                                </span>
                            @endif
                        </td>

                        <!-- Order Items Preview -->
                        <td class="py-3 px-2.5">
                            @php
                                $firstItem = $order->items->first();
                                $firstProductName = $firstItem?->product?->name ?? 'Produk MEOW';
                                $otherProductsCount = max(0, $order->items->count() - 1);
                                $totalQty = (int) $order->items->sum('quantity');
                            @endphp
                            @if($firstItem)
                                <div class="flex items-center gap-1 text-xs font-semibold text-[#131b2e]" title="{{ $firstProductName }} (x{{ $firstItem->quantity }})">
                                    <span class="line-clamp-1 max-w-[140px] xl:max-w-[190px]">{{ $firstProductName }}</span>
                                    <span class="text-stone-500 font-bold whitespace-nowrap shrink-0">(x{{ $firstItem->quantity }})</span>
                                </div>
                                @if($otherProductsCount > 0)
                                    <span class="text-[11px] text-stone-500 block mt-0.5 whitespace-nowrap">
                                        +{{ $otherProductsCount }} produk lainnya (total {{ $totalQty }} pcs)
                                    </span>
                                @endif
                            @else
                                <span class="text-xs text-stone-400 whitespace-nowrap">0 produk</span>
                            @endif
                        </td>

                        <!-- Total Amount & Payment Method -->
                        <td class="py-3 px-2.5 whitespace-nowrap">
                            <span class="font-black text-[#131b2e] block text-sm whitespace-nowrap">
                                Rp {{ number_format($order->final_amount ?: $order->total_amount, 0, ',', '.') }}
                            </span>
                            <span class="text-[11px] text-stone-500 font-medium block mt-0.5 whitespace-nowrap">
                                {{ $order->payment_method_label }}
                            </span>
                        </td>

                        <!-- Status & Payment Badges -->
                        <td class="py-3 px-2.5 whitespace-nowrap">
                            <div class="flex flex-col items-start gap-1">
                                <!-- Order Process Status -->
                                @if($order->status === 'completed')
                                    <span class="inline-flex items-center px-2.5 py-1 rounded-full text-[10px] font-bold bg-emerald-50 text-emerald-700 border border-emerald-200 whitespace-nowrap">
                                        Selesai
                                    </span>
                                @elseif($order->status === 'processing')
                                    <span class="inline-flex items-center px-2.5 py-1 rounded-full text-[10px] font-bold bg-blue-50 text-blue-700 border border-blue-200 whitespace-nowrap">
                                        Sedang Diproses
                                    </span>
                                @elseif($order->status === 'shipping')
                                    <span class="inline-flex items-center px-2.5 py-1 rounded-full text-[10px] font-bold bg-indigo-50 text-indigo-700 border border-indigo-200 whitespace-nowrap">
                                        Dalam Pengiriman
                                    </span>
                                @elseif($order->status === 'pending')
                                    <span class="inline-flex items-center px-2.5 py-1 rounded-full text-[10px] font-bold bg-amber-50 text-amber-700 border border-amber-200 whitespace-nowrap">
                                        {{ $order->payment_method === 'cod' ? 'Pesanan Masuk (COD)' : 'Menunggu Konfirmasi' }}
                                    </span>
                                @else
                                    <span class="inline-flex items-center px-2.5 py-1 rounded-full text-[10px] font-bold bg-rose-50 text-rose-700 border border-rose-200 whitespace-nowrap">
                                        Dibatalkan
                                    </span>
                                @endif

                                <!-- Payment Status Badge -->
                                @if($order->payment_status === 'pending_verification')
                                    <span class="inline-flex items-center px-2 py-0.5 rounded-full text-[10px] font-extrabold bg-amber-100 text-amber-900 border border-amber-300 whitespace-nowrap">
                                        Menunggu Verifikasi
                                    </span>
                                @elseif($order->payment_status === 'paid')
                                    <span class="inline-flex items-center px-2 py-0.5 rounded-full text-[10px] font-bold bg-emerald-100 text-emerald-800 border border-emerald-300 whitespace-nowrap">
                                        Lunas
                                    </span>
                                @elseif($order->payment_status === 'rejected')
                                    <span class="inline-flex items-center gap-1 px-2 py-0.5 rounded-full text-[10px] font-bold bg-rose-100 text-rose-800 border border-rose-300 whitespace-nowrap">
                                        <i data-lucide="x" class="w-2.5 h-2.5 shrink-0"></i> Ditolak
                                    </span>
                                @else
                                    <span class="inline-flex items-center px-2 py-0.5 rounded-full text-[10px] font-bold bg-amber-50 text-amber-700 border border-amber-200 whitespace-nowrap">
                                        Belum Lunas
                                    </span>
                                @endif
                            </div>
                        </td>

                        <!-- Action Button -->
                        <td class="py-3 px-3 text-right whitespace-nowrap">
                            <button type="button"
                                    onclick="openOrderDetailModal({{ json_encode($order) }})"
                                    class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-xl bg-stone-100 hover:bg-orange-50 text-stone-700 hover:text-[#f97316] font-bold text-xs transition-colors whitespace-nowrap cursor-pointer">
                                <i data-lucide="eye" class="w-3.5 h-3.5 shrink-0"></i>
                                <span>Detail & Status</span>
                            </button>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="7" class="py-12 text-center text-stone-400">
                            <i data-lucide="inbox" class="w-12 h-12 mx-auto stroke-1 mb-2"></i>
                            <p class="font-medium">Tidak ada transaksi pesanan yang sesuai dengan filter.</p>
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <!-- Pagination -->
        @if($orders->hasPages())
        <div class="p-4 border-t border-stone-100">
            {{ $orders->links() }}
        </div>
        @endif

    </div>

</div>

<!-- MODAL: Detail Transaksi & Update Status -->
<div id="orderDetailModal" class="fixed inset-0 z-50 hidden bg-[#131b2e]/60 backdrop-blur-xs flex items-center justify-center p-4">
    <div class="bg-white rounded-3xl w-full max-w-xl max-h-[90vh] flex flex-col shadow-2xl border border-stone-200 overflow-hidden">
        
        <!-- Modal Header -->
        <div class="px-5 py-4 border-b border-stone-100 flex items-center justify-between bg-stone-50/50 shrink-0">
            <div>
                <div class="flex items-center gap-2">
                    <span class="text-xs font-bold text-stone-400 uppercase tracking-wider">Rincian Transaksi</span>
                    <span id="modal_order_code_badge" class="px-2.5 py-0.5 rounded-full text-xs font-black bg-orange-100 text-[#f97316]">
                        #ORD-XXXXXX
                    </span>
                </div>
                <h3 class="font-black text-base sm:text-lg text-[#131b2e] mt-0.5" id="modal_customer_name">-</h3>
            </div>
            <button type="button" onclick="closeOrderDetailModal()" class="text-stone-400 hover:text-stone-600 p-1 cursor-pointer">
                <i data-lucide="x" class="w-5 h-5"></i>
            </button>
        </div>

        <div class="p-4 sm:p-5 space-y-4 overflow-y-auto flex-1 min-h-0">
            
            <!-- Customer & Delivery Info Grid -->
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 p-4 rounded-2xl bg-stone-50 border border-stone-100 text-xs">
                <div>
                    <span class="text-stone-400 font-bold uppercase tracking-wider text-[10px] block">Kontak Pelanggan</span>
                    <span class="font-bold text-[#131b2e] block text-sm mt-0.5" id="modal_customer_phone">-</span>
                    <a id="modal_wa_link" href="#" target="_blank" rel="noopener noreferrer"
                       class="inline-flex items-center gap-1.5 text-[11px] text-emerald-600 font-bold hover:underline mt-1">
                        <svg class="w-3.5 h-3.5 fill-current text-emerald-600 shrink-0" viewBox="0 0 24 24" aria-hidden="true">
                            <path d="M.057 24l1.687-6.163c-1.041-1.804-1.588-3.849-1.587-5.946.003-6.556 5.338-11.891 11.893-11.891 3.181.001 6.167 1.24 8.413 3.488 2.245 2.248 3.481 5.236 3.48 8.414-.003 6.557-5.338 11.892-11.893 11.892-1.99-.001-3.951-.5-5.688-1.448l-6.305 1.654zm6.597-3.807c1.676.995 3.276 1.591 5.392 1.592 5.448 0 9.886-4.434 9.889-9.885.002-5.462-4.415-9.89-9.881-9.892-5.452 0-9.887 4.434-9.889 9.884-.001 2.225.651 3.891 1.746 5.634l-.999 3.648 3.742-.981zm11.387-5.464c-.074-.124-.272-.198-.57-.347-.297-.149-1.758-.868-2.031-.967-.272-.099-.47-.149-.669.149-.198.297-.768.967-.941 1.165-.173.198-.347.223-.644.074-.297-.149-1.255-.462-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.297-.347.446-.521.151-.172.2-.296.3-.495.099-.198.05-.372-.025-.521-.075-.148-.669-1.611-.916-2.206-.242-.579-.487-.501-.669-.51l-.57-.01c-.198 0-.52.074-.792.372s-1.04 1.016-1.04 2.479 1.065 2.876 1.213 3.074c.149.198 2.095 3.2 5.076 4.487.709.306 1.263.489 1.694.626.712.226 1.36.194 1.872.118.571-.085 1.758-.719 2.006-1.413.248-.695.248-1.29.173-1.414z"/>
                        </svg>
                        <span>Hubungi via WhatsApp</span>
                    </a>
                </div>
                <div>
                    <span class="text-stone-400 font-bold uppercase tracking-wider text-[10px] block">Metode Pengiriman</span>
                    <span class="font-bold text-[#131b2e] block text-sm mt-0.5" id="modal_delivery_method">-</span>
                    <p class="text-stone-500 text-[11px] mt-1 font-medium" id="modal_shipping_address">-</p>
                    <p class="text-stone-400 italic text-[10px] mt-0.5" id="modal_shipping_notes"></p>
                    <div id="modal_shipping_maps_link_wrapper" class="hidden pt-1.5">
                        <a id="modal_shipping_maps_link"
                           href="#"
                           target="_blank"
                           rel="noopener noreferrer"
                           class="inline-flex items-center gap-1.5 px-3 py-1 rounded-lg bg-orange-50 hover:bg-orange-100 text-[#f97316] border border-orange-200 font-bold text-[11px] transition-colors">
                            <i data-lucide="map-pin" class="w-3.5 h-3.5"></i>
                            <span>Buka Rute di Google Maps ↗</span>
                        </a>
                    </div>
                </div>
            </div>

            <!-- Payment Details & Verification Box -->
            <div class="p-4 rounded-2xl bg-amber-50/40 border border-amber-200/80 text-xs space-y-3">
                <div class="flex items-center justify-between flex-wrap gap-2">
                    <span class="font-bold text-stone-700 uppercase tracking-wider text-[11px] flex items-center gap-1.5">
                        <i data-lucide="credit-card" class="w-4 h-4 text-[#f97316]"></i> Informasi & Bukti Pembayaran
                    </span>
                    <span id="modal_payment_status_badge" class="px-2.5 py-0.5 rounded-full text-[11px] font-bold">
                        -
                    </span>
                </div>

                <div class="grid grid-cols-2 sm:grid-cols-4 gap-3 pt-2 border-t border-amber-100 text-stone-700">
                    <div>
                        <span class="text-stone-400 block text-[10px] uppercase font-semibold">Metode Bayar</span>
                        <span class="font-bold text-[#131b2e] block text-xs mt-0.5" id="modal_payment_method">-</span>
                    </div>
                    <div>
                        <span class="text-stone-400 block text-[10px] uppercase font-semibold">Subtotal</span>
                        <span class="font-medium text-stone-700 block text-xs mt-0.5" id="modal_subtotal_amount">-</span>
                    </div>
                    <div>
                        <span class="text-stone-400 block text-[10px] uppercase font-semibold">Kode Unik</span>
                        <span class="font-mono font-bold text-orange-600 block text-xs mt-0.5" id="modal_unique_code">-</span>
                    </div>
                    <div>
                        <span class="text-stone-400 block text-[10px] uppercase font-semibold">Total Transfer</span>
                        <span class="font-black text-emerald-700 block text-xs mt-0.5" id="modal_final_amount">-</span>
                    </div>
                </div>

                <!-- Proof of Payment Preview -->
                <div class="pt-3 border-t border-amber-100">
                    <span class="text-stone-600 font-bold block text-[11px] mb-2 flex items-center gap-1.5">
                        <i data-lucide="image" class="w-3.5 h-3.5 text-stone-500"></i> Struk / Bukti Pembayaran Pelanggan:
                    </span>
                    <div id="modal_proof_available" class="hidden flex items-start gap-3">
                        <a id="modal_proof_lightbox_link" href="#" target="_blank" class="block relative group overflow-hidden rounded-xl border border-amber-300 w-20 h-20 bg-white p-1 shrink-0 shadow-xs">
                            <img id="modal_payment_proof_img" src="" alt="Bukti Pembayaran" class="w-full h-full object-contain group-hover:scale-105 transition-transform">
                            <div class="absolute inset-0 bg-black/40 opacity-0 group-hover:opacity-100 flex items-center justify-center text-white transition-opacity">
                                <i data-lucide="maximize-2" class="w-4 h-4"></i>
                            </div>
                        </a>
                        <div class="space-y-1.5 pt-1">
                            <p class="font-bold text-stone-800 text-xs">Foto bukti berhasil diunggah.</p>
                            <p class="text-[11px] text-stone-500">Klik gambar thumbnail di samping untuk memperbesar atau buka tautan di bawah.</p>
                            <a id="modal_proof_open_btn" href="#" target="_blank" 
                               class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-xl bg-white border border-stone-200 text-blue-700 hover:text-blue-800 font-bold text-xs shadow-2xs hover:bg-stone-50 transition-colors">
                                <i data-lucide="external-link" class="w-3.5 h-3.5"></i> Buka Gambar Ukuran Penuh
                            </a>
                        </div>
                    </div>
                    <div id="modal_proof_unavailable" class="hidden text-xs text-stone-400 italic bg-amber-50/50 p-3 rounded-xl border border-dashed border-amber-200">
                        Belum ada bukti pembayaran yang diunggah oleh pelanggan untuk pesanan ini.
                    </div>
                </div>

                <!-- Rejection Notes (if any) -->
                <div id="modal_rejection_notes_box" class="hidden p-3 rounded-xl bg-rose-50 border border-rose-200 text-rose-800 text-xs">
                    <span class="font-bold block text-[11px] flex items-center gap-1">
                        <i data-lucide="alert-circle" class="w-3.5 h-3.5 text-rose-600"></i> Alasan Penolakan Pembayaran Terakhir:
                    </span>
                    <p id="modal_rejection_notes_text" class="mt-1 text-xs text-rose-700 font-medium"></p>
                </div>
            </div>

            @unless($isStaff)
            <!-- Quick Action Verification Buttons -->
            <div id="modal_payment_action_card" class="p-4 rounded-2xl bg-stone-50 border border-stone-200/80 space-y-3">
                <span class="font-bold text-stone-700 uppercase tracking-wider text-[11px] block">
                    Panel Verifikasi Pembayaran Admin
                </span>

                <div id="modal_paid_notice" class="hidden p-3 rounded-xl bg-emerald-50 border border-emerald-200 text-emerald-800 text-xs font-semibold flex items-center gap-2">
                    <i data-lucide="check-circle-2" class="w-4 h-4 text-emerald-600 shrink-0"></i>
                    <span>Pembayaran pesanan ini sudah diverifikasi dan Lunas.</span>
                </div>

                <div id="modal_action_buttons_container" class="flex flex-wrap items-center gap-2.5">
                    <!-- Approve Payment Form -->
                    <form id="verifyPaymentForm" method="POST">
                        @csrf
                        <button type="submit"
                                onclick="return confirm('Apakah Anda yakin ingin menyetujui pembayaran pesanan ini? Status pembayaran akan ditandai LUNAS.')"
                                class="inline-flex items-center gap-1.5 px-4 py-2.5 rounded-xl bg-emerald-600 hover:bg-emerald-700 text-white font-bold text-xs shadow-xs transition-colors cursor-pointer">
                            <i data-lucide="check-circle-2" class="w-4 h-4"></i>
                            <span>Setujui Pembayaran (Lunas)</span>
                        </button>
                    </form>

                    <!-- Toggle Reject Form Button -->
                    <button type="button"
                            onclick="toggleRejectForm()"
                            class="inline-flex items-center gap-1.5 px-4 py-2.5 rounded-xl bg-rose-50 hover:bg-rose-100 text-rose-700 border border-rose-200 font-bold text-xs transition-colors cursor-pointer">
                        <i data-lucide="x-circle" class="w-4 h-4"></i>
                        <span>Tolak Pembayaran...</span>
                    </button>
                </div>

                <!-- Hidden Reject Payment Form -->
                <form id="rejectPaymentForm" method="POST" class="hidden pt-3 border-t border-stone-200 space-y-2.5">
                    @csrf
                    <label class="block text-xs font-bold text-rose-900">
                        Alasan Penolakan Pembayaran (akan dikirimkan ke pelanggan):
                    </label>
                    <textarea name="payment_notes" required rows="2" placeholder="Contoh: Nominal transfer kurang, struk buram/tidak terbaca, dll..."
                              class="w-full p-2.5 rounded-xl border border-rose-200 text-xs text-stone-800 focus:outline-none focus:ring-2 focus:ring-rose-500"></textarea>
                    <div class="flex items-center gap-2">
                        <button type="submit"
                                onclick="return confirm('Yakin ingin menolak pembayaran ini?')"
                                class="px-4 py-2 rounded-xl bg-rose-600 hover:bg-rose-700 text-white font-bold text-xs transition-colors cursor-pointer">
                            Kirim Penolakan
                        </button>
                        <button type="button" onclick="toggleRejectForm()" class="px-3 py-2 text-xs font-semibold text-stone-500 hover:text-stone-700 cursor-pointer">
                            Batal
                        </button>
                    </div>
                </form>
            </div>
            @endunless

            <!-- Items Table Breakdown -->
            <div>
                <h4 class="text-xs font-bold text-stone-700 uppercase tracking-wider mb-2.5">Daftar Produk yang Dipesan</h4>
                <div class="rounded-2xl border border-stone-200 overflow-hidden">
                    <table class="w-full text-left border-collapse text-xs">
                        <thead class="bg-stone-50 border-b border-stone-200 text-[10px] font-bold text-stone-400 uppercase">
                            <tr>
                                <th class="py-2.5 px-4">Produk</th>
                                <th class="py-2.5 px-3 text-right">Harga</th>
                                <th class="py-2.5 px-3 text-center">Qty</th>
                                <th class="py-2.5 px-4 text-right">Subtotal</th>
                            </tr>
                        </thead>
                        <tbody id="modal_order_items_body" class="divide-y divide-stone-100 text-stone-600">
                            <!-- Injected by JavaScript -->
                        </tbody>
                    </table>
                </div>
            </div>

            <!-- Total Price Summary -->
            <div class="p-4 rounded-2xl bg-orange-50/50 border border-orange-100/80 flex items-center justify-between text-xs">
                <div class="space-y-0.5">
                    <span class="text-stone-500 font-medium block">Biaya Ongkir: <strong id="modal_shipping_cost">Rp 0</strong></span>
                    <span class="text-[10px] text-stone-400">Termasuk pajak & layanan toko MEOW</span>
                </div>
                <div class="text-right">
                    <span class="text-[10px] font-bold text-stone-400 uppercase tracking-wider block">Total Tagihan</span>
                    <span class="text-lg font-black text-[#131b2e]" id="modal_total_amount">Rp 0</span>
                </div>
            </div>

            <!-- Update Order Status Form -->
            <form id="updateOrderStatusForm" method="POST" class="pt-4 border-t border-stone-100">
                @csrf
                @method('PATCH')
                
                <label class="block text-xs font-bold text-stone-700 uppercase tracking-wider mb-2">
                    Ubah Status Transaksi
                </label>
                <div class="flex flex-col sm:flex-row items-stretch sm:items-center gap-3">
                    <select name="status" id="modal_select_status" required
                            class="flex-1 px-4 py-2.5 rounded-xl border border-stone-200 text-xs font-semibold text-[#131b2e] focus:ring-2 focus:ring-[#f97316] focus:outline-none">
                        <option value="pending">Menunggu Konfirmasi (Pending)</option>
                        <option value="processing">Sedang Diproses & Disiapkan (Processing)</option>
                        <option value="shipping">Dalam Pengiriman Kurir (Shipping)</option>
                        <option value="completed">Selesai (Completed)</option>
                        <option value="cancelled">Batalkan Pesanan (Cancelled)</option>
                    </select>

                    <button type="submit"
                            id="modal_submit_status_btn"
                            class="px-5 py-2.5 rounded-xl bg-[#f97316] hover:bg-[#ea580c] disabled:bg-stone-300 disabled:hover:bg-stone-300 disabled:cursor-not-allowed disabled:shadow-none text-white text-xs font-bold shadow-md shadow-[#f97316]/20 transition-all flex items-center justify-center gap-2 shrink-0 cursor-pointer">
                        <i data-lucide="check" class="w-4 h-4"></i>
                        Simpan Perubahan
                    </button>
                </div>
                <div id="modal_status_final_notice" class="hidden mt-2">
                    <p class="text-[11px] font-medium text-stone-500 flex items-center gap-1.5">
                        <i data-lucide="lock" class="w-3.5 h-3.5 text-stone-400 shrink-0"></i>
                        <span>Status akhir — pesanan yang sudah Selesai atau Dibatalkan tidak dapat diubah kembali.</span>
                    </p>
                </div>
                <p id="modal_status_confirm_warning" class="hidden mt-2 text-[11px] font-semibold text-amber-800 bg-amber-50 border border-amber-200 rounded-xl px-3 py-2">
                    Perhatian: status Selesai dan Dibatalkan bersifat final dan tidak dapat diubah kembali. Pastikan pilihan sudah benar sebelum menyimpan.
                </p>
            </form>

            @if($isSuperAdmin)
            <div class="pt-4 border-t border-stone-100">
                <div id="modal_delete_order_allowed" class="hidden">
                    <div class="flex flex-wrap items-center justify-between gap-3 p-3.5 rounded-2xl bg-rose-50/70 border border-rose-200">
                        <div class="text-[11px] text-rose-800 leading-snug">
                            <strong class="font-bold block text-rose-900">Hapus Permanen (Super Admin)</strong>
                            <span>Hanya tersedia untuk pesanan <strong>Dibatalkan</strong> atau <strong>Menunggu &amp; Belum Bayar</strong>. Stok akan dikembalikan bila pesanan masih Menunggu.</span>
                        </div>
                        <button type="button"
                                onclick="openDeleteOrderConfirmModal()"
                                class="inline-flex items-center gap-1.5 px-3.5 py-2 rounded-xl bg-rose-600 hover:bg-rose-700 text-white text-xs font-bold transition-colors shrink-0 cursor-pointer">
                            <i data-lucide="trash-2" class="w-3.5 h-3.5"></i>
                            <span>Hapus Pesanan</span>
                        </button>
                    </div>
                </div>
                <p id="modal_delete_order_blocked" class="hidden text-[11px] text-stone-400 italic">
                    Transaksi yang sudah dibayar, menunggu verifikasi, atau sedang berjalan/selesai tidak dapat dihapus permanen.
                </p>
            </div>
            @endif

        </div>
    </div>
</div>

@if($isSuperAdmin)
<div id="deleteOrderConfirmModal" class="hidden fixed inset-0 z-[60] flex items-center justify-center p-4 bg-slate-900/70 backdrop-blur-xs">
    <div class="bg-white rounded-3xl w-full max-w-md shadow-2xl border border-rose-200 p-6 space-y-4">
        <div class="flex items-start gap-3">
            <div class="w-10 h-10 rounded-2xl bg-rose-100 text-rose-600 flex items-center justify-center shrink-0">
                <i data-lucide="alert-triangle" class="w-5 h-5"></i>
            </div>
            <div>
                <h4 class="text-base font-extrabold text-[#131b2e]">Hapus Pesanan Permanen?</h4>
                <p class="text-xs text-stone-600 mt-1 leading-relaxed">
                    Pesanan <strong id="delete_order_code_label" class="text-rose-600">#ORD-...</strong> beserta rincian item dan bukti bayarnya akan dihapus permanen. Tindakan ini tidak dapat dibatalkan.
                </p>
            </div>
        </div>
        <form id="deleteOrderForm" method="POST" class="flex items-center justify-end gap-2.5 pt-2">
            @csrf
            @method('DELETE')
            <button type="button"
                    onclick="closeDeleteOrderConfirmModal()"
                    class="px-4 py-2 rounded-xl border border-stone-200 bg-white hover:bg-stone-100 text-stone-600 font-bold text-xs cursor-pointer">
                Batal
            </button>
            <button type="submit"
                    class="px-4 py-2 rounded-xl bg-rose-600 hover:bg-rose-700 text-white font-bold text-xs cursor-pointer">
                Ya, Hapus Permanen
            </button>
        </form>
    </div>
</div>
@endif

<script>
    function formatRupiah(num) {
        return 'Rp ' + (num || 0).toLocaleString('id-ID');
    }

    function toggleRejectForm() {
        const form = document.getElementById('rejectPaymentForm');
        if (form) form.classList.toggle('hidden');
    }

    function openOrderDetailModal(order) {
        document.getElementById('updateOrderStatusForm').action = '/admin/orders/' + order.id + '/status';
        const verifyForm = document.getElementById('verifyPaymentForm');
        const rejectForm = document.getElementById('rejectPaymentForm');
        if (verifyForm) {
            verifyForm.action = '/admin/orders/' + order.id + '/verify-payment';
        }
        if (rejectForm) {
            rejectForm.action = '/admin/orders/' + order.id + '/reject-payment';
            rejectForm.classList.add('hidden');
        }

        document.getElementById('modal_order_code_badge').innerText = '#' + order.order_code;
        document.getElementById('modal_customer_name').innerText = order.customer_name;
        document.getElementById('modal_customer_phone').innerText = order.customer_phone;

        let cleanPhone = (order.customer_phone || '').replace(/[^0-9]/g, '');
        if (cleanPhone.startsWith('0')) {
            cleanPhone = '62' + cleanPhone.substring(1);
        }
        document.getElementById('modal_wa_link').href = 'https://wa.me/' + cleanPhone + '?text=Halo%20kak%20' + encodeURIComponent(order.customer_name) + ',%20pesanan%20%23' + order.order_code + '%20sedang%20kami%20proses.';

        let methodText = order.delivery_method === 'delivery' ? 'Kurir Antar Toko (Delivery)' : 'Ambil Sendiri di Toko (Pickup)';
        document.getElementById('modal_delivery_method').innerText = methodText;
        document.getElementById('modal_shipping_address').innerText = order.shipping_address ? ('Alamat: ' + order.shipping_address) : 'Pelanggan akan mengambil langsung ke toko MEOW';
        document.getElementById('modal_shipping_notes').innerText = order.shipping_notes ? ('Catatan: "' + order.shipping_notes + '"') : '';

        const shippingMapsWrapper = document.getElementById('modal_shipping_maps_link_wrapper');
        const shippingMapsLink = document.getElementById('modal_shipping_maps_link');
        if (order.delivery_method === 'delivery' && order.shipping_maps_link && shippingMapsWrapper && shippingMapsLink) {
            shippingMapsLink.href = order.shipping_maps_link;
            shippingMapsWrapper.classList.remove('hidden');
        } else if (shippingMapsWrapper) {
            shippingMapsWrapper.classList.add('hidden');
        }

        // Payment Info Binding
        document.getElementById('modal_payment_method').innerText = order.payment_method_label || order.payment_method || '-';
        let subtotal = (order.total_amount || 0) - (order.shipping_cost || 0);
        document.getElementById('modal_subtotal_amount').innerText = formatRupiah(subtotal);
        document.getElementById('modal_unique_code').innerText = order.unique_code ? ('+' + order.unique_code) : '-';
        document.getElementById('modal_final_amount').innerText = formatRupiah(order.final_amount || order.total_amount);

        // Payment Status Badge
        const statusBadge = document.getElementById('modal_payment_status_badge');
        if (order.payment_status === 'pending_verification') {
            statusBadge.className = 'px-2.5 py-0.5 rounded-full text-[11px] font-extrabold bg-amber-100 text-amber-900 border border-amber-300';
            statusBadge.innerHTML = 'Menunggu Verifikasi';
        } else if (order.payment_status === 'paid') {
            statusBadge.className = 'px-2.5 py-0.5 rounded-full text-[11px] font-bold bg-emerald-100 text-emerald-800 border border-emerald-300';
            statusBadge.innerHTML = 'Lunas / Terverifikasi';
        } else if (order.payment_status === 'rejected') {
            statusBadge.className = 'px-2.5 py-0.5 rounded-full text-[11px] font-bold bg-rose-100 text-rose-800 border border-rose-300';
            statusBadge.innerHTML = '<i data-lucide="x" class="inline w-3 h-3 mr-0.5"></i> Pembayaran Ditolak';
        } else if (order.payment_method === 'cod') {
            statusBadge.className = 'px-2.5 py-0.5 rounded-full text-[11px] font-bold bg-amber-100 text-amber-900 border border-amber-300';
            statusBadge.innerHTML = 'Bayar di Tempat (COD)';
        } else {
            statusBadge.className = 'px-2.5 py-0.5 rounded-full text-[11px] font-medium bg-stone-100 text-stone-700 border border-stone-200';
            statusBadge.innerHTML = 'Menunggu Pembayaran';
        }

        // Proof of Payment
        if (order.payment_proof_url) {
            document.getElementById('modal_proof_available').classList.remove('hidden');
            document.getElementById('modal_proof_unavailable').classList.add('hidden');
            document.getElementById('modal_payment_proof_img').src = order.payment_proof_url;
            document.getElementById('modal_proof_lightbox_link').href = order.payment_proof_url;
            document.getElementById('modal_proof_open_btn').href = order.payment_proof_url;
        } else {
            document.getElementById('modal_proof_available').classList.add('hidden');
            document.getElementById('modal_proof_unavailable').classList.remove('hidden');
        }

        // Rejection Notes
        if (order.payment_notes) {
            document.getElementById('modal_rejection_notes_box').classList.remove('hidden');
            document.getElementById('modal_rejection_notes_text').innerText = order.payment_notes;
        } else {
            document.getElementById('modal_rejection_notes_box').classList.add('hidden');
        }

        // Action Buttons / Paid Notice (Admin & Super Admin only)
        const paidNotice = document.getElementById('modal_paid_notice');
        const actionBtns = document.getElementById('modal_action_buttons_container');
        if (paidNotice && actionBtns) {
            if (order.payment_status === 'paid') {
                paidNotice.classList.remove('hidden');
                actionBtns.classList.add('hidden');
            } else {
                paidNotice.classList.add('hidden');
                actionBtns.classList.remove('hidden');
            }
        }

        // Render Items
        let tbody = document.getElementById('modal_order_items_body');
        tbody.innerHTML = '';
        if (order.items && order.items.length > 0) {
            order.items.forEach(function(item) {
                let pName = item.product ? item.product.name : 'Produk Petshop';
                let tr = document.createElement('tr');
                tr.innerHTML = `
                    <td class="py-3 px-4 font-bold text-[#131b2e]">${pName}</td>
                    <td class="py-3 px-3 text-right font-medium">${formatRupiah(item.unit_price)}</td>
                    <td class="py-3 px-3 text-center font-bold text-stone-700">${item.quantity}</td>
                    <td class="py-3 px-4 text-right font-black text-[#131b2e]">${formatRupiah(item.subtotal)}</td>
                `;
                tbody.appendChild(tr);
            });
        } else {
            tbody.innerHTML = '<tr><td colspan="4" class="py-4 text-center text-stone-400">Tidak ada rincian item</td></tr>';
        }

        document.getElementById('modal_shipping_cost').innerText = formatRupiah(order.shipping_cost);
        document.getElementById('modal_total_amount').innerText = formatRupiah(order.final_amount || order.total_amount);

        const orderStatusSelect = document.getElementById('modal_select_status');
        const orderSubmitBtn = document.getElementById('modal_submit_status_btn');
        const orderFinalNotice = document.getElementById('modal_status_final_notice');
        const orderConfirmWarning = document.getElementById('modal_status_confirm_warning');
        const orderStatusForm = document.getElementById('updateOrderStatusForm');
        const orderAllowedMap = {
            pending: ['processing', 'shipping', 'completed', 'cancelled'],
            processing: ['shipping', 'completed', 'cancelled'],
            shipping: ['completed', 'cancelled'],
            completed: [],
            cancelled: [],
        };
        const allowedOrderTargets = orderAllowedMap[order.status] || [];
        const isOrderFinal = allowedOrderTargets.length === 0;

        if (orderStatusSelect) {
            Array.from(orderStatusSelect.options).forEach(opt => {
                opt.disabled = opt.value !== order.status && !allowedOrderTargets.includes(opt.value);
            });
            orderStatusSelect.value = order.status;
            orderStatusSelect.disabled = isOrderFinal;
            orderStatusSelect.classList.toggle('bg-stone-100', isOrderFinal);
            orderStatusSelect.classList.toggle('text-stone-500', isOrderFinal);
            orderStatusSelect.classList.toggle('cursor-not-allowed', isOrderFinal);
            orderStatusSelect.dataset.initialStatus = order.status;
            orderStatusSelect.onchange = function () {
                if (orderConfirmWarning) {
                    const showWarn = !isOrderFinal && this.value !== order.status && ['completed', 'cancelled'].includes(this.value);
                    orderConfirmWarning.classList.toggle('hidden', !showWarn);
                }
            };
        }
        if (orderSubmitBtn) orderSubmitBtn.disabled = isOrderFinal;
        if (orderFinalNotice) orderFinalNotice.classList.toggle('hidden', !isOrderFinal);
        if (orderConfirmWarning) orderConfirmWarning.classList.add('hidden');
        if (orderStatusForm) {
            orderStatusForm.onsubmit = function () {
                if (isOrderFinal) return false;
                const nextStatus = orderStatusSelect ? orderStatusSelect.value : '';
                if (nextStatus !== order.status && ['completed', 'cancelled'].includes(nextStatus)) {
                    const label = nextStatus === 'completed' ? 'Selesai' : 'Dibatalkan';
                    return confirm('Ubah status pesanan #' + order.order_code + ' menjadi "' + label + '"?\n\nStatus ini bersifat final dan tidak dapat diubah kembali.');
                }
                return true;
            };
        }

        const deleteAllowedBox = document.getElementById('modal_delete_order_allowed');
        const deleteBlockedNote = document.getElementById('modal_delete_order_blocked');
        const deleteForm = document.getElementById('deleteOrderForm');
        const deleteCodeLabel = document.getElementById('delete_order_code_label');
        if (deleteAllowedBox && deleteBlockedNote && deleteForm && deleteCodeLabel) {
            const payStatus = order.payment_status || 'unpaid';
            const canDelete = order.status === 'cancelled' || (order.status === 'pending' && payStatus === 'unpaid');
            deleteForm.action = '/admin/orders/' + order.id;
            deleteCodeLabel.textContent = '#' + order.order_code;
            deleteAllowedBox.classList.toggle('hidden', !canDelete);
            deleteBlockedNote.classList.toggle('hidden', canDelete);
        }

        document.getElementById('orderDetailModal').classList.remove('hidden');
        if (window.createLucideIcons) window.createLucideIcons();
    }

    function openDeleteOrderConfirmModal() {
        const modal = document.getElementById('deleteOrderConfirmModal');
        if (modal) modal.classList.remove('hidden');
    }

    function closeDeleteOrderConfirmModal() {
        const modal = document.getElementById('deleteOrderConfirmModal');
        if (modal) modal.classList.add('hidden');
    }

    function closeOrderDetailModal() {
        document.getElementById('orderDetailModal').classList.add('hidden');
    }
</script>

@unless($isStaff)
<!-- Modal: Tambah Pesanan Manual (Walk-in / WhatsApp) -->
<div id="createOrderModal" class="hidden fixed inset-0 z-50 flex items-center justify-center p-4 bg-slate-900/60 backdrop-blur-xs">
    <div class="bg-white rounded-3xl w-full max-w-xl max-h-[90vh] flex flex-col shadow-2xl border border-stone-200 overflow-hidden">
        <div class="px-6 py-4 border-b border-stone-100 flex items-center justify-between shrink-0">
            <div>
                <h3 class="text-base font-extrabold text-[#131b2e]">Tambah Pesanan Manual</h3>
                <p class="text-[11px] text-stone-500">Catat pembelian walk-in di kasir atau order masuk via WhatsApp.</p>
            </div>
            <button type="button" onclick="closeCreateOrderModal()" class="p-1.5 rounded-xl text-stone-400 hover:bg-stone-100 hover:text-stone-700 transition-colors cursor-pointer">
                <i data-lucide="x" class="w-5 h-5"></i>
            </button>
        </div>

        <form method="POST" action="{{ route('admin.orders.store') }}" class="flex flex-col flex-1 min-h-0">
            @csrf
            <input type="hidden" name="_manual_order" value="1">

            <div class="p-5 sm:p-6 space-y-4 overflow-y-auto flex-1 min-h-0 text-xs">
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-3.5">
                    <div>
                        <label for="mo_customer_name" class="block font-bold text-stone-700 mb-1">Nama Pelanggan <span class="text-rose-500">*</span></label>
                        <input type="text" id="mo_customer_name" name="customer_name" required maxlength="100"
                               value="{{ old('_manual_order') ? old('customer_name') : '' }}"
                               placeholder="Contoh: Budi Santoso"
                               class="w-full px-3.5 py-2.5 rounded-xl border border-stone-200 bg-stone-50 text-xs text-[#131b2e] focus:outline-none focus:ring-2 focus:ring-[#f97316] focus:bg-white">
                    </div>
                    <div>
                        <label for="mo_customer_phone" class="block font-bold text-stone-700 mb-1">No. WhatsApp / HP <span class="text-rose-500">*</span></label>
                        <input type="text" id="mo_customer_phone" name="customer_phone" required maxlength="25"
                               value="{{ old('_manual_order') ? old('customer_phone') : '' }}"
                               placeholder="0812xxxxxxxx"
                               class="w-full px-3.5 py-2.5 rounded-xl border border-stone-200 bg-stone-50 text-xs text-[#131b2e] focus:outline-none focus:ring-2 focus:ring-[#f97316] focus:bg-white">
                    </div>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-3.5">
                    <div>
                        <label for="mo_delivery_method" class="block font-bold text-stone-700 mb-1">Metode Pengiriman <span class="text-rose-500">*</span></label>
                        <select id="mo_delivery_method" name="delivery_method" onchange="toggleManualOrderDelivery()"
                                class="w-full px-3.5 py-2.5 rounded-xl border border-stone-200 bg-stone-50 text-xs text-[#131b2e] font-medium focus:outline-none focus:ring-2 focus:ring-[#f97316] focus:bg-white">
                            <option value="pickup" {{ (old('_manual_order') ? old('delivery_method', 'pickup') : 'pickup') === 'pickup' ? 'selected' : '' }}>Ambil di Toko (Gratis)</option>
                            <option value="delivery" {{ (old('_manual_order') ? old('delivery_method') : '') === 'delivery' ? 'selected' : '' }}>Kurir Antar (+Rp {{ number_format($flatShippingFee, 0, ',', '.') }})</option>
                        </select>
                    </div>
                    <div>
                        <label for="mo_payment_method" class="block font-bold text-stone-700 mb-1">Metode Pembayaran <span class="text-rose-500">*</span></label>
                        <select id="mo_payment_method" name="payment_method"
                                class="w-full px-3.5 py-2.5 rounded-xl border border-stone-200 bg-stone-50 text-xs text-[#131b2e] font-medium focus:outline-none focus:ring-2 focus:ring-[#f97316] focus:bg-white">
                            <option value="cod" {{ (old('_manual_order') ? old('payment_method', 'cod') : 'cod') === 'cod' ? 'selected' : '' }}>Tunai / COD / Kasir</option>
                            <option value="qris" {{ (old('_manual_order') ? old('payment_method') : '') === 'qris' ? 'selected' : '' }}>QRIS (Toko)</option>
                            <option value="bank_transfer" {{ (old('_manual_order') ? old('payment_method') : '') === 'bank_transfer' ? 'selected' : '' }}>Transfer Bank</option>
                        </select>
                    </div>
                </div>

                <div id="mo_shipping_address_wrapper" class="hidden">
                    <label for="mo_shipping_address" class="block font-bold text-stone-700 mb-1">Alamat Pengiriman <span class="text-rose-500">*</span></label>
                    <textarea id="mo_shipping_address" name="shipping_address" rows="2" maxlength="1000"
                              placeholder="Tulis alamat lengkap pengiriman..."
                              class="w-full px-3.5 py-2 rounded-xl border border-stone-200 bg-stone-50 text-xs text-[#131b2e] focus:outline-none focus:ring-2 focus:ring-[#f97316] focus:bg-white">{{ old('_manual_order') ? old('shipping_address') : '' }}</textarea>
                </div>

                <div>
                    <label for="mo_shipping_notes" class="block font-bold text-stone-700 mb-1">Catatan (Opsional)</label>
                    <input type="text" id="mo_shipping_notes" name="shipping_notes" maxlength="500"
                           value="{{ old('_manual_order') ? old('shipping_notes') : '' }}"
                           placeholder="Contoh: Order via WA, titip satpam, dll."
                           class="w-full px-3.5 py-2.5 rounded-xl border border-stone-200 bg-stone-50 text-xs text-[#131b2e] focus:outline-none focus:ring-2 focus:ring-[#f97316] focus:bg-white">
                </div>

                <!-- Produk -->
                <div class="pt-2 border-t border-stone-100 space-y-2.5">
                    <div class="flex items-center justify-between">
                        <span class="font-bold text-stone-700 uppercase tracking-wider text-[11px]">Daftar Produk <span class="text-rose-500">*</span></span>
                        <button type="button" onclick="addManualOrderItemRow()"
                                class="inline-flex items-center gap-1 px-2.5 py-1 rounded-lg bg-orange-50 hover:bg-orange-100 text-[#f97316] border border-orange-200 font-bold text-[11px] transition-colors cursor-pointer">
                            <i data-lucide="plus" class="w-3.5 h-3.5"></i>
                            <span>Tambah Item</span>
                        </button>
                    </div>
                    <div id="mo_items_container" class="space-y-2"></div>
                </div>

                <!-- Ringkasan Estimasi -->
                <div class="p-3.5 rounded-2xl bg-amber-50/60 border border-amber-200/80 space-y-1.5">
                    <div class="flex items-center justify-between text-stone-600">
                        <span>Subtotal Produk</span>
                        <span class="font-bold text-stone-800" id="mo_preview_subtotal">Rp 0</span>
                    </div>
                    <div class="flex items-center justify-between text-stone-600">
                        <span>Biaya Kirim</span>
                        <span class="font-bold text-stone-800" id="mo_preview_shipping">Rp 0</span>
                    </div>
                    <div class="flex items-center justify-between pt-1.5 border-t border-amber-200/80 text-sm font-black text-[#131b2e]">
                        <span>Total Tagihan</span>
                        <span class="text-[#f97316]" id="mo_preview_total">Rp 0</span>
                    </div>
                </div>

                <label class="flex items-start gap-2.5 p-3 rounded-xl bg-emerald-50/60 border border-emerald-200 cursor-pointer">
                    <input type="checkbox" name="mark_paid_completed" value="1"
                           {{ old('_manual_order') && old('mark_paid_completed') ? 'checked' : '' }}
                           class="mt-0.5 rounded border-emerald-300 text-emerald-600 focus:ring-emerald-500">
                    <span class="text-[11px] text-emerald-900 font-semibold leading-relaxed">
                        Tandai langsung <strong>Lunas &amp; Selesai</strong> (cocok untuk transaksi walk-in yang langsung dibayar di kasir).
                    </span>
                </label>
            </div>

            <div class="px-6 py-4 border-t border-stone-100 bg-stone-50/60 flex items-center justify-end gap-2.5 shrink-0">
                <button type="button" onclick="closeCreateOrderModal()"
                        class="px-4 py-2 rounded-xl border border-stone-200 bg-white hover:bg-stone-100 text-stone-600 font-bold text-xs transition-colors cursor-pointer">
                    Batal
                </button>
                <button type="submit"
                        class="px-5 py-2 rounded-xl bg-[#f97316] hover:bg-[#ea580c] text-white font-bold text-xs transition-colors shadow-xs cursor-pointer">
                    Simpan Pesanan
                </button>
            </div>
        </form>
    </div>
</div>

<script>
    const manualOrderProducts = @json($products);
    const manualOrderFlatShipping = {{ (int) $flatShippingFee }};
    let manualOrderRowIndex = 0;

    function formatRupiahManual(amount) {
        return 'Rp ' + Number(amount || 0).toLocaleString('id-ID');
    }

    function openCreateOrderModal() {
        const modal = document.getElementById('createOrderModal');
        if (!modal) return;
        const container = document.getElementById('mo_items_container');
        if (container && container.children.length === 0) {
            addManualOrderItemRow();
        }
        toggleManualOrderDelivery();
        recalcManualOrderTotal();
        modal.classList.remove('hidden');
        if (window.createLucideIcons) window.createLucideIcons();
    }

    function closeCreateOrderModal() {
        const modal = document.getElementById('createOrderModal');
        if (modal) modal.classList.add('hidden');
    }

    function toggleManualOrderDelivery() {
        const method = document.getElementById('mo_delivery_method')?.value || 'pickup';
        const wrapper = document.getElementById('mo_shipping_address_wrapper');
        const addressInput = document.getElementById('mo_shipping_address');
        if (!wrapper || !addressInput) return;

        if (method === 'delivery') {
            wrapper.classList.remove('hidden');
            addressInput.required = true;
        } else {
            wrapper.classList.add('hidden');
            addressInput.required = false;
        }
        recalcManualOrderTotal();
    }

    function addManualOrderItemRow(selectedProductId = '', qtyValue = 1) {
        const container = document.getElementById('mo_items_container');
        if (!container) return;

        const idx = manualOrderRowIndex++;
        const row = document.createElement('div');
        row.className = 'flex items-center gap-2 manual-order-item-row';

        const select = document.createElement('select');
        select.name = `items[${idx}][product_id]`;
        select.required = true;
        select.className = 'flex-1 min-w-0 px-3 py-2 rounded-xl border border-stone-200 bg-stone-50 text-xs text-[#131b2e] focus:outline-none focus:ring-2 focus:ring-[#f97316] focus:bg-white';
        select.addEventListener('change', recalcManualOrderTotal);

        const defaultOpt = document.createElement('option');
        defaultOpt.value = '';
        defaultOpt.textContent = '-- Pilih Produk --';
        select.appendChild(defaultOpt);

        manualOrderProducts.forEach(function (product) {
            const opt = document.createElement('option');
            opt.value = String(product.id);
            opt.dataset.price = String(product.price);
            if (Number(product.stock) <= 0) {
                opt.disabled = true;
            }
            if (String(product.id) === String(selectedProductId)) {
                opt.selected = true;
            }
            const stockNote = Number(product.stock) <= 0 ? 'Habis' : 'Stok ' + product.stock;
            opt.textContent = `${product.name} — ${formatRupiahManual(product.price)} (${stockNote})`;
            select.appendChild(opt);
        });

        const qtyInput = document.createElement('input');
        qtyInput.type = 'number';
        qtyInput.name = `items[${idx}][quantity]`;
        qtyInput.required = true;
        qtyInput.min = '1';
        qtyInput.max = '999';
        qtyInput.value = String(qtyValue);
        qtyInput.className = 'w-20 px-2.5 py-2 rounded-xl border border-stone-200 bg-stone-50 text-xs text-center font-bold text-[#131b2e] focus:outline-none focus:ring-2 focus:ring-[#f97316] focus:bg-white';
        qtyInput.addEventListener('input', recalcManualOrderTotal);

        const removeBtn = document.createElement('button');
        removeBtn.type = 'button';
        removeBtn.title = 'Hapus baris';
        removeBtn.className = 'p-2 rounded-xl border border-stone-200 text-stone-400 hover:text-rose-600 hover:border-rose-200 hover:bg-rose-50 transition-colors cursor-pointer shrink-0';
        removeBtn.innerHTML = '<i data-lucide="trash-2" class="w-4 h-4"></i>';
        removeBtn.addEventListener('click', function () {
            removeManualOrderItemRow(removeBtn);
        });

        row.appendChild(select);
        row.appendChild(qtyInput);
        row.appendChild(removeBtn);

        container.appendChild(row);
        recalcManualOrderTotal();
        if (window.createLucideIcons) window.createLucideIcons();
    }

    function removeManualOrderItemRow(button) {
        const container = document.getElementById('mo_items_container');
        if (!container) return;
        const rows = container.querySelectorAll('.manual-order-item-row');
        if (rows.length <= 1) {
            return;
        }
        button.closest('.manual-order-item-row')?.remove();
        recalcManualOrderTotal();
    }

    function recalcManualOrderTotal() {
        let subtotal = 0;
        document.querySelectorAll('#mo_items_container .manual-order-item-row').forEach(function (row) {
            const select = row.querySelector('select');
            const qtyInput = row.querySelector('input[type="number"]');
            if (!select || !qtyInput) return;
            const option = select.options[select.selectedIndex];
            const price = Number(option?.dataset?.price || 0);
            const qty = Math.max(0, Number(qtyInput.value || 0));
            subtotal += price * qty;
        });

        const method = document.getElementById('mo_delivery_method')?.value || 'pickup';
        const shipping = method === 'delivery' ? manualOrderFlatShipping : 0;

        document.getElementById('mo_preview_subtotal').innerText = formatRupiahManual(subtotal);
        document.getElementById('mo_preview_shipping').innerText = formatRupiahManual(shipping);
        document.getElementById('mo_preview_total').innerText = formatRupiahManual(subtotal + shipping);
    }

    @if(old('_manual_order') && $errors->any())
    document.addEventListener('DOMContentLoaded', function () {
        const oldItems = @json(array_values((array) old('items', [])));
        if (oldItems.length > 0) {
            oldItems.forEach(function (item) {
                addManualOrderItemRow(item.product_id || '', item.quantity || 1);
            });
        }
        openCreateOrderModal();
    });
    @endif
</script>
@endunless
@endsection
