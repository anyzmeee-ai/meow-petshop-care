{{-- Store Settings Tabs (Super Admin Only) --}}
@if($activeTab === 'store')
    <div class="bg-[#FCFAF6] rounded-3xl p-6 sm:p-8 border border-[#E2E0D8] shadow-xs space-y-6">
        <div class="flex items-center gap-3 pb-5 border-b border-[#EAE8E1]">
            <div class="w-10 h-10 rounded-2xl bg-orange-50 text-[#D95D28] flex items-center justify-center font-bold shrink-0">
                <i data-lucide="store" class="w-5 h-5"></i>
            </div>
            <div>
                <h3 class="font-bold text-base text-[#2D2E31]">Profil & Operasional Toko</h3>
                <p class="text-xs text-[#6A6C70]">Informasi identitas resmi toko, kontak CS, jam operasional, dokter jaga, dan kapasitas hotel.</p>
            </div>
        </div>

        <form action="{{ route('admin.settings.store.profile') }}" method="POST" class="space-y-5">
            @csrf
            @method('PUT')

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-5">
                <div>
                    <label for="store_name" class="block font-bold text-xs text-[#2D2E31] mb-2">Nama Toko <span class="text-red-500">*</span></label>
                    <input type="text" id="store_name" name="name" value="{{ old('name', $storeSettings['name']) }}" required
                           class="w-full px-4 py-3 rounded-2xl border border-slate-200 bg-white text-xs sm:text-sm font-medium text-slate-800 placeholder:text-slate-400 focus:ring-2 focus:ring-[#D95D28]/20 focus:border-[#D95D28] outline-none">
                </div>

                <div>
                    <label for="store_tagline" class="block font-bold text-xs text-[#2D2E31] mb-2">Tagline Toko</label>
                    <input type="text" id="store_tagline" name="tagline" value="{{ old('tagline', $storeSettings['tagline']) }}"
                           placeholder="Solusi lengkap perawatan anabul"
                           class="w-full px-4 py-3 rounded-2xl border border-slate-200 bg-white text-xs sm:text-sm font-medium text-slate-800 placeholder:text-slate-400 focus:ring-2 focus:ring-[#D95D28]/20 focus:border-[#D95D28] outline-none">
                </div>

                <div class="sm:col-span-2">
                    <label for="store_address_full" class="block font-bold text-xs text-[#2D2E31] mb-2">Alamat Lengkap Toko <span class="text-red-500">*</span></label>
                    <textarea id="store_address_full" name="address_full" rows="2" required
                              placeholder="Jl. Jatiwinangun No. 27 Purwokerto"
                              class="w-full px-4 py-3 rounded-2xl border border-slate-200 bg-white text-xs sm:text-sm font-medium text-slate-800 placeholder:text-slate-400 focus:ring-2 focus:ring-[#D95D28]/20 focus:border-[#D95D28] outline-none">{{ old('address_full', $storeSettings['address_full']) }}</textarea>
                </div>

                <div>
                    <label for="store_email" class="block font-bold text-xs text-[#2D2E31] mb-2">Email Resmi Toko <span class="text-red-500">*</span></label>
                    <input type="email" id="store_email" name="email" value="{{ old('email', $storeSettings['email']) }}" required
                           class="w-full px-4 py-3 rounded-2xl border border-slate-200 bg-white text-xs sm:text-sm font-medium text-slate-800 placeholder:text-slate-400 focus:ring-2 focus:ring-[#D95D28]/20 focus:border-[#D95D28] outline-none">
                </div>

                <div>
                    <label for="store_whatsapp_number" class="block font-bold text-xs text-[#2D2E31] mb-2">WhatsApp CS Resmi (Format 628...) <span class="text-red-500">*</span></label>
                    <input type="text" id="store_whatsapp_number" name="whatsapp_number" value="{{ old('whatsapp_number', $storeSettings['whatsapp_number']) }}" required
                           placeholder="6281115488848"
                           class="w-full px-4 py-3 rounded-2xl border border-slate-200 bg-white text-xs sm:text-sm font-medium text-slate-800 placeholder:text-slate-400 focus:ring-2 focus:ring-[#D95D28]/20 focus:border-[#D95D28] outline-none">
                </div>

                <div>
                    <label for="store_phone_display" class="block font-bold text-xs text-[#2D2E31] mb-2">Format Tampilan No. Telepon / WA</label>
                    <input type="text" id="store_phone_display" name="phone_display" value="{{ old('phone_display', $storeSettings['phone_display']) }}"
                           placeholder="0811-1548-8848"
                           class="w-full px-4 py-3 rounded-2xl border border-slate-200 bg-white text-xs sm:text-sm font-medium text-slate-800 placeholder:text-slate-400 focus:ring-2 focus:ring-[#D95D28]/20 focus:border-[#D95D28] outline-none">
                </div>

                <div>
                    <label for="store_open_hours" class="block font-bold text-xs text-[#2D2E31] mb-2">Jam Operasional <span class="text-red-500">*</span></label>
                    <input type="text" id="store_open_hours" name="open_hours" value="{{ old('open_hours', $storeSettings['open_hours']) }}" required
                           placeholder="Setiap Hari 07.00 - 20.00 WIB"
                           class="w-full px-4 py-3 rounded-2xl border border-slate-200 bg-white text-xs sm:text-sm font-medium text-slate-800 placeholder:text-slate-400 focus:ring-2 focus:ring-[#D95D28]/20 focus:border-[#D95D28] outline-none">
                </div>

                <div class="sm:col-span-2">
                    <label for="store_maps_url" class="block font-bold text-xs text-[#2D2E31] mb-2">Link Google Maps Toko</label>
                    <input type="url" id="store_maps_url" name="maps_url" value="{{ old('maps_url', $storeSettings['maps_url']) }}"
                           placeholder="https://maps.google.com/?q=..."
                           class="w-full px-4 py-3 rounded-2xl border border-slate-200 bg-white text-xs sm:text-sm font-medium text-slate-800 placeholder:text-slate-400 focus:ring-2 focus:ring-[#D95D28]/20 focus:border-[#D95D28] outline-none">
                </div>

                <div>
                    <label for="store_lat" class="block font-bold text-xs text-[#2D2E31] mb-2">Latitude Toko</label>
                    <input type="text" id="store_lat" name="store_lat" value="{{ old('store_lat', $storeSettings['store_lat']) }}"
                           placeholder="-7.4243"
                           class="w-full px-4 py-3 rounded-2xl border border-slate-200 bg-white text-xs sm:text-sm font-medium text-slate-800 placeholder:text-slate-400 focus:ring-2 focus:ring-[#D95D28]/20 focus:border-[#D95D28] outline-none">
                </div>

                <div>
                    <label for="store_lng" class="block font-bold text-xs text-[#2D2E31] mb-2">Longitude Toko</label>
                    <input type="text" id="store_lng" name="store_lng" value="{{ old('store_lng', $storeSettings['store_lng']) }}"
                           placeholder="109.2391"
                           class="w-full px-4 py-3 rounded-2xl border border-slate-200 bg-white text-xs sm:text-sm font-medium text-slate-800 placeholder:text-slate-400 focus:ring-2 focus:ring-[#D95D28]/20 focus:border-[#D95D28] outline-none">
                </div>

                <div class="sm:col-span-2 p-4 rounded-2xl bg-[#F7F6F2] border border-[#E2E0D8] flex items-center justify-between gap-4">
                    <div>
                        <p class="font-bold text-xs text-[#2D2E31]">Status Toko Buka / Tutup</p>
                        <p class="text-[11px] text-[#6A6C70]">Tandai apakah toko sedang menerima pesanan dan kunjungan hari ini.</p>
                    </div>
                    <label class="inline-flex items-center gap-2 cursor-pointer shrink-0">
                        <input type="checkbox" name="store_is_open" value="1"
                               {{ old('store_is_open', $storeSettings['store_is_open']) == '1' ? 'checked' : '' }}
                               class="w-4 h-4 rounded border-slate-300 text-[#f97316] focus:ring-[#f97316]">
                        <span class="text-xs font-bold text-[#2D2E31]">Toko Buka</span>
                    </label>
                </div>

                <div>
                    <label for="lead_vet_name" class="block font-bold text-xs text-[#2D2E31] mb-2">Nama Dokter Hewan Jaga <span class="text-red-500">*</span></label>
                    <input type="text" id="lead_vet_name" name="lead_vet_name" value="{{ old('lead_vet_name', $storeSettings['lead_vet_name']) }}" required
                           placeholder="drh. Ratih Pangestika"
                           class="w-full px-4 py-3 rounded-2xl border border-slate-200 bg-white text-xs sm:text-sm font-medium text-slate-800 placeholder:text-slate-400 focus:ring-2 focus:ring-[#D95D28]/20 focus:border-[#D95D28] outline-none">
                </div>

                <div>
                    <label for="lead_vet_hours" class="block font-bold text-xs text-[#2D2E31] mb-2">Jam Praktik Dokter <span class="text-red-500">*</span></label>
                    <input type="text" id="lead_vet_hours" name="lead_vet_hours" value="{{ old('lead_vet_hours', $storeSettings['lead_vet_hours']) }}" required
                           placeholder="Praktik: 13.00 - 20.00 WIB"
                           class="w-full px-4 py-3 rounded-2xl border border-slate-200 bg-white text-xs sm:text-sm font-medium text-slate-800 placeholder:text-slate-400 focus:ring-2 focus:ring-[#D95D28]/20 focus:border-[#D95D28] outline-none">
                </div>

                <div class="sm:col-span-2">
                    <label for="hotel_rooms_list" class="block font-bold text-xs text-[#2D2E31] mb-2">Daftar & Kapasitas Kamar Hotel <span class="text-red-500">*</span></label>
                    <input type="text" id="hotel_rooms_list" name="hotel_rooms_list" value="{{ old('hotel_rooms_list', $storeSettings['hotel_rooms_list']) }}" required
                           placeholder="V-01, V-02, V-03, V-04, V-05, STD-01, STD-02, STD-03, STD-04, STD-05"
                           class="w-full px-4 py-3 rounded-2xl border border-slate-200 bg-white text-xs sm:text-sm font-medium text-slate-800 placeholder:text-slate-400 focus:ring-2 focus:ring-[#D95D28]/20 focus:border-[#D95D28] outline-none">
                    <p class="mt-1.5 text-[11px] text-slate-500">Pisahkan kode kamar dengan koma. Kode berawalan <code class="font-mono">V-</code> dihitung sebagai VIP.</p>
                </div>

                <div>
                    <label for="low_stock_threshold" class="block font-bold text-xs text-[#2D2E31] mb-2">Batas Peringatan Stok Menipis (pcs) <span class="text-red-500">*</span></label>
                    <input type="number" id="low_stock_threshold" name="low_stock_threshold" min="1" max="1000"
                           value="{{ old('low_stock_threshold', $storeSettings['low_stock_threshold']) }}" required
                           class="w-full px-4 py-3 rounded-2xl border border-slate-200 bg-white text-xs sm:text-sm font-medium text-slate-800 focus:ring-2 focus:ring-[#D95D28]/20 focus:border-[#D95D28] outline-none">
                </div>
            </div>

            <div class="pt-3 flex items-center justify-end">
                <button type="submit"
                        class="inline-flex items-center gap-2 px-6 py-3 rounded-2xl font-bold text-xs sm:text-sm text-white bg-[#D95D28] hover:bg-[#B8481A] transition-colors shadow-xs cursor-pointer">
                    <i data-lucide="save" class="w-4 h-4"></i>
                    <span>Simpan Profil & Toko</span>
                </button>
            </div>
        </form>
    </div>
