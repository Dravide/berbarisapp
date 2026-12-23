<div>
    <div class="card bg-info-subtle shadow-none position-relative overflow-hidden mb-4">
        <div class="card-body px-4 py-3">
            <div class="row align-items-center">
                <div class="col-9">
                    <h4 class="fw-semibold mb-8">Format Penilaian</h4>
                    <nav aria-label="breadcrumb">
                        <ol class="breadcrumb">
                            <li class="breadcrumb-item">
                                <a class="text-muted text-decoration-none" href="{{ route('dashboard') }}">Home</a>
                            </li>
                            <li class="breadcrumb-item active" aria-current="page">Pembuat Format Penilaian</li>
                        </ol>
                    </nav>
                </div>
                <div class="col-3 text-end mb-n5">
                    <img src="{{ asset('templates/assets/images/breadcrumb/ChatBc.png') }}" alt="" class="img-fluid mb-n4" style="max-height: 80px;" />
                </div>
            </div>
        </div>
    </div>

    {{-- Pilih tingkat lomba --}}
    <div class="row mb-4">
        <div class="col-md-5">
            <div class="input-group">
                <span class="input-group-text bg-primary text-white"><i class="ti ti-category"></i></span>
                <select class="form-select" wire:model.live="activeTab" aria-label="Pilih tingkat lomba">
                    <option value="">Semua Tingkat (Global)</option>
                    @foreach($this->competitionCategories as $cc)
                        <option value="{{ $cc->id }}">{{ $cc->full_name }}</option>
                    @endforeach
                </select>
            </div>
        </div>
        <div class="col-md-7 d-flex align-items-center justify-content-end gap-2">
            @if($activeTab !== '')
            <span class="text-primary fw-semibold me-auto">
                <i class="ti ti-check me-1"></i> Format untuk: {{ $this->competitionCategories->firstWhere('id', $activeTab)?->full_name }}
            </span>
            @endif

            {{-- Dropdown: semua aksi unduh & import --}}
            <div class="btn-group btn-group-sm">
                <button type="button" class="btn btn-primary dropdown-toggle" data-bs-toggle="dropdown" aria-expanded="false">
                    <i class="ti ti-menu-2 me-1"></i> Unduh &amp; Import
                </button>
                <ul class="dropdown-menu dropdown-menu-end">
                    <li>
                        @if($activeTab !== '')
                            <button type="button" class="dropdown-item" wire:click="openPdfTingkatModal">
                                <i class="ti ti-file-type-pdf me-1"></i> Unduh PDF Tingkat
                            </button>
                        @else
                            <a class="dropdown-item" href="{{ route('eventner.format-nilai.pdf') }}" target="_blank">
                                <i class="ti ti-file-type-pdf me-1"></i> Unduh PDF Semua
                            </a>
                        @endif
                    </li>
                    <li>
                        <a class="dropdown-item" href="{{ route('eventner.format-nilai.download') }}">
                            <i class="ti ti-download me-1"></i> Unduh Per Juri / Peserta
                        </a>
                    </li>
                    <li><hr class="dropdown-divider"></li>
                    <li>
                        <a class="dropdown-item" href="{{ route('eventner.format-nilai.template') }}">
                            <i class="ti ti-download me-1"></i> Unduh Template Excel
                        </a>
                    </li>
                    <li>
                        <button type="button" class="dropdown-item" data-bs-toggle="modal" data-bs-target="#importExcelModal">
                            <i class="ti ti-file-import me-1"></i> Import Excel
                        </button>
                    </li>
                    {{-- Disembunyikan saat event sendiri belum punya tingkat lomba:
                         tidak ada sasaran tempel, jadi modalnya hanya akan berakhir
                         di langkah 3 yang menolak. Lebih baik tombolnya tak ada
                         daripada tombol yang pasti gagal. --}}
                    @if($this->competitionCategories->isNotEmpty())
                        <li>
                            <button type="button" class="dropdown-item" data-bs-toggle="modal" data-bs-target="#importLintasModal">
                                <i class="ti ti-share me-1"></i> Import dari Event Lain
                            </button>
                        </li>
                    @endif
                </ul>
            </div>

            {{-- Tanpa :key — kunci yang berubah per tab menghancurkan komponen
                 Import setiap kali operator berpindah tingkat, dan bersamanya
                 pratinjau hasil unggah yang belum disimpan. Sekarang satu
                 komponen yang sama hidup terus; $activeTab-nya ikut berubah
                 lewat binding di bawah. --}}
            <livewire:eventner.format-nilai.import :activeTab="$activeTab" />
            <livewire:eventner.format-nilai.import-lintas :activeTab="$activeTab" />
        </div>
    </div>

    <div class="row">
        {{-- Panel Utama Builder --}}
        <div class="col-md-9">
            <div class="card w-100 mb-4">
                <div class="card-header bg-primary text-white d-flex justify-content-between align-items-center">
                    <h5 class="mb-0 text-white fw-semibold">Struktur Rubrik Penilaian</h5>
                </div>
                <div class="card-body bg-body-tertiary p-4">

                    @if($this->categories->isEmpty())
                        <div class="text-center py-5">
                            <i class="ti ti-clipboard-list fs-10 text-muted d-block mb-3"></i>
                            <h5 class="fw-semibold text-muted">Belum ada Kategori Penilaian</h5>
                            <p class="text-muted mb-0">Mulai dengan menambahkan kategori utama di panel kanan.</p>
                        </div>
                    @else
                        {{-- List Kategori Utama --}}
                        <div class="accordion" id="accordionCategories" wire:sort="reorderCategories">
                            @foreach($this->categories as $category)
                            <div class="accordion-item mb-3 border bg-body" wire:key="cat-{{ $category->id }}" wire:sort:item="{{ $category->id }}">
                                <h2 class="accordion-header d-flex align-items-center" id="headingCat-{{ $category->id }}">
                                    <div class="d-flex align-items-center px-2 py-2 text-muted cursor-grab" wire:sort:handle title="Seret untuk mengurutkan">
                                        <i class="ti ti-grip-vertical fs-5"></i>
                                    </div>
                                    @if($editingCategoryId == $category->id)
                                        <div class="d-flex align-items-center gap-2 flex-grow-1 px-3 py-2">
                                            <input type="text" class="form-control form-control-sm" wire:model="editCategoryName" wire:keydown.enter="saveEditCategory" wire:keydown.escape="cancelEditCategory" placeholder="Nama kategori..." aria-label="Edit nama kategori">
                                            <button type="button" class="btn btn-sm btn-success" wire:click="saveEditCategory" title="Simpan" aria-label="Simpan nama kategori"><i class="ti ti-check"></i></button>
                                            <button type="button" class="btn btn-sm btn-outline-secondary" wire:click="cancelEditCategory" title="Batal" aria-label="Batal edit kategori"><i class="ti ti-x"></i></button>
                                        </div>
                                    @elseif($duplicatingCategoryId == $category->id)
                                        <div class="d-flex align-items-center gap-2 flex-grow-1 px-3 py-2">
                                            <input type="text" class="form-control form-control-sm" wire:model="duplicateCategoryName" wire:keydown.enter="confirmDuplicateCategory" wire:keydown.escape="cancelDuplicateCategory" placeholder="Nama kategori salinan..." aria-label="Nama kategori salinan">
                                            <button type="button" class="btn btn-sm btn-info text-white" wire:click="confirmDuplicateCategory" title="Duplikat" aria-label="Konfirmasi duplikat kategori"><i class="ti ti-copy"></i></button>
                                            <button type="button" class="btn btn-sm btn-outline-secondary" wire:click="cancelDuplicateCategory" title="Batal" aria-label="Batal duplikat kategori"><i class="ti ti-x"></i></button>
                                        </div>
                                        @error('duplicateCategoryName') <span class="text-danger fs-2 px-3">{{ $message }}</span> @enderror
                                    @else
                                        <button class="accordion-button collapsed fw-semibold fs-5 text-primary" type="button" data-bs-toggle="collapse" data-bs-target="#collapseCat-{{ $category->id }}" aria-expanded="false" aria-controls="collapseCat-{{ $category->id }}">
                                            {{ $category->name }}
                                            @if($category->competitionCategory)
                                                <span class="badge bg-success-subtle text-success ms-2 fs-1">{{ $category->competitionCategory->full_name }}</span>
                                            @else
                                                <span class="badge bg-secondary-subtle text-secondary ms-2 fs-1">Semua Kategori</span>
                                            @endif
                                            @if($category->competitionRound)
                                                <span class="badge bg-primary-subtle text-primary ms-2 fs-1">{{ $category->competitionRound->name }}</span>
                                            @endif
                                            @if($category->competitionSeries)
                                                <span class="badge bg-warning-subtle text-warning ms-2 fs-1">{{ $category->competitionSeries->name }}</span>
                                            @endif
                                        </button>
                                        <button type="button" class="btn btn-sm btn-outline-primary border-0" wire:click="startEditCategory({{ $category->id }})" title="Edit nama kategori" aria-label="Edit nama kategori {{ $category->name }}">
                                            <i class="ti ti-pencil"></i>
                                        </button>
                                        <button type="button" class="btn btn-sm btn-outline-info border-0" wire:click="startDuplicateCategory({{ $category->id }})" title="Duplikat Kategori" aria-label="Duplikat kategori {{ $category->name }}">
                                            <i class="ti ti-copy"></i>
                                        </button>
                                        <button class="btn btn-sm btn-outline-success border-0"
                                            type="button"
                                            wire:click="openCopyToModal({{ $category->id }})"
                                            title="Salin ke Tingkat Lain">
                                            <i class="ti ti-arrow-right-circle"></i> Salin Ke
                                        </button>
                                        <button type="button" class="btn btn-sm btn-outline-danger border-0" wire:click="deleteCategory({{ $category->id }})" title="Hapus Kategori" aria-label="Hapus kategori {{ $category->name }}" wire:confirm="Yakin hapus Kategori ini beserta SELURUH Sub-kategorinya?">
                                            <i class="ti ti-trash"></i>
                                        </button>
                                    @endif
                                </h2>

                                <div id="collapseCat-{{ $category->id }}" class="accordion-collapse collapse" aria-labelledby="headingCat-{{ $category->id }}" wire:ignore.self>
                                    <div class="accordion-body bg-body pt-4" wire:sort="reorderSubCategories" wire:sort:group="subcategories" wire:sort:group-id="{{ $category->id }}">

                                        @if($this->series->isNotEmpty() || $this->rounds->isNotEmpty())
                                            {{-- Penanda babak & seri: membatasi rubrik ini ke satu babak
                                                 dan/atau satu seri. Kosong = berlaku untuk semuanya. --}}
                                            <div class="border bg-body-tertiary rounded p-3 mb-4">
                                                <div class="row g-2 align-items-end">
                                                    @if($this->rounds->isNotEmpty())
                                                        <div class="col-md-4">
                                                            <label for="rubric-round-{{ $category->id }}" class="form-label fw-semibold fs-2 mb-1">Babak</label>
                                                            <select id="rubric-round-{{ $category->id }}" class="form-select form-select-sm" wire:model="rubricRoundId.{{ $category->id }}">
                                                                <option value="">Semua babak</option>
                                                                @foreach($this->rounds as $round)
                                                                    <option value="{{ $round->id }}">{{ $round->name }}</option>
                                                                @endforeach
                                                            </select>
                                                        </div>
                                                    @endif
                                                    @if($this->series->isNotEmpty())
                                                        <div class="col-md-4">
                                                            <label for="rubric-series-{{ $category->id }}" class="form-label fw-semibold fs-2 mb-1">Seri</label>
                                                            <select id="rubric-series-{{ $category->id }}" class="form-select form-select-sm" wire:model="rubricSeriesId.{{ $category->id }}">
                                                                <option value="">Semua seri</option>
                                                                @foreach($this->series as $seri)
                                                                    <option value="{{ $seri->id }}">{{ $seri->name }}</option>
                                                                @endforeach
                                                            </select>
                                                        </div>
                                                    @endif
                                                    <div class="col-md-4">
                                                        <button type="button" class="btn btn-sm btn-primary" wire:click="saveRubricScope({{ $category->id }})">
                                                            <i class="ti ti-device-floppy me-1"></i> Simpan Babak/Seri
                                                        </button>
                                                    </div>
                                                </div>
                                                <p class="fs-2 text-muted mb-0 mt-2">
                                                    Seri menentukan lembar nilai: rubrik berseri hanya dipakai pasukan yang serinya sama, sedangkan rubrik tanpa seri berlaku untuk semua seri.
                                                    Format yang sama untuk babak lain dibuat lewat tombol <i class="ti ti-copy"></i> <strong>Duplikat</strong> di kategori ini, lalu atur Babak/Seri-nya di sini.
                                                </p>
                                            </div>
                                        @endif

                                        {{-- Pembagian rubrik ke juri. Kosong = semua juri
                                             dari penugasan yang berlaku boleh mengisi —
                                             perilaku sebelum pembagian ada, jadi acara yang
                                             sudah berjalan tidak berubah. --}}
                                        <div class="border bg-body-tertiary rounded p-3 mb-4">
                                            <div class="d-flex align-items-center justify-content-between mb-2">
                                                <span class="form-label fw-semibold fs-2 mb-0">Diisi Juri</span>
                                                @if(in_array($category->id, $this->rubrikTanpaJuriReachable, true))
                                                    <span class="badge bg-warning-subtle text-warning fs-1">
                                                        <i class="ti ti-alert-triangle me-1"></i>Tidak ada juri yang bertugas di tingkat ini
                                                    </span>
                                                @endif
                                            </div>

                                            @forelse($this->juriTingkat as $juri)
                                                <div class="form-check form-check-inline">
                                                    <input class="form-check-input" type="checkbox"
                                                        id="rubrik-juri-{{ $category->id }}-{{ $juri->id }}"
                                                        wire:change="toggleRubricJudge({{ $category->id }}, {{ $juri->id }}, $event.target.checked)"
                                                        @checked(in_array($juri->id, $this->rubricJudgeIds[$category->id] ?? [], true))>
                                                    <label class="form-check-label fs-2" for="rubrik-juri-{{ $category->id }}-{{ $juri->id }}">{{ $juri->name }}</label>
                                                </div>
                                            @empty
                                                {{-- Daftar juri di sini jatuh ke seluruh juri event
                                                     saat tingkatnya belum punya penugasan, jadi kosong
                                                     berarti event ini memang belum punya juri sama
                                                     sekali — bukan tingkatnya belum diatur. --}}
                                                <span class="text-muted fs-2">
                                                    Belum ada juri di event ini.
                                                    <a href="{{ route('eventner.judges.index') }}" class="ms-1">Tambah juri dulu</a>,
                                                    lalu tentukan penugasannya di
                                                    <a href="{{ route('eventner.competition-categories.index') }}">Kategori Lomba</a>.
                                                </span>
                                            @endforelse

                                            <p class="fs-2 text-muted mb-0 mt-2">
                                                Dikosongkan = semua juri boleh mengisi rubrik ini. Satu rubrik diisi satu juri, dan total juara menjumlahkan seluruh rubrik.
                                            </p>
                                        </div>

                                        {{-- Form Tambah Sub Kategori --}}
                                        <div class="d-flex mb-4 gap-2 align-items-center p-3 bg-body-tertiary border rounded">
                                            <input type="text" class="form-control form-control-sm" wire:model="newSubCategoryNames.{{ $category->id }}" placeholder="Nama Sub-Kategori (Contoh: Gerakan Ditempat)" aria-label="Nama Sub-Kategori">
                                            <button type="button" class="btn btn-sm btn-secondary text-nowrap" wire:click="addSubCategory({{ $category->id }})">
                                                <i class="ti ti-plus"></i> Sub
                                            </button>
                                        </div>

                                        {{-- List Sub Kategori --}}
                                        @foreach($category->subCategories as $subCat)
                                            <div class="card mb-3 border" wire:key="sub-{{ $subCat->id }}" wire:sort:item="{{ $subCat->id }}">
                                                <div class="card-header bg-secondary-subtle d-flex justify-content-between align-items-center py-2">
                                                    @if($editingSubCategoryId == $subCat->id)
                                                        <div class="d-flex align-items-center gap-2 flex-grow-1">
                                                            <input type="text" class="form-control form-control-sm" wire:model="editSubCategoryName" wire:keydown.enter="saveEditSubCategory" wire:keydown.escape="cancelEditSubCategory" placeholder="Nama sub-kategori..." aria-label="Edit nama sub-kategori">
                                                            <button type="button" class="btn btn-sm btn-success" wire:click="saveEditSubCategory" title="Simpan" aria-label="Simpan sub-kategori"><i class="ti ti-check"></i></button>
                                                            <button type="button" class="btn btn-sm btn-outline-secondary" wire:click="cancelEditSubCategory" title="Batal" aria-label="Batal edit sub-kategori"><i class="ti ti-x"></i></button>
                                                        </div>
                                                    @else
                                                        <div class="d-flex align-items-center gap-2">
                                                            <span class="text-muted cursor-grab" wire:sort:handle title="Seret untuk mengurutkan"><i class="ti ti-grip-vertical"></i></span>
                                                            <h6 class="mb-0 fw-semibold text-secondary">{{ $subCat->name }}</h6>
                                                        </div>
                                                        <div class="d-flex gap-1">
                                                            <button type="button" class="btn btn-sm btn-outline-primary border-0 p-1" wire:click="startEditSubCategory({{ $subCat->id }})" title="Edit" aria-label="Edit sub-kategori {{ $subCat->name }}">
                                                                <i class="ti ti-pencil fs-5"></i>
                                                            </button>
                                                            <button type="button" class="btn btn-sm btn-outline-danger border-0 p-1" wire:click="deleteSubCategory({{ $subCat->id }})" title="Hapus" aria-label="Hapus sub-kategori {{ $subCat->name }}" wire:confirm="Hapus Sub-Kategori ini?">
                                                                <i class="ti ti-x fs-5"></i>
                                                            </button>
                                                        </div>
                                                    @endif
                                                </div>
                                                <div class="card-body p-3">

                                                    {{-- Table Kriteria --}}
                                                    @if($subCat->criterias->isNotEmpty())
                                                        <div class="table-responsive mb-3">
                                                            <table class="table table-sm align-middle mb-0">
                                                                <thead class="table-light">
                                                                    <tr>
                                                                        <th class="border-bottom-0"><h6 class="fw-semibold mb-0">Kriteria Penilaian</h6></th>
                                                                        <th class="border-bottom-0" width="35%"><h6 class="fw-semibold mb-0">Pilihan Nilai (Skor)</h6></th>
                                                                        <th class="border-bottom-0 text-center" width="70px"><h6 class="fw-semibold mb-0">Bobot</h6></th>
                                                                        <th class="border-bottom-0 text-center" width="80px"><h6 class="fw-semibold mb-0">Aksi</h6></th>
                                                                    </tr>
                                                                </thead>
                                                                <tbody wire:sort="reorderCriterias">
                                                                    @foreach($subCat->criterias as $crit)
                                                                        <tr wire:key="crit-{{ $crit->id }}" wire:sort:item="{{ $crit->id }}">
                                                                            <td class="fw-semibold">
                                                                                <span class="text-muted cursor-grab me-2" wire:sort:handle title="Seret"><i class="ti ti-grip-vertical"></i></span>
                                                                                {{ $crit->name }}
                                                                            </td>
                                                                            <td>
                                                                                <div class="d-flex flex-wrap gap-1">
                                                                                    @foreach($crit->score_options as $score)
                                                                                        @php $val = is_array($score) ? $score['score'] : $score; $lbl = is_array($score) ? ($score['label'] ?? null) : null; @endphp
                                                                                        <span class="badge bg-primary-subtle text-primary">{{ $val }}@if($lbl) <small class="opacity-75">({{ $lbl }})</small>@endif</span>
                                                                                    @endforeach
                                                                                </div>
                                                                            </td>
                                                                            <td class="text-center">
                                                                                @if($crit->weight != 1)
                                                                                    <span class="badge bg-info-subtle text-info">{{ $crit->weight }}x</span>
                                                                                @else
                                                                                    <span class="text-muted">1x</span>
                                                                                @endif
                                                                            </td>
                                                                            <td class="text-center">
                                                                                <div class="d-flex justify-content-center gap-1">
                                                                                    <button type="button" class="btn btn-sm btn-outline-primary p-1" wire:click="openCriteriaModal({{ $subCat->id }}, {{ $crit->id }})" title="Edit Kriteria" aria-label="Edit kriteria {{ $crit->name }}" data-criteria-edit>
                                                                                        <i class="ti ti-pencil"></i>
                                                                                    </button>
                                                                                    <button type="button" class="btn btn-sm btn-outline-danger p-1" wire:click="deleteCriteria({{ $crit->id }})" title="Hapus" aria-label="Hapus kriteria {{ $crit->name }}">
                                                                                        <i class="ti ti-trash"></i>
                                                                                    </button>
                                                                                </div>
                                                                            </td>
                                                                        </tr>
                                                                    @endforeach
                                                                </tbody>
                                                            </table>
                                                        </div>
                                                    @else
                                                        <p class="text-muted fs-3 mb-3"><i>Belum ada kriteria di sub-kategori ini.</i></p>
                                                    @endif

                                                    {{-- Tambah Kriteria — reset form + set sub-kategori via Livewire, lalu buka modal lewat JS --}}
                                                    <div class="bg-body-tertiary p-3 border border-dashed rounded text-center">
                                                        <button class="btn btn-primary btn-sm" type="button"
                                                            wire:click="prepareAddCriteria({{ $subCat->id }})">
                                                            <i class="ti ti-plus me-1"></i>Tambah Kriteria
                                                        </button>
                                                        <small class="d-block text-muted mt-2">Nama, skor, bobot, dan label diatur dalam satu modal.</small>
                                                    </div>

                                                </div>
                                            </div>
                                        @endforeach

                                        {{-- ========== PENGURANGAN NILAI untuk kategori ini ========== --}}
                                        <div class="mt-4 pt-3 border-top">
                                            <h6 class="fs-3 fw-semibold text-danger mb-3"><i class="ti ti-minus-circle me-1"></i> Rubrik Pengurangan Nilai untuk "{{ $category->name }}"</h6>

                                            @if($category->deductionCategories->isNotEmpty())
                                                @foreach($category->deductionCategories as $deductionCat)
                                                    <div class="card mb-3 border border-danger-subtle" wire:key="dedcat-{{ $deductionCat->id }}">
                                                        <div class="card-header bg-danger-subtle d-flex justify-content-between align-items-center py-2">
                                                            @if($editingDeductionCategoryId == $deductionCat->id)
                                                                <div class="d-flex align-items-center gap-2 flex-grow-1">
                                                                    <input type="text" class="form-control form-control-sm" wire:model="editDeductionCategoryName" wire:keydown.enter="saveEditDeductionCategory" wire:keydown.escape="cancelEditDeductionCategory" placeholder="Nama kategori pengurangan..." aria-label="Edit nama kategori pengurangan">
                                                                    <button type="button" class="btn btn-sm btn-success" wire:click="saveEditDeductionCategory" title="Simpan" aria-label="Simpan kategori pengurangan"><i class="ti ti-check"></i></button>
                                                                    <button type="button" class="btn btn-sm btn-outline-secondary" wire:click="cancelEditDeductionCategory" title="Batal" aria-label="Batal edit kategori pengurangan"><i class="ti ti-x"></i></button>
                                                                </div>
                                                            @else
                                                                <h6 class="mb-0 fw-semibold text-danger">{{ $deductionCat->name }}</h6>
                                                                <div class="d-flex gap-1">
                                                                    <button type="button" class="btn btn-sm btn-outline-primary border-0 p-1" wire:click="startEditDeductionCategory({{ $deductionCat->id }})" title="Edit" aria-label="Edit kategori pengurangan {{ $deductionCat->name }}">
                                                                        <i class="ti ti-pencil fs-5"></i>
                                                                    </button>
                                                                    <button type="button" class="btn btn-sm btn-outline-danger border-0 p-1" wire:click="deleteDeductionCategory({{ $deductionCat->id }})" title="Hapus" aria-label="Hapus kategori pengurangan {{ $deductionCat->name }}" wire:confirm="Hapus kategori pengurangan ini beserta seluruh kriterianya?">
                                                                        <i class="ti ti-trash fs-5"></i>
                                                                    </button>
                                                                </div>
                                                            @endif
                                                        </div>
                                                        <div class="card-body p-3">

                                                            {{-- List Kriteria Pengurangan --}}
                                                            @if($deductionCat->criterias->isNotEmpty())
                                                                <div class="table-responsive mb-3">
                                                                    <table class="table table-sm align-middle mb-0">
                                                                        <thead class="table-light">
                                                                            <tr>
                                                                                <th class="border-bottom-0"><h6 class="fw-semibold mb-0">Kriteria Pengurangan</h6></th>
                                                                                <th class="border-bottom-0" width="40%"><h6 class="fw-semibold mb-0">Opsi Pengurangan</h6></th>
                                                                                <th class="border-bottom-0 text-center" width="80px"><h6 class="fw-semibold mb-0">Aksi</h6></th>
                                                                            </tr>
                                                                        </thead>
                                                                        <tbody>
                                                                            @foreach($deductionCat->criterias as $deductionCrit)
                                                                                @if($editingDeductionCriteriaId == $deductionCrit->id)
                                                                                <tr class="table-warning">
                                                                                    <td>
                                                                                        <input type="text" class="form-control form-control-sm" wire:model="editDeductionCriteriaName" wire:keydown.enter="saveEditDeductionCriteria" wire:keydown.escape="cancelEditDeductionCriteria" placeholder="Nama kriteria" aria-label="Edit nama kriteria pengurangan">
                                                                                    </td>
                                                                                    <td>
                                                                                        <input type="text" class="form-control form-control-sm" wire:model="editDeductionCriteriaOptions" placeholder="-5,-10,-15" wire:keydown.enter="saveEditDeductionCriteria" aria-label="Edit opsi pengurangan">
                                                                                        <span class="text-muted fs-2">Negatif, pisah koma</span>
                                                                                    </td>
                                                                                    <td class="text-center">
                                                                                        <div class="d-flex justify-content-center gap-1">
                                                                                            <button type="button" class="btn btn-sm btn-success p-1" wire:click="saveEditDeductionCriteria" aria-label="Simpan kriteria pengurangan"><i class="ti ti-check"></i></button>
                                                                                            <button type="button" class="btn btn-sm btn-outline-secondary p-1" wire:click="cancelEditDeductionCriteria" aria-label="Batal edit kriteria pengurangan"><i class="ti ti-x"></i></button>
                                                                                        </div>
                                                                                    </td>
                                                                                </tr>
                                                                                @else
                                                                                <tr>
                                                                                    <td class="fw-semibold">{{ $deductionCrit->name }}</td>
                                                                                    <td>
                                                                                        <div class="d-flex flex-wrap gap-1">
                                                                                            @foreach($deductionCrit->deduction_options as $opt)
                                                                                                <span class="badge bg-danger-subtle text-danger">{{ $opt }}</span>
                                                                                            @endforeach
                                                                                        </div>
                                                                                    </td>
                                                                                    <td class="text-center">
                                                                                        <div class="d-flex justify-content-center gap-1">
                                                                                            <button type="button" class="btn btn-sm btn-outline-primary p-1" wire:click="startEditDeductionCriteria({{ $deductionCrit->id }})" aria-label="Edit kriteria pengurangan {{ $deductionCrit->name }}"><i class="ti ti-pencil"></i></button>
                                                                                            <button type="button" class="btn btn-sm btn-outline-danger p-1" wire:click="deleteDeductionCriteria({{ $deductionCrit->id }})" aria-label="Hapus kriteria pengurangan {{ $deductionCrit->name }}"><i class="ti ti-trash"></i></button>
                                                                                        </div>
                                                                                    </td>
                                                                                </tr>
                                                                                @endif
                                                                            @endforeach
                                                                        </tbody>
                                                                    </table>
                                                                </div>
                                                            @else
                                                                <p class="text-muted fs-3 mb-3"><i>Belum ada kriteria pengurangan.</i></p>
                                                            @endif

                                                            {{-- Form Tambah Kriteria Pengurangan --}}
                                                            <div class="bg-body-tertiary p-3 border border-dashed rounded">
                                                                <h6 class="fs-3 fw-semibold mb-2">Tambah Kriteria Pengurangan</h6>
                                                                <div class="row align-items-end g-2">
                                                                    <div class="col-md-5">
                                                                        <input type="text" class="form-control form-control-sm" wire:model="newDeductionCriteriaNames.{{ $deductionCat->id }}" placeholder="Nama (Cth: Terlambat masuk)" aria-label="Nama kriteria pengurangan">
                                                                    </div>
                                                                    <div class="col-md-5">
                                                                        <input type="text" class="form-control form-control-sm" wire:model="newDeductionCriteriaOptions.{{ $deductionCat->id }}" placeholder="Opsi pengurangan (Cth: -5,-10,-15)" aria-label="Opsi pengurangan">
                                                                    </div>
                                                                    <div class="col-md-2">
                                                                        <button type="button" class="btn btn-sm btn-danger w-100" wire:click="addDeductionCriteria({{ $deductionCat->id }})">
                                                                            <i class="ti ti-plus me-1"></i>Tambah
                                                                        </button>
                                                                    </div>
                                                                </div>
                                                            </div>
                                                        </div>
                                                    </div>
                                                @endforeach
                                            @else
                                                <p class="text-muted fs-3 mb-3"><i>Kategori ini tidak punya pengurangan nilai.</i></p>
                                            @endif

                                            {{-- Form Tambah Kelompok Pengurangan --}}
                                            <div class="bg-body-tertiary p-3 border border-dashed border-danger-subtle rounded">
                                                <h6 class="fs-3 fw-semibold mb-2 text-danger"><i class="ti ti-plus me-1"></i> Tambah Kelompok Pengurangan</h6>
                                                @if(session()->has("error_dedcat_{$category->id}"))
                                                    <div class="text-danger fs-2 mb-2"><i class="ti ti-alert-circle"></i> {{ session("error_dedcat_{$category->id}") }}</div>
                                                @endif
                                                <div class="d-flex gap-2">
                                                    <input type="text" class="form-control form-control-sm" wire:model="newDeductionCategoryNames.{{ $category->id }}" placeholder="Nama kelompok (Cth: Pelanggaran Disiplin)" aria-label="Nama kelompok pengurangan">
                                                    <button type="button" class="btn btn-sm btn-danger text-nowrap" wire:click="addDeductionCategory({{ $category->id }})">
                                                        <i class="ti ti-plus me-1"></i> Kelompok
                                                    </button>
                                                </div>
                                            </div>
                                        </div>
                                        {{-- ========== END PENGURANGAN ========== --}}
                                    </div>
                                </div>
                            </div>
                            @endforeach
                        </div>
                    @endif

                    {{-- ========== PENGURANGAN NILAI TINGKAT ==========
                         Sengaja di luar loop kategori: sanksi seperti keterlambatan
                         atau pelanggaran disiplin berlaku untuk semua kategori
                         penilaian DI TINGKAT INI, jadi tidak masuk akal bila harus
                         diketik ulang di tiap kategori. Potongannya memotong NILAI
                         AKHIR, di luar kolom PBB/Formasi/dll, dan hanya menyentuh
                         peserta yang mendaftar di tingkat ini. --}}
                    <div class="card w-100 mt-4 border border-danger">
                        <div class="card-header bg-danger-subtle d-flex justify-content-between align-items-center">
                            <h5 class="mb-0 fw-semibold text-danger">
                                <i class="ti ti-minus-circle me-1"></i> Pengurangan Nilai Tingkat
                            </h5>
                            <span class="badge bg-danger">semua kategori penilaian di tingkat ini</span>
                        </div>
                        <div class="card-body p-4">
                            <p class="fs-2 text-muted mb-3">
                                Tidak menempel ke kategori penilaian mana pun, tetapi terikat pada
                                <strong>tingkat lomba yang sedang dipilih</strong> di tab atas. Memotong
                                <strong>NILAI AKHIR</strong> langsung, di luar kolom PBB/Formasi/dll, dan ikut
                                diperhitungkan sebagai pemecah nilai sama.
                            </p>

                            <div class="alert alert-info py-2 px-3 fs-2 d-flex align-items-center gap-2 mb-3 border-0 bg-info-subtle text-info">
                                <i class="ti ti-info-circle fs-5 flex-shrink-0"></i>
                                <span><strong>Tips:</strong> Kriteria di sini adalah opsi baku (preset). Pengurangan nilai manual (ad-hoc) untuk pelanggaran khusus dapat diinput langsung oleh operator di <strong>Meja Scoring</strong>.</span>
                            </div>

                            @if(session()->has('error'))
                                <div class="alert alert-danger py-2 fs-2 border-0 bg-danger-subtle text-danger"><i class="ti ti-alert-circle me-1"></i> {{ session('error') }}</div>
                            @endif

                            @if($this->globalDeductionCategories->isNotEmpty())
                                @foreach($this->globalDeductionCategories as $deductionCat)
                                    <div class="card mb-3 border border-danger-subtle" wire:key="dedcat-global-{{ $deductionCat->id }}">
                                        <div class="card-header bg-danger-subtle d-flex justify-content-between align-items-center py-2">
                                            @if($editingDeductionCategoryId == $deductionCat->id)
                                                <div class="d-flex align-items-center gap-2 flex-grow-1">
                                                    <input type="text" class="form-control form-control-sm" wire:model="editDeductionCategoryName" wire:keydown.enter="saveEditGlobalDeductionCategory" wire:keydown.escape="cancelEditDeductionCategory" placeholder="Nama kelompok pengurangan..." aria-label="Edit nama kelompok pengurangan">
                                                    <button type="button" class="btn btn-sm btn-success" wire:click="saveEditGlobalDeductionCategory" title="Simpan" aria-label="Simpan kelompok pengurangan"><i class="ti ti-check"></i></button>
                                                    <button type="button" class="btn btn-sm btn-outline-secondary" wire:click="cancelEditDeductionCategory" title="Batal" aria-label="Batal edit kelompok pengurangan"><i class="ti ti-x"></i></button>
                                                </div>
                                            @else
                                                <h6 class="mb-0 fw-semibold text-danger">{{ $deductionCat->name }}</h6>
                                                <div class="d-flex gap-1">
                                                    <button type="button" class="btn btn-sm btn-outline-primary border-0 p-1" wire:click="startEditGlobalDeductionCategory({{ $deductionCat->id }})" title="Edit" aria-label="Edit kelompok pengurangan {{ $deductionCat->name }}">
                                                        <i class="ti ti-pencil fs-5"></i>
                                                    </button>
                                                    <button type="button" class="btn btn-sm btn-outline-danger border-0 p-1" wire:click="deleteGlobalDeductionCategory({{ $deductionCat->id }})" title="Hapus" aria-label="Hapus kelompok pengurangan {{ $deductionCat->name }}" wire:confirm="Hapus kelompok pengurangan ini beserta seluruh kriterianya?">
                                                        <i class="ti ti-trash fs-5"></i>
                                                    </button>
                                                </div>
                                            @endif
                                        </div>
                                        <div class="card-body p-3">
                                            @if($this->rounds->isNotEmpty())
                                                {{-- Batas babak: kelompok tanpa babak berlaku di semua
                                                     babak (perilaku lama). Sanksi fase grup yang dibiarkan
                                                     tanpa batas ikut memotong NILAI AKHIR di fase final. --}}
                                                <div class="d-flex align-items-center gap-2 mb-3">
                                                    <label for="deduction-round-{{ $deductionCat->id }}" class="form-label fw-semibold fs-2 mb-0 text-nowrap">Berlaku di</label>
                                                    <select id="deduction-round-{{ $deductionCat->id }}" class="form-select form-select-sm w-auto" wire:model="deductionRoundId.{{ $deductionCat->id }}">
                                                        <option value="">Semua babak</option>
                                                        @foreach($this->rounds as $round)
                                                            <option value="{{ $round->id }}">{{ $round->name }}</option>
                                                        @endforeach
                                                    </select>
                                                    <button type="button" class="btn btn-sm btn-outline-danger text-nowrap" wire:click="saveDeductionScope({{ $deductionCat->id }})">
                                                        <i class="ti ti-device-floppy me-1"></i> Simpan Babak
                                                    </button>
                                                </div>
                                            @endif
                                            @if($deductionCat->criterias->isNotEmpty())
                                                <div class="table-responsive mb-3">
                                                    <table class="table table-sm align-middle mb-0">
                                                        <thead class="table-light">
                                                            <tr>
                                                                <th class="border-bottom-0"><h6 class="fw-semibold mb-0">Kriteria Pengurangan</h6></th>
                                                                <th class="border-bottom-0" width="40%"><h6 class="fw-semibold mb-0">Opsi Pengurangan</h6></th>
                                                                <th class="border-bottom-0 text-center" width="80px"><h6 class="fw-semibold mb-0">Aksi</h6></th>
                                                            </tr>
                                                        </thead>
                                                        <tbody>
                                                            @foreach($deductionCat->criterias as $deductionCrit)
                                                                @if($editingDeductionCriteriaId == $deductionCrit->id)
                                                                <tr class="table-warning">
                                                                    <td>
                                                                        <input type="text" class="form-control form-control-sm" wire:model="editDeductionCriteriaName" wire:keydown.enter="saveEditDeductionCriteria" wire:keydown.escape="cancelEditDeductionCriteria" placeholder="Nama kriteria" aria-label="Edit nama kriteria pengurangan">
                                                                    </td>
                                                                    <td>
                                                                        <input type="text" class="form-control form-control-sm" wire:model="editDeductionCriteriaOptions" placeholder="-5,-10,-15" wire:keydown.enter="saveEditDeductionCriteria" aria-label="Edit opsi pengurangan">
                                                                        <span class="text-muted fs-2">Negatif, pisah koma</span>
                                                                    </td>
                                                                    <td class="text-center">
                                                                        <div class="d-flex justify-content-center gap-1">
                                                                            <button type="button" class="btn btn-sm btn-success p-1" wire:click="saveEditDeductionCriteria" aria-label="Simpan kriteria pengurangan"><i class="ti ti-check"></i></button>
                                                                            <button type="button" class="btn btn-sm btn-outline-secondary p-1" wire:click="cancelEditDeductionCriteria" aria-label="Batal edit kriteria pengurangan"><i class="ti ti-x"></i></button>
                                                                        </div>
                                                                    </td>
                                                                </tr>
                                                                @else
                                                                <tr>
                                                                    <td class="fw-semibold">{{ $deductionCrit->name }}</td>
                                                                    <td>
                                                                        <div class="d-flex flex-wrap gap-1">
                                                                            @foreach($deductionCrit->deduction_options as $opt)
                                                                                <span class="badge bg-danger-subtle text-danger">{{ $opt }}</span>
                                                                            @endforeach
                                                                        </div>
                                                                    </td>
                                                                    <td class="text-center">
                                                                        <div class="d-flex justify-content-center gap-1">
                                                                            <button type="button" class="btn btn-sm btn-outline-primary p-1" wire:click="startEditDeductionCriteria({{ $deductionCrit->id }})" aria-label="Edit kriteria pengurangan {{ $deductionCrit->name }}"><i class="ti ti-pencil"></i></button>
                                                                            <button type="button" class="btn btn-sm btn-outline-danger p-1" wire:click="deleteDeductionCriteria({{ $deductionCrit->id }})" aria-label="Hapus kriteria pengurangan {{ $deductionCrit->name }}"><i class="ti ti-trash"></i></button>
                                                                        </div>
                                                                    </td>
                                                                </tr>
                                                                @endif
                                                            @endforeach
                                                        </tbody>
                                                    </table>
                                                </div>
                                            @else
                                                <p class="text-muted fs-3 mb-3"><i>Belum ada kriteria pengurangan.</i></p>
                                            @endif

                                            <div class="bg-body-tertiary p-3 border border-dashed rounded">
                                                <h6 class="fs-3 fw-semibold mb-2">Tambah Kriteria Pengurangan</h6>
                                                <div class="row align-items-end g-2">
                                                    <div class="col-md-5">
                                                        <input type="text" class="form-control form-control-sm" wire:model="newDeductionCriteriaNames.{{ $deductionCat->id }}" placeholder="Nama (Cth: Terlambat masuk)" aria-label="Nama kriteria pengurangan">
                                                    </div>
                                                    <div class="col-md-5">
                                                        <input type="text" class="form-control form-control-sm" wire:model="newDeductionCriteriaOptions.{{ $deductionCat->id }}" placeholder="Opsi pengurangan (Cth: -5,-10,-15)" aria-label="Opsi pengurangan">
                                                    </div>
                                                    <div class="col-md-2">
                                                        <button type="button" class="btn btn-sm btn-danger w-100" wire:click="addDeductionCriteria({{ $deductionCat->id }})">
                                                            <i class="ti ti-plus me-1"></i>Tambah
                                                        </button>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                @endforeach
                            @else
                                <p class="text-muted fs-3 mb-3"><i>Belum ada pengurangan nilai untuk tingkat ini.</i></p>
                            @endif

                            <div class="bg-body-tertiary p-3 border border-dashed border-danger-subtle rounded">
                                <h6 class="fs-3 fw-semibold mb-2 text-danger"><i class="ti ti-plus me-1"></i> Tambah Kelompok Pengurangan Tingkat</h6>
                                @if(session()->has('error_dedcat_global'))
                                    <div class="text-danger fs-2 mb-2"><i class="ti ti-alert-circle"></i> {{ session('error_dedcat_global') }}</div>
                                @endif
                                <div class="d-flex gap-2">
                                    <input type="text" class="form-control form-control-sm" wire:model="newGlobalDeductionCategoryName" placeholder="Nama kelompok (Cth: Sanksi Lapangan)" aria-label="Nama kelompok pengurangan tingkat">
                                    <button type="button" class="btn btn-sm btn-danger text-nowrap" wire:click="addGlobalDeductionCategory">
                                        <i class="ti ti-plus me-1"></i> Kelompok
                                    </button>
                                </div>
                            </div>
                        </div>
                    </div>
                    {{-- ========== END PENGURANGAN TINGKAT ========== --}}
                </div>
            </div>
        </div>

        {{-- Panel Kanan --}}
        <div class="col-md-3">
            <div class="card w-100 mb-4">
                <div class="card-body p-4">
                    <h5 class="card-title fw-semibold mb-1">Buat Kategori Utama</h5>
                    <p class="text-muted small mb-3">Contoh kategori: PBB, Formasi, atau Kostum. Rubrik pengurangan diatur di dalam masing-masing kategori.</p>

                    @if($activeTab !== '')
                        <div class="alert alert-info bg-info-subtle text-info border-0 fs-2 py-2 mb-3">
                            <i class="ti ti-info-circle me-1"></i> Format akan disimpan untuk: <strong>{{ $this->competitionCategories->firstWhere('id', $activeTab)?->full_name }}</strong>
                        </div>
                    @endif

                    <form wire:submit="addCategory">
                        <div class="mb-3">
                            <label for="newCategoryName" class="form-label fw-semibold">Nama Kategori</label>
                            <input type="text" id="newCategoryName" class="form-control @error('newCategoryName') is-invalid @enderror" wire:model="newCategoryName" placeholder="Masukkan nama kategori" required>
                            @error('newCategoryName') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>
                        <button type="submit" class="btn btn-primary w-100" wire:loading.attr="disabled" wire:target="addCategory">
                            <span wire:loading.remove wire:target="addCategory">
                                <i class="ti ti-plus me-1"></i> Tambah Kategori
                            </span>
                            <span wire:loading wire:target="addCategory">
                                <span class="spinner-border spinner-border-sm me-1" role="status" aria-hidden="true"></span> Menambahkan...
                            </span>
                        </button>
                    </form>
                </div>
            </div>

            <div class="card w-100 mb-4 bg-primary-subtle border-0">
                <div class="card-body p-4">
                    <h6 class="fw-semibold text-primary"><i class="ti ti-info-circle me-1"></i> Petunjuk Pengisian Skor</h6>
                    <p class="fs-2 mb-0">Isi opsi nilai secara manual dengan pemisah koma (,). Kustomisasi ini membebaskan penilaian Anda, misal: <br><code>1, 2, 3, 4, 5</code> atau <br><code>50, 60, 70, 80, 90, 100</code>.</p>
                    <hr class="my-2">
                    <p class="fs-2 mb-0 text-danger"><i class="ti ti-minus-circle me-1"></i> Pengurangan di dalam kategori hanya memotong kolom kategori itu. Pengurangan yang berlaku untuk seluruh kategori di tingkat lomba ini diatur sebagai <strong>Pengurangan Nilai Tingkat</strong> di bagian bawah.</p>
                    <p class="fs-2 mb-0 mt-2 text-muted"><i class="ti ti-edit me-1"></i> <strong>Pengurangan Manual (Ad-hoc):</strong> Pelanggaran lapangan di luar kriteria baku dapat langsung diinput oleh operator di Meja Scoring dengan nominal dan target bebas.</p>
                </div>
            </div>

            {{-- Bagikan format ke event lain. Kode milik event INI — yang
                 memegangnya bisa membaca & menyalin rubrik, tidak bisa
                 mengubahnya. Tidak ada data peserta/juri/nilai yang ikut
                 terbuka; yang berpindah hanya definisi rubrik. --}}
            <div class="card w-100 mb-4">
                <div class="card-body p-4">
                    <h5 class="card-title fw-semibold mb-1">
                        <i class="ti ti-share me-1"></i> Bagikan Format Penilaian
                    </h5>

                    @if($this->formatShareCode)
                        <p class="text-muted small mb-2">
                            Berikan kode ini ke panitia event lain yang ingin memakai rubrik Anda. Yang punya kode
                            hanya bisa <strong>melihat &amp; menyalin</strong>, tidak bisa mengubah rubrik Anda.
                        </p>
                        <div class="input-group input-group-sm mb-2">
                            <input type="text" class="form-control font-monospace fw-semibold" value="{{ $this->formatShareCode }}" readonly onclick="this.select()" aria-label="Kode berbagi format penilaian">
                            <button type="button" class="btn btn-outline-primary" onclick="navigator.clipboard.writeText('{{ $this->formatShareCode }}');this.blur();">
                                <i class="ti ti-copy"></i> Salin
                            </button>
                        </div>
                        <div class="d-flex gap-2">
                            <button type="button" class="btn btn-sm btn-outline-primary" wire:click="buatKodeBerbagi">
                                <i class="ti ti-refresh me-1"></i> Buat kode baru
                            </button>
                            <button type="button" class="btn btn-sm btn-outline-danger" wire:click="cabutKodeBerbagi">
                                <i class="ti ti-ban me-1"></i> Cabut kode
                            </button>
                        </div>
                        <p class="fs-2 text-muted mb-0 mt-2">
                            Buat kode baru = kode lama mati seketika. Salinan yang sudah masuk ke event lain
                            tetap utuh.
                        </p>
                    @else
                        <p class="text-muted small mb-2">
                            {{ $this->formatShareRevoked
                                ? 'Kode berbagi sudah dicabut. Event lain tidak bisa lagi membaca rubrik Anda.'
                                : 'Belum ada kode berbagi. Event lain tidak bisa membaca rubrik Anda sampai Anda membuat kodenya.' }}
                        </p>
                        <button type="button" class="btn btn-sm btn-primary" wire:click="buatKodeBerbagi">
                            <i class="ti ti-key me-1"></i> Buat kode berbagi
                        </button>
                        <p class="fs-2 text-muted mb-0 mt-2">
                            Kode dibuat acak oleh sistem. Kode lemah adalah satu-satunya hal yang berdiri antara
                            rubrik Anda dan siapa pun yang menebaknya.
                        </p>
                    @endif
                </div>
            </div>

            <button type="button" class="btn btn-warning w-100" data-bs-toggle="modal" data-bs-target="#previewModal">
                <i class="ti ti-eye me-1"></i> Pratinjau Juri
            </button>
        </div>
    </div>


    {{-- Modal Preview --}}
    <div wire:ignore.self class="modal fade" id="previewModal" tabindex="-1" aria-labelledby="previewModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-xl modal-dialog-centered modal-dialog-scrollable">
            <div class="modal-content">
                <div class="modal-header bg-primary text-white">
                    <h5 class="modal-title text-white fw-semibold" id="previewModalLabel">Pratinjau Lembar Penilaian Juri</h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body bg-body-tertiary">

                    @if($this->categories->isEmpty())
                        <div class="alert alert-info border-0 bg-info-subtle text-info">
                            Belum ada format yang dibuat. Silakan tambahkan pada panel utama.
                        </div>
                    @else
                        <div class="bg-body p-4 border mx-auto" style="max-width: 900px;">
                            <div class="text-center mb-4">
                                <h3 class="fw-semibold fs-6">LEMBAR PENILAIAN</h3>
                                <hr class="border-2" />
                            </div>

                            @foreach($this->categories as $category)
                                <div class="mb-4">
                                    <div class="bg-dark text-white p-2 fw-semibold mb-3 fs-4">{{ $category->name }}</div>

                                    @foreach($category->subCategories as $subCat)
                                        <div class="ms-3 mb-3">
                                            <div class="fw-semibold bg-body-tertiary p-2 mb-2 border">{{ $subCat->name }}</div>

                                            @if($subCat->criterias->isNotEmpty())
                                                <table class="table table-bordered mb-0">
                                                    <tbody>
                                                        @foreach($subCat->criterias as $crit)
                                                            <tr>
                                                                <td width="40%" class="fw-medium align-middle">{{ $crit->name }}</td>
                                                                <td width="60%" class="text-center align-middle">
                                                                    <div class="d-flex flex-wrap justify-content-center gap-2">
                                                                        @foreach($crit->score_options as $score)
                                                                            @php $sv = is_array($score) ? $score['score'] : $score; $lb = is_array($score) ? ($score['label'] ?? null) : null; @endphp
                                                                            <div class="form-check form-check-inline m-0">
                                                                                <input class="form-check-input" type="radio" name="preview_radio_{{ $crit->id }}" id="preview_rad_{{ $crit->id }}_{{ $loop->index }}">
                                                                                <label class="form-check-label px-2 py-1 border text-center d-flex flex-column align-items-center lh-1" for="preview_rad_{{ $crit->id }}_{{ $loop->index }}" style="min-width: 40px;">
                                                                                    <span>{{ $sv }}</span>
                                                                                    @if($lb) <small class="fs-1 opacity-75 mt-0">{{ $lb }}</small> @endif
                                                                                </label>
                                                                            </div>
                                                                        @endforeach
                                                                    </div>
                                                                </td>
                                                            </tr>
                                                        @endforeach
                                                    </tbody>
                                                </table>
                                            @endif
                                        </div>
                                    @endforeach

                                    {{-- Preview: Pengurangan untuk kategori ini --}}
                                    @if($category->deductionCategories->isNotEmpty())
                                        <div class="ms-3 mb-3">
                                            <div class="fw-semibold bg-danger-subtle text-danger p-2 mb-2 border">Pengurangan Nilai</div>
                                            @foreach($category->deductionCategories as $deductionCat)
                                                <div class="mb-2">
                                                    @if($deductionCat->criterias->isNotEmpty())
                                                        <table class="table table-bordered mb-0">
                                                            <tbody>
                                                                @foreach($deductionCat->criterias as $deductionCrit)
                                                                    <tr>
                                                                        <td width="40%" class="fw-medium align-middle text-danger">{{ $deductionCrit->name }}</td>
                                                                        <td width="60%" class="text-center align-middle">
                                                                            <div class="d-flex flex-wrap justify-content-center gap-2">
                                                                                <div class="form-check form-check-inline m-0">
                                                                                    <input class="form-check-input" type="radio" name="preview_deduction_{{ $deductionCrit->id }}" id="preview_ded_{{ $deductionCrit->id }}_0">
                                                                                    <label class="form-check-label px-2 py-1 border border-success text-success" for="preview_ded_{{ $deductionCrit->id }}_0" style="min-width: 30px; text-align: center;">
                                                                                        0
                                                                                    </label>
                                                                                </div>
                                                                                @foreach($deductionCrit->deduction_options as $option)
                                                                                    <div class="form-check form-check-inline m-0">
                                                                                        <input class="form-check-input" type="radio" name="preview_deduction_{{ $deductionCrit->id }}" id="preview_ded_{{ $deductionCrit->id }}_{{ $loop->index + 1 }}">
                                                                                        <label class="form-check-label px-2 py-1 border border-danger text-danger" for="preview_ded_{{ $deductionCrit->id }}_{{ $loop->index + 1 }}" style="min-width: 30px; text-align: center;">
                                                                                            {{ $option }}
                                                                                        </label>
                                                                                    </div>
                                                                                @endforeach
                                                                            </div>
                                                                        </td>
                                                                    </tr>
                                                                @endforeach
                                                            </tbody>
                                                        </table>
                                                    @endif
                                                </div>
                                            @endforeach
                                        </div>
                                    @endif
                                </div>
                            @endforeach
                        </div>
                    @endif
                <div class="modal-footer">
                    <button type="button" class="btn btn-light" data-bs-dismiss="modal">Tutup</button>
                    <a href="{{ route('eventner.format-nilai.pdf') }}" target="_blank" class="btn btn-danger">
                        <i class="ti ti-file-type-pdf fs-5 me-1"></i> Cetak / Unduh PDF
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>


