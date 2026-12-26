@extends('layouts.admin')

@section('title', 'Kelola Akun Pengguna | Superadmin')
@section('page_title', 'Kelola Akun')
@section('page_subtitle', 'Manajemen akun terdaftar, hak akses Superadmin, Admin Toko, Staff Groomer, dan Akun Pelanggan.')

@section('content')
<div class="space-y-6">

    <!-- Validation / Error Notification -->
    @if($errors->any())
    <div class="p-4 rounded-2xl bg-red-50 border border-red-200 text-red-800 shadow-xs space-y-1">
        <div class="flex items-center gap-2 font-bold text-xs sm:text-sm">
            <i data-lucide="alert-circle" class="w-4 h-4 text-red-600"></i>
            <span>Terdapat kendala pada data akun:</span>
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
                <span class="text-[10px] sm:text-[11px] font-bold text-stone-500 uppercase tracking-wider leading-tight block">Total Akun</span>
                <span class="text-xl sm:text-2xl font-black text-[#131b2e] mt-1 block">{{ $totalUsers }}</span>
                <span class="text-[10px] sm:text-[11px] text-stone-500 font-medium leading-snug block">Terdaftar di database</span>
            </div>
            <div class="w-8 h-8 sm:w-10 sm:h-10 rounded-xl sm:rounded-2xl bg-stone-100 text-stone-600 flex items-center justify-center shrink-0 border border-stone-200/60 group-hover:bg-orange-50 group-hover:text-[#f97316] group-hover:border-orange-200 transition-colors">
                <i data-lucide="users" class="w-4 h-4 sm:w-5 sm:h-5"></i>
            </div>
        </div>

        <div class="bg-white rounded-2xl sm:rounded-3xl p-3.5 sm:p-5 border border-stone-200/90 shadow-xs flex items-start sm:items-center justify-between gap-2 group hover:shadow-md transition-all">
            <div class="min-w-0">
                <span class="text-[10px] sm:text-[11px] font-bold text-stone-500 uppercase tracking-wider leading-tight block">Admin & Superadmin</span>
                <span class="text-xl sm:text-2xl font-black text-[#131b2e] mt-1 block">{{ $adminCount }}</span>
                <span class="text-[10px] sm:text-[11px] text-stone-500 font-medium leading-snug block">Pengelola sistem utama</span>
            </div>
            <div class="w-8 h-8 sm:w-10 sm:h-10 rounded-xl sm:rounded-2xl bg-stone-100 text-stone-600 flex items-center justify-center shrink-0 border border-stone-200/60 group-hover:bg-orange-50 group-hover:text-[#f97316] group-hover:border-orange-200 transition-colors">
                <i data-lucide="shield-check" class="w-4 h-4 sm:w-5 sm:h-5"></i>
            </div>
        </div>

        <div class="bg-white rounded-2xl sm:rounded-3xl p-3.5 sm:p-5 border border-stone-200/90 shadow-xs flex items-start sm:items-center justify-between gap-2 group hover:shadow-md transition-all">
            <div class="min-w-0">
                <span class="text-[10px] sm:text-[11px] font-bold text-stone-500 uppercase tracking-wider leading-tight block">Staff & Groomer</span>
                <span class="text-xl sm:text-2xl font-black text-[#131b2e] mt-1 block">{{ $staffCount }}</span>
                <span class="text-[10px] sm:text-[11px] text-stone-500 font-medium leading-snug block">Operasional & perawatan</span>
            </div>
            <div class="w-8 h-8 sm:w-10 sm:h-10 rounded-xl sm:rounded-2xl bg-stone-100 text-stone-600 flex items-center justify-center shrink-0 border border-stone-200/60 group-hover:bg-orange-50 group-hover:text-[#f97316] group-hover:border-orange-200 transition-colors">
                <i data-lucide="badge-check" class="w-4 h-4 sm:w-5 sm:h-5"></i>
            </div>
        </div>

        <div class="bg-white rounded-2xl sm:rounded-3xl p-3.5 sm:p-5 border border-stone-200/90 shadow-xs flex items-start sm:items-center justify-between gap-2 group hover:shadow-md transition-all">
            <div class="min-w-0">
                <span class="text-[10px] sm:text-[11px] font-bold text-stone-500 uppercase tracking-wider leading-tight block">Akun Pelanggan</span>
                <span class="text-xl sm:text-2xl font-black text-[#131b2e] mt-1 block">{{ $customerCount }}</span>
                <span class="text-[10px] sm:text-[11px] text-stone-500 font-medium leading-snug block">Member & pembeli</span>
            </div>
            <div class="w-8 h-8 sm:w-10 sm:h-10 rounded-xl sm:rounded-2xl bg-stone-100 text-stone-600 flex items-center justify-center shrink-0 border border-stone-200/60 group-hover:bg-orange-50 group-hover:text-[#f97316] group-hover:border-orange-200 transition-colors">
                <i data-lucide="user-check" class="w-4 h-4 sm:w-5 sm:h-5"></i>
            </div>
        </div>
    </div>

    <!-- Main Table Container -->
    <div class="bg-white rounded-3xl border border-stone-200/90 shadow-xs overflow-hidden">
        
        <!-- Header Controls: Search, Filter Role & Add Button -->
        <div class="p-4 sm:p-6 border-b border-stone-100 flex flex-col lg:flex-row lg:items-center justify-between gap-3 sm:gap-4">
            
            <form method="GET" action="{{ route('admin.users.index') }}" class="flex flex-col sm:flex-row sm:flex-wrap sm:items-center gap-2.5 flex-1">
                <!-- Search Input -->
                <div class="relative w-full sm:w-64">
                    <input type="text" name="search" value="{{ request('search') }}" placeholder="Cari nama, email, username..."
                           class="w-full pl-9 pr-4 py-2 rounded-xl border border-stone-200 bg-stone-50 text-xs text-[#131b2e] focus:outline-none focus:ring-2 focus:ring-[#f97316] focus:bg-white transition-all">
                    <i data-lucide="search" class="w-4 h-4 text-stone-400 absolute left-3 top-2.5"></i>
                </div>

                <div class="grid grid-cols-2 sm:flex sm:flex-wrap sm:items-center gap-2 sm:gap-2.5 w-full sm:w-auto">
                    <!-- Role Filter -->
                    <select name="role" onchange="this.form.submit()"
                            class="w-full sm:w-auto min-w-0 px-2.5 sm:px-3 py-2 rounded-xl border border-stone-200 bg-stone-50 text-xs text-[#131b2e] font-medium focus:outline-none focus:ring-2 focus:ring-[#f97316]">
                        <option value="">Semua Peran</option>
                        <option value="superadmin" {{ request('role') === 'superadmin' ? 'selected' : '' }}>Khusus Superadmin</option>
                        <option value="admin" {{ request('role') === 'admin' ? 'selected' : '' }}>Admin Toko</option>
                        <option value="staff" {{ request('role') === 'staff' ? 'selected' : '' }}>Staff Toko &amp; Groomer</option>
                        <option value="pelanggan" {{ request('role') === 'pelanggan' ? 'selected' : '' }}>Pelanggan</option>
                    </select>

                    <!-- Auth Provider Filter -->
                    <select name="auth_provider" onchange="this.form.submit()" aria-label="Metode login"
                            class="w-full sm:w-auto min-w-0 px-2.5 sm:px-3 py-2 rounded-xl border border-stone-200 bg-stone-50 text-xs text-[#131b2e] font-medium focus:outline-none focus:ring-2 focus:ring-[#f97316]">
                        <option value="">Semua Metode</option>
                        <option value="email" {{ request('auth_provider') === 'email' ? 'selected' : '' }}>Akun Email</option>
                        <option value="google" {{ request('auth_provider') === 'google' ? 'selected' : '' }}>Akun Google</option>
                    </select>

                    <!-- Sort Filter -->
                    <select name="sort" onchange="this.form.submit()" aria-label="Urutkan akun"
                            class="w-full sm:w-auto min-w-0 px-2.5 sm:px-3 py-2 rounded-xl border border-stone-200 bg-stone-50 text-xs text-[#131b2e] font-medium focus:outline-none focus:ring-2 focus:ring-[#f97316] col-span-2 sm:col-span-1">
                        <option value="latest" {{ request('sort', 'latest') === 'latest' ? 'selected' : '' }}>Urutkan: Terbaru</option>
                        <option value="oldest" {{ request('sort') === 'oldest' ? 'selected' : '' }}>Urutkan: Terlama</option>
                        <option value="name_asc" {{ request('sort') === 'name_asc' ? 'selected' : '' }}>Nama A–Z</option>
                    </select>
                </div>

                <div class="flex items-center gap-2">
                    <button type="submit" class="px-4 py-2 bg-stone-100 hover:bg-stone-200 text-stone-700 text-xs font-bold rounded-xl transition-colors cursor-pointer">
                        Filter
                    </button>

                    @if(request('search') || request('role') || request('auth_provider') || (request('sort') && request('sort') !== 'latest'))
                    <a href="{{ route('admin.users.index') }}" class="px-3 py-2 text-xs font-semibold text-red-600 hover:bg-red-50 rounded-xl transition-colors flex items-center gap-1">
                        <i data-lucide="rotate-ccw" class="w-3.5 h-3.5"></i>
                        <span>Reset</span>
                    </a>
                    @endif
                </div>
            </form>

            <!-- Action: Add User Modal Button -->
            <button type="button" 
                    onclick="openCreateModal()" 
                    class="inline-flex items-center justify-center gap-2 px-4 py-2.5 rounded-xl bg-gradient-to-r from-[#ea580c] to-[#f97316] hover:from-[#c2410c] hover:to-[#ea580c] text-white text-xs font-bold shadow-md shadow-orange-500/20 transition-all cursor-pointer shrink-0">
                <i data-lucide="user-plus" class="w-4 h-4"></i>
                <span>Tambah Akun Baru</span>
            </button>
        </div>

        <!-- Table Listing -->
        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse text-xs">
                <thead>
                    <tr class="bg-stone-50/80 text-stone-500 uppercase tracking-wider font-extrabold text-[11px] border-b border-stone-200/80">
                        <th class="py-3 px-2.5 lg:px-3 whitespace-nowrap">Pengguna</th>
                        <th class="py-3 px-2.5 lg:px-3 whitespace-nowrap">Email & Kontak</th>
                        <th class="py-3 px-2.5 lg:px-3 whitespace-nowrap">Hak Akses / Peran</th>
                        <th class="py-3 px-2.5 lg:px-3 whitespace-nowrap">Terdaftar Pada</th>
                        <th class="py-3 px-2.5 lg:px-3 text-right whitespace-nowrap">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-stone-100">
                    @forelse($users as $user)
                    <tr class="hover:bg-stone-50/60 transition-colors {{ auth()->check() && auth()->id() === $user->id ? 'bg-orange-50/30' : '' }}">
                        <!-- User Name & Avatar -->
                        <td class="py-3 px-2.5 lg:px-3">
                            <div class="flex items-center gap-2.5">
                                <div class="w-8 h-8 rounded-xl flex items-center justify-center font-bold text-[11px] shrink-0 shadow-xs {{ $user->isSuperAdmin() ? 'bg-gradient-to-tr from-amber-500 to-orange-400 text-white' : ($user->role === 'admin' ? 'bg-gradient-to-tr from-blue-600 to-indigo-500 text-white' : ($user->role === 'staff' ? 'bg-gradient-to-tr from-emerald-600 to-teal-500 text-white' : 'bg-stone-200 text-stone-700')) }}">
                                    {{ strtoupper(substr($user->name, 0, 2)) }}
                                </div>
                                <div class="min-w-0">
                                    <div class="flex items-center gap-1.5">
                                        <p class="font-extrabold text-[#131b2e] max-w-[145px] truncate text-xs sm:text-sm" title="{{ $user->name }}">{{ $user->name }}</p>
                                        @if(auth()->check() && auth()->id() === $user->id)
                                            <span class="px-2 py-0.5 rounded-full text-[10px] font-extrabold bg-orange-100 text-orange-700 border border-orange-200 whitespace-nowrap shrink-0">Anda</span>
                                        @endif
                                    </div>
                                    <p class="text-[11px] text-stone-400 font-mono truncate">@<span>{{ $user->username ?? 'user'.$user->id }}</span></p>
                                </div>
                            </div>
                        </td>

                        <!-- Email & Verification -->
                        <td class="py-3 px-2.5 lg:px-3">
                            <div class="flex items-center gap-1.5 min-w-0">
                                <span class="font-medium text-stone-700 max-w-[220px] truncate" title="{{ $user->email }}">{{ $user->email }}</span>
                                @if($user->email_verified_at)
                                    <span title="Email Terverifikasi" class="text-emerald-500 shrink-0"><i data-lucide="check-check" class="w-3.5 h-3.5 inline"></i></span>
                                @endif
                            </div>
                            <span class="text-[10px] text-stone-400 font-mono block mt-0.5 whitespace-nowrap">ID Akun: {{ $user->formatted_id }}</span>
                        </td>

                        <!-- Role Badge -->
                        <td class="py-3 px-2.5 lg:px-3 whitespace-nowrap">
                            @if($user->isSuperAdmin())
                                <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full text-[11px] font-extrabold bg-gradient-to-r from-amber-50 to-orange-50 text-amber-700 border border-amber-300 shadow-2xs whitespace-nowrap">
                                    <i data-lucide="crown" class="w-3.5 h-3.5 text-amber-500 shrink-0"></i>
                                    <span>Super Administrator</span>
                                </span>
                            @elseif($user->role === 'admin')
                                <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full text-[11px] font-extrabold bg-indigo-50 text-indigo-700 border border-indigo-200 whitespace-nowrap">
                                    <i data-lucide="shield" class="w-3.5 h-3.5 text-indigo-500 shrink-0"></i>
                                    <span>Admin Toko</span>
                                </span>
                            @elseif($user->role === 'staff')
                                <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full text-[11px] font-extrabold bg-emerald-50 text-emerald-700 border border-emerald-200 whitespace-nowrap">
                                    <i data-lucide="badge-check" class="w-3.5 h-3.5 text-emerald-500 shrink-0"></i>
                                    <span>Staff Toko & Groomer</span>
                                </span>
                            @else
                                <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full text-[11px] font-extrabold bg-stone-100 text-stone-600 border border-stone-200 whitespace-nowrap">
                                    <i data-lucide="user" class="w-3.5 h-3.5 text-stone-400 shrink-0"></i>
                                    <span>Pelanggan</span>
                                </span>
                            @endif
                        </td>

                        <!-- Joined Date -->
                        <td class="py-3 px-2.5 lg:px-3 whitespace-nowrap">
                            <span class="text-stone-700 font-semibold block whitespace-nowrap">{{ $user->created_at ? $user->created_at->timezone('Asia/Jakarta')->locale('id')->translatedFormat('d M Y') : '-' }}</span>
                            <span class="text-[10px] text-stone-400 whitespace-nowrap">{{ $user->created_at ? $user->created_at->timezone('Asia/Jakarta')->translatedFormat('H:i').' WIB' : '' }}</span>
                        </td>

                        <!-- Actions -->
                        <td class="py-3 px-2.5 lg:px-3 text-right whitespace-nowrap">
                            <div class="inline-flex items-center justify-end gap-0.5 whitespace-nowrap">
                                <!-- Edit Button -->
                                <button type="button" 
                                        onclick="openEditModal({{ json_encode([
                                            'id' => $user->id,
                                            'name' => $user->name,
                                            'email' => $user->email,
                                            'username' => $user->username,
                                            'role' => $user->role,
                                            'is_superadmin' => $user->isSuperAdmin()
                                        ]) }})"
                                        class="p-1.5 rounded-xl text-stone-500 hover:text-stone-900 hover:bg-stone-100 transition-colors cursor-pointer shrink-0 whitespace-nowrap"
                                        title="Edit Akun">
                                    <i data-lucide="pencil" class="w-4 h-4"></i>
                                </button>

                                <!-- Delete Button -->
                                @if(auth()->check() && auth()->id() === $user->id)
                                    <span class="p-1.5 text-stone-300 cursor-not-allowed shrink-0 whitespace-nowrap" title="Akun Anda yang sedang aktif tidak dapat dihapus">
                                        <i data-lucide="trash-2" class="w-4 h-4"></i>
                                    </span>
                                @elseif($user->username === 'superadmin' || $user->email === 'superadmin@meowpetshop.com')
                                    <span class="p-1.5 text-stone-300 cursor-not-allowed shrink-0 whitespace-nowrap" title="Akun Superadmin Utama terlindungi">
                                        <i data-lucide="shield-alert" class="w-4 h-4"></i>
                                    </span>
                                @else
                                    <button type="button" 
                                            onclick="openDeleteModal('{{ $user->id }}', '{{ addslashes($user->name) }}', '{{ $user->role }}')"
                                            class="p-1.5 rounded-xl text-red-500 hover:text-red-700 hover:bg-red-50 transition-colors cursor-pointer shrink-0 whitespace-nowrap"
                                            title="Hapus Akun">
                                        <i data-lucide="trash-2" class="w-4 h-4"></i>
                                    </button>
                                @endif
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="5" class="py-12 text-center text-stone-400">
                            <div class="flex flex-col items-center justify-center gap-2">
                                <div class="w-12 h-12 rounded-2xl bg-stone-100 flex items-center justify-center text-stone-400">
                                    <i data-lucide="user-x" class="w-6 h-6"></i>
                                </div>
                                <p class="font-bold text-stone-600 text-sm">Tidak ada data akun yang ditemukan.</p>
                                <p class="text-xs text-stone-400">Coba ubah kata kunci pencarian atau reset filter peran pengguna.</p>
                            </div>
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <!-- Pagination -->
        @if($users->hasPages())
        <div class="p-4 sm:p-6 border-t border-stone-100 bg-stone-50/50">
            {{ $users->links() }}
        </div>
        @endif

    </div>

