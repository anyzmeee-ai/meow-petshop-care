@extends('layouts.admin')

@section('title', 'Kelola Katalog Produk')
@section('page_title', 'Katalog Produk')
@section('page_subtitle', 'Tambah produk baru, kelola stok fisik, kategori, update harga, dan status aktif.')

@section('content')
<div class="space-y-6">

    <!-- Validation Errors Notification -->
    @if($errors->any())
    <div class="p-4 rounded-2xl bg-red-50 border border-red-200 text-red-800 shadow-xs space-y-1">
        <div class="flex items-center gap-2 font-bold text-xs sm:text-sm">
            <i data-lucide="alert-circle" class="w-4 h-4 text-red-600"></i>
            <span>Ada kesalahan pada input formulir:</span>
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
                <span class="text-[10px] sm:text-[11px] font-bold text-stone-500 uppercase tracking-wider leading-tight block">Total Produk</span>
                <span class="text-xl sm:text-2xl font-black text-[#131b2e] mt-1 block">{{ $totalProducts }}</span>
                <span class="text-[10px] sm:text-[11px] text-stone-500 font-medium leading-snug block">Tersedia di katalog toko</span>
            </div>
            <div class="w-8 h-8 sm:w-10 sm:h-10 rounded-xl sm:rounded-2xl bg-stone-100 text-stone-600 flex items-center justify-center shrink-0 border border-stone-200/60 group-hover:bg-orange-50 group-hover:text-[#f97316] group-hover:border-orange-200 transition-colors">
                <i data-lucide="package" class="w-4 h-4 sm:w-5 sm:h-5"></i>
            </div>
        </div>

        <div class="bg-white rounded-2xl sm:rounded-3xl p-3.5 sm:p-5 border border-stone-200/90 shadow-xs flex items-start sm:items-center justify-between gap-2 group hover:shadow-md transition-all">
            <div class="min-w-0">
                <span class="text-[10px] sm:text-[11px] font-bold text-stone-500 uppercase tracking-wider leading-tight block">Stok Kritis</span>
                <span class="text-xl sm:text-2xl font-black text-[#131b2e] mt-1 block">{{ $lowStockCount }}</span>
                <span class="text-[10px] sm:text-[11px] text-stone-500 font-medium leading-snug block">Sisa di bawah 5 pcs</span>
            </div>
            <div class="w-8 h-8 sm:w-10 sm:h-10 rounded-xl sm:rounded-2xl bg-stone-100 text-stone-600 flex items-center justify-center shrink-0 border border-stone-200/60 group-hover:bg-orange-50 group-hover:text-[#f97316] group-hover:border-orange-200 transition-colors">
                <i data-lucide="alert-triangle" class="w-4 h-4 sm:w-5 sm:h-5"></i>
            </div>
        </div>

        <div class="bg-white rounded-2xl sm:rounded-3xl p-3.5 sm:p-5 border border-stone-200/90 shadow-xs flex items-start sm:items-center justify-between gap-2 group hover:shadow-md transition-all">
            <div class="min-w-0">
                <span class="text-[10px] sm:text-[11px] font-bold text-stone-500 uppercase tracking-wider leading-tight block">Stok Habis</span>
                <span class="text-xl sm:text-2xl font-black text-[#131b2e] mt-1 block">{{ $outOfStockCount }}</span>
                <span class="text-[10px] sm:text-[11px] text-stone-500 font-medium leading-snug block">Perlu segera restock</span>
            </div>
            <div class="w-8 h-8 sm:w-10 sm:h-10 rounded-xl sm:rounded-2xl bg-stone-100 text-stone-600 flex items-center justify-center shrink-0 border border-stone-200/60 group-hover:bg-orange-50 group-hover:text-[#f97316] group-hover:border-orange-200 transition-colors">
                <i data-lucide="alert-circle" class="w-4 h-4 sm:w-5 sm:h-5"></i>
            </div>
        </div>

        <div class="bg-white rounded-2xl sm:rounded-3xl p-3.5 sm:p-5 border border-stone-200/90 shadow-xs flex items-start sm:items-center justify-between gap-2 group hover:shadow-md transition-all">
            <div class="min-w-0">
                <span class="text-[10px] sm:text-[11px] font-bold text-stone-500 uppercase tracking-wider leading-tight block">Produk Aktif</span>
                <span class="text-xl sm:text-2xl font-black text-[#131b2e] mt-1 block">{{ $activeCount }}</span>
                <span class="text-[10px] sm:text-[11px] text-stone-500 font-medium leading-snug block">Tampil di katalog toko</span>
            </div>
            <div class="w-8 h-8 sm:w-10 sm:h-10 rounded-xl sm:rounded-2xl bg-stone-100 text-stone-600 flex items-center justify-center shrink-0 border border-stone-200/60 group-hover:bg-orange-50 group-hover:text-[#f97316] group-hover:border-orange-200 transition-colors">
                <i data-lucide="check-circle-2" class="w-4 h-4 sm:w-5 sm:h-5"></i>
            </div>
        </div>
    </div>

    <!-- Main Table Container -->
    <div class="bg-white rounded-3xl border border-stone-200/90 shadow-xs overflow-hidden">
        
        <!-- Header Controls: Search, Filters & Action Button -->
        <div class="p-4 sm:p-6 border-b border-stone-100 flex flex-col lg:flex-row lg:items-center justify-between gap-3 sm:gap-4">
            
            <form method="GET" action="{{ route('admin.products.index') }}" class="flex flex-col sm:flex-row sm:flex-wrap sm:items-center gap-2.5 flex-1">
                <!-- Search Input -->
                <div class="relative w-full sm:w-60">
                    <input type="text" name="search" value="{{ request('search') }}" placeholder="Cari nama produk / deskripsi..."
                           class="w-full pl-9 pr-4 py-2 rounded-xl border border-stone-200 bg-stone-50 text-xs text-[#131b2e] focus:outline-none focus:ring-2 focus:ring-[#f97316] focus:bg-white transition-all">
                    <i data-lucide="search" class="w-4 h-4 text-stone-400 absolute left-3 top-2.5"></i>
                </div>

                <div class="grid grid-cols-2 sm:flex sm:flex-wrap sm:items-center gap-2 sm:gap-2.5 w-full sm:w-auto">
                    <!-- Category Filter -->
                    <select name="category_id" onchange="this.form.submit()" 
                            class="w-full sm:w-auto min-w-0 px-2.5 sm:px-3 py-2 rounded-xl border border-stone-200 bg-stone-50 text-xs text-[#131b2e] focus:outline-none focus:ring-2 focus:ring-[#f97316] focus:bg-white transition-all">
                        <option value="">Semua Kategori</option>
                        @foreach($categories as $category)
                            <option value="{{ $category->id }}" {{ request('category_id') == $category->id ? 'selected' : '' }}>
                                {{ $category->name }} ({{ $category->products_count }})
                            </option>
                        @endforeach
                    </select>

                    <!-- Stock Filter -->
                    <select name="stock_status" onchange="this.form.submit()" 
                            class="w-full sm:w-auto min-w-0 px-2.5 sm:px-3 py-2 rounded-xl border border-stone-200 bg-stone-50 text-xs text-[#131b2e] focus:outline-none focus:ring-2 focus:ring-[#f97316] focus:bg-white transition-all">
                        <option value="">Semua Stok</option>
                        <option value="available" {{ request('stock_status') === 'available' ? 'selected' : '' }}>Stok Aman (&ge; 5)</option>
                        <option value="low" {{ request('stock_status') === 'low' ? 'selected' : '' }}>Stok Kritis (1-4)</option>
                        <option value="out" {{ request('stock_status') === 'out' ? 'selected' : '' }}>Habis (0)</option>
                    </select>

                    <!-- Pet Type Filter -->
                    <select name="pet_type" onchange="this.form.submit()" aria-label="Jenis hewan"
                            class="w-full sm:w-auto min-w-0 px-2.5 sm:px-3 py-2 rounded-xl border border-stone-200 bg-stone-50 text-xs text-[#131b2e] focus:outline-none focus:ring-2 focus:ring-[#f97316] focus:bg-white transition-all">
                        <option value="">Semua Hewan</option>
                        <option value="cat" {{ request('pet_type') === 'cat' ? 'selected' : '' }}>Kucing</option>
                        <option value="dog" {{ request('pet_type') === 'dog' ? 'selected' : '' }}>Anjing</option>
                        <option value="all" {{ request('pet_type') === 'all' ? 'selected' : '' }}>Umum (Semua)</option>
                    </select>

                    <!-- Active Status Filter -->
                    <select name="is_active" onchange="this.form.submit()" aria-label="Status tayang"
                            class="w-full sm:w-auto min-w-0 px-2.5 sm:px-3 py-2 rounded-xl border border-stone-200 bg-stone-50 text-xs text-[#131b2e] focus:outline-none focus:ring-2 focus:ring-[#f97316] focus:bg-white transition-all">
                        <option value="">Semua Status</option>
                        <option value="1" {{ request('is_active') === '1' ? 'selected' : '' }}>Aktif Tayang</option>
                        <option value="0" {{ request('is_active') === '0' ? 'selected' : '' }}>Nonaktif</option>
                    </select>

                    <!-- Sort Filter -->
                    <select name="sort" onchange="this.form.submit()" aria-label="Urutkan produk"
                            class="w-full sm:w-auto min-w-0 px-2.5 sm:px-3 py-2 rounded-xl border border-stone-200 bg-stone-50 text-xs text-[#131b2e] focus:outline-none focus:ring-2 focus:ring-[#f97316] focus:bg-white transition-all col-span-2 sm:col-span-1">
                        <option value="latest" {{ request('sort', 'latest') === 'latest' ? 'selected' : '' }}>Urutkan: Terbaru</option>
                        <option value="stock_asc" {{ request('sort') === 'stock_asc' ? 'selected' : '' }}>Stok Terdikit</option>
                        <option value="price_asc" {{ request('sort') === 'price_asc' ? 'selected' : '' }}>Harga Termurah</option>
                        <option value="price_desc" {{ request('sort') === 'price_desc' ? 'selected' : '' }}>Harga Termahal</option>
                        <option value="name_asc" {{ request('sort') === 'name_asc' ? 'selected' : '' }}>Nama A–Z</option>
                    </select>
                </div>

                @if(request()->hasAny(['search', 'category_id', 'stock_status', 'pet_type', 'is_active']) || (request('sort') && request('sort') !== 'latest'))
                    <a href="{{ route('admin.products.index') }}" class="px-3 py-1.5 rounded-xl bg-stone-100 hover:bg-stone-200 text-stone-600 text-xs font-semibold transition-colors self-start sm:self-center">
                        Reset
                    </a>
                @endif
            </form>

            <!-- Create Product Button -->
            <button type="button" onclick="openCreateModal()" 
                    class="inline-flex items-center justify-center gap-2 px-5 py-2.5 rounded-xl bg-[#f97316] hover:bg-[#ea580c] text-white font-bold text-xs shadow-md shadow-orange-500/25 transition-all active:scale-95 shrink-0 cursor-pointer">
                <i data-lucide="plus-circle" class="w-4 h-4"></i>
                <span>Tambah Produk Baru</span>
            </button>
        </div>

        <!-- Table Listing -->
        <div class="overflow-x-auto">
            <table class="w-full text-left text-xs text-stone-600">
                <thead class="bg-stone-50/80 text-[11px] font-extrabold uppercase tracking-wider text-stone-500 border-b border-stone-100">
                    <tr>
                        <th class="py-3 px-3 sm:px-4">Produk</th>
                        <th class="py-3 px-2.5 whitespace-nowrap">Kategori</th>
                        <th class="py-3 px-2.5 whitespace-nowrap">Harga Satuan</th>
                        <th class="py-3 px-2.5 whitespace-nowrap">Stok Fisik</th>
                        <th class="py-3 px-2.5 whitespace-nowrap">Status</th>
                        <th class="py-3 px-3 sm:px-4 text-right whitespace-nowrap">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-stone-100">
                    @forelse($products as $product)
                    <tr class="hover:bg-orange-50/20 transition-colors">
                        <td class="py-3 px-3 sm:px-4">
                            <div class="flex items-center gap-2.5">
                                <div class="w-10 h-10 rounded-xl bg-stone-100 border border-stone-200 overflow-hidden shrink-0">
                                    <img src="{{ $product->image_url }}" 
                                         alt="{{ $product->name }}" 
                                         class="w-full h-full object-cover">
                                </div>
                                <div class="min-w-0">
                                    <h4 class="font-bold text-[#131b2e] text-xs sm:text-sm truncate max-w-[180px] xl:max-w-[260px]">{{ $product->name }}</h4>
                                    <span class="text-[10px] text-stone-400 block truncate max-w-[180px] xl:max-w-[260px] font-mono">slug: {{ $product->slug }}</span>
                                </div>
                            </div>
                        </td>
                        <td class="py-3 px-2.5 whitespace-nowrap">
                            <span class="inline-flex items-center px-2.5 py-1 rounded-full text-[10px] font-bold bg-stone-100 text-stone-700 whitespace-nowrap">
                                {{ $product->category->name ?? 'Tanpa Kategori' }}
                            </span>
                        </td>
                        <td class="py-3 px-2.5 font-black text-[#131b2e] text-xs sm:text-sm whitespace-nowrap">
                            {{ $product->formatted_price }}
                        </td>
                        <td class="py-3 px-2.5 whitespace-nowrap">
                            @if($product->stock >= 5)
                                <span class="inline-flex items-center px-2.5 py-1 rounded-full text-[10px] font-bold bg-emerald-50 text-emerald-700 border border-emerald-200/70">
                                    {{ $product->stock }} pcs
                                </span>
                            @elseif($product->stock > 0)
                                <span class="inline-flex items-center px-2.5 py-1 rounded-full text-[10px] font-bold bg-amber-50 text-amber-700 border border-amber-200/70">
                                    Sisa {{ $product->stock }}
                                </span>
                            @else
                                <span class="inline-flex items-center px-2.5 py-1 rounded-full text-[10px] font-bold bg-rose-50 text-rose-700 border border-rose-200/70">
                                    Habis (0)
                                </span>
                            @endif
                        </td>
                        <td class="py-3 px-2.5 whitespace-nowrap">
                            @if($product->is_active)
                                <span class="inline-flex items-center px-2.5 py-1 rounded-full text-[10px] font-bold bg-emerald-100 text-emerald-800 border border-emerald-200">
                                    Aktif
                                </span>
                            @else
                                <span class="inline-flex items-center px-2.5 py-1 rounded-full text-[10px] font-bold bg-stone-200 text-stone-700 border border-stone-300">
                                    Nonaktif
                                </span>
                            @endif
                        </td>
                        <td class="py-3 px-3 sm:px-4 text-right whitespace-nowrap">
                            <div class="flex items-center justify-end gap-1.5">
                                <button type="button" 
                                        onclick="openEditModal({{ json_encode($product) }})"
                                        class="p-2 rounded-xl text-stone-600 hover:text-[#f97316] hover:bg-orange-50 transition-colors cursor-pointer"
                                        title="Edit Produk">
                                    <i data-lucide="edit-3" class="w-4 h-4"></i>
                                </button>
                                <button type="button" 
                                        onclick="openDeleteModal('{{ $product->id }}', '{{ addslashes($product->name) }}')"
                                        class="p-2 rounded-xl text-stone-400 hover:text-rose-600 hover:bg-rose-50 transition-colors cursor-pointer"
                                        title="Hapus Produk">
                                    <i data-lucide="trash-2" class="w-4 h-4"></i>
                                </button>
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="6" class="py-12 text-center text-stone-400">
                            <div class="w-12 h-12 rounded-full bg-stone-100 flex items-center justify-center mx-auto mb-3 text-stone-400">
                                <i data-lucide="package-search" class="w-6 h-6"></i>
                            </div>
                            <p class="font-bold text-stone-600">Tidak ada produk ditemukan.</p>
                            <p class="text-[11px] mt-1">Coba sesuaikan kata kunci pencarian atau filter kategori Anda.</p>
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <!-- Pagination -->
        @if($products->hasPages())
        <div class="p-4 border-t border-stone-100 bg-stone-50/50">
            {{ $products->links() }}
        </div>
        @endif

    </div>

