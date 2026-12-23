<div>
    {{-- Page Header --}}
    <div class="card bg-info-subtle shadow-none position-relative overflow-hidden mb-4">
        <div class="card-body px-4 py-3">
            <div class="row align-items-center">
                <div class="col-9">
                    <h4 class="fw-semibold mb-8">Daftar Juri Penilaian</h4>
                    <nav aria-label="breadcrumb">
                        <ol class="breadcrumb">
                            <li class="breadcrumb-item"><a class="text-muted text-decoration-none" href="{{ route('dashboard') }}">Home</a></li>
                            <li class="breadcrumb-item active" aria-current="page">Manajemen Juri</li>
                        </ol>
                    </nav>
                </div>
                <div class="col-3 text-end mb-n5">
                    <img src="{{ asset('templates/assets/images/breadcrumb/ChatBc.png') }}" alt="" class="img-fluid mb-n4" style="max-height: 80px;" />
                </div>
            </div>
        </div>
    </div>

    {{-- Panel List Juri --}}
    <div class="card w-100 mb-4">
        <div class="card-body p-4">
            <div class="d-flex flex-wrap justify-content-between align-items-center gap-3 pb-3 mb-4 border-bottom">
                <div>
                    <h5 class="card-title fw-semibold mb-1">Daftar Juri</h5>
                    <p class="text-muted small mb-0">Kelola profil dewan juri, akses tablet penilaian, kartu akses, dan akses entry panitia.</p>
                </div>
                <div class="d-flex flex-wrap align-items-center gap-2">
                    @if($this->judges->isNotEmpty())
                        <a href="{{ route('eventner.judges.kartu-akses') }}" target="_blank"
                           class="btn btn-outline-secondary btn-sm fw-semibold"
                           title="Cetak kartu akses semua juri (2 lembar per juri)">
                            <i class="ti ti-id-badge-2 me-1"></i> Kartu Akses Semua Juri
                        </a>
                    @endif
                    <button type="button" class="btn btn-outline-primary btn-sm fw-semibold"
                            wire:click="openPanitiaModal"
                            title="Link + PIN untuk petugas yang mengetik nilai (bukan kartu juri)">
                        <i class="ti ti-keyboard me-1"></i> Akses Entry Panitia
                    </button>
                    <button type="button" class="btn btn-outline-primary btn-sm fw-semibold" wire:click="openExistingPicker">
                        <i class="ti ti-users-plus me-1"></i> Pilih Juri Terdaftar
                    </button>
                    <button type="button" class="btn btn-primary btn-sm fw-semibold" wire:click="openCreate">
                        <i class="ti ti-plus me-1"></i> Tambah Juri Baru
                    </button>
                </div>
            </div>

            @if($this->judges->isEmpty())
                <div class="text-center py-5">
                    <i class="ti ti-users-minus fs-10 text-muted d-block mb-3" aria-hidden="true"></i>
                    <h5 class="fw-semibold text-muted">Belum ada Juri</h5>
                    <p class="text-muted mb-3">Tambahkan profil juri baru atau pilih dari daftar juri yang sudah pernah terdaftar.</p>
                    <div class="d-flex flex-wrap justify-content-center gap-2">
                        <button type="button" class="btn btn-outline-primary btn-sm" wire:click="openExistingPicker">
                            <i class="ti ti-users-plus me-1"></i> Pilih Juri Terdaftar
                        </button>
                        <button type="button" class="btn btn-primary btn-sm" wire:click="openCreate">
                            <i class="ti ti-plus me-1"></i> Tambah Juri Baru
                        </button>
                    </div>
                </div>
            @else
                <div class="table-responsive">
                    <table class="table align-middle text-nowrap mb-0">
                        <thead class="table-light">
                            <tr>
                                <th class="border-bottom-0 ps-0"><h6 class="fw-semibold mb-0">Foto &amp; Data Juri</h6></th>
                                <th class="border-bottom-0"><h6 class="fw-semibold mb-0">Tugas Penilaian</h6></th>
                                <th class="border-bottom-0 text-end"><h6 class="fw-semibold mb-0">Aksi</h6></th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($this->judges as $judge)
                                <tr>
                                    <td class="ps-0">
                                        <div class="d-flex align-items-center">
                                            @if($judge->photo)
                                                <img src="{{ asset('storage/' . $judge->photo) }}"
                                                     alt="{{ $judge->name }}"
                                                     class="rounded-circle me-3 object-fit-cover"
                                                     style="width: 48px; height: 48px;">
                                            @else
                                                <div class="bg-primary-subtle text-primary rounded-circle d-flex align-items-center justify-content-center fw-semibold me-3"
                                                     style="width: 48px; height: 48px; font-size: 18px;">
                                                    {{ strtoupper(substr($judge->name, 0, 1)) }}
                                                </div>
                                            @endif
                                            <div>
                                                <h6 class="fw-semibold mb-1">{{ $judge->name }}</h6>
                                                <p class="mb-0 text-muted fs-2">{{ $judge->phone_number ?? '-' }}</p>
                                            </div>
                                        </div>
                                    </td>
                                    <td>
                                        @php $tugas = $this->assignmentsByJudge->get($judge->id, collect()); @endphp
                                        @if($tugas->isEmpty())
                                            <a href="{{ route('eventner.competition-categories.index') }}"
                                               class="badge bg-warning-subtle text-warning text-decoration-none">
                                                <i class="ti ti-arrow-right me-1"></i>Belum ada tugas, atur di Kategori Lomba
                                            </a>
                                        @else
                                            <button type="button" class="btn btn-sm btn-outline-success fw-semibold"
                                                    wire:click="openCategoriesModal({{ $judge->id }})">
                                                <i class="ti ti-users-group me-1"></i>
                                                {{ $tugas->sum(fn ($t) => $t['items']->count()) }} Penugasan
                                            </button>
                                        @endif
                                    </td>
                                    <td class="text-end">
                                        <button type="button" class="btn btn-sm btn-outline-secondary p-1 me-1" wire:click="openTabletModal({{ $judge->id }})" title="Akses Tablet Juri" aria-label="Akses Tablet Juri {{ $judge->name }}">
                                            <i class="ti ti-device-tablet fs-4"></i>
                                        </button>
                                        <a href="{{ route('eventner.judges.kartu-akses', $judge->id) }}" target="_blank"
                                           class="btn btn-sm btn-outline-secondary p-1 me-1"
                                           title="Unduh Kartu Akses Juri (identitas + QR)"
                                           aria-label="Unduh Kartu Akses {{ $judge->name }}">
                                            <i class="ti ti-id-badge-2 fs-4"></i>
                                        </a>
                                        <button type="button" class="btn btn-sm btn-outline-secondary p-1 me-1" wire:click="selectJudgeForPdf({{ $judge->id }})" title="Unduh Format Penilaian Juri" aria-label="Unduh Format Penilaian {{ $judge->name }}">
                                            <i class="ti ti-file-type-pdf fs-4"></i>
                                        </button>
                                        <button type="button" class="btn btn-sm btn-outline-primary p-1 me-1" wire:click="edit({{ $judge->id }})" title="Edit Juri" aria-label="Edit {{ $judge->name }}">
                                            <i class="ti ti-edit fs-4"></i>
                                        </button>
                                        <button type="button" class="btn btn-sm btn-outline-danger p-1" wire:click="delete({{ $judge->id }})" title="Hapus Juri" aria-label="Hapus {{ $judge->name }}" wire:confirm="Hapus Juri ini?">
                                            <i class="ti ti-trash fs-4"></i>
                                        </button>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @endif
        </div>
    </div>

    {{-- Modal Tugas Penilaian Juri --}}
    @if($selectedCategoriesJudgeId)
    @php $catJudge = $this->categoriesJudge; @endphp
    <div class="modal fade show d-block" tabindex="-1" style="display:block; background-color: rgba(0,0,0,.5); z-index: 1050;">
        <div class="modal-dialog modal-dialog-centered modal-dialog-scrollable">
            <div class="modal-content">
                <div class="modal-header border-bottom">
                    <h5 class="modal-title fw-semibold">
                        <i class="ti ti-users-group text-success me-1"></i> Tugas Penilaian Juri
                    </h5>
                    <button type="button" class="btn-close" wire:click="closeCategoriesModal" aria-label="Tutup"></button>
                </div>
                <div class="modal-body p-4">
                    <div class="alert alert-success border-0 bg-success-subtle text-success mb-3">
                        <i class="ti ti-user me-1"></i> Juri: <strong>{{ $catJudge?->name ?? '-' }}</strong>
                    </div>

                    @if($this->categoriesJudgeGrouped->isEmpty())
                        <p class="text-muted mb-0">
                            <i>Juri ini belum ditugaskan ke grup mana pun. Atur di halaman Tingkat Lomba, tab Grup &amp; Juri.</i>
                        </p>
                    @else
                        @foreach($this->categoriesJudgeGrouped as $group)
                            <div class="mb-3">
                                <div class="fw-semibold text-primary mb-2">
                                    <i class="ti ti-school me-1"></i> {{ $group['name'] }}
                                </div>
                                <div class="bg-body-tertiary p-3 rounded border">
                                    @foreach($group['items'] as $label)
                                        <div class="d-flex align-items-center gap-2 {{ !$loop->last ? 'mb-2' : '' }}">
                                            <i class="ti ti-check text-success"></i>
                                            <span class="fw-medium">{{ $label }}</span>
                                        </div>
                                    @endforeach
                                </div>
                            </div>
                        @endforeach
                    @endif
                </div>
                <div class="modal-footer justify-content-between">
                    <button type="button" class="btn btn-outline-primary"
                            wire:click="edit({{ $selectedCategoriesJudgeId }})">
                        <i class="ti ti-edit me-1"></i> Ubah Tugas
                    </button>
                    <button type="button" class="btn btn-light" wire:click="closeCategoriesModal">Tutup</button>
                </div>
            </div>
        </div>
    </div>
    @endif

    {{-- Modal Akses Tablet Juri (QR + link) --}}
    @if($selectedTabletJudgeId)
    @php $tablet = $this->tabletQr; @endphp
    <div class="modal fade show d-block" tabindex="-1" style="display:block; background-color: rgba(0,0,0,.5); z-index: 1050;">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-header border-bottom">
                    <h5 class="modal-title fw-semibold">
                        <i class="ti ti-device-tablet text-primary me-1"></i> Akses Tablet Juri
                    </h5>
                    <button type="button" class="btn-close" wire:click="closeTabletModal" aria-label="Tutup"></button>
                </div>
                <div class="modal-body p-4 text-center">
                    <div class="alert alert-primary border-0 bg-primary-subtle text-primary mb-3 text-start">
                        <i class="ti ti-user me-1"></i> Juri: <strong>{{ $tablet['judge']->name ?? '-' }}</strong>
                    </div>

                    @if($tablet['image'])
                        <img src="{{ $tablet['image'] }}" alt="QR akses tablet juri"
                             class="img-fluid border rounded-3 mb-3" style="max-width: 240px;">
                    @else
                        <div class="alert alert-warning border-0 mb-3 bg-warning-subtle text-warning">
                            QR gagal dibuat. Pakai link di bawah.
                        </div>
                    @endif

                    <label for="tablet-access-url" class="form-label fw-semibold text-start d-block mb-1">Link tablet (buka di tablet juri)</label>
                    <div class="input-group mb-3">
                        <input type="text" id="tablet-access-url" class="form-control" readonly value="{{ $tablet['url'] }}"
                               onclick="this.select()">
                        <a href="{{ $tablet['url'] }}" target="_blank" class="btn btn-outline-primary">
                            <i class="ti ti-external-link me-1"></i> Buka
                        </a>
                    </div>

                    <div class="bg-body-tertiary border rounded p-3 text-start mb-0">
                        <p class="fs-3 mb-1">
                            <i class="ti ti-info-circle me-1"></i>
                            Buka link ini di tablet juri, lalu simpan sebagai bookmark. Satu tablet untuk satu juri.
                        </p>
                        <p class="fs-3 mb-0 text-danger">
                            <i class="ti ti-alert-triangle me-1"></i>
                            Jangan bagikan link ini karena siapa pun yang punya link bisa mengisi nilai.
                        </p>
                    </div>
                </div>
                <div class="modal-footer justify-content-between">
                    <button type="button" class="btn btn-outline-danger"
                            wire:click="regenerateAccessToken({{ $selectedTabletJudgeId }})"
                            wire:confirm="Ganti token? Link dan QR lama tidak akan berlaku lagi.">
                        <i class="ti ti-refresh me-1"></i> Ganti Token
                    </button>
                    <button type="button" class="btn btn-light" wire:click="closeTabletModal">Tutup</button>
                </div>
            </div>
        </div>
    </div>
    @endif

    {{-- Modal Akses Entry Panitia (link + PIN) --}}
    @if($showPanitiaModal)
    @php
        $panitia = $this->panitiaEventner;
        $batasPanitia = $panitia->judgeAccessExpiresAt();
        $panitiaKedaluwarsa = $batasPanitia && now()->gt($batasPanitia);
    @endphp
    <div class="modal fade show d-block" tabindex="-1" style="display:block; background-color: rgba(0,0,0,.5); z-index: 1050;">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-header border-bottom">
                    <h5 class="modal-title fw-semibold">
                        <i class="ti ti-keyboard text-primary me-1"></i> Akses Entry Nilai Panitia
                    </h5>
                    <button type="button" class="btn-close" wire:click="closePanitiaModal" aria-label="Tutup"></button>
                </div>
                <div class="modal-body p-4">
                    @if($panitia->panitia_token)
                        @if($panitiaKedaluwarsa)
                            <div class="alert alert-danger border-0 mb-3 bg-danger-subtle text-danger">
                                <p class="fw-semibold mb-1">
                                    <i class="ti ti-alert-triangle me-1"></i>
                                    Link ini tidak bisa dibuka (404).
                                </p>
                                <p class="fs-3 mb-0">
                                    Masa berlaku akses berakhir
                                    <strong>{{ $batasPanitia->translatedFormat('d F Y') }}</strong>, dan tanggal itu sudah
                                    lewat. Halaman entry menolak link kedaluwarsa (sama seperti tablet juri).
                                    Perbarui tanggal event di pengaturan event bila lomba masih berjalan.
                                </p>
                            </div>
                        @endif

                        <label for="panitia-entry-url" class="form-label fw-semibold mb-1">Link entry (buka di laptop/HP petugas)</label>
                        <div class="input-group mb-3">
                            <input type="text" id="panitia-entry-url" class="form-control" readonly
                                   value="{{ $panitia->panitiaEntryUrl() }}" onclick="this.select()">
                            <button type="button" class="btn btn-outline-primary"
                                    onclick="navigator.clipboard.writeText(this.previousElementSibling.value).then(() => window.beToast('Link disalin.','success'))">
                                <i class="ti ti-copy me-1"></i> Salin
                            </button>
                            <a href="{{ $panitia->panitiaEntryUrl() }}" target="_blank" class="btn btn-outline-primary">
                                <i class="ti ti-external-link me-1"></i> Buka
                            </a>
                        </div>

                        <p class="form-label fw-semibold mb-1">PIN entry</p>
                        <div class="d-flex align-items-center gap-2 mb-3">
                            <span class="badge bg-primary-subtle text-primary fw-semibold"
                                  style="font-size: 1.75rem; letter-spacing: .35rem;">{{ $panitia->panitia_pin }}</span>
                            <button type="button" class="btn btn-outline-secondary btn-sm"
                                    onclick="navigator.clipboard.writeText('{{ $panitia->panitia_pin }}').then(() => window.beToast('PIN disalin.','success'))">
                                <i class="ti ti-copy me-1"></i> Salin PIN
                            </button>
                        </div>

                        <div class="bg-body-tertiary border rounded p-3 mb-0">
                            <p class="fs-3 mb-1">
                                <i class="ti ti-info-circle me-1"></i>
                                Halaman ini untuk <strong>petugas yang mengetik nilai dari lembar juri</strong>, bukan
                                kartu akses juri. Juri tetap memakai tabletnya sendiri.
                            </p>
                            <p class="fs-3 mb-0 text-danger">
                                <i class="ti ti-alert-triangle me-1"></i>
                                Link sudah memuat token event; PIN adalah lapis kedua. Jangan tempel keduanya di tempat
                                yang bisa dibaca peserta.
                            </p>
                        </div>

                        <a href="{{ route('eventner.judges.kartu-panitia') }}" target="_blank"
                           class="btn btn-outline-primary w-100 mt-3">
                            <i class="ti ti-file-type-pdf me-1"></i> Unduh Kartu Akses (PDF + QR)
                        </a>
                    @else
                        <p class="text-muted mb-0">
                            Belum ada akses entry panitia untuk event ini. Buat satu link + PIN, lalu bagikan ke petugas
                            yang akan mengetik nilai.
                        </p>
                    @endif
                </div>
                <div class="modal-footer justify-content-between">
                    <div class="d-flex gap-2">
                        @if($panitia->panitia_token)
                            <button type="button" class="btn btn-outline-danger"
                                    wire:click="regeneratePanitiaAccess"
                                    wire:confirm="Ganti link dan PIN? Yang lama tidak akan berlaku lagi, dan petugas yang sedang membuka halaman akan diminta PIN baru.">
                                <i class="ti ti-refresh me-1"></i> Ganti Link &amp; PIN
                            </button>
                            <button type="button" class="btn btn-outline-danger"
                                    wire:click="revokePanitiaAccess"
                                    wire:confirm="Cabut akses entry panitia? Link lama langsung mati.">
                                <i class="ti ti-ban me-1"></i> Cabut
                            </button>
                        @else
                            <button type="button" class="btn btn-primary" wire:click="generatePanitiaAccess">
                                <i class="ti ti-plus me-1"></i> Buat Akses
                            </button>
                        @endif
                    </div>
                    <button type="button" class="btn btn-light" wire:click="closePanitiaModal">Tutup</button>
                </div>
            </div>
        </div>
    </div>
    @endif

    {{-- Modal Pilih Tingkat untuk Unduh Format PDF Juri --}}
    @if($selectedJudgeId)
    <div class="modal fade show d-block" tabindex="-1" style="display:block; background-color: rgba(0,0,0,.5); z-index: 1050;">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-header border-bottom">
                    <h5 class="modal-title fw-semibold">
                        <i class="ti ti-file-type-pdf text-danger me-1"></i> Unduh Format Penilaian Juri
                    </h5>
                    <button type="button" class="btn-close" wire:click="cancelPdfFilter" aria-label="Tutup"></button>
                </div>
                <div class="modal-body p-4">
                    @php $pdfJudge = $this->judges->firstWhere('id', $selectedJudgeId); @endphp
                    <div class="alert alert-danger border-0 bg-danger-subtle text-danger mb-3">
                        <i class="ti ti-user me-1"></i> Juri: <strong>{{ $pdfJudge?->name }}</strong>
                    </div>
                    <div class="mb-0">
                        <label for="pdf-judge-level" class="form-label fw-semibold">Pilih Tingkat Lomba</label>
                        <select id="pdf-judge-level" class="form-select" wire:model.live="selectedJudgePdfLevel">
                            <option value="">- Semua Tingkat -</option>
                            @foreach($this->judgePdfLevels as $level)
                                <option value="{{ $level['id'] }}">{{ $level['full_name'] }}</option>
                            @endforeach
                        </select>
                        <div class="form-text">PDF hanya memuat kategori penilaian juri pada tingkat terpilih.</div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-light" wire:click="cancelPdfFilter">
                        <i class="ti ti-x me-1"></i> Batal
                    </button>
                    <a href="{{ route('eventner.judges.format-pdf', ['judge' => $selectedJudgeId, 'competitionCategoryId' => $selectedJudgePdfLevel]) }}"
                       target="_blank" class="btn btn-danger">
                        <i class="ti ti-file-type-pdf me-1"></i> Unduh PDF
                    </a>
                </div>
            </div>
        </div>
    </div>
    @endif

    {{-- Modal Tambah/Edit Juri (Bootstrap, selalu dirender) --}}
    <div class="modal fade" id="judgeModal" tabindex="-1" aria-hidden="true" wire:ignore.self>
        <div class="modal-dialog modal-lg modal-dialog-centered modal-dialog-scrollable">
            <div class="modal-content">
                <div class="modal-header border-bottom">
                    <h5 class="modal-title fw-semibold">
                        <i class="ti ti-user text-primary me-1"></i>{{ $isEditMode ? 'Edit Data Juri' : 'Tambah Juri' }}
                    </h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
                </div>

                @if(!$isEditMode)
                    <div class="px-4 pt-3 border-bottom">
                        <ul class="nav nav-tabs ev-settings-tabs border-0" role="tablist">
                            <li class="nav-item" role="presentation">
                                <button type="button"
                                    class="nav-link {{ $modalTab === 'existing' ? 'active' : '' }}"
                                    wire:click="$set('modalTab', 'existing')"
                                    role="tab"
                                    aria-selected="{{ $modalTab === 'existing' ? 'true' : 'false' }}">
                                    <i class="ti ti-users-plus"></i>
                                    <span>Pilih dari Juri Terdaftar</span>
                                </button>
                            </li>
                            <li class="nav-item" role="presentation">
                                <button type="button"
                                    class="nav-link {{ $modalTab === 'new' ? 'active' : '' }}"
                                    wire:click="$set('modalTab', 'new')"
                                    role="tab"
                                    aria-selected="{{ $modalTab === 'new' ? 'true' : 'false' }}">
                                    <i class="ti ti-user-plus"></i>
                                    <span>Tambah Juri Baru</span>
                                </button>
                            </li>
                        </ul>
                    </div>
                @endif

                @if(!$isEditMode && $modalTab === 'existing')
                    <div class="modal-body p-4">
                        <div class="mb-3">
                            <label for="existing-judge-search" class="form-label fw-semibold">Cari Juri yang Sudah Ada</label>
                            <div class="input-group">
                                <span class="input-group-text"><i class="ti ti-search" aria-hidden="true"></i></span>
                                <input type="text" id="existing-judge-search" class="form-control"
                                    wire:model.live.debounce.250ms="existingSearch"
                                    placeholder="Ketik nama juri...">
                                @if($existingSearch !== '')
                                    <button type="button" class="btn btn-outline-secondary" wire:click="$set('existingSearch', '')" aria-label="Hapus pencarian">
                                        <i class="ti ti-x" aria-hidden="true"></i>
                                    </button>
                                @endif
                            </div>
                            <div class="form-text">Foto dan data juri akan disalin ke event ini dengan token akses tablet baru.</div>
                        </div>

                        @if($this->existingJudges->isEmpty())
                            <div class="text-center py-4 border rounded bg-body-tertiary">
                                <i class="ti ti-user-search fs-9 text-muted d-block mb-2" aria-hidden="true"></i>
                                <p class="text-muted small mb-3">
                                    @if(trim($existingSearch) !== '')
                                        Juri dengan nama <strong>{{ $existingSearch }}</strong> belum ditemukan.
                                    @else
                                        Belum ada juri lain yang tersedia untuk ditambahkan.
                                    @endif
                                </p>
                                <button type="button" class="btn btn-primary btn-sm" wire:click="switchToCreateFromSearch">
                                    <i class="ti ti-user-plus me-1"></i>
                                    {{ trim($existingSearch) !== '' ? 'Tambah "' . trim($existingSearch) . '" sebagai Juri Baru' : 'Tambah Juri Baru' }}
                                </button>
                            </div>
                        @else
                            <div class="list-group" style="max-height: 360px; overflow-y: auto;">
                                @foreach($this->existingJudges as $ej)
                                    <div wire:key="existing-judge-{{ $ej['id'] }}"
                                         class="list-group-item d-flex align-items-center justify-content-between gap-3 py-2.5">
                                        <label class="d-flex align-items-center gap-3 mb-0 flex-grow-1 min-w-0" style="cursor: pointer;">
                                            <input type="checkbox" class="form-check-input mt-0 flex-shrink-0"
                                                value="{{ $ej['id'] }}"
                                                wire:model.live="selectedExistingIds">
                                            @if($ej['photo'])
                                                <img src="{{ asset('storage/' . $ej['photo']) }}"
                                                     alt="{{ $ej['name'] }}"
                                                     class="rounded-circle object-fit-cover flex-shrink-0"
                                                     style="width: 40px; height: 40px;">
                                            @else
                                                <div class="bg-primary-subtle text-primary rounded-circle d-flex align-items-center justify-content-center fw-semibold flex-shrink-0"
                                                     style="width: 40px; height: 40px; font-size: 15px;">
                                                    {{ strtoupper(substr($ej['name'], 0, 1)) }}
                                                </div>
                                            @endif
                                            <div class="min-w-0">
                                                <div class="fw-semibold text-truncate">{{ $ej['name'] }}</div>
                                                <div class="text-muted small text-truncate">
                                                    @if($ej['last_event'])
                                                        {{ $ej['last_event'] }}
                                                        @if($ej['event_count'] > 1)
                                                            <span>(+{{ $ej['event_count'] - 1 }} event lain)</span>
                                                        @endif
                                                    @else
                                                        Juri terdaftar
                                                    @endif
                                                </div>
                                            </div>
                                        </label>
                                        <button type="button"
                                            class="btn btn-sm btn-outline-primary flex-shrink-0"
                                            wire:click="addExistingJudge({{ $ej['id'] }})"
                                            wire:loading.attr="disabled"
                                            wire:target="addExistingJudge({{ $ej['id'] }})">
                                            <i class="ti ti-plus me-1"></i> Tambah
                                        </button>
                                    </div>
                                @endforeach
                            </div>
                        @endif
                    </div>
                    <div class="modal-footer justify-content-between">
                        <span class="small text-muted">
                            @if(count($selectedExistingIds) > 0)
                                <strong>{{ count($selectedExistingIds) }}</strong> juri dipilih
                            @else
                                Centang beberapa juri atau klik Tambah langsung.
                            @endif
                        </span>
                        <div class="d-flex gap-2">
                            <button type="button" class="btn btn-light" data-bs-dismiss="modal">Tutup</button>
                            @if(count($selectedExistingIds) > 0)
                                <button type="button" class="btn btn-primary" wire:click="addSelectedExistingJudges" wire:loading.attr="disabled" wire:target="addSelectedExistingJudges">
                                    <span wire:loading.remove wire:target="addSelectedExistingJudges">
                                        <i class="ti ti-check me-1"></i> Tambahkan Terpilih ({{ count($selectedExistingIds) }})
                                    </span>
                                    <span wire:loading wire:target="addSelectedExistingJudges">
                                        <span class="spinner-border spinner-border-sm me-1" role="status" aria-hidden="true"></span> Menambahkan...
                                    </span>
                                </button>
                            @endif
                        </div>
                    </div>
                @else
                    <form wire:submit="save">
                        <div class="modal-body p-4">
                            {{-- Foto Profile --}}
                            <div class="mb-3">
                                <label for="judge-photo" class="form-label fw-semibold">Foto Profil</label>
                                <div class="text-center mb-2">
                                    @if ($photo && $photo->isPreviewable())
                                        <img src="{{ $photo->temporaryUrl() }}" alt="Preview" class="rounded-circle object-fit-cover" style="width: 80px; height: 80px;">
                                    @elseif($currentPhotoPath)
                                        <img src="{{ asset('storage/' . $currentPhotoPath) }}" alt="Current" class="rounded-circle object-fit-cover" style="width: 80px; height: 80px;">
                                    @else
                                        <div class="bg-body-tertiary border rounded-circle d-flex align-items-center justify-content-center mx-auto" style="width: 80px; height: 80px;">
                                            <i class="ti ti-user text-muted" style="font-size: 32px;"></i>
                                        </div>
                                    @endif
                                </div>
                                <input type="file" id="judge-photo" class="form-control @error('photo') is-invalid @enderror" wire:model="photo" accept="image/*">
                                @error('photo') <div class="invalid-feedback">{{ $message }}</div> @enderror
                                <div class="form-text">Format: JPG, PNG. Maks 2MB.</div>
                            </div>

                            <div class="mb-3">
                                <label for="judge-name" class="form-label fw-semibold">Nama Lengkap <span class="text-danger">*</span></label>
                                <input type="text" id="judge-name" class="form-control @error('name') is-invalid @enderror" wire:model="name" placeholder="Misal: H. Ahmad Dahlan, S.Pd." required>
                                @error('name') <div class="invalid-feedback">{{ $message }}</div> @enderror
                            </div>
                            <div class="mb-0">
                                <label for="judge-phone" class="form-label fw-semibold">No. Telepon <span class="text-muted fw-normal">(Opsional)</span></label>
                                <input type="text" id="judge-phone" class="form-control @error('phone_number') is-invalid @enderror" wire:model="phone_number" placeholder="Misal: 08123456789">
                                @error('phone_number') <div class="invalid-feedback">{{ $message }}</div> @enderror
                            </div>
                        </div>
                        <div class="modal-footer">
                            <button type="button" class="btn btn-light" data-bs-dismiss="modal">Batal</button>
                            <button type="submit" class="btn btn-primary" wire:loading.attr="disabled" wire:target="save">
                                <span wire:loading.remove wire:target="save">
                                    <i class="ti ti-{{ $isEditMode ? 'device-floppy' : 'plus' }} me-1"></i> {{ $isEditMode ? 'Simpan' : 'Tambahkan' }}
                                </span>
                                <span wire:loading wire:target="save">
                                    <span class="spinner-border spinner-border-sm me-1" role="status" aria-hidden="true"></span> Menyimpan...
                                </span>
                            </button>
                        </div>
                    </form>
                @endif
            </div>
        </div>
    </div>
</div>

<script>
document.addEventListener('livewire:init', () => {
    window.addEventListener('open-judge-modal', () => {
        const el = document.getElementById('judgeModal');
        if (el && window.bootstrap) bootstrap.Modal.getOrCreateInstance(el).show();
    });
    window.addEventListener('close-judge-modal', () => {
        const el = document.getElementById('judgeModal');
        if (el && window.bootstrap) bootstrap.Modal.getOrCreateInstance(el).hide();
    });
});
</script>
