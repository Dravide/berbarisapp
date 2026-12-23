<div>
    <div class="card bg-info-subtle shadow-none position-relative overflow-hidden mb-4">
        <div class="card-body px-4 py-3">
            <div class="row align-items-center">
                <div class="col-9">
                    <h4 class="fw-semibold mb-8">Rekening Bank</h4>
                    <nav aria-label="breadcrumb">
                        <ol class="breadcrumb">
                            <li class="breadcrumb-item"><a class="text-muted text-decoration-none" href="{{ route('dashboard') }}">Home</a></li>
                            <li class="breadcrumb-item">Pengaturan Event</li>
                            <li class="breadcrumb-item active" aria-current="page">Rekening Bank</li>
                        </ol>
                    </nav>
                </div>
                <div class="col-3 text-end mb-n5">
                    <img src="{{ asset('templates/assets/images/breadcrumb/ChatBc.png') }}" alt="" class="img-fluid mb-n4" style="max-height: 80px;" />
                </div>
            </div>
        </div>
    </div>

    <div class="row g-4">
        <div class="col-lg-5">
            <div class="card w-100 mb-0">
                <div class="card-body p-4">
                    <div class="mb-3">
                        <h5 class="card-title fw-semibold mb-1">
                            {{ $isEditMode ? 'Edit Rekening' : 'Tambah Rekening' }}
                        </h5>
                        <p class="text-muted small mb-0">Rekening aktif akan ditampilkan kepada peserta pada instruksi pembayaran.</p>
                    </div>

                    <form wire:submit="save">
                        <div class="mb-3">
                            <label for="bank_name" class="form-label fw-semibold">Nama Bank <span class="text-danger">*</span></label>
                            <input type="text" id="bank_name" class="form-control @error('bank_name') is-invalid @enderror" wire:model="bank_name" placeholder="Contoh: BCA, Mandiri, BRI" required>
                            @error('bank_name') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>
                        <div class="mb-3">
                            <label for="account_number" class="form-label fw-semibold">Nomor Rekening <span class="text-danger">*</span></label>
                            <input type="text" id="account_number" class="form-control font-monospace @error('account_number') is-invalid @enderror" wire:model="account_number" placeholder="Contoh: 1234567890" required>
                            @error('account_number') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>
                        <div class="mb-3">
                            <label for="account_name" class="form-label fw-semibold">Atas Nama <span class="text-danger">*</span></label>
                            <input type="text" id="account_name" class="form-control @error('account_name') is-invalid @enderror" wire:model="account_name" placeholder="Contoh: Panitia Lomba..." required>
                            @error('account_name') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>
                        <div class="mb-4">
                            <div class="form-check form-switch">
                                <input class="form-check-input" type="checkbox" wire:model.live="is_active" id="isActive">
                                <label class="form-check-label" for="isActive">Aktif (ditampilkan ke peserta)</label>
                            </div>
                        </div>
                        <div class="d-flex flex-wrap gap-2">
                            <button type="submit" class="btn btn-primary" wire:loading.attr="disabled" wire:target="save">
                                <span wire:loading.remove wire:target="save">
                                    <i class="ti ti-device-floppy me-1"></i> {{ $isEditMode ? 'Perbarui Rekening' : 'Simpan Rekening' }}
                                </span>
                                <span wire:loading wire:target="save">
                                    <span class="spinner-border spinner-border-sm me-1" role="status" aria-hidden="true"></span> Menyimpan...
                                </span>
                            </button>
                            @if ($isEditMode)
                                <button type="button" class="btn btn-light" wire:click="resetForm">Batal</button>
                            @endif
                        </div>
                    </form>
                </div>
            </div>
        </div>

        <div class="col-lg-7">
            <div class="card w-100 mb-0">
                <div class="card-body p-4 pb-3 d-flex align-items-center justify-content-between gap-2">
                    <div>
                        <h5 class="card-title fw-semibold mb-1">Daftar Rekening</h5>
                        <p class="text-muted small mb-0">Klik status untuk mengaktifkan atau menonaktifkan rekening.</p>
                    </div>
                    <span class="badge bg-primary-subtle text-primary rounded-pill px-3 py-2">
                        {{ $this->accounts->count() }} Rekening
                    </span>
                </div>
                <div class="table-responsive">
                    <table class="table align-middle text-nowrap mb-0">
                        <thead class="table-light">
                            <tr>
                                <th class="border-bottom-0 ps-4"><h6 class="fw-semibold mb-0">Bank</h6></th>
                                <th class="border-bottom-0"><h6 class="fw-semibold mb-0">Nomor Rekening</h6></th>
                                <th class="border-bottom-0"><h6 class="fw-semibold mb-0">Atas Nama</h6></th>
                                <th class="border-bottom-0 text-center"><h6 class="fw-semibold mb-0">Status</h6></th>
                                <th class="border-bottom-0 text-end pe-4"><h6 class="fw-semibold mb-0">Aksi</h6></th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($this->accounts as $acc)
                                <tr>
                                    <td class="ps-4 fw-semibold">{{ $acc->bank_name }}</td>
                                    <td class="font-monospace">{{ $acc->account_number }}</td>
                                    <td>{{ $acc->account_name }}</td>
                                    <td class="text-center">
                                        <button type="button"
                                            class="btn btn-sm {{ $acc->is_active ? 'btn-outline-success' : 'btn-outline-secondary' }}"
                                            wire:click="toggleActive({{ $acc->id }})"
                                            title="Ubah status aktif rekening">
                                            {{ $acc->is_active ? 'Aktif' : 'Nonaktif' }}
                                        </button>
                                    </td>
                                    <td class="text-end pe-4">
                                        <button type="button" class="btn btn-sm btn-outline-primary me-1" wire:click="edit({{ $acc->id }})" aria-label="Edit rekening {{ $acc->bank_name }}">
                                            <i class="ti ti-edit" aria-hidden="true"></i>
                                        </button>
                                        <button type="button" class="btn btn-sm btn-outline-danger" wire:click="delete({{ $acc->id }})"
                                            wire:confirm="Hapus rekening ini?" aria-label="Hapus rekening {{ $acc->bank_name }}">
                                            <i class="ti ti-trash" aria-hidden="true"></i>
                                        </button>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="5" class="text-center py-5">
                                        <i class="ti ti-building-bank fs-10 text-muted d-block mb-3" aria-hidden="true"></i>
                                        <h6 class="fw-semibold text-muted mb-1">Belum ada rekening terdaftar</h6>
                                        <p class="text-muted small mb-0">Tambahkan rekening melalui form di samping untuk pembayaran pendaftaran.</p>
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>