</div>

<!-- Modal 1: Tambah Produk Baru -->
<div id="modal-create-product" class="fixed inset-0 z-50 hidden" aria-hidden="true" role="dialog">
    <div class="fixed inset-0 bg-stone-900/60 backdrop-blur-xs transition-opacity" onclick="closeCreateModal()"></div>
    
    <div class="fixed inset-0 z-10 overflow-y-auto p-4 sm:p-6 flex items-center justify-center">
        <div class="bg-white rounded-3xl shadow-2xl border border-stone-200 max-w-xl w-full my-8 overflow-hidden transform transition-all">
            
            <div class="p-6 border-b border-stone-100 flex items-center justify-between bg-stone-50/50">
                <div class="flex items-center gap-2.5">
                    <div class="w-9 h-9 rounded-xl bg-orange-100 text-[#f97316] flex items-center justify-center">
                        <i data-lucide="plus-circle" class="w-5 h-5"></i>
                    </div>
                    <div>
                        <h3 class="font-bold text-[#131b2e] text-base">Tambah Produk Baru</h3>
                        <p class="text-stone-400 text-xs">Simpan produk baru ke database toko</p>
                    </div>
                </div>
                <button type="button" onclick="closeCreateModal()" class="p-1.5 rounded-full text-stone-400 hover:text-stone-700 hover:bg-stone-200 transition-colors">
                    <i data-lucide="x" class="w-5 h-5"></i>
                </button>
            </div>

            <form action="{{ route('admin.products.store') }}" method="POST" enctype="multipart/form-data" class="p-6 space-y-4">
                @csrf
                <div>
                    <label class="block text-xs font-bold text-stone-700 mb-1">Nama Produk *</label>
                    <input type="text" name="name" required placeholder="Contoh: Royal Canin Kitten 2kg"
                           class="w-full px-4 py-2.5 rounded-xl border border-stone-200 text-xs text-[#131b2e] focus:outline-none focus:ring-2 focus:ring-[#f97316]">
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div>
                        <label class="block text-xs font-bold text-stone-700 mb-1">Kategori *</label>
                        <select name="category_id" required
                                class="w-full px-4 py-2.5 rounded-xl border border-stone-200 text-xs text-[#131b2e] focus:outline-none focus:ring-2 focus:ring-[#f97316]">
                            @foreach($categories as $cat)
                                <option value="{{ $cat->id }}">{{ $cat->name }}</option>
                            @endforeach
                        </select>
                    </div>

                    <div>
                        <label class="block text-xs font-bold text-stone-700 mb-1">Harga Jual (Rp) *</label>
                        <input type="number" name="price" required min="0" step="500" placeholder="Contoh: 125000"
                               class="w-full px-4 py-2.5 rounded-xl border border-stone-200 text-xs text-[#131b2e] focus:outline-none focus:ring-2 focus:ring-[#f97316]">
                    </div>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div>
                        <label class="block text-xs font-bold text-stone-700 mb-1">Stok Fisik (pcs) *</label>
                        <input type="number" name="stock" required min="0" value="10"
                               class="w-full px-4 py-2.5 rounded-xl border border-stone-200 text-xs text-[#131b2e] focus:outline-none focus:ring-2 focus:ring-[#f97316]">
                    </div>

                    <div>
                        <label class="block text-xs font-bold text-stone-700 mb-1">Foto / Gambar Produk</label>
                        <div class="flex items-center gap-3">
                            <div class="w-12 h-12 rounded-xl bg-stone-100 border border-stone-200 overflow-hidden shrink-0 flex items-center justify-center">
                                <img id="create-image-preview" src="{{ asset('images/rc-babycat.jpg') }}" alt="Preview" class="w-full h-full object-cover">
                            </div>
                            <div class="flex-1 min-w-0">
                                <input type="file" name="image_file" accept="image/*"
                                       class="w-full text-xs text-stone-500 file:mr-2.5 file:py-1.5 file:px-3 file:rounded-xl file:border-0 file:text-xs file:font-bold file:bg-orange-50 file:text-[#f97316] hover:file:bg-orange-100 cursor-pointer"
                                       onchange="previewProductImage(this, 'create-image-preview')">
                                <span class="text-[10px] text-stone-400 block mt-0.5">Format: JPG, PNG, WEBP (Maks. 3MB)</span>
                            </div>
                        </div>
                    </div>
                </div>

                <div>
                    <label class="block text-xs font-bold text-stone-700 mb-1">Deskripsi & Kandungan Nutrisi</label>
                    <textarea name="description" rows="3" placeholder="Informasi detail mengenai produk, komposisi pakan atau aturan pakai..."
                              class="w-full px-4 py-2.5 rounded-xl border border-stone-200 text-xs text-[#131b2e] focus:outline-none focus:ring-2 focus:ring-[#f97316]"></textarea>
                </div>

                <div class="pt-2">
                    <label class="inline-flex items-center gap-2 cursor-pointer text-xs font-semibold text-stone-700">
                        <input type="checkbox" name="is_active" value="1" checked class="rounded text-[#f97316] focus:ring-[#f97316]">
                        <span>Status Aktif (Tampil di Toko)</span>
                    </label>
                </div>

                <div class="pt-4 border-t border-stone-100 flex items-center justify-end gap-2.5">
                    <button type="button" onclick="closeCreateModal()" class="px-4 py-2.5 rounded-xl text-stone-600 hover:bg-stone-100 text-xs font-bold transition-colors">
                        Batal
                    </button>
                    <button type="submit" class="px-6 py-2.5 rounded-xl bg-[#f97316] hover:bg-[#ea580c] text-white text-xs font-bold shadow-md shadow-orange-500/20 active:scale-95 transition-all">
                        Simpan ke Database
                    </button>
                </div>
            </form>

        </div>
    </div>