<!-- Modal Kriteria (Nama + Bobot + Label Groups)
     Selalu dirender sebagai Bootstrap modal. Tombol "Tambah Kriteria" membukanya
     via prepareAddCriteria lalu dispatch JS. wire:ignore.self menjaga class .show
     agar re-render Livewire (addLabelRow/fillLabelPreset) tidak menutup modal. -->
<div class="modal fade" id="criteriaModal" tabindex="-1" aria-hidden="true" wire:ignore.self>
    <div class="modal-dialog modal-lg modal-dialog-centered modal-dialog-scrollable">
        <div class="modal-content">
            <div class="modal-header bg-primary text-white">
                <h5 class="modal-title text-white fw-semibold">
                    <i class="ti ti-edit me-2"></i>{{ $criteriaModalTargetId ? 'Edit' : 'Tambah' }} Kriteria
                </h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                @if(session()->has('error_criteria_modal'))
                    <div class="alert alert-danger py-2 fs-3 border-0 bg-danger-subtle text-danger">{{ session('error_criteria_modal') }}</div>
                @endif

                {{-- Nama & Bobot --}}
                <div class="row g-3 mb-4">
                    <div class="col-md-8">
                        <label for="criteriaModalName" class="form-label fw-semibold">Nama Kriteria <span class="text-danger">*</span></label>
                        <input type="text" id="criteriaModalName" class="form-control @error('criteriaModalName') is-invalid @enderror" wire:model="criteriaModalName" placeholder="Cth: Sikap Istirahat">
                        @error('criteriaModalName') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>
                    <div class="col-md-4">
                        <label for="criteriaModalWeight" class="form-label fw-semibold">Bobot</label>
                        <input type="number" id="criteriaModalWeight" class="form-control" wire:model="criteriaModalWeight" min="0" step="0.5" value="1">
                    </div>
                </div>

                <hr class="my-4">

                {{-- Label Groups --}}
                <div class="d-flex align-items-center justify-content-between mb-3">
                    <h6 class="fw-semibold mb-0"><i class="ti ti-tags text-primary me-1"></i> Kelompok Nilai (Label)</h6>
                    <div class="d-flex gap-1">
                        <button type="button" class="btn btn-sm btn-outline-primary" wire:click="addLabelRow"><i class="ti ti-plus me-1"></i>Baris</button>
                        <button type="button" class="btn btn-sm btn-outline-secondary" wire:click="fillLabelPreset">⚡ Preset</button>
                    </div>
                </div>
                <p class="text-muted fs-3 mb-3">Kelompokkan nilai ke dalam label agar mudah dinilai juri. Label bebas diketik, kosongkan untuk nilai biasa.</p>

                {{-- Datalist, bukan daftar tetap: panitia mengetik istilahnya
                     sendiri, dan saran di bawah hanya mempercepat pengetikan
                     sekaligus menyeragamkan ejaan antar rubrik. Label yang
                     sudah dipakai event ini muncul lebih dulu. --}}
                <datalist id="labelSaran">
                    @foreach($this->labelSuggestions as $saran)
                        <option value="{{ $saran }}"></option>
                    @endforeach
                </datalist>

                <div class="table-responsive mb-3">
                    <table class="table table-sm align-middle mb-0 border">
                        <thead class="table-light">
                            <tr>
                                <th class="border-bottom-0" width="30%"><h6 class="fw-semibold mb-0">Label</h6></th>
                                <th class="border-bottom-0"><h6 class="fw-semibold mb-0">Angka Skor</h6></th>
                                <th class="border-bottom-0 text-center" width="50px"></th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($labelGroups as $idx => $group)
                            <tr>
                                <td>
                                    <input type="text" class="form-control form-control-sm" list="labelSaran"
                                           wire:model="labelGroups.{{ $idx }}.label" placeholder="Cth: Sangat Baik (boleh kosong)" aria-label="Label kelompok nilai">
                                </td>
                                <td>
                                    <input type="text" class="form-control form-control-sm" wire:model="labelGroups.{{ $idx }}.scores" placeholder="Cth: 23, 30 atau rentang 0 - 25" aria-label="Angka skor">
                                </td>
                                <td class="text-center">
                                    @if(count($labelGroups) > 1)
                                    <button type="button" class="btn btn-sm btn-outline-danger p-1" wire:click="removeLabelRow({{ $idx }})" title="Hapus" aria-label="Hapus baris label"><i class="ti ti-x"></i></button>
                                    @endif
                                </td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>

                {{-- Preview --}}
                @php
                    // Sumber yang sama dengan saveCriteriaModal(), jadi badge di
                    // sini tidak mungkin lagi berbeda dengan yang tersimpan.
                    $previewScores = $this->scoreOptionPreview;
                @endphp
                @if(!empty($previewScores))
                <div class="bg-body-tertiary p-3 rounded border">
                    <span class="fs-2 fw-semibold text-muted d-block mb-2">Preview:</span>
                    <div class="d-flex flex-wrap gap-1">
                        @foreach($previewScores as $ps)
                            <span class="badge bg-primary-subtle text-primary px-2 py-1">{{ $ps }}</span>
                        @endforeach
                    </div>
                </div>
                @endif
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-light" data-bs-dismiss="modal">Batal</button>
                <button type="button" class="btn btn-primary" wire:click="saveCriteriaModal" wire:loading.attr="disabled" wire:target="saveCriteriaModal">
                    <span wire:loading.remove wire:target="saveCriteriaModal">
                        <i class="ti ti-check me-1"></i> {{ $criteriaModalTargetId ? 'Simpan Perubahan' : 'Tambah Kriteria' }}
                    </span>
                    <span wire:loading wire:target="saveCriteriaModal">
                        <span class="spinner-border spinner-border-sm me-1" role="status" aria-hidden="true"></span> Menyimpan...
                    </span>
                </button>
            </div>
        </div>
    </div>
