{{-- Kartu profil juri kompak & proporsional — untuk layar `lg` ke atas.

     Menggunakan avatar 56×56px (bukan kotak potret 200×200px) agar foto juri
     terlihat rapi, tidak mendominasi halaman, dan tetap seimbang baik saat
     jumlah juri sedikit maupun banyak. Hanya juri BERFOTO yang memakai <img>;
     juri tanpa foto memakai monogram inisial pada bidang berukuran sama. --}}
<div class="grid grid-cols-2 gap-3 xl:grid-cols-3">
    @foreach($dewan as $row)
        <div x-show="typeof juriFilter === 'undefined' || juriFilter === 'all' || juriFilter === {{ Js::from($row['induk'] ?? '') }}"
             class="flex min-w-0 items-center gap-3 rounded-xl border border-outline-variant/55 bg-white p-3 transition hover:border-primary/40 hover:shadow-xs">
            @if($row['judge']->photo)
                <img src="{{ asset('storage/' . $row['judge']->photo) }}"
                     alt="{{ $row['judge']->name }}"
                     loading="lazy"
                     class="h-12 w-12 shrink-0 rounded-full border border-outline-variant/30 object-cover object-top ring-2 ring-primary/10">
            @elseif($row['inisial'])
                <div class="flex h-12 w-12 shrink-0 items-center justify-center rounded-full border border-outline-variant/40 bg-surface-container-low font-display text-sm font-bold ring-2 ring-primary/5 {{ $row['aksen'] }}"
                     aria-hidden="true">{{ $row['inisial'] }}</div>
            @else
                <div class="flex h-12 w-12 shrink-0 items-center justify-center rounded-full border border-outline-variant/40 bg-surface-container-low text-on-surface-variant">
                    <i class="ti ti-user text-lg"></i>
                </div>
            @endif

            <div class="flex min-w-0 flex-1 flex-col gap-0.5">
                @if($row['induk'])
                    <span class="inline-flex w-fit items-center rounded-full bg-primary/10 px-2 py-0.5 text-[10px] font-bold leading-none text-primary">
                        {{ $row['induk'] }}
                    </span>
                @endif
                <span class="truncate text-sm font-bold leading-snug text-deep-slate" title="{{ $row['judge']->name }}">
                    {{ $row['judge']->name }}
                </span>
                <span class="line-clamp-2 text-[11.5px] leading-snug [overflow-wrap:anywhere] {{ $row['tugas'] ? 'text-on-surface-variant' : 'italic text-on-surface-variant/70' }}"
                      title="{{ $row['tugas'] ?: 'Penilai' }}">
                    {{ $row['tugas'] ?: 'Penilai' }}
                </span>
            </div>
        </div>
    @endforeach
</div>
