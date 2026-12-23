<div>
    <div class="card bg-info-subtle shadow-none position-relative overflow-hidden mb-4">
        <div class="card-body px-4 py-3">
            <div class="row align-items-center">
                <div class="col-9">
                    <h4 class="fw-semibold mb-8">Daftar Rekapitulasi Peserta</h4>
                    <nav aria-label="breadcrumb">
                        <ol class="breadcrumb">
                            <li class="breadcrumb-item"><a class="text-muted text-decoration-none" href="{{ route('dashboard') }}">Home</a></li>
                            <li class="breadcrumb-item active" aria-current="page">Peserta</li>
                        </ol>
                    </nav>
                </div>
                <div class="col-3 text-end mb-n5">
                    <img src="{{ asset('templates/assets/images/breadcrumb/ChatBc.png') }}" alt="" class="img-fluid mb-n4" style="max-height: 80px;" />
                </div>
            </div>
        </div>
    </div>

    {{-- ===== SUMMARY STATS CARDS ===== --}}
    <div class="row g-3 mb-4">
        <div class="col-lg-3 col-sm-6">
            <div class="card w-100 mb-0">
                <div class="card-body p-3 d-flex align-items-center gap-3">
                    <span class="rounded-2 d-flex align-items-center justify-content-center bg-primary-subtle text-primary" style="width:44px;height:44px;">
                        <i class="ti ti-school fs-6"></i>
                    </span>
                    <div>
                        <h5 class="mb-0 fw-semibold fs-5">{{ $summary['total_registrations'] }}</h5>
                        <span class="text-muted small">Total Kontingen</span>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-lg-3 col-sm-6">
            <div class="card w-100 mb-0">
                <div class="card-body p-3 d-flex align-items-center gap-3">
                    <span class="rounded-2 d-flex align-items-center justify-content-center bg-info-subtle text-info" style="width:44px;height:44px;">
                        <i class="ti ti-users fs-6"></i>
                    </span>
                    <div>
                        <h5 class="mb-0 fw-semibold fs-5">{{ $summary['total_anggota'] }}</h5>
                        <span class="text-muted small">Total Anggota</span>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-lg-3 col-sm-6">
            <div class="card w-100 mb-0">
                <div class="card-body p-3 d-flex align-items-center gap-3">
                    <span class="rounded-2 d-flex align-items-center justify-content-center bg-warning-subtle text-warning" style="width:44px;height:44px;">
                        <i class="ti ti-clock fs-6"></i>
                    </span>
                    <div>
                        <h5 class="mb-0 fw-semibold fs-5">{{ $summary['booking'] }}</h5>
                        <span class="text-muted small">Booking</span>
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
                        <h5 class="mb-0 fw-semibold fs-5">{{ $summary['verified'] }}</h5>
                        <span class="text-muted small">Terverifikasi</span>
                    </div>
                </div>
            </div>
        </div>
    </div>

    @if($parentRegistrationsCount > 0)
        <div class="alert alert-warning border-0 bg-warning-subtle d-flex flex-wrap justify-content-between align-items-center gap-3 mb-4" role="alert">
            <div class="d-flex align-items-start gap-3">
                <span class="rounded-2 d-flex align-items-center justify-content-center bg-warning text-white flex-shrink-0" style="width:40px;height:40px;">
                    <i class="ti ti-alert-triangle fs-5"></i>
                </span>
                <div>
                    <h6 class="fw-semibold mb-1 text-dark">
                        {{ $parentRegistrationsCount }} pendaftar masih berada di Kategori Induk
                    </h6>
                    <p class="mb-0 small text-body-secondary">
                        Peserta ini terdaftar sebelum tingkat (sub-kategori) dibuat, sehingga belum tampil di daftar kategori di bawah. Pindahkan ke tingkat yang sesuai agar bisa dikelola.
                    </p>
                </div>
            </div>
            <button type="button" wire:click="openMigrateParentModal" class="btn btn-warning fw-semibold text-dark d-flex align-items-center gap-2">
                <i class="ti ti-arrows-transfer-up"></i> Pindahkan ke Tingkat
            </button>
        </div>
    @endif

    <div class="card w-100 mb-4">
        <div class="card-body p-4">
            <div class="d-flex flex-wrap justify-content-between align-items-center gap-3 mb-4">
                <div>
                    <h5 class="card-title fw-semibold mb-1">Kelola Sekolah Pendaftar</h5>
                    <p class="text-muted small mb-0">Pantau kontingen, verifikasi berkas, dan kelola pembagian grup peserta.</p>
                </div>
                <div class="d-flex align-items-center gap-2 flex-wrap">
                    <livewire:eventner.participant.import :activeTab="$activeTab" />
                    @if($this->groups->isNotEmpty())
                        <button wire:click="openGroupModal" class="btn btn-outline-primary d-flex align-items-center gap-2"
                            title="Bagi peserta tingkat ini ke dalam grup penilaian">
                            <i class="ti ti-users-group"></i> Bagi Grup
                        </button>
                    @endif
                    <button wire:click="openModal('{{ $activeTab }}')" class="btn btn-primary d-flex align-items-center gap-2">
                        <i class="ti ti-plus"></i> Tambah Pendaftar
                    </button>
                </div>
            </div>

            <!-- Kategori Select + Pencarian -->
            <div class="d-flex justify-content-between align-items-center mb-4 flex-wrap gap-2">
                <div class="input-group" style="max-width: 380px;">
                    <span class="input-group-text bg-primary text-white"><i class="ti ti-category"></i></span>
                    <select class="form-select" wire:model.live="activeTab" aria-label="Pilih kategori lomba">
                        @forelse ($categories as $category)
                            @php $tabLabel = !empty($category['parent']) ? $category['parent']['name'] . ' - ' . $category['name'] : $category['name']; @endphp
                            <option value="{{ $category['id'] }}">{{ $tabLabel }}</option>
                        @empty
                            <option value="">Belum ada Kategori Lomba</option>
                        @endforelse
                    </select>
                </div>
                <div class="d-flex gap-2 align-items-center flex-wrap">
                    <div class="input-group" style="width: 260px;">
                        <span class="input-group-text"><i class="ti ti-search"></i></span>
                        <input type="text" class="form-control" placeholder="Cari sekolah / NPSN / pelatih..." wire:model.live.debounce.300ms="search" aria-label="Cari sekolah, NPSN, atau pelatih">
                        @if($search !== '')
                            <button class="btn btn-outline-secondary" type="button" wire:click="$set('search', '')" title="Hapus pencarian" aria-label="Hapus pencarian">
                                <i class="ti ti-x"></i>
                            </button>
                        @endif
                    </div>
                    <div class="input-group" style="width: 210px;">
                        <span class="input-group-text bg-warning-subtle text-warning"><i class="ti ti-filter"></i></span>
                        <select class="form-select" wire:model.live="statusFilter" title="Filter status" aria-label="Filter status">
                            <option value="all">Semua Status</option>
                            <option value="draft">Draft (Belum Final)</option>
                            <option value="finalized">Finalized</option>
                            <option value="booking">Booking</option>
                            <option value="menunggu">Menunggu Verifikasi</option>
                            <option value="terverifikasi">Terverifikasi</option>
                            <option value="ditolak">Ditolak</option>
                        </select>
                    </div>
                    <a href="{{ route('eventner.participants.qr-batch', ['category_id' => $activeTab]) }}" target="_blank" class="btn btn-sm btn-outline-secondary d-flex align-items-center gap-1" title="Cetak QR Semua Peserta">
                        <i class="ti ti-qrcode fs-4"></i> QR
                    </a>
                    {{-- Daftar ulang: satu halaman per kategori lomba, berisi kolom
                         tanda tangan untuk diisi tangan di meja panitia. --}}
                    <div class="dropdown">
                        <button type="button" class="btn btn-sm btn-outline-secondary dropdown-toggle d-flex align-items-center gap-1"
                                data-bs-toggle="dropdown" aria-expanded="false" title="Unduh Format Daftar Ulang Peserta">
                            <i class="ti ti-clipboard-check fs-4"></i> Daftar Ulang
                        </button>
                        <ul class="dropdown-menu dropdown-menu-end">
                            <li>
                                <a href="{{ route('eventner.participants.daftar-ulang', ['category_id' => $activeTab]) }}"
                                   target="_blank" class="dropdown-item">
                                    <i class="ti ti-file-type-pdf me-1"></i>
                                    Kategori Ini
                                    <span class="d-block fs-2 text-muted ms-4">Halaman khusus kategori yang sedang dibuka</span>
                                </a>
                            </li>
                            <li>
                                <a href="{{ route('eventner.participants.daftar-ulang') }}"
                                   target="_blank" class="dropdown-item">
                                    <i class="ti ti-files me-1"></i>
                                    Semua Kategori
                                    <span class="d-block fs-2 text-muted ms-4">Satu halaman per kategori lomba</span>
                                </a>
                            </li>
                        </ul>
                    </div>
                    {{-- Data sekolah: rekap & kartu berorientasi SEKOLAH, bukan
                         pendaftar. Tidak ikut tab aktif — sekolah yang mendaftar
                         di kategori lain jangan hilang dari rekap. --}}
                    <div class="dropdown">
                        <button type="button" class="btn btn-sm btn-outline-secondary dropdown-toggle d-flex align-items-center gap-1"
                                data-bs-toggle="dropdown" aria-expanded="false" title="Unduh Data Sekolah & Kartu Magic Link">
                            <i class="ti ti-building-community fs-4"></i> Data Sekolah
                        </button>
                        <ul class="dropdown-menu dropdown-menu-end">
                            <li>
                                <a href="{{ route('eventner.participants.data-sekolah') }}"
                                   target="_blank" class="dropdown-item">
                                    <i class="ti ti-file-type-pdf me-1"></i>
                                    Rekap Sekolah per Kategori
                                    <span class="d-block fs-2 text-muted ms-4">Satu tabel per kategori lomba, lengkap dengan tautan portalnya</span>
                                </a>
                            </li>
                            <li>
                                <a href="{{ route('eventner.participants.kartu-sekolah') }}"
                                   target="_blank" class="dropdown-item">
                                    <i class="ti ti-qrcode me-1"></i>
                                    Kartu Magic Link per Sekolah
                                    <span class="d-block fs-2 text-muted ms-4">Satu PDF per sekolah dalam arsip ZIP, siap dikirim ke peserta</span>
                                </a>
                            </li>
                        </ul>
                    </div>
                    <span class="badge bg-secondary-subtle text-secondary d-flex align-items-center px-3 py-2">{{ $registrations->count() }} peserta</span>
                </div>
            </div>

            <!-- Tab Content -->
            <div class="tab-content">
                <div class="tab-pane active" role="tabpanel">
                    @if($registrations->count() > 0)
                    <div class="table-responsive">
                        <table class="table text-nowrap align-middle mb-0">
                            <thead class="table-light">
                                <tr>
                                    <th class="border-bottom-0"><h6 class="fw-semibold mb-0">#</h6></th>
                                    <th class="border-bottom-0"><h6 class="fw-semibold mb-0">Sekolah</h6></th>
                                    <th class="border-bottom-0"><h6 class="fw-semibold mb-0">Pelatih / Kontak</h6></th>
                                    <th class="border-bottom-0"><h6 class="fw-semibold mb-0">Status</h6></th>
                                    <th class="border-bottom-0"><h6 class="fw-semibold mb-0">Data</h6></th>
                                    <th class="border-bottom-0 text-center"><h6 class="fw-semibold mb-0">Aksi</h6></th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($registrations as $idx => $reg)
                                    <tr>
                                        <td>{{ $idx + 1 }}</td>
                                        <td>
                                            <h6 class="fw-semibold mb-1 {{ !$reg->is_active ? 'text-muted text-decoration-line-through' : '' }}">
                                                {{ $reg->display_name }}
                                                @if(!$reg->is_active)
                                                    <span class="badge bg-secondary-subtle text-secondary ms-1" style="font-size: 10px;">Nonaktif</span>
                                                @endif
                                            </h6>
                                            <span class="fw-normal text-muted">NPSN: {{ $reg->npsn }}</span>
                                        </td>
                                        <td>
                                            <p class="mb-0 fw-normal">{{ $reg->nama_pelatih }}</p>
                                            <span class="badge bg-success-subtle text-success mt-1"><i class="ti ti-phone"></i> {{ $reg->no_hp }}</span>
                                        </td>
                                        <td>
                                            @if($reg->status_berkas === 'booking')
                                                <span class="badge bg-secondary-subtle text-secondary fw-semibold"><i class="ti ti-clock me-1"></i>Booking</span>
                                            @elseif($reg->status_berkas === 'confirmed' || $reg->status_berkas === 'Menunggu')
                                                <span class="badge bg-warning-subtle text-warning fw-semibold">Menunggu Verifikasi</span>
                                            @elseif($reg->status_berkas === 'Terverifikasi')
                                                @if($reg->verification_method === 'hardcopy')
                                                    <span class="badge bg-success-subtle text-success fw-semibold" title="Diverifikasi via berkas fisik di meja panitia"><i class="ti ti-file-check me-1"></i>Terverifikasi (Hardcopy)</span>
                                                @else
                                                    <span class="badge bg-success-subtle text-success fw-semibold">Terverifikasi</span>
                                                @endif
                                            @elseif($reg->status_berkas === 'dibatalkan')
                                                <span class="badge bg-secondary-subtle text-secondary fw-semibold">Dibatalkan</span>
                                            @elseif($reg->status_berkas === 'Ditolak')
                                                <span class="badge bg-danger-subtle text-danger fw-semibold">Ditolak</span>
                                            @else
                                                <span class="badge bg-secondary-subtle text-secondary fw-semibold">{{ $reg->status_berkas }}</span>
                                            @endif
                                        </td>
                                        <td>
                                            <div class="d-flex flex-column gap-1">
                                                <span class="badge bg-info-subtle text-info">
                                                    {{ $reg->danton_nama ? '1 Danton' : '0 Danton' }} + {{ $reg->participants->count() }} Anggota
                                                </span>
                                                @if($reg->is_finalized)
                                                    <span class="badge bg-primary-subtle text-primary"><i class="ti ti-lock"></i> Finalized</span>
                                                @else
                                                    <span class="badge bg-secondary-subtle text-secondary">Draft</span>
                                                @endif
                                            </div>
                                        </td>
                                        <td class="text-center">
                                            <div class="d-flex justify-content-center align-items-center gap-1">
                                                {{-- Aksi Utama: Verifikasi --}}
                                                <button wire:click="openVerifyModal({{ $reg->id }})" class="btn btn-sm btn-info text-white" title="Verifikasi Data & Berkas">
                                                    <i class="ti ti-checklist fs-4"></i> Verifikasi
                                                </button>

                                                {{-- Aksi Lain: Dropdown --}}
                                                <div class="dropdown">
                                                    <button type="button" class="btn btn-sm btn-outline-secondary dropdown-toggle d-flex align-items-center gap-1" data-bs-toggle="dropdown" aria-expanded="false" aria-label="Aksi lainnya">
                                                        <i class="ti ti-dots fs-4"></i>
                                                    </button>
                                                    <ul class="dropdown-menu dropdown-menu-end">
                                                        @if($reg->status_berkas === 'Terverifikasi')
                                                            <li>
                                                                <a href="{{ route('eventner.participants.pdf', $reg->id) }}" target="_blank" class="dropdown-item">
                                                                    <i class="ti ti-download me-2"></i>Formulir PDF
                                                                </a>
                                                            </li>
                                                        @endif
                                                        {{-- Kuitansi terbit begitu ADA uang masuk, bukan hanya saat
                                                             lunas: peserta yang baru menyetor DP berhak atas kuitansi
                                                             uang muka. Gerbangnya sama dengan downloadInvoice(). --}}
                                                        @if($reg->jumlahDibayar() > 0)
                                                            <li>
                                                                <a href="{{ route('eventner.participants.invoice', $reg->id) }}" target="_blank" class="dropdown-item">
                                                                    <i class="ti ti-receipt me-2"></i>{{ $reg->sisaTagihan() > 0 ? 'Kuitansi DP' : 'Invoice' }}
                                                                </a>
                                                            </li>
                                                        @endif
                                                        @if(($swapCandidateIds[$reg->id] ?? false))
                                                            <li>
                                                                <button type="button" class="dropdown-item" wire:click="openSwapModal({{ $reg->id }})">
                                                                    <i class="ti ti-arrows-exchange me-2"></i>Tukar Data Pasukan
                                                                </button>
                                                            </li>
                                                        @endif
                                                        <li>
                                                            <a href="{{ route('eventner.participants.qr', $reg->id) }}" target="_blank" class="dropdown-item">
                                                                <i class="ti ti-qrcode me-2"></i>Cetak QR
                                                            </a>
                                                        </li>
                                                        <li>
                                                            <button type="button" class="dropdown-item" onclick="navigator.clipboard.writeText('{{ url('/reg/' . $reg->magic_token) }}'); alert('Magic Link berhasil disalin!\n\n{{ url('/reg/' . $reg->magic_token) }}');">
                                                                <i class="ti ti-link me-2"></i>Salin Magic Link
                                                            </button>
                                                        </li>
                                                        <li>
                                                            <a href="{{ url('/reg/' . $reg->magic_token) }}" target="_blank" class="dropdown-item">
                                                                <i class="ti ti-external-link me-2"></i>Preview Portal
                                                            </a>
                                                        </li>
                                                        <li><hr class="dropdown-divider"></li>
                                                        <li>
                                                            <button type="button" class="dropdown-item" wire:click="edit({{ $reg->id }})">
                                                                <i class="ti ti-edit me-2"></i>Edit Identitas
                                                            </button>
                                                        </li>
                                                        <li>
                                                            <button type="button" class="dropdown-item {{ $reg->is_active ? 'text-warning' : 'text-success' }}" wire:click="toggleActive({{ $reg->id }})">
                                                                <i class="ti {{ $reg->is_active ? 'ti-ban' : 'ti-check' }} me-2"></i>{{ $reg->is_active ? 'Nonaktifkan' : 'Aktifkan Kembali' }}
                                                            </button>
                                                        </li>
                                                        <li>
                                                            <button type="button" class="dropdown-item text-danger" wire:click="delete({{ $reg->id }})" wire:confirm="Yakin ingin menghapus pendaftar ini? Penghapusan juga membuang nilai dan potongannya.">
                                                                <i class="ti ti-trash me-2"></i>Hapus
                                                            </button>
                                                        </li>
                                                    </ul>
                                                </div>
                                            </div>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                    @else
                        <div class="text-center py-5">
                            <i class="ti ti-users-minus fs-10 text-muted d-block mb-3"></i>
                            <h5 class="fw-semibold text-muted">Belum Ada Pendaftar</h5>
                            <p class="text-muted mb-3">Belum ada sekolah yang mendaftar di kategori ini.</p>
                            <button wire:click="openModal('{{ $activeTab }}')" class="btn btn-sm btn-outline-primary">
                                <i class="ti ti-plus me-1"></i> Tambahkan Sekarang
                            </button>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>

    <!-- Modal Tambah/Edit Pendaftar -->
    @if($showModal)
    <div class="modal fade show d-block" tabindex="-1" style="background-color: rgba(0,0,0,.5);">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title fw-semibold">{{ $editId ? 'Edit' : 'Tambah' }} Pendaftar</h5>
                    <button type="button" class="btn-close" wire:click="closeModal" aria-label="Tutup"></button>
                </div>
                <form wire:submit="save">
                    <div class="modal-body">
                        <div class="mb-3">
                            <label for="participantCategorySelect" class="form-label fw-semibold">Kategori Lomba <span class="text-danger">*</span></label>
                            <select id="participantCategorySelect" class="form-select @error('competition_category_id') is-invalid @enderror" wire:model="competition_category_id" required>
                                <option value="">-- Pilih Kategori --</option>
                                @foreach($categories as $cat)
                                    @php $label = $cat['parent_id'] ? \App\Models\CompetitionCategory::find($cat['parent_id'])?->name . ' - ' . $cat['name'] : $cat['name']; @endphp
                                    <option value="{{ $cat['id'] }}">{{ $label }}</option>
                                @endforeach
                            </select>
                            @error('competition_category_id') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>
                        <div class="row g-3">
                            @foreach($this->fieldsModal() as $field)
                                @php $properti = $field->builtin_source; @endphp
                                <div class="col-md-6">
                                    <label for="field_{{ $properti }}" class="form-label fw-semibold">
                                        {{ $field->label }}
                                        @if($field->is_required) <span class="text-danger">*</span> @endif
                                    </label>
                                    @if($field->type === 'select')
                                        <select id="field_{{ $properti }}" class="form-select @error($properti) is-invalid @enderror" wire:model="{{ $properti }}" @if($field->is_required) required @endif>
                                            <option value="">-- Pilih {{ $field->label }} --</option>
                                            @foreach(($field->options ?? []) as $opsi)
                                                <option value="{{ $opsi['value'] }}">{{ $opsi['label'] }}</option>
                                            @endforeach
                                        </select>
                                    @else
                                        <input type="{{ $properti === 'school_email' ? 'email' : ($field->type === 'number' ? 'number' : 'text') }}"
                                            id="field_{{ $properti }}"
                                            class="form-control @error($properti) is-invalid @enderror" wire:model="{{ $properti }}"
                                            placeholder="{{ $field->help_text ?: $field->label }}"
                                            @if($field->is_required) required @endif>
                                    @endif
                                    @error($properti) <div class="invalid-feedback">{{ $message }}</div> @enderror
                                </div>
                            @endforeach
                            @if(!$editId)
                            <div class="col-md-6">
                                <label for="jumlah_pasukan" class="form-label fw-semibold">Jumlah Pasukan <span class="text-danger">*</span></label>
                                <input type="number" id="jumlah_pasukan" class="form-control @error('jumlah_pasukan') is-invalid @enderror" wire:model="jumlah_pasukan" min="1" max="20" placeholder="Jumlah pasukan yang didaftarkan" required>
                                @error('jumlah_pasukan') <div class="invalid-feedback">{{ $message }}</div> @enderror
                                <small class="text-muted">Semua pasukan akan masuk dalam 1 Magic Link.</small>
                            </div>
                            <div class="col-12 mt-3">
                                <div class="card border border-primary-subtle bg-primary-subtle p-3 mb-0">
                                    <div class="form-check form-switch mb-2">
                                        <input class="form-check-input" type="checkbox" id="directHardcopyVerifySwitch" wire:model.live="directHardcopyVerify">
                                        <label class="form-check-label fw-semibold text-body" for="directHardcopyVerifySwitch">
                                            <i class="ti ti-file-check text-primary me-1"></i> Verifikasi Berkas Fisik (Hardcopy) Langsung
                                        </label>
                                    </div>
                                    <small class="text-muted d-block mb-2">
                                        Aktifkan jika berkas fisik/hardcopy pendaftaran sudah diterima dan diperiksa lengkap oleh panitia di sekretariat. Pendaftar akan langsung berstatus <strong>Terverifikasi</strong> tanpa mewajibkan unggah berkas digital di portal.
                                    </small>
                                    @if($directHardcopyVerify)
                                        <div class="mt-2">
                                            <label for="participantVerificationNotes" class="form-label small fw-semibold text-body">Catatan Petugas Verifikasi (Opsional):</label>
                                            <input type="text" id="participantVerificationNotes" class="form-control form-control-sm" wire:model="verificationNotes" placeholder="Contoh: Berkas formulir basah & surat tugas asli diserahkan ke sekretariat">
                                        </div>
                                    @endif
                                </div>
                            </div>
                            @endif
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-light" wire:click="closeModal">Batal</button>
                        <button type="submit" class="btn btn-primary" wire:loading.attr="disabled" wire:target="save">
                            <span wire:loading.remove wire:target="save">
                                <i class="ti ti-device-floppy me-1"></i> {{ $editId ? 'Simpan Perubahan' : 'Simpan & Buat Magic Link' }}
                            </span>
                            <span wire:loading wire:target="save">
                                <span class="spinner-border spinner-border-sm me-1" role="status" aria-hidden="true"></span> Menyimpan...
                            </span>
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
    @endif

    <!-- Modal Verifikasi Detail -->
    @if($showVerifyModal && $selectedRegistration)
    <div class="modal fade show d-block" tabindex="-1" style="background-color: rgba(0,0,0,.6); z-index: 1050;">
        <div class="modal-dialog modal-xl modal-dialog-scrollable modal-dialog-centered">
            <div class="modal-content">
                {{-- Header --}}
                <div class="modal-header bg-primary text-white p-4 border-bottom-0">
                    <div>
                        <h4 class="modal-title fw-semibold mb-1 text-white">
                            <i class="ti ti-checklist me-2"></i>Verifikasi Pendaftaran
                        </h4>
                        <div class="d-flex align-items-center gap-2 flex-wrap">
                            <span class="fw-semibold fs-4">{{ $selectedRegistration->display_name }}</span>
                            <span class="badge bg-white bg-opacity-25 text-white rounded-pill px-3 py-1">{{ $selectedRegistration->competitionCategory->full_name }}</span>
                            @if($selectedRegistration->is_finalized)
                                <span class="badge bg-white bg-opacity-25 text-white rounded-pill px-3 py-1"><i class="ti ti-lock me-1"></i>Finalized</span>
                            @else
                                <span class="badge bg-warning text-dark rounded-pill px-3 py-1"><i class="ti ti-alert-circle me-1"></i>Belum Final</span>
                            @endif
                        </div>
                    </div>
                    <button type="button" class="btn-close btn-close-white" wire:click="closeVerifyModal" aria-label="Tutup"></button>
                </div>

                {{-- Body: Checklist-style verification --}}
                <div class="modal-body p-0">
                    @if($selectedRegistration->is_hardcopy_verified)
                        <div class="alert alert-success m-4 mb-0 border-0 d-flex align-items-center gap-3 bg-success-subtle text-success">
                            <i class="ti ti-shield-check fs-8 text-success"></i>
                            <div>
                                <h6 class="fw-semibold mb-0">Pendaftaran Terverifikasi via Berkas Fisik (Hardcopy)</h6>
                                <p class="mb-0 small">
                                    Berkas persyaratan fisik telah diterima dan disahkan langsung oleh panitia di sekretariat.
                                    @if($selectedRegistration->verification_notes)
                                        <br><span class="fst-italic text-body mt-1 d-inline-block">Catatan: "{{ $selectedRegistration->verification_notes }}"</span>
                                    @endif
                                </p>
                            </div>
                        </div>
                    @elseif(!$selectedRegistration->is_finalized)
                        <div class="alert alert-warning m-4 mb-0 border-0 d-flex align-items-center gap-3 bg-warning-subtle text-warning">
                            <i class="ti ti-alert-triangle fs-8 text-warning"></i>
                            <div>
                                <h6 class="fw-semibold mb-0">Data Belum Difinalisasi via Portal</h6>
                                <p class="mb-0 small">Sekolah belum menekan tombol "Finalisasi" pada portal. Jika sekolah menyerahkan berkas fisik langsung di meja panitia, gunakan tombol <strong>"ACC Berkas Fisik (Hardcopy)"</strong> di bawah.</p>
                            </div>
                        </div>
                    @endif

                    {{-- Row 1: Berkas Checklist --}}
                    @php
                        // Isian berkas mengikuti field builder event ini, bukan
                        // kolom tetap — panitia bebas menambah/menghapus berkas.
                        // Untuk kwitansi, bukti bayar dari portal dipakai sebagai
                        // cadangan karena sudah lebih dulu ada.
                        $berkasCeklis = $selectedRegistration->fieldValuesForDisplay()
                            ->filter(fn ($f) => $f['is_file'])
                            ->map(function ($f) use ($selectedRegistration) {
                                if (!$f['value'] && $f['key'] === 'bukti_pendaftaran' && $selectedRegistration->payment_proof) {
                                    $f['value'] = $selectedRegistration->payment_proof;
                                    $f['url'] = asset('storage/' . ltrim($selectedRegistration->payment_proof, '/'));
                                }

                                return $f;
                            });
                    @endphp
                    <div class="p-4 pb-0">
                        <h5 class="fw-semibold mb-3 text-uppercase small text-primary"><i class="ti ti-file-check me-1"></i> Ceklis Berkas Persyaratan</h5>
                    </div>
                    @if($berkasCeklis->isEmpty())
                        <div class="px-4">
                            <p class="text-muted small mb-0">Event ini tidak meminta berkas unggahan.</p>
                        </div>
                    @else
                        <div class="row g-0 px-4">
                            @foreach($berkasCeklis as $berkas)
                                <div class="col-md-4 p-3 border-end border-bottom">
                                    <div class="d-flex align-items-start gap-3">
                                        <div class="flex-shrink-0">
                                            @if($berkas['value'] && $berkas['type'] === 'image')
                                                <img src="{{ $berkas['url'] }}" class="rounded-3 border" style="width:60px;height:60px;object-fit:cover;">
                                            @elseif($berkas['value'])
                                                <div class="bg-success bg-opacity-10 rounded-3 d-flex align-items-center justify-content-center border border-success border-opacity-25" style="width:60px;height:60px;">
                                                    <i class="ti ti-file-text text-success fs-4"></i>
                                                </div>
                                            @else
                                                <div class="rounded-3 d-flex align-items-center justify-content-center border {{ $berkas['is_required'] ? 'bg-danger-subtle border-danger-subtle' : 'bg-body-tertiary text-muted' }}" style="width:60px;height:60px;">
                                                    <i class="ti {{ $berkas['type'] === 'image' ? 'ti-photo-off' : 'ti-file-off' }} fs-4 {{ $berkas['is_required'] ? 'text-danger' : 'text-muted' }}"></i>
                                                </div>
                                            @endif
                                        </div>
                                        <div>
                                            <h6 class="fw-semibold mb-0">{{ $berkas['label'] }}</h6>
                                            @if($berkas['value'])
                                                <a href="{{ $berkas['url'] }}" target="_blank" class="small text-primary"><i class="ti ti-external-link"></i> Lihat</a>
                                                <span class="badge bg-success-subtle text-success ms-2"><i class="ti ti-check"></i></span>
                                            @elseif($berkas['is_required'])
                                                <span class="badge bg-danger-subtle text-danger mt-1"><i class="ti ti-x"></i> Wajib, belum ada</span>
                                            @else
                                                <span class="text-muted small mt-1">Tidak wajib</span>
                                            @endif
                                        </div>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    @endif

                    @php
                        // Label & visibilitas baris ini dari definisi field event,
                        // bukan literal — panitia mematikannya di builder, kolomnya
                        // hilang dari modal verifikasi.
                        $pelatihField = \App\Models\RegistrationField::bySource($selectedRegistration->eventner, 'nama_pelatih');
                        $fotoPelatihField = \App\Models\RegistrationField::bySource($selectedRegistration->eventner, 'foto_pelatih');
                        $dantonNamaField = \App\Models\RegistrationField::bySource($selectedRegistration->eventner, 'danton_nama');
                        $dantonNisnField = \App\Models\RegistrationField::bySource($selectedRegistration->eventner, 'danton_nisn');
                        $dantonFotoField = \App\Models\RegistrationField::bySource($selectedRegistration->eventner, 'danton_foto');
                        $grupAnggota = \App\Models\RegistrationField::bySource($selectedRegistration->eventner, 'peserta');
                        $subNama = $grupAnggota?->subField('nama');
                        $subNisn = $grupAnggota?->subField('nisn');
                        $subFoto = $grupAnggota?->subField('foto');
                    @endphp

                    {{-- Row 2: Pelatih & Danton --}}
                    @if(($pelatihField?->is_active) || ($dantonNamaField?->is_active))
                    <div class="p-4 pb-0">
                        <h5 class="fw-semibold mb-3 text-uppercase small text-primary"><i class="ti ti-user-check me-1"></i> {{ \App\Models\RegistrationField::SECTIONS['pelatih'] }} &amp; {{ \App\Models\RegistrationField::SECTIONS['danton'] }}</h5>
                    </div>
                    <div class="row g-0 px-4">
                        @if($pelatihField?->is_active)
                        <div class="col-md-6 p-3 border-end border-bottom">
                            <div class="d-flex align-items-center gap-3">
                                @if($selectedRegistration->foto_pelatih)
                                    <img src="{{ asset('storage/' . $selectedRegistration->foto_pelatih) }}" class="rounded-circle border" style="width:56px;height:56px;object-fit:cover;">
                                @else
                                    <div class="bg-warning bg-opacity-10 rounded-circle d-flex align-items-center justify-content-center border border-warning border-opacity-25" style="width:56px;height:56px;">
                                        <i class="ti ti-user-off text-warning fs-5"></i>
                                    </div>
                                @endif
                                <div>
                                    <h6 class="fw-semibold mb-1">{{ $selectedRegistration->nama_pelatih ?: '---' }}</h6>
                                    <small class="text-muted"><i class="ti ti-phone me-1"></i>{{ $selectedRegistration->no_hp }}</small>
                                    @if(!$selectedRegistration->foto_pelatih && $fotoPelatihField?->is_active)
                                        <span class="badge bg-warning-subtle text-warning ms-2"><i class="ti ti-alert-circle"></i> {{ $fotoPelatihField->label }} belum ada</span>
                                    @endif
                                </div>
                            </div>
                        </div>
                        @endif
                        @if($dantonNamaField?->is_active)
                        <div class="col-md-6 p-3 border-bottom">
                            <div class="d-flex align-items-center gap-3">
                                @if($selectedRegistration->danton_foto)
                                    <img src="{{ asset('storage/' . $selectedRegistration->danton_foto) }}" class="rounded-3 border" style="width:44px;height:56px;object-fit:cover;">
                                @else
                                    <div class="bg-warning bg-opacity-10 rounded-3 d-flex align-items-center justify-content-center border border-warning border-opacity-25" style="width:44px;height:56px;">
                                        <i class="ti ti-user-off text-warning fs-5"></i>
                                    </div>
                                @endif
                                <div>
                                    <h6 class="fw-semibold mb-1">{{ $selectedRegistration->danton_nama ?: '---' }}</h6>
                                    @if($dantonNisnField?->is_active)
                                        <small class="text-muted">{{ $dantonNisnField->label }}: {{ $selectedRegistration->danton_nisn ?: '-' }}</small>
                                    @endif
                                    @if((!$selectedRegistration->danton_foto && $dantonFotoField?->is_active) || !$selectedRegistration->danton_nama)
                                        <span class="badge bg-warning-subtle text-warning ms-2"><i class="ti ti-alert-circle"></i> Belum lengkap</span>
                                    @endif
                                </div>
                            </div>
                        </div>
                        @endif
                    </div>
                    @endif

                    {{-- Row 3: Anggota Pasukan --}}
                    @if($grupAnggota)
                    <div class="p-4 pb-0">
                        <h5 class="fw-semibold mb-3 text-uppercase small text-primary"><i class="ti ti-users-group me-1"></i> {{ $grupAnggota->label }}
                            <span class="badge bg-primary-subtle text-primary ms-2 fs-2">{{ $selectedRegistration->participants->count() }} orang</span>
                        </h5>
                    </div>
                    <div class="p-4 pt-2">
                        @if($selectedRegistration->participants->count() > 0)
                            <div class="table-responsive">
                                <table class="table table-sm align-middle mb-0 border">
                                    <thead class="table-light">
                                        <tr>
                                            <th class="border-bottom-0 ps-3" style="width:40px;"><h6 class="fw-semibold mb-0">No</h6></th>
                                            @if($subFoto)<th class="border-bottom-0" style="width:60px;"><h6 class="fw-semibold mb-0">{{ $subFoto['label'] }}</h6></th>@endif
                                            @if($subNama)<th class="border-bottom-0"><h6 class="fw-semibold mb-0">{{ $subNama['label'] }}</h6></th>@endif
                                            @if($subNisn)<th class="border-bottom-0"><h6 class="fw-semibold mb-0">{{ $subNisn['label'] }}</h6></th>@endif
                                            <th class="border-bottom-0 text-center" style="width:80px;"><h6 class="fw-semibold mb-0">Status</h6></th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @foreach($selectedRegistration->participants as $idx => $p)
                                            <tr>
                                                <td class="ps-3 fw-semibold text-muted">{{ $idx + 1 }}</td>
                                                @if($subFoto)
                                                <td>
                                                    @if($p->foto)
                                                        <img src="{{ asset('storage/' . $p->foto) }}" class="rounded-2 border" style="width:36px;height:44px;object-fit:cover;">
                                                    @else
                                                        <div class="bg-warning bg-opacity-10 rounded-2 d-flex align-items-center justify-content-center border border-warning border-opacity-25" style="width:36px;height:44px;">
                                                            <i class="ti ti-user-off text-warning fs-6"></i>
                                                        </div>
                                                    @endif
                                                </td>
                                                @endif
                                                @if($subNama)<td class="fw-semibold">{{ $p->nama }}</td>@endif
                                                @if($subNisn)<td class="text-muted small">{{ $p->nisn ?: '-' }}</td>@endif
                                                <td class="text-center">
                                                    @if($p->foto)
                                                        <span class="badge bg-success-subtle text-success"><i class="ti ti-check"></i></span>
                                                    @else
                                                        <span class="badge bg-warning-subtle text-warning"><i class="ti ti-photo-off"></i></span>
                                                    @endif
                                                </td>
                                            </tr>
                                        @endforeach
                                    </tbody>
                                </table>
                            </div>
                        @else
                            <div class="text-center py-5 bg-body-tertiary rounded-3 border border-dashed text-muted">
                                <i class="ti ti-users-off fs-8 d-block mb-2"></i>
                                <span class="fw-semibold">Belum ada data {{ strtolower($grupAnggota->label) }}.</span>
                            </div>
                        @endif
                    </div>
                    @endif

                    {{-- Verdict Summary --}}
                    <div class="p-4 pt-0">
                        @php
                            $checkCount = 0; $totalChecks = 0;

                            // Isian wajib dari field builder, termasuk berkas —
                            // daftarnya mengikuti pengaturan panitia, bukan kolom tetap.
                            foreach ($selectedRegistration->fieldValuesForDisplay() as $f) {
                                if (!$f['is_required']) continue;
                                $totalChecks++;
                                if ($f['value']) $checkCount++;
                            }

                            // Field bawaan (pelatih, danton, berkas) sudah masuk
                            // hitungan di atas lewat fieldValuesForDisplay(). Yang
                            // tersisa hanya grup anggota — nilainya di tabel
                            // participants, bukan nilai tunggal.
                            if($grupAnggota && $selectedRegistration->participants->count() > 0) { $totalChecks++; $checkCount++; }
                            $pct = $totalChecks > 0 ? round($checkCount / $totalChecks * 100) : 0;
                            $verdictColor = $pct == 100 ? 'success' : ($pct >= 60 ? 'warning' : 'danger');
                        @endphp
                        <div class="d-flex align-items-center justify-content-between bg-{{ $verdictColor }}-subtle rounded-3 p-3 border border-{{ $verdictColor }} border-opacity-25">
                            <div>
                                <span class="fw-semibold text-{{ $verdictColor }}"><i class="ti ti-clipboard-check me-1"></i>Kelengkapan Berkas:</span>
                                <span class="ms-2 fw-semibold">{{ $checkCount }}/{{ $totalChecks }} item ({{ $pct }}%)</span>
                            </div>
                            <div class="progress flex-grow-1 mx-3" style="height:8px;max-width:200px;">
                                <div class="progress-bar bg-{{ $verdictColor }}" style="width:{{ $pct }}%"></div>
                            </div>
                        </div>
                    </div>
                </div>

                {{-- Footer Actions --}}
                <div class="modal-footer bg-body-tertiary border-top p-4 justify-content-between">
                    <div>
                        <span class="text-muted small">Status Saat Ini:</span>
                        @if($selectedRegistration->status_berkas === 'booking')
                            <span class="badge bg-secondary-subtle text-secondary rounded-pill px-3 py-1 ms-2 fw-semibold"><i class="ti ti-clock me-1"></i>Booking</span>
                        @elseif($selectedRegistration->status_berkas === 'confirmed' || $selectedRegistration->status_berkas === 'Menunggu')
                            <span class="badge bg-warning-subtle text-warning rounded-pill px-3 py-1 ms-2 fw-semibold">Menunggu Verifikasi</span>
                        @elseif($selectedRegistration->status_berkas === 'Terverifikasi')
                            @if($selectedRegistration->verification_method === 'hardcopy')
                                <span class="badge bg-success-subtle text-success rounded-pill px-3 py-1 ms-2 fw-semibold"><i class="ti ti-file-check me-1"></i>Terverifikasi (Hardcopy)</span>
                            @else
                                <span class="badge bg-success-subtle text-success rounded-pill px-3 py-1 ms-2 fw-semibold">Sudah ACC</span>
                            @endif
                        @elseif($selectedRegistration->status_berkas === 'dibatalkan')
                            <span class="badge bg-secondary-subtle text-secondary rounded-pill px-3 py-1 ms-2 fw-semibold">Dibatalkan</span>
                        @elseif($selectedRegistration->status_berkas === 'Ditolak')
                            <span class="badge bg-danger-subtle text-danger rounded-pill px-3 py-1 ms-2 fw-semibold">Ditolak</span>
                        @else
                            <span class="badge bg-secondary-subtle text-secondary rounded-pill px-3 py-1 ms-2 fw-semibold">{{ $selectedRegistration->status_berkas }}</span>
                        @endif
                    </div>
                    <div class="d-flex gap-2 flex-wrap justify-content-end">
                        <button type="button" class="btn btn-light px-4 fw-semibold" wire:click="closeVerifyModal">
                            <i class="ti ti-x me-1"></i>Tutup
                        </button>
                        <button type="button" class="btn btn-danger px-4 fw-semibold" wire:click="verifyStatus('Ditolak')" wire:confirm="Yakin ingin MENOLAK berkas pendaftaran ini?" @if(!$selectedRegistration->is_finalized) disabled title="Data masih draft" @endif>
                            <i class="ti ti-x me-1"></i> Tolak
                        </button>
                        @if($selectedRegistration->status_berkas !== 'Terverifikasi')
                            <button type="button" class="btn btn-outline-success px-4 fw-semibold" wire:click="verifyHardcopy" wire:confirm="Verifikasi dan ACC pendaftaran ini melalui berkas fisik (Hardcopy) tanpa syarat unggah softcopy digital?">
                                <i class="ti ti-file-check me-1"></i> ACC Berkas Fisik (Hardcopy)
                            </button>
                        @endif
                        <button type="button" class="btn btn-success px-4 fw-semibold" wire:click="verifyStatus('Terverifikasi')" wire:confirm="Nyatakan semua data & berkas sudah LENGKAP dan BENAR?" @if(!$selectedRegistration->is_finalized) disabled title="Data masih draft" @endif>
                            <i class="ti ti-check me-1"></i> Verifikasi / ACC
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </div>
    @endif

    {{-- Modal Tukar Data Pasukan --}}
    @if($showSwapModal && $swapSource)
    <div class="modal fade show d-block" tabindex="-1" style="background-color: rgba(0,0,0,.6); z-index: 1050;">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-header bg-info text-white p-4 border-bottom-0">
                    <div>
                        <h4 class="modal-title fw-semibold mb-1 text-white">
                            <i class="ti ti-arrows-exchange me-2"></i>Tukar Data Pasukan
                        </h4>
                        <span class="fw-semibold fs-4">{{ $swapSource->display_name }}</span>
                    </div>
                    <button type="button" class="btn-close btn-close-white" wire:click="closeSwapModal" aria-label="Tutup"></button>
                </div>
                <div class="modal-body p-4">
                    <p class="text-muted small mb-3">
                        Pilih pasukan tujuan. Seluruh <strong>anggota pasukan &amp; data danton</strong> akan dipertukarkan
                        antara kedua registrasi. Magic Link, status, dan pembayaran tidak berubah.
                    </p>

                    @php $candidates = $this->swapCandidates; @endphp
                    @if($candidates->isNotEmpty())
                        <div class="list-group">
                            @foreach($candidates as $cand)
                                <button type="button" class="list-group-item list-group-item-action d-flex justify-content-between align-items-center"
                                        wire:click="swapPasukan({{ $cand->id }})"
                                        wire:confirm="Tukar SEMUA anggota & danton {{ $swapSource->display_name }} dengan {{ $cand->display_name }}?">
                                    <div>
                                        <span class="fw-semibold">{{ $cand->display_name }}</span>
                                        <div class="text-muted small">{{ $cand->participants->count() }} anggota</div>
                                    </div>
                                    <i class="ti ti-arrow-right fs-5 text-info"></i>
                                </button>
                            @endforeach
                        </div>
                    @else
                        <div class="alert alert-warning mb-0 border-0 bg-warning-subtle text-warning">
                            <i class="ti ti-alert-triangle me-1"></i>
                            Tidak ada pasukan lain dari sekolah &amp; kategori lomba yang sama.
                        </div>
                    @endif
                </div>
                <div class="modal-footer bg-body-tertiary border-top p-3">
                    <button type="button" class="btn btn-light px-4 fw-semibold" wire:click="closeSwapModal">
                        <i class="ti ti-x me-1"></i>Batal
                    </button>
                </div>
            </div>
        </div>
    </div>
    @endif

    {{-- Modal Bagi Grup --}}
    @if($showGroupModal)
        <div class="modal fade show d-block" tabindex="-1" style="background-color: rgba(0,0,0,.5); z-index:1050;">
            <div class="modal-dialog modal-xl modal-dialog-scrollable">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title fw-semibold"><i class="ti ti-users-group me-1"></i>Bagi Grup</h5>
                        <button type="button" class="btn-close" wire:click="closeGroupModal" aria-label="Tutup"></button>
                    </div>
                    <div class="modal-body">
                        <p class="text-muted fs-2">
                            Bagi peserta tingkat ini ke dalam grup penilaian. Memindahkan peserta mengosongkan
                            nomor undiannya (undian disusun per grup); nilai juri yang sudah ada tidak dihapus.
                        </p>

                        <div class="d-flex flex-wrap gap-2 mb-3">
                            <button type="button" class="btn btn-sm btn-outline-primary" wire:click="autoSplitGroups">
                                <i class="ti ti-arrows-split"></i> Bagi Rata Otomatis
                            </button>
                            <button type="button" class="btn btn-sm btn-outline-secondary" wire:click="clearGroups">
                                <i class="ti ti-refresh"></i> Kosongkan Semua
                            </button>
                        </div>

                        @if($groupMoveWarnCount > 0)
                            <div class="alert alert-warning fs-2 py-2 border-0 bg-warning-subtle text-warning">
                                <i class="ti ti-alert-triangle me-1"></i>
                                {{ $groupMoveWarnCount }} peserta yang dipindah sudah punya nilai juri: nomor undiannya akan dihapus, nilainya tetap tersimpan.
                            </div>
                        @endif

                        <div class="table-responsive">
                            <table class="table table-sm align-middle">
                                <thead class="table-light">
                                    <tr>
                                        <th class="border-bottom-0"><h6 class="fw-semibold mb-0">Peserta</h6></th>
                                        <th class="border-bottom-0" style="width: 220px;"><h6 class="fw-semibold mb-0">Grup</h6></th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach(\App\Models\Registration::where('eventner_id', auth()->user()->eventner->id)
                                        ->where('competition_category_id', $activeTab)
                                        ->orderBy('nama_sekolah')->get() as $peserta)
                                        <tr>
                                            <td>{{ $peserta->display_name }}</td>
                                            <td>
                                                <select class="form-select form-select-sm" aria-label="Pilih grup untuk {{ $peserta->display_name }}"
                                                    wire:change="setGroup({{ $peserta->id }}, $event.target.value)">
                                                    <option value="">-- tanpa grup --</option>
                                                    @foreach($this->groups as $group)
                                                        <option value="{{ $group->id }}"
                                                            @selected((string) ($groupAssignments[$peserta->id] ?? '') === (string) $group->id)>
                                                            {{ $group->name }}
                                                        </option>
                                                    @endforeach
                                                </select>
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-light" wire:click="closeGroupModal">Batal</button>
                        <button type="button" class="btn btn-primary" wire:click="saveGroups" wire:loading.attr="disabled" wire:target="saveGroups">
                            <span wire:loading.remove wire:target="saveGroups">
                                <i class="ti ti-device-floppy me-1"></i> Simpan
                            </span>
                            <span wire:loading wire:target="saveGroups">
                                <span class="spinner-border spinner-border-sm me-1" role="status" aria-hidden="true"></span> Menyimpan...
                            </span>
                        </button>
                    </div>
                </div>
            </div>
        </div>
    @endif

    {{-- Modal Pindahkan Peserta dari Kategori Induk ke Tingkat --}}
    @if($showMigrateParentModal)
        @php
            $parentRegs = $this->parentRegistrations;
            $groupedByParent = $parentRegs->groupBy('competition_category_id');
        @endphp
        <div class="modal fade show d-block" tabindex="-1" style="background-color: rgba(0,0,0,.5); z-index:1050;">
            <div class="modal-dialog modal-xl modal-dialog-scrollable modal-dialog-centered">
                <div class="modal-content">
                    <div class="modal-header bg-warning-subtle border-bottom">
                        <div>
                            <h5 class="modal-title fw-semibold text-dark mb-0">
                                <i class="ti ti-arrows-transfer-up me-1"></i> Pindahkan Peserta dari Kategori Induk
                            </h5>
                            <small class="text-body-secondary">
                                Pilih tingkat tujuan untuk peserta yang terdaftar sebelum sub-kategori dibuat.
                            </small>
                        </div>
                        <button type="button" class="btn-close" wire:click="closeMigrateParentModal" aria-label="Tutup"></button>
                    </div>
                    <div class="modal-body">
                        @forelse($groupedByParent as $parentId => $regsGroup)
                            @php
                                $parentCat = $regsGroup->first()->competitionCategory;
                                $childOptions = $parentCat?->children ?? collect();
                            @endphp
                            <div class="card border mb-3">
                                <div class="card-header bg-body-tertiary d-flex flex-wrap justify-content-between align-items-center gap-2 py-2 px-3">
                                    <div>
                                        <span class="fw-semibold">{{ $parentCat?->name ?? 'Kategori Induk' }}</span>
                                        <span class="badge bg-warning-subtle text-warning ms-1">{{ $regsGroup->count() }} peserta</span>
                                    </div>
                                    @if($childOptions->count() > 1)
                                        <div class="d-flex align-items-center gap-2">
                                            <select class="form-select form-select-sm" style="min-width: 200px;"
                                                    wire:model="bulkParentTargets.{{ $parentId }}"
                                                    aria-label="Pilih tingkat massal untuk {{ $parentCat?->name }}">
                                                <option value="">-- Terapkan ke semua --</option>
                                                @foreach($childOptions as $child)
                                                    <option value="{{ $child->id }}">{{ $child->name }}</option>
                                                @endforeach
                                            </select>
                                            <button type="button" class="btn btn-sm btn-outline-primary text-nowrap"
                                                    wire:click="applyBulkParentTarget({{ $parentId }})">
                                                Terapkan
                                            </button>
                                        </div>
                                    @endif
                                </div>
                                <div class="table-responsive">
                                    <table class="table table-sm align-middle mb-0">
                                        <thead class="table-light">
                                            <tr>
                                                <th class="ps-3">Sekolah</th>
                                                <th>Pelatih / Kontak</th>
                                                <th>Status</th>
                                                <th style="width: 260px;" class="pe-3">Tingkat Tujuan</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            @foreach($regsGroup as $reg)
                                                <tr wire:key="migrate-parent-reg-{{ $reg->id }}">
                                                    <td class="ps-3">
                                                        <div class="fw-semibold {{ !$reg->is_active ? 'text-muted text-decoration-line-through' : '' }}">
                                                            {{ $reg->display_name }}
                                                            @if(!$reg->is_active)
                                                                <span class="badge bg-secondary-subtle text-secondary ms-1" style="font-size: 10px;">Nonaktif</span>
                                                            @endif
                                                        </div>
                                                        <small class="text-muted">NPSN: {{ $reg->npsn ?: '-' }}</small>
                                                    </td>
                                                    <td>
                                                        <div>{{ $reg->nama_pelatih ?: '-' }}</div>
                                                        <small class="text-muted">{{ $reg->no_hp }}</small>
                                                    </td>
                                                    <td>
                                                        <span class="badge bg-secondary-subtle text-secondary">{{ $reg->status_berkas }}</span>
                                                    </td>
                                                    <td class="pe-3">
                                                        <select class="form-select form-select-sm"
                                                                wire:model="parentMoveTargets.{{ $reg->id }}"
                                                                aria-label="Tingkat tujuan untuk {{ $reg->display_name }}">
                                                            <option value="">-- Pilih Tingkat --</option>
                                                            @foreach($childOptions as $child)
                                                                <option value="{{ $child->id }}">{{ $parentCat->name }} - {{ $child->name }}</option>
                                                            @endforeach
                                                        </select>
                                                    </td>
                                                </tr>
                                            @endforeach
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                        @empty
                            <div class="text-center py-4 text-muted">
                                Semua peserta sudah berada di tingkat lomba.
                            </div>
                        @endforelse
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-light" wire:click="closeMigrateParentModal">Batal</button>
                        <button type="button" class="btn btn-primary" wire:click="saveParentMigrations" wire:loading.attr="disabled" wire:target="saveParentMigrations">
                            <span wire:loading.remove wire:target="saveParentMigrations">
                                <i class="ti ti-device-floppy me-1"></i> Simpan Pemindahan
                            </span>
                            <span wire:loading wire:target="saveParentMigrations">
                                <span class="spinner-border spinner-border-sm me-1" role="status" aria-hidden="true"></span> Memindahkan...
                            </span>
                        </button>
                    </div>
                </div>
            </div>
        </div>
    @endif
</div>
