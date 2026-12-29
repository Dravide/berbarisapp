@php
    $scene = $state['scene'] ?? 'standby';
    $version = (int) ($state['version'] ?? 0);
    $activeWinner = $state['active_winner'] ?? null;
    $revealedWinners = $state['revealed_winners'] ?? [];
    $showScore = (bool) ($state['show_score'] ?? true);

    $fitSize = static function (?string $text, array $tiers): string {
        $len = mb_strlen(trim((string) $text));
        foreach ($tiers as [$maxLen, $size]) {
            if ($len <= $maxLen) {
                return $size;
            }
        }

        return end($tiers)[1];
    };

    $eventTitleSize = $fitSize($eventner->nama_event, [
        [20, '88px'],
        [34, '70px'],
        [52, '54px'],
        [999, '44px'],
    ]);

    $introTitleSize = $fitSize($state['champion_category_name'] ?? '', [
        [16, '118px'],
        [28, '92px'],
        [44, '72px'],
        [999, '56px'],
    ]);

    $winnerNameSize = $fitSize($activeWinner['nama'] ?? '', [
        [18, '88px'],
        [28, '72px'],
        [40, '58px'],
        [56, '46px'],
        [999, '38px'],
    ]);

    $winnerTitleSize = $fitSize($activeWinner['title'] ?? '', [
        [22, '34px'],
        [36, '28px'],
        [999, '22px'],
    ]);
@endphp

<div
    class="videotron-container relative flex flex-col overflow-hidden select-none"
    style="background: #090c12; color: #ffffff;"
    wire:poll.900ms="refreshState"
    x-data="championBroadcast({{ (int) ($state['confetti_seq'] ?? 0) }})"
    x-init="init()"
    x-effect="watchConfetti({{ (int) ($state['confetti_seq'] ?? 0) }})"
