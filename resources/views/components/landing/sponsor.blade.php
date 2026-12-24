@php
    $allPartners = \App\Models\LandingPartner::where('is_active', true)
        ->orderBy('sort_order')
        ->get();

    $partners = $allPartners->groupBy('type');

    $grupTipe = [
        'sponsor' => [
            'label' => 'Sponsor',
            'tinggi' => 'h-12 md:h-14',
            'cardWidth' => 'min-w-[164px] flex-1 basis-[164px] sm:flex-initial sm:w-[200px]',
        ],
        'medpart' => [
            'label' => 'Media Partner',
            'tinggi' => 'h-10 md:h-12',
            'cardWidth' => 'min-w-[148px] flex-1 basis-[148px] sm:flex-initial sm:w-[176px]',
        ],
    ];
@endphp

@if($allPartners->isNotEmpty())
<section id="sponsor" class="border-t border-outline-variant/50 bg-surface py-16 md:py-20">
    <div class="container-landing">
        <div class="flex flex-wrap items-end justify-between gap-4">
            <div class="max-w-2xl">
                <span class="inline-flex items-center gap-2 font-display text-xs font-bold uppercase tracking-[0.15em] text-primary">
                    <span class="h-1.5 w-1.5 rounded-full bg-secondary"></span>
                    Mitra Ekosistem
                </span>
                <h2 class="mt-2 font-display text-2xl font-extrabold tracking-tight text-deep-slate md:text-3xl">
                    Sponsor &amp; Media Partner
                </h2>
                <p class="mt-2 text-sm text-on-surface-variant">
                    Didukung oleh sponsor dan media partner yang ikut menggerakkan ekosistem baris-berbaris.
                </p>
            </div>
            <span class="inline-flex items-center gap-1.5 rounded-full border border-outline-variant/60 bg-white px-3.5 py-1.5 font-mono text-xs font-semibold text-on-surface-variant shadow-xs">
                <i class="ti ti-sparkles text-sm text-primary" aria-hidden="true"></i>
                {{ $allPartners->count() }} Mitra Aktif
            </span>
        </div>

        <div class="mt-10 space-y-8">
            @foreach($grupTipe as $tipe => $grup)
                @if(!empty($partners[$tipe]) && $partners[$tipe]->isNotEmpty())
                    <div>
                        <div class="mb-4 flex items-center gap-3">
                            <span class="inline-flex items-center rounded-full bg-surface-container-high/80 px-3 py-1 text-[11px] font-bold uppercase tracking-[0.14em] text-on-surface-variant">
                                {{ $grup['label'] }}
                            </span>
                            <div class="h-px flex-1 bg-outline-variant/50"></div>
                        </div>

                        <div class="flex flex-wrap items-stretch gap-3.5 sm:gap-4">
                            @foreach($partners[$tipe] as $partner)
                                @php
                                    $cardClass = 'group relative flex flex-col items-center justify-between gap-3 rounded-2xl border border-outline-variant/60 bg-white px-5 py-4 shadow-[0_1px_2px_rgba(17,24,39,0.05)] transition-all duration-200 ' . $grup['cardWidth'];
                                @endphp

                                @if($partner->link)
                                    <a href="{{ $partner->link }}" target="_blank" rel="noopener"
                                       title="{{ $partner->name }}"
                                       class="{{ $cardClass }} hover:-translate-y-0.5 hover:border-primary/45 hover:shadow-[0_10px_24px_rgba(17,24,39,0.08)]">
                                @else
                                    <div class="{{ $cardClass }} hover:border-outline-variant">
                                @endif

                                    <div class="flex min-h-[56px] w-full items-center justify-center">
                                        @if($partner->logo)
                                            <img src="{{ Storage::url($partner->logo) }}" alt="{{ $partner->name }}"
                                                 class="{{ $grup['tinggi'] }} max-w-full w-auto object-contain transition-transform duration-300 group-hover:scale-105" loading="lazy">
                                        @else
                                            <span class="text-center font-display text-xs font-extrabold uppercase tracking-wider text-deep-slate">
                                                {{ $partner->name }}
                                            </span>
                                        @endif
                                    </div>

                                    @if($partner->logo)
                                        <div class="flex w-full items-center justify-center gap-1 border-t border-outline-variant/40 pt-2.5">
                                            <span class="truncate text-[11px] font-semibold text-on-surface-variant transition-colors group-hover:text-deep-slate">
                                                {{ $partner->name }}
                                            </span>
                                            @if($partner->link)
                                                <i class="ti ti-arrow-up-right shrink-0 text-xs text-primary opacity-60 transition group-hover:translate-x-0.5 group-hover:-translate-y-0.5 group-hover:opacity-100" aria-hidden="true"></i>
                                            @endif
                                        </div>
                                    @endif

                                @if($partner->link)
                                    </a>
                                @else
                                    </div>
                                @endif
                            @endforeach
                        </div>
                    </div>
                @endif
            @endforeach
        </div>
    </div>
</section>
@endif
