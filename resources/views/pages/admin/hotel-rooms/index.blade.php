@extends('layouts.admin')

@section('title', 'Kelola Kandang Penitipan')
@section('page_title', 'Kandang Penitipan')
@section('page_subtitle', 'Kelola daftar kandang VIP & Standard, status perawatan, serta pantau hunian hari ini.')

@section('content')
<div class="space-y-6">

    @if ($errors->any())
        <div class="p-4 rounded-2xl bg-red-50 border border-red-200 text-red-800 shadow-xs space-y-1">
            <div class="flex items-center gap-2 font-bold text-xs sm:text-sm">
                <i data-lucide="alert-circle" class="w-4 h-4 text-red-600"></i>
                <span>Ada kesalahan pada input formulir:</span>
            </div>
            <ul class="list-disc list-inside text-xs text-red-700 pl-2">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <!-- 4 Quick Stat Cards -->
    <div class="grid grid-cols-2 lg:grid-cols-4 gap-3 sm:gap-4">
        <div class="bg-white rounded-2xl sm:rounded-3xl p-3.5 sm:p-5 border border-stone-200/90 shadow-xs flex items-start sm:items-center justify-between gap-2 group hover:shadow-md transition-all">
            <div class="min-w-0">
                <span class="text-[10px] sm:text-[11px] font-bold text-stone-500 uppercase tracking-wider leading-tight block">Total Kandang</span>
                <span class="text-xl sm:text-2xl font-black text-[#131b2e] mt-1 block">{{ $totalRooms }}</span>
                <span class="text-[10px] sm:text-[11px] text-stone-500 font-medium leading-snug block">{{ $activeCount }} aktif siap pakai</span>
            </div>
            <div class="w-8 h-8 sm:w-10 sm:h-10 rounded-xl sm:rounded-2xl bg-stone-100 text-stone-600 flex items-center justify-center shrink-0 border border-stone-200/60 group-hover:bg-orange-50 group-hover:text-[#f97316] group-hover:border-orange-200 transition-colors">
                <i data-lucide="hotel" class="w-4 h-4 sm:w-5 sm:h-5"></i>
            </div>
        </div>

        <div class="bg-white rounded-2xl sm:rounded-3xl p-3.5 sm:p-5 border border-stone-200/90 shadow-xs flex items-start sm:items-center justify-between gap-2 group hover:shadow-md transition-all">
            <div class="min-w-0">
                <span class="text-[10px] sm:text-[11px] font-bold text-stone-500 uppercase tracking-wider leading-tight block">Kandang VIP</span>
                <span class="text-xl sm:text-2xl font-black text-[#131b2e] mt-1 block">{{ $vipCount }}</span>
                <span class="text-[10px] sm:text-[11px] text-stone-500 font-medium leading-snug block">Ruang privat ber-AC</span>
            </div>
            <div class="w-8 h-8 sm:w-10 sm:h-10 rounded-xl sm:rounded-2xl bg-stone-100 text-stone-600 flex items-center justify-center shrink-0 border border-stone-200/60 group-hover:bg-orange-50 group-hover:text-[#f97316] group-hover:border-orange-200 transition-colors">
                <i data-lucide="crown" class="w-4 h-4 sm:w-5 sm:h-5"></i>
            </div>
        </div>

        <div class="bg-white rounded-2xl sm:rounded-3xl p-3.5 sm:p-5 border border-stone-200/90 shadow-xs flex items-start sm:items-center justify-between gap-2 group hover:shadow-md transition-all">
            <div class="min-w-0">
                <span class="text-[10px] sm:text-[11px] font-bold text-stone-500 uppercase tracking-wider leading-tight block">Kandang Standard</span>
                <span class="text-xl sm:text-2xl font-black text-[#131b2e] mt-1 block">{{ $standardCount }}</span>
                <span class="text-[10px] sm:text-[11px] text-stone-500 font-medium leading-snug block">Ruang nyaman harian</span>
            </div>
            <div class="w-8 h-8 sm:w-10 sm:h-10 rounded-xl sm:rounded-2xl bg-stone-100 text-stone-600 flex items-center justify-center shrink-0 border border-stone-200/60 group-hover:bg-orange-50 group-hover:text-[#f97316] group-hover:border-orange-200 transition-colors">
                <i data-lucide="home" class="w-4 h-4 sm:w-5 sm:h-5"></i>
            </div>
        </div>

        <div class="bg-white rounded-2xl sm:rounded-3xl p-3.5 sm:p-5 border border-stone-200/90 shadow-xs flex items-start sm:items-center justify-between gap-2 group hover:shadow-md transition-all">
            <div class="min-w-0">
                <span class="text-[10px] sm:text-[11px] font-bold text-stone-500 uppercase tracking-wider leading-tight block">Terisi Hari Ini</span>
                <span class="text-xl sm:text-2xl font-black text-[#131b2e] mt-1 block">{{ $occupiedTodayCount }}</span>
                <span class="text-[10px] sm:text-[11px] text-stone-500 font-medium leading-snug block">Booking terpasang kandang</span>
            </div>
            <div class="w-8 h-8 sm:w-10 sm:h-10 rounded-xl sm:rounded-2xl bg-stone-100 text-stone-600 flex items-center justify-center shrink-0 border border-stone-200/60 group-hover:bg-orange-50 group-hover:text-[#f97316] group-hover:border-orange-200 transition-colors">
                <i data-lucide="paw-print" class="w-4 h-4 sm:w-5 sm:h-5"></i>
            </div>
        </div>
    </div>

    <!-- Main Table Card -->
    <div class="bg-white rounded-3xl border border-stone-200/90 shadow-xs overflow-hidden">

        <div class="p-4 sm:p-5 border-b border-stone-100">
            <form method="GET" action="{{ route('admin.hotel-rooms.index') }}" class="space-y-3">
                <div class="flex flex-col lg:flex-row lg:items-center gap-2.5">
                    <div class="relative w-full lg:flex-1 lg:min-w-[200px]">
                        <input type="text" name="search" value="{{ request('search') }}" placeholder="Cari kode atau label kandang..."
                               class="w-full pl-9 pr-4 py-2 rounded-xl border border-stone-200 bg-stone-50 text-xs text-[#131b2e] focus:outline-none focus:ring-2 focus:ring-[#f97316] focus:bg-white">
                        <i data-lucide="search" class="w-4 h-4 text-stone-400 absolute left-3 top-2.5"></i>
                    </div>

                    @if (request('search') || request('tier') || request('status') || request('occupancy'))
                        <a href="{{ route('admin.hotel-rooms.index') }}" class="px-2.5 py-2 text-xs font-semibold text-rose-500 hover:text-rose-700 inline-flex items-center gap-1 self-start lg:self-center whitespace-nowrap shrink-0">
                            <i data-lucide="rotate-ccw" class="w-3.5 h-3.5"></i> Reset
                        </a>
                    @endif

                    <button type="button" onclick="openCreateRoomModal()"
                            class="w-full lg:w-auto px-4 py-2.5 lg:py-2 rounded-xl bg-[#f97316] hover:bg-[#ea580c] text-white text-xs font-bold shadow-md shadow-[#f97316]/20 transition-all inline-flex items-center justify-center gap-2 shrink-0 cursor-pointer whitespace-nowrap">
                        <i data-lucide="plus-circle" class="w-4 h-4"></i>
                        <span>Tambah Kandang</span>
                    </button>
                </div>

                <div class="grid grid-cols-2 sm:grid-cols-3 gap-2">
                    <select name="tier" onchange="this.form.submit()"
                            class="w-full min-w-0 px-2.5 py-2 rounded-xl border border-stone-200 bg-stone-50 text-xs text-stone-700 font-medium focus:outline-none focus:ring-2 focus:ring-[#f97316] focus:bg-white">
                        <option value="">Semua Tipe</option>
                        <option value="vip" {{ request('tier') === 'vip' ? 'selected' : '' }}>VIP</option>
                        <option value="standard" {{ request('tier') === 'standard' ? 'selected' : '' }}>Standard</option>
                    </select>

                    <select name="status" onchange="this.form.submit()"
                            class="w-full min-w-0 px-2.5 py-2 rounded-xl border border-stone-200 bg-stone-50 text-xs text-stone-700 font-medium focus:outline-none focus:ring-2 focus:ring-[#f97316] focus:bg-white">
                        <option value="">Semua Status</option>
                        <option value="active" {{ request('status') === 'active' ? 'selected' : '' }}>Aktif</option>
                        <option value="maintenance" {{ request('status') === 'maintenance' ? 'selected' : '' }}>Perawatan</option>
                    </select>

                    <select name="occupancy" onchange="this.form.submit()" aria-label="Ketersediaan hari ini"
                            class="w-full min-w-0 px-2.5 py-2 rounded-xl border border-stone-200 bg-stone-50 text-xs text-stone-700 font-medium focus:outline-none focus:ring-2 focus:ring-[#f97316] focus:bg-white col-span-2 sm:col-span-1">
                        <option value="">Semua Ketersediaan</option>
                        <option value="vacant" {{ request('occupancy') === 'vacant' ? 'selected' : '' }}>Kosong Hari Ini</option>
                        <option value="occupied" {{ request('occupancy') === 'occupied' ? 'selected' : '' }}>Terisi Hari Ini</option>
                    </select>
                </div>
            </form>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse text-xs">
                <thead>
                    <tr class="bg-stone-50/70 border-b border-stone-200 text-[11px] font-bold text-stone-400 uppercase tracking-wider">
                        <th class="py-3 px-4 whitespace-nowrap">Kode &amp; Label</th>
                        <th class="py-3 px-3 whitespace-nowrap">Tipe</th>
                        <th class="py-3 px-3 whitespace-nowrap">Status Kandang</th>
                        <th class="py-3 px-3 whitespace-nowrap">Hunian Hari Ini</th>
                        <th class="py-3 px-3 whitespace-nowrap">Catatan</th>
                        <th class="py-3 px-3 whitespace-nowrap">Riwayat</th>
                        <th class="py-3 px-4 whitespace-nowrap">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-stone-100 text-stone-600">
                    @forelse ($rooms as $room)
                        @php
                            $occupant = $activeOccupants->get($room->id);
                        @endphp
                        <tr class="hover:bg-stone-50/50 transition-colors">
                            <td class="py-3 px-4 align-middle whitespace-nowrap">
                                <span class="font-black text-[#131b2e] block">{{ $room->code }}</span>
                                <span class="text-[11px] text-stone-400">{{ $room->label }}</span>
                            </td>
                            <td class="py-3 px-3 align-middle whitespace-nowrap">
                                @if ($room->tier === 'vip')
                                    <span class="text-xs font-bold text-amber-700">VIP</span>
                                @else
                                    <span class="text-xs font-semibold text-stone-700">Standard</span>
                                @endif
                            </td>
                            <td class="py-3 px-3 align-middle whitespace-nowrap">
                                @if ($room->status === 'active')
                                    <span class="text-xs font-semibold text-emerald-700">Aktif</span>
                                @else
                                    <span class="text-xs font-semibold text-amber-700">Perawatan</span>
                                @endif
                            </td>
                            <td class="py-3 px-3 align-middle whitespace-nowrap">
                                @if ($occupant)
                                    <span class="inline-flex items-center gap-1.5 px-2.5 py-0.5 rounded-full text-[10px] font-bold bg-orange-50 text-[#D95D28] border border-orange-200">
                                        <span class="w-1.5 h-1.5 rounded-full bg-[#D95D28]"></span>
                                        Terisi: {{ $occupant->pet_name ?: 'Anabul' }}
                                    </span>
                                @elseif ($room->status === 'maintenance')
                                    <span class="text-[11px] text-stone-400">Tidak tersedia</span>
                                @else
                                    <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-[10px] font-semibold bg-stone-100 text-stone-600">
                                        Kosong
                                    </span>
                                @endif
                            </td>
                            <td class="py-3 px-3 align-middle max-w-[180px] truncate text-stone-500" title="{{ $room->notes ?: '' }}">{{ $room->notes ?: '-' }}</td>
                            <td class="py-3 px-3 align-middle whitespace-nowrap">
                                <span class="px-2 py-0.5 rounded-lg bg-stone-100 text-[11px] font-semibold text-stone-600">{{ $room->bookings_count }}x</span>
                            </td>
                            <td class="py-3 px-4 align-middle whitespace-nowrap">
                                <div class="inline-flex items-center justify-start gap-1">
                                    <button type="button"
                                            onclick='openEditRoomModal(@json($room))'
                                            class="p-1.5 rounded-xl text-stone-500 hover:text-stone-900 hover:bg-stone-100 cursor-pointer"
                                            title="Edit Kandang">
                                        <i data-lucide="pencil" class="w-4 h-4"></i>
                                    </button>
                                    <button type="button"
                                            onclick='openDeleteRoomModal(@json($room->id), @json($room->code))'
                                            class="p-1.5 rounded-xl text-rose-500 hover:text-rose-700 hover:bg-rose-50 cursor-pointer"
                                            title="Hapus Kandang">
                                        <i data-lucide="trash-2" class="w-4 h-4"></i>
                                    </button>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="py-10 text-center text-stone-400">Belum ada data kandang penitipan.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if ($rooms->hasPages())
            <div class="p-4 border-t border-stone-100">
                {{ $rooms->links() }}
            </div>
        @endif
    </div>
