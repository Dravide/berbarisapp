<?php

namespace App\Livewire\Eventner\Settings;

use Livewire\Component;
use Livewire\WithFileUploads;
use App\Models\Eventner;
use App\Models\EventnerWaitlist;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\Storage;
use Livewire\Attributes\Computed;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;

#[Layout('layouts.admin')]
class Profile extends Component
{
    use WithFileUploads;

    public $eventnerId;
    public $slug = '';
    public $nama_event;
    public $deskripsi;
    public $diselenggarakan_oleh;
    public $lokasi;
    public $venue;
    public $tanggal;
    public $tanggal_akhir;
    public $tanggal_pendaftaran;
    public $berkas_deadline;
    public $technical_meeting;
    public $tingkat_perlombaan;
    public $latitude;
    public $longitude;

    public $link_instagram;
    public $link_tiktok;
    public $link_whatsapp;
    public $link_livestreaming;
    public $registration_status = 'open';
    public $is_coming_soon = false;
    public $coming_soon_mode = 'teaser';
    public $registration_open_at = null;
    public $coming_soon_hide_poster = false;
    public $coming_soon_waitlist_enabled = true;
    public $coming_soon_note = '';
    public $waitlistCount = 0;
    public bool $showWaitlistModal = false;
    public string $waitlistSearch = '';
    public $surat_tugas_required = true;
    public $kwitansi_required = true;

    public $subdomain = '';
    public $scoring_code = '';
    public $drawing_code = '';



    public $logo;
    public $newLogo;

    public $poster;
    public $newPoster;
    public $header_banner;
    public $newHeaderBanner;

    // Theme
    public $theme_preset = 'ocean';
    public $theme_primary = '#0072FF';
    public $theme_accent = '#00D4AA';
    public $theme_bg_type = 'solid';
    public $theme_gradient_dir = 'to right';
    public $theme_gradient_color = '#0ea5e9';
    public $theme_bg;
    public $theme_bg_preview;
    public $theme_bg_url;

    // Font
    public $theme_font_sans = 'Inter';
    public $theme_font_display = 'Plus Jakarta Sans';

    public function mount()
    {
        /** @var Eventner|null $eventner */
        $eventner = Auth::user()->eventner;
        if (!$eventner) {
            abort(403);
        }

        Gate::authorize('manage', $eventner);

        $this->eventnerId = $eventner->id;
        $this->slug = $eventner->slug ?? '';
        $this->nama_event = $eventner->nama_event;
        $this->deskripsi = $eventner->deskripsi;
        $this->diselenggarakan_oleh = $eventner->diselenggarakan_oleh;
        $this->lokasi = $eventner->lokasi;
        $this->venue = $eventner->venue;
        $this->tanggal = $eventner->tanggal;
        $this->tanggal_akhir = $eventner->tanggal_akhir;
        $this->tanggal_pendaftaran = $eventner->tanggal_pendaftaran;
        $this->berkas_deadline = $eventner->berkas_deadline;
        $this->technical_meeting = $eventner->technical_meeting;
        $this->tingkat_perlombaan = $eventner->tingkat_perlombaan;
        $this->latitude = $eventner->latitude;
        $this->longitude = $eventner->longitude;
        
        $this->link_instagram = $eventner->link_instagram;
        $this->link_tiktok = $eventner->link_tiktok;
        $this->link_whatsapp = $eventner->link_whatsapp;
        $this->link_livestreaming = $eventner->link_livestreaming;
        $this->registration_status = $eventner->registration_status ?? 'open';
        $this->is_coming_soon = (bool) ($eventner->is_coming_soon ?? false);
        $this->coming_soon_mode = $eventner->coming_soon_mode ?: 'teaser';
        $this->registration_open_at = $eventner->registration_open_at
            ? $eventner->registration_open_at->format('Y-m-d\TH:i')
            : null;
        $this->coming_soon_hide_poster = (bool) ($eventner->coming_soon_hide_poster ?? false);
        $this->coming_soon_waitlist_enabled = (bool) ($eventner->coming_soon_waitlist_enabled ?? true);
        $this->coming_soon_note = $eventner->coming_soon_note ?? '';
        $this->waitlistCount = $eventner->waitlists()->count();
        $this->surat_tugas_required = (bool)($eventner->surat_tugas_required ?? true);
        $this->kwitansi_required = (bool)($eventner->kwitansi_required ?? true);

        $this->subdomain = $eventner->subdomain ?? '';
        $this->scoring_code = $eventner->scoring_code ?? '';
        $this->drawing_code = $eventner->drawing_code ?? '';


        $this->logo = $eventner->logo_event;
        $this->poster = $eventner->poster;
        $this->header_banner = $eventner->header_banner;

        // Load theme config
        $theme = $eventner->theme_config ?? [];
        $this->theme_preset = $theme['preset'] ?? 'ocean';
        $this->theme_primary = $theme['primary_color'] ?? '#0072FF';
        $this->theme_accent = $theme['accent_color'] ?? '#00D4AA';
        $this->theme_bg_type = $theme['bg_type'] ?? 'solid';
        $this->theme_gradient_dir = $theme['gradient_dir'] ?? 'to right';
        $this->theme_gradient_color = $theme['gradient_color'] ?? '#0ea5e9';
        $this->theme_bg_url = $theme['bg_image'] ?? '';
        $this->theme_font_sans = $theme['font_sans'] ?? 'Inter';
        $this->theme_font_display = $theme['font_display'] ?? 'Plus Jakarta Sans';
    }

