{{-- Carousel horizontal peek untuk Dewan Juri (> 3 juri), mendukung drag mouse & geser sentuh --}}
<div x-data="{
        activePage: 0,
        pages: 1,
        total: {{ $dewan->count() }},
        isDragging: false,
        startX: 0,
        scrollStart: 0,
        init() {
            this.$nextTick(() => this.recalcPages());
        },
        recalcPages() {
            const track = this.$refs.track;
            if (!track) return;
            const maxScroll = Math.max(0, track.scrollWidth - track.clientWidth);
            if (maxScroll <= 10) {
                this.pages = 1;
                this.activePage = 0;
                return;
            }
            const rawPages = Math.max(2, Math.ceil(track.scrollWidth / Math.max(1, track.clientWidth)));
            this.pages = Math.min(5, rawPages);
            this.syncActive();
        },
        goToPage(idx) {
            const track = this.$refs.track;
            if (!track) return;
            const maxScroll = Math.max(0, track.scrollWidth - track.clientWidth);
            const target = this.pages <= 1 ? 0 : Math.round((idx / (this.pages - 1)) * maxScroll);
            this.activePage = idx;
            track.scrollTo({ left: target, behavior: 'smooth' });
        },
        prev() { this.goToPage(Math.max(0, this.activePage - 1)); },
        next() { this.goToPage(Math.min(this.pages - 1, this.activePage + 1)); },
        syncActive() {
            const track = this.$refs.track;
            if (!track || this.pages <= 1) { this.activePage = 0; return; }
            const maxScroll = Math.max(1, track.scrollWidth - track.clientWidth);
            const ratio = Math.min(1, Math.max(0, track.scrollLeft / maxScroll));
            this.activePage = Math.round(ratio * (this.pages - 1));
        },
        onMouseDown(e) {
            if (e.button !== 0) return;
            this.isDragging = true;
            this.startX = e.pageX;
            this.scrollStart = this.$refs.track.scrollLeft;
        },
        onMouseMove(e) {
            if (!this.isDragging) return;
            e.preventDefault();
            const dx = e.pageX - this.startX;
            this.$refs.track.scrollLeft = this.scrollStart - dx;
        },
        onMouseUp() {
            if (!this.isDragging) return;
            this.isDragging = false;
            this.syncActive();
        }
     }"
     @resize.window.debounce.100ms="recalcPages()"
     class="relative">

    {{-- Prev / Next buttons (Desktop) --}}
    <button type="button"
            @click="prev()"
            x-show="pages > 1 && activePage > 0"
            x-cloak
            aria-label="Juri sebelumnya"
            class="hidden sm:flex absolute left-1 top-1/2 -translate-y-1/2 z-10 h-9 w-9 items-center justify-center rounded-full bg-white/95 border border-outline-variant/60 text-deep-slate shadow-md hover:border-primary hover:text-primary transition cursor-pointer">
        <i class="ti ti-chevron-left text-lg"></i>
    </button>

    <button type="button"
            @click="next()"
            x-show="pages > 1 && activePage < pages - 1"
            x-cloak
            aria-label="Juri berikutnya"
            class="hidden sm:flex absolute right-1 top-1/2 -translate-y-1/2 z-10 h-9 w-9 items-center justify-center rounded-full bg-white/95 border border-outline-variant/60 text-deep-slate shadow-md hover:border-primary hover:text-primary transition cursor-pointer">
        <i class="ti ti-chevron-right text-lg"></i>
    </button>

    {{-- Horizontal Track (drag mouse + touch swipe) --}}
    <div x-ref="track"
         @scroll.debounce.50ms="syncActive()"
         @mousedown="onMouseDown($event)"
         @mousemove="onMouseMove($event)"
         @mouseup="onMouseUp()"
         @mouseleave="onMouseUp()"
         :class="isDragging ? 'cursor-grabbing snap-none' : 'cursor-grab snap-x snap-mandatory scroll-smooth'"
         class="flex gap-4 overflow-x-auto no-scrollbar select-none touch-pan-x px-4 sm:px-8 py-1">
        @foreach($dewan as $row)
            <div data-juri-card
                 class="shrink-0 snap-center w-[220px] sm:w-[236px] flex flex-col overflow-hidden rounded-2xl border border-outline-variant/50 bg-surface-container-lowest p-3 shadow-xs transition hover:border-primary/40">
                <div class="relative flex aspect-[4/3] w-full items-center justify-center overflow-hidden rounded-xl border border-outline-variant/30 bg-surface-container-low [container-type:inline-size]">
                    @if($row['judge']->photo)
                        <img src="{{ asset('storage/' . $row['judge']->photo) }}"
                             alt="{{ $row['judge']->name }}"
                             draggable="false"
                             loading="lazy"
                             class="h-full w-full object-cover pointer-events-none">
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

    {{-- Dot Indicators (maksimal 5 titik sesuai lebar halaman geser) --}}
    <div x-show="pages > 1" x-cloak class="flex items-center justify-center gap-1.5 mt-4">
        <template x-for="(_, idx) in Array.from({ length: pages })" :key="idx">
            <button type="button"
                    @click="goToPage(idx)"
                    :aria-label="'Halaman juri ' + (idx + 1)"
                    class="h-1.5 rounded-full border-0 transition-all duration-200 cursor-pointer"
                    :class="activePage === idx ? 'w-5 bg-primary' : 'w-1.5 bg-outline-variant/60'"></button>
        </template>
    </div>
</div>
