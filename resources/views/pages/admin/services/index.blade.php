@extends('layouts.admin')

@section('title', 'Kelola Paket Layanan')
@section('page_title', 'Layanan Pet Care')
@section('page_subtitle', 'Atur paket grooming salon, layanan dokter hewan & vaksinasi, serta penitipan pet hotel.')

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
                <span class="text-[10px] sm:text-[11px] font-bold text-stone-500 uppercase tracking-wider leading-tight block">Total Layanan</span>
                <span class="text-xl sm:text-2xl font-black text-[#131b2e] mt-1 block">{{ $totalServices }}</span>
                <span class="text-[10px] sm:text-[11px] text-stone-500 font-medium leading-snug block">{{ $activeCount }} aktif &amp; dapat dipesan</span>
            </div>
            <div class="w-8 h-8 sm:w-10 sm:h-10 rounded-xl sm:rounded-2xl bg-stone-100 text-stone-600 flex items-center justify-center shrink-0 border border-stone-200/60 group-hover:bg-orange-50 group-hover:text-[#f97316] group-hover:border-orange-200 transition-colors">
                <i data-lucide="sparkles" class="w-4 h-4 sm:w-5 sm:h-5"></i>
            </div>
        </div>

        <div class="bg-white rounded-2xl sm:rounded-3xl p-3.5 sm:p-5 border border-stone-200/90 shadow-xs flex items-start sm:items-center justify-between gap-2 group hover:shadow-md transition-all">
            <div class="min-w-0">
                <span class="text-[10px] sm:text-[11px] font-bold text-stone-500 uppercase tracking-wider leading-tight block">Grooming Salon</span>
                <span class="text-xl sm:text-2xl font-black text-[#131b2e] mt-1 block">{{ $groomingCount }}</span>
                <span class="text-[10px] sm:text-[11px] text-stone-500 font-medium leading-snug block">Mandi, potong kuku &amp; spa</span>
            </div>
            <div class="w-8 h-8 sm:w-10 sm:h-10 rounded-xl sm:rounded-2xl bg-stone-100 text-stone-600 flex items-center justify-center shrink-0 border border-stone-200/60 group-hover:bg-orange-50 group-hover:text-[#f97316] group-hover:border-orange-200 transition-colors">
                <i data-lucide="scissors" class="w-4 h-4 sm:w-5 sm:h-5"></i>
            </div>
        </div>

        <div class="bg-white rounded-2xl sm:rounded-3xl p-3.5 sm:p-5 border border-stone-200/90 shadow-xs flex items-start sm:items-center justify-between gap-2 group hover:shadow-md transition-all">
            <div class="min-w-0">
                <span class="text-[10px] sm:text-[11px] font-bold text-stone-500 uppercase tracking-wider leading-tight block">Dokter Hewan</span>
                <span class="text-xl sm:text-2xl font-black text-[#131b2e] mt-1 block">{{ $vetCount ?? 0 }}</span>
                <span class="text-[10px] sm:text-[11px] text-stone-500 font-medium leading-snug block">Klinik, vaksinasi &amp; lab</span>
            </div>
            <div class="w-8 h-8 sm:w-10 sm:h-10 rounded-xl sm:rounded-2xl bg-stone-100 text-stone-600 flex items-center justify-center shrink-0 border border-stone-200/60 group-hover:bg-orange-50 group-hover:text-[#f97316] group-hover:border-orange-200 transition-colors">
                <i data-lucide="stethoscope" class="w-4 h-4 sm:w-5 sm:h-5"></i>
            </div>
        </div>

        <div class="bg-white rounded-2xl sm:rounded-3xl p-3.5 sm:p-5 border border-stone-200/90 shadow-xs flex items-start sm:items-center justify-between gap-2 group hover:shadow-md transition-all">
            <div class="min-w-0">
                <span class="text-[10px] sm:text-[11px] font-bold text-stone-500 uppercase tracking-wider leading-tight block">Pet Hotel / Boarding</span>
                <span class="text-xl sm:text-2xl font-black text-[#131b2e] mt-1 block">{{ $boardingCount }}</span>
                <span class="text-[10px] sm:text-[11px] text-stone-500 font-medium leading-snug block">Penitipan ber-AC 24 jam</span>
            </div>
            <div class="w-8 h-8 sm:w-10 sm:h-10 rounded-xl sm:rounded-2xl bg-stone-100 text-stone-600 flex items-center justify-center shrink-0 border border-stone-200/60 group-hover:bg-orange-50 group-hover:text-[#f97316] group-hover:border-orange-200 transition-colors">
                <i data-lucide="home" class="w-4 h-4 sm:w-5 sm:h-5"></i>
            </div>
        </div>
    </div>

    <!-- Main Table Container -->
    <div class="bg-white rounded-3xl border border-stone-200/90 shadow-xs overflow-hidden">
        
        <!-- Header Controls: Search, Filters & Action Button -->
        <div class="p-4 sm:p-5 border-b border-stone-100">
            <form method="GET" action="{{ route('admin.services.index') }}" class="space-y-3">
                <div class="flex flex-col lg:flex-row lg:items-center gap-2.5">
                    <div class="relative w-full lg:flex-1 lg:min-w-[200px]">
                        <input type="text" name="search" value="{{ request('search') }}" placeholder="Cari nama paket layanan..."
                               class="w-full pl-9 pr-4 py-2 rounded-xl border border-stone-200 bg-stone-50 text-xs text-[#131b2e] focus:outline-none focus:ring-2 focus:ring-[#f97316] focus:bg-white transition-all">
                        <i data-lucide="search" class="w-4 h-4 text-stone-400 absolute left-3 top-2.5"></i>
                    </div>

                    @if(request('search') || request('service_type') || request()->filled('is_active') || (request('sort') && request('sort') !== 'latest'))
                    <a href="{{ route('admin.services.index') }}" class="px-3 py-2 text-xs font-semibold text-rose-500 hover:text-rose-700 inline-flex items-center gap-1 self-start lg:self-center whitespace-nowrap shrink-0">
                        <i data-lucide="rotate-ccw" class="w-3.5 h-3.5"></i> Reset
                    </a>
                    @endif

                    <button type="button" onclick="openCreateServiceModal()"
                            class="w-full lg:w-auto px-4 py-2.5 lg:py-2 rounded-xl bg-[#f97316] hover:bg-[#ea580c] text-white text-xs font-bold shadow-md shadow-[#f97316]/20 transition-all inline-flex items-center justify-center gap-2 shrink-0 cursor-pointer whitespace-nowrap">
                        <i data-lucide="plus-circle" class="w-4 h-4"></i>
                        <span>Tambah Paket Layanan</span>
                    </button>
                </div>

                <div class="grid grid-cols-2 sm:grid-cols-3 gap-2">
                    <select name="service_type" onchange="this.form.submit()"
                            class="w-full min-w-0 px-2.5 py-2 rounded-xl border border-stone-200 bg-stone-50 text-xs text-stone-700 font-medium focus:outline-none focus:ring-2 focus:ring-[#f97316] focus:bg-white">
                        <option value="">Semua Kategori</option>
                        <option value="grooming" {{ request('service_type') === 'grooming' ? 'selected' : '' }}>Grooming Salon</option>
                        <option value="vet" {{ request('service_type') === 'vet' ? 'selected' : '' }}>Dokter Hewan &amp; Vaksinasi</option>
                        <option value="boarding" {{ request('service_type') === 'boarding' ? 'selected' : '' }}>Pet Hotel / Penitipan</option>
                    </select>

                    <select name="is_active" onchange="this.form.submit()" aria-label="Status paket"
                            class="w-full min-w-0 px-2.5 py-2 rounded-xl border border-stone-200 bg-stone-50 text-xs text-stone-700 font-medium focus:outline-none focus:ring-2 focus:ring-[#f97316] focus:bg-white">
                        <option value="">Semua Status</option>
                        <option value="1" {{ request('is_active') === '1' ? 'selected' : '' }}>Aktif</option>
                        <option value="0" {{ request('is_active') === '0' ? 'selected' : '' }}>Nonaktif</option>
                    </select>

                    <select name="sort" onchange="this.form.submit()" aria-label="Urutkan layanan"
                            class="w-full min-w-0 px-2.5 py-2 rounded-xl border border-stone-200 bg-stone-50 text-xs text-stone-700 font-medium focus:outline-none focus:ring-2 focus:ring-[#f97316] focus:bg-white col-span-2 sm:col-span-1">
                        <option value="latest" {{ request('sort', 'latest') === 'latest' ? 'selected' : '' }}>Urutkan: Terbaru</option>
                        <option value="price_asc" {{ request('sort') === 'price_asc' ? 'selected' : '' }}>Harga Termurah</option>
                        <option value="price_desc" {{ request('sort') === 'price_desc' ? 'selected' : '' }}>Harga Termahal</option>
                        <option value="name_asc" {{ request('sort') === 'name_asc' ? 'selected' : '' }}>Nama A–Z</option>
                    </select>
                </div>
            </form>
        </div>

        <!-- Table View -->
        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse">
                <thead>
                    <tr class="bg-stone-50/70 border-b border-stone-200 text-[11px] font-bold text-stone-400 uppercase tracking-wider">
                        <th class="py-3 px-4 whitespace-nowrap">Nama Paket &amp; Durasi</th>
                        <th class="py-3 px-3 whitespace-nowrap">Tipe Layanan</th>
                        <th class="py-3 px-3 whitespace-nowrap">Tarif</th>
                        <th class="py-3 px-3 whitespace-nowrap">Deskripsi</th>
                        <th class="py-3 px-3 whitespace-nowrap">Booking</th>
                        <th class="py-3 px-3 whitespace-nowrap">Status</th>
                        <th class="py-3 px-4 whitespace-nowrap">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-stone-100 text-xs text-stone-600">
                    @forelse($services as $service)
                    <tr class="hover:bg-stone-50/50 transition-colors">
                        
                        <!-- Name & Duration -->
                        <td class="py-3 px-4 align-middle min-w-[165px] max-w-[210px]">
                            <div class="flex items-center justify-start gap-2.5">
                                <div class="w-8 h-8 rounded-xl flex items-center justify-center shrink-0
                                    {{ $service->service_type === 'grooming' ? 'bg-blue-50 text-blue-600' : ($service->service_type === 'vet' ? 'bg-emerald-50 text-emerald-600' : 'bg-purple-50 text-purple-600') }}">
                                    @if($service->service_type === 'grooming')
                                        <i data-lucide="scissors" class="w-4 h-4"></i>
                                    @elseif($service->service_type === 'vet')
                                        <i data-lucide="stethoscope" class="w-4 h-4"></i>
                                    @else
                                        <i data-lucide="home" class="w-4 h-4"></i>
                                    @endif
                                </div>
                                <div class="min-w-0">
                                    <h4 class="font-bold text-[#131b2e] leading-snug">{{ $service->name }}</h4>
                                    <span class="text-[10px] text-stone-400 font-medium block leading-tight">{{ $service->duration_label ?? 'per sesi' }}</span>
                                </div>
                            </div>
                        </td>

                        <!-- Service Type Badge -->
                        <td class="py-3 px-3 align-middle whitespace-nowrap">
                            @if($service->service_type === 'grooming')
                                <span class="px-2 py-0.5 rounded-full text-[10px] font-bold bg-blue-50 text-blue-700 border border-blue-200 whitespace-nowrap">
                                    Grooming Salon
                                </span>
                            @elseif($service->service_type === 'vet')
                                <span class="px-2 py-0.5 rounded-full text-[10px] font-bold bg-emerald-50 text-emerald-700 border border-emerald-200 whitespace-nowrap">
                                    Dokter Hewan &amp; Vaksinasi
                                </span>
                            @else
                                <span class="px-2 py-0.5 rounded-full text-[10px] font-bold bg-purple-50 text-purple-700 border border-purple-200 whitespace-nowrap">
                                    Pet Hotel / Penitipan
                                </span>
                            @endif
                        </td>

                        <!-- Price -->
                        <td class="py-3 px-3 align-middle font-black text-[#131b2e] whitespace-nowrap">
                            Rp {{ number_format($service->price, 0, ',', '.') }}
                        </td>

                        <!-- Description -->
                        <td class="py-3 px-3 align-middle max-w-[140px] xl:max-w-[180px] truncate text-stone-500 font-normal" title="{{ $service->description ?: '' }}">
                            {{ $service->description ? \Illuminate\Support\Str::limit($service->description, 28) : '-' }}
                        </td>

                        <!-- Total Booking count -->
                        <td class="py-3 px-3 align-middle whitespace-nowrap">
                            <span class="px-2 py-0.5 rounded-lg bg-stone-100 text-[11px] font-semibold text-stone-600 whitespace-nowrap">
                                {{ $service->bookings_count }}x
                            </span>
                        </td>

                        <!-- Status Aktif -->
                        <td class="py-3 px-3 align-middle whitespace-nowrap">
                            @if($service->is_active)
                                <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-[10px] font-bold bg-emerald-50 text-emerald-700 border border-emerald-200 whitespace-nowrap">
                                    Aktif
                                </span>
                            @else
                                <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-[10px] font-bold bg-stone-100 text-stone-500 border border-stone-200 whitespace-nowrap">
                                    Nonaktif
                                </span>
                            @endif
                        </td>

                        <!-- Actions -->
                        <td class="py-3 px-4 align-middle whitespace-nowrap">
                            <div class="inline-flex items-center justify-start gap-1">
                                <button type="button"
                                        onclick="openEditServiceModal({{ json_encode($service) }})"
                                        class="p-1.5 rounded-xl bg-stone-100 hover:bg-orange-50 text-stone-600 hover:text-[#f97316] transition-colors cursor-pointer"
                                        title="Sunting Layanan">
                                    <i data-lucide="edit-3" class="w-4 h-4"></i>
                                </button>
                                
                                <button type="button"
                                        onclick="openDeleteServiceModal({{ $service->id }}, '{{ addslashes($service->name) }}', {{ $service->bookings_count }})"
                                        class="p-1.5 rounded-xl bg-stone-100 hover:bg-rose-50 text-stone-600 hover:text-rose-600 transition-colors cursor-pointer"
                                        title="Hapus Layanan">
                                    <i data-lucide="trash-2" class="w-4 h-4"></i>
                                </button>
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="7" class="py-12 text-center text-stone-400">
                            <i data-lucide="inbox" class="w-12 h-12 mx-auto stroke-1 mb-2"></i>
                            <p class="font-medium">Tidak ada paket layanan yang ditemukan.</p>
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <!-- Pagination -->
        @if($services->hasPages())
        <div class="p-4 border-t border-stone-100">
            {{ $services->links() }}
        </div>
        @endif

    </div>

