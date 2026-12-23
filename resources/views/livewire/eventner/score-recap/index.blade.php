<div>
    {{-- Page Header (Template Standard) --}}
    <div class="card bg-info-subtle shadow-none position-relative overflow-hidden mb-4">
        <div class="card-body px-4 py-3">
            <div class="row align-items-center">
                <div class="col-9">
                    <h4 class="fw-semibold mb-8">Rekap Nilai</h4>
                    <nav aria-label="breadcrumb">
                        <ol class="breadcrumb">
                            <li class="breadcrumb-item"><a class="text-muted text-decoration-none" href="{{ route('dashboard') }}">Home</a></li>
                            <li class="breadcrumb-item" aria-current="page">{{ $eventner->nama_event }}</li>
                            <li class="breadcrumb-item active" aria-current="page">Rekap Nilai</li>
                        </ol>
                    </nav>
                </div>
                <div class="col-3 text-end mb-n5">
                    <img src="{{ asset('templates/assets/images/breadcrumb/ChatBc.png') }}" alt="" class="img-fluid mb-n4" style="max-height: 80px;" />
                </div>
            </div>
        </div>
    </div>

    {{-- Category Tabs --}}
    <div class="card w-100 mb-4">
        <div class="card-body p-4">
            <div class="d-flex justify-content-between align-items-center mb-4 flex-wrap gap-2">
                <div>
                    <h5 class="card-title fw-semibold mb-1">Rekapitulasi Nilai per Kategori</h5>
                    <p class="text-muted small mb-0">Ringkasan perolehan nilai dan peringkat peserta berdasarkan tingkat dan grup lomba.</p>
                </div>
                @if($selectedCategoryId)
                    <div class="d-flex gap-2 flex-wrap">
                        <a href="{{ route('eventner.score-recap.pdf', ['category_id' => $selectedCategoryId]) }}"
                           class="btn btn-sm btn-danger" target="_blank">
                            <i class="ti ti-file-type-pdf me-1"></i> Unduh Rekap Keseluruhan (PDF)
                        </a>
                    </div>
                @endif
            </div>

            {{-- Kategori Select --}}
            <div class="mb-4 d-flex gap-2 flex-wrap">
                <div class="input-group" style="max-width: 380px;">
                    <span class="input-group-text bg-primary text-white"><i class="ti ti-category"></i></span>
                    <select class="form-select" wire:model.live="selectedCategoryId" aria-label="Pilih kategori lomba">
                        @foreach($categories as $cat)
                            <option value="{{ $cat->id }}">{{ $cat->full_name }} ({{ $cat->registrations_count }})</option>
                        @endforeach
                    </select>
                </div>
                @if($groups->isNotEmpty())
                    <div class="input-group" style="max-width: 220px;">
                        <span class="input-group-text bg-warning-subtle text-warning"><i class="ti ti-users-group"></i></span>
                        <select class="form-select" wire:model.live="selectedGroupId" aria-label="Pilih grup">
                            <option value="">Seluruh Tingkat</option>
                            @foreach($groups as $group)
                                <option value="{{ $group->id }}">{{ $group->name }}</option>
                            @endforeach
                        </select>
                    </div>
                @endif
            </div>
            @error('selectedGroupId') <div class="alert alert-danger py-2 fs-2 border-0 bg-danger-subtle text-danger">{{ $message }}</div> @enderror

            @if($selectedCategory)
                @php
                    // Tingkat berbabak: $sections sudah satu bagian per babak,
                    // masing-masing memuat bagian per grup. Tingkat tanpa babak:
                    // $sections langsung daftar bagian grup. Dibungkus di sini
                    // supaya tampilan di bawah cuma punya satu bentuk.
                    $topSections = $hasRounds ? $sections : [['label' => null, 'groups' => $sections]];
                @endphp

                {{-- Table Content --}}
                @if($scoringData->isEmpty())
                    <div class="text-center py-5">
                        <i class="ti ti-clipboard-off fs-10 text-muted d-block mb-3"></i>
                        <h5 class="fw-semibold text-muted">Belum Ada Data</h5>
                        <p class="text-muted">Belum ada peserta atau penilaian pada kategori ini.</p>
                    </div>
                @else
                    @foreach($topSections as $top)
                        @if($top['label'] ?? null)
                            <h6 class="fw-semibold text-body mt-4 mb-3 d-flex align-items-center gap-2">
                                <span class="badge bg-{{ $top['badge'] ?? 'primary' }}-subtle text-{{ $top['badge'] ?? 'primary' }}">{{ $top['label'] }}</span>
                                <span class="text-muted fw-normal fs-3">{{ count($top['groups']) }} bagian</span>
                            </h6>
                        @endif

                        @if($top['tanpa_rubrik'] ?? false)
                            <div class="alert alert-warning border-0 bg-warning-subtle text-warning py-2 fs-2">
                                <i class="ti ti-alert-triangle me-1"></i>
                                {{ $top['label'] }} belum punya format penilaian, jadi kolom
                                nilainya kosong. Buat rubriknya di Format Penilaian.
                            </div>
                        @endif

                        @if(empty($top['groups']))
                            {{-- Babak yang belum punya peserta bernilai — mis. final
                                 yang belum diisi finalis. Judul tetap tampil supaya
                                 panitia tahu babaknya ada, tapi tabel kosong
                                 tanpa keterangan terbaca seperti halaman rusak. --}}
                            <p class="text-muted mb-0">
                                <i class="ti ti-info-circle me-1"></i>
                                {{ ($top['final'] ?? false)
                                    ? 'Belum ada peserta yang lolos ke babak ini.'
                                    : 'Belum ada peserta di babak ini.' }}
                            </p>
                        @endif

                        @foreach($top['groups'] as $section)
                            @if($section['show_label'] ?? false)
                                <h6 class="fw-semibold text-muted mt-3 mb-2">
                                    <i class="ti ti-users-group me-1"></i>{{ $section['label'] }}
                                </h6>
                            @endif

                            @if($section['asing'] ?? false)
                                <div class="alert alert-warning border-0 bg-warning-subtle text-warning py-2 fs-2">
                                    <i class="ti ti-alert-triangle me-1"></i>
                                    Peserta di bawah ini menunjuk grup yang bukan milik tingkat lomba ini
                                    karena grupnya mungkin sudah dihapus atau dibuat untuk tingkat lain.
                                    Perbaiki pembagian grupnya di halaman Peserta.
                                </div>
                            @endif

                            @if($section['tanpa_rubrik'] ?? false)
                                <div class="alert alert-warning border-0 bg-warning-subtle text-warning py-2 fs-2">
                                    <i class="ti ti-alert-triangle me-1"></i>
                                    {{ $section['label'] }} belum punya format penilaian, jadi kolom
                                    nilainya kosong. Buat rubriknya di Format Penilaian.
                                </div>
                            @endif

                            <div class="table-responsive">
                                <table class="table align-middle text-nowrap mb-0">
                                    <thead class="table-light">
                                        <tr>
                                            <th class="border-bottom-0"><h6 class="fw-semibold mb-0">Rank</h6></th>
                                            <th class="border-bottom-0"><h6 class="fw-semibold mb-0">Kontingen</h6></th>
                                            <th class="border-bottom-0"><h6 class="fw-semibold mb-0">Pelatih</h6></th>
                                            @foreach($section['assessmentCategories'] as $ac)
                                                {{-- Dua seri boleh memakai nama kategori yang sama persis,
                                                     jadi nama kolomnya perlu pembeda. --}}
                                                <th class="border-bottom-0 text-center"><h6 class="fw-semibold mb-0">{{ $ac->name }}@if($ac->competitionSeries)<span class="badge bg-info-subtle text-info fw-semibold fs-2 ms-1">{{ $ac->competitionSeries->name }}</span>@endif</h6></th>
                                            @endforeach
                                            <th class="border-bottom-0 text-center"><h6 class="fw-semibold mb-0">Total</h6></th>
                                            <th class="border-bottom-0 text-center"><h6 class="fw-semibold mb-0 text-danger">Pengurangan</h6></th>
                                            <th class="border-bottom-0 text-center"><h6 class="fw-semibold mb-0 text-body">Nilai Akhir</h6></th>
                                            <th class="border-bottom-0 text-center"><h6 class="fw-semibold mb-0">PDF</h6></th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @foreach($section['data'] as $data)
                                            <tr>
                                                <td class="text-center">
                                                    @if($data['rank'] === 1)
                                                        <span class="badge bg-warning-subtle text-warning fw-semibold">🥇 1</span>
                                                    @elseif($data['rank'] === 2)
                                                        <span class="badge bg-secondary-subtle text-secondary fw-semibold">🥈 2</span>
                                                    @elseif($data['rank'] === 3)
                                                        <span class="badge bg-success-subtle text-success fw-semibold">🥉 3</span>
                                                    @else
                                                        <span class="text-muted fw-semibold">{{ $data['rank'] }}</span>
                                                    @endif
                                                </td>
                                                <td>
                                                    <div class="d-flex align-items-center gap-2">
                                                        @if($data['participant']->logo_sekolah)
                                                            <img src="{{ asset('storage/' . $data['participant']->logo_sekolah) }}" class="rounded-circle border" width="36" height="36" style="object-fit:cover;" alt="">
                                                        @else
                                                            <div class="bg-primary rounded-circle d-flex align-items-center justify-content-center text-white" style="width:36px;height:36px;">
                                                                <i class="ti ti-school fs-5"></i>
                                                            </div>
                                                        @endif
                                                        <h6 class="fw-semibold mb-0">{{ $data['participant']->display_name }}</h6>
                                                        {{-- Seri penentu lembar nilainya. Satu tabel grup boleh
                                                             memuat beberapa seri, jadi dua kolom rubrik bisa
                                                             bernama sama ("PBB"); lencana ini yang membedakan. --}}
                                                        @if($data['participant']->competitionSeries)
                                                            <span class="badge bg-info-subtle text-info fw-semibold">{{ $data['participant']->competitionSeries->name }}</span>
                                                        @endif
                                                    </div>
                                                </td>
                                                <td><span class="text-muted">{{ $data['participant']->nama_pelatih }}</span></td>
                                                @foreach($section['assessmentCategories'] as $ac)
                                                    @php
                                                        $catScore = $data['categoryTotals'][$ac->id] ?? 0;
                                                        $catDed = $data['categoryDeductions'][$ac->id] ?? 0;
                                                        $catFinal = $catScore + $catDed;
                                                    @endphp
                                                    <td class="text-center">
                                                        <span class="fw-semibold {{ $catFinal > 0 ? '' : 'text-muted' }}">{{ \App\Support\ScoreOptions::format($catFinal) }}</span>
                                                        @if($catDed < 0)
                                                            <div class="text-danger fs-3" title="Pengurangan kategori ini">({{ \App\Support\ScoreOptions::format($catDed) }})</div>
                                                        @endif
                                                    </td>
                                                @endforeach
                                                <td class="text-center">
                                                    <span class="badge bg-primary-subtle text-primary fw-semibold fs-3 px-3">{{ \App\Support\ScoreOptions::format((float) $data['grandTotal']) }}</span>
                                                </td>
                                                <td class="text-center">
                                                    @if($data['totalDeduction'] < 0)
                                                        <span class="badge bg-danger-subtle text-danger fw-semibold fs-3 px-3">{{ \App\Support\ScoreOptions::format((float) $data['totalDeduction']) }}</span>
                                                    @else
                                                        <span class="text-muted">0</span>
                                                    @endif
                                                </td>
                                                <td class="text-center">
                                                    <span class="badge {{ $data['finalScore'] >= $data['grandTotal'] ? 'bg-primary-subtle text-primary' : 'bg-secondary-subtle text-body' }} fw-semibold fs-3 px-3">{{ \App\Support\ScoreOptions::format((float) $data['finalScore']) }}</span>
                                                </td>
                                                <td class="text-center">
                                                    <a href="{{ route('eventner.scoring.pdf-participant', array_filter(['registration_id' => $data['participant']->id, 'round_id' => $section['round_id'] ?? null])) }}"
                                                       class="btn btn-sm btn-outline-danger p-1" target="_blank" title="Download PDF" aria-label="Download PDF {{ $data['participant']->display_name }}">
                                                        <i class="ti ti-file-type-pdf fs-4"></i>
                                                    </a>
                                                </td>
                                            </tr>
                                        @endforeach
                                    </tbody>
                                </table>
                            </div>
                        @endforeach
                    @endforeach

                    {{-- Summary Stats — seluruh tabel di atas.
                         Sengaja tidak dipecah per bagian: angka per bagian sudah
                         terbaca dari kolom Nilai Akhir tiap tabel. --}}
                    <div class="row g-3 mt-4">
                        <div class="col-md-3">
                            <div class="card mb-0 bg-success-subtle border-0">
                                <div class="card-body p-3 text-center">
                                    <p class="text-muted small mb-1 fw-semibold">Nilai Tertinggi</p>
                                    <h3 class="fw-semibold text-success mb-0">{{ \App\Support\ScoreOptions::format((float) $scoringData->max('finalScore')) }}</h3>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="card mb-0 bg-danger-subtle border-0">
                                <div class="card-body p-3 text-center">
                                    <p class="text-muted small mb-1 fw-semibold">Nilai Terendah</p>
                                    <h3 class="fw-semibold text-danger mb-0">{{ \App\Support\ScoreOptions::format((float) $scoringData->min('finalScore')) }}</h3>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="card mb-0 bg-primary-subtle border-0">
                                <div class="card-body p-3 text-center">
                                    <p class="text-muted small mb-1 fw-semibold">Rata-rata</p>
                                    <h3 class="fw-semibold text-primary mb-0">{{ round($scoringData->avg('finalScore'), 1) }}</h3>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="card mb-0 bg-info-subtle border-0">
                                <div class="card-body p-3 text-center">
                                    <p class="text-muted small mb-1 fw-semibold">Total Peserta</p>
                                    {{-- Dihitung unik: sekolah yang lolos tampil di tabel
                                         penyisihan DAN final, tapi tetap satu peserta. --}}
                                    <h3 class="fw-semibold text-info mb-0">{{ $scoringData->pluck('participant.id')->unique()->count() }}</h3>
                                </div>
                            </div>
                        </div>
                    </div>
                @endif
            @else
                <div class="text-center py-5">
                    <i class="ti ti-category fs-10 text-muted d-block mb-3"></i>
                    <h5 class="fw-semibold text-muted">Pilih Kategori</h5>
                    <p class="text-muted">Pilih kategori lomba di tab di atas untuk melihat rekap nilai.</p>
                </div>
            @endif
        </div>
    </div>
</div>