</div>

<!-- Modal Pilih Rubrik untuk Unduh PDF Tingkat -->
@if($showPdfTingkatModal && $activeTab !== '')
@php
    $pdfOptions = $this->pdfTingkatRubrikOptions;
    $hasGlobalDeductions = $this->globalDeductionCategories->isNotEmpty();
    $bisaUnduhPdf = count($selectedPdfCategoryIds) > 0 || ($hasGlobalDeductions && $includeGlobalDeductionsInPdf);
@endphp
<div class="modal fade show d-block" tabindex="-1" style="display:block; background-color: rgba(0,0,0,.5); z-index: 1050;">
    <div class="modal-dialog modal-lg modal-dialog-centered modal-dialog-scrollable">
        <div class="modal-content">
            <div class="modal-header bg-danger text-white">
                <h5 class="modal-title text-white fw-semibold">
                    <i class="ti ti-file-type-pdf me-1"></i> Unduh PDF Tingkat: {{ $this->competitionCategories->firstWhere('id', $activeTab)?->full_name }}
                </h5>
                <button type="button" class="btn-close btn-close-white" wire:click="closePdfTingkatModal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                @if($pdfOptions->isEmpty() && !$hasGlobalDeductions)
                    <div class="alert alert-warning mb-0 border-0 bg-warning-subtle text-warning">
                        <i class="ti ti-alert-triangle me-1"></i> Belum ada rubrik penilaian untuk tingkat ini.
                    </div>
                @else
                    <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
                        <div class="text-muted fs-3">Centang rubrik yang ingin disertakan dalam PDF.</div>
                        <div class="d-flex gap-1">
                            <button type="button" class="btn btn-xs btn-outline-primary py-1 px-2 fs-2" wire:click="pilihSemuaPdfRubrik">
                                Pilih Semua
                            </button>
                            <button type="button" class="btn btn-xs btn-outline-secondary py-1 px-2 fs-2" wire:click="kosongkanPdfRubrik">
                                Kosongkan
                            </button>
                        </div>
                    </div>

                    <div class="list-group">
                        @foreach($pdfOptions as $opt)
                            @php
                                $optCriteriaCount = $opt->subCategories->sum(fn ($s) => $s->criterias->count());
                            @endphp
                            <label class="list-group-item d-flex align-items-center gap-2 cursor-pointer" for="pdf-rubrik-{{ $opt->id }}">
                                <input class="form-check-input mt-0"
                                       type="checkbox"
                                       id="pdf-rubrik-{{ $opt->id }}"
                                       value="{{ $opt->id }}"
                                       wire:model.live="selectedPdfCategoryIds">
                                <div class="flex-grow-1">
                                    <span class="fw-semibold">{{ $opt->name }}</span>
                                    @if($opt->competition_category_id === null)
                                        <span class="badge bg-info-subtle text-info ms-1">Semua Tingkat</span>
                                    @endif
                                    @if($opt->competitionSeries)
                                        <span class="badge bg-primary-subtle text-primary ms-1">{{ $opt->competitionSeries->name }}</span>
                                    @endif
                                </div>
                                <span class="text-muted fs-2">{{ $optCriteriaCount }} kriteria</span>
                            </label>
                        @endforeach

                        @if($hasGlobalDeductions)
                            <label class="list-group-item d-flex align-items-center gap-2 cursor-pointer list-group-item-light" for="pdf-global-deductions">
                                <input class="form-check-input mt-0"
                                       type="checkbox"
                                       id="pdf-global-deductions"
                                       wire:model.live="includeGlobalDeductionsInPdf">
                                <div class="flex-grow-1">
                                    <span class="badge bg-danger-subtle text-danger me-1">Pengurangan Tingkat</span>
                                    <span class="fw-semibold">Sertakan Pengurangan Nilai Tingkat</span>
                                </div>
                                <span class="text-muted fs-2">{{ $this->globalDeductionCategories->count() }} kelompok</span>
                            </label>
                        @endif
                    </div>

                    @if(!$bisaUnduhPdf)
                        <div class="text-danger fs-2 mt-2">Pilih minimal satu rubrik atau pengurangan tingkat untuk diunduh.</div>
                    @endif
                @endif
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" wire:click="closePdfTingkatModal">
                    <i class="ti ti-x me-1"></i> Batal
                </button>
                @if($bisaUnduhPdf)
                    <a href="{{ $this->pdfTingkatDownloadUrl }}"
                       target="_blank"
                       class="btn btn-danger"
                       wire:click="closePdfTingkatModal">
                        <i class="ti ti-file-type-pdf me-1"></i> Unduh PDF Terpilih
                    </a>
                @else
                    <button type="button" class="btn btn-danger" disabled>
                        <i class="ti ti-file-type-pdf me-1"></i> Unduh PDF Terpilih
                    </button>
                @endif
            </div>
        </div>
    </div>
