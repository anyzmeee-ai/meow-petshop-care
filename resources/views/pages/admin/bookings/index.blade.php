@extends('layouts.admin')

@section('title', 'Transaksi Layanan & Reservasi')
@section('page_title', 'Operasional Toko: Transaksi Layanan')
@section('page_subtitle', 'Pantau jadwal reservasi grooming, konsultasi dokter hewan, dan penitipan hotel anabul.')

@section('content')
<div class="space-y-6">

    <!-- Flash Status Notification -->
    @if(session('status'))
    <div class="p-4 rounded-2xl bg-emerald-50 border border-emerald-200 text-emerald-800 flex items-center justify-between shadow-xs">
        <div class="flex items-center gap-3">
            <div class="w-8 h-8 rounded-xl bg-emerald-100 flex items-center justify-center text-emerald-600 shrink-0">
                <i data-lucide="check-circle-2" class="w-5 h-5"></i>
            </div>
            <p class="text-xs sm:text-sm font-semibold">{{ session('status') }}</p>
        </div>
        <button type="button" onclick="this.parentElement.remove()" class="text-stone-400 hover:text-stone-600 p-1">
            <i data-lucide="x" class="w-4 h-4"></i>
        </button>
    </div>
    @endif

    <!-- 4 Quick Stat Cards -->
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
        <div class="bg-white rounded-3xl p-5 border border-stone-200/90 shadow-xs flex items-center justify-between group hover:shadow-md transition-all">
            <div>
                <span class="text-[11px] font-bold text-stone-500 uppercase tracking-wider block">Total Booking</span>
                <span class="text-2xl font-black text-[#131b2e] mt-1 block">{{ $totalBookingsCount }}</span>
                <span class="text-[11px] text-stone-500 font-medium">Semua reservasi masuk</span>
            </div>
            <div class="w-10 h-10 rounded-2xl bg-stone-100 text-stone-600 flex items-center justify-center border border-stone-200/60 group-hover:bg-orange-50 group-hover:text-[#f97316] group-hover:border-orange-200 transition-colors">
                <i data-lucide="calendar" class="w-5 h-5"></i>
            </div>
        </div>

        <div class="bg-white rounded-3xl p-5 border border-stone-200/90 shadow-xs flex items-center justify-between group hover:shadow-md transition-all">
            <div>
                <span class="text-[11px] font-bold text-stone-500 uppercase tracking-wider block">Menunggu Konfirmasi</span>
                <span class="text-2xl font-black text-[#131b2e] mt-1 block">{{ $pendingCount }}</span>
                <span class="text-[11px] text-stone-500 font-medium">Perlu cek ketersediaan slot</span>
            </div>
            <div class="w-10 h-10 rounded-2xl bg-stone-100 text-stone-600 flex items-center justify-center border border-stone-200/60 group-hover:bg-orange-50 group-hover:text-[#f97316] group-hover:border-orange-200 transition-colors">
                <i data-lucide="clock" class="w-5 h-5"></i>
            </div>
        </div>

        <div class="bg-white rounded-3xl p-5 border border-stone-200/90 shadow-xs flex items-center justify-between group hover:shadow-md transition-all">
            <div>
                <span class="text-[11px] font-bold text-stone-500 uppercase tracking-wider block">Dikonfirmasi</span>
                <span class="text-2xl font-black text-[#131b2e] mt-1 block">{{ $confirmedCount }}</span>
                <span class="text-[11px] text-stone-500 font-medium">Siap dilayani / dijemput</span>
            </div>
            <div class="w-10 h-10 rounded-2xl bg-stone-100 text-stone-600 flex items-center justify-center border border-stone-200/60 group-hover:bg-orange-50 group-hover:text-[#f97316] group-hover:border-orange-200 transition-colors">
                <i data-lucide="check-circle" class="w-5 h-5"></i>
            </div>
        </div>

        <div class="bg-white rounded-3xl p-5 border border-stone-200/90 shadow-xs flex items-center justify-between group hover:shadow-md transition-all">
            <div>
                <span class="text-[11px] font-bold text-stone-500 uppercase tracking-wider block">Selesai Dilayani</span>
                <span class="text-2xl font-black text-[#131b2e] mt-1 block">{{ $completedCount }}</span>
                <span class="text-[11px] text-stone-500 font-medium">Anabul sudah selesai</span>
            </div>
            <div class="w-10 h-10 rounded-2xl bg-stone-100 text-stone-600 flex items-center justify-center border border-stone-200/60 group-hover:bg-orange-50 group-hover:text-[#f97316] group-hover:border-orange-200 transition-colors">
                <i data-lucide="sparkles" class="w-5 h-5"></i>
            </div>
        </div>
    </div>

    <!-- Main Table Container -->
    <div class="bg-white rounded-3xl border border-stone-200/90 shadow-xs overflow-hidden">
        
        <!-- Filter and Search Header -->
        <div class="p-5 sm:p-6 border-b border-stone-100 flex flex-col lg:flex-row lg:items-center justify-between gap-4">
            
            <form method="GET" action="{{ route('admin.bookings.index') }}" class="flex flex-wrap items-center gap-2.5 flex-1">
                <!-- Search -->
                <div class="relative w-full sm:w-64">
                    <input type="text" name="search" value="{{ request('search') }}" placeholder="Cari Kode, pemilik, anabul..."
                           class="w-full pl-9 pr-4 py-2 rounded-xl border border-stone-200 bg-stone-50 text-xs text-[#131b2e] focus:outline-none focus:ring-2 focus:ring-[#f97316] focus:bg-white transition-all">
                    <i data-lucide="search" class="w-4 h-4 text-stone-400 absolute left-3 top-2.5"></i>
                </div>

                <!-- Status Filter -->
                <select name="status" onchange="this.form.submit()"
                        class="px-3 py-2 rounded-xl border border-stone-200 bg-stone-50 text-xs text-stone-700 font-medium focus:outline-none focus:ring-2 focus:ring-[#f97316] focus:bg-white">
                    <option value="">Semua Status Reservasi</option>
                    <option value="pending" {{ request('status') === 'pending' ? 'selected' : '' }}>Menunggu Konfirmasi</option>
                    <option value="confirmed" {{ request('status') === 'confirmed' ? 'selected' : '' }}>Dikonfirmasi</option>
                    <option value="picked_up" {{ request('status') === 'picked_up' ? 'selected' : '' }}>Anabul Dijemput</option>
                    <option value="in_progress" {{ request('status') === 'in_progress' ? 'selected' : '' }}>Sedang Dilayani</option>
                    <option value="delivering" {{ request('status') === 'delivering' ? 'selected' : '' }}>Sedang Diantar Pulang</option>
                    <option value="completed" {{ request('status') === 'completed' ? 'selected' : '' }}>Selesai</option>
                    <option value="cancelled" {{ request('status') === 'cancelled' ? 'selected' : '' }}>Dibatalkan</option>
                </select>

                <!-- Service Type Filter -->
                <select name="service_type" onchange="this.form.submit()"
                        class="px-3 py-2 rounded-xl border border-stone-200 bg-stone-50 text-xs text-stone-700 font-medium focus:outline-none focus:ring-2 focus:ring-[#f97316] focus:bg-white">
                    <option value="">Semua Jenis Layanan</option>
                    <option value="grooming" {{ request('service_type') === 'grooming' ? 'selected' : '' }}>Grooming Salon</option>
                    <option value="vet" {{ request('service_type') === 'vet' ? 'selected' : '' }}>Dokter Hewan</option>
                    <option value="hotel" {{ request('service_type') === 'hotel' ? 'selected' : '' }}>Pet Hotel</option>
                </select>

                @if(request('search') || request('status') || request('service_type'))
                <a href="{{ route('admin.bookings.index') }}" class="px-3 py-2 text-xs font-semibold text-rose-500 hover:text-rose-700 flex items-center gap-1">
                    <i data-lucide="rotate-ccw" class="w-3.5 h-3.5"></i> Reset
                </a>
                @endif
            </form>

            <div class="text-xs text-stone-400 font-medium self-end lg:self-center">
                Total <strong class="text-stone-700">{{ $bookings->total() }}</strong> reservasi
            </div>
        </div>

        <!-- Bookings Table -->
        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse">
                <thead>
                    <tr class="bg-stone-50/70 border-b border-stone-200 text-[11px] font-bold text-stone-400 uppercase tracking-wider">
                        <th class="py-3.5 px-6">ID & Tanggal Jadwal</th>
                        <th class="py-3.5 px-4">Pemilik & Anabul</th>
                        <th class="py-3.5 px-4">Paket Layanan</th>
                        <th class="py-3.5 px-4">Layanan Antar-Jemput</th>
                        <th class="py-3.5 px-4">Total Biaya & Metode</th>
                        <th class="py-3.5 px-4">Status & Pembayaran</th>
                        <th class="py-3.5 px-6 text-right">Detail & Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-stone-100 text-xs text-stone-600">
                    @forelse($bookings as $booking)
                    <tr class="hover:bg-stone-50/50 transition-colors">
                        
                        <!-- Booking Code & Scheduled Date -->
                        <td class="py-4 px-6">
                            <span class="font-extrabold text-[#131b2e] block text-sm">#{{ $booking->booking_code }}</span>
                            <span class="text-[11px] text-stone-500 font-bold flex items-center gap-1 mt-0.5">
                                <i data-lucide="calendar" class="w-3 h-3 text-[#f97316]"></i>
                                {{ \Carbon\Carbon::parse($booking->booking_date)->translatedFormat('d M Y') }}
                                <span class="uppercase text-[10px] px-1.5 py-0.5 rounded-md bg-stone-100 text-stone-600 font-semibold">{{ $booking->session_time }}</span>
                            </span>
                        </td>

                        <!-- Customer & Pet -->
                        <td class="py-4 px-4">
                            <h4 class="font-bold text-[#131b2e]">{{ $booking->customer_name }}</h4>
                            <div class="flex items-center gap-1 text-[11px] text-stone-500 mt-0.5">
                                <span class="font-semibold text-stone-700">{{ $booking->pet_name }}</span>
                                <span>({{ ucfirst($booking->pet_type) }} ~ {{ $booking->pet_weight ?? '3.5' }} kg)</span>
                            </div>
                            @php
                                $cleanPhone = preg_replace('/[^0-9]/', '', $booking->customer_phone);
                                if (str_starts_with($cleanPhone, '0')) {
                                    $cleanPhone = '62' . substr($cleanPhone, 1);
                                }
                            @endphp
                            <a href="https://wa.me/{{ $cleanPhone }}?text=Halo%20kak%20{{ urlencode($booking->customer_name) }},%20konfirmasi%20reservasi%20%23{{ $booking->booking_code }}%20untuk%20{{ urlencode($booking->pet_name) }}."
                               target="_blank"
                               class="inline-flex items-center gap-1 text-[10px] text-emerald-600 font-bold hover:underline mt-1">
                                <i data-lucide="message-circle" class="w-3 h-3"></i> WA: {{ $booking->customer_phone }}
                            </a>
                        </td>

                        <!-- Service Package -->
                        <td class="py-4 px-4">
                            <span class="font-bold text-[#131b2e] block">
                                {{ $booking->servicePackage ? $booking->servicePackage->name : 'Layanan MEOW' }}
                            </span>
                            @if($booking->servicePackage)
                                <span class="text-[10px] text-stone-400 font-medium">
                                    {{ ucfirst($booking->servicePackage->service_type) }} 
                                    @if($booking->duration_days > 1)
                                        ({{ $booking->duration_days }} Hari)
                                    @endif
                                </span>
                            @endif
                        </td>

                        <!-- Delivery / Service Method -->
                        <td class="py-4 px-4">
                            @if($booking->service_method === 'pickup_delivery')
                                <span class="inline-flex items-center gap-1 px-2.5 py-1 rounded-full text-[10px] font-bold bg-blue-50 text-blue-700 border border-blue-200">
                                    <i data-lucide="truck" class="w-3 h-3"></i> Antar-Jemput
                                </span>
                            @else
                                <span class="inline-flex items-center gap-1 px-2.5 py-1 rounded-full text-[10px] font-bold bg-amber-50 text-amber-700 border border-amber-200">
                                    <i data-lucide="user" class="w-3 h-3"></i> Datang Sendiri
                                </span>
                            @endif
                        </td>

                        <!-- Total Price & Method -->
                        <td class="py-4 px-4 whitespace-nowrap">
                            <span class="font-black text-[#131b2e] block text-sm">
                                Rp {{ number_format($booking->final_amount ?: $booking->total_price, 0, ',', '.') }}
                            </span>
                            @if($booking->unique_code)
                                <span class="text-[10px] text-[#f97316] font-semibold block">
                                    Kode unik: +{{ $booking->unique_code }}
                                </span>
                            @endif
                            <span class="text-[10px] text-stone-500 font-medium block">
                                {{ $booking->payment_method_label }}
                            </span>
                        </td>

                        <!-- Status Badge (Reservasi & Pembayaran - Tanpa Titik) -->
                        <td class="py-4 px-4">
                            <div class="space-y-1">
                                <!-- Status Reservasi -->
                                @if($booking->status === 'completed')
                                    <span class="inline-flex items-center px-2.5 py-1 rounded-full text-[10px] font-bold bg-emerald-50 text-emerald-700 border border-emerald-200">
                                        Selesai
                                    </span>
                                @elseif($booking->status === 'confirmed')
                                    <span class="inline-flex items-center px-2.5 py-1 rounded-full text-[10px] font-bold bg-blue-50 text-blue-700 border border-blue-200">
                                        Dikonfirmasi
                                    </span>
                                @elseif(in_array($booking->status, ['picked_up', 'in_progress', 'delivering']))
                                    <span class="inline-flex items-center px-2.5 py-1 rounded-full text-[10px] font-bold bg-purple-50 text-purple-700 border border-purple-200">
                                        Sedang Proses
                                    </span>
                                @elseif($booking->status === 'pending')
                                    <span class="inline-flex items-center px-2.5 py-1 rounded-full text-[10px] font-bold bg-amber-50 text-amber-700 border border-amber-200">
                                        Menunggu Konfirmasi
                                    </span>
                                @else
                                    <span class="inline-flex items-center px-2.5 py-1 rounded-full text-[10px] font-bold bg-rose-50 text-rose-700 border border-rose-200">
                                        Dibatalkan
                                    </span>
                                @endif

                                <!-- Status Pembayaran -->
                                <div class="flex items-center gap-1.5 flex-wrap">
                                    @if($booking->payment_status === 'pending_verification')
                                        <span class="inline-flex items-center px-2 py-0.5 rounded-full text-[10px] font-extrabold bg-amber-100 text-amber-900 border border-amber-300">
                                            Verifikasi Bukti
                                        </span>
                                    @elseif($booking->payment_status === 'paid')
                                        <span class="inline-flex items-center gap-1 px-2 py-0.5 rounded-full text-[10px] font-bold bg-emerald-100 text-emerald-800 border border-emerald-300">
                                            <i data-lucide="check" class="w-2.5 h-2.5"></i> Lunas
                                        </span>
                                    @elseif($booking->payment_status === 'rejected')
                                        <span class="inline-flex items-center gap-1 px-2 py-0.5 rounded-full text-[10px] font-bold bg-rose-100 text-rose-800 border border-rose-300">
                                            <i data-lucide="x" class="w-2.5 h-2.5"></i> Ditolak
                                        </span>
                                    @elseif($booking->payment_method === 'pay_on_site')
                                        <span class="inline-flex items-center px-2 py-0.5 rounded-full text-[10px] font-bold bg-stone-100 text-stone-700 border border-stone-200">
                                            Bayar di Kasir
                                        </span>
                                    @endif

                                    @if($booking->payment_proof)
                                        <span class="inline-flex items-center gap-1 px-1.5 py-0.5 rounded-md text-[10px] font-bold bg-blue-50 text-blue-700 border border-blue-200" title="Ada foto bukti transfer">
                                            <i data-lucide="image" class="w-3 h-3"></i> Bukti
                                        </span>
                                    @endif
                                </div>
                            </div>
                        </td>

                        <!-- Action Button -->
                        <td class="py-4 px-6 text-right">
                            <button type="button"
                                    onclick="openBookingDetailModal({{ json_encode($booking) }})"
                                    class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-xl bg-stone-100 hover:bg-orange-50 text-stone-700 hover:text-[#f97316] font-bold text-xs transition-colors">
                                <i data-lucide="eye" class="w-3.5 h-3.5"></i>
                                Kelola Status
                            </button>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="7" class="py-12 text-center text-stone-400">
                            <i data-lucide="inbox" class="w-12 h-12 mx-auto stroke-1 mb-2"></i>
                            <p class="font-medium">Tidak ada data reservasi booking yang ditemukan.</p>
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <!-- Pagination -->
        @if($bookings->hasPages())
        <div class="p-4 border-t border-stone-100">
            {{ $bookings->links() }}
        </div>
        @endif

    </div>

</div>

<!-- MODAL: Detail Booking & Update Status -->
<div id="bookingDetailModal" class="fixed inset-0 z-50 hidden bg-[#131b2e]/60 backdrop-blur-xs flex items-center justify-center p-4 overflow-y-auto">
    <div class="bg-white rounded-3xl w-full max-w-2xl shadow-2xl border border-stone-200 overflow-hidden my-8">
        
        <!-- Header -->
        <div class="p-6 border-b border-stone-100 flex items-center justify-between bg-stone-50/50">
            <div>
                <div class="flex items-center gap-2">
                    <span class="text-xs font-bold text-stone-400 uppercase tracking-wider">Detail Booking</span>
                    <span id="b_code_badge" class="px-2.5 py-0.5 rounded-full text-xs font-black bg-orange-100 text-[#f97316]">
                        #BK-XXXXXX
                    </span>
                </div>
                <h3 class="font-black text-lg text-[#131b2e] mt-1" id="b_customer_name">-</h3>
            </div>
            <button type="button" onclick="closeBookingDetailModal()" class="text-stone-400 hover:text-stone-600 p-1 cursor-pointer">
                <i data-lucide="x" class="w-5 h-5"></i>
            </button>
        </div>

        <div class="p-6 space-y-5 max-h-[80vh] overflow-y-auto">
            
            <!-- Anabul & Jadwal Grid -->
            <div class="grid grid-cols-2 gap-3 p-4 rounded-2xl bg-stone-50 border border-stone-100 text-xs">
                <div>
                    <span class="text-stone-400 font-bold uppercase tracking-wider text-[10px] block">Profil Anabul</span>
                    <span class="font-extrabold text-[#131b2e] text-sm block mt-0.5" id="b_pet_name">-</span>
                    <span class="text-stone-500 font-medium text-[11px]" id="b_pet_info">-</span>
                </div>
                <div>
                    <span class="text-stone-400 font-bold uppercase tracking-wider text-[10px] block">Jadwal Sesi</span>
                    <span class="font-extrabold text-[#131b2e] text-sm block mt-0.5" id="b_schedule">-</span>
                    <span class="text-[#f97316] font-bold text-[11px]" id="b_session_slot">-</span>
                </div>
            </div>

            <!-- Service Details -->
            <div class="p-4 rounded-2xl border border-stone-100 bg-white shadow-xs space-y-2 text-xs">
                <div class="flex justify-between items-center">
                    <span class="text-stone-500 font-medium">Paket Perawatan:</span>
                    <span class="font-extrabold text-[#131b2e]" id="b_package_name">-</span>
                </div>
                <div class="flex justify-between items-center">
                    <span class="text-stone-500 font-medium">Metode Layanan:</span>
                    <span class="font-bold text-stone-700" id="b_method">-</span>
                </div>
                <div id="b_address_wrapper" class="pt-1 text-[11px] text-stone-500 border-t border-stone-100">
                    <span class="font-bold block text-stone-700">Alamat Penjemputan:</span>
                    <span id="b_address" class="italic">-</span>
                </div>
                <div id="b_notes_wrapper" class="pt-1 text-[11px] text-stone-500">
                    <span class="font-bold block text-stone-700">Catatan Khusus:</span>
                    <span id="b_notes" class="italic">-</span>
                </div>
            </div>

            <!-- Payment Details Card -->
            <div id="b_payment_card" class="p-4 rounded-2xl border border-amber-200/70 bg-amber-50/30 space-y-3">
                <div class="flex items-center justify-between">
                    <span class="font-bold text-stone-700 uppercase tracking-wider text-[11px] flex items-center gap-1.5">
                        <i data-lucide="credit-card" class="w-4 h-4 text-orange-500"></i> Informasi Pembayaran
                    </span>
                    <span id="b_payment_status_badge" class="px-2.5 py-0.5 rounded-full text-[11px] font-bold">
                        -
                    </span>
                </div>

                <div class="grid grid-cols-2 sm:grid-cols-4 gap-3 pt-2 border-t border-amber-100 text-stone-700">
                    <div>
                        <span class="text-stone-400 block text-[10px] uppercase font-semibold">Metode Bayar</span>
                        <span class="font-bold text-[#131b2e] block text-xs mt-0.5" id="b_payment_method">-</span>
                    </div>
                    <div>
                        <span class="text-stone-400 block text-[10px] uppercase font-semibold">Tarif Layanan</span>
                        <span class="font-medium text-stone-700 block text-xs mt-0.5" id="b_subtotal">-</span>
                    </div>
                    <div>
                        <span class="text-stone-400 block text-[10px] uppercase font-semibold">Kode Unik</span>
                        <span class="font-mono font-bold text-orange-600 block text-xs mt-0.5" id="b_unique_code">-</span>
                    </div>
                    <div>
                        <span class="text-stone-400 block text-[10px] uppercase font-semibold">Total Tagihan</span>
                        <span class="font-black text-emerald-700 block text-xs mt-0.5" id="b_final_amount">-</span>
                    </div>
                </div>

                <!-- Proof of Payment Preview -->
                <div class="pt-3 border-t border-amber-100">
                    <span class="text-stone-600 font-bold block text-[11px] mb-2 flex items-center gap-1.5">
                        <i data-lucide="image" class="w-3.5 h-3.5 text-stone-500"></i> Struk / Bukti Transfer Pelanggan:
                    </span>
                    <div id="b_proof_available" class="hidden flex items-start gap-4">
                        <a id="b_proof_lightbox_link" href="#" target="_blank" class="block relative group overflow-hidden rounded-2xl border-2 border-amber-300 w-28 h-28 bg-stone-100 shrink-0 shadow-xs">
                            <img id="b_payment_proof_img" src="" alt="Bukti Transfer" class="w-full h-full object-cover group-hover:scale-105 transition-transform">
                            <div class="absolute inset-0 bg-black/40 opacity-0 group-hover:opacity-100 flex items-center justify-center text-white transition-opacity">
                                <i data-lucide="maximize-2" class="w-5 h-5"></i>
                            </div>
                        </a>
                        <div class="space-y-1.5 pt-1">
                            <p class="font-bold text-stone-800 text-xs">Foto bukti transfer berhasil diunggah.</p>
                            <p class="text-[11px] text-stone-500">Klik gambar di samping untuk melihat preview, atau klik tombol di bawah.</p>
                            <a id="b_proof_open_btn" href="#" target="_blank" 
                               class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-xl bg-white border border-stone-200 text-blue-700 hover:text-blue-800 font-bold text-xs shadow-2xs hover:bg-stone-50 transition-colors">
                                <i data-lucide="external-link" class="w-3.5 h-3.5"></i> Buka Gambar Ukuran Penuh
                            </a>
                        </div>
                    </div>
                    <div id="b_proof_unavailable" class="hidden text-xs text-stone-400 italic bg-amber-50/50 p-3 rounded-xl border border-dashed border-amber-200">
                        Belum ada bukti pembayaran yang diunggah oleh pelanggan untuk reservasi ini.
                    </div>
                </div>

                <!-- Rejection Notes (if any) -->
                <div id="b_rejection_notes_box" class="hidden p-3 rounded-xl bg-rose-50 border border-rose-200 text-rose-800 text-xs">
                    <span class="font-bold block text-[11px] flex items-center gap-1">
                        <i data-lucide="alert-circle" class="w-3.5 h-3.5 text-rose-600"></i> Alasan Penolakan Pembayaran Terakhir:
                    </span>
                    <p id="b_rejection_notes_text" class="mt-1 text-xs text-rose-700 font-medium"></p>
                </div>
            </div>

            <!-- Quick Action Verification Buttons -->
            <div id="b_payment_action_card" class="p-4 rounded-2xl bg-stone-50 border border-stone-200/80 space-y-3">
                <span class="font-bold text-stone-700 uppercase tracking-wider text-[11px] block">
                    Panel Verifikasi Pembayaran Admin
                </span>

                <div id="b_paid_notice" class="hidden p-3 rounded-xl bg-emerald-50 border border-emerald-200 text-emerald-800 text-xs font-semibold flex items-center gap-2">
                    <i data-lucide="check-circle-2" class="w-4 h-4 text-emerald-600 shrink-0"></i>
                    <span>Pembayaran reservasi ini sudah diverifikasi dan Lunas.</span>
                </div>

                <div id="b_cash_notice" class="hidden p-3 rounded-xl bg-stone-100 border border-stone-200 text-stone-700 text-xs font-medium flex items-center gap-2">
                    <i data-lucide="store" class="w-4 h-4 text-orange-500 shrink-0"></i>
                    <span>Pelanggan memilih <strong>Bayar di Kasir Toko</strong>. Tagihan akan otomatis lunas saat reservasi diselesaikan.</span>
                </div>

                <div id="b_action_buttons_container" class="flex flex-wrap items-center gap-2.5">
                    <!-- Approve Payment Form -->
                    <form id="verifyPaymentForm" method="POST">
                        @csrf
                        <button type="submit"
                                onclick="return confirm('Apakah Anda yakin ingin menyetujui pembayaran reservasi ini? Status pembayaran akan ditandai LUNAS dan status reservasi menjadi Dikonfirmasi.')"
                                class="inline-flex items-center gap-1.5 px-4 py-2.5 rounded-xl bg-emerald-600 hover:bg-emerald-700 text-white font-bold text-xs shadow-xs transition-colors cursor-pointer">
                            <i data-lucide="check-circle-2" class="w-4 h-4"></i>
                            <span>Setujui Pembayaran (Lunas)</span>
                        </button>
                    </form>

                    <!-- Toggle Reject Form Button -->
                    <button type="button"
                            onclick="toggleBookingRejectForm()"
                            class="inline-flex items-center gap-1.5 px-4 py-2.5 rounded-xl bg-rose-50 hover:bg-rose-100 text-rose-700 border border-rose-200 font-bold text-xs transition-colors cursor-pointer">
                            <i data-lucide="x-circle" class="w-4 h-4"></i>
                            <span>Tolak Pembayaran...</span>
                    </button>
                </div>

                <!-- Hidden Reject Payment Form -->
                <form id="rejectPaymentForm" method="POST" class="hidden pt-3 border-t border-stone-200 space-y-2.5">
                    @csrf
                    <label class="block text-xs font-bold text-rose-900">
                        Alasan Penolakan Pembayaran (akan dikirimkan ke riwayat pelanggan):
                    </label>
                    <textarea name="payment_notes" required rows="2" placeholder="Contoh: Nominal transfer tidak sesuai (+kode unik), struk buram, dsb..."
                              class="w-full p-2.5 rounded-xl border border-rose-200 text-xs text-stone-800 focus:outline-none focus:ring-2 focus:ring-rose-500"></textarea>
                    <div class="flex items-center gap-2">
                        <button type="submit"
                                onclick="return confirm('Yakin ingin menolak pembayaran ini?')"
                                class="px-4 py-2 rounded-xl bg-rose-600 hover:bg-rose-700 text-white font-bold text-xs transition-colors cursor-pointer">
                            Kirim Penolakan
                        </button>
                        <button type="button" onclick="toggleBookingRejectForm()" class="px-3 py-2 text-xs font-semibold text-stone-500 hover:text-stone-700 cursor-pointer">
                            Batal
                        </button>
                    </div>
                </form>
            </div>

            <!-- WhatsApp Direct Link -->
            <div>
                <a id="b_wa_btn" href="#" target="_blank"
                   class="w-full py-2.5 px-4 rounded-xl bg-emerald-50 hover:bg-emerald-100 text-emerald-700 text-xs font-bold flex items-center justify-center gap-2 transition-colors">
                    <i data-lucide="message-circle" class="w-4 h-4"></i>
                    Chat WhatsApp Pelanggan
                </a>
            </div>

            <!-- Status Form -->
            <form id="updateBookingStatusForm" method="POST" class="pt-4 border-t border-stone-100">
                @csrf
                @method('PATCH')
                
                <label class="block text-xs font-bold text-stone-700 uppercase tracking-wider mb-2">
                    Update Status Reservasi
                </label>
                <div class="flex flex-col sm:flex-row items-stretch sm:items-center gap-3">
                    <select name="status" id="b_select_status" required
                            class="flex-1 px-4 py-2.5 rounded-xl border border-stone-200 text-xs font-semibold text-[#131b2e] focus:ring-2 focus:ring-[#f97316] focus:outline-none">
                        <option value="pending">Menunggu Konfirmasi (Pending)</option>
                        <option value="confirmed">Dikonfirmasi (Confirmed)</option>
                        <option value="picked_up">Anabul Dijemput (Picked Up)</option>
                        <option value="in_progress">Sedang Dilayani / Grooming (In Progress)</option>
                        <option value="delivering">Sedang Diantar Pulang (Delivering)</option>
                        <option value="completed">Selesai (Completed - Otomatis Lunas)</option>
                        <option value="cancelled">Batalkan Reservasi (Cancelled)</option>
                    </select>

                    <button type="submit"
                            class="px-5 py-2.5 rounded-xl bg-[#f97316] hover:bg-[#ea580c] text-white text-xs font-bold shadow-md shadow-[#f97316]/20 transition-all flex items-center justify-center gap-2 shrink-0 cursor-pointer">
                        <i data-lucide="check" class="w-4 h-4"></i>
                        Simpan Status
                    </button>
                </div>
            </form>

        </div>
    </div>
</div>

<script>
    function formatRupiahBooking(num) {
        return 'Rp ' + (num || 0).toLocaleString('id-ID');
    }

    function toggleBookingRejectForm() {
        const form = document.getElementById('rejectPaymentForm');
        form.classList.toggle('hidden');
    }

    function openBookingDetailModal(b) {
        document.getElementById('updateBookingStatusForm').action = '/admin/bookings/' + b.id + '/status';
        document.getElementById('verifyPaymentForm').action = '/admin/bookings/' + b.id + '/verify-payment';
        document.getElementById('rejectPaymentForm').action = '/admin/bookings/' + b.id + '/reject-payment';
        document.getElementById('rejectPaymentForm').classList.add('hidden');

        document.getElementById('b_code_badge').innerText = '#' + b.booking_code;
        document.getElementById('b_customer_name').innerText = b.customer_name;
        document.getElementById('b_pet_name').innerText = b.pet_name;
        document.getElementById('b_pet_info').innerText = (b.pet_type ? b.pet_type.toUpperCase() : 'HEWAN') + ' • ' + (b.pet_weight || '3.5') + ' kg';
        document.getElementById('b_schedule').innerText = b.booking_date;
        document.getElementById('b_session_slot').innerText = 'Sesi: ' + (b.session_time || 'pagi').toUpperCase();

        let pkgName = b.service_package ? b.service_package.name : 'Paket Layanan';
        if (b.duration_days > 1) {
            pkgName += ' (' + b.duration_days + ' hari)';
        }
        document.getElementById('b_package_name').innerText = pkgName;

        let isPickup = b.service_method === 'pickup_delivery';
        document.getElementById('b_method').innerText = isPickup ? 'Layanan Antar-Jemput Anabul' : 'Pelanggan Datang Sendiri (Walk-in)';
        
        let addrWrapper = document.getElementById('b_address_wrapper');
        if (isPickup && b.pickup_address) {
            addrWrapper.classList.remove('hidden');
            document.getElementById('b_address').innerText = b.pickup_address;
        } else {
            addrWrapper.classList.add('hidden');
        }

        let notesWrapper = document.getElementById('b_notes_wrapper');
        if (b.special_notes) {
            notesWrapper.classList.remove('hidden');
            document.getElementById('b_notes').innerText = '"' + b.special_notes + '"';
        } else {
            notesWrapper.classList.add('hidden');
        }

        // Informasi Pembayaran
        document.getElementById('b_payment_method').innerText = b.payment_method_label || (b.payment_method === 'pay_on_site' ? 'Bayar di Kasir' : (b.payment_method || '-').toUpperCase());
        document.getElementById('b_subtotal').innerText = formatRupiahBooking(b.total_price);
        document.getElementById('b_unique_code').innerText = b.unique_code ? '+' + b.unique_code : '-';
        document.getElementById('b_final_amount').innerText = formatRupiahBooking(b.final_amount || b.total_price);

        // Badge Status Pembayaran (Tanpa Titik)
        const pBadge = document.getElementById('b_payment_status_badge');
        pBadge.className = 'px-2.5 py-0.5 rounded-full text-[11px] font-bold ';
        if (b.payment_status === 'paid') {
            pBadge.className += 'bg-emerald-100 text-emerald-800 border border-emerald-300';
            pBadge.innerText = 'Lunas';
        } else if (b.payment_status === 'pending_verification') {
            pBadge.className += 'bg-amber-100 text-amber-900 border border-amber-300';
            pBadge.innerText = 'Menunggu Verifikasi Admin';
        } else if (b.payment_status === 'rejected') {
            pBadge.className += 'bg-rose-100 text-rose-800 border border-rose-300';
            pBadge.innerText = 'Pembayaran Ditolak';
        } else {
            pBadge.className += 'bg-stone-100 text-stone-700 border border-stone-200';
            pBadge.innerText = b.payment_method === 'pay_on_site' ? 'Bayar di Kasir' : 'Belum Bayar';
        }

        // Preview Bukti Transfer
        if (b.payment_proof_url) {
            document.getElementById('b_proof_available').classList.remove('hidden');
            document.getElementById('b_proof_unavailable').classList.add('hidden');
            document.getElementById('b_payment_proof_img').src = b.payment_proof_url;
            document.getElementById('b_proof_lightbox_link').href = b.payment_proof_url;
            document.getElementById('b_proof_open_btn').href = b.payment_proof_url;
        } else {
            document.getElementById('b_proof_available').classList.add('hidden');
            document.getElementById('b_proof_unavailable').classList.remove('hidden');
        }

        // Catatan Penolakan
        if (b.payment_status === 'rejected' && b.payment_notes) {
            document.getElementById('b_rejection_notes_box').classList.remove('hidden');
            document.getElementById('b_rejection_notes_text').innerText = b.payment_notes;
        } else {
            document.getElementById('b_rejection_notes_box').classList.add('hidden');
        }

        // Panel Aksi Verifikasi Admin
        const paidNotice = document.getElementById('b_paid_notice');
        const cashNotice = document.getElementById('b_cash_notice');
        const actionBtns = document.getElementById('b_action_buttons_container');

        if (b.payment_status === 'paid') {
            paidNotice.classList.remove('hidden');
            cashNotice.classList.add('hidden');
            actionBtns.classList.add('hidden');
        } else if (b.payment_method === 'pay_on_site' && !b.payment_proof_url) {
            paidNotice.classList.add('hidden');
            cashNotice.classList.remove('hidden');
            actionBtns.classList.add('hidden');
        } else {
            paidNotice.classList.add('hidden');
            cashNotice.classList.add('hidden');
            actionBtns.classList.remove('hidden');
        }

        // WhatsApp direct link
        let cleanPhone = (b.customer_phone || '').replace(/[^0-9]/g, '');
        if (cleanPhone.startsWith('0')) {
            cleanPhone = '62' + cleanPhone.substring(1);
        }
        document.getElementById('b_wa_btn').href = 'https://wa.me/' + cleanPhone + '?text=Halo%20kak%20' + encodeURIComponent(b.customer_name) + ',%20terkait%20jadwal%20booking%20%23' + b.booking_code + '%20di%20MEOW%20Petshop.';

        // Set status dropdown
        document.getElementById('b_select_status').value = b.status;

        document.getElementById('bookingDetailModal').classList.remove('hidden');
        if (typeof lucide !== 'undefined') lucide.createIcons();
    }

    function closeBookingDetailModal() {
        document.getElementById('bookingDetailModal').classList.add('hidden');
    }
</script>
@endsection
