<div x-data="{ tab: 'config' }">
    {{-- Header --}}
    <div class="card bg-info-subtle shadow-none position-relative overflow-hidden mb-4">
        <div class="card-body px-4 py-3">
            <div class="row align-items-center">
                <div class="col-9">
                    <h4 class="fw-semibold mb-8">Pengaturan Tiket</h4>
                    <nav aria-label="breadcrumb">
                        <ol class="breadcrumb">
                            <li class="breadcrumb-item"><a class="text-muted text-decoration-none" href="{{ route('dashboard') }}">Home</a></li>
                            <li class="breadcrumb-item"><a class="text-muted text-decoration-none" href="{{ route('eventner.tickets.index') }}">Tiket</a></li>
                            <li class="breadcrumb-item active" aria-current="page">Pengaturan</li>
                        </ol>
                    </nav>
                </div>
                <div class="col-3 text-end mb-n5">
                    <img src="{{ asset('templates/assets/images/breadcrumb/ChatBc.png') }}" alt="" class="img-fluid mb-n4" style="max-height: 80px;" />
                </div>
            </div>
        </div>
    </div>

    {{-- Ringkasan Status Tiket Online --}}
    <div class="card w-100 mb-4">
        <div class="card-body p-4">
            <div class="d-flex flex-wrap align-items-center justify-content-between gap-3">
                <div>
                    <div class="d-flex flex-wrap align-items-center gap-2 mb-1">
                        <h5 class="card-title fw-semibold mb-0">Penjualan Tiket Online</h5>
                        @if ($ticket_active)
                            <span class="badge rounded-pill bg-success-subtle text-success px-3 py-2 d-inline-flex align-items-center gap-2">
                                <span class="ev-status-dot" aria-hidden="true"></span> Aktif
                            </span>
                        @else
                            <span class="badge rounded-pill bg-secondary-subtle text-secondary px-3 py-2 d-inline-flex align-items-center gap-2">
                                <span class="ev-status-dot" aria-hidden="true"></span> Nonaktif
                            </span>
                        @endif
                    </div>
                    <p class="text-muted small mb-0">
                        Jika aktif, pengunjung dapat membeli tiket penonton langsung melalui halaman publik event.
                    </p>
                </div>

                <div class="d-flex flex-wrap align-items-center gap-3">
                    <div class="form-check form-switch m-0">
                        <input class="form-check-input" type="checkbox" wire:model.live="ticket_active" id="ticketActive">
                        <label class="form-check-label fw-semibold" for="ticketActive">
                            {{ $ticket_active ? 'Aktif' : 'Nonaktif' }}
                        </label>
                    </div>
                    <a href="{{ route('eventner.tickets.index') }}" class="btn btn-outline-secondary btn-sm">
                        <i class="ti ti-arrow-left me-1"></i> Kembali ke Tiket
                    </a>
                </div>
            </div>
        </div>
    </div>

    {{-- Navigasi Tab --}}
    <ul class="nav nav-tabs ev-settings-tabs mb-4" role="tablist" aria-label="Bagian pengaturan tiket">
        <li class="nav-item" role="presentation">
            <button type="button" class="nav-link" :class="{ 'active': tab === 'config' }"
                x-on:click="tab = 'config'" role="tab" :aria-selected="tab === 'config'">
                <i class="ti ti-ticket"></i>
                <span>Konfigurasi Tiket</span>
            </button>
        </li>
        <li class="nav-item" role="presentation">
            <button type="button" class="nav-link" :class="{ 'active': tab === 'checkin' }"
                x-on:click="tab = 'checkin'" role="tab" :aria-selected="tab === 'checkin'">
                <i class="ti ti-scan"></i>
                <span>Akses Check-in Panitia</span>
            </button>
        </li>
    </ul>

    {{-- TAB 1: KONFIGURASI TIKET --}}
    <div x-show="tab === 'config'" x-cloak>
        @if ($ticket_active)
            <div class="card w-100 mb-4">
                <div class="card-body p-4">
                    <h5 class="card-title fw-semibold mb-1">Jadwal &amp; Harga Tiket</h5>
                    <p class="text-muted small mb-4">Atur periode penjualan, harga default, dan batas pembelian per transaksi.</p>

                    <div class="row g-3">
                        <div class="col-md-6">
                            <label for="ticket_start" class="form-label fw-semibold">Penjualan Mulai <span class="text-muted fw-normal">(Opsional)</span></label>
                            <input type="datetime-local" id="ticket_start" wire:model="ticket_start" class="form-control">
                            <div class="form-text">Kosongkan jika langsung aktif.</div>
                        </div>
                        <div class="col-md-6">
                            <label for="ticket_end" class="form-label fw-semibold">Penjualan Berakhir <span class="text-muted fw-normal">(Opsional)</span></label>
                            <input type="datetime-local" id="ticket_end" wire:model="ticket_end" class="form-control">
                            <div class="form-text">Kosongkan jika tidak ada batas akhir.</div>
                        </div>

                        <div class="col-md-6">
                            <label for="ticket_price" class="form-label fw-semibold">
                                Harga Default Per Tiket (Rp) @if ($this->butuhHargaDefault())<span class="text-danger">*</span>@endif
                            </label>
                            <div class="input-group">
                                <span class="input-group-text">Rp</span>
                                <input type="number" id="ticket_price" wire:model="ticket_price" class="form-control @error('ticket_price') is-invalid @enderror" placeholder="Contoh: 50000" min="0" step="1000">
                                @error('ticket_price') <div class="invalid-feedback">{{ $message }}</div> @enderror
                            </div>
                            <div class="form-text">
                                Dipakai tempat pelaksanaan yang belum punya harga sendiri. Harga di
                                <a href="{{ route('eventner.venues.index') }}">Tempat Pelaksanaan</a> selalu menggantikan angka ini.
                            </div>
                        </div>

                        <div class="col-md-6">
                            <label for="ticket_max_per_order" class="form-label fw-semibold">Maksimal Tiket Per Transaksi</label>
                            <input type="number" id="ticket_max_per_order" wire:model="ticket_max_per_order" class="form-control @error('ticket_max_per_order') is-invalid @enderror" min="1" max="100">
                            @error('ticket_max_per_order') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>

                        <div class="col-12">
                            <label for="ticket_description" class="form-label fw-semibold">Keterangan Tiket <span class="text-muted fw-normal">(Opsional)</span></label>
                            <textarea id="ticket_description" wire:model="ticket_description" class="form-control @error('ticket_description') is-invalid @enderror" rows="3" placeholder="Informasi tambahan tentang tiket, syarat dan ketentuan, dll."></textarea>
                            @error('ticket_description') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>
                    </div>
                </div>
            </div>

            {{-- Harga per Tempat Pelaksanaan --}}
            @if ($this->hargaPerTempat->isNotEmpty())
                <div class="card w-100 mb-4">
                    <div class="card-body p-4 pb-3 d-flex flex-wrap align-items-center justify-content-between gap-2">
                        <div>
                            <h5 class="card-title fw-semibold mb-1">Harga per Tempat Pelaksanaan</h5>
                            <p class="text-muted small mb-0">Ringkasan harga yang benar-benar dibayar pembeli di tiap lokasi.</p>
                        </div>
                        <a href="{{ route('eventner.venues.index') }}" class="btn btn-sm btn-outline-primary">
                            <i class="ti ti-map-pin me-1"></i> Kelola Tempat
                        </a>
                    </div>
                    <div class="table-responsive">
                        <table class="table align-middle text-nowrap mb-0">
                            <thead class="table-light">
                                <tr>
                                    <th class="border-bottom-0 ps-4"><h6 class="fw-semibold mb-0">Tempat</h6></th>
                                    <th class="border-bottom-0 pe-4"><h6 class="fw-semibold mb-0">Harga Berlaku</h6></th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($this->hargaPerTempat as $tempat)
                                    <tr>
                                        <td class="ps-4 fw-semibold">
                                            {{ $tempat['name'] }}
                                            @unless ($tempat['dijual'])
                                                <span class="badge bg-secondary-subtle text-secondary ms-1">Tidak dijual</span>
                                            @endunless
                                        </td>
                                        <td class="pe-4">
                                            @if ($tempat['harga'] !== null)
                                                <span class="fw-semibold">Rp {{ number_format($tempat['harga'], 0, ',', '.') }}</span>
                                                <span class="badge bg-primary-subtle text-primary ms-1">Menimpa default</span>
                                            @else
                                                <span class="text-muted">Ikut harga default</span>
                                            @endif
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
            @endif
        @else
            <div class="card w-100 mb-4">
                <div class="card-body p-4 text-center py-5">
                    <i class="ti ti-ticket-off fs-10 text-muted d-block mb-3" aria-hidden="true"></i>
                    <h5 class="fw-semibold text-muted mb-1">Penjualan Tiket Belum Aktif</h5>
                    <p class="text-muted small mb-0">Aktifkan tombol penjualan tiket di bagian atas untuk mengatur jadwal, harga, dan tautan check-in.</p>
                </div>
            </div>
        @endif

        <div class="ev-save-bar d-flex flex-wrap align-items-center justify-content-between gap-2">
            <span class="small text-muted">Simpan untuk menerapkan status dan konfigurasi tiket.</span>
            <button type="button" wire:click="save" class="btn btn-primary" wire:loading.attr="disabled" wire:target="save">
                <span wire:loading.remove wire:target="save"><i class="ti ti-device-floppy me-1"></i> Simpan Pengaturan</span>
                <span wire:loading wire:target="save"><span class="spinner-border spinner-border-sm me-1" role="status" aria-hidden="true"></span> Menyimpan...</span>
            </button>
        </div>
    </div>

    {{-- TAB 2: AKSES CHECK-IN PANITIA --}}
    <div x-show="tab === 'checkin'" x-cloak>
        @if ($ticket_active)
            <div class="card w-100 mb-4">
                <div class="card-body p-4">
                    <h5 class="card-title fw-semibold mb-1">Akses Check-in Panitia</h5>
                    <p class="text-muted small mb-4">
                        Buat link statis agar panitia bisa scan QR tiket di gerbang tanpa login.
                        URL <strong>tidak berubah</strong> kecuali Anda memutar token secara manual.
                    </p>

                    @if ($eventner->checkin_token)
                        <div class="border rounded p-3 bg-body-tertiary">
                            <div class="mb-3">
                                <label for="checkinUrl" class="form-label fw-semibold">URL Halaman Scan (Statis)</label>
                                <div class="input-group">
                                    <input type="text" class="form-control font-monospace" readonly value="{{ route('event.checkin.scan', $eventner->checkin_token) }}" id="checkinUrl">
                                    <button class="btn btn-outline-primary" type="button"
                                        onclick="navigator.clipboard.writeText(document.getElementById('checkinUrl').value); this.innerHTML='<i class=\'ti ti-check\'></i> Tersalin'; setTimeout(()=>this.innerHTML='<i class=\'ti ti-copy\'></i> Salin', 1500)">
                                        <i class="ti ti-copy"></i> Salin
                                    </button>
                                </div>
                                <div class="form-text">Bagikan ke panitia gerbang. Link tetap berlaku sampai di-rotate atau dicabut.</div>
                            </div>
                            <div class="d-flex flex-wrap gap-2">
                                <button type="button" wire:click="regenerateCheckinToken" class="btn btn-outline-warning btn-sm" wire:loading.attr="disabled"
                                    wire:confirm="Rotate token? URL lama tidak berlaku lagi.">
                                    <i class="ti ti-refresh me-1"></i> Rotate Token
                                </button>
                                <button type="button" wire:click="revokeCheckinAccess" class="btn btn-outline-danger btn-sm" wire:loading.attr="disabled"
                                    wire:confirm="Cabut akses check-in? Link lama akan hangus.">
                                    <i class="ti ti-trash me-1"></i> Cabut Akses
                                </button>
                            </div>
                        </div>
                    @else
                        <div class="text-center py-4 border rounded bg-body-tertiary">
                            <i class="ti ti-scan fs-10 text-muted d-block mb-2" aria-hidden="true"></i>
                            <h6 class="fw-semibold text-muted mb-1">Belum ada akses check-in</h6>
                            <p class="text-muted small mb-3">Buat link statis untuk memindai QR tiket penonton di gerbang masuk.</p>
                            <button type="button" wire:click="generateCheckinAccess" class="btn btn-primary btn-sm" wire:loading.attr="disabled">
                                <i class="ti ti-plus me-1"></i> Generate Akses Check-in
                            </button>
                        </div>
                    @endif
                </div>
            </div>

            @php $gateVenues = $eventner->activeVenues(); @endphp
            @if ($gateVenues->count() > 1)
                <div class="card w-100 mb-4">
                    <div class="card-body p-4 pb-3">
                        <h5 class="card-title fw-semibold mb-1">Token Check-in per Tempat</h5>
                        <p class="text-muted small mb-0">
                            Buat link scan khusus untuk tiap tempat. Tiket dari tempat lain akan ditolak di gerbang ini; tempat tanpa token memakai link scan event di atas.
                        </p>
                    </div>
                    <div class="table-responsive">
                        <table class="table align-middle mb-0">
                            <thead class="table-light">
                                <tr>
                                    <th class="border-bottom-0 ps-4"><h6 class="fw-semibold mb-0">Nama Tempat</h6></th>
                                    <th class="border-bottom-0"><h6 class="fw-semibold mb-0">Link Scan Gerbang</h6></th>
                                    <th class="border-bottom-0 text-end pe-4"><h6 class="fw-semibold mb-0">Aksi</h6></th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($gateVenues as $venue)
                                    <tr>
                                        <td class="ps-4 fw-semibold">{{ $venue->name }}</td>
                                        <td>
                                            @if ($venue->checkin_token)
                                                <div class="input-group input-group-sm">
                                                    <input type="text" class="form-control font-monospace" readonly
                                                        value="{{ route('event.checkin.scan', $venue->checkin_token) }}"
                                                        id="gateUrl{{ $venue->id }}" aria-label="URL scan gerbang {{ $venue->name }}">
                                                    <button class="btn btn-outline-primary" type="button" aria-label="Salin link gerbang {{ $venue->name }}"
                                                        onclick="navigator.clipboard.writeText(document.getElementById('gateUrl{{ $venue->id }}').value); this.innerHTML='<i class=\'ti ti-check\'></i>'; setTimeout(()=>this.innerHTML='<i class=\'ti ti-copy\'></i>', 1500)">
                                                        <i class="ti ti-copy" aria-hidden="true"></i>
                                                    </button>
                                                </div>
                                            @else
                                                <span class="text-muted small">Belum ada (pakai link scan event)</span>
                                            @endif
                                        </td>
                                        <td class="text-end pe-4 text-nowrap">
                                            @if ($venue->checkin_token)
                                                <button type="button" wire:click="regenerateVenueToken({{ $venue->id }})"
                                                    class="btn btn-sm btn-outline-warning me-1" wire:loading.attr="disabled"
                                                    wire:confirm="Rotasi token gerbang {{ $venue->name }}? Link lama tidak berlaku lagi.">
                                                    Rotate
                                                </button>
                                                <button type="button" wire:click="revokeVenueToken({{ $venue->id }})"
                                                    class="btn btn-sm btn-outline-danger" wire:loading.attr="disabled"
                                                    wire:confirm="Cabut token gerbang {{ $venue->name }}?">
                                                    Cabut
                                                </button>
                                            @else
                                                <button type="button" wire:click="generateVenueToken({{ $venue->id }})"
                                                    class="btn btn-sm btn-outline-primary" wire:loading.attr="disabled">
                                                    Buat Token
                                                </button>
                                            @endif
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
            @endif
        @else
            <div class="card w-100 mb-4">
                <div class="card-body p-4 text-center py-5">
                    <i class="ti ti-scan fs-10 text-muted d-block mb-3" aria-hidden="true"></i>
                    <h5 class="fw-semibold text-muted mb-1">Akses Check-in Belum Tersedia</h5>
                    <p class="text-muted small mb-0">Aktifkan dan simpan penjualan tiket online terlebih dahulu untuk membuat link check-in panitia.</p>
                </div>
            </div>
        @endif
    </div>
</div>
