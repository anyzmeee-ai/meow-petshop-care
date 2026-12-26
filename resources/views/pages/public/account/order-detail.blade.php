@extends('layouts.public')

@section('title', 'Rincian Pesanan #' . $order->order_code . ' - MEOW Pet Shop')
@section('meta_description', 'Invoice dan rincian status pesanan #' . $order->order_code . ' di MEOW Pet Shop n Care Purwokerto.')

@section('content')
<div class="bg-[#faf8ff] min-h-screen py-10 sm:py-14">
    <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 space-y-6">

        <!-- Back to Orders Navigation -->
        <div>
            <a href="{{ route('account.orders', ['tab' => 'orders']) }}" class="inline-flex items-center gap-2 text-xs font-bold text-stone-600 hover:text-[#f97316] transition-colors">
                <i data-lucide="arrow-left" class="w-4 h-4"></i>
                <span>Kembali ke Riwayat Pesanan</span>
            </a>
        </div>

        <!-- Main Invoice Card -->
        <div class="bg-white rounded-3xl border border-stone-200/90 shadow-sm overflow-hidden">
            
            <!-- Invoice Header Banner -->
            <div class="bg-gradient-to-r from-orange-500 via-[#f97316] to-amber-500 text-white p-5 sm:p-8 flex flex-col sm:flex-row sm:items-center justify-between gap-4">
                <div class="space-y-1">
                    <div class="flex items-center gap-2">
                        <i data-lucide="receipt" class="w-5 h-5 sm:w-6 sm:h-6 text-white/90"></i>
                        <h1 class="text-lg sm:text-2xl font-black tracking-tight">Invoice Pesanan</h1>
                    </div>
                    <p class="text-white/85 text-xs sm:text-sm">Nomor Transaksi: <span class="font-mono font-bold">{{ $order->order_code }}</span></p>
                </div>

                <div class="flex flex-col sm:items-end gap-2">
                    <div class="flex items-center gap-2 flex-wrap sm:justify-end">
                        @php
                            $orderStatusMeta = [
                                'pending' => ['label' => 'Menunggu Konfirmasi', 'bg' => 'bg-amber-100 text-amber-950', 'icon' => 'clock', 'step' => 1],
                                'processing' => ['label' => 'Sedang Diproses', 'bg' => 'bg-sky-100 text-sky-950', 'icon' => 'package-check', 'step' => 2],
                                'shipping' => ['label' => $order->delivery_method === 'delivery' ? 'Dalam Pengiriman' : 'Siap Diambil di Toko', 'bg' => 'bg-indigo-100 text-indigo-950', 'icon' => $order->delivery_method === 'delivery' ? 'truck' : 'store', 'step' => 3],
                                'completed' => ['label' => 'Pesanan Selesai', 'bg' => 'bg-emerald-100 text-emerald-950', 'icon' => 'check-circle-2', 'step' => 4],
                                'cancelled' => ['label' => 'Pesanan Dibatalkan', 'bg' => 'bg-rose-100 text-rose-950', 'icon' => 'x-circle', 'step' => 0],
                            ];
                            $detailStatus = $orderStatusMeta[$order->status] ?? $orderStatusMeta['pending'];
                        @endphp
                        
                        <!-- Status Pesanan -->
                        <span class="inline-flex items-center gap-1.5 px-3.5 py-1.5 rounded-full text-xs font-bold {{ $detailStatus['bg'] }} shadow-sm">
                            <i data-lucide="{{ $detailStatus['icon'] }}" class="w-3.5 h-3.5"></i>
                            <span>{{ $detailStatus['label'] }}</span>
                        </span>

                        <!-- Status Pembayaran -->
                        @if($order->payment_status === 'pending_verification')
                        <span class="inline-flex items-center gap-1 px-3 py-1.5 rounded-full text-xs font-bold bg-white/20 text-white backdrop-blur-xs border border-white/30">
                            <i data-lucide="clock-3" class="w-3 h-3"></i>
                            <span>Verifikasi Pembayaran</span>
                        </span>
                        @elseif($order->payment_status === 'paid')
                        <span class="inline-flex items-center gap-1 px-3 py-1.5 rounded-full text-xs font-bold bg-white/20 text-white backdrop-blur-xs border border-white/30">
                            <i data-lucide="check" class="w-3 h-3"></i>
                            <span>Lunas</span>
                        </span>
                        @elseif($order->payment_status === 'rejected')
                        <span class="inline-flex items-center gap-1 px-3.5 py-1.5 rounded-full text-xs font-bold bg-rose-200 text-rose-950 shadow-sm">
                            <i data-lucide="alert-circle" class="w-3 h-3"></i>
                            <span>Bukti Ditolak</span>
                        </span>
                        @elseif($order->payment_method === 'cod')
                        <span class="inline-flex items-center gap-1 px-3 py-1.5 rounded-full text-xs font-bold bg-white/20 text-white backdrop-blur-xs border border-white/30">
                            <i data-lucide="hand-coins" class="w-3 h-3"></i>
                            <span>Bayar di Tempat (COD)</span>
                        </span>
                        @else
                        <span class="inline-flex items-center gap-1 px-3 py-1.5 rounded-full text-xs font-bold bg-white/20 text-white backdrop-blur-xs border border-white/30">
                            <i data-lucide="credit-card" class="w-3 h-3"></i>
                            <span>Belum Bayar</span>
                        </span>
                        @endif
                    </div>
                    <span class="text-[11px] text-white/80">Dibuat: {{ $order->created_at->timezone(config('app.timezone', 'Asia/Jakarta'))->translatedFormat('d M Y, H:i') }} WIB</span>
                </div>
            </div>

            <div class="p-4 sm:p-8 space-y-6 sm:space-y-8">

                <!-- Visual Progress Tracker (Stepper) -->
                @if($order->status !== 'cancelled')
                <div class="p-5 sm:p-6 rounded-2xl bg-stone-50 border border-stone-100">
                    <span class="text-xs font-bold text-stone-400 uppercase tracking-wider block mb-4">Lacak Status Pesanan</span>
                    @php
                        $orderSteps = [
                            ['step' => 1, 'label' => 'Pesanan Dibuat', 'icon' => 'file-text'],
                            ['step' => 2, 'label' => 'Diproses Toko', 'icon' => 'package-check'],
                            ['step' => 3, 'label' => $order->delivery_method === 'delivery' ? 'Dalam Pengiriman' : 'Siap Diambil', 'icon' => $order->delivery_method === 'delivery' ? 'truck' : 'store'],
                            ['step' => 4, 'label' => 'Pesanan Selesai', 'icon' => 'check-circle-2'],
                        ];
                    @endphp
                    @include('pages.public.account._stepper', [
                        'steps' => $orderSteps,
                        'currentStep' => $detailStatus['step'],
                        'gridColsClass' => 'sm:grid-cols-4',
                    ])
                </div>
                @else
                <div class="p-4 bg-rose-50 rounded-2xl border border-rose-200 text-xs sm:text-sm text-rose-800 flex items-center gap-3">
                    <i data-lucide="alert-octagon" class="w-5 h-5 text-rose-600 shrink-0"></i>
                    <div>
                        <span class="font-bold">Pesanan Telah Dibatalkan</span>
                        <p class="text-rose-700 text-xs mt-0.5">Pesanan ini tidak lagi diproses. Silakan buat pesanan baru atau hubungi layanan pelanggan MEOW jika ada kendala.</p>
                    </div>
                </div>
                @endif

                <!-- Informasi Pembeli & Pengiriman -->
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6 p-5 rounded-2xl bg-stone-50 border border-stone-100 text-xs">
                    <div class="space-y-1.5">
                        <h3 class="font-bold text-stone-400 uppercase tracking-wider text-[11px]">Informasi Penerima</h3>
                        <p class="font-bold text-sm text-[#131b2e]">{{ $order->customer_name }}</p>
                        <p class="text-stone-600 flex items-center gap-1.5">
                            <i data-lucide="phone" class="w-3.5 h-3.5 text-stone-400"></i>
                            {{ $order->customer_phone }}
                        </p>
                    </div>

                    <div class="space-y-1.5">
                        <h3 class="font-bold text-stone-400 uppercase tracking-wider text-[11px]">Metode & Alamat Pengiriman</h3>
                        <p class="font-bold text-sm text-[#131b2e]">
                            {{ $order->delivery_method === 'delivery' ? 'Kurir Toko MEOW (Delivery)' : 'Ambil di Toko MEOW (Pickup)' }}
                        </p>
                        <p class="text-stone-600 leading-relaxed">
                            {{ $order->shipping_address ?: config('store.address') . ' (Toko ' . config('store.name') . ')' }}
                        </p>
                        @if($order->delivery_method === 'delivery' && $order->shipping_maps_link)
                            <a href="{{ $order->shipping_maps_link }}"
                               target="_blank"
                               rel="noopener noreferrer"
                               class="inline-flex items-center gap-1 text-xs font-bold text-[#f97316] hover:underline pt-0.5">
                                <i data-lucide="map-pin" class="w-3.5 h-3.5"></i>
                                <span>Titik Pengiriman di Google Maps ↗</span>
                            </a>
                        @endif
                    </div>
                </div>

                <!-- Tabel Item Produk -->
                <div class="space-y-4">
                    <h3 class="font-extrabold text-[#131b2e] text-base">Rincian Barang yang Dipesan</h3>
                    <div class="border border-stone-200/80 rounded-2xl overflow-hidden divide-y divide-stone-100">
                        @foreach($order->items as $item)
                        <div class="p-4 flex items-center justify-between gap-4">
                            <div class="flex items-center gap-3.5 min-w-0">
                                <div class="w-12 h-12 rounded-xl bg-stone-100 flex items-center justify-center shrink-0 overflow-hidden text-stone-400">
                                    @if($item->product && $item->product->image_url)
                                    <img src="{{ $item->product->image_url }}" alt="{{ $item->product->name }}" class="w-full h-full object-cover">
                                    @else
                                    <i data-lucide="package" class="w-6 h-6 text-stone-300"></i>
                                    @endif
                                </div>
                                <div class="truncate">
                                    <h4 class="font-bold text-sm text-[#131b2e] truncate">{{ $item->product->name ?? 'Produk MEOW' }}</h4>
                                    <span class="text-xs text-stone-500">
                                        {{ $item->quantity }} x Rp {{ number_format($item->unit_price, 0, ',', '.') }}
                                    </span>
                                </div>
                            </div>
                            <span class="font-extrabold text-sm text-[#131b2e] shrink-0">
                                Rp {{ number_format($item->subtotal, 0, ',', '.') }}
                            </span>
                        </div>
                        @endforeach
                    </div>
                </div>

                <!-- Ringkasan Biaya -->
                <div class="bg-stone-50 p-5 rounded-2xl border border-stone-200/70 space-y-2.5 text-xs sm:text-sm">
                    <div class="flex justify-between text-stone-600">
                        <span>Subtotal Belanja:</span>
                        <span class="font-semibold text-stone-800">
                            Rp {{ number_format($order->total_amount - $order->shipping_cost, 0, ',', '.') }}
                        </span>
                    </div>
                    <div class="flex justify-between text-stone-600">
                        <span>Ongkos Kirim:</span>
                        <span class="font-semibold text-stone-800">
                            {{ $order->shipping_cost > 0 ? 'Rp ' . number_format($order->shipping_cost, 0, ',', '.') : 'Gratis (Ambil di Toko)' }}
                        </span>
                    </div>
                    @if($order->unique_code > 0)
                    <div class="flex justify-between text-stone-600">
                        <span>Kode Unik Verifikasi:</span>
                        <span class="font-bold text-orange-600">
                            +{{ $order->unique_code }}
                        </span>
                    </div>
                    @endif
                    <div class="pt-2 border-t border-stone-200 flex justify-between items-center gap-3 text-sm sm:text-base font-extrabold text-[#131b2e]">
                        <span>Total Pembayaran{{ $order->payment_method === 'cod' ? ($order->delivery_method === 'pickup' ? ' (Bayar di Kasir)' : ' (Bayar Tunai ke Kurir)') : ' (Wajib Ditransfer)' }}:</span>
                        <span class="text-[#f97316] text-base sm:text-lg font-black whitespace-nowrap shrink-0">
                            Rp {{ number_format($order->final_amount ?: $order->total_amount, 0, ',', '.') }}
                        </span>
                    </div>
                </div>

                <!-- Informasi Metode Pembayaran -->
                <div class="pt-2 flex flex-col sm:flex-row sm:items-center justify-between gap-4 p-5 rounded-2xl bg-stone-50 border border-stone-200/80">
                    <div class="flex items-center gap-3">
                        <div class="w-10 h-10 rounded-xl bg-orange-100 flex items-center justify-center text-[#f97316] shrink-0">
                            <i data-lucide="credit-card" class="w-5 h-5"></i>
                        </div>
                        <div>
                            <span class="text-xs text-stone-500 block">Metode Pembayaran</span>
                            <h4 class="font-extrabold text-sm text-[#131b2e]">{{ $order->payment_method_label }}</h4>
                        </div>
                    </div>
                    <div class="flex flex-col sm:flex-row sm:flex-wrap items-stretch sm:items-center gap-2.5 w-full sm:w-auto">
                        @if($order->payment_method !== 'cod' && $order->payment_status !== 'paid' && $order->status !== 'cancelled')
                        <a href="{{ route('orders.payment', $order->id) }}"
                           class="w-full sm:w-auto inline-flex items-center justify-center gap-2 px-5 py-2.5 rounded-xl bg-[#f97316] hover:bg-[#ea580c] text-white font-bold text-xs shadow-md shadow-[#f97316]/20 transition-all shrink-0">
                            <i data-lucide="upload" class="w-4 h-4"></i>
                            <span>Buka Halaman Pembayaran &amp; Upload Bukti</span>
                        </a>
                        @elseif($order->payment_method === 'cod' && $order->payment_status !== 'paid' && $order->status !== 'cancelled')
                        <div class="w-full sm:w-auto inline-flex items-center justify-center gap-2 px-4 py-2.5 rounded-xl bg-amber-100 text-amber-900 border border-amber-200 font-bold text-xs text-center">
                            <i data-lucide="hand-coins" class="w-4 h-4 text-amber-600 shrink-0"></i>
                            <span>{{ $order->delivery_method === 'pickup' ? 'Bayar di Kasir saat Mengambil Pesanan di Toko' : 'Bayar Tunai ke Kurir saat Pesanan Tiba' }}</span>
                        </div>
                        @elseif($order->payment_status === 'paid')
                        <span class="w-full sm:w-auto inline-flex items-center justify-center gap-1.5 px-4 py-2 rounded-xl text-xs font-bold bg-emerald-100 text-emerald-800">
                            <i data-lucide="check-circle" class="w-4 h-4 text-emerald-600"></i>
                            <span>Pembayaran Telah Lunas Terverifikasi</span>
                        </span>
                        @endif

                        @if($order->status === 'shipping' && (int) $order->user_id === (int) $user->id)
                        <form action="{{ route('account.orders.confirm-received', $order->order_code) }}"
                              method="POST"
                              class="w-full sm:w-auto"
                              onsubmit="return confirm('Konfirmasi bahwa pesanan #{{ $order->order_code }} sudah Anda terima dengan baik? Status pesanan akan diubah menjadi Selesai.');">
                            @csrf
                            @method('PATCH')
                            <button type="submit"
                                    class="w-full sm:w-auto inline-flex items-center justify-center gap-2 px-4 py-2.5 rounded-xl bg-emerald-600 hover:bg-emerald-700 text-white font-bold text-xs shadow-sm transition-all cursor-pointer">
                                <i data-lucide="package-check" class="w-4 h-4"></i>
                                <span>Pesanan Diterima</span>
                            </button>
                        </form>
                        @endif

                        @if($order->status === 'completed')
                        @php
                            $firstDetailProduct = $order->items->first()?->product;
                            $detailBuyAgainUrl = ($order->items->count() === 1 && $firstDetailProduct && $firstDetailProduct->is_active)
                                ? route('catalog.show', $firstDetailProduct->slug)
                                : route('catalog');
                        @endphp
                        <a href="{{ $detailBuyAgainUrl }}"
                           class="w-full sm:w-auto inline-flex items-center justify-center gap-2 px-4 py-2.5 rounded-xl bg-[#f97316] hover:bg-[#ea580c] text-white font-bold text-xs shadow-sm transition-all">
                            <i data-lucide="rotate-ccw" class="w-4 h-4"></i>
                            <span>Beli Lagi</span>
                        </a>
                        @endif

                        @php
                            $detailCsText = rawurlencode('Halo Admin MEOW Petshop & Care, saya ingin menanyakan pesanan produk saya dengan kode ' . $order->order_code . '.');
                        @endphp
                        <a href="https://wa.me/{{ config('store.whatsapp_number') }}?text={{ $detailCsText }}"
                           target="_blank"
                           rel="noopener noreferrer"
                           class="w-full sm:w-auto inline-flex items-center justify-center gap-2 px-4 py-2.5 rounded-xl bg-emerald-50 hover:bg-emerald-100 text-emerald-700 font-bold text-xs transition-colors">
                            <i data-lucide="message-circle" class="w-4 h-4"></i>
                            <span>Hubungi CS</span>
                        </a>
                    </div>
                </div>

            </div>
        </div>

    </div>
</div>
@endsection