    /**
     * Subdomain yang dipakai host tetap platform — tidak boleh dipakai event.
     *
     * Daftarnya dikembalikan sebagai string berkoma karena langsung ditempel ke
     * aturan `not_in:`. Selain `entry`, `eo` juga dipesan: subdomain EO adalah
     * rute tetap (routes/eo.php), jadi event yang memakainya akan menutupi
     * halaman penawaran dan tidak pernah bisa dibuka.
     *
     * `e-sertifikat` ikut di sini karena alasannya sama, dengan satu tambahan:
     * label itu SAH menurut regex di bawah (tanda hubung diizinkan), jadi tanpa
     * pencadangan ini ia benar-benar bisa diklaim — dan beranda event yang
     * menang, bukan laman unduh sertifikatnya.
     */
    private function reservedSubdomain(): string
    {
        $subdomain = [];

        foreach ([judge_entry_host(), eo_host(), cert_host()] as $host) {
            if (!$host) {
                continue;
            }

            // Label pertama host, bukan selisih terhadap config('app.url'):
            // bentuk "entry.berbaris.app" dan "entry.berbaris.test" harus sama-
            // sama menghasilkan "entry", termasuk saat APP_URL menunjuk host
            // lain (mis. localhost di lingkungan tes).
            $nama = explode('.', $host)[0];

            if ($nama !== '') {
                $subdomain[] = $nama;
            }
        }

        // `entry` tetap dicadangkan walau ENTRY_HOST kosong: tanpa itu, event
        // pertama yang memakai nama "entry" mematikan halaman nilai juri.
        // Alasan yang sama berlaku untuk `e-sertifikat` — dan di sana taruhannya
        // lebih besar, karena label itu lolos regex subdomain sehingga bisa
        // benar-benar diklaim kalau daftar ini kosong.
        $subdomain[] = 'entry';
        $subdomain[] = 'e-sertifikat';

        return implode(',', array_unique($subdomain));
    }