</div>

<!-- MODAL: Tambah Kamar -->
<div id="createRoomModal" class="fixed inset-0 z-50 hidden bg-[#131b2e]/60 backdrop-blur-xs flex items-center justify-center p-4">
    <div class="bg-white rounded-3xl w-full max-w-md shadow-2xl border border-stone-200 overflow-hidden">
        <div class="px-5 py-4 border-b border-stone-100 flex items-center justify-between bg-stone-50/50">
            <h3 class="font-extrabold text-base text-[#131b2e]">Tambah Kandang Penitipan</h3>
            <button type="button" onclick="closeCreateRoomModal()" class="text-stone-400 hover:text-stone-600 p-1 cursor-pointer">
                <i data-lucide="x" class="w-5 h-5"></i>
            </button>
        </div>

        <form action="{{ route('admin.hotel-rooms.store') }}" method="POST" class="p-5 space-y-4 text-xs">
            @csrf
            <div class="grid grid-cols-2 gap-3">
                <div>
                    <label class="block font-bold text-stone-700 mb-1">Kode Kandang *</label>
                    <input type="text" name="code" required placeholder="V-06"
                           class="w-full px-3.5 py-2 rounded-xl border border-stone-200 focus:ring-2 focus:ring-[#f97316] outline-none uppercase">
                </div>
                <div>
                    <label class="block font-bold text-stone-700 mb-1">Label Kandang *</label>
                    <input type="text" name="label" required placeholder="VIP-06"
                           class="w-full px-3.5 py-2 rounded-xl border border-stone-200 focus:ring-2 focus:ring-[#f97316] outline-none">
                </div>
            </div>

            <div class="grid grid-cols-2 gap-3">
                <div>
                    <label class="block font-bold text-stone-700 mb-1">Tipe *</label>
                    <select name="tier" required class="w-full px-3.5 py-2 rounded-xl border border-stone-200 focus:ring-2 focus:ring-[#f97316] outline-none">
                        <option value="standard">Standard</option>
                        <option value="vip">VIP</option>
                    </select>
                </div>
                <div>
                    <label class="block font-bold text-stone-700 mb-1">Status *</label>
                    <select name="status" required class="w-full px-3.5 py-2 rounded-xl border border-stone-200 focus:ring-2 focus:ring-[#f97316] outline-none">
                        <option value="active">Aktif</option>
                        <option value="maintenance">Perawatan</option>
                    </select>
                </div>
            </div>

            <div>
                <label class="block font-bold text-stone-700 mb-1">Catatan (Opsional)</label>
                <input type="text" name="notes" placeholder="Contoh: Dekat jendela, cocok untuk kucing penakut"
                       class="w-full px-3.5 py-2 rounded-xl border border-stone-200 focus:ring-2 focus:ring-[#f97316] outline-none">
            </div>

            <div class="pt-2 flex items-center justify-end gap-2">
                <button type="button" onclick="closeCreateRoomModal()" class="px-4 py-2 rounded-xl border border-stone-200 font-bold text-stone-600 cursor-pointer">Batal</button>
                <button type="submit" class="px-5 py-2 rounded-xl bg-[#f97316] hover:bg-[#ea580c] text-white font-bold cursor-pointer">Simpan Kandang</button>
            </div>
        </form>
    </div>
