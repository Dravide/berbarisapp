<div>
    <div class="card bg-info-subtle shadow-none position-relative overflow-hidden mb-4">
        <div class="card-body px-4 py-3">
            <div class="row align-items-center">
                <div class="col-9">
                    <h4 class="fw-semibold mb-8">{{ $layout->name }}</h4>
                    <nav aria-label="breadcrumb">
                        <ol class="breadcrumb">
                            <li class="breadcrumb-item">
                                <a class="text-muted text-decoration-none" href="{{ route('dashboard') }}">Home</a>
                            </li>
                            <li class="breadcrumb-item">
                                <a class="text-muted text-decoration-none" href="{{ route('eventner.denah.index') }}">Denah Lapangan</a>
                            </li>
                            <li class="breadcrumb-item active" aria-current="page">{{ $layout->name }}</li>
                        </ol>
                    </nav>
                </div>
                <div class="col-3 text-end mb-n5">
                    <img src="{{ asset('templates/assets/images/breadcrumb/ChatBc.png') }}" alt="" class="img-fluid mb-n4" style="max-height: 80px;" />
                </div>
            </div>
        </div>
    </div>

    {{-- Batang aksi denah: tombol di sini mengubah denah sebagai satu kesatuan
         (terbit, ukuran papan, unduhan), bukan satu zona terpilih. --}}
    <div class="card mb-4">
        <div class="card-body p-3 d-flex flex-wrap justify-content-between align-items-center gap-2">
            <div class="d-flex flex-wrap align-items-center gap-2">
                @if($layout->is_published)
                    <span class="badge bg-success-subtle text-success">Terbit</span>
                @else
                    <span class="badge bg-warning-subtle text-warning">Draf</span>
                @endif
                @if($layout->is_locked)
                    <span class="badge bg-secondary-subtle text-secondary">
                        <i class="ti ti-lock me-1"></i> Terkunci
                    </span>
                @endif
                <span class="text-muted small">
                    @if($layout->competitionCategory)
                        {{ $layout->competitionCategory->full_name }}
                    @else
                        Denah umum
                    @endif
                    &middot;
                    {{ rtrim(rtrim(number_format((float) $layout->ground_width, 1, ',', '.'), '0'), ',') }}
                    &times;
                    {{ rtrim(rtrim(number_format((float) $layout->ground_height, 1, ',', '.'), '0'), ',') }} m
                    &middot; {{ $zones->count() }} zona
                </span>
            </div>

            <div class="d-flex flex-wrap gap-2">
                @if($layout->is_published)
                    <button class="btn btn-outline-secondary btn-sm" wire:click="tarik">
                        <i class="ti ti-eye-off me-1"></i> Tarik
                    </button>
                @else
                    <button class="btn btn-success btn-sm" wire:click="terbitkan">
                        <i class="ti ti-send me-1"></i> Terbitkan
                    </button>
                @endif
                <button class="btn btn-outline-secondary btn-sm" wire:click="bukaPapanModal">
                    <i class="ti ti-ruler-measure me-1"></i> Ukuran Papan
                </button>
                {{-- Kunci denah. Warnanya berubah, bukan cuma ikonnya: tombol
                     yang sama sekali tak berubah rupa setelah diklik membuat
                     panitia menekannya dua kali untuk memastikan. --}}
                <button class="btn btn-sm {{ $layout->is_locked ? 'btn-warning' : 'btn-outline-secondary' }}"
                        wire:click="toggleKunci">
                    <i class="ti {{ $layout->is_locked ? 'ti-lock' : 'ti-lock-open' }} me-1"></i>
                    {{ $layout->is_locked ? 'Buka Kunci' : 'Kunci Denah' }}
                </button>
                <div class="btn-group btn-group-sm">
                    <button class="btn btn-outline-primary" wire:click="unduhPng">
                        <i class="ti ti-photo me-1"></i> PNG
                    </button>
                    <a class="btn btn-outline-primary" href="{{ route('eventner.denah.pdf', $layout->id) }}" target="_blank" rel="noopener">
                        <i class="ti ti-file-type-pdf me-1"></i> PDF
                    </a>
                </div>
                <button class="btn btn-primary btn-sm" wire:click="bukaDpModal">
                    <i class="ti ti-wand me-1"></i> Susun DP Otomatis
                </button>
            </div>
        </div>
    </div>

    <div class="row g-3">
        {{-- Kanvas dapat 8 dari 12 kolom karena ia satu-satunya tempat kerja
             di halaman ini; panel kanan cukup 4 kolom untuk tiga field pendek. --}}
        <div class="col-lg-8">
            <div class="card"><div class="card-body p-3">
                <div class="d-flex justify-content-between align-items-center mb-2 flex-wrap gap-2">
                    <div class="btn-group btn-group-sm" role="group" aria-label="Mode kanvas">
                        <button type="button"
                                class="btn {{ $mode === 'zona' ? 'btn-primary' : 'btn-outline-primary' }}"
                                wire:click="gantiMode('zona')">
                            <i class="ti ti-layout-grid me-1"></i> Zona
                        </button>
                        <button type="button"
                                class="btn {{ $mode === 'alur' ? 'btn-primary' : 'btn-outline-primary' }}"
                                wire:click="gantiMode('alur')">
                            <i class="ti ti-route me-1"></i> Alur
                        </button>
                    </div>
                    <small class="text-muted">
                        @if($layout->is_locked)
                            Denah terkunci &middot; klik kotak untuk melihat sifatnya
                        @elseif($mode === 'alur')
                            Seret titik untuk memindahkannya &middot; klik garis untuk menyisipkan titik
                        @else
                            Seret kotak untuk memindahkan &middot; tarik sudut kanan-bawah untuk mengubah ukuran
                        @endif
                    </small>
                </div>

                @include('partials.denah-kanvas', [
                    'layout' => $layout,
                    'zones' => $zones,
                    'interaktif' => true,
                    'terkunci' => $layout->is_locked,
                    'terpilihId' => $selectedId,
                    'terpilihTitik' => $titikTerpilih,
                    'kisi' => true,
                    'mode' => $mode,
                ])
            </div></div>
        </div>

        <div class="col-lg-4">
            @if($mode === 'alur')
                @include('livewire.eventner.layout.panel-alur')
            @else
            <div class="card"><div class="card-body p-3">
                <h6 class="fw-semibold mb-2">Tambah Zona</h6>
                <div class="d-grid gap-1 mb-3">
                    @foreach($tipeTersedia as $kunci => $label)
                        <button class="btn btn-outline-secondary btn-sm text-start" wire:click="tambahZona('{{ $kunci }}')">
                            <i class="ti {{ $ikonTipe[$kunci] ?? 'ti-square' }} me-1"></i> {{ $label }}
                        </button>
                    @endforeach
                </div>
                <div class="form-text">
                    Setelah ditambahkan, seret kotaknya di kanvas. Klik untuk mengubah nama &amp; kapasitasnya.
                </div>
            </div></div>

            <div class="card"><div class="card-body p-3">
                <h6 class="fw-semibold mb-2">Zona ({{ $zones->count() }})</h6>

                @if($zones->isEmpty())
                    <p class="text-muted small mb-0">
                        Belum ada zona. Pakai <strong>Susun DP Otomatis</strong> untuk arena + DP 1&ndash;5 sekaligus.
                    </p>
                @else
                    <div class="list-group list-group-flush" style="max-height: 420px; overflow-y: auto;">
                        @foreach($zones as $z)
                            <button
                                type="button"
                                wire:key="daftar-{{ $z->id }}"
                                class="list-group-item list-group-item-action px-2 py-1 {{ $selectedId === $z->id ? 'active' : '' }}"
                                wire:click="pilihZona({{ $z->id }})"
                            >
                                <div class="d-flex align-items-center gap-2">
                                    <span class="zone-dot {{ $z->kelas_tipe }}"></span>
                                    <span class="text-truncate small">{{ $z->name }}</span>
                                    {{-- Gembok di daftar: tanpa itu, satu-satunya
                                         cara tahu zona mana yang terkunci adalah
                                         memilihnya satu per satu. --}}
                                    @if($z->is_locked)
                                        <i class="ti ti-lock text-secondary" title="Zona terkunci"></i>
                                    @endif
                                    @if($z->dp_number)
                                        <span class="badge bg-body-tertiary text-body ms-auto">DP {{ $z->dp_number }}</span>
                                    @endif
                                </div>
                            </button>
                        @endforeach
                    </div>
                @endif
            </div></div>

            <div class="card"><div class="card-body p-3">
                @if($terpilih)
                    <h6 class="fw-semibold mb-2">
                        {{ $terpilih->label_tipe }}
                        <span class="badge bg-body-tertiary text-body">{{ $terpilih->name }}</span>
                        @if($terpilih->is_locked)
                            <span class="badge bg-secondary-subtle text-secondary">
                                <i class="ti ti-lock me-1"></i> Terkunci
                            </span>
                        @endif
                    </h6>

                    <form wire:submit="simpanZona">
                        <div class="mb-2">
                            <label for="zonaNama" class="form-label small fw-semibold mb-1">Nama</label>
                            <input id="zonaNama" class="form-control form-control-sm @error('nama') is-invalid @enderror" wire:model="nama" required>
                            @error('nama')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>

                        @if($terpilih->type === \App\Models\LayoutZone::TYPE_DP)
                            <div class="mb-2">
                                <label for="zonaNomorDp" class="form-label small fw-semibold mb-1">Nomor DP</label>
                                <input type="number" id="zonaNomorDp" min="1" max="99" class="form-control form-control-sm @error('nomorDp') is-invalid @enderror" wire:model="nomorDp" placeholder="mis. 1">
                                <div class="form-text">DP 1 selalu yang paling dekat arena.</div>
                                @error('nomorDp')<div class="invalid-feedback">{{ $message }}</div>@enderror
                            </div>
                        @endif

                        @if($terpilih->type === \App\Models\LayoutZone::TYPE_ARENA)
                            <div class="mb-2">
                                <label class="form-label small fw-semibold mb-1">Ukuran Arena (m)</label>
                                <div class="input-group input-group-sm">
                                    <input type="number" step="0.5" min="0.5" class="form-control @error('arenaLebar') is-invalid @enderror"
                                           wire:model="arenaLebar" placeholder="15" aria-label="Lebar arena">
                                    <span class="input-group-text">&times;</span>
                                    <input type="number" step="0.5" min="0.5" class="form-control @error('arenaTinggi') is-invalid @enderror"
                                           wire:model="arenaTinggi" placeholder="15" aria-label="Tinggi arena">
                                </div>
                                @error('arenaLebar')<span class="text-danger small d-block">{{ $message }}</span>@enderror
                                @error('arenaTinggi')<span class="text-danger small d-block">{{ $message }}</span>@enderror
                                <div class="form-text">
                                    Arena lomba biasanya berukuran tetap. Isi ukurannya, dan kotaknya di kanvas
                                    mengikuti, biarkan kosong kalau areanya cuma digambar seadanya.
                                </div>
                            </div>
                        @endif

                        <div class="mb-2">
                            <label for="zonaKapasitas" class="form-label small fw-semibold mb-1">Kapasitas</label>
                            <input id="zonaKapasitas" class="form-control form-control-sm @error('kapasitas') is-invalid @enderror" wire:model="kapasitas" placeholder="mis. 1 pasukan">
                            @error('kapasitas')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>

                        <div class="mb-2">
                            <label for="zonaCatatan" class="form-label small fw-semibold mb-1">Catatan</label>
                            <textarea id="zonaCatatan" class="form-control form-control-sm @error('catatan') is-invalid @enderror" rows="2" wire:model="catatan" placeholder="Opsional"></textarea>
                            @error('catatan')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>

                        {{-- Ukuran arena berukuran tetap sudah tertulis di kolom
                             isiannya; mengulanginya di sini cuma jadi dua angka
                             yang bisa berbeda di satu panel. --}}
                        <div class="mb-3 text-muted small">
                            @if(! $terpilih->punya_ukuran_sendiri)
                                <i class="ti ti-ruler-measure"></i> {{ $terpilih->ukuranMeter($layout) }}<br>
                            @endif
                            <span class="text-muted">
                                X {{ rtrim(rtrim(number_format((float) $terpilih->x, 1, ',', '.'), '0'), ',') }}%
                                &middot; Y {{ rtrim(rtrim(number_format((float) $terpilih->y, 1, ',', '.'), '0'), ',') }}%
                            </span>
                        </div>

                        <div class="d-grid gap-1">
                            <button class="btn btn-primary btn-sm">Simpan Zona</button>
                            {{-- Kunci zona. Warnanya berubah, bukan cuma ikonnya:
                                 tombol yang sama sekali tak berubah rupa setelah
                                 diklik membuat panitia menekannya dua kali. --}}
                            <button type="button"
                                    class="btn btn-sm {{ $terpilih->is_locked ? 'btn-warning' : 'btn-outline-secondary' }}"
                                    wire:click="toggleKunciZona({{ $terpilih->id }})">
                                <i class="ti {{ $terpilih->is_locked ? 'ti-lock' : 'ti-lock-open' }} me-1"></i>
                                {{ $terpilih->is_locked ? 'Buka Kunci Zona' : 'Kunci Zona' }}
                            </button>
                            <button type="button" class="btn btn-outline-secondary btn-sm" wire:click="duplikatZona({{ $terpilih->id }})">
                                Duplikat
                            </button>
                            <button type="button" class="btn btn-outline-danger btn-sm"
                                    wire:click="hapusZona({{ $terpilih->id }})"
                                    wire:confirm="Hapus zona ini?">
                                Hapus Zona
                            </button>
                        </div>
                    </form>
                @else
                    <h6 class="fw-semibold mb-2">Sifat Zona</h6>
                    <p class="text-muted small mb-0">
                        Pilih satu zona di kanvas atau di daftar sebelah kiri untuk mengubah nama,
                        kapasitas, dan catatannya.
                    </p>
                @endif
            </div></div>
            @endif
        </div>
    </div>

    {{-- Modal Susun DP: harus DI DALAM root <div>, karena modal Livewire
         setelah </div> root tak pernah tampil walau assertSee tetap lulus. --}}
    @if($showDpModal)
        <div class="modal fade show d-block" tabindex="-1" style="background: rgba(0,0,0,.5);" wire:key="modal-dp">
            <div class="modal-dialog modal-dialog-centered">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title fw-semibold">Susun DP Otomatis</h5>
                        <button type="button" class="btn-close" wire:click="tutupDpModal" aria-label="Tutup"></button>
                    </div>
                    <form wire:submit="susunDp">
                        <div class="modal-body">
                            <div class="row">
                                <div class="col-6 mb-3">
                                    <label for="dpJumlah" class="form-label fw-semibold">Jumlah DP</label>
                                    <input type="number" id="dpJumlah" min="1" max="12" class="form-control @error('dpJumlah') is-invalid @enderror" wire:model.live="dpJumlah" required>
                                    @error('dpJumlah')<div class="invalid-feedback">{{ $message }}</div>@enderror
                                </div>
                                <div class="col-6 mb-3">
                                    <label for="dpTinggi" class="form-label fw-semibold">Tinggi Tiap DP (m)</label>
                                    <input type="number" id="dpTinggi" step="0.5" min="1" max="30" class="form-control @error('dpTinggi') is-invalid @enderror" wire:model.live="dpTinggi" required>
                                    @error('dpTinggi')<div class="invalid-feedback">{{ $message }}</div>@enderror
                                </div>
                            </div>

                            <div class="mb-3">
                                <label for="dpLetak" class="form-label fw-semibold">Letak Barisan</label>
                                <select id="dpLetak" class="form-select" wire:model.live="dpLetak">
                                    <option value="bawah">Di bawah arena</option>
                                    <option value="atas">Di atas arena</option>
                                    <option value="samping">Di samping kiri arena</option>
                                </select>
                            </div>

                            <div class="form-check mb-3">
                                <input class="form-check-input" type="checkbox" id="dpPanah" wire:model="dpDenganPanah">
                                <label class="form-check-label" for="dpPanah">
                                    Tambahkan penunjuk arah gerak pasukan
                                </label>
                            </div>

                            <div class="alert alert-warning mb-2 py-2 small border-0 bg-warning-subtle text-warning">
                                <i class="ti ti-alert-triangle me-1"></i>
                                DP dan panah yang sudah ada akan <strong>diganti</strong>. Arena, tribun, pos penilaian,
                                dan zona lain yang sudah Anda gambar tidak tersentuh.
                            </div>
                            <p class="text-muted small mb-0">
                                DP 1 ditempatkan di ujung yang paling dekat arena; nomor berikutnya menjauh.
                                Barisannya bisa digeser satu per satu setelah tersusun.
                            </p>
                        </div>
                        <div class="modal-footer">
                            <button type="button" class="btn btn-light" wire:click="tutupDpModal">Batal</button>
                            <button type="submit" class="btn btn-primary" wire:loading.attr="disabled" wire:target="susunDp">
                                <span wire:loading.remove wire:target="susunDp"><i class="ti ti-wand me-1"></i> Susun {{ $dpJumlah }} DP</span>
                                <span wire:loading wire:target="susunDp"><span class="spinner-border spinner-border-sm me-1" role="status" aria-hidden="true"></span> Menyusun...</span>
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    @endif

    @if($showPapanModal)
        <div class="modal fade show d-block" tabindex="-1" style="background: rgba(0,0,0,.5);" wire:key="modal-papan">
            <div class="modal-dialog modal-dialog-centered">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title fw-semibold">Ukuran Papan</h5>
                        <button type="button" class="btn-close" wire:click="tutupPapanModal" aria-label="Tutup"></button>
                    </div>
                    <form wire:submit="simpanPapan">
                        <div class="modal-body">
                            <div class="row">
                                <div class="col-6 mb-3">
                                    <label for="papanLebar" class="form-label fw-semibold">Lebar (m)</label>
                                    <input type="number" id="papanLebar" step="0.1" min="1" class="form-control @error('papanLebar') is-invalid @enderror" wire:model="papanLebar" required>
                                    @error('papanLebar')<div class="invalid-feedback">{{ $message }}</div>@enderror
                                </div>
                                <div class="col-6 mb-3">
                                    <label for="papanTinggi" class="form-label fw-semibold">Tinggi (m)</label>
                                    <input type="number" id="papanTinggi" step="0.1" min="1" class="form-control @error('papanTinggi') is-invalid @enderror" wire:model="papanTinggi" required>
                                    @error('papanTinggi')<div class="invalid-feedback">{{ $message }}</div>@enderror
                                </div>
                            </div>
                            <p class="text-muted small mb-0">
                                Denahnya tetap proporsional; yang berubah hanya arti satu persen dalam meter,
                                termasuk angka ukuran zona.
                            </p>
                        </div>
                        <div class="modal-footer">
                            <button type="button" class="btn btn-light" wire:click="tutupPapanModal">Batal</button>
                            <button type="submit" class="btn btn-primary" wire:loading.attr="disabled" wire:target="simpanPapan">
                                <span wire:loading.remove wire:target="simpanPapan">Simpan</span>
                                <span wire:loading wire:target="simpanPapan"><span class="spinner-border spinner-border-sm me-1" role="status" aria-hidden="true"></span> Menyimpan...</span>
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    @endif
</div>

