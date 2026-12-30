<div class="ops-page" @keydown.escape.window="$wire.closeDetail()">
    {{-- Header Radar Kesehatan Event --}}
    <div class="card border mb-4">
        <div class="card-body p-4">
            <div class="d-flex flex-column flex-lg-row align-items-lg-center justify-content-between gap-3">
                <div>
                    <nav aria-label="breadcrumb" class="mb-2">
                        <ol class="breadcrumb mb-0 small">
                            <li class="breadcrumb-item">
                                <a class="text-decoration-none text-muted" href="{{ route('admin.dashboard') }}">Dashboard Admin</a>
                            </li>
                            <li class="breadcrumb-item active" aria-current="page">Radar Kesehatan Event</li>
                        </ol>
                    </nav>
                    <h1 class="h4 fw-semibold mb-1">Radar Kesehatan Event</h1>
                    <p class="text-muted small mb-0">
                        Prioritaskan pendampingan berdasarkan skor kesiapan, jadwal pelaksanaan, dan risiko operasional tiap Eventner.
                    </p>
                </div>

                <div class="d-flex flex-wrap gap-2">
                    <button type="button" wire:click="$refresh" class="btn btn-outline-secondary ops-touch-btn">
                        <i class="ti ti-refresh me-1" aria-hidden="true"></i> Muat Ulang
                    </button>
                    <a href="{{ route('admin.eventner.index') }}" class="btn btn-outline-primary ops-touch-btn">
                        <i class="ti ti-building me-1" aria-hidden="true"></i> Daftar Eventner
                    </a>
                </div>
            </div>
        </div>
    </div>

    {{-- Strip Prioritas Kondisi (Klik untuk Menyaring) --}}
    <div class="row g-3 mb-4" role="group" aria-label="Ringkasan kondisi kesehatan event">
        <div class="col-12 col-sm-6 col-lg-3">
            <button type="button" wire:click="setHealthFilter('all')"
                    class="card border w-100 h-100 mb-0 text-start shadow-none ops-pipe-btn {{ $healthFilter === 'all' ? 'is-active border-primary bg-primary-subtle' : '' }}">
                <div class="card-body p-3">
                    <div class="d-flex align-items-center justify-content-between gap-2 mb-2">
                        <span class="small fw-semibold text-muted">Event Dipantau</span>
                        <span class="badge bg-primary-subtle text-primary rounded-2 p-2">
                            <i class="ti ti-activity-heartbeat fs-5" aria-hidden="true"></i>
                        </span>
                    </div>
                    <div class="h3 fw-bold mb-1">{{ $summary['total'] }}</div>
                    <div class="small text-muted">{{ $summary['urgent_window'] }} berlangsung atau &le; 7 hari</div>
                </div>
            </button>
        </div>

        <div class="col-12 col-sm-6 col-lg-3">
            <button type="button" wire:click="setHealthFilter('kritis')"
                    class="card border w-100 h-100 mb-0 text-start shadow-none ops-pipe-btn {{ $healthFilter === 'kritis' ? 'is-active border-danger bg-danger-subtle' : '' }}">
                <div class="card-body p-3">
                    <div class="d-flex align-items-center justify-content-between gap-2 mb-2">
                        <span class="small fw-semibold text-muted">Kondisi Kritis</span>
                        <span class="badge bg-danger-subtle text-danger rounded-2 p-2">
                            <i class="ti ti-alert-octagon fs-5" aria-hidden="true"></i>
                        </span>
                    </div>
                    <div class="h3 fw-bold mb-1 {{ $summary['kritis'] > 0 ? 'text-danger' : '' }}">{{ $summary['kritis'] }}</div>
                    <div class="small text-muted">Butuh pendampingan segera</div>
                </div>
            </button>
        </div>

        <div class="col-12 col-sm-6 col-lg-3">
            <button type="button" wire:click="setHealthFilter('perhatian')"
                    class="card border w-100 h-100 mb-0 text-start shadow-none ops-pipe-btn {{ $healthFilter === 'perhatian' ? 'is-active border-warning bg-warning-subtle' : '' }}">
                <div class="card-body p-3">
                    <div class="d-flex align-items-center justify-content-between gap-2 mb-2">
                        <span class="small fw-semibold text-muted">Perlu Perhatian</span>
                        <span class="badge bg-warning-subtle text-warning-emphasis rounded-2 p-2">
                            <i class="ti ti-alert-triangle fs-5" aria-hidden="true"></i>
                        </span>
                    </div>
                    <div class="h3 fw-bold mb-1 {{ $summary['perhatian'] > 0 ? 'text-warning-emphasis' : '' }}">{{ $summary['perhatian'] }}</div>
                    <div class="small text-muted">Ada kelengkapan atau risiko</div>
                </div>
            </button>
        </div>

        <div class="col-12 col-sm-6 col-lg-3">
            <button type="button" wire:click="setHealthFilter('siap')"
                    class="card border w-100 h-100 mb-0 text-start shadow-none ops-pipe-btn {{ $healthFilter === 'siap' ? 'is-active border-success bg-success-subtle' : '' }}">
                <div class="card-body p-3">
                    <div class="d-flex align-items-center justify-content-between gap-2 mb-2">
                        <span class="small fw-semibold text-muted">Siap Dilaksanakan</span>
                        <span class="badge bg-success-subtle text-success rounded-2 p-2">
                            <i class="ti ti-circle-check fs-5" aria-hidden="true"></i>
                        </span>
                    </div>
                    <div class="h3 fw-bold mb-1 text-success">{{ $summary['siap'] }}</div>
                    <div class="small text-muted">Skor tinggi tanpa blocker kritis</div>
                </div>
            </button>
        </div>
    </div>

    {{-- Kontrol Filter dan Tabel Prioritas Pendampingan --}}
    <div class="card border mb-0">
        <div class="card-header bg-transparent border-bottom p-3 p-md-4">
            <div class="row g-2 align-items-end">
                <div class="col-md-5">
                    <label for="hm-search" class="form-label small fw-semibold mb-1">Cari Event, Penyelenggara, atau Lokasi</label>
                    <input id="hm-search" type="text" class="form-control"
                           wire:model.live.debounce.250ms="search"
                           placeholder="Nama event, nama akun, atau kota">
                </div>
                <div class="col-md-4">
                    <label for="hm-window" class="form-label small fw-semibold mb-1">Rentang Pelaksanaan</label>
                    <select id="hm-window" class="form-select" wire:model.live="window">
                        <option value="today">Berlangsung Hari Ini</option>
                        <option value="urgent_7">Hari Ini s/d 7 Hari Ke Depan</option>
                        <option value="upcoming_30">Hari Ini s/d 30 Hari Ke Depan</option>
                        <option value="all_active">Semua Event Mendatang &amp; Aktif</option>
                        <option value="all">Semua Event Disetujui</option>
                    </select>
                </div>
                <div class="col-md-3 d-grid">
                    @if($healthFilter !== 'all' || trim($search) !== '' || $window !== 'upcoming_30')
                        <button type="button" wire:click="resetFilters" class="btn btn-outline-secondary ops-touch-btn">
                            Tampilkan Semua
                        </button>
                    @else
                        <span class="small text-muted text-md-end py-2">
                            Menampilkan {{ $rows->count() }} event
                        </span>
                    @endif
                </div>
            </div>
        </div>

        <div wire:loading.flex class="align-items-center gap-2 px-4 py-2 bg-body-tertiary border-bottom small text-muted" role="status" aria-live="polite">
            <span class="spinner-border spinner-border-sm" aria-hidden="true"></span>
            <span>Menghitung kesiapan dan risiko seluruh event...</span>
        </div>

        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead class="table-light">
                    <tr>
                        <th class="ps-4">Event &amp; Jadwal</th>
                        <th>Kesiapan</th>
                        <th>Temuan Utama</th>
                        <th>Data Teknis</th>
                        <th class="text-end pe-4">Tindakan</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($rows as $item)
                        @php
                            $ev = $item['eventner'];
                            $rep = $item['report'];
                            $c = $rep['counts'];
                            $statusBadge = match ($rep['status']) {
                                'siap' => 'bg-success-subtle text-success border border-success-subtle',
                                'perhatian' => 'bg-warning-subtle text-warning-emphasis border border-warning-subtle',
                                default => 'bg-danger-subtle text-danger border border-danger-subtle',
                            };
                            $barColor = match ($rep['status']) {
                                'siap' => 'bg-success',
                                'perhatian' => 'bg-warning',
                                default => 'bg-danger',
                            };
                            $days = $rep['days_until_event'];
                        @endphp
                        <tr wire:key="hm-row-{{ $ev->id }}">
                            <td class="ps-4">
                                <a href="{{ route('admin.eventner.show', $ev->id) }}" class="fw-semibold text-decoration-none d-block">
                                    {{ $ev->nama_event }}
                                </a>
                                <div class="small text-muted">
                                    {{ $ev->diselenggarakan_oleh ?: ($ev->user?->name ?? '-') }}
                                    @if($ev->lokasi)
                                        &middot; {{ $ev->lokasi }}
                                    @endif
                                </div>
                                <div class="d-flex flex-wrap align-items-center gap-1 mt-1">
                                    <span class="small text-muted">{{ $item['date_label'] }}</span>
                                    @if($rep['event_phase'] === 'berlangsung')
                                        <span class="badge bg-primary-subtle text-primary">Berlangsung</span>
                                    @elseif($days !== null && $days > 0 && $days <= 7)
                                        <span class="badge bg-danger-subtle text-danger">H-{{ $days }}</span>
                                    @elseif($days !== null && $days > 7)
                                        <span class="badge bg-secondary-subtle text-secondary">H-{{ $days }}</span>
                                    @elseif($rep['event_phase'] === 'selesai')
                                        <span class="badge bg-secondary-subtle text-secondary">Selesai</span>
                                    @endif
                                </div>
                            </td>

                            <td style="min-width: 150px;">
                                <div class="d-flex align-items-center justify-content-between gap-2 mb-1">
                                    <span class="fw-bold">{{ $rep['score'] }}%</span>
                                    <span class="badge {{ $statusBadge }}">{{ $rep['status_label'] }}</span>
                                </div>
                                <div class="progress ops-progress-sm" role="progressbar" aria-label="Skor kesiapan {{ $ev->nama_event }}"
                                     aria-valuenow="{{ $rep['score'] }}" aria-valuemin="0" aria-valuemax="100">
                                    <div class="progress-bar {{ $barColor }}" style="width: {{ $rep['score'] }}%"></div>
                                </div>
                                <div class="small text-muted mt-1">{{ $rep['done_count'] }}/{{ $rep['total_count'] }} selesai</div>
                            </td>

                            <td style="min-width: 240px;">
                                @if(count($rep['blockers']) === 0 && count($rep['operational_flags']) === 0)
                                    <span class="small text-success fw-semibold">
                                        <i class="ti ti-circle-check me-1" aria-hidden="true"></i>Tidak ada temuan kritis
                                    </span>
                                @else
                                    <div class="d-flex flex-column gap-1">
                                        @foreach(array_slice($rep['blockers'], 0, 2) as $bl)
                                            <div class="small text-danger">
                                                <i class="ti ti-alert-circle me-1" aria-hidden="true"></i>{{ $bl['label'] }}
                                            </div>
                                        @endforeach
                                        @if(count($rep['blockers']) > 2)
                                            <div class="small text-muted">+{{ count($rep['blockers']) - 2 }} item kritis lainnya</div>
                                        @endif
                                        @foreach(array_slice($rep['operational_flags'], 0, 2) as $flag)
                                            <div class="small {{ $flag['severity'] === 'danger' ? 'text-danger' : 'text-warning-emphasis' }}">
                                                <i class="ti ti-alert-triangle me-1" aria-hidden="true"></i>{{ $flag['label'] }}
                                            </div>
                                        @endforeach
                                    </div>
                                @endif
                            </td>

                            <td class="small text-nowrap">
                                <div>Peserta: <strong>{{ $c['registrations_active'] }}</strong> &middot; Undian: <strong>{{ $c['drawn_total'] }}</strong></div>
                                <div>Rubrik: <strong>{{ $c['rubrics'] }}</strong> &middot; Juri aktif: <strong>{{ $c['assigned_judges'] }}/{{ $c['judges'] }}</strong></div>
                                @if($c['pending_payments'] > 0 || $c['stuck_votes'] > 0 || $c['stuck_tickets'] > 0)
                                    <div class="text-warning-emphasis">
                                        Antrean bayar: {{ $c['pending_payments'] }} &middot; Stuck: {{ $c['stuck_votes'] + $c['stuck_tickets'] }}
                                    </div>
                                @endif
                            </td>

                            <td class="text-end pe-4 text-nowrap">
                                <div class="d-inline-flex gap-1">
                                    <button type="button"
                                            wire:click="openDetail({{ $ev->id }})"
                                            class="btn btn-sm btn-outline-primary ops-touch-btn">
                                        Rincian
                                    </button>
                                    <button type="button"
                                            wire:click="sendReminder({{ $ev->id }})"
                                            wire:loading.attr="disabled"
                                            class="btn btn-sm btn-outline-warning ops-touch-btn"
                                            title="Kirim notifikasi pengingat kesiapan ke panitia">
                                        Ingatkan
                                    </button>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="text-center py-5 px-4">
                                <i class="ti ti-shield-check fs-1 text-muted d-block mb-2" aria-hidden="true"></i>
                                <div class="fw-semibold mb-1">Tidak ada event pada rentang dan filter ini</div>
                                <p class="small text-muted mb-3">Ubah rentang pelaksanaan ke "Semua Event Disetujui" untuk memeriksa seluruh Eventner aktif.</p>
                                <button type="button" wire:click="resetFilters" class="btn btn-outline-primary ops-touch-btn">
                                    Tampilkan Semua Event
                                </button>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    {{-- Modal Rincian Kesehatan Event --}}
    @if($selectedDetail)
        @php
            $selEv = $selectedDetail['eventner'];
            $selRep = $selectedDetail['report'];
        @endphp
        <div class="modal fade show d-block ops-modal-backdrop" tabindex="-1" role="dialog"
             aria-modal="true" aria-labelledby="hmDetailTitle"
             wire:click.self="closeDetail">
            <div class="modal-dialog modal-lg modal-dialog-centered modal-dialog-scrollable">
                <div class="modal-content border">
                    <div class="modal-header border-bottom">
                        <div>
                            <h2 class="modal-title h5 fw-semibold mb-1" id="hmDetailTitle">{{ $selEv->nama_event }}</h2>
                            <div class="small text-muted">
                                {{ $selEv->diselenggarakan_oleh ?: ($selEv->user?->name ?? '-') }}
                                &middot; {{ $selectedDetail['date_label'] }}
                                &middot; Kesiapan {{ $selRep['score'] }}% ({{ $selRep['status_label'] }})
                            </div>
                        </div>
                        <button type="button" class="btn-close" wire:click="closeDetail" aria-label="Tutup rincian"></button>
                    </div>
                    <div class="modal-body p-4">
                        {{-- Tautan Cepat Modul Admin untuk Event Ini --}}
                        <div class="d-flex flex-wrap gap-2 mb-4">
                            <a href="{{ route('admin.eventner.show', $selEv->id) }}" class="btn btn-sm btn-outline-primary ops-touch-btn">Detail Event</a>
                            <a href="{{ route('admin.eventner.struktur', $selEv->id) }}" class="btn btn-sm btn-outline-secondary ops-touch-btn">Struktur</a>
                            <a href="{{ route('admin.eventner.penilaian', $selEv->id) }}" class="btn btn-sm btn-outline-secondary ops-touch-btn">Penilaian</a>
                            <a href="{{ route('admin.eventner.modul', $selEv->id) }}" class="btn btn-sm btn-outline-secondary ops-touch-btn">Modul</a>
                            <a href="{{ route('admin.eventner.aktivitas', $selEv->id) }}" class="btn btn-sm btn-outline-secondary ops-touch-btn">Aktivitas</a>
                        </div>

                        @if(count($selRep['operational_flags']) > 0)
                            <div class="alert alert-warning border mb-4" role="status">
                                <div class="fw-semibold small mb-1">Risiko Operasional Terdeteksi</div>
                                <ul class="mb-0 ps-3 small">
                                    @foreach($selRep['operational_flags'] as $fl)
                                        <li>{{ $fl['label'] }}</li>
                                    @endforeach
                                </ul>
                            </div>
                        @endif

                        @foreach($selRep['stages'] as $st)
                            <div class="mb-4" wire:key="hm-stage-{{ $st['key'] }}">
                                <div class="d-flex align-items-center justify-content-between mb-2">
                                    <h3 class="h6 fw-semibold mb-0">{{ $st['title'] }}</h3>
                                    <span class="small fw-semibold text-muted">{{ $st['score'] }}% ({{ $st['done_count'] }}/{{ $st['total_count'] }})</span>
                                </div>
                                <div class="list-group">
                                    @foreach($st['items'] as $stItem)
                                        @php
                                            $stIcon = match ($stItem['status']) {
                                                'done' => 'ti-circle-check text-success',
                                                'partial' => 'ti-clock-exclamation text-warning',
                                                'na' => 'ti-minus text-secondary',
                                                default => 'ti-circle-x text-danger',
                                            };
                                        @endphp
                                        <div class="list-group-item py-2 px-3 d-flex align-items-start gap-2">
                                            <i class="ti {{ $stIcon }} mt-1 flex-shrink-0" aria-hidden="true"></i>
                                            <div class="small">
                                                <div class="fw-semibold">
                                                    {{ $stItem['label'] }}
                                                    @if($stItem['severity'] === 'critical' && $stItem['status'] !== 'na')
                                                        <span class="badge bg-body-secondary text-body border ms-1">Wajib</span>
                                                    @endif
                                                </div>
                                                <div class="text-muted">{{ $stItem['detail'] }}</div>
                                            </div>
                                        </div>
                                    @endforeach
                                </div>
                            </div>
                        @endforeach
                    </div>
                    <div class="modal-footer border-top">
                        <button type="button" class="btn btn-outline-secondary ops-touch-btn" wire:click="closeDetail">Tutup</button>
                        <button type="button" class="btn btn-warning ops-touch-btn" wire:click="sendReminder({{ $selEv->id }})" wire:loading.attr="disabled">
                            <i class="ti ti-bell-ringing me-1" aria-hidden="true"></i> Kirim Pengingat ke Panitia
                        </button>
                    </div>
                </div>
            </div>
        </div>
    @endif
</div>
