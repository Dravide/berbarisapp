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
                    <p class="mb-0 text-muted fs-2">Kelola overlay untuk live streaming event Anda (1920x1080 &amp; 9:16 vertikal).</p>
                </div>
                <div class="col-3 text-end mb-n5">
                    <img src="{{ asset('templates/assets/images/breadcrumb/ChatBc.png') }}" alt="" class="img-fluid mb-n4" style="max-height: 80px;" />
                </div>
            </div>
        </div>
    </div>

    {{-- OVERLAY CONTROL PANEL (ACTIVE CATEGORY FOR ?mode=full) --}}
    <div class="card w-100 mb-4">
        <div class="card-body p-4">
            <div class="d-flex flex-wrap align-items-center justify-content-between gap-3 mb-3">
                <div>
                    <h5 class="card-title fw-semibold mb-1 d-inline-flex align-items-center gap-2">
                        <i class="ti ti-adjustments-horizontal text-primary"></i> Overlay Control Panel
                    </h5>
                    <p class="text-muted small mb-0">
                        Pilih kategori yang sedang tampil di <code>/overlay?mode=full</code>. Leaderboard &amp; komentar akan tersaring otomatis tanpa reload OBS.
                    </p>
                </div>
                @php $activeCatObj = $active_category_id ? $categories->firstWhere('id', $active_category_id) : null; @endphp
                <span class="badge rounded-pill {{ $activeCatObj ? 'bg-primary-subtle text-primary' : 'bg-secondary-subtle text-secondary' }} d-inline-flex align-items-center gap-2 px-3 py-2">
                    <span class="ev-status-dot" aria-hidden="true"></span>
                    {{ $activeCatObj ? 'Aktif: ' . ($activeCatObj->parent ? $activeCatObj->parent->name . ' - ' : '') . $activeCatObj->name : 'Aktif: Semua Kategori' }}
                </span>
            </div>

            <div class="d-flex flex-wrap gap-2">
                <button type="button"
                        wire:click="setActiveCategory(null)"
                        class="btn btn-sm d-inline-flex align-items-center gap-1 {{ !$active_category_id ? 'btn-primary' : 'btn-outline-secondary' }}">
                    <i class="ti ti-layers-intersect"></i> Semua Kategori
                </button>

                @foreach($categories as $cat)
                    @php $isActive = (int) $active_category_id === (int) $cat->id; @endphp
                    <button type="button"
                            wire:click="setActiveCategory({{ $cat->id }})"
                            class="btn btn-sm d-inline-flex align-items-center gap-1 {{ $isActive ? 'btn-primary' : 'btn-outline-secondary' }}">
                        <i class="ti ti-award"></i>
                        {{ $cat->parent ? $cat->parent->name . ' - ' : '' }}{{ $cat->name }}
                        <span class="opacity-75">({{ $cat->registrations_count ?? 0 }})</span>
                    </button>
                @endforeach
            </div>

            <div class="mt-4 pt-3 border-top d-flex flex-wrap align-items-center justify-content-between gap-2">
                <div>
                    <span class="fw-semibold text-body small d-block">
                        <i class="ti ti-camera text-primary me-1"></i> VIP Fan Cam (&gt; 50 Vote)
                    </span>
                    <p class="text-muted small mb-0">Izinkan pemilih &gt; 50 vote mengambil foto selfie untuk tampil di live overlay.</p>
                </div>
                <button type="button"
                        wire:click="toggleFancam"
                        class="btn btn-sm {{ $enable_vote_fancam ? 'btn-success' : 'btn-outline-secondary' }}">
                    <i class="ti {{ $enable_vote_fancam ? 'ti-camera' : 'ti-camera-off' }} me-1"></i>
                    {{ $enable_vote_fancam ? 'Fan Cam Aktif' : 'Fan Cam Nonaktif' }}
                </button>
            </div>

            {{-- Kontrol Kontingen Sedang Tampil / Istirahat (Kiri Bawah Overlay) --}}
            <div class="mt-4 pt-4 border-top">
                <div class="d-flex flex-wrap align-items-center justify-content-between gap-2 mb-3">
                    <div>
                        <span class="fw-semibold text-body d-inline-flex align-items-center gap-1">
                            <i class="ti ti-podium text-primary"></i> Kontingen Sedang Tampil (Kiri Bawah Overlay)
                        </span>
                        <p class="text-muted small mb-0">
                            Pilih sekolah yang sedang tampil atau aktifkan mode <strong>Istirahat</strong> untuk ditampilkan di pojok kiri bawah <code>/overlay?mode=greenscreen</code> &amp; <code>mode=full</code>.
                        </p>
                    </div>
                    <div class="d-flex flex-wrap gap-2">
                        <button type="button" wire:click="setStageStatus('performing')" class="btn btn-sm {{ $stage_status === 'performing' ? 'btn-primary' : 'btn-outline-secondary' }}">
                            <i class="ti ti-player-play me-1"></i> Sedang Tampil
                        </button>
                        <button type="button" wire:click="setStageStatus('break')" class="btn btn-sm {{ $stage_status === 'break' ? 'btn-warning' : 'btn-outline-secondary' }}">
                            <i class="ti ti-coffee me-1"></i> Sedang Istirahat
                        </button>
                        <button type="button" wire:click="setStageStatus('hidden')" class="btn btn-sm {{ $stage_status === 'hidden' ? 'btn-secondary' : 'btn-outline-secondary' }}">
                            <i class="ti ti-eye-off me-1"></i> Sembunyikan
                        </button>
                    </div>
                </div>

                @if($stage_status === 'break')
                    <div class="p-3 rounded bg-warning-subtle border border-warning-subtle mb-3">
                        <label for="stage-break-label" class="form-label fw-semibold small mb-2 d-block">Pesan Istirahat</label>
                        <div class="d-flex flex-wrap gap-2 mb-2">
                            @foreach(['Istirahat / ISHOMA', 'Jeda Sesi - Segera Dilanjutkan', 'Penilaian Dewan Juri'] as $presetBreak)
                                <button type="button" wire:click="saveBreakLabel('{{ $presetBreak }}')" class="btn btn-sm btn-outline-secondary">{{ $presetBreak }}</button>
                            @endforeach
                        </div>
                        <div class="d-flex gap-2">
                            <input type="text" id="stage-break-label" wire:model="stage_break_label" class="form-control form-control-sm" placeholder="Contoh: Istirahat 15 menit, sesi berikutnya pukul 13:00">
                            <button type="button" wire:click="saveBreakLabel()" class="btn btn-sm btn-warning fw-semibold text-nowrap">Terapkan</button>
                        </div>
                    </div>
                @endif

                @if(!$active_category_id)
                    <div class="p-3 rounded bg-body-tertiary border small text-muted">
                        <i class="ti ti-info-circle me-1"></i> Pilih salah satu <strong>kategori aktif</strong> di atas terlebih dahulu untuk menampilkan daftar kontingen pada kategori tersebut.
                    </div>
                @else
                    <div class="d-flex flex-wrap align-items-center gap-2 mb-3">
                        <input type="text" wire:model.live="stageSearch" class="form-control form-control-sm" placeholder="Cari nama sekolah / kontingen..." aria-label="Cari nama sekolah atau kontingen" style="max-width: 280px;">
                        <button type="button" wire:click="nextRegistration" class="btn btn-sm btn-outline-primary d-inline-flex align-items-center gap-1">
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
                                    class="btn btn-sm d-inline-flex align-items-center gap-1 {{ $isOnStage ? 'btn-primary' : 'btn-outline-secondary' }}">
                                @if($isOnStage)<i class="ti ti-live-photo"></i>@endif
                                {{ $reg->display_name ?? $reg->nama_sekolah }}
                            </button>
                        @empty
                            <span class="small text-muted">Tidak ada kontingen yang cocok.</span>
                        @endforelse
                    </div>
                @endif
            </div>
        </div>
    </div>

    {{-- PRESET MODES --}}
    <div class="card w-100 mb-4">
        <div class="card-body p-4">
            <h5 class="card-title fw-semibold mb-1">Mode Preset</h5>
            <p class="text-muted small mb-4">Klik untuk membuka overlay publik di tab baru.</p>

            <div class="row g-3">
                @php
                    $presetModes = [
                        ['mode' => 'full', 'title' => 'Full', 'desc' => 'Chroma + Side', 'icon' => 'ti-layout', 'badge' => 'bg-primary-subtle text-primary'],
                        ['mode' => 'vote', 'title' => 'Vote', 'desc' => 'Leaderboard', 'icon' => 'ti-heart-filled', 'badge' => 'bg-warning-subtle text-warning'],
                        ['mode' => 'comments', 'title' => 'Komentar', 'desc' => 'Komentar Vote Only', 'icon' => 'ti-message-chatbot', 'badge' => 'bg-danger-subtle text-danger'],
                        ['mode' => 'kegiatan', 'title' => 'Kegiatan', 'desc' => 'Data Kategori', 'icon' => 'ti-calendar-stats', 'badge' => 'bg-success-subtle text-success'],
                        ['mode' => 'greenscreen', 'title' => 'Greenscreen', 'desc' => 'Chroma Key Only', 'icon' => 'ti-color-picker', 'badge' => 'bg-success-subtle text-success'],
                        ['mode' => 'sponsor', 'title' => 'Sponsor', 'desc' => 'Sponsor & Partner', 'icon' => 'ti-star-filled', 'badge' => 'bg-info-subtle text-info'],
                    ];
                @endphp

                @foreach($presetModes as $pm)
                    <div class="col-6 col-lg-3">
                        <a href="{{ event_url($eventner, 'overlay') }}?mode={{ $pm['mode'] }}" target="_blank"
                           class="d-block p-4 rounded-3 bg-body-tertiary border text-center text-decoration-none h-100">
                            <span class="d-inline-flex align-items-center justify-content-center rounded-3 mb-2 {{ $pm['badge'] }}" style="width: 48px; height: 48px; font-size: 24px;">
                                <i class="ti {{ $pm['icon'] }}"></i>
                            </span>
                            <h6 class="fw-semibold text-body mb-0">{{ $pm['title'] }}</h6>
                            <span class="text-muted small">{{ $pm['desc'] }}</span>
                        </a>
                    </div>
                @endforeach
            </div>
        </div>
    </div>

    {{-- OVERLAY VERTIKAL 9:16 (INSTAGRAM & TIKTOK LIVE) --}}
    <div class="card w-100 mb-4">
        <div class="card-body p-4">
            <div class="d-flex flex-wrap align-items-center justify-content-between gap-2 mb-4">
                <div>
                    <h5 class="card-title fw-semibold mb-1"><i class="ti ti-device-mobile me-1 text-primary"></i> Overlay Vertikal (Instagram &amp; TikTok Live, 9:16)</h5>
                    <p class="text-muted small mb-0">Kanvas <strong>1080 x 1920</strong> untuk TikTok Live Studio, OBS Vertical, atau PRISM Live. Otomatis sinkron dengan Kategori Aktif, Kontingen Sedang Tampil &amp; Mode Istirahat.</p>
                </div>
                <span class="badge rounded-pill bg-primary-subtle text-primary px-3 py-2">9:16 Portrait</span>
            </div>

            <div class="row g-3">
                @php
                    $verticalModes = [
                        ['mode' => 'vertical-full', 'title' => 'Vertical Full', 'desc' => 'Top 5 + Stage + QR', 'icon' => 'ti-layout-rows', 'badge' => 'bg-primary-subtle text-primary'],
                        ['mode' => 'vertical-greenscreen', 'title' => 'Vertical Greenscreen', 'desc' => 'Chroma Key #00FF00', 'icon' => 'ti-color-picker', 'badge' => 'bg-success-subtle text-success'],
                        ['mode' => 'vertical-vote', 'title' => 'Vertical Vote', 'desc' => 'Top 8 + QR Fancam', 'icon' => 'ti-heart', 'badge' => 'bg-danger-subtle text-danger'],
                        ['mode' => 'vertical-break', 'title' => 'Vertical Istirahat', 'desc' => 'Jeda + Sponsor + QR', 'icon' => 'ti-coffee', 'badge' => 'bg-warning-subtle text-warning'],
                    ];
                @endphp
                @foreach($verticalModes as $vm)
                    @php $vUrl = event_url($eventner, 'overlay') . '?mode=' . $vm['mode']; @endphp
                    <div class="col-6 col-lg-3">
                        <div class="p-4 rounded-3 bg-body-tertiary border text-center h-100 d-flex flex-column justify-content-between">
                            <div>
                                <span class="d-inline-flex align-items-center justify-content-center rounded-3 mb-2 {{ $vm['badge'] }}" style="width: 48px; height: 48px; font-size: 24px;">
                                    <i class="ti {{ $vm['icon'] }}"></i>
                                </span>
                                <h6 class="fw-semibold text-body mb-1">{{ $vm['title'] }}</h6>
                                <span class="text-muted small d-block mb-3">{{ $vm['desc'] }}</span>
                            </div>
                            <div class="d-flex gap-2 justify-content-center">
                                <button type="button" class="btn btn-sm btn-outline-secondary"
                                        onclick="navigator.clipboard.writeText('{{ $vUrl }}'); this.innerHTML='<i class=\'ti ti-check\'></i>'; setTimeout(() => this.innerHTML='<i class=\'ti ti-copy\'></i>', 1500);"
                                        title="Salin URL {{ $vm['title'] }}"
                                        aria-label="Salin URL {{ $vm['title'] }}">
                                    <i class="ti ti-copy"></i>
                                </button>
                                <a href="{{ $vUrl }}" target="_blank" class="btn btn-sm btn-primary">
                                    <i class="ti ti-external-link me-1"></i> Buka
                                </a>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    </div>

    {{-- PER KATEGORI OVERLAYS --}}
    @if($categories->isNotEmpty())
    <div class="card w-100 mb-4">
        <div class="card-body p-4">
            <h5 class="card-title fw-semibold mb-1">Overlay Per Kategori</h5>
            <p class="text-muted small mb-4">Rank vote + komentar khusus satu kategori, cocok untuk OBS per segmen lomba.</p>

            <div class="row g-3">
                @foreach($categories as $cat)
                    <div class="col-6 col-lg-3">
                        <a href="{{ event_url($eventner, 'overlay') }}?mode=category&selectedCategoryId={{ $cat->id }}" target="_blank"
                           class="d-block p-4 rounded-3 bg-body-tertiary border text-decoration-none h-100">
                            <span class="d-inline-flex align-items-center justify-content-center rounded-3 mb-2 bg-primary-subtle text-primary" style="width: 48px; height: 48px; font-size: 24px;">
                                <i class="ti ti-award"></i>
                            </span>
                            <h6 class="fw-semibold text-body mb-0 text-truncate">
                                {{ $cat->parent ? $cat->parent->name . ' - ' : '' }}{{ $cat->name }}
                            </h6>
                            <span class="text-muted small">{{ $cat->registrations_count }} kontingen</span>
                        </a>
                    </div>
                @endforeach
            </div>
        </div>
    </div>
    @endif

    {{-- CUSTOM OVERLAY SETTINGS --}}
    <div class="card w-100 mb-4">
        <div class="card-body p-4">
            <h5 class="card-title fw-semibold mb-1">Kustom Overlay</h5>
            <p class="text-muted small mb-4">Atur komponen yang tampil di overlay kustom Anda.</p>

            <form wire:submit="saveSettings">
                <div class="d-flex flex-column gap-3">
                    <label for="ov-show-header" class="d-flex align-items-center gap-3 p-3 rounded border bg-body-tertiary" style="cursor: pointer;">
                        <input type="checkbox" id="ov-show-header" wire:model="show_header" class="form-check-input mt-0" style="width: 20px; height: 20px;">
                        <div>
                            <span class="fw-semibold text-body d-block">Header</span>
                            <p class="text-muted small mb-0">Logo event, nama, jam, dan badge LIVE</p>
                        </div>
                    </label>

                    <label for="ov-show-vote" class="d-flex align-items-center gap-3 p-3 rounded border bg-body-tertiary" style="cursor: pointer;">
                        <input type="checkbox" id="ov-show-vote" wire:model="show_vote_leaderboard" class="form-check-input mt-0" style="width: 20px; height: 20px;">
                        <div>
                            <span class="fw-semibold text-body d-block">Vote Leaderboard</span>
                            <p class="text-muted small mb-0">Podium juara + peringkat kontingen</p>
                        </div>
                    </label>

                    <label for="ov-show-kegiatan" class="d-flex align-items-center gap-3 p-3 rounded border bg-body-tertiary" style="cursor: pointer;">
                        <input type="checkbox" id="ov-show-kegiatan" wire:model="show_kegiatan" class="form-check-input mt-0" style="width: 20px; height: 20px;">
                        <div>
                            <span class="fw-semibold text-body d-block">Data Kegiatan</span>
                            <p class="text-muted small mb-0">Daftar kategori lomba dan jumlah kontingen</p>
                        </div>
                    </label>

                    <label for="ov-show-footer" class="d-flex align-items-center gap-3 p-3 rounded border bg-body-tertiary" style="cursor: pointer;">
                        <input type="checkbox" id="ov-show-footer" wire:model="show_footer" class="form-check-input mt-0" style="width: 20px; height: 20px;">
                        <div>
                            <span class="fw-semibold text-body d-block">Footer</span>
                            <p class="text-muted small mb-0">Powered by {{ app_name() }}</p>
                        </div>
                    </label>

                    <div class="p-3 rounded border bg-body-tertiary">
                        <label for="marquee-text" class="form-label fw-semibold mb-1">Teks Berjalan (Marquee)</label>
                        <p class="text-muted small mb-2">Teks yang berjalan di bagian bawah overlay.</p>
                        <input type="text" id="marquee-text" wire:model="marquee_text" class="form-control form-control-sm" placeholder="Contoh: Selamat datang di acara kami!" style="max-width: 500px;">
                    </div>
                </div>

                <button type="submit" class="btn btn-primary mt-4" wire:loading.attr="disabled" wire:target="saveSettings">
                    <span wire:loading.remove wire:target="saveSettings">
                        <i class="ti ti-device-floppy me-1"></i> Simpan Pengaturan
                    </span>
                    <span wire:loading wire:target="saveSettings">
                        <span class="spinner-border spinner-border-sm me-1" role="status" aria-hidden="true"></span> Menyimpan...
                    </span>
                </button>
            </form>
        </div>
    </div>

    {{-- VIDEOTRON DISPLAY (layar venue) --}}
    <div class="card w-100 mb-4">
        <div class="card-body p-4">
            <h5 class="card-title fw-semibold mb-1"><i class="ti ti-device-tv me-1 text-primary"></i> Videotron Display</h5>
            <p class="text-muted small mb-4">Layar big-screen di venue (bukan overlay OBS). Buka di TV/browser layar, fit otomatis 16:9.</p>

            <div class="row g-3 mb-4">
                @php
                    $vtModes = [
                        'welcome' => ['Selamat Datang', 'ti-home', 'bg-primary-subtle text-primary'],
                        'drawing' => ['Urutan Tampil', 'ti-list-numbers', 'bg-info-subtle text-info'],
                        'vote' => ['Klasemen Vote', 'ti-heart-filled', 'bg-warning-subtle text-warning'],
                        'champion' => ['Pengumuman Juara', 'ti-trophy', 'bg-warning-subtle text-warning'],
                        'rundown' => ['Agenda', 'ti-calendar-stats', 'bg-success-subtle text-success'],
                        'sponsor' => ['Sponsor', 'ti-star-filled', 'bg-danger-subtle text-danger'],
                        'loop' => ['Auto-loop', 'ti-refresh', 'bg-info-subtle text-info'],
                    ];
                @endphp
                @foreach($vtModes as $vtMode => [$label, $icon, $badgeClass])
                    <div class="col-6 col-lg-3">
                        <a href="{{ event_url($eventner, 'videotron') }}?mode={{ $vtMode }}" target="_blank"
                           class="d-block p-3 rounded-3 bg-body-tertiary border text-decoration-none h-100">
                            <span class="d-inline-flex align-items-center justify-content-center rounded-3 mb-2 {{ $badgeClass }}" style="width: 38px; height: 38px; font-size: 19px;">
                                <i class="ti {{ $icon }}"></i>
                            </span>
                            <h6 class="fw-semibold text-body mb-0 small">{{ $label }}</h6>
                        </a>
                    </div>
                @endforeach
            </div>

            @php $vtUrl = event_url($eventner, 'videotron'); @endphp
            <div class="d-flex align-items-center gap-2 flex-wrap">
                <code class="flex-fill p-3 rounded bg-body-tertiary border d-inline-block small" style="word-break: break-all; max-width: 700px;">
                    {{ $vtUrl }}?mode=loop
                </code>
                <button type="button" class="btn btn-outline-secondary btn-sm"
                        onclick="navigator.clipboard.writeText('{{ $vtUrl }}?mode=loop'); this.innerHTML='<i class=\'ti ti-check me-1\'></i> Tersalin!'">
                    <i class="ti ti-copy me-1"></i> Salin
                </button>
                <a href="{{ $vtUrl }}?mode=loop" target="_blank" class="btn btn-primary btn-sm">
                    <i class="ti ti-external-link me-1"></i> Buka
                </a>
            </div>
        </div>
    </div>

    {{-- URL PREVIEW + COPY --}}
    <div class="card w-100 mb-4">
        <div class="card-body p-4">
            <h5 class="card-title fw-semibold mb-1">URL Overlay</h5>
            <p class="text-muted small mb-4">Gunakan URL ini di OBS (Browser Source, 1920x1080).</p>

            @php
                $overlayUrl = event_url($eventner, 'overlay') . '?mode=custom';
            @endphp

            <div class="d-flex align-items-center gap-2 flex-wrap">
                <code class="flex-fill p-3 rounded bg-body-tertiary border d-inline-block small" style="word-break: break-all; max-width: 700px;">
                    {{ $overlayUrl }}
                </code>
                <button type="button" class="btn btn-outline-secondary btn-sm"
                        onclick="navigator.clipboard.writeText('{{ $overlayUrl }}'); this.innerHTML='<i class=\'ti ti-check me-1\'></i> Tersalin!'">
                    <i class="ti ti-copy me-1"></i> Salin URL
                </button>
                <a href="{{ $overlayUrl }}" target="_blank" class="btn btn-primary btn-sm">
                    <i class="ti ti-external-link me-1"></i> Buka
                </a>
            </div>

            {{-- Stats Preview --}}
            <div class="row g-3 mt-4">
                <div class="col-4">
                    <div class="card mb-0 bg-primary-subtle border-0">
                        <div class="card-body p-3 text-center">
                            <p class="text-muted small mb-1 fw-semibold">Total Vote</p>
                            <h3 class="fw-semibold text-primary mb-0">{{ number_format($totalVoteCount, 0, ',', '.') }}</h3>
                        </div>
                    </div>
                </div>
                <div class="col-4">
                    <div class="card mb-0 bg-success-subtle border-0">
                        <div class="card-body p-3 text-center">
                            <p class="text-muted small mb-1 fw-semibold">Peserta</p>
                            <h3 class="fw-semibold text-success mb-0">{{ number_format($totalParticipants) }}</h3>
                        </div>
                    </div>
                </div>
                <div class="col-4">
                    <div class="card mb-0 bg-warning-subtle border-0">
                        <div class="card-body p-3 text-center">
                            <p class="text-muted small mb-1 fw-semibold">Kategori</p>
                            <h3 class="fw-semibold text-warning mb-0">{{ count($categories) }}</h3>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
