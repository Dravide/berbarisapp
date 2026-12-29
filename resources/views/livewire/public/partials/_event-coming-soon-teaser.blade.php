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
                            @if($eventner->lokasi)
                                <i class="ti ti-chevron-right text-outline" aria-hidden="true"></i>
                                <span class="max-w-[200px] truncate">{{ $eventner->lokasi }}</span>
                            @endif
                        </nav>

                        <span class="inline-flex items-center gap-1 rounded-full bg-amber-100 px-3 py-0.5 text-xs font-bold text-amber-900">
                            <i class="ti ti-clock-hour-4 text-amber-600" aria-hidden="true"></i>
                            Segera Hadir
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

                    {{-- Ledger 3 Fakta Kunci (anatomi identik dengan subdomain biasa) --}}
                    <dl class="mt-6 grid grid-cols-1 gap-4 border-y border-outline-variant/50 py-4 sm:grid-cols-3 sm:gap-0">
                        <div class="sm:pr-4">
                            <dt class="font-mono text-[11px] font-semibold uppercase tracking-wider text-on-surface-variant">Pelaksanaan</dt>
                            <dd class="mt-1 font-display text-sm font-extrabold text-deep-slate sm:text-[15px]">
                                @if($eventner->tanggal)
                                    {{ \Carbon\Carbon::parse($eventner->tanggal)->translatedFormat('F Y') }}
                                    <span class="font-sans text-xs font-medium text-amber-700">(Tentatif)</span>
                                @else
                                    Segera diumumkan
                                @endif
                            </dd>
                        </div>

                        <div class="sm:border-l sm:border-outline-variant/50 sm:px-4">
                            <dt class="font-mono text-[11px] font-semibold uppercase tracking-wider text-on-surface-variant">Lokasi Venue</dt>
                            <dd class="mt-1 truncate font-display text-sm font-extrabold text-deep-slate sm:text-[15px]" title="{{ $eventner->lokasi ?: $eventner->venue }}">
                                {{ $eventner->lokasi ?: ($eventner->venue ?: 'Segera diumumkan') }}
                            </dd>
                        </div>

                        <div class="sm:border-l sm:border-outline-variant/50 sm:pl-4">
                            <dt class="font-mono text-[11px] font-semibold uppercase tracking-wider text-on-surface-variant">Pembukaan Pendaftaran</dt>
                            <dd class="mt-1 font-display text-sm font-extrabold text-deep-slate sm:text-[15px]">
                                @if($openAt)
                                    {{ $openAt->translatedFormat('d M Y, H:i') }} WIB
                                @else
                                    Segera dibuka
                                @endif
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

                        @if($primaryDoc)
                            <a href="{{ event_url($eventner, 'documents.download', ['document' => $primaryDoc->id]) }}"
                               @if($primaryDoc->bisa_dipratinjau) target="_blank" rel="noopener" @endif
                               class="btn-ghost min-h-[44px] px-4 text-sm text-decoration-none">
                                <i class="ti ti-file-download text-base" aria-hidden="true"></i>
                                Unduh {{ \Illuminate\Support\Str::limit($primaryDoc->title, 20) }}
                            </a>
                        @elseif($eventner->coming_soon_note)
                            <span class="inline-flex min-h-[44px] items-center gap-1.5 rounded-lg border border-dashed border-outline-variant bg-surface-container-low px-4 text-xs font-semibold text-on-surface-variant">
                                <i class="ti ti-file-text text-base text-amber-600" aria-hidden="true"></i>
                                {{ \Illuminate\Support\Str::limit($eventner->coming_soon_note, 42) }}
                            </span>
                        @endif

                        @if($waHref)
                            <a href="{{ $waHref }}" target="_blank" rel="noopener" class="btn-ghost min-h-[44px] px-4 text-sm text-decoration-none">
                                <i class="ti ti-brand-whatsapp text-base text-emerald-600" aria-hidden="true"></i>
                                Tanya Panitia
                            </a>
                        @endif
                    </div>
                </div>

                {{-- Kolom Kanan (5/12): Bingkai Poster 4:5 Putih (identik dengan subdomain biasa) --}}
                <div class="lg:col-span-5">
                    <div class="mx-auto w-full max-w-[360px] overflow-hidden rounded-[22px] border border-outline-variant/65 bg-white p-3 shadow-[0_18px_44px_rgba(17,24,39,0.10)]">
                        <div class="relative aspect-[4/5] w-full overflow-hidden rounded-2xl bg-deep-slate">
                            @if($eventner->poster)
                                <img src="{{ asset('storage/' . $eventner->poster) }}"
                                     alt="Poster {{ $eventner->nama_event }}"
                                     fetchpriority="high"
                                     class="h-full w-full object-cover object-top {{ $eventner->coming_soon_hide_poster ? 'blur-md scale-105' : '' }}">
                            @else
                                <div class="flex h-full w-full flex-col justify-between bg-gradient-to-br from-deep-slate via-[#112a66] to-primary p-6 text-white">
                                    <span class="font-mono text-[11px] font-bold uppercase tracking-widest text-secondary">Segera Hadir</span>
                                    <div>
                                        <p class="font-display text-2xl font-extrabold leading-tight text-white">{{ $eventner->nama_event }}</p>
                                        @if($eventner->coming_soon_note)
                                            <p class="mt-2 text-xs text-white/80">{{ $eventner->coming_soon_note }}</p>
                                        @endif
                                    </div>
                                    <span class="text-xs text-white/75">{{ $eventner->lokasi ?: ($eventner->diselenggarakan_oleh ?: app_name()) }}</span>
                                </div>
                            @endif

                            @if($eventner->coming_soon_hide_poster)
                                <div class="absolute inset-0 flex flex-col items-center justify-center bg-deep-slate/45 p-6 text-center text-white backdrop-blur-[2px]">
                                    <span class="grid h-12 w-12 place-items-center rounded-2xl border border-amber-300/40 bg-amber-400/20 text-amber-300">
                                        <i class="ti ti-eye-off text-2xl" aria-hidden="true"></i>
                                    </span>
                                    <p class="mt-3 font-display text-sm font-extrabold text-white">Poster Resmi Segera Rilis</p>
                                    @if($eventner->coming_soon_note)
                                        <p class="mt-1 text-xs text-white/80">{{ $eventner->coming_soon_note }}</p>
                                    @endif
                                </div>
                            @endif
                        </div>
                        <div class="mt-2.5 flex items-center justify-between gap-2 px-1 text-xs text-on-surface-variant">
                            <span class="font-medium">Poster Acara</span>
                            <span class="rounded-md bg-amber-100 px-2 py-0.5 font-mono text-[10.5px] font-bold text-amber-900">SEGERA HADIR</span>
                        </div>
                    </div>
                </div>

            </div>
        </div>
    </section>

    {{-- ========== 2. BAR LOMPAT CEPAT ANTAR BAGIAN ========== --}}
    <nav class="border-b border-outline-variant/40 bg-surface-container-low" aria-label="Lompat ke bagian">
        <div class="container-landing flex items-center gap-1.5 overflow-x-auto py-2 no-scrollbar">
            <a href="#tentang-acara" class="inline-flex min-h-[36px] shrink-0 items-center rounded-lg px-3 text-xs font-semibold text-on-surface-variant transition hover:bg-white hover:text-primary text-decoration-none">Tentang &amp; Dokumen</a>
            <a href="#jadwal-penting" class="inline-flex min-h-[36px] shrink-0 items-center rounded-lg px-3 text-xs font-semibold text-on-surface-variant transition hover:bg-white hover:text-primary text-decoration-none">Alur Jadwal</a>
            @if($daftarTingkat->isNotEmpty())
                <a href="#kategori-lomba" class="inline-flex min-h-[36px] shrink-0 items-center rounded-lg px-3 text-xs font-semibold text-on-surface-variant transition hover:bg-white hover:text-primary text-decoration-none">Kategori Lomba</a>
            @endif
        </div>
    </nav>

    {{-- ========== 3. KONTEN UTAMA 8:4 (SELARAS SUBDOMAIN NORMAL) ========== --}}
    <div class="container-landing py-8 md:py-11">
        <div class="grid grid-cols-1 items-start gap-8 lg:grid-cols-12 lg:gap-10">

            {{-- Kolom Kiri (8/12) --}}
            <div class="flex min-w-0 flex-col gap-10 lg:col-span-8">

                {{-- Komposisi 1: Tentang Perlombaan + Dokumen --}}
                <section id="tentang-acara" x-data="{ expanded: false }">
                    <span class="overline"><span class="h-px w-6 bg-primary"></span> Tentang</span>
                    <h2 class="mt-2 font-display text-xl font-extrabold tracking-tight text-deep-slate sm:text-2xl">Tentang perlombaan</h2>
                    @if($descText !== '')
                        <div class="mt-3 max-w-[66ch] font-sans text-sm leading-relaxed text-on-surface-variant whitespace-pre-line sm:text-[15px]"
                             :class="!expanded && {{ $descLong ? 'true' : 'false' }} ? 'line-clamp-5' : ''">{{ $descText }}</div>
                        @if($descLong)
                            <button type="button" @click="expanded = !expanded"
                                    class="mt-2.5 inline-flex min-h-[40px] items-center gap-1 text-sm font-semibold text-primary hover:underline">
                                <span x-text="expanded ? 'Tampilkan lebih ringkas' : 'Baca selengkapnya'"></span>
                                <i class="ti" :class="expanded ? 'ti-chevron-up' : 'ti-chevron-down'" aria-hidden="true"></i>
                            </button>
                        @endif
                    @else
                        <p class="mt-3 text-sm text-on-surface-variant">Informasi lengkap acara sedang disiapkan oleh penyelenggara {{ $eventner->diselenggarakan_oleh ?: app_name() }}.</p>
                    @endif

                    @if($documents->isNotEmpty())
                        <div class="mt-5 grid grid-cols-1 gap-3 sm:grid-cols-2">
                            @foreach($documents as $d)
                                <a href="{{ event_url($eventner, 'documents.download', ['document' => $d->id]) }}"
                                   @if($d->bisa_dipratinjau) target="_blank" rel="noopener" @endif
                                   class="group flex items-center gap-3 rounded-2xl border border-outline-variant/70 bg-white p-3.5 text-decoration-none transition hover:border-primary">
                                    <span class="flex h-10 w-10 shrink-0 items-center justify-center rounded-xl bg-primary/10 text-primary">
                                        <i class="ti {{ $d->ikon }} text-xl" aria-hidden="true"></i>
                                    </span>
                                    <span class="min-w-0 flex-1">
                                        <span class="block truncate text-sm font-bold text-deep-slate">{{ $d->title }}</span>
                                        <span class="mt-0.5 block font-mono text-[11px] text-on-surface-variant">{{ strtoupper($d->extension) }} &middot; {{ $d->ukuran_terbaca }}</span>
                                    </span>
                                    <i class="ti {{ $d->bisa_dipratinjau ? 'ti-external-link' : 'ti-download' }} shrink-0 text-primary" aria-hidden="true"></i>
                                </a>
                            @endforeach
                        </div>
                    @else
                        <div class="mt-5 flex items-center gap-3.5 rounded-2xl border border-dashed border-outline-variant bg-white p-4">
                            <span class="grid h-10 w-10 shrink-0 place-items-center rounded-xl bg-amber-100 text-amber-700">
                                <i class="ti ti-file-text text-xl" aria-hidden="true"></i>
                            </span>
                            <div>
                                <p class="font-display text-sm font-bold text-deep-slate">Dokumen Juknis Segera Rilis</p>
                                <p class="text-xs text-on-surface-variant">
                                    {{ $eventner->coming_soon_note ?: 'Juknis penilaian dan ketentuan pendaftaran akan tersedia segera sebelum pendaftaran dibuka.' }}
                                </p>
                            </div>
                        </div>
                    @endif
                </section>

                {{-- Komposisi 2: Alur & Jadwal Penting (3 Kartu Tahap — selaras subdomain biasa) --}}
                <section id="jadwal-penting" class="border-t border-outline-variant/50 pt-8">
                    <h2 class="mb-4 font-display text-xl font-extrabold tracking-tight text-deep-slate sm:text-2xl">Alur &amp; jadwal penting</h2>
                    <div class="grid grid-cols-1 gap-3 sm:grid-cols-3">
                        <article class="rounded-2xl border border-primary bg-white p-4 shadow-[0_0_0_2px_rgba(0,98,255,0.08)]">
                            <div class="mb-2.5 flex items-center justify-between gap-2">
                                <span class="rounded-md bg-primary/10 px-2 py-0.5 font-mono text-[11px] font-bold text-primary">TAHAP 01</span>
                                <span class="rounded-full bg-amber-100 px-2 py-0.5 text-[11px] font-bold text-amber-900">Segera</span>
                            </div>
                            <time class="block font-mono text-xs font-bold text-deep-slate">
                                {{ $openAt ? 'Buka ' . $openAt->translatedFormat('d M Y') : 'Segera diumumkan' }}
                            </time>
                            <h3 class="mt-1 font-display text-sm font-bold text-deep-slate">Pembukaan Pendaftaran</h3>
                            <p class="mt-1 text-xs text-on-surface-variant">Formulir pasukan online, pemilihan kategori, dan booking slot.</p>
                        </article>

                        <article class="rounded-2xl border border-outline-variant/60 bg-white p-4">
                            <div class="mb-2.5 flex items-center justify-between gap-2">
                                <span class="rounded-md bg-primary/10 px-2 py-0.5 font-mono text-[11px] font-bold text-primary">TAHAP 02</span>
                                <span class="rounded-full bg-surface-container-high px-2 py-0.5 text-[11px] font-bold text-on-surface-variant">Wajib</span>
                            </div>
                            <time class="block font-mono text-xs font-bold text-deep-slate">
                                {{ $eventner->technical_meeting ? \Carbon\Carbon::parse($eventner->technical_meeting)->translatedFormat('d F Y, H:i') . ' WIB' : 'Akan diumumkan' }}
                            </time>
                            <h3 class="mt-1 font-display text-sm font-bold text-deep-slate">Technical Meeting</h3>
                            <p class="mt-1 text-xs text-on-surface-variant">Pembahasan juknis penilaian &amp; undian nomor tampil.</p>
                        </article>

                        <article class="rounded-2xl border border-outline-variant/60 bg-white p-4">
                            <div class="mb-2.5 flex items-center justify-between gap-2">
                                <span class="rounded-md bg-primary/10 px-2 py-0.5 font-mono text-[11px] font-bold text-primary">TAHAP 03</span>
                                <span class="rounded-full bg-primary/10 px-2 py-0.5 text-[11px] font-bold text-primary">Hari H</span>
                            </div>
                            <time class="block font-mono text-xs font-bold text-deep-slate">
                                {{ $eventner->tanggal ? \Carbon\Carbon::parse($eventner->tanggal)->translatedFormat('F Y') . ' (Tentatif)' : 'Segera diumumkan' }}
                            </time>
                            <h3 class="mt-1 font-display text-sm font-bold text-deep-slate">Hari Pelaksanaan</h3>
                            <p class="mt-1 text-xs text-on-surface-variant">Daftar ulang QR, penampilan pasukan, dan pengumuman juara.</p>
                        </article>
                    </div>
                </section>

                {{-- Komposisi 3: Rencana Kategori Lomba --}}
                @if($daftarTingkat->isNotEmpty())
                    <section id="kategori-lomba" class="border-t border-outline-variant/50 pt-8">
                        <div class="mb-4 flex flex-wrap items-baseline justify-between gap-2">
                            <h2 class="font-display text-xl font-extrabold tracking-tight text-deep-slate sm:text-2xl">Kategori Lomba</h2>
                            <span class="rounded-full bg-amber-100 px-3 py-0.5 text-xs font-bold text-amber-900">Rencana kategori &middot; pendaftaran segera dibuka</span>
                        </div>
                        <div class="grid grid-cols-1 gap-3 sm:grid-cols-2">
                            @foreach($daftarTingkat as $cat)
                                @php $parentName = $cat->parent_id ? ($parentsById->get($cat->parent_id)?->name ?? null) : null; @endphp
                                <div class="flex items-center justify-between gap-3 rounded-xl border border-outline-variant/60 bg-white px-4 py-3.5">
                                    <div class="min-w-0">
                                        @if($parentName)
                                            <p class="truncate text-[10px] font-bold uppercase tracking-wider text-primary">{{ $parentName }}</p>
                                        @endif
                                        <p class="truncate font-display text-sm font-bold text-deep-slate">{{ $cat->name }}</p>
                                        @if($cat->kuota)
                                            <p class="text-xs text-on-surface-variant">Estimasi kuota {{ $cat->kuota }} pasukan</p>
                                        @endif
                                    </div>
                                    <span class="shrink-0 rounded-md bg-surface-container-low px-2.5 py-1 font-mono text-[11px] font-semibold text-on-surface-variant">Segera</span>
                                </div>
                            @endforeach
                        </div>
                    </section>
                @endif
            </div>

            {{-- Kolom Kanan (4/12): HUB STICKY PUTIH BERSIH (selaras subdomain biasa) --}}
            <aside id="daftar-pengingat" class="flex flex-col gap-4 lg:col-span-4 lg:sticky lg:top-20">
                <div class="surface-card p-5">
                    <div class="mb-3.5 flex items-center justify-between gap-2">
                        <h2 class="font-display text-base font-extrabold text-deep-slate">Pengingat Pembukaan</h2>
                        <span class="rounded-full bg-amber-100 px-2.5 py-0.5 text-[11px] font-bold text-amber-900">Segera Hadir</span>
                    </div>

                    {{-- Box Countdown Terang (identik dengan box countdown subdomain biasa) --}}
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
                                Jangan ketinggalan pembukaan slot. Tinggalkan kontak WhatsApp agar panitia dapat mengabari saat Juknis rilis &amp; pendaftaran dibuka.
                            </p>

                            <form wire:submit="submitWaitlist" class="space-y-3">
                                <div>
                                    <label for="wl_school" class="block text-xs font-semibold text-deep-slate">Nama Sekolah / Pasukan</label>
                                    <input type="text" id="wl_school" wire:model="waitlistSchool" required maxlength="180"
                                           placeholder="Contoh: SMAN 3 Bandung"
                                           class="mt-1 w-full rounded-xl border border-outline-variant bg-surface px-3 py-2 text-sm focus:border-primary focus:bg-white focus:outline-none">
                                    @error('waitlistSchool') <p class="mt-1 text-xs text-red-600">{{ $message }}</p> @enderror
                                </div>

                                <div>
                                    <label for="wl_wa" class="block text-xs font-semibold text-deep-slate">No. WhatsApp Pelatih / Pembina</label>
                                    <input type="tel" id="wl_wa" wire:model="waitlistWhatsapp" required maxlength="30"
                                           placeholder="0812-xxxx-xxxx"
                                           class="mt-1 w-full rounded-xl border border-outline-variant bg-surface px-3 py-2 text-sm focus:border-primary focus:bg-white focus:outline-none">
                                    @error('waitlistWhatsapp') <p class="mt-1 text-xs text-red-600">{{ $message }}</p> @enderror
                                </div>

                                @if($daftarTingkat->isNotEmpty())
                                    <div>
                                        <label for="wl_cat" class="block text-xs font-semibold text-deep-slate">Rencana Kategori <span class="font-normal text-on-surface-variant">(Opsional)</span></label>
                                        <select id="wl_cat" wire:model="waitlistCategory"
                                                class="mt-1 w-full rounded-xl border border-outline-variant bg-surface px-3 py-2 text-sm focus:border-primary focus:bg-white focus:outline-none">
                                            <option value="">Pilih kategori...</option>
                                            @foreach($daftarTingkat as $cat)
                                                <option value="{{ $cat->name }}">{{ $cat->name }}</option>
                                            @endforeach
                                        </select>
                                    </div>
                                @endif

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

                {{-- Kartu Kontak Panitia (sama persis dengan subdomain biasa) --}}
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
