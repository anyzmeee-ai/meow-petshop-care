@extends('layouts.public')

@section('title', 'Instruksi Pembayaran Reservasi #' . $booking->booking_code . ' - MEOW Pet Shop')

@section('content')
<div class="bg-[#faf8ff] min-h-screen py-8 sm:py-12">
    <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8">

        <!-- Breadcrumbs Navigation -->
        <nav class="flex items-center gap-2 text-xs text-stone-500 mb-6 font-medium">
            <a href="{{ route('home') }}" class="hover:text-stone-900 transition-colors">Beranda</a>
            <i data-lucide="chevron-right" class="w-3.5 h-3.5 text-stone-400"></i>
            <a href="{{ route('account.orders', ['tab' => 'bookings']) }}" class="hover:text-stone-900 transition-colors">Pesanan Layanan Saya</a>
            <i data-lucide="chevron-right" class="w-3.5 h-3.5 text-stone-400"></i>
            <span class="text-stone-800 font-semibold">Instruksi Pembayaran</span>
        </nav>

        <!-- Page Header -->
        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 mb-8">
            <div>
                <h1 class="text-2xl sm:text-3xl font-black text-[#1c1917] tracking-tight">Instruksi Pembayaran</h1>
                <p class="text-xs sm:text-sm text-stone-500 mt-0.5">Selesaikan transaksi untuk reservasi layanan <strong class="text-stone-800">#{{ $booking->booking_code }}</strong></p>
            </div>
            <a href="{{ route('account.orders', ['tab' => 'bookings']) }}"
               class="inline-flex items-center gap-1.5 px-3.5 py-2 rounded-xl border border-stone-200 bg-white hover:bg-stone-50 text-xs font-bold text-stone-700 shadow-2xs transition-colors self-start sm:self-auto">
                <i data-lucide="arrow-left" class="w-4 h-4 text-stone-400"></i>
                <span>Kembali ke Riwayat Reservasi</span>
            </a>
        </div>

        @if(session('status'))
        <div class="mb-6 p-4 rounded-2xl bg-emerald-50 border border-emerald-200 text-emerald-800 flex items-start gap-3 shadow-xs">
            <div class="w-8 h-8 rounded-xl bg-emerald-100 text-emerald-600 flex items-center justify-center shrink-0 mt-0.5">
                <i data-lucide="check-circle" class="w-5 h-5"></i>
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
                <i data-lucide="alert-circle" class="w-4 h-4 text-rose-600"></i>
                <span>Mohon periksa kembali:</span>
            </div>
            <ul class="list-disc list-inside space-y-1 text-rose-700 pl-1">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
        @endif

        <!-- Card Status Pembayaran Saat Ini -->
        <div class="mb-8 rounded-3xl p-6 sm:p-7 border shadow-xs transition-all
            @if($booking->payment_status === 'paid') bg-emerald-50/70 border-emerald-200
            @elseif($booking->payment_status === 'pending_verification') bg-amber-50/80 border-amber-200
            @elseif($booking->payment_status === 'rejected') bg-rose-50/70 border-rose-200
            @else bg-white border-stone-200/90
            @endif">
            <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
                <div class="flex items-center gap-4">
                    <div class="w-12 h-12 rounded-2xl flex items-center justify-center shrink-0 shadow-xs
                        @if($booking->payment_status === 'paid') bg-emerald-500 text-white
                        @elseif($booking->payment_status === 'pending_verification') bg-amber-500 text-white
                        @elseif($booking->payment_status === 'rejected') bg-rose-500 text-white
                        @else bg-orange-100 text-[#ea580c]
                        @endif">
                        @if($booking->payment_status === 'paid')
                            <i data-lucide="check-check" class="w-6 h-6"></i>
                        @elseif($booking->payment_status === 'pending_verification')
                            <i data-lucide="clock" class="w-6 h-6"></i>
                        @elseif($booking->payment_status === 'rejected')
                            <i data-lucide="alert-octagon" class="w-6 h-6"></i>
                        @else
                            <i data-lucide="credit-card" class="w-6 h-6"></i>
                        @endif
                    </div>
                    <div>
                        <span class="text-[11px] font-bold uppercase tracking-wider text-stone-400 block">Status Pembayaran Reservasi</span>
                        <h2 class="text-lg font-black text-stone-900 mt-0.5">
                            @if($booking->payment_status === 'paid')
                                Pembayaran Lunas Terverifikasi
                            @elseif($booking->payment_status === 'pending_verification')
                                Menunggu Verifikasi Staf Admin
                            @elseif($booking->payment_status === 'rejected')
                                Bukti Pembayaran Ditolak
                            @else
                                Menunggu Pembayaran
                            @endif
                        </h2>
                    </div>
                </div>

                <div class="sm:text-right">
                    <span class="text-xs text-stone-500 block">Metode Dipilih</span>
                    <span class="text-xs font-bold text-stone-800">{{ $booking->payment_method_label }}</span>
                </div>
            </div>

            @if($booking->payment_status === 'pending_verification')
            <div class="mt-4 pt-4 border-t border-amber-200/80 text-xs text-amber-900 flex items-start gap-2.5">
                <i data-lucide="info" class="w-4 h-4 text-amber-600 shrink-0 mt-0.5"></i>
                <p>
                    Bukti transfer Anda telah tersimpan dan sedang diperiksa oleh staf admin MEOW Pet Shop n Care. Anda dapat mengunggah ulang bukti baru di bawah jika ingin memperbarui foto struk.
                </p>
            </div>
            @elseif($booking->payment_status === 'rejected')
            <div class="mt-4 pt-4 border-t border-rose-200/80 text-xs text-rose-900 flex items-start gap-2.5">
                <i data-lucide="alert-circle" class="w-4 h-4 text-rose-600 shrink-0 mt-0.5"></i>
                <div>
                    <span class="font-bold">Alasan Penolakan:</span>
                    <p class="mt-0.5">{{ $booking->payment_notes ?: 'Nominal tidak sesuai atau foto struk tidak terbaca jelas. Silakan unggah bukti transfer yang sah.' }}</p>
                </div>
            </div>
            @endif
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 items-start">

            <!-- Kolom Kiri: Rincian Nominal & Instruksi -->
            <div class="lg:col-span-7 space-y-6">

                <!-- Kotak Total Nominal Wajib Ditransfer -->
                <div class="bg-white rounded-3xl p-6 sm:p-7 border border-stone-200/90 shadow-xs space-y-4">
                    <div class="flex items-center justify-between">
                        <span class="text-xs font-bold text-stone-400 uppercase tracking-wider">Total yang Harus Dibayar</span>
                        @if($booking->unique_code > 0)
                        <span class="text-[11px] font-bold text-orange-600 bg-orange-50 px-2.5 py-1 rounded-full border border-orange-200">
                            Kode unik verifikasi: +{{ $booking->unique_code }}
                        </span>
                        @endif
                    </div>

                    <div class="flex flex-col sm:flex-row sm:items-baseline justify-between gap-3 sm:gap-4 p-4 rounded-2xl bg-orange-50/70 border border-orange-200/80">
                        <div>
                            <span class="text-xs text-stone-500 block mb-0.5">Nominal Tepat:</span>
                            <span class="text-2xl sm:text-3xl font-black text-[#ea580c] tracking-tight" id="nominal-display">
                                {{ $booking->formatted_final_amount }}
                            </span>
                        </div>
                        <button type="button" 
                                onclick="copyNominal({{ $booking->final_amount ?: $booking->total_price }})"
                                class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-xl bg-white hover:bg-orange-100 text-xs font-bold text-[#ea580c] border border-orange-200 shadow-2xs transition-colors shrink-0">
                            <i data-lucide="copy" class="w-3.5 h-3.5"></i>
                            <span id="copy-nominal-text">Salin</span>
                        </button>
                    </div>

                    <p class="text-[11px] text-stone-400 leading-relaxed">
                        <strong class="text-stone-700">Penting:</strong> Mohon transfer tepat hingga digit terakhir agar sistem dan staf kasir MEOW dapat segera memvalidasi reservasi Anda.
                    </p>
                </div>

                <!-- Petunjuk Transfer sesuai Metode -->
                @if($booking->payment_method === 'qris')
                <!-- Instruksi QRIS -->
                <div class="bg-white rounded-3xl p-6 sm:p-7 border border-stone-200/90 shadow-xs space-y-5">
                    <div class="flex items-center gap-3">
                        <div class="w-10 h-10 rounded-xl bg-orange-100 flex items-center justify-center text-[#ea580c] shrink-0">
                            <i data-lucide="qr-code" class="w-5 h-5"></i>
                        </div>
                        <div>
                            <h3 class="font-extrabold text-stone-900 text-sm sm:text-base">Scan QRIS Resmi MEOW Pet Shop</h3>
                            <p class="text-xs text-stone-500">Mendukung BCA, Mandiri, BRI, BNI, GoPay, OVO, DANA, ShopeePay</p>
                        </div>
                    </div>

                    <div class="flex flex-col items-center justify-center p-6 rounded-2xl bg-stone-50 border border-stone-200/80 text-center space-y-3">
                        @php
                            $bookingQrisImage = asset(store_setting('payment_qris_image') ?: 'images/qris.jpg');
                        @endphp
                        <div class="bg-white p-3 rounded-2xl shadow-sm border border-stone-200 inline-block max-w-[280px] w-full">
                            <img src="{{ $bookingQrisImage }}" 
                                 alt="QRIS MEOW Pet Shop" 
                                 class="w-full h-auto object-contain mx-auto rounded-xl">
                        </div>
                        <div>
                            <h4 class="font-bold text-stone-800 text-sm">{{ strtoupper(config('store.name', 'MEOW PET SHOP N CARE PURWOKERTO')) }}</h4>
                            <p class="text-[11px] text-stone-400 font-mono mt-0.5">NMID: ID1020261104889</p>
                        </div>

                        <a href="{{ $bookingQrisImage }}" download="QRIS-MEOW-Petshop.jpg" target="_blank"
                           class="inline-flex items-center gap-1.5 text-xs font-bold text-[#ea580c] hover:underline pt-1">
                            <i data-lucide="download" class="w-3.5 h-3.5"></i>
                            <span>Unduh Gambar QRIS</span>
                        </a>
                    </div>

                    <ol class="list-decimal list-inside text-xs text-stone-600 space-y-1.5 pl-1 leading-relaxed">
                        <li>Buka aplikasi m-Banking atau e-Wallet pilihan Anda.</li>
                        <li>Pilih menu <strong>Scan QR / QRIS</strong>.</li>
                        <li>Arahkan kamera ke kode QRIS di atas.</li>
                        <li>Masukkan nominal tepat sejumlah <strong class="text-[#ea580c]">{{ $booking->formatted_final_amount }}</strong>.</li>
                        <li>Simpan bukti tangkapan layar (screenshot) struk berhasil.</li>
                    </ol>
                </div>

                @else
                <!-- Instruksi Transfer Bank Manual -->
                <div class="bg-white rounded-3xl p-6 sm:p-7 border border-stone-200/90 shadow-xs space-y-5">
                    <div class="flex items-center gap-3">
                        <div class="w-10 h-10 rounded-xl bg-orange-100 flex items-center justify-center text-[#ea580c] shrink-0">
                            <i data-lucide="building-2" class="w-5 h-5"></i>
                        </div>
                        <div>
                            <h3 class="font-extrabold text-stone-900 text-sm sm:text-base">Rekening Resmi MEOW Pet Shop</h3>
                            <p class="text-xs text-stone-500">Silakan transfer ke salah satu rekening bank berikut:</p>
                        </div>
                    </div>

                    <!-- Rekening BCA -->
                    <div class="p-4 rounded-2xl bg-stone-50 border border-stone-200/80 flex items-center justify-between gap-3">
                        <div class="space-y-0.5">
                            <span class="text-[10px] font-black uppercase text-blue-600 bg-blue-50 px-2 py-0.5 rounded-md border border-blue-200">BCA</span>
                            <div class="text-base font-black text-stone-900 font-mono tracking-wider mt-1">1234567890</div>
                            <div class="text-xs text-stone-500">a.n MEOW Pet Shop Purwokerto</div>
                        </div>
                        <button type="button" 
                                onclick="copyText('1234567890', this)"
                                class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-xl bg-white hover:bg-stone-100 text-xs font-bold text-stone-700 border border-stone-200 shadow-2xs transition-colors">
                            <i data-lucide="copy" class="w-3.5 h-3.5"></i>
                            <span>Salin</span>
                        </button>
                    </div>

                    <!-- Rekening Mandiri -->
                    <div class="p-4 rounded-2xl bg-stone-50 border border-stone-200/80 flex items-center justify-between gap-3">
                        <div class="space-y-0.5">
                            <span class="text-[10px] font-black uppercase text-amber-700 bg-amber-50 px-2 py-0.5 rounded-md border border-amber-200">Mandiri</span>
                            <div class="text-base font-black text-stone-900 font-mono tracking-wider mt-1">1800012345678</div>
                            <div class="text-xs text-stone-500">a.n MEOW Pet Shop Purwokerto</div>
                        </div>
                        <button type="button" 
                                onclick="copyText('1800012345678', this)"
                                class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-xl bg-white hover:bg-stone-100 text-xs font-bold text-stone-700 border border-stone-200 shadow-2xs transition-colors">
                            <i data-lucide="copy" class="w-3.5 h-3.5"></i>
                            <span>Salin</span>
                        </button>
                    </div>
                </div>
                @endif

                <!-- Rincian Ringkas Reservasi -->
                <div class="bg-white rounded-3xl p-6 sm:p-7 border border-stone-200/90 shadow-xs space-y-4">
                    <h3 class="font-extrabold text-stone-900 text-sm">Rincian Reservasi Layanan</h3>
                    <div class="divide-y divide-stone-100 text-xs space-y-2">
                        <div class="flex justify-between py-1">
                            <span class="text-stone-500">Paket Layanan:</span>
                            <span class="font-bold text-stone-800">{{ $booking->servicePackage ? $booking->servicePackage->name : 'Layanan MEOW' }}</span>
                        </div>
                        <div class="flex justify-between py-1">
                            <span class="text-stone-500">Nama Anabul:</span>
                            <span class="font-bold text-stone-800">{{ $booking->pet_name }} ({{ ucfirst($booking->pet_type) }})</span>
                        </div>
                        <div class="flex justify-between py-1">
                            <span class="text-stone-500">Jadwal & Sesi:</span>
                            <span class="font-bold text-stone-800">{{ \Carbon\Carbon::parse($booking->booking_date)->format('d M Y') }} • Sesi {{ ucfirst($booking->session_time) }}</span>
                        </div>
                        <div class="flex justify-between py-1">
                            <span class="text-stone-500">Metode Layanan:</span>
                            <span class="font-bold text-stone-800">{{ $booking->service_method === 'pickup_delivery' ? 'Antar-Jemput' : 'Datang ke Toko' }}</span>
                        </div>
                        @if($booking->delivery_fee > 0)
                        <div class="flex justify-between py-1">
                            <span class="text-stone-500">Ongkir Antar-Jemput:</span>
                            <span class="font-bold text-stone-800">Rp {{ number_format($booking->delivery_fee, 0, ',', '.') }}</span>
                        </div>
                        @endif
                    </div>
                </div>

            </div>

            <!-- Kolom Kanan: Form Upload Bukti Pembayaran -->
            <div class="lg:col-span-5 space-y-6">

                <div class="bg-white rounded-3xl p-6 sm:p-7 border border-stone-200/90 shadow-xs space-y-5">
                    <div class="flex items-center gap-3">
                        <div class="w-10 h-10 rounded-xl bg-orange-100 flex items-center justify-center text-[#ea580c] shrink-0">
                            <i data-lucide="upload-cloud" class="w-5 h-5"></i>
                        </div>
                        <div>
                            <h3 class="font-extrabold text-stone-900 text-sm sm:text-base">Upload Bukti Transfer</h3>
                            <p class="text-xs text-stone-500">Format: JPG, PNG, WEBP (Maksimal 2 MB)</p>
                        </div>
                    </div>

                    <!-- Bukti Saat Ini (Jika Pernah Upload) -->
                    @if($booking->payment_proof_url)
                    <div class="space-y-2">
                        <span class="text-xs font-bold text-stone-500 block">Bukti yang telah diunggah:</span>
                        <div class="relative group rounded-xl overflow-hidden border border-stone-200 bg-black/5 aspect-4/3 flex items-center justify-center">
                            <img src="{{ $booking->payment_proof_url }}" 
                                 alt="Bukti Transfer Reservasi {{ $booking->booking_code }}" 
                                 class="max-h-56 w-full object-contain mx-auto">
                            <a href="{{ $booking->payment_proof_url }}" target="_blank"
                               class="hidden sm:flex absolute inset-0 bg-black/40 opacity-0 group-hover:opacity-100 items-center justify-center gap-2 text-white font-bold text-xs transition-opacity backdrop-blur-2xs">
                                <i data-lucide="external-link" class="w-4 h-4"></i>
                                <span>Lihat Ukuran Penuh</span>
                            </a>
                        </div>
                        <a href="{{ $booking->payment_proof_url }}" target="_blank"
                           class="sm:hidden inline-flex items-center gap-1.5 text-xs font-bold text-[#ea580c] hover:underline">
                            <i data-lucide="external-link" class="w-3.5 h-3.5"></i>
                            <span>Lihat Ukuran Penuh</span>
                        </a>
                    </div>
                    @endif

                    <!-- Form Unggah Bukti -->
                    @if($booking->payment_status !== 'paid')
                    <form action="{{ route('bookings.payment.upload', $booking->id) }}" method="POST" enctype="multipart/form-data" class="space-y-4">
                        @csrf

                        <div>
                            <label for="payment_proof" class="block text-xs font-bold text-stone-700 mb-2">
                                {{ !empty($booking->payment_proof) ? 'Ganti / Unggah Ulang Foto Bukti:' : 'Pilih Foto Struk / Bukti Transfer:' }}
                                <span class="text-rose-500">*</span>
                            </label>
                            
                            <div class="border-2 border-dashed border-stone-300 hover:border-[#ea580c] rounded-2xl p-5 text-center transition-colors cursor-pointer bg-stone-50/50 hover:bg-orange-50/30"
                                 onclick="document.getElementById('payment_proof').click()">
                                <input type="file" 
                                       id="payment_proof" 
                                       name="payment_proof" 
                                       accept="image/jpeg,image/png,image/jpg,image/webp" 
                                       class="hidden" 
                                       required
                                       onchange="handleProofPreview(event)">
                                
                                <div id="upload-placeholder" class="space-y-2">
                                    <div class="w-10 h-10 rounded-full bg-orange-100 text-[#ea580c] flex items-center justify-center mx-auto">
                                        <i data-lucide="image-plus" class="w-5 h-5"></i>
                                    </div>
                                    <p class="text-xs font-bold text-stone-700">Klik untuk memilih file struk</p>
                                    <p class="text-[11px] text-stone-400">PNG, JPG, atau WEBP hingga 2MB</p>
                                </div>

                                <div id="preview-container" class="hidden space-y-2">
                                    <img id="image-preview" src="#" alt="Pratinjau Bukti" class="max-h-48 mx-auto rounded-xl object-contain border border-stone-200">
                                    <p id="preview-filename" class="text-xs font-semibold text-stone-700 truncate max-w-xs mx-auto"></p>
                                    <span class="text-[11px] text-[#ea580c] font-bold underline">Klik untuk mengganti foto</span>
                                </div>
                            </div>
                        </div>

                        <button type="submit" 
                                class="w-full py-3.5 px-4 rounded-xl bg-[#ea580c] hover:bg-[#c2410c] text-white font-bold text-xs shadow-md shadow-orange-600/20 active:scale-98 transition-all flex items-center justify-center gap-2 cursor-pointer">
                            <i data-lucide="send" class="w-4 h-4"></i>
                            <span>{{ !empty($booking->payment_proof) ? 'Kirim Ulang Bukti Pembayaran' : 'Kirim Bukti Pembayaran' }}</span>
                        </button>
                    </form>
                    @else
                    <div class="p-4 rounded-2xl bg-emerald-50 border border-emerald-200 text-center text-xs text-emerald-800">
                        <i data-lucide="badge-check" class="w-8 h-8 text-emerald-600 mx-auto mb-1"></i>
                        <p class="font-bold">Pembayaran Anda telah diverifikasi sah!</p>
                        <p class="text-[11px] text-emerald-600 mt-0.5">Jadwal reservasi Anda telah terkonfirmasi.</p>
                    </div>
                    @endif

                    <!-- Bantuan Konfirmasi Cepat WhatsApp -->
                    <div class="pt-4 border-t border-stone-100 text-center">
                        <p class="text-xs text-stone-500">Butuh bantuan transaksi atau konfirmasi cepat?</p>
                        @php
                            $waText = urlencode("Halo Admin MEOW Pet Shop, saya sudah melakukan pembayaran untuk reservasi #" . $booking->booking_code . " sebesar " . $booking->formatted_final_amount . ". Mohon dibantu verifikasi ya kak.");
                        @endphp
                        <a href="https://wa.me/{{ config('store.whatsapp_number') }}?text={{ $waText }}" 
                           target="_blank"
                           class="inline-flex items-center gap-2 mt-2 px-4 py-2 rounded-xl bg-emerald-50 hover:bg-emerald-100 text-emerald-700 font-bold text-xs transition-colors">
                            <i data-lucide="message-circle" class="w-4 h-4"></i>
                            <span>Hubungi CS via WhatsApp</span>
                        </a>
                    </div>

                </div>

            </div>

        </div>

    </div>
</div>

<script>
    function copyNominal(amount) {
        navigator.clipboard.writeText(amount.toString()).then(() => {
            const btnText = document.getElementById('copy-nominal-text');
            btnText.innerText = 'Tersalin!';
            setTimeout(() => {
                btnText.innerText = 'Salin';
            }, 2000);
        }).catch(() => {
            alert('Nominal: ' + amount);
        });
    }

    function copyText(text, btn) {
        navigator.clipboard.writeText(text).then(() => {
            const originalHtml = btn.innerHTML;
            btn.innerHTML = '<i data-lucide="check" class="w-3.5 h-3.5 text-emerald-600"></i><span class="text-emerald-700">Tersalin!</span>';
            if (window.lucide) { window.lucide.createIcons(); }
            setTimeout(() => {
                btn.innerHTML = originalHtml;
                if (window.lucide) { window.lucide.createIcons(); }
            }, 2000);
        }).catch(() => {
            alert('Tersalin: ' + text);
        });
    }

    function handleProofPreview(event) {
        const file = event.target.files[0];
        if (file) {
            if (file.size > 2 * 1024 * 1024) {
                alert('Ukuran file foto maksimal 2 MB.');
                event.target.value = '';
                return;
            }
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
