<div class="ops-page">
    {{-- Header dan Ringkasan Skor Kesiapan --}}
    <div class="card border mb-4">
        <div class="card-body p-4">
            <div class="row g-4 align-items-center">
                <div class="col-lg-8">
                    <nav aria-label="breadcrumb" class="mb-2">
                        <ol class="breadcrumb mb-0 small">
                            <li class="breadcrumb-item">
                                <a class="text-decoration-none text-muted" href="{{ route('eventner.dashboard') }}">Dashboard</a>
                            </li>
                            <li class="breadcrumb-item active" aria-current="page">Kesiapan Event</li>
                        </ol>
                    </nav>
                    <h1 class="h4 fw-semibold mb-1">Pemeriksaan Kesiapan Event</h1>
                    <p class="text-muted mb-3">
                        {{ $eventner->nama_event }}
                        @if($eventner->tanggal)
                            &middot; Pelaksanaan {{ \Carbon\Carbon::parse($eventner->tanggal)->translatedFormat('d M Y') }}
                        @endif
                        @if($report['days_until_event'] !== null)
                            @if($report['days_until_event'] > 0)
                                ({{ $report['days_until_event'] }} hari lagi)
                            @elseif($report['days_until_event'] === 0)
                                (Hari ini)
                            @else
                                (Sudah berlangsung)
                            @endif
                        @endif
                    </p>

                    <div class="d-flex flex-wrap gap-2">
                        <a href="{{ route('eventner.command-center.index') }}" class="btn btn-primary ops-touch-btn">
                            <i class="ti ti-radar-2 me-1" aria-hidden="true"></i> Buka Pusat Kendali Hari H
                        </a>
                        <a href="{{ route('eventner.dashboard') }}" class="btn btn-outline-secondary ops-touch-btn">
                            <i class="ti ti-arrow-left me-1" aria-hidden="true"></i> Kembali ke Dashboard
                        </a>
                    </div>
                </div>

                <div class="col-lg-4">
                    @php
                        $statusBadgeClass = match ($report['status']) {
                            'siap' => 'bg-success-subtle text-success border border-success-subtle',
                            'perhatian' => 'bg-warning-subtle text-warning-emphasis border border-warning-subtle',
                            default => 'bg-danger-subtle text-danger border border-danger-subtle',
                        };
                        $barClass = match ($report['status']) {
                            'siap' => 'bg-success',
                            'perhatian' => 'bg-warning',
                            default => 'bg-danger',
                        };
                    @endphp
                    <div class="ops-score-box p-3 rounded-3 border">
                        <div class="d-flex align-items-baseline justify-content-between gap-2 mb-2">
                            <span class="small fw-semibold text-muted">Skor Kesiapan</span>
                            <span class="badge {{ $statusBadgeClass }}">{{ $report['status_label'] }}</span>
                        </div>
                        <div class="d-flex align-items-baseline gap-2 mb-2">
                            <span class="display-6 fw-bold mb-0">{{ $report['score'] }}%</span>
                            <span class="small text-muted">{{ $report['done_count'] }}/{{ $report['total_count'] }} item selesai</span>
                        </div>
                        <div class="progress ops-progress" role="progressbar" aria-label="Skor kesiapan event"
                             aria-valuenow="{{ $report['score'] }}" aria-valuemin="0" aria-valuemax="100">
                            <div class="progress-bar {{ $barClass }}" style="width: {{ $report['score'] }}%"></div>
                        </div>
                        <div class="d-flex justify-content-between small text-muted mt-2">
                            <span>{{ count($report['blockers']) }} item kritis belum selesai</span>
                            <span>{{ count($report['recommended']) }} saran lanjutan</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- Prioritas Utama: Item Kritis yang Memblokir Pelaksanaan --}}
    @if(count($report['blockers']) > 0)
        <div class="card border-danger-subtle mb-4">
            <div class="card-header bg-danger-subtle border-bottom border-danger-subtle py-3 px-4 d-flex flex-wrap align-items-center justify-content-between gap-2">
                <div class="d-flex align-items-center gap-2">
                    <i class="ti ti-alert-octagon text-danger fs-5" aria-hidden="true"></i>
                    <div>
                        <h2 class="h6 fw-semibold text-danger mb-0">Perlu Diselesaikan Sebelum Hari Pelaksanaan</h2>
                        <small class="text-danger-emphasis">{{ count($report['blockers']) }} item kritis masih kosong atau belum lengkap.</small>
                    </div>
                </div>
            </div>
            <div class="list-group list-group-flush">
                @foreach($report['blockers'] as $blocker)
                    <div class="list-group-item px-4 py-3 d-flex flex-column flex-md-row align-items-md-center justify-content-between gap-3"
                         wire:key="blocker-{{ $blocker['key'] }}">
                        <div class="min-w-0">
                            <div class="d-flex flex-wrap align-items-center gap-2 mb-1">
                                <span class="badge bg-danger-subtle text-danger border border-danger-subtle">Kritis</span>
                                <span class="small text-muted">{{ $blocker['stage_title'] }}</span>
                            </div>
                            <div class="fw-semibold">{{ $blocker['label'] }}</div>
                            <div class="small text-muted">{{ $blocker['detail'] }}</div>
                        </div>
                        <a href="{{ $blocker['route'] }}" class="btn btn-outline-danger ops-touch-btn text-nowrap flex-shrink-0">
                            {{ $blocker['action'] }}
                        </a>
                    </div>
                @endforeach
            </div>
        </div>
    @else
        <div class="alert alert-success border d-flex align-items-center gap-3 mb-4" role="status">
            <i class="ti ti-circle-check fs-4 flex-shrink-0" aria-hidden="true"></i>
            <div>
                <strong>Semua persyaratan kritis sudah terpenuhi.</strong>
                <div class="small">Periksa item rekomendasi di bawah bila masih ada kelengkapan tambahan yang ingin disiapkan.</div>
            </div>
        </div>
    @endif

    {{-- Filter Tahap Kesiapan --}}
    <div class="card border mb-4">
        <div class="card-body py-2 px-3">
            <div class="ops-filter-tabs d-flex gap-2 overflow-auto" role="tablist" aria-label="Filter tahap kesiapan">
                @php
                    $tabs = [
                        'all' => 'Semua Tahap',
                        'incomplete' => 'Belum Selesai (' . (count($report['blockers']) + count($report['recommended'])) . ')',
                        'critical' => 'Kritis Saja',
                    ];
                    foreach ($report['stages'] as $st) {
                        $tabs[$st['key']] = $st['title'] . ' (' . $st['score'] . '%)';
                    }
                @endphp
                @foreach($tabs as $key => $label)
                    <button type="button"
                            wire:key="tab-{{ $key }}"
                            wire:click="setFilter('{{ $key }}')"
                            role="tab"
                            aria-selected="{{ $activeFilter === $key ? 'true' : 'false' }}"
                            class="btn ops-touch-btn text-nowrap {{ $activeFilter === $key ? 'btn-primary' : 'btn-outline-secondary' }}">
                        {{ $label }}
                    </button>
                @endforeach
            </div>
        </div>
    </div>

    {{-- Loading State --}}
    <div wire:loading.flex class="align-items-center gap-2 text-muted small mb-3" role="status" aria-live="polite">
        <span class="spinner-border spinner-border-sm" aria-hidden="true"></span>
        <span>Memperbarui daftar kesiapan event...</span>
    </div>

    {{-- Daftar Pemeriksaan per Tahap --}}
    @forelse($filteredStages as $stage)
        <div class="card border mb-4" wire:key="stage-{{ $stage['key'] }}">
            <div class="card-header bg-transparent border-bottom py-3 px-4 d-flex flex-wrap align-items-center justify-content-between gap-2">
                <div>
                    <h2 class="h6 fw-semibold mb-0">{{ $stage['title'] }}</h2>
                    <small class="text-muted">{{ $stage['subtitle'] }}</small>
                </div>
                <div class="d-flex align-items-center gap-2">
                    <span class="small text-muted">{{ $stage['done_count'] }}/{{ $stage['total_count'] }} selesai</span>
                    <span class="badge {{ $stage['score'] >= 85 ? 'bg-success-subtle text-success' : ($stage['score'] >= 50 ? 'bg-warning-subtle text-warning-emphasis' : 'bg-danger-subtle text-danger') }}">
                        {{ $stage['score'] }}%
                    </span>
                </div>
            </div>
            <div class="list-group list-group-flush">
                @foreach($stage['filtered_items'] as $item)
                    @php
                        $icon = match ($item['status']) {
                            'done' => 'ti-circle-check text-success',
                            'partial' => 'ti-clock-exclamation text-warning',
                            'na' => 'ti-minus text-secondary',
                            default => 'ti-circle-x text-danger',
                        };
                        $statusText = match ($item['status']) {
                            'done' => 'Lengkap',
                            'partial' => 'Sebagian',
                            'na' => 'Tidak Berlaku',
                            default => 'Belum Diisi',
                        };
                        $badgeStyle = match ($item['status']) {
                            'done' => 'bg-success-subtle text-success',
                            'partial' => 'bg-warning-subtle text-warning-emphasis',
                            'na' => 'bg-secondary-subtle text-secondary',
                            default => 'bg-danger-subtle text-danger',
                        };
                    @endphp
                    <div class="list-group-item px-4 py-3 d-flex flex-column flex-md-row align-items-md-center justify-content-between gap-3"
                         wire:key="item-{{ $item['key'] }}">
                        <div class="d-flex align-items-start gap-3 min-w-0">
                            <i class="ti {{ $icon }} fs-5 mt-1 flex-shrink-0" aria-hidden="true"></i>
                            <div class="min-w-0">
                                <div class="d-flex flex-wrap align-items-center gap-2 mb-1">
                                    <span class="fw-semibold">{{ $item['label'] }}</span>
                                    <span class="badge {{ $badgeStyle }}">{{ $statusText }}</span>
                                    @if($item['severity'] === 'critical' && $item['status'] !== 'na')
                                        <span class="badge bg-body-secondary text-body border">Wajib</span>
                                    @endif
                                    @if($item['locked'])
                                        <span class="badge bg-secondary-subtle text-secondary">
                                            <i class="ti ti-lock me-1" aria-hidden="true"></i>Terkunci di paket ini
                                        </span>
                                    @endif
                                </div>
                                <div class="small text-muted">{{ $item['detail'] }}</div>
                            </div>
                        </div>
                        <div class="flex-shrink-0">
                            <a href="{{ $item['route'] }}"
                               class="btn ops-touch-btn text-nowrap {{ $item['status'] === 'done' || $item['status'] === 'na' ? 'btn-outline-secondary' : 'btn-outline-primary' }}">
                                {{ $item['action'] }}
                            </a>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    @empty
        <div class="card border">
            <div class="card-body text-center py-5">
                <i class="ti ti-circle-check text-success fs-1 d-block mb-2" aria-hidden="true"></i>
                <h2 class="h6 fw-semibold mb-1">Tidak ada item tersisa pada filter ini</h2>
                <p class="text-muted small mb-3">Seluruh pemeriksaan pada filter yang dipilih sudah selesai atau tidak berlaku untuk konfigurasi event Anda.</p>
                <button type="button" wire:click="setFilter('all')" class="btn btn-outline-primary ops-touch-btn">
                    Tampilkan Semua Tahap
                </button>
            </div>
        </div>
    @endforelse
</div>
