@php
    /** @var \App\Models\Eventner $eventner */
    $expandableDrawer = $expandableDrawer ?? false;
    $tanggalSelesai = $eventner->tanggal_akhir ?: $eventner->tanggal;
    $sudahTerlaksana = $tanggalSelesai && \Carbon\Carbon::parse($tanggalSelesai)->endOfDay()->isPast();
    $isComingSoon = method_exists($eventner, 'isComingSoonActive') && $eventner->isComingSoonActive();
    $tanggalCarbon = $eventner->tanggal ? \Carbon\Carbon::parse($eventner->tanggal) : null;
    $openAtCarbon = $eventner->registration_open_at ? \Carbon\Carbon::parse($eventner->registration_open_at) : null;
    $regOpen = ! $sudahTerlaksana
        && ! $isComingSoon
        && ($eventner->registration_status ?? 'open') !== 'closed'
        && (! $eventner->tanggal_pendaftaran || ! \Carbon\Carbon::parse($eventner->tanggal_pendaftaran)->endOfDay()->isPast());
    $pesertaCount = $eventner->registrations_count ?? $eventner->registrations->count();
    $waitlistCount = $eventner->waitlists_count ?? 0;

    $ticketOpen = ! $sudahTerlaksana
        && ! $isComingSoon
        && (bool) $eventner->ticket_active
        && $eventner->hasTicketPrice()
        && (! $eventner->ticket_end || ! \Illuminate\Support\Carbon::parse($eventner->ticket_end)->isPast());
    $voteOpen = ! $sudahTerlaksana
        && ! $isComingSoon
        && (bool) $eventner->vote_active
        && (! $eventner->vote_end || ! \Illuminate\Support\Carbon::parse($eventner->vote_end)->isPast());
    $hasDrawer = $expandableDrawer && ($ticketOpen || $voteOpen);
    $mulaiHarga = $ticketOpen ? $eventner->startingTicketPrice() : null;
    $akhirVote = ($voteOpen && $eventner->vote_end)
        ? \Illuminate\Support\Carbon::parse($eventner->vote_end)->translatedFormat('d M Y')
        : null;