    public function save()
    {
        // Convert empty string to null so DB saves null, not ''
        $this->tanggal_akhir = $this->tanggal_akhir ?: null;
        $this->registration_open_at = $this->registration_open_at ?: null;

        $this->validate([
            'nama_event' => 'required|string|max:255',
            'deskripsi' => 'nullable|string',
            'diselenggarakan_oleh' => 'required|string|max:255',
            'lokasi' => 'required|string|max:255',
            'venue' => 'nullable|string|max:255',
            'tanggal' => 'required|date',
            'tanggal_akhir' => 'nullable|date|after_or_equal:tanggal',
            'tanggal_pendaftaran' => 'nullable|string|max:255',
            'berkas_deadline' => 'nullable|date|after_or_equal:tanggal_pendaftaran',
            'technical_meeting' => 'nullable|string|max:255',
            'tingkat_perlombaan' => 'nullable|string|max:255',
            'latitude' => 'nullable|numeric',
            'longitude' => 'nullable|numeric',
            'link_instagram' => 'nullable|url|max:255',
            'link_tiktok' => 'nullable|url|max:255',
            'link_whatsapp' => 'nullable|string|max:255',
            'link_livestreaming' => 'nullable|url|max:255',
            'surat_tugas_required' => 'required|boolean',
            'kwitansi_required' => 'required|boolean',
            'is_coming_soon' => 'required|boolean',
            'coming_soon_mode' => 'required|in:teaser,lock',
            'registration_open_at' => 'nullable|date',
            'coming_soon_hide_poster' => 'required|boolean',
            'coming_soon_waitlist_enabled' => 'required|boolean',
            'coming_soon_note' => 'nullable|string|max:255',
            // Subdomain pertama host entry (mis. "entry" dari entry.berbaris.app)
            // dicadangkan — kalau dipakai event, host input juri jadi rebutan.
            'subdomain' => 'nullable|string|max:63|regex:/^[a-z0-9]([a-z0-9-]*[a-z0-9])?$/|not_in:' . $this->reservedSubdomain() . '|unique:eventners,subdomain,' . $this->eventnerId,
            'scoring_code' => 'nullable|string|max:50|regex:/^[A-Za-z0-9-]+$/',
            'drawing_code' => 'nullable|string|max:50|regex:/^[A-Za-z0-9-]+$/',

            'newLogo' => 'nullable|image|max:2048',
            'newPoster' => 'nullable|image|max:3072', // allow up to 3MB for poster
            'newHeaderBanner' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:5120', // 5MB for banner
            'theme_bg' => 'nullable|image|max:2048',
        ]);

        $eventner = Eventner::where('user_id', Auth::id())->findOrFail($this->eventnerId);

        // Status pendaftaran dihitung dari tanggal oleh model — jangan
        // diduplikasi di sini, badge profil harus cocok dengan halaman publik.
        // Instance sementara: tanggalnya belum ditulis ke DB saat ini.
        $this->registration_status = (new Eventner([
            'tanggal' => $this->tanggal,
            'tanggal_akhir' => $this->tanggal_akhir ?: null,
            'tanggal_pendaftaran' => $this->tanggal_pendaftaran ?: null,
            'technical_meeting' => $this->technical_meeting ?: null,
            'is_coming_soon' => (bool) $this->is_coming_soon,
            'registration_open_at' => $this->registration_open_at ?: null,
        ]))->computeRegistrationStatus();

        if ($this->newLogo) {
            // Delete old logo if exists
            if ($eventner->logo_event && Storage::disk('public')->exists($eventner->logo_event)) {
                Storage::disk('public')->delete($eventner->logo_event);
            }
            
            // Save new logo
            $path = $this->newLogo->store('logos', 'public');
            $eventner->logo_event = $path;
            $this->logo = $path;
        }

        if ($this->newPoster) {
            // Delete old poster if exists
            if ($eventner->poster && Storage::disk('public')->exists($eventner->poster)) {
                Storage::disk('public')->delete($eventner->poster);
            }
            
            // Save new poster
            $path = $this->newPoster->store('posters', 'public');
            $eventner->poster = $path;
            $this->poster = $path;
        }

        if ($this->newHeaderBanner) {
            if ($eventner->header_banner && Storage::disk('public')->exists($eventner->header_banner)) {
                Storage::disk('public')->delete($eventner->header_banner);
            }
            $path = $this->newHeaderBanner->store('banners', 'public');
            $eventner->header_banner = $path;
            $this->header_banner = $path;
        }

        if ($this->theme_bg) {
            if ($eventner->theme_config['bg_image'] ?? false) {
                Storage::disk('public')->delete($eventner->theme_config['bg_image']);
            }
            $bgPath = $this->theme_bg->store('themes', 'public');
            $this->theme_bg_url = $bgPath;
        }

        $eventner->update([
            'nama_event' => strip_tags($this->nama_event),
            'deskripsi' => strip_tags($this->deskripsi),
            'diselenggarakan_oleh' => strip_tags($this->diselenggarakan_oleh),
            'lokasi' => strip_tags($this->lokasi),
            'venue' => strip_tags($this->venue),
            'tanggal' => $this->tanggal,
            'tanggal_akhir' => $this->tanggal_akhir ?: null,
            'tanggal_pendaftaran' => strip_tags($this->tanggal_pendaftaran),
            'berkas_deadline' => $this->berkas_deadline ?: null,
            'technical_meeting' => strip_tags($this->technical_meeting),
            'tingkat_perlombaan' => strip_tags($this->tingkat_perlombaan),
            'latitude' => $this->latitude,
            'longitude' => $this->longitude,
            'link_instagram' => strip_tags($this->link_instagram),
            'link_tiktok' => strip_tags($this->link_tiktok),
            'link_whatsapp' => strip_tags($this->link_whatsapp),
            'link_livestreaming' => strip_tags($this->link_livestreaming),
            'registration_status' => $this->registration_status,
            'is_coming_soon' => (bool) $this->is_coming_soon,
            'coming_soon_mode' => $this->coming_soon_mode,
            'registration_open_at' => $this->registration_open_at ?: null,
            'coming_soon_hide_poster' => (bool) $this->coming_soon_hide_poster,
            'coming_soon_waitlist_enabled' => (bool) $this->coming_soon_waitlist_enabled,
            'coming_soon_note' => $this->coming_soon_note ? strip_tags($this->coming_soon_note) : null,
            'surat_tugas_required' => $this->surat_tugas_required,
            'kwitansi_required' => $this->kwitansi_required,
            'subdomain' => $this->subdomain ?: null,
            'scoring_code' => $this->scoring_code ?: null,
            'drawing_code' => $this->drawing_code ?: null,

            'logo_event' => $eventner->logo_event,
            'poster' => $eventner->poster,
            'header_banner' => $eventner->header_banner,
            'theme_config' => [
                'preset' => $this->theme_preset,
                'primary_color' => $this->theme_primary,
                'accent_color' => $this->theme_accent,
                'bg_type' => $this->theme_bg_type,
                'gradient_dir' => $this->theme_gradient_dir,
                'gradient_color' => $this->theme_gradient_color,
                'bg_image' => $this->theme_bg_url,
                'font_sans' => $this->theme_font_sans,
                'font_display' => $this->theme_font_display,
            ],
        ]);

        $this->newLogo = null;
        $this->newPoster = null;
        $this->newHeaderBanner = null;
        $this->theme_bg = null;

        session()->flash('success', 'Profil Event berhasil diperbarui!');
    }