</div>
@endif

<!-- Modal Salin Rubrik -->
@if($showCopyToModal)
<div class="modal fade show d-block" tabindex="-1" style="display:block; background-color: rgba(0,0,0,.5); z-index: 1050;">
    <div class="modal-dialog modal-lg modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header bg-success text-white">
                <h5 class="modal-title text-white fw-semibold">
                    <i class="ti ti-arrow-right-circle me-1"></i> Salin Rubrik ke Tingkat Lain
                </h5>
                <button type="button" class="btn-close btn-close-white" wire:click="closeCopyToModal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                @php
                    $copySourceCat = $this->categories->firstWhere('id', $copyToSourceCategoryId);
                @endphp
                @if($copySourceCat)
                    <div class="alert alert-success border-0 bg-success-subtle text-success mb-3">
                        <i class="ti ti-check me-1"></i> Sumber: <strong>{{ $copySourceCat->name }}</strong>
                        @if($copySourceCat->competitionCategory)
                            <span class="badge bg-success-subtle text-success ms-1">{{ $copySourceCat->competitionCategory->full_name }}</span>
                        @endif
                    </div>
                @endif
                <div class="mb-3">
                    <label for="copyToTargetCompetitionCategoryId" class="form-label fw-semibold">Salin ke Tingkat</label>
                    <select id="copyToTargetCompetitionCategoryId" class="form-select" wire:model.live="copyToTargetCompetitionCategoryId">
                        <option value="">Pilih Tingkat Tujuan</option>
                        @foreach($this->competitionCategories as $cc)
                            @if($cc->id != ($copySourceCat?->competition_category_id))
                                <option value="{{ $cc->id }}">{{ $cc->full_name }}</option>
                            @endif
                        @endforeach
                    </select>
                    <small class="form-text text-muted">Struktur rubrik (sub-kategori &amp; kriteria) disalin sebagai kategori baru di tingkat tujuan.</small>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" wire:click="closeCopyToModal">
                    <i class="ti ti-x me-1"></i> Batal
                </button>
                <button type="button" class="btn btn-success" wire:click="confirmCopyTo" wire:loading.attr="disabled" wire:target="confirmCopyTo" {{ !$copyToTargetCompetitionCategoryId ? 'disabled' : '' }}>
                    <span wire:loading.remove wire:target="confirmCopyTo">
                        <i class="ti ti-copy me-1"></i> Salin Rubrik
                    </span>
                    <span wire:loading wire:target="confirmCopyTo">
                        <span class="spinner-border spinner-border-sm me-1" role="status" aria-hidden="true"></span> Menyalin...
                    </span>
                </button>
            </div>
        </div>
    </div>
