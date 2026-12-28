@extends('layouts.admin')

@section('title', 'Pengaturan Akun & Profil')
@section('page_title', 'Pengaturan')
@section('page_subtitle', 'Kelola foto profil, biodata personal, dan keamanan kata sandi akun MEOW.')

@section('content')
<div class="space-y-8 max-w-6xl">

    @if ($errors->any())
        <div class="p-4 sm:p-5 rounded-2xl bg-red-50 border border-red-200 text-red-800 space-y-1.5 text-xs sm:text-sm font-medium shadow-xs">
            <div class="flex items-center gap-2 font-bold text-red-900">
                <i data-lucide="alert-circle" class="w-5 h-5 text-red-600 shrink-0"></i>
                <span>Terdapat kesalahan pengisian data:</span>
            </div>
            <ul class="list-disc list-inside pl-7 space-y-0.5 text-xs">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    @php
        $activeTab = $activeTab ?? 'account';
        $isSuperAdmin = $isSuperAdmin ?? ($user?->isSuperAdmin() ?? false);
    @endphp

    <!-- Mobile Underline Navigation Tabs (< sm, Super Admin) -->
    @if($isSuperAdmin)
    <nav class="sm:hidden grid grid-cols-4 border-b border-[#E2E0D8]" aria-label="Menu Pengaturan Toko">
        <a href="{{ route('admin.settings.index', ['tab' => 'account']) }}"
           class="flex flex-col items-center justify-center gap-1 py-2.5 px-1 text-[11px] border-b-2 -mb-px transition-colors {{ $activeTab === 'account' ? 'border-[#f97316] text-[#f97316] font-bold' : 'border-transparent text-[#6A6C70] hover:text-[#2D2E31] font-semibold' }}">
            <i data-lucide="user-circle" class="w-4 h-4"></i>
            <span class="leading-none">Akun</span>
        </a>
        <a href="{{ route('admin.settings.index', ['tab' => 'store']) }}"
           class="flex flex-col items-center justify-center gap-1 py-2.5 px-1 text-[11px] border-b-2 -mb-px transition-colors {{ $activeTab === 'store' ? 'border-[#f97316] text-[#f97316] font-bold' : 'border-transparent text-[#6A6C70] hover:text-[#2D2E31] font-semibold' }}">
            <i data-lucide="store" class="w-4 h-4"></i>
            <span class="leading-none">Toko</span>
        </a>
        <a href="{{ route('admin.settings.index', ['tab' => 'payment']) }}"
           class="flex flex-col items-center justify-center gap-1 py-2.5 px-1 text-[11px] border-b-2 -mb-px transition-colors {{ $activeTab === 'payment' ? 'border-[#f97316] text-[#f97316] font-bold' : 'border-transparent text-[#6A6C70] hover:text-[#2D2E31] font-semibold' }}">
            <i data-lucide="credit-card" class="w-4 h-4"></i>
            <span class="leading-none">Bayar</span>
        </a>
        <a href="{{ route('admin.settings.index', ['tab' => 'shipping']) }}"
           class="flex flex-col items-center justify-center gap-1 py-2.5 px-1 text-[11px] border-b-2 -mb-px transition-colors {{ $activeTab === 'shipping' ? 'border-[#f97316] text-[#f97316] font-bold' : 'border-transparent text-[#6A6C70] hover:text-[#2D2E31] font-semibold' }}">
            <i data-lucide="truck" class="w-4 h-4"></i>
            <span class="leading-none">Layanan</span>
        </a>
    </nav>
    @endif

    <!-- Desktop Tab Navigation -->
    <div class="{{ $isSuperAdmin ? 'hidden sm:flex' : 'flex' }} flex-wrap items-center gap-2 bg-[#FCFAF6] p-2 rounded-2xl border border-[#E2E0D8] shadow-xs w-fit">
        <a href="{{ route('admin.settings.index', ['tab' => 'account']) }}"
           class="inline-flex items-center gap-2 px-4 py-2 rounded-xl text-xs font-bold transition-all whitespace-nowrap {{ $activeTab === 'account' ? 'bg-[#f97316] text-white shadow-sm' : 'text-[#6A6C70] hover:text-[#2D2E31] hover:bg-[#EFEFEA]' }}">
            <i data-lucide="user-circle" class="w-4 h-4"></i>
            <span>Akun Saya</span>
        </a>

        @if($isSuperAdmin)
            <a href="{{ route('admin.settings.index', ['tab' => 'store']) }}"
               class="inline-flex items-center gap-2 px-4 py-2 rounded-xl text-xs font-bold transition-all whitespace-nowrap {{ $activeTab === 'store' ? 'bg-[#f97316] text-white shadow-sm' : 'text-[#6A6C70] hover:text-[#2D2E31] hover:bg-[#EFEFEA]' }}">
                <i data-lucide="store" class="w-4 h-4"></i>
                <span>Profil & Toko</span>
            </a>

            <a href="{{ route('admin.settings.index', ['tab' => 'payment']) }}"
               class="inline-flex items-center gap-2 px-4 py-2 rounded-xl text-xs font-bold transition-all whitespace-nowrap {{ $activeTab === 'payment' ? 'bg-[#f97316] text-white shadow-sm' : 'text-[#6A6C70] hover:text-[#2D2E31] hover:bg-[#EFEFEA]' }}">
                <i data-lucide="credit-card" class="w-4 h-4"></i>
                <span>Pembayaran</span>
            </a>

            <a href="{{ route('admin.settings.index', ['tab' => 'shipping']) }}"
               class="inline-flex items-center gap-2 px-4 py-2 rounded-xl text-xs font-bold transition-all whitespace-nowrap {{ $activeTab === 'shipping' ? 'bg-[#f97316] text-white shadow-sm' : 'text-[#6A6C70] hover:text-[#2D2E31] hover:bg-[#EFEFEA]' }}">
                <i data-lucide="truck" class="w-4 h-4"></i>
                <span>Pengiriman & Layanan</span>
            </a>
        @endif
    </div>

    @if($activeTab === 'account')
    <!-- Two-Column Layout -->
    <div class="grid grid-cols-1 lg:grid-cols-12 gap-6 items-stretch">
        
        <!-- Left Column: Foto Profil & Info Cepat (Col Span 4) -->
        <div class="lg:col-span-4 flex flex-col gap-6">
            
            <!-- Card 1: Avatar Profile Card -->
            <div class="bg-[#FCFAF6] rounded-3xl p-6 sm:p-7 border border-[#E2E0D8] shadow-xs text-center space-y-5">
                <div class="relative mx-auto w-28 h-28 sm:w-32 sm:h-32">
                    @if ($user->avatar_url)
                        <img src="{{ $user->avatar_url }}" 
                             alt="{{ $user->name }}" 
                             class="w-full h-full rounded-3xl object-cover border-4 border-white shadow-md">
                    @else
                        <div class="w-full h-full rounded-3xl bg-gradient-to-tr from-[#9d4300] to-[#f97316] text-white flex items-center justify-center font-black text-3xl sm:text-4xl shadow-md border-4 border-white">
                            {{ strtoupper(substr($user->name, 0, 2)) }}
                        </div>
                    @endif

                    <label for="avatar_file_input" 
                           class="absolute -bottom-2 -right-2 p-2.5 rounded-2xl bg-[#D95D28] text-white shadow-lg hover:bg-[#B8481A] transition-colors cursor-pointer border-2 border-white"
                           title="Ganti Foto Profil">
                        <i data-lucide="camera" class="w-4 h-4"></i>
                    </label>
                </div>

                <div>
                    <h3 class="text-lg font-bold text-[#2D2E31]">{{ $user->name }}</h3>
                    <p class="text-xs text-[#6A6C70] mt-0.5">{{ $user->email }}</p>
                    
                    <div class="mt-3 flex items-center justify-center gap-2">
                        @if ($user->isSuperAdmin())
                            <span class="px-3 py-1 rounded-full text-[11px] font-extrabold bg-orange-50 text-[#D95D28] border border-orange-200">
                                Super Admin
                            </span>
                        @elseif ($user->isStaff())
                            <span class="px-3 py-1 rounded-full text-[11px] font-extrabold bg-sky-50 text-sky-700 border border-sky-200">
                                Staff Toko & Klinik
                            </span>
                        @else
                            <span class="px-3 py-1 rounded-full text-[11px] font-extrabold bg-stone-100 text-stone-700 border border-stone-200">
                                Admin Toko
                            </span>
                        @endif
                    </div>
                </div>

                <!-- Avatar Actions -->
                <div class="pt-4 border-t border-[#EAE8E1] space-y-2">
                    <form action="{{ route('admin.settings.profile') }}" method="POST" enctype="multipart/form-data" id="avatar-form">
                        @csrf
                        @method('PUT')
                        <input type="hidden" name="name" value="{{ $user->name }}">
                        <input type="hidden" name="email" value="{{ $user->email }}">
                        <input type="file" id="avatar_file_input" name="avatar_file" accept="image/*" class="hidden" onchange="document.getElementById('avatar-form').submit()">
                    </form>

                    <label for="avatar_file_input" 
                           class="w-full flex items-center justify-center gap-2 px-4 py-2.5 rounded-xl font-bold text-xs bg-[#EFEFEA] hover:bg-[#E5E4DE] text-[#2D2E31] border border-[#E2E0D8] transition-colors cursor-pointer">
                        <i data-lucide="upload" class="w-4 h-4 text-[#6A6C70]"></i>
                        <span>Unggah Foto Baru</span>
                    </label>

                    @if ($user->avatar)
                        <form action="{{ route('admin.settings.avatar.delete') }}" method="POST"
                              onsubmit="return window.adminConfirmForm(event, this, { title: 'Hapus Foto Profil?', message: 'Foto profil Anda akan dihapus dan kembali ke avatar inisial.', confirmText: 'Ya, Hapus Foto', variant: 'danger' })">
                            @csrf
                            @method('DELETE')
                            <button type="submit" 
                                    class="w-full flex items-center justify-center gap-2 px-4 py-2 rounded-xl font-semibold text-xs text-red-600 hover:bg-red-50/80 transition-colors cursor-pointer">
                                <i data-lucide="trash-2" class="w-3.5 h-3.5"></i>
                                <span>Hapus Foto Profil</span>
                            </button>
                        </form>
                    @endif

                    <p class="text-[10px] text-[#8C8E92] mt-1">Format: JPG, PNG, WEBP (Maksimal 2MB)</p>
                </div>

            </div>

            <!-- Card 2: Ringkasan Akun & Keamanan -->
            <div class="bg-[#FCFAF6] rounded-3xl p-6 border border-[#E2E0D8] shadow-xs space-y-4 text-xs flex-1">
                <h4 class="font-extrabold text-sm text-[#2D2E31] flex items-center gap-2">
                    <i data-lucide="shield-check" class="w-4 h-4 text-[#D95D28]"></i>
                    <span>Informasi Akun</span>
                </h4>

                <div class="space-y-3 divide-y divide-[#EAE8E1]">
                    <div class="pt-1 flex items-center justify-between text-[#6A6C70]">
                        <span>ID Pengguna</span>
                        <span class="font-bold text-[#2D2E31]">{{ $user->formatted_id }}</span>
                    </div>
                    <div class="pt-2.5 flex items-center justify-between text-[#6A6C70]">
                        <span>Terdaftar Sejak</span>
                        <span class="font-semibold text-[#2D2E31]">{{ $user->created_at ? $user->created_at->timezone(config('app.timezone', 'Asia/Jakarta'))->locale('id')->translatedFormat('d M Y') : '-' }}</span>
                    </div>
                    <div class="pt-2.5 flex items-center justify-between text-[#6A6C70]">
                        <span>Pembaruan Terakhir</span>
                        <span class="font-semibold text-[#2D2E31]">{{ $user->updated_at ? $user->updated_at->diffForHumans() : '-' }}</span>
                    </div>
                    <div class="pt-2.5 flex items-center justify-between text-[#6A6C70]">
                        <span>Verifikasi Email</span>
                        <span class="font-bold text-emerald-600 flex items-center gap-1">
                            <i data-lucide="check" class="w-3.5 h-3.5"></i> Terverifikasi
                        </span>
                    </div>
                </div>
            </div>

        </div>

        <!-- Right Column: Form Biodata & Ganti Password (Col Span 8) -->
        <div class="lg:col-span-8 flex flex-col gap-6">
            
            <!-- SECTION 1: Biodata Akun -->
            <div class="bg-[#FCFAF6] rounded-3xl p-6 sm:p-8 border border-[#E2E0D8] shadow-xs space-y-6">
                <div class="flex items-center gap-3 pb-5 border-b border-[#EAE8E1]">
                    <div class="w-10 h-10 rounded-2xl bg-orange-50 text-[#D95D28] flex items-center justify-center font-bold">
                        <i data-lucide="user" class="w-5 h-5"></i>
                    </div>
                    <div>
                        <h3 class="font-bold text-base text-[#2D2E31]">Biodata & Data Diri Akun</h3>
                        <p class="text-xs text-[#6A6C70]">Perbarui nama lengkap, email, dan nomor telepon kontak Anda.</p>
                    </div>
                </div>

                <form action="{{ route('admin.settings.profile') }}" method="POST" enctype="multipart/form-data" class="space-y-5">
                    @csrf
                    @method('PUT')

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-5">
                        <!-- Nama Lengkap -->
                        <div>
                            <label for="name" class="block font-bold text-xs text-[#2D2E31] mb-2">
                                Nama Lengkap <span class="text-red-500">*</span>
                            </label>
                            <input type="text" 
                                   id="name" 
                                   name="name" 
                                   value="{{ old('name', $user->name) }}" 
                                   required 
                                   placeholder="Contoh: Admin Toko MEOW"
                                   class="w-full px-4 py-3 rounded-2xl border border-slate-200 bg-white text-xs sm:text-sm font-medium text-slate-800 placeholder:text-slate-400 focus:ring-2 focus:ring-[#D95D28]/20 focus:border-[#D95D28] outline-none transition-all">
                        </div>

                        <!-- Username (Locked) -->
                        <div>
                            <label for="username" class="block font-bold text-xs text-[#2D2E31] mb-2">
                                Username Login
                            </label>
                            <div class="relative">
                                <span class="absolute inset-y-0 left-0 pl-3.5 flex items-center text-slate-400 font-semibold text-xs sm:text-sm">@</span>
                                <input type="text" 
                                       id="username" 
                                       value="{{ $user->username ?? '-' }}" 
                                       readonly
                                       disabled
                                       class="w-full pl-8 pr-10 py-3 rounded-2xl border border-slate-200 bg-slate-100 text-slate-500 cursor-not-allowed text-xs sm:text-sm font-medium outline-none">
                                <span class="absolute inset-y-0 right-0 pr-3.5 flex items-center text-slate-400 pointer-events-none" title="Username terkunci">
                                    <i data-lucide="lock" class="w-4 h-4"></i>
                                </span>
                            </div>
                            <p class="mt-1.5 text-[11px] text-slate-500 flex items-center gap-1">
                                <i data-lucide="info" class="w-3 h-3 shrink-0"></i>
                                <span>Username bersifat permanen dan tidak dapat diubah.</span>
                            </p>
                        </div>

                        <!-- Email -->
                        <div>
                            <label for="email" class="block font-bold text-xs text-[#2D2E31] mb-2">
                                Alamat Email <span class="text-red-500">*</span>
                            </label>
                            <input type="email" 
                                   id="email" 
                                   name="email" 
                                   value="{{ old('email', $user->email) }}" 
                                   required 
                                   placeholder="admin@meowpetshop.com"
                                   class="w-full px-4 py-3 rounded-2xl border border-slate-200 bg-white text-xs sm:text-sm font-medium text-slate-800 placeholder:text-slate-400 focus:ring-2 focus:ring-[#D95D28]/20 focus:border-[#D95D28] outline-none transition-all">
                        </div>

                        <!-- Nomor Telepon / WA Pribadi -->
                        <div>
                            <label for="phone" class="block font-bold text-xs text-[#2D2E31] mb-2">
                                Nomor Telepon / WA Pribadi
                            </label>
                            <input type="text" 
                                   id="phone" 
                                   name="phone" 
                                   value="{{ old('phone', $user->phone) }}" 
                                   placeholder="Contoh: 081234567890"
                                   class="w-full px-4 py-3 rounded-2xl border border-slate-200 bg-white text-xs sm:text-sm font-medium text-slate-800 placeholder:text-slate-400 focus:ring-2 focus:ring-[#D95D28]/20 focus:border-[#D95D28] outline-none transition-all">
                        </div>
                    </div>

                    <div class="pt-3 flex items-center justify-end">
                        <button type="submit" 
                                class="inline-flex items-center gap-2 px-6 py-3 rounded-2xl font-bold text-xs sm:text-sm text-white bg-[#D95D28] hover:bg-[#B8481A] transition-colors shadow-xs cursor-pointer">
                            <i data-lucide="check" class="w-4 h-4"></i>
                            <span>Simpan Perubahan Biodata</span>
                        </button>
                    </div>
                </form>
            </div>

            <!-- SECTION 2: Keamanan & Ganti Kata Sandi (Password) -->
            <div class="bg-[#FCFAF6] rounded-3xl p-6 sm:p-8 border border-[#E2E0D8] shadow-xs space-y-6">
                <div class="flex items-center gap-3 pb-5 border-b border-[#EAE8E1]">
                    <div class="w-10 h-10 rounded-2xl bg-orange-50 text-[#D95D28] flex items-center justify-center font-bold">
                        <i data-lucide="key" class="w-5 h-5"></i>
                    </div>
                    <div>
                        <h3 class="font-bold text-base text-[#2D2E31]">Keamanan & Ganti Kata Sandi</h3>
                        <p class="text-xs text-[#6A6C70]">Pastikan akun Anda menggunakan kata sandi yang aman dan tidak dibagikan kepada orang lain.</p>
                    </div>
                </div>

                <form action="{{ route('admin.settings.password') }}" method="POST" class="space-y-5">
                    @csrf
                    @method('PUT')

                    <!-- Kata Sandi Saat Ini -->
                    <div>
                        <label for="current_password" class="block font-bold text-xs text-[#2D2E31] mb-2">
                            Kata Sandi Saat Ini <span class="text-red-500">*</span>
                        </label>
                        <div class="relative">
                            <input type="password" 
                                   id="current_password" 
                                   name="current_password" 
                                   required 
                                   placeholder="Masukkan kata sandi lama Anda"
                                   class="w-full px-4 py-3 pr-11 rounded-2xl border border-slate-200 bg-white text-xs sm:text-sm font-medium text-slate-800 placeholder:text-slate-400 focus:ring-2 focus:ring-[#D95D28]/20 focus:border-[#D95D28] outline-none transition-all">
                            <button type="button" 
                                    onclick="togglePasswordVisibility('current_password', this)"
                                    class="absolute inset-y-0 right-0 pr-3.5 flex items-center text-[#8C8E92] hover:text-[#2D2E31] cursor-pointer">
                                <i data-lucide="eye" class="w-4 h-4"></i>
                            </button>
                        </div>
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-5">
                        <!-- Kata Sandi Baru -->
                        <div>
                            <label for="password" class="block font-bold text-xs text-[#2D2E31] mb-2">
                                Kata Sandi Baru <span class="text-red-500">*</span>
                            </label>
                            <div class="relative">
                                <input type="password" 
                                       id="password" 
                                       name="password" 
                                       required 
                                       minlength="8"
                                       placeholder="Minimal 8 karakter"
                                       class="w-full px-4 py-3 pr-11 rounded-2xl border border-slate-200 bg-white text-xs sm:text-sm font-medium text-slate-800 placeholder:text-slate-400 focus:ring-2 focus:ring-[#D95D28]/20 focus:border-[#D95D28] outline-none transition-all">
                                <button type="button" 
                                        onclick="togglePasswordVisibility('password', this)"
                                        class="absolute inset-y-0 right-0 pr-3.5 flex items-center text-[#8C8E92] hover:text-[#2D2E31] cursor-pointer">
                                    <i data-lucide="eye" class="w-4 h-4"></i>
                                </button>
                            </div>
                        </div>

                        <!-- Konfirmasi Kata Sandi Baru -->
                        <div>
                            <label for="password_confirmation" class="block font-bold text-xs text-[#2D2E31] mb-2">
                                Konfirmasi Kata Sandi Baru <span class="text-red-500">*</span>
                            </label>
                            <div class="relative">
                                <input type="password" 
                                       id="password_confirmation" 
                                       name="password_confirmation" 
                                       required 
                                       placeholder="Ulangi kata sandi baru"
                                       class="w-full px-4 py-3 pr-11 rounded-2xl border border-slate-200 bg-white text-xs sm:text-sm font-medium text-slate-800 placeholder:text-slate-400 focus:ring-2 focus:ring-[#D95D28]/20 focus:border-[#D95D28] outline-none transition-all">
                                <button type="button" 
                                        onclick="togglePasswordVisibility('password_confirmation', this)"
                                        class="absolute inset-y-0 right-0 pr-3.5 flex items-center text-[#8C8E92] hover:text-[#2D2E31] cursor-pointer">
                                    <i data-lucide="eye" class="w-4 h-4"></i>
                                </button>
                            </div>
                        </div>
                    </div>

                    <div class="pt-3 flex items-center justify-end">
                        <button type="submit" 
                                class="inline-flex items-center gap-2 px-6 py-3 rounded-2xl font-bold text-xs sm:text-sm text-white bg-[#2D2E31] hover:bg-[#131b2e] transition-colors shadow-xs cursor-pointer">
                            <i data-lucide="lock" class="w-4 h-4"></i>
                            <span>Perbarui Kata Sandi</span>
                        </button>
                    </div>
                </form>
            </div>

        </div>

    </div>
    @elseif($isSuperAdmin)
        @include('pages.admin._store_settings_tabs', ['activeTab' => $activeTab, 'storeSettings' => $storeSettings ?? []])
    @endif

</div>

<script>
    function togglePasswordVisibility(inputId, btn) {
        const input = document.getElementById(inputId);
        const icon = btn.querySelector('i');
        if (input.type === 'password') {
            input.type = 'text';
            icon.setAttribute('data-lucide', 'eye-off');
        } else {
            input.type = 'password';
            icon.setAttribute('data-lucide', 'eye');
        }
        if (window.lucide) {
            lucide.createIcons();
        }
    }
</script>
@endsection