    public function openWaitlistModal(): void
    {
        $this->showWaitlistModal = true;
    }

    public function closeWaitlistModal(): void
    {
        $this->showWaitlistModal = false;
    }

    #[Computed]
    public function waitlistItems()
    {
        if (! $this->showWaitlistModal) {
            return collect();
        }

        $search = trim($this->waitlistSearch);

        return EventnerWaitlist::where('eventner_id', $this->eventnerId)
            ->when($search !== '', function ($q) use ($search) {
                $q->where(function ($sub) use ($search) {
                    $sub->where('school_name', 'like', '%' . $search . '%')
                        ->orWhere('whatsapp', 'like', '%' . $search . '%')
                        ->orWhere('category_interest', 'like', '%' . $search . '%');
                });
            })
            ->orderByDesc('created_at')
            ->get();
    }

    public function waitlistWaUrl(EventnerWaitlist $item): string
    {
        $publicUrl = event_url(new Eventner([
            'subdomain' => $this->subdomain ?: null,
            'slug' => $this->slug ?: null,
        ]), 'detail');

        $sapaan = $item->school_name ? "Halo Kak dari {$item->school_name}," : 'Halo Kak,';
        $pesan = "{$sapaan} terima kasih sudah mendaftar pengingat {$this->nama_event}. Info terbaru & pendaftaran dapat diakses di: {$publicUrl}";

        return 'https://wa.me/' . $item->whatsapp . '?text=' . urlencode($pesan);
    }

    public function markWaitlistNotified(int $waitlistId): void
    {
        $item = EventnerWaitlist::where('eventner_id', $this->eventnerId)->find($waitlistId);
        if ($item && ! $item->notified_at) {
            $item->update(['notified_at' => now()]);
        }
        unset($this->waitlistItems);
    }

