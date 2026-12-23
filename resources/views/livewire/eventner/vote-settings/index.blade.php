<div>
    <div class="card bg-info-subtle shadow-none position-relative overflow-hidden mb-4">
        <div class="card-body px-4 py-3">
            <div class="row align-items-center">
                <div class="col-9">
                    <h4 class="fw-semibold mb-8">Pengaturan Vote</h4>
                    <nav aria-label="breadcrumb">
                        <ol class="breadcrumb">
                            <li class="breadcrumb-item"><a class="text-muted text-decoration-none" href="{{ route('dashboard') }}">Home</a></li>
                            <li class="breadcrumb-item">Pengaturan Event</li>
                            <li class="breadcrumb-item active" aria-current="page">Pengaturan Vote</li>
                        </ol>
                    </nav>
                </div>
                <div class="col-3 text-end mb-n5">
                    <img src="{{ asset('templates/assets/images/breadcrumb/ChatBc.png') }}" alt="" class="img-fluid mb-n4" style="max-height: 80px;" />
                </div>
            </div>
        </div>
    </div>

    <form wire:submit="save">
        {{-- Ringkasan Status Vote --}}
        <div class="card w-100 mb-4">
            <div class="card-body p-4">
                <div class="d-flex flex-wrap align-items-center justify-content-between gap-3">
                    <div>
                        <div class="d-flex flex-wrap align-items-center gap-2 mb-1">
                            <h5 class="card-title fw-semibold mb-0">Vote Online</h5>
                            @if ($vote_active)
                                <span class="badge rounded-pill bg-success-subtle text-success px-3 py-2 d-inline-flex align-items-center gap-2">
                                    <span class="ev-status-dot" aria-hidden="true"></span> Aktif
                                </span>
                            @else
                                <span class="badge rounded-pill bg-secondary-subtle text-secondary px-3 py-2 d-inline-flex align-items-center gap-2">
                                    <span class="ev-status-dot" aria-hidden="true"></span> Nonaktif
                                </span>
                            @endif
                            @if ($vote_active && $vote_vip_active)
                                <span class="badge rounded-pill bg-primary-subtle text-primary px-3 py-2">Vote VIP Aktif</span>
                            @endif
                        </div>
                        <p class="text-muted small mb-0">
                            Jika aktif, pengunjung dapat membeli vote untuk mendukung peserta favorit di halaman publik event.
                        </p>
                    </div>

                    <div class="form-check form-switch m-0">
                        <input class="form-check-input" type="checkbox" wire:model.live="vote_active" id="voteActive">
                        <label class="form-check-label fw-semibold" for="voteActive">
                            {{ $vote_active ? 'Aktif' : 'Nonaktif' }}
                        </label>
                    </div>
                </div>
            </div>
        </div>

        @if ($vote_active)
            <div class="row g-4 mb-4">
                {{-- Jadwal & Mode VIP --}}
                <div class="col-lg-6">
                    <div class="card w-100 h-100 mb-0">
                        <div class="card-body p-4">
                            <h5 class="card-title fw-semibold mb-1">Jadwal &amp; Mode Voting</h5>
                            <p class="text-muted small mb-4">Tentukan periode voting serta fitur kamera selfie VIP saat livestreaming.</p>

                            <div class="row g-3 mb-4">
                                <div class="col-sm-6">
                                    <label for="vote_start" class="form-label fw-semibold">Voting Mulai <span class="text-muted fw-normal">(Opsional)</span></label>
                                    <input type="datetime-local" id="vote_start" class="form-control @error('vote_start') is-invalid @enderror" wire:model="vote_start">
                                    @error('vote_start') <div class="invalid-feedback">{{ $message }}</div> @enderror
                                    <div class="form-text">Kosongkan jika langsung aktif.</div>
                                </div>
                                <div class="col-sm-6">
                                    <label for="vote_end" class="form-label fw-semibold">Voting Berakhir <span class="text-muted fw-normal">(Opsional)</span></label>
                                    <input type="datetime-local" id="vote_end" class="form-control @error('vote_end') is-invalid @enderror" wire:model="vote_end">
                                    @error('vote_end') <div class="invalid-feedback">{{ $message }}</div> @enderror
                                    <div class="form-text">Kosongkan jika tanpa batas akhir.</div>
                                </div>
                            </div>

                            <div class="pt-3 border-top">
                                <div class="form-check form-switch">
                                    <input class="form-check-input" type="checkbox" wire:model.live="vote_vip_active" id="voteVipActive">
                                    <label class="form-check-label fw-semibold" for="voteVipActive">
                                        Aktifkan Vote VIP (Kamera Selfie &gt; 50 Vote)
                                    </label>
                                </div>
                                <p class="text-muted small mb-0 mt-1">
                                    Aktifkan saat livestreaming berlangsung. Pemilih di atas 50 vote dapat mengambil foto selfie untuk tampil di live overlay.
                                </p>
                            </div>
                        </div>
                    </div>
                </div>

                {{-- Harga & Batas Transaksi --}}
                <div class="col-lg-6">
                    <div class="card w-100 h-100 mb-0">
                        <div class="card-body p-4">
                            <h5 class="card-title fw-semibold mb-1">Harga &amp; Batas Transaksi</h5>
                            <p class="text-muted small mb-4">Atur tarif dasar per poin vote dan batas maksimal per pembayaran QRIS.</p>

                            <div class="mb-3">
                                <label for="vote_price" class="form-label fw-semibold">Harga per 1 Vote (Rp)</label>
                                <div class="input-group">
                                    <span class="input-group-text">Rp</span>
                                    <input type="number" id="vote_price" class="form-control @error('vote_price') is-invalid @enderror" wire:model="vote_price" placeholder="1000" min="0">
                                    @error('vote_price') <div class="invalid-feedback">{{ $message }}</div> @enderror
                                </div>
                                <div class="form-text">Biaya dasar untuk setiap 1 poin vote. Diskon dapat diatur lewat menu Vote Booster.</div>
                            </div>

                            <div>
                                <label for="vote_max_per_order" class="form-label fw-semibold">Maksimal Vote per Transaksi</label>
                                <input type="number" id="vote_max_per_order" class="form-control @error('vote_max_per_order') is-invalid @enderror" wire:model="vote_max_per_order" placeholder="1000" min="1" max="100000">
                                @error('vote_max_per_order') <div class="invalid-feedback">{{ $message }}</div> @enderror
                                <div class="form-text">
                                    Nominal QRIS dihitung dari jumlah vote dikali harga di atas. Isi batas yang wajar untuk satu kali bayar.
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        @endif

        <div class="ev-save-bar d-flex flex-wrap align-items-center justify-content-between gap-2">
            <span class="small text-muted">Perubahan pengaturan vote langsung berlaku di halaman publik setelah disimpan.</span>
            <button type="submit" class="btn btn-primary" wire:loading.attr="disabled" wire:target="save">
                <span wire:loading.remove wire:target="save">
                    <i class="ti ti-device-floppy me-1"></i> Simpan Pengaturan
                </span>
                <span wire:loading wire:target="save">
                    <span class="spinner-border spinner-border-sm me-1" role="status" aria-hidden="true"></span> Menyimpan...
                </span>
            </button>
        </div>
    </form>
</div>
