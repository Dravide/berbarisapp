<div class="min-h-screen bg-surface" x-data="{ showMobileForm: false }">

    <div class="relative overflow-hidden arena-subhero text-white py-10 md:py-16">
        <div class="container-landing relative z-10 flex flex-col items-center text-center arena-enter">
            <span class="inline-flex items-center gap-1.5 rounded-full bg-white/15 px-3.5 py-1 text-xs font-bold uppercase tracking-wider text-white backdrop-blur-md border border-white/10 mb-3">
                <i class="ti ti-heart-filled text-emerald-400"></i>
                Voting Digital
            </span>
            <h1 class="font-display text-2xl font-extrabold tracking-tight text-white sm:text-3xl md:text-4xl max-w-4xl leading-tight">
                Dukung Tim Jagoan Anda!
            </h1>
            <p class="mt-2.5 text-xs font-medium text-white md:text-sm max-w-xl">
                Setiap vote sangat berarti untuk menentukan juara terfavorit di event <strong class="font-semibold text-white">{{ $eventner->nama_event }}</strong>.
            </p>

            {{-- Countdown Timer Voting --}}
            @if($eventner->vote_active && $eventner->vote_start && \Carbon\Carbon::parse($eventner->vote_start)->isFuture())
                <div class="mt-5 w-full max-w-md mx-auto"
                     x-data="{
                        target: new Date('{{ \Carbon\Carbon::parse($eventner->vote_start)->toIso8601String() }}').getTime(),
                        days: '00', hours: '00', minutes: '00', seconds: '00',
                        refreshed: false,
                        init() {
                            this.update();
                            setInterval(() => this.update(), 1000);
                        },
                        update() {
                            const diff = this.target - Date.now();
                            if (diff <= 0) {
                                this.days = '00'; this.hours = '00'; this.minutes = '00'; this.seconds = '00';
                                if (!this.refreshed) {
                                    this.refreshed = true;
                                    $wire.$refresh();
                                }
                                return;
                            }
                            this.days = String(Math.floor(diff / 86400000)).padStart(2, '0');
                            this.hours = String(Math.floor((diff % 86400000) / 3600000)).padStart(2, '0');
                            this.minutes = String(Math.floor((diff % 3600000) / 60000)).padStart(2, '0');
                            this.seconds = String(Math.floor((diff % 60000) / 1000)).padStart(2, '0');
                        }
                     }">
                    <span class="mb-2.5 block text-center text-[11px] font-semibold uppercase tracking-wider text-white/80">
                        <i class="ti ti-clock-play me-1"></i> Voting Dimulai Dalam
                    </span>
                    <div class="grid grid-cols-4 gap-2 sm:gap-3 max-w-[280px] sm:max-w-[320px] mx-auto">
                        <div class="flex flex-col bg-white/15 backdrop-blur-md border border-white/20 rounded-xl p-2 sm:p-2.5 items-center justify-center">
                            <span class="font-display text-lg sm:text-2xl font-extrabold text-white leading-tight" x-text="days">00</span>
                            <span class="text-[9px] sm:text-[10px] text-white/80 uppercase font-semibold tracking-wider mt-0.5">Hari</span>
                        </div>
                        <div class="flex flex-col bg-white/15 backdrop-blur-md border border-white/20 rounded-xl p-2 sm:p-2.5 items-center justify-center">
                            <span class="font-display text-lg sm:text-2xl font-extrabold text-white leading-tight" x-text="hours">00</span>
                            <span class="text-[9px] sm:text-[10px] text-white/80 uppercase font-semibold tracking-wider mt-0.5">Jam</span>
                        </div>
                        <div class="flex flex-col bg-white/15 backdrop-blur-md border border-white/20 rounded-xl p-2 sm:p-2.5 items-center justify-center">
                            <span class="font-display text-lg sm:text-2xl font-extrabold text-white leading-tight" x-text="minutes">00</span>
                            <span class="text-[9px] sm:text-[10px] text-white/80 uppercase font-semibold tracking-wider mt-0.5">Menit</span>
                        </div>
                        <div class="flex flex-col bg-white/15 backdrop-blur-md border border-white/20 rounded-xl p-2 sm:p-2.5 items-center justify-center">
                            <span class="font-display text-lg sm:text-2xl font-extrabold text-white leading-tight" x-text="seconds">00</span>
                            <span class="text-[9px] sm:text-[10px] text-white/80 uppercase font-semibold tracking-wider mt-0.5">Detik</span>
                        </div>
                    </div>
                    <p class="mt-2 text-[11px] text-white/70">
                        Mulai: {{ \Carbon\Carbon::parse($eventner->vote_start)->translatedFormat('l, d F Y · H:i') }} WIB
                    </p>
                </div>
            @elseif($eventner->vote_active && $eventner->vote_end && \Carbon\Carbon::parse($eventner->vote_end)->isFuture())
                <div class="mt-5 w-full max-w-md mx-auto"
                     x-data="{
                        target: new Date('{{ \Carbon\Carbon::parse($eventner->vote_end)->toIso8601String() }}').getTime(),
                        days: '00', hours: '00', minutes: '00', seconds: '00',
                        refreshed: false,
                        init() {
                            this.update();
                            setInterval(() => this.update(), 1000);
                        },
                        update() {
                            const diff = this.target - Date.now();
                            if (diff <= 0) {
                                this.days = '00'; this.hours = '00'; this.minutes = '00'; this.seconds = '00';
                                if (!this.refreshed) {
                                    this.refreshed = true;
                                    $wire.$refresh();
                                }
                                return;
                            }
                            this.days = String(Math.floor(diff / 86400000)).padStart(2, '0');
                            this.hours = String(Math.floor((diff % 86400000) / 3600000)).padStart(2, '0');
                            this.minutes = String(Math.floor((diff % 3600000) / 60000)).padStart(2, '0');
                            this.seconds = String(Math.floor((diff % 60000) / 1000)).padStart(2, '0');
                        }
                     }">
                    <span class="mb-2.5 block text-center text-[11px] font-semibold uppercase tracking-wider text-white/80">
                        <i class="ti ti-clock-hour-4 me-1"></i> Voting Berakhir Dalam
                    </span>
                    <div class="grid grid-cols-4 gap-2 sm:gap-3 max-w-[280px] sm:max-w-[320px] mx-auto">
                        <div class="flex flex-col bg-white/15 backdrop-blur-md border border-white/20 rounded-xl p-2 sm:p-2.5 items-center justify-center">
                            <span class="font-display text-lg sm:text-2xl font-extrabold text-white leading-tight" x-text="days">00</span>
                            <span class="text-[9px] sm:text-[10px] text-white/80 uppercase font-semibold tracking-wider mt-0.5">Hari</span>
                        </div>
                        <div class="flex flex-col bg-white/15 backdrop-blur-md border border-white/20 rounded-xl p-2 sm:p-2.5 items-center justify-center">
                            <span class="font-display text-lg sm:text-2xl font-extrabold text-white leading-tight" x-text="hours">00</span>
                            <span class="text-[9px] sm:text-[10px] text-white/80 uppercase font-semibold tracking-wider mt-0.5">Jam</span>
                        </div>
                        <div class="flex flex-col bg-white/15 backdrop-blur-md border border-white/20 rounded-xl p-2 sm:p-2.5 items-center justify-center">
                            <span class="font-display text-lg sm:text-2xl font-extrabold text-white leading-tight" x-text="minutes">00</span>
                            <span class="text-[9px] sm:text-[10px] text-white/80 uppercase font-semibold tracking-wider mt-0.5">Menit</span>
                        </div>
                        <div class="flex flex-col bg-white/15 backdrop-blur-md border border-white/20 rounded-xl p-2 sm:p-2.5 items-center justify-center">
                            <span class="font-display text-lg sm:text-2xl font-extrabold text-white leading-tight" x-text="seconds">00</span>
                            <span class="text-[9px] sm:text-[10px] text-white/80 uppercase font-semibold tracking-wider mt-0.5">Detik</span>
                        </div>
                    </div>
                    <p class="mt-2 text-[11px] text-white/70">
                        Hingga {{ \Carbon\Carbon::parse($eventner->vote_end)->translatedFormat('l, d F Y · H:i') }} WIB
                    </p>
                </div>
            @endif
            <div class="mt-4">
                <a href="{{ event_url($eventner, 'detail') }}" class="btn-ghost !border-white/20 !text-white hover:!bg-white/10 text-xs py-2 px-4 leading-normal inline-flex items-center gap-1.5 text-decoration-none">
                    <i class="ti ti-arrow-left"></i> Kembali Ke Detail Event
                </a>
            </div>
        </div>
    </div>

    {{-- ========== MAIN CONTENT ========== --}}
    <div class="container-landing py-8">
        @if (session()->has('error'))
            <div class="mb-6 p-4 rounded-xl bg-red-500/10 border border-red-500/20 text-red-600 text-sm font-semibold flex items-center gap-2">
                <i class="ti ti-alert-circle text-lg"></i>
                {{ session('error') }}
            </div>
        @endif

        {{-- ========== VIEW: PAYMENT (QRIS) ========== --}}
        @if($view === 'payment')
            <div class="flex justify-center" wire:poll.5s="checkPaymentStatus">
                <div class="w-full max-w-md">
                    <div class="surface-card overflow-hidden">
                        {{-- Payment Header --}}
                        <div class="bg-primary text-white p-6 text-center relative overflow-hidden">
                            <div class="absolute -right-8 -top-8 h-24 w-24 rounded-full bg-white/5 blur-xl"></div>
                            <div class="flex h-12 w-12 items-center justify-center rounded-full bg-white/20 text-white shadow-sm mb-3 mx-auto">
                                <i class="ti ti-qrcode text-2xl"></i>
                            </div>
                            <h3 class="font-display text-base font-bold text-white mb-0.5">Scan &amp; Bayar</h3>
                            <p class="text-xs text-white/80">Scan QR Code di bawah menggunakan aplikasi e-wallet Anda</p>
                        </div>

                        {{-- Payment Body --}}
                        <div class="p-6 text-center">
                            {{-- QR Code Image Box --}}
                            <div class="inline-block bg-white border-2 border-outline-variant/60 rounded-2xl p-4 shadow-sm mb-6">
                                <img src="{{ $qrImageUrl }}" alt="QRIS Payment" class="max-w-[220px] w-full mx-auto">
                            </div>

                            {{-- Payment Amount --}}
                            <div class="bg-emerald-500/5 border border-emerald-500/10 rounded-xl p-4 mb-4">
                                <span class="text-xs text-on-surface-variant font-medium block mb-1">Total Pembayaran</span>
                                <h2 class="text-2xl font-extrabold text-emerald-600 leading-tight">Rp {{ number_format($paymentAmount, 0, ',', '.') }}</h2>
                                <span class="text-[11px] text-on-surface-variant font-medium block mt-1">{{ $voteCount }} transaksi × Rp {{ number_format($eventner->vote_price ?? 1000, 0, ',', '.') }}</span>
                                @if($this->activeBooster)
                                <span class="text-[10px] text-amber-600 font-bold block mt-1">
                                    <i class="ti ti-bolt"></i> Booster {{ $this->activeBooster->vote_multiplier }}x aktif! = <strong>{{ $voteCount * $this->activeBooster->vote_multiplier }} vote</strong>
                                </span>
                                @endif
                            </div>

                            {{-- Timer --}}
                            <div class="mb-4" x-data="{
                                expiry: '{{ $expiryTime }}',
                                remaining: '',
                                expired: false,
                                init() {
                                    this.updateTimer();
                                    setInterval(() => this.updateTimer(), 1000);
                                },
                                updateTimer() {
                                    const exp = new Date(this.expiry).getTime();
                                    const now = Date.now();
                                    const diff = exp - now;
                                    if (diff <= 0) {
                                        this.remaining = '00:00';
                                        this.expired = true;
                                        return;
                                    }
                                    const m = Math.floor(diff / 60000);
                                    const s = Math.floor((diff % 60000) / 1000);
                                    this.remaining = String(m).padStart(2,'0') + ':' + String(s).padStart(2,'0');
                                }
                            }">
                                <div class="inline-flex items-center gap-1.5 px-3 py-1 bg-amber-500/10 border border-amber-500/20 rounded-full text-xs font-bold text-amber-600">
                                    <i class="ti ti-clock"></i>
                                    Kedaluwarsa dalam: <span x-text="remaining" class="font-mono text-sm leading-none"></span>
                                </div>
                            </div>

                            {{-- Waiting Status --}}
                            <div class="flex items-center justify-center gap-2 py-3 px-4 bg-amber-500/5 border border-amber-500/15 rounded-xl mb-6">
                                <span class="h-4 w-4 border-2 border-amber-500 border-t-transparent rounded-full animate-spin shrink-0"></span>
                                <span class="text-amber-800 text-xs font-semibold">Menunggu Pembayaran...</span>
                            </div>

                            {{-- Gerbang menolak membuat QR baru untuk email ini:
                                 yang tampil di atas adalah QR lama yang belum selesai. --}}
                            @if($reusedExisting)
                                <div class="text-left bg-amber-500/10 border border-amber-500/20 rounded-xl p-4 mb-4">
                                    <span class="text-xs font-bold text-amber-600 inline-flex items-center gap-1 mb-1">
                                        <i class="ti ti-alert-triangle"></i> QR sebelumnya masih aktif
                                    </span>
                                    <p class="text-[11px] text-on-surface-variant leading-relaxed m-0">
                                        Anda masih punya QR yang belum dibayar. Selesaikan yang di atas, atau
                                        batalkan dulu kalau ingin menggantinya dengan yang baru.
                                    </p>
                                </div>
                            @endif

                            {{-- Instructions --}}
                            <div class="text-left bg-surface-container-low border border-outline-variant/40 rounded-xl p-4 mb-4">
                                <span class="text-xs font-bold text-deep-slate inline-flex items-center gap-1 mb-2">
                                    <i class="ti ti-info-circle text-emerald-600"></i> Cara Bayar:
                                </span>
                                <ol class="list-decimal pl-4 text-xs text-on-surface-variant space-y-1.5 leading-relaxed">
                                    <li>Buka aplikasi e-wallet (GoPay, OVO, DANA, dll) atau M-Banking</li>
                                    <li>Pilih menu <strong>Scan QRIS / Bayar</strong></li>
                                    <li>Scan QR Code di atas</li>
                                    <li>Periksa nominal pembayaran sudah sesuai dan konfirmasi</li>
                                </ol>
                            </div>

                            {{-- Cancel Button --}}
                            <button wire:click="resetPayment"
                                    wire:confirm="Batalkan QR ini? QR yang sudah tampil tidak akan bisa dibayar lagi."
                                    class="text-xs font-bold text-on-surface-variant hover:text-red-500 transition inline-flex items-center gap-1 bg-transparent border-none cursor-pointer">
                                <i class="ti ti-x"></i> Batalkan QR &amp; Kembali
                            </button>

                            {{-- QRIS Logo --}}
                            <div class="mt-6 border-t border-outline-variant/30 pt-4 flex justify-center">
                                <img src="https://upload.wikimedia.org/wikipedia/commons/a/a2/Logo_QRIS.svg" class="h-5 opacity-60" alt="QRIS">
                            </div>
                        </div>
                    </div>
                </div>
            </div>

        {{-- ========== VIEW: SUCCESS ========== --}}
        @elseif($view === 'success')
            <div class="flex justify-center">
                <div class="w-full max-w-md">
                    <div class="surface-card overflow-hidden">
                        {{-- Success Header --}}
                        <div class="bg-emerald-600 text-white p-8 text-center relative overflow-hidden">
                            <div class="absolute -right-8 -top-8 h-24 w-24 rounded-full bg-white/5 blur-xl"></div>
                            <div class="flex h-14 w-14 items-center justify-center rounded-full bg-white/20 text-white shadow-sm mb-3 mx-auto">
                                <i class="ti ti-heart-filled text-3xl text-white"></i>
                            </div>
                            <h3 class="font-display text-lg font-bold text-white mb-0.5">Dukungan Berhasil!</h3>
                            <p class="text-sm text-white/80">Terima kasih atas partisipasi Anda</p>
                        </div>

                        {{-- Success Body --}}
                        <div class="p-6 text-center">
                            <div class="bg-emerald-500/5 border border-emerald-500/20 rounded-xl p-5 mb-6 text-sm text-emerald-800">
                                <strong>{{ number_format($this->creditedVotes, 0, ',', '.') }} vote</strong> untuk tim pilihan Anda telah berhasil ditambahkan dan dihitung di sistem real-time kami.
                                @if($this->creditedVotes > $voteCount)
                                    <span class="block mt-1 text-xs text-emerald-700">Termasuk bonus vote booster yang sedang aktif.</span>
                                @endif
                            </div>
                            @if($voterComment)
                                <div class="bg-primary/5 border border-primary/20 rounded-xl p-4 mb-6 text-left">
                                    <span class="text-[10px] font-bold text-on-surface-variant uppercase tracking-wider block mb-1">Pesan Anda:</span>
                                    <p class="text-sm font-medium text-deep-slate mb-0 italic">"{{ $voterComment }}"</p>
                                </div>
                            @endif
                            <a href="{{ event_url($eventner, 'vote') }}{{ $selectedCategoryId ? '?selectedCategoryId='.$selectedCategoryId : '' }}" class="btn-secondary py-3.5 px-6 font-bold text-sm w-full text-center text-decoration-none">
                                <i class="ti ti-arrow-left"></i> Kembali Ke Laman Vote
                            </a>
                        </div>
                    </div>
                </div>
            </div>

        {{-- ========== VIEW: NORMAL (CATEGORIES/PARTICIPANTS) ========== --}}
        @else
            {{-- ========== VIEW: SCHEDULED (belum mulai) ========== --}}
            @if($view === 'scheduled')
                <div class="flex justify-center">
                    <div class="w-full max-w-lg surface-card overflow-hidden">
                        <div class="bg-primary text-on-primary p-8 text-center">
                            <div class="flex h-14 w-14 items-center justify-center rounded-full bg-on-primary/20 shadow-sm mb-3 mx-auto">
                                <i class="ti ti-clock text-3xl"></i>
                            </div>
                            <h3 class="font-display text-lg font-bold text-on-primary mb-1">Voting Belum Dibuka</h3>
                            <p class="text-sm text-on-primary/80">Voting akan dimulai pada:</p>
                            <p class="text-lg font-bold mt-2" style="color: #ffffff;">{{ \Carbon\Carbon::parse($eventner->vote_start)->translatedFormat('l, d M Y - H:i') }} WIB</p>
                            @if(\Carbon\Carbon::parse($eventner->vote_start)->isFuture())
                                <div class="mt-4 grid grid-cols-4 gap-2 max-w-[280px] mx-auto"
                                     x-data="{
                                        target: new Date('{{ \Carbon\Carbon::parse($eventner->vote_start)->toIso8601String() }}').getTime(),
                                        days: '00', hours: '00', minutes: '00', seconds: '00',
                                        init() {
                                            this.update();
                                            setInterval(() => this.update(), 1000);
                                        },
                                        update() {
                                            const diff = this.target - Date.now();
                                            if (diff <= 0) {
                                                location.reload();
                                                return;
                                            }
                                            this.days = String(Math.floor(diff / 86400000)).padStart(2, '0');
                                            this.hours = String(Math.floor((diff % 86400000) / 3600000)).padStart(2, '0');
                                            this.minutes = String(Math.floor((diff % 3600000) / 60000)).padStart(2, '0');
                                            this.seconds = String(Math.floor((diff % 60000) / 1000)).padStart(2, '0');
                                        }
                                     }">
                                    <div class="rounded-lg bg-white/15 p-1.5 text-center">
                                        <span class="block text-base font-extrabold leading-tight text-white" x-text="days">00</span>
                                        <span class="text-[8px] font-semibold uppercase text-white/80">Hari</span>
                                    </div>
                                    <div class="rounded-lg bg-white/15 p-1.5 text-center">
                                        <span class="block text-base font-extrabold leading-tight text-white" x-text="hours">00</span>
                                        <span class="text-[8px] font-semibold uppercase text-white/80">Jam</span>
                                    </div>
                                    <div class="rounded-lg bg-white/15 p-1.5 text-center">
                                        <span class="block text-base font-extrabold leading-tight text-white" x-text="minutes">00</span>
                                        <span class="text-[8px] font-semibold uppercase text-white/80">Menit</span>
                                    </div>
                                    <div class="rounded-lg bg-white/15 p-1.5 text-center">
                                        <span class="block text-base font-extrabold leading-tight text-white" x-text="seconds">00</span>
                                        <span class="text-[8px] font-semibold uppercase text-white/80">Detik</span>
                                    </div>
                                </div>
                            @endif
                        </div>
                        <div class="p-6 text-center">
                            <p class="text-sm text-on-surface-variant mb-6 leading-relaxed">Tim Anda sudah terdaftar dalam kategori di bawah. Voting baru bisa dilakukan setelah jadwal dibuka.</p>
                            <a href="{{ event_url($eventner, 'detail') }}" class="btn-primary py-3 px-6 font-bold text-sm inline-flex items-center gap-1.5 text-decoration-none">
                                <i class="ti ti-arrow-left"></i> Kembali ke Event
                            </a>
                        </div>
                    </div>
                </div>
            @elseif($view === 'closed')
                {{-- Header info closed --}}
                <div class="flex justify-center mb-6">
                    <div class="w-full max-w-lg surface-card overflow-hidden">
                        <div class="bg-error text-on-error p-6 text-center">
                            <div class="flex h-12 w-12 items-center justify-center rounded-full bg-on-error/20 shadow-sm mb-3 mx-auto">
                                <i class="ti ti-lock text-3xl"></i>
                            </div>
                            <h3 class="font-display text-lg font-bold text-on-error mb-1">Voting Telah Berakhir</h3>
                            <p class="text-sm text-on-error/80">Berikut hasil akhir voting.</p>
                        </div>
                    </div>
                </div>

                {{-- Hasil voting per kategori --}}
                <div class="container-landing pb-12">
                    @php
                        $allCategories = $this->closedVoteResults;
                    @endphp

                    <div class="grid gap-6">
                        @forelse($allCategories as $cat)
                            @php
                                $catParticipants = $cat->registrations;
                                $top = $catParticipants->take(3);
                            @endphp

                            <div class="surface-card border border-outline-variant/50 bg-white overflow-hidden rounded-xl">
                                <div class="bg-primary text-white p-4 flex items-center gap-3">
                                    <i class="ti ti-trophy text-xl"></i>
                                    <div>
                                        <h4 class="font-display font-bold">{{ $cat->full_name }}</h4>
                                        <span class="text-xs text-white/70">{{ $catParticipants->count() }} kontingen</span>
                                    </div>
                                </div>

                                @if($top->isNotEmpty())
                                    <div class="p-4 space-y-2">
                                        @foreach($top as $i => $p)
                                            <div class="flex items-center gap-3 p-3 rounded-lg {{ $i === 0 ? 'bg-amber-50 border border-amber-200' : ($i === 1 ? 'bg-gray-50 border border-gray-200' : ($i === 2 ? 'bg-orange-50 border border-orange-200' : 'bg-white')) }}">
                                                <div class="flex h-10 w-10 items-center justify-center rounded-full font-bold text-sm
                                                    {{ $i === 0 ? 'bg-amber-500 text-white' : ($i === 1 ? 'bg-gray-400 text-white' : ($i === 2 ? 'bg-orange-600 text-white' : 'bg-gray-200 text-gray-500')) }}">
                                                    {{ $i + 1 }}
                                                </div>
                                                <div class="flex-1 min-w-0">
                                                    <div class="font-semibold text-sm truncate">{{ $p->display_name }}</div>
                                                    <div class="text-xs text-muted">{{ $p->nama_pelatih }}</div>
                                                </div>
                                                <div class="text-right">
                                                    <div class="font-bold text-primary">{{ number_format($p->total_votes ?? 0) }}</div>
                                                    <div class="text-xs text-muted">suara</div>
                                                </div>
                                            </div>
                                        @endforeach
                                    </div>

                                    @if($catParticipants->count() > 3)
                                        <details class="border-t border-outline-variant/30">
                                            <summary class="p-3 text-sm font-semibold text-primary cursor-pointer hover:bg-primary/5 flex items-center gap-2">
                                                <i class="ti ti-chevron-down text-xs"></i> Lihat semua {{ $catParticipants->count() }} kontingen
                                            </summary>
                                            <div class="p-3 pt-0 space-y-1">
                                                @foreach($catParticipants->skip(3) as $p)
                                                    <div class="flex items-center justify-between py-1.5 px-2 text-sm">
                                                        <div class="flex items-center gap-2 min-w-0">
                                                            <span class="text-muted text-xs w-5">{{ $loop->index + 4 }}.</span>
                                                            <span class="truncate">{{ $p->display_name }}</span>
                                                        </div>
                                                        <span class="font-semibold text-xs">{{ number_format($p->total_votes ?? 0) }}</span>
                                                    </div>
                                                @endforeach
                                            </div>
                                        </details>
                                    @endif
                                @else
                                    <div class="p-6 text-center text-muted text-sm">Belum ada data voting.</div>
                                @endif
                            </div>
                        @empty
                            <div class="surface-card p-8 text-center text-muted">
                                <i class="ti ti-inbox text-3xl d-block mb-2"></i>
                                <p>Tidak ada kategori voting.</p>
                            </div>
                        @endforelse
                    </div>
                </div>
            @elseif(!$eventner->vote_active)
                <div class="flex justify-center">
                    <div class="w-full max-w-lg surface-card overflow-hidden">
                        <div class="bg-cool-gray text-on-primary p-8 text-center">
                            <div class="flex h-14 w-14 items-center justify-center rounded-full bg-on-primary/20 shadow-sm mb-3 mx-auto">
                                <i class="ti ti-lock-off text-3xl"></i>
                            </div>
                            <h3 class="font-display text-lg font-bold text-on-primary mb-1">Voting Belum Diaktifkan</h3>
                            <p class="text-sm text-on-primary/80">Layanan voting belum diaktifkan oleh panitia.</p>
                        </div>
                        <div class="p-6 text-center">
                            <p class="text-sm text-on-surface-variant mb-6 leading-relaxed">Berikut data peserta yang terdaftar di setiap kategori.</p>
                            <a href="{{ event_url($eventner, 'detail') }}" class="btn-primary py-3 px-6 font-bold text-sm inline-flex items-center gap-1.5 text-decoration-none">
                                <i class="ti ti-arrow-left"></i> Kembali ke Event
                            </a>
                        </div>
                    </div>
                </div>
            @endif

            {{-- ========== VOTE BOOSTER INFO ========== --}}
            @if(!in_array($view, ['scheduled', 'closed', 'payment', 'success']) && $eventner->vote_active)
                @php $activeBooster = $this->activeBooster; $allBoosters = $this->allBoosters; @endphp
                @if($activeBooster)
                    <div class="mb-6 p-5 rounded-xl bg-amber-500/10 border border-amber-500/30 flex items-center gap-4 flex-wrap">
                        <div class="flex h-12 w-12 items-center justify-center rounded-full bg-amber-500 text-white shrink-0">
                            <i class="ti ti-bolt text-2xl"></i>
                        </div>
                        <div class="flex-1 min-w-0">
                            <h4 class="font-display text-sm font-bold text-amber-700 mb-0.5">
                                <i class="ti ti-bolt-filled text-amber-500"></i> Vote Booster Aktif!
                            </h4>
                            <p class="text-xs text-on-surface-variant leading-relaxed mb-0">
                                Setiap transaksi dapat <strong class="text-amber-700">{{ $activeBooster->vote_multiplier }}× vote</strong> dari harga normal.
                                Berlaku hingga {{ \Carbon\Carbon::parse($activeBooster->ends_at)->translatedFormat('d M Y, H:i') }} WIB.
                            </p>
                        </div>
                        <span class="inline-flex items-center gap-1 rounded-full bg-amber-500 text-white px-3 py-1.5 text-xs font-bold whitespace-nowrap">
                            {{ $activeBooster->vote_multiplier }}× BOOST
                        </span>
                    </div>
                @endif

                @if($allBoosters->isNotEmpty())
                    <div class="mb-6">
                        <details class="surface-card border border-outline-variant/40 overflow-hidden" {{ $activeBooster ? 'open' : '' }}>
                            <summary class="px-5 py-3 cursor-pointer text-xs font-bold text-on-surface-variant hover:text-primary transition flex items-center gap-2 select-none">
                                <i class="ti ti-calendar-bolt text-sm"></i> Jadwal Vote Booster ({{ $allBoosters->count() }})
                                <i class="ti ti-chevron-down text-[10px] ml-auto details-arrow"></i>
                            </summary>
                            <div class="border-t border-outline-variant/30 divide-y divide-outline-variant/20">
                                @foreach($allBoosters as $booster)
                                    @php
                                        $isBoosting = $booster->starts_at <= now() && $booster->ends_at >= now();
                                        $isPast = $booster->ends_at < now();
                                    @endphp
                                    <div class="flex items-center justify-between px-5 py-3 text-xs {{ $isBoosting ? 'bg-amber-500/5' : ($isPast ? 'opacity-50' : '') }}">
                                        <div class="flex items-center gap-3">
                                            @if($isBoosting)
                                                <span class="flex h-2.5 w-2.5 rounded-full bg-amber-500 animate-pulse shrink-0"></span>
                                            @elseif($isPast)
                                                <span class="flex h-2.5 w-2.5 rounded-full bg-outline-variant shrink-0"></span>
                                            @else
                                                <span class="flex h-2.5 w-2.5 rounded-full bg-primary shrink-0"></span>
                                            @endif
                                            <span class="font-semibold text-deep-slate">
                                                {{ \Carbon\Carbon::parse($booster->starts_at)->translatedFormat('d M, H:i') }} — {{ \Carbon\Carbon::parse($booster->ends_at)->translatedFormat('d M, H:i') }}
                                            </span>
                                        </div>
                                        <div class="flex items-center gap-2">
                                            @if($isBoosting)
                                                <span class="inline-flex items-center gap-0.5 rounded-full bg-amber-500/15 px-2 py-0.5 text-[10px] font-bold text-amber-700 border border-amber-500/30">
                                                    <i class="ti ti-bolt-filled"></i> AKTIF
                                                </span>
                                            @elseif($isPast)
                                                <span class="text-[10px] font-medium text-on-surface-variant">Selesai</span>
                                            @else
                                                <span class="text-[10px] font-medium text-on-surface-variant">Mendatang</span>
                                            @endif
                                            <span class="font-bold text-primary">{{ $booster->vote_multiplier }}×</span>
                                        </div>
                                    </div>
                                @endforeach
                            </div>
                        </details>
                    </div>
                @endif
            @endif

            {{-- Grid + participant data only for active views --}}
            @if(!in_array($view, ['scheduled', 'closed']) && $eventner->vote_active)
            <div class="grid gap-8 lg:grid-cols-12">
                {{-- Left: Selection Area --}}
                <div class="{{ $eventner->vote_active ? 'lg:col-span-8' : 'lg:col-span-12' }} min-w-0">
                    @if($view == 'categories')
                        {{-- VIEW A: Categories selection --}}
                        <div class="mb-6 flex items-center justify-between flex-wrap gap-3">
                            <h2 class="font-display text-lg font-bold text-deep-slate inline-flex items-center gap-2 m-0">
                                <i class="ti ti-medal text-primary text-xl"></i>
                                Pilih Kategori Lomba
                            </h2>
                            @if($eventner->vote_active && $eventner->vote_end && \Carbon\Carbon::parse($eventner->vote_end)->isFuture())
                                <span class="inline-flex items-center gap-1.5 text-xs font-semibold text-on-surface-variant bg-surface-container-low px-3 py-1.5 rounded-full border border-outline-variant/40">
                                    <i class="ti ti-clock-hour-4 text-primary"></i>
                                    <span>Batas Vote: <strong class="text-deep-slate">{{ \Carbon\Carbon::parse($eventner->vote_end)->translatedFormat('d M Y, H:i') }} WIB</strong></span>
                                </span>
                            @endif
                        </div>

                        <div class="grid gap-4 grid-cols-1 sm:grid-cols-2 md:grid-cols-3">
                            @foreach($categories as $cat)
                                <div wire:click="selectCategory({{ $cat->id }})"
                                     class="surface-card surface-card-hover p-5 text-center cursor-pointer border border-outline-variant/50 flex flex-col items-center justify-center">
                                    <div class="flex h-12 w-12 items-center justify-center rounded-xl bg-primary/10 text-primary mb-3">
                                        <i class="ti ti-trophy text-2xl"></i>
                                    </div>
                                    <h4 class="font-display text-sm font-bold text-deep-slate leading-tight mb-1 text-center truncate max-w-full" title="{{ $cat->full_name }}">{{ $cat->full_name }}</h4>
                                    <span class="text-xs text-on-surface-variant font-medium block mb-4">{{ $cat->registrations_count }} Kontingen</span>
                                    <span class="btn-ghost py-1.5 px-4 text-xs font-semibold leading-normal inline-flex items-center gap-1.5">
                                        Pilih Kategori <i class="ti ti-arrow-right text-[10px]"></i>
                                    </span>
                                </div>
                            @endforeach
                        </div>

                        {{-- ===== TOP 10 PENDUKUNG (seluruh kategori) ===== --}}
                        @php $topSupporters = $this->topSupporters; @endphp
                        @if($topSupporters->isNotEmpty())
                            <div class="surface-card mt-8 border border-outline-variant/50 bg-white overflow-hidden">
                                <div class="px-5 py-4 border-b border-outline-variant/30 flex items-center justify-between gap-3">
                                    <h3 class="font-display text-sm font-bold text-deep-slate inline-flex items-center gap-2 m-0">
                                        <i class="ti ti-medal-2 text-primary text-lg"></i>
                                        Top 10 Pendukung
                                    </h3>
                                    <span class="text-[10px] font-bold text-on-surface-variant uppercase tracking-wider">Semua kategori · berdasarkan email</span>
                                </div>
                                <div class="p-4">
                                    <div class="grid gap-2.5 sm:grid-cols-2">
                                        @foreach($topSupporters as $i => $supporter)
                                            <div class="flex items-center gap-3 p-2.5 rounded-xl {{ $i === 0 ? 'bg-amber-500/10 border border-amber-500/30' : ($i === 1 ? 'bg-slate-400/10 border border-slate-400/30' : ($i === 2 ? 'bg-orange-500/10 border border-orange-500/30' : 'bg-surface-container-low border border-outline-variant/30')) }}">
                                                <span class="flex h-8 w-8 shrink-0 items-center justify-center rounded-full font-display text-xs font-extrabold
                                                    {{ $i === 0 ? 'bg-amber-500 text-white' : ($i === 1 ? 'bg-slate-400 text-white' : ($i === 2 ? 'bg-orange-600 text-white' : 'bg-outline-variant/40 text-on-surface-variant')) }}">
                                                    {{ $i + 1 }}
                                                </span>
                                                <div class="flex-1 min-w-0">
                                                    <h4 class="text-xs font-bold text-deep-slate truncate leading-tight mb-0.5">{{ $supporter->voter_name ?: $supporter->voter_email }}</h4>
                                                    <span class="text-[10px] text-on-surface-variant block truncate">{{ $supporter->voter_email }}</span>
                                                </div>
                                                <span class="chip py-1 px-2.5 !text-[11px] shrink-0 inline-flex items-center gap-1 bg-primary/10 !text-primary font-bold">
                                                    <i class="ti ti-heart-filled text-[10px]"></i> {{ number_format($supporter->total_votes, 0, ',', '.') }}
                                                </span>
                                            </div>
                                        @endforeach
                                    </div>
                                    <p class="text-[10px] text-on-surface-variant text-center mt-3 mb-0">Total vote seluruh kategori digabung berdasarkan email pendukung (PAID).</p>
                                </div>
                            </div>
                        @endif
                    @else
                        {{-- VIEW B: Participants list --}}
                        @php
                            $top3 = collect();
                            if (!$search && $participants->count() > 0) {
                                $top3 = $participants->take(3);
                            }
                        @endphp

                        <div class="flex items-center justify-between flex-wrap gap-3 mb-6">
                            <div class="flex items-center gap-3">
                                <button wire:click="backToCategories" class="flex h-10 w-10 items-center justify-center rounded-xl border border-outline-variant/60 bg-white hover:bg-primary/5 transition text-on-surface-variant cursor-pointer">
                                    <i class="ti ti-arrow-left text-lg"></i>
                                </button>
                                <nav class="text-sm font-medium text-on-surface-variant flex items-center gap-1.5">
                                    <span>Kategori</span>
                                    <span class="text-outline-variant">/</span>
                                    <strong class="text-primary font-bold">{{ $selectedCategory?->full_name }}</strong>
                                </nav>
                            </div>
                            @if($eventner->vote_active && $eventner->vote_end && \Carbon\Carbon::parse($eventner->vote_end)->isFuture())
                                <span class="inline-flex items-center gap-1.5 text-xs font-semibold text-on-surface-variant bg-surface-container-low px-3 py-1.5 rounded-full border border-outline-variant/40">
                                    <i class="ti ti-clock-hour-4 text-primary"></i>
                                    <span>Batas Vote: <strong class="text-deep-slate">{{ \Carbon\Carbon::parse($eventner->vote_end)->translatedFormat('d M Y, H:i') }} WIB</strong></span>
                                </span>
                            @endif
                        </div>

                        {{-- ========== VOTE LEADERBOARD PODIUM (Dark Arena Stage) ========== --}}
                        @if($top3->isNotEmpty())
                            @php
                                $rank1 = $top3->values()->get(0);
                                $rank2 = $top3->values()->get(1);
                                $rank3 = $top3->values()->get(2);
                            @endphp
                            <div class="rounded-2xl mb-8 bg-[#0b1120] text-white border border-white/10 border-b-4 border-b-secondary overflow-hidden shadow-lg arena-enter">
                                <div class="flex items-center justify-between px-4 sm:px-6 pt-5 pb-3 border-b border-white/10">
                                    <span class="text-xs font-bold uppercase tracking-wider text-secondary inline-flex items-center gap-1.5">
                                        <i class="ti ti-flame text-sm"></i> Pimpinan Klasemen Live
                                    </span>
                                    <span class="text-[11px] font-semibold text-white/60">Ketuk tim untuk vote</span>
                                </div>

                                <div class="flex items-end justify-center gap-2 sm:gap-5 max-w-lg mx-auto px-3 sm:px-6 pt-6 pb-0">

                                    {{-- 2nd Place --}}
                                    <div class="flex flex-col items-center flex-1 min-w-0 max-w-[140px]">
                                        @if($rank2)
                                            <div wire:click="selectTeam({{ $rank2->id }})" class="flex flex-col items-center cursor-pointer group w-full min-w-0">
                                                @if($rank2->logo_sekolah)
                                                    <img src="{{ asset('storage/' . $rank2->logo_sekolah) }}" alt="" class="h-12 w-12 sm:h-16 sm:w-16 rounded-full object-cover border-2 border-slate-300 shadow-md mb-2 transition group-hover:scale-105 {{ $selectedRegistrationId == $rank2->id ? 'ring-4 ring-secondary ring-offset-2 ring-offset-[#0b1120]' : '' }}">
                                                @else
                                                    <div class="flex h-12 w-12 sm:h-16 sm:w-16 items-center justify-center rounded-full bg-white/10 text-slate-200 border-2 border-slate-300 shadow-md mb-2 {{ $selectedRegistrationId == $rank2->id ? 'ring-4 ring-secondary ring-offset-2 ring-offset-[#0b1120]' : '' }}">
                                                        <i class="ti ti-school text-xl sm:text-2xl"></i>
                                                    </div>
                                                @endif
                                                <h4 class="text-[11px] sm:text-sm font-bold text-white text-center leading-tight mb-1 line-clamp-2 w-full break-words transition group-hover:text-secondary">{{ $rank2->display_name }}</h4>
                                                <span class="font-mono font-extrabold text-secondary text-xs sm:text-sm mb-0.5">{{ number_format($rank2->total_votes ?? 0, 0, ',', '.') }}</span>
                                                <span class="text-[9px] font-bold text-white/60 uppercase tracking-wider">Vote</span>
                                                <div class="w-full bg-slate-700/80 border border-white/15 border-b-0 rounded-t-xl mt-2.5 flex items-center justify-center arena-podium-rise" style="height: 74px;">
                                                    <span class="font-display text-2xl sm:text-3xl font-extrabold text-slate-200">2</span>
                                                </div>
                                            </div>
                                        @else
                                            <div class="w-full bg-white/5 border border-white/10 border-b-0 rounded-t-xl" style="height: 74px;"></div>
                                        @endif
                                    </div>

                                    {{-- 1st Place --}}
                                    <div class="flex flex-col items-center flex-1 min-w-0 max-w-[160px]">
                                        @if($rank1)
                                            <div wire:click="selectTeam({{ $rank1->id }})" class="flex flex-col items-center cursor-pointer group w-full min-w-0">
                                                <div class="relative mb-2">
                                                    <div class="absolute -top-3 left-1/2 -translate-x-1/2 z-10">
                                                        <i class="ti ti-crown-filled text-amber-400 text-xl sm:text-2xl drop-shadow-sm"></i>
                                                    </div>
                                                    @if($rank1->logo_sekolah)
                                                        <img src="{{ asset('storage/' . $rank1->logo_sekolah) }}" alt="" class="h-16 w-16 sm:h-20 sm:w-20 rounded-full object-cover border-3 border-amber-400 shadow-lg ring-4 ring-amber-400/20 transition group-hover:scale-105 {{ $selectedRegistrationId == $rank1->id ? 'ring-4 ring-secondary ring-offset-2 ring-offset-[#0b1120]' : '' }}">
                                                    @else
                                                        <div class="flex h-16 w-16 sm:h-20 sm:w-20 items-center justify-center rounded-full bg-amber-500/20 text-amber-300 border-3 border-amber-400 shadow-lg ring-4 ring-amber-400/20 {{ $selectedRegistrationId == $rank1->id ? 'ring-4 ring-secondary ring-offset-2 ring-offset-[#0b1120]' : '' }}">
                                                            <i class="ti ti-school text-2xl sm:text-3xl"></i>
                                                        </div>
                                                    @endif
                                                </div>
                                                <h4 class="text-xs sm:text-sm font-bold text-white text-center leading-tight mb-1 line-clamp-2 w-full break-words transition group-hover:text-secondary">{{ $rank1->display_name }}</h4>
                                                <span class="font-mono font-extrabold text-amber-300 text-sm sm:text-base mb-0.5">{{ number_format($rank1->total_votes ?? 0, 0, ',', '.') }}</span>
                                                <span class="text-[9px] font-bold text-white/60 uppercase tracking-wider">Vote</span>
                                                <div class="w-full bg-amber-400/90 border border-amber-300 border-b-0 rounded-t-xl mt-2.5 flex items-center justify-center arena-podium-rise" style="height: 102px;">
                                                    <span class="font-display text-3xl sm:text-4xl font-extrabold text-slate-900">1</span>
                                                </div>
                                            </div>
                                        @endif
                                    </div>

                                    {{-- 3rd Place --}}
                                    <div class="flex flex-col items-center flex-1 min-w-0 max-w-[140px]">
                                        @if($rank3)
                                            <div wire:click="selectTeam({{ $rank3->id }})" class="flex flex-col items-center cursor-pointer group w-full min-w-0">
                                                @if($rank3->logo_sekolah)
                                                    <img src="{{ asset('storage/' . $rank3->logo_sekolah) }}" alt="" class="h-12 w-12 sm:h-16 sm:w-16 rounded-full object-cover border-2 border-sky-400 shadow-md mb-2 transition group-hover:scale-105 {{ $selectedRegistrationId == $rank3->id ? 'ring-4 ring-secondary ring-offset-2 ring-offset-[#0b1120]' : '' }}">
                                                @else
                                                    <div class="flex h-12 w-12 sm:h-16 sm:w-16 items-center justify-center rounded-full bg-sky-500/20 text-sky-300 border-2 border-sky-400 shadow-md mb-2 {{ $selectedRegistrationId == $rank3->id ? 'ring-4 ring-secondary ring-offset-2 ring-offset-[#0b1120]' : '' }}">
                                                        <i class="ti ti-school text-xl sm:text-2xl"></i>
                                                    </div>
                                                @endif
                                                <h4 class="text-[11px] sm:text-sm font-bold text-white text-center leading-tight mb-1 line-clamp-2 w-full break-words transition group-hover:text-secondary">{{ $rank3->display_name }}</h4>
                                                <span class="font-mono font-extrabold text-sky-300 text-xs sm:text-sm mb-0.5">{{ number_format($rank3->total_votes ?? 0, 0, ',', '.') }}</span>
                                                <span class="text-[9px] font-bold text-white/60 uppercase tracking-wider">Vote</span>
                                                <div class="w-full bg-sky-700/70 border border-sky-400/40 border-b-0 rounded-t-xl mt-2.5 flex items-center justify-center arena-podium-rise" style="height: 56px;">
                                                    <span class="font-display text-2xl sm:text-3xl font-extrabold text-sky-200">3</span>
                                                </div>
                                            </div>
                                        @else
                                            <div class="w-full bg-white/5 border border-white/10 border-b-0 rounded-t-xl" style="height: 56px;"></div>
                                        @endif
                                    </div>

                                </div>
                            </div>
                        @endif

                        {{-- ===== DIVIDER ===== --}}
                        <div class="flex items-center gap-3 my-6">
                            <div class="flex-1 h-px bg-outline-variant/40"></div>
                            <span class="text-[11px] font-bold text-on-surface-variant uppercase tracking-wider text-center">
                                <i class="ti ti-user-plus text-primary me-1"></i> Pilih Kontingen Untuk Voting
                            </span>
                            <div class="flex-1 h-px bg-outline-variant/40"></div>
                        </div>

                        {{-- Search Input --}}
                        <div class="mb-6 relative">
                            <i class="ti ti-search absolute left-4 top-1/2 -translate-y-1/2 text-on-surface-variant text-lg"></i>
                            <input type="text" wire:model.live.debounce.300ms="search" placeholder="Cari nama sekolah / kontingen..." class="field-input w-full pl-11">
                        </div>

                        <div class="flex items-center justify-between mb-4">
                            <h3 class="font-display text-base font-bold text-deep-slate">Pilih Kontingen</h3>
                            <span class="chip py-0.5 px-2.5 text-xs font-bold leading-normal">{{ $participants->count() }} kontingen</span>
                        </div>

                        @php $maxVotes = max(1, (int) $participants->max('total_votes')); @endphp
                        <div class="grid gap-3 grid-cols-1 sm:grid-cols-2">
                            @forelse($participants as $reg)
                                @php
                                    $rank = $loop->index + 1;
                                    $votePct = $reg->total_votes > 0 ? min(100, round(($reg->total_votes / $maxVotes) * 100)) : 0;
                                @endphp
                                @if($eventner->vote_active)
                                    <div wire:click="selectTeam({{ $reg->id }})"
                                         class="surface-card min-w-0 cursor-pointer p-4 transition duration-200 {{ $selectedRegistrationId == $reg->id ? 'ring-2 ring-primary bg-primary/5 border-transparent shadow-md' : 'border-outline-variant/50 hover:-translate-y-0.5 hover:shadow-sm' }}">
                                @else
                                    <div class="surface-card min-w-0 p-4 border-outline-variant/50">
                                @endif
                                    <div class="flex items-center gap-3 min-w-0">
                                        <div class="relative shrink-0">
                                            @if($reg->logo_sekolah)
                                                <img src="{{ asset('storage/' . $reg->logo_sekolah) }}" alt="" class="h-11 w-11 rounded-full object-cover border border-outline-variant/30">
                                            @else
                                                <div class="flex h-11 w-11 items-center justify-center rounded-full bg-primary/5 text-primary border border-outline-variant/30">
                                                    <i class="ti ti-school text-xl"></i>
                                                </div>
                                            @endif
                                            @if($selectedRegistrationId == $reg->id)
                                                <span class="absolute -top-1 -right-1 h-5 w-5 bg-primary text-white border-2 border-white rounded-full flex items-center justify-center shadow-sm">
                                                    <i class="ti ti-check text-[9px] font-bold"></i>
                                                </span>
                                            @else
                                                @if($rank <= 3)
                                                    <span class="absolute -top-1 -right-1 h-5 w-5 rounded-full flex items-center justify-center text-[9px] font-bold text-white shadow-sm border-2 border-white" style="background-color: {{ $rank === 1 ? '#f59e0b' : ($rank === 2 ? '#94a3b8' : '#cd7f32') }}">
                                                        {{ $rank }}
                                                    </span>
                                                @else
                                                    <span class="absolute -top-1 -right-1 h-5 w-5 rounded-full flex items-center justify-center text-[9px] font-bold text-on-surface-variant bg-surface-container border border-outline-variant/30 shadow-sm">
                                                        {{ $rank }}
                                                    </span>
                                                @endif
                                            @endif
                                        </div>
                                        <div class="flex-1 min-w-0">
                                            <h4 class="text-sm font-bold text-deep-slate leading-tight mb-0.5 truncate">{{ $reg->display_name }}</h4>
                                            <span class="text-xs text-on-surface-variant block truncate">Pelatih: {{ $reg->nama_pelatih ?? '—' }}</span>
                                        </div>
                                        <span class="chip py-1 px-2.5 !text-[11px] shrink-0 inline-flex items-center gap-1 bg-amber-500/10 !text-amber-700 font-mono font-bold" title="Total Vote Terkumpul">
                                            <i class="ti ti-heart-filled text-xs text-amber-600"></i> {{ number_format($reg->total_votes ?? 0, 0, ',', '.') }}
                                        </span>
                                    </div>
                                    <div class="mt-2.5 h-1.5 w-full rounded-full bg-surface-container overflow-hidden">
                                        <div class="h-full rounded-full transition-all duration-300 {{ $selectedRegistrationId == $reg->id ? 'bg-primary' : 'bg-amber-400' }}" style="width: {{ $votePct }}%"></div>
                                    </div>
                                </div>
                            @empty
                                <div class="col-span-full text-center py-10 bg-white border border-outline-variant/40 rounded-2xl">
                                    <div class="flex h-12 w-12 items-center justify-center rounded-full bg-primary/5 text-primary mx-auto mb-3">
                                        <i class="ti ti-search text-xl"></i>
                                    </div>
                                    <p class="text-sm font-semibold text-on-surface-variant mb-2">Tidak ada kontingen ditemukan.</p>
                                    <button wire:click="$set('search', '')" class="text-xs font-bold text-primary bg-transparent border-none cursor-pointer hover:underline">Hapus Pencarian</button>
                                </div>
                            @endforelse
                        </div>

                        {{-- Mobile-only inline form --}}
                        @if($eventner->vote_active && $selectedRegistrationId)
                            <div class="lg:hidden mt-8 surface-card overflow-hidden" id="mobile-vote-form">
                                @include('livewire.public.partials._vote-form')
                            </div>
                        @endif
                    @endif
                </div>

                {{-- Right: Sticky Sidebar Voting Form (Desktop Only) --}}
                @if($eventner->vote_active)
                    <div class="hidden lg:block lg:col-span-4 min-w-0">
                        <div class="surface-card overflow-hidden sticky top-24">
                            @include('livewire.public.partials._vote-form')
                        </div>
                    </div>
                @endif
            </div>
            @endif
        @endif
    </div>

    {{-- ========== STICKY BOTTOM FORM (Mobile Only) ========== --}}
    @if($view !== 'payment' && $view !== 'success' && !in_array($view, ['scheduled', 'closed']) && $eventner->vote_active)
        <div class="lg:hidden fixed left-0 right-0 z-40 bg-white border-t border-outline-variant/50 p-4 shadow-[0_-4px_24px_rgba(0,0,0,0.06)]" style="bottom: calc(4.25rem + env(safe-area-inset-bottom));">
            @if($selectedRegistrationId)
                <div class="flex items-center justify-between gap-4">
                    <div class="min-w-0 flex-1">
                        <span class="text-[10px] text-on-surface-variant font-bold uppercase tracking-wider block">Dukungan Untuk</span>
                        <h4 class="text-sm font-bold text-deep-slate truncate">{{ App\Models\Registration::find($selectedRegistrationId)?->display_name }}</h4>
                    </div>
                    <a href="#mobile-vote-form" class="btn-primary py-2.5 px-5 font-bold text-xs leading-normal shrink-0 text-decoration-none">
                        Isi Formulir Vote
                    </a>
                </div>
            @else
                <div class="text-center py-1">
                    <p class="text-xs font-semibold text-on-surface-variant inline-flex items-center gap-1.5 m-0">
                        <i class="ti ti-hand-finger text-primary"></i> Pilih kontingen terlebih dahulu untuk mulai voting
                    </p>
                </div>
            @endif
        </div>
    @endif

    @if(!in_array($view, ['payment', 'success', 'scheduled', 'closed']))
        <div x-data="{ open: false }" id="comments-widget">
            <style>
                #comments-widget { position: fixed; z-index: 50; bottom: 1rem; right: 1rem; }
                #comments-widget .cw-btn {
                    display: flex; align-items: center; gap: 0.5rem;
                    background: var(--color-primary, #0062ff); color: #fff;
                    padding: 0.75rem 1.25rem; border-radius: 9999px;
                    border: none; cursor: pointer;
                    box-shadow: 0 10px 15px -3px rgba(0,0,0,0.1);
                    transition: all 0.2s; font-size: 0.875rem; font-weight: 700;
                }
                #comments-widget .cw-btn:hover { box-shadow: 0 20px 25px -5px rgba(0,0,0,0.15); transform: translateY(-1px); }
                #comments-widget .cw-panel {
                    position: absolute; bottom: 100%; right: 0; margin-bottom: 0.75rem;
                    width: min(24rem, calc(100vw - 2rem)); max-height: 500px;
                    background: #fff; border-radius: 1rem;
                    box-shadow: 0 10px 15px -3px rgba(0,0,0,0.1);
                    border: 1px solid #e5e7eb;
                    overflow: hidden; display: flex; flex-direction: column;
                }
                @media (max-width: 1023px) {
                    #comments-widget { left: 0; right: 0; bottom: 0; }
                    #comments-widget .cw-btn {
                        display: flex; position: fixed; right: 1rem;
                        bottom: calc(10.25rem + env(safe-area-inset-bottom));
                    }
                    #comments-widget .cw-panel {
                        position: fixed; bottom: 0; left: 0; right: 0; top: auto;
                        width: 100%; max-height: 70vh; margin-bottom: 0;
                        border-radius: 1rem 1rem 0 0; border: none;
                    }
                }
                @keyframes fadeSlide {
                    from { opacity: 0; transform: translateX(10px); }
                    to { opacity: 1; transform: translateX(0); }
                }
                .animate-fade-slide {
                    animation: fadeSlide 0.3s ease-out both;
                }

                /* Badge tier */
                #comments-widget .cw-badge {
                    display: inline-flex; align-items: center; gap: 2px;
                    font-size: 9px; font-weight: 700; line-height: 1;
                    padding: 2px 6px; border-radius: 9999px; white-space: nowrap;
                }
                #comments-widget .cw-badge--populer { background: #fef3c7; color: #b45309; }
                #comments-widget .cw-badge--hot     { background: #ffedd5; color: #c2410c; }
                #comments-widget .cw-badge--elite   { background: #fae8ff; color: #a21caf; }
                #comments-widget .cw-badge--legend  { background: linear-gradient(90deg,#ede9fe,#fce7f3); color: #7c3aed; }
                #comments-widget .cw-badge--mvp     { background: #fef9c3; color: #a16207; }
            </style>

            <button type="button" @click="open = !open" class="cw-btn"
                :class="open ? 'scale-90 opacity-80' : ''">
                <i class="ti ti-message text-lg"></i>
                <span>{{ $allComments->count() }}</span>
            </button>

            <div x-show="open"
                 @click.away="open = false"
                 x-transition:enter="transition ease-out duration-200"
                 x-transition:enter-start="opacity-0 translate-y-4"
                 x-transition:enter-end="opacity-100 translate-y-0"
                 x-transition:leave="transition ease-in duration-150"
                 x-transition:leave-start="opacity-100 translate-y-0"
                 x-transition:leave-end="opacity-0 translate-y-4"
                 class="cw-panel">
                <div class="flex sm:hidden justify-center pt-2 pb-1 shrink-0">
                    <span class="w-10 h-1 rounded-full bg-gray-300"></span>
                </div>
                <div class="bg-primary text-on-primary px-5 py-3.5 flex items-center justify-between shrink-0">
                    <h4 class="font-display text-sm font-bold text-on-primary inline-flex items-center gap-2 mb-0">
                        <i class="ti ti-heart-filled"></i> Pesan &amp; Dukungan
                    </h4>
                    <button type="button" @click="open = false" class="text-on-primary/70 hover:text-on-primary bg-transparent border-none cursor-pointer">
                        <i class="ti ti-x"></i>
                    </button>
                </div>
                <div class="overflow-y-auto overflow-x-hidden flex-1 min-h-0" style="padding-bottom: env(safe-area-inset-bottom);">
                    @if($allComments->isNotEmpty())
                    @php
                        $cwTiers = [
                            'mvp'     => ['icon' => 'ti-crown',      'label' => 'MVP'],
                            'legend'  => ['icon' => 'ti-bolt',       'label' => 'Legend'],
                            'elite'   => ['icon' => 'ti-diamond',    'label' => 'Elite'],
                            'hot'     => ['icon' => 'ti-flame',      'label' => 'Hot'],
                            'populer' => ['icon' => 'ti-star-filled','label' => 'Populer'],
                        ];
                    @endphp
                    <div class="divide-y divide-gray-200">
                        @foreach($allComments as $idx => $c)
                            @php
                                $tier = match (true) {
                                    $c->votes_earned >= 1000 => 'mvp',
                                    $c->votes_earned >= 500  => 'legend',
                                    $c->votes_earned >= 100  => 'elite',
                                    $c->votes_earned >= 50   => 'hot',
                                    $c->votes_earned >= 10   => 'populer',
                                    default => null,
                                };
                            @endphp
                            <div class="px-5 py-4 animate-fade-slide" style="animation-delay: {{ $idx * 40 }}ms;">
                                <div class="cw-comment">
                                <div class="flex items-start gap-3">
                                    <span class="flex h-8 w-8 items-center justify-center rounded-full bg-primary/10 text-primary shrink-0 text-xs font-bold">
                                        {{ strtoupper(substr($c->voter_name, 0, 1)) }}
                                    </span>
                                    <div class="flex-1 min-w-0" style="max-width: 100%;">
                                        <div class="flex items-center justify-between gap-2">
                                            <span class="text-xs font-bold text-gray-800 truncate">{{ $c->voter_name }}</span>
                                            <span class="flex items-center gap-1.5 shrink-0">
                                                @if($tier)
                                                    <span class="cw-badge cw-badge--{{ $tier }}">
                                                        <i class="ti {{ $cwTiers[$tier]['icon'] }}"></i> {{ $cwTiers[$tier]['label'] }}
                                                    </span>
                                                @endif
                                                <span class="text-[10px] font-bold text-amber-600"><i class="ti ti-heart-filled text-[9px]"></i> {{ number_format($c->votes_earned, 0, ',', '.') }}</span>
                                                <span class="text-[9px] text-gray-500 whitespace-nowrap">{{ $c->paid_at?->diffForHumans() }}</span>
                                            </span>
                                        </div>
                                        <p class="text-xs text-gray-600 mt-1 leading-relaxed mb-0 break-words" style="word-break: break-word;">
                                            &ldquo;{{ $c->comment }}&rdquo;
                                        </p>
                                        @if($c->registration)
                                            <span class="text-[10px] text-primary font-medium mt-1 block">
                                                <i class="ti ti-school text-[9px]"></i> {{ $c->registration->display_name }}
                                            </span>
                                        @endif
                                    </div>
                                </div>
                                </div>
                            </div>
                        @endforeach
                    </div>
                    @else
                        <div class="p-8 text-center">
                            <p class="text-sm text-gray-500">Belum ada komentar.</p>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    @endif

</div>