</div>

<!-- Modal 2: Edit Produk -->
<div id="modal-edit-product" class="fixed inset-0 z-50 hidden" aria-hidden="true" role="dialog">
    <div class="fixed inset-0 bg-stone-900/60 backdrop-blur-xs transition-opacity" onclick="closeEditModal()"></div>
    
    <div class="fixed inset-0 z-10 overflow-y-auto p-4 sm:p-6 flex items-center justify-center">
        <div class="bg-white rounded-3xl shadow-2xl border border-stone-200 max-w-xl w-full my-8 overflow-hidden transform transition-all">
            
            <div class="p-6 border-b border-stone-100 flex items-center justify-between bg-stone-50/50">
                <div class="flex items-center gap-2.5">
                    <div class="w-9 h-9 rounded-xl bg-orange-100 text-[#f97316] flex items-center justify-center">
                        <i data-lucide="edit-3" class="w-5 h-5"></i>
                    </div>
                    <div>
                        <h3 class="font-bold text-[#131b2e] text-base">Edit Informasi Produk</h3>
                        <p class="text-stone-400 text-xs">Perbarui harga, stok atau rincian produk</p>
                    </div>
                </div>
                <button type="button" onclick="closeEditModal()" class="p-1.5 rounded-full text-stone-400 hover:text-stone-700 hover:bg-stone-200 transition-colors">
                    <i data-lucide="x" class="w-5 h-5"></i>
                </button>
            </div>

            <form id="form-edit-product" method="POST" enctype="multipart/form-data" class="p-6 space-y-4">
                @csrf
                @method('PUT')
                
                <div>
                    <label class="block text-xs font-bold text-stone-700 mb-1">Nama Produk *</label>
                    <input type="text" id="edit-name" name="name" required
                           class="w-full px-4 py-2.5 rounded-xl border border-stone-200 text-xs text-[#131b2e] focus:outline-none focus:ring-2 focus:ring-[#f97316]">
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div>
                        <label class="block text-xs font-bold text-stone-700 mb-1">Kategori *</label>
                        <select id="edit-category-id" name="category_id" required
                                class="w-full px-4 py-2.5 rounded-xl border border-stone-200 text-xs text-[#131b2e] focus:outline-none focus:ring-2 focus:ring-[#f97316]">
                            @foreach($categories as $cat)
                                <option value="{{ $cat->id }}">{{ $cat->name }}</option>
                            @endforeach
                        </select>
                    </div>

                    <div>
                        <label class="block text-xs font-bold text-stone-700 mb-1">Harga Jual (Rp) *</label>
                        <input type="number" id="edit-price" name="price" required min="0" step="500"
                               class="w-full px-4 py-2.5 rounded-xl border border-stone-200 text-xs text-[#131b2e] focus:outline-none focus:ring-2 focus:ring-[#f97316]">
                    </div>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div>
                        <label class="block text-xs font-bold text-stone-700 mb-1">Stok Fisik (pcs) *</label>
                        <input type="number" id="edit-stock" name="stock" required min="0"
                               class="w-full px-4 py-2.5 rounded-xl border border-stone-200 text-xs text-[#131b2e] focus:outline-none focus:ring-2 focus:ring-[#f97316]">
                    </div>

                    <div>
                        <label class="block text-xs font-bold text-stone-700 mb-1">Foto / Gambar Produk</label>
                        <div class="flex items-center gap-3">
                            <div class="w-12 h-12 rounded-xl bg-stone-100 border border-stone-200 overflow-hidden shrink-0 flex items-center justify-center">
                                <img id="edit-image-preview" src="{{ asset('images/rc-babycat.jpg') }}" alt="Preview" class="w-full h-full object-cover">
                            </div>
                            <div class="flex-1 min-w-0">
                                <input type="file" name="image_file" accept="image/*"
                                       class="w-full text-xs text-stone-500 file:mr-2.5 file:py-1.5 file:px-3 file:rounded-xl file:border-0 file:text-xs file:font-bold file:bg-orange-50 file:text-[#f97316] hover:file:bg-orange-100 cursor-pointer"
                                       onchange="previewProductImage(this, 'edit-image-preview')">
                                <input type="hidden" id="edit-image" name="image">
                                <span class="text-[10px] text-stone-400 block mt-0.5">Unggah gambar baru untuk mengganti</span>
                            </div>
                        </div>
                    </div>
                </div>

                <div>
                    <label class="block text-xs font-bold text-stone-700 mb-1">Deskripsi</label>
                    <textarea id="edit-description" name="description" rows="3"
                              class="w-full px-4 py-2.5 rounded-xl border border-stone-200 text-xs text-[#131b2e] focus:outline-none focus:ring-2 focus:ring-[#f97316]"></textarea>
                </div>

                <div class="pt-2">
                    <label class="inline-flex items-center gap-2 cursor-pointer text-xs font-semibold text-stone-700">
                        <input type="checkbox" id="edit-is-active" name="is_active" value="1" class="rounded text-[#f97316] focus:ring-[#f97316]">
                        <span>Status Aktif (Tampil di Toko)</span>
                    </label>
                </div>

                <div class="pt-4 border-t border-stone-100 flex items-center justify-end gap-2.5">
                    <button type="button" onclick="closeEditModal()" class="px-4 py-2.5 rounded-xl text-stone-600 hover:bg-stone-100 text-xs font-bold transition-colors">
                        Batal
                    </button>
                    <button type="submit" class="px-6 py-2.5 rounded-xl bg-[#f97316] hover:bg-[#ea580c] text-white text-xs font-bold shadow-md shadow-orange-500/20 active:scale-95 transition-all">
                        Perbarui Data Produk
                    </button>
                </div>
            </form>

        </div>
    </div>