>
    <script>
        document.addEventListener('alpine:init', () => {
            Alpine.data('championBroadcast', (initialConfettiSeq) => ({
                time: '',
                lastConfettiSeq: initialConfettiSeq,
                particles: [],
                animating: false,
                init() {
                    this.tickClock();
                    setInterval(() => this.tickClock(), 1000);
                },
                tickClock() {
                    const d = new Date();
                    this.time = [d.getHours(), d.getMinutes(), d.getSeconds()]
                        .map(n => String(n).padStart(2, '0')).join(':');
                },
                watchConfetti(seq) {
                    if (seq > this.lastConfettiSeq) {
                        this.lastConfettiSeq = seq;
                        if (!window.matchMedia('(prefers-reduced-motion: reduce)').matches) {
                            this.burstConfetti();
                        }
                    }
                },
                burstConfetti() {
                    const canvas = this.$refs.confettiCanvas;
                    if (!canvas) return;
                    const colors = ['#a3e635', '#0062ff', '#f5b700', '#ffffff'];
                    for (let i = 0; i < 160; i++) {
                        const fromLeft = i % 2 === 0;
                        this.particles.push({
                            x: fromLeft ? 60 + Math.random() * 240 : 1860 - Math.random() * 240,
                            y: 960 + Math.random() * 120,
                            vx: (fromLeft ? 1 : -1) * (8 + Math.random() * 15),
                            vy: -(18 + Math.random() * 20),
                            size: 9 + Math.random() * 10,
                            color: colors[i % colors.length],
                            rot: Math.random() * 360,
                            vrot: (Math.random() - 0.5) * 14,
                            life: 1,
                        });
                    }
                    if (!this.animating) {
                        this.animating = true;
                        this.renderConfetti();
                    }
                },
                renderConfetti() {
                    const canvas = this.$refs.confettiCanvas;
                    if (!canvas) { this.animating = false; return; }
                    const ctx = canvas.getContext('2d');
                    ctx.clearRect(0, 0, canvas.width, canvas.height);
                    this.particles = this.particles.filter(p => p.life > 0.02 && p.y < 1140);
                    for (const p of this.particles) {
                        p.x += p.vx;
                        p.y += p.vy;
                        p.vy += 0.44;
                        p.vx *= 0.99;
                        p.rot += p.vrot;
                        p.life *= 0.992;
                        ctx.save();
                        ctx.translate(p.x, p.y);
                        ctx.rotate(p.rot * Math.PI / 180);
                        ctx.globalAlpha = Math.min(1, p.life);
                        ctx.fillStyle = p.color;
                        ctx.fillRect(-p.size / 2, -p.size * 0.3, p.size, p.size * 0.6);
                        ctx.restore();
                    }
                    if (this.particles.length > 0) {
                        requestAnimationFrame(() => this.renderConfetti());
                    } else {
                        ctx.clearRect(0, 0, canvas.width, canvas.height);
                        this.animating = false;
                    }
                }
            }));
        });
    </script>

    <style>
        @keyframes cb-slide-in-left {
            from { transform: translateX(-80px); opacity: 0; }
            to { transform: translateX(0); opacity: 1; }
        }
        @keyframes cb-slide-in-up {
            from { transform: translateY(48px); opacity: 0; }
            to { transform: translateY(0); opacity: 1; }
        }
        @keyframes cb-wipe-x {
            from { transform: scaleX(0); }
            to { transform: scaleX(1); }
        }
        @keyframes cb-march-track {
            from { transform: translateX(0); }
            to { transform: translateX(-160px); }
        }
        @keyframes cb-pulse-beat {
            0%, 100% { transform: scale(1); opacity: 1; }
            50% { transform: scale(1.03); opacity: 0.85; }
        }
        .cb-left { animation: cb-slide-in-left 0.55s cubic-bezier(0.16, 1, 0.3, 1) both; }
        .cb-up { animation: cb-slide-in-up 0.55s cubic-bezier(0.16, 1, 0.3, 1) both; }
        .cb-wipe { transform-origin: left center; animation: cb-wipe-x 0.55s cubic-bezier(0.16, 1, 0.3, 1) both; }
        .cb-march { animation: cb-march-track 1.4s linear infinite; }
        .cb-beat { animation: cb-pulse-beat 1.1s ease-in-out infinite; }
        .cb-clamp-2 {
            display: -webkit-box;
            -webkit-line-clamp: 2;
            -webkit-box-orient: vertical;
            overflow: hidden;
            overflow-wrap: anywhere;
            word-break: break-word;
        }
        .cb-clamp-3 {
            display: -webkit-box;
            -webkit-line-clamp: 3;
            -webkit-box-orient: vertical;
            overflow: hidden;
            overflow-wrap: anywhere;
            word-break: break-word;
        }
        @media (prefers-reduced-motion: reduce) {
            .cb-left, .cb-up, .cb-wipe, .cb-march, .cb-beat { animation: none !important; }
        }
    </style>

    {{-- Kanvas Confetti --}}
    <canvas x-ref="confettiCanvas" width="1920" height="1080" class="pointer-events-none absolute inset-0 z-40"></canvas>

    {{-- ==================== TOP BROADCAST STRIP (76px) ==================== --}}
    <header class="relative z-20 flex h-[76px] shrink-0 items-center justify-between gap-8 bg-[#05070b] px-12 border-b border-white/10">
        <div class="flex min-w-0 flex-1 items-center gap-4">
            <span class="h-7 w-2 shrink-0" style="background: var(--color-secondary);"></span>
            @if($eventner->logo_event)
                <img src="{{ asset('storage/' . $eventner->logo_event) }}" alt="" class="h-10 w-10 shrink-0 rounded object-cover">
            @endif
            <span class="font-display text-[22px] font-extrabold uppercase tracking-wide text-white truncate">
                {{ $eventner->nama_event }}
            </span>
            @if($eventner->venue)
                <span class="text-white/25">|</span>
                <span class="text-[16px] font-medium text-slate-400 truncate">{{ $eventner->venue }}</span>
            @endif
        </div>

        <div class="flex shrink-0 items-center gap-4">
            @if(!empty($state['competition_category_name']) && $scene !== 'standby')
                <div class="flex max-w-[560px] items-center overflow-hidden bg-white/10 px-4 py-1.5 text-[16px] font-bold uppercase tracking-wider text-white">
                    <span class="truncate">{{ $state['competition_category_name'] }}</span>
                    @if(!empty($state['scope_label']))
                        <span class="mx-2 text-white/35">/</span>
                        <span class="shrink-0" style="color: var(--color-secondary);">{{ $state['scope_label'] }}</span>
                    @endif
                </div>
            @endif
            <div class="bg-white px-4 py-1 font-mono text-[22px] font-extrabold tracking-wider text-[#090c12]" x-text="time">00:00:00</div>
        </div>
    </header>

    {{-- ==================== STAGE BODY (944px atau 928px) ==================== --}}
    @php
        $stageKey = $scene === 'reveal'
            ? 'stage-reveal-' . ($state['champion_category_id'] ?? 0) . '-' . ($activeWinner['rank'] ?? 0)
            : 'stage-' . $scene . '-' . $version;
        $winnerNameRevealed = (bool) ($state['winner_name_revealed'] ?? true);
    @endphp
    <main class="relative z-10 flex min-h-0 flex-1 overflow-hidden" wire:key="{{ $stageKey }}">

        {{-- ================= ADEGAN 1: STANDBY (EDITORIAL SPLIT POSTER) ================= --}}
        @if($scene === 'standby')
            <div class="grid h-full w-full grid-cols-[1fr_460px]">
                <div class="relative flex min-w-0 flex-col justify-center overflow-hidden px-16 py-12" style="background: #090c12;">
                    {{-- Aksen barisan vertikal PBB di sisi kiri --}}
                    <div class="absolute inset-y-0 left-0 flex w-4 flex-col">
                        <span class="flex-1" style="background: var(--color-secondary);"></span>
                        <span class="flex-1" style="background: var(--color-primary);"></span>
                    </div>

                    <div class="cb-left mb-6 inline-flex w-fit items-center gap-3 px-5 py-2 text-[18px] font-extrabold uppercase tracking-[0.28em] text-[#090c12]"
                         style="background: var(--color-secondary);">
                        Pengumuman Kejuaraan
                    </div>

                    <h1 class="cb-up cb-clamp-3 font-display font-extrabold uppercase leading-[1.02] tracking-tight text-white"
                        style="font-size: {{ $eventTitleSize }}; animation-delay: 80ms;">
                        {{ $eventner->nama_event }}
                    </h1>

                    <div class="cb-wipe my-10 h-2 w-[320px]" style="background: var(--color-primary); animation-delay: 140ms;"></div>

                    @if($eventner->venue)
                        <div class="cb-up text-[26px] font-semibold text-slate-300 truncate" style="animation-delay: 180ms;">
                            {{ $eventner->venue }}
                        </div>
                    @endif
                </div>

                {{-- Pilar kanan solid Electric Blue --}}
                <div class="flex flex-col items-center justify-between px-10 py-14 text-center" style="background: var(--color-primary);">
                    <div class="text-[16px] font-extrabold uppercase tracking-[0.3em] text-white/80">
                        Layar Resmi Panggung
                    </div>

                    <div class="flex flex-col items-center">
                        @if($eventner->logo_event)
                            <img src="{{ asset('storage/' . $eventner->logo_event) }}" alt="" class="mb-8 h-44 w-44 rounded-2xl border-4 border-white/25 bg-white/10 object-cover shadow-2xl">
                        @else
                            <div class="mb-8 flex h-40 w-40 items-center justify-center rounded-2xl bg-[#090c12] shadow-2xl">
                                <i class="ti ti-trophy text-[88px]" style="color: var(--color-secondary);"></i>
                            </div>
                        @endif
                        <div class="font-display text-[30px] font-extrabold uppercase tracking-wider text-white">
                            Siap Diumumkan
                        </div>
                    </div>

                    <div class="w-full border-t border-white/25 pt-5 text-[15px] font-bold uppercase tracking-[0.22em] text-white/80">
                        {{ get_setting('site_title', 'Berbaris App') }}
                    </div>
                </div>
            </div>

        {{-- ================= ADEGAN 2: INTRO KATEGORI (FULL-BLEED BLUE TAKEOVER) ================= --}}
        @elseif($scene === 'category_intro')
            <div class="relative flex h-full w-full flex-col justify-center overflow-hidden px-20" style="background: var(--color-primary);">
                {{-- Garis miring dekoratif kanan --}}
                <div class="pointer-events-none absolute -right-24 inset-y-0 w-[340px] -skew-x-12 opacity-15" style="background: #ffffff;"></div>
                <div class="pointer-events-none absolute right-24 inset-y-0 w-[56px] -skew-x-12" style="background: var(--color-secondary);"></div>

                <div class="relative z-10 max-w-[1460px] overflow-hidden">
                    <div class="cb-left mb-8 inline-flex items-center gap-3 bg-[#090c12] px-6 py-2.5 text-[20px] font-extrabold uppercase tracking-[0.28em]" style="color: var(--color-secondary);">
                        <i class="ti ti-award text-[24px]"></i>
                        Kategori Juara
                    </div>

                    <h1 class="cb-up cb-clamp-2 font-display font-extrabold uppercase leading-[1.03] tracking-tight text-white"
                        style="font-size: {{ $introTitleSize }}; animation-delay: 80ms;">
                        {{ $state['champion_category_name'] ?? 'Kategori Juara' }}
                    </h1>

                    <div class="cb-wipe my-10 h-2.5 w-[360px]" style="background: var(--color-secondary); animation-delay: 140ms;"></div>

                    @if(!empty($state['champion_description']))
                        <p class="cb-up cb-clamp-2 max-w-[1180px] text-[30px] font-semibold text-white/90" style="animation-delay: 200ms;">
                            {{ $state['champion_description'] }}
                        </p>
                    @endif
                </div>
            </div>

        {{-- ================= ADEGAN 3: SUSPENSE / DRUMROLL (PBB KINETIC BARS) ================= --}}
        @elseif($scene === 'suspense')
            <div class="relative flex h-full w-full flex-col items-center justify-between overflow-hidden py-14" style="background: #07090e;">
                {{-- Pita langkah atas --}}
                <div class="w-full overflow-hidden">
                    <div class="cb-march flex w-[2240px] gap-4">
                        @for($i = 0; $i < 28; $i++)
                            <span class="h-4 w-16 shrink-0 -skew-x-12" style="background: {{ $i % 2 === 0 ? 'var(--color-secondary)' : 'var(--color-primary)' }};"></span>
                        @endfor
                    </div>
                </div>

                {{-- Pusat ketegangan --}}
                <div class="flex max-w-[1640px] flex-col items-center px-12 text-center overflow-hidden">
                    <div class="cb-up mb-6 max-w-[1360px] truncate text-[26px] font-extrabold uppercase tracking-[0.3em]" style="color: var(--color-secondary);">
                        {{ $state['champion_category_name'] ?? 'Pengumuman Juara' }}
                    </div>
                    <h1 class="cb-beat font-display text-[92px] font-extrabold uppercase leading-[1.04] tracking-tight text-white">
                        Dan Pemenangnya Adalah...
                    </h1>
                </div>

                {{-- Pita langkah bawah --}}
                <div class="w-full overflow-hidden">
                    <div class="cb-march flex w-[2240px] gap-4" style="animation-direction: reverse;">
                        @for($i = 0; $i < 28; $i++)
                            <span class="h-4 w-16 shrink-0 skew-x-12" style="background: {{ $i % 2 === 0 ? 'var(--color-primary)' : 'var(--color-secondary)' }};"></span>
                        @endfor
                    </div>
                </div>
            </div>

        {{-- ================= ADEGAN 4: REVEAL / SPOTLIGHT (MONOLITH SPLIT — ZERO BORDER OVERFLOW) ================= --}}
        @elseif($scene === 'reveal' && $activeWinner)
            @php
                $rank = (int) ($activeWinner['rank'] ?? 1);
                $rankNum = str_pad((string) $rank, 2, '0', STR_PAD_LEFT);
                $mono = match ($rank) {
                    1 => ['bg' => '#f5b700', 'fg' => '#090c12', 'bar' => '#f5b700'],
                    2 => ['bg' => '#e2e8f0', 'fg' => '#090c12', 'bar' => '#cbd5e1'],
                    3 => ['bg' => '#d97706', 'fg' => '#ffffff', 'bar' => '#f59e0b'],
                    default => ['bg' => 'var(--color-primary)', 'fg' => '#ffffff', 'bar' => 'var(--color-secondary)'],
                };
            @endphp

            <div class="grid h-full w-full grid-cols-[440px_1fr]">
                {{-- Kolom Kiri: Monolith Nomor Peringkat Penuh --}}
                <div class="cb-left flex flex-col items-center justify-between px-10 py-14 text-center overflow-hidden"
                     style="background: {{ $mono['bg'] }}; color: {{ $mono['fg'] }};">
                    <div class="text-[20px] font-extrabold uppercase tracking-[0.28em] opacity-80">
                        Peringkat
                    </div>

                    <div class="flex flex-col items-center">
                        <i class="ti ti-trophy mb-2 text-[68px]"></i>
                        <div class="font-display text-[220px] font-extrabold leading-none tracking-tighter">
                            {{ $rankNum }}
                        </div>
                    </div>

                    <div class="w-full border-t pt-5 text-[20px] font-extrabold uppercase tracking-wider truncate"
                         style="border-color: currentColor; opacity: 0.9;">
                        {{ $activeWinner['title'] ?? ('Juara ' . $rank) }}
                    </div>
                </div>

                {{-- Kolom Kanan: Arena Nama Pemenang (Tanpa Kotak Sempit) --}}
                <div class="relative flex min-w-0 flex-col justify-between overflow-hidden px-16 py-16" style="background: #0b0f18;">
                    {{-- Kategori & Gelar --}}
                    <div class="min-w-0">
                        <div class="cb-up mb-4 truncate text-[24px] font-bold uppercase tracking-[0.26em] text-slate-400">
                            {{ $state['champion_category_name'] ?? '' }}
                        </div>
                        <div class="cb-up inline-flex max-w-full items-center gap-3 px-6 py-2.5 font-extrabold uppercase tracking-wider"
                             style="background: {{ $mono['bar'] }}; color: {{ $rank === 3 ? '#ffffff' : '#090c12' }}; font-size: {{ $winnerTitleSize }}; animation-delay: 80ms;">
                            <span class="truncate">{{ $activeWinner['title'] ?? ('Juara ' . $rank) }}</span>
                        </div>
                    </div>

                    {{-- Nama Sekolah / Pasukan (Tahap 1: Rahasia "Diraih Oleh..." | Tahap 2: Nama Terbuka) --}}
                    @if($winnerNameRevealed)
                        <div class="my-auto py-8 min-w-0" wire:key="winner-open-{{ $rank }}-{{ $version }}">
                            <h1 class="cb-up cb-clamp-3 font-display font-extrabold leading-[1.08] tracking-tight text-white"
                                style="font-size: {{ $winnerNameSize }};">
                                {{ $activeWinner['nama'] ?? '-' }}
                            </h1>
                        </div>

                        <div class="cb-up flex flex-wrap items-center gap-6 border-t border-white/10 pt-8" style="animation-delay: 120ms;" wire:key="winner-meta-{{ $rank }}-{{ $version }}">
                            @if(!empty($activeWinner['urutan_tampil']))
                                <div class="flex items-center gap-3 bg-white/10 px-6 py-3">
                                    <span class="text-[16px] font-bold uppercase tracking-widest text-slate-400">No. Tampil</span>
                                    <span class="font-mono text-[28px] font-extrabold text-white">{{ $activeWinner['urutan_tampil'] }}</span>
                                </div>
                            @endif
                            @if($showScore)
                                <div class="flex items-center gap-4 px-7 py-3 text-[#090c12]" style="background: var(--color-secondary);">
                                    <span class="text-[16px] font-extrabold uppercase tracking-widest">Total Nilai</span>
                                    <span class="font-mono text-[32px] font-extrabold">{{ number_format((float) ($activeWinner['total'] ?? 0), 0, ',', '.') }}</span>
                                </div>
                            @endif
                        </div>
                    @else
                        <div class="my-auto flex flex-col gap-8 py-8 min-w-0" wire:key="winner-locked-{{ $rank }}-{{ $version }}">
                            <div class="cb-beat font-display text-[76px] font-extrabold uppercase leading-[1.05] tracking-tight text-white/90">
                                Diraih Oleh...
                            </div>
                            <div class="w-full max-w-[920px] overflow-hidden">
                                <div class="cb-march flex w-[1280px] gap-4">
                                    @for($b = 0; $b < 16; $b++)
                                        <span class="h-3.5 w-14 shrink-0 -skew-x-12" style="background: {{ $b % 2 === 0 ? $mono['bar'] : 'rgba(255,255,255,0.16)' }};"></span>
                                    @endfor
                                </div>
                            </div>
                        </div>

                        <div class="border-t border-white/10 pt-7 text-[20px] font-bold uppercase tracking-[0.26em] text-slate-400">
                            Menunggu Pengumuman MC
                        </div>
                    @endif
                </div>
            </div>

        {{-- ================= ADEGAN 5: REKAP / PAPAN JUARA ================= --}}
        @elseif($scene === 'recap')
            @php $count = count($revealedWinners); @endphp
            <div class="flex h-full w-full flex-col overflow-hidden px-16 py-10" style="background: #090c12;">
                {{-- Judul Papan --}}
                <div class="cb-left mb-8 flex shrink-0 items-end justify-between gap-8 border-b border-white/15 pb-5">
                    <div class="min-w-0">
                        <div class="text-[18px] font-extrabold uppercase tracking-[0.28em]" style="color: var(--color-secondary);">
                            Daftar Pemenang
                        </div>
                        <h1 class="font-display text-[54px] font-extrabold uppercase leading-tight tracking-tight text-white truncate">
                            {{ $state['champion_category_name'] ?? 'Rekap Juara' }}
                        </h1>
                    </div>
                    <div class="shrink-0 bg-white/10 px-5 py-2 text-[18px] font-bold uppercase tracking-widest text-slate-300">
                        {{ $count }} Pemenang
                    </div>
                </div>

                @if($count === 0)
                    <div class="flex flex-1 items-center justify-center text-[28px] font-semibold text-slate-400">
                        Belum ada peringkat yang dibuka pada kategori ini.
                    </div>

                @elseif($count <= 3)
                    {{-- PODIUM ARSITEKTURAL 1–3 (Menjulang dari lantai layar, tanpa kotak sempit) --}}
                    @php
                        $byRank = collect($revealedWinners)->keyBy('rank');
                        $podiumOrder = array_values(array_filter([
                            $byRank->get(2),
                            $byRank->get(1),
                            $byRank->get(3),
                        ]));
                        if (empty($podiumOrder)) {
                            $podiumOrder = $revealedWinners;
                        }
                    @endphp
                    <div class="grid min-h-0 flex-1 items-end gap-8 pt-4" style="grid-template-columns: repeat({{ count($podiumOrder) }}, minmax(0, 1fr));">
                        @foreach($podiumOrder as $idx => $item)
                            @php
                                $r = (int) $item['rank'];
                                $isFirst = $r === 1;
                                $capBg = $r === 1 ? '#f5b700' : ($r === 2 ? '#e2e8f0' : '#d97706');
                                $capFg = $r === 3 ? '#ffffff' : '#090c12';
                                $heightPct = $r === 1 ? '100%' : ($r === 2 ? '84%' : '74%');
                                $podiumNameSize = $fitSize($item['nama'] ?? '', $isFirst
                                    ? [[16, '44px'], [26, '36px'], [40, '28px'], [999, '23px']]
                                    : [[16, '36px'], [26, '30px'], [40, '24px'], [999, '20px']]
                                );
                            @endphp
                            <div class="cb-up flex min-w-0 flex-col justify-between overflow-hidden bg-[#121826]"
                                 style="height: {{ $heightPct }}; animation-delay: {{ $idx * 100 }}ms;">
                                {{-- Top Bar Peringkat --}}
                                <div class="flex items-center justify-between gap-4 px-8 py-5" style="background: {{ $capBg }}; color: {{ $capFg }};">
                                    <span class="truncate text-[22px] font-extrabold uppercase tracking-wider">{{ $item['title'] }}</span>
                                    <span class="shrink-0 font-display text-[36px] font-extrabold leading-none">#{{ $r }}</span>
                                </div>

                                {{-- Nama Pemenang --}}
                                <div class="flex min-h-0 flex-1 items-center px-8 py-6 overflow-hidden">
                                    <div class="cb-clamp-3 w-full font-display font-extrabold leading-[1.15] text-white"
                                         style="font-size: {{ $podiumNameSize }};">
                                        {{ $item['nama'] }}
                                    </div>
                                </div>

                                {{-- Footer Podium --}}
                                <div class="flex items-center justify-between gap-4 border-t border-white/10 bg-[#0d121d] px-8 py-5">
                                    <span class="text-[18px] font-semibold text-slate-400">
                                        {{ !empty($item['urutan_tampil']) ? 'No. Tampil ' . $item['urutan_tampil'] : 'Peringkat ' . $r }}
                                    </span>
                                    @if($showScore)
                                        <span class="font-mono text-[28px] font-extrabold" style="color: var(--color-secondary);">
                                            {{ number_format((float) $item['total'], 0, ',', '.') }}
                                        </span>
                                    @endif
                                </div>
                            </div>
                        @endforeach
                    </div>

                @elseif($count === 4)
                    {{-- 4 BARIS PENUH HORIZONTAL (Broadcast Leaderboard — Lapang, Anti Teks Keluar Border) --}}
                    <div class="grid min-h-0 flex-1 grid-rows-4 gap-5">
                        @foreach($revealedWinners as $idx => $item)
                            @php
                                $r = (int) $item['rank'];
                                $tabBg = match ($r) {
                                    1 => '#f5b700',
                                    2 => '#e2e8f0',
                                    3 => '#d97706',
                                    default => 'var(--color-primary)',
                                };
                                $tabFg = in_array($r, [1, 2], true) ? '#090c12' : '#ffffff';
                                $rowNameSize = $fitSize($item['nama'] ?? '', [
                                    [30, '42px'],
                                    [46, '34px'],
                                    [999, '28px'],
                                ]);
                            @endphp
                            <div class="cb-left flex min-w-0 items-stretch overflow-hidden bg-[#121826]"
                                 style="animation-delay: {{ $idx * 80 }}ms;">
                                <div class="flex w-[140px] shrink-0 items-center justify-center font-display text-[48px] font-extrabold"
                                     style="background: {{ $tabBg }}; color: {{ $tabFg }};">
                                    #{{ $r }}
                                </div>
                                <div class="flex min-w-0 flex-1 items-center justify-between gap-8 px-10">
                                    <div class="min-w-0 flex-1">
                                        <div class="truncate text-[18px] font-extrabold uppercase tracking-widest" style="color: var(--color-secondary);">
                                            {{ $item['title'] }}
                                            @if(!empty($item['urutan_tampil']))
                                                <span class="mx-2 text-white/30">&middot;</span>
                                                <span class="text-slate-400">No. {{ $item['urutan_tampil'] }}</span>
                                            @endif
                                        </div>
                                        <div class="truncate font-display font-extrabold leading-tight text-white"
                                             style="font-size: {{ $rowNameSize }};">
                                            {{ $item['nama'] }}
                                        </div>
                                    </div>
                                    @if($showScore)
                                        <div class="shrink-0 bg-white/10 px-7 py-3 font-mono text-[34px] font-extrabold text-white">
                                            {{ number_format((float) $item['total'], 0, ',', '.') }}
                                        </div>
                                    @endif
                                </div>
                            </div>
                        @endforeach
                    </div>

                @else
                    {{-- 5+ PEMENANG: 2 KOLOM STRIP BROADCAST --}}
                    @php $isDense = $count > 6; @endphp
                    <div class="grid min-h-0 flex-1 grid-cols-2 content-center {{ $isDense ? 'gap-3.5' : 'gap-5' }}">
                        @foreach($revealedWinners as $idx => $item)
                            @php
                                $r = (int) $item['rank'];
                                $tabBg = $r === 1 ? '#f5b700' : ($r === 2 ? '#e2e8f0' : ($r === 3 ? '#d97706' : 'var(--color-primary)'));
                                $tabFg = in_array($r, [1, 2], true) ? '#090c12' : '#ffffff';
                            @endphp
                            <div class="cb-left flex min-w-0 items-stretch overflow-hidden bg-[#121826]"
                                 style="animation-delay: {{ $idx * 55 }}ms;">
                                <div class="flex {{ $isDense ? 'w-16 text-[24px]' : 'w-20 text-[30px]' }} shrink-0 items-center justify-center font-display font-extrabold"
                                     style="background: {{ $tabBg }}; color: {{ $tabFg }};">
                                    #{{ $r }}
                                </div>
                                <div class="flex min-w-0 flex-1 items-center justify-between gap-4 {{ $isDense ? 'px-5 py-3' : 'px-6 py-4' }}">
                                    <div class="min-w-0 flex-1">
                                        <div class="truncate {{ $isDense ? 'text-[13px]' : 'text-[15px]' }} font-extrabold uppercase tracking-wider" style="color: var(--color-secondary);">
                                            {{ $item['title'] }}
                                        </div>
                                        <div class="truncate font-display {{ $isDense ? 'text-[24px]' : 'text-[30px]' }} font-extrabold leading-tight text-white">
                                            {{ $item['nama'] }}
                                        </div>
                                    </div>
                                    @if($showScore)
                                        <div class="shrink-0 bg-white/10 {{ $isDense ? 'px-4 py-1.5 text-[20px]' : 'px-5 py-2 text-[24px]' }} font-mono font-extrabold text-white">
                                            {{ number_format((float) $item['total'], 0, ',', '.') }}
                                        </div>
                                    @endif
                                </div>
                            </div>
                        @endforeach
                    </div>
                @endif
            </div>
        @endif
    </main>

    {{-- ==================== BOTTOM BROADCAST BAR (60px / 72px) ==================== --}}
    @if(!empty($state['announcement_note']))
        <footer class="relative z-20 flex h-[72px] shrink-0 items-center justify-center overflow-hidden px-12"
                style="background: var(--color-secondary); color: #090c12;">
            <div class="flex max-w-[1720px] items-center gap-4 text-[24px] font-extrabold uppercase tracking-wide">
                <i class="ti ti-speakerphone shrink-0 text-[28px]"></i>
                <span class="truncate">{{ $state['announcement_note'] }}</span>
            </div>
        </footer>
    @else
        <footer class="relative z-20 flex h-[54px] shrink-0 items-center justify-between overflow-hidden border-t border-white/10 bg-[#05070b] px-12 text-[14px] font-semibold uppercase tracking-widest text-slate-400">
            <span class="truncate">{{ $eventner->nama_event }}</span>
            <span class="shrink-0 text-white">{{ get_setting('site_title', 'Berbaris App') }}</span>
        </footer>
    @endif
</div>