</div>

<!-- ========================================== -->
<!-- MODAL 1: TAMBAH AKUN BARU                 -->
<!-- ========================================== -->
<div id="create-user-modal" class="fixed inset-0 z-50 hidden overflow-y-auto bg-stone-900/60 backdrop-blur-xs flex items-center justify-center p-4">
    <div class="bg-white w-full max-w-lg rounded-3xl shadow-2xl border border-stone-200 overflow-hidden transform transition-all animate-in fade-in zoom-in-95 duration-200">
        
        <!-- Modal Header -->
        <div class="px-6 py-4 bg-gradient-to-r from-[#131b2e] to-[#1f293d] text-white flex items-center justify-between">
            <div class="flex items-center gap-2.5">
                <div class="w-8 h-8 rounded-xl bg-orange-500/20 text-orange-400 flex items-center justify-center border border-orange-500/30">
                    <i data-lucide="user-plus" class="w-4 h-4"></i>
                </div>
                <div>
                    <h3 class="font-black text-sm text-white">Tambah Akun Pengguna</h3>
                    <p class="text-[11px] text-stone-300">Registrasikan administrator, staf, atau pelanggan baru</p>
                </div>
            </div>
            <button type="button" onclick="closeCreateModal()" class="text-stone-400 hover:text-white p-1 rounded-lg">
                <i data-lucide="x" class="w-5 h-5"></i>
            </button>
        </div>

        <!-- Modal Form -->
        <form action="{{ route('admin.users.store') }}" method="POST" class="p-6 space-y-4">
            @csrf

            <!-- Nama Lengkap -->
            <div>
                <label for="create_name" class="block text-xs font-bold text-[#131b2e] mb-1">Nama Lengkap <span class="text-red-500">*</span></label>
                <input type="text" id="create_name" name="name" required placeholder="Contoh: Sarah Melinda, S.Kom"
                       class="w-full px-3.5 py-2.5 rounded-xl border border-stone-200 bg-stone-50 text-xs text-[#131b2e] focus:outline-none focus:ring-2 focus:ring-[#f97316] focus:bg-white transition-all">
            </div>

            <!-- Username & Email Grid -->
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-3.5">
                <div>
                    <label for="create_username" class="block text-xs font-bold text-[#131b2e] mb-1">Username <span class="text-red-500">*</span></label>
                    <div class="relative">
                        <span class="absolute left-3 top-2.5 text-stone-400 text-xs font-mono">@</span>
                        <input type="text" id="create_username" name="username" required placeholder="sarah_admin"
                               class="w-full pl-8 pr-3.5 py-2.5 rounded-xl border border-stone-200 bg-stone-50 text-xs text-[#131b2e] font-mono focus:outline-none focus:ring-2 focus:ring-[#f97316] focus:bg-white transition-all">
                    </div>
                </div>
                <div>
                    <label for="create_email" class="block text-xs font-bold text-[#131b2e] mb-1">Alamat Email <span class="text-red-500">*</span></label>
                    <input type="email" id="create_email" name="email" required placeholder="sarah@meowpetshop.com"
                           class="w-full px-3.5 py-2.5 rounded-xl border border-stone-200 bg-stone-50 text-xs text-[#131b2e] focus:outline-none focus:ring-2 focus:ring-[#f97316] focus:bg-white transition-all">
                </div>
            </div>

            <!-- Password -->
            <div>
                <label for="create_password" class="block text-xs font-bold text-[#131b2e] mb-1">Kata Sandi (Password) <span class="text-red-500">*</span></label>
                <input type="password" id="create_password" name="password" required minlength="6" placeholder="Minimal 6 karakter"
                       class="w-full px-3.5 py-2.5 rounded-xl border border-stone-200 bg-stone-50 text-xs text-[#131b2e] focus:outline-none focus:ring-2 focus:ring-[#f97316] focus:bg-white transition-all">
            </div>

            <!-- Role / Hak Akses -->
            <div>
                <label for="create_role" class="block text-xs font-bold text-[#131b2e] mb-1">Peran (Role Akses) <span class="text-red-500">*</span></label>
                <select id="create_role" name="role" required
                        class="w-full px-3.5 py-2.5 rounded-xl border border-stone-200 bg-stone-50 text-xs text-[#131b2e] font-semibold focus:outline-none focus:ring-2 focus:ring-[#f97316] focus:bg-white transition-all">
                    <option value="admin">Admin Toko (Akses penuh katalog, pesanan, layanan, dan blog)</option>
                    <option value="staff">Staff Toko & Groomer (Akses operasional booking dan transaksi pesanan)</option>
                    <option value="pelanggan" selected>Pelanggan (Akses publik belanja produk & reservasi grooming)</option>
                </select>
            </div>

            <!-- Info Box Hak Akses -->
            <div class="p-3 bg-amber-50/70 border border-amber-200/80 rounded-2xl text-[11px] text-amber-900 flex items-start gap-2">
                <i data-lucide="info" class="w-4 h-4 text-amber-600 shrink-0 mt-0.5"></i>
                <p>Sebagai <strong>Superadmin</strong>, Anda memiliki kendali penuh terhadap manajemen seluruh akun sistem ini. Pastikan kata sandi aman dan email pengguna valid.</p>
            </div>

            <!-- Modal Footer Buttons -->
            <div class="pt-3 border-t border-stone-100 flex items-center justify-end gap-2.5">
                <button type="button" onclick="closeCreateModal()"
                        class="px-4 py-2.5 rounded-xl border border-stone-200 text-stone-600 hover:bg-stone-50 text-xs font-bold transition-colors cursor-pointer">
                    Batal
                </button>
                <button type="submit"
                        class="px-5 py-2.5 rounded-xl bg-gradient-to-r from-[#ea580c] to-[#f97316] hover:from-[#c2410c] hover:to-[#ea580c] text-white text-xs font-bold shadow-md shadow-orange-500/20 transition-all cursor-pointer">
                    Simpan Akun
                </button>
            </div>
        </form>

    </div>