</div>
@endif


<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script>
// Konfirmasi salin rubrik via SweetAlert
document.addEventListener('livewire:init', () => {
    // dispatch('copy:done', ['success' => true]) mengirim param POSISIONAL, dan
    // Livewire menaruh param itu apa adanya di event.detail — jadi detail-nya
    // berupa array [ {...} ], bukan objeknya langsung. Membaca d.success pada
    // array selalu undefined, dan cabangnya jatuh ke "Gagal" padahal salinan
    // berhasil. Param bernama (seperti import:done) baru berbentuk objek.
    const payload = (event) => {
        const detail = event.detail;
        if (Array.isArray(detail)) return detail[0] || {};
        return detail || {};
    };

    window.addEventListener('copy:confirm', (event) => {
        const d = payload(event);
        Swal.fire({
            title: 'Salin Rubrik?',
            html: 'Rubrik <strong>' + (d.source_name || '') + '</strong> akan disalin ke <strong>' + (d.target_name || '') + '</strong>.<br><small>Sub-kategori & kriteria (bobot, skor) ikut disalin.</small>',
            icon: 'question',
            showCancelButton: true,
            confirmButtonText: 'Ya, Salin',
            cancelButtonText: 'Batal',
            confirmButtonColor: '#198754',
            cancelButtonColor: '#6c757d',
            reverseButtons: true,
        }).then((result) => {
            if (result.isConfirmed) {
                const comp = Livewire.find('{{ $this->getId() }}');
                if (comp) comp.call('executeCopyTo');
            }
        });
    });

    window.addEventListener('copy:done', (event) => {
        const d = payload(event);
        if (d.success) {
            Swal.fire({ icon: 'success', title: 'Berhasil!', text: d.message, confirmButtonColor: '#198754', timer: 2500, timerProgressBar: true });
        } else {
            Swal.fire({ icon: 'error', title: 'Gagal', text: d.message, confirmButtonColor: '#dc3545' });
        }
    });

    // Modal Kriteria (Bootstrap). openCriteriaModal mengisi data lalu mem-buka modal.
    window.addEventListener('open-criteria-modal', () => {
        const modalEl = document.getElementById('criteriaModal');
        if (modalEl && window.bootstrap) {
            bootstrap.Modal.getOrCreateInstance(modalEl).show();
        }
    });
    window.addEventListener('close-criteria-modal', () => {
        const modalEl = document.getElementById('criteriaModal');
        if (modalEl && window.bootstrap) {
            bootstrap.Modal.getOrCreateInstance(modalEl).hide();
        }
    });

    // Saat modal ditutup (Batal / X), pastikan state Livewire di-reset agar
    // modal Edit berikutnya tidak mewarisi data lama.
    const criteriaModal = document.getElementById('criteriaModal');
    if (criteriaModal) {
        criteriaModal.addEventListener('hidden.bs.modal', () => {
            const comp = Livewire.find('{{ $this->getId() }}');
            if (comp) comp.call('closeCriteriaModal');
        });
    }
});
</script>
