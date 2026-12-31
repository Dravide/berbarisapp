<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $title ?? 'Unduh E-Sertifikat' }} - {{ app_name() }}</title>
    <meta name="description" content="Masukkan NISN untuk melihat dan mengunduh e-sertifikat dari seluruh lomba baris-berbaris yang pernah Anda ikuti.">
    <link rel="canonical" href="{{ url()->current() }}">

    {{-- Open Graph --}}
    <meta property="og:type" content="website">
    <meta property="og:site_name" content="{{ app_name() }}">
    <meta property="og:title" content="{{ $title ?? 'Unduh E-Sertifikat' }} - {{ app_name() }}">
    <meta property="og:description" content="Masukkan NISN untuk melihat dan mengunduh e-sertifikat dari seluruh lomba baris-berbaris yang pernah Anda ikuti.">
    <meta property="og:url" content="{{ url()->current() }}">
    <meta property="og:locale" content="id_ID">
    @if(($logoPath ?? null) && is_string($logoPath))
    <meta property="og:image" content="{{ $logoPath }}">
    @endif

    {{-- Twitter Card --}}
    <meta name="twitter:card" content="summary_large_image">
    <meta name="twitter:title" content="{{ $title ?? 'Unduh E-Sertifikat' }} - {{ app_name() }}">
    <meta name="twitter:description" content="Masukkan NISN untuk melihat dan mengunduh e-sertifikat dari seluruh lomba baris-berbaris yang pernah Anda ikuti.">

    @if(($favicon ?? null) && is_string($favicon))
        <link rel="shortcut icon" href="{{ $favicon }}" type="image/x-icon">
        <link rel="icon" href="{{ $favicon }}" type="image/x-icon">
    @else
        <link rel="shortcut icon" href="{{ asset('templates/zubaz/assets/images/favicon.ico') }}" type="image/x-icon">
    @endif

    {{-- Dynamic Theme + Fonts (selaras dengan laman utama) --}}
    @php
        $primaryColor = get_setting('site_primary_color', '#0062ff');
        $accentColor = get_setting('site_accent_color', '#a3e635');
        $fontSans = get_setting('site_font_sans', 'Inter');
        $fontDisplay = get_setting('site_font_display', 'Plus Jakarta Sans');
        $fontWeights = [
            'Inter' => 'wght@400;500;600;700',
            'Bricolage Grotesque' => 'wght@400;500;600;700;800',
            'DM Sans' => 'wght@400;500;700',
            'Poppins' => 'wght@400;500;600;700;800',
            'Nunito' => 'wght@400;500;600;700;800',
            'Work Sans' => 'wght@400;500;600;700',
            'Outfit' => 'wght@400;500;600;700;800',
            'Onest' => 'wght@400;500;600;700;800',
            'Plus Jakarta Sans' => 'wght@400;500;600;700;800',
            'DM Serif Display' => 'wght@400',
            'Playfair Display' => 'wght@400;500;600;700;800',
            'Bebas Neue' => 'wght@400',
        ];
        $sansWeight = $fontWeights[$fontSans] ?? 'wght@400;500;600;700';
        $displayWeight = $fontWeights[$fontDisplay] ?? 'wght@600;700;800';

        $tautanEo = eo_host() ? eo_url('/') : null;
        $waFloatUrl = wa_me_url(get_setting('landing_contact') ? (json_decode(get_setting('landing_contact'), true)['phone'] ?? '') : '');
        $socials = json_decode(get_setting('landing_social_links', '{}'), true);
    @endphp

    <style>
        :root {
            --color-primary: {{ $primaryColor }};
            --color-secondary: {{ $accentColor }};
        }
    </style>

    {{-- Fonts (Dynamic) --}}
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family={{ str_replace(' ', '+', $fontSans) }}:{{ $sansWeight }}&family={{ str_replace(' ', '+', $fontDisplay) }}:{{ $displayWeight }}&display=swap" rel="stylesheet">

    {{-- Tabler Icons (konsisten dgn laman utama) --}}
    <link rel="stylesheet" href="{{ asset('templates/assets/fonts/tabler-icons/tabler-icons.css') }}">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/@tabler/icons-webfont@latest/tabler-icons.min.css">
    <style>
        .ti-rosette-discount-check:before { content: "\f1f8"; }
    </style>

    {{-- Tailwind v4 build (landing tokens - sama dengan laman utama) --}}
    @vite(['resources/css/landing.css', 'resources/js/app.js'])

    {{-- Dynamic font override (must come after @vite to beat Tailwind @theme) --}}
    <style>
        body, .font-sans {
            font-family: '{{ $fontSans }}', ui-sans-serif, system-ui, sans-serif !important;
        }
        .font-display, h1, h2, h3, h4, h5, h6,
        [class*="font-display"] {
            font-family: '{{ $fontDisplay }}', ui-sans-serif, system-ui, sans-serif !important;
        }
    </style>

    @livewireStyles