    public function deleteWaitlist(int $waitlistId): void
    {
        EventnerWaitlist::where('eventner_id', $this->eventnerId)
            ->where('id', $waitlistId)
            ->delete();

        $this->waitlistCount = EventnerWaitlist::where('eventner_id', $this->eventnerId)->count();
        unset($this->waitlistItems);
    }

    public function exportWaitlist()
    {
        $eventner = Eventner::where('user_id', Auth::id())->findOrFail($this->eventnerId);
        Gate::authorize('manage', $eventner);

        $rows = $eventner->waitlists()->orderByDesc('created_at')->get();
        $filename = 'waitlist-' . ($eventner->slug ?: $eventner->id) . '-' . now()->format('Ymd') . '.csv';

        return response()->streamDownload(function () use ($rows) {
            $out = fopen('php://output', 'w');
            // UTF-8 BOM agar Excel membaca teks Indonesia dengan benar
            fwrite($out, "\xEF\xBB\xBF");
            fputcsv($out, ['Tanggal Daftar', 'Nama Sekolah / Pasukan', 'WhatsApp', 'Rencana Tingkat']);

            foreach ($rows as $row) {
                fputcsv($out, [
                    $row->created_at?->format('Y-m-d H:i'),
                    $row->school_name ?: '-',
                    $row->whatsapp,
                    $row->category_interest ?: '-',
                ]);
            }

            fclose($out);
        }, $filename, [
            'Content-Type' => 'text/csv; charset=UTF-8',
        ]);
    }

    public function selectThemePreset(string $preset, string $primary, string $accent): void
    {
        $this->theme_preset = $preset;
        $this->theme_primary = $primary;
        $this->theme_accent = $accent;
    }

    public function generateScoringCode()
    {
        $this->scoring_code = strtoupper(\Illuminate\Support\Str::random(6));
    }

    public function getAvailableFonts(): array
    {
        return [
            'sans' => [
                ['id' => 'Inter', 'name' => 'Inter', 'weights' => 'wght@400;500;600;700'],
                ['id' => 'Bricolage Grotesque', 'name' => 'Bricolage Grotesque', 'weights' => 'wght@400;500;600;700;800'],
                ['id' => 'DM Sans', 'name' => 'DM Sans', 'weights' => 'wght@400;500;700'],
                ['id' => 'Poppins', 'name' => 'Poppins', 'weights' => 'wght@400;500;600;700;800'],
                ['id' => 'Nunito', 'name' => 'Nunito', 'weights' => 'wght@400;500;600;700;800'],
                ['id' => 'Work Sans', 'name' => 'Work Sans', 'weights' => 'wght@400;500;600;700'],
                ['id' => 'Outfit', 'name' => 'Outfit', 'weights' => 'wght@400;500;600;700;800'],
                ['id' => 'Onest', 'name' => 'Onest', 'weights' => 'wght@400;500;600;700;800'],
                ['id' => 'Plus Jakarta Sans', 'name' => 'Plus Jakarta Sans', 'weights' => 'wght@400;500;600;700;800'],
            ],
            'display' => [
                ['id' => 'Plus Jakarta Sans', 'name' => 'Plus Jakarta Sans', 'weights' => 'wght@500;600;700;800'],
                ['id' => 'Bricolage Grotesque', 'name' => 'Bricolage Grotesque', 'weights' => 'wght@500;600;700;800'],
                ['id' => 'Poppins', 'name' => 'Poppins', 'weights' => 'wght@500;600;700;800'],
                ['id' => 'Onest', 'name' => 'Onest', 'weights' => 'wght@500;600;700;800'],
                ['id' => 'Outfit', 'name' => 'Outfit', 'weights' => 'wght@500;600;700;800'],
                ['id' => 'DM Serif Display', 'name' => 'DM Serif Display', 'weights' => 'wght@400'],
                ['id' => 'Playfair Display', 'name' => 'Playfair Display', 'weights' => 'wght@400;500;600;700;800'],
                ['id' => 'Bebas Neue', 'name' => 'Bebas Neue', 'weights' => 'wght@400'],
            ],
        ];
    }

    public function render()
    {
        return view('livewire.eventner.settings.profile')->title('Profil Event - ' . app_name());
    }
}
