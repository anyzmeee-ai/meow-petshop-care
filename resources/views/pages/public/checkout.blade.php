@extends('layouts.public')

@section('title', 'Checkout Pesanan - MEOW Pet Shop n Care')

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
                                   value="{{ old('customer_name', $user->name) }}"
                                   class="w-full px-3.5 py-2.5 rounded-xl border border-stone-300 text-sm focus:outline-none focus:ring-2 focus:ring-[#ea580c] focus:border-transparent transition-all">
                        </div>

                        <div>
                            <label for="customer_phone" class="block text-xs font-bold text-stone-700 mb-1.5">No. WhatsApp / Telepon <span class="text-rose-500">*</span></label>
                            <input type="text" id="customer_phone" name="customer_phone" required
                                   value="{{ old('customer_phone', $user->phone ?? '') }}"
                                   placeholder="Contoh: 081234567890"
                                   class="w-full px-3.5 py-2.5 rounded-xl border border-stone-300 text-sm focus:outline-none focus:ring-2 focus:ring-[#ea580c] focus:border-transparent transition-all">
                        </div>
                    </div>

                    <!-- Metode Pengiriman -->
                    <div class="mb-5">
                        <label class="block text-xs font-bold text-stone-700 mb-2">Metode Pengiriman <span class="text-rose-500">*</span></label>
                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                            <label class="relative flex items-center gap-3 p-3.5 rounded-xl border-2 cursor-pointer transition-all delivery-option border-[#ea580c] bg-orange-50/40">
                                <input type="radio" name="delivery_method" value="delivery" class="text-[#ea580c] focus:ring-[#ea580c]" {{ old('delivery_method', 'delivery') === 'delivery' ? 'checked' : '' }} onchange="toggleDeliveryMethod(this.value)">
                                <div class="flex-1">
                                    <div class="flex items-center justify-between">
                                        <span class="text-sm font-bold text-[#1c1917]">Kurir Antar Toko</span>
                                        <span class="text-xs font-bold text-[#ea580c]">+Rp 15.000</span>
                                    </div>
                                    <p class="text-xs text-stone-500 mt-0.5">Dikirim langsung kurir MEOW Pet Shop</p>
                                </div>
                            </label>

                            <label class="relative flex items-center gap-3 p-3.5 rounded-xl border-2 cursor-pointer transition-all delivery-option border-stone-200 hover:border-stone-300 bg-white">
                                <input type="radio" name="delivery_method" value="pickup" class="text-[#ea580c] focus:ring-[#ea580c]" {{ old('delivery_method') === 'pickup' ? 'checked' : '' }} onchange="toggleDeliveryMethod(this.value)">
                                <div class="flex-1">
                                    <div class="flex items-center justify-between">
                                        <span class="text-sm font-bold text-[#1c1917]">Ambil di Toko</span>
                                        <span class="text-xs font-bold text-emerald-600">Gratis (Rp 0)</span>
                                    </div>
                                    <p class="text-xs text-stone-500 mt-0.5">Ambil langsung di toko MEOW Purwokerto</p>
                                </div>
                            </label>
                        </div>
                    </div>

                    <!-- Alamat Pengiriman (Hanya aktif jika Delivery) -->
                    <div id="shipping-address-container" class="space-y-4">
                        <div>
                            <label for="shipping_address" class="block text-xs font-bold text-stone-700 mb-1.5">Alamat Lengkap Pengiriman <span class="text-rose-500">*</span></label>
                            <textarea id="shipping_address" name="shipping_address" rows="3"
                                      placeholder="Nama jalan, nomor rumah, RT/RW, kelurahan, kecamatan..."
                                      class="w-full px-3.5 py-2.5 rounded-xl border border-stone-300 text-sm focus:outline-none focus:ring-2 focus:ring-[#ea580c] focus:border-transparent transition-all">{{ old('shipping_address') }}</textarea>
                        </div>

                        <div>
                            <label for="shipping_notes" class="block text-xs font-bold text-stone-700 mb-1.5">Catatan Tambahan untuk Kurir (Opsional)</label>
                            <input type="text" id="shipping_notes" name="shipping_notes"
                                   value="{{ old('shipping_notes') }}"
                                   placeholder="Contoh: Tolong titipkan satpam atau dekat gerbang hitam"
                                   class="w-full px-3.5 py-2.5 rounded-xl border border-stone-300 text-sm focus:outline-none focus:ring-2 focus:ring-[#ea580c] focus:border-transparent transition-all">
                        </div>
                    </div>
                </div>

                <!-- 2. Metode Pembayaran -->
                <div class="bg-white rounded-2xl border border-stone-200/80 p-6 shadow-sm">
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
                        <label class="flex items-start gap-3.5 p-4 rounded-xl border-2 cursor-pointer transition-all payment-option {{ old('payment_method', 'qris') === 'qris' ? 'border-[#ea580c] bg-orange-50/40' : 'border-stone-200 hover:border-stone-300 bg-white' }}">
                            <input type="radio" name="payment_method" value="qris" class="mt-1 text-[#ea580c] focus:ring-[#ea580c]" {{ old('payment_method', 'qris') === 'qris' ? 'checked' : '' }} onchange="updatePaymentStyle()">
                            <div class="flex-1">
                                <div class="flex items-center justify-between">
                                    <span class="text-sm font-bold text-[#1c1917]">QRIS (Toko MEOW)</span>
                                    <span class="text-xs px-2.5 py-0.5 rounded-full font-semibold bg-emerald-100 text-emerald-800">Scan Instan</span>
                                </div>
                                <p class="text-xs text-stone-500 mt-1">Scan QRIS toko dari GoPay, OVO, DANA, ShopeePay, atau m-Banking lalu unggah bukti transfer.</p>
                            </div>
                        </label>

                        <!-- b. Transfer Bank Manual -->
                        <label class="flex items-start gap-3.5 p-4 rounded-xl border-2 cursor-pointer transition-all payment-option {{ old('payment_method') === 'bank_transfer' || old('payment_method') === 'transfer' ? 'border-[#ea580c] bg-orange-50/40' : 'border-stone-200 hover:border-stone-300 bg-white' }}">
                            <input type="radio" name="payment_method" value="bank_transfer" class="mt-1 text-[#ea580c] focus:ring-[#ea580c]" {{ old('payment_method') === 'bank_transfer' || old('payment_method') === 'transfer' ? 'checked' : '' }} onchange="updatePaymentStyle()">
                            <div class="flex-1">
                                <div class="flex items-center justify-between">
                                    <span class="text-sm font-bold text-[#1c1917]">Transfer Bank Manual (BCA / Mandiri)</span>
                                    <span class="text-xs px-2.5 py-0.5 rounded-full font-semibold bg-blue-100 text-blue-800">Verifikasi Manual</span>
                                </div>
                                <p class="text-xs text-stone-500 mt-1">Transfer ke rekening BCA atau Mandiri resmi MEOW Pet Shop sesuai kode unik dan lampirkan struk.</p>
                            </div>
                        </label>

                        <!-- c. COD / Bayar di Tempat -->
                        <label class="flex items-start gap-3.5 p-4 rounded-xl border-2 cursor-pointer transition-all payment-option {{ old('payment_method') === 'cod' ? 'border-[#ea580c] bg-orange-50/40' : 'border-stone-200 hover:border-stone-300 bg-white' }}">
                            <input type="radio" name="payment_method" value="cod" class="mt-1 text-[#ea580c] focus:ring-[#ea580c]" {{ old('payment_method') === 'cod' ? 'checked' : '' }} onchange="updatePaymentStyle()">
                            <div class="flex-1">
                                <div class="flex items-center justify-between">
                                    <span class="text-sm font-bold text-[#1c1917]">Bayar di Tempat (COD / Ambil di Kasir)</span>
                                    <span class="text-xs px-2.5 py-0.5 rounded-full font-semibold bg-stone-100 text-stone-800">Tunai / EDC</span>
                                </div>
                                <p class="text-xs text-stone-500 mt-1">Bayar secara tunai atau debit kepada kurir saat pesanan tiba, atau bayar langsung di kasir.</p>
                            </div>
                        </label>
                    </div>
                </div>

            </div>

            <!-- Kolom Kanan: Ringkasan Belanja (4/5 Kolom) -->
            <div class="lg:col-span-5 xl:col-span-4 sticky top-28">
                <div class="bg-white rounded-2xl border border-stone-200/80 p-6 shadow-sm">
                    <h3 class="text-base font-bold text-[#1c1917] pb-3 mb-4 border-b border-stone-100 flex items-center justify-between">
                        <span>Ringkasan Belanja</span>
                        <span id="checkout-item-count" class="text-xs font-semibold px-2 py-0.5 rounded-full bg-stone-100 text-stone-600">0 Produk</span>
                    </h3>

                    <!-- List Produk di Cart (di-render via JS dari localStorage) -->
                    <div id="checkout-items-list" class="space-y-3 max-h-72 overflow-y-auto pr-1 mb-5">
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
                            <span id="checkout-shipping" class="font-semibold text-[#ea580c]">Rp 15.000</span>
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

                    <div class="mt-4 pt-4 border-t border-stone-100 text-center">
                        <a href="https://wa.me/628112688848?text=Halo%20Admin%20MEOW,%20saya%20ingin%20bertanya%20seputar%20checkout%20produk"
                           target="_blank"
                           class="inline-flex items-center gap-1.5 text-xs font-semibold text-emerald-600 hover:text-emerald-700 transition-colors">
                            <i data-lucide="message-circle" class="w-3.5 h-3.5"></i>
                            <span>Bantuan CS WhatsApp</span>
                        </a>
                    </div>
                </div>
            </div>

        </form>
    </div>
