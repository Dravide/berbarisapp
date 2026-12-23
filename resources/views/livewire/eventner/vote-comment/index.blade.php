<div>
    {{-- Page Header --}}
    <div class="card bg-info-subtle shadow-none position-relative overflow-hidden mb-4">
        <div class="card-body px-4 py-3">
            <div class="row align-items-center">
                <div class="col-9">
                    <h4 class="fw-semibold mb-8">Komentar Voting</h4>
                    <nav aria-label="breadcrumb">
                        <ol class="breadcrumb">
                            <li class="breadcrumb-item"><a class="text-muted text-decoration-none" href="{{ route('dashboard') }}">Home</a></li>
                            <li class="breadcrumb-item active" aria-current="page">Komentar Voting</li>
                        </ol>
                    </nav>
                </div>
                <div class="col-3 text-end mb-n5">
                    <img src="{{ asset('templates/assets/images/breadcrumb/ChatBc.png') }}" alt="" class="img-fluid mb-n4" style="max-height: 80px;" />
                </div>
            </div>
        </div>
    </div>

    {{-- Summary Cards --}}
    <div class="row g-3 mb-4">
        <div class="col-md-3">
            <div class="card mb-0 bg-primary-subtle border-0">
                <div class="card-body p-3 text-center">
                    <p class="text-muted small mb-1 fw-semibold">Total Komentar</p>
                    <h3 class="fw-semibold text-primary mb-0">{{ number_format($summary->total_comments ?? 0) }}</h3>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card mb-0 bg-success-subtle border-0">
                <div class="card-body p-3 text-center">
                    <p class="text-muted small mb-1 fw-semibold">Vote dari Komentar</p>
                    <h3 class="fw-semibold text-success mb-0">{{ number_format($summary->total_votes ?? 0) }}</h3>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card mb-0 bg-info-subtle border-0">
                <div class="card-body p-3 text-center">
                    <p class="text-muted small mb-1 fw-semibold">Kontingen Terkomentari</p>
                    <h3 class="fw-semibold text-info mb-0">{{ number_format($summary->total_registrations ?? 0) }}</h3>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card mb-0 bg-warning-subtle border-0">
                <div class="card-body p-3 text-center">
                    <p class="text-muted small mb-1 fw-semibold">Komentar Tier Atas (≥50)</p>
                    <h3 class="fw-semibold text-warning mb-0">{{ number_format($summary->top_tier_count ?? 0) }}</h3>
                </div>
            </div>
        </div>
    </div>

    {{-- Filter Card --}}
    <div class="card w-100 mb-4">
        <div class="card-body p-4">
            <div class="row g-3">
                <div class="col-md-4">
                    <label for="vcSearch" class="form-label fw-semibold small text-muted">Cari</label>
                    <div class="input-group">
                        <span class="input-group-text bg-transparent"><i class="ti ti-search text-muted"></i></span>
                        <input type="text" id="vcSearch" wire:model.live.debounce.300ms="search" class="form-control" placeholder="Nama voter / isi komentar...">
                    </div>
                </div>
                <div class="col-md-2">
                    <label for="vcRegistration" class="form-label fw-semibold small text-muted">Kontingen / Sekolah</label>
                    <select id="vcRegistration" class="form-select" wire:model.live="filterRegistration">
                        <option value="">Semua Kontingen</option>
                        @foreach($registrations as $reg)
                            <option value="{{ $reg->id }}">{{ $reg->display_name }} - {{ $reg->competitionCategory?->full_name }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-2">
                    <label for="vcTier" class="form-label fw-semibold small text-muted">Tier</label>
                    <select id="vcTier" class="form-select" wire:model.live="filterTier">
                        <option value="">Semua Tier</option>
                        <option value="populer">⭐ Populer (10–49)</option>
                        <option value="hot">🔥 Hot (50–99)</option>
                        <option value="elite">💎 Elite (100–499)</option>
                        <option value="legend">⚡ Legend (500–999)</option>
                        <option value="mvp">👑 MVP (≥1000)</option>
                    </select>
                </div>
                <div class="col-md-3">
                    <label for="vcDateFrom" class="form-label fw-semibold small text-muted">Rentang Tanggal (Dibayar)</label>
                    <div class="input-group">
                        <input type="date" id="vcDateFrom" class="form-control" wire:model.live="dateFrom" aria-label="Tanggal mulai">
                        <span class="input-group-text bg-body-tertiary">-</span>
                        <input type="date" id="vcDateTo" class="form-control" wire:model.live="dateTo" aria-label="Tanggal akhir">
                    </div>
                </div>
                <div class="col-md-1 d-flex align-items-end">
                    <button type="button" class="btn btn-outline-secondary w-100" wire:click="resetFilters" title="Reset Filter" aria-label="Reset Filter">
                        <i class="ti ti-refresh"></i>
                    </button>
                </div>
            </div>
        </div>
    </div>

    {{-- Efek tier (glow bertingkat + badge) --}}

    {{-- Daftar Komentar --}}
    <div class="card w-100 mb-4">
        <div class="card-header bg-transparent border-bottom py-3 px-4 d-flex flex-wrap justify-content-between align-items-center gap-2">
            <h5 class="card-title mb-0 fw-semibold"><i class="ti ti-messages me-2"></i>Pesan &amp; Dukungan Voter</h5>
            <a href="{{ route('eventner.vote-comments.csv', [
                'search' => $search,
                'filterRegistration' => $filterRegistration,
                'filterTier' => $filterTier,
                'dateFrom' => $dateFrom,
                'dateTo' => $dateTo,
            ]) }}" class="btn btn-sm btn-primary">
                <i class="ti ti-file-export me-1"></i> Export CSV
            </a>
        </div>
        <div class="card-body p-4">
            @php
                $vcTiers = [
                    'mvp'     => ['icon' => 'ti-crown',       'label' => 'MVP'],
                    'legend'  => ['icon' => 'ti-bolt',        'label' => 'Legend'],
                    'elite'   => ['icon' => 'ti-diamond',     'label' => 'Elite'],
                    'hot'     => ['icon' => 'ti-flame',       'label' => 'Hot'],
                    'populer' => ['icon' => 'ti-star-filled', 'label' => 'Populer'],
                ];
            @endphp

            @forelse($comments as $c)
                @php $tier = \App\Livewire\Eventner\VoteComment\Index::tierOf((int) $c->votes_earned); @endphp
                <div class="mb-3" wire:key="comment-{{ $c->id }}">
                    <div @class(['border', 'rounded-3', 'bg-body', 'p-3', $tier ? 'vc-tier vc-tier--'.$tier : 'border-outline'])>
                        <div class="d-flex align-items-start gap-3">
                            <div class="bg-primary-subtle text-primary rounded-circle d-flex align-items-center justify-content-center flex-shrink-0" style="width:38px;height:38px;font-weight:700;">
                                {{ strtoupper(substr($c->voter_name, 0, 1)) }}
                            </div>
                            <div class="flex-grow-1 min-w-0">
                                <div class="d-flex align-items-center justify-content-between gap-2 flex-wrap">
                                    <div>
                                        <h6 class="fw-semibold mb-0">{{ $c->voter_name ?: 'Guest / Anonim' }}</h6>
                                        <span class="text-muted" style="font-size: 0.75rem;">{{ $c->voter_email ?: '-' }}</span>
                                    </div>
                                    <div class="d-flex align-items-center gap-2 flex-shrink-0">
                                        @if($tier)
                                            <span class="vc-badge vc-badge--{{ $tier }}">
                                                <i class="ti {{ $vcTiers[$tier]['icon'] }}"></i> {{ $vcTiers[$tier]['label'] }}
                                            </span>
                                        @endif
                                        <span class="badge bg-warning-subtle text-warning-emphasis fw-semibold px-2 py-1" style="font-size: 0.75rem;" title="Total Vote">
                                            <i class="ti ti-heart-filled me-1"></i>{{ number_format($c->votes_earned, 0, ',', '.') }}
                                        </span>
                                        <span class="text-muted" style="font-size: 0.75rem;" title="{{ $c->paid_at?->translatedFormat('d M Y H:i') }} WIB">
                                            {{ $c->paid_at?->diffForHumans() }}
                                        </span>
                                    </div>
                                </div>
                                <p class="mb-1 mt-2 text-body" style="font-size: 0.9rem; word-break: break-word;">&ldquo;{{ $c->comment }}&rdquo;</p>
                                @if($c->photo_path)
                                    <div class="d-flex align-items-center gap-3 mt-2 mb-2 p-2 rounded-2 bg-body-tertiary border">
                                        <img src="{{ asset('storage/' . $c->photo_path) }}" alt="Fan Cam" class="rounded-2 object-fit-cover" style="width: 52px; height: 52px; {{ $c->photo_hidden ? 'opacity: 0.35; filter: grayscale(1);' : '' }}">
                                        <div class="flex-grow-1">
                                            <span class="d-block fw-semibold" style="font-size: 0.78rem;">Foto VIP Fan Cam</span>
                                            <span class="text-muted" style="font-size: 0.72rem;">{{ $c->photo_hidden ? 'Disembunyikan dari live overlay' : 'Ditampilkan di live overlay' }}</span>
                                        </div>
                                        <button type="button" wire:click="toggleHidePhoto({{ $c->id }})" class="btn btn-sm {{ $c->photo_hidden ? 'btn-outline-success' : 'btn-outline-danger' }}">
                                            <i class="ti {{ $c->photo_hidden ? 'ti-eye' : 'ti-eye-off' }} me-1"></i>
                                            {{ $c->photo_hidden ? 'Tampilkan' : 'Sembunyikan' }}
                                        </button>
                                    </div>
                                @endif
                                @if($c->registration)
                                    <span class="text-primary fw-semibold" style="font-size: 0.8rem;">
                                        <i class="ti ti-school me-1"></i>{{ $c->registration->display_name }}
                                    </span>
                                    <span class="badge bg-primary-subtle text-primary py-0 px-2 ms-2" style="font-size: 0.7rem;">
                                        {{ $c->registration->competitionCategory->name ?? '-' }}
                                    </span>
                                @endif
                            </div>
                        </div>
                    </div>
                </div>
            @empty
                <div class="text-center py-5">
                    <i class="ti ti-message-off fs-10 text-muted d-block mb-3"></i>
                    <h6 class="fw-semibold text-muted">Belum Ada Komentar</h6>
                    <p class="text-muted mb-0">Belum ada voter yang meninggalkan pesan dukungan, atau tidak ada yang cocok dengan filter.</p>
                </div>
            @endforelse
        </div>
        @if($comments->hasPages())
            <div class="card-footer bg-transparent border-top">
                {{ $comments->links() }}
            </div>
        @endif
    </div>
</div>
