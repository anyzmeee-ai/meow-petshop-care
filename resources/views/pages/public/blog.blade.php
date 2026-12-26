@extends('layouts.public')

@section('title', 'Blog & Edukasi Perawatan Anabul | MEOW Pet Shop n Care Purwokerto')
@section('meta_description', 'Artikel, panduan medis dokter hewan, tips grooming, nutrisi pakan berkualitas, dan edukasi seputar perawatan kucing dan anjing di Purwokerto.')

@section('content')

    <!-- Hero / Header Banner -->
    <section class="bg-gradient-to-b from-orange-100/50 via-[#faf8ff] to-[#faf8ff] py-12 lg:py-16 border-b border-orange-100/80">
        <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 text-center space-y-4 reveal-on-scroll">
            <h1 class="text-3xl sm:text-4xl lg:text-5xl font-extrabold text-[#131b2e] tracking-tight leading-tight">
                Tips, Kesehatan & Nutrisi Terbaik <br class="hidden sm:inline">
                untuk <span class="text-[#f97316]">Anabul Kesayangan</span> Anda
            </h1>

            <p class="text-stone-600 text-sm sm:text-base max-w-2xl mx-auto leading-relaxed">
                Kumpulan artikel informatif dari dokter hewan dan tim pet care berpengalaman MEOW Purwokerto. Belajar cara merawat anabul tetap sehat, ceria, dan aktif setiap hari.
            </p>
        </div>
    </section>

    <!-- Featured Post Section -->
    <section class="py-10 bg-[#faf8ff]">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="bg-white rounded-3xl p-6 sm:p-8 lg:p-10 border border-stone-200/90 shadow-sm hover:shadow-xl hover-lift reveal-on-scroll transition-all duration-300">
                <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 items-center">
                    
                    <!-- Featured Image -->
                    <div class="lg:col-span-6 relative overflow-hidden rounded-2xl h-64 sm:h-80 lg:h-96 group">
                        <img src="{{ isset($featuredPost) && $featuredPost->image ? asset($featuredPost->image) : asset('images/vet-examination.jpg') }}" 
                             alt="{{ $featuredPost->title ?? 'Pemeriksaan Kesehatan dan Vaksinasi Anabul' }}" 
                             class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-700">
                        <div class="absolute top-4 left-4 flex gap-2">
                            <span class="px-3 py-1 rounded-full text-xs font-bold bg-[#f97316] text-white shadow-md">
                                ⭐ ARTIKEL UTAMA
                            </span>
                            <span class="px-3 py-1 rounded-full text-xs font-semibold bg-white/90 backdrop-blur-xs text-stone-800 shadow-sm">
                                Edukasi & Perawatan
                            </span>
                        </div>
                    </div>

                    <!-- Featured Content -->
                    <div class="lg:col-span-6 space-y-4">
                        <div class="flex flex-wrap items-center gap-x-3 gap-y-1 text-xs text-stone-500">
                            <span class="flex items-center gap-1 font-semibold text-[#f97316]">
                                <i data-lucide="user" class="w-3.5 h-3.5"></i>
                                {{ $featuredPost->user->name ?? config('store.lead_vet', 'drh. Ratih Pangestika') }}
                            </span>
                            <span>•</span>
                            <span class="flex items-center gap-1">
                                <i data-lucide="calendar" class="w-3.5 h-3.5"></i>
                                {{ isset($featuredPost) && $featuredPost->published_at ? $featuredPost->published_at->format('d F Y') : '18 Oktober 2026' }}
                            </span>
                            <span>•</span>
                            <span class="flex items-center gap-1">
                                <i data-lucide="clock" class="w-3.5 h-3.5"></i>
                                5 Menit Baca
                            </span>
                        </div>

                        <h2 class="text-2xl sm:text-3xl font-extrabold text-[#131b2e] leading-snug hover:text-[#f97316] transition-colors cursor-pointer" onclick="openBlogArticle(0)">
                            {{ $featuredPost->title ?? 'Panduan Lengkap Vaksinasi Kucing & Anjing' }}
                        </h2>

                        <p class="text-stone-600 text-sm sm:text-base leading-relaxed">
                            {{ isset($featuredPost) ? Str::limit(strip_tags($featuredPost->content), 240) : 'Kumpulan artikel informatif dan panduan dokter hewan MEOW Purwokerto.' }}
                        </p>

                        <div class="pt-2 flex flex-wrap items-center gap-4">
                            <button type="button" 
                                    onclick="openBlogArticle(0)"
                                    class="inline-flex items-center gap-2 px-6 py-3 rounded-full bg-[#f97316] hover:bg-[#ea580c] text-white font-bold text-sm shadow-md shadow-orange-500/20 active:scale-95 transition-all cursor-pointer">
                                <span>Baca Artikel Lengkap</span>
                                <i data-lucide="arrow-right" class="w-4 h-4"></i>
                            </button>
                            <a href="{{ route('booking') }}" 
                                class="inline-flex items-center gap-2 px-5 py-3 rounded-full border border-stone-200 text-stone-700 hover:bg-stone-50 font-semibold text-sm active:scale-95 transition-all">
                                <i data-lucide="calendar-check" class="w-4 h-4 text-[#f97316]"></i>
                                <span>Booking Layanan Sekarang</span>
                            </a>
                        </div>
                    </div>

                </div>
            </div>
        </div>
    </section>

    <!-- Search & Category Filters -->
    <section class="py-5 bg-white relative z-10 shadow-xs border-y border-stone-200/80 reveal-on-scroll">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex flex-col lg:flex-row lg:items-center justify-between gap-4">
                
                <!-- Category Filter Pills -->
                <div class="flex items-center gap-1.5 sm:gap-2 overflow-x-auto scrollbar-none pb-1 lg:pb-0" id="blog-category-filters">
                    <button type="button" data-category="all"
                            class="blog-filter-btn active px-3.5 sm:px-4 py-2 rounded-full text-xs font-bold transition-all whitespace-nowrap bg-[#f97316] text-white shadow-md shadow-orange-500/20 shrink-0 active:scale-95">
                        Semua Artikel
                    </button>
                    <button type="button" data-category="kesehatan"
                            class="blog-filter-btn px-3.5 sm:px-4 py-2 rounded-full text-xs font-semibold transition-all whitespace-nowrap bg-stone-100 text-stone-600 hover:bg-stone-200 hover:text-stone-900 shrink-0 active:scale-95">
                        Kesehatan & Medis
                    </button>
                    <button type="button" data-category="grooming"
                            class="blog-filter-btn px-3.5 sm:px-4 py-2 rounded-full text-xs font-semibold transition-all whitespace-nowrap bg-stone-100 text-stone-600 hover:bg-stone-200 hover:text-stone-900 shrink-0 active:scale-95">
                        Perawatan & Grooming
                    </button>
                    <button type="button" data-category="nutrisi"
                            class="blog-filter-btn px-3.5 sm:px-4 py-2 rounded-full text-xs font-semibold transition-all whitespace-nowrap bg-stone-100 text-stone-600 hover:bg-stone-200 hover:text-stone-900 shrink-0 active:scale-95">
                        Nutrisi & Pakan
                    </button>
                    <button type="button" data-category="boarding"
                            class="blog-filter-btn px-3.5 sm:px-4 py-2 rounded-full text-xs font-semibold transition-all whitespace-nowrap bg-stone-100 text-stone-600 hover:bg-stone-200 hover:text-stone-900 shrink-0 active:scale-95">
                        Boarding & Hotel
                    </button>
                    <button type="button" data-category="tips"
                            class="blog-filter-btn px-3.5 sm:px-4 py-2 rounded-full text-xs font-semibold transition-all whitespace-nowrap bg-stone-100 text-stone-600 hover:bg-stone-200 hover:text-stone-900 shrink-0 active:scale-95">
                        Tips & Perilaku
                    </button>
                </div>

                <!-- Instant Search Input -->
                <div class="relative w-full lg:w-60 xl:w-72 shrink-0">
                    <input type="text" id="blog-search" placeholder="Cari artikel, topik..."
                           class="w-full pl-9 pr-4 py-2 rounded-full border border-stone-200 bg-stone-50 text-base sm:text-xs text-[#131b2e] focus:outline-none focus:ring-2 focus:ring-[#f97316] focus:bg-white transition-all">
                    <i data-lucide="search" class="w-3.5 h-3.5 text-stone-400 absolute left-3 top-2.5"></i>
                </div>

            </div>
        </div>
    </section>

    <!-- Blog Articles Grid Section -->
    <section class="py-12 lg:py-16 bg-[#faf8ff]">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            
            <!-- Result Meta -->
            <div class="flex items-center justify-between mb-8 text-xs text-stone-500 font-medium reveal-on-scroll">
                <span id="blog-count" class="font-bold text-[#131b2e]">Menampilkan {{ isset($posts) ? $posts->count() : 0 }} artikel edukasi</span>
            </div>

            <!-- Articles Grid -->
            <div id="blog-grid" class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
                @forelse($posts ?? [] as $index => $post)
                @php
                    $catLower = strtolower($post->category);
                    $catSlug = match(true) {
                        str_contains($catLower, 'sehat') || str_contains($catLower, 'medis') => 'kesehatan',
                        str_contains($catLower, 'grooming') || str_contains($catLower, 'bersih') => 'grooming',
                        str_contains($catLower, 'nutrisi') || str_contains($catLower, 'makan') || str_contains($catLower, 'pakan') => 'nutrisi',
                        str_contains($catLower, 'hotel') || str_contains($catLower, 'board') => 'boarding',
                        default => 'tips'
                    };
                @endphp
                <article class="blog-card bg-white rounded-3xl overflow-hidden border border-stone-200/90 shadow-xs hover:shadow-xl hover:border-orange-300 hover-lift reveal-on-scroll reveal-delay-{{ ($index % 3) + 1 }} transition-all duration-300 flex flex-col justify-between group"
                         data-category="{{ $catSlug }}" data-title="{{ strtolower($post->title . ' ' . $post->content) }}">
                    <div>
                        <div class="relative h-52 overflow-hidden bg-stone-100">
                            <img src="{{ $post->image ? asset($post->image) : asset('images/rc-babycat.jpg') }}" alt="{{ $post->title }}" 
                                 class="w-full h-full object-cover group-hover:scale-110 transition-transform duration-500">
                            <span class="absolute top-4 left-4 px-3 py-1 rounded-full text-xs font-bold bg-[#f97316] text-white shadow-xs">
                                {{ $post->category }}
                            </span>
                        </div>

                        <div class="p-6 space-y-3">
                            <div class="flex items-center gap-2 text-xs text-stone-400 font-medium">
                                <span class="text-[#f97316] font-semibold">{{ $post->user->name ?? 'Tim MEOW' }}</span>
                                <span>•</span>
                                <span>4 Menit Baca</span>
                            </div>

                            <h3 class="font-extrabold text-[#131b2e] text-lg leading-snug group-hover:text-[#f97316] transition-colors cursor-pointer" onclick="openBlogArticle({{ $index }})">
                                {{ $post->title }}
                            </h3>

                            <p class="text-xs sm:text-sm text-stone-500 leading-relaxed line-clamp-3">
                                {{ Str::limit(strip_tags($post->content), 140) }}
                            </p>
                        </div>
                    </div>

                    <div class="p-6 pt-0 border-t border-stone-100 mt-4 flex items-center justify-between">
                        <span class="text-xs text-stone-400">{{ $post->published_at ? $post->published_at->format('d M Y') : now()->format('d M Y') }}</span>
                        <button type="button" onclick="openBlogArticle({{ $index }})" class="inline-flex items-center gap-1.5 text-xs font-bold text-[#f97316] group-hover:translate-x-1.5 transition-transform cursor-pointer">
                            <span>Baca Selengkapnya</span>
                            <i data-lucide="arrow-right" class="w-3.5 h-3.5"></i>
                        </button>
                    </div>
                </article>
                @empty
                <div class="col-span-full py-16 text-center text-stone-400">
                    <p>Belum ada artikel edukasi di database.</p>
                </div>
                @endforelse
            </div>

            <!-- Empty State -->
            <div id="blog-empty-state" class="hidden text-center py-16 space-y-4">
                <div class="w-16 h-16 rounded-full bg-orange-100 text-[#f97316] flex items-center justify-center mx-auto">
                    <i data-lucide="search-x" class="w-8 h-8"></i>
                </div>
                <h3 class="font-bold text-lg text-[#131b2e]">Artikel Tidak Ditemukan</h3>
                <p class="text-stone-500 text-sm max-w-md mx-auto">
                    Tidak ada artikel yang cocok dengan kata kunci atau filter pencarian Anda. Silakan coba kata kunci lain.
                </p>
                <button type="button" id="reset-blog-filter-btn" 
                        class="px-5 py-2 rounded-full bg-[#f97316] text-white text-xs font-bold hover:bg-[#ea580c] transition-colors shadow-sm active:scale-95">
                    Reset Filter Pencarian
                </button>
            </div>

        </div>
    </section>

    <!-- Consultation CTA Banner -->
    <section class="py-16 bg-white border-t border-stone-200/80">
        <div class="max-w-5xl mx-auto px-4 sm:px-6 lg:px-8 text-center space-y-6 reveal-on-scroll">
            <h2 class="text-3xl sm:text-4xl font-extrabold text-[#131b2e] tracking-tight leading-tight">
                Punya Keluhan Kesehatan atau Perawatan Anabul? <br class="hidden sm:inline">
                Konsultasikan Langsung dengan Dokter Hewan MEOW
            </h2>
            <p class="text-stone-600 text-sm sm:text-base max-w-2xl mx-auto leading-relaxed">
                Tim dokter hewan dan groomer berpengalaman kami siap menjawab pertanyaan seputar dosis obat, rekomendasi pakan khusus alergi, serta perawatan pasca-sakit secara ramah dan profesional.
            </p>
            <div class="flex flex-wrap items-center justify-center gap-4 pt-2">
                <a href="https://wa.me/{{ config('store.whatsapp_number') }}?text=Halo%20Dokter%20MEOW%20Pet%20Shop%20Purwokerto,%20saya%20ingin%20konsultasi%20kesehatan%20anabul" 
                   target="_blank"
                   class="inline-flex items-center gap-2 px-8 py-3.5 rounded-full bg-[#f97316] hover:bg-[#ea580c] text-white font-bold text-sm sm:text-base shadow-lg shadow-orange-500/25 hover:shadow-xl hover:-translate-y-0.5 active:scale-95 transition-all">
                    <i data-lucide="message-circle" class="w-5 h-5"></i>
                    <span>Tanya Dokter via WhatsApp</span>
                </a>
                <a href="{{ route('booking') }}" 
                   class="inline-flex items-center gap-2 px-7 py-3.5 rounded-full bg-stone-100 hover:bg-stone-200 text-stone-800 font-bold text-sm sm:text-base hover:-translate-y-0.5 active:scale-95 transition-all">
                    <i data-lucide="calendar" class="w-5 h-5 text-[#f97316]"></i>
                    <span>Reservasi Layanan Klinik</span>
                </a>
            </div>
        </div>
    </section>

    <!-- Reading Modal for Full Article View -->
    <div id="article-modal" class="fixed inset-0 z-50 hidden" aria-hidden="true" role="dialog" aria-modal="true">
        <div id="article-modal-backdrop" class="fixed inset-0 bg-stone-900/60 backdrop-blur-xs transition-opacity"></div>
        
        <div class="fixed inset-0 z-10 overflow-y-auto p-4 sm:p-6 lg:p-8 flex items-center justify-center">
            <div class="bg-white rounded-3xl shadow-2xl border border-stone-200 max-w-3xl w-full my-8 overflow-hidden transform transition-all">
                
                <!-- Modal Header -->
                <div class="p-6 border-b border-stone-100 flex items-center justify-between bg-stone-50/50">
                    <div class="flex items-center gap-2">
                        <span id="modal-category" class="px-3 py-1 rounded-full text-xs font-bold bg-orange-100 text-[#9d4300]">
                            Kategori
                        </span>
                        <span id="modal-read-time" class="text-xs text-stone-400">5 Menit Baca</span>
                    </div>
                    <button type="button" id="close-article-btn" class="p-2 rounded-full text-stone-400 hover:text-stone-700 hover:bg-stone-200 transition-colors">
                        <i data-lucide="x" class="w-5 h-5"></i>
                    </button>
                </div>

                <!-- Modal Body -->
                <div class="p-6 sm:p-8 space-y-6 max-h-[75vh] overflow-y-auto">
                    <div class="space-y-3">
                        <h2 id="modal-title" class="text-2xl sm:text-3xl font-extrabold text-[#131b2e] leading-snug">
                            Judul Artikel
                        </h2>
                        <div class="flex items-center gap-3 text-xs text-stone-500 pb-2 border-b border-stone-100">
                            <span id="modal-author" class="font-semibold text-[#f97316]">Penulis</span>
                            <span>•</span>
                            <span id="modal-date">Tanggal</span>
                            <span>•</span>
                            <span>MEOW Pet Shop n Care Purwokerto</span>
                        </div>
                    </div>

                    <div id="modal-content" class="text-stone-700 text-sm sm:text-base leading-relaxed space-y-4">
                        <!-- Populated by JS -->
                    </div>

                    <!-- Callout Box in Article -->
                    <div class="p-5 rounded-2xl bg-orange-50 border border-orange-200/80 space-y-2">
                        <h4 class="font-bold text-[#9d4300] text-sm flex items-center gap-2">
                            <i data-lucide="info" class="w-4 h-4"></i>
                            Pesan dari Tim Medis MEOW:
                        </h4>
                        <p class="text-xs sm:text-sm text-stone-700 leading-relaxed">
                            Setiap anabul memiliki kondisi unik. Jika Anda mendapati gejala tidak biasa atau ingin jadwal vaksin/grooming yang tepat, kunjungi klinik kami di {{ config('store.address') }} atau chat dokter via WhatsApp.
                        </p>
                    </div>
                </div>

                <!-- Modal Footer -->
                <div class="p-6 border-t border-stone-100 bg-stone-50/50 flex flex-col sm:flex-row items-center justify-between gap-3">
                    <span class="text-xs text-stone-500">Bagikan artikel ini ke sesama pecinta anabul!</span>
                    <div class="flex items-center gap-2 w-full sm:w-auto">
                        <a id="modal-wa-share" href="#" target="_blank" class="inline-flex items-center justify-center gap-2 px-5 py-2.5 rounded-full bg-emerald-500 hover:bg-emerald-600 text-white font-bold text-xs shadow-sm transition-colors w-full sm:w-auto">
                            <i data-lucide="message-circle" class="w-4 h-4"></i>
                            <span>Tanya Dokter Hewan</span>
                        </a>
                        <button type="button" onclick="closeArticleModal()" class="px-5 py-2.5 rounded-full bg-stone-200 hover:bg-stone-300 text-stone-700 font-bold text-xs transition-colors w-full sm:w-auto">
                            Tutup
                        </button>
                    </div>
                </div>

            </div>
        </div>
    </div>

