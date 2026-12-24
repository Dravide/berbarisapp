@php
    $isHardcopy = $registration->verification_method === 'hardcopy';
    $statusConfig = [
        'booking' => ['bg-amber-50 text-amber-700 border-amber-200', 'ti-clock', 'Booking Slot'],
        'confirmed' => ['bg-sky-50 text-sky-700 border-sky-200', 'ti-send', 'Menunggu Verifikasi'],
        'Terverifikasi' => [
            'bg-emerald-50 text-emerald-700 border-emerald-200',
            $isHardcopy ? 'ti-shield-check' : 'ti-circle-check',
            $isHardcopy ? 'Terverifikasi (Hardcopy)' : 'Terverifikasi'
        ],
        'Ditolak' => ['bg-red-50 text-red-700 border-red-200', 'ti-alert-triangle', 'Perlu Revisi'],
    ];
    $sc = $statusConfig[$registration->status_berkas] ?? $statusConfig['booking'];
    $bisaUbahNamaPasukan = $registration->status_berkas !== 'Terverifikasi'
        && !($registration->is_finalized && $registration->status_berkas !== 'Ditolak')
        && !(($registration->eventner->registration_status ?? 'open') === 'closed' && $registration->eventner->hasEventDayStarted());
    $hasUnpaidFee = ($registration->total_fee > 0) && !$registration->isPaid();
    $defaultPortalTab = $registration->status_berkas === 'Terverifikasi' ? 'dokumen' : 'data';
    $portalQrUri = ($registration->qr_token && ($registration->is_finalized || $registration->status_berkas === 'Terverifikasi'))
        ? qr_data_uri($registration->qr_token, 8, 'M')
        : null;

    $stepBayarDone = !$hasUnpaidFee;
    $stepDataDone = (bool) ($registration->is_finalized || $registration->status_berkas === 'Terverifikasi');
    $stepVerifiedDone = $registration->status_berkas === 'Terverifikasi';
@endphp

