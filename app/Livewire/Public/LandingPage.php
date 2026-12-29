<?php

namespace App\Livewire\Public;

use Livewire\Component;
use Livewire\Attributes\Layout;
use App\Models\Setting;
use App\Models\Eventner;
use App\Support\LandingSections;
use Illuminate\Support\Facades\Storage;

class LandingPage extends Component
{
    /**
     * Urutan section yang dikenal — satu sumber, di `LandingSections`.
     *
     * Daftar ini dulu ditulis ulang di sini, di komponen admin, dan lagi
     * sebagai `$navItems` di layout. Tiga salinan, dan dua di antaranya memang
     * berselisih soal urutan FAQ vs Tim. `vote` hidup lagi — dulu dibuang
     * karena menyala tanpa satu pun event yang membuka voting, jadi nav-nya
     * tautan mati; sekarang gerbangnya data, sama seperti `ticket`.
     *
     * Urutan yang tersimpan di settings hanya *preferensi urutan* milik admin;
     * daftar section yang benar-benar ada ditentukan oleh `SECTION_DIKENAL`.
     * Kalau halaman mempercayai urutan tersimpan apa adanya, dua hal bisa
     * terjadi: nama lama yang view-nya sudah dihapus dipanggil (error 500), dan
     * section yang belum ada di urutan lama tidak pernah muncul sama sekali.
     *
     * Yang kedua itu nyata terjadi: `pricing` dulu diselipkan oleh shim di
     * dalam mount() karena urutan bawaan komponen admin tidak memuatnya.
     * Begitu shim-nya dibuang dan urutan lama masih tersimpan di DB,
     * halaman harga hilang dari laman produksi.
     */
    private const SECTION_DIKENAL = LandingSections::DIKENAL;

    public $sections = [];
    public $sectionsOrder = [];
    public $sectionsActive = [];
    public $logoPath = null;
    public $favicon = null;

    public function mount()
    {
        // Load logo
        $this->logoPath = Setting::get('logo_dark')
            ? Storage::disk('public')->url(Setting::get('logo_dark'))
            : null;

        $faviconSetting = Setting::get('favicon');
        $this->favicon = $faviconSetting
            ? Storage::disk('public')->url($faviconSetting)
            : null;

        // Load sections order & active state
        //
        // Urutan tersimpan cuma preferensi; `lengkapiUrutan()` yang menentukan
        // section mana yang betul-betul bisa dirender, dan menyelipkan yang
        // belum ada di urutan lama. Blok yang isinya mengulang blok lain
        // (statistik, galeri, testimoni) tetap dibuang di sana.
        $tersimpan = json_decode(Setting::get('landing_sections_order', '[]'), true) ?: [];
        $this->sectionsOrder = $this->lengkapiUrutan($tersimpan);

        $this->sectionsActive = json_decode(
            Setting::get('landing_sections_active', LandingSections::aktifBawaan()),
            true
        );

        // Load each section's content
        foreach ($this->sectionsOrder as $type) {
            $active = $this->sectionsActive[$type] ?? true;
            if (!$active) {
                continue;
            }

            $content = Setting::get("landing_{$type}");
            $this->sections[] = [
                'type' => $type,
                'content' => $content,
            ];
        }
    }

    /**
     * Urutan tersimpan → urutan yang benar-benar bisa dirender.
     *
     * Dua penyaringan, dan keduanya perlu:
     *
     * 1. Nama yang tidak punya komponen Blade dibuang. Kalau tidak, urutan
     *    lama yang masih tersimpan (mis. `testimonials`, `gallery`) akan
     *    memanggil view yang sudah dihapus — error 500 di laman depan.
     * 2. Nama yang belum ada di urutan tersimpan ditambahkan di posisi
     *    bawaannya. Ini yang bikin section baru muncul tanpa harus menunggu
     *    admin menyusun ulang atau migration dijalankan — persis kasus
     *    `pricing` di produksi.
     *
     * Urutan relatif pilihan admin tidak diusik: yang tersimpan tetap
     * berurutan seperti semula, tambahan hanya menempel di sekitarnya.
     */
    private function lengkapiUrutan(array $tersimpan): array
    {
        $urutan = array_values(array_filter(
            $tersimpan,
            fn ($type) => in_array($type, self::SECTION_DIKENAL, true)
        ));

        foreach (self::SECTION_DIKENAL as $posisi => $type) {
            if (in_array($type, $urutan, true)) {
                continue;
            }

            // Sisipkan setelah tetangga terdekat yang sudah ada di urutan
            // tersimpan, supaya section baru tidak selalu jatuh ke paling
            // belakang. Kalau tidak ada satu pun tetangga sebelumnya,
            // taruh di depan.
            $jangkarkan = null;
            for ($i = $posisi - 1; $i >= 0; $i--) {
                $kandidat = self::SECTION_DIKENAL[$i];
                $di = array_search($kandidat, $urutan, true);
                if ($di !== false) {
                    $jangkarkan = $di + 1;
                    break;
                }
            }

            array_splice($urutan, $jangkarkan ?? 0, 0, [$type]);
        }

        return $urutan;
    }