</div>

<!-- MODAL: Tambah Paket Layanan -->
<div id="createServiceModal" class="fixed inset-0 z-50 hidden bg-[#131b2e]/60 backdrop-blur-xs flex items-center justify-center p-4 overflow-y-auto">
    <div class="bg-white rounded-3xl w-full max-w-xl shadow-2xl border border-stone-200 overflow-hidden my-8">
        <div class="p-6 border-b border-stone-100 flex items-center justify-between bg-stone-50/50">
            <div class="flex items-center gap-3">
                <div class="w-10 h-10 rounded-2xl bg-orange-50 text-[#f97316] flex items-center justify-center">
                    <i data-lucide="plus-circle" class="w-5 h-5"></i>
                </div>
                <div>
                    <h3 class="font-extrabold text-base text-[#131b2e]">Tambah Paket Layanan Baru</h3>
                    <p class="text-xs text-stone-400">Isi detail paket perawatan, grooming, klinik atau pet hotel</p>
                </div>
            </div>
            <button type="button" onclick="closeCreateServiceModal()" class="text-stone-400 hover:text-stone-600 p-1">
                <i data-lucide="x" class="w-5 h-5"></i>
            </button>
        </div>

        <form action="{{ route('admin.services.store') }}" method="POST" class="p-6 space-y-4">
            @csrf

            <!-- Name -->
            <div>
                <label class="block text-xs font-bold text-stone-700 uppercase tracking-wider mb-1.5">Nama Layanan *</label>
                <input type="text" name="name" required placeholder="Contoh: Basic Grooming Kucing"
                       class="w-full px-4 py-2.5 rounded-xl border border-stone-200 text-xs focus:ring-2 focus:ring-[#f97316] focus:outline-none">
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <!-- Service Type -->
                <div>
                    <label class="block text-xs font-bold text-stone-700 uppercase tracking-wider mb-1.5">Kategori Layanan *</label>
                    <select name="service_type" required
                            class="w-full px-4 py-2.5 rounded-xl border border-stone-200 text-xs focus:ring-2 focus:ring-[#f97316] focus:outline-none">
                        <option value="grooming">Grooming & Salon Anabul</option>
                        <option value="vet">Dokter Hewan & Vaksinasi</option>
                        <option value="boarding">Pet Hotel & Penitipan Anabul</option>
                    </select>
                </div>

                <!-- Price -->
                <div>
                    <label class="block text-xs font-bold text-stone-700 uppercase tracking-wider mb-1.5">Tarif Layanan (Rp) *</label>
                    <input type="number" name="price" required min="0" placeholder="50000"
                           class="w-full px-4 py-2.5 rounded-xl border border-stone-200 text-xs focus:ring-2 focus:ring-[#f97316] focus:outline-none">
                </div>
            </div>

            <!-- Duration Label -->
            <div>
                <label class="block text-xs font-bold text-stone-700 uppercase tracking-wider mb-1.5">Keterangan Durasi / Satuan</label>
                <input type="text" name="duration_label" placeholder="Contoh: per sesi 60 menit, per hari / malam"
                       class="w-full px-4 py-2.5 rounded-xl border border-stone-200 text-xs focus:ring-2 focus:ring-[#f97316] focus:outline-none">
            </div>

            <!-- Description -->
            <div>
                <label class="block text-xs font-bold text-stone-700 uppercase tracking-wider mb-1.5">Deskripsi Layanan & Fasilitas</label>
                <textarea name="description" rows="3" placeholder="Jelaskan fasilitas apa saja yang didapatkan oleh anabul..."
                          class="w-full px-4 py-2.5 rounded-xl border border-stone-200 text-xs focus:ring-2 focus:ring-[#f97316] focus:outline-none"></textarea>
            </div>

            <!-- Is Active Toggle -->
            <div class="pt-2">
                <label class="flex items-center gap-2 cursor-pointer">
                    <input type="checkbox" name="is_active" value="1" checked
                           class="w-4 h-4 rounded text-[#f97316] focus:ring-[#f97316]">
                    <span class="text-xs font-medium text-stone-700">Layanan ini langsung Aktif dan dapat dipesan pelanggan</span>
                </label>
            </div>

            <!-- Submit Button -->
            <div class="pt-4 border-t border-stone-100 flex items-center justify-end gap-3">
                <button type="button" onclick="closeCreateServiceModal()"
                        class="px-4 py-2.5 rounded-xl border border-stone-200 text-xs font-bold text-stone-600 hover:bg-stone-50">
                    Batal
                </button>
                <button type="submit"
                        class="px-5 py-2.5 rounded-xl bg-[#f97316] hover:bg-[#ea580c] text-white text-xs font-bold shadow-md shadow-[#f97316]/20">
                    Simpan Layanan
                </button>
            </div>
        </form>
    </div>