</div>

<!-- MODAL: Edit Kamar -->
<div id="editRoomModal" class="fixed inset-0 z-50 hidden bg-[#131b2e]/60 backdrop-blur-xs flex items-center justify-center p-4">
    <div class="bg-white rounded-3xl w-full max-w-md shadow-2xl border border-stone-200 overflow-hidden">
        <div class="px-5 py-4 border-b border-stone-100 flex items-center justify-between bg-stone-50/50">
            <h3 class="font-extrabold text-base text-[#131b2e]">Sunting Kandang Penitipan</h3>
            <button type="button" onclick="closeEditRoomModal()" class="text-stone-400 hover:text-stone-600 p-1 cursor-pointer">
                <i data-lucide="x" class="w-5 h-5"></i>
            </button>
        </div>

        <form id="editRoomForm" method="POST" class="p-5 space-y-4 text-xs">
            @csrf
            @method('PUT')
            <div class="grid grid-cols-2 gap-3">
                <div>
                    <label class="block font-bold text-stone-700 mb-1">Kode Kandang *</label>
                    <input type="text" name="code" id="edit_room_code" required
                           class="w-full px-3.5 py-2 rounded-xl border border-stone-200 focus:ring-2 focus:ring-[#f97316] outline-none uppercase">
                </div>
                <div>
                    <label class="block font-bold text-stone-700 mb-1">Label Kandang *</label>
                    <input type="text" name="label" id="edit_room_label" required
                           class="w-full px-3.5 py-2 rounded-xl border border-stone-200 focus:ring-2 focus:ring-[#f97316] outline-none">
                </div>
            </div>

            <div class="grid grid-cols-2 gap-3">
                <div>
                    <label class="block font-bold text-stone-700 mb-1">Tipe *</label>
                    <select name="tier" id="edit_room_tier" required class="w-full px-3.5 py-2 rounded-xl border border-stone-200 focus:ring-2 focus:ring-[#f97316] outline-none">
                        <option value="standard">Standard</option>
                        <option value="vip">VIP</option>
                    </select>
                </div>
                <div>
                    <label class="block font-bold text-stone-700 mb-1">Status *</label>
                    <select name="status" id="edit_room_status" required class="w-full px-3.5 py-2 rounded-xl border border-stone-200 focus:ring-2 focus:ring-[#f97316] outline-none">
                        <option value="active">Aktif</option>
                        <option value="maintenance">Perawatan</option>
                    </select>
                </div>
            </div>

            <div>
                <label class="block font-bold text-stone-700 mb-1">Catatan (Opsional)</label>
                <input type="text" name="notes" id="edit_room_notes"
                       class="w-full px-3.5 py-2 rounded-xl border border-stone-200 focus:ring-2 focus:ring-[#f97316] outline-none">
            </div>

            <div class="pt-2 flex items-center justify-end gap-2">
                <button type="button" onclick="closeEditRoomModal()" class="px-4 py-2 rounded-xl border border-stone-200 font-bold text-stone-600 cursor-pointer">Batal</button>
                <button type="submit" class="px-5 py-2 rounded-xl bg-[#f97316] hover:bg-[#ea580c] text-white font-bold cursor-pointer">Perbarui</button>
            </div>
        </form>
    </div>
