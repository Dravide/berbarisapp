<div>
    <div class="card bg-info-subtle shadow-none position-relative overflow-hidden mb-4">
        <div class="card-body px-4 py-3">
            <div class="row align-items-center">
                <div class="col-9">
                    <h4 class="fw-semibold mb-8">Tenant / Stand Bazaar</h4>
                    <nav aria-label="breadcrumb">
                        <ol class="breadcrumb">
                            <li class="breadcrumb-item"><a class="text-muted text-decoration-none" href="{{ route('dashboard') }}">Home</a></li>
                            <li class="breadcrumb-item active" aria-current="page">Tenant / Stand Bazaar</li>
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
        {{-- Panel List Tenant --}}
        <div class="col-lg-8">
            <div class="card w-100 mb-4">
                <div class="card-body p-4 pb-3 d-flex flex-wrap align-items-center justify-content-between gap-2">
                    <div>
                        <h5 class="card-title fw-semibold mb-1">Daftar Tenant</h5>
                        <p class="text-muted small mb-0">Kelola stand kuliner, minuman, bazaar, atau booth yang hadir di event Anda.</p>
                    </div>
                </div>

                @if($this->tenants->isEmpty())
                    <div class="card-body text-center py-5">
                        <i class="ti ti-building-store fs-10 text-muted d-block mb-3" aria-hidden="true"></i>
                        <h5 class="fw-semibold text-muted mb-1">Belum ada Tenant / Stand Bazaar</h5>
                        <p class="text-muted small mb-0">Tambahkan stand makanan, minuman, bazaar, atau booth lainnya yang hadir di event Anda.</p>
                    </div>
                @else
                    <div class="table-responsive">
                        <table class="table align-middle text-nowrap mb-0 w-100">
                            <thead class="table-light">
                                <tr>
                                    <th class="border-bottom-0 ps-4"><h6 class="fw-semibold mb-0">Logo</h6></th>
                                    <th class="border-bottom-0"><h6 class="fw-semibold mb-0">Nama Tenant</h6></th>
                                    <th class="border-bottom-0"><h6 class="fw-semibold mb-0">Tipe</h6></th>
                                    <th class="border-bottom-0 text-center"><h6 class="fw-semibold mb-0">Urutan</h6></th>
                                    <th class="border-bottom-0 text-center"><h6 class="fw-semibold mb-0">Status</h6></th>
                                    <th class="border-bottom-0 text-end pe-4"><h6 class="fw-semibold mb-0">Aksi</h6></th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($this->tenants as $tenant)
                                    <tr wire:key="tenant-{{ $tenant->id }}">
                                        <td class="ps-4">
                                            @if($tenant->logo)
                                                <img src="{{ asset('storage/' . $tenant->logo) }}" alt="{{ $tenant->name }}" class="object-fit-contain rounded border bg-body-tertiary" style="width: 48px; height: 48px;">
                                            @else
                                                <div class="bg-body-tertiary rounded d-flex align-items-center justify-content-center border" style="width: 48px; height: 48px;">
                                                    <i class="ti ti-building-store text-muted fs-5" aria-hidden="true"></i>
                                                </div>
                                            @endif
                                        </td>
                                        <td>
                                            <div class="fw-semibold text-body mb-1">{{ $tenant->name }}</div>
                                            @if($tenant->description)
                                                <span class="small text-muted">{{ Str::limit($tenant->description, 40) }}</span>
                                            @else
                                                <span class="small text-muted">-</span>
                                            @endif
                                        </td>
                                        <td>
                                            <span class="badge rounded-pill bg-warning-subtle text-warning text-uppercase">{{ $tenant->type }}</span>
                                        </td>
                                        <td class="text-center">
                                            <span class="fw-semibold text-body">{{ $tenant->sort_order }}</span>
                                        </td>
                                        <td class="text-center">
                                            <button type="button" wire:click="toggleActive({{ $tenant->id }})" class="btn btn-sm border-0 p-0 bg-transparent" title="{{ $tenant->is_active ? 'Klik untuk menonaktifkan' : 'Klik untuk mengaktifkan' }}" aria-label="Ubah status {{ $tenant->name }}">
                                                @if($tenant->is_active)
                                                    <span class="badge rounded-pill bg-success-subtle text-success">Aktif</span>
                                                @else
                                                    <span class="badge rounded-pill bg-danger-subtle text-danger">Nonaktif</span>
                                                @endif
                                            </button>
                                        </td>
                                        <td class="text-end pe-4">
                                            <button type="button" class="btn btn-sm btn-outline-primary p-1 me-1" wire:click="edit({{ $tenant->id }})" title="Edit Tenant" aria-label="Edit tenant {{ $tenant->name }}">
                                                <i class="ti ti-edit" aria-hidden="true"></i>
                                            </button>
                                            <button type="button" class="btn btn-sm btn-outline-danger p-1" wire:click="delete({{ $tenant->id }})" title="Hapus Tenant" aria-label="Hapus tenant {{ $tenant->name }}" wire:confirm="Hapus tenant ini?">
                                                <i class="ti ti-trash" aria-hidden="true"></i>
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

        {{-- Panel Form Tenant --}}
        <div class="col-lg-4">
            <div class="card w-100 mb-4">
                <div class="card-body p-4">
                    <h5 class="card-title fw-semibold mb-1">{{ $isEditMode ? 'Edit Tenant' : 'Tambah Tenant' }}</h5>
                    <p class="text-muted small mb-4">Lengkapi informasi booth atau stand yang berpartisipasi.</p>

                    <form wire:submit="save">
                        <div class="mb-3">
                            <label for="tenant_name" class="form-label fw-semibold">Nama Tenant / Booth <span class="text-danger">*</span></label>
                            <input type="text" id="tenant_name" class="form-control @error('name') is-invalid @enderror" wire:model="name" placeholder="Misal: Bakso Mantap" required>
                            @error('name') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>

                        <div class="mb-3">
                            <label for="tenant_type" class="form-label fw-semibold">Kategori / Tipe <span class="text-danger">*</span></label>
                            <select id="tenant_type" class="form-select @error('type') is-invalid @enderror" wire:model="type" required>
                                <option value="culinary">Kuliner / Makanan</option>
                                <option value="beverage">Minuman</option>
                                <option value="bazaar">Bazaar / Stand</option>
                                <option value="souvenir">Souvenir / Merchandise</option>
                                <option value="activity">Activity / Booth Aktivitas</option>
                                <option value="other">Lainnya</option>
                            </select>
                            @error('type') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>

                        <div class="mb-3">
                            <label for="tenant_description" class="form-label fw-semibold">Deskripsi <span class="text-muted fw-normal">(Opsional)</span></label>
                            <textarea id="tenant_description" class="form-control @error('description') is-invalid @enderror" wire:model="description" rows="3" placeholder="Deskripsi singkat tenant/booth"></textarea>
                            @error('description') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>

                        <div class="mb-3">
                            <label for="tenant_sort_order" class="form-label fw-semibold">Urutan Tampil</label>
                            <input type="number" id="tenant_sort_order" class="form-control @error('sort_order') is-invalid @enderror" wire:model="sort_order" min="0">
                            <div class="form-text">Angka lebih kecil tampil paling pertama.</div>
                            @error('sort_order') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>

                        <div class="mb-4">
                            <label for="tenant_logo" class="form-label fw-semibold">Logo / Foto Tenant</label>
                            <div class="ev-upload-zone">
                                <div class="ev-upload-preview-square">
                                    @if ($logo && $logo->isPreviewable())
                                        <img src="{{ $logo->temporaryUrl() }}" alt="Preview logo baru">
                                    @elseif ($currentLogoPath)
                                        <img src="{{ asset('storage/' . $currentLogoPath) }}" alt="Logo saat ini">
                                    @else
                                        <div class="text-muted text-center px-2">
                                            <i class="ti ti-building-store fs-7 d-block mb-1" aria-hidden="true"></i>
                                            <span class="small">Belum ada logo</span>
                                        </div>
                                    @endif
                                </div>

                                <label for="tenant_logo" class="btn btn-outline-primary btn-sm">
                                    <i class="ti ti-upload me-1"></i> Pilih Logo
                                </label>
                                <input type="file" id="tenant_logo" class="d-none @error('logo') is-invalid @enderror" wire:model="logo" accept="image/*">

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
