@php
    $computedStatus = $this->registration_status ?? 'open';
    $deadline = $tanggal_pendaftaran ? \Carbon\Carbon::parse($tanggal_pendaftaran) : null;
    $rootDomain = parse_url(config('app.url'), PHP_URL_HOST);
    $publicUrl = event_url(new \App\Models\Eventner([
        'subdomain' => $subdomain ?: null,
        'slug' => $slug ?: null,
    ]), 'detail');

    $infoErrorKeys = ['nama_event', 'diselenggarakan_oleh', 'deskripsi', 'lokasi', 'venue', 'tingkat_perlombaan', 'latitude', 'longitude', 'tanggal', 'tanggal_akhir', 'tanggal_pendaftaran', 'technical_meeting', 'is_coming_soon', 'coming_soon_mode', 'registration_open_at', 'coming_soon_note'];
    $mediaErrorKeys = ['newLogo', 'newPoster', 'newHeaderBanner'];
    $temaErrorKeys = ['theme_bg', 'theme_primary', 'theme_accent', 'theme_bg_type', 'theme_gradient_dir', 'theme_gradient_color', 'theme_font_sans', 'theme_font_display'];
    $aksesErrorKeys = ['subdomain', 'scoring_code', 'drawing_code', 'link_instagram', 'link_tiktok', 'link_whatsapp', 'link_livestreaming'];

    $hasInfoErrors = $errors->hasAny($infoErrorKeys);
    $hasMediaErrors = $errors->hasAny($mediaErrorKeys);
    $hasTemaErrors = $errors->hasAny($temaErrorKeys);
    $hasAksesErrors = $errors->hasAny($aksesErrorKeys);

    $presets = [
        ['id' => 'ocean', 'name' => 'Ocean', 'primary' => '#0062ff', 'accent' => '#00D4AA'],
        ['id' => 'sunset', 'name' => 'Sunset', 'primary' => '#f97316', 'accent' => '#ef4444'],
        ['id' => 'emerald', 'name' => 'Emerald', 'primary' => '#059669', 'accent' => '#06b6d4'],
        ['id' => 'royal', 'name' => 'Royal', 'primary' => '#7c3aed', 'accent' => '#ec4899'],
        ['id' => 'crimson', 'name' => 'Crimson', 'primary' => '#dc2626', 'accent' => '#fbbf24'],
        ['id' => 'midnight', 'name' => 'Midnight', 'primary' => '#1e293b', 'accent' => '#38bdf8'],
        ['id' => 'forest', 'name' => 'Forest', 'primary' => '#166534', 'accent' => '#84cc16'],
        ['id' => 'cherry', 'name' => 'Cherry', 'primary' => '#be123c', 'accent' => '#f472b6'],
        ['id' => 'tropical', 'name' => 'Tropical', 'primary' => '#0d9488', 'accent' => '#fcd34d'],
        ['id' => 'nebula', 'name' => 'Nebula', 'primary' => '#4338ca', 'accent' => '#c084fc'],
        ['id' => 'mono', 'name' => 'Mono', 'primary' => '#111827', 'accent' => '#6b7280'],
        ['id' => 'rose', 'name' => 'Rose', 'primary' => '#e11d48', 'accent' => '#fda4af'],
    ];

    $fonts = $this->getAvailableFonts();
    $previewSans = collect($fonts['sans'])->firstWhere('id', $theme_font_sans);
    $previewDisplay = collect($fonts['display'])->firstWhere('id', $theme_font_display);
    $previewSansW = $previewSans['weights'] ?? 'wght@400;500;600;700';
    $previewDisplayW = $previewDisplay['weights'] ?? 'wght@500;600;700;800';
    $previewSansUrl = str_replace(' ', '+', $theme_font_sans);
    $previewDisplayUrl = str_replace(' ', '+', $theme_font_display);

    $previewHeroBg = $theme_primary ?: '#0062ff';
    if ($theme_bg_type === 'gradient') {
        $previewHeroBg = "linear-gradient({$theme_gradient_dir}, {$theme_primary}, {$theme_gradient_color})";
    } elseif ($theme_bg_type === 'image') {
        $bgImgSrc = $theme_bg ? $theme_bg->temporaryUrl() : ($theme_bg_url ? asset('storage/' . $theme_bg_url) : null);
        if ($bgImgSrc) {
            $previewHeroBg = "linear-gradient(rgba(15,23,42,0.68), rgba(15,23,42,0.68)), url('{$bgImgSrc}') center/cover no-repeat";
        }
    }
@endphp

