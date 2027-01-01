<div class="min-h-screen bg-surface pb-14" wire:poll.5s>
    {{-- Header Layar MC --}}
    <div class="border-b-4 border-secondary bg-[#0b1120] py-5 text-white">
        <div class="container-landing flex flex-wrap items-center justify-between gap-4">
            <div class="flex min-w-0 items-center gap-3.5">
                @if($eventner->logo_event)
                    <img src="{{ asset('storage/' . $eventner->logo_event) }}" alt="{{ $eventner->nama_event }}"
                         class="h-12 w-12 shrink-0 rounded-xl border border-white/15 object-cover">
                @else
                    <span class="flex h-12 w-12 shrink-0 items-center justify-center rounded-xl bg-white/10 text-secondary">
                        <i class="ti ti-microphone-2 text-2xl" aria-hidden="true"></i>
                    </span>
                @endif
                <div class="min-w-0">
                    <div class="flex flex-wrap items-center gap-2">
                        <span class="inline-flex items-center gap-1.5 rounded-full bg-secondary px-2.5 py-0.5 text-[10px] font-extrabold uppercase tracking-wider text-deep-slate">
                            <span class="h-1.5 w-1.5 rounded-full bg-deep-slate"></span>
                            Layar MC &bull; Live DP 1 &amp; DP 2
                        </span>
                        <span class="font-mono text-[11px] text-white/65">
                            Auto-refresh 5 dtk
                        </span>
                    </div>
                    <h1 class="mt-1 truncate font-display text-lg font-extrabold text-white sm:text-xl">
                        {{ $eventner->nama_event }}
                    </h1>
                </div>
            </div>

            {{-- Ringkasan Cepat Antrean --}}
            <div class="flex flex-wrap items-center gap-2.5">
                <div class="rounded-xl border border-white/15 bg-white/5 px-3.5 py-2 text-center">
                    <span class="block font-mono text-lg font-extrabold leading-none text-secondary">{{ $readyDp2->count() }}</span>
                    <span class="mt-1 block text-[10px] font-semibold uppercase tracking-wider text-white/70">Siap (DP 2)</span>
                </div>
                <div class="rounded-xl border border-white/15 bg-white/5 px-3.5 py-2 text-center">
                    <span class="block font-mono text-lg font-extrabold leading-none text-sky-300">{{ $upcomingDp1->count() }}</span>
                    <span class="mt-1 block text-[10px] font-semibold uppercase tracking-wider text-white/70">Berikutnya (DP 1)</span>
                </div>
                <div class="rounded-xl border border-white/15 bg-white/5 px-3.5 py-2 text-center">
                    <span class="block font-mono text-lg font-extrabold leading-none text-white/90">{{ $calledList->count() }}</span>
                    <span class="mt-1 block text-[10px] font-semibold uppercase tracking-wider text-white/70">Sudah Tampil</span>
                </div>
            </div>
        </div>
    </div>

    <div class="container-landing pt-5">
        {{-- Bar Filter & Pencarian MC --}}
        <div class="surface-card mb-5 p-4">
            <div class="flex flex-wrap items-center justify-between gap-3">
                <div class="flex flex-1 flex-wrap items-center gap-2.5">
                    <select wire:model.live="selectedCategoryId" class="field-input min-w-[200px] flex-1 text-xs font-semibold sm:max-w-[280px]" aria-label="Filter kategori lomba">
                        <option value="">Semua Kategori Lomba</option>
                        @foreach($categories as $cat)
                            <option value="{{ $cat->id }}">{{ $cat->parent ? $cat->parent->name . ' - ' : '' }}{{ $cat->name }}</option>
                        @endforeach
                    </select>
                    <div class="relative min-w-[220px] flex-1 sm:max-w-[300px]">
                        <i class="ti ti-search pointer-events-none absolute left-3 top-1/2 -translate-y-1/2 text-sm text-on-surface-variant" aria-hidden="true"></i>
                        <input type="text" wire:model.live.debounce.250ms="search"
                               placeholder="Cari sekolah, danton, pelatih, no. urut..."
                               class="field-input w-full pl-9 text-xs"
                               aria-label="Cari sekolah, danton, pelatih, atau nomor urut">
                    </div>
                </div>

                <div class="flex flex-wrap items-center gap-2">
                    <label class="inline-flex cursor-pointer items-center gap-2 rounded-lg border border-outline-variant/60 bg-surface-container-low px-3 py-2 text-xs font-semibold text-deep-slate">
                        <input type="checkbox" wire:model.live="showWaiting" class="rounded border-outline-variant text-primary focus:ring-primary">
                        <span>Tampilkan Belum DP ({{ $waitingList->count() }})</span>
                    </label>
                    @if($calledList->isNotEmpty())
                        <button type="button" wire:click="resetCalled"
                                class="inline-flex items-center gap-1.5 rounded-lg border border-outline-variant bg-white px-3 py-2 text-xs font-semibold text-on-surface-variant transition hover:border-red-400 hover:text-red-600 cursor-pointer">
                            <i class="ti ti-rotate-2 text-sm" aria-hidden="true"></i>
                            Reset Tanda Tampil
                        </button>
                    @endif
                </div>
            </div>
        </div>

        {{-- ==================== SOROTAN UTAMA MC (SEDANG / SIAP TAMPIL) ==================== --}}
        @if($spotlight)
            @php
                $sReg = $spotlight->reg;
                $sUrut = $sReg->urutan_tampil ? '#' . str_pad((string) $sReg->urutan_tampil, 2, '0', STR_PAD_LEFT) : '—';
            @endphp
            <div class="mb-6 overflow-hidden rounded-2xl border border-outline-variant/60 bg-white shadow-[0_6px_24px_rgba(17,24,39,0.08)]">
                {{-- Strip Status Atas --}}
                <div class="flex flex-wrap items-center justify-between gap-3 border-b border-outline-variant/40 bg-deep-slate px-5 py-3 text-white">
                    <div class="flex flex-wrap items-center gap-2.5">
                        @if($spotlight->dp2_done)
                            <span class="inline-flex items-center gap-1.5 rounded-full bg-secondary px-3 py-1 text-xs font-extrabold uppercase tracking-wider text-deep-slate">
                                <i class="ti ti-player-play-filled text-xs" aria-hidden="true"></i>
                                Sedang / Siap Tampil &bull; Sudah DP 2
                            </span>
                        @else
                            <span class="inline-flex items-center gap-1.5 rounded-full bg-primary px-3 py-1 text-xs font-extrabold uppercase tracking-wider text-white">
                                <i class="ti ti-clock-hour-4 text-xs" aria-hidden="true"></i>
                                Persiapan Berikutnya &bull; Baru DP 1
                            </span>
                        @endif

                        @if($spotlight->dp1_at)
                            <span class="font-mono text-xs text-white/75">DP 1: {{ $spotlight->dp1_at->format('H:i') }}</span>
                        @endif
                        @if($spotlight->dp2_at)
                            <span class="font-mono text-xs text-secondary">DP 2: {{ $spotlight->dp2_at->format('H:i') }}</span>
                        @endif
                    </div>

                    <div class="flex items-center gap-2">
                        @if($pinnedRegistrationId)
                            <button type="button" wire:click="$set('pinnedRegistrationId', null)"
                                    class="inline-flex items-center gap-1 rounded-lg border border-white/20 bg-white/10 px-3 py-1.5 text-xs font-semibold text-white transition hover:bg-white/20 cursor-pointer">
                                <i class="ti ti-pinned-off text-sm" aria-hidden="true"></i> Lepas Pin
                            </button>
                        @endif
                        <button type="button" wire:click="toggleCalled({{ $sReg->id }})"
                                class="inline-flex items-center gap-1.5 rounded-lg bg-secondary px-3.5 py-1.5 text-xs font-extrabold text-deep-slate transition hover:bg-[#b6f05c] cursor-pointer">
                            <i class="ti {{ $spotlight->is_called ? 'ti-arrow-back-up' : 'ti-circle-check' }} text-sm" aria-hidden="true"></i>
                            {{ $spotlight->is_called ? 'Batalkan Tanda Tampil' : 'Tandai Sudah Tampil' }}
                        </button>
                    </div>
                </div>

                {{-- Isi Kartu Sorotan MC --}}
                <div class="p-5 sm:p-6">
                    <div class="flex flex-col gap-5 lg:flex-row lg:items-start lg:justify-between">
                        {{-- Identitas Sekolah & No Urut --}}
                        <div class="flex min-w-0 items-start gap-4">
                            <div class="flex h-20 w-20 shrink-0 flex-col items-center justify-center rounded-2xl bg-primary text-white shadow-sm">
                                <span class="text-[10px] font-bold uppercase tracking-wider text-white/75">Urut</span>
                                <span class="font-mono text-3xl font-extrabold leading-none">{{ $sUrut }}</span>
                            </div>

                            <div class="min-w-0">
                                <div class="flex flex-wrap items-center gap-2">
                                    @if($sReg->competitionCategory?->full_name)
                                        <span class="rounded-full bg-primary/10 px-3 py-0.5 text-xs font-bold text-primary">
                                            {{ $sReg->competitionCategory->full_name }}
                                        </span>
                                    @endif
                                    @if($sReg->barrack)
                                        <span class="rounded-full bg-surface-container-high px-2.5 py-0.5 text-xs font-semibold text-deep-slate">
                                            <i class="ti ti-building text-primary mr-0.5" aria-hidden="true"></i>
                                            Barak: {{ $sReg->barrack->name }}
                                        </span>
                                    @endif
                                </div>

                                <h2 class="mt-2 font-display text-2xl font-extrabold leading-tight text-deep-slate sm:text-3xl">
                                    {{ $sReg->display_name }}
                                </h2>

                                <div class="mt-2 flex flex-wrap items-center gap-x-4 gap-y-1 text-xs font-medium text-on-surface-variant">
                                    <span class="inline-flex items-center gap-1.5">
                                        <i class="ti ti-users text-primary" aria-hidden="true"></i>
                                        Kehadiran: <strong class="text-deep-slate">{{ $spotlight->total_hadir }}/{{ $spotlight->total_pasukan }}</strong>
                                        @if($spotlight->cadangan > 0)
                                            <span class="text-amber-700">({{ $spotlight->cadangan }} cadangan)</span>
                                        @endif
                                    </span>
                                    @if($sReg->dp1_notes || $sReg->dp2_notes)
                                        <span class="inline-flex items-center gap-1 text-amber-800">
                                            <i class="ti ti-note text-amber-600" aria-hidden="true"></i>
                                            {{ $sReg->dp2_notes ?: $sReg->dp1_notes }}
                                        </span>
                                    @endif
                                </div>
                            </div>
                        </div>

                        {{-- Foto Pasukan dari Pos DP (jika sudah difoto) --}}
                        @if($sReg->dp1_photo_path)
                            <button type="button"
                                    wire:click="openZoom('{{ asset('storage/' . $sReg->dp1_photo_path) }}', '{{ addslashes($sReg->display_name) }}')"
                                    class="group relative h-24 w-36 shrink-0 overflow-hidden rounded-xl border border-outline-variant/60 bg-surface-container-low cursor-pointer">
                                <img src="{{ asset('storage/' . $sReg->dp1_photo_path) }}" alt="Foto Pasukan {{ $sReg->display_name }}"
                                     class="h-full w-full object-cover transition-transform duration-300 group-hover:scale-105">
                                <span class="absolute inset-x-0 bottom-0 bg-deep-slate/75 py-1 text-center text-[10px] font-bold text-white">
                                    <i class="ti ti-zoom-in mr-0.5" aria-hidden="true"></i> Foto DP
                                </span>
                            </button>
                        @endif
                    </div>

                    {{-- Data Danton & Pelatih (Sorotan Besar untuk Dibacakan MC) --}}
                    <div class="mt-5 grid grid-cols-1 gap-3.5 md:grid-cols-2">
                        {{-- Kartu Danton --}}
                        <div class="flex items-center gap-4 rounded-2xl border border-outline-variant/60 bg-surface-container-low/80 p-4">
                            @if($sReg->danton_foto)
                                <img src="{{ asset('storage/' . $sReg->danton_foto) }}" alt="{{ $sReg->danton_nama ?: 'Danton' }}"
                                     class="h-14 w-14 shrink-0 rounded-xl border border-outline-variant/60 object-cover object-top">
                            @else
                                <span class="flex h-14 w-14 shrink-0 items-center justify-center rounded-xl bg-primary/10 font-display text-lg font-extrabold text-primary">
                                    <i class="ti ti-military-rank text-2xl" aria-hidden="true"></i>
                                </span>
                            @endif
                            <div class="min-w-0 flex-1">
                                <div class="flex items-center gap-2">
                                    <span class="text-[11px] font-bold uppercase tracking-wider text-primary">Komandan Peleton (Danton)</span>
                                    <span class="rounded-full px-2 py-0.5 text-[10px] font-bold {{ $spotlight->danton_hadir ? 'bg-emerald-100 text-emerald-800' : 'bg-red-100 text-red-700' }}">
                                        {{ $spotlight->danton_hadir ? 'Hadir' : 'Absen' }}
                                    </span>
                                </div>
                                <p class="mt-0.5 truncate font-display text-lg font-extrabold text-deep-slate sm:text-xl">
                                    {{ $sReg->danton_nama ?: 'Belum diisi' }}
                                </p>
                            </div>
                        </div>

                        {{-- Kartu Pelatih --}}
                        <div class="flex items-center gap-4 rounded-2xl border border-outline-variant/60 bg-surface-container-low/80 p-4">
                            @if($sReg->foto_pelatih)
                                <img src="{{ asset('storage/' . $sReg->foto_pelatih) }}" alt="{{ $sReg->nama_pelatih ?: 'Pelatih' }}"
                                     class="h-14 w-14 shrink-0 rounded-xl border border-outline-variant/60 object-cover object-top">
                            @else
                                <span class="flex h-14 w-14 shrink-0 items-center justify-center rounded-xl bg-deep-slate/10 font-display text-lg font-extrabold text-deep-slate">
                                    <i class="ti ti-whistle text-2xl" aria-hidden="true"></i>
                                </span>
                            @endif
                            <div class="min-w-0 flex-1">
                                <span class="block text-[11px] font-bold uppercase tracking-wider text-on-surface-variant">Pelatih / Pembina</span>
                                <p class="mt-0.5 truncate font-display text-lg font-extrabold text-deep-slate sm:text-xl">
                                    {{ $sReg->nama_pelatih ?: 'Belum diisi' }}
                                </p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        @else
            <div class="surface-card mb-6 p-10 text-center">
                <span class="mx-auto flex h-14 w-14 items-center justify-center rounded-2xl bg-primary/10 text-primary">
                    <i class="ti ti-microphone-2 text-2xl" aria-hidden="true"></i>
                </span>
                <h2 class="mt-3 font-display text-lg font-extrabold text-deep-slate">Belum Ada Peserta Masuk DP 1 atau DP 2</h2>
                <p class="mt-1 text-xs text-on-surface-variant">
                    Begitu petugas Pos DP 1 atau DP 2 mencatat pasukan, datanya akan otomatis muncul di layar ini setiap 5 detik.
                </p>
            </div>
        @endif

        {{-- ==================== ANTREAN 2 KOLOM: DP 2 (SIAP) & DP 1 (BERIKUTNYA) ==================== --}}
        <div class="grid grid-cols-1 gap-5 lg:grid-cols-2">
            {{-- Kolom Kiri: Antrean Siap Tampil (DP 2) --}}
            <div class="surface-card overflow-hidden">
                <div class="flex items-center justify-between gap-2 border-b border-outline-variant/50 bg-surface-container-low px-5 py-3.5">
                    <div class="flex items-center gap-2">
                        <span class="h-2.5 w-2.5 rounded-full bg-secondary"></span>
                        <h3 class="font-display text-sm font-extrabold text-deep-slate">Siap Tampil (Sudah DP 2)</h3>
                    </div>
                    <span class="rounded-full bg-deep-slate px-2.5 py-0.5 font-mono text-xs font-bold text-white">{{ $otherDp2->count() }}</span>
                </div>

                <div class="divide-y divide-outline-variant/35">
                    @forelse($otherDp2 as $item)
                        @php $r = $item->reg; @endphp
                        <div class="flex items-start justify-between gap-3 p-4 transition hover:bg-surface-container-low/60" wire:key="mc-dp2-{{ $r->id }}">
                            <div class="flex min-w-0 items-start gap-3">
                                <span class="flex h-10 w-10 shrink-0 items-center justify-center rounded-xl bg-deep-slate font-mono text-sm font-extrabold text-secondary">
                                    {{ $r->urutan_tampil ? str_pad((string) $r->urutan_tampil, 2, '0', STR_PAD_LEFT) : '-' }}
                                </span>
                                <div class="min-w-0">
                                    <p class="truncate font-display text-sm font-extrabold text-deep-slate">{{ $r->display_name }}</p>
                                    <p class="text-[11px] font-medium text-primary">{{ $r->competitionCategory?->full_name }}</p>
                                    <div class="mt-1.5 flex flex-wrap gap-x-3 gap-y-1 text-xs text-on-surface-variant">
                                        <span><strong class="text-deep-slate">Danton:</strong> {{ $r->danton_nama ?: '-' }}</span>
                                        <span><strong class="text-deep-slate">Pelatih:</strong> {{ $r->nama_pelatih ?: '-' }}</span>
                                    </div>
                                    <div class="mt-1 flex flex-wrap items-center gap-2 text-[11px] text-on-surface-variant">
                                        <span class="rounded bg-emerald-100 px-1.5 py-0.5 font-semibold text-emerald-800">DP 2 &middot; {{ $item->dp2_at?->format('H:i') }}</span>
                                        <span>{{ $item->total_hadir }}/{{ $item->total_pasukan }} hadir</span>
                                    </div>
                                </div>
                            </div>
                            <div class="flex shrink-0 flex-col gap-1.5">
                                <button type="button" wire:click="pinRegistration({{ $r->id }})"
                                        class="rounded-lg bg-primary/10 px-2.5 py-1.5 text-[11px] font-bold text-primary transition hover:bg-primary hover:text-white cursor-pointer">
                                    Sorot
                                </button>
                                <button type="button" wire:click="callStandby({{ $r->id }})"
                                        class="rounded-lg bg-secondary px-2.5 py-1 text-[11px] font-extrabold text-deep-slate transition hover:bg-[#b6f05c] cursor-pointer">
                                    <i class="ti ti-bell-ringing me-0.5" aria-hidden="true"></i> Panggil
                                </button>
                                <button type="button" wire:click="toggleCalled({{ $r->id }})"
                                        class="rounded-lg border border-outline-variant bg-white px-2.5 py-1 text-[11px] font-semibold text-on-surface-variant transition hover:border-deep-slate hover:text-deep-slate cursor-pointer">
                                    Selesai
                                </button>
                            </div>
                        </div>
                    @empty
                        <div class="p-7 text-center text-xs text-on-surface-variant">
                            Tidak ada antrean tambahan di Pos DP 2.
                        </div>
                    @endforelse
                </div>
            </div>

            {{-- Kolom Kanan: Persiapan Berikutnya (Sudah DP 1, Menunggu DP 2) --}}
            <div class="surface-card overflow-hidden">
                <div class="flex items-center justify-between gap-2 border-b border-outline-variant/50 bg-surface-container-low px-5 py-3.5">
                    <div class="flex items-center gap-2">
                        <span class="h-2.5 w-2.5 rounded-full bg-primary"></span>
                        <h3 class="font-display text-sm font-extrabold text-deep-slate">Akan Tampil (Sudah DP 1)</h3>
                    </div>
                    <span class="rounded-full bg-primary/15 px-2.5 py-0.5 font-mono text-xs font-bold text-primary">{{ $upcomingDp1->count() }}</span>
                </div>

                <div class="divide-y divide-outline-variant/35">
                    @forelse($upcomingDp1 as $item)
                        @php $r = $item->reg; @endphp
                        <div class="flex items-start justify-between gap-3 p-4 transition hover:bg-surface-container-low/60" wire:key="mc-dp1-{{ $r->id }}">
                            <div class="flex min-w-0 items-start gap-3">
                                <span class="flex h-10 w-10 shrink-0 items-center justify-center rounded-xl bg-primary/10 font-mono text-sm font-extrabold text-primary">
                                    {{ $r->urutan_tampil ? str_pad((string) $r->urutan_tampil, 2, '0', STR_PAD_LEFT) : '-' }}
                                </span>
                                <div class="min-w-0">
                                    <p class="truncate font-display text-sm font-extrabold text-deep-slate">{{ $r->display_name }}</p>
                                    <p class="text-[11px] font-medium text-primary">{{ $r->competitionCategory?->full_name }}</p>
                                    <div class="mt-1.5 flex flex-wrap gap-x-3 gap-y-1 text-xs text-on-surface-variant">
                                        <span><strong class="text-deep-slate">Danton:</strong> {{ $r->danton_nama ?: '-' }}</span>
                                        <span><strong class="text-deep-slate">Pelatih:</strong> {{ $r->nama_pelatih ?: '-' }}</span>
                                    </div>
                                    <div class="mt-1 flex flex-wrap items-center gap-2 text-[11px] text-on-surface-variant">
                                        <span class="rounded bg-blue-100 px-1.5 py-0.5 font-semibold text-blue-800">DP 1 &middot; {{ $item->dp1_at?->format('H:i') }}</span>
                                        <span>Menuju DP 2</span>
                                    </div>
                                </div>
                            </div>
                            <button type="button" wire:click="pinRegistration({{ $r->id }})"
                                    class="shrink-0 rounded-lg bg-primary/10 px-2.5 py-1.5 text-[11px] font-bold text-primary transition hover:bg-primary hover:text-white cursor-pointer">
                                Sorot
                            </button>
                        </div>
                    @empty
                        <div class="p-7 text-center text-xs text-on-surface-variant">
                            Belum ada pasukan yang sedang menunggu di Pos DP 1.
                        </div>
                    @endforelse
                </div>
            </div>
        </div>

        {{-- ==================== SUDAH DIPANGGIL TAMPIL ==================== --}}
        @if($calledList->isNotEmpty())
            <div class="surface-card mt-5 overflow-hidden">
                <div class="flex items-center justify-between gap-2 border-b border-outline-variant/50 bg-surface-container-low px-5 py-3">
                    <h3 class="font-display text-sm font-extrabold text-deep-slate">Sudah Dipanggil Tampil ({{ $calledList->count() }})</h3>
                </div>
                <div class="divide-y divide-outline-variant/30">
                    @foreach($calledList as $item)
                        @php $r = $item->reg; @endphp
                        <div class="flex flex-wrap items-center justify-between gap-3 px-5 py-3 text-xs" wire:key="mc-called-{{ $r->id }}">
                            <div class="flex min-w-0 items-center gap-3">
                                <span class="font-mono font-bold text-on-surface-variant">
                                    #{{ $r->urutan_tampil ? str_pad((string) $r->urutan_tampil, 2, '0', STR_PAD_LEFT) : '-' }}
                                </span>
                                <span class="truncate font-bold text-deep-slate">{{ $r->display_name }}</span>
                                <span class="hidden text-on-surface-variant sm:inline">&bull; Danton: {{ $r->danton_nama ?: '-' }} &bull; Pelatih: {{ $r->nama_pelatih ?: '-' }}</span>
                            </div>
                            <div class="flex items-center gap-2">
                                <button type="button" wire:click="pinRegistration({{ $r->id }})" class="font-semibold text-primary hover:underline cursor-pointer">Lihat</button>
                                <button type="button" wire:click="callStandby({{ $r->id }})" class="font-semibold text-primary hover:underline cursor-pointer">Panggil</button>
                                <button type="button" wire:click="toggleCalled({{ $r->id }})" class="font-semibold text-on-surface-variant hover:text-deep-slate cursor-pointer">Kembalikan</button>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
        @endif

        {{-- ==================== OPSIONAL: BELUM MASUK DP ==================== --}}
        @if($showWaiting && $waitingList->isNotEmpty())
            <div class="surface-card mt-5 overflow-hidden">
                <div class="flex items-center justify-between gap-2 border-b border-outline-variant/50 bg-surface-container-low px-5 py-3">
                    <h3 class="font-display text-sm font-extrabold text-on-surface-variant">Belum Masuk DP 1 / DP 2 ({{ $waitingList->count() }})</h3>
                </div>
                <div class="divide-y divide-outline-variant/30">
                    @foreach($waitingList as $item)
                        @php $r = $item->reg; @endphp
                        <div class="flex flex-wrap items-center justify-between gap-3 px-5 py-3 text-xs" wire:key="mc-wait-{{ $r->id }}">
                            <div class="flex min-w-0 items-center gap-3">
                                <span class="font-mono font-bold text-on-surface-variant">
                                    #{{ $r->urutan_tampil ? str_pad((string) $r->urutan_tampil, 2, '0', STR_PAD_LEFT) : '-' }}
                                </span>
                                <span class="truncate font-semibold text-deep-slate">{{ $r->display_name }}</span>
                                <span class="text-on-surface-variant">({{ $r->competitionCategory?->full_name }})</span>
                            </div>
                            <div class="text-on-surface-variant">
                                Danton: <strong class="text-deep-slate">{{ $r->danton_nama ?: '-' }}</strong> &middot;
                                Pelatih: <strong class="text-deep-slate">{{ $r->nama_pelatih ?: '-' }}</strong>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
        @endif
    </div>

    {{-- Modal Zoom Foto Pasukan DP --}}
    @if($zoomPhotoUrl)
        <div class="fixed inset-0 z-50 flex items-center justify-center bg-deep-slate/80 p-4 backdrop-blur-xs" wire:click="closeZoom">
            <div class="relative max-h-[88vh] max-w-3xl overflow-hidden rounded-2xl bg-white shadow-2xl" wire:click.stop>
                <div class="flex items-center justify-between border-b border-outline-variant/50 px-4 py-3">
                    <span class="font-display text-sm font-extrabold text-deep-slate">{{ $zoomPhotoTitle }}</span>
                    <button type="button" wire:click="closeZoom" class="rounded-lg p-1 text-on-surface-variant hover:bg-surface-container-low hover:text-deep-slate cursor-pointer" aria-label="Tutup">
                        <i class="ti ti-x text-lg"></i>
                    </button>
                </div>
                <div class="bg-deep-slate/5 p-3 text-center">
                    <img src="{{ $zoomPhotoUrl }}" alt="{{ $zoomPhotoTitle }}" class="mx-auto max-h-[74vh] rounded-xl object-contain">
                </div>
            </div>
        </div>
    @endif
</div>
