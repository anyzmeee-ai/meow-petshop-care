@extends('layouts.admin')

@section('title', 'Kelola Blog & Edukasi Anabul')
@section('page_title', 'Artikel Blog')
@section('page_subtitle', 'Tulis, kelola, dan publikasikan tips kesehatan, panduan nutrisi, dan edukasi dokter hewan.')

@section('content')
<div class="space-y-6">

    <!-- Validation Errors Notification -->
    @if($errors->any())
    <div class="p-4 rounded-2xl bg-red-50 border border-red-200 text-red-800 shadow-xs space-y-1">
        <div class="flex items-center gap-2 font-bold text-xs sm:text-sm">
            <i data-lucide="alert-circle" class="w-4 h-4 text-red-600"></i>
            <span>Ada kesalahan pada pengisian formulir artikel:</span>
        </div>
        <ul class="list-disc list-inside text-xs text-red-700 pl-2">
            @foreach($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
    @endif

    <!-- 4 Quick Stat Cards -->
    <div class="grid grid-cols-2 lg:grid-cols-4 gap-3 sm:gap-4">
        <div class="bg-white rounded-2xl sm:rounded-3xl p-3.5 sm:p-5 border border-stone-200/90 shadow-xs flex items-start sm:items-center justify-between gap-2 group hover:shadow-md transition-all">
            <div class="min-w-0">
                <span class="text-[10px] sm:text-[11px] font-bold text-stone-500 uppercase tracking-wider leading-tight block">Total Artikel</span>
                <span class="text-xl sm:text-2xl font-black text-[#131b2e] mt-1 block">{{ $totalPosts }}</span>
                <span class="text-[10px] sm:text-[11px] text-stone-500 font-medium leading-snug block">Terdaftar di sistem</span>
            </div>
            <div class="w-8 h-8 sm:w-10 sm:h-10 rounded-xl sm:rounded-2xl bg-stone-100 text-stone-600 flex items-center justify-center shrink-0 border border-stone-200/60 group-hover:bg-orange-50 group-hover:text-[#f97316] group-hover:border-orange-200 transition-colors">
                <i data-lucide="file-text" class="w-4 h-4 sm:w-5 sm:h-5"></i>
            </div>
        </div>

        <div class="bg-white rounded-2xl sm:rounded-3xl p-3.5 sm:p-5 border border-stone-200/90 shadow-xs flex items-start sm:items-center justify-between gap-2 group hover:shadow-md transition-all">
            <div class="min-w-0">
                <span class="text-[10px] sm:text-[11px] font-bold text-stone-500 uppercase tracking-wider leading-tight block">Artikel Terbit</span>
                <span class="text-xl sm:text-2xl font-black text-[#131b2e] mt-1 block">{{ $publishedCount }}</span>
                <span class="text-[10px] sm:text-[11px] text-stone-500 font-medium leading-snug block">Tayang di website</span>
            </div>
            <div class="w-8 h-8 sm:w-10 sm:h-10 rounded-xl sm:rounded-2xl bg-stone-100 text-stone-600 flex items-center justify-center shrink-0 border border-stone-200/60 group-hover:bg-orange-50 group-hover:text-[#f97316] group-hover:border-orange-200 transition-colors">
                <i data-lucide="check-circle-2" class="w-4 h-4 sm:w-5 sm:h-5"></i>
            </div>
        </div>

        <div class="bg-white rounded-2xl sm:rounded-3xl p-3.5 sm:p-5 border border-stone-200/90 shadow-xs flex items-start sm:items-center justify-between gap-2 group hover:shadow-md transition-all">
            <div class="min-w-0">
                <span class="text-[10px] sm:text-[11px] font-bold text-stone-500 uppercase tracking-wider leading-tight block">Draf Artikel</span>
                <span class="text-xl sm:text-2xl font-black text-[#131b2e] mt-1 block">{{ $draftCount }}</span>
                <span class="text-[10px] sm:text-[11px] text-stone-500 font-medium leading-snug block">Menunggu dipublikasikan</span>
            </div>
            <div class="w-8 h-8 sm:w-10 sm:h-10 rounded-xl sm:rounded-2xl bg-stone-100 text-stone-600 flex items-center justify-center shrink-0 border border-stone-200/60 group-hover:bg-orange-50 group-hover:text-[#f97316] group-hover:border-orange-200 transition-colors">
                <i data-lucide="file-edit" class="w-4 h-4 sm:w-5 sm:h-5"></i>
            </div>
        </div>

        <div class="bg-white rounded-2xl sm:rounded-3xl p-3.5 sm:p-5 border border-stone-200/90 shadow-xs flex items-start sm:items-center justify-between gap-2 group hover:shadow-md transition-all">
            <div class="min-w-0">
                <span class="text-[10px] sm:text-[11px] font-bold text-stone-500 uppercase tracking-wider leading-tight block">Topik Kategori</span>
                <span class="text-xl sm:text-2xl font-black text-[#131b2e] mt-1 block">{{ $categories->count() }}</span>
                <span class="text-[10px] sm:text-[11px] text-stone-500 font-medium leading-snug block">Bidang edukasi hewan</span>
            </div>
            <div class="w-8 h-8 sm:w-10 sm:h-10 rounded-xl sm:rounded-2xl bg-stone-100 text-stone-600 flex items-center justify-center shrink-0 border border-stone-200/60 group-hover:bg-orange-50 group-hover:text-[#f97316] group-hover:border-orange-200 transition-colors">
                <i data-lucide="tags" class="w-4 h-4 sm:w-5 sm:h-5"></i>
            </div>
        </div>
    </div>

    <!-- Main Table Container -->
    <div class="bg-white rounded-3xl border border-stone-200/90 shadow-xs overflow-hidden">
        
        <!-- Header Controls: Search, Filters & Action Button -->
        <div class="p-4 sm:p-6 border-b border-stone-100 flex flex-col lg:flex-row lg:items-center justify-between gap-3 sm:gap-4">
            
            <form method="GET" action="{{ route('admin.blogs.index') }}" class="flex flex-col sm:flex-row sm:flex-wrap sm:items-center gap-2.5 flex-1">
                <!-- Search Input -->
                <div class="relative w-full sm:w-60">
                    <input type="text" name="search" value="{{ request('search') }}" placeholder="Cari judul / isi artikel..."
                           class="w-full pl-9 pr-4 py-2 rounded-xl border border-stone-200 bg-stone-50 text-xs text-[#131b2e] focus:outline-none focus:ring-2 focus:ring-[#f97316] focus:bg-white transition-all">
                    <i data-lucide="search" class="w-4 h-4 text-stone-400 absolute left-3 top-2.5"></i>
                </div>

                <div class="grid grid-cols-2 sm:flex sm:flex-wrap sm:items-center gap-2 sm:gap-2.5 w-full sm:w-auto">
                    <!-- Category Filter -->
                    <select name="category" onchange="this.form.submit()"
                            class="w-full sm:w-auto min-w-0 px-2.5 sm:px-3 py-2 rounded-xl border border-stone-200 bg-stone-50 text-xs text-stone-700 focus:outline-none focus:ring-2 focus:ring-[#f97316] focus:bg-white transition-all">
                        <option value="">Semua Kategori</option>
                        @foreach($categories as $cat)
                            <option value="{{ $cat }}" {{ request('category') === $cat ? 'selected' : '' }}>
                                {{ $cat }}
                            </option>
                        @endforeach
                    </select>

                    <!-- Status Filter -->
                    <select name="status" onchange="this.form.submit()"
                            class="w-full sm:w-auto min-w-0 px-2.5 sm:px-3 py-2 rounded-xl border border-stone-200 bg-stone-50 text-xs text-stone-700 focus:outline-none focus:ring-2 focus:ring-[#f97316] focus:bg-white transition-all">
                        <option value="">Semua Status</option>
                        <option value="published" {{ request('status') === 'published' ? 'selected' : '' }}>Terbit</option>
                        <option value="draft" {{ request('status') === 'draft' ? 'selected' : '' }}>Draf</option>
                    </select>

                    <!-- Sort Filter -->
                    <select name="sort" onchange="this.form.submit()" aria-label="Urutkan artikel"
                            class="w-full sm:w-auto min-w-0 px-2.5 sm:px-3 py-2 rounded-xl border border-stone-200 bg-stone-50 text-xs text-stone-700 focus:outline-none focus:ring-2 focus:ring-[#f97316] focus:bg-white transition-all col-span-2 sm:col-span-1">
                        <option value="latest" {{ request('sort', 'latest') === 'latest' ? 'selected' : '' }}>Urutkan: Terbaru</option>
                        <option value="oldest" {{ request('sort') === 'oldest' ? 'selected' : '' }}>Urutkan: Terlama</option>
                    </select>
                </div>

                <x-admin.date-range-picker
                    start-name="date_from"
                    end-name="date_to"
                    :start-value="request('date_from', '')"
                    :end-value="request('date_to', '')"
                    placeholder="Tanggal terbit"
                />

                <div class="flex items-center gap-2">
                    <button type="submit" class="px-4 py-2 bg-stone-800 hover:bg-stone-900 text-white rounded-xl text-xs font-bold transition-all shadow-xs cursor-pointer">
                        Filter
                    </button>

                    @if(request()->hasAny(['search', 'category', 'status', 'date_from', 'date_to']) || (request('sort') && request('sort') !== 'latest'))
                    <a href="{{ route('admin.blogs.index') }}" class="px-3 py-2 text-xs font-semibold text-stone-500 hover:text-stone-800 transition-colors">
                        Reset
                    </a>
                    @endif
                </div>
            </form>

            <!-- Add Blog Button -->
            <button type="button" onclick="openCreateModal()"
                    class="inline-flex items-center justify-center gap-2 px-5 py-2.5 bg-[#f97316] hover:bg-[#ea580c] text-white rounded-xl text-xs font-bold transition-all shadow-md shadow-orange-500/20 active:scale-95 shrink-0 cursor-pointer">
                <i data-lucide="plus" class="w-4 h-4"></i>
                <span>Tulis Artikel Baru</span>
            </button>

        </div>

        <!-- Table Listing -->
        <div class="overflow-x-auto">
            <table class="w-full text-left text-xs text-[#131b2e]">
                <thead class="bg-stone-50/80 text-stone-500 font-extrabold uppercase tracking-wider text-[10px] border-b border-stone-100">
                    <tr>
                        <th class="px-5 py-3.5">Artikel & Konten</th>
                        <th class="px-5 py-3.5">Kategori</th>
                        <th class="px-5 py-3.5">Penulis</th>
                        <th class="px-5 py-3.5">Status Publikasi</th>
                        <th class="px-5 py-3.5">Tanggal</th>
                        <th class="px-5 py-3.5 text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-stone-100 font-medium">
                    @forelse($posts as $post)
                    <tr class="hover:bg-stone-50/60 transition-colors">
                        
                        <!-- Col 1: Thumbnail & Title & Excerpt -->
                        <td class="px-5 py-4 max-w-sm sm:max-w-md">
                            <div class="flex items-start gap-3.5">
                                <div class="w-16 h-12 rounded-xl bg-stone-100 overflow-hidden shrink-0 border border-stone-200">
                                    <img src="{{ $post->thumbnail ? asset($post->thumbnail) : asset('images/rc-babycat.jpg') }}" 
                                         alt="{{ $post->title }}" 
                                         class="w-full h-full object-cover">
                                </div>
                                <div class="min-w-0 space-y-1">
                                    <h4 class="font-extrabold text-sm text-[#131b2e] leading-snug line-clamp-1 hover:text-[#f97316] transition-colors cursor-pointer"
                                        onclick="openPreviewModal({{ json_encode($post) }})">
                                        {{ $post->title }}
                                    </h4>
                                    <p class="text-[11px] text-stone-500 line-clamp-1 leading-relaxed">
                                        {{ $post->excerpt ?: Str::limit(strip_tags($post->content), 80) }}
                                    </p>
                                    @if($post->is_published)
                                    <a href="{{ route('blog') }}" target="_blank" class="inline-flex items-center gap-1 text-[10px] font-semibold text-[#f97316] hover:underline">
                                        <span>Lihat di Blog Publik</span>
                                        <i data-lucide="external-link" class="w-3 h-3"></i>
                                    </a>
                                    @endif
                                </div>
                            </div>
                        </td>

                        <!-- Col 2: Kategori -->
                        <td class="px-5 py-4 whitespace-nowrap">
                            <span class="inline-flex items-center px-2.5 py-1 rounded-full text-[11px] font-bold bg-orange-50 text-[#f97316] border border-orange-200/60">
                                {{ $post->category }}
                            </span>
                        </td>

                        <!-- Col 3: Penulis -->
                        <td class="px-5 py-4 whitespace-nowrap text-stone-600 text-xs font-semibold">
                            <div class="flex items-center gap-1.5">
                                <div class="w-6 h-6 rounded-full bg-stone-200 text-stone-700 flex items-center justify-center font-bold text-[10px]">
                                    {{ strtoupper(substr($post->user->name ?? 'A', 0, 1)) }}
                                </div>
                                <span>{{ $post->user->name ?? 'Admin MEOW' }}</span>
                            </div>
                        </td>

                        <!-- Col 4: Status (Toggleable) -->
                        <td class="px-5 py-4 whitespace-nowrap">
                            <form method="POST" action="{{ route('admin.blogs.update-status', $post) }}">
                                @csrf
                                @method('PATCH')
                                <button type="submit" 
                                        title="Klik untuk ubah status terbit/draf"
                                        class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-[11px] font-bold transition-all cursor-pointer {{ $post->is_published ? 'bg-emerald-50 text-emerald-700 border border-emerald-200 hover:bg-emerald-100' : 'bg-stone-100 text-stone-600 border border-stone-200 hover:bg-stone-200' }}">
                                    <span class="w-1.5 h-1.5 rounded-full {{ $post->is_published ? 'bg-emerald-500' : 'bg-stone-400' }}"></span>
                                    <span>{{ $post->is_published ? 'Terbit' : 'Draf' }}</span>
                                    <i data-lucide="refresh-cw" class="w-3 h-3 text-stone-400"></i>
                                </button>
                            </form>
                        </td>

                        <!-- Col 5: Tanggal -->
                        <td class="px-5 py-4 whitespace-nowrap text-stone-500 text-[11px]">
                            @if($post->published_at)
                                <span>{{ $post->published_at->timezone(config('app.timezone', 'Asia/Jakarta'))->locale('id')->translatedFormat('d M Y') }}</span>
                                <span class="block text-[10px] text-stone-400">{{ $post->published_at->timezone(config('app.timezone', 'Asia/Jakarta'))->translatedFormat('H:i') }} WIB</span>
                            @else
                                <span class="text-stone-400 italic">Belum terbit</span>
                            @endif
                        </td>

                        <!-- Col 6: Aksi -->
                        <td class="px-5 py-4 whitespace-nowrap text-right space-x-1">
                            <button type="button" 
                                    onclick="openPreviewModal({{ json_encode($post) }})"
                                    class="p-2 rounded-xl text-stone-500 hover:text-[#00668a] hover:bg-sky-50 transition-colors inline-block cursor-pointer"
                                    title="Pratinjau Artikel">
                                <i data-lucide="eye" class="w-4 h-4"></i>
                            </button>

                            <button type="button" 
                                    onclick="openEditModal({{ json_encode($post) }})"
                                    class="p-2 rounded-xl text-stone-500 hover:text-[#f97316] hover:bg-orange-50 transition-colors inline-block cursor-pointer"
                                    title="Sunting Artikel">
                                <i data-lucide="edit-3" class="w-4 h-4"></i>
                            </button>

                            <button type="button" 
                                    onclick="openDeleteModal('{{ route('admin.blogs.destroy', $post) }}', '{{ addslashes($post->title) }}')"
                                    class="p-2 rounded-xl text-stone-500 hover:text-rose-600 hover:bg-rose-50 transition-colors inline-block cursor-pointer"
                                    title="Hapus Artikel">
                                <i data-lucide="trash-2" class="w-4 h-4"></i>
                            </button>
                        </td>

                    </tr>
                    @empty
                    <tr>
                        <td colspan="6" class="px-6 py-12 text-center text-stone-400">
                            <div class="w-12 h-12 rounded-2xl bg-orange-50 text-[#f97316] flex items-center justify-center mx-auto mb-3">
                                <i data-lucide="file-question" class="w-6 h-6"></i>
                            </div>
                            <p class="font-bold text-sm text-[#131b2e]">Tidak ada artikel yang sesuai</p>
                            <p class="text-xs text-stone-500 mt-1">Coba sesuaikan kata kunci pencarian atau buat artikel edukasi baru.</p>
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <!-- Pagination -->
        @if($posts->hasPages())
        <div class="p-4 border-t border-stone-100 bg-stone-50/50">
            {{ $posts->links() }}
        </div>
        @endif

    </div>

</div>

<!-- MODAL 1: Tambah Artikel Baru -->
<div id="create-modal" class="fixed inset-0 z-50 bg-stone-900/60 backdrop-blur-xs flex items-center justify-center p-4 hidden overflow-y-auto">
    <div class="bg-white rounded-3xl w-full max-w-2xl my-8 overflow-hidden shadow-2xl border border-stone-200">
        
        <div class="px-6 py-5 border-b border-stone-100 flex items-center justify-between bg-stone-50/50">
            <div class="flex items-center gap-3">
                <div class="w-10 h-10 rounded-2xl bg-orange-50 text-[#f97316] flex items-center justify-center">
                    <i data-lucide="plus-circle" class="w-5 h-5"></i>
                </div>
                <div>
                    <h3 class="font-extrabold text-base text-[#131b2e]">Tulis Artikel Edukasi Baru</h3>
                    <p class="text-xs text-stone-500">Artikel akan tayang di halaman Blog dan tips MEOW Pet Shop</p>
                </div>
            </div>
            <button type="button" onclick="closeCreateModal()" class="text-stone-400 hover:text-stone-600 p-1.5 rounded-lg hover:bg-stone-100 cursor-pointer">
                <i data-lucide="x" class="w-5 h-5"></i>
            </button>
        </div>

        <form action="{{ route('admin.blogs.store') }}" method="POST" enctype="multipart/form-data" class="p-6 space-y-4">
            @csrf

            <!-- Judul -->
            <div>
                <label class="block text-xs font-bold text-[#131b2e] mb-1">Judul Artikel <span class="text-rose-500">*</span></label>
                <input type="text" name="title" required placeholder="Contoh: 5 Tips Memilih Pakan Terbaik untuk Kucing Persia"
                       class="w-full px-3.5 py-2.5 rounded-xl border border-stone-200 text-xs text-[#131b2e] focus:outline-none focus:ring-2 focus:ring-[#f97316]">
            </div>

            <!-- Kategori -->
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                <div>
                    <label class="block text-xs font-bold text-[#131b2e] mb-1">Pilih Kategori <span class="text-rose-500">*</span></label>
                    <select id="create-category-select" onchange="syncCategoryInput('create')"
                            class="w-full px-3 py-2.5 rounded-xl border border-stone-200 text-xs text-stone-700 focus:outline-none focus:ring-2 focus:ring-[#f97316]">
                        <option value="Nutrisi & Makanan">Nutrisi & Makanan</option>
                        <option value="Kesehatan Medis">Kesehatan Medis</option>
                        <option value="Tips & Perawatan">Tips & Perawatan</option>
                        <option value="Grooming & Kebersihan">Grooming & Kebersihan</option>
                        <option value="Boarding & Pet Hotel">Boarding & Pet Hotel</option>
                        <option value="custom">+ Tulis Kategori Kustom...</option>
                    </select>
                </div>
                <div>
                    <label class="block text-xs font-bold text-[#131b2e] mb-1">Nama Kategori Terpakai</label>
                    <input type="text" name="category" id="create-category-input" value="Nutrisi & Makanan" required
                           class="w-full px-3.5 py-2.5 rounded-xl border border-stone-200 text-xs text-[#131b2e] focus:outline-none focus:ring-2 focus:ring-[#f97316]">
                </div>
            </div>

            <!-- Gambar / Thumbnail -->
            <div class="space-y-2">
                <label class="block text-xs font-bold text-[#131b2e]">Gambar Thumbnail Artikel</label>
                
                <!-- Preset Options -->
                <div class="grid grid-cols-2 sm:grid-cols-4 gap-2">
                    <label class="cursor-pointer border border-stone-200 rounded-xl p-2 flex flex-col items-center gap-1.5 hover:border-orange-500 transition-colors text-center bg-stone-50">
                        <input type="radio" name="thumbnail" value="images/rc-babycat.jpg" checked class="text-orange-500 focus:ring-orange-500">
                        <img src="{{ asset('images/rc-babycat.jpg') }}" alt="Pakan" class="w-12 h-10 object-cover rounded-md">
                        <span class="text-[10px] font-semibold text-stone-600">Nutrisi Pakan</span>
                    </label>
                    <label class="cursor-pointer border border-stone-200 rounded-xl p-2 flex flex-col items-center gap-1.5 hover:border-orange-500 transition-colors text-center bg-stone-50">
                        <input type="radio" name="thumbnail" value="images/vet-examination.jpg" class="text-orange-500 focus:ring-orange-500">
                        <img src="{{ asset('images/vet-examination.jpg') }}" alt="Dokter" class="w-12 h-10 object-cover rounded-md">
                        <span class="text-[10px] font-semibold text-stone-600">Dokter Hewan</span>
                    </label>
                    <label class="cursor-pointer border border-stone-200 rounded-xl p-2 flex flex-col items-center gap-1.5 hover:border-orange-500 transition-colors text-center bg-stone-50">
                        <input type="radio" name="thumbnail" value="images/boarding-facility.jpg" class="text-orange-500 focus:ring-orange-500">
                        <img src="{{ asset('images/boarding-facility.jpg') }}" alt="Boarding" class="w-12 h-10 object-cover rounded-md">
                        <span class="text-[10px] font-semibold text-stone-600">Hotel & Grooming</span>
                    </label>
                    <label class="cursor-pointer border border-stone-200 rounded-xl p-2 flex flex-col items-center gap-1.5 hover:border-orange-500 transition-colors text-center bg-stone-50">
                        <input type="radio" name="thumbnail" value="images/advocate-cat.jpg" class="text-orange-500 focus:ring-orange-500">
                        <img src="{{ asset('images/advocate-cat.jpg') }}" alt="Obat" class="w-12 h-10 object-cover rounded-md">
                        <span class="text-[10px] font-semibold text-stone-600">Obat & Vaksin</span>
                    </label>
                </div>

                <!-- Custom Upload -->
                <div class="pt-1">
                    <p class="text-[11px] text-stone-500 mb-1 font-semibold">Atau upload gambar dari komputer (opsional):</p>
                    <input type="file" name="thumbnail_file" accept="image/*"
                           class="w-full text-xs text-stone-500 file:mr-3 file:py-1.5 file:px-3 file:rounded-xl file:border-0 file:text-xs file:font-bold file:bg-orange-50 file:text-[#f97316] hover:file:bg-orange-100 cursor-pointer">
                </div>
            </div>

            <!-- Excerpt -->
            <div>
                <label class="block text-xs font-bold text-[#131b2e] mb-1">Cuplikan Ringkas (Excerpt)</label>
                <textarea name="excerpt" rows="2" placeholder="Ringkasan singkat artikel yang akan tampil pada kartu blog..."
                          class="w-full px-3.5 py-2.5 rounded-xl border border-stone-200 text-xs text-[#131b2e] focus:outline-none focus:ring-2 focus:ring-[#f97316]"></textarea>
            </div>

            <!-- Konten Lengkap -->
            <div>
                <label class="block text-xs font-bold text-[#131b2e] mb-1">Konten Lengkap Artikel <span class="text-rose-500">*</span></label>
                <textarea name="content" rows="6" required placeholder="Tuliskan isi artikel edukasi lengkap di sini. Gunakan baris baru antar paragraf..."
                          class="w-full px-3.5 py-2.5 rounded-xl border border-stone-200 text-xs text-[#131b2e] focus:outline-none focus:ring-2 focus:ring-[#f97316]"></textarea>
            </div>

            <!-- Status Terbit -->
            <div class="p-3.5 rounded-xl bg-orange-50/70 border border-orange-200/60 flex items-center gap-3">
                <input type="checkbox" name="is_published" id="create-is-published" value="1" checked
                       class="w-4 h-4 text-[#f97316] rounded-md focus:ring-[#f97316] border-stone-300">
                <label for="create-is-published" class="text-xs font-bold text-stone-800 cursor-pointer">
                    Publikasikan langsung ke website (Pelanggan dapat langsung membaca)
                </label>
            </div>

            <!-- Actions -->
            <div class="flex items-center justify-end gap-3 pt-3 border-t border-stone-100">
                <button type="button" onclick="closeCreateModal()"
                        class="px-5 py-2.5 rounded-xl border border-stone-200 text-xs font-bold text-stone-600 hover:bg-stone-50 transition-colors cursor-pointer">
                    Batal
                </button>
                <button type="submit"
                        class="px-6 py-2.5 rounded-xl bg-[#f97316] hover:bg-[#ea580c] text-white text-xs font-bold transition-all shadow-md shadow-orange-500/20 active:scale-95 cursor-pointer">
                    Simpan Artikel
                </button>
            </div>

        </form>

    </div>
</div>

<!-- MODAL 2: Sunting / Edit Artikel -->
<div id="edit-modal" class="fixed inset-0 z-50 bg-stone-900/60 backdrop-blur-xs flex items-center justify-center p-4 hidden overflow-y-auto">
    <div class="bg-white rounded-3xl w-full max-w-2xl my-8 overflow-hidden shadow-2xl border border-stone-200">
        
        <div class="px-6 py-5 border-b border-stone-100 flex items-center justify-between bg-stone-50/50">
            <div class="flex items-center gap-3">
                <div class="w-10 h-10 rounded-2xl bg-orange-50 text-[#f97316] flex items-center justify-center">
                    <i data-lucide="edit-3" class="w-5 h-5"></i>
                </div>
                <div>
                    <h3 class="font-extrabold text-base text-[#131b2e]">Sunting Artikel Blog</h3>
                    <p class="text-xs text-stone-500">Perbarui materi, gambar thumbnail, atau status artikel</p>
                </div>
            </div>
            <button type="button" onclick="closeEditModal()" class="text-stone-400 hover:text-stone-600 p-1.5 rounded-lg hover:bg-stone-100 cursor-pointer">
                <i data-lucide="x" class="w-5 h-5"></i>
            </button>
        </div>

        <form id="edit-form" method="POST" enctype="multipart/form-data" class="p-6 space-y-4">
            @csrf
            @method('PUT')

            <!-- Judul -->
            <div>
                <label class="block text-xs font-bold text-[#131b2e] mb-1">Judul Artikel <span class="text-rose-500">*</span></label>
                <input type="text" name="title" id="edit-title" required
                       class="w-full px-3.5 py-2.5 rounded-xl border border-stone-200 text-xs text-[#131b2e] focus:outline-none focus:ring-2 focus:ring-[#f97316]">
            </div>

            <!-- Kategori -->
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                <div>
                    <label class="block text-xs font-bold text-[#131b2e] mb-1">Pilih Kategori</label>
                    <select id="edit-category-select" onchange="syncCategoryInput('edit')"
                            class="w-full px-3 py-2.5 rounded-xl border border-stone-200 text-xs text-stone-700 focus:outline-none focus:ring-2 focus:ring-[#f97316]">
                        <option value="Nutrisi & Makanan">Nutrisi & Makanan</option>
                        <option value="Kesehatan Medis">Kesehatan Medis</option>
                        <option value="Tips & Perawatan">Tips & Perawatan</option>
                        <option value="Grooming & Kebersihan">Grooming & Kebersihan</option>
                        <option value="Boarding & Pet Hotel">Boarding & Pet Hotel</option>
                        <option value="custom">+ Tulis Kategori Kustom...</option>
                    </select>
                </div>
                <div>
                    <label class="block text-xs font-bold text-[#131b2e] mb-1">Kategori Terpilih <span class="text-rose-500">*</span></label>
                    <input type="text" name="category" id="edit-category" required
                           class="w-full px-3.5 py-2.5 rounded-xl border border-stone-200 text-xs text-[#131b2e] focus:outline-none focus:ring-2 focus:ring-[#f97316]">
                </div>
            </div>

            <!-- Gambar Saat Ini & Ganti Gambar -->
            <div class="space-y-2">
                <label class="block text-xs font-bold text-[#131b2e]">Gambar Thumbnail Saat Ini</label>
                <div class="flex items-center gap-3">
                    <img id="edit-thumb-preview" src="{{ asset('images/rc-babycat.jpg') }}" alt="Thumbnail" class="w-16 h-12 rounded-xl object-cover border border-stone-200">
                    <input type="text" name="thumbnail" id="edit-thumbnail" placeholder="Path gambar..."
                           class="flex-1 px-3 py-2 rounded-xl border border-stone-200 text-xs text-stone-700 bg-stone-50">
                </div>
                <div class="pt-1">
                    <p class="text-[11px] text-stone-500 mb-1 font-semibold">Atau unggah file gambar baru pengganti:</p>
                    <input type="file" name="thumbnail_file" accept="image/*"
                           class="w-full text-xs text-stone-500 file:mr-3 file:py-1.5 file:px-3 file:rounded-xl file:border-0 file:text-xs file:font-bold file:bg-orange-50 file:text-[#f97316] hover:file:bg-orange-100 cursor-pointer">
                </div>
            </div>

            <!-- Excerpt -->
            <div>
                <label class="block text-xs font-bold text-[#131b2e] mb-1">Cuplikan Ringkas (Excerpt)</label>
                <textarea name="excerpt" id="edit-excerpt" rows="2"
                          class="w-full px-3.5 py-2.5 rounded-xl border border-stone-200 text-xs text-[#131b2e] focus:outline-none focus:ring-2 focus:ring-[#f97316]"></textarea>
            </div>

            <!-- Konten Lengkap -->
            <div>
                <label class="block text-xs font-bold text-[#131b2e] mb-1">Konten Lengkap Artikel <span class="text-rose-500">*</span></label>
                <textarea name="content" id="edit-content" rows="6" required
                          class="w-full px-3.5 py-2.5 rounded-xl border border-stone-200 text-xs text-[#131b2e] focus:outline-none focus:ring-2 focus:ring-[#f97316]"></textarea>
            </div>

            <!-- Status Terbit -->
            <div class="p-3.5 rounded-xl bg-orange-50/70 border border-orange-200/60 flex items-center gap-3">
                <input type="checkbox" name="is_published" id="edit-is-published" value="1"
                       class="w-4 h-4 text-[#f97316] rounded-md focus:ring-[#f97316] border-stone-300">
                <label for="edit-is-published" class="text-xs font-bold text-stone-800 cursor-pointer">
                    Tayangkan artikel ini di website (Status Terbit)
                </label>
            </div>

            <!-- Actions -->
            <div class="flex items-center justify-end gap-3 pt-3 border-t border-stone-100">
                <button type="button" onclick="closeEditModal()"
                        class="px-5 py-2.5 rounded-xl border border-stone-200 text-xs font-bold text-stone-600 hover:bg-stone-50 transition-colors cursor-pointer">
                    Batal
                </button>
                <button type="submit"
                        class="px-6 py-2.5 rounded-xl bg-[#f97316] hover:bg-[#ea580c] text-white text-xs font-bold transition-all shadow-md shadow-orange-500/20 active:scale-95 cursor-pointer">
                    Simpan Perubahan
                </button>
            </div>

        </form>

    </div>
</div>

<!-- MODAL 3: Hapus Artikel -->
<div id="delete-modal" class="fixed inset-0 z-50 bg-stone-900/60 backdrop-blur-xs flex items-center justify-center p-4 hidden">
    <div class="bg-white rounded-3xl w-full max-w-md p-6 overflow-hidden shadow-2xl border border-stone-200 text-center space-y-4">
        <div class="w-12 h-12 rounded-2xl bg-rose-50 text-rose-600 flex items-center justify-center mx-auto">
            <i data-lucide="trash-2" class="w-6 h-6"></i>
        </div>
        
        <div>
            <h3 class="font-extrabold text-base text-[#131b2e]">Hapus Artikel Blog?</h3>
            <p class="text-xs text-stone-500 mt-1">
                Apakah Anda yakin ingin menghapus artikel <span id="delete-article-title" class="font-bold text-stone-800"></span>? Tindakan ini tidak dapat dibatalkan.
            </p>
        </div>

        <form id="delete-form" method="POST" class="pt-2 flex items-center justify-center gap-3">
            @csrf
            @method('DELETE')
            <button type="button" onclick="closeDeleteModal()"
                    class="px-5 py-2.5 rounded-xl border border-stone-200 text-xs font-bold text-stone-600 hover:bg-stone-50 transition-colors cursor-pointer">
                Batal
            </button>
            <button type="submit"
                    class="px-5 py-2.5 rounded-xl bg-rose-600 hover:bg-rose-700 text-white text-xs font-bold transition-all shadow-md shadow-rose-600/20 active:scale-95 cursor-pointer">
                Ya, Hapus Artikel
            </button>
        </form>
    </div>
</div>

<!-- MODAL 4: Pratinjau Cepat Artikel -->
<div id="preview-modal" class="fixed inset-0 z-50 bg-stone-900/60 backdrop-blur-xs flex items-center justify-center p-4 hidden overflow-y-auto">
    <div class="bg-white rounded-3xl w-full max-w-2xl my-8 overflow-hidden shadow-2xl border border-stone-200">
        
        <div class="relative h-64 overflow-hidden bg-stone-100">
            <img id="preview-image" src="" alt="Thumbnail" class="w-full h-full object-cover">
            <button type="button" onclick="closePreviewModal()" class="absolute top-4 right-4 bg-black/60 hover:bg-black text-white p-2 rounded-full cursor-pointer transition-colors">
                <i data-lucide="x" class="w-5 h-5"></i>
            </button>
            <span id="preview-category" class="absolute bottom-4 left-4 px-3.5 py-1 rounded-full text-xs font-bold bg-[#f97316] text-white shadow-md">
            </span>
        </div>

        <div class="p-6 sm:p-8 space-y-4">
            <div class="flex items-center gap-3 text-xs text-stone-500 font-semibold">
                <span id="preview-author" class="text-[#f97316]"></span>
                <span>•</span>
                <span id="preview-date"></span>
            </div>

            <h2 id="preview-title" class="text-xl sm:text-2xl font-extrabold text-[#131b2e] leading-snug"></h2>

            <div id="preview-content" class="text-xs sm:text-sm text-stone-700 leading-relaxed space-y-3 pt-2 border-t border-stone-100 whitespace-pre-line">
            </div>

            <div class="pt-4 border-t border-stone-100 flex items-center justify-end">
                <button type="button" onclick="closePreviewModal()"
                        class="px-6 py-2.5 rounded-xl bg-stone-800 hover:bg-stone-900 text-white text-xs font-bold cursor-pointer transition-colors">
                    Tutup Pratinjau
                </button>
            </div>
        </div>

    </div>
</div>

@endsection

@push('scripts')
<script>
    function openCreateModal() {
        document.getElementById('create-modal').classList.remove('hidden');
        document.body.style.overflow = 'hidden';
        if (window.createLucideIcons) window.createLucideIcons();
    }

    function closeCreateModal() {
        document.getElementById('create-modal').classList.add('hidden');
        document.body.style.overflow = '';
    }

    function openEditModal(post) {
        document.getElementById('edit-form').action = `/admin/blogs/${post.id}`;
        document.getElementById('edit-title').value = post.title || '';
        document.getElementById('edit-category').value = post.category || '';
        document.getElementById('edit-thumbnail').value = post.thumbnail || '';
        document.getElementById('edit-thumb-preview').src = post.thumbnail ? `/${post.thumbnail.replace(/^\//, '')}` : '/images/rc-babycat.jpg';
        document.getElementById('edit-excerpt').value = post.excerpt || '';
        document.getElementById('edit-content').value = post.content || '';
        document.getElementById('edit-is-published').checked = !!post.is_published;

        const catSelect = document.getElementById('edit-category-select');
        let matched = false;
        for (let i = 0; i < catSelect.options.length; i++) {
            if (catSelect.options[i].value === post.category) {
                catSelect.selectedIndex = i;
                matched = true;
                break;
            }
        }
        if (!matched) {
            catSelect.value = 'custom';
        }

        document.getElementById('edit-modal').classList.remove('hidden');
        document.body.style.overflow = 'hidden';
        if (window.createLucideIcons) window.createLucideIcons();
    }

    function closeEditModal() {
        document.getElementById('edit-modal').classList.add('hidden');
        document.body.style.overflow = '';
    }

    function syncCategoryInput(type) {
        const select = document.getElementById(`${type}-category-select`);
        const input = document.getElementById(`${type}-category-input`) || document.getElementById('edit-category');
        if (select.value !== 'custom') {
            input.value = select.value;
        } else {
            input.value = '';
            input.focus();
        }
    }

    function openDeleteModal(actionUrl, title) {
        document.getElementById('delete-form').action = actionUrl;
        document.getElementById('delete-article-title').textContent = `"${title}"`;
        document.getElementById('delete-modal').classList.remove('hidden');
        if (window.createLucideIcons) window.createLucideIcons();
    }

    function closeDeleteModal() {
        document.getElementById('delete-modal').classList.add('hidden');
    }

    function openPreviewModal(post) {
        document.getElementById('preview-image').src = post.thumbnail ? `/${post.thumbnail.replace(/^\//, '')}` : '/images/rc-babycat.jpg';
        document.getElementById('preview-category').textContent = post.category || 'Edukasi';
        document.getElementById('preview-title').textContent = post.title || '';
        document.getElementById('preview-author').textContent = post.user ? post.user.name : 'Admin MEOW';
        document.getElementById('preview-date').textContent = post.published_at ? new Date(post.published_at).toLocaleDateString('id-ID', { day: 'numeric', month: 'long', year: 'numeric' }) : 'Draf';
        document.getElementById('preview-content').textContent = post.content || '';

        document.getElementById('preview-modal').classList.remove('hidden');
        document.body.style.overflow = 'hidden';
        if (window.createLucideIcons) window.createLucideIcons();
    }

    function closePreviewModal() {
        document.getElementById('preview-modal').classList.add('hidden');
        document.body.style.overflow = '';
    }

    // Close on Escape
    document.addEventListener('keydown', function(e) {
        if (e.key === 'Escape') {
            closeCreateModal();
            closeEditModal();
            closeDeleteModal();
            closePreviewModal();
        }
    });
</script>
@endpush