@endsection

@push('scripts')
<script>
    // Articles Database for Modal View
    const blogArticles = [
        @if(isset($posts))
            @foreach($posts as $post)
            {
                category: @json($post->category),
                readTime: "4 Menit Baca",
                title: @json($post->title),
                author: @json($post->user->name ?? 'Tim MEOW Care'),
                date: @json($post->published_at ? $post->published_at->format('d F Y') : now()->format('d F Y')),
                paragraphs: @json(array_values(array_filter(explode("\n\n", $post->content))))
            },
            @endforeach
        @endif
    ];

        // Functions to Open and Close Article Modal
    function openBlogArticle(index) {
        const article = blogArticles[index];
        if (!article) return;

        document.getElementById('modal-category').textContent = article.category;
        document.getElementById('modal-read-time').textContent = article.readTime;
        document.getElementById('modal-title').textContent = article.title;
        document.getElementById('modal-author').textContent = article.author;
        document.getElementById('modal-date').textContent = article.date;

        const contentContainer = document.getElementById('modal-content');
        contentContainer.innerHTML = article.paragraphs.map(p => `<p>${p}</p>`).join('');

        const shareLink = `https://wa.me/{{ config('store.whatsapp_number') }}?text=Halo%20Dokter%20MEOW%20Purwokerto,%20saya%20membaca%20artikel%20"${encodeURIComponent(article.title)}"%20dan%20ingin%20konsultasi`;
        document.getElementById('modal-wa-share').setAttribute('href', shareLink);

        const modal = document.getElementById('article-modal');
        modal.classList.remove('hidden');
        document.body.style.overflow = 'hidden';

        if (window.createLucideIcons) window.createLucideIcons();
    }

    function closeArticleModal() {
        const modal = document.getElementById('article-modal');
        if (modal) modal.classList.add('hidden');
        document.body.style.overflow = '';
    }

    document.addEventListener('DOMContentLoaded', function () {
        const backdrop = document.getElementById('article-modal-backdrop');
        const closeBtn = document.getElementById('close-article-btn');
        if (backdrop) backdrop.addEventListener('click', closeArticleModal);
        if (closeBtn) closeBtn.addEventListener('click', closeArticleModal);

        // Filter and Search Logic
        const filterBtns = document.querySelectorAll('.blog-filter-btn');
        const searchInput = document.getElementById('blog-search');
        const cards = document.querySelectorAll('.blog-card');
        const countSpan = document.getElementById('blog-count');
        const emptyState = document.getElementById('blog-empty-state');
        const resetBtn = document.getElementById('reset-blog-filter-btn');

        let currentCategory = 'all';
        let searchQuery = '';

        function filterArticles() {
            let visibleCount = 0;

            cards.forEach(card => {
                const cardCategory = card.dataset.category;
                const cardTitle = card.dataset.title.toLowerCase();

                const matchCategory = (currentCategory === 'all' || cardCategory === currentCategory);
                const matchSearch = cardTitle.includes(searchQuery.toLowerCase());

                if (matchCategory && matchSearch) {
                    card.classList.remove('hidden');
                    visibleCount++;
                } else {
                    card.classList.add('hidden');
                }
            });

            if (countSpan) {
                countSpan.textContent = `Menampilkan ${visibleCount} artikel edukasi`;
            }

            if (visibleCount === 0) {
                emptyState.classList.remove('hidden');
            } else {
                emptyState.classList.add('hidden');
            }

            if (window.createLucideIcons) window.createLucideIcons();
            if (window.initScrollReveal) window.initScrollReveal();
        }

        filterBtns.forEach(btn => {
            btn.addEventListener('click', function () {
                filterBtns.forEach(b => {
                    b.classList.remove('active', 'bg-[#f97316]', 'text-white', 'shadow-md', 'shadow-orange-500/20');
                    b.classList.add('bg-stone-100', 'text-stone-600');
                });

                this.classList.add('active', 'bg-[#f97316]', 'text-white', 'shadow-md', 'shadow-orange-500/20');
                this.classList.remove('bg-stone-100', 'text-stone-600');

                currentCategory = this.dataset.category;
                filterArticles();
            });
        });

        if (searchInput) {
            searchInput.addEventListener('input', function (e) {
                searchQuery = e.target.value.trim();
                filterArticles();
            });
        }

        if (resetBtn) {
            resetBtn.addEventListener('click', function () {
                if (searchInput) searchInput.value = '';
                searchQuery = '';
                currentCategory = 'all';

                filterBtns.forEach(b => {
                    if (b.dataset.category === 'all') {
                        b.classList.add('active', 'bg-[#f97316]', 'text-white', 'shadow-md', 'shadow-orange-500/20');
                        b.classList.remove('bg-stone-100', 'text-stone-600');
                    } else {
                        b.classList.remove('active', 'bg-[#f97316]', 'text-white', 'shadow-md', 'shadow-orange-500/20');
                        b.classList.add('bg-stone-100', 'text-stone-600');
                    }
                });

                filterArticles();
            });
        }

        // Close on Escape key
        document.addEventListener('keydown', function (e) {
            if (e.key === 'Escape') {
                closeArticleModal();
            }
        });
    });
</script>
@endpush
