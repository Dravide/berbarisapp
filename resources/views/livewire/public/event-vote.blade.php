<div class="min-h-screen bg-surface" x-data="{ showMobileForm: false }">

    <section class="border-b-4 border-secondary bg-white py-7 md:py-9">
        <div class="container-landing">
            <nav class="mb-2.5 flex items-center gap-1.5 text-xs font-medium text-on-surface-variant" aria-label="Breadcrumb">
                <a href="{{ event_url($eventner, 'detail') }}" class="text-primary hover:underline text-decoration-none">Beranda Event</a>
                <i class="ti ti-chevron-right text-outline" aria-hidden="true"></i>
                <span>Voting Favorit</span>
            </nav>

            <div class="flex flex-col gap-5 lg:flex-row lg:items-end lg:justify-between">
                <div>
                    @if($view === 'closed')
                        <span class="mb-2 inline-flex items-center gap-1.5 rounded-full bg-surface-container-high px-3 py-0.5 text-xs font-bold text-on-surface-variant">
                            <i class="ti ti-trophy text-primary"></i>
                            Voting Telah Berakhir
                        </span>
                        <h1 class="font-display text-2xl font-extrabold tracking-tight text-deep-slate sm:text-3xl md:text-4xl leading-tight">
                            Hasil Akhir Voting
                        </h1>
                        <p class="mt-2 text-xs font-medium text-on-surface-variant sm:text-sm max-w-2xl">
                            Rekapitulasi suara resmi untuk event <strong class="font-semibold text-deep-slate">{{ $eventner->nama_event }}</strong>.
                            @if($eventner->vote_end)
                                Ditutup pada {{ \Carbon\Carbon::parse($eventner->vote_end)->translatedFormat('d F Y, H:i') }} WIB.
                            @endif
                        </p>
                    @else
                        <span class="mb-2 inline-flex items-center gap-1.5 rounded-full bg-secondary/30 px-3 py-0.5 text-xs font-bold text-[#2c4703]">
                            <i class="ti ti-thumb-up"></i>
                            Voting Digital
                        </span>
                        <h1 class="font-display text-2xl font-extrabold tracking-tight text-deep-slate sm:text-3xl md:text-4xl leading-tight">
                            Dukung Tim Jagoan Anda!
                        </h1>
                        <p class="mt-2 text-xs font-medium text-on-surface-variant sm:text-sm max-w-2xl">
                            Setiap vote sangat berarti untuk menentukan juara terfavorit di event <strong class="font-semibold text-deep-slate">{{ $eventner->nama_event }}</strong>.
                        </p>
                    @endif
                </div>

                <div class="flex flex-col items-start gap-3 sm:flex-row sm:items-center lg:items-end">
                    {{-- Countdown Timer Voting --}}
                    @if($eventner->vote_active && $eventner->vote_start && \Carbon\Carbon::parse($eventner->vote_start)->isFuture())
                        <div class="rounded-2xl border border-outline-variant/60 bg-surface-container-low px-4 py-3"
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
                            <span class="mb-2 block text-center font-mono text-[10px] font-semibold uppercase tracking-wider text-on-surface-variant">
                                <i class="ti ti-clock-play me-1"></i> Voting Dimulai Dalam
                            </span>
                            <div class="grid grid-cols-4 gap-2">
                                <div class="rounded-lg border border-outline-variant/40 bg-white px-2.5 py-1.5 text-center">
                                    <span class="block font-mono text-base font-extrabold leading-tight text-deep-slate" x-text="days">00</span>
                                    <span class="text-[9px] font-semibold uppercase text-on-surface-variant">Hari</span>
                                </div>
                                <div class="rounded-lg border border-outline-variant/40 bg-white px-2.5 py-1.5 text-center">
                                    <span class="block font-mono text-base font-extrabold leading-tight text-deep-slate" x-text="hours">00</span>
                                    <span class="text-[9px] font-semibold uppercase text-on-surface-variant">Jam</span>
                                </div>
                                <div class="rounded-lg border border-outline-variant/40 bg-white px-2.5 py-1.5 text-center">
                                    <span class="block font-mono text-base font-extrabold leading-tight text-deep-slate" x-text="minutes">00</span>
                                    <span class="text-[9px] font-semibold uppercase text-on-surface-variant">Mnt</span>
                                </div>
                                <div class="rounded-lg border border-outline-variant/40 bg-white px-2.5 py-1.5 text-center">
                                    <span class="block font-mono text-base font-extrabold leading-tight text-deep-slate" x-text="seconds">00</span>
                                    <span class="text-[9px] font-semibold uppercase text-on-surface-variant">Det</span>
                                </div>
                            </div>
                        </div>
                    @elseif($eventner->vote_active && $eventner->vote_end && \Carbon\Carbon::parse($eventner->vote_end)->isFuture())
                        <div class="rounded-2xl border border-outline-variant/60 bg-surface-container-low px-4 py-3"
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
                            <span class="mb-2 block text-center font-mono text-[10px] font-semibold uppercase tracking-wider text-on-surface-variant">
                                <i class="ti ti-clock-hour-4 me-1"></i> Voting Berakhir Dalam
                            </span>
                            <div class="grid grid-cols-4 gap-2">
                                <div class="rounded-lg border border-outline-variant/40 bg-white px-2.5 py-1.5 text-center">
                                    <span class="block font-mono text-base font-extrabold leading-tight text-red-600" x-text="days">00</span>
                                    <span class="text-[9px] font-semibold uppercase text-on-surface-variant">Hari</span>
                                </div>
                                <div class="rounded-lg border border-outline-variant/40 bg-white px-2.5 py-1.5 text-center">
                                    <span class="block font-mono text-base font-extrabold leading-tight text-red-600" x-text="hours">00</span>
                                    <span class="text-[9px] font-semibold uppercase text-on-surface-variant">Jam</span>
                                </div>
                                <div class="rounded-lg border border-outline-variant/40 bg-white px-2.5 py-1.5 text-center">
                                    <span class="block font-mono text-base font-extrabold leading-tight text-red-600" x-text="minutes">00</span>
                                    <span class="text-[9px] font-semibold uppercase text-on-surface-variant">Mnt</span>
                                </div>
                                <div class="rounded-lg border border-outline-variant/40 bg-white px-2.5 py-1.5 text-center">
                                    <span class="block font-mono text-base font-extrabold leading-tight text-red-600" x-text="seconds">00</span>
                                    <span class="text-[9px] font-semibold uppercase text-on-surface-variant">Det</span>
                                </div>
                            </div>
                        </div>
                    @endif

                    <a href="{{ event_url($eventner, 'detail') }}" class="btn-ghost text-xs py-2.5 px-4 leading-normal inline-flex items-center gap-1.5 text-decoration-none shrink-0">
                        <i class="ti ti-arrow-left"></i> Kembali Ke Detail Event
                    </a>
                </div>
            </div>
        </div>
    </section>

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
                @php
                    $allCategories = $this->closedVoteResults;
                    $hasSelectedCat = $selectedCategoryId && $allCategories->contains('id', (int) $selectedCategoryId);
                    $initialClosedCat = $hasSelectedCat ? (string) $selectedCategoryId : 'all';
                    $totalClosedParticipants = $allCategories->sum(fn ($c) => $c->registrations->count());
                @endphp

                <div class="pb-12" x-data="{ activeCat: '{{ $initialClosedCat }}' }">
                    {{-- Arena Summary Board --}}
                    <div class="rounded-2xl bg-[#0b1120] text-white border border-white/10 border-b-4 border-b-secondary p-5 sm:p-6 mb-6 arena-enter">
                        <div class="flex flex-wrap items-start justify-between gap-4 mb-5">
                            <div class="flex items-start gap-3.5 min-w-0">
                                <div class="flex h-11 w-11 items-center justify-center rounded-xl bg-white/10 border border-white/15 text-secondary shrink-0">
                                    <i class="ti ti-lock text-xl" aria-hidden="true"></i>
                                </div>
                                <div class="min-w-0">
                                    <div class="flex flex-wrap items-center gap-2 mb-1">
                                        <h2 class="font-display text-lg sm:text-xl font-extrabold text-white m-0">Voting Telah Berakhir</h2>
                                        <span class="inline-flex items-center rounded-full bg-white/10 border border-white/15 px-2.5 py-0.5 text-[11px] font-bold text-secondary">
                                            Hasil Resmi
                                        </span>
                                    </div>
                                    <p class="text-xs sm:text-sm text-white/75 m-0">
                                        Berikut hasil akhir voting. Terima kasih kepada seluruh pendukung yang telah berpartisipasi.
                                    </p>
                                </div>
                            </div>
                            @if($eventner->vote_end)
                                <span class="inline-flex items-center gap-1.5 text-[11px] font-semibold text-white/85 bg-white/10 px-3 py-1.5 rounded-full border border-white/15 shrink-0">
                                    <i class="ti ti-calendar-check text-secondary" aria-hidden="true"></i>
                                    <span>Ditutup {{ \Carbon\Carbon::parse($eventner->vote_end)->translatedFormat('d M Y, H:i') }} WIB</span>
                                </span>
                            @endif
                        </div>

                        <div class="grid grid-cols-3 gap-2.5 sm:gap-3">
                            <div class="rounded-xl bg-white/5 border border-white/10 p-3 sm:p-3.5">
                                <span class="text-[10px] sm:text-[11px] text-white/65 block">Kategori</span>
                                <span class="font-mono text-lg sm:text-2xl font-extrabold text-secondary">{{ $allCategories->count() }}</span>
                            </div>
                            <div class="rounded-xl bg-white/5 border border-white/10 p-3 sm:p-3.5">
                                <span class="text-[10px] sm:text-[11px] text-white/65 block">Kontingen</span>
                                <span class="font-mono text-lg sm:text-2xl font-extrabold text-white">{{ $totalClosedParticipants }}</span>
                            </div>
                            <div class="rounded-xl bg-white/5 border border-white/10 p-3 sm:p-3.5">
                                <span class="text-[10px] sm:text-[11px] text-white/65 block">Total Suara</span>
                                <span class="font-mono text-lg sm:text-2xl font-extrabold text-secondary">{{ number_format($totalEventVotes, 0, ',', '.') }}</span>
                            </div>
                        </div>
                    </div>

                    {{-- Filter Kategori (menghormati ?selectedCategoryId= dari URL) --}}
                    @if($allCategories->count() > 1)
                        <div class="flex items-center gap-2 overflow-x-auto pb-2 mb-6" role="tablist" aria-label="Filter kategori hasil akhir voting">
                            <button type="button"
                                role="tab"
                                :aria-selected="activeCat === 'all'"
                                @click="activeCat = 'all'; window.history.replaceState({}, '', '{{ event_url($eventner, 'vote') }}')"
                                :class="activeCat === 'all' ? 'bg-primary text-white border-primary' : 'bg-white text-deep-slate border-outline-variant/60 hover:border-primary/50'"
                                class="inline-flex items-center gap-1.5 rounded-xl border px-3.5 py-2 text-xs font-bold whitespace-nowrap transition cursor-pointer shrink-0">
                                <span>Semua Kategori</span>
                                <span class="font-mono text-[11px] opacity-80">({{ $allCategories->count() }})</span>
                            </button>
                            @foreach($allCategories as $catTab)
                                <button type="button"
                                    role="tab"
                                    :aria-selected="activeCat === '{{ $catTab->id }}'"
                                    @click="activeCat = '{{ $catTab->id }}'; window.history.replaceState({}, '', '{{ event_url($eventner, 'vote') }}?selectedCategoryId={{ $catTab->id }}')"
                                    :class="activeCat === '{{ $catTab->id }}' ? 'bg-primary text-white border-primary' : 'bg-white text-deep-slate border-outline-variant/60 hover:border-primary/50'"
                                    class="inline-flex items-center gap-1.5 rounded-xl border px-3.5 py-2 text-xs font-bold whitespace-nowrap transition cursor-pointer shrink-0">
                                    <span>{{ $catTab->full_name }}</span>
                                </button>
                            @endforeach
                        </div>
                    @endif

                    {{-- Hasil Akhir per Kategori --}}
                    <div class="grid gap-6">
                        @forelse($allCategories as $cat)
                            @php
                                $catParticipants = $cat->registrations->values();
                                $catTotalVotes = (int) $catParticipants->sum('total_votes');
                                $maxCatVotes = max(1, (int) ($catParticipants->first()?->total_votes ?? 0));
                                $leader = $catParticipants->get(0);
                                $second = $catParticipants->get(1);
                                $third = $catParticipants->get(2);
                                $rest = $catParticipants->slice(3);
                                $hasAnyVotes = $catTotalVotes > 0;
                            @endphp

                            <section x-show="activeCat === 'all' || activeCat === '{{ $cat->id }}'"
                                class="surface-card border border-outline-variant/60 bg-white overflow-hidden rounded-2xl arena-enter-d1">
                                {{-- Category Header --}}
                                <div class="px-5 py-4 border-b border-outline-variant/40 bg-surface-container-low flex flex-wrap items-center justify-between gap-3">
                                    <div class="min-w-0">
                                        @if($cat->parent)
                                            <span class="inline-flex items-center rounded-md bg-primary/10 px-2 py-0.5 font-mono text-[10px] font-extrabold uppercase tracking-wider text-primary mb-1">
                                                {{ $cat->parent->name }}
                                            </span>
                                        @endif
                                        <h3 class="font-display text-base sm:text-lg font-extrabold text-deep-slate m-0 leading-snug">
                                            {{ $cat->parent ? $cat->name : $cat->full_name }}
                                        </h3>
                                    </div>
                                    <div class="flex items-center gap-2 shrink-0">
                                        <span class="inline-flex items-center gap-1 rounded-lg bg-white border border-outline-variant/50 px-2.5 py-1 text-xs font-semibold text-on-surface-variant">
                                            <i class="ti ti-users text-primary" aria-hidden="true"></i>
                                            {{ $catParticipants->count() }} Kontingen
                                        </span>
                                        <span class="inline-flex items-center gap-1 rounded-lg bg-primary/10 px-2.5 py-1 font-mono text-xs font-extrabold text-primary">
                                            {{ number_format($catTotalVotes, 0, ',', '.') }} suara
                                        </span>
                                    </div>
                                </div>

                                @if($catParticipants->isNotEmpty())
                                    <div class="p-4 sm:p-5">
                                        {{-- Top 3 Final Podium --}}
                                        <div class="grid gap-3 md:grid-cols-12 items-stretch">
                                            {{-- #1 Juara Favorit Spotlight --}}
                                            @if($leader)
                                                @php
                                                    $leaderVotes = (int) ($leader->total_votes ?? 0);
                                                    $leaderPct = $hasAnyVotes ? round(($leaderVotes / $catTotalVotes) * 100, 1) : 0;
                                                    $leadMargin = $second ? max(0, $leaderVotes - (int) ($second->total_votes ?? 0)) : 0;
                                                @endphp
                                                <div class="{{ $second ? 'md:col-span-6' : 'md:col-span-12' }} min-w-0 rounded-xl bg-[#0b1120] text-white border border-white/15 border-b-4 border-b-secondary p-4 sm:p-5 flex flex-col justify-between gap-4">
                                                    <div class="flex items-center justify-between gap-2">
                                                        <span class="inline-flex items-center gap-1 rounded-md bg-secondary text-slate-900 px-2.5 py-0.5 font-mono text-[11px] font-extrabold">
                                                            <i class="ti ti-trophy text-xs" aria-hidden="true"></i>
                                                            #01 TERFAVORIT
                                                        </span>
                                                        @if($second && $leadMargin > 0)
                                                            <span class="text-[11px] font-semibold text-secondary">
                                                                +{{ number_format($leadMargin, 0, ',', '.') }} unggul
                                                            </span>
                                                        @endif
                                                    </div>

                                                    <div class="flex items-center gap-3.5 min-w-0">
                                                        @if($leader->logo_sekolah)
                                                            <img src="{{ asset('storage/' . $leader->logo_sekolah) }}" alt="Logo {{ $leader->display_name }}" width="56" height="56" class="h-14 w-14 rounded-xl object-cover border border-white/20 shrink-0">
                                                        @else
                                                            <div class="flex h-14 w-14 items-center justify-center rounded-xl bg-white/10 text-secondary border border-white/15 shrink-0">
                                                                <i class="ti ti-school text-2xl" aria-hidden="true"></i>
                                                            </div>
                                                        @endif
                                                        <div class="min-w-0 flex-1">
                                                            <h4 class="font-display text-base sm:text-lg font-extrabold text-white leading-snug line-clamp-2 m-0 break-words">
                                                                {{ $leader->display_name }}
                                                            </h4>
                                                            <span class="text-xs text-white/65 block truncate mt-0.5">
                                                                Pelatih: {{ $leader->nama_pelatih ?: '-' }}
                                                            </span>
                                                        </div>
                                                    </div>

                                                    <div class="pt-3 border-t border-white/10 flex items-end justify-between gap-3">
                                                        <div>
                                                            <span class="font-mono text-2xl font-extrabold text-white leading-none">{{ number_format($leaderVotes, 0, ',', '.') }}</span>
                                                            <span class="text-xs text-white/65 ml-1">suara</span>
                                                        </div>
                                                        @if($hasAnyVotes)
                                                            <span class="font-mono text-xs font-bold text-secondary">{{ $leaderPct }}% total</span>
                                                        @endif
                                                    </div>
                                                </div>
                                            @endif

                                            {{-- #2 & #3 Podium --}}
                                            @if($second || $third)
                                                <div class="md:col-span-6 min-w-0 flex flex-col gap-3 justify-between">
                                                    @foreach([$second, $third] as $idx => $runner)
                                                        @if($runner)
                                                            @php
                                                                $pos = $idx + 2;
                                                                $runnerVotes = (int) ($runner->total_votes ?? 0);
                                                                $runnerShare = $hasAnyVotes ? round(($runnerVotes / $catTotalVotes) * 100, 1) : 0;
                                                                $barPct = $hasAnyVotes ? min(100, round(($runnerVotes / $maxCatVotes) * 100)) : 0;
                                                            @endphp
                                                            <div class="rounded-xl bg-surface-container-low border border-outline-variant/50 p-4 min-w-0 flex-1 flex flex-col justify-between gap-3">
                                                                <div class="flex items-center gap-3 min-w-0">
                                                                    <span class="font-mono text-xs font-extrabold px-2.5 py-1 rounded-lg shrink-0 {{ $pos === 2 ? 'bg-slate-800 text-white' : 'bg-primary/15 text-primary' }}">
                                                                        #0{{ $pos }}
                                                                    </span>
                                                                    @if($runner->logo_sekolah)
                                                                        <img src="{{ asset('storage/' . $runner->logo_sekolah) }}" alt="Logo {{ $runner->display_name }}" width="40" height="40" class="h-10 w-10 rounded-lg object-cover border border-outline-variant/40 shrink-0">
                                                                    @else
                                                                        <div class="flex h-10 w-10 items-center justify-center rounded-lg bg-white text-primary border border-outline-variant/40 shrink-0">
                                                                            <i class="ti ti-school text-lg" aria-hidden="true"></i>
                                                                        </div>
                                                                    @endif
                                                                    <div class="min-w-0 flex-1">
                                                                        <h4 class="font-display text-sm font-extrabold text-deep-slate truncate m-0">{{ $runner->display_name }}</h4>
                                                                        <span class="text-[11px] text-on-surface-variant block truncate">
                                                                            Pelatih: {{ $runner->nama_pelatih ?: '-' }}
                                                                        </span>
                                                                    </div>
                                                                    <div class="text-right shrink-0">
                                                                        <div class="font-mono text-sm sm:text-base font-extrabold text-primary leading-tight">
                                                                            {{ number_format($runnerVotes, 0, ',', '.') }}
                                                                        </div>
                                                                        <div class="text-[10px] font-semibold text-on-surface-variant">
                                                                            @if($hasAnyVotes) {{ $runnerShare }}% @else suara @endif
                                                                        </div>
                                                                    </div>
                                                                </div>
                                                                <div class="h-1.5 w-full rounded-full bg-outline-variant/30 overflow-hidden">
                                                                    <div class="h-full rounded-full {{ $pos === 2 ? 'bg-slate-700' : 'bg-primary' }}" style="width: {{ $barPct }}%"></div>
                                                                </div>
                                                            </div>
                                                        @endif
                                                    @endforeach
                                                </div>
                                            @endif
                                        </div>
                                    </div>

                                    {{-- Peringkat 4 ke bawah --}}
                                    @if($rest->isNotEmpty())
                                        <details class="border-t border-outline-variant/40" {{ $hasSelectedCat && (int) $selectedCategoryId === (int) $cat->id ? 'open' : '' }}>
                                            <summary class="px-5 py-3.5 text-xs sm:text-sm font-bold text-primary cursor-pointer hover:bg-primary/5 flex items-center justify-between gap-2 select-none">
                                                <span class="inline-flex items-center gap-2">
                                                    <i class="ti ti-list-numbers text-base" aria-hidden="true"></i>
                                                    Lihat peringkat lengkap ({{ $catParticipants->count() }} kontingen)
                                                </span>
                                                <i class="ti ti-chevron-down text-xs details-arrow" aria-hidden="true"></i>
                                            </summary>
                                            <div class="divide-y divide-outline-variant/25 border-t border-outline-variant/30">
                                                @foreach($rest as $p)
                                                    @php
                                                        $rankNum = $loop->index + 4;
                                                        $pVotes = (int) ($p->total_votes ?? 0);
                                                        $pBar = $hasAnyVotes ? min(100, round(($pVotes / $maxCatVotes) * 100)) : 0;
                                                    @endphp
                                                    <div class="px-5 py-3 flex items-center gap-3 hover:bg-surface-container-low/60 transition">
                                                        <span class="font-mono text-xs font-bold text-on-surface-variant w-8 shrink-0">
                                                            #{{ str_pad($rankNum, 2, '0', STR_PAD_LEFT) }}
                                                        </span>
                                                        @if($p->logo_sekolah)
                                                            <img src="{{ asset('storage/' . $p->logo_sekolah) }}" alt="" width="32" height="32" class="h-8 w-8 rounded-lg object-cover border border-outline-variant/30 shrink-0">
                                                        @else
                                                            <div class="flex h-8 w-8 items-center justify-center rounded-lg bg-surface-container text-on-surface-variant shrink-0">
                                                                <i class="ti ti-school text-sm" aria-hidden="true"></i>
                                                            </div>
                                                        @endif
                                                        <div class="min-w-0 flex-1">
                                                            <div class="font-semibold text-xs sm:text-sm text-deep-slate truncate">{{ $p->display_name }}</div>
                                                            <div class="mt-1 h-1 w-full max-w-[200px] rounded-full bg-outline-variant/30 overflow-hidden">
                                                                <div class="h-full rounded-full bg-primary/60" style="width: {{ $pBar }}%"></div>
                                                            </div>
                                                        </div>
                                                        <div class="text-right shrink-0">
                                                            <span class="font-mono text-xs sm:text-sm font-extrabold text-deep-slate">{{ number_format($pVotes, 0, ',', '.') }}</span>
                                                            <span class="text-[11px] text-on-surface-variant ml-0.5">suara</span>
                                                        </div>
                                                    </div>
                                                @endforeach
                                            </div>
                                        </details>
                                    @endif
                                @else
                                    <div class="p-8 text-center">
                                        <i class="ti ti-inbox text-3xl text-on-surface-variant/60 block mb-2" aria-hidden="true"></i>
                                        <p class="text-sm text-on-surface-variant m-0">Belum ada kontingen terdaftar pada kategori ini.</p>
                                    </div>
                                @endif
                            </section>
                        @empty
                            <div class="surface-card p-10 text-center">
                                <i class="ti ti-inbox text-4xl text-on-surface-variant/60 block mb-2" aria-hidden="true"></i>
                                <p class="text-sm font-semibold text-on-surface-variant m-0">Tidak ada kategori voting pada event ini.</p>
                            </div>
                        @endforelse
                    </div>

                    {{-- Top 10 Pendukung (Apresiasi) --}}
                    @php $closedTopSupporters = $this->topSupporters; @endphp
                    @if($closedTopSupporters->isNotEmpty())
                        <div class="surface-card mt-8 border border-outline-variant/50 bg-white overflow-hidden rounded-2xl">
                            <div class="px-5 py-4 border-b border-outline-variant/30 bg-surface-container-low flex flex-wrap items-center justify-between gap-2">
                                <h3 class="font-display text-sm sm:text-base font-extrabold text-deep-slate inline-flex items-center gap-2 m-0">
                                    <i class="ti ti-medal-2 text-primary text-lg" aria-hidden="true"></i>
                                    Top 10 Pendukung Terbanyak
                                </h3>
                                <span class="text-[11px] font-semibold text-on-surface-variant">Semua kategori</span>
                            </div>
                            <div class="divide-y divide-outline-variant/25">
                                @foreach($closedTopSupporters as $sup)
                                    <div class="px-5 py-3 flex items-center justify-between gap-3">
                                        <div class="flex items-center gap-3 min-w-0">
                                            <span class="font-mono text-xs font-extrabold px-2 py-0.5 rounded-md shrink-0 {{ $loop->iteration === 1 ? 'bg-secondary text-slate-900' : ($loop->iteration <= 3 ? 'bg-primary/15 text-primary' : 'bg-surface-container text-on-surface-variant') }}">
                                                #{{ str_pad($loop->iteration, 2, '0', STR_PAD_LEFT) }}
                                            </span>
                                            <div class="min-w-0">
                                                <div class="text-xs sm:text-sm font-bold text-deep-slate truncate">{{ $sup->voter_name ?: 'Pendukung' }}</div>
                                                <div class="text-[11px] text-on-surface-variant">{{ $sup->total_transactions }} kali dukungan</div>
                                            </div>
                                        </div>
                                        <div class="text-right shrink-0">
                                            <span class="font-mono text-xs sm:text-sm font-extrabold text-primary">{{ number_format($sup->total_votes, 0, ',', '.') }}</span>
                                            <span class="text-[11px] text-on-surface-variant ml-0.5">suara</span>
                                        </div>
                                    </div>
                                @endforeach
                            </div>
                        </div>
                    @endif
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
                        {{-- VIEW A: Arena Category Selection --}}
                        <div class="rounded-2xl bg-[#0b1120] text-white border border-white/10 border-b-4 border-b-secondary p-5 mb-6 arena-enter">
                            <div class="flex flex-wrap items-center justify-between gap-3 mb-4">
                                <h2 class="font-display text-lg font-extrabold text-white inline-flex items-center gap-2 m-0">
                                    <span class="h-2 w-2 rounded-full bg-secondary animate-pulse"></span>
                                    Pilih Arena Kategori Lomba
                                </h2>
                                @if($eventner->vote_active && $eventner->vote_end && \Carbon\Carbon::parse($eventner->vote_end)->isFuture())
                                    <span class="inline-flex items-center gap-1.5 text-[11px] font-semibold text-white/85 bg-white/10 px-3 py-1 rounded-full border border-white/15">
                                        <i class="ti ti-clock-hour-4 text-secondary"></i>
                                        <span>Batas: <strong class="text-white">{{ \Carbon\Carbon::parse($eventner->vote_end)->translatedFormat('d M Y, H:i') }} WIB</strong></span>
                                    </span>
                                @endif
                            </div>
                            <div class="grid grid-cols-3 gap-2.5 sm:gap-3">
                                <div class="rounded-xl bg-white/5 border border-white/10 p-3">
                                    <span class="text-[10px] sm:text-[11px] text-white/65 block">Kategori</span>
                                    <span class="font-mono text-lg sm:text-xl font-extrabold text-secondary">{{ $categories->count() }}</span>
                                </div>
                                <div class="rounded-xl bg-white/5 border border-white/10 p-3">
                                    <span class="text-[10px] sm:text-[11px] text-white/65 block">Kontingen</span>
                                    <span class="font-mono text-lg sm:text-xl font-extrabold text-white">{{ $categories->sum('registrations_count') }}</span>
                                </div>
                                <div class="rounded-xl bg-white/5 border border-white/10 p-3">
                                    <span class="text-[10px] sm:text-[11px] text-white/65 block">Total Suara</span>
                                    <span class="font-mono text-lg sm:text-xl font-extrabold text-secondary">{{ number_format($totalEventVotes, 0, ',', '.') }}</span>
                                </div>
                            </div>
                        </div>

                        <div class="grid gap-4 grid-cols-1 sm:grid-cols-2 arena-enter-d1">
                            @foreach($categories as $cat)
                                @php
                                    $st = $categoryStats->get($cat->id, ['total_votes' => 0, 'leader_name' => null, 'leader_votes' => 0]);
                                @endphp
                                <div wire:click="selectCategory({{ $cat->id }})"
                                     class="surface-card surface-card-hover min-w-0 p-5 cursor-pointer border border-outline-variant/60 flex flex-col justify-between gap-3.5 transition hover:-translate-y-0.5">
                                    <div>
                                        <div class="flex items-center justify-between gap-2 mb-2">
                                            <span class="inline-flex items-center rounded-md bg-primary/10 px-2.5 py-0.5 font-mono text-[11px] font-extrabold text-primary">
                                                {{ $cat->parent?->name ?? 'KATEGORI' }}
                                            </span>
                                            <span class="font-mono text-xs font-bold text-on-surface-variant">{{ $cat->registrations_count }} Kontingen</span>
                                        </div>
                                        <h4 class="font-display text-base sm:text-lg font-extrabold text-deep-slate leading-snug m-0 break-words">
                                            {{ $cat->parent ? $cat->name : $cat->full_name }}
                                        </h4>
                                    </div>

                                    <div class="rounded-xl bg-surface-container-low border border-outline-variant/40 px-3.5 py-2.5">
                                        <span class="text-[10px] font-bold uppercase tracking-wider text-on-surface-variant block">Memimpin Sementara</span>
                                        @if($st['leader_name'])
                                            <div class="flex items-center justify-between gap-2 mt-0.5 min-w-0">
                                                <strong class="text-xs font-bold text-deep-slate truncate">#01 {{ $st['leader_name'] }}</strong>
                                                <span class="font-mono text-xs font-extrabold text-primary shrink-0">{{ number_format($st['leader_votes'], 0, ',', '.') }}</span>
                                            </div>
                                        @else
                                            <span class="text-xs text-on-surface-variant/80 block mt-0.5">Belum ada suara — jadilah yang pertama!</span>
                                        @endif
                                    </div>

                                    <div class="flex items-center justify-between gap-2 pt-2 border-t border-dashed border-outline-variant/50">
                                        <span class="font-mono text-xs font-bold text-primary">{{ number_format($st['total_votes'], 0, ',', '.') }} total suara</span>
                                        <span class="rounded-lg bg-primary text-white px-3 py-1.5 text-xs font-bold inline-flex items-center gap-1 shrink-0">
                                            Masuk Arena <i class="ti ti-arrow-right text-xs"></i>
                                        </span>
                                    </div>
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
                        {{-- VIEW B: Participants list (Editorial Matchday Standings — distinct from classic podium) --}}
                        @php
                            $top3 = $participants->values()->take(3);
                            $leader = $top3->get(0);
                            $second = $top3->get(1);
                            $third = $top3->get(2);
                            $maxVotes = max(1, (int) ($leader->total_votes ?? 1));
                        @endphp

                        {{-- Top Navigation & Deadline --}}
                        <div class="flex items-center justify-between flex-wrap gap-3 mb-5 arena-enter">
                            <div class="flex items-center gap-2.5 min-w-0">
                                <button wire:click="backToCategories" class="inline-flex h-9 items-center gap-1.5 rounded-xl border border-outline-variant/60 bg-white px-3 text-xs font-bold text-deep-slate hover:border-primary hover:text-primary transition cursor-pointer shrink-0">
                                    <i class="ti ti-arrow-left text-sm"></i>
                                    <span>Semua Kategori</span>
                                </button>
                                <span class="text-xs font-bold text-primary truncate">{{ $selectedCategory?->full_name }}</span>
                            </div>
                            @if($eventner->vote_active && $eventner->vote_end && \Carbon\Carbon::parse($eventner->vote_end)->isFuture())
                                <span class="inline-flex items-center gap-1.5 text-xs font-semibold text-on-surface-variant bg-surface-container-low px-3 py-1.5 rounded-full border border-outline-variant/40">
                                    <i class="ti ti-clock-hour-4 text-primary"></i>
                                    <span>Tutup: <strong class="text-deep-slate">{{ \Carbon\Carbon::parse($eventner->vote_end)->translatedFormat('d M Y, H:i') }} WIB</strong></span>
                                </span>
                            @endif
                        </div>

                        {{-- ========== MATCHDAY LIVE STANDINGS BOARD (Top 3) ========== --}}
                        @if(!$search && $top3->isNotEmpty())
                            @php
                                $leader = $top3->values()->get(0);
                                $second = $top3->values()->get(1);
                                $third = $top3->values()->get(2);
                            @endphp
                            <div class="rounded-2xl mb-6 bg-[#0b1120] text-white border border-white/10 border-b-4 border-b-secondary p-4 sm:p-6 shadow-lg arena-enter">
                                <div class="flex items-center justify-between gap-2 mb-4">
                                    <span class="inline-flex items-center gap-1.5 text-xs font-bold uppercase tracking-wider text-secondary">
                                        <i class="ti ti-chart-bar text-sm"></i> Klasemen Sementara Top 3
                                    </span>
                                    <span class="text-[11px] text-white/60 font-medium">{{ $participants->count() }} kontingen</span>
                                </div>

                                <div class="grid gap-3 md:grid-cols-12 items-stretch">
                                    {{-- #1 Leader Spotlight --}}
                                    @if($leader)
                                        @php $leadMargin = $second ? max(0, (int) $leader->total_votes - (int) $second->total_votes) : 0; @endphp
                                        <div wire:click="selectTeam({{ $leader->id }})"
                                             class="md:col-span-6 min-w-0 rounded-xl bg-white/8 hover:bg-white/12 border p-4 cursor-pointer transition flex flex-col justify-between gap-3 {{ $selectedRegistrationId == $leader->id ? 'border-secondary ring-2 ring-secondary/40' : 'border-white/15' }}">
                                            <div class="flex items-start justify-between gap-2">
                                                <span class="inline-flex items-center gap-1 rounded-md bg-secondary text-slate-900 px-2 py-0.5 font-mono text-[11px] font-extrabold">
                                                    #01 MEMIMPIN
                                                </span>
                                                @if($second && $leadMargin > 0)
                                                    <span class="text-[11px] font-semibold text-secondary">+{{ number_format($leadMargin, 0, ',', '.') }} unggul</span>
                                                @endif
                                            </div>
                                            <div class="flex items-center gap-3 min-w-0">
                                                @if($leader->logo_sekolah)
                                                    <img src="{{ asset('storage/' . $leader->logo_sekolah) }}" alt="" class="h-14 w-14 rounded-xl object-cover border border-white/20 shrink-0">
                                                @else
                                                    <div class="flex h-14 w-14 items-center justify-center rounded-xl bg-white/10 text-secondary border border-white/15 shrink-0">
                                                        <i class="ti ti-school text-2xl"></i>
                                                    </div>
                                                @endif
                                                <div class="min-w-0 flex-1">
                                                    <h3 class="font-display text-base font-extrabold text-white leading-snug line-clamp-2 m-0 break-words">{{ $leader->display_name }}</h3>
                                                    <span class="text-xs text-white/65 block truncate mt-0.5">Pelatih: {{ $leader->nama_pelatih ?? '—' }}</span>
                                                </div>
                                            </div>
                                            <div class="flex items-center justify-between pt-2 border-t border-white/10">
                                                <div>
                                                    <span class="font-mono text-xl font-extrabold text-white">{{ number_format($leader->total_votes ?? 0, 0, ',', '.') }}</span>
                                                    <span class="text-[11px] text-white/60 ml-1">suara</span>
                                                </div>
                                                <span class="rounded-lg px-2.5 py-1 text-xs font-bold {{ $selectedRegistrationId == $leader->id ? 'bg-secondary text-slate-900' : 'bg-white/15 text-white' }}">
                                                    {{ $selectedRegistrationId == $leader->id ? 'Dipilih ✓' : 'Pilih Tim' }}
                                                </span>
                                            </div>
                                        </div>
                                    @endif

                                    {{-- #2 & #3 Challengers --}}
                                    <div class="md:col-span-6 min-w-0 flex flex-col gap-3 justify-between">
                                        @foreach([$second, $third] as $idx => $challenger)
                                            @if($challenger)
                                                @php
                                                    $pos = $idx + 2;
                                                    $gap = max(0, (int) ($leader->total_votes ?? 0) - (int) $challenger->total_votes);
                                                    $pct = min(100, round(((int) $challenger->total_votes / $maxVotes) * 100));
                                                @endphp
                                                <div wire:click="selectTeam({{ $challenger->id }})"
                                                     class="rounded-xl bg-white/5 hover:bg-white/10 border p-3.5 cursor-pointer transition min-w-0 {{ $selectedRegistrationId == $challenger->id ? 'border-secondary ring-2 ring-secondary/40' : 'border-white/10' }}">
                                                    <div class="flex items-center gap-3 min-w-0">
                                                        <span class="font-mono text-xs font-extrabold px-2 py-1 rounded-md shrink-0 {{ $pos === 2 ? 'bg-slate-200 text-slate-900' : 'bg-sky-300 text-slate-900' }}">
                                                            #0{{ $pos }}
                                                        </span>
                                                        @if($challenger->logo_sekolah)
                                                            <img src="{{ asset('storage/' . $challenger->logo_sekolah) }}" alt="" class="h-10 w-10 rounded-lg object-cover border border-white/15 shrink-0">
                                                        @else
                                                            <div class="flex h-10 w-10 items-center justify-center rounded-lg bg-white/10 text-white/75 border border-white/15 shrink-0">
                                                                <i class="ti ti-school text-lg"></i>
                                                            </div>
                                                        @endif
                                                        <div class="min-w-0 flex-1">
                                                            <h4 class="text-xs sm:text-sm font-bold text-white truncate m-0">{{ $challenger->display_name }}</h4>
                                                            <span class="text-[11px] text-white/60 block truncate">
                                                                {{ number_format($challenger->total_votes ?? 0, 0, ',', '.') }} suara
                                                                @if($gap > 0) &middot; selisih {{ number_format($gap, 0, ',', '.') }} @endif
                                                            </span>
                                                        </div>
                                                        <span class="rounded-lg px-2 py-1 text-[11px] font-bold shrink-0 {{ $selectedRegistrationId == $challenger->id ? 'bg-secondary text-slate-900' : 'bg-white/10 text-white/90' }}">
                                                            {{ $selectedRegistrationId == $challenger->id ? 'Dipilih ✓' : 'Pilih' }}
                                                        </span>
                                                    </div>
                                                    <div class="mt-2.5 h-1.5 w-full rounded-full bg-white/10 overflow-hidden">
                                                        <div class="h-full rounded-full {{ $pos === 2 ? 'bg-slate-300' : 'bg-sky-400' }}" style="width: {{ $pct }}%"></div>
                                                    </div>
                                                </div>
                                            @endif
                                        @endforeach
                                    </div>
                                </div>
                            </div>
                        @endif

                        {{-- ========== FAN CARDS GRID ========== --}}
                        <div class="surface-card overflow-hidden arena-enter-d1">
                            <div class="p-4 sm:px-5 border-b border-outline-variant/40 bg-surface-container-low flex flex-col sm:flex-row sm:items-center justify-between gap-3">
                                <div class="flex items-center gap-2 min-w-0">
                                    <h3 class="font-display text-base font-bold text-deep-slate m-0">Arena Kontingen</h3>
                                    <span class="chip py-0.5 px-2.5 text-xs font-bold leading-normal">{{ $participants->count() }}</span>
                                </div>
                                <div class="relative w-full sm:w-64">
                                    <i class="ti ti-search absolute left-3 top-1/2 -translate-y-1/2 text-on-surface-variant text-sm pointer-events-none"></i>
                                    <input type="text" wire:model.live.debounce.300ms="search" placeholder="Cari sekolah / kontingen..." class="w-full rounded-xl border border-outline-variant/50 bg-white pl-9 pr-3 py-2 text-xs font-medium text-deep-slate focus:outline-none focus:border-primary">
                                </div>
                            </div>

                            <div class="p-4 grid gap-3 grid-cols-1 sm:grid-cols-2">
                                @forelse($participants as $reg)
                                    @php
                                        $rank = $loop->index + 1;
                                        $isSelected = $selectedRegistrationId == $reg->id;
                                    @endphp
                                    <div @if($eventner->vote_active) wire:click="selectTeam({{ $reg->id }})" @endif
                                         class="rounded-2xl border p-4 min-w-0 flex flex-col justify-between gap-3 transition duration-150 {{ $eventner->vote_active ? 'cursor-pointer hover:-translate-y-0.5' : '' }} {{ $isSelected ? 'border-primary bg-primary/5 ring-2 ring-primary/25' : 'border-outline-variant/60 bg-surface-container-lowest hover:border-primary/40' }}">
                                        <div class="flex items-center gap-3 min-w-0">
                                            <span class="font-mono text-xs font-extrabold px-2 py-1 rounded-lg shrink-0 {{ $rank === 1 ? 'bg-secondary text-slate-900' : 'bg-surface-container text-deep-slate' }}">
                                                #{{ str_pad($rank, 2, '0', STR_PAD_LEFT) }}
                                            </span>
                                            @if($reg->logo_sekolah)
                                                <img src="{{ asset('storage/' . $reg->logo_sekolah) }}" alt="" class="h-10 w-10 rounded-xl object-cover border border-outline-variant/30 shrink-0">
                                            @else
                                                <div class="flex h-10 w-10 items-center justify-center rounded-xl bg-[#0b1120] text-secondary shrink-0">
                                                    <i class="ti ti-school text-lg"></i>
                                                </div>
                                            @endif
                                            <div class="min-w-0 flex-1">
                                                <h4 class="font-display text-sm font-extrabold text-deep-slate leading-tight mb-0.5 truncate">{{ $reg->display_name }}</h4>
                                                <span class="text-[11px] text-on-surface-variant block truncate">Pelatih: {{ $reg->nama_pelatih ?? '—' }}</span>
                                            </div>
                                        </div>
                                        <div class="flex items-center justify-between gap-2 pt-2.5 border-t border-dashed border-outline-variant/50">
                                            <span class="font-mono text-xs sm:text-sm font-extrabold text-primary">
                                                {{ number_format($reg->total_votes ?? 0, 0, ',', '.') }}
                                                <span class="font-sans text-[11px] font-semibold text-on-surface-variant">suara</span>
                                            </span>
                                            @if($eventner->vote_active)
                                                <span class="rounded-lg px-3 py-1 text-xs font-bold {{ $isSelected ? 'bg-primary text-white' : 'bg-[#0b1120] text-white' }}">
                                                    {{ $isSelected ? 'Dipilih ✓' : 'Dukung' }}
                                                </span>
                                            @endif
                                        </div>
                                    </div>
                                @empty
                                    <div class="col-span-full text-center py-10 px-4">
                                        <div class="flex h-12 w-12 items-center justify-center rounded-full bg-primary/5 text-primary mx-auto mb-3">
                                            <i class="ti ti-search text-xl"></i>
                                        </div>
                                        <p class="text-sm font-semibold text-on-surface-variant mb-2">Tidak ada kontingen ditemukan.</p>
                                        <button wire:click="$set('search', '')" class="text-xs font-bold text-primary bg-transparent border-none cursor-pointer hover:underline">Hapus Pencarian</button>
                                    </div>
                                @endforelse
                            </div>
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