</div>

<!-- MODAL: Edit Paket Layanan -->
<div id="editServiceModal" class="fixed inset-0 z-50 hidden bg-[#131b2e]/60 backdrop-blur-xs flex items-center justify-center p-4 overflow-y-auto">
    <div class="bg-white rounded-3xl w-full max-w-xl shadow-2xl border border-stone-200 overflow-hidden my-8">
        <div class="p-6 border-b border-stone-100 flex items-center justify-between bg-stone-50/50">
            <div class="flex items-center gap-3">
                <div class="w-10 h-10 rounded-2xl bg-amber-50 text-amber-600 flex items-center justify-center">
                    <i data-lucide="edit-3" class="w-5 h-5"></i>
                </div>
                <div>
                    <h3 class="font-extrabold text-base text-[#131b2e]">Sunting Paket Layanan</h3>
                    <p class="text-xs text-stone-400">Ubah nama, kategori, tarif, atau deskripsi layanan</p>
                </div>
            </div>
            <button type="button" onclick="closeEditServiceModal()" class="text-stone-400 hover:text-stone-600 p-1">
                <i data-lucide="x" class="w-5 h-5"></i>
            </button>
        </div>

        <form id="editServiceForm" method="POST" class="p-6 space-y-4">
            @csrf
            @method('PUT')

            <!-- Name -->
            <div>
                <label class="block text-xs font-bold text-stone-700 uppercase tracking-wider mb-1.5">Nama Layanan *</label>
                <input type="text" name="name" id="edit_name" required
                       class="w-full px-4 py-2.5 rounded-xl border border-stone-200 text-xs focus:ring-2 focus:ring-[#f97316] focus:outline-none">
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <!-- Service Type -->
                <div>
                    <label class="block text-xs font-bold text-stone-700 uppercase tracking-wider mb-1.5">Kategori Layanan *</label>
                    <select name="service_type" id="edit_service_type" required
                            class="w-full px-4 py-2.5 rounded-xl border border-stone-200 text-xs focus:ring-2 focus:ring-[#f97316] focus:outline-none">
                        <option value="grooming">Grooming & Salon Anabul</option>
                        <option value="vet">Dokter Hewan & Vaksinasi</option>
                        <option value="boarding">Pet Hotel & Penitipan Anabul</option>
                    </select>
                </div>

                <!-- Price -->
                <div>
                    <label class="block text-xs font-bold text-stone-700 uppercase tracking-wider mb-1.5">Tarif Layanan (Rp) *</label>
                    <input type="number" name="price" id="edit_price" required min="0"
                           class="w-full px-4 py-2.5 rounded-xl border border-stone-200 text-xs focus:ring-2 focus:ring-[#f97316] focus:outline-none">
                </div>
            </div>

            <!-- Duration Label -->
            <div>
                <label class="block text-xs font-bold text-stone-700 uppercase tracking-wider mb-1.5">Keterangan Durasi / Satuan</label>
                <input type="text" name="duration_label" id="edit_duration_label"
                       class="w-full px-4 py-2.5 rounded-xl border border-stone-200 text-xs focus:ring-2 focus:ring-[#f97316] focus:outline-none">
            </div>

            <!-- Description -->
            <div>
                <label class="block text-xs font-bold text-stone-700 uppercase tracking-wider mb-1.5">Deskripsi Layanan & Fasilitas</label>
                <textarea name="description" id="edit_description" rows="3"
                          class="w-full px-4 py-2.5 rounded-xl border border-stone-200 text-xs focus:ring-2 focus:ring-[#f97316] focus:outline-none"></textarea>
            </div>

            <!-- Is Active Toggle -->
            <div class="pt-2">
                <label class="flex items-center gap-2 cursor-pointer">
                    <input type="checkbox" name="is_active" id="edit_is_active" value="1"
                           class="w-4 h-4 rounded text-[#f97316] focus:ring-[#f97316]">
                    <span class="text-xs font-medium text-stone-700">Layanan ini Aktif dan dapat dipesan pelanggan</span>
                </label>
            </div>

            <!-- Submit Button -->
            <div class="pt-4 border-t border-stone-100 flex items-center justify-end gap-3">
                <button type="button" onclick="closeEditServiceModal()"
                        class="px-4 py-2.5 rounded-xl border border-stone-200 text-xs font-bold text-stone-600 hover:bg-stone-50">
                    Batal
                </button>
                <button type="submit"
                        class="px-5 py-2.5 rounded-xl bg-[#f97316] hover:bg-[#ea580c] text-white text-xs font-bold shadow-md shadow-[#f97316]/20">
                    Perbarui Layanan
                </button>
            </div>
        </form>
    </div>
