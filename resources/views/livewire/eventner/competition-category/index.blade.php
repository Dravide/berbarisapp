<div>
    {{-- Page Header --}}
    <div class="card bg-info-subtle shadow-none position-relative overflow-hidden mb-4">
        <div class="card-body px-4 py-3">
            <div class="row align-items-center">
                <div class="col-9">
                    <h4 class="fw-semibold mb-8">Kategori Lomba (Tingkat)</h4>
                    <nav aria-label="breadcrumb">
                        <ol class="breadcrumb">
                            <li class="breadcrumb-item">
                                <a class="text-muted text-decoration-none" href="{{ route('dashboard') }}">Home</a>
                            </li>
                            <li class="breadcrumb-item active" aria-current="page">Kategori Tingkat Lomba</li>
                        </ol>
                    </nav>
                </div>
                <div class="col-3 text-end mb-n5">
                    <img src="{{ asset('templates/assets/images/breadcrumb/ChatBc.png') }}" alt="" class="img-fluid mb-n4" style="max-height: 80px;" />
                </div>
            </div>
        </div>
    </div>

    <div class="card w-100 mb-4">
        <div class="card-body p-4">
            <div class="d-flex flex-wrap justify-content-between align-items-center gap-3 pb-3 mb-4 border-bottom">
                <div>
                    <h5 class="card-title fw-semibold mb-1">Struktur Jenis &amp; Tingkat Lomba</h5>
                    <p class="text-muted small mb-0">
                        <i class="ti ti-drag-drop me-1"></i>Seret handle untuk mengubah urutan jenis atau tingkat lomba.
                    </p>
                </div>
                <button type="button" class="btn btn-primary btn-sm" wire:click="openCategoryForm">
                    <i class="ti ti-plus me-1"></i> Tambah
                </button>
            </div>

            @if($this->availableVenues->count() > 1)
                <div class="alert alert-info bg-primary-subtle text-primary border-0 fs-2 py-2 mb-3">
                    <i class="ti ti-map-pin me-1"></i>
                    Event ini punya {{ $this->availableVenues->count() }} tempat pelaksanaan. Tentukan tempat tiap tingkat lomba
                    supaya tertera di tiket peserta.
                </div>
            @endif

            @if($this->parentCategories->isEmpty() && $this->orphanChildren->isEmpty())
                <div class="text-center py-5">
                    <i class="ti ti-category fs-10 text-muted d-block mb-3" aria-hidden="true"></i>
                    <h5 class="fw-semibold text-muted">Belum ada Kategori Lomba</h5>
                    <p class="text-muted mb-3">Tambahkan Jenis Lomba (Parent) terlebih dahulu, lalu tambahkan Tingkat di dalamnya.</p>
                    <button type="button" class="btn btn-primary btn-sm" wire:click="openCategoryForm">
                        <i class="ti ti-plus me-1"></i> Tambah Kategori
                    </button>
                </div>
            @else
                <div id="parent-sortable">
                    @foreach($this->parentCategories as $parent)
                        <div class="mb-3" data-id="{{ $parent->id }}">
                            <div class="d-flex align-items-center bg-body-tertiary p-3 rounded border sortable-handle">
                                <i class="ti ti-grip-vertical text-muted me-2" style="cursor: grab;" aria-hidden="true"></i>
                                <button type="button" class="btn btn-sm btn-link text-decoration-none text-body me-2 p-0" wire:click="toggleExpand({{ $parent->id }})" aria-label="Buka atau tutup daftar tingkat {{ $parent->name }}">
                                    <i class="ti ti-{{ in_array($parent->id, $expandedParents) ? 'chevron-down' : 'chevron-right' }} fs-5"></i>
                                </button>
                                <div class="flex-grow-1">
                                    <h6 class="fw-semibold mb-0 text-primary">{{ $parent->name }}</h6>
                                    <span class="text-muted fs-2">{{ $parent->children->count() }} tingkat lomba</span>
                                </div>
                                @if($parent->children->count() >= 2)
                                    <button type="button" class="btn btn-sm btn-outline-secondary p-1 me-1" wire:click="openMergeModal({{ $parent->id }})" title="Gabungkan Tingkat Lomba" aria-label="Gabungkan Tingkat Lomba">
                                        <i class="ti ti-git-merge fs-4"></i>
                                    </button>
                                @endif
                                <button type="button" class="btn btn-sm btn-outline-primary p-1 me-1" wire:click="openCategoryForm({{ $parent->id }})" title="Edit Jenis" aria-label="Edit Jenis {{ $parent->name }}">
                                    <i class="ti ti-edit fs-4"></i>
                                </button>
                                <button type="button" class="btn btn-sm btn-outline-danger p-1" wire:click="delete({{ $parent->id }})" title="Hapus Jenis Lomba" aria-label="Hapus Jenis {{ $parent->name }}"
                                    wire:confirm="Hapus jenis lomba ini? Pastikan semua tingkat di dalamnya sudah dihapus.">
                                    <i class="ti ti-trash fs-4"></i>
                                </button>
                            </div>

                            @if(in_array($parent->id, $expandedParents))
                                <div class="ms-4 mt-2 border-start border-2 border-primary ps-3">
                                    @if($parent->children->isEmpty())
                                        <p class="text-muted fs-3 py-2 mb-0"><i>Belum ada tingkat lomba. Gunakan tombol Tambah untuk menambahkannya.</i></p>
                                    @else
                                        <div class="child-sortable" data-parent="{{ $parent->id }}">
                                            @foreach($parent->children as $child)
                                                @php
                                                    $childGroups = $this->groupsByCategory->get($child->id, collect());
                                                    $childRounds = $this->roundsByCategory->get($child->id, collect());
                                                @endphp
                                                <div class="py-3 border-bottom" data-id="{{ $child->id }}">
                                                    <div class="d-flex align-items-center">
                                                        <i class="ti ti-grip-vertical text-muted me-2" style="cursor: grab;" aria-hidden="true"></i>
                                                        <i class="ti ti-corner-down-right text-muted me-2" aria-hidden="true"></i>
                                                        <div class="flex-grow-1">
                                                            <h6 class="fw-semibold mb-0">{{ $child->name }}</h6>
                                                            <span class="text-muted fs-2">
                                                                {{ $child->registrations_count }} peserta
                                                                @if($child->kuota) / {{ $child->kuota }} kuota @endif
                                                                @if($child->tanggal_pelaksanaan)
                                                                    &bull; {{ \Carbon\Carbon::parse($child->tanggal_pelaksanaan)->translatedFormat('d M Y') }}
                                                                @endif
                                                                &bull; {{ $child->judges->isNotEmpty() ? $child->judges->pluck('name')->implode(', ') : 'belum ada juri' }}
                                                            </span>
                                                        </div>
                                                        <button type="button" class="btn btn-sm btn-outline-primary p-1 me-1" wire:click="openCategoryForm({{ $child->id }})" title="Edit Tingkat" aria-label="Edit Tingkat {{ $child->name }}">
                                                            <i class="ti ti-edit fs-4"></i>
                                                        </button>
                                                        <button type="button" class="btn btn-sm btn-outline-danger p-1" wire:click="delete({{ $child->id }})" title="Hapus Tingkat" aria-label="Hapus Tingkat {{ $child->name }}"
                                                            wire:confirm="Hapus tingkat lomba ini? Tingkat yang masih punya pendaftar tidak akan terhapus.">
                                                            <i class="ti ti-trash fs-4"></i>
                                                        </button>
                                                    </div>
                                                    <div class="d-flex flex-wrap align-items-center gap-1 mt-1 ms-4 ps-3">
                                                        <span class="badge bg-info-subtle text-info">Max {{ $child->max_registrations_per_school ?? 1 }} pasukan/sekolah</span>
                                                        @if($child->punyaBiaya())
                                                            <span class="badge bg-success-subtle text-success">
                                                                Rp {{ number_format($child->biayaPada(), 0, ',', '.') }}
                                                                @if($child->gelombang_count)
                                                                    &middot; {{ $child->gelombang_count }} gelombang
                                                                @endif
                                                            </span>
                                                        @else
                                                            <span class="badge bg-body-tertiary text-muted border">Gratis</span>
                                                        @endif
                                                        @if($child->venue)
                                                            <span class="badge bg-warning-subtle text-warning"><i class="ti ti-map-pin me-1"></i>{{ $child->venue->name }}</span>
                                                        @elseif($this->availableVenues->count() > 1)
                                                            <span class="badge bg-danger-subtle text-danger"><i class="ti ti-map-pin-off me-1"></i>Tempat belum ditentukan</span>
                                                        @endif
                                                        @foreach($childGroups as $group)
                                                            <span class="badge bg-primary-subtle text-primary" title="Grup penilaian">
                                                                <i class="ti ti-users-group me-1"></i>{{ $group->name }} &middot; {{ $group->registrations_count }} peserta
                                                            </span>
                                                        @endforeach
                                                        @foreach($childRounds as $round)
                                                            <span class="badge {{ $round->isFinal() ? 'bg-warning-subtle text-warning' : 'bg-secondary-subtle text-secondary' }}">
                                                                <i class="ti ti-flag me-1"></i>{{ $round->name }}
                                                                @if($round->isFinal() && $round->round_registrations_count > 0)
                                                                    &middot; {{ $round->round_registrations_count }} finalis
                                                                @endif
                                                            </span>
                                                        @endforeach
                                                        @if($child->judges->isEmpty())
                                                            <span class="badge bg-warning-subtle text-warning">Belum ada juri</span>
                                                        @endif
                                                        <a href="{{ route('eventner.competition-categories.show', $child->id) }}"
                                                            class="btn btn-sm btn-outline-primary py-0 px-2 fs-2 ms-1">
                                                            <i class="ti ti-settings me-1"></i>Atur
                                                        </a>
                                                    </div>
                                                </div>
                                            @endforeach
                                        </div>
                                    @endif
                                </div>
                            @endif
                        </div>
                    @endforeach
                </div>

                {{-- Orphan children (jika ada data lama tanpa parent) --}}
                @if($this->orphanChildren->isNotEmpty())
                    <div class="mt-3 pt-3 border-top">
                        <h6 class="fw-semibold text-muted mb-2"><i class="ti ti-alert-circle me-1"></i>Tingkat Lomba Tanpa Jenis (Data Lama)</h6>
                        <div id="orphan-sortable" wire:ignore>
                            @foreach($this->orphanChildren as $orphan)
                                <div class="d-flex align-items-center py-2 border-bottom" data-id="{{ $orphan->id }}">
                                    <i class="ti ti-grip-vertical text-muted me-2" style="cursor: grab;" aria-hidden="true"></i>
                                    <div class="flex-grow-1">
                                        <h6 class="fw-semibold mb-0">{{ $orphan->name }}</h6>
                                        <div class="d-flex flex-wrap gap-2 mt-1">
                                            @if($orphan->venue)
                                                <span class="badge bg-warning-subtle text-warning"><i class="ti ti-map-pin me-1"></i>{{ $orphan->venue->name }}</span>
                                            @endif
                                            @if($orphan->kuota)
                                                <span class="badge bg-info-subtle text-info">{{ $orphan->registrations_count }} / {{ $orphan->kuota }}</span>
                                            @endif
                                        </div>
                                    </div>
                                    <button type="button" class="btn btn-sm btn-outline-primary p-1 me-1" wire:click="openCategoryForm({{ $orphan->id }})" title="Edit" aria-label="Edit {{ $orphan->name }}">
                                        <i class="ti ti-edit fs-4"></i>
                                    </button>
                                    <button type="button" class="btn btn-sm btn-outline-danger p-1" wire:click="delete({{ $orphan->id }})" title="Hapus" aria-label="Hapus {{ $orphan->name }}"
                                        wire:confirm="Hapus kategori lomba ini?">
                                        <i class="ti ti-trash fs-4"></i>
                                    </button>
                                </div>
                            @endforeach
                        </div>
                    </div>
                @endif
            @endif
        </div>
    </div>

    {{-- Modal Tambah/Edit Kategori --}}
    @if($showCategoryForm)
        <div class="modal fade show d-block" tabindex="-1" style="background-color: rgba(0,0,0,.5); z-index:1050;">
            <div class="modal-dialog modal-dialog-centered modal-dialog-scrollable">
                <div class="modal-content">
                    <div class="modal-header border-bottom">
                        <h5 class="modal-title fw-semibold">
                            {{ $isEditMode ? 'Edit Kategori' : 'Tambah Kategori' }}
                        </h5>
                        <button type="button" class="btn-close" wire:click="closeCategoryForm" aria-label="Tutup"></button>
                    </div>
                    <form wire:submit="save">
                        <div class="modal-body p-4">
                            {{-- Pilih Jenis Lomba (Parent) --}}
                            <div class="mb-3">
                                <label for="cat-parent" class="form-label fw-semibold">Jenis Lomba <span class="text-muted fw-normal">(Parent)</span></label>
                                <select id="cat-parent" class="form-select @error('parentId') is-invalid @enderror" wire:model="parentId">
                                    <option value="">- Tidak ada (Jenis Lomba Utama) -</option>
                                    @foreach($this->allParents as $p)
                                        <option value="{{ $p->id }}">{{ $p->name }}</option>
                                    @endforeach
                                </select>
                                @error('parentId') <div class="invalid-feedback">{{ $message }}</div> @enderror
                                <div class="form-text">Saat edit, Anda bisa pindahkan kategori ini ke bawah Jenis Lomba lain (menjadi Tingkat/child). Pilih "Tidak ada" untuk membuat jenis lomba baru.</div>
                            </div>

                            <div class="mb-3">
                                <label for="cat-name" class="form-label fw-semibold">{{ is_null($parentId) ? 'Nama Jenis Lomba' : 'Nama Tingkat Lomba' }} <span class="text-danger">*</span></label>
                                <input type="text" id="cat-name" class="form-control @error('name') is-invalid @enderror" wire:model="name" placeholder="{{ is_null($parentId) ? 'Misal: LOBA, Pengibaran' : 'Misal: SD, SMP, SMA' }}" required>
                                @error('name') <div class="invalid-feedback">{{ $message }}</div> @enderror
                            </div>

                            {{-- Field khusus Child --}}
                            @if(!is_null($parentId))
                                <div class="mb-3">
                                    <label for="cat-tanggal" class="form-label fw-semibold">Tanggal Pelaksanaan <span class="text-muted fw-normal">(Opsional)</span></label>
                                    <input type="date" id="cat-tanggal" class="form-control @error('tanggal_pelaksanaan') is-invalid @enderror" wire:model="tanggal_pelaksanaan">
                                    @error('tanggal_pelaksanaan') <div class="invalid-feedback">{{ $message }}</div> @enderror
                                </div>

                                <div class="mb-3">
                                    <label for="cat-venue" class="form-label fw-semibold">Tempat Lomba <span class="text-muted fw-normal">(Opsional)</span></label>
                                    <select id="cat-venue" class="form-select @error('venueId') is-invalid @enderror" wire:model="venueId">
                                        <option value="">- Belum ditentukan -</option>
                                        @foreach($this->availableVenues as $venue)
                                            <option value="{{ $venue->id }}">{{ $venue->name }}{{ $venue->alamat ? ' - ' . $venue->alamat : '' }}</option>
                                        @endforeach
                                    </select>
                                    @error('venueId') <div class="invalid-feedback">{{ $message }}</div> @enderror
                                    @if($this->availableVenues->isEmpty())
                                        <div class="form-text">
                                            Belum ada tempat terdaftar.
                                            <a href="{{ route('eventner.venues.index') }}" class="text-primary">Tambah tempat</a> dulu
                                            bila lomba digelar di lebih dari satu lokasi.
                                        </div>
                                    @else
                                        <div class="form-text">Pilih tempat tingkat lomba ini digelar. Kelola daftar tempat di menu Tempat Lomba.</div>
                                    @endif
                                </div>

                                <div class="mb-3">
                                    <label for="cat-kuota" class="form-label fw-semibold">Batas Kuota Peserta <span class="text-muted fw-normal">(Opsional)</span></label>
                                    <input type="number" id="cat-kuota" class="form-control @error('kuota') is-invalid @enderror" wire:model="kuota" placeholder="Misal: 50" min="1">
                                    @error('kuota') <div class="invalid-feedback">{{ $message }}</div> @enderror
                                    <div class="form-text">Kosongkan jika tidak ada batasan kuota.</div>
                                </div>

                                <div class="mb-3">
                                    <label for="cat-max-school" class="form-label fw-semibold">Max Pasukan per Sekolah</label>
                                    <input type="number" id="cat-max-school" class="form-control @error('max_registrations_per_school') is-invalid @enderror" wire:model="max_registrations_per_school" min="1" max="20">
                                    @error('max_registrations_per_school') <div class="invalid-feedback">{{ $message }}</div> @enderror
                                    <div class="form-text">Berapa pasukan yang boleh didaftarkan 1 sekolah.</div>
                                </div>

                                <div class="mb-0">
                                    <label for="cat-fee" class="form-label fw-semibold">Biaya Pendaftaran di Luar Gelombang <span class="text-muted fw-normal">(Opsional)</span></label>
                                    <div class="input-group">
                                        <span class="input-group-text">Rp</span>
                                        <input type="number" id="cat-fee" class="form-control @error('registration_fee') is-invalid @enderror" wire:model="registration_fee" placeholder="0" min="0" step="5000">
                                        @error('registration_fee') <div class="invalid-feedback">{{ $message }}</div> @enderror
                                    </div>
                                    <div class="form-text">
                                        Dipakai bila tanggal pendaftaran di luar semua gelombang. Kosongkan atau isi 0 bila gratis.
                                        Atur harga per rentang tanggal lewat tombol <i class="ti ti-settings"></i> Atur &rarr; tab Gelombang.
                                    </div>
                                </div>
                            @endif
                        </div>
                        <div class="modal-footer">
                            <button type="button" class="btn btn-light" wire:click="closeCategoryForm">Batal</button>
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

    {{-- Modal Gabungkan Tingkat Lomba --}}
    @if($showMergeModal && $this->mergeParent)
        @php
            $mergeChildren = $this->mergeParent->children;
            $selectedIntIds = array_map('intval', (array) $mergeSourceIds);
            $selectedChildren = $mergeChildren->whereIn('id', $selectedIntIds);
            $targetChild = $selectedChildren->firstWhere('id', (int) $mergeTargetId);
            $totalMergedParticipants = $selectedChildren->sum('registrations_count');
            $movedParticipants = $targetChild ? ($totalMergedParticipants - $targetChild->registrations_count) : 0;
        @endphp
        <div class="modal fade show d-block" tabindex="-1" style="background-color: rgba(0,0,0,.5); z-index:1050;">
            <div class="modal-dialog modal-lg modal-dialog-centered modal-dialog-scrollable">
                <div class="modal-content">
                    <div class="modal-header border-bottom">
                        <h5 class="modal-title fw-semibold">
                            <i class="ti ti-git-merge text-primary me-1"></i> Gabungkan Tingkat Lomba: {{ $this->mergeParent->name }}
                        </h5>
                        <button type="button" class="btn-close" wire:click="closeMergeModal" aria-label="Tutup"></button>
                    </div>
                    <form wire:submit="executeMerge">
                        <div class="modal-body p-4">
                            <div class="mb-3">
                                <label class="form-label fw-semibold">1. Pilih Tingkat yang Akan Digabungkan (min. 2)</label>
                                <div class="list-group">
                                    @foreach($mergeChildren as $child)
                                        <label class="list-group-item d-flex align-items-center justify-content-between" style="cursor: pointer;">
                                            <div class="d-flex align-items-center gap-2">
                                                <input class="form-check-input mt-0" type="checkbox" value="{{ $child->id }}" wire:model.live="mergeSourceIds">
                                                <div>
                                                    <span class="fw-semibold">{{ $child->name }}</span>
                                                    <div class="text-muted fs-2">
                                                        {{ $child->registrations_count }} peserta
                                                        @if($child->kuota) / {{ $child->kuota }} kuota @endif
                                                        @if($child->judges->isNotEmpty())
                                                            &bull; {{ $child->judges->pluck('name')->implode(', ') }}
                                                        @endif
                                                    </div>
                                                </div>
                                            </div>
                                            @if((int) $mergeTargetId === $child->id && in_array($child->id, $selectedIntIds, true))
                                                <span class="badge bg-primary-subtle text-primary">Tingkat Utama</span>
                                            @endif
                                        </label>
                                    @endforeach
                                </div>
                                @error('mergeSourceIds') <div class="text-danger fs-2 mt-1">{{ $message }}</div> @enderror
                            </div>

                            @if($selectedChildren->count() >= 2)
                                <div class="mb-3">
                                    <label for="merge-target" class="form-label fw-semibold">2. Tingkat Utama (Tujuan)</label>
                                    <select id="merge-target" class="form-select @error('mergeTargetId') is-invalid @enderror" wire:model.live="mergeTargetId">
                                        @foreach($selectedChildren as $child)
                                            <option value="{{ $child->id }}">{{ $child->name }} ({{ $child->registrations_count }} peserta)</option>
                                        @endforeach
                                    </select>
                                    @error('mergeTargetId') <div class="invalid-feedback">{{ $message }}</div> @enderror
                                    <div class="form-text">
                                        Format nilai, juri, grup, gelombang biaya, jadwal, dan tempat milik tingkat utama akan dipertahankan. Tingkat lain yang dipilih akan dihapus setelah pesertanya dipindahkan.
                                    </div>
                                </div>

                                <div class="mb-3">
                                    <label for="merge-new-name" class="form-label fw-semibold">3. Nama Tingkat Hasil Gabungan <span class="text-danger">*</span></label>
                                    <input type="text" id="merge-new-name" class="form-control @error('mergeNewName') is-invalid @enderror" wire:model="mergeNewName" placeholder="Misal: UMUM" required>
                                    @error('mergeNewName') <div class="invalid-feedback">{{ $message }}</div> @enderror
                                </div>

                                <div class="alert alert-info bg-primary-subtle text-primary border-0 fs-2 mb-3">
                                    <div class="fw-semibold mb-1"><i class="ti ti-info-circle me-1"></i>Ringkasan Penggabungan</div>
                                    <ul class="mb-0 ps-3">
                                        <li>Total peserta setelah digabung: <strong>{{ $totalMergedParticipants }} peserta</strong> ({{ $movedParticipants }} peserta dipindahkan ke tingkat utama).</li>
                                        <li>Tagihan dan riwayat pembayaran tiap peserta yang sudah terdaftar tetap aman.</li>
                                        <li>Nomor undian, grup, dan seri milik peserta yang dipindahkan akan di-reset agar tidak bentrok dengan tingkat utama.</li>
                                    </ul>
                                </div>

                                @if($targetChild && $targetChild->kuota && $totalMergedParticipants > $targetChild->kuota)
                                    <div class="alert alert-warning border-0 fs-2 mb-0 bg-warning-subtle text-warning">
                                        <div class="fw-semibold mb-1"><i class="ti ti-alert-triangle me-1"></i>Total peserta ({{ $totalMergedParticipants }}) melebihi batas kuota tingkat utama ({{ $targetChild->kuota }})</div>
                                        <div class="form-check mt-1">
                                            <input class="form-check-input" type="checkbox" id="mergeClearKuota" wire:model="mergeClearKuota">
                                            <label class="form-check-label" for="mergeClearKuota">
                                                Hapus batas kuota tingkat utama (ubah menjadi tanpa batas)
                                            </label>
                                        </div>
                                    </div>
                                @endif
                            @endif
                        </div>
                        <div class="modal-footer">
                            <button type="button" class="btn btn-light" wire:click="closeMergeModal">Batal</button>
                            <button type="submit" class="btn btn-primary" wire:loading.attr="disabled" wire:target="executeMerge" @if($selectedChildren->count() < 2) disabled @endif>
                                <span wire:loading.remove wire:target="executeMerge">
                                    <i class="ti ti-git-merge me-1"></i> Gabungkan Tingkat
                                </span>
                                <span wire:loading wire:target="executeMerge">
                                    <span class="spinner-border spinner-border-sm me-1" role="status" aria-hidden="true"></span> Menggabungkan...
                                </span>
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    @endif
</div>

