@php
    $siteTitle = get_setting('site_title', 'Berbaris App');
@endphp

<div class="flex min-h-screen flex-col bg-surface">
    {{-- Topbar minimal: seragam dengan bahasa visual landing page tanpa anchor mati --}}
    <header class="sticky top-0 z-30 border-b border-outline-variant/50 bg-white/95 backdrop-blur">
        <div class="container-landing flex items-center justify-between gap-3 py-3.5">
            <a href="{{ url('/') }}" class="flex items-center gap-2.5">
                @if(get_setting('logo_dark'))
                    <img src="{{ Storage::url(get_setting('logo_dark')) }}" alt="{{ $siteTitle }}" class="h-9 w-auto" style="max-height: 36px; object-fit: contain;">
                @else
                    <span class="flex h-9 w-9 items-center justify-center rounded-lg bg-primary text-white shadow-sm">
                        <i class="ti ti-flag-3-filled text-lg"></i>
                    </span>
                    <span class="font-display text-lg font-extrabold tracking-tight text-deep-slate">{{ $siteTitle }}</span>
                @endif
            </a>

            <div class="flex items-center gap-2 sm:gap-3">
                <a href="{{ url('/') }}" class="inline-flex items-center gap-1.5 rounded-md px-2.5 py-2 text-sm font-semibold text-on-surface-variant transition-colors hover:bg-primary/5 hover:text-primary">
                    <i class="ti ti-arrow-left text-base"></i>
                    <span class="hidden sm:inline">Kembali ke Beranda</span>
                </a>
                <a href="{{ route('register.eventner') }}" class="btn-ghost py-2 text-xs sm:text-sm">
                    Daftar Eventner
                </a>
            </div>
        </div>
    </header>

    {{-- Main Split Canvas (terang, selaras hero landing page) --}}
    <main class="flex flex-1 items-center border-b-4 border-secondary px-4 py-10 sm:px-6 lg:py-14">
        <div class="container-landing">
            <div class="grid grid-cols-1 items-center gap-10 lg:grid-cols-12 lg:gap-12">

                {{-- Kolom Kiri: Konteks Brand + Ilustrasi Isometrik Bergerak (Desktop) --}}
                <section class="hidden lg:col-span-6 lg:block">
                    <span class="overline">
                        <span class="h-px w-6 bg-primary"></span>
                        Dasbor Panitia &amp; Eventner
                    </span>
                    <h1 class="mt-3.5 font-display text-4xl font-extrabold leading-[1.08] tracking-tight text-deep-slate xl:text-[44px]">
                        Satu dasbor untuk seluruh hari lomba.
                    </h1>
                    <p class="mt-4 max-w-lg text-base leading-relaxed text-on-surface-variant">
                        Kelola pendaftaran kontingen, daftar ulang QR, barak peserta, penilaian juri di tablet, sampai papan skor langsung dalam satu tempat.
                    </p>

                    {{-- Ilustrasi Isometrik Bergerak (native SVG SMIL): Pusat Kendali & Akses Aman --}}
                    <div class="my-6 max-w-[460px]">
                        <svg viewBox="0 0 520 310" fill="none" xmlns="http://www.w3.org/2000/svg" class="block h-auto w-full overflow-visible" role="img" aria-label="Ilustrasi isometrik dasbor panitia dan akses masuk aman">
                            <defs>
                                <filter id="loginGlow" x="-20%" y="-20%" width="140%" height="160%">
                                    <feGaussianBlur stdDeviation="14"/>
                                </filter>
                                <filter id="loginShadow" x="-12%" y="-12%" width="124%" height="135%">
                                    <feDropShadow dx="0" dy="12" stdDeviation="10" flood-color="#0f172a" flood-opacity="0.11"/>
                                </filter>
                                <filter id="loginPropShadow" x="-20%" y="-20%" width="140%" height="150%">
                                    <feDropShadow dx="0" dy="6" stdDeviation="4" flood-color="#0f172a" flood-opacity="0.14"/>
                                </filter>
                                <linearGradient id="loginBlueTop" x1="60" y1="180" x2="460" y2="265" gradientUnits="userSpaceOnUse">
                                    <stop offset="0%" stop-color="#7dd3fc"/>
                                    <stop offset="55%" stop-color="#38bdf8"/>
                                    <stop offset="100%" stop-color="#0062ff"/>
                                </linearGradient>
                                <linearGradient id="loginBlueSide" x1="60" y1="210" x2="460" y2="290" gradientUnits="userSpaceOnUse">
                                    <stop offset="0%" stop-color="#0284c7"/>
                                    <stop offset="100%" stop-color="#0048be"/>
                                </linearGradient>
                                <linearGradient id="loginDeckTop" x1="70" y1="120" x2="450" y2="245" gradientUnits="userSpaceOnUse">
                                    <stop offset="0%" stop-color="#ffffff"/>
                                    <stop offset="100%" stop-color="#f1f5f9"/>
                                </linearGradient>
                                <linearGradient id="loginDeckSide" x1="70" y1="190" x2="450" y2="255" gradientUnits="userSpaceOnUse">
                                    <stop offset="0%" stop-color="#e2e8f0"/>
                                    <stop offset="50%" stop-color="#cbd5e1"/>
                                    <stop offset="100%" stop-color="#e2e8f0"/>
                                </linearGradient>
                                <linearGradient id="loginShieldGrad" x1="0%" y1="0%" x2="100%" y2="100%">
                                    <stop offset="0%" stop-color="#3b82f6"/>
                                    <stop offset="100%" stop-color="#0052d9"/>
                                </linearGradient>
                                <linearGradient id="loginLimeGrad" x1="0%" y1="0%" x2="100%" y2="100%">
                                    <stop offset="0%" stop-color="#bef264"/>
                                    <stop offset="100%" stop-color="#84cc16"/>
                                </linearGradient>
                            </defs>

                            <ellipse cx="260" cy="272" rx="178" ry="38" fill="#38bdf8" opacity="0.28" filter="url(#loginGlow)">
                                <animate attributeName="rx" values="178;162;178" dur="4.4s" repeatCount="indefinite"/>
                                <animate attributeName="opacity" values="0.3;0.16;0.3" dur="4.4s" repeatCount="indefinite"/>
                            </ellipse>

                            <g>
                                <animateTransform attributeName="transform" type="translate" values="0 0; 0 -9; 0 0" keySplines="0.45 0.05 0.55 0.95; 0.45 0.05 0.55 0.95" calcMode="spline" dur="4.4s" repeatCount="indefinite"/>

                                <path d="M68 202 C58 197 58 188 68 183 L236 99 C252 91 272 91 288 99 L452 181 C462 186 462 195 452 200 L286 283 C270 291 250 291 234 283 Z" fill="url(#loginBlueSide)" transform="translate(0 10)"/>
                                <path d="M68 202 C58 197 58 188 68 183 L236 99 C252 91 272 91 288 99 L452 181 C462 186 462 195 452 200 L286 283 C270 291 250 291 234 283 Z" fill="url(#loginBlueTop)"/>

                                <g filter="url(#loginShadow)">
                                    <path d="M76 168 C66 163 66 154 76 149 L236 69 C252 61 272 61 288 69 L444 147 C454 152 454 161 444 166 L286 245 C270 253 250 253 234 245 Z" fill="url(#loginDeckSide)" transform="translate(0 15)"/>
                                    <path d="M76 168 C66 163 66 154 76 149 L236 69 C252 61 272 61 288 69 L444 147 C454 152 454 161 444 166 L286 245 C270 253 250 253 234 245 Z" fill="url(#loginDeckTop)"/>
                                    <path d="M84 166 L234 241 C250 249 270 249 286 241 L436 166" stroke="#ffffff" stroke-width="1.8" stroke-linecap="round"/>
                                </g>

                                {{-- Layar Dasbor Isometrik --}}
                                <g transform="translate(216 20)" filter="url(#loginPropShadow)">
                                    <rect x="64" y="106" width="8" height="24" rx="3" fill="#334155"/>
                                    <rect x="134" y="141" width="8" height="24" rx="3" fill="#334155"/>
                                    <path d="M16 24 Q16 17 23 20 L182 99 Q189 103 189 110 L189 168 Q189 175 182 172 L23 93 Q16 89 16 82 Z" fill="#0f172a" stroke="#334155" stroke-width="2"/>
                                    <path d="M18 24 L187 108 L187 115 L18 31 Z" fill="#a3e635"/>
                                    <circle cx="174" cy="112" r="3.5" fill="#22c55e">
                                        <animate attributeName="opacity" values="1;0.3;1" dur="1.4s" repeatCount="indefinite"/>
                                    </circle>
                                    <polygon points="30,45 58,59 58,72 30,58" fill="#38bdf8"/>
                                    <polygon points="66,63 162,111 162,119 66,71" fill="#a3e635">
                                        <animate attributeName="points" values="66,63 162,111 162,119 66,71; 66,63 136,98 136,106 66,71; 66,63 162,111 162,119 66,71" keySplines="0.45 0.05 0.55 0.95; 0.45 0.05 0.55 0.95" calcMode="spline" dur="3.4s" repeatCount="indefinite"/>
                                    </polygon>
                                    <polygon points="30,66 58,80 58,93 30,79" fill="#0062ff"/>
                                    <polygon points="66,84 144,123 144,131 66,92" fill="#38bdf8">
                                        <animate attributeName="points" values="66,84 118,110 118,118 66,92; 66,84 152,127 152,135 66,92; 66,84 118,110 118,118 66,92" keySplines="0.45 0.05 0.55 0.95; 0.45 0.05 0.55 0.95" calcMode="spline" begin="0.5s" dur="3.4s" repeatCount="indefinite"/>
                                    </polygon>
                                    <polygon points="66,104 128,135 128,142 66,111" fill="#64748b"/>
                                </g>

                                {{-- Keycard Akses Panitia --}}
                                <g transform="translate(120 124)">
                                    <ellipse cx="44" cy="64" rx="40" ry="16" fill="#0f172a" opacity="0.1"/>
                                    <g filter="url(#loginPropShadow)">
                                        <animateTransform attributeName="transform" type="translate" values="0 0; 0 -8; 0 0" keySplines="0.45 0.05 0.55 0.95; 0.45 0.05 0.55 0.95" calcMode="spline" dur="3.1s" repeatCount="indefinite"/>
                                        <g transform="matrix(0.86 0.43 -0.86 0.43 52 -4)">
                                            <rect x="0" y="0" width="92" height="58" rx="10" fill="url(#loginShieldGrad)"/>
                                            <rect x="12" y="12" width="22" height="22" rx="6" fill="rgba(255,255,255,0.2)"/>
                                            <circle cx="23" cy="20" r="4.5" fill="#ffffff"/>
                                            <path d="M16 30 C16 26.5 30 26.5 30 30" stroke="#ffffff" stroke-width="2.4" stroke-linecap="round"/>
                                            <rect x="42" y="14" width="38" height="5.5" rx="2.7" fill="#ffffff"/>
                                            <rect x="42" y="24" width="26" height="4.5" rx="2.2" fill="rgba(255,255,255,0.65)"/>
                                            <rect x="12" y="42" width="68" height="7" rx="3.5" fill="url(#loginLimeGrad)"/>
                                        </g>
                                    </g>
                                </g>

                                {{-- Perisai Verifikasi --}}
                                <g transform="translate(216 112)">
                                    <ellipse cx="26" cy="78" rx="24" ry="10" fill="#0062ff" opacity="0.16"/>
                                    <g filter="url(#loginPropShadow)">
                                        <animateTransform attributeName="transform" type="translate" values="0 0; 0 -7; 0 0" keySplines="0.45 0.05 0.55 0.95; 0.45 0.05 0.55 0.95" calcMode="spline" begin="0.4s" dur="2.9s" repeatCount="indefinite"/>
                                        <path d="M26 2 L50 12 V34 C50 51 39 62 26 68 C13 62 2 51 2 34 V12 Z" fill="#ffffff" stroke="#0062ff" stroke-width="3"/>
                                        <path d="M26 9 L43 16 V33 C43 46 35 55 26 60 C17 55 9 46 9 33 V16 Z" fill="url(#loginLimeGrad)"/>
                                        <path d="M18 34 L24 40 L36 26" stroke="#0f172a" stroke-width="4" stroke-linecap="round" stroke-linejoin="round"/>
                                    </g>
                                </g>
                            </g>
                        </svg>
                    </div>

                    <ul class="grid max-w-lg grid-cols-2 gap-x-5 gap-y-2.5 text-sm font-medium text-on-surface">
                        <li class="inline-flex items-center gap-2"><i class="ti ti-forms text-lg text-primary" aria-hidden="true"></i> Pendaftaran &amp; berkas</li>
                        <li class="inline-flex items-center gap-2"><i class="ti ti-home-2 text-lg text-primary" aria-hidden="true"></i> Pembagian barak</li>
                        <li class="inline-flex items-center gap-2"><i class="ti ti-device-tablet text-lg text-primary" aria-hidden="true"></i> Nilai di tablet juri</li>
                        <li class="inline-flex items-center gap-2"><i class="ti ti-podium text-lg text-primary" aria-hidden="true"></i> Papan skor langsung</li>
                    </ul>
                </section>

                {{-- Kolom Kanan: Kartu Form Masuk (tanpa border tebal di atas) --}}
                <section class="mx-auto w-full max-w-[440px] lg:col-span-6">
                    <div class="rounded-2xl border border-outline-variant/70 bg-white p-7 shadow-[0_12px_36px_rgba(17,24,39,0.06)] sm:p-8">
                        <h2 class="font-display text-2xl font-extrabold text-deep-slate">Masuk ke akun Anda</h2>
                        <p class="mt-1.5 text-sm text-on-surface-variant">Gunakan username atau email panitia yang terdaftar.</p>

                        @if($errors->any())
                            <div class="mt-5 rounded-xl border border-error/25 bg-error/5 px-4 py-3">
                                <div class="flex items-start gap-2.5">
                                    <i class="ti ti-alert-circle mt-0.5 text-lg text-error shrink-0"></i>
                                    <div class="text-sm text-error">
                                        @foreach($errors->all() as $error)
                                            <p>{{ $error }}</p>
                                        @endforeach
                                    </div>
                                </div>
                            </div>
                        @endif

                        <form wire:submit="authenticate" class="mt-6 space-y-4">
                            <div>
                                <label for="inputLogin" class="mb-1.5 block text-sm font-semibold text-deep-slate">
                                    Username atau Email <span class="text-error">*</span>
                                </label>
                                <input type="text" wire:model="login" id="inputLogin"
                                       class="field-input w-full @error('login') border-error @enderror"
                                       placeholder="mis. panitia@event.id" required autofocus autocomplete="username">
                                @error('login')
                                    <p class="mt-1.5 text-xs text-error">{{ $message }}</p>
                                @enderror
                            </div>

                            <div x-data="{ showPw: false }">
                                <label for="inputPassword" class="mb-1.5 block text-sm font-semibold text-deep-slate">
                                    Password <span class="text-error">*</span>
                                </label>
                                <div class="relative">
                                    <input :type="showPw ? 'text' : 'password'" wire:model="password" id="inputPassword"
                                           class="field-input w-full pr-11 @error('password') border-error @enderror"
                                           placeholder="Masukkan password" required autocomplete="current-password">
                                    <button type="button"
                                            @click="showPw = !showPw"
                                            class="absolute right-2.5 top-1/2 -translate-y-1/2 rounded-md p-1.5 text-on-surface-variant transition-colors hover:text-deep-slate cursor-pointer"
                                            :aria-label="showPw ? 'Sembunyikan password' : 'Tampilkan password'">
                                        <i class="ti text-lg" :class="showPw ? 'ti-eye-off' : 'ti-eye'"></i>
                                    </button>
                                </div>
                                @error('password')
                                    <p class="mt-1.5 text-xs text-error">{{ $message }}</p>
                                @enderror
                            </div>

                            <div class="flex items-center justify-between pt-0.5">
                                <label class="flex cursor-pointer items-center gap-2 text-sm text-on-surface-variant">
                                    <input type="checkbox" wire:model="remember" class="h-4 w-4 rounded border-cool-gray/40 text-primary focus:ring-2 focus:ring-primary/30">
                                    Ingat saya
                                </label>
                                <a href="{{ route('help') }}" class="text-sm font-semibold text-primary hover:underline">Butuh bantuan?</a>
                            </div>

                            <button type="submit" class="btn-primary mt-2 min-h-[46px] w-full" wire:loading.attr="disabled" wire:target="authenticate">
                                <span wire:loading.remove wire:target="authenticate" class="inline-flex items-center gap-2">
                                    Masuk ke Dasbor <i class="ti ti-arrow-right text-base"></i>
                                </span>
                                <span wire:loading wire:target="authenticate" class="inline-flex items-center gap-2">
                                    <i class="ti ti-loader-2 animate-spin text-base"></i> Memproses...
                                </span>
                            </button>
                        </form>

                        <div class="mt-6 border-t border-outline-variant/55 pt-5 text-center">
                            <p class="text-sm text-on-surface-variant">
                                Belum punya akun eventner?
                                <a href="{{ route('register.eventner') }}" class="font-bold text-primary hover:underline">Daftar di sini</a>
                            </p>
                        </div>

                        <div class="mt-4 flex items-start gap-2.5 rounded-xl border border-outline-variant/55 bg-surface px-3.5 py-2.5 text-xs leading-relaxed text-on-surface-variant">
                            <i class="ti ti-info-circle mt-0.5 shrink-0 text-base text-primary"></i>
                            <p class="m-0">
                                <strong class="text-deep-slate">Peserta / Pelatih Sekolah?</strong> Anda tidak perlu login di sini — buka langsung <strong>Magic Link</strong> portal kontingen yang dikirim panitia.
                            </p>
                        </div>
                    </div>
                </section>
            </div>
        </div>
    </main>

    <footer class="bg-white py-3.5 text-center text-xs text-on-surface-variant/80">
        &copy; {{ date('Y') }} {{ $siteTitle }}
    </footer>
</div>
