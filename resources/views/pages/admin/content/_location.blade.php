<form action="{{ route('admin.content.location.update') }}" method="POST" enctype="multipart/form-data" class="space-y-6">
    @csrf
    @method('PUT')

    <div class="p-3.5 rounded-2xl bg-sky-50/70 border border-sky-200 text-sky-900 text-xs flex items-center justify-between gap-3">
        <div class="flex items-center gap-2">
            <i data-lucide="info" class="w-4 h-4 text-sky-600 shrink-0"></i>
            <span>Alamat toko, jam operasional, dan nomor WhatsApp ditarik otomatis dari <strong>Pengaturan → Profil & Toko</strong> agar tetap konsisten.</span>
        </div>
        <a href="{{ route('location') }}" target="_blank" rel="noopener noreferrer"
           class="font-bold text-[#D95D28] hover:underline whitespace-nowrap shrink-0">Lihat Halaman ↗</a>
    </div>

    <!-- 1. Header Halaman -->
    <div class="bg-[#FCFAF6] rounded-3xl p-6 sm:p-7 border border-[#E2E0D8] shadow-xs space-y-4">
        <h3 class="font-bold text-base text-[#2D2E31] pb-3 border-b border-[#EAE8E1]">1. Header Halaman Lokasi</h3>

        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 text-xs">
            <div>
                <label class="block font-bold text-[#2D2E31] mb-1">Judul Utama *</label>
                <input type="text" name="hero_title" required value="{{ old('hero_title', $location['hero_title']) }}"
                       class="w-full px-3.5 py-2.5 rounded-xl border border-slate-200 bg-white text-slate-800">
            </div>
            <div>
                <label class="block font-bold text-[#2D2E31] mb-1">Teks Highlight Oranye *</label>
                <input type="text" name="hero_highlight" required value="{{ old('hero_highlight', $location['hero_highlight']) }}"
                       class="w-full px-3.5 py-2.5 rounded-xl border border-slate-200 bg-white text-slate-800">
            </div>
            <div class="sm:col-span-2">
                <label class="block font-bold text-[#2D2E31] mb-1">Deskripsi Singkat *</label>
                <textarea name="hero_description" rows="2" required
                          class="w-full px-3.5 py-2 rounded-xl border border-slate-200 bg-white text-slate-800">{{ old('hero_description', $location['hero_description']) }}</textarea>
            </div>
        </div>
    </div>

    <!-- 2. Fasilitas Toko & Peta Google Maps -->
    <div class="bg-[#FCFAF6] rounded-3xl p-6 sm:p-7 border border-[#E2E0D8] shadow-xs space-y-4">
        <h3 class="font-bold text-base text-[#2D2E31] pb-3 border-b border-[#EAE8E1]">2. Fasilitas Toko & Peta Google Maps</h3>

        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 text-xs">
            <div>
                <label class="block font-bold text-[#2D2E31] mb-1">Label Kecil Kartu Fasilitas</label>
                <input type="text" name="facilities_eyebrow" value="{{ old('facilities_eyebrow', $location['facilities_eyebrow']) }}"
                       class="w-full px-3.5 py-2 rounded-xl border border-slate-200 bg-white text-slate-800">
            </div>
            <div>
                <label class="block font-bold text-[#2D2E31] mb-1">Judul Kartu Fasilitas *</label>
                <input type="text" name="facilities_title" required value="{{ old('facilities_title', $location['facilities_title']) }}"
                       class="w-full px-3.5 py-2 rounded-xl border border-slate-200 bg-white text-slate-800">
            </div>

            <div class="sm:col-span-2 grid grid-cols-1 sm:grid-cols-2 gap-2.5">
                @foreach ($location['facilities_items'] as $fIdx => $fItem)
                    <input type="text" name="facilities_items[{{ $fIdx }}]" value="{{ old("facilities_items.$fIdx", $fItem) }}"
                           placeholder="Fasilitas {{ $fIdx + 1 }}"
                           class="w-full px-3.5 py-2 rounded-xl border border-slate-200 bg-white text-slate-800">
                @endforeach
            </div>

            <div class="sm:col-span-2">
                <label class="block font-bold text-[#2D2E31] mb-1">URL / Kode Embed Peta Google Maps *</label>
                <input type="text" name="map_embed_url" required value="{{ old('map_embed_url', $location['map_embed_url']) }}"
                       placeholder="Tempel link Google Maps (/maps/place/...) atau kode <iframe> dari Share → Embed a map"
                       class="w-full px-3.5 py-2 rounded-xl border border-slate-200 bg-white text-slate-800">
                <p class="mt-1 text-[11px] text-slate-500">Link Google Maps biasa akan otomatis dikonversi menjadi format embed agar tampil di halaman Lokasi. Hindari link pendek <code class="font-mono">maps.app.goo.gl</code>.</p>
            </div>
            <div class="sm:col-span-2">
                <label class="block font-bold text-[#2D2E31] mb-1">URL Tombol "Open in Maps" *</label>
                <input type="url" name="map_link_url" required value="{{ old('map_link_url', $location['map_link_url']) }}"
                       placeholder="https://maps.google.com/?q=..."
                       class="w-full px-3.5 py-2 rounded-xl border border-slate-200 bg-white text-slate-800">
            </div>
        </div>
    </div>

    <!-- 3. Area Jangkauan Delivery -->
    <div class="bg-[#FCFAF6] rounded-3xl p-6 sm:p-7 border border-[#E2E0D8] shadow-xs space-y-4">
        <h3 class="font-bold text-base text-[#2D2E31] pb-3 border-b border-[#EAE8E1]">3. Area Jangkauan Delivery</h3>

        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 text-xs">
            <div>
                <label class="block font-bold text-[#2D2E31] mb-1">Judul Section *</label>
                <input type="text" name="delivery_title" required value="{{ old('delivery_title', $location['delivery_title']) }}"
                       class="w-full px-3.5 py-2 rounded-xl border border-slate-200 bg-white text-slate-800">
            </div>
            <div>
                <label class="block font-bold text-[#2D2E31] mb-1">Subjudul Section</label>
                <input type="text" name="delivery_subtitle" value="{{ old('delivery_subtitle', $location['delivery_subtitle']) }}"
                       class="w-full px-3.5 py-2 rounded-xl border border-slate-200 bg-white text-slate-800">
            </div>

            @foreach ($location['delivery_areas'] as $aIdx => $area)
                <div class="p-4 rounded-2xl bg-[#F7F6F2] border border-[#E2E0D8] space-y-2.5">
                    <span class="font-bold text-[#2D2E31]">Area {{ sprintf('%02d', $aIdx + 1) }}</span>
                    <input type="text" name="delivery_areas[{{ $aIdx }}][name]" required value="{{ old("delivery_areas.$aIdx.name", $area['name']) }}" placeholder="Nama area"
                           class="w-full px-3 py-1.5 rounded-xl border border-slate-200 bg-white text-slate-800">
                    <textarea name="delivery_areas[{{ $aIdx }}][coverage]" rows="2" required placeholder="Daftar kelurahan/kecamatan"
                              class="w-full px-3 py-1.5 rounded-xl border border-slate-200 bg-white text-slate-800">{{ old("delivery_areas.$aIdx.coverage", $area['coverage']) }}</textarea>
                    <input type="text" name="delivery_areas[{{ $aIdx }}][estimate]" value="{{ old("delivery_areas.$aIdx.estimate", $area['estimate']) }}" placeholder="Estimasi tiba"
                           class="w-full px-3 py-1.5 rounded-xl border border-slate-200 bg-white text-slate-800">
                </div>
            @endforeach
        </div>
    </div>

    <!-- 4. Galeri Foto Toko -->
    <div class="bg-[#FCFAF6] rounded-3xl p-6 sm:p-7 border border-[#E2E0D8] shadow-xs space-y-4">
        <h3 class="font-bold text-base text-[#2D2E31] pb-3 border-b border-[#EAE8E1]">4. Foto Bangunan & Interior Toko</h3>

        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 text-xs">
            <div>
                <label class="block font-bold text-[#2D2E31] mb-1">Judul Section *</label>
                <input type="text" name="gallery_title" required value="{{ old('gallery_title', $location['gallery_title']) }}"
                       class="w-full px-3.5 py-2 rounded-xl border border-slate-200 bg-white text-slate-800">
            </div>
            <div>
                <label class="block font-bold text-[#2D2E31] mb-1">Subjudul Section</label>
                <input type="text" name="gallery_subtitle" value="{{ old('gallery_subtitle', $location['gallery_subtitle']) }}"
                       class="w-full px-3.5 py-2 rounded-xl border border-slate-200 bg-white text-slate-800">
            </div>

            @foreach ($location['gallery'] as $gIdx => $photo)
                <div class="p-4 rounded-2xl bg-[#F7F6F2] border border-[#E2E0D8] space-y-2.5">
                    <div class="flex items-center gap-3">
                        <img src="{{ \App\Support\WebsiteContent::imageUrl($photo['image']) }}"
                             alt="{{ $photo['title'] }}" class="w-20 h-16 rounded-xl object-cover border border-slate-200 shrink-0">
                        <input type="hidden" name="gallery[{{ $gIdx }}][image]" value="{{ $photo['image'] }}">
                        <input type="file" name="gallery[{{ $gIdx }}][image_file]" accept="image/jpeg,image/png,image/webp"
                               class="text-[11px] text-slate-600 file:mr-2 file:py-1 file:px-2.5 file:rounded-lg file:border-0 file:text-[11px] file:font-bold file:bg-orange-50 file:text-[#D95D28] cursor-pointer min-w-0">
                    </div>
                    <input type="text" name="gallery[{{ $gIdx }}][title]" required value="{{ old("gallery.$gIdx.title", $photo['title']) }}" placeholder="Judul foto"
                           class="w-full px-3 py-1.5 rounded-xl border border-slate-200 bg-white text-slate-800">
                    <input type="text" name="gallery[{{ $gIdx }}][subtitle]" value="{{ old("gallery.$gIdx.subtitle", $photo['subtitle']) }}" placeholder="Subjudul foto"
                           class="w-full px-3 py-1.5 rounded-xl border border-slate-200 bg-white text-slate-800">
                </div>
            @endforeach
        </div>
    </div>

    <!-- 5. Teks Banner Bawah -->
    <div class="bg-[#FCFAF6] rounded-3xl p-6 sm:p-7 border border-[#E2E0D8] shadow-xs space-y-4">
        <h3 class="font-bold text-base text-[#2D2E31] pb-3 border-b border-[#EAE8E1]">5. Teks Banner WhatsApp Bawah</h3>

        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 text-xs">
            <div class="sm:col-span-2">
                <label class="block font-bold text-[#2D2E31] mb-1">Judul Banner *</label>
                <input type="text" name="cta_title" required value="{{ old('cta_title', $location['cta_title']) }}"
                       class="w-full px-3.5 py-2 rounded-xl border border-slate-200 bg-white text-slate-800">
            </div>
            <div class="sm:col-span-2">
                <label class="block font-bold text-[#2D2E31] mb-1">Deskripsi</label>
                <textarea name="cta_description" rows="2"
                          class="w-full px-3.5 py-2 rounded-xl border border-slate-200 bg-white text-slate-800">{{ old('cta_description', $location['cta_description']) }}</textarea>
            </div>
            <div class="sm:col-span-2">
                <label class="block font-bold text-[#2D2E31] mb-1">Teks Tombol WhatsApp *</label>
                <input type="text" name="cta_button_label" required value="{{ old('cta_button_label', $location['cta_button_label']) }}"
                       class="w-full px-3.5 py-2 rounded-xl border border-slate-200 bg-white text-slate-800">
            </div>
        </div>
    </div>

    <div class="flex items-center justify-end">
        <button type="submit"
                class="inline-flex items-center gap-2 px-6 py-3 rounded-2xl font-bold text-xs sm:text-sm text-white bg-[#D95D28] hover:bg-[#B8481A] transition-colors shadow-xs cursor-pointer">
            <i data-lucide="save" class="w-4 h-4"></i>
            <span>Simpan Halaman Lokasi</span>
        </button>
    </div>
</form>
