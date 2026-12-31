@php
    $hasil = $this->hasil;
    $adaHasil = $hasil && $hasil['jumlah_baris'] > 0;
    $nisnDicari = \App\Services\PencarianSertifikat::normalkan($this->nisn);
    $salahFormat = $errors->has('nisn');
@endphp

<div>
    @if (! $adaHasil)

        {{-- ============================================================
             Page Header + Focal Search Card (selaras dengan /, /help, /fitur)
             ============================================================ --}}
        <section class="border-b-4 border-secondary bg-surface py-10 md:py-14 lg:py-16">
            <div class="container-landing">
                <nav class="mb-5 flex items-center gap-2 text-xs font-medium text-on-surface-variant" aria-label="Breadcrumb">
                    <a href="{{ platform_url('/') }}" class="transition hover:text-primary">Beranda</a>
                    <i class="ti ti-chevron-right text-[11px] opacity-60" aria-hidden="true"></i>
                    <span class="font-semibold text-deep-slate">E-Sertifikat</span>
                </nav>

                <div class="grid grid-cols-1 items-start gap-8 lg:grid-cols-12 lg:items-center lg:gap-12">
                    {{-- Kolom kiri: judul + konteks --}}
                    <div class="lg:col-span-6">
                        <span class="overline no-underline">
                            <span class="h-px w-6 bg-primary"></span>
                            Portal Sertifikat Digital
                        </span>

                        <h1 class="mt-3 font-display text-3xl font-extrabold leading-[1.12] tracking-tight text-deep-slate sm:text-4xl lg:text-[42px]">
                            @if ($hasil)
                                NISN {{ $nisnDicari }} belum terdaftar di lomba mana pun
                            @else
                                Unduh e-sertifikat lomba Anda
                            @endif
                        </h1>

                        <p class="mt-4 max-w-xl text-base leading-relaxed text-on-surface-variant">
                            @if ($hasil)
                                Kami tidak menemukan sertifikat atas nomor itu. Periksa kembali angkanya sebelum menghubungi panitia.
                            @else
                                Masukkan NISN untuk melihat sertifikat dari seluruh lomba baris-berbaris yang pernah Anda ikuti.
                            @endif
                        </p>

                        <ul class="mt-6 flex flex-wrap gap-x-6 gap-y-2.5 text-sm font-medium text-on-surface" aria-label="Cakupan layanan e-sertifikat">
                            <li class="inline-flex items-center gap-2">
                                <i class="ti ti-id text-lg text-primary" aria-hidden="true"></i>
                                Anggota pasukan &amp; danton
                            </li>
                            <li class="inline-flex items-center gap-2">
                                <i class="ti ti-file-type-pdf text-lg text-primary" aria-hidden="true"></i>
                                PDF siap cetak
                            </li>
                            <li class="inline-flex items-center gap-2">
                                <i class="ti ti-award text-lg text-primary" aria-hidden="true"></i>
                                Lintas semua event
                            </li>
                        </ul>
                    </div>

                    {{-- Kolom kanan: kartu pencarian NISN (focal point) --}}
                    <div class="lg:col-span-6">
                        <form wire:submit="cari" class="surface-card p-5 sm:p-6 md:p-7" novalidate>
                            <label for="nisn" class="block font-display text-xs font-bold uppercase tracking-wider text-on-surface-variant">
                                Nomor Induk Siswa Nasional (NISN)
                            </label>

                            <div class="mt-2.5 flex flex-col gap-3 sm:flex-row">
                                <input
                                    id="nisn"
                                    type="text"
                                    wire:model="nisn"
                                    inputmode="numeric"
                                    autocomplete="off"
                                    maxlength="14"
                                    autofocus
                                    aria-invalid="{{ $salahFormat ? 'true' : 'false' }}"
                                    aria-describedby="{{ $salahFormat ? 'nisn-error nisn-hint' : 'nisn-hint' }}"
                                    class="field-input min-h-[48px] w-full flex-1 font-mono text-lg font-medium tracking-[0.14em] placeholder:tracking-[0.12em] {{ $salahFormat ? '!border-error !ring-error/15' : '' }}"
                                    placeholder="0071234567">

                                <button
                                    type="submit"
                                    class="btn-primary min-h-[48px] w-full shrink-0 px-6 active:scale-[0.99] sm:w-auto"
                                    wire:loading.attr="disabled"
                                    wire:target="cari">
                                    <span wire:loading.remove wire:target="cari" class="inline-flex items-center gap-2">
                                        <i class="ti ti-search text-base" aria-hidden="true"></i>
                                        Cari Sertifikat
                                    </span>
                                    <span wire:loading wire:target="cari" class="inline-flex items-center gap-2">
                                        <i class="ti ti-loader-2 animate-spin text-base" aria-hidden="true"></i>
                                        Mencari...
                                    </span>
                                </button>
                            </div>

                            @error('nisn')
                                <div id="nisn-error" role="alert" class="mt-3 flex items-start gap-2 rounded-lg border border-error/30 bg-[#fff1f2] px-3.5 py-2.5 text-sm font-medium text-error">
                                    <i class="ti ti-alert-circle mt-0.5 shrink-0 text-base" aria-hidden="true"></i>
                                    <span>{{ $message }}</span>
                                </div>
                            @enderror

                            <p id="nisn-hint" class="mt-3 text-xs leading-relaxed text-on-surface-variant">
                                10 digit, tertera di kartu pelajar, rapor, atau data pokok pendidikan sekolah. Ini NISN milik siswa, bukan NPSN sekolah.
                            </p>
                        </form>
                    </div>
                </div>
            </div>
        </section>

        {{-- ============================================================
             Konten bawah: saran saat kosong, atau panduan singkat
             ============================================================ --}}
        <section class="bg-surface-container-lowest py-12 md:py-16">
            <div class="container-landing">
                @if ($hasil)
                    <div class="surface-card mx-auto max-w-3xl p-6 sm:p-8">
                        <div class="flex items-start gap-4">
                            <span class="flex h-11 w-11 shrink-0 items-center justify-center rounded-xl bg-primary/10 text-[#004cca]">
                                <i class="ti ti-file-off text-2xl" aria-hidden="true"></i>
                            </span>
                            <div class="min-w-0 flex-1">
                                <h2 class="font-display text-lg font-bold text-deep-slate sm:text-xl">
                                    Hal yang perlu diperiksa kembali
                                </h2>
                                <p class="mt-1 text-sm text-on-surface-variant">
                                    Beberapa penyebab umum mengapa nomor belum memunculkan daftar sertifikat:
                                </p>
                            </div>
                        </div>

                        <ol class="mt-6 space-y-3.5">
                            <li class="flex items-start gap-3 text-sm leading-relaxed text-on-surface-variant">
                                <span class="mt-0.5 flex h-6 w-6 shrink-0 items-center justify-center rounded-full bg-primary/10 font-mono text-xs font-bold text-[#004cca]">1</span>
                                <span>Pastikan angkanya <strong class="font-semibold text-deep-slate">10 digit</strong> dan tidak tertukar dengan NPSN sekolah.</span>
                            </li>
                            <li class="flex items-start gap-3 text-sm leading-relaxed text-on-surface-variant">
                                <span class="mt-0.5 flex h-6 w-6 shrink-0 items-center justify-center rounded-full bg-primary/10 font-mono text-xs font-bold text-[#004cca]">2</span>
                                <span>NISN diisi panitia saat pendaftaran. Jika ada salah ketik pada data peserta, sertifikatnya ikut tidak ditemukan.</span>
                            </li>
                            <li class="flex items-start gap-3 text-sm leading-relaxed text-on-surface-variant">
                                <span class="mt-0.5 flex h-6 w-6 shrink-0 items-center justify-center rounded-full bg-primary/10 font-mono text-xs font-bold text-[#004cca]">3</span>
                                <span>Peserta yang terdaftar sebagai <strong class="font-semibold text-deep-slate">danton</strong> dicari dari NISN danton, bukan NISN anggota.</span>
                            </li>
                        </ol>

                        <div class="mt-7 flex flex-wrap items-center gap-3 border-t border-outline-variant/40 pt-5">
                            <button type="button" wire:click="ulangi" class="btn-primary min-h-[44px] active:scale-[0.99]">
                                <i class="ti ti-refresh text-base" aria-hidden="true"></i>
                                Coba NISN lain
                            </button>
                            <a href="{{ platform_url('/help') }}" class="btn-ghost min-h-[44px]">
                                <i class="ti ti-headset text-base" aria-hidden="true"></i>
                                Hubungi panitia
                            </a>
                        </div>
                    </div>
                @else
                    <div class="grid grid-cols-1 gap-8 lg:grid-cols-12 lg:gap-12">
                        <div class="lg:col-span-5">
                            <span class="overline no-underline">
                                <span class="h-px w-6 bg-primary"></span>
                                Informasi Layanan
                            </span>
                            <h2 class="mt-3 font-display text-2xl font-extrabold text-deep-slate md:text-3xl">
                                Satu tempat untuk arsip lomba Anda
                            </h2>
                            <p class="mt-3 text-sm leading-relaxed text-on-surface-variant sm:text-base">
                                Cukup masukkan NISN satu kali. Sistem akan menampilkan daftar event resmi yang pernah Anda ikuti, lengkap dengan gelar kejuaraan maupun sertifikat peserta dalam format PDF.
                            </p>
                        </div>

                        <div class="lg:col-span-7">
                            <div class="surface-card divide-y divide-outline-variant/50 overflow-hidden">
                                <div class="flex items-start gap-4 p-5 sm:p-6">
                                    <span class="flex h-10 w-10 shrink-0 items-center justify-center rounded-xl bg-primary/10 text-[#004cca]">
                                        <i class="ti ti-user-check text-xl" aria-hidden="true"></i>
                                    </span>
                                    <div class="min-w-0">
                                        <h3 class="font-display text-base font-bold text-deep-slate">Gunakan NISN pribadi peserta</h3>
                                        <p class="mt-1 text-sm leading-relaxed text-on-surface-variant">
                                            Masukkan 10 digit NISN milik siswa, bukan NPSN sekolah. Untuk posisi komandan peleton (danton), sistem mencari berdasarkan NISN danton yang tercatat pada pendaftaran pasukan.
                                        </p>
                                    </div>
                                </div>

                                <div class="flex items-start gap-4 p-5 sm:p-6">
                                    <span class="flex h-10 w-10 shrink-0 items-center justify-center rounded-xl bg-secondary/35 text-deep-slate">
                                        <i class="ti ti-file-download text-xl" aria-hidden="true"></i>
                                    </span>
                                    <div class="min-w-0">
                                        <h3 class="font-display text-base font-bold text-deep-slate">Status terbit mengikuti panitia event</h3>
                                        <p class="mt-1 text-sm leading-relaxed text-on-surface-variant">
                                            Lomba yang Anda ikuti tetap muncul di daftar meskipun sertifikat belum terbit. Tombol unduh PDF otomatis aktif segera setelah panitia mengaktifkan fitur dan mengunggah template sertifikat.
                                        </p>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                @endif
            </div>
        </section>

    @else

        {{-- ============================================================
             Page Header Hasil Pencarian
             ============================================================ --}}
        <section class="border-b-4 border-secondary bg-surface py-8 md:py-12">
            <div class="container-landing">
                <nav class="mb-4 flex flex-wrap items-center gap-2 text-xs font-medium text-on-surface-variant" aria-label="Breadcrumb">
                    <a href="{{ platform_url('/') }}" class="transition hover:text-primary">Beranda</a>
                    <i class="ti ti-chevron-right text-[11px] opacity-60" aria-hidden="true"></i>
                    <button type="button" wire:click="ulangi" class="transition hover:text-primary">E-Sertifikat</button>
                    <i class="ti ti-chevron-right text-[11px] opacity-60" aria-hidden="true"></i>
                    <span class="font-semibold text-deep-slate">Hasil Pencarian</span>
                </nav>

                <div class="flex flex-col justify-between gap-5 sm:flex-row sm:items-end">
                    <div class="min-w-0">
                        <span class="overline no-underline">
                            <span class="h-px w-6 bg-primary"></span>
                            Arsip Sertifikat Peserta
                        </span>
                        <h1 class="mt-2.5 font-display text-2xl font-extrabold leading-tight tracking-tight text-deep-slate sm:text-3xl md:text-4xl">
                            {{ $hasil['nama'] ?? 'Sertifikat Anda' }}
                        </h1>
                        <div class="mt-2.5 flex flex-wrap items-center gap-x-4 gap-y-1.5 text-sm text-on-surface-variant">
                            <span class="inline-flex items-center gap-1.5 font-mono font-medium text-deep-slate">
                                <i class="ti ti-id text-base text-primary" aria-hidden="true"></i>
                                NISN {{ $nisnDicari }}
                            </span>
                            @if ($hasil['sekolah'])
                                <span class="inline-flex items-center gap-1.5">
                                    <i class="ti ti-school text-base text-primary" aria-hidden="true"></i>
                                    {{ $hasil['sekolah'] }}
                                </span>
                            @endif
                        </div>
                    </div>

                    <button
                        type="button"
                        wire:click="ulangi"
                        class="btn-ghost min-h-[44px] w-full shrink-0 active:scale-[0.99] sm:w-auto">
                        <i class="ti ti-search text-base" aria-hidden="true"></i>
                        Cari NISN Lain
                    </button>
                </div>
            </div>
        </section>

        {{-- ============================================================
             Daftar Sertifikat Dikelompokkan per Event
             ============================================================ --}}
        <section class="bg-surface-container-lowest py-10 md:py-14">
            <div class="container-landing">
                <div class="mx-auto max-w-4xl space-y-5">
                    @foreach ($hasil['grup'] as $grup)
                        <article class="surface-card overflow-hidden">
                            {{-- Kepala Event --}}
                            <div class="flex flex-wrap items-center gap-3.5 border-b border-outline-variant/50 bg-surface-container-low/70 px-5 py-4">
                                <span class="flex h-11 w-11 shrink-0 items-center justify-center overflow-hidden rounded-xl border border-outline-variant/60 bg-white font-display text-xs font-bold text-on-surface-variant">
                                    @if ($grup['logo'])
                                        <img src="{{ asset('storage/' . $grup['logo']) }}" alt="" width="44" height="44" class="h-full w-full object-cover">
                                    @else
                                        {{ mb_strtoupper(mb_substr($grup['nama'], 0, 2)) }}
                                    @endif
                                </span>

                                <div class="min-w-0 flex-1">
                                    <h2 class="font-display text-base font-bold leading-snug text-deep-slate sm:text-lg">
                                        {{ $grup['nama'] }}
                                    </h2>
                                    <p class="mt-0.5 text-xs text-on-surface-variant">
                                        @if ($grup['venue'])
                                            <span class="hidden sm:inline">{{ $grup['venue'] }} &middot; </span>
                                        @endif
                                        {{ $grup['tanggal'] ? \Carbon\Carbon::parse($grup['tanggal'])->translatedFormat('d F Y') : 'Tanggal belum ditetapkan' }}
                                    </p>
                                </div>

                                <span class="inline-flex shrink-0 items-center rounded-full border border-outline-variant/70 bg-white px-3 py-1 font-mono text-xs font-semibold text-on-surface-variant">
                                    {{ $grup['jumlah_terbit'] }}/{{ $grup['jumlah_baris'] }} siap
                                </span>
                            </div>

                            {{-- Baris Sertifikat --}}
                            <div class="divide-y divide-outline-variant/40">
                                @foreach ($grup['baris'] as $baris)
                                    <div class="flex flex-col gap-3.5 px-5 py-4 sm:flex-row sm:items-center sm:justify-between {{ $baris['terbit'] ? 'bg-white' : 'bg-surface/70' }}">
                                        <div class="min-w-0 flex-1">
                                            <div class="flex flex-wrap items-center gap-2">
                                                @if (! $baris['terbit'])
                                                    <span class="inline-flex items-center gap-1.5 rounded-full border border-dashed border-outline-variant bg-surface-container-low px-3 py-1 font-mono text-xs font-semibold text-on-surface-variant">
                                                        <i class="ti ti-clock text-sm" aria-hidden="true"></i>
                                                        BELUM TERBIT
                                                    </span>
                                                @elseif ($baris['juara'])
                                                    <span class="inline-flex items-center gap-1.5 rounded-full bg-amber-100 px-3 py-1 text-xs font-bold text-amber-900">
                                                        <i class="ti ti-trophy text-sm" aria-hidden="true"></i>
                                                        {{ $baris['gelar'] }}
                                                    </span>
                                                @else
                                                    <span class="inline-flex items-center gap-1.5 rounded-full bg-primary/10 px-3 py-1 text-xs font-bold text-[#004cca]">
                                                        <i class="ti ti-certificate text-sm" aria-hidden="true"></i>
                                                        {{ $baris['gelar'] }}
                                                    </span>
                                                @endif
                                            </div>

                                            <h3 class="mt-2 font-display text-base font-bold leading-snug text-deep-slate">
                                                {{ $baris['mata_lomba'] }}
                                            </h3>

                                            @if ($baris['terbit'])
                                                <p class="mt-1 text-xs font-medium text-on-surface-variant">
                                                    @if ($baris['pasukan'])
                                                        Pasukan {{ $baris['pasukan'] }}
                                                    @else
                                                        Sertifikat tingkat sekolah
                                                    @endif
                                                </p>
                                            @else
                                                <p class="mt-1.5 inline-flex items-start gap-1.5 text-xs font-medium text-error">
                                                    <i class="ti ti-alert-circle mt-0.5 shrink-0 text-sm" aria-hidden="true"></i>
                                                    <span>{{ $baris['alasan'] }}</span>
                                                </p>
                                            @endif
                                        </div>

                                        @if ($baris['terbit'])
                                            <a
                                                href="{{ route('cert.unduh', ['registration' => $baris['registration_id']]) }}"
                                                @if ($baris['kategori_juara']) title="Kategori {{ $baris['kategori_juara'] }}" @endif
                                                class="btn-secondary min-h-[44px] w-full shrink-0 active:scale-[0.99] sm:w-auto">
                                                <i class="ti ti-download text-base" aria-hidden="true"></i>
                                                Unduh PDF
                                            </a>
                                        @else
                                            <span
                                                class="inline-flex min-h-[44px] w-full shrink-0 cursor-not-allowed items-center justify-center gap-2 rounded-md border border-outline-variant/80 bg-surface-container-low px-5 py-2.5 text-sm font-semibold text-on-surface-variant sm:w-auto"
                                                aria-disabled="true">
                                                <i class="ti ti-lock text-base" aria-hidden="true"></i>
                                                Unduh PDF
                                            </span>
                                        @endif
                                    </div>
                                @endforeach
                            </div>
                        </article>
                    @endforeach

                    <p class="flex items-start gap-2 rounded-xl border border-outline-variant/50 bg-surface px-4 py-3 text-xs leading-relaxed text-on-surface-variant">
                        <i class="ti ti-info-circle mt-0.5 shrink-0 text-sm text-primary" aria-hidden="true"></i>
                        <span>
                            {{ $hasil['jumlah_baris'] }} sertifikat dari {{ $hasil['jumlah_event'] }} event. Tautan unduh berlaku {{ \App\Support\AksesUnduhSertifikat::MASA_BERLAKU_MENIT }} menit sejak pencarian.
                        </span>
                    </p>
                </div>
            </div>
        </section>

    @endif

    {{-- ============================================================
         CTA Bantuan (selaras penuh dengan /help dan /fitur)
         ============================================================ --}}
    <section class="bg-deep-slate py-12 md:py-16">
        <div class="container-landing">
            <div class="flex flex-col items-start justify-between gap-6 md:flex-row md:items-center">
                <div class="max-w-xl">
                    <h2 class="font-display text-2xl font-extrabold !text-white md:text-3xl">
                        Sertifikat belum muncul atau nama keliru?
                    </h2>
                    <p class="mt-2.5 text-sm leading-relaxed text-white/75 md:text-base">
                        Data peserta dan penerbitan e-sertifikat dikelola langsung oleh panitia masing-masing lomba. Lihat panduan atau hubungi tim bantuan kami jika butuh koreksi.
                    </p>
                </div>
                <div class="flex flex-wrap items-center gap-3 shrink-0">
                    <a href="{{ platform_url('/help') }}" class="btn-primary min-h-[44px]">
                        <i class="ti ti-help-circle text-lg" aria-hidden="true"></i>
                        Pusat Bantuan
                    </a>
                    <a href="{{ platform_url('/eventner') }}" class="btn-ghost-light min-h-[44px]">
                        Lihat Daftar Event
                    </a>
                </div>
            </div>
        </div>
    </section>
</div>
