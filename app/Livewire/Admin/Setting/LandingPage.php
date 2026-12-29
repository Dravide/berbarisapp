<?php

namespace App\Livewire\Admin\Setting;

use App\Models\Setting;
use App\Support\LandingSections;
use Illuminate\Support\Facades\Storage;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;
use Livewire\Component;
use Livewire\WithFileUploads;

#[Layout('layouts.admin')]
class LandingPage extends Component
{
    use WithFileUploads;

    /**
     * Section yang benar-benar punya komponen Blade-nya.
     *
     * Daftarnya tinggal di `LandingSections` supaya panel ini, laman depan, dan
     * nav tidak bisa lagi berselisih. Sebelumnya tiga salinan ditulis tangan
     * dan dua di antaranya memang berbeda urutan (FAQ vs Tim).
     *
     * Urutan section tersimpan di settings dan disunting lewat panel
     * naik/turun, jadi daftarnya bisa memuat nama lama (mis. dari susunan
     * 12 blok sebelum penyederhanaan). Nama yang tidak ada di sini disaring
     * saat menyimpan — kalau tidak, landing akan memanggil view yang sudah
     * dihapus dan error 500.
     */
    private const SECTION_DIKENAL = LandingSections::DIKENAL;

    // Active tab
    public $activeTab = 'hero';

    // Section order & visibility
    public $sectionsOrder = [];

    public $sectionsActive = [];

    // Hero fields
    public $hero_heading;

    public $hero_subheading;

    public $hero_cta_text;

    public $hero_cta_url;

    public $hero_video_url;

    public $hero_background_image;

    public $hero_bg_current;

    // Features fields
    public $features_title;

    public $features_items = [];

    // Pricing fields
    public $pricing_title;

    public $pricing_subtitle;

    // Comparison fields
    public $perbandingan_title;

    public $perbandingan_subtitle;

    // Visual & poin (kunci settingnya masih `landing_about` — nama warisan;
    // isinya sekarang tampil di dalam section hero dan features).
    public $about_image;

    public $about_image_current;

    public $about_video;

    public $about_points = [];

    // CTA fields
    public $cta_heading;

    public $cta_description;

    public $cta_button_text;

    public $cta_button_url;

    public $cta_image;

    public $cta_image_current;

    // Contact fields
    public $contact_phone;

    public $contact_email;

    public $contact_address;

    public $contact_map_embed_url;

    // FAQ fields
    public $faq_title;

    public $faq_items = [];

    // Ticket section (live data; admin sets heading only)
    public $ticket_title;

    public $ticket_subtitle;

    // Vote section (live data juga; gerbangnya ada event yang buka voting)
    public $vote_title;

    public $vote_subtitle;

    // Team section (profil tim di landing — item: nama, peran, foto)
    public $team_title;

    public $team_subtitle;

    public $team_items = [];

    /** Path foto yang ada di DB saat mount — pembanding di save() supaya
     * foto yang diganti atau ditinggalkan tidak jadi sampah di disk. */
    public array $team_photos_lama = [];

    // Social links
    public $social_instagram;

    public $social_tiktok;

    public $social_youtube;

    public $social_facebook;

