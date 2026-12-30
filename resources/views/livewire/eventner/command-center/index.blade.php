<div class="ops-page" @if($autoRefresh) wire:poll.15s @endif>
    {{-- Header Operasional Hari-H --}}
    <div class="card border mb-4">
        <div class="card-body p-4">
            <div class="d-flex flex-column flex-lg-row align-items-lg-center justify-content-between gap-3">
                <div>
                    <nav aria-label="breadcrumb" class="mb-2">
                        <ol class="breadcrumb mb-0 small">
                            <li class="breadcrumb-item">
                                <a class="text-decoration-none text-muted" href="{{ route('eventner.dashboard') }}">Dashboard</a>
                            </li>
                            <li class="breadcrumb-item active" aria-current="page">Pusat Kendali Hari H</li>
                        </ol>
                    </nav>
                    <h1 class="h4 fw-semibold mb-1">Pusat Kendali Hari H</h1>
                    <p class="text-muted small mb-0">
                        {{ $eventner->nama_event }}
                        &middot; Diperbarui pukul {{ $snapshot['updated_at'] }}
                        &middot; {{ $autoRefresh ? 'Pembaruan otomatis aktif (15 detik)' : 'Pembaruan otomatis dijeda' }}
                    </p>
                </div>

                <div class="d-flex flex-wrap gap-2">
                    <button type="button"
                            wire:click="toggleAutoRefresh"
                            aria-pressed="{{ $autoRefresh ? 'true' : 'false' }}"
                            class="btn ops-touch-btn {{ $autoRefresh ? 'btn-outline-primary' : 'btn-outline-secondary' }}">
                        <i class="ti {{ $autoRefresh ? 'ti-player-pause' : 'ti-player-play' }} me-1" aria-hidden="true"></i>
                        {{ $autoRefresh ? 'Jeda Live' : 'Lanjutkan Live' }}
                    </button>
                    <button type="button" wire:click="$refresh" class="btn btn-outline-secondary ops-touch-btn">
                        <i class="ti ti-refresh me-1" aria-hidden="true"></i> Muat Ulang
                    </button>
                    <a href="{{ route('eventner.readiness.index') }}" class="btn btn-outline-secondary ops-touch-btn">
                        <i class="ti ti-list-check me-1" aria-hidden="true"></i> Cek Kesiapan
                    </a>
                </div>
            </div>

            {{-- Tautan Cepat Pos Lapangan --}}
            <div class="d-flex flex-wrap gap-2 pt-3 mt-3 border-top">
                <a href="{{ route('eventner.daftar-ulang.index') }}" class="btn btn-sm btn-outline-primary ops-touch-btn">
                    <i class="ti ti-clipboard-check me-1" aria-hidden="true"></i> Meja Daftar Ulang
                </a>
                <a href="{{ $scanUrl }}" target="_blank" rel="noopener" class="btn btn-sm btn-outline-secondary ops-touch-btn">
                    <i class="ti ti-qrcode me-1" aria-hidden="true"></i> Scan QR Daftar Ulang
                </a>
                <a href="{{ $dp1Url }}" target="_blank" rel="noopener" class="btn btn-sm btn-outline-secondary ops-touch-btn">
                    <i class="ti ti-flag me-1" aria-hidden="true"></i> {{ $snapshot['dp1_label'] }}
                </a>
                <a href="{{ $dp2Url }}" target="_blank" rel="noopener" class="btn btn-sm btn-outline-secondary ops-touch-btn">
                    <i class="ti ti-camera me-1" aria-hidden="true"></i> {{ $snapshot['dp2_label'] }}
                </a>
                <a href="{{ $mcUrl }}" target="_blank" rel="noopener" class="btn btn-sm btn-outline-secondary ops-touch-btn">
                    <i class="ti ti-microphone me-1" aria-hidden="true"></i> Layar MC
                </a>
                <a href="{{ route('eventner.scoring.index') }}" class="btn btn-sm btn-outline-secondary ops-touch-btn">
                    <i class="ti ti-pencil me-1" aria-hidden="true"></i> Input Nilai
                </a>
                <a href="{{ route('eventner.score-recap.index') }}" class="btn btn-sm btn-outline-secondary ops-touch-btn">
                    <i class="ti ti-chart-bar me-1" aria-hidden="true"></i> Rekap Nilai
                </a>
            </div>
        </div>
    </div>

    {{-- Prioritas 1: Peringatan Operasional Lapangan --}}
    <div class="card border mb-4">
        <div class="card-header bg-transparent border-bottom py-3 px-4 d-flex flex-wrap align-items-center justify-content-between gap-2">
            <div class="d-flex align-items-center gap-2">
                <i class="ti ti-bell-ringing text-primary fs-5" aria-hidden="true"></i>
                <div>
                    <h2 class="h6 fw-semibold mb-0">Peringatan Operasional</h2>
                    <small class="text-muted">Kendala lapangan yang membutuhkan tindak lanjut koordinator.</small>
                </div>
            </div>
            <span class="badge {{ count($snapshot['alerts']) > 0 ? 'bg-danger-subtle text-danger' : 'bg-success-subtle text-success' }}">
                {{ count($snapshot['alerts']) > 0 ? count($snapshot['alerts']) . ' perlu perhatian' : 'Terkendali' }}
            </span>
        </div>

        @if(count($snapshot['alerts']) > 0)
            <div class="list-group list-group-flush">
                @foreach($snapshot['alerts'] as $idx => $alert)
                    @php
                        $alertIcon = match ($alert['severity']) {
                            'danger' => 'ti-alert-octagon text-danger',
                            'warning' => 'ti-alert-triangle text-warning',
                            default => 'ti-info-circle text-primary',
                        };
                        $alertBadge = match ($alert['severity']) {
                            'danger' => 'bg-danger-subtle text-danger border border-danger-subtle',
                            'warning' => 'bg-warning-subtle text-warning-emphasis border border-warning-subtle',
                            default => 'bg-primary-subtle text-primary border border-primary-subtle',
                        };
                        $alertLabel = match ($alert['severity']) {
                            'danger' => 'Mendesak',
                            'warning' => 'Perhatian',
                            default => 'Info',
                        };
                        $btnClass = match ($alert['severity']) {
                            'danger' => 'btn-outline-danger',
                            'warning' => 'btn-outline-warning',
                            default => 'btn-outline-primary',
                        };
                    @endphp
                    <div class="list-group-item px-4 py-3 d-flex flex-column flex-md-row align-items-md-center justify-content-between gap-3"
                         wire:key="cc-alert-{{ $idx }}">
                        <div class="d-flex align-items-start gap-3 min-w-0">
                            <i class="ti {{ $alertIcon }} fs-5 mt-1 flex-shrink-0" aria-hidden="true"></i>
                            <div class="min-w-0">
                                <div class="d-flex flex-wrap align-items-center gap-2 mb-1">
                                    <span class="badge {{ $alertBadge }}">{{ $alertLabel }}</span>
                                    <span class="fw-semibold">{{ $alert['title'] }}</span>
                                </div>
                                <div class="small text-muted">{{ $alert['detail'] }}</div>
                            </div>
                        </div>
                        <a href="{{ $alert['route'] }}" class="btn {{ $btnClass }} ops-touch-btn text-nowrap flex-shrink-0">
                            {{ $alert['action'] }}
                        </a>
                    </div>
                @endforeach
            </div>
        @else
            <div class="card-body py-3 px-4 d-flex align-items-center gap-2 text-success">
                <i class="ti ti-circle-check fs-5" aria-hidden="true"></i>
                <span class="small">Tidak ada peringatan kritis terdeteksi pada filter kategori saat ini.</span>
            </div>
        @endif
    </div>

    {{-- Alur Operasional Pasukan (Bisa Diklik untuk Menyaring Tabel) --}}
    @php $pipe = $snapshot['pipeline']; @endphp
    <div class="row g-3 mb-4" role="group" aria-label="Ringkasan alur pasukan">
        <div class="col-6 col-md-4 col-xl-2">
            <button type="button" wire:click="setStageFilter('all')"
                    class="card border w-100 h-100 mb-0 text-start shadow-none ops-pipe-btn {{ $stageFilter === 'all' ? 'is-active border-primary bg-primary-subtle' : '' }}">
                <div class="card-body p-3">
                    <div class="d-flex align-items-center justify-content-between gap-1 mb-2">
                        <span class="small fw-semibold text-muted">Total Pasukan</span>
                        <i class="ti ti-users text-primary" aria-hidden="true"></i>
                    </div>
                    <div class="h3 fw-bold mb-1">{{ $pipe['total'] }}</div>
                    <div class="small text-muted">{{ $pipe['daftar_ulang'] }} daftar ulang</div>
                </div>
            </button>
        </div>

        <div class="col-6 col-md-4 col-xl-2">
            <button type="button" wire:click="setStageFilter('belum_hadir')"
                    class="card border w-100 h-100 mb-0 text-start shadow-none ops-pipe-btn {{ $stageFilter === 'belum_hadir' ? 'is-active border-danger bg-danger-subtle' : '' }}">
                <div class="card-body p-3">
                    <div class="d-flex align-items-center justify-content-between gap-1 mb-2">
                        <span class="small fw-semibold text-muted">Belum Hadir</span>
                        <i class="ti ti-user-exclamation text-danger" aria-hidden="true"></i>
                    </div>
                    <div class="h3 fw-bold mb-1 {{ $pipe['belum_hadir'] > 0 ? 'text-danger' : '' }}">{{ $pipe['belum_hadir'] }}</div>
                    <div class="small text-muted">Belum daftar ulang</div>
                </div>
            </button>
        </div>

        <div class="col-6 col-md-4 col-xl-2">
            <button type="button" wire:click="setStageFilter('dp1')"
                    class="card border w-100 h-100 mb-0 text-start shadow-none ops-pipe-btn {{ $stageFilter === 'dp1' ? 'is-active border-primary bg-primary-subtle' : '' }}">
                <div class="card-body p-3">
                    <div class="d-flex align-items-center justify-content-between gap-1 mb-2">
                        <span class="small fw-semibold text-muted">Di DP 1</span>
                        <i class="ti ti-flag text-primary" aria-hidden="true"></i>
                    </div>
                    <div class="h3 fw-bold mb-1 text-primary">{{ $pipe['dp1'] }}</div>
                    <div class="small text-muted">Antre ke DP 2</div>
                </div>
            </button>
        </div>

        <div class="col-6 col-md-4 col-xl-2">
            <button type="button" wire:click="setStageFilter('dp2')"
                    class="card border w-100 h-100 mb-0 text-start shadow-none ops-pipe-btn {{ $stageFilter === 'dp2' ? 'is-active border-info bg-info-subtle' : '' }}">
                <div class="card-body p-3">
                    <div class="d-flex align-items-center justify-content-between gap-1 mb-2">
                        <span class="small fw-semibold text-muted">Di DP 2 / Tampil</span>
                        <i class="ti ti-camera text-info" aria-hidden="true"></i>
                    </div>
                    <div class="h3 fw-bold mb-1 text-info">{{ $pipe['dp2'] }}</div>
                    <div class="small text-muted">Siap / tampil</div>
                </div>
            </button>
        </div>

        <div class="col-6 col-md-4 col-xl-2">
            <button type="button" wire:click="setStageFilter('nilai_belum_lengkap')"
                    class="card border w-100 h-100 mb-0 text-start shadow-none ops-pipe-btn {{ $stageFilter === 'nilai_belum_lengkap' ? 'is-active border-warning bg-warning-subtle' : '' }}">
                <div class="card-body p-3">
                    <div class="d-flex align-items-center justify-content-between gap-1 mb-2">
                        <span class="small fw-semibold text-muted">Nilai Parsial</span>
                        <i class="ti ti-clock-exclamation text-warning" aria-hidden="true"></i>
                    </div>
                    <div class="h3 fw-bold mb-1 {{ $pipe['scoring_partial'] > 0 ? 'text-warning-emphasis' : '' }}">{{ $pipe['scoring_partial'] }}</div>
                    <div class="small text-muted">Menunggu juri</div>
                </div>
            </button>
        </div>

        <div class="col-6 col-md-4 col-xl-2">
            <button type="button" wire:click="setStageFilter('selesai')"
                    class="card border w-100 h-100 mb-0 text-start shadow-none ops-pipe-btn {{ $stageFilter === 'selesai' ? 'is-active border-success bg-success-subtle' : '' }}">
                <div class="card-body p-3">
                    <div class="d-flex align-items-center justify-content-between gap-1 mb-2">
                        <span class="small fw-semibold text-muted">Selesai Dinilai</span>
                        <i class="ti ti-circle-check text-success" aria-hidden="true"></i>
                    </div>
                    <div class="h3 fw-bold mb-1 text-success">{{ $pipe['selesai'] }}</div>
                    <div class="small text-muted">Nilai terkunci</div>
                </div>
            </button>
        </div>
    </div>

    {{-- Workspace Utama: Tabel Kontrol Pasukan (8 col) + Juri & Rundown (4 col) --}}
    <div class="row g-4">
        <div class="col-xl-8">
            <div class="card border mb-0">
                <div class="card-header bg-transparent border-bottom p-3 p-md-4">
                    <div class="row g-2 align-items-end">
                        <div class="col-md-5">
                            <label for="cc-search" class="form-label small fw-semibold mb-1">Cari Pasukan atau Nomor Tampil</label>
                            <input id="cc-search" type="text" class="form-control"
                                   wire:model.live.debounce.250ms="search"
                                   placeholder="Nama sekolah, barak, atau nomor tampil">
                        </div>
                        <div class="col-md-4">
                            <label for="cc-category" class="form-label small fw-semibold mb-1">Tingkat Lomba</label>
                            <select id="cc-category" class="form-select" wire:model.live="categoryId">
                                <option value="">Semua Tingkat Lomba</option>
                                @foreach($snapshot['categories'] as $cat)
                                    <option value="{{ $cat->id }}" wire:key="cat-opt-{{ $cat->id }}">{{ $cat->full_name }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-3 d-grid">
                            @if($categoryId !== '' || $stageFilter !== 'all' || trim($search) !== '')
                                <button type="button" wire:click="resetFilters" class="btn btn-outline-secondary ops-touch-btn">
                                    Reset Filter
                                </button>
                            @else
                                <span class="small text-muted text-md-end py-2">
                                    Menampilkan {{ $snapshot['rows']->count() }} pasukan
                                </span>
                            @endif
                        </div>
                    </div>
                </div>

                <div wire:loading.flex class="align-items-center gap-2 px-4 py-2 bg-body-tertiary border-bottom small text-muted" role="status" aria-live="polite">
                    <span class="spinner-border spinner-border-sm" aria-hidden="true"></span>
                    <span>Menyinkronkan data operasional lapangan...</span>
                </div>

                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0">
                        <thead class="table-light">
                            <tr>
                                <th class="ps-4">No.</th>
                                <th>Pasukan</th>
                                <th>Tahap</th>
                                <th>Pos Lapangan</th>
                                <th>Penilaian</th>
                                <th class="text-end pe-4">Aksi Cepat</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($snapshot['rows'] as $row)
                                @php
                                    $stageBadge = match ($row['stage']) {
                                        'selesai' => 'bg-success-subtle text-success',
                                        'scoring_partial' => 'bg-warning-subtle text-warning-emphasis',
                                        'dp2' => 'bg-info-subtle text-info-emphasis',
                                        'dp1' => 'bg-primary-subtle text-primary',
                                        'daftar_ulang' => 'bg-secondary-subtle text-secondary',
                                        default => 'bg-danger-subtle text-danger',
                                    };
                                @endphp
                                <tr wire:key="cc-row-{{ $row['id'] }}">
                                    <td class="ps-4 fw-semibold text-nowrap">
                                        {{ $row['urutan_tampil'] ? '#' . str_pad((string) $row['urutan_tampil'], 3, '0', STR_PAD_LEFT) : 'Belum' }}
                                    </td>
                                    <td>
                                        <div class="fw-semibold">{{ $row['display_name'] }}</div>
                                        <div class="small text-muted">
                                            {{ $row['category_name'] }}
                                            @if($row['group_name'])
                                                &middot; {{ $row['group_name'] }}
                                            @endif
                                            @if($row['barrack_name'])
                                                &middot; Barak {{ $row['barrack_name'] }}
                                            @endif
                                        </div>
                                    </td>
                                    <td>
                                        <span class="badge {{ $stageBadge }}">{{ $row['stage_label'] }}</span>
                                    </td>
                                    <td class="small text-nowrap">
                                        <div>
                                            <span class="{{ $row['daftar_ulang_at'] ? 'text-success fw-semibold' : 'text-muted' }}">
                                                DU: {{ $row['daftar_ulang_at'] ? $row['daftar_ulang_at']->format('H:i') : '-' }}
                                            </span>
                                        </div>
                                        <div class="text-muted">
                                            DP1: {{ $row['dp1_at'] ? $row['dp1_at']->format('H:i') : '-' }}
                                            &middot;
                                            DP2: {{ $row['dp2_at'] ? $row['dp2_at']->format('H:i') : '-' }}
                                        </div>
                                    </td>
                                    <td class="small text-nowrap">
                                        @if($row['expected_judges'] > 0)
                                            <span class="fw-semibold {{ $row['scoring_complete'] ? 'text-success' : ($row['scoring_partial'] ? 'text-warning-emphasis' : 'text-muted') }}">
                                                {{ $row['finalized_judges'] }}/{{ $row['expected_judges'] }} final
                                            </span>
                                            @if($row['scored_judges'] > $row['finalized_judges'])
                                                <div class="text-muted">{{ $row['scored_judges'] }} juri sudah input</div>
                                            @endif
                                        @else
                                            <span class="text-muted">Juri belum diatur</span>
                                        @endif
                                    </td>
                                    <td class="text-end pe-4 text-nowrap">
                                        <div class="d-inline-flex gap-1">
                                            <button type="button"
                                                    wire:click="toggleDaftarUlang({{ $row['id'] }})"
                                                    wire:loading.attr="disabled"
                                                    class="btn btn-sm ops-touch-btn {{ $row['daftar_ulang_at'] ? 'btn-outline-secondary' : 'btn-outline-success' }}">
                                                {{ $row['daftar_ulang_at'] ? 'Batal Hadir' : 'Tandai Hadir' }}
                                            </button>
                                            <a href="{{ route('eventner.scoring.index') }}"
                                               class="btn btn-sm btn-outline-primary ops-touch-btn">
                                                Nilai
                                            </a>
                                        </div>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="6" class="text-center py-5 px-4">
                                        <i class="ti ti-users-minus fs-1 text-muted d-block mb-2" aria-hidden="true"></i>
                                        @if($snapshot['total_rows_unfiltered'] === 0)
                                            <div class="fw-semibold mb-1">Belum ada peserta aktif pada event ini</div>
                                            <p class="small text-muted mb-3">Tambahkan atau verifikasi peserta terlebih dahulu agar status operasionalnya muncul di Pusat Kendali Hari H.</p>
                                            <a href="{{ route('eventner.participants.index') }}" class="btn btn-primary ops-touch-btn">
                                                Kelola Daftar Peserta
                                            </a>
                                        @else
                                            <div class="fw-semibold mb-1">Tidak ada pasukan yang cocok dengan filter</div>
                                            <p class="small text-muted mb-3">Ubah kata kunci pencarian atau pilih tahap operasional lain.</p>
                                            <button type="button" wire:click="resetFilters" class="btn btn-outline-primary ops-touch-btn">
                                                Reset Filter
                                            </button>
                                        @endif
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        {{-- Kolom Kanan: Pantauan Juri, Rundown, dan Tiket --}}
        <div class="col-xl-4">
            {{-- Pantauan Juri --}}
            <div class="card border mb-4">
                <div class="card-header bg-transparent border-bottom py-3 px-4 d-flex align-items-center justify-content-between gap-2">
                    <div>
                        <h2 class="h6 fw-semibold mb-0">Progres Juri</h2>
                        <small class="text-muted">Status input dan finalisasi per juri.</small>
                    </div>
                    <a href="{{ route('eventner.judges.index') }}" class="btn btn-sm btn-outline-secondary">Daftar Juri</a>
                </div>
                <div class="list-group list-group-flush">
                    @forelse($snapshot['judges'] as $judge)
                        <div class="list-group-item px-4 py-3" wire:key="cc-judge-{{ $judge['id'] }}">
                            <div class="d-flex justify-content-between align-items-start gap-2 mb-1">
                                <span class="fw-semibold">{{ $judge['name'] }}</span>
                                <span class="small fw-semibold {{ $judge['pending_finalization'] > 0 ? 'text-warning-emphasis' : 'text-success' }}">
                                    {{ $judge['finalized_teams'] }}/{{ $judge['target_teams'] }} final
                                </span>
                            </div>
                            <div class="d-flex justify-content-between align-items-center small text-muted">
                                <span>
                                    @if($judge['pending_finalization'] > 0)
                                        {{ $judge['pending_finalization'] }} tim belum dikunci
                                    @else
                                        {{ $judge['scored_teams'] }} tim dinilai
                                    @endif
                                </span>
                                <span>{{ $judge['last_activity'] }}</span>
                            </div>
                        </div>
                    @empty
                        <div class="p-4 text-center">
                            <p class="small text-muted mb-2">Belum ada juri yang terdaftar pada event ini.</p>
                            <a href="{{ route('eventner.judges.index') }}" class="btn btn-sm btn-outline-primary ops-touch-btn">
                                Tambah Juri
                            </a>
                        </div>
                    @endforelse
                </div>
            </div>

            {{-- Pantauan Rundown --}}
            <div class="card border mb-4">
                <div class="card-header bg-transparent border-bottom py-3 px-4 d-flex align-items-center justify-content-between gap-2">
                    <div>
                        <h2 class="h6 fw-semibold mb-0">Pantauan Rundown</h2>
                        <small class="text-muted">Perbandingan jadwal acara dengan posisi aktual.</small>
                    </div>
                    <a href="{{ route('eventner.rundown.index') }}" class="btn btn-sm btn-outline-secondary">Rundown</a>
                </div>
                <div class="card-body p-4">
                    @php $rd = $snapshot['rundown']; @endphp
                    @if(! $rd['has_rundown'])
                        <p class="small text-muted mb-3">Rundown acara belum dibuat. Susun rundown agar estimasi keterlambatan dan agenda berjalan tampil di sini.</p>
                        <a href="{{ route('eventner.rundown.index') }}" class="btn btn-sm btn-outline-primary ops-touch-btn">
                            Buat Rundown Acara
                        </a>
                    @else
                        <div class="d-flex flex-column gap-2 mb-3">
                            <div class="p-2 rounded border bg-body-tertiary">
                                <span class="small text-muted d-block">Agenda Saat Ini</span>
                                @if($rd['current_item'])
                                    <div class="fw-semibold small">{{ $rd['current_item']['title'] }}</div>
                                    <div class="small text-muted">{{ $rd['current_item']['time'] }}{{ $rd['current_item']['location'] ? ' · ' . $rd['current_item']['location'] : '' }}</div>
                                @else
                                    <div class="small text-muted">Tidak ada item rundown yang bertepatan dengan jam sekarang.</div>
                                @endif
                            </div>

                            @if($rd['next_item'])
                                <div class="p-2 rounded border">
                                    <span class="small text-muted d-block">Agenda Berikutnya</span>
                                    <div class="fw-semibold small">{{ $rd['next_item']['title'] }}</div>
                                    <div class="small text-muted">{{ $rd['next_item']['time'] }}{{ $rd['next_item']['location'] ? ' · ' . $rd['next_item']['location'] : '' }}</div>
                                </div>
                            @endif

                            @if($rd['delay_minutes'] !== null)
                                <div class="p-2 rounded border {{ $rd['delay_minutes'] >= 10 ? 'border-warning bg-warning-subtle' : 'border-success bg-success-subtle' }}">
                                    <div class="small fw-semibold">
                                        @if($rd['delay_minutes'] > 0)
                                            Deviasi jadwal: terlambat {{ $rd['delay_minutes'] }} menit
                                        @elseif($rd['delay_minutes'] < 0)
                                            Deviasi jadwal: lebih cepat {{ abs($rd['delay_minutes']) }} menit
                                        @else
                                            Pelaksanaan tepat waktu sesuai rundown
                                        @endif
                                    </div>
                                    @if($rd['estimated_finish'])
                                        <div class="small text-muted">Estimasi selesai: pukul {{ $rd['estimated_finish'] }} (jadwal awal {{ $rd['last_end_time'] }})</div>
                                    @endif
                                </div>
                            @elseif($rd['last_end_time'])
                                <div class="small text-muted">
                                    Total {{ $rd['total_items'] }} agenda &middot; Target selesai pukul {{ $rd['last_end_time'] }}.
                                </div>
                            @endif
                        </div>
                    @endif
                </div>
            </div>

            {{-- Ringkasan Tiket Penonton (hanya jika aktif) --}}
            @if($snapshot['tickets'] !== null)
                <div class="card border mb-0">
                    <div class="card-header bg-transparent border-bottom py-3 px-4 d-flex align-items-center justify-content-between gap-2">
                        <h2 class="h6 fw-semibold mb-0">Check-in Tiket Penonton</h2>
                        <a href="{{ route('eventner.tickets.index') }}" class="btn btn-sm btn-outline-secondary">Tiket</a>
                    </div>
                    <div class="card-body p-4">
                        <div class="row g-3 text-center">
                            <div class="col-4">
                                <div class="h5 fw-bold mb-0">{{ $snapshot['tickets']['sold'] }}</div>
                                <div class="small text-muted">Terjual</div>
                            </div>
                            <div class="col-4">
                                <div class="h5 fw-bold mb-0 text-success">{{ $snapshot['tickets']['checked_in'] }}</div>
                                <div class="small text-muted">Check-in</div>
                            </div>
                            <div class="col-4">
                                <div class="h5 fw-bold mb-0 text-primary">{{ $snapshot['tickets']['checked_in_today'] }}</div>
                                <div class="small text-muted">Hari Ini</div>
                            </div>
                        </div>
                    </div>
                </div>
            @endif
        </div>
    </div>
</div>