</div>

<!-- MODAL: Hapus Paket Layanan -->
<div id="deleteServiceModal" class="fixed inset-0 z-50 hidden bg-[#131b2e]/60 backdrop-blur-xs flex items-center justify-center p-4">
    <div class="bg-white rounded-3xl w-full max-w-md shadow-2xl border border-stone-200 overflow-hidden p-6 text-center">
        <div class="w-14 h-14 rounded-2xl bg-rose-50 text-rose-600 flex items-center justify-center mx-auto mb-4">
            <i data-lucide="alert-triangle" class="w-8 h-8"></i>
        </div>

        <h3 class="font-extrabold text-base text-[#131b2e] mb-1">Konfirmasi Hapus Layanan</h3>
        <p class="text-xs text-stone-500 mb-6">
            Apakah Anda yakin ingin menghapus paket <strong id="delete_service_name" class="text-stone-800"></strong>? Tindakan ini tidak dapat dibatalkan.
        </p>

        <form id="deleteServiceForm" method="POST" class="flex items-center justify-center gap-3">
            @csrf
            @method('DELETE')
            <button type="button" onclick="closeDeleteServiceModal()"
                    class="px-5 py-2.5 rounded-xl border border-stone-200 text-xs font-bold text-stone-600 hover:bg-stone-50">
                Batal
            </button>
            <button type="submit"
                    class="px-5 py-2.5 rounded-xl bg-rose-600 hover:bg-rose-700 text-white text-xs font-bold shadow-md shadow-rose-600/20">
                Ya, Hapus Paket
            </button>
        </form>
    </div>