@push('scripts')
<script>
function initSortables() {
    // Destroy existing before re-create
    ['parent-sortable', 'orphan-sortable'].forEach(function(id) {
        var el = document.getElementById(id);
        if (el && el._sortable) {
            el._sortable.destroy();
            delete el._sortable;
        }
    });
    document.querySelectorAll('.child-sortable').forEach(function(el) {
        if (el._sortable) {
            el._sortable.destroy();
            delete el._sortable;
        }
    });

    // Parents
    var parentEl = document.getElementById('parent-sortable');
    if (parentEl) {
        parentEl._sortable = new Sortable(parentEl, {
            handle: '.sortable-handle',
            animation: 200,
            onEnd: function(evt) {
                var ids = [];
                parentEl.querySelectorAll(':scope > .mb-3').forEach(function(el) {
                    ids.push(el.dataset.id);
                });
                Livewire.dispatch('updateParentSort', { orderedIds: ids });
            }
        });
    }

    // Children per parent
    document.querySelectorAll('.child-sortable').forEach(function(el) {
        el._sortable = new Sortable(el, {
            handle: '.ti-grip-vertical',
            animation: 200,
            onEnd: function(evt) {
                var ids = [];
                el.querySelectorAll(':scope > .d-flex').forEach(function(item) {
                    ids.push(item.dataset.id);
                });
                Livewire.dispatch('updateChildSort', { orderedIds: ids });
            }
        });
    });

    // Orphans
    var orphanEl = document.getElementById('orphan-sortable');
    if (orphanEl) {
        orphanEl._sortable = new Sortable(orphanEl, {
            handle: '.ti-grip-vertical',
            animation: 200,
            onEnd: function(evt) {
                var ids = [];
                orphanEl.querySelectorAll(':scope > .d-flex').forEach(function(item) {
                    ids.push(item.dataset.id);
                });
                Livewire.dispatch('updateChildSort', { orderedIds: ids });
            }
        });
    }
}

document.addEventListener('DOMContentLoaded', function() {
    initSortables();
    Livewire.hook('morph.added', () => initSortables());
    Livewire.hook('morph.updated', () => initSortables());
});
</script>
@endpush