    public function mount()
    {
        // Load section order & active (saring section lama yang sudah dihapus)
        $tersimpanOrder = json_decode(Setting::get('landing_sections_order', LandingSections::urutanBawaan()), true) ?: [];
        $this->sectionsOrder = array_values(array_filter(
            $tersimpanOrder,
            fn ($type) => in_array($type, self::SECTION_DIKENAL, true)
        ));
        foreach (self::SECTION_DIKENAL as $type) {
            if (! in_array($type, $this->sectionsOrder, true)) {
                $this->sectionsOrder[] = $type;
            }
        }
        $this->sectionsActive = json_decode(Setting::get('landing_sections_active', LandingSections::aktifBawaan()), true);

        // Load Hero
        $hero = json_decode(Setting::get('landing_hero', '{}'), true) ?? [];
        $this->hero_heading = $hero['heading'] ?? 'Satu sistem untuk seluruh hari lomba.';
        $this->hero_subheading = $hero['subheading'] ?? 'Pendaftaran sekolah, daftar ulang dengan QR, penilaian juri di tablet, papan skor langsung, sampai sertifikat. Semuanya tersambung dalam satu event.';
        $this->hero_cta_text = $hero['cta_text'] ?? 'Daftarkan Event Anda';
        $this->hero_cta_url = $hero['cta_url'] ?? route('register.eventner');
        $this->hero_video_url = $hero['video_url'] ?? '';
        $this->hero_bg_current = $hero['background_image'] ?? '';

        // Load Features
        $features = json_decode(Setting::get('landing_features', '{}'), true) ?? [];
        $this->features_title = $features['title'] ?? 'Dari meja daftar ulang sampai papan skor';
        $this->features_items = $features['items'] ?? $this->defaultFeatures();

        // Load Pricing
        $pricing = json_decode(Setting::get('landing_pricing', '{}'), true) ?? [];
        $this->pricing_title = $pricing['title'] ?? 'Pilih paket sesuai skala lomba';
        $this->pricing_subtitle = $pricing['subtitle'] ?? 'Kelola perlombaan sekolah dengan gratis. Aktifkan fitur premium sekali bayar per event, tanpa langganan bulanan.';

        // Load Comparison
        $perbandingan = json_decode(Setting::get('landing_perbandingan', '{}'), true) ?? [];
        $this->perbandingan_title = $perbandingan['title'] ?? 'Bandingkan rincian fitur antar paket';
        $this->perbandingan_subtitle = $perbandingan['subtitle'] ?? 'Fitur dasar sudah terbuka di paket gratis. Fitur premium dibuka sekali bayar per event, tanpa langganan bulanan.';

        // Load About (kunci warisan — lihat catatan di deklarasi propertinya)
        $about = json_decode(Setting::get('landing_about', '{}'), true) ?? [];
        $this->about_image_current = $about['image'] ?? '';
        $this->about_video = $about['video'] ?? '';
        $this->about_points = $about['points'] ?? [];

        // Load CTA
        $cta = json_decode(Setting::get('landing_cta', '{}'), true) ?? [];
        $this->cta_heading = $cta['heading'] ?? 'Siap menyiapkan event berikutnya?';
        $this->cta_description = $cta['description'] ?? '';
        $this->cta_button_text = $cta['button_text'] ?? 'Daftarkan Event Sekarang';
        $this->cta_button_url = $cta['button_url'] ?? route('register.eventner');
        $this->cta_image_current = $cta['image'] ?? '';

        // Load Contact
        $contact = json_decode(Setting::get('landing_contact', '{}'), true) ?? [];
        $this->contact_phone = $contact['phone'] ?? '';
        $this->contact_email = $contact['email'] ?? '';
        $this->contact_address = $contact['address'] ?? '';
        $this->contact_map_embed_url = $contact['map_embed_url'] ?? '';

        // Load FAQ
        $faq = json_decode(Setting::get('landing_faq', '{}'), true) ?? [];
        $this->faq_title = $faq['title'] ?? 'Pertanyaan yang sering diajukan';
        $this->faq_items = $faq['items'] ?? [];

        // Load Ticket section
        $ticket = json_decode(Setting::get('landing_ticket', '{}'), true) ?? [];
        $this->ticket_title = $ticket['title'] ?? 'Tiket penonton';
        $this->ticket_subtitle = $ticket['subtitle'] ?? 'Beli tiket masuk langsung dari halaman event. E-tiket dengan QR dikirim otomatis.';

        // Load Vote section
        $vote = json_decode(Setting::get('landing_vote', '{}'), true) ?? [];
        $this->vote_title = $vote['title'] ?? 'Voting favorit';
        $this->vote_subtitle = $vote['subtitle'] ?? 'Dukung pasukan pilihan Anda selama periode voting dibuka. Hasil tampil transparan.';

        // Load Team section
        $team = json_decode(Setting::get('landing_team', '{}'), true) ?? [];
        $this->team_title = $team['title'] ?? 'Tim Kami';
        $this->team_subtitle = $team['subtitle'] ?? 'Orang-orang di balik platform ini.';
        $this->team_items = $team['items'] ?? [];
        $this->team_photos_lama = collect($this->team_items)
            ->map(fn ($item) => $item['photo'] ?? null)
            ->filter()
            ->all();

        // Load Social Links
        $socials = json_decode(Setting::get('landing_social_links', '{}'), true) ?? [];
        $this->social_instagram = $socials['instagram'] ?? '';
        $this->social_tiktok = $socials['tiktok'] ?? '';
        $this->social_youtube = $socials['youtube'] ?? '';
        $this->social_facebook = $socials['facebook'] ?? '';
    }

    public function setActiveTab($tab)
    {
        $this->activeTab = $tab;
    }

    public function toggleSection($type)
    {
        $this->sectionsActive[$type] = ! ($this->sectionsActive[$type] ?? true);
    }

    public function moveSectionUp($index)
    {
        if ($index > 0) {
            $temp = $this->sectionsOrder[$index];
            $this->sectionsOrder[$index] = $this->sectionsOrder[$index - 1];
            $this->sectionsOrder[$index - 1] = $temp;
        }
    }

    public function moveSectionDown($index)
    {
        if ($index < count($this->sectionsOrder) - 1) {
            $temp = $this->sectionsOrder[$index];
            $this->sectionsOrder[$index] = $this->sectionsOrder[$index + 1];
            $this->sectionsOrder[$index + 1] = $temp;
        }
    }

