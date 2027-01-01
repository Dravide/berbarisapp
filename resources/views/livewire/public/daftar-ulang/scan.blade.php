<div class="min-h-screen bg-surface py-6 md:py-10">
    <div class="container-landing">
        <div class="max-w-3xl mx-auto">
            {{-- Header --}}
            <div class="surface-card p-5 mb-5 flex items-center justify-between gap-4">
                <div class="flex items-center gap-3 min-w-0">
                    @if($eventner->logo_event)
                        <img src="{{ asset('storage/' . $eventner->logo_event) }}" alt="{{ $eventner->nama_event }}" class="h-11 w-11 rounded-xl object-cover border border-outline-variant/60 shrink-0">
                    @else
                        <span class="flex h-11 w-11 items-center justify-center rounded-xl bg-primary/10 text-primary shrink-0">
                            <i class="ti ti-qrcode text-xl"></i>
                        </span>
                    @endif
                    <div class="min-w-0">
                        <span class="text-[11px] font-bold uppercase tracking-wider text-primary block">Meja Daftar Ulang</span>
                        <h1 class="font-display text-lg font-extrabold text-deep-slate m-0 truncate">{{ $eventner->nama_event }}</h1>
                    </div>
                </div>
                <span class="shrink-0 rounded-full bg-emerald-50 text-emerald-700 border border-emerald-200 px-3 py-1 text-[11px] font-bold">
                    <i class="ti ti-shield-check"></i> Akses Petugas
                </span>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
                {{-- Kamera + Input Manual --}}
                <div class="surface-card p-5">
                    <h2 class="font-display text-sm font-bold text-deep-slate mb-3 flex items-center gap-2">
                        <i class="ti ti-camera text-primary"></i> Scanner QR Peserta
                    </h2>
                    <div id="qr-reader" class="w-full rounded-xl overflow-hidden bg-black/5 border border-outline-variant/60" style="min-height: 260px;"></div>

                    <div class="mt-4">
                        <label class="text-[11px] font-bold uppercase tracking-wider text-on-surface-variant block mb-1.5">Atau Ketik Kode Token</label>
                        <div class="flex gap-2">
                            <input type="text"
                                   wire:model="manualCode"
                                   wire:keydown.enter="lookup()"
                                   placeholder="Contoh: K7B2M9XQ"
                                   class="field-input flex-1 min-w-0 uppercase font-mono">
                            <button type="button" wire:click="lookup()" class="btn-secondary px-4 py-2 text-xs font-bold shrink-0 cursor-pointer">
                                Cari
                            </button>
                        </div>
                    </div>
                </div>

                {{-- Kartu Hasil --}}
                <div class="surface-card p-5 flex flex-col">
                    <h2 class="font-display text-sm font-bold text-deep-slate mb-3 flex items-center gap-2">
                        <i class="ti ti-user-check text-primary"></i> Hasil Scan
                    </h2>

                    @if(!$result)
                        <div class="flex-1 flex flex-col items-center justify-center text-center py-10 text-on-surface-variant">
                            <i class="ti ti-qrcode text-4xl opacity-40 mb-2"></i>
                            <p class="text-xs font-medium m-0">Arahkan kamera ke QR Kartu Peserta di HP/cetak.</p>
                        </div>
                    @elseif($result['kind'] === 'not_found')
                        <div class="rounded-xl bg-red-50 border border-red-200 p-4 text-center">
                            <i class="ti ti-alert-circle text-3xl text-red-600 block mb-1"></i>
                            <div class="text-sm font-bold text-red-700">Kode Tidak Dikenal</div>
                            <p class="text-xs text-red-600 mt-1 mb-0">Token <strong class="font-mono">{{ $result['code'] }}</strong> tidak ditemukan.</p>
                        </div>
                    @elseif($result['kind'] === 'wrong_event')
                        <div class="rounded-xl bg-amber-50 border border-amber-200 p-4 text-center">
                            <i class="ti ti-alert-triangle text-3xl text-amber-600 block mb-1"></i>
                            <div class="text-sm font-bold text-amber-800">Bukan Peserta Event Ini</div>
                            <p class="text-xs text-amber-700 mt-1 mb-0">Kartu <strong class="font-mono">{{ $result['code'] }}</strong> terdaftar di event lain.</p>
                        </div>
                    @else
                        @php $reg = $result['registration']; @endphp
                        <div class="rounded-xl border p-4 {{ $result['kind'] === 'already' ? 'border-amber-200 bg-amber-50/40' : 'border-emerald-200 bg-emerald-50/40' }}">
                            <div class="flex items-start gap-3">
                                @if($reg->logo_sekolah)
                                    <img src="{{ asset('storage/' . $reg->logo_sekolah) }}" class="h-12 w-12 rounded-xl object-cover border border-outline-variant/60 shrink-0" alt="">
                                @else
                                    <div class="h-12 w-12 rounded-xl bg-surface-container flex items-center justify-center border border-outline-variant/60 shrink-0">
                                        <i class="ti ti-school text-xl text-on-surface-variant"></i>
                                    </div>
                                @endif
                                <div class="min-w-0 flex-1">
                                    <div class="text-sm font-extrabold text-deep-slate leading-tight">
                                        {{ $reg->nama_sekolah }}{{ $reg->label_pasukan ? ' — ' . $reg->label_pasukan : '' }}
                                    </div>
                                    <div class="text-xs font-medium text-on-surface-variant mt-0.5">
                                        {{ $reg->competitionCategory?->parent?->name }}{{ $reg->competitionCategory?->parent ? ' — ' : '' }}{{ $reg->competitionCategory?->name }}
                                    </div>
                                    <div class="text-[11px] text-on-surface-variant mt-0.5">
                                        Pelatih: {{ $reg->nama_pelatih ?: '-' }}
                                    </div>
                                </div>
                            </div>

                            @if($result['kind'] === 'ready')
                                <div class="mt-3 rounded-lg bg-emerald-100/80 text-emerald-800 px-3 py-2 text-xs font-semibold">
                                    <i class="ti ti-user-check me-1"></i> Siap ditandai hadir.
                                </div>
                                <div class="mt-3 flex flex-wrap items-center gap-2">
                                    @if($callStatus === 'ok')
                                        <span class="text-[11px] font-bold text-emerald-700">Panggilan terkirim ke {{ $callSent }} perangkat</span>
                                    @elseif($callStatus === 'none')
                                        <span class="text-[11px] font-bold text-amber-700">Tidak ada perangkat terdaftar</span>
                                    @endif
                                    <button type="button" wire:click="panggilDaftarUlang({{ $reg->id }})" class="inline-flex items-center gap-1 rounded-lg border border-primary/40 text-primary px-3 py-1.5 text-xs font-bold cursor-pointer">
                                        <i class="ti ti-bell-ringing" aria-hidden="true"></i> Panggil
                                    </button>
                                </div>
                                <button type="button" wire:click="tandaiHadir({{ $reg->id }})" class="btn-primary w-full mt-3 py-2.5 text-xs font-bold cursor-pointer">
                                    <i class="ti ti-check me-1"></i> Tandai Hadir
                                </button>
                            @elseif($result['kind'] === 'success')
                                <div class="mt-3 rounded-lg bg-emerald-100 text-emerald-800 px-3 py-2 text-xs font-bold">
                                    <i class="ti ti-circle-check me-1"></i> Berhasil! Hadir pukul {{ $reg->daftar_ulang_at?->translatedFormat('H:i') }} WIB.
                                </div>
                                <button type="button" wire:click="batalkan({{ $reg->id }})" wire:confirm="Batalkan kehadiran {{ $reg->nama_sekolah }}?" class="btn-ghost w-full mt-3 py-2 text-xs font-semibold cursor-pointer">
                                    <i class="ti ti-rotate me-1"></i> Batalkan Kehadiran
                                </button>
                            @elseif($result['kind'] === 'already')
                                <div class="mt-3 rounded-lg bg-amber-100 text-amber-800 px-3 py-2 text-xs font-bold">
                                    <i class="ti ti-info-circle me-1"></i> Sudah daftar ulang pukul {{ $reg->daftar_ulang_at?->translatedFormat('H:i') }} WIB.
                                </div>
                                <button type="button" wire:click="batalkan({{ $reg->id }})" wire:confirm="Batalkan kehadiran {{ $reg->nama_sekolah }}?" class="btn-ghost w-full mt-3 py-2 text-xs font-semibold cursor-pointer">
                                    <i class="ti ti-rotate me-1"></i> Batalkan Kehadiran
                                </button>
                            @endif
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>

    <script src="https://unpkg.com/html5-qrcode"></script>
    <script>
        document.addEventListener('DOMContentLoaded', () => {
            const target = 'qr-reader';
            const el = document.getElementById(target);
            if (!el || typeof Html5Qrcode === 'undefined') return;

            const scanner = new Html5Qrcode(target);
            let cooldown = false;

            scanner.start(
                { facingMode: 'environment' },
                { fps: 10, qrbox: { width: 220, height: 220 } },
                (decodedText) => {
                    if (cooldown) return;
                    cooldown = true;
                    @this.call('lookup', decodedText);
                    setTimeout(() => { cooldown = false; }, 1800);
                },
                () => {}
            ).catch(() => {
                el.innerHTML = '<div class="p-4 text-center text-xs text-on-surface-variant">Kamera tidak tersedia. Gunakan input kode token di bawah.</div>';
            });
        });
    </script>
</div>
