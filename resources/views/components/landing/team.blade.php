@php
    $data = json_decode($section?->content ?? 'null', true) ?? [];
    $title = $data['title'] ?? 'Tim Kami';
    $subtitle = $data['subtitle'] ?? 'Orang-orang di balik platform ini.';
    $items = collect($data['items'] ?? [])
        ->filter(fn ($item) => ! empty($item['name']))
        ->values();
@endphp

@if($items->isNotEmpty())
<section id="team" class="section-pad bg-surface">
    <div class="container-landing">
        <div class="mx-auto max-w-2xl text-center">
            <h2 class="text-3xl font-extrabold tracking-tight md:text-4xl">{{ $title }}</h2>
            <p class="mt-3 text-on-surface-variant">{{ $subtitle }}</p>
        </div>

        <div class="mt-10 flex flex-wrap justify-center gap-6 sm:gap-8">
            @foreach($items as $i => $item)
            <div class="group w-36 text-center sm:w-44" wire:key="team-{{ $i }}">
                <div class="mx-auto h-28 w-28 overflow-hidden rounded-2xl border border-outline-variant/60 bg-surface-container-high shadow-xs transition-all duration-200 group-hover:-translate-y-0.5 group-hover:border-primary/40 group-hover:shadow-md sm:h-32 sm:w-32">
                    @if(!empty($item['photo']))
                        <img src="{{ Storage::url($item['photo']) }}" alt="{{ $item['name'] ?? '' }}"
                            class="h-full w-full object-cover object-top transition-transform duration-300 group-hover:scale-105" loading="lazy">
                    @else
                        <div class="flex h-full w-full items-center justify-center bg-primary/10 font-display text-2xl font-extrabold text-primary">
                            {{ strtoupper(substr($item['name'] ?? '?', 0, 1)) }}
                        </div>
                    @endif
                </div>
                <h3 class="mt-3 font-display text-sm font-bold leading-snug text-deep-slate sm:text-base">{{ $item['name'] ?? '' }}</h3>
                <p class="mt-0.5 text-xs text-on-surface-variant">{{ $item['role'] ?? '' }}</p>
            </div>
            @endforeach
        </div>
    </div>
</section>
@endif
