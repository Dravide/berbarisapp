<div>
    {{-- Page Header --}}
    <div class="card bg-info-subtle shadow-none position-relative overflow-hidden mb-4">
        <div class="card-body px-4 py-3">
            <div class="row align-items-center">
                <div class="col-9">
                    <h4 class="fw-semibold mb-8">Daftar Ulang</h4>
                    <nav aria-label="breadcrumb">
                        <ol class="breadcrumb mb-1">
                            <li class="breadcrumb-item">
                                <a class="text-muted text-decoration-none" href="{{ route('dashboard') }}">Home</a>
                            </li>
                            <li class="breadcrumb-item active" aria-current="page">Daftar Ulang</li>
                        </ol>
                    </nav>
                    <p class="mb-0 text-muted fs-2">
                        Meja pendaftaran ulang: tandai kehadiran, tetapkan grup, seri penilaian, dan nomor undian
                        dalam satu layar.
                    </p>
                </div>
                <div class="col-3 text-end">
                    <a href="{{ route('eventner.daftar-ulang.scan') }}" class="btn btn-primary btn-sm">
                        <i class="ti ti-qrcode me-1"></i> Scan QR
                    </a>
                </div>
            </div>
        </div>
    </div>

    {{-- Magic Link Petugas Daftar Ulang (Tanpa Login) --}}
    @if($scanMagicUrl)
    <div class="card w-100 mb-4">
        <div class="card-body p-4 d-flex flex-wrap align-items-center justify-content-between gap-3">
            <div class="min-w-0 flex-grow-1">
                <h5 class="card-title fw-semibold mb-1">
                    <i class="ti ti-link text-primary me-1"></i> Magic Link Scan Petugas (Tanpa Login)
                </h5>
                <div class="text-muted small text-truncate">
                    <code class="text-primary">{{ $scanMagicUrl }}</code>
                </div>
            </div>
            <div class="d-flex align-items-center gap-2 flex-shrink-0">
                <button type="button"
                        class="btn btn-outline-secondary btn-sm"
                        onclick="navigator.clipboard.writeText('{{ $scanMagicUrl }}'); this.innerHTML='<i class=\'ti ti-check me-1\'></i> Tersalin!';">
                    <i class="ti ti-copy me-1"></i> Salin Link
                </button>
                <a href="{{ $scanMagicUrl }}" target="_blank" class="btn btn-outline-primary btn-sm">
                    <i class="ti ti-external-link me-1"></i> Buka
                </a>
                <button type="button"
                        wire:click="resetScanToken"
                        wire:confirm="Reset link? Link scan yang lama tidak akan bisa dipakai lagi."
                        class="btn btn-outline-danger btn-sm">
                    <i class="ti ti-refresh me-1"></i> Reset
                </button>
            </div>
        </div>
    </div>
    @endif

    {{-- Saringan meja: tingkat, cari sekolah, sisa antrean --}}
    <div class="card w-100 mb-4">
        <div class="card-body p-4">
            <div class="row align-items-end g-3">
                <div class="col-md-4">
                    <label for="daftarUlangCategory" class="form-label fw-semibold">Tingkat Lomba</label>
                    <select id="daftarUlangCategory" class="form-select" wire:model.live="activeTab">
                        @foreach($categories as $cat)
                            @php $tabLabel = !empty($cat['parent']) ? $cat['parent']['name'] . ' - ' . $cat['name'] : $cat['name']; @endphp
                            <option value="{{ $cat['id'] }}">{{ $tabLabel }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-5">
                    <label for="daftarUlangSearch" class="form-label fw-semibold">Cari Sekolah</label>
                    <div class="input-group">
                        <span class="input-group-text"><i class="ti ti-search"></i></span>
                        <input type="text" id="daftarUlangSearch" class="form-control" placeholder="Ketik nama sekolah..."
                            wire:model.live.debounce.300ms="search">
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="bg-body-tertiary border rounded p-2 text-center">
                        <div class="text-muted fs-2">Belum hadir</div>
                        <div class="fs-5 fw-semibold {{ $this->belumHadir > 0 ? 'text-danger' : 'text-success' }}">
                            {{ $this->belumHadir }}
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- Seri belum dibuat sama sekali: kolom Seri akan kosong semua, dan itu
         terbaca sebagai kerusakan. Katakan apa yang kurang. --}}
    @if($this->series->isEmpty())
        <div class="alert alert-warning py-2 fs-2 border-0 bg-warning-subtle text-warning">
            <i class="ti ti-alert-triangle me-1"></i>
            Tingkat ini belum punya seri. Buat dulu di halaman
            <a href="{{ route('eventner.competition-categories.index') }}" class="fw-semibold">Kategori Lomba</a>
            supaya lembar nilainya bisa ditentukan.
        </div>
    @endif

    <div class="card w-100 mb-4">
        <div class="card-header bg-primary text-white d-flex justify-content-between align-items-center">
            <h5 class="card-title fw-semibold mb-0 text-white">
                <i class="ti ti-clipboard-check me-2"></i> Peserta
            </h5>
            <span class="fs-2">{{ $this->participants->count() }} sekolah tampil</span>
        </div>
        <div class="card-body p-4">
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-3">
                    <thead class="table-light">
                        <tr>
                            <th class="border-bottom-0"><h6 class="fw-semibold mb-0">Sekolah</h6></th>
                            <th class="border-bottom-0 text-center" style="width: 90px;"><h6 class="fw-semibold mb-0">Hadir</h6></th>
                            <th class="border-bottom-0" style="width: 190px;"><h6 class="fw-semibold mb-0">Grup</h6></th>
                            <th class="border-bottom-0" style="width: 190px;"><h6 class="fw-semibold mb-0">Seri</h6></th>
                            <th class="border-bottom-0" style="width: 120px;"><h6 class="fw-semibold mb-0">Undian</h6></th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($this->participants as $peserta)
                            <tr class="{{ $peserta->daftar_ulang_at ? '' : 'table-warning' }}">
                                <td>
                                    <div class="fw-semibold">{{ $peserta->nama_sekolah }}</div>
                                    <div class="text-muted fs-2">
                                        @if($peserta->label_pasukan)
                                            Pasukan {{ $peserta->label_pasukan }}
                                        @endif
                                        @if($peserta->daftar_ulang_at)
                                            &middot; daftar ulang {{ $peserta->daftar_ulang_at->format('H:i') }}
                                        @endif
                                    </div>
                                </td>
                                <td class="text-center">
                                    <button type="button"
                                        class="btn btn-sm {{ $peserta->daftar_ulang_at ? 'btn-success' : 'btn-outline-secondary' }}"
                                        wire:click="toggleHadir({{ $peserta->id }})"
                                        title="{{ $peserta->daftar_ulang_at ? 'Batalkan tanda hadir' : 'Tandai sudah daftar ulang' }}"
                                        aria-label="{{ $peserta->daftar_ulang_at ? 'Batalkan tanda hadir' : 'Tandai sudah daftar ulang' }}">
                                        <i class="ti ti-{{ $peserta->daftar_ulang_at ? 'check' : 'clock' }}"></i>
                                    </button>
                                </td>
                                <td>
                                    <select class="form-select form-select-sm" aria-label="Pilih grup"
                                        wire:change="setGroup({{ $peserta->id }}, $event.target.value)">
                                        <option value="">-- tanpa grup --</option>
                                        @foreach($this->groups as $group)
                                            <option value="{{ $group->id }}"
                                                @selected((string) $peserta->competition_group_id === (string) $group->id)>
                                                {{ $group->name }}
                                            </option>
                                        @endforeach
                                    </select>
                                </td>
                                <td>
                                    <select class="form-select form-select-sm" aria-label="Pilih seri"
                                        wire:change="setSeries({{ $peserta->id }}, $event.target.value)">
                                        <option value="">-- tanpa seri --</option>
                                        @foreach($this->series as $seri)
                                            <option value="{{ $seri->id }}"
                                                @selected((string) $peserta->competition_series_id === (string) $seri->id)>
                                                {{ $seri->name }}
                                            </option>
                                        @endforeach
                                    </select>
                                </td>
                                <td>
                                    <input type="number" min="1" class="form-control form-control-sm" aria-label="Nomor undian"
                                        value="{{ $peserta->urutan_tampil }}"
                                        wire:change="setUndian({{ $peserta->id }}, $event.target.value)"
                                        placeholder="-">
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="text-center py-5">
                                    <i class="ti ti-clipboard-off fs-10 text-muted d-block mb-3"></i>
                                    <h5 class="fw-semibold text-muted">Data Peserta Tidak Ditemukan</h5>
                                    <p class="text-muted mb-0">
                                        @if(trim($search) !== '')
                                            Tidak ada sekolah yang cocok dengan "{{ $search }}".
                                        @else
                                            Belum ada peserta pada tingkat ini.
                                        @endif
                                    </p>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <p class="text-muted fs-2 mb-0">
                Nomor undian hanya unik di dalam satu grup. Memindah grup mengosongkan nomor undiannya.
                Seri tidak bisa dipindah setelah ada nilai juri, hapus nilainya dulu di halaman Input Nilai.
            </p>
        </div>
    </div>
</div>