</div>

<!-- MODAL: Hapus Kamar -->
<div id="deleteRoomModal" class="fixed inset-0 z-50 hidden bg-[#131b2e]/60 backdrop-blur-xs flex items-center justify-center p-4">
    <div class="bg-white rounded-3xl w-full max-w-sm shadow-2xl border border-stone-200 p-6 text-center">
        <div class="w-12 h-12 rounded-2xl bg-rose-50 text-rose-600 flex items-center justify-center mx-auto mb-3">
            <i data-lucide="alert-triangle" class="w-6 h-6"></i>
        </div>
        <h3 class="font-extrabold text-base text-[#131b2e] mb-1">Hapus Kandang <span id="delete_room_code"></span>?</h3>
        <p class="text-xs text-stone-500 mb-5">Jika kandang memiliki riwayat booking, statusnya akan otomatis diubah menjadi <strong>Perawatan</strong>.</p>
        <form id="deleteRoomForm" method="POST" class="flex items-center justify-center gap-2.5 text-xs">
            @csrf
            @method('DELETE')
            <button type="button" onclick="closeDeleteRoomModal()" class="px-4 py-2 rounded-xl border border-stone-200 font-bold text-stone-600 cursor-pointer">Batal</button>
            <button type="submit" class="px-4 py-2 rounded-xl bg-rose-600 hover:bg-rose-700 text-white font-bold cursor-pointer">Ya, Hapus</button>
        </form>
    </div>
