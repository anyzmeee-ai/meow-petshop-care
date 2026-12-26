<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="h-full bg-white">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>Daftar Akun Pelanggan | MEOW Pet Shop n Care</title>
    <meta name="description" content="Daftar akun pelanggan baru di MEOW Pet Shop n Care untuk kemudahan belanja produk anabul, booking salon grooming, jadwal antar-jemput, dan konsultasi dokter hewan.">

    <!-- Favicon -->
    <link rel="icon" type="image/x-icon" href="{{ asset('favicon.ico') }}?v=3">
    <link rel="icon" type="image/png" sizes="32x32" href="{{ asset('images/favicon.png') }}?v=3">
    <link rel="apple-touch-icon" href="{{ asset('apple-touch-icon.png') }}?v=3">

    <!-- Google Fonts: Plus Jakarta Sans & Inter from Bunny CDN -->
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=plus-jakarta-sans:400,500,600,700,800|inter:400,500,600,700" rel="stylesheet" />

    <!-- Vite Assets -->
    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <!-- Mascot Animation & Interactive Covering Eyes Styles -->
    <style>
        /* =========================================================
           CAT MASCOT & IDLE / INTERACTIVE ANIMATIONS
           ========================================================= */
        .mascot-wrapper {
            position: relative;
            width: 210px;
            height: 184px;
            user-select: none;
            cursor: pointer;
            transition: transform 0.3s ease;
        }
        .mascot-wrapper:hover {
            transform: scale(1.03);
        }

        @media (max-width: 1023px) {
            .mascot-wrapper {
                width: 96px;
                height: 84px;
            }
        }

        /* Mascot Head Breathing / Idle Float */
        @keyframes mascotFloat {
            0%, 100% {
                transform: translateY(0);
            }
            50% {
                transform: translateY(-4px);
            }
        }

        /* Mascot Ears Gentle Twitch */
        @keyframes mascotLeftEarTwitch {
            0%, 86%, 100% {
                transform: rotate(0deg);
            }
            89% {
                transform: rotate(-6deg);
            }
            93% {
                transform: rotate(3deg);
            }
            96% {
                transform: rotate(-2deg);
            }
        }

        @keyframes mascotRightEarTwitch {
            0%, 86%, 100% {
                transform: rotate(0deg);
            }
            88% {
                transform: rotate(6deg);
            }
            92% {
                transform: rotate(-3deg);
            }
            95% {
                transform: rotate(2deg);
            }
        }

        /* Mascot Eye Blink */
        @keyframes mascotBlink {
            0%, 93%, 100% {
                transform: scaleY(1);
            }
            96% {
                transform: scaleY(0.12);
            }
        }

        /* Mascot Energy Sparks Pulse */
        @keyframes mascotSparksPulse {
            0%, 100% {
                opacity: 0.8;
                transform: scale(0.96);
            }
            50% {
                opacity: 1;
                transform: scale(1.08);
            }
        }

        .anim-mascot-head {
            animation: mascotFloat 3.8s ease-in-out infinite;
            transform-origin: center bottom;
        }

        .anim-mascot-ear-left {
            transform-origin: 55px 65px;
            animation: mascotLeftEarTwitch 6.5s ease-in-out infinite;
        }

        .anim-mascot-ear-right {
            transform-origin: 185px 65px;
            animation: mascotRightEarTwitch 6.5s ease-in-out infinite 0.4s;
        }

        .anim-mascot-eye {
            transform-origin: center;
            animation: mascotBlink 4.2s ease-in-out infinite;
        }

        .anim-mascot-sparks {
            transform-origin: center;
            animation: mascotSparksPulse 2.6s ease-in-out infinite;
        }

        /* Paws Base & Transitions */
        .mascot-paw {
            transition: transform 0.42s cubic-bezier(0.34, 1.56, 0.64, 1), filter 0.3s ease;
            transform-box: fill-box;
            transform-origin: center center;
            will-change: transform;
        }

        /* =========================================================
           COVERING EYES STATE (Triggered on Password Unhide)
           ========================================================= */
        .mascot-wrapper.covering-eyes #mascot-paw-left {
            /* Moves from resting edge directly over the left eye (cx=82, cy=110) */
            transform: translate(4px, -72px) rotate(6deg) scale(1.22);
            filter: drop-shadow(0 6px 10px rgba(0, 0, 0, 0.45));
        }

        .mascot-wrapper.covering-eyes #mascot-paw-right {
            /* Moves from resting edge directly over the right eye (cx=158, cy=110) */
            transform: translate(-4px, -72px) rotate(-6deg) scale(1.22);
            filter: drop-shadow(0 6px 10px rgba(0, 0, 0, 0.45));
        }

        /* Eyes smoothly hide under paws when covered */
        .mascot-wrapper.covering-eyes .anim-mascot-eye {
            opacity: 0;
            transition: opacity 0.15s ease-in-out;
            animation: none;
        }

        .mascot-squint-eyes {
            display: none;
        }

        /* Cheeks blush remains completely static and never shifts */
        .mascot-blush {
            transform: none !important;
        }
    </style>
