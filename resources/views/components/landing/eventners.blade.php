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
            <div class="surface-card surface-card-hover group grid overflow-hidden p-0 sm:col-span-2 lg:col-span-4 md:grid-cols-12" data-ev-item="upcoming">
                <a href="{{ event_url($featured, 'detail') }}" class="relative block min-h-[220px] overflow-hidden md:col-span-5">
                    @if($featured->poster)
                        <img src="{{ Storage::url($featured->poster) }}" alt="{{ $featured->nama_event }}" class="h-full w-full object-cover">
                    @else
                        <div class="flex h-full min-h-[220px] w-full items-center justify-center bg-surface-container-high">
                            <span class="font-display text-5xl font-extrabold text-primary/50">
                                {{ strtoupper(substr($featured->nama_event ?? '?', 0, 1)) }}
                            </span>
                        </div>
                    @endif
                </a>

                <div class="flex flex-col justify-center p-6 md:col-span-7 md:p-8">
                    @if($featured->tingkat_perlombaan)
                        <span class="mb-3 inline-block self-start rounded-full bg-deep-slate px-3 py-1 text-xs font-semibold text-white">
                            {{ $featured->tingkat_perlombaan }}
                        </span>
                    @endif

                    <h3 class="font-display text-2xl font-extrabold leading-tight text-deep-slate transition-colors group-hover:text-primary md:text-3xl">
                        {{ $featured->nama_event }}
                    </h3>
                    <p class="mt-1.5 flex items-center gap-1 text-sm text-on-surface-variant">
                        <span>{{ $featured->diselenggarakan_oleh }}</span>
                        @if($featured->is_verified)
                            <x-verified-badge size="xs" />
                        @endif
                    </p>

                    <div class="mt-4 flex flex-wrap items-center gap-x-5 gap-y-2 text-sm text-on-surface-variant">
                        @if($featured->tanggal)
                        <span class="inline-flex items-center gap-1.5">
                            <i class="ti ti-calendar-event text-primary"></i>
                            {{ \Carbon\Carbon::parse($featured->tanggal)->translatedFormat('d M Y') }}@if($featured->tanggal_akhir)<span class="text-on-surface-variant/60">&ndash;{{ \Carbon\Carbon::parse($featured->tanggal_akhir)->translatedFormat('d M Y') }}</span>@endif
                        </span>
                        @endif
                        @if($featured->lokasi)
                        <span class="inline-flex items-center gap-1.5">
                            <i class="ti ti-map-pin text-primary"></i>
                            {{ \Illuminate\Support\Str::limit($featured->lokasi, 36) }}
                        </span>
                        @endif
                        <span class="inline-flex items-center gap-1.5">
                            <i class="ti ti-users text-primary"></i>
                            {{ $featured->registrations_count ?? $featured->registrations->count() }} peserta
                        </span>
                    </div>

                    <div class="mt-6">
                        <a href="{{ event_url($featured, 'detail') }}" class="btn-secondary">
                            Lihat Event
                        </a>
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