    // -- Feature item management --
    public function addFeatureItem()
    {
        // `featured` ikut sejak awal supaya bentuk datanya seragam; tanpa itu
        // setiap pembaca harus menulis `?? false`, dan satu yang lupa akan
        // membuat PHP mengeluh undefined key.
        $this->features_items[] = ['icon' => 'icon3.png', 'title' => '', 'description' => '', 'featured' => false];
    }

    public function removeFeatureItem($index)
    {
        unset($this->features_items[$index]);
        $this->features_items = array_values($this->features_items);
    }

    // -- About point management --
    public function addAboutPoint()
    {
        $this->about_points[] = ['title' => '', 'text' => ''];
    }

    public function removeAboutPoint($index)
    {
        unset($this->about_points[$index]);
        $this->about_points = array_values($this->about_points);
    }

    // -- FAQ item management --
    public function addFaqItem()
    {
        $this->faq_items[] = ['question' => '', 'answer' => ''];
    }

    public function removeFaqItem($index)
    {
        unset($this->faq_items[$index]);
        $this->faq_items = array_values($this->faq_items);
    }

    // -- Team member management --
    public function addTeamItem()
    {
        $this->team_items[] = ['name' => '', 'role' => '', 'photo' => null];
    }

    public function removeTeamItem($index)
    {
        // File fotonya tidak dihapus di sini — admin bisa membatalkan tanpa
        // menyimpan. Pembersihan file lama terjadi di save().
        unset($this->team_items[$index]);
        $this->team_items = array_values($this->team_items);
    }

    public function save()
    {
        // Save section order & active — disaring dulu supaya nama section
        // lama yang komponennya sudah dihapus tidak ikut tersimpan.
        $this->sectionsOrder = array_values(array_filter(
            $this->sectionsOrder,
            fn ($type) => in_array($type, self::SECTION_DIKENAL, true)
        ));
        $this->sectionsActive = array_intersect_key($this->sectionsActive, array_flip(self::SECTION_DIKENAL));

        Setting::set('landing_sections_order', json_encode($this->sectionsOrder));
        Setting::set('landing_sections_active', json_encode($this->sectionsActive));

        // Save Hero
        $heroBg = $this->hero_bg_current;
        if ($this->hero_background_image) {
            if ($heroBg) {
                Storage::disk('public')->delete($heroBg);
            }
            $heroBg = $this->hero_background_image->store('landing', 'public');
            // Simpan path baru sebagai "current" supaya simpan kedua kali
            // tidak menghapus gambar yang baru diunggah lalu menulis path kosong.
            $this->hero_bg_current = $heroBg;
        }
        Setting::set('landing_hero', json_encode([
            'heading' => $this->hero_heading,
            'subheading' => $this->hero_subheading,
            'cta_text' => $this->hero_cta_text,
            'cta_url' => $this->hero_cta_url,
            'video_url' => $this->hero_video_url,
            'background_image' => $heroBg,
        ]));

        // Save Features
        Setting::set('landing_features', json_encode([
            'title' => $this->features_title,
            'items' => $this->features_items,
        ]));

        // Save Pricing
        Setting::set('landing_pricing', json_encode([
            'title' => $this->pricing_title,
            'subtitle' => $this->pricing_subtitle,
        ]));

        // Save Comparison
        Setting::set('landing_perbandingan', json_encode([
            'title' => $this->perbandingan_title,
            'subtitle' => $this->perbandingan_subtitle,
        ]));

        // Save About
        $aboutImage = $this->about_image_current;
        if ($this->about_image) {
            if ($aboutImage) {
                Storage::disk('public')->delete($aboutImage);
            }
            $aboutImage = $this->about_image->store('landing', 'public');
            $this->about_image_current = $aboutImage;
        }
        Setting::set('landing_about', json_encode([
            'image' => $aboutImage,
            'video' => $this->about_video,
            'points' => $this->about_points,
        ]));

        // Save CTA
        $ctaImage = $this->cta_image_current;
        if ($this->cta_image) {
            if ($ctaImage) {
                Storage::disk('public')->delete($ctaImage);
            }
            $ctaImage = $this->cta_image->store('landing', 'public');
            $this->cta_image_current = $ctaImage;
        }
        Setting::set('landing_cta', json_encode([
            'heading' => $this->cta_heading,
            'description' => $this->cta_description,
            'button_text' => $this->cta_button_text,
            'button_url' => $this->cta_button_url,
            'image' => $ctaImage,
        ]));

        // Save Contact
        Setting::set('landing_contact', json_encode([
            'phone' => $this->contact_phone,
            'email' => $this->contact_email,
            'address' => $this->contact_address,
            'map_embed_url' => $this->contact_map_embed_url,
        ]));

        // Save FAQ
        Setting::set('landing_faq', json_encode([
            'title' => $this->faq_title,
            'items' => $this->faq_items,
        ]));

        // Save Social Links
        Setting::set('landing_social_links', json_encode([
            'instagram' => $this->social_instagram,
            'tiktok' => $this->social_tiktok,
            'youtube' => $this->social_youtube,
            'facebook' => $this->social_facebook,
        ]));

        // Save Ticket section
        Setting::set('landing_ticket', json_encode([
            'title' => $this->ticket_title,
            'subtitle' => $this->ticket_subtitle,
        ]));

        // Save Vote section
        Setting::set('landing_vote', json_encode([
            'title' => $this->vote_title,
            'subtitle' => $this->vote_subtitle,
        ]));

        // Save Team — foto per item ter-bind langsung di `team_items.*.photo`;
        // yang terunggah (TemporaryUploadedFile) disimpan ke disk public. Foto
        // lama yang tidak lagi dipakai siapa pun dihapus.
        $timTersimpan = [];
        foreach ($this->team_items as $item) {
            $foto = $item['photo'] ?? null;
            if ($foto instanceof \Livewire\Features\SupportFileUploads\TemporaryUploadedFile) {
                $foto = $foto->store('landing', 'public');
            }
            $timTersimpan[] = [
                'name' => $item['name'] ?? '',
                'role' => $item['role'] ?? '',
                'photo' => $foto,
            ];
        }
        $dipakai = collect($timTersimpan)->pluck('photo')->filter()->all();
        foreach ($this->team_photos_lama as $lama) {
            if (! in_array($lama, $dipakai, true)) {
                Storage::disk('public')->delete($lama);
            }
        }
        Setting::set('landing_team', json_encode([
            'title' => $this->team_title,
            'subtitle' => $this->team_subtitle,
            'items' => $timTersimpan,
        ]));

        // Simpan section yang sudah dibuang: baris settingnya sengaja
        // dibiarkan di DB (tulisan admin tidak boleh hilang diam-diam), tapi
        // tidak lagi ditulis ulang dari sini.

        $this->reset(['hero_background_image', 'about_image', 'cta_image']);        session()->flash('success', 'Landing page berhasil diperbarui.');
    }

