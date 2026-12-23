@php
    // Aturan password disusun sekali di sini dan dicerminkan ke atribut `minlength`
    // di kedua kolom password baru, supaya batas di klien tidak pernah berbeda
    // dari batas di server.
    $minBaru = 8;
@endphp

<div>
    <div class="card bg-info-subtle shadow-none position-relative overflow-hidden mb-4">
        <div class="card-body px-4 py-3">
            <div class="row align-items-center">
                <div class="col-9">
                    <h4 class="fw-semibold mb-8">Ganti Password</h4>
                    <nav aria-label="breadcrumb">
                        <ol class="breadcrumb">
                            <li class="breadcrumb-item"><a class="text-muted text-decoration-none" href="{{ route('dashboard') }}">Home</a></li>
                            <li class="breadcrumb-item">Pengaturan Akun</li>
                            <li class="breadcrumb-item active" aria-current="page">Ganti Password</li>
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
        <div class="col-lg-7">
            <div class="card w-100 mb-0">
                <div class="card-body p-4">
                    <div class="mb-4">
                        <h5 class="card-title fw-semibold mb-1">Perbarui Password Akun</h5>
                        <p class="text-muted small mb-0">Gunakan kombinasi minimal {{ $minBaru }} karakter yang sulit ditebak.</p>
                    </div>

                    <form wire:submit="save">
                        <div class="mb-3">
                            <label for="password_lama" class="form-label fw-semibold">Password Saat Ini <span class="text-danger">*</span></label>
                            <input type="password" id="password_lama" class="form-control @error('password_lama') is-invalid @enderror"
                                wire:model="password_lama" autocomplete="current-password"
                                placeholder="Masukkan password yang dipakai sekarang" required>
                            @error('password_lama') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>

                        <div class="mb-3">
                            <label for="password_baru" class="form-label fw-semibold">Password Baru <span class="text-danger">*</span></label>
                            <input type="password" id="password_baru" class="form-control @error('password_baru') is-invalid @enderror"
                                wire:model="password_baru" autocomplete="new-password"
                                minlength="{{ $minBaru }}" placeholder="Minimal {{ $minBaru }} karakter" required>
                            @error('password_baru') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>

                        <div class="mb-4">
                            <label for="password_baru_confirmation" class="form-label fw-semibold">Ulangi Password Baru <span class="text-danger">*</span></label>
                            {{-- Pesan "konfirmasi tidak cocok" muncul di kolom Password Baru:
                                 aturan `confirmed` menempelkan errornya ke atribut aslinya,
                                 bukan ke kolom `_confirmation`. --}}
                            <input type="password" id="password_baru_confirmation" class="form-control"
                                wire:model="password_baru_confirmation" autocomplete="new-password"
                                minlength="{{ $minBaru }}" placeholder="Ketik ulang password baru" required>
                        </div>

                        <div class="d-flex justify-content-end">
                            <button type="submit" class="btn btn-primary" wire:loading.attr="disabled" wire:target="save">
                                <span wire:loading.remove wire:target="save">
                                    <i class="ti ti-lock me-1"></i> Simpan Password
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

        <div class="col-lg-5">
            <div class="card w-100 mb-0">
                <div class="card-body p-4">
                    <h5 class="card-title fw-semibold mb-3">
                        <i class="ti ti-shield-lock text-primary me-1"></i> Catatan Keamanan
                    </h5>
                    <p class="text-muted small mb-3">
                        Password dipakai untuk masuk ke <strong>/login</strong>. Setelah diganti, sesi yang sedang
                        terbuka di perangkat lain tetap berjalan sampai kedaluwarsa sendiri.
                    </p>
                    <div class="alert alert-light border small mb-0">
                        <i class="ti ti-info-circle text-primary me-1"></i>
                        Lupa password saat ini? Keluar lalu pakai tautan
                        <strong>Lupa Password</strong> di halaman login untuk mengatur ulang lewat email terdaftar.
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
