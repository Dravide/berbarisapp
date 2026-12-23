<div>
    {{-- Page Header --}}
    <div class="card bg-info-subtle shadow-none position-relative overflow-hidden mb-4">
        <div class="card-body px-4 py-3">
            <div class="row align-items-center">
                <div class="col-9">
                    <h4 class="fw-semibold mb-8">Rundown Acara</h4>
                    <nav aria-label="breadcrumb">
                        <ol class="breadcrumb">
                            <li class="breadcrumb-item">
                                <a class="text-muted text-decoration-none" href="{{ route('dashboard') }}">Home</a>
                            </li>
                            <li class="breadcrumb-item active" aria-current="page">Rundown Acara</li>
                        </ol>
                    </nav>
                </div>
                <div class="col-3 text-end mb-n5">
                    <img src="{{ asset('templates/assets/images/breadcrumb/ChatBc.png') }}" alt="" class="img-fluid mb-n4" style="max-height: 80px;" />
                </div>
            </div>
        </div>
    </div>

    <div class="row">
        {{-- Daftar Rundown --}}
        <div class="col-lg-8">
            <div class="card w-100 mb-4">
                <div class="card-body p-4">
                    <div class="d-flex flex-wrap justify-content-between align-items-center gap-3 pb-3 mb-3 border-bottom">
                        <div>
                            <h5 class="card-title fw-semibold mb-1">
                                <i class="ti ti-list-details text-primary me-1"></i> Daftar Rundown ({{ $items->count() }})
                            </h5>
                            <p class="text-muted small mb-0">Susunan acara harian per lokasi atau lapangan yang tampil di halaman publik.</p>
                        </div>
                        @if($items->count() > 0)
                            <div class="d-flex flex-wrap gap-2">
                                <a href="{{ route('eventner.rundown.print', $activeLocation !== '' ? ['location' => $activeLocation] : []) }}" target="_blank" class="btn btn-sm btn-outline-secondary">
                                    <i class="ti ti-file-type-pdf me-1"></i> Unduh PDF
                                </a>
                                <a href="{{ event_url($eventner, 'rundown') }}" target="_blank" class="btn btn-sm btn-outline-primary">
                                    <i class="ti ti-external-link me-1"></i> Lihat di Landing
                                </a>
                            </div>
                        @endif
                    </div>

                    {{-- Filter Lokasi / Lapangan & Jeda Istirahat --}}
                    <div class="p-3 bg-body-tertiary border rounded mb-3 d-flex flex-wrap align-items-center justify-content-between gap-2">
                        <div class="d-flex flex-wrap align-items-center gap-2">
                            <span class="text-muted fw-semibold small me-1">
                                <i class="ti ti-map-pin text-primary me-1"></i>Lokasi:
                            </span>
                            <button type="button"
                                    wire:click="selectLocation('')"
                                    class="btn btn-sm {{ $activeLocation === '' ? 'btn-primary' : 'btn-outline-secondary' }}">
                                Semua ({{ $allCount }})
                            </button>
                            @foreach($locations as $loc)
                                <button type="button"
                                        wire:click="selectLocation('{{ $loc }}')"
                                        class="btn btn-sm {{ $activeLocation === $loc ? 'btn-primary' : 'btn-outline-secondary' }}">
                                    {{ $loc }} ({{ $locationCounts[$loc] ?? 0 }})
                                </button>
                            @endforeach
                        </div>
                        <div class="d-flex align-items-center gap-2" title="Atur durasi default saat klik tombol ikon kopi di baris rundown">
                            <span class="text-muted small"><i class="ti ti-coffee text-warning me-1"></i>Jeda Istirahat:</span>
                            <input type="text" wire:model="breakTitle" class="form-control form-control-sm" style="width: 140px;" placeholder="Istirahat / ISHOMA" aria-label="Judul jeda istirahat">
                            <input type="number" min="1" max="300" wire:model="breakDuration" class="form-control form-control-sm text-center" style="width: 64px;" aria-label="Durasi jeda istirahat dalam menit">
                            <span class="text-muted small">mnt</span>
                        </div>
                    </div>

                    <div class="table-responsive">
                        @if($items->count() > 0)
                            <table class="table align-middle mb-0">
                                <thead class="table-light">
                                    <tr>
                                        <th class="border-bottom-0" width="50px"><h6 class="fw-semibold mb-0">#</h6></th>
                                        <th class="border-bottom-0" width="140px"><h6 class="fw-semibold mb-0">Jam</h6></th>
                                        <th class="border-bottom-0"><h6 class="fw-semibold mb-0">Judul</h6></th>
                                        <th class="border-bottom-0" width="100px"><h6 class="fw-semibold mb-0">Durasi</h6></th>
                                        <th class="border-bottom-0 text-center" width="160px"><h6 class="fw-semibold mb-0">Aksi</h6></th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($items as $i => $item)
                                        <tr wire:key="rundown-{{ $item->id }}">
                                            <td class="text-muted">{{ $i + 1 }}</td>
                                            <td>
                                                <span class="badge bg-primary-subtle text-primary font-monospace px-2 py-1">
                                                    {{ $item->start_time?->format('H:i') }}
                                                    @if($item->end_time)
                                                        - {{ $item->end_time->format('H:i') }}
                                                    @endif
                                                </span>
                                            </td>
                                            <td>
                                                <h6 class="fw-semibold mb-0">{{ $item->title }}</h6>
                                                @if($item->description)
                                                    <span class="text-muted small">{{ $item->description }}</span>
                                                @endif
                                                <div class="d-flex flex-wrap gap-1 mt-1">
                                                    @if($item->location)
                                                        <span class="badge bg-info-subtle text-info py-0 px-2" style="font-size: 0.65rem;">
                                                            <i class="ti ti-map-pin me-1"></i>{{ $item->location }}
                                                        </span>
                                                    @endif
                                                    @if($item->source_category_id)
                                                        <span class="badge bg-warning-subtle text-warning py-0 px-2" style="font-size: 0.65rem;">
                                                            <i class="ti ti-arrows-shuffle me-1"></i>{{ $item->sourceCategory?->parent?->name ? $item->sourceCategory->parent->name . ' - ' . $item->sourceCategory->name : $item->sourceCategory?->name ?? 'Undian' }}
                                                        </span>
                                                    @else
                                                        <span class="badge bg-body-tertiary text-muted py-0 px-2 border" style="font-size: 0.65rem;">
                                                            <i class="ti ti-edit me-1"></i>Manual
                                                        </span>
                                                    @endif
                                                </div>
                                            </td>
                                            <td>
                                                @if($item->source_category_id)
                                                    <div class="d-flex align-items-center gap-1">
                                                        <input type="number" min="1" max="600"
                                                            wire:model="durations.{{ $item->id }}"
                                                            wire:change="updateDuration({{ $item->id }})"
                                                            class="form-control form-control-sm text-center" style="width:70px;"
                                                            title="Durasi tampil (menit)"
                                                            aria-label="Durasi tampil dalam menit">
                                                        <span class="text-muted small">mnt</span>
                                                    </div>
                                                @else
                                                    <span class="text-muted small">-</span>
                                                @endif
                                            </td>
                                            <td class="text-center">
                                                <div class="d-flex gap-1 justify-content-center">
                                                    <button type="button" class="btn btn-sm btn-outline-secondary p-1" wire:click="moveUp({{ $item->id }})" title="Naik" aria-label="Pindah ke atas" @if($i === 0) disabled @endif>
                                                        <i class="ti ti-arrow-up"></i>
                                                    </button>
                                                    <button type="button" class="btn btn-sm btn-outline-secondary p-1" wire:click="moveDown({{ $item->id }})" title="Turun" aria-label="Pindah ke bawah" @if($i === $items->count() - 1) disabled @endif>
                                                        <i class="ti ti-arrow-down"></i>
                                                    </button>
                                                    @if($item->source_category_id)
                                                        <button type="button" class="btn btn-sm btn-outline-info p-1" wire:click="insertBreakAfter({{ $item->id }})" title="Sisipkan Istirahat setelah ini (otomatis belah & geser jam)" aria-label="Sisipkan istirahat setelah item ini">
                                                            <i class="ti ti-coffee"></i>
                                                        </button>
                                                    @endif
                                                    <button type="button" class="btn btn-sm btn-outline-primary p-1" wire:click="edit({{ $item->id }})" title="Edit" aria-label="Edit item rundown">
                                                        <i class="ti ti-pencil"></i>
                                                    </button>
                                                    <button type="button" class="btn btn-sm btn-outline-danger p-1" wire:click="delete({{ $item->id }})" wire:confirm="Hapus item rundown ini?" title="Hapus" aria-label="Hapus item rundown">
                                                        <i class="ti ti-trash"></i>
                                                    </button>
                                                </div>
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        @else
                            <div class="text-center py-5">
                                <i class="ti ti-list-details fs-10 text-muted d-block mb-3" aria-hidden="true"></i>
                                <h5 class="fw-semibold text-muted">Belum Ada Rundown</h5>
                                <p class="text-muted mb-0">Tambahkan item manual atau generate dari hasil undian di panel kanan.</p>
                            </div>
                        @endif
                    </div>
                </div>
            </div>
        </div>

        <div class="col-lg-4">
            {{-- Tambah / Edit Item Manual --}}
            <div class="card w-100 mb-4">
                <div class="card-body p-4">
                    <div class="mb-3">
                        <h5 class="card-title fw-semibold mb-1">
                            <i class="ti ti-edit text-primary me-1"></i> {{ $editingId ? 'Edit Item' : 'Tambah Item Manual' }}
                        </h5>
                        <p class="text-muted small mb-0">Tambahkan agenda seremoni, istirahat, atau sesi khusus secara manual.</p>
                    </div>
                    <form wire:submit="save">
                        <div class="mb-3">
                            <label for="rundown-title" class="form-label fw-semibold">Judul <span class="text-danger">*</span></label>
                            <input type="text" id="rundown-title" class="form-control form-control-sm @error('title') is-invalid @enderror" wire:model="title" placeholder="Misal: Pembukaan">
                            @error('title') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>
                        <div class="mb-3">
                            <label for="rundown-location" class="form-label fw-semibold">Lokasi / Lapangan</label>
                            <input type="text" id="rundown-location" class="form-control form-control-sm" wire:model="location" placeholder="Misal: Lapang A atau Lapang B">
                            <div class="d-flex flex-wrap gap-1 mt-2">
                                @foreach(['Lapang A', 'Lapang B'] as $presetLoc)
                                    <button type="button" wire:click="$set('location', '{{ $presetLoc }}')" class="btn btn-sm btn-outline-secondary py-0 px-2 fs-2">{{ $presetLoc }}</button>
                                @endforeach
                                <button type="button" wire:click="$set('location', '')" class="btn btn-sm btn-outline-secondary py-0 px-2 fs-2">Umum</button>
                            </div>
                        </div>
                        <div class="row g-2 mb-3">
                            <div class="col-6">
                                <label for="rundown-start" class="form-label fw-semibold">Mulai <span class="text-danger">*</span></label>
                                <input type="time" id="rundown-start" class="form-control form-control-sm @error('startTime') is-invalid @enderror" wire:model="startTime">
                                @error('startTime') <div class="invalid-feedback">{{ $message }}</div> @enderror
                            </div>
                            <div class="col-6">
                                <label for="rundown-end" class="form-label fw-semibold">Selesai</label>
                                <input type="time" id="rundown-end" class="form-control form-control-sm @error('endTime') is-invalid @enderror" wire:model="endTime">
                                @error('endTime') <div class="invalid-feedback">{{ $message }}</div> @enderror
                            </div>
                        </div>
                        <div class="mb-3">
                            <label for="rundown-desc" class="form-label fw-semibold">Keterangan</label>
                            <textarea id="rundown-desc" class="form-control form-control-sm @error('description') is-invalid @enderror" wire:model="description" rows="2" placeholder="Opsional"></textarea>
                            @error('description') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>
                        <div class="d-flex gap-2">
                            <button type="submit" class="btn btn-primary btn-sm w-100" wire:loading.attr="disabled" wire:target="save">
                                <span wire:loading.remove wire:target="save">
                                    <i class="ti ti-device-floppy me-1"></i> {{ $editingId ? 'Perbarui' : 'Simpan' }}
                                </span>
                                <span wire:loading wire:target="save">
                                    <span class="spinner-border spinner-border-sm me-1" role="status" aria-hidden="true"></span> Menyimpan...
                                </span>
                            </button>
                            @if($editingId)
                                <button type="button" class="btn btn-light btn-sm" wire:click="$set('editingId', null)">
                                    Batal
                                </button>
                            @endif
                        </div>
                    </form>
                </div>
            </div>

            {{-- Generate dari Undian --}}
            <div class="card w-100 mb-4">
                <div class="card-body p-4">
                    <div class="mb-3">
                        <h5 class="card-title fw-semibold mb-1">
                            <i class="ti ti-arrows-shuffle text-primary me-1"></i> Generate dari Undian
                        </h5>
                        <p class="text-muted small mb-0">Buat item rundown otomatis dari hasil undian (urutan tampil) kategori terpilih. Jam disusun berantai sesuai durasi tiap pasukan.</p>
                    </div>
                    <div class="mb-3">
                        <label for="import-category" class="form-label fw-semibold">Kategori Lomba <span class="text-danger">*</span></label>
                        <select id="import-category" class="form-select form-select-sm @error('importCategoryId') is-invalid @enderror" wire:model.live="importCategoryId">
                            <option value="">-- Pilih Kategori --</option>
                            @foreach($categories as $cat)
                                @php $catLabel = !empty($cat['parent']) ? $cat['parent']['name'] . ' - ' . $cat['name'] : $cat['name']; @endphp
                                <option value="{{ $cat['id'] }}">{{ $catLabel }}</option>
                            @endforeach
                        </select>
                        @error('importCategoryId') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>
                    <div class="mb-3">
                        <label for="import-location" class="form-label fw-semibold">Lokasi / Lapangan</label>
                        <input type="text" id="import-location" class="form-control form-control-sm" wire:model="importLocation" placeholder="Misal: Lapang A (LOBB) / Lapang B (RUKIBRA)">
                        <div class="d-flex flex-wrap gap-1 mt-2">
                            @foreach(['Lapang A', 'Lapang B'] as $presetLoc)
                                <button type="button" wire:click="$set('importLocation', '{{ $presetLoc }}')" class="btn btn-sm btn-outline-secondary py-0 px-2 fs-2">{{ $presetLoc }}</button>
                            @endforeach
                        </div>
                    </div>
                    <div class="row g-2 mb-3">
                        <div class="col-6">
                            <label for="import-start" class="form-label fw-semibold">Jam Mulai <span class="text-danger">*</span></label>
                            <input type="time" id="import-start" class="form-control form-control-sm @error('importStartTime') is-invalid @enderror" wire:model="importStartTime">
                            @error('importStartTime') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>
                        <div class="col-6">
                            <label for="import-duration" class="form-label fw-semibold">Durasi/Pasukan <span class="text-danger">*</span></label>
                            <input type="number" id="import-duration" min="1" max="600" class="form-control form-control-sm @error('importDefaultDuration') is-invalid @enderror" wire:model="importDefaultDuration" placeholder="10">
                            @error('importDefaultDuration') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>
                    </div>
                    <button type="button"
                        class="btn btn-warning btn-sm w-100 fw-semibold"
                        wire:click="generateFromDrawing"
                        wire:loading.attr="disabled"
                        wire:target="generateFromDrawing"
                        wire:confirm="Item rundown dari undian kategori ini akan dibuat ulang (yang lama diganti). Lanjutkan?">
                        <span wire:loading.remove wire:target="generateFromDrawing">
                            <i class="ti ti-arrows-shuffle me-1"></i> Generate Rundown
                        </span>
                        <span wire:loading wire:target="generateFromDrawing">
                            <span class="spinner-border spinner-border-sm me-1" role="status" aria-hidden="true"></span> Memproses...
                        </span>
                    </button>
                </div>
            </div>
        </div>
    </div>
</div>
