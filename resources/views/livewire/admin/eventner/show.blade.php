<div>
    <div class="row">
        <div class="col-12">
            <!-- Header & Breadcrumb -->
            <div class="card bg-info-subtle shadow-none position-relative overflow-hidden mb-4">
                <div class="card-body px-4 py-3">
                    <div class="row align-items-center">
                        <div class="col-9">
                            <h4 class="fw-semibold mb-1">Detail Event: {{ $eventner->nama_event }}</h4>
                            <div class="d-flex align-items-center gap-2 flex-wrap mb-2">
                                @php $approvedBy = $eventner->approvedBy; @endphp
                                @if($eventner->status === 'approved')
                                    <span class="badge bg-success fs-2"><i class="ti ti-circle-check me-1"></i>Disetujui</span>
                                    @if($approvedBy)
                                        <span class="text-muted fs-2">oleh {{ $approvedBy->name }} &bull; {{ $eventner->approved_at?->format('d M Y H:i') }}</span>
                                    @endif
                                @elseif($eventner->status === 'rejected')
                                    <span class="badge bg-danger fs-2"><i class="ti ti-circle-x me-1"></i>Ditolak</span>
                                @else
                                    <span class="badge bg-warning text-dark fs-2"><i class="ti ti-hourglass me-1"></i>Menunggu Persetujuan</span>
                                @endif
                                @if($eventner->registration_status === 'open')
                                    <span class="badge bg-success-subtle text-success fs-2">Pendaftaran Buka</span>
                                @else
                                    <span class="badge bg-danger-subtle text-danger fs-2">Pendaftaran Tutup</span>
                                @endif
                                @if($eventner->is_verified)
                                    <span class="badge bg-primary-subtle text-primary fs-2"><i class="ti ti-discount-check me-1"></i>Penyelenggara Terverifikasi</span>
                                    @if($eventner->verifiedBy)
                                        <span class="text-muted fs-2">oleh {{ $eventner->verifiedBy->name }} &bull; {{ $eventner->verified_at?->format('d M Y H:i') }}</span>
                                    @endif
                                @endif
                                @if($eventner->is_featured)
                                    <span class="badge bg-warning-subtle text-warning fs-2"><i class="ti ti-star-filled me-1"></i>Featured Landing</span>
                                @endif
                            </div>
                            @if($eventner->status === 'rejected' && $eventner->rejection_reason)
                                <div class="alert alert-danger py-2 px-3 mb-2 fs-2 border-0 bg-danger-subtle text-danger">Alasan penolakan: {{ $eventner->rejection_reason }}</div>
                            @endif
                            <nav aria-label="breadcrumb">
                                <ol class="breadcrumb">
                                    <li class="breadcrumb-item">
                                        <a class="text-muted text-decoration-none" href="{{ route('admin.eventner.index') }}">Eventner</a>
                                    </li>
                                    <li class="breadcrumb-item" aria-current="page">Detail</li>
                                </ol>
                            </nav>
                        </div>
                        <div class="col-3">
                            <div class="text-center mb-n5">
                                <img src="{{ asset('templates/assets/images/breadcrumb/ChatBc.png') }}" alt="" class="img-fluid mb-n4" />
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Dashboard Stats -->
            <div class="row mb-4">
                <div class="col-md-3">
                    <div class="card bg-primary-subtle shadow-none">
                        <div class="card-body">
                            <div class="d-flex align-items-center">
                                <div class="bg-primary text-white rounded-circle p-3 d-flex align-items-center justify-content-center" style="width: 50px; height: 50px;">
                                    <i class="ti ti-users fs-6"></i>
                                </div>
                                <div class="ms-3">
                                    <h6 class="mb-0 text-muted">Total Pendaftar</h6>
                                    <h4 class="mb-0 fw-semibold">{{ $totalRegistrations }}</h4>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="card bg-success-subtle shadow-none">
                        <div class="card-body">
                            <div class="d-flex align-items-center">
                                <div class="bg-success text-white rounded-circle p-3 d-flex align-items-center justify-content-center" style="width: 50px; height: 50px;">
                                    <i class="ti ti-wallet fs-6"></i>
                                </div>
                                <div class="ms-3">
                                    <h6 class="mb-0 text-muted">Total Pendapatan</h6>
                                    <h4 class="mb-0 fw-semibold">Rp {{ number_format($totalRevenue, 0, ',', '.') }}</h4>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="card bg-warning-subtle shadow-none">
                        <div class="card-body">
                            <div class="d-flex align-items-center">
                                <div class="bg-warning text-white rounded-circle p-3 d-flex align-items-center justify-content-center" style="width: 50px; height: 50px;">
                                    <i class="ti ti-category fs-6"></i>
                                </div>
                                <div class="ms-3">
                                    <h6 class="mb-0 text-muted">Total Kategori</h6>
                                    <h4 class="mb-0 fw-semibold">{{ $totalCategories }}</h4>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="card bg-secondary-subtle shadow-none">
                        <div class="card-body">
                            <div class="d-flex align-items-center">
                                <div class="bg-secondary text-white rounded-circle p-3 d-flex align-items-center justify-content-center" style="width: 50px; height: 50px;">
                                    <i class="ti ti-user-check fs-6"></i>
                                </div>
                                <div class="ms-3">
                                    <h6 class="mb-0 text-muted">Total Juri</h6>
                                    <h4 class="mb-0 fw-semibold">{{ $totalJudges }}</h4>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Tautan Sub-laman -->
            <div class="card mb-4">
                <div class="card-body py-3">
                    <div class="d-flex align-items-center gap-2 flex-wrap">
                        <span class="fw-semibold text-muted me-2"><i class="ti ti-eye me-1"></i>Detail seluruh informasi:</span>
                        <a href="{{ route('admin.eventner.penilaian', $eventner->id) }}" class="btn btn-sm btn-outline-primary">
                            <i class="ti ti-checklist me-1"></i>Rubrik Penilaian
                        </a>
                        <a href="{{ route('admin.eventner.struktur', $eventner->id) }}" class="btn btn-sm btn-outline-primary">
                            <i class="ti ti-sitemap me-1"></i>Struktur & Juri
                        </a>
                        <a href="{{ route('admin.eventner.modul', $eventner->id) }}" class="btn btn-sm btn-outline-primary">
                            <i class="ti ti-layout-grid me-1"></i>Modul (Data Lengkap)
                        </a>
                        <a href="{{ route('admin.eventner.aktivitas', $eventner->id) }}" class="btn btn-sm btn-outline-primary">
                            <i class="ti ti-history me-1"></i>Aktivitas
                        </a>
                    </div>
                </div>
            </div>

            <!-- Status Modul per Fitur -->
            <div class="card mb-4">
                <div class="card-header bg-white d-flex justify-content-between align-items-center">
                    <h5 class="card-title fw-semibold mb-0">Status Modul Event</h5>
                    <span class="text-muted fs-2"><i class="ti ti-lock me-1"></i>= terkunci sesuai paket</span>
                </div>
                <div class="card-body">
                    <div class="row g-3">
                        @foreach($this->featureStatuses as $key => $mod)
                            <div class="col-md-4 col-xl-3">
                                <div class="border rounded-3 p-3 h-100 {{ $mod['locked'] ? 'bg-light' : '' }}">
                                    <div class="d-flex align-items-center justify-content-between mb-2">
                                        <div class="d-flex align-items-center gap-2">
                                            <i class="ti {{ $mod['icon'] }} {{ $mod['locked'] ? 'text-muted' : 'text-primary' }} fs-5"></i>
                                            <span class="fw-semibold {{ $mod['locked'] ? 'text-muted' : '' }}">{{ $mod['label'] }}</span>
                                        </div>
                                        @if($mod['locked'])
                                            <i class="ti ti-lock text-muted" title="Terkunci — tidak termasuk paket"></i>
                                        @else
                                            <i class="ti ti-circle-check text-success" title="Terbuka"></i>
                                        @endif
                                    </div>
                                    <div class="mb-1">
                                        <span class="fw-semibold fs-5">{{ $mod['count'] }}</span>
                                        <span class="text-muted fs-2">{{ $mod['count_label'] }}</span>
                                    </div>
                                    @if($mod['meta'])
                                        <div class="fs-2 text-muted">{{ $mod['meta'] }}</div>
                                    @endif
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>
            </div>

            <div class="row">
                <!-- Left Column -->
                <div class="col-lg-8">
                    <!-- Event Info -->
                    <div class="card">
                        <div class="card-header bg-white">
                            <h5 class="card-title fw-semibold mb-0">Informasi Event</h5>
                        </div>
                        <div class="card-body">
                            <div class="row">
                                <div class="col-md-4 text-center mb-4 mb-md-0">
                                    @if($eventner->logo_event)
                                        <img src="{{ Storage::url($eventner->logo_event) }}" class="img-fluid rounded border p-2" style="max-height: 150px;">
                                    @else
                                        <div class="bg-light rounded p-5 text-center">
                                            <i class="ti ti-photo fs-9 text-muted"></i>
                                            <p class="mb-0 text-muted mt-2">No Logo</p>
                                        </div>
                                    @endif
                                    <div class="mt-3 d-flex flex-column gap-2">
                                        <a href="{{ event_url($eventner, 'detail') }}" target="_blank" class="btn btn-sm btn-outline-primary">
                                            <i class="ti ti-external-link"></i> Lihat Laman Publik
                                        </a>
                                        <button wire:click="toggleVerification"
                                                class="btn btn-sm {{ $eventner->is_verified ? 'btn-outline-danger' : 'btn-outline-success' }}">
                                            <i class="ti {{ $eventner->is_verified ? 'ti-circle-x' : 'ti-discount-check' }} me-1"></i>
                                            {{ $eventner->is_verified ? 'Cabut Verifikasi' : 'Verifikasi Penyelenggara' }}
                                        </button>
                                        @if($eventner->status === 'approved')
                                            <button wire:click="toggleFeatured"
                                                    class="btn btn-sm {{ $eventner->is_featured ? 'btn-warning' : 'btn-outline-warning' }}">
                                                <i class="ti {{ $eventner->is_featured ? 'ti-star-filled' : 'ti-star' }} me-1"></i>
                                                {{ $eventner->is_featured ? 'Hapus dari Featured' : 'Jadikan Featured Landing' }}
                                            </button>
                                        @endif
                                    </div>
                                </div>
                                <div class="col-md-8">
                                    <ul class="list-group list-group-flush">
                                        <li class="list-group-item d-flex justify-content-between align-items-center px-0">
                                            <span class="text-muted">Penyelenggara</span>
                                            <span class="fw-semibold">{{ $eventner->diselenggarakan_oleh }}</span>
                                        </li>
                                        <li class="list-group-item d-flex justify-content-between align-items-center px-0">
                                            <span class="text-muted">Tingkat Perlombaan</span>
                                            <span class="badge bg-primary rounded-pill">{{ $eventner->tingkat_perlombaan }}</span>
                                        </li>
                                        <li class="list-group-item d-flex justify-content-between align-items-center px-0">
                                            <span class="text-muted">Tanggal Pelaksanaan</span>
                                            <span class="fw-semibold">
                                                @if($eventner->tanggal_akhir)
                                                    {{ \Carbon\Carbon::parse($eventner->tanggal)->format('d M') }} - {{ \Carbon\Carbon::parse($eventner->tanggal_akhir)->format('d F Y') }}
                                                @else
                                                    {{ \Carbon\Carbon::parse($eventner->tanggal)->format('d F Y') }}
                                                @endif
                                            </span>
                                        </li>
                                        <li class="list-group-item d-flex justify-content-between align-items-center px-0">
                                            <span class="text-muted">Batas Pendaftaran</span>
                                            <span class="fw-semibold text-danger">{{ $eventner->tanggal_pendaftaran }}</span>
                                        </li>
                                        <li class="list-group-item d-flex justify-content-between align-items-center px-0">
                                            <span class="text-muted">Venue / Lokasi</span>
                                            <span class="fw-semibold text-end">{{ $eventner->venue }}, {{ $eventner->lokasi }}</span>
                                        </li>
                                        <li class="list-group-item d-flex justify-content-between align-items-center px-0">
                                            <span class="text-muted">Technical Meeting</span>
                                            <span class="fw-semibold">{{ $eventner->technical_meeting }}</span>
                                        </li>
                                        <li class="list-group-item d-flex justify-content-between align-items-center px-0 border-bottom-0">
                                            <span class="text-muted">Status Pendaftaran</span>
                                            @if($eventner->registration_status === 'open')
                                                <span class="badge bg-success">Buka</span>
                                            @else
                                                <span class="badge bg-danger">Tutup</span>
                                            @endif
                                        </li>
                                    </ul>
                                </div>
                            </div>
                            <hr>
                            <div class="mt-2">
                                <h6 class="fw-semibold">Deskripsi Event:</h6>
                                <p class="text-muted mb-0">{!! nl2br(e($eventner->deskripsi)) !!}</p>
                            </div>
                        </div>
                    </div>

                    <!-- Categories Table -->
                    <div class="card">
                        <div class="card-header bg-white">
                            <h5 class="card-title fw-semibold mb-0">Kategori Lomba</h5>
                        </div>
                        <div class="card-body p-0">
                            <div class="table-responsive">
                                <table class="table table-hover align-middle mb-0">
                                    <thead class="table-light">
                                        <tr>
                                            <th class="ps-4">Nama Kategori</th>
                                            <th>Pelaksanaan</th>
                                            <th class="text-center">Kuota (Terisi)</th>
                                            <th class="text-center">Status</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @foreach($eventner->competitionCategories as $category)
                                            @php
                                                $regCount = $category->registrations()->count();
                                                $kuota = $category->kuota ?: 0;
                                                $percent = $kuota > 0 ? ($regCount / $kuota) * 100 : 0;
                                            @endphp
                                            <tr>
                                                <td class="ps-4">
                                                    <span class="fw-semibold text-dark">{{ $category->name }}</span>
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
                                                        <span class="badge bg-danger">Full</span>
                                                    @else
                                                        <span class="badge bg-success">Open</span>
                                                    @endif
                                                </td>
                                            </tr>
                                        @endforeach
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>

                    <!-- Recent Registrations -->
                    <div class="card">
                        <div class="card-header bg-white d-flex justify-content-between align-items-center">
                            <h5 class="card-title fw-semibold mb-0">Pendaftar Terbaru</h5>
                            <span class="badge bg-info-subtle text-info">Menampilkan 10 terakhir</span>
                        </div>
                        <div class="card-body p-0">
                            <div class="table-responsive">
                                <table class="table align-middle mb-0">
                                    <thead class="table-light">
                                        <tr>
                                            <th class="ps-4">Sekolah</th>
                                            <th>Kategori</th>
                                            <th>Tanggal Daftar</th>
                                            <th class="text-center">Status Berkas</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @forelse($recentRegistrations as $registration)
                                            <tr>
                                                <td class="ps-4">
                                                    <div class="d-flex align-items-center">
                                                        @if($registration->logo_sekolah)
                                                            <img src="{{ Storage::url($registration->logo_sekolah) }}" class="rounded-circle" width="35" height="35">
                                                        @else
                                                            <div class="bg-light rounded-circle d-flex align-items-center justify-content-center" style="width: 35px; height: 35px;">
                                                                <i class="ti ti-school text-muted"></i>
                                                            </div>
                                                        @endif
                                                        <div class="ms-3">
                                                            <h6 class="mb-0 fw-semibold">{{ $registration->display_name }}</h6>
                                                            <span class="text-muted fs-2">{{ $registration->npsn }}</span>
                                                        </div>
                                                    </div>
                                                </td>
                                                <td>{{ $registration->competitionCategory->name }}</td>
                                                <td class="fs-2 text-muted">{{ $registration->created_at->format('d/m/Y H:i') }}</td>
                                                <td class="text-center">
                                                    @if($registration->status_berkas == 'Diverifikasi')
                                                        <span class="badge bg-success-subtle text-success">Verified</span>
                                                    @elseif($registration->status_berkas == 'Ditolak')
                                                        <span class="badge bg-danger-subtle text-danger">Rejected</span>
                                                    @else
                                                        <span class="badge bg-warning-subtle text-warning">Pending</span>
                                                    @endif
                                                </td>
                                            </tr>
                                        @empty
                                            <tr>
                                                <td colspan="4" class="text-center p-4">Belum ada pendaftaran</td>
                                            </tr>
                                        @endforelse
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>

                    <!-- Aktivitas Akun — ringkasan; rincian di halaman terpisah -->
                    <div class="card">
                        <div class="card-header bg-white d-flex justify-content-between align-items-center">
                            <h5 class="card-title fw-semibold mb-0">Aktivitas Akun &amp; Data</h5>
                            <a href="{{ route('admin.eventner.aktivitas', $eventner->id) }}" class="btn btn-sm btn-outline-primary">
                                <i class="ti ti-history me-1"></i>Lihat Semua
                            </a>
                        </div>
                        <div class="card-body p-0">
                            @php
                                $loginTerakhir = $this->recentActivities->firstWhere('event', 'login');
                            @endphp
                            <ul class="list-group list-group-flush">
                                <li class="list-group-item d-flex justify-content-between align-items-center px-4">
                                    <span class="text-muted">Login Terakhir</span>
                                    <span class="fw-semibold">
                                        @if($loginTerakhir)
                                            {{ $loginTerakhir->created_at->format('d/m/Y H:i') }}
                                        @else
                                            <span class="text-muted">Belum ada catatan</span>
                                        @endif
                                    </span>
                                </li>
                                @foreach($this->recentActivities as $activity)
                                    <li class="list-group-item d-flex justify-content-between align-items-center px-4">
                                        <span>
                                            <span class="fw-semibold">{{ $activity->created_at->format('d/m H:i') }}</span>
                                            <span class="text-muted ms-2">{{ $activity->description }}</span>
                                        </span>
                                        <span class="text-muted fs-2 text-end">
                                            @if($activity->causer)
                                                {{ $activity->causer->name ?? 'System' }}
                                            @else
                                                System
                                            @endif
                                        </span>
                                    </li>
                                @endforeach
                            </ul>
                        </div>
                    </div>
                </div>

                <!-- Right Column -->
                <div class="col-lg-4">
                    <!-- Paket SaaS -->
                    <div class="card mb-4">
                        <div class="card-header bg-white d-flex justify-content-between align-items-center">
                            <h5 class="card-title fw-semibold mb-0">Paket SaaS</h5>
                            @php
                                $hasPaid = $eventner->hasActivePlan();
                                $trialLeft = $eventner->trialDaysLeft();
                            @endphp
                            {{-- Paket yang dipasang admin langsung aktif, termasuk paket
                                 gratis (plan='free', trial_ends_at null). Karena itu cabang
                                 pertama dikunci pada ada/tidaknya saasPlan, bukan pada
                                 plan === 'paid' — kalau tidak, paket gratis jatuh ke
                                 cabang trial dan tampil "Trial Berakhir". --}}
                            @if($eventner->saasPlan)
                                <span class="badge bg-success fs-2">{{ $hasPaid ? 'Aktif' : 'Belum Bayar' }}</span>
                            @elseif($eventner->plan === 'paid')
                                <span class="badge bg-success fs-2">Aktif</span>
                            @elseif($eventner->isOnTrial())
                                <span class="badge bg-warning text-dark fs-2">Trial {{ $trialLeft }} Hari</span>
                            @else
                                <span class="badge bg-danger fs-2">Trial Berakhir</span>
                            @endif
                        </div>
                        <div class="card-body">
                            @if($eventner->saasPlan)
                                <h6 class="fw-semibold mb-1">{{ $eventner->saasPlan->name }}</h6>
                                <p class="text-muted fs-2 mb-3">
                                    @if($eventner->saasPlan->is_free)
                                        Paket gratis
                                    @elseif($eventner->saasPlan->has_discount)
                                        <span class="text-decoration-line-through">Rp {{ number_format($eventner->saasPlan->price, 0, ',', '.') }}</span>
                                        Rp {{ number_format($eventner->saasPlan->effective_price, 0, ',', '.') }}
                                        (diskon {{ $eventner->saasPlan->discount_percent }}%)
                                        — sekali bayar per event
                                    @else
                                        Rp {{ number_format($eventner->saasPlan->price, 0, ',', '.') }}
                                        — sekali bayar per event
                                    @endif
                                </p>
                                @if(!$eventner->saasPlan->is_free)
                                    <label class="text-muted fs-2 d-block mb-2">Fitur Paket:</label>
                                    <div class="d-flex flex-wrap gap-1 mb-3">
                                        @foreach($eventner->saasPlan->features as $feature)
                                            <span class="badge bg-primary-subtle text-primary fs-2">{{ config("eventner_features.{$feature->feature_key}.label", $feature->feature_key) }}</span>
                                        @endforeach
                                    </div>
                                @endif
                            @else
                                <h6 class="fw-semibold mb-1">Legacy</h6>
                                <p class="text-muted fs-2 mb-0">
                                    {{ $eventner->plan === 'paid' ? 'Paket berbayar lama — semua fitur terbuka.' : 'Paket gratis — fitur dasar.' }}
                                </p>
                            @endif

                            <div class="border-top pt-3 mt-3">
                                <label class="form-label fs-2" for="planId">Ubah Paket</label>
                                <select class="form-select form-select-sm @error('planId') is-invalid @enderror"
                                    id="planId" wire:model="planId">
                                    @if($eventner->saas_plan_id === null)
                                        <option value="">Akses Penuh (legacy)</option>
                                    @endif
                                    @foreach($this->plans as $plan)
                                        <option value="{{ $plan->id }}">
                                            {{ $plan->name }}@if(!$plan->is_active) — nonaktif @endif
                                        </option>
                                    @endforeach
                                </select>
                                @error('planId') <div class="invalid-feedback">{{ $message }}</div> @enderror
                                <button type="button" class="btn btn-sm btn-primary mt-2"
                                    wire:click="savePlan" wire:loading.attr="disabled">
                                    <span wire:loading.remove wire:target="savePlan">Simpan Paket</span>
                                    <span wire:loading wire:target="savePlan">Menyimpan...</span>
                                </button>
                                <small class="text-muted d-block mt-2">Paket langsung aktif tanpa pembayaran.</small>
                            </div>
                            <ul class="list-unstyled mb-0 small">
                                <li class="d-flex justify-content-between">
                                    <span class="text-muted">Sumber Pendaftaran</span>
                                    <span class="fw-semibold">{{ ucfirst($eventner->registration_source ?? '-') }}</span>
                                </li>
                                <li class="d-flex justify-content-between">
                                    <span class="text-muted">Status Bayar</span>
                                    <span class="fw-semibold">{{ $eventner->registration_paid_at ? $eventner->registration_paid_at->format('d M Y H:i') : 'Belum' }}</span>
                                </li>
                                @if($eventner->autogopay_transaction_id)
                                    <li class="d-flex justify-content-between">
                                        <span class="text-muted">Transaksi</span>
                                        <span class="fw-semibold">{{ $eventner->autogopay_transaction_id }}</span>
                                    </li>
                                @endif
                                @if($eventner->trial_ends_at)
                                    <li class="d-flex justify-content-between">
                                        <span class="text-muted">Trial Berakhir</span>
                                        <span class="fw-semibold">{{ $eventner->trial_ends_at->format('d M Y') }}</span>
                                    </li>
                                @endif
                            </ul>
                        </div>
                    </div>

                    <!-- Akses & Token -->
                    <div class="card mb-4">
                        <div class="card-header bg-white">
                            <h5 class="card-title fw-semibold mb-0">Akses &amp; Token</h5>
                        </div>
                        <div class="card-body">
                            <ul class="list-unstyled mb-0 small">
                                <li class="d-flex justify-content-between align-items-center mb-2">
                                    <span class="text-muted">Subdomain</span>
                                    <span class="fw-semibold">
                                        @if($eventner->subdomain)
                                            <a href="{{ event_url($eventner, 'detail') }}" target="_blank">{{ $eventner->subdomain }}</a>
                                        @else
                                            <span class="badge bg-secondary-subtle text-secondary">Belum dibuat</span>
                                        @endif
                                    </span>
                                </li>
                                <li class="d-flex justify-content-between align-items-center mb-2">
                                    <span class="text-muted">Slug</span>
                                    <span class="fw-semibold">{{ $eventner->slug ?? '-' }}</span>
                                </li>
                                <li class="d-flex justify-content-between align-items-center mb-2">
                                    <span class="text-muted">Kode Input Nilai</span>
                                    <span class="fw-semibold">{{ $eventner->scoring_code ?? '-' }}</span>
                                </li>
                                <li class="d-flex justify-content-between align-items-center mb-2">
                                    <span class="text-muted">Token Check-in <span class="fs-2 text-muted">(/scan/{token})</span></span>
                                    <span class="fw-semibold">
                                        @if($eventner->checkin_token)
                                            {{ $eventner->checkin_token }}
                                            @if($eventner->checkin_pin)
                                                <span class="text-muted ms-1">PIN: {{ $eventner->checkin_pin }}</span>
                                            @endif
                                        @else
                                            <span class="badge bg-secondary-subtle text-secondary">Belum dibuat</span>
                                        @endif
                                    </span>
                                </li>
                                <li class="d-flex justify-content-between align-items-center mb-0">
                                    <span class="text-muted">Token Panitia <span class="fs-2 text-muted">(entry nilai)</span></span>
                                    <span class="fw-semibold">
                                        @if($eventner->panitia_token)
                                            @if($eventner->panitia_pin)
                                                <span class="text-muted me-1">PIN: {{ $eventner->panitia_pin }}</span>
                                            @endif
                                            {{ $eventner->panitia_token }}
                                        @else
                                            <span class="badge bg-secondary-subtle text-secondary">Belum dibuat</span>
                                        @endif
                                    </span>
                                </li>
                            </ul>
                        </div>
                    </div>

                    <!-- Panitia Info -->
                    <div class="card">
                        <div class="card-header bg-white">
                            <h5 class="card-title fw-semibold mb-0">Akun Pengelola (Panitia)</h5>
                        </div>
                        <div class="card-body">
                            <div class="d-flex align-items-center mb-3">
                                <div class="bg-primary-subtle text-primary rounded-circle p-2 d-flex align-items-center justify-content-center" style="width: 45px; height: 45px;">
                                    <i class="ti ti-shield-check fs-6"></i>
                                </div>
                                <div class="ms-3">
                                    <h6 class="mb-0 fw-semibold">{{ $eventner->user->name }}</h6>
                                    <span class="text-muted fs-2">Role: Panitia Event</span>
                                </div>
                            </div>
                            <div class="mb-3">
                                <label class="text-muted fs-2 d-block mb-1">Username:</label>
                                <div class="bg-light p-2 rounded fw-semibold text-dark">{{ $eventner->user->username }}</div>
                            </div>
                            <div class="mb-3">
                                <label class="text-muted fs-2 d-block mb-1">Email:</label>
                                <div class="bg-light p-2 rounded fw-semibold text-dark">{{ $eventner->user->email }}</div>
                            </div>
                            {{-- Kontak akun: inilah gunanya nomor ini — admin
                                 menghubungi pemilik event soal verifikasi dan
                                 pembayaran, dan tautan WhatsApp langsung
                                 menghemat langkah menyalin nomor. --}}
                            <div>
                                <label class="text-muted fs-2 d-block mb-1">No. HP:</label>
                                @if($eventner->user->no_hp)
                                    <a href="https://wa.me/{{ preg_replace('/^0/', '62', $eventner->user->no_hp) }}"
                                       target="_blank" rel="noopener"
                                       class="bg-light p-2 rounded fw-semibold text-dark d-inline-flex align-items-center gap-2 text-decoration-none">
                                        {{ $eventner->user->no_hp }}
                                        <i class="ti ti-brand-whatsapp text-success"></i>
                                    </a>
                                @else
                                    <div class="bg-light p-2 rounded text-muted">Belum diisi</div>
                                @endif
                            </div>
                        </div>
                    </div>

                    <!-- Rekonsiliasi Transaksi Vote & Tiket (Admin) -->
                    <div class="card mb-4">
                        <div class="card-header bg-white d-flex justify-content-between align-items-center">
                            <h5 class="card-title fw-semibold mb-0"><i class="ti ti-refresh me-1 text-primary"></i> Rekonsiliasi Vote &amp; Tiket</h5>
                            <button type="button" class="btn btn-sm btn-warning" wire:click="syncPendingTransactions" wire:loading.attr="disabled" wire:target="syncPendingTransactions">
                                <i class="ti ti-refresh me-1" wire:loading.remove wire:target="syncPendingTransactions"></i>
                                <span wire:loading.remove wire:target="syncPendingTransactions">Sinkron AutoGoPay</span>
                                <span wire:loading wire:target="syncPendingTransactions">Mengecek...</span>
                            </button>
                        </div>
                        <div class="card-body">
                            <div class="row g-2 text-center mb-2">
                                <div class="col-6">
                                    <div class="p-2 rounded border bg-light">
                                        <div class="text-muted fs-2">Vote PAID ({{ $votePaidCount }} trx)</div>
                                        <div class="fw-semibold text-primary">Rp {{ number_format((int) $totalRevenue, 0, ',', '.') }}</div>
                                        <div class="fs-2 {{ $votePendingCount > 0 ? 'text-warning fw-semibold' : 'text-muted' }}">{{ $votePendingCount }} PENDING/EXP</div>
                                    </div>
                                </div>
                                <div class="col-6">
                                    <div class="p-2 rounded border bg-light">
                                        <div class="text-muted fs-2">Tiket PAID ({{ $ticketPaidCount }} order)</div>
                                        <div class="fw-semibold text-success">Rp {{ number_format($ticketRevenue, 0, ',', '.') }}</div>
                                        <div class="fs-2 {{ $ticketPendingCount > 0 ? 'text-warning fw-semibold' : 'text-muted' }}">{{ $ticketPendingCount }} PENDING/EXP</div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Berita Acara Serah Terima & Potongan (Admin-only) -->
                    <div class="card mb-4">
                        <div class="card-header bg-white d-flex justify-content-between align-items-center">
                            <h5 class="card-title fw-semibold mb-0"><i class="ti ti-file-certificate me-1 text-primary"></i> Berita Acara Serah Terima</h5>
                            <a href="{{ route('admin.eventner.berita-acara-pdf', $eventner->id) }}" target="_blank" class="btn btn-sm btn-outline-primary">
                                <i class="ti ti-download me-1"></i> Unduh PDF
                            </a>
                        </div>
                        <div class="card-body">
                            <form wire:submit="saveHandoverSettings">
                                <div class="mb-2">
                                    <label class="form-label fs-2 fw-semibold mb-1">Potongan Pajak</label>
                                    <div class="row g-2">
                                        <div class="col-12">
                                            <input type="text" class="form-control form-control-sm" wire:model="handover_tax_label" placeholder="Label Pajak">
                                        </div>
                                        <div class="col-5">
                                            <select class="form-select form-select-sm" wire:model="handover_tax_type">
                                                <option value="percent">Persen (%)</option>
                                                <option value="nominal">Nominal (Rp)</option>
                                            </select>
                                        </div>
                                        <div class="col-7">
                                            <input type="number" step="0.01" min="0" class="form-control form-control-sm" wire:model="handover_tax_value">
                                        </div>
                                    </div>
                                </div>

                                <div class="mb-2">
                                    <label class="form-label fs-2 fw-semibold mb-1">Potongan Aplikasi (Berbaris.app)</label>
                                    <div class="row g-2">
                                        <div class="col-12">
                                            <input type="text" class="form-control form-control-sm" wire:model="handover_app_fee_label" placeholder="Label Potongan Aplikasi">
                                        </div>
                                        <div class="col-5">
                                            <select class="form-select form-select-sm" wire:model="handover_app_fee_type">
                                                <option value="percent">Persen (%)</option>
                                                <option value="nominal">Nominal (Rp)</option>
                                            </select>
                                        </div>
                                        <div class="col-7">
                                            <input type="number" step="0.01" min="0" class="form-control form-control-sm" wire:model="handover_app_fee_value">
                                        </div>
                                    </div>
                                </div>

                                <div class="mb-2">
                                    <label class="form-label fs-2 fw-semibold mb-1">Penanda Tangan Pihak Pertama</label>
                                    <input type="text" class="form-control form-control-sm" wire:model="handover_first_party_name">
                                </div>

                                <div class="mb-3">
                                    <label class="form-label fs-2 fw-semibold mb-1">Catatan Berita Acara (Opsional)</label>
                                    <textarea rows="2" class="form-control form-control-sm" wire:model="handover_notes" placeholder="Catatan settlement / rekening..."></textarea>
                                </div>

                                <button type="submit" class="btn btn-primary btn-sm w-100" wire:loading.attr="disabled" wire:target="saveHandoverSettings">
                                    <i class="ti ti-device-floppy me-1"></i> Simpan Potongan Resmi
                                </button>
                            </form>
                        </div>
                    </div>

                    <!-- Social Links -->
                    <div class="card">
                        <div class="card-header bg-white">
                            <h5 class="card-title fw-semibold mb-0">Media Sosial & Tautan</h5>
                        </div>
                        <div class="card-body">
                            <div class="d-grid gap-2">
                                @if($eventner->link_instagram)
                                    <a href="{{ str_contains($eventner->link_instagram, 'http') ? $eventner->link_instagram : 'https://instagram.com/'.$eventner->link_instagram }}" target="_blank" class="btn btn-outline-danger d-flex align-items-center justify-content-between">
                                        <span><i class="ti ti-brand-instagram me-2"></i> Instagram</span>
                                        <i class="ti ti-chevron-right"></i>
                                    </a>
                                @endif
                                @if($eventner->link_tiktok)
                                    <a href="{{ str_contains($eventner->link_tiktok, 'http') ? $eventner->link_tiktok : 'https://tiktok.com/@'.$eventner->link_tiktok }}" target="_blank" class="btn btn-outline-dark d-flex align-items-center justify-content-between">
                                        <span><i class="ti ti-brand-tiktok me-2"></i> TikTok</span>
                                        <i class="ti ti-chevron-right"></i>
                                    </a>
                                @endif
                                @if($eventner->link_whatsapp)
                                    <a href="https://wa.me/{{ preg_replace('/[^0-9]/', '', $eventner->link_whatsapp) }}" target="_blank" class="btn btn-outline-success d-flex align-items-center justify-content-between">
                                        <span><i class="ti ti-brand-whatsapp me-2"></i> WhatsApp CS</span>
                                        <i class="ti ti-chevron-right"></i>
                                    </a>
                                @endif
                                @if($eventner->link_livestreaming)
                                    <a href="{{ $eventner->link_livestreaming }}" target="_blank" class="btn btn-outline-info d-flex align-items-center justify-content-between">
                                        <span><i class="ti ti-video me-2"></i> Live Streaming</span>
                                        <i class="ti ti-chevron-right"></i>
                                    </a>
                                @endif
                                @if(!$eventner->link_instagram && !$eventner->link_tiktok && !$eventner->link_whatsapp && !$eventner->link_livestreaming)
                                    <p class="text-muted text-center py-3 mb-0">Tidak ada tautan tersedia</p>
                                @endif
                            </div>
                        </div>
                    </div>

                    <!-- Map Section -->
                    <div class="card">
                        <div class="card-header bg-white">
                            <h5 class="card-title fw-semibold mb-0">Lokasi Venue</h5>
                        </div>
                        <div class="card-body">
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
                                    <i class="ti ti-navigation me-2"></i> Navigasi Maps
                                </a>
                            @else
                                <div class="bg-light rounded p-4 text-center border">
                                    <i class="ti ti-map-off fs-8 text-muted"></i>
                                    <p class="mb-0 text-muted mt-2">Koordinat lokasi belum disetel.</p>
                                </div>
                            @endif
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