</head>
<body class="h-full bg-white text-[#131b2e] font-sans antialiased selection:bg-orange-500 selection:text-white">

    <div class="min-h-screen lg:h-screen lg:max-h-screen flex flex-col lg:flex-row overflow-y-auto lg:overflow-hidden">
        
        <!-- ========================================== -->
        <!-- SISI KIRI / HEADER MOBILE: Branding Oren   -->
        <!-- ========================================== -->
        <div class="flex lg:w-1/2 relative bg-gradient-to-br from-[#f97316] via-[#ea580c] to-[#c2410c] flex-col justify-between px-4 pt-3 pb-4 lg:p-8 xl:p-10 rounded-b-[2rem] shadow-md lg:rounded-none lg:shadow-none shrink-0 overflow-hidden select-none">
            
            <!-- Subtle Decorative Ambient Light for Rich Aesthetics -->
            <div class="absolute -top-16 -right-16 w-56 h-56 lg:-top-24 lg:-right-24 lg:w-96 lg:h-96 bg-white/10 rounded-full blur-3xl pointer-events-none"></div>
            <div class="absolute -bottom-16 -left-16 w-56 h-56 lg:-bottom-24 lg:-left-24 lg:w-96 lg:h-96 bg-black/15 rounded-full blur-3xl pointer-events-none"></div>
            <div class="absolute inset-0 bg-[radial-gradient(ellipse_at_center,_var(--tw-gradient-stops))] from-white/10 via-transparent to-black/10 pointer-events-none"></div>

            <!-- Mobile Top Back Link -->
            <div class="relative z-10 flex items-center justify-start lg:hidden mb-1">
                <a href="{{ route('home') }}"
                   class="inline-flex items-center gap-1.5 text-xs font-bold text-white bg-white/15 hover:bg-white/25 border border-white/20 rounded-full px-3 py-1.5 backdrop-blur-xs transition-colors">
                    <i data-lucide="arrow-left" class="w-3.5 h-3.5"></i>
                    <span>Beranda</span>
                </a>
            </div>

            <!-- Top Spacer for Visual Balance (Desktop) -->
            <div class="hidden lg:block h-4"></div>

            <!-- Centered Branding Content -->
            <div class="relative z-10 flex flex-col items-center text-center max-w-sm w-full mx-auto px-4 my-auto">
                
                <!-- Animated MEOW Mascot Brand -->
                <div class="flex flex-col items-center select-none cursor-pointer group" onclick="toggleMascotPeeking()" title="Klik maskot untuk melihat aksinya!">
                    <div id="mascot-wrapper" class="mascot-wrapper">
                        <svg viewBox="0 0 240 210" style="width: 100%; height: 100%; overflow: visible;" xmlns="http://www.w3.org/2000/svg">
                            
                            <!-- Soft Bright Excitement Sparks (Visible on Orange) -->
                            <g class="anim-mascot-sparks" stroke="#fef08a" stroke-width="4.2" stroke-linecap="round">
                                <!-- Left Sparks -->
                                <line x1="32" y1="46" x2="18" y2="38" />
                                <line x1="46" y1="28" x2="34" y2="14" />
                                <!-- Right Sparks -->
                                <line x1="194" y1="28" x2="206" y2="14" />
                                <line x1="208" y1="46" x2="222" y2="38" />
                            </g>

                            <!-- Mascot Head Group (Breathing & Blinking) -->
                            <g class="anim-mascot-head">
                                
                                <!-- Left Ear (White with Coral Pink Inner) -->
                                <g class="anim-mascot-ear-left">
                                    <path d="M 45 78 C 34 54 32 32 38 22 C 48 24 68 42 80 58 Z" 
                                          fill="#ffffff" 
                                          stroke="#231815" 
                                          stroke-width="2.8" 
                                          stroke-linejoin="round" />
                                    <path d="M 47 70 C 40 50 39 36 43 28 C 50 30 63 43 72 55 Z" 
                                          fill="#ffa8b8" />
                                </g>

                                <!-- Right Ear (Dark Chocolate with Coral Pink Inner) -->
                                <g class="anim-mascot-ear-right">
                                    <path d="M 195 78 C 206 54 208 32 202 22 C 192 24 172 42 160 58 Z" 
                                          fill="#36211d" 
                                          stroke="#231815" 
                                          stroke-width="2.8" 
                                          stroke-linejoin="round" />
                                    <path d="M 193 70 C 200 50 201 36 197 28 C 190 30 177 43 168 55 Z" 
                                          fill="#ffa8b8" />
                                </g>

                                <!-- White Chubby Cat Head Base -->
                                <path d="M 82 55 C 98 48 142 48 158 55 C 190 62 216 88 216 122 C 216 156 186 174 120 174 C 54 174 24 156 24 122 C 24 88 50 62 82 55 Z" 
                                      fill="#ffffff" 
                                      stroke="#231815" 
                                      stroke-width="2.8" 
                                      stroke-linejoin="round" />

                                <!-- Dark Chocolate Face Patch on Right Forehead & Ear Base -->
                                <path d="M 126 50 C 145 50 158 55 160 58 C 190 62 216 88 216 122 C 216 145 198 165 168 172 C 138 172 130 138 146 104 C 154 88 138 66 126 50 Z" 
                                      fill="#36211d" />

                                <!-- Rosy Cheeks Blush -->
                                <ellipse cx="60" cy="128" rx="11" ry="7" fill="#ffb4c2" opacity="0.75" class="mascot-blush" />
                                <ellipse cx="180" cy="128" rx="11" ry="7" fill="#ffb4c2" opacity="0.75" class="mascot-blush" />

                                <!-- Whiskers Left (3 Dark Strokes) -->
                                <g stroke="#231815" stroke-width="2.5" stroke-linecap="round">
                                    <line x1="48" y1="118" x2="20" y2="116" />
                                    <line x1="48" y1="126" x2="22" y2="132" />
                                    <line x1="50" y1="134" x2="26" y2="144" />
                                </g>

                                <!-- Whiskers Right (3 Dark Strokes) -->
                                <g stroke="#231815" stroke-width="2.5" stroke-linecap="round">
                                    <line x1="192" y1="118" x2="220" y2="116" />
                                    <line x1="192" y1="126" x2="218" y2="132" />
                                    <line x1="190" y1="134" x2="214" y2="144" />
                                </g>

                                <!-- NORMAL OPEN EYES (With Natural Blink) -->
                                <g class="anim-mascot-eye">
                                    <!-- Left Eye -->
                                    <circle cx="82" cy="110" r="9" fill="#231815" />
                                    <circle cx="79.5" cy="107" r="3.2" fill="#ffffff" />

                                    <!-- Right Eye (With White Outline for Crisp Contrast on Dark Fur) -->
                                    <circle cx="158" cy="110" r="11" fill="#ffffff" />
                                    <circle cx="158" cy="110" r="9" fill="#231815" />
                                    <circle cx="155.5" cy="107" r="3.2" fill="#ffffff" />
                                </g>

                                <!-- Cute Dark Nose -->
                                <path d="M 115 116 C 117 114 123 114 125 116 C 126 120 121 124 120 124 C 119 124 114 120 115 116 Z" 
                                      fill="#231815" />

                                <!-- Cat ':3' Smile Mouth -->
                                <g stroke="#231815" stroke-width="2.5" stroke-linecap="round" fill="none">
                                    <path d="M 120 124 C 120 130 113 130 108 126" />
                                    <path d="M 120 124 C 120 130 127 130 132 126" />
                                </g>

                            </g> <!-- End Mascot Head Group -->

                            <!-- Horizontal Ledge Bar for resting paws -->
                            <line x1="16" y1="202" x2="224" y2="202" stroke="#231815" stroke-width="4.5" stroke-linecap="round" />

                            <!-- Mascot Paws -->
                            <!-- Left Paw -->
                            <g id="mascot-paw-left" class="mascot-paw">
                                <path d="M 62 200 C 58 178 67 162 78 162 C 89 162 98 178 94 200 C 94 206 62 206 62 200 Z" 
                                      fill="#ffffff" 
                                      stroke="#231815" 
                                      stroke-width="2.6" 
                                      stroke-linejoin="round" />
                                <!-- Pink Heart/Bean Pad -->
                                <path d="M 71 188 C 69 181 77 178 85 188 C 85 195 71 195 71 188 Z" 
                                      fill="#ffa8b8" />
                                <!-- 3 Pink Toe Beans -->
                                <ellipse cx="69" cy="173" rx="2.8" ry="3.8" fill="#ffa8b8" transform="rotate(-12 69 173)" />
                                <ellipse cx="78" cy="169" rx="2.8" ry="3.8" fill="#ffa8b8" />
                                <ellipse cx="87" cy="173" rx="2.8" ry="3.8" fill="#ffa8b8" transform="rotate(12 87 173)" />
                            </g>

                            <!-- Right Paw -->
                            <g id="mascot-paw-right" class="mascot-paw">
                                <path d="M 146 200 C 142 178 151 162 162 162 C 173 162 182 178 178 200 C 178 206 146 206 146 200 Z" 
                                      fill="#ffffff" 
                                      stroke="#231815" 
                                      stroke-width="2.6" 
                                      stroke-linejoin="round" />
                                <!-- Pink Heart/Bean Pad -->
                                <path d="M 155 188 C 153 181 161 178 169 188 C 169 195 155 195 155 188 Z" 
                                      fill="#ffa8b8" />
                                <!-- 3 Pink Toe Beans -->
                                <ellipse cx="153" cy="173" rx="2.8" ry="3.8" fill="#ffa8b8" transform="rotate(-12 153 173)" />
                                <ellipse cx="162" cy="169" rx="2.8" ry="3.8" fill="#ffa8b8" />
                                <ellipse cx="171" cy="173" rx="2.8" ry="3.8" fill="#ffa8b8" transform="rotate(12 171 173)" />
                            </g>

                        </svg>
                    </div>

                    <!-- MEOW Brand Text Underneath Ledge -->
                    <img src="{{ asset('images/logo-text-only.png') }}" 
                         alt="MEOW Pet Shop n Care" 
                         class="w-24 sm:w-28 lg:w-44 xl:w-52 h-auto object-contain mt-0.5 lg:mt-1 drop-shadow-xs">
                </div>

                <!-- Slogan Pendukung MEOW Pet Shop (Desktop) -->
                <div class="hidden lg:flex mt-4 flex-col items-center text-center max-w-xs sm:max-w-sm">
                    <h2 class="text-lg sm:text-xl xl:text-2xl font-extrabold text-white tracking-tight drop-shadow-sm leading-snug">
                        Tempat Terbaik untuk si Kesayangan
                    </h2>
                    <p class="text-xs text-orange-100/85 font-medium mt-1">
                        Lengkap &amp; Terpercaya untuk Semua Kebutuhan Anabul
                    </p>
                </div>


            </div>

            <!-- Footer Note: Copyright Sisi Kiri (Panel Oranye, Desktop) -->
            <div class="hidden lg:block relative z-10 text-center text-xs text-orange-100/75 font-medium py-1">
                &copy; {{ date('Y') }} MEOW Pet Shop n Care
            </div>

        </div>

        <!-- ========================================== -->
        <!-- SISI KANAN: Formulir Registrasi Akun       -->
        <!-- ========================================== -->
        <div class="w-full lg:w-1/2 flex-1 lg:flex-none flex flex-col justify-between px-5 py-5 sm:p-6 lg:p-7 xl:p-8 bg-white lg:overflow-y-auto">
            
            <!-- Top Navigation: Back to Home (Desktop) -->
            <div class="hidden lg:flex items-center justify-between shrink-0">
                <a href="{{ route('home') }}" 
                   class="inline-flex items-center gap-1.5 text-xs font-bold text-stone-600 hover:text-[#f97316] transition-colors px-2.5 py-1 -ml-2 rounded-full hover:bg-orange-50">
                    <i data-lucide="arrow-left" class="w-3.5 h-3.5"></i>
                    <span>Kembali ke Beranda</span>
                </a>
            </div>

            <!-- Form Wrapper -->
            <div class="max-w-md w-full mx-auto my-auto py-1 sm:py-2">
                
                <!-- Heading -->
                <div class="space-y-1 mb-4 sm:mb-5">
                    <h1 class="text-2xl sm:text-3xl font-extrabold text-[#131b2e] tracking-tight">
                        Daftar Akun Baru
                    </h1>
                    <p class="text-stone-500 text-xs sm:text-sm leading-relaxed">
                        Lengkapi 4 data di bawah ini untuk mulai belanja produk, pesan grooming, dan konsultasi anabul.
                    </p>
                </div>

                <!-- Flash Status Notification if redirected -->
                @if (session('status'))
                    <div class="mb-4 p-3 rounded-xl bg-green-50 border border-green-200 text-green-800 text-xs flex items-center gap-2">
                        <i data-lucide="check-circle" class="w-4 h-4 text-green-600 shrink-0"></i>
                        <span>{{ session('status') }}</span>
                    </div>
                @endif

                @if ($errors->any())
                    <div role="alert" class="mb-4 p-3 rounded-xl bg-rose-50 border border-rose-200 text-rose-800 text-xs space-y-1">
                        <div class="flex items-center gap-2 font-bold text-rose-900">
                            <i data-lucide="alert-circle" class="w-4 h-4 text-rose-600 shrink-0"></i>
                            <span>Pendaftaran belum berhasil. Periksa data berikut:</span>
                        </div>
                        <ul class="list-disc list-inside pl-6 space-y-0.5">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <!-- Register Form -->
                <form action="{{ route('register.post') }}" method="POST" class="space-y-3 sm:space-y-3.5" id="register-form">
                    @csrf

                    <!-- 1. Nama Lengkap -->
                    <div class="space-y-1">
                        <label for="name" class="block text-xs font-bold text-[#131b2e]">
                            Nama Lengkap
                        </label>
                        <div class="relative rounded-xl shadow-xs">
                            <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none text-stone-400">
                                <i data-lucide="user" class="w-4 h-4"></i>
                            </div>
                            <input type="text" 
                                   id="name" 
                                   name="name" 
                                   value="{{ old('name') }}"
                                   required 
                                   autocomplete="name"
                                   placeholder="Contoh: Budi Santoso" 
                                   class="w-full pl-9.5 pr-4 py-2.5 rounded-xl border {{ $errors->has('name') ? 'border-rose-400 bg-rose-50/40' : 'border-stone-200 bg-stone-50/70' }} text-base sm:text-sm text-[#131b2e] placeholder:text-stone-400 focus:outline-none focus:ring-2 focus:ring-[#f97316] focus:border-transparent focus:bg-white transition-all">
                        </div>
                        @error('name')
                            <p class="text-[11px] font-medium text-rose-600 mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- 2. Nomor WhatsApp / Telepon -->
                    <div class="space-y-1">
                        <label for="phone" class="block text-xs font-bold text-[#131b2e]">
                            Nomor WhatsApp / HP
                        </label>
                        <div class="relative rounded-xl shadow-xs">
                            <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none text-stone-400">
                                <i data-lucide="phone" class="w-4 h-4"></i>
                            </div>
                            <input type="tel" 
                                   id="phone" 
                                   name="phone" 
                                   value="{{ old('phone') }}"
                                   required 
                                   autocomplete="tel"
                                   placeholder="0812-3456-7890" 
                                   class="w-full pl-9.5 pr-4 py-2.5 rounded-xl border {{ $errors->has('phone') ? 'border-rose-400 bg-rose-50/40' : 'border-stone-200 bg-stone-50/70' }} text-base sm:text-sm text-[#131b2e] placeholder:text-stone-400 focus:outline-none focus:ring-2 focus:ring-[#f97316] focus:border-transparent focus:bg-white transition-all">
                        </div>
                        @error('phone')
                            <p class="text-[11px] font-medium text-rose-600 mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- 3. Alamat Email -->
                    <div class="space-y-1">
                        <label for="email" class="block text-xs font-bold text-[#131b2e]">
                            Alamat Email
                        </label>
                        <div class="relative rounded-xl shadow-xs">
                            <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none text-stone-400">
                                <i data-lucide="mail" class="w-4 h-4"></i>
                            </div>
                            <input type="email" 
                                   id="email" 
                                   name="email" 
                                   value="{{ old('email') }}"
                                   required 
                                   autocomplete="email"
                                   placeholder="nama@email.com" 
                                   class="w-full pl-9.5 pr-4 py-2.5 rounded-xl border {{ $errors->has('email') ? 'border-rose-400 bg-rose-50/40' : 'border-stone-200 bg-stone-50/70' }} text-base sm:text-sm text-[#131b2e] placeholder:text-stone-400 focus:outline-none focus:ring-2 focus:ring-[#f97316] focus:border-transparent focus:bg-white transition-all">
                        </div>
                        @error('email')
                            <p class="text-[11px] font-medium text-rose-600 mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- 4. Kata Sandi & Konfirmasi Sandi (Grid 2 Kolom untuk menghemat tinggi layar) -->
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-2.5 sm:gap-3">
                        <!-- Password Field -->
                        <div class="space-y-1">
                            <label for="password" class="block text-xs font-bold text-[#131b2e]">
                                Kata Sandi
                            </label>
                            <div class="relative rounded-xl shadow-xs">
                                <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none text-stone-400">
                                    <i data-lucide="lock" class="w-4 h-4"></i>
                                </div>
                                <input type="password" 
                                       id="password" 
                                       name="password" 
                                       required 
                                       autocomplete="new-password"
                                       placeholder="Minimal 8 karakter" 
                                       class="w-full pl-9.5 pr-9 py-2.5 rounded-xl border {{ $errors->has('password') ? 'border-rose-400 bg-rose-50/40' : 'border-stone-200 bg-stone-50/70' }} text-base sm:text-sm text-[#131b2e] placeholder:text-stone-400 focus:outline-none focus:ring-2 focus:ring-[#f97316] focus:border-transparent focus:bg-white transition-all">
                                
                                <button type="button" 
                                        id="toggle-password-btn" 
                                        class="absolute inset-y-0 right-0 pr-2.5 flex items-center text-stone-400 hover:text-stone-700 transition-colors focus:outline-none"
                                        aria-label="Lihat kata sandi">
                                    <i data-lucide="eye" id="password-eye-icon" class="w-4 h-4"></i>
                                </button>
                            </div>
                            @error('password')
                                <p class="text-[11px] font-medium text-rose-600 mt-1">{{ $message }}</p>
                            @enderror
                        </div>

                        <!-- Confirm Password Field -->
                        <div class="space-y-1">
                            <label for="password_confirmation" class="block text-xs font-bold text-[#131b2e]">
                                Ulangi Sandi
                            </label>
                            <div class="relative rounded-xl shadow-xs">
                                <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none text-stone-400">
                                    <i data-lucide="shield-check" class="w-4 h-4"></i>
                                </div>
                                <input type="password" 
                                       id="password_confirmation" 
                                       name="password_confirmation" 
                                       required 
                                       autocomplete="new-password"
                                       placeholder="Ulangi kata sandi" 
                                       class="w-full pl-9.5 pr-9 py-2.5 rounded-xl border border-stone-200 bg-stone-50/70 text-base sm:text-sm text-[#131b2e] placeholder:text-stone-400 focus:outline-none focus:ring-2 focus:ring-[#f97316] focus:border-transparent focus:bg-white transition-all">
                                
                                <button type="button" 
                                        id="toggle-password-confirm-btn" 
                                        class="absolute inset-y-0 right-0 pr-2.5 flex items-center text-stone-400 hover:text-stone-700 transition-colors focus:outline-none"
                                        aria-label="Lihat konfirmasi kata sandi">
                                    <i data-lucide="eye" id="password-confirm-eye-icon" class="w-4 h-4"></i>
                                </button>
                            </div>
                        </div>
                    </div>

                    <!-- Syarat & Ketentuan -->
                    <div class="pt-0.5">
                        <label class="flex items-start gap-2 cursor-pointer select-none">
                            <input type="checkbox" 
                                   name="terms" 
                                   id="terms" 
                                   {{ old('terms') ? 'checked' : '' }}
                                   required
                                   class="mt-0.5 w-3.5 h-3.5 rounded text-[#f97316] border-stone-300 focus:ring-[#f97316] focus:ring-offset-0 cursor-pointer accent-[#f97316]">
                            <span class="text-[11px] sm:text-xs text-stone-600 leading-snug">
                                Saya menyetujui <span class="text-[#f97316] font-semibold">Ketentuan Layanan</span> dan <span class="text-[#f97316] font-semibold">Kebijakan Privasi</span> MEOW Pet Shop.
                            </span>
                        </label>
                    </div>

                    <!-- Submit Button -->
                    <div class="pt-1.5">
                        <button type="submit" 
                                id="register-submit-btn"
                                class="w-full inline-flex items-center justify-center gap-2 px-5 py-2.5 sm:py-3 rounded-xl bg-[#f97316] hover:bg-[#ea580c] active:scale-[0.99] text-white font-bold text-sm shadow-md shadow-orange-500/20 transition-all duration-200 cursor-pointer">
                            <span>Daftar Akun Sekarang</span>
                            <i data-lucide="arrow-right" class="w-4 h-4"></i>
                        </button>
                    </div>

                    <!-- Divider -->
                    <div class="relative flex items-center justify-center my-3 pt-1">
                        <div class="w-full border-t border-stone-200"></div>
                        <span class="absolute px-3 bg-white text-[11px] font-medium text-stone-400">
                            atau daftar dengan
                        </span>
                    </div>

                    <!-- Google OAuth Button -->
                    <a href="{{ route('google.login') }}" 
                       class="w-full inline-flex items-center justify-center gap-2.5 px-4 py-2.5 sm:py-3 rounded-xl border border-stone-200 hover:border-stone-300 bg-white hover:bg-stone-50 active:scale-[0.99] text-xs sm:text-sm font-semibold text-stone-700 transition-all cursor-pointer shadow-xs hover:shadow-sm">
                        <svg class="w-4 h-4 sm:w-4.5 sm:h-4.5 shrink-0" viewBox="0 0 24 24">
                            <path fill="#4285F4" d="M22.56 12.25c0-.78-.07-1.53-.2-2.25H12v4.26h5.92c-.26 1.37-1.04 2.53-2.21 3.31v2.77h3.57c2.08-1.92 3.28-4.74 3.28-8.09z" />
                            <path fill="#34A853" d="M12 23c2.97 0 5.46-.98 7.28-2.66l-3.57-2.77c-.98.66-2.23 1.06-3.71 1.06-2.86 0-5.29-1.93-6.16-4.53H2.18v2.84C3.99 20.53 7.7 23 12 23z" />
                            <path fill="#FBBC05" d="M5.84 14.09c-.22-.66-.35-1.36-.35-2.09s.13-1.43.35-2.09V7.06H2.18C1.43 8.55 1 10.22 1 12s.43 3.45 1.18 4.94l2.85-2.22.81-.63z" />
                            <path fill="#EA4335" d="M12 5.38c1.62 0 3.06.56 4.21 1.64l3.15-3.15C17.45 2.09 14.97 1 12 1 7.7 1 3.99 3.47 2.18 7.06l3.66 2.84c.87-2.6 3.3-4.52 6.16-4.52z" />
                        </svg>
                        <span>Daftar dengan Google</span>
                    </a>

                </form>

                <!-- Login Call to Action -->
                <div class="mt-3.5 sm:mt-4 text-center">
                    <p class="text-xs text-stone-600">
                        Sudah punya akun pelanggan? 
                        <a href="{{ route('login') }}" 
                           class="font-bold text-[#f97316] hover:text-[#ea580c] hover:underline transition-colors ml-1">
                            Masuk di Sini
                        </a>
                    </p>
                </div>

            </div>

            <!-- Footer Note: Copyright (Mobile Only) -->
            <div class="lg:hidden mt-auto pt-4 border-t border-stone-100 flex items-center justify-center text-center w-full text-xs text-stone-400">
                <span>&copy; {{ date('Y') }} MEOW Pet Shop n Care</span>
            </div>

        </div>

    </div>

    <!-- Client-Side Interactive Scripts -->
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            // Re-render Lucide icons if available
            if (window.createLucideIcons) {
                window.createLucideIcons();
            }

            const mascotWrapper = document.getElementById('mascot-wrapper');

            // Interactive Show/Hide Password & Mascot Paws Covering Eyes
            function updateMascotCoveringState() {
                const isPassVisible = passwordInput && passwordInput.getAttribute('type') === 'text';
                const isConfirmVisible = confirmInput && confirmInput.getAttribute('type') === 'text';

                if (mascotWrapper) {
                    if (isPassVisible || isConfirmVisible) {
                        mascotWrapper.classList.add('covering-eyes');
                    } else {
                        mascotWrapper.classList.remove('covering-eyes');
                    }
                }
            }

            // Toggle Main Password Visibility
            const togglePasswordBtn = document.getElementById('toggle-password-btn');
            const passwordInput = document.getElementById('password');
            const passwordEyeIcon = document.getElementById('password-eye-icon');

            if (togglePasswordBtn && passwordInput) {
                togglePasswordBtn.addEventListener('click', function () {
                    const isPassword = passwordInput.getAttribute('type') === 'password';
                    passwordInput.setAttribute('type', isPassword ? 'text' : 'password');

                    if (passwordEyeIcon) {
                        passwordEyeIcon.setAttribute('data-lucide', isPassword ? 'eye-off' : 'eye');
                        if (window.createLucideIcons) window.createLucideIcons();
                    }
                    updateMascotCoveringState();
                });
            }

            // Toggle Password Confirmation Visibility
            const toggleConfirmBtn = document.getElementById('toggle-password-confirm-btn');
            const confirmInput = document.getElementById('password_confirmation');
            const confirmEyeIcon = document.getElementById('password-confirm-eye-icon');

            if (toggleConfirmBtn && confirmInput) {
                toggleConfirmBtn.addEventListener('click', function () {
                    const isPassword = confirmInput.getAttribute('type') === 'password';
                    confirmInput.setAttribute('type', isPassword ? 'text' : 'password');

                    if (confirmEyeIcon) {
                        confirmEyeIcon.setAttribute('data-lucide', isPassword ? 'eye-off' : 'eye');
                        if (window.createLucideIcons) window.createLucideIcons();
                    }
                    updateMascotCoveringState();
                });
            }

            // Click Mascot Easter Egg
            if (mascotWrapper) {
                mascotWrapper.addEventListener('click', function () {
                    mascotWrapper.classList.toggle('covering-eyes');
                });
            }

            // Form Submit Loading Feedback
            const registerForm = document.getElementById('register-form');
            if (registerForm) {
                registerForm.addEventListener('submit', function (e) {
                    const submitBtn = document.getElementById('register-submit-btn');
                    if (submitBtn) {
                        submitBtn.innerHTML = `
                            <svg class="animate-spin -ml-1 mr-2 h-4 w-4 text-white inline-block" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
                                <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                                <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                            </svg>
                            <span>Memproses Pendaftaran...</span>
                        `;
                    }
                });
            }
        });

        // Global Helper for Mascot Click
        function toggleMascotPeeking() {
            const mascotWrapper = document.getElementById('mascot-wrapper');
            if (mascotWrapper) {
                mascotWrapper.classList.toggle('covering-eyes');
            }
        }
    </script>
</body>
</html>
