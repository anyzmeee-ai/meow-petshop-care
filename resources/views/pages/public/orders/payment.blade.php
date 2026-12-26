@extends('layouts.public')

@section('title', 'Instruksi Pembayaran Pesanan #' . $order->order_code . ' - MEOW Pet Shop')

@section('content')
<div class="min-h-screen bg-[#fafaf9] pt-6 sm:pt-8 pb-16">
    <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8">

        <!-- Breadcrumb & Navigasi -->
        <div class="mb-6">
            <nav class="flex items-center gap-2 text-xs font-medium text-stone-500 mb-2">
                <a href="{{ route('home') }}" class="hover:text-stone-900 transition-colors">Beranda</a>
                <i data-lucide="chevron-right" class="w-3.5 h-3.5 text-stone-400"></i>
                <a href="{{ route('account.orders', ['tab' => 'orders']) }}" class="hover:text-stone-900 transition-colors">Riwayat Pesanan</a>
                <i data-lucide="chevron-right" class="w-3.5 h-3.5 text-stone-400"></i>
                <span class="text-[#ea580c] font-semibold">Instruksi Pembayaran</span>
            </nav>
            <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3">
                <div>
                    <h1 class="text-2xl sm:text-3xl font-black text-[#1c1917] tracking-tight">Instruksi Pembayaran</h1>
                    <p class="text-xs sm:text-sm text-stone-500 mt-0.5">Selesaikan transaksi untuk pesanan <strong class="text-stone-800">#{{ $order->order_code }}</strong></p>
                </div>
                <a href="{{ route('account.orders.show', $order->order_code) }}"
                   class="inline-flex items-center gap-1.5 px-3.5 py-2 rounded-xl border border-stone-200 bg-white hover:bg-stone-50 text-xs font-bold text-stone-700 shadow-2xs transition-colors self-start sm:self-auto">
                    <i data-lucide="file-text" class="w-4 h-4 text-stone-400"></i>
                    <span>Lihat Rincian Pesanan</span>
                </a>
            </div>
        </div>

        <!-- Alert Notifikasi Flash -->
        @if(session('status'))
        <div class="mb-6 p-4 rounded-2xl bg-emerald-50 border border-emerald-200 text-emerald-800 flex items-start gap-3 shadow-xs">
            <div class="w-8 h-8 rounded-xl bg-emerald-100 text-emerald-600 flex items-center justify-center shrink-0 mt-0.5">
                <i data-lucide="check-circle-2" class="w-5 h-5"></i>
            </div>
            <div class="text-xs sm:text-sm">
                <p class="font-bold">Berhasil!</p>
                <p class="mt-0.5 text-emerald-700">{{ session('status') }}</p>
            </div>
        </div>
        @endif

        @if($errors->any())
        <div class="mb-6 p-4 rounded-2xl bg-rose-50 border border-rose-200 text-rose-800 text-xs sm:text-sm shadow-xs">
            <div class="flex items-center gap-2 font-bold mb-1">
                <i data-lucide="alert-triangle" class="w-5 h-5 text-rose-600"></i>
                <span>Unggah Bukti Pembayaran Gagal:</span>
            </div>
            <ul class="list-disc list-inside space-y-0.5 text-xs text-rose-700 ml-2">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
        @endif

        <!-- Card Status Pembayaran Saat Ini -->
        <div class="mb-8 rounded-3xl p-6 sm:p-7 border shadow-xs transition-all
            @if($order->payment_status === 'paid') bg-emerald-50/70 border-emerald-200
            @elseif($order->payment_status === 'pending_verification') bg-amber-50/80 border-amber-200
            @elseif($order->payment_status === 'rejected') bg-rose-50/70 border-rose-200
            @else bg-white border-stone-200/90
            @endif">
            
            <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
                <div class="flex items-start gap-4">
                    <div class="w-12 h-12 rounded-2xl flex items-center justify-center shrink-0 shadow-xs
                        @if($order->payment_status === 'paid') bg-emerald-500 text-white
                        @elseif($order->payment_status === 'pending_verification') bg-amber-500 text-white
                        @elseif($order->payment_status === 'rejected') bg-rose-500 text-white
                        @else bg-orange-100 text-[#ea580c]
                        @endif">
                        @if($order->payment_status === 'paid')
                            <i data-lucide="check-check" class="w-6 h-6"></i>
                        @elseif($order->payment_status === 'pending_verification')
                            <i data-lucide="clock" class="w-6 h-6 animate-pulse"></i>
                        @elseif($order->payment_status === 'rejected')
                            <i data-lucide="x-circle" class="w-6 h-6"></i>
                        @else
                            <i data-lucide="credit-card" class="w-6 h-6"></i>
                        @endif
                    </div>
                    <div>
                        <div class="flex items-center gap-2 flex-wrap">
                            <span class="text-xs font-bold uppercase tracking-wider text-stone-400">Status Pembayaran:</span>
                            @if($order->payment_status === 'paid')
                                <span class="px-3 py-1 rounded-full text-xs font-extrabold bg-emerald-100 text-emerald-800 border border-emerald-300">
                                    Lunas &amp; Terverifikasi
                                </span>
                            @elseif($order->payment_status === 'pending_verification')
                                <span class="px-3 py-1 rounded-full text-xs font-extrabold bg-amber-100 text-amber-800 border border-amber-300">
                                    Bukti Terkirim, Menunggu Verifikasi Admin
                                </span>
                            @elseif($order->payment_status === 'rejected')
                                <span class="px-3 py-1 rounded-full text-xs font-extrabold bg-rose-100 text-rose-800 border border-rose-300">
                                    Pembayaran Ditolak
                                </span>
                            @else
                                <span class="px-3 py-1 rounded-full text-xs font-extrabold bg-orange-100 text-orange-900 border border-orange-300">
                                    Belum Dibayar
                                </span>
                            @endif
                        </div>

                        <p class="text-xs sm:text-sm text-stone-600 mt-2 leading-relaxed">
                            @if($order->payment_status === 'paid')
                                Pembayaran Anda telah dikonfirmasi sah oleh staf admin MEOW Pet Shop. Pesanan Anda kini sedang dipersiapkan dan dikemas.
                            @elseif($order->payment_status === 'pending_verification')
                                Struk bukti transfer Anda sudah masuk ke sistem kami. Tim admin sedang memverifikasi dana masuk. Mohon tunggu beberapa saat.
                            @elseif($order->payment_status === 'rejected')
                                Maaf, verifikasi bukti pembayaran Anda tidak dapat disetujui. Silakan periksa catatan admin di bawah dan unggah ulang bukti yang benar.
                            @else
                                Silakan lakukan pembayaran sesuai dengan nominal total tagihan hingga 3 digit kode unik di bawah ini.
                            @endif
                        </p>

                        @if($order->payment_status === 'rejected' && !empty($order->payment_notes))
                        <div class="mt-3 p-3.5 rounded-xl bg-white border border-rose-200 text-xs text-rose-900">
                            <span class="font-bold block text-rose-800">Catatan dari Admin:</span>
                            <p class="mt-0.5">{{ $order->payment_notes }}</p>
                        </div>
                        @endif
                    </div>
                </div>
            </div>
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 items-start">

            <!-- Kolom Kiri: Rincian Tagihan & Petunjuk Metode (7 Kolom) -->
            <div class="lg:col-span-7 space-y-6">

                <!-- 1. Nominal yang Wajib Ditransfer (Highlight Kode Unik) -->
                <div class="bg-white rounded-3xl border border-stone-200/90 p-6 sm:p-7 shadow-xs space-y-5">
                    <div class="flex items-center justify-between pb-3 border-b border-stone-100">
                        <h2 class="font-extrabold text-[#1c1917] text-base flex items-center gap-2">
                            <i data-lucide="receipt" class="w-5 h-5 text-[#ea580c]"></i>
                            <span>Nominal yang Wajib Ditransfer</span>
                        </h2>
                        <span class="text-xs font-semibold px-2.5 py-0.5 rounded-full bg-stone-100 text-stone-600">
                            {{ $order->payment_method_label }}
                        </span>
                    </div>

                    <!-- Highlight Box Jumlah Transfer -->
                    <div class="p-5 sm:p-6 rounded-2xl bg-gradient-to-br from-orange-50/90 via-amber-50/50 to-orange-50/70 border border-orange-200 text-center relative overflow-hidden">
                        <span class="text-xs font-bold text-stone-500 uppercase tracking-wider block mb-1">Total Tagihan Tepat (Wajib Sama)</span>
                        <div class="text-3xl sm:text-4xl font-black text-[#ea580c] tracking-tight py-1 font-mono select-all" id="final-amount-text">
                            {{ $order->formatted_final_amount }}
                        </div>
                        
                        <div class="mt-3 inline-flex items-center gap-2">
                            <button type="button" 
                                    onclick="copyToClipboard('{{ $order->final_amount ?: $order->total_amount }}', 'Nominal transfer')"
                                    class="inline-flex items-center gap-1.5 px-4 py-2 rounded-xl bg-white border border-orange-300 hover:border-orange-400 text-xs font-bold text-[#ea580c] shadow-2xs hover:shadow-xs transition-all cursor-pointer">
                                <i data-lucide="copy" class="w-3.5 h-3.5"></i>
                                <span>Salin Nominal Transfer</span>
                            </button>
                        </div>

                        @if($order->unique_code > 0)
                        <!-- Peringatan Visual 3 Digit Terakhir -->
                        <div class="mt-4 pt-3 border-t border-orange-200/80 text-left text-xs text-orange-950 flex items-start gap-2.5">
                            <i data-lucide="alert-circle" class="w-4 h-4 text-[#ea580c] shrink-0 mt-0.5"></i>
                            <div>
                                <p class="font-bold">PENTING: Jangan bulatkan nominal transfer!</p>
                                <p class="text-stone-600 text-[11px] mt-0.5 leading-relaxed">
                                    Transfer tepat hingga 3 digit terakhir (<strong class="text-[#ea580c]">{{ $order->unique_code }}</strong>) untuk memudahkan identifikasi otomatis pembayaran Anda.
                                </p>
                            </div>
                        </div>
                        @endif
                    </div>

                    <!-- Rincian Biaya -->
                    <div class="space-y-2.5 text-xs text-stone-600 pt-1">
                        <div class="flex items-center justify-between">
                            <span>Subtotal Belanja ({{ $order->items->count() }} Produk)</span>
                            <span class="font-bold text-stone-800">Rp {{ number_format($order->total_amount - $order->shipping_cost, 0, ',', '.') }}</span>
                        </div>
                        <div class="flex items-center justify-between">
                            <span>Biaya Pengiriman ({{ $order->delivery_method === 'delivery' ? 'Kurir Antar' : 'Ambil di Toko' }})</span>
                            <span class="font-bold text-stone-800">
                                {{ $order->shipping_cost > 0 ? 'Rp ' . number_format($order->shipping_cost, 0, ',', '.') : 'Gratis (Rp 0)' }}
                            </span>
                        </div>
                        @if($order->unique_code > 0)
                        <div class="flex items-center justify-between text-[#ea580c]">
                            <span class="font-semibold">Kode Unik Transaksi</span>
                            <span class="font-black font-mono">+Rp {{ number_format($order->unique_code, 0, ',', '.') }}</span>
                        </div>
                        @endif
                        <div class="pt-2.5 border-t border-stone-100 flex items-center justify-between text-sm font-black text-[#1c1917]">
                            <span>Total Pembayaran</span>
                            <span>{{ $order->formatted_final_amount }}</span>
                        </div>
                    </div>
                </div>

                <!-- 2. Instruksi Sesuai Metode Pembayaran -->
                @if($order->payment_method === 'qris')
                <!-- Opsi A: QRIS TOKO -->
                <div class="bg-white rounded-3xl border border-stone-200/90 p-6 sm:p-7 shadow-xs space-y-5">
                    <div class="flex items-center justify-between pb-3 border-b border-stone-100">
                        <h3 class="font-extrabold text-[#1c1917] text-base flex items-center gap-2">
                            <i data-lucide="qr-code" class="w-5 h-5 text-[#ea580c]"></i>
                            <span>Scan Kode QRIS Toko</span>
                        </h3>
                        <span class="text-[11px] font-bold px-2 py-0.5 rounded-full bg-emerald-100 text-emerald-800">
                            Semua E-Wallet &amp; m-Banking
                        </span>
                    </div>

                    <!-- Gambar QRIS Toko -->
                    <div class="flex flex-col items-center p-4 rounded-2xl bg-stone-50 border border-stone-200/70 text-center">
                        @php
                            $orderQrisImage = asset(store_setting('payment_qris_image') ?: 'images/qris.jpg');
                        @endphp
                        <div class="p-3 bg-white rounded-2xl border border-stone-200 shadow-sm max-w-[280px] w-full">
                            <img src="{{ $orderQrisImage }}" 
                                 alt="QRIS Toko MEOW Pet Shop" 
                                 class="w-full h-auto rounded-xl object-contain mx-auto">
                        </div>
                        <h4 class="font-black text-sm text-[#1c1917] mt-3">{{ strtoupper(config('store.name', 'MEOW PET SHOP N CARE')) }}</h4>
                        <p class="text-xs text-stone-500 font-mono">NMID: ID1020261104889</p>

                        <a href="{{ $orderQrisImage }}" download="QRIS-MEOW-Petshop.jpg" target="_blank"
                           class="mt-3 inline-flex items-center gap-1.5 text-xs font-bold text-[#ea580c] hover:underline">
                            <i data-lucide="download" class="w-3.5 h-3.5"></i>
                            <span>Unduh Gambar QRIS</span>
                        </a>
                    </div>

                    <!-- Petunjuk Scan -->
                    <div class="space-y-2.5 text-xs text-stone-600">
                        <h4 class="font-bold text-stone-800">Cara Pembayaran via QRIS:</h4>
                        <ol class="list-decimal list-inside space-y-1.5 text-xs text-stone-600 pl-1 leading-relaxed">
                            <li>Buka aplikasi m-Banking (BCA Mobile, Livin Mandiri, BRImo, BNI) atau E-Wallet (GoPay, OVO, DANA, ShopeePay).</li>
                            <li>Pilih menu <strong>Scan / Bayar QRIS</strong> lalu arahkan kamera ke kode QRIS di atas (atau scan dari galeri foto).</li>
                            <li>Ketik nominal transfer tepat sebesar <strong class="text-[#ea580c]">{{ $order->formatted_final_amount }}</strong>.</li>
                            <li>Konfirmasi nama merchant <strong>MEOW PET SHOP N CARE</strong> dan selesaikan pembayaran.</li>
                            <li>Simpan tangkapan layar (screenshot) bukti pembayaran, lalu kirim formulir di sisi kanan.</li>
                        </ol>
                    </div>
                </div>

                @else
                <!-- Opsi B: TRANSFER BANK MANUAL -->
                <div class="bg-white rounded-3xl border border-stone-200/90 p-6 sm:p-7 shadow-xs space-y-5">
                    <div class="flex items-center justify-between pb-3 border-b border-stone-100">
                        <h3 class="font-extrabold text-[#1c1917] text-base flex items-center gap-2">
                            <i data-lucide="building-2" class="w-5 h-5 text-[#ea580c]"></i>
                            <span>Nomor Rekening Toko MEOW</span>
                        </h3>
                        <span class="text-[11px] font-bold px-2 py-0.5 rounded-full bg-blue-100 text-blue-800">
                            BCA &amp; Mandiri
                        </span>
                    </div>

                    <!-- List Kartu Rekening Bank -->
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        
                        <!-- Rekening BCA -->
                        <div class="p-4 rounded-2xl bg-gradient-to-br from-blue-50/70 to-blue-100/30 border border-blue-200 space-y-3">
                            <div class="flex items-center justify-between">
                                <span class="font-black text-blue-900 text-sm tracking-wider">BANK BCA</span>
                                <i data-lucide="credit-card" class="w-4 h-4 text-blue-700"></i>
                            </div>
                            <div>
                                <span class="text-[10px] text-blue-800/80 font-bold uppercase tracking-wider block">Nomor Rekening</span>
                                <span class="text-base font-black text-[#1c1917] font-mono tracking-wider select-all" id="bca-acc-number">1234567890</span>
                                <span class="text-xs text-stone-600 block mt-0.5">a.n MEOW Pet Shop</span>
                            </div>
                            <button type="button" 
                                    onclick="copyToClipboard('1234567890', 'Nomor Rekening BCA')"
                                    class="w-full py-2 px-3 rounded-xl bg-white hover:bg-blue-50 text-blue-800 text-xs font-bold border border-blue-300 shadow-2xs transition-colors flex items-center justify-center gap-1.5 cursor-pointer">
                                <i data-lucide="copy" class="w-3.5 h-3.5"></i> Salin Nomor Rekening
                            </button>
                        </div>

                        <!-- Rekening Mandiri -->
                        <div class="p-4 rounded-2xl bg-gradient-to-br from-amber-50/70 to-amber-100/30 border border-amber-200 space-y-3">
                            <div class="flex items-center justify-between">
                                <span class="font-black text-amber-900 text-sm tracking-wider">BANK MANDIRI</span>
                                <i data-lucide="credit-card" class="w-4 h-4 text-amber-700"></i>
                            </div>
                            <div>
                                <span class="text-[10px] text-amber-800/80 font-bold uppercase tracking-wider block">Nomor Rekening</span>
                                <span class="text-base font-black text-[#1c1917] font-mono tracking-wider select-all" id="mandiri-acc-number">1800012345678</span>
                                <span class="text-xs text-stone-600 block mt-0.5">a.n MEOW Pet Shop</span>
                            </div>
                            <button type="button" 
                                    onclick="copyToClipboard('1800012345678', 'Nomor Rekening Mandiri')"
                                    class="w-full py-2 px-3 rounded-xl bg-white hover:bg-amber-50 text-amber-800 text-xs font-bold border border-amber-300 shadow-2xs transition-colors flex items-center justify-center gap-1.5 cursor-pointer">
                                <i data-lucide="copy" class="w-3.5 h-3.5"></i> Salin Nomor Rekening
                            </button>
                        </div>

                    </div>

                    <!-- Petunjuk Transfer Manual -->
                    <div class="space-y-2 text-xs text-stone-600">
                        <h4 class="font-bold text-stone-800">Petunjuk Transfer Bank:</h4>
                        <ol class="list-decimal list-inside space-y-1.5 text-xs text-stone-600 pl-1 leading-relaxed">
                            <li>Buka aplikasi m-Banking Anda atau kunjungi mesin ATM terdekat.</li>
                            <li>Lakukan transfer ke salah satu rekening resmi MEOW Pet Shop di atas.</li>
                            <li>Pastikan nominal yang Anda masukkan sesuai total tagihan: <strong class="text-[#ea580c]">{{ $order->formatted_final_amount }}</strong>.</li>
                            <li>Simpan struk / bukti mutasi transfer berhasil, kemudian unggah foto struk pada panel di sebelah kanan.</li>
                        </ol>
                    </div>
                </div>
                @endif

            </div>

            <!-- Kolom Kanan: Form Unggah Bukti Pembayaran (5 Kolom) -->
            <div class="lg:col-span-5 space-y-6">

                <div class="bg-white rounded-3xl border border-stone-200/90 p-6 sm:p-7 shadow-xs space-y-5">
                    <div class="pb-3 border-b border-stone-100">
                        <h3 class="font-extrabold text-[#1c1917] text-base flex items-center gap-2">
                            <i data-lucide="upload-cloud" class="w-5 h-5 text-[#ea580c]"></i>
                            <span>Unggah Bukti Pembayaran</span>
                        </h3>
                        <p class="text-xs text-stone-500 mt-0.5">Lampirkan struk / screenshot transfer agar diverifikasi admin</p>
                    </div>

                    <!-- Jika sudah ada bukti yang diunggah sebelumnya -->
                    @if(!empty($order->payment_proof))
                    <div class="p-4 rounded-2xl bg-stone-50 border border-stone-200/80 space-y-3">
                        <div class="flex items-center justify-between text-xs">
                            <span class="font-bold text-stone-700">Bukti yang Terunggah:</span>
                            <span class="text-[11px] font-semibold text-stone-400">File Tersimpan</span>
                        </div>
                        <div class="relative group rounded-xl overflow-hidden border border-stone-200 bg-black/5 aspect-4/3 flex items-center justify-center">
                            <img src="{{ $order->payment_proof_url }}" 
                                 alt="Bukti Transfer Pesanan {{ $order->order_code }}" 
                                 class="max-h-56 w-full object-contain mx-auto">
                            <a href="{{ $order->payment_proof_url }}" target="_blank"
                               class="hidden sm:flex absolute inset-0 bg-black/40 opacity-0 group-hover:opacity-100 items-center justify-center gap-2 text-white font-bold text-xs transition-opacity backdrop-blur-2xs">
                                <i data-lucide="external-link" class="w-4 h-4"></i>
                                <span>Buka Gambar Penuh</span>
                            </a>
                        </div>
                        <a href="{{ $order->payment_proof_url }}" target="_blank"
                           class="sm:hidden inline-flex items-center gap-1.5 text-xs font-bold text-[#ea580c] hover:underline">
                            <i data-lucide="external-link" class="w-3.5 h-3.5"></i>
                            <span>Buka Gambar Penuh</span>
                        </a>
                    </div>
                    @endif

                    <!-- Form Unggah Bukti -->
                    @if($order->payment_status !== 'paid')
                    <form action="{{ route('orders.payment.upload', $order->id) }}" method="POST" enctype="multipart/form-data" class="space-y-4">
                        @csrf

                        <div>
                            <label for="payment_proof" class="block text-xs font-bold text-stone-700 mb-2">
                                {{ !empty($order->payment_proof) ? 'Ganti / Unggah Ulang Foto Bukti:' : 'Pilih Foto Struk / Bukti Transfer:' }}
                                <span class="text-rose-500">*</span>
                            </label>
                            
                            <div class="border-2 border-dashed border-stone-300 hover:border-[#ea580c] rounded-2xl p-5 text-center transition-colors cursor-pointer bg-stone-50/50 hover:bg-orange-50/30"
                                 onclick="document.getElementById('payment_proof').click()">
                                <input type="file" id="payment_proof" name="payment_proof" accept="image/jpeg,image/png,image/jpg,image/webp" required class="hidden" onchange="previewProofImage(this)">
                                
                                <div id="upload-placeholder" class="space-y-2">
                                    <div class="w-12 h-12 rounded-2xl bg-orange-100 text-[#ea580c] flex items-center justify-center mx-auto">
                                        <i data-lucide="image-up" class="w-6 h-6"></i>
                                    </div>
                                    <div>
                                        <span class="text-xs font-bold text-[#ea580c] hover:underline">Klik untuk memilih foto</span>
                                        <span class="text-xs text-stone-500"> atau seret file kemari</span>
                                    </div>
                                    <p class="text-[11px] text-stone-400">Format: JPG, JPEG, PNG, WEBP (Maksimal 2 MB)</p>
                                </div>

                                <!-- Image Preview Container -->
                                <div id="preview-container" class="hidden space-y-2">
                                    <img id="image-preview" src="#" alt="Pratinjau Bukti" class="max-h-48 mx-auto rounded-xl object-contain border border-stone-200">
                                    <p id="preview-filename" class="text-xs font-semibold text-stone-700 truncate max-w-xs mx-auto"></p>
                                    <span class="inline-flex items-center gap-1 text-[11px] font-bold text-[#ea580c] hover:underline">Ganti Gambar</span>
                                </div>
                            </div>
                        </div>

                        <button type="submit"
                                class="w-full inline-flex items-center justify-center gap-2 px-5 py-3 rounded-xl bg-[#ea580c] hover:bg-[#c2410c] active:scale-[0.99] text-white font-bold text-xs sm:text-sm shadow-md shadow-orange-500/20 transition-all cursor-pointer">
                            <i data-lucide="send" class="w-4 h-4"></i>
                            <span>{{ !empty($order->payment_proof) ? 'Kirim Ulang Bukti Pembayaran' : 'Kirim Bukti Pembayaran' }}</span>
                        </button>
                    </form>
                    @else
                    <div class="p-4 rounded-2xl bg-emerald-50 border border-emerald-200 text-center text-xs text-emerald-800">
                        <i data-lucide="badge-check" class="w-8 h-8 text-emerald-600 mx-auto mb-1"></i>
                        <p class="font-bold">Pembayaran Selesai!</p>
                        <p class="mt-0.5 text-stone-600">Terima kasih telah berbelanja di MEOW Pet Shop. Pesanan Anda segera kami proses.</p>
                    </div>
                    @endif

                    <!-- Bantuan Konfirmasi Cepat WhatsApp -->
                    <div class="pt-4 border-t border-stone-100 text-center">
                        <p class="text-xs text-stone-500">Butuh bantuan transaksi atau konfirmasi cepat?</p>
                        @php
                            $waText = urlencode("Halo Admin MEOW Pet Shop, saya sudah melakukan pembayaran untuk pesanan #" . $order->order_code . " sebesar " . $order->formatted_final_amount . ". Mohon dibantu verifikasi ya kak.");
                        @endphp
                        <a href="https://wa.me/{{ config('store.whatsapp_number') }}?text={{ $waText }}" target="_blank"
                           class="mt-2 inline-flex items-center gap-1.5 text-xs font-bold text-emerald-700 hover:text-emerald-800 hover:underline">
                            <i data-lucide="message-circle" class="w-3.5 h-3.5 text-emerald-600"></i>
                            <span>Hubungi CS WhatsApp MEOW ({{ config('store.phone_display') }})</span>
                        </a>
                    </div>
                </div>

            </div>

        </div>

    </div>
</div>

<!-- Floating Toast Copy Notifier -->
<div id="copy-toast" class="fixed inset-x-4 bottom-20 sm:inset-x-auto sm:bottom-6 sm:right-6 z-50 hidden bg-[#1c1917] text-white text-xs font-semibold px-4 py-2.5 rounded-xl shadow-xl flex items-center gap-2 transition-all">
    <i data-lucide="check" class="w-4 h-4 text-emerald-400"></i>
    <span id="copy-toast-text">Berhasil disalin!</span>
</div>

<script>
    function copyToClipboard(text, label) {
        if (navigator.clipboard && window.isSecureContext) {
            navigator.clipboard.writeText(text);
        } else {
            let textArea = document.createElement("textarea");
            textArea.value = text;
            textArea.style.position = "fixed";
            textArea.style.left = "-999999px";
            textArea.style.top = "-999999px";
            document.body.appendChild(textArea);
            textArea.focus();
            textArea.select();
            document.execCommand('copy');
            textArea.remove();
        }

        const toast = document.getElementById('copy-toast');
        const toastText = document.getElementById('copy-toast-text');
        toastText.innerText = (label || 'Teks') + ' berhasil disalin!';
        toast.classList.remove('hidden');
        if (typeof lucide !== 'undefined') lucide.createIcons();

        setTimeout(() => {
            toast.classList.add('hidden');
        }, 2500);
    }

    function previewProofImage(input) {
        if (input.files && input.files[0]) {
            const file = input.files[0];
            const reader = new FileReader();

            reader.onload = function(e) {
                document.getElementById('image-preview').src = e.target.result;
                document.getElementById('preview-filename').innerText = file.name;
                document.getElementById('upload-placeholder').classList.add('hidden');
                document.getElementById('preview-container').classList.remove('hidden');
            };

            reader.readAsDataURL(file);
        }
    }
</script>
@endsection
