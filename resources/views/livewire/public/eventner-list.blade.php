<div>
    @if($eventners->count())
        @include('components.seo.json-ld-itemlist', ['eventners' => $eventners])
    @endif

    {{-- Page Header: seragam dengan /fitur & bahasa visual hero / --}}
    <section class="border-b-4 border-secondary bg-surface py-10 md:py-14">
        <div class="container-landing">
            <nav class="mb-4 flex items-center gap-2 text-xs font-medium text-on-surface-variant" aria-label="Breadcrumb">
                <a href="{{ url('/') }}" class="transition hover:text-primary">Beranda</a>
                <i class="ti ti-chevron-right text-[11px] opacity-60"></i>
                <span class="font-semibold text-deep-slate">Penyelenggara Event</span>
            </nav>

            <div class="flex flex-col justify-between gap-6 lg:flex-row lg:items-end">
                <div class="max-w-2xl">
                    <span class="overline">
                        <span class="h-px w-6 bg-primary"></span>
                        Penyelenggara
                    </span>
                    <h1 class="mt-3 font-display text-3xl font-extrabold leading-tight tracking-tight text-deep-slate md:text-4xl">
                        Penyelenggara Event yang Telah Bergabung
                    </h1>
                    <p class="mt-3 text-base leading-relaxed text-on-surface-variant">
                        Mereka telah mempercayakan pengelolaan event dan kompetisi mereka melalui platform kami.
                    </p>
                </div>

                <div class="flex flex-wrap items-center gap-3 shrink-0">
                    <a href="{{ route('register.eventner') }}" class="btn-primary min-h-[44px]">Daftarkan Event</a>
                    <a href="{{ route('public.features') }}" class="btn-ghost min-h-[44px]">Lihat Fitur</a>
                </div>
            </div>
        </div>
    </section>

    {{-- Grid penyelenggara --}}
    <div class="py-12 md:py-16">
        <div class="container-landing">
            {{-- Filter Tabs --}}
            <div class="mb-8 flex items-center justify-center gap-2">
                <button type="button"
                        wire:click="setFilter('all')"
                        class="inline-flex items-center gap-2 rounded-full px-4 py-2 text-xs font-semibold transition-colors {{ $filter === 'all' ? 'bg-primary text-white shadow-sm' : 'bg-surface-container-high text-on-surface-variant hover:text-deep-slate' }}">
                    <span>Semua Penyelenggara</span>
                    <span class="rounded-full px-1.5 py-0.5 text-[10px] {{ $filter === 'all' ? 'bg-white/20 text-white' : 'bg-black/5 text-on-surface-variant' }}">{{ $counts['all'] ?? 0 }}</span>
                </button>
                <button type="button"
                        wire:click="setFilter('verified')"
                        class="inline-flex items-center gap-1.5 rounded-full px-4 py-2 text-xs font-semibold transition-colors {{ $filter === 'verified' ? 'bg-primary text-white shadow-sm' : 'bg-surface-container-high text-on-surface-variant hover:text-deep-slate' }}">
                    <x-verified-badge size="xs" class="{{ $filter === 'verified' ? '!text-white' : 'text-primary' }}" />
                    <span>Terverifikasi</span>
                    <span class="rounded-full px-1.5 py-0.5 text-[10px] {{ $filter === 'verified' ? 'bg-white/20 text-white' : 'bg-black/5 text-on-surface-variant' }}">{{ $counts['verified'] ?? 0 }}</span>
                </button>
                @if(($counts['coming_soon'] ?? 0) > 0 || $filter === 'coming_soon')
                <button type="button"
                        wire:click="setFilter('coming_soon')"
                        class="inline-flex items-center gap-1.5 rounded-full px-4 py-2 text-xs font-semibold transition-colors {{ $filter === 'coming_soon' ? 'bg-amber-500 text-deep-slate shadow-sm' : 'bg-amber-50 text-amber-900 border border-amber-200 hover:border-amber-400' }}">
                    <i class="ti ti-clock-hour-4 text-xs" aria-hidden="true"></i>
                    <span>Segera Hadir</span>
                    <span class="rounded-full px-1.5 py-0.5 text-[10px] {{ $filter === 'coming_soon' ? 'bg-deep-slate/15 text-deep-slate' : 'bg-amber-200/70 text-amber-950' }}">{{ $counts['coming_soon'] ?? 0 }}</span>
                </button>
                @endif
            </div>

            @if($eventners->count() > 0)
            <div class="grid grid-cols-1 gap-6 sm:grid-cols-2 lg:grid-cols-4">
                @foreach($eventners as $eventner)
                    @include('components.landing.eventner-card', ['eventner' => $eventner])
                @endforeach
            </div>

            @if($eventners->hasPages())
            <div class="mt-12">
                {{ $eventners->links() }}
            </div>
            @endif
            @else
            <div class="mx-auto max-w-md text-center">
                <p class="text-on-surface-variant">Belum ada penyelenggara yang terdaftar.</p>
            </div>
            @endif
        </div>
    </div>
</div>
