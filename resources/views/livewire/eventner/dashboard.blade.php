<div>
    <div class="row">
        <div class="col-12">
            {{-- Pending Approval Banner --}}
            @if($eventner->status === 'pending')
                <div class="alert alert-warning border-0 d-flex align-items-center gap-3 mb-4 bg-warning-subtle text-warning" role="alert">
                    <i class="ti ti-hourglass-high fs-4 flex-shrink-0"></i>
                    <div class="flex-grow-1">
                        <strong>Akun Anda masih menunggu persetujuan.</strong>
                        <span class="small">
                            @if($eventner->plan === 'paid' && $eventner->qr_url)
                                Lakukan pembayaran untuk mengaktifkan akun secara otomatis.
                            @else
                                Admin akan memverifikasi akun Anda. Anda akan mendapat notifikasi melalui email setelah disetujui.
                            @endif
                        </span>
                    </div>
                    @if($eventner->plan === 'paid' && $eventner->qr_url)
                        <a href="{{ request()->url() }}" class="btn btn-primary btn-sm flex-shrink-0">Bayar Sekarang</a>
                    @endif
                </div>
            @endif

            {{-- Trial Banner --}}
            @if($eventner->plan === 'free' && !$eventner->saasPlan)
                @if($isTrialExpired && !empty($lockedFeatures))
                    <div class="alert alert-warning border-0 d-flex align-items-center gap-3 mb-4 bg-warning-subtle text-warning" role="alert">
                        <i class="ti ti-clock-off fs-4 flex-shrink-0"></i>
                        <div class="flex-grow-1">
                            <strong>Masa trial Anda telah berakhir.</strong>
                            <span class="small">Beberapa fitur premium tidak dapat diakses. Upgrade ke paket berbayar untuk mengaktifkan semua fitur.</span>
                        </div>
                        <a href="{{ route('eventner.billing.upgrade') }}" class="btn btn-warning fw-semibold flex-shrink-0">
                            <i class="ti ti-bolt me-1"></i> Upgrade Sekarang
                        </a>
                    </div>
                @elseif(!$isTrialExpired && $trialDaysLeft > 0)
                    <div class="alert alert-info border-0 d-flex align-items-center gap-3 mb-4 bg-info-subtle text-info" role="alert">
                        <i class="ti ti-clock-hour-4 fs-4 flex-shrink-0"></i>
                        <div class="flex-grow-1">
                            <strong>Masa trial tersisa {{ $trialDaysLeft }} hari.</strong>
                            <span class="small">Nikmati akses penuh ke semua fitur premium selama masa trial. Upgrade ke paket berbayar sebelum trial berakhir.</span>
                        </div>
                        <a href="{{ route('eventner.billing.upgrade') }}" class="btn btn-info fw-semibold flex-shrink-0">
                            <i class="ti ti-bolt me-1"></i> Upgrade
                        </a>
                    </div>
                @endif
            @endif

            {{-- Panel "Fitur Terkunci" dihapus: daftarnya sekarang ada di modal
                 Fitur Paket, dan banner trial di atas sudah membawa tombol
                 upgrade. --}}

            <!-- Header & Breadcrumb -->
            <div class="card bg-info-subtle shadow-none position-relative overflow-hidden mb-4">
                <div class="card-body px-4 py-3">
                    <div class="row align-items-center">
                        <div class="col-9">
                            <h4 class="fw-semibold mb-8">Selamat Datang, Panitia {{ $eventner->nama_event }}</h4>
                            <nav aria-label="breadcrumb">
                                <ol class="breadcrumb mb-0">
                                    <li class="breadcrumb-item">
                                        <a class="text-muted text-decoration-none" href="{{ route('dashboard') }}">Dashboard</a>
                                    </li>
                                    <li class="breadcrumb-item active" aria-current="page">Statistik Event</li>
                                </ol>
                            </nav>

                            {{-- Paket aktif: rincian fitur di modal. --}}
                            @if(!empty($planInfo))
                                <div class="d-flex align-items-center flex-wrap gap-2 mt-2">
                                    <span class="badge bg-{{ $planInfo['status_class'] }} fs-2">
                                        {{ $planInfo['status'] }}
                                    </span>
                                    <span class="fw-semibold fs-3">{{ $planInfo['name'] }}</span>
                                    <button type="button" class="btn btn-sm btn-outline-secondary" data-bs-toggle="modal"
                                        data-bs-target="#planInfoModal">
                                        <i class="ti ti-info-circle me-1"></i> Fitur Paket
                                    </button>
                                    <a href="{{ route('eventner.billing.upgrade') }}"
                                       class="text-decoration-none fs-2 text-muted">
                                        <i class="ti ti-arrow-up-right"></i> Ubah paket
                                    </a>
                                </div>
                            @endif
                        </div>
                        <div class="col-3 text-end mb-n5">
                            <img src="{{ asset('templates/assets/images/breadcrumb/ChatBc.png') }}" alt="" class="img-fluid mb-n4" style="max-height: 80px;" />
                        </div>
                    </div>
                </div>
            </div>

            {{-- Modal rincian paket: fitur yang bisa dipakai & yang belum termasuk --}}
            @if(!empty($planInfo))
                <div class="modal fade" id="planInfoModal" tabindex="-1" aria-labelledby="planInfoModalLabel"
                    aria-hidden="true">
                    <div class="modal-dialog modal-dialog-centered modal-dialog-scrollable">
                        <div class="modal-content">
                            <div class="modal-header border-bottom">
                                <div>
                                    <h5 class="modal-title fw-semibold mb-1" id="planInfoModalLabel">
                                        {{ $planInfo['name'] }}
                                    </h5>
                                    <span class="badge bg-{{ $planInfo['status_class'] }} fs-2">
                                        {{ $planInfo['status'] }}
                                    </span>
                                </div>
                                <button type="button" class="btn-close" data-bs-dismiss="modal"
                                    aria-label="Close"></button>
                            </div>
                            <div class="modal-body">
                                <h6 class="fw-semibold mb-2">
                                    <i class="ti ti-check text-success me-1"></i>Fitur yang bisa dipakai
                                </h6>
                                @if(!empty($planInfo['included']))
                                    <div class="d-flex flex-wrap gap-2">
                                        @foreach($planInfo['included'] as $label)
                                            <span class="badge bg-success-subtle text-success border border-success-subtle rounded-1 px-3 py-2">
                                                <i class="ti ti-check me-1"></i>{{ $label }}
                                            </span>
                                        @endforeach
                                    </div>
                                @else
                                    <p class="text-muted fs-3 mb-0">
                                        Belum ada fitur premium di paket ini.
                                    </p>
                                @endif

                                <p class="text-muted fs-2 mt-3 mb-0">
                                    Fitur inti (data event, peserta, juri, penilaian, dan scoreboard)
                                    selalu tersedia di semua paket.
                                </p>

                                @if(!empty($lockedFeatures))
                                    <hr class="my-3">
                                    <h6 class="fw-semibold mb-2">
                                        <i class="ti ti-lock text-warning-emphasis me-1"></i>Belum termasuk
                                    </h6>
                                    <div class="d-flex flex-wrap gap-2">
                                        @foreach($lockedFeatures as $key => $label)
                                            <span class="badge bg-secondary-subtle text-secondary rounded-1 px-3 py-2">
                                                <i class="ti ti-lock me-1"></i>{{ $label }}
                                            </span>
                                        @endforeach
                                    </div>
                                @else
                                    <p class="text-muted fs-2 mt-3 mb-0">
                                        <i class="ti ti-check text-success me-1"></i>
                                        Semua fitur premium terbuka untuk paket ini.
                                    </p>
                                @endif
                            </div>
                            <div class="modal-footer">
                                <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">
                                    Tutup
                                </button>
                                <a href="{{ route('eventner.billing.upgrade') }}" class="btn btn-primary">
                                    <i class="ti ti-bolt me-1"></i> Ubah Paket
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
            @endif

            {{-- Quick Actions Bar --}}
            <div class="card w-100 mb-4">
                <div class="card-body py-3 px-4">
                    <div class="d-flex align-items-center gap-2 flex-nowrap overflow-auto pb-1">
                        <small class="text-muted fw-semibold text-nowrap me-1 d-none d-sm-block">
                            <i class="ti ti-bolt me-1"></i>Aksi Cepat:
                        </small>
                        <a href="{{ route('eventner.command-center.index') }}" class="btn btn-sm btn-primary text-nowrap">
                            <i class="ti ti-radar-2 me-1"></i> Pusat Kendali Hari H
                        </a>
                        <a href="{{ route('eventner.finance.index') }}" class="btn btn-sm btn-warning text-nowrap">
                            <i class="ti ti-alert-circle me-1"></i> Verifikasi
                            @if($pendingVerificationCount > 0)
                                <span class="badge bg-danger ms-1">{{ $pendingVerificationCount }}</span>
                            @endif
                        </a>
                        <a href="{{ route('eventner.finance.pdf') }}" class="btn btn-sm btn-outline-success text-nowrap">
                            <i class="ti ti-file-export me-1"></i> PDF Keuangan
                        </a>
                        <a href="{{ event_url($eventner, 'drawing.spin') }}" target="_blank" class="btn btn-sm btn-outline-primary text-nowrap">
                            <i class="ti ti-arrows-shuffle me-1"></i> Layar Undian
                        </a>
                        @if($eventner->checkin_token)
                            <a href="{{ event_url($eventner, 'checkin.scan', ['token' => $eventner->checkin_token]) }}" target="_blank" class="btn btn-sm btn-outline-info text-nowrap">
                                <i class="ti ti-scan me-1"></i> Check-in Tiket
                            </a>
                        @endif
                        <a href="{{ route('eventner.participants.qr-batch') }}" class="btn btn-sm btn-outline-secondary text-nowrap">
                            <i class="ti ti-qrcode me-1"></i> QR Peserta
                        </a>
                    </div>
                </div>
            </div>

            {{-- Event Readiness --}}
            <div class="card w-100 mb-4">
                <div class="card-body p-4">
                    <div class="d-flex justify-content-between align-items-start flex-wrap gap-2 mb-3">
                        <div>
                            <h5 class="card-title fw-semibold mb-1">
                                <i class="ti ti-list-check me-2 text-primary"></i>Kesiapan Event Anda
                            </h5>
                            <p class="text-muted small mb-0">
                                Lengkapi daftar persiapan sebelum hari pelaksanaan.
                                @if($readinessBlockersCount > 0)
                                    <span class="text-danger fw-semibold">{{ $readinessBlockersCount }} item kritis perlu diselesaikan.</span>
                                @endif
                            </p>
                        </div>
                        <div class="d-flex align-items-center gap-2">
                            <span class="fw-semibold fs-3 text-nowrap {{ $readinessPercent >= 80 ? 'text-success' : ($readinessPercent >= 50 ? 'text-warning' : 'text-danger') }}">
                                {{ $readinessPercent }}% siap
                            </span>
                            <a href="{{ route('eventner.readiness.index') }}" class="btn btn-sm btn-outline-primary text-nowrap">
                                Detail Kesiapan
                            </a>
                        </div>
                    </div>
                    <div class="progress mb-3" style="height: 10px;">
                        <div class="progress-bar {{ $readinessPercent >= 80 ? 'bg-success' : ($readinessPercent >= 50 ? 'bg-warning' : 'bg-danger') }}"
                             role="progressbar" style="width: {{ $readinessPercent }}%"
                             aria-valuenow="{{ $readinessPercent }}" aria-valuemin="0" aria-valuemax="100"></div>
                    </div>
                    <div class="row">
                        @foreach($readiness as $item)
                            <div class="col-md-6 mb-2">
                                <div class="d-flex align-items-center justify-content-between gap-2">
                                    <div class="d-flex align-items-center gap-2 text-truncate">
                                        @if($item['status'] === 'done')
                                            <i class="ti ti-circle-check text-success flex-shrink-0"></i>
                                            <span class="small text-truncate">{{ $item['label'] }}</span>
                                        @elseif($item['status'] === 'partial')
                                            <i class="ti ti-minus text-warning flex-shrink-0"></i>
                                            <span class="small text-truncate">{{ $item['label'] }}</span>
                                        @else
                                            <i class="ti ti-circle-x text-danger flex-shrink-0"></i>
                                            <span class="small text-muted text-truncate">{{ $item['label'] }}</span>
                                        @endif
                                    </div>
                                    <a href="{{ $item['route'] }}" class="btn btn-sm {{ $item['status'] === 'done' ? 'btn-outline-secondary' : 'btn-outline-primary' }} text-nowrap flex-shrink-0">
                                        {{ $item['action'] }}
                                    </a>
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>
            </div>

            {{-- Alerts & Tugas --}}
            @if(!empty($alerts))
                <div class="card border-warning-subtle bg-warning-subtle shadow-none mb-4">
                    <div class="card-body py-2 px-3">
                        <div class="d-flex align-items-center gap-2 mb-2">
                            <i class="ti ti-bell text-warning-emphasis"></i>
                            <h6 class="fw-semibold mb-0 text-warning-emphasis">Perlu Perhatian</h6>
                        </div>
                        @foreach($alerts as $alert)
                            <div class="d-flex align-items-center justify-content-between gap-2 py-1">
                                <span class="small {{ $alert['severity'] === 'danger' ? 'text-danger fw-semibold' : 'text-warning-emphasis' }}">
                                    <i class="ti ti-alert-triangle me-1"></i>{{ $alert['message'] }}
                                </span>
                                <a href="{{ $alert['route'] }}" class="btn btn-sm btn-outline-{{ $alert['severity'] === 'danger' ? 'danger' : 'warning' }} text-nowrap flex-shrink-0">
                                    {{ $alert['action'] }} <i class="ti ti-arrow-right ms-1"></i>
                                </a>
                            </div>
                        @endforeach
                    </div>
                </div>
            @endif

            {{-- Dashboard Stats: 4 card konsolidasi --}}
            @php
                $fmt = fn ($v) => $v >= 1000000
                    ? number_format($v / 1000000, 1, ',', '.') . 'jt'
                    : ($v >= 1000 ? number_format($v / 1000, 0, ',', '.') . 'rb' : '0');
            @endphp
            <div class="row g-3 mb-4">
                <div class="col-md-3">
                    <div class="card bg-primary-subtle shadow-none h-100 mb-0">
                        <div class="card-body">
                            <div class="d-flex align-items-center">
                                <div class="bg-primary text-white rounded-circle p-3 d-flex align-items-center justify-content-center" style="width: 50px; height: 50px;">
                                    <i class="ti ti-users fs-6"></i>
                                </div>
                                <div class="ms-3">
                                    <h6 class="mb-0 text-muted">Pendaftar</h6>
                                    <h4 class="mb-0 fw-semibold">{{ $totalRegistrations }}</h4>
                                    <small class="{{ $pendingVerificationCount > 0 || $berkasMenungguCount > 0 ? 'text-warning fw-semibold' : 'text-muted' }}">
                                        @if($pendingVerificationCount > 0)
                                            {{ $pendingVerificationCount }} perlu verifikasi
                                        @endif
                                        @if($pendingVerificationCount > 0 && $berkasMenungguCount > 0)
                                            &middot;
                                        @endif
                                        @if($berkasMenungguCount > 0)
                                            {{ $berkasMenungguCount }} berkas menunggu
                                        @endif
                                        @if($pendingVerificationCount === 0 && $berkasMenungguCount === 0)
                                            Semua jelas
                                        @endif
                                    </small>
                                </div>
                            </div>
                        </div>
                        <div class="card-footer bg-transparent border-0 pt-0 pb-2 text-end">
                            <a href="{{ route('eventner.participants.index') }}" class="small text-decoration-none">Kelola <i class="ti ti-arrow-right"></i></a>
                        </div>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="card bg-success-subtle shadow-none h-100 mb-0">
                        <div class="card-body">
                            <div class="d-flex align-items-center">
                                <div class="bg-success text-white rounded-circle p-3 d-flex align-items-center justify-content-center" style="width: 50px; height: 50px;">
                                    <i class="ti ti-wallet fs-6"></i>
                                </div>
                                <div class="ms-3">
                                    <h6 class="mb-0 text-muted">Total Pendapatan</h6>
                                    <h4 class="mb-0 fw-semibold">Rp {{ number_format($totalRevenue, 0, ',', '.') }}</h4>
                                    <small class="text-muted">Vote {{ $fmt($voteRevenue) }} &middot; Tiket {{ $fmt($ticketRevenue) }} &middot; Fee {{ $fmt($feeRevenue) }}</small>
                                </div>
                            </div>
                        </div>
                        <div class="card-footer bg-transparent border-0 pt-0 pb-2 text-end">
                            <a href="{{ route('eventner.finance.index') }}" class="small text-decoration-none">Kelola <i class="ti ti-arrow-right"></i></a>
                        </div>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="card bg-danger-subtle shadow-none h-100 mb-0">
                        <div class="card-body">
                            <div class="d-flex align-items-center">
                                <div class="bg-danger text-white rounded-circle p-3 d-flex align-items-center justify-content-center" style="width: 50px; height: 50px;">
                                    <i class="ti ti-heart fs-6"></i>
                                </div>
                                <div class="ms-3">
                                    <h6 class="mb-0 text-muted">Voting</h6>
                                    <h4 class="mb-0 fw-semibold">{{ number_format($totalVotes, 0, ',', '.') }}</h4>
                                    <small class="text-muted d-block">
                                        {{ $votePaidCount }} PAID &middot; {{ $votePendingCount }} pending
                                        @if($activeBooster)
                                            &middot; <span class="badge bg-danger">x{{ $activeBooster->vote_multiplier }}</span>
                                        @endif
                                    </small>
                                    @if($voteStatus === 'berjalan')
                                        <span class="badge bg-success-subtle text-success border border-success-subtle mt-1">
                                            <i class="ti ti-clock me-1"></i>Berjalan{{ $voteTimeRemaining ? ' · sisa ' . $voteTimeRemaining : '' }}
                                        </span>
                                    @elseif($voteStatus === 'belum')
                                        <span class="badge bg-info-subtle text-info border border-info-subtle mt-1">Belum Dimulai</span>
                                    @elseif($voteStatus === 'selesai')
                                        <span class="badge bg-secondary-subtle text-secondary mt-1">Selesai</span>
                                    @else
                                        <span class="badge bg-secondary-subtle text-secondary mt-1">Nonaktif</span>
                                    @endif
                                </div>
                            </div>
                        </div>
                        <div class="card-footer bg-transparent border-0 pt-0 pb-2 text-end">
                            <a href="{{ route('eventner.vote-results.index') }}" class="small text-decoration-none">Kelola <i class="ti ti-arrow-right"></i></a>
                        </div>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="card bg-info-subtle shadow-none h-100 mb-0">
                        <div class="card-body">
                            <div class="d-flex align-items-center">
                                <div class="bg-info text-white rounded-circle p-3 d-flex align-items-center justify-content-center" style="width: 50px; height: 50px;">
                                    <i class="ti ti-ticket fs-6"></i>
                                </div>
                                <div class="ms-3">
                                    <h6 class="mb-0 text-muted">Tiket Terjual</h6>
                                    <h4 class="mb-0 fw-semibold">{{ number_format($ticketsSold, 0, ',', '.') }}</h4>
                                    @if($eventner->ticket_active)
                                        <small class="text-muted">{{ $ticketsCheckedIn }} check-in &middot; Rp {{ $fmt($ticketRevenue) }}</small>
                                    @else
                                        <small class="text-muted">Tidak diaktifkan</small>
                                    @endif
                                </div>
                            </div>
                        </div>
                        <div class="card-footer bg-transparent border-0 pt-0 pb-2 text-end">
                            <a href="{{ route('eventner.tickets.index') }}" class="small text-decoration-none">Kelola <i class="ti ti-arrow-right"></i></a>
                        </div>
                    </div>
                </div>
            </div>

            {{-- KPI Row 2: Modul lain --}}
            <div class="row g-3 mb-4">
                <div class="col-md-3 col-6">
                    <div class="card w-100 h-100 mb-0">
                        <div class="card-body py-3 px-3">
                            <div class="d-flex align-items-center justify-content-between">
                                <div>
                                    <small class="text-muted d-block">Juri</small>
                                    <span class="fw-semibold fs-4">{{ $totalJudges }}</span>
                                    <small class="d-block {{ $formatNilaiReady ? 'text-success' : 'text-warning' }}">
                                        {{ $formatNilaiReady ? 'Format nilai siap' : 'Format nilai kosong' }}
                                    </small>
                                </div>
                                <i class="ti ti-gavel text-muted fs-5"></i>
                            </div>
                        </div>
                        <div class="card-footer bg-transparent border-0 pt-0 pb-2 text-end">
                            <a href="{{ route('eventner.judges.index') }}" class="small text-decoration-none">Kelola <i class="ti ti-arrow-right"></i></a>
                        </div>
                    </div>
                </div>
                <div class="col-md-3 col-6">
                    <div class="card w-100 h-100 mb-0">
                        <div class="card-body py-3 px-3">
                            <div class="d-flex align-items-center justify-content-between">
                                <div>
                                    <small class="text-muted d-block">Kategori Lomba</small>
                                    <span class="fw-semibold fs-4">{{ $totalCategories }}</span>
                                    <small class="d-block text-muted">
                                        {{ $kuotaTotal > 0 ? $kuotaFilled . '/' . $kuotaTotal . ' kuota terisi' : 'Kuota belum diset' }}
                                    </small>
                                </div>
                                <i class="ti ti-category text-muted fs-5"></i>
                            </div>
                        </div>
                        <div class="card-footer bg-transparent border-0 pt-0 pb-2 text-end">
                            <a href="{{ route('eventner.competition-categories.index') }}" class="small text-decoration-none">Kelola <i class="ti ti-arrow-right"></i></a>
                        </div>
                    </div>
                </div>
                <div class="col-md-3 col-6">
                    <div class="card w-100 h-100 mb-0">
                        <div class="card-body py-3 px-3">
                            <div class="d-flex align-items-center justify-content-between">
                                <div>
                                    <small class="text-muted d-block">Undian</small>
                                    <span class="fw-semibold fs-4">{{ $drawnTotal }}/{{ $drawnGrandTotal }}</span>
                                    <small class="d-block text-muted">peserta sudah diundi</small>
                                </div>
                                <i class="ti ti-arrows-shuffle text-muted fs-5"></i>
                            </div>
                        </div>
                        <div class="card-footer bg-transparent border-0 pt-0 pb-2 text-end">
                            <a href="{{ route('eventner.drawing.index') }}" class="small text-decoration-none">Kelola <i class="ti ti-arrow-right"></i></a>
                        </div>
                    </div>
                </div>
                <div class="col-md-3 col-6">
                    <div class="card w-100 h-100 mb-0">
                        <div class="card-body py-3 px-3">
                            <div class="d-flex align-items-center justify-content-between">
                                <div>
                                    <small class="text-muted d-block">Skoring</small>
                                    <span class="fw-semibold fs-4">{{ $participantTotal > 0 ? $scoredTotal . '/' . $participantTotal : '0' }}</span>
                                    <small class="d-block text-muted">peserta dinilai juri</small>
                                </div>
                                <i class="ti ti-checklist text-muted fs-5"></i>
                            </div>
                        </div>
                        <div class="card-footer bg-transparent border-0 pt-0 pb-2 text-end">
                            <a href="{{ route('eventner.scoring.index') }}" class="small text-decoration-none">Kelola <i class="ti ti-arrow-right"></i></a>
                        </div>
                    </div>
                </div>
            </div>

            {{-- Event Meta Strip --}}
            <div class="card w-100 shadow-none bg-body-tertiary border mb-4">
                <div class="card-body py-3 px-4">
                    <div class="d-flex flex-wrap gap-4 align-items-center">
                        <div>
                            <small class="text-muted d-block">Kategori Lomba</small>
                            <span class="fw-semibold">{{ $totalCategories }}</span>
                        </div>
                        <div>
                            <small class="text-muted d-block">Juri</small>
                            <span class="fw-semibold">{{ $totalJudges }}</span>
                        </div>
                        <div>
                            <small class="text-muted d-block">Pendaftaran</small>
                            <span class="fw-semibold">s/d {{ $eventner->tanggal_pendaftaran ?? '-' }}</span>
                        </div>
                        <div>
                            <small class="text-muted d-block">Hari-H</small>
                            <span class="fw-semibold">
                                {{ $eventner->tanggal ? \Carbon\Carbon::parse($eventner->tanggal)->translatedFormat('d M Y') : '-' }}
                                @if($daysUntilEvent !== null)
                                    @if($daysUntilEvent > 1)
                                        <span class="badge bg-primary-subtle text-primary">{{ $daysUntilEvent }} hari lagi</span>
                                    @elseif($daysUntilEvent === 1)
                                        <span class="badge bg-warning-subtle text-warning">Besok!</span>
                                    @elseif($daysUntilEvent === 0)
                                        <span class="badge bg-danger-subtle text-danger">Hari ini!</span>
                                    @else
                                        <span class="badge bg-secondary-subtle text-secondary">Sudah lewat</span>
                                    @endif
                                @endif
                            </span>
                        </div>
                        <div>
                            <small class="text-muted d-block">Voting</small>
                            <span class="fw-semibold">
                                {{ $eventner->vote_start || $eventner->vote_end ? $eventner->vote_start?->translatedFormat('d M') . ' - ' . $eventner->vote_end?->translatedFormat('d M Y') : '-' }}
                                @if($voteStatus === 'berjalan')
                                    <span class="badge bg-success-subtle text-success">Berjalan</span>
                                @elseif($voteStatus === 'belum')
                                    <span class="badge bg-info-subtle text-info">Belum</span>
                                @elseif($voteStatus === 'selesai')
                                    <span class="badge bg-secondary-subtle text-secondary">Selesai</span>
                                @else
                                    <span class="badge bg-secondary-subtle text-secondary">Nonaktif</span>
                                @endif
                            </span>
                        </div>
                        @if($eventner->ticket_active)
                            <div>
                                <small class="text-muted d-block">Tiket</small>
                                <span class="fw-semibold">s/d {{ $eventner->ticket_end?->translatedFormat('d M Y') ?? '-' }}</span>
                            </div>
                        @endif
                        <div class="ms-auto">
                            <a href="{{ $eventner->publicUrl('detail') }}" target="_blank" class="btn btn-sm btn-outline-primary">
                                <i class="ti ti-external-link"></i> Laman Publik
                            </a>
                        </div>
                    </div>
                </div>
            </div>

            {{-- Charts Row --}}
            <div class="row g-4 mb-4">
                {{-- Scoring Progress --}}
                <div class="col-lg-4">
                    <div class="card w-100 h-100 mb-0">
                        <div class="card-body p-4">
                            <div class="mb-3">
                                <h5 class="card-title fw-semibold mb-1">Progress Scoring per Kategori</h5>
                                <p class="text-muted small mb-0">Jumlah peserta yang telah dinilai juri.</p>
                            </div>
                            @forelse($scoringProgress as $progress)
                                <div class="mb-3">
                                    <div class="d-flex justify-content-between mb-1">
                                        <span class="fw-semibold fs-3">{{ $progress['name'] }}</span>
                                        <span class="text-muted fs-3">{{ $progress['scored'] }}/{{ $progress['total'] }}</span>
                                    </div>
                                    <div class="progress" style="height: 8px;">
                                        @php $color = $progress['percentage'] >= 100 ? 'success' : ($progress['percentage'] >= 50 ? 'primary' : 'warning'); @endphp
                                        <div class="progress-bar bg-{{ $color }}" role="progressbar" style="width: {{ $progress['percentage'] }}%" aria-valuenow="{{ $progress['percentage'] }}" aria-valuemin="0" aria-valuemax="100"></div>
                                    </div>
                                    <div class="text-end"><small class="text-muted">{{ $progress['percentage'] }}%</small></div>
                                </div>
                            @empty
                                <div class="text-center text-muted py-4">
                                    <i class="ti ti-chart-donut-3 fs-10 text-muted d-block mb-2"></i>
                                    <p class="mb-0">Belum ada data penilaian.</p>
                                </div>
                            @endforelse
                        </div>
                    </div>
                </div>

                {{-- Revenue Chart --}}
                <div class="col-lg-4">
                    <div class="card w-100 h-100 mb-0">
                        <div class="card-body p-4">
                            <div class="d-flex justify-content-between align-items-start gap-2 mb-3">
                                <div>
                                    <h5 class="card-title fw-semibold mb-1">Revenue 30 Hari Terakhir</h5>
                                    <p class="text-muted small mb-0">Pemasukan dari voting dan tiket.</p>
                                </div>
                                <span class="badge bg-success-subtle text-success text-nowrap">Rp {{ number_format($totalRevenue, 0, ',', '.') }}</span>
                            </div>
                            <div style="position: relative; height: 250px;">
                                <canvas id="revenueChart"></canvas>
                            </div>
                        </div>
                    </div>
                </div>

                {{-- Top Participants --}}
                <div class="col-lg-4">
                    <div class="card w-100 h-100 mb-0">
                        <div class="card-body p-4">
                            <div class="d-flex justify-content-between align-items-start gap-2 mb-3">
                                <div>
                                    <h5 class="card-title fw-semibold mb-1">Top 10 Peserta</h5>
                                    <p class="text-muted small mb-0">Peringkat sementara berdasarkan skor.</p>
                                </div>
                                @if($categories->count() > 1)
                                    <select class="form-select form-select-sm w-auto" wire:model.live="selectedChartCategory" aria-label="Pilih kategori Top 10 Peserta">
                                        @foreach($categories as $cat)
                                            <option value="{{ $cat->id }}">{{ $cat->full_name }}</option>
                                        @endforeach
                                    </select>
                                @endif
                            </div>
                            <div style="position: relative; height: 250px;">
                                <canvas id="topParticipantsChart"></canvas>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="row g-4">
                <!-- Left Column -->
                <div class="col-lg-8">
                    <!-- Categories Table -->
                    <div class="card w-100 mb-4">
                        <div class="card-header bg-transparent border-bottom py-3 px-4">
                            <h5 class="card-title fw-semibold mb-1">Status Kuota Lomba</h5>
                            <p class="text-muted small mb-0">Ringkasan ketersediaan kuota untuk setiap kategori lomba.</p>
                        </div>
                        <div class="card-body p-0">
                            <div class="table-responsive">
                                <table class="table table-hover align-middle mb-0">
                                    <thead class="table-light">
                                        <tr>
                                            <th class="border-bottom-0 ps-4"><h6 class="fw-semibold mb-0">Nama Kategori</h6></th>
                                            <th class="border-bottom-0"><h6 class="fw-semibold mb-0">Pelaksanaan</h6></th>
                                            <th class="border-bottom-0 text-center"><h6 class="fw-semibold mb-0">Kuota (Terisi)</h6></th>
                                            <th class="border-bottom-0 text-center"><h6 class="fw-semibold mb-0">Status</h6></th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @forelse($categories as $category)
                                            @php
                                                $regCount = $category->registrations_count;
                                                $kuota = $category->kuota ?: 0;
                                                $percent = $kuota > 0 ? ($regCount / $kuota) * 100 : 0;
                                            @endphp
                                            <tr>
                                                <td class="ps-4">
                                                    <span class="fw-semibold text-body">{{ $category->full_name }}</span>
                                                </td>
                                                <td>{{ $category->tanggal_pelaksanaan ?: '-' }}</td>
                                                <td>
                                                    <div class="text-center mb-1">
                                                        <small>{{ $regCount }} / {{ $kuota }}</small>
                                                    </div>
                                                    <div class="progress" style="height: 4px;">
                                                        <div class="progress-bar bg-primary" role="progressbar" style="width: {{ $percent }}%"></div>
                                                    </div>
                                                </td>
                                                <td class="text-center">
                                                    @if($kuota > 0 && $regCount >= $kuota)
                                                        <span class="badge bg-danger-subtle text-danger">Full</span>
                                                    @else
                                                        <span class="badge bg-success-subtle text-success">Open</span>
                                                    @endif
                                                </td>
                                            </tr>
                                        @empty
                                            <tr>
                                                <td colspan="4" class="text-center py-4 text-muted">
                                                    <i class="ti ti-category fs-10 text-muted d-block mb-2"></i>
                                                    Belum ada kategori lomba.
                                                </td>
                                            </tr>
                                        @endforelse
                                    </tbody>
                                </table>
                            </div>
                        </div>
                        <div class="card-footer bg-transparent border-top text-center py-3">
                            <a href="{{ route('eventner.competition-categories.index') }}" class="btn btn-sm btn-outline-secondary">Kelola Kategori <i class="ti ti-arrow-right ms-1"></i></a>
                        </div>
                    </div>

                    <!-- Recent Registrations -->
                    <div class="card w-100 mb-4">
                        <div class="card-header bg-transparent border-bottom py-3 px-4 d-flex justify-content-between align-items-center">
                            <div>
                                <h5 class="card-title fw-semibold mb-1">Pendaftar Terbaru</h5>
                                <p class="text-muted small mb-0">Daftar pasukan yang paling baru mendaftar.</p>
                            </div>
                            <span class="badge bg-info-subtle text-info">10 Terakhir</span>
                        </div>
                        <div class="card-body p-0">
                            <div class="table-responsive">
                                <table class="table align-middle mb-0">
                                    <thead class="table-light">
                                        <tr>
                                            <th class="border-bottom-0 ps-4"><h6 class="fw-semibold mb-0">Sekolah</h6></th>
                                            <th class="border-bottom-0"><h6 class="fw-semibold mb-0">Kategori</h6></th>
                                            <th class="border-bottom-0"><h6 class="fw-semibold mb-0">Tanggal</h6></th>
                                            <th class="border-bottom-0 text-center"><h6 class="fw-semibold mb-0">Berkas</h6></th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @forelse($recentRegistrations as $registration)
                                            <tr>
                                                <td class="ps-4">
                                                    <h6 class="mb-0 fw-semibold">{{ $registration->display_name }}</h6>
                                                    <span class="text-muted fs-2">{{ $registration->npsn }}</span>
                                                </td>
                                                <td>{{ $registration->competitionCategory->full_name }}</td>
                                                <td class="fs-2 text-muted">{{ $registration->created_at->format('d/m/Y H:i') }}</td>
                                                <td class="text-center">
                                                    @if(in_array($registration->status_berkas, ['Terverifikasi', 'confirmed']))
                                                        <span class="badge bg-success-subtle text-success">Verified</span>
                                                    @elseif($registration->status_berkas == 'Ditolak')
                                                        <span class="badge bg-danger-subtle text-danger">Rejected</span>
                                                    @elseif($registration->status_berkas == 'Menunggu')
                                                        <span class="badge bg-warning-subtle text-warning">Menunggu</span>
                                                    @else
                                                        <span class="badge bg-secondary-subtle text-secondary">Booking</span>
                                                    @endif
                                                </td>
                                            </tr>
                                        @empty
                                            <tr>
                                                <td colspan="4" class="text-center py-4 text-muted">
                                                    <i class="ti ti-users fs-10 text-muted d-block mb-2"></i>
                                                    Belum ada pendaftaran.
                                                </td>
                                            </tr>
                                        @endforelse
                                    </tbody>
                                </table>
                            </div>
                        </div>
                        <div class="card-footer bg-transparent border-top text-center py-3">
                            <a href="{{ route('eventner.participants.index') }}" class="btn btn-sm btn-outline-secondary">Lihat Semua Peserta <i class="ti ti-arrow-right ms-1"></i></a>
                        </div>
                    </div>
                </div>

                <!-- Right Column -->
                <div class="col-lg-4">
                    {{-- Check-in mini-panel --}}
                    <div class="card w-100 mb-4">
                        <div class="card-body p-4">
                            <div class="d-flex justify-content-between align-items-start gap-2 mb-3">
                                <div>
                                    <h5 class="card-title fw-semibold mb-1">
                                        <i class="ti ti-scan me-2 text-info"></i>Check-in Tiket
                                    </h5>
                                    <p class="text-muted small mb-0">Pantauan kehadiran penonton di gerbang.</p>
                                </div>
                                @if($eventner->checkin_token)
                                    <a href="{{ event_url($eventner, 'checkin.scan', ['token' => $eventner->checkin_token]) }}" target="_blank" class="btn btn-sm btn-info text-nowrap">
                                        <i class="ti ti-scan me-1"></i> Scan
                                    </a>
                                @else
                                    <a href="{{ route('eventner.tickets.settings') }}" class="btn btn-sm btn-outline-info text-nowrap">
                                        <i class="ti ti-settings me-1"></i> Aktifkan
                                    </a>
                                @endif
                            </div>
                            <div class="d-flex align-items-center justify-content-between">
                                <div>
                                    <small class="text-muted d-block">Check-in hari ini</small>
                                    <span class="fw-semibold fs-3">{{ $checkinsToday }}</span>
                                </div>
                                <div class="text-end">
                                    <small class="text-muted d-block">Total terjual</small>
                                    <span class="fw-semibold fs-3">{{ $ticketsSold }}</span>
                                </div>
                            </div>
                            @if($ticketsSold > 0)
                                @php $checkinPercent = round(($ticketsCheckedIn / $ticketsSold) * 100); @endphp
                                <div class="progress mt-2" style="height: 6px;">
                                    <div class="progress-bar bg-info" style="width: {{ $checkinPercent }}%"></div>
                                </div>
                                <small class="text-muted">{{ $ticketsCheckedIn }}/{{ $ticketsSold }} tiket check-in ({{ $checkinPercent }}%)</small>
                            @endif
                        </div>
                    </div>

                    {{-- Drawing Results Summary --}}
                    <div class="card w-100 mb-4">
                    <div class="card-header bg-transparent border-bottom py-3 px-4 d-flex justify-content-between align-items-center flex-wrap gap-2">
                        <div>
                            <h5 class="card-title fw-semibold mb-1">
                                <i class="ti ti-arrows-shuffle me-2"></i>Hasil Pengundian
                            </h5>
                            <p class="text-muted small mb-0">Progress pengundian nomor urut tampil.</p>
                        </div>
                        <div class="d-flex gap-2">
                            <a href="{{ route('eventner.drawing.index') }}" class="btn btn-sm btn-outline-secondary">Kelola <i class="ti ti-arrow-right ms-1"></i></a>
                            <a href="{{ event_url($eventner, 'drawing.spin') }}" target="_blank" class="btn btn-sm btn-primary">
                                <i class="ti ti-arrows-shuffle me-1"></i> Layar Spin
                            </a>
                        </div>
                    </div>
                    <div class="card-body p-0">
                        <div class="table-responsive">
                            @php
                                $drawingData = $this->drawingData;
                            @endphp
                            <table class="table align-middle mb-0">
                                <thead class="table-light">
                                    <tr>
                                        <th class="border-bottom-0 ps-4">
                                            <h6 class="fw-semibold mb-0">Kategori</h6>
                                        </th>
                                        <th class="border-bottom-0 text-center" width="150px">
                                            <h6 class="fw-semibold mb-0">Progress</h6>
                                        </th>
                                        <th class="border-bottom-0 text-center" width="80px">
                                            <h6 class="fw-semibold mb-0">Status</h6>
                                        </th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @forelse($drawingData as $dd)
                                        @php
                                            $drawPercent = $dd['total'] > 0 ? ($dd['drawn'] / $dd['total']) * 100 : 0;
                                        @endphp
                                        <tr>
                                            <td class="ps-4">
                                                <span class="fw-semibold">{{ $dd['name'] }}</span>
                                            </td>
                                            <td>
                                                <div class="d-flex align-items-center gap-2">
                                                    <div class="progress flex-grow-1" style="height: 6px;">
                                                        <div class="progress-bar bg-primary" style="width: {{ $drawPercent }}%"></div>
                                                    </div>
                                                    <small class="text-muted text-nowrap">{{ $dd['drawn'] }}/{{ $dd['total'] }}</small>
                                                </div>
                                            </td>
                                            <td class="text-center">
                                                @if($drawPercent >= 100)
                                                    <span class="badge bg-success-subtle text-success">Selesai</span>
                                                @elseif($dd['drawn'] > 0)
                                                    <span class="badge bg-warning-subtle text-warning">{{ round($drawPercent) }}%</span>
                                                @else
                                                    <span class="badge bg-secondary-subtle text-secondary">Belum</span>
                                                @endif
                                            </td>
                                        </tr>
                                    @empty
                                        <tr>
                                            <td colspan="3" class="text-center py-4 text-muted">
                                                <i class="ti ti-arrows-shuffle fs-10 text-muted d-block mb-2"></i>
                                                Tidak ada kategori lomba.
                                            </td>
                                        </tr>
                                    @endforelse
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>

                    {{-- Map Section --}}
                    <div class="card w-100 mb-4">
                        <div class="card-body p-4">
                            <div class="mb-3">
                                <h5 class="card-title fw-semibold mb-1">Lokasi Venue</h5>
                                <p class="text-muted small mb-0">Titik koordinat pelaksanaan perlombaan.</p>
                            </div>
                            @if($eventner->latitude && $eventner->longitude)
                                <div class="rounded overflow-hidden mb-3 border">
                                    <iframe
                                        width="100%"
                                        height="250"
                                        frameborder="0"
                                        scrolling="no"
                                        marginheight="0"
                                        marginwidth="0"
                                        src="https://maps.google.com/maps?q={{ $eventner->latitude }},{{ $eventner->longitude }}&hl=id&z=15&output=embed">
                                    </iframe>
                                </div>
                                <a href="https://www.google.com/maps/search/?api=1&query={{ $eventner->latitude }},{{ $eventner->longitude }}" target="_blank" class="btn btn-primary w-100">
                                    <i class="ti ti-navigation me-2"></i> Buka Google Maps
                                </a>
                            @else
                                <div class="bg-body-tertiary rounded p-4 text-center border">
                                    <i class="ti ti-map-off fs-10 text-muted d-block mb-2"></i>
                                    <p class="mb-0 text-muted">Koordinat lokasi belum diset.</p>
                                    <a href="{{ route('eventner.profile.index') }}" class="btn btn-sm btn-outline-primary mt-2">Setel Lokasi</a>
                                </div>
                            @endif
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

