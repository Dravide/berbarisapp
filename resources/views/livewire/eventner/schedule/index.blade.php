<div>
    {{-- Page Header --}}
    <div class="card bg-info-subtle shadow-none position-relative overflow-hidden mb-4">
        <div class="card-body px-4 py-3">
            <div class="row align-items-center">
                <div class="col-9">
                    <h4 class="fw-semibold mb-8">Jadwal Pertandingan</h4>
                    <nav aria-label="breadcrumb">
                        <ol class="breadcrumb mb-1">
                            <li class="breadcrumb-item">
                                <a class="text-muted text-decoration-none" href="{{ route('dashboard') }}">Home</a>
                            </li>
                            <li class="breadcrumb-item active" aria-current="page">Jadwal Pertandingan</li>
                        </ol>
                    </nav>
                    <p class="mb-0 text-muted fs-2">
                        Pertandingan per tingkat, grup, dan venue yang tampil di halaman Rundown publik.
                    </p>
                </div>
                <div class="col-3 text-end mb-n5">
                    <img src="{{ asset('templates/assets/images/breadcrumb/ChatBc.png') }}" alt="" class="img-fluid mb-n4" style="max-height: 80px;" />
                </div>
            </div>
        </div>
    </div>

    <div class="row">
        {{-- Daftar Jadwal --}}
        <div class="col-lg-8">
            <div class="card w-100 mb-4">
                <div class="card-body p-4">
                    <div class="d-flex flex-wrap justify-content-between align-items-center gap-3 pb-3 mb-3 border-bottom">
                        <div>
                            <h5 class="card-title fw-semibold mb-1">
                                <i class="ti ti-calendar-time text-primary me-1"></i> Daftar Jadwal ({{ $items->count() }})
                            </h5>
                            <p class="text-muted small mb-0">Urutan jadwal pertandingan per tanggal, jam, tingkat, grup, dan venue.</p>
                        </div>
                        @if($items->count() > 0)
                            <a href="{{ event_url($eventner, 'rundown') }}" target="_blank" class="btn btn-sm btn-outline-primary">
                                <i class="ti ti-external-link me-1"></i> Lihat di Landing
                            </a>
                        @endif
                    </div>

                    <div class="table-responsive">
                        @if($items->count() > 0)
                            <table class="table align-middle mb-0">
                                <thead class="table-light">
                                    <tr>
                                        <th class="border-bottom-0" width="50px"><h6 class="fw-semibold mb-0">#</h6></th>
                                        <th class="border-bottom-0" width="110px"><h6 class="fw-semibold mb-0">Tanggal</h6></th>
                                        <th class="border-bottom-0" width="120px"><h6 class="fw-semibold mb-0">Jam</h6></th>
                                        <th class="border-bottom-0"><h6 class="fw-semibold mb-0">Pertandingan</h6></th>
                                        <th class="border-bottom-0" width="110px"><h6 class="fw-semibold mb-0">Venue</h6></th>
                                        <th class="border-bottom-0 text-center" width="150px"><h6 class="fw-semibold mb-0">Aksi</h6></th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($items as $i => $item)
                                        <tr wire:key="schedule-{{ $item->id }}">
                                            <td class="text-muted">{{ $i + 1 }}</td>
                                            <td class="text-muted small">
                                                {{ $item->tanggal?->format('d M Y') ?? \Carbon\Carbon::parse($eventner->tanggal)->format('d M Y') }}
                                            </td>
                                            <td>
                                                <span class="badge bg-primary-subtle text-primary font-monospace px-2 py-1">
                                                    {{ $item->start_time?->format('H:i') }}
                                                    @if($item->end_time)
                                                        - {{ $item->end_time->format('H:i') }}
                                                    @endif
                                                </span>
                                            </td>
                                            <td>
                                                <h6 class="fw-semibold mb-0">{{ $item->title ?? $item->category?->name }}</h6>
                                                <span class="text-muted small">
                                                    {{ $item->category?->parent?->name ? $item->category->parent->name . ' - ' . $item->category->name : $item->category?->name }}
                                                    @if($item->group) &middot; {{ $item->group->name }} @endif
                                                    @if($item->round) &middot; {{ $item->round->name }} @endif
                                                </span>
                                            </td>
                                            <td class="text-muted small">
                                                @if($item->venue)
                                                    <i class="ti ti-map-pin me-1"></i>{{ $item->venue->name }}
                                                @else
                                                    -
                                                @endif
                                            </td>
                                            <td class="text-center">
                                                <div class="d-flex gap-1 justify-content-center">
                                                    <button type="button" class="btn btn-sm btn-outline-secondary p-1" wire:click="moveUp({{ $item->id }})" title="Naik" aria-label="Pindah jadwal ke atas" @if($i === 0) disabled @endif>
                                                        <i class="ti ti-arrow-up"></i>
                                                    </button>
                                                    <button type="button" class="btn btn-sm btn-outline-secondary p-1" wire:click="moveDown({{ $item->id }})" title="Turun" aria-label="Pindah jadwal ke bawah" @if($i === $items->count() - 1) disabled @endif>
                                                        <i class="ti ti-arrow-down"></i>
                                                    </button>
                                                    <button type="button" class="btn btn-sm btn-outline-primary p-1" wire:click="edit({{ $item->id }})" title="Edit" aria-label="Edit jadwal">
                                                        <i class="ti ti-pencil"></i>
                                                    </button>
                                                    <button type="button" class="btn btn-sm btn-outline-danger p-1" wire:click="delete({{ $item->id }})" wire:confirm="Hapus jadwal ini?" title="Hapus" aria-label="Hapus jadwal">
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
                                <i class="ti ti-calendar-time fs-10 text-muted d-block mb-3" aria-hidden="true"></i>
                                <h5 class="fw-semibold text-muted">Belum Ada Jadwal</h5>
                                <p class="text-muted mb-0">Tambahkan manual atau generate dari hasil undian di panel kanan.</p>
                            </div>
                        @endif
                    </div>
                </div>
            </div>
        </div>

        <div class="col-lg-4">
            {{-- Tambah / Edit --}}
            <div class="card w-100 mb-4">
                <div class="card-body p-4">
                    <div class="mb-3">
                        <h5 class="card-title fw-semibold mb-1">
                            <i class="ti ti-edit text-primary me-1"></i> {{ $editingId ? 'Edit Jadwal' : 'Tambah Jadwal' }}
                        </h5>
                        <p class="text-muted small mb-0">Atur jadwal pertandingan untuk tingkat, grup, babak, dan venue tertentu.</p>
                    </div>
                    <form wire:submit="save">
                        <div class="mb-3">
                            <label for="sched-category" class="form-label fw-semibold">Tingkat Lomba <span class="text-danger">*</span></label>
                            <select id="sched-category" class="form-select form-select-sm @error('categoryId') is-invalid @enderror" wire:model="categoryId">
                                <option value="">-- Pilih Tingkat --</option>
                                @foreach($categories as $cat)
                                    @php $catLabel = !empty($cat['parent']) ? $cat['parent']['name'] . ' - ' . $cat['name'] : $cat['name']; @endphp
                                    <option value="{{ $cat['id'] }}">{{ $catLabel }}</option>
                                @endforeach
                            </select>
                            @error('categoryId') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>
                        <div class="row g-2 mb-3">
                            <div class="col-6">
                                <label for="sched-group" class="form-label fw-semibold">Grup</label>
                                <select id="sched-group" class="form-select form-select-sm" wire:model="groupId">
                                    <option value="">- Semua -</option>
                                    @foreach($this->groups as $g)
                                        <option value="{{ $g->id }}">{{ $g->name }}</option>
                                    @endforeach
                                </select>
                                @if(count($categories) > 0 && !$this->groups->count())
                                    <span class="text-muted fs-2 d-block mt-1">Tingkat ini belum punya grup (diatur di tab "Grup &amp; Juri").</span>
                                @endif
                            </div>
                            <div class="col-6">
                                <label for="sched-round" class="form-label fw-semibold">Babak</label>
                                <select id="sched-round" class="form-select form-select-sm" wire:model="roundId">
                                    <option value="">- Penyisihan -</option>
                                    @foreach($this->rounds as $r)
                                        <option value="{{ $r->id }}">{{ $r->name }}</option>
                                    @endforeach
                                </select>
                                @if(count($categories) > 0 && !$this->rounds->count())
                                    <span class="text-muted fs-2 d-block mt-1">Tingkat ini belum punya babak (diatur di tab "Babak").</span>
                                @endif
                            </div>
                        </div>
                        <div class="row g-2 mb-3">
                            <div class="col-6">
                                <label for="sched-start" class="form-label fw-semibold">Mulai <span class="text-danger">*</span></label>
                                <input type="time" id="sched-start" class="form-control form-control-sm @error('startTime') is-invalid @enderror" wire:model="startTime">
                                @error('startTime') <div class="invalid-feedback">{{ $message }}</div> @enderror
                            </div>
                            <div class="col-6">
                                <label for="sched-end" class="form-label fw-semibold">Selesai</label>
                                <input type="time" id="sched-end" class="form-control form-control-sm @error('endTime') is-invalid @enderror" wire:model="endTime">
                                @error('endTime') <div class="invalid-feedback">{{ $message }}</div> @enderror
                            </div>
                        </div>
                        <div class="row g-2 mb-3">
                            <div class="col-6">
                                <label for="sched-date" class="form-label fw-semibold">Tanggal</label>
                                <input type="date" id="sched-date" class="form-control form-control-sm @error('tanggal') is-invalid @enderror" wire:model="tanggal">
                                @error('tanggal') <div class="invalid-feedback">{{ $message }}</div> @enderror
                            </div>
                            <div class="col-6">
                                <label for="sched-venue" class="form-label fw-semibold">Venue</label>
                                <select id="sched-venue" class="form-select form-select-sm" wire:model="venueId">
                                    <option value="">- Tanpa venue -</option>
                                    @foreach($venues as $v)
                                        <option value="{{ $v['id'] }}">{{ $v['name'] }}</option>
                                    @endforeach
                                </select>
                            </div>
                        </div>
                        <div class="mb-3">
                            <label for="sched-title" class="form-label fw-semibold">Judul</label>
                            <input type="text" id="sched-title" class="form-control form-control-sm" wire:model="title" placeholder="Opsional, bila kosong pakai nama tingkat">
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
                        <p class="text-muted small mb-0">Buat jadwal otomatis dari urutan undian tingkat terpilih. Venue diambil dari pengaturan venue tingkat; jam disusun berantai sesuai durasi.</p>
                    </div>
                    <div class="mb-3">
                        <label for="sched-import-category" class="form-label fw-semibold">Tingkat Lomba <span class="text-danger">*</span></label>
                        <select id="sched-import-category" class="form-select form-select-sm @error('importCategoryId') is-invalid @enderror" wire:model="importCategoryId">
                            <option value="">-- Pilih Tingkat --</option>
                            @foreach($categories as $cat)
                                @php $catLabel = !empty($cat['parent']) ? $cat['parent']['name'] . ' - ' . $cat['name'] : $cat['name']; @endphp
                                <option value="{{ $cat['id'] }}">{{ $catLabel }}</option>
                            @endforeach
                        </select>
                        @error('importCategoryId') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>
                    <div class="row g-2 mb-3">
                        <div class="col-6">
                            <label for="sched-import-start" class="form-label fw-semibold">Jam Mulai <span class="text-danger">*</span></label>
                            <input type="time" id="sched-import-start" class="form-control form-control-sm @error('importStartTime') is-invalid @enderror" wire:model="importStartTime">
                            @error('importStartTime') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>
                        <div class="col-6">
                            <label for="sched-import-duration" class="form-label fw-semibold">Durasi/Pasukan <span class="text-danger">*</span></label>
                            <input type="number" id="sched-import-duration" min="1" max="600" class="form-control form-control-sm @error('importDefaultDuration') is-invalid @enderror" wire:model="importDefaultDuration" placeholder="30">
                            @error('importDefaultDuration') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>
                    </div>
                    <button type="button"
                        class="btn btn-warning btn-sm w-100 fw-semibold"
                        wire:click="generateFromDrawing"
                        wire:loading.attr="disabled"
                        wire:target="generateFromDrawing"
                        wire:confirm="Jadwal generate lama untuk tingkat ini akan dihapus dan dibuat ulang. Lanjutkan?">
                        <span wire:loading.remove wire:target="generateFromDrawing">
                            <i class="ti ti-wand me-1"></i> Generate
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
