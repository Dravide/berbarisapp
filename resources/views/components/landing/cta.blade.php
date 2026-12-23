@php
    $data = json_decode($section?->content ?? 'null', true) ?? $defaults ?? [];
    $heading = $data['heading'] ?? 'Siap menyiapkan event berikutnya?';
    $description = $data['description'] ?? ('Daftarkan penyelenggara di ' . app_name() . ' sekarang dan susun halaman pendaftaran, format nilai juri, sampai sertifikat di satu tempat.');
    $buttonText = $data['button_text'] ?? 'Daftarkan Event Sekarang';
    $buttonUrl = $data['button_url'] ?? route('register.eventner');
    $kontak = json_decode(\App\Models\Setting::get('landing_contact') ?? 'null', true) ?? [];
    $waUrl = wa_me_url($kontak['phone'] ?? '');
@endphp

<section id="cta" class="bg-secondary py-16 text-deep-slate md:py-24">
    <div class="container-landing">
        <div class="grid grid-cols-1 items-center gap-8 lg:grid-cols-[1fr_auto] lg:gap-12">
            <div>
                <h2 class="max-w-xl font-display text-3xl font-extrabold leading-[1.08] tracking-tight text-deep-slate sm:text-4xl lg:text-5xl">
                    {{ $heading }}
                </h2>
                <p class="mt-4 max-w-2xl text-base text-[#1f2937] md:text-lg">
                    {{ $description }}
                </p>
            </div>

            <div class="flex flex-wrap items-center gap-3">
                <a href="{{ $buttonUrl }}" class="btn-dark min-h-[48px] px-6">
                    {{ $buttonText }}
                </a>
                @if($waUrl)
                    <a href="{{ $waUrl }}" target="_blank" rel="noopener" class="btn-outline-dark min-h-[48px] px-6">
                        Konsultasi Dulu
                    </a>
                @endif
            </div>
        </div>
    </div>
</section>
