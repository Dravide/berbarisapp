<div>
    {{-- Page Header --}}
    <div class="card bg-info-subtle shadow-none position-relative overflow-hidden mb-4">
        <div class="card-body px-4 py-3">
            <div class="row align-items-center">
                <div class="col-9">
                    <h4 class="fw-semibold mb-8">Absensi &amp; Foto Pos DP 1 / DP 2</h4>
                    <nav aria-label="breadcrumb">
                        <ol class="breadcrumb mb-1">
                            <li class="breadcrumb-item">
                                <a class="text-muted text-decoration-none" href="{{ route('dashboard') }}">Home</a>
                            </li>
                            <li class="breadcrumb-item active" aria-current="page">Absensi Pos DP</li>
                        </ol>
                    </nav>
                    <p class="mb-0 text-muted fs-2">Pantau dokumentasi pasukan di DP 1 dan absensi wajah siswa di DP 2 secara real-time.</p>
                </div>
                <div class="col-3 text-end">
                    <button type="button" wire:click="resetDpToken" wire:confirm="Reset Magic Link DP 1 & DP 2?" class="btn btn-outline-danger btn-sm">
                        <i class="ti ti-refresh me-1"></i> Reset Token DP
                    </button>
                </div>
            </div>
        </div>
    </div>

    {{-- Magic Links DP 1 & DP 2 --}}
    <div class="row g-3 mb-4">
        <div class="col-md-6">
            <div class="card h-100 border">
                <div class="card-body p-3">
                    <div class="fw-semibold text-primary mb-1" style="font-size: 13px;">
                        <i class="ti ti-camera me-1"></i> Magic Link Petugas DP 1 (Foto Pasukan)
                    </div>
                    <code class="d-block text-truncate small mb-2">{{ $dp1Url }}</code>
                    <div class="d-flex gap-2">
                        <button type="button" class="btn btn-sm btn-outline-secondary" onclick="navigator.clipboard.writeText('{{ $dp1Url }}'); this.innerHTML='<i class=\'ti ti-check me-1\'></i>Tersalin!'">
                            <i class="ti ti-copy me-1"></i> Salin Link DP 1
                        </button>
                        <a href="{{ $dp1Url }}" target="_blank" class="btn btn-sm btn-primary">
                            <i class="ti ti-external-link me-1"></i> Buka
                        </a>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-6">
            <div class="card h-100 border">
                <div class="card-body p-3">
                    <div class="fw-semibold text-success mb-1" style="font-size: 13px;">
                        <i class="ti ti-user-check me-1"></i> Magic Link Petugas DP 2 (Absen Siswa)
                    </div>
                    <code class="d-block text-truncate small mb-2">{{ $dp2Url }}</code>
                    <div class="d-flex gap-2">
                        <button type="button" class="btn btn-sm btn-outline-secondary" onclick="navigator.clipboard.writeText('{{ $dp2Url }}'); this.innerHTML='<i class=\'ti ti-check me-1\'></i>Tersalin!'">
                            <i class="ti ti-copy me-1"></i> Salin Link DP 2
                        </button>
                        <a href="{{ $dp2Url }}" target="_blank" class="btn btn-sm btn-success">
                            <i class="ti ti-external-link me-1"></i> Buka
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- Filter & Rekap Tabel --}}
    <div class="card" wire:poll.8s>
        <div class="card-header bg-white d-flex flex-wrap justify-content-between align-items-center gap-2">
            <select wire:model.live="activeCategoryId" class="form-select form-select-sm" style="max-width: 280px;">
                <option value="">Semua Kategori</option>
                @foreach($categories as $cat)
                    <option value="{{ $cat->id }}">{{ $cat->parent ? $cat->parent->name . ' — ' : '' }}{{ $cat->name }}</option>
                @endforeach
            </select>
            <input type="text" wire:model.live.debounce.250ms="search" class="form-control form-control-sm" placeholder="Cari sekolah / urutan..." style="max-width: 240px;">
        </div>
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table align-middle mb-0">
                    <thead class="table-light">
                        <tr>
                            <th class="ps-4" width="70px">Urut</th>
                            <th>Sekolah / Pasukan</th>
                            <th>DP 1 (Foto Pasukan)</th>
                            <th>DP 2 (Absen Siswa)</th>
                            <th>Catatan</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($registrations as $reg)
                            @php
                                $hadir = $reg->participants->where('dp2_status', 'hadir')->count() + ($reg->dp2_danton_status === 'hadir' ? 1 : 0);
                                $cad = $reg->participants->where('dp2_status', 'cadangan')->count();
                                $total = $reg->participants->count() + 1;
                            @endphp
                            <tr wire:key="dp-row-{{ $reg->id }}">
                                <td class="ps-4 font-monospace fw-semibold">
                                    {{ $reg->urutan_tampil ? '#' . str_pad($reg->urutan_tampil, 2, '0', STR_PAD_LEFT) : '—' }}
                                </td>
                                <td>
                                    <div class="fw-semibold">{{ $reg->display_name }}</div>
                                    <div class="text-muted small">{{ $reg->competitionCategory?->full_name }}</div>
                                </td>
                                <td>
                                    @if($reg->dp1_at && $reg->dp1_photo_path)
                                        <button type="button"
                                                wire:click="openPhoto('{{ asset('storage/' . $reg->dp1_photo_path) }}', 'DP 1 — {{ addslashes($reg->display_name) }}')"
                                                class="btn btn-sm btn-outline-primary d-inline-flex align-items-center gap-2 py-1 px-2">
                                            <img src="{{ asset('storage/' . $reg->dp1_photo_path) }}" class="rounded" style="width: 28px; height: 28px; object-fit: cover;" alt="">
                                            <span>Lihat Foto ({{ $reg->dp1_at->format('H:i') }})</span>
                                        </button>
                                    @else
                                        <span class="badge bg-light text-muted border">Belum DP 1</span>
                                    @endif
                                </td>
                                <td>
                                    @if($reg->dp2_at)
                                        <span class="badge bg-success-subtle text-success fw-semibold">
                                            ✓ {{ $hadir }}/{{ $total }} Hadir @if($cad > 0)({{ $cad }} Cad)@endif · {{ $reg->dp2_at->format('H:i') }}
                                        </span>
                                    @else
                                        <span class="badge bg-light text-muted border">Menunggu DP 2</span>
                                    @endif
                                </td>
                                <td class="small text-muted">
                                    @if($reg->dp1_notes)<div><strong>DP1:</strong> {{ $reg->dp1_notes }}</div>@endif
                                    @if($reg->dp2_notes)<div><strong>DP2:</strong> {{ $reg->dp2_notes }}</div>@endif
                                    @if(!$reg->dp1_notes && !$reg->dp2_notes)—@endif
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="text-center py-4 text-muted">Belum ada peserta.</td>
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
                        <h5 class="modal-title">{{ $previewPhotoTitle }}</h5>
                        <button type="button" class="btn-close" wire:click="closePhoto"></button>
                    </div>
                    <div class="modal-body text-center bg-light">
                        <img src="{{ $previewPhotoUrl }}" class="img-fluid rounded" style="max-height: 70vh;" alt="">
                    </div>
                </div>
            </div>
        </div>
    @endif
</div>
