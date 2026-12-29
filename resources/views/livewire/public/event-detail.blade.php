@php
    $parents = $eventner->competitionCategories->whereNull('parent_id')->sortBy('sort_order')->values();
    $parentsById = $parents->keyBy('id');
    $children = $eventner->competitionCategories->whereNotNull('parent_id')->sortBy([
        fn ($a, $b) => ($parentsById->get($a->parent_id)?->sort_order ?? 999) <=> ($parentsById->get($b->parent_id)?->sort_order ?? 999),
        fn ($a, $b) => ($a->sort_order ?? $a->id) <=> ($b->sort_order ?? $b->id),
    ])->values();
    $daftarTingkat = $children->merge($parents->where(fn ($p) => $p->children->isEmpty()))->values();
    $totalKuota = $daftarTingkat->sum('kuota');
    $totalReg = $daftarTingkat->sum(fn ($c) => $c->registrations->count());
    $sisaTotalKuota = $totalKuota ? max(0, $totalKuota - $totalReg) : null;

    $batasPendaftaran = $eventner->tanggal_pendaftaran
        ? \Carbon\Carbon::parse($eventner->tanggal_pendaftaran)->endOfDay()
        : null;
    $pendaftaranTutup = ($eventner->registration_status ?? 'open') === 'closed'
        || ($batasPendaftaran && $batasPendaftaran->isPast());

    $hasTicketTab = (bool) ($eventner->ticket_active && $eventner->hasTicketPrice());
    $hasVoteTab = (bool) $eventner->vote_active;
    $hasExtraTabs = $hasTicketTab || $hasVoteTab;

    $leaderboardData = collect($this->voteLeaderboard())->filter(fn ($item) => $item['top']->isNotEmpty())->values();
    $documents = \App\Models\EventDocument::where('eventner_id', $eventner->id)->orderBy('sort_order')->orderBy('id')->get();
    $primaryDoc = $documents->firstWhere('is_primary', true) ?? $documents->first();
    $galleries = \App\Models\EventGallery::where('eventner_id', $eventner->id)->orderBy('sort_order')->latest()->get();
    $faqs = \App\Models\EventFaq::where('eventner_id', $eventner->id)->orderBy('sort_order')->get();
    $rundowns = \App\Models\EventRundown::with('sourceCategory.parent')->where('eventner_id', $eventner->id)->orderBy('sort_order')->take(4)->get();
    $dewan = $this->dewanJuri;

    $tierOptions = $daftarTingkat->map(function ($cat) use ($parentsById) {
        $biaya = method_exists($cat, 'biayaPada') ? $cat->biayaPada() : ($cat->registration_fee ?? 0);
        $terisi = $cat->registrations->where('status_berkas', '!=', 'dibatalkan')->count();
        $kuota = $cat->kuota;
        $sisa = $kuota ? max(0, $kuota - $terisi) : null;
        $parentName = $cat->parent_id ? ($parentsById->get($cat->parent_id)?->name ?? $cat->parent?->name) : null;

        return [
            'id' => $cat->id,
            'name' => $cat->name,
            'parent_name' => $parentName,
            'display_label' => $parentName ? ($parentName . ' — ' . $cat->name) : $cat->name,
            'price_label' => ($biaya && $biaya > 0) ? 'Rp ' . number_format($biaya, 0, ',', '.') : 'Gratis',
            'quota_label' => $kuota
                ? ($sisa > 0 ? "Sisa {$sisa} dari {$kuota} slot" : 'Kuota penuh')
                : 'Kuota tanpa batas',
        ];
    })->values();

    $tierGroups = $tierOptions
        ->map(fn ($tier, $idx) => array_merge($tier, ['idx' => $idx]))
        ->groupBy(fn ($tier) => $tier['parent_name'] ?? '');

    $descText = trim((string) ($eventner->deskripsi ?? ''));
    $descLong = mb_strlen($descText) > 340;
    $waNumber = $eventner->link_whatsapp ? preg_replace('/[^0-9]/', '', $eventner->link_whatsapp) : null;
    $showArenaBlock = $leaderboardData->isNotEmpty() || $dewan->isNotEmpty();
    $isComingSoon = method_exists($eventner, 'isComingSoonActive') && $eventner->isComingSoonActive();
@endphp

<div class="min-h-screen bg-surface text-on-surface">
@if($isComingSoon)
    @if(($eventner->coming_soon_mode ?: 'teaser') === 'lock')
        @include('livewire.public.partials._event-coming-soon-lock')
    @else
        @include('livewire.public.partials._event-coming-soon-teaser')
    @endif
