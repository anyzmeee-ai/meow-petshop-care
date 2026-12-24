<form action="{{ route('admin.content.banners.update') }}" method="POST" enctype="multipart/form-data" class="space-y-6">
    @csrf
    @method('PUT')

    <div class="bg-[#FCFAF6] rounded-3xl p-6 sm:p-7 border border-[#E2E0D8] shadow-xs space-y-5">
        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3 pb-4 border-b border-[#EAE8E1]">
            <div class="flex items-center gap-3">
                <div class="w-10 h-10 rounded-2xl bg-orange-50 text-[#D95D28] flex items-center justify-center shrink-0">
                    <i data-lucide="images" class="w-5 h-5"></i>
                </div>
                <div>
                    <h3 class="font-bold text-base text-[#2D2E31]">Hero Banner Slider Beranda</h3>
                    <p class="text-xs text-[#6A6C70]">Kelola urutan, gambar, teks alternatif, dan status aktif slide banner utama di halaman Beranda.</p>
                </div>
            </div>
            <a href="{{ route('home') }}" target="_blank" rel="noopener noreferrer"
               class="inline-flex items-center gap-1.5 text-xs font-bold text-[#D95D28] hover:underline whitespace-nowrap">
                <span>Lihat Beranda</span>
                <i data-lucide="external-link" class="w-3.5 h-3.5"></i>
            </a>
        </div>

        <div class="space-y-4">
            @foreach ($banners as $i => $slide)
                <div class="p-4 sm:p-5 rounded-2xl bg-[#F7F6F2] border border-[#E2E0D8] space-y-4">
                    <div class="flex flex-col md:flex-row gap-4">
                        <div class="w-full md:w-56 aspect-[1920/800] rounded-xl overflow-hidden border border-slate-200 shrink-0"
                             style="background-color: {{ $slide['bg_color'] }}">
                            <img src="{{ \App\Support\WebsiteContent::imageUrl($slide['image']) }}"
                                 alt="{{ $slide['alt'] }}"
                                 class="w-full h-full {{ $slide['fit'] === 'contain' ? 'object-contain' : 'object-cover' }}">
                        </div>

                        <div class="flex-1 grid grid-cols-1 sm:grid-cols-2 gap-3.5 text-xs">
                            <input type="hidden" name="banners[{{ $i }}][image]" value="{{ $slide['image'] }}">

                            <div class="sm:col-span-2">
                                <label class="block font-bold text-[#2D2E31] mb-1">Ganti Gambar Slide {{ $i + 1 }} (opsional)</label>
                                <input type="file" name="banners[{{ $i }}][image_file]" accept="image/jpeg,image/png,image/webp"
                                       class="block w-full text-xs text-slate-600 file:mr-3 file:py-1.5 file:px-3 file:rounded-xl file:border-0 file:text-xs file:font-bold file:bg-orange-50 file:text-[#D95D28] hover:file:bg-orange-100 cursor-pointer">
                            </div>

                            <div class="sm:col-span-2">
                                <label class="block font-bold text-[#2D2E31] mb-1">Teks Alternatif (Alt / SEO)</label>
                                <input type="text" name="banners[{{ $i }}][alt]" value="{{ old("banners.$i.alt", $slide['alt']) }}"
                                       class="w-full px-3.5 py-2 rounded-xl border border-slate-200 bg-white text-slate-800 focus:ring-2 focus:ring-[#D95D28]/20 focus:border-[#D95D28] outline-none">
                            </div>

                            <div>
                                <label class="block font-bold text-[#2D2E31] mb-1">Mode Gambar</label>
                                <select name="banners[{{ $i }}][fit]"
                                        class="w-full px-3.5 py-2 rounded-xl border border-slate-200 bg-white text-slate-800 focus:ring-2 focus:ring-[#D95D28]/20 focus:border-[#D95D28] outline-none">
                                    <option value="cover" {{ old("banners.$i.fit", $slide['fit']) === 'cover' ? 'selected' : '' }}>Penuh (Cover)</option>
                                    <option value="contain" {{ old("banners.$i.fit", $slide['fit']) === 'contain' ? 'selected' : '' }}>Utuh (Contain)</option>
                                </select>
                            </div>

                            <div class="grid grid-cols-2 gap-2.5">
                                <div>
                                    <label class="block font-bold text-[#2D2E31] mb-1">Urutan</label>
                                    <input type="number" name="banners[{{ $i }}][sort_order]" min="1" max="99"
                                           value="{{ old("banners.$i.sort_order", $slide['sort_order']) }}"
                                           class="w-full px-3 py-2 rounded-xl border border-slate-200 bg-white text-slate-800 focus:ring-2 focus:ring-[#D95D28]/20 focus:border-[#D95D28] outline-none">
                                </div>
                                <div>
                                    <label class="block font-bold text-[#2D2E31] mb-1">Warna Latar</label>
                                    <input type="color" name="banners[{{ $i }}][bg_color]"
                                           value="{{ old("banners.$i.bg_color", $slide['bg_color']) }}"
                                           class="w-full h-[34px] p-0.5 rounded-xl border border-slate-200 bg-white cursor-pointer">
                                </div>
                            </div>

                            <div class="sm:col-span-2 flex flex-wrap items-center justify-between gap-3 pt-1">
                                <label class="inline-flex items-center gap-2 cursor-pointer font-semibold text-[#2D2E31]">
                                    <input type="checkbox" name="banners[{{ $i }}][is_active]" value="1"
                                           {{ old("banners.$i.is_active", $slide['is_active'] ? '1' : '') == '1' ? 'checked' : '' }}
                                           class="w-4 h-4 rounded border-slate-300 text-[#f97316] focus:ring-[#f97316]">
                                    <span>Tampilkan di Beranda</span>
                                </label>

                                <label class="inline-flex items-center gap-1.5 cursor-pointer font-semibold text-rose-600">
                                    <input type="checkbox" name="banners[{{ $i }}][remove]" value="1"
                                           class="w-4 h-4 rounded border-rose-300 text-rose-600 focus:ring-rose-500">
                                    <span>Hapus slide ini</span>
                                </label>
                            </div>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
    </div>

    <!-- Tambah Slide Baru -->
    <div class="bg-[#FCFAF6] rounded-3xl p-6 sm:p-7 border border-dashed border-[#D95D28]/50 shadow-xs space-y-4">
        <div class="flex items-center gap-2.5">
            <i data-lucide="plus-circle" class="w-5 h-5 text-[#D95D28]"></i>
            <h4 class="font-bold text-sm text-[#2D2E31]">Tambah Slide Banner Baru (Opsional)</h4>
        </div>
        <p class="text-[11px] text-[#6A6C70]">Ukuran disarankan rasio <strong>1920 × 800 px</strong>. Format JPG, PNG, atau WEBP maks. 3MB.</p>

        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4 text-xs">
            <div class="sm:col-span-2">
                <label class="block font-bold text-[#2D2E31] mb-1">Unggah Gambar Baru</label>
                <input type="file" name="new_banner_file" accept="image/jpeg,image/png,image/webp"
                       class="block w-full text-xs text-slate-600 file:mr-3 file:py-1.5 file:px-3 file:rounded-xl file:border-0 file:text-xs file:font-bold file:bg-orange-50 file:text-[#D95D28] hover:file:bg-orange-100 cursor-pointer">
            </div>

            <div class="sm:col-span-2">
                <label class="block font-bold text-[#2D2E31] mb-1">Teks Alternatif</label>
                <input type="text" name="new_banner_alt" placeholder="Promo Spesial MEOW Pet Shop"
                       class="w-full px-3.5 py-2 rounded-xl border border-slate-200 bg-white text-slate-800 focus:ring-2 focus:ring-[#D95D28]/20 focus:border-[#D95D28] outline-none">
            </div>

            <div>
                <label class="block font-bold text-[#2D2E31] mb-1">Mode Gambar</label>
                <select name="new_banner_fit"
                        class="w-full px-3.5 py-2 rounded-xl border border-slate-200 bg-white text-slate-800 focus:ring-2 focus:ring-[#D95D28]/20 focus:border-[#D95D28] outline-none">
                    <option value="cover">Penuh (Cover)</option>
                    <option value="contain">Utuh (Contain)</option>
                </select>
            </div>

            <div>
                <label class="block font-bold text-[#2D2E31] mb-1">Urutan</label>
                <input type="number" name="new_banner_sort_order" min="1" max="99" value="{{ count($banners) + 1 }}"
                       class="w-full px-3.5 py-2 rounded-xl border border-slate-200 bg-white text-slate-800 focus:ring-2 focus:ring-[#D95D28]/20 focus:border-[#D95D28] outline-none">
            </div>

            <div>
                <label class="block font-bold text-[#2D2E31] mb-1">Warna Latar</label>
                <input type="color" name="new_banner_bg_color" value="#f99b21"
                       class="w-full h-[34px] p-0.5 rounded-xl border border-slate-200 bg-white cursor-pointer">
            </div>
        </div>
    </div>

    <div class="flex items-center justify-end">
        <button type="submit"
                class="inline-flex items-center gap-2 px-6 py-3 rounded-2xl font-bold text-xs sm:text-sm text-white bg-[#D95D28] hover:bg-[#B8481A] transition-colors shadow-xs cursor-pointer">
            <i data-lucide="save" class="w-4 h-4"></i>
            <span>Simpan Banner Beranda</span>
        </button>
    </div>
</form>