</div>

<!-- ========================================== -->
<!-- MODAL 2: EDIT AKUN PENGGUNA               -->
<!-- ========================================== -->
<div id="edit-user-modal" class="fixed inset-0 z-50 hidden overflow-y-auto bg-stone-900/60 backdrop-blur-xs flex items-center justify-center p-4">
    <div class="bg-white w-full max-w-lg rounded-3xl shadow-2xl border border-stone-200 overflow-hidden transform transition-all animate-in fade-in zoom-in-95 duration-200">
        
        <!-- Modal Header -->
        <div class="px-6 py-4 bg-gradient-to-r from-[#131b2e] to-[#1f293d] text-white flex items-center justify-between">
            <div class="flex items-center gap-2.5">
                <div class="w-8 h-8 rounded-xl bg-blue-500/20 text-blue-400 flex items-center justify-center border border-blue-500/30">
                    <i data-lucide="user-cog" class="w-4 h-4"></i>
                </div>
                <div>
                    <h3 class="font-black text-sm text-white">Edit Akun Pengguna</h3>
                    <p class="text-[11px] text-stone-300">Perbarui data profil, peran, atau reset kata sandi</p>
                </div>
            </div>
            <button type="button" onclick="closeEditModal()" class="text-stone-400 hover:text-white p-1 rounded-lg">
                <i data-lucide="x" class="w-5 h-5"></i>
            </button>
        </div>

        <!-- Modal Form -->
        <form id="edit-user-form" action="" method="POST" class="p-6 space-y-4">
            @csrf
            @method('PUT')

            <!-- Nama Lengkap -->
            <div>
                <label for="edit_name" class="block text-xs font-bold text-[#131b2e] mb-1">Nama Lengkap <span class="text-red-500">*</span></label>
                <input type="text" id="edit_name" name="name" required
                       class="w-full px-3.5 py-2.5 rounded-xl border border-stone-200 bg-stone-50 text-xs text-[#131b2e] focus:outline-none focus:ring-2 focus:ring-[#f97316] focus:bg-white transition-all">
            </div>

            <!-- Username & Email Grid -->
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-3.5">
                <div>
                    <label for="edit_username" class="block text-xs font-bold text-[#131b2e] mb-1">Username <span class="text-red-500">*</span></label>
                    <div class="relative">
                        <span class="absolute left-3 top-2.5 text-stone-400 text-xs font-mono">@</span>
                        <input type="text" id="edit_username" name="username" required
                               class="w-full pl-8 pr-3.5 py-2.5 rounded-xl border border-stone-200 bg-stone-50 text-xs text-[#131b2e] font-mono focus:outline-none focus:ring-2 focus:ring-[#f97316] focus:bg-white transition-all">
                    </div>
                </div>
                <div>
                    <label for="edit_email" class="block text-xs font-bold text-[#131b2e] mb-1">Alamat Email <span class="text-red-500">*</span></label>
                    <input type="email" id="edit_email" name="email" required
                           class="w-full px-3.5 py-2.5 rounded-xl border border-stone-200 bg-stone-50 text-xs text-[#131b2e] focus:outline-none focus:ring-2 focus:ring-[#f97316] focus:bg-white transition-all">
                </div>
            </div>

            <!-- Password Baru (Optional) -->
            <div>
                <label for="edit_password" class="block text-xs font-bold text-[#131b2e] mb-1">
                    Kata Sandi Baru <span class="text-stone-400 font-normal">(Kosongkan jika tidak ingin mengubah)</span>
                </label>
                <input type="password" id="edit_password" name="password" minlength="6" placeholder="Masukkan sandi baru (opsional)"
                       class="w-full px-3.5 py-2.5 rounded-xl border border-stone-200 bg-stone-50 text-xs text-[#131b2e] focus:outline-none focus:ring-2 focus:ring-[#f97316] focus:bg-white transition-all">
            </div>

            <!-- Role / Hak Akses -->
            <div>
                <label for="edit_role" class="block text-xs font-bold text-[#131b2e] mb-1">Peran (Role Akses) <span class="text-red-500">*</span></label>
                <select id="edit_role" name="role" required
                        class="w-full px-3.5 py-2.5 rounded-xl border border-stone-200 bg-stone-50 text-xs text-[#131b2e] font-semibold focus:outline-none focus:ring-2 focus:ring-[#f97316] focus:bg-white transition-all">
                    <option value="admin">Admin Toko (Akses penuh katalog, pesanan, layanan, dan blog)</option>
                    <option value="staff">Staff Toko & Groomer (Akses operasional booking dan transaksi pesanan)</option>
                    <option value="pelanggan">Pelanggan (Akses publik belanja produk & reservasi grooming)</option>
                </select>
                <p id="edit-role-note" class="hidden text-[11px] text-amber-600 mt-1 font-medium">Akun ini memiliki hak akses Superadmin utama.</p>
            </div>

            <!-- Modal Footer Buttons -->
            <div class="pt-3 border-t border-stone-100 flex items-center justify-end gap-2.5">
                <button type="button" onclick="closeEditModal()"
                        class="px-4 py-2.5 rounded-xl border border-stone-200 text-stone-600 hover:bg-stone-50 text-xs font-bold transition-colors cursor-pointer">
                    Batal
                </button>
                <button type="submit"
                        class="px-5 py-2.5 rounded-xl bg-gradient-to-r from-blue-600 to-indigo-600 hover:from-blue-700 hover:to-indigo-700 text-white text-xs font-bold shadow-md shadow-blue-500/20 transition-all cursor-pointer">
                    Simpan Perubahan
                </button>
            </div>
        </form>

    </div>