</div>

<script>
    function openCreateRoomModal() {
        document.getElementById('createRoomModal').classList.remove('hidden');
        if (window.createLucideIcons) window.createLucideIcons();
    }
    function closeCreateRoomModal() {
        document.getElementById('createRoomModal').classList.add('hidden');
    }
    function openEditRoomModal(room) {
        document.getElementById('editRoomForm').action = '/admin/hotel-rooms/' + room.id;
        document.getElementById('edit_room_code').value = room.code || '';
        document.getElementById('edit_room_label').value = room.label || '';
        document.getElementById('edit_room_tier').value = room.tier || 'standard';
        document.getElementById('edit_room_status').value = room.status || 'active';
        document.getElementById('edit_room_notes').value = room.notes || '';
        document.getElementById('editRoomModal').classList.remove('hidden');
        if (window.createLucideIcons) window.createLucideIcons();
    }
    function closeEditRoomModal() {
        document.getElementById('editRoomModal').classList.add('hidden');
    }
    function openDeleteRoomModal(id, code) {
        document.getElementById('deleteRoomForm').action = '/admin/hotel-rooms/' + id;
        document.getElementById('delete_room_code').innerText = code;
        document.getElementById('deleteRoomModal').classList.remove('hidden');
        if (window.createLucideIcons) window.createLucideIcons();
    }
    function closeDeleteRoomModal() {
        document.getElementById('deleteRoomModal').classList.add('hidden');
    }
</script>
@endsection
