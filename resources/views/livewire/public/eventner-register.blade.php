@php
    $siteTitle = get_setting('site_title', 'Berbaris App');
    $selectedPlanObj = $plans->firstWhere('slug', $plan);
    $selectedPlanPrice = (int) ($selectedPlanObj?->price ?? 0);
    $selectedPlanTotal = max(0, $selectedPlanPrice - (int) $voucherDiscount);
@endphp

<div class="flex min-h-screen flex-col bg-surface">
    {{-- Topbar minimal: selaras dengan / dan /login --}}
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
                <a href="{{ route('login') }}" class="btn-ghost py-2 text-xs sm:text-sm">
                    Masuk
                </a>
            </div>
        </div>
    </header>

    <main class="flex-1 border-b-4 border-secondary px-4 py-8 sm:px-6 lg:py-12">
        <div class="container-landing">
            @if($showPayment)
                {{-- ================= Pembayaran QRIS ================= --}}
                <div class="mx-auto w-full max-w-md rounded-2xl border border-outline-variant/70 bg-white p-7 shadow-[0_12px_36px_rgba(17,24,39,0.06)] sm:p-8">
                    <div class="text-center">
                        <span class="mx-auto flex h-12 w-12 items-center justify-center rounded-xl bg-primary/10 text-primary">
                            <i class="ti ti-qrcode text-2xl"></i>
                        </span>
                        <h1 class="mt-4 font-display text-2xl font-extrabold text-deep-slate">Bayar Pendaftaran</h1>
                        <p class="mt-1.5 text-sm text-on-surface-variant">Scan QRIS untuk mengaktifkan akun eventner.</p>
                    </div>

                    <div class="mt-6 rounded-xl border border-outline-variant/55 bg-surface p-4">
                        <div class="flex items-center justify-between pb-2.5 text-sm">
                            <span class="text-on-surface-variant">Paket</span>
                            <span class="font-semibold text-deep-slate">{{ $selectedPlanObj?->name ?? 'Berbayar' }}</span>
                        </div>
                        @if($voucherDiscount > 0)
                            <div class="flex items-center justify-between pb-2.5 text-sm">
                                <span class="text-on-surface-variant">Diskon <span class="font-mono text-xs">{{ $voucherLabel }}</span></span>
                                <span class="font-semibold text-[#5a7d00]">&minus; Rp {{ number_format($voucherDiscount, 0, ',', '.') }}</span>
                            </div>
                        @endif
                        <div class="flex items-center justify-between border-t border-outline-variant/50 pt-2.5">
                            <span class="text-sm font-medium text-on-surface-variant">Total</span>
                            <span class="font-display text-xl font-extrabold text-primary">Rp {{ number_format($paymentAmount, 0, ',', '.') }}</span>
                        </div>
                    </div>

                    @if($paymentQrUrl)
                        <div class="mt-5 rounded-xl border border-outline-variant/60 bg-white p-4 text-center">
                            <img src="{{ $paymentQrUrl }}" alt="QRIS" class="mx-auto" style="width: 220px; height: 220px; object-fit: contain;">
                        </div>
                    @endif

                    <p class="mt-4 text-center text-sm text-on-surface-variant">
                        Scan QRIS di atas menggunakan aplikasi e-wallet atau mobile banking.
                    </p>

                    <button type="button" class="btn-primary mt-5 min-h-[46px] w-full" wire:click="checkPayment" wire:loading.attr="disabled" wire:target="checkPayment">
                        <span wire:loading.remove wire:target="checkPayment"><i class="ti ti-refresh"></i> Cek Pembayaran</span>
                        <span wire:loading wire:target="checkPayment"><i class="ti ti-loader-2 animate-spin"></i> Memeriksa...</span>
                    </button>

                    @error('payment')
                        <div class="mt-4 rounded-xl border border-error/25 bg-error/5 px-4 py-3 text-sm text-error">
                            <i class="ti ti-alert-circle"></i> {{ $message }}
                        </div>
                    @enderror

                    <p class="mt-4 text-center text-xs text-on-surface-variant/80">
                        <i class="ti ti-info-circle"></i> Halaman ini otomatis mengecek pembayaran. Klik tombol di atas untuk mengecek manual.
                    </p>
                </div>
            @else
                {{-- ================= Form Pendaftaran ================= --}}
                <div class="grid grid-cols-1 items-start gap-8 lg:grid-cols-[22rem_minmax(0,1fr)] lg:gap-10">

                    {{-- Kolom Kiri Sticky: Brand + Ilustrasi Isometrik Peluncuran Event + Ringkasan Paket --}}
                    <aside class="lg:sticky lg:top-24">
                        <span class="overline">
                            <span class="h-px w-6 bg-primary"></span>
                            Akun Eventner
                        </span>
                        <h1 class="mt-3 font-display text-3xl font-extrabold leading-[1.12] tracking-tight text-deep-slate">
                            Mulai kelola event Anda hari ini.
                        </h1>
                        <p class="mt-3 text-sm leading-relaxed text-on-surface-variant">
                            Buat akun penyelenggara, pilih paket, lalu kelola lomba dari pendaftaran, barak peserta, sampai pengumuman juara.
                        </p>

                        {{-- Ilustrasi Isometrik Bergerak (native SVG SMIL): Peluncuran Event Baru --}}
                        <div class="my-5 hidden max-w-[330px] lg:block">
                            <svg viewBox="0 0 460 270" fill="none" xmlns="http://www.w3.org/2000/svg" class="block h-auto w-full overflow-visible" role="img" aria-label="Ilustrasi isometrik peluncuran event baru: checklist setup, bendera start, dan piala juara">
                                <defs>
                                    <filter id="regGlow" x="-20%" y="-20%" width="140%" height="160%">
                                        <feGaussianBlur stdDeviation="12"/>
                                    </filter>
                                    <filter id="regShadow" x="-12%" y="-12%" width="124%" height="135%">
                                        <feDropShadow dx="0" dy="10" stdDeviation="8" flood-color="#0f172a" flood-opacity="0.11"/>
                                    </filter>
                                    <filter id="regPropShadow" x="-20%" y="-20%" width="140%" height="150%">
                                        <feDropShadow dx="0" dy="6" stdDeviation="4" flood-color="#0f172a" flood-opacity="0.13"/>
                                    </filter>
                                    <linearGradient id="regBlueTop" x1="40" y1="150" x2="420" y2="235" gradientUnits="userSpaceOnUse">
                                        <stop offset="0%" stop-color="#7dd3fc"/>
                                        <stop offset="55%" stop-color="#38bdf8"/>
                                        <stop offset="100%" stop-color="#0062ff"/>
                                    </linearGradient>
                                    <linearGradient id="regBlueSide" x1="40" y1="180" x2="420" y2="255" gradientUnits="userSpaceOnUse">
                                        <stop offset="0%" stop-color="#0284c7"/>
                                        <stop offset="100%" stop-color="#0048be"/>
                                    </linearGradient>
                                    <linearGradient id="regStageTop" x1="90" y1="90" x2="380" y2="210" gradientUnits="userSpaceOnUse">
                                        <stop offset="0%" stop-color="#fffbeb"/>
                                        <stop offset="55%" stop-color="#fef3c7"/>
                                        <stop offset="100%" stop-color="#fde68a"/>
                                    </linearGradient>
                                    <linearGradient id="regStageSide" x1="90" y1="150" x2="380" y2="225" gradientUnits="userSpaceOnUse">
                                        <stop offset="0%" stop-color="#fbbf24"/>
                                        <stop offset="100%" stop-color="#d97706"/>
                                    </linearGradient>
                                    <linearGradient id="regGold" x1="0%" y1="0%" x2="100%" y2="100%">
                                        <stop offset="0%" stop-color="#fef08a"/>
                                        <stop offset="50%" stop-color="#facc15"/>
                                        <stop offset="100%" stop-color="#d97706"/>
                                    </linearGradient>
                                </defs>

                                <ellipse cx="230" cy="236" rx="156" ry="34" fill="#38bdf8" opacity="0.28" filter="url(#regGlow)">
                                    <animate attributeName="rx" values="156;142;156" dur="4.2s" repeatCount="indefinite"/>
                                    <animate attributeName="opacity" values="0.3;0.16;0.3" dur="4.2s" repeatCount="indefinite"/>
                                </ellipse>

                                <g>
                                    <animateTransform attributeName="transform" type="translate" values="0 0; 0 -8; 0 0" keySplines="0.45 0.05 0.55 0.95; 0.45 0.05 0.55 0.95" calcMode="spline" dur="4.2s" repeatCount="indefinite"/>

                                    <path d="M58 176 C48 171 48 162 58 157 L206 83 C220 76 240 76 254 83 L402 157 C412 162 412 171 402 176 L254 250 C240 257 220 257 206 250 Z" fill="url(#regBlueSide)" transform="translate(0 10)"/>
                                    <path d="M58 176 C48 171 48 162 58 157 L206 83 C220 76 240 76 254 83 L402 157 C412 162 412 171 402 176 L254 250 C240 257 220 257 206 250 Z" fill="url(#regBlueTop)"/>

                                    <g filter="url(#regShadow)">
                                        <path d="M84 146 C74 141 74 132 84 127 L208 65 C222 58 240 58 254 65 L378 127 C388 132 388 141 378 146 L254 208 C240 215 222 215 208 208 Z" fill="url(#regStageSide)" transform="translate(0 13)"/>
                                        <path d="M84 146 C74 141 74 132 84 127 L208 65 C222 58 240 58 254 65 L378 127 C388 132 388 141 378 146 L254 208 C240 215 222 215 208 208 Z" fill="url(#regStageTop)"/>
                                    </g>

                                    {{-- Papan Checklist Setup --}}
                                    <g transform="translate(116 32)" filter="url(#regPropShadow)">
                                        <rect x="0" y="10" width="122" height="104" rx="12" fill="#ffffff" stroke="#e2e8f0" stroke-width="2"/>
                                        <rect x="0" y="10" width="122" height="20" rx="10" fill="#0f172a"/>
                                        <circle cx="14" cy="20" r="3" fill="#a3e635"/>
                                        <rect x="24" y="17.5" width="54" height="5" rx="2.5" fill="rgba(255,255,255,0.85)"/>

                                        <circle cx="20" cy="48" r="8" fill="#a3e635"/>
                                        <path d="M16.5 48 L19 50.5 L24 45.5" stroke="#0f172a" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"/>
                                        <rect x="36" y="44" width="68" height="7" rx="3.5" fill="#1e293b"/>

                                        <circle cx="20" cy="72" r="8" fill="#0062ff">
                                            <animate attributeName="opacity" values="1;0.5;1" dur="1.8s" repeatCount="indefinite"/>
                                        </circle>
                                        <path d="M16.5 72 L19 74.5 L24 69.5" stroke="#ffffff" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"/>
                                        <rect x="36" y="68" width="56" height="7" rx="3.5" fill="#3b82f6"/>

                                        <circle cx="20" cy="96" r="8" fill="#a3e635">
                                            <animate attributeName="opacity" values="0.35;1;0.35" dur="2.6s" repeatCount="indefinite"/>
                                        </circle>
                                        <path d="M16.5 96 L19 98.5 L24 93.5" stroke="#0f172a" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"/>
                                        <rect x="36" y="92" width="62" height="7" rx="3.5" fill="#94a3b8"/>
                                    </g>

                                    {{-- Panji Start Event --}}
                                    <g transform="translate(274 26)" filter="url(#regPropShadow)">
                                        <ellipse cx="14" cy="118" rx="18" ry="8" fill="#92400e" opacity="0.18"/>
                                        <rect x="11" y="16" width="6" height="102" rx="3" fill="#334155"/>
                                        <circle cx="14" cy="14" r="5" fill="#a3e635" stroke="#0f172a" stroke-width="1.5"/>
                                        <path d="M17 20 L84 36 L17 58 Z" fill="#0062ff" stroke="#ffffff" stroke-width="2" stroke-linejoin="round">
                                            <animate attributeName="d" values="M17 20 L84 36 L17 58 Z; M17 20 L76 31 L17 58 Z; M17 20 L84 36 L17 58 Z" dur="2.0s" repeatCount="indefinite"/>
                                        </path>
                                        <path d="M26 34 L52 40" stroke="#a3e635" stroke-width="3.5" stroke-linecap="round"/>
                                    </g>

                                    {{-- Piala Mini Melayang --}}
                                    <g transform="translate(222 126)">
                                        <ellipse cx="22" cy="52" rx="20" ry="8" fill="#92400e" opacity="0.16"/>
                                        <g filter="url(#regPropShadow)">
                                            <animateTransform attributeName="transform" type="translate" values="0 0; 0 -7; 0 0" keySplines="0.45 0.05 0.55 0.95; 0.45 0.05 0.55 0.95" calcMode="spline" dur="2.8s" repeatCount="indefinite"/>
                                            <path d="M8 8 L36 8 L31 28 Q22 36 13 28 Z" fill="url(#regGold)"/>
                                            <rect x="19" y="29" width="6" height="11" rx="2" fill="#d97706"/>
                                            <ellipse cx="22" cy="42" rx="11" ry="4" fill="#b45309"/>
                                        </g>
                                    </g>
                                </g>
                            </svg>
                        </div>

                        {{-- Kartu Ringkasan Pilihan (tanpa border tebal di atas) --}}
                        <div class="mt-4 rounded-2xl border border-outline-variant/70 bg-white p-5 shadow-[0_6px_20px_rgba(17,24,39,0.04)]">
                            <div class="flex items-center justify-between text-xs font-bold text-deep-slate">
                                <span>Ringkasan Pilihan</span>
                                <span class="font-medium text-on-surface-variant">Sekali bayar / event</span>
                            </div>
                            <div class="mt-3 flex items-center justify-between text-sm text-on-surface-variant">
                                <span>Paket dipilih</span>
                                <strong class="text-deep-slate">{{ $selectedPlanObj?->name ?? 'Belum dipilih' }}</strong>
                            </div>
                            @if($voucherDiscount > 0 && $selectedPlanPrice > 0)
                                <div class="mt-2 flex items-center justify-between text-sm text-[#5a7d00]">
                                    <span>Diskon <span class="font-mono text-xs">{{ $voucherLabel }}</span></span>
                                    <strong>&minus; Rp {{ number_format($voucherDiscount, 0, ',', '.') }}</strong>
                                </div>
                            @endif
                            <div class="mt-3 flex items-baseline justify-between border-t border-outline-variant/55 pt-3">
                                <span class="text-sm font-semibold text-on-surface-variant">Total Bayar</span>
                                <span class="font-display text-xl font-extrabold text-primary">
                                    Rp {{ number_format($selectedPlanTotal, 0, ',', '.') }}
                                </span>
                            </div>
                        </div>

                        <ul class="mt-5 hidden space-y-2.5 text-xs font-medium text-on-surface-variant lg:block">
                            <li class="flex items-center gap-2"><i class="ti ti-circle-check text-base text-primary"></i> Aktif langsung setelah pendaftaran / bayar QRIS</li>
                            <li class="flex items-center gap-2"><i class="ti ti-circle-check text-base text-primary"></i> Gratis portal Magic Link untuk setiap sekolah</li>
                            <li class="flex items-center gap-2"><i class="ti ti-circle-check text-base text-primary"></i> Dukungan tim teknis saat persiapan &amp; hari-H</li>
                        </ul>
                    </aside>

                    {{-- Kolom Kanan: Kartu Form Pendaftaran (tanpa border tebal di atas) --}}
                    <section class="rounded-2xl border border-outline-variant/70 bg-white p-6 shadow-[0_10px_32px_rgba(17,24,39,0.06)] sm:p-8">
                        <h2 class="font-display text-2xl font-extrabold text-deep-slate">Daftar akun eventner baru</h2>
                        <p class="mt-1.5 text-sm text-on-surface-variant">Pilih paket, lalu isi data akun dan event Anda.</p>

                        @if(session('error'))
                            <div class="mt-5 rounded-xl border border-error/25 bg-error/5 px-4 py-3">
                                <div class="flex items-start gap-2.5">
                                    <i class="ti ti-alert-circle mt-0.5 text-lg text-error shrink-0"></i>
                                    <p class="text-sm text-error">{{ session('error') }}</p>
                                </div>
                            </div>
                        @endif

                        <form wire:submit="save" class="mt-7 space-y-7">

                            {{-- ---------- 1. Pilih Paket ---------- --}}
                            <div>
                                <div class="flex items-center justify-between gap-2">
                                    <span class="inline-flex items-center gap-2 font-display text-xs font-extrabold uppercase tracking-wider text-deep-slate">
                                        <span class="flex h-5 w-5 items-center justify-center rounded-md bg-primary/10 text-[11px] font-extrabold text-primary">1</span>
                                        Pilih Paket <span class="text-error">*</span>
                                    </span>
                                    <span class="text-xs text-on-surface-variant">Sekali bayar per event</span>
                                </div>

                                <div class="mt-3 grid gap-3 sm:grid-cols-2">
                                    @foreach($plans as $planOption)
                                        @php $selected = $plan === $planOption->slug; @endphp
                                        <label wire:key="plan-{{ $planOption->slug }}"
                                               wire:click="$set('plan', '{{ $planOption->slug }}')" role="button"
                                               class="relative flex cursor-pointer flex-col rounded-xl border-2 bg-surface-container-lowest p-4 transition-all duration-200
                                                      {{ $selected
                                                            ? 'border-primary bg-primary/[0.02] shadow-[0_8px_24px_rgba(0,98,255,0.14)]'
                                                            : ($planOption->highlight ? 'border-secondary/80 hover:border-secondary' : 'border-outline-variant/60 hover:border-primary/40') }}">

                                            <span class="absolute right-3 top-3 flex h-5 w-5 items-center justify-center rounded-full border-2 {{ $selected ? 'border-primary bg-primary text-white' : 'border-outline-variant' }}">
                                                @if($selected)<i class="ti ti-check text-xs"></i>@endif
                                            </span>

                                            <div class="flex items-center gap-2 pr-7">
                                                <span class="flex h-8 w-8 shrink-0 items-center justify-center rounded-lg {{ $selected ? 'bg-primary/10 text-primary' : 'bg-surface-container-low text-on-surface-variant' }}">
                                                    <i class="ti {{ $planOption->is_free ? 'ti-gift' : 'ti-crown' }} text-lg"></i>
                                                </span>
                                                <span class="font-display text-sm font-bold {{ $selected ? 'text-primary' : 'text-deep-slate' }}">{{ $planOption->name }}</span>
                                            </div>

                                            <div class="mt-3">
                                                <span class="font-display text-xl font-extrabold {{ $selected ? 'text-primary' : 'text-deep-slate' }}">
                                                    Rp {{ number_format($planOption->price, 0, ',', '.') }}
                                                </span>
                                                @if($planOption->highlight)
                                                    <span class="chip ml-1 align-middle">Rekomendasi</span>
                                                @endif
                                            </div>

                                            <p class="mt-1 text-xs text-on-surface-variant">
                                                {{ $planOption->is_free ? 'Trial 3 hari, fitur terbatas' : ($planOption->description ?? 'Bayar sekali, akses fitur paket') }}
                                            </p>

                                            @unless($planOption->is_free)
                                                @php $featureKeys = $planOption->features->take(3)->pluck('feature_key'); @endphp
                                                @if($featureKeys->isNotEmpty())
                                                    <ul class="mt-3 space-y-1.5 border-t border-outline-variant/50 pt-3 text-xs text-on-surface-variant">
                                                        @foreach($featureKeys as $key)
                                                            <li class="flex items-start gap-1.5">
                                                                <i class="ti ti-check mt-0.5 shrink-0 text-[#5a7d00]"></i>
                                                                <span>{{ config("eventner_features.{$key}.label", $key) }}</span>
                                                            </li>
                                                        @endforeach
                                                    </ul>
                                                @endif
                                            @endunless
                                        </label>
                                    @endforeach
                                </div>

                                @error('plan')
                                    <p class="mt-2 text-xs text-error"><i class="ti ti-alert-circle"></i> {{ $message }}</p>
                                @enderror
                            </div>

                            {{-- ---------- Kode Promo ---------- --}}
                            <div>
                                <label for="kodePromo" class="mb-1.5 block text-sm font-semibold text-deep-slate">
                                    Kode Promo <span class="font-normal text-on-surface-variant">(Opsional)</span>
                                </label>
                                <div class="flex gap-2">
                                    <input type="text" wire:model.blur="kodePromo" wire:keydown.enter.prevent="applyPromo" id="kodePromo"
                                           placeholder="Punya kode promo? Masukkan di sini"
                                           class="field-input w-full font-mono uppercase tracking-wide @error('kodePromo') border-error @enderror">
                                    <button type="button" wire:click="applyPromo" wire:loading.attr="disabled" wire:target="applyPromo"
                                            class="shrink-0 rounded-lg border border-outline-variant/70 px-4 text-sm font-semibold text-deep-slate transition-colors hover:border-primary/50 hover:text-primary cursor-pointer">
                                        Terapkan
                                    </button>
                                </div>
                                @if($voucherError)
                                    <p class="mt-2 text-xs text-error"><i class="ti ti-alert-circle"></i> {{ $voucherError }}</p>
                                @elseif($voucherId && $voucherDiscount > 0)
                                    <p class="mt-2 text-xs text-[#5a7d00]">
                                        <i class="ti ti-circle-check"></i>
                                        Kode <strong class="font-mono">{{ $voucherLabel }}</strong> diterapkan &mdash; hemat
                                        Rp {{ number_format($voucherDiscount, 0, ',', '.') }}
                                    </p>
                                @endif
                            </div>

                            {{-- ---------- 2. Data Akun ---------- --}}
                            <div class="space-y-4 border-t border-outline-variant/55 pt-6">
                                <span class="inline-flex items-center gap-2 font-display text-xs font-extrabold uppercase tracking-wider text-deep-slate">
                                    <span class="flex h-5 w-5 items-center justify-center rounded-md bg-primary/10 text-[11px] font-extrabold text-primary">2</span>
                                    Data Akun Panitia
                                </span>

                                <div>
                                    <label for="name" class="mb-1.5 block text-sm font-semibold text-deep-slate">
                                        Nama Lengkap <span class="text-error">*</span>
                                    </label>
                                    <input type="text" wire:model.blur="name" id="name"
                                           class="field-input w-full @error('name') border-error @enderror"
                                           placeholder="Nama penyelenggara">
                                    @error('name') <p class="mt-1.5 text-xs text-error">{{ $message }}</p> @enderror
                                </div>

                                <div class="grid gap-4 sm:grid-cols-2">
                                    <div>
                                        <label for="username" class="mb-1.5 block text-sm font-semibold text-deep-slate">
                                            Username <span class="text-error">*</span>
                                        </label>
                                        <input type="text" wire:model.blur="username" id="username"
                                               class="field-input w-full @error('username') border-error @enderror"
                                               placeholder="contoh: eventku2026">
                                        @error('username') <p class="mt-1.5 text-xs text-error">{{ $message }}</p> @enderror
                                    </div>
                                    <div>
                                        <label for="email" class="mb-1.5 block text-sm font-semibold text-deep-slate">
                                            Email <span class="text-error">*</span>
                                        </label>
                                        <input type="email" wire:model.blur="email" id="email"
                                               class="field-input w-full @error('email') border-error @enderror"
                                               placeholder="email@contoh.com">
                                        @error('email') <p class="mt-1.5 text-xs text-error">{{ $message }}</p> @enderror
                                    </div>
                                </div>

                                <div>
                                    <label for="no_hp" class="mb-1.5 block text-sm font-semibold text-deep-slate">
                                        Nomor HP / WhatsApp <span class="text-error">*</span>
                                    </label>
                                    <input type="tel" wire:model.blur="no_hp" id="no_hp" inputmode="tel"
                                           class="field-input w-full @error('no_hp') border-error @enderror"
                                           placeholder="08123456789">
                                    @error('no_hp')
                                        <p class="mt-1.5 text-xs text-error">{{ $message }}</p>
                                    @else
                                        <p class="mt-1.5 text-xs text-on-surface-variant">
                                            Nomor WhatsApp aktif. Dipakai admin untuk menghubungi Anda soal pendaftaran &amp; pembayaran.
                                        </p>
                                    @enderror
                                </div>

                                <div class="grid gap-4 sm:grid-cols-2">
                                    <div x-data="{ showPw: false }">
                                        <label for="password" class="mb-1.5 block text-sm font-semibold text-deep-slate">
                                            Password <span class="text-error">*</span>
                                        </label>
                                        <div class="relative">
                                            <input :type="showPw ? 'text' : 'password'" wire:model.blur="password" id="password"
                                                   class="field-input w-full pr-11 @error('password') border-error @enderror"
                                                   placeholder="Min. 8 karakter" autocomplete="new-password">
                                            <button type="button" @click="showPw = !showPw"
                                                    class="absolute right-2.5 top-1/2 -translate-y-1/2 rounded-md p-1.5 text-on-surface-variant hover:text-deep-slate cursor-pointer"
                                                    aria-label="Tampilkan atau sembunyikan password">
                                                <i class="ti text-lg" :class="showPw ? 'ti-eye-off' : 'ti-eye'"></i>
                                            </button>
                                        </div>
                                        @error('password') <p class="mt-1.5 text-xs text-error">{{ $message }}</p> @enderror
                                    </div>
                                    <div x-data="{ showPw2: false }">
                                        <label for="password_confirmation" class="mb-1.5 block text-sm font-semibold text-deep-slate">
                                            Konfirmasi Password <span class="text-error">*</span>
                                        </label>
                                        <div class="relative">
                                            <input :type="showPw2 ? 'text' : 'password'" wire:model.blur="password_confirmation" id="password_confirmation"
                                                   class="field-input w-full pr-11" placeholder="Ulangi password" autocomplete="new-password">
                                            <button type="button" @click="showPw2 = !showPw2"
                                                    class="absolute right-2.5 top-1/2 -translate-y-1/2 rounded-md p-1.5 text-on-surface-variant hover:text-deep-slate cursor-pointer"
                                                    aria-label="Tampilkan atau sembunyikan konfirmasi password">
                                                <i class="ti text-lg" :class="showPw2 ? 'ti-eye-off' : 'ti-eye'"></i>
                                            </button>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            {{-- ---------- 3. Data Event ---------- --}}
                            <div class="space-y-4 border-t border-outline-variant/55 pt-6">
                                <span class="inline-flex items-center gap-2 font-display text-xs font-extrabold uppercase tracking-wider text-deep-slate">
                                    <span class="flex h-5 w-5 items-center justify-center rounded-md bg-primary/10 text-[11px] font-extrabold text-primary">3</span>
                                    Informasi Event
                                </span>

                                <div class="grid gap-4 sm:grid-cols-2">
                                    <div>
                                        <label for="nama_event" class="mb-1.5 block text-sm font-semibold text-deep-slate">
                                            Nama Event <span class="text-error">*</span>
                                        </label>
                                        <input type="text" wire:model.blur="nama_event" id="nama_event"
                                               class="field-input w-full @error('nama_event') border-error @enderror"
                                               placeholder="Misal: Lomba PBB Tingkat Kabupaten 2026">
                                        @error('nama_event') <p class="mt-1.5 text-xs text-error">{{ $message }}</p> @enderror
                                    </div>

                                    <div>
                                        <label for="lokasi" class="mb-1.5 block text-sm font-semibold text-deep-slate">
                                            Lokasi Event <span class="text-error">*</span>
                                        </label>
                                        <input type="text" wire:model.blur="lokasi" id="lokasi"
                                               class="field-input w-full @error('lokasi') border-error @enderror"
                                               placeholder="Misal: Lapangan Upacara SMAN 1 Sukaresmi">
                                        @error('lokasi') <p class="mt-1.5 text-xs text-error">{{ $message }}</p> @enderror
                                    </div>
                                </div>
                            </div>

                            {{-- ---------- Syarat & Ketentuan ---------- --}}
                            <div class="border-t border-outline-variant/55 pt-5">
                                <label class="flex cursor-pointer items-start gap-3 text-sm text-on-surface-variant">
                                    <input type="checkbox" wire:model="agreeTerms" id="agreeTerms"
                                           class="mt-0.5 h-4 w-4 rounded border-cool-gray/40 text-primary focus:ring-2 focus:ring-primary/30">
                                    <span>
                                        Saya menyetujui
                                        <a href="{{ route('terms') }}" target="_blank" class="font-semibold text-primary hover:underline">syarat &amp; ketentuan</a>
                                        dan
                                        <a href="{{ route('privacy') }}" target="_blank" class="font-semibold text-primary hover:underline">kebijakan privasi</a>
                                        yang berlaku.
                                    </span>
                                </label>
                                @error('agreeTerms') <p class="mt-1.5 text-xs text-error">{{ $message }}</p> @enderror
                            </div>

                            <button type="submit" class="btn-primary min-h-[46px] w-full" wire:loading.attr="disabled" wire:target="save">
                                <span wire:loading.remove wire:target="save" class="inline-flex items-center gap-2">
                                    Daftar Sekarang <i class="ti ti-arrow-right text-base"></i>
                                </span>
                                <span wire:loading wire:target="save" class="inline-flex items-center gap-2">
                                    <i class="ti ti-loader-2 animate-spin text-base"></i> Memproses...
                                </span>
                            </button>
                        </form>

                        <div class="mt-6 border-t border-outline-variant/55 pt-5 text-center">
                            <p class="text-sm text-on-surface-variant">
                                Sudah punya akun?
                                <a href="{{ route('login') }}" class="font-bold text-primary hover:underline">Masuk</a>
                            </p>
                        </div>
                    </section>
                </div>
            @endif
        </div>
    </main>

    <footer class="bg-white py-3.5 text-center text-xs text-on-surface-variant/80">
        &copy; {{ date('Y') }} {{ $siteTitle }}
    </footer>
</div>