@else

    {{-- ========== 1. SPLIT SHOWCASE HERO (7:5, Putih + Garis Bawah Neon Lime 4px) ========== --}}
    <section id="info-top" class="border-b-4 border-secondary bg-white">
        <div class="container-landing py-7 md:py-11">
            <div class="grid grid-cols-1 items-center gap-8 lg:grid-cols-12 lg:gap-10">

                {{-- Kolom Kiri (7/12): Identitas, H1, Ledger 3 Fakta, Aksi Utama --}}
                <div class="min-w-0 lg:col-span-7">
                    {{-- Breadcrumb + Real-state Status --}}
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

                        <span class="inline-flex items-center rounded-full px-3 py-0.5 text-xs font-bold {{ $pendaftaranTutup ? 'bg-surface-container-high text-on-surface-variant' : 'bg-secondary/30 text-[#2c4703]' }}">
                            {{ $pendaftaranTutup ? 'Pendaftaran Ditutup' : (($eventner->registration_status ?? 'open') === 'booking' ? 'Booking Slot Dibuka' : 'Pendaftaran Dibuka') }}
                        </span>

                        @if($eventner->link_livestreaming)
                            <a href="{{ $eventner->link_livestreaming }}" target="_blank" rel="noopener" class="badge-live text-decoration-none">
                                Live Streaming
                            </a>
                        @endif
                    </div>

                    {{-- Identitas Penyelenggara --}}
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

                    {{-- Judul Editorial Monumental --}}
                    <h1 class="font-display text-3xl font-extrabold leading-[1.06] tracking-tight text-deep-slate sm:text-4xl lg:text-[46px] break-words">
                        {{ $eventner->nama_event }}
                    </h1>

                    {{-- Ledger 3 Fakta Kunci (tanpa tumpukan kartu) --}}
                    <dl class="mt-6 grid grid-cols-1 gap-4 border-y border-outline-variant/50 py-4 sm:grid-cols-3 sm:gap-0">
                        <div class="sm:pr-4">
                            <dt class="font-mono text-[11px] font-semibold uppercase tracking-wider text-on-surface-variant">Pelaksanaan</dt>
                            <dd class="mt-1 font-display text-sm font-extrabold text-deep-slate sm:text-[15px]">
                                @if($eventner->tanggal)
                                    @if($eventner->tanggal_akhir)
                                        {{ \Carbon\Carbon::parse($eventner->tanggal)->translatedFormat('d M') }} - {{ \Carbon\Carbon::parse($eventner->tanggal_akhir)->translatedFormat('d F Y') }}
                                    @else
                                        {{ \Carbon\Carbon::parse($eventner->tanggal)->translatedFormat('d F Y') }}
                                    @endif
                                @else
                                    Segera diumumkan
                                @endif
                            </dd>
                        </div>

                        <div class="sm:border-l sm:border-outline-variant/50 sm:px-4">
                            <dt class="font-mono text-[11px] font-semibold uppercase tracking-wider text-on-surface-variant">Lokasi Venue</dt>
                            <dd class="mt-1 truncate font-display text-sm font-extrabold text-deep-slate sm:text-[15px]" title="{{ $eventner->lokasi ?: $eventner->venue }}">
                                {{ $eventner->lokasi ?: ($eventner->venue ?: 'Akan diumumkan') }}
                            </dd>
                        </div>

                        <div class="sm:border-l sm:border-outline-variant/50 sm:pl-4">
                            <dt class="font-mono text-[11px] font-semibold uppercase tracking-wider text-on-surface-variant">Kuota Terdaftar</dt>
                            <dd class="mt-1 font-display text-sm font-extrabold text-deep-slate sm:text-[15px]">
                                @if($totalKuota)
                                    {{ $totalReg }} / {{ $totalKuota }} Pasukan
                                @else
                                    {{ $totalReg }} Pasukan
                                @endif
                            </dd>
                            @if($totalKuota)
                                @php $heroPct = min(100, (int) round(($totalReg / max(1, $totalKuota)) * 100)); @endphp
                                <div class="mt-1.5 h-1.5 w-full overflow-hidden rounded-full bg-surface-container-high">
                                    <div class="h-full rounded-full {{ $heroPct >= 100 ? 'bg-red-500' : ($heroPct >= 80 ? 'bg-amber-500' : 'bg-primary') }}" style="width: {{ $heroPct }}%"></div>
                                </div>
                            @endif
                            @if($sisaTotalKuota !== null && !$pendaftaranTutup)
                                <span class="mt-1 block text-xs text-on-surface-variant">{{ $sisaTotalKuota }} slot masih tersedia</span>
                            @endif
                        </div>
                    </dl>

                    {{-- Baris Aksi Utama --}}
                    <div class="mt-6 flex flex-wrap items-center gap-2.5">
                        @if(!$pendaftaranTutup)
                            <a href="{{ event_url($eventner, 'register') }}" class="btn-primary min-h-[44px] px-5 text-sm font-bold text-decoration-none">
                                <i class="ti ti-clipboard-list text-base" aria-hidden="true"></i>
                                {{ ($eventner->registration_status ?? 'open') == 'booking' ? 'Booking Slot Sekarang' : 'Daftar Sekarang' }}
                            </a>
                        @else
                            <a href="{{ event_url($eventner, 'results') }}" class="btn-secondary min-h-[44px] px-5 text-sm font-bold text-decoration-none">
                                <i class="ti ti-podium text-base" aria-hidden="true"></i>
                                Lihat Hasil &amp; Peringkat
                            </a>
                        @endif

                        @if($primaryDoc)
                            <a href="{{ event_url($eventner, 'documents.download', ['document' => $primaryDoc->id]) }}"
                               @if($primaryDoc->bisa_dipratinjau) target="_blank" rel="noopener" @endif
                               class="btn-ghost min-h-[44px] px-4 text-sm text-decoration-none">
                                <i class="ti ti-file-download text-base" aria-hidden="true"></i>
                                Unduh {{ \Illuminate\Support\Str::limit($primaryDoc->title, 20) }}
                            </a>
                        @endif

                        <a href="{{ event_url($eventner, 'rundown') }}" class="btn-ghost min-h-[44px] px-4 text-sm text-decoration-none">
                            <i class="ti ti-list-details text-base" aria-hidden="true"></i>
                            Rundown
                        </a>
                    </div>
                </div>

                {{-- Kolom Kanan (5/12): Bingkai Poster Terang 4:5 atau Ilustrasi SVG Bergerak --}}
                <div class="lg:col-span-5">
                    @if($eventner->poster)
                        <div class="mx-auto w-full max-w-[360px] overflow-hidden rounded-[22px] border border-outline-variant/65 bg-white p-3 shadow-[0_18px_44px_rgba(17,24,39,0.10)]">
                            <button type="button"
                                    @click="$dispatch('open-poster-zoom', { src: '{{ asset('storage/' . $eventner->poster) }}', title: 'Poster {{ addslashes($eventner->nama_event) }}' })"
                                    class="group relative block aspect-[4/5] w-full overflow-hidden rounded-2xl bg-surface-container-low text-left focus:outline-none cursor-zoom-in"
                                    title="Klik untuk memperbesar poster">
                                <img src="{{ asset('storage/' . $eventner->poster) }}"
                                     alt="Poster {{ $eventner->nama_event }}"
                                     fetchpriority="high"
                                     class="h-full w-full object-cover object-top transition-transform duration-300 group-hover:scale-[1.02]">
                                <span class="sr-only">Poster Acara</span>
                            </button>
                            <div class="mt-2.5 flex items-center justify-between gap-2 px-1 text-xs text-on-surface-variant">
                                <span class="font-medium">Poster Acara</span>
                                <button type="button"
                                        @click="$dispatch('open-poster-zoom', { src: '{{ asset('storage/' . $eventner->poster) }}', title: 'Poster {{ addslashes($eventner->nama_event) }}' })"
                                        class="inline-flex min-h-[34px] items-center gap-1.5 rounded-lg border border-outline-variant/70 bg-surface px-3 text-xs font-semibold text-deep-slate transition hover:border-primary hover:text-primary cursor-zoom-in">
                                    <i class="ti ti-zoom-in text-sm" aria-hidden="true"></i>
                                    <span>Perbesar Poster</span>
                                </button>
                            </div>
                        </div>
                    @elseif($eventner->header_banner)
                        <div class="overflow-hidden rounded-[22px] border border-outline-variant/65 bg-white p-2.5 shadow-[0_14px_34px_rgba(17,24,39,0.09)]">
                            <div class="aspect-[16/10] w-full overflow-hidden rounded-2xl">
                                <img src="{{ asset('storage/' . $eventner->header_banner) }}"
                                     alt="Banner {{ $eventner->nama_event }}"
                                     fetchpriority="high"
                                     class="h-full w-full object-cover">
                            </div>
                        </div>
                    @else
                        {{-- Fallback tanpa poster: ilustrasi isometrik bergerak senada beranda --}}
                        <div class="mx-auto w-full max-w-[430px]">
                            <svg viewBox="0 0 460 300" fill="none" xmlns="http://www.w3.org/2000/svg" class="block h-auto w-full overflow-visible" role="img" aria-label="Ilustrasi isometrik panggung lomba {{ $eventner->nama_event }}">
                                <defs>
                                    <filter id="evHeroGlow" x="-20%" y="-20%" width="140%" height="160%"><feGaussianBlur stdDeviation="12"/></filter>
                                    <filter id="evHeroShadow" x="-12%" y="-12%" width="124%" height="135%"><feDropShadow dx="0" dy="10" stdDeviation="8" flood-color="#0f172a" flood-opacity="0.12"/></filter>
                                    <filter id="evPropShadow" x="-20%" y="-20%" width="140%" height="150%"><feDropShadow dx="0" dy="6" stdDeviation="4" flood-color="#0f172a" flood-opacity="0.14"/></filter>
                                    <linearGradient id="evBlueTop" x1="40" y1="160" x2="420" y2="250" gradientUnits="userSpaceOnUse"><stop stop-color="#7dd3fc"/><stop offset="0.55" stop-color="#38bdf8"/><stop offset="1" stop-color="#0062ff"/></linearGradient>
                                    <linearGradient id="evBlueSide" x1="40" y1="190" x2="420" y2="270" gradientUnits="userSpaceOnUse"><stop stop-color="#0284c7"/><stop offset="1" stop-color="#0048be"/></linearGradient>
                                    <linearGradient id="evStageTop" x1="90" y1="100" x2="380" y2="220" gradientUnits="userSpaceOnUse"><stop stop-color="#fffbeb"/><stop offset="0.55" stop-color="#fef3c7"/><stop offset="1" stop-color="#fde68a"/></linearGradient>
                                    <linearGradient id="evStageSide" x1="90" y1="160" x2="380" y2="235" gradientUnits="userSpaceOnUse"><stop stop-color="#fbbf24"/><stop offset="1" stop-color="#d97706"/></linearGradient>
                                    <linearGradient id="evGold" x1="0" y1="0" x2="1" y2="1"><stop stop-color="#fef08a"/><stop offset="0.5" stop-color="#facc15"/><stop offset="1" stop-color="#d97706"/></linearGradient>
                                </defs>
                                <ellipse cx="230" cy="256" rx="160" ry="34" fill="#38bdf8" opacity="0.28" filter="url(#evHeroGlow)">
                                    <animate attributeName="rx" values="160;144;160" dur="4.2s" repeatCount="indefinite"/>
                                </ellipse>
                                <g>
                                    <animateTransform attributeName="transform" type="translate" values="0 0;0 -8;0 0" dur="4.2s" repeatCount="indefinite" calcMode="spline" keySplines="0.45 0.05 0.55 0.95;0.45 0.05 0.55 0.95"/>
                                    <path d="M58 188 C48 183 48 174 58 169 L206 95 C220 88 240 88 254 95 L402 169 C412 174 412 183 402 188 L254 262 C240 269 220 269 206 262 Z" fill="url(#evBlueSide)" transform="translate(0 10)"/>
                                    <path d="M58 188 C48 183 48 174 58 169 L206 95 C220 88 240 88 254 95 L402 169 C412 174 412 183 402 188 L254 262 C240 269 220 269 206 262 Z" fill="url(#evBlueTop)"/>
                                    <g filter="url(#evHeroShadow)">
                                        <path d="M84 158 C74 153 74 144 84 139 L208 77 C222 70 240 70 254 77 L378 139 C388 144 388 153 378 158 L254 220 C240 227 222 227 208 220 Z" fill="url(#evStageSide)" transform="translate(0 13)"/>
                                        <path d="M84 158 C74 153 74 144 84 139 L208 77 C222 70 240 70 254 77 L378 139 C388 144 388 153 378 158 L254 220 C240 227 222 227 208 220 Z" fill="url(#evStageTop)"/>
                                    </g>
                                    <g transform="translate(130 84)" filter="url(#evPropShadow)">
                                        <polygon points="0,52 24,40 48,52 24,64" fill="#fff"/><polygon points="0,52 24,64 24,92 0,80" fill="#e2e8f0"/><polygon points="24,64 48,52 48,80 24,92" fill="#cbd5e1"/>
                                        <polygon points="52,28 76,16 100,28 76,40" fill="#a3e635"/><polygon points="52,28 76,40 76,92 52,80" fill="#0062ff"/><polygon points="76,40 100,28 100,80 76,92" fill="#0048be"/>
                                        <polygon points="104,52 128,40 152,52 128,64" fill="#fff"/><polygon points="104,52 128,64 128,92 104,80" fill="#e2e8f0"/><polygon points="128,64 152,52 152,80 128,92" fill="#cbd5e1"/>
                                        <g><animateTransform attributeName="transform" type="translate" values="0 0;0 -6;0 0" dur="2.8s" repeatCount="indefinite"/>
                                            <path d="M64 -8 L88 -8 L83 14 Q76 22 69 14 Z" fill="url(#evGold)"/><rect x="73" y="16" width="6" height="9" rx="2" fill="#d97706"/><ellipse cx="76" cy="27" rx="11" ry="4" fill="#b45309"/>
                                        </g>
                                    </g>
                                    <g transform="translate(300 34)" filter="url(#evPropShadow)">
                                        <ellipse cx="14" cy="118" rx="18" ry="8" fill="#92400e" opacity="0.18"/>
                                        <rect x="11" y="16" width="6" height="102" rx="3" fill="#334155"/><circle cx="14" cy="14" r="5" fill="#a3e635" stroke="#0f172a" stroke-width="1.5"/>
                                        <path d="M17 20 L84 36 L17 58 Z" fill="#0062ff" stroke="#fff" stroke-width="2" stroke-linejoin="round"><animate attributeName="d" values="M17 20 L84 36 L17 58 Z;M17 20 L76 31 L17 58 Z;M17 20 L84 36 L17 58 Z" dur="2s" repeatCount="indefinite"/></path>
                                        <path d="M26 34 L52 40" stroke="#a3e635" stroke-width="3.5" stroke-linecap="round"/>
                                    </g>
                                    <g transform="translate(70 100)" filter="url(#evPropShadow)">
                                        <rect x="0" y="0" width="64" height="42" rx="8" fill="#0f172a"/><rect x="0" y="0" width="64" height="8" rx="4" fill="#a3e635"/>
                                        <rect x="8" y="14" width="30" height="5" rx="2.5" fill="#38bdf8"><animate attributeName="width" values="14;36;30" dur="3s" repeatCount="indefinite"/></rect>
                                        <rect x="8" y="23" width="40" height="5" rx="2.5" fill="#a3e635"><animate attributeName="width" values="40;20;40" dur="3.4s" repeatCount="indefinite"/></rect>
                                        <rect x="8" y="32" width="22" height="5" rx="2.5" fill="#94a3b8"/>
                                    </g>
                                </g>
                            </svg>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </section>

    {{-- ========== 2. BAR LOMPAT CEPAT ANTAR BAGIAN ========== --}}
    <nav class="border-b border-outline-variant/40 bg-surface-container-low" aria-label="Lompat ke bagian">
        <div class="container-landing flex items-center gap-1.5 overflow-x-auto py-2 no-scrollbar">
            <a href="#tentang-acara" class="inline-flex min-h-[36px] shrink-0 items-center rounded-lg px-3 text-xs font-semibold text-on-surface-variant transition hover:bg-white hover:text-primary text-decoration-none">Tentang &amp; Dokumen</a>
            @if($eventner->tanggal || $eventner->tanggal_pendaftaran || $eventner->technical_meeting)
                <a href="#jadwal-penting" class="inline-flex min-h-[36px] shrink-0 items-center rounded-lg px-3 text-xs font-semibold text-on-surface-variant transition hover:bg-white hover:text-primary text-decoration-none">Alur Jadwal</a>
            @endif
            @if($eventner->competitionCategories->count() > 0)
                <a href="#kategori-lomba" class="inline-flex min-h-[36px] shrink-0 items-center rounded-lg px-3 text-xs font-semibold text-on-surface-variant transition hover:bg-white hover:text-primary text-decoration-none">Kategori &amp; Biaya</a>
            @endif
            @if($showArenaBlock)
                <a href="#dewan-juri" class="inline-flex min-h-[36px] shrink-0 items-center rounded-lg px-3 text-xs font-semibold text-on-surface-variant transition hover:bg-white hover:text-primary text-decoration-none">Dewan Juri</a>
            @endif
            @if($eventner->latitude && $eventner->longitude)
                <a href="#lokasi-venue" class="inline-flex min-h-[36px] shrink-0 items-center rounded-lg px-3 text-xs font-semibold text-on-surface-variant transition hover:bg-white hover:text-primary text-decoration-none">Lokasi</a>
            @endif
            @if($faqs->isNotEmpty())
                <a href="#faq-event" class="inline-flex min-h-[36px] shrink-0 items-center rounded-lg px-3 text-xs font-semibold text-on-surface-variant transition hover:bg-white hover:text-primary text-decoration-none">Tanya Jawab</a>
            @endif
        </div>
    </nav>

    {{-- ========== 3. KONTEN UTAMA 8:4 (6 KOMPOSISI BERBEDA + HUB STICKY KANAN) ========== --}}
    <div class="container-landing py-8 md:py-11">
        <div class="grid grid-cols-1 items-start gap-8 lg:grid-cols-12 lg:gap-10">

            {{-- ===== KOLOM KIRI (8/12) ===== --}}
            <div class="flex min-w-0 flex-col gap-10 lg:col-span-8">

                {{-- Strip Voter Tertinggi (satu-satunya aksen gelap tipis, hanya saat voting aktif) --}}
                @if($leaderboardData->isNotEmpty())
                    <div class="rounded-2xl border-b-4 border-secondary bg-[#0b1120] p-4 text-white shadow-[0_12px_28px_rgba(17,24,39,0.14)]" x-data="{ li: 0 }" x-init="setInterval(() => { li = (li + 1) % {{ $leaderboardData->count() }} }, 5000)">
                        <div class="mb-2.5 flex items-center justify-between gap-2">
                            <span class="font-mono text-[11px] font-bold uppercase tracking-wider text-secondary">Memimpin Vote</span>
                            <span class="text-[11px] font-semibold text-[#c6cbd6]">{{ $leaderboardData->count() }} kategori</span>
                        </div>
                        <div class="grid">
                            @foreach($leaderboardData as $idx => $item)
                                @php $cat = $item['category']; $topReg = $item['top']->first(); @endphp
                                <div x-show="li === {{ $idx }}"
                                     x-transition:enter="transition-opacity duration-400"
                                     x-transition:enter-start="opacity-0"
                                     x-transition:enter-end="opacity-100"
                                     style="grid-area: 1 / 1">
                                    @if($topReg)
                                        <div class="flex flex-wrap items-center justify-between gap-3">
                                            <div class="flex min-w-0 items-center gap-3">
                                                @if($topReg['logo_sekolah'])
                                                    <img src="{{ asset('storage/' . $topReg['logo_sekolah']) }}" alt="{{ $topReg['display_name'] }}" class="h-10 w-10 shrink-0 rounded-full border border-white/20 object-cover">
                                                @else
                                                    <span class="grid h-10 w-10 shrink-0 place-items-center rounded-full bg-secondary/20 text-secondary"><i class="ti ti-crown text-lg"></i></span>
                                                @endif
                                                <div class="min-w-0">
                                                    <span class="block text-[11px] text-[#c6cbd6]">{{ $cat->full_name ?? $cat->name }}</span>
                                                    <p class="truncate font-display text-sm font-bold text-white">{{ $topReg['display_name'] }} &middot; <span class="font-mono text-secondary">{{ number_format($topReg['total_votes'] ?? 0, 0, ',', '.') }} suara</span></p>
                                                </div>
                                            </div>
                                            <a href="{{ event_url($eventner, 'vote', ['selectedCategoryId' => $cat->id]) }}" class="btn-primary py-2 px-3.5 text-xs text-decoration-none">
                                                <i class="ti ti-thumb-up"></i> Vote
                                            </a>
                                        </div>
                                    @endif
                                </div>
                            @endforeach
                        </div>
                    </div>
                @endif

                {{-- Komposisi 1: Editorial Terbuka (Tentang Perlombaan + Dokumen Resmi) --}}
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
                        <p class="mt-3 text-sm text-on-surface-variant">Detail deskripsi acara belum ditambahkan oleh penyelenggara.</p>
                    @endif

                    {{-- Strip Dokumen Resmi --}}
                    @if($documents->isNotEmpty())
                        <div class="mt-5 grid grid-cols-1 gap-3 sm:grid-cols-2">
                            @foreach($documents as $d)
                                <a href="{{ event_url($eventner, 'documents.download', ['document' => $d->id]) }}"
                                   @if($d->bisa_dipratinjau) target="_blank" rel="noopener" title="Buka {{ $d->title }}" @else title="Unduh {{ $d->title }}" @endif
                                   class="group flex items-center gap-3 rounded-2xl border border-outline-variant/70 bg-white p-3.5 text-decoration-none transition hover:border-primary">
                                    <span class="flex h-10 w-10 shrink-0 items-center justify-center rounded-xl bg-primary/10 text-primary">
                                        <i class="ti {{ $d->ikon }} text-xl" aria-hidden="true"></i>
                                    </span>
                                    <span class="min-w-0 flex-1">
                                        <span class="block truncate text-sm font-bold text-deep-slate">
                                            {{ $d->title }}
                                            @if($d->is_primary)
                                                <span class="ms-1 rounded bg-primary/10 px-1.5 py-0.5 text-[10px] font-bold uppercase text-primary">Utama</span>
                                            @endif
                                        </span>
                                        <span class="mt-0.5 block font-mono text-[11px] text-on-surface-variant">
                                            {{ strtoupper($d->extension) }} &middot; {{ $d->ukuran_terbaca }}
                                        </span>
                                    </span>
                                    <i class="ti {{ $d->bisa_dipratinjau ? 'ti-external-link' : 'ti-download' }} shrink-0 text-primary" aria-hidden="true"></i>
                                </a>
                            @endforeach
                        </div>
                    @endif
                </section>

                {{-- Komposisi 2: Track Alur 3 Tahap --}}
                @if($eventner->tanggal || $eventner->tanggal_pendaftaran || $eventner->technical_meeting)
                    <section id="jadwal-penting" class="border-t border-outline-variant/50 pt-8">
                        <div class="mb-4 flex flex-wrap items-baseline justify-between gap-2">
                            <h2 class="font-display text-xl font-extrabold tracking-tight text-deep-slate sm:text-2xl">Alur &amp; jadwal penting</h2>
                            <a href="{{ event_url($eventner, 'rundown') }}" class="inline-flex items-center gap-1 text-xs font-semibold text-primary hover:underline text-decoration-none">
                                Lihat rundown lengkap <i class="ti ti-arrow-right" aria-hidden="true"></i>
                            </a>
                        </div>
                        <div class="grid grid-cols-1 gap-3 sm:grid-cols-3">
                            @if($eventner->tanggal_pendaftaran)
                                <article class="rounded-2xl border {{ !$pendaftaranTutup ? 'border-primary shadow-[0_0_0_2px_rgba(0,98,255,0.08)]' : 'border-outline-variant/60' }} bg-white p-4">
                                    <div class="mb-2.5 flex items-center justify-between gap-2">
                                        <span class="rounded-md bg-primary/10 px-2 py-0.5 font-mono text-[11px] font-bold text-primary">TAHAP 01</span>
                                        <span class="rounded-full px-2 py-0.5 text-[11px] font-bold {{ !$pendaftaranTutup ? 'bg-emerald-100 text-emerald-800' : 'bg-surface-container-high text-on-surface-variant' }}">
                                            {{ !$pendaftaranTutup ? 'Aktif' : 'Selesai' }}
                                        </span>
                                    </div>
                                    <time class="block font-mono text-xs font-bold text-deep-slate">
                                        {{ \Carbon\Carbon::parse($eventner->tanggal_pendaftaran)->translatedFormat('d F Y') }}
                                    </time>
                                    <h3 class="mt-1 font-display text-sm font-bold text-deep-slate">Batas Pendaftaran</h3>
                                    <p class="mt-1 text-xs text-on-surface-variant">Penutupan formulir pasukan, berkas, dan pembayaran.</p>
                                </article>
                            @endif

                            @if($eventner->technical_meeting)
                                <article class="rounded-2xl border border-outline-variant/60 bg-white p-4">
                                    <div class="mb-2.5 flex items-center justify-between gap-2">
                                        <span class="rounded-md bg-primary/10 px-2 py-0.5 font-mono text-[11px] font-bold text-primary">TAHAP 02</span>
                                        <span class="rounded-full bg-surface-container-high px-2 py-0.5 text-[11px] font-bold text-on-surface-variant">Wajib</span>
                                    </div>
                                    <time class="block font-mono text-xs font-bold text-deep-slate">
                                        {{ \Carbon\Carbon::parse($eventner->technical_meeting)->translatedFormat('d F Y, H:i') }} WIB
                                    </time>
                                    <h3 class="mt-1 font-display text-sm font-bold text-deep-slate">Technical Meeting</h3>
                                    <p class="mt-1 text-xs text-on-surface-variant">Pembahasan juknis penilaian &amp; undian nomor tampil.</p>
                                </article>
                            @endif

                            @if($eventner->tanggal)
                                <article class="rounded-2xl border border-outline-variant/60 bg-white p-4">
                                    <div class="mb-2.5 flex items-center justify-between gap-2">
                                        <span class="rounded-md bg-primary/10 px-2 py-0.5 font-mono text-[11px] font-bold text-primary">TAHAP 03</span>
                                        <span class="rounded-full bg-primary/10 px-2 py-0.5 text-[11px] font-bold text-primary">Hari H</span>
                                    </div>
                                    <time class="block font-mono text-xs font-bold text-deep-slate">
                                        @if($eventner->tanggal_akhir)
                                            {{ \Carbon\Carbon::parse($eventner->tanggal)->translatedFormat('d M') }} - {{ \Carbon\Carbon::parse($eventner->tanggal_akhir)->translatedFormat('d F Y') }}
                                        @else
                                            {{ \Carbon\Carbon::parse($eventner->tanggal)->translatedFormat('d F Y') }}
                                        @endif
                                    </time>
                                    <h3 class="mt-1 font-display text-sm font-bold text-deep-slate">Hari Pelaksanaan</h3>
                                    <p class="mt-1 text-xs text-on-surface-variant">Daftar ulang QR, penampilan pasukan, dan pengumuman juara.</p>
                                </article>
                            @endif
                        </div>
                    </section>
                @endif

                {{-- Komposisi 3: Kategori Lomba, Kuota & Biaya --}}
                @if($eventner->competitionCategories->count() > 0)
                    <section id="kategori-lomba" class="border-t border-outline-variant/50 pt-8">
                        <div class="mb-4 flex flex-wrap items-baseline justify-between gap-2">
                            <h2 class="font-display text-xl font-extrabold tracking-tight text-deep-slate sm:text-2xl">Kategori Lomba</h2>
                            <span class="rounded-full bg-primary/10 px-3 py-0.5 text-xs font-bold text-primary">
                                {{ $daftarTingkat->count() }} kategori
                                @if($totalKuota)
                                    &middot; total kuota {{ $totalKuota }}
                                @endif
                            </span>
                        </div>
                        <div class="flex flex-col gap-3">
                            @foreach($parents as $parent)
                                <div x-data="{ open: {{ $parent->children->count() > 2 ? 'false' : 'true' }} }">
                                    @if($parent->children->isNotEmpty())
                                        <button type="button"
                                                class="flex w-full cursor-pointer items-center justify-between gap-2 rounded-xl border border-outline-variant/60 bg-white px-4 py-3 text-sm font-bold text-deep-slate transition hover:border-primary/50"
                                                @click="open = !open"
                                                :class="open && 'rounded-b-none border-b-transparent'">
                                            <span class="inline-flex min-w-0 items-center gap-2">
                                                <span class="truncate">{{ $parent->name }}</span>
                                                <span class="shrink-0 font-mono text-[11px] font-semibold text-on-surface-variant">
                                                    {{ $parent->children->count() }} tingkat
                                                </span>
                                            </span>
                                            <i class="ti ti-chevron-down shrink-0 text-on-surface-variant transition-transform duration-200" :class="open && 'rotate-180'"></i>
                                        </button>
                                        <div x-show="open" x-collapse x-cloak class="rounded-b-xl border border-t-0 border-outline-variant/60 bg-white/70 p-3">
                                            <div class="grid gap-3 sm:grid-cols-2">
                                                @foreach($parent->children->sortBy('sort_order') as $child)
                                                    @include('livewire.public.partials._competition-category-card', ['category' => $child])
                                                @endforeach
                                            </div>
                                        </div>
                                    @else
                                        <div class="bg-white rounded-xl">
                                            @include('livewire.public.partials._competition-category-card', ['category' => $parent])
                                        </div>
                                    @endif
                                </div>
                            @endforeach

                            @php $orphans = $children->whereNotIn('parent_id', $parents->pluck('id')); @endphp
                            @foreach($orphans as $orphan)
                                <div class="bg-white rounded-xl">
                                    @include('livewire.public.partials._competition-category-card', ['category' => $orphan])
                                </div>
                            @endforeach
                        </div>
                    </section>
                @endif

                {{-- Komposisi 4: Dewan Juri — terang, kompak, filterable per mata lomba --}}
                @if($dewan->isNotEmpty())
                    @php
                        $juriGroups = $dewan->pluck('induk')->filter(fn ($v) => filled($v))->unique()->values();
                    @endphp
                    <section id="dewan-juri" class="border-t border-outline-variant/50 pt-8" x-data="{ juriFilter: 'all' }">
                        <div class="mb-4 flex flex-wrap items-end justify-between gap-2">
                            <div>
                                <span class="overline"><span class="h-px w-6 bg-primary"></span> Penilai</span>
                                <h2 class="mt-2 font-display text-xl font-extrabold tracking-tight text-deep-slate sm:text-2xl">Dewan Juri</h2>
                                <p class="mt-1 text-xs text-on-surface-variant">Penilai independen sesuai pembagian grup dan mata lomba.</p>
                            </div>
                            <span class="rounded-full bg-secondary/35 px-3 py-1 text-xs font-bold text-[#2c4703]">
                                {{ $dewan->count() }} Juri
                            </span>
                        </div>

                        @if($juriGroups->count() > 1)
                            <div class="mb-4 flex flex-wrap gap-1.5">
                                <button type="button"
                                        @click="juriFilter = 'all'"
                                        :class="juriFilter === 'all' ? 'bg-deep-slate text-white border-deep-slate' : 'bg-white text-on-surface-variant border-outline-variant/70 hover:border-primary/50'"
                                        class="rounded-full border px-3 py-1 text-xs font-semibold transition cursor-pointer">
                                    Semua
                                </button>
                                @foreach($juriGroups as $grp)
                                    <button type="button"
                                            @click="juriFilter = {{ Js::from($grp) }}"
                                            :class="juriFilter === {{ Js::from($grp) }} ? 'bg-deep-slate text-white border-deep-slate' : 'bg-white text-on-surface-variant border-outline-variant/70 hover:border-primary/50'"
                                            class="rounded-full border px-3 py-1 text-xs font-semibold transition cursor-pointer">
                                        {{ $grp }}
                                    </button>
                                @endforeach
                            </div>
                        @endif

                        <div class="lg:hidden">
                            @include('livewire.public.partials._dewan-juri-rows', ['dewan' => $dewan])
                        </div>
                        <div class="hidden lg:block">
                            @include('livewire.public.partials._dewan-juri-portraits', ['dewan' => $dewan])
                        </div>
                    </section>
                @endif

                {{-- Komposisi 5: Lokasi & Peta + Galeri + Tenant --}}
                @if(($eventner->latitude && $eventner->longitude) || $galleries->isNotEmpty() || $eventner->tenants->count() > 0)
                    <section id="lokasi-venue" class="border-t border-outline-variant/50 pt-8 space-y-8">
                        @if($eventner->latitude && $eventner->longitude)
                            <div>
                                <div class="mb-4 flex flex-wrap items-baseline justify-between gap-2">
                                    <h2 class="font-display text-xl font-extrabold tracking-tight text-deep-slate sm:text-2xl">Lokasi &amp; panduan lapangan</h2>
                                    @if($eventner->hasPublishedLayout())
                                        <a href="{{ event_url($eventner, 'denah') }}" class="inline-flex items-center gap-1 text-xs font-semibold text-primary hover:underline text-decoration-none">
                                            Buka denah venue <i class="ti ti-map-2" aria-hidden="true"></i>
                                        </a>
                                    @endif
                                </div>
                                <div class="overflow-hidden rounded-2xl border border-outline-variant/60 bg-white">
                                    <iframe
                                        width="100%"
                                        height="220"
                                        style="border:0"
                                        loading="lazy"
                                        allowfullscreen
                                        title="Peta lokasi {{ $eventner->nama_event }}"
                                        src="https://maps.google.com/maps?q={{ $eventner->latitude }},{{ $eventner->longitude }}&hl=id&z=15&output=embed">
                                    </iframe>
                                    <div class="flex flex-wrap items-center justify-between gap-3 border-t border-outline-variant/40 px-4 py-3 text-sm">
                                        <span class="font-semibold text-deep-slate">{{ $eventner->lokasi ?: $eventner->venue }}</span>
                                        <a href="https://maps.google.com/?q={{ $eventner->latitude }},{{ $eventner->longitude }}" target="_blank" rel="noopener" class="btn-ghost py-1.5 px-3 text-xs text-decoration-none">
                                            <i class="ti ti-direction-sign"></i> Petunjuk Arah
                                        </a>
                                    </div>
                                </div>
                            </div>
                        @endif

                        @if($galleries->isNotEmpty())
                            <div>
                                <h2 class="mb-3 font-display text-lg font-extrabold text-deep-slate">Galeri Foto</h2>
                                <div class="grid grid-cols-2 gap-2.5 sm:grid-cols-3">
                                    @foreach($galleries->take(6) as $gal)
                                        <a href="{{ asset('storage/' . $gal->image) }}" target="_blank" class="overflow-hidden rounded-xl border border-outline-variant/50 transition hover:opacity-90">
                                            <img src="{{ asset('storage/' . $gal->image) }}" class="h-28 w-full object-cover" alt="{{ $gal->caption ?? 'Foto Event' }}" loading="lazy">
                                        </a>
                                    @endforeach
                                </div>
                            </div>
                        @endif

                        @if($eventner->tenants->count() > 0)
                            <div>
                                <h2 class="mb-3 font-display text-lg font-extrabold text-deep-slate">Tenant &amp; Bazaar</h2>
                                <div class="grid gap-3 sm:grid-cols-2">
                                    @foreach($eventner->tenants as $tenant)
                                        <div class="flex items-center gap-3.5 rounded-xl border border-outline-variant/50 bg-white p-3.5">
                                            @if($tenant->logo)
                                                <img src="{{ asset('storage/' . $tenant->logo) }}" alt="{{ $tenant->name }}" class="h-12 w-12 rounded-lg object-cover">
                                            @else
                                                <div class="flex h-12 w-12 items-center justify-center rounded-lg bg-surface-container-high text-on-surface-variant">
                                                    <i class="ti ti-store text-xl"></i>
                                                </div>
                                            @endif
                                            <div>
                                                <h3 class="text-sm font-bold text-deep-slate">{{ $tenant->name }}</h3>
                                                <span class="block text-xs font-semibold uppercase tracking-wider text-on-surface-variant">
                                                    @if($tenant->type === 'culinary') Kuliner
                                                    @elseif($tenant->type === 'beverage') Minuman
                                                    @elseif($tenant->type === 'souvenir') Souvenir
                                                    @elseif($tenant->type === 'bazaar') Bazaar
                                                    @else Lainnya @endif
                                                </span>
                                            </div>
                                        </div>
                                    @endforeach
                                </div>
                            </div>
                        @endif
                    </section>
                @endif

                {{-- Komposisi 6: Tanya Jawab (FAQ) --}}
                @if($faqs->isNotEmpty())
                    <section id="faq-event" class="border-t border-outline-variant/50 pt-8">
                        <h2 class="mb-4 font-display text-xl font-extrabold tracking-tight text-deep-slate sm:text-2xl">Tanya Jawab (FAQ)</h2>
                        <div class="flex flex-col gap-2.5">
                            @foreach($faqs as $faq)
                                <details class="group rounded-2xl border border-outline-variant/60 bg-white p-4 transition hover:border-primary/40">
                                    <summary class="flex cursor-pointer list-none items-center justify-between gap-2 text-sm font-bold text-deep-slate">
                                        <span class="min-w-0">{{ $faq->question }}</span>
                                        <i class="ti ti-chevron-down text-on-surface-variant group-open:hidden"></i>
                                        <i class="ti ti-chevron-up hidden text-primary group-open:inline"></i>
                                    </summary>
                                    <p class="mt-3 text-sm leading-relaxed text-on-surface-variant">{{ $faq->answer }}</p>
                                </details>
                            @endforeach
                        </div>
                    </section>
                @endif
            </div>

            {{-- ===== KOLOM KANAN (4/12): STICKY PARTICIPATION COMMAND HUB ===== --}}
            <aside class="flex min-w-0 flex-col gap-4 self-start lg:sticky lg:top-24 lg:col-span-4"
                   x-data="{ activeTab: 'reg', selectedIdx: 0, tiers: @js($tierOptions), copied: false }">

                <div class="rounded-[20px] border border-outline-variant/70 bg-white p-5 shadow-[0_14px_34px_rgba(17,24,39,0.08)]">
                    @if($hasExtraTabs)
                        <div class="mb-4 flex gap-1 rounded-xl border border-outline-variant/50 bg-surface-container-low p-1" role="tablist">
                            <button type="button" role="tab" @click="activeTab = 'reg'"
                                    :aria-selected="activeTab === 'reg'"
                                    :class="activeTab === 'reg' ? 'bg-white text-deep-slate shadow-xs' : 'text-on-surface-variant hover:text-deep-slate'"
                                    class="min-h-[38px] flex-1 rounded-lg px-2 text-xs font-bold transition">
                                Pasukan
                            </button>
                            @if($hasTicketTab)
                                <button type="button" role="tab" @click="activeTab = 'ticket'"
                                        :aria-selected="activeTab === 'ticket'"
                                        :class="activeTab === 'ticket' ? 'bg-white text-deep-slate shadow-xs' : 'text-on-surface-variant hover:text-deep-slate'"
                                        class="min-h-[38px] flex-1 rounded-lg px-2 text-xs font-bold transition">
                                    Tiket
                                </button>
                            @endif
                            @if($hasVoteTab)
                                <button type="button" role="tab" @click="activeTab = 'vote'"
                                        :aria-selected="activeTab === 'vote'"
                                        :class="activeTab === 'vote' ? 'bg-white text-deep-slate shadow-xs' : 'text-on-surface-variant hover:text-deep-slate'"
                                        class="min-h-[38px] flex-1 rounded-lg px-2 text-xs font-bold transition">
                                    Vote
                                </button>
                            @endif
                        </div>
                    @endif

                    {{-- PANEL 1: PENDAFTARAN PASUKAN --}}
                    <div x-show="activeTab === 'reg'">
                        <div class="mb-3.5 flex items-center justify-between gap-2">
                            <h2 class="font-display text-base font-extrabold text-deep-slate">Pendaftaran Lomba</h2>
                            <span class="rounded-full px-2.5 py-0.5 text-[11px] font-bold {{ $pendaftaranTutup ? 'bg-surface-container-high text-on-surface-variant' : 'bg-secondary/30 text-[#2c4703]' }}">
                                {{ $pendaftaranTutup ? 'Ditutup' : 'Dibuka' }}
                            </span>
                        </div>

                        {{-- Hitung mundur pendaftaran tunggal --}}
                        @if($batasPendaftaran)
                            @if($batasPendaftaran->isPast())
                                <div class="mb-4 rounded-xl border border-outline-variant/50 bg-surface-container-low p-3 text-center">
                                    <div class="flex items-center justify-center gap-1.5 text-sm font-bold text-deep-slate">
                                        <i class="ti ti-lock text-on-surface-variant" aria-hidden="true"></i>
                                        <span>Pendaftaran Telah Ditutup</span>
                                    </div>
                                    <span class="mt-0.5 block text-xs text-on-surface-variant">
                                        Batas pendaftaran {{ $batasPendaftaran->translatedFormat('d F Y') }}
                                    </span>
                                </div>
                            @else
                                <div class="mb-4 rounded-xl border border-red-500/20 bg-surface-container-low/60 p-3" x-data="countdown('{{ $batasPendaftaran->toIso8601String() }}')">
                                    <span class="mb-2 block text-center font-mono text-[10px] font-semibold uppercase tracking-wider text-on-surface-variant">Pendaftaran Ditutup Dalam</span>
                                    <div class="grid grid-cols-4 gap-1.5">
                                        <div class="rounded-lg border border-outline-variant/40 bg-white py-1.5 text-center">
                                            <span class="block font-mono text-base font-extrabold leading-tight text-red-600" x-text="days"></span>
                                            <span class="text-[9px] font-semibold uppercase text-on-surface-variant">Hari</span>
                                        </div>
                                        <div class="rounded-lg border border-outline-variant/40 bg-white py-1.5 text-center">
                                            <span class="block font-mono text-base font-extrabold leading-tight text-red-600" x-text="hours"></span>
                                            <span class="text-[9px] font-semibold uppercase text-on-surface-variant">Jam</span>
                                        </div>
                                        <div class="rounded-lg border border-outline-variant/40 bg-white py-1.5 text-center">
                                            <span class="block font-mono text-base font-extrabold leading-tight text-red-600" x-text="minutes"></span>
                                            <span class="text-[9px] font-semibold uppercase text-on-surface-variant">Mnt</span>
                                        </div>
                                        <div class="rounded-lg border border-outline-variant/40 bg-white py-1.5 text-center">
                                            <span class="block font-mono text-base font-extrabold leading-tight text-red-600" x-text="seconds"></span>
                                            <span class="text-[9px] font-semibold uppercase text-on-surface-variant">Det</span>
                                        </div>
                                    </div>
                                </div>
                            @endif
                        @endif

                        {{-- Pemilih tingkat lomba interaktif (dikelompokkan per kategori lomba induk) --}}
                        @if($tierOptions->isNotEmpty() && !$pendaftaranTutup)
                            <div class="mb-3.5 max-h-[380px] space-y-3.5 overflow-y-auto pr-0.5">
                                @foreach($tierGroups as $parentLabel => $groupItems)
                                    <div class="space-y-1.5">
                                        @if($parentLabel !== '')
                                            <div class="flex items-center gap-2 px-0.5">
                                                <span class="inline-flex items-center gap-1 rounded-md bg-primary/10 px-2 py-0.5 text-[10px] font-bold uppercase tracking-wider text-primary">
                                                    <i class="ti ti-trophy text-[11px]" aria-hidden="true"></i>
                                                    {{ $parentLabel }}
                                                </span>
                                                <div class="h-px flex-1 bg-outline-variant/40"></div>
                                            </div>
                                        @endif

                                        @foreach($groupItems as $tier)
                                            @php $idx = $tier['idx']; @endphp
                                            <button type="button" @click="selectedIdx = {{ $idx }}"
                                                    :aria-pressed="selectedIdx === {{ $idx }}"
                                                    :class="selectedIdx === {{ $idx }} ? 'border-primary bg-primary/[0.04]' : 'border-outline-variant/60 bg-white hover:border-outline'"
                                                    class="flex w-full items-center justify-between gap-2.5 rounded-xl border-[1.5px] px-3 py-2.5 text-left transition">
                                                <div class="min-w-0">
                                                    <span class="block truncate text-xs font-bold text-deep-slate sm:text-sm">{{ $tier['name'] }}</span>
                                                    <span class="block text-[11px] text-on-surface-variant">{{ $tier['quota_label'] }}</span>
                                                </div>
                                                <span class="shrink-0 font-mono text-xs font-bold text-deep-slate">{{ $tier['price_label'] }}</span>
                                            </button>
                                        @endforeach
                                    </div>
                                @endforeach
                            </div>

                            <div class="mb-3.5 flex items-baseline justify-between gap-2 border-t border-outline-variant/50 pt-3 text-xs text-on-surface-variant">
                                <span class="truncate pr-2" x-text="tiers[selectedIdx]?.display_label"></span>
                                <strong class="shrink-0 font-display text-lg font-extrabold text-deep-slate" x-text="tiers[selectedIdx]?.price_label"></strong>
                            </div>
                        @endif

                        <div class="flex flex-col gap-2">
                            @if(!$pendaftaranTutup)
                                <a href="{{ event_url($eventner, 'register') }}" class="btn-primary min-h-[44px] w-full justify-center text-sm font-bold text-decoration-none">
                                    <i class="ti ti-clipboard-list text-base" aria-hidden="true"></i>
                                    {{ ($eventner->registration_status ?? 'open') == 'booking' ? 'Booking Slot Sekarang' : 'Daftar Sekarang' }}
                                </a>
                            @else
                                <a href="{{ event_url($eventner, 'results') }}" class="btn-secondary min-h-[44px] w-full justify-center text-sm font-bold text-decoration-none">
                                    <i class="ti ti-podium text-base" aria-hidden="true"></i>
                                    Lihat Hasil &amp; Peringkat
                                </a>
                            @endif

                            <div class="grid grid-cols-2 gap-2">
                                <a href="{{ event_url($eventner, 'participant') }}" class="btn-ghost min-h-[38px] px-2.5 py-2 text-xs text-decoration-none">
                                    <i class="ti ti-users"></i> {{ $totalReg }} Peserta
                                </a>
                                <a href="{{ event_url($eventner, 'results') }}" class="btn-ghost min-h-[38px] px-2.5 py-2 text-xs text-decoration-none">
                                    <i class="ti ti-trophy"></i> Hasil
                                </a>
                            </div>
                        </div>
                    </div>

                    {{-- PANEL 2: TIKET --}}
                    @if($hasTicketTab)
                        <div x-show="activeTab === 'ticket'" x-cloak>
                            <h2 class="font-display text-base font-extrabold text-deep-slate">E-Tiket Penonton</h2>
                            <p class="mt-1.5 text-xs leading-relaxed text-on-surface-variant">Masuk venue lebih cepat dengan e-tiket QR yang aktif otomatis setelah pembayaran QRIS.</p>
                            @php $mulaiTiket = $eventner->startingTicketPrice(); @endphp
                            <div class="mt-4 flex items-baseline justify-between border-t border-outline-variant/50 pt-3 text-xs text-on-surface-variant">
                                <span>Mulai dari</span>
                                <strong class="font-display text-lg font-extrabold text-deep-slate">
                                    {{ $mulaiTiket ? 'Rp ' . number_format($mulaiTiket, 0, ',', '.') : 'Gratis' }}
                                </strong>
                            </div>
                            <a href="{{ event_url($eventner, 'ticket') }}" class="btn-secondary mt-3.5 min-h-[44px] w-full justify-center text-sm font-bold text-decoration-none">
                                <i class="ti ti-ticket text-base"></i> Beli E-Tiket
                            </a>
                        </div>
                    @endif

                    {{-- PANEL 3: VOTE --}}
                    @if($hasVoteTab)
                        <div x-show="activeTab === 'vote'" x-cloak>
                            <h2 class="font-display text-base font-extrabold text-deep-slate">Voting Pasukan Favorit</h2>
                            <p class="mt-1.5 text-xs leading-relaxed text-on-surface-variant">Dukung pasukan pilihan Anda untuk meraih kategori Juara Favorit Penonton.</p>
                            <a href="{{ event_url($eventner, 'vote') }}" class="btn-primary mt-4 min-h-[44px] w-full justify-center text-sm font-bold text-decoration-none">
                                <i class="ti ti-thumb-up text-base"></i> Buka Halaman Vote
                            </a>
                        </div>
                    @endif
                </div>

                {{-- Rundown Ringkas --}}
                @if($rundowns->isNotEmpty())
                    <div class="surface-card p-4">
                        <div class="mb-2.5 flex items-center justify-between">
                            <h3 class="font-display text-sm font-extrabold text-deep-slate">Rundown Hari Lomba</h3>
                            <a href="{{ event_url($eventner, 'rundown') }}" class="text-xs font-semibold text-primary hover:underline text-decoration-none">Semua</a>
                        </div>
                        <div class="flex flex-col gap-2">
                            @foreach($rundowns->take(3) as $item)
                                <div class="flex items-start gap-2.5 border-b border-outline-variant/30 pb-2 last:border-0 last:pb-0">
                                    <span class="shrink-0 rounded bg-surface-container-low px-2 py-0.5 font-mono text-[11px] font-bold text-deep-slate">
                                        {{ \Carbon\Carbon::parse($item->start_time)->format('H:i') }}
                                    </span>
                                    <span class="truncate text-xs font-semibold text-deep-slate">{{ $item->title }}</span>
                                </div>
                            @endforeach
                        </div>
                    </div>
                @endif

                {{-- Kontak Panitia & Bagikan --}}
                <div class="surface-card p-4">
                    <div class="flex items-center justify-between gap-2">
                        <div class="min-w-0">
                            <p class="truncate text-sm font-bold text-deep-slate">{{ $eventner->diselenggarakan_oleh ?: $eventner->nama_event }}</p>
                            <p class="text-[11px] text-on-surface-variant">Kontak resmi kepanitiaan</p>
                        </div>
                        @if($waNumber)
                            <a href="https://wa.me/{{ $waNumber }}?text={{ urlencode('Halo, saya ingin bertanya tentang event ' . $eventner->nama_event) }}"
                               target="_blank" rel="noopener"
                               class="btn-ghost shrink-0 py-1.5 px-3 text-xs text-decoration-none">
                                <i class="ti ti-brand-whatsapp text-base text-emerald-600"></i> WhatsApp
                            </a>
                        @endif
                    </div>

                    <div class="mt-3 flex flex-wrap items-center gap-2 border-t border-outline-variant/40 pt-3">
                        @if($eventner->link_instagram)
                            <a href="{{ $eventner->link_instagram }}" target="_blank" rel="noopener" class="btn-ghost flex-1 py-1.5 px-2.5 text-xs text-decoration-none">
                                <i class="ti ti-brand-instagram"></i> Instagram
                            </a>
                        @endif
                        @if($eventner->link_tiktok)
                            <a href="{{ $eventner->link_tiktok }}" target="_blank" rel="noopener" class="btn-ghost flex-1 py-1.5 px-2.5 text-xs text-decoration-none">
                                <i class="ti ti-brand-tiktok"></i> TikTok
                            </a>
                        @endif
                        <button type="button"
                                @click="navigator.clipboard?.writeText('{{ event_url($eventner, 'detail') }}'); copied = true; setTimeout(() => copied = false, 2000)"
                                class="btn-ghost flex-1 py-1.5 px-2.5 text-xs">
                            <i class="ti" :class="copied ? 'ti-check text-emerald-600' : 'ti-link'"></i>
                            <span x-text="copied ? 'Tersalin!' : 'Salin Tautan'"></span>
                        </button>
                    </div>
                </div>
            </aside>
        </div>

        {{-- Sponsor & Media Partner --}}
        @if($eventner->sponsors->count() > 0)
            @php
                $sGrouped = $eventner->sponsors->groupBy('type');
                $typeOrders = ['sponsor', 'gold', 'silver', 'bronze', 'medpart', 'partner', 'supporting'];
                $typeLabels = [
                    'sponsor' => 'Sponsor Utama',
                    'gold' => 'Sponsor Gold',
                    'silver' => 'Sponsor Silver',
                    'bronze' => 'Sponsor Bronze',
                    'medpart' => 'Media Partner',
                    'partner' => 'Event Partner',
                    'supporting' => 'Supporting',
                ];
                $tierSizes = [
                    'sponsor' => 'h-20 md:h-24',
                    'gold' => 'h-16 md:h-20',
                    'silver' => 'h-14 md:h-16',
                    'bronze' => 'h-12 md:h-14',
                    'medpart' => 'h-10 md:h-12',
                    'partner' => 'h-10 md:h-12',
                    'supporting' => 'h-8 md:h-10',
                ];
            @endphp
            <section class="mt-12 border-t border-outline-variant/50 pt-10">
                <div class="mb-8 text-center">
                    <h2 class="font-display text-lg font-extrabold text-deep-slate">Sponsor &amp; Media Partner</h2>
                    <p class="mt-1 text-sm text-on-surface-variant">Terima kasih kepada para mitra yang telah mendukung acara ini.</p>
                </div>
                <div class="flex flex-col items-center gap-8">
                    @foreach($typeOrders as $t)
                        @if(isset($sGrouped[$t]) && $sGrouped[$t]->count() > 0)
                            <div class="w-full">
                                <span class="mb-4 block text-center text-xs font-semibold uppercase tracking-[0.15em] text-on-surface-variant">{{ $typeLabels[$t] ?? $t }}</span>
                                <div class="flex flex-wrap items-center justify-center gap-8 md:gap-12">
                                    @foreach($sGrouped[$t] as $sponsor)
                                        @if($sponsor->link)<a href="{{ $sponsor->link }}" target="_blank" rel="noopener" class="transition hover:opacity-80">@endif
                                        @if($sponsor->logo)
                                            <img src="{{ asset('storage/' . $sponsor->logo) }}" class="{{ $tierSizes[$t] ?? 'h-12' }} w-auto max-w-[200px] object-contain" alt="{{ $sponsor->name }}" loading="lazy">
                                        @else
                                            <span class="text-sm font-bold uppercase tracking-wider text-on-surface-variant">{{ $sponsor->name }}</span>
                                        @endif
                                        @if($sponsor->link)</a>@endif
                                    @endforeach
                                </div>
                            </div>
                        @endif
                    @endforeach
                </div>
            </section>
        @endif
    </div>

    {{-- ========== POSTER ZOOM MODAL (LIGHTBOX) ========== --}}
    @if($eventner->poster)
        <div x-data="posterZoomViewer()"
             x-show="isOpen"
             x-cloak
             @open-poster-zoom.window="open($event.detail)"
             @keydown.escape.window="close()"
             x-transition:enter="transition ease-out duration-200"
             x-transition:enter-start="opacity-0"
             x-transition:enter-end="opacity-100"
             x-transition:leave="transition ease-in duration-150"
             x-transition:leave-start="opacity-100"
             x-transition:leave-end="opacity-0"
             class="fixed inset-0 z-50 flex flex-col justify-between overflow-hidden bg-slate-950/92 backdrop-blur-md select-none"
             role="dialog"
             aria-modal="true"
             aria-label="Penampil Zoom Poster Acara">

            {{-- Top Bar --}}
            <div class="relative z-20 flex items-center justify-between px-4 py-3 bg-gradient-to-b from-black/80 via-black/40 to-transparent">
                <div class="flex items-center gap-2 min-w-0 pr-4">
                    <i class="ti ti-photo text-white/70 text-lg shrink-0"></i>
                    <h4 class="text-sm font-semibold text-white/95 truncate m-0" x-text="title"></h4>
                </div>
                <div class="flex items-center gap-1.5 shrink-0">
                    <a :href="src"
                       target="_blank"
                       class="p-2 rounded-lg text-white/75 hover:text-white hover:bg-white/10 transition-colors text-decoration-none inline-flex items-center justify-center"
                       title="Buka gambar di tab baru">
                        <i class="ti ti-external-link text-lg"></i>
                    </a>
                    <button type="button"
                            @click="close()"
                            class="p-2 rounded-lg text-white/75 hover:text-white hover:bg-white/10 transition-colors inline-flex items-center justify-center focus:outline-none focus:ring-2 focus:ring-white/30"
                            title="Tutup (Esc)"
                            aria-label="Tutup penampil poster">
                        <i class="ti ti-x text-xl"></i>
                    </button>
                </div>
            </div>

            {{-- Main Scrollable Viewport --}}
            <div x-ref="viewport"
                 class="flex-1 w-full h-full overflow-y-auto overflow-x-auto overscroll-contain select-none focus:outline-none"
                 :class="cursorClass"
                 tabindex="0"
                 @mousedown="startPan($event)"
                 @mousemove.window="onPan($event)"
                 @mouseup.window="stopPan()"
                 @wheel="handleWheel($event)"
                 @click="handleBackdropClick($event)">

                <div x-ref="wrapper"
                     class="min-h-full min-w-full flex justify-center p-4 md:p-8"
                     :class="mode === 'fit-screen' ? 'items-center' : 'items-start'">

                    <img :src="src"
                         :alt="title"
                         draggable="false"
                         @dblclick.stop="toggleFit()"
                         :style="imageStyle"
                         :class="imageClass"
                         class="select-none rounded shadow-2xl transition-[width,max-width] duration-150" />
                </div>
            </div>

            {{-- Bottom Controls Toolbar --}}
            <div class="relative z-20 pb-4 px-4 flex flex-col items-center gap-2 pointer-events-none">
                <div class="pointer-events-auto inline-flex items-center gap-1 rounded-full bg-slate-900/90 border border-white/15 px-3 py-1.5 shadow-2xl backdrop-blur-md text-white">
                    <button type="button"
                            @click.stop="zoomOut()"
                            class="p-1.5 rounded-full hover:bg-white/15 transition-colors inline-flex items-center justify-center focus:outline-none"
                            title="Perkecil (Zoom Out)"
                            aria-label="Perkecil">
                        <i class="ti ti-zoom-out text-base"></i>
                    </button>

                    <button type="button"
                            @click.stop="toggleFit()"
                            class="px-2.5 py-1 text-xs font-semibold hover:bg-white/15 rounded-full transition-colors focus:outline-none inline-flex items-center gap-1"
                            :title="mode === 'fit-screen' ? 'Klik untuk Mode Baca (Lebar Penuh & Scroll)' : 'Klik untuk Pas Layar'"
                            aria-label="Ganti mode tampilan">
                        <i :class="mode === 'fit-screen' ? 'ti ti-arrows-vertical' : 'ti ti-arrows-maximize'" class="text-xs"></i>
                        <span x-text="modeText"></span>
                    </button>

                    <button type="button"
                            @click.stop="zoomIn()"
                            class="p-1.5 rounded-full hover:bg-white/15 transition-colors inline-flex items-center justify-center focus:outline-none"
                            title="Perbesar (Zoom In)"
                            aria-label="Perbesar">
                        <i class="ti ti-zoom-in text-base"></i>
                    </button>

                    <span class="h-4 w-px bg-white/20 mx-0.5"></span>

                    <button type="button"
                            @click.stop="resetZoom()"
                            class="p-1.5 rounded-full hover:bg-white/15 transition-colors inline-flex items-center justify-center focus:outline-none"
                            title="Reset Ukuran dan Posisi"
                            aria-label="Reset ukuran">
                        <i class="ti ti-rotate text-base"></i>
                    </button>

                    <a :href="src"
                       download
                       class="p-1.5 rounded-full hover:bg-white/15 text-white text-decoration-none transition-colors inline-flex items-center justify-center focus:outline-none"
                       title="Unduh Poster Asli"
                       aria-label="Unduh poster">
                        <i class="ti ti-download text-base"></i>
                    </a>
                </div>

                <p class="text-[11px] text-white/70 text-center font-medium drop-shadow m-0 hidden sm:block">
                    Scroll mouse untuk geser ke atas/bawah &bull; Tarik gambar untuk pan &bull; Dobel-klik untuk ganti mode &bull; Esc untuk tutup
                </p>
                <p class="text-[10px] text-white/70 text-center font-medium drop-shadow m-0 sm:hidden">
                    Geser atas/bawah untuk membaca &bull; Dobel-ketuk untuk ganti ukuran &bull; Tutup via &times;
                </p>
            </div>
        </div>
    @endif
