@extends('layouts.admin')

@section('title', 'Pelanggan & Anabul')
@section('page_title', 'Pelanggan & Anabul')
@section('page_subtitle', 'Direktori read-only pelanggan terdaftar, kontak WhatsApp, data anabul unik, dan ringkasan riwayat transaksi.')

@section('content')
<div class="space-y-6">

    <!-- 3 Quick Stat Cards -->
    <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
        <div class="bg-white rounded-3xl p-5 border border-stone-200/90 shadow-xs flex items-center justify-between group hover:shadow-md transition-all">
            <div>
                <span class="text-[11px] font-bold text-stone-500 uppercase tracking-wider block">Total Pelanggan</span>
                <span class="text-2xl font-black text-[#131b2e] mt-1 block whitespace-nowrap">{{ $totalCustomersCount }}</span>
                <span class="text-[11px] text-stone-500 font-medium">Akun pelanggan aktif</span>
            </div>
            <div class="w-10 h-10 rounded-2xl bg-stone-100 text-stone-600 flex items-center justify-center border border-stone-200/60 group-hover:bg-orange-50 group-hover:text-[#f97316] group-hover:border-orange-200 transition-colors shrink-0">
                <i data-lucide="users" class="w-5 h-5"></i>
            </div>
        </div>

        <div class="bg-white rounded-3xl p-5 border border-stone-200/90 shadow-xs flex items-center justify-between group hover:shadow-md transition-all">
            <div>
                <span class="text-[11px] font-bold text-stone-500 uppercase tracking-wider block">Pernah Belanja</span>
                <span class="text-2xl font-black text-[#131b2e] mt-1 block whitespace-nowrap">{{ $customersWithOrdersCount }}</span>
                <span class="text-[11px] text-stone-500 font-medium">{{ $totalCustomerOrdersCount }} pesanan produk</span>
            </div>
            <div class="w-10 h-10 rounded-2xl bg-stone-100 text-stone-600 flex items-center justify-center border border-stone-200/60 group-hover:bg-orange-50 group-hover:text-[#f97316] group-hover:border-orange-200 transition-colors shrink-0">
                <i data-lucide="shopping-bag" class="w-5 h-5"></i>
            </div>
        </div>

        <div class="bg-white rounded-3xl p-5 border border-stone-200/90 shadow-xs flex items-center justify-between group hover:shadow-md transition-all">
            <div>
                <span class="text-[11px] font-bold text-stone-500 uppercase tracking-wider block">Pernah Reservasi</span>
                <span class="text-2xl font-black text-[#131b2e] mt-1 block whitespace-nowrap">{{ $customersWithBookingsCount }}</span>
                <span class="text-[11px] text-stone-500 font-medium">{{ $totalCustomerBookingsCount }} reservasi layanan</span>
            </div>
            <div class="w-10 h-10 rounded-2xl bg-stone-100 text-stone-600 flex items-center justify-center border border-stone-200/60 group-hover:bg-orange-50 group-hover:text-[#f97316] group-hover:border-orange-200 transition-colors shrink-0">
                <i data-lucide="paw-print" class="w-5 h-5"></i>
            </div>
        </div>
    </div>

    <!-- Main Table Container -->
    <div class="bg-white rounded-3xl border border-stone-200/90 shadow-xs overflow-hidden">

        <!-- Search & Filter Header -->
        <div class="p-4 sm:p-5 border-b border-stone-100">
            <form method="GET" action="{{ route('admin.customers.index') }}" class="space-y-3">
                <div class="flex flex-col lg:flex-row lg:items-center gap-2.5">
                    <div class="relative w-full lg:flex-1 lg:min-w-[220px]">
                        <input type="text"
                               name="search"
                               value="{{ request('search') }}"
                               placeholder="Cari nama, email/username, no. WA, atau anabul..."
                               class="w-full pl-9 pr-4 py-2 rounded-xl border border-stone-200 bg-stone-50 text-xs text-[#131b2e] focus:outline-none focus:ring-2 focus:ring-[#f97316] focus:bg-white transition-all">
                        <i data-lucide="search" class="w-4 h-4 text-stone-400 absolute left-3 top-2.5"></i>
                    </div>

                    <div class="grid grid-cols-2 sm:flex sm:items-center gap-2 w-full lg:w-auto shrink-0">
                        <select name="activity" onchange="this.form.submit()" aria-label="Aktivitas transaksi"
                                class="w-full sm:w-auto min-w-0 px-2.5 py-2 rounded-xl border border-stone-200 bg-stone-50 text-xs text-stone-700 font-medium focus:outline-none focus:ring-2 focus:ring-[#f97316] focus:bg-white">
                            <option value="">Semua Aktivitas</option>
                            <option value="active" {{ request('activity') === 'active' ? 'selected' : '' }}>Pernah Transaksi</option>
                            <option value="orders" {{ request('activity') === 'orders' ? 'selected' : '' }}>Pernah Belanja</option>
                            <option value="bookings" {{ request('activity') === 'bookings' ? 'selected' : '' }}>Pernah Reservasi</option>
                            <option value="none" {{ request('activity') === 'none' ? 'selected' : '' }}>Belum Pernah</option>
                        </select>

                        <select name="sort" onchange="this.form.submit()" aria-label="Urutkan pelanggan"
                                class="w-full sm:w-auto min-w-0 px-2.5 py-2 rounded-xl border border-stone-200 bg-stone-50 text-xs text-stone-700 font-medium focus:outline-none focus:ring-2 focus:ring-[#f97316] focus:bg-white">
                            <option value="latest" {{ request('sort', 'latest') === 'latest' ? 'selected' : '' }}>Urutkan: Terbaru</option>
                            <option value="transactions_desc" {{ request('sort') === 'transactions_desc' ? 'selected' : '' }}>Transaksi Terbanyak</option>
                            <option value="spend_desc" {{ request('sort') === 'spend_desc' ? 'selected' : '' }}>Belanja Tertinggi</option>
                            <option value="name_asc" {{ request('sort') === 'name_asc' ? 'selected' : '' }}>Nama A–Z</option>
                        </select>
                    </div>

                    <div class="flex items-center gap-2 shrink-0">
                        <button type="submit"
                                class="px-4 py-2 rounded-xl bg-[#f97316] hover:bg-[#ea580c] text-white text-xs font-bold transition-colors cursor-pointer whitespace-nowrap">
                            Cari
                        </button>

                        @if(request('search') || request('activity') || (request('sort') && request('sort') !== 'latest'))
                            <a href="{{ route('admin.customers.index') }}"
                               class="px-2.5 py-2 text-xs font-semibold text-rose-500 hover:text-rose-700 inline-flex items-center gap-1 whitespace-nowrap">
                                <i data-lucide="rotate-ccw" class="w-3.5 h-3.5"></i>
                                <span>Reset</span>
                            </a>
                        @endif
                    </div>
                </div>

                <div class="text-xs text-stone-400 font-medium">
                    Menampilkan <strong class="text-stone-700">{{ $customers->count() }}</strong> dari <strong class="text-stone-700">{{ $customers->total() }}</strong> pelanggan
                </div>
            </form>
        </div>

        <!-- Customers Table -->
        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse">
                <thead>
                    <tr class="bg-stone-50/70 border-b border-stone-200 text-[11px] font-bold text-stone-400 uppercase tracking-wider">
                        <th class="py-3 px-3.5 whitespace-nowrap">Pelanggan</th>
                        <th class="py-3 px-2.5 whitespace-nowrap">Kontak WA</th>
                        <th class="py-3 px-2.5 min-w-[150px] whitespace-nowrap">Data Anabul</th>
                        <th class="py-3 px-2.5 whitespace-nowrap">Aktivitas</th>
                        <th class="py-3 px-3.5 whitespace-nowrap">Detail & Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-stone-100 text-xs text-stone-600">
                    @forelse($customers as $customer)
                    @php
                        $displayPhone = (string) ($customer->getAttribute('display_phone') ?? '');
                        $waNumber = (string) ($customer->getAttribute('wa_number') ?? '');
                        $uniquePets = $customer->getAttribute('unique_pets') ?? [];
                        $joinedAtLabel = (string) ($customer->getAttribute('joined_at_label') ?? '-');
                        $customerWaText = rawurlencode('Halo kak ' . $customer->name . ', kami dari MEOW Pet Shop n Care.');
                        $initials = strtoupper(substr(trim((string) $customer->name), 0, 2) ?: 'PL');
                    @endphp
                    <tr class="hover:bg-stone-50/50 transition-colors">

                        <!-- Pelanggan -->
                        <td class="py-3 px-3.5 align-middle">
                            <div class="flex items-center justify-start gap-2.5 min-w-[170px] max-w-[230px]">
                                @if($customer->avatar_url)
                                    <img src="{{ $customer->avatar_url }}"
                                         alt="{{ $customer->name }}"
                                         class="w-9 h-9 rounded-full object-cover border border-stone-200 shrink-0">
                                @else
                                    <div class="w-9 h-9 rounded-full bg-orange-50 text-[#f97316] border border-orange-200 flex items-center justify-center font-bold text-xs shrink-0">
                                        {{ $initials }}
                                    </div>
                                @endif
                                <div class="min-w-0">
                                    <div class="font-semibold text-slate-800 leading-snug">{{ $customer->name }}</div>
                                    <div class="text-[11px] text-stone-500 leading-snug truncate">
                                        {{ $customer->email }}@if($customer->username) • {{ '@' . $customer->username }}@endif
                                    </div>
                                    <div class="text-[10px] text-stone-400 flex items-center justify-start gap-1 mt-0.5 whitespace-nowrap">
                                        <i data-lucide="calendar" class="w-3 h-3 shrink-0"></i>
                                        <span>Gabung: {{ $joinedAtLabel }}</span>
                                    </div>
                                </div>
                            </div>
                        </td>

                        <!-- Kontak WA -->
                        <td class="py-3 px-2.5 align-middle whitespace-nowrap">
                            @if($waNumber !== '')
                                <a href="https://wa.me/{{ $waNumber }}?text={{ $customerWaText }}"
                                   target="_blank"
                                   rel="noopener noreferrer"
                                   class="inline-flex items-center gap-1.5 text-[11px] text-emerald-600 font-semibold hover:underline whitespace-nowrap">
                                    <svg class="w-3.5 h-3.5 fill-current text-emerald-600 shrink-0" viewBox="0 0 24 24" aria-hidden="true">
                                        <path d="M.057 24l1.687-6.163c-1.041-1.804-1.588-3.849-1.587-5.946.003-6.556 5.338-11.891 11.893-11.891 3.181.001 6.167 1.24 8.413 3.488 2.245 2.248 3.481 5.236 3.48 8.414-.003 6.557-5.338 11.892-11.893 11.892-1.99-.001-3.951-.5-5.688-1.448l-6.305 1.654zm6.597-3.807c1.676.995 3.276 1.591 5.392 1.592 5.448 0 9.886-4.434 9.889-9.885.002-5.462-4.415-9.89-9.881-9.892-5.452 0-9.887 4.434-9.889 9.884-.001 2.225.651 3.891 1.746 5.634l-.999 3.648 3.742-.981zm11.387-5.464c-.074-.124-.272-.198-.57-.347-.297-.149-1.758-.868-2.031-.967-.272-.099-.47-.149-.669.149-.198.297-.768.967-.941 1.165-.173.198-.347.223-.644.074-.297-.149-1.255-.462-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.297-.347.446-.521.151-.172.2-.296.3-.495.099-.198.05-.372-.025-.521-.075-.148-.669-1.611-.916-2.206-.242-.579-.487-.501-.669-.51l-.57-.01c-.198 0-.52.074-.792.372s-1.04 1.016-1.04 2.479 1.065 2.876 1.213 3.074c.149.198 2.095 3.2 5.076 4.487.709.306 1.263.489 1.694.626.712.226 1.36.194 1.872.118.571-.085 1.758-.719 2.006-1.413.248-.695.248-1.29.173-1.414z"/>
                                    </svg>
                                    <span>{{ $displayPhone }}</span>
                                </a>
                            @else
                                <span class="text-stone-400">-</span>
                            @endif
                        </td>

                        <!-- Data Anabul -->
                        <td class="py-3 px-2.5 align-middle min-w-[150px]">
                            @if(count($uniquePets) > 0)
                                <div class="flex flex-col items-start gap-1">
                                    @foreach($uniquePets as $pet)
                                        <span class="inline-flex items-center gap-1.5 text-[11px] text-stone-600 leading-snug">
                                            <span class="w-1.5 h-1.5 rounded-full bg-[#f97316] shrink-0"></span>
                                            <span><strong class="font-semibold text-stone-800">{{ $pet['name'] }}</strong>@if($pet['type'] !== '' || $pet['weight'] !== null) • {{ implode(', ', array_filter([$pet['type'], $pet['weight']])) }}@endif</span>
                                        </span>
                                    @endforeach
                                </div>
                            @else
                                <span class="text-stone-400">-</span>
                            @endif
                        </td>

                        <!-- Aktivitas -->
                        <td class="py-3 px-2.5 align-middle whitespace-nowrap">
                            <div class="flex flex-col gap-1 items-start w-40">
                                <span class="inline-flex items-center gap-1.5 w-full px-2.5 py-0.5 rounded-full text-[10px] font-bold bg-orange-50 text-[#ea580c] border border-orange-200 whitespace-nowrap tabular-nums">
                                    <i data-lucide="shopping-bag" class="w-3 h-3 shrink-0"></i>
                                    <span>{{ $customer->orders_count }} Pesanan Produk</span>
                                </span>
                                <span class="inline-flex items-center gap-1.5 w-full px-2.5 py-0.5 rounded-full text-[10px] font-bold bg-sky-50 text-sky-700 border border-sky-200 whitespace-nowrap tabular-nums">
                                    <i data-lucide="calendar-check" class="w-3 h-3 shrink-0"></i>
                                    <span>{{ $customer->bookings_count }} Reservasi Layanan</span>
                                </span>
                            </div>
                        </td>

                        <!-- Detail & Aksi (Read-Only Modal) -->
                        <td class="py-3 px-3.5 align-middle whitespace-nowrap">
                            <button type="button"
                                    onclick="openCustomerDetailModal({{ $customer->id }})"
                                    class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-xl bg-stone-100 hover:bg-orange-50 text-stone-700 hover:text-[#f97316] font-bold text-xs transition-colors whitespace-nowrap cursor-pointer">
                                <i data-lucide="eye" class="w-3.5 h-3.5 shrink-0"></i>
                                <span>Lihat Riwayat</span>
                            </button>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="5" class="py-12 text-center text-stone-400">
                            <i data-lucide="users" class="w-12 h-12 mx-auto stroke-1 mb-2"></i>
                            <p class="font-medium">Tidak ada data pelanggan yang sesuai dengan pencarian.</p>
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <!-- Pagination -->
        @if($customers->hasPages())
        <div class="p-4 border-t border-stone-100">
            {{ $customers->links() }}
        </div>
        @endif

    </div>

</div>

<!-- MODAL: Ringkasan Read-Only Pelanggan & Riwayat Transaksi -->
<div id="customerDetailModal"
     class="fixed inset-0 z-50 hidden bg-[#131b2e]/60 backdrop-blur-xs flex items-center justify-center p-4 overflow-y-auto"
     role="dialog"
     aria-modal="true"
     aria-labelledby="c_modal_name"
     onclick="if (event.target === this) closeCustomerDetailModal()">
    <div class="bg-white rounded-3xl w-full max-w-3xl shadow-2xl border border-stone-200 overflow-hidden my-8">

        <!-- Header -->
        <div class="p-6 border-b border-stone-100 flex items-center justify-between gap-4 bg-stone-50/50">
            <div class="min-w-0">
                <span class="text-[11px] font-bold text-stone-400 uppercase tracking-wider block">Ringkasan Pelanggan (Read-Only)</span>
                <h3 class="font-black text-lg text-[#131b2e] mt-0.5 truncate" id="c_modal_name">-</h3>
                <p class="text-xs text-stone-500 mt-0.5 truncate" id="c_modal_identity">-</p>
            </div>
            <button type="button"
                    onclick="closeCustomerDetailModal()"
                    class="text-stone-400 hover:text-stone-600 p-1.5 rounded-xl hover:bg-stone-100 transition-colors cursor-pointer shrink-0"
                    aria-label="Tutup modal">
                <i data-lucide="x" class="w-5 h-5"></i>
            </button>
        </div>

        <div class="p-6 space-y-5 max-h-[75vh] overflow-y-auto">

            <!-- Profile Summary Grid -->
            <div class="grid grid-cols-1 sm:grid-cols-3 gap-3 p-4 rounded-2xl bg-stone-50 border border-stone-100 text-xs">
                <div>
                    <span class="text-[10px] font-bold uppercase tracking-wider text-stone-400 block">Kontak WhatsApp</span>
                    <span class="font-bold text-[#131b2e] block mt-0.5" id="c_modal_phone">-</span>
                    <a id="c_modal_wa_link"
                       href="#"
                       target="_blank"
                       rel="noopener noreferrer"
                       class="hidden inline-flex items-center gap-1.5 text-[11px] text-emerald-600 font-semibold hover:underline mt-1">
                        <svg class="w-3.5 h-3.5 fill-current text-emerald-600 shrink-0" viewBox="0 0 24 24" aria-hidden="true">
                            <path d="M.057 24l1.687-6.163c-1.041-1.804-1.588-3.849-1.587-5.946.003-6.556 5.338-11.891 11.893-11.891 3.181.001 6.167 1.24 8.413 3.488 2.245 2.248 3.481 5.236 3.48 8.414-.003 6.557-5.338 11.892-11.893 11.892-1.99-.001-3.951-.5-5.688-1.448l-6.305 1.654zm6.597-3.807c1.676.995 3.276 1.591 5.392 1.592 5.448 0 9.886-4.434 9.889-9.885.002-5.462-4.415-9.89-9.881-9.892-5.452 0-9.887 4.434-9.889 9.884-.001 2.225.651 3.891 1.746 5.634l-.999 3.648 3.742-.981zm11.387-5.464c-.074-.124-.272-.198-.57-.347-.297-.149-1.758-.868-2.031-.967-.272-.099-.47-.149-.669.149-.198.297-.768.967-.941 1.165-.173.198-.347.223-.644.074-.297-.149-1.255-.462-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.297-.347.446-.521.151-.172.2-.296.3-.495.099-.198.05-.372-.025-.521-.075-.148-.669-1.611-.916-2.206-.242-.579-.487-.501-.669-.51l-.57-.01c-.198 0-.52.074-.792.372s-1.04 1.016-1.04 2.479 1.065 2.876 1.213 3.074c.149.198 2.095 3.2 5.076 4.487.709.306 1.263.489 1.694.626.712.226 1.36.194 1.872.118.571-.085 1.758-.719 2.006-1.413.248-.695.248-1.29.173-1.414z"/>
                        </svg>
                        <span>Chat WhatsApp</span>
                    </a>
                </div>
                <div>
                    <span class="text-[10px] font-bold uppercase tracking-wider text-stone-400 block">Tanggal Bergabung</span>
                    <span class="font-bold text-[#131b2e] block mt-0.5" id="c_modal_joined">-</span>
                </div>
                <div>
                    <span class="text-[10px] font-bold uppercase tracking-wider text-stone-400 block">Total Aktivitas</span>
                    <span class="font-bold text-[#131b2e] block mt-0.5" id="c_modal_activity">-</span>
                </div>
            </div>

            <!-- Unique Pets -->
            <div>
                <h4 class="text-xs font-bold text-stone-700 uppercase tracking-wider mb-2">Data Anabul Terdaftar (dari Riwayat Booking)</h4>
                <div id="c_modal_pets" class="flex flex-wrap gap-2 text-xs"></div>
            </div>

            <!-- Recent Product Orders -->
            <div>
                <div class="flex items-center justify-between gap-2 mb-2">
                    <h4 class="text-xs font-bold text-stone-700 uppercase tracking-wider">Riwayat Pesanan Produk Terbaru (Maks. 5)</h4>
                </div>
                <div id="c_modal_orders" class="space-y-2 text-xs"></div>
            </div>

            <!-- Recent Service Bookings -->
            <div>
                <div class="flex items-center justify-between gap-2 mb-2">
                    <h4 class="text-xs font-bold text-stone-700 uppercase tracking-wider">Riwayat Reservasi Layanan Terbaru (Maks. 5)</h4>
                </div>
                <div id="c_modal_bookings" class="space-y-2 text-xs"></div>
            </div>

            <!-- Footer Button -->
            <div class="pt-3 border-t border-stone-100 flex justify-end">
                <button type="button"
                        onclick="closeCustomerDetailModal()"
                        class="px-4 py-2 rounded-xl bg-stone-100 hover:bg-stone-200 text-stone-700 text-xs font-bold transition-colors cursor-pointer">
                    Tutup
                </button>
            </div>

        </div>
    </div>
</div>

<script>
    const customersDetailMap = @json($modalCustomersPayload);

    function createEl(tag, className, text) {
        const el = document.createElement(tag);
        if (className) el.className = className;
        if (text !== undefined && text !== null) el.textContent = text;
        return el;
    }

    function openCustomerDetailModal(customerId) {
        const c = customersDetailMap[customerId];
        if (!c) return;

        document.getElementById('c_modal_name').textContent = c.name || '-';
        const identity = c.username ? (c.email + ' • @' + c.username) : (c.email || '-');
        document.getElementById('c_modal_identity').textContent = identity;
        document.getElementById('c_modal_phone').textContent = c.phone || '-';
        document.getElementById('c_modal_joined').textContent = c.joined_at || '-';
        document.getElementById('c_modal_activity').textContent = c.orders_count + ' Pesanan • ' + c.bookings_count + ' Reservasi';

        const waLink = document.getElementById('c_modal_wa_link');
        if (c.wa_url) {
            waLink.href = c.wa_url;
            waLink.classList.remove('hidden');
        } else {
            waLink.classList.add('hidden');
        }

        // Pets
        const petsContainer = document.getElementById('c_modal_pets');
        petsContainer.innerHTML = '';
        if (Array.isArray(c.pets) && c.pets.length > 0) {
            c.pets.forEach(function (pet) {
                petsContainer.appendChild(
                    createEl(
                        'span',
                        'inline-flex items-center gap-1.5 px-3 py-1 rounded-full bg-orange-50 text-[#9d4300] border border-orange-200 font-semibold text-xs',
                        pet.summary
                    )
                );
            });
        } else {
            petsContainer.appendChild(createEl('span', 'text-stone-400 italic', 'Belum ada data anabul dari riwayat reservasi.'));
        }

        // Recent Orders
        const ordersContainer = document.getElementById('c_modal_orders');
        ordersContainer.innerHTML = '';
        if (Array.isArray(c.recent_orders) && c.recent_orders.length > 0) {
            c.recent_orders.forEach(function (order) {
                const row = createEl('div', 'p-3 rounded-2xl bg-stone-50 border border-stone-200/80 flex flex-col sm:flex-row sm:items-center justify-between gap-2');
                const left = createEl('div', 'min-w-0 space-y-0.5');
                const top = createEl('div', 'flex items-center gap-2 flex-wrap');
                top.appendChild(createEl('span', 'font-extrabold text-[#131b2e] whitespace-nowrap', order.code));
                top.appendChild(createEl('span', 'px-2 py-0.5 rounded-full text-[10px] font-bold border whitespace-nowrap ' + order.status_class, order.status_label));
                left.appendChild(top);
                left.appendChild(createEl('p', 'text-[11px] text-stone-500', order.date + ' • ' + order.payment_status_label));

                const right = createEl('div', 'flex items-center gap-3 shrink-0');
                right.appendChild(createEl('span', 'font-black text-[#131b2e] whitespace-nowrap', order.amount));
                const link = createEl('a', 'text-[11px] font-bold text-[#f97316] hover:underline whitespace-nowrap', 'Lihat ↗');
                link.href = order.url;
                right.appendChild(link);

                row.appendChild(left);
                row.appendChild(right);
                ordersContainer.appendChild(row);
            });
        } else {
            ordersContainer.appendChild(createEl('div', 'p-3 rounded-xl bg-stone-50 border border-dashed border-stone-200 text-stone-400 italic', 'Belum ada riwayat pesanan produk.'));
        }

        // Recent Bookings
        const bookingsContainer = document.getElementById('c_modal_bookings');
        bookingsContainer.innerHTML = '';
        if (Array.isArray(c.recent_bookings) && c.recent_bookings.length > 0) {
            c.recent_bookings.forEach(function (booking) {
                const row = createEl('div', 'p-3 rounded-2xl bg-stone-50 border border-stone-200/80 flex flex-col sm:flex-row sm:items-center justify-between gap-2');
                const left = createEl('div', 'min-w-0 space-y-0.5');
                const top = createEl('div', 'flex items-center gap-2 flex-wrap');
                top.appendChild(createEl('span', 'font-extrabold text-[#131b2e] whitespace-nowrap', booking.code));
                top.appendChild(createEl('span', 'px-2 py-0.5 rounded-full text-[10px] font-bold border whitespace-nowrap ' + booking.status_class, booking.status_label));
                left.appendChild(top);
                left.appendChild(createEl('p', 'text-[11px] text-stone-600 font-medium', booking.pet_name + ' • ' + booking.package_name));
                left.appendChild(createEl('p', 'text-[10px] text-stone-400', 'Jadwal: ' + booking.schedule));

                const right = createEl('div', 'flex items-center gap-3 shrink-0');
                right.appendChild(createEl('span', 'font-black text-[#131b2e] whitespace-nowrap', booking.amount));
                const link = createEl('a', 'text-[11px] font-bold text-[#f97316] hover:underline whitespace-nowrap', 'Lihat ↗');
                link.href = booking.url;
                right.appendChild(link);

                row.appendChild(left);
                row.appendChild(right);
                bookingsContainer.appendChild(row);
            });
        } else {
            bookingsContainer.appendChild(createEl('div', 'p-3 rounded-xl bg-stone-50 border border-dashed border-stone-200 text-stone-400 italic', 'Belum ada riwayat reservasi layanan.'));
        }

        document.getElementById('customerDetailModal').classList.remove('hidden');
        if (typeof lucide !== 'undefined') lucide.createIcons();
    }

    function closeCustomerDetailModal() {
        document.getElementById('customerDetailModal').classList.add('hidden');
    }

    document.addEventListener('keydown', function (event) {
        if (event.key === 'Escape') {
            closeCustomerDetailModal();
        }
    });
</script>
@endsection
