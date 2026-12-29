<div
    x-data="{
        copied: false,
        copyUrl(url) {
            if (navigator.clipboard) {
                navigator.clipboard.writeText(url).then(() => {
                    this.copied = true;
                    setTimeout(() => this.copied = false, 2000);
                });
            }
        },
        handleKey(e) {
            const tag = (e.target && e.target.tagName) ? e.target.tagName.toLowerCase() : '';
            if (['input', 'textarea', 'select'].includes(tag) || e.metaKey || e.ctrlKey || e.altKey) return;
            if (e.code === 'Space') {
                e.preventDefault();
                $wire.revealNext();
            } else if (e.key === '1') {
                $wire.showStandby();
            } else if (e.key === '2') {
                $wire.showCategoryIntro();
            } else if (e.key === '3') {
                $wire.showSuspense();
            } else if (e.key === '4') {
                $wire.showRecap();
            } else if (e.key.toLowerCase() === 'c') {
                $wire.triggerConfetti();
            }
        }
    }"
    @keydown.window="handleKey($event)"
>
    {{-- Page Header --}}
    <div class="card bg-primary-subtle shadow-none position-relative overflow-hidden mb-4">
        <div class="card-body px-4 py-3">
            <div class="d-flex align-items-center justify-content-between flex-wrap gap-3">
                <div>
                    <div class="d-flex align-items-center gap-2 mb-1">
                        <h4 class="fw-semibold mb-0">Operator Videotron Pengumuman Juara</h4>
                        <span class="badge bg-danger d-inline-flex align-items-center gap-1">
                            <span class="rounded-circle bg-white d-inline-block" style="width:6px;height:6px;"></span>
                            LIVE CONTROL
                        </span>
                    </div>
                    <nav aria-label="breadcrumb">
                        <ol class="breadcrumb mb-0">
                            <li class="breadcrumb-item"><a class="text-muted text-decoration-none" href="{{ route('dashboard') }}">Home</a></li>
                            <li class="breadcrumb-item"><a class="text-muted text-decoration-none" href="{{ route('eventner.champion-categories.index') }}">Kategori Juara</a></li>
                            <li class="breadcrumb-item active" aria-current="page">Operator Videotron</li>
                        </ol>
                    </nav>
                </div>
                <div class="d-flex flex-wrap gap-2">
                    <a href="{{ route('eventner.champion-categories.index') }}" class="btn btn-sm btn-outline-secondary fw-semibold">
                        <i class="ti ti-arrow-left me-1"></i> Kembali
                    </a>
                    <button type="button" class="btn btn-sm btn-outline-primary fw-semibold" @click="copyUrl('{{ $videotronUrl }}')">
                        <i class="ti ti-copy me-1"></i>
                        <span x-text="copied ? 'Link Tersalin!' : 'Salin Link Videotron'">Salin Link Videotron</span>
                    </button>
                    <a href="{{ $videotronUrl }}" target="_blank" rel="noopener" class="btn btn-sm btn-primary fw-semibold">
                        <i class="ti ti-device-tv me-1"></i> Buka Layar Videotron
                    </a>
                </div>
            </div>
        </div>
    </div>

    {{-- Filter Sumber Data --}}
    <div class="card mb-4">
        <div class="card-body p-3">
            <div class="row g-3 align-items-end">
                <div class="col-md-4">
                    <label for="vt-level" class="form-label fw-semibold small mb-1">Tingkat Lomba</label>
                    <select id="vt-level" class="form-select" wire:model.live="selectedCompetitionCategoryId">
                        @foreach($competitionCategories as $cc)
                            <option value="{{ $cc->id }}">{{ $cc->full_name }} ({{ $cc->registrations_count }})</option>
                        @endforeach
                    </select>
                </div>

                @if($scopes->isNotEmpty())
                <div class="col-md-3">
                    <label for="vt-scope" class="form-label fw-semibold small mb-1">Lingkup (Grup / Babak)</label>
                    <select id="vt-scope" class="form-select" wire:model.live="selectedScopeId">
                        <option value="">Seluruh Ruang Penilaian</option>
                        @foreach($scopes as $scope)
                            <option value="{{ $scope['key'] }}">{{ $scope['label'] }}</option>
                        @endforeach
                    </select>
                </div>
                @endif

                <div class="{{ $scopes->isNotEmpty() ? 'col-md-5' : 'col-md-8' }}">
                    <label for="vt-champ" class="form-label fw-semibold small mb-1">Kategori Juara yang Akan Diumumkan</label>
                    <select id="vt-champ" class="form-select" wire:model.live="selectedChampionCategoryId">
                        @forelse($championCategories as $champ)
                            <option value="{{ $champ->id }}">
                                {{ $champ->name }} (Top {{ $champ->quantity }}){{ !$champ->is_public ? ' [Privat]' : '' }}
                            </option>
                        @empty
                            <option value="">Belum ada kategori juara pada tingkat ini</option>
                        @endforelse
                    </select>
                </div>
            </div>
        </div>
    </div>

    <div class="row g-4">
        {{-- KOLOM KIRI: KONTROL ADEGAN & MONITOR --}}
        <div class="col-lg-5">
            {{-- Live Monitor Status --}}
            @php
                $sceneLabels = [
                    'standby' => ['label' => 'Standby Event', 'badge' => 'bg-secondary'],
                    'category_intro' => ['label' => 'Intro Kategori', 'badge' => 'bg-info'],
                    'suspense' => ['label' => 'Drumroll / Suspense', 'badge' => 'bg-warning text-dark'],
                    'reveal' => ['label' => 'Spotlight Pemenang', 'badge' => 'bg-success'],
                    'recap' => ['label' => 'Rekap Podium', 'badge' => 'bg-primary'],
                ];
                $activeScene = $liveState['scene'] ?? 'standby';
                $sceneMeta = $sceneLabels[$activeScene] ?? $sceneLabels['standby'];
            @endphp
            <div class="card mb-4 border-0 text-white" style="background: linear-gradient(135deg, #0b1220 0%, #162238 100%);">
                <div class="card-body p-4">
                    <div class="d-flex align-items-center justify-content-between mb-3">
                        <span class="text-uppercase small fw-bold text-white-50" style="letter-spacing: 0.12em;">Sedang Tampil di Videotron</span>
                        <span class="badge {{ $sceneMeta['badge'] }}">{{ $sceneMeta['label'] }}</span>
                    </div>

                    @if($activeScene === 'standby')
                        <div class="py-3 text-center">
                            <div class="fw-bold fs-5">{{ $eventner->nama_event }}</div>
                            <div class="text-white-50 small mt-1">Layar dalam mode Standby — siap mulai pengumuman.</div>
                        </div>
                    @elseif($activeScene === 'category_intro')
                        <div class="py-3 text-center">
                            <div class="text-info small text-uppercase fw-semibold">
                                {{ $liveState['competition_category_name'] ?? '-' }}
                                @if(!empty($liveState['scope_label'])) &middot; {{ $liveState['scope_label'] }} @endif
                            </div>
                            <div class="fw-bold fs-4 mt-1">{{ $liveState['champion_category_name'] ?? '-' }}</div>
                            <div class="text-white-50 small mt-1">Judul kategori sedang ditampilkan di layar.</div>
                        </div>
                    @elseif($activeScene === 'suspense')
                        <div class="py-3 text-center">
                            <div class="text-warning small text-uppercase fw-bold">Drumroll Aktif</div>
                            <div class="fw-bold fs-4 mt-1">{{ $liveState['champion_category_name'] ?? '-' }}</div>
                            <div class="text-white-50 small mt-1">Animasi ketegangan sedang berjalan di videotron.</div>
                        </div>
                    @elseif($activeScene === 'reveal' && !empty($liveState['active_winner']))
                        @php $isNameOpen = (bool) ($liveState['winner_name_revealed'] ?? true); @endphp
                        <div class="py-2 text-center">
                            <span class="badge {{ $isNameOpen ? 'bg-warning text-dark' : 'bg-info text-dark' }} mb-2">
                                {{ $liveState['active_winner']['title'] }}
                                {{ $isNameOpen ? '' : ' · Nama Masih Tertutup' }}
                            </span>
                            <div class="fw-bold fs-4 {{ $isNameOpen ? '' : 'opacity-75' }}">{{ $liveState['active_winner']['nama'] }}</div>
                            @if(!$isNameOpen)
                                <div class="text-warning small mt-1">Di videotron sedang tampil <strong>"Diraih Oleh..."</strong> — tekan <code>Space</code> saat MC sebut nama sekolah.</div>
                            @elseif($liveState['show_score'] ?? true)
                                <div class="text-white-50 small mt-1">Nilai: <strong class="text-white">{{ number_format($liveState['active_winner']['total'], 0, ',', '.') }}</strong></div>
                            @endif
                        </div>
                    @elseif($activeScene === 'recap')
                        <div class="py-2 text-center">
                            <div class="text-info small text-uppercase fw-semibold">Rekap Podium</div>
                            <div class="fw-bold fs-5 mt-1">{{ $liveState['champion_category_name'] ?? '-' }}</div>
                            <div class="text-white-50 small mt-1">{{ count($liveState['revealed_winners'] ?? []) }} pemenang ditampilkan bersamaan.</div>
                        </div>
                    @endif

                    <div class="d-flex justify-content-between align-items-center mt-3 pt-3 border-top border-white border-opacity-10 small text-white-50">
                        <span>Cue #{{ $liveState['version'] ?? 0 }}</span>
                        <span>Terbuka: <strong class="text-white">{{ count($revealedRanks) }}/{{ count($winners) }}</strong></span>
                    </div>
                </div>
            </div>

            {{-- Panel Tombol Aksi Cepat --}}
            <div class="card mb-4">
                <div class="card-header bg-transparent py-3">
                    <h6 class="fw-semibold mb-0"><i class="ti ti-player-play me-1 text-primary"></i> Kontrol Animasi Panggung</h6>
                </div>
                <div class="card-body p-3">
                    {{-- Tombol Utama 2-Tahap: Gelar Dulu -> Buka Nama --}}
                    <div class="d-grid mb-3">
                        <button
                            type="button"
                            wire:click="revealNext"
                            @disabled(empty($winners))
                            class="btn btn-lg {{ $pendingCueWinner ? 'btn-success' : 'btn-primary' }} fw-bold py-3"
                        >
                            @if($pendingCueWinner)
                                <i class="ti ti-sparkles me-1"></i>
                                Buka Nama: {{ $pendingCueWinner['title'] }}
                                <div class="small fw-normal opacity-90 mt-1 text-truncate">{{ $pendingCueWinner['nama'] }}</div>
                            @elseif($nextToReveal)
                                <i class="ti ti-award me-1"></i>
                                Tampilkan Gelar: {{ $nextToReveal['title'] }}
                                <div class="small fw-normal opacity-75 mt-1 text-truncate">Nama rahasia dulu ({{ $nextToReveal['nama'] }})</div>
                            @elseif(!empty($winners))
                                <i class="ti ti-podium me-1"></i>
                                Semua Terbuka — Tampilkan Rekap Podium
                            @else
                                <i class="ti ti-info-circle me-1"></i>
                                Belum Ada Peserta Bernilai
                            @endif
                        </button>
                    </div>

                    {{-- Grid Kontrol Adegan --}}
                    <div class="row g-2 mb-3">
                        <div class="col-6">
                            <button type="button" wire:click="showStandby" class="btn btn-outline-secondary w-100 fw-semibold {{ $activeScene === 'standby' ? 'active' : '' }}">
                                <i class="ti ti-screen-share-off me-1"></i> 1. Standby
                            </button>
                        </div>
                        <div class="col-6">
                            <button type="button" wire:click="showCategoryIntro" @disabled(!$selectedChampion) class="btn btn-outline-info w-100 fw-semibold {{ $activeScene === 'category_intro' ? 'active' : '' }}">
                                <i class="ti ti-presentation me-1"></i> 2. Intro Kategori
                            </button>
                        </div>
                        <div class="col-6">
                            <button type="button" wire:click="showSuspense" @disabled(!$selectedChampion) class="btn btn-outline-warning w-100 fw-semibold {{ $activeScene === 'suspense' ? 'active' : '' }}">
                                <i class="ti ti-bolt me-1"></i> 3. Drumroll
                            </button>
                        </div>
                        <div class="col-6">
                            <button type="button" wire:click="showRecap" @disabled(empty($winners)) class="btn btn-outline-primary w-100 fw-semibold {{ $activeScene === 'recap' ? 'active' : '' }}">
                                <i class="ti ti-trophy me-1"></i> 4. Rekap Podium
                            </button>
                        </div>
                    </div>

                    <div class="d-flex gap-2 mb-3">
                        <button type="button" wire:click="triggerConfetti" class="btn btn-warning text-dark fw-semibold flex-fill">
                            <i class="ti ti-confetti me-1"></i> Ledakkan Confetti (C)
                        </button>
                        <button type="button" wire:click="clearRevealed" class="btn btn-outline-danger fw-semibold" title="Sembunyikan semua pemenang yang sudah dibuka">
                            <i class="ti ti-rotate me-1"></i> Reset
                        </button>
                    </div>

                    <hr class="my-3">

                    {{-- Pengaturan Tampilan --}}
                    <div class="form-check form-switch mb-3">
                        <input class="form-check-input" type="checkbox" role="switch" id="vt-show-score" wire:model.live="showScore">
                        <label class="form-check-label fw-semibold" for="vt-show-score">Tampilkan angka nilai/skor di videotron</label>
                    </div>

                    <form wire:submit="saveAnnouncementNote" class="mb-2">
                        <label for="vt-note" class="form-label small fw-semibold mb-1">Pesan Layar Bawah (Opsional)</label>
                        <div class="input-group input-group-sm">
                            <input id="vt-note" type="text" class="form-control" wire:model="announcementNote" placeholder="Contoh: Mohon perwakilan juara maju ke panggung">
                            <button type="submit" class="btn btn-outline-primary fw-semibold">Kirim</button>
                        </div>
                    </form>

                    <div class="small text-muted mt-3">
                        <strong>Pintasan Keyboard:</strong>
                        <code>Space</code> Buka Berikutnya &middot;
                        <code>1</code> Standby &middot;
                        <code>2</code> Intro &middot;
                        <code>3</code> Drumroll &middot;
                        <code>4</code> Rekap &middot;
                        <code>C</code> Confetti
                    </div>
                </div>
            </div>
        </div>

        {{-- KOLOM KANAN: DAFTAR PEMENANG KATEGORI TERPILIH --}}
        <div class="col-lg-7">
            <div class="card">
                <div class="card-header bg-transparent py-3 d-flex align-items-center justify-content-between flex-wrap gap-2">
                    <div>
                        <h6 class="fw-semibold mb-0">
                            <i class="ti ti-list-numbers me-1 text-primary"></i>
                            Antrean Pemenang: {{ $selectedChampion?->name ?? 'Belum dipilih' }}
                        </h6>
                        <div class="small text-muted">Klik <strong>Gelar</strong> untuk tampilkan juara saja (nama rahasia), lalu <strong>Buka Nama</strong> saat MC menyebut sekolahnya — atau cukup tekan <code>Space</code>.</div>
                    </div>
                    @if($selectedChampion)
                        <span class="badge bg-primary-subtle text-primary">Top {{ $selectedChampion->quantity }}</span>
                    @endif
                </div>
                <div class="card-body p-0">
                    @if(empty($winners))
                        <div class="p-5 text-center text-muted">
                            <i class="ti ti-trophy-off fs-8 d-block mb-2 opacity-50"></i>
                            <div class="fw-semibold">Belum ada peserta yang memiliki nilai di kategori ini.</div>
                            <div class="small mt-1">Pastikan penilaian sudah diinput atau pilih tingkat/lingkup lomba lain.</div>
                        </div>
                    @else
                        <div class="table-responsive">
                            <table class="table table-hover align-middle mb-0">
                                <thead class="table-light">
                                    <tr>
                                        <th style="width: 72px;">Rank</th>
                                        <th>Gelar &amp; Peserta</th>
                                        <th class="text-end" style="width: 110px;">Nilai</th>
                                        <th class="text-center" style="width: 115px;">Status</th>
                                        <th class="text-end" style="width: 210px;">Aksi</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($winners as $winner)
                                        @php
                                            $isRevealed = in_array((int) $winner['rank'], $revealedRanks, true);
                                            $isOnAir = $sameLiveCategory
                                                && $activeScene === 'reveal'
                                                && (int) ($liveState['active_winner']['rank'] ?? 0) === (int) $winner['rank'];
                                            $isCuedHidden = $isOnAir && ! ($liveState['winner_name_revealed'] ?? true);
                                        @endphp
                                        <tr class="{{ $isCuedHidden ? 'table-warning' : ($isOnAir ? 'table-success' : ($isRevealed ? 'table-light' : '')) }}">
                                            <td>
                                                <span class="badge {{ $winner['rank'] === 1 ? 'bg-warning text-dark' : ($winner['rank'] === 2 ? 'bg-secondary' : ($winner['rank'] === 3 ? 'bg-info text-dark' : 'bg-light text-dark border')) }} fs-3">
                                                    #{{ $winner['rank'] }}
                                                </span>
                                            </td>
                                            <td>
                                                <div class="fw-bold">{{ $winner['nama'] }}</div>
                                                <div class="small text-muted">
                                                    {{ $winner['title'] }}
                                                    @if($winner['urutan_tampil'])
                                                        &middot; No. Tampil {{ $winner['urutan_tampil'] }}
                                                    @endif
                                                </div>
                                            </td>
                                            <td class="text-end fw-semibold">
                                                {{ number_format($winner['total'], 0, ',', '.') }}
                                            </td>
                                            <td class="text-center">
                                                @if($isCuedHidden)
                                                    <span class="badge bg-warning text-dark">Gelar Tampil</span>
                                                @elseif($isOnAir)
                                                    <span class="badge bg-success">ON AIR</span>
                                                @elseif($isRevealed)
                                                    <span class="badge bg-primary-subtle text-primary">Terbuka</span>
                                                @else
                                                    <span class="badge bg-light text-muted border">Tersembunyi</span>
                                                @endif
                                            </td>
                                            <td class="text-end">
                                                <div class="d-inline-flex gap-1">
                                                    <button
                                                        type="button"
                                                        wire:click="cueRankTitle({{ (int) $winner['rank'] }})"
                                                        class="btn btn-sm {{ $isCuedHidden ? 'btn-warning text-dark' : 'btn-outline-warning text-dark' }} fw-semibold"
                                                        title="Tampilkan gelar dulu, nama sekolah masih rahasia"
                                                    >
                                                        Gelar
                                                    </button>
                                                    <button
                                                        type="button"
                                                        wire:click="revealRank({{ (int) $winner['rank'] }})"
                                                        class="btn btn-sm {{ ($isOnAir && !$isCuedHidden) ? 'btn-success' : 'btn-primary' }} fw-semibold"
                                                    >
                                                        <i class="ti ti-broadcast me-1"></i>
                                                        {{ ($isOnAir && !$isCuedHidden) ? 'Ulangi' : 'Buka Nama' }}
                                                    </button>
                                                    @if($isRevealed)
                                                        <button
                                                            type="button"
                                                            wire:click="hideRank({{ (int) $winner['rank'] }})"
                                                            class="btn btn-sm btn-outline-secondary"
                                                            title="Sembunyikan dari rekap videotron"
                                                            aria-label="Sembunyikan peringkat {{ $winner['rank'] }}"
                                                        >
                                                            <i class="ti ti-eye-off"></i>
                                                        </button>
                                                    @endif
                                                </div>
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>
