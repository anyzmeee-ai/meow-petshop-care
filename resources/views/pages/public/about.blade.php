@extends('layouts.public')

@section('title', 'Tentang Kami | MEOW Pet Shop n Care Purwokerto')
@section('meta_description', 'Profil lengkap MEOW Pet Shop n Care Purwokerto. Pusat dokter hewan terpercaya, salon grooming, penitipan ber-AC, dan perlengkapan hewan terlengkap di Banyumas.')

@section('content')

    <!-- Kisah Kami & Filosofi -->
    <section class="py-12 sm:py-16 lg:py-20 bg-gradient-to-b from-orange-100/50 via-[#faf8ff] to-[#faf8ff] border-b border-orange-100/80 overflow-hidden">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            
            <!-- Judul di Atas -->
            <div class="text-center max-w-4xl mx-auto space-y-3 mb-12 sm:mb-16 reveal-on-scroll">
                <h1 class="text-3xl sm:text-4xl lg:text-5xl font-extrabold text-[#131b2e] tracking-tight leading-tight">
                    Bukan Sekadar Toko Pet Shop, <br class="hidden sm:inline">
                    Kami Adalah Rumah Kedua Anabul Anda
                </h1>
            </div>

            <div class="grid grid-cols-1 lg:grid-cols-12 gap-12 items-center">
                
                <!-- Left: Story Narrative -->
                <div class="lg:col-span-7 space-y-6">
                    <div class="space-y-4 text-stone-600 text-sm sm:text-base leading-relaxed reveal-on-scroll">
                        <p>
                            Berawal dari kecintaan yang mendalam terhadap hewan peliharaan di kota Purwokerto, <strong class="text-stone-900 font-semibold">MEOW Pet Shop n Care</strong> didirikan untuk menjawab keresahan para pet parent yang menginginkan tempat perawatan hewan yang lengkap, bersih, terjangkau, dan diperlakukan dengan penuh kasih tanpa rasa takut atau stres.
                        </p>
                        <p>
                            Berlokasi di kawasan strategis <strong class="text-stone-900 font-semibold">Jl. Jatiwinangun No. 27, Purwokerto Lor, Kec. Purwokerto Tim., Kabupaten Banyumas</strong>, kami mengintegrasikan 4 layanan utama dalam satu atap: Shop / Retail pakan & perlengkapan original, Klinik Hewan dengan dokter berlisensi, Pet Grooming higienis, serta Pet Hotel ber-AC yang nyaman — didukung layanan delivery langsung ke depan pintu rumah Anda.
                        </p>
                        <p>
                            Bagi kami, setiap kucing, anjing, dan anabul lainnya adalah anggota keluarga yang layak mendapatkan nutrisi terbaik, perawatan tubuh yang lembut, dan pemeriksaan medis yang cermat.
                        </p>
                    </div>

                    <!-- Stats Highlight with Interactive Animated Counters -->
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 pt-2">
                        <div class="reveal-on-scroll reveal-delay-1 hover-lift p-5 rounded-2xl bg-white border border-stone-200/80 shadow-xs hover:border-orange-300 hover:shadow-lg transition-all duration-300 group">
                            <div class="flex items-baseline gap-1">
                                <span class="text-3xl sm:text-4xl font-extrabold text-[#f97316] tracking-tight stat-counter" data-target="5" data-suffix="+">0</span>
                            </div>
                            <h4 class="font-bold text-sm text-[#131b2e] mt-1 group-hover:text-[#f97316] transition-colors">Tahun Pengalaman</h4>
                            <p class="text-xs text-stone-500 mt-0.5">Melayani Purwokerto & Sekitarnya</p>
                        </div>

                        <div class="reveal-on-scroll reveal-delay-2 hover-lift p-5 rounded-2xl bg-white border border-stone-200/80 shadow-xs hover:border-orange-300 hover:shadow-lg transition-all duration-300 group">
                            <div class="flex items-baseline gap-1">
                                <span class="text-3xl sm:text-4xl font-extrabold text-[#f97316] tracking-tight stat-counter" data-target="2500" data-suffix="+">0</span>
                            </div>
                            <h4 class="font-bold text-sm text-[#131b2e] mt-1 group-hover:text-[#f97316] transition-colors">Anabul Bahagia</h4>
                            <p class="text-xs text-stone-500 mt-0.5">Kucing & Anjing Tersayang</p>
                        </div>
                    </div>
                </div>

                <!-- Right: Visual Image with Floating Decorative Badge -->
                <div class="lg:col-span-5 reveal-on-scroll reveal-delay-2">
                    <div class="relative">
                        <div class="rounded-3xl overflow-hidden shadow-xl group border-2 border-white bg-stone-100">
                            <img src="{{ asset('images/hero-pets.jpg') }}" 
                                 alt="MEOW Pet Shop n Care Purwokerto" 
                                 class="w-full h-80 sm:h-96 lg:h-[420px] object-cover object-center group-hover:scale-105 transition-transform duration-700">
                        </div>

                        <!-- Floating Decorative Badge -->
                        <div class="absolute -bottom-4 -left-4 sm:bottom-6 sm:-left-6 bg-white/95 backdrop-blur-md rounded-2xl p-4 shadow-xl border border-stone-200/90 flex items-center gap-3.5 animate-float-gentle max-w-[270px]">
                            <div class="w-10 h-10 rounded-xl bg-orange-100 flex items-center justify-center text-[#f97316] shrink-0 shadow-xs">
                                <i data-lucide="shield-check" class="w-5 h-5"></i>
                            </div>
                            <div>
                                <p class="text-xs font-bold text-stone-900 leading-tight">Standar Medis & Higienis</p>
                                <p class="text-[11px] text-stone-500 mt-0.5">Berlisensi Resmi Purwokerto</p>
                            </div>
                        </div>
                    </div>
                </div>

            </div>
        </div>
    </section>

    <!-- Visi & Misi -->
    <section class="py-16 sm:py-20 bg-[#faf8ff] border-t border-stone-200/80">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            
            <div class="text-center max-w-3xl mx-auto space-y-3 mb-14 reveal-on-scroll">
                <h2 class="text-3xl sm:text-4xl font-extrabold text-[#131b2e] tracking-tight">
                    Visi & Misi Kami
                </h2>
                <p class="text-stone-600 text-sm sm:text-base leading-relaxed">
                    Komitmen teguh untuk mewujudkan lingkungan yang sehat, bahagia, dan sejahtera bagi seluruh hewan peliharaan di Banyumas Raya.
                </p>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-8 items-stretch">
                
                <!-- Card Visi -->
                <div class="reveal-on-scroll reveal-delay-1 hover-lift p-8 sm:p-10 rounded-3xl bg-white border border-stone-200 shadow-sm hover:border-orange-300 hover:shadow-xl hover:shadow-orange-500/5 group transition-all duration-300 space-y-5 flex flex-col justify-between">
                    <div>
                        <span class="text-xs font-bold text-[#f97316] tracking-wider uppercase block">VISI MEOW</span>
                        <h3 class="text-2xl font-extrabold text-[#131b2e] mt-2 group-hover:text-[#f97316] transition-colors">
                            Pusat Perawatan & Pet Commerce Nomor 1 di Purwokerto
                        </h3>
                        <p class="text-stone-600 text-sm leading-relaxed mt-4">
                            Menjadi rujukan utama layanan kesehatan, kecantikan, dan pemenuhan nutrisi hewan peliharaan yang mengedepankan etika veteriner modern, fasilitas steril ber-AC, dan kepuasan pelanggan secara berkesinambungan.
                        </p>
                    </div>

                    <div class="pt-4 border-t border-stone-100 flex items-center gap-2 text-xs font-bold text-[#f97316]">
                        <i data-lucide="sparkles" class="w-4 h-4"></i>
                        <span>Pelayanan Tulus Sejak Hari Pertama</span>
                    </div>
                </div>

                <!-- Card Misi -->
                <div class="reveal-on-scroll reveal-delay-2 hover-lift p-8 sm:p-10 rounded-3xl bg-white border border-stone-200 shadow-sm hover:border-orange-300 hover:shadow-xl hover:shadow-orange-500/5 group transition-all duration-300 space-y-5">
                    <div>
                        <span class="text-xs font-bold text-[#f97316] tracking-wider uppercase block">MISI MEOW</span>
                        <h3 class="text-2xl font-extrabold text-[#131b2e] mt-2 group-hover:text-[#f97316] transition-colors">
                            4 Langkah Nyata Kami Setiap Hari
                        </h3>
                    </div>
                    
                    <ul class="space-y-2.5 text-stone-600 text-sm">
                        <li class="flex items-start gap-3 p-2 rounded-xl transition-colors hover:bg-orange-50/60">
                            <span class="w-6 h-6 rounded-lg bg-orange-100 text-[#f97316] text-xs font-bold flex items-center justify-center shrink-0 mt-0.5 group-hover:bg-[#f97316] group-hover:text-white transition-colors">1</span>
                            <span>Menyediakan pakan, vitamin, dan obat original berlisensi resmi dengan harga transparan dan terjangkau.</span>
                        </li>
                        <li class="flex items-start gap-3 p-2 rounded-xl transition-colors hover:bg-orange-50/60">
                            <span class="w-6 h-6 rounded-lg bg-orange-100 text-[#f97316] text-xs font-bold flex items-center justify-center shrink-0 mt-0.5 group-hover:bg-[#f97316] group-hover:text-white transition-colors">2</span>
                            <span>Memberikan layanan konsultasi medis dokter hewan yang akurat, komunikatif, dan berbasis empati.</span>
                        </li>
                        <li class="flex items-start gap-3 p-2 rounded-xl transition-colors hover:bg-orange-50/60">
                            <span class="w-6 h-6 rounded-lg bg-orange-100 text-[#f97316] text-xs font-bold flex items-center justify-center shrink-0 mt-0.5 group-hover:bg-[#f97316] group-hover:text-white transition-colors">3</span>
                            <span>Menerapkan prosedur grooming dan boarding yang aman, bersih, tanpa kandang sempit atau kekerasan.</span>
                        </li>
                        <li class="flex items-start gap-3 p-2 rounded-xl transition-colors hover:bg-orange-50/60">
                            <span class="w-6 h-6 rounded-lg bg-orange-100 text-[#f97316] text-xs font-bold flex items-center justify-center shrink-0 mt-0.5 group-hover:bg-[#f97316] group-hover:text-white transition-colors">4</span>
                            <span>Memfasilitasi kemudahan akses lewat pemesanan online, reservasi mudah, serta pengantaran cepat ke rumah.</span>
                        </li>
                    </ul>
                </div>

            </div>
        </div>
    </section>

    <!-- Nilai Utama Kami (Core Values) -->
    <section class="py-16 sm:py-20 bg-white">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            
            <div class="text-center max-w-3xl mx-auto space-y-3 mb-14 reveal-on-scroll">
                <h2 class="text-3xl sm:text-4xl font-extrabold text-[#131b2e] tracking-tight">
                    Mengapa Mempercayakan Anabul ke MEOW?
                </h2>
                <p class="text-stone-600 text-sm sm:text-base leading-relaxed">
                    Nilai dan standar mutu yang selalu kami pegang teguh dalam setiap pelayanan kepada Anda dan anabul.
                </p>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">
                
                <!-- 01 -->
                <div class="reveal-on-scroll reveal-delay-1 hover-lift p-6 rounded-3xl bg-[#faf8ff] hover:bg-white border border-stone-200 shadow-xs hover:border-orange-300 hover:shadow-xl group transition-all duration-300 flex flex-col justify-between">
                    <div>
                        <div class="flex items-center gap-3.5 mb-3.5">
                            <div class="w-12 h-12 rounded-2xl bg-orange-100 text-[#f97316] flex items-center justify-center shrink-0 group-hover:scale-110 group-hover:bg-[#f97316] group-hover:text-white group-hover:rotate-3 transition-all duration-300 shadow-xs">
                                <i data-lucide="heart" class="w-5 h-5"></i>
                            </div>
                            <h3 class="text-base font-bold text-[#131b2e] leading-snug group-hover:text-[#f97316] transition-colors">Kasih Sayang Utama</h3>
                        </div>
                        <p class="text-xs text-stone-600 leading-relaxed">
                            Kami paham ketakutan anabul saat berada di tempat baru. Seluruh staf kami mengutamakan kenyamanan psikologis tanpa paksaan.
                        </p>
                    </div>
                </div>

                <!-- 02 -->
                <div class="reveal-on-scroll reveal-delay-2 hover-lift p-6 rounded-3xl bg-[#faf8ff] hover:bg-white border border-stone-200 shadow-xs hover:border-orange-300 hover:shadow-xl group transition-all duration-300 flex flex-col justify-between">
                    <div>
                        <div class="flex items-center gap-3.5 mb-3.5">
                            <div class="w-12 h-12 rounded-2xl bg-orange-100 text-[#f97316] flex items-center justify-center shrink-0 group-hover:scale-110 group-hover:bg-[#f97316] group-hover:text-white group-hover:rotate-3 transition-all duration-300 shadow-xs">
                                <i data-lucide="shield-check" class="w-5 h-5"></i>
                            </div>
                            <h3 class="text-base font-bold text-[#131b2e] leading-snug group-hover:text-[#f97316] transition-colors">Tenaga Bersertifikat</h3>
                        </div>
                        <p class="text-xs text-stone-600 leading-relaxed">
                            Didukung dokter hewan berpengalaman dan groomer berlisensi profesional yang memahami anatomi dan karakteristik spesifik ras.
                        </p>
                    </div>
                </div>

                <!-- 03 -->
                <div class="reveal-on-scroll reveal-delay-3 hover-lift p-6 rounded-3xl bg-[#faf8ff] hover:bg-white border border-stone-200 shadow-xs hover:border-orange-300 hover:shadow-xl group transition-all duration-300 flex flex-col justify-between">
                    <div>
                        <div class="flex items-center gap-3.5 mb-3.5">
                            <div class="w-12 h-12 rounded-2xl bg-orange-100 text-[#f97316] flex items-center justify-center shrink-0 group-hover:scale-110 group-hover:bg-[#f97316] group-hover:text-white group-hover:rotate-3 transition-all duration-300 shadow-xs">
                                <i data-lucide="sparkles" class="w-5 h-5"></i>
                            </div>
                            <h3 class="text-base font-bold text-[#131b2e] leading-snug group-hover:text-[#f97316] transition-colors">Fasilitas Higienis AC</h3>
                        </div>
                        <p class="text-xs text-stone-600 leading-relaxed">
                            Area klinik, salon, dan hotel penitipan berpendingin AC sejuk dengan sirkulasi udara bersih dan disinfeksi ultraviolet rutin.
                        </p>
                    </div>
                </div>

                <!-- 04 -->
                <div class="reveal-on-scroll reveal-delay-4 hover-lift p-6 rounded-3xl bg-[#faf8ff] hover:bg-white border border-stone-200 shadow-xs hover:border-orange-300 hover:shadow-xl group transition-all duration-300 flex flex-col justify-between">
                    <div>
                        <div class="flex items-center gap-3.5 mb-3.5">
                            <div class="w-12 h-12 rounded-2xl bg-orange-100 text-[#f97316] flex items-center justify-center shrink-0 group-hover:scale-110 group-hover:bg-[#f97316] group-hover:text-white group-hover:rotate-3 transition-all duration-300 shadow-xs">
                                <i data-lucide="badge-check" class="w-5 h-5"></i>
                            </div>
                            <h3 class="text-base font-bold text-[#131b2e] leading-snug group-hover:text-[#f97316] transition-colors">Transparan & Jujur</h3>
                        </div>
                        <p class="text-xs text-stone-600 leading-relaxed">
                            Rincian biaya jelas sebelum tindakan dimulai, resep obat yang transparan, dan saran jujur sesuai kondisi aktual satwa.
                        </p>
                    </div>
                </div>

            </div>
        </div>
    </section>

    <!-- Tim Dokter & Ahli Kami -->
    <section class="py-16 sm:py-20 bg-[#faf8ff] border-t border-stone-200/80">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            
            <div class="text-center max-w-3xl mx-auto space-y-3 mb-14 reveal-on-scroll">
                <h2 class="text-3xl sm:text-4xl font-extrabold text-[#131b2e] tracking-tight">
                    Berkenalan dengan Staf Ahli Kami
                </h2>
                <p class="text-stone-600 text-sm sm:text-base leading-relaxed">
                    Orang-orang berdedikasi tinggi di balik senyum sehat anabul Anda setiap hari di MEOW Purwokerto.
                </p>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
                
                <!-- Tim 1: Dokter Hewan -->
                <div class="reveal-on-scroll reveal-delay-1 hover-lift rounded-3xl bg-white border border-stone-200 overflow-hidden shadow-xs hover:border-orange-300 hover:shadow-xl group transition-all duration-300 flex flex-col justify-between">
                    <div>
                        <div class="h-64 overflow-hidden bg-stone-100 relative">
                            <img src="{{ asset('images/avatar-risa.jpg') }}" 
                                 alt="Drh. Risa Paramita" 
                                 class="w-full h-full object-cover object-top group-hover:scale-108 transition-transform duration-700 ease-out">
                            <div class="absolute top-3 right-3 bg-white/90 backdrop-blur-xs px-3 py-1 rounded-full text-[11px] font-bold text-[#9d4300] shadow-xs group-hover:bg-[#f97316] group-hover:text-white transition-colors">
                                Dokter Hewan Praktik
                            </div>
                        </div>
                        <div class="p-6 space-y-2">
                            <h3 class="text-lg font-bold text-[#131b2e] group-hover:text-[#f97316] transition-colors">Drh. Risa Paramita</h3>
                            <p class="text-xs font-semibold text-[#f97316]">Senior Veterinary Practitioner</p>
                            <p class="text-xs text-stone-600 leading-relaxed pt-1">
                                Berpengalaman lebih dari 6 tahun dalam penanganan kesehatan kucing dan anjing, diagnosis klinis, vaksinasi, serta konsultasi nutrisi preventif.
                            </p>
                        </div>
                    </div>
                </div>

                <!-- Tim 2: Head Groomer -->
                <div class="reveal-on-scroll reveal-delay-2 hover-lift rounded-3xl bg-white border border-stone-200 overflow-hidden shadow-xs hover:border-orange-300 hover:shadow-xl group transition-all duration-300 flex flex-col justify-between">
                    <div>
                        <div class="h-64 overflow-hidden bg-stone-100 relative">
                            <img src="{{ asset('images/avatar-budi.jpg') }}" 
                                 alt="Budi Santoso" 
                                 class="w-full h-full object-cover object-top group-hover:scale-108 transition-transform duration-700 ease-out">
                            <div class="absolute top-3 right-3 bg-white/90 backdrop-blur-xs px-3 py-1 rounded-full text-[11px] font-bold text-[#9d4300] shadow-xs group-hover:bg-[#f97316] group-hover:text-white transition-colors">
                                Head Groomer
                            </div>
                        </div>
                        <div class="p-6 space-y-2">
                            <h3 class="text-lg font-bold text-[#131b2e] group-hover:text-[#f97316] transition-colors">Budi Santoso</h3>
                            <p class="text-xs font-semibold text-[#f97316]">Certified Pet Stylist & Grooming Lead</p>
                            <p class="text-xs text-stone-600 leading-relaxed pt-1">
                                Spesialis styling bulu ras, medicated bath untuk jamur dan kutu, serta teknik penanganan hewan penakut agar tetap rileks dan tenang.
                            </p>
                        </div>
                    </div>
                </div>

                <!-- Tim 3: Care & Delivery Team -->
                <div class="reveal-on-scroll reveal-delay-3 hover-lift rounded-3xl bg-white border border-stone-200 overflow-hidden shadow-xs hover:border-orange-300 hover:shadow-xl group transition-all duration-300 flex flex-col justify-between">
                    <div>
                        <div class="h-64 overflow-hidden bg-stone-100 relative">
                            <img src="{{ asset('images/vet-examination.jpg') }}" 
                                 alt="Tim Paravet & Boarding Care" 
                                 class="w-full h-full object-cover object-center group-hover:scale-108 transition-transform duration-700 ease-out">
                            <div class="absolute top-3 right-3 bg-white/90 backdrop-blur-xs px-3 py-1 rounded-full text-[11px] font-bold text-emerald-700 shadow-xs group-hover:bg-emerald-600 group-hover:text-white transition-colors">
                                Support & Delivery
                            </div>
                        </div>
                        <div class="p-6 space-y-2">
                            <h3 class="text-lg font-bold text-[#131b2e] group-hover:text-[#f97316] transition-colors">Tim Paravet & Caregiver</h3>
                            <p class="text-xs font-semibold text-[#f97316]">Klinik, Boarding & Kurir Khusus Satwa</p>
                            <p class="text-xs text-stone-600 leading-relaxed pt-1">
                                Staf hotel yang sigap memantau jadwal makan, bermain, sanitasi kandang, serta kurir berhati-hati untuk pengiriman pakan ke rumah Anda.
                            </p>
                        </div>
                    </div>
                </div>

            </div>
        </div>
    </section>

    <!-- Galeri Fasilitas Kami -->
    <section class="py-16 sm:py-20 bg-white">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            
            <div class="text-center max-w-3xl mx-auto space-y-3 mb-14 reveal-on-scroll">
                <h2 class="text-3xl sm:text-4xl font-extrabold text-[#131b2e] tracking-tight">
                    Suasana Toko & Klinik MEOW Purwokerto
                </h2>
                <p class="text-stone-600 text-sm sm:text-base leading-relaxed">
                    Dirancang khusus agar pemilik dan hewan peliharaan merasa aman, nyaman, dan sejuk saat berkunjung.
                </p>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">
                
                <div class="reveal-on-scroll reveal-delay-1 hover-lift rounded-2xl overflow-hidden border border-stone-200 shadow-xs hover:border-orange-300 hover:shadow-xl group relative h-64 transition-all duration-300">
                    <img src="{{ asset('images/store-banner.jpg') }}" alt="Gedung MEOW Pet Shop Purwokerto" class="w-full h-full object-cover group-hover:scale-110 transition-transform duration-700 ease-out">
                    <div class="absolute inset-0 bg-gradient-to-t from-black/75 via-black/20 to-transparent flex items-end p-4">
                        <div class="transform group-hover:-translate-y-1 transition-transform duration-300">
                            <p class="text-xs font-bold text-white">Tampak Depan & Parkir</p>
                            <p class="text-[11px] text-stone-200">Jl. Jatiwinangun No. 27, Purwokerto Lor</p>
                        </div>
                    </div>
                </div>

                <div class="reveal-on-scroll reveal-delay-2 hover-lift rounded-2xl overflow-hidden border border-stone-200 shadow-xs hover:border-orange-300 hover:shadow-xl group relative h-64 transition-all duration-300">
                    <img src="{{ asset('images/store-interior.jpg') }}" alt="Toko Pet Food Lengkap" class="w-full h-full object-cover group-hover:scale-110 transition-transform duration-700 ease-out">
                    <div class="absolute inset-0 bg-gradient-to-t from-black/75 via-black/20 to-transparent flex items-end p-4">
                        <div class="transform group-hover:-translate-y-1 transition-transform duration-300">
                            <p class="text-xs font-bold text-white">Supermarket Pakan & Aksesoris</p>
                            <p class="text-[11px] text-stone-200">Koleksi brand terlengkap</p>
                        </div>
                    </div>
                </div>

                <div class="reveal-on-scroll reveal-delay-3 hover-lift rounded-2xl overflow-hidden border border-stone-200 shadow-xs hover:border-orange-300 hover:shadow-xl group relative h-64 transition-all duration-300">
                    <img src="{{ asset('images/vet-examination.jpg') }}" alt="Ruang Dokter Hewan" class="w-full h-full object-cover group-hover:scale-110 transition-transform duration-700 ease-out">
                    <div class="absolute inset-0 bg-gradient-to-t from-black/75 via-black/20 to-transparent flex items-end p-4">
                        <div class="transform group-hover:-translate-y-1 transition-transform duration-300">
                            <p class="text-xs font-bold text-white">Ruang Klinik & Konsultasi</p>
                            <p class="text-[11px] text-stone-200">Steril & berstandar medis</p>
                        </div>
                    </div>
                </div>

                <div class="reveal-on-scroll reveal-delay-4 hover-lift rounded-2xl overflow-hidden border border-stone-200 shadow-xs hover:border-orange-300 hover:shadow-xl group relative h-64 transition-all duration-300">
                    <img src="{{ asset('images/boarding-facility.jpg') }}" alt="Pet Hotel AC Penitipan" class="w-full h-full object-cover group-hover:scale-110 transition-transform duration-700 ease-out">
                    <div class="absolute inset-0 bg-gradient-to-t from-black/75 via-black/20 to-transparent flex items-end p-4">
                        <div class="transform group-hover:-translate-y-1 transition-transform duration-300">
                            <p class="text-xs font-bold text-white">Hotel Penitipan Hewan AC</p>
                            <p class="text-[11px] text-stone-200">Kamera pantau & steril harian</p>
                        </div>
                    </div>
                </div>

            </div>
        </div>
    </section>

    <!-- Bottom CTA Banner -->
    <section class="py-16 bg-gradient-to-r from-orange-500 via-[#f97316] to-amber-600 text-white">
        <div class="max-w-5xl mx-auto px-4 sm:px-6 lg:px-8 text-center space-y-6 reveal-on-scroll">
            <h2 class="text-3xl sm:text-4xl font-extrabold tracking-tight">
                Siap Memanjakan Anabul Anda Hari Ini?
            </h2>
            <p class="text-orange-100 text-sm sm:text-base max-w-2xl mx-auto leading-relaxed">
                Kunjungi toko kami di Jl. Jatiwinangun No. 27, Purwokerto Lor atau hubungi tim customer service kami untuk konsultasi kesehatan hewan, reservasi grooming, dan delivery pakan langsung.
            </p>
            <div class="flex flex-col sm:flex-row items-center justify-center gap-4 pt-2">
                <a href="https://wa.me/628112688848?text=Halo%20MEOW%20Pet%20Shop%20Purwokerto,%20saya%20ingin%20tanya%20layanan"
                   target="_blank"
                   class="inline-flex items-center gap-2 px-8 py-3.5 rounded-full bg-white hover:bg-stone-100 text-stone-900 font-extrabold text-sm shadow-xl hover:shadow-2xl hover:-translate-y-0.5 active:translate-y-0 active:scale-95 transition-all duration-300">
                    <i data-lucide="message-circle" class="w-5 h-5 text-[#f97316]"></i>
                    <span>Hubungi WhatsApp Kami</span>
                </a>
                <a href="{{ route('location') }}"
                   class="inline-flex items-center gap-2 px-8 py-3.5 rounded-full bg-orange-700/50 hover:bg-orange-700/80 text-white font-bold text-sm border border-white/30 backdrop-blur-xs hover:shadow-xl hover:-translate-y-0.5 active:translate-y-0 transition-all duration-300">
                    <i data-lucide="map-pin" class="w-4 h-4"></i>
                    <span>Lihat Lokasi & Jam Buka</span>
                </a>
            </div>
        </div>
    </section>

