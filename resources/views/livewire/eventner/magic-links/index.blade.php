<div>
    {{-- Header --}}
    <div class="card bg-info-subtle shadow-none position-relative overflow-hidden mb-4">
        <div class="card-body px-4 py-3">
            <div class="row align-items-center">
                <div class="col-9">
                    <h4 class="fw-semibold mb-8">Pusat Magic Link</h4>
                    <nav aria-label="breadcrumb">
                        <ol class="breadcrumb mb-0">
                            <li class="breadcrumb-item"><a class="text-muted text-decoration-none" href="{{ route('dashboard') }}">Home</a></li>
                            <li class="breadcrumb-item active" aria-current="page">Pusat Magic Link</li>
                        </ol>
                    </nav>
                </div>
                <div class="col-3 text-end mb-n5">
                    <img src="{{ asset('templates/assets/images/breadcrumb/ChatBc.png') }}" alt="" class="img-fluid mb-n4" style="max-height: 80px;" />
                </div>
            </div>
        </div>
    </div>

    <div class="row g-4">
        {{-- 1. Link Petugas & Juri (Tanpa Login) --}}
        <div class="col-lg-6">
            <div class="card w-100 h-100 mb-0">
                <div class="card-header bg-transparent border-bottom py-3 px-4">
                    <h5 class="card-title fw-semibold mb-1">
                        <i class="ti ti-shield-lock text-primary me-2"></i>Akses Petugas &amp; Juri (Tanpa Login)
                    </h5>
                    <p class="text-muted small mb-0">Tautan langsung untuk petugas pos, gerbang tiket, dan tablet juri.</p>
                </div>
                <div class="card-body p-4 d-flex flex-column gap-3">
                    {{-- Scan Daftar Ulang --}}
                    <div class="p-3 rounded-3 border bg-body-tertiary">
                        <div class="d-flex justify-content-between align-items-center mb-1">
                            <span class="fw-semibold text-body"><i class="ti ti-clipboard-check text-primary me-1"></i> Scan Daftar Ulang</span>
                            <button type="button" wire:click="resetDaftarUlangToken" wire:confirm="Reset token scan daftar ulang?" wire:loading.attr="disabled" wire:target="resetDaftarUlangToken" class="btn btn-xs btn-outline-danger py-0 px-2" style="font-size: 11px;">
                                <span wire:loading.remove wire:target="resetDaftarUlangToken">Reset</span>
                                <span wire:loading wire:target="resetDaftarUlangToken">...</span>
                            </button>
                        </div>
                        <code class="d-block text-truncate small mb-2">{{ $daftarUlangUrl }}</code>
                        <div class="d-flex gap-2">
                            <button type="button" class="btn btn-sm btn-outline-secondary" onclick="navigator.clipboard.writeText('{{ $daftarUlangUrl }}'); this.innerHTML='<i class=\'ti ti-check me-1\'></i>Tersalin!'">
                                <i class="ti ti-copy me-1"></i> Salin
                            </button>
                            <a href="{{ $daftarUlangUrl }}" target="_blank" class="btn btn-sm btn-primary">
                                <i class="ti ti-external-link me-1"></i> Buka
                            </a>
                        </div>
                    </div>

                    {{-- Pos DP 1 --}}
                    @php
                        $dp1Label = $eventner->dpPosLabel('dp1');
                        $dp1Icon = $eventner->dpPosIcon('dp1');
                        $dp2Label = $eventner->dpPosLabel('dp2');
                        $dp2Icon = $eventner->dpPosIcon('dp2');
                    @endphp
                    <div class="p-3 rounded-3 border bg-body-tertiary">
                        <div class="d-flex justify-content-between align-items-center mb-1">
                            <span class="fw-semibold text-body"><i class="ti {{ $dp1Icon }} text-primary me-1"></i> Pos DP 1 ({{ $dp1Label }})</span>
                        </div>
                        <code class="d-block text-truncate small mb-2">{{ $dp1Url }}</code>
                        <div class="d-flex gap-2">
                            <button type="button" class="btn btn-sm btn-outline-secondary" onclick="navigator.clipboard.writeText('{{ $dp1Url }}'); this.innerHTML='<i class=\'ti ti-check me-1\'></i>Tersalin!'">
                                <i class="ti ti-copy me-1"></i> Salin
                            </button>
                            <a href="{{ $dp1Url }}" target="_blank" class="btn btn-sm btn-primary">
                                <i class="ti ti-external-link me-1"></i> Buka
                            </a>
                        </div>
                    </div>

                    {{-- Pos DP 2 --}}
                    <div class="p-3 rounded-3 border bg-body-tertiary">
                        <div class="d-flex justify-content-between align-items-center mb-1">
                            <span class="fw-semibold text-body"><i class="ti {{ $dp2Icon }} text-success me-1"></i> Pos DP 2 ({{ $dp2Label }})</span>
                        </div>
                        <code class="d-block text-truncate small mb-2">{{ $dp2Url }}</code>
                        <div class="d-flex gap-2">
                            <button type="button" class="btn btn-sm btn-outline-secondary" onclick="navigator.clipboard.writeText('{{ $dp2Url }}'); this.innerHTML='<i class=\'ti ti-check me-1\'></i>Tersalin!'">
                                <i class="ti ti-copy me-1"></i> Salin
                            </button>
                            <a href="{{ $dp2Url }}" target="_blank" class="btn btn-sm btn-success">
                                <i class="ti ti-external-link me-1"></i> Buka
                            </a>
                        </div>
                    </div>

                    {{-- Layar MC (DP 1 & DP 2) --}}
                    <div class="p-3 rounded-3 border bg-body-tertiary">
                        <div class="d-flex justify-content-between align-items-center mb-1">
                            <span class="fw-semibold text-body"><i class="ti ti-microphone-2 text-info me-1"></i> Layar MC (Antrean DP 1 &amp; DP 2)</span>
                        </div>
                        <code class="d-block text-truncate small mb-2">{{ $mcUrl }}</code>
                        <div class="d-flex gap-2">
                            <button type="button" class="btn btn-sm btn-outline-secondary" onclick="navigator.clipboard.writeText('{{ $mcUrl }}'); this.innerHTML='<i class=\'ti ti-check me-1\'></i>Tersalin!'">
                                <i class="ti ti-copy me-1"></i> Salin
                            </button>
                            <a href="{{ $mcUrl }}" target="_blank" class="btn btn-sm btn-info text-white">
                                <i class="ti ti-external-link me-1"></i> Buka
                            </a>
                        </div>
                    </div>

                    {{-- Check-in Tiket --}}
                    <div class="p-3 rounded-3 border bg-body-tertiary">
                        <div class="d-flex justify-content-between align-items-center mb-1">
                            <span class="fw-semibold text-body"><i class="ti ti-ticket text-success me-1"></i> Check-in Tiket Gerbang</span>
                            <button type="button" wire:click="generateCheckinToken" wire:confirm="Buat/reset link check-in tiket?" wire:loading.attr="disabled" wire:target="generateCheckinToken" class="btn btn-xs btn-outline-secondary py-0 px-2" style="font-size: 11px;">
                                <span wire:loading.remove wire:target="generateCheckinToken">{{ $checkinUrl ? 'Reset' : 'Buat Link' }}</span>
                                <span wire:loading wire:target="generateCheckinToken">...</span>
                            </button>
                        </div>
                        @if($checkinUrl)
                            <code class="d-block text-truncate small mb-2">{{ $checkinUrl }}</code>
                            <div class="d-flex gap-2">
                                <button type="button" class="btn btn-sm btn-outline-secondary" onclick="navigator.clipboard.writeText('{{ $checkinUrl }}'); this.innerHTML='<i class=\'ti ti-check me-1\'></i>Tersalin!'">
                                    <i class="ti ti-copy me-1"></i> Salin
                                </button>
                                <a href="{{ $checkinUrl }}" target="_blank" class="btn btn-sm btn-success">
                                    <i class="ti ti-external-link me-1"></i> Buka
                                </a>
                            </div>
                        @else
                            <p class="text-muted small mb-0">Belum ada token check-in. Klik "Buat Link".</p>
                        @endif

                        @if($eventner->venues->whereNotNull('checkin_token')->isNotEmpty())
                            <div class="mt-2 pt-2 border-top">
                                <div class="text-muted fw-semibold mb-1" style="font-size: 11px;">Per Gerbang / Venue:</div>
                                @foreach($eventner->venues->whereNotNull('checkin_token') as $v)
                                    @php $vUrl = event_url($eventner, 'checkin.scan', ['token' => $v->checkin_token]); @endphp
                                    <div class="d-flex align-items-center justify-content-between gap-2 mb-1">
                                        <span class="small text-truncate">{{ $v->name }}</span>
                                        <button type="button" class="btn btn-xs btn-outline-secondary py-0 px-2" style="font-size: 11px;" onclick="navigator.clipboard.writeText('{{ $vUrl }}')">Salin</button>
                                    </div>
                                @endforeach
                            </div>
                        @endif
                    </div>

                    {{-- Entry Nilai Panitia --}}
                    <div class="p-3 rounded-3 border bg-body-tertiary">
                        <div class="d-flex justify-content-between align-items-center mb-1">
                            <span class="fw-semibold text-body"><i class="ti ti-calculator text-warning me-1"></i> Entry Nilai Panitia</span>
                            @if($eventner->panitia_pin)
                                <span class="badge bg-warning-subtle text-warning font-monospace">PIN: {{ $eventner->panitia_pin }}</span>
                            @endif
                        </div>
                        @if($panitiaUrl)
                            <code class="d-block text-truncate small mb-2">{{ $panitiaUrl }}</code>
                            <div class="d-flex gap-2">
                                <button type="button" class="btn btn-sm btn-outline-secondary" onclick="navigator.clipboard.writeText('{{ $panitiaUrl }}'); this.innerHTML='<i class=\'ti ti-check me-1\'></i>Tersalin!'">
                                    <i class="ti ti-copy me-1"></i> Salin
                                </button>
                                <a href="{{ $panitiaUrl }}" target="_blank" class="btn btn-sm btn-warning">
                                    <i class="ti ti-external-link me-1"></i> Buka
                                </a>
                            </div>
                        @else
                            <p class="text-muted small mb-0">Belum dibuat. Atur di menu <a href="{{ route('eventner.judges.index') }}">Daftar Juri</a>.</p>
                        @endif
                    </div>

                    {{-- Tablet Juri --}}
                    <div class="p-3 rounded-3 border bg-body-tertiary">
                        <div class="fw-semibold text-body mb-2"><i class="ti ti-device-tablet text-info me-1"></i> Link Tablet Juri ({{ $eventner->judges->count() }})</div>
                        @forelse($eventner->judges as $judge)
                            @php $jUrl = judge_entry_url($judge->access_token); @endphp
                            <div class="d-flex align-items-center justify-content-between gap-2 py-1 border-bottom last-border-0">
                                <div class="min-w-0">
                                    <div class="fw-semibold small text-truncate">{{ $judge->name }}</div>
                                    <code class="text-muted d-block text-truncate" style="font-size: 11px;">{{ $jUrl }}</code>
                                </div>
                                <div class="d-flex gap-1 flex-shrink-0">
                                    <button type="button" class="btn btn-sm btn-outline-secondary py-0 px-2" onclick="navigator.clipboard.writeText('{{ $jUrl }}')">Salin</button>
                                    <a href="{{ $jUrl }}" target="_blank" class="btn btn-sm btn-outline-primary py-0 px-2">Buka</a>
                                </div>
                            </div>
                        @empty
                            <p class="text-muted small mb-0">Belum ada juri terdaftar.</p>
                        @endforelse
                    </div>
                </div>
            </div>
        </div>

        {{-- 2. Link Publik, Overlay & Layar --}}
        <div class="col-lg-6">
            <div class="card w-100 h-100 mb-0">
                <div class="card-header bg-transparent border-bottom py-3 px-4">
                    <h5 class="card-title fw-semibold mb-1">
                        <i class="ti ti-world text-primary me-2"></i>Halaman Publik, Overlay &amp; Videotron
                    </h5>
                    <p class="text-muted small mb-0">Tautan halaman publik event, OBS overlay, dan layar videotron.</p>
                </div>
                <div class="card-body p-4 d-flex flex-column gap-2">
                    @php
                        $publicLinks = [
                            ['label' => 'Halaman Utama Event', 'url' => event_url($eventner, 'detail'), 'icon' => 'ti-home'],
                            ['label' => 'Pendaftaran Online', 'url' => event_url($eventner, 'register'), 'icon' => 'ti-user-plus'],
                            ['label' => 'Halaman Voting', 'url' => event_url($eventner, 'vote'), 'icon' => 'ti-heart-filled'],
                            ['label' => 'Pembelian Tiket', 'url' => event_url($eventner, 'ticket'), 'icon' => 'ti-ticket'],
                            ['label' => 'Rundown Acara', 'url' => event_url($eventner, 'rundown'), 'icon' => 'ti-list-details'],
                            ['label' => 'Overlay OBS - Full', 'url' => event_url($eventner, 'overlay') . '?mode=full', 'icon' => 'ti-layout'],
                            ['label' => 'Overlay OBS - Greenscreen', 'url' => event_url($eventner, 'overlay') . '?mode=greenscreen', 'icon' => 'ti-color-picker'],
                            ['label' => 'Overlay OBS - Komentar', 'url' => event_url($eventner, 'overlay') . '?mode=comments', 'icon' => 'ti-message-circle'],
                            ['label' => 'Overlay OBS - Sponsor', 'url' => event_url($eventner, 'overlay') . '?mode=sponsor', 'icon' => 'ti-star-filled'],
                            ['label' => 'Videotron Display (Auto-Loop)', 'url' => event_url($eventner, 'videotron') . '?mode=loop', 'icon' => 'ti-device-tv'],
                        ];
                    @endphp
                    @foreach($publicLinks as $pl)
                        <div class="d-flex align-items-center justify-content-between gap-2 p-3 rounded-3 border bg-body-tertiary">
                            <div class="min-w-0">
                                <div class="fw-semibold small text-body"><i class="ti {{ $pl['icon'] }} text-primary me-1"></i> {{ $pl['label'] }}</div>
                                <code class="text-muted d-block text-truncate" style="font-size: 11px;">{{ $pl['url'] }}</code>
                            </div>
                            <div class="d-flex gap-1 flex-shrink-0">
                                <button type="button" class="btn btn-sm btn-outline-secondary py-1 px-2" aria-label="Salin tautan {{ $pl['label'] }}" onclick="navigator.clipboard.writeText('{{ $pl['url'] }}')">
                                    <i class="ti ti-copy"></i>
                                </button>
                                <a href="{{ $pl['url'] }}" target="_blank" class="btn btn-sm btn-outline-primary py-1 px-2" aria-label="Buka {{ $pl['label'] }}">
                                    <i class="ti ti-external-link"></i>
                                </a>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
        </div>

        {{-- 3. Magic Link Portal Peserta --}}
        <div class="col-12">
            <div class="card w-100 mb-4">
                <div class="card-header bg-transparent border-bottom py-3 px-4 d-flex flex-wrap justify-content-between align-items-end gap-3">
                    <div>
                        <h5 class="card-title fw-semibold mb-1">
                            <i class="ti ti-school text-primary me-1"></i>Magic Link Portal Peserta (/reg/{token})
                        </h5>
                        <p class="text-muted small mb-0">Tautan portal mandiri untuk masing-masing peserta terdaftar.</p>
                    </div>
                    <div style="min-width: 240px; max-width: 300px;" class="flex-grow-1 flex-sm-grow-0">
                        <label for="schoolSearch" class="form-label fw-semibold small mb-1">Cari Peserta</label>
                        <input type="text" id="schoolSearch" wire:model.live.debounce.300ms="schoolSearch" class="form-control form-control-sm" placeholder="Cari sekolah / pasukan / NPSN..." aria-label="Cari sekolah, pasukan, atau NPSN">
                    </div>
                </div>
                <div class="card-body p-0">
                    <div class="table-responsive">
                        <table class="table align-middle mb-0">
                            <thead class="table-light">
                                <tr>
                                    <th class="border-bottom-0 ps-4"><h6 class="fw-semibold mb-0">Sekolah / Pasukan</h6></th>
                                    <th class="border-bottom-0"><h6 class="fw-semibold mb-0">Kategori</h6></th>
                                    <th class="border-bottom-0"><h6 class="fw-semibold mb-0">Link Portal</h6></th>
                                    <th class="border-bottom-0 text-end pe-4"><h6 class="fw-semibold mb-0">Aksi</h6></th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($registrations as $reg)
                                    @php $regUrl = url('/reg/' . $reg->magic_token . '/' . $reg->id); @endphp
                                    <tr wire:key="ml-reg-{{ $reg->id }}">
                                        <td class="ps-4">
                                            <div class="fw-semibold">{{ $reg->display_name }}</div>
                                            @if($reg->npsn)<span class="text-muted small">NPSN: {{ $reg->npsn }}</span>@endif
                                        </td>
                                        <td class="small text-muted">{{ $reg->competitionCategory?->full_name ?? '-' }}</td>
                                        <td><code class="small">{{ $regUrl }}</code></td>
                                        <td class="text-end pe-4">
                                            <button type="button" class="btn btn-sm btn-outline-secondary me-1" onclick="navigator.clipboard.writeText('{{ $regUrl }}')">
                                                <i class="ti ti-copy me-1"></i> Salin
                                            </button>
                                            <a href="{{ $regUrl }}" target="_blank" class="btn btn-sm btn-outline-primary" aria-label="Buka portal {{ $reg->display_name }}">
                                                <i class="ti ti-external-link"></i>
                                            </a>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="4" class="text-center py-5 text-muted">
                                            <i class="ti ti-school fs-10 text-muted d-block mb-2"></i>
                                            <p class="mb-0">Tidak ada peserta ditemukan.</p>
                                        </td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
