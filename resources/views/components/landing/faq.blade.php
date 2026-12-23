@php
    $data = json_decode($section?->content ?? 'null', true) ?? $defaults ?? [];
    $title = $data['title'] ?? 'Pertanyaan yang sering diajukan';
    $items = $data['items'] ?? [];

    $kontak = json_decode(\App\Models\Setting::get('landing_contact') ?? 'null', true) ?? [];
    $phone = $kontak['phone'] ?? '';
    $email = $kontak['email'] ?? '';
    $address = $kontak['address'] ?? '';
    $waUrl = wa_me_url($phone);
    $hasFaq = count($items) > 0;
@endphp

@if($hasFaq || $phone || $email || $address)
<section id="faq" class="section-pad bg-surface-container-low">
    <div class="container-landing">
        <div class="{{ $hasFaq ? 'grid grid-cols-1 gap-8 lg:grid-cols-12 lg:items-start lg:gap-12' : 'mx-auto max-w-xl' }}">
            {{-- Kolom kiri: judul + kartu kontak --}}
            <div class="{{ $hasFaq ? 'lg:col-span-4' : '' }}">
                <h2 class="text-3xl font-extrabold tracking-tight md:text-4xl">{{ $title }}</h2>
                <p class="mt-3 text-sm text-on-surface-variant md:text-base">Jawaban singkat sebelum Anda mendaftarkan event.</p>

                <aside id="contact" class="surface-card mt-6 p-6">
                    <h3 class="font-display text-lg font-extrabold text-deep-slate">Masih ada yang ingin ditanyakan?</h3>
                    <p class="mt-1 text-sm text-on-surface-variant">Tim kami siap membantu persiapan event Anda.</p>

                    <ul class="mt-5 space-y-3.5 text-sm">
                        @if($phone)
                        <li>
                            <a href="tel:{{ $phone }}" class="flex items-center gap-3 text-on-surface-variant transition hover:text-primary">
                                <span class="flex h-9 w-9 shrink-0 items-center justify-center rounded-xl bg-primary/10 text-primary">
                                    <i class="ti ti-phone text-lg"></i>
                                </span>
                                <span>{{ $phone }}</span>
                            </a>
                        </li>
                        @endif
                        @if($email)
                        <li>
                            <a href="mailto:{{ $email }}" class="flex items-center gap-3 break-all text-on-surface-variant transition hover:text-primary">
                                <span class="flex h-9 w-9 shrink-0 items-center justify-center rounded-xl bg-primary/10 text-primary">
                                    <i class="ti ti-mail text-lg"></i>
                                </span>
                                <span>{{ $email }}</span>
                            </a>
                        </li>
                        @endif
                        @if($address)
                        <li class="flex items-start gap-3 text-on-surface-variant">
                            <span class="flex h-9 w-9 shrink-0 items-center justify-center rounded-xl bg-primary/10 text-primary">
                                <i class="ti ti-map-pin text-lg"></i>
                            </span>
                            <span class="pt-1.5">{{ $address }}</span>
                        </li>
                        @endif
                    </ul>

                    @if($waUrl)
                        <a href="{{ $waUrl }}" target="_blank" rel="noopener" class="btn-secondary mt-5 w-full">
                            <i class="ti ti-brand-whatsapp text-lg"></i>
                            Hubungi via WhatsApp
                        </a>
                    @endif
                </aside>
            </div>

            {{-- Kolom kanan: daftar pertanyaan --}}
            @if($hasFaq)
            <div class="space-y-3 lg:col-span-8">
                @foreach($items as $index => $item)
                <details class="surface-card group overflow-hidden p-0" @if($index === 0) open @endif wire:key="faq-{{ $index }}">
                    <summary class="flex min-h-[56px] cursor-pointer list-none items-center justify-between gap-4 px-5 py-4 font-semibold text-deep-slate transition hover:bg-surface-container-low">
                        <span>{{ $item['question'] ?? '' }}</span>
                        <span class="flex h-7 w-7 shrink-0 items-center justify-center rounded-full bg-primary/10 text-primary transition group-open:rotate-180">
                            <i class="ti ti-chevron-down"></i>
                        </span>
                    </summary>
                    <div class="px-5 pb-5 text-sm leading-relaxed text-on-surface-variant">
                        {{ $item['answer'] ?? '' }}
                    </div>
                </details>
                @endforeach
            </div>
            @endif
        </div>
    </div>
</section>
@endif
