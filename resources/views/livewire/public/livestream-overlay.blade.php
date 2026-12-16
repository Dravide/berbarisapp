<div class="overlay-container flex flex-col overflow-hidden overlay-root"
     style="background: var(--ov-bg); color: var(--ov-ink);"
     x-data="clock"
     x-init="init()">
<script>
    document.addEventListener('alpine:init', () => {
        Alpine.data('cFade', (items) => ({
            items, idx: 0,
            init() { if(this.items.length>1) setInterval(()=>{ this.idx=(this.idx+1)%this.items.length }, 5000); }
        }));
        Alpine.data('clock', () => ({
            time: '', date: '',
            init() {
                this.tick();
                setInterval(() => this.tick(), 1000);
            },
            tick() {
                const d = new Date();
                this.time = [d.getHours(), d.getMinutes(), d.getSeconds()]
                    .map(n => String(n).padStart(2,'0')).join(':');
                const days = ['Minggu','Senin','Selasa','Rabu','Kamis','Jumat','Sabtu'];
                this.date = days[d.getDay()] + ', ' + d.toLocaleDateString('id-ID', {day:'numeric',month:'long',year:'numeric'});
            }
        }));
    });
</script>

<script src="https://cdnjs.cloudflare.com/ajax/libs/animejs/3.2.2/anime.min.js"></script>
<script>
    document.addEventListener('DOMContentLoaded', () => {
        if (typeof anime !== 'function') return;

        document.querySelectorAll('[data-ov-stagger]').forEach((grup) => {
            anime({
                targets: grup.children,
                translateY: [12, 0],
                opacity: [0, 1],
                delay: anime.stagger(55),
                duration: 500,
                easing: 'easeOutQuart',
            });
        });

        anime({
            targets: '.ov-comment-float',
            translateY: [0, -3],
            direction: 'alternate',
            delay: anime.stagger(150),
            duration: 2400,
            loop: true,
            easing: 'easeInOutSine',
        });

        anime({
            targets: '#ov-chroma-logo',
            opacity: [0.05, 0.09],
            direction: 'alternate',
            duration: 3400,
            loop: true,
            easing: 'easeInOutSine',
        });

        document.querySelectorAll('[data-ov-count]').forEach((el) => {
            const target = parseFloat(el.dataset.ovCount) || 0;
            const dec = parseInt(el.dataset.ovDecimals || '0', 10);
            const obj = { v: 0 };
            anime({
                targets: obj,
                v: target,
                duration: 1200,
                delay: 400,
                easing: 'easeOutQuart',
                update: () => {
                    el.textContent = obj.v.toLocaleString('id-ID', { minimumFractionDigits: dec, maximumFractionDigits: dec });
                },
            });
        });
    });
</script>

<style>
    @import url('https://fonts.googleapis.com/css2?family=Bricolage+Grotesque:wght@400;500;600;700;800&display=swap');

    .overlay-root {
        --ov-bg: #0f131a;
        --ov-panel: #171c26;
        --ov-panel-alt: #1d2330;
        --ov-ink: #f1f5f9;
        --ov-line: #272f3f;
        --ov-muted: #8b95a7;
        --ov-red: #dc2626;
        --ov-gold: #eab308;
        --ov-silver: #94a3b8;
        --ov-bronze: #d97706;
        font-family: 'Bricolage Grotesque', ui-sans-serif, system-ui, sans-serif !important;
    }

    .overlay-root *,
    .overlay-root .font-display,
    .overlay-root h1,
    .overlay-root h2,
    .overlay-root h3,
    .overlay-root h4 {
        font-family: 'Bricolage Grotesque', ui-sans-serif, system-ui, sans-serif !important;
    }

    @keyframes marquee { 0% { transform: translateX(0); } 100% { transform: translateX(-50%); } }
    @keyframes beat { 0%, 100% { opacity: 1; } 50% { opacity: .35; } }
    @keyframes rise { from { opacity: 0; transform: translateY(12px); } to { opacity: 1; transform: translateY(0); } }

    .ov-beat { animation: beat 1.6s ease-in-out infinite; }
    .ov-rise { animation: rise .5s cubic-bezier(.2,.8,.2,1) both; }
    .ov-stagger > * { animation: rise .45s cubic-bezier(.2,.8,.2,1) both; animation-delay: calc(var(--i, 0) * 70ms); }

    .ov-kicker {
        text-transform: uppercase;
        letter-spacing: .16em;
        font-weight: 700;
    }
    .ov-num { font-variant-numeric: tabular-nums; }

    .ov-panel {
        background: var(--ov-panel);
        border: 1px solid var(--ov-line);
        border-radius: 12px;
    }

    .leaderboard-scroll::-webkit-scrollbar { width: 4px; }
    .leaderboard-scroll::-webkit-scrollbar-track { background: transparent; }
    .leaderboard-scroll::-webkit-scrollbar-thumb { background: rgba(241,245,249,.18); border-radius: 8px; }