    public function render()
    {
        // Urut tanggal pelaksanaan, bukan tanggal dibuat — penyelenggara yang
        // eventnya paling dekat tampil di depan, bukan yang paling baru daftar.
        //
        // Hanya event yang sudah disetujui: yang masih `pending` (belum
        // dibayar/diverifikasi admin) belum punya halaman publik sama sekali,
        // jadi kartunya akan menautkan ke 404. Sama seperti scopeApproved()
        // yang dipakai semua halaman publik lain.
        // Delapan kartu (rata atas 4, bawah 4): section ini satu-satunya tempat hasil
        // event lampau muncul di laman publik, jadi event yang sudah lewat
        // tetap ditampilkan (bertanda "Terlaksana") — hanya jumlahnya yang
        // dibatasi supaya halamannya tidak jadi katalog.
        // Urutan tampilan di landing (#eventners):
        //   1. Segera terlaksana (aktif, bukan coming soon, belum lewat) — tanggal terdekat paling kiri
        //   2. Coming Soon (sedang tahap persiapan) — jadwal buka / tanggal terdekat lebih dulu
        //   3. Sudah terlaksana (lewat hari-H) — yang paling baru selesai lebih dulu
        $featuredEvent = Eventner::approved()
            ->featured()
            ->withCount(['registrations', 'waitlists'])
            ->with([
                'venues',
                'competitionCategories' => fn ($q) => $q->withCount('registrations')->orderBy('sort_order'),
            ])
            ->first();

        $eventners = Eventner::approved()
            ->when($featuredEvent, fn ($q) => $q->where('id', '!=', $featuredEvent->id))
            ->withCount(['registrations', 'waitlists'])
            ->with([
                'venues',
                'competitionCategories' => fn ($q) => $q->withCount('registrations')->orderBy('sort_order'),
            ])
            ->get()
            ->sortBy(function (Eventner $ev) {
                $tglSelesai = $ev->tanggal_akhir ?: $ev->tanggal;
                $isPast = $tglSelesai && \Carbon\Carbon::parse($tglSelesai)->endOfDay()->isPast();
                $isComingSoon = $ev->isComingSoonActive();
                $tsEvent = $ev->tanggal ? \Carbon\Carbon::parse($ev->tanggal)->timestamp : PHP_INT_MAX;

                if (! $isPast && ! $isComingSoon) {
                    // 0: Segera terlaksana — terdekat di paling kiri
                    return [0, $tsEvent];
                }

                if ($isComingSoon) {
                    // 1: Coming Soon — jadwal buka pendaftaran / tanggal terdekat lebih dulu
                    $tsOpen = $ev->registration_open_at
                        ? \Carbon\Carbon::parse($ev->registration_open_at)->timestamp
                        : $tsEvent;
                    return [1, $tsOpen];
                }

                // 2: Sudah terlaksana — paling baru selesai lebih dulu
                return [2, -$tsEvent];
            })
            ->take(8)
            ->values();

        $sectionsRender = [
            'hero' => true,
            'features' => true,
            'pricing' => true,
            'perbandingan' => true,
            'eventners' => $eventners->isNotEmpty() || $featuredEvent !== null,
            'cta' => true,
            'faq' => $this->faqRenderable(),
            // Gerbang section sponsor: ada partner aktif, apapun tipenya.
            'sponsor' => \App\Models\LandingPartner::where('is_active', true)->exists(),
            'team' => $this->teamRenderable(),
        ];

        $upcomingEvent = Eventner::approved()
            ->where(function ($q) {
                $q->whereDate('tanggal_akhir', '>=', today())
                  ->orWhere(function ($q2) {
                      $q2->whereNull('tanggal_akhir')->whereDate('tanggal', '>=', today());
                  });
            })
            ->orderBy('tanggal')
            ->first();

        return view('livewire.public.landing-page', [
            'eventners' => $eventners,
            'featuredEvent' => $featuredEvent,
            'upcomingEvent' => $upcomingEvent,
        ])
            ->layout('layouts.landing', [
                'logoPath' => $this->logoPath,
                'favicon' => $this->favicon,
                'sectionsActive' => $this->sectionsActive,
                'sectionsRender' => $sectionsRender,
                // Urutan yang benar-benar dirender diteruskan juga: nav dibangun
                // dari daftar yang sama, jadi nav mengikuti susunan pilihan
                // admin, bukan kembali ke urutan bawaan saat blok dipindah.
                'sectionsOrder' => $this->sectionsOrder,
                // Eksplisit, walau defaultnya juga true: layout memakai
                // ketiadaan variabel ini sebagai penanda "bukan laman depan"
                // dan memberi prefiks url('/') pada sembilan tautan nav.
                // Ditulis di sini supaya pembaca tidak perlu menebak.
                'diLamanDepan' => true,
            ])
            ->title(app_name());
    }

    /**
     * Section team merender kalau ada minimal satu anggota bernama — item
     * kosong hasil "Tambah" lalu disimpan tanpa diisi tidak dihitung.
     */
    private function teamRenderable(): bool
    {
        $team = json_decode(Setting::get('landing_team') ?? 'null', true) ?? [];

        return collect($team['items'] ?? [])
            ->contains(fn ($item) => ! empty($item['name']));
    }

    /**
     * Section FAQ merender kalau ada pertanyaan, atau ada satu saja kolom
     * kontak — kartu "Masih ada pertanyaan?" menempel di kolom kanannya.
     */
    private function faqRenderable(): bool
    {
        $faq = json_decode(Setting::get('landing_faq') ?? 'null', true) ?? [];
        if (count($faq['items'] ?? []) > 0) {
            return true;
        }

        $kontak = json_decode(Setting::get('landing_contact') ?? 'null', true) ?? [];

        foreach (['phone', 'email', 'address'] as $kolom) {
            if (! empty($kontak[$kolom])) {
                return true;
            }
        }

        return false;
    }
}
