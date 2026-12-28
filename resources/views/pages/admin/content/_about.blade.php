<form action="{{ route('admin.content.about.update') }}" method="POST" enctype="multipart/form-data" class="space-y-6">
    @csrf
    @method('PUT')

    <div class="p-3.5 rounded-2xl bg-amber-50/70 border border-amber-200 text-amber-900 text-xs flex items-center justify-between gap-3">
        <div class="flex items-center gap-2">
            <i data-lucide="info" class="w-4 h-4 text-amber-600 shrink-0"></i>
            <span>Seluruh bagian halaman <strong>Tentang Kami</strong> dapat diedit di bawah ini. <strong>Banner CTA bagian bawah tetap statis.</strong></span>
        </div>
        <a href="{{ route('about') }}" target="_blank" rel="noopener noreferrer"
           class="font-bold text-[#D95D28] hover:underline whitespace-nowrap shrink-0">Lihat Halaman ↗</a>
    </div>

    <!-- 1. Kisah Kami & Statistik -->
    <div class="bg-[#FCFAF6] rounded-3xl p-6 sm:p-7 border border-[#E2E0D8] shadow-xs space-y-4">
        <h3 class="font-bold text-base text-[#2D2E31] pb-3 border-b border-[#EAE8E1]">1. Kisah Kami, Statistik & Foto Utama</h3>

        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 text-xs">
            <div>
                <label class="block font-bold text-[#2D2E31] mb-1">Judul Baris 1 *</label>
                <input type="text" name="hero_title_line1" required value="{{ old('hero_title_line1', $about['hero_title_line1']) }}"
                       class="w-full px-3.5 py-2.5 rounded-xl border border-slate-200 bg-white text-slate-800 focus:ring-2 focus:ring-[#D95D28]/20 focus:border-[#D95D28] outline-none">
            </div>
            <div>
                <label class="block font-bold text-[#2D2E31] mb-1">Judul Baris 2 *</label>
                <input type="text" name="hero_title_line2" required value="{{ old('hero_title_line2', $about['hero_title_line2']) }}"
                       class="w-full px-3.5 py-2.5 rounded-xl border border-slate-200 bg-white text-slate-800 focus:ring-2 focus:ring-[#D95D28]/20 focus:border-[#D95D28] outline-none">
            </div>

            @foreach ($about['paragraphs'] as $pIdx => $paragraph)
                <div class="sm:col-span-2">
                    <label class="block font-bold text-[#2D2E31] mb-1">Paragraf {{ $pIdx + 1 }}</label>
                    <textarea name="paragraphs[{{ $pIdx }}]" rows="2"
                              class="w-full px-3.5 py-2 rounded-xl border border-slate-200 bg-white text-slate-800 focus:ring-2 focus:ring-[#D95D28]/20 focus:border-[#D95D28] outline-none">{{ old("paragraphs.$pIdx", $paragraph) }}</textarea>
                </div>
            @endforeach

            @foreach ($about['stats'] as $sIdx => $stat)
                <div class="p-4 rounded-2xl bg-[#F7F6F2] border border-[#E2E0D8] grid grid-cols-2 gap-2.5">
                    <span class="col-span-2 font-bold text-[#2D2E31]">Kartu Statistik {{ $sIdx + 1 }}</span>
                    <div>
                        <label class="block text-[11px] font-semibold text-slate-600 mb-1">Angka *</label>
                        <input type="number" name="stats[{{ $sIdx }}][target]" required min="0" value="{{ old("stats.$sIdx.target", $stat['target']) }}"
                               class="w-full px-3 py-1.5 rounded-xl border border-slate-200 bg-white text-slate-800">
                    </div>
                    <div>
                        <label class="block text-[11px] font-semibold text-slate-600 mb-1">Akhiran</label>
                        <input type="text" name="stats[{{ $sIdx }}][suffix]" value="{{ old("stats.$sIdx.suffix", $stat['suffix']) }}" placeholder="+"
                               class="w-full px-3 py-1.5 rounded-xl border border-slate-200 bg-white text-slate-800">
                    </div>
                    <div class="col-span-2">
                        <label class="block text-[11px] font-semibold text-slate-600 mb-1">Judul *</label>
                        <input type="text" name="stats[{{ $sIdx }}][label]" required value="{{ old("stats.$sIdx.label", $stat['label']) }}"
                               class="w-full px-3 py-1.5 rounded-xl border border-slate-200 bg-white text-slate-800">
                    </div>
                    <div class="col-span-2">
                        <label class="block text-[11px] font-semibold text-slate-600 mb-1">Subjudul</label>
                        <input type="text" name="stats[{{ $sIdx }}][subtitle]" value="{{ old("stats.$sIdx.subtitle", $stat['subtitle']) }}"
                               class="w-full px-3 py-1.5 rounded-xl border border-slate-200 bg-white text-slate-800">
                    </div>
                </div>
            @endforeach

            <div class="sm:col-span-2 p-4 rounded-2xl bg-[#F7F6F2] border border-[#E2E0D8] flex flex-col sm:flex-row gap-4 items-start sm:items-center">
                <img src="{{ \App\Support\WebsiteContent::imageUrl($about['hero_image'], 'images/hero-pets.jpg') }}"
                     alt="Foto utama Tentang Kami" class="w-28 h-24 rounded-xl object-cover border border-slate-200 shrink-0">
                <div class="flex-1 grid grid-cols-1 sm:grid-cols-2 gap-3 w-full">
                    <input type="hidden" name="hero_image" value="{{ $about['hero_image'] }}">
                    <div class="sm:col-span-2">
                        <label class="block font-bold text-[#2D2E31] mb-1">Ganti Foto Utama (JPG/PNG/WEBP maks. 3MB)</label>
                        <input type="file" name="hero_image_file" accept="image/jpeg,image/png,image/webp"
                               class="block w-full text-xs text-slate-600 file:mr-3 file:py-1.5 file:px-3 file:rounded-xl file:border-0 file:text-xs file:font-bold file:bg-orange-50 file:text-[#D95D28] hover:file:bg-orange-100 cursor-pointer">
                    </div>
                    <div>
                        <label class="block font-bold text-[#2D2E31] mb-1">Judul Badge Foto *</label>
                        <input type="text" name="hero_badge_title" required value="{{ old('hero_badge_title', $about['hero_badge_title']) }}"
                               class="w-full px-3 py-1.5 rounded-xl border border-slate-200 bg-white text-slate-800">
                    </div>
                    <div>
                        <label class="block font-bold text-[#2D2E31] mb-1">Subjudul Badge Foto</label>
                        <input type="text" name="hero_badge_subtitle" value="{{ old('hero_badge_subtitle', $about['hero_badge_subtitle']) }}"
                               class="w-full px-3 py-1.5 rounded-xl border border-slate-200 bg-white text-slate-800">
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- 2. Visi & Misi -->
    <div class="bg-[#FCFAF6] rounded-3xl p-6 sm:p-7 border border-[#E2E0D8] shadow-xs space-y-4">
        <h3 class="font-bold text-base text-[#2D2E31] pb-3 border-b border-[#EAE8E1]">2. Visi & Misi</h3>

        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 text-xs">
            <div>
                <label class="block font-bold text-[#2D2E31] mb-1">Judul Section *</label>
                <input type="text" name="vision_mission_title" required value="{{ old('vision_mission_title', $about['vision_mission_title']) }}"
                       class="w-full px-3.5 py-2 rounded-xl border border-slate-200 bg-white text-slate-800">
            </div>
            <div>
                <label class="block font-bold text-[#2D2E31] mb-1">Subjudul Section</label>
                <input type="text" name="vision_mission_subtitle" value="{{ old('vision_mission_subtitle', $about['vision_mission_subtitle']) }}"
                       class="w-full px-3.5 py-2 rounded-xl border border-slate-200 bg-white text-slate-800">
            </div>

            <div class="p-4 rounded-2xl bg-[#F7F6F2] border border-[#E2E0D8] space-y-3">
                <p class="font-bold text-[#2D2E31]">Kartu Visi</p>
                <input type="text" name="vision_label" required value="{{ old('vision_label', $about['vision_label']) }}" placeholder="Label kecil (mis. VISI MEOW)"
                       class="w-full px-3 py-1.5 rounded-xl border border-slate-200 bg-white text-slate-800">
                <input type="text" name="vision_title" required value="{{ old('vision_title', $about['vision_title']) }}" placeholder="Judul visi"
                       class="w-full px-3 py-1.5 rounded-xl border border-slate-200 bg-white text-slate-800">
                <textarea name="vision_body" rows="3" required
                          class="w-full px-3 py-1.5 rounded-xl border border-slate-200 bg-white text-slate-800">{{ old('vision_body', $about['vision_body']) }}</textarea>
                <input type="text" name="vision_footer" value="{{ old('vision_footer', $about['vision_footer']) }}" placeholder="Teks catatan bawah"
                       class="w-full px-3 py-1.5 rounded-xl border border-slate-200 bg-white text-slate-800">
            </div>

            <div class="p-4 rounded-2xl bg-[#F7F6F2] border border-[#E2E0D8] space-y-3">
                <p class="font-bold text-[#2D2E31]">Kartu Misi</p>
                <input type="text" name="mission_label" required value="{{ old('mission_label', $about['mission_label']) }}" placeholder="Label kecil (mis. MISI MEOW)"
                       class="w-full px-3 py-1.5 rounded-xl border border-slate-200 bg-white text-slate-800">
                <input type="text" name="mission_title" required value="{{ old('mission_title', $about['mission_title']) }}" placeholder="Judul misi"
                       class="w-full px-3 py-1.5 rounded-xl border border-slate-200 bg-white text-slate-800">
                @foreach ($about['mission_items'] as $mIdx => $mItem)
                    <input type="text" name="mission_items[{{ $mIdx }}]" value="{{ old("mission_items.$mIdx", $mItem) }}"
                           placeholder="Poin misi {{ $mIdx + 1 }}"
                           class="w-full px-3 py-1.5 rounded-xl border border-slate-200 bg-white text-slate-800">
                @endforeach
            </div>
        </div>
    </div>

    <!-- 3. Nilai Utama -->
    <div class="bg-[#FCFAF6] rounded-3xl p-6 sm:p-7 border border-[#E2E0D8] shadow-xs space-y-4">
        <h3 class="font-bold text-base text-[#2D2E31] pb-3 border-b border-[#EAE8E1]">3. Nilai Utama (Core Values)</h3>

        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 text-xs">
            <div>
                <label class="block font-bold text-[#2D2E31] mb-1">Judul Section *</label>
                <input type="text" name="values_title" required value="{{ old('values_title', $about['values_title']) }}"
                       class="w-full px-3.5 py-2 rounded-xl border border-slate-200 bg-white text-slate-800">
            </div>
            <div>
                <label class="block font-bold text-[#2D2E31] mb-1">Subjudul Section</label>
                <input type="text" name="values_subtitle" value="{{ old('values_subtitle', $about['values_subtitle']) }}"
                       class="w-full px-3.5 py-2 rounded-xl border border-slate-200 bg-white text-slate-800">
            </div>

            @foreach ($about['values'] as $vIdx => $val)
                <div class="p-4 rounded-2xl bg-[#F7F6F2] border border-[#E2E0D8] space-y-2.5">
                    <div class="flex items-center justify-between gap-2">
                        <span class="font-bold text-[#2D2E31]">Nilai {{ $vIdx + 1 }}</span>
                        <select name="values[{{ $vIdx }}][icon]"
                                class="px-2.5 py-1 rounded-lg border border-slate-200 bg-white text-[11px] text-slate-700">
                            @foreach ($iconOptions as $iconOpt)
                                <option value="{{ $iconOpt }}" {{ old("values.$vIdx.icon", $val['icon']) === $iconOpt ? 'selected' : '' }}>{{ $iconOpt }}</option>
                            @endforeach
                        </select>
                    </div>
                    <input type="text" name="values[{{ $vIdx }}][title]" required value="{{ old("values.$vIdx.title", $val['title']) }}"
                           class="w-full px-3 py-1.5 rounded-xl border border-slate-200 bg-white text-slate-800">
                    <textarea name="values[{{ $vIdx }}][description]" rows="2" required
                              class="w-full px-3 py-1.5 rounded-xl border border-slate-200 bg-white text-slate-800">{{ old("values.$vIdx.description", $val['description']) }}</textarea>
                </div>
            @endforeach
        </div>
    </div>

    <!-- 4. Tim Dokter & Ahli -->
    <div class="bg-[#FCFAF6] rounded-3xl p-6 sm:p-7 border border-[#E2E0D8] shadow-xs space-y-4">
        <div class="flex flex-wrap items-center justify-between gap-2 pb-3 border-b border-[#EAE8E1]">
            <h3 class="font-bold text-base text-[#2D2E31]">4. Tim Dokter &amp; Staf Ahli</h3>
            <button type="button"
                    id="add-team-member-btn"
                    onclick="addTeamMemberCard()"
                    class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-xl bg-orange-50 hover:bg-orange-100 text-[#D95D28] border border-orange-200 text-xs font-bold transition-colors cursor-pointer">
                <i data-lucide="plus" class="w-3.5 h-3.5"></i>
                <span>Tambah Anggota</span>
            </button>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 text-xs">
            <div>
                <label class="block font-bold text-[#2D2E31] mb-1">Judul Section *</label>
                <input type="text" name="team_title" required value="{{ old('team_title', $about['team_title']) }}"
                       class="w-full px-3.5 py-2 rounded-xl border border-slate-200 bg-white text-slate-800">
            </div>
            <div>
                <label class="block font-bold text-[#2D2E31] mb-1">Subjudul Section</label>
                <input type="text" name="team_subtitle" value="{{ old('team_subtitle', $about['team_subtitle']) }}"
                       class="w-full px-3.5 py-2 rounded-xl border border-slate-200 bg-white text-slate-800">
            </div>

            <div id="team-members-list" data-next-index="{{ count($about['team']) }}" class="sm:col-span-2 space-y-3">
                @foreach ($about['team'] as $tIdx => $member)
                    <div class="team-member-card p-4 rounded-2xl bg-[#F7F6F2] border border-[#E2E0D8] flex flex-col sm:flex-row gap-4">
                        <img src="{{ \App\Support\WebsiteContent::imageUrl($member['image'], 'images/avatar-risa.jpg') }}"
                             alt="{{ $member['name'] }}" class="w-24 h-24 rounded-xl object-cover object-top border border-slate-200 shrink-0">
                        <div class="flex-1 grid grid-cols-1 sm:grid-cols-3 gap-2.5">
                            <input type="hidden" name="team[{{ $tIdx }}][image]" value="{{ $member['image'] }}">
                            <input type="text" name="team[{{ $tIdx }}][name]" required value="{{ old("team.$tIdx.name", $member['name']) }}" placeholder="Nama *"
                                   class="px-3 py-1.5 rounded-xl border border-slate-200 bg-white text-slate-800">
                            <input type="text" name="team[{{ $tIdx }}][badge]" value="{{ old("team.$tIdx.badge", $member['badge']) }}" placeholder="Badge (mis. Head Groomer)"
                                   class="px-3 py-1.5 rounded-xl border border-slate-200 bg-white text-slate-800">
                            <input type="text" name="team[{{ $tIdx }}][role]" value="{{ old("team.$tIdx.role", $member['role']) }}" placeholder="Jabatan"
                                   class="px-3 py-1.5 rounded-xl border border-slate-200 bg-white text-slate-800">
                            <textarea name="team[{{ $tIdx }}][bio]" rows="2" placeholder="Profil singkat"
                                      class="sm:col-span-3 px-3 py-1.5 rounded-xl border border-slate-200 bg-white text-slate-800">{{ old("team.$tIdx.bio", $member['bio']) }}</textarea>
                            <div class="sm:col-span-3 flex flex-wrap items-center justify-between gap-2">
                                <input type="file" name="team[{{ $tIdx }}][image_file]" accept="image/jpeg,image/png,image/webp"
                                       class="text-[11px] text-slate-600 file:mr-2 file:py-1 file:px-2.5 file:rounded-lg file:border-0 file:text-[11px] file:font-bold file:bg-orange-50 file:text-[#D95D28] cursor-pointer min-w-0">
                                <button type="button"
                                        onclick="removeTeamMemberCard(this)"
                                        class="team-remove-btn inline-flex items-center gap-1 px-2.5 py-1 rounded-lg bg-rose-50 hover:bg-rose-100 text-rose-600 border border-rose-200 text-[11px] font-bold transition-colors cursor-pointer">
                                    <i data-lucide="trash-2" class="w-3.5 h-3.5"></i>
                                    <span>Hapus</span>
                                </button>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
            <p class="sm:col-span-2 text-[11px] text-[#6A6C70]">
                Minimal 1 dan maksimal 12 anggota. Setelah menambah atau menghapus, klik <strong>Simpan Halaman Tentang Kami</strong> di bawah untuk menyimpan perubahan.
            </p>
        </div>

        <template id="team-member-template">
            <div class="team-member-card p-4 rounded-2xl bg-[#F7F6F2] border border-[#E2E0D8] flex flex-col sm:flex-row gap-4">
                <img src="{{ asset('images/avatar-risa.jpg') }}"
                     alt="Foto anggota baru" class="w-24 h-24 rounded-xl object-cover object-top border border-slate-200 shrink-0">
                <div class="flex-1 grid grid-cols-1 sm:grid-cols-3 gap-2.5">
                    <input type="hidden" name="team[__INDEX__][image]" value="images/avatar-risa.jpg">
                    <input type="text" name="team[__INDEX__][name]" required placeholder="Nama *"
                           class="px-3 py-1.5 rounded-xl border border-slate-200 bg-white text-slate-800">
                    <input type="text" name="team[__INDEX__][badge]" placeholder="Badge (mis. Dokter Hewan)"
                           class="px-3 py-1.5 rounded-xl border border-slate-200 bg-white text-slate-800">
                    <input type="text" name="team[__INDEX__][role]" placeholder="Jabatan"
                           class="px-3 py-1.5 rounded-xl border border-slate-200 bg-white text-slate-800">
                    <textarea name="team[__INDEX__][bio]" rows="2" placeholder="Profil singkat"
                              class="sm:col-span-3 px-3 py-1.5 rounded-xl border border-slate-200 bg-white text-slate-800"></textarea>
                    <div class="sm:col-span-3 flex flex-wrap items-center justify-between gap-2">
                        <input type="file" name="team[__INDEX__][image_file]" accept="image/jpeg,image/png,image/webp"
                               class="text-[11px] text-slate-600 file:mr-2 file:py-1 file:px-2.5 file:rounded-lg file:border-0 file:text-[11px] file:font-bold file:bg-orange-50 file:text-[#D95D28] cursor-pointer min-w-0">
                        <button type="button"
                                onclick="removeTeamMemberCard(this)"
                                class="team-remove-btn inline-flex items-center gap-1 px-2.5 py-1 rounded-lg bg-rose-50 hover:bg-rose-100 text-rose-600 border border-rose-200 text-[11px] font-bold transition-colors cursor-pointer">
                            <i data-lucide="trash-2" class="w-3.5 h-3.5"></i>
                            <span>Hapus</span>
                        </button>
                    </div>
                </div>
            </div>
        </template>
    </div>

    <script>
        function syncTeamMemberControls() {
            const list = document.getElementById('team-members-list');
            if (!list) return;
            const cards = list.querySelectorAll('.team-member-card');
            cards.forEach(card => {
                const btn = card.querySelector('.team-remove-btn');
                if (btn) {
                    const disabled = cards.length <= 1;
                    btn.classList.toggle('hidden', disabled);
                }
            });
            const addBtn = document.getElementById('add-team-member-btn');
            if (addBtn) {
                addBtn.disabled = cards.length >= 12;
                addBtn.classList.toggle('opacity-50', cards.length >= 12);
                addBtn.classList.toggle('cursor-not-allowed', cards.length >= 12);
            }
        }

        function addTeamMemberCard() {
            const list = document.getElementById('team-members-list');
            const template = document.getElementById('team-member-template');
            if (!list || !template) return;

            if (list.querySelectorAll('.team-member-card').length >= 12) {
                window.adminAlert({
                    title: 'Batas Anggota Tercapai',
                    message: 'Maksimal 12 anggota tim yang dapat ditambahkan.',
                    okText: 'Mengerti',
                    variant: 'warning',
                });
                return;
            }

            const nextIndex = parseInt(list.dataset.nextIndex || '0', 10);
            list.dataset.nextIndex = String(nextIndex + 1);

            const html = template.innerHTML.replace(/__INDEX__/g, String(nextIndex));
            const wrapper = document.createElement('div');
            wrapper.innerHTML = html.trim();
            const card = wrapper.firstElementChild;
            if (!card) return;

            list.appendChild(card);
            if (window.createLucideIcons) window.createLucideIcons();
            syncTeamMemberControls();

            const nameInput = card.querySelector('input[name$="[name]"]');
            if (nameInput) nameInput.focus();
        }

        function removeTeamMemberCard(btn) {
            const list = document.getElementById('team-members-list');
            const card = btn ? btn.closest('.team-member-card') : null;
            if (!list || !card) return;

            if (list.querySelectorAll('.team-member-card').length <= 1) {
                window.adminAlert({
                    title: 'Tidak Dapat Menghapus',
                    message: 'Minimal harus ada 1 anggota tim yang tersisa.',
                    okText: 'Mengerti',
                    variant: 'warning',
                });
                return;
            }

            card.remove();
            syncTeamMemberControls();
        }

        document.addEventListener('DOMContentLoaded', syncTeamMemberControls);
    </script>

    <!-- 5. Galeri Fasilitas -->
    <div class="bg-[#FCFAF6] rounded-3xl p-6 sm:p-7 border border-[#E2E0D8] shadow-xs space-y-4">
        <h3 class="font-bold text-base text-[#2D2E31] pb-3 border-b border-[#EAE8E1]">5. Galeri Fasilitas</h3>

        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 text-xs">
            <div>
                <label class="block font-bold text-[#2D2E31] mb-1">Judul Section *</label>
                <input type="text" name="gallery_title" required value="{{ old('gallery_title', $about['gallery_title']) }}"
                       class="w-full px-3.5 py-2 rounded-xl border border-slate-200 bg-white text-slate-800">
            </div>
            <div>
                <label class="block font-bold text-[#2D2E31] mb-1">Subjudul Section</label>
                <input type="text" name="gallery_subtitle" value="{{ old('gallery_subtitle', $about['gallery_subtitle']) }}"
                       class="w-full px-3.5 py-2 rounded-xl border border-slate-200 bg-white text-slate-800">
            </div>

            @foreach ($about['gallery'] as $gIdx => $photo)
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
                    <input type="text" name="gallery[{{ $gIdx }}][subtitle]" value="{{ old("gallery.$gIdx.subtitle", $photo['subtitle']) }}" placeholder="Keterangan singkat"
                           class="w-full px-3 py-1.5 rounded-xl border border-slate-200 bg-white text-slate-800">
                </div>
            @endforeach
        </div>
    </div>

    <div class="flex items-center justify-end">
        <button type="submit"
                class="inline-flex items-center gap-2 px-6 py-3 rounded-2xl font-bold text-xs sm:text-sm text-white bg-[#D95D28] hover:bg-[#B8481A] transition-colors shadow-xs cursor-pointer">
            <i data-lucide="save" class="w-4 h-4"></i>
            <span>Simpan Halaman Tentang Kami</span>
        </button>
    </div>
</form>
