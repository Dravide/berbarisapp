<div>
    {{-- Page Header --}}
    <div class="card bg-info-subtle shadow-none position-relative overflow-hidden mb-4">
        <div class="card-body px-4 py-3">
            <div class="row align-items-center">
                <div class="col-9">
                    <h4 class="fw-semibold mb-8">Hasil Pengundian Urutan Tampil</h4>
                    <nav aria-label="breadcrumb">
                        <ol class="breadcrumb">
                            <li class="breadcrumb-item">
                                <a class="text-muted text-decoration-none" href="{{ route('dashboard') }}">Home</a>
                            </li>
                            <li class="breadcrumb-item" aria-current="page">Pengundian</li>
                            <li class="breadcrumb-item active" aria-current="page">Hasil Pengundian</li>
                        </ol>
                    </nav>
                </div>
                <div class="col-3 text-end mb-n5">
                    <img src="{{ asset('templates/assets/images/breadcrumb/ChatBc.png') }}" alt="" class="img-fluid mb-n4" style="max-height: 80px;" />
                </div>
            </div>
        </div>
    </div>

    {{-- Drawing Code --}}
    <div class="card w-100 mb-4">
        <div class="card-header bg-primary text-white">
            <h5 class="mb-0 text-white fw-semibold"><i class="ti ti-lock me-1"></i> Kode Proteksi Pengundian</h5>
        </div>
        <div class="card-body p-4">
            <form wire:submit="saveDrawingCode">
                <div class="row align-items-end g-3">
                    <div class="col-md-6">
                        <label for="drawing_code" class="form-label fw-semibold">Kode Proteksi Halaman Spin Pengundian</label>
                        <input type="text" id="drawing_code" class="form-control @error('drawing_code') is-invalid @enderror" wire:model="drawing_code" placeholder="Misal: 123456">
                        @error('drawing_code') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        <small class="form-text text-muted">Kosongkan jika tidak ingin diproteksi kode.</small>
                    </div>
                    <div class="col-md-6 pb-md-4">
                        <button type="submit" class="btn btn-primary" wire:loading.attr="disabled" wire:target="saveDrawingCode">
                            <span wire:loading.remove wire:target="saveDrawingCode">
                                <i class="ti ti-device-floppy me-1"></i> Simpan
                            </span>
                            <span wire:loading wire:target="saveDrawingCode">
                                <span class="spinner-border spinner-border-sm me-1" role="status" aria-hidden="true"></span> Menyimpan...
                            </span>
                        </button>
                    </div>
                </div>
            </form>
        </div>
    </div>

    {{-- Kategori Select --}}
    <div class="mb-4 d-flex gap-2 flex-wrap" style="max-width: 700px;">
        <div class="input-group" style="max-width: 380px;">
            <span class="input-group-text bg-primary text-white"><i class="ti ti-category"></i></span>
            <select class="form-select" wire:model.live="activeTab" aria-label="Pilih kategori lomba">
                @foreach($categories as $cat)
                    @php $tabLabel = !empty($cat['parent']) ? $cat['parent']['name'] . ' - ' . $cat['name'] : $cat['name']; @endphp
                    <option value="{{ $cat['id'] }}">{{ $tabLabel }}</option>
                @endforeach
            </select>
        </div>
        @if($this->rounds->isNotEmpty())
            <div class="input-group" style="max-width: 240px;">
                <span class="input-group-text bg-success-subtle text-success"><i class="ti ti-flag"></i></span>
                <select class="form-select" wire:change="switchRound($event.target.value)" aria-label="Pilih babak">
                    <option value="">Penyisihan / Semua</option>
                    @foreach($this->rounds as $round)
                        <option value="{{ $round->id }}" @selected((string) $activeRoundId === (string) $round->id)>{{ $round->name }}{{ $round->isFinal() ? ' (Final)' : '' }}</option>
                    @endforeach
                </select>
            </div>
        @endif
        @if($this->groups->isNotEmpty())
            <div class="input-group" style="max-width: 240px;">
                <span class="input-group-text bg-warning-subtle text-warning"><i class="ti ti-users-group"></i></span>
                <select class="form-select" wire:change="switchGroup($event.target.value)" @disabled($this->rounds->firstWhere('id', (int) $activeRoundId)?->isFinal()) aria-label="Pilih grup">
                    <option value="">Seluruh Tingkat</option>
                    @foreach($this->groups as $group)
                        <option value="{{ $group->id }}" @selected((string) $activeGroupId === (string) $group->id)>{{ $group->name }}</option>
                    @endforeach
                </select>
            </div>
        @endif
    </div>
    @error('activeGroupId') <div class="alert alert-danger py-2 fs-2 border-0 bg-danger-subtle text-danger">{{ $message }}</div> @enderror
    @error('activeRoundId') <div class="alert alert-danger py-2 fs-2 border-0 bg-danger-subtle text-danger">{{ $message }}</div> @enderror
    @if($this->rounds->firstWhere('id', (int) $activeRoundId)?->isFinal())
        <div class="alert alert-success border-0 bg-success-subtle text-success py-2 fs-2">
            <i class="ti ti-flag me-1"></i> Mengundi <strong>babak final</strong>: satu pool se-tingkat, grup asal tidak berlaku. Nomor final tidak diambil dari nomor undian grup.
        </div>
    @endif

    <div class="row">
        {{-- Results Table --}}
        <div class="col-lg-8">
            <div class="card w-100 mb-4">
                <div class="card-header bg-primary text-white d-flex justify-content-between align-items-center flex-wrap gap-2">
                    <h5 class="card-title fw-semibold mb-0 text-white">
                        <i class="ti ti-list-numbers me-2"></i> Hasil Undian
                    </h5>
                    <div class="d-flex gap-2">
                        @if($drawnResults->count() > 0)
                            <a href="{{ route('eventner.drawing.print', array_filter(['competition_category_id' => $activeTab, 'competition_group_id' => $activeGroupId ?: null, 'competition_round_id' => $activeRoundId ?: null])) }}" target="_blank" class="btn btn-sm btn-success">
                                <i class="ti ti-download me-1"></i> Unduh / Cetak
                            </a>
                        @endif
                        <a href="{{ event_url($eventner, 'drawing.spin') }}" target="_blank" class="btn btn-sm btn-light">
                            <i class="ti ti-arrows-shuffle me-1"></i> Layar Spin
                        </a>
                        <button class="btn btn-sm btn-danger" wire:click="resetDrawing" wire:confirm="Yakin reset semua hasil undian kategori ini?">
                            <i class="ti ti-refresh me-1"></i> Reset
                        </button>
                    </div>
                </div>
                <div class="card-body p-0">
                    <div class="table-responsive">
                        @if($drawnResults->count() > 0)
                            <table class="table align-middle mb-0">
                                <thead class="table-light">
                                    <tr>
                                        <th class="border-bottom-0 ps-4" width="70px">
                                            <h6 class="fw-semibold mb-0">Urutan</h6>
                                        </th>
                                        <th class="border-bottom-0">
                                            <h6 class="fw-semibold mb-0">Sekolah</h6>
                                        </th>
                                        <th class="border-bottom-0" width="100px">
                                            <h6 class="fw-semibold mb-0">NPSN</h6>
                                        </th>
                                        <th class="border-bottom-0 text-center" width="80px">
                                            <h6 class="fw-semibold mb-0">Aksi</h6>
                                        </th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($drawnResults as $reg)
                                        <tr>
                                            <td class="ps-4">
                                                {{-- Di babak final nomor undiannya hidup di baris babak, bukan di kolom registrasi. --}}
                                                <span class="badge bg-primary-subtle text-primary px-3 py-2 fs-3">{{ $nomorBabak ? ($nomorBabak[$reg->id] ?? '-') : $reg->urutan_tampil }}</span>
                                            </td>
                                            <td>
                                                <h6 class="fw-semibold mb-0">{{ $reg->display_name }}</h6>
                                            </td>
                                            <td>
                                                <span class="text-muted">{{ $reg->npsn }}</span>
                                            </td>
                                            <td class="text-center">
                                                <button class="btn btn-sm btn-outline-danger p-1" wire:click="removeDrawing({{ $reg->id }})" title="Hapus urutan" aria-label="Hapus urutan">
                                                    <i class="ti ti-x"></i>
                                                </button>
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        @else
                            <div class="text-center py-5">
                                <i class="ti ti-arrows-shuffle fs-10 text-muted d-block mb-3"></i>
                                <h5 class="fw-semibold text-muted">Belum Ada Hasil Undian</h5>
                                <p class="text-muted">Lakukan pengundian melalui Layar Spin atau input manual.</p>
                            </div>
                        @endif
                    </div>
                </div>
            </div>
        </div>

        {{-- Manual Input --}}
        <div class="col-lg-4">
            <div class="card w-100 mb-4">
                <div class="card-body p-4">
                    <div class="mb-3">
                        <h5 class="card-title fw-semibold mb-1">
                            <i class="ti ti-edit me-1"></i> Input Manual
                        </h5>
                        <p class="text-muted small mb-0">Tetapkan nomor urut tampil secara langsung.</p>
                    </div>
                    @if($undrawnParticipants->count() > 0)
                        <div class="mb-3">
                            <label for="manualRegistrationId" class="form-label fw-semibold">Peserta</label>
                            <select id="manualRegistrationId" wire:model="manualRegistrationId" class="form-select form-select-sm @error('manualRegistrationId') is-invalid @enderror">
                                <option value="">-- Cari Peserta --</option>
                                @foreach($undrawnParticipants as $p)
                                    <option value="{{ $p->id }}">{{ $p->display_name }} ({{ $p->npsn }})</option>
                                @endforeach
                            </select>
                            @error('manualRegistrationId')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        <div class="mb-3">
                            <label for="manualUrutan" class="form-label fw-semibold">Nomor Urut</label>
                            <input type="number" id="manualUrutan" class="form-control form-control-sm @error('manualUrutan') is-invalid @enderror" wire:model="manualUrutan" min="1" placeholder="Contoh: 1">
                            @error('manualUrutan')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        <button type="button" class="btn btn-primary w-100 btn-sm" wire:click="assignManual" wire:loading.attr="disabled" wire:target="assignManual">
                            <span wire:loading.remove wire:target="assignManual">
                                <i class="ti ti-check me-1"></i> Simpan
                            </span>
                            <span wire:loading wire:target="assignManual">
                                <span class="spinner-border spinner-border-sm me-1" role="status" aria-hidden="true"></span> Menyimpan...
                            </span>
                        </button>
                    @else
                        <div class="text-center py-3">
                            <i class="ti ti-checks fs-8 text-success d-block mb-2"></i>
                            <p class="text-muted mb-0">Semua peserta sudah mendapat urutan.</p>
                        </div>
                    @endif
                </div>
            </div>

            {{-- Quick Actions --}}
            <div class="card w-100 mb-4">
                <div class="card-body p-4 pb-2">
                    <h5 class="card-title fw-semibold mb-1">
                        <i class="ti ti-external-link me-1"></i> Tautan Cepat
                    </h5>
                    <p class="text-muted small mb-0">Akses halaman publik pengundian dan daftar peserta.</p>
                </div>
                <div class="list-group list-group-flush">
                    <a href="{{ event_url($eventner, 'drawing.spin') }}" target="_blank" class="list-group-item list-group-item-action d-flex align-items-center bg-primary-subtle">
                        <i class="ti ti-arrows-shuffle fs-5 me-2 text-primary"></i>
                        <span class="fw-semibold">Layar Pengundian (Spin)</span>
                    </a>
                    <a href="{{ event_url($eventner, 'drawing.results') }}" target="_blank" class="list-group-item list-group-item-action d-flex align-items-center">
                        <i class="ti ti-list-numbers fs-5 me-2"></i> Lihat Hasil Undian (Publik)
                    </a>
                    <a href="{{ route('eventner.participants.index') }}" class="list-group-item list-group-item-action d-flex align-items-center">
                        <i class="ti ti-users fs-5 me-2"></i> Kelola Peserta
                    </a>
                </div>
            </div>
        </div>
    </div>

    @push('scripts')
    <link rel="stylesheet" href="{{ asset('templates/assets/libs/select2/dist/css/select2.min.css') }}">
    <script src="{{ asset('templates/assets/libs/select2/dist/js/select2.full.min.js') }}"></script>
    @endpush
</div>