</head>

<body class="min-h-screen flex flex-col bg-surface text-on-surface">

    {{-- Navbar (Glassmorphism - selaras dengan header sub-halaman laman utama) --}}
    <header class="glass-nav sticky top-0 z-50">
        <div class="container-landing">
            <div class="flex h-16 items-center justify-between gap-3 md:h-20">
                <a href="{{ platform_url('/') }}" class="flex min-h-[44px] shrink-0 items-center gap-2 rounded-md focus:outline-none focus-visible:ring-2 focus-visible:ring-primary/50" aria-label="{{ app_name() }}">
                    <x-landing.animated-logo class="h-8 w-auto sm:h-9 md:h-10" />
                </a>

                <nav class="flex items-center gap-2 sm:gap-3" aria-label="Navigasi utama">
                    <a href="{{ platform_url('/') }}"
                       class="inline-flex min-h-[44px] items-center gap-1.5 rounded-md px-2.5 py-2 text-xs font-semibold text-on-surface-variant transition-colors hover:bg-primary/5 hover:text-primary focus:outline-none focus-visible:ring-2 focus-visible:ring-primary/40 sm:text-sm">
                        <i class="ti ti-arrow-left text-base" aria-hidden="true"></i>
                        <span class="sm:hidden">Beranda</span>
                        <span class="hidden sm:inline">Kembali ke Beranda</span>
                    </a>
                    <a href="{{ platform_url('/help') }}" class="btn-ghost min-h-[44px] px-3.5 py-2 text-xs sm:px-5 sm:text-sm">Bantuan</a>
                    <a href="{{ platform_url('/register/eventner') }}" class="btn-primary hidden min-h-[44px] py-2 text-xs md:inline-flex sm:text-sm">Daftarkan Event</a>
                </nav>
            </div>
        </div>
    </header>

    {{-- Main --}}
    <main class="flex-1">
        {{ $slot }}
    </main>

    {{-- Footer (Deep Slate - selaras penuh dengan laman utama; semua tautan
         platform memakai platform_url() karena halaman ini berjalan di subdomain
         e-sertifikat terpisah) --}}
    <footer class="border-t border-white/10 bg-deep-slate text-white/70">
        <div class="container-landing py-16">
            <div class="grid grid-cols-1 gap-10 md:grid-cols-3">
                <div class="lg:col-span-1">
                    <a href="{{ platform_url('/') }}" class="mb-4 inline-flex items-center gap-2 rounded-md focus:outline-none focus-visible:ring-2 focus-visible:ring-secondary/60" aria-label="{{ app_name() }}">
                        <x-landing.animated-logo :animated="false" class="h-9 w-auto" />
                    </a>
                    <p class="text-sm leading-relaxed">
                        {{ app_name() }}: platform manajemen event dan kompetisi untuk penyelenggara dan peserta.
                    </p>
                </div>

                <div>
                    <p class="mb-4 font-display text-sm font-semibold uppercase tracking-wider text-white">Navigasi</p>
                    <ul class="space-y-2.5 text-sm">
                        <li><a href="{{ platform_url('/#hero') }}" class="transition hover:text-secondary focus:outline-none focus-visible:text-secondary">Beranda</a></li>
                        <li><a href="{{ platform_url('/#eventners') }}" class="transition hover:text-secondary focus:outline-none focus-visible:text-secondary">Event</a></li>
                        <li><a href="{{ platform_url('/#features') }}" class="transition hover:text-secondary focus:outline-none focus-visible:text-secondary">Fitur</a></li>
                        <li><a href="{{ platform_url('/fitur') }}" class="transition hover:text-secondary focus:outline-none focus-visible:text-secondary">Semua Fitur</a></li>
                        <li><a href="{{ platform_url('/#pricing') }}" class="transition hover:text-secondary focus:outline-none focus-visible:text-secondary">Harga</a></li>
                        <li><a href="{{ platform_url('/#faq') }}" class="transition hover:text-secondary focus:outline-none focus-visible:text-secondary">FAQ</a></li>
                        <li><a href="{{ platform_url('/#team') }}" class="transition hover:text-secondary focus:outline-none focus-visible:text-secondary">Tim</a></li>
                    </ul>
                </div>

                <div>
                    <p class="mb-4 font-display text-sm font-semibold uppercase tracking-wider text-white">Kontak</p>
                    <ul class="space-y-2.5 text-sm">
                        <li><a href="{{ platform_url('/#contact') }}" class="transition hover:text-secondary focus:outline-none focus-visible:text-secondary">Hubungi Kami</a></li>
                        <li><a href="{{ platform_url('/privacy') }}" class="transition hover:text-secondary focus:outline-none focus-visible:text-secondary">Kebijakan Privasi</a></li>
                        <li><a href="{{ platform_url('/terms') }}" class="transition hover:text-secondary focus:outline-none focus-visible:text-secondary">Syarat &amp; Ketentuan</a></li>
                        <li><a href="{{ platform_url('/help') }}" class="transition hover:text-secondary focus:outline-none focus-visible:text-secondary">Bantuan &amp; Support</a></li>
                        <li><a href="{{ platform_url('/eventner') }}" class="transition hover:text-secondary focus:outline-none focus-visible:text-secondary">Penyelenggara Event</a></li>
                        <li><a href="{{ route('cert.home') }}" class="transition hover:text-secondary focus:outline-none focus-visible:text-secondary">Unduh E-Sertifikat</a></li>
                        @if($tautanEo)
                            <li><a href="{{ $tautanEo }}" class="transition hover:text-secondary focus:outline-none focus-visible:text-secondary">Jasa Event Organizer</a></li>
                        @endif
                    </ul>
                    @if(!empty($socials))
                    <div class="mt-4 flex items-center gap-3">
                        @if(!empty($socials['instagram']))<a href="{{ $socials['instagram'] }}" target="_blank" rel="noopener" aria-label="Instagram" class="flex h-11 w-11 items-center justify-center rounded-full bg-white/10 transition hover:bg-secondary hover:text-deep-slate focus:outline-none focus-visible:ring-2 focus-visible:ring-secondary"><i class="ti ti-brand-instagram text-lg" aria-hidden="true"></i></a>@endif
                        @if(!empty($socials['tiktok']))<a href="{{ $socials['tiktok'] }}" target="_blank" rel="noopener" aria-label="TikTok" class="flex h-11 w-11 items-center justify-center rounded-full bg-white/10 transition hover:bg-secondary hover:text-deep-slate focus:outline-none focus-visible:ring-2 focus-visible:ring-secondary"><i class="ti ti-brand-tiktok text-lg" aria-hidden="true"></i></a>@endif
                        @if(!empty($socials['youtube']))<a href="{{ $socials['youtube'] }}" target="_blank" rel="noopener" aria-label="YouTube" class="flex h-11 w-11 items-center justify-center rounded-full bg-white/10 transition hover:bg-secondary hover:text-deep-slate focus:outline-none focus-visible:ring-2 focus-visible:ring-secondary"><i class="ti ti-brand-youtube text-lg" aria-hidden="true"></i></a>@endif
                        @if(!empty($socials['facebook']))<a href="{{ $socials['facebook'] }}" target="_blank" rel="noopener" aria-label="Facebook" class="flex h-11 w-11 items-center justify-center rounded-full bg-white/10 transition hover:bg-secondary hover:text-deep-slate focus:outline-none focus-visible:ring-2 focus-visible:ring-secondary"><i class="ti ti-brand-facebook text-lg" aria-hidden="true"></i></a>@endif
                    </div>
                    @endif
                </div>
            </div>

            <div class="mt-12 flex flex-col items-center justify-between gap-3 border-t border-white/10 pt-6 text-xs sm:flex-row">
                <p>&copy; {{ date('Y') }} {{ app_name() }}. Semua hak dilindungi.</p>
                <p>Sertifikat diterbitkan oleh penyelenggara lomba.</p>
            </div>
        </div>
    </footer>

    @livewireScripts

    @if($waFloatUrl)
    <a href="{{ $waFloatUrl }}" target="_blank" rel="noopener"
       aria-label="Hubungi kami via WhatsApp"
       class="group fixed bottom-5 right-5 z-40 inline-flex items-center gap-2.5 rounded-full focus:outline-none focus-visible:ring-2 focus-visible:ring-primary">
        <span class="pointer-events-none hidden translate-x-2 items-center gap-1.5 rounded-full border border-outline-variant/60 bg-deep-slate px-3.5 py-1.5 text-xs font-semibold text-white opacity-0 shadow-md transition-all duration-200 group-hover:translate-x-0 group-hover:opacity-100 sm:inline-flex">
            <span class="h-2 w-2 rounded-full bg-secondary"></span>
            Halo! Chat Admin
        </span>
        <span class="relative flex h-[68px] w-[68px] items-center justify-center transition-transform duration-200 group-hover:scale-105">
            <svg viewBox="0 0 80 80" fill="none" xmlns="http://www.w3.org/2000/svg"
                 class="brand-whatsapp h-[68px] w-[68px] overflow-visible drop-shadow-[0_10px_22px_rgba(17,24,39,0.24)]"
                 aria-hidden="true">
                <defs>
                    <linearGradient id="esWaAvatarBg" x1="14" y1="10" x2="66" y2="70" gradientUnits="userSpaceOnUse">
                        <stop offset="0%" stop-color="#0062ff"/>
                        <stop offset="100%" stop-color="#0b1120"/>
                    </linearGradient>
                    <clipPath id="esWaAvatarClip">
                        <circle cx="38" cy="40" r="28"/>
                    </clipPath>
                </defs>
                <circle class="wa-float-ring" cx="38" cy="40" r="28" stroke="#25D366" stroke-width="2.5"/>
                <g class="wa-float-bob">
                    <circle cx="38" cy="40" r="28" fill="url(#esWaAvatarBg)"/>
                    <g clip-path="url(#esWaAvatarClip)">
                        <path d="M16 69C16 57.5 24.5 52 38 52C51.5 52 60 57.5 60 69V74H16V69Z" fill="#1e293b"/>
                        <path d="M31 52L38 61L45 52" fill="#ffffff"/>
                        <path d="M36.5 55.5L38 62.5L39.5 55.5" fill="#0062ff"/>
                        <circle cx="48" cy="60.5" r="2.2" fill="#a3e635"/>
                        <rect x="34" y="45" width="8" height="9" rx="4" fill="#f7c8a4"/>
                        <path d="M23 36C23 26.8 29.7 20 38 20C46.3 20 53 26.8 53 36" stroke="#a3e635" stroke-width="3.2" stroke-linecap="round"/>
                        <circle cx="38" cy="36" r="12.5" fill="#ffd7b8"/>
                        <path d="M25.5 34.5C25.5 26.8 30.8 22 38.4 22C45.6 22 50.5 26.5 50.5 34C48.2 31.2 44.5 29.8 39.2 29.8C33.8 29.8 29.2 31.6 25.5 34.5Z" fill="#111827"/>
                        <rect x="21.5" y="33" width="4.5" height="9" rx="2.2" fill="#111827" stroke="#a3e635" stroke-width="1.2"/>
                        <rect x="50" y="33" width="4.5" height="9" rx="2.2" fill="#111827" stroke="#a3e635" stroke-width="1.2"/>
                        <g class="wa-avatar-eyes">
                            <circle cx="33.5" cy="36.2" r="1.7" fill="#111827"/>
                            <circle cx="42.5" cy="36.2" r="1.7" fill="#111827"/>
                            <circle cx="34.1" cy="35.6" r="0.55" fill="#ffffff"/>
                            <circle cx="43.1" cy="35.6" r="0.55" fill="#ffffff"/>
                        </g>
                        <ellipse cx="30.2" cy="39.2" rx="2" ry="1.1" fill="#fb7185" fill-opacity="0.45"/>
                        <ellipse cx="45.8" cy="39.2" rx="2" ry="1.1" fill="#fb7185" fill-opacity="0.45"/>
                        <path d="M34.5 41.2C35.8 43 40.2 43 41.5 41.2" stroke="#111827" stroke-width="1.8" stroke-linecap="round"/>
                        <path d="M51.5 40.5C50 43.8 46.5 44.8 42.5 44.5" stroke="#111827" stroke-width="1.6" stroke-linecap="round"/>
                        <circle cx="42" cy="44.4" r="1.6" fill="#0062ff"/>
                    </g>
                    <circle cx="38" cy="40" r="28" stroke="white" stroke-width="2.5"/>
                    <g class="wa-avatar-wave">
                        <circle cx="15" cy="54" r="7" fill="#ffd7b8" stroke="#111827" stroke-width="1.8"/>
                        <path d="M12.5 51.5V48.5M15 51V47.5M17.5 52V49" stroke="#111827" stroke-width="1.5" stroke-linecap="round"/>
                    </g>
                    <circle cx="60" cy="59" r="12.5" fill="#25D366" stroke="white" stroke-width="2.5"/>
                    <path d="M60 52.3C56.3 52.3 53.3 55.2 53.3 58.9C53.3 60.2 53.7 61.4 54.4 62.4L53.6 65.4L56.7 64.6C57.7 65.1 58.8 65.5 60 65.5C63.7 65.5 66.7 62.6 66.7 58.9C66.7 55.2 63.7 52.3 60 52.3Z"
                          stroke="white" stroke-width="1.6" stroke-linejoin="round"/>
                    <path d="M57.9 56.3C57.6 56.3 57.2 56.5 56.9 56.8C56.6 57.1 56.3 57.6 56.3 58.5C56.3 59.4 57 60.3 57.1 60.5C57.2 60.6 58.4 62.5 60.3 63.2C61.9 63.8 62.3 63.6 62.7 63.5C63.1 63.5 63.8 63 64 62.5C64.2 62 64.2 61.6 64.1 61.5C64 61.4 63.8 61.3 63.5 61.2C63.2 61 62.3 60.6 62.1 60.5C61.9 60.4 61.7 60.4 61.6 60.6C61.4 60.9 61 61.4 60.9 61.6C60.7 61.7 60.6 61.7 60.3 61.6C60.1 61.5 59.3 61.2 58.4 60.4C57.8 59.8 57.3 59.1 57.2 58.8C57.1 58.6 57.2 58.5 57.3 58.3C57.4 58.2 57.6 58 57.7 57.9C57.8 57.8 57.9 57.6 58 57.5C58 57.3 58 57.2 57.9 57.1C57.9 56.9 57.6 56.3 57.9 56.3Z"
                          fill="white"/>
                </g>
            </svg>
        </span>
    </a>
    @endif
</body>

</html>
