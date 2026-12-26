@extends('layouts.public')

@section('title', $product->name . ' | ' . config('store.name'))
@section('meta_description', \Illuminate\Support\Str::limit(strip_tags($product->description ?: $product->name), 155))

@section('content')
<div class="bg-[#faf8ff] py-8 lg:py-12 min-h-[75vh]">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 space-y-10">

        <!-- Breadcrumb -->
        <nav class="flex flex-wrap items-center gap-2 text-xs font-medium text-stone-500">
            <a href="{{ route('home') }}" class="hover:text-[#f97316] transition-colors">Beranda</a>
            <i data-lucide="chevron-right" class="w-3.5 h-3.5 text-stone-400"></i>
            <a href="{{ route('catalog') }}" class="hover:text-[#f97316] transition-colors">Shop</a>
            @if($product->category)
                <i data-lucide="chevron-right" class="w-3.5 h-3.5 text-stone-400"></i>
                <a href="{{ route('catalog', ['category' => $product->category->slug]) }}" class="hover:text-[#f97316] transition-colors">
                    {{ $product->category->name }}
                </a>
            @endif
            <i data-lucide="chevron-right" class="w-3.5 h-3.5 text-stone-400"></i>
            <span class="text-[#f97316] font-semibold truncate max-w-xs sm:max-w-md">{{ $product->name }}</span>
        </nav>

        <!-- Product Showcase Card -->
        <div class="bg-white rounded-3xl border border-stone-200/90 shadow-sm p-4 sm:p-8 lg:p-10">
            <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 lg:gap-12 items-start">

                <!-- Product Image Frame -->
                <div class="lg:col-span-5">
                    <div class="aspect-square bg-white rounded-2xl p-6 flex items-center justify-center overflow-hidden border border-stone-100 relative">
                        <img src="{{ $product->image_url }}"
                             alt="{{ $product->name }}"
                             decoding="async"
                             onerror="this.onerror=null;this.src='{{ \App\Models\Product::fallbackImageUrl() }}';"
                             class="w-full h-full object-contain {{ $product->stock > 0 ? '' : 'opacity-60 grayscale-[30%]' }}">
                        <button type="button"
                                class="wishlist-toggle-btn absolute top-4 right-4 w-10 h-10 rounded-full bg-white/95 hover:bg-white text-stone-400 hover:text-rose-500 shadow-sm border border-stone-100 flex items-center justify-center transition-all active:scale-90 cursor-pointer"
                                data-id="{{ $product->id }}"
                                data-slug="{{ $product->slug }}"
                                data-name="{{ $product->name }}"
                                data-price="{{ $product->price }}"
                                data-price-label="{{ $product->formatted_price }}"
                                data-image="{{ $product->image_url }}"
                                title="Tambah ke Favorit"
                                aria-label="Tambah ke Favorit">
                            <i data-lucide="heart" class="w-4 h-4 transition-colors"></i>
                        </button>
                    </div>
                </div>

                <!-- Product Details & Purchase Controls -->
                <div class="lg:col-span-7 space-y-6">
                    <div class="space-y-3">
                        <div class="flex flex-wrap items-center gap-2">
                            @if($product->category)
                                <a href="{{ route('catalog', ['category' => $product->category->slug]) }}"
                                   class="inline-flex items-center px-3 py-1 rounded-full text-[11px] font-bold uppercase tracking-wider bg-orange-50 text-[#9d4300] border border-orange-200/70 hover:bg-orange-100 transition-colors">
                                    {{ $product->category->name }}
                                </a>
                            @endif

                            @if($product->stock > 0)
                                <span class="inline-flex items-center px-3 py-1 rounded-full text-[11px] font-bold bg-emerald-50 text-emerald-700 border border-emerald-200/70">
                                    In Stock ({{ $product->stock }})
                                </span>
                            @else
                                <span class="inline-flex items-center px-3 py-1 rounded-full text-[11px] font-bold bg-slate-200 text-slate-600">
                                    Stok Habis
                                </span>
                            @endif

                            @if($product->is_vet_recommended)
                                <span title="Konsultasikan dosis pemakaian dengan dokter hewan kami."
                                      class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full bg-sky-50 text-sky-700 border border-sky-200 text-[11px] font-medium">
                                    <i data-lucide="stethoscope" class="w-3.5 h-3.5 shrink-0"></i>
                                    <span>Rekomendasi Dokter</span>
                                </span>
                            @endif

                            @if($product->is_featured)
                                <span class="inline-flex items-center px-3 py-1 rounded-full text-[11px] font-bold bg-amber-50 text-amber-700 border border-amber-200/70">
                                    Produk Unggulan
                                </span>
                            @endif
                        </div>

                        <h1 class="text-2xl sm:text-3xl font-extrabold text-[#131b2e] leading-tight">
                            {{ $product->name }}
                        </h1>

                        <div class="flex items-center gap-3 text-xs text-stone-500 font-medium">
                            <span>⭐ {{ $product->rating }} Rating</span>
                            <span>•</span>
                            <span>{{ $product->sold_count }}+ Terjual</span>
                            <span>•</span>
                            <span class="text-emerald-700 font-semibold">100% Original</span>
                        </div>
                    </div>

                    <div class="p-4 rounded-2xl bg-orange-50/50 border border-orange-100">
                        @if($product->original_price)
                            <span class="text-xs text-stone-400 line-through block">Rp {{ number_format($product->original_price, 0, ',', '.') }}</span>
                        @endif
                        <span class="text-3xl font-black text-[#f97316]">{{ $product->formatted_price }}</span>
                    </div>

                    <div class="space-y-2">
                        <h2 class="text-xs font-bold uppercase tracking-wider text-stone-400">Deskripsi & Manfaat</h2>
                        <p class="text-sm text-stone-600 leading-relaxed whitespace-pre-line">{{ $product->description ?: 'Produk perawatan dan kebutuhan anabul berkualitas original tersedia di ' . config('store.name') . '.' }}</p>
                        @if($product->is_vet_recommended)
                            <div class="mt-3 p-3 rounded-xl bg-sky-50/70 border border-sky-200 text-xs text-sky-800 flex items-start gap-2">
                                <i data-lucide="stethoscope" class="w-4 h-4 text-sky-700 shrink-0 mt-0.5"></i>
                                <span>Konsultasikan dosis pemakaian dengan dokter hewan kami.</span>
                            </div>
                        @endif
                    </div>

                    <!-- Quantity + Add to Cart Form -->
                    <form method="POST" action="{{ route('cart.add') }}" id="detail-add-to-cart-form" class="pt-2 space-y-4">
                        @csrf
                        <input type="hidden" name="product_id" value="{{ $product->id }}">

                        <div class="flex flex-wrap items-center gap-4">
                            <div class="flex items-center border border-stone-200 rounded-xl bg-white overflow-hidden">
                                <button type="button"
                                        onclick="adjustDetailQty(-1)"
                                        class="w-10 h-10 flex items-center justify-center text-stone-600 hover:bg-stone-100 font-bold cursor-pointer"
                                        aria-label="Kurangi jumlah">-</button>
                                <input type="number"
                                       id="detail-qty-input"
                                       name="quantity"
                                       value="1"
                                       min="1"
                                       max="{{ max(1, $product->stock) }}"
                                       class="w-14 h-10 text-center text-base sm:text-sm font-bold text-[#131b2e] border-x border-stone-200 focus:outline-none">
                                <button type="button"
                                        onclick="adjustDetailQty(1)"
                                        class="w-10 h-10 flex items-center justify-center text-stone-600 hover:bg-stone-100 font-bold cursor-pointer"
                                        aria-label="Tambah jumlah">+</button>
                            </div>

                            <button type="submit"
                                    id="detail-add-cart-btn"
                                    {{ $product->stock < 1 ? 'disabled' : '' }}
                                    data-id="{{ $product->id }}"
                                    data-name="{{ $product->name }}"
                                    data-price="{{ $product->price }}"
                                    data-price-label="{{ $product->formatted_price }}"
                                    data-image="{{ $product->image_url }}"
                                    class="flex-1 min-w-[200px] inline-flex items-center justify-center gap-2 px-6 py-3 rounded-full font-bold text-sm transition-all {{ $product->stock > 0 ? 'bg-[#f97316] hover:bg-[#ea580c] text-white shadow-lg shadow-orange-500/25 cursor-pointer' : 'bg-slate-300 text-white cursor-not-allowed' }}">
                                <i data-lucide="shopping-bag" class="w-4 h-4"></i>
                                <span>{{ $product->stock > 0 ? 'Tambah ke Keranjang' : 'Stok Habis' }}</span>
                            </button>
                        </div>
                    </form>

                    @php
                        $waDetailText = rawurlencode("Halo Admin " . config('store.name') . ", saya ingin bertanya tentang produk {$product->name} ({$product->formatted_price}).");
                    @endphp
                    <div class="pt-4 border-t border-stone-100 flex flex-wrap items-center justify-between gap-3 text-xs text-stone-500">
                        <span>Butuh saran dosis / kesesuaian untuk anabul Anda?</span>
                        <a href="https://wa.me/{{ config('store.whatsapp_number') }}?text={{ $waDetailText }}"
                           target="_blank"
                           rel="noopener noreferrer"
                           class="inline-flex items-center gap-1.5 font-bold text-emerald-600 hover:text-emerald-700 hover:underline">
                            <i data-lucide="message-circle" class="w-4 h-4"></i>
                            <span>Tanya Admin via WhatsApp</span>
                        </a>
                    </div>
                </div>
            </div>
        </div>

        @if($relatedProducts->isNotEmpty())
        <div class="space-y-5">
            <div class="flex items-center justify-between">
                <h2 class="text-xl font-extrabold text-[#131b2e]">Produk Terkait Lainnya</h2>
                <a href="{{ route('catalog') }}" class="text-xs font-bold text-[#f97316] hover:underline">Lihat Semua →</a>
            </div>
            <div class="grid grid-cols-2 lg:grid-cols-4 gap-3 sm:gap-5">
                @foreach($relatedProducts as $related)
                <div class="bg-white rounded-2xl sm:rounded-3xl p-3 sm:p-4 border border-stone-200/90 shadow-xs hover:shadow-lg hover:border-orange-300 transition-all flex flex-col h-full group">
                    <div class="aspect-square bg-white rounded-xl p-2 sm:p-3 flex items-center justify-center overflow-hidden mb-2.5 sm:mb-3 border border-stone-100 relative">
                        <a href="{{ route('catalog.show', $related->slug) }}" class="w-full h-full flex items-center justify-center">
                            <img src="{{ $related->image_url }}" alt="{{ $related->name }}" loading="lazy" decoding="async" onerror="this.onerror=null;this.src='{{ \App\Models\Product::fallbackImageUrl() }}';" class="w-full h-full object-contain transition-transform duration-300 {{ $related->stock > 0 ? 'group-hover:scale-105' : 'opacity-60 grayscale-[30%]' }}">
                        </a>
                    </div>
                    <h3 class="font-bold text-[#131b2e] text-xs sm:text-sm line-clamp-2 min-h-[2.25rem] sm:min-h-[2.5rem]">
                        <a href="{{ route('catalog.show', $related->slug) }}" class="hover:text-[#f97316] transition-colors">
                            {{ $related->name }}
                        </a>
                    </h3>
                    <div class="pt-3 mt-auto border-t border-stone-100 flex items-center justify-between gap-2">
                        <span class="text-xs sm:text-sm font-extrabold text-[#131b2e] truncate">{{ $related->formatted_price }}</span>
                        @if($related->stock > 0)
                            <button type="button"
                                    class="add-to-cart-btn w-9 h-9 rounded-full bg-[#f97316] hover:bg-[#ea580c] text-white flex items-center justify-center shadow-sm cursor-pointer"
                                    data-id="{{ $related->id }}"
                                    data-name="{{ $related->name }}"
                                    data-price="{{ $related->price }}"
                                    data-price-label="{{ $related->formatted_price }}"
                                    data-image="{{ $related->image_url }}"
                                    aria-label="Tambah ke Keranjang">
                                <i data-lucide="shopping-bag" class="w-4 h-4 pointer-events-none"></i>
                            </button>
                        @else
                            <button type="button"
                                    disabled
                                    aria-disabled="true"
                                    class="w-9 h-9 rounded-full bg-slate-300 text-white flex items-center justify-center cursor-not-allowed"
                                    title="Stok Habis"
                                    aria-label="Stok Habis">
                                <i data-lucide="shopping-bag" class="w-4 h-4 pointer-events-none"></i>
                            </button>
                        @endif
                    </div>
                </div>
                @endforeach
            </div>
        </div>
        @endif

    </div>
</div>
@endsection

@push('scripts')
<script>
    function adjustDetailQty(delta) {
        const input = document.getElementById('detail-qty-input');
        if (!input) return;
        const max = parseInt(input.max || '99', 10);
        const next = Math.max(1, Math.min(max, (parseInt(input.value || '1', 10) || 1) + delta));
        input.value = next;
    }

    document.addEventListener('DOMContentLoaded', function () {
        const form = document.getElementById('detail-add-to-cart-form');
        const submitBtn = document.getElementById('detail-add-cart-btn');
        const qtyInput = document.getElementById('detail-qty-input');

        if (form && submitBtn) {
            form.addEventListener('submit', function (event) {
                if (!window.MeowShop || typeof window.MeowShop.addToCart !== 'function') {
                    return;
                }
                event.preventDefault();
                const qty = Math.max(1, parseInt(qtyInput?.value || '1', 10) || 1);
                const product = {
                    id: submitBtn.dataset.id,
                    name: submitBtn.dataset.name,
                    price: submitBtn.dataset.price,
                    priceLabel: submitBtn.dataset.priceLabel,
                    image: submitBtn.dataset.image
                };
                window.MeowShop.addToCart(product, { qty });
            });
        }
    });
</script>
@endpush
