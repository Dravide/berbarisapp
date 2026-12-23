@php
    // Label status tiket dipakai di tabel & modal detail (satu tempat saja).
    $ticketLabel = function ($venue) {
        if ($venue->ticket_price === null && $venue->ticket_kuota === null) {
            return ['text' => 'Ikut default event', 'class' => 'text-muted'];
        }

        if ($venue->ticket_price !== null) {
            return ['text' => 'Rp ' . number_format($venue->ticket_price, 0, ',', '.'), 'class' => 'text-body fw-semibold'];
        }

        return ['text' => 'Kuota saja', 'class' => 'text-muted'];
    };
@endphp

<div>
    {{-- Page Header --}}
    <div class="card bg-info-subtle shadow-none position-relative overflow-hidden mb-4">
        <div class="card-body px-4 py-3">
            <div class="row align-items-center">
                <div class="col-9">
                    <h4 class="fw-semibold mb-8">Tempat Pelaksanaan</h4>
                    <nav aria-label="breadcrumb">
                        <ol class="breadcrumb">
                            <li class="breadcrumb-item">
                                <a class="text-muted text-decoration-none" href="{{ route('dashboard') }}">Home</a>
                            </li>
                            <li class="breadcrumb-item active" aria-current="page">Tempat Pelaksanaan</li>
                        </ol>
                    </nav>
                </div>
                <div class="col-3 text-end mb-n5">
                    <img src="{{ asset('templates/assets/images/breadcrumb/ChatBc.png') }}" alt="" class="img-fluid mb-n4" style="max-height: 80px;" />
                </div>
            </div>
        </div>
    </div>

    <div class="card w-100 mb-4">
        <div class="card-body p-4">
            <div class="d-flex flex-wrap justify-content-between align-items-center gap-3 pb-3 mb-4 border-bottom">
                <div>
                    <h5 class="card-title fw-semibold mb-1">Daftar Tempat</h5>
                    <p class="text-muted small mb-0">Kelola lokasi pelaksanaan, harga tiket per tempat, dan token gerbang check-in.</p>
                </div>
                <button type="button" class="btn btn-primary btn-sm" wire:click="create">
                    <i class="ti ti-plus me-1"></i> Tambah Tempat
                </button>
            </div>

            @if($this->venues->isEmpty())
                <div class="text-center py-5">
                    <i class="ti ti-map-pin-off fs-10 text-muted d-block mb-3" aria-hidden="true"></i>
                    <h5 class="fw-semibold text-muted">Belum ada Tempat Pelaksanaan</h5>
                    <p class="text-muted mb-3">Tambahkan tempat bila lomba digelar di lebih dari satu lokasi, misalnya LOBB di SMA 1 dan RUKIBRA di SMA 2.</p>
                    <button type="button" class="btn btn-primary btn-sm" wire:click="create">
                        <i class="ti ti-plus me-1"></i> Tambah Tempat
                    </button>
                </div>
            @else
                {{-- Tabel ringkas: alamat panjang, peta, dan token gerbang ada di modal Detail. --}}
                <div class="table-responsive">
                    <table class="table align-middle mb-0 w-100">
                        <thead class="table-light">
                            <tr>
                                <th class="border-bottom-0 ps-0"><h6 class="fw-semibold mb-0">Nama Tempat</h6></th>
                                <th class="border-bottom-0"><h6 class="fw-semibold mb-0">Alamat</h6></th>
                                <th class="border-bottom-0 text-center"><h6 class="fw-semibold mb-0">Tingkat</h6></th>
                                <th class="border-bottom-0"><h6 class="fw-semibold mb-0">Tiket</h6></th>
                                <th class="border-bottom-0 text-center"><h6 class="fw-semibold mb-0">Status</h6></th>
                                <th class="border-bottom-0 text-end"><h6 class="fw-semibold mb-0">Aksi</h6></th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($this->venues as $venue)
                                @php $stat = $this->ticketStats[$venue->id]; @endphp
                                <tr>
                                    <td class="ps-0">
                                        <h6 class="fw-semibold mb-0 text-primary">
                                            <i class="ti ti-map-pin me-1"></i>{{ $venue->name }}
                                        </h6>
                                        @if($venue->checkin_token)
                                            <span class="fs-2 text-success"><i class="ti ti-door-enter me-1"></i>Gerbang sendiri</span>
                                        @else
                                            <span class="fs-2 text-muted"><i class="ti ti-door-enter me-1"></i>Pakai token event</span>
                                        @endif
                                    </td>
                                    <td style="max-width: 260px;">
                                        @if($venue->alamat)
                                            {{-- Teks penuh ada di modal Detail; di sini dipotong agar kolom lain lega. --}}
                                            <div class="text-truncate" title="{{ $venue->alamat }}">{{ $venue->alamat }}</div>
                                        @else
                                            <span class="text-muted">-</span>
                                        @endif
                                    </td>
                                    <td class="text-center">
                                        @if($venue->competition_categories_count > 0)
                                            <span class="badge bg-primary-subtle text-primary">{{ $venue->competition_categories_count }}</span>
                                        @else
                                            <span class="text-muted">0</span>
                                        @endif
                                    </td>
                                    @php $tiket = $ticketLabel($venue); @endphp
                                    <td>
                                        <div class="{{ $tiket['class'] }} fs-2">{{ $tiket['text'] }}</div>
                                        <div class="fs-2">
                                            <span class="text-body">{{ $stat['sold'] }} terjual</span>
                                            @if($stat['remaining'] === null)
                                                <span class="text-muted">&middot; tanpa kuota</span>
                                            @else
                                                <span class="{{ $stat['remaining'] > 0 ? 'text-success' : 'text-danger' }}">&middot; sisa {{ $stat['remaining'] }}</span>
                                            @endif
                                        </div>
                                    </td>
                                    <td class="text-center">
                                        <button type="button" wire:click="toggleActive({{ $venue->id }})" class="btn btn-sm border-0 btn-link p-0 text-decoration-none" aria-label="Ubah status {{ $venue->name }}">
                                            @if($venue->is_active)
                                                <span class="badge rounded-pill bg-success-subtle text-success d-inline-flex align-items-center gap-1 px-2 py-1">
                                                    <span class="ev-status-dot" aria-hidden="true"></span> Aktif
                                                </span>
                                            @else
                                                <span class="badge rounded-pill bg-danger-subtle text-danger d-inline-flex align-items-center gap-1 px-2 py-1">
                                                    <span class="ev-status-dot" aria-hidden="true"></span> Nonaktif
                                                </span>
                                            @endif
                                        </button>
                                    </td>
                                    <td class="text-end text-nowrap">
                                        <button type="button" class="btn btn-sm btn-outline-secondary p-1 me-1" wire:click="openDetail({{ $venue->id }})" title="Detail Tempat" aria-label="Detail Tempat">
                                            <i class="ti ti-info-circle fs-4"></i>
                                        </button>
                                        <button type="button" class="btn btn-sm btn-outline-primary p-1 me-1" wire:click="edit({{ $venue->id }})" title="Edit Tempat" aria-label="Edit Tempat">
                                            <i class="ti ti-edit fs-4"></i>
                                        </button>
                                        <button type="button" class="btn btn-sm btn-outline-danger p-1" wire:click="delete({{ $venue->id }})" title="Hapus Tempat" aria-label="Hapus Tempat"
                                            wire:confirm="Hapus tempat ini?">
                                            <i class="ti ti-trash fs-4"></i>
                                        </button>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @endif
        </div>
    </div>

    {{-- Modal Detail Tempat --}}
    @if($showDetailModal && $this->detailVenue)
        @php
            $venue = $this->detailVenue;
            $stat = $this->ticketStats[$venue->id];
        @endphp
        <div class="modal fade show d-block" tabindex="-1" style="background-color: rgba(0,0,0,0.5);" wire:keydown.escape="closeDetailModal">
            <div class="modal-dialog modal-dialog-centered modal-dialog-scrollable modal-lg">
                <div class="modal-content">
                    <div class="modal-header border-bottom">
                        <h5 class="modal-title fw-semibold">
                            <i class="ti ti-map-pin text-primary me-1"></i> {{ $venue->name }}
                        </h5>
                        <button type="button" class="btn-close" wire:click="closeDetailModal" aria-label="Tutup"></button>
                    </div>
                    <div class="modal-body p-4" style="max-height: 70vh; overflow-y: auto;">
                        <div class="row g-3">
                            <div class="col-md-6">
                                <div class="text-muted fs-2 mb-1">Alamat</div>
                                @if($venue->alamat)
                                    <p class="mb-1 text-body">{{ $venue->alamat }}</p>
                                @else
                                    <p class="mb-1 text-muted">Belum diisi</p>
                                @endif
                                @if($venue->google_maps_url)
                                    <a href="{{ $venue->google_maps_url }}" target="_blank" rel="noopener" class="fs-2 text-decoration-underline">
                                        <i class="ti ti-map-2 me-1"></i>Buka di Google Maps
                                    </a>
                                @else
                                    <span class="fs-2 text-muted">Belum ada link peta</span>
                                @endif
                            </div>

                            <div class="col-md-6">
                                <div class="text-muted fs-2 mb-1">Koordinat</div>
                                @if($venue->latitude || $venue->longitude)
                                    <p class="mb-1 text-body">{{ $venue->latitude ?: '-' }}, {{ $venue->longitude ?: '-' }}</p>
                                @else
                                    <p class="mb-1 text-muted">Belum diisi</p>
                                @endif
                            </div>

                            <div class="col-md-6">
                                <div class="text-muted fs-2 mb-1">Dipakai tingkat lomba</div>
                                @if($venue->competition_categories_count > 0)
                                    <p class="mb-0 text-body">{{ $venue->competition_categories_count }} tingkat lomba
                                        <span class="text-muted fs-2">(pindahkan tingkatnya bila tempat ini ingin dihapus).</span>
                                    </p>
                                @else
                                    <p class="mb-0 text-muted">Belum dipakai tingkat lomba mana pun</p>
                                @endif
                            </div>

                            <div class="col-md-6">
                                <div class="text-muted fs-2 mb-1">Status</div>
                                <button type="button" wire:click="toggleActive({{ $venue->id }})" class="btn btn-sm border-0 btn-link p-0 text-decoration-none" aria-label="Ubah status tempat">
                                    @if($venue->is_active)
                                        <span class="badge rounded-pill bg-success-subtle text-success d-inline-flex align-items-center gap-1 px-2 py-1">
                                            <span class="ev-status-dot" aria-hidden="true"></span> Aktif
                                        </span>
                                    @else
                                        <span class="badge rounded-pill bg-danger-subtle text-danger d-inline-flex align-items-center gap-1 px-2 py-1">
                                            <span class="ev-status-dot" aria-hidden="true"></span> Nonaktif
                                        </span>
                                    @endif
                                </button>
                            </div>

                            <div class="col-12">
                                <hr class="my-2">
                                <div class="text-muted fs-2 mb-2">Tiket tempat ini</div>
                                <div class="row g-3">
                                    <div class="col-6 col-md-3">
                                        <div class="text-muted fs-2">Harga</div>
                                        <div class="fw-semibold text-body">
                                            @if($venue->ticket_price !== null)
                                                Rp {{ number_format($venue->ticket_price, 0, ',', '.') }}
                                            @else
                                                <span class="text-muted fw-normal">Ikut harga default event</span>
                                            @endif
                                        </div>
                                    </div>
                                    <div class="col-6 col-md-3">
                                        <div class="text-muted fs-2">Kuota</div>
                                        <div class="fw-semibold text-body">
                                            {{ $venue->ticket_kuota === null ? 'Tanpa batas' : number_format($venue->ticket_kuota, 0, ',', '.') }}
                                        </div>
                                    </div>
                                    <div class="col-6 col-md-3">
                                        <div class="text-muted fs-2">Terjual</div>
                                        <div class="fw-semibold text-body">{{ $stat['sold'] }} tiket</div>
                                    </div>
                                    <div class="col-6 col-md-3">
                                        <div class="text-muted fs-2">Sisa</div>
                                        <div class="fw-semibold {{ $stat['remaining'] === null ? 'text-muted' : ($stat['remaining'] > 0 ? 'text-success' : 'text-danger') }}">
                                            {{ $stat['remaining'] === null ? 'Tanpa kuota' : $stat['remaining'] . ' tiket' }}
                                        </div>
                                    </div>
                                </div>
                                @if($stat['pending'] > 0)
                                    <div class="alert alert-warning py-2 px-3 mt-3 mb-0 fs-2 border-0 bg-warning-subtle text-warning">
                                        <i class="ti ti-clock me-1"></i> {{ $stat['pending'] }} tiket masih menunggu pembayaran.
                                    </div>
                                @endif
                            </div>

                            <div class="col-12">
                                <hr class="my-2">
                                <div class="text-muted fs-2 mb-1">Token Gerbang</div>
                                <p class="fs-2 text-muted mb-2">
                                    Token khusus tempat ini, terpisah dari token event. Berguna saat tiap tempat punya petugas gerbang sendiri,
                                    sehingga merotasi token event tidak ikut mematikan gerbang ini.
                                </p>
                                @if($venue->checkin_token)
                                    <div class="d-flex flex-wrap align-items-center gap-2">
                                        <code class="fs-2">{{ \Illuminate\Support\Str::limit($venue->checkin_token, 20) }}</code>
                                        <button type="button" class="btn btn-sm btn-outline-warning py-0 px-2 fs-2"
                                            wire:click="regenerateCheckinToken({{ $venue->id }})"
                                            wire:confirm="Rotasi token gerbang {{ $venue->name }}? Tautan lama tidak berlaku lagi.">
                                            Rotasi
                                        </button>
                                        <button type="button" class="btn btn-sm btn-outline-danger py-0 px-2 fs-2"
                                            wire:click="revokeCheckinToken({{ $venue->id }})"
                                            wire:confirm="Cabut token gerbang {{ $venue->name }}?">
                                            Cabut
                                        </button>
                                    </div>
                                @else
                                    <div class="d-flex flex-wrap align-items-center gap-2">
                                        <button type="button" class="btn btn-sm btn-outline-primary py-0 px-2 fs-2"
                                            wire:click="generateCheckinToken({{ $venue->id }})">
                                            Buat token gerbang
                                        </button>
                                        <span class="fs-2 text-muted">Saat ini memakai token event.</span>
                                    </div>
                                @endif
                            </div>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-light" wire:click="closeDetailModal">Tutup</button>
                        <button type="button" class="btn btn-primary" wire:click="edit({{ $venue->id }})">
                            <i class="ti ti-edit me-1"></i> Edit Tempat
                        </button>
                    </div>
                </div>
            </div>
        </div>
    @endif

    {{-- Modal Form Tambah / Edit Tempat --}}
    @if($showFormModal)
        <div class="modal fade show d-block" tabindex="-1" style="background-color: rgba(0,0,0,0.5);" wire:keydown.escape="closeFormModal">
            <div class="modal-dialog modal-dialog-centered modal-dialog-scrollable modal-lg">
                <div class="modal-content">
                    <div class="modal-header border-bottom">
                        <h5 class="modal-title fw-semibold">{{ $isEditMode ? 'Edit Tempat' : 'Tambah Tempat' }}</h5>
                        <button type="button" class="btn-close" wire:click="closeFormModal" aria-label="Tutup"></button>
                    </div>
                    <form wire:submit="save">
                        <div class="modal-body p-4" style="max-height: 70vh; overflow-y: auto;">
                            <div class="mb-3">
                                <label for="venue-name" class="form-label fw-semibold">Nama Tempat <span class="text-danger">*</span></label>
                                <input type="text" id="venue-name" class="form-control @error('name') is-invalid @enderror" wire:model="name" placeholder="Misal: SMA 1" required>
                                @error('name') <div class="invalid-feedback">{{ $message }}</div> @enderror
                                <div class="form-text">Sebutan singkat yang dipakai panitia &amp; dicetak di tiket.</div>
                            </div>

                            <div class="mb-3">
                                <label for="venue-alamat" class="form-label fw-semibold">Alamat <span class="text-muted fw-normal">(Opsional)</span></label>
                                <input type="text" id="venue-alamat" class="form-control @error('alamat') is-invalid @enderror" wire:model="alamat" placeholder="Misal: Jl. Melati No. 3, Bandung">
                                @error('alamat') <div class="invalid-feedback">{{ $message }}</div> @enderror
                            </div>

                            <div class="mb-3">
                                <label for="venue-maps" class="form-label fw-semibold">Link Google Maps <span class="text-muted fw-normal">(Opsional)</span></label>
                                <input type="url" id="venue-maps" class="form-control @error('google_maps_url') is-invalid @enderror" wire:model="google_maps_url" placeholder="https://maps.app.goo.gl/...">
                                @error('google_maps_url') <div class="invalid-feedback">{{ $message }}</div> @enderror
                                <div class="form-text">Dicetak sebagai tautan yang bisa dipindai di tiket.</div>
                            </div>

                            <div class="row g-3 mb-3">
                                <div class="col-6">
                                    <label for="venue-lat" class="form-label fw-semibold">Latitude <span class="text-muted fw-normal">(Opsional)</span></label>
                                    <input type="text" id="venue-lat" class="form-control @error('latitude') is-invalid @enderror" wire:model="latitude" placeholder="-6.9147">
                                    @error('latitude') <div class="invalid-feedback">{{ $message }}</div> @enderror
                                </div>
                                <div class="col-6">
                                    <label for="venue-lng" class="form-label fw-semibold">Longitude <span class="text-muted fw-normal">(Opsional)</span></label>
                                    <input type="text" id="venue-lng" class="form-control @error('longitude') is-invalid @enderror" wire:model="longitude" placeholder="107.6098">
                                    @error('longitude') <div class="invalid-feedback">{{ $message }}</div> @enderror
                                </div>
                            </div>

                            <hr class="my-3">
                            <p class="fs-2 text-muted mb-3">
                                Tiket untuk tempat ini: kosongkan bila tempat ini tidak dijual terpisah.
                                Kalau ada lebih dari satu tempat berjualan, pembeli memilih tempat saat membeli.
                                Harga di sini <strong>menang</strong> atas harga default di
                                <a href="{{ route('eventner.tickets.settings') }}">Pengaturan Tiket</a>.
                            </p>
                            <div class="row g-3 mb-3">
                                <div class="col-6">
                                    <label for="venue-ticket-price" class="form-label fw-semibold">Harga Tiket <span class="text-muted fw-normal">(Rp)</span></label>
                                    <input type="number" id="venue-ticket-price" class="form-control @error('ticket_price') is-invalid @enderror" wire:model="ticket_price" placeholder="35000" min="0" step="1000">
                                    @error('ticket_price') <div class="invalid-feedback">{{ $message }}</div> @enderror
                                    <div class="form-text">Kosong = pakai harga default event.</div>
                                </div>
                                <div class="col-6">
                                    <label for="venue-ticket-kuota" class="form-label fw-semibold">Kuota Tiket</label>
                                    <input type="number" id="venue-ticket-kuota" class="form-control @error('ticket_kuota') is-invalid @enderror" wire:model="ticket_kuota" placeholder="100" min="0">
                                    @error('ticket_kuota') <div class="invalid-feedback">{{ $message }}</div> @enderror
                                    <div class="form-text">Kosong = tanpa batas.</div>
                                </div>
                            </div>

                            <div class="form-check">
                                <input type="checkbox" class="form-check-input" id="venue-active" wire:model="is_active">
                                <label class="form-check-label" for="venue-active">Aktifkan tempat ini</label>
                            </div>
                        </div>
                        <div class="modal-footer">
                            <button type="button" class="btn btn-light" wire:click="closeFormModal">Batal</button>
                            <button type="submit" class="btn btn-primary" wire:loading.attr="disabled" wire:target="save">
                                <span wire:loading.remove wire:target="save">
                                    <i class="ti ti-{{ $isEditMode ? 'device-floppy' : 'plus' }} me-1"></i> {{ $isEditMode ? 'Simpan' : 'Tambahkan' }}
                                </span>
                                <span wire:loading wire:target="save">
                                    <span class="spinner-border spinner-border-sm me-1" role="status" aria-hidden="true"></span> Menyimpan...
                                </span>
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    @endif
</div>