@elseif($activeTab === 'payment')
    <div class="bg-[#FCFAF6] rounded-3xl p-6 sm:p-8 border border-[#E2E0D8] shadow-xs space-y-6">
        <div class="flex items-center gap-3 pb-5 border-b border-[#EAE8E1]">
            <div class="w-10 h-10 rounded-2xl bg-orange-50 text-[#D95D28] flex items-center justify-center font-bold shrink-0">
                <i data-lucide="credit-card" class="w-5 h-5"></i>
            </div>
            <div>
                <h3 class="font-bold text-base text-[#2D2E31]">Pengaturan Pembayaran</h3>
                <p class="text-xs text-[#6A6C70]">Kelola metode pembayaran aktif, gambar QRIS resmi, rekening bank manual, kode unik, dan batas unggah bukti.</p>
            </div>
        </div>

        <form action="{{ route('admin.settings.store.payment') }}" method="POST" enctype="multipart/form-data" class="space-y-6">
            @csrf
            @method('PUT')

            <div class="grid grid-cols-1 sm:grid-cols-3 gap-3">
                <label class="p-4 rounded-2xl bg-[#F7F6F2] border border-[#E2E0D8] flex items-center justify-between gap-2 cursor-pointer">
                    <span class="text-xs font-bold text-[#2D2E31]">QRIS Toko</span>
                    <input type="checkbox" name="payment_qris_enabled" value="1"
                           {{ old('payment_qris_enabled', $storeSettings['payment_qris_enabled']) == '1' ? 'checked' : '' }}
                           class="w-4 h-4 rounded border-slate-300 text-[#f97316] focus:ring-[#f97316]">
                </label>

                <label class="p-4 rounded-2xl bg-[#F7F6F2] border border-[#E2E0D8] flex items-center justify-between gap-2 cursor-pointer">
                    <span class="text-xs font-bold text-[#2D2E31]">Transfer Bank</span>
                    <input type="checkbox" name="payment_bank_enabled" value="1"
                           {{ old('payment_bank_enabled', $storeSettings['payment_bank_enabled']) == '1' ? 'checked' : '' }}
                           class="w-4 h-4 rounded border-slate-300 text-[#f97316] focus:ring-[#f97316]">
                </label>

                <label class="p-4 rounded-2xl bg-[#F7F6F2] border border-[#E2E0D8] flex items-center justify-between gap-2 cursor-pointer">
                    <span class="text-xs font-bold text-[#2D2E31]">COD / Bayar di Kasir</span>
                    <input type="checkbox" name="payment_cod_enabled" value="1"
                           {{ old('payment_cod_enabled', $storeSettings['payment_cod_enabled']) == '1' ? 'checked' : '' }}
                           class="w-4 h-4 rounded border-slate-300 text-[#f97316] focus:ring-[#f97316]">
                </label>
            </div>

            <!-- Upload & Preview QRIS -->
            <div class="p-5 rounded-2xl bg-[#F7F6F2] border border-[#E2E0D8] flex flex-col sm:flex-row items-start sm:items-center gap-5">
                @php
                    $qrisPreview = ! empty($storeSettings['payment_qris_image'])
                        ? asset($storeSettings['payment_qris_image'])
                        : asset('images/qris.jpg');
                @endphp
                <div class="w-28 h-28 rounded-2xl bg-white border border-slate-200 p-2 flex items-center justify-center shrink-0 overflow-hidden">
                    <img src="{{ $qrisPreview }}" alt="Preview QRIS Resmi" class="w-full h-full object-contain">
                </div>
                <div class="space-y-2 min-w-0 flex-1">
                    <label for="payment_qris_image" class="block font-bold text-xs text-[#2D2E31]">Unggah Gambar QRIS Resmi</label>
                    <input type="file" id="payment_qris_image" name="payment_qris_image" accept="image/jpeg,image/png,image/webp"
                           class="block w-full text-xs text-slate-600 file:mr-3 file:py-2 file:px-4 file:rounded-xl file:border-0 file:text-xs file:font-bold file:bg-orange-50 file:text-[#D95D28] hover:file:bg-orange-100 cursor-pointer">
                    <p class="text-[11px] text-slate-500">Format: JPG, PNG, atau WEBP (Maksimal 2MB).</p>
                </div>
            </div>

            <!-- Rekening Bank Manual -->
            <div class="grid grid-cols-1 sm:grid-cols-3 gap-5">
                <div>
                    <label for="payment_bank_name" class="block font-bold text-xs text-[#2D2E31] mb-2">Nama Bank</label>
                    <input type="text" id="payment_bank_name" name="payment_bank_name"
                           value="{{ old('payment_bank_name', $storeSettings['payment_bank_name']) }}"
                           placeholder="Contoh: BCA"
                           class="w-full px-4 py-3 rounded-2xl border border-slate-200 bg-white text-xs sm:text-sm font-medium text-slate-800 placeholder:text-slate-400 focus:ring-2 focus:ring-[#D95D28]/20 focus:border-[#D95D28] outline-none">
                </div>

                <div>
                    <label for="payment_bank_account_number" class="block font-bold text-xs text-[#2D2E31] mb-2">Nomor Rekening</label>
                    <input type="text" id="payment_bank_account_number" name="payment_bank_account_number"
                           value="{{ old('payment_bank_account_number', $storeSettings['payment_bank_account_number']) }}"
                           placeholder="1234567890"
                           class="w-full px-4 py-3 rounded-2xl border border-slate-200 bg-white text-xs sm:text-sm font-medium text-slate-800 placeholder:text-slate-400 focus:ring-2 focus:ring-[#D95D28]/20 focus:border-[#D95D28] outline-none">
                </div>

                <div>
                    <label for="payment_bank_account_holder" class="block font-bold text-xs text-[#2D2E31] mb-2">Atas Nama Rekening</label>
                    <input type="text" id="payment_bank_account_holder" name="payment_bank_account_holder"
                           value="{{ old('payment_bank_account_holder', $storeSettings['payment_bank_account_holder']) }}"
                           placeholder="MEOW Pet Shop n Care Purwokerto"
                           class="w-full px-4 py-3 rounded-2xl border border-slate-200 bg-white text-xs sm:text-sm font-medium text-slate-800 placeholder:text-slate-400 focus:ring-2 focus:ring-[#D95D28]/20 focus:border-[#D95D28] outline-none">
                </div>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-5 items-center">
                <div class="p-4 rounded-2xl bg-[#F7F6F2] border border-[#E2E0D8] flex items-center justify-between gap-4">
                    <div>
                        <p class="font-bold text-xs text-[#2D2E31]">Kode Unik Pembayaran</p>
                        <p class="text-[11px] text-[#6A6C70]">Tambahkan 3 digit acak (100–999) untuk memudahkan cek mutasi.</p>
                    </div>
                    <input type="checkbox" name="payment_unique_code_enabled" value="1"
                           {{ old('payment_unique_code_enabled', $storeSettings['payment_unique_code_enabled']) == '1' ? 'checked' : '' }}
                           class="w-4 h-4 rounded border-slate-300 text-[#f97316] focus:ring-[#f97316] shrink-0">
                </div>

                <div>
                    <label for="payment_proof_deadline_hours" class="block font-bold text-xs text-[#2D2E31] mb-2">Batas Waktu Unggah Bukti Bayar (Jam) <span class="text-red-500">*</span></label>
                    <input type="number" id="payment_proof_deadline_hours" name="payment_proof_deadline_hours" min="1" max="168" required
                           value="{{ old('payment_proof_deadline_hours', $storeSettings['payment_proof_deadline_hours']) }}"
                           class="w-full px-4 py-3 rounded-2xl border border-slate-200 bg-white text-xs sm:text-sm font-medium text-slate-800 focus:ring-2 focus:ring-[#D95D28]/20 focus:border-[#D95D28] outline-none">
                </div>
            </div>

            <div class="pt-3 flex items-center justify-end">
                <button type="submit"
                        class="inline-flex items-center gap-2 px-6 py-3 rounded-2xl font-bold text-xs sm:text-sm text-white bg-[#D95D28] hover:bg-[#B8481A] transition-colors shadow-xs cursor-pointer">
                    <i data-lucide="save" class="w-4 h-4"></i>
                    <span>Simpan Pengaturan Pembayaran</span>
                </button>
            </div>
        </form>
    </div>
