<div>
    {{-- Page Header --}}
    <div class="card bg-info-subtle shadow-none position-relative overflow-hidden mb-4">
        <div class="card-body px-4 py-3">
            <div class="row align-items-center">
                <div class="col-9">
                    <h4 class="fw-semibold mb-8">{{ $category->name }}</h4>
                    <nav aria-label="breadcrumb">
                        <ol class="breadcrumb">
                            <li class="breadcrumb-item"><a class="text-muted text-decoration-none" href="{{ route('dashboard') }}">Home</a></li>
                            <li class="breadcrumb-item"><a class="text-muted text-decoration-none" href="{{ route('eventner.competition-categories.index') }}">Kategori Lomba</a></li>
                            <li class="breadcrumb-item active" aria-current="page">{{ $category->name }}</li>
                        </ol>
                    </nav>
                </div>
                <div class="col-3 text-end mb-n5">
                    <img src="{{ asset('templates/assets/images/breadcrumb/ChatBc.png') }}" alt="" class="img-fluid mb-n4" style="max-height: 80px;" />
                </div>
            </div>
        </div>
    </div>

    {{-- Header info tingkat --}}
    <div class="card w-100 mb-4">
        <div class="card-body p-4">
            <div class="d-flex flex-wrap align-items-center gap-2">
                <h5 class="card-title fw-semibold mb-0 me-2">{{ $category->name }}</h5>
                @if($category->parent)
                    <span class="badge bg-primary-subtle text-primary">{{ $category->parent->name }}</span>
                @endif
                <span class="badge bg-info-subtle text-info">{{ $pesertaCount }} peserta</span>
                @if($category->tanggal_pelaksanaan)
                    <span class="badge bg-secondary-subtle text-secondary">
                        <i class="ti ti-calendar me-1"></i>{{ \Carbon\Carbon::parse($category->tanggal_pelaksanaan)->translatedFormat('d M Y') }}
                    </span>
                @endif
                @if($category->venue)
                    <span class="badge bg-warning-subtle text-warning"><i class="ti ti-map-pin me-1"></i>{{ $category->venue->name }}</span>
                @endif
                @if($category->punyaBiaya())
                    <span class="badge bg-success-subtle text-success">
                        @php $biayaKini = $category->biayaPada(); @endphp
                        Rp {{ number_format($biayaKini, 0, ',', '.') }}
                        @if($category->gelombang->isNotEmpty())
                            &middot; {{ $category->gelombang->count() }} gelombang
                        @endif
                    </span>
                @else
                    <span class="badge bg-body-tertiary text-muted border">Gratis</span>
                @endif
                @if($category->kuota)
                    <span class="badge bg-info-subtle text-info">{{ $pesertaCount }} / {{ $category->kuota }} kuota</span>
                @endif
                <span class="badge bg-info-subtle text-info">Max {{ $category->max_registrations_per_school ?? 1 }} pasukan/sekolah</span>
                <span class="badge {{ $category->judges->isNotEmpty() ? 'bg-primary-subtle text-primary' : 'bg-warning-subtle text-warning' }}">
                    <i class="ti ti-users me-1"></i>
                    {{ $category->judges->isNotEmpty() ? $category->judges->pluck('name')->implode(', ') : 'Belum ada juri' }}
                </span>
            </div>
        </div>
    </div>

    {{-- Tab navigasi --}}
    <ul class="nav nav-tabs ev-settings-tabs mb-4" role="tablist" aria-label="Pengaturan tingkat lomba">
        <li class="nav-item" role="presentation">
            <button type="button" class="nav-link {{ $tab === 'grup' ? 'active' : '' }}" wire:click="pilihTab('grup')" role="tab" aria-selected="{{ $tab === 'grup' ? 'true' : 'false' }}">
                <i class="ti ti-users-group"></i>
                <span>Grup &amp; Juri</span>
            </button>
        </li>
        <li class="nav-item" role="presentation">
            <button type="button" class="nav-link {{ $tab === 'seri' ? 'active' : '' }}" wire:click="pilihTab('seri')" role="tab" aria-selected="{{ $tab === 'seri' ? 'true' : 'false' }}">
                <i class="ti ti-list-numbers"></i>
                <span>Seri</span>
            </button>
        </li>
        <li class="nav-item" role="presentation">
            <button type="button" class="nav-link {{ $tab === 'babak' ? 'active' : '' }}" wire:click="pilihTab('babak')" role="tab" aria-selected="{{ $tab === 'babak' ? 'true' : 'false' }}">
                <i class="ti ti-flag"></i>
                <span>Babak</span>
            </button>
        </li>
        <li class="nav-item" role="presentation">
            <button type="button" class="nav-link {{ $tab === 'gelombang' ? 'active' : '' }}" wire:click="pilihTab('gelombang')" role="tab" aria-selected="{{ $tab === 'gelombang' ? 'true' : 'false' }}">
                <i class="ti ti-clock-dollar"></i>
                <span>Gelombang</span>
            </button>
        </li>
    </ul>

    {{-- Tab Grup & Juri --}}
    @if($tab === 'grup')
        <div class="card w-100 mb-4">
            <div class="card-body p-4">
                <div class="mb-3">
                    <h5 class="card-title fw-semibold mb-1"><i class="ti ti-users-group me-1 text-primary"></i>Grup &amp; Penugasan Juri</h5>
                    <p class="text-muted small mb-0">
                        Buat grup untuk membelah peserta jadi beberapa pool peringkat. Peserta yang belum
                        bergrup tetap dihitung pada peringkat umum. Grup <strong>tidak</strong> muncul di
                        formulir pendaftaran publik.
                    </p>
                </div>

                <div class="row g-2 align-items-end mb-3">
                    <div class="col-md-6">
                        <label for="group-name" class="form-label fw-semibold">Nama Grup</label>
                        <input type="text" id="group-name" class="form-control @error('groupName') is-invalid @enderror" wire:model="groupName" placeholder="Grup A">
                        @error('groupName') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>
                    <div class="col-md-3">
                        <label for="group-sort" class="form-label fw-semibold">Urutan</label>
                        <input type="number" id="group-sort" class="form-control @error('groupSortOrder') is-invalid @enderror" wire:model="groupSortOrder" min="0" placeholder="0">
                        @error('groupSortOrder') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>
                    <div class="col-md-3">
                        <button type="button" class="btn btn-primary w-100" wire:click="saveGroup" wire:loading.attr="disabled" wire:target="saveGroup">
                            <span wire:loading.remove wire:target="saveGroup">
                                <i class="ti ti-{{ $editingGroupId ? 'device-floppy' : 'plus' }} me-1"></i>
                                {{ $editingGroupId ? 'Simpan' : 'Tambah Grup' }}
                            </span>
                            <span wire:loading wire:target="saveGroup">
                                <span class="spinner-border spinner-border-sm me-1" role="status" aria-hidden="true"></span> Menyimpan...
                            </span>
                        </button>
                    </div>
                </div>

                @if($editingGroupId)
                    <div class="mb-3">
                        <button type="button" class="btn btn-sm btn-light" wire:click="resetGroupForm">Batal edit</button>
                    </div>
                @endif

                @if($this->groupsByCategory->isEmpty() && $this->assignmentRows === [])
                    <div class="text-center py-4">
                        <i class="ti ti-users-group fs-10 text-muted d-block mb-2" aria-hidden="true"></i>
                        <p class="text-muted small mb-0">Belum ada grup. Tingkat ini dihitung sebagai satu peringkat.</p>
                    </div>
                @else
                    <div class="table-responsive mb-3">
                        <table class="table table-sm align-middle mb-0">
                            <thead class="table-light">
                                <tr>
                                    <th class="border-bottom-0"><h6 class="fw-semibold mb-0">Grup</h6></th>
                                    <th class="border-bottom-0"><h6 class="fw-semibold mb-0">Peserta</h6></th>
                                    <th class="border-bottom-0"><h6 class="fw-semibold mb-0">Juri yang menilai</h6></th>
                                    <th class="border-bottom-0 text-end"><h6 class="fw-semibold mb-0">Aksi</h6></th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($this->assignmentRows as $row)
                                    @php
                                        $juriBaris = $this->groupJudgeIds->get($row['key'], collect())->all();
                                        $adalahGrup = $row['scope'] === \App\Models\CompetitionGroup::SCOPE_GROUP;
                                    @endphp
                                    <tr>
                                        <td class="fw-semibold">
                                            {{ $row['label'] }}
                                            @unless($adalahGrup)
                                                <span class="badge bg-body-tertiary text-muted border ms-1">{{ $row['scope'] }}</span>
                                            @endunless
                                        </td>
                                        <td>{{ $row['count'] }}</td>
                                        <td>
                                            @if($this->availableJudges->isEmpty())
                                                <span class="text-muted fs-2">Belum ada juri di event ini</span>
                                            @else
                                                <div class="d-flex flex-wrap gap-2">
                                                    @foreach($this->availableJudges as $juri)
                                                        <div class="form-check form-check-inline me-0">
                                                            <input class="form-check-input" type="checkbox"
                                                                id="juri-{{ $row['key'] }}-{{ $juri->id }}"
                                                                @checked(in_array($juri->id, $juriBaris, true))
                                                                wire:change="toggleGroupJudge('{{ $row['scope'] }}', {{ $adalahGrup ? $row['group_id'] : 'null' }}, {{ $juri->id }}, $event.target.checked)">
                                                            <label class="form-check-label fs-2" for="juri-{{ $row['key'] }}-{{ $juri->id }}">{{ $juri->name }}</label>
                                                        </div>
                                                    @endforeach
                                                </div>
                                                @if($juriBaris === [])
                                                    <span class="badge bg-warning-subtle text-warning mt-1">
                                                        <i class="ti ti-alert-triangle me-1"></i>Belum ada juri
                                                    </span>
                                                @endif
                                            @endif
                                        </td>
                                        <td class="text-end">
                                            @if($adalahGrup)
                                                <button type="button" class="btn btn-sm btn-outline-primary p-1 me-1" wire:click="editGroup({{ $row['group_id'] }})" title="Edit grup" aria-label="Edit grup {{ $row['label'] }}">
                                                    <i class="ti ti-edit fs-4"></i>
                                                </button>
                                                <button type="button" class="btn btn-sm btn-outline-danger p-1" wire:click="deleteGroup({{ $row['group_id'] }})"
                                                    wire:confirm="Hapus grup {{ $row['label'] }}? Pesertanya tidak ikut terhapus, hanya kembali ke peringkat umum. Penugasan jurinya ikut dilepas." title="Hapus grup" aria-label="Hapus grup {{ $row['label'] }}">
                                                    <i class="ti ti-trash fs-4"></i>
                                                </button>
                                            @endif
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                @endif

                <div class="alert alert-info bg-primary-subtle text-primary border-0 fs-2 py-2 mb-0">
                    <i class="ti ti-info-circle me-1"></i>
                    Centang juri yang menilai tiap baris di atas. <strong>Lembar nilainya tidak dipilih di
                    sini</strong>: setiap peserta memakai lembar sesuai <strong>serinya</strong>, yang
                    ditetapkan panitia saat <strong>Daftar Ulang</strong>. Satu juri grup karena itu bisa
                    menilai lebih dari satu seri.
                </div>
            </div>
        </div>
    @elseif($tab === 'seri')
        {{-- Tab Seri --}}
        <div class="card w-100 mb-4">
            <div class="card-body p-4">
                <div class="mb-3">
                    <h5 class="card-title fw-semibold mb-1"><i class="ti ti-list-numbers me-1 text-primary"></i>Seri</h5>
                    <p class="text-muted small mb-0">
                        Seri adalah urutan perlombaan (mis. Seri A &amp; Seri B pada LOBB) dan
                        <strong>penentu lembar nilai</strong>: rubriknya mengikuti seri. Juri <strong>tidak</strong>
                        lagi diikat ke seri, penugasannya ada di tab <strong>Grup &amp; Juri</strong>. Dua pasukan
                        di grup yang sama boleh memakai seri berbeda. Seri ditetapkan panitia saat daftar ulang.
                    </p>
                </div>

                <div class="row g-2 align-items-end mb-3">
                    <div class="col-md-6">
                        <label for="series-name" class="form-label fw-semibold">Nama Seri</label>
                        <input type="text" id="series-name" class="form-control @error('seriesName') is-invalid @enderror" wire:model="seriesName" placeholder="Seri A">
                        @error('seriesName') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>
                    <div class="col-md-3">
                        <label for="series-sort" class="form-label fw-semibold">Urutan</label>
                        <input type="number" id="series-sort" class="form-control @error('seriesSortOrder') is-invalid @enderror" wire:model="seriesSortOrder" min="0" placeholder="0">
                        @error('seriesSortOrder') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>
                    <div class="col-md-3">
                        <button type="button" class="btn btn-primary w-100" wire:click="saveSeries" wire:loading.attr="disabled" wire:target="saveSeries">
                            <span wire:loading.remove wire:target="saveSeries">
                                <i class="ti ti-{{ $editingSeriesId ? 'device-floppy' : 'plus' }} me-1"></i>
                                {{ $editingSeriesId ? 'Simpan' : 'Tambah Seri' }}
                            </span>
                            <span wire:loading wire:target="saveSeries">
                                <span class="spinner-border spinner-border-sm me-1" role="status" aria-hidden="true"></span> Menyimpan...
                            </span>
                        </button>
                    </div>
                </div>

                @if($editingSeriesId)
                    <div class="mb-3">
                        <button type="button" class="btn btn-sm btn-light" wire:click="resetSeriesForm">Batal edit</button>
                    </div>
                @endif

                @if($this->seriesByCategory->isEmpty())
                    <div class="text-center py-4">
                        <i class="ti ti-list-numbers fs-10 text-muted d-block mb-2" aria-hidden="true"></i>
                        <p class="text-muted small mb-0">Belum ada seri. Seluruh peserta tingkat ini memakai lembar nilai yang sama.</p>
                    </div>
                @else
                    <div class="table-responsive mb-3">
                        <table class="table table-sm align-middle mb-0">
                            <thead class="table-light">
                                <tr>
                                    <th class="border-bottom-0"><h6 class="fw-semibold mb-0">Seri</h6></th>
                                    <th class="border-bottom-0"><h6 class="fw-semibold mb-0">Peserta</h6></th>
                                    <th class="border-bottom-0"><h6 class="fw-semibold mb-0">Rubrik</h6></th>
                                    <th class="border-bottom-0 text-end"><h6 class="fw-semibold mb-0">Aksi</h6></th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($this->seriesByCategory as $series)
                                    @php $seriesInfo = $this->seriesRubrics->get($series->id); @endphp
                                    <tr>
                                        <td class="fw-semibold">{{ $series->name }}</td>
                                        <td>{{ $series->registrations_count }}</td>
                                        <td>
                                            @forelse($seriesInfo['rubrics'] ?? collect() as $nama)
                                                <span class="badge bg-primary-subtle text-primary">{{ $nama }}</span>
                                            @empty
                                                <span class="text-muted fs-2">Belum ada, atur lewat Format Nilai</span>
                                            @endforelse
                                        </td>
                                        <td class="text-end">
                                            <button type="button" class="btn btn-sm btn-outline-primary p-1 me-1" wire:click="editSeries({{ $series->id }})" title="Edit seri" aria-label="Edit seri {{ $series->name }}">
                                                <i class="ti ti-edit fs-4"></i>
                                            </button>
                                            <button type="button" class="btn btn-sm btn-outline-danger p-1" wire:click="deleteSeries({{ $series->id }})"
                                                wire:confirm="Hapus seri {{ $series->name }}? Pesertanya tidak ikut terhapus, hanya kembali memakai lembar nilai tanpa seri." title="Hapus seri" aria-label="Hapus seri {{ $series->name }}">
                                                <i class="ti ti-trash fs-4"></i>
                                            </button>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                @endif

                <div class="alert alert-info bg-primary-subtle text-primary border-0 fs-2 py-2 mb-0">
                    <i class="ti ti-info-circle me-1"></i>
                    Rubrik ditandai serinya di <strong>Format Nilai</strong>. Rubrik tanpa tanda seri
                    berlaku untuk semua seri.
                </div>
            </div>
        </div>
    @elseif($tab === 'babak')
        {{-- Tab Babak --}}
        <div class="card w-100 mb-4">
            <div class="card-body p-4">
                <div class="mb-3">
                    <h5 class="card-title fw-semibold mb-1"><i class="ti ti-flag me-1 text-primary"></i>Babak</h5>
                    <p class="text-muted small mb-0">
                        Babak memisahkan rubrik penilaian. Babak bertipe <strong>Final</strong> hanya menilai
                        peserta yang diloloskan; juara final dihitung dari nilai babak final saja, sedangkan
                        nilai penyisihan hanya menentukan siapa yang lolos.
                    </p>
                </div>

                <div class="row g-2 align-items-end mb-4">
                    <div class="col-md-5">
                        <label for="round-name" class="form-label fw-semibold">Nama Babak</label>
                        <input type="text" id="round-name" class="form-control @error('roundName') is-invalid @enderror" wire:model="roundName" placeholder="Final">
                        @error('roundName') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>
                    <div class="col-md-3">
                        <label for="round-type" class="form-label fw-semibold">Jenis</label>
                        <select id="round-type" class="form-select @error('roundType') is-invalid @enderror" wire:model="roundType">
                            <option value="preliminary">Penyisihan</option>
                            <option value="final">Final</option>
                        </select>
                        @error('roundType') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>
                    <div class="col-md-2">
                        <label for="round-sort" class="form-label fw-semibold">Urutan</label>
                        <input type="number" id="round-sort" class="form-control" wire:model="roundSortOrder" min="0" placeholder="0">
                    </div>
                    <div class="col-md-2">
                        <button type="button" class="btn btn-primary w-100" wire:click="saveRound" wire:loading.attr="disabled" wire:target="saveRound">
                            <span wire:loading.remove wire:target="saveRound">
                                <i class="ti ti-{{ $editingRoundId ? 'device-floppy' : 'plus' }} me-1"></i>
                                {{ $editingRoundId ? 'Simpan' : 'Tambah' }}
                            </span>
                            <span wire:loading wire:target="saveRound">
                                <span class="spinner-border spinner-border-sm me-1" role="status" aria-hidden="true"></span> Menyimpan...
                            </span>
                        </button>
                    </div>
                </div>
                @if($editingRoundId)
                    <div class="mb-3">
                        <button type="button" class="btn btn-sm btn-light" wire:click="resetRoundForm">Batal edit</button>
                    </div>
                @endif

                <h6 class="fw-semibold mb-2">Daftar Babak</h6>
                @if($this->roundsByCategory->isEmpty())
                    <div class="text-center py-4">
                        <i class="ti ti-flag fs-10 text-muted d-block mb-2" aria-hidden="true"></i>
                        <p class="text-muted small mb-0">Belum ada babak. Seluruh rubrik tingkat ini dianggap satu babak.</p>
                    </div>
                @else
                    <div class="table-responsive mb-3">
                        <table class="table table-sm align-middle mb-0">
                            <thead class="table-light">
                                <tr>
                                    <th class="border-bottom-0"><h6 class="fw-semibold mb-0">Babak</h6></th>
                                    <th class="border-bottom-0"><h6 class="fw-semibold mb-0">Jenis</h6></th>
                                    <th class="border-bottom-0"><h6 class="fw-semibold mb-0">Rubrik</h6></th>
                                    <th class="border-bottom-0"><h6 class="fw-semibold mb-0">Finalis</h6></th>
                                    <th class="border-bottom-0 text-end"><h6 class="fw-semibold mb-0">Aksi</h6></th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($this->roundsByCategory as $round)
                                    @php
                                        $roundRubrics = $this->roundRubricNames->get($round->id, collect());
                                    @endphp
                                    <tr>
                                        <td class="fw-semibold">{{ $round->name }}</td>
                                        <td>
                                            <span class="badge {{ $round->isFinal() ? 'bg-warning-subtle text-warning' : 'bg-secondary-subtle text-secondary' }}">
                                                {{ $round->isFinal() ? 'Final' : 'Penyisihan' }}
                                            </span>
                                        </td>
                                        <td>
                                            @forelse($roundRubrics as $nama)
                                                <span class="badge bg-primary-subtle text-primary">{{ $nama }}</span>
                                            @empty
                                                <span class="text-muted fs-2">Belum ditandai</span>
                                            @endforelse
                                        </td>
                                        <td>
                                            @if($round->isFinal())
                                                {{ $round->round_registrations_count }} finalis
                                            @else
                                                <span class="text-muted fs-2">semua peserta</span>
                                            @endif
                                        </td>
                                        <td class="text-end">
                                            @if($round->isFinal())
                                                <button type="button" class="btn btn-sm btn-outline-warning py-0 px-2 fs-2 me-1" wire:click="openQualifyPanel({{ $round->id }})">
                                                    <i class="ti ti-arrow-up me-1"></i>Loloskan Top-N
                                                </button>
                                            @endif
                                            <button type="button" class="btn btn-sm btn-outline-primary p-1 me-1" wire:click="editRound({{ $round->id }})" title="Edit babak" aria-label="Edit babak {{ $round->name }}">
                                                <i class="ti ti-edit fs-4"></i>
                                            </button>
                                            <button type="button" class="btn btn-sm btn-outline-danger p-1" wire:click="deleteRound({{ $round->id }})"
                                                wire:confirm="Hapus babak {{ $round->name }}? Nilai yang sudah tersimpan tidak ikut terhapus." title="Hapus babak" aria-label="Hapus babak {{ $round->name }}">
                                                <i class="ti ti-trash fs-4"></i>
                                            </button>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                @endif

                <div class="alert alert-info bg-primary-subtle text-primary border-0 fs-2 py-2 mb-0">
                    <i class="ti ti-info-circle me-1"></i>
                    Rubrik ditandai babaknya di <strong>Format Nilai</strong>. Tanpa tanda babak, rubrik
                    dianggap berlaku untuk semua babak.
                </div>
            </div>
        </div>
    @elseif($tab === 'gelombang')
        <div class="card w-100 mb-4">
            <div class="card-body p-4">
                <div class="mb-3">
                    <h5 class="card-title fw-semibold mb-1"><i class="ti ti-clock-dollar me-1 text-primary"></i>Gelombang Harga</h5>
                    <p class="text-muted small mb-0">
                        Bagi biaya pendaftaran jadi beberapa rentang tanggal. Harga yang ditagih adalah harga
                        gelombang yang <strong>mencakup tanggal pendaftaran</strong>; di luar semua gelombang,
                        harga biasa yang dipakai. Gelombang tidak boleh tumpang tindih tanggalnya.
                    </p>
                </div>

                <div class="bg-body-tertiary border rounded fs-2 py-2 px-3 mb-3">
                    Harga biasa (di luar gelombang):
                    <strong>
                        @php $biayaBiasa = $category->registration_fee; @endphp
                        @if($biayaBiasa !== null)
                            Rp {{ number_format($biayaBiasa, 0, ',', '.') }}
                        @else
                            Gratis
                        @endif
                    </strong>
                    @if($category->gelombang->isEmpty())
                        (belum ada gelombang, sehingga pendaftar selalu dikenai angka ini).
                    @endif
                </div>

                @if($this->feeWavesByCategory->isEmpty())
                    <div class="text-center py-4">
                        <i class="ti ti-clock-dollar fs-10 text-muted d-block mb-2" aria-hidden="true"></i>
                        <p class="text-muted small mb-0">Belum ada gelombang. Semua pendaftar dikenai harga biasa.</p>
                    </div>
                @else
                    <div class="table-responsive mb-3">
                        <table class="table table-sm align-middle mb-0">
                            <thead class="table-light">
                                <tr>
                                    <th class="border-bottom-0"><h6 class="fw-semibold mb-0">Gelombang</h6></th>
                                    <th class="border-bottom-0"><h6 class="fw-semibold mb-0">Mulai</h6></th>
                                    <th class="border-bottom-0"><h6 class="fw-semibold mb-0">Sampai</h6></th>
                                    <th class="border-bottom-0"><h6 class="fw-semibold mb-0">Harga</h6></th>
                                    <th class="border-bottom-0 text-end"><h6 class="fw-semibold mb-0">Aksi</h6></th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($this->feeWavesByCategory as $wave)
                                    @php $berlaku = $wave->mencakup(now()); @endphp
                                    <tr class="{{ $berlaku ? 'table-success' : '' }}">
                                        <td class="fw-semibold">
                                            {{ $wave->name }}
                                            @if($berlaku)
                                                <span class="badge rounded-pill bg-success-subtle text-success d-inline-flex align-items-center gap-1 ms-1">
                                                    <span class="ev-status-dot" aria-hidden="true"></span> Berlaku sekarang
                                                </span>
                                            @endif
                                        </td>
                                        <td>{{ $wave->starts_on->translatedFormat('d M Y') }}</td>
                                        <td>{{ $wave->ends_on->translatedFormat('d M Y') }}</td>
                                        <td class="fw-semibold">Rp {{ number_format($wave->amount, 0, ',', '.') }}</td>
                                        <td class="text-end">
                                            <button type="button" class="btn btn-sm btn-outline-primary p-1 me-1" wire:click="editWave({{ $wave->id }})" title="Edit gelombang" aria-label="Edit gelombang {{ $wave->name }}">
                                                <i class="ti ti-edit fs-4"></i>
                                            </button>
                                            <button type="button" class="btn btn-sm btn-outline-danger p-1" wire:click="deleteWave({{ $wave->id }})"
                                                wire:confirm="Hapus gelombang {{ $wave->name }}? Tagihan pendaftar yang sudah masuk tidak ikut berubah." title="Hapus gelombang" aria-label="Hapus gelombang {{ $wave->name }}">
                                                <i class="ti ti-trash fs-4"></i>
                                            </button>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                @endif

                <div class="row g-2 align-items-end mt-2">
                    <div class="col-md-3">
                        <label for="wave-name" class="form-label fw-semibold">Nama Gelombang</label>
                        <input type="text" id="wave-name" class="form-control @error('waveName') is-invalid @enderror" wire:model="waveName" placeholder="Gelombang 1">
                        @error('waveName') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>
                    <div class="col-md-2">
                        <label for="wave-start" class="form-label fw-semibold">Mulai</label>
                        <input type="date" id="wave-start" class="form-control @error('waveStartsOn') is-invalid @enderror" wire:model="waveStartsOn">
                        @error('waveStartsOn') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>
                    <div class="col-md-2">
                        <label for="wave-end" class="form-label fw-semibold">Sampai</label>
                        <input type="date" id="wave-end" class="form-control @error('waveEndsOn') is-invalid @enderror" wire:model="waveEndsOn">
                        @error('waveEndsOn') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>
                    <div class="col-md-3">
                        <label for="wave-amount" class="form-label fw-semibold">Harga</label>
                        <div class="input-group">
                            <span class="input-group-text">Rp</span>
                            <input type="number" id="wave-amount" class="form-control @error('waveAmount') is-invalid @enderror" wire:model="waveAmount" placeholder="0" min="0" step="5000">
                            @error('waveAmount') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>
                    </div>
                    <div class="col-md-2">
                        <button type="button" class="btn btn-primary w-100" wire:click="saveWave" wire:loading.attr="disabled" wire:target="saveWave">
                            <span wire:loading.remove wire:target="saveWave">
                                <i class="ti ti-{{ $editingWaveId ? 'device-floppy' : 'plus' }} me-1"></i>
                                {{ $editingWaveId ? 'Simpan' : 'Tambah' }}
                            </span>
                            <span wire:loading wire:target="saveWave">
                                <span class="spinner-border spinner-border-sm me-1" role="status" aria-hidden="true"></span> Menyimpan...
                            </span>
                        </button>
                    </div>
                </div>

                <div class="form-text mt-2">
                    Kedua tanggal ikut dihitung: gelombang yang berakhir 31 Okt masih berlaku pada 31 Okt.
                    Gelombang berikutnya boleh mulai 1 Nov.
                </div>

                @if($editingWaveId)
                    <div class="mt-3">
                        <button type="button" class="btn btn-sm btn-light" wire:click="resetWaveForm">Batal edit</button>
                    </div>
                @endif
            </div>
        </div>

        {{-- Uang Muka (DP) --}}
        <div class="card w-100 mb-4">
            <div class="card-body p-4">
                <div class="mb-3">
                    <h5 class="card-title fw-semibold mb-1"><i class="ti ti-wallet me-1 text-primary"></i>Uang Muka (DP)</h5>
                    <p class="text-muted small mb-0">
                        Bila dinyalakan, portal pendaftar menawarkan pilihan <strong>bayar DP dulu</strong> atau
                        bayar penuh. DP yang diverifikasi panitia membuka pengisian data lebih awal, tetapi
                        <strong>tidak</strong> membuka tombol "Konfirmasi &amp; Kirim", karena finalisasi tetap menunggu
                        pelunasan atau Technical Meeting.
                    </p>
                </div>

                @if($category->punyaDp())
                    @php
                        $tagihanKini = $category->biayaPada();
                        $contohDp = $tagihanKini ? $category->nominalDp((float) $tagihanKini) : null;
                    @endphp
                    <div class="alert alert-success fs-2 py-2 mb-3 border-0 bg-success-subtle text-success">
                        <i class="ti ti-check me-1"></i> DP <strong>aktif</strong>:
                        @if($contohDp !== null && $tagihanKini)
                            Rp {{ number_format($contohDp, 0, ',', '.') }} dari tagihan
                            Rp {{ number_format($tagihanKini, 0, ',', '.') }}.
                        @else
                            nominal mengikuti tagihan tiap pendaftar.
                        @endif
                        @if($category->dp_days)
                            Pelunasan paling lambat <strong>{{ $category->dp_days }} hari</strong> setelah DP diterima.
                        @else
                            Tanpa tenggat pelunasan.
                        @endif
                    </div>
                @else
                    <div class="bg-body-tertiary border rounded fs-2 py-2 px-3 mb-3 text-muted">
                        <i class="ti ti-info-circle me-1"></i> DP belum aktif, semua pendaftar membayar penuh.
                    </div>
                @endif

                <div class="form-check form-switch mb-3">
                    <input class="form-check-input" type="checkbox" id="dpAktif" wire:model.live="dpAktif">
                    <label class="form-check-label fw-semibold" for="dpAktif">Tawarkan pembayaran DP</label>
                </div>

                @if($dpAktif)
                    <div class="row g-2 align-items-end">
                        <div class="col-md-3">
                            <label for="dp-mode" class="form-label fw-semibold">Cara menentukan DP</label>
                            <select id="dp-mode" class="form-select" wire:model.live="dpMode">
                                <option value="nominal">Nominal tetap (Rp)</option>
                                <option value="persen">Persentase tagihan</option>
                            </select>
                        </div>
                        @if($dpMode === 'nominal')
                            <div class="col-md-3">
                                <label for="dp-amount" class="form-label fw-semibold">Nominal DP</label>
                                <div class="input-group">
                                    <span class="input-group-text">Rp</span>
                                    <input type="number" id="dp-amount" class="form-control @error('dpAmount') is-invalid @enderror" wire:model="dpAmount" min="0" step="5000" placeholder="0">
                                    @error('dpAmount') <div class="invalid-feedback">{{ $message }}</div> @enderror
                                </div>
                            </div>
                        @else
                            <div class="col-md-3">
                                <label for="dp-percent" class="form-label fw-semibold">Persentase DP</label>
                                <div class="input-group">
                                    <input type="number" id="dp-percent" class="form-control @error('dpPercent') is-invalid @enderror" wire:model="dpPercent" min="1" max="99" placeholder="30">
                                    <span class="input-group-text">%</span>
                                    @error('dpPercent') <div class="invalid-feedback">{{ $message }}</div> @enderror
                                </div>
                            </div>
                        @endif
                        <div class="col-md-3">
                            <label for="dp-days" class="form-label fw-semibold">Tenggat pelunasan</label>
                            <div class="input-group">
                                <input type="number" id="dp-days" class="form-control @error('dpDays') is-invalid @enderror" wire:model="dpDays" min="1" max="365" placeholder="14">
                                <span class="input-group-text">hari</span>
                                @error('dpDays') <div class="invalid-feedback">{{ $message }}</div> @enderror
                            </div>
                            <div class="form-text">Kosongkan bila tidak ada tenggat.</div>
                        </div>
                        <div class="col-md-3">
                            <button type="button" class="btn btn-primary w-100" wire:click="simpanDp" wire:loading.attr="disabled" wire:target="simpanDp">
                                <span wire:loading.remove wire:target="simpanDp">
                                    <i class="ti ti-device-floppy me-1"></i> Simpan DP
                                </span>
                                <span wire:loading wire:target="simpanDp">
                                    <span class="spinner-border spinner-border-sm me-1" role="status" aria-hidden="true"></span> Menyimpan...
                                </span>
                            </button>
                        </div>
                    </div>
                @else
                    <button type="button" class="btn btn-sm btn-light" wire:click="simpanDp" wire:loading.attr="disabled" wire:target="simpanDp">
                        <span wire:loading.remove wire:target="simpanDp">
                            <i class="ti ti-device-floppy me-1"></i> Simpan (DP tetap mati)
                        </span>
                        <span wire:loading wire:target="simpanDp">
                            <span class="spinner-border spinner-border-sm me-1" role="status" aria-hidden="true"></span> Menyimpan...
                        </span>
                    </button>
                @endif

                <div class="form-text mt-2">
                    Mematikan DP tidak membatalkan DP yang sudah dibayar: uang yang sudah masuk tetap tercatat
                    dan sisa tagihannya tetap ditagih. Yang berubah hanya penawaran untuk pendaftar berikutnya.
                </div>
            </div>
        </div>
    @endif

    {{-- Modal Loloskan Top-N --}}
    @if($qualifyRoundId && $this->qualifyPreview['round'])
        <div class="modal fade show d-block" tabindex="-1" style="background-color: rgba(0,0,0,.5); z-index:1060;">
            <div class="modal-dialog modal-lg modal-dialog-centered modal-dialog-scrollable">
                <div class="modal-content">
                    <div class="modal-header border-bottom">
                        <h5 class="modal-title fw-semibold">
                            Loloskan ke Babak {{ $this->qualifyPreview['round']->name }}
                        </h5>
                        <button type="button" class="btn-close" wire:click="closeQualifyPanel" aria-label="Tutup"></button>
                    </div>
                    <div class="modal-body p-4">
                        <p class="text-muted small">
                            Ambil N terbaik tiap grup dari nilai babak penyisihan. Daftar masih bisa diubah manual
                            dengan mencentang ulang sebelum disimpan.
                        </p>

                        <div class="row g-2 align-items-end mb-3">
                            <div class="col-md-4">
                                <label for="qualify-top-n" class="form-label fw-semibold">Ambil N terbaik per grup</label>
                                <input type="number" id="qualify-top-n" class="form-control" wire:model="qualifyTopN" min="1">
                            </div>
                            <div class="col-md-auto">
                                <button type="button" class="btn btn-outline-primary" wire:click="terapkanTopN">
                                    <i class="ti ti-refresh me-1"></i> Terapkan
                                </button>
                            </div>
                        </div>

                        @foreach($this->qualifyPreview['groups'] as $bucket)
                            <div class="mb-3">
                                <div class="d-flex justify-content-between align-items-center mb-1">
                                    <h6 class="fw-semibold mb-0">
                                        {{ $bucket['group']?->name ?? 'Belum bergrup' }}
                                        <span class="text-muted fw-normal fs-2">({{ count($bucket['rows']) }} peserta)</span>
                                    </h6>
                                    <button type="button" class="btn btn-sm btn-link py-0 px-1 fs-2 text-decoration-none"
                                        wire:click="toggleQualifyGroup({{ $bucket['group']?->id ?? '' }})">
                                        centang / lepas semua
                                    </button>
                                </div>
                                <div class="bg-body-tertiary p-2 rounded border">
                                    @foreach($bucket['rows'] as $row)
                                        @php
                                            $rowId = $row['registration']->id;
                                            $sudahFinalis = in_array((int) $rowId, $this->qualifyPreview['sudahFinalis'], true);
                                        @endphp
                                        <div class="d-flex align-items-center gap-2 py-1">
                                            <input class="form-check-input mt-0" type="checkbox"
                                                wire:model="qualifySelection.{{ $rowId }}"
                                                wire:click.prevent="toggleQualifySelection({{ $rowId }})"
                                                id="q_{{ $rowId }}">
                                            <label class="form-check-label flex-grow-1" for="q_{{ $rowId }}">
                                                <span class="badge bg-secondary-subtle text-secondary">#{{ $row['rank'] }}</span>
                                                {{ $row['registration']->display_name }}
                                                <span class="text-muted fs-2">(nilai {{ $row['final_total'] ?? $row['total'] }})</span>
                                                @if($sudahFinalis)
                                                    <span class="badge bg-success-subtle text-success">sudah finalis</span>
                                                @endif
                                            </label>
                                        </div>
                                    @endforeach
                                </div>
                            </div>
                        @endforeach

                        @if(empty($this->qualifyPreview['groups']))
                            <p class="text-muted fs-2 mb-0"><i>Belum ada peserta yang punya nilai pada babak penyisihan.</i></p>
                        @endif
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-light" wire:click="closeQualifyPanel">Batal</button>
                        <button type="button" class="btn btn-primary" wire:click="saveQualify" wire:loading.attr="disabled" wire:target="saveQualify">
                            <span wire:loading.remove wire:target="saveQualify">
                                <i class="ti ti-arrow-up me-1"></i> Loloskan
                            </span>
                            <span wire:loading wire:target="saveQualify">
                                <span class="spinner-border spinner-border-sm me-1" role="status" aria-hidden="true"></span> Menyimpan...
                            </span>
                        </button>
                    </div>
                </div>
            </div>
        </div>
    @endif
</div>
