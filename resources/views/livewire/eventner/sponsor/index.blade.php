<div>
    <div class="card bg-info-subtle shadow-none position-relative overflow-hidden mb-4">
        <div class="card-body px-4 py-3">
            <div class="row align-items-center">
                <div class="col-9">
                    <h4 class="fw-semibold mb-8">Sponsor &amp; Media Partner</h4>
                    <nav aria-label="breadcrumb">
                        <ol class="breadcrumb">
                            <li class="breadcrumb-item"><a class="text-muted text-decoration-none" href="{{ route('dashboard') }}">Home</a></li>
                            <li class="breadcrumb-item active" aria-current="page">Sponsor &amp; Media Partner</li>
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
        {{-- Panel List Sponsor --}}
        <div class="col-lg-8">
            <div class="card w-100 mb-4">
                <div class="card-body p-4 pb-3 d-flex flex-wrap align-items-center justify-content-between gap-2">
                    <div>
                        <h5 class="card-title fw-semibold mb-1">Daftar Sponsor</h5>
                        <p class="text-muted small mb-0">Kelola logo perusahaan, media partner, dan urutan tampil di halaman publik.</p>
                    </div>
                </div>

                @if($sponsors->isEmpty())
                    <div class="card-body text-center py-5">
                        <i class="ti ti-award fs-10 text-muted d-block mb-3" aria-hidden="true"></i>
                        <h5 class="fw-semibold text-muted mb-1">Belum ada Sponsor / Media Partner</h5>
                        <p class="text-muted small mb-0">Tambahkan logo perusahaan, link sosmed/website, dan posisikan di urutan yang tepat.</p>
                    </div>
                @else
                    <div class="table-responsive">
                        <table class="table align-middle text-nowrap mb-0 w-100">
                            <thead class="table-light">
                                <tr>
                                    <th class="border-bottom-0 ps-4"><h6 class="fw-semibold mb-0">Logo</h6></th>
                                    <th class="border-bottom-0"><h6 class="fw-semibold mb-0">Nama Sponsor</h6></th>
                                    <th class="border-bottom-0"><h6 class="fw-semibold mb-0">Tipe</h6></th>
                                    <th class="border-bottom-0 text-center"><h6 class="fw-semibold mb-0">Urutan</h6></th>
                                    <th class="border-bottom-0 text-center"><h6 class="fw-semibold mb-0">Status</h6></th>
                                    <th class="border-bottom-0 text-end pe-4"><h6 class="fw-semibold mb-0">Aksi</h6></th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($sponsors as $sponsor)
                                    <tr wire:key="sponsor-{{ $sponsor->id }}">
                                        <td class="ps-4">
                                            @if($sponsor->logo)
                                                <img src="{{ asset('storage/' . $sponsor->logo) }}" alt="{{ $sponsor->name }}" class="object-fit-contain rounded border bg-body-tertiary" style="width: 48px; height: 48px;">
                                            @else
                                                <div class="bg-body-tertiary rounded d-flex align-items-center justify-content-center border" style="width: 48px; height: 48px;">
                                                    <i class="ti ti-photo text-muted fs-5" aria-hidden="true"></i>
                                                </div>
                                            @endif
                                        </td>
                                        <td>
                                            <div class="fw-semibold text-body mb-1">{{ $sponsor->name }}</div>
                                            @if($sponsor->link)
                                                <a href="{{ $sponsor->link }}" target="_blank" rel="noopener" class="small text-muted text-decoration-underline">
                                                    <i class="ti ti-link" aria-hidden="true"></i> {{ Str::limit($sponsor->link, 30) }}
                                                </a>
                                            @else
                                                <span class="small text-muted">Belum ada tautan</span>
                                            @endif
                                        </td>
                                        <td>
                                            <span class="badge rounded-pill bg-primary-subtle text-primary text-uppercase">{{ $sponsor->type }}</span>
                                        </td>
                                        <td class="text-center">
                                            <span class="fw-semibold text-body">{{ $sponsor->sort_order }}</span>
                                        </td>
                                        <td class="text-center">
                                            <button type="button" wire:click="toggleActive({{ $sponsor->id }})" class="btn btn-sm border-0 p-0 bg-transparent" title="{{ $sponsor->is_active ? 'Klik untuk menonaktifkan' : 'Klik untuk mengaktifkan' }}" aria-label="Ubah status {{ $sponsor->name }}">
                                                @if($sponsor->is_active)
                                                    <span class="badge rounded-pill bg-success-subtle text-success">Aktif</span>
                                                @else
                                                    <span class="badge rounded-pill bg-danger-subtle text-danger">Nonaktif</span>
                                                @endif
                                            </button>
                                        </td>
                                        <td class="text-end pe-4">
                                            <button type="button" class="btn btn-sm btn-outline-primary p-1 me-1" wire:click="edit({{ $sponsor->id }})" title="Edit Sponsor" aria-label="Edit sponsor {{ $sponsor->name }}">
                                                <i class="ti ti-edit" aria-hidden="true"></i>
                                            </button>
                                            <button type="button" class="btn btn-sm btn-outline-danger p-1" wire:click="delete({{ $sponsor->id }})" title="Hapus Sponsor" aria-label="Hapus sponsor {{ $sponsor->name }}" wire:confirm="Hapus sponsor ini?">
                                                <i class="ti ti-trash" aria-hidden="true"></i>
                                            </button>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                    @if($sponsors->hasPages())
                        <div class="card-body pt-3 pb-4">
                            {{ $sponsors->links() }}
                        </div>
                    @endif
                @endif
            </div>
        </div>

        {{-- Panel Form Sponsor --}}
        <div class="col-lg-4">
            <div class="card w-100 mb-4">
                <div class="card-body p-4">
                    <h5 class="card-title fw-semibold mb-1">{{ $isEditMode ? 'Edit Sponsor / Partner' : 'Tambah Sponsor / Partner' }}</h5>
                    <p class="text-muted small mb-4">Isi data sponsor atau media partner yang mendukung acara Anda.</p>

                    <form wire:submit="save">
                        <div class="mb-3">
                            <label for="sponsor_name" class="form-label fw-semibold">Nama Sponsor / Perusahaan / Partner <span class="text-danger">*</span></label>
                            <input type="text" id="sponsor_name" class="form-control @error('name') is-invalid @enderror" wire:model="name" placeholder="Misal: PT. Sampoerna Bakti" required>
                            @error('name') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>

                        <div class="mb-3">
                            <label for="sponsor_type" class="form-label fw-semibold">Kategori / Tipe <span class="text-danger">*</span></label>
                            <select id="sponsor_type" class="form-select @error('type') is-invalid @enderror" wire:model="type" required>
                                <option value="sponsor">Sponsor Utama</option>
                                <option value="gold">Sponsor Emas (Gold)</option>
                                <option value="silver">Sponsor Perak (Silver)</option>
                                <option value="bronze">Sponsor Perunggu (Bronze)</option>
                                <option value="medpart">Media Partner</option>
                                <option value="partner">Event Partner</option>
                                <option value="supporting">Supporting Partner</option>
                            </select>
                            @error('type') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>

                        <div class="mb-3">
                            <label for="sponsor_link" class="form-label fw-semibold">Link Website / Instagram <span class="text-muted fw-normal">(Opsional)</span></label>
                            <input type="url" id="sponsor_link" class="form-control @error('link') is-invalid @enderror" wire:model="link" placeholder="https://instagram.com/sponsor">
                            @error('link') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>

                        <div class="mb-3">
                            <label for="sponsor_sort_order" class="form-label fw-semibold">Urutan Tampil</label>
                            <input type="number" id="sponsor_sort_order" class="form-control @error('sort_order') is-invalid @enderror" wire:model="sort_order" min="0">
                            <div class="form-text">Angka lebih kecil tampil paling pertama.</div>
                            @error('sort_order') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>

                        <div class="mb-4">
                            <label for="sponsor_logo" class="form-label fw-semibold">Logo Partner / Sponsor</label>
                            <div class="ev-upload-zone">
                                <div class="ev-upload-preview-square">
                                    @if ($logo && $logo->isPreviewable())
                                        <img src="{{ $logo->temporaryUrl() }}" alt="Preview logo baru">
                                    @elseif ($currentLogoPath)
                                        <img src="{{ asset('storage/' . $currentLogoPath) }}" alt="Logo saat ini">
                                    @else
                                        <div class="text-muted text-center px-2">
                                            <i class="ti ti-photo fs-7 d-block mb-1" aria-hidden="true"></i>
                                            <span class="small">Belum ada logo</span>
                                        </div>
                                    @endif
                                </div>

                                <label for="sponsor_logo" class="btn btn-outline-primary btn-sm">
                                    <i class="ti ti-upload me-1"></i> Pilih Logo
                                </label>
                                <input type="file" id="sponsor_logo" class="d-none @error('logo') is-invalid @enderror" wire:model="logo" accept="image/*">

                                <div wire:loading wire:target="logo" class="text-primary small">
                                    <span class="spinner-border spinner-border-sm me-1" role="status" aria-hidden="true"></span> Mengunggah logo...
                                </div>
                                @error('logo') <div class="text-danger small">{{ $message }}</div> @enderror
                            </div>
                        </div>

                        <div class="d-flex gap-2">
                            @if($isEditMode)
                                <button type="button" class="btn btn-light flex-fill" wire:click="resetForm">Batal</button>
                            @endif
                            <button type="submit" class="btn btn-primary flex-fill" wire:loading.attr="disabled" wire:target="save,logo">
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
    </div>
</div>
