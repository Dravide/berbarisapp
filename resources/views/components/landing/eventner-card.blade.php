@php
    /** @var \App\Models\Eventner $eventner */
    $tanggalSelesai = $eventner->tanggal_akhir ?: $eventner->tanggal;
    $sudahTerlaksana = $tanggalSelesai && \Carbon\Carbon::parse($tanggalSelesai)->endOfDay()->isPast();
    $tanggalCarbon = $eventner->tanggal ? \Carbon\Carbon::parse($eventner->tanggal) : null;
    $regOpen = ! $sudahTerlaksana
        && ($eventner->registration_status ?? 'open') !== 'closed'
        && (! $eventner->tanggal_pendaftaran || ! \Carbon\Carbon::parse($eventner->tanggal_pendaftaran)->endOfDay()->isPast());
    $pesertaCount = $eventner->registrations_count ?? $eventner->registrations->count();
@endphp
{{-- Kartu penyelenggara — dipakai carousel section landing (#eventners) dan halaman
     daftar /eventner. Satu sumber tampilan agar tetap konsisten. --}}
<div class="surface-card surface-card-hover group flex h-full flex-col overflow-hidden p-0 transition-all duration-300 hover:-translate-y-1 {{ $sudahTerlaksana ? 'card-past hover:border-deep-slate/35' : '' }}" {{ $sudahTerlaksana ? 'data-past=true' : '' }}>
    {{-- Poster banner --}}
    <a href="{{ event_url($eventner, 'detail') }}" class="card-past-media relative block aspect-[16/10] overflow-hidden bg-surface-container-low">
        @if($eventner->poster)
            <img src="{{ Storage::url($eventner->poster) }}" alt="{{ $eventner->nama_event }}" class="h-full w-full object-cover object-top transition-transform duration-500 group-hover:scale-105">
        @else
            <div class="flex h-full w-full items-center justify-center bg-gradient-to-br from-deep-slate via-[#172554] to-primary transition-transform duration-500 group-hover:scale-105">
                <span class="font-display text-4xl font-extrabold text-white/35">
                    {{ strtoupper(substr($eventner->nama_event ?? '?', 0, 1)) }}
                </span>
            </div>
        @endif

        <div class="pointer-events-none absolute inset-x-0 bottom-0 h-16 bg-gradient-to-t from-deep-slate/65 to-transparent"></div>

        {{-- Floating Date Stamp --}}
        @if($tanggalCarbon)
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
            @if(! $sudahTerlaksana && ($eventner->ticket_active || $eventner->vote_active))
                <span class="shrink-0 rounded-md bg-primary/10 px-2 py-0.5 text-[10px] font-bold text-primary">
                    {{ $eventner->ticket_active ? 'E-Tiket' : 'Voting' }}
                </span>
            @endif
        </div>

        <h3 class="card-past-title mt-2 line-clamp-2 font-display text-lg font-extrabold leading-snug text-deep-slate transition-colors duration-200 group-hover:text-primary"><a href="{{ event_url($eventner, 'detail') }}">{{ $eventner->nama_event }}</a></h3>

        {{-- Meta Box tonal lembut selaras dengan kartu Featured --}}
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

        {{-- Footer Aksi --}}
        <div class="mt-auto flex items-center justify-between gap-3 border-t border-outline-variant/45 pt-4 mt-4">
            <div>
                <p class="text-[11px] text-on-surface-variant">{{ $sudahTerlaksana ? 'Total Peserta' : 'Pendaftar' }}</p>
                <p class="font-mono text-xs font-bold text-deep-slate">{{ $pesertaCount }} <span class="font-sans font-normal text-on-surface-variant">peserta</span></p>
            </div>
            <a href="{{ event_url($eventner, 'detail') }}"
               class="inline-flex items-center gap-1.5 rounded-lg px-3.5 py-2 text-xs font-bold transition-all duration-200 {{ $sudahTerlaksana ? 'border border-outline-variant bg-white text-deep-slate group-hover:border-deep-slate group-hover:bg-deep-slate group-hover:text-white' : 'bg-primary/10 text-primary group-hover:bg-primary group-hover:text-white' }}">
                <span>{{ $sudahTerlaksana ? 'Lihat Hasil' : 'Lihat Event' }}</span>
                <i class="ti {{ $sudahTerlaksana ? 'ti-trophy' : 'ti-arrow-right transition-transform group-hover:translate-x-0.5' }} text-sm" aria-hidden="true"></i>
            </a>
        </div>
    </div>
</div>
