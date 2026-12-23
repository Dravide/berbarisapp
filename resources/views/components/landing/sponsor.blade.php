@php
    $partners = \App\Models\LandingPartner::where('is_active', true)
        ->orderBy('sort_order')
        ->get()
        ->groupBy('type');

    $grupTipe = [
        'sponsor' => ['label' => 'Sponsor', 'tinggi' => 'h-12 md:h-16'],
        'medpart' => ['label' => 'Media Partner', 'tinggi' => 'h-9 md:h-12'],
    ];
@endphp

@if($partners->count() > 0)
<section id="sponsor" class="border-t border-outline-variant/60 bg-surface py-16 md:py-20">
    <div class="container-landing">
        <h2 class="font-display text-lg font-bold text-deep-slate md:text-xl">Sponsor &amp; Media Partner</h2>

        <div class="mt-8 space-y-8">
            @foreach($grupTipe as $tipe => $grup)
                @if(!empty($partners[$tipe]))
                    <div>
                        <span class="mb-4 block text-xs font-semibold uppercase tracking-[0.14em] text-on-surface-variant">{{ $grup['label'] }}</span>
                        <div class="grid grid-cols-2 gap-3 sm:grid-cols-3 lg:grid-cols-6">
                            @foreach($partners[$tipe] as $partner)
                                @if($partner->link)
                                    <a href="{{ $partner->link }}" target="_blank" rel="noopener" class="flex min-h-[76px] items-center justify-center rounded-xl border border-outline-variant/60 bg-white px-4 py-3 transition hover:border-primary/50">
                                @else
                                    <div class="flex min-h-[76px] items-center justify-center rounded-xl border border-outline-variant/60 bg-white px-4 py-3">
                                @endif
                                @if($partner->logo)
                                    <img src="{{ Storage::url($partner->logo) }}" alt="{{ $partner->name }}"
                                        class="{{ $grup['tinggi'] }} max-w-full w-auto object-contain" loading="lazy">
                                @else
                                    <span class="text-center text-xs font-bold uppercase tracking-wider text-on-surface-variant">{{ $partner->name }}</span>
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
