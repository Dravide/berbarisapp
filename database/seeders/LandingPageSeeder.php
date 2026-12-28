<?php

namespace Database\Seeders;

use App\Models\Setting;
use Illuminate\Database\Seeder;

class LandingPageSeeder extends Seeder
{
    public function run(): void
    {
        // Site identity
        Setting::set('site_title', 'BARIS APP');
        Setting::set('meta_description', 'Platform manajemen event dan kompetisi terpadu untuk penyelenggara dan peserta. Kelola pendaftaran, penilaian, voting, tiket, dan sertifikat secara digital.');
        Setting::set('meta_keywords', 'event, kompetisi, lomba, pendaftaran, voting, tiket, sertifikat, penilaian, undian, manajemen event');
        Setting::set('site_primary_color', '#0062ff');
        Setting::set('site_accent_color', '#a3e635');
        Setting::set('site_font_sans', 'Inter');
        Setting::set('site_font_display', 'Plus Jakarta Sans');

        // Sections order & visibility
        //
        // Event dulu sebelum alat: pengunjung laman depan sedang mencari acara,
        // bukan daftar fitur. Empat fitur utama ditandai `featured` supaya yang
        // tampil di laman depan bukan sekadar empat teratas daftar.
        Setting::set('landing_sections_order', json_encode([
            'hero', 'eventners', 'ticket', 'vote', 'features', 'pricing',
            'perbandingan', 'faq', 'team', 'sponsor', 'cta',
        ]));

        Setting::set('landing_sections_active', json_encode([
            'hero' => true,
            'eventners' => true,
            'ticket' => true,
            'vote' => true,
            'features' => true,
            'pricing' => true,
            'perbandingan' => true,
            'faq' => true,
            'team' => true,
            'sponsor' => true,
            'cta' => true,
        ]));

        // Hero
        Setting::set('landing_hero', json_encode([
            'heading' => 'Satu sistem untuk seluruh hari lomba.',
            'subheading' => 'Pendaftaran sekolah, daftar ulang dengan QR, penilaian juri di tablet, papan skor langsung, sampai sertifikat. Semuanya tersambung dalam satu event.',
            'cta_text' => 'Daftarkan Event Anda',
            'cta_url' => '/register/eventner',
            'video_url' => '',
            'background_image' => '',
        ]));

        // Features — sembilan item tersimpan, EMPAT yang bertanda `featured`
        // yang tampil di laman depan (lihat components/landing/features.blade.php);
        // sisanya hidup di /fitur. Ditandai, bukan dipotong jadi empat: admin
        // masih bisa menukar mana yang tampil dari panel tanpa kehilangan teks.
        Setting::set('landing_features', json_encode([
            'title' => 'Dari meja daftar ulang sampai papan skor',
            'items' => [
                [
                    'icon' => 'icon3.png',
                    'title' => 'Manajemen Pendaftaran',
                    'description' => 'Kelola pendaftaran peserta secara digital. Verifikasi berkas otomatis, kuota per kategori, dan tracking status real-time.',
                    'featured' => true,
                ],
                [
                    'icon' => 'icon4.png',
                    'title' => 'Penilaian Juri Digital',
                    'description' => 'Sistem penilaian dengan format kustom, bobot kriteria fleksibel, input nilai langsung oleh juri, dan rekap otomatis.',
                    'featured' => true,
                ],
                [
                    'icon' => 'icon5.png',
                    'title' => 'Voting Online',
                    'description' => 'Voting publik terintegrasi pembayaran digital. Dukung peserta favorit dengan aman, transparan, dan real-time.',
                ],
                [
                    'icon' => 'icon6.png',
                    'title' => 'E-Tiket & Check-in QR',
                    'description' => 'Jual tiket event online. QR code check-in di pintu masuk, laporan penjualan lengkap, dan pengaturan multi-tier.',
                ],
                [
                    'icon' => 'icon7.png',
                    'title' => 'Live Scoreboard',
                    'description' => 'Papan skor real-time untuk ditampilkan ke layar proyektor. Penonton bisa langsung pantau hasil penilaian.',
                    'featured' => true,
                ],
                [
                    'icon' => 'icon8.png',
                    'title' => 'Drawing & Undian',
                    'description' => 'Sistem undian digital untuk menentukan urutan tampil. Animasi spin interaktif, hasil langsung tampil di layar.',
                ],
                [
                    'icon' => 'icon9.png',
                    'title' => 'Sertifikat Digital',
                    'description' => 'Buat dan cetak sertifikat otomatis untuk juara dan peserta. Template kustom dengan data dinamis dari hasil penilaian.',
                    'featured' => true,
                ],
                [
                    'icon' => 'icon10.png',
                    'title' => 'Livestream Overlay',
                    'description' => 'Overlay live streaming untuk tampil profesional di YouTube/Facebook. Tampilkan skor, nama peserta, dan sponsor real-time.',
                ],
                [
                    'icon' => 'icon11.png',
                    'title' => 'Sponsor & Tenant',
                    'description' => 'Kelola sponsor event dan tenant stand. Tampilkan logo sponsor di overlay livestream dan halaman publik.',
                ],
            ],
        ]));

        // About
        Setting::set('landing_about', json_encode([
            'heading' => 'Platform Manajemen Lomba & Kompetisi',
            'description' => 'BARIS APP menyatukan pendaftaran peserta, penilaian juri, voting publik, sertifikat, dan overlay livestream dalam satu sistem untuk panitia.',
            'image' => '',
            'video' => 'https://videos.pexels.com/video-files/3209259/3209259-hd_1920_1080_25fps.mp4',
            'points' => [
                ['title' => 'Pendaftaran & verifikasi online', 'text' => 'Kelola berkas sekolah, kuota per kategori, dan daftar ulang dengan QR.'],
                ['title' => 'Penilaian langsung di tablet juri', 'text' => 'Juri menginput nilai sesuai format juknis dan sistem merekap skor otomatis.'],
                ['title' => 'Papan skor publik real-time', 'text' => 'Hasil penilaian bisa langsung ditampilkan ke layar proyektor arena.'],
                ['title' => 'Sertifikat otomatis siap cetak', 'text' => 'Template sertifikat peserta dan juara terisi otomatis dari data rekap.'],
            ],
        ]));

        // Statistics (kosong secara bawaan — hanya diisi data nyata)
        Setting::set('landing_statistics', json_encode([
            'items' => [],
        ]));

        // Schedule
        Setting::set('landing_schedule', json_encode([
            'title' => 'Langkah Memulai Event Anda',
            'items' => [
                [
                    'date' => '1',
                    'time' => '',
                    'title' => 'Daftar Akun Eventner',
                    'description' => 'Buat akun Eventner gratis. Isi data event, pilih kategori lomba, dan atur jadwal pelaksanaan.',
                    'location' => '',
                ],
                [
                    'date' => '2',
                    'time' => '',
                    'title' => 'Buka Pendaftaran Peserta',
                    'description' => 'Sebarkan link pendaftaran ke calon peserta. Kelola berkas, verifikasi administrasi, dan pantau kuota.',
                    'location' => '',
                ],
                [
                    'date' => '3',
                    'time' => '',
                    'title' => 'Hari-H: Penilaian & Voting',
                    'description' => 'Juri menginput nilai secara digital. Publik mem-voting peserta favorit. Semua berjalan paralel dan real-time.',
                    'location' => '',
                ],
                [
                    'date' => '4',
                    'time' => '',
                    'title' => 'Grand Final & Sertifikat',
                    'description' => 'Skor otomatis direkap. Pemenang langsung terlihat di live scoreboard. Undi turnamen, cetak sertifikat, dan umumkan juara.',
                    'location' => '',
                ],
            ],
        ]));

        // Testimonials (kosong secara bawaan — hanya diisi testimoni nyata)
        Setting::set('landing_testimonials', json_encode([
            'title' => 'Testimoni Penyelenggara',
            'items' => [],
        ]));

        // FAQ
        Setting::set('landing_faq', json_encode([
            'title' => 'Pertanyaan yang sering diajukan',
            'items' => [
                [
                    'question' => 'Apa itu BARIS APP?',
                    'answer' => 'BARIS APP adalah platform manajemen event dan kompetisi untuk panitia. Di dalamnya tersedia pendaftaran online, penilaian juri digital, voting publik, e-tiket, papan skor langsung, undian urutan tampil, sertifikat, dan overlay livestream.',
                ],
                [
                    'question' => 'Berapa biaya untuk menggunakan BARIS APP?',
                    'answer' => 'Fitur dasar seperti pendaftaran, penilaian juri, rekap nilai, dan QR check-in bisa dipakai gratis untuk event standar. Fitur premium dibuka sekali bayar per event via QRIS, tanpa langganan bulanan.',
                ],
                [
                    'question' => 'Apakah BARIS APP bisa digunakan untuk event kecil?',
                    'answer' => 'Bisa. Anda bisa memakainya untuk lomba tingkat sekolah, antar kelas, hingga kompetisi tingkat daerah dan nasional.',
                ],
                [
                    'question' => 'Bagaimana cara mendaftarkan event?',
                    'answer' => 'Daftarkan akun Eventner melalui tombol Daftarkan Event. Setelah akun aktif, Anda bisa langsung melengkapi profil event, membuat kategori lomba, dan membuka pendaftaran peserta.',
                ],
                [
                    'question' => 'Apakah format penilaian bisa mengikuti juknis lomba kami?',
                    'answer' => 'Bisa. Panitia dapat menyusun komponen penilaian, rentang nilai, dan bobot kriteria sendiri agar sesuai dengan juknis perlombaan.',
                ],
                [
                    'question' => 'Bagaimana cara membuat sertifikat?',
                    'answer' => 'Buka menu Sertifikat di dashboard, susun template dengan editor yang tersedia, lalu jalankan generate. Data juara dan peserta otomatis terisi dari hasil rekap dan siap diunduh sebagai PDF.',
                ],
                [
                    'question' => 'Apakah ada fitur overlay untuk live streaming?',
                    'answer' => 'Ada. Fitur Livestream Overlay menampilkan skor, nama peserta, dan logo sponsor langsung ke siaran YouTube atau Facebook melalui OBS.',
                ],
            ],
        ]));

        // Gallery
        Setting::set('landing_gallery', json_encode([
            'title' => 'Galeri BARIS APP',
            'items' => [],
        ]));

        // CTA
        Setting::set('landing_cta', json_encode([
            'heading' => 'Siap menyiapkan event berikutnya?',
            'description' => 'Daftarkan penyelenggara sekarang dan susun halaman pendaftaran, format nilai juri, sampai sertifikat di satu tempat.',
            'button_text' => 'Daftarkan Event Sekarang',
            'button_url' => '/register/eventner',
            'image' => '',
        ]));

        // Ticket section settings
        Setting::set('landing_ticket', json_encode([
            'title' => 'Tiket penonton',
            'subtitle' => 'Beli tiket masuk langsung dari halaman event. E-tiket dengan QR dikirim otomatis.',
        ]));

        // Vote section settings
        Setting::set('landing_vote', json_encode([
            'title' => 'Voting favorit',
            'subtitle' => 'Dukung pasukan pilihan Anda selama periode voting dibuka. Hasil tampil transparan.',
        ]));

        // Social links
        Setting::set('landing_social_links', json_encode([
            'instagram' => '',
            'tiktok' => '',
            'youtube' => '',
            'facebook' => '',
        ]));

        // Contact
        Setting::set('landing_contact', json_encode([
            'phone' => '+62 812-3456-7890',
            'email' => 'halo@berbaris.local',
            'address' => 'Jl. Teknologi No. 42, Jakarta Selatan, Indonesia',
            'map_embed_url' => '',
        ]));
    }
}
