<div>
    <div class="card bg-info-subtle shadow-none position-relative overflow-hidden mb-4">
        <div class="card-body px-4 py-3">
            <div class="row align-items-center">
                <div class="col-9">
                    <h4 class="fw-semibold mb-8">Juknis &amp; Dokumen</h4>
                    <nav aria-label="breadcrumb">
                        <ol class="breadcrumb">
                            <li class="breadcrumb-item"><a class="text-muted text-decoration-none" href="{{ route('dashboard') }}">Home</a></li>
                            <li class="breadcrumb-item active" aria-current="page">Juknis &amp; Dokumen</li>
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
        <div class="col-lg-4">
            <div class="card w-100 mb-4">
                <div class="card-body p-4">
                    @if($editingId)
                        <h5 class="card-title fw-semibold mb-1">Ubah Dokumen</h5>
                        <p class="text-muted small mb-4">Perbarui judul atau keterangan dokumen yang sudah diunggah.</p>
                        <form wire:submit="simpanPerubahan">
                            <div class="mb-3">
                                <label for="doc_edit_title" class="form-label fw-semibold">Judul <span class="text-danger">*</span></label>
                                <input type="text" id="doc_edit_title" class="form-control @error('title') is-invalid @enderror" wire:model="title" required>
                                @error('title') <div class="invalid-feedback">{{ $message }}</div> @enderror
                            </div>
                            <div class="mb-4">
                                <label for="doc_edit_description" class="form-label fw-semibold">Keterangan <span class="text-muted fw-normal">(Opsional)</span></label>
                                <textarea id="doc_edit_description" class="form-control @error('description') is-invalid @enderror" wire:model="description" rows="3" placeholder="Opsional"></textarea>
                                @error('description') <div class="invalid-feedback">{{ $message }}</div> @enderror
                            </div>
                            <div class="d-flex gap-2">
                                <button type="button" class="btn btn-light" wire:click="batalkan">Batal</button>
                                <button type="submit" class="btn btn-primary flex-fill" wire:loading.attr="disabled" wire:target="simpanPerubahan">
                                    <span wire:loading.remove wire:target="simpanPerubahan">
                                        <i class="ti ti-device-floppy me-1"></i> Simpan
                                    </span>
                                    <span wire:loading wire:target="simpanPerubahan">
                                        <span class="spinner-border spinner-border-sm me-1" role="status" aria-hidden="true"></span> Menyimpan...
                                    </span>
                                </button>
                            </div>
                        </form>
                    @else
                        <h5 class="card-title fw-semibold mb-1">Unggah Dokumen</h5>
                        <p class="text-muted small mb-4">Unggah juknis lomba, jadwal, denah, atau berkas lain untuk halaman publik event.</p>
                        <form wire:submit="unggahDokumen">
                            <div class="mb-3">
                                <label for="doc_title" class="form-label fw-semibold">Judul <span class="text-danger">*</span></label>
                                <input type="text" id="doc_title" class="form-control @error('title') is-invalid @enderror" wire:model="title" placeholder="mis. Juknis PBB Umum" required>
                                @error('title') <div class="invalid-feedback">{{ $message }}</div> @enderror
                            </div>

                            <div class="mb-3">
                                <label for="doc_new_file" class="form-label fw-semibold">Berkas <span class="text-danger">*</span></label>
                                <div class="ev-upload-zone">
                                    {{--
                                        Berkas non-gambar tak punya pratinjau, jadi tanpa
                                        baris ini panitia yang memilih PDF tidak dapat
                                        bukti apa pun bahwa berkasnya sudah terunggah ke
                                        livewire-tmp: layar tampak persis seperti sebelum
                                        memilih berkas.
                                    --}}
                                    @if($newFile && in_array(strtolower($newFile->getClientOriginalExtension()), ['jpg','jpeg','png']))
                                        <img src="{{ $newFile->temporaryUrl() }}" class="img-fluid rounded border" style="max-height: 150px;" alt="Pratinjau berkas">
                                    @elseif($newFile)
                                        <div class="d-flex align-items-center justify-content-center gap-2 text-success small w-100">
                                            <i class="ti ti-circle-check flex-shrink-0" aria-hidden="true"></i>
                                            <span class="text-truncate" title="{{ $newFile->getClientOriginalName() }}">{{ $newFile->getClientOriginalName() }}</span>
                                            <span class="text-muted flex-shrink-0">({{ number_format($newFile->getSize() / 1024, 0, ',', '.') }} KB)</span>
                                        </div>
                                    @else
                                        <div class="text-muted">
                                            <i class="ti ti-file-upload fs-7 d-block mb-1" aria-hidden="true"></i>
                                            <span class="small">Pilih berkas dokumen</span>
                                        </div>
                                    @endif

                                    <label for="doc_new_file" class="btn btn-outline-primary btn-sm">
                                        <i class="ti ti-upload me-1"></i> Pilih Berkas
                                    </label>
                                    <input type="file" id="doc_new_file" class="d-none @error('newFile') is-invalid @enderror" wire:model="newFile"
                                           accept=".pdf,.doc,.docx,.xls,.xlsx,.jpg,.jpeg,.png">

                                    <div wire:loading wire:target="newFile" class="text-primary small">
                                        <span class="spinner-border spinner-border-sm me-1" role="status" aria-hidden="true"></span> Mengunggah...
                                    </div>
                                    @error('newFile') <div class="text-danger small">{{ $message }}</div> @enderror
                                    <small class="text-muted">PDF, Word, Excel, atau gambar. Maksimal 10 MB.</small>
                                </div>
                            </div>

                            <div class="mb-4">
                                <label for="doc_description" class="form-label fw-semibold">Keterangan <span class="text-muted fw-normal">(Opsional)</span></label>
                                <textarea id="doc_description" class="form-control @error('description') is-invalid @enderror" wire:model="description" rows="3" placeholder="Opsional"></textarea>
                                @error('description') <div class="invalid-feedback">{{ $message }}</div> @enderror
                            </div>

                            <button type="submit" class="btn btn-primary w-100" wire:loading.attr="disabled" wire:target="newFile,unggahDokumen">
                                <span wire:loading.remove wire:target="unggahDokumen">
                                    <i class="ti ti-upload me-1"></i> Unggah
                                </span>
                                <span wire:loading wire:target="unggahDokumen">
                                    <span class="spinner-border spinner-border-sm me-1" role="status" aria-hidden="true"></span> Mengunggah...
                                </span>
                            </button>
                        </form>
                    @endif
                </div>
            </div>

            @if($replacingId)
                <div class="card w-100 mb-4">
                    <div class="card-body p-4">
                        <h5 class="card-title fw-semibold mb-1">Ganti Berkas</h5>
                        <p class="text-muted small mb-3">Pilih berkas baru untuk menggantikan dokumen yang dipilih.</p>
                        <form wire:submit="gantiBerkas">
                            <div class="mb-3">
                                <label for="doc_replacement_file" class="form-label fw-semibold">Berkas Pengganti <span class="text-danger">*</span></label>
                                <div class="ev-upload-zone">
                                    @if($replacementFile)
                                        <div class="d-flex align-items-center justify-content-center gap-2 text-success small w-100">
                                            <i class="ti ti-circle-check flex-shrink-0" aria-hidden="true"></i>
                                            <span class="text-truncate" title="{{ $replacementFile->getClientOriginalName() }}">{{ $replacementFile->getClientOriginalName() }}</span>
                                            <span class="text-muted flex-shrink-0">({{ number_format($replacementFile->getSize() / 1024, 0, ',', '.') }} KB)</span>
                                        </div>
                                    @else
                                        <div class="text-muted">
                                            <i class="ti ti-refresh fs-7 d-block mb-1" aria-hidden="true"></i>
                                            <span class="small">Pilih berkas pengganti</span>
                                        </div>
                                    @endif

                                    <label for="doc_replacement_file" class="btn btn-outline-primary btn-sm">
                                        <i class="ti ti-upload me-1"></i> Pilih Berkas
                                    </label>
                                    <input type="file" id="doc_replacement_file" class="d-none @error('replacementFile') is-invalid @enderror" wire:model="replacementFile"
                                           accept=".pdf,.doc,.docx,.xls,.xlsx,.jpg,.jpeg,.png">

                                    <div wire:loading wire:target="replacementFile" class="text-primary small">
                                        <span class="spinner-border spinner-border-sm me-1" role="status" aria-hidden="true"></span> Mengunggah...
                                    </div>
                                    @error('replacementFile') <div class="text-danger small">{{ $message }}</div> @enderror
                                </div>
                            </div>
                            <div class="d-flex gap-2">
                                <button type="button" class="btn btn-light btn-sm" wire:click="batalkanGantiBerkas">Batal</button>
                                <button type="submit" class="btn btn-primary btn-sm flex-fill" wire:loading.attr="disabled" wire:target="replacementFile,gantiBerkas">
                                    <span wire:loading.remove wire:target="gantiBerkas">Simpan Berkas</span>
                                    <span wire:loading wire:target="gantiBerkas">
                                        <span class="spinner-border spinner-border-sm me-1" role="status" aria-hidden="true"></span> Menyimpan...
                                    </span>
                                </button>
                            </div>
                        </form>
                    </div>
                </div>
            @endif
        </div>

        <div class="col-lg-8">
            <div class="card w-100 mb-4">
                <div class="card-body p-4 pb-3 d-flex flex-wrap align-items-center justify-content-between gap-2">
                    <div>
                        <h5 class="card-title fw-semibold mb-1">Daftar Dokumen</h5>
                        <p class="text-muted small mb-0">PDF dan gambar bisa langsung dibuka di halaman publik, sedangkan berkas Office dapat diunduh.</p>
                    </div>
                    <span class="badge rounded-pill bg-primary-subtle text-primary px-3 py-2">
                        {{ $documents->count() }} Dokumen
                    </span>
                </div>

                @if($documents->isEmpty())
                    <div class="card-body text-center py-5">
                        <i class="ti ti-file-text fs-10 text-muted d-block mb-3" aria-hidden="true"></i>
                        <h5 class="fw-semibold text-muted mb-1">Belum ada dokumen</h5>
                        <p class="text-muted small mb-0">Unggah juknis lomba, jadwal, atau denah melalui formulir di samping.</p>
                    </div>
                @else
                    <div class="table-responsive">
                        <table class="table align-middle mb-0 w-100">
                            <thead class="table-light">
                                <tr>
                                    <th class="border-bottom-0 ps-4" style="width: 56px;"><h6 class="fw-semibold mb-0">No</h6></th>
                                    <th class="border-bottom-0"><h6 class="fw-semibold mb-0">Judul</h6></th>
                                    <th class="border-bottom-0" style="width: 96px;"><h6 class="fw-semibold mb-0">Ukuran</h6></th>
                                    <th class="border-bottom-0 text-center" style="width: 96px;"><h6 class="fw-semibold mb-0">Unduhan</h6></th>
                                    <th class="border-bottom-0 text-end pe-4" style="width: 220px;"><h6 class="fw-semibold mb-0">Aksi</h6></th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($documents as $d)
                                    <tr wire:key="doc-{{ $d->id }}">
                                        <td class="ps-4 text-muted">{{ $loop->iteration }}</td>
                                        <td>
                                            <div class="d-flex align-items-start gap-2">
                                                <i class="ti {{ $d->ikon }} fs-5 text-muted mt-1" aria-hidden="true"></i>
                                                <div class="min-w-0">
                                                    <div class="fw-semibold text-body">
                                                        {{ $d->title }}
                                                        @if($d->is_primary)
                                                            <span class="badge bg-primary-subtle text-primary ms-1">Utama</span>
                                                        @endif
                                                    </div>
                                                    <small class="text-muted d-block text-truncate" style="max-width: 260px;" title="{{ $d->original_name }}">{{ $d->original_name }}</small>
                                                    @if($d->description)
                                                        <small class="text-muted d-block">{{ $d->description }}</small>
                                                    @endif
                                                </div>
                                            </div>
                                        </td>
                                        <td class="text-muted small text-nowrap">{{ $d->ukuran_terbaca }}</td>
                                        <td class="text-muted small text-center">{{ $d->download_count }}</td>
                                        <td class="text-end pe-4 text-nowrap">
                                            <div class="btn-group btn-group-sm">
                                                @unless($d->is_primary)
                                                    <button type="button" class="btn btn-outline-primary" title="Jadikan utama" aria-label="Jadikan {{ $d->title }} dokumen utama" wire:click="jadikanUtama({{ $d->id }})"><i class="ti ti-star" aria-hidden="true"></i></button>
                                                @endunless
                                                <button type="button" class="btn btn-outline-secondary" title="Naikkan" aria-label="Naikkan urutan {{ $d->title }}" wire:click="naikkan({{ $d->id }})"><i class="ti ti-arrow-up" aria-hidden="true"></i></button>
                                                <button type="button" class="btn btn-outline-secondary" title="Turunkan" aria-label="Turunkan urutan {{ $d->title }}" wire:click="turunkan({{ $d->id }})"><i class="ti ti-arrow-down" aria-hidden="true"></i></button>
                                                <button type="button" class="btn btn-outline-primary" title="Ubah judul" aria-label="Ubah judul {{ $d->title }}" wire:click="edit({{ $d->id }})"><i class="ti ti-pencil" aria-hidden="true"></i></button>
                                                <button type="button" class="btn btn-outline-primary" title="Ganti berkas" aria-label="Ganti berkas {{ $d->title }}" wire:click="mulaiGantiBerkas({{ $d->id }})"><i class="ti ti-refresh" aria-hidden="true"></i></button>
                                                <button type="button" class="btn btn-outline-danger" title="Hapus" aria-label="Hapus {{ $d->title }}" wire:click="delete({{ $d->id }})" wire:confirm="Hapus dokumen ini? Berkasnya ikut terhapus."><i class="ti ti-trash" aria-hidden="true"></i></button>
                                            </div>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                @endif
            </div>
        </div>
    </div>
</div>
