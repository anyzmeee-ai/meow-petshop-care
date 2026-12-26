@extends('layouts.public')

@section('title', 'Checkout Pesanan - ' . config('store.name'))

@push('styles')
<link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" />
@endpush

@section('content')
<div class="min-h-screen bg-[#fafaf9] pt-6 sm:pt-8 pb-16">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        
        <!-- Breadcrumb & Header -->
        <div class="mb-6">
            <nav class="flex items-center gap-2 text-xs font-medium text-stone-500 mb-2">
                <a href="{{ route('home') }}" class="hover:text-stone-900 transition-colors">Beranda</a>
                <i data-lucide="chevron-right" class="w-3.5 h-3.5 text-stone-400"></i>
                <a href="{{ route('catalog') }}" class="hover:text-stone-900 transition-colors">Katalog Produk</a>
                <i data-lucide="chevron-right" class="w-3.5 h-3.5 text-stone-400"></i>
                <span class="text-[#ea580c] font-semibold">Checkout</span>
            </nav>
            <h1 class="text-2xl sm:text-3xl font-extrabold text-[#1c1917] tracking-tight">Formulir Checkout</h1>
            <p class="text-sm text-stone-500 mt-1">Lengkapi alamat pengiriman dan pilih metode pembayaran untuk memproses pesanan Anda.</p>
        </div>

        @if(session('error'))
        <div class="mb-6 p-4 rounded-2xl bg-rose-50 border border-rose-200 text-rose-800 text-sm">
            <div class="flex items-center gap-2 font-bold">
                <i data-lucide="alert-circle" class="w-5 h-5 text-rose-600 shrink-0"></i>
                <span>{{ session('error') }}</span>
            </div>
        </div>
        @endif

        @if($errors->any())
        <div class="mb-6 p-4 rounded-2xl bg-rose-50 border border-rose-200 text-rose-800 text-sm">
            <div class="flex items-center gap-2 font-bold mb-1">
                <i data-lucide="alert-circle" class="w-5 h-5 text-rose-600"></i>
                <span>Terdapat kesalahan pada formulir checkout:</span>
            </div>
            <ul class="list-disc list-inside space-y-0.5 text-xs text-rose-700 ml-2">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
        @endif

        <!-- Form Checkout Utama -->
        <form id="checkout-form" action="{{ route('checkout.store') }}" method="POST" class="grid grid-cols-1 lg:grid-cols-12 gap-8 items-start">
            @csrf

            <!-- Hidden input untuk membawa items cart dari localStorage -->
            <input type="hidden" name="items" id="form-items-input" value="{{ old('items') ? json_encode(old('items')) : '' }}">

            <!-- Kolom Kiri: Data Penerima & Pembayaran (8 Kolom) -->
            <div class="lg:col-span-7 xl:col-span-8 space-y-6">

                <!-- 1. Data Penerima & Pengiriman -->
                <div class="bg-white rounded-2xl border border-stone-200/80 p-6 shadow-sm">
                    <div class="flex items-center gap-3 pb-4 mb-5 border-b border-stone-100">
                        <div class="w-9 h-9 rounded-xl bg-orange-100/70 text-[#ea580c] flex items-center justify-center font-bold text-sm">
                            1
                        </div>
                        <div>
                            <h2 class="text-base font-bold text-[#1c1917]">Data Penerima & Pengiriman</h2>
                            <p class="text-xs text-stone-500">Informasi identitas penerima pesanan barang</p>
                        </div>
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 mb-4">
                        <div>
                            <label for="customer_name" class="block text-xs font-bold text-stone-700 mb-1.5">Nama Lengkap Penerima <span class="text-rose-500">*</span></label>
                            <input type="text" id="customer_name" name="customer_name" required
                                   value="{{ old('customer_name', auth()->user()->name ?? '') }}"
                                   placeholder="Contoh: Risa Ananda"
                                   class="w-full px-3.5 py-2.5 rounded-xl border border-stone-300 text-base sm:text-sm focus:outline-none focus:ring-2 focus:ring-[#ea580c] focus:border-transparent transition-all">
                        </div>

                        <div>
                            <label for="customer_phone" class="block text-xs font-bold text-stone-700 mb-1.5">No. WhatsApp / Telepon <span class="text-rose-500">*</span></label>
                            <input type="text" id="customer_phone" name="customer_phone" required
                                   value="{{ old('customer_phone', auth()->user()->phone ?? '') }}"
                                   placeholder="Contoh: 081234567890"
                                   class="w-full px-3.5 py-2.5 rounded-xl border border-stone-300 text-base sm:text-sm focus:outline-none focus:ring-2 focus:ring-[#ea580c] focus:border-transparent transition-all">
                        </div>
                    </div>

                    <!-- Metode Pengiriman -->
                    @php
                        $selectedDelivery = old('delivery_method', 'delivery');
                        $isDelivery = $selectedDelivery === 'delivery';
                        $isPickup = $selectedDelivery === 'pickup';
                        $flatShippingFee = max(0, (int) store_setting('shipping_flat_fee', 15000));
                        $shippingCoverageArea = store_setting('shipping_coverage_area', 'Purwokerto Timur, Barat, Utara, Selatan, dan sekitarnya');
                    @endphp
                    <div class="mb-5">
                        <label class="block text-xs font-bold text-stone-700 mb-2">Metode Pengiriman <span class="text-rose-500">*</span></label>
                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                            <label class="relative flex items-start gap-3 p-4 rounded-2xl cursor-pointer transition delivery-option {{ $isDelivery ? 'border-2 border-orange-500 bg-orange-50/40 ring-1 ring-orange-500/20' : 'border border-slate-200 bg-white hover:border-orange-300' }}">
                                <input type="radio" name="delivery_method" value="delivery" class="sr-only" {{ $isDelivery ? 'checked' : '' }} onchange="toggleDeliveryMethod(this.value)">
                                <span class="selection-indicator absolute top-3 right-3 w-5 h-5 rounded-full flex items-center justify-center transition {{ $isDelivery ? 'bg-orange-500 border border-orange-500 text-white' : 'border border-slate-300 bg-white' }}">
                                    <span class="selection-check {{ $isDelivery ? '' : 'hidden' }}">
                                        <i data-lucide="check" class="w-3 h-3 stroke-[3]"></i>
                                    </span>
                                </span>
                                <div class="flex-1 pr-7">
                                    <div class="flex flex-wrap items-center justify-between gap-2">
                                        <span class="text-sm font-bold text-[#1c1917]">Kurir Antar Toko</span>
                                        <span class="text-xs font-bold text-[#ea580c]">+Rp {{ number_format($flatShippingFee, 0, ',', '.') }}</span>
                                    </div>
                                    <p class="text-xs text-stone-500 mt-0.5">Dikirim langsung kurir {{ config('store.name') }}</p>
                                </div>
                            </label>

                            <label class="relative flex items-start gap-3 p-4 rounded-2xl cursor-pointer transition delivery-option {{ $isPickup ? 'border-2 border-orange-500 bg-orange-50/40 ring-1 ring-orange-500/20' : 'border border-slate-200 bg-white hover:border-orange-300' }}">
                                <input type="radio" name="delivery_method" value="pickup" class="sr-only" {{ $isPickup ? 'checked' : '' }} onchange="toggleDeliveryMethod(this.value)">
                                <span class="selection-indicator absolute top-3 right-3 w-5 h-5 rounded-full flex items-center justify-center transition {{ $isPickup ? 'bg-orange-500 border border-orange-500 text-white' : 'border border-slate-300 bg-white' }}">
                                    <span class="selection-check {{ $isPickup ? '' : 'hidden' }}">
                                        <i data-lucide="check" class="w-3 h-3 stroke-[3]"></i>
                                    </span>
                                </span>
                                <div class="flex-1 pr-7">
                                    <div class="flex flex-wrap items-center justify-between gap-2">
                                        <span class="text-sm font-bold text-[#1c1917]">Ambil di Toko</span>
                                        <span class="text-xs font-bold text-emerald-600">Gratis (Rp 0)</span>
                                    </div>
                                    <p class="text-xs text-stone-500 mt-0.5">Ambil langsung di toko {{ config('store.name') }}</p>
                                </div>
                            </label>
                        </div>

                        <p id="delivery-coverage-note" class="text-xs text-slate-500 flex items-start gap-1.5 mt-2 {{ $isPickup ? 'hidden' : '' }}">
                            <i data-lucide="info" class="w-3.5 h-3.5 text-orange-500 shrink-0 mt-0.5"></i>
                            <span>Tarif flat Rp {{ number_format($flatShippingFee, 0, ',', '.') }} berlaku untuk area {{ $shippingCoverageArea }}. Untuk lokasi di luar jangkauan lokal, admin akan mengonfirmasi penyesuaian ongkir via WhatsApp.</span>
                        </p>
                    </div>

                    <!-- Alamat Pengiriman & Peta (Hanya aktif jika Delivery) -->
                    <div id="shipping-address-container" class="space-y-4 {{ $isPickup ? 'hidden' : '' }}">
                        <div>
                            <label for="shipping_address" class="block text-xs font-bold text-stone-700 mb-1.5">Alamat Lengkap Pengiriman <span class="text-rose-500">* (Wajib diisi)</span></label>
                            <textarea id="shipping_address" name="shipping_address" rows="3"
                                      placeholder="Klik peta, geser pin, atau tekan Gunakan Lokasi Saya untuk mengisi otomatis — atau ketik manual"
                                      class="w-full px-3.5 py-2.5 rounded-xl border border-stone-300 text-base sm:text-sm focus:outline-none focus:ring-2 focus:ring-[#ea580c] focus:border-transparent transition-all">{{ old('shipping_address') }}</textarea>
                        </div>

                        <!-- Pemilih Titik Lokasi Peta Interaktif (Leaflet.js + OpenStreetMap) -->
                        <div class="space-y-2.5">
                            <div class="flex flex-wrap items-center justify-between gap-2">
                                <div>
                                    <span class="block text-xs font-bold text-stone-700">
                                        Pilih Lokasi di Peta <span class="text-stone-400 font-normal">(Opsional)</span>
                                    </span>
                                    <span class="text-[11px] text-stone-500">Klik peta atau geser pin — alamat lengkap di atas terisi otomatis.</span>
                                </div>
                                <button type="button"
                                        id="shipping-gps-btn"
                                        onclick="useCurrentShippingLocation()"
                                        class="px-3.5 py-2 rounded-xl border border-orange-500 bg-white hover:bg-orange-50 text-orange-600 text-xs font-bold transition-colors shrink-0 inline-flex items-center justify-center gap-1.5 cursor-pointer disabled:opacity-60 disabled:cursor-not-allowed">
                                    <i data-lucide="crosshair" class="w-3.5 h-3.5"></i>
                                    <span id="shipping-gps-btn-label">Gunakan Lokasi Saya (GPS)</span>
                                </button>
                            </div>

                            <p id="shipping-map-feedback" class="hidden text-[11px] font-medium rounded-xl px-3 py-2"></p>

                            <div class="relative z-0 isolate">
                                <div id="shipping-map" class="h-56 w-full rounded-xl border border-slate-200 overflow-hidden bg-stone-100"></div>
                            </div>

                            <input type="hidden" id="shipping_maps_link" name="shipping_maps_link" value="{{ old('shipping_maps_link', '') }}">
                        </div>
                    </div>

                    <!-- Kartu Informasi Pengambilan di Toko (Hanya aktif jika Pickup) -->
                    <div id="store-pickup-info-card" class="bg-orange-50/50 border border-orange-200 rounded-xl p-4 space-y-2.5 mb-4 {{ $isPickup ? '' : 'hidden' }}">
                        <div class="flex items-center gap-2 text-[#9a3412] font-bold text-xs sm:text-sm">
                            <i data-lucide="store" class="w-4 h-4 text-[#ea580c] shrink-0"></i>
                            <span>Lokasi Pengambilan Pesanan ({{ config('store.name') }})</span>
                        </div>
                        <div class="space-y-1 text-xs text-stone-700 leading-relaxed">
                            <p><strong class="text-[#1c1917]">Alamat:</strong> {{ config('store.address') }}</p>
                            <p><strong class="text-[#1c1917]">Jam Operasional:</strong> {{ config('store.open_hours') }}</p>
                            <p><strong class="text-[#1c1917]">Telepon / WhatsApp:</strong> {{ config('store.phone_display') }}</p>
                        </div>
                        <div>
                            <a href="{{ config('store.maps_url') }}"
                               target="_blank"
                               rel="noopener noreferrer"
                               class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-lg bg-white border border-orange-300 hover:bg-orange-100/70 text-[#ea580c] text-xs font-bold transition-colors">
                                <i data-lucide="map-pin" class="w-3.5 h-3.5"></i>
                                <span>Buka Lokasi Toko di Google Maps ↗</span>
                            </a>
                        </div>
                    </div>

                    <!-- Catatan Dinamis (Tampil pada Kurir maupun Ambil di Toko) -->
                    <div class="mt-4">
                        <label for="shipping_notes" id="shipping_notes_label" class="block text-xs font-bold text-stone-700 mb-1.5">
                            {{ $isPickup ? 'Catatan Pesanan / Estimasi Jam Ambil (Opsional)' : 'Catatan Tambahan untuk Kurir (Opsional)' }}
                        </label>
                        <input type="text" id="shipping_notes" name="shipping_notes"
                               value="{{ old('shipping_notes') }}"
                               placeholder="{{ $isPickup ? 'Contoh: Rencana diambil hari ini sekitar jam 16.00 WIB' : 'Contoh: Tolong titipkan satpam atau dekat gerbang hitam' }}"
                               class="w-full px-3.5 py-2.5 rounded-xl border border-stone-300 text-base sm:text-sm focus:outline-none focus:ring-2 focus:ring-[#ea580c] focus:border-transparent transition-all">
                    </div>
                </div>

                <!-- 2. Metode Pembayaran -->
                @php
                    $selectedPayment = old('payment_method', 'qris');
                    $isQris = $selectedPayment === 'qris';
                    $isBankTransfer = in_array($selectedPayment, ['bank_transfer', 'transfer'], true);
                    $isCod = $selectedPayment === 'cod';
                @endphp
                <div class="bg-white rounded-2xl border border-stone-200/80 p-6 pb-7 shadow-sm">
                    <div class="flex items-center gap-3 pb-4 mb-5 border-b border-stone-100">
                        <div class="w-9 h-9 rounded-xl bg-orange-100/70 text-[#ea580c] flex items-center justify-center font-bold text-sm">
                            2
                        </div>
                        <div>
                            <h2 class="text-base font-bold text-[#1c1917]">Metode Pembayaran</h2>
                            <p class="text-xs text-stone-500">Pilih opsi pembayaran yang paling memudahkan Anda</p>
                        </div>
                    </div>

                    <div class="space-y-3">
                        <!-- a. QRIS Toko -->
                        <label class="relative flex items-start gap-3.5 p-4 rounded-2xl cursor-pointer transition payment-option {{ $isQris ? 'border-2 border-orange-500 bg-orange-50/40 ring-1 ring-orange-500/20' : 'border border-slate-200 bg-white hover:border-orange-300' }}">
                            <input type="radio" name="payment_method" value="qris" class="sr-only" {{ $isQris ? 'checked' : '' }} onchange="updatePaymentStyle()">
                            <span class="selection-indicator absolute top-3 right-3 w-5 h-5 rounded-full flex items-center justify-center transition {{ $isQris ? 'bg-orange-500 border border-orange-500 text-white' : 'border border-slate-300 bg-white' }}">
                                <span class="selection-check {{ $isQris ? '' : 'hidden' }}">
                                    <i data-lucide="check" class="w-3 h-3 stroke-[3]"></i>
                                </span>
                            </span>
                            <div class="flex-1 pr-7">
                                <span class="text-sm font-bold text-[#1c1917] block">QRIS (Toko MEOW)</span>
                                <p class="text-xs text-stone-500 mt-1">Scan QRIS toko dari GoPay, OVO, DANA, ShopeePay, atau m-Banking lalu unggah bukti transfer.</p>
                            </div>
                        </label>

                        <!-- b. Transfer Bank Manual -->
                        <label class="relative flex items-start gap-3.5 p-4 rounded-2xl cursor-pointer transition payment-option {{ $isBankTransfer ? 'border-2 border-orange-500 bg-orange-50/40 ring-1 ring-orange-500/20' : 'border border-slate-200 bg-white hover:border-orange-300' }}">
                            <input type="radio" name="payment_method" value="bank_transfer" class="sr-only" {{ $isBankTransfer ? 'checked' : '' }} onchange="updatePaymentStyle()">
                            <span class="selection-indicator absolute top-3 right-3 w-5 h-5 rounded-full flex items-center justify-center transition {{ $isBankTransfer ? 'bg-orange-500 border border-orange-500 text-white' : 'border border-slate-300 bg-white' }}">
                                <span class="selection-check {{ $isBankTransfer ? '' : 'hidden' }}">
                                    <i data-lucide="check" class="w-3 h-3 stroke-[3]"></i>
                                </span>
                            </span>
                            <div class="flex-1 pr-7">
                                <span class="text-sm font-bold text-[#1c1917] block">Transfer Bank Manual (BCA / Mandiri)</span>
                                <p class="text-xs text-stone-500 mt-1">Transfer ke rekening BCA atau Mandiri resmi {{ config('store.name') }} sesuai kode unik dan lampirkan struk.</p>
                            </div>
                        </label>

                        <!-- c. COD / Bayar di Tempat -->
                        <label class="relative flex items-start gap-3.5 p-4 rounded-2xl cursor-pointer transition payment-option {{ $isCod ? 'border-2 border-orange-500 bg-orange-50/40 ring-1 ring-orange-500/20' : 'border border-slate-200 bg-white hover:border-orange-300' }}">
                            <input type="radio" name="payment_method" value="cod" class="sr-only" {{ $isCod ? 'checked' : '' }} onchange="updatePaymentStyle()">
                            <span class="selection-indicator absolute top-3 right-3 w-5 h-5 rounded-full flex items-center justify-center transition {{ $isCod ? 'bg-orange-500 border border-orange-500 text-white' : 'border border-slate-300 bg-white' }}">
                                <span class="selection-check {{ $isCod ? '' : 'hidden' }}">
                                    <i data-lucide="check" class="w-3 h-3 stroke-[3]"></i>
                                </span>
                            </span>
                            <div class="flex-1 pr-7">
                                <span class="text-sm font-bold text-[#1c1917] block">Bayar di Tempat (COD / Ambil di Kasir)</span>
                                <p class="text-xs text-stone-500 mt-1">Bayar secara tunai atau debit kepada kurir saat pesanan tiba, atau bayar langsung di kasir.</p>
                            </div>
                        </label>
                    </div>

                    <!-- Kotak Informasi Alur Pembayaran Dinamis -->
                    <div id="checkout-payment-info-box" class="bg-amber-50/80 border border-amber-200 text-amber-900 text-xs rounded-xl p-3.5 mt-4 flex items-start gap-2.5 leading-relaxed">
                        <i data-lucide="info" class="w-4 h-4 text-amber-600 shrink-0 mt-0.5"></i>
                        <p id="checkout-payment-info-text">
                            @if($isBankTransfer)
                                Nomor rekening resmi BCA/Mandiri MEOW Petshop &amp; Care, rincian tagihan, serta formulir unggah struk transfer akan langsung ditampilkan pada halaman Invoice setelah pesanan dibuat.
                            @elseif($isCod)
                                Pembayaran dapat dilakukan secara tunai atau debit saat kurir tiba di alamat Anda, atau langsung di meja kasir saat mengambil pesanan di toko.
                            @else
                                Kode QRIS resmi MEOW Petshop &amp; Care beserta formulir unggah bukti pembayaran akan langsung ditampilkan pada halaman Invoice setelah Anda menekan Konfirmasi &amp; Buat Pesanan.
                            @endif
                        </p>
                    </div>
                </div>

            </div>

            <!-- Kolom Kanan: Ringkasan Belanja (4/5 Kolom) -->
            <div class="lg:col-span-5 xl:col-span-4 sticky top-28">
                <div class="bg-white rounded-2xl border border-stone-200/80 p-6 shadow-sm">
                    <h3 class="text-base font-bold text-[#1c1917] pb-3 mb-4 border-b border-stone-100 flex items-center justify-between gap-2">
                        <span>Ringkasan Belanja</span>
                        <div class="flex items-center gap-2.5">
                            <span id="checkout-item-count" class="text-xs font-semibold px-2 py-0.5 rounded-full bg-stone-100 text-stone-600">0 Produk</span>
                            <button type="button"
                                    id="checkout-edit-cart-btn"
                                    onclick="openCheckoutCartEditor()"
                                    class="text-xs font-medium text-orange-600 hover:text-orange-700 hover:underline cursor-pointer">
                                Ubah
                            </button>
                        </div>
                    </h3>

                    <!-- List Produk di Cart (di-render via JS dari localStorage) -->
                    <div id="checkout-items-list" class="max-h-64 overflow-y-auto pr-1 space-y-3 mb-5">
                        <div class="py-8 text-center text-stone-400 text-xs">
                            Memuat data keranjang...
                        </div>
                    </div>

                    <!-- Rincian Biaya -->
                    <div class="space-y-2.5 pt-4 border-t border-stone-100 text-sm">
                        <div class="flex justify-between text-stone-600">
                            <span>Subtotal Produk</span>
                            <span id="checkout-subtotal" class="font-semibold text-stone-800">Rp 0</span>
                        </div>
                        <div class="flex justify-between text-stone-600">
                            <span>Biaya Pengiriman</span>
                            <span id="checkout-shipping" class="font-semibold text-[#ea580c]">Rp {{ number_format($flatShippingFee, 0, ',', '.') }}</span>
                        </div>
                        <div class="flex justify-between text-base font-bold text-[#1c1917] pt-3 border-t border-stone-200">
                            <span>Total Pembayaran</span>
                            <span id="checkout-grand-total" class="text-xl text-[#ea580c]">Rp 0</span>
                        </div>
                    </div>

                    <!-- Tombol Submit -->
                    <button type="submit" id="submit-checkout-btn"
                            class="w-full mt-6 py-3.5 px-4 rounded-xl bg-[#ea580c] hover:bg-[#c2410c] text-white font-bold text-sm shadow-md hover:shadow-lg transition-all flex items-center justify-center gap-2 cursor-pointer disabled:opacity-50 disabled:cursor-not-allowed">
                        <span>Konfirmasi & Buat Pesanan</span>
                        <i data-lucide="check-circle" class="w-4 h-4"></i>
                    </button>

                    @php
                        $ssrCart = is_array(session('cart', [])) ? session('cart', []) : [];
                        $ssrTotalItems = collect($ssrCart)->sum(fn (mixed $item): int => is_array($item) ? (int) ($item['qty'] ?? $item['quantity'] ?? 1) : 1);
                        $ssrSubtotal = collect($ssrCart)->sum(function (mixed $item): int {
                            if (! is_array($item)) {
                                return 0;
                            }

                            $qty = (int) ($item['qty'] ?? $item['quantity'] ?? 1);
                            $price = (int) ($item['price'] ?? 0);

                            return $qty * $price;
                        });
                        $checkoutWaMessage = $ssrTotalItems > 0
                            ? 'Halo Admin ' . config('store.name') . ', saya butuh bantuan terkait pesanan di halaman Checkout (' . $ssrTotalItems . ' produk, subtotal Rp ' . number_format($ssrSubtotal, 0, ',', '.') . ').'
                            : 'Halo Admin ' . config('store.name') . ', saya butuh bantuan terkait pesanan di halaman Checkout.';
                        $checkoutWaUrl = 'https://wa.me/' . config('store.whatsapp_number') . '?text=' . rawurlencode($checkoutWaMessage);
                    @endphp
                    <div class="mt-4 pt-4 border-t border-stone-100 text-center">
                        <a id="checkout-cs-wa-link"
                           href="{{ $checkoutWaUrl }}"
                           target="_blank"
                           rel="noopener noreferrer"
                           class="inline-flex items-center gap-1.5 text-xs font-semibold text-emerald-600 hover:text-emerald-700 transition-colors">
                            <svg class="w-4 h-4 fill-current text-emerald-600 shrink-0" viewBox="0 0 24 24" aria-hidden="true">
                                <path d="M.057 24l1.687-6.163c-1.041-1.804-1.588-3.849-1.587-5.946.003-6.556 5.338-11.891 11.893-11.891 3.181.001 6.167 1.24 8.413 3.488 2.245 2.248 3.481 5.236 3.48 8.414-.003 6.557-5.338 11.892-11.893 11.892-1.99-.001-3.951-.5-5.688-1.448l-6.305 1.654zm6.597-3.807c1.676.995 3.276 1.591 5.392 1.592 5.448 0 9.886-4.434 9.889-9.885.002-5.462-4.415-9.89-9.881-9.892-5.452 0-9.887 4.434-9.889 9.884-.001 2.225.651 3.891 1.746 5.634l-.999 3.648 3.742-.981zm11.387-5.464c-.074-.124-.272-.198-.57-.347-.297-.149-1.758-.868-2.031-.967-.272-.099-.47-.149-.669.149-.198.297-.768.967-.941 1.165-.173.198-.347.223-.644.074-.297-.149-1.255-.462-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.297-.347.446-.521.151-.172.2-.296.3-.495.099-.198.05-.372-.025-.521-.075-.148-.669-1.611-.916-2.206-.242-.579-.487-.501-.669-.51l-.57-.01c-.198 0-.52.074-.792.372s-1.04 1.016-1.04 2.479 1.065 2.876 1.213 3.074c.149.198 2.095 3.2 5.076 4.487.709.306 1.263.489 1.694.626.712.226 1.36.194 1.872.118.571-.085 1.758-.719 2.006-1.413.248-.695.248-1.29.173-1.414z"/>
                            </svg>
                            <span>Bantuan CS WhatsApp</span>
                        </a>
                    </div>
                </div>
            </div>

        </form>
    </div>
</div>

<!-- Pop-up Konfirmasi Pesanan Produk -->
<div id="checkout-confirm-modal" class="hidden fixed inset-0 z-50 overflow-y-auto" role="dialog" aria-modal="true" aria-labelledby="checkout-confirm-title">
    <div data-modal-backdrop class="fixed inset-0 bg-stone-900/60 backdrop-blur-xs" onclick="closeCheckoutConfirmModal()"></div>
    <div class="relative min-h-screen flex items-center justify-center p-4">
        <div data-modal-panel class="relative z-10 w-full max-w-md bg-white rounded-3xl shadow-2xl border border-stone-200 overflow-hidden">
            <div class="p-5 sm:p-6 border-b border-stone-100 flex items-center gap-3">
                <div class="w-10 h-10 rounded-2xl bg-orange-100 text-[#ea580c] flex items-center justify-center shrink-0">
                    <i data-lucide="shopping-bag" class="w-5 h-5"></i>
                </div>
                <div class="min-w-0">
                    <h3 id="checkout-confirm-title" class="font-extrabold text-[#1c1917] text-base">Konfirmasi Pesanan Anda</h3>
                    <p class="text-xs text-stone-500">Pastikan rincian pesanan berikut sudah sesuai.</p>
                </div>
            </div>
            <div class="p-5 sm:p-6 space-y-2.5 text-xs">
                <div class="flex justify-between gap-3"><span class="text-stone-500 shrink-0">Penerima</span><span id="confirm-co-name" class="font-bold text-[#1c1917] text-right">-</span></div>
                <div class="flex justify-between gap-3"><span class="text-stone-500 shrink-0">No. WA</span><span id="confirm-co-phone" class="font-bold text-[#1c1917] text-right">-</span></div>
                <div class="flex justify-between gap-3"><span class="text-stone-500 shrink-0">Pengiriman</span><span id="confirm-co-delivery" class="font-bold text-[#1c1917] text-right">-</span></div>
                <div id="confirm-co-address-row" class="flex justify-between gap-3"><span class="text-stone-500 shrink-0">Alamat</span><span id="confirm-co-address" class="font-semibold text-stone-700 text-right max-w-[220px] break-words">-</span></div>
                <div class="flex justify-between gap-3"><span class="text-stone-500 shrink-0">Jumlah Item</span><span id="confirm-co-items" class="font-bold text-[#1c1917] text-right">-</span></div>
                <div class="flex justify-between gap-3"><span class="text-stone-500 shrink-0">Metode Bayar</span><span id="confirm-co-payment" class="font-bold text-[#ea580c] text-right">-</span></div>
                <div class="pt-2.5 mt-1 border-t border-stone-200 flex justify-between items-baseline gap-3">
                    <span class="font-bold text-stone-700">Total Pembayaran</span>
                    <span id="confirm-co-total" class="text-base font-black text-[#ea580c] whitespace-nowrap">-</span>
                </div>
            </div>
            <div class="p-4 sm:px-6 bg-stone-50 border-t border-stone-100 flex flex-col-reverse sm:flex-row gap-2.5">
                <button type="button"
                        onclick="closeCheckoutConfirmModal()"
                        class="w-full sm:w-auto flex-1 px-4 py-2.5 rounded-xl border border-stone-200 bg-white hover:bg-stone-100 text-stone-700 font-bold text-xs transition-colors cursor-pointer">
                    Periksa Lagi
                </button>
                <button type="button"
                        id="confirm-checkout-send-btn"
                        onclick="confirmAndSubmitCheckout()"
                        class="w-full sm:w-auto flex-1 px-4 py-2.5 rounded-xl bg-[#ea580c] hover:bg-[#c2410c] text-white font-bold text-xs shadow-md shadow-orange-500/20 transition-all inline-flex items-center justify-center gap-1.5 cursor-pointer disabled:opacity-60 disabled:cursor-not-allowed">
                    <span id="confirm-checkout-send-label">Ya, Buat Pesanan</span>
                    <i data-lucide="check-circle" class="w-3.5 h-3.5"></i>
                </button>
            </div>
        </div>
    </div>
</div>

<!-- Pop-up Konfirmasi Keluar Halaman Checkout -->
<div id="checkout-leave-modal" class="hidden fixed inset-0 z-50 overflow-y-auto" role="dialog" aria-modal="true" aria-labelledby="checkout-leave-title">
    <div data-modal-backdrop class="fixed inset-0 bg-stone-900/60 backdrop-blur-xs" onclick="closeCheckoutLeaveModal()"></div>
    <div class="relative min-h-screen flex items-center justify-center p-4">
        <div data-modal-panel class="relative z-10 w-full max-w-sm bg-white rounded-3xl shadow-2xl border border-stone-200 overflow-hidden">
            <div class="p-5 sm:p-6 space-y-3 text-center">
                <div class="w-12 h-12 rounded-2xl bg-amber-100 text-amber-600 flex items-center justify-center mx-auto">
                    <i data-lucide="alert-triangle" class="w-6 h-6"></i>
                </div>
                <h3 id="checkout-leave-title" class="font-extrabold text-[#1c1917] text-base">Keluar dari Halaman Checkout?</h3>
                <p class="text-xs text-stone-600 leading-relaxed">
                    Pesanan Anda belum dikirim. Jika keluar sekarang, isian formulir checkout bisa hilang (produk di keranjang tetap tersimpan).
                </p>
            </div>
            <div class="p-4 sm:px-6 bg-stone-50 border-t border-stone-100 flex flex-col-reverse sm:flex-row gap-2.5">
                <button type="button"
                        onclick="closeCheckoutLeaveModal()"
                        class="w-full sm:w-auto flex-1 px-4 py-2.5 rounded-xl bg-[#ea580c] hover:bg-[#c2410c] text-white font-bold text-xs shadow-sm transition-colors cursor-pointer">
                    Tetap di Checkout
                </button>
                <button type="button"
                        onclick="proceedLeaveCheckout()"
                        class="w-full sm:w-auto flex-1 px-4 py-2.5 rounded-xl border border-stone-200 bg-white hover:bg-stone-100 text-stone-700 font-bold text-xs transition-colors cursor-pointer">
                    Ya, Keluar
                </button>
            </div>
        </div>
    </div>
</div>

@push('scripts')
<script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>
<script>
    function formatRupiah(amount) {
        return 'Rp ' + Number(amount).toLocaleString('id-ID');
    }

    const FLAT_SHIPPING_FEE = @json($flatShippingFee);
    let shippingCost = FLAT_SHIPPING_FEE;
    const CHECKOUT_WA_NUMBER = @json(config('store.whatsapp_number'));
    const CHECKOUT_STORE_NAME = @json(config('store.name'));
    const HAS_SSR_CHECKOUT_CART = @json(($ssrTotalItems ?? 0) > 0);
    const CHECKOUT_PURWOKERTO_CENTER = [-7.4243, 109.2391];
    let shippingMap = null;
    let shippingMarker = null;
    const CHECKOUT_ACTIVE_CARD_CLASSES = ['border-2', 'border-orange-500', 'bg-orange-50/40', 'ring-1', 'ring-orange-500/20'];
    const CHECKOUT_DEFAULT_CARD_CLASSES = ['border', 'border-slate-200', 'bg-white', 'hover:border-orange-300'];

    function openCheckoutCartEditor() {
        if (window.MeowShop && typeof window.MeowShop.openCart === 'function') {
            window.MeowShop.openCart();
            return;
        }
        const headerCartBtn = document.getElementById('header-cart-btn');
        if (headerCartBtn) {
            headerCartBtn.click();
            return;
        }
        window.location.href = "{{ route('catalog') }}";
    }

    function showShippingMapFeedback(message, type = 'info') {
        const el = document.getElementById('shipping-map-feedback');
        if (!el) return;

        if (!message) {
            el.textContent = '';
            el.className = 'hidden text-[11px] font-medium rounded-xl px-3 py-2';
            return;
        }

        const palette = {
            info: 'bg-orange-50 text-amber-900 border border-orange-200',
            success: 'bg-emerald-50 text-emerald-800 border border-emerald-200',
            error: 'bg-rose-50 text-rose-700 border border-rose-200'
        };

        el.textContent = message;
        el.className = `text-[11px] font-medium rounded-xl px-3 py-2 ${palette[type] || palette.info}`;
    }

    async function reverseGeocodeShippingAddress(lat, lng) {
        const addressInput = document.getElementById('shipping_address');
        if (!addressInput) return;

        showShippingMapFeedback('Mengambil alamat lengkap dari titik peta...', 'info');

        try {
            const url = `https://nominatim.openstreetmap.org/reverse?format=jsonv2&lat=${encodeURIComponent(lat)}&lon=${encodeURIComponent(lng)}&accept-language=id`;
            const response = await fetch(url, {
                headers: {
                    'Accept': 'application/json'
                }
            });

            if (!response.ok) {
                throw new Error(`HTTP ${response.status}`);
            }

            const data = await response.json();
            if (data && data.display_name) {
                addressInput.value = data.display_name;
                showShippingMapFeedback('Alamat lengkap berhasil diisi otomatis dari peta. Silakan tambahkan detail nomor rumah jika perlu.', 'success');
            } else {
                showShippingMapFeedback('Alamat tidak terdeteksi otomatis. Silakan lengkapi alamat pengiriman secara manual.', 'info');
            }
        } catch (err) {
            console.error('Nominatim reverse geocode error:', err);
            showShippingMapFeedback('Gagal mengambil alamat otomatis dari peta. Silakan ketik alamat pengiriman secara manual.', 'error');
        }
    }

    function setShippingCoordinates(lat, lng, options = {}) {
        const numericLat = Number(lat);
        const numericLng = Number(lng);
        if (Number.isNaN(numericLat) || Number.isNaN(numericLng)) return;

        const latFixed = numericLat.toFixed(6);
        const lngFixed = numericLng.toFixed(6);
        const mapsUrl = `https://www.google.com/maps?q=${latFixed},${lngFixed}`;

        if (shippingMarker) {
            shippingMarker.setLatLng([numericLat, numericLng]);
        }
        if (shippingMap && options.zoom) {
            shippingMap.setView([numericLat, numericLng], options.zoom);
        } else if (shippingMap && options.pan) {
            shippingMap.panTo([numericLat, numericLng]);
        }

        const mapsInput = document.getElementById('shipping_maps_link');
        if (mapsInput) {
            mapsInput.value = mapsUrl;
        }

        if (options.reverseGeocode !== false) {
            reverseGeocodeShippingAddress(latFixed, lngFixed);
        }
    }

    function initShippingMap() {
        const mapContainer = document.getElementById('shipping-map');
        if (!mapContainer) return;

        if (typeof L === 'undefined') {
            showShippingMapFeedback('Peta interaktif belum dapat dimuat (periksa koneksi internet Anda). Anda tetap dapat mengisi alamat lengkap secara manual.', 'error');
            return;
        }

        if (shippingMap) {
            setTimeout(() => shippingMap.invalidateSize(), 150);
            return;
        }

        const existingLink = document.getElementById('shipping_maps_link')?.value || '';
        const coordMatch = existingLink.match(/q=([-+]?\d+(?:\.\d+)?),([-+]?\d+(?:\.\d+)?)/);
        const initialLatLng = coordMatch ? [Number(coordMatch[1]), Number(coordMatch[2])] : CHECKOUT_PURWOKERTO_CENTER;
        const initialZoom = coordMatch ? 16 : 14;

        shippingMap = L.map(mapContainer, {
            center: initialLatLng,
            zoom: initialZoom
        });

        L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
            maxZoom: 19,
            attribution: '&copy; OpenStreetMap contributors'
        }).addTo(shippingMap);

        shippingMarker = L.marker(initialLatLng, { draggable: true }).addTo(shippingMap);

        if (coordMatch) {
            setShippingCoordinates(coordMatch[1], coordMatch[2], { reverseGeocode: false });
        }

        shippingMarker.on('dragend', function (event) {
            const pos = event.target.getLatLng();
            setShippingCoordinates(pos.lat, pos.lng);
        });

        shippingMap.on('click', function (event) {
            setShippingCoordinates(event.latlng.lat, event.latlng.lng, { pan: true });
        });

        setTimeout(() => {
            if (shippingMap) {
                shippingMap.invalidateSize();
            }
        }, 150);
    }

    function useCurrentShippingLocation() {
        const gpsBtn = document.getElementById('shipping-gps-btn');
        const gpsLabel = document.getElementById('shipping-gps-btn-label');

        if (!navigator.geolocation) {
            showShippingMapFeedback('Browser atau perangkat Anda tidak mendukung akses lokasi GPS. Silakan tandai titik langsung pada peta.', 'error');
            return;
        }

        initShippingMap();
        if (gpsBtn) gpsBtn.disabled = true;
        if (gpsLabel) gpsLabel.textContent = 'Mengambil Lokasi...';
        showShippingMapFeedback('Sedang mendeteksi koordinat lokasi Anda saat ini...', 'info');

        navigator.geolocation.getCurrentPosition(
            function (position) {
                if (gpsBtn) gpsBtn.disabled = false;
                if (gpsLabel) gpsLabel.textContent = 'Gunakan Lokasi Saya (GPS)';
                setShippingCoordinates(position.coords.latitude, position.coords.longitude, { zoom: 16 });
            },
            function (error) {
                if (gpsBtn) gpsBtn.disabled = false;
                if (gpsLabel) gpsLabel.textContent = 'Gunakan Lokasi Saya (GPS)';

                let message = 'Gagal mengambil lokasi GPS. Silakan tandai titik langsung pada peta.';
                if (error && error.code === error.PERMISSION_DENIED) {
                    message = 'Izin akses lokasi ditolak oleh browser. Aktifkan izin lokasi atau tandai titik langsung pada peta.';
                } else if (error && error.code === error.POSITION_UNAVAILABLE) {
                    message = 'Informasi lokasi tidak tersedia saat ini. Silakan geser pin langsung pada peta.';
                } else if (error && error.code === error.TIMEOUT) {
                    message = 'Permintaan lokasi GPS melebihi batas waktu. Coba lagi atau klik titik pada peta.';
                }
                showShippingMapFeedback(message, 'error');
            },
            {
                enableHighAccuracy: true,
                timeout: 10000,
                maximumAge: 60000
            }
        );
    }

    function syncCheckoutOptionGroup(selector) {
        document.querySelectorAll(selector).forEach(el => {
            const input = el.querySelector('input[type="radio"]');
            const isSelected = !!(input && input.checked);

            if (isSelected) {
                el.classList.remove(...CHECKOUT_DEFAULT_CARD_CLASSES);
                el.classList.add(...CHECKOUT_ACTIVE_CARD_CLASSES);
            } else {
                el.classList.remove(...CHECKOUT_ACTIVE_CARD_CLASSES);
                el.classList.add(...CHECKOUT_DEFAULT_CARD_CLASSES);
            }

            const indicator = el.querySelector('.selection-indicator');
            const checkIcon = el.querySelector('.selection-check');
            if (indicator) {
                if (isSelected) {
                    indicator.classList.remove('border-slate-300', 'bg-white');
                    indicator.classList.add('bg-orange-500', 'border', 'border-orange-500', 'text-white');
                } else {
                    indicator.classList.remove('bg-orange-500', 'border-orange-500', 'text-white');
                    indicator.classList.add('border', 'border-slate-300', 'bg-white');
                }
            }
            if (checkIcon) {
                checkIcon.classList.toggle('hidden', !isSelected);
            }
        });
    }

    function toggleDeliveryMethod(method) {
        const addressContainer = document.getElementById('shipping-address-container');
        const pickupCard = document.getElementById('store-pickup-info-card');
        const coverageNote = document.getElementById('delivery-coverage-note');
        const shippingInput = document.getElementById('shipping_address');
        const shippingNotesLabel = document.getElementById('shipping_notes_label');
        const shippingNotesInput = document.getElementById('shipping_notes');
        const shippingLabel = document.getElementById('checkout-shipping');

        syncCheckoutOptionGroup('.delivery-option');

        if (method === 'pickup') {
            shippingCost = 0;
            if (addressContainer) {
                addressContainer.classList.add('hidden');
            }
            if (pickupCard) {
                pickupCard.classList.remove('hidden');
            }
            if (coverageNote) {
                coverageNote.classList.add('hidden');
            }
            if (shippingInput) {
                shippingInput.removeAttribute('required');
            }
            if (shippingNotesLabel) {
                shippingNotesLabel.textContent = 'Catatan Pesanan / Estimasi Jam Ambil (Opsional)';
            }
            if (shippingNotesInput) {
                shippingNotesInput.placeholder = 'Contoh: Rencana diambil hari ini sekitar jam 16.00 WIB';
            }
            if (shippingLabel) {
                shippingLabel.textContent = 'Gratis (Rp 0)';
                shippingLabel.classList.remove('text-[#ea580c]');
                shippingLabel.classList.add('text-emerald-600');
            }
        } else {
            shippingCost = FLAT_SHIPPING_FEE;
            if (addressContainer) {
                addressContainer.classList.remove('hidden');
            }
            if (pickupCard) {
                pickupCard.classList.add('hidden');
            }
            if (coverageNote) {
                coverageNote.classList.remove('hidden');
            }
            if (shippingInput) {
                shippingInput.setAttribute('required', 'required');
            }
            if (shippingNotesLabel) {
                shippingNotesLabel.textContent = 'Catatan Tambahan untuk Kurir (Opsional)';
            }
            if (shippingNotesInput) {
                shippingNotesInput.placeholder = 'Contoh: Tolong titipkan satpam atau dekat gerbang hitam';
            }
            if (shippingLabel) {
                shippingLabel.textContent = formatRupiah(shippingCost);
                shippingLabel.classList.remove('text-emerald-600');
                shippingLabel.classList.add('text-[#ea580c]');
            }
            initShippingMap();
            setTimeout(() => {
                if (shippingMap) {
                    shippingMap.invalidateSize();
                }
            }, 150);
        }

        recalculateTotals();
    }

    const CHECKOUT_PAYMENT_INFO_MESSAGES = {
        qris: 'Kode QRIS resmi MEOW Petshop & Care beserta formulir unggah bukti pembayaran akan langsung ditampilkan pada halaman Invoice setelah Anda menekan Konfirmasi & Buat Pesanan.',
        bank_transfer: 'Nomor rekening resmi BCA/Mandiri MEOW Petshop & Care, rincian tagihan, serta formulir unggah struk transfer akan langsung ditampilkan pada halaman Invoice setelah pesanan dibuat.',
        cod: 'Pembayaran dapat dilakukan secara tunai atau debit saat kurir tiba di alamat Anda, atau langsung di meja kasir saat mengambil pesanan di toko.'
    };

    function updatePaymentStyle() {
        syncCheckoutOptionGroup('.payment-option');

        const selectedMethod = document.querySelector('input[name="payment_method"]:checked')?.value || 'qris';
        const infoTextEl = document.getElementById('checkout-payment-info-text');
        if (infoTextEl) {
            infoTextEl.textContent = CHECKOUT_PAYMENT_INFO_MESSAGES[selectedMethod] || CHECKOUT_PAYMENT_INFO_MESSAGES.qris;
        }
    }

    const MEOW_CART_KEY = 'meow_petshop_cart';

    function getAllCheckoutCart() {
        if (window.MeowShop && typeof window.MeowShop.getCart === 'function') {
            return window.MeowShop.getCart();
        }
        try {
            const stored = localStorage.getItem(MEOW_CART_KEY) || localStorage.getItem('meow_cart');
            return stored ? JSON.parse(stored) : [];
        } catch (e) {
            return [];
        }
    }

    function getCheckoutCart() {
        const allItems = getAllCheckoutCart();
        return Array.isArray(allItems)
            ? allItems.filter(item => item && item.selected !== false)
            : [];
    }

    let cartData = [];

    function renderCheckoutItems() {
        const listContainer = document.getElementById('checkout-items-list');
        const countBadge = document.getElementById('checkout-item-count');
        const hiddenInput = document.getElementById('form-items-input');
        const submitBtn = document.getElementById('submit-checkout-btn');

        const allCartItems = getAllCheckoutCart();
        cartData = getCheckoutCart();

        if (!Array.isArray(cartData) || cartData.length === 0) {
            const hasUnselectedItems = Array.isArray(allCartItems) && allCartItems.length > 0;
            if (listContainer) {
                listContainer.innerHTML = hasUnselectedItems
                    ? `
                        <div class="py-8 text-center">
                            <div class="w-12 h-12 mx-auto rounded-full bg-orange-50 flex items-center justify-center text-[#ea580c] mb-2">
                                <i data-lucide="check-square" class="w-6 h-6"></i>
                            </div>
                            <p class="text-sm font-bold text-stone-700">Belum Ada Produk Dipilih</p>
                            <p class="text-xs text-stone-500 mt-0.5">Centang produk yang ingin di-checkout di ikon keranjang.</p>
                            <button type="button" onclick="if (window.MeowShop && window.MeowShop.openCart) window.MeowShop.openCart();" class="inline-block mt-3 px-4 py-2 rounded-xl bg-orange-100 text-[#ea580c] font-bold text-xs hover:bg-orange-200 transition-colors cursor-pointer">
                                Pilih Produk di Keranjang
                            </button>
                        </div>
                    `
                    : `
                        <div class="py-8 text-center">
                            <div class="w-12 h-12 mx-auto rounded-full bg-stone-100 flex items-center justify-center text-stone-400 mb-2">
                                <i data-lucide="shopping-bag" class="w-6 h-6"></i>
                            </div>
                            <p class="text-sm font-bold text-stone-700">Keranjang Belanja Kosong</p>
                            <p class="text-xs text-stone-500 mt-0.5">Pilih produk favorit Anda di katalog terlebih dahulu.</p>
                            <a href="{{ route('catalog') }}" class="inline-block mt-3 px-4 py-2 rounded-xl bg-orange-100 text-[#ea580c] font-bold text-xs hover:bg-orange-200 transition-colors">
                                Buka Katalog Produk
                            </a>
                        </div>
                    `;
            }
            if (countBadge) countBadge.textContent = '0 Produk';
            if (hiddenInput) hiddenInput.value = '';
            if (submitBtn) submitBtn.disabled = true;
            recalculateTotals();
            if (window.lucide) {
                window.lucide.createIcons();
            }
            return;
        }

        if (submitBtn) {
            submitBtn.disabled = false;
        }

        const totalItemsCount = cartData.reduce((sum, item) => sum + parseInt(item.qty || item.quantity || 1, 10), 0);
        if (countBadge) {
            countBadge.textContent = `${totalItemsCount} Produk`;
        }

        let html = '';
        const itemsForBackend = [];

        cartData.forEach(item => {
            const qty = parseInt(item.qty || item.quantity || 1, 10);
            const price = parseFloat(item.price || 0);
            const subtotal = price * qty;

            itemsForBackend.push({
                id: item.id,
                quantity: qty
            });

            html += `
                <div class="flex items-center gap-3 py-2 border-b border-stone-100 last:border-0">
                    <img src="${item.image || '{{ asset('images/rc-babycat.jpg') }}'}" 
                         alt="${item.name}" 
                         class="w-12 h-12 object-cover rounded-xl border border-stone-200 flex-shrink-0 bg-stone-50"
                         onerror="this.src='{{ asset('images/rc-babycat.jpg') }}'">
                    <div class="flex-1 min-w-0">
                        <h4 class="text-xs font-bold text-[#1c1917] truncate">${item.name}</h4>
                        <p class="text-xs text-stone-500">${qty} × ${formatRupiah(price)}</p>
                    </div>
                    <div class="text-right flex-shrink-0 font-bold text-xs text-stone-800">
                        ${formatRupiah(subtotal)}
                    </div>
                </div>
            `;
        });

        if (listContainer) listContainer.innerHTML = html;

        // Siapkan input hidden yang valid formatnya
        if (hiddenInput) {
            hiddenInput.value = JSON.stringify(itemsForBackend);
        }

        recalculateTotals();

        if (window.lucide) {
            window.lucide.createIcons();
        }
    }

    function updateCheckoutWhatsAppLink(totalItemsCount, subtotal) {
        if (totalItemsCount === 0 && HAS_SSR_CHECKOUT_CART && !window.__meowCartMutated) {
            return;
        }
        const waLink = document.getElementById('checkout-cs-wa-link');
        if (!waLink) return;

        const message = totalItemsCount > 0
            ? `Halo Admin ${CHECKOUT_STORE_NAME}, saya butuh bantuan terkait pesanan di halaman Checkout (${totalItemsCount} produk, subtotal ${formatRupiah(subtotal)}).`
            : `Halo Admin ${CHECKOUT_STORE_NAME}, saya butuh bantuan terkait pesanan di halaman Checkout.`;

        waLink.href = `https://wa.me/${CHECKOUT_WA_NUMBER}?text=${encodeURIComponent(message)}`;
    }

    function recalculateTotals() {
        let subtotal = 0;
        let totalItemsCount = 0;
        if (Array.isArray(cartData)) {
            cartData.forEach(item => {
                const qty = parseInt(item.qty || item.quantity || 1, 10);
                const price = parseFloat(item.price || 0);
                totalItemsCount += qty;
                subtotal += price * qty;
            });
        }

        const subtotalEl = document.getElementById('checkout-subtotal');
        const grandTotalEl = document.getElementById('checkout-grand-total');

        if (subtotalEl) subtotalEl.textContent = formatRupiah(subtotal);
        if (grandTotalEl) grandTotalEl.textContent = formatRupiah(subtotal > 0 ? subtotal + shippingCost : 0);
        updateCheckoutWhatsAppLink(totalItemsCount, subtotal);
    }

    let isCheckoutDirty = false;
    let isCheckoutConfirmed = false;
    let isLeavingCheckoutAllowed = false;
    let pendingCheckoutExitUrl = null;

    function shouldWarnBeforeLeavingCheckout() {
        return !isLeavingCheckoutAllowed && (isCheckoutDirty || (Array.isArray(cartData) && cartData.length > 0));
    }

    function openCheckoutConfirmModal() {
        const modal = document.getElementById('checkout-confirm-modal');
        if (!modal) return;

        const name = document.getElementById('customer_name')?.value.trim() || '-';
        const phone = document.getElementById('customer_phone')?.value.trim() || '-';
        const deliveryMethod = document.querySelector('input[name="delivery_method"]:checked')?.value || 'delivery';
        const isPickup = deliveryMethod === 'pickup';
        const address = document.getElementById('shipping_address')?.value.trim() || '-';
        const paymentMethod = document.querySelector('input[name="payment_method"]:checked')?.value || 'qris';
        const paymentLabelMap = {
            qris: 'QRIS (Toko MEOW)',
            bank_transfer: 'Transfer Bank Manual',
            transfer: 'Transfer Bank Manual',
            cod: isPickup ? 'Bayar di Kasir' : 'COD (Bayar di Tempat)'
        };

        document.getElementById('confirm-co-name').textContent = name;
        document.getElementById('confirm-co-phone').textContent = phone;
        document.getElementById('confirm-co-delivery').textContent = isPickup ? 'Ambil di Toko (Gratis)' : 'Kurir Antar Toko';
        document.getElementById('confirm-co-address-row').classList.toggle('hidden', isPickup);
        document.getElementById('confirm-co-address').textContent = address;
        document.getElementById('confirm-co-items').textContent = document.getElementById('checkout-item-count')?.textContent || '0 Produk';
        document.getElementById('confirm-co-payment').textContent = paymentLabelMap[paymentMethod] || paymentMethod;
        document.getElementById('confirm-co-total').textContent = document.getElementById('checkout-grand-total')?.textContent || 'Rp 0';

        if (window.MeowUI) {
            window.MeowUI.openModal(modal);
        } else {
            modal.classList.remove('hidden');
            document.body.style.overflow = 'hidden';
        }
        if (window.createLucideIcons) window.createLucideIcons();
    }

    function closeCheckoutConfirmModal() {
        const modal = document.getElementById('checkout-confirm-modal');
        if (window.MeowUI) {
            window.MeowUI.closeModal(modal);
            return;
        }
        if (modal) modal.classList.add('hidden');
        document.body.style.overflow = '';
    }

    function populateDynamicOrderItems(form) {
        const hiddenInput = document.getElementById('form-items-input');
        form.querySelectorAll('input[data-dynamic-item]').forEach(el => el.remove());

        const itemsParsed = JSON.parse(hiddenInput.value);
        itemsParsed.forEach((item, index) => {
            const idInput = document.createElement('input');
            idInput.type = 'hidden';
            idInput.name = `items[${index}][id]`;
            idInput.value = item.id;
            idInput.setAttribute('data-dynamic-item', 'true');
            form.appendChild(idInput);

            const qtyInput = document.createElement('input');
            qtyInput.type = 'hidden';
            qtyInput.name = `items[${index}][quantity]`;
            qtyInput.value = item.quantity;
            qtyInput.setAttribute('data-dynamic-item', 'true');
            form.appendChild(qtyInput);
        });
    }

    function confirmAndSubmitCheckout() {
        const form = document.getElementById('checkout-form');
        if (!form) return;

        const btn = document.getElementById('confirm-checkout-send-btn');
        const label = document.getElementById('confirm-checkout-send-label');
        if (btn) btn.disabled = true;
        if (label) label.textContent = 'Memproses...';

        isCheckoutConfirmed = true;
        isLeavingCheckoutAllowed = true;
        populateDynamicOrderItems(form);
        form.submit();
    }

    function openCheckoutLeaveModal(url) {
        pendingCheckoutExitUrl = url;
        const modal = document.getElementById('checkout-leave-modal');
        if (!modal) return;
        if (window.MeowUI) {
            window.MeowUI.openModal(modal);
        } else {
            modal.classList.remove('hidden');
            document.body.style.overflow = 'hidden';
        }
        if (window.createLucideIcons) window.createLucideIcons();
    }

    function closeCheckoutLeaveModal() {
        pendingCheckoutExitUrl = null;
        const modal = document.getElementById('checkout-leave-modal');
        if (window.MeowUI) {
            window.MeowUI.closeModal(modal);
            return;
        }
        if (modal) modal.classList.add('hidden');
        document.body.style.overflow = '';
    }

    function proceedLeaveCheckout() {
        isLeavingCheckoutAllowed = true;
        const targetUrl = pendingCheckoutExitUrl;
        closeCheckoutLeaveModal();
        if (targetUrl) {
            window.location.href = targetUrl;
        }
    }

    document.addEventListener('DOMContentLoaded', function () {
        const selectedDeliveryInput = document.querySelector('input[name="delivery_method"]:checked');
        toggleDeliveryMethod(selectedDeliveryInput ? selectedDeliveryInput.value : 'delivery');
        updatePaymentStyle();
        renderCheckoutItems();

        // Listen for cart changes dispatched from drawer or other tabs
        window.addEventListener('meow:cart-updated', function () {
            renderCheckoutItems();
        });

        window.addEventListener('storage', function (e) {
            if (e.key === MEOW_CART_KEY || e.key === 'meow_cart') {
                renderCheckoutItems();
            }
        });

        const form = document.getElementById('checkout-form');
        if (form) {
            form.addEventListener('input', function () {
                isCheckoutDirty = true;
            });
            form.addEventListener('change', function () {
                isCheckoutDirty = true;
            });

            form.addEventListener('submit', function (e) {
                const hiddenInput = document.getElementById('form-items-input');
                if (!hiddenInput || !hiddenInput.value || hiddenInput.value === '[]') {
                    e.preventDefault();
                    alert('Keranjang belanja Anda kosong. Silakan tambahkan produk terlebih dahulu.');
                    return false;
                }

                if (!isCheckoutConfirmed) {
                    e.preventDefault();
                    openCheckoutConfirmModal();
                    return false;
                }

                isLeavingCheckoutAllowed = true;
                populateDynamicOrderItems(form);
            });
        }

        window.addEventListener('beforeunload', function (e) {
            if (shouldWarnBeforeLeavingCheckout()) {
                e.preventDefault();
                e.returnValue = '';
            }
        });

        document.addEventListener('click', function (e) {
            if (!shouldWarnBeforeLeavingCheckout()) return;
            const link = e.target.closest('a[href]');
            if (!link) return;
            if (link.closest('#checkout-confirm-modal, #checkout-leave-modal, #cart-modal, #wishlist-modal')) return;
            if (link.id === 'checkout-cs-wa-link' || link.getAttribute('target') === '_blank' || link.hasAttribute('download')) return;

            const rawHref = (link.getAttribute('href') || '').trim();
            if (!rawHref || rawHref.startsWith('#') || rawHref.startsWith('javascript:') || rawHref.startsWith('mailto:') || rawHref.startsWith('tel:')) {
                return;
            }

            e.preventDefault();
            openCheckoutLeaveModal(link.href);
        });

        document.addEventListener('keydown', function (e) {
            if (e.key === 'Escape') {
                closeCheckoutConfirmModal();
                closeCheckoutLeaveModal();
            }
        });
    });
</script>
@endpush
@endsection
