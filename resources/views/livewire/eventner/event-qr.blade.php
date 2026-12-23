<div>
    <div class="card bg-info-subtle shadow-none position-relative overflow-hidden mb-4">
        <div class="card-body px-4 py-3">
            <div class="row align-items-center">
                <div class="col-9">
                    <h4 class="fw-semibold mb-8">QR Link Event</h4>
                    <nav aria-label="breadcrumb">
                        <ol class="breadcrumb">
                            <li class="breadcrumb-item"><a class="text-muted text-decoration-none" href="{{ route('dashboard') }}">Home</a></li>
                            <li class="breadcrumb-item active" aria-current="page">QR Link Event</li>
                        </ol>
                    </nav>
                </div>
                <div class="col-3 text-end mb-n5">
                    <img src="{{ asset('templates/assets/images/breadcrumb/ChatBc.png') }}" alt="" class="img-fluid mb-n4" style="max-height: 80px;" />
                </div>
            </div>
        </div>
    </div>

    <div class="row g-4 justify-content-center">
        @foreach($qrs as $key => $qr)
            <div class="col-md-6 col-lg-4">
                <div class="card w-100 h-100 mb-0">
                    <div class="card-body p-4 d-flex flex-column text-center">
                        <div class="d-flex justify-content-between align-items-center pb-3 mb-3 border-bottom text-start gap-2">
                            <div class="min-w-0">
                                <h5 class="card-title fw-semibold mb-1 text-truncate">
                                    <i class="{{ $icons[$key] }} me-2 text-primary" aria-hidden="true"></i>{{ $qr['label'] }}
                                </h5>
                                <p class="text-muted small mb-0">Scan QR untuk buka {{ strtolower($qr['label']) }}</p>
                            </div>
                            <a href="{{ $qr['url'] }}" target="_blank" rel="noopener" class="btn btn-sm btn-outline-secondary p-1 flex-shrink-0" title="Buka tautan" aria-label="Buka {{ $qr['label'] }} di tab baru">
                                <i class="ti ti-external-link" aria-hidden="true"></i>
                            </a>
                        </div>

                        {{-- Rambu status pendaftaran: QR dicetak & ditempel, jadi
                             ia hidup lebih lama daripada masa pendaftarannya. --}}
                        @if(!empty($qr['catatan']))
                            <div class="alert alert-{{ $qr['nada'] ?? 'secondary' }} border-0 bg-{{ $qr['nada'] ?? 'secondary' }}-subtle text-{{ $qr['nada'] ?? 'secondary' }} py-2 px-3 mb-4 text-start d-flex align-items-start gap-2">
                                <i class="ti ti-info-circle fs-5 lh-1 flex-shrink-0" aria-hidden="true"></i>
                                <span class="small">{{ $qr['catatan'] }}</span>
                            </div>
                        @endif

                        @if($qr['dataUri'])
                            <div class="my-auto">
                                <div class="d-inline-block p-2 rounded-3 border bg-body-tertiary">
                                    {{-- Latar putih dipertahankan khusus di sekitar QR agar tetap terbaca pemindai pada mode gelap --}}
                                    <div class="bg-white p-2 rounded-2">
                                        <img src="{{ $qr['dataUri'] }}" alt="QR {{ $qr['label'] }} {{ $eventner->nama_event }}" class="img-fluid d-block mx-auto" style="max-width: 200px;">
                                    </div>
                                </div>

                                {{-- URL Info --}}
                                <div class="mt-3 p-3 bg-body-tertiary border rounded-3 text-start">
                                    <div class="d-flex align-items-center gap-2 mb-1">
                                        <i class="ti ti-link text-primary" aria-hidden="true"></i>
                                        <span class="small fw-semibold text-muted">URL</span>
                                    </div>
                                    <code class="d-block text-break small bg-body text-body p-2 rounded border">{{ $qr['url'] }}</code>
                                </div>

                                {{-- Action buttons row --}}
                                <div class="mt-3 d-flex justify-content-center gap-2 flex-wrap">
                                    <a href="{{ $qr['dataUri'] }}" download="qr-{{ $key }}-{{ $eventner->slug ?? 'event' }}.png"
                                       class="btn btn-primary btn-sm d-inline-flex align-items-center gap-1">
                                        <i class="ti ti-download" aria-hidden="true"></i> Download
                                    </a>
                                    <button type="button" class="btn btn-outline-secondary btn-sm d-inline-flex align-items-center gap-1" onclick="window.print()">
                                        <i class="ti ti-printer" aria-hidden="true"></i> Cetak
                                    </button>
                                    <button type="button" class="btn btn-outline-primary btn-sm d-inline-flex align-items-center gap-1" onclick="copyUrl(this, '{{ $qr['url'] }}')">
                                        <i class="ti ti-copy" aria-hidden="true"></i> Salin Link
                                    </button>
                                </div>
                            </div>
                        @else
                            <div class="text-center py-5 my-auto">
                                <i class="ti ti-square-rounded-x fs-10 text-muted d-block mb-3" aria-hidden="true"></i>
                                <h6 class="fw-semibold text-muted mb-1">Gagal generate QR</h6>
                                <p class="text-muted small mb-0">Periksa konfigurasi logo aplikasi.</p>
                            </div>
                        @endif
                    </div>
                </div>
            </div>
        @endforeach
    </div>
</div>

@push('scripts')
<script>
function copyUrl(btn, url) {
    navigator.clipboard.writeText(url).then(function() {
        var orig = btn.innerHTML;
        btn.innerHTML = '<i class="ti ti-check"></i> Tersalin';
        setTimeout(function() { btn.innerHTML = orig; }, 2000);
    });
}
</script>
@endpush
