<div>
    <div class="card bg-info-subtle shadow-none position-relative overflow-hidden mb-4">
        <div class="card-body px-4 py-3">
            <div class="row align-items-center">
                <div class="col-9">
                    <h4 class="fw-semibold mb-8">Galeri Foto</h4>
                    <nav aria-label="breadcrumb">
                        <ol class="breadcrumb">
                            <li class="breadcrumb-item"><a class="text-muted text-decoration-none" href="{{ route('dashboard') }}">Home</a></li>
                            <li class="breadcrumb-item active" aria-current="page">Galeri Foto</li>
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
                    <h5 class="card-title fw-semibold mb-1">Upload Foto</h5>
                    <p class="text-muted small mb-4">Unggah foto dokumentasi kegiatan untuk ditampilkan di galeri halaman publik.</p>

                    {{-- Tanpa `wire:confirm`: layouts/admin.blade.php menimpa
                         window.confirm dan melanjutkan aksinya dengan
                         `dispatchEvent(new MouseEvent('click'))`. Klik sintetis di
                         elemen <form> tidak pernah memicu submit, jadi konfirmasi
                         di sini membuat unggahan batal diam-diam tanpa satu pun
                         permintaan ke server. Foto sudah tampil pratinjaunya
                         sebelum diunggah, dan bisa dihapus setelahnya. --}}
                    <form wire:submit="unggahFoto">
                        <div class="mb-3">
                            <label for="gallery_new_image" class="form-label fw-semibold">Berkas Foto <span class="text-danger">*</span></label>
                            <div class="ev-upload-zone">
                                {{--
                                    `temporaryUrl()` melempar FileNotPreviewableException
                                    untuk berkas yang bukan gambar, dan itu bukan cuma
                                    soal panitia memilih PDF lewat drag-drop. Ekstensi
                                    jpg/png belum tentu benar isinya, jadi yang dijaga
                                    di sini `isPreviewable()`, bukan nama berkasnya.
                                --}}
                                @if($newImage && $newImage->isPreviewable())
                                    <img src="{{ $newImage->temporaryUrl() }}" alt="Pratinjau foto baru" class="img-fluid rounded border" style="max-height: 150px;">
                                @elseif($newImage)
                                    <div class="text-primary small">
                                        <i class="ti ti-file me-1" aria-hidden="true"></i>{{ $newImage->getClientOriginalName() }} siap diunggah
                                    </div>
                                @else
                                    <div class="text-muted">
                                        <i class="ti ti-photo fs-7 d-block mb-1" aria-hidden="true"></i>
                                        <span class="small">Pilih foto untuk pratinjau</span>
                                    </div>
                                @endif

                                <label for="gallery_new_image" class="btn btn-outline-primary btn-sm">
                                    <i class="ti ti-upload me-1"></i> Pilih Foto
                                </label>
                                <input type="file" id="gallery_new_image" wire:model="newImage" class="d-none @error('newImage') is-invalid @enderror" accept="image/*">

                                <div wire:loading wire:target="newImage" class="text-primary small">
                                    <span class="spinner-border spinner-border-sm me-1" role="status" aria-hidden="true"></span> Mengunggah...
                                </div>
                                @error('newImage') <div class="text-danger small">{{ $message }}</div> @enderror
                                <small class="text-muted">Format JPG, PNG, atau WebP.</small>
                            </div>
                        </div>

                        <div class="mb-4">
                            <label for="gallery_caption" class="form-label fw-semibold">Keterangan <span class="text-muted fw-normal">(Opsional)</span></label>
                            <input type="text" id="gallery_caption" class="form-control @error('caption') is-invalid @enderror" wire:model="caption" placeholder="Keterangan (opsional)">
                            @error('caption') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>

                        <button type="submit" class="btn btn-primary w-100" wire:loading.attr="disabled" wire:target="newImage,unggahFoto">
                            <span wire:loading.remove wire:target="unggahFoto">
                                <i class="ti ti-upload me-1"></i> Upload
                            </span>
                            <span wire:loading wire:target="unggahFoto">
                                <span class="spinner-border spinner-border-sm me-1" role="status" aria-hidden="true"></span> Menyimpan...
                            </span>
                        </button>
                    </form>
                </div>
            </div>
        </div>

        <div class="col-lg-8">
            <div class="card w-100 mb-4">
                <div class="card-body p-4">
                    <div class="d-flex flex-wrap align-items-center justify-content-between gap-2 mb-3">
                        <div>
                            <h5 class="card-title fw-semibold mb-1">Daftar Foto</h5>
                            <p class="text-muted small mb-0">Foto yang telah diunggah ke galeri event.</p>
                        </div>
                        <span class="badge rounded-pill bg-primary-subtle text-primary px-3 py-2">
                            {{ $images->count() }} Foto
                        </span>
                    </div>

                    @if($images->isEmpty())
                        <div class="text-center py-5">
                            <i class="ti ti-photo fs-10 text-muted d-block mb-3" aria-hidden="true"></i>
                            <h5 class="fw-semibold text-muted mb-1">Belum ada foto</h5>
                            <p class="text-muted small mb-0">Unggah foto pertama Anda melalui panel di samping.</p>
                        </div>
                    @else
                        <div class="row g-3 row-cols-2 row-cols-md-3">
                            @foreach($images as $img)
                                <div class="col" wire:key="gallery-{{ $img->id }}">
                                    <div class="position-relative rounded border overflow-hidden h-100 bg-body-tertiary">
                                        <img src="{{ asset('storage/' . $img->image) }}" class="w-100 d-block" style="height: 140px; object-fit: cover;" alt="{{ $img->caption ?? 'Foto galeri event' }}">
                                        <button type="button" class="btn btn-danger btn-sm position-absolute top-0 end-0 m-2 p-1" wire:click="delete({{ $img->id }})" wire:confirm="Hapus foto ini?" title="Hapus foto" aria-label="Hapus foto {{ $img->caption ?? '' }}">
                                            <i class="ti ti-trash" aria-hidden="true"></i>
                                        </button>
                                        @if($img->caption)
                                            <div class="p-2 border-top bg-body">
                                                <small class="text-muted d-block text-truncate" title="{{ $img->caption }}">{{ $img->caption }}</small>
                                            </div>
                                        @endif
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
