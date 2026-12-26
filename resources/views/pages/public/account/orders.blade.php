@extends('layouts.public')

@section('title', 'Portal Pelanggan - MEOW Pet Shop n Care')
@section('meta_description', 'Portal pelanggan resmi MEOW Pet Shop n Care Purwokerto. Kelola data profil akun, riwayat pesanan belanja produk, dan jadwal reservasi layanan dokter hewan, grooming, serta hotel anabul Anda.')

@section('content')
<div class="bg-[#faf8ff] min-h-screen py-5 sm:py-14">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 space-y-5 sm:space-y-6">

        <!-- Breadcrumb (Desktop / Tablet Only) -->
        <nav class="hidden sm:flex items-center gap-2 text-xs text-stone-500">
            <a href="{{ route('home') }}" class="hover:text-[#f97316] transition-colors flex items-center gap-1">
                <i data-lucide="home" class="w-3.5 h-3.5"></i>
                <span>Beranda</span>
            </a>
            <i data-lucide="chevron-right" class="w-3.5 h-3.5 text-stone-400"></i>
            <span class="text-stone-800 font-semibold">Portal Pelanggan</span>
            <i data-lucide="chevron-right" class="w-3.5 h-3.5 text-stone-400"></i>
            <span class="text-[#f97316] font-semibold">
                @if($tab === 'profile') Profil Akun Saya
                @elseif($tab === 'security') Keamanan / Ubah Password
                @elseif($tab === 'bookings') Pesanan Layanan Saya
                @else Pesanan Produk Saya
                @endif
            </span>
        </nav>

        <!-- Notification Alert -->
        @if(session('status'))
        <div class="bg-emerald-50 border border-emerald-200 text-emerald-800 rounded-2xl p-4 sm:p-5 flex items-start gap-3 shadow-sm animate-fade-in">
            <div class="w-8 h-8 rounded-xl bg-emerald-100 flex items-center justify-center shrink-0 text-emerald-600 mt-0.5">
                <i data-lucide="check-circle-2" class="w-5 h-5"></i>
            </div>
            <div class="flex-grow">
                <h4 class="font-bold text-sm text-emerald-900">Pemberitahuan Sukses</h4>
                <p class="text-xs sm:text-sm text-emerald-700 mt-0.5">{{ session('status') }}</p>
            </div>
        </div>
        @endif

        @if(session('error'))
        <div class="bg-rose-50 border border-rose-200 text-rose-800 rounded-2xl p-4 sm:p-5 flex items-start gap-3 shadow-sm">
            <div class="w-8 h-8 rounded-xl bg-rose-100 flex items-center justify-center shrink-0 text-rose-600 mt-0.5">
                <i data-lucide="alert-circle" class="w-5 h-5"></i>
            </div>
            <div class="flex-grow">
                <h4 class="font-bold text-sm text-rose-900">Perhatian</h4>
                <p class="text-xs sm:text-sm text-rose-700 mt-0.5">{{ session('error') }}</p>
            </div>
        </div>
        @endif

        <!-- Main Layout: Left Sidebar + Right Content -->
        <div class="flex flex-col lg:flex-row gap-5 lg:gap-8 items-start">
            
            <!-- Left Sidebar Navigation (Akun Saya, Pesanan Produk Saya, Pesanan Layanan Saya) -->
            <aside class="w-full lg:w-72 xl:w-80 shrink-0 space-y-3 lg:space-y-4">
                
                @php
                    $sidebarOrdersCount = $totalOrdersCount ?? $orders->count();
                    $sidebarBookingsCount = $totalBookingsCount ?? $bookings->count();
                    $sidebarCsText = rawurlencode('Halo Admin MEOW Petshop & Care, saya ' . ($user->name ?? auth()->user()->name) . ' ingin bertanya mengenai akun/pesanan saya.');
                @endphp

                <!-- User Profile Mini-Card -->
                <div class="bg-white rounded-2xl lg:rounded-3xl p-4 lg:p-5 border border-stone-200/90 shadow-xs flex items-center gap-3.5">
                    <div class="w-11 h-11 lg:w-12 lg:h-12 rounded-full bg-gradient-to-tr from-[#f97316] to-amber-400 text-white flex items-center justify-center font-black text-base lg:text-lg shadow-sm shrink-0 overflow-hidden">
                        @if($user->avatar)
                            <img src="{{ $user->avatar_url }}" alt="{{ $user->name }}" class="w-full h-full object-cover">
                        @else
                            {{ strtoupper(substr($user->name, 0, 1)) }}
                        @endif
                    </div>
                    <div class="min-w-0 flex-1">
                        <h4 class="font-extrabold text-sm text-[#131b2e] truncate">{{ $user->name }}</h4>
                        <p class="text-xs text-stone-500 truncate">
                            {{ $user->username ? '@' . $user->username : '@' . \Illuminate\Support\Str::slug($user->name) }}
                        </p>
                    </div>
                </div>

                <!-- Mobile Underline Navigation Tabs (< lg) -->
                <nav class="lg:hidden grid grid-cols-4 border-b border-stone-200 pt-1" aria-label="Menu Portal Pelanggan">
                    <a href="{{ route('account.orders', ['tab' => 'profile']) }}"
                       class="flex flex-col items-center justify-center gap-1 py-2.5 px-1 text-[11px] border-b-2 -mb-px transition-colors {{ $tab === 'profile' ? 'border-[#f97316] text-[#f97316] font-bold' : 'border-transparent text-stone-500 hover:text-stone-800 font-semibold' }}">
                        <i data-lucide="user" class="w-4 h-4"></i>
                        <span class="leading-none">Profil</span>
                    </a>
                    <a href="{{ route('account.orders', ['tab' => 'security']) }}"
                       class="flex flex-col items-center justify-center gap-1 py-2.5 px-1 text-[11px] border-b-2 -mb-px transition-colors {{ $tab === 'security' ? 'border-[#f97316] text-[#f97316] font-bold' : 'border-transparent text-stone-500 hover:text-stone-800 font-semibold' }}">
                        <i data-lucide="shield-check" class="w-4 h-4"></i>
                        <span class="leading-none">Keamanan</span>
                    </a>
                    <a href="{{ route('account.orders', ['tab' => 'orders']) }}"
                       class="flex flex-col items-center justify-center gap-1 py-2.5 px-1 text-[11px] border-b-2 -mb-px transition-colors {{ $tab === 'orders' ? 'border-[#f97316] text-[#f97316] font-bold' : 'border-transparent text-stone-500 hover:text-stone-800 font-semibold' }}">
                        <span class="relative inline-flex">
                            <i data-lucide="shopping-bag" class="w-4 h-4"></i>
                            @if($sidebarOrdersCount > 0)
                                <span class="absolute -top-1.5 -right-2.5 min-w-[16px] h-4 px-1 rounded-full text-[9px] font-bold flex items-center justify-center leading-none ring-2 ring-[#faf8ff] {{ $tab === 'orders' ? 'bg-[#f97316] text-white' : 'bg-stone-200 text-stone-700' }}">{{ $sidebarOrdersCount }}</span>
                            @endif
                        </span>
                        <span class="leading-none">Produk</span>
                    </a>
                    <a href="{{ route('account.orders', ['tab' => 'bookings']) }}"
                       class="flex flex-col items-center justify-center gap-1 py-2.5 px-1 text-[11px] border-b-2 -mb-px transition-colors {{ $tab === 'bookings' ? 'border-[#f97316] text-[#f97316] font-bold' : 'border-transparent text-stone-500 hover:text-stone-800 font-semibold' }}">
                        <span class="relative inline-flex">
                            <i data-lucide="calendar" class="w-4 h-4"></i>
                            @if($sidebarBookingsCount > 0)
                                <span class="absolute -top-1.5 -right-2.5 min-w-[16px] h-4 px-1 rounded-full text-[9px] font-bold flex items-center justify-center leading-none ring-2 ring-[#faf8ff] {{ $tab === 'bookings' ? 'bg-[#f97316] text-white' : 'bg-stone-200 text-stone-700' }}">{{ $sidebarBookingsCount }}</span>
                            @endif
                        </span>
                        <span class="leading-none">Layanan</span>
                    </a>
                </nav>

                <!-- Desktop Navigation Menu (Sidebar Portal Pelanggan Sesuai Gambar) -->
                <div class="hidden lg:block bg-white rounded-3xl p-4 sm:p-5 border border-stone-200/90 shadow-xs space-y-4 text-xs sm:text-sm">
                    
                    <!-- Group 1: Akun Saya -->
                    <div class="space-y-1">
                        <div class="flex items-center gap-2.5 px-3 py-1.5 font-black text-[#131b2e]">
                            <i data-lucide="user" class="w-4 h-4 text-[#f97316]"></i>
                            <span>Akun Saya</span>
                        </div>
                        <div class="pl-7 space-y-1">
                            <a href="{{ route('account.orders', ['tab' => 'profile']) }}" 
                               class="block px-3 py-2 rounded-xl transition-all font-semibold {{ $tab === 'profile' ? 'text-[#f97316] bg-orange-50 font-bold' : 'text-stone-600 hover:text-stone-900 hover:bg-stone-50' }}">
                                Profil
                            </a>
                            <a href="{{ route('account.orders', ['tab' => 'security']) }}" 
                               class="block px-3 py-2 rounded-xl transition-all font-semibold {{ $tab === 'security' ? 'text-[#f97316] bg-orange-50 font-bold' : 'text-stone-600 hover:text-stone-900 hover:bg-stone-50' }}">
                                Keamanan / Ubah Password
                            </a>
                        </div>
                    </div>

                    <!-- Group 2: Pesanan Saya -->
                    <div class="space-y-1 pt-2 border-t border-stone-100">
                        <div class="flex items-center gap-2.5 px-3 py-1.5 font-black text-[#131b2e]">
                            <i data-lucide="clipboard-list" class="w-4 h-4 text-[#f97316]"></i>
                            <span>Pesanan Saya</span>
                        </div>
                        <div class="pl-7 space-y-1">
                            <a href="{{ route('account.orders', ['tab' => 'orders']) }}" 
                               class="flex items-center justify-between px-3 py-2 rounded-xl transition-all font-semibold {{ $tab === 'orders' ? 'text-[#f97316] bg-orange-50 font-bold' : 'text-stone-600 hover:text-stone-900 hover:bg-stone-50' }}">
                                <span>Pesanan Produk Saya</span>
                                @if($sidebarOrdersCount > 0)
                                <span class="px-2 py-0.5 rounded-full text-[10px] font-bold {{ $tab === 'orders' ? 'bg-[#f97316] text-white' : 'bg-stone-100 text-stone-600' }}">{{ $sidebarOrdersCount }}</span>
                                @endif
                            </a>
                            <a href="{{ route('account.orders', ['tab' => 'bookings']) }}" 
                               class="flex items-center justify-between px-3 py-2 rounded-xl transition-all font-semibold {{ $tab === 'bookings' ? 'text-[#f97316] bg-orange-50 font-bold' : 'text-stone-600 hover:text-stone-900 hover:bg-stone-50' }}">
                                <span>Pesanan Layanan Saya</span>
                                @if($sidebarBookingsCount > 0)
                                <span class="px-2 py-0.5 rounded-full text-[10px] font-bold {{ $tab === 'bookings' ? 'bg-[#f97316] text-white' : 'bg-stone-100 text-stone-600' }}">{{ $sidebarBookingsCount }}</span>
                                @endif
                            </a>
                        </div>
                    </div>

                    <!-- Group 3: Bantuan & Logout -->
                    <div class="space-y-1 pt-2 border-t border-stone-100">
                        <a href="https://wa.me/{{ config('store.whatsapp_number') }}?text={{ $sidebarCsText }}" 
                           target="_blank"
                           rel="noopener noreferrer"
                           class="flex items-center gap-2.5 px-3 py-2 rounded-xl text-stone-600 hover:text-emerald-700 hover:bg-emerald-50 transition-colors font-medium">
                            <i data-lucide="message-circle" class="w-4 h-4 text-emerald-500"></i>
                            <span>Hubungi CS</span>
                        </a>

                        <form action="{{ route('logout') }}" method="POST">
                            @csrf
                            <button type="submit" 
                                    class="w-full flex items-center gap-2.5 px-3 py-2 rounded-xl text-stone-500 hover:text-rose-600 hover:bg-rose-50 transition-colors font-medium cursor-pointer text-left">
                                <i data-lucide="log-out" class="w-4 h-4 text-stone-400"></i>
                                <span>Keluar Akun</span>
                            </button>
                        </form>
                    </div>

                </div>

            </aside>

            <!-- Right Content Area -->
            <main class="flex-1 min-w-0 w-full space-y-6">

                @if($tab === 'profile')
                <!-- TAB 1: PROFIL SAYA (AKUN SAYA) -->
                <div class="bg-white rounded-3xl p-6 sm:p-8 border border-stone-200/90 shadow-xs space-y-6">
                    
                    <!-- Section Header -->
                    <div class="pb-5 border-b border-stone-100">
                        <h2 class="text-xl font-black text-[#131b2e] tracking-tight">Profil Saya</h2>
                        <p class="text-xs sm:text-sm text-stone-500 mt-0.5">
                            Kelola informasi profil akun Anda untuk mengontrol dan mengamankan akun MEOW.
                        </p>
                    </div>

                    @if($errors->any())
                    <div class="p-4 rounded-2xl bg-rose-50 border border-rose-200 text-rose-800 text-xs sm:text-sm">
                        <p class="font-bold mb-1">Gagal menyimpan perubahan:</p>
                        <ul class="list-disc list-inside space-y-0.5 text-xs">
                            @foreach($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                    @endif

                    <!-- Profile Update Form -->
                    <form action="{{ route('account.profile.update') }}" method="POST" enctype="multipart/form-data" class="space-y-6">
                        @csrf
                        @method('PUT')

                        <div class="flex flex-col-reverse md:flex-row gap-8 items-start">
                            
                            <!-- Left Form Fields (Username, Email, Phone, Name) -->
                            <div class="flex-1 w-full space-y-4">
                                
                                <!-- Username -->
                                @php
                                    $isUsernameLocked = ! empty($user->username);
                                @endphp
                                <div class="space-y-1.5">
                                    <label for="username" class="block text-xs font-bold text-stone-700 uppercase tracking-wider">
                                        Username
                                    </label>
                                    <div class="relative">
                                        <span class="absolute left-3.5 top-2.5 {{ $isUsernameLocked ? 'text-slate-400' : 'text-stone-400' }} font-bold text-sm">@</span>
                                        <input type="text" id="username" name="username"
                                               value="{{ old('username', $user->username) }}"
                                               placeholder="username_anda"
                                               {{ $isUsernameLocked ? 'readonly' : '' }}
                                               class="w-full pl-8 {{ $isUsernameLocked ? 'pr-10 bg-slate-100 text-slate-500 border-slate-200 cursor-not-allowed' : 'pr-4 bg-white text-slate-800 border-slate-200 placeholder:text-slate-400 focus:border-orange-500 focus:ring-2 focus:ring-orange-500/20' }} py-2.5 rounded-2xl border text-xs sm:text-sm font-semibold focus:outline-none transition-all">
                                        @if($isUsernameLocked)
                                            <i data-lucide="lock" class="w-4 h-4 text-slate-400 absolute right-3.5 top-3 pointer-events-none" aria-hidden="true"></i>
                                        @endif
                                    </div>
                                    <p class="text-[11px] {{ $isUsernameLocked ? 'text-slate-500' : 'text-stone-400' }}">
                                        {{ $isUsernameLocked ? 'Username bersifat permanen dan tidak dapat diubah.' : 'Username unik untuk identitas akun Anda di MEOW Pet Shop.' }}
                                    </p>
                                </div>

                                <!-- Nama Lengkap -->
                                <div class="space-y-1.5">
                                    <label for="name" class="block text-xs font-bold text-stone-700 uppercase tracking-wider">
                                        Nama Lengkap <span class="text-rose-500">*</span>
                                    </label>
                                    <input type="text" id="name" name="name" required
                                           value="{{ old('name', $user->name) }}" 
                                           placeholder="Nama Lengkap Anda"
                                           class="w-full px-4 py-2.5 rounded-2xl border border-slate-200 bg-white text-base sm:text-sm font-semibold text-slate-800 placeholder:text-slate-400 focus:outline-none focus:border-orange-500 focus:ring-2 focus:ring-orange-500/20 transition-all">
                                </div>

                                <!-- Alamat Email -->
                                <div class="space-y-1.5">
                                    <label for="email" class="block text-xs font-bold text-stone-700 uppercase tracking-wider">
                                        Alamat Email <span class="text-rose-500">*</span>
                                    </label>
                                    <div class="relative">
                                        <input type="email" id="email" name="email" required
                                               value="{{ old('email', $user->email) }}" 
                                               placeholder="nama@email.com"
                                               class="w-full pl-10 pr-4 py-2.5 rounded-2xl border border-slate-200 bg-white text-base sm:text-sm font-semibold text-slate-800 placeholder:text-slate-400 focus:outline-none focus:border-orange-500 focus:ring-2 focus:ring-orange-500/20 transition-all">
                                        <i data-lucide="mail" class="w-4 h-4 text-slate-400 absolute left-3.5 top-3"></i>
                                    </div>
                                    <p class="text-[11px] text-stone-400">Email aktif untuk verifikasi, notifikasi transaksi dan riwayat belanja.</p>
                                </div>

                                <!-- Nomor Telepon / WhatsApp -->
                                <div class="space-y-1.5">
                                    <label for="phone" class="block text-xs font-bold text-stone-700 uppercase tracking-wider">
                                        Nomor Telepon / WhatsApp
                                    </label>
                                    <div class="relative">
                                        <input type="text" id="phone" name="phone" 
                                               value="{{ old('phone', $user->phone) }}" 
                                               placeholder="0812-3456-7890"
                                               class="w-full pl-10 pr-4 py-2.5 rounded-2xl border border-slate-200 bg-white text-base sm:text-sm font-semibold text-slate-800 placeholder:text-slate-400 focus:outline-none focus:border-orange-500 focus:ring-2 focus:ring-orange-500/20 transition-all">
                                        <i data-lucide="phone" class="w-4 h-4 text-slate-400 absolute left-3.5 top-3"></i>
                                    </div>
                                    <p class="text-[11px] text-stone-400">Nomor kontak utama kurir delivery dan konfirmasi jadwal booking anabul.</p>
                                </div>

                                <!-- Tombol Simpan -->
                                <div class="pt-4">
                                    <button type="submit" 
                                            class="inline-flex items-center gap-2 px-6 py-3 rounded-2xl bg-[#f97316] hover:bg-[#ea580c] text-white font-bold text-xs sm:text-sm shadow-md shadow-[#f97316]/20 transition-all cursor-pointer">
                                        <i data-lucide="check" class="w-4 h-4"></i>
                                        <span>Simpan Perubahan Data Diri</span>
                                    </button>
                                </div>

                            </div>

                            <!-- Right Photo Avatar Uploader -->
                            <div class="w-full md:w-56 flex flex-col items-center p-6 rounded-3xl bg-stone-50 border border-stone-200/70 text-center space-y-3 shrink-0">
                                <div class="relative group">
                                    <div class="w-24 h-24 rounded-full bg-gradient-to-tr from-[#f97316] to-amber-400 text-white flex items-center justify-center font-black text-3xl shadow-md overflow-hidden border-2 border-white">
                                        @if($user->avatar)
                                            <img id="avatar-preview-img" src="{{ $user->avatar_url }}" alt="{{ $user->name }}" class="w-full h-full object-cover">
                                        @else
                                            <span id="avatar-preview-initial">{{ strtoupper(substr($user->name, 0, 1)) }}</span>
                                            <img id="avatar-preview-img" src="" alt="Avatar" class="w-full h-full object-cover hidden">
                                        @endif
                                    </div>
                                </div>
                                <div>
                                    <label for="avatar_file" 
                                           class="inline-flex items-center gap-1.5 px-4 py-2 rounded-xl bg-white border border-stone-200 text-stone-700 hover:text-[#f97316] hover:border-orange-200 text-xs font-bold transition-all shadow-2xs cursor-pointer">
                                        <i data-lucide="image" class="w-3.5 h-3.5"></i>
                                        <span>Pilih Foto</span>
                                    </label>
                                    <input type="file" id="avatar_file" name="avatar_file" accept="image/png,image/jpeg,image/webp" class="hidden" onchange="previewAvatar(this)">
                                </div>
                                <p class="text-[11px] text-stone-400 leading-relaxed">
                                    Ukuran gambar maks. 2MB.<br>Format: JPG, PNG, WEBP.
                                </p>
                            </div>

                        </div>
                    </form>

                </div>

                @elseif($tab === 'security')
                <!-- TAB 2: KEAMANAN / UBAH PASSWORD -->
                <div class="bg-white rounded-3xl p-6 sm:p-8 border border-stone-200/90 shadow-xs space-y-6">
                    <div class="pb-5 border-b border-stone-100">
                        <h2 class="text-xl font-black text-[#131b2e] tracking-tight">Keamanan / Ubah Password</h2>
                        <p class="text-xs sm:text-sm text-stone-500 mt-0.5">
                            Perbarui password Anda secara berkala untuk menjaga keamanan akun pelanggan MEOW Pet Shop.
                        </p>
                    </div>

                    @if($errors->any())
                    <div class="p-4 rounded-2xl bg-rose-50 border border-rose-200 text-rose-800 text-xs sm:text-sm">
                        <p class="font-bold mb-1">Gagal memperbarui password:</p>
                        <ul class="list-disc list-inside space-y-0.5 text-xs">
                            @foreach($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                    @endif

                    @if(empty($user->password))
                    <div class="p-4 rounded-2xl bg-sky-50 border border-sky-200 text-sky-900 text-xs flex items-start gap-2.5">
                        <i data-lucide="info" class="w-4 h-4 text-sky-600 shrink-0 mt-0.5"></i>
                        <span>Akun Anda masuk menggunakan Google dan belum memiliki password lokal. Silakan buat password baru di bawah ini agar bisa login juga menggunakan email &amp; password.</span>
                    </div>
                    @endif

                    <form action="{{ route('account.password.update') }}" method="POST" class="space-y-4 max-w-xl">
                        @csrf
                        @method('PUT')

                        @if(! empty($user->password))
                        <div class="space-y-1.5">
                            <label for="current_password" class="block text-xs font-bold text-stone-700 uppercase tracking-wider">
                                Password Saat Ini <span class="text-rose-500">*</span>
                            </label>
                            <div class="relative">
                                <input type="password" id="current_password" name="current_password" required
                                       placeholder="Masukkan password saat ini"
                                       class="w-full pl-10 pr-11 py-2.5 rounded-2xl border border-slate-200 bg-white text-base sm:text-sm font-semibold text-slate-800 placeholder:text-slate-400 focus:outline-none focus:border-orange-500 focus:ring-2 focus:ring-orange-500/20 transition-all">
                                <i data-lucide="lock" class="w-4 h-4 text-slate-400 absolute left-3.5 top-3"></i>
                                <button type="button" onclick="togglePasswordVisibility('current_password')"
                                        class="absolute right-3 top-2.5 p-1 text-slate-400 hover:text-slate-600 cursor-pointer"
                                        aria-label="Tampilkan atau sembunyikan password saat ini">
                                    <i data-lucide="eye" class="w-4 h-4"></i>
                                </button>
                            </div>
                        </div>
                        @endif

                        <div class="space-y-1.5">
                            <label for="new_password" class="block text-xs font-bold text-stone-700 uppercase tracking-wider">
                                Password Baru <span class="text-rose-500">*</span>
                            </label>
                            <div class="relative">
                                <input type="password" id="new_password" name="password" required minlength="8"
                                       placeholder="Minimal 8 karakter"
                                       class="w-full pl-10 pr-11 py-2.5 rounded-2xl border border-slate-200 bg-white text-base sm:text-sm font-semibold text-slate-800 placeholder:text-slate-400 focus:outline-none focus:border-orange-500 focus:ring-2 focus:ring-orange-500/20 transition-all">
                                <i data-lucide="key-round" class="w-4 h-4 text-slate-400 absolute left-3.5 top-3"></i>
                                <button type="button" onclick="togglePasswordVisibility('new_password')"
                                        class="absolute right-3 top-2.5 p-1 text-slate-400 hover:text-slate-600 cursor-pointer"
                                        aria-label="Tampilkan atau sembunyikan password baru">
                                    <i data-lucide="eye" class="w-4 h-4"></i>
                                </button>
                            </div>
                            <p class="text-[11px] text-slate-500">Gunakan minimal 8 karakter dengan kombinasi huruf dan angka.</p>
                        </div>

                        <div class="space-y-1.5">
                            <label for="new_password_confirmation" class="block text-xs font-bold text-stone-700 uppercase tracking-wider">
                                Konfirmasi Password Baru <span class="text-rose-500">*</span>
                            </label>
                            <div class="relative">
                                <input type="password" id="new_password_confirmation" name="password_confirmation" required minlength="8"
                                       placeholder="Ulangi password baru"
                                       class="w-full pl-10 pr-11 py-2.5 rounded-2xl border border-slate-200 bg-white text-base sm:text-sm font-semibold text-slate-800 placeholder:text-slate-400 focus:outline-none focus:border-orange-500 focus:ring-2 focus:ring-orange-500/20 transition-all">
                                <i data-lucide="shield-check" class="w-4 h-4 text-slate-400 absolute left-3.5 top-3"></i>
                                <button type="button" onclick="togglePasswordVisibility('new_password_confirmation')"
                                        class="absolute right-3 top-2.5 p-1 text-slate-400 hover:text-slate-600 cursor-pointer"
                                        aria-label="Tampilkan atau sembunyikan konfirmasi password baru">
                                    <i data-lucide="eye" class="w-4 h-4"></i>
                                </button>
                            </div>
                        </div>

                        <div class="pt-3">
                            <button type="submit"
                                    class="inline-flex items-center gap-2 px-6 py-3 rounded-2xl bg-[#f97316] hover:bg-[#ea580c] text-white font-bold text-xs sm:text-sm shadow-md shadow-[#f97316]/20 transition-all cursor-pointer">
                                <i data-lucide="shield-check" class="w-4 h-4"></i>
                                <span>Simpan Password Baru</span>
                            </button>
                        </div>
                    </form>
                </div>

                @elseif($tab === 'orders')
                <!-- TAB 2: PESANAN PRODUK SAYA -->
                <div class="space-y-6">
                    
                    <div class="bg-white rounded-3xl p-6 border border-stone-200/90 shadow-xs flex flex-col sm:flex-row sm:items-center justify-between gap-4">
                        <div>
                            <h2 class="text-xl font-black text-[#131b2e] tracking-tight">Pesanan Produk Saya</h2>
                            <p class="text-xs sm:text-sm text-stone-500 mt-0.5">
                                Pantau status pengiriman, instruksi pembayaran, dan riwayat belanja produk kebutuhan anabul.
                            </p>
                        </div>
                        <a href="{{ route('catalog') }}" 
                           class="inline-flex items-center gap-2 px-4 py-2 rounded-xl bg-orange-50 hover:bg-orange-100 text-[#f97316] font-bold text-xs transition-colors self-start sm:self-auto shrink-0">
                            <i data-lucide="plus" class="w-4 h-4"></i>
                            <span>Beli Produk Baru</span>
                        </a>
                    </div>

                    <!-- Quick Filter Chips -->
                    <div class="flex items-center gap-2 overflow-x-auto pb-2 scrollbar-none text-xs">
                        <button type="button" onclick="filterOrders('all')" class="order-filter-chip active whitespace-nowrap shrink-0 px-4 py-2 rounded-full border bg-orange-500 text-white border-orange-500 font-semibold shadow-sm cursor-pointer transition" data-filter="all">Semua</button>
                        <button type="button" onclick="filterOrders('pending')" class="order-filter-chip whitespace-nowrap shrink-0 px-4 py-2 rounded-full border font-medium bg-white text-slate-600 border-slate-200 hover:border-orange-300 hover:text-orange-600 transition cursor-pointer" data-filter="pending">Menunggu Konfirmasi</button>
                        <button type="button" onclick="filterOrders('processing')" class="order-filter-chip whitespace-nowrap shrink-0 px-4 py-2 rounded-full border font-medium bg-white text-slate-600 border-slate-200 hover:border-orange-300 hover:text-orange-600 transition cursor-pointer" data-filter="processing">Sedang Diproses</button>
                        <button type="button" onclick="filterOrders('shipping')" class="order-filter-chip whitespace-nowrap shrink-0 px-4 py-2 rounded-full border font-medium bg-white text-slate-600 border-slate-200 hover:border-orange-300 hover:text-orange-600 transition cursor-pointer" data-filter="shipping">Dalam Pengiriman</button>
                        <button type="button" onclick="filterOrders('completed')" class="order-filter-chip whitespace-nowrap shrink-0 px-4 py-2 rounded-full border font-medium bg-white text-slate-600 border-slate-200 hover:border-orange-300 hover:text-orange-600 transition cursor-pointer" data-filter="completed">Selesai</button>
                        <button type="button" onclick="filterOrders('cancelled')" class="order-filter-chip whitespace-nowrap shrink-0 px-4 py-2 rounded-full border font-medium bg-white text-slate-600 border-slate-200 hover:border-orange-300 hover:text-orange-600 transition cursor-pointer" data-filter="cancelled">Dibatalkan</button>
                    </div>

                    @if($orders->isEmpty())
                    <!-- Empty State Orders -->
                    <div class="bg-white rounded-3xl p-10 sm:p-14 text-center border border-stone-200/80 shadow-sm space-y-4">
                        <div class="w-16 h-16 rounded-full bg-orange-100 text-[#f97316] flex items-center justify-center mx-auto">
                            <i data-lucide="shopping-bag" class="w-8 h-8"></i>
                        </div>
                        <h3 class="text-lg font-bold text-[#131b2e]">Belum Ada Riwayat Pesanan</h3>
                        <p class="text-stone-500 text-sm max-w-md mx-auto">
                            Anda belum pernah melakukan pemesanan pakan atau perlengkapan anabul. Yuk jelajahi katalog produk berkualitas kami!
                        </p>
                        <div class="pt-2">
                            <a href="{{ route('catalog') }}" class="inline-flex items-center gap-2 px-6 py-3 rounded-full bg-[#f97316] hover:bg-orange-600 text-white font-bold text-sm shadow-md transition-colors">
                                <i data-lucide="sparkles" class="w-4 h-4"></i>
                                <span>Belanja di Katalog Sekarang</span>
                            </a>
                        </div>
                    </div>
                    @else
                    <!-- Orders List -->
                    <div class="space-y-4" id="orders-list">
                        @foreach($orders as $order)
                        @php
                            $orderStatusMeta = [
                                'pending' => [
                                    'bg' => 'bg-amber-50',
                                    'text' => 'text-amber-800',
                                    'border' => 'border-amber-200',
                                    'label' => 'Menunggu Konfirmasi',
                                    'step' => 1,
                                    'icon' => 'clock',
                                ],
                                'processing' => [
                                    'bg' => 'bg-sky-50',
                                    'text' => 'text-sky-800',
                                    'border' => 'border-sky-200',
                                    'label' => 'Sedang Diproses',
                                    'step' => 2,
                                    'icon' => 'package-check',
                                ],
                                'shipping' => [
                                    'bg' => 'bg-indigo-50',
                                    'text' => 'text-indigo-800',
                                    'border' => 'border-indigo-200',
                                    'label' => $order->delivery_method === 'delivery' ? 'Dalam Pengiriman' : 'Siap Diambil di Toko',
                                    'step' => 3,
                                    'icon' => $order->delivery_method === 'delivery' ? 'truck' : 'store',
                                ],
                                'completed' => [
                                    'bg' => 'bg-emerald-50',
                                    'text' => 'text-emerald-800',
                                    'border' => 'border-emerald-200',
                                    'label' => 'Pesanan Selesai',
                                    'step' => 4,
                                    'icon' => 'check-circle-2',
                                ],
                                'cancelled' => [
                                    'bg' => 'bg-rose-50',
                                    'text' => 'text-rose-800',
                                    'border' => 'border-rose-200',
                                    'label' => 'Pesanan Dibatalkan',
                                    'step' => 0,
                                    'icon' => 'x-circle',
                                ],
                            ];
                            $statusInfo = $orderStatusMeta[$order->status] ?? $orderStatusMeta['pending'];
                        @endphp
                        @php
                            $firstOrderItem = $order->items->first();
                            $orderTotalItemsQty = $order->items->sum('quantity');
                            $orderFinalAmount = $order->final_amount ?: $order->total_amount;
                        @endphp
                        <div class="order-card bg-white rounded-2xl sm:rounded-3xl border border-stone-200/80 shadow-xs hover:border-orange-200 transition-all overflow-hidden" data-status="{{ $order->status }}">
                            <!-- Compact Clickable Row (Default Collapsed) -->
                            <button type="button"
                                    onclick="togglePortalCardDetail(this)"
                                    aria-expanded="false"
                                    class="w-full p-4 sm:p-5 text-left hover:bg-stone-50/70 focus:outline-none focus-visible:ring-2 focus-visible:ring-orange-400/50 focus-visible:ring-inset rounded-t-2xl sm:rounded-t-3xl transition-colors cursor-pointer space-y-3">
                                <!-- Row 1: Order Code (Left) & Status Badge (Right) -->
                                <div class="flex items-start justify-between gap-2.5">
                                    <div class="min-w-0">
                                        <span class="font-extrabold text-[#131b2e] text-sm sm:text-base block truncate">{{ $order->order_code }}</span>
                                        <p class="text-[11px] sm:text-xs text-stone-500 mt-0.5 leading-snug">
                                            {{ $order->created_at->timezone(config('app.timezone', 'Asia/Jakarta'))->translatedFormat('d M Y, H:i') }} WIB
                                            <span class="text-stone-300 mx-1">•</span>
                                            <span>{{ $order->delivery_method === 'delivery' ? 'Kurir Toko (Delivery)' : 'Ambil di Toko' }}</span>
                                        </p>
                                    </div>
                                    <span class="shrink-0 inline-flex items-center gap-1 px-2.5 sm:px-3 py-1 rounded-full text-[11px] sm:text-xs font-bold whitespace-nowrap {{ $statusInfo['bg'] }} {{ $statusInfo['text'] }} border {{ $statusInfo['border'] }}">
                                        <i data-lucide="{{ $statusInfo['icon'] }}" class="w-3 h-3 sm:w-3.5 sm:h-3.5"></i>
                                        <span>{{ $statusInfo['label'] }}</span>
                                    </span>
                                </div>

                                <!-- Row 2: Product Preview (Left) & Total + Payment + Chevron (Right) -->
                                <div class="flex items-center justify-between gap-3 pt-2.5 border-t border-stone-100">
                                    <div class="flex items-center gap-2.5 min-w-0 flex-1">
                                        <div class="w-10 h-10 rounded-xl bg-stone-100 flex items-center justify-center text-stone-400 shrink-0 overflow-hidden">
                                            @if($firstOrderItem && $firstOrderItem->product && $firstOrderItem->product->image_url)
                                                <img src="{{ $firstOrderItem->product->image_url }}" alt="{{ $firstOrderItem->product->name }}" class="w-full h-full object-cover">
                                            @else
                                                <i data-lucide="package" class="w-5 h-5 text-stone-300"></i>
                                            @endif
                                        </div>
                                        <div class="min-w-0">
                                            <p class="font-bold text-xs sm:text-sm text-[#131b2e] truncate">{{ $firstOrderItem?->product?->name ?? 'Produk MEOW' }}</p>
                                            <p class="text-[11px] text-stone-500">
                                                {{ $order->items->count() > 1 ? $order->items->count() . ' jenis produk (' . $orderTotalItemsQty . ' item)' : 'x' . ($firstOrderItem?->quantity ?? 1) }}
                                            </p>
                                        </div>
                                    </div>

                                    <div class="flex items-center gap-2 sm:gap-3 shrink-0">
                                        <div class="text-right">
                                            <span class="text-sm sm:text-base font-black text-[#f97316] block leading-tight whitespace-nowrap">
                                                Rp {{ number_format($orderFinalAmount, 0, ',', '.') }}
                                            </span>
                                            @if($order->payment_status !== 'paid')
                                            <span class="text-[10px] font-bold {{ $order->payment_status === 'rejected' ? 'text-rose-600' : 'text-amber-700' }}">
                                                @if($order->payment_status === 'pending_verification') Verifikasi Bayar
                                                @elseif($order->payment_status === 'rejected') Bukti Ditolak
                                                @elseif($order->payment_method === 'cod') COD
                                                @else Belum Dibayar
                                                @endif
                                            </span>
                                            @endif
                                        </div>
                                        <span class="w-7 h-7 rounded-full bg-stone-100 text-stone-500 flex items-center justify-center shrink-0">
                                            <i data-lucide="chevron-down" class="detail-chevron w-4 h-4 transition-transform duration-200"></i>
                                        </span>
                                    </div>
                                </div>
                            </button>

                            <!-- Collapsible Full Detail Panel -->
                            <div class="portal-detail-panel hidden border-t border-stone-100 p-4 sm:p-6 bg-stone-50/40 space-y-5">
                                <span class="text-[11px] font-bold uppercase tracking-wider text-stone-400 block">Detail &amp; Lacak Pesanan</span>

                                <!-- Visual Progress Tracker (Stepper) untuk Pesanan Produk -->
                                @if($order->status !== 'cancelled')
                                <div class="px-2 py-3.5 sm:p-4 rounded-2xl bg-white border border-stone-200/70">
                                    @php
                                        $orderSteps = [
                                            ['step' => 1, 'label' => 'Pesanan Dibuat', 'icon' => 'file-text'],
                                            ['step' => 2, 'label' => 'Diproses Toko', 'icon' => 'package-check'],
                                            ['step' => 3, 'label' => $order->delivery_method === 'delivery' ? 'Dalam Pengiriman' : 'Siap Diambil', 'icon' => $order->delivery_method === 'delivery' ? 'truck' : 'store'],
                                            ['step' => 4, 'label' => 'Pesanan Selesai', 'icon' => 'check-circle-2'],
                                        ];
                                    @endphp
                                    @include('pages.public.account._stepper', [
                                        'steps' => $orderSteps,
                                        'currentStep' => $statusInfo['step'],
                                        'gridColsClass' => 'sm:grid-cols-4',
                                    ])
                                </div>
                                @else
                                <div class="p-3 bg-rose-50/60 rounded-xl border border-rose-200/70 text-xs text-rose-800 flex items-center gap-2">
                                    <i data-lucide="alert-octagon" class="w-4 h-4 text-rose-600 shrink-0"></i>
                                    <span>Pesanan ini telah dibatalkan. Jika Anda memiliki pertanyaan atau kendala, silakan hubungi CS MEOW.</span>
                                </div>
                                @endif

                                <!-- Items List -->
                                @php
                                    $visibleOrderItems = $order->items->take(2);
                                    $extraItemsCount = max(0, $order->items->count() - 2);
                                @endphp
                                <div class="bg-white rounded-2xl border border-stone-200/70 px-4 py-2 divide-y divide-stone-100">
                                    @foreach($visibleOrderItems as $item)
                                    <div class="flex items-center justify-between gap-3 py-2.5">
                                        <div class="flex items-center gap-3 min-w-0">
                                            <div class="w-11 h-11 rounded-xl bg-stone-100 flex items-center justify-center text-stone-400 shrink-0 overflow-hidden">
                                                @if($item->product && $item->product->image_url)
                                                <img src="{{ $item->product->image_url }}" alt="{{ $item->product->name }}" class="w-full h-full object-cover">
                                                @else
                                                <i data-lucide="package" class="w-5 h-5 text-stone-300"></i>
                                                @endif
                                            </div>
                                            <div class="min-w-0">
                                                <h4 class="font-bold text-xs sm:text-sm text-[#131b2e] truncate">{{ $item->product->name ?? 'Produk MEOW' }}</h4>
                                                <p class="text-xs text-stone-500 font-medium">
                                                    x{{ $item->quantity }}
                                                </p>
                                            </div>
                                        </div>
                                        <span class="font-extrabold text-xs sm:text-sm text-[#131b2e] shrink-0 whitespace-nowrap">
                                            Rp {{ number_format($item->subtotal, 0, ',', '.') }}
                                        </span>
                                    </div>
                                    @endforeach

                                    @if($extraItemsCount > 0)
                                    <div class="py-2.5">
                                        <a href="{{ route('account.orders.show', $order->order_code) }}"
                                           class="inline-flex items-center gap-1.5 text-xs font-semibold text-[#f97316] hover:underline">
                                            <span>+{{ $extraItemsCount }} produk lainnya</span>
                                            <i data-lucide="arrow-right" class="w-3.5 h-3.5"></i>
                                        </a>
                                    </div>
                                    @endif
                                </div>

                                <!-- Detail Total & Actions -->
                                <div class="flex flex-col sm:flex-row sm:items-center justify-between pt-3 border-t border-stone-200/70 gap-4">
                                    <div>
                                        <span class="text-xs text-stone-500 block">Total Pembayaran:</span>
                                        <span class="text-lg font-black text-[#f97316]">
                                            Rp {{ number_format($orderFinalAmount, 0, ',', '.') }}
                                        </span>
                                        <span class="text-xs text-slate-600 font-medium block mt-0.5">
                                            {{ $order->cost_breakdown_note }}
                                        </span>
                                        <span class="text-[11px] text-stone-400 block mt-0.5">
                                            {{ $order->payment_method_label }}
                                        </span>
                                    </div>

                                    <div class="grid grid-cols-2 sm:flex sm:items-center gap-2 sm:flex-wrap">
                                        @if($order->payment_method !== 'cod' && $order->payment_status !== 'paid' && $order->status !== 'cancelled')
                                        <a href="{{ route('orders.payment', $order->id) }}" 
                                           class="col-span-2 sm:col-span-1 inline-flex items-center justify-center gap-2 px-4 py-2.5 rounded-xl bg-[#f97316] hover:bg-[#ea580c] text-white font-bold text-xs shadow-md shadow-[#f97316]/20 transition-all">
                                            <i data-lucide="upload" class="w-4 h-4"></i>
                                            <span>{{ $order->payment_status === 'pending_verification' ? 'Cek Bukti Pembayaran' : 'Bayar / Unggah Bukti' }}</span>
                                        </a>
                                        @endif

                                        @if($order->status === 'shipping' && (int) $order->user_id === (int) $user->id)
                                        <form action="{{ route('account.orders.confirm-received', $order->order_code) }}"
                                              method="POST"
                                              class="col-span-2 sm:col-span-1"
                                              onsubmit="return confirm('Konfirmasi bahwa pesanan #{{ $order->order_code }} sudah Anda terima dengan baik? Status pesanan akan diubah menjadi Selesai.');">
                                            @csrf
                                            @method('PATCH')
                                            <button type="submit"
                                                    class="w-full sm:w-auto inline-flex items-center justify-center gap-2 px-4 py-2.5 rounded-xl bg-emerald-600 hover:bg-emerald-700 text-white font-bold text-xs shadow-sm transition-all cursor-pointer">
                                                <i data-lucide="package-check" class="w-4 h-4"></i>
                                                <span>Pesanan Diterima</span>
                                            </button>
                                        </form>
                                        @endif

                                        @if($order->status === 'completed')
                                        @php
                                            $firstOrderProduct = $order->items->first()?->product;
                                            $buyAgainUrl = ($order->items->count() === 1 && $firstOrderProduct && $firstOrderProduct->is_active)
                                                ? route('catalog.show', $firstOrderProduct->slug)
                                                : route('catalog');
                                        @endphp
                                        <a href="{{ $buyAgainUrl }}"
                                           class="inline-flex items-center justify-center gap-2 px-4 py-2.5 rounded-xl bg-[#f97316] hover:bg-[#ea580c] text-white font-bold text-xs shadow-sm transition-all">
                                            <i data-lucide="rotate-ccw" class="w-4 h-4"></i>
                                            <span>Beli Lagi</span>
                                        </a>
                                        @endif

                                        <a href="{{ route('account.orders.show', $order->order_code) }}" 
                                           class="inline-flex items-center justify-center gap-2 px-4 py-2.5 rounded-xl bg-orange-50 hover:bg-orange-100 text-[#f97316] font-bold text-xs transition-colors">
                                            <i data-lucide="file-text" class="w-4 h-4"></i>
                                            <span>Lihat Invoice</span>
                                        </a>
                                        @php
                                            $orderCsText = rawurlencode('Halo Admin MEOW Petshop & Care, saya ingin menanyakan pesanan produk saya dengan kode ' . $order->order_code . '.');
                                        @endphp
                                        <a href="https://wa.me/{{ config('store.whatsapp_number') }}?text={{ $orderCsText }}"
                                           target="_blank"
                                           rel="noopener noreferrer"
                                           class="inline-flex items-center justify-center gap-2 px-4 py-2.5 rounded-xl bg-emerald-50 hover:bg-emerald-100 text-emerald-700 font-bold text-xs transition-colors">
                                            <i data-lucide="message-circle" class="w-4 h-4"></i>
                                            <span>Hubungi CS</span>
                                        </a>
                                    </div>
                                </div>
                            </div>
                        </div>
                        @endforeach
                        <div id="orders-filter-empty" class="hidden bg-white rounded-3xl p-8 text-center border border-stone-200/80 shadow-xs space-y-3">
                            <p class="text-sm font-bold text-stone-700">Tidak ada pesanan produk pada status ini.</p>
                            <button type="button" onclick="filterOrders('all')" class="px-4 py-2 rounded-full bg-orange-500 hover:bg-orange-600 text-white text-xs font-semibold cursor-pointer">
                                Tampilkan Semua Pesanan
                            </button>
                        </div>
                    </div>
                    @endif

                </div>

                @elseif($tab === 'bookings')
                <!-- TAB 3: PESANAN LAYANAN SAYA -->
                <div class="space-y-6">
                    
                    <div class="bg-white rounded-3xl p-6 border border-stone-200/90 shadow-xs flex flex-col sm:flex-row sm:items-center justify-between gap-4">
                        <div>
                            <h2 class="text-xl font-black text-[#131b2e] tracking-tight">Pesanan Layanan Saya</h2>
                            <p class="text-xs sm:text-sm text-stone-500 mt-0.5">
                                Jadwal reservasi dokter hewan, perawatan salon grooming, serta penitipan pet hotel anabul Anda.
                            </p>
                        </div>
                        <a href="{{ route('booking') }}" 
                           class="inline-flex items-center gap-2 px-4 py-2 rounded-xl bg-orange-50 hover:bg-orange-100 text-[#f97316] font-bold text-xs transition-colors self-start sm:self-auto shrink-0">
                            <i data-lucide="plus" class="w-4 h-4"></i>
                            <span>Reservasi Jadwal Baru</span>
                        </a>
                    </div>

                    @php
                        $bookingFilter = $bookingStatus ?? 'all';
                        $bookingFilterTabs = [
                            ['value' => 'all', 'label' => 'Semua'],
                            ['value' => 'pending', 'label' => 'Menunggu'],
                            ['value' => 'confirmed', 'label' => 'Dikonfirmasi'],
                            ['value' => 'in_progress', 'label' => 'Berlangsung'],
                            ['value' => 'completed', 'label' => 'Selesai'],
                            ['value' => 'cancelled', 'label' => 'Dibatalkan'],
                        ];
                        $isOngoingTab = in_array($bookingFilter, ['in_progress', 'picked_up', 'delivering'], true);
                    @endphp
                    <!-- Status Filter Tabs (Pesanan Layanan Saya) -->
                    <div class="flex items-center gap-2 overflow-x-auto pb-2 scrollbar-none text-xs" role="navigation" aria-label="Filter Status Layanan">
                        @foreach($bookingFilterTabs as $tabItem)
                            @php
                                $isTabActive = $tabItem['value'] === 'in_progress'
                                    ? $isOngoingTab
                                    : $bookingFilter === $tabItem['value'];
                                $tabUrl = $tabItem['value'] === 'all'
                                    ? route('account.orders', ['tab' => 'bookings'])
                                    : route('account.orders', ['tab' => 'bookings', 'status' => $tabItem['value']]);
                            @endphp
                            <a href="{{ $tabUrl }}"
                               data-booking-filter="{{ $tabItem['value'] }}"
                               class="booking-filter-chip whitespace-nowrap shrink-0 px-4 py-2 rounded-full border {{ $isTabActive ? 'active bg-orange-500 text-white border-orange-500 font-semibold shadow-sm' : 'font-medium bg-white text-slate-600 border-slate-200 hover:border-orange-300 hover:text-orange-600 transition' }}">
                                {{ $tabItem['label'] }}
                            </a>
                        @endforeach
                    </div>

                    @if($bookings->isEmpty())
                    <!-- Empty State Bookings -->
                    <div class="bg-white rounded-3xl p-10 sm:p-14 text-center border border-stone-200/80 shadow-sm space-y-4">
                        <div class="w-16 h-16 rounded-full bg-orange-100 text-[#f97316] flex items-center justify-center mx-auto">
                            <i data-lucide="calendar" class="w-8 h-8"></i>
                        </div>
                        @if($bookingFilter !== 'all')
                            <h3 class="text-lg font-bold text-[#131b2e]">Tidak Ada Reservasi pada Status Ini</h3>
                            <p class="text-stone-500 text-sm max-w-md mx-auto">
                                Tidak ditemukan jadwal layanan dengan filter status yang Anda pilih.
                            </p>
                            <div class="pt-2">
                                <a href="{{ route('account.orders', ['tab' => 'bookings']) }}" class="inline-flex items-center gap-2 px-6 py-3 rounded-full bg-[#f97316] hover:bg-orange-600 text-white font-bold text-sm shadow-md transition-colors">
                                    <span>Tampilkan Semua Reservasi</span>
                                </a>
                            </div>
                        @else
                            <h3 class="text-lg font-bold text-[#131b2e]">Belum Ada Jadwal Reservasi</h3>
                            <p class="text-stone-500 text-sm max-w-md mx-auto">
                                Anabul Anda butuh salon grooming wangi, konsultasi dokter hewan, atau penitipan hotel ber-AC? Yuk reservasi jadwal sekarang!
                            </p>
                            <div class="pt-2">
                                <a href="{{ route('booking') }}" class="inline-flex items-center gap-2 px-6 py-3 rounded-full bg-[#f97316] hover:bg-orange-600 text-white font-bold text-sm shadow-md transition-colors">
                                    <i data-lucide="scissors" class="w-4 h-4"></i>
                                    <span>Reservasi Layanan Sekarang</span>
                                </a>
                            </div>
                        @endif
                    </div>
                    @else
                    <!-- Bookings List -->
                    <div class="space-y-4">
                        @foreach($bookings as $booking)
                        @php
                            $statusMeta = [
                                'pending' => ['bg' => 'bg-amber-50', 'text' => 'text-amber-700', 'border' => 'border-amber-200', 'label' => \App\Models\Booking::STATUS_LABELS['pending'], 'step' => 1],
                                'confirmed' => ['bg' => 'bg-sky-50', 'text' => 'text-sky-700', 'border' => 'border-sky-200', 'label' => \App\Models\Booking::STATUS_LABELS['confirmed'], 'step' => 2],
                                'picked_up' => ['bg' => 'bg-indigo-50', 'text' => 'text-indigo-700', 'border' => 'border-indigo-200', 'label' => \App\Models\Booking::STATUS_LABELS['picked_up'], 'step' => 3],
                                'in_progress' => ['bg' => 'bg-purple-50', 'text' => 'text-purple-700', 'border' => 'border-purple-200', 'label' => \App\Models\Booking::STATUS_LABELS['in_progress'], 'step' => 4],
                                'delivering' => ['bg' => 'bg-blue-50', 'text' => 'text-blue-700', 'border' => 'border-blue-200', 'label' => \App\Models\Booking::STATUS_LABELS['delivering'], 'step' => 5],
                                'completed' => ['bg' => 'bg-emerald-50', 'text' => 'text-emerald-700', 'border' => 'border-emerald-200', 'label' => \App\Models\Booking::STATUS_LABELS['completed'], 'step' => 6],
                                'cancelled' => ['bg' => 'bg-rose-50', 'text' => 'text-rose-700', 'border' => 'border-rose-200', 'label' => \App\Models\Booking::STATUS_LABELS['cancelled'], 'step' => 0],
                            ];
                            $meta = $statusMeta[$booking->status] ?? $statusMeta['pending'];

                            $bookingPaymentStatus = $booking->payment_status ?? 'unpaid';
                            $isBookingPaid = $bookingPaymentStatus === 'paid' || ($booking->status === 'completed' && $bookingPaymentStatus !== 'rejected');
                            if ($isBookingPaid) {
                                $bookingPayBadge = ['class' => 'bg-emerald-50 text-emerald-700 border border-emerald-200', 'label' => '✓ Lunas'];
                            } elseif ($bookingPaymentStatus === 'pending_verification') {
                                $bookingPayBadge = ['class' => 'bg-sky-50 text-sky-700 border border-sky-200', 'label' => 'Menunggu Verifikasi'];
                            } elseif ($bookingPaymentStatus === 'rejected') {
                                $bookingPayBadge = ['class' => 'bg-rose-50 text-rose-700 border border-rose-200', 'label' => 'Bukti Ditolak'];
                            } else {
                                $bookingPayBadge = ['class' => 'bg-amber-50 text-amber-700 border border-amber-200', 'label' => 'Belum Lunas'];
                            }
                            $bookingFinalCost = (int) ($booking->final_amount ?: $booking->total_price);
                            $bookingNotesText = trim((string) ($booking->special_notes ?? ''));
                            $sessionLabelText = 'Sesi ' . ucfirst($booking->session_time) . ' (' . ($booking->session_time === 'pagi' ? '09:00 - 12:00' : ($booking->session_time === 'siang' ? '13:00 - 16:00' : '16:00 - 19:00')) . ')';
                            $bookingDateFormatted = \Carbon\Carbon::parse($booking->booking_date)->locale('id')->translatedFormat('l, d F Y');
                            $checkoutDateFormatted = $booking->check_out_date ? \Carbon\Carbon::parse($booking->check_out_date)->locale('id')->translatedFormat('l, d F Y') : null;
                            $serviceBaseCost = max(0, (int) $booking->total_price - (int) $booking->delivery_fee);
                            $paymentInstructionText = match ($booking->payment_method) {
                                'qris' => 'Pindai QRIS resmi ' . config('store.name') . ' dan unggah bukti pembayaran melalui halaman pembayaran.',
                                'transfer', 'bank_transfer' => 'Transfer sesuai nominal total beserta kode unik ke rekening resmi toko dan unggah bukti transfer.',
                                default => 'Pembayaran dilakukan langsung di meja kasir ' . config('store.name') . ' saat kedatangan atau selesai layanan.',
                            };
                            $bookingModalPayload = [
                                'booking_code' => $booking->booking_code,
                                'status_label' => $meta['label'],
                                'status_badge_class' => $meta['bg'] . ' ' . $meta['text'] . ' border ' . $meta['border'],
                                'booking_date' => $bookingDateFormatted,
                                'check_out_date' => $checkoutDateFormatted,
                                'duration_label' => ($booking->duration_nights ?? 0) > 0
                                    ? $booking->duration_nights . ' Malam'
                                    : (($booking->duration_days ?? 1) > 1 ? $booking->duration_days . ' Hari' : null),
                                'session_label' => $sessionLabelText,
                                'pet_name' => $booking->pet_name,
                                'pet_type' => ucfirst((string) $booking->pet_type),
                                'pet_weight' => $booking->formatted_pet_weight,
                                'package_name' => $booking->servicePackage ? $booking->servicePackage->name : 'Layanan MEOW',
                                'service_method' => $booking->service_method === 'pickup_delivery' ? 'Antar-Jemput Anabul' : 'Datang Langsung ke Toko',
                                'is_pickup' => $booking->service_method === 'pickup_delivery',
                                'pickup_address' => $booking->pickup_address ?: config('store.address'),
                                'pickup_maps_link' => $booking->pickup_maps_link,
                                'special_notes' => $bookingNotesText !== '' ? $bookingNotesText : 'Tidak ada catatan khusus untuk dokter/groomer.',
                                'service_fee_formatted' => 'Rp ' . number_format($serviceBaseCost, 0, ',', '.'),
                                'delivery_fee_formatted' => $booking->delivery_fee > 0 ? 'Rp ' . number_format($booking->delivery_fee, 0, ',', '.') : 'Gratis',
                                'unique_code_formatted' => $booking->unique_code > 0 ? '+' . $booking->unique_code : null,
                                'final_amount_formatted' => 'Rp ' . number_format($bookingFinalCost, 0, ',', '.'),
                                'payment_method_label' => $booking->payment_method_label,
                                'payment_status_label' => $booking->payment_status_label,
                                'payment_instruction' => $paymentInstructionText,
                                'payment_url' => ($booking->payment_method !== 'pay_on_site' && $booking->payment_status !== 'paid') ? route('bookings.payment', $booking->id) : null,
                                'payment_btn_label' => $booking->payment_status === 'pending_verification' ? 'Cek Bukti Pembayaran' : 'Bayar / Unggah Bukti',
                            ];
                        @endphp
                        <div class="booking-card bg-white rounded-2xl sm:rounded-3xl border border-stone-200/80 shadow-xs hover:border-orange-200 transition-all overflow-hidden">
                            <!-- Compact Clickable Row (Default Collapsed) -->
                            <button type="button"
                                    onclick="togglePortalCardDetail(this)"
                                    aria-expanded="false"
                                    class="w-full p-4 sm:p-5 text-left hover:bg-stone-50/70 focus:outline-none focus-visible:ring-2 focus-visible:ring-orange-400/50 focus-visible:ring-inset rounded-t-2xl sm:rounded-t-3xl transition-colors cursor-pointer space-y-3">
                                <!-- Row 1: Booking Code (Left) & Status Badge (Right) -->
                                <div class="flex items-start justify-between gap-2.5">
                                    <div class="min-w-0">
                                        <span class="font-extrabold text-[#131b2e] text-sm sm:text-base block truncate">{{ $booking->booking_code }}</span>
                                        <p class="text-[11px] sm:text-xs text-stone-500 mt-0.5 leading-snug">
                                            <i data-lucide="calendar" class="w-3 h-3 inline mr-1 text-[#f97316]"></i>{{ $bookingDateFormatted }}
                                            <span class="text-stone-300 mx-1">•</span>
                                            <span>Sesi {{ ucfirst($booking->session_time) }}</span>
                                        </p>
                                    </div>
                                    <span class="shrink-0 inline-flex items-center px-2.5 sm:px-3 py-1 rounded-full text-[11px] sm:text-xs font-bold whitespace-nowrap {{ $meta['bg'] }} {{ $meta['text'] }} border {{ $meta['border'] }}">
                                        {{ $meta['label'] }}
                                    </span>
                                </div>

                                <!-- Row 2: Anabul & Service (Left) & Total + Payment + Chevron (Right) -->
                                <div class="flex items-center justify-between gap-3 pt-2.5 border-t border-stone-100">
                                    <div class="min-w-0 flex-1">
                                        <p class="font-bold text-xs sm:text-sm text-[#131b2e] truncate">
                                            {{ $booking->pet_name }} — <span class="text-[#f97316]">{{ $booking->servicePackage ? $booking->servicePackage->name : 'Layanan MEOW' }}</span>
                                        </p>
                                        <p class="text-[11px] text-stone-500 mt-0.5">
                                            {{ $booking->service_method === 'pickup_delivery' ? 'Antar-Jemput' : 'Datang ke Toko' }}
                                        </p>
                                    </div>

                                    <div class="flex items-center gap-2 sm:gap-3 shrink-0">
                                        <div class="text-right">
                                            <span class="text-sm sm:text-base font-black text-[#131b2e] block leading-tight whitespace-nowrap">
                                                Rp {{ number_format($bookingFinalCost, 0, ',', '.') }}
                                            </span>
                                            @if(! $isBookingPaid)
                                            <span class="inline-flex items-center mt-0.5 px-2 py-0.5 rounded-full text-[10px] font-bold {{ $bookingPayBadge['class'] }}">
                                                {{ $bookingPayBadge['label'] }}
                                            </span>
                                            @endif
                                        </div>
                                        <span class="w-7 h-7 rounded-full bg-stone-100 text-stone-500 flex items-center justify-center shrink-0">
                                            <i data-lucide="chevron-down" class="detail-chevron w-4 h-4 transition-transform duration-200"></i>
                                        </span>
                                    </div>
                                </div>
                            </button>

                            <!-- Collapsible Full Detail Panel -->
                            <div class="portal-detail-panel hidden border-t border-stone-100 p-4 sm:p-6 bg-stone-50/40 space-y-5">
                                <!-- Visual Progress Tracker (Stepper) -->
                                @if($booking->status !== 'cancelled')
                                <div class="px-2 py-3.5 sm:p-4 rounded-2xl bg-white border border-stone-200/70">
                                    @php
                                        $bookingSteps = [
                                            ['step' => 1, 'label' => 'Menunggu', 'icon' => 'clock'],
                                            ['step' => 2, 'label' => 'Dikonfirmasi', 'icon' => 'check-circle'],
                                            ['step' => 3, 'label' => 'Dijemput / Masuk', 'icon' => 'truck'],
                                            ['step' => 4, 'label' => 'Dalam Perawatan', 'icon' => 'scissors'],
                                            ['step' => 6, 'label' => 'Selesai', 'icon' => 'award'],
                                        ];
                                    @endphp
                                    @include('pages.public.account._stepper', [
                                        'steps' => $bookingSteps,
                                        'currentStep' => $meta['step'],
                                        'gridColsClass' => 'sm:grid-cols-5',
                                    ])
                                </div>
                                @endif

                                <!-- Pet & Service Information Card -->
                                <div class="grid grid-cols-1 md:grid-cols-3 gap-4 p-4 rounded-2xl bg-white border border-stone-200/70 text-xs">
                                    <div>
                                        <span class="text-stone-400 font-bold uppercase tracking-wider text-[10px] block">Informasi Anabul</span>
                                        <h4 class="font-extrabold text-stone-900 text-sm mt-0.5">{{ $booking->pet_name }}</h4>
                                        <p class="text-stone-500 font-medium capitalize mt-0.5">
                                            {{ $booking->pet_type }} • {{ $booking->formatted_pet_weight }}
                                        </p>
                                    </div>

                                    <div>
                                        <span class="text-stone-400 font-bold uppercase tracking-wider text-[10px] block">Paket Layanan</span>
                                        <h4 class="font-bold text-[#f97316] text-sm mt-0.5">
                                            {{ $booking->servicePackage ? $booking->servicePackage->name : 'Layanan MEOW' }}
                                        </h4>
                                        <p class="text-stone-500 font-medium capitalize mt-0.5">
                                            Metode: {{ $booking->service_method === 'pickup_delivery' ? 'Antar-Jemput' : 'Datang ke Toko' }}
                                        </p>
                                        @if($booking->service_method === 'pickup_delivery' && $booking->pickup_maps_link)
                                            <a href="{{ $booking->pickup_maps_link }}"
                                               target="_blank"
                                               rel="noopener noreferrer"
                                               class="inline-flex items-center gap-1 text-[11px] font-bold text-[#f97316] hover:underline mt-1">
                                                <i data-lucide="map-pin" class="w-3 h-3"></i>
                                                <span>Titik Jemput Maps ↗</span>
                                            </a>
                                        @endif
                                    </div>

                                    <div>
                                        <span class="text-stone-400 font-bold uppercase tracking-wider text-[10px] block">Total Biaya Layanan</span>
                                        <h4 class="font-black text-[#131b2e] text-base mt-0.5">
                                            Rp {{ number_format($bookingFinalCost, 0, ',', '.') }}
                                        </h4>
                                        <div class="flex flex-wrap items-center gap-2 mt-0.5">
                                            <span class="text-stone-500 font-medium text-[11px]">
                                                {{ $booking->payment_method_label }}
                                            </span>
                                            <span class="inline-flex items-center px-2 py-0.5 rounded-full text-[10px] font-bold {{ $bookingPayBadge['class'] }}">
                                                {{ $bookingPayBadge['label'] }}
                                            </span>
                                        </div>
                                    </div>
                                </div>

                                @if($bookingNotesText !== '')
                                <div class="p-3 bg-amber-50/70 rounded-xl border border-amber-200/70 text-xs text-amber-900 flex items-start gap-2">
                                    <i data-lucide="info" class="w-4 h-4 text-amber-600 shrink-0 mt-0.5"></i>
                                    <div>
                                        <span class="font-bold">Catatan Anabul:</span>
                                        <p class="text-amber-800 mt-0.5">{{ $bookingNotesText }}</p>
                                    </div>
                                </div>
                                @endif

                                <!-- Action Footer -->
                                <div class="flex flex-col sm:flex-row sm:items-center justify-between pt-3 border-t border-stone-200/70 gap-3">
                                    <span class="text-xs text-stone-400">
                                        Didaftarkan pada: {{ $booking->created_at->timezone(config('app.timezone', 'Asia/Jakarta'))->translatedFormat('d M Y, H:i') }} WIB
                                    </span>

                                    <div class="grid grid-cols-2 sm:flex sm:items-center gap-2 sm:flex-wrap">
                                        @if($booking->payment_method !== 'pay_on_site' && $booking->payment_status !== 'paid')
                                        <a href="{{ route('bookings.payment', $booking->id) }}"
                                           class="col-span-2 sm:col-span-1 inline-flex items-center justify-center gap-2 px-4 py-2.5 rounded-xl bg-[#f97316] hover:bg-[#ea580c] text-white font-bold text-xs shadow-md shadow-[#f97316]/20 transition-all">
                                            <i data-lucide="upload" class="w-4 h-4"></i>
                                            <span>{{ $booking->payment_status === 'pending_verification' ? 'Cek Bukti Pembayaran' : 'Bayar / Unggah Bukti' }}</span>
                                        </a>
                                        @endif

                                        <button type="button"
                                                onclick="openBookingDetailModal(this)"
                                                data-booking-detail="{{ json_encode($bookingModalPayload) }}"
                                                class="inline-flex items-center justify-center gap-2 px-4 py-2.5 rounded-xl bg-orange-50 hover:bg-orange-100 text-[#f97316] font-bold text-xs transition-colors cursor-pointer">
                                            <i data-lucide="file-text" class="w-4 h-4"></i>
                                            <span>Lihat Detail</span>
                                        </button>

                                        @php
                                            $bookingCsText = rawurlencode('Halo Admin MEOW Petshop & Care, saya ingin menanyakan reservasi layanan saya dengan kode ' . $booking->booking_code . '.');
                                        @endphp
                                        <a href="https://wa.me/{{ config('store.whatsapp_number') }}?text={{ $bookingCsText }}" 
                                           target="_blank"
                                           rel="noopener noreferrer"
                                           class="inline-flex items-center justify-center gap-2 px-4 py-2.5 rounded-xl bg-emerald-50 hover:bg-emerald-100 text-emerald-700 font-bold text-xs transition-colors">
                                            <i data-lucide="message-circle" class="w-4 h-4"></i>
                                            <span>Hubungi CS</span>
                                        </a>
                                    </div>
                                </div>
                            </div>
                        </div>
                        @endforeach
                    </div>
                    @endif

                </div>
                @endif

            </main>

        </div>

    </div>
</div>

@if($tab === 'bookings')
<!-- Modal Detail Reservasi Layanan -->
<div id="booking-detail-modal" class="hidden fixed inset-0 z-50 overflow-y-auto" role="dialog" aria-modal="true" aria-labelledby="booking-modal-title">
    <div id="booking-detail-backdrop" data-modal-backdrop class="fixed inset-0 bg-stone-900/60 backdrop-blur-xs" onclick="closeBookingDetailModal()"></div>
    <div class="relative min-h-screen flex items-center justify-center p-4">
        <div data-modal-panel class="relative w-full max-w-2xl bg-white rounded-3xl shadow-2xl border border-stone-200/90 overflow-hidden z-10">
            <!-- Header -->
            <div class="bg-gradient-to-r from-orange-500 via-[#f97316] to-amber-500 text-white p-4 sm:p-6 flex flex-wrap items-start justify-between gap-3">
                <div class="min-w-0 flex-1">
                    <p class="text-[11px] font-bold uppercase tracking-wider text-white/80">Detail Bukti Reservasi Layanan</p>
                    <h3 id="booking-modal-title" class="text-lg sm:text-xl font-black tracking-tight mt-0.5 break-words">-</h3>
                </div>
                <div class="flex items-center gap-2 shrink-0">
                    <span id="booking-modal-status-badge" class="inline-flex items-center px-3 py-1 rounded-full text-xs font-bold bg-white text-stone-800 whitespace-nowrap">-</span>
                    <button type="button" onclick="closeBookingDetailModal()"
                            class="w-8 h-8 rounded-full bg-white/20 hover:bg-white/30 text-white flex items-center justify-center transition-colors cursor-pointer"
                            aria-label="Tutup detail reservasi">
                        <i data-lucide="x" class="w-4 h-4"></i>
                    </button>
                </div>
            </div>

            <!-- Body -->
            <div class="p-5 sm:p-6 space-y-5 max-h-[75vh] overflow-y-auto text-xs sm:text-sm">
                <!-- Jadwal & Sesi -->
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 p-4 rounded-2xl bg-stone-50 border border-stone-100">
                    <div>
                        <span class="text-[10px] font-bold uppercase tracking-wider text-stone-400 block">Jadwal &amp; Sesi</span>
                        <p id="modal-booking-date" class="font-bold text-[#131b2e] mt-1">-</p>
                        <p id="modal-booking-session" class="text-xs text-stone-600 mt-0.5">-</p>
                        <p id="modal-booking-duration" class="hidden text-xs font-semibold text-[#f97316] mt-0.5">-</p>
                    </div>
                    <div>
                        <span class="text-[10px] font-bold uppercase tracking-wider text-stone-400 block">Informasi Anabul</span>
                        <p id="modal-booking-pet" class="font-bold text-[#131b2e] mt-1">-</p>
                        <p id="modal-booking-pet-meta" class="text-xs text-stone-600 mt-0.5">-</p>
                    </div>
                </div>

                <!-- Paket & Lokasi Antar-Jemput -->
                <div class="p-4 rounded-2xl bg-stone-50 border border-stone-100 space-y-2.5">
                    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-2">
                        <div>
                            <span class="text-[10px] font-bold uppercase tracking-wider text-stone-400 block">Paket Layanan</span>
                            <p id="modal-booking-package" class="font-bold text-[#f97316] mt-0.5">-</p>
                        </div>
                        <span id="modal-booking-method" class="inline-flex items-center px-3 py-1 rounded-full text-xs font-semibold bg-white border border-stone-200 text-stone-700 self-start sm:self-auto">-</span>
                    </div>
                    <div class="pt-2 border-t border-stone-200/70 space-y-1.5">
                        <span class="text-[10px] font-bold uppercase tracking-wider text-stone-400 block">Alamat / Lokasi</span>
                        <p id="modal-booking-address" class="text-xs text-stone-700 leading-relaxed">-</p>
                        <a id="modal-booking-maps-link" href="#" target="_blank" rel="noopener noreferrer"
                           class="hidden items-center gap-1.5 text-xs font-bold text-[#f97316] hover:underline pt-0.5">
                            <i data-lucide="map-pin" class="w-3.5 h-3.5"></i>
                            <span>Buka Titik Penjemputan di Google Maps ↗</span>
                        </a>
                    </div>
                </div>

                <!-- Catatan untuk Dokter / Groomer -->
                <div class="p-4 rounded-2xl bg-amber-50/70 border border-amber-200/80 space-y-1">
                    <span class="text-[10px] font-bold uppercase tracking-wider text-amber-800 block">Catatan untuk Dokter / Groomer</span>
                    <p id="modal-booking-notes" class="text-xs text-amber-900 leading-relaxed">-</p>
                </div>

                <!-- Rincian Biaya & Instruksi Pembayaran -->
                <div class="p-4 rounded-2xl bg-stone-50 border border-stone-200/80 space-y-2 text-xs">
                    <div class="flex justify-between text-stone-600">
                        <span>Biaya Layanan</span>
                        <span id="modal-fee-service" class="font-semibold text-stone-800">-</span>
                    </div>
                    <div class="flex justify-between text-stone-600">
                        <span>Biaya Antar-Jemput</span>
                        <span id="modal-fee-delivery" class="font-semibold text-stone-800">-</span>
                    </div>
                    <div id="modal-fee-unique-row" class="hidden justify-between text-stone-600">
                        <span>Kode Unik Pembayaran</span>
                        <span id="modal-fee-unique" class="font-bold text-orange-600">-</span>
                    </div>
                    <div class="pt-2 border-t border-stone-200 flex justify-between items-center text-sm font-extrabold text-[#131b2e]">
                        <span>Total Biaya</span>
                        <span id="modal-fee-total" class="text-base font-black text-[#f97316]">-</span>
                    </div>
                    <div class="pt-2 border-t border-stone-200/80 space-y-1">
                        <div class="flex flex-wrap items-center justify-between gap-2">
                            <span id="modal-payment-method" class="font-bold text-stone-700">-</span>
                            <span id="modal-payment-status" class="px-2.5 py-0.5 rounded-full bg-white border border-stone-200 text-[11px] font-semibold text-stone-700">-</span>
                        </div>
                        <p id="modal-payment-instruction" class="text-stone-500 leading-relaxed pt-0.5">-</p>
                    </div>
                </div>
            </div>

            <!-- Modal Footer -->
            <div class="px-5 py-4 sm:px-6 bg-stone-50 border-t border-stone-100 flex flex-wrap items-center justify-end gap-2.5">
                <button type="button" onclick="closeBookingDetailModal()"
                        class="px-4 py-2 rounded-xl border border-stone-200 bg-white hover:bg-stone-100 text-stone-700 text-xs font-bold transition-colors cursor-pointer">
                    Tutup
                </button>
                <a id="modal-payment-action-btn" href="#"
                   class="hidden items-center gap-1.5 px-4 py-2 rounded-xl bg-[#f97316] hover:bg-[#ea580c] text-white text-xs font-bold shadow-sm transition-colors">
                    <i data-lucide="upload" class="w-3.5 h-3.5"></i>
                    <span id="modal-payment-action-label"></span>
                </a>
            </div>
        </div>
    </div>
</div>
@endif

<script>
function togglePortalCardDetail(triggerBtn) {
    if (!triggerBtn) return;
    const card = triggerBtn.closest('.order-card, .booking-card');
    if (!card) return;
    const panel = card.querySelector('.portal-detail-panel');
    const chevron = triggerBtn.querySelector('.detail-chevron');
    if (!panel) return;

    if (panel._collapseTimer) {
        clearTimeout(panel._collapseTimer);
        panel._collapseTimer = null;
    }

    const isOpen = triggerBtn.getAttribute('aria-expanded') === 'true';
    const reduceMotion = window.MeowUI && window.MeowUI.prefersReducedMotion();

    triggerBtn.setAttribute('aria-expanded', String(!isOpen));
    if (chevron) {
        chevron.classList.toggle('rotate-180', !isOpen);
    }

    if (reduceMotion) {
        panel.style.cssText = '';
        panel.classList.toggle('hidden', isOpen);
        return;
    }

    const easing = 'cubic-bezier(0.22, 1, 0.36, 1)';
    if (!isOpen) {
        panel.style.cssText = '';
        panel.classList.remove('hidden');
        const cs = window.getComputedStyle(panel);
        const targetHeight = panel.scrollHeight;
        const targetPt = cs.paddingTop;
        const targetPb = cs.paddingBottom;

        panel.style.overflow = 'hidden';
        panel.style.maxHeight = '0px';
        panel.style.opacity = '0';
        panel.style.paddingTop = '0px';
        panel.style.paddingBottom = '0px';
        void panel.offsetHeight;

        panel.style.transition = `max-height 240ms ${easing}, opacity 200ms ease, padding-top 240ms ${easing}, padding-bottom 240ms ${easing}`;
        panel.style.maxHeight = `${targetHeight}px`;
        panel.style.opacity = '1';
        panel.style.paddingTop = targetPt;
        panel.style.paddingBottom = targetPb;

        panel._collapseTimer = setTimeout(() => {
            panel.style.cssText = '';
            panel._collapseTimer = null;
        }, 260);
    } else {
        const cs = window.getComputedStyle(panel);
        panel.style.overflow = 'hidden';
        panel.style.maxHeight = `${panel.scrollHeight}px`;
        panel.style.opacity = '1';
        panel.style.paddingTop = cs.paddingTop;
        panel.style.paddingBottom = cs.paddingBottom;
        void panel.offsetHeight;

        panel.style.transition = `max-height 200ms ${easing}, opacity 160ms ease, padding-top 200ms ${easing}, padding-bottom 200ms ${easing}`;
        panel.style.maxHeight = '0px';
        panel.style.opacity = '0';
        panel.style.paddingTop = '0px';
        panel.style.paddingBottom = '0px';

        panel._collapseTimer = setTimeout(() => {
            panel.classList.add('hidden');
            panel.style.cssText = '';
            panel._collapseTimer = null;
        }, 210);
    }
}

function filterOrders(status) {
    const cards = document.querySelectorAll('.order-card');
    const chips = document.querySelectorAll('.order-filter-chip');
    const emptyEl = document.getElementById('orders-filter-empty');

    const activeTabClasses = ['active', 'bg-orange-500', 'text-white', 'border-orange-500', 'font-semibold', 'shadow-sm'];
    const inactiveTabClasses = ['bg-white', 'text-slate-600', 'border-slate-200', 'hover:border-orange-300', 'hover:text-orange-600', 'font-medium'];

    chips.forEach(chip => {
        if (chip.getAttribute('data-filter') === status) {
            chip.classList.remove(...inactiveTabClasses);
            chip.classList.add(...activeTabClasses);
        } else {
            chip.classList.remove(...activeTabClasses);
            chip.classList.add(...inactiveTabClasses);
        }
    });

    let visibleCount = 0;
    cards.forEach(card => {
        if (status === 'all' || card.getAttribute('data-status') === status) {
            card.style.display = 'block';
            visibleCount++;
        } else {
            card.style.display = 'none';
        }
    });

    if (emptyEl) {
        emptyEl.classList.toggle('hidden', visibleCount > 0 || cards.length === 0);
    }
}

function togglePasswordVisibility(inputId) {
    const input = document.getElementById(inputId);
    if (!input) return;
    input.type = input.type === 'password' ? 'text' : 'password';
}

@if($tab === 'bookings')
function openBookingDetailModal(triggerBtn) {
    if (!triggerBtn || !triggerBtn.dataset.bookingDetail) return;
    let data;
    try {
        data = JSON.parse(triggerBtn.dataset.bookingDetail);
    } catch (e) {
        return;
    }

    const modal = document.getElementById('booking-detail-modal');
    if (!modal) return;

    document.getElementById('booking-modal-title').textContent = `Kode Reservasi ${data.booking_code || '-'}`;
    const badgeEl = document.getElementById('booking-modal-status-badge');
    badgeEl.textContent = data.status_label || '-';
    badgeEl.className = `inline-flex items-center px-3 py-1 rounded-full text-xs font-bold ${data.status_badge_class || 'bg-white text-stone-800'}`;

    document.getElementById('modal-booking-date').textContent = data.check_out_date
        ? `${data.booking_date} — ${data.check_out_date}`
        : (data.booking_date || '-');
    document.getElementById('modal-booking-session').textContent = data.session_label || '-';

    const durationEl = document.getElementById('modal-booking-duration');
    if (data.duration_label) {
        durationEl.textContent = `Durasi Inap: ${data.duration_label}`;
        durationEl.classList.remove('hidden');
    } else {
        durationEl.classList.add('hidden');
    }

    document.getElementById('modal-booking-pet').textContent = data.pet_name || '-';
    document.getElementById('modal-booking-pet-meta').textContent = `${data.pet_type || '-'} • ${data.pet_weight || '-'}`;
    document.getElementById('modal-booking-package').textContent = data.package_name || '-';
    document.getElementById('modal-booking-method').textContent = data.service_method || '-';
    document.getElementById('modal-booking-address').textContent = data.pickup_address || '-';

    const mapsLinkEl = document.getElementById('modal-booking-maps-link');
    if (data.is_pickup && data.pickup_maps_link) {
        mapsLinkEl.href = data.pickup_maps_link;
        mapsLinkEl.classList.remove('hidden');
        mapsLinkEl.classList.add('inline-flex');
    } else {
        mapsLinkEl.classList.add('hidden');
        mapsLinkEl.classList.remove('inline-flex');
    }

    document.getElementById('modal-booking-notes').textContent = data.special_notes || '-';
    document.getElementById('modal-fee-service').textContent = data.service_fee_formatted || '-';
    document.getElementById('modal-fee-delivery').textContent = data.delivery_fee_formatted || '-';

    const uniqueRowEl = document.getElementById('modal-fee-unique-row');
    if (data.unique_code_formatted) {
        document.getElementById('modal-fee-unique').textContent = data.unique_code_formatted;
        uniqueRowEl.classList.remove('hidden');
        uniqueRowEl.classList.add('flex');
    } else {
        uniqueRowEl.classList.add('hidden');
        uniqueRowEl.classList.remove('flex');
    }

    document.getElementById('modal-fee-total').textContent = data.final_amount_formatted || '-';
    document.getElementById('modal-payment-method').textContent = data.payment_method_label || '-';
    document.getElementById('modal-payment-status').textContent = data.payment_status_label || '-';
    document.getElementById('modal-payment-instruction').textContent = data.payment_instruction || '-';

    const payBtnEl = document.getElementById('modal-payment-action-btn');
    if (data.payment_url) {
        payBtnEl.href = data.payment_url;
        document.getElementById('modal-payment-action-label').textContent = data.payment_btn_label || 'Bayar Sekarang';
        payBtnEl.classList.remove('hidden');
        payBtnEl.classList.add('inline-flex');
    } else {
        payBtnEl.classList.add('hidden');
        payBtnEl.classList.remove('inline-flex');
    }

    if (window.MeowUI) {
        window.MeowUI.openModal(modal);
    } else {
        modal.classList.remove('hidden');
        document.body.style.overflow = 'hidden';
    }
    if (window.createLucideIcons) window.createLucideIcons();
}

function closeBookingDetailModal() {
    const modal = document.getElementById('booking-detail-modal');
    if (window.MeowUI) {
        window.MeowUI.closeModal(modal);
        return;
    }
    if (modal) {
        modal.classList.add('hidden');
    }
    document.body.style.overflow = '';
}

document.addEventListener('keydown', function (e) {
    if (e.key === 'Escape') {
        closeBookingDetailModal();
    }
});
@endif

function previewAvatar(input) {
    if (input.files && input.files[0]) {
        const reader = new FileReader();
        reader.onload = function(e) {
            const img = document.getElementById('avatar-preview-img');
            const initial = document.getElementById('avatar-preview-initial');
            if (img) {
                img.src = e.target.result;
                img.classList.remove('hidden');
            }
            if (initial) {
                initial.classList.add('hidden');
            }
        };
        reader.readAsDataURL(input.files[0]);
    }
}
</script>
@endsection
