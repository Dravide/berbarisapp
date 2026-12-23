@php
    $data = json_decode($section?->content ?? 'null', true) ?? $defaults ?? [];
    $heading = $data['heading'] ?? 'Satu sistem untuk seluruh hari lomba.';
    $subheading = $data['subheading'] ?? 'Pendaftaran sekolah, daftar ulang dengan QR, penilaian juri di tablet, papan skor langsung, sampai sertifikat. Semuanya tersambung dalam satu event.';
    $ctaText = $data['cta_text'] ?? 'Daftarkan Event Anda';
    $ctaUrl = $data['cta_url'] ?? route('register.eventner');
    $videoUrl = $data['video_url'] ?? '';
    $upcomingEvent = $upcomingEvent ?? null;
    $hasEvents = $hasEvents ?? false;
@endphp

<section id="hero" class="relative overflow-hidden border-b-4 border-secondary bg-surface">
    <div class="container-landing py-12 md:py-20 lg:py-24">
        <div class="grid grid-cols-1 items-center gap-10 lg:grid-cols-12 lg:gap-10">
            {{-- Kolom kiri: janji utama + CTA + 4 poin inti --}}
            <div class="lg:col-span-6">
                <h1 class="font-display text-4xl font-extrabold leading-[1.04] tracking-tight text-deep-slate sm:text-5xl lg:text-[56px]">
                    {{ $heading }}
                </h1>

                <p class="mt-5 max-w-xl text-base leading-relaxed text-on-surface-variant sm:text-lg">
                    {{ $subheading }}
                </p>

                <div class="mt-7 flex flex-wrap items-center gap-3">
                    <a href="{{ $ctaUrl }}" class="btn-primary min-h-[44px]">
                        {{ $ctaText }}
                    </a>
                    @if($videoUrl)
                        <a href="{{ $videoUrl }}" class="btn-ghost min-h-[44px]">
                            <i class="ti ti-player-play-filled"></i>
                            Tonton Demo
                        </a>
                    @elseif($hasEvents)
                        <a href="#eventners" class="btn-ghost min-h-[44px]">
                            Lihat Event Berjalan
                        </a>
                    @else
                        <a href="#features" class="btn-ghost min-h-[44px]">
                            Lihat Cara Kerjanya
                        </a>
                    @endif
                </div>

                <ul class="mt-7 flex flex-wrap gap-x-6 gap-y-2.5 text-sm font-medium text-on-surface" aria-label="Yang ditangani sistem">
                    <li class="inline-flex items-center gap-2"><i class="ti ti-forms text-lg text-primary" aria-hidden="true"></i> Pendaftaran online</li>
                    <li class="inline-flex items-center gap-2"><i class="ti ti-device-tablet text-lg text-primary" aria-hidden="true"></i> Nilai di tablet juri</li>
                    <li class="inline-flex items-center gap-2"><i class="ti ti-podium text-lg text-primary" aria-hidden="true"></i> Papan skor langsung</li>
                    <li class="inline-flex items-center gap-2"><i class="ti ti-certificate text-lg text-primary" aria-hidden="true"></i> Sertifikat otomatis</li>
                </ul>
            </div>

            {{-- Kolom kanan: ilustrasi isometrik 3 lapis bergerak halus (native SVG SMIL) --}}
            <div class="relative flex items-center justify-center lg:col-span-6">
                <svg class="block h-auto w-full max-w-[560px] overflow-visible" viewBox="0 0 620 480" fill="none" xmlns="http://www.w3.org/2000/svg" role="img" aria-label="Ilustrasi isometrik panggung lomba baris-berbaris: e-tiket, daftar ulang QR, pasukan formasi, papan skor langsung, podium, dan tablet juri.">
                    <defs>
                        <filter id="heroBlueGlow" x="-20%" y="-20%" width="140%" height="160%">
                            <feGaussianBlur stdDeviation="16"/>
                        </filter>
                        <filter id="heroDeckShadow" x="-12%" y="-12%" width="124%" height="135%">
                            <feDropShadow dx="0" dy="16" stdDeviation="13" flood-color="#0f172a" flood-opacity="0.11"/>
                        </filter>
                        <filter id="heroStageShadow" x="-12%" y="-12%" width="124%" height="135%">
                            <feDropShadow dx="0" dy="14" stdDeviation="10" flood-color="#b45309" flood-opacity="0.16"/>
                        </filter>
                        <filter id="heroPropShadow" x="-20%" y="-20%" width="140%" height="150%">
                            <feDropShadow dx="0" dy="7" stdDeviation="5" flood-color="#0f172a" flood-opacity="0.13"/>
                        </filter>

                        <linearGradient id="heroBlueBaseTop" x1="60" y1="275" x2="555" y2="395" gradientUnits="userSpaceOnUse">
                            <stop offset="0%" stop-color="#7dd3fc"/>
                            <stop offset="50%" stop-color="#38bdf8"/>
                            <stop offset="100%" stop-color="#0ea5e9"/>
                        </linearGradient>
                        <linearGradient id="heroBlueBaseSide" x1="60" y1="320" x2="555" y2="435" gradientUnits="userSpaceOnUse">
                            <stop offset="0%" stop-color="#0284c7"/>
                            <stop offset="50%" stop-color="#0062ff"/>
                            <stop offset="100%" stop-color="#0369a1"/>
                        </linearGradient>
                        <linearGradient id="heroWhiteDeckTop" x1="45" y1="140" x2="565" y2="360" gradientUnits="userSpaceOnUse">
                            <stop offset="0%" stop-color="#ffffff"/>
                            <stop offset="100%" stop-color="#f8fafc"/>
                        </linearGradient>
                        <linearGradient id="heroWhiteDeckSide" x1="45" y1="255" x2="575" y2="375" gradientUnits="userSpaceOnUse">
                            <stop offset="0%" stop-color="#f1f5f9"/>
                            <stop offset="48%" stop-color="#cbd5e1"/>
                            <stop offset="100%" stop-color="#e2e8f0"/>
                        </linearGradient>
                        <linearGradient id="heroStageTop" x1="130" y1="115" x2="535" y2="295" gradientUnits="userSpaceOnUse">
                            <stop offset="0%" stop-color="#fffbeb"/>
                            <stop offset="45%" stop-color="#fef3c7"/>
                            <stop offset="100%" stop-color="#fde68a"/>
                        </linearGradient>
                        <linearGradient id="heroStageSide" x1="125" y1="205" x2="555" y2="315" gradientUnits="userSpaceOnUse">
                            <stop offset="0%" stop-color="#fbbf24"/>
                            <stop offset="52%" stop-color="#f59e0b"/>
                            <stop offset="100%" stop-color="#d97706"/>
                        </linearGradient>
                        <linearGradient id="heroTicketGrad" x1="0%" y1="0%" x2="100%" y2="100%">
                            <stop offset="0%" stop-color="#fbbf24"/>
                            <stop offset="48%" stop-color="#fb923c"/>
                            <stop offset="100%" stop-color="#f43f5e"/>
                        </linearGradient>
                        <linearGradient id="heroSpkTop" x1="0%" y1="0%" x2="100%" y2="100%">
                            <stop offset="0%" stop-color="#64748b"/>
                            <stop offset="100%" stop-color="#475569"/>
                        </linearGradient>
                        <linearGradient id="heroSpkLeft" x1="0%" y1="0%" x2="0%" y2="100%">
                            <stop offset="0%" stop-color="#475569"/>
                            <stop offset="100%" stop-color="#334155"/>
                        </linearGradient>
                        <linearGradient id="heroSpkRight" x1="0%" y1="0%" x2="0%" y2="100%">
                            <stop offset="0%" stop-color="#334155"/>
                            <stop offset="100%" stop-color="#1e293b"/>
                        </linearGradient>
                        <linearGradient id="heroGoldTrophy" x1="0%" y1="0%" x2="100%" y2="100%">
                            <stop offset="0%" stop-color="#fef08a"/>
                            <stop offset="50%" stop-color="#facc15"/>
                            <stop offset="100%" stop-color="#d97706"/>
                        </linearGradient>
                        <linearGradient id="heroUniformGrad" x1="0%" y1="0%" x2="0%" y2="100%">
                            <stop offset="0%" stop-color="#14b8a6"/>
                            <stop offset="100%" stop-color="#0f766e"/>
                        </linearGradient>
                        <linearGradient id="heroDantonGrad" x1="0%" y1="0%" x2="0%" y2="100%">
                            <stop offset="0%" stop-color="#3b82f6"/>
                            <stop offset="100%" stop-color="#0052d9"/>
                        </linearGradient>
                        <linearGradient id="heroScanBeam" x1="0%" y1="0%" x2="100%" y2="0%">
                            <stop offset="0%" stop-color="#38bdf8" stop-opacity="0.2"/>
                            <stop offset="50%" stop-color="#0062ff" stop-opacity="1"/>
                            <stop offset="100%" stop-color="#38bdf8" stop-opacity="0.2"/>
                        </linearGradient>
                    </defs>

                    {{-- Bayangan biru lembut di lantai --}}
                    <ellipse cx="315" cy="404" rx="220" ry="62" fill="#38bdf8" opacity="0.34" filter="url(#heroBlueGlow)">
                        <animate attributeName="rx" values="220;202;220" dur="4.6s" repeatCount="indefinite"/>
                        <animate attributeName="opacity" values="0.36;0.18;0.36" dur="4.6s" repeatCount="indefinite"/>
                    </ellipse>

                    {{-- Seluruh panggung 3 lapis mengambang halus --}}
                    <g>
                        <animateTransform attributeName="transform" type="translate" values="0 0; 0 -11; 0 0" keySplines="0.45 0.05 0.55 0.95; 0.45 0.05 0.55 0.95" calcMode="spline" dur="4.6s" repeatCount="indefinite"/>

                        {{-- Layer 1: Platform dasar biru --}}
                        <g>
                            <path d="M68 310 C56 304 56 294 68 288 L272 186 C294 175 322 175 344 186 L552 290 C566 297 566 309 552 316 L354 415 C332 426 304 426 282 415 Z" fill="url(#heroBlueBaseSide)" transform="translate(0 12)"/>
                            <path d="M68 310 C56 304 56 294 68 288 L272 186 C294 175 322 175 344 186 L552 290 C566 297 566 309 552 316 L354 415 C332 426 304 426 282 415 Z" fill="url(#heroBlueBaseTop)"/>
                            <path d="M74 307 L282 411 C304 422 332 422 354 411 L546 315" stroke="rgba(255,255,255,0.45)" stroke-width="1.5" stroke-linecap="round"/>
                        </g>

                        {{-- Layer 2: Dek putih + E-Tiket & HP QR --}}
                        <g filter="url(#heroDeckShadow)">
                            <path d="M56 254 C42 247 42 234 56 227 L270 120 C294 108 324 108 348 120 L562 227 C576 234 576 247 562 254 L354 358 C330 370 300 370 276 358 Z" fill="url(#heroWhiteDeckSide)" transform="translate(0 20)"/>
                            <path d="M56 254 C42 247 42 234 56 227 L270 120 C294 108 324 108 348 120 L562 227 C576 234 576 247 562 254 L354 358 C330 370 300 370 276 358 Z" fill="url(#heroWhiteDeckTop)"/>
                            <path d="M64 252 L276 358 C300 370 330 370 354 358 L556 257" stroke="#ffffff" stroke-width="2" stroke-linecap="round" opacity="0.9"/>

                            <ellipse cx="186" cy="276" rx="44" ry="18" fill="#0f172a" opacity="0.08"/>
                            <ellipse cx="268" cy="316" rx="30" ry="14" fill="#0f172a" opacity="0.1"/>

                            {{-- E-Tiket --}}
                            <g transform="translate(132 244)">
                                <g filter="url(#heroPropShadow)">
                                    <animateTransform attributeName="transform" type="translate" values="0 0; 0 -7; 0 0" keySplines="0.45 0.05 0.55 0.95; 0.45 0.05 0.55 0.95" calcMode="spline" dur="3.4s" repeatCount="indefinite"/>
                                    <g transform="matrix(0.86 0.43 -0.86 0.43 58 -10)">
                                        <rect x="0" y="0" width="98" height="54" rx="10" fill="url(#heroTicketGrad)"/>
                                        <circle cx="0" cy="27" r="6.5" fill="#f8fafc"/>
                                        <circle cx="98" cy="27" r="6.5" fill="#f8fafc"/>
                                        <line x1="69" y1="8" x2="69" y2="46" stroke="rgba(255,255,255,0.6)" stroke-width="2" stroke-dasharray="3 3"/>
                                        <path d="M23 11 L25.6 16.4 L31.5 17.2 L27.2 21.3 L28.2 27.2 L23 24.4 L17.8 27.2 L18.8 21.3 L14.5 17.2 L20.4 16.4 Z" fill="#ffffff"/>
                                        <rect x="14" y="33" width="44" height="5" rx="2.5" fill="rgba(255,255,255,0.88)"/>
                                        <rect x="14" y="41" width="30" height="4" rx="2" fill="rgba(255,255,255,0.6)"/>
                                        <rect x="76" y="11" width="2.5" height="32" rx="1" fill="rgba(255,255,255,0.88)"/>
                                        <rect x="81" y="11" width="4" height="32" rx="1" fill="rgba(255,255,255,0.88)"/>
                                        <rect x="87" y="11" width="2" height="32" rx="1" fill="rgba(255,255,255,0.88)"/>
                                    </g>
                                </g>
                            </g>

                            {{-- Smartphone QR Check-in --}}
                            <g transform="translate(228 282)">
                                <g filter="url(#heroPropShadow)">
                                    <animateTransform attributeName="transform" type="translate" values="0 0; 0 -6; 0 0" keySplines="0.45 0.05 0.55 0.95; 0.45 0.05 0.55 0.95" calcMode="spline" begin="0.45s" dur="3.4s" repeatCount="indefinite"/>
                                    <g transform="matrix(0.86 0.43 -0.86 0.43 46 -2)">
                                        <rect x="0" y="3.5" width="48" height="76" rx="11" fill="#0f172a"/>
                                        <rect x="0" y="0" width="48" height="74" rx="11" fill="#1e293b"/>
                                        <rect x="4" y="6" width="40" height="60" rx="7" fill="#ffffff"/>
                                        <rect x="11" y="13" width="26" height="26" rx="4" fill="#f8fafc" stroke="#e2e8f0" stroke-width="1"/>
                                        <rect x="14.5" y="16.5" width="7" height="7" rx="1.5" fill="#0f172a"/>
                                        <rect x="26.5" y="16.5" width="7" height="7" rx="1.5" fill="#0f172a"/>
                                        <rect x="14.5" y="28.5" width="7" height="7" rx="1.5" fill="#0f172a"/>
                                        <rect x="24.5" y="26.5" width="4" height="4" rx="1" fill="#0062ff"/>
                                        <rect x="30" y="31" width="3.5" height="4.5" rx="1" fill="#0f172a"/>
                                        <rect x="9" y="14" width="30" height="3" rx="1.5" fill="url(#heroScanBeam)">
                                            <animate attributeName="y" values="14;35;14" keySplines="0.45 0.05 0.55 0.95; 0.45 0.05 0.55 0.95" calcMode="spline" dur="2.1s" repeatCount="indefinite"/>
                                        </rect>
                                        <rect x="11" y="45" width="26" height="9" rx="4.5" fill="#a3e635"/>
                                        <rect x="16" y="48.5" width="16" height="2.2" rx="1.1" fill="#111827"/>
                                        <rect x="17" y="68" width="14" height="2.4" rx="1.2" fill="#475569"/>
                                    </g>
                                </g>
                            </g>
                        </g>

                        {{-- Layer 3: Panggung Arena Lomba --}}
                        <g filter="url(#heroStageShadow)">
                            <path d="M132 192 C120 186 120 175 132 169 L268 101 C290 90 318 90 340 101 L542 202 C554 208 554 219 542 225 L410 291 C388 302 360 302 338 291 Z" fill="url(#heroStageSide)" transform="translate(0 15)"/>
                            <path d="M132 192 C120 186 120 175 132 169 L268 101 C290 90 318 90 340 101 L542 202 C554 208 554 219 542 225 L410 291 C388 302 360 302 338 291 Z" fill="url(#heroStageTop)"/>
                            <path d="M140 190 L338 289 C360 300 388 300 410 289 L536 226" stroke="rgba(255,255,255,0.7)" stroke-width="1.8" stroke-linecap="round"/>

                            <path d="M204 184 L302 135 L452 210 L354 259 Z" fill="rgba(255,255,255,0.62)" stroke="#ffffff" stroke-width="2.2" stroke-linejoin="round"/>
                            <path d="M253 160 L403 235" stroke="#f59e0b" stroke-width="1.4" stroke-dasharray="4 4" opacity="0.5"/>
                            <ellipse cx="328" cy="197" rx="19" ry="9.5" fill="none" stroke="#0062ff" stroke-width="1.5" opacity="0.4"/>
                        </g>

                        {{-- Layer 4: Properti Arena --}}
                        <g>
                            {{-- Speaker Kiri Belakang --}}
                            <g transform="translate(220 52)">
                                <ellipse cx="26" cy="88" rx="26" ry="11" fill="#92400e" opacity="0.16"/>
                                <g filter="url(#heroPropShadow)">
                                    <path d="M2 50 L24 39 Q26 38 28 39 L50 50 Q52 51 50 52 L28 63 Q26 64 24 63 L2 52 Q0 51 2 50 Z" fill="url(#heroSpkTop)"/>
                                    <path d="M1 51 L25 63 L25 91 Q25 93 23 92 L3 82 Q1 81 1 79 Z" fill="url(#heroSpkLeft)"/>
                                    <path d="M25 63 L51 51 L51 79 Q51 81 49 82 L27 92 Q25 93 25 91 Z" fill="url(#heroSpkRight)"/>
                                    <ellipse cx="13" cy="72" rx="7.5" ry="9.5" fill="#0f172a">
                                        <animate attributeName="rx" values="7.5;8.5;7.5" dur="1.0s" repeatCount="indefinite"/>
                                    </ellipse>
                                    <ellipse cx="13" cy="72" rx="3.2" ry="4.2" fill="#475569"/>
                                    <path d="M5 19 L24 10 Q26 9 28 10 L47 19 Q49 20 47 21 L28 30 Q26 31 24 30 L5 21 Q3 20 5 19 Z" fill="url(#heroSpkTop)"/>
                                    <path d="M4 20 L25 30 L25 55 Q25 57 23 56 L6 47 Q4 46 4 44 Z" fill="url(#heroSpkLeft)"/>
                                    <path d="M25 30 L48 20 L48 44 Q48 46 46 47 L27 56 Q25 57 25 55 Z" fill="url(#heroSpkRight)"/>
                                    <ellipse cx="14" cy="38" rx="5.8" ry="7.2" fill="#0f172a"/>
                                    <ellipse cx="14" cy="38" rx="2.4" ry="3.2" fill="#64748b"/>
                                </g>
                            </g>

                            {{-- LED Live Scoreboard --}}
                            <g transform="translate(316 58)">
                                <ellipse cx="66" cy="144" rx="52" ry="14" fill="#92400e" opacity="0.14"/>
                                <g filter="url(#heroPropShadow)">
                                    <rect x="28" y="88" width="6" height="28" rx="3" fill="#334155"/>
                                    <rect x="94" y="121" width="6" height="28" rx="3" fill="#334155"/>
                                    <path d="M6 20 Q6 15 11 17 L117 70 Q122 73 122 78 L122 131 Q122 136 117 134 L11 81 Q6 78 6 73 Z" fill="#0f172a" stroke="#334155" stroke-width="2"/>
                                    <path d="M7 20 L121 77 L121 82 L7 25 Z" fill="#a3e635"/>
                                    <circle cx="111" cy="79" r="3" fill="#ef4444">
                                        <animate attributeName="opacity" values="1;0.25;1" dur="1.2s" repeatCount="indefinite"/>
                                    </circle>
                                    <polygon points="15,35 31,43 31,53 15,45" fill="#a3e635"/>
                                    <polygon points="36,46 106,81 106,88 36,53" fill="#a3e635">
                                        <animate attributeName="points" values="36,46 106,81 106,88 36,53; 36,46 86,71 86,78 36,53; 36,46 106,81 106,88 36,53" keySplines="0.45 0.05 0.55 0.95; 0.45 0.05 0.55 0.95" calcMode="spline" dur="3.2s" repeatCount="indefinite"/>
                                    </polygon>
                                    <polygon points="15,51 31,59 31,69 15,61" fill="#38bdf8"/>
                                    <polygon points="36,62 94,91 94,98 36,69" fill="#38bdf8">
                                        <animate attributeName="points" values="36,62 76,82 76,89 36,69; 36,62 98,93 98,100 36,69; 36,62 76,82 76,89 36,69" keySplines="0.45 0.05 0.55 0.95; 0.45 0.05 0.55 0.95" calcMode="spline" begin="0.4s" dur="3.2s" repeatCount="indefinite"/>
                                    </polygon>
                                    <polygon points="15,67 31,75 31,85 15,77" fill="#64748b"/>
                                    <polygon points="36,78 82,101 82,108 36,85" fill="#94a3b8">
                                        <animate attributeName="points" values="36,78 66,93 66,100 36,85; 36,78 86,103 86,110 36,85; 36,78 66,93 66,100 36,85" keySplines="0.45 0.05 0.55 0.95; 0.45 0.05 0.55 0.95" calcMode="spline" begin="0.8s" dur="3.2s" repeatCount="indefinite"/>
                                    </polygon>
                                </g>
                            </g>

                            {{-- Podium Juara 1-2-3 + Piala --}}
                            <g transform="translate(178 144)">
                                <ellipse cx="34" cy="46" rx="36" ry="14" fill="#92400e" opacity="0.15"/>
                                <g filter="url(#heroPropShadow)">
                                    <polygon points="0,25 16,17 32,25 16,33" fill="#ffffff"/>
                                    <polygon points="0,25 16,33 16,47 0,39" fill="#e2e8f0"/>
                                    <polygon points="16,33 32,25 32,39 16,47" fill="#cbd5e1"/>
                                    <polygon points="16,8 34,-1 52,8 34,17" fill="#a3e635"/>
                                    <polygon points="16,8 34,17 34,39 16,30" fill="#0062ff"/>
                                    <polygon points="34,17 52,8 52,30 34,39" fill="#0048be"/>
                                    <polygon points="34,28 50,20 66,28 50,36" fill="#ffffff"/>
                                    <polygon points="34,28 50,36 50,46 34,38" fill="#e2e8f0"/>
                                    <polygon points="50,36 66,28 66,38 50,46" fill="#cbd5e1"/>
                                    <g>
                                        <animateTransform attributeName="transform" type="translate" values="0 0; 0 -6; 0 0" keySplines="0.45 0.05 0.55 0.95; 0.45 0.05 0.55 0.95" calcMode="spline" dur="2.8s" repeatCount="indefinite"/>
                                        <path d="M27 -8 L41 -8 L38.5 3.5 Q34 8 29.5 3.5 Z" fill="url(#heroGoldTrophy)"/>
                                        <rect x="32.5" y="4" width="3" height="5" rx="1" fill="#d97706"/>
                                        <ellipse cx="34" cy="9.5" rx="5.5" ry="2.2" fill="#b45309"/>
                                    </g>
                                </g>
                            </g>

                            {{-- Formasi Pasukan 3x3 + Danton & Panji --}}
                            <g>
                                <g>
                                    <animateTransform attributeName="transform" type="translate" values="0 0; 0 -4.5; 0 0" dur="1.0s" repeatCount="indefinite"/>
                                    <g transform="translate(280 158)"><ellipse cx="0" cy="19" rx="6.5" ry="3" fill="rgba(15,23,42,0.16)"/><rect x="-4" y="4" width="8" height="14" rx="4" fill="url(#heroUniformGrad)"/><circle cx="0" cy="0" r="4.2" fill="#1e293b"/></g>
                                    <g transform="translate(300 168)"><ellipse cx="0" cy="19" rx="6.5" ry="3" fill="rgba(15,23,42,0.16)"/><rect x="-4" y="4" width="8" height="14" rx="4" fill="url(#heroUniformGrad)"/><circle cx="0" cy="0" r="4.2" fill="#1e293b"/></g>
                                    <g transform="translate(320 178)"><ellipse cx="0" cy="19" rx="6.5" ry="3" fill="rgba(15,23,42,0.16)"/><rect x="-4" y="4" width="8" height="14" rx="4" fill="url(#heroUniformGrad)"/><circle cx="0" cy="0" r="4.2" fill="#1e293b"/></g>
                                    <g transform="translate(240 178)"><ellipse cx="0" cy="19" rx="6.5" ry="3" fill="rgba(15,23,42,0.16)"/><rect x="-4" y="4" width="8" height="14" rx="4" fill="url(#heroUniformGrad)"/><circle cx="0" cy="0" r="4.2" fill="#1e293b"/></g>
                                    <g transform="translate(260 188)"><ellipse cx="0" cy="19" rx="6.5" ry="3" fill="rgba(15,23,42,0.16)"/><rect x="-4" y="4" width="8" height="14" rx="4" fill="url(#heroUniformGrad)"/><circle cx="0" cy="0" r="4.2" fill="#1e293b"/></g>
                                    <g transform="translate(280 198)"><ellipse cx="0" cy="19" rx="6.5" ry="3" fill="rgba(15,23,42,0.16)"/><rect x="-4" y="4" width="8" height="14" rx="4" fill="url(#heroUniformGrad)"/><circle cx="0" cy="0" r="4.2" fill="#1e293b"/></g>
                                </g>
                                <g>
                                    <animateTransform attributeName="transform" type="translate" values="0 0; 0 -4.5; 0 0" begin="0.5s" dur="1.0s" repeatCount="indefinite"/>
                                    <g transform="translate(260 168)"><ellipse cx="0" cy="19" rx="6.5" ry="3" fill="rgba(15,23,42,0.16)"/><rect x="-4" y="4" width="8" height="14" rx="4" fill="url(#heroUniformGrad)"/><circle cx="0" cy="0" r="4.2" fill="#1e293b"/></g>
                                    <g transform="translate(280 178)"><ellipse cx="0" cy="19" rx="6.5" ry="3" fill="rgba(15,23,42,0.16)"/><rect x="-4" y="4" width="8" height="14" rx="4" fill="url(#heroUniformGrad)"/><circle cx="0" cy="0" r="4.2" fill="#1e293b"/></g>
                                    <g transform="translate(300 188)"><ellipse cx="0" cy="19" rx="6.5" ry="3" fill="rgba(15,23,42,0.16)"/><rect x="-4" y="4" width="8" height="14" rx="4" fill="url(#heroUniformGrad)"/><circle cx="0" cy="0" r="4.2" fill="#1e293b"/></g>
                                </g>
                                <g transform="translate(338 210)">
                                    <g>
                                        <animateTransform attributeName="transform" type="translate" values="0 0; 0 -4.5; 0 0" dur="1.0s" repeatCount="indefinite"/>
                                        <ellipse cx="0" cy="20" rx="7.5" ry="3.5" fill="rgba(0,98,255,0.24)"/>
                                        <rect x="-4.5" y="4" width="9" height="15" rx="4.5" fill="url(#heroDantonGrad)"/>
                                        <circle cx="0" cy="0" r="4.6" fill="#111827"/>
                                        <circle cx="0" cy="-4.6" r="2" fill="#a3e635"/>
                                        <line x1="6" y1="16" x2="6" y2="-16" stroke="#334155" stroke-width="1.6" stroke-linecap="round"/>
                                        <path d="M6 -15 L22 -10 L6 -4 Z" fill="#a3e635" stroke="#0062ff" stroke-width="1" stroke-linejoin="round">
                                            <animate attributeName="d" values="M6 -15 L22 -10 L6 -4 Z; M6 -15 L19 -13 L6 -4 Z; M6 -15 L22 -10 L6 -4 Z" dur="1.6s" repeatCount="indefinite"/>
                                        </path>
                                    </g>
                                </g>
                            </g>

                            {{-- Meja Juri + Tablet --}}
                            <g transform="translate(368 220)">
                                <ellipse cx="28" cy="40" rx="30" ry="12" fill="#92400e" opacity="0.16"/>
                                <g filter="url(#heroPropShadow)">
                                    <path d="M2 16 L26 4 Q28 3 30 4 L54 16 Q56 17 54 18 L30 30 Q28 31 26 30 L2 18 Q0 17 2 16 Z" fill="#ffffff"/>
                                    <path d="M1 17 L27 30 L27 44 Q27 46 25 45 L3 34 Q1 33 1 31 Z" fill="#e2e8f0"/>
                                    <path d="M27 30 L55 17 L55 31 Q55 33 53 34 L29 45 Q27 46 27 44 Z" fill="#cbd5e1"/>
                                    <polygon points="16,13 30,6 42,12 28,19" fill="#0f172a"/>
                                    <polygon points="20,13 29,8.5 37,12.5 28,17" fill="#a3e635">
                                        <animate attributeName="opacity" values="1;0.45;1" dur="2.0s" repeatCount="indefinite"/>
                                    </polygon>
                                </g>
                            </g>

                            {{-- Speaker Kanan Depan --}}
                            <g transform="translate(470 150)">
                                <ellipse cx="26" cy="88" rx="26" ry="11" fill="#92400e" opacity="0.16"/>
                                <g filter="url(#heroPropShadow)">
                                    <path d="M2 50 L24 39 Q26 38 28 39 L50 50 Q52 51 50 52 L28 63 Q26 64 24 63 L2 52 Q0 51 2 50 Z" fill="url(#heroSpkTop)"/>
                                    <path d="M1 51 L25 63 L25 91 Q25 93 23 92 L3 82 Q1 81 1 79 Z" fill="url(#heroSpkLeft)"/>
                                    <path d="M25 63 L51 51 L51 79 Q51 81 49 82 L27 92 Q25 93 25 91 Z" fill="url(#heroSpkRight)"/>
                                    <ellipse cx="13" cy="72" rx="7.5" ry="9.5" fill="#0f172a">
                                        <animate attributeName="rx" values="7.5;8.5;7.5" dur="1.0s" repeatCount="indefinite"/>
                                    </ellipse>
                                    <ellipse cx="13" cy="72" rx="3.2" ry="4.2" fill="#475569"/>
                                    <path d="M5 19 L24 10 Q26 9 28 10 L47 19 Q49 20 47 21 L28 30 Q26 31 24 30 L5 21 Q3 20 5 19 Z" fill="url(#heroSpkTop)"/>
                                    <path d="M4 20 L25 30 L25 55 Q25 57 23 56 L6 47 Q4 46 4 44 Z" fill="url(#heroSpkLeft)"/>
                                    <path d="M25 30 L48 20 L48 44 Q48 46 46 47 L27 56 Q25 57 25 55 Z" fill="url(#heroSpkRight)"/>
                                    <ellipse cx="14" cy="38" rx="5.8" ry="7.2" fill="#0f172a"/>
                                    <ellipse cx="14" cy="38" rx="2.4" ry="3.2" fill="#64748b"/>
                                </g>
                            </g>
                        </g>
                    </g>
                </svg>
            </div>
        </div>

        {{-- Strip event terdekat (hanya tampil jika ada event mendatang) --}}
        @if($upcomingEvent)
        <div class="mt-10 flex flex-wrap items-center gap-x-4 gap-y-3 rounded-2xl border border-outline-variant/70 bg-white px-5 py-3.5 shadow-[0_1px_3px_rgba(17,24,39,0.06)]">
            <span class="rounded-full bg-primary/10 px-3 py-1 text-xs font-bold text-primary">Event terdekat</span>
            <strong class="font-display text-base font-bold text-deep-slate">{{ $upcomingEvent->nama_event }}</strong>
            <span class="text-sm text-on-surface-variant">
                @if($upcomingEvent->tanggal)
                    {{ \Carbon\Carbon::parse($upcomingEvent->tanggal)->translatedFormat('d M Y') }}
                @endif
                @if($upcomingEvent->lokasi)
                    &middot; {{ \Illuminate\Support\Str::limit($upcomingEvent->lokasi, 36) }}
                @endif
            </span>
            <a href="{{ event_url($upcomingEvent, 'detail') }}" class="btn-ghost ml-auto py-2 text-xs">
                Lihat Event
            </a>
        </div>
        @endif
    </div>
</section>
