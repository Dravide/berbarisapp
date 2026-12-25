@php
    $dp1Label = $eventner->dpPosLabel('dp1');
    $dp1Icon = $eventner->dpPosIcon('dp1');
    $dp1Desc = $eventner->dpPosDescription('dp1');

    $dp2Label = $eventner->dpPosLabel('dp2');
    $dp2Icon = $eventner->dpPosIcon('dp2');
    $dp2Desc = $eventner->dpPosDescription('dp2');
@endphp

<div>
    {{-- Page Header --}}
    <div class="card bg-info-subtle shadow-none position-relative overflow-hidden mb-4">
        <div class="card-body px-4 py-3">
            <div class="row align-items-center">
                <div class="col-9">
                    <h4 class="fw-semibold mb-8">Pos DP 1, DP 2 &amp; Layar MC</h4>
                    <nav aria-label="breadcrumb">
                        <ol class="breadcrumb mb-1">
                            <li class="breadcrumb-item">
                                <a class="text-muted text-decoration-none" href="{{ route('dashboard') }}">Home</a>
                            </li>
                            <li class="breadcrumb-item active" aria-current="page">Pos DP &amp; Layar MC</li>
                        </ol>
                    </nav>
                    <p class="mb-0 text-muted fs-2">
                        Pantau {{ strtolower($dp1Label) }} di DP 1, {{ strtolower($dp2Label) }} di DP 2, serta antrean Layar MC (Danton &amp; Pelatih) secara real-time.
                    </p>
                </div>
                <div class="col-3 text-end">
                    <button type="button" wire:click="resetDpToken" wire:confirm="Reset Magic Link DP 1, DP 2, dan Layar MC?" class="btn btn-outline-danger btn-sm">
                        <i class="ti ti-refresh me-1"></i> Reset Token DP
                    </button>
                </div>
            </div>
        </div>
    </div>

    {{-- Pengaturan Urutan Peran Pos DP (Per Event) --}}
    <div class="card w-100 mb-4">
        <div class="card-body p-4">
            <div class="d-flex flex-wrap align-items-center justify-content-between gap-3">
                <div>
                    <h5 class="card-title fw-semibold mb-1">Urutan Pos DP Event Ini</h5>
                    <p class="text-muted small mb-0">
                        Sesuaikan peran DP 1 dan DP 2 mengikuti alur lapangan event Anda. Data foto dan absensi yang sudah masuk tetap aman saat ditukar.
                    </p>
                </div>
                <div class="d-flex flex-wrap gap-2" role="group" aria-label="Pilih urutan peran pos DP">
                    <button type="button"
                        wire:click="setDp1Role('absen')"
                        wire:loading.attr="disabled"
                        class="btn btn-sm {{ $dp1Role === 'absen' ? 'btn-primary' : 'btn-outline-secondary' }}">
                        <i class="ti ti-user-check me-1"></i> DP 1: Absen Siswa &rarr; DP 2: Foto Pasukan
                    </button>
                    <button type="button"
                        wire:click="setDp1Role('foto')"
                        wire:loading.attr="disabled"
                        class="btn btn-sm {{ $dp1Role === 'foto' ? 'btn-primary' : 'btn-outline-secondary' }}">
                        <i class="ti ti-camera me-1"></i> DP 1: Foto Pasukan &rarr; DP 2: Absen Siswa
                    </button>
                </div>
            </div>
        </div>
    </div>

    {{-- Magic Links DP 1, DP 2 & Layar MC --}}
    <div class="row g-3 mb-4">
        <div class="col-md-4">
            <div class="card w-100 h-100 mb-0">
                <div class="card-body p-4 d-flex flex-column">
                    <h5 class="card-title fw-semibold text-primary mb-1">
                        <i class="ti {{ $dp1Icon }} me-1"></i> Petugas DP 1 ({{ $dp1Label }})
                    </h5>
                    <p class="text-muted small mb-2">{{ $dp1Desc }}</p>
                    <code class="d-block text-truncate small mb-3 mt-auto">{{ $dp1Url }}</code>
                    <div class="d-flex gap-2">
                        <button type="button" class="btn btn-sm btn-outline-secondary" onclick="navigator.clipboard.writeText('{{ $dp1Url }}'); this.innerHTML='<i class=\'ti ti-check me-1\'></i>Tersalin!'">
                            <i class="ti ti-copy me-1"></i> Salin DP 1
                        </button>
                        <a href="{{ $dp1Url }}" target="_blank" rel="noopener" class="btn btn-sm btn-primary">
                            <i class="ti ti-external-link me-1"></i> Buka
                        </a>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card w-100 h-100 mb-0">
                <div class="card-body p-4 d-flex flex-column">
                    <h5 class="card-title fw-semibold text-success mb-1">
                        <i class="ti {{ $dp2Icon }} me-1"></i> Petugas DP 2 ({{ $dp2Label }})
                    </h5>
                    <p class="text-muted small mb-2">{{ $dp2Desc }}</p>
                    <code class="d-block text-truncate small mb-3 mt-auto">{{ $dp2Url }}</code>
                    <div class="d-flex gap-2">
                        <button type="button" class="btn btn-sm btn-outline-secondary" onclick="navigator.clipboard.writeText('{{ $dp2Url }}'); this.innerHTML='<i class=\'ti ti-check me-1\'></i>Tersalin!'">
                            <i class="ti ti-copy me-1"></i> Salin DP 2
                        </button>
                        <a href="{{ $dp2Url }}" target="_blank" rel="noopener" class="btn btn-sm btn-success">
                            <i class="ti ti-external-link me-1"></i> Buka
                        </a>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card w-100 h-100 mb-0">
                <div class="card-body p-4 d-flex flex-column">
                    <h5 class="card-title fw-semibold text-info mb-1">
                        <i class="ti ti-microphone-2 me-1"></i> Layar MC (Antrean Tampil)
                    </h5>
                    <p class="text-muted small mb-2">
                        Data peserta masuk DP 1 &amp; DP 2 lengkap dengan nama Danton &amp; Pelatih untuk pemanggilan MC.
                    </p>
                    <code class="d-block text-truncate small mb-3 mt-auto">{{ $mcUrl }}</code>
                    <div class="d-flex gap-2">
                        <button type="button" class="btn btn-sm btn-outline-secondary" onclick="navigator.clipboard.writeText('{{ $mcUrl }}'); this.innerHTML='<i class=\'ti ti-check me-1\'></i>Tersalin!'">
                            <i class="ti ti-copy me-1"></i> Salin Link MC
                        </button>
                        <a href="{{ $mcUrl }}" target="_blank" rel="noopener" class="btn btn-sm btn-info text-white">
                            <i class="ti ti-external-link me-1"></i> Buka
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- Filter & Rekap Tabel --}}
    <div class="card w-100 mb-4" wire:poll.8s>
        <div class="card-body p-4">
            <div class="d-flex flex-wrap justify-content-between align-items-center gap-3 mb-4">
                <div>
                    <h5 class="card-title fw-semibold mb-1">Rekap Absensi &amp; Foto Pos DP</h5>
                    <p class="text-muted small mb-0">Data diperbarui otomatis setiap 8 detik.</p>
                </div>
                <div class="d-flex flex-wrap gap-2">
                    <select wire:model.live="activeCategoryId" class="form-select form-select-sm" style="max-width: 280px;" aria-label="Filter kategori">
                        <option value="">Semua Kategori</option>
                        @foreach($categories as $cat)
                            <option value="{{ $cat->id }}">{{ $cat->parent ? $cat->parent->name . ' - ' : '' }}{{ $cat->name }}</option>
                        @endforeach
                    </select>
                    <input type="text" wire:model.live.debounce.250ms="search" class="form-control form-control-sm" placeholder="Cari sekolah / urutan..." style="max-width: 240px;" aria-label="Cari sekolah atau urutan">
                </div>
            </div>

            <div class="table-responsive">
                <table class="table align-middle mb-0">
                    <thead class="table-light">
                        <tr>
                            <th class="border-bottom-0" width="70px"><h6 class="fw-semibold mb-0">Urut</h6></th>
                            <th class="border-bottom-0"><h6 class="fw-semibold mb-0">Sekolah / Pasukan</h6></th>
                            <th class="border-bottom-0"><h6 class="fw-semibold mb-0">DP 1 ({{ $dp1Label }})</h6></th>
                            <th class="border-bottom-0"><h6 class="fw-semibold mb-0">DP 2 ({{ $dp2Label }})</h6></th>
                            <th class="border-bottom-0"><h6 class="fw-semibold mb-0">Catatan</h6></th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($registrations as $reg)
                            @php
                                $hadir = $reg->participants->where('dp2_status', 'hadir')->count() + ($reg->dp2_danton_status === 'hadir' ? 1 : 0);
                                $cad = $reg->participants->where('dp2_status', 'cadangan')->count();
                                $total = $reg->participants->count() + 1;

                                $fotoPosLabel = $eventner->dpPosNumberForRole('foto');
                                $absenPosLabel = $eventner->dpPosNumberForRole('absen');
                            @endphp
                            <tr wire:key="dp-row-{{ $reg->id }}">
                                <td class="font-monospace fw-semibold">
                                    {{ $reg->urutan_tampil ? '#' . str_pad($reg->urutan_tampil, 2, '0', STR_PAD_LEFT) : '-' }}
                                </td>
                                <td>
                                    <div class="fw-semibold">{{ $reg->display_name }}</div>
                                    <div class="text-muted small">{{ $reg->competitionCategory?->full_name }}</div>
                                    @if($reg->danton_nama || $reg->nama_pelatih)
                                        <div class="text-muted small">
                                            @if($reg->danton_nama)<span>Danton: <strong>{{ $reg->danton_nama }}</strong></span>@endif
                                            @if($reg->danton_nama && $reg->nama_pelatih) &middot; @endif
                                            @if($reg->nama_pelatih)<span>Pelatih: <strong>{{ $reg->nama_pelatih }}</strong></span>@endif
                                        </div>
                                    @endif
                                </td>

                                {{-- Kolom DP 1 --}}
                                <td>
                                    @if($dp1Role === 'absen')
                                        @if($reg->dp2_at)
                                            <span class="badge bg-success-subtle text-success fw-semibold">
                                                <i class="ti ti-check me-1"></i>{{ $hadir }}/{{ $total }} Hadir @if($cad > 0)({{ $cad }} Cad)@endif &middot; {{ $reg->dp2_at->format('H:i') }}
                                            </span>
                                        @else
                                            <span class="badge bg-secondary-subtle text-secondary">Belum DP 1</span>
                                        @endif
                                    @else
                                        @if($reg->dp1_at && $reg->dp1_photo_path)
                                            <button type="button"
                                                    wire:click="openPhoto('{{ asset('storage/' . $reg->dp1_photo_path) }}', 'DP 1 - {{ addslashes($reg->display_name) }}')"
                                                    class="btn btn-sm btn-outline-primary d-inline-flex align-items-center gap-2 py-1 px-2">
                                                <img src="{{ asset('storage/' . $reg->dp1_photo_path) }}" class="rounded" style="width: 28px; height: 28px; object-fit: cover;" alt="">
                                                <span>Lihat Foto ({{ $reg->dp1_at->format('H:i') }})</span>
                                            </button>
                                        @else
                                            <span class="badge bg-secondary-subtle text-secondary">Belum DP 1</span>
                                        @endif
                                    @endif
                                </td>

                                {{-- Kolom DP 2 --}}
                                <td>
                                    @if($dp2Role === 'foto')
                                        @if($reg->dp1_at && $reg->dp1_photo_path)
                                            <button type="button"
                                                    wire:click="openPhoto('{{ asset('storage/' . $reg->dp1_photo_path) }}', 'DP 2 - {{ addslashes($reg->display_name) }}')"
                                                    class="btn btn-sm btn-outline-primary d-inline-flex align-items-center gap-2 py-1 px-2">
                                                <img src="{{ asset('storage/' . $reg->dp1_photo_path) }}" class="rounded" style="width: 28px; height: 28px; object-fit: cover;" alt="">
                                                <span>Lihat Foto ({{ $reg->dp1_at->format('H:i') }})</span>
                                            </button>
                                        @else
                                            <span class="badge bg-secondary-subtle text-secondary">Menunggu DP 2</span>
                                        @endif
                                    @else
                                        @if($reg->dp2_at)
                                            <span class="badge bg-success-subtle text-success fw-semibold">
                                                <i class="ti ti-check me-1"></i>{{ $hadir }}/{{ $total }} Hadir @if($cad > 0)({{ $cad }} Cad)@endif &middot; {{ $reg->dp2_at->format('H:i') }}
                                            </span>
                                        @else
                                            <span class="badge bg-secondary-subtle text-secondary">Menunggu DP 2</span>
                                        @endif
                                    @endif
                                </td>

                                <td class="small text-muted">
                                    @if($reg->dp2_notes)<div><strong>{{ $absenPosLabel }}:</strong> {{ $reg->dp2_notes }}</div>@endif
                                    @if($reg->dp1_notes)<div><strong>{{ $fotoPosLabel }}:</strong> {{ $reg->dp1_notes }}</div>@endif
                                    @if(!$reg->dp1_notes && !$reg->dp2_notes)-@endif
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="text-center py-5">
                                    <i class="ti ti-camera-off fs-10 text-muted d-block mb-3"></i>
                                    <h5 class="fw-semibold text-muted">Belum Ada Data Peserta</h5>
                                    <p class="text-muted mb-0">Data {{ strtolower($dp1Label) }} (DP 1) dan {{ strtolower($dp2Label) }} (DP 2) akan tampil di sini.</p>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    @if($previewPhotoUrl)
        <div class="modal fade show d-block" tabindex="-1" style="background: rgba(0,0,0,0.65);" wire:click="closePhoto">
            <div class="modal-dialog modal-dialog-centered modal-lg" wire:click.stop>
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title fw-semibold">{{ $previewPhotoTitle }}</h5>
                        <button type="button" class="btn-close" wire:click="closePhoto" aria-label="Tutup"></button>
                    </div>
                    <div class="modal-body text-center bg-body-tertiary">
                        <img src="{{ $previewPhotoUrl }}" class="img-fluid rounded" style="max-height: 70vh;" alt="">
                    </div>
                </div>
            </div>
        </div>
    @endif
</div>
