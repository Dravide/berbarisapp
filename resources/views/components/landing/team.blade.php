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
        <div class="max-w-2xl">
            <h2 class="text-3xl font-extrabold tracking-tight md:text-4xl">{{ $title }}</h2>
            <p class="mt-3 text-on-surface-variant">{{ $subtitle }}</p>
        </div>

        <div class="mt-10 grid grid-cols-2 gap-5 sm:gap-6 md:grid-cols-3 lg:grid-cols-4">
            @foreach($items as $i => $item)
            <div class="group" wire:key="team-{{ $i }}">
                <div class="aspect-square overflow-hidden rounded-2xl border border-outline-variant/60 bg-surface-container-high">
                    @if(!empty($item['photo']))
                        <img src="{{ Storage::url($item['photo']) }}" alt="{{ $item['name'] ?? '' }}"
                            class="h-full w-full object-cover" loading="lazy">
                    @else
                        <div class="flex h-full w-full items-center justify-center bg-primary/10 font-display text-3xl font-extrabold text-primary">
                            {{ strtoupper(substr($item['name'] ?? '?', 0, 1)) }}
                        </div>
                    @endif
                </div>
                <h3 class="mt-3 font-display text-base font-bold text-deep-slate">{{ $item['name'] ?? '' }}</h3>
                <p class="mt-0.5 text-sm text-on-surface-variant">{{ $item['role'] ?? '' }}</p>
            </div>
            @endforeach
        </div>
    </div>
</section>
@endif
