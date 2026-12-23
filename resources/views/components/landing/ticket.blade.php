@php
    $data = json_decode($section?->content ?? 'null', true) ?? $defaults ?? [];
    $title = $data['title'] ?? 'Tiket penonton';
    $subtitle = $data['subtitle'] ?? 'Beli tiket masuk langsung dari halaman event. E-tiket dengan QR dikirim otomatis.';
    $events = $events ?? collect();
    $inPair = $inPair ?? false;
@endphp

@if($events->count() > 0)
<section id="ticket" class="{{ $inPair ? 'min-w-0' : 'section-pad bg-surface-container-low' }}">
    @unless($inPair)<div class="container-landing"><div class="max-w-3xl">@endunless
        <div>
            <h2 class="flex items-center gap-2.5 font-display text-2xl font-extrabold tracking-tight text-deep-slate md:text-3xl">
                <i class="ti ti-ticket text-primary" aria-hidden="true"></i>
                <span>{{ $title }}</span>
            </h2>
            <p class="mt-2 text-sm text-on-surface-variant md:text-base">{{ $subtitle }}</p>
        </div>

        <ul class="mt-6 space-y-3">
            @foreach($events as $event)
            @php
                $tgl = $event->tanggal
                    ? ($event->tanggal_akhir
                        ? \Illuminate\Support\Carbon::parse($event->tanggal)->translatedFormat('d M') . ' - ' . \Illuminate\Support\Carbon::parse($event->tanggal_akhir)->translatedFormat('d M Y')
                        : \Illuminate\Support\Carbon::parse($event->tanggal)->translatedFormat('d M Y'))
                    : null;
                $mulaiHarga = $event->startingTicketPrice();
            @endphp
            <li class="grid grid-cols-[56px_minmax(0,1fr)] items-center gap-3.5 rounded-2xl border border-outline-variant/60 bg-white p-3.5 shadow-[0_1px_3px_rgba(17,24,39,0.05)] transition hover:border-primary/40 sm:grid-cols-[56px_minmax(0,1fr)_auto]">
                <a href="{{ event_url($event, 'detail') }}" class="block h-14 w-14 overflow-hidden rounded-xl bg-surface-container-high">
                    @if($event->poster)
                        <img src="{{ Storage::url($event->poster) }}" alt="{{ $event->nama_event }}" class="h-full w-full object-cover">
                    @else
                        <span class="flex h-full w-full items-center justify-center font-display text-lg font-extrabold text-primary/60">
                            {{ strtoupper(substr($event->nama_event ?? '?', 0, 1)) }}
                        </span>
                    @endif
                </a>

                <div class="min-w-0">
                    <h3 class="truncate font-display text-sm font-bold text-deep-slate sm:text-base">
                        <a href="{{ event_url($event, 'detail') }}" class="hover:text-primary">{{ $event->nama_event }}</a>
                    </h3>
                    <p class="mt-0.5 truncate text-xs text-on-surface-variant">
                        @if($tgl){{ $tgl }}@endif
                        @if($tgl && $event->lokasi) &middot; @endif
                        @if($event->lokasi){{ \Illuminate\Support\Str::limit($event->lokasi, 28) }}@endif
                    </p>
                    @if($mulaiHarga)
                        <span class="mt-1.5 inline-block rounded-full bg-deep-slate px-2.5 py-0.5 text-[11px] font-bold text-secondary">
                            @if($event->sellsTicketPerVenue())Mulai @endif Rp {{ number_format($mulaiHarga, 0, ',', '.') }}
                        </span>
                    @else
                        <span class="mt-1.5 inline-block rounded-full border border-outline-variant bg-white px-2.5 py-0.5 text-[11px] font-bold text-deep-slate">GRATIS</span>
                    @endif
                </div>

                <div class="col-span-2 border-t-2 border-dashed border-outline-variant/70 pt-3 sm:col-span-1 sm:border-t-0 sm:border-l-2 sm:pl-4 sm:pt-0">
                    <a href="{{ event_url($event, 'ticket') }}" class="btn-secondary w-full py-2.5 text-xs sm:w-auto">
                        Beli Tiket
                    </a>
                </div>
            </li>
            @endforeach
        </ul>
    @unless($inPair)</div></div>@endunless
</section>
@endif
