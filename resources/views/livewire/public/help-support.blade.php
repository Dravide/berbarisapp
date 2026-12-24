@php
    $phone = $contact['phone'] ?? '';
    $email = $contact['email'] ?? '';
    $waNumber = preg_replace('/[^0-9]/', '', $phone);
    if (str_starts_with($waNumber, '0')) {
        $waNumber = '62' . substr($waNumber, 1);
    }
    $instagram = $social['instagram'] ?? '';
    $hasContact = $waNumber !== '' || $email !== '' || $instagram !== '';
@endphp

<div x-data="{ q: '' }">
    {{-- Page Header: seragam dengan /eventner & /fitur --}}
    <section class="border-b-4 border-secondary bg-surface py-10 md:py-14">
        <div class="container-landing">
            <nav class="mb-4 flex items-center gap-2 text-xs font-medium text-on-surface-variant" aria-label="Breadcrumb">
                <a href="{{ url('/') }}" class="transition hover:text-primary">Beranda</a>
                <i class="ti ti-chevron-right text-[11px] opacity-60"></i>
                <span class="font-semibold text-deep-slate">Bantuan &amp; Support</span>
            </nav>

            <div class="flex flex-col justify-between gap-6 lg:flex-row lg:items-end">
                <div class="max-w-2xl">
                    <span class="overline">
                        <span class="h-px w-6 bg-primary"></span>
                        Pusat Bantuan
                    </span>
                    <h1 class="mt-3 font-display text-3xl font-extrabold leading-tight tracking-tight text-deep-slate md:text-4xl">
                        Bantuan &amp; Support
                    </h1>
                    <p class="mt-3 text-base leading-relaxed text-on-surface-variant">
                        Temukan jawaban cepat seputar pendaftaran, portal sekolah, voting, e-tiket, atau hubungi tim support kami secara langsung.
                    </p>
                </div>

                <div class="flex flex-wrap items-center gap-3 shrink-0">
                    @if($waNumber !== '')
                        <a href="https://wa.me/{{ $waNumber }}" target="_blank" rel="noopener noreferrer" class="btn-primary min-h-[44px]">
                            <i class="ti ti-brand-whatsapp text-lg"></i>
                            Chat WhatsApp
                        </a>
                    @endif
                    <a href="{{ route('public.features') }}" class="btn-ghost min-h-[44px]">Lihat Fitur</a>
                </div>
            </div>
        </div>
    </section>

    {{-- Saluran Kontak Cepat --}}
    @if($hasContact)
    <section class="bg-surface-container-lowest py-12 md:py-16">
        <div class="container-landing">
            <div class="grid gap-5 md:grid-cols-3">
                @if($waNumber !== '')
                <div class="flex flex-col justify-between rounded-2xl border border-outline-variant/70 bg-white p-6 shadow-[0_6px_20px_rgba(17,24,39,0.04)] transition hover:border-primary/40">
                    <div>
                        <div class="mb-4 flex h-11 w-11 items-center justify-center rounded-xl bg-emerald-500/10 text-emerald-600">
                            <i class="ti ti-brand-whatsapp text-2xl"></i>
                        </div>
                        <h2 class="font-display text-lg font-bold text-deep-slate">WhatsApp Support</h2>
                        <p class="mt-1.5 text-sm leading-relaxed text-on-surface-variant">
                            Respon paling cepat untuk kendala pendaftaran, pembayaran, maupun persiapan hari-H.
                        </p>
                        @if($phone !== '')
                            <p class="mt-2 font-mono text-xs font-semibold text-deep-slate">{{ $phone }}</p>
                        @endif
                    </div>
                    <div class="mt-5">
                        <a href="https://wa.me/{{ $waNumber }}" target="_blank" rel="noopener noreferrer"
                           class="inline-flex items-center gap-2 rounded-lg bg-emerald-600 px-4 py-2.5 text-xs font-bold text-white transition hover:bg-emerald-700">
                            <i class="ti ti-brand-whatsapp text-base"></i> Chat Sekarang
                        </a>
                    </div>
                </div>
                @endif

                @if($email !== '')
                <div class="flex flex-col justify-between rounded-2xl border border-outline-variant/70 bg-white p-6 shadow-[0_6px_20px_rgba(17,24,39,0.04)] transition hover:border-primary/40">
                    <div>
                        <div class="mb-4 flex h-11 w-11 items-center justify-center rounded-xl bg-primary/10 text-primary">
                            <i class="ti ti-mail text-2xl"></i>
                        </div>
                        <h2 class="font-display text-lg font-bold text-deep-slate">Email Resmi</h2>
                        <p class="mt-1.5 text-sm leading-relaxed text-on-surface-variant">
                            Cocok untuk pertanyaan detail, kerja sama event besar, atau permintaan faktur resmi.
                        </p>
                        <p class="mt-2 font-mono text-xs font-semibold text-deep-slate">{{ $email }}</p>
                    </div>
                    <div class="mt-5">
                        <a href="mailto:{{ $email }}"
                           class="btn-ghost py-2 text-xs">
                            <i class="ti ti-mail text-base"></i> Kirim Email
                        </a>
                    </div>
                </div>
                @endif

                @if($instagram !== '')
                <div class="flex flex-col justify-between rounded-2xl border border-outline-variant/70 bg-white p-6 shadow-[0_6px_20px_rgba(17,24,39,0.04)] transition hover:border-primary/40">
                    <div>
                        <div class="mb-4 flex h-11 w-11 items-center justify-center rounded-xl bg-pink-500/10 text-pink-600">
                            <i class="ti ti-brand-instagram text-2xl"></i>
                        </div>
                        <h2 class="font-display text-lg font-bold text-deep-slate">Instagram</h2>
                        <p class="mt-1.5 text-sm leading-relaxed text-on-surface-variant">
                            Ikuti pembaruan fitur, dokumentasi event, dan tips pengelolaan lomba baris-berbaris.
                        </p>
                    </div>
                    <div class="mt-5">
                        <a href="{{ $instagram }}" target="_blank" rel="noopener noreferrer"
                           class="btn-ghost py-2 text-xs">
                            <i class="ti ti-brand-instagram text-base"></i> Buka Instagram
                        </a>
                    </div>
                </div>
                @endif
            </div>
        </div>
    </section>
    @endif

    {{-- Panduan Singkat per Peran --}}
    <section class="border-t border-outline-variant/40 bg-surface-container-low py-12 md:py-16">
        <div class="container-landing">
            <div class="max-w-2xl">
                <span class="overline">
                    <span class="h-px w-6 bg-primary"></span>
                    Panduan Cepat
                </span>
                <h2 class="mt-3 font-display text-2xl font-extrabold text-deep-slate md:text-3xl">
                    Sesuai peran Anda di event
                </h2>
            </div>

            <div class="mt-8 grid gap-5 md:grid-cols-3">
                <div class="rounded-2xl border border-outline-variant/65 bg-white p-6">
                    <span class="inline-flex h-10 w-10 items-center justify-center rounded-xl bg-primary/10 text-primary">
                        <i class="ti ti-clipboard-check text-xl"></i>
                    </span>
                    <h3 class="mt-4 font-display text-base font-bold text-deep-slate">Panitia / Eventner</h3>
                    <p class="mt-2 text-sm leading-relaxed text-on-surface-variant">
                        Masuk ke dasbor untuk mengatur kategori lomba, verifikasi berkas, bagi barak peserta, hingga mencetak rekap juara.
                    </p>
                    <a href="{{ route('login') }}" class="mt-4 inline-flex items-center gap-1 text-xs font-bold text-primary hover:underline">
                        Masuk ke Dasbor <i class="ti ti-arrow-right"></i>
                    </a>
                </div>

                <div class="rounded-2xl border border-outline-variant/65 bg-white p-6">
                    <span class="inline-flex h-10 w-10 items-center justify-center rounded-xl bg-secondary/35 text-deep-slate">
                        <i class="ti ti-school text-xl"></i>
                    </span>
                    <h3 class="mt-4 font-display text-base font-bold text-deep-slate">Pelatih / Kontingen Sekolah</h3>
                    <p class="mt-2 text-sm leading-relaxed text-on-surface-variant">
                        Tidak perlu login di halaman panitia. Gunakan <strong>Magic Link</strong> yang dikirim panitia untuk melengkapi data pasukan, cek barak, dan unduh sertifikat.
                    </p>
                    <a href="{{ route('public.eventners') }}" class="mt-4 inline-flex items-center gap-1 text-xs font-bold text-primary hover:underline">
                        Cari Event Berjalan <i class="ti ti-arrow-right"></i>
                    </a>
                </div>

                <div class="rounded-2xl border border-outline-variant/65 bg-white p-6">
                    <span class="inline-flex h-10 w-10 items-center justify-center rounded-xl bg-sky-500/10 text-sky-600">
                        <i class="ti ti-ticket text-xl"></i>
                    </span>
                    <h3 class="mt-4 font-display text-base font-bold text-deep-slate">Penonton &amp; Suporter</h3>
                    <p class="mt-2 text-sm leading-relaxed text-on-surface-variant">
                        Beli e-tiket resmi, kirim dukungan voting online via QRIS, dan pantau papan skor langsung dari halaman event pilihan Anda.
                    </p>
                    <a href="{{ route('public.eventners') }}" class="mt-4 inline-flex items-center gap-1 text-xs font-bold text-primary hover:underline">
                        Lihat Daftar Event <i class="ti ti-arrow-right"></i>
                    </a>
                </div>
            </div>
        </div>
    </section>

    {{-- FAQ dengan Pencarian Instan --}}
    <section class="bg-surface py-14 md:py-20">
        <div class="container-landing">
            <div class="grid grid-cols-1 gap-8 lg:grid-cols-12 lg:gap-12">
                <div class="lg:col-span-4">
                    <span class="overline">
                        <span class="h-px w-6 bg-primary"></span>
                        FAQ
                    </span>
                    <h2 class="mt-3 font-display text-2xl font-extrabold text-deep-slate md:text-3xl">
                        Pertanyaan yang Sering Diajukan
                    </h2>
                    <p class="mt-3 text-sm leading-relaxed text-on-surface-variant">
                        Ketik kata kunci di bawah untuk menyaring jawaban dengan cepat.
                    </p>

                    <div class="relative mt-5">
                        <i class="ti ti-search pointer-events-none absolute left-3.5 top-1/2 -translate-y-1/2 text-base text-on-surface-variant"></i>
                        <input type="text"
                               x-model="q"
                               placeholder="Cari mis. magic link, voting, tiket..."
                               class="field-input w-full pl-10 pr-9"
                               aria-label="Cari pertanyaan FAQ">
                        <button type="button"
                                x-show="q.length > 0"
                                x-cloak
                                @click="q = ''"
                                class="absolute right-2.5 top-1/2 -translate-y-1/2 rounded-md p-1 text-on-surface-variant hover:text-deep-slate cursor-pointer"
                                aria-label="Hapus pencarian">
                            <i class="ti ti-x text-sm"></i>
                        </button>
                    </div>
                </div>

                <div class="space-y-3 lg:col-span-8">
                    @foreach($faqs as $index => $faq)
                        @php
                            $faqText = mb_strtolower(($faq['question'] ?? '') . ' ' . ($faq['answer'] ?? ''));
                        @endphp
                        <details class="group overflow-hidden rounded-2xl border border-outline-variant/65 bg-white shadow-[0_2px_10px_rgba(17,24,39,0.03)]"
                                 wire:key="help-faq-{{ $index }}"
                                 x-show="q.trim() === '' || {{ Js::from($faqText) }}.includes(q.trim().toLowerCase())">
                            <summary class="flex cursor-pointer list-none items-center justify-between gap-4 p-5 text-sm font-bold text-deep-slate transition hover:bg-surface-container-low sm:text-base">
                                <span>{{ $faq['question'] ?? '' }}</span>
                                <span class="flex h-7 w-7 shrink-0 items-center justify-center rounded-full bg-primary/10 text-primary transition group-open:rotate-180">
                                    <i class="ti ti-chevron-down text-base"></i>
                                </span>
                            </summary>
                            <div class="border-t border-outline-variant/40 px-5 py-4 text-sm leading-relaxed text-on-surface-variant">
                                {{ $faq['answer'] ?? '' }}
                                @if(str_contains(($faq['answer'] ?? ''), 'Kebijakan Privasi'))
                                    <a href="{{ route('privacy') }}" class="font-bold text-primary hover:underline">Kebijakan Privasi</a>
                                @endif
                            </div>
                        </details>
                    @endforeach
                </div>
            </div>
        </div>
    </section>

    {{-- CTA Bawah: selaras dengan /fitur (Deep Slate + kontras tinggi) --}}
    <section class="bg-deep-slate py-14 md:py-20">
        <div class="container-landing">
            <div class="flex flex-col items-start justify-between gap-6 md:flex-row md:items-center">
                <div class="max-w-xl">
                    <h2 class="font-display text-2xl font-extrabold !text-white md:text-3xl">Masih butuh bantuan?</h2>
                    <p class="mt-2.5 text-sm leading-relaxed text-white/75 md:text-base">
                        Tim support kami siap membantu kendala akun, pendaftaran, maupun persiapan hari pelaksanaan event Anda.
                    </p>
                </div>
                <div class="flex flex-wrap items-center gap-3 shrink-0">
                    @if($waNumber !== '')
                        <a href="https://wa.me/{{ $waNumber }}" target="_blank" rel="noopener noreferrer" class="btn-primary min-h-[44px]">
                            <i class="ti ti-brand-whatsapp text-lg"></i> Hubungi via WhatsApp
                        </a>
                    @endif
                    <a href="{{ route('register.eventner') }}" class="btn-ghost-light min-h-[44px]">
                        Daftarkan Event
                    </a>
                </div>
            </div>
        </div>
    </section>
</div>