</div>

<script>
    function formatRupiah(amount) {
        return 'Rp ' + Number(amount).toLocaleString('id-ID');
    }

    let shippingCost = 15000;

    function toggleDeliveryMethod(method) {
        const addressContainer = document.getElementById('shipping-address-container');
        const shippingInput = document.getElementById('shipping_address');
        const shippingLabel = document.getElementById('checkout-shipping');

        // Update styling radio containers
        document.querySelectorAll('.delivery-option').forEach(el => {
            const input = el.querySelector('input');
            if (input.checked) {
                el.classList.add('border-[#ea580c]', 'bg-orange-50/40');
                el.classList.remove('border-stone-200', 'bg-white');
            } else {
                el.classList.remove('border-[#ea580c]', 'bg-orange-50/40');
                el.classList.add('border-stone-200', 'bg-white');
            }
        });

        if (method === 'pickup') {
            shippingCost = 0;
            if (addressContainer) addressContainer.style.display = 'none';
            if (shippingInput) shippingInput.removeAttribute('required');
            if (shippingLabel) {
                shippingLabel.textContent = 'Gratis (Rp 0)';
                shippingLabel.classList.remove('text-[#ea580c]');
                shippingLabel.classList.add('text-emerald-600');
            }
        } else {
            shippingCost = 15000;
            if (addressContainer) addressContainer.style.display = 'block';
            if (shippingInput) shippingInput.setAttribute('required', 'required');
            if (shippingLabel) {
                shippingLabel.textContent = formatRupiah(shippingCost);
                shippingLabel.classList.remove('text-emerald-600');
                shippingLabel.classList.add('text-[#ea580c]');
            }
        }

        recalculateTotals();
    }

    function updatePaymentStyle() {
        document.querySelectorAll('.payment-option').forEach(el => {
            const input = el.querySelector('input');
            if (input.checked) {
                el.classList.add('border-[#ea580c]', 'bg-orange-50/40');
                el.classList.remove('border-stone-200', 'bg-white');
            } else {
                el.classList.remove('border-[#ea580c]', 'bg-orange-50/40');
                el.classList.add('border-stone-200', 'bg-white');
            }
        });
    }

    const MEOW_CART_KEY = 'meow_petshop_cart';

    function getCheckoutCart() {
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

    let cartData = [];

    function renderCheckoutItems() {
        const listContainer = document.getElementById('checkout-items-list');
        const countBadge = document.getElementById('checkout-item-count');
        const hiddenInput = document.getElementById('form-items-input');
        const submitBtn = document.getElementById('submit-checkout-btn');

        cartData = getCheckoutCart();

        if (!Array.isArray(cartData) || cartData.length === 0) {
            if (listContainer) {
                listContainer.innerHTML = `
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

    function recalculateTotals() {
        let subtotal = 0;
        if (Array.isArray(cartData)) {
            cartData.forEach(item => {
                const qty = parseInt(item.qty || item.quantity || 1, 10);
                const price = parseFloat(item.price || 0);
                subtotal += price * qty;
            });
        }

        const subtotalEl = document.getElementById('checkout-subtotal');
        const grandTotalEl = document.getElementById('checkout-grand-total');

        if (subtotalEl) subtotalEl.textContent = formatRupiah(subtotal);
        if (grandTotalEl) grandTotalEl.textContent = formatRupiah(subtotal > 0 ? subtotal + shippingCost : 0);
    }

    document.addEventListener('DOMContentLoaded', function () {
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
            form.addEventListener('submit', function (e) {
                const hiddenInput = document.getElementById('form-items-input');
                if (!hiddenInput || !hiddenInput.value || hiddenInput.value === '[]') {
                    e.preventDefault();
                    alert('Keranjang belanja Anda kosong. Silakan tambahkan produk terlebih dahulu.');
                    return false;
                }

                // Bersihkan dynamic inputs sebelumnya jika ada
                form.querySelectorAll('input[data-dynamic-item]').forEach(el => el.remove());

                // Render dynamic inputs jika backend membaca items array form normal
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
            });
        }
    });
</script>
@endsection
