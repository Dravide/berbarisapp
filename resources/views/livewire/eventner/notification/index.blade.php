<div>
    <div class="card bg-info-subtle shadow-none position-relative overflow-hidden mb-4">
        <div class="card-body px-4 py-3">
            <div class="row align-items-center">
                <div class="col-9">
                    <h4 class="fw-semibold mb-8">Kirim Notifikasi</h4>
                    <nav aria-label="breadcrumb">
                        <ol class="breadcrumb">
                            <li class="breadcrumb-item"><a class="text-muted text-decoration-none" href="{{ route('dashboard') }}">Home</a></li>
                            <li class="breadcrumb-item active" aria-current="page">Kirim Notifikasi</li>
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
        <div class="col-lg-6">
            <div class="card w-100 mb-4">
                <div class="card-body p-4">
                    <h5 class="card-title fw-semibold mb-1"><i class="ti ti-bell me-1 text-primary" aria-hidden="true"></i> Pesan Baru</h5>
                    <p class="text-muted small mb-4">Kirim pengumuman atau pembaruan penting ke perangkat peserta yang terdaftar.</p>

                    <form wire:submit="send">
                        <div class="mb-3">
                            <label for="notif_title" class="form-label fw-semibold">Judul <span class="text-danger">*</span></label>
                            <input type="text" id="notif_title" class="form-control @error('title') is-invalid @enderror" wire:model="title" maxlength="100" placeholder="Contoh: Info Technical Meeting">
                            @error('title') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>

                        <div class="mb-3">
                            <label for="notif_body" class="form-label fw-semibold">Isi Pesan <span class="text-danger">*</span></label>
                            <textarea id="notif_body" class="form-control @error('body') is-invalid @enderror" wire:model="body" rows="4" maxlength="1000" placeholder="Tulis pesan untuk peserta..."></textarea>
                            @error('body') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>

                        <div class="mb-3">
                            <label for="notif_target" class="form-label fw-semibold">Target</label>
                            <select id="notif_target" class="form-select @error('target') is-invalid @enderror" wire:model="target">
                                <option value="broadcast">Semua Peserta</option>
                                <option value="registration">Satu Sekolah/Pasukan</option>
                            </select>
                            @error('target') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>

                        <div class="mb-4" wire:ignore>
                            <label for="notif_registration" class="form-label fw-semibold">Pilih Peserta</label>
                            <select id="notif_registration" class="form-select @error('registrationId') is-invalid @enderror" wire:model="registrationId" @if($target !== 'registration') disabled @endif>
                                <option value="">Pilih sekolah/pasukan</option>
                                @foreach($registrations as $r)
                                    <option value="{{ $r->id }}">{{ $r->display_name }}</option>
                                @endforeach
                            </select>
                            @error('registrationId') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>

                        <button type="submit" class="btn btn-primary w-100" @disabled($sending) wire:loading.attr="disabled" wire:target="send">
                            <span wire:loading.remove wire:target="send">
                                @if($sending)
                                    <span class="d-inline-flex align-items-center gap-2">
                                        <span class="spinner-border spinner-border-sm" role="status" aria-hidden="true"></span> Mengirim...
                                    </span>
                                @else
                                    <i class="ti ti-send me-1"></i> Kirim
                                @endif
                            </span>
                            <span wire:loading wire:target="send">
                                <span class="spinner-border spinner-border-sm me-1" role="status" aria-hidden="true"></span> Mengirim...
                            </span>
                        </button>
                    </form>
                </div>
            </div>
        </div>

        <div class="col-lg-6">
            <div class="card w-100 mb-4">
                <div class="card-body p-4">
                    <h5 class="card-title fw-semibold mb-1"><i class="ti ti-info-circle me-1 text-primary" aria-hidden="true"></i> Cara Kerja</h5>
                    <p class="text-muted small mb-3">Panduan singkat pengiriman notifikasi ke peserta event.</p>
                    <ul class="small text-muted mb-0 ps-3">
                        <li class="mb-2"><strong class="text-body">Semua Peserta</strong>: notifikasi dikirim ke semua device peserta yang sudah scan QR di event ini.</li>
                        <li class="mb-2"><strong class="text-body">Satu Sekolah/Pasukan</strong>: kirim ke semua device milik peserta tertentu.</li>
                        <li>Notifikasi muncul di aplikasi peserta sebagai push notification.</li>
                    </ul>
                </div>
            </div>
        </div>
    </div>
</div>