@elseif($activeTab === 'shipping')
    <div class="bg-[#FCFAF6] rounded-3xl p-6 sm:p-8 border border-[#E2E0D8] shadow-xs space-y-6">
        <div class="flex items-center gap-3 pb-5 border-b border-[#EAE8E1]">
            <div class="w-10 h-10 rounded-2xl bg-orange-50 text-[#D95D28] flex items-center justify-center font-bold shrink-0">
                <i data-lucide="truck" class="w-5 h-5"></i>
            </div>
            <div>
                <h3 class="font-bold text-base text-[#2D2E31]">Pengiriman & Layanan</h3>
                <p class="text-xs text-[#6A6C70]">Atur metode pengiriman produk, tarif flat kurir lokal, antar-jemput anabul, dan ketentuan reservasi.</p>
            </div>
        </div>

        <form action="{{ route('admin.settings.store.shipping') }}" method="POST" class="space-y-5">
            @csrf
            @method('PUT')

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                <label class="p-4 rounded-2xl bg-[#F7F6F2] border border-[#E2E0D8] flex items-center justify-between gap-2 cursor-pointer">
                    <span class="text-xs font-bold text-[#2D2E31]">Kurir Antar Toko</span>
                    <input type="checkbox" name="shipping_courier_enabled" value="1"
                           {{ old('shipping_courier_enabled', $storeSettings['shipping_courier_enabled']) == '1' ? 'checked' : '' }}
                           class="w-4 h-4 rounded border-slate-300 text-[#f97316] focus:ring-[#f97316]">
                </label>

                <label class="p-4 rounded-2xl bg-[#F7F6F2] border border-[#E2E0D8] flex items-center justify-between gap-2 cursor-pointer">
                    <span class="text-xs font-bold text-[#2D2E31]">Ambil di Toko</span>
                    <input type="checkbox" name="shipping_pickup_enabled" value="1"
                           {{ old('shipping_pickup_enabled', $storeSettings['shipping_pickup_enabled']) == '1' ? 'checked' : '' }}
                           class="w-4 h-4 rounded border-slate-300 text-[#f97316] focus:ring-[#f97316]">
                </label>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-5">
                <div>
                    <label for="shipping_flat_fee" class="block font-bold text-xs text-[#2D2E31] mb-2">Tarif Flat Kurir Lokal (Rp) <span class="text-red-500">*</span></label>
                    <input type="number" id="shipping_flat_fee" name="shipping_flat_fee" min="0" max="1000000" required
                           value="{{ old('shipping_flat_fee', $storeSettings['shipping_flat_fee']) }}"
                           class="w-full px-4 py-3 rounded-2xl border border-slate-200 bg-white text-xs sm:text-sm font-medium text-slate-800 focus:ring-2 focus:ring-[#D95D28]/20 focus:border-[#D95D28] outline-none">
                </div>

                <div>
                    <label for="shipping_coverage_area" class="block font-bold text-xs text-[#2D2E31] mb-2">Area Cakupan Ongkir Lokal</label>
                    <input type="text" id="shipping_coverage_area" name="shipping_coverage_area"
                           value="{{ old('shipping_coverage_area', $storeSettings['shipping_coverage_area']) }}"
                           placeholder="Purwokerto Timur, Barat, Utara, Selatan..."
                           class="w-full px-4 py-3 rounded-2xl border border-slate-200 bg-white text-xs sm:text-sm font-medium text-slate-800 placeholder:text-slate-400 focus:ring-2 focus:ring-[#D95D28]/20 focus:border-[#D95D28] outline-none">
                </div>
            </div>

            <div class="p-4 rounded-2xl bg-[#F7F6F2] border border-[#E2E0D8] flex items-center justify-between gap-4">
                <div>
                    <p class="font-bold text-xs text-[#2D2E31]">Layanan Antar-Jemput Anabul</p>
                    <p class="text-[11px] text-[#6A6C70]">Aktifkan opsi penjemputan & pengantaran anabul pada halaman reservasi.</p>
                </div>
                <input type="checkbox" name="service_pickup_enabled" value="1"
                       {{ old('service_pickup_enabled', $storeSettings['service_pickup_enabled']) == '1' ? 'checked' : '' }}
                       class="w-4 h-4 rounded border-slate-300 text-[#f97316] focus:ring-[#f97316] shrink-0">
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-5">
                <div>
                    <label for="service_pickup_area" class="block font-bold text-xs text-[#2D2E31] mb-2">Area Cakupan Antar-Jemput Anabul</label>
                    <input type="text" id="service_pickup_area" name="service_pickup_area"
                           value="{{ old('service_pickup_area', $storeSettings['service_pickup_area']) }}"
                           placeholder="Area Purwokerto & sekitarnya"
                           class="w-full px-4 py-3 rounded-2xl border border-slate-200 bg-white text-xs sm:text-sm font-medium text-slate-800 placeholder:text-slate-400 focus:ring-2 focus:ring-[#D95D28]/20 focus:border-[#D95D28] outline-none">
                </div>

                <div>
                    <label for="service_pickup_fee_note" class="block font-bold text-xs text-[#2D2E31] mb-2">Catatan Estimasi Biaya Antar-Jemput</label>
                    <input type="text" id="service_pickup_fee_note" name="service_pickup_fee_note"
                           value="{{ old('service_pickup_fee_note', $storeSettings['service_pickup_fee_note']) }}"
                           class="w-full px-4 py-3 rounded-2xl border border-slate-200 bg-white text-xs sm:text-sm font-medium text-slate-800 placeholder:text-slate-400 focus:ring-2 focus:ring-[#D95D28]/20 focus:border-[#D95D28] outline-none">
                </div>
            </div>

            <div>
                <label for="booking_terms_text" class="block font-bold text-xs text-[#2D2E31] mb-2">Teks Singkat S&K Reservasi</label>
                <textarea id="booking_terms_text" name="booking_terms_text" rows="3"
                          class="w-full px-4 py-3 rounded-2xl border border-slate-200 bg-white text-xs sm:text-sm font-medium text-slate-800 placeholder:text-slate-400 focus:ring-2 focus:ring-[#D95D28]/20 focus:border-[#D95D28] outline-none">{{ old('booking_terms_text', $storeSettings['booking_terms_text']) }}</textarea>
            </div>

            <div class="pt-3 flex items-center justify-end">
                <button type="submit"
                        class="inline-flex items-center gap-2 px-6 py-3 rounded-2xl font-bold text-xs sm:text-sm text-white bg-[#D95D28] hover:bg-[#B8481A] transition-colors shadow-xs cursor-pointer">
                    <i data-lucide="save" class="w-4 h-4"></i>
                    <span>Simpan Pengiriman & Layanan</span>
                </button>
            </div>
        </form>
    </div>
@endif
