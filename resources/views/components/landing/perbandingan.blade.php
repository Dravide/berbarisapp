@php
    $data = json_decode($section?->content ?? 'null', true) ?? [];
    $title = $data['title'] ?? 'Bandingkan rincian fitur antar paket';
    $subtitle = $data['subtitle'] ?? 'Fitur dasar sudah terbuka di paket gratis. Fitur premium dibuka sekali bayar per event, tanpa langganan bulanan.';

    $matriks = \App\Support\Pricing::comparisonMatrix();
    $plans = $matriks['plans'];
    $rows = $matriks['rows'];

    $kolomRekomendasi = [];
    foreach ($plans as $i => $plan) {
        $kolomRekomendasi[$i] = (bool) ($plan['highlight'] ?? false);
    }
@endphp

<section id="perbandingan" class="bg-surface pb-20 md:pb-28">
    <div class="container-landing">
        <details class="compare-details overflow-hidden rounded-2xl border border-outline-variant/70 bg-white shadow-[0_1px_3px_rgba(17,24,39,0.05)]">
            <summary class="flex min-h-[60px] cursor-pointer list-none items-center justify-between gap-4 px-5 py-4 transition hover:bg-surface-container-low md:px-6">
                <div>
                    <h2 class="font-display text-base font-bold text-deep-slate md:text-lg">{{ $title }}</h2>
                    <p class="mt-0.5 text-xs text-on-surface-variant md:text-sm">{{ $subtitle }}</p>
                </div>
                <span class="flex h-9 w-9 shrink-0 items-center justify-center rounded-full bg-primary/10 text-primary">
                    <i class="ti ti-chevron-down text-lg transition-transform duration-200" aria-hidden="true"></i>
                </span>
            </summary>

            <div class="overflow-x-auto border-t border-outline-variant/60">
                <table class="w-full min-w-[560px] border-collapse text-sm">
                    <thead>
                        <tr class="bg-surface-container-low/60">
                            <th scope="col" class="sticky left-0 w-1/2 bg-white px-5 py-4 text-left font-display text-sm font-bold text-deep-slate">Fitur</th>
                            @foreach($plans as $i => $plan)
                                <th scope="col" class="px-4 py-4 text-center align-bottom {{ $kolomRekomendasi[$i] ? 'bg-primary/5' : '' }}">
                                    <span class="block font-display text-sm font-bold text-deep-slate md:text-base">{{ $plan['name'] }}</span>
                                    <span class="mt-0.5 block text-xs font-normal text-on-surface-variant">
                                        @if($plan['is_free'])
                                            Rp 0
                                        @elseif($plan['is_contact'] ?? false)
                                            Kustom
                                        @elseif($plan['has_discount'] ?? false)
                                            <span class="line-through">Rp {{ number_format($plan['price'], 0, ',', '.') }}</span>
                                            Rp {{ number_format($plan['effective_price'], 0, ',', '.') }}
                                        @else
                                            Rp {{ number_format($plan['effective_price'], 0, ',', '.') }}
                                        @endif
                                    </span>
                                    @if($kolomRekomendasi[$i])
                                        <span class="mt-1.5 inline-block rounded-full bg-secondary px-2.5 py-0.5 text-[11px] font-bold text-deep-slate">Rekomendasi</span>
                                    @endif
                                </th>
                            @endforeach
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($rows as $row)
                        <tr class="border-t border-outline-variant/50">
                            <th scope="row" class="sticky left-0 bg-white px-5 py-3.5 text-left font-medium text-on-surface">{{ $row['label'] }}</th>
                            @foreach($plans as $i => $plan)
                            @php $ada = $row['cells'][$i]; @endphp
                            <td class="px-4 py-3.5 text-center {{ $kolomRekomendasi[$i] ? 'bg-primary/5' : '' }}">
                                @if($ada)<span class="sr-only">Termasuk</span><i class="ti ti-check text-lg text-primary" aria-hidden="true"></i>@else<span class="sr-only">Tidak termasuk</span><i class="ti ti-minus text-lg text-[#5c6070]" aria-hidden="true"></i>@endif
                            </td>
                            @endforeach
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </details>
    </div>
</section>