@endif
</div>

@push('scripts')
{{-- Alpine Component Definitions --}}
<script>
(function() {
    function registerAlpineComponents() {
        if (!window.Alpine) return;

        if (!window.Alpine._hasCountdownData) {
            window.Alpine._hasCountdownData = true;
            Alpine.data('countdown', (targetDate) => ({
                days: '00', hours: '00', minutes: '00', seconds: '00',
                init() {
                    this.update();
                    setInterval(() => this.update(), 1000);
                },
                update() {
                    const target = new Date(targetDate).getTime();
                    const now = Date.now();
                    const diff = target - now;
                    if (diff <= 0) {
                        this.days = '00'; this.hours = '00'; this.minutes = '00'; this.seconds = '00';
                        return;
                    }
                    this.days = String(Math.floor(diff / 86400000)).padStart(2, '0');
                    this.hours = String(Math.floor((diff % 86400000) / 3600000)).padStart(2, '0');
                    this.minutes = String(Math.floor((diff % 3600000) / 60000)).padStart(2, '0');
                    this.seconds = String(Math.floor((diff % 60000) / 1000)).padStart(2, '0');
                }
            }));
        }

        if (!window.Alpine._hasPosterZoomViewer) {
            window.Alpine._hasPosterZoomViewer = true;
            Alpine.data('posterZoomViewer', () => ({
                isOpen: false,
                src: '',
                title: '',
                mode: 'fit-width',
                scale: 1,
                isTall: true,
                isPanning: false,
                hasMoved: false,
                startX: 0,
                startY: 0,
                scrollLeftStart: 0,
                scrollTopStart: 0,
                baseWidth: 768,

                get imageStyle() {
                    if (this.mode === 'custom') {
                        const width = Math.round(this.baseWidth * this.scale);
                        return `width: ${width}px; max-width: none; height: auto;`;
                    }
                    return '';
                },

                get imageClass() {
                    if (this.mode === 'fit-screen') {
                        return 'max-h-[calc(100vh-8.5rem)] max-w-[92vw] w-auto h-auto object-contain';
                    }
                    if (this.mode === 'fit-width') {
                        return 'w-full max-w-2xl md:max-w-3xl h-auto object-contain';
                    }
                    return 'h-auto object-contain';
                },

                get modeText() {
                    if (this.mode === 'fit-screen') return 'Pas Layar';
                    if (this.mode === 'fit-width') return 'Lebar Penuh';
                    return Math.round(this.scale * 100) + '%';
                },

                get cursorClass() {
                    if (this.isPanning) return 'cursor-grabbing';
                    if (this.mode === 'fit-screen') return 'cursor-zoom-in';
                    return 'cursor-grab';
                },

                open(detail) {
                    if (!detail || !detail.src) return;
                    this.src = detail.src;
                    this.title = detail.title || 'Poster Acara';
                    this.mode = 'fit-width';
                    this.scale = 1;
                    this.isPanning = false;
                    this.hasMoved = false;
                    this.isOpen = true;
                    document.body.classList.add('overflow-hidden');

                    const img = new Image();
                    img.onload = () => {
                        this.isTall = img.naturalHeight > img.naturalWidth;
                        if (!this.isTall) {
                            this.mode = 'fit-screen';
                        } else {
                            this.mode = 'fit-width';
                        }
                        this.$nextTick(() => {
                            if (this.$refs.viewport) {
                                this.$refs.viewport.scrollTop = 0;
                                this.$refs.viewport.scrollLeft = 0;
                            }
                        });
                    };
                    img.src = this.src;

                    this.$nextTick(() => {
                        if (this.$refs.viewport) {
                            this.$refs.viewport.scrollTop = 0;
                            this.$refs.viewport.scrollLeft = 0;
                        }
                    });
                },

                close() {
                    this.isOpen = false;
                    document.body.classList.remove('overflow-hidden');
                },

                resetZoom() {
                    this.mode = this.isTall ? 'fit-width' : 'fit-screen';
                    this.scale = 1;
                    this.$nextTick(() => {
                        if (this.$refs.viewport) {
                            this.$refs.viewport.scrollTop = 0;
                            this.$refs.viewport.scrollLeft = 0;
                        }
                    });
                },

                setMode(newMode) {
                    this.mode = newMode;
                    this.scale = 1;
                },

                toggleFit() {
                    if (this.mode === 'fit-width') {
                        this.setMode('fit-screen');
                    } else {
                        this.setMode('fit-width');
                    }
                },

                zoomIn() {
                    if (this.mode === 'fit-screen') {
                        this.mode = 'fit-width';
                        this.scale = 1;
                    } else if (this.mode === 'fit-width') {
                        this.mode = 'custom';
                        this.scale = 1.25;
                    } else {
                        this.scale = Math.min(3.0, +(this.scale + 0.25).toFixed(2));
                    }
                },

                zoomOut() {
                    if (this.mode === 'fit-width') {
                        this.mode = 'fit-screen';
                        this.scale = 1;
                    } else if (this.mode === 'custom') {
                        if (this.scale <= 1.0) {
                            this.mode = 'fit-screen';
                            this.scale = 1;
                        } else {
                            this.scale = Math.max(0.4, +(this.scale - 0.25).toFixed(2));
                        }
                    } else {
                        this.mode = 'custom';
                        this.scale = 0.75;
                    }
                },

                handleWheel(e) {
                    if (e.ctrlKey || e.metaKey) {
                        e.preventDefault();
                        if (e.deltaY < 0) {
                            this.zoomIn();
                        } else {
                            this.zoomOut();
                        }
                    }
                },

                startPan(e) {
                    if (e.button !== 0 || e.target.closest('button, a')) return;
                    this.isPanning = true;
                    this.hasMoved = false;
                    this.startX = e.clientX;
                    this.startY = e.clientY;
                    if (this.$refs.viewport) {
                        this.scrollLeftStart = this.$refs.viewport.scrollLeft;
                        this.scrollTopStart = this.$refs.viewport.scrollTop;
                    }
                },

                onPan(e) {
                    if (!this.isPanning || !this.$refs.viewport) return;
                    const dx = e.clientX - this.startX;
                    const dy = e.clientY - this.startY;
                    if (Math.abs(dx) > 4 || Math.abs(dy) > 4) {
                        this.hasMoved = true;
                    }
                    this.$refs.viewport.scrollLeft = this.scrollLeftStart - dx;
                    this.$refs.viewport.scrollTop = this.scrollTopStart - dy;
                },

                stopPan() {
                    this.isPanning = false;
                },

                handleBackdropClick(e) {
                    if (this.hasMoved) {
                        this.hasMoved = false;
                        return;
                    }
                    if (e.target === this.$refs.viewport || e.target === this.$refs.wrapper) {
                        this.close();
                    }
                }
            }));
        }
    }

    if (window.Alpine) {
        registerAlpineComponents();
    } else {
        document.addEventListener('alpine:init', registerAlpineComponents);
    }
})();
</script>
@endpush
