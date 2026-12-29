@php
    $openAt = $eventner->registration_open_at ? \Carbon\Carbon::parse($eventner->registration_open_at) : null;
    $waitlistCount = $eventner->waitlists_count ?? 0;
    $waHref = $eventner->link_whatsapp
        ? (\Illuminate\Support\Str::startsWith($eventner->link_whatsapp, ['http://', 'https://'])
            ? $eventner->link_whatsapp
            : 'https://wa.me/' . preg_replace('/[^0-9]/', '', $eventner->link_whatsapp))
        : null;
@endphp

<div class="min-h-screen bg-surface text-on-surface">

    {{-- ========== 1. SPLIT SHOWCASE HERO (7:5, Putih + Garis Bawah Secondary 4px — selaras subdomain biasa) ========== --}}
    <section id="info-top" class="border-b-4 border-secondary bg-white">
        <div class="container-landing py-7 md:py-11">
            <div class="grid grid-cols-1 items-center gap-8 lg:grid-cols-12 lg:gap-10">

                {{-- Kolom Kiri (7/12) --}}
                <div class="min-w-0 lg:col-span-7">
                    <div class="mb-3.5 flex flex-wrap items-center gap-2">
                        <nav class="flex flex-wrap items-center gap-1.5 text-xs font-medium text-on-surface-variant" aria-label="Breadcrumb">
                            <a href="{{ route('public.eventners') }}" class="text-decoration-none transition-colors hover:text-primary">Event</a>
                            @if($eventner->tingkat_perlombaan)
                                <i class="ti ti-chevron-right text-outline" aria-hidden="true"></i>
                                <span>{{ $eventner->tingkat_perlombaan }}</span>
                            @endif
                        </nav>

                        <span class="inline-flex items-center gap-1 rounded-full bg-amber-100 px-3 py-0.5 text-xs font-bold text-amber-900">
                            <i class="ti ti-lock text-amber-700" aria-hidden="true"></i>
                            Segera Hadir &middot; Detail Terkunci
                        </span>
                    </div>

                    @if($eventner->diselenggarakan_oleh || $eventner->logo_event)
                        <div class="mb-3 inline-flex items-center gap-2.5">
                            @if($eventner->logo_event)
                                <img src="{{ asset('storage/' . $eventner->logo_event) }}" alt="{{ $eventner->nama_event }}"
                                     class="h-10 w-10 shrink-0 rounded-xl border border-outline-variant/50 object-cover">
                            @else
                                <span class="grid h-10 w-10 shrink-0 place-items-center rounded-xl bg-deep-slate font-display text-sm font-extrabold text-secondary" aria-hidden="true">
                                    {{ strtoupper(substr($eventner->diselenggarakan_oleh ?: $eventner->nama_event, 0, 2)) }}
                                </span>
                            @endif
                            <p class="text-xs text-on-surface-variant sm:text-sm">
                                Diselenggarakan oleh
                                <strong class="inline-flex items-center gap-1 font-bold text-deep-slate">
                                    <span>{{ $eventner->diselenggarakan_oleh ?: app_name() }}</span>
                                    @if($eventner->is_verified)
                                        <x-verified-badge size="sm" />
                                    @endif
                                </strong>
                            </p>
                        </div>
                    @endif

                    <h1 class="font-display text-3xl font-extrabold leading-[1.06] tracking-tight text-deep-slate sm:text-4xl lg:text-[46px] break-words">
                        {{ $eventner->nama_event }}
                    </h1>

                    {{-- Ledger 3 Fakta Ringkas --}}
                    <dl class="mt-6 grid grid-cols-1 gap-4 border-y border-outline-variant/50 py-4 sm:grid-cols-3 sm:gap-0">
                        <div class="sm:pr-4">
                            <dt class="font-mono text-[11px] font-semibold uppercase tracking-wider text-on-surface-variant">Pelaksanaan</dt>
                            <dd class="mt-1 font-display text-sm font-extrabold text-on-surface-variant sm:text-[15px]">
                                Segera diumumkan
                            </dd>
                        </div>

                        <div class="sm:border-l sm:border-outline-variant/50 sm:px-4">
                            <dt class="font-mono text-[11px] font-semibold uppercase tracking-wider text-on-surface-variant">Lokasi Venue</dt>
                            <dd class="mt-1 font-display text-sm font-extrabold text-on-surface-variant sm:text-[15px]">
                                Segera diumumkan
                            </dd>
                        </div>

                        <div class="sm:border-l sm:border-outline-variant/50 sm:pl-4">
                            <dt class="font-mono text-[11px] font-semibold uppercase tracking-wider text-on-surface-variant">Pembukaan Pendaftaran</dt>
                            <dd class="mt-1 font-display text-sm font-extrabold text-deep-slate sm:text-[15px]">
                                {{ $openAt ? $openAt->translatedFormat('d M Y, H:i') . ' WIB' : 'Segera dibuka' }}
                            </dd>
                            @if($waitlistCount > 0)
                                <span class="mt-1 block text-xs font-medium text-primary">{{ $waitlistCount }} pasukan pasang pengingat</span>
                            @endif
                        </div>
                    </dl>

                    {{-- Baris Aksi Utama --}}
                    <div class="mt-6 flex flex-wrap items-center gap-2.5">
                        @if($eventner->coming_soon_waitlist_enabled)
                            <a href="#daftar-pengingat" class="btn-primary min-h-[44px] px-5 text-sm font-bold text-decoration-none">
                                <i class="ti ti-bell-ringing text-base" aria-hidden="true"></i>
                                Ingatkan Saat Dibuka
                            </a>
                        @endif
                        @if($eventner->link_instagram)
                            <a href="{{ $eventner->link_instagram }}" target="_blank" rel="noopener" class="btn-ghost min-h-[44px] px-4 text-sm text-decoration-none">
                                <i class="ti ti-brand-instagram text-base" aria-hidden="true"></i>
                                Instagram
                            </a>
                        @endif
                        @if($waHref)
                            <a href="{{ $waHref }}" target="_blank" rel="noopener" class="btn-ghost min-h-[44px] px-4 text-sm text-decoration-none">
                                <i class="ti ti-brand-whatsapp text-base text-emerald-600" aria-hidden="true"></i>
                                Tanya Panitia
                            </a>
                        @endif
                    </div>
                </div>

                {{-- Kolom Kanan (5/12): Bingkai Poster 4:5 Putih dengan Overlay Terkunci --}}
                <div class="lg:col-span-5">
                    <div class="mx-auto w-full max-w-[360px] overflow-hidden rounded-[22px] border border-outline-variant/65 bg-white p-3 shadow-[0_18px_44px_rgba(17,24,39,0.10)]">
                        <div class="relative aspect-[4/5] w-full overflow-hidden rounded-2xl bg-deep-slate">
                            @if($eventner->poster)
                                <img src="{{ asset('storage/' . $eventner->poster) }}"
                                     alt="Poster {{ $eventner->nama_event }}"
                                     class="h-full w-full object-cover object-top blur-md scale-105">
                            @else
                                <div class="h-full w-full bg-gradient-to-br from-deep-slate via-[#112a66] to-primary blur-[2px]"></div>
                            @endif

                            <div class="absolute inset-0 flex flex-col items-center justify-center bg-deep-slate/50 p-6 text-center text-white backdrop-blur-[2px]">
                                <span class="grid h-12 w-12 place-items-center rounded-2xl border border-amber-300/40 bg-amber-400/20 text-amber-300">
                                    <i class="ti ti-eye-off text-2xl" aria-hidden="true"></i>
                                </span>
                                <p class="mt-3 font-display text-sm font-extrabold text-white">Poster Resmi Segera Rilis</p>
                                @if($eventner->coming_soon_note)
                                    <p class="mt-1 text-xs text-white/80">{{ $eventner->coming_soon_note }}</p>
                                @endif
                            </div>
                        </div>
                        <div class="mt-2.5 flex items-center justify-between gap-2 px-1 text-xs text-on-surface-variant">
                            <span class="font-medium">Poster Acara</span>
                            <span class="rounded-md bg-amber-100 px-2 py-0.5 font-mono text-[10.5px] font-bold text-amber-900">TERKUNCI</span>
                        </div>
                    </div>
                </div>

            </div>
        </div>
    </section>

    {{-- ========== 2. KONTEN UTAMA 8:4 (BLOK TERKUNCI KONTEKSTUAL + HUB STICKY PUTIH) ========== --}}
    <div class="container-landing py-8 md:py-11">
        <div class="grid grid-cols-1 items-start gap-8 lg:grid-cols-12 lg:gap-10">

            {{-- Kolom Kiri (8/12): Kartu Status Terkunci + 3 Preview Modul Subdomain --}}
            <div class="min-w-0 lg:col-span-8">
                <section class="surface-card p-6 md:p-7">
                    <div class="flex flex-wrap items-start gap-4">
                        <span class="grid h-12 w-12 shrink-0 place-items-center rounded-2xl border border-amber-200 bg-amber-50 text-amber-700">
                            <i class="ti ti-lock text-2xl" aria-hidden="true"></i>
                        </span>
                        <div class="min-w-0 flex-1">
                            <span class="font-mono text-[11px] font-bold uppercase tracking-wider text-amber-800">Mode Persiapan Panitia</span>
                            <h2 class="mt-1 font-display text-xl font-extrabold text-deep-slate">Detail lengkap acara sedang dipersiapkan</h2>
                            <p class="mt-1.5 text-sm leading-relaxed text-on-surface-variant">
                                @if($eventner->coming_soon_note)
                                    {{ $eventner->coming_soon_note }}
                                @else
                                    Panitia <strong>{{ $eventner->diselenggarakan_oleh ?: app_name() }}</strong> saat ini sedang memfinalisasi Juknis, kategori lomba, dan ketentuan pendaftaran. Seluruh informasi akan terbuka otomatis di halaman ini saat pendaftaran resmi dibuka.
                                @endif
                            </p>
                        </div>
                    </div>

                    <div class="mt-6 grid grid-cols-1 gap-3 border-t border-outline-variant/50 pt-5 sm:grid-cols-3">
                        <div class="rounded-xl border border-dashed border-outline-variant bg-surface-container-low/60 p-3.5">
                            <div class="flex items-center justify-between text-xs font-bold text-deep-slate">
                                <span><i class="ti ti-file-text mr-1 text-primary" aria-hidden="true"></i>Juknis &amp; Kategori</span>
                                <i class="ti ti-lock text-on-surface-variant/60" aria-hidden="true"></i>
                            </div>
                            <p class="mt-1 text-[11.5px] text-on-surface-variant">PDF Juknis, biaya pendaftaran, dan kuota per tingkat.</p>
                        </div>
                        <div class="rounded-xl border border-dashed border-outline-variant bg-surface-container-low/60 p-3.5">
                            <div class="flex items-center justify-between text-xs font-bold text-deep-slate">
                                <span><i class="ti ti-calendar-event mr-1 text-primary" aria-hidden="true"></i>Jadwal &amp; Rundown</span>
                                <i class="ti ti-lock text-on-surface-variant/60" aria-hidden="true"></i>
                            </div>
                            <p class="mt-1 text-[11.5px] text-on-surface-variant">Tanggal TM, batas pendaftaran, dan urutan tampil.</p>
                        </div>
                        <div class="rounded-xl border border-dashed border-outline-variant bg-surface-container-low/60 p-3.5">
                            <div class="flex items-center justify-between text-xs font-bold text-deep-slate">
                                <span><i class="ti ti-trophy mr-1 text-primary" aria-hidden="true"></i>Peserta &amp; Hasil</span>
                                <i class="ti ti-lock text-on-surface-variant/60" aria-hidden="true"></i>
                            </div>
                            <p class="mt-1 text-[11.5px] text-on-surface-variant">Daftar pasukan terdaftar, dewan juri, dan papan skor.</p>
                        </div>
                    </div>
                </section>
            </div>

            {{-- Kolom Kanan (4/12): HUB STICKY PUTIH BERSIH --}}
            <aside id="daftar-pengingat" class="flex flex-col gap-4 lg:col-span-4 lg:sticky lg:top-20">
                <div class="surface-card p-5">
                    <div class="mb-3.5 flex items-center justify-between gap-2">
                        <h2 class="font-display text-base font-extrabold text-deep-slate">Pengingat Pembukaan</h2>
                        <span class="rounded-full bg-amber-100 px-2.5 py-0.5 text-[11px] font-bold text-amber-900">Segera Hadir</span>
                    </div>

                    @if($openAt)
                        <div class="mb-4 rounded-xl border border-amber-400/35 bg-surface-container-low/80 p-3"
                             x-data="{
                                target: {{ $openAt->timestamp * 1000 }},
                                d: '00', h: '00', m: '00', s: '00',
                                tick() {
                                    const diff = Math.max(0, Math.floor((this.target - Date.now()) / 1000));
                                    this.d = String(Math.floor(diff / 86400)).padStart(2, '0');
                                    this.h = String(Math.floor((diff % 86400) / 3600)).padStart(2, '0');
                                    this.m = String(Math.floor((diff % 3600) / 60)).padStart(2, '0');
                                    this.s = String(diff % 60).padStart(2, '0');
                                }
                             }"
                             x-init="tick(); setInterval(() => tick(), 1000)">
                            <span class="mb-2 block text-center font-mono text-[10px] font-semibold uppercase tracking-wider text-on-surface-variant">Pendaftaran Dibuka Dalam</span>
                            <div class="grid grid-cols-4 gap-1.5">
                                <div class="rounded-lg border border-outline-variant/40 bg-white py-1.5 text-center">
                                    <span class="block font-mono text-base font-extrabold leading-tight text-primary" x-text="d">00</span>
                                    <span class="text-[9px] font-semibold uppercase text-on-surface-variant">Hari</span>
                                </div>
                                <div class="rounded-lg border border-outline-variant/40 bg-white py-1.5 text-center">
                                    <span class="block font-mono text-base font-extrabold leading-tight text-primary" x-text="h">00</span>
                                    <span class="text-[9px] font-semibold uppercase text-on-surface-variant">Jam</span>
                                </div>
                                <div class="rounded-lg border border-outline-variant/40 bg-white py-1.5 text-center">
                                    <span class="block font-mono text-base font-extrabold leading-tight text-primary" x-text="m">00</span>
                                    <span class="text-[9px] font-semibold uppercase text-on-surface-variant">Mnt</span>
                                </div>
                                <div class="rounded-lg border border-outline-variant/40 bg-white py-1.5 text-center">
                                    <span class="block font-mono text-base font-extrabold leading-tight text-primary" x-text="s">00</span>
                                    <span class="text-[9px] font-semibold uppercase text-on-surface-variant">Det</span>
                                </div>
                            </div>
                        </div>
                    @endif

                    @if($eventner->coming_soon_waitlist_enabled)
                        @if($waitlistSubmitted)
                            <div class="rounded-xl border border-emerald-200 bg-emerald-50 p-4 text-center">
                                <span class="mx-auto grid h-11 w-11 place-items-center rounded-full bg-emerald-100 text-emerald-700">
                                    <i class="ti ti-circle-check text-2xl" aria-hidden="true"></i>
                                </span>
                                <p class="mt-2.5 font-display text-sm font-bold text-emerald-950">Pengingat Tercatat!</p>
                                <p class="mt-1 text-xs text-emerald-900/80">{{ $waitlistMessage }}</p>
                            </div>
                        @else
                            <p class="mb-3 text-xs leading-relaxed text-on-surface-variant">
                                Jangan ketinggalan pembukaan slot. Tinggalkan kontak WhatsApp agar panitia mengabari saat pendaftaran dibuka.
                            </p>

                            <form wire:submit="submitWaitlist" class="space-y-3">
                                <div>
                                    <label for="wl_lock_school" class="block text-xs font-semibold text-deep-slate">Nama Sekolah / Pasukan <span class="font-normal text-on-surface-variant">(Opsional)</span></label>
                                    <input type="text" id="wl_lock_school" wire:model="waitlistSchool" maxlength="180"
                                           placeholder="Contoh: SMAN 3 Bandung"
                                           class="mt-1 w-full rounded-xl border border-outline-variant bg-surface px-3 py-2 text-sm focus:border-primary focus:bg-white focus:outline-none">
                                    @error('waitlistSchool') <p class="mt-1 text-xs text-red-600">{{ $message }}</p> @enderror
                                </div>

                                <div>
                                    <label for="wl_lock_wa" class="block text-xs font-semibold text-deep-slate">No. WhatsApp Pelatih / Pembina</label>
                                    <input type="tel" id="wl_lock_wa" wire:model="waitlistWhatsapp" required maxlength="30"
                                           placeholder="0812-xxxx-xxxx"
                                           class="mt-1 w-full rounded-xl border border-outline-variant bg-surface px-3 py-2 text-sm focus:border-primary focus:bg-white focus:outline-none">
                                    @error('waitlistWhatsapp') <p class="mt-1 text-xs text-red-600">{{ $message }}</p> @enderror
                                </div>

                                <button type="submit" wire:loading.attr="disabled" wire:target="submitWaitlist"
                                        class="btn-primary min-h-[44px] w-full justify-center text-sm font-bold disabled:opacity-60">
                                    <span wire:loading.remove wire:target="submitWaitlist" class="inline-flex items-center gap-2">
                                        <i class="ti ti-bell-plus text-base" aria-hidden="true"></i>
                                        Ingatkan Saat Dibuka
                                    </span>
                                    <span wire:loading wire:target="submitWaitlist">Menyimpan...</span>
                                </button>
                            </form>
                        @endif

                        @if($waitlistCount > 0)
                            <div class="mt-3 flex items-center justify-between border-t border-outline-variant/45 pt-3 text-xs text-on-surface-variant">
                                <span>Antusiasme</span>
                                <strong class="font-mono text-deep-slate">{{ $waitlistCount }} pasukan menunggu</strong>
                            </div>
                        @endif
                    @else
                        <p class="text-xs leading-relaxed text-on-surface-variant">
                            Pendaftaran akan segera dibuka. Pantau halaman ini atau hubungi panitia untuk informasi terbaru.
                        </p>
                    @endif
                </div>

                <div class="surface-card p-4">
                    <div class="flex items-center justify-between gap-2">
                        <div class="min-w-0">
                            <p class="truncate text-sm font-bold text-deep-slate">{{ $eventner->diselenggarakan_oleh ?: $eventner->nama_event }}</p>
                            <p class="text-[11px] text-on-surface-variant">Kontak resmi kepanitiaan</p>
                        </div>
                        @if($waHref)
                            <a href="{{ $waHref }}" target="_blank" rel="noopener"
                               class="inline-flex h-9 shrink-0 items-center gap-1.5 rounded-lg border border-emerald-200 bg-emerald-50 px-3 text-xs font-bold text-emerald-700 transition hover:bg-emerald-100 text-decoration-none">
                                <i class="ti ti-brand-whatsapp text-base" aria-hidden="true"></i> Chat WA
                            </a>
                        @endif
                    </div>
                </div>
            </aside>

        </div>
    </div>
</div>