<div class="min-h-screen bg-surface pb-24 md:pb-12" x-data="{ activeTab: '{{ $defaultPortalTab }}', showQrModal: false }">
    @push('styles')
        <link href="https://unpkg.com/filepond/dist/filepond.css" rel="stylesheet">
        <link href="https://unpkg.com/filepond-plugin-image-preview/dist/filepond-plugin-image-preview.css" rel="stylesheet">
        <style>
            .filepond--root { font-family: 'Inter', sans-serif; margin-bottom: 0; }
            .filepond--panel-root { border-radius: 12px; background-color: #fff; border: 1px solid var(--color-outline-variant); }
            .filepond--drop-label { color: var(--color-on-surface-variant); }
            [x-cloak] { display: none !important; }
        </style>
    @endpush

    {{-- ========== STICKY PORTAL TOP BAR (TERPISAH DARI LANDING EVENT) ========== --}}
    <header class="sticky top-0 z-30 bg-white/95 backdrop-blur border-b border-outline-variant/60 shadow-2xs">
        <div class="max-w-6xl mx-auto px-4 sm:px-6 py-3 flex items-center justify-between gap-3">
            <div class="flex items-center gap-3 min-w-0">
                @if($registration->logo_sekolah)
                    <img src="{{ asset('storage/' . $registration->logo_sekolah) }}" alt="{{ $registration->nama_sekolah }}" class="h-10 w-10 rounded-xl object-cover border border-outline-variant/60 shrink-0">
                @elseif($registration->eventner->logo_event)
                    <img src="{{ asset('storage/' . $registration->eventner->logo_event) }}" alt="{{ $registration->eventner->nama_event }}" class="h-10 w-10 rounded-xl object-cover border border-outline-variant/60 shrink-0">
                @else
                    <div class="flex h-10 w-10 items-center justify-center rounded-xl bg-slate-900 text-amber-400 shrink-0">
                        <i class="ti ti-school text-xl"></i>
                    </div>
                @endif
                <div class="min-w-0">
                    <div class="flex items-center gap-1.5 text-[10px] font-bold uppercase tracking-wider text-on-surface-variant truncate">
                        <span class="text-primary">Portal Kontingen</span>
                        <span>&middot;</span>
                        <span class="truncate">{{ $registration->eventner->nama_event }}</span>
                    </div>
                    <div class="flex items-center gap-2 min-w-0">
                        <h1 class="font-display text-sm sm:text-base font-extrabold text-deep-slate m-0 truncate leading-tight">
                            {{ $registration->display_name }}
                        </h1>
                        @if($bisaUbahNamaPasukan && !$editingLabelPasukan)
                            <button type="button"
                                    wire:click="bukaEditNamaPasukan"
                                    class="inline-flex items-center gap-1 rounded-md bg-slate-100 hover:bg-slate-200 text-slate-700 px-1.5 py-0.5 text-[10px] font-bold transition-colors cursor-pointer shrink-0"
                                    title="Ubah nama pasukan">
                                <i class="ti ti-pencil text-xs"></i>
                                <span class="hidden sm:inline">Ubah Nama</span>
                            </button>
                        @endif
                    </div>
                </div>
            </div>

            <div class="flex items-center gap-2 shrink-0">
                <span class="inline-flex items-center gap-1 px-2.5 py-1 rounded-full text-[11px] font-bold border {{ $sc[0] }}">
                    <i class="ti {{ $sc[1] }} text-xs"></i>
                    <span class="hidden sm:inline">{{ $sc[2] }}</span>
                </span>
                @if($portalQrUri)
                    <button type="button"
                            @click="showQrModal = true"
                            class="inline-flex items-center gap-1 rounded-lg border border-primary/35 bg-primary/5 hover:bg-primary/10 text-primary px-2.5 py-1.5 text-[11px] font-bold cursor-pointer transition-colors"
                            title="Tampilkan kartu QR Daftar Ulang">
                        <i class="ti ti-qrcode text-sm"></i>
                        <span class="hidden sm:inline">QR Pass</span>
                    </button>
                @endif
                <div x-data="{ copied: false }" class="hidden sm:block">
                    <button type="button"
                            x-on:click="navigator.clipboard.writeText('{{ $portalUrl }}').then(() => { copied = true; setTimeout(() => copied = false, 2000); })"
                            class="inline-flex items-center gap-1 rounded-lg border border-outline-variant/60 bg-slate-50 hover:bg-slate-100 text-deep-slate px-2.5 py-1.5 text-[11px] font-bold cursor-pointer transition-colors"
                            title="Salin link portal kontingen">
                        <i class="ti" :class="copied ? 'ti-check text-emerald-600' : 'ti-link'"></i>
                        <span x-text="copied ? 'Tersalin' : 'Salin Link'">Salin Link</span>
                    </button>
                </div>
                <a href="{{ event_url($registration->eventner, 'detail') }}"
                   target="_blank"
                   class="inline-flex items-center gap-1 rounded-lg border border-outline-variant/60 bg-white hover:bg-slate-50 text-on-surface-variant px-2.5 py-1.5 text-[11px] font-semibold transition-colors"
                   title="Buka halaman info event utama">
                    <i class="ti ti-external-link text-xs"></i>
                    <span class="hidden md:inline">Info Event</span>
                </a>
            </div>
        </div>

        @if($editingLabelPasukan)
            <div class="max-w-6xl mx-auto px-4 sm:px-6 pb-3">
                <form wire:submit="simpanNamaPasukan" class="flex flex-col sm:flex-row items-stretch sm:items-center gap-2 max-w-md">
                    <input type="text"
                           wire:model="labelPasukanDraft"
                           placeholder="Misal: Garuda, Regu Inti, A"
                           maxlength="253"
                           class="w-full min-w-0 rounded-lg bg-slate-50 border border-outline-variant px-3 py-1.5 text-xs font-semibold text-deep-slate focus:outline-none focus:border-primary">
                    <div class="flex items-center gap-1.5 shrink-0">
                        <button type="submit" class="rounded-lg bg-primary text-white px-3 py-1.5 text-xs font-bold cursor-pointer">Simpan</button>
                        <button type="button" wire:click="batalEditNamaPasukan" class="rounded-lg bg-slate-200 text-slate-700 px-3 py-1.5 text-xs font-semibold cursor-pointer">Batal</button>
                    </div>
                </form>
                @error('labelPasukanDraft') <span class="text-red-600 text-[11px] font-semibold block mt-1">{{ $message }}</span> @enderror
            </div>
        @endif
    </header>

    {{-- ========== COMMAND STRIP KONTINGEN (PUTIH + GARIS BAWAH NEON LIME 4PX) ========== --}}
    <section class="bg-white border-b-4 border-secondary">
        <div class="max-w-6xl mx-auto px-4 sm:px-6 py-4 sm:py-5 space-y-4">
            {{-- Baris Atas: Pemilih Pasukan + InfoKategori --}}
            <div class="flex flex-wrap items-center justify-between gap-3">
                @php
                    $titikStatus = [
                        'booking' => 'bg-amber-500',
                        'confirmed' => 'bg-blue-500',
                        'Terverifikasi' => 'bg-emerald-500',
                        'Ditolak' => 'bg-red-500',
                    ];
                @endphp

                @if($siblingRegistrations->count() > 1)
                    <div class="inline-flex max-w-full items-center gap-1.5 overflow-x-auto rounded-xl border border-outline-variant/60 bg-surface-container-low p-1" role="tablist" aria-label="Pilih pasukan">
                        @foreach($siblingRegistrations as $sib)
                            @php
                                $tabAktif = $activeRegId == $sib->id;
                                $tabLabel = trim((string) $sib->label_pasukan) !== ''
                                    ? 'Pasukan ' . $sib->label_pasukan
                                    : $sib->competitionCategory->full_name;
                                $statusText = $statusConfig[$sib->status_berkas][2] ?? $sib->status_berkas;
                            @endphp
                            <a href="{{ $this->pasukanUrl($sib) }}"
                               wire:key="tab-pasukan-{{ $sib->id }}"
                               role="tab"
                               aria-selected="{{ $tabAktif ? 'true' : 'false' }}"
                               title="{{ $sib->display_name }} — {{ $statusText }}"
                               class="flex shrink-0 items-center gap-2.5 rounded-lg px-3 py-2 text-decoration-none transition-all {{ $tabAktif ? 'bg-white text-deep-slate shadow-xs ring-1 ring-outline-variant/70' : 'text-on-surface-variant hover:bg-white/60 hover:text-deep-slate' }}">
                                <span class="h-2 w-2 rounded-full shrink-0 {{ $titikStatus[$sib->status_berkas] ?? 'bg-slate-400' }}"></span>
                                <span class="min-w-0 text-left">
                                    <span class="block text-xs font-extrabold leading-tight truncate">{{ $tabLabel }}</span>
                                    <span class="block text-[10.5px] text-on-surface-variant truncate">{{ $sib->competitionCategory->full_name }}</span>
                                </span>
                                @if($sib->participants->count() > 0)
                                    <span class="rounded-md px-1.5 py-0.5 text-[10px] font-bold {{ $tabAktif ? 'bg-primary/10 text-primary' : 'bg-slate-200/70 text-slate-600' }}">
                                        {{ $sib->participants->count() }}
                                    </span>
                                @endif
                            </a>
                        @endforeach
                    </div>
                @else
                    <div class="inline-flex items-center gap-2.5 rounded-xl border border-outline-variant/60 bg-surface px-3.5 py-2">
                        <span class="flex h-7 w-7 shrink-0 items-center justify-center rounded-lg bg-primary/10 text-primary">
                            <i class="ti ti-flag-2 text-sm"></i>
                        </span>
                        <div class="text-xs">
                            <span class="font-extrabold text-deep-slate">{{ $registration->competitionCategory->full_name }}</span>
                            @if($registration->npsn)
                                <span class="text-on-surface-variant font-mono">&middot; NPSN {{ $registration->npsn }}</span>
                            @endif
                        </div>
                    </div>
                @endif

                <div class="hidden sm:flex items-center gap-2 text-xs text-on-surface-variant">
                    @if($registration->eventner->tanggal)
                        <span class="inline-flex items-center gap-1 rounded-lg bg-surface px-2.5 py-1.5 font-semibold border border-outline-variant/50">
                            <i class="ti ti-calendar-event text-primary"></i>
                            {{ \Carbon\Carbon::parse($registration->eventner->tanggal)->translatedFormat('d M Y') }}
                        </span>
                    @endif
                </div>
            </div>

            {{-- Baris Bawah: Stepper 4 Tahap + 3 Fakta Kunci Hari-H --}}
            <div class="grid grid-cols-1 lg:grid-cols-12 gap-3">
                <div class="lg:col-span-7 grid grid-cols-2 sm:grid-cols-4 gap-2.5 rounded-2xl border border-outline-variant/60 bg-surface p-3">
                    <div class="flex items-center gap-2.5 min-w-0">
                        <span class="flex h-6 w-6 shrink-0 items-center justify-center rounded-full bg-secondary text-deep-slate text-xs font-extrabold">
                            <i class="ti ti-check text-xs"></i>
                        </span>
                        <div class="min-w-0">
                            <div class="text-[11px] font-extrabold text-deep-slate truncate">1. Booking</div>
                            <div class="text-[10px] text-on-surface-variant truncate">Slot tercatat</div>
                        </div>
                    </div>

                    <div class="flex items-center gap-2.5 min-w-0">
                        <span class="flex h-6 w-6 shrink-0 items-center justify-center rounded-full text-xs font-extrabold {{ $stepBayarDone ? 'bg-secondary text-deep-slate' : 'bg-primary text-white ring-2 ring-primary/20' }}">
                            @if($stepBayarDone)<i class="ti ti-check text-xs"></i>@else 2 @endif
                        </span>
                        <div class="min-w-0">
                            <div class="text-[11px] font-extrabold text-deep-slate truncate">2. Pembayaran</div>
                            <div class="text-[10px] text-on-surface-variant truncate">
                                {{ $stepBayarDone ? 'Lunas / Gratis' : ($registration->sudahDp() ? 'DP diterima' : 'Menunggu bayar') }}
                            </div>
                        </div>
                    </div>

                    <div class="flex items-center gap-2.5 min-w-0">
                        <span class="flex h-6 w-6 shrink-0 items-center justify-center rounded-full text-xs font-extrabold {{ $stepDataDone ? 'bg-secondary text-deep-slate' : ($stepBayarDone ? 'bg-primary text-white ring-2 ring-primary/20' : 'bg-slate-200 text-slate-600') }}">
                            @if($stepDataDone)<i class="ti ti-check text-xs"></i>@else 3 @endif
                        </span>
                        <div class="min-w-0">
                            <div class="text-[11px] font-extrabold text-deep-slate truncate">3. Data &amp; Berkas</div>
                            <div class="text-[10px] text-on-surface-variant truncate">
                                {{ $stepDataDone ? 'Sudah dikirim' : ($registration->status_berkas === 'Ditolak' ? 'Perlu revisi' : 'Lengkapi draf') }}
                            </div>
                        </div>
                    </div>

                    <div class="flex items-center gap-2.5 min-w-0">
                        <span class="flex h-6 w-6 shrink-0 items-center justify-center rounded-full text-xs font-extrabold {{ $stepVerifiedDone ? 'bg-secondary text-deep-slate' : ($stepDataDone ? 'bg-primary text-white ring-2 ring-primary/20' : 'bg-slate-200 text-slate-600') }}">
                            @if($stepVerifiedDone)<i class="ti ti-check text-xs"></i>@else 4 @endif
                        </span>
                        <div class="min-w-0">
                            <div class="text-[11px] font-extrabold text-deep-slate truncate">4. Siap Tampil</div>
                            <div class="text-[10px] text-on-surface-variant truncate">
                                {{ $stepVerifiedDone ? 'Terverifikasi' : ($stepDataDone ? 'Dicek panitia' : 'Menunggu kirim') }}
                            </div>
                        </div>
                    </div>
                </div>

                <div class="lg:col-span-5 grid grid-cols-3 gap-2 rounded-2xl border border-outline-variant/60 bg-surface p-3 items-center">
                    <div class="min-w-0">
                        <div class="text-[10px] font-bold uppercase tracking-wider text-on-surface-variant">No. Undian</div>
                        <div class="font-display text-xs sm:text-sm font-extrabold text-deep-slate truncate mt-0.5">
                            @if($registration->urutan_tampil)
                                #{{ str_pad((string) $registration->urutan_tampil, 2, '0', STR_PAD_LEFT) }}
                                @if($registration->competitionGroup)
                                    <span class="text-[10px] font-semibold text-on-surface-variant">({{ $registration->competitionGroup->name }})</span>
                                @endif
                            @else
                                <span class="text-on-surface-variant font-semibold">Menunggu TM</span>
                            @endif
                        </div>
                    </div>
                    <div class="border-l border-outline-variant/50 pl-2.5 min-w-0">
                        <div class="text-[10px] font-bold uppercase tracking-wider text-on-surface-variant">Barak</div>
                        <div class="font-display text-xs sm:text-sm font-extrabold truncate mt-0.5 {{ $registration->barrack ? 'text-primary' : 'text-on-surface-variant font-semibold' }}">
                            {{ $registration->barrack?->name ?? 'Belum dibagi' }}
                        </div>
                    </div>
                    <div class="border-l border-outline-variant/50 pl-2.5 min-w-0">
                        <div class="text-[10px] font-bold uppercase tracking-wider text-on-surface-variant">Pasukan</div>
                        <div class="font-display text-xs sm:text-sm font-extrabold text-deep-slate truncate mt-0.5">
                            {{ $registration->participants->count() }} Anggota
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    {{-- ========== MAIN PORTAL SHELL (DESKTOP SIDEBAR + KONTEN) ========== --}}
    <div class="max-w-6xl mx-auto px-4 sm:px-6 py-6 flex flex-col md:flex-row gap-6 items-start">
        {{-- Desktop Left Navigation Rail --}}
        <aside class="hidden md:flex flex-col gap-3 w-64 shrink-0 sticky top-20">
            <div class="flex flex-col gap-1 bg-white rounded-2xl border border-outline-variant/65 p-2.5 shadow-[0_4px_16px_rgba(17,24,39,0.04)]">
                <div class="px-2.5 py-1.5 text-[10px] font-extrabold uppercase tracking-wider text-on-surface-variant">Menu Kontingen</div>
                <button type="button"
                        @click="activeTab = 'data'; window.scrollTo({ top: 0, behavior: 'smooth' })"
                        :class="activeTab === 'data' ? 'bg-primary/10 text-primary font-bold' : 'text-on-surface-variant hover:bg-surface font-semibold'"
                        class="w-full flex items-center justify-between gap-2 px-3 py-2.5 rounded-xl text-xs text-left cursor-pointer transition-colors">
                    <span class="flex items-center gap-2.5"><i class="ti ti-forms text-base"></i> Input Data &amp; Berkas</span>
                    @if($stepVerifiedDone)
                        <i class="ti ti-circle-check-filled text-emerald-600 text-sm"></i>
                    @endif
                </button>
                <button type="button"
                        @click="activeTab = 'bayar'; window.scrollTo({ top: 0, behavior: 'smooth' })"
                        :class="activeTab === 'bayar' ? 'bg-primary/10 text-primary font-bold' : 'text-on-surface-variant hover:bg-surface font-semibold'"
                        class="w-full flex items-center justify-between gap-2 px-3 py-2.5 rounded-xl text-xs text-left cursor-pointer transition-colors">
                    <span class="flex items-center gap-2.5"><i class="ti ti-wallet text-base"></i> Pembayaran</span>
                    @if($hasUnpaidFee)
                        <span class="h-2 w-2 rounded-full bg-amber-500" title="Menunggu pelunasan"></span>
                    @else
                        <span class="rounded-full bg-emerald-500/10 text-emerald-700 px-2 py-0.5 text-[10px] font-bold">Lunas</span>
                    @endif
                </button>
                <button type="button"
                        @click="activeTab = 'dokumen'; window.scrollTo({ top: 0, behavior: 'smooth' })"
                        :class="activeTab === 'dokumen' ? 'bg-primary/10 text-primary font-bold' : 'text-on-surface-variant hover:bg-surface font-semibold'"
                        class="w-full flex items-center justify-between gap-2 px-3 py-2.5 rounded-xl text-xs text-left cursor-pointer transition-colors">
                    <span class="flex items-center gap-2.5"><i class="ti ti-qrcode text-base"></i> QR &amp; Dokumen</span>
                </button>
                <button type="button"
                        @click="activeTab = 'nilai'; window.scrollTo({ top: 0, behavior: 'smooth' })"
                        :class="activeTab === 'nilai' ? 'bg-primary/10 text-primary font-bold' : 'text-on-surface-variant hover:bg-surface font-semibold'"
                        class="w-full flex items-center justify-between gap-2 px-3 py-2.5 rounded-xl text-xs text-left cursor-pointer transition-colors">
                    <span class="flex items-center gap-2.5"><i class="ti ti-award text-base"></i> Nilai &amp; Evaluasi</span>
                    @if($this->judgeNotes->isNotEmpty())
                        <span class="rounded-full bg-primary/10 text-primary px-2 py-0.5 text-[10px] font-bold">{{ $this->judgeNotes->count() }}</span>
                    @endif
                </button>
            </div>

            {{-- Kartu Ringkas Barak di Sidebar Desktop --}}
            @if($registration->barrack)
                @php $barakRail = $registration->barrack; @endphp
                <div class="bg-white rounded-2xl border border-outline-variant/65 p-4 shadow-[0_4px_16px_rgba(17,24,39,0.04)]">
                    <div class="flex items-center gap-1.5 text-[10px] font-extrabold uppercase tracking-wider text-primary">
                        <i class="ti ti-home-2 text-sm"></i> Barak Istirahat
                    </div>
                    <div class="font-display text-sm font-extrabold text-deep-slate mt-1">{{ $barakRail->name }}</div>
                    @if($barakRail->location_label)
                        <div class="text-xs text-on-surface-variant mt-0.5">{{ $barakRail->location_label }}</div>
                    @endif
                    @if(!empty($barakRail->facility_tags))
                        <div class="flex flex-wrap gap-1 mt-2">
                            @foreach($barakRail->facility_tags as $tag)
                                <span class="rounded-md bg-surface-container-low px-2 py-0.5 text-[10px] font-semibold text-on-surface-variant">{{ $tag }}</span>
                            @endforeach
                        </div>
                    @endif
                    @if($barakRail->pic_name || $barakRail->whatsapp_url)
                        <div class="mt-3 pt-2.5 border-t border-outline-variant/45 flex items-center justify-between gap-2 text-xs">
                            <span class="text-on-surface-variant truncate">LO: <strong class="text-deep-slate">{{ $barakRail->pic_name ?: 'Panitia' }}</strong></span>
                            @if($barakRail->whatsapp_url)
                                <a href="{{ $barakRail->whatsapp_url }}" target="_blank" rel="noopener noreferrer" class="font-bold text-emerald-600 hover:underline shrink-0 text-decoration-none">
                                    <i class="ti ti-brand-whatsapp"></i> Chat
                                </a>
                            @endif
                        </div>
                    @endif
                </div>
            @endif
        </aside>

        <div class="flex-1 min-w-0 w-full flex flex-col gap-5">

            {{-- ========== INFO BARAK DI MOBILE (DI DESKTOP SUDAH ADA DI SIDEBAR) ========== --}}
            @if($registration->barrack)
                @php $barak = $registration->barrack; @endphp
                <div class="md:hidden rounded-2xl bg-white border border-outline-variant/65 p-4 shadow-2xs">
                    <div class="flex flex-wrap items-start justify-between gap-3">
                        <div class="flex items-start gap-3 min-w-0">
                            <span class="flex h-10 w-10 shrink-0 items-center justify-center rounded-xl bg-primary/10 text-primary">
                                <i class="ti ti-home-2 text-xl"></i>
                            </span>
                            <div class="min-w-0">
                                <div class="text-[10px] font-bold uppercase tracking-wider text-primary">Barak / Ruang Istirahat Anda</div>
                                <div class="text-base font-extrabold text-deep-slate leading-tight mt-0.5">{{ $barak->name }}</div>
                                @if($barak->location_label)
                                    <div class="text-xs text-on-surface-variant mt-0.5">
                                        <i class="ti ti-map-pin text-xs"></i> {{ $barak->location_label }}
                                    </div>
                                @endif
                            </div>
                        </div>
                        @if($barak->whatsapp_url)
                            <a href="{{ $barak->whatsapp_url }}" target="_blank" rel="noopener noreferrer"
                               class="inline-flex items-center gap-1 rounded-lg bg-emerald-600 hover:bg-emerald-700 text-white px-3 py-1.5 text-xs font-bold transition-colors text-decoration-none">
                                <i class="ti ti-brand-whatsapp text-sm"></i> Hubungi LO
                            </a>
                        @endif
                    </div>
                </div>
            @endif

            {{-- ========== TAB DOKUMEN: QR DAFTAR ULANG & FOTO POS DP ========== --}}
            <div x-show="activeTab === 'dokumen'" x-cloak class="flex flex-col gap-5">
            {{-- ========== KARTU QR DAFTAR ULANG ========== --}}
            @if($registration->qr_token && ($registration->is_finalized || $registration->status_berkas === 'Terverifikasi'))
                @php $portalQrUri = qr_data_uri($registration->qr_token, 8, 'M'); @endphp
                @if($portalQrUri)
                    <div class="surface-card p-5 border border-primary/20">
                        <div class="flex flex-col sm:flex-row items-center gap-5">
                            <div class="bg-white p-2.5 rounded-xl border border-outline-variant/60 shrink-0 shadow-sm">
                                <img src="{{ $portalQrUri }}" alt="QR Daftar Ulang {{ $registration->display_name }}" style="width: 128px; height: 128px; display: block;">
                            </div>
                            <div class="flex-1 min-w-0 text-center sm:text-left">
                                <div class="flex flex-wrap items-center justify-center sm:justify-start gap-2 mb-1.5">
                                    <span class="inline-flex items-center gap-1 rounded-full bg-primary/10 text-primary px-2.5 py-0.5 text-[11px] font-bold uppercase tracking-wider">
                                        <i class="ti ti-qrcode"></i> QR Daftar Ulang
                                    </span>
                                    @if($registration->daftar_ulang_at)
                                        <span class="inline-flex items-center gap-1 rounded-full bg-emerald-50 text-emerald-700 border border-emerald-200 px-2.5 py-0.5 text-[11px] font-bold">
                                            <i class="ti ti-circle-check-filled"></i> Sudah Daftar Ulang ({{ \Carbon\Carbon::parse($registration->daftar_ulang_at)->translatedFormat('d M Y, H:i') }} WIB)
                                        </span>
                                    @else
                                        <span class="inline-flex items-center gap-1 rounded-full bg-amber-50 text-amber-700 border border-amber-200 px-2.5 py-0.5 text-[11px] font-bold">
                                            <i class="ti ti-clock"></i> Belum Daftar Ulang
                                        </span>
                                    @endif
                                </div>
                                <h2 class="font-display text-base font-extrabold text-deep-slate m-0">
                                    {{ $registration->display_name }}
                                </h2>
                                <p class="text-xs text-on-surface-variant mt-1 mb-2.5 leading-relaxed">
                                    Tunjukkan QR Code ini kepada panitia di meja daftar ulang pada hari H untuk pencatatan kehadiran pasukan.
                                </p>
                                <div class="inline-flex items-center gap-2 rounded-lg bg-surface-container-low border border-outline-variant/60 px-3 py-1.5 text-xs">
                                    <span class="text-on-surface-variant font-medium">Kode Token:</span>
                                    <strong class="font-mono text-deep-slate tracking-wider">{{ $registration->qr_token }}</strong>
                                </div>
                            </div>
                        </div>
                    </div>
                @endif
            @endif

            {{-- ========== FOTO & ABSENSI POS DP (DP 1 & DP 2) ========== --}}
            @if($registration->dp1_at || $registration->dp2_at)
                @php
                    $dpParticipants = $registration->participants;
                    $dpHadirCount = $dpParticipants->where('dp2_status', 'hadir')->count();
                    $dpCadanganCount = $dpParticipants->where('dp2_status', 'cadangan')->count();
                    $dpAbsenCount = $dpParticipants->where('dp2_status', 'absen')->count();
                @endphp
                <div class="rounded-2xl border border-outline-variant/70 bg-white p-5 sm:p-6 shadow-sm">
                    <div class="flex flex-wrap items-center justify-between gap-2 mb-4">
                        <div class="flex items-center gap-2">
                            <span class="flex h-8 w-8 items-center justify-center rounded-lg bg-amber-50 text-amber-600">
                                <i class="ti ti-camera-check text-lg"></i>
                            </span>
                            <div>
                                <h2 class="font-display text-sm sm:text-base font-extrabold text-deep-slate m-0">Dokumentasi &amp; Absensi Pos DP</h2>
                                <p class="text-[11px] text-on-surface-variant m-0">Hasil foto pasukan di DP 1 dan verifikasi kehadiran di DP 2</p>
                            </div>
                        </div>
                        <div class="flex flex-wrap items-center gap-1.5">
                            @if($registration->dp1_at)
                                <span class="inline-flex items-center gap-1 rounded-full bg-emerald-50 text-emerald-700 border border-emerald-200 px-2.5 py-0.5 text-[11px] font-bold">
                                    <i class="ti ti-camera"></i> DP 1 Selesai
                                </span>
                            @endif
                            @if($registration->dp2_at)
                                <span class="inline-flex items-center gap-1 rounded-full bg-blue-50 text-blue-700 border border-blue-200 px-2.5 py-0.5 text-[11px] font-bold">
                                    <i class="ti ti-user-check"></i> DP 2 Selesai
                                </span>
                            @endif
                        </div>
                    </div>

                    <div class="grid grid-cols-1 {{ $registration->dp1_photo_path && $registration->dp2_at ? 'md:grid-cols-2' : '' }} gap-4 items-start">
                        @if($registration->dp1_photo_path)
                            <div class="rounded-xl border border-outline-variant/60 bg-surface-container-low p-3">
                                <a href="{{ asset('storage/' . $registration->dp1_photo_path) }}" target="_blank" class="block overflow-hidden rounded-lg border border-outline-variant/50 bg-slate-900 group relative">
                                    <img src="{{ asset('storage/' . $registration->dp1_photo_path) }}"
                                         alt="Foto Pasukan DP 1 — {{ $registration->display_name }}"
                                         class="w-full h-52 object-cover group-hover:scale-[1.02] transition-transform">
                                    <span class="absolute bottom-2 right-2 inline-flex items-center gap-1 rounded-md bg-black/70 text-white px-2 py-1 text-[11px] font-semibold">
                                        <i class="ti ti-maximize"></i> Perbesar
                                    </span>
                                </a>
                                <div class="mt-2.5 flex items-center justify-between gap-2">
                                    <div class="text-[11px] text-on-surface-variant">
                                        <div class="font-semibold text-deep-slate">Foto Pasukan (DP 1)</div>
                                        <div>{{ \Carbon\Carbon::parse($registration->dp1_at)->translatedFormat('d M Y, H:i') }} WIB</div>
                                    </div>
                                    <a href="{{ asset('storage/' . $registration->dp1_photo_path) }}"
                                       download="foto-dp1-{{ \Illuminate\Support\Str::slug($registration->display_name) }}.jpg"
                                       class="btn-secondary px-3 py-1.5 text-xs font-bold inline-flex items-center gap-1.5 shrink-0">
                                        <i class="ti ti-download"></i> Unduh Foto
                                    </a>
                                </div>
                                @if($registration->dp1_notes)
                                    <p class="mt-2 mb-0 text-[11px] text-on-surface-variant bg-white rounded-lg border border-outline-variant/50 px-2.5 py-1.5">
                                        <strong class="text-deep-slate">Catatan DP 1:</strong> {{ $registration->dp1_notes }}
                                    </p>
                                @endif
                            </div>
                        @endif

                        @if($registration->dp2_at)
                            <div class="rounded-xl border border-outline-variant/60 bg-surface-container-low p-3.5 space-y-2.5">
                                <div class="flex items-center justify-between">
                                    <span class="text-xs font-bold text-deep-slate">Hasil Absensi DP 2</span>
                                    <span class="text-[11px] text-on-surface-variant">{{ \Carbon\Carbon::parse($registration->dp2_at)->translatedFormat('d M Y, H:i') }} WIB</span>
                                </div>
                                <div class="grid grid-cols-2 sm:grid-cols-4 gap-2 text-center">
                                    <div class="rounded-lg bg-white border border-outline-variant/50 p-2">
                                        <div class="text-[10px] font-bold uppercase text-on-surface-variant">Danton</div>
                                        <div class="text-xs font-extrabold mt-0.5 {{ ($registration->dp2_danton_status ?? 'hadir') === 'hadir' ? 'text-emerald-700' : 'text-rose-700' }}">
                                            {{ ucfirst($registration->dp2_danton_status ?? 'hadir') }}
                                        </div>
                                    </div>
                                    <div class="rounded-lg bg-white border border-outline-variant/50 p-2">
                                        <div class="text-[10px] font-bold uppercase text-on-surface-variant">Hadir</div>
                                        <div class="text-xs font-extrabold text-emerald-700 mt-0.5">{{ $dpHadirCount }}</div>
                                    </div>
                                    <div class="rounded-lg bg-white border border-outline-variant/50 p-2">
                                        <div class="text-[10px] font-bold uppercase text-on-surface-variant">Cadangan</div>
                                        <div class="text-xs font-extrabold text-amber-700 mt-0.5">{{ $dpCadanganCount }}</div>
                                    </div>
                                    <div class="rounded-lg bg-white border border-outline-variant/50 p-2">
                                        <div class="text-[10px] font-bold uppercase text-on-surface-variant">Absen</div>
                                        <div class="text-xs font-extrabold text-rose-700 mt-0.5">{{ $dpAbsenCount }}</div>
                                    </div>
                                </div>
                                @if($registration->dp2_notes)
                                    <p class="mb-0 text-[11px] text-on-surface-variant bg-white rounded-lg border border-outline-variant/50 px-2.5 py-1.5">
                                        <strong class="text-deep-slate">Catatan DP 2:</strong> {{ $registration->dp2_notes }}
                                    </p>
                                @endif
                            </div>
                        @endif
                    </div>
                </div>
            @endif
            </div>

            {{-- ========== TAB DATA: TARIK DATA EVENT SEBELUMNYA ========== --}}
            <div x-show="activeTab === 'data'" x-cloak>
            {{-- ========== TARIK DATA EVENT SEBELUMNYA ========== --}}
            @if(!$registration->is_finalized && $registration->status_berkas !== 'Terverifikasi' && $this->previousRegistrations->isNotEmpty())
                <div class="rounded-2xl border border-primary/25 bg-primary/5 p-4 sm:p-5 flex flex-col sm:flex-row sm:items-center justify-between gap-4">
                    <div class="flex items-start gap-3.5 min-w-0">
                        <span class="flex h-11 w-11 items-center justify-center rounded-xl bg-primary text-white shrink-0">
                            <i class="ti ti-history text-xl"></i>
                        </span>
                        <div class="min-w-0">
                            <div class="flex flex-wrap items-center gap-2">
                                <h2 class="font-display text-sm sm:text-base font-extrabold text-deep-slate m-0">Pernah ikut lomba sebelumnya?</h2>
                                <span class="inline-flex items-center rounded-full bg-primary/15 text-primary px-2.5 py-0.5 text-[11px] font-bold">
                                    {{ $this->previousRegistrations->count() }} Riwayat Ditemukan
                                </span>
                            </div>
                            <p class="text-xs text-on-surface-variant mt-1 mb-0 leading-relaxed">
                                Tarik otomatis <strong>Logo, Data Pelatih, Danton, dan Daftar Anggota (+ Foto)</strong> dari event sebelumnya tanpa perlu upload ulang.
                            </p>
                        </div>
                    </div>
                    <button type="button"
                            wire:click="openReuseModal"
                            class="btn-secondary px-4 py-2.5 text-xs font-bold shrink-0 cursor-pointer inline-flex items-center justify-center gap-1.5">
                        <i class="ti ti-download"></i> Tarik Data Sebelumnya
                    </button>
                </div>
            @endif
            </div>

            {{-- ========== TAB DOKUMEN: DOKUMEN & UNDUHAN ========== --}}
            <div x-show="activeTab === 'dokumen'" x-cloak class="flex flex-col gap-5">
            {{-- ========== DOKUMEN & UNDUHAN ==========
                 Tiga berkas yang dulu tersebar di kartu sertifikat, kotak
                 pembayaran, dan tabel data terverifikasi kini satu kartu.
                 Baris yang belum bisa dipakai tetap tampil beserta alasannya —
                 kalimatnya sama dengan pesan abort(403) di controller, jadi yang
                 dibaca pendaftar memang syarat yang ditegakkan server. --}}
            <div class="surface-card overflow-hidden">
                <div class="flex items-center justify-between gap-3 px-5 py-3.5 border-b border-outline-variant/40 bg-surface-container-low">
                    <h2 class="font-display text-sm font-bold text-deep-slate inline-flex items-center gap-2 m-0">
                        <i class="ti ti-folder-open text-primary"></i> Dokumen &amp; Unduhan
                    </h2>
                    <span class="text-[11px] font-semibold text-on-surface-variant hidden sm:inline">Berkas dibuat saat tombol ditekan</span>
                </div>
                <div class="divide-y divide-outline-variant/30">
                    @foreach($this->unduhan as $d)
                        <div wire:key="unduhan-{{ $d['key'] }}"
                             class="flex flex-col sm:flex-row sm:items-center gap-3 px-5 py-4 {{ $d['terbuka'] ? '' : 'bg-surface-container-low' }}">
                            <div class="flex h-10 w-10 items-center justify-center rounded-xl shrink-0 {{ $d['aksen'] === 'champion' ? 'bg-amber-500/10 text-amber-600' : ($d['terbuka'] ? 'bg-primary/10 text-primary' : 'bg-surface-container text-on-surface-variant') }}">
                                <i class="ti {{ $d['ikon'] }} text-lg"></i>
                            </div>
                            <div class="min-w-0 flex-1">
                                <div class="flex flex-wrap items-center gap-1.5">
                                    <span class="text-sm font-bold {{ $d['terbuka'] ? 'text-deep-slate' : 'text-on-surface-variant' }}">{{ $d['judul'] }}</span>
                                    <span class="rounded-md border border-outline-variant/40 bg-surface-container px-2 py-0.5 text-[10px] font-bold text-on-surface-variant">{{ $d['cakupan'] }}</span>
                                    @if($d['gelar'])
                                        <span class="inline-flex items-center gap-1 rounded-md px-2 py-0.5 text-[10px] font-bold {{ $d['aksen'] === 'champion' ? 'bg-amber-500/10 text-amber-700' : 'bg-surface-container text-on-surface-variant' }}">
                                            <i class="ti {{ $d['aksen'] === 'champion' ? 'ti-trophy' : 'ti-user-check' }}"></i> {{ $d['gelar'] }}
                                        </span>
                                    @endif
                                </div>
                                <p class="text-xs font-medium text-on-surface-variant m-0 mt-1 leading-normal">{{ $d['keterangan'] }}</p>
                            </div>
                            <div class="shrink-0 w-full sm:w-auto">
                                @if($d['terbuka'])
                                    @php $gayaUtama = $d['aksen'] === 'champion' || $d['key'] === 'formulir'; @endphp
                                    <a href="{{ $d['url'] }}" target="_blank"
                                       class="w-full sm:w-auto inline-flex items-center justify-center gap-1.5 px-4 py-2.5 rounded-xl font-bold text-xs transition-colors text-decoration-none {{ $d['aksen'] === 'champion' ? 'bg-amber-500 text-white hover:brightness-105' : ($gayaUtama ? 'btn-primary cursor-pointer' : 'btn-ghost') }}">
                                        <i class="ti ti-file-download"></i> {{ $d['tombol'] }}
                                    </a>
                                @else
                                    <span class="w-full sm:w-auto inline-flex items-center justify-center gap-1.5 px-4 py-2.5 rounded-xl border border-outline-variant/50 bg-surface-container text-on-surface-variant font-bold text-xs cursor-not-allowed">
                                        <i class="ti ti-lock"></i> {{ $d['berlaku'] ? 'Terkunci' : 'Tidak berlaku' }}
                                    </span>
                                @endif
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>

            {{-- Flash Messages --}}
            @if(session()->has('success'))
                <div class="p-3.5 rounded-xl bg-emerald-500/10 border border-emerald-500/20 text-emerald-700 text-xs font-semibold flex items-center justify-between">
                    <div class="flex items-center gap-2">
                        <i class="ti ti-circle-check text-base"></i>
                        <span>{{ session('success') }}</span>
                    </div>
                </div>
            @endif

            @if(session()->has('error'))
                <div class="p-3.5 rounded-xl bg-red-500/10 border border-red-500/20 text-red-600 text-xs font-semibold flex items-center justify-between">
                    <div class="flex items-center gap-2">
                        <i class="ti ti-alert-circle text-base"></i>
                        <span>{{ session('error') }}</span>
                    </div>
                </div>
            @endif

            {{-- Booking mode banner --}}
            @if(($registration->eventner->registration_status ?? 'open') == 'booking')
                <div class="p-3.5 rounded-xl bg-blue-500/10 border border-blue-500/20 text-blue-900 text-xs font-medium flex items-center gap-2">
                    <i class="ti ti-info-circle text-base text-blue-600 shrink-0"></i>
                    <span>Mode Booking Aktif: slot telah dipesan. Pengisian dan verifikasi lengkap data pasukan dibuka oleh panitia setelah masa booking selesai.</span>
                </div>
            @endif

            {{-- Verified Only: Score & Vote Recap --}}
            @if($registration->status_berkas === 'Terverifikasi')
                <div class="grid gap-6 md:grid-cols-2">
                    {{-- Score Recap Card --}}
                    @if($this->is_scoring_finalized)
                        <div class="surface-card p-6 flex flex-col h-full">
                            <div class="flex items-center gap-3 mb-4">
                                <div class="flex h-10 w-10 items-center justify-center rounded-xl bg-primary/10 text-primary shrink-0">
                                    <i class="ti ti-trophy text-xl"></i>
                                </div>
                                <h3 class="font-display text-sm font-bold text-deep-slate mb-0">Rekap Hasil Nilai</h3>
                            </div>
                            <p class="text-xs text-on-surface-variant font-medium mb-4 leading-normal">Penilaian juri telah selesai dan difinalisasi.</p>

                            @php
                                $finalScores = $this->finalScores;
                                $categories = $this->scoreCategories;
                                $judges = $this->scoreJudges;
                                $deductions = $this->score_deductions;

                                // Hitung terbobot (skor × bobot kriteria) — sama
                                // seperti halaman hasil resmi dan perhitungan juara.
                                $scoreTable = [];
                                foreach($finalScores as $score) {
                                    $crit = $score->assessmentCriteria;
                                    if (!$crit) continue;
                                    $jid = $score->judge_id;
                                    $cid = $crit->subCategory?->assessment_category_id;
                                    if (!$cid) continue;
                                    $weighted = \App\Support\ScoreOptions::value($score->score) * (float) ($crit->weight ?? 1);
                                    $scoreTable[$jid][$cid] = ($scoreTable[$jid][$cid] ?? 0) + $weighted;
                                }

                                $totalAllJudges = 0;
                            @endphp

                            <div class="bg-surface-container-low border border-outline-variant/40 rounded-xl p-4 overflow-x-auto">
                                @foreach($judges as $judge)
                                    <div class="mb-4 pb-3 border-b border-dashed border-outline-variant/60 last:border-b-0 last:pb-0 last:mb-0">
                                        <div class="font-bold text-xs text-deep-slate mb-2 inline-flex items-center gap-1.5">
                                            <i class="ti ti-user-star text-on-surface-variant"></i> {{ $judge->name }}
                                        </div>
                                        @php $jTotal = 0; @endphp
                                        @foreach($categories as $cat)
                                            @php
                                                $val = $scoreTable[$judge->id][$cat->id] ?? null;
                                                if ($val !== null) $jTotal += $val;
                                            @endphp
                                            @if($val !== null)
                                                <div class="flex justify-between text-xs font-semibold text-on-surface-variant mb-1 ml-5">
                                                    <span>{{ $cat->name }}</span>
                                                    <span class="text-deep-slate">{{ \App\Support\ScoreOptions::format($val) }}</span>
                                                </div>
                                            @endif
                                        @endforeach
                                        <div class="flex justify-between text-xs font-bold text-deep-slate ml-5 mt-2 border-t border-outline-variant/30 pt-1.5">
                                            <span>Subtotal Juri</span>
                                            <span class="text-primary">{{ \App\Support\ScoreOptions::format($jTotal) }}</span>
                                        </div>
                                        @php $totalAllJudges += $jTotal; @endphp
                                    </div>
                                @endforeach
                                <div class="mt-4 p-3 bg-primary text-white rounded-lg flex justify-between items-center">
                                    <span class="font-bold text-xs">TOTAL KESELURUHAN</span>
                                    <span class="font-extrabold text-sm">{{ \App\Support\ScoreOptions::format($totalAllJudges) }}</span>
                                </div>
                                @php $totalDeduction = (float) $deductions->sum(fn ($d) => $d->magnitude); @endphp
                                @if($deductions->isNotEmpty())
                                    @foreach($deductions as $deduction)
                                        <div class="flex justify-between text-xs font-semibold text-red-600 mb-1 ml-5 mt-2">
                                            <span>
                                                Pengurangan {{ $deduction->label }}
                                                @if($deduction->assessmentCategory)
                                                    <span class="text-[10px] text-primary">({{ $deduction->assessmentCategory->name }})</span>
                                                @endif
                                            </span>
                                            <span>-{{ \App\Support\ScoreOptions::format($deduction->magnitude) }}</span>
                                        </div>
                                    @endforeach
                                    <div class="flex justify-between text-xs font-bold text-deep-slate ml-5 mt-2 border-t border-outline-variant/30 pt-1.5">
                                        <span>Total Setelah Pengurangan</span>
                                        <span class="text-primary">{{ \App\Support\ScoreOptions::format($totalAllJudges - $totalDeduction) }}</span>
                                    </div>
                                @endif
                            </div>
                        </div>
                    @endif

                    {{-- Vote Recap Card --}}
                    @if($registration->eventner->vote_active)
                        <div class="surface-card p-6 flex flex-col h-full">
                            <div class="flex items-center gap-3 mb-4">
                                <div class="flex h-10 w-10 items-center justify-center rounded-xl bg-amber-500/10 text-amber-600 shrink-0">
                                    <i class="ti ti-heart text-xl"></i>
                                </div>
                                <h3 class="font-display text-sm font-bold text-deep-slate mb-0">Rekap Jumlah Vote</h3>
                            </div>
                            <p class="text-xs text-on-surface-variant font-medium mb-4 leading-normal">Total dukungan (vote online) yang berhasil dikumpulkan.</p>
                            <div class="bg-amber-500/5 border border-dashed border-amber-500/30 rounded-xl p-5 text-center my-auto">
                                <h2 class="text-4xl font-extrabold text-amber-500 m-0">{{ number_format($this->vote_total, 0, ',', '.') }}</h2>
                                <span class="text-[10px] text-amber-600 font-bold uppercase tracking-wider block mt-1">Total Vote</span>
                            </div>
                            {{-- Komentar pendukung --}}
                            @if($this->vote_comment_count > 0)
                                <div class="mt-5 pt-5 border-t border-outline-variant/40">
                                    <h4 class="font-display text-xs font-bold text-deep-slate mb-3 inline-flex items-center gap-1.5">
                                        <i class="ti ti-message-circle text-amber-500"></i>
                                        Komentar Pendukung
                                        <span class="inline-block py-0.5 px-1.5 rounded-full text-[10px] font-bold bg-amber-500/10 text-amber-700">{{ number_format($this->vote_comment_count, 0, ',', '.') }}</span>
                                    </h4>
                                    <div class="flex flex-col gap-2.5">
                                        @foreach($this->vote_comments as $vc)
                                            <div class="rounded-xl bg-surface-container-lowest border border-outline-variant/30 p-3">
                                                <div class="flex items-center justify-between gap-2 mb-1">
                                                    <span class="text-xs font-bold text-deep-slate truncate">{{ $vc->voter_name ?: 'Anonim' }}</span>
                                                    @if($vc->votes_earned > 0)
                                                        <span class="text-[10px] font-bold text-amber-600 shrink-0 inline-flex items-center gap-0.5">
                                                            <i class="ti ti-heart-filled"></i> {{ number_format($vc->votes_earned, 0, ',', '.') }}
                                                        </span>
                                                    @endif
                                                </div>
                                                <p class="text-xs text-on-surface-variant leading-normal m-0 break-words">{{ $vc->comment }}</p>
                                            </div>
                                        @endforeach
                                    </div>
                                    @if($this->vote_comment_count > $this->vote_comments->count())
                                        <p class="mt-3 mb-0 text-[10px] text-on-surface-variant text-center">
                                            Menampilkan {{ $this->vote_comments->count() }} dari {{ number_format($this->vote_comment_count, 0, ',', '.') }} komentar.
                                        </p>
                                    @endif
                                </div>
                            @endif

                            <div class="mt-6 text-center shrink-0">
                                <a href="{{ event_url($registration->eventner, 'vote') }}" class="text-xs font-bold text-primary hover:underline inline-flex items-center gap-1 text-decoration-none">
                                    Lihat Klasemen Vote <i class="ti ti-arrow-right text-[10px]"></i>
                                </a>
                            </div>
                        </div>
                    @endif
                </div>
            @endif

            </div>

            {{-- ========== TAB NILAI & STATUS ========== --}}
            <div x-show="activeTab === 'nilai'" x-cloak class="flex flex-col gap-5">
            {{-- ========== EVALUASI & CATATAN SUARA DEWAN JURI ========== --}}
            @if($this->judgeNotes->isNotEmpty())
                <div class="surface-card p-6">
                    <div class="flex items-center justify-between gap-3 mb-4">
                        <div class="flex items-center gap-3">
                            <div class="flex h-10 w-10 items-center justify-center rounded-xl bg-primary/10 text-primary shrink-0">
                                <i class="ti ti-microphone text-xl"></i>
                            </div>
                            <div>
                                <h3 class="font-display text-sm font-bold text-deep-slate mb-0.5">Evaluasi &amp; Catatan Suara Dewan Juri</h3>
                                <p class="text-xs text-on-surface-variant font-medium m-0">
                                    Rekaman evaluasi suara dan catatan langsung dari dewan juri khusus untuk kontingen Anda.
                                </p>
                            </div>
                        </div>
                        <span class="chip bg-primary/10 text-primary py-0.5 px-2.5 text-xs font-bold leading-normal">
                            {{ $this->judgeNotes->count() }} Catatan
                        </span>
                    </div>

                    <div class="grid gap-4 md:grid-cols-2">
                        @foreach($this->judgeNotes as $note)
                            <div class="rounded-2xl border border-outline-variant/30 bg-surface-container-low p-4 flex flex-col justify-between"
                                 @if($note->audio_url)
                                     x-data="noteAudioPlayer('{{ $note->audio_url }}', {{ (int) $note->duration_seconds }})"
                                 @endif>

                                <div>
                                    {{-- Header Juri --}}
                                    <div class="flex items-center gap-3 mb-3">
                                        @if($note->judge?->photo)
                                            <img src="{{ asset('storage/' . $note->judge->photo) }}" alt="{{ $note->judge->name }}"
                                                 class="h-10 w-10 rounded-full object-cover border border-outline-variant/30 shadow-sm shrink-0">
                                        @else
                                            <div class="flex h-10 w-10 items-center justify-center rounded-full bg-primary/10 text-primary border border-primary/20 shrink-0">
                                                <i class="ti ti-user text-lg"></i>
                                            </div>
                                        @endif
                                        <div class="min-w-0 flex-1">
                                            <h4 class="text-xs font-bold text-deep-slate leading-tight m-0 truncate">
                                                {{ $note->judge?->name ?? 'Dewan Juri' }}
                                            </h4>
                                            <p class="text-[10px] text-on-surface-variant m-0 mt-0.5">
                                                {{ $note->competitionRound ? 'Babak ' . $note->competitionRound->name : 'Dewan Juri Penilai' }}
                                            </p>
                                        </div>
                                    </div>

                                    {{-- Voice Note Player --}}
                                    @if($note->audio_url)
                                        <div class="bg-white rounded-xl border border-outline-variant/30 p-2.5 mb-3 flex items-center gap-3 shadow-xs">
                                            <button type="button" @click="togglePlay()"
                                                    class="flex h-9 w-9 shrink-0 items-center justify-center rounded-full bg-primary text-white shadow-xs hover:brightness-110 active:scale-95 transition cursor-pointer">
                                                <i class="ti text-base" :class="isPlaying ? 'ti-player-pause' : 'ti-player-play'"></i>
                                            </button>

                                            <div class="flex-1 min-w-0">
                                                <div class="w-full bg-slate-100 rounded-full h-1.5 cursor-pointer relative overflow-hidden"
                                                     @click="seek($event)">
                                                    <div class="bg-primary h-1.5 rounded-full transition-all duration-100"
                                                         :style="`width: ${progress}%`"></div>
                                                </div>
                                                <div class="flex justify-between items-center mt-1 text-[10px] text-on-surface-variant font-mono">
                                                    <span x-text="formatTime(currentTime)">00:00</span>
                                                    <span>{{ $note->formatted_duration }}</span>
                                                </div>
                                            </div>

                                            <span class="inline-flex items-center gap-1 text-[10px] font-bold text-primary bg-primary/5 px-2 py-1 rounded-md shrink-0">
                                                <i class="ti ti-volume"></i> Audio
                                            </span>
                                        </div>
                                    @endif

                                    {{-- Catatan Teks (jika ada) --}}
                                    @if($note->notes)
                                        <div class="bg-white/80 rounded-xl border border-outline-variant/20 p-3 text-xs text-deep-slate italic leading-relaxed">
                                            &ldquo;{{ $note->notes }}&rdquo;
                                        </div>
                                    @endif
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>
            @endif

            {{-- Link Rincian Nilai Resmi (tanpa border tebal di atas) --}}
            @if($registration->eventner && $registration->is_finalized)
                <div class="rounded-2xl border border-outline-variant/65 bg-white p-5 shadow-[0_6px_22px_rgba(17,24,39,0.04)]">
                    <div class="flex flex-col sm:flex-row items-start sm:items-center justify-between gap-4">
                        <div class="flex items-center gap-3">
                            <div class="flex h-10 w-10 items-center justify-center rounded-xl bg-primary/10 text-primary shrink-0">
                                <i class="ti ti-chart-bar text-xl"></i>
                            </div>
                            <div>
                                <h3 class="font-display text-sm font-bold text-deep-slate mb-0.5">Rincian Nilai Resmi</h3>
                                <p class="text-xs text-on-surface-variant font-medium leading-normal m-0">
                                    Lihat rekapitulasi poin dan rincian kriteria nilai dewan juri di halaman hasil resmi.
                                </p>
                            </div>
                        </div>
                        <a href="{{ event_url($registration->eventner, 'results') . '/' . $registration->id }}"
                           target="_blank"
                           class="inline-flex items-center justify-center gap-1.5 px-4 py-2 rounded-xl bg-primary text-white font-bold text-xs hover:brightness-105 transition-colors shrink-0 text-decoration-none">
                            <span>Buka Rincian Nilai</span>
                            <i class="ti ti-external-link"></i>
                        </a>
                    </div>
                </div>
            @endif

            {{-- Active Category Header --}}
            <div class="surface-card overflow-hidden">
                <div class="bg-primary/5 px-5 py-3 border-b border-outline-variant/40">
                    <h3 class="font-display text-sm font-bold text-primary inline-flex items-center gap-1.5 mb-0">
                        <i class="ti ti-medal"></i> {{ $registration->competitionCategory->full_name }}
                    </h3>
                </div>
                <div class="p-4 px-5">
                    <div class="flex flex-wrap items-center gap-2">
                        <span class="inline-flex items-center gap-1 rounded-md bg-surface-container px-2.5 py-1 text-xs font-semibold text-deep-slate border border-outline-variant/30">
                            <i class="ti ti-school text-on-surface-variant"></i> {{ $registration->display_name }}
                        </span>
                        @if($registration->nama_pelatih)
                            <span class="inline-flex items-center gap-1 rounded-md bg-surface-container px-2.5 py-1 text-xs font-semibold text-deep-slate border border-outline-variant/30">
                                <i class="ti ti-user text-on-surface-variant"></i> {{ $this->labelSumber('nama_pelatih') ?? 'Pelatih' }}: {{ $registration->nama_pelatih }}
                            </span>
                        @endif
                        @if($registration->participants->count() > 0)
                            <span class="inline-flex items-center gap-1 rounded-md bg-surface-container px-2.5 py-1 text-xs font-semibold text-deep-slate border border-outline-variant/30">
                                <i class="ti ti-users-group text-on-surface-variant"></i> {{ $registration->participants->count() }} Anggota
                            </span>
                        @endif
                        @if($registration->total_fee && $registration->payment_status !== 'free')
                            <span class="inline-flex items-center gap-1 rounded-md bg-emerald-500/10 px-2.5 py-1 text-xs font-semibold text-emerald-600 border border-emerald-500/20">
                                Rp {{ number_format($registration->total_fee, 0, ',', '.') }}
                            </span>
                        @endif
                    </div>
                </div>
            </div>
            </div>

            {{-- ========== TAB PEMBAYARAN ========== --}}
            <div x-show="activeTab === 'bayar'" x-cloak class="flex flex-col gap-5">
            {{-- Payment Section (tanpa border tebal di atas) --}}
            @if($registration->total_fee > 0 || $registration->payment_status === 'unpaid' || $registration->payment_status === 'pending_verification' || $registration->payment_status === 'dp_paid')
                <div class="rounded-2xl border border-outline-variant/65 bg-white overflow-hidden shadow-[0_6px_22px_rgba(17,24,39,0.04)]">
                    <div class="px-5 py-4 border-b border-outline-variant/40 flex items-center gap-2.5">
                        <span class="flex h-9 w-9 items-center justify-center rounded-xl bg-emerald-500/10 text-emerald-600 shrink-0">
                            <i class="ti ti-wallet text-lg"></i>
                        </span>
                        <h3 class="font-display text-sm sm:text-base font-extrabold text-deep-slate mb-0">
                            Pembayaran Biaya Pendaftaran
                        </h3>
                    </div>
                    <div class="p-5">
                        @php
                            $bankAccounts = $registration->eventner->activeBankAccounts;
                            $sisaTagihan = $registration->sisaTagihan();
                            $targetDp = $registration->targetDp();
                            $riwayatBayar = $registration->registrationPayments;
                            $adaMenunggu = $riwayatBayar->contains(fn ($b) => $b->isPending());
                            $sudahDp = $registration->sudahDp();
                            $persenLunas = (float) $registration->total_fee > 0
                                ? min(100, round((float) $registration->amount_paid / (float) $registration->total_fee * 100))
                                : 0;
                        @endphp

                        @if($registration->payment_status === 'paid')
                            <div class="p-4 rounded-xl bg-emerald-500/10 border border-emerald-500/20 text-emerald-600 text-sm font-semibold flex items-center gap-2">
                                <i class="ti ti-circle-check-filled"></i>
                                <div>
                                    Pembayaran sudah diverifikasi panitia pada {{ $registration->payment_verified_at ? \Carbon\Carbon::parse($registration->payment_verified_at)->translatedFormat('d M Y H:i') : '—' }}.
                                    <span class="block mt-1 text-xs font-medium text-emerald-700/90">Invoice dapat diunduh di kartu <strong>Dokumen &amp; Unduhan</strong> di atas.</span>
                                </div>
                            </div>
                        @else
                            {{-- Ringkasan pembayaran: hanya muncul setelah ada uang
                                 yang benar-benar diverifikasi. --}}
                            @if($sudahDp)
                                <div class="p-4 rounded-xl bg-emerald-500/5 border border-emerald-500/20 mb-5">
                                    <div class="flex flex-wrap items-center justify-between gap-2 mb-3">
                                        <span class="text-[10px] text-emerald-700 font-bold uppercase tracking-wider">Sudah Dibayar</span>
                                        <span class="text-sm font-extrabold text-emerald-700">Rp {{ number_format((float) $registration->amount_paid, 0, ',', '.') }}</span>
                                    </div>
                                    <div class="flex flex-wrap items-center justify-between gap-2 mb-2">
                                        <span class="text-[10px] text-amber-700 font-bold uppercase tracking-wider">Sisa Tagihan</span>
                                        <span class="text-sm font-extrabold text-amber-700">Rp {{ number_format($sisaTagihan, 0, ',', '.') }}</span>
                                    </div>
                                    <div class="h-2 rounded-full bg-surface-container overflow-hidden">
                                        <div class="h-full bg-emerald-500" style="width: {{ $persenLunas }}%"></div>
                                    </div>
                                    <span class="text-[10px] text-on-surface-variant block mt-1.5">{{ $persenLunas }}% dari total Rp {{ number_format($registration->total_fee, 0, ',', '.') }}.</span>

                                    @if($registration->dp_deadline)
                                        <span class="text-[11px] font-semibold block mt-2 {{ $registration->lewatTenggatDp() ? 'text-red-600' : 'text-on-surface-variant' }}">
                                            <i class="ti ti-{{ $registration->lewatTenggatDp() ? 'alert-triangle' : 'calendar-event' }}"></i>
                                            @if($registration->lewatTenggatDp())
                                                Tenggat pelunasan {{ \Carbon\Carbon::parse($registration->dp_deadline)->translatedFormat('d M Y') }} sudah lewat. Segera lunasi atau hubungi panitia.
                                            @else
                                                Lunasi paling lambat {{ \Carbon\Carbon::parse($registration->dp_deadline)->translatedFormat('d M Y') }}.
                                            @endif
                                        </span>
                                    @endif
                                </div>
                            @endif

                            {{-- Riwayat pembayaran: jejak tiap bukti yang pernah dikirim. --}}
                            @if($riwayatBayar->isNotEmpty())
                                <div class="mb-5">
                                    <h4 class="text-sm font-bold text-deep-slate mb-2">Riwayat Pembayaran</h4>
                                    <div class="rounded-xl border border-outline-variant/40 overflow-x-auto">
                                        <table class="w-full text-xs min-w-[420px]">
                                            <tbody>
                                                @foreach($riwayatBayar as $bayar)
                                                    <tr class="border-b border-outline-variant/30 last:border-b-0">
                                                        <td class="p-2.5 font-semibold text-deep-slate">{{ $bayar->labelJenis() }}</td>
                                                        <td class="p-2.5 text-on-surface-variant">{{ $bayar->created_at?->translatedFormat('d M Y') }}</td>
                                                        <td class="p-2.5 text-right font-bold text-deep-slate">Rp {{ number_format((float) $bayar->amount, 0, ',', '.') }}</td>
                                                        <td class="p-2.5 text-right">
                                                            @if($bayar->isVerified())
                                                                <span class="inline-flex items-center gap-1 rounded-md bg-emerald-500/10 text-emerald-700 px-2 py-0.5 font-bold"><i class="ti ti-circle-check"></i> Diterima</span>
                                                            @elseif($bayar->isPending())
                                                                <span class="inline-flex items-center gap-1 rounded-md bg-amber-500/10 text-amber-700 px-2 py-0.5 font-bold"><i class="ti ti-clock"></i> Menunggu</span>
                                                            @else
                                                                <span class="inline-flex items-center gap-1 rounded-md bg-red-500/10 text-red-600 px-2 py-0.5 font-bold"><i class="ti ti-x"></i> Ditolak</span>
                                                            @endif
                                                        </td>
                                                    </tr>
                                                    @if($bayar->status === 'rejected' && $bayar->rejection_reason)
                                                        <tr class="border-b border-outline-variant/30 last:border-b-0 bg-red-500/5">
                                                            <td colspan="4" class="p-2.5 text-[11px] text-red-600 font-semibold">Alasan: {{ $bayar->rejection_reason }}</td>
                                                        </tr>
                                                    @endif
                                                @endforeach
                                            </tbody>
                                        </table>
                                    </div>
                                </div>
                            @endif

                            @if($adaMenunggu)
                                <div class="p-4 rounded-xl bg-amber-500/10 border border-amber-500/20 text-amber-700 text-sm font-semibold flex items-start gap-2">
                                    <i class="ti ti-clock-filled mt-0.5"></i>
                                    <div>
                                        Bukti pembayaran Anda sudah diunggah. Menunggu verifikasi panitia.
                                    </div>
                                </div>
                            @else
                                {{-- Seluruh kartu pembayaran diikat langsung ke Livewire.
                                     Sebelumnya pilihan DP dan nominal dititipkan ke state
                                     Alpine lewat `@entangle(...).defer`. Itu rapuh di sini:
                                     mengunggah bukti transfer memicu request Livewire
                                     tersendiri, blok ini dirender ulang, dan nilai yang
                                     belum sempat terkirim hilang — akibatnya validasi
                                     selalu bilang "wajib diisi" walau sudah diketik. --}}
                                <div class="grid gap-5 md:grid-cols-2">
                                    <div>
                                        <h4 class="text-sm font-bold text-deep-slate mb-3">Tagihan Pendaftaran</h4>
                                        <div class="bg-emerald-500/5 border border-emerald-500/20 rounded-xl p-5 text-center">
                                            <span class="text-[10px] text-emerald-600 font-bold uppercase tracking-wider block">{{ $sudahDp ? 'Sisa Tagihan' : 'Total Biaya Pendaftaran' }}</span>
                                            <h2 class="text-2xl font-extrabold text-emerald-600 m-0">Rp {{ number_format($sisaTagihan, 0, ',', '.') }}</h2>
                                        </div>

                                        {{-- Pilihan DP hanya muncul bila panitia menyalakannya
                                             untuk tingkat ini. Default-nya mati, jadi portal
                                             event biasa tidak berubah sama sekali. --}}
                                        @if($targetDp !== null)
                                            <div class="mt-4">
                                                <h4 class="text-sm font-bold text-deep-slate mb-2">Cara Pembayaran</h4>
                                                <label class="flex gap-2 items-start p-3 rounded-xl border mb-2 cursor-pointer {{ $modeBayar === 'dp' ? 'border-emerald-500 bg-emerald-500/5' : 'border-outline-variant/40' }}">
                                                    <input type="radio" name="modeBayar" value="dp" class="mt-1" wire:model.live="modeBayar">
                                                    <span class="text-xs leading-normal">
                                                        <strong class="block text-deep-slate">Bayar DP dulu</strong>
                                                        <span class="text-on-surface-variant">Rp {{ number_format($targetDp, 0, ',', '.') }} sekarang, sisa Rp {{ number_format($sisaTagihan - $targetDp, 0, ',', '.') }} menyusul.</span>
                                                    </span>
                                                </label>
                                                <label class="flex gap-2 items-start p-3 rounded-xl border cursor-pointer {{ $modeBayar === 'penuh' ? 'border-emerald-500 bg-emerald-500/5' : 'border-outline-variant/40' }}">
                                                    <input type="radio" name="modeBayar" value="penuh" class="mt-1" wire:model.live="modeBayar">
                                                    <span class="text-xs leading-normal">
                                                        <strong class="block text-deep-slate">Bayar penuh</strong>
                                                        <span class="text-on-surface-variant">Rp {{ number_format($sisaTagihan, 0, ',', '.') }} sekaligus.</span>
                                                    </span>
                                                </label>
                                            </div>
                                        @endif

                                        @if($bankAccounts->isNotEmpty())
                                            <div class="mt-4">
                                                <h4 class="text-sm font-bold text-deep-slate mb-2">Transfer ke Rekening:</h4>
                                                @foreach($bankAccounts as $bank)
                                                    <div class="bg-surface-container-low border border-outline-variant/40 rounded-xl p-3.5 mb-2 last:mb-0">
                                                        <div class="flex justify-between items-center">
                                                            <div>
                                                                <span class="text-xs font-bold text-deep-slate block">{{ $bank->bank_name }}</span>
                                                                <span class="text-sm font-mono font-extrabold text-deep-slate block mt-0.5">{{ $bank->account_number }}</span>
                                                                <span class="text-[10px] text-on-surface-variant block">a.n. {{ $bank->account_name }}</span>
                                                            </div>
                                                        </div>
                                                    </div>
                                                @endforeach
                                            </div>
                                        @endif
                                    </div>

                                    <div>
                                        <h4 class="text-sm font-bold text-deep-slate mb-3">Upload Bukti Transfer</h4>
                                        <p class="text-xs text-on-surface-variant font-medium mb-4 leading-normal">
                                            Setelah melakukan transfer, upload bukti pembayaran untuk diverifikasi panitia.
                                        </p>

                                        <div class="mb-4">
                                            <label class="text-xs font-bold text-deep-slate block mb-1">
                                                Nominal yang ditransfer <span class="text-red-500">*</span>
                                            </label>
                                            <div class="flex items-center gap-2">
                                                <span class="text-xs font-bold text-on-surface-variant">Rp</span>
                                                {{-- `blur`, bukan `live.debounce`: nilainya harus sudah
                                                     tersimpan di server SEBELUM peserta menekan area
                                                     unggah atau tombol kirim. Kedua klik itu lebih dulu
                                                     memindahkan fokus dari kolom ini, jadi blur selalu
                                                     terjadi tepat sebelum request mana pun berjalan —
                                                     tidak ada jendela waktu yang bisa kalah balapan. --}}
                                                <input type="number" min="1" step="1000" required
                                                    wire:model.blur="paymentNominal"
                                                    placeholder="Isi nominal sesuai bukti transfer"
                                                    class="form-control w-full rounded-lg border border-outline-variant/50 px-3 py-2 text-sm font-semibold">
                                            </div>
                                            @error('paymentNominal') <span class="text-red-500 text-xs font-semibold mt-1 block">{{ $message }}</span> @enderror
                                            <span class="text-[10px] text-on-surface-variant block mt-1">
                                                Isi sesuai angka pada bukti transfer Anda. Panitia memverifikasi dari mutasi rekening, jadi nominal yang berbeda tetap tercatat apa adanya.
                                            </span>
                                        </div>

                                        <div wire:ignore wire:key="pond-{{ $activeRegId }}-payment" x-data="{ pond: null }" x-init="
                                            pond = FilePond.create($refs.paymentProof, {
                                                credits: false,
                                                labelIdle: 'Tarik & Letakkan gambar atau <span class=\'filepond--label-action\'>Pilih File</span>',
                                                server: {
                                                    process: (fieldName, file, metadata, load, error, progress, abort, transfer, options) => {
                                                        @this.upload('paymentProof', file, load, error, progress)
                                                    },
                                                    revert: (filename, load) => {
                                                        @this.removeUpload('paymentProof', filename, load)
                                                    },
                                                },
                                            });
                                        ">
                                            <input type="file" x-ref="paymentProof" accept="image/*">
                                        </div>
                                        @error('paymentProof') <span class="text-red-500 text-xs font-semibold mt-1 block">{{ $message }}</span> @enderror

                                        <button wire:click="submitPaymentProof" class="btn-primary w-full mt-4 py-3 px-6 font-bold text-sm inline-flex items-center justify-center gap-1.5 cursor-pointer">
                                            <i class="ti ti-upload"></i> {{ $sudahDp ? 'Kirim Bukti Pelunasan' : 'Kirim Bukti Pembayaran' }}
                                        </button>
                                    </div>
                                </div>
                            @endif
                        @endif
                    </div>
                </div>
            @else
                <div class="surface-card p-6 text-center">
                    <div class="inline-flex h-12 w-12 items-center justify-center rounded-2xl bg-emerald-50 text-emerald-600 mb-3">
                        <i class="ti ti-circle-check text-2xl"></i>
                    </div>
                    <h3 class="font-display text-base font-bold text-deep-slate mb-1">Tidak Ada Tagihan Pembayaran</h3>
                    <p class="text-xs text-on-surface-variant mb-0">Pendaftaran kategori ini gratis atau pembayaran Anda sudah selesai diverifikasi.</p>
                </div>
            @endif
            </div>

            {{-- ========== TAB DATA: FORM INPUT & BERKAS ========== --}}
            <div x-show="activeTab === 'data'" x-cloak class="flex flex-col gap-5">
            {{-- BOOKING STATE: TM Info Box --}}
            @if($registration->status_berkas === 'booking')
                <div class="surface-card p-5 border border-primary/20">
                    <h3 class="font-display text-base font-bold text-deep-slate inline-flex items-center gap-2 mb-3">
                        <i class="ti ti-info-circle text-primary"></i> Lengkapi Data &amp; Konfirmasi
                    </h3>

                    @if($registration->formulirTerbuka())
                        <div class="p-4 rounded-xl bg-emerald-500/5 border border-emerald-500/15 text-xs text-emerald-800 leading-relaxed font-semibold">
                            <i class="ti ti-circle-check"></i>
                            @if($registration->isPaid())
                                Pembayaran pendaftaran sudah lunas, jadi pengisian data sudah dibuka lebih awal —
                                tidak perlu menunggu Technical Meeting. Silakan lengkapi berkas dan data pasukan di
                                bawah ini, kemudian tekan tombol <strong>"Konfirmasi &amp; Kirim"</strong> untuk
                                memproses berkas ke Panitia.
                            @elseif($registration->sudahDp() && !$registration->bolehFinalisasi())
                                Uang muka pendaftaran sudah diterima, jadi pengisian data sudah dibuka lebih awal.
                                Silakan lengkapi berkas dan data pasukan di bawah ini. Tombol
                                <strong>"Konfirmasi &amp; Kirim"</strong> baru aktif setelah sisa tagihan
                                <strong>Rp {{ number_format($registration->sisaTagihan(), 0, ',', '.') }}</strong>
                                dilunasi dan diverifikasi panitia, atau setelah Technical Meeting.
                            @else
                                Masa Technical Meeting telah dilaksanakan. Silakan lengkapi berkas dan data pasukan di bawah ini, kemudian tekan tombol <strong>"Konfirmasi &amp; Kirim"</strong> untuk memproses berkas ke Panitia.
                            @endif
                        </div>
                    @else
                        <div class="p-4 rounded-xl bg-amber-500/5 border border-amber-500/15 text-xs text-amber-800 leading-relaxed font-semibold">
                            <i class="ti ti-clock"></i>
                            Konfirmasi pendaftaran baru dibuka setelah Technical Meeting selesai dilaksanakan pada:
                            <strong class="text-deep-slate block mt-1">{{ \Carbon\Carbon::parse($registration->eventner->technical_meeting)->translatedFormat('d F Y, H:i') }} WIB</strong>
                            Anda tetap dapat melengkapi draf data pasukan di bawah ini terlebih dahulu.
                        </div>
                    @endif
                </div>
            @endif

            {{-- Form Area --}}
            @if($registration->status_berkas === 'Terverifikasi')
                @if($registration->verification_method === 'hardcopy')
                    {{-- Hardcopy Verified View: Bersih, ringkas, tanpa baris berkas digital & tabel kosong --}}
                    <div class="surface-card overflow-hidden">
                        <div class="bg-surface-container px-5 py-4 border-b border-outline-variant/40 flex flex-wrap items-center justify-between gap-2">
                            <h3 class="font-display text-base font-bold text-deep-slate inline-flex items-center gap-2 mb-0">
                                <i class="ti ti-shield-check text-emerald-600"></i> Status Pendaftaran: Terverifikasi (Hardcopy)
                            </h3>
                            <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-xs font-bold bg-emerald-500/10 text-emerald-700 border border-emerald-500/30">
                                <i class="ti ti-file-check"></i> Berkas Fisik Sah
                            </span>
                        </div>
                        <div class="p-5 sm:p-6 space-y-5">
                            {{-- Ringkasan Data Utama Pendaftaran --}}
                            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 text-sm">
                                <div class="p-4 rounded-xl bg-surface-container-low border border-outline-variant/30">
                                    <span class="text-xs text-on-surface-variant block mb-1 font-semibold">Kategori Lomba</span>
                                    <strong class="text-deep-slate text-sm font-bold">{{ $registration->competitionCategory->full_name }}</strong>
                                </div>
                                <div class="p-4 rounded-xl bg-surface-container-low border border-outline-variant/30">
                                    <span class="text-xs text-on-surface-variant block mb-1 font-semibold">Sekolah / Kontingen</span>
                                    <strong class="text-deep-slate text-sm font-bold">{{ $registration->display_name }}</strong>
                                    @if($registration->npsn)
                                        <span class="text-xs text-on-surface-variant block mt-0.5 font-mono">NPSN: {{ $registration->npsn }}</span>
                                    @endif
                                </div>
                                <div class="p-4 rounded-xl bg-surface-container-low border border-outline-variant/30">
                                    <span class="text-xs text-on-surface-variant block mb-1 font-semibold">Pelatih / Penanggung Jawab</span>
                                    <strong class="text-deep-slate text-sm font-bold">{{ $registration->nama_pelatih ?: '-' }}</strong>
                                    @if($registration->no_hp)
                                        <span class="text-xs text-on-surface-variant block mt-0.5">No. HP / WA: {{ $registration->no_hp }}</span>
                                    @endif
                                </div>
                                <div class="p-4 rounded-xl bg-surface-container-low border border-outline-variant/30">
                                    <span class="text-xs text-on-surface-variant block mb-1 font-semibold">Verifikasi Sekretariat</span>
                                    <div class="text-xs text-emerald-700 font-bold flex items-center gap-1.5">
                                        <i class="ti ti-circle-check"></i> Berkas Fisik (Hardcopy) Terverifikasi di Meja Panitia
                                    </div>
                                    @if($registration->verification_notes)
                                        <span class="text-xs text-on-surface-variant block mt-1 italic">
                                            Catatan: "{{ $registration->verification_notes }}"
                                        </span>
                                    @endif
                                </div>
                            </div>

                            {{-- Danton: Hanya tampil jika diisi --}}
                            @if($registration->danton_nama)
                                <div class="p-4 rounded-xl bg-surface-container-low border border-outline-variant/30">
                                    <span class="text-xs text-on-surface-variant block mb-2 font-bold uppercase tracking-wider">Komandan Pasukan (Danton)</span>
                                    <div class="flex items-center gap-3">
                                        @if($registration->danton_foto)
                                            <img src="{{ asset('storage/' . $registration->danton_foto) }}" class="h-10 w-10 rounded-lg object-cover border border-outline-variant/30">
                                        @endif
                                        <div>
                                            <strong class="text-deep-slate block text-sm">{{ $registration->danton_nama }}</strong>
                                            @if($registration->danton_nisn)
                                                <span class="text-xs text-on-surface-variant">NISN: {{ $registration->danton_nisn }}</span>
                                            @endif
                                        </div>
                                    </div>
                                </div>
                            @endif

                            {{-- Daftar Pasukan: Hanya tampil jika ada data anggota pasukan --}}
                            @if($registration->participants->isNotEmpty())
                                @php
                                    $grupPeserta = $this->groupFields->first();
                                    $subNama = $grupPeserta?->subField('nama');
                                    $subNisn = $grupPeserta?->subField('nisn');
                                @endphp
                                <div class="border border-outline-variant/40 rounded-xl overflow-hidden">
                                    <div class="bg-surface-container px-4 py-2.5 border-b border-outline-variant/40">
                                        <h4 class="font-display text-xs font-bold text-deep-slate inline-flex items-center gap-1.5 mb-0">
                                            <i class="ti ti-users-group"></i> {{ $grupPeserta?->label ?? 'Daftar Pasukan' }} ({{ $registration->participants->count() }} Anggota)
                                        </h4>
                                    </div>
                                    <div class="overflow-x-auto">
                                        <table class="w-full text-xs border-collapse text-left">
                                            <thead class="bg-surface-container-low border-b border-outline-variant/30 font-bold text-deep-slate">
                                                <tr>
                                                    <th class="px-4 py-2 text-center w-10">No</th>
                                                    <th class="px-4 py-2">{{ $subNama['label'] ?? 'Nama Lengkap' }}</th>
                                                    <th class="px-4 py-2 w-36">{{ $subNisn['label'] ?? 'NISN' }}</th>
                                                </tr>
                                            </thead>
                                            <tbody class="divide-y divide-outline-variant/30">
                                                @foreach($registration->participants as $index => $p)
                                                    <tr>
                                                        <td class="px-4 py-2.5 text-center text-on-surface-variant font-medium">{{ $index + 1 }}</td>
                                                        <td class="px-4 py-2.5 font-bold text-deep-slate">{{ $p->nama }}</td>
                                                        <td class="px-4 py-2.5 text-on-surface-variant font-medium">{{ $p->nisn ?: '-' }}</td>
                                                    </tr>
                                                @endforeach
                                            </tbody>
                                        </table>
                                    </div>
                                </div>
                            @endif

                            {{-- Kartu Status Sah --}}
                            <div class="p-4 rounded-xl bg-emerald-500/10 border border-emerald-500/20">
                                <div class="text-sm font-bold text-emerald-800 flex items-center gap-2">
                                    <i class="ti ti-shield-check text-base"></i> DATA TERVERIFIKASI BERKAS FISIK (HARDCOPY)
                                </div>
                                <p class="text-xs text-emerald-700/90 mt-1 mb-0">
                                    Data pendaftaran resmi dan berkas fisik telah diserahkan serta diverifikasi langsung di meja panitia. Formulir dan berkas fisik sah tersimpan di sekretariat panitia.
                                </p>
                            </div>
                        </div>
                    </div>
                @else
                    {{-- Verified Data Table View (Locked/Read Only untuk Digital Track) --}}
                    <div class="surface-card overflow-hidden">
                        <div class="bg-surface-container px-5 py-4 border-b border-outline-variant/40">
                            <h3 class="font-display text-base font-bold text-deep-slate inline-flex items-center gap-2">
                                <i class="ti ti-shield-check text-emerald-600"></i> Data Pendaftaran Terverifikasi
                            </h3>
                        </div>
                        <div class="overflow-x-auto">
                            <table class="w-full text-sm border-collapse text-left">
                                <tbody class="divide-y divide-outline-variant/30">
                                    <tr>
                                        <th class="px-5 py-3.5 bg-surface-container-low text-on-surface-variant font-bold w-1/3">Kategori Lomba</th>
                                        <td class="px-5 py-3.5 text-deep-slate font-bold">{{ $registration->competitionCategory->full_name }}</td>
                                    </tr>
                                    <tr>
                                        <th class="px-5 py-3.5 bg-surface-container-low text-on-surface-variant font-bold">{{ $this->labelSumber('nama_sekolah') ?? 'Nama Sekolah' }}</th>
                                        <td class="px-5 py-3.5 text-deep-slate font-bold">{{ $registration->display_name }}</td>
                                    </tr>
                                    <tr>
                                        <th class="px-5 py-3.5 bg-surface-container-low text-on-surface-variant font-bold">{{ \App\Models\RegistrationField::SECTIONS['pelatih'] }}</th>
                                        <td class="px-5 py-3.5">
                                            <div class="flex items-center gap-3">
                                                @if($registration->foto_pelatih)
                                                    <img src="{{ asset('storage/' . $registration->foto_pelatih) }}" class="h-11 w-11 rounded-lg object-cover border border-outline-variant/30 shadow-sm shrink-0">
                                                @endif
                                                <div>
                                                    <div class="font-bold text-deep-slate leading-tight mb-0.5">{{ $registration->nama_pelatih }}</div>
                                                    <span class="text-xs text-on-surface-variant block">{{ $this->labelSumber('no_hp') ?? 'No. HP' }}: {{ $registration->no_hp }}</span>
                                                </div>
                                            </div>
                                        </td>
                                    </tr>
                                    <tr>
                                        <th class="px-5 py-3.5 bg-surface-container-low text-on-surface-variant font-bold">Berkas Persyaratan</th>
                                        <td class="px-5 py-3.5">
                                            @php $berkasAda = $this->berkasFields->filter(fn ($b) => $b['path']); @endphp
                                            @if($berkasAda->isEmpty())
                                                <span class="text-xs text-on-surface-variant italic">Belum ada berkas diunggah.</span>
                                            @else
                                                <div class="flex flex-wrap gap-2">
                                                    @foreach($berkasAda as $berkas)
                                                        <a href="{{ $berkas['url'] }}" target="_blank" class="btn-ghost py-1.5 px-3 text-xs leading-normal font-bold inline-flex items-center gap-1 text-decoration-none">
                                                            <i class="ti {{ $berkas['field']->type === 'image' ? 'ti-photo' : 'ti-file-text' }}"></i> {{ $berkas['field']->label }}
                                                        </a>
                                                    @endforeach
                                                </div>
                                            @endif
                                        </td>
                                    </tr>
                                    <tr>
                                        <th class="px-5 py-3.5 bg-surface-container-low text-on-surface-variant font-bold">{{ \App\Models\RegistrationField::SECTIONS['danton'] }}</th>
                                        <td class="px-5 py-3.5">
                                            <div class="flex items-center gap-3">
                                                @if($registration->danton_foto)
                                                    <img src="{{ asset('storage/' . $registration->danton_foto) }}" class="h-11 w-11 rounded-lg object-cover border border-outline-variant/30 shadow-sm shrink-0">
                                                @endif
                                                <div>
                                                    <div class="font-bold text-deep-slate leading-tight mb-0.5">{{ $registration->danton_nama }}</div>
                                                    <span class="text-xs text-on-surface-variant block">{{ $this->barisField('danton_nisn')?->label ?? 'NISN' }}: {{ $registration->danton_nisn ?: '-' }}</span>
                                                </div>
                                            </div>
                                        </td>
                                    </tr>
                                    @foreach($this->textFields as $field)
                                        @php $nilaiTampil = $this->nilaiField($field); @endphp
                                        @continue($field->isFile() || $field->section !== 'umum')
                                        @continue($nilaiTampil === '')
                                        <tr wire:key="ro-{{ $field->id }}">
                                            <th class="px-5 py-3.5 bg-surface-container-low text-on-surface-variant font-bold">{{ $field->label }}</th>
                                            <td class="px-5 py-3.5 text-deep-slate font-medium">
                                                @if($field->type === 'select')
                                                    {{ collect($field->options ?? [])->firstWhere('value', $nilaiTampil)['label'] ?? $nilaiTampil }}
                                                @elseif($field->type === 'wilayah')
                                                    {{ \App\Services\WilayahService::nama($nilaiTampil) }}
                                                @else
                                                    {{ $nilaiTampil }}
                                                @endif
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>

                        @php
                            $grupPeserta = $this->groupFields->first();
                            $subNama = $grupPeserta?->subField('nama');
                            $subNisn = $grupPeserta?->subField('nisn');
                        @endphp
                        <div class="bg-surface-container px-5 py-3 border-t border-b border-outline-variant/40">
                            <h3 class="font-display text-sm font-bold text-deep-slate inline-flex items-center gap-1.5 mb-0">
                                <i class="ti ti-users-group"></i> {{ $grupPeserta?->label ?? 'Daftar Pasukan' }} ({{ $registration->participants->count() }} Anggota)
                            </h3>
                        </div>
                        <div class="overflow-x-auto">
                            <table class="w-full text-xs border-collapse text-left">
                                <thead class="bg-surface-container-low border-b border-outline-variant/30 font-bold text-deep-slate">
                                    <tr>
                                        <th class="px-5 py-2.5 text-center w-12">No</th>
                                        <th class="px-5 py-2.5 w-16">{{ $grupPeserta?->subField('foto')['label'] ?? 'Foto' }}</th>
                                        <th class="px-5 py-2.5">{{ $subNama['label'] ?? 'Nama Lengkap' }}</th>
                                        <th class="px-5 py-2.5 w-40">{{ $subNisn['label'] ?? 'NISN' }}</th>
                                    </tr>
                                </thead>
                                <tbody class="divide-y divide-outline-variant/30">
                                    @foreach($registration->participants as $index => $p)
                                        <tr>
                                            <td class="px-5 py-3 text-center text-on-surface-variant font-medium">{{ $index + 1 }}</td>
                                            <td class="px-5 py-3">
                                                @if($p->foto)
                                                    <img src="{{ asset('storage/' . $p->foto) }}" class="h-9 w-9 rounded object-cover border border-outline-variant/30 shadow-sm">
                                                @else
                                                    <div class="flex h-9 w-9 items-center justify-center rounded bg-outline-variant/20 text-on-surface-variant border border-outline-variant/30">
                                                        <i class="ti ti-user text-sm"></i>
                                                    </div>
                                                @endif
                                            </td>
                                            <td class="px-5 py-3 font-bold text-deep-slate text-sm">{{ $p->nama }}</td>
                                            <td class="px-5 py-3 text-on-surface-variant font-medium">{{ $p->nisn ?: '-' }}</td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    </div>

                    <div class="text-center mt-8">
                        <span class="inline-flex items-center gap-1.5 rounded-full bg-emerald-500/10 px-6 py-2.5 text-sm font-bold text-emerald-600 border border-emerald-500/25">
                            <i class="ti ti-circle-check-filled"></i> DATA TERVERIFIKASI PANITIA
                        </span>
                        <p class="text-xs font-semibold text-on-surface-variant mt-2 leading-normal">Data di atas adalah data resmi yang dikunci dan akan digunakan pada saat perlombaan. Formulir pendaftaran dapat diunduh di kartu <strong>Dokumen &amp; Unduhan</strong> di atas.</p>
                    </div>
                @endif
            @else

                {{-- FORM VIEW: (for non-verified/booking/rejected states) --}}
                @php
                    $isLocked = ($registration->is_finalized && $registration->status_berkas !== 'Ditolak');
                    $regStatus = $registration->eventner->registration_status ?? 'open';
                    // Satu gerbang: TM lewat, atau biaya pendaftaran sudah lunas.
                    // Lihat Registration::formulirTerbuka().
                    $formulirTerbuka = $registration->formulirTerbuka();
                    $showForm = $regStatus === 'open' || $formulirTerbuka;
                @endphp

                {{-- Kartu persiapan hanya untuk masa booking yang memang masih
                     terkunci. Begitu formulir terbuka (TM lewat atau sudah
                     lunas), kalimat "belum dibuka" di bawah jadi bohong. --}}
                @if($registration->status_berkas === 'booking' && !$showForm)
                    {{-- Booking Preparation Info (Data form is disabled on client unless TM is done) --}}
                    <div class="surface-card overflow-hidden">
                        <div class="bg-surface-container px-5 py-4 border-b border-outline-variant/40">
                            <h3 class="font-display text-base font-bold text-deep-slate inline-flex items-center gap-2">
                                <i class="ti ti-clipboard-list text-primary"></i>
                                Persiapan Data &amp; Berkas
                            </h3>
                        </div>
                        <div class="p-6">
                            <p class="text-sm text-on-surface-variant mb-6 leading-relaxed">Pengisian berkas &amp; anggota belum dibuka secara resmi. Silakan persiapkan berkas berikut untuk mempermudah proses input nanti:</p>

                            @php
                                // Daftar persiapan ini disusun dari definisi field
                                // event — panitia mengubah label di builder, isi
                                // pratinjau ikut berubah.
                                $teksPratinjau = $this->textFields->groupBy(fn ($f) => $f->section ?: 'umum');
                                $berkasPratinjau = collect($this->berkasFields)->groupBy(fn ($b) => $b['field']->section ?: 'umum');
                                $grupPratinjau = $this->groupFields->first();
                                $ikonPratinjau = ['umum' => 'ti-clipboard-text', 'pelatih' => 'ti-user', 'danton' => 'ti-medal-2'];
                            @endphp

                            <div class="grid gap-5 sm:grid-cols-2">
                                @foreach(\App\Models\RegistrationField::SECTIONS as $slug => $judulSection)
                                    @php
                                        $teksSection = $teksPratinjau->get($slug, collect());
                                        $berkasSection = $berkasPratinjau->get($slug, collect());
                                    @endphp
                                    @continue($teksSection->isEmpty() && $berkasSection->isEmpty())

                                    <div class="bg-primary/5 border border-primary/10 rounded-xl p-4 flex flex-col gap-3">
                                        <div class="flex items-center gap-2.5">
                                            <div class="flex h-8 w-8 items-center justify-center rounded-lg bg-primary/10 text-primary">
                                                <i class="ti {{ $ikonPratinjau[$slug] ?? 'ti-clipboard-text' }} text-base"></i>
                                            </div>
                                            <h4 class="font-display text-sm font-bold text-deep-slate m-0">{{ $judulSection }}</h4>
                                        </div>
                                        <ul class="list-disc pl-4 text-xs text-on-surface-variant space-y-1.5 leading-relaxed m-0 font-medium">
                                            @foreach($teksSection as $field)
                                                <li>{{ $field->label }}@if($field->is_required) <span class="text-red-500">*</span> @endif</li>
                                            @endforeach
                                            @foreach($berkasSection as $berkas)
                                                <li>
                                                    {{ $berkas['field']->label }} ({{ $berkas['field']->type === 'image' ? 'JPG/PNG' : 'PDF/JPG/PNG' }})
                                                    @if($berkas['field']->is_required) <span class="text-red-500">*</span> @endif
                                                </li>
                                            @endforeach
                                        </ul>
                                    </div>
                                @endforeach

                                @if($grupPratinjau)
                                    <div class="bg-emerald-500/5 border border-emerald-500/10 rounded-xl p-4 flex flex-col gap-3">
                                        <div class="flex items-center gap-2.5">
                                            <div class="flex h-8 w-8 items-center justify-center rounded-lg bg-emerald-500/10 text-emerald-600">
                                                <i class="ti ti-users-group text-base"></i>
                                            </div>
                                            <h4 class="font-display text-sm font-bold text-deep-slate m-0">{{ $grupPratinjau->label }}</h4>
                                        </div>
                                        <ul class="list-disc pl-4 text-xs text-on-surface-variant space-y-1.5 leading-relaxed m-0 font-medium">
                                            @foreach($grupPratinjau->sub_fields['items'] ?? [] as $sub)
                                                <li>{{ $sub['label'] }}@if($sub['is_required'] ?? false) <span class="text-red-500">*</span> @endif</li>
                                            @endforeach
                                        </ul>
                                    </div>
                                @endif
                            </div>

                            <div class="mt-5 p-4 bg-primary/5 rounded-xl border border-primary/20 text-xs text-primary leading-normal font-semibold">
                                <i class="ti ti-info-circle"></i> Simpan / bookmark link halaman portal pendaftaran mandiri ini. Anda dapat mengaksesnya kembali sewaktu-waktu.
                            </div>
                        </div>
                    </div>
                @endif

                @if($showForm)
                @php
                    // Kartu dirender per section, isinya loop field builder.
                    // Field yang dinonaktifkan panitia tidak muncul di sini —
                    // termasuk nama pelatih, foto pelatih, dan danton.
                    //
                    // Ketiga section builder (Data Pendaftaran, Data Pelatih,
                    // Danton) tampil ringkas — lihat SEKSI_BERMODAL: kartunya
                    // meringkas isian, pengubahannya lewat modal di bawah form.
                    $teksPerSection = $this->textFields->groupBy(fn ($f) => $f->section ?: 'umum');
                    $berkasPerSection = collect($this->berkasFields)->groupBy(fn ($b) => $b['field']->section ?: 'umum');
                    $grupPeserta = $this->groupFields->first();
                @endphp
                <fieldset {{ $isLocked ? 'disabled' : '' }} class="flex flex-col gap-6">

                    <form wire:submit.prevent="submit(false)" class="flex flex-col gap-6">
                        @foreach(\App\Models\RegistrationField::SECTIONS as $slug => $judulSection)
                            @php
                                $teksSection = $teksPerSection->get($slug, collect());
                                $berkasSection = $berkasPerSection->get($slug, collect());
                            @endphp
                            @continue($teksSection->isEmpty() && $berkasSection->isEmpty())

                            {{-- Kartu ringkas: menampilkan isian yang sekarang ada, dan
                                 pengubahannya lewat modal di bawah. Dengan begitu error
                                 satu section tidak membanjiri section lain, dan halaman
                                 tetap terbaca sekilas tanpa menggulir form panjang.
                                 Label tetap dicetak lengkap — pendaftar (dan tes yang
                                 menjaga kesetaraan dengan PDF) harus tetap melihat
                                 label yang dipasang panitia. --}}
                            @php
                                $wajibKosong = 0;
                                foreach ($teksSection as $fCheck) {
                                    if ($fCheck->is_required && $this->nilaiTampil($fCheck) === '') {
                                        $wajibKosong++;
                                    }
                                }
                                foreach ($berkasSection as $bCheck) {
                                    if ($bCheck['field']->is_required && ! $bCheck['path']) {
                                        $wajibKosong++;
                                    }
                                }
                            @endphp
                            <div class="rounded-2xl border border-outline-variant/65 bg-white overflow-hidden shadow-[0_6px_22px_rgba(17,24,39,0.04)]">
                                <div class="px-5 py-4 border-b border-outline-variant/40 flex justify-between items-center gap-3 flex-wrap">
                                    <div class="flex items-center gap-3">
                                        <span class="flex h-9 w-9 shrink-0 items-center justify-center rounded-xl {{ $slug === 'danton' ? 'bg-amber-500/10 text-amber-600' : 'bg-primary/10 text-primary' }}">
                                            <i class="ti {{ ['umum' => 'ti-clipboard-text', 'pelatih' => 'ti-user-check', 'danton' => 'ti-medal-2'][$slug] ?? 'ti-clipboard-text' }} text-lg"></i>
                                        </span>
                                        <h3 class="font-display text-sm sm:text-base font-extrabold text-deep-slate mb-0">
                                            {{ $judulSection }}
                                        </h3>
                                    </div>
                                    <div class="flex items-center gap-2">
                                        @if($wajibKosong > 0)
                                            <span class="rounded-full bg-amber-500/10 text-amber-700 border border-amber-500/25 px-2.5 py-0.5 text-[10.5px] font-bold">
                                                {{ $wajibKosong }} Wajib Kosong
                                            </span>
                                        @else
                                            <span class="rounded-full bg-emerald-500/10 text-emerald-700 border border-emerald-500/25 px-2.5 py-0.5 text-[10.5px] font-bold">
                                                <i class="ti ti-check"></i> Lengkap
                                            </span>
                                        @endif
                                        @unless($isLocked)
                                            <button type="button" wire:click="bukaModalSeksi('{{ $slug }}')" class="btn-ghost py-1.5 px-3 text-xs font-bold inline-flex items-center gap-1.5 cursor-pointer">
                                                <i class="ti ti-pencil"></i> Ubah
                                            </button>
                                        @endunless
                                    </div>
                                </div>
                                <div class="p-5 grid grid-cols-1 sm:grid-cols-2 gap-3">
                                    @foreach($teksSection as $field)
                                        @php
                                            $kunci = $this->propertiField($field) ?: 'fieldValues.' . $field->field_key;
                                            $isi = $this->nilaiTampil($field);

                                            $tampil = match ($field->type) {
                                                'select' => collect($field->options ?? [])
                                                    ->firstWhere('value', $isi)['label'] ?? $isi,
                                                'wilayah' => \App\Services\WilayahService::nama($isi),
                                                default => $isi,
                                            };
                                        @endphp
                                        <div wire:key="ringkas-{{ $field->id }}" class="flex items-start justify-between gap-2.5 rounded-xl border border-outline-variant/45 bg-surface px-3.5 py-2.5">
                                            <div class="min-w-0">
                                                <span class="text-[10.5px] font-bold text-on-surface-variant uppercase tracking-wider block">{{ $field->label }}</span>
                                                @if($tampil !== '')
                                                    <span class="text-sm font-bold text-deep-slate break-words mt-0.5 block">{{ $tampil }}</span>
                                                @else
                                                    <span class="text-sm italic text-on-surface-variant/70 mt-0.5 block">Belum diisi</span>
                                                @endif
                                                @error($kunci) <span class="text-red-500 text-xs font-semibold mt-1 block">{{ $message }}</span> @enderror
                                            </div>
                                            @if($field->is_required && $isi === '')
                                                <span class="shrink-0 rounded-full px-2 py-0.5 text-[10px] font-bold bg-amber-500/10 text-amber-700 border border-amber-500/25">Wajib</span>
                                            @endif
                                        </div>
                                    @endforeach

                                    @foreach($berkasSection as $berkas)
                                        @php $fieldBerkas = $berkas['field']; @endphp
                                        <div wire:key="ringkas-berkas-{{ $fieldBerkas->id }}" class="flex items-start justify-between gap-2.5 rounded-xl border border-outline-variant/45 bg-surface px-3.5 py-2.5">
                                            <div class="min-w-0">
                                                <span class="text-[10.5px] font-bold text-on-surface-variant uppercase tracking-wider block">{{ $fieldBerkas->label }}</span>
                                                @if($berkas['path'])
                                                    <span class="text-sm font-bold text-emerald-600 inline-flex items-center gap-1 mt-0.5">
                                                        <i class="ti ti-circle-check-filled"></i> Sudah diunggah
                                                        <a href="{{ $berkas['url'] }}" target="_blank" class="text-primary underline ml-1">Lihat</a>
                                                    </span>
                                                    @if($fieldBerkas->type === 'image')
                                                        <img src="{{ $berkas['url'] }}" class="mt-2 h-16 w-14 rounded-lg object-cover border border-outline-variant/30 shadow-xs" alt="{{ $fieldBerkas->label }}">
                                                    @endif
                                                @else
                                                    <span class="text-sm italic text-on-surface-variant/70 mt-0.5 block">Belum diunggah</span>
                                                @endif
                                                @error('fields.' . $fieldBerkas->id) <span class="text-red-500 text-xs font-semibold mt-1 block">{{ $message }}</span> @enderror
                                            </div>
                                            @if($fieldBerkas->is_required && ! $berkas['path'])
                                                <span class="shrink-0 rounded-full px-2 py-0.5 text-[10px] font-bold bg-amber-500/10 text-amber-700 border border-amber-500/25">Wajib</span>
                                            @endif
                                        </div>
                                    @endforeach
                                </div>
                            </div>
                        @endforeach

                        {{-- Anggota Pasukan — satu per satu lewat modal, daftar ringkas.
                             Sub-field tetap dibaca dari builder group: label, wajib,
                             dan jumlah minimal ikut definisi panitia. --}}
                        @php
                            $subAnggota = $grupPeserta?->sub_fields['items'] ?? [];
                            $minAnggota = $grupPeserta?->minRows() ?? 1;
                            $subFotoPeserta = $grupPeserta?->subField('foto');
                            $tambahAnggota = count($participants) < $minAnggota;
                        @endphp
                        @if($grupPeserta)
                        <div class="rounded-2xl border border-outline-variant/65 bg-white overflow-hidden shadow-[0_6px_22px_rgba(17,24,39,0.04)]">
                            <div class="px-5 py-4 border-b border-outline-variant/40 flex justify-between items-center gap-3 flex-wrap">
                                <div class="flex items-center gap-3">
                                    <span class="flex h-9 w-9 shrink-0 items-center justify-center rounded-xl bg-primary/10 text-primary">
                                        <i class="ti ti-users-group text-lg"></i>
                                    </span>
                                    <h3 class="font-display text-sm sm:text-base font-extrabold text-deep-slate mb-0">
                                        {{ $grupPeserta->label }}
                                    </h3>
                                </div>
                                <div class="flex items-center gap-2.5">
                                    @if(!$isLocked)
                                        <span class="rounded-full px-2.5 py-1 text-[11px] font-bold border {{ $tambahAnggota ? 'bg-amber-500/10 text-amber-700 border-amber-500/25' : 'bg-emerald-500/10 text-emerald-700 border-emerald-500/25' }}">
                                            {{ count($participants) }} / min. {{ $minAnggota }}
                                        </span>
                                        <button type="button" wire:click="bukaModalAnggota" class="btn-primary py-1.5 px-3.5 text-xs font-bold leading-normal inline-flex items-center gap-1 transition cursor-pointer">
                                            <i class="ti ti-plus"></i> Tambah Anggota
                                        </button>
                                    @else
                                        <span class="rounded-full px-2.5 py-1 text-[11px] font-bold border bg-surface-container text-on-surface-variant border-outline-variant/50">
                                            {{ count($participants) }} anggota
                                        </span>
                                    @endif
                                </div>
                            </div>

                            <div class="p-4 grid grid-cols-1 lg:grid-cols-2 gap-2.5">
                                @forelse($participants as $index => $participant)
                                    @php
                                        // Kekurangan dibaca dari sub-field yang memang
                                        // diwajibkan panitia — bukan dari daftar tetap.
                                        $kurang = [];
                                        foreach ($subAnggota as $sub) {
                                            if (!($sub['is_required'] ?? false)) continue;
                                            $nilai = ($sub['key'] ?? '') === 'foto'
                                                ? ($participant['foto'] ?? null) ?? ($participant['existing_foto'] ?? null)
                                                : trim((string) ($participant[$sub['key']] ?? ''));
                                            if (empty($nilai)) $kurang[] = $sub['label'] ?? 'Isian';
                                        }
                                        $fotoAnggota = $participant['existing_foto'] ?? null;
                                    @endphp
                                    <div wire:key="anggota-{{ $index }}-{{ $registration->id }}" class="flex items-center gap-3 rounded-xl border border-outline-variant/40 bg-surface-container-lowest px-3 py-2.5 flex-wrap">
                                        <span class="h-6 w-6 rounded-full bg-primary/10 text-primary flex items-center justify-center font-bold text-[11px] shrink-0">{{ $index + 1 }}</span>

                                        @if($subFotoPeserta)
                                            @if($fotoAnggota)
                                                <img src="{{ asset('storage/' . $fotoAnggota) }}" class="h-9 w-8 rounded object-cover border border-outline-variant/30 shrink-0" alt="{{ $subFotoPeserta['label'] }}">
                                            @else
                                                <span class="h-9 w-8 rounded border border-dashed border-outline-variant flex items-center justify-center text-[9px] text-on-surface-variant shrink-0">
                                                    <i class="ti ti-photo"></i>
                                                </span>
                                            @endif
                                        @endif

                                        <div class="flex-1 min-w-[140px]">
                                            <div class="text-sm font-bold text-deep-slate leading-tight">{{ $participant['nama'] ?: '(tanpa nama)' }}</div>
                                            <div class="text-[11px] text-on-surface-variant leading-tight mt-0.5">
                                                @if(trim((string) ($participant['nisn'] ?? '')) !== '')
                                                    NISN {{ $participant['nisn'] }}
                                                @else
                                                    tanpa NISN
                                                @endif
                                            </div>
                                        </div>

                                        @if(empty($kurang))
                                            <span class="rounded-full px-2.5 py-1 text-[10px] font-bold bg-emerald-500/10 text-emerald-700 border border-emerald-500/25 inline-flex items-center gap-1">
                                                <i class="ti ti-circle-check"></i> Lengkap
                                            </span>
                                        @else
                                            <span class="rounded-full px-2.5 py-1 text-[10px] font-bold bg-amber-500/10 text-amber-700 border border-amber-500/25 inline-flex items-center gap-1">
                                                <i class="ti ti-alert-circle"></i> {{ implode(', ', $kurang) }} kosong
                                            </span>
                                        @endif

                                        @if(!$isLocked)
                                            <div class="flex items-center gap-1.5">
                                                <button type="button" wire:click="bukaModalAnggota({{ $index }})" title="Ubah anggota" class="flex h-8 w-8 items-center justify-center rounded-lg border border-outline-variant/50 text-on-surface-variant hover:border-primary/40 hover:text-primary transition cursor-pointer">
                                                    <i class="ti ti-pencil"></i>
                                                </button>
                                                @if(count($participants) > 1)
                                                    <button type="button" wire:click="mintaHapusAnggota({{ $index }})" title="Hapus anggota" class="flex h-8 w-8 items-center justify-center rounded-lg border border-red-500/30 text-red-500 hover:bg-red-50 transition cursor-pointer">
                                                        <i class="ti ti-trash"></i>
                                                    </button>
                                                @endif
                                            </div>
                                        @endif
                                    </div>
                                @empty
                                    <div class="lg:col-span-2 rounded-xl border border-dashed border-outline-variant px-4 py-6 text-center">
                                        <p class="text-xs font-semibold text-on-surface-variant m-0">Belum ada anggota pasukan.</p>
                                        @if(!$isLocked)
                                            <p class="text-[11px] text-on-surface-variant mt-1 mb-0">Tambahkan satu per satu — setiap anggota langsung tersimpan begitu Anda menekan Simpan Anggota.</p>
                                        @endif
                                    </div>
                                @endforelse
                            </div>
                        </div>
                        @endif

                        {{-- Action Bar Finalisasi (Kontras & Jelas) --}}
                        @if(!$isLocked)
                            <div class="rounded-2xl border-b-4 border-secondary bg-[#0b1120] p-5 text-white flex flex-col sm:flex-row sm:items-center justify-between gap-4">
                                <div>
                                    <h4 class="font-display text-sm sm:text-base font-extrabold !text-white m-0">Simpan atau Kirim Data Pendaftaran</h4>
                                    <p class="text-xs text-[#cbd5e1] mt-1 mb-0">Pastikan seluruh data pelatih, danton, berkas wajib, dan anggota pasukan sudah sesuai.</p>
                                </div>
                                <div class="flex flex-wrap gap-2.5 shrink-0">
                                    <button type="submit" class="btn-ghost-light py-2.5 px-4 font-bold text-xs inline-flex items-center gap-1.5 cursor-pointer">
                                        <i class="ti ti-device-floppy"></i> Simpan Draft
                                    </button>

                                    @if($registration->status_berkas === 'booking' && ($regStatus === 'open' || $registration->bolehFinalisasi()))
                                        <button type="button" onclick="confirmAction()" class="btn-primary py-2.5 px-5 font-bold text-xs inline-flex items-center gap-1.5 cursor-pointer">
                                            <i class="ti ti-circle-check"></i> Konfirmasi &amp; Kirim
                                        </button>
                                    @elseif($registration->status_berkas !== 'booking')
                                        <button type="button" onclick="confirmFinalization()" class="btn-primary py-2.5 px-5 font-bold text-xs inline-flex items-center gap-1.5 cursor-pointer">
                                            <i class="ti ti-send"></i> Finalisasi Data
                                        </button>
                                    @endif
                                </div>
                            </div>
                        @else
                            <div class="text-center mt-8">
                                <span class="inline-flex items-center gap-1.5 rounded-full bg-blue-500/10 px-6 py-2.5 text-sm font-bold text-blue-600 border border-blue-500/25">
                                    <i class="ti ti-clock"></i> MENUNGGU VERIFIKASI PANITIA
                                </span>
                            </div>
                        @endif
                    </form>
                </fieldset>

                {{-- ========== MODAL SECTION (Data Pelatih & Danton) ==========
                     Sama seperti modal anggota: satu section satu formulir,
                     divalidasi di dalam modalnya sendiri, jadi salah isi di Data
                     Pelatih tidak lagi memunculkan error Danton sekaligus.
                     Diletakkan di luar <fieldset> supaya tidak ikut `disabled`
                     saat terkunci dan tidak berada di dalam <form>.

                     Tidak ada draf terpisah di sini: input modal mengikat
                     `fieldValues` / `dantonNama` yang sama dengan kartu ringkas di
                     atas, jadi tidak ada dua salinan nilai yang bisa berselisih. --}}
                @if($modalSeksi)
                    @php
                        $teksModal = $teksPerSection->get($modalSeksi, collect());
                        $berkasModal = $berkasPerSection->get($modalSeksi, collect());
                    @endphp
                    <div class="fixed inset-0 z-[60] flex items-center justify-center p-4" wire:key="modal-seksi-{{ $modalSeksi }}-{{ $seksiNonce }}">
                        <div class="absolute inset-0 bg-black/45" wire:click="tutupModalSeksi"></div>

                        <div class="relative w-full max-w-2xl max-h-[90vh] overflow-y-auto rounded-2xl bg-surface shadow-2xl border border-outline-variant/40">
                            <div class="flex items-center justify-between gap-3 px-5 py-4 border-b border-outline-variant/40">
                                <div>
                                    <h3 class="font-display text-base font-bold text-deep-slate mb-0">
                                        {{ \App\Models\RegistrationField::SECTIONS[$modalSeksi] ?? 'Ubah Data' }}
                                    </h3>
                                    <p class="text-[11px] font-semibold text-on-surface-variant mt-0.5 mb-0">
                                        Isian section ini langsung tersimpan saat Anda menekan Simpan.
                                    </p>
                                </div>
                                <button type="button" wire:click="tutupModalSeksi" class="flex h-8 w-8 items-center justify-center rounded-lg border border-outline-variant/50 text-on-surface-variant hover:bg-surface-container transition cursor-pointer">
                                    <i class="ti ti-x"></i>
                                </button>
                            </div>

                            <div class="px-5 py-5">
                                <div class="grid gap-5 md:grid-cols-2">
                                    @foreach($teksModal as $field)
                                        @include('livewire.public.partials._teks-field', [
                                            'field' => $field,
                                            'kunci' => $this->propertiField($field) ?: 'fieldValues.' . $field->field_key,
                                            'nilai' => $this->nilaiTampil($field),
                                        ])
                                    @endforeach

                                    @foreach($berkasModal as $berkas)
                                        @include('livewire.public.partials._berkas-field', [
                                            'berkas' => $berkas,
                                            'nonce' => $seksiNonce,
                                        ])
                                    @endforeach
                                </div>
                            </div>

                            <div class="flex items-center justify-end gap-2.5 px-5 py-4 border-t border-outline-variant/40 bg-surface-container-low">
                                <button type="button" wire:click="tutupModalSeksi" class="btn-ghost py-2 px-4 text-xs font-bold cursor-pointer">
                                    Batal
                                </button>
                                <button type="button" wire:click="simpanSeksi" class="btn-primary py-2 px-4 text-xs font-bold inline-flex items-center gap-1.5 cursor-pointer">
                                    <i class="ti ti-device-floppy"></i> Simpan
                                </button>
                            </div>
                        </div>
                    </div>
                @endif

                {{-- ========== MODAL ANGGOTA ==========
                     Satu anggota satu formulir. Divalidasi di dalam modalnya
                     sendiri, jadi salah ketik di anggota ke-3 tidak lagi
                     memunculkan error untuk sebelas baris kosong. Diletakkan
                     di luar <fieldset> supaya tidak ikut `disabled` saat
                     terkunci dan tidak berada di dalam <form>. --}}
                @if($modalAnggota && $grupPeserta)
                    @php
                        $subAnggotaModal = $grupPeserta->sub_fields['items'] ?? [];
                        $anggotaKe = ($editingIndex === null ? count($participants) : $editingIndex) + 1;
                    @endphp
                    <div class="fixed inset-0 z-[60] flex items-center justify-center p-4" wire:key="modal-anggota-{{ $modalNonce }}">
                        <div class="absolute inset-0 bg-black/45" wire:click="tutupModalAnggota"></div>

                        <div class="relative w-full max-w-lg max-h-[90vh] overflow-y-auto rounded-2xl bg-surface shadow-2xl border border-outline-variant/40">
                            <div class="flex items-center justify-between gap-3 px-5 py-4 border-b border-outline-variant/40">
                                <div>
                                    <h3 class="font-display text-base font-bold text-deep-slate mb-0">
                                        {{ $editingIndex === null ? 'Tambah Anggota' : 'Ubah Anggota' }}
                                    </h3>
                                    <p class="text-[11px] font-semibold text-on-surface-variant mt-0.5 mb-0">Anggota ke-{{ $anggotaKe }}</p>
                                </div>
                                <button type="button" wire:click="tutupModalAnggota" class="flex h-8 w-8 items-center justify-center rounded-lg border border-outline-variant/50 text-on-surface-variant hover:bg-surface-container transition cursor-pointer">
                                    <i class="ti ti-x"></i>
                                </button>
                            </div>

                            <div class="px-5 py-5 flex flex-col gap-4">
                                @foreach($subAnggotaModal as $sub)
                                    @php
                                        $key = $sub['key'] ?? '';
                                        $tipe = $sub['type'] ?? 'text';
                                        if ($key === '' || !in_array($tipe, ['text', 'image', 'number'], true)) continue;
                                    @endphp

                                    <div>
                                        <label class="text-xs font-bold text-on-surface-variant block mb-1.5 uppercase tracking-wider">
                                            {{ $sub['label'] ?? $key }}
                                            @if($sub['is_required'] ?? false) <span class="text-red-500">*</span> @endif
                                        </label>

                                        @if($tipe === 'image')
                                            <div wire:ignore wire:key="pond-anggota-{{ $modalNonce }}" x-data="{ pond: null }" x-init="
                                                pond = FilePond.create($refs.input, {
                                                    credits: false,
                                                    labelIdle: 'Tarik & Letakkan gambar atau <span class=\'filepond--label-action\'>Pilih File</span>',
                                                    server: {
                                                        process: (fieldName, file, metadata, load, error, progress, abort) => {
                                                            @this.upload('memberDraft.{{ $key }}', file, load, error, progress)
                                                        },
                                                        revert: (filename, load) => {
                                                            @this.removeUpload('memberDraft.{{ $key }}', filename, load)
                                                        },
                                                    },
                                                });
                                            ">
                                                <input type="file" x-ref="input" accept="image/*">
                                            </div>

                                            @if($memberDraft['existing_foto'] ?? null)
                                                <div class="mt-2 flex items-center gap-2.5">
                                                    <img src="{{ asset('storage/' . $memberDraft['existing_foto']) }}" class="h-16 w-14 rounded object-cover border border-outline-variant/30" alt="{{ $sub['label'] ?? 'Foto' }}">
                                                    <span class="text-[11px] font-semibold text-on-surface-variant">Foto lama tetap dipakai bila tidak diganti.</span>
                                                </div>
                                            @endif
                                        @else
                                            <input type="{{ $tipe === 'number' ? 'number' : 'text' }}"
                                                   wire:model="memberDraft.{{ $key }}"
                                                   class="field-input w-full"
                                                   placeholder="{{ $sub['label'] ?? $key }}">
                                        @endif

                                        @error('memberDraft.'.$key)
                                            <span class="text-red-500 text-xs font-semibold mt-1 block">{{ $message }}</span>
                                        @enderror
                                    </div>
                                @endforeach
                            </div>

                            <div class="flex items-center justify-end gap-2.5 px-5 py-4 border-t border-outline-variant/40 bg-surface-container-low">
                                <button type="button" wire:click="tutupModalAnggota" class="btn-ghost py-2 px-4 text-xs font-bold cursor-pointer">
                                    Batal
                                </button>
                                <button type="button" wire:click="simpanAnggota" class="btn-primary py-2 px-4 text-xs font-bold inline-flex items-center gap-1.5 cursor-pointer">
                                    <i class="ti ti-device-floppy"></i>
                                    {{ $editingIndex === null ? 'Simpan Anggota' : 'Simpan Perubahan' }}
                                </button>
                            </div>
                        </div>
                    </div>
                @endif

                {{-- Konfirmasi hapus — modal sendiri, bukan window.confirm.
                     `wire:confirm` di dalam modal Bootstrap selalu batal, dan
                     menimpa window.confirm membuat aksi Livewire diam-diam
                     tidak jalan. --}}
                @if($konfirmasiHapus !== null)
                    @php $anggotaDihapus = $participants[$konfirmasiHapus] ?? null; @endphp
                    @if($anggotaDihapus)
                        <div class="fixed inset-0 z-[70] flex items-center justify-center p-4">
                            <div class="absolute inset-0 bg-black/45" wire:click="batalHapusAnggota"></div>
                            <div class="relative w-full max-w-sm rounded-2xl bg-surface shadow-2xl border border-outline-variant/40">
                                <div class="px-5 py-5">
                                    <h3 class="font-display text-base font-bold text-deep-slate mb-1.5">Hapus anggota ini?</h3>
                                    <p class="text-xs text-on-surface-variant leading-relaxed mb-0">
                                        <strong>{{ $anggotaDihapus['nama'] ?: '(tanpa nama)' }}</strong> akan dikeluarkan dari daftar pasukan. Penghapusan ini langsung tersimpan.
                                    </p>
                                </div>
                                <div class="flex items-center justify-end gap-2.5 px-5 py-4 border-t border-outline-variant/40 bg-surface-container-low">
                                    <button type="button" wire:click="batalHapusAnggota" class="btn-ghost py-2 px-4 text-xs font-bold cursor-pointer">Batal</button>
                                    <button type="button" wire:click="hapusAnggota({{ $konfirmasiHapus }})" class="py-2 px-4 text-xs font-bold rounded-lg bg-red-600 text-white hover:bg-red-700 transition inline-flex items-center gap-1.5 cursor-pointer">
                                        <i class="ti ti-trash"></i> Ya, Hapus
                                    </button>
                                </div>
                            </div>
                        </div>
                    @endif
                @endif
                @endif
            @endif
            </div>

        </div>
    </div>

    {{-- SweetAlert2 JS --}}
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script>
        function confirmFinalization() {
            Swal.fire({
                title: 'Finalisasi Data Pendaftaran?',
                text: "Semua data anggota akan dikunci untuk verifikasi panitia dan tidak dapat diubah kembali.",
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#0062ff',
                cancelButtonColor: '#ba1a1a',
                confirmButtonText: 'Ya, Finalisasi!',
                cancelButtonText: 'Batal',
            }).then((result) => {
                if (result.isConfirmed) {
                    @this.call('submit', true);
                }
            })
        }

        function confirmAction() {
            Swal.fire({
                title: 'Konfirmasi Kirim Berkas?',
                text: "Pastikan data pelatih, berkas persyaratan, dan danton sudah diisi lengkap untuk diverifikasi panitia.",
                icon: 'question',
                showCancelButton: true,
                confirmButtonColor: '#10b981',
                cancelButtonColor: '#ba1a1a',
                confirmButtonText: 'Ya, Konfirmasi!',
                cancelButtonText: 'Batal',
            }).then((result) => {
                if (result.isConfirmed) {
                    @this.call('confirm');
                }
            })
        }

        function noteAudioPlayer(audioUrl, durationSec) {
            return {
                audio: null,
                isPlaying: false,
                currentTime: 0,
                duration: durationSec || 0,
                progress: 0,

                init() {
                    this.audio = new Audio(audioUrl);
                    this.audio.addEventListener('timeupdate', () => {
                        this.currentTime = Math.floor(this.audio.currentTime);
                        const dur = this.duration || (this.audio.duration || 1);
                        this.progress = Math.min(100, (this.audio.currentTime / dur) * 100);
                    });
                    this.audio.addEventListener('ended', () => {
                        this.isPlaying = false;
                        this.currentTime = 0;
                        this.progress = 0;
                    });
                },

                togglePlay() {
                    if (!this.audio) return;
                    if (this.isPlaying) {
                        this.audio.pause();
                        this.isPlaying = false;
                    } else {
                        const p = this.audio.play();
                        if (p && typeof p.then === 'function') {
                            p.then(() => { this.isPlaying = true; }).catch(() => { this.isPlaying = false; });
                        } else {
                            this.isPlaying = true;
                        }
                    }
                },

                seek(e) {
                    if (!this.audio) return;
                    const rect = e.currentTarget.getBoundingClientRect();
                    const pos = (e.clientX - rect.left) / rect.width;
                    const target = pos * (this.duration || this.audio.duration);
                    this.audio.currentTime = target;
                },

                formatTime(seconds) {
                    const s = Math.max(0, parseInt(seconds || 0));
                    const m = Math.floor(s / 60);
                    const sec = s % 60;
                    return `${String(m).padStart(2, '0')}:${String(sec).padStart(2, '0')}`;
                }
            };
        }
    </script>
    @push('scripts')
        <script src="https://unpkg.com/filepond-plugin-image-preview/dist/filepond-plugin-image-preview.js"></script>
        <script src="https://unpkg.com/filepond-plugin-file-validate-type/dist/filepond-plugin-file-validate-type.js"></script>
        <script src="https://unpkg.com/filepond/dist/filepond.js"></script>
        <script>
            FilePond.registerPlugin(FilePondPluginImagePreview, FilePondPluginFileValidateType);
        </script>
    @endpush

    {{-- ========== MODAL TARIK DATA EVENT SEBELUMNYA ========== --}}
    @if($showReuseModal)
        <div class="fixed inset-0 z-50 flex items-center justify-center bg-black/60 p-4" style="backdrop-filter: blur(2px);">
            <div class="w-full max-w-2xl rounded-2xl bg-surface-container-lowest border border-outline-variant shadow-2xl overflow-hidden">
                <div class="flex items-center justify-between px-5 py-4 border-b border-outline-variant/50 bg-surface-container-low">
                    <div>
                        <h3 class="font-display text-base font-extrabold text-deep-slate m-0">Tarik Data dari Event Sebelumnya</h3>
                        <p class="text-[11px] text-on-surface-variant m-0 mt-0.5">Surat tugas tetap diunggah terpisah khusus event ini.</p>
                    </div>
                    <button type="button" wire:click="closeReuseModal" class="rounded-lg p-1.5 text-on-surface-variant hover:bg-surface-container cursor-pointer">
                        <i class="ti ti-x text-lg"></i>
                    </button>
                </div>

                <div class="p-5 space-y-4 max-h-[75vh] overflow-y-auto">
                    <div>
                        <div class="text-[11px] font-bold uppercase tracking-wider text-on-surface-variant mb-2">1. Pilih Sumber Event</div>
                        <div class="space-y-2">
                            @foreach($this->previousRegistrations as $prev)
                                @php $isSel = (int) $reuseSourceId === (int) $prev->id; @endphp
                                <button type="button"
                                        wire:click="$set('reuseSourceId', {{ $prev->id }})"
                                        class="w-full text-left rounded-xl border p-3.5 transition cursor-pointer flex items-center justify-between gap-3 {{ $isSel ? 'border-primary bg-primary/5' : 'border-outline-variant/60 hover:border-primary/40' }}">
                                    <div class="min-w-0">
                                        <div class="text-sm font-bold text-deep-slate truncate">
                                            {{ $prev->eventner?->nama_event ?? 'Event Sebelumnya' }}
                                            @if($prev->label_pasukan)
                                                <span class="text-primary"> — Pasukan {{ $prev->label_pasukan }}</span>
                                            @endif
                                        </div>
                                        <div class="text-[11px] text-on-surface-variant mt-0.5">
                                            {{ $prev->competitionCategory?->full_name ?? '-' }}
                                            &middot; <strong>{{ $prev->participants->count() }} Anggota</strong>
                                            @if($prev->danton_nama) &middot; Danton: {{ $prev->danton_nama }} @endif
                                        </div>
                                    </div>
                                    <span class="shrink-0 rounded-full px-2.5 py-1 text-[11px] font-bold {{ $isSel ? 'bg-primary text-white' : 'bg-surface-container text-on-surface-variant' }}">
                                        {{ $isSel ? 'Dipilih' : 'Pilih' }}
                                    </span>
                                </button>
                            @endforeach
                        </div>
                    </div>

                    <div>
                        <div class="text-[11px] font-bold uppercase tracking-wider text-on-surface-variant mb-2">2. Data yang Akan Ditarik</div>
                        <div class="space-y-2">
                            <label class="flex items-center justify-between gap-3 rounded-xl border border-outline-variant/60 px-3.5 py-2.5 cursor-pointer bg-surface-container-low">
                                <span class="flex items-center gap-2.5 text-xs font-semibold text-deep-slate">
                                    <input type="checkbox" wire:model="reuseIdentity" class="rounded border-outline-variant text-primary">
                                    Identitas &amp; Logo Sekolah (Logo, Nama Pelatih, Foto Pelatih, Kontak)
                                </span>
                            </label>
                            <label class="flex items-center justify-between gap-3 rounded-xl border border-outline-variant/60 px-3.5 py-2.5 cursor-pointer bg-surface-container-low">
                                <span class="flex items-center gap-2.5 text-xs font-semibold text-deep-slate">
                                    <input type="checkbox" wire:model="reuseDanton" class="rounded border-outline-variant text-primary">
                                    Data Danton (Nama, NISN, Foto Danton)
                                </span>
                            </label>
                            <label class="flex items-center justify-between gap-3 rounded-xl border border-outline-variant/60 px-3.5 py-2.5 cursor-pointer bg-surface-container-low">
                                <span class="flex items-center gap-2.5 text-xs font-semibold text-deep-slate">
                                    <input type="checkbox" wire:model="reuseParticipants" class="rounded border-outline-variant text-primary">
                                    Daftar Anggota Pasukan (Nama, NISN, Foto)
                                </span>
                            </label>
                            <label class="flex items-center justify-between gap-3 rounded-xl border border-amber-200 px-3.5 py-2.5 cursor-pointer bg-amber-50/70">
                                <span class="flex items-center gap-2.5 text-xs font-semibold text-amber-900">
                                    <input type="checkbox" wire:model="reuseOverwrite" class="rounded border-amber-400 text-amber-600">
                                    Timpa data yang sudah sempat diisi di event ini
                                </span>
                            </label>
                        </div>
                    </div>
                </div>

                <div class="px-5 py-4 border-t border-outline-variant/50 bg-surface-container-low flex flex-wrap items-center justify-between gap-3">
                    <span class="text-[11px] text-on-surface-variant">File foto di-copy aman (event lama tidak berubah).</span>
                    <div class="flex items-center gap-2">
                        <button type="button" wire:click="closeReuseModal" class="btn-ghost px-4 py-2 text-xs font-semibold cursor-pointer">Batal</button>
                        <button type="button" wire:click="pullFromPreviousEvent" wire:loading.attr="disabled" class="btn-secondary px-5 py-2 text-xs font-bold cursor-pointer">
                            <span wire:loading.remove wire:target="pullFromPreviousEvent"><i class="ti ti-check me-1"></i> Tarik Data Sekarang</span>
                            <span wire:loading wire:target="pullFromPreviousEvent">Menyalin data...</span>
                        </button>
                    </div>
                </div>
            </div>
        </div>
    @endif

    {{-- ========== QUICK QR PASS MODAL ========== --}}
    @if($portalQrUri)
        <div x-show="showQrModal"
             x-cloak
             @keydown.escape.window="showQrModal = false"
             class="fixed inset-0 z-50 flex items-center justify-center bg-slate-950/60 p-4 backdrop-blur-xs">
            <div @click.outside="showQrModal = false"
                 class="w-full max-w-sm rounded-2xl border border-outline-variant/60 bg-white p-6 text-center shadow-2xl">
                <span class="inline-flex items-center gap-1 rounded-full bg-primary/10 px-3 py-1 text-[11px] font-bold text-primary">
                    <i class="ti ti-qrcode"></i> Kartu Akses Hari-H
                </span>
                <h3 class="mt-2.5 font-display text-lg font-extrabold text-deep-slate m-0">{{ $registration->display_name }}</h3>
                <p class="mt-1 text-xs text-on-surface-variant m-0">
                    {{ $registration->competitionCategory->full_name }}
                    @if($registration->barrack) &middot; Barak {{ $registration->barrack->name }} @endif
                </p>

                <div class="mx-auto my-4 inline-block rounded-2xl border border-outline-variant/60 bg-white p-3 shadow-sm">
                    <img src="{{ $portalQrUri }}" alt="QR Daftar Ulang {{ $registration->display_name }}" style="width: 180px; height: 180px; display: block;">
                </div>

                <div class="mb-4 font-mono text-sm font-extrabold tracking-widest text-deep-slate">
                    {{ $registration->qr_token }}
                </div>

                <button type="button" @click="showQrModal = false" class="btn-primary min-h-[42px] w-full cursor-pointer">
                    Tutup Kartu QR
                </button>
            </div>
        </div>
    @endif

    {{-- ========== DEDICATED MOBILE BOTTOM BAR PORTAL KONTINGEN ========== --}}
    <nav class="md:hidden fixed bottom-0 inset-x-0 z-40 bg-white/95 backdrop-blur-xl border-t border-outline-variant/60 shadow-[0_-6px_24px_rgba(15,23,42,0.08)]"
         style="padding-bottom: env(safe-area-inset-bottom);" aria-label="Navigasi Portal Kontingen">
        <div class="grid grid-cols-4 h-16">
            <button type="button"
                    @click="activeTab = 'data'; window.scrollTo({ top: 0, behavior: 'smooth' })"
                    :class="activeTab === 'data' ? 'text-primary' : 'text-on-surface-variant'"
                    class="relative flex flex-col items-center justify-center gap-1 px-1 cursor-pointer transition-colors">
                <span x-show="activeTab === 'data'" class="absolute top-0 left-1/2 -translate-x-1/2 h-[3px] w-8 rounded-b-full bg-primary"></span>
                <i class="ti ti-forms text-xl"></i>
                <span class="text-[10px] font-bold leading-none">Input Data</span>
            </button>
            <button type="button"
                    @click="activeTab = 'bayar'; window.scrollTo({ top: 0, behavior: 'smooth' })"
                    :class="activeTab === 'bayar' ? 'text-primary' : 'text-on-surface-variant'"
                    class="relative flex flex-col items-center justify-center gap-1 px-1 cursor-pointer transition-colors">
                <span x-show="activeTab === 'bayar'" class="absolute top-0 left-1/2 -translate-x-1/2 h-[3px] w-8 rounded-b-full bg-primary"></span>
                @if($hasUnpaidFee)
                    <span class="absolute top-2.5 right-[24%] h-2 w-2 rounded-full bg-amber-500"></span>
                @endif
                <i class="ti ti-wallet text-xl"></i>
                <span class="text-[10px] font-bold leading-none">Bayar</span>
            </button>
            <button type="button"
                    @click="activeTab = 'dokumen'; window.scrollTo({ top: 0, behavior: 'smooth' })"
                    :class="activeTab === 'dokumen' ? 'text-primary' : 'text-on-surface-variant'"
                    class="relative flex flex-col items-center justify-center gap-1 px-1 cursor-pointer transition-colors">
                <span x-show="activeTab === 'dokumen'" class="absolute top-0 left-1/2 -translate-x-1/2 h-[3px] w-8 rounded-b-full bg-primary"></span>
                <i class="ti ti-qrcode text-xl"></i>
                <span class="text-[10px] font-bold leading-none">Dokumen</span>
            </button>
            <button type="button"
                    @click="activeTab = 'nilai'; window.scrollTo({ top: 0, behavior: 'smooth' })"
                    :class="activeTab === 'nilai' ? 'text-primary' : 'text-on-surface-variant'"
                    class="relative flex flex-col items-center justify-center gap-1 px-1 cursor-pointer transition-colors">
                <span x-show="activeTab === 'nilai'" class="absolute top-0 left-1/2 -translate-x-1/2 h-[3px] w-8 rounded-b-full bg-primary"></span>
                <i class="ti ti-award text-xl"></i>
                <span class="text-[10px] font-bold leading-none">Nilai</span>
            </button>
        </div>
    </nav>
</div>