</div>

<!-- Modal 3: Hapus Produk -->
<div id="modal-delete-product" class="fixed inset-0 z-50 hidden" aria-hidden="true" role="dialog">
    <div class="fixed inset-0 bg-stone-900/60 backdrop-blur-xs transition-opacity" onclick="closeDeleteModal()"></div>
    
    <div class="fixed inset-0 z-10 overflow-y-auto p-4 flex items-center justify-center">
        <div class="bg-white rounded-3xl shadow-2xl border border-stone-200 max-w-md w-full my-8 p-6 text-center space-y-4">
            <div class="w-14 h-14 rounded-full bg-rose-100 text-rose-600 flex items-center justify-center mx-auto">
                <i data-lucide="trash-2" class="w-7 h-7"></i>
            </div>
            <h3 class="text-base font-extrabold text-[#131b2e]">Konfirmasi Hapus Produk</h3>
            <p class="text-xs text-stone-500 leading-relaxed">
                Apakah Anda yakin ingin menghapus produk <strong id="delete-product-name" class="text-stone-800"></strong> dari database?
            </p>

            <form id="form-delete-product" method="POST" class="pt-3 flex items-center justify-center gap-3">
                @csrf
                @method('DELETE')
                <button type="button" onclick="closeDeleteModal()" class="px-5 py-2.5 rounded-xl text-stone-600 hover:bg-stone-100 text-xs font-bold transition-colors">
                    Batalkan
                </button>
                <button type="submit" class="px-6 py-2.5 rounded-xl bg-rose-600 hover:bg-rose-700 text-white text-xs font-bold shadow-md shadow-rose-600/25 active:scale-95 transition-all">
                    Ya, Hapus Produk
                </button>
            </form>
        </div>
    </div>