    // Sembilan item — sama persis dengan LandingPageSeeder, supaya instalasi
    // bersih dan produksi tidak lagi menyajikan daftar fitur yang berbeda.
    private function defaultFeatures(): array
    {
        return [
            ['icon' => 'icon3.png', 'title' => 'Manajemen Pendaftaran', 'description' => 'Kelola pendaftaran peserta secara digital. Verifikasi berkas otomatis, kuota per kategori, dan tracking status real-time.'],
            ['icon' => 'icon4.png', 'title' => 'Penilaian Juri Digital', 'description' => 'Sistem penilaian dengan format kustom, bobot kriteria fleksibel, input nilai langsung oleh juri, dan rekap otomatis.'],
            ['icon' => 'icon5.png', 'title' => 'Voting Online', 'description' => 'Voting publik terintegrasi pembayaran digital. Dukung peserta favorit dengan aman, transparan, dan real-time.'],
            ['icon' => 'icon6.png', 'title' => 'E-Tiket & Check-in QR', 'description' => 'Jual tiket event online. QR code check-in di pintu masuk, laporan penjualan lengkap, dan pengaturan multi-tier.'],
            ['icon' => 'icon7.png', 'title' => 'Live Scoreboard', 'description' => 'Papan skor real-time untuk ditampilkan ke layar proyektor. Penonton bisa langsung pantau hasil penilaian.'],
            ['icon' => 'icon8.png', 'title' => 'Drawing & Undian', 'description' => 'Sistem undian digital untuk menentukan urutan tampil. Animasi spin interaktif, hasil langsung tampil di layar.'],
            ['icon' => 'icon9.png', 'title' => 'Sertifikat Digital', 'description' => 'Buat dan cetak sertifikat otomatis untuk juara dan peserta. Template kustom dengan data dinamis dari hasil penilaian.'],
            ['icon' => 'icon10.png', 'title' => 'Livestream Overlay', 'description' => 'Overlay live streaming untuk tampil profesional di YouTube/Facebook. Tampilkan skor, nama peserta, dan sponsor real-time.'],
            ['icon' => 'icon11.png', 'title' => 'Sponsor & Tenant', 'description' => 'Kelola sponsor event dan tenant stand. Tampilkan logo sponsor di overlay livestream dan halaman publik.'],
        ];
    }

    public function render()
    {
        return view('livewire.admin.setting.landing-page')->title('Pengaturan Landing Page - ' . app_name());
    }
}