@assets
    <script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.7/dist/chart.umd.min.js"></script>
@endassets

@script
<script>
    // Revenue Chart
    const revenueCtx = document.getElementById('revenueChart');
    if (revenueCtx) {
        const revenueData = @json($revenueData);
        new Chart(revenueCtx, {
            type: 'bar',
            data: {
                labels: revenueData.map(d => d.date),
                datasets: [{
                    label: 'Voting',
                    data: revenueData.map(d => d.vote),
                    backgroundColor: 'rgba(94, 126, 210, 0.7)',
                    borderRadius: 4,
                }, {
                    label: 'Tiket',
                    data: revenueData.map(d => d.ticket),
                    backgroundColor: 'rgba(41, 182, 115, 0.7)',
                    borderRadius: 4,
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: { position: 'bottom', labels: { boxWidth: 12, padding: 10 } },
                },
                scales: {
                    y: {
                        beginAtZero: true,
                        ticks: {
                            callback: function(value) {
                                if (value >= 1000000) return 'Rp ' + (value/1000000).toFixed(1) + 'jt';
                                if (value >= 1000) return 'Rp ' + (value/1000).toFixed(0) + 'rb';
                                return 'Rp ' + value;
                            }
                        }
                    },
                    x: { ticks: { maxRotation: 45, maxTicksLimit: 15, font: { size: 10 } } }
                }
            }
        });
    }

    // Top Participants Chart
    const topCtx = document.getElementById('topParticipantsChart');
    if (topCtx) {
        const topData = @json($topParticipants);
        const colors = [
            'rgba(255, 193, 7, 0.8)',   // gold
            'rgba(173, 181, 189, 0.8)',  // silver
            'rgba(205, 127, 50, 0.8)',   // bronze
            'rgba(94, 126, 210, 0.6)',
            'rgba(41, 182, 115, 0.6)',
            'rgba(252, 143, 0, 0.6)',
            'rgba(239, 83, 80, 0.6)',
            'rgba(103, 58, 183, 0.6)',
            'rgba(0, 188, 212, 0.6)',
            'rgba(121, 134, 203, 0.6)',
        ];
        new Chart(topCtx, {
            type: 'bar',
            data: {
                labels: topData.map(d => d.name.length > 15 ? d.name.substring(0,15)+'...' : d.name),
                datasets: [{
                    label: 'Total Skor',
                    data: topData.map(d => d.total),
                    backgroundColor: colors.slice(0, topData.length),
                    borderRadius: 4,
                }]
            },
            options: {
                indexAxis: 'y',
                responsive: true,
                maintainAspectRatio: false,
                plugins: { legend: { display: false } },
                scales: {
                    x: { beginAtZero: true },
                    y: { ticks: { font: { size: 11 } } }
                }
            }
        });
    }
</script>
@endscript