</div>

<!-- ========================================== -->
<!-- MODAL 3: HAPUS AKUN PENGGUNA              -->
<!-- ========================================== -->
<div id="delete-user-modal" class="fixed inset-0 z-50 hidden overflow-y-auto bg-stone-900/60 backdrop-blur-xs flex items-center justify-center p-4">
    <div class="bg-white w-full max-w-md rounded-3xl shadow-2xl border border-stone-200 overflow-hidden transform transition-all animate-in fade-in zoom-in-95 duration-200">
        
        <div class="p-6 text-center space-y-4">
            <div class="w-14 h-14 rounded-2xl bg-red-100 text-red-600 flex items-center justify-center mx-auto shadow-xs">
                <i data-lucide="alert-triangle" class="w-7 h-7"></i>
            </div>

            <div>
                <h3 class="font-black text-base text-[#131b2e]">Konfirmasi Hapus Akun</h3>
                <p class="text-xs text-stone-500 mt-1">
                    Apakah Anda yakin ingin menghapus akun <span id="delete-user-name" class="font-extrabold text-[#131b2e]"></span>?
                </p>
                <p class="text-[11px] text-red-600 bg-red-50 p-2.5 rounded-xl mt-3 border border-red-200/80">
                    Tindakan ini permanen. Pengguna tidak akan dapat masuk kembali ke sistem MEOW Pet Shop.
                </p>
            </div>

            <form id="delete-user-form" action="" method="POST" class="pt-2 flex items-center justify-center gap-2.5">
                @csrf
                @method('DELETE')

                <button type="button" onclick="closeDeleteModal()"
                        class="px-4 py-2.5 rounded-xl border border-stone-200 text-stone-600 hover:bg-stone-50 text-xs font-bold transition-colors cursor-pointer">
                    Batal
                </button>
                <button type="submit"
                        class="px-5 py-2.5 rounded-xl bg-red-600 hover:bg-red-700 text-white text-xs font-bold shadow-md shadow-red-500/20 transition-all cursor-pointer">
                    Ya, Hapus Akun
                </button>
            </form>
        </div>

    </div>
