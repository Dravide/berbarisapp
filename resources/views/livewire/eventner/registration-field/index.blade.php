@php
    // Label tipe field, dipakai di tabel dan modal.
    $tipeLabel = [
        'text' => 'Teks Singkat',
        'textarea' => 'Teks Panjang',
        'number' => 'Angka',
        'date' => 'Tanggal',
        'select' => 'Pilihan',
        'wilayah' => 'Wilayah (Provinsi/Kab/Kec)',
        'file' => 'Unggah Berkas',
        'image' => 'Unggah Gambar',
    ];

    $tipeIkon = [
        'text' => 'ti-forms',
        'textarea' => 'ti-align-left',
        'number' => 'ti-123',
        'date' => 'ti-calendar',
        'select' => 'ti-list',
        'wilayah' => 'ti-map-pin',
        'file' => 'ti-paperclip',
        'image' => 'ti-photo',
    ];

    $totalFields = $this->fields->count();
    $activeFields = $this->fields->where('is_active', true)->count();
@endphp

<div>
    <div class="card bg-info-subtle shadow-none position-relative overflow-hidden mb-4">
        <div class="card-body px-4 py-3">
            <div class="row align-items-center">
                <div class="col-9">
                    <h4 class="fw-semibold mb-8">Field Pendaftaran</h4>
                    <nav aria-label="breadcrumb">
                        <ol class="breadcrumb">
                            <li class="breadcrumb-item"><a class="text-muted text-decoration-none" href="{{ route('dashboard') }}">Home</a></li>
                            <li class="breadcrumb-item">Pengaturan Event</li>
                            <li class="breadcrumb-item active" aria-current="page">Field Pendaftaran</li>
                        </ol>
                    </nav>
                </div>
                <div class="col-3 text-end mb-n5">
                    <img src="{{ asset('templates/assets/images/breadcrumb/ChatBc.png') }}" alt="" class="img-fluid mb-n4" style="max-height: 80px;" />
                </div>
            </div>
        </div>
    </div>

    {{-- Ringkasan & Aksi --}}
    <div class="card w-100 mb-4">
        <div class="card-body p-4">
            <div class="d-flex flex-wrap align-items-start justify-content-between gap-3">
                <div style="max-width: 720px;">
                    <div class="d-flex flex-wrap align-items-center gap-2 mb-2">
                        <h5 class="card-title fw-semibold mb-0">Konfigurasi Formulir Pendaftaran</h5>
                        <span class="badge rounded-pill bg-primary-subtle text-primary px-3 py-2">
                            {{ $activeFields }} / {{ $totalFields }} Aktif
                        </span>
                    </div>
                    <p class="text-muted small mb-2">
                        Atur data dan berkas yang diminta saat sekolah mendaftar: tambah pertanyaan baru, ubah label, atur urutan, atau matikan field yang tidak dipakai.
                        Field aktif langsung muncul di formulir pendaftaran, portal pendaftar, halaman panitia, cetakan PDF, dan sertifikat.
                    </p>
                    <p class="text-muted small mb-0">
                        Field bertanda <span class="badge bg-primary-subtle text-primary">Bawaan</span> berasal dari sistem. Label dan status wajibnya boleh diubah, namun tidak bisa dihapus karena dipakai halaman publik.
                    </p>
                </div>
                <button type="button" class="btn btn-primary btn-sm flex-shrink-0" wire:click="create">
                    <i class="ti ti-plus me-1"></i> Tambah Field
                </button>
            </div>

            @if ($this->emailFieldDisabled)
                <div class="alert alert-warning border-0 bg-warning-subtle text-warning py-2 px-3 mt-3 mb-0 small" role="alert">
                    <i class="ti ti-alert-triangle me-1"></i>
                    Field <strong>Email Penanggung Jawab</strong> sedang dimatikan, sehingga tautan portal pendaftaran tidak dikirim otomatis ke sekolah.
                    Sekolah tetap bisa membuka portalnya melalui tautan yang disalin panitia di halaman Peserta.
                </div>
            @endif
        </div>
    </div>

    {{-- Daftar Field --}}
    <div class="card w-100 mb-4">
        <div class="card-body p-4 pb-3 d-flex flex-wrap align-items-center justify-content-between gap-2">
            <div>
                <h5 class="card-title fw-semibold mb-1">Daftar Field</h5>
                <p class="text-muted small mb-0">Urutan di tabel ini menentukan urutan tampil di formulir pendaftaran.</p>
            </div>
        </div>

        @if ($this->fields->isEmpty())
            <div class="card-body text-center py-5">
                <i class="ti ti-forms fs-10 text-muted d-block mb-3" aria-hidden="true"></i>
                <h5 class="fw-semibold text-muted mb-1">Belum ada field pendaftaran</h5>
                <p class="text-muted small mb-3">Tambahkan field untuk meminta data tambahan dari sekolah, misalnya asal kabupaten atau berkas pendukung.</p>
                <button type="button" class="btn btn-primary btn-sm" wire:click="create">
                    <i class="ti ti-plus me-1"></i> Tambah Field
                </button>
            </div>
        @else
            <div class="table-responsive">
                <table class="table align-middle mb-0 w-100">
                    <thead class="table-light">
                        <tr>
                            <th class="border-bottom-0 ps-4" style="width: 84px;"><h6 class="fw-semibold mb-0">Urutan</h6></th>
                            <th class="border-bottom-0"><h6 class="fw-semibold mb-0">Field</h6></th>
                            <th class="border-bottom-0"><h6 class="fw-semibold mb-0">Tipe</h6></th>
                            <th class="border-bottom-0 text-center"><h6 class="fw-semibold mb-0">Wajib</h6></th>
                            <th class="border-bottom-0 text-center"><h6 class="fw-semibold mb-0">Terisi</h6></th>
                            <th class="border-bottom-0 text-center"><h6 class="fw-semibold mb-0">Status</h6></th>
                            <th class="border-bottom-0 text-end pe-4"><h6 class="fw-semibold mb-0">Aksi</h6></th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($this->fields as $field)
                            <tr>
                                <td class="ps-4 text-nowrap">
                                    <button type="button" class="btn btn-sm btn-outline-secondary p-1"
                                        wire:click="moveUp({{ $field->id }})" title="Naikkan urutan" aria-label="Naikkan urutan {{ $field->label }}">
                                        <i class="ti ti-chevron-up" aria-hidden="true"></i>
                                    </button>
                                    <button type="button" class="btn btn-sm btn-outline-secondary p-1"
                                        wire:click="moveDown({{ $field->id }})" title="Turunkan urutan" aria-label="Turunkan urutan {{ $field->label }}">
                                        <i class="ti ti-chevron-down" aria-hidden="true"></i>
                                    </button>
                                </td>
                                <td>
                                    <div class="fw-semibold">
                                        {{ $field->label }}
                                        @if ($field->is_builtin)
                                            <span class="badge bg-primary-subtle text-primary ms-1">Bawaan</span>
                                        @endif
                                    </div>
                                    <div class="small text-muted">
                                        <code>{{ $field->field_key }}</code>
                                        @if ($field->builtin_source)
                                            <span>&middot; kolom <code>{{ $field->builtin_source }}</code></span>
                                        @endif
                                    </div>
                                    @if ($field->help_text)
                                        <div class="small text-muted">{{ $field->help_text }}</div>
                                    @endif
                                    @if ($field->options)
                                        <div class="small text-muted">
                                            Pilihan: {{ collect($field->options)->pluck('label')->implode(', ') }}
                                        </div>
                                    @endif
                                    @if ($field->isFile() && $field->max_kb)
                                        <div class="small text-muted">Maksimal {{ number_format($field->max_kb, 0, ',', '.') }} KB</div>
                                    @endif
                                </td>
                                <td class="text-nowrap">
                                    <span class="small">
                                        <i class="ti {{ $tipeIkon[$field->type] ?? 'ti-forms' }} me-1 text-muted" aria-hidden="true"></i>
                                        {{ $tipeLabel[$field->type] ?? $field->type }}
                                    </span>
                                </td>
                                <td class="text-center">
                                    @if ($field->is_required)
                                        <span class="badge bg-warning-subtle text-warning">Wajib</span>
                                    @else
                                        <span class="text-muted small">Opsional</span>
                                    @endif
                                </td>
                                <td class="text-center">
                                    @php $terisi = (int) ($this->usageCounts[$field->id] ?? 0); @endphp
                                    @if ($terisi > 0)
                                        <span class="fw-semibold">{{ $terisi }}</span>
                                    @else
                                        <span class="text-muted">-</span>
                                    @endif
                                </td>
                                <td class="text-center">
                                    <button type="button" wire:click="toggleActive({{ $field->id }})"
                                        class="btn btn-sm {{ $field->is_active ? 'btn-outline-success' : 'btn-outline-secondary' }}"
                                        title="{{ $field->is_active ? 'Klik untuk mematikan' : 'Klik untuk mengaktifkan' }}">
                                        {{ $field->is_active ? 'Aktif' : 'Nonaktif' }}
                                    </button>
                                </td>
                                <td class="text-end pe-4 text-nowrap">
                                    <button type="button" class="btn btn-sm btn-outline-primary p-1 me-1" wire:click="edit({{ $field->id }})" title="Edit Field" aria-label="Edit field {{ $field->label }}">
                                        <i class="ti ti-edit" aria-hidden="true"></i>
                                    </button>
                                    @if ($field->is_builtin)
                                        <button type="button" class="btn btn-sm btn-outline-secondary p-1" disabled title="Field bawaan tidak bisa dihapus" aria-label="Field bawaan tidak bisa dihapus">
                                            <i class="ti ti-trash" aria-hidden="true"></i>
                                        </button>
                                    @else
                                        <button type="button" class="btn btn-sm btn-outline-danger p-1" wire:click="delete({{ $field->id }})" title="Hapus Field" aria-label="Hapus field {{ $field->label }}"
                                            wire:confirm="Hapus field &quot;{{ $field->label }}&quot; dari formulir pendaftaran?">
                                            <i class="ti ti-trash" aria-hidden="true"></i>
                                        </button>
                                    @endif
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @endif
    </div>

    {{-- Modal Form Tambah / Edit Field --}}
    @if ($showFormModal)
        @php $fieldSedangDiedit = $isEditMode ? $this->fields->firstWhere('id', $editingId) : null; @endphp
        <div class="modal fade show d-block" tabindex="-1" role="dialog" aria-modal="true" style="background-color: rgba(0,0,0,0.5);" wire:keydown.escape="closeFormModal">
            <div class="modal-dialog modal-dialog-centered modal-dialog-scrollable modal-lg">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title fw-semibold">
                            {{ $isEditMode ? 'Edit Field Pendaftaran' : 'Tambah Field Pendaftaran' }}
                        </h5>
                        <button type="button" class="btn-close" wire:click="closeFormModal" aria-label="Tutup"></button>
                    </div>
                    <form wire:submit="save">
                        <div class="modal-body p-4" style="max-height: 70vh; overflow-y: auto;">
                            @if ($fieldSedangDiedit?->is_builtin)
                                <div class="alert alert-info py-2 px-3 mb-3 small border-0 bg-info-subtle text-info">
                                    <i class="ti ti-info-circle me-1"></i>
                                    Ini field bawaan sistem. Label, wajib, status, dan petunjuknya boleh diubah;
                                    tipenya terkunci karena nilainya dipakai halaman publik.
                                </div>
                            @endif

                            <div class="mb-3">
                                <label for="field_label" class="form-label fw-semibold">Label Field <span class="text-danger">*</span></label>
                                <input type="text" id="field_label" class="form-control @error('label') is-invalid @enderror" wire:model="label" placeholder="Misal: Asal Kabupaten / Kota" required>
                                @error('label') <div class="invalid-feedback">{{ $message }}</div> @enderror
                                <div class="form-text">Pertanyaan yang dibaca pendaftar di formulir.</div>
                            </div>

                            <div class="mb-3">
                                <label for="field_type" class="form-label fw-semibold">Tipe Field <span class="text-danger">*</span></label>
                                <select id="field_type" class="form-select @error('type') is-invalid @enderror" wire:model.live="type" @disabled($fieldSedangDiedit?->is_builtin)>
                                    @foreach ($tipeLabel as $nilai => $teks)
                                        <option value="{{ $nilai }}">{{ $teks }}</option>
                                    @endforeach
                                </select>
                                @error('type') <div class="invalid-feedback">{{ $message }}</div> @enderror
                            </div>

                            @if ($type === 'select')
                                <div class="mb-3">
                                    <label for="field_options" class="form-label fw-semibold">Pilihan <span class="text-danger">*</span></label>
                                    <textarea id="field_options" class="form-control @error('optionsText') is-invalid @enderror" rows="5" wire:model="optionsText"
                                        placeholder="Putra | Beregu Putra&#10;Putri | Beregu Putri&#10;Campuran"></textarea>
                                    @error('optionsText') <div class="invalid-feedback">{{ $message }}</div> @enderror
                                    <div class="form-text">
                                        Satu pilihan per baris dengan format <code>nilai | label</code> (label boleh dikosongkan bila sama dengan nilainya).
                                    </div>
                                </div>
                            @endif

                            @if ($type === 'wilayah')
                                <div class="mb-3">
                                    <label for="field_wilayah" class="form-label fw-semibold">Tingkat Wilayah <span class="text-danger">*</span></label>
                                    <select id="field_wilayah" class="form-select @error('wilayahLevel') is-invalid @enderror" wire:model="wilayahLevel">
                                        <option value="auto">Ikut tingkat lomba event</option>
                                        <option value="provinsi">Provinsi saja</option>
                                        <option value="kabupaten">Provinsi + Kabupaten/Kota</option>
                                        <option value="kecamatan">Provinsi + Kabupaten/Kota + Kecamatan</option>
                                    </select>
                                    @error('wilayahLevel') <div class="invalid-feedback">{{ $message }}</div> @enderror
                                    <div class="form-text">
                                        Daftar diambil dari <code>api.datawilayah.com</code>. Pilihan <em>Ikut tingkat lomba</em> menyesuaikan otomatis dengan tingkat event.
                                    </div>
                                </div>
                            @endif

                            @if (in_array($type, ['file', 'image'], true))
                                <div class="mb-3">
                                    <label for="field_max_kb" class="form-label fw-semibold">Batas Ukuran (KB) <span class="text-muted fw-normal">(Opsional)</span></label>
                                    <input type="number" id="field_max_kb" class="form-control @error('max_kb') is-invalid @enderror" wire:model="max_kb" placeholder="5120" min="1">
                                    @error('max_kb') <div class="invalid-feedback">{{ $message }}</div> @enderror
                                    <div class="form-text">
                                        Kosongkan untuk batas bawaan 5 MB.
                                        {{ $type === 'image' ? 'Hanya berkas gambar yang diterima.' : 'Berkas PDF, JPG, atau PNG.' }}
                                    </div>
                                </div>
                            @endif

                            <div class="mb-3">
                                <label for="field_help" class="form-label fw-semibold">Petunjuk <span class="text-muted fw-normal">(Opsional)</span></label>
                                <input type="text" id="field_help" class="form-control @error('help_text') is-invalid @enderror" wire:model="help_text" placeholder="Misal: Ditulis lengkap, mis. Kabupaten Bogor">
                                @error('help_text') <div class="invalid-feedback">{{ $message }}</div> @enderror
                                <div class="form-text">Teks kecil di bawah input formulir pendaftaran.</div>
                            </div>

                            @if (! in_array($type, ['file', 'image', 'wilayah'], true))
                                <div class="mb-3">
                                    <label for="field_default" class="form-label fw-semibold">Nilai Awal <span class="text-muted fw-normal">(Opsional)</span></label>
                                    <input type="text" id="field_default" class="form-control @error('default_value') is-invalid @enderror" wire:model="default_value" placeholder="Misal: Kabupaten Lampung Selatan">
                                    @error('default_value') <div class="invalid-feedback">{{ $message }}</div> @enderror
                                    <div class="form-text">Terisi otomatis di formulir, pendaftar masih bisa mengubahnya.</div>
                                </div>
                            @endif

                            <hr class="my-3">

                            <div class="form-check mb-2">
                                <input type="checkbox" class="form-check-input" id="field-required" wire:model="is_required">
                                <label class="form-check-label fw-semibold" for="field-required">Wajib diisi pendaftar</label>
                            </div>

                            <div class="form-check">
                                <input type="checkbox" class="form-check-input" id="field-active" wire:model="is_active">
                                <label class="form-check-label fw-semibold" for="field-active">Tampilkan di formulir pendaftaran</label>
                                <div class="form-text">
                                    Mematikan field menyembunyikannya dari formulir, namun jawaban yang sudah masuk tetap tersimpan.
                                </div>
                            </div>
                        </div>
                        <div class="modal-footer">
                            <button type="button" class="btn btn-light" wire:click="closeFormModal">Batal</button>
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
                </div>
            </div>
        </div>
    @endif
</div>
