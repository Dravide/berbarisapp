@php
    $data = json_decode($section?->content ?? 'null', true) ?? [];
    $title = $data['title'] ?? 'Pilih paket sesuai skala lomba';
    $subtitle = $data['subtitle'] ?? 'Kelola perlombaan sekolah dengan gratis. Aktifkan fitur premium sekali bayar per event, tanpa langganan bulanan.';

    $plans = \App\Support\Pricing::plans();

    $user = auth()->user();
    $eventner = $user && $user->role === 'Eventner' ? $user->eventner : null;
    $hasPaid = $eventner && $eventner->hasActivePlan();

    $jumlahPaket = count($plans);
    $kolomGrid = match (true) {
        $jumlahPaket >= 3 => 'md:grid-cols-2 xl:grid-cols-3',
        $jumlahPaket === 2 => 'md:grid-cols-2',
        default => '',
    };
@endphp

<section id="pricing" class="section-pad bg-surface">
    <div class="container-landing">
        <div class="grid grid-cols-1 items-start gap-10 lg:grid-cols-12 lg:gap-12">
            {{-- Kolom kiri: judul + 3 kepastian utama --}}
            <div class="lg:col-span-4">
                <h2 class="text-3xl font-extrabold tracking-tight md:text-4xl">{{ $title }}</h2>
                <p class="mt-4 text-base text-on-surface-variant">{{ $subtitle }}</p>

                <ul class="mt-7 space-y-4 text-sm text-on-surface">
                    <li class="flex items-start gap-3">
                        <span class="grid h-9 w-9 shrink-0 place-items-center rounded-xl bg-primary/10 text-primary">
                            <i class="ti ti-qrcode text-lg" aria-hidden="true"></i>
                        </span>
                        <span class="pt-1.5">Bayar sekali per event via QRIS, bukan langganan bulanan.</span>
                    </li>
                    <li class="flex items-start gap-3">
                        <span class="grid h-9 w-9 shrink-0 place-items-center rounded-xl bg-primary/10 text-primary">
                            <i class="ti ti-bolt text-lg" aria-hidden="true"></i>
                        </span>
                        <span class="pt-1.5">Aktivasi otomatis setelah pembayaran tanpa biaya tersembunyi.</span>
                    </li>
                    <li class="flex items-start gap-3">
                        <span class="grid h-9 w-9 shrink-0 place-items-center rounded-xl bg-primary/10 text-primary">
                            <i class="ti ti-adjustments text-lg" aria-hidden="true"></i>
                        </span>
                        <span class="pt-1.5">Format nilai dan kategori mengikuti juknis panitia.</span>
                    </li>
                </ul>
            </div>

            {{-- Kolom kanan: kartu paket --}}
            <div class="lg:col-span-8">
                <div class="grid grid-cols-1 items-stretch gap-5 {{ $kolomGrid }}">
                    @foreach($plans as $plan)
                        @php
                            $isOwned = $eventner && $eventner->saas_plan_id === $plan['id'];
                            $rekomendasi = $plan['highlight'];
                            $kartu = $rekomendasi
                                ? 'border border-deep-slate bg-deep-slate shadow-[0_22px_50px_rgba(17,24,39,0.25)]'
                                : 'surface-card';
                            $judulKelas = $rekomendasi ? '!text-white' : 'text-deep-slate';
                            $hargaKelas = $rekomendasi ? 'text-white' : 'text-deep-slate';
                            $redupKelas = $rekomendasi ? 'text-[#c6cbd6]' : 'text-on-surface-variant';
                            $teksKelas = $rekomendasi ? 'text-white/90' : 'text-on-surface';
                            $cekKelas = $rekomendasi ? 'bg-secondary/20 text-secondary' : 'bg-primary/10 text-primary';
                            $tautanKelas = $rekomendasi ? 'text-secondary' : 'text-primary';
                            $garisKelas = $rekomendasi ? 'border-white/15' : 'border-outline-variant/60';
                            $tombolRedup = $rekomendasi ? 'btn-ghost-light' : 'btn-ghost';

                            if ($plan['is_free']) {
                                $features = \App\Support\Pricing::baseFeatures();
                            } else {
                                $features = array_merge(
                                    ['Semua fitur paket gratis'],
                                    array_map(
                                        fn ($key) => config("eventner_features.{$key}.label", $key),
                                        $plan['features']
                                    ),
                                    [$plan['is_contact'] ? 'Aktivasi oleh admin setelah konfirmasi' : 'Aktivasi otomatis setelah bayar']
                                );
                            }

                            $visibleFeatures = array_slice($features, 0, 5);
                            $hiddenFeatures = array_slice($features, 5);
                        @endphp
                        <div class="{{ $kartu }} relative flex flex-col rounded-2xl p-6 md:p-7">
                            <div class="flex items-start justify-between gap-3">
                                <div>
                                    <h3 class="text-xl font-extrabold {{ $judulKelas }}">{{ $plan['name'] }}</h3>
                                    @if($plan['description'])
                                        <p class="mt-1 text-sm {{ $redupKelas }}">{{ $plan['description'] }}</p>
                                    @endif
                                </div>
                                @if($rekomendasi)
                                    <span class="shrink-0 rounded-full bg-secondary px-3 py-1 text-xs font-bold text-deep-slate">Rekomendasi</span>
                                @endif
                            </div>

                            <div class="mt-5 border-b pb-5 {{ $garisKelas }}">
                                @if($plan['is_free'])
                                    <span class="font-display text-4xl font-extrabold {{ $judulKelas }}">Rp 0</span>
                                    <p class="mt-1 text-xs {{ $redupKelas }}">Gratis untuk event standar</p>
                                @elseif($plan['is_contact'])
                                    <span class="font-display text-4xl font-extrabold {{ $hargaKelas }}">Kustom</span>
                                    <p class="mt-1 text-xs {{ $redupKelas }}">Harga disepakati bersama admin</p>
                                @else
                                    @if($plan['has_discount'])
                                        <span class="block text-sm line-through {{ $redupKelas }}">Rp {{ number_format($plan['price'], 0, ',', '.') }}</span>
                                        <span class="font-display text-4xl font-extrabold {{ $hargaKelas }}">Rp {{ number_format($plan['effective_price'], 0, ',', '.') }}</span>
                                        <span class="mt-1 inline-block rounded-full bg-secondary px-2.5 py-0.5 text-[11px] font-bold text-deep-slate">Hemat {{ $plan['discount_percent'] }}%</span>
                                    @else
                                        <span class="font-display text-4xl font-extrabold {{ $hargaKelas }}">Rp {{ number_format($plan['effective_price'], 0, ',', '.') }}</span>
                                    @endif
                                    <p class="mt-1 text-xs {{ $redupKelas }}">Sekali bayar per event</p>
                                @endif
                            </div>

                            <ul class="mt-5 flex flex-1 flex-col gap-3 text-sm {{ $teksKelas }}">
                                @foreach($visibleFeatures as $feature)
                                    <li class="flex items-start gap-2.5">
                                        <span class="mt-0.5 grid h-5 w-5 shrink-0 place-items-center rounded-full {{ $cekKelas }}"><i class="ti ti-check text-xs"></i></span>
                                        <span>{{ $feature }}</span>
                                    </li>
                                @endforeach
                            </ul>

                            @if($hiddenFeatures)
                                <details class="pricing-more mt-4 text-sm {{ $teksKelas }}">
                                    <summary class="inline-flex min-h-[40px] cursor-pointer list-none items-center gap-1 font-semibold {{ $tautanKelas }} hover:underline">
                                        <i class="ti ti-chevron-down transition-transform"></i>
                                        <span class="pricing-more-open">Lihat {{ count($hiddenFeatures) }} fitur lain</span>
                                        <span class="pricing-more-close">Sembunyikan fitur</span>
                                    </summary>
                                    <ul class="mt-2 flex flex-col gap-3">
                                        @foreach($hiddenFeatures as $feature)
                                            <li class="flex items-start gap-2.5">
                                                <span class="mt-0.5 grid h-5 w-5 shrink-0 place-items-center rounded-full {{ $cekKelas }}"><i class="ti ti-check text-xs"></i></span>
                                                <span>{{ $feature }}</span>
                                            </li>
                                        @endforeach
                                    </ul>
                                </details>
                            @endif

                            <div class="mt-6">
                                @if($plan['is_contact'])
                                    <a href="{{ $plan['contact_url'] ?: route('help') }}"
                                        @if($plan['contact_url']) target="_blank" rel="noopener" @endif
                                        class="{{ $rekomendasi ? 'btn-primary' : 'btn-ghost' }} w-full justify-center">
                                        <i class="ti ti-message-circle"></i> Hubungi Admin
                                    </a>
                                @elseif(!auth()->check())
                                    <a href="{{ route('register.eventner') }}?plan={{ urlencode($plan['slug']) }}"
                                        class="{{ $rekomendasi ? 'btn-primary' : 'btn-ghost' }} w-full justify-center">
                                        {{ $plan['is_free'] ? 'Daftar Gratis' : 'Pilih Paket Ini' }}
                                    </a>
                                @elseif($eventner)
                                    @if($isOwned && $hasPaid)
                                        <span class="btn-primary pointer-events-none w-full justify-center opacity-60"><i class="ti ti-circle-check"></i> Paket Anda</span>
                                    @elseif($isOwned)
                                        <a href="{{ route('eventner.billing.upgrade') }}" class="btn-primary w-full justify-center"><i class="ti ti-bolt"></i> Aktifkan Sekarang</a>
                                    @elseif($hasPaid)
                                        <a href="{{ route('dashboard') }}" class="{{ $tombolRedup }} w-full justify-center">Ke Dashboard</a>
                                    @else
                                        <a href="{{ route('eventner.billing.upgrade') }}" class="{{ $rekomendasi ? 'btn-primary' : 'btn-ghost' }} w-full justify-center">Pilih Paket Ini</a>
                                    @endif
                                @else
                                    <a href="{{ route('dashboard') }}" class="{{ $rekomendasi ? 'btn-primary' : 'btn-ghost' }} w-full justify-center">Ke Dashboard</a>
                                @endif
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
        </div>
    </div>
</section>