</div>

@push('scripts')
<script>
    function openCreateModal() {
        document.getElementById('create-user-modal').classList.remove('hidden');
        document.body.classList.add('overflow-hidden');
        if (window.lucide) {
            lucide.createIcons();
        }
    }

    function closeCreateModal() {
        document.getElementById('create-user-modal').classList.add('hidden');
        document.body.classList.remove('overflow-hidden');
    }

    function openEditModal(user) {
        const form = document.getElementById('edit-user-form');
        form.action = `/admin/users/${user.id}`;

        document.getElementById('edit_name').value = user.name || '';
        document.getElementById('edit_username').value = user.username || '';
        document.getElementById('edit_email').value = user.email || '';
        document.getElementById('edit_password').value = '';
        document.getElementById('edit_role').value = user.role || 'pelanggan';

        const roleNote = document.getElementById('edit-role-note');
        if (user.is_superadmin) {
            roleNote.classList.remove('hidden');
        } else {
            roleNote.classList.add('hidden');
        }

        document.getElementById('edit-user-modal').classList.remove('hidden');
        document.body.classList.add('overflow-hidden');
        if (window.lucide) {
            lucide.createIcons();
        }
    }

    function closeEditModal() {
        document.getElementById('edit-user-modal').classList.add('hidden');
        document.body.classList.remove('overflow-hidden');
    }

    function openDeleteModal(id, name, role) {
        const form = document.getElementById('delete-user-form');
        form.action = `/admin/users/${id}`;

        document.getElementById('delete-user-name').textContent = `"${name}" (${role.toUpperCase()})`;

        document.getElementById('delete-user-modal').classList.remove('hidden');
        document.body.classList.add('overflow-hidden');
        if (window.lucide) {
            lucide.createIcons();
        }
    }

    function closeDeleteModal() {
        document.getElementById('delete-user-modal').classList.add('hidden');
        document.body.classList.remove('overflow-hidden');
    }

    // Close modals on Escape key
    document.addEventListener('keydown', function(event) {
        if (event.key === 'Escape') {
            closeCreateModal();
            closeEditModal();
            closeDeleteModal();
        }
    });
</script>
@endpush
@endsection