</style>

    {{-- ============================================================ --}}
    {{-- HEADER --}}
    {{-- ============================================================ --}}
    <header class="shrink-0 flex items-center gap-5 px-9 h-[76px] relative overflow-hidden"
            style="background: var(--ov-panel); border-bottom: 1px solid var(--ov-line);">
        @if($eventner->logo_event)
            <img src="{{ asset('storage/' . $eventner->logo_event) }}" class="h-12 w-12 rounded-xl object-cover shrink-0" style="border: 1px solid var(--ov-line);">
        @else
            <span class="flex h-12 w-12 items-center justify-center rounded-xl shrink-0" style="background: var(--ov-panel-alt); border: 1px solid var(--ov-line); color: var(--ov-ink);">
                <i class="ti ti-calendar-event text-xl"></i>
            </span>
        @endif

        <div class="flex-1 min-w-0">
            <div class="flex items-center gap-2 mb-0.5">
                <span class="ov-kicker text-[10px]" style="color: var(--color-primary);">Live Streaming</span>
                @if($eventner->diselenggarakan_oleh)
                    <span class="text-[11px] font-medium" style="color: var(--ov-muted);">• {{ \Illuminate\Support\Str::limit($eventner->diselenggarakan_oleh, 40) }}</span>
                @endif
            </div>
            <h1 class="text-xl font-extrabold tracking-tight truncate leading-tight" style="color: var(--ov-ink);">
                {{ $eventner->nama_event }}
            </h1>
            @if($eventner->venue || $eventner->tanggal)
                <p class="text-[11px] font-medium truncate flex items-center gap-3 mt-0.5" style="color: var(--ov-muted);">
                    @if($eventner->venue)
                        <span class="inline-flex items-center gap-1"><i class="ti ti-map-pin text-[11px]" style="color: var(--color-primary);"></i>{{ \Illuminate\Support\Str::limit($eventner->venue, 50) }}</span>
                    @endif
                    @if($eventner->tanggal)
                        <span class="inline-flex items-center gap-1"><i class="ti ti-calendar text-[11px]" style="color: var(--color-primary);"></i>{{ \Carbon\Carbon::parse($eventner->tanggal)->translatedFormat('d F Y') }}</span>
                    @endif
                </p>
            @endif
        </div>

        <div class="flex items-center gap-5 shrink-0">
            <div class="flex items-center gap-2 px-4 py-1.5 rounded-lg text-white" style="background: var(--ov-red);">
                <span class="h-2 w-2 rounded-full bg-white ov-beat"></span>
                <span class="ov-kicker text-[10px]">Live</span>
            </div>
            <div class="h-8 w-px" style="background: var(--ov-line);"></div>
            <div class="text-right">
                <div class="ov-num text-[24px] font-extrabold leading-none tracking-tight" style="color: var(--ov-ink);" x-text="time"></div>
                <div class="text-[10px] font-medium leading-tight mt-1" style="color: var(--ov-muted);" x-text="date"></div>
            </div>
        </div>
    </header>

    {{-- ============================================================ --}}
    {{-- GREENSCREEN MODE --}}
    {{-- ============================================================ --}}
    @if($mode === 'greenscreen')
        <main class="flex-1 bg-[#00FF00] relative overflow-hidden">
            <div class="absolute inset-0 opacity-[0.02]" style="background-image: linear-gradient(rgba(255,255,255,0.3) 1px, transparent 1px), linear-gradient(90deg, rgba(255,255,255,0.3) 1px, transparent 1px); background-size: 80px 80px;"></div>
            <div class="absolute top-6 left-6 w-12 h-12 border-t-2 border-l-2 border-white/60"></div>
            <div class="absolute top-6 right-6 w-12 h-12 border-t-2 border-r-2 border-white/60"></div>
            <div class="absolute bottom-6 left-6 w-12 h-12 border-b-2 border-l-2 border-white/60"></div>
            <div class="absolute bottom-6 right-6 w-12 h-12 border-b-2 border-r-2 border-white/60"></div>
            <div class="absolute inset-0 flex items-center justify-center">
                <div class="inline-flex items-center gap-3 px-7 py-3.5 rounded-xl" style="background: rgba(0,0,0,0.35); border: 1px solid rgba(255,255,255,0.2);">
                    <i class="ti ti-camera text-xl text-white/70"></i>
                    <span class="ov-kicker text-xs text-white/80">Chroma Key</span>
                </div>
            </div>
        </main>

    {{-- ============================================================ --}}
    {{-- COMMENTS MODE --}}
    {{-- ============================================================ --}}
    @elseif($mode === 'comments')
        <main class="flex-1 flex flex-col justify-end items-stretch overflow-hidden" wire:poll.10s="refreshVoteData"
              style="background: var(--ov-bg);">
            @php $comsC = array_slice($overlayComments ?? [], 0, 6); @endphp
            <div class="flex flex-col-reverse gap-3 px-20 pb-12 max-w-[1100px] w-full mx-auto" data-ov-stagger>
                @forelse($comsC as $c)
                    @php $initial = strtoupper(mb_substr(trim($c['voter_name'] ?? '?'), 0, 1)); @endphp
                    <div class="flex items-start gap-3.5 px-5 py-4 self-start ov-panel ov-rise ov-comment-float"
                         style="max-width: 760px;">
                        <span class="shrink-0 flex items-center justify-center w-10 h-10 rounded-lg ov-num text-sm font-extrabold text-white" style="background: var(--color-primary);">{{ $initial }}</span>
                        <div class="flex-1 min-w-0">
                            <div class="flex items-center gap-2">
                                <span class="text-sm font-bold truncate" style="color: var(--ov-ink);">{{ $c['voter_name'] }}</span>
                                <span class="shrink-0 ov-num text-[10px] font-bold px-2 py-0.5 rounded-md text-white" style="background: var(--ov-red);">+{{ number_format($c['votes_earned'] ?? 0, 0, ',', '.') }}</span>
                            </div>
                            <p class="mt-1 text-sm leading-relaxed" style="color: var(--ov-muted);">"{{ $c['comment'] }}"</p>
                        </div>
                    </div>
                @empty
                    <div class="self-start px-5 py-3 ov-panel">
                        <p class="text-sm italic" style="color: var(--ov-muted);">Belum ada komentar dukungan</p>
                    </div>
                @endforelse
            </div>
        </main>

    {{-- ============================================================ --}}
    {{-- CATEGORY MODE --}}
    {{-- ============================================================ --}}
    @elseif($mode === 'category')
        <main class="flex-1 flex flex-col px-14 py-7 overflow-hidden" wire:poll.10s="refreshVoteData"
              style="background: var(--ov-bg);">

            <div class="shrink-0 flex items-center gap-5 mb-6">
                <span class="flex items-center justify-center w-13 h-13 shrink-0 rounded-xl text-white" style="background: var(--color-primary);">
                    <i class="ti ti-award text-2xl"></i>
                </span>
                <div class="flex-1 min-w-0">
                    <span class="ov-kicker text-[10px] block mb-1" style="color: var(--color-primary);">Klasemen Vote Kategori</span>
                    <h1 class="text-2xl font-extrabold leading-tight truncate" style="color: var(--ov-ink);">
                        {{ $selectedCategory?->parent ? $selectedCategory->parent->name . ' / ' : '' }}{{ $selectedCategory?->name ?? 'Kategori' }}
                    </h1>
                </div>
                <div class="text-right shrink-0">
                    <span class="ov-num text-3xl font-extrabold leading-none" style="color: var(--ov-ink);" data-ov-count="{{ $totalVoteCount }}">{{ number_format($totalVoteCount, 0, ',', '.') }}</span>
                    <span class="ov-kicker text-[9px] block mt-1" style="color: var(--ov-muted);">Total Vote</span>
                </div>
            </div>

            <div class="flex-1 flex gap-6 overflow-hidden min-h-0" data-ov-stagger>
                <div class="flex-1 flex flex-col overflow-hidden ov-panel">
                    <div class="shrink-0 flex items-center gap-2.5 px-6 py-4" style="border-bottom: 1px solid var(--ov-line);">
                        <i class="ti ti-trophy text-sm" style="color: var(--ov-gold);"></i>
                        <span class="ov-kicker text-[10px]" style="color: var(--ov-ink);">Peringkat</span>
                        <span class="ov-kicker text-[9px] px-2.5 py-0.5 rounded-md ml-auto text-white" style="background: var(--color-primary);">TOP {{ min(count($topVoteData), 10) }}</span>
                    </div>
                    @php $topCat = array_slice($topVoteData, 0, 10); @endphp
                    <div class="flex-1 overflow-y-auto p-4 space-y-2.5 leaderboard-scroll">
                        @forelse($topCat as $i => $reg)
                            @php
                                $rank = $i + 1;
                                $votes = $reg['total_votes'] ?? 0;
                                $medalBg = $rank === 1 ? 'var(--ov-gold)' : ($rank === 2 ? 'var(--ov-silver)' : ($rank === 3 ? 'var(--ov-bronze)' : null));
                                $medalText = $rank <= 2 ? '#111827' : '#ffffff';
                            @endphp
                            <div class="flex items-center gap-4 px-4 py-3 rounded-xl"
                                 style="{{ $rank === 1 ? 'background: rgba(var(--color-primary-rgb), 0.14); border: 1px solid var(--color-primary);' : 'background: var(--ov-panel-alt); border: 1px solid var(--ov-line);' }}">
                                <span class="shrink-0 inline-flex items-center justify-center w-9 h-9 rounded-lg ov-num text-sm font-extrabold"
                                      style="{{ $medalBg ? 'background: ' . $medalBg . '; color: ' . $medalText . ';' : 'background: var(--ov-panel); color: var(--ov-muted); border: 1px solid var(--ov-line);' }}">
                                    @if($rank === 1)<i class="ti ti-crown-filled"></i>@else{{ $rank }}@endif
                                </span>
                                @if($reg['logo_sekolah'])
                                    <img src="{{ asset('storage/' . $reg['logo_sekolah']) }}" class="h-10 w-10 rounded-lg object-cover shrink-0" style="border: 1px solid var(--ov-line);">
                                @else
                                    <span class="flex h-10 w-10 items-center justify-center rounded-lg shrink-0" style="color: var(--ov-muted); background: var(--ov-panel); border: 1px solid var(--ov-line);"><i class="ti ti-school text-lg"></i></span>
                                @endif
                                <span class="flex-1 text-sm font-bold truncate" style="color: var(--ov-ink);">{{ $reg['display_name'] ?? $reg['nama_sekolah'] }}</span>
                                <span class="shrink-0 ov-num font-extrabold text-base" style="color: {{ $medalBg ?? 'var(--color-primary)' }};">{{ number_format($votes, 0, ',', '.') }}</span>
                            </div>
                        @empty
                            <div class="flex-1 flex items-center justify-center py-12">
                                <p class="text-sm" style="color: var(--ov-muted);">Belum ada vote di kategori ini</p>
                            </div>
                        @endforelse
                    </div>
                </div>

                <div class="w-[380px] shrink-0 flex flex-col overflow-hidden ov-panel">
                    <div class="shrink-0 flex items-center gap-2.5 px-6 py-4" style="border-bottom: 1px solid var(--ov-line);">
                        <i class="ti ti-message-circle text-sm" style="color: var(--color-primary);"></i>
                        <span class="ov-kicker text-[10px]" style="color: var(--ov-ink);">Dukungan</span>
                    </div>
                    @php $comsCat = array_slice($overlayComments ?? [], 0, 10); @endphp
                    <div class="flex-1 overflow-y-auto p-4 space-y-3 leaderboard-scroll">
                        @forelse($comsCat as $c)
                            @php $initial = strtoupper(mb_substr(trim($c['voter_name'] ?? '?'), 0, 1)); @endphp
                            <div class="flex items-start gap-2.5 p-3 rounded-xl" style="background: var(--ov-panel-alt); border: 1px solid var(--ov-line);">
                                <span class="shrink-0 flex items-center justify-center w-8 h-8 rounded-lg ov-num text-[11px] font-bold text-white" style="background: var(--color-primary);">{{ $initial }}</span>
                                <div class="flex-1 min-w-0">
                                    <div class="flex items-center justify-between gap-2">
                                        <span class="text-xs font-bold truncate" style="color: var(--ov-ink);">{{ $c['voter_name'] }}</span>
                                        <span class="shrink-0 ov-num text-[9px] font-bold px-1.5 py-0.5 rounded text-white" style="background: var(--ov-red);">+{{ number_format($c['votes_earned'] ?? 0, 0, ',', '.') }}</span>
                                    </div>
                                    <p class="mt-1 text-[11px] leading-relaxed" style="color: var(--ov-muted);">"{{ $c['comment'] }}"</p>
                                </div>
                            </div>
                        @empty
                            <div class="flex-1 flex items-center justify-center py-12">
                                <p class="text-xs" style="color: var(--ov-muted);">Belum ada komentar</p>
                            </div>
                        @endforelse
                    </div>
                </div>
            </div>
        </main>

    {{-- ============================================================ --}}
    {{-- CUSTOM MODE --}}
    {{-- ============================================================ --}}
    @elseif($mode === 'custom')
        <main class="flex-1 flex flex-col overflow-hidden" style="background: var(--ov-bg);">
            <div class="flex-1 flex overflow-hidden">
                @if($overlaySetting?->show_vote_leaderboard)
                <div class="flex-1 flex flex-col p-8 overflow-hidden" wire:poll.10s="refreshVoteData">
                    <div class="flex items-center justify-center gap-6 mb-7" data-ov-stagger>
                        <div class="text-center px-10 py-4 ov-panel">
                            <span class="ov-num text-2xl font-extrabold block" style="color: var(--ov-ink);" data-ov-count="{{ $totalVoteCount }}">{{ number_format($totalVoteCount, 0, ',', '.') }}</span>
                            <span class="ov-kicker text-[9px] block mt-1" style="color: var(--ov-muted);">Total Vote</span>
                        </div>
                        <div class="text-center px-10 py-4 ov-panel">
                            <span class="ov-num text-2xl font-extrabold block" style="color: var(--ov-ink);" data-ov-count="{{ count($topVoteData) }}">{{ count($topVoteData) }}</span>
                            <span class="ov-kicker text-[9px] block mt-1" style="color: var(--ov-muted);">Kontingen</span>
                        </div>
                    </div>

                    @if(count($topVoteData) > 0)
                        <div class="flex items-stretch justify-center gap-5 flex-1 max-w-4xl mx-auto w-full mb-6" data-ov-stagger>
                            @foreach(array_slice($topVoteData, 0, 3) as $i => $r)
                                @php
                                    $votes = $r['total_votes'] ?? 0;
                                    $rankBadgeBg = $i === 0 ? 'var(--ov-gold)' : ($i === 1 ? 'var(--ov-silver)' : 'var(--ov-bronze)');
                                    $rankBadgeText = $i <= 1 ? '#111827' : '#ffffff';
                                @endphp
                                <div class="flex-1 {{ $i === 0 ? 'max-w-[300px]' : 'max-w-[240px]' }} flex flex-col items-center justify-center p-6 ov-panel ov-rise"
                                     style="animation-delay: {{ $i * 0.1 }}s; {{ $i === 0 ? 'border-color: var(--color-primary); background: rgba(var(--color-primary-rgb), 0.14);' : '' }}">
                                    <span class="ov-kicker text-[10px] px-3 py-1 rounded-md mb-4 font-extrabold" style="background: {{ $rankBadgeBg }}; color: {{ $rankBadgeText }};">
                                        {{ ['Peringkat 1', 'Peringkat 2', 'Peringkat 3'][$i] }}
                                    </span>
                                    @if($r['logo_sekolah'])
                                        <img src="{{ asset('storage/' . $r['logo_sekolah']) }}" class="h-16 w-16 rounded-full object-cover mb-3" style="border: 2px solid {{ $i === 0 ? 'var(--ov-gold)' : 'var(--ov-line)' }};">
                                    @else
                                        <span class="flex h-16 w-16 items-center justify-center rounded-full mb-3" style="background: var(--ov-panel-alt); border: 1px solid var(--ov-line); color: var(--ov-muted);"><i class="ti ti-school text-2xl"></i></span>
                                    @endif
                                    <h3 class="text-sm font-bold text-center leading-tight line-clamp-2 mb-2" style="color: var(--ov-ink);">{{ $r['display_name'] ?? $r['nama_sekolah'] }}</h3>
                                    <span class="ov-num font-extrabold text-2xl" style="color: {{ $i === 0 ? 'var(--ov-gold)' : 'var(--ov-ink)' }};">{{ number_format($votes, 0, ',', '.') }}</span>
                                    <span class="ov-kicker text-[9px] mt-1" style="color: var(--ov-muted);">suara</span>
                                </div>
                            @endforeach
                        </div>

                        @if(count($topVoteData) > 3)
                        <div class="max-w-4xl mx-auto w-full ov-panel overflow-hidden">
                            @foreach(array_slice($topVoteData, 3) as $i => $r)
                                <div class="flex items-center gap-3 px-5 py-3 {{ $i > 0 ? 'border-t' : '' }}" style="border-color: var(--ov-line);">
                                    <span class="ov-num text-xs font-bold w-6 text-center" style="color: var(--ov-muted);">{{ $i + 4 }}</span>
                                    <h4 class="text-xs font-bold flex-1 truncate" style="color: var(--ov-ink);">{{ $r['display_name'] ?? $r['nama_sekolah'] }}</h4>
                                    <span class="ov-num text-xs font-bold" style="color: var(--color-primary);">{{ number_format($r['total_votes'] ?? 0, 0, ',', '.') }}</span>
                                </div>
                            @endforeach
                        </div>
                        @endif
                    @else
                        <div class="flex-1 flex items-center justify-center">
                            <div class="text-center">
                                <div class="flex h-14 w-14 items-center justify-center mx-auto mb-3 ov-panel">
                                    <i class="ti ti-heart-off text-xl" style="color: var(--ov-muted);"></i>
                                </div>
                                <p class="text-sm font-medium" style="color: var(--ov-muted);">Belum ada data vote.</p>
                            </div>
                        </div>
                    @endif
                </div>
                @endif

                @if($overlaySetting?->show_kegiatan)
                <div class="w-[420px] shrink-0 flex flex-col p-6 overflow-hidden" style="border-left: 1px solid var(--ov-line);">
                    <div class="flex items-center gap-2 mb-5">
                        <span class="ov-kicker text-[10px]" style="color: var(--ov-muted);">Kegiatan</span>
                    </div>
                    <div class="flex flex-col gap-2.5 flex-1 overflow-y-auto leaderboard-scroll" data-ov-stagger>
                        @forelse($categoriesData as $cat)
                            <div class="flex items-center justify-between px-4 py-3 rounded-xl" style="background: var(--ov-panel); border: 1px solid var(--ov-line);">
                                <span class="text-xs font-semibold truncate" style="color: var(--ov-ink);">{{ $cat->full_name }}</span>
                                <span class="ov-num text-xs font-bold shrink-0 ml-2" style="color: var(--color-primary);">{{ $cat->registrations_count ?? 0 }}</span>
                            </div>
                        @empty
                            <p class="text-xs" style="color: var(--ov-muted);">Belum ada kategori</p>
                        @endforelse
                    </div>
                </div>
                @endif
            </div>

            @if($overlaySetting?->marquee_text)
            <div class="shrink-0 py-2.5 px-6 overflow-hidden relative" style="background: var(--ov-panel-alt); border-top: 1px solid var(--ov-line);">
                <div class="text-xs font-medium tracking-wide whitespace-nowrap" style="color: var(--ov-ink); animation: marquee 25s linear infinite;">
                    {{ $overlaySetting->marquee_text }} &nbsp;&nbsp;✦&nbsp;&nbsp; {{ $overlaySetting->marquee_text }} &nbsp;&nbsp;✦&nbsp;&nbsp; {{ $overlaySetting->marquee_text }}
                </div>
            </div>
            @endif

            @if(count($overlayComments) > 0)
            <div class="shrink-0 flex items-center gap-3 h-[52px] px-6 relative" style="background: var(--ov-panel); border-top: 1px solid var(--ov-line);"
                 x-data="cFade({{ json_encode(array_map(fn($c) => ['n'=>$c['voter_name'],'t'=>$c['comment'],'v'=>$c['votes_earned']??0], $overlayComments)) }})" x-init="init()">
                <span class="shrink-0 ov-kicker text-[9px] flex items-center gap-1.5" style="color: var(--ov-muted);">
                    <span class="h-1.5 w-1.5 rounded-full" style="background: var(--color-primary);"></span> Pesan
                </span>
                <div class="flex-1 relative h-full overflow-hidden">
                    <template x-for="(c,i) in items" :key="i">
                        <div x-show="idx===i"
                             x-transition:enter="transition ease-out duration-500"
                             x-transition:enter-start="opacity-0 translate-y-3"
                             x-transition:enter-end="opacity-100 translate-y-0"
                             x-transition:leave="transition ease-in duration-500"
                             x-transition:leave-start="opacity-100 translate-y-0"
                             x-transition:leave-end="opacity-0 -translate-y-3"
                             class="absolute inset-0 flex items-center gap-2 text-xs" style="color: var(--ov-muted);">
                            <span class="font-bold truncate" style="color: var(--ov-ink);" x-text="c.n"></span>
                            <span>:</span>
                            <span class="truncate italic" x-text="'“'+c.t+'”'"></span>
                            <span class="shrink-0 ov-num font-bold ml-auto" style="color: var(--color-primary);" x-text="'♥ '+Number(c.v).toLocaleString('id-ID')"></span>
                        </div>
                    </template>
                </div>
            </div>
            @endif
        </main>

    {{-- ============================================================ --}}
    {{-- VOTE FULLSCREEN MODE --}}
    {{-- ============================================================ --}}
    @elseif($mode === 'vote')
        <main class="flex-1 flex flex-col px-16 py-8 overflow-hidden" wire:poll.10s="refreshVoteData"
              style="background: var(--ov-bg);">

            <div class="flex items-center justify-center gap-6 mb-7 shrink-0" data-ov-stagger>
                <div class="text-center px-12 py-5 ov-panel">
                    <span class="ov-num text-4xl font-extrabold block leading-none" style="color: var(--ov-ink);" data-ov-count="{{ $totalVoteCount }}">{{ number_format($totalVoteCount, 0, ',', '.') }}</span>
                    <span class="ov-kicker text-[10px] block mt-2" style="color: var(--ov-muted);">Total Vote</span>
                </div>
                <div class="text-center px-12 py-5 ov-panel">
                    <span class="ov-num text-4xl font-extrabold block leading-none" style="color: var(--ov-ink);" data-ov-count="{{ count($topVoteData) }}">{{ count($topVoteData) }}</span>
                    <span class="ov-kicker text-[10px] block mt-2" style="color: var(--ov-muted);">Kontingen</span>
                </div>
                <div class="text-center px-12 py-5 ov-panel">
                    <span class="ov-num text-4xl font-extrabold block leading-none" style="color: var(--ov-ink);" data-ov-count="{{ $totalParticipants }}">{{ number_format($totalParticipants) }}</span>
                    <span class="ov-kicker text-[10px] block mt-2" style="color: var(--ov-muted);">Total Peserta</span>
                </div>
            </div>

            @if(count($topVoteData) > 0)
                <div class="max-w-[1300px] mx-auto w-full mb-7 shrink-0">
                    <div class="flex items-stretch justify-center gap-6 px-6 py-4" data-ov-stagger>
                        @foreach([1, 0, 2] as $posisi)
                            @php
                                $r = $topVoteData[$posisi] ?? null;
                                if (! $r) continue;
                                $badgeBg = $posisi === 0 ? 'var(--ov-gold)' : ($posisi === 1 ? 'var(--ov-silver)' : 'var(--ov-bronze)');
                                $badgeText = $posisi <= 1 ? '#111827' : '#ffffff';
                            @endphp
                            <div class="flex-1 {{ $posisi === 0 ? 'max-w-[310px]' : 'max-w-[270px]' }} flex flex-col items-center justify-center p-6 ov-panel ov-rise"
                                 style="animation-delay: {{ $posisi * 0.1 }}s; {{ $posisi === 0 ? 'border-color: var(--color-primary); background: rgba(var(--color-primary-rgb), 0.14);' : '' }}">
                                <span class="ov-kicker text-[10px] px-3 py-1 rounded-md mb-4 font-extrabold" style="background: {{ $badgeBg }}; color: {{ $badgeText }};">
                                    {{ ['Peringkat 1', 'Peringkat 2', 'Peringkat 3'][$posisi] }}
                                </span>
                                @if($r['logo_sekolah'])
                                    <img src="{{ asset('storage/' . $r['logo_sekolah']) }}" class="h-20 w-20 rounded-full object-cover mb-3" style="border: 2px solid {{ $posisi === 0 ? 'var(--ov-gold)' : 'var(--ov-line)' }};">
                                @else
                                    <span class="flex h-20 w-20 items-center justify-center rounded-full mb-3" style="background: var(--ov-panel-alt); border: 1px solid var(--ov-line); color: var(--ov-muted);"><i class="ti ti-school text-3xl"></i></span>
                                @endif
                                <h3 class="text-sm font-bold text-center leading-tight line-clamp-2 mb-2" style="color: var(--ov-ink);">{{ $r['display_name'] ?? $r['nama_sekolah'] }}</h3>
                                <span class="ov-num font-extrabold text-2xl" style="color: {{ $badgeBg }};">{{ number_format($r['total_votes'] ?? 0, 0, ',', '.') }}</span>
                                <span class="ov-kicker text-[9px] mt-1" style="color: var(--ov-muted);">suara</span>
                            </div>
                        @endforeach
                    </div>
                </div>

                @php $rest = array_slice($topVoteData, 3); @endphp
                @if(count($rest) > 0)
                    <div class="max-w-[1300px] mx-auto w-full flex-1 min-h-0 flex flex-col ov-panel overflow-hidden">
                        <div class="divide-y leaderboard-scroll overflow-y-auto flex-1" style="border-color: var(--ov-line);">
                            @foreach($rest as $i => $reg)
                                <div class="flex items-center gap-5 px-8 py-4">
                                    <span class="shrink-0">
                                        <span class="inline-flex items-center justify-center h-10 w-10 rounded-lg ov-num text-sm font-bold" style="background: var(--ov-panel-alt); color: var(--ov-muted); border: 1px solid var(--ov-line);">{{ $i + 4 }}</span>
                                    </span>
                                    @if($reg['logo_sekolah'])
                                        <img src="{{ asset('storage/' . $reg['logo_sekolah']) }}" class="h-11 w-11 rounded-lg object-cover shrink-0" style="border: 1px solid var(--ov-line);">
                                    @else
                                        <span class="flex h-11 w-11 items-center justify-center rounded-lg shrink-0" style="background: var(--ov-panel-alt); border: 1px solid var(--ov-line); color: var(--ov-muted);"><i class="ti ti-school text-lg"></i></span>
                                    @endif
                                    <div class="flex-1 min-w-0">
                                        <h4 class="text-sm font-bold leading-tight truncate" style="color: var(--ov-ink);">{{ $reg['display_name'] ?? $reg['nama_sekolah'] }}</h4>
                                    </div>
                                    <div class="shrink-0 text-right">
                                        <span class="ov-num font-extrabold text-lg" style="color: var(--color-primary);">{{ number_format($reg['total_votes'] ?? 0, 0, ',', '.') }}</span>
                                        <span class="ov-kicker text-[9px] block" style="color: var(--ov-muted);">Vote</span>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    </div>
                @endif
            @else
                <div class="flex-1 flex items-center justify-center">
                    <div class="text-center">
                        <div class="flex h-20 w-20 items-center justify-center mx-auto mb-5 ov-panel">
                            <i class="ti ti-heart-off text-3xl" style="color: var(--ov-muted);"></i>
                        </div>
                        <h3 class="text-xl font-bold mb-2" style="color: var(--ov-ink);">Belum Ada Vote</h3>
                        <p class="text-sm" style="color: var(--ov-muted);">Data vote akan muncul saat pemilih mulai memberikan dukungan.</p>
                    </div>
                </div>
            @endif
        </main>

    {{-- ============================================================ --}}
    {{-- KEGIATAN MODE --}}
    {{-- ============================================================ --}}
    @elseif($mode === 'kegiatan')
        <main class="flex-1 flex flex-col items-center justify-center px-20" style="background: var(--ov-bg);">
            <div class="text-center mb-10">
                <div class="inline-flex items-center gap-2 px-5 py-2 rounded-full" style="background: var(--ov-panel); border: 1px solid var(--ov-line);">
                    <span class="h-1.5 w-1.5 rounded-full" style="background: var(--color-primary);"></span>
                    <span class="ov-kicker text-[10px]" style="color: var(--ov-ink);">Data Kegiatan</span>
                </div>
            </div>

            @if(count($categoriesData) > 0)
                <div class="grid grid-cols-2 gap-5 w-full max-w-[1500px] mb-10" data-ov-stagger>
                    @foreach($categoriesData as $cat)
                        <div class="flex items-center gap-6 px-8 py-6 ov-panel ov-stagger" style="--i: {{ $loop->index % 8 }};">
                            <div class="flex-1 min-w-0">
                                <h3 class="text-xl font-bold truncate" style="color: var(--ov-ink);">{{ $cat->full_name }}</h3>
                                @if($cat->parent)
                                    <p class="text-[11px] font-medium mt-0.5 truncate" style="color: var(--ov-muted);">{{ $cat->parent->name }}</p>
                                @endif
                            </div>
                            <div class="shrink-0 text-right">
                                <span class="ov-num text-3xl font-extrabold" style="color: var(--color-primary);" data-ov-count="{{ $cat->registrations_count ?? 0 }}">{{ number_format($cat->registrations_count ?? 0) }}</span>
                                <span class="ov-kicker text-[9px] block mt-0.5" style="color: var(--ov-muted);">Kontingen</span>
                            </div>
                        </div>
                    @endforeach
                </div>

                <div class="inline-flex items-center gap-5 px-12 py-6 rounded-xl" data-ov-stagger style="background: var(--color-primary);">
                    <span class="flex h-12 w-12 items-center justify-center rounded-lg" style="background: rgba(255,255,255,0.16); color: #fff;">
                        <i class="ti ti-users text-xl"></i>
                    </span>
                    <div>
                        <span class="ov-num font-extrabold text-4xl block leading-none text-white" data-ov-count="{{ $totalParticipants }}">{{ number_format($totalParticipants) }}</span>
                        <span class="ov-kicker text-[10px] block mt-1 text-white/80">Total Peserta</span>
                    </div>
                </div>
            @else
                <div class="text-center">
                    <div class="flex h-20 w-20 items-center justify-center mx-auto mb-5 ov-panel">
                        <i class="ti ti-folder-off text-3xl" style="color: var(--ov-muted);"></i>
                    </div>
                    <h3 class="text-xl font-bold mb-2" style="color: var(--ov-ink);">Belum Ada Data</h3>
                    <p class="text-sm" style="color: var(--ov-muted);">Kategori lomba belum tersedia.</p>
                </div>
            @endif
        </main>

    {{-- ============================================================ --}}
    {{-- FULL MODE (default) --}}
    {{-- ============================================================ --}}
    @else
        <main class="flex-1 flex gap-4 p-4 overflow-hidden" style="background: var(--ov-bg);" wire:poll.10s="refreshVoteData">

            {{-- LEFT: Leaderboard Sidebar --}}
            <aside class="w-[320px] shrink-0 flex flex-col ov-panel overflow-hidden">
                <div class="shrink-0 flex items-center gap-2.5 px-5 py-4" style="border-bottom: 1px solid var(--ov-line);">
                    <span class="flex items-center justify-center w-8 h-8 rounded-lg text-white" style="background: var(--color-primary);">
                        <i class="ti ti-trophy text-sm"></i>
                    </span>
                    <div class="min-w-0">
                        <span class="text-sm font-extrabold block leading-tight" style="color: var(--ov-ink);">Leaderboard</span>
                        <span class="text-[10px] font-medium" style="color: var(--ov-muted);">Vote berbayar • real-time</span>
                    </div>
                    <span class="ov-kicker text-[9px] px-2.5 py-0.5 rounded-md ml-auto shrink-0 text-white" style="background: var(--color-primary);">TOP 7</span>
                </div>

                @php $top7 = array_slice($topVoteData, 0, 7); @endphp
                <div class="flex-1 overflow-y-auto p-3 gap-2 flex flex-col leaderboard-scroll"
                     data-ov-stagger
                     x-data="{ h: -1 }"
                     x-init="setInterval(() => h = (h + 1) % {{ max(count($top7), 1) }}, 5000)">
                    @forelse($top7 as $i => $reg)
                        @php
                            $rank = $i + 1;
                            $votes = $reg['total_votes'] ?? 0;
                            $medalBg = $rank === 1 ? 'var(--ov-gold)' : ($rank === 2 ? 'var(--ov-silver)' : ($rank === 3 ? 'var(--ov-bronze)' : null));
                            $medalText = $rank <= 2 ? '#111827' : '#ffffff';
                        @endphp
                        <div class="relative overflow-hidden rounded-xl transition-colors duration-500 ov-comment-float"
                             :style="h === {{ $i }}
                                ? 'background: rgba(var(--color-primary-rgb), 0.14); border: 1px solid var(--color-primary);'
                                : '{{ $rank === 1 ? 'background: rgba(var(--color-primary-rgb), 0.08); border: 1px solid rgba(var(--color-primary-rgb), 0.45);' : 'background: var(--ov-panel-alt); border: 1px solid var(--ov-line);' }}'">
                            <div class="flex items-center gap-3 px-3 py-3">
                                <span class="shrink-0 inline-flex items-center justify-center w-8 h-8 rounded-lg ov-num text-xs font-extrabold"
                                      style="{{ $medalBg ? 'background: ' . $medalBg . '; color: ' . $medalText . ';' : 'background: var(--ov-panel); color: var(--ov-muted); border: 1px solid var(--ov-line);' }}">
                                    @if($rank === 1)<i class="ti ti-crown-filled text-sm"></i>@else{{ $rank }}@endif
                                </span>
                                @if($reg['logo_sekolah'])
                                    <img src="{{ asset('storage/' . $reg['logo_sekolah']) }}" class="h-9 w-9 rounded-lg object-cover shrink-0" style="border: 1px solid var(--ov-line);">
                                @else
                                    <span class="flex h-9 w-9 items-center justify-center rounded-lg shrink-0" style="background: var(--ov-panel); color: var(--ov-muted); border: 1px solid var(--ov-line);"><i class="ti ti-school text-xs"></i></span>
                                @endif
                                <div class="flex-1 min-w-0">
                                    <span class="block text-xs font-bold whitespace-nowrap truncate leading-tight" style="color: var(--ov-ink);">{{ $reg['display_name'] ?? $reg['nama_sekolah'] }}</span>
                                    @if($medalBg)
                                        <span class="block text-[9px] font-bold uppercase tracking-wider mt-0.5" style="color: {{ $medalBg }};">
                                            {{ $rank === 1 ? 'Juara Sementara' : 'Posisi ' . $rank }}
                                        </span>
                                    @endif
                                </div>
                                <div class="shrink-0 text-right">
                                    <span class="block ov-num text-sm font-extrabold leading-none" style="color: {{ $medalBg ?? 'var(--ov-ink)' }};">{{ number_format($votes, 0, ',', '.') }}</span>
                                    <span class="block text-[9px] font-medium mt-0.5" style="color: var(--ov-muted);">suara</span>
                                </div>
                            </div>
                        </div>
                    @empty
                        <div class="flex-1 flex items-center justify-center py-12"><p class="text-xs font-medium" style="color: var(--ov-muted);">Belum ada data</p></div>
                    @endforelse
                </div>

                @if(count($top7) > 0)
                    <div class="shrink-0 flex items-center justify-between px-5 py-3.5" style="border-top: 1px solid var(--ov-line); background: var(--ov-panel-alt);">
                        <span class="ov-kicker text-[10px]" style="color: var(--ov-muted);">Total Suara</span>
                        <span class="ov-num text-sm font-extrabold" style="color: var(--color-primary);">{{ number_format($totalVoteCount, 0, ',', '.') }}</span>
                    </div>
                @endif
            </aside>

            {{-- CENTER: Greenscreen + Info Strip --}}
            <div class="flex-1 flex flex-col gap-3 min-w-0">
                <div class="flex-1 bg-[#00FF00] relative overflow-hidden rounded-xl" id="ov-chroma" style="border: 1px solid var(--ov-line);">
                    <div class="absolute top-5 left-5 w-10 h-10 border-t-2 border-l-2 border-white/80"></div>
                    <div class="absolute top-5 right-5 w-10 h-10 border-t-2 border-r-2 border-white/80"></div>
                    <div class="absolute bottom-5 left-5 w-10 h-10 border-b-2 border-l-2 border-white/80"></div>
                    <div class="absolute bottom-5 right-5 w-10 h-10 border-b-2 border-r-2 border-white/80"></div>
                    @if($eventner->logo_event)
                        <img src="{{ asset('storage/' . $eventner->logo_event) }}" id="ov-chroma-logo" class="absolute top-1/2 left-1/2 -translate-x-1/2 -translate-y-1/2 h-20 w-20 opacity-[0.06] rounded-xl object-cover">
                    @endif
                </div>

                <div class="shrink-0 h-[56px] px-5 flex items-center justify-between ov-panel">
                    <div class="flex items-center gap-3 min-w-0">
                        <span class="ov-kicker text-[9px] px-2.5 py-1 rounded-md text-white shrink-0" style="background: var(--color-primary);">Sedang Tampil</span>
                        <span class="text-sm font-bold truncate" style="color: var(--ov-ink);">{{ $eventner->nama_event }}</span>
                    </div>
                    <div class="flex items-center gap-5 shrink-0 text-xs" style="color: var(--ov-muted);">
                        <span>Kontingen: <strong class="ov-num" style="color: var(--ov-ink);">{{ number_format($totalParticipants) }}</strong></span>
                        <span>Kategori: <strong class="ov-num" style="color: var(--ov-ink);">{{ count($categoriesData ?? []) }}</strong></span>
                    </div>
                </div>
            </div>

            {{-- RIGHT: Comments Panel --}}
            <aside class="w-[320px] shrink-0 flex flex-col ov-panel overflow-hidden">
                <div class="shrink-0 flex items-center gap-2.5 px-5 py-4" style="border-bottom: 1px solid var(--ov-line);">
                    <span class="flex items-center justify-center w-8 h-8 rounded-lg text-white" style="background: var(--color-primary);">
                        <i class="ti ti-message-circle text-sm"></i>
                    </span>
                    <div class="min-w-0">
                        <span class="text-sm font-extrabold block leading-tight" style="color: var(--ov-ink);">Dukungan</span>
                        <span class="text-[10px] font-medium" style="color: var(--ov-muted);">Komentar & vote terbaru</span>
                    </div>
                    <span class="shrink-0 ov-num text-[10px] font-bold px-2 py-0.5 rounded-md ml-auto text-white" style="background: var(--ov-red);">LIVE</span>
                </div>

                @php $coms3 = array_slice($this->overlayComments ?? [], 0, 5); @endphp
                <div class="flex-1 overflow-y-auto p-3.5 space-y-2.5 leaderboard-scroll" data-ov-stagger>
                    @forelse($coms3 as $c)
                        @php $initial = strtoupper(mb_substr(trim($c['voter_name'] ?? '?'), 0, 1)); @endphp
                        <div class="flex items-start gap-2.5 p-3 rounded-xl" style="background: var(--ov-panel-alt); border: 1px solid var(--ov-line);">
                            <span class="shrink-0 flex items-center justify-center w-8 h-8 rounded-lg ov-num text-[11px] font-extrabold text-white" style="background: var(--color-primary);">{{ $initial }}</span>
                            <div class="flex-1 min-w-0">
                                <div class="flex items-center justify-between gap-2">
                                    <span class="text-xs font-bold truncate" style="color: var(--ov-ink);">{{ $c['voter_name'] }}</span>
                                    <span class="shrink-0 ov-num text-[10px] font-bold px-1.5 py-0.5 rounded text-white" style="background: var(--ov-red);">+{{ number_format($c['votes_earned'] ?? 0, 0, ',', '.') }}</span>
                                </div>
                                <p class="mt-1 text-[11px] leading-relaxed" style="color: var(--ov-muted);">"{{ $c['comment'] }}"</p>
                            </div>
                        </div>
                    @empty
                        <div class="flex items-center justify-center py-12"><p class="text-sm" style="color: var(--ov-muted);">Belum ada komentar</p></div>
                    @endforelse
                </div>

                <div class="shrink-0 flex items-center justify-center px-5 py-3.5" style="border-top: 1px solid var(--ov-line); background: var(--ov-panel-alt);">
                    <span class="text-[11px] font-medium" style="color: var(--ov-muted);">Kirim dukungan melalui halaman vote event</span>
                </div>
            </aside>
        </main>

        {{-- BOTTOM BAR --}}
        <div class="shrink-0 flex items-center justify-between h-[48px] px-8 gap-6" style="background: var(--ov-panel); border-top: 1px solid var(--ov-line);">
            <div class="flex items-center gap-3 min-w-0 overflow-hidden">
                <span class="ov-kicker text-[10px] shrink-0" style="color: var(--ov-muted);">Kegiatan</span>
                @forelse($categoriesData->take(4) as $cat)
                    <span class="text-[11px] px-3 py-1 rounded-full font-semibold whitespace-nowrap" style="background: var(--ov-panel-alt); color: var(--ov-ink); border: 1px solid var(--ov-line);">{{ $cat->full_name }} <span style="color: var(--ov-muted);">({{ $cat->registrations_count ?? 0 }})</span></span>
                @empty
                    <span class="text-xs italic" style="color: var(--ov-muted);">Belum ada kategori</span>
                @endforelse
            </div>
            <span class="shrink-0 text-[11px] font-medium" style="color: var(--ov-muted);">Powered by <span class="font-bold" style="color: var(--color-primary);">{{ app_name() }}</span></span>
        </div>
    @endif

    {{-- FOOTER (non-full modes) --}}
    @if($mode !== 'full')
    <footer class="shrink-0 flex items-center justify-center h-[32px] relative" style="background: var(--ov-panel); border-top: 1px solid var(--ov-line);">
        <span class="text-[10px] font-medium tracking-[0.08em]" style="color: var(--ov-muted);">Powered by <strong class="font-bold" style="color: var(--ov-ink);">{{ app_name() }}</strong></span>
    </footer>
    @endif
</div>