@endsection

@push('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function () {
        if (window.createLucideIcons) {
            window.createLucideIcons();
        }

        // Minimalist Scroll-Reveal Animations with IntersectionObserver
        const revealElements = document.querySelectorAll('.reveal-on-scroll');
        if (revealElements.length > 0) {
            if ('IntersectionObserver' in window) {
                const revealObserver = new IntersectionObserver((entries, observer) => {
                    entries.forEach(entry => {
                        if (entry.isIntersecting) {
                            entry.target.classList.add('is-revealed');
                            observer.unobserve(entry.target);
                        }
                    });
                }, {
                    root: null,
                    rootMargin: '0px 0px -40px 0px',
                    threshold: 0.08
                });

                revealElements.forEach(el => {
                    const rect = el.getBoundingClientRect();
                    if (rect.top < window.innerHeight && rect.bottom > 0) {
                        el.classList.add('is-revealed');
                    } else {
                        revealObserver.observe(el);
                    }
                });
            } else {
                revealElements.forEach(el => el.classList.add('is-revealed'));
            }
        }

        // Smooth Animated Number Counters for Stats
        const counterElements = document.querySelectorAll('.stat-counter');
        if (counterElements.length > 0) {
            const animateCounter = (el) => {
                const target = parseInt(el.getAttribute('data-target'), 10);
                const suffix = el.getAttribute('data-suffix') || '';
                const duration = 1600; // ms
                const startTime = performance.now();

                const updateCount = (currentTime) => {
                    const elapsed = currentTime - startTime;
                    const progress = Math.min(elapsed / duration, 1);
                    // Ease-out exponential formula for polished feel
                    const easeOutProgress = progress === 1 ? 1 : 1 - Math.pow(2, -10 * progress);
                    const currentVal = Math.floor(easeOutProgress * target);

                    // Indonesian number formatting (e.g. 2.500)
                    el.textContent = currentVal.toLocaleString('id-ID') + suffix;

                    if (progress < 1) {
                        requestAnimationFrame(updateCount);
                    } else {
                        el.textContent = target.toLocaleString('id-ID') + suffix;
                    }
                };

                requestAnimationFrame(updateCount);
            };

            if ('IntersectionObserver' in window) {
                const counterObserver = new IntersectionObserver((entries, observer) => {
                    entries.forEach(entry => {
                        if (entry.isIntersecting) {
                            animateCounter(entry.target);
                            counterObserver.unobserve(entry.target);
                        }
                    });
                }, { threshold: 0.25 });

                counterElements.forEach(el => counterObserver.observe(el));
            } else {
                counterElements.forEach(el => {
                    const target = parseInt(el.getAttribute('data-target'), 10);
                    const suffix = el.getAttribute('data-suffix') || '';
                    el.textContent = target.toLocaleString('id-ID') + suffix;
                });
            }
        }
    });
</script>
@endpush
