@php
    $openAt = $eventner->registration_open_at ? \Carbon\Carbon::parse($eventner->registration_open_at) : null;
    $waitlistCount = $eventner->waitlists_count ?? 0;
    $waHref = $eventner->link_whatsapp
        ? (\Illuminate\Support\Str::startsWith($eventner->link_whatsapp, ['http://', 'https://'])
            ? $eventner->link_whatsapp
            : 'https://wa.me/' . preg_replace('/[^0-9]/', '', $eventner->link_whatsapp))
        : null;
@endphp

<section class="relative flex min-h-[calc(100vh-4rem)] flex-col justify-center bg-[#0b1120] px-5 py-16 text-white"
         style="background-image: radial-gradient(rgba(255,255,255,0.1) 1px, transparent 1px); background-size: 20px 20px;">
    <div class="mx-auto w-full max-w-2xl text-center">
        <span class="inline-flex items-center gap-2 rounded-full border border-amber-400/40 bg-amber-400/15 px-4 py-1.5 font-mono text-xs font-bold uppercase tracking-widest text-amber-300">
            <span class="h-2 w-2 rounded-full bg-amber-400 animate-pulse"></span>
            Coming Soon
            @if($eventner->tanggal)
                &middot; {{ \Carbon\Carbon::parse($eventner->tanggal)->format('Y') }}
            @endif
        </span>

        <h1 class="mt-6 font-display text-4xl font-extrabold leading-[1.08] tracking-tight text-white sm:text-5xl md:text-6xl break-words">
            {{ $eventner->nama_event }}
        </h1>

        <p class="mx-auto mt-4 max-w-lg text-sm leading-relaxed text-white/75 sm:text-base">
            @if($eventner->coming_soon_note)
                {{ $eventner->coming_soon_note }}
            @else
                Sedang dipersiapkan oleh <strong class="text-white">{{ $eventner->diselenggarakan_oleh ?: app_name() }}</strong>. Pantau terus halaman ini untuk rilis poster resmi, juknis, dan pembukaan pendaftaran.
            @endif
        </p>

        @if($openAt)
            <div class="mt-8 inline-flex flex-wrap items-center justify-center gap-3 font-mono"
                 x-data="{
                    target: {{ $openAt->timestamp * 1000 }},
                    d: '00', h: '00', m: '00', s: '00',
                    tick() {
                        const diff = Math.max(0, Math.floor((this.target - Date.now()) / 1000));
                        this.d = String(Math.floor(diff / 86400)).padStart(2, '0');
                        this.h = String(Math.floor((diff % 86400) / 3600)).padStart(2, '0');
                        this.m = String(Math.floor((diff % 3600) / 60)).padStart(2, '0');
                        this.s = String(diff % 60).padStart(2, '0');
                    }
                 }"
                 x-init="tick(); setInterval(() => tick(), 1000)">
                <div class="min-w-[70px] rounded-2xl border border-white/15 bg-white/[0.06] px-4 py-3.5 backdrop-blur">
                    <span class="block text-2xl font-extrabold text-white sm:text-3xl" x-text="d">00</span>
                    <span class="mt-1 block text-[10px] uppercase tracking-widest text-white/60">Hari</span>
                </div>
                <div class="min-w-[70px] rounded-2xl border border-white/15 bg-white/[0.06] px-4 py-3.5 backdrop-blur">
                    <span class="block text-2xl font-extrabold text-white sm:text-3xl" x-text="h">00</span>
                    <span class="mt-1 block text-[10px] uppercase tracking-widest text-white/60">Jam</span>
                </div>
                <div class="min-w-[70px] rounded-2xl border border-white/15 bg-white/[0.06] px-4 py-3.5 backdrop-blur">
                    <span class="block text-2xl font-extrabold text-white sm:text-3xl" x-text="m">00</span>
                    <span class="mt-1 block text-[10px] uppercase tracking-widest text-white/60">Menit</span>
                </div>
                <div class="min-w-[70px] rounded-2xl border border-secondary/40 bg-secondary/10 px-4 py-3.5 backdrop-blur">
                    <span class="block text-2xl font-extrabold text-secondary sm:text-3xl" x-text="s">00</span>
                    <span class="mt-1 block text-[10px] uppercase tracking-widest text-secondary/80">Detik</span>
                </div>
            </div>
        @endif

        @if($eventner->coming_soon_waitlist_enabled)
            <div id="daftar-pengingat" class="mx-auto mt-8 max-w-md">
                @if($waitlistSubmitted)
                    <div class="rounded-2xl border border-secondary/40 bg-secondary/15 p-4 text-sm font-semibold text-secondary">
                        <i class="ti ti-circle-check mr-1"></i> {{ $waitlistMessage }}
                    </div>
                @else
                    <form wire:submit="submitWaitlist" class="flex flex-col gap-2.5 sm:flex-row">
                        <input type="tel" wire:model="waitlistWhatsapp" required maxlength="30"
                               placeholder="Masukkan No. WhatsApp pelatih..."
                               class="min-h-[48px] flex-1 rounded-xl border border-white/20 bg-white/10 px-4 text-sm text-white placeholder:text-white/50 focus:border-secondary focus:outline-none">
                        <button type="submit" wire:loading.attr="disabled" wire:target="submitWaitlist"
                                class="min-h-[48px] shrink-0 rounded-xl bg-secondary px-5 text-sm font-extrabold text-deep-slate transition hover:brightness-105 disabled:opacity-60">
                            <span wire:loading.remove wire:target="submitWaitlist">Ingatkan Saya</span>
                            <span wire:loading wire:target="submitWaitlist">Menyimpan...</span>
                        </button>
                    </form>
                    @error('waitlistWhatsapp') <p class="mt-2 text-xs text-red-300">{{ $message }}</p> @enderror
                @endif

                @if($waitlistCount > 0)
                    <p class="mt-3 text-xs text-white/60">{{ $waitlistCount }} pasukan sudah mendaftar pengingat pembukaan.</p>
                @endif
            </div>
        @endif

        @if($eventner->link_instagram || $eventner->link_tiktok || $waHref)
            <div class="mt-8 flex flex-wrap items-center justify-center gap-3">
                @if($eventner->link_instagram)
                    <a href="{{ $eventner->link_instagram }}" target="_blank" rel="noopener"
                       class="inline-flex items-center gap-1.5 rounded-xl border border-white/15 bg-white/5 px-4 py-2 text-xs font-semibold text-white/85 transition hover:bg-white/10 text-decoration-none">
                        <i class="ti ti-brand-instagram text-base text-pink-400" aria-hidden="true"></i> Instagram
                    </a>
                @endif
                @if($eventner->link_tiktok)
                    <a href="{{ $eventner->link_tiktok }}" target="_blank" rel="noopener"
                       class="inline-flex items-center gap-1.5 rounded-xl border border-white/15 bg-white/5 px-4 py-2 text-xs font-semibold text-white/85 transition hover:bg-white/10 text-decoration-none">
                        <i class="ti ti-brand-tiktok text-base text-cyan-300" aria-hidden="true"></i> TikTok
                    </a>
                @endif
                @if($waHref)
                    <a href="{{ $waHref }}" target="_blank" rel="noopener"
                       class="inline-flex items-center gap-1.5 rounded-xl border border-white/15 bg-white/5 px-4 py-2 text-xs font-semibold text-white/85 transition hover:bg-white/10 text-decoration-none">
                        <i class="ti ti-brand-whatsapp text-base text-emerald-400" aria-hidden="true"></i> Hubungi Panitia
                    </a>
                @endif
            </div>
        @endif
    </div>
</section>
