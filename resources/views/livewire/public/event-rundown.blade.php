<div class="min-h-screen bg-surface pb-14">

    @php
        $rundowns = $eventner->eventRundowns->sortBy('sort_order')->values();
        $first = $rundowns->first();
        $last = $rundowns->filter(fn ($r) => $r->end_time)->last();
        $totalDuration = $rundowns->sum('duration_minutes');
        $rundownLocations = $rundowns->pluck('location')->filter()->unique()->values();
    @endphp

    {{-- ========== HERO ========== --}}
    <div class="relative overflow-hidden arena-subhero text-white py-10 md:py-14">
        <div class="container-landing relative z-10 max-w-5xl mx-auto">
            <div class="flex flex-col md:flex-row md:items-end justify-between gap-5 arena-enter">
                <div>
                    <div class="flex flex-wrap items-center gap-2 mb-3">
                        <span class="inline-flex items-center gap-1.5 rounded-full bg-white/15 px-3 py-1 text-[11px] font-bold uppercase tracking-wider text-white border border-white/15">
                            <i class="ti ti-list-details"></i> Susunan Acara
                        </span>
                        @if($eventner->tanggal)
                            <span class="inline-flex items-center gap-1.5 rounded-full bg-white/10 px-3 py-1 text-[11px] font-semibold text-white/90 border border-white/10">
                                <i class="ti ti-calendar"></i> {{ \Carbon\Carbon::parse($eventner->tanggal)->translatedFormat('d F Y') }}
                            </span>
                        @endif
                    </div>
                    <h1 class="font-display text-2xl sm:text-3xl md:text-4xl font-extrabold tracking-tight text-white leading-tight m-0">
                        Rundown Acara
                    </h1>
                    <p class="mt-2 text-xs sm:text-sm font-medium text-white/80 max-w-2xl m-0">
                        Jadwal pelaksanaan resmi <strong class="text-white">{{ $eventner->nama_event }}</strong>@if($eventner->venue) di {{ $eventner->venue }}@endif.
                    </p>
                </div>

                <div class="shrink-0">
                    <a href="{{ event_url($eventner, 'detail') }}"
                       class="btn-ghost !border-white/25 !text-white hover:!bg-white/10 text-xs py-2.5 px-4 inline-flex items-center gap-1.5 text-decoration-none rounded-xl">
                        <i class="ti ti-arrow-left"></i> Kembali Ke Detail Event
                    </a>
                </div>
            </div>
        </div>
    </div>

    {{-- ========== QUICK STATS ========== --}}
    <div class="container-landing max-w-5xl mx-auto -mt-7 relative z-20">
        <div class="grid grid-cols-2 sm:grid-cols-4 gap-3 sm:gap-4">
            <div class="surface-card p-4 sm:p-5">
                <div class="text-[10px] font-bold text-on-surface-variant uppercase tracking-wider mb-1">Total Agenda</div>
                <div class="text-2xl sm:text-3xl font-extrabold text-primary font-display leading-none">{{ $rundowns->count() }}</div>
            </div>
            <div class="surface-card p-4 sm:p-5">
                <div class="text-[10px] font-bold text-on-surface-variant uppercase tracking-wider mb-1">Jam Pelaksanaan</div>
                <div class="text-xl sm:text-2xl font-extrabold text-emerald-600 font-display leading-none tabular-nums">
                    {{ $first?->start_time?->format('H:i') ?? '—' }}@if($last?->end_time)<span class="text-on-surface-variant/50 text-base">–</span>{{ $last->end_time->format('H:i') }}@endif
                </div>
            </div>
            <div class="surface-card p-4 sm:p-5">
                <div class="text-[10px] font-bold text-on-surface-variant uppercase tracking-wider mb-1">Total Durasi</div>
                <div class="text-2xl sm:text-3xl font-extrabold text-amber-500 font-display leading-none">
                    {{ $totalDuration > 0 ? floor($totalDuration / 60) . 'j ' . ($totalDuration % 60) . 'm' : '—' }}
                </div>
            </div>
            <div class="surface-card p-4 sm:p-5">
                <div class="text-[10px] font-bold text-on-surface-variant uppercase tracking-wider mb-1">Lokasi / Lapangan</div>
                <div class="text-2xl sm:text-3xl font-extrabold text-deep-slate font-display leading-none">
                    {{ $rundownLocations->count() > 0 ? $rundownLocations->count() : 1 }}
                </div>
            </div>
        </div>
    </div>

    {{-- ========== JADWAL PERTANDINGAN (BILA ADA) ========== --}}
    @if($scheduleDays->isNotEmpty())
        <div class="container-landing max-w-5xl mx-auto pt-7">
            <div class="surface-card overflow-hidden">
                <div class="flex items-center justify-between bg-surface-container px-6 py-4 border-b border-outline-variant/40">
                    <h3 class="font-display text-base font-bold text-deep-slate inline-flex items-center gap-2 m-0">
                        <i class="ti ti-calendar-time text-primary text-lg"></i>
                        Jadwal Pertandingan
                    </h3>
                </div>
                @foreach($scheduleDays as $day)
                    <div class="border-b border-outline-variant/30 last:border-b-0">
                        <div class="px-6 py-2.5 bg-surface-container-low flex items-center gap-2">
                            <i class="ti ti-calendar text-primary"></i>
                            <span class="text-xs font-extrabold uppercase tracking-wider text-deep-slate">
                                {{ $day['tanggal']?->translatedFormat('l, d F Y') ?? 'Hari Pelaksanaan' }}
                            </span>
                        </div>
                        @foreach($day['venues'] as $venueGroup)
                            <div class="px-6 py-4">
                                @if($venueGroup['venue'])
                                    <div class="flex items-center gap-1.5 mb-2.5 text-xs font-bold text-on-surface-variant">
                                        <i class="ti ti-map-pin text-primary"></i> {{ $venueGroup['venue'] }}
                                    </div>
                                @endif
                                <div class="grid gap-2.5 md:grid-cols-2">
                                    @foreach($venueGroup['items'] as $s)
                                        <div class="flex items-start gap-3 rounded-xl border border-outline-variant/40 px-3.5 py-2.5 bg-surface-container-lowest">
                                            <span class="shrink-0 rounded-lg bg-primary/10 text-primary px-2.5 py-1 font-mono text-[11px] font-extrabold">
                                                {{ $s->start_time?->format('H:i') }}@if($s->end_time)<span class="text-primary/50">–</span>{{ $s->end_time->format('H:i') }}@endif
                                            </span>
                                            <div class="min-w-0">
                                                <div class="text-xs font-bold text-deep-slate leading-tight">{{ $s->title ?? $s->category?->name }}</div>
                                                <div class="text-[11px] text-on-surface-variant mt-0.5">
                                                    {{ $s->category?->parent?->name ? $s->category->parent->name . ' — ' . $s->category->name : $s->category?->name }}
                                                    @if($s->group) · {{ $s->group->name }} @endif
                                                    @if($s->round) · {{ $s->round->name }} @endif
                                                </div>
                                            </div>
                                        </div>
                                    @endforeach
                                </div>
                            </div>
                        @endforeach
                    </div>
                @endforeach
            </div>
        </div>
    @endif

    {{-- ========== TIMELINE SUSUNAN ACARA ========== --}}
    <div class="container-landing max-w-5xl mx-auto pt-7 arena-enter-d1">
        @if($rundowns->isNotEmpty())
            <div class="surface-card overflow-hidden" x-data="{ loc: 'all', q: '' }">
                {{-- Header + Search --}}
                <div class="px-5 sm:px-6 py-4 bg-surface-container-lowest border-b border-outline-variant/40 flex flex-col sm:flex-row sm:items-center justify-between gap-3">
                    <div class="flex items-center gap-2.5">
                        <span class="flex h-9 w-9 items-center justify-center rounded-xl bg-primary/10 text-primary shrink-0">
                            <i class="ti ti-clock-hour-4 text-lg"></i>
                        </span>
                        <div>
                            <h2 class="font-display text-base font-extrabold text-deep-slate m-0 leading-tight">Susunan Acara Lengkap</h2>
                            <p class="text-[11px] text-on-surface-variant m-0">Urutan tampil &amp; jadwal per sesi</p>
                        </div>
                    </div>

                    <div class="relative w-full sm:w-64">
                        <i class="ti ti-search absolute left-3 top-1/2 -translate-y-1/2 text-on-surface-variant text-sm"></i>
                        <input type="text"
                               x-model="q"
                               placeholder="Cari sekolah / kegiatan..."
                               class="field-input w-full !pl-9 !py-2 text-xs">
                    </div>
                </div>

                {{-- Filter Tabs Lokasi --}}
                @if($rundownLocations->isNotEmpty())
                    <div class="px-5 sm:px-6 py-3 bg-surface-container-low border-b border-outline-variant/30 flex flex-wrap items-center gap-2">
                        <span class="text-[11px] font-bold uppercase tracking-wider text-on-surface-variant inline-flex items-center gap-1 mr-1">
                            <i class="ti ti-map-pin text-primary"></i> Lapangan:
                        </span>
                        <button type="button" x-on:click="loc = 'all'"
                                :class="loc === 'all' ? 'bg-primary text-white border-primary shadow-sm' : 'bg-surface-container-lowest text-deep-slate border-outline-variant/60 hover:border-primary/40'"
                                class="rounded-full border px-3.5 py-1 text-xs font-bold transition cursor-pointer">
                            Semua ({{ $rundowns->count() }})
                        </button>
                        @foreach($rundownLocations as $rLoc)
                            <button type="button" x-on:click="loc = '{{ addslashes($rLoc) }}'"
                                    :class="loc === '{{ addslashes($rLoc) }}' ? 'bg-primary text-white border-primary shadow-sm' : 'bg-surface-container-lowest text-deep-slate border-outline-variant/60 hover:border-primary/40'"
                                    class="rounded-full border px-3.5 py-1 text-xs font-bold transition cursor-pointer">
                                {{ $rLoc }} ({{ $rundowns->where('location', $rLoc)->count() }})
                            </button>
                        @endforeach
                    </div>
                @endif

                {{-- Timeline Items --}}
                <div class="p-4 sm:p-6 flex flex-col gap-3">
                    @foreach($rundowns as $i => $item)
                        @php
                            $isBreak = !$item->source_category_id && (
                                stripos($item->title, 'istirahat') !== false
                                || stripos($item->title, 'ishoma') !== false
                                || stripos($item->title, 'jeda') !== false
                            );
                            $searchHaystack = mb_strtolower($item->title . ' ' . ($item->location ?? '') . ' ' . ($item->description ?? '') . ' ' . ($item->sourceCategory?->name ?? ''));
                        @endphp
                        <div x-show="(loc === 'all' || loc === '{{ addslashes($item->location ?? '') }}') && (q.trim() === '' || '{{ addslashes($searchHaystack) }}'.includes(q.trim().toLowerCase()))"
                             class="flex flex-col sm:flex-row sm:items-stretch gap-3 sm:gap-4">

                            {{-- Time Badge --}}
                            <div class="sm:w-32 shrink-0 flex sm:flex-col items-center sm:items-end justify-between sm:justify-center gap-2 sm:text-right">
                                <span class="inline-flex items-center gap-1 rounded-lg px-2.5 py-1 font-mono text-xs font-extrabold tabular-nums {{ $isBreak ? 'bg-amber-100 text-amber-800 border border-amber-200' : 'bg-primary/10 text-primary border border-primary/15' }}">
                                    {{ $item->start_time?->format('H:i') }}@if($item->end_time)<span class="opacity-60">–</span>{{ $item->end_time->format('H:i') }}@endif
                                </span>
                                @if($item->duration_minutes)
                                    <span class="text-[11px] font-semibold text-on-surface-variant">{{ $item->duration_minutes }} menit</span>
                                @endif
                            </div>

                            {{-- Card Content --}}
                            <div class="flex-1 min-w-0 rounded-xl border p-3.5 sm:p-4 transition {{ $isBreak ? 'bg-amber-50/70 border-amber-200' : 'bg-surface-container-lowest border-outline-variant/50 hover:border-primary/40' }}">
                                <div class="flex items-start justify-between gap-3">
                                    <div class="min-w-0 flex-1">
                                        <div class="flex flex-wrap items-center gap-1.5 mb-1">
                                            <span class="inline-flex items-center justify-center rounded-md px-1.5 py-0.5 font-mono text-[10px] font-extrabold {{ $isBreak ? 'bg-amber-200/80 text-amber-900' : 'bg-surface-container text-on-surface-variant' }}">
                                                #{{ str_pad($i + 1, 2, '0', STR_PAD_LEFT) }}
                                            </span>
                                            @if($isBreak)
                                                <span class="inline-flex items-center gap-1 rounded-md bg-amber-500 text-white px-2 py-0.5 text-[10px] font-bold uppercase tracking-wider">
                                                    <i class="ti ti-coffee"></i> Istirahat
                                                </span>
                                            @endif
                                            @if($item->location)
                                                <span class="inline-flex items-center gap-1 rounded-md bg-primary/10 text-primary px-2 py-0.5 text-[10px] font-bold border border-primary/15">
                                                    <i class="ti ti-map-pin"></i> {{ $item->location }}
                                                </span>
                                            @endif
                                            @if($item->sourceCategory)
                                                <span class="inline-flex items-center gap-1 rounded-md bg-surface-container text-on-surface-variant px-2 py-0.5 text-[10px] font-semibold border border-outline-variant/40">
                                                    {{ $item->sourceCategory->parent?->name ? $item->sourceCategory->parent->name . ' — ' . $item->sourceCategory->name : $item->sourceCategory->name }}
                                                </span>
                                            @endif
                                        </div>

                                        <h3 class="text-sm sm:text-[15px] font-bold text-deep-slate leading-snug m-0">
                                            {{ $item->title }}
                                        </h3>

                                        @if($item->description)
                                            <p class="text-xs text-on-surface-variant leading-relaxed mt-1 mb-0">{{ $item->description }}</p>
                                        @endif
                                    </div>
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
        @else
            <div class="surface-card p-12 text-center">
                <i class="ti ti-list-details text-5xl text-on-surface-variant/30 block mb-3"></i>
                <h4 class="font-display text-base font-bold text-deep-slate mb-1">Rundown Belum Tersedia</h4>
                <p class="text-xs text-on-surface-variant m-0">Susunan acara akan segera diperbarui oleh panitia.</p>
            </div>
        @endif
    </div>
</div>
