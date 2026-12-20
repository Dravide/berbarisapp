<div class="overlay-container overlay-root"
     x-data="clock"
     x-init="init()">
<script>
    document.addEventListener('alpine:init', () => {
        Alpine.data('cFade', (items, delay = 9000) => ({
            items, idx: 0, timer: null,
            init() {
                if (this.timer) clearInterval(this.timer);
                if (this.items.length > 1) {
                    this.timer = setInterval(() => {
                        this.idx = (this.idx + 1) % this.items.length;
                    }, delay);
                }
            },
            destroy() {
                if (this.timer) clearInterval(this.timer);
            }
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
    (() => {
        const seenComments = new Set();
        const prevRanks = new Map();
        const prevVotes = new Map();
        let prevTotalVotes = null;
        let initialized = false;

        function animateNumber(el, from, to) {
            if (typeof anime !== 'function') {
                el.textContent = Number(to).toLocaleString('id-ID');
                return;
            }
            const obj = { v: from };
            anime({
                targets: obj,
                v: to,
                duration: 850,
                easing: 'easeOutQuart',
                update: () => {
                    el.textContent = Math.round(obj.v).toLocaleString('id-ID');
                },
            });
        }

        function syncAndAnimate(isInitial) {
            document.querySelectorAll('[data-ov-comment-id]').forEach((el) => {
                const id = el.dataset.ovCommentId;
                if (!id) return;
                if (!isInitial && !seenComments.has(id)) {
                    if (typeof anime === 'function') {
                        anime({
                            targets: el,
                            translateY: [-14, 0],
                            opacity: [0, 1],
                            scale: [0.97, 1],
                            duration: 520,
                            easing: 'easeOutBack',
                        });
                    }
                    el.style.borderColor = 'var(--ov-accent-text)';
                    setTimeout(() => { el.style.borderColor = ''; }, 2200);
                }
                seenComments.add(id);
            });

            document.querySelectorAll('[data-ov-id]').forEach((el) => {
                const id = el.dataset.ovId;
                const rank = parseInt(el.dataset.ovRank || '0', 10);
                const votes = parseInt(el.dataset.ovVotes || '0', 10);
                const valEl = el.querySelector('[data-ov-vote-val]');

                if (!isInitial && prevVotes.has(id)) {
                    const oldV = prevVotes.get(id);
                    const oldR = prevRanks.get(id);

                    if (valEl && oldV !== votes) {
                        animateNumber(valEl, oldV, votes);
                    }

                    if (typeof anime === 'function' && oldR && rank !== oldR) {
                        const movedUp = rank < oldR;
                        anime({
                            targets: el,
                            translateY: [movedUp ? 26 : -20, 0],
                            duration: 600,
                            easing: 'easeOutExpo',
                        });
                        if (movedUp) {
                            el.style.borderColor = '#22c55e';
                            setTimeout(() => { el.style.borderColor = ''; }, 2400);
                        }
                    }
                }

                prevRanks.set(id, rank);
                prevVotes.set(id, votes);
            });

            document.querySelectorAll('[data-ov-total-votes]').forEach((el) => {
                const total = parseInt(el.dataset.ovTotalVotes || '0', 10);
                if (!isInitial && prevTotalVotes !== null && prevTotalVotes !== total) {
                    animateNumber(el, prevTotalVotes, total);
                }
                prevTotalVotes = total;
            });
        }

        document.addEventListener('DOMContentLoaded', () => {
            if (typeof anime === 'function') {
                document.querySelectorAll('[data-ov-stagger]').forEach((grup) => {
                    anime({
                        targets: grup.children,
                        translateY: [10, 0],
                        opacity: [0, 1],
                        delay: anime.stagger(50),
                        duration: 480,
                        easing: 'easeOutQuart',
                    });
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
                        delay: 350,
                        easing: 'easeOutQuart',
                        update: () => {
                            el.textContent = obj.v.toLocaleString('id-ID', { minimumFractionDigits: dec, maximumFractionDigits: dec });
                        },
                    });
                });
            }

            syncAndAnimate(true);
            initialized = true;
        });

        document.addEventListener('livewire:init', () => {
            if (typeof Livewire !== 'undefined' && typeof Livewire.hook === 'function') {
                Livewire.hook('commit', ({ succeed }) => {
                    succeed(() => {
                        requestAnimationFrame(() => {
                            if (initialized) syncAndAnimate(false);
                        });
                    });
                });
            }
        });
    })();
</script>

<style>
    @import url('https://fonts.googleapis.com/css2?family=Bricolage+Grotesque:wght@400;500;600;700;800&display=swap');

    .overlay-root {
        --ov-bg: #0f131a;
        --ov-panel: #171c26;
        --ov-panel-alt: #1d2330;
        --ov-ink: #f8fafc;
        --ov-line: #272f3f;
        --ov-muted: #cbd5e1;
        --ov-accent-text: #60a5fa;
        --ov-red: #dc2626;
        --ov-gold: #facc15;
        --ov-silver: #e2e8f0;
        --ov-bronze: #fb923c;
        display: flex;
        flex-direction: column;
        overflow: hidden;
        background: var(--ov-bg);
        color: var(--ov-ink);
        font-family: 'Bricolage Grotesque', ui-sans-serif, system-ui, sans-serif !important;
    }

    .overlay-root h1,
    .overlay-root h2,
    .overlay-root h3,
    .overlay-root h4,
    .overlay-root .font-display,
    .overlay-root .font-sans {
        font-family: 'Bricolage Grotesque', ui-sans-serif, system-ui, sans-serif !important;
        color: var(--ov-ink);
    }

    .overlay-root .ti,
    .overlay-root [class^="ti-"],
    .overlay-root [class*=" ti-"] {
        font-family: "tabler-icons" !important;
    }

    @keyframes marquee { 0% { transform: translateX(0); } 100% { transform: translateX(-50%); } }
    @keyframes beat { 0%, 100% { opacity: 1; } 50% { opacity: .35; } }

    .ov-beat { animation: beat 1.6s ease-in-out infinite; }
    .ov-num { font-variant-numeric: tabular-nums; }
    .ov-flip-wrap { perspective: 900px; }
    .ov-flip-in { animation: ovFlipIn 0.55s cubic-bezier(0.22, 1, 0.36, 1) both; transform-origin: center bottom; }
    @keyframes ovFlipIn {
        0% { opacity: 0; transform: rotateX(-75deg) translateY(6px); }
        100% { opacity: 1; transform: rotateX(0deg) translateY(0); }
    }
    .ov-stage-in { animation: ovStageIn 0.6s cubic-bezier(0.16, 1, 0.3, 1) both; position: relative; overflow: hidden; }
    @keyframes ovStageIn {
        0% { opacity: 0; transform: translateX(-28px) scale(0.97); }
        100% { opacity: 1; transform: translateX(0) scale(1); }
    }
    .ov-stage-in::after {
        content: '';
        position: absolute;
        inset: 0;
        background: linear-gradient(105deg, transparent 35%, rgba(255, 255, 255, 0.08) 50%, transparent 65%);
        transform: translateX(-100%);
        animation: ovSweep 1.2s ease-out 0.15s 1;
        pointer-events: none;
    }
    @keyframes ovSweep {
        100% { transform: translateX(120%); }
    }
    .ov-kicker {
        text-transform: uppercase;
        letter-spacing: 0.16em;
        font-weight: 700;
        font-size: 11px;
    }

    .ov-panel {
        background: var(--ov-panel);
        border: 1px solid var(--ov-line);
        border-radius: 12px;
    }

    /* Header */
    .ov-header {
        height: 76px;
        background: var(--ov-panel);
        border-bottom: 1px solid var(--ov-line);
        padding: 0 36px;
        display: flex;
        align-items: center;
        gap: 18px;
        flex-shrink: 0;
    }

    .ov-logo {
        width: 46px;
        height: 46px;
        border-radius: 10px;
        border: 1px solid var(--ov-line);
        background: var(--ov-panel-alt);
        object-fit: cover;
        display: flex;
        align-items: center;
        justify-content: center;
        flex-shrink: 0;
    }

    .ov-live-pill {
        background: var(--ov-red);
        color: #fff;
        padding: 7px 15px;
        border-radius: 8px;
        font-size: 12px;
        font-weight: 800;
        letter-spacing: 0.14em;
        display: flex;
        align-items: center;
        gap: 8px;
        flex-shrink: 0;
    }

    .ov-clock {
        text-align: right;
        border-left: 1px solid var(--ov-line);
        padding-left: 20px;
        flex-shrink: 0;
    }

    /* Panel header / footer */
    .ov-panel-head {
        padding: 15px 18px;
        border-bottom: 1px solid var(--ov-line);
        display: flex;
        align-items: center;
        justify-content: space-between;
        flex-shrink: 0;
    }

    .ov-panel-foot {
        padding: 13px 18px;
        border-top: 1px solid var(--ov-line);
        background: var(--ov-panel-alt);
        display: flex;
        justify-content: space-between;
        align-items: center;
        flex-shrink: 0;
    }

    /* Leaderboard rows */
    .ov-lb-row {
        display: flex;
        align-items: center;
        gap: 12px;
        padding: 11px 14px;
        border: 1px solid var(--ov-line);
        border-radius: 10px;
        background: var(--ov-panel-alt);
        transition: background-color 0.4s ease, border-color 0.4s ease;
    }

    .ov-rank-badge {
        width: 32px;
        height: 32px;
        border-radius: 8px;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        font-weight: 800;
        font-size: 13px;
        flex-shrink: 0;
        border: 1px solid var(--ov-line);
        background: var(--ov-panel);
        color: var(--ov-muted);
    }

    /* Comments */
    .ov-comment-card {
        display: flex;
        align-items: flex-start;
        gap: 10px;
        padding: 12px;
        border-radius: 10px;
        background: var(--ov-panel-alt);
        border: 1px solid var(--ov-line);
    }

    .ov-avatar-init {
        width: 32px;
        height: 32px;
        border-radius: 8px;
        background: var(--color-primary);
        color: #fff;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 12px;
        font-weight: 800;
        flex-shrink: 0;
    }

    .ov-vote-pill {
        background: var(--ov-red);
        color: #fff;
        font-size: 11px;
        font-weight: 800;
        padding: 2px 7px;
        border-radius: 6px;
        flex-shrink: 0;
    }

    /* Chroma corner marks */
    .ov-chroma-corner {
        position: absolute;
        width: 40px;
        height: 40px;
        border-color: rgba(255, 255, 255, 0.85);
        border-style: solid;
        border-width: 0;
        pointer-events: none;
    }

    /* Footer */
    .ov-footer {
        height: 32px;
        background: var(--ov-panel);
        border-top: 1px solid var(--ov-line);
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 11px;
        color: var(--ov-muted);
        flex-shrink: 0;
    }

    .leaderboard-scroll::-webkit-scrollbar { width: 4px; }
    .leaderboard-scroll::-webkit-scrollbar-track { background: transparent; }
    .leaderboard-scroll::-webkit-scrollbar-thumb { background: rgba(241,245,249,.18); border-radius: 8px; }
</style>

    {{-- ============================================================ --}}
    {{-- SHARED HEADER --}}
    {{-- ============================================================ --}}
    <header class="ov-header">
        @if($eventner->logo_event)
            <img src="{{ asset('storage/' . $eventner->logo_event) }}" class="ov-logo" alt="Logo">
        @else
            <span class="ov-logo" style="color: var(--ov-ink);">
                <i class="ti ti-calendar-event" style="font-size: 20px;"></i>
            </span>
        @endif

        <div style="flex: 1; min-width: 0;">
            <div style="display: flex; align-items: center; gap: 8px;">
                <span style="font-size: 11px; font-weight: 700; text-transform: uppercase; letter-spacing: 0.16em; color: var(--ov-accent-text);">Live Streaming</span>
                @if($eventner->diselenggarakan_oleh)
                    <span style="font-size: 11px; color: var(--ov-muted);">• {{ \Illuminate\Support\Str::limit($eventner->diselenggarakan_oleh, 40) }}</span>
                @endif
            </div>
            <h1 style="font-size: 21px; font-weight: 800; line-height: 1.2; color: var(--ov-ink); white-space: nowrap; overflow: hidden; text-overflow: ellipsis;">
                {{ $eventner->nama_event }}
            </h1>
            @if($eventner->venue || $eventner->tanggal)
                <div style="font-size: 12px; color: var(--ov-muted); margin-top: 2px; display: flex; align-items: center; gap: 14px; white-space: nowrap; overflow: hidden; text-overflow: ellipsis;">
                    @if($eventner->venue)
                        <span style="display: inline-flex; align-items: center; gap: 4px;"><i class="ti ti-map-pin" style="color: var(--ov-accent-text);"></i>{{ \Illuminate\Support\Str::limit($eventner->venue, 50) }}</span>
                    @endif
                    @if($eventner->tanggal)
                        <span style="display: inline-flex; align-items: center; gap: 4px;"><i class="ti ti-calendar" style="color: var(--ov-accent-text);"></i>{{ \Carbon\Carbon::parse($eventner->tanggal)->translatedFormat('d F Y') }}</span>
                    @endif
                </div>
            @endif
        </div>

        <div class="ov-live-pill">
            <span class="ov-beat" style="width: 8px; height: 8px; background: #fff; border-radius: 999px;"></span>
            LIVE
        </div>

        <div class="ov-clock">
            <div class="ov-num" style="font-size: 25px; font-weight: 800; line-height: 1; color: var(--ov-ink);" x-text="time"></div>
            <div style="font-size: 11px; color: var(--ov-muted); margin-top: 4px;" x-text="date"></div>
        </div>
    </header>

    {{-- ============================================================ --}}
    {{-- GREENSCREEN MODE --}}
    {{-- ============================================================ --}}
    @if($mode === 'greenscreen')
        <main style="flex: 1; background: #00FF00; position: relative; overflow: hidden; display: flex; align-items: center; justify-content: center;" wire:poll.3s="refreshVoteData">
            <div class="ov-chroma-corner" style="top: 20px; left: 20px; border-top-width: 3px; border-left-width: 3px;"></div>
            <div class="ov-chroma-corner" style="top: 20px; right: 20px; border-top-width: 3px; border-right-width: 3px;"></div>
            <div class="ov-chroma-corner" style="bottom: 20px; left: 20px; border-bottom-width: 3px; border-left-width: 3px;"></div>
            <div class="ov-chroma-corner" style="bottom: 20px; right: 20px; border-bottom-width: 3px; border-right-width: 3px;"></div>
            <div style="background: rgba(0, 0, 0, 0.4); color: #fff; padding: 14px 26px; border-radius: 10px; border: 1px solid rgba(255, 255, 255, 0.25); display: flex; align-items: center; gap: 10px;">
                <i class="ti ti-camera" style="font-size: 18px;"></i>
                <span class="ov-kicker" style="font-size: 12px;">Chroma Key</span>
            </div>

            {{-- Floating Bottom-Left: Kontingen Sedang Tampil / Sedang Istirahat --}}
            @if($stageStatus === 'performing' && $activeRegistration)
                <div class="ov-panel ov-stage-in"
                     wire:key="gs-stage-{{ $activeRegistration->id }}"
                     style="position: absolute; bottom: 28px; left: 32px; z-index: 20; padding: 12px 18px; display: flex; align-items: center; gap: 14px; max-width: 480px; box-shadow: 0 12px 32px rgba(0, 0, 0, 0.45);">
                    @if($activeRegistration->logo_sekolah)
                        <img src="{{ asset('storage/' . $activeRegistration->logo_sekolah) }}" alt="Logo" style="width: 48px; height: 48px; border-radius: 10px; object-fit: cover; border: 1px solid var(--ov-line); flex-shrink: 0;">
                    @else
                        <span style="width: 48px; height: 48px; border-radius: 10px; background: var(--ov-panel-alt); border: 1px solid var(--ov-line); color: var(--ov-accent-text); display: flex; align-items: center; justify-content: center; flex-shrink: 0;">
                            <i class="ti ti-school" style="font-size: 22px;"></i>
                        </span>
                    @endif
                    <div style="flex: 1; min-width: 0;">
                        <div style="display: flex; align-items: center; gap: 8px;">
                            <span style="display: inline-flex; align-items: center; gap: 5px; background: var(--color-primary); color: #fff; font-size: 9px; font-weight: 800; padding: 2px 8px; border-radius: 6px; letter-spacing: 0.12em; text-transform: uppercase;">
                                <span class="ov-beat" style="width: 6px; height: 6px; border-radius: 999px; background: #fff;"></span>
                                Sedang Tampil
                            </span>
                            @if($activeRegistration->competitionCategory)
                                <span style="font-size: 11px; font-weight: 600; color: var(--ov-accent-text); white-space: nowrap; overflow: hidden; text-overflow: ellipsis;">
                                    {{ $activeRegistration->competitionCategory->name }}
                                </span>
                            @endif
                        </div>
                        <div style="font-size: 16px; font-weight: 800; color: var(--ov-ink); margin-top: 4px; white-space: nowrap; overflow: hidden; text-overflow: ellipsis;">
                            {{ $activeRegistration->display_name ?? $activeRegistration->nama_sekolah }}
                        </div>
                    </div>
                    <div style="text-align: right; border-left: 1px solid var(--ov-line); padding-left: 14px; flex-shrink: 0;">
                        <div class="ov-num" style="font-size: 18px; font-weight: 800; color: var(--ov-gold); line-height: 1;">{{ number_format($activeRegistration->total_votes ?? 0, 0, ',', '.') }}</div>
                        <div class="ov-kicker" style="font-size: 9px; color: var(--ov-muted); margin-top: 3px;">Suara</div>
                    </div>
                </div>
            @elseif($stageStatus === 'break')
                <div class="ov-panel ov-stage-in"
                     wire:key="gs-break-{{ md5($stageBreakLabel) }}"
                     style="position: absolute; bottom: 28px; left: 32px; z-index: 20; padding: 14px 20px; display: flex; align-items: center; gap: 14px; max-width: 500px; border-color: rgba(250, 204, 21, 0.45); box-shadow: 0 12px 32px rgba(0, 0, 0, 0.45);">
                    <span style="width: 44px; height: 44px; border-radius: 10px; background: rgba(250, 204, 21, 0.16); color: var(--ov-gold); display: flex; align-items: center; justify-content: center; flex-shrink: 0;">
                        <i class="ti ti-coffee ov-beat" style="font-size: 22px;"></i>
                    </span>
                    <div style="min-width: 0;">
                        <div class="ov-kicker" style="color: var(--ov-gold); font-size: 10px;">Sedang Istirahat</div>
                        <div style="font-size: 15px; font-weight: 800; color: var(--ov-ink); margin-top: 2px;">{{ $stageBreakLabel }}</div>
                    </div>
                </div>
            @endif

            {{-- Floating Bottom-Right: Compact Flip Comment above QR Vote --}}
            @php
                $gsComments = array_map(fn($c) => [
                    'id' => $c['id'] ?? null,
                    'n' => $c['voter_name'] ?? 'Anonim',
                    't' => $c['comment'] ?? '',
                    'v' => (int) ($c['votes_earned'] ?? 0),
                ], array_slice($overlayComments ?? [], 0, 15));
            @endphp
            <div style="position: absolute; bottom: 28px; right: 32px; display: flex; flex-direction: column; align-items: flex-end; gap: 10px; z-index: 20;">
                @if(count($gsComments) > 0)
                    <div class="ov-panel ov-flip-wrap"
                         wire:ignore
                         style="width: 260px; padding: 10px 14px; box-shadow: 0 10px 28px rgba(0, 0, 0, 0.45);"
                         x-data="cFade({{ json_encode($gsComments) }}, 9000)"
                         x-init="init()">
                        <template x-for="(c, i) in items" :key="c.id || i">
                            <div x-show="idx === i" class="ov-flip-in">
                                <div style="display: flex; align-items: center; justify-content: space-between; gap: 8px;">
                                    <strong style="font-size: 12px; color: var(--ov-ink); white-space: nowrap; overflow: hidden; text-overflow: ellipsis;" x-text="c.n"></strong>
                                    <span class="ov-vote-pill ov-num" style="font-size: 10px; padding: 1px 6px;" x-text="'+' + Number(c.v).toLocaleString('id-ID')"></span>
                                </div>
                                <p style="font-size: 11px; color: var(--ov-muted); margin-top: 4px; line-height: 1.35; display: -webkit-box; -webkit-line-clamp: 2; -webkit-box-orient: vertical; overflow: hidden;" x-text="'“' + c.t + '”'"></p>
                            </div>
                        </template>
                    </div>
                @endif

                @if($voteQrUri)
                    <div class="ov-panel" style="width: 260px; padding: 10px 14px; display: flex; align-items: center; gap: 12px; box-shadow: 0 10px 28px rgba(0, 0, 0, 0.45);">
                        <div style="background: #ffffff; padding: 4px; border-radius: 8px; flex-shrink: 0;">
                            <img src="{{ $voteQrUri }}" alt="QR Vote" style="width: 64px; height: 64px; display: block;">
                        </div>
                        <div style="min-width: 0;">
                            <div class="ov-kicker" style="color: var(--ov-accent-text); font-size: 10px;">Scan Vote</div>
                            <div style="font-size: 13px; font-weight: 800; color: var(--ov-ink); margin-top: 2px;">Dukung Tim</div>
                            <div style="font-size: 10px; color: var(--ov-muted); margin-top: 2px; white-space: nowrap; overflow: hidden; text-overflow: ellipsis;">{{ parse_url($voteUrl, PHP_URL_HOST) }}</div>
                        </div>
                    </div>
                @endif
            </div>
        </main>

    {{-- ============================================================ --}}
    {{-- COMMENTS MODE --}}
    {{-- ============================================================ --}}
    @elseif($mode === 'comments')
        <main style="flex: 1; display: flex; gap: 24px; padding: 28px 48px; overflow: hidden; background: var(--ov-bg);" wire:poll.3s="refreshVoteData">
            @php
                $comsAllC = $overlayComments ?? [];
                $featuredCom = $vipSpotlight ?? null;
                $gridComs = array_slice($comsAllC, 0, 10);
            @endphp

            {{-- LEFT: 2-Column Live Comments Grid --}}
            <div class="ov-panel" style="flex: 1; display: flex; flex-direction: column; overflow: hidden; min-width: 0;">
                <div class="ov-panel-head" style="padding: 18px 24px;">
                    <div style="display: flex; align-items: center; gap: 12px;">
                        <span style="width: 36px; height: 36px; border-radius: 10px; background: var(--color-primary); color: #fff; display: flex; align-items: center; justify-content: center;">
                            <i class="ti ti-message-circle" style="font-size: 18px;"></i>
                        </span>
                        <div>
                            <div style="font-size: 17px; font-weight: 800; color: var(--ov-ink);">Dukungan Penonton</div>
                            <div style="font-size: 12px; color: var(--ov-muted);">Komentar &amp; vote terbaru secara real-time</div>
                        </div>
                    </div>
                    <span class="ov-vote-pill ov-num" style="padding: 4px 12px; font-size: 12px;">{{ count($comsAllC) }} Pesan</span>
                </div>

                <div class="leaderboard-scroll" style="flex: 1; padding: 20px 24px; overflow-y: auto; display: grid; grid-template-columns: 1fr 1fr; gap: 14px; align-content: start;" data-ov-stagger>
                    @forelse($gridComs as $c)
                        @php
                            $initial = strtoupper(mb_substr(trim($c['voter_name'] ?? '?'), 0, 1));
                            $targetName = $c['registration']['display_name'] ?? ($c['registration']['nama_sekolah'] ?? null);
                        @endphp
                        <div class="ov-comment-card" wire:key="com-comments-{{ $c['id'] ?? $loop->index }}" data-ov-comment-id="{{ $c['id'] ?? $loop->index }}" style="padding: 16px 18px;">
                            <span class="ov-avatar-init ov-num" style="width: 40px; height: 40px; font-size: 14px;">{{ $initial }}</span>
                            <div style="flex: 1; min-width: 0;">
                                <div style="display: flex; align-items: center; justify-content: space-between; gap: 8px;">
                                    <strong style="font-size: 15px; color: var(--ov-ink); white-space: nowrap; overflow: hidden; text-overflow: ellipsis;">{{ $c['voter_name'] }}</strong>
                                    <span class="ov-vote-pill ov-num">+{{ number_format($c['votes_earned'] ?? 0, 0, ',', '.') }}</span>
                                </div>
                                @if($targetName)
                                    <div style="font-size: 11px; font-weight: 700; color: var(--ov-accent-text); margin-top: 2px; white-space: nowrap; overflow: hidden; text-overflow: ellipsis;">
                                        Untuk: {{ $targetName }}
                                    </div>
                                @endif
                                <p style="font-size: 14px; color: var(--ov-muted); margin-top: 6px; line-height: 1.45;">"{{ $c['comment'] }}"</p>
                            </div>
                        </div>
                    @empty
                        <div style="grid-column: span 2; display: flex; align-items: center; justify-content: center; padding: 80px 0;">
                            <p style="font-size: 16px; font-style: italic; color: var(--ov-muted);">Belum ada komentar dukungan masuk</p>
                        </div>
                    @endforelse
                </div>
            </div>

            {{-- RIGHT: Spotlight + Stats + QR Vote --}}
            <aside style="width: 440px; flex-shrink: 0; display: flex; flex-direction: column; gap: 18px;">
                {{-- Spotlight Terbaru (> 50 Vote + Fan Cam) --}}
                <div class="ov-panel" style="flex: 1; display: flex; flex-direction: column; overflow: hidden; background: rgba(var(--color-primary-rgb), 0.1); border-color: var(--ov-accent-text);">
                    <div class="ov-panel-head" style="border-color: rgba(255,255,255,0.1);">
                        <span class="ov-kicker" style="color: var(--ov-accent-text);">Sorotan Utama (&gt;50 Vote)</span>
                        <span class="ov-vote-pill">VIP</span>
                    </div>
                    <div style="flex: 1; padding: 22px; display: flex; flex-direction: column; justify-content: center;">
                        @if($featuredCom)
                            @php
                                $fInit = strtoupper(mb_substr(trim($featuredCom['voter_name'] ?? '?'), 0, 1));
                                $fTarget = $featuredCom['registration']['display_name'] ?? ($featuredCom['registration']['nama_sekolah'] ?? null);
                                $fPhoto = !empty($featuredCom['photo_path']) && empty($featuredCom['photo_hidden']) ? asset('storage/' . $featuredCom['photo_path']) : null;
                            @endphp
                            <div style="display: flex; align-items: center; gap: 14px; margin-bottom: 14px;">
                                @if($fPhoto)
                                    <img src="{{ $fPhoto }}" alt="Fan Cam" style="width: 96px; height: 96px; border-radius: 12px; object-fit: cover; border: 2px solid var(--ov-gold); flex-shrink: 0;">
                                @else
                                    <span class="ov-avatar-init ov-num" style="width: 50px; height: 50px; font-size: 18px;">{{ $fInit }}</span>
                                @endif
                                <div style="flex: 1; min-width: 0;">
                                    <div style="font-size: 18px; font-weight: 800; color: var(--ov-ink); white-space: nowrap; overflow: hidden; text-overflow: ellipsis;">{{ $featuredCom['voter_name'] }}</div>
                                    @if($fTarget)
                                        <div style="font-size: 12px; font-weight: 700; color: var(--ov-accent-text); margin-top: 2px;">{{ $fTarget }}</div>
                                    @endif
                                    <span class="ov-vote-pill ov-num" style="display: inline-block; font-size: 13px; padding: 4px 10px; margin-top: 6px;">+{{ number_format($featuredCom['votes_earned'] ?? 0, 0, ',', '.') }} Vote</span>
                                </div>
                            </div>
                            @if(!empty($featuredCom['comment']))
                                <p style="font-size: 18px; font-weight: 600; color: var(--ov-ink); line-height: 1.4;">"{{ $featuredCom['comment'] }}"</p>
                            @endif
                        @else
                            <p style="font-size: 15px; font-style: italic; color: var(--ov-muted); line-height: 1.5;">Kirim lebih dari 50 vote untuk tampil di Sorotan Utama &amp; Fan Cam!</p>
                        @endif
                    </div>
                </div>

                {{-- Statistik --}}
                <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 14px;">
                    <div class="ov-panel" style="padding: 18px; text-align: center;">
                        <div class="ov-num" data-ov-total-votes="{{ (int) $totalVoteCount }}" style="font-size: 28px; font-weight: 800; color: var(--ov-ink);">{{ number_format($totalVoteCount, 0, ',', '.') }}</div>
                        <div class="ov-kicker" style="color: var(--ov-muted); font-size: 10px; margin-top: 4px;">Total Suara</div>
                    </div>
                    <div class="ov-panel" style="padding: 18px; text-align: center;">
                        <div class="ov-num" style="font-size: 28px; font-weight: 800; color: var(--ov-accent-text);">{{ count($comsAllC) }}</div>
                        <div class="ov-kicker" style="color: var(--ov-muted); font-size: 10px; margin-top: 4px;">Komentar Aktif</div>
                    </div>
                </div>

                {{-- QR Vote --}}
                @if($voteQrUri)
                    <div class="ov-panel" style="padding: 20px; display: flex; align-items: center; gap: 18px;">
                        <div style="background: #ffffff; padding: 8px; border-radius: 10px; flex-shrink: 0;">
                            <img src="{{ $voteQrUri }}" alt="QR Vote" style="width: 112px; height: 112px; display: block;">
                        </div>
                        <div style="min-width: 0;">
                            <div class="ov-kicker" style="color: var(--ov-accent-text); font-size: 11px;">Scan untuk Vote</div>
                            <div style="font-size: 16px; font-weight: 800; color: var(--ov-ink); margin-top: 4px; line-height: 1.25;">Kirim Pesan &amp; Dukunganmu</div>
                            <div style="font-size: 12px; color: var(--ov-muted); margin-top: 6px; word-break: break-all;">{{ parse_url($voteUrl, PHP_URL_HOST) }}</div>
                        </div>
                    </div>
                @endif
            </aside>
        </main>

    {{-- ============================================================ --}}
    {{-- CATEGORY MODE --}}
    {{-- ============================================================ --}}
    @elseif($mode === 'category')
        <main style="flex: 1; padding: 30px 56px; display: flex; flex-direction: column; gap: 22px; overflow: hidden; background: var(--ov-bg);" wire:poll.3s="refreshVoteData">

            <div style="display: flex; align-items: center; gap: 20px; flex-shrink: 0;">
                <span style="width: 56px; height: 56px; border-radius: 10px; background: var(--color-primary); color: #fff; display: flex; align-items: center; justify-content: center; font-size: 24px; flex-shrink: 0;">
                    <i class="ti ti-award"></i>
                </span>
                <div style="flex: 1; min-width: 0;">
                    <div class="ov-kicker" style="color: var(--ov-accent-text);">Klasemen Vote Kategori</div>
                    <h1 style="font-size: 28px; font-weight: 800; margin-top: 2px; color: var(--ov-ink); white-space: nowrap; overflow: hidden; text-overflow: ellipsis;">
                        {{ $selectedCategory?->parent ? $selectedCategory->parent->name . ' / ' : '' }}{{ $selectedCategory?->name ?? 'Kategori' }}
                    </h1>
                </div>
                <div style="text-align: right; flex-shrink: 0;">
                    <div class="ov-num" style="font-size: 36px; font-weight: 800; line-height: 1; color: var(--ov-ink);" data-ov-count="{{ $totalVoteCount }}">{{ number_format($totalVoteCount, 0, ',', '.') }}</div>
                    <div class="ov-kicker" style="color: var(--ov-muted); margin-top: 4px; font-size: 10px;">Total Vote</div>
                </div>
            </div>

            <div style="flex: 1; display: flex; gap: 24px; overflow: hidden; min-height: 0;" data-ov-stagger>
                <div class="ov-panel" style="flex: 1; display: flex; flex-direction: column; overflow: hidden;">
                    <div class="ov-panel-head">
                        <span class="ov-kicker" style="color: var(--ov-ink);">Peringkat Kategori</span>
                        <span style="background: var(--color-primary); color: #fff; font-size: 10px; font-weight: 800; padding: 4px 10px; border-radius: 6px;">TOP {{ min(count($topVoteData), 10) }}</span>
                    </div>
                    @php $topCat = array_slice($topVoteData, 0, 10); @endphp
                    <div class="leaderboard-scroll" style="flex: 1; overflow-y: auto; padding: 16px 24px; display: flex; flex-direction: column; gap: 12px;">
                        @forelse($topCat as $i => $reg)
                            @php
                                $rank = $i + 1;
                                $votes = $reg['total_votes'] ?? 0;
                                $medalBg = $rank === 1 ? 'var(--ov-gold)' : ($rank === 2 ? 'var(--ov-silver)' : ($rank === 3 ? 'var(--ov-bronze)' : null));
                                $medalText = $rank <= 2 ? '#111827' : '#ffffff';
                            @endphp
                            <div class="ov-lb-row"
                                 wire:key="lb-cat-{{ $reg['id'] }}"
                                 data-ov-id="{{ $reg['id'] }}"
                                 data-ov-rank="{{ $rank }}"
                                 data-ov-votes="{{ (int) $votes }}"
                                 style="{{ $rank === 1 ? 'background: rgba(var(--color-primary-rgb), 0.14); border-color: var(--ov-accent-text);' : '' }}">
                                <span class="ov-rank-badge ov-num"
                                      style="{{ $medalBg ? 'background: ' . $medalBg . '; color: ' . $medalText . '; border-color: ' . $medalBg . ';' : '' }}">
                                    {{ $rank }}
                                </span>
                                @if($reg['logo_sekolah'])
                                    <img src="{{ asset('storage/' . $reg['logo_sekolah']) }}" style="width: 36px; height: 36px; border-radius: 8px; object-fit: cover; border: 1px solid var(--ov-line); flex-shrink: 0;">
                                @else
                                    <span style="width: 36px; height: 36px; border-radius: 8px; background: var(--ov-panel); border: 1px solid var(--ov-line); color: var(--ov-muted); display: flex; align-items: center; justify-content: center; flex-shrink: 0;"><i class="ti ti-school"></i></span>
                                @endif
                                <span style="flex: 1; font-size: 14px; font-weight: 700; color: var(--ov-ink); white-space: nowrap; overflow: hidden; text-overflow: ellipsis;">{{ $reg['display_name'] ?? $reg['nama_sekolah'] }}</span>
                                <span class="ov-num" data-ov-vote-val style="font-size: 18px; font-weight: 800; color: {{ $medalBg ?? 'var(--ov-accent-text)' }}; flex-shrink: 0;">{{ number_format($votes, 0, ',', '.') }}</span>
                            </div>
                        @empty
                            <div style="flex: 1; display: flex; align-items: center; justify-content: center; padding: 48px 0;">
                                <p style="font-size: 14px; color: var(--ov-muted);">Belum ada vote di kategori ini</p>
                            </div>
                        @endforelse
                    </div>
                </div>

                <div class="ov-panel" style="width: 400px; flex-shrink: 0; display: flex; flex-direction: column; overflow: hidden;">
                    <div class="ov-panel-head">
                        <span class="ov-kicker" style="color: var(--ov-ink);">Dukungan Kategori</span>
                    </div>
                    @php $comsCat = array_slice($overlayComments ?? [], 0, 10); @endphp
                    <div class="leaderboard-scroll" style="flex: 1; overflow-y: auto; padding: 16px; display: flex; flex-direction: column; gap: 12px;">
                        @forelse($comsCat as $c)
                            @php $initial = strtoupper(mb_substr(trim($c['voter_name'] ?? '?'), 0, 1)); @endphp
                            <div class="ov-comment-card" wire:key="com-cat-{{ $c['id'] ?? $loop->index }}" data-ov-comment-id="{{ $c['id'] ?? $loop->index }}">
                                <span class="ov-avatar-init ov-num">{{ $initial }}</span>
                                <div style="flex: 1; min-width: 0;">
                                    <div style="display: flex; justify-content: space-between; align-items: center; gap: 8px;">
                                        <strong style="font-size: 13px; color: var(--ov-ink); white-space: nowrap; overflow: hidden; text-overflow: ellipsis;">{{ $c['voter_name'] }}</strong>
                                        <span class="ov-vote-pill ov-num">+{{ number_format($c['votes_earned'] ?? 0, 0, ',', '.') }}</span>
                                    </div>
                                    <p style="font-size: 12px; color: var(--ov-muted); margin-top: 4px; line-height: 1.4;">"{{ $c['comment'] }}"</p>
                                </div>
                            </div>
                    @empty
                            <div style="flex: 1; display: flex; align-items: center; justify-content: center; padding: 48px 0;">
                                <p style="font-size: 12px; color: var(--ov-muted);">Belum ada komentar</p>
                            </div>
                        @endforelse
                    </div>
                    @if($voteQrUri)
                        <div class="ov-panel-foot" style="gap: 12px; justify-content: flex-start;">
                            <div style="background: #ffffff; padding: 5px; border-radius: 8px; flex-shrink: 0;">
                                <img src="{{ $voteQrUri }}" alt="QR Vote" style="width: 64px; height: 64px; display: block;">
                            </div>
                            <div style="min-width: 0;">
                                <div class="ov-kicker" style="color: var(--ov-accent-text); font-size: 10px;">Scan untuk Vote</div>
                                <div style="font-size: 12px; font-weight: 700; color: var(--ov-ink); margin-top: 2px;">Dukung kategori ini</div>
                                <div style="font-size: 10px; color: var(--ov-muted); white-space: nowrap; overflow: hidden; text-overflow: ellipsis;">{{ parse_url($voteUrl, PHP_URL_HOST) }}</div>
                            </div>
                        </div>
                    @endif
                </div>
            </div>
        </main>

    {{-- ============================================================ --}}
    {{-- CUSTOM MODE --}}
    {{-- ============================================================ --}}
    @elseif($mode === 'custom')
        <main style="flex: 1; display: flex; flex-direction: column; overflow: hidden; background: var(--ov-bg);">
            <div style="flex: 1; display: flex; overflow: hidden;">
                @if($overlaySetting?->show_vote_leaderboard)
                <div style="flex: 1; display: flex; flex-direction: column; padding: 36px; gap: 24px; overflow: hidden;" wire:poll.3s="refreshVoteData">
                    <div style="display: flex; justify-content: center; gap: 20px;" data-ov-stagger>
                        <div class="ov-panel" style="padding: 16px 40px; text-align: center;">
                            <span class="ov-num" style="font-size: 28px; font-weight: 800; display: block; color: var(--ov-ink);" data-ov-count="{{ $totalVoteCount }}">{{ number_format($totalVoteCount, 0, ',', '.') }}</span>
                            <span class="ov-kicker" style="color: var(--ov-muted); font-size: 10px;">Total Vote</span>
                        </div>
                        <div class="ov-panel" style="padding: 16px 40px; text-align: center;">
                            <span class="ov-num" style="font-size: 28px; font-weight: 800; display: block; color: var(--ov-ink);" data-ov-count="{{ count($topVoteData) }}">{{ count($topVoteData) }}</span>
                            <span class="ov-kicker" style="color: var(--ov-muted); font-size: 10px;">Kontingen</span>
                        </div>
                    </div>

                    @if(count($topVoteData) > 0)
                        <div style="display: flex; justify-content: center; align-items: stretch; gap: 20px; max-width: 840px; width: 100%; margin: 0 auto;" data-ov-stagger>
                            @foreach(array_slice($topVoteData, 0, 3) as $i => $r)
                                @php
                                    $votes = $r['total_votes'] ?? 0;
                                    $rankBadgeBg = $i === 0 ? 'var(--ov-gold)' : ($i === 1 ? 'var(--ov-silver)' : 'var(--ov-bronze)');
                                    $rankBadgeText = $i <= 1 ? '#111827' : '#ffffff';
                                @endphp
                                <div class="ov-panel"
                                     style="flex: 1; {{ $i === 0 ? 'max-width: 300px; border-color: var(--ov-accent-text); background: rgba(var(--color-primary-rgb), 0.14);' : 'max-width: 250px;' }} padding: 24px; text-align: center; display: flex; flex-direction: column; align-items: center; justify-content: center;">
                                    <span class="ov-kicker" style="background: {{ $rankBadgeBg }}; color: {{ $rankBadgeText }}; font-size: 10px; font-weight: 800; padding: 3px 10px; border-radius: 6px; margin-bottom: 14px;">
                                        {{ ['Peringkat 1', 'Peringkat 2', 'Peringkat 3'][$i] }}
                                    </span>
                                    @if($r['logo_sekolah'])
                                        <img src="{{ asset('storage/' . $r['logo_sekolah']) }}" style="width: 64px; height: 64px; border-radius: 999px; object-fit: cover; margin-bottom: 12px; border: 2px solid {{ $i === 0 ? 'var(--ov-gold)' : 'var(--ov-line)' }};">
                                    @else
                                        <span style="width: 64px; height: 64px; border-radius: 999px; display: flex; align-items: center; justify-content: center; margin-bottom: 12px; background: var(--ov-panel-alt); border: 1px solid var(--ov-line); color: var(--ov-muted);"><i class="ti ti-school" style="font-size: 24px;"></i></span>
                                    @endif
                                    <h3 style="font-size: 15px; font-weight: 800; color: var(--ov-ink); margin-bottom: 6px;">{{ $r['display_name'] ?? $r['nama_sekolah'] }}</h3>
                                    <span class="ov-num" style="font-size: 26px; font-weight: 800; color: {{ $i === 0 ? 'var(--ov-gold)' : 'var(--ov-ink)' }};">{{ number_format($votes, 0, ',', '.') }}</span>
                                    <span class="ov-kicker" style="font-size: 9px; color: var(--ov-muted); margin-top: 4px;">suara</span>
                                </div>
                            @endforeach
                        </div>

                        @if(count($topVoteData) > 3)
                        <div class="ov-panel" style="max-width: 840px; width: 100%; margin: 0 auto; padding: 12px 20px; display: flex; flex-direction: column; gap: 10px; overflow-y: auto;">
                            @foreach(array_slice($topVoteData, 3) as $i => $r)
                                <div style="display: flex; justify-content: space-between; align-items: center; font-size: 13px; font-weight: 700;">
                                    <span style="color: var(--ov-ink);">{{ $i + 4 }}. {{ $r['display_name'] ?? $r['nama_sekolah'] }}</span>
                                    <span class="ov-num" style="color: var(--ov-accent-text);">{{ number_format($r['total_votes'] ?? 0, 0, ',', '.') }}</span>
                                </div>
                            @endforeach
                        </div>
                        @endif
                    @else
                        <div style="flex: 1; display: flex; align-items: center; justify-content: center;">
                            <p style="font-size: 14px; color: var(--ov-muted);">Belum ada data vote.</p>
                        </div>
                    @endif
                </div>
                @endif

                @if($overlaySetting?->show_kegiatan)
                <aside style="width: 420px; flex-shrink: 0; border-left: 1px solid var(--ov-line); padding: 28px; display: flex; flex-direction: column; gap: 12px; overflow: hidden;">
                    <div class="ov-kicker" style="color: var(--ov-muted); margin-bottom: 6px;">Kegiatan</div>
                    <div class="leaderboard-scroll" style="display: flex; flex-direction: column; gap: 12px; flex: 1; overflow-y: auto;" data-ov-stagger>
                        @forelse($categoriesData as $cat)
                            <div class="ov-panel" style="padding: 14px 18px; display: flex; justify-content: space-between; align-items: center;">
                                <span style="font-size: 13px; font-weight: 600; color: var(--ov-ink); white-space: nowrap; overflow: hidden; text-overflow: ellipsis;">{{ $cat->full_name }}</span>
                                <strong class="ov-num" style="color: var(--ov-accent-text); margin-left: 8px;">{{ $cat->registrations_count ?? 0 }}</strong>
                            </div>
                        @empty
                            <p style="font-size: 12px; color: var(--ov-muted);">Belum ada kategori</p>
                        @endforelse
                    </div>
                </aside>
                @endif
            </div>

            @if($overlaySetting?->marquee_text)
            <div style="background: var(--ov-panel-alt); color: var(--ov-ink); border-top: 1px solid var(--ov-line); padding: 10px 24px; font-size: 13px; overflow: hidden; flex-shrink: 0;">
                <div style="white-space: nowrap; animation: marquee 25s linear infinite;">
                    {{ $overlaySetting->marquee_text }} &nbsp;&nbsp;✦&nbsp;&nbsp; {{ $overlaySetting->marquee_text }} &nbsp;&nbsp;✦&nbsp;&nbsp; {{ $overlaySetting->marquee_text }}
                </div>
            </div>
            @endif

            @if(count($overlayComments) > 0)
            <div style="height: 52px; background: var(--ov-panel); border-top: 1px solid var(--ov-line); padding: 0 28px; display: flex; align-items: center; gap: 14px; font-size: 13px; flex-shrink: 0;"
                 x-data="cFade({{ json_encode(array_map(fn($c) => ['n'=>$c['voter_name'],'t'=>$c['comment'],'v'=>$c['votes_earned']??0], $overlayComments)) }})" x-init="init()">
                <span class="ov-kicker" style="color: var(--ov-muted); flex-shrink: 0; font-size: 10px;">• Pesan</span>
                <div style="flex: 1; position: relative; height: 100%; overflow: hidden;">
                    <template x-for="(c,i) in items" :key="i">
                        <div x-show="idx===i"
                             x-transition:enter="transition ease-out duration-500"
                             x-transition:enter-start="opacity-0 translate-y-3"
                             x-transition:enter-end="opacity-100 translate-y-0"
                             x-transition:leave="transition ease-in duration-500"
                             x-transition:leave-start="opacity-100 translate-y-0"
                             x-transition:leave-end="opacity-0 -translate-y-3"
                             style="position: absolute; inset: 0; display: flex; align-items: center; gap: 10px;">
                            <strong style="color: var(--ov-ink); white-space: nowrap;" x-text="c.n"></strong>
                            <span style="color: var(--ov-muted);">:</span>
                            <span style="font-style: italic; flex: 1; color: var(--ov-muted); white-space: nowrap; overflow: hidden; text-overflow: ellipsis;" x-text="'“'+c.t+'”'"></span>
                            <span class="ov-num" style="font-weight: 800; color: var(--ov-accent-text); flex-shrink: 0;" x-text="'♥ '+Number(c.v).toLocaleString('id-ID')"></span>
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
        <main style="flex: 1; padding: 36px 80px; display: flex; flex-direction: column; gap: 26px; overflow: hidden; background: var(--ov-bg);" wire:poll.3s="refreshVoteData">

            <div style="display: flex; justify-content: center; gap: 24px; flex-shrink: 0;" data-ov-stagger>
                <div class="ov-panel" style="padding: 20px 56px; text-align: center;">
                    <div class="ov-num" style="font-size: 36px; font-weight: 800; line-height: 1; color: var(--ov-ink);" data-ov-count="{{ $totalVoteCount }}">{{ number_format($totalVoteCount, 0, ',', '.') }}</div>
                    <div class="ov-kicker" style="color: var(--ov-muted); margin-top: 6px; font-size: 10px;">Total Vote</div>
                </div>
                <div class="ov-panel" style="padding: 20px 56px; text-align: center;">
                    <div class="ov-num" style="font-size: 36px; font-weight: 800; line-height: 1; color: var(--ov-ink);" data-ov-count="{{ count($topVoteData) }}">{{ count($topVoteData) }}</div>
                    <div class="ov-kicker" style="color: var(--ov-muted); margin-top: 6px; font-size: 10px;">Kontingen</div>
                </div>
                <div class="ov-panel" style="padding: 20px 56px; text-align: center;">
                    <div class="ov-num" style="font-size: 36px; font-weight: 800; line-height: 1; color: var(--ov-ink);" data-ov-count="{{ $totalParticipants }}">{{ number_format($totalParticipants) }}</div>
                    <div class="ov-kicker" style="color: var(--ov-muted); margin-top: 6px; font-size: 10px;">Total Peserta</div>
                </div>
                @if($voteQrUri)
                    <div class="ov-panel" style="padding: 12px 24px; display: flex; align-items: center; gap: 14px;">
                        <div style="background: #ffffff; padding: 5px; border-radius: 8px; flex-shrink: 0;">
                            <img src="{{ $voteQrUri }}" alt="QR Vote" style="width: 64px; height: 64px; display: block;">
                        </div>
                        <div style="text-align: left;">
                            <div class="ov-kicker" style="color: var(--ov-accent-text); font-size: 10px;">Scan Vote</div>
                            <div style="font-size: 13px; font-weight: 700; color: var(--ov-ink); margin-top: 2px;">Dukung Kontingen</div>
                            <div style="font-size: 11px; color: var(--ov-muted);">{{ parse_url($voteUrl, PHP_URL_HOST) }}</div>
                        </div>
                    </div>
                @endif
            </div>

            @if(count($topVoteData) > 0)
                <div style="display: flex; justify-content: center; align-items: stretch; gap: 24px; flex-shrink: 0;" data-ov-stagger>
                    @foreach([1, 0, 2] as $posisi)
                        @php
                            $r = $topVoteData[$posisi] ?? null;
                            if (! $r) continue;
                            $badgeBg = $posisi === 0 ? 'var(--ov-gold)' : ($posisi === 1 ? 'var(--ov-silver)' : 'var(--ov-bronze)');
                            $badgeText = $posisi <= 1 ? '#111827' : '#ffffff';
                        @endphp
                        <div class="ov-panel"
                             style="{{ $posisi === 0 ? 'width: 310px; padding: 32px; border-color: var(--ov-accent-text); background: rgba(var(--color-primary-rgb), 0.14);' : 'width: 280px; padding: 28px;' }} text-align: center; display: flex; flex-direction: column; align-items: center; justify-content: center;">
                            <span class="ov-kicker" style="background: {{ $badgeBg }}; color: {{ $badgeText }}; font-size: 11px; font-weight: 800; padding: 4px 12px; border-radius: 6px; margin-bottom: 14px;">
                                {{ $posisi === 0 ? '★ Peringkat 1 ★' : 'Peringkat ' . ($posisi + 1) }}
                            </span>
                            @if($r['logo_sekolah'])
                                <img src="{{ asset('storage/' . $r['logo_sekolah']) }}" style="{{ $posisi === 0 ? 'width: 88px; height: 88px; border: 2px solid var(--ov-gold);' : 'width: 76px; height: 76px; border: 1px solid var(--ov-line);' }} border-radius: 999px; object-fit: cover; margin-bottom: 12px;">
                            @else
                                <span style="{{ $posisi === 0 ? 'width: 88px; height: 88px;' : 'width: 76px; height: 76px;' }} border-radius: 999px; background: var(--ov-panel-alt); border: 1px solid var(--ov-line); display: flex; align-items: center; justify-content: center; color: var(--ov-muted); margin-bottom: 12px;"><i class="ti ti-school" style="font-size: 28px;"></i></span>
                            @endif
                            <h3 style="font-size: {{ $posisi === 0 ? '18px' : '16px' }}; font-weight: 800; color: var(--ov-ink);">{{ $r['display_name'] ?? $r['nama_sekolah'] }}</h3>
                            <div class="ov-num" style="font-size: {{ $posisi === 0 ? '32px' : '28px' }}; font-weight: 800; color: {{ $badgeBg }}; margin-top: 8px;">{{ number_format($r['total_votes'] ?? 0, 0, ',', '.') }}</div>
                        </div>
                    @endforeach
                </div>

                @php $rest = array_slice($topVoteData, 3); @endphp
                @if(count($rest) > 0)
                    <div class="ov-panel leaderboard-scroll" style="flex: 1; max-width: 1200px; width: 100%; margin: 0 auto; padding: 8px 24px; display: flex; flex-direction: column; overflow-y: auto;">
                        @foreach($rest as $i => $reg)
                            <div style="display: flex; align-items: center; gap: 16px; padding: 12px 0; {{ $i > 0 ? 'border-top: 1px solid var(--ov-line);' : '' }}">
                                <span class="ov-rank-badge ov-num">{{ $i + 4 }}</span>
                                @if($reg['logo_sekolah'])
                                    <img src="{{ asset('storage/' . $reg['logo_sekolah']) }}" style="width: 36px; height: 36px; border-radius: 8px; object-fit: cover; border: 1px solid var(--ov-line); flex-shrink: 0;">
                                @else
                                    <span style="width: 36px; height: 36px; border-radius: 8px; background: var(--ov-panel-alt); border: 1px solid var(--ov-line); display: flex; align-items: center; justify-content: center; color: var(--ov-muted); flex-shrink: 0;"><i class="ti ti-school"></i></span>
                                @endif
                                <div style="flex: 1; font-weight: 700; font-size: 15px; color: var(--ov-ink); white-space: nowrap; overflow: hidden; text-overflow: ellipsis;">{{ $reg['display_name'] ?? $reg['nama_sekolah'] }}</div>
                                <div class="ov-num" style="font-size: 18px; font-weight: 800; color: var(--ov-accent-text); flex-shrink: 0;">{{ number_format($reg['total_votes'] ?? 0, 0, ',', '.') }} Vote</div>
                            </div>
                        @endforeach
                    </div>
                @endif
            @else
                <div style="flex: 1; display: flex; align-items: center; justify-content: center;">
                    <div style="text-align: center;">
                        <h3 style="font-size: 20px; font-weight: 700; color: var(--ov-ink); margin-bottom: 8px;">Belum Ada Vote</h3>
                        <p style="font-size: 14px; color: var(--ov-muted);">Data vote akan muncul saat pemilih mulai memberikan dukungan.</p>
                    </div>
                </div>
            @endif
        </main>

    {{-- ============================================================ --}}
    {{-- SPONSOR MODE --}}
    {{-- ============================================================ --}}
    @elseif($mode === 'sponsor')
        <main style="flex: 1; display: flex; flex-direction: column; align-items: center; justify-content: center; padding: 48px 88px; gap: 32px; overflow: hidden; background: var(--ov-bg);">
            <div style="background: var(--ov-panel); border: 1px solid var(--ov-line); border-radius: 999px; padding: 10px 24px; font-size: 12px; font-weight: 800; letter-spacing: 0.2em; text-transform: uppercase; color: var(--ov-ink); display: inline-flex; align-items: center; gap: 8px;">
                <i class="ti ti-star-filled" style="color: var(--ov-gold);"></i>
                Sponsor &amp; Media Partner
            </div>

            @if(count($sponsorLogos) > 0)
                @php
                    $spCount = count($sponsorLogos);
                    $cols = $spCount <= 2 ? $spCount : ($spCount <= 6 ? 3 : 4);
                @endphp
                <div style="display: grid; grid-template-columns: repeat({{ $cols }}, minmax(0, 1fr)); gap: 22px; width: 100%; max-width: 1520px;" data-ov-stagger>
                    @foreach(array_slice($sponsorLogos, 0, 12) as $sp)
                        <div class="ov-panel" style="padding: 26px 24px; display: flex; flex-direction: column; align-items: center; justify-content: center; text-align: center; gap: 14px;">
                            @if(!empty($sp['logo']))
                                <div style="width: 100%; height: 112px; background: #ffffff; border-radius: 10px; padding: 14px; display: flex; align-items: center; justify-content: center;">
                                    <img src="{{ asset('storage/' . $sp['logo']) }}" alt="{{ $sp['name'] }}" style="max-width: 100%; max-height: 100%; object-fit: contain;">
                                </div>
                            @else
                                <div style="width: 100%; height: 112px; background: var(--ov-panel-alt); border: 1px solid var(--ov-line); border-radius: 10px; display: flex; align-items: center; justify-content: center;">
                                    <i class="ti ti-building-store" style="font-size: 36px; color: var(--ov-muted);"></i>
                                </div>
                            @endif
                            <div style="min-width: 0; width: 100%;">
                                <div style="font-size: 17px; font-weight: 800; color: var(--ov-ink); white-space: nowrap; overflow: hidden; text-overflow: ellipsis;">{{ $sp['name'] }}</div>
                                @if(!empty($sp['type']))
                                    <span class="ov-kicker" style="display: inline-block; margin-top: 6px; padding: 3px 10px; border-radius: 6px; font-size: 10px; background: rgba(var(--color-primary-rgb), 0.16); color: var(--ov-accent-text);">{{ $sp['type'] }}</span>
                                @endif
                            </div>
                        </div>
                    @endforeach
                </div>
            @else
                <div class="ov-panel" style="padding: 48px 64px; text-align: center;">
                    <i class="ti ti-star-off" style="font-size: 36px; color: var(--ov-muted); display: block; margin-bottom: 12px;"></i>
                    <h3 style="font-size: 20px; font-weight: 700; color: var(--ov-ink); margin-bottom: 6px;">Belum Ada Sponsor</h3>
                    <p style="font-size: 14px; color: var(--ov-muted);">Tambahkan sponsor atau media partner di menu Sponsor dashboard.</p>
                </div>
            @endif
        </main>

    {{-- ============================================================ --}}
    {{-- KEGIATAN MODE --}}
    {{-- ============================================================ --}}
    @elseif($mode === 'kegiatan')
        <main style="flex: 1; display: flex; flex-direction: column; align-items: center; justify-content: center; padding: 48px 100px; gap: 36px; background: var(--ov-bg);">
            <div style="background: var(--ov-panel); border: 1px solid var(--ov-line); border-radius: 999px; padding: 10px 24px; font-size: 12px; font-weight: 800; letter-spacing: 0.2em; text-transform: uppercase; color: var(--ov-ink);">
                ● Data Kegiatan
            </div>

            @if(count($categoriesData) > 0)
                <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 22px; width: 100%; max-width: 1460px;" data-ov-stagger>
                    @foreach($categoriesData as $cat)
                        <div class="ov-panel" style="padding: 28px 36px; display: flex; justify-content: space-between; align-items: center;">
                            <div style="min-width: 0;">
                                <div style="font-size: 22px; font-weight: 800; color: var(--ov-ink); white-space: nowrap; overflow: hidden; text-overflow: ellipsis;">{{ $cat->full_name }}</div>
                                @if($cat->parent)
                                    <div style="font-size: 13px; color: var(--ov-muted); margin-top: 4px;">{{ $cat->parent->name }}</div>
                                @endif
                            </div>
                            <div style="text-align: right; flex-shrink: 0; margin-left: 16px;">
                                <div class="ov-num" style="font-size: 36px; font-weight: 800; color: var(--ov-accent-text);" data-ov-count="{{ $cat->registrations_count ?? 0 }}">{{ number_format($cat->registrations_count ?? 0) }}</div>
                                <div class="ov-kicker" style="color: var(--ov-muted); font-size: 10px;">Kontingen</div>
                            </div>
                        </div>
                    @endforeach
                </div>

                <div style="background: var(--color-primary); color: #fff; border-radius: 12px; padding: 26px 52px; display: flex; align-items: center; gap: 22px;" data-ov-stagger>
                    <div style="width: 52px; height: 52px; background: rgba(255,255,255,0.16); display: flex; align-items: center; justify-content: center; border-radius: 8px; font-size: 22px;">
                        <i class="ti ti-users"></i>
                    </div>
                    <div>
                        <div class="ov-num" style="font-size: 40px; font-weight: 800; line-height: 1; color: #fff;" data-ov-count="{{ $totalParticipants }}">{{ number_format($totalParticipants) }}</div>
                        <div class="ov-kicker" style="color: rgba(255,255,255,0.8); margin-top: 6px; font-size: 10px;">Total Peserta</div>
                    </div>
                </div>
            @else
                <div style="text-align: center;">
                    <h3 style="font-size: 20px; font-weight: 700; color: var(--ov-ink); margin-bottom: 8px;">Belum Ada Data</h3>
                    <p style="font-size: 14px; color: var(--ov-muted);">Kategori lomba belum tersedia.</p>
                </div>
            @endif
        </main>

    {{-- ============================================================ --}}
    {{-- FULL MODE (default) --}}
    {{-- ============================================================ --}}
    @else
        <main style="flex: 1; display: flex; gap: 16px; padding: 16px; overflow: hidden; background: var(--ov-bg);" wire:poll.3s="refreshVoteData">

            {{-- LEFT: Leaderboard Sidebar --}}
            <aside class="ov-panel" style="width: 320px; flex-shrink: 0; display: flex; flex-direction: column; overflow: hidden;">
                <div class="ov-panel-head">
                    <div>
                        <div style="font-size: 15px; font-weight: 800; color: var(--ov-ink);">Leaderboard</div>
                        <div style="font-size: 11px; color: var(--ov-muted);">
                            {{ $activeCategory ? ($activeCategory->parent ? $activeCategory->parent->name . ' / ' : '') . $activeCategory->name : 'Semua kategori • real-time' }}
                        </div>
                    </div>
                    <span style="background: var(--color-primary); color: #fff; font-size: 10px; font-weight: 800; padding: 4px 8px; border-radius: 6px;">TOP 7</span>
                </div>

                @php $top7 = array_slice($topVoteData, 0, 7); @endphp
                <div class="leaderboard-scroll" style="flex: 1; padding: 12px; display: flex; flex-direction: column; gap: 8px; overflow-y: auto;"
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
                        <div class="ov-lb-row"
                             wire:key="lb-full-{{ $reg['id'] }}"
                             data-ov-id="{{ $reg['id'] }}"
                             data-ov-rank="{{ $rank }}"
                             data-ov-votes="{{ (int) $votes }}"
                             :style="h === {{ $i }}
                                ? 'background: rgba(var(--color-primary-rgb), 0.14); border-color: var(--ov-accent-text);'
                                : '{{ $rank === 1 ? 'background: rgba(var(--color-primary-rgb), 0.14); border-color: var(--ov-accent-text);' : '' }}'">
                            <span class="ov-rank-badge ov-num"
                                  style="{{ $medalBg ? 'background: ' . $medalBg . '; color: ' . $medalText . '; border-color: ' . $medalBg . ';' : '' }}">
                                {{ $rank }}
                            </span>
                            @if($reg['logo_sekolah'])
                                <img src="{{ asset('storage/' . $reg['logo_sekolah']) }}" style="width: 36px; height: 36px; border-radius: 8px; object-fit: cover; border: 1px solid var(--ov-line); flex-shrink: 0;">
                            @else
                                <span style="width: 36px; height: 36px; border-radius: 8px; background: var(--ov-panel); border: 1px solid var(--ov-line); color: var(--ov-muted); display: flex; align-items: center; justify-content: center; flex-shrink: 0;"><i class="ti ti-school"></i></span>
                            @endif
                            <div style="flex: 1; min-width: 0;">
                                <div style="font-size: 13px; font-weight: {{ $rank <= 3 ? '800' : '600' }}; color: var(--ov-ink); white-space: nowrap; overflow: hidden; text-overflow: ellipsis;">{{ $reg['display_name'] ?? $reg['nama_sekolah'] }}</div>
                                @if($medalBg)
                                    <div style="font-size: 10px; font-weight: 700; color: {{ $medalBg }}; text-transform: uppercase;">
                                        {{ $rank === 1 ? 'Juara Sementara' : 'Posisi ' . $rank }}
                                    </div>
                                @endif
                            </div>
                            <div class="ov-num" data-ov-vote-val style="font-size: {{ $rank === 1 ? '15px' : '14px' }}; font-weight: 800; color: {{ $medalBg ?? 'var(--ov-ink)' }}; flex-shrink: 0;">
                                {{ number_format($votes, 0, ',', '.') }}
                            </div>
                        </div>
                    @empty
                        <div style="flex: 1; display: flex; align-items: center; justify-content: center; padding: 48px 0;">
                            <p style="font-size: 12px; color: var(--ov-muted);">Belum ada data</p>
                        </div>
                    @endforelse
                </div>

                @if($voteQrUri)
                    <div style="padding: 12px 16px; border-top: 1px solid var(--ov-line); background: var(--ov-panel-alt); display: flex; align-items: center; gap: 12px; flex-shrink: 0;">
                        <div style="background: #ffffff; padding: 5px; border-radius: 8px; flex-shrink: 0;">
                            <img src="{{ $voteQrUri }}" alt="QR Vote" style="width: 68px; height: 68px; display: block;">
                        </div>
                        <div style="min-width: 0; flex: 1;">
                            <div class="ov-kicker" style="color: var(--ov-accent-text); font-size: 10px;">Scan untuk Vote</div>
                            <div style="font-size: 12px; font-weight: 700; color: var(--ov-ink); margin-top: 2px; line-height: 1.3;">Dukung kontingen favoritmu</div>
                            <div style="font-size: 10px; color: var(--ov-muted); margin-top: 2px; white-space: nowrap; overflow: hidden; text-overflow: ellipsis;">{{ parse_url($voteUrl, PHP_URL_HOST) }}</div>
                        </div>
                    </div>
                @endif

                <div class="ov-panel-foot">
                    <span class="ov-kicker" style="color: var(--ov-muted);">Total Suara</span>
                    <span class="ov-num" data-ov-total-votes="{{ (int) $totalVoteCount }}" style="font-size: 16px; font-weight: 800; color: var(--ov-accent-text);">{{ number_format($totalVoteCount, 0, ',', '.') }}</span>
                </div>
            </aside>

            {{-- CENTER: Chroma Key + Info Strip --}}
            <div style="flex: 1; display: flex; flex-direction: column; gap: 12px; min-width: 0;">
                <div id="ov-chroma" style="flex: 1; background: #00FF00; border-radius: 12px; border: 1px solid var(--ov-line); position: relative; overflow: hidden;">
                    <div class="ov-chroma-corner" style="top: 20px; left: 20px; border-top-width: 3px; border-left-width: 3px;"></div>
                    <div class="ov-chroma-corner" style="top: 20px; right: 20px; border-top-width: 3px; border-right-width: 3px;"></div>
                    <div class="ov-chroma-corner" style="bottom: 20px; left: 20px; border-bottom-width: 3px; border-left-width: 3px;"></div>
                    <div class="ov-chroma-corner" style="bottom: 20px; right: 20px; border-bottom-width: 3px; border-right-width: 3px;"></div>
                    @if($eventner->logo_event)
                        <img src="{{ asset('storage/' . $eventner->logo_event) }}" id="ov-chroma-logo" style="position: absolute; top: 50%; left: 50%; transform: translate(-50%, -50%); width: 80px; height: 80px; opacity: 0.06; border-radius: 12px; object-fit: cover;">
                    @endif
                </div>

                <div class="ov-panel" style="height: 60px; padding: 0 22px; display: flex; align-items: center; justify-content: space-between; flex-shrink: 0;">
                    <div style="display: flex; align-items: center; gap: 12px; min-width: 0;">
                        @if($stageStatus === 'break')
                            <span style="background: var(--ov-gold); color: #111827; font-size: 10px; font-weight: 800; padding: 4px 10px; border-radius: 6px; letter-spacing: 0.1em; text-transform: uppercase; flex-shrink: 0;">Istirahat</span>
                            <span style="font-size: 14px; font-weight: 700; color: var(--ov-ink); white-space: nowrap; overflow: hidden; text-overflow: ellipsis;">{{ $stageBreakLabel }}</span>
                        @elseif($stageStatus === 'performing' && $activeRegistration)
                            <span style="background: var(--color-primary); color: #fff; font-size: 10px; font-weight: 800; padding: 4px 10px; border-radius: 6px; letter-spacing: 0.1em; text-transform: uppercase; flex-shrink: 0;">Sedang Tampil</span>
                            <span style="font-size: 14px; font-weight: 700; color: var(--ov-ink); white-space: nowrap; overflow: hidden; text-overflow: ellipsis;">
                                {{ $activeRegistration->display_name ?? $activeRegistration->nama_sekolah }}
                                @if($activeRegistration->competitionCategory)
                                    <span style="color: var(--ov-muted); font-weight: 600;"> • {{ $activeRegistration->competitionCategory->name }}</span>
                                @endif
                            </span>
                        @else
                            <span style="background: var(--color-primary); color: #fff; font-size: 10px; font-weight: 800; padding: 4px 10px; border-radius: 6px; letter-spacing: 0.1em; text-transform: uppercase; flex-shrink: 0;">Sedang Tampil</span>
                            <span style="font-size: 14px; font-weight: 700; color: var(--ov-ink); white-space: nowrap; overflow: hidden; text-overflow: ellipsis;">
                                {{ $activeCategory ? ($activeCategory->parent ? $activeCategory->parent->name . ' / ' : '') . $activeCategory->name : $eventner->nama_event }}
                            </span>
                        @endif
                    </div>
                    <div style="display: flex; align-items: center; gap: 20px; font-size: 12px; color: var(--ov-muted); flex-shrink: 0;">
                        <span>Kontingen: <strong class="ov-num" style="color: var(--ov-ink);">{{ number_format($activeCategory ? ($activeCategory->registrations_count ?? 0) : $totalParticipants) }}</strong></span>
                        <span>Kategori: <strong class="ov-num" style="color: var(--ov-ink);">{{ $activeCategory ? '1 Aktif' : count($categoriesData ?? []) }}</strong></span>
                    </div>
                </div>
            </div>

            {{-- RIGHT: Comments Panel --}}
            <aside class="ov-panel" style="width: 320px; flex-shrink: 0; display: flex; flex-direction: column; overflow: hidden;">
                <div class="ov-panel-head">
                    <div>
                        <div style="font-size: 15px; font-weight: 800; color: var(--ov-ink);">Dukungan</div>
                        <div style="font-size: 11px; color: var(--ov-muted);">
                            {{ $activeCategory ? $activeCategory->name : 'Komentar & vote terbaru' }}
                        </div>
                    </div>
                    <span class="ov-vote-pill">LIVE</span>
                </div>

                @php $coms3 = array_slice($this->overlayComments ?? [], 0, 5); @endphp
                @if(!empty($vipSpotlight['photo_path']) && empty($vipSpotlight['photo_hidden']))
                    <div style="padding: 12px 14px; border-bottom: 1px solid var(--ov-line); background: rgba(var(--color-primary-rgb), 0.14); display: flex; align-items: center; gap: 12px; flex-shrink: 0;">
                        <img src="{{ asset('storage/' . $vipSpotlight['photo_path']) }}" alt="VIP Fan Cam" style="width: 56px; height: 56px; border-radius: 10px; object-fit: cover; border: 2px solid var(--ov-gold); flex-shrink: 0;">
                        <div style="flex: 1; min-width: 0;">
                            <div style="display: flex; align-items: center; justify-content: space-between; gap: 6px;">
                                <span class="ov-kicker" style="font-size: 9px; color: var(--ov-gold);">★ VIP Fan Cam</span>
                                <span class="ov-vote-pill ov-num" style="font-size: 10px;">+{{ number_format($vipSpotlight['votes_earned'] ?? 0, 0, ',', '.') }}</span>
                            </div>
                            <div style="font-size: 13px; font-weight: 800; color: var(--ov-ink); white-space: nowrap; overflow: hidden; text-overflow: ellipsis;">{{ $vipSpotlight['voter_name'] }}</div>
                            @if(!empty($vipSpotlight['comment']))
                                <div style="font-size: 11px; color: var(--ov-muted); white-space: nowrap; overflow: hidden; text-overflow: ellipsis;">"{{ $vipSpotlight['comment'] }}"</div>
                            @endif
                        </div>
                    </div>
                @endif
                <div class="leaderboard-scroll" style="flex: 1; padding: 12px; display: flex; flex-direction: column; gap: 10px; overflow-y: auto;" data-ov-stagger>
                    @forelse($coms3 as $c)
                        @php $initial = strtoupper(mb_substr(trim($c['voter_name'] ?? '?'), 0, 1)); @endphp
                        <div class="ov-comment-card" wire:key="com-full-{{ $c['id'] ?? $loop->index }}" data-ov-comment-id="{{ $c['id'] ?? $loop->index }}">
                            <span class="ov-avatar-init ov-num">{{ $initial }}</span>
                            <div style="flex: 1; min-width: 0;">
                                <div style="display: flex; justify-content: space-between; align-items: center; gap: 6px;">
                                    <strong style="font-size: 13px; color: var(--ov-ink); white-space: nowrap; overflow: hidden; text-overflow: ellipsis;">{{ $c['voter_name'] }}</strong>
                                    <span class="ov-vote-pill ov-num">+{{ number_format($c['votes_earned'] ?? 0, 0, ',', '.') }}</span>
                                </div>
                                <p style="font-size: 12px; color: var(--ov-muted); margin-top: 4px; line-height: 1.4;">"{{ $c['comment'] }}"</p>
                            </div>
                        </div>
                    @empty
                        <div style="flex: 1; display: flex; align-items: center; justify-content: center; padding: 48px 0;">
                            <p style="font-size: 13px; color: var(--ov-muted);">Belum ada komentar</p>
                        </div>
                    @endforelse
                </div>

                <div class="ov-panel-foot" style="justify-content: center; font-size: 11px; color: var(--ov-muted);">
                    Kirim dukungan melalui halaman vote event
                </div>
            </aside>
        </main>

        {{-- BOTTOM BAR --}}
        <div style="height: 48px; background: var(--ov-panel); border-top: 1px solid var(--ov-line); padding: 0 32px; display: flex; align-items: center; justify-content: space-between; flex-shrink: 0;">
            <div style="display: flex; align-items: center; gap: 10px; min-width: 0; overflow: hidden;">
                <span class="ov-kicker" style="color: var(--ov-muted); flex-shrink: 0;">Kegiatan</span>
                @forelse(collect($categoriesData)->take(4) as $cat)
                    @php $isCatActive = $activeCategory && (int) $activeCategory->id === (int) $cat->id; @endphp
                    <span style="padding: 4px 12px; border-radius: 999px; background: {{ $isCatActive ? 'var(--color-primary)' : 'var(--ov-panel-alt)' }}; border: 1px solid {{ $isCatActive ? 'var(--color-primary)' : 'var(--ov-line)' }}; font-size: 12px; font-weight: 600; color: {{ $isCatActive ? '#ffffff' : 'var(--ov-ink)' }}; white-space: nowrap;">
                        {{ $cat->full_name }} <span style="color: {{ $isCatActive ? 'rgba(255,255,255,0.8)' : 'var(--ov-muted)' }};">({{ $cat->registrations_count ?? 0 }})</span>
                    </span>
                @empty
                    <span style="font-size: 12px; font-style: italic; color: var(--ov-muted);">Belum ada kategori</span>
                @endforelse
            </div>
            <div style="font-size: 12px; color: var(--ov-muted); flex-shrink: 0;">Powered by <strong style="color: var(--ov-accent-text);">{{ app_name() }}</strong></div>
        </div>
    @endif

    {{-- ============================================================ --}}
    {{-- VERTICAL 9:16 MODES (INSTAGRAM LIVE & TIKTOK LIVE — 1080×1920) --}}
    {{-- ============================================================ --}}

    @if($mode === 'vertical-full')
        <main wire:poll.3s="refreshVoteData"
              style="flex: 1; min-height: 100vh; display: flex; flex-direction: column; justify-content: space-between; padding: 20px 18px; background: linear-gradient(180deg, rgba(15,23,42,0.96) 0%, rgba(15,23,42,0.88) 48%, rgba(2,6,23,0.98) 100%); color: var(--ov-ink); gap: 16px;">
            {{-- Header --}}
            <div style="display: flex; flex-direction: column; gap: 10px;">
                <div class="ov-panel" style="padding: 14px 16px; display: flex; align-items: center; justify-content: space-between; gap: 12px;">
                    <div style="display: flex; align-items: center; gap: 12px; min-width: 0;">
                        @if($eventner->logo_event)
                            <img src="{{ asset('storage/' . $eventner->logo_event) }}" alt="Logo" style="width: 44px; height: 44px; border-radius: 10px; object-fit: cover; border: 1px solid var(--ov-line); flex-shrink: 0;">
                        @else
                            <div style="width: 44px; height: 44px; border-radius: 10px; background: var(--color-primary); color: #fff; font-weight: 800; font-size: 16px; display: flex; align-items: center; justify-content: center; flex-shrink: 0;">B</div>
                        @endif
                        <div style="min-width: 0;">
                            <div style="font-size: 16px; font-weight: 800; color: var(--ov-ink); white-space: nowrap; overflow: hidden; text-overflow: ellipsis;">{{ $eventner->nama_event }}</div>
                            <div style="font-size: 12px; font-weight: 600; color: var(--ov-accent-text); white-space: nowrap; overflow: hidden; text-overflow: ellipsis;">
                                {{ $activeCategory ? $activeCategory->full_name : 'Semua Kategori' }}
                            </div>
                        </div>
                    </div>
                    <span style="display: inline-flex; align-items: center; gap: 6px; background: #dc2626; color: #fff; font-size: 11px; font-weight: 800; padding: 5px 10px; border-radius: 999px; letter-spacing: 0.08em; flex-shrink: 0;">
                        <span class="ov-beat" style="width: 7px; height: 7px; border-radius: 999px; background: #fff;"></span> LIVE
                    </span>
                </div>

                @if($stageStatus === 'performing' && $activeRegistration)
                    <div class="ov-panel ov-stage-in" wire:key="vf-stage-{{ $activeRegistration->id }}" style="padding: 12px 16px; border-left: 4px solid var(--color-secondary); display: flex; align-items: center; justify-content: space-between; gap: 12px;">
                        <div style="min-width: 0;">
                            <div class="ov-kicker" style="color: var(--ov-accent-text); font-size: 10px;">Sedang Tampil</div>
                            <div style="font-size: 17px; font-weight: 800; color: var(--ov-ink); white-space: nowrap; overflow: hidden; text-overflow: ellipsis;">
                                {{ $activeRegistration->display_name ?? $activeRegistration->nama_sekolah }}
                            </div>
                        </div>
                        <div style="text-align: right; flex-shrink: 0;">
                            <div class="ov-num" style="font-size: 20px; font-weight: 800; color: var(--ov-gold); line-height: 1;">{{ number_format($activeRegistration->total_votes ?? 0, 0, ',', '.') }}</div>
                            <div class="ov-kicker" style="font-size: 9px; color: var(--ov-muted);">Suara</div>
                        </div>
                    </div>
                @elseif($stageStatus === 'break')
                    <div class="ov-panel ov-stage-in" style="padding: 12px 16px; border-left: 4px solid var(--ov-gold); display: flex; align-items: center; gap: 12px;">
                        <i class="ti ti-coffee ov-beat" style="font-size: 24px; color: var(--ov-gold);"></i>
                        <div style="min-width: 0;">
                            <div class="ov-kicker" style="color: var(--ov-gold); font-size: 10px;">Sedang Istirahat</div>
                            <div style="font-size: 13px; font-weight: 700; color: var(--ov-ink);">{{ $stageBreakLabel }}</div>
                        </div>
                    </div>
                @endif
            </div>

            {{-- Middle: Top 5 Vote Leaderboard --}}
            <div class="ov-panel" style="padding: 16px;">
                <div style="display: flex; align-items: center; justify-content: space-between; margin-bottom: 12px;">
                    <span class="ov-kicker" style="color: var(--ov-accent-text); font-size: 11px;">Klasemen Vote Live</span>
                    <span class="ov-num" style="font-size: 12px; font-weight: 700; color: var(--ov-muted);">{{ number_format($totalVoteCount ?? 0, 0, ',', '.') }} total suara</span>
                </div>
                <div style="display: flex; flex-direction: column; gap: 8px;">
                    @forelse(collect($topVote)->take(5) as $idx => $item)
                        <div style="display: flex; align-items: center; gap: 10px; padding: 10px 12px; border-radius: 10px; background: {{ $idx === 0 ? 'rgba(250,204,21,0.14)' : 'var(--ov-panel-alt)' }}; border: 1px solid {{ $idx === 0 ? 'rgba(250,204,21,0.45)' : 'var(--ov-line)' }};">
                            <span class="ov-num" style="width: 28px; height: 28px; border-radius: 8px; background: {{ $idx === 0 ? 'var(--ov-gold)' : 'rgba(255,255,255,0.08)' }}; color: {{ $idx === 0 ? '#0f172a' : 'var(--ov-ink)' }}; font-weight: 800; font-size: 13px; display: flex; align-items: center; justify-content: center; flex-shrink: 0;">{{ $idx + 1 }}</span>
                            <div style="flex: 1; min-width: 0; font-size: 14px; font-weight: 700; color: var(--ov-ink); white-space: nowrap; overflow: hidden; text-overflow: ellipsis;">
                                {{ data_get($item, 'display_name') ?: data_get($item, 'nama_sekolah', '-') }}
                            </div>
                            <span class="ov-num" style="font-size: 15px; font-weight: 800; color: {{ $idx === 0 ? 'var(--ov-gold)' : 'var(--ov-accent-text)' }}; flex-shrink: 0;">
                                {{ number_format((int) data_get($item, 'total_votes', 0), 0, ',', '.') }}
                            </span>
                        </div>
                    @empty
                        <div style="text-align: center; padding: 24px 0; color: var(--ov-muted); font-size: 13px;">Belum ada vote pada kategori ini.</div>
                    @endforelse
                </div>
            </div>

            {{-- Bottom: Live Comment + QR Vote --}}
            <div style="display: flex; align-items: stretch; gap: 12px;">
                <div class="ov-panel" style="flex: 1; min-width: 0; padding: 12px 14px; display: flex; flex-direction: column; justify-content: center;">
                    <div class="ov-kicker" style="color: var(--ov-accent-text); font-size: 9px; margin-bottom: 4px;">Dukungan Terbaru</div>
                    @php $latestComment = collect($overlayComments)->first(); @endphp
                    @if($latestComment)
                        <div style="font-size: 13px; font-weight: 800; color: var(--ov-ink); white-space: nowrap; overflow: hidden; text-overflow: ellipsis;">{{ $latestComment['voter_name'] ?? 'Pendukung' }}</div>
                        <div style="font-size: 12px; color: var(--ov-muted); margin-top: 2px; display: -webkit-box; -webkit-line-clamp: 2; -webkit-box-orient: vertical; overflow: hidden;">"{{ $latestComment['comment'] ?? '' }}"</div>
                    @else
                        <div style="font-size: 12px; color: var(--ov-muted);">Kirim dukungan &amp; komentar lewat halaman vote!</div>
                    @endif
                </div>
                @if($voteQrUri)
                    <div style="background: #fff; color: #0f172a; border-radius: 12px; padding: 8px; text-align: center; flex-shrink: 0; box-shadow: 0 10px 24px rgba(0,0,0,0.35);">
                        <img src="{{ $voteQrUri }}" alt="QR Vote" style="width: 78px; height: 78px; display: block;">
                        <span style="display: block; font-size: 9px; font-weight: 800; letter-spacing: 0.06em; margin-top: 4px;">SCAN VOTE</span>
                    </div>
                @endif
            </div>
        </main>
    @endif

    @if($mode === 'vertical-greenscreen')
        <main wire:poll.3s="refreshVoteData"
              style="flex: 1; min-height: 100vh; background: #00FF00; position: relative; overflow: hidden; display: flex; flex-direction: column; justify-content: space-between; padding: 20px 16px;">
            {{-- Top: Sedang Tampil / Istirahat --}}
            <div>
                @if($stageStatus === 'performing' && $activeRegistration)
                    <div class="ov-panel ov-stage-in" wire:key="vgs-stage-{{ $activeRegistration->id }}" style="padding: 12px 16px; display: flex; align-items: center; gap: 12px; border-left: 4px solid var(--color-secondary); box-shadow: 0 10px 28px rgba(0,0,0,0.4);">
                        @if($activeRegistration->logo_sekolah)
                            <img src="{{ asset('storage/' . $activeRegistration->logo_sekolah) }}" alt="Logo" style="width: 42px; height: 42px; border-radius: 8px; object-fit: cover; flex-shrink: 0;">
                        @endif
                        <div style="flex: 1; min-width: 0;">
                            <div class="ov-kicker" style="color: var(--ov-accent-text); font-size: 9px;">Sedang Tampil</div>
                            <div style="font-size: 15px; font-weight: 800; color: var(--ov-ink); white-space: nowrap; overflow: hidden; text-overflow: ellipsis;">{{ $activeRegistration->display_name ?? $activeRegistration->nama_sekolah }}</div>
                        </div>
                        <div style="text-align: right; flex-shrink: 0;">
                            <div class="ov-num" style="font-size: 18px; font-weight: 800; color: var(--ov-gold); line-height: 1;">{{ number_format($activeRegistration->total_votes ?? 0, 0, ',', '.') }}</div>
                            <div class="ov-kicker" style="font-size: 8px; color: var(--ov-muted);">Suara</div>
                        </div>
                    </div>
                @elseif($stageStatus === 'break')
                    <div class="ov-panel ov-stage-in" style="padding: 12px 16px; display: flex; align-items: center; gap: 12px; border-color: rgba(250,204,21,0.5); box-shadow: 0 10px 28px rgba(0,0,0,0.4);">
                        <i class="ti ti-coffee ov-beat" style="font-size: 22px; color: var(--ov-gold);"></i>
                        <div style="min-width: 0;">
                            <div class="ov-kicker" style="color: var(--ov-gold); font-size: 9px;">Sedang Istirahat</div>
                            <div style="font-size: 13px; font-weight: 700; color: var(--ov-ink);">{{ $stageBreakLabel }}</div>
                        </div>
                    </div>
                @endif
            </div>

            {{-- Bottom: Flip Comment + QR Vote --}}
            <div style="display: flex; align-items: flex-end; justify-content: space-between; gap: 12px;">
                <div class="ov-panel" style="flex: 1; min-width: 0; padding: 10px 14px; box-shadow: 0 10px 28px rgba(0,0,0,0.4);"
                     x-data="{ idx: 0, items: @js(collect($overlayComments)->take(12)->values()->all()) }"
                     x-init="if (items.length > 1) setInterval(() => { idx = (idx + 1) % items.length }, 6000)">
                    <div class="ov-kicker" style="color: var(--ov-accent-text); font-size: 9px; margin-bottom: 3px;">Komentar Vote</div>
                    <template x-if="items.length > 0">
                        <div>
                            <div style="font-size: 12.5px; font-weight: 800; color: var(--ov-ink);" x-text="items[idx].voter_name || 'Pendukung'"></div>
                            <div style="font-size: 11.5px; color: var(--ov-muted); margin-top: 2px;" x-text="'&quot;' + (items[idx].comment || '') + '&quot;'"></div>
                        </div>
                    </template>
                    <template x-if="items.length === 0">
                        <div style="font-size: 11.5px; color: var(--ov-muted);">Scan QR untuk kirim dukungan!</div>
                    </template>
                </div>

                @if($voteQrUri)
                    <div style="background: #fff; color: #0f172a; border-radius: 12px; padding: 8px; text-align: center; flex-shrink: 0; box-shadow: 0 10px 28px rgba(0,0,0,0.4);">
                        <img src="{{ $voteQrUri }}" alt="QR Vote" style="width: 78px; height: 78px; display: block;">
                        <span style="display: block; font-size: 9px; font-weight: 800; letter-spacing: 0.06em; margin-top: 4px;">SCAN VOTE</span>
                    </div>
                @endif
            </div>
        </main>
    @endif

    @if($mode === 'vertical-vote')
        <main wire:poll.3s="refreshVoteData"
              style="flex: 1; min-height: 100vh; display: flex; flex-direction: column; justify-content: space-between; padding: 24px 18px; background: linear-gradient(180deg, #0f172a 0%, #1e293b 55%, #020617 100%); color: var(--ov-ink); gap: 16px;">
            <div style="text-align: center;">
                <div class="ov-kicker" style="color: var(--ov-accent-text); font-size: 11px;">{{ $eventner->nama_event }}</div>
                <h1 style="font-size: 24px; font-weight: 800; color: #fff; margin: 6px 0 2px;">Klasemen Vote Live</h1>
                <div style="font-size: 13px; color: var(--ov-muted);">{{ $activeCategory ? $activeCategory->full_name : 'Semua Kategori' }} &middot; {{ number_format($totalVoteCount ?? 0, 0, ',', '.') }} suara</div>
            </div>

            <div style="display: flex; flex-direction: column; gap: 10px;">
                @forelse(collect($topVote)->take(8) as $idx => $item)
                    <div class="ov-panel" style="padding: 12px 14px; display: flex; align-items: center; gap: 12px; border-color: {{ $idx === 0 ? 'rgba(250,204,21,0.55)' : 'var(--ov-line)' }};">
                        <span class="ov-num" style="width: 32px; height: 32px; border-radius: 9px; background: {{ $idx === 0 ? 'var(--ov-gold)' : 'var(--ov-panel-alt)' }}; color: {{ $idx === 0 ? '#0f172a' : 'var(--ov-ink)' }}; font-size: 14px; font-weight: 800; display: flex; align-items: center; justify-content: center; flex-shrink: 0;">{{ $idx + 1 }}</span>
                        <div style="flex: 1; min-width: 0; font-size: 15px; font-weight: 700; color: var(--ov-ink); white-space: nowrap; overflow: hidden; text-overflow: ellipsis;">
                            {{ data_get($item, 'display_name') ?: data_get($item, 'nama_sekolah', '-') }}
                        </div>
                        <span class="ov-num" style="font-size: 17px; font-weight: 800; color: {{ $idx === 0 ? 'var(--ov-gold)' : 'var(--ov-accent-text)' }}; flex-shrink: 0;">
                            {{ number_format((int) data_get($item, 'total_votes', 0), 0, ',', '.') }}
                        </span>
                    </div>
                @empty
                    <div class="ov-panel" style="padding: 30px; text-align: center; color: var(--ov-muted);">Belum ada vote masuk.</div>
                @endforelse
            </div>

            @if($voteQrUri)
                <div style="background: #fff; color: #0f172a; border-radius: 16px; padding: 14px; display: flex; align-items: center; gap: 14px; box-shadow: 0 12px 32px rgba(0,0,0,0.4);">
                    <img src="{{ $voteQrUri }}" alt="QR Vote" style="width: 96px; height: 96px; display: block; flex-shrink: 0;">
                    <div>
                        <div style="font-size: 15px; font-weight: 800; color: #0f172a;">Scan QR untuk Vote!</div>
                        <div style="font-size: 12px; color: #475569; margin-top: 4px; line-height: 1.4;">Dukung pasukan favoritmu sekarang. Vote &gt; 50 berkesempatan tampil di Fancam VIP Live!</div>
                    </div>
                </div>
            @endif
        </main>
    @endif

    @if($mode === 'vertical-break')
        <main wire:poll.5s="refreshVoteData"
              style="flex: 1; min-height: 100vh; display: flex; flex-direction: column; justify-content: space-between; padding: 28px 20px; background: radial-gradient(circle at top right, #1e3a8a, #0f172a 65%); color: var(--ov-ink); text-align: center;">
            <div>
                <div class="ov-kicker" style="color: var(--ov-accent-text); font-size: 11px;">OFFICIAL LIVESTREAM</div>
                <h1 style="font-size: 22px; font-weight: 800; color: #fff; margin-top: 6px;">{{ $eventner->nama_event }}</h1>
            </div>

            <div class="ov-panel" style="padding: 28px 20px; border-color: rgba(250,204,21,0.45);">
                <i class="ti ti-coffee ov-beat" style="font-size: 46px; color: var(--ov-gold); display: block; margin-bottom: 10px;"></i>
                <div style="font-size: 24px; font-weight: 800; color: #fff;">Sedang Istirahat</div>
                <p style="font-size: 13px; color: var(--ov-muted); margin: 8px 0 18px; line-height: 1.5;">{{ $stageBreakLabel }}</p>
                @if($voteQrUri)
                    <div style="display: inline-block; background: #fff; color: #0f172a; border-radius: 14px; padding: 10px;">
                        <img src="{{ $voteQrUri }}" alt="QR Vote" style="width: 118px; height: 118px; display: block;">
                        <span style="display: block; font-size: 10px; font-weight: 800; letter-spacing: 0.08em; margin-top: 6px;">SCAN UNTUK VOTE</span>
                    </div>
                @endif
            </div>

            <div>
                @if(!empty($sponsorLogos))
                    <div class="ov-kicker" style="color: var(--ov-muted); font-size: 9px; margin-bottom: 10px;">Didukung Oleh</div>
                    <div style="display: flex; flex-wrap: wrap; align-items: center; justify-content: center; gap: 10px;">
                        @foreach(array_slice($sponsorLogos, 0, 6) as $sp)
                            <div style="background: rgba(255,255,255,0.95); border-radius: 10px; padding: 6px 12px; display: flex; align-items: center; justify-content: center;">
                                @if(!empty($sp['logo']))
                                    <img src="{{ asset('storage/' . $sp['logo']) }}" alt="{{ $sp['name'] }}" style="height: 28px; width: auto; max-width: 90px; object-fit: contain;">
                                @else
                                    <span style="font-size: 11px; font-weight: 800; color: #0f172a;">{{ $sp['name'] }}</span>
                                @endif
                            </div>
                        @endforeach
                    </div>
                @endif
                <div style="font-size: 11px; color: var(--ov-muted); margin-top: 14px;">Powered by <strong style="color: #fff;">{{ app_name() }}</strong></div>
            </div>
        </main>
    @endif

    {{-- FOOTER (non-full modes) --}}
    @if($mode !== 'full' && !str_starts_with($mode, 'vertical-'))
    <footer class="ov-footer">
        Powered by <strong style="margin-left: 4px; color: var(--ov-ink);">{{ app_name() }}</strong>
    </footer>
    @endif
</div>
