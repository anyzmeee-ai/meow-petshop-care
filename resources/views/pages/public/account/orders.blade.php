@extends('layouts.public')

@section('title', 'Portal Pelanggan - MEOW Pet Shop n Care')
@section('meta_description', 'Portal pelanggan resmi MEOW Pet Shop n Care Purwokerto. Kelola data profil akun, riwayat pesanan belanja produk, dan jadwal reservasi layanan dokter hewan, grooming, serta hotel anabul Anda.')

@section('content')
<div class="bg-[#faf8ff] min-h-screen py-10 sm:py-14">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 space-y-6">

        <!-- Breadcrumb -->
        <nav class="flex items-center gap-2 text-xs text-stone-500">
            <a href="{{ route('home') }}" class="hover:text-[#f97316] transition-colors flex items-center gap-1">
                <i data-lucide="home" class="w-3.5 h-3.5"></i>
                <span>Beranda</span>
            </a>
            <i data-lucide="chevron-right" class="w-3.5 h-3.5 text-stone-400"></i>
            <span class="text-stone-800 font-semibold">Portal Pelanggan</span>
            <i data-lucide="chevron-right" class="w-3.5 h-3.5 text-stone-400"></i>
            <span class="text-[#f97316] font-semibold">
                @if($tab === 'profile') Profil Akun Saya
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

        <!-- Main Layout: Left Sidebar + Right Content -->
        <div class="flex flex-col lg:flex-row gap-8 items-start">
            
            <!-- Left Sidebar Navigation (Akun Saya, Pesanan Produk Saya, Pesanan Layanan Saya) -->
            <aside class="w-full lg:w-72 xl:w-80 shrink-0 space-y-4">
                
                <!-- User Profile Mini-Card -->
                <div class="bg-white rounded-3xl p-5 border border-stone-200/90 shadow-xs flex items-center gap-3.5">
                    <div class="w-12 h-12 rounded-2xl bg-gradient-to-tr from-[#f97316] to-amber-400 text-white flex items-center justify-center font-black text-lg shadow-sm shrink-0 overflow-hidden">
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

                <!-- Navigation Menu (Sidebar Portal Pelanggan Sesuai Gambar) -->
                <div class="bg-white rounded-3xl p-4 sm:p-5 border border-stone-200/90 shadow-xs space-y-4 text-xs sm:text-sm">
                    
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
                                @if($orders->count() > 0)
                                <span class="px-2 py-0.5 rounded-full text-[10px] font-bold {{ $tab === 'orders' ? 'bg-[#f97316] text-white' : 'bg-stone-100 text-stone-600' }}">{{ $orders->count() }}</span>
                                @endif
                            </a>
                            <a href="{{ route('account.orders', ['tab' => 'bookings']) }}" 
                               class="flex items-center justify-between px-3 py-2 rounded-xl transition-all font-semibold {{ $tab === 'bookings' ? 'text-[#f97316] bg-orange-50 font-bold' : 'text-stone-600 hover:text-stone-900 hover:bg-stone-50' }}">
                                <span>Pesanan Layanan Saya</span>
                                @if($bookings->count() > 0)
                                <span class="px-2 py-0.5 rounded-full text-[10px] font-bold {{ $tab === 'bookings' ? 'bg-[#f97316] text-white' : 'bg-stone-100 text-stone-600' }}">{{ $bookings->count() }}</span>
                                @endif
                            </a>
                        </div>
                    </div>

                    <!-- Group 3: Bantuan & Logout -->
                    <div class="space-y-1 pt-2 border-t border-stone-100">
                        <a href="https://wa.me/628112688848?text=Halo%20Admin%20MEOW,%20saya%20butuh%20bantuan%20layanan%20pet%20shop" 
                           target="_blank"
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
                                <div class="space-y-1.5">
                                    <label for="username" class="block text-xs font-bold text-stone-700 uppercase tracking-wider">
                                        Username
                                    </label>
                                    <div class="relative">
                                        <span class="absolute left-3.5 top-2.5 text-stone-400 font-bold text-sm">@</span>
                                        <input type="text" id="username" name="username" 
                                               value="{{ old('username', $user->username) }}" 
                                               placeholder="username_anda"
                                               class="w-full pl-8 pr-4 py-2.5 rounded-2xl border border-stone-200 bg-stone-50 text-xs sm:text-sm font-semibold text-[#131b2e] focus:bg-white focus:outline-none focus:ring-2 focus:ring-[#f97316] transition-all">
                                    </div>
                                    <p class="text-[11px] text-stone-400">Username unik untuk identitas akun Anda di MEOW Pet Shop.</p>
                                </div>

                                <!-- Nama Lengkap -->
                                <div class="space-y-1.5">
                                    <label for="name" class="block text-xs font-bold text-stone-700 uppercase tracking-wider">
                                        Nama Lengkap <span class="text-rose-500">*</span>
                                    </label>
                                    <input type="text" id="name" name="name" required
                                           value="{{ old('name', $user->name) }}" 
                                           placeholder="Nama Lengkap Anda"
                                           class="w-full px-4 py-2.5 rounded-2xl border border-stone-200 bg-stone-50 text-xs sm:text-sm font-semibold text-[#131b2e] focus:bg-white focus:outline-none focus:ring-2 focus:ring-[#f97316] transition-all">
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
                                               class="w-full pl-10 pr-4 py-2.5 rounded-2xl border border-stone-200 bg-stone-50 text-xs sm:text-sm font-semibold text-[#131b2e] focus:bg-white focus:outline-none focus:ring-2 focus:ring-[#f97316] transition-all">
                                        <i data-lucide="mail" class="w-4 h-4 text-stone-400 absolute left-3.5 top-3"></i>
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
                                               class="w-full pl-10 pr-4 py-2.5 rounded-2xl border border-stone-200 bg-stone-50 text-xs sm:text-sm font-semibold text-[#131b2e] focus:bg-white focus:outline-none focus:ring-2 focus:ring-[#f97316] transition-all">
                                        <i data-lucide="phone" class="w-4 h-4 text-stone-400 absolute left-3.5 top-3"></i>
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
                    <div class="flex items-center gap-2 overflow-x-auto pb-2 scrollbar-none text-xs font-semibold">
                        <button type="button" onclick="filterOrders('all')" class="order-filter-chip active px-4 py-2 rounded-full border border-stone-300 bg-white text-stone-800 hover:border-[#f97316] transition-colors cursor-pointer" data-filter="all">Semua</button>
                        <button type="button" onclick="filterOrders('pending')" class="order-filter-chip px-4 py-2 rounded-full border border-stone-200 bg-white text-stone-600 hover:border-[#f97316] transition-colors cursor-pointer" data-filter="pending">Menunggu Konfirmasi</button>
                        <button type="button" onclick="filterOrders('processing')" class="order-filter-chip px-4 py-2 rounded-full border border-stone-200 bg-white text-stone-600 hover:border-[#f97316] transition-colors cursor-pointer" data-filter="processing">Sedang Diproses</button>
                        <button type="button" onclick="filterOrders('shipping')" class="order-filter-chip px-4 py-2 rounded-full border border-stone-200 bg-white text-stone-600 hover:border-[#f97316] transition-colors cursor-pointer" data-filter="shipping">Dalam Pengiriman</button>
                        <button type="button" onclick="filterOrders('completed')" class="order-filter-chip px-4 py-2 rounded-full border border-stone-200 bg-white text-stone-600 hover:border-[#f97316] transition-colors cursor-pointer" data-filter="completed">Selesai</button>
                        <button type="button" onclick="filterOrders('cancelled')" class="order-filter-chip px-4 py-2 rounded-full border border-stone-200 bg-white text-stone-600 hover:border-[#f97316] transition-colors cursor-pointer" data-filter="cancelled">Dibatalkan</button>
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
                        <div class="order-card bg-white rounded-3xl p-5 sm:p-7 border border-stone-200/80 shadow-xs hover:border-orange-200 transition-all space-y-5" data-status="{{ $order->status }}">
                            <!-- Card Top Info -->
                            <div class="flex flex-col sm:flex-row sm:items-center justify-between pb-4 border-b border-stone-100 gap-3">
                                <div class="flex items-center gap-3 flex-wrap">
                                    <span class="font-extrabold text-[#131b2e] text-base">{{ $order->order_code }}</span>
                                    <span class="text-stone-400 text-xs">•</span>
                                    <span class="text-stone-500 text-xs">{{ $order->created_at->format('d M Y, H:i') }}</span>
                                    <span class="text-stone-400 text-xs">•</span>
                                    <span class="text-stone-500 text-xs">
                                        {{ $order->delivery_method === 'delivery' ? 'Kurir Toko (Delivery)' : 'Ambil di Toko' }}
                                    </span>
                                </div>

                                <!-- Status Badges (Status Pesanan & Status Pembayaran) -->
                                <div class="flex items-center gap-2 flex-wrap">
                                    <!-- 1. Status Pesanan (Fulfillment Status) -->
                                    <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-xs font-bold {{ $statusInfo['bg'] }} {{ $statusInfo['text'] }} border {{ $statusInfo['border'] }}">
                                        <i data-lucide="{{ $statusInfo['icon'] }}" class="w-3.5 h-3.5"></i>
                                        <span>{{ $statusInfo['label'] }}</span>
                                    </span>

                                    <!-- 2. Status Pembayaran -->
                                    @if($order->payment_status === 'pending_verification')
                                    <span class="inline-flex items-center gap-1 px-2.5 py-1 rounded-full text-[11px] font-bold bg-amber-100 text-amber-900 border border-amber-300">
                                        <i data-lucide="clock-3" class="w-3 h-3"></i>
                                        <span>Verifikasi Pembayaran</span>
                                    </span>
                                    @elseif($order->payment_status === 'paid')
                                    <span class="inline-flex items-center gap-1 px-2.5 py-1 rounded-full text-[11px] font-bold bg-emerald-100 text-emerald-800 border border-emerald-300">
                                        <i data-lucide="check" class="w-3 h-3"></i>
                                        <span>Lunas</span>
                                    </span>
                                    @elseif($order->payment_status === 'rejected')
                                    <span class="inline-flex items-center gap-1 px-2.5 py-1 rounded-full text-[11px] font-bold bg-rose-100 text-rose-800 border border-rose-300">
                                        <i data-lucide="alert-circle" class="w-3 h-3"></i>
                                        <span>Bukti Ditolak</span>
                                    </span>
                                    @elseif($order->payment_method === 'cod')
                                    <span class="inline-flex items-center gap-1 px-2.5 py-1 rounded-full text-[11px] font-bold bg-stone-100 text-stone-700 border border-stone-200">
                                        <i data-lucide="hand-coins" class="w-3 h-3"></i>
                                        <span>Bayar di Tempat (COD)</span>
                                    </span>
                                    @else
                                    <span class="inline-flex items-center gap-1 px-2.5 py-1 rounded-full text-[11px] font-bold bg-orange-50 text-[#f97316] border border-orange-200">
                                        <i data-lucide="credit-card" class="w-3 h-3"></i>
                                        <span>Belum Dibayar</span>
                                    </span>
                                    @endif
                                </div>
                            </div>

                            <!-- Visual Progress Tracker (Stepper) untuk Pesanan Produk -->
                            @if($order->status !== 'cancelled')
                            <div class="py-2.5 px-1">
                                <div class="relative">
                                    <!-- Background Progress Line -->
                                    <div class="hidden sm:block absolute top-1/2 left-0 right-0 h-1 bg-stone-200 -translate-y-1/2 z-0"></div>

                                    <!-- Steps List -->
                                    <div class="grid grid-cols-2 sm:grid-cols-4 gap-3 relative z-10 text-center">
                                        @php
                                            $orderSteps = [
                                                1 => ['label' => 'Pesanan Dibuat', 'icon' => 'file-text'],
                                                2 => ['label' => 'Diproses Toko', 'icon' => 'package-check'],
                                                3 => ['label' => $order->delivery_method === 'delivery' ? 'Dalam Pengiriman' : 'Siap Diambil', 'icon' => $order->delivery_method === 'delivery' ? 'truck' : 'store'],
                                                4 => ['label' => 'Pesanan Selesai', 'icon' => 'check-circle-2'],
                                            ];
                                            $currentStep = $statusInfo['step'];
                                        @endphp
                                        @foreach($orderSteps as $stepNum => $stepData)
                                            @php
                                                $isPast = $currentStep >= $stepNum;
                                                $isCurrent = $currentStep === $stepNum;
                                            @endphp
                                            <div class="flex flex-col items-center">
                                                <div class="w-8 h-8 sm:w-9 sm:h-9 rounded-full flex items-center justify-center text-xs font-bold transition-all shadow-xs
                                                    {{ $isCurrent ? 'bg-[#f97316] text-white ring-4 ring-orange-100 scale-110' : ($isPast ? 'bg-emerald-500 text-white' : 'bg-white border-2 border-stone-300 text-stone-400') }}">
                                                    @if($isPast && !$isCurrent)
                                                        <i data-lucide="check" class="w-4 h-4"></i>
                                                    @else
                                                        <i data-lucide="{{ $stepData['icon'] }}" class="w-4 h-4"></i>
                                                    @endif
                                                </div>
                                                <span class="text-[11px] font-bold mt-1.5 {{ $isCurrent ? 'text-[#f97316]' : ($isPast ? 'text-stone-800' : 'text-stone-400') }}">
                                                    {{ $stepData['label'] }}
                                                </span>
                                            </div>
                                        @endforeach
                                    </div>
                                </div>
                            </div>
                            @else
                            <div class="p-3 bg-rose-50/60 rounded-xl border border-rose-200/70 text-xs text-rose-800 flex items-center gap-2">
                                <i data-lucide="alert-octagon" class="w-4 h-4 text-rose-600 shrink-0"></i>
                                <span>Pesanan ini telah dibatalkan. Jika Anda memiliki pertanyaan atau kendala, silakan hubungi CS MEOW.</span>
                            </div>
                            @endif

                            <!-- Items List -->
                            <div class="space-y-3">
                                @foreach($order->items as $item)
                                <div class="flex items-center justify-between gap-4 py-2 border-b border-stone-50 last:border-none">
                                    <div class="flex items-center gap-3.5 min-w-0">
                                        <div class="w-12 h-12 rounded-xl bg-stone-100 flex items-center justify-center text-stone-400 shrink-0 overflow-hidden">
                                            @if($item->product && $item->product->image_url)
                                            <img src="{{ $item->product->image_url }}" alt="{{ $item->product->name }}" class="w-full h-full object-cover">
                                            @else
                                            <i data-lucide="package" class="w-6 h-6 text-stone-300"></i>
                                            @endif
                                        </div>
                                        <div class="truncate">
                                            <h4 class="font-bold text-sm text-[#131b2e] truncate">{{ $item->product->name ?? 'Produk MEOW' }}</h4>
                                            <p class="text-xs text-stone-500 font-medium">
                                                x{{ $item->quantity }}
                                            </p>
                                        </div>
                                    </div>
                                    <span class="font-extrabold text-sm text-[#131b2e] shrink-0">
                                        Rp {{ number_format($item->subtotal, 0, ',', '.') }}
                                    </span>
                                </div>
                                @endforeach
                            </div>

                            <!-- Card Footer: Total & Actions -->
                            <div class="flex flex-col sm:flex-row sm:items-center justify-between pt-4 border-t border-stone-100 gap-4">
                                <div>
                                    <span class="text-xs text-stone-500 block">Total Pembayaran:</span>
                                    <span class="text-lg font-black text-[#f97316]">
                                        Rp {{ number_format($order->final_amount ?: $order->total_amount, 0, ',', '.') }}
                                    </span>
                                    <span class="text-[11px] text-stone-400 block">
                                        {{ $order->payment_method_label }}
                                    </span>
                                </div>

                                <div class="flex items-center gap-2.5 flex-wrap">
                                    @if($order->payment_method !== 'cod' && $order->payment_status !== 'paid')
                                    <a href="{{ route('orders.payment', $order->id) }}" 
                                       class="inline-flex items-center gap-2 px-4 py-2.5 rounded-xl bg-[#f97316] hover:bg-[#ea580c] text-white font-bold text-xs shadow-md shadow-[#f97316]/20 transition-all">
                                        <i data-lucide="upload" class="w-4 h-4"></i>
                                        <span>{{ $order->payment_status === 'pending_verification' ? 'Cek Bukti Pembayaran' : 'Bayar / Unggah Bukti' }}</span>
                                    </a>
                                    @endif

                                    <a href="{{ route('account.orders.show', $order->order_code) }}" 
                                       class="inline-flex items-center gap-2 px-4 py-2.5 rounded-xl bg-orange-50 hover:bg-orange-100 text-[#f97316] font-bold text-xs transition-colors">
                                        <i data-lucide="file-text" class="w-4 h-4"></i>
                                        <span>Lihat Invoice</span>
                                    </a>
                                    <a href="https://wa.me/628112688848?text=Halo%20Admin%20MEOW,%20saya%20ingin%20menanyakan%20status%20pesanan%20nomor%20{{ $order->order_code }}"
                                       target="_blank"
                                       class="inline-flex items-center gap-2 px-4 py-2.5 rounded-xl bg-emerald-50 hover:bg-emerald-100 text-emerald-700 font-bold text-xs transition-colors">
                                        <i data-lucide="message-circle" class="w-4 h-4"></i>
                                        <span>Tanya CS</span>
                                    </a>
                                </div>
                            </div>
                        </div>
                        @endforeach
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

                    @if($bookings->isEmpty())
                    <!-- Empty State Bookings -->
                    <div class="bg-white rounded-3xl p-10 sm:p-14 text-center border border-stone-200/80 shadow-sm space-y-4">
                        <div class="w-16 h-16 rounded-full bg-orange-100 text-[#f97316] flex items-center justify-center mx-auto">
                            <i data-lucide="calendar" class="w-8 h-8"></i>
                        </div>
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
                    </div>
                    @else
                    <!-- Bookings List -->
                    <div class="space-y-5">
                        @foreach($bookings as $booking)
                        <div class="bg-white rounded-3xl p-5 sm:p-7 border border-stone-200/80 shadow-xs hover:border-orange-200 transition-all space-y-6">
                            
                            <!-- Top Info: Booking Code & Session -->
                            <div class="flex flex-col sm:flex-row sm:items-center justify-between pb-4 border-b border-stone-100 gap-3">
                                <div class="flex items-center gap-3 flex-wrap">
                                    <span class="font-extrabold text-[#131b2e] text-base">{{ $booking->booking_code }}</span>
                                    <span class="text-stone-400 text-xs">•</span>
                                    <span class="text-stone-600 text-xs font-semibold">
                                        <i data-lucide="calendar" class="w-3.5 h-3.5 inline mr-1 text-[#f97316]"></i>
                                        {{ \Carbon\Carbon::parse($booking->booking_date)->translatedFormat('l, d F Y') }}
                                    </span>
                                    <span class="text-stone-400 text-xs">•</span>
                                    <span class="text-stone-500 text-xs">
                                        Sesi {{ ucfirst($booking->session_time) }}
                                        ({{ $booking->session_time === 'pagi' ? '09:00 - 12:00' : ($booking->session_time === 'siang' ? '13:00 - 16:00' : '16:00 - 19:00') }})
                                    </span>
                                </div>

                                <!-- Status Badge -->
                                <div>
                                    @php
                                        $statusMeta = [
                                            'pending' => ['bg' => 'bg-amber-50', 'text' => 'text-amber-700', 'border' => 'border-amber-200', 'label' => 'Menunggu Konfirmasi', 'step' => 1],
                                            'confirmed' => ['bg' => 'bg-sky-50', 'text' => 'text-sky-700', 'border' => 'border-sky-200', 'label' => 'Dikonfirmasi', 'step' => 2],
                                            'picked_up' => ['bg' => 'bg-indigo-50', 'text' => 'text-indigo-700', 'border' => 'border-indigo-200', 'label' => 'Anabul Dijemput', 'step' => 3],
                                            'in_progress' => ['bg' => 'bg-purple-50', 'text' => 'text-purple-700', 'border' => 'border-purple-200', 'label' => 'Sedang Dilayani', 'step' => 4],
                                            'delivering' => ['bg' => 'bg-blue-50', 'text' => 'text-blue-700', 'border' => 'border-blue-200', 'label' => 'Sedang Diantar Pulang', 'step' => 5],
                                            'completed' => ['bg' => 'bg-emerald-50', 'text' => 'text-emerald-700', 'border' => 'border-emerald-200', 'label' => 'Selesai', 'step' => 6],
                                            'cancelled' => ['bg' => 'bg-rose-50', 'text' => 'text-rose-700', 'border' => 'border-rose-200', 'label' => 'Dibatalkan', 'step' => 0],
                                        ];
                                        $meta = $statusMeta[$booking->status] ?? $statusMeta['pending'];
                                    @endphp
                                    <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-bold {{ $meta['bg'] }} {{ $meta['text'] }} border {{ $meta['border'] }}">
                                        {{ $meta['label'] }}
                                    </span>
                                </div>
                            </div>

                            <!-- Visual Progress Tracker (Stepper) -->
                            @if($booking->status !== 'cancelled')
                            <div class="py-2">
                                <div class="relative">
                                    <!-- Background Progress Line -->
                                    <div class="hidden sm:block absolute top-1/2 left-0 right-0 h-1 bg-stone-200 -translate-y-1/2 z-0"></div>
                                    
                                    <!-- Steps List -->
                                    <div class="grid grid-cols-2 sm:grid-cols-5 gap-3 relative z-10 text-center">
                                        @php
                                            $steps = [
                                                1 => ['label' => 'Pending', 'icon' => 'clock'],
                                                2 => ['label' => 'Dikonfirmasi', 'icon' => 'check-circle'],
                                                3 => ['label' => 'Dijemput / Masuk', 'icon' => 'truck'],
                                                4 => ['label' => 'Dalam Perawatan', 'icon' => 'scissors'],
                                                6 => ['label' => 'Selesai', 'icon' => 'award'],
                                            ];
                                            $currentStep = $meta['step'];
                                        @endphp
                                        @foreach($steps as $stepNum => $stepData)
                                            @php
                                                $isPast = $currentStep >= $stepNum;
                                                $isCurrent = $currentStep === $stepNum;
                                            @endphp
                                            <div class="flex flex-col items-center">
                                                <div class="w-9 h-9 rounded-full flex items-center justify-center text-xs font-bold transition-all shadow-xs
                                                    {{ $isCurrent ? 'bg-[#f97316] text-white ring-4 ring-orange-100 scale-110' : ($isPast ? 'bg-emerald-500 text-white' : 'bg-white border-2 border-stone-300 text-stone-400') }}">
                                                    @if($isPast && !$isCurrent)
                                                        <i data-lucide="check" class="w-4 h-4"></i>
                                                    @else
                                                        <i data-lucide="{{ $stepData['icon'] }}" class="w-4 h-4"></i>
                                                    @endif
                                                </div>
                                                <span class="text-[11px] font-bold mt-2 {{ $isCurrent ? 'text-[#f97316]' : ($isPast ? 'text-stone-800' : 'text-stone-400') }}">
                                                    {{ $stepData['label'] }}
                                                </span>
                                            </div>
                                        @endforeach
                                    </div>
                                </div>
                            </div>
                            @endif

                            <!-- Pet & Service Information Card -->
                            <div class="grid grid-cols-1 md:grid-cols-3 gap-4 p-4 rounded-2xl bg-stone-50 border border-stone-100 text-xs">
                                <div>
                                    <span class="text-stone-400 font-bold uppercase tracking-wider text-[10px] block">Anabul &amp; Pemilik</span>
                                    <h4 class="font-extrabold text-stone-900 text-sm mt-0.5">{{ $booking->pet_name }}</h4>
                                    <p class="text-stone-500 font-medium capitalize mt-0.5">
                                        {{ $booking->pet_type }} • {{ $booking->pet_weight ?? '3.5' }} kg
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
                                </div>

                                <div>
                                    <span class="text-stone-400 font-bold uppercase tracking-wider text-[10px] block">Total Biaya Layanan</span>
                                    <h4 class="font-black text-[#131b2e] text-base mt-0.5">
                                        Rp {{ number_format($booking->final_amount ?: $booking->total_price, 0, ',', '.') }}
                                    </h4>
                                    <p class="text-stone-500 font-medium text-[11px] mt-0.5">
                                        {{ $booking->payment_method_label }}
                                    </p>
                                </div>
                            </div>

                            @if($booking->notes)
                            <div class="p-3 bg-amber-50/60 rounded-xl border border-amber-200/70 text-xs text-amber-900 flex items-start gap-2">
                                <i data-lucide="info" class="w-4 h-4 text-amber-600 shrink-0 mt-0.5"></i>
                                <div>
                                    <span class="font-bold">Catatan Anabul:</span>
                                    <p class="text-amber-800 mt-0.5">{{ $booking->notes }}</p>
                                </div>
                            </div>
                            @endif

                            <!-- Action Footer -->
                            <div class="flex flex-col sm:flex-row sm:items-center justify-between pt-2 border-t border-stone-100 gap-3">
                                <div class="flex items-center gap-2 flex-wrap">
                                    <span class="text-xs text-stone-400">
                                        Didaftarkan pada: {{ $booking->created_at->format('d M Y, H:i') }}
                                    </span>

                                    <!-- Status Pembayaran Tag -->
                                    @if($booking->payment_status === 'pending_verification')
                                    <span class="inline-flex items-center px-2 py-0.5 rounded-full text-[10px] font-bold bg-amber-100 text-amber-900 border border-amber-300">
                                        Menunggu Verifikasi
                                    </span>
                                    @elseif($booking->payment_status === 'paid')
                                    <span class="inline-flex items-center gap-1 px-2 py-0.5 rounded-full text-[10px] font-bold bg-emerald-50 text-emerald-700 border border-emerald-200">
                                        <i data-lucide="check" class="w-3 h-3"></i> Lunas
                                    </span>
                                    @elseif($booking->payment_status === 'rejected')
                                    <span class="inline-flex items-center gap-1 px-2 py-0.5 rounded-full text-[10px] font-bold bg-rose-50 text-rose-700 border border-rose-200">
                                        <i data-lucide="x" class="w-3 h-3"></i> Bukti Ditolak
                                    </span>
                                    @endif
                                </div>

                                <div class="flex items-center gap-2 flex-wrap">
                                    @if($booking->payment_method !== 'pay_on_site' && $booking->payment_status !== 'paid')
                                    <a href="{{ route('bookings.payment', $booking->id) }}"
                                       class="inline-flex items-center gap-2 px-4 py-2 rounded-xl bg-[#f97316] hover:bg-[#ea580c] text-white font-bold text-xs shadow-md shadow-[#f97316]/20 transition-all">
                                        <i data-lucide="upload" class="w-4 h-4"></i>
                                        <span>{{ $booking->payment_status === 'pending_verification' ? 'Cek Bukti Pembayaran' : 'Bayar / Unggah Bukti' }}</span>
                                    </a>
                                    @endif

                                    @php
                                        $waText = "Halo Admin MEOW, saya ingin konfirmasi jadwal reservasi nomor {$booking->booking_code} untuk anabul {$booking->pet_name} pada tanggal " . \Carbon\Carbon::parse($booking->booking_date)->format('d/m/Y');
                                    @endphp
                                    <a href="https://wa.me/628112688848?text={{ urlencode($waText) }}" 
                                       target="_blank"
                                       class="inline-flex items-center gap-2 px-4 py-2 rounded-xl bg-emerald-50 hover:bg-emerald-100 text-emerald-700 font-bold text-xs transition-colors">
                                        <i data-lucide="message-circle" class="w-4 h-4"></i>
                                        <span>Chat Admin</span>
                                    </a>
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

<script>
function filterOrders(status) {
    const cards = document.querySelectorAll('.order-card');
    const chips = document.querySelectorAll('.order-filter-chip');

    chips.forEach(chip => {
        if (chip.getAttribute('data-filter') === status) {
            chip.classList.add('active', 'border-[#f97316]', 'text-[#f97316]', 'bg-orange-50');
            chip.classList.remove('border-stone-200', 'text-stone-600', 'bg-white');
        } else {
            chip.classList.remove('active', 'border-[#f97316]', 'text-[#f97316]', 'bg-orange-50');
            chip.classList.add('border-stone-200', 'text-stone-600', 'bg-white');
        }
    });

    cards.forEach(card => {
        if (status === 'all' || card.getAttribute('data-status') === status) {
            card.style.display = 'block';
        } else {
            card.style.display = 'none';
        }
    });
}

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
