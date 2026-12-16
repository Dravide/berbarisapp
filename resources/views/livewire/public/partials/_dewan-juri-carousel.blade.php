{{-- Carousel horizontal peek untuk Dewan Juri (> 3 juri) --}}
<div x-data="{
        active: 0,
        total: {{ $dewan->count() }},
        scrollTo(idx) {
            const track = this.$refs.track;
            const cards = track ? track.querySelectorAll('[data-juri-card]') : [];
            if (!cards[idx]) return;
            this.active = idx;
            cards[idx].scrollIntoView({ behavior: 'smooth', inline: 'center', block: 'nearest' });
        },
        prev() { this.scrollTo(Math.max(0, this.active - 1)); },
        next() { this.scrollTo(Math.min(this.total - 1, this.active + 1)); },
        syncActive() {
            const track = this.$refs.track;
            if (!track) return;
            const center = track.scrollLeft + track.clientWidth / 2;
            const cards = track.querySelectorAll('[data-juri-card]');
            let best = 0, bestDist = Infinity;
            cards.forEach((c, i) => {
                const cCenter = c.offsetLeft + c.offsetWidth / 2;
                const dist = Math.abs(cCenter - center);
                if (dist < bestDist) { bestDist = dist; best = i; }
            });
            this.active = best;
        }
     }"
     class="relative">

    {{-- Prev / Next buttons (Desktop) --}}
    <button type="button"
            @click="prev()"
            x-show="active > 0"
            x-cloak
            aria-label="Juri sebelumnya"
            class="hidden sm:flex absolute left-1 top-1/2 -translate-y-1/2 z-10 h-9 w-9 items-center justify-center rounded-full bg-white/95 border border-outline-variant/60 text-deep-slate shadow-md hover:border-primary hover:text-primary transition cursor-pointer">
        <i class="ti ti-chevron-left text-lg"></i>
    </button>

    <button type="button"
            @click="next()"
            x-show="active < total - 1"
            x-cloak
            aria-label="Juri berikutnya"
            class="hidden sm:flex absolute right-1 top-1/2 -translate-y-1/2 z-10 h-9 w-9 items-center justify-center rounded-full bg-white/95 border border-outline-variant/60 text-deep-slate shadow-md hover:border-primary hover:text-primary transition cursor-pointer">
        <i class="ti ti-chevron-right text-lg"></i>
    </button>

    {{-- Horizontal Snap Track --}}
    <div x-ref="track"
         @scroll.debounce.50ms="syncActive()"
         class="flex gap-4 overflow-x-auto snap-x snap-mandatory no-scrollbar scroll-smooth px-4 sm:px-8 py-1">
        @foreach($dewan as $row)
            <div data-juri-card
                 class="shrink-0 snap-center w-[220px] sm:w-[236px] flex flex-col overflow-hidden rounded-2xl border border-outline-variant/50 bg-surface-container-lowest p-3 shadow-xs transition hover:border-primary/40">
                <div class="relative flex aspect-[4/3] w-full items-center justify-center overflow-hidden rounded-xl border border-outline-variant/30 bg-surface-container-low [container-type:inline-size]">
                    @if($row['judge']->photo)
                        <img src="{{ asset('storage/' . $row['judge']->photo) }}"
                             alt="{{ $row['judge']->name }}"
                             loading="lazy"
                             class="h-full w-full object-cover">
                    @elseif($row['inisial'])
                        <span class="font-display text-[30cqw] font-bold leading-none {{ $row['aksen'] }}"
                              aria-hidden="true">{{ $row['inisial'] }}</span>
                    @else
                        <i class="ti ti-user text-3xl text-on-surface-variant"></i>
                    @endif
                </div>

                <div class="flex flex-1 flex-col gap-1.5 pt-3 px-1">
                    <div>
                        <span class="inline-flex items-center rounded-full bg-primary/10 px-2.5 py-0.5 text-[10px] font-bold text-primary">
                            {{ $row['induk'] ?: 'Dewan Juri' }}
                        </span>
                    </div>
                    <h4 class="font-display text-sm font-extrabold leading-snug text-deep-slate m-0 [overflow-wrap:anywhere]">
                        {{ $row['judge']->name }}
                    </h4>
                    <p class="line-clamp-2 text-xs leading-relaxed m-0 [overflow-wrap:anywhere] {{ $row['tugas'] ? 'text-on-surface-variant' : 'italic text-on-surface-variant/70' }}"
                       title="{{ $row['tugas'] ?: 'Penilai' }}">
                        {{ $row['tugas'] ?: 'Penilai' }}
                    </p>
                </div>
            </div>
        @endforeach
    </div>

    {{-- Dot Indicators --}}
    <div class="flex items-center justify-center gap-1.5 mt-4">
        @foreach($dewan as $idx => $row)
            <button type="button"
                    @click="scrollTo({{ $idx }})"
                    aria-label="Pilih juri {{ $idx + 1 }}"
                    class="h-1.5 rounded-full border-0 transition-all duration-200 cursor-pointer"
                    :class="active === {{ $idx }} ? 'w-5 bg-primary' : 'w-1.5 bg-outline-variant/60'"></button>
        @endforeach
    </div>
</div>
