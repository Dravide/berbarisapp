@php
    $dp1Role = $eventner->dpPosRole('dp1');
    $fotoPosNum = $eventner->dpPosNumberForRole('foto');
    $absenPosNum = $eventner->dpPosNumberForRole('absen');
@endphp

<div class="min-h-screen bg-surface pb-12">
    {{-- Header Pos DP --}}
    <div class="bg-slate-900 text-white py-5 border-b border-white/10">
        <div class="container-landing flex flex-wrap items-center justify-between gap-3">
            <div class="flex items-center gap-3 min-w-0">
                @if($eventner->logo_event)
                    <img src="{{ asset('storage/' . $eventner->logo_event) }}" alt="{{ $eventner->nama_event }}" class="h-11 w-11 rounded-xl object-cover border border-white/15 shrink-0">
                @else
                    <span class="flex h-11 w-11 items-center justify-center rounded-xl bg-white/10 text-secondary shrink-0">
                        <i class="ti {{ $activeRole === 'foto' ? 'ti-camera' : 'ti-user-check' }} text-xl"></i>
                    </span>
                @endif
                <div class="min-w-0">
                    <div class="flex items-center gap-2">
                        <span class="rounded-full px-2.5 py-0.5 text-[10px] font-extrabold uppercase tracking-wider {{ $activeRole === 'foto' ? 'bg-purple-500/30 text-purple-200 border border-purple-400/40' : 'bg-blue-500/30 text-blue-200 border border-blue-400/40' }}">
                            Pos {{ $posNumber }} &bull; {{ $posRoleLabel }}
                        </span>
                    </div>
                    <h1 class="font-display text-base sm:text-lg font-extrabold text-white m-0 truncate mt-0.5">
                        {{ $eventner->nama_event }}
                    </h1>
                </div>
            </div>

            <button type="button"
                    onclick="window.dpStartScanner()"
                    class="btn-secondary py-2 px-4 text-xs font-bold inline-flex items-center gap-1.5 cursor-pointer shrink-0">
                <i class="ti ti-qrcode"></i> Scan QR Peserta
            </button>
        </div>
    </div>

    <div class="container-landing pt-5">
        @if(session('success'))
            <div class="mb-4 rounded-xl bg-emerald-50 border border-emerald-200 px-4 py-3 text-xs font-bold text-emerald-800 flex items-center gap-2">
                <i class="ti ti-circle-check text-base"></i> {{ session('success') }}
            </div>
        @endif
        @if(session('error'))
            <div class="mb-4 rounded-xl bg-red-50 border border-red-200 px-4 py-3 text-xs font-bold text-red-700 flex items-center gap-2">
                <i class="ti ti-alert-circle text-base"></i> {{ session('error') }}
            </div>
        @endif

        {{-- QR Scanner Box (Hidden until Scan QR clicked) --}}
        <div id="dp-qr-wrap" class="hidden surface-card p-4 mb-5">
            <div class="flex items-center justify-between mb-2">
                <span class="text-xs font-bold text-deep-slate"><i class="ti ti-camera text-primary mr-1"></i> Arahkan kamera ke QR Kartu Peserta</span>
                <button type="button" onclick="window.dpStopScanner()" class="text-xs font-bold text-red-600 cursor-pointer">Tutup Kamera</button>
            </div>
            <div id="dp-qr-reader" class="w-full max-w-sm mx-auto rounded-xl overflow-hidden bg-black/5"></div>
        </div>

        {{-- Responsive Split Grid: 1 col HP, 2 cols Tablet/Desktop --}}
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-5 items-start">
            {{-- LEFT: Antrean Urutan Tampil --}}
            <div class="lg:col-span-5 surface-card overflow-hidden">
                <div class="p-4 border-b border-outline-variant/40 bg-surface-container-low space-y-2.5">
                    <select wire:model.live="selectedCategoryId" class="field-input w-full text-xs font-semibold" aria-label="Pilih kategori lomba">
                        <option value="">Semua Kategori</option>
                        @foreach($categories as $cat)
                            <option value="{{ $cat->id }}">{{ $cat->parent ? $cat->parent->name . ' - ' : '' }}{{ $cat->name }}</option>
                        @endforeach
                    </select>
                    <input type="text" wire:model.live.debounce.250ms="search" placeholder="Cari sekolah atau no. urut..." class="field-input w-full text-xs" aria-label="Cari sekolah atau nomor urut">
                </div>

                <div class="divide-y divide-outline-variant/30 max-h-[65vh] overflow-y-auto">
                    @forelse($queue as $item)
                        @php
                            $isSelected = (int) $activeRegistrationId === (int) $item->id;
                            $dp1Done = $dp1Role === 'absen' ? (bool) $item->dp2_at : (bool) $item->dp1_at;
                            $dp2Done = $dp1Role === 'absen' ? (bool) $item->dp1_at : (bool) $item->dp2_at;
                        @endphp
                        <button type="button"
                                wire:click="selectRegistration({{ $item->id }})"
                                class="w-full text-left px-4 py-3 flex items-center gap-3 transition cursor-pointer {{ $isSelected ? 'bg-primary/10' : 'hover:bg-surface-container-low' }}">
                            <span class="flex h-9 w-9 items-center justify-center rounded-lg font-mono text-xs font-extrabold shrink-0 {{ $isSelected ? 'bg-primary text-white' : 'bg-surface-container text-deep-slate' }}">
                                {{ $item->urutan_tampil ? str_pad($item->urutan_tampil, 2, '0', STR_PAD_LEFT) : '-' }}
                            </span>
                            <div class="flex-1 min-w-0">
                                <div class="text-xs sm:text-sm font-bold text-deep-slate truncate">{{ $item->display_name }}</div>
                                <div class="flex flex-wrap items-center gap-1.5 mt-0.5 text-[10.5px]">
                                    @if($dp1Done)
                                        <span class="rounded bg-purple-100 text-purple-800 px-1.5 py-0.5 font-bold">✓ DP 1</span>
                                    @else
                                        <span class="rounded bg-surface-container text-on-surface-variant px-1.5 py-0.5 font-semibold">Belum DP 1</span>
                                    @endif
                                    @if($dp2Done)
                                        <span class="rounded bg-emerald-100 text-emerald-800 px-1.5 py-0.5 font-bold">✓ DP 2</span>
                                    @endif
                                    <span class="text-on-surface-variant">{{ $item->participants->count() }} anggota</span>
                                </div>
                            </div>
                            <i class="ti ti-chevron-right text-on-surface-variant"></i>
                        </button>
                    @empty
                        <div class="p-8 text-center text-xs text-on-surface-variant">Tidak ada peserta di kategori ini.</div>
                    @endforelse
                </div>
            </div>

            {{-- RIGHT: Workspace Foto Pasukan atau Absen Siswa --}}
            <div class="lg:col-span-7">
                @if(!$activeReg)
                    <div class="surface-card p-10 text-center">
                        <i class="ti {{ $activeRole === 'foto' ? 'ti-camera' : 'ti-user-check' }} text-5xl text-on-surface-variant/30 block mb-3"></i>
                        <h2 class="font-display text-base font-bold text-deep-slate mb-1">Pilih Pasukan atau Scan QR</h2>
                        <p class="text-xs text-on-surface-variant m-0">
                            {{ $activeRole === 'foto' ? "Pilih sekolah dari antrean untuk mengambil foto dokumentasi di {$posNumber}." : "Pilih sekolah dari antrean untuk mencocokkan wajah dan absensi siswa di {$posNumber}." }}
                        </p>
                    </div>
                @elseif($activeRole === 'foto')
                    <div class="surface-card p-4 mb-3 flex flex-wrap items-center justify-between gap-2">
                        <div class="text-xs font-semibold text-on-surface-variant">
                            <i class="ti ti-bell-ringing me-1 text-primary" aria-hidden="true"></i>
                            Panggil pasukan ini ke {{ $posNumber }}
                        </div>
                        <div class="flex items-center gap-2">
                            @if($callStatus === 'ok')
                                <span class="text-[11px] font-bold text-emerald-700">Terkirim ke {{ $callSent }} perangkat</span>
                            @elseif($callStatus === 'none')
                                <span class="text-[11px] font-bold text-amber-700">Tidak ada perangkat terdaftar</span>
                            @endif
                            <button type="button" wire:click="callSquad" class="rounded-lg bg-primary text-white px-3.5 py-1.5 text-xs font-bold cursor-pointer">
                                <i class="ti ti-send me-1" aria-hidden="true"></i> Panggil
                            </button>
                        </div>
                    </div>
                    {{-- ==================== WORKSPACE: FOTO PASUKAN ==================== --}}
                    <div class="surface-card p-5 space-y-4"
                         x-data="{
                             stream: null,
                             cameraOpen: false,
                             camError: '',
                             preview: null,
                             async openCam() {
                                 this.camError = '';
                                 if (!navigator.mediaDevices || !navigator.mediaDevices.getUserMedia) {
                                     this.camError = 'Browser tidak mendukung kamera langsung. Gunakan tombol Unggah / Kamera HP.';
                                     return;
                                 }
                                 try {
                                     this.stream = await navigator.mediaDevices.getUserMedia({ video: { facingMode: 'environment', width: { ideal: 1280 }, height: { ideal: 960 } }, audio: false });
                                     this.cameraOpen = true;
                                     this.$nextTick(() => { if (this.$refs.dp1Video) this.$refs.dp1Video.srcObject = this.stream; });
                                 } catch (e) {
                                     this.camError = 'Izin kamera ditolak. Gunakan tombol Unggah / Kamera HP.';
                                 }
                             },
                             stopCam() {
                                 if (this.stream) {
                                     this.stream.getTracks().forEach(t => t.stop());
                                     this.stream = null;
                                 }
                                 this.cameraOpen = false;
                             },
                             snap() {
                                 const v = this.$refs.dp1Video;
                                 if (!v || !v.videoWidth) return;
                                 const maxW = 1024;
                                 const scale = Math.min(1, maxW / v.videoWidth);
                                 const c = document.createElement('canvas');
                                 c.width = Math.round(v.videoWidth * scale);
                                 c.height = Math.round(v.videoHeight * scale);
                                 c.getContext('2d').drawImage(v, 0, 0, c.width, c.height);
                                 const uri = c.toDataURL('image/jpeg', 0.82);
                                 this.preview = uri;
                                 $wire.dp1PhotoData = uri;
                                 this.stopCam();
                             },
                             pickFile(e) {
                                 const file = e.target.files?.[0];
                                 if (!file) return;
                                 const img = new Image();
                                 const reader = new FileReader();
                                 reader.onload = (ev) => {
                                     img.onload = () => {
                                         const maxW = 1024;
                                         const scale = Math.min(1, maxW / img.width);
                                         const c = document.createElement('canvas');
                                         c.width = Math.round(img.width * scale);
                                         c.height = Math.round(img.height * scale);
                                         c.getContext('2d').drawImage(img, 0, 0, c.width, c.height);
                                         const uri = c.toDataURL('image/jpeg', 0.82);
                                         this.preview = uri;
                                         $wire.dp1PhotoData = uri;
                                     };
                                     img.src = ev.target.result;
                                 };
                                 reader.readAsDataURL(file);
                             }
                         }">
                        <div class="flex items-start justify-between gap-3 pb-3 border-b border-outline-variant/40">
                            <div>
                                <div class="flex flex-wrap items-center gap-2 mb-1">
                                    <span class="text-[11px] font-bold uppercase tracking-wider text-primary">
                                        {{ $activeReg->urutan_tampil ? 'Urutan #' . str_pad($activeReg->urutan_tampil, 2, '0', STR_PAD_LEFT) . ' · ' : '' }}{{ $activeReg->competitionCategory?->full_name }}
                                    </span>
                                    @if($pos === 'dp2' && $activeReg->dp2_at)
                                        <span class="rounded-full bg-emerald-100 text-emerald-800 px-2 py-0.5 text-[10px] font-bold">✓ Lolos DP 1 (Absen)</span>
                                    @endif
                                </div>
                                <h2 class="font-display text-lg font-extrabold text-deep-slate m-0">{{ $activeReg->display_name }}</h2>
                            </div>
                            @if($activeReg->dp1_at)
                                <span class="rounded-full bg-emerald-50 text-emerald-700 border border-emerald-200 px-3 py-1 text-[11px] font-bold shrink-0">
                                    ✓ Tersimpan ({{ $activeReg->dp1_at->format('H:i') }})
                                </span>
                            @endif
                        </div>

                        <div x-show="camError" x-text="camError" class="text-xs font-semibold text-red-600"></div>

                        {{-- Camera Preview --}}
                        <div x-show="cameraOpen" class="space-y-3">
                            <video x-ref="dp1Video" autoplay playsinline muted class="w-full rounded-xl bg-black border border-outline-variant/60"></video>
                            <div class="flex gap-2">
                                <button type="button" x-on:click="snap()" class="btn-primary flex-1 py-2.5 text-xs font-bold cursor-pointer">
                                    <i class="ti ti-camera-check"></i> Potret Sekarang
                                </button>
                                <button type="button" x-on:click="stopCam()" class="btn-ghost py-2.5 px-4 text-xs font-semibold cursor-pointer">Batal</button>
                            </div>
                        </div>

                        {{-- Photo Preview (New or Saved) --}}
                        <div x-show="!cameraOpen">
                            <template x-if="preview">
                                <div class="mb-3">
                                    <img :src="preview" alt="Preview {{ $posNumber }}" class="w-full max-h-80 object-cover rounded-xl border border-primary/40">
                                </div>
                            </template>
                            @if($activeReg->dp1_photo_path)
                                <div x-show="!preview" class="mb-3">
                                    <img src="{{ asset('storage/' . $activeReg->dp1_photo_path) }}"
                                         wire:click="openZoom('{{ asset('storage/' . $activeReg->dp1_photo_path) }}', 'Foto {{ $posNumber }} - {{ addslashes($activeReg->display_name) }}')"
                                         alt="Foto {{ $posNumber }}"
                                         class="w-full max-h-80 object-cover rounded-xl border border-outline-variant/60 cursor-pointer">
                                </div>
                            @endif

                            <div class="flex flex-wrap gap-2">
                                <button type="button" x-on:click="openCam()" class="btn-secondary py-2.5 px-4 text-xs font-bold inline-flex items-center gap-1.5 cursor-pointer">
                                    <i class="ti ti-camera"></i> Buka Kamera
                                </button>
                                <label class="btn-ghost py-2.5 px-4 text-xs font-semibold inline-flex items-center gap-1.5 cursor-pointer">
                                    <i class="ti ti-photo-up"></i> Unggah / Kamera HP
                                    <input type="file" accept="image/*" capture="environment" x-on:change="pickFile($event)" class="hidden">
                                </label>
                            </div>
                        </div>

                        <div>
                            <label for="dpFotoNotes" class="text-xs font-bold text-deep-slate block mb-1">Catatan Petugas {{ $posNumber }} (Opsional)</label>
                            <input type="text" id="dpFotoNotes" wire:model="dp1Notes" placeholder="Contoh: Pasukan lengkap, atribut rapi" class="field-input w-full text-xs">
                        </div>

                        <button type="button" wire:click="saveDp1" wire:loading.attr="disabled" class="btn-primary w-full py-3 text-sm font-bold cursor-pointer">
                            <span wire:loading.remove wire:target="saveDp1">
                                <i class="ti ti-check mr-1"></i>
                                {{ $pos === 'dp1' ? 'Simpan Foto DP 1 & Kirim ke DP 2' : 'Simpan Foto DP 2 & Siap Masuk Lapangan' }}
                            </span>
                            <span wire:loading wire:target="saveDp1">Menyimpan...</span>
                        </button>
                    </div>
                @else
                    <div class="surface-card p-4 mb-3 flex flex-wrap items-center justify-between gap-2">
                        <div class="text-xs font-semibold text-on-surface-variant">
                            <i class="ti ti-bell-ringing me-1 text-primary" aria-hidden="true"></i>
                            Panggil pasukan ini ke {{ $posNumber }}
                        </div>
                        <div class="flex items-center gap-2">
                            @if($callStatus === 'ok')
                                <span class="text-[11px] font-bold text-emerald-700">Terkirim ke {{ $callSent }} perangkat</span>
                            @elseif($callStatus === 'none')
                                <span class="text-[11px] font-bold text-amber-700">Tidak ada perangkat terdaftar</span>
                            @endif
                            <button type="button" wire:click="callSquad" class="rounded-lg bg-primary text-white px-3.5 py-1.5 text-xs font-bold cursor-pointer">
                                <i class="ti ti-send me-1" aria-hidden="true"></i> Panggil
                            </button>
                        </div>
                    </div>
                    {{-- ==================== WORKSPACE: ABSEN FOTO SISWA ==================== --}}
                    @php
                        $hadirCount = collect($memberStatuses)->filter(fn ($s) => $s === 'hadir')->count() + ($dp2DantonStatus === 'hadir' ? 1 : 0);
                        $cadanganCount = collect($memberStatuses)->filter(fn ($s) => $s === 'cadangan')->count();
                        $totalPerson = $activeReg->participants->count() + 1;
                    @endphp
                    <div class="surface-card p-5 space-y-4">
                        <div class="flex flex-wrap items-start justify-between gap-3 pb-3 border-b border-outline-variant/40">
                            <div>
                                <div class="flex flex-wrap items-center gap-2 mb-1">
                                    <span class="text-[11px] font-bold uppercase tracking-wider text-primary">
                                        {{ $activeReg->urutan_tampil ? 'Urutan #' . str_pad($activeReg->urutan_tampil, 2, '0', STR_PAD_LEFT) . ' · ' : '' }}{{ $activeReg->competitionCategory?->full_name }}
                                    </span>
                                    @if($pos === 'dp2' && $activeReg->dp1_at)
                                        <span class="rounded-full bg-purple-100 text-purple-800 px-2 py-0.5 text-[10px] font-bold">✓ Lolos DP 1 (Foto)</span>
                                    @endif
                                </div>
                                <h2 class="font-display text-lg font-extrabold text-deep-slate m-0">{{ $activeReg->display_name }}</h2>
                            </div>

                            <div class="flex flex-wrap items-center gap-2">
                                <button type="button" wire:click="markAllPresent" class="btn-secondary py-2 px-3.5 text-xs font-bold cursor-pointer">
                                    <i class="ti ti-checks"></i> Tandai Semua Hadir
                                </button>
                                <button type="button"
                                        wire:click="resetDp2"
                                        wire:confirm="Reset seluruh kehadiran {{ $posNumber }} untuk pasukan {{ addslashes($activeReg->display_name) }}?"
                                        class="rounded-xl border border-red-200 bg-red-50/70 hover:bg-red-100 text-red-700 py-2 px-3.5 text-xs font-bold cursor-pointer inline-flex items-center gap-1.5 transition-colors">
                                    <i class="ti ti-rotate-clockwise"></i> Reset Kehadiran
                                </button>
                            </div>
                        </div>

                        {{-- Ringkasan Kehadiran + Thumbnail Foto Pasukan (jika sudah difoto) --}}
                        <div class="flex flex-wrap items-center justify-between gap-3 rounded-xl bg-surface-container-low border border-outline-variant/50 p-3">
                            <div>
                                <div class="text-[11px] font-semibold text-on-surface-variant">Kehadiran Terverifikasi</div>
                                <div class="text-lg font-extrabold text-emerald-600">
                                    {{ $hadirCount }} / {{ $totalPerson }}
                                    @if($cadanganCount > 0)
                                        <span class="text-xs font-semibold text-amber-600">({{ $cadanganCount }} Cadangan)</span>
                                    @endif
                                </div>
                            </div>
                            @if($activeReg->dp1_photo_path)
                                <button type="button"
                                        wire:click="openZoom('{{ asset('storage/' . $activeReg->dp1_photo_path) }}', 'Foto {{ $fotoPosNum }} - {{ addslashes($activeReg->display_name) }}')"
                                        class="inline-flex items-center gap-2 rounded-lg bg-white border border-outline-variant/60 px-2.5 py-1.5 text-xs font-bold text-deep-slate cursor-pointer">
                                    <img src="{{ asset('storage/' . $activeReg->dp1_photo_path) }}" class="h-8 w-8 rounded object-cover" alt="">
                                    <span>Lihat Foto {{ $fotoPosNum }}</span>
                                </button>
                            @endif
                        </div>

                        {{-- Danton --}}
                        <div>
                            <div class="text-[11px] font-bold uppercase tracking-wider text-on-surface-variant mb-2">Danton (Ketuk foto untuk perbesar)</div>
                            <div class="flex items-center gap-3 rounded-xl border border-primary/30 bg-primary/5 p-3">
                                @if($activeReg->danton_foto)
                                    <img src="{{ asset('storage/' . $activeReg->danton_foto) }}"
                                         wire:click="openZoom('{{ asset('storage/' . $activeReg->danton_foto) }}', 'Danton - {{ addslashes($activeReg->danton_nama ?? $activeReg->display_name) }}')"
                                         class="h-12 w-12 rounded-xl object-cover border border-primary/40 shrink-0 cursor-pointer" alt="Danton">
                                @else
                                    <span class="flex h-12 w-12 items-center justify-center rounded-xl bg-white border border-outline-variant/60 text-on-surface-variant shrink-0">
                                        <i class="ti ti-user text-xl"></i>
                                    </span>
                                @endif
                                <div class="flex-1 min-w-0">
                                    <div class="text-sm font-extrabold text-deep-slate truncate">{{ $activeReg->danton_nama ?: 'Danton' }}</div>
                                    @if($activeReg->danton_nisn)<div class="text-[11px] text-on-surface-variant font-mono">NISN: {{ $activeReg->danton_nisn }}</div>@endif
                                </div>
                                <div class="flex gap-1.5 shrink-0">
                                    <button type="button" wire:click="setDantonStatus('hadir')" class="rounded-lg px-2.5 py-1.5 text-[11px] font-bold border cursor-pointer {{ $dp2DantonStatus === 'hadir' ? 'bg-emerald-600 text-white border-emerald-600' : 'bg-white text-on-surface-variant border-outline-variant' }}">Hadir</button>
                                    <button type="button" wire:click="setDantonStatus('absen')" class="rounded-lg px-2.5 py-1.5 text-[11px] font-bold border cursor-pointer {{ $dp2DantonStatus === 'absen' ? 'bg-red-600 text-white border-red-600' : 'bg-white text-on-surface-variant border-outline-variant' }}">Absen</button>
                                </div>
                            </div>
                        </div>

                        {{-- Anggota Pasukan (1 col HP, 2 cols Tablet) --}}
                        <div>
                            <div class="text-[11px] font-bold uppercase tracking-wider text-on-surface-variant mb-2">Anggota Pasukan ({{ $activeReg->participants->count() }})</div>
                            <div class="grid grid-cols-1 sm:grid-cols-2 gap-2.5">
                                @foreach($activeReg->participants as $idx => $p)
                                    @php $st = $memberStatuses[$p->id] ?? 'hadir'; @endphp
                                    <div wire:key="dp2-m-{{ $p->id }}" class="flex items-center gap-2.5 rounded-xl border border-outline-variant/60 bg-surface-container-lowest p-2.5">
                                        @if($p->foto)
                                            <img src="{{ asset('storage/' . $p->foto) }}"
                                                 wire:click="openZoom('{{ asset('storage/' . $p->foto) }}', '{{ addslashes($p->nama) }}')"
                                                 class="h-12 w-12 rounded-xl object-cover border border-outline-variant/60 shrink-0 cursor-pointer" alt="{{ $p->nama }}">
                                        @else
                                            <span class="flex h-12 w-12 items-center justify-center rounded-xl bg-surface-container text-on-surface-variant shrink-0">
                                                <i class="ti ti-user text-lg"></i>
                                            </span>
                                        @endif
                                        <div class="flex-1 min-w-0">
                                            <div class="text-xs font-bold text-deep-slate truncate">{{ $idx + 1 }}. {{ $p->nama }}</div>
                                            @if($p->nisn)<div class="text-[10px] text-on-surface-variant font-mono truncate">{{ $p->nisn }}</div>@endif
                                            <div class="flex gap-1 mt-1.5">
                                                <button type="button" wire:click="setMemberStatus({{ $p->id }}, 'hadir')" class="rounded px-2 py-0.5 text-[10px] font-bold border cursor-pointer {{ $st === 'hadir' ? 'bg-emerald-600 text-white border-emerald-600' : 'bg-surface-container-low text-on-surface-variant border-outline-variant/60' }}">Hadir</button>
                                                <button type="button" wire:click="setMemberStatus({{ $p->id }}, 'cadangan')" class="rounded px-2 py-0.5 text-[10px] font-bold border cursor-pointer {{ $st === 'cadangan' ? 'bg-amber-500 text-white border-amber-500' : 'bg-surface-container-low text-on-surface-variant border-outline-variant/60' }}">Cad</button>
                                                <button type="button" wire:click="setMemberStatus({{ $p->id }}, 'absen')" class="rounded px-2 py-0.5 text-[10px] font-bold border cursor-pointer {{ $st === 'absen' ? 'bg-red-600 text-white border-red-600' : 'bg-surface-container-low text-on-surface-variant border-outline-variant/60' }}">Abs</button>
                                            </div>
                                        </div>
                                    </div>
                                @endforeach
                            </div>
                        </div>

                        <div>
                            <label for="dpAbsenNotes" class="text-xs font-bold text-deep-slate block mb-1">Catatan Petugas {{ $posNumber }} (Opsional)</label>
                            <textarea id="dpAbsenNotes" wire:model="dp2Notes" rows="2" placeholder="Contoh: Anggota no. 2 diganti cadangan, atribut lengkap..." class="field-input w-full text-xs resize-none"></textarea>
                        </div>

                        <button type="button" wire:click="saveDp2" wire:loading.attr="disabled" class="btn-primary w-full py-3 text-sm font-bold cursor-pointer">
                            <span wire:loading.remove wire:target="saveDp2">
                                <i class="ti ti-circle-check mr-1"></i>
                                {{ $pos === 'dp1' ? 'Simpan Absen DP 1 & Kirim ke DP 2' : 'Selesai Absen DP 2 & Siap Masuk Lapangan' }}
                            </span>
                            <span wire:loading wire:target="saveDp2">Menyimpan...</span>
                        </button>
                    </div>
                @endif
            </div>
        </div>
    </div>

    {{-- Zoom Photo Modal --}}
    @if($zoomPhotoUrl)
        <div class="fixed inset-0 z-50 flex items-center justify-center bg-black/80 p-4" wire:click="closeZoom">
            <div class="max-w-lg w-full rounded-2xl bg-white overflow-hidden shadow-2xl" wire:click.stop>
                <div class="flex items-center justify-between px-4 py-3 border-b border-outline-variant/40">
                    <strong class="text-sm text-deep-slate truncate">{{ $zoomPhotoTitle }}</strong>
                    <button type="button" wire:click="closeZoom" class="p-1 text-on-surface-variant cursor-pointer" aria-label="Tutup pratinjau"><i class="ti ti-x text-lg"></i></button>
                </div>
                <div class="p-3 bg-black/5 flex justify-center">
                    <img src="{{ $zoomPhotoUrl }}" alt="{{ $zoomPhotoTitle }}" class="max-h-[70vh] rounded-xl object-contain">
                </div>
            </div>
        </div>
    @endif

    <script src="https://unpkg.com/html5-qrcode"></script>
    <script>
        (() => {
            let dpScanner = null;
            window.dpStartScanner = function () {
                const wrap = document.getElementById('dp-qr-wrap');
                if (!wrap || typeof Html5Qrcode === 'undefined') return;
                wrap.classList.remove('hidden');
                dpScanner = new Html5Qrcode('dp-qr-reader');
                let lock = false;
                dpScanner.start(
                    { facingMode: 'environment' },
                    { fps: 10, qrbox: { width: 220, height: 220 } },
                    (text) => {
                        if (lock) return;
                        lock = true;
                        @this.call('lookupQr', text);
                        window.dpStopScanner();
                        setTimeout(() => { lock = false; }, 1500);
                    },
                    () => {}
                ).catch(() => {});
            };
            window.dpStopScanner = function () {
                const wrap = document.getElementById('dp-qr-wrap');
                if (wrap) wrap.classList.add('hidden');
                if (dpScanner && dpScanner.isScanning) {
                    dpScanner.stop().catch(() => {});
                }
            };
        })();
    </script>
</div>
