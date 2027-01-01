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

                    @if(session('success'))
                        <div class="alert alert-success" role="status">{{ session('success') }}</div>
                    @endif
                    @if(session('error'))
                        <div class="alert alert-danger" role="alert">{{ session('error') }}</div>
                    @endif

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
                            <select id="notif_target" class="form-select @error('target') is-invalid @enderror" wire:model.live="target">
                                <option value="broadcast">Semua Peserta</option>
                                <option value="school">Satu Sekolah (semua pasukan)</option>
                                <option value="registration">Satu Pasukan</option>
                            </select>
                            @error('target') <div class="invalid-feedback">{{ $message }}</div> @enderror
                            <a href="#penerima-push" class="d-inline-block mt-2 small">Lihat peserta terdaftar untuk push ({{ $registrations->count() }})</a>
                        </div>

                        <div class="mb-4">
                            <label for="notif_registration" class="form-label fw-semibold">Pilih Peserta</label>
                            <select id="notif_registration" class="form-select @error('registrationId') is-invalid @enderror" wire:model="registrationId" @disabled($target === 'broadcast')>
                                <option value="">Pilih sekolah/pasukan</option>
                                @if($target === 'school')
                                    @foreach($registrations->filter(fn ($r) => filled($r->npsn))->unique('npsn') as $r)
                                        <option wire:key="notif-school-{{ $r->id }}" value="{{ $r->id }}">{{ $r->nama_sekolah }} ({{ $r->npsn }})</option>
                                    @endforeach
                                @else
                                    @foreach($registrations as $r)
                                        <option wire:key="notif-registration-{{ $r->id }}" value="{{ $r->id }}">{{ $r->display_name }}</option>
                                    @endforeach
                                @endif
                            </select>
                            @if($target === 'registration' && $registrations->isEmpty())
                                <p class="form-text mb-0">Belum ada peserta yang mendaftarkan perangkat untuk menerima notifikasi push.</p>
                            @endif
                            @if($target === 'school')
                                <p class="form-text mb-0">Sekolah dikelompokkan berdasarkan NPSN. Jika NPSN belum diisi, pilih Satu Pasukan.</p>
                            @endif
                            @error('registrationId') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>

                        <div class="mb-4">
                            <label for="notif_destination" class="form-label fw-semibold">Buka halaman</label>
                            <select id="notif_destination" class="form-select @error('destination') is-invalid @enderror" wire:model="destination" aria-describedby="notif_destination_help">
                                @foreach($destinations as $key => $label)
                                    <option value="{{ $key }}">{{ $label }}</option>
                                @endforeach
                            </select>
                            <div id="notif_destination_help" class="form-text">Halaman ini terbuka saat peserta mengetuk notifikasi. Tujuan Portal Kontingen memerlukan sesi peserta di event ini.</div>
                            @error('destination') <div class="invalid-feedback">{{ $message }}</div> @enderror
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
                        <li class="mb-2"><strong class="text-body">Semua Peserta</strong>: notifikasi dikirim ke semua perangkat peserta yang sudah terdaftar untuk push di event ini.</li>
                        <li class="mb-2"><strong class="text-body">Satu Sekolah</strong>: kirim ke perangkat dari semua pasukan sekolah itu di event ini.</li>
                        <li class="mb-2"><strong class="text-body">Satu Pasukan</strong>: kirim hanya ke perangkat yang terhubung ke pasukan terpilih.</li>
                        <li>Notifikasi muncul di aplikasi peserta sebagai push notification.</li>
                    </ul>
                </div>
            </div>

            <section id="penerima-push" class="card w-100 mb-4" aria-labelledby="penerima-push-judul" tabindex="-1">
                <div class="card-body p-4">
                    <h5 id="penerima-push-judul" class="card-title fw-semibold mb-1">Penerima Notifikasi Push</h5>
                    <p class="text-muted small mb-3">Daftar sekolah atau pasukan di event ini yang sudah mendaftarkan perangkat untuk notifikasi push.</p>
                    @if($remindMessage)
                        <div class="alert alert-info py-2 px-3 small mb-3" role="status">{{ $remindMessage }}</div>
                    @endif
                    @forelse($registrations as $registration)
                        @if($loop->first)<ul class="list-group list-group-flush">@endif
                        <li class="list-group-item px-0 py-3" wire:key="push-recipient-{{ $registration->id }}">
                            <div class="d-flex flex-wrap justify-content-between align-items-start gap-2">
                                <div class="min-w-0">
                                    <div class="fw-semibold text-body">{{ $registration->display_name }}</div>
                                    <div class="text-muted small">{{ $registration->device_tokens_count }} perangkat</div>
                                    @if(!empty($registration->missing_files))
                                        <div class="text-danger small mt-1">
                                            <i class="ti ti-file-exclamation me-1" aria-hidden="true"></i>
                                            Kurang: {{ implode(', ', $registration->missing_files) }}
                                        </div>
                                    @else
                                        <div class="text-success small mt-1">
                                            <i class="ti ti-circle-check me-1" aria-hidden="true"></i>
                                            Berkas lengkap
                                        </div>
                                    @endif
                                </div>
                                @if(!empty($registration->missing_files))
                                    <button type="button"
                                            class="btn btn-outline-primary btn-sm shrink-0"
                                            wire:click="remindFiles({{ $registration->id }})"
                                            wire:loading.attr="disabled"
                                            wire:target="remindFiles({{ $registration->id }})">
                                        <i class="ti ti-bell-ringing me-1" aria-hidden="true"></i> Ingatkan
                                    </button>
                                @endif
                            </div>
                        </li>
                        @if($loop->last)</ul>@endif
                    @empty
                        <p class="mb-0">Belum ada penerima notifikasi push yang terdaftar.</p>
                    @endforelse
                </div>
            </section>
        </div>
    </div>
</div>
