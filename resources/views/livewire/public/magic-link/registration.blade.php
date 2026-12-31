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
    $hasUnpaidFee = !$registration->isPaid()
        && ($registration->total_fee > 0 || in_array($registration->payment_status, ['unpaid', 'pending_verification', 'dp_paid'], true));
    $defaultPortalTab = $registration->status_berkas === 'Terverifikasi' ? 'dokumen' : 'data';
    $portalQrUri = ($registration->qr_token && ($registration->is_finalized || $registration->status_berkas === 'Terverifikasi'))
        ? qr_data_uri($registration->qr_token, 8, 'M')
        : null;

    $stepBayarDone = !$hasUnpaidFee;
    $stepDataDone = $registration->status_berkas !== 'Ditolak' && ($registration->is_finalized || $registration->status_berkas === 'Terverifikasi');
    $stepVerifiedDone = $registration->status_berkas === 'Terverifikasi';
@endphp

<div class="contingent-portal min-h-screen bg-surface pb-24 md:pb-12" x-data="{
    activeTab: '{{ $defaultPortalTab }}',
    showQrModal: false,
    selectTab(tab) {
        this.activeTab = tab;
        this.$nextTick(() => {
            this.$refs.content.focus({ preventScroll: true });
            if (window.innerWidth < 768 || this.$refs.content.getBoundingClientRect().top < 0) {
                this.$refs.content.scrollIntoView({ block: 'start', behavior: 'instant' });
            }
        });
    }
}">
    @push('styles')
        <link href="https://unpkg.com/filepond/dist/filepond.css" rel="stylesheet">
        <link href="https://unpkg.com/filepond-plugin-image-preview/dist/filepond-plugin-image-preview.css" rel="stylesheet">
    @endpush

    <header class="contingent-header bg-white">
        @if($androidPlayStoreUrl)
            <div
                x-data="{ isAndroid: /Android/i.test(navigator.userAgent || ''), dismissed: false }"
                x-show="isAndroid && !dismissed"
                x-cloak
                class="border-b border-outline-variant/60 bg-deep-slate text-white"
                role="region"
                aria-label="Buka di Aplikasi Berbaris"
            >
                <div class="max-w-6xl mx-auto px-4 sm:px-6 py-2.5 flex items-center justify-between gap-3">
                    <div class="flex items-center gap-2.5 min-w-0">
                        <span class="flex size-8 shrink-0 items-center justify-center rounded-lg bg-secondary text-deep-slate" aria-hidden="true">
                            <i class="ti ti-device-mobile text-lg"></i>
                        </span>
                        <div class="min-w-0">
                            <p class="text-xs font-bold leading-tight text-white truncate">Aplikasi Berbaris</p>
                            <p class="text-[11px] leading-tight text-white/75 truncate">Kelola berkas, anggota, dan QR lebih cepat di Android.</p>
                        </div>
                    </div>
                    <div class="flex items-center gap-1.5 shrink-0">
                        <a href="{{ $androidPlayStoreUrl }}"
                           target="_blank"
                           rel="noopener noreferrer"
                           class="inline-flex min-h-[44px] items-center gap-1 rounded-md bg-secondary px-3 py-2 text-xs font-bold text-deep-slate hover:bg-[#b6f05c] transition-colors">
                            <span>Buka di Aplikasi Berbaris</span>
                        </a>
                        <button type="button"
                                @click="dismissed = true"
                                class="inline-flex size-11 items-center justify-center rounded-md text-white/70 hover:bg-white/10 hover:text-white cursor-pointer"
                                aria-label="Tutup banner aplikasi">
                            <i class="ti ti-x text-base" aria-hidden="true"></i>
                        </button>
                    </div>
                </div>
            </div>
        @endif
        <div class="max-w-6xl mx-auto px-4 sm:px-6">
            <div class="flex items-center justify-between gap-3 py-3 border-b border-outline-variant/50">
                <div class="flex items-center gap-4 min-w-0">
                    <a href="{{ route('landing') }}" class="flex min-h-11 items-center text-2xl font-display font-extrabold tracking-tight text-primary" aria-label="Beranda Berbaris">
                        @if($platformLogo = get_setting('logo_dark'))
                            <span x-data="{ missing: false }" class="text-[#0062ff]">
                                <img src="{{ Storage::url($platformLogo) }}" width="126" height="36" class="w-24 sm:w-32 h-9 object-contain object-left" alt="Berbaris"
                                     x-init="missing = $el.complete && !$el.naturalWidth" x-on:error="missing = true" x-show="!missing">
                                <span x-show="missing" x-cloak>berbaris</span>
                            </span>
                        @else
                            berbaris
                        @endif
                    </a>
                    <span class="hidden md:inline border-l border-outline-variant pl-4 text-sm text-on-surface-variant">Portal Kontingen</span>
                </div>
                @if($siblingRegistrations->count() > 1)
                    <label class="flex max-w-[60%] min-w-0 items-center gap-3 text-sm font-semibold text-deep-slate">
                        <span class="hidden sm:inline shrink-0">Pilih pasukan</span>
                        <select aria-label="Pilih pasukan" class="min-w-0 max-w-full sm:max-w-72 min-h-11 rounded-md border border-outline bg-white px-2 text-base sm:text-sm" @change="window.location.assign($event.target.value)">
                            @foreach($siblingRegistrations as $sib)
                                <option wire:key="squad-{{ $sib->id }}" value="{{ $this->pasukanUrl($sib) }}" @selected($activeRegId == $sib->id)>
                                    {{ filled($sib->label_pasukan) ? 'Pasukan ' . $sib->label_pasukan : $sib->competitionCategory->full_name }}@if($activeRegId != $sib->id) · {{ $statusConfig[$sib->status_berkas][2] ?? $sib->status_berkas }}@endif
                                </option>
                            @endforeach
                        </select>
                    </label>
                @endif
            </div>
            <div class="flex flex-wrap items-center justify-between gap-3 py-4 sm:py-6">
            <div class="flex flex-1 basis-80 items-center gap-3 min-w-0">
                @if($registration->logo_sekolah)
                    <img src="{{ asset('storage/' . $registration->logo_sekolah) }}" alt="{{ $registration->nama_sekolah }}" width="56" height="56" x-init="if ($el.complete && !$el.naturalWidth) $el.hidden = true" x-on:error="$el.hidden = true" class="hidden sm:block size-14 shrink-0 object-contain">
                @elseif($registration->eventner->logo_event)
                    <img src="{{ asset('storage/' . $registration->eventner->logo_event) }}" alt="{{ $registration->eventner->nama_event }}" width="56" height="56" x-init="if ($el.complete && !$el.naturalWidth) $el.hidden = true" x-on:error="$el.hidden = true" class="hidden sm:block size-14 shrink-0 object-contain">
                @endif
                <div class="min-w-0">
                    <div class="text-sm font-bold text-primary break-words">
                        {{ $registration->eventner->nama_event }}
                        @if($registration->eventner->tanggal)
                            &middot; {{ \Carbon\Carbon::parse($registration->eventner->tanggal)->translatedFormat('d M Y') }}
                        @endif
                    </div>
                    <div class="flex items-center gap-2 min-w-0">
                        <h1 class="font-display text-2xl sm:text-3xl font-extrabold tracking-tight text-deep-slate m-0 leading-tight break-words min-w-0">
                            {{ $registration->nama_sekolah }}@if(filled($registration->label_pasukan)) / Pasukan {{ $registration->label_pasukan }}@endif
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
                    <div class="mt-1.5 flex flex-wrap items-center gap-x-2 gap-y-1 text-sm text-on-surface-variant">
                        <span>{{ $registration->competitionCategory->full_name }}</span>
                        @if($registration->npsn)<span>· NPSN {{ $registration->npsn }}</span>@endif
                        <span>· {{ $registration->participants->count() }} anggota</span>
                        <span class="inline-flex items-center gap-1 rounded-md px-2 py-0.5 font-semibold text-xs {{ $sc[0] }}">
                            <i aria-hidden="true" class="ti {{ $sc[1] }}"></i> {{ $sc[2] }}
                        </span>
                    </div>
                </div>
            </div>

            <div class="portal-tools flex flex-wrap items-center gap-2">
                @if($portalQrUri)
                    <button type="button"
                            @click="showQrModal = true"
                            class="inline-flex items-center gap-1 rounded-lg border border-primary/35 bg-primary/5 hover:bg-primary/10 text-primary px-2.5 py-1.5 text-[11px] font-bold cursor-pointer transition-colors"
                            title="Tampilkan kartu QR Daftar Ulang">
                        <i class="ti ti-qrcode text-sm"></i>
                        <span>QR</span>
                    </button>
                @endif
                <div x-data="{
                    copied: false,
                    async copyLink(url) {
                        try {
                            await navigator.clipboard.writeText(url);
                            this.copied = true;
                            setTimeout(() => this.copied = false, 2000);
                        } catch {
                            window.prompt('Salin tautan portal:', url);
                        }
                    }
                }">
                    <button type="button"
                            @click="copyLink(@js($portalUrl))"
                            class="inline-flex items-center gap-1 rounded-lg border border-outline-variant/60 bg-slate-50 hover:bg-slate-100 text-deep-slate px-2.5 py-1.5 text-[11px] font-bold cursor-pointer transition-colors"
                            title="Salin link portal kontingen">
                        <i class="ti" :class="copied ? 'ti-check text-emerald-600' : 'ti-link'"></i>
                        <span aria-live="polite" x-text="copied ? 'Tersalin' : 'Salin tautan'">Salin tautan</span>
                    </button>
                </div>
                <a href="{{ event_url($registration->eventner, 'detail') }}"
                   target="_blank"
                   class="inline-flex items-center gap-1 rounded-lg border border-outline-variant/60 bg-white hover:bg-slate-50 text-on-surface-variant px-2.5 py-1.5 text-[11px] font-semibold transition-colors"
                   title="Buka halaman info event utama">
                    <i class="ti ti-external-link text-xs"></i>
                    <span>Info event</span>
                </a>
            </div>
            </div>
        </div>

        @if($editingLabelPasukan)
            <div class="max-w-6xl mx-auto px-4 sm:px-6 pb-3">
                <form wire:submit="simpanNamaPasukan" class="flex flex-col sm:flex-row items-stretch sm:items-center gap-2 max-w-md">
                    <label for="squad-label" class="shrink-0 text-sm font-semibold">Nama pasukan</label>
                    <input type="text" id="squad-label" class="min-w-0 w-full min-h-11 rounded-md border border-outline px-3 text-base"
                           wire:model="labelPasukanDraft" @keydown.escape.prevent="$wire.batalEditNamaPasukan()"
                           placeholder="Misal: Garuda, Regu Inti, A"
                           maxlength="253">
                    <div class="flex items-center gap-1.5 shrink-0">
                        <button type="submit" class="rounded-lg bg-primary text-white px-3 py-1.5 text-xs font-bold cursor-pointer">Simpan</button>
                        <button type="button" wire:click="batalEditNamaPasukan" class="rounded-lg bg-slate-200 text-slate-700 px-3 py-1.5 text-xs font-semibold cursor-pointer">Batal</button>
                    </div>
                </form>
                @error('labelPasukanDraft') <span class="text-red-600 text-[11px] font-semibold block mt-1">{{ $message }}</span> @enderror
            </div>
        @endif
    </header>

    <section class="bg-white border-b border-outline-variant/60" aria-label="Ringkasan pendaftaran">
        <div class="max-w-6xl mx-auto px-4 sm:px-6 pb-5 space-y-4">
            @php
                $paymentLabel = match (true) {
                    $registration->isPaid() => 'Lunas',
                    $registration->isPaymentPending() => 'Sedang diperiksa',
                    $registration->sudahDp() => 'DP diterima',
                    $stepBayarDone => 'Gratis',
                    default => 'Menunggu bayar',
                };
                $steps = [
                    ['Booking', 'Slot tercatat', true],
                    ['Pembayaran', $paymentLabel, $stepBayarDone],
                    ['Data & Berkas', $stepDataDone ? 'Sudah dikirim' : ($registration->status_berkas === 'Ditolak' ? 'Perlu revisi' : 'Lengkapi data'), $stepDataDone],
                    ['Siap tampil', $stepVerifiedDone ? 'Terverifikasi' : ($stepDataDone ? 'Dicek panitia' : 'Belum diverifikasi'), $stepVerifiedDone],
                ];
                $currentStep = array_search(false, array_column($steps, 2), true);
            @endphp
            <ol class="grid grid-cols-2 gap-x-2 gap-y-4 border-t border-outline-variant/50 pt-5 sm:grid-cols-4">
                @foreach($steps as $index => [$label, $description, $complete])
                    <li wire:key="progress-{{ $index }}" class="flex min-w-0 items-center gap-2 sm:gap-3" @if($index === $currentStep) aria-current="step" @endif>
                        <span aria-hidden="true" @class([
                            'grid size-6 shrink-0 place-items-center rounded-full text-sm font-bold sm:size-8',
                            'bg-secondary text-deep-slate' => $complete,
                            'bg-primary text-white' => $index === $currentStep,
                            'bg-surface-container text-on-surface-variant' => !$complete && $index !== $currentStep,
                        ])>
                            @if($complete)<i class="ti ti-check text-base"></i>@else {{ $loop->iteration }} @endif
                        </span>
                        <div>
                            <strong class="block text-[13px] sm:text-sm text-deep-slate">{{ $label }}</strong>
                            <span class="block text-xs sm:text-[13px] text-on-surface-variant">{{ $description }}</span>
                        </div>
                    </li>
                @endforeach
            </ol>
        </div>
    </section>

    <div class="portal-layout mx-auto grid max-w-6xl grid-cols-1 items-start gap-4 px-4 py-4 sm:px-6 md:grid-cols-[13.5rem_minmax(0,1fr)] md:gap-6 md:py-8 lg:gap-9">
        <aside class="flex min-w-0 flex-col gap-5 md:sticky md:top-5">
            <div class="contingent-facts grid grid-cols-3 gap-2 items-start">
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
                        <div class="text-[10px] font-bold uppercase tracking-wider text-on-surface-variant">Kategori</div>
                        <div class="font-display text-xs sm:text-sm font-extrabold text-deep-slate truncate mt-0.5">
                            {{ $registration->competitionCategory->full_name }}
                        </div>
                    </div>
                </div>
            <nav class="contingent-menu" aria-label="Menu kontingen">
                @foreach(['data' => ['ti-forms', 'Data & Berkas', 'Data'], 'bayar' => ['ti-wallet', 'Pembayaran', 'Pembayaran'], 'dokumen' => ['ti-folder', 'Dokumen', 'Dokumen'], 'nilai' => ['ti-award', 'Nilai & Evaluasi', 'Nilai']] as $key => [$icon, $label, $mobileLabel])
                    <button type="button" wire:key="menu-{{ $key }}" @click="selectTab('{{ $key }}')"
                            :aria-current="activeTab === '{{ $key }}' ? 'page' : null">
                        <i class="ti {{ $icon }} text-xl" aria-hidden="true"></i>
                        <span class="hidden md:inline">{{ $label }}</span>
                        <span class="md:hidden">{{ $mobileLabel }}</span>
                        @if($key === 'bayar' && $hasUnpaidFee)
                            <span class="md:ml-auto size-2 rounded-full bg-amber-600 max-md:absolute max-md:top-2 max-md:right-1/4" title="Menunggu pelunasan"><span class="sr-only">{{ $paymentLabel }}</span></span>
                        @elseif($key === 'nilai' && $this->judgeNotes->isNotEmpty())
                            <span class="hidden md:block ml-auto text-xs">{{ $this->judgeNotes->count() }}<span class="sr-only"> catatan</span></span>
                        @endif
                    </button>
                @endforeach
            </nav>

            {{-- Kartu Ringkas Barak di Sidebar Desktop --}}
            @if($registration->barrack)
                @php $barakRail = $registration->barrack; @endphp
                <div class="hidden md:block border-t border-outline-variant/60 p-3">
                    <div class="flex items-center gap-1.5 text-xs font-bold text-primary">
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

        <main x-ref="content" tabindex="-1" class="min-w-0 flex flex-col gap-4 scroll-mt-5">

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
            @if($portalQrUri || $registration->dp1_at || $registration->dp2_at)
            <div x-show="activeTab === 'dokumen'" x-cloak class="flex flex-col gap-4" wire:key="portal-check-in">
                @if($portalQrUri)
                    <section class="surface-card flex flex-col items-center gap-4 p-5 sm:flex-row sm:gap-6 sm:p-7">
                            <button type="button" class="shrink-0 rounded-lg border border-outline-variant/60 p-1.5 hover:border-primary" @click="showQrModal = true" aria-label="Perbesar QR daftar ulang">
                                <img src="{{ $portalQrUri }}" width="132" height="132" alt="">
                            </button>
                            <div class="flex-1 min-w-0 text-center sm:text-left">
                                <div class="flex flex-wrap items-center justify-center sm:justify-start gap-3 mb-2">
                                    <h2 class="portal-title">QR daftar ulang</h2>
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
                                <p class="text-sm text-on-surface-variant leading-relaxed">
                                    {{ $registration->daftar_ulang_at ? 'Panitia sudah mencatat kehadiran pasukan ini.' : 'Tunjukkan kode ini kepada panitia saat daftar ulang di lokasi lomba.' }}
                                </p>
                                <div class="mt-3 flex flex-wrap items-center justify-center gap-x-5 gap-y-1 sm:justify-start">
                                    <strong class="font-mono text-sm text-deep-slate tracking-wider">{{ $registration->qr_token }}</strong>
                                    <button type="button" class="text-sm font-semibold text-[#004cca] hover:underline" @click="showQrModal = true">Perbesar QR</button>
                                </div>
                            </div>
                    </section>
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
            @endif

            {{-- ========== TAB DATA: TARIK DATA EVENT SEBELUMNYA ========== --}}
            @if(!$registration->is_finalized && $registration->status_berkas !== 'Terverifikasi' && $this->previousRegistrations->isNotEmpty())
            <div x-show="activeTab === 'data'" x-cloak wire:key="reuse-data">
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
            </div>
            @endif

            {{-- ========== TAB DOKUMEN: DOKUMEN & UNDUHAN ========== --}}
            <div x-show="activeTab === 'dokumen'" x-cloak class="flex flex-col gap-5">
            {{-- ========== DOKUMEN & UNDUHAN ==========
                 Tiga berkas yang dulu tersebar di kartu sertifikat, kotak
                 pembayaran, dan tabel data terverifikasi kini satu kartu.
                 Baris yang belum bisa dipakai tetap tampil beserta alasannya —
                 kalimatnya sama dengan pesan abort(403) di controller, jadi yang
                 dibaca pendaftar memang syarat yang ditegakkan server. --}}
            <div class="surface-card overflow-hidden">
                <div class="px-5 py-5 sm:px-7 sm:py-6 border-b border-outline-variant/50">
                    <h2 class="portal-title">Dokumen &amp; Unduhan</h2>
                    <p class="mt-1 text-sm text-on-surface-variant">{{ $siblingRegistrations->count() > 1 ? 'Periksa nama pasukan sebelum mengunduh dokumen. Invoice mencakup seluruh sekolah.' : 'Dokumen tersedia sesuai status pendaftaran dan pembayaran.' }}</p>
                </div>
                <div class="divide-y divide-outline-variant/30">
                    @foreach($this->unduhan as $d)
                        <div wire:key="unduhan-{{ $d['key'] }}"
                             class="flex flex-col sm:flex-row sm:items-center gap-3 px-5 py-5 sm:px-7">
                            <div aria-hidden="true" class="hidden lg:flex size-8 items-center justify-center shrink-0 {{ $d['terbuka'] ? 'text-primary' : 'text-on-surface-variant' }}">
                                <i class="ti {{ $d['ikon'] }} text-lg"></i>
                            </div>
                            <div class="min-w-0 flex-1">
                                <div class="flex flex-wrap items-center gap-1.5">
                                    <span class="text-sm font-bold {{ $d['terbuka'] ? 'text-deep-slate' : 'text-on-surface-variant' }}">{{ $d['judul'] }}</span>
                                    <span class="text-xs font-medium text-on-surface-variant">· {{ $d['cakupan'] }}</span>
                                    @if($d['gelar'])
                                        <span class="inline-flex items-center gap-1 rounded-md px-2 py-0.5 text-[10px] font-bold {{ $d['aksen'] === 'champion' ? 'bg-amber-500/10 text-amber-700' : 'bg-surface-container text-on-surface-variant' }}">
                                            <i class="ti {{ $d['aksen'] === 'champion' ? 'ti-trophy' : 'ti-user-check' }}"></i> {{ $d['gelar'] }}
                                        </span>
                                    @endif
                                </div>
                                <p class="text-[13px] text-on-surface-variant mt-1 leading-relaxed">{{ str_replace(' — ', ': ', $d['keterangan']) }}</p>
                            </div>
                            <div class="shrink-0 w-full sm:w-auto">
                                @if($d['terbuka'])
                                    @php $gayaUtama = $d['aksen'] === 'champion' || $d['key'] === 'formulir'; @endphp
                                    <a href="{{ $d['url'] }}" target="_blank" rel="noopener noreferrer"
                                       class="w-full sm:w-auto text-sm px-4 py-2.5 {{ $gayaUtama ? 'btn-secondary' : 'btn-ghost' }}">
                                        <i class="ti ti-file-download"></i> {{ $d['tombol'] }}
                                    </a>
                                @else
                                    <span class="inline-flex items-center gap-1.5 text-on-surface-variant font-semibold text-sm">
                                        <i class="ti ti-lock"></i> {{ $d['berlaku'] ? 'Terkunci' : 'Tidak berlaku' }}
                                    </span>
                                @endif
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>

            </div>

            <p role="status" wire:loading.delay wire:target="submit,confirm,simpanSeksi,simpanAnggota" class="text-sm text-on-surface-variant">Menyimpan data pasukan...</p>
            @if(session()->has('success'))
                <div role="status" x-init="$nextTick(() => $el.scrollIntoView({ block: 'nearest', behavior: 'instant' }))" class="order-first rounded-lg bg-emerald-50 p-4 text-sm font-semibold text-emerald-800">
                    <div class="flex items-center gap-2">
                        <i class="ti ti-circle-check text-base"></i>
                        <span>{{ session('success') }}</span>
                    </div>
                </div>
            @endif

            @if(session()->has('error'))
                <div role="alert" x-init="$nextTick(() => $el.scrollIntoView({ block: 'nearest', behavior: 'instant' }))" class="order-first rounded-lg bg-red-50 p-4 text-sm font-semibold text-red-800">
                    <div class="flex items-center gap-2">
                        <i class="ti ti-alert-circle text-base"></i>
                        <span>{{ session('error') }}</span>
                    </div>
                </div>
            @endif

            @if($errors->any() && !$modalSeksi && !$modalAnggota && !$editingLabelPasukan && !session()->has('error'))
                <p role="alert" x-init="$nextTick(() => $el.scrollIntoView({ block: 'nearest', behavior: 'instant' }))" class="order-first rounded-lg bg-red-50 p-4 text-sm text-red-800">{{ $errors->first() }}</p>
            @endif

            <div x-show="activeTab === 'nilai'" x-cloak class="flex flex-col gap-4" wire:key="portal-nilai">
                <div class="surface-card p-5 sm:p-7">
                    <h2 class="portal-title">Nilai &amp; Evaluasi</h2>
                    @unless($stepVerifiedDone && $this->is_scoring_finalized)
                        <p class="mt-2 text-sm text-on-surface-variant">Hasil lomba belum tersedia untuk pasukan ini. Rekap nilai akan tampil setelah panitia menerbitkannya.</p>
                    @endunless
                </div>
            @if($stepVerifiedDone && ($this->is_scoring_finalized || $registration->eventner->vote_active))
                <div class="grid gap-4 {{ $this->is_scoring_finalized && $registration->eventner->vote_active ? 'lg:grid-cols-2' : '' }}">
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
            @if($hasUnpaidFee || $registration->isPaid())
                <div class="surface-card overflow-hidden">
                    <div class="px-5 pt-5 sm:px-7 sm:pt-6">
                        <h2 class="portal-title">Pembayaran</h2>
                        @if($registration->isPaid())
                            <p class="mt-1 text-sm text-on-surface-variant">Biaya pendaftaran sudah lunas.@if($registration->payment_verified_at) Panitia memverifikasi pembayaran pada {{ \Carbon\Carbon::parse($registration->payment_verified_at)->translatedFormat('d M Y, H:i') }} WIB.@endif</p>
                        @endif
                    </div>
                    <div class="p-5 sm:px-7">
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

                        @if($registration->isPaid())
                            <dl class="divide-y divide-outline-variant/50 border-y border-outline-variant/50 text-sm">
                                @foreach(['Biaya pendaftaran' => $registration->total_fee, 'Sudah dibayar' => $registration->jumlahDibayar(), 'Sisa tagihan' => $sisaTagihan] as $label => $amount)
                                    <div class="flex justify-between flex-wrap gap-2 py-4">
                                        <dt>{{ $label }}</dt>
                                        <dd class="font-bold tabular-nums">Rp {{ number_format((float) $amount, 0, ',', '.') }}</dd>
                                    </div>
                                @endforeach
                            </dl>
                            <button type="button" class="mt-3 text-sm font-semibold text-[#004cca] hover:underline" @click="selectTab('dokumen')">Lihat invoice di Dokumen</button>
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

                        @endif

                        @if($riwayatBayar->isNotEmpty())
                            <details wire:ignore.self class="mt-3 border-t border-outline-variant/50" @unless($registration->isPaid()) open @endunless>
                                <summary class="py-4 text-sm font-bold text-deep-slate">Riwayat pembayaran</summary>
                                <div class="overflow-x-auto">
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
                            </details>
                        @endif

                        @unless($registration->isPaid())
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
                                <div class="grid gap-5 lg:grid-cols-2">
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
                        @endunless
                    </div>
                </div>
            @else
                <div class="surface-card p-6 text-center">
                    <div class="inline-flex h-12 w-12 items-center justify-center rounded-2xl bg-emerald-50 text-emerald-600 mb-3">
                        <i class="ti ti-circle-check text-2xl"></i>
                    </div>
                    <h2 class="portal-title">Tidak Ada Tagihan Pembayaran</h2>
                    <p class="text-xs text-on-surface-variant mb-0">Pendaftaran kategori ini gratis atau pembayaran Anda sudah selesai diverifikasi.</p>
                </div>
            @endif
            </div>

            {{-- ========== TAB DATA: FORM INPUT & BERKAS ========== --}}
            <div x-show="activeTab === 'data'" x-cloak class="flex flex-col gap-5">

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
                    <section class="portal-form surface-card">
                        <div class="p-5 sm:p-7">
                            <h2 class="portal-title">Data &amp; Berkas</h2>
                            <p class="mt-1 text-sm text-on-surface-variant">Panitia sudah memverifikasi data ini. Perubahan tidak lagi tersedia.</p>
                        </div>
                        <details open wire:ignore.self wire:key="verified-data-{{ $activeRegId }}">
                            <summary><span>Data pendaftaran</span><span class="text-emerald-800">Terverifikasi</span></summary>
                            <div class="portal-fields">
                            <table class="portal-record w-full text-sm text-left">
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
                                                    <img src="{{ asset('storage/' . $registration->foto_pelatih) }}" width="44" height="44" alt="" class="size-11 rounded-lg object-cover shrink-0">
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
                                                    <img src="{{ asset('storage/' . $registration->danton_foto) }}" width="44" height="44" alt="" class="size-11 rounded-lg object-cover shrink-0">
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
                        </details>
                        <details wire:ignore.self wire:key="verified-members-{{ $activeRegId }}">
                            <summary><span>{{ $grupPeserta?->label ?? 'Daftar Pasukan' }}</span><span class="text-on-surface-variant">{{ $registration->participants->count() }} anggota</span></summary>
                        <div class="portal-fields">
                            <table class="portal-roster w-full text-sm text-left">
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
                                                    <img src="{{ asset('storage/' . $p->foto) }}" width="36" height="36" loading="lazy" alt="" class="size-9 rounded object-cover">
                                                @else
                                                    <div class="flex h-9 w-9 items-center justify-center rounded bg-outline-variant/20 text-on-surface-variant border border-outline-variant/30">
                                                        <i class="ti ti-user text-sm"></i>
                                                    </div>
                                                @endif
                                            </td>
                                            <td class="px-5 py-3 font-bold text-deep-slate text-sm">{{ $p->nama }}</td>
                                            <td data-label="{{ $subNisn['label'] ?? 'NISN' }}" class="px-5 py-3 text-on-surface-variant font-medium">{{ $p->nisn ?: '-' }}</td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                        </details>
                        <div class="portal-actions">
                            <button type="button" class="btn-secondary" @click="selectTab('dokumen')">Buka Dokumen &amp; Unduhan</button>
                        </div>
                    </section>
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
                            <p class="text-sm text-on-surface-variant mb-6 leading-relaxed">
                                Konfirmasi pendaftaran baru dibuka setelah Technical Meeting pada
                                <strong>{{ \Carbon\Carbon::parse($registration->eventner->technical_meeting)->translatedFormat('d F Y, H:i') }} WIB</strong>
                                atau setelah panitia memverifikasi pelunasan. Siapkan data dan berkas berikut.
                            </p>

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
                    $reviewFields = [];
                    $canReview = !$isLocked && ($regStatus === 'open' || $registration->bolehFinalisasi());
                @endphp
                <fieldset {{ $isLocked ? 'disabled' : '' }} class="min-w-0">
                    <form wire:submit.prevent="submit(false)" class="portal-form surface-card">
                        <div class="px-4 py-5 sm:px-7 sm:py-6">
                            <h2 class="portal-title">Data &amp; Berkas</h2>
                            <p class="mt-1 text-sm text-on-surface-variant">
                                @if($isLocked)
                                    Data sudah dikirim. Panitia sedang memeriksa berkas pasukan.
                                @elseif($registration->status_berkas === 'booking' && $registration->isPaid())
                                    Pembayaran pendaftaran sudah lunas. Lengkapi data pasukan sebelum mengirimnya ke panitia.
                                @elseif($registration->status_berkas === 'booking' && $registration->sudahDp() && !$registration->bolehFinalisasi())
                                    DP sudah diterima. Anda bisa menyimpan draf sekarang. Kirim data setelah pelunasan Rp {{ number_format($registration->sisaTagihan(), 0, ',', '.') }} diverifikasi atau setelah Technical Meeting.
                                @else
                                    Buka setiap bagian untuk memeriksa dan melengkapi data pasukan.
                                @endif
                            </p>
                        </div>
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
                            <details wire:key="section-{{ $activeRegId }}-{{ $slug }}" wire:ignore.self @if($slug === 'umum') open @endif>
                                <summary>
                                    <span>{{ $judulSection }}</span>
                                    <span class="{{ $wajibKosong ? 'text-amber-800' : 'text-emerald-800' }}">
                                        {{ $wajibKosong ? $wajibKosong . ' belum diisi' : 'Lengkap' }}
                                    </span>
                                </summary>
                                <div class="portal-fields grid gap-4 lg:grid-cols-2">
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
                                            $reviewFields[$field->id] = [$field->label, $tampil];
                                        @endphp
                                        <div wire:key="ringkas-{{ $field->id }}" class="flex items-start justify-between gap-2 min-w-0">
                                            <div class="min-w-0">
                                                <span class="text-sm font-medium text-on-surface-variant block">{{ $field->label }}</span>
                                                @if($tampil !== '')
                                                    <span class="text-sm font-bold text-deep-slate break-words mt-0.5 block">{{ $tampil }}</span>
                                                @else
                                                    <span class="text-sm text-cool-gray mt-0.5 block">Belum diisi</span>
                                                @endif
                                                @error($kunci) <span x-init="$el.closest('details').open = true" class="text-red-700 text-sm mt-1 block">{{ $message }}</span> @enderror
                                            </div>
                                            @if($field->is_required && $isi === '')
                                                <span class="shrink-0 rounded-full px-2 py-0.5 text-[10px] font-bold bg-amber-500/10 text-amber-700 border border-amber-500/25">Wajib</span>
                                            @endif
                                        </div>
                                    @endforeach

                                    @foreach($berkasSection as $berkas)
                                        @php $fieldBerkas = $berkas['field']; @endphp
                                        <div wire:key="ringkas-berkas-{{ $fieldBerkas->id }}" class="flex items-start justify-between gap-2 min-w-0">
                                            <div class="min-w-0">
                                                <span class="text-sm font-medium text-on-surface-variant block">{{ $fieldBerkas->label }}</span>
                                                @if($berkas['path'])
                                                    <span class="text-sm font-semibold text-emerald-800 inline-flex flex-wrap items-center gap-1 mt-0.5">
                                                        <i class="ti ti-circle-check-filled"></i> Sudah diunggah
                                                        <a href="{{ $berkas['url'] }}" target="_blank" class="text-primary underline ml-1">Lihat</a>
                                                    </span>
                                                    @if($fieldBerkas->type === 'image')
                                                        <img src="{{ $berkas['url'] }}" width="56" height="64" loading="lazy" class="mt-2 h-16 w-14 rounded-lg object-cover border border-outline-variant/30 shadow-xs" alt="{{ $fieldBerkas->label }}">
                                                    @endif
                                                @else
                                                    <span class="text-sm text-cool-gray mt-0.5 block">Belum diunggah</span>
                                                @endif
                                                @error('fields.' . $fieldBerkas->id) <span x-init="$el.closest('details').open = true" class="text-red-700 text-sm mt-1 block">{{ $message }}</span> @enderror
                                            </div>
                                            @if($fieldBerkas->is_required && ! $berkas['path'])
                                                <span class="shrink-0 rounded-full px-2 py-0.5 text-[10px] font-bold bg-amber-500/10 text-amber-700 border border-amber-500/25">Wajib</span>
                                            @endif
                                        </div>
                                    @endforeach
                                </div>
                                @unless($isLocked)
                                    <div class="portal-edit">
                                        <button type="button" wire:click="bukaModalSeksi('{{ $slug }}')" wire:loading.attr="disabled" class="btn-ghost">
                                            <i class="ti ti-pencil" aria-hidden="true"></i> Ubah {{ $judulSection }}
                                        </button>
                                    </div>
                                @endunless
                            </details>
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
                        <details wire:key="anggota-pasukan-{{ $activeRegId }}" wire:ignore.self>
                            <summary>
                                <span>{{ $grupPeserta->label }}</span>
                                <span class="{{ $tambahAnggota ? 'text-amber-800' : 'text-on-surface-variant' }}">
                                    {{ count($participants) }} anggota @if($tambahAnggota) (min. {{ $minAnggota }}) @endif
                                </span>
                            </summary>
                            @unless($isLocked)
                                <div class="portal-edit">
                                    <button type="button" wire:click="bukaModalAnggota" wire:loading.attr="disabled" class="btn-ghost">
                                        <i class="ti ti-plus" aria-hidden="true"></i> Tambah Anggota
                                    </button>
                                </div>
                            @endunless
                            @if($errors->has('participants') || $errors->has('participants.*'))
                                <p x-init="$el.closest('details').open = true" role="alert" class="portal-fields text-sm text-red-700">{{ $errors->first('participants') ?: $errors->first('participants.*') }}</p>
                            @endif
                            <div class="portal-fields divide-y divide-outline-variant/50">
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
                                    <div wire:key="anggota-{{ $index }}-{{ $registration->id }}" class="flex items-center gap-x-3 gap-y-2 py-3 flex-wrap">
                                        <span class="h-6 w-6 rounded-full bg-primary/10 text-primary flex items-center justify-center font-bold text-[11px] shrink-0">{{ $index + 1 }}</span>

                                        @if($subFotoPeserta)
                                            @if($fotoAnggota)
                                                <img src="{{ asset('storage/' . $fotoAnggota) }}" width="32" height="36" loading="lazy" class="h-9 w-8 rounded object-cover border border-outline-variant/30 shrink-0" alt="{{ $subFotoPeserta['label'] }}">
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
                                            <p class="text-sm text-on-surface-variant mt-1">Pilih Tambah Anggota untuk mengisi data pertama.</p>
                                        @endif
                                    </div>
                                @endforelse
                            </div>
                        </details>
                        @endif

                        @if(!$isLocked)
                            <div class="portal-actions">
                                <button type="submit" class="btn-ghost" wire:loading.attr="disabled">
                                    <span wire:loading.remove wire:target="submit(false)">Simpan Draft</span>
                                    <span wire:loading wire:target="submit(false)">Menyimpan...</span>
                                </button>
                                @if($canReview)
                                    <button type="button" class="btn-secondary" wire:loading.attr="disabled" @click="$refs.review.showModal()">Tinjau data</button>
                                @endif
                            </div>
                        @endif
                    </form>
                </fieldset>

                @if($canReview)
                    <dialog x-ref="review" class="portal-review" aria-labelledby="review-title">
                        <div class="p-5 sm:p-7">
                            <h2 class="portal-title" id="review-title">Tinjau data pasukan</h2>
                            <p class="mt-2 text-sm text-on-surface-variant">{{ $registration->display_name }} · {{ $registration->competitionCategory->full_name }}</p>
                            <dl class="my-5 divide-y divide-outline-variant/40 text-sm">
                                @foreach($reviewFields as $fieldId => [$label, $displayValue])
                                    <div class="flex flex-wrap justify-between gap-2 py-2" wire:key="review-{{ $fieldId }}">
                                        <dt class="text-on-surface-variant">{{ $label }}</dt>
                                        <dd class="font-semibold">{{ filled($displayValue) ? $displayValue : 'Belum diisi' }}</dd>
                                    </div>
                                @endforeach
                                @if($grupPeserta)
                                    <div class="flex flex-wrap justify-between gap-2 py-2">
                                        <dt>{{ $grupPeserta->label }}</dt><dd class="font-semibold">{{ count($participants) }} anggota</dd>
                                    </div>
                                @endif
                                @foreach($this->berkasFields as $file)
                                    <div class="flex flex-wrap justify-between gap-2 py-2" wire:key="review-file-{{ $file['field']->id }}">
                                        <dt>{{ $file['field']->label }}</dt><dd class="font-semibold">{{ $file['path'] ? 'Sudah diunggah' : 'Belum diunggah' }}</dd>
                                    </div>
                                @endforeach
                            </dl>
                            <p class="text-sm text-on-surface-variant">{{ $registration->status_berkas === 'booking' ? 'Kirim data pasukan untuk diperiksa panitia?' : 'Setelah finalisasi, data akan dikunci untuk verifikasi panitia.' }}</p>
                        </div>
                        <div class="portal-actions">
                            <button type="button" class="btn-ghost" @click="$refs.review.close()">Kembali</button>
                            @if($registration->status_berkas === 'booking')
                                <button type="button" class="btn-secondary" @click="$refs.review.close()" wire:click="confirm" wire:loading.attr="disabled">Konfirmasi &amp; Kirim</button>
                            @else
                                <button type="button" class="btn-secondary" @click="$refs.review.close()" wire:click="submit(true)" wire:loading.attr="disabled">Finalisasi Data</button>
                            @endif
                        </div>
                    </dialog>
                @endif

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
                    <div class="fixed inset-0 z-[60] flex items-center justify-center p-4" wire:key="modal-seksi-{{ $modalSeksi }}-{{ $seksiNonce }}"
                         role="dialog" aria-modal="true" aria-label="Ubah {{ \App\Models\RegistrationField::SECTIONS[$modalSeksi] ?? 'data' }}" x-trap.noscroll="true" @keydown.escape.window.prevent="$wire.tutupModalSeksi()">
                        <div class="absolute inset-0 bg-black/45" wire:click="tutupModalSeksi"></div>

                        <div class="relative w-full max-w-2xl max-h-[90vh] overflow-y-auto rounded-2xl bg-surface shadow-2xl border border-outline-variant/40">
                            <div class="flex items-center justify-between gap-3 px-5 py-4 border-b border-outline-variant/40">
                                <div>
                                    <h3 class="font-display text-base font-bold text-deep-slate mb-0">
                                        {{ \App\Models\RegistrationField::SECTIONS[$modalSeksi] ?? 'Ubah Data' }}
                                    </h3>
                                    <p class="text-[11px] font-semibold text-on-surface-variant mt-0.5 mb-0">
                                        Pilih Simpan untuk memperbarui bagian ini.
                                    </p>
                                </div>
                                <button type="button" wire:click="tutupModalSeksi" aria-label="Tutup formulir" class="flex h-8 w-8 items-center justify-center rounded-lg border border-outline-variant/50 text-on-surface-variant hover:bg-surface-container transition cursor-pointer">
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
                    <div class="fixed inset-0 z-[60] flex items-center justify-center p-4" wire:key="modal-anggota-{{ $modalNonce }}"
                         role="dialog" aria-modal="true" aria-label="{{ $editingIndex === null ? 'Tambah Anggota' : 'Ubah Anggota' }}" x-trap.noscroll="true" @keydown.escape.window.prevent="$wire.tutupModalAnggota()">
                        <div class="absolute inset-0 bg-black/45" wire:click="tutupModalAnggota"></div>

                        <div class="relative w-full max-w-lg max-h-[90vh] overflow-y-auto rounded-2xl bg-surface shadow-2xl border border-outline-variant/40">
                            <div class="flex items-center justify-between gap-3 px-5 py-4 border-b border-outline-variant/40">
                                <div>
                                    <h3 class="font-display text-base font-bold text-deep-slate mb-0">
                                        {{ $editingIndex === null ? 'Tambah Anggota' : 'Ubah Anggota' }}
                                    </h3>
                                    <p class="text-[11px] font-semibold text-on-surface-variant mt-0.5 mb-0">Anggota ke-{{ $anggotaKe }}</p>
                                </div>
                                <button type="button" wire:click="tutupModalAnggota" aria-label="Tutup formulir anggota" class="flex h-8 w-8 items-center justify-center rounded-lg border border-outline-variant/50 text-on-surface-variant hover:bg-surface-container transition cursor-pointer">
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
                                        <label for="member-{{ $key }}" class="text-sm font-semibold text-on-surface-variant block mb-1.5">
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
                                                <input type="file" x-ref="input" id="member-{{ $key }}" accept="image/*">
                                            </div>

                                            @if($memberDraft['existing_foto'] ?? null)
                                                <div class="mt-2 flex items-center gap-2.5">
                                                    <img src="{{ asset('storage/' . $memberDraft['existing_foto']) }}" class="h-16 w-14 rounded object-cover border border-outline-variant/30" alt="{{ $sub['label'] ?? 'Foto' }}">
                                                    <span class="text-[11px] font-semibold text-on-surface-variant">Foto lama tetap dipakai bila tidak diganti.</span>
                                                </div>
                                            @endif
                                        @else
                                            <input id="member-{{ $key }}" type="{{ $tipe === 'number' ? 'number' : 'text' }}"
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
                        <div class="fixed inset-0 z-[70] flex items-center justify-center p-4" role="dialog" aria-modal="true" aria-label="Hapus anggota" x-trap.noscroll="true" @keydown.escape.window.prevent="$wire.batalHapusAnggota()">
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

        </main>
    </div>

    <script>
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
        <div class="fixed inset-0 z-50 flex items-center justify-center bg-black/60 p-4" role="dialog" aria-modal="true" aria-label="Tarik data sebelumnya" x-trap.noscroll="true" @keydown.escape.window.prevent="$wire.closeReuseModal()">
            <div class="w-full max-w-2xl rounded-2xl bg-surface-container-lowest border border-outline-variant shadow-2xl overflow-hidden">
                <div class="flex items-center justify-between px-5 py-4 border-b border-outline-variant/50 bg-surface-container-low">
                    <div>
                        <h3 class="font-display text-base font-extrabold text-deep-slate m-0">Tarik Data dari Event Sebelumnya</h3>
                        <p class="text-[11px] text-on-surface-variant m-0 mt-0.5">Surat tugas tetap diunggah terpisah khusus event ini.</p>
                    </div>
                    <button type="button" wire:click="closeReuseModal" aria-label="Tutup riwayat" class="rounded-lg p-1.5 text-on-surface-variant hover:bg-surface-container cursor-pointer">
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
        <div x-show="showQrModal" x-trap.noscroll="showQrModal" role="dialog" aria-modal="true" aria-label="QR daftar ulang"
             x-cloak
             @keydown.escape.window="showQrModal = false"
             class="fixed inset-0 z-50 flex items-center justify-center bg-slate-950/60 p-4 backdrop-blur-xs">
            <div @click.outside="showQrModal = false"
                 class="w-full max-w-sm max-h-[90dvh] overflow-y-auto rounded-2xl border border-outline-variant/60 bg-white p-5 text-center shadow-2xl">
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

</div>
