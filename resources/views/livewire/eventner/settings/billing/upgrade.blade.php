<div>
    <div class="card bg-info-subtle shadow-none position-relative overflow-hidden mb-4">
        <div class="card-body px-4 py-3">
            <div class="row align-items-center">
                <div class="col-9">
                    <h4 class="fw-semibold mb-8">Paket &amp; Tagihan</h4>
                    <nav aria-label="breadcrumb">
                        <ol class="breadcrumb">
                            <li class="breadcrumb-item"><a class="text-muted text-decoration-none" href="{{ route('dashboard') }}">Home</a></li>
                            <li class="breadcrumb-item active" aria-current="page">Paket &amp; Tagihan</li>
                        </ol>
                    </nav>
                </div>
                <div class="col-3 text-end mb-n5">
                    <img src="{{ asset('templates/assets/images/breadcrumb/ChatBc.png') }}" alt="" class="img-fluid mb-n4" style="max-height: 80px;" />
                </div>
            </div>
        </div>
    </div>

    {{-- ============================ --}}
    {{-- QRIS PEMBAYARAN --}}
    {{-- ============================ --}}
    @if ($showPayment)
        <div class="card w-100 mb-4">
            <div class="card-body p-4 text-center">
                <h5 class="fw-semibold mb-1">Scan QRIS untuk Bayar</h5>
                <p class="text-muted small mb-4">
                    {{ $selectedPlan?->name ?? 'Paket berbayar' }}. Aktivasi otomatis setelah pembayaran terkonfirmasi.
                </p>

                @if ($paymentQrUrl)
                    <div class="d-flex justify-content-center mb-3">
                        <div class="border rounded-3 p-3 bg-white">
                            <img src="{{ $paymentQrUrl }}" alt="Kode QRIS pembayaran" width="220" height="220" style="object-fit: contain;">
                        </div>
                    </div>
                @else
                    <div class="alert alert-warning d-inline-block border-0 bg-warning-subtle text-warning mb-3">
                        QR tidak tersedia. Silakan coba buat ulang QR pembayaran.
                    </div>
                @endif

                <p class="fw-semibold fs-5 mb-4">Total: <span class="text-primary">Rp {{ number_format($paymentAmount, 0, ',', '.') }}</span></p>

                <div class="row justify-content-center">
                    <div class="col-md-6">
                        <button type="button" class="btn btn-primary w-100 mb-2" wire:click="checkPayment" wire:loading.attr="disabled">
                            <span wire:loading.remove wire:target="checkPayment"><i class="ti ti-refresh me-1"></i> Cek Status Pembayaran</span>
                            <span wire:loading wire:target="checkPayment"><span class="spinner-border spinner-border-sm me-1" role="status" aria-hidden="true"></span> Memeriksa...</span>
                        </button>
                        <p class="text-muted small mb-0">
                            Pembayaran juga terdeteksi otomatis oleh sistem. Halaman akan mengarahkan ke dashboard setelah berhasil.
                        </p>
                    </div>
                </div>
            </div>
        </div>
    @elseif ($isActive)
        {{-- Paket sudah aktif: halaman ini menjadi ringkasan, bukan penawaran. --}}
        @php
            $plan = $eventner->saasPlan;
            $gated = config('eventner_features', []);
            $included = [];
            foreach ($gated as $key => $config) {
                if (!$eventner->canAccessFeature($key)) {
                    continue;
                }
                if ($plan !== null && !$plan->features->pluck('feature_key')->contains($key)) {
                    continue;
                }
                $included[] = $config['label'];
            }
        @endphp

        <div class="card w-100 mb-4">
            <div class="card-body p-4">
                <div class="d-flex align-items-start justify-content-between flex-wrap gap-3 mb-4">
                    <div>
                        <h5 class="fw-semibold mb-1">{{ $plan?->name ?? 'Akses Penuh' }}</h5>
                        <p class="text-muted small mb-0">
                            @if ($eventner->registration_source === 'admin')
                                Paket ini ditentukan oleh admin.
                            @elseif ($plan)
                                Diaktifkan {{ $eventner->registration_paid_at?->translatedFormat('d M Y') }}.
                            @else
                                Paket lama: semua fitur premium terbuka.
                            @endif
                        </p>
                    </div>
                    <span class="badge rounded-pill bg-success-subtle text-success px-3 py-2 d-inline-flex align-items-center gap-2">
                        <span class="ev-status-dot" aria-hidden="true"></span> Aktif
                    </span>
                </div>

                <h6 class="fw-semibold mb-2">
                    <i class="ti ti-check text-success me-1"></i> Fitur yang Tersedia
                </h6>
                @if (!empty($included))
                    <div class="d-flex flex-wrap gap-2">
                        @foreach ($included as $label)
                            <span class="badge bg-success-subtle text-success border border-success-subtle px-3 py-2">
                                <i class="ti ti-check me-1"></i> {{ $label }}
                            </span>
                        @endforeach
                    </div>
                @else
                    <p class="text-muted small mb-0">Belum ada fitur premium di paket ini.</p>
                @endif

                <p class="text-muted small mt-3 mb-0">
                    Fitur inti (data event, peserta, juri, penilaian, dan scoreboard) selalu tersedia.
                </p>
            </div>
        </div>

        @if ($plan === null || $eventner->registration_source === 'admin')
            <div class="alert alert-light border small">
                <i class="ti ti-info-circle me-1 text-primary"></i>
                Perubahan paket dilakukan oleh admin. Hubungi admin jika paket ini perlu diubah.
            </div>
        @endif
    @else
        {{-- ============================ --}}
        {{-- STATUS PLAN & PILIH PAKET --}}
        {{-- ============================ --}}
        @php
            $isTrialExpired = $eventner->isTrialExpired();
            $trialDaysLeft = $eventner->trialDaysLeft();
            $paidPlans = $plans->filter(fn ($p) => !$p->is_free)->values();

            $currentPlan = $eventner->saasPlan;
            $awaitingPayment = $currentPlan !== null
                && !$currentPlan->is_free
                && $eventner->registration_paid_at === null;
        @endphp

        <div class="row g-4 mb-4">
            <div class="col-md-6">
                <div class="card w-100 h-100 mb-0 {{ $isTrialExpired ? 'border' : 'border-primary' }}">
                    <div class="card-body p-4 d-flex flex-column">
                        <div class="d-flex justify-content-between align-items-start gap-2 mb-3">
                            <div>
                                <h5 class="fw-semibold mb-1">{{ $currentPlan?->name ?? 'Paket Gratis' }}</h5>
                                <p class="text-muted small mb-0">
                                    {{ $awaitingPayment ? 'Dipilih, pembayaran belum diselesaikan' : 'Paket Anda saat ini' }}
                                </p>
                            </div>
                            @if ($awaitingPayment)
                                <span class="badge rounded-pill bg-danger-subtle text-danger px-3 py-2">Belum Bayar</span>
                            @else
                                <span class="badge rounded-pill {{ $isTrialExpired ? 'bg-danger-subtle text-danger' : 'bg-warning-subtle text-warning' }} px-3 py-2">
                                    {{ $isTrialExpired ? 'Trial Berakhir' : 'Trial ' . $trialDaysLeft . ' Hari' }}
                                </span>
                            @endif
                        </div>

                        <h3 class="fw-semibold mb-3">
                            {{ $awaitingPayment ? 'Rp ' . number_format($currentPlan->price, 0, ',', '.') : 'Gratis' }}
                        </h3>

                        <ul class="list-unstyled d-flex flex-column gap-2 mb-4 small flex-grow-1">
                            <li><i class="ti ti-check text-success me-2"></i>Fitur dasar: peserta, juri, input &amp; rekap nilai, scoreboard</li>
                            @if ($awaitingPayment)
                                @foreach ($currentPlan->features as $feature)
                                    <li><i class="ti ti-check text-success me-2"></i>{{ config("eventner_features.{$feature->feature_key}.label", $feature->feature_key) }}</li>
                                @endforeach
                            @elseif (!$isTrialExpired && $trialDaysLeft > 0)
                                <li><i class="ti ti-clock text-warning me-2"></i>Sementara bisa akses fitur premium (masih trial)</li>
                            @else
                                @foreach (array_slice(config('eventner_features', []), 0, 6) as $key => $config)
                                    <li class="text-muted"><i class="ti ti-lock text-muted me-2"></i>{{ $config['label'] }}</li>
                                @endforeach
                            @endif
                        </ul>

                        <button type="button" class="btn btn-light w-100" disabled>
                            {{ $awaitingPayment ? 'Menunggu Pembayaran' : 'Sedang Digunakan' }}
                        </button>
                    </div>
                </div>
            </div>

            @foreach ($paidPlans as $plan)
                <div class="col-md-6">
                    <div class="card w-100 h-100 mb-0 {{ $plan->highlight ? 'border-success' : 'border' }}">
                        <div class="card-body p-4 d-flex flex-column">
                            <div class="d-flex justify-content-between align-items-start gap-2 mb-3">
                                <div>
                                    <h5 class="fw-semibold mb-1">{{ $plan->name }}</h5>
                                    <p class="text-muted small mb-0">{{ $plan->description ?? 'Bayar sekali per event' }}</p>
                                </div>
                                @if ($plan->highlight)
                                    <span class="badge rounded-pill bg-success-subtle text-success px-3 py-2">Rekomendasi</span>
                                @endif
                            </div>

                            @if ($plan->has_discount)
                                <p class="text-muted small mb-1">
                                    <span class="text-decoration-line-through">Rp {{ number_format($plan->price, 0, ',', '.') }}</span>
                                    <span class="badge bg-danger-subtle text-danger ms-1">Hemat {{ $plan->discount_percent }}%</span>
                                </p>
                            @endif

                            <h3 class="fw-semibold mb-1">Rp {{ number_format($plan->effective_price, 0, ',', '.') }}</h3>
                            <p class="text-muted small mb-3">Sekali bayar, aktif selama event ini</p>

                            <ul class="list-unstyled d-flex flex-column gap-2 mb-4 small flex-grow-1">
                                <li><i class="ti ti-check text-success me-2"></i>Semua fitur paket gratis</li>
                                @foreach ($plan->features as $feature)
                                    <li><i class="ti ti-check text-success me-2"></i>{{ config("eventner_features.{$feature->feature_key}.label", $feature->feature_key) }}</li>
                                @endforeach
                            </ul>

                            <button type="button" class="btn btn-primary w-100" wire:click="generatePayment({{ $plan->id }})" wire:loading.attr="disabled">
                                <span wire:loading.remove wire:target="generatePayment"><i class="ti ti-credit-card me-1"></i> Upgrade Sekarang</span>
                                <span wire:loading wire:target="generatePayment"><span class="spinner-border spinner-border-sm me-1" role="status" aria-hidden="true"></span> Membuat QRIS...</span>
                            </button>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>

        <div class="alert alert-light border small mb-0">
            <i class="ti ti-info-circle me-1 text-primary"></i>
            Pembayaran via QRIS. Setelah terkonfirmasi, fitur premium paket terpilih langsung aktif tanpa menunggu verifikasi manual.
        </div>
    @endif
</div>
