<div>
    {{-- Page Header --}}
    <div class="card bg-info-subtle shadow-none position-relative overflow-hidden mb-4">
        <div class="card-body px-4 py-3">
            <div class="row align-items-center">
                <div class="col-9">
                    <h4 class="fw-semibold mb-8">Kategori Juara</h4>
                    <nav aria-label="breadcrumb">
                        <ol class="breadcrumb">
                            <li class="breadcrumb-item"><a class="text-muted text-decoration-none" href="{{ route('dashboard') }}">Home</a></li>
                            <li class="breadcrumb-item" aria-current="page">{{ $eventner->nama_event }}</li>
                            <li class="breadcrumb-item active" aria-current="page">Kategori Juara</li>
                        </ol>
                    </nav>
                </div>
                <div class="col-3 text-end mb-n5">
                    <img src="{{ asset('templates/assets/images/breadcrumb/ChatBc.png') }}" alt="" class="img-fluid mb-n4" style="max-height: 80px;" />
                </div>
            </div>
        </div>
    </div>

    {{-- Competition Category Filter --}}
    <div class="card w-100 mb-4">
        <div class="card-body p-4">
            <div class="d-flex align-items-center justify-content-between flex-wrap gap-3">
                <div class="d-flex align-items-center gap-3 flex-wrap">
                    <div class="input-group" style="max-width: 360px;">
                        <span class="input-group-text bg-primary-subtle text-primary"><i class="ti ti-category"></i></span>
                        <select class="form-select" wire:model.live="selectedCompetitionCategoryId" aria-label="Pilih tingkat lomba">
                            @foreach($competitionCategories as $cc)
                                <option value="{{ $cc->id }}">{{ $cc->full_name }} ({{ $cc->registrations_count }})</option>
                            @endforeach
                        </select>
                    </div>
                    @if($scopes->isNotEmpty())
                        <div class="input-group" style="max-width: 260px;">
                            <span class="input-group-text {{ $selectedRound?->isFinal() ? 'bg-warning-subtle text-warning' : 'bg-info-subtle text-info' }}">
                                <i class="ti {{ $selectedScope['icon'] ?? 'ti-trophy' }}"></i>
                            </span>
                            <select class="form-select" wire:model.live="selectedScopeId" title="Lingkup juara" aria-label="Pilih lingkup juara">
                                <option value="">Seluruh Ruang Penilaian</option>
                                @foreach($scopes as $scope)
                                    <option value="{{ $scope['key'] }}">{{ $scope['label'] }}</option>
                                @endforeach
                            </select>
                        </div>
                    @endif
                </div>
                <div class="d-flex flex-wrap gap-2">
                    <a href="{{ route('eventner.champion-categories.videotron', array_filter([
                            'competition_category_id' => $selectedCompetitionCategoryId,
                            'scope_id' => $selectedScopeId ?: null,
                       ])) }}"
                       class="btn btn-sm btn-dark px-3 fw-semibold"
                       title="Buka panel operator untuk mengendalikan layar videotron pengumuman juara">
                        <i class="ti ti-device-tv me-1"></i> Operator Videotron
                    </a>
                    <a href="{{ route('eventner.champion-categories.berita-acara-pdf', array_filter([
                            'competition_category_id' => $selectedCompetitionCategoryId,
                            'competition_round_id' => $selectedRound?->id,
                            'competition_group_id' => $selectedGroup?->id,
                       ])) }}"
                       class="btn btn-sm btn-outline-primary px-3 fw-semibold" target="_blank"
                       title="Cetak Berita Acara Dewan Juri penetapan kategori juara resmi">
                        <i class="ti ti-certificate me-1"></i> Berita Acara Juri (PDF)
                    </a>
                    <a href="{{ route('eventner.champion-categories.pdf', array_filter([
                            'competition_category_id' => $selectedCompetitionCategoryId,
                            'competition_round_id' => $selectedRound?->id,
                            'competition_group_id' => $selectedGroup?->id,
                       ])) }}"
                       class="btn btn-sm btn-outline-danger px-3 fw-semibold" target="_blank"
                       title="Rekap seluruh kategori juara event, dikelompokkan per tingkat lomba">
                        <i class="ti ti-file-type-pdf me-1"></i> Unduh Semua PDF
                    </a>
                    <button type="button" wire:click="create" class="btn btn-sm btn-primary px-3 fw-semibold">
                        <i class="ti ti-plus me-1"></i> Tambah Kategori
                    </button>
                </div>
            </div>
            @error('selectedScopeId') <div class="alert alert-danger py-2 fs-2 mt-3 mb-0 border-0 bg-danger-subtle text-danger">{{ $message }}</div> @enderror
        </div>
    </div>

    {{-- MODAL: Tambah/Edit Kategori Juara --}}
    @if($showForm)
    <div class="modal fade show d-block" tabindex="-1" style="background-color: rgba(0,0,0,0.5);" wire:keydown.escape="cancel">
        <div class="modal-dialog modal-dialog-centered modal-dialog-scrollable modal-lg">
            <div class="modal-content">
                <div class="modal-header border-bottom">
                    <h5 class="modal-title fw-semibold">
                        <i class="ti {{ $editingId ? 'ti-edit' : 'ti-plus' }} text-primary me-2"></i>
                        {{ $editingId ? 'Edit Kategori Juara' : 'Tambah Kategori Juara' }}
                    </h5>
                    <button type="button" class="btn-close" wire:click="cancel" aria-label="Tutup"></button>
                </div>
                <div class="modal-body p-4" style="max-height: 70vh; overflow-y: auto;">
                    <div class="row">
                        {{-- Left Column: Basic Info --}}
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="champ-name" class="form-label fw-semibold">Nama Kategori Juara <span class="text-danger">*</span></label>
                                <input type="text" id="champ-name" wire:model="name" class="form-control @error('name') is-invalid @enderror" placeholder="Contoh: Juara Umum, Pembaki Terbaik...">
                                @error('name') <div class="invalid-feedback">{{ $message }}</div> @enderror
                            </div>

                            <div class="mb-3">
                                <label for="champ-desc" class="form-label fw-semibold">Deskripsi</label>
                                <textarea id="champ-desc" wire:model="description" class="form-control" rows="2" placeholder="Opsional: keterangan tambahan..."></textarea>
                            </div>

                            <div class="mb-3">
                                <label for="champ-qty" class="form-label fw-semibold">Jumlah Juara (Top N) <span class="text-danger">*</span></label>
                                <div class="input-group">
                                    <span class="input-group-text"><i class="ti ti-users"></i></span>
                                    <input type="number" id="champ-qty" wire:model="quantity" class="form-control @error('quantity') is-invalid @enderror" min="1" placeholder="Contoh: 3, 6, 10...">
                                    @error('quantity') <div class="invalid-feedback">{{ $message }}</div> @enderror
                                </div>
                                <div class="form-text"><i class="ti ti-info-circle me-1"></i>Jumlah peringkat teratas yang akan ditampilkan.</div>
                            </div>

                            <div class="mb-3">
                                <div class="form-check form-switch">
                                    <input class="form-check-input" type="checkbox" wire:model="isPublic" id="isPublic" role="switch">
                                    <label class="form-check-label fw-semibold" for="isPublic">
                                        <i class="ti ti-world me-1"></i> Tampilkan di Laman Hasil
                                    </label>
                                </div>
                                <div class="form-text"><i class="ti ti-info-circle me-1"></i>Jika aktif, tampil di halaman publik <strong>Hasil Perlombaan</strong>.</div>
                            </div>
                        </div>

                        {{-- Right Column: Rubrik & Tie Break --}}
                        <div class="col-md-6">
                            {{-- Rubrik Penilaian --}}
                            <div class="mb-4">
                                <label class="form-label fw-semibold">Rubrik Penilaian <span class="text-danger">*</span></label>
                                <p class="text-muted small mb-2">Centang rubrik yang masuk perhitungan juara. Buka sub-kategori untuk memilih kriteria satu per satu.</p>
                                @error('selectedSubCategories') <div class="text-danger small mb-2">{{ $message }}</div> @enderror

                                <div class="border rounded p-3 bg-body-tertiary" style="max-height: 340px; overflow-y: auto;">
                                    @foreach($rubrikByLevel as $levelGroup)
                                        <div class="mb-3">
                                            <div class="fw-semibold text-primary small mb-1" style="text-transform: uppercase; letter-spacing: 0.5px;">
                                                <i class="ti ti-layers-subtract me-1"></i>{{ $levelGroup['level_name'] }}
                                            </div>
                                            @foreach($levelGroup['sections'] as $section)
                                                @if($section['section_name'] !== '')
                                                    <div class="d-flex align-items-center gap-1 mt-2 mb-1">
                                                        <i class="ti ti-corner-down-right text-muted"></i>
                                                        <span class="badge {{ $section['is_final'] ? 'bg-warning-subtle text-warning' : 'bg-secondary-subtle text-secondary' }}">{{ $section['section_name'] }}</span>
                                                    </div>
                                                @endif
                                                <div class="{{ $section['section_name'] !== '' ? 'ms-3 ps-2 border-start' : '' }}">
                                                    @foreach($section['categories'] as $cat)
                                                        @php $state = $checkStates['rubrik'][$cat->id] ?? null; @endphp
                                                        @if($state)
                                                        <div class="mb-2">
                                                            <div class="form-check">
                                                                <input class="form-check-input" type="checkbox"
                                                                    wire:click="toggleCategory({{ $cat->id }})"
                                                                    {{ $state['checked'] ? 'checked' : '' }}
                                                                    data-indeterminate="{{ $state['indeterminate'] ? '1' : '0' }}"
                                                                    id="ac_{{ $cat->id }}"
                                                                    @if(empty($state['sub_ids'])) disabled @endif>
                                                                <label class="form-check-label fw-semibold text-body" for="ac_{{ $cat->id }}">
                                                                    {{ $cat->name }}
                                                                </label>
                                                                <span class="text-muted small ms-1">
                                                                    ({{ count($state['criteria_ids']) }} kriteria)
                                                                </span>
                                                            </div>
                                                            @if(count($state['sub_ids']) > 0)
                                                                <div class="ms-4 mt-1">
                                                                    @foreach($cat->subCategories as $sub)
                                                                        @php
                                                                            $subState = $state['subs'][$sub->id] ?? null;
                                                                            $isOpen = in_array((string) $sub->id, $expandedSubIds, true);
                                                                        @endphp
                                                                        @if($subState)
                                                                        <div class="form-check mb-1 d-flex align-items-center gap-1">
                                                                            @if(count($subState['criteria_ids']) > 0)
                                                                                <button type="button" class="btn btn-sm btn-link p-0 text-muted lh-1"
                                                                                    wire:click="toggleSubExpand({{ $sub->id }})"
                                                                                    title="{{ $isOpen ? 'Tutup kriteria' : 'Buka kriteria' }}"
                                                                                    aria-label="{{ $isOpen ? 'Tutup kriteria' : 'Buka kriteria' }}">
                                                                                    <i class="ti ti-chevron-{{ $isOpen ? 'down' : 'right' }}"></i>
                                                                                </button>
                                                                            @endif
                                                                            <input class="form-check-input mt-0" type="checkbox"
                                                                                wire:click="toggleCriteriaSub({{ $sub->id }})"
                                                                                data-indeterminate="{{ $subState['indeterminate'] ? '1' : '0' }}"
                                                                                id="asc_{{ $sub->id }}"
                                                                                {{ $subState['checked'] ? 'checked' : '' }}>
                                                                            <label class="form-check-label text-muted small" for="asc_{{ $sub->id }}">
                                                                                {{ $sub->name }} <span class="text-muted">({{ count($subState['criteria_ids']) }})</span>
                                                                            </label>
                                                                        </div>
                                                                        @if($isOpen && count($subState['criteria_ids']) > 0)
                                                                            <div class="ms-4">
                                                                                @foreach($sub->criterias as $crit)
                                                                                    <div class="form-check mb-1 d-flex align-items-center gap-1">
                                                                                        <input class="form-check-input mt-0" type="checkbox"
                                                                                            wire:click="toggleCriteria({{ $crit->id }})"
                                                                                            id="crt_{{ $crit->id }}"
                                                                                            @if(in_array((string) $crit->id, $selectedCriteria, true)) checked @endif>
                                                                                        <label class="form-check-label text-muted small" for="crt_{{ $crit->id }}">
                                                                                            {{ $crit->name }}
                                                                                            @if($crit->weight !== null)
                                                                                                <span class="text-muted">bobot {{ rtrim(rtrim(number_format((float) $crit->weight, 2, ',', '.'), '0'), ',') }}</span>
                                                                                            @endif
                                                                                        </label>
                                                                                    </div>
                                                                                @endforeach
                                                                            </div>
                                                                        @endif
                                                                        @endif
                                                                    @endforeach
                                                                </div>
                                                            @endif
                                                        </div>
                                                        @endif
                                                    @endforeach
                                                </div>
                                            @endforeach
                                        </div>
                                    @endforeach

                                    @if($rubrikByLevel->isEmpty())
                                        <div class="text-muted small">
                                            <i class="ti ti-alert-circle me-1"></i>
                                            Belum ada rubrik penilaian. <a href="{{ route('eventner.format-nilai.builder') }}">Buat sekarang</a>.
                                        </div>
                                    @endif
                                </div>
                            </div>

                            {{-- Tie Break --}}
                            <div class="mb-0">
                                <label class="form-label fw-semibold"><i class="ti ti-arrows-sort me-1"></i> Tie Break</label>
                                <p class="text-muted small mb-2">Jika skor sama, pemenang ditentukan oleh rubrik ini.</p>

                                <div class="border rounded p-3 bg-body-tertiary" style="max-height: 260px; overflow-y: auto;">
                                    @foreach($rubrikByLevel as $levelGroup)
                                        <div class="mb-3">
                                            <div class="fw-semibold text-primary small mb-1" style="text-transform: uppercase; letter-spacing: 0.5px;">
                                                <i class="ti ti-layers-subtract me-1"></i>{{ $levelGroup['level_name'] }}
                                            </div>
                                            @foreach($levelGroup['sections'] as $section)
                                                @if($section['section_name'] !== '')
                                                    <div class="d-flex align-items-center gap-1 mt-2 mb-1">
                                                        <i class="ti ti-corner-down-right text-muted"></i>
                                                        <span class="badge {{ $section['is_final'] ? 'bg-warning-subtle text-warning' : 'bg-secondary-subtle text-secondary' }}">{{ $section['section_name'] }}</span>
                                                    </div>
                                                @endif
                                                <div class="{{ $section['section_name'] !== '' ? 'ms-3 ps-2 border-start' : '' }}">
                                                    @foreach($section['categories'] as $cat)
                                                        @php $state = $checkStates['tiebreak'][$cat->id] ?? null; @endphp
                                                        @if($state)
                                                        <div class="mb-2">
                                                            <div class="form-check">
                                                                <input class="form-check-input" type="checkbox"
                                                                    wire:click="toggleTiebreakCategory({{ $cat->id }})"
                                                                    {{ $state['checked'] ? 'checked' : '' }}
                                                                    data-indeterminate="{{ $state['indeterminate'] ? '1' : '0' }}"
                                                                    id="tb_ac_{{ $cat->id }}"
                                                                    @if(empty($state['sub_ids'])) disabled @endif>
                                                                <label class="form-check-label fw-semibold text-body" for="tb_ac_{{ $cat->id }}">
                                                                    {{ $cat->name }}
                                                                </label>
                                                            </div>
                                                            @if(count($state['sub_ids']) > 0)
                                                                <div class="ms-4 mt-1">
                                                                    @foreach($cat->subCategories as $sub)
                                                                        @php
                                                                            $subState = $state['subs'][$sub->id] ?? null;
                                                                            $isOpen = in_array((string) $sub->id, $expandedTiebreakSubIds, true);
                                                                        @endphp
                                                                        @if($subState)
                                                                        <div class="form-check mb-1 d-flex align-items-center gap-1">
                                                                            @if(count($subState['criteria_ids']) > 0)
                                                                                <button type="button" class="btn btn-sm btn-link p-0 text-muted lh-1"
                                                                                    wire:click="toggleTiebreakSubExpand({{ $sub->id }})"
                                                                                    title="{{ $isOpen ? 'Tutup kriteria' : 'Buka kriteria' }}"
                                                                                    aria-label="{{ $isOpen ? 'Tutup kriteria' : 'Buka kriteria' }}">
                                                                                    <i class="ti ti-chevron-{{ $isOpen ? 'down' : 'right' }}"></i>
                                                                                </button>
                                                                            @endif
                                                                            <input class="form-check-input mt-0" type="checkbox"
                                                                                wire:click="toggleTiebreakSub({{ $sub->id }})"
                                                                                data-indeterminate="{{ $subState['indeterminate'] ? '1' : '0' }}"
                                                                                id="tb_asc_{{ $sub->id }}"
                                                                                {{ $subState['checked'] ? 'checked' : '' }}>
                                                                            <label class="form-check-label text-muted small" for="tb_asc_{{ $sub->id }}">
                                                                                {{ $sub->name }} <span class="text-muted">({{ count($subState['criteria_ids']) }})</span>
                                                                            </label>
                                                                        </div>
                                                                        @if($isOpen && count($subState['criteria_ids']) > 0)
                                                                            <div class="ms-4">
                                                                                @foreach($sub->criterias as $crit)
                                                                                    <div class="form-check mb-1 d-flex align-items-center gap-1">
                                                                                        <input class="form-check-input mt-0" type="checkbox"
                                                                                            wire:click="toggleTiebreakCriteria({{ $crit->id }})"
                                                                                            id="tb_crt_{{ $crit->id }}"
                                                                                            @if(in_array((string) $crit->id, $selectedTiebreakCriteria, true)) checked @endif>
                                                                                        <label class="form-check-label text-muted small" for="tb_crt_{{ $crit->id }}">
                                                                                            {{ $crit->name }}
                                                                                        </label>
                                                                                    </div>
                                                                                @endforeach
                                                                            </div>
                                                                        @endif
                                                                        @endif
                                                                    @endforeach
                                                                </div>
                                                            @endif
                                                        </div>
                                                        @endif
                                                    @endforeach
                                                </div>
                                            @endforeach
                                        </div>
                                    @endforeach
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" wire:click="cancel" class="btn btn-light px-4">Batal</button>
                    <button type="button" wire:click="save" class="btn btn-primary px-4 fw-semibold" wire:loading.attr="disabled" wire:target="save">
                        <span wire:loading.remove wire:target="save"><i class="ti ti-device-floppy me-1"></i> Simpan</span>
                        <span wire:loading wire:target="save"><span class="spinner-border spinner-border-sm me-1" role="status" aria-hidden="true"></span> Menyimpan...</span>
                    </button>
                </div>
            </div>
        </div>
    </div>
    @endif

    {{-- MODAL: Tambah/Edit Gelar Juara --}}
    @if($showRankTitleForm)
    <div class="modal fade show d-block" tabindex="-1" style="background-color: rgba(0,0,0,0.5);" wire:keydown.escape="cancelRankTitle">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-header border-bottom">
                    <h5 class="modal-title mb-0 fw-semibold">
                        <i class="ti ti-medal text-warning me-2"></i>
                        {{ $editingRankTitleId ? 'Edit Gelar Juara' : 'Tambah Gelar Juara' }}
                    </h5>
                    <button type="button" class="btn-close" wire:click="cancelRankTitle" aria-label="Tutup"></button>
                </div>
                <div class="modal-body p-4">
                    <div class="mb-3">
                        <label for="rank-title" class="form-label fw-semibold">Nama Gelar <span class="text-danger">*</span></label>
                        <input type="text" id="rank-title" wire:model="rankTitle" class="form-control @error('rankTitle') is-invalid @enderror" placeholder="Contoh: Juara Utama, Harapan 1...">
                        @error('rankTitle') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>
                    <div class="row g-3">
                        <div class="col-6">
                            <label for="rank-start" class="form-label fw-semibold">Rank Awal <span class="text-danger">*</span></label>
                            <input type="number" id="rank-start" wire:model="rankStart" class="form-control @error('rankStart') is-invalid @enderror" min="1" placeholder="1">
                            @error('rankStart') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>
                        <div class="col-6">
                            <label for="rank-end" class="form-label fw-semibold">Rank Akhir <span class="text-danger">*</span></label>
                            <input type="number" id="rank-end" wire:model="rankEnd" class="form-control @error('rankEnd') is-invalid @enderror" min="1" placeholder="3">
                            @error('rankEnd') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>
                    </div>
                    <p class="text-muted small mt-2 mb-0">
                        <i class="ti ti-info-circle me-1"></i> Contoh: Rank 1-3 = "Juara Utama", Rank 4-6 = "Harapan 1", dst.
                    </p>
                </div>
                <div class="modal-footer">
                    <button type="button" wire:click="cancelRankTitle" class="btn btn-light px-4">Batal</button>
                    <button type="button" wire:click="saveRankTitle" class="btn btn-primary px-4 fw-semibold" wire:loading.attr="disabled" wire:target="saveRankTitle">
                        <span wire:loading.remove wire:target="saveRankTitle"><i class="ti ti-check me-1"></i> Simpan</span>
                        <span wire:loading wire:target="saveRankTitle"><span class="spinner-border spinner-border-sm me-1" role="status" aria-hidden="true"></span> Menyimpan...</span>
                    </button>
                </div>
            </div>
        </div>
    </div>
    @endif

    {{-- RANKINGS LIST --}}
    @forelse($championCategories as $champion)
        @php
            $rankingData = $rankings->get($champion->id, collect());
        @endphp
        <div class="card w-100 mb-4" wire:key="champion-card-{{ $champion->id }}">
            <div class="card-body p-4">
                <div class="d-flex flex-wrap justify-content-between align-items-center gap-3 pb-3 mb-3 border-bottom">
                    <div class="d-flex flex-wrap align-items-center gap-2">
                        <i class="ti ti-trophy text-warning fs-5"></i>
                        <h5 class="card-title mb-0 fw-semibold">{{ $champion->name }}</h5>
                        <span class="badge bg-primary-subtle text-primary rounded-pill">Top {{ $champion->quantity }}</span>
                        @if($selectedGroup)
                            <span class="badge bg-info-subtle text-info rounded-pill">{{ $selectedGroup->name }}</span>
                        @endif
                        @if($selectedRound)
                            <span class="badge {{ $selectedRound->isFinal() ? 'bg-warning-subtle text-warning' : 'bg-info-subtle text-info' }} rounded-pill">{{ $selectedRound->name }}</span>
                        @endif
                        @if($champion->is_public)
                            <span class="badge bg-success-subtle text-success rounded-pill d-inline-flex align-items-center gap-1" title="Tampil di laman publik">
                                <span class="ev-status-dot" aria-hidden="true"></span> Publik
                            </span>
                        @endif
                    </div>
                    <div class="d-flex flex-wrap gap-1">
                        <a href="{{ route('eventner.champion-categories.pdf', array_filter([
                            'competition_category_id' => $selectedCompetitionCategoryId,
                            'champion_category_id' => $champion->id,
                            'competition_round_id' => $selectedRound?->id,
                            'competition_group_id' => $selectedGroup?->id,
                        ])) }}" target="_blank" class="btn btn-sm btn-outline-danger" title="Unduh PDF Kategori Juara ini">
                            <i class="ti ti-file-type-pdf me-1"></i> PDF
                        </a>
                        @if(!empty($eventner->scoring_code))
                            <a href="{{ route('public.scoreboard.champion', ['scoringCode' => $eventner->scoring_code, 'championCategoryId' => $champion->id]) }}?category_id={{ $selectedCompetitionCategoryId }}"
                               target="_blank"
                               class="btn btn-sm btn-outline-success"
                               title="Buka Live Scoreboard Juara">
                                <i class="ti ti-device-tv me-1"></i> Scoreboard
                            </a>
                        @endif
                        <button type="button" wire:click="showAddRankTitle({{ $champion->id }})" class="btn btn-sm btn-outline-warning" title="Kelola Gelar">
                            <i class="ti ti-medal me-1"></i> Gelar
                        </button>
                        <button type="button" wire:click="edit({{ $champion->id }})" class="btn btn-sm btn-outline-primary p-1" title="Edit" aria-label="Edit kategori juara {{ $champion->name }}">
                            <i class="ti ti-edit fs-4"></i>
                        </button>
                        <button type="button" wire:click="delete({{ $champion->id }})" wire:confirm="Hapus kategori juara ini?" class="btn btn-sm btn-outline-danger p-1" title="Hapus" aria-label="Hapus kategori juara {{ $champion->name }}">
                            <i class="ti ti-trash fs-4"></i>
                        </button>
                    </div>
                </div>

                {{-- Rank Title Badges --}}
                @if($champion->rankTitles->count() > 0)
                    <div class="d-flex flex-wrap gap-1 mb-2">
                        @foreach($champion->rankTitles as $rt)
                            <span class="badge bg-warning-subtle text-warning border border-warning-subtle rounded-pill px-2 py-1 d-inline-flex align-items-center gap-1">
                                <i class="ti ti-medal"></i>{{ $rt->title }}
                                <small class="text-muted">(Rank {{ $rt->rank_start }}-{{ $rt->rank_end }})</small>
                                <button type="button" wire:click="editRankTitle({{ $rt->id }})" class="btn btn-sm p-0 ms-1 text-primary border-0 bg-transparent" aria-label="Edit gelar {{ $rt->title }}"><i class="ti ti-edit fs-3"></i></button>
                                <button type="button" wire:click="deleteRankTitle({{ $rt->id }})" wire:confirm="Hapus gelar ini?" class="btn btn-sm p-0 ms-1 text-danger border-0 bg-transparent" aria-label="Hapus gelar {{ $rt->title }}"><i class="ti ti-x fs-3"></i></button>
                            </span>
                        @endforeach
                    </div>
                @endif

                {{-- Assessment category badges --}}
                <div class="d-flex flex-wrap gap-1 mb-3">
                    @php
                        $groupedSubs = $champion->assessmentSubCategories->groupBy('assessment_category_id');
                    @endphp
                    @foreach($groupedSubs as $catId => $subs)
                        @php
                            $cat = $subs->first()->category;
                            $totalCount = $cat ? $cat->subCategories->count() : 0;
                        @endphp
                        @if($cat)
                            <span class="badge bg-primary-subtle text-primary rounded-pill" title="{{ $subs->pluck('name')->join(', ') }}">
                                <i class="ti ti-check me-1"></i>{{ $cat->name }}
                                @if($subs->count() < $totalCount)
                                    <span class="badge bg-primary text-white rounded-pill ms-1" style="font-size: 0.7rem;">
                                        {{ $subs->count() }}/{{ $totalCount }} sub
                                    </span>
                                @endif
                            </span>
                        @endif
                    @endforeach

                    {{-- Tiebreak badges --}}
                    @if($champion->tiebreakSubCategories->count() > 0)
                        @php
                            $tbGrouped = $champion->tiebreakSubCategories->groupBy('assessment_category_id');
                        @endphp
                        @foreach($tbGrouped as $catId => $subs)
                            @php
                                $cat = $subs->first()->category;
                            @endphp
                            @if($cat)
                                <span class="badge bg-warning-subtle text-warning rounded-pill" title="Tie Break: {{ $subs->pluck('name')->join(', ') }}">
                                    <i class="ti ti-arrows-sort me-1"></i>TB: {{ $cat->name }}
                                </span>
                            @endif
                        @endforeach
                    @endif
                </div>

                {{-- Ranking Table --}}
                @if($rankingData->count() > 0)
                    <div class="table-responsive">
                        <table class="table align-middle mb-0">
                            <thead class="table-light">
                                <tr>
                                    <th class="border-bottom-0 text-center" style="width:60px;">
                                        <h6 class="fw-semibold mb-0">Rank</h6>
                                    </th>
                                    <th class="border-bottom-0">
                                        <h6 class="fw-semibold mb-0">Peserta</h6>
                                    </th>
                                    <th class="border-bottom-0 text-center" style="width:130px;">
                                        <h6 class="fw-semibold mb-0">Gelar</h6>
                                    </th>
                                    <th class="border-bottom-0 text-end" style="width:100px;">
                                        <h6 class="fw-semibold mb-0">Total Nilai</h6>
                                    </th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($rankingData as $ps)
                                    @php
                                        $rankClass = '';
                                        if ($ps['rank'] == 1) $rankClass = 'table-warning';
                                        elseif ($ps['rank'] == 2) $rankClass = 'table-active';
                                        elseif ($ps['rank'] == 3) $rankClass = 'table-info';
                                    @endphp
                                    <tr class="{{ $rankClass }}">
                                        <td class="text-center fw-semibold">
                                            @if($ps['rank'] == 1)
                                                <span class="badge bg-warning-subtle text-warning rounded-pill px-2 py-1">🥇 1</span>
                                            @elseif($ps['rank'] == 2)
                                                <span class="badge bg-secondary-subtle text-secondary rounded-pill px-2 py-1">🥈 2</span>
                                            @elseif($ps['rank'] == 3)
                                                <span class="badge bg-info-subtle text-info rounded-pill px-2 py-1">🥉 3</span>
                                            @else
                                                {{ $ps['rank'] }}
                                            @endif
                                        </td>
                                        <td>
                                            <div class="d-flex align-items-center gap-2">
                                                @if($ps['participant']->logo_sekolah)
                                                    <img src="{{ asset('storage/' . $ps['participant']->logo_sekolah) }}" class="rounded-circle border" width="32" height="32" style="object-fit:cover;" alt="">
                                                @else
                                                    <div class="bg-primary-subtle rounded-circle d-flex align-items-center justify-content-center" style="width:32px;height:32px;">
                                                        <i class="ti ti-school text-primary"></i>
                                                    </div>
                                                @endif
                                                <div>
                                                    <div class="fw-semibold">{{ $ps['participant']->display_name }}</div>
                                                    <div class="text-muted small">Pelatih: {{ $ps['participant']->nama_pelatih }}</div>
                                                </div>
                                            </div>
                                        </td>
                                        <td class="text-center">
                                            @if($ps['title'])
                                                <span class="badge bg-success-subtle text-success border border-success-subtle rounded-pill px-2 py-1">
                                                    <i class="ti ti-award me-1"></i>{{ $ps['title'] }}
                                                </span>
                                            @endif
                                        </td>
                                        <td class="text-end">
                                            <span class="fw-semibold fs-5 text-body">{{ \App\Support\ScoreOptions::format((float) $ps['total']) }}</span>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                @else
                    <div class="text-center py-4">
                        <p class="text-muted small mb-0"><i class="ti ti-info-circle me-1"></i> Belum ada data peserta atau nilai untuk kategori lomba ini.</p>
                    </div>
                @endif
            </div>
        </div>
    @empty
        <div class="card w-100 mb-4">
            <div class="card-body text-center py-5">
                <i class="ti ti-trophy-off fs-10 text-muted d-block mb-3" aria-hidden="true"></i>
                <h5 class="fw-semibold text-muted">Belum Ada Kategori Juara</h5>
                <p class="text-muted small mb-3">Tambahkan kategori juara untuk menentukan rubrik penilaian mana yang dihitung.</p>
                <button type="button" wire:click="create" class="btn btn-primary btn-sm">
                    <i class="ti ti-plus me-1"></i> Tambah Kategori Juara
                </button>
            </div>
        </div>
    @endforelse
</div>

@script
<script>
    const applyIndeterminate = () => {
        document.querySelectorAll('[data-indeterminate="1"]').forEach(el => {
            el.indeterminate = true;
        });
    };

    // Run on initial load
    applyIndeterminate();

    // Hook into Livewire morph cycle
    Livewire.hook('morph.updated', () => {
        applyIndeterminate();
    });
</script>
@endscript