@endphp
{{-- Kartu penyelenggara — dipakai carousel section landing (#eventners) dan halaman
     daftar /eventner. Satu sumber tampilan agar tetap konsisten. --}}
<div class="surface-card surface-card-hover group h-full p-0 transition-all duration-300 hover:-translate-y-1 {{ $expandableDrawer ? 'ev-expandable' : 'flex flex-col overflow-hidden' }} {{ $sudahTerlaksana ? 'card-past hover:border-deep-slate/35' : ($isComingSoon ? '!border-dashed !border-amber-400/75 hover:!border-amber-500' : '') }}" {{ $sudahTerlaksana ? 'data-past=true' : '' }} {{ $isComingSoon ? 'data-coming-soon=true' : '' }} {{ $hasDrawer ? 'data-ev-expandable=true' : '' }}>
    <div class="{{ $expandableDrawer ? 'ev-expandable-main h-full' : 'flex h-full flex-col' }}">
    {{-- Poster banner --}}
    <a href="{{ event_url($eventner, 'detail') }}" class="card-past-media relative block aspect-[16/10] overflow-hidden bg-surface-container-low">
        @if($eventner->poster)
            <img src="{{ Storage::url($eventner->poster) }}" alt="{{ $eventner->nama_event }}" class="h-full w-full object-cover object-top transition-transform duration-500 group-hover:scale-105 {{ ($isComingSoon && $eventner->coming_soon_hide_poster) ? 'blur-md scale-110' : '' }}">
        @else
            <div class="flex h-full w-full items-center justify-center bg-gradient-to-br from-deep-slate via-[#172554] to-primary transition-transform duration-500 group-hover:scale-105">
                <span class="font-display text-4xl font-extrabold text-white/35">
                    {{ strtoupper(substr($eventner->nama_event ?? '?', 0, 1)) }}
                </span>
            </div>
        @endif

        <div class="pointer-events-none absolute inset-x-0 bottom-0 h-16 bg-gradient-to-t from-deep-slate/65 to-transparent"></div>

        @if($isComingSoon && $eventner->coming_soon_hide_poster)
            <div class="pointer-events-none absolute inset-0 flex items-center justify-center bg-deep-slate/35">
                <span class="rounded-full border border-white/25 bg-deep-slate/70 px-3 py-1 font-mono text-[10px] font-bold uppercase tracking-widest text-amber-200 backdrop-blur-sm">Teaser</span>
            </div>
        @endif

        {{-- Floating Date Stamp --}}
        @if($isComingSoon)
        <div class="absolute left-3 top-3 flex flex-col items-center rounded-xl border border-amber-300/60 bg-deep-slate/90 px-2.5 py-1.5 text-center shadow-xs backdrop-blur">
            <span class="font-mono text-[10px] font-bold uppercase leading-none text-amber-300">{{ $tanggalCarbon ? $tanggalCarbon->translatedFormat('M') : 'TBA' }}</span>
            <span class="mt-0.5 font-mono text-[10px] font-bold text-white">{{ $tanggalCarbon ? $tanggalCarbon->format('Y') : 'SOON' }}</span>
        </div>
        @elseif($tanggalCarbon)
        <div class="absolute left-3 top-3 flex flex-col items-center rounded-xl bg-white/95 px-2.5 py-1.5 text-center shadow-xs backdrop-blur">
            <span class="font-display text-sm font-extrabold leading-none {{ $sudahTerlaksana ? 'text-on-surface-variant' : 'text-deep-slate' }}">{{ $tanggalCarbon->format('d') }}</span>
            <span class="mt-0.5 font-mono text-[10px] font-bold uppercase {{ $sudahTerlaksana ? 'text-on-surface-variant' : 'text-primary' }}">{{ $tanggalCarbon->translatedFormat('M') }}</span>
        </div>
        @endif

        {{-- Status Pill kanan atas --}}
        @if($sudahTerlaksana)
        <span class="absolute right-3 top-3 inline-flex items-center gap-1 rounded-full bg-white/95 px-2.5 py-1 text-[11px] font-bold text-deep-slate shadow-xs backdrop-blur">
            <i class="ti ti-check text-xs text-primary" aria-hidden="true"></i>
            Terlaksana
        </span>
        @elseif($isComingSoon)
        <span class="absolute right-3 top-3 inline-flex items-center gap-1 rounded-full bg-amber-400 px-2.5 py-1 text-[11px] font-extrabold text-deep-slate shadow-xs">
            <i class="ti ti-clock-hour-4 text-xs" aria-hidden="true"></i>
            Segera Hadir
        </span>
        @elseif($regOpen)
        <span class="absolute right-3 top-3 inline-flex items-center gap-1.5 rounded-full bg-secondary px-2.5 py-1 text-[11px] font-bold text-deep-slate shadow-xs">
            <span class="h-1.5 w-1.5 rounded-full bg-deep-slate"></span>
            Dibuka
        </span>
        @endif

        {{-- Chip tingkat perlombaan kiri bawah --}}
        @if($eventner->tingkat_perlombaan)
        <span class="absolute bottom-3 left-3 rounded-full bg-deep-slate/85 px-2.5 py-0.5 text-[11px] font-semibold text-white backdrop-blur">{{ $eventner->tingkat_perlombaan }}</span>
        @endif
    </a>

    {{-- Body --}}
    <div class="flex flex-1 flex-col p-5">
        <div class="flex items-center justify-between gap-2">
            <p class="flex min-w-0 items-center gap-1 text-xs font-medium text-on-surface-variant">
                <span class="truncate">{{ $eventner->diselenggarakan_oleh }}</span>
                @if($eventner->is_verified)
                    <x-verified-badge size="xs" />
                @endif
            </p>
            @if($ticketOpen || $voteOpen)
                <div class="flex shrink-0 items-center gap-1">
                    @if($ticketOpen)
                        <span class="inline-flex items-center gap-0.5 rounded-md bg-primary/10 px-1.5 py-0.5 text-[10px] font-bold text-primary">
                            <i class="ti ti-ticket text-xs" aria-hidden="true"></i>Tiket
                        </span>
                    @endif
                    @if($voteOpen)
                        <span class="inline-flex items-center gap-0.5 rounded-md bg-secondary/35 px-1.5 py-0.5 text-[10px] font-bold text-[#365314]">
                            <i class="ti ti-thumb-up text-xs" aria-hidden="true"></i>Vote
                        </span>
                    @endif
                </div>
            @endif
        </div>

        <h3 class="card-past-title mt-2 line-clamp-2 font-display text-lg font-extrabold leading-snug text-deep-slate transition-colors duration-200 group-hover:text-primary"><a href="{{ event_url($eventner, 'detail') }}">{{ $eventner->nama_event }}</a></h3>

        {{-- Meta Box tonal lembut selaras dengan kartu Featured --}}
        @if($isComingSoon)
        <div class="mt-4 space-y-1.5 rounded-xl border border-amber-200/70 bg-amber-50/60 p-3 text-xs text-amber-950">
            <div class="flex items-center gap-2">
                <i class="ti ti-bell-ringing text-amber-600 shrink-0 text-sm" aria-hidden="true"></i>
                <span class="truncate font-medium">
                    @if($openAtCarbon)
                        Buka daftar: <strong>{{ $openAtCarbon->translatedFormat('d M Y') }}</strong>
                    @else
                        Pendaftaran segera dibuka
                    @endif
                </span>
            </div>
            @if($eventner->lokasi || $eventner->venue)
            <div class="flex items-center gap-2 text-on-surface-variant">
                <i class="ti ti-map-pin text-amber-600 shrink-0 text-sm" aria-hidden="true"></i>
                <span class="truncate" title="{{ $eventner->lokasi ?: $eventner->venue }}">{{ $eventner->lokasi ?: $eventner->venue }}</span>
            </div>
            @endif
        </div>
        @else
        <div class="mt-4 space-y-1.5 rounded-xl bg-surface-container-low/80 p-3 text-xs text-on-surface-variant">
            @if($tanggalCarbon)
            <div class="flex items-center gap-2">
                <i class="ti {{ $sudahTerlaksana ? 'ti-calendar-check text-on-surface-variant' : 'ti-calendar-event text-primary' }} shrink-0 text-sm" aria-hidden="true"></i>
                <span class="{{ $sudahTerlaksana ? '' : 'font-medium text-deep-slate' }}">
                    {{ $tanggalCarbon->translatedFormat('d M Y') }}@if($eventner->tanggal_akhir)<span class="text-on-surface-variant/70">&ndash;{{ \Carbon\Carbon::parse($eventner->tanggal_akhir)->translatedFormat('d M Y') }}</span>@endif
                </span>
            </div>
            @endif
            @if($eventner->lokasi || $eventner->venue)
            <div class="flex items-center gap-2">
                <i class="ti ti-map-pin {{ $sudahTerlaksana ? 'text-on-surface-variant' : 'text-primary' }} shrink-0 text-sm" aria-hidden="true"></i>
                <span class="truncate" title="{{ $eventner->lokasi ?: $eventner->venue }}">{{ $eventner->lokasi ?: $eventner->venue }}</span>
            </div>
            @endif
        </div>
        @endif

        @if($hasDrawer)
            <button type="button" data-ev-drawer-toggle aria-expanded="false"
                    class="mt-3 inline-flex min-h-[40px] w-full items-center justify-center gap-1.5 rounded-xl border border-dashed border-primary/40 bg-primary/5 px-3 text-xs font-bold text-primary transition hover:bg-primary/10 md:hidden">
                <i class="ti {{ $ticketOpen ? 'ti-ticket' : 'ti-thumb-up' }} text-sm" aria-hidden="true"></i>
                <span>
                    @if($ticketOpen && $voteOpen)
                        Buka E-Tiket &amp; Voting
                    @elseif($ticketOpen)
                        Buka E-Tiket
                    @else
                        Buka Voting Favorit
                    @endif
                </span>
            </button>
        @endif

        {{-- Footer Aksi --}}
        <div class="mt-auto flex items-center justify-between gap-3 border-t border-outline-variant/45 pt-4 mt-4">
            @if($isComingSoon)
            <div>
                <p class="text-[11px] text-on-surface-variant">Pengingat</p>
                <p class="font-mono text-xs font-bold text-deep-slate">{{ $waitlistCount }} <span class="font-sans font-normal text-on-surface-variant">menunggu</span></p>
            </div>
            <a href="{{ event_url($eventner, 'detail') }}{{ $eventner->coming_soon_waitlist_enabled ? '#daftar-pengingat' : '' }}"
               class="inline-flex items-center gap-1.5 rounded-lg bg-deep-slate px-3.5 py-2 text-xs font-bold text-white transition-all duration-200 hover:bg-primary">
                <i class="ti {{ $eventner->coming_soon_waitlist_enabled ? 'ti-bell text-secondary' : 'ti-sparkles text-amber-300' }} text-sm" aria-hidden="true"></i>
                <span>{{ $eventner->coming_soon_waitlist_enabled ? 'Ingatkan' : 'Lihat Teaser' }}</span>
            </a>
            @else
            <div>
                <p class="text-[11px] text-on-surface-variant">{{ $sudahTerlaksana ? 'Total Peserta' : 'Pendaftar' }}</p>
                <p class="font-mono text-xs font-bold text-deep-slate">{{ $pesertaCount }} <span class="font-sans font-normal text-on-surface-variant">peserta</span></p>
            </div>
            <a href="{{ event_url($eventner, 'detail') }}"
               class="inline-flex items-center gap-1.5 rounded-lg px-3.5 py-2 text-xs font-bold transition-all duration-200 {{ $sudahTerlaksana ? 'border border-outline-variant bg-white text-deep-slate group-hover:border-deep-slate group-hover:bg-deep-slate group-hover:text-white' : 'bg-primary/10 text-primary group-hover:bg-primary group-hover:text-white' }}">
                <span>{{ $sudahTerlaksana ? 'Lihat Hasil' : 'Lihat Event' }}</span>
                <i class="ti {{ $sudahTerlaksana ? 'ti-trophy' : 'ti-arrow-right transition-transform group-hover:translate-x-0.5' }} text-sm" aria-hidden="true"></i>
            </a>
            @endif
        </div>
    </div>

    @if($hasDrawer)
        <div class="ev-drawer-cue" aria-hidden="true">
            <i class="ti ti-chevron-right text-sm"></i>
        </div>
    @endif
    </div>

    @if($hasDrawer)
    <aside class="ev-drawer" aria-label="Akses cepat penonton {{ $eventner->nama_event }}">
        <div class="ev-drawer-inner">
            <div class="flex items-center justify-between gap-2 border-b border-white/10 pb-2.5">
                <span class="font-display text-[11px] font-bold uppercase tracking-wider text-secondary">Akses Penonton</span>
                <span class="text-[11px] text-white/60">
                    @if($ticketOpen && $voteOpen)
                        Tiket &amp; Vote
                    @elseif($ticketOpen)
                        E-Tiket
                    @else
                        Voting
                    @endif
                </span>
            </div>

            <div class="my-auto flex flex-col gap-3">
                @if($ticketOpen)
                <div class="rounded-xl border border-white/10 bg-white/[0.06] p-3">
                    <div class="flex items-center justify-between gap-2">
                        <span class="inline-flex items-center gap-1.5 font-display text-xs font-bold text-white">
                            <i class="ti ti-ticket text-base text-secondary" aria-hidden="true"></i>
                            E-Tiket
                        </span>
                        @if($mulaiHarga)
                            <span class="rounded-full bg-secondary px-2 py-0.5 text-[10px] font-extrabold text-deep-slate">
                                @if($eventner->sellsTicketPerVenue())Mulai @endif Rp {{ number_format($mulaiHarga, 0, ',', '.') }}
                            </span>
                        @else
                            <span class="rounded-full bg-white/15 px-2 py-0.5 text-[10px] font-bold text-white">Gratis</span>
                        @endif
                    </div>
                    <p class="mt-1.5 text-[11px] leading-relaxed text-white/75">Beli tiket masuk penonton. E-tiket QR dikirim otomatis.</p>
                    <a href="{{ event_url($eventner, 'ticket') }}"
                       class="mt-2.5 inline-flex min-h-[38px] w-full items-center justify-center gap-1.5 rounded-lg bg-primary px-3 text-xs font-bold text-white transition hover:brightness-110">
                        <i class="ti ti-ticket text-sm" aria-hidden="true"></i>
                        Beli Tiket
                    </a>
                </div>
                @endif

                @if($voteOpen)
                <div class="rounded-xl border border-white/10 bg-white/[0.06] p-3">
                    <div class="flex items-center justify-between gap-2">
                        <span class="inline-flex items-center gap-1.5 font-display text-xs font-bold text-white">
                            <i class="ti ti-thumb-up text-base text-secondary" aria-hidden="true"></i>
                            Voting Favorit
                        </span>
                        <span class="inline-flex items-center gap-1 rounded-full bg-secondary/20 px-2 py-0.5 text-[10px] font-bold text-secondary">
                            <span class="h-1.5 w-1.5 rounded-full bg-secondary"></span>
                            Dibuka
                        </span>
                    </div>
                    <p class="mt-1.5 text-[11px] leading-relaxed text-white/75">
                        Dukung pasukan pilihan Anda.@if($akhirVote) Berakhir {{ $akhirVote }}.@endif
                    </p>
                    <a href="{{ event_url($eventner, 'vote') }}"
                       class="mt-2.5 inline-flex min-h-[38px] w-full items-center justify-center gap-1.5 rounded-lg bg-secondary px-3 text-xs font-extrabold text-deep-slate transition hover:brightness-105">
                        <i class="ti ti-thumb-up text-sm" aria-hidden="true"></i>
                        Vote Sekarang
                    </a>
                </div>
                @endif
            </div>
        </div>
    </aside>
    @endif
</div>
