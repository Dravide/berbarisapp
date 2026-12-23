@php
    $eventners = $eventners ?? collect();

    $isPast = function ($ev) {
        $tglSelesai = $ev->tanggal_akhir ?: $ev->tanggal;
        return $tglSelesai && \Carbon\Carbon::parse($tglSelesai)->endOfDay()->isPast();
    };

    $upcomingEvents = $eventners->reject($isPast)->values();
    $pastEvents = $eventners->filter($isPast)->values();
    $featured = $upcomingEvents->first();
    $restEvents = $featured
        ? $eventners->reject(fn ($e) => $e->id === $featured->id)->values()
        : $eventners;
    $showFilter = $upcomingEvents->isNotEmpty() && $pastEvents->isNotEmpty();
@endphp

@if($eventners->count() > 0)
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

        <div class="mt-10 grid grid-cols-1 gap-6 sm:grid-cols-2 lg:grid-cols-4" id="landing-event-grid">
            {{-- Kartu unggulan lebar penuh untuk event mendatang pertama --}}
            @if($featured)
            @php
                $allCats = $featured->competitionCategories ?? collect();
                $leafCats = $allCats->whereNotNull('parent_id')->values();
                $featuredCats = $leafCats->isNotEmpty() ? $leafCats : $allCats->values();
                $regOpen = ($featured->registration_status ?? 'open') !== 'closed'
                    && (! $featured->tanggal_pendaftaran || ! \Carbon\Carbon::parse($featured->tanggal_pendaftaran)->endOfDay()->isPast());
                $descPlain = $featured->deskripsi ? trim(preg_replace('/\s+/', ' ', strip_tags($featured->deskripsi))) : '';
            @endphp
            <div class="surface-card surface-card-hover group grid overflow-hidden p-0 sm:col-span-2 lg:col-span-4 md:grid-cols-12" data-ev-item="upcoming">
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
                        {{-- Badge tingkat + status --}}
                        <div class="flex flex-wrap items-center gap-2">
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
                                <div class="flex items-center justify-between gap-2 rounded-xl border border-outline-variant/60 bg-white px-3.5 py-2.5 text-xs">
                                    <div class="min-w-0">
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
                        @if($featured->ticket_active)
                            <a href="{{ event_url($featured, 'ticket') }}" class="btn-ghost">
                                <i class="ti ti-ticket"></i> Beli Tiket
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

            @foreach($restEvents as $eventner)
                @php $evPast = $isPast($eventner); @endphp
                <div data-ev-item="{{ $evPast ? 'past' : 'upcoming' }}" class="flex">
                    <div class="w-full">
                        @include('components.landing.eventner-card', ['eventner' => $eventner])
                    </div>
                </div>
            @endforeach
        </div>

        <div class="mt-8 flex justify-center">
            <a href="{{ route('public.eventners') }}" class="inline-flex min-h-[44px] items-center justify-center gap-2 rounded-2xl border border-dashed border-outline-variant px-6 py-3 text-sm font-semibold text-primary transition hover:border-primary hover:bg-primary/5">
                Lihat Semua Penyelenggara
                <i class="ti ti-arrow-right"></i>
            </a>
        </div>
    </div>

    @if($showFilter)
    <script>
        (function () {
            var bar = document.querySelector('[data-ev-filters]');
            var grid = document.getElementById('landing-event-grid');
            if (!bar || !grid) return;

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
                });
            });
        })();
    </script>
    @endif
</section>
@endif
