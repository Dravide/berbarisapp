<div>
    {{-- Katalog fitur lengkap. Landing cuma menjual sembilan ringkasan; daftar
         penuhnya (8 kelompok) hidup di sini. Isinya dari
         App\Support\ProductFeatures — kode, bukan Setting, jadi tidak ada
         editor untuk halaman ini di panel.

         Kartu sengaja TIDAK menautkan apa pun. `route` di katalog hanya
         rujukan untuk tes & penelusuran: hampir semua route itu butuh login
         atau konteks event (slug), jadi menautkannya ke pengunjung anonim
         berarti mendarat di halaman login atau 500. --}}
    <section class="border-b-4 border-secondary bg-surface py-10 md:py-14">
        <div class="container-landing">
            <nav class="mb-4 flex items-center gap-2 text-xs font-medium text-on-surface-variant" aria-label="Breadcrumb">
                <a href="{{ url('/') }}" class="transition hover:text-primary">Beranda</a>
                <i class="ti ti-chevron-right text-[11px] opacity-60"></i>
                <span class="font-semibold text-deep-slate">Semua Fitur</span>
            </nav>

            <div class="flex flex-col justify-between gap-6 lg:flex-row lg:items-end">
                <div class="max-w-2xl">
                    <span class="overline">
                        <span class="h-px w-6 bg-primary"></span>
                        Fitur
                    </span>
                    <h1 class="mt-3 font-display text-3xl font-extrabold leading-tight tracking-tight text-deep-slate md:text-4xl">
                        Semua yang Bisa Anda Lakukan
                    </h1>
                    <p class="mt-3 text-base leading-relaxed text-on-surface-variant">
                        {{ $total }} fitur dalam {{ count($groups) }} kelompok kerja — dari formulir pendaftaran pertama sampai laporan keuangan setelah acara selesai.
                    </p>
                </div>

                <div class="flex flex-wrap items-center gap-3 shrink-0">
                    <a href="{{ route('register.eventner') }}" class="btn-primary min-h-[44px]">Daftarkan Event</a>
                    <a href="{{ route('pricing') }}" class="btn-ghost min-h-[44px]">Lihat Harga</a>
                </div>
            </div>

            {{-- Chip kategori. Setiap anchor punya section-nya sendiri di
                 bawah — nol tautan mati di halaman ini. --}}
            <nav class="mt-8 flex flex-wrap items-center gap-2" aria-label="Kelompok fitur">
                @foreach($groups as $group)
                <a href="#g-{{ $group['key'] }}" class="chip transition hover:bg-primary/20">{{ $group['title'] }}</a>
                @endforeach
            </nav>
        </div>
    </section>

    @foreach($groups as $group)
    <section id="g-{{ $group['key'] }}" class="section-pad {{ $loop->even ? 'bg-surface-container-low' : 'bg-surface-container-lowest' }}">
        <div class="container-landing">
            <div class="max-w-2xl">
                <h2 class="text-2xl font-bold md:text-3xl">{{ $group['title'] }}</h2>
                <p class="mt-3 text-on-surface-variant">{{ $group['description'] }}</p>
            </div>

            {{-- Tiga kolom tetap, jadi tidak ada satu pun kelas grid yang
                 dirakit dari variabel — Tailwind memindai berkas dan tidak
                 pernah menjalankan Blade (pelajaran di komponen harga). --}}
            <div class="mt-10 grid grid-cols-1 gap-5 sm:grid-cols-2 lg:grid-cols-3">
                @foreach($group['items'] as $item)
                <div class="surface-card surface-card-hover p-6">
                    <div class="mb-4 flex h-11 w-11 items-center justify-center rounded-xl bg-primary/10 text-primary">
                        <i class="ti {{ $item['icon'] }} text-xl"></i>
                    </div>

                    <x-landing.feature-miniature :item="['miniature' => $item['miniature']]" />

                    <h3 class="text-lg font-bold text-deep-slate">{{ $item['title'] }}</h3>
                    <p class="mt-2 text-sm leading-relaxed text-on-surface-variant">{{ $item['description'] }}</p>
                </div>
                @endforeach
            </div>
        </div>
    </section>
    @endforeach

    <section class="section-pad bg-deep-slate">
        <div class="container-landing text-center">
            <h2 class="text-2xl font-bold text-white md:text-3xl">Siap mencoba?</h2>
            <p class="mx-auto mt-4 max-w-2xl text-white/70">Kelola perlombaan sekolah dengan gratis. Fitur lanjutan dibuka sekali bayar per event — tanpa langganan bulanan.</p>
            <div class="mt-8 flex flex-wrap items-center justify-center gap-3">
                <a href="{{ route('register.eventner') }}" class="btn-primary">Mulai Sekarang</a>
                <a href="{{ route('help') }}" class="btn-ghost-light">Hubungi Kami</a>
            </div>
        </div>
    </section>
</div>
