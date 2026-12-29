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
    {{-- ========== 1. SPLIT HERO TEASER (7:5, Garis Bawah Amber 4px) ========== --}}
    <section id="info-top" class="border-b-4 border-amber-400 bg-white">
        <div class="container-landing py-8 md:py-12">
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

                        <span class="inline-flex items-center gap-1.5 rounded-full bg-amber-100 px-3 py-0.5 text-xs font-extrabold text-amber-900">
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

                    <h1 class="font-display text-3xl font-extrabold leading-[1.08] tracking-tight text-deep-slate sm:text-4xl lg:text-[44px] break-words">
                        {{ $eventner->nama_event }}
                    </h1>

                    @if($descText !== '')
                        <p class="mt-3 max-w-2xl text-sm leading-relaxed text-on-surface-variant sm:text-[15px]">
                            {{ \Illuminate\Support\Str::limit($descText, 280) }}
                        </p>
                    @endif

                    {{-- Countdown Strip --}}
                    @if($openAt)
                        <div class="mt-5 rounded-2xl bg-deep-slate p-4 text-white"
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
                            <div class="flex flex-wrap items-center justify-between gap-4">
                                <div>
                                    <span class="font-mono text-[10.5px] font-bold uppercase tracking-wider text-secondary">Menuju Pembukaan Pendaftaran</span>
                                    <p class="mt-0.5 text-xs text-white/75">{{ $openAt->translatedFormat('l, d F Y \p\u\k\u\l H:i') }} WIB</p>
                                </div>
                                <div class="flex items-center gap-2 font-mono">
                                    <div class="min-w-[50px] rounded-xl border border-white/10 bg-white/10 px-2.5 py-2 text-center">
                                        <span class="block text-base font-extrabold leading-none" x-text="d">00</span>
                                        <span class="mt-1 block text-[9px] uppercase text-white/65">Hari</span>
                                    </div>
                                    <div class="min-w-[50px] rounded-xl border border-white/10 bg-white/10 px-2.5 py-2 text-center">
                                        <span class="block text-base font-extrabold leading-none" x-text="h">00</span>
                                        <span class="mt-1 block text-[9px] uppercase text-white/65">Jam</span>
                                    </div>
                                    <div class="min-w-[50px] rounded-xl border border-white/10 bg-white/10 px-2.5 py-2 text-center">
                                        <span class="block text-base font-extrabold leading-none" x-text="m">00</span>
                                        <span class="mt-1 block text-[9px] uppercase text-white/65">Mnt</span>
                                    </div>
                                    <div class="min-w-[50px] rounded-xl border border-white/10 bg-white/10 px-2.5 py-2 text-center">
                                        <span class="block text-base font-extrabold leading-none text-secondary" x-text="s">00</span>
                                        <span class="mt-1 block text-[9px] uppercase text-white/65">Dtk</span>
                                    </div>
                                </div>
                            </div>
                        </div>
                    @elseif($eventner->coming_soon_note)
                        <div class="mt-5 rounded-2xl border border-amber-200 bg-amber-50 p-4 text-sm text-amber-950">
                            <span class="font-mono text-[10.5px] font-bold uppercase tracking-wider text-amber-800 block">Info Persiapan Panitia</span>
                            <p class="mt-1 font-medium">{{ $eventner->coming_soon_note }}</p>
                        </div>
                    @endif

                    {{-- Ledger 3 Fakta Tentatif --}}
                    <dl class="mt-5 grid grid-cols-1 gap-4 border-y border-outline-variant/50 py-4 sm:grid-cols-3 sm:gap-0">
                        <div class="sm:pr-4">
                            <dt class="font-mono text-[11px] font-semibold uppercase tracking-wider text-on-surface-variant">Perkiraan Hari H</dt>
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
                            <dt class="font-mono text-[11px] font-semibold uppercase tracking-wider text-on-surface-variant">Lokasi / Venue</dt>
                            <dd class="mt-1 truncate font-display text-sm font-extrabold text-deep-slate sm:text-[15px]" title="{{ $eventner->lokasi ?: $eventner->venue }}">
                                {{ $eventner->lokasi ?: ($eventner->venue ?: 'Segera diumumkan') }}
                            </dd>
                        </div>

                        <div class="sm:border-l sm:border-outline-variant/50 sm:pl-4">
                            <dt class="font-mono text-[11px] font-semibold uppercase tracking-wider text-on-surface-variant">Antusiasme</dt>
                            <dd class="mt-1 font-display text-sm font-extrabold text-deep-slate sm:text-[15px]">
                                @if($totalKuota)
                                    Target {{ $totalKuota }} Pasukan
                                @else
                                    {{ $waitlistCount }} Pasukan Menunggu
                                @endif
                            </dd>
                            @if($totalKuota && $waitlistCount > 0)
                                <span class="mt-0.5 block text-xs font-medium text-primary">{{ $waitlistCount }} pasukan pasang pengingat</span>
                            @endif
                        </div>
                    </dl>

                    {{-- Aksi Utama --}}
                    <div class="mt-5 flex flex-wrap items-center gap-2.5">
                        @if($eventner->coming_soon_waitlist_enabled)
                            <a href="#daftar-pengingat" class="btn-primary min-h-[44px] px-5 text-sm font-bold text-decoration-none">
                                <i class="ti ti-bell-ringing text-base" aria-hidden="true"></i>
                                Ingatkan Saat Dibuka
                            </a>
                        @endif
                        @if($eventner->link_instagram)
                            <a href="{{ $eventner->link_instagram }}" target="_blank" rel="noopener" class="btn-ghost min-h-[44px] px-4 text-xs font-bold text-decoration-none">
                                <i class="ti ti-brand-instagram text-base" aria-hidden="true"></i>
                                Instagram
                            </a>
                        @endif
                        @if($waHref)
                            <a href="{{ $waHref }}" target="_blank" rel="noopener" class="btn-ghost min-h-[44px] px-4 text-xs font-bold text-decoration-none">
                                <i class="ti ti-brand-whatsapp text-base text-emerald-600" aria-hidden="true"></i>
                                Tanya Panitia
                            </a>
                        @endif
                    </div>
                </div>

                {{-- Kolom Kanan (5/12): Poster Teaser / Blur Lock --}}
                <div class="lg:col-span-5">
                    <div class="mx-auto w-full max-w-[360px] overflow-hidden rounded-[22px] border border-outline-variant/65 bg-white p-3 shadow-[0_18px_44px_rgba(17,24,39,0.10)]">
                        <div class="relative aspect-[4/5] w-full overflow-hidden rounded-2xl bg-deep-slate">
                            @if($eventner->poster)
                                <img src="{{ asset('storage/' . $eventner->poster) }}"
                                     alt="Teaser Poster {{ $eventner->nama_event }}"
                                     class="h-full w-full object-cover object-top {{ $eventner->coming_soon_hide_poster ? 'blur-md scale-105' : '' }}">
                            @else
                                <div class="flex h-full w-full flex-col items-center justify-center bg-gradient-to-br from-deep-slate via-[#172554] to-primary p-6 text-center text-white">
                                    <span class="rounded-full border border-amber-300/40 bg-amber-400/15 px-3 py-1 font-mono text-[10px] font-bold uppercase tracking-widest text-amber-200">Teaser Resmi</span>
                                    <p class="mt-3 font-display text-2xl font-extrabold leading-tight">{{ $eventner->nama_event }}</p>
                                    @if($eventner->coming_soon_note)
                                        <p class="mt-2 text-xs text-white/75">{{ $eventner->coming_soon_note }}</p>
                                    @endif
                                </div>
                            @endif

                            @if($eventner->coming_soon_hide_poster)
                                <div class="absolute inset-0 flex flex-col items-center justify-center bg-deep-slate/50 p-6 text-center text-white backdrop-blur-[2px]">
                                    <span class="grid h-14 w-14 place-items-center rounded-2xl border border-amber-300/40 bg-amber-400/20 text-amber-300">
                                        <i class="ti ti-eye-off text-2xl" aria-hidden="true"></i>
                                    </span>
                                    <p class="mt-3 font-display text-base font-extrabold">Poster Resmi Segera Rilis</p>
                                    @if($eventner->coming_soon_note)
                                        <p class="mt-1 text-xs text-white/80">{{ $eventner->coming_soon_note }}</p>
                                    @endif
                                </div>
                            @endif
                        </div>
                        <div class="mt-2.5 flex items-center justify-between px-1 text-xs text-on-surface-variant">
                            <span class="font-medium">Teaser Acara</span>
                            <span class="font-mono text-[11px] font-bold text-amber-700">COMING SOON</span>
                        </div>
                    </div>
                </div>

            </div>
        </div>
    </section>

    {{-- ========== 2. KONTEN UTAMA 8:4 (ROADMAP + KATEGORI TENTATIF + STICKY WAITLIST) ========== --}}
    <div class="container-landing py-9 md:py-11">
        <div class="grid grid-cols-1 items-start gap-8 lg:grid-cols-12 lg:gap-10">

            {{-- Kolom Kiri (8/12) --}}
            <div class="flex min-w-0 flex-col gap-9 {{ $eventner->coming_soon_waitlist_enabled ? 'lg:col-span-8' : 'lg:col-span-12' }}">

                {{-- Roadmap Persiapan 4 Tahap --}}
                <section id="tahapan-rilis">
                    <span class="overline"><span class="h-px w-6 bg-primary"></span> Linimasa Persiapan</span>
                    <h2 class="mt-2 font-display text-xl font-extrabold tracking-tight text-deep-slate sm:text-2xl">Tahapan menuju pembukaan</h2>
                    <p class="mt-1 text-xs text-on-surface-variant">Pelatih dan pembina dapat memantau kesiapan dokumen sebelum pendaftaran resmi dibuka.</p>

                    <div class="mt-4 grid grid-cols-1 gap-3 sm:grid-cols-2">
                        <article class="rounded-2xl border border-emerald-200 bg-white p-4">
                            <div class="flex items-center justify-between">
                                <span class="font-mono text-[11px] font-bold text-emerald-700">TAHAP 01</span>
                                <span class="inline-flex items-center gap-1 rounded-full bg-emerald-100 px-2 py-0.5 text-[10.5px] font-bold text-emerald-800">
                                    <i class="ti ti-check"></i> Aktif
                                </span>
                            </div>
                            <h3 class="mt-2 font-display text-sm font-bold text-deep-slate">Pengumuman &amp; Teaser</h3>
                            <p class="mt-1 text-xs text-on-surface-variant">Halaman resmi acara aktif, kanal informasi dan daftar pengingat telah dibuka.</p>
                        </article>

                        <article class="rounded-2xl border-2 border-amber-400 bg-amber-50/40 p-4">
                            <div class="flex items-center justify-between">
                                <span class="font-mono text-[11px] font-bold text-amber-800">TAHAP 02</span>
                                <span class="rounded-full bg-amber-200/80 px-2 py-0.5 text-[10.5px] font-bold text-amber-950">Berikutnya</span>
                            </div>
                            <h3 class="mt-2 font-display text-sm font-bold text-deep-slate">Rilis Juknis &amp; Info Resmi</h3>
                            <p class="mt-1 text-xs text-on-surface-variant">
                                {{ $eventner->coming_soon_note ?: 'PDF Juknis penilaian, rincian biaya, dan ketentuan lomba sedang difinalisasi.' }}
                            </p>
                        </article>

                        <article class="rounded-2xl border border-outline-variant/60 bg-white p-4">
                            <div class="flex items-center justify-between">
                                <span class="font-mono text-[11px] font-bold text-on-surface-variant">TAHAP 03</span>
                                <span class="rounded-full bg-surface-container-high px-2 py-0.5 text-[10.5px] font-bold text-on-surface-variant">
                                    {{ $openAt ? $openAt->translatedFormat('d M Y') : 'Segera' }}
                                </span>
                            </div>
                            <h3 class="mt-2 font-display text-sm font-bold text-deep-slate">Pembukaan Pendaftaran</h3>
                            <p class="mt-1 text-xs text-on-surface-variant">Formulir pasukan online dan pemilihan kategori lomba dibuka secara resmi.</p>
                        </article>

                        <article class="rounded-2xl border border-outline-variant/60 bg-white p-4">
                            <div class="flex items-center justify-between">
                                <span class="font-mono text-[11px] font-bold text-on-surface-variant">TAHAP 04</span>
                                <span class="rounded-full bg-surface-container-high px-2 py-0.5 text-[10.5px] font-bold text-on-surface-variant">
                                    {{ $eventner->tanggal ? \Carbon\Carbon::parse($eventner->tanggal)->translatedFormat('M Y') : 'TBA' }}
                                </span>
                            </div>
                            <h3 class="mt-2 font-display text-sm font-bold text-deep-slate">Technical Meeting &amp; Hari H</h3>
                            <p class="mt-1 text-xs text-on-surface-variant">Undian nomor tampil, penampilan pasukan, dan pengumuman pemenang.</p>
                        </article>
                    </div>
                </section>

                {{-- Rencana Kategori (jika panitia sudah mulai menyusunnya) --}}
                @if($daftarTingkat->isNotEmpty())
                    <section class="border-t border-outline-variant/50 pt-8">
                        <div class="mb-4 flex flex-wrap items-baseline justify-between gap-2">
                            <h2 class="font-display text-xl font-extrabold tracking-tight text-deep-slate sm:text-2xl">Rencana Kategori Lomba</h2>
                            <span class="rounded-full bg-amber-100 px-3 py-0.5 text-xs font-bold text-amber-900">Biaya &amp; pendaftaran menyusul</span>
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
                                            <p class="text-xs text-on-surface-variant">Estimasi {{ $cat->kuota }} pasukan</p>
                                        @endif
                                    </div>
                                    <span class="shrink-0 rounded-md bg-surface-container-low px-2.5 py-1 font-mono text-[11px] font-semibold text-on-surface-variant">Segera</span>
                                </div>
                            @endforeach
                        </div>
                    </section>
                @endif

                {{-- Dokumen / Juknis --}}
                <section class="border-t border-outline-variant/50 pt-8">
                    <h2 class="font-display text-xl font-extrabold tracking-tight text-deep-slate sm:text-2xl">Dokumen &amp; Juknis</h2>
                    @if($documents->isNotEmpty())
                        <div class="mt-4 grid grid-cols-1 gap-3 sm:grid-cols-2">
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
                        <div class="mt-4 flex flex-wrap items-center justify-between gap-4 rounded-2xl border border-dashed border-outline-variant bg-white p-5">
                            <div class="flex items-center gap-3.5">
                                <span class="grid h-11 w-11 shrink-0 place-items-center rounded-xl bg-amber-100 text-amber-700">
                                    <i class="ti ti-file-text text-xl" aria-hidden="true"></i>
                                </span>
                                <div>
                                    <p class="font-display text-sm font-bold text-deep-slate">Juknis Resmi Sedang Difinalisasi</p>
                                    <p class="text-xs text-on-surface-variant">Daftar pengingat agar Anda langsung mendapatkan kabar saat Juknis tersedia.</p>
                                </div>
                            </div>
                        </div>
                    @endif
                </section>
            </div>

            {{-- Kolom Kanan (4/12): STICKY WAITLIST / PENGINGAT --}}
            @if($eventner->coming_soon_waitlist_enabled)
                <aside id="daftar-pengingat" class="lg:col-span-4 lg:sticky lg:top-20">
                    <div class="overflow-hidden rounded-2xl border border-outline-variant/70 bg-white shadow-sm">
                        <div class="border-b border-outline-variant/50 bg-deep-slate p-5 text-white">
                            <div class="flex items-center justify-between gap-2">
                                <span class="inline-flex items-center gap-1.5 rounded-full bg-amber-400/20 px-2.5 py-0.5 font-mono text-[10.5px] font-bold text-amber-300">
                                    <i class="ti ti-bell-ringing" aria-hidden="true"></i> DAFTAR PENGINGAT
                                </span>
                                @if($waitlistCount > 0)
                                    <span class="font-mono text-xs font-bold text-secondary">{{ $waitlistCount }} antre</span>
                                @endif
                            </div>
                            <h3 class="mt-2.5 font-display text-lg font-extrabold leading-snug text-white">Jangan ketinggalan pembukaan slot</h3>
                            <p class="mt-1 text-xs text-white/75">Tinggalkan kontak WhatsApp agar panitia dapat mengabari saat Juknis rilis &amp; pendaftaran dibuka.</p>
                        </div>

                        <div class="p-5">
                            @if($waitlistSubmitted)
                                <div class="rounded-xl border border-emerald-200 bg-emerald-50 p-4 text-center">
                                    <span class="mx-auto grid h-11 w-11 place-items-center rounded-full bg-emerald-100 text-emerald-700">
                                        <i class="ti ti-circle-check text-2xl" aria-hidden="true"></i>
                                    </span>
                                    <p class="mt-2.5 font-display text-sm font-bold text-emerald-950">Pengingat Tercatat!</p>
                                    <p class="mt-1 text-xs text-emerald-900/80">{{ $waitlistMessage }}</p>
                                </div>
                            @else
                                <form wire:submit="submitWaitlist" class="space-y-3.5">
                                    <div>
                                        <label for="wl_school" class="block text-xs font-semibold text-deep-slate">Nama Sekolah / Pasukan</label>
                                        <input type="text" id="wl_school" wire:model="waitlistSchool" required maxlength="180"
                                               placeholder="Contoh: SMAN 3 Bandung"
                                               class="mt-1 w-full rounded-xl border border-outline-variant bg-surface px-3.5 py-2.5 text-sm focus:border-primary focus:bg-white focus:outline-none">
                                        @error('waitlistSchool') <p class="mt-1 text-xs text-red-600">{{ $message }}</p> @enderror
                                    </div>

                                    <div>
                                        <label for="wl_wa" class="block text-xs font-semibold text-deep-slate">No. WhatsApp Pelatih / Pembina</label>
                                        <input type="tel" id="wl_wa" wire:model="waitlistWhatsapp" required maxlength="30"
                                               placeholder="0812-xxxx-xxxx"
                                               class="mt-1 w-full rounded-xl border border-outline-variant bg-surface px-3.5 py-2.5 text-sm focus:border-primary focus:bg-white focus:outline-none">
                                        @error('waitlistWhatsapp') <p class="mt-1 text-xs text-red-600">{{ $message }}</p> @enderror
                                    </div>

                                    @if($daftarTingkat->isNotEmpty())
                                        <div>
                                            <label for="wl_cat" class="block text-xs font-semibold text-deep-slate">Rencana Kategori <span class="font-normal text-on-surface-variant">(Opsional)</span></label>
                                            <select id="wl_cat" wire:model="waitlistCategory"
                                                    class="mt-1 w-full rounded-xl border border-outline-variant bg-surface px-3.5 py-2.5 text-sm focus:border-primary focus:bg-white focus:outline-none">
                                                <option value="">Pilih kategori...</option>
                                                @foreach($daftarTingkat as $cat)
                                                    <option value="{{ $cat->name }}">{{ $cat->name }}</option>
                                                @endforeach
                                            </select>
                                        </div>
                                    @endif

                                    <button type="submit" wire:loading.attr="disabled" wire:target="submitWaitlist"
                                            class="inline-flex min-h-[44px] w-full items-center justify-center gap-2 rounded-xl bg-primary px-4 text-sm font-bold text-white transition hover:brightness-110 disabled:opacity-60">
                                        <span wire:loading.remove wire:target="submitWaitlist" class="inline-flex items-center gap-2">
                                            <i class="ti ti-bell-plus text-base" aria-hidden="true"></i>
                                            Daftar Pengingat Gratis
                                        </span>
                                        <span wire:loading wire:target="submitWaitlist">Menyimpan...</span>
                                    </button>

                                    <p class="text-center text-[11px] text-on-surface-variant">
                                        Hanya digunakan untuk informasi pembukaan event ini.
                                    </p>
                                </form>
                            @endif
                        </div>
                    </div>
                </aside>
            @endif

        </div>
    </div>
</div>