</div>

<script>
    function openCreateServiceModal() {
        document.getElementById('createServiceModal').classList.remove('hidden');
        if (typeof lucide !== 'undefined') lucide.createIcons();
    }

    function closeCreateServiceModal() {
        document.getElementById('createServiceModal').classList.add('hidden');
    }

    function openEditServiceModal(service) {
        document.getElementById('editServiceForm').action = '/admin/services/' + service.id;
        document.getElementById('edit_name').value = service.name || '';
        document.getElementById('edit_service_type').value = service.service_type || 'grooming';
        document.getElementById('edit_price').value = service.price || 0;
        document.getElementById('edit_duration_label').value = service.duration_label || '';
        document.getElementById('edit_description').value = service.description || '';
        document.getElementById('edit_is_active').checked = !!service.is_active;

        document.getElementById('editServiceModal').classList.remove('hidden');
        if (typeof lucide !== 'undefined') lucide.createIcons();
    }

    function closeEditServiceModal() {
        document.getElementById('editServiceModal').classList.add('hidden');
    }

    function openDeleteServiceModal(id, name, bookingCount) {
        if (bookingCount > 0) {
            window.adminAlert({
                title: 'Layanan Tidak Bisa Dihapus',
                message: 'Paket layanan ini sudah memiliki ' + bookingCount + ' riwayat reservasi pelanggan dan tidak dapat dihapus untuk menjaga integritas data.',
                okText: 'Mengerti',
                variant: 'warning',
            });
            return;
        }

        document.getElementById('deleteServiceForm').action = '/admin/services/' + id;
        document.getElementById('delete_service_name').innerText = '"' + name + '"';
        document.getElementById('deleteServiceModal').classList.remove('hidden');
        if (typeof lucide !== 'undefined') lucide.createIcons();
    }

    function closeDeleteServiceModal() {
        document.getElementById('deleteServiceModal').classList.add('hidden');
    }
</script>
@endsection
