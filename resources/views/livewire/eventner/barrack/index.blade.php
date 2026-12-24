<div>
    <div class="card bg-info-subtle shadow-none position-relative overflow-hidden mb-4">
        <div class="card-body px-4 py-3">
            <div class="row align-items-center">
                <div class="col-9">
                    <h4 class="fw-semibold mb-8">Barak &amp; Ruang Istirahat Peserta</h4>
                    <nav aria-label="breadcrumb">
                        <ol class="breadcrumb">
                            <li class="breadcrumb-item"><a class="text-muted text-decoration-none" href="{{ route('dashboard') }}">Home</a></li>
                            <li class="breadcrumb-item active" aria-current="page">Barak Peserta</li>
                        </ol>
                    </nav>
                </div>
                <div class="col-3 text-end mb-n5">
                    <img src="{{ asset('templates/assets/images/breadcrumb/ChatBc.png') }}" alt="" class="img-fluid mb-n4" style="max-height: 80px;" />
                </div>
            </div>
        </div>
    </div>

    {{-- Summary Stats Cards --}}
    <div class="row g-3 mb-4">
        <div class="col-lg-3 col-sm-6">
            <div class="card w-100 mb-0">
                <div class="card-body p-3 d-flex align-items-center gap-3">
                    <span class="rounded-2 d-flex align-items-center justify-content-center bg-primary-subtle text-primary" style="width:44px;height:44px;">
                        <i class="ti ti-home-2 fs-6"></i>
                    </span>
                    <div>
                        <h5 class="mb-0 fw-semibold fs-5">{{ $summary['total_barracks'] }}</h5>
                        <span class="text-muted small">Total Barak</span>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-lg-3 col-sm-6">
            <div class="card w-100 mb-0">
                <div class="card-body p-3 d-flex align-items-center gap-3">
                    <span class="rounded-2 d-flex align-items-center justify-content-center bg-info-subtle text-info" style="width:44px;height:44px;">
                        <i class="ti ti-layout-grid fs-6"></i>
                    </span>
                    <div>
                        <h5 class="mb-0 fw-semibold fs-5">{{ $summary['assigned'] }} / {{ $summary['total_capacity'] }}</h5>
                        <span class="text-muted small">Kapasitas Terpakai (Pasukan)</span>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-lg-3 col-sm-6">
            <div class="card w-100 mb-0">
                <div class="card-body p-3 d-flex align-items-center gap-3">
                    <span class="rounded-2 d-flex align-items-center justify-content-center bg-success-subtle text-success" style="width:44px;height:44px;">
                        <i class="ti ti-circle-check fs-6"></i>
                    </span>
                    <div>
                        <h5 class="mb-0 fw-semibold fs-5">{{ $summary['assigned'] }}</h5>
                        <span class="text-muted small">Sudah Dapat Barak</span>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-lg-3 col-sm-6">
            <div class="card w-100 mb-0">
                <div class="card-body p-3 d-flex align-items-center gap-3">
                    <span class="rounded-2 d-flex align-items-center justify-content-center {{ $summary['unassigned'] > 0 ? 'bg-warning-subtle text-warning' : 'bg-secondary-subtle text-secondary' }}" style="width:44px;height:44px;">
                        <i class="ti ti-alert-circle fs-6"></i>
                    </span>
                    <div>
                        <h5 class="mb-0 fw-semibold fs-5">{{ $summary['unassigned'] }}</h5>
                        <span class="text-muted small">Belum Dapat Barak</span>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="card w-100 mb-4">
        <div class="card-body p-4">
            <div class="d-flex flex-wrap justify-content-between align-items-center gap-3 mb-4">
                <div>
                    <h5 class="card-title fw-semibold mb-1">Kelola Barak Peserta</h5>
                    <p class="text-muted small mb-0">Atur ruang istirahat kontingen, kapasitas pasukan per ruang, LO penanggung jawab, dan cetak papan pintu.</p>
                </div>
                <div class="d-flex align-items-center gap-2 flex-wrap">
                    <button type="button" wire:click="openSettingsModal" class="btn btn-outline-secondary d-flex align-items-center gap-1" title="Atur kapasitas bawaan per barak">
                        <i class="ti ti-settings"></i> Default ({{ $defaultCapacity }} Pasukan)
                    </button>
                    <button type="button" wire:click="openAutoModal" class="btn btn-outline-primary d-flex align-items-center gap-1">
                        <i class="ti ti-wand"></i> Bagi Otomatis
                    </button>
                    <div class="dropdown">
                        <button type="button" class="btn btn-outline-secondary dropdown-toggle d-flex align-items-center gap-1" data-bs-toggle="dropdown" aria-expanded="false">
                            <i class="ti ti-printer"></i> Cetak PDF
                        </button>
                        <ul class="dropdown-menu dropdown-menu-end">
                            <li>
                                <a href="{{ route('eventner.barracks.door-signs') }}" target="_blank" class="dropdown-item">
                                    <i class="ti ti-door me-2"></i>Papan Nama Pintu (A4 Landscape)
                                    <span class="d-block fs-2 text-muted ms-4">1 halaman per barak, siap tempel</span>
                                </a>
                            </li>
                            <li>
                                <a href="{{ route('eventner.barracks.recap') }}" target="_blank" class="dropdown-item">
                                    <i class="ti ti-file-text me-2"></i>Rekap Pembagian Barak
                                    <span class="d-block fs-2 text-muted ms-4">Daftar seluruh barak &amp; penghuni untuk LO</span>
                                </a>
                            </li>
                        </ul>
                    </div>
                    <button type="button" wire:click="openBulkModal" class="btn btn-outline-info d-flex align-items-center gap-1">
                        <i class="ti ti-copy-plus"></i> Buat Massal
                    </button>
                    <button type="button" wire:click="openBarakModal" class="btn btn-primary d-flex align-items-center gap-1">
                        <i class="ti ti-plus"></i> Tambah Barak
                    </button>
                </div>
            </div>

            {{-- Inner Tabs --}}
            <ul class="nav nav-pills mb-3 gap-2">
                <li class="nav-item">
                    <button type="button" wire:click="$set('activeTab', 'all')" class="nav-link {{ $activeTab === 'all' ? 'active' : '' }}">
                        <i class="ti ti-home-2 me-1"></i> Semua Barak ({{ $summary['total_barracks'] }})
                    </button>
                </li>
                <li class="nav-item">
                    <button type="button" wire:click="$set('activeTab', 'unassigned')" class="nav-link {{ $activeTab === 'unassigned' ? 'active' : '' }}">
                        <i class="ti ti-users-minus me-1"></i> Belum Dapat Barak
                        <span class="badge {{ $summary['unassigned'] > 0 ? 'bg-warning text-dark' : 'bg-secondary-subtle text-secondary' }} ms-1">{{ $summary['unassigned'] }}</span>
                    </button>
                </li>
            </ul>

            {{-- Filter Bar --}}
            <div class="d-flex justify-content-between align-items-center flex-wrap gap-2 py-3 border-top border-bottom mb-4">
                <div class="d-flex flex-wrap gap-2 align-items-center">
                    @if($activeTab === 'all' && $buildings->isNotEmpty())
                        <select class="form-select form-select-sm" style="width: auto; min-width: 165px;" wire:model.live="buildingFilter" aria-label="Filter gedung">
                            <option value="">Semua Gedung / Area</option>
                            @foreach($buildings as $bld)
                                <option value="{{ $bld }}">{{ $bld }}</option>
                            @endforeach
                        </select>
                    @endif
                    @if($activeTab === 'all')
                        <select class="form-select form-select-sm" style="width: auto; min-width: 145px;" wire:model.live="statusFilter" aria-label="Filter status">
                            <option value="">Semua Status</option>
                            <option value="avail">Tersedia / Kosong</option>
                            <option value="full">Penuh</option>
                        </select>
                    @endif
                    <select class="form-select form-select-sm" style="width: auto; min-width: 185px;" wire:model.live="categoryFilter" aria-label="Filter kategori">
                        <option value="">Semua Kategori</option>
                        @foreach($categories as $cat)
                            <option value="{{ $cat->id }}">{{ $cat->full_name }}</option>
                        @endforeach
                    </select>
                    <div class="input-group input-group-sm" style="width: 240px;">
                        <span class="input-group-text"><i class="ti ti-search"></i></span>
                        <input type="text" class="form-control" placeholder="Cari barak / sekolah..." wire:model.live.debounce.300ms="search" aria-label="Cari barak atau sekolah">
                        @if($search !== '')
                            <button type="button" class="btn btn-outline-secondary" wire:click="$set('search', '')" aria-label="Hapus pencarian">
                                <i class="ti ti-x"></i>
                            </button>
                        @endif
                    </div>
                </div>
                @if($activeTab === 'all')
                    <div class="btn-group btn-group-sm" role="group" aria-label="Mode tampilan">
                        <button type="button" wire:click="$set('viewMode', 'grid')" class="btn {{ $viewMode === 'grid' ? 'btn-primary' : 'btn-outline-secondary' }}">
                            <i class="ti ti-layout-grid"></i> Grid
                        </button>
                        <button type="button" wire:click="$set('viewMode', 'table')" class="btn {{ $viewMode === 'table' ? 'btn-primary' : 'btn-outline-secondary' }}">
                            <i class="ti ti-list"></i> Tabel
                        </button>
                    </div>
                @endif
            </div>

            {{-- TAB 1: SEMUA BARAK --}}
            @if($activeTab === 'all')
                @if($barracks->isEmpty())
                    <div class="text-center py-5">
                        <i class="ti ti-home-off fs-10 text-muted d-block mb-3"></i>
                        <h5 class="fw-semibold text-muted">Belum Ada Barak</h5>
                        <p class="text-muted mb-3">Tambahkan ruang istirahat peserta satuan atau buat sekaligus untuk banyak ruang kelas.</p>
                        <div class="d-flex justify-content-center gap-2">
                            <button type="button" wire:click="openBulkModal" class="btn btn-sm btn-outline-primary">
                                <i class="ti ti-copy-plus me-1"></i> Buat Massal
                            </button>
                            <button type="button" wire:click="openBarakModal" class="btn btn-sm btn-primary">
                                <i class="ti ti-plus me-1"></i> Tambah Barak
                            </button>
                        </div>
                    </div>
                @elseif($viewMode === 'grid')
                    <div class="row g-3">
                        @foreach($barracks as $barak)
                            @php
                                $used = $barak->registrations->count();
                                $cap = max(1, (int) $barak->capacity_teams);
                                $pct = min(100, (int) round(($used / $cap) * 100));
                                $isFull = $used >= $cap;
                                $totalAnggota = $barak->registrations->sum('participants_count');
                                $eligibleUnassigned = $unassignedRegs->filter(fn ($r) => ! $barak->competition_category_id || (int) $r->competition_category_id === (int) $barak->competition_category_id);
                            @endphp
                            <div class="col-lg-6" wire:key="barak-card-{{ $barak->id }}">
                                <div class="card border shadow-none h-100 mb-0">
                                    <div class="card-body p-3 d-flex flex-column gap-2">
                                        <div class="d-flex justify-content-between align-items-start gap-2">
                                            <div>
                                                <h6 class="fw-semibold mb-1 fs-4">{{ $barak->name }}</h6>
                                                <div class="text-muted small">
                                                    @if($barak->location_label)
                                                        <span><i class="ti ti-map-pin me-1"></i>{{ $barak->location_label }}</span>
                                                    @endif
                                                    @if($barak->pic_name)
                                                        <span class="{{ $barak->location_label ? 'ms-2' : '' }}">
                                                            <i class="ti ti-user me-1"></i>LO: {{ $barak->pic_name }}
                                                            @if($barak->pic_phone) ({{ $barak->pic_phone }}) @endif
                                                        </span>
                                                    @endif
                                                </div>
                                            </div>
                                            <div class="d-flex align-items-center gap-1 flex-shrink-0">
                                                @if($barak->competitionCategory)
                                                    <span class="badge bg-info-subtle text-info">{{ $barak->competitionCategory->full_name }}</span>
                                                @endif
                                                @if($isFull)
                                                    <span class="badge bg-danger-subtle text-danger fw-semibold">Penuh {{ $used }}/{{ $cap }}</span>
                                                @elseif($used === 0)
                                                    <span class="badge bg-secondary-subtle text-secondary fw-semibold">Kosong 0/{{ $cap }}</span>
                                                @else
                                                    <span class="badge bg-success-subtle text-success fw-semibold">Tersedia {{ $used }}/{{ $cap }}</span>
                                                @endif
                                            </div>
                                        </div>

                                        <div>
                                            <div class="d-flex justify-content-between small text-muted mb-1">
                                                <span>{{ $used }} / {{ $cap }} Pasukan</span>
                                                <span>{{ $totalAnggota }} anggota</span>
                                            </div>
                                            <div class="progress" style="height: 6px;">
                                                <div class="progress-bar {{ $isFull ? 'bg-danger' : 'bg-primary' }}" style="width: {{ $pct }}%;"></div>
                                            </div>
                                        </div>

                                        @if(!empty($barak->facility_tags))
                                            <div class="d-flex flex-wrap gap-1">
                                                @foreach($barak->facility_tags as $tag)
                                                    <span class="badge bg-light text-muted border fw-normal">{{ $tag }}</span>
                                                @endforeach
                                            </div>
                                        @endif

                                        <div class="border-top pt-2 mt-1 flex-grow-1">
                                            @forelse($barak->registrations as $occ)
                                                <div class="d-flex justify-content-between align-items-center gap-2 bg-body-tertiary rounded-2 px-2 py-1 mb-1">
                                                    <div class="small text-truncate">
                                                        <span class="fw-semibold">{{ $occ->display_name }}</span>
                                                        @if($occ->competitionCategory)
                                                            <span class="badge bg-primary-subtle text-primary ms-1" style="font-size: 10px;">{{ $occ->competitionCategory->name }}</span>
                                                        @endif
                                                    </div>
                                                    <button type="button"
                                                            wire:click="unassignRegistration({{ $occ->id }})"
                                                            class="btn btn-sm p-0 px-1 text-danger border-0"
                                                            title="Lepas dari barak">
                                                        <i class="ti ti-x"></i>
                                                    </button>
                                                </div>
                                            @empty
                                                <p class="text-muted small mb-0 py-2">Belum ada peserta ditempatkan.</p>
                                            @endforelse
                                        </div>

                                        <div class="border-top pt-2 mt-1 d-flex justify-content-between align-items-center flex-wrap gap-2">
                                            @if(!$isFull && $eligibleUnassigned->isNotEmpty())
                                                <select class="form-select form-select-sm" style="max-width: 220px;"
                                                        wire:change="assignRegistration($event.target.value, {{ $barak->id }}); $event.target.value = ''"
                                                        aria-label="Masukkan peserta ke {{ $barak->name }}">
                                                    <option value="">+ Masukkan Peserta...</option>
                                                    @foreach($eligibleUnassigned as $cand)
                                                        <option value="{{ $cand->id }}">{{ $cand->display_name }} ({{ $cand->competitionCategory?->name }})</option>
                                                    @endforeach
                                                </select>
                                            @else
                                                <span class="text-muted small">
                                                    {{ $isFull ? 'Slot barak penuh' : 'Semua peserta sudah dapat barak' }}
                                                </span>
                                            @endif
                                            <div class="d-flex gap-1">
                                                <a href="{{ route('eventner.barracks.door-signs', ['barrack_id' => $barak->id]) }}" target="_blank" class="btn btn-sm btn-outline-secondary" title="Cetak Papan Pintu Barak ini">
                                                    <i class="ti ti-printer"></i>
                                                </a>
                                                <button type="button" wire:click="openBarakModal({{ $barak->id }})" class="btn btn-sm btn-outline-primary" title="Edit Barak">
                                                    <i class="ti ti-edit"></i>
                                                </button>
                                                <button type="button" wire:click="deleteBarak({{ $barak->id }})" wire:confirm="Hapus barak '{{ $barak->name }}'? Peserta di dalamnya tidak akan terhapus dan kembali ke daftar Belum Dapat Barak." class="btn btn-sm btn-outline-danger" title="Hapus Barak">
                                                    <i class="ti ti-trash"></i>
                                                </button>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        @endforeach
                    </div>
                @else
                    <div class="table-responsive">
                        <table class="table align-middle mb-0">
                            <thead class="table-light">
                                <tr>
                                    <th>Barak</th>
                                    <th>Lokasi</th>
                                    <th>LO / PJ</th>
                                    <th>Kapasitas</th>
                                    <th>Penghuni</th>
                                    <th class="text-end">Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($barracks as $barak)
                                    @php $used = $barak->registrations->count(); @endphp
                                    <tr wire:key="barak-row-{{ $barak->id }}">
                                        <td>
                                            <div class="fw-semibold">{{ $barak->name }}</div>
                                            @if($barak->competitionCategory)
                                                <span class="badge bg-info-subtle text-info" style="font-size: 10px;">{{ $barak->competitionCategory->full_name }}</span>
                                            @endif
                                        </td>
                                        <td>{{ $barak->location_label ?: '-' }}</td>
                                        <td>
                                            <div>{{ $barak->pic_name ?: '-' }}</div>
                                            @if($barak->pic_phone)<small class="text-muted">{{ $barak->pic_phone }}</small>@endif
                                        </td>
                                        <td>
                                            <span class="badge {{ $used >= $barak->capacity_teams ? 'bg-danger-subtle text-danger' : 'bg-success-subtle text-success' }}">
                                                {{ $used }} / {{ $barak->capacity_teams }} Pasukan
                                            </span>
                                        </td>
                                        <td>
                                            @forelse($barak->registrations as $occ)
                                                <span class="badge bg-light text-dark border me-1 mb-1">
                                                    {{ $occ->display_name }}
                                                    <button type="button" wire:click="unassignRegistration({{ $occ->id }})" class="btn btn-sm p-0 ms-1 text-danger border-0">×</button>
                                                </span>
                                            @empty
                                                <span class="text-muted small">-</span>
                                            @endforelse
                                        </td>
                                        <td class="text-end text-nowrap">
                                            <a href="{{ route('eventner.barracks.door-signs', ['barrack_id' => $barak->id]) }}" target="_blank" class="btn btn-sm btn-outline-secondary" title="Cetak Papan Pintu"><i class="ti ti-printer"></i></a>
                                            <button type="button" wire:click="openBarakModal({{ $barak->id }})" class="btn btn-sm btn-outline-primary" title="Edit"><i class="ti ti-edit"></i></button>
                                            <button type="button" wire:click="deleteBarak({{ $barak->id }})" wire:confirm="Hapus barak '{{ $barak->name }}'?" class="btn btn-sm btn-outline-danger" title="Hapus"><i class="ti ti-trash"></i></button>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                @endif
            @else
                {{-- TAB 2: BELUM DAPAT BARAK --}}
                @if($unassignedRegs->isEmpty())
                    <div class="text-center py-5">
                        <i class="ti ti-circle-check fs-10 text-success d-block mb-2"></i>
                        <h5 class="fw-semibold text-success">Semua Peserta Sudah Dapat Barak</h5>
                        <p class="text-muted mb-0">Tidak ada peserta aktif yang belum ditempatkan.</p>
                    </div>
                @else
                    <div class="table-responsive">
                        <table class="table align-middle mb-0">
                            <thead class="table-light">
                                <tr>
                                    <th>#</th>
                                    <th>Sekolah / Pasukan</th>
                                    <th>Kategori</th>
                                    <th>Anggota</th>
                                    <th style="width: 280px;">Tempatkan ke Barak</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($unassignedRegs as $idx => $reg)
                                    <tr wire:key="unassigned-reg-{{ $reg->id }}">
                                        <td>{{ $idx + 1 }}</td>
                                        <td>
                                            <div class="fw-semibold">{{ $reg->display_name }}</div>
                                            <small class="text-muted">NPSN: {{ $reg->npsn ?: '-' }}</small>
                                        </td>
                                        <td><span class="badge bg-primary-subtle text-primary">{{ $reg->competitionCategory?->full_name ?? '-' }}</span></td>
                                        <td>{{ $reg->participants_count }} org</td>
                                        <td>
                                            <select class="form-select form-select-sm"
                                                    wire:change="assignRegistration({{ $reg->id }}, $event.target.value)"
                                                    aria-label="Pilih barak untuk {{ $reg->display_name }}">
                                                <option value="">-- Pilih Barak --</option>
                                                @foreach($availableBarracks as $b)
                                                    @if(!$b->competition_category_id || (int) $b->competition_category_id === (int) $reg->competition_category_id)
                                                        <option value="{{ $b->id }}">
                                                            {{ $b->name }}@if($b->building) ({{ $b->building }})@endif — {{ $b->registrations->count() }}/{{ $b->capacity_teams }}
                                                        </option>
                                                    @endif
                                                @endforeach
                                            </select>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                @endif
            @endif
        </div>
    </div>

    {{-- Modal Tambah / Edit Barak --}}
    @if($showBarakModal)
        <div class="modal fade show d-block" tabindex="-1" style="background-color: rgba(0,0,0,.5); z-index: 1050;">
            <div class="modal-dialog modal-dialog-centered">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title fw-semibold">{{ $editBarakId ? 'Edit Barak' : 'Tambah Barak Baru' }}</h5>
                        <button type="button" class="btn-close" wire:click="closeBarakModal" aria-label="Tutup"></button>
                    </div>
                    <form wire:submit="saveBarak">
                        <div class="modal-body">
                            <div class="mb-3">
                                <label class="form-label fw-semibold">Nama Barak <span class="text-danger">*</span></label>
                                <input type="text" class="form-control @error('name') is-invalid @enderror" wire:model="name" placeholder="Contoh: Ruang X-1, Aula Barat, Tenda A" required>
                                @error('name') <div class="invalid-feedback">{{ $message }}</div> @enderror
                            </div>
                            <div class="row g-3 mb-3">
                                <div class="col-md-6">
                                    <label class="form-label fw-semibold">Gedung / Area / Blok</label>
                                    <input type="text" class="form-control" wire:model="building" placeholder="Contoh: Gedung A">
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label fw-semibold">Lantai</label>
                                    <input type="text" class="form-control" wire:model="floor" placeholder="Contoh: Lantai 1">
                                </div>
                            </div>
                            <div class="row g-3 mb-3">
                                <div class="col-md-6">
                                    <label class="form-label fw-semibold">Kapasitas Maks (Pasukan) <span class="text-danger">*</span></label>
                                    <input type="number" class="form-control @error('capacity_teams') is-invalid @enderror" wire:model="capacity_teams" min="1" max="50" required>
                                    @error('capacity_teams') <div class="invalid-feedback">{{ $message }}</div> @enderror
                                    <small class="text-muted">Bisa 1, 2, 3, atau lebih sesuai luas ruangan.</small>
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label fw-semibold">Khusus Kategori (Opsional)</label>
                                    <select class="form-select @error('competition_category_id') is-invalid @enderror" wire:model="competition_category_id">
                                        <option value="">Semua Kategori</option>
                                        @foreach($categories as $cat)
                                            <option value="{{ $cat->id }}">{{ $cat->full_name }}</option>
                                        @endforeach
                                    </select>
                                    @error('competition_category_id') <div class="invalid-feedback">{{ $message }}</div> @enderror
                                </div>
                            </div>
                            <div class="row g-3 mb-3">
                                <div class="col-md-6">
                                    <label class="form-label fw-semibold">Nama LO / PJ Barak</label>
                                    <input type="text" class="form-control" wire:model="pic_name" placeholder="Nama panitia PJ">
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label fw-semibold">No. WA LO</label>
                                    <input type="text" class="form-control" wire:model="pic_phone" placeholder="08xxxxxxxxxx">
                                </div>
                            </div>
                            <div class="mb-0">
                                <label class="form-label fw-semibold">Fasilitas / Catatan</label>
                                <input type="text" class="form-control" wire:model="notes" placeholder="Pisahkan dengan koma, mis: Kipas angin, Stopkontak, Dekat Mushola">
                            </div>
                        </div>
                        <div class="modal-footer">
                            <button type="button" class="btn btn-light" wire:click="closeBarakModal">Batal</button>
                            <button type="submit" class="btn btn-primary">
                                <i class="ti ti-device-floppy me-1"></i> Simpan
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    @endif

    {{-- Modal Pengaturan Kapasitas Default --}}
    @if($showSettingsModal)
        <div class="modal fade show d-block" tabindex="-1" style="background-color: rgba(0,0,0,.5); z-index: 1050;">
            <div class="modal-dialog modal-dialog-centered">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title fw-semibold">Pengaturan Default Barak</h5>
                        <button type="button" class="btn-close" wire:click="closeSettingsModal" aria-label="Tutup"></button>
                    </div>
                    <form wire:submit="saveSettings">
                        <div class="modal-body">
                            <div class="mb-3">
                                <label class="form-label fw-semibold">Kapasitas Bawaan per Barak (Pasukan) <span class="text-danger">*</span></label>
                                <input type="number" class="form-control @error('defaultCapacity') is-invalid @enderror" wire:model="defaultCapacity" min="1" max="50" required>
                                @error('defaultCapacity') <div class="invalid-feedback">{{ $message }}</div> @enderror
                                <small class="text-muted">Otomatis dipakai saat Tambah Barak atau Buat Massal. Tiap barak tetap bisa diatur kapasitasnya sendiri.</small>
                            </div>
                            <div class="form-check">
                                <input class="form-check-input" type="checkbox" id="applyDefaultToExisting" wire:model="applyDefaultToExisting">
                                <label class="form-check-label" for="applyDefaultToExisting">
                                    Terapkan ke semua barak yang sudah ada (tidak akan mengurangi di bawah jumlah penghuni saat ini)
                                </label>
                            </div>
                        </div>
                        <div class="modal-footer">
                            <button type="button" class="btn btn-light" wire:click="closeSettingsModal">Batal</button>
                            <button type="submit" class="btn btn-primary">Simpan Pengaturan</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    @endif

    {{-- Modal Buat Barak Massal --}}
    @if($showBulkModal)
        <div class="modal fade show d-block" tabindex="-1" style="background-color: rgba(0,0,0,.5); z-index: 1050;">
            <div class="modal-dialog modal-dialog-centered">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title fw-semibold">Buat Barak Massal</h5>
                        <button type="button" class="btn-close" wire:click="closeBulkModal" aria-label="Tutup"></button>
                    </div>
                    <form wire:submit="createBulkBaraks">
                        <div class="modal-body">
                            <div class="mb-3">
                                <label class="form-label fw-semibold">Awalan Nama Ruang <span class="text-danger">*</span></label>
                                <input type="text" class="form-control @error('bulkPrefix') is-invalid @enderror" wire:model.live="bulkPrefix" placeholder="Contoh: Ruang Kelas" required>
                                @error('bulkPrefix') <div class="invalid-feedback">{{ $message }}</div> @enderror
                            </div>
                            <div class="row g-3 mb-3">
                                <div class="col-md-6">
                                    <label class="form-label fw-semibold">Mulai Nomor <span class="text-danger">*</span></label>
                                    <input type="number" class="form-control" wire:model.live="bulkStart" min="1" max="999" required>
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label fw-semibold">Jumlah Ruang <span class="text-danger">*</span></label>
                                    <input type="number" class="form-control" wire:model.live="bulkCount" min="1" max="50" required>
                                </div>
                            </div>
                            @php
                                $bStart = max(1, (int) $bulkStart);
                                $bCount = min(50, max(1, (int) $bulkCount));
                                $bPrefix = trim($bulkPrefix) !== '' ? trim($bulkPrefix) : 'Ruang';
                            @endphp
                            <div class="alert alert-info py-2 px-3 small border-0 bg-info-subtle text-info mb-3">
                                <strong>Pratinjau ({{ $bCount }} barak):</strong>
                                {{ $bPrefix }} {{ $bStart }}@if($bCount > 1), {{ $bPrefix }} {{ $bStart + 1 }}@endif@if($bCount > 2) ... {{ $bPrefix }} {{ $bStart + $bCount - 1 }}@endif
                            </div>
                            <div class="row g-3 mb-3">
                                <div class="col-md-6">
                                    <label class="form-label fw-semibold">Gedung / Area</label>
                                    <input type="text" class="form-control" wire:model="bulkBuilding" placeholder="Contoh: Gedung A">
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label fw-semibold">Lantai</label>
                                    <input type="text" class="form-control" wire:model="bulkFloor" placeholder="Contoh: Lantai 1">
                                </div>
                            </div>
                            <div class="row g-3 mb-3">
                                <div class="col-md-6">
                                    <label class="form-label fw-semibold">Kapasitas / Barak (Pasukan) <span class="text-danger">*</span></label>
                                    <input type="number" class="form-control" wire:model="bulkCapacity" min="1" max="50" required>
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label fw-semibold">Khusus Kategori</label>
                                    <select class="form-select" wire:model="bulkCategoryId">
                                        <option value="">Semua Kategori</option>
                                        @foreach($categories as $cat)
                                            <option value="{{ $cat->id }}">{{ $cat->full_name }}</option>
                                        @endforeach
                                    </select>
                                </div>
                            </div>
                            <div class="mb-0">
                                <label class="form-label fw-semibold">Fasilitas / Catatan</label>
                                <input type="text" class="form-control" wire:model="bulkNotes" placeholder="Kipas angin, Stopkontak">
                            </div>
                        </div>
                        <div class="modal-footer">
                            <button type="button" class="btn btn-light" wire:click="closeBulkModal">Batal</button>
                            <button type="submit" class="btn btn-primary">Buat {{ $bCount }} Barak</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    @endif

    {{-- Modal Bagi Otomatis --}}
    @if($showAutoModal)
        <div class="modal fade show d-block" tabindex="-1" style="background-color: rgba(0,0,0,.5); z-index: 1050;">
            <div class="modal-dialog modal-dialog-centered">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title fw-semibold"><i class="ti ti-wand me-1"></i> Bagi Barak Otomatis</h5>
                        <button type="button" class="btn-close" wire:click="closeAutoModal" aria-label="Tutup"></button>
                    </div>
                    <form wire:submit="runAutoAssign">
                        <div class="modal-body">
                            <div class="mb-3">
                                <label class="form-label fw-semibold">Target Peserta</label>
                                <div class="form-check">
                                    <input class="form-check-input" type="radio" id="autoModeUnassigned" value="unassigned" wire:model="autoMode">
                                    <label class="form-check-label" for="autoModeUnassigned">
                                        Hanya yang belum punya barak ({{ $summary['unassigned'] }} pasukan)
                                    </label>
                                </div>
                                <div class="form-check">
                                    <input class="form-check-input" type="radio" id="autoModeReset" value="reset" wire:model="autoMode">
                                    <label class="form-check-label" for="autoModeReset">
                                        Reset &amp; bagi ulang semua peserta aktif ({{ $summary['assigned'] + $summary['unassigned'] }} pasukan)
                                    </label>
                                </div>
                            </div>
                            <div class="mb-3">
                                <label class="form-label fw-semibold">Aturan Pembagian</label>
                                <div class="form-check">
                                    <input class="form-check-input" type="checkbox" id="autoGroupSameSchool" wire:model="autoGroupSameSchool">
                                    <label class="form-check-label" for="autoGroupSameSchool">Satukan pasukan dari sekolah yang sama (NPSN)</label>
                                </div>
                                <div class="form-check">
                                    <input class="form-check-input" type="checkbox" id="autoSeparateByCategory" wire:model="autoSeparateByCategory">
                                    <label class="form-check-label" for="autoSeparateByCategory">Prioritaskan pisah barak per kategori lomba</label>
                                </div>
                                <div class="form-check">
                                    <input class="form-check-input" type="checkbox" id="autoOrderByDraw" wire:model="autoOrderByDraw">
                                    <label class="form-check-label" for="autoOrderByDraw">Urutkan berdasarkan Nomor Undian tampil</label>
                                </div>
                            </div>
                            <div class="alert alert-info py-2 px-3 small border-0 bg-info-subtle text-info mb-0">
                                Sistem mengisi barak sesuai urutan dan kapasitas masing-masing. Jika slot tidak mencukupi, sisanya tetap di daftar "Belum Dapat Barak".
                            </div>
                        </div>
                        <div class="modal-footer">
                            <button type="button" class="btn btn-light" wire:click="closeAutoModal">Batal</button>
                            <button type="submit" class="btn btn-primary">Jalankan Pembagian</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    @endif
</div>
