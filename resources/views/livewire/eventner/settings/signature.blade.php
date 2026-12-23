<div>
    <div class="card bg-info-subtle shadow-none position-relative overflow-hidden mb-4">
        <div class="card-body px-4 py-3">
            <div class="row align-items-center">
                <div class="col-9">
                    <h4 class="fw-semibold mb-8">TTD &amp; Stempel</h4>
                    <nav aria-label="breadcrumb">
                        <ol class="breadcrumb">
                            <li class="breadcrumb-item"><a class="text-muted text-decoration-none" href="{{ route('dashboard') }}">Home</a></li>
                            <li class="breadcrumb-item">Pengaturan Event</li>
                            <li class="breadcrumb-item active" aria-current="page">TTD &amp; Stempel</li>
                        </ol>
                    </nav>
                </div>
                <div class="col-3 text-end mb-n5">
                    <img src="{{ asset('templates/assets/images/breadcrumb/ChatBc.png') }}" alt="" class="img-fluid mb-n4" style="max-height: 80px;" />
                </div>
            </div>
        </div>
    </div>

    <div class="alert alert-light border small mb-4">
        <i class="ti ti-info-circle me-1 text-primary"></i>
        Stempel terpilih dipakai pada kolom <strong>Penerima Pembayaran</strong> di kwitansi/invoice PDF.
        Kolom <strong>Ketua Pelaksana</strong> otomatis memakai QR event.
    </div>

    <div class="row g-4">
        <div class="col-lg-5">
            <div class="card w-100 mb-0">
                <div class="card-body p-4">
                    <div class="mb-3">
                        <h5 class="card-title fw-semibold mb-1">Unggah TTD / Stempel</h5>
                        <p class="text-muted small mb-0">Gunakan berkas PNG berlatar transparan agar hasil cetak rapi.</p>
                    </div>

                    <form wire:submit="save">
                        <div class="mb-3">
                            <label for="signature_name" class="form-label fw-semibold">Nama <span class="text-danger">*</span></label>
                            <input type="text" id="signature_name" class="form-control @error('name') is-invalid @enderror" wire:model="name" placeholder="Contoh: Stempel Panitia, TTD Ketua Panitia" required>
                            @error('name') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>

                        <div class="mb-4">
                            <label for="signature_image" class="form-label fw-semibold">File PNG <span class="text-danger">*</span></label>
                            <div class="ev-upload-zone">
                                @if ($image)
                                    <div class="ev-checkerboard rounded border p-2">
                                        <img src="{{ $image->temporaryUrl() }}" alt="Pratinjau TTD atau stempel" style="max-height: 110px; max-width: 100%;">
                                    </div>
                                @else
                                    <i class="ti ti-signature fs-8 text-muted" aria-hidden="true"></i>
                                @endif

                                <label for="signature_image" class="btn btn-outline-primary btn-sm">
                                    <i class="ti ti-upload me-1"></i> Pilih File PNG
                                </label>
                                <input type="file" id="signature_image" class="d-none" wire:model="image" accept="image/png">

                                <div wire:loading wire:target="image" class="text-primary small">
                                    <span class="spinner-border spinner-border-sm me-1" role="status" aria-hidden="true"></span> Memuat pratinjau...
                                </div>
                                @error('image') <span class="text-danger small">{{ $message }}</span> @enderror
                                <small class="text-muted">PNG transparan disarankan, tinggi minimal 300px, maksimal 2MB.</small>
                            </div>
                        </div>

                        <button type="submit" class="btn btn-primary" wire:loading.attr="disabled" wire:target="save,image">
                            <span wire:loading.remove wire:target="save">
                                <i class="ti ti-cloud-upload me-1"></i> Unggah
                            </span>
                            <span wire:loading wire:target="save">
                                <span class="spinner-border spinner-border-sm me-1" role="status" aria-hidden="true"></span> Mengunggah...
                            </span>
                        </button>
                    </form>
                </div>
            </div>
        </div>

        <div class="col-lg-7">
            <div class="card w-100 mb-0">
                <div class="card-body p-4">
                    <div class="d-flex align-items-center justify-content-between gap-2 mb-3">
                        <div>
                            <h5 class="card-title fw-semibold mb-1">Galeri TTD / Stempel</h5>
                            <p class="text-muted small mb-0">Pilih satu stempel aktif untuk dicetak pada dokumen pembayaran.</p>
                        </div>
                        <span class="badge bg-primary-subtle text-primary rounded-pill px-3 py-2">
                            {{ $this->signatures->count() }} Berkas
                        </span>
                    </div>

                    @if ($this->signatures->isEmpty())
                        <div class="text-center py-5">
                            <i class="ti ti-signature-off fs-10 text-muted d-block mb-3" aria-hidden="true"></i>
                            <h6 class="fw-semibold text-muted mb-1">Belum ada TTD atau stempel</h6>
                            <p class="text-muted small mb-0">Unggah file PNG di panel sebelah kiri untuk mulai menggunakan fitur ini.</p>
                        </div>
                    @else
                        <div class="row g-3">
                            @foreach ($this->signatures as $sig)
                                <div class="col-md-6">
                                    <div class="card h-100 mb-0 {{ $sig->id === $activeSignatureId ? 'border-primary border-2' : 'border' }}">
                                        <div class="card-body text-center ev-checkerboard d-flex align-items-center justify-content-center" style="min-height: 140px;">
                                            <img src="{{ asset('storage/' . $sig->image) }}" alt="{{ $sig->name }}" style="max-height: 110px; max-width: 100%;">
                                        </div>
                                        <div class="card-footer d-flex justify-content-between align-items-center gap-2">
                                            <span class="fw-semibold small text-truncate">{{ $sig->name }}</span>
                                            <div class="d-flex align-items-center gap-1 flex-shrink-0">
                                                @if ($sig->id === $activeSignatureId)
                                                    <span class="badge rounded-pill bg-success-subtle text-success px-3 py-2">
                                                        <i class="ti ti-checks me-1"></i> Aktif
                                                    </span>
                                                @else
                                                    <button type="button" class="btn btn-sm btn-outline-primary" wire:click="selectSignature({{ $sig->id }})" title="Pakai stempel ini">
                                                        <i class="ti ti-check me-1"></i> Pakai
                                                    </button>
                                                @endif
                                                <button type="button" class="btn btn-sm btn-outline-danger" wire:click="delete({{ $sig->id }})" wire:confirm="Yakin ingin menghapus TTD/Stempel ini?" aria-label="Hapus {{ $sig->name }}">
                                                    <i class="ti ti-trash" aria-hidden="true"></i>
                                                </button>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>