<div x-data="{ tab: 'info', dirty: false }">
    {{-- Page Header (Breadcrumb Card sesuai UI_GUIDELINES.md) --}}
    <div class="card bg-info-subtle shadow-none position-relative overflow-hidden mb-4">
        <div class="card-body px-4 py-3">
            <div class="row align-items-center">
                <div class="col-9">
                    <h4 class="fw-semibold mb-8">Profil Event</h4>
                    <nav aria-label="breadcrumb">
                        <ol class="breadcrumb">
                            <li class="breadcrumb-item">
                                <a class="text-muted text-decoration-none" href="{{ route('dashboard') }}">Home</a>
                            </li>
                            <li class="breadcrumb-item active" aria-current="page">Profil Event</li>
                        </ol>
                    </nav>
                </div>
                <div class="col-3 text-end mb-n5">
                    <img src="{{ asset('templates/assets/images/breadcrumb/ChatBc.png') }}" alt="" class="img-fluid mb-n4" style="max-height: 80px;" />
                </div>
            </div>
        </div>
    </div>

    {{-- Global Validation Alert --}}
    @if ($errors->any())
        <div class="alert alert-danger border-0 bg-danger-subtle text-danger mb-4" role="alert">
            <div class="fw-semibold mb-1">
                <i class="ti ti-alert-circle me-1"></i> Gagal menyimpan profil event. Periksa kembali kolom berikut:
            </div>
            <ul class="mb-0 ps-3 small">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form wire:submit="save" x-on:input="dirty = true" x-on:change="dirty = true" x-on:submit="dirty = false">
        {{-- Ringkasan Event & Status Pendaftaran (Selalu Terlihat di Atas Tab) --}}
        <div class="card w-100 mb-4">
            <div class="card-body p-4">
                <div class="d-flex flex-wrap align-items-center justify-content-between gap-3">
                    <div class="d-flex align-items-center gap-3 min-w-0">
                        <div class="ev-logo-thumb">
                            @if ($newLogo)
                                <img src="{{ $newLogo->temporaryUrl() }}" alt="Logo {{ $nama_event }}">
                            @elseif ($logo)
                                <img src="{{ asset('storage/' . $logo) }}" alt="Logo {{ $nama_event }}">
                            @else
                                <i class="ti ti-photo fs-6 text-muted" aria-hidden="true"></i>
                            @endif
                        </div>
                        <div class="min-w-0">
                            <h5 class="fw-semibold mb-1 text-truncate">{{ $nama_event ?: 'Event Belum Dinamai' }}</h5>
                            <p class="text-muted small mb-0 text-truncate">
                                Diselenggarakan oleh {{ $diselenggarakan_oleh ?: 'Penyelenggara belum diisi' }}
                            </p>
                        </div>
                    </div>

                    <div class="d-flex flex-wrap align-items-center gap-2">
                        @if ($subdomain || $slug)
                            <a href="{{ $publicUrl }}" target="_blank" rel="noopener" class="btn btn-outline-primary btn-sm">
                                <i class="ti ti-external-link me-1"></i> Halaman Publik
                            </a>
                        @endif
                        <button type="submit" class="btn btn-primary btn-sm" wire:loading.attr="disabled" wire:target="save">
                            <span wire:loading.remove wire:target="save">
                                <i class="ti ti-device-floppy me-1"></i> Simpan Perubahan
                            </span>
                            <span wire:loading wire:target="save">
                                <span class="spinner-border spinner-border-sm me-1" role="status" aria-hidden="true"></span> Menyimpan...
                            </span>
                        </button>
                    </div>
                </div>

                {{-- Strip Status Pendaftaran Otomatis --}}
                <div class="ev-status-strip d-flex flex-wrap align-items-center justify-content-between gap-3">
                    <div class="d-flex flex-wrap align-items-center gap-2">
                        @if ($computedStatus === 'coming_soon')
                            <span class="badge rounded-pill bg-warning-subtle text-warning-emphasis px-3 py-2 d-inline-flex align-items-center gap-2">
                                <span class="ev-status-dot" aria-hidden="true"></span> Coming Soon (Segera Hadir)
                            </span>
                            <span class="text-muted small">
                                Halaman publik menampilkan mode teaser
                                @if ($registration_open_at)
                                    &middot; otomatis dibuka {{ \Carbon\Carbon::parse($registration_open_at)->translatedFormat('d M Y, H:i') }} WIB.
                                @else
                                    sampai Anda mematikan mode ini.
                                @endif
                            </span>
                        @elseif ($computedStatus === 'open')
                            <span class="badge rounded-pill bg-success-subtle text-success px-3 py-2 d-inline-flex align-items-center gap-2">
                                <span class="ev-status-dot" aria-hidden="true"></span> Open Registration
                            </span>
                            <span class="text-muted small">Peserta dapat mendaftar mandiri dan melengkapi data.</span>
                        @elseif ($computedStatus === 'booking')
                            <span class="badge rounded-pill bg-primary-subtle text-primary px-3 py-2 d-inline-flex align-items-center gap-2">
                                <span class="ev-status-dot" aria-hidden="true"></span> Booking Only
                            </span>
                            <span class="text-muted small">Menunggu Technical Meeting. Peserta hanya bisa booking slot.</span>
                        @elseif ($deadline && $deadline->isPast())
                            <span class="badge rounded-pill bg-danger-subtle text-danger px-3 py-2 d-inline-flex align-items-center gap-2">
                                <span class="ev-status-dot" aria-hidden="true"></span> Tutup (Closed)
                            </span>
                            <span class="text-muted small">
                                Deadline ({{ $deadline->translatedFormat('d M Y') }}) sudah lewat. Geser tanggalnya untuk membuka lagi.
                            </span>
                        @else
                            <span class="badge rounded-pill bg-danger-subtle text-danger px-3 py-2 d-inline-flex align-items-center gap-2">
                                <span class="ev-status-dot" aria-hidden="true"></span> Tutup (Closed)
                            </span>
                            <span class="text-muted small">
                                Deadline Pendaftaran belum diset, sehingga pendaftaran mandiri ditutup.
                            </span>
                        @endif
                    </div>

                    <div class="d-flex flex-wrap gap-3 small text-muted">
                        <span>
                            TM: <strong class="text-body">{{ $technical_meeting ? \Carbon\Carbon::parse($technical_meeting)->translatedFormat('d M Y, H:i') : 'Belum diset' }}</strong>
                        </span>
                        <span>
                            Deadline: <strong class="text-body">{{ $tanggal_pendaftaran ? \Carbon\Carbon::parse($tanggal_pendaftaran)->translatedFormat('d M Y') : 'Belum diset' }}</strong>
                        </span>
                    </div>
                </div>
            </div>
        </div>

        {{-- Navigasi 4 Tab --}}
        <ul class="nav nav-tabs ev-settings-tabs mb-4" role="tablist" aria-label="Bagian pengaturan profil event">
            <li class="nav-item" role="presentation">
                <button type="button" class="nav-link" :class="{ 'active': tab === 'info' }"
                    x-on:click="tab = 'info'" role="tab" :aria-selected="tab === 'info'">
                    <i class="ti ti-info-circle"></i>
                    <span>Informasi &amp; Jadwal</span>
                    @if ($hasInfoErrors)
                        <span class="badge rounded-pill bg-danger ms-1">!</span>
                    @endif
                </button>
            </li>
            <li class="nav-item" role="presentation">
                <button type="button" class="nav-link" :class="{ 'active': tab === 'media' }"
                    x-on:click="tab = 'media'" role="tab" :aria-selected="tab === 'media'">
                    <i class="ti ti-photo"></i>
                    <span>Media &amp; Aset</span>
                    @if ($hasMediaErrors)
                        <span class="badge rounded-pill bg-danger ms-1">!</span>
                    @endif
                </button>
            </li>
            <li class="nav-item" role="presentation">
                <button type="button" class="nav-link" :class="{ 'active': tab === 'tema' }"
                    x-on:click="tab = 'tema'" role="tab" :aria-selected="tab === 'tema'">
                    <i class="ti ti-palette"></i>
                    <span>Tampilan &amp; Tema</span>
                    @if ($hasTemaErrors)
                        <span class="badge rounded-pill bg-danger ms-1">!</span>
                    @endif
                </button>
            </li>
            <li class="nav-item" role="presentation">
                <button type="button" class="nav-link" :class="{ 'active': tab === 'akses' }"
                    x-on:click="tab = 'akses'" role="tab" :aria-selected="tab === 'akses'">
                    <i class="ti ti-link"></i>
                    <span>Tautan &amp; Akses</span>
                    @if ($hasAksesErrors)
                        <span class="badge rounded-pill bg-danger ms-1">!</span>
                    @endif
                </button>
            </li>
        </ul>

        {{-- ============================================================ --}}
        {{-- TAB 1: INFORMASI & JADWAL --}}
        {{-- ============================================================ --}}
        <div x-show="tab === 'info'" x-cloak>
            {{-- Identitas Acara --}}
            <div class="card w-100 mb-4">
                <div class="card-body p-4">
                    <div class="mb-3">
                        <h5 class="card-title fw-semibold mb-1">Identitas Acara</h5>
                        <p class="text-muted small mb-0">Informasi utama yang tampil di halaman publik dan dokumen sertifikat.</p>
                    </div>
                    <div class="row g-3">
                        <div class="col-md-6">
                            <label for="nama_event" class="form-label fw-semibold">Nama Event <span class="text-danger">*</span></label>
                            <input type="text" id="nama_event" class="form-control @error('nama_event') is-invalid @enderror" wire:model="nama_event" required>
                            @error('nama_event') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>
                        <div class="col-md-6">
                            <label for="diselenggarakan_oleh" class="form-label fw-semibold">Penyelenggara <span class="text-danger">*</span></label>
                            <input type="text" id="diselenggarakan_oleh" class="form-control @error('diselenggarakan_oleh') is-invalid @enderror" wire:model="diselenggarakan_oleh" required>
                            @error('diselenggarakan_oleh') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>
                        <div class="col-12">
                            <label for="deskripsi" class="form-label fw-semibold">Deskripsi Event <span class="text-muted fw-normal">(Opsional)</span></label>
                            <textarea id="deskripsi" class="form-control @error('deskripsi') is-invalid @enderror" wire:model="deskripsi" rows="3" placeholder="Ceritakan singkat tentang acara Anda..."></textarea>
                            @error('deskripsi') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>
                    </div>
                </div>
            </div>

            {{-- Lokasi & Lingkup Perlombaan --}}
            <div class="card w-100 mb-4">
                <div class="card-body p-4">
                    <div class="mb-3">
                        <h5 class="card-title fw-semibold mb-1">Lokasi &amp; Lingkup Perlombaan</h5>
                        <p class="text-muted small mb-0">Alamat pelaksanaan, nama venue, tingkat perlombaan, dan koordinat peta.</p>
                    </div>
                    <div class="row g-3">
                        <div class="col-12">
                            <label for="lokasi" class="form-label fw-semibold">Lokasi Lengkap <span class="text-danger">*</span></label>
                            <input type="text" id="lokasi" class="form-control @error('lokasi') is-invalid @enderror" wire:model="lokasi" required>
                            @error('lokasi') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>
                        <div class="col-md-6">
                            <label for="venue" class="form-label fw-semibold">Venue <span class="text-muted fw-normal">(Opsional)</span></label>
                            <input type="text" id="venue" class="form-control @error('venue') is-invalid @enderror" wire:model="venue" placeholder="Misal: GOR Siliwangi">
                            @error('venue') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>
                        <div class="col-md-6">
                            <label for="tingkat_perlombaan" class="form-label fw-semibold">Tingkat Perlombaan Global <span class="text-muted fw-normal">(Opsional)</span></label>
                            <input type="text" id="tingkat_perlombaan" class="form-control @error('tingkat_perlombaan') is-invalid @enderror" wire:model="tingkat_perlombaan" placeholder="Misal: Se-Jawa Barat Terbuka">
                            @error('tingkat_perlombaan') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>
                        <div class="col-md-6">
                            <label for="latitude" class="form-label fw-semibold">Latitude <span class="text-muted fw-normal">(Cth: -6.9147)</span></label>
                            <input type="text" id="latitude" class="form-control @error('latitude') is-invalid @enderror" wire:model="latitude" placeholder="-6.9147">
                            @error('latitude') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>
                        <div class="col-md-6">
                            <label for="longitude" class="form-label fw-semibold">Longitude <span class="text-muted fw-normal">(Cth: 107.6098)</span></label>
                            <input type="text" id="longitude" class="form-control @error('longitude') is-invalid @enderror" wire:model="longitude" placeholder="107.6098">
                            @error('longitude') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>
                    </div>
                </div>
            </div>

            {{-- Jadwal & Status Pendaftaran --}}
            <div class="card w-100 mb-4">
                <div class="card-body p-4">
                    <div class="mb-3">
                        <h5 class="card-title fw-semibold mb-1">Jadwal &amp; Tanggal Penting</h5>
                        <p class="text-muted small mb-0">Status pendaftaran publik dihitung otomatis dari tanggal Technical Meeting dan Deadline.</p>
                    </div>
                    <div class="row g-3">
                        <div class="col-12">
                            <label for="tanggal" class="form-label fw-semibold">Puncak Tanggal Pelaksanaan <span class="text-danger">*</span></label>
                            <div class="row g-2 align-items-center">
                                <div class="col-sm">
                                    <input type="date" id="tanggal" class="form-control @error('tanggal') is-invalid @enderror" wire:model="tanggal" required aria-label="Tanggal mulai pelaksanaan">
                                    @error('tanggal') <div class="invalid-feedback">{{ $message }}</div> @enderror
                                </div>
                                <div class="col-sm-auto text-muted small fw-medium text-center">s.d.</div>
                                <div class="col-sm">
                                    <input type="date" id="tanggal_akhir" class="form-control @error('tanggal_akhir') is-invalid @enderror" wire:model="tanggal_akhir" aria-label="Tanggal akhir pelaksanaan">
                                    @error('tanggal_akhir') <div class="invalid-feedback">{{ $message }}</div> @enderror
                                </div>
                            </div>
                            <div class="form-text">Kosongkan tanggal akhir jika perlombaan berlangsung 1 hari.</div>
                        </div>

                        <div class="col-md-6">
                            <label for="tanggal_pendaftaran" class="form-label fw-semibold">Jadwal Pendaftaran Akhir <span class="text-muted fw-normal">(Opsional)</span></label>
                            <input type="date" id="tanggal_pendaftaran" class="form-control @error('tanggal_pendaftaran') is-invalid @enderror" wire:model="tanggal_pendaftaran">
                            @error('tanggal_pendaftaran') <div class="invalid-feedback">{{ $message }}</div> @enderror
                            <div class="form-text">Jika kosong atau sudah lewat, pendaftaran mandiri otomatis ditutup.</div>
                        </div>

                        <div class="col-md-6">
                            <label for="berkas_deadline" class="form-label fw-semibold">Tenggat Unggah Berkas <span class="text-muted fw-normal">(Opsional)</span></label>
                            <input type="date" id="berkas_deadline" class="form-control @error('berkas_deadline') is-invalid @enderror" wire:model="berkas_deadline">
                            @error('berkas_deadline') <div class="invalid-feedback">{{ $message }}</div> @enderror
                            <div class="form-text">Pengingat otomatis berkas wajib yang belum diunggah dikirim H-3 dan H-1 sebelum tanggal ini. Kosongkan untuk pengingat manual saja.</div>
                        </div>

                        <div class="col-md-6">
                            <label for="technical_meeting" class="form-label fw-semibold">Jadwal Technical Meeting <span class="text-muted fw-normal">(Opsional)</span></label>
                            <input type="datetime-local" id="technical_meeting" class="form-control @error('technical_meeting') is-invalid @enderror" wire:model="technical_meeting">
                            @error('technical_meeting') <div class="invalid-feedback">{{ $message }}</div> @enderror
                            <div class="form-text">Sebelum TM, status otomatis menjadi Booking Only jika slot dibuka.</div>
                        </div>

                        <div class="col-12">
                            <div class="alert alert-light border d-flex flex-wrap align-items-center justify-content-between gap-2 mb-0 py-2 px-3 small">
                                <span>
                                    <i class="ti ti-info-circle me-1 text-primary"></i>
                                    Mau input peserta sendiri tanpa membuka pendaftaran publik?
                                </span>
                                <a href="{{ route('eventner.participants.index') }}" class="fw-semibold text-decoration-none">
                                    Buka Halaman Peserta <i class="ti ti-arrow-right ms-1"></i>
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            {{-- Mode Coming Soon (Teaser Pra-Pendaftaran) --}}
            <div class="card w-100 mb-4 border-warning-subtle">
                <div class="card-body p-4">
                    <div class="d-flex flex-wrap align-items-start justify-content-between gap-3 mb-3">
                        <div>
                            <h5 class="card-title fw-semibold mb-1 d-flex align-items-center gap-2">
                                <i class="ti ti-clock-hour-4 text-warning"></i>
                                <span>Mode Coming Soon (Segera Hadir)</span>
                            </h5>
                            <p class="text-muted small mb-0">
                                Aktifkan sebelum pendaftaran dibuka agar event tampil sebagai teaser dengan hitung mundur &amp; formulir pengingat (waitlist).
                            </p>
                        </div>
                        <div class="form-check form-switch m-0">
                            <input class="form-check-input" type="checkbox" role="switch" id="is_coming_soon" wire:model.live="is_coming_soon" style="width: 3rem; height: 1.5rem;">
                            <label class="form-check-label fw-semibold ms-2" for="is_coming_soon">
                                {{ $is_coming_soon ? 'Aktif' : 'Nonaktif' }}
                            </label>
                        </div>
                    </div>

                    @if ($is_coming_soon)
                        <div class="rounded-3 border bg-warning-subtle bg-opacity-25 p-3 p-md-4 mt-3">
                            <div class="row g-3">
                                <div class="col-md-6">
                                    <label for="registration_open_at" class="form-label fw-semibold">Jadwal Buka Pendaftaran <span class="text-muted fw-normal">(Opsional)</span></label>
                                    <input type="datetime-local" id="registration_open_at" class="form-control @error('registration_open_at') is-invalid @enderror" wire:model="registration_open_at">
                                    @error('registration_open_at') <div class="invalid-feedback">{{ $message }}</div> @enderror
                                    <div class="form-text">Jika diisi, hitung mundur tampil otomatis dan pendaftaran otomatis keluar dari Coming Soon saat waktunya tiba.</div>
                                </div>

                                <div class="col-md-6">
                                    <label for="coming_soon_mode" class="form-label fw-semibold">Gaya Halaman Event</label>
                                    <select id="coming_soon_mode" class="form-select @error('coming_soon_mode') is-invalid @enderror" wire:model="coming_soon_mode">
                                        <option value="teaser">Teaser Lengkap (Info + Linimasa + Rencana Kategori + Waitlist)</option>
                                        <option value="lock">Mode Kunci Minimalis (Hanya Judul, Countdown &amp; Waitlist)</option>
                                    </select>
                                    @error('coming_soon_mode') <div class="invalid-feedback">{{ $message }}</div> @enderror
                                    <div class="form-text">Pilih Mode Kunci jika detail event &amp; kategori belum siap ditampilkan.</div>
                                </div>

                                <div class="col-12">
                                    <label for="coming_soon_note" class="form-label fw-semibold">Catatan Teaser / Info Juknis <span class="text-muted fw-normal">(Opsional)</span></label>
                                    <input type="text" id="coming_soon_note" class="form-control @error('coming_soon_note') is-invalid @enderror" wire:model="coming_soon_note" placeholder="Contoh: Poster final &amp; Juknis resmi rilis 10 Mei 2026">
                                    @error('coming_soon_note') <div class="invalid-feedback">{{ $message }}</div> @enderror
                                </div>

                                <div class="col-12">
                                    <div class="d-flex flex-wrap gap-4 pt-1">
                                        <div class="form-check">
                                            <input class="form-check-input" type="checkbox" id="coming_soon_waitlist_enabled" wire:model="coming_soon_waitlist_enabled">
                                            <label class="form-check-label fw-medium" for="coming_soon_waitlist_enabled">
                                                Aktifkan Form Pengingat / Waitlist Pasukan
                                            </label>
                                        </div>
                                        <div class="form-check">
                                            <input class="form-check-input" type="checkbox" id="coming_soon_hide_poster" wire:model="coming_soon_hide_poster">
                                            <label class="form-check-label fw-medium" for="coming_soon_hide_poster">
                                                Sembunyikan Poster (Efek Blur "Segera Rilis")
                                            </label>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    @endif

                    @if ($waitlistCount > 0 || $is_coming_soon)
                        <div class="d-flex flex-wrap align-items-center justify-content-between gap-2 mt-3 pt-3 border-top small">
                            <span class="text-muted">
                                <i class="ti ti-bell-ringing text-primary me-1"></i>
                                Pengingat terkumpul: <strong class="text-body">{{ $waitlistCount }} pasukan</strong>
                            </span>
                            <div class="d-flex flex-wrap align-items-center gap-2">
                                <button type="button" wire:click="openWaitlistModal" class="btn btn-primary btn-sm">
                                    <i class="ti ti-list-details me-1"></i> Lihat Daftar Waitlist ({{ $waitlistCount }})
                                </button>
                                @if ($waitlistCount > 0)
                                    <button type="button" wire:click="exportWaitlist" class="btn btn-outline-primary btn-sm">
                                        <i class="ti ti-download me-1"></i> Unduh CSV
                                    </button>
                                @endif
                            </div>
                        </div>
                    @endif
                </div>
            </div>
        </div>

        {{-- ============================================================ --}}
        {{-- TAB 2: MEDIA & ASET --}}
        {{-- ============================================================ --}}
        <div x-show="tab === 'media'" x-cloak>
            <div class="row g-4 mb-4">
                {{-- Logo Event --}}
                <div class="col-lg-5">
                    <div class="card w-100 h-100 mb-0">
                        <div class="card-body p-4">
                            <h5 class="card-title fw-semibold mb-1">Logo Event</h5>
                            <p class="text-muted small mb-3">Tampil di header halaman publik, scoreboard, dan dokumen.</p>

                            <div class="ev-upload-zone">
                                <div class="ev-upload-preview-square">
                                    @if ($newLogo)
                                        <img src="{{ $newLogo->temporaryUrl() }}" alt="Pratinjau logo baru">
                                    @elseif ($logo)
                                        <img src="{{ asset('storage/' . $logo) }}" alt="Logo event saat ini">
                                    @else
                                        <div class="text-muted text-center px-2">
                                            <i class="ti ti-photo fs-7 d-block mb-1" aria-hidden="true"></i>
                                            <span class="small">Belum ada logo</span>
                                        </div>
                                    @endif
                                </div>

                                <label for="newLogo" class="btn btn-outline-primary btn-sm">
                                    <i class="ti ti-upload me-1"></i> Pilih Gambar Logo
                                </label>
                                <input type="file" id="newLogo" wire:model="newLogo" class="d-none" accept="image/jpeg,image/png,image/jpg">

                                <div wire:loading wire:target="newLogo" class="text-primary small">
                                    <span class="spinner-border spinner-border-sm me-1" role="status" aria-hidden="true"></span> Mengunggah logo...
                                </div>
                                @error('newLogo') <span class="text-danger small">{{ $message }}</span> @enderror
                                <small class="text-muted">Format JPG atau PNG. Maksimal 2MB. Rasio ideal 1:1.</small>
                            </div>
                        </div>
                    </div>
                </div>

                {{-- Poster Event --}}
                <div class="col-lg-7">
                    <div class="card w-100 h-100 mb-0">
                        <div class="card-body p-4">
                            <h5 class="card-title fw-semibold mb-1">Poster Event</h5>
                            <p class="text-muted small mb-3">Ditampilkan sebagai gambar utama informasi lomba di katalog dan halaman publik.</p>

                            <div class="ev-upload-zone">
                                <div class="ev-upload-preview-poster">
                                    @if ($newPoster)
                                        <img src="{{ $newPoster->temporaryUrl() }}" alt="Pratinjau poster baru">
                                    @elseif ($poster)
                                        <img src="{{ asset('storage/' . $poster) }}" alt="Poster event saat ini">
                                    @else
                                        <div class="text-muted text-center px-2">
                                            <i class="ti ti-camera fs-7 d-block mb-1" aria-hidden="true"></i>
                                            <span class="small">Belum ada poster</span>
                                        </div>
                                    @endif
                                </div>

                                <label for="newPoster" class="btn btn-outline-primary btn-sm">
                                    <i class="ti ti-photo me-1"></i> Pilih Gambar Poster
                                </label>
                                <input type="file" id="newPoster" wire:model="newPoster" class="d-none" accept="image/jpeg,image/png,image/jpg">

                                <div wire:loading wire:target="newPoster" class="text-primary small">
                                    <span class="spinner-border spinner-border-sm me-1" role="status" aria-hidden="true"></span> Mengunggah poster...
                                </div>
                                @error('newPoster') <span class="text-danger small">{{ $message }}</span> @enderror
                                <small class="text-muted">Format JPG atau PNG. Maksimal 3MB. Orientasi vertikal disarankan.</small>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            {{-- Header Banner --}}
            <div class="card w-100 mb-4">
                <div class="card-body p-4">
                    <h5 class="card-title fw-semibold mb-1">Header Banner <span class="text-muted fw-normal small">(Opsional)</span></h5>
                    <p class="text-muted small mb-3">Banner landscape lebar di bagian paling atas halaman publik event.</p>

                    <div class="ev-upload-zone">
                        <div class="ev-upload-preview-banner">
                            @if ($newHeaderBanner)
                                <img src="{{ $newHeaderBanner->temporaryUrl() }}" alt="Pratinjau header banner baru">
                            @elseif ($header_banner)
                                <img src="{{ asset('storage/' . $header_banner) }}" alt="Header banner saat ini">
                            @else
                                <div class="text-muted text-center px-3">
                                    <i class="ti ti-photo-plus fs-7 d-block mb-1" aria-hidden="true"></i>
                                    <span class="small">Belum ada header banner (rasio ideal 3:1)</span>
                                </div>
                            @endif
                        </div>

                        <label for="newHeaderBanner" class="btn btn-outline-primary btn-sm">
                            <i class="ti ti-upload me-1"></i> Pilih Gambar Header Banner
                        </label>
                        <input type="file" id="newHeaderBanner" wire:model="newHeaderBanner" class="d-none" accept="image/jpeg,image/png,image/jpg,image/webp">

                        <div wire:loading wire:target="newHeaderBanner" class="text-primary small">
                            <span class="spinner-border spinner-border-sm me-1" role="status" aria-hidden="true"></span> Mengunggah banner...
                        </div>
                        @error('newHeaderBanner') <span class="text-danger small">{{ $message }}</span> @enderror
                        <small class="text-muted">Format JPG, PNG, atau WebP. Maksimal 5MB. Rasio ideal 3:1 (1200 x 400 px).</small>
                    </div>
                </div>
            </div>
        </div>

        {{-- ============================================================ --}}
        {{-- TAB 3: TAMPILAN & TEMA --}}
        {{-- ============================================================ --}}
        <div x-show="tab === 'tema'" x-cloak>
            <div class="row g-4">
                <div class="col-lg-7">
                    {{-- Warna & Latar --}}
                    <div class="card w-100 mb-4">
                        <div class="card-body p-4">
                            <h5 class="card-title fw-semibold mb-1">Warna &amp; Latar Halaman Publik</h5>
                            <p class="text-muted small mb-4">Pilih preset cepat atau sesuaikan warna utama dan aksen khas acara Anda.</p>

                            {{-- 12 Presets --}}
                            <div class="mb-4">
                                <label class="form-label fw-semibold">Preset Tema</label>
                                <div class="ev-preset-grid" role="group" aria-label="Pilihan preset warna tema">
                                    @foreach ($presets as $p)
                                        <button type="button"
                                            wire:click="selectThemePreset('{{ $p['id'] }}', '{{ $p['primary'] }}', '{{ $p['accent'] }}')"
                                            class="ev-preset-btn {{ $theme_preset === $p['id'] ? 'is-active' : '' }}"
                                            aria-pressed="{{ $theme_preset === $p['id'] ? 'true' : 'false' }}"
                                            aria-label="Preset tema {{ $p['name'] }}">
                                            <span class="ev-preset-top" style="background: {{ $p['primary'] }};"></span>
                                            <span class="ev-preset-bot" style="background: {{ $p['accent'] }};"></span>
                                            <span class="ev-preset-name">{{ $p['name'] }}</span>
                                            @if ($theme_preset === $p['id'])
                                                <i class="ti ti-check ev-preset-check" aria-hidden="true"></i>
                                            @endif
                                        </button>
                                    @endforeach
                                </div>
                            </div>

                            {{-- Custom Colors --}}
                            <div class="row g-3 mb-4">
                                <div class="col-sm-6">
                                    <label for="theme_primary" class="form-label fw-semibold">Warna Utama (Primary)</label>
                                    <div class="input-group">
                                        <input type="color" wire:model.live="theme_primary" class="form-control form-control-color ev-color-swatch" aria-label="Pemilih warna utama">
                                        <input type="text" id="theme_primary" wire:model.live="theme_primary" class="form-control font-monospace">
                                    </div>
                                </div>
                                <div class="col-sm-6">
                                    <label for="theme_accent" class="form-label fw-semibold">Warna Aksen (Accent)</label>
                                    <div class="input-group">
                                        <input type="color" wire:model.live="theme_accent" class="form-control form-control-color ev-color-swatch" aria-label="Pemilih warna aksen">
                                        <input type="text" id="theme_accent" wire:model.live="theme_accent" class="form-control font-monospace">
                                    </div>
                                </div>
                            </div>

                            {{-- Jenis Latar --}}
                            <div class="mb-3">
                                <label class="form-label fw-semibold d-block">Jenis Latar Halaman</label>
                                <div class="d-flex flex-wrap gap-3">
                                    <div class="form-check">
                                        <input class="form-check-input" type="radio" wire:model.live="theme_bg_type" value="solid" id="bgSolid">
                                        <label class="form-check-label" for="bgSolid">Solid</label>
                                    </div>
                                    <div class="form-check">
                                        <input class="form-check-input" type="radio" wire:model.live="theme_bg_type" value="gradient" id="bgGradient">
                                        <label class="form-check-label" for="bgGradient">Gradient</label>
                                    </div>
                                    <div class="form-check">
                                        <input class="form-check-input" type="radio" wire:model.live="theme_bg_type" value="image" id="bgImage">
                                        <label class="form-check-label" for="bgImage">Gambar</label>
                                    </div>
                                </div>
                            </div>

                            @if ($theme_bg_type === 'gradient')
                                <div class="row g-3 mt-1 mb-3">
                                    <div class="col-sm-7">
                                        <label for="theme_gradient_dir" class="form-label fw-semibold">Arah Gradient</label>
                                        <select id="theme_gradient_dir" wire:model.live="theme_gradient_dir" class="form-select">
                                            <option value="to right">Kiri ke Kanan</option>
                                            <option value="to bottom">Atas ke Bawah</option>
                                            <option value="to bottom right">Diagonal Kanan Bawah</option>
                                            <option value="135deg">135 derajat</option>
                                        </select>
                                    </div>
                                    <div class="col-sm-5">
                                        <label for="theme_gradient_color" class="form-label fw-semibold">Warna Kedua</label>
                                        <input type="color" id="theme_gradient_color" wire:model.live="theme_gradient_color" class="form-control form-control-color w-100 ev-color-swatch">
                                    </div>
                                </div>
                            @endif

                            {{-- Background Image Upload --}}
                            <div class="mt-3 pt-3 border-top">
                                <label for="theme_bg" class="form-label fw-semibold">Gambar Latar Halaman Publik <span class="text-muted fw-normal">(Opsional)</span></label>
                                <input type="file" id="theme_bg" wire:model="theme_bg" class="form-control form-control-sm @error('theme_bg') is-invalid @enderror" accept="image/*">
                                @error('theme_bg') <div class="invalid-feedback">{{ $message }}</div> @enderror
                                <div wire:loading wire:target="theme_bg" class="text-primary small mt-2">
                                    <span class="spinner-border spinner-border-sm me-1" role="status" aria-hidden="true"></span> Mengunggah gambar latar...
                                </div>
                                <div class="form-text">Rekomendasi 1920 x 1080 px, JPG/PNG, maksimal 2MB.</div>
                                @if ($theme_bg)
                                    <img src="{{ $theme_bg->temporaryUrl() }}" alt="Pratinjau gambar latar baru" class="img-fluid rounded mt-2 border" style="max-height: 110px;">
                                @elseif ($theme_bg_url)
                                    <img src="{{ asset('storage/' . $theme_bg_url) }}" alt="Gambar latar saat ini" class="img-fluid rounded mt-2 border" style="max-height: 110px;">
                                @endif
                            </div>
                        </div>
                    </div>

                    {{-- Font & Tipografi --}}
                    <div class="card w-100 mb-4">
                        <div class="card-body p-4">
                            <h5 class="card-title fw-semibold mb-1">Font &amp; Tipografi</h5>
                            <p class="text-muted small mb-3">Pilih pasangan font untuk judul besar dan teks isi halaman publik.</p>
                            <div class="row g-3">
                                <div class="col-sm-6">
                                    <label for="theme_font_display" class="form-label fw-semibold">Font Judul (Display)</label>
                                    <select id="theme_font_display" wire:model.live="theme_font_display" class="form-select">
                                        @foreach ($fonts['display'] as $f)
                                            <option value="{{ $f['id'] }}">{{ $f['name'] }}</option>
                                        @endforeach
                                    </select>
                                </div>
                                <div class="col-sm-6">
                                    <label for="theme_font_sans" class="form-label fw-semibold">Font Teks Isi (Body / Sans)</label>
                                    <select id="theme_font_sans" wire:model.live="theme_font_sans" class="form-select">
                                        @foreach ($fonts['sans'] as $f)
                                            <option value="{{ $f['id'] }}">{{ $f['name'] }}</option>
                                        @endforeach
                                    </select>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                {{-- Sticky Live Mini-Preview --}}
                <div class="col-lg-5">
                    <div class="ev-preview-sticky">
                        <div class="card w-100 mb-4">
                            <div class="card-body p-4">
                                <h5 class="card-title fw-semibold mb-1">Pratinjau Langsung</h5>
                                <p class="text-muted small mb-3">Simulasi tampilan header dan tipografi halaman publik event.</p>

                                <div class="ev-preview-browser">
                                    <div class="ev-preview-chrome">
                                        <span class="ev-preview-url">
                                            {{ $subdomain ? $subdomain . '.' . $rootDomain : $rootDomain . '/event/' . ($slug ?: 'nama-event') }}
                                        </span>
                                    </div>
                                    <div class="ev-preview-hero" style="background: {{ $previewHeroBg }};">
                                        <span class="ev-preview-badge">
                                            {{ $computedStatus === 'open' ? 'Open Registration' : ($computedStatus === 'booking' ? 'Booking Only' : 'Pendaftaran Ditutup') }}
                                        </span>
                                        <h4 class="text-white mb-1" style="font-family: '{{ $theme_font_display }}', sans-serif; font-weight: 700;">
                                            {{ $nama_event ?: 'Judul Besar Acara' }}
                                        </h4>
                                        <p class="mb-3 small" style="font-family: '{{ $theme_font_sans }}', sans-serif; color: rgba(255,255,255,0.92);">
                                            {{ $venue ?: ($lokasi ?: 'Lokasi acara') }}
                                        </p>
                                        <span class="ev-preview-cta" style="background: {{ $theme_accent ?: '#00D4AA' }}; font-family: '{{ $theme_font_sans }}', sans-serif;">
                                            Daftar Sekarang
                                        </span>
                                    </div>
                                    <div class="p-3" style="font-family: '{{ $theme_font_sans }}', sans-serif;">
                                        <h6 class="fw-semibold mb-1" style="font-family: '{{ $theme_font_display }}', sans-serif;">
                                            Subjudul &amp; Tentang Acara
                                        </h6>
                                        <p class="text-muted small mb-0">
                                            Teks isi paragraf halaman publik akan tampil menggunakan font {{ $theme_font_sans }}, dengan judul menggunakan {{ $theme_font_display }}.
                                        </p>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <link href="https://fonts.googleapis.com/css2?family={{ $previewSansUrl }}:{{ $previewSansW }}&family={{ $previewDisplayUrl }}:{{ $previewDisplayW }}&display=swap" rel="stylesheet">
        </div>

        {{-- ============================================================ --}}
        {{-- TAB 4: TAUTAN & AKSES --}}
        {{-- ============================================================ --}}
        <div x-show="tab === 'akses'" x-cloak>
            {{-- Subdomain & Kode Akses --}}
            <div class="card w-100 mb-4">
                <div class="card-body p-4">
                    <div class="mb-3">
                        <h5 class="card-title fw-semibold mb-1">Subdomain &amp; Kode Akses Publik</h5>
                        <p class="text-muted small mb-0">Alamat khusus halaman publik serta kode untuk scoreboard dan hasil pengundian.</p>
                    </div>
                    <div class="row g-3">
                        <div class="col-md-8">
                            <label for="subdomain" class="form-label fw-semibold">Subdomain Halaman Publik <span class="text-muted fw-normal">(Opsional)</span></label>
                            <div class="input-group">
                                <input type="text" id="subdomain" class="form-control @error('subdomain') is-invalid @enderror"
                                    wire:model.blur="subdomain" placeholder="contoh: kejurcabcianjur" maxlength="63"
                                    pattern="^[a-z0-9]([a-z0-9-]*[a-z0-9])?$">
                                <span class="input-group-text">.{{ $rootDomain }}</span>
                                @error('subdomain') <div class="invalid-feedback">{{ $message }}</div> @enderror
                            </div>
                            <div class="form-text">Huruf kecil, angka, dan tanda strip saja. Maksimal 63 karakter.</div>
                        </div>
                        <div class="col-md-4 d-flex align-items-end pb-md-4">
                            @if ($subdomain)
                                <a href="{{ $publicUrl }}" target="_blank" rel="noopener" class="btn btn-outline-primary btn-sm">
                                    <i class="ti ti-external-link me-1"></i> {{ $subdomain }}.{{ $rootDomain }}
                                </a>
                            @endif
                        </div>

                        <div class="col-md-6">
                            <label for="scoring_code" class="form-label fw-semibold">Kode Scoreboard</label>
                            <div class="input-group">
                                <input type="text" id="scoring_code" class="form-control font-monospace @error('scoring_code') is-invalid @enderror"
                                    wire:model.blur="scoring_code" placeholder="contoh: PBB2026" maxlength="50"
                                    pattern="^[A-Za-z0-9-]+$">
                                <button type="button" class="btn btn-outline-secondary" wire:click="generateScoringCode" title="Generate kode otomatis">
                                    <i class="ti ti-refresh me-1"></i> Acak
                                </button>
                                @error('scoring_code') <div class="invalid-feedback">{{ $message }}</div> @enderror
                            </div>
                            <div class="form-text">Dipakai di URL <code>/scoreboard/{kode}</code> dan <code>/champions/{kode}</code>.</div>
                        </div>

                        <div class="col-md-6">
                            <label for="drawing_code" class="form-label fw-semibold">Kode Pengundian</label>
                            <input type="text" id="drawing_code" class="form-control font-monospace @error('drawing_code') is-invalid @enderror"
                                wire:model.blur="drawing_code" placeholder="contoh: UNDIAN2026" maxlength="50"
                                pattern="^[A-Za-z0-9-]+$">
                            @error('drawing_code') <div class="invalid-feedback">{{ $message }}</div> @enderror
                            <div class="form-text">Huruf, angka, atau tanda strip untuk halaman hasil pengundian.</div>
                        </div>
                    </div>
                </div>
            </div>

            {{-- Tautan Media Sosial & Kontak --}}
            <div class="card w-100 mb-4">
                <div class="card-body p-4">
                    <div class="mb-3">
                        <h5 class="card-title fw-semibold mb-1">Tautan Media Sosial &amp; Kontak</h5>
                        <p class="text-muted small mb-0">Tautan resmi yang ditampilkan kepada peserta di halaman publik event.</p>
                    </div>
                    <div class="row g-3">
                        <div class="col-md-6">
                            <label for="link_instagram" class="form-label fw-semibold">
                                <i class="ti ti-brand-instagram text-danger me-1"></i> Link Instagram
                            </label>
                            <input type="url" id="link_instagram" class="form-control @error('link_instagram') is-invalid @enderror" wire:model="link_instagram" placeholder="https://instagram.com/...">
                            @error('link_instagram') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>
                        <div class="col-md-6">
                            <label for="link_tiktok" class="form-label fw-semibold">
                                <i class="ti ti-brand-tiktok me-1"></i> Link TikTok
                            </label>
                            <input type="url" id="link_tiktok" class="form-control @error('link_tiktok') is-invalid @enderror" wire:model="link_tiktok" placeholder="https://tiktok.com/@...">
                            @error('link_tiktok') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>
                        <div class="col-md-6">
                            <label for="link_whatsapp" class="form-label fw-semibold">
                                <i class="ti ti-brand-whatsapp text-success me-1"></i> No. / Link WhatsApp Contact Person
                            </label>
                            <input type="text" id="link_whatsapp" class="form-control @error('link_whatsapp') is-invalid @enderror" wire:model="link_whatsapp" placeholder="https://wa.me/628...">
                            @error('link_whatsapp') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>
                        <div class="col-md-6">
                            <label for="link_livestreaming" class="form-label fw-semibold">
                                <i class="ti ti-video text-primary me-1"></i> Link Live Streaming (YouTube / Lainnya)
                            </label>
                            <input type="url" id="link_livestreaming" class="form-control @error('link_livestreaming') is-invalid @enderror" wire:model="link_livestreaming" placeholder="https://youtube.com/live/...">
                            @error('link_livestreaming') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>
                    </div>
                </div>
            </div>

            {{-- Berkas Pendaftaran Wajib (Dipindahkan ke Field Pendaftaran) --}}
            <div class="card w-100 mb-4">
                <div class="card-body p-4">
                    <div class="d-flex flex-wrap align-items-center justify-content-between gap-3">
                        <div>
                            <h5 class="card-title fw-semibold mb-1">Berkas Pendaftaran Wajib</h5>
                            <p class="text-muted small mb-0">
                                Berkas yang diminta saat pendaftaran (logo sekolah, surat tugas, kwitansi, dan berkas tambahan) sekarang dikelola terpusat di <strong>Field Pendaftaran</strong>.
                            </p>
                        </div>
                        <a href="{{ route('eventner.registration-fields.index') }}" class="btn btn-outline-primary btn-sm">
                            <i class="ti ti-forms me-1"></i> Buka Field Pendaftaran
                        </a>
                    </div>
                </div>
            </div>
        </div>

        {{-- Daftar URL Livestream Overlay sengaja TIDAK ada di sini, sudah dikelola di menu sidebar "Livestream Overlay" (eventner.livestream.*). --}}

        {{-- Sticky Bottom Action Bar --}}
        <div class="ev-save-bar d-flex flex-wrap align-items-center justify-content-between gap-2">
            <div class="small text-muted d-flex align-items-center gap-2">
                <span x-show="dirty" x-cloak class="badge bg-warning-subtle text-warning">Belum disimpan</span>
                <span x-show="!dirty">Perubahan pada semua tab disimpan sekaligus.</span>
            </div>
            <button type="submit" class="btn btn-primary" wire:loading.attr="disabled" wire:target="save">
                <span wire:loading.remove wire:target="save">
                    <i class="ti ti-device-floppy me-1"></i> Simpan Perubahan
                </span>
                <span wire:loading wire:target="save">
                    <span class="spinner-border spinner-border-sm me-1" role="status" aria-hidden="true"></span> Menyimpan...
                </span>
            </button>
        </div>
    </form>

    {{-- Modal Daftar Waitlist / Pengingat Pasukan --}}
    @if ($showWaitlistModal)
        <div class="modal fade show d-block" tabindex="-1" role="dialog" aria-modal="true" style="background: rgba(15, 23, 42, 0.55); z-index: 1060;">
            <div class="modal-dialog modal-lg modal-dialog-centered modal-dialog-scrollable">
                <div class="modal-content border-0 shadow-lg">
                    <div class="modal-header border-bottom">
                        <div>
                            <h5 class="modal-title fw-semibold mb-0">Daftar Pengingat / Waitlist Pasukan</h5>
                            <p class="text-muted small mb-0">Klik <strong>Chat WA</strong> untuk langsung menghubungi pelatih/pembina.</p>
                        </div>
                        <button type="button" class="btn-close" wire:click="closeWaitlistModal" aria-label="Tutup"></button>
                    </div>
                    <div class="modal-body">
                        <div class="d-flex flex-wrap align-items-center justify-content-between gap-2 mb-3">
                            <div class="input-group input-group-sm" style="max-width: 320px;">
                                <span class="input-group-text bg-white"><i class="ti ti-search text-muted"></i></span>
                                <input type="text" class="form-control" wire:model.live.debounce.300ms="waitlistSearch" placeholder="Cari sekolah, WA, atau kategori...">
                            </div>
                            <span class="badge rounded-pill bg-primary-subtle text-primary px-3 py-2">
                                Total: {{ $waitlistCount }} pasukan
                            </span>
                        </div>

                        @php $items = $this->waitlistItems; @endphp
                        @if ($items->isEmpty())
                            <div class="text-center py-5 text-muted">
                                <i class="ti ti-bell-off fs-8 d-block mb-2 opacity-50"></i>
                                <p class="mb-0 fw-medium">
                                    {{ $waitlistSearch !== '' ? 'Tidak ada data yang cocok dengan pencarian.' : 'Belum ada pasukan yang mendaftar pengingat.' }}
                                </p>
                            </div>
                        @else
                            <div class="table-responsive">
                                <table class="table table-hover align-middle mb-0 small">
                                    <thead class="table-light">
                                        <tr>
                                            <th>Sekolah / Pasukan</th>
                                            <th>WhatsApp</th>
                                            <th>Rencana Kategori</th>
                                            <th>Status</th>
                                            <th class="text-end">Aksi</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @foreach ($items as $item)
                                            <tr wire:key="wl-row-{{ $item->id }}">
                                                <td>
                                                    <div class="fw-semibold text-dark">{{ $item->school_name ?: 'Tanpa Nama Sekolah' }}</div>
                                                    <div class="text-muted" style="font-size: 11px;">{{ $item->created_at?->translatedFormat('d M Y, H:i') }}</div>
                                                </td>
                                                <td class="font-monospace">+{{ $item->whatsapp }}</td>
                                                <td>{{ $item->category_interest ?: '-' }}</td>
                                                <td>
                                                    @if ($item->notified_at)
                                                        <span class="badge bg-success-subtle text-success">Sudah dihubungi</span>
                                                    @else
                                                        <span class="badge bg-warning-subtle text-warning-emphasis">Menunggu</span>
                                                    @endif
                                                </td>
                                                <td class="text-end text-nowrap">
                                                    <a href="{{ $this->waitlistWaUrl($item) }}"
                                                       target="_blank" rel="noopener"
                                                       wire:click="markWaitlistNotified({{ $item->id }})"
                                                       class="btn btn-success btn-sm me-1">
                                                        <i class="ti ti-brand-whatsapp me-1"></i> Chat WA
                                                    </a>
                                                    <button type="button"
                                                            wire:click="deleteWaitlist({{ $item->id }})"
                                                            wire:confirm="Hapus data pengingat ini?"
                                                            class="btn btn-outline-danger btn-sm"
                                                            title="Hapus">
                                                        <i class="ti ti-trash"></i>
                                                    </button>
                                                </td>
                                            </tr>
                                        @endforeach
                                    </tbody>
                                </table>
                            </div>
                        @endif
                    </div>
                    <div class="modal-footer border-top d-flex justify-content-between">
                        <div>
                            @if ($waitlistCount > 0)
                                <button type="button" wire:click="exportWaitlist" class="btn btn-outline-primary btn-sm">
                                    <i class="ti ti-download me-1"></i> Unduh CSV
                                </button>
                            @endif
                        </div>
                        <button type="button" class="btn btn-light btn-sm" wire:click="closeWaitlistModal">Tutup</button>
                    </div>
                </div>
            </div>
        </div>
    @endif
</div>
