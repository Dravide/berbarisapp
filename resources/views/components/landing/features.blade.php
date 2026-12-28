@php
    $data = json_decode($section?->content ?? 'null', true) ?? $defaults ?? [];
    $title = $data['title'] ?? 'Dari meja daftar ulang sampai papan skor';
    $items = $data['items'] ?? [
        ['icon' => 'icon3.png', 'title' => 'Manajemen Pendaftaran', 'description' => 'Kelola pendaftaran peserta secara digital dengan verifikasi otomatis dan tracking status real-time.'],
        ['icon' => 'icon4.png', 'title' => 'Penilaian Juri Digital', 'description' => 'Sistem penilaian digital dengan format kustom, perhitungan otomatis, dan rekap nilai instan.'],
        ['icon' => 'icon5.png', 'title' => 'Voting Online', 'description' => 'Fitur voting online terintegrasi dengan pembayaran digital untuk penghargaan favorit penonton.'],
        ['icon' => 'icon6.png', 'title' => 'E-Tiket & Check-in QR', 'description' => 'Jual tiket event secara online dengan integrasi gateway pembayaran dan QR code check-in.'],
        ['icon' => 'icon7.png', 'title' => 'Live Scoreboard', 'description' => 'Papan skor real-time yang bisa dipancarkan ke layar proyektor untuk transparansi penilaian.'],
        ['icon' => 'icon8.png', 'title' => 'Drawing & Undian', 'description' => 'Sistem undian digital untuk menentukan urutan tampil peserta dan langsung ditampilkan ke layar.'],
        ['icon' => 'icon9.png', 'title' => 'Sertifikat Digital', 'description' => 'Cetak sertifikat peserta dan juara otomatis lengkap dengan tanda tangan digital penyelenggara.'],
        ['icon' => 'icon10.png', 'title' => 'Livestream Overlay', 'description' => 'Overlay skor dan nama peserta untuk siaran langsung di YouTube maupun Facebook.'],
        ['icon' => 'icon11.png', 'title' => 'Sponsor & Tenant', 'description' => 'Kelola sponsor, stan tenant, dan peta lokasi venue dalam satu halaman publik event.'],
    ];

    $iconMap = [
        'icon3.png' => 'ti-forms',
        'icon4.png' => 'ti-award',
        'icon5.png' => 'ti-star',
        'icon6.png' => 'ti-ticket',
        'icon7.png' => 'ti-podium',
        'icon8.png' => 'ti-list-numbers',
        'icon9.png' => 'ti-certificate',
        'icon10.png' => 'ti-broadcast',
        'icon11.png' => 'ti-building-store',
    ];

    $FITUR_UTAMA = ['icon3.png', 'icon4.png', 'icon7.png', 'icon9.png'];

    $tampil = collect($items)->filter(fn ($i) => ! empty($i['featured']))->keys();

    if ($tampil->isEmpty()) {
        $tampil = collect($items)
            ->filter(fn ($i) => in_array($i['icon'] ?? '', $FITUR_UTAMA, true))
            ->keys();
    }

    if ($tampil->isEmpty()) {
        $tampil = collect($items)->keys();
    }

    $tampil = $tampil->take(4)->values();

    $about = json_decode(\App\Models\Setting::get('landing_about') ?? 'null', true) ?? [];
    $poin = collect($about['points'] ?? [])
        ->pluck('title')
        ->filter()
        ->take(4);
@endphp