</div>

@endsection

@push('scripts')
<script>
    function previewProductImage(input, previewId) {
        if (input.files && input.files[0]) {
            const reader = new FileReader();
            reader.onload = function(e) {
                const previewEl = document.getElementById(previewId);
                if (previewEl) {
                    previewEl.src = e.target.result;
                }
            };
            reader.readAsDataURL(input.files[0]);
        }
    }

    function openCreateModal() {
        const preview = document.getElementById('create-image-preview');
        if (preview) {
            preview.src = '{{ asset("images/rc-babycat.jpg") }}';
        }
        document.getElementById('modal-create-product').classList.remove('hidden');
    }
    function closeCreateModal() {
        document.getElementById('modal-create-product').classList.add('hidden');
    }

    function openEditModal(product) {
        document.getElementById('form-edit-product').action = `/admin/products/${product.id}`;
        document.getElementById('edit-name').value = product.name || '';
        document.getElementById('edit-category-id').value = product.category_id || '';
        document.getElementById('edit-price').value = product.price || '';
        document.getElementById('edit-stock').value = product.stock || 0;
        document.getElementById('edit-image').value = product.image || '';
        document.getElementById('edit-description').value = product.description || '';
        document.getElementById('edit-is-active').checked = !!product.is_active;

        const preview = document.getElementById('edit-image-preview');
        if (preview) {
            preview.src = product.image_url || '{{ asset("images/rc-babycat.jpg") }}';
        }
        const fileInput = document.querySelector('#modal-edit-product input[type="file"]');
        if (fileInput) {
            fileInput.value = '';
        }

        document.getElementById('modal-edit-product').classList.remove('hidden');
    }
    function closeEditModal() {
        document.getElementById('modal-edit-product').classList.add('hidden');
    }

    function openDeleteModal(productId, productName) {
        document.getElementById('form-delete-product').action = `/admin/products/${productId}`;
        document.getElementById('delete-product-name').textContent = `"${productName}"`;
        document.getElementById('modal-delete-product').classList.remove('hidden');
    }
    function closeDeleteModal() {
        document.getElementById('modal-delete-product').classList.add('hidden');
    }
</script>
@endpush
