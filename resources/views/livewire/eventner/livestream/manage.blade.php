<div>
    {{-- Page Header --}}
    <div class="card bg-info-subtle shadow-none position-relative overflow-hidden mb-4">
        <div class="card-body px-4 py-3">
            <div class="row align-items-center">
                <div class="col-9">
                    <h4 class="fw-semibold mb-8">Livestream Overlay</h4>
                    <nav aria-label="breadcrumb">
                        <ol class="breadcrumb mb-1">
                            <li class="breadcrumb-item">
                                <a class="text-muted text-decoration-none" href="{{ route('dashboard') }}">Home</a>
                            </li>
                            <li class="breadcrumb-item active" aria-current="page">Livestream Overlay</li>
                        </ol>
                    </nav>
                    <p class="mb-0 text-muted fs-2">Kelola overlay untuk live streaming event Anda (1920×1080 &amp; 9:16 vertikal).</p>
                </div>
                <div class="col-3 text-end mb-n5">
                    <img src="{{ asset('templates/assets/images/breadcrumb/ChatBc.png') }}" alt="" class="img-fluid mb-n4" style="max-height: 80px;" />
                </div>
            </div>
        </div>
    </div>

    {{-- ========== OVERLAY CONTROL PANEL (ACTIVE CATEGORY FOR ?mode=full) ========== --}}
    <div class="card w-100 mb-4">
        <div class="card-body p-5">
            <div class="d-flex flex-wrap align-items-center justify-content-between gap-3 mb-3">
                <div>
                    <h5 class="fs-6 fw-semibold text-deep-slate mb-1 d-inline-flex align-items-center gap-2">
                        <i class="ti ti-adjustments-horizontal text-primary"></i> Overlay Control Panel
                    </h5>
                    <p class="text-xs text-on-surface-variant mb-0">
                        Pilih kategori yang sedang tampil di <code>/overlay?mode=full</code>. Leaderboard &amp; komentar akan tersaring otomatis tanpa reload OBS.
                    </p>
                </div>
                @php $activeCatObj = $active_category_id ? $categories->firstWhere('id', $active_category_id) : null; @endphp
                <span class="badge {{ $activeCatObj ? 'bg-primary text-white' : 'bg-light text-deep-slate border' }} px-3 py-2" style="font-size: 12px; border-radius: 10px;">
                    {{ $activeCatObj ? 'Aktif: ' . ($activeCatObj->parent ? $activeCatObj->parent->name . ' — ' : '') . $activeCatObj->name : 'Aktif: Semua Kategori' }}
                </span>
            </div>

            <div class="d-flex flex-wrap gap-2">
                <button type="button"
                        wire:click="setActiveCategory(null)"
                        class="btn btn-sm d-inline-flex align-items-center gap-1.5 px-3 py-2 {{ !$active_category_id ? 'btn-primary' : 'btn-outline-secondary' }}"
                        style="border-radius: 10px; font-weight: 600; font-size: 12.5px;">
                    <i class="ti ti-layers-intersect"></i> Semua Kategori
                </button>

                @foreach($categories as $cat)
                    @php $isActive = (int) $active_category_id === (int) $cat->id; @endphp
                    <button type="button"
                            wire:click="setActiveCategory({{ $cat->id }})"
                            class="btn btn-sm d-inline-flex align-items-center gap-1.5 px-3 py-2 {{ $isActive ? 'btn-primary' : 'btn-outline-secondary' }}"
                            style="border-radius: 10px; font-weight: 600; font-size: 12.5px;">
                        <i class="ti ti-award"></i>
                        {{ $cat->parent ? $cat->parent->name . ' — ' : '' }}{{ $cat->name }}
                        <span class="opacity-75">({{ $cat->registrations_count ?? 0 }})</span>
                    </button>
                @endforeach
            </div>

            <div class="mt-4 pt-3 border-top d-flex flex-wrap align-items-center justify-content-between gap-2">
                <div>
                    <span class="fw-semibold text-deep-slate" style="font-size: 13px;">
                        <i class="ti ti-camera text-primary me-1"></i> VIP Fan Cam (&gt; 50 Vote)
                    </span>
                    <p class="text-xs text-on-surface-variant mb-0">Izinkan pemilih &gt; 50 vote mengambil foto selfie untuk tampil di live overlay.</p>
                </div>
                <button type="button"
                        wire:click="toggleFancam"
                        class="btn btn-sm {{ $enable_vote_fancam ? 'btn-success' : 'btn-outline-secondary' }} px-3 py-1.5"
                        style="border-radius: 10px; font-weight: 600; font-size: 12.5px;">
                    <i class="ti {{ $enable_vote_fancam ? 'ti-camera' : 'ti-camera-off' }} me-1"></i>
                    {{ $enable_vote_fancam ? 'Fan Cam Aktif' : 'Fan Cam Nonaktif' }}
                </button>
            </div>

            {{-- Kontrol Kontingen Sedang Tampil / Istirahat (Kiri Bawah Overlay) --}}
            <div class="mt-4 pt-4 border-top">
                <div class="d-flex flex-wrap align-items-center justify-content-between gap-2 mb-3">
                    <div>
                        <span class="fw-semibold text-deep-slate d-inline-flex align-items-center gap-1.5" style="font-size: 13.5px;">
                            <i class="ti ti-podium text-primary"></i> Kontingen Sedang Tampil (Kiri Bawah Overlay)
                        </span>
                        <p class="text-xs text-on-surface-variant mb-0">
                            Pilih sekolah yang sedang tampil atau aktifkan mode <strong>Istirahat</strong> untuk ditampilkan di pojok kiri bawah <code>/overlay?mode=greenscreen</code> &amp; <code>mode=full</code>.
                        </p>
                    </div>
                    <div class="d-flex flex-wrap gap-1.5">
                        <button type="button" wire:click="setStageStatus('performing')" class="btn btn-sm {{ $stage_status === 'performing' ? 'btn-primary' : 'btn-outline-secondary' }}" style="border-radius: 9px; font-size: 12px; font-weight: 600;">
                            <i class="ti ti-player-play me-1"></i> Sedang Tampil
                        </button>
                        <button type="button" wire:click="setStageStatus('break')" class="btn btn-sm {{ $stage_status === 'break' ? 'btn-warning text-dark' : 'btn-outline-secondary' }}" style="border-radius: 9px; font-size: 12px; font-weight: 600;">
                            <i class="ti ti-coffee me-1"></i> Sedang Istirahat
                        </button>
                        <button type="button" wire:click="setStageStatus('hidden')" class="btn btn-sm {{ $stage_status === 'hidden' ? 'btn-dark' : 'btn-outline-secondary' }}" style="border-radius: 9px; font-size: 12px; font-weight: 600;">
                            <i class="ti ti-eye-off me-1"></i> Sembunyikan
                        </button>
                    </div>
                </div>

                @if($stage_status === 'break')
                    <div class="p-3 rounded-xl bg-warning-subtle border border-warning mb-3">
                        <label class="fw-semibold text-deep-slate mb-1.5 d-block" style="font-size: 12.5px;">Pesan Istirahat</label>
                        <div class="d-flex flex-wrap gap-2 mb-2">
                            @foreach(['Istirahat / ISHOMA', 'Jeda Sesi — Segera Dilanjutkan', 'Penilaian Dewan Juri'] as $presetBreak)
                                <button type="button" wire:click="saveBreakLabel('{{ $presetBreak }}')" class="btn btn-sm btn-light border" style="font-size: 11.5px; border-radius: 8px;">{{ $presetBreak }}</button>
                            @endforeach
                        </div>
                        <div class="d-flex gap-2">
                            <input type="text" wire:model="stage_break_label" class="form-control form-control-sm" placeholder="Contoh: Istirahat 15 menit, sesi berikutnya pukul 13:00">
                            <button type="button" wire:click="saveBreakLabel()" class="btn btn-sm btn-warning fw-semibold text-dark px-3" style="white-space: nowrap;">Terapkan</button>
                        </div>
                    </div>
                @endif

                @if(!$active_category_id)
                    <div class="p-3 rounded-xl bg-light border text-xs text-muted">
                        <i class="ti ti-info-circle me-1"></i> Pilih salah satu <strong>kategori aktif</strong> di atas terlebih dahulu untuk menampilkan daftar kontingen pada kategori tersebut.
                    </div>
                @else
                    <div class="d-flex flex-wrap align-items-center gap-2 mb-2.5">
                        <input type="text" wire:model.live="stageSearch" class="form-control form-control-sm" placeholder="Cari nama sekolah / kontingen..." style="max-width: 280px;">
                        <button type="button" wire:click="nextRegistration" class="btn btn-sm btn-outline-primary d-inline-flex align-items-center gap-1" style="border-radius: 9px; font-weight: 600; font-size: 12px;">
                            Berikutnya <i class="ti ti-arrow-right"></i>
                        </button>
                    </div>

                    <div class="d-flex flex-wrap gap-2" style="max-height: 180px; overflow-y: auto;">
                        @php
                            $needle = mb_strtolower(trim($stageSearch));
                            $filteredRegs = collect($registrations)->filter(function ($r) use ($needle) {
                                if ($needle === '') return true;
                                $name = mb_strtolower(($r->display_name ?? $r->nama_sekolah) . ' ' . $r->nama_sekolah);
                                return str_contains($name, $needle);
                            });
                        @endphp
                        @forelse($filteredRegs as $reg)
                            @php $isOnStage = $stage_status === 'performing' && (int) $active_registration_id === (int) $reg->id; @endphp
                            <button type="button"
                                    wire:click="setActiveRegistration({{ $reg->id }})"
                                    class="btn btn-sm d-inline-flex align-items-center gap-1.5 px-3 py-1.5 {{ $isOnStage ? 'btn-primary' : 'btn-outline-secondary' }}"
                                    style="border-radius: 9px; font-weight: 600; font-size: 12px;">
                                @if($isOnStage)<i class="ti ti-live-photo"></i>@endif
                                {{ $reg->display_name ?? $reg->nama_sekolah }}
                            </button>
                        @empty
                            <span class="text-xs text-muted">Tidak ada kontingen yang cocok.</span>
                        @endforelse
                    </div>
                @endif
            </div>
        </div>
    </div>

    {{-- ========== PRESET MODES ========== --}}
    <div class="card w-100 mb-4">
        <div class="card-body p-5">
            <h5 class="fs-6 fw-semibold text-deep-slate mb-1">Mode Preset</h5>
            <p class="text-xs text-on-surface-variant mb-4">Klik untuk membuka overlay publik di tab baru.</p>

            <div class="row g-3">
                @php $slug = $eventner->slug; @endphp

                <div class="col-6 col-lg-3">
                    <a href="{{ event_url($eventner, 'overlay') }}?mode=full" target="_blank"
                       class="d-block p-4 rounded-2xl text-center text-decoration-none transition"
                       style="background: #f0f4ff; border: 2px solid #dbe4f0;"
                       onmouseover="this.style.borderColor='#0062ff';this.style.background='#e8f0ff'"
                       onmouseout="this.style.borderColor='#dbe4f0';this.style.background='#f0f4ff'">
                        <span class="d-inline-flex align-items-center justify-center" style="width: 48px; height: 48px; border-radius: 14px; background: #0062ff15; color: #0062ff; font-size: 24px; margin-bottom: 8px;">
                            <i class="ti ti-layout"></i>
                        </span>
                        <h6 class="fw-semibold text-deep-slate mb-0" style="font-size: 13px;">Full</h6>
                        <span class="text-xs text-on-surface-variant">Chroma + Side</span>
                    </a>
                </div>

                <div class="col-6 col-lg-3">
                    <a href="{{ event_url($eventner, 'overlay') }}?mode=vote" target="_blank"
                       class="d-block p-4 rounded-2xl text-center text-decoration-none transition"
                       style="background: #fef9f0; border: 2px solid #f5e6d0;"
                       onmouseover="this.style.borderColor='#f59e0b';this.style.background='#fff3e0'"
                       onmouseout="this.style.borderColor='#f5e6d0';this.style.background='#fef9f0'">
                        <span class="d-inline-flex align-items-center justify-center" style="width: 48px; height: 48px; border-radius: 14px; background: #f59e0b15; color: #f59e0b; font-size: 24px; margin-bottom: 8px;">
                            <i class="ti ti-heart-filled"></i>
                        </span>
                        <h6 class="fw-semibold text-deep-slate mb-0" style="font-size: 13px;">Vote</h6>
                        <span class="text-xs text-on-surface-variant">Leaderboard</span>
                    </a>
                </div>

                <div class="col-6 col-lg-3">
                    <a href="{{ event_url($eventner, 'overlay') }}?mode=comments" target="_blank"
                       class="d-block p-4 rounded-2xl text-center text-decoration-none transition"
                       style="background: #fdf0f4; border: 2px solid #f0d0dd;"
                       onmouseover="this.style.borderColor='#ec4899';this.style.background='#fce4ef'"
                       onmouseout="this.style.borderColor='#f0d0dd';this.style.background='#fdf0f4'">
                        <span class="d-inline-flex align-items-center justify-center" style="width: 48px; height: 48px; border-radius: 14px; background: #ec489915; color: #ec4899; font-size: 24px; margin-bottom: 8px;">
                            <i class="ti ti-message-chatbot"></i>
                        </span>
                        <h6 class="fw-semibold text-deep-slate mb-0" style="font-size: 13px;">Komentar</h6>
                        <span class="text-xs text-on-surface-variant">Komentar Vote Only</span>
                    </a>
                </div>

                <div class="col-6 col-lg-3">
                    <a href="{{ event_url($eventner, 'overlay') }}?mode=kegiatan" target="_blank"
                       class="d-block p-4 rounded-2xl text-center text-decoration-none transition"
                       style="background: #f5fdf5; border: 2px solid #d0e6d0;"
                       onmouseover="this.style.borderColor='#22c55e';this.style.background='#eafaea'"
                       onmouseout="this.style.borderColor='#d0e6d0';this.style.background='#f5fdf5'">
                        <span class="d-inline-flex align-items-center justify-center" style="width: 48px; height: 48px; border-radius: 14px; background: #22c55e15; color: #22c55e; font-size: 24px; margin-bottom: 8px;">
                            <i class="ti ti-calendar-stats"></i>
                        </span>
                        <h6 class="fw-semibold text-deep-slate mb-0" style="font-size: 13px;">Kegiatan</h6>
                        <span class="text-xs text-on-surface-variant">Data Kategori</span>
                    </a>
                </div>

                <div class="col-6 col-lg-3">
                    <a href="{{ event_url($eventner, 'overlay') }}?mode=greenscreen" target="_blank"
                       class="d-block p-4 rounded-2xl text-center text-decoration-none transition"
                       style="background: #f0faf0; border: 2px solid #c0e0c0;"
                       onmouseover="this.style.borderColor='#00FF00';this.style.background='#e0fae0'"
                       onmouseout="this.style.borderColor='#c0e0c0';this.style.background='#f0faf0'">
                        <span class="d-inline-flex align-items-center justify-center" style="width: 48px; height: 48px; border-radius: 14px; background: #00FF0015; color: #00cc00; font-size: 24px; margin-bottom: 8px;">
                            <i class="ti ti-color-picker"></i>
                        </span>
                        <h6 class="fw-semibold text-deep-slate mb-0" style="font-size: 13px;">Greenscreen</h6>
                        <span class="text-xs text-on-surface-variant">Chroma Key Only</span>
                    </a>
                </div>

                <div class="col-6 col-lg-3">
                    <a href="{{ event_url($eventner, 'overlay') }}?mode=sponsor" target="_blank"
                       class="d-block p-4 rounded-2xl text-center text-decoration-none transition"
                       style="background: #fdf2f8; border: 2px solid #f5d0e6;"
                       onmouseover="this.style.borderColor='#ec4899';this.style.background='#fce7f3'"
                       onmouseout="this.style.borderColor='#f5d0e6';this.style.background='#fdf2f8'">
                        <span class="d-inline-flex align-items-center justify-center" style="width: 48px; height: 48px; border-radius: 14px; background: #ec489915; color: #ec4899; font-size: 24px; margin-bottom: 8px;">
                            <i class="ti ti-star-filled"></i>
                        </span>
                        <h6 class="fw-semibold text-deep-slate mb-0" style="font-size: 13px;">Sponsor</h6>
                        <span class="text-xs text-on-surface-variant">Sponsor &amp; Partner</span>
                    </a>
                </div>
            </div>
        </div>
    </div>

    {{-- ========== OVERLAY VERTIKAL 9:16 (INSTAGRAM & TIKTOK LIVE) ========== --}}
    <div class="card w-100 mb-4">
        <div class="card-body p-5">
            <div class="d-flex flex-wrap align-items-center justify-content-between gap-2 mb-4">
                <div>
                    <h5 class="fs-6 fw-semibold text-deep-slate mb-1"><i class="ti ti-device-mobile me-1 text-primary"></i> Overlay Vertikal (Instagram &amp; TikTok Live — 9:16)</h5>
                    <p class="text-xs text-on-surface-variant mb-0">Kanvas <strong>1080 × 1920</strong> untuk TikTok Live Studio, OBS Vertical, atau PRISM Live. Otomatis sinkron dengan Kategori Aktif, Kontingen Sedang Tampil &amp; Mode Istirahat.</p>
                </div>
                <span class="badge bg-primary-subtle text-primary px-3 py-2">9:16 Portrait</span>
            </div>

            <div class="row g-3">
                @php
                    $verticalModes = [
                        ['mode' => 'vertical-full', 'title' => 'Vertical Full', 'desc' => 'Top 5 + Stage + QR', 'icon' => 'ti-layout-rows', 'color' => '#2563eb', 'bg' => '#eff6ff', 'border' => '#bfdbfe'],
                        ['mode' => 'vertical-greenscreen', 'title' => 'Vertical Greenscreen', 'desc' => 'Chroma Key #00FF00', 'icon' => 'ti-color-picker', 'color' => '#16a34a', 'bg' => '#f0fdf4', 'border' => '#bbf7d0'],
                        ['mode' => 'vertical-vote', 'title' => 'Vertical Vote', 'desc' => 'Top 8 + QR Fancam', 'icon' => 'ti-heart', 'color' => '#e11d48', 'bg' => '#fff1f2', 'border' => '#fecdd3'],
                        ['mode' => 'vertical-break', 'title' => 'Vertical Istirahat', 'desc' => 'Jeda + Sponsor + QR', 'icon' => 'ti-coffee', 'color' => '#d97706', 'bg' => '#fffbeb', 'border' => '#fde68a'],
                    ];
                @endphp
                @foreach($verticalModes as $vm)
                    @php $vUrl = event_url($eventner, 'overlay') . '?mode=' . $vm['mode']; @endphp
                    <div class="col-6 col-lg-3">
                        <div class="p-4 rounded-2xl text-center h-100 d-flex flex-column justify-content-between"
                             style="background: {{ $vm['bg'] }}; border: 2px solid {{ $vm['border'] }};">
                            <div>
                                <span class="d-inline-flex align-items-center justify-center" style="width: 48px; height: 48px; border-radius: 14px; background: {{ $vm['color'] }}18; color: {{ $vm['color'] }}; font-size: 24px; margin-bottom: 8px;">
                                    <i class="ti {{ $vm['icon'] }}"></i>
                                </span>
                                <h6 class="fw-semibold text-deep-slate mb-1" style="font-size: 13px;">{{ $vm['title'] }}</h6>
                                <span class="text-xs text-on-surface-variant d-block mb-3">{{ $vm['desc'] }}</span>
                            </div>
                            <div class="d-flex gap-2 justify-content-center">
                                <button type="button" class="btn btn-sm btn-outline-secondary"
                                        onclick="navigator.clipboard.writeText('{{ $vUrl }}'); this.innerHTML='<i class=\'ti ti-check\'></i>'; setTimeout(() => this.innerHTML='<i class=\'ti ti-copy\'></i>', 1500);"
                                        title="Salin URL {{ $vm['title'] }}">
                                    <i class="ti ti-copy"></i>
                                </button>
                                <a href="{{ $vUrl }}" target="_blank" class="btn btn-sm btn-dark">
                                    <i class="ti ti-external-link me-1"></i> Buka
                                </a>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    </div>

    {{-- ========== PER KATEGORI OVERLAYS ========== --}}
    @if($categories->isNotEmpty())
    <div class="card w-100 mb-4">
        <div class="card-body p-5">
            <h5 class="fs-6 fw-semibold text-deep-slate mb-1">Overlay Per Kategori</h5>
            <p class="text-xs text-on-surface-variant mb-4">Rank vote + komentar, scoped ke satu kategori — cocok untuk OBS per segmen lomba.</p>

            <div class="row g-3">
                @foreach($categories as $cat)
                    <div class="col-6 col-lg-3">
                        <a href="{{ event_url($eventner, 'overlay') }}?mode=category&selectedCategoryId={{ $cat->id }}" target="_blank"
                           class="d-block p-4 rounded-2xl text-decoration-none transition"
                           style="background: #f0f4f8; border: 2px solid #d0dae4;"
                           onmouseover="this.style.borderColor='#6366f1';this.style.background='#e8ecf4'"
                           onmouseout="this.style.borderColor='#d0dae4';this.style.background='#f0f4f8'">
                            <span class="d-inline-flex align-items-center justify-center" style="width: 48px; height: 48px; border-radius: 14px; background: #6366f115; color: #6366f1; font-size: 24px; margin-bottom: 8px;">
                                <i class="ti ti-award"></i>
                            </span>
                            <h6 class="fw-semibold text-deep-slate mb-0 text-truncate" style="font-size: 13px;">
                                {{ $cat->parent ? $cat->parent->name . ' — ' : '' }}{{ $cat->name }}
                            </h6>
                            <span class="text-xs text-on-surface-variant">{{ $cat->registrations_count }} kontingen</span>
                        </a>
                    </div>
                @endforeach
            </div>
        </div>
    </div>
    @endif

    {{-- ========== CUSTOM OVERLAY SETTINGS ========== --}}
    <div class="card w-100 mb-4">
        <div class="card-body p-5">
            <h5 class="fs-6 fw-semibold text-deep-slate mb-1">Kustom Overlay</h5>
            <p class="text-xs text-on-surface-variant mb-4">Atur komponen yang tampil di overlay kustom Anda.</p>

            <form wire:submit="saveSettings">
                <div class="d-flex flex-column gap-4">
                    {{-- Components Toggle --}}
                    <div class="d-flex flex-column gap-3">
                        <label class="d-flex align-items-center gap-3 p-3 rounded-xl border" style="border-color: #e5e7eb;">
                            <input type="checkbox" wire:model="show_header" class="form-check-input" style="width: 20px; height: 20px;">
                            <div>
                                <span class="fw-semibold text-deep-slate" style="font-size: 14px;">Header</span>
                                <p class="text-xs text-on-surface-variant mb-0">Logo event, nama, jam, dan badge LIVE</p>
                            </div>
                        </label>

                        <label class="d-flex align-items-center gap-3 p-3 rounded-xl border" style="border-color: #e5e7eb;">
                            <input type="checkbox" wire:model="show_vote_leaderboard" class="form-check-input" style="width: 20px; height: 20px;">
                            <div>
                                <span class="fw-semibold text-deep-slate" style="font-size: 14px;">Vote Leaderboard</span>
                                <p class="text-xs text-on-surface-variant mb-0">Podium juara + peringkat kontingen</p>
                            </div>
                        </label>

                        <label class="d-flex align-items-center gap-3 p-3 rounded-xl border" style="border-color: #e5e7eb;">
                            <input type="checkbox" wire:model="show_kegiatan" class="form-check-input" style="width: 20px; height: 20px;">
                            <div>
                                <span class="fw-semibold text-deep-slate" style="font-size: 14px;">Data Kegiatan</span>
                                <p class="text-xs text-on-surface-variant mb-0">Daftar kategori lomba dan jumlah kontingen</p>
                            </div>
                        </label>

                        <label class="d-flex align-items-center gap-3 p-3 rounded-xl border" style="border-color: #e5e7eb;">
                            <input type="checkbox" wire:model="show_footer" class="form-check-input" style="width: 20px; height: 20px;">
                            <div>
                                <span class="fw-semibold text-deep-slate" style="font-size: 14px;">Footer</span>
                                <p class="text-xs text-on-surface-variant mb-0">Powered by {{ app_name() }}</p>
                            </div>
                        </label>

                        <div class="p-3 rounded-xl border" style="border-color: #e5e7eb;">
                            <label class="fw-semibold text-deep-slate mb-1" style="font-size: 14px;">Teks Berjalan (Marquee)</label>
                            <p class="text-xs text-on-surface-variant mb-2">Teks yang berjalan di bagian bawah overlay.</p>
                            <input type="text" wire:model="marquee_text" class="form-control form-control-sm" placeholder="Contoh: Selamat datang di acara kami!" style="max-width: 500px;">
                        </div>
                    </div>
                </div>

                <button type="submit" class="btn btn-primary d-inline-flex align-items-center gap-2 px-4 py-2.5 mt-4"
                        style="font-weight: 600; font-size: 14px; border-radius: 12px;">
                    <i class="ti ti-device-floppy"></i> Simpan Pengaturan
                </button>
            </form>
        </div>
    </div>

    {{-- ========== VIDEOTRON DISPLAY (layar venue) ========== --}}
    <div class="card w-100 mb-4">
        <div class="card-body p-5">
            <h5 class="fs-6 fw-semibold text-deep-slate mb-1"><i class="ti ti-device-tv me-1 text-primary"></i> Videotron Display</h5>
            <p class="text-xs text-on-surface-variant mb-4">Layar big-screen di venue (bukan overlay OBS). Buka di TV/browser layar, fit otomatis 16:9.</p>

            <div class="row g-3 mb-4">
                @php $vtModes = ['welcome' => ['Selamat Datang', 'ti-home', '#0062ff'], 'drawing' => ['Urutan Tampil', 'ti-list-numbers', '#6366f1'], 'vote' => ['Klasemen Vote', 'ti-heart-filled', '#f59e0b'], 'champion' => ['Pengumuman Juara', 'ti-trophy', '#eab308'], 'rundown' => ['Agenda', 'ti-calendar-stats', '#22c55e'], 'sponsor' => ['Sponsor', 'ti-star-filled', '#ec4899'], 'loop' => ['Auto-loop', 'ti-refresh', '#0ea5e9']]; @endphp
                @foreach($vtModes as $vtMode => [$label, $icon, $color])
                    <div class="col-6 col-lg-3">
                        <a href="{{ event_url($eventner, 'videotron') }}?mode={{ $vtMode }}" target="_blank"
                           class="d-block p-3 rounded-2xl text-decoration-none transition"
                           style="background: #f6f8fb; border: 2px solid #e2e8f0;">
                            <span class="d-inline-flex align-items-center justify-center" style="width: 38px; height: 38px; border-radius: 11px; background: {{ $color }}15; color: {{ $color }}; font-size: 19px; margin-bottom: 6px;">
                                <i class="ti {{ $icon }}"></i>
                            </span>
                            <h6 class="fw-semibold text-deep-slate mb-0" style="font-size: 12.5px;">{{ $label }}</h6>
                        </a>
                    </div>
                @endforeach
            </div>

            @php $vtUrl = event_url($eventner, 'videotron'); @endphp
            <div class="d-flex align-items-center gap-2 flex-wrap">
                <code class="flex-fill p-3 rounded-xl bg-light d-inline-block" style="font-size: 12px; word-break: break-all; max-width: 700px;">
                    {{ $vtUrl }}?mode=loop
                </code>
                <button type="button" class="btn btn-outline-secondary d-inline-flex align-items-center gap-2 px-4"
                        style="border-radius: 12px; font-weight: 600; font-size: 13px; border-color: #dbe4f0;"
                        onclick="navigator.clipboard.writeText('{{ $vtUrl }}?mode=loop'); this.innerHTML='<i class=\'ti ti-check\'></i> Tersalin!'">
                    <i class="ti ti-copy"></i> Salin
                </button>
                <a href="{{ $vtUrl }}?mode=loop" target="_blank" class="btn btn-primary d-inline-flex align-items-center gap-2 px-4"
                   style="border-radius: 12px; font-weight: 600; font-size: 13px;">
                    <i class="ti ti-external-link"></i> Buka
                </a>
            </div>
        </div>
    </div>

    {{-- ========== URL PREVIEW + COPY ========== --}}
    <div class="card w-100">
        <div class="card-body p-5">
            <h5 class="fs-6 fw-semibold text-deep-slate mb-1">URL Overlay</h5>
            <p class="text-xs text-on-surface-variant mb-4">Gunakan URL ini di OBS (Browser Source, 1920×1080).</p>

            @php
                $overlayUrl = event_url($eventner, 'overlay') . '?mode=custom';
            @endphp

            <div class="d-flex align-items-center gap-2 flex-wrap">
                <code class="flex-fill p-3 rounded-xl bg-light d-inline-block" style="font-size: 12px; word-break: break-all; max-width: 700px;">
                    {{ $overlayUrl }}
                </code>
                <button type="button" class="btn btn-outline-secondary d-inline-flex align-items-center gap-2 px-4"
                        style="border-radius: 12px; font-weight: 600; font-size: 13px; border-color: #dbe4f0;"
                        onclick="navigator.clipboard.writeText('{{ $overlayUrl }}'); this.innerHTML='<i class=\'ti ti-check\'></i> Tersalin!'">
                    <i class="ti ti-copy"></i> Salin URL
                </button>
                <a href="{{ $overlayUrl }}" target="_blank" class="btn btn-primary d-inline-flex align-items-center gap-2 px-4"
                   style="border-radius: 12px; font-weight: 600; font-size: 13px;">
                    <i class="ti ti-external-link"></i> Buka
                </a>
            </div>

            {{-- Stats Preview --}}
            <div class="row g-3 mt-4">
                <div class="col-4">
                    <div class="p-3 rounded-xl bg-light text-center">
                        <div class="fw-semibold text-primary" style="font-size: 24px;">{{ number_format($totalVoteCount, 0, ',', '.') }}</div>
                        <span class="text-xs text-on-surface-variant">Total Vote</span>
                    </div>
                </div>
                <div class="col-4">
                    <div class="p-3 rounded-xl bg-light text-center">
                        <div class="fw-semibold" style="font-size: 24px; color: #22c55e;">{{ number_format($totalParticipants) }}</div>
                        <span class="text-xs text-on-surface-variant">Peserta</span>
                    </div>
                </div>
                <div class="col-4">
                    <div class="p-3 rounded-xl bg-light text-center">
                        <div class="fw-semibold" style="font-size: 24px; color: #f59e0b;">{{ count($categories) }}</div>
                        <span class="text-xs text-on-surface-variant">Kategori</span>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
