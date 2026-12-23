<div>
    <div class="card bg-info-subtle shadow-none position-relative overflow-hidden mb-4">
        <div class="card-body px-4 py-3">
            <div class="row align-items-center">
                <div class="col-9">
                    <h4 class="fw-semibold mb-8">Hasil Voting Digital</h4>
                    <nav aria-label="breadcrumb">
                        <ol class="breadcrumb">
                            <li class="breadcrumb-item"><a class="text-muted text-decoration-none" href="{{ route('dashboard') }}">Home</a></li>
                            <li class="breadcrumb-item active" aria-current="page">Voting</li>
                        </ol>
                    </nav>
                </div>
                <div class="col-3 text-end mb-n5">
                    <img src="{{ asset('templates/assets/images/breadcrumb/ChatBc.png') }}" alt="" class="img-fluid mb-n4" style="max-height: 80px;" />
                </div>
            </div>
        </div>
    </div>

    <!-- Summary Cards -->
    @if($summary)
        <div class="row g-3 mb-4">
            <div class="col-md-4">
                <div class="card mb-0 bg-primary-subtle border-0">
                    <div class="card-body p-4 text-center">
                        <p class="text-muted small mb-1 fw-semibold text-uppercase" style="letter-spacing: 0.5px;">Total Transaksi Terverifikasi</p>
                        <h2 class="fw-semibold text-primary mb-0">{{ number_format($summary->trx_count) }}</h2>
                        <small class="text-primary text-opacity-75">Pembayaran Sukses (PAID)</small>
                    </div>
                </div>
            </div>
            <div class="col-md-4">
                <div class="card mb-0 bg-success-subtle border-0">
                    <div class="card-body p-4 text-center">
                        <p class="text-muted small mb-1 fw-semibold text-uppercase" style="letter-spacing: 0.5px;">Total Vote Masuk</p>
                        <h2 class="fw-semibold text-success mb-0">{{ number_format($summary->total_votes) }}</h2>
                        <small class="text-success text-opacity-75">Suara Terakumulasi</small>
                    </div>
                </div>
            </div>
            <div class="col-md-4">
                <div class="card mb-0 bg-info-subtle border-0">
                    <div class="card-body p-4 text-center">
                        <p class="text-muted small mb-1 fw-semibold text-uppercase" style="letter-spacing: 0.5px;">Total Pendapatan Keseluruhan</p>
                        <h2 class="fw-semibold text-info mb-0">Rp {{ number_format($summary->total_amount, 0, ',', '.') }}</h2>
                        <small class="text-info text-opacity-75">Omzet Kotor Voting</small>
                    </div>
                </div>
            </div>
        </div>
    @endif

    <div class="card w-100 mb-4">
        <div class="card-body p-4">
            <div class="d-flex flex-wrap justify-content-between align-items-center gap-3 mb-4">
                <div>
                    <h5 class="card-title fw-semibold mb-1">Klasemen Voting Peserta</h5>
                    <p class="text-muted small mb-0">Berdasarkan total nominal yang berhasil terverifikasi (PAID)</p>
                </div>
                <div class="text-end d-flex flex-wrap align-items-center gap-2">
                    <span class="badge bg-primary-subtle text-primary rounded-pill px-3 py-2">1 Vote = Rp {{ number_format($votePrice, 0, ',', '.') }}</span>
                    @if(count($results) > 0)
                        <button type="button" class="btn btn-dark btn-sm px-3" onclick="openVoteStoryModal()">
                            <i class="ti ti-brand-instagram me-1"></i> Gambar Story IG / WA
                        </button>
                    @endif
                    <a href="{{ route('eventner.vote-results.pdf') }}" class="btn btn-danger btn-sm px-3">
                        <i class="ti ti-file-type-pdf me-1"></i> Rekap PDF
                    </a>
                    <a href="{{ route('eventner.handover.berita-acara-pdf') }}" target="_blank" class="btn btn-outline-primary btn-sm px-3">
                        <i class="ti ti-file-certificate me-1"></i> Berita Acara Serah Terima
                    </a>
                </div>
            </div>

            <!-- Kategori Select -->
            <div class="mb-4" style="max-width: 380px;">
                <label for="voteResultCategory" class="form-label fw-semibold">Kategori Lomba</label>
                <div class="input-group">
                    <span class="input-group-text bg-primary text-white"><i class="ti ti-category"></i></span>
                    <select id="voteResultCategory" class="form-select" wire:model.live="activeTab">
                        @forelse ($categories as $category)
                            <option value="{{ $category->id }}">{{ $category->full_name }}</option>
                        @empty
                            <option value="">Belum ada Kategori Lomba</option>
                        @endforelse
                    </select>
                </div>
            </div>

            <!-- Tab Content -->
            <div class="tab-content">
                <div class="tab-pane active" role="tabpanel">
                    @if(count($results) > 0)
                        <div class="table-responsive">
                            <table class="table text-nowrap align-middle mb-0">
                                <thead class="table-light">
                                    <tr>
                                        <th class="border-bottom-0" style="width: 50px;"><h6 class="fw-semibold mb-0">Rank</h6></th>
                                        <th class="border-bottom-0"><h6 class="fw-semibold mb-0">Sekolah / Kontingen</h6></th>
                                        <th class="border-bottom-0"><h6 class="fw-semibold mb-0">Total Perolehan Vote</h6></th>
                                        <th class="border-bottom-0"><h6 class="fw-semibold mb-0">Estimasi Pendapatan</h6></th>
                                        <th class="border-bottom-0" style="width: 100px;"></th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach ($results as $idx => $reg)
                                        <tr>
                                            <td>
                                                @if($idx == 0)
                                                    <span class="badge bg-warning rounded-circle p-2" title="Juara 1"><i class="ti ti-trophy fs-5"></i></span>
                                                @elseif($idx == 1)
                                                    <span class="badge bg-secondary rounded-circle p-2" title="Juara 2"><i class="ti ti-medal fs-5"></i></span>
                                                @elseif($idx == 2)
                                                    <span class="badge bg-bronze rounded-circle p-2 text-white" style="background-color: #cd7f32" title="Juara 3"><i class="ti ti-medal fs-5"></i></span>
                                                @else
                                                    <span class="fw-semibold ms-2">{{ $idx + 1 }}</span>
                                                @endif
                                            </td>
                                            <td>
                                                <div class="d-flex align-items-center gap-3">
                                                    @if($reg->logo_sekolah)
                                                        <img src="{{ asset('storage/' . $reg->logo_sekolah) }}" class="rounded-circle border" width="40" height="40" style="object-fit:cover;" alt="">
                                                    @else
                                                        <div class="bg-primary-subtle text-primary rounded-circle d-flex align-items-center justify-content-center" style="width:40px;height:40px;">
                                                            <i class="ti ti-school fs-5"></i>
                                                        </div>
                                                    @endif
                                                    <div>
                                                        <h6 class="fw-semibold mb-1">{{ $reg->display_name }}</h6>
                                                        <span class="text-muted fs-2">Danton: {{ $reg->danton_nama ?: '-' }}</span>
                                                    </div>
                                                </div>
                                            </td>
                                            <td>
                                                <h5 class="fw-semibold text-primary mb-0">{{ number_format($reg->total_votes ?: 0, 0, ',', '.') }}</h5>
                                                <small class="text-muted">Suara</small>
                                            </td>
                                            <td>
                                                <span class="fw-semibold text-success">Rp {{ number_format($reg->total_amount ?: 0, 0, ',', '.') }}</span>
                                            </td>
                                            <td>
                                                {{-- Progress bar visual --}}
                                                @php
                                                    $maxVotes = $results->first()->total_votes ?: 1;
                                                    $percent = (($reg->total_votes ?: 0) / $maxVotes) * 100;
                                                @endphp
                                                <div class="progress mb-2" style="height: 6px;">
                                                    <div class="progress-bar bg-primary" role="progressbar" style="width: {{ $percent }}%"></div>
                                                </div>
                                                <a href="{{ route('eventner.vote-results.show', ['registration' => $reg->id]) }}"
                                                   class="btn btn-sm btn-outline-primary" title="Lihat detail voter">
                                                    <i class="ti ti-users me-1"></i> Detail Voter
                                                </a>
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    @else
                        <div class="text-center py-5">
                            <i class="ti ti-chart-bar fs-10 text-muted d-block mb-3"></i>
                            <h5 class="fw-semibold text-muted">Belum Ada Data Voting</h5>
                            <p class="text-muted mb-0">Belum ada data voting yang masuk untuk kategori ini.</p>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>

    {{-- Payload dinamis untuk Story Generator: selalu ikut ter-update saat activeTab berubah --}}
    @if($eventner)
        @php
            $storyPayload = [
                'eventName' => $eventner->nama_event,
                'eventLogo' => $eventner->logo_event ? asset('storage/' . $eventner->logo_event) : null,
                'appLogoLight' => get_setting('logo_light') ? Storage::url(get_setting('logo_light')) : asset('templates/assets/images/logos/light-logo.svg'),
                'appLogoDark' => get_setting('logo_dark') ? Storage::url(get_setting('logo_dark')) : asset('templates/assets/images/logos/dark-logo.svg'),
                'catName' => $activeCategory?->full_name ?? 'Voting',
                'voteUrl' => str_replace(['https://', 'http://'], '', event_url($eventner, 'vote')),
                'timestamp' => now()->translatedFormat('d M Y · H:i') . ' WIB',
                'items' => collect($results)->take(8)->values()->map(fn($r) => [
                    'name' => $r->display_name,
                    'votes' => (int) ($r->total_votes ?? 0),
                ])->all(),
            ];
        @endphp
        <div id="voteStoryPayload" class="d-none" data-story='@json($storyPayload)'></div>
    @endif

    {{-- Modal Generator Poster Story IG & WA (1080 x 1920) --}}
    @if($eventner)
        <div id="voteStoryModal" class="modal fade" tabindex="-1" aria-hidden="true" wire:ignore>
            <div class="modal-dialog modal-lg modal-dialog-centered">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title fw-semibold">
                            <i class="ti ti-brand-instagram me-1 text-primary"></i> Generator Gambar Story IG &amp; WA (9:16)
                        </h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
                    </div>
                    <div class="modal-body">
                        <div class="row g-4 align-items-start">
                            <div class="col-lg-6">
                                <div class="mb-3">
                                    <label class="form-label fw-semibold" for="vsCatNameInput">Kategori Lomba</label>
                                    <input type="text" id="vsCatNameInput" class="form-control bg-body-tertiary" value="{{ $storyPayload['catName'] }}" readonly>
                                </div>
                                <div class="mb-3">
                                    <label class="form-label fw-semibold" for="vsLabelInput">Label Status Klasemen</label>
                                    <input type="text" id="vsLabelInput" class="form-control" value="KLASEMEN VOTE SEMENTARA" oninput="renderVoteStoryPreview()">
                                </div>
                                <div class="mb-3">
                                    <label class="form-label fw-semibold">Jumlah Peringkat Ditampilkan</label>
                                    <div class="d-flex gap-2" id="vsTopGroup">
                                        <button type="button" class="btn btn-sm btn-outline-primary" data-top="3" onclick="setVoteStoryTop(3, this)">Top 3</button>
                                        <button type="button" class="btn btn-sm btn-primary" data-top="5" onclick="setVoteStoryTop(5, this)">Top 5</button>
                                        <button type="button" class="btn btn-sm btn-outline-primary" data-top="8" onclick="setVoteStoryTop(8, this)">Top 8</button>
                                    </div>
                                </div>
                                <div class="mb-3">
                                    <label class="form-label fw-semibold">Tema Desain Poster</label>
                                    <div class="d-flex flex-wrap gap-2" id="vsThemeGroup">
                                        <button type="button" class="btn btn-sm btn-primary" data-theme="dark" onclick="setVoteStoryTheme('dark', this)">Dark Arena</button>
                                        <button type="button" class="btn btn-sm btn-outline-primary" data-theme="gold" onclick="setVoteStoryTheme('gold', this)">Championship Gold</button>
                                        <button type="button" class="btn btn-sm btn-outline-primary" data-theme="emerald" onclick="setVoteStoryTheme('emerald', this)">Broadcast Emerald</button>
                                        <button type="button" class="btn btn-sm btn-outline-primary" data-theme="crimson" onclick="setVoteStoryTheme('crimson', this)">Final Showdown</button>
                                        <button type="button" class="btn btn-sm btn-outline-primary" data-theme="blue" onclick="setVoteStoryTheme('blue', this)">Royal Blue</button>
                                        <button type="button" class="btn btn-sm btn-outline-primary" data-theme="editorial" onclick="setVoteStoryTheme('editorial', this)">Editorial Pro</button>
                                        <button type="button" class="btn btn-sm btn-outline-primary" data-theme="light" onclick="setVoteStoryTheme('light', this)">Clean Light</button>
                                    </div>
                                </div>
                                <div class="form-check mb-2">
                                    <input class="form-check-input" type="checkbox" id="vsShowVotes" checked onchange="renderVoteStoryPreview()">
                                    <label class="form-check-label" for="vsShowVotes">Tampilkan angka jumlah vote</label>
                                </div>
                                <div class="form-check mb-3">
                                    <input class="form-check-input" type="checkbox" id="vsShowSafe" onchange="toggleVoteStorySafe(this.checked)">
                                    <label class="form-check-label" for="vsShowSafe">Tampilkan batas aman (Safe Zone IG/WA)</label>
                                </div>
                                <button type="button" class="btn btn-primary w-100 fw-semibold" onclick="downloadVoteStoryPng()">
                                    <i class="ti ti-download me-1"></i> Unduh Gambar PNG (1080 &times; 1920)
                                </button>
                            </div>
                            <div class="col-lg-6 d-flex flex-column align-items-center">
                                <small class="text-muted mb-2">Preview 9:16 &middot; Output: 1080 &times; 1920 px</small>
                                <div id="vsPreviewFrame" class="rounded-4 overflow-hidden position-relative d-flex flex-column justify-content-between p-3"
                                     style="width: 100%; max-width: 280px; aspect-ratio: 9 / 16; background: #0b1120; color: #f8fafc; border: 3px solid #334155;">
                                    <div id="vsSafeTop" class="d-none position-absolute top-0 start-0 end-0 px-2 py-1" style="height: 11%; background: rgba(239,68,68,0.18); border-bottom: 1px dashed rgba(239,68,68,0.7); font-size: 9px; color: #fca5a5;">Safe Zone Atas</div>
                                    <div id="vsSafeBottom" class="d-none position-absolute bottom-0 start-0 end-0 px-2 py-1 align-items-end" style="height: 13%; background: rgba(239,68,68,0.18); border-top: 1px dashed rgba(239,68,68,0.7); font-size: 9px; color: #fca5a5;">Safe Zone Bawah</div>
                                    <div class="text-center pt-2">
                                        @if($storyPayload['eventLogo'])
                                            <img src="{{ $storyPayload['eventLogo'] }}" alt="{{ $storyPayload['eventName'] }}" class="rounded-3 mb-1 shadow-sm" style="width: 34px; height: 34px; object-fit: cover; border: 1.5px solid rgba(255,255,255,0.25);">
                                        @endif
                                        <div id="vsPreviewEventName" class="fw-semibold text-uppercase" style="font-size: 9px; opacity: 0.8;">{{ $storyPayload['eventName'] }}</div>
                                        <span id="vsPreviewBadge" class="badge rounded-pill my-1" style="background: #b4f73c; color: #111827; font-size: 8px; font-weight: 800;">KLASEMEN VOTE SEMENTARA</span>
                                        <div id="vsPreviewCatName" class="fw-semibold" style="font-size: 14px; line-height: 1.2;">{{ $storyPayload['catName'] }}</div>
                                        <div id="vsPreviewTimestamp" style="font-size: 8px; opacity: 0.7;">Update {{ $storyPayload['timestamp'] }}</div>
                                    </div>
                                    <div id="vsPreviewBoard" class="d-flex flex-column gap-1 my-2"></div>
                                    <div class="text-center pb-2">
                                        <div id="vsPreviewVoteUrl" class="rounded-3 px-2 py-1 fw-semibold" style="background: rgba(255,255,255,0.12); font-size: 9px;">Dukung tim favoritmu di {{ $storyPayload['voteUrl'] }}</div>
                                        <div class="d-flex justify-content-center align-items-center mt-1">
                                            <img id="vsPreviewAppLogo" src="{{ $storyPayload['appLogoLight'] }}" alt="{{ app_name() }}" style="height: 16px; width: auto; object-fit: contain;">
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <script>
            window.__voteStoryOpts = window.__voteStoryOpts || { top: 5, theme: 'dark' };

            function getVoteStoryData() {
                var el = document.getElementById('voteStoryPayload');
                var payload = el ? JSON.parse(el.getAttribute('data-story') || '{}') : {};
                return Object.assign({}, payload, window.__voteStoryOpts);
            }

            function openVoteStoryModal() {
                renderVoteStoryPreview();
                var el = document.getElementById('voteStoryModal');
                if (window.bootstrap && el) {
                    bootstrap.Modal.getOrCreateInstance(el).show();
                }
            }

            function setVoteStoryTop(n, btn) {
                window.__voteStoryOpts.top = n;
                document.querySelectorAll('#vsTopGroup button').forEach(b => {
                    b.classList.toggle('btn-primary', b === btn);
                    b.classList.toggle('btn-outline-primary', b !== btn);
                });
                renderVoteStoryPreview();
            }

            function setVoteStoryTheme(theme, btn) {
                window.__voteStoryOpts.theme = theme;
                document.querySelectorAll('#vsThemeGroup button').forEach(b => {
                    b.classList.toggle('btn-primary', b === btn);
                    b.classList.toggle('btn-outline-primary', b !== btn);
                });
                renderVoteStoryPreview();
            }

            function toggleVoteStorySafe(show) {
                document.getElementById('vsSafeTop').classList.toggle('d-none', !show);
                var bot = document.getElementById('vsSafeBottom');
                bot.classList.toggle('d-none', !show);
                bot.classList.toggle('d-flex', show);
            }

            function renderVoteStoryPreview() {
                var d = getVoteStoryData();
                var frame = document.getElementById('vsPreviewFrame');
                var board = document.getElementById('vsPreviewBoard');
                var badge = document.getElementById('vsPreviewBadge');
                var labelInput = document.getElementById('vsLabelInput');
                var showVotes = document.getElementById('vsShowVotes').checked;

                var catInput = document.getElementById('vsCatNameInput');
                if (catInput) catInput.value = d.catName || '';
                var prevCat = document.getElementById('vsPreviewCatName');
                if (prevCat) prevCat.textContent = d.catName || '';
                var prevTime = document.getElementById('vsPreviewTimestamp');
                if (prevTime) prevTime.textContent = 'Update ' + (d.timestamp || '');

                var palettes = {
                    dark:      { bg: '#0b1120', bg2: '#131d36', glow: 'rgba(180,247,60,0.14)', text: '#f8fafc', card: 'rgba(255,255,255,0.08)', border: 'rgba(255,255,255,0.16)', accent: '#b4f73c', accentInk: '#111827', light: false },
                    gold:      { bg: '#09090b', bg2: '#1c1917', glow: 'rgba(250,204,21,0.20)', text: '#fafaf9', card: 'rgba(255,255,255,0.07)', border: 'rgba(250,204,21,0.28)', accent: '#facc15', accentInk: '#111827', light: false },
                    emerald:   { bg: '#041712', bg2: '#062c22', glow: 'rgba(52,211,153,0.20)', text: '#ecfdf5', card: 'rgba(255,255,255,0.08)', border: 'rgba(52,211,153,0.26)', accent: '#34d399', accentInk: '#042f2e', light: false },
                    crimson:   { bg: '#16060b', bg2: '#2d0a16', glow: 'rgba(251,113,133,0.22)', text: '#fff1f2', card: 'rgba(255,255,255,0.08)', border: 'rgba(251,113,133,0.28)', accent: '#fb7185', accentInk: '#1f060d', light: false },
                    blue:      { bg: '#0038a8', bg2: '#0055ff', glow: 'rgba(180,247,60,0.18)', text: '#ffffff', card: 'rgba(255,255,255,0.12)', border: 'rgba(255,255,255,0.22)', accent: '#b4f73c', accentInk: '#111827', light: false },
                    editorial: { bg: '#f8fafc', bg2: '#e2e8f0', glow: 'rgba(37,99,235,0.10)',  text: '#0f172a', card: '#ffffff',                border: '#cbd5e1',                accent: '#2563eb', accentInk: '#ffffff', light: true },
                    light:     { bg: '#f5f5f0', bg2: '#ecece4', glow: 'rgba(0,87,255,0.08)',   text: '#0f172a', card: '#ffffff',                border: '#d6d7d2',                accent: '#0057ff', accentInk: '#ffffff', light: true }
                };
                var p = palettes[d.theme] || palettes.dark;

                frame.style.background = 'radial-gradient(circle at 50% 12%, ' + p.glow + ', transparent 55%), linear-gradient(165deg, ' + p.bg + ' 0%, ' + p.bg2 + ' 100%)';
                frame.style.color = p.text;
                badge.style.background = p.accent;
                badge.style.color = p.accentInk;
                badge.textContent = (labelInput.value || 'KLASEMEN VOTE SEMENTARA').toUpperCase();
                var appLogoEl = document.getElementById('vsPreviewAppLogo');
                if (appLogoEl) {
                    appLogoEl.src = p.light ? d.appLogoDark : d.appLogoLight;
                }

                var list = (d.items || []).slice(0, d.top);
                var max = Math.max(1, list[0]?.votes || 1);

                board.innerHTML = list.map(function(item, i) {
                    var pct = Math.round((item.votes / max) * 100);
                    var borderCol = i === 0 ? p.accent : p.border;
                    var votesHtml = showVotes ? '<span style="font-family:monospace;font-weight:700;font-size:10px;flex-shrink:0;">' + item.votes.toLocaleString('id-ID') + '</span>' : '';
                    return '<div style="border-radius:10px;padding:6px 8px;background:' + p.card + ';border:' + (i === 0 ? '1.5px' : '1px') + ' solid ' + borderCol + ';">'
                        + '<div class="d-flex align-items-center justify-content-between gap-2">'
                        + '<span style="font-family:monospace;font-weight:800;font-size:10px;flex-shrink:0;color:' + (i === 0 ? p.accent : p.text) + ';">#' + String(i + 1).padStart(2, '0') + '</span>'
                        + '<span class="fw-semibold flex-grow-1" style="font-size:8.5px;line-height:1.2;word-break:break-word;">' + item.name + '</span>'
                        + votesHtml
                        + '</div>'
                        + '<div style="height:4px;border-radius:999px;background:' + p.border + ';margin-top:4px;overflow:hidden;">'
                        + '<div style="height:100%;width:' + pct + '%;background:' + p.accent + ';border-radius:999px;"></div>'
                        + '</div></div>';
                }).join('');
            }

            function loadStoryImage(src) {
                return new Promise(function(resolve) {
                    if (!src) return resolve(null);
                    var img = new Image();
                    img.crossOrigin = 'anonymous';
                    img.onload = function() { resolve(img); };
                    img.onerror = function() { resolve(null); };
                    img.src = src;
                });
            }

            async function downloadVoteStoryPng() {
                var d = getVoteStoryData();
                var labelText = (document.getElementById('vsLabelInput').value || 'KLASEMEN VOTE SEMENTARA').toUpperCase();
                var showVotes = document.getElementById('vsShowVotes').checked;

                var palettes = {
                    dark:      { bg: '#0b1120', bg2: '#131d36', glow: 'rgba(180,247,60,0.16)', text: '#f8fafc', card: 'rgba(255,255,255,0.08)', border: 'rgba(255,255,255,0.16)', accent: '#b4f73c', accentInk: '#111827', light: false },
                    gold:      { bg: '#09090b', bg2: '#1c1917', glow: 'rgba(250,204,21,0.22)', text: '#fafaf9', card: 'rgba(255,255,255,0.07)', border: 'rgba(250,204,21,0.28)', accent: '#facc15', accentInk: '#111827', light: false },
                    emerald:   { bg: '#041712', bg2: '#062c22', glow: 'rgba(52,211,153,0.22)', text: '#ecfdf5', card: 'rgba(255,255,255,0.08)', border: 'rgba(52,211,153,0.26)', accent: '#34d399', accentInk: '#042f2e', light: false },
                    crimson:   { bg: '#16060b', bg2: '#2d0a16', glow: 'rgba(251,113,133,0.24)', text: '#fff1f2', card: 'rgba(255,255,255,0.08)', border: 'rgba(251,113,133,0.28)', accent: '#fb7185', accentInk: '#1f060d', light: false },
                    blue:      { bg: '#0038a8', bg2: '#0055ff', glow: 'rgba(180,247,60,0.18)', text: '#ffffff', card: 'rgba(255,255,255,0.12)', border: 'rgba(255,255,255,0.22)', accent: '#b4f73c', accentInk: '#111827', light: false },
                    editorial: { bg: '#f8fafc', bg2: '#e2e8f0', glow: 'rgba(37,99,235,0.10)',  text: '#0f172a', card: '#ffffff',                border: '#cbd5e1',                accent: '#2563eb', accentInk: '#ffffff', light: true },
                    light:     { bg: '#f5f5f0', bg2: '#ecece4', glow: 'rgba(0,87,255,0.08)',   text: '#0f172a', card: '#ffffff',                border: '#d6d7d2',                accent: '#0057ff', accentInk: '#ffffff', light: true }
                };
                var p = palettes[d.theme] || palettes.dark;

                var appLogoSrc = p.light ? d.appLogoDark : d.appLogoLight;
                var loaded = await Promise.all([loadStoryImage(d.eventLogo), loadStoryImage(appLogoSrc)]);
                var evImg = loaded[0];
                var appImg = loaded[1];

                var canvas = document.createElement('canvas');
                canvas.width = 1080;
                canvas.height = 1920;
                var ctx = canvas.getContext('2d');

                var bgGrad = ctx.createLinearGradient(0, 0, 1080, 1920);
                bgGrad.addColorStop(0, p.bg);
                bgGrad.addColorStop(1, p.bg2);
                ctx.fillStyle = bgGrad;
                ctx.fillRect(0, 0, 1080, 1920);

                var radGlow = ctx.createRadialGradient(540, 260, 40, 540, 260, 680);
                radGlow.addColorStop(0, p.glow);
                radGlow.addColorStop(1, 'transparent');
                ctx.fillStyle = radGlow;
                ctx.fillRect(0, 0, 1080, 1000);

                if (evImg) {
                    ctx.save();
                    ctx.beginPath();
                    ctx.roundRect(496, 115, 88, 88, 20);
                    ctx.clip();
                    ctx.drawImage(evImg, 496, 115, 88, 88);
                    ctx.restore();
                }

                ctx.fillStyle = p.text;
                ctx.textAlign = 'center';
                ctx.font = '700 30px Inter, sans-serif';
                ctx.fillText((d.eventName || '').toUpperCase().slice(0, 38), 540, evImg ? 242 : 220);

                ctx.fillStyle = p.accent;
                ctx.beginPath();
                ctx.roundRect(290, 266, 500, 54, 27);
                ctx.fill();
                ctx.fillStyle = p.accentInk;
                ctx.font = '800 24px Inter, sans-serif';
                ctx.fillText(labelText.slice(0, 30), 540, 301);

                ctx.fillStyle = p.text;
                ctx.font = '800 48px "Plus Jakarta Sans", sans-serif';
                ctx.fillText((d.catName || '').slice(0, 30), 540, 386);

                ctx.font = '600 24px monospace';
                ctx.fillText('Update ' + (d.timestamp || ''), 540, 434);

                var list = (d.items || []).slice(0, d.top);
                var max = Math.max(1, list[0]?.votes || 1);
                var y = 490;
                var rowH = d.top <= 5 ? 165 : 114;

                list.forEach(function(item, i) {
                    var pct = item.votes / max;
                    ctx.fillStyle = p.card;
                    ctx.strokeStyle = i === 0 ? p.accent : p.border;
                    ctx.lineWidth = i === 0 ? 5 : 2;
                    ctx.beginPath();
                    ctx.roundRect(72, y, 936, rowH - 20, 24);
                    ctx.fill();
                    ctx.stroke();

                    ctx.textAlign = 'left';
                    ctx.fillStyle = i === 0 ? p.accent : p.text;
                    ctx.font = '800 30px monospace';
                    ctx.fillText('#' + String(i + 1).padStart(2, '0'), 108, y + 60);

                    if (showVotes) {
                        ctx.textAlign = 'right';
                        ctx.fillStyle = p.text;
                        ctx.font = '700 30px monospace';
                        ctx.fillText(item.votes.toLocaleString('id-ID'), 972, y + 60);
                    }

                    ctx.textAlign = 'left';
                    ctx.fillStyle = p.text;
                    ctx.font = '700 24px Inter, sans-serif';
                    ctx.fillText(item.name, 195, y + 58, showVotes ? 630 : 770);

                    ctx.fillStyle = p.border;
                    ctx.beginPath();
                    ctx.roundRect(108, y + rowH - 52, 864, 12, 6);
                    ctx.fill();
                    ctx.fillStyle = p.accent;
                    ctx.beginPath();
                    ctx.roundRect(108, y + rowH - 52, Math.max(24, Math.round(864 * pct)), 12, 6);
                    ctx.fill();

                    y += rowH;
                });

                ctx.fillStyle = p.card;
                ctx.strokeStyle = p.border;
                ctx.lineWidth = 2;
                ctx.beginPath();
                ctx.roundRect(120, 1664, 840, 68, 34);
                ctx.fill();
                ctx.stroke();

                ctx.textAlign = 'center';
                ctx.fillStyle = p.text;
                ctx.font = '700 26px Inter, sans-serif';
                ctx.fillText('Dukung tim favoritmu di ' + (d.voteUrl || ''), 540, 1707, 790);

                if (appImg && appImg.width > 0 && appImg.height > 0) {
                    var targetH = 48;
                    var targetW = Math.min(280, Math.round((appImg.width / appImg.height) * targetH));
                    ctx.drawImage(appImg, Math.round((1080 - targetW) / 2), 1755, targetW, targetH);
                }

                var link = document.createElement('a');
                link.download = 'klasemen-vote-story.png';
                link.href = canvas.toDataURL('image/png');
                link.click();
            }
        </script>
    @endif
</div>