@script
<script>
    // Potret kanvas jadi PNG.
    //
    // html2canvas diambil saat tombolnya diklik: ±200 KB skrip itu tak perlu
    // ditanggung panitia yang tak pernah mengunduh denah.
    //
    // Kisi latar & penanda pilihan dilepas dulu saat memotret; keduanya alat
    // kerja editor, bukan bagian dari denah yang dibagikan ke peserta.
    //
    // Kisinya ada di bingkai, bukan di kanvas — cari elemennya, jangan
    // mengandaikan letaknya.
    //
    // Fase animasinya juga dibekukan: kanvas yang tertangkap di tengah putaran
    // lurik menghasilkan PNG yang dash-nya jatuh di tempat acak, dan tak ada
    // dua unduhan yang sama. Dash-nya direndam di posisi nol dulu supaya PNG-nya
    // sama dengan yang dilihat panitia saat halaman baru dibuka.
    $wire.on('unduh-denah-png', async ({ nama }) => {
        const kanvas = document.querySelector('[data-denah-editor]');
        if (!kanvas) return;

        const berkisi = kanvas.querySelectorAll('.denah-kisi');
        berkisi.forEach((el) => el.classList.remove('denah-kisi'));
        kanvas.classList.remove('denah-interaktif');
        kanvas.classList.add('denah-beku');
        kanvas.querySelectorAll('.is-terpilih').forEach((el) => el.classList.remove('is-terpilih'));

        try {
            if (!window.html2canvas) {
                await new Promise((ok, gagal) => {
                    const s = document.createElement('script');
                    s.src = 'https://cdn.jsdelivr.net/npm/html2canvas@1.4.1/dist/html2canvas.min.js';
                    s.onload = ok;
                    s.onerror = gagal;
                    document.head.appendChild(s);
                });
            }

            const hasil = await window.html2canvas(kanvas, { backgroundColor: '#f8fafc', scale: 2 });
            const tautan = document.createElement('a');
            tautan.download = nama + '.png';
            tautan.href = hasil.toDataURL('image/png');
            tautan.click();

            window.beToast?.('Denah diunduh sebagai PNG.', 'success');
        } catch (e) {
            window.beToast?.('Gagal membuat PNG. Pakai unduh PDF sebagai gantinya.', 'error');
        } finally {
            berkisi.forEach((el) => el.classList.add('denah-kisi'));
            kanvas.classList.add('denah-interaktif');
            kanvas.classList.remove('denah-beku');
            $wire.dispatch('denah-refresh');
        }
    });
</script>
@endscript

@once
    {{-- Layout admin hanya punya @stack('scripts'), tak ada @stack('styles');
         jadi gayanya ditulis langsung, bukan lewat push. --}}
@endonce
