@php
    $eventners = $eventners ?? collect();
    $featured = $featuredEvent ?? null;

    $isPast = function ($ev) {
        $tglSelesai = $ev->tanggal_akhir ?: $ev->tanggal;
        return $tglSelesai && \Carbon\Carbon::parse($tglSelesai)->endOfDay()->isPast();
    };

    $allEvents = $featured
        ? collect([$featured])->merge($eventners)->unique('id')->values()
        : $eventners;

    $upcomingEvents = $allEvents->reject($isPast)->values();
    $pastEvents = $allEvents->filter($isPast)->values();
    $restEvents = $featured
        ? $eventners->reject(fn ($e) => $e->id === $featured->id)->values()
        : $eventners;
    $showFilter = $upcomingEvents->isNotEmpty() && $pastEvents->isNotEmpty();
@endphp

@if($allEvents->count() > 0)
<section id="eventners" class="section-pad bg-surface">
    <div class="container-landing">
        <div class="flex flex-wrap items-end justify-between gap-5">
            <div class="max-w-2xl">
                <h2 class="text-3xl font-extrabold tracking-tight md:text-4xl">Event yang berjalan di {{ app_name() }}</h2>
                <p class="mt-3 text-on-surface-variant">Yang akan datang tampil lebih dulu. Event yang sudah selesai tetap tersedia lengkap dengan hasilnya.</p>
            </div>

            @if($showFilter)
            <div class="flex flex-wrap gap-2" role="group" aria-label="Saring event" data-ev-filters>
                <button type="button" data-ev-filter="all" aria-pressed="true"
                        class="ev-fbtn min-h-[44px] rounded-full border border-deep-slate bg-deep-slate px-4 text-sm font-semibold text-white transition">
                    Semua
                </button>
                <button type="button" data-ev-filter="upcoming" aria-pressed="false"
                        class="ev-fbtn min-h-[44px] rounded-full border border-outline-variant bg-white px-4 text-sm font-semibold text-on-surface-variant transition hover:border-primary">
                    Akan datang
                </button>
                <button type="button" data-ev-filter="past" aria-pressed="false"
                        class="ev-fbtn min-h-[44px] rounded-full border border-outline-variant bg-white px-4 text-sm font-semibold text-on-surface-variant transition hover:border-primary">
                    Terlaksana
                </button>
            </div>
            @endif
        </div>

        <div class="mt-10" id="landing-event-grid">
            {{-- Kartu unggulan lebar penuh untuk event yang ditandai featured oleh admin --}}
            @if($featured)
            @php
                $featuredIsPast = $isPast($featured);
                $allCats = $featured->competitionCategories ?? collect();
                $allCatsById = $allCats->keyBy('id');
                $leafCats = $allCats->whereNotNull('parent_id')->values();
                $featuredCats = $leafCats->isNotEmpty() ? $leafCats : $allCats->values();
                $regOpen = ! $featuredIsPast
                    && ($featured->registration_status ?? 'open') !== 'closed'
                    && (! $featured->tanggal_pendaftaran || ! \Carbon\Carbon::parse($featured->tanggal_pendaftaran)->endOfDay()->isPast());
                $descPlain = $featured->deskripsi ? trim(preg_replace('/\s+/', ' ', strip_tags($featured->deskripsi))) : '';
                $featuredTicketOpen = ! $featuredIsPast
                    && (bool) $featured->ticket_active
                    && $featured->hasTicketPrice()
                    && (! $featured->ticket_end || ! \Illuminate\Support\Carbon::parse($featured->ticket_end)->isPast());
                $featuredVoteOpen = ! $featuredIsPast
                    && (bool) $featured->vote_active
                    && (! $featured->vote_end || ! \Illuminate\Support\Carbon::parse($featured->vote_end)->isPast());
                $featuredHargaTiket = $featuredTicketOpen ? $featured->startingTicketPrice() : null;
                $featuredAkhirVote = ($featuredVoteOpen && $featured->vote_end)
                    ? \Illuminate\Support\Carbon::parse($featured->vote_end)->translatedFormat('d M Y')
                    : null;
            @endphp
            <div class="surface-card surface-card-hover group grid overflow-hidden p-0 md:grid-cols-12" data-ev-item="{{ $featuredIsPast ? 'past' : 'upcoming' }}" data-featured-event="true">
                <a href="{{ event_url($featured, 'detail') }}" class="relative block min-h-[260px] overflow-hidden bg-surface-container-low md:col-span-5">
                    @if($featured->poster)
                        <img src="{{ Storage::url($featured->poster) }}" alt="{{ $featured->nama_event }}" class="h-full w-full object-cover object-top">
                    @else
                        <div class="flex h-full min-h-[260px] w-full items-center justify-center bg-surface-container-high">
                            <span class="font-display text-5xl font-extrabold text-primary/50">
                                {{ strtoupper(substr($featured->nama_event ?? '?', 0, 1)) }}
                            </span>
                        </div>
                    @endif
                </a>

                <div class="flex flex-col justify-between gap-5 p-6 md:col-span-7 md:p-8">
                    <div>
                        {{-- Badge pilihan + tingkat + status --}}
                        <div class="flex flex-wrap items-center gap-2">
                            <span class="rounded-full bg-primary px-3 py-1 text-xs font-semibold text-white">
                                Event Pilihan
                            </span>
                            @if($featured->tingkat_perlombaan)
                                <span class="rounded-full bg-deep-slate px-3 py-1 text-xs font-semibold text-white">
                                    {{ $featured->tingkat_perlombaan }}
                                </span>
                            @endif
                            <span class="rounded-full px-3 py-1 text-xs font-semibold {{ $regOpen ? 'bg-secondary/25 text-[#365314]' : 'bg-surface-container-high text-on-surface-variant' }}">
                                {{ $regOpen ? 'Pendaftaran Dibuka' : 'Pendaftaran Ditutup' }}
                            </span>
                            @if($featured->ticket_active)
                                <span class="rounded-full bg-primary/10 px-3 py-1 text-xs font-semibold text-primary">E-Tiket</span>
                            @endif
                            @if($featured->vote_active)
                                <span class="rounded-full bg-primary/10 px-3 py-1 text-xs font-semibold text-primary">Voting Aktif</span>
                            @endif
                        </div>

                        <h3 class="mt-3 font-display text-2xl font-extrabold leading-tight text-deep-slate transition-colors group-hover:text-primary md:text-3xl">
                            <a href="{{ event_url($featured, 'detail') }}">{{ $featured->nama_event }}</a>
                        </h3>
                        <p class="mt-1 flex items-center gap-1.5 text-sm font-medium text-on-surface-variant">
                            <span>{{ $featured->diselenggarakan_oleh }}</span>
                            @if($featured->is_verified)
                                <x-verified-badge size="xs" />
                            @endif
                        </p>

                        @if($descPlain)
                            <p class="mt-3 line-clamp-3 text-sm leading-relaxed text-on-surface-variant">
                                {{ \Illuminate\Support\Str::limit($descPlain, 240) }}
                            </p>
                        @endif

                        {{-- Grid informasi jadwal & lokasi --}}
                        <dl class="mt-5 grid grid-cols-1 gap-3 rounded-2xl border border-outline-variant/60 bg-surface-container-low/70 p-4 sm:grid-cols-2">
                            @if($featured->tanggal)
                            <div class="flex items-start gap-2.5">
                                <span class="grid h-8 w-8 shrink-0 place-items-center rounded-lg bg-white text-primary shadow-xs">
                                    <i class="ti ti-calendar-event text-base" aria-hidden="true"></i>
                                </span>
                                <div class="min-w-0">
                                    <dt class="text-[11px] font-semibold uppercase tracking-wider text-on-surface-variant">Pelaksanaan</dt>
                                    <dd class="text-sm font-semibold text-deep-slate">
                                        {{ \Carbon\Carbon::parse($featured->tanggal)->translatedFormat('d M Y') }}@if($featured->tanggal_akhir)<span class="font-normal text-on-surface-variant">&ndash;{{ \Carbon\Carbon::parse($featured->tanggal_akhir)->translatedFormat('d M Y') }}</span>@endif
                                    </dd>
                                </div>
                            </div>
                            @endif

                            @if($featured->lokasi || $featured->venue)
                            <div class="flex items-start gap-2.5">
                                <span class="grid h-8 w-8 shrink-0 place-items-center rounded-lg bg-white text-primary shadow-xs">
                                    <i class="ti ti-map-pin text-base" aria-hidden="true"></i>
                                </span>
                                <div class="min-w-0">
                                    <dt class="text-[11px] font-semibold uppercase tracking-wider text-on-surface-variant">Lokasi</dt>
                                    <dd class="truncate text-sm font-semibold text-deep-slate" title="{{ trim(($featured->venue ? $featured->venue . ', ' : '') . ($featured->lokasi ?? '')) }}">
                                        {{ $featured->lokasi ?: $featured->venue }}
                                    </dd>
                                </div>
                            </div>
                            @endif

                            @if($featured->tanggal_pendaftaran)
                            <div class="flex items-start gap-2.5">
                                <span class="grid h-8 w-8 shrink-0 place-items-center rounded-lg bg-white text-primary shadow-xs">
                                    <i class="ti ti-clock-hour-4 text-base" aria-hidden="true"></i>
                                </span>
                                <div class="min-w-0">
                                    <dt class="text-[11px] font-semibold uppercase tracking-wider text-on-surface-variant">Batas Pendaftaran</dt>
                                    <dd class="text-sm font-semibold text-deep-slate">
                                        {{ \Carbon\Carbon::parse($featured->tanggal_pendaftaran)->translatedFormat('d M Y') }}
                                    </dd>
                                </div>
                            </div>
                            @endif

                            @if($featured->technical_meeting)
                            <div class="flex items-start gap-2.5">
                                <span class="grid h-8 w-8 shrink-0 place-items-center rounded-lg bg-white text-primary shadow-xs">
                                    <i class="ti ti-presentation text-base" aria-hidden="true"></i>
                                </span>
                                <div class="min-w-0">
                                    <dt class="text-[11px] font-semibold uppercase tracking-wider text-on-surface-variant">Technical Meeting</dt>
                                    <dd class="text-sm font-semibold text-deep-slate">
                                        {{ \Carbon\Carbon::parse($featured->technical_meeting)->translatedFormat('d M Y') }}
                                    </dd>
                                </div>
                            </div>
                            @else
                            <div class="flex items-start gap-2.5">
                                <span class="grid h-8 w-8 shrink-0 place-items-center rounded-lg bg-white text-primary shadow-xs">
                                    <i class="ti ti-users text-base" aria-hidden="true"></i>
                                </span>
                                <div class="min-w-0">
                                    <dt class="text-[11px] font-semibold uppercase tracking-wider text-on-surface-variant">Pendaftar</dt>
                                    <dd class="text-sm font-semibold text-deep-slate">
                                        {{ $featured->registrations_count ?? $featured->registrations->count() }} peserta
                                    </dd>
                                </div>
                            </div>
                            @endif
                        </dl>

                        {{-- Daftar kategori lomba, kuota, dan biaya pendaftaran --}}
                        @if($featuredCats->isNotEmpty())
                        <div class="mt-5">
                            <div class="mb-2.5 flex items-center justify-between text-xs font-semibold uppercase tracking-wider text-on-surface-variant">
                                <span>Kategori &amp; Biaya Pendaftaran</span>
                                <span>{{ $featured->registrations_count ?? $featured->registrations->count() }} peserta terdaftar</span>
                            </div>
                            <div class="grid grid-cols-1 gap-2 sm:grid-cols-2">
                                @foreach($featuredCats->take(6) as $cat)
                                @php $catParentName = $cat->parent_id ? ($allCatsById->get($cat->parent_id)?->name ?? null) : null; @endphp
                                <div class="flex items-center justify-between gap-2 rounded-xl border border-outline-variant/60 bg-white px-3.5 py-2.5 text-xs">
                                    <div class="min-w-0">
                                        @if($catParentName)
                                            <p class="truncate text-[10px] font-bold uppercase tracking-wider text-primary">{{ $catParentName }}</p>
                                        @endif
                                        <p class="truncate font-semibold text-deep-slate">{{ $cat->name }}</p>
                                        @if($cat->kuota)
                                            <p class="text-[11px] text-on-surface-variant">Kuota {{ $cat->registrations_count ?? 0 }}/{{ $cat->kuota }} tim</p>
                                        @endif
                                    </div>
                                    <span class="shrink-0 font-mono text-xs font-bold text-primary">
                                        @if($cat->registration_fee && $cat->registration_fee > 0)
                                            Rp {{ number_format($cat->registration_fee, 0, ',', '.') }}
                                        @else
                                            Gratis
                                        @endif
                                    </span>
                                </div>
                                @endforeach
                            </div>
                            @if($featuredCats->count() > 6)
                                <p class="mt-2 text-xs text-on-surface-variant">+ {{ $featuredCats->count() - 6 }} kategori lainnya di halaman detail.</p>
                            @endif
                        </div>
                        @endif

                        {{-- Strip inline E-Tiket & Voting untuk Event Featured --}}
                        @if($featuredTicketOpen || $featuredVoteOpen)
                        <div class="mt-5 grid grid-cols-1 gap-3 rounded-2xl bg-deep-slate p-3.5 text-white {{ ($featuredTicketOpen && $featuredVoteOpen) ? 'sm:grid-cols-2' : '' }}" data-featured-tv-strip="true">
                            @if($featuredTicketOpen)
                            <div class="flex flex-col justify-between gap-3 rounded-xl border border-white/10 bg-white/[0.06] p-3.5">
                                <div>
                                    <div class="flex items-center justify-between gap-2">
                                        <span class="inline-flex items-center gap-1.5 font-display text-xs font-bold text-white">
                                            <i class="ti ti-ticket text-base text-secondary" aria-hidden="true"></i>
                                            E-Tiket Penonton
                                        </span>
                                        @if($featuredHargaTiket)
                                            <span class="rounded-full bg-secondary px-2.5 py-0.5 text-[11px] font-extrabold text-deep-slate">
                                                @if($featured->sellsTicketPerVenue())Mulai @endif Rp {{ number_format($featuredHargaTiket, 0, ',', '.') }}
                                            </span>
                                        @else
                                            <span class="rounded-full bg-white/15 px-2.5 py-0.5 text-[11px] font-bold text-white">Gratis</span>
                                        @endif
                                    </div>
                                    <p class="mt-1.5 text-xs leading-relaxed text-white/75">Beli tiket masuk penonton. E-tiket QR dikirim otomatis.</p>
                                </div>
                                <a href="{{ event_url($featured, 'ticket') }}"
                                   class="inline-flex min-h-[40px] w-full items-center justify-center gap-1.5 rounded-lg bg-primary px-3.5 text-xs font-bold text-white transition hover:brightness-110">
                                    <i class="ti ti-ticket text-sm" aria-hidden="true"></i>
                                    Beli Tiket
                                </a>
                            </div>
                            @endif

                            @if($featuredVoteOpen)
                            <div class="flex flex-col justify-between gap-3 rounded-xl border border-white/10 bg-white/[0.06] p-3.5">
                                <div>
                                    <div class="flex items-center justify-between gap-2">
                                        <span class="inline-flex items-center gap-1.5 font-display text-xs font-bold text-white">
                                            <i class="ti ti-thumb-up text-base text-secondary" aria-hidden="true"></i>
                                            Voting Favorit
                                        </span>
                                        <span class="inline-flex items-center gap-1 rounded-full bg-secondary/20 px-2.5 py-0.5 text-[11px] font-bold text-secondary">
                                            <span class="h-1.5 w-1.5 rounded-full bg-secondary"></span>
                                            Dibuka
                                        </span>
                                    </div>
                                    <p class="mt-1.5 text-xs leading-relaxed text-white/75">
                                        Dukung pasukan pilihan Anda.@if($featuredAkhirVote) Berakhir {{ $featuredAkhirVote }}.@endif
                                    </p>
                                </div>
                                <a href="{{ event_url($featured, 'vote') }}"
                                   class="inline-flex min-h-[40px] w-full items-center justify-center gap-1.5 rounded-lg bg-secondary px-3.5 text-xs font-extrabold text-deep-slate transition hover:brightness-105">
                                    <i class="ti ti-thumb-up text-sm" aria-hidden="true"></i>
                                    Vote Sekarang
                                </a>
                            </div>
                            @endif
                        </div>
                        @endif
                    </div>

                    {{-- Baris aksi bawah --}}
                    <div class="flex flex-wrap items-center gap-2.5 border-t border-outline-variant/50 pt-4">
                        <a href="{{ event_url($featured, 'detail') }}" class="btn-secondary">
                            Lihat Event
                        </a>
                        @if($regOpen)
                            <a href="{{ event_url($featured, 'register') }}" class="btn-primary">
                                Daftar Lomba
                            </a>
                        @endif
                        @if($featured->link_whatsapp)
                            <a href="{{ $featured->link_whatsapp }}" target="_blank" rel="noopener" class="ml-auto inline-flex min-h-[44px] items-center gap-1.5 rounded-md px-3 text-xs font-semibold text-on-surface-variant transition hover:bg-surface-container-low hover:text-primary">
                                <i class="ti ti-brand-whatsapp text-base text-[#16a34a]"></i> Kontak Panitia
                            </a>
                        @endif
                    </div>
                </div>
            </div>
            @endif

            {{-- Carousel Horizontal untuk Event Lainnya --}}
            @if($restEvents->isNotEmpty())
            <div class="{{ $featured ? 'mt-12' : '' }}" id="landing-event-carousel">
                {{-- Toolbar Carousel --}}
                <div class="flex flex-wrap items-center justify-between gap-4">
                    <div class="flex items-center gap-3">
                        <h3 class="font-display text-lg font-extrabold text-deep-slate md:text-xl">
                            {{ $featured ? 'Event Lainnya' : 'Daftar Event' }}
                        </h3>
                        <span id="landing-ev-badge-count"
                              class="inline-flex items-center rounded-full bg-surface-container-high/80 px-3 py-1 font-mono text-xs font-bold text-on-surface-variant">
                            {{ $restEvents->count() }} Event
                        </span>
                    </div>

                    <div class="flex items-center gap-3">
                        <span id="landing-ev-position" class="hidden font-mono text-xs font-semibold text-on-surface-variant sm:inline">
                            01 / {{ str_pad((string) $restEvents->count(), 2, '0', STR_PAD_LEFT) }}
                        </span>
                        <div class="flex items-center gap-2">
                            <button type="button" id="landing-ev-prev" aria-label="Geser event ke kiri"
                                    class="grid h-11 w-11 place-items-center rounded-xl border border-outline-variant bg-white text-deep-slate shadow-xs transition hover:border-primary hover:bg-primary hover:text-white disabled:cursor-not-allowed disabled:opacity-35 disabled:hover:border-outline-variant disabled:hover:bg-white disabled:hover:text-deep-slate">
                                <i class="ti ti-arrow-left text-lg" aria-hidden="true"></i>
                            </button>
                            <button type="button" id="landing-ev-next" aria-label="Geser event ke kanan"
                                    class="grid h-11 w-11 place-items-center rounded-xl border border-outline-variant bg-white text-deep-slate shadow-xs transition hover:border-primary hover:bg-primary hover:text-white disabled:cursor-not-allowed disabled:opacity-35 disabled:hover:border-outline-variant disabled:hover:bg-white disabled:hover:text-deep-slate">
                                <i class="ti ti-arrow-right text-lg" aria-hidden="true"></i>
                            </button>
                        </div>
                    </div>
                </div>

                {{-- Track Carousel dengan edge fade di desktop --}}
                <div class="relative mt-5">
                    <div id="landing-ev-fade-left"
                         class="pointer-events-none absolute inset-y-0 left-0 z-10 hidden w-12 bg-gradient-to-r from-surface to-transparent opacity-0 transition-opacity duration-200 md:block"></div>
                    <div id="landing-ev-fade-right"
                         class="pointer-events-none absolute inset-y-0 right-0 z-10 hidden w-14 bg-gradient-to-l from-surface to-transparent transition-opacity duration-200 md:block"></div>

                    <div id="landing-event-track"
                         class="ev-carousel-track -mx-4 flex cursor-grab gap-5 overflow-x-auto px-4 pb-4 pt-1 md:mx-0 md:px-0">
                        @foreach($restEvents as $eventner)
                            @php $evPast = $isPast($eventner); @endphp
                            <div data-ev-item="{{ $evPast ? 'past' : 'upcoming' }}"
                                 class="ev-carousel-slide flex w-[84vw] max-w-[340px] shrink-0 sm:w-auto sm:max-w-none">
                                <div class="w-full sm:w-auto">
                                    @include('components.landing.eventner-card', ['eventner' => $eventner, 'expandableDrawer' => true])
                                </div>
                            </div>
                        @endforeach

                        {{-- Kartu penutup di ujung track menuju direktori lengkap --}}
                        <a href="{{ route('public.eventners') }}"
                           class="ev-carousel-slide group flex w-[230px] shrink-0 flex-col items-center justify-center rounded-2xl border-2 border-dashed border-outline-variant bg-white/70 p-6 text-center transition-all duration-200 hover:border-primary hover:bg-primary/5">
                            <span class="grid h-14 w-14 place-items-center rounded-2xl bg-primary/10 text-primary transition-transform duration-200 group-hover:scale-110 group-hover:bg-primary group-hover:text-white">
                                <i class="ti ti-arrow-up-right text-2xl" aria-hidden="true"></i>
                            </span>
                            <p class="mt-4 font-display text-base font-extrabold text-deep-slate">Lihat Semua Event</p>
                            <p class="mt-1 text-xs text-on-surface-variant">Lihat arsip lengkap &amp; jadwal lomba terbaru</p>
                        </a>
                    </div>
                </div>

                {{-- Progress Bar Geser + Tombol Lihat Semua --}}
                <div class="mt-5 flex flex-col items-center justify-between gap-4 sm:flex-row">
                    <div class="flex w-full items-center gap-3 sm:max-w-xs">
                        <div class="h-1.5 flex-1 overflow-hidden rounded-full bg-outline-variant/40">
                            <div id="landing-ev-progress"
                                 class="h-full rounded-full bg-primary transition-all duration-200"
                                 style="width: 35%"></div>
                        </div>
                        <span class="font-mono text-[11px] font-semibold text-on-surface-variant">Geser &rarr;</span>
                    </div>

                    <a href="{{ route('public.eventners') }}" class="inline-flex min-h-[44px] items-center justify-center gap-2 rounded-xl border border-dashed border-outline-variant bg-white px-5 py-2.5 text-sm font-semibold text-primary transition hover:border-primary hover:bg-primary/5">
                        Lihat Semua Penyelenggara
                        <i class="ti ti-arrow-right" aria-hidden="true"></i>
                    </a>
                </div>
            </div>
            @else
            <div class="mt-8 flex justify-center">
                <a href="{{ route('public.eventners') }}" class="inline-flex min-h-[44px] items-center justify-center gap-2 rounded-2xl border border-dashed border-outline-variant px-6 py-3 text-sm font-semibold text-primary transition hover:border-primary hover:bg-primary/5">
                    Lihat Semua Penyelenggara
                    <i class="ti ti-arrow-right" aria-hidden="true"></i>
                </a>
            </div>
            @endif
        </div>
    </div>

    @if($showFilter || $restEvents->isNotEmpty())
    <script>
        (function () {
            var grid = document.getElementById('landing-event-grid');
            var track = document.getElementById('landing-event-track');
            var btnPrev = document.getElementById('landing-ev-prev');
            var btnNext = document.getElementById('landing-ev-next');
            var progressBar = document.getElementById('landing-ev-progress');
            var posLabel = document.getElementById('landing-ev-position');
            var badgeCount = document.getElementById('landing-ev-badge-count');
            var fadeLeft = document.getElementById('landing-ev-fade-left');
            var fadeRight = document.getElementById('landing-ev-fade-right');
            var carouselWrap = document.getElementById('landing-event-carousel');

            var slides = track ? Array.from(track.querySelectorAll('[data-ev-item]')) : [];

            function visibleSlides() {
                return slides.filter(function (s) { return !s.hidden; });
            }

            function getStepWidth() {
                var first = visibleSlides()[0];
                return first ? first.getBoundingClientRect().width + 20 : 360;
            }

            function updateCarouselUI() {
                if (!track) return;
                var vis = visibleSlides();
                var total = vis.length;

                if (carouselWrap) {
                    carouselWrap.hidden = total === 0;
                }
                if (badgeCount) {
                    badgeCount.textContent = total + ' Event';
                }

                var maxScroll = Math.max(0, track.scrollWidth - track.clientWidth);
                var sl = track.scrollLeft;

                if (btnPrev) btnPrev.disabled = sl <= 4;
                if (btnNext) btnNext.disabled = maxScroll <= 4 || sl >= maxScroll - 4;

                if (fadeLeft) fadeLeft.style.opacity = sl > 10 ? '1' : '0';
                if (fadeRight) fadeRight.style.opacity = sl < maxScroll - 10 ? '1' : '0';

                if (progressBar) {
                    var ratio = maxScroll > 0 ? sl / maxScroll : 1;
                    var minBar = total > 0 ? Math.max(18, Math.round(100 / Math.max(total, 1))) : 100;
                    var widthPct = maxScroll > 0 ? minBar + ratio * (100 - minBar) : 100;
                    progressBar.style.width = Math.min(100, Math.round(widthPct)) + '%';
                }

                if (posLabel && total > 0) {
                    var step = getStepWidth();
                    var currentIdx = Math.min(total, Math.max(1, Math.round(sl / step) + 1));
                    posLabel.textContent = String(currentIdx).padStart(2, '0') + ' / ' + String(total).padStart(2, '0');
                }
            }

            if (track) {
                if (btnPrev) {
                    btnPrev.addEventListener('click', function () {
                        track.scrollBy({ left: -getStepWidth(), behavior: 'smooth' });
                    });
                }
                if (btnNext) {
                    btnNext.addEventListener('click', function () {
                        track.scrollBy({ left: getStepWidth(), behavior: 'smooth' });
                    });
                }

                track.addEventListener('scroll', updateCarouselUI, { passive: true });
                window.addEventListener('resize', updateCarouselUI);

                var isDown = false, startX = 0, scrollStart = 0;
                track.addEventListener('mousedown', function (e) {
                    if (e.target.closest('a, button')) return;
                    isDown = true;
                    track.classList.add('is-dragging');
                    startX = e.pageX - track.offsetLeft;
                    scrollStart = track.scrollLeft;
                });
                window.addEventListener('mouseup', function () {
                    if (!isDown) return;
                    isDown = false;
                    track.classList.remove('is-dragging');
                });
                track.addEventListener('mousemove', function (e) {
                    if (!isDown) return;
                    e.preventDefault();
                    var x = e.pageX - track.offsetLeft;
                    track.scrollLeft = scrollStart - (x - startX) * 1.25;
                });

                updateCarouselUI();

                track.querySelectorAll('[data-ev-drawer-toggle]').forEach(function (btn) {
                    btn.addEventListener('click', function () {
                        var card = btn.closest('[data-ev-expandable]');
                        if (!card) return;
                        var isOpen = card.classList.toggle('is-open');
                        btn.setAttribute('aria-expanded', isOpen ? 'true' : 'false');
                    });
                });
            }

            var bar = document.querySelector('[data-ev-filters]');
            if (bar && grid) {
                var buttons = Array.from(bar.querySelectorAll('[data-ev-filter]'));
                var items = Array.from(grid.querySelectorAll('[data-ev-item]'));

                buttons.forEach(function (btn) {
                    btn.addEventListener('click', function () {
                        var f = btn.getAttribute('data-ev-filter');
                        buttons.forEach(function (b) {
                            var active = (b === btn);
                            b.setAttribute('aria-pressed', active ? 'true' : 'false');
                            b.classList.toggle('bg-deep-slate', active);
                            b.classList.toggle('border-deep-slate', active);
                            b.classList.toggle('text-white', active);
                            b.classList.toggle('bg-white', !active);
                            b.classList.toggle('border-outline-variant', !active);
                            b.classList.toggle('text-on-surface-variant', !active);
                        });

                        items.forEach(function (el) {
                            var kind = el.getAttribute('data-ev-item');
                            el.hidden = (f !== 'all' && kind !== f);
                        });

                        if (track) {
                            track.scrollTo({ left: 0, behavior: 'smooth' });
                            setTimeout(updateCarouselUI, 80);
                        }
                    });
                });
            }
        })();
    </script>
    @endif
</section>
@endif