<section id="features" class="section-pad bg-[#0b1120] text-white">
    <div class="container-landing">
        <div class="max-w-2xl">
            <h2 class="text-3xl font-extrabold tracking-tight !text-white md:text-4xl">{{ $title }}</h2>
            <p class="mt-4 text-base text-[#c6cbd6] md:text-lg">Empat tahap yang paling sering dipakai panitia pada hari pelaksanaan, tersambung dalam satu alur.</p>

            @if($poin->isNotEmpty())
            <ul class="mt-5 flex flex-wrap items-center gap-x-5 gap-y-2 text-sm font-medium text-[#e7eaef]">
                @foreach($poin as $p)
                <li class="inline-flex items-center gap-1.5">
                    <i class="ti ti-check text-secondary"></i>
                    {{ $p }}
                </li>
                @endforeach
            </ul>
            @endif
        </div>

        <div class="mt-10 grid grid-cols-1 items-start gap-6 lg:grid-cols-12 lg:gap-10" id="landing-features-tabs">
            {{-- Daftar langkah di kiri --}}
            <div class="flex flex-col gap-2.5 lg:col-span-5">
                @foreach($tampil as $step => $index)
                    @php
                        $item = $items[$index] ?? [];
                        $isFirst = $step === 0;
                    @endphp
                    <button type="button"
                            data-feat-btn="{{ $step }}"
                            aria-expanded="{{ $isFirst ? 'true' : 'false' }}"
                            aria-controls="landing-feat-panel-{{ $step }}"
                            wire:key="feature-btn-{{ $index }}"
                            class="grid w-full grid-cols-[44px_1fr_20px] items-start gap-x-3 gap-y-1 rounded-2xl border p-4 text-left transition {{ $isFirst ? 'border-white/50 bg-white/10' : 'border-white/15 bg-transparent hover:bg-white/[0.06]' }}">
                        <span class="font-mono text-sm font-bold text-secondary">#0{{ $step + 1 }}</span>
                        <span>
                            <span class="flex items-center gap-2 font-display text-base font-bold text-white">
                                @if(!empty($item['icon_custom']))
                                    <img src="{{ Storage::url($item['icon_custom']) }}" alt="{{ $item['title'] ?? '' }}" class="h-5 w-5 rounded object-contain">
                                @else
                                    <i class="ti {{ $iconMap[$item['icon'] ?? ''] ?? 'ti-star' }} text-lg text-[#c6cbd6]" aria-hidden="true"></i>
                                @endif
                                <span>{{ $item['title'] ?? '' }}</span>
                            </span>
                            <span class="mt-1 block text-xs leading-relaxed text-[#c6cbd6]">{{ $item['description'] ?? '' }}</span>
                        </span>
                        <i class="ti ti-chevron-down mt-0.5 text-[#c6cbd6] transition-transform duration-200 {{ $isFirst ? 'rotate-180' : '' }}" data-feat-chev aria-hidden="true"></i>
                    </button>
                @endforeach
            </div>

            {{-- Panel pratinjau putih di kanan --}}
            <div class="lg:col-span-7">
                @foreach($tampil as $step => $index)
                    @php
                        $item = $items[$index] ?? [];
                        $isFirst = $step === 0;
                    @endphp
                    <div id="landing-feat-panel-{{ $step }}"
                         data-feat-panel="{{ $step }}"
                         wire:key="feature-{{ $index }}"
                         @unless($isFirst) hidden @endunless
                         class="rounded-2xl bg-white p-6 text-on-surface shadow-[0_18px_40px_rgba(0,0,0,0.3)] md:p-7">
                        <div class="mb-4 flex items-center justify-between gap-3">
                            <div>
                                <span class="font-mono text-xs font-semibold uppercase tracking-wider text-primary">Tahap 0{{ $step + 1 }}</span>
                                <h3 class="text-lg font-bold text-deep-slate">{{ $item['title'] ?? '' }}</h3>
                            </div>
                        </div>

                        <x-landing.feature-miniature :item="$item" />

                        <p class="mt-2 text-sm leading-relaxed text-on-surface-variant">{{ $item['description'] ?? '' }}</p>
                    </div>
                @endforeach
            </div>
        </div>

        <div class="mt-8">
            <a href="{{ route('public.features') }}" class="btn-ghost-light">
                Lihat Semua Fitur
                <i class="ti ti-arrow-right"></i>
            </a>
        </div>
    </div>

    <script>
        (function () {
            var root = document.getElementById('landing-features-tabs');
            if (!root) return;
            var btns = Array.from(root.querySelectorAll('[data-feat-btn]'));
            var panels = Array.from(root.querySelectorAll('[data-feat-panel]'));

            btns.forEach(function (btn) {
                btn.addEventListener('click', function () {
                    var target = btn.getAttribute('data-feat-btn');
                    btns.forEach(function (b) {
                        var active = b.getAttribute('data-feat-btn') === target;
                        b.setAttribute('aria-expanded', active ? 'true' : 'false');
                        b.classList.toggle('border-white/50', active);
                        b.classList.toggle('bg-white/10', active);
                        b.classList.toggle('border-white/15', !active);
                        b.classList.toggle('bg-transparent', !active);
                        var chev = b.querySelector('[data-feat-chev]');
                        if (chev) chev.classList.toggle('rotate-180', active);
                    });
                    panels.forEach(function (p) {
                        p.hidden = p.getAttribute('data-feat-panel') !== target;
                    });
                });
            });
        })();
    </script>
</section>
