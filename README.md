# BerbarisApp

**BerbarisApp** adalah platform SaaS manajemen kompetisi baris-berbaris (LKBB / Paskibra) *end-to-end* berbasis web dan REST API. Platform ini mendukung banyak penyelenggara event (*Eventner*) secara multi-tenant menggunakan subdomain per event—mulai dari pendaftaran pasukan, penjurian digital via tablet, kalkulasi juara, penjualan tiket & voting berbayar, hingga e-sertifikat dan overlay livestreaming.

---

## Fitur Utama

- **Manajemen Event & Pendaftaran**
  - Kategori, grup, seri, dan babak lomba (penyisihan hingga final)
  - Gelombang biaya (*fee wave*), voucher pendaftaran, dan *dynamic registration fields*
  - Daftar ulang peserta berbasis scan QR, DP absensi, dan *magic link* portal pasukan
- **Penjurian Digital & Kalkulasi Juara**
  - Rubrik/format nilai dinamis (builder & import) serta penugasan juri per kategori/grup
  - Input nilai via tablet juri (`entry.*`) lengkap dengan *voice note* dan perbandingan nilai antar juri
  - Pengurangan nilai (global & manual), finalisasi skor, rekap nilai PDF, dan kalkulasi peringkat/juara otomatis
- **Monetisasi, Tiket & Keuangan**
  - Penjualan tiket penonton dengan manajemen kuota & venue
  - Voting berbayar, *vote booster*, dan komentar pendukung
  - Integrasi pembayaran QRIS via **AutoGoPay** beserta webhook & sinkronisasi otomatis transaksi *pending*
  - Cetak PDF **Berita Acara Serah Terima** hasil voting dan tiket
- **Display, Broadcast & E-Sertifikat**
  - Scoreboard publik, tampilan Videotron, dan overlay livestreaming (16:9 & 9:16 vertikal untuk Instagram/TikTok Live)
  - Denah/layout arena lomba
  - Editor template & generator PDF e-sertifikat dengan portal unduh publik (`e-sertifikat.*`)
- **Panel Admin SaaS & REST API Mobile**
  - Manajemen paket SaaS (*plan*), revenue, verifikasi Eventner, audit log, dan error log publik berkode `ER-XXXXXX`
  - REST API `/api/v1` dengan autentikasi Bearer token (Sanctum) dari scan QR untuk aplikasi mobile

---

## Tech Stack

- **Backend:** PHP `^8.3`, Laravel `^13.0`, Livewire `^4.2`, Laravel Sanctum `^4.3`
- **Frontend:** Tailwind CSS `^4.0`, Vite `^8.0`, Blade
- **Dokumen & QR:** DomPDF (`barryvdh/laravel-dompdf`), PhpSpreadsheet, PhpWord, `chillerlan/php-qrcode`
- **Notifikasi & Audit:** Firebase Cloud Messaging (`kreait/firebase-php`, `laravel-notification-channels/fcm`), `spatie/laravel-activitylog`
- **Testing & Quality:** PHPUnit `^12.5`, Laravel Pint

---

## Arsitektur Multi-Host & Routing

Konfigurasi routing lintas host didefinisikan di `bootstrap/app.php`:

| Host / Prefix | Route File | Keterangan |
| :--- | :--- | :--- |
| Root domain (`/`) | `routes/web.php` | Landing page, pricing, registrasi Eventner, hall of fame |
| `/admin/*` | `routes/admin.php` | Panel Super Admin (`role:Admin`) |
| `/eventner/*` | `routes/eventner.php` | Dashboard penyelenggara event (`role:Eventner`) |
| `eo.*` | `routes/eo.php` | Portal jasa Event Organizer (non-tenant) |
| `e-sertifikat.*` | `routes/certificate.php` | Portal pencarian & unduh e-sertifikat publik (`throttle:30,1`) |
| `{subdomain}.*` | `routes/subdomain.php` | Microsite tenant event per penyelenggara (`subdomain` middleware) |
| `entry.*` | `routes/entry.php` | Host khusus tablet input nilai juri berbasis token (`throttle:120,1`) |
| `/api/v1/*` | `routes/api.php` | REST API publik & portal peserta (Bearer token dari scan QR) |

> **Catatan urutan route:** Host non-tenant (`eo.*` dan `e-sertifikat.*`) wajib didaftarkan sebelum wildcard `{subdomain}.*` agar path `/` tidak tertangkap oleh middleware tenant.

---

## Instalasi & Pengembangan Lokal

### Prasyarat
- PHP 8.3+ dengan ekstensi standar Laravel (`pdo_mysql` / `pdo_sqlite`, `gd`, `mbstring`, `xml`, `zip`, dll.)
- Composer 2.x
- Node.js 20+ & npm
- MySQL / MariaDB (atau SQLite untuk pengembangan/pengujian)

### Setup Cepat
```bash
composer run setup
```
Perintah di atas menjalankan `composer install`, menyalin `.env.example` ke `.env`, membuat `APP_KEY`, menjalankan migrasi database, serta menginstal & membangun aset frontend via Vite.

### Setup Manual
```bash
composer install
cp .env.example .env
php artisan key:generate
# Sesuaikan konfigurasi DB_* di .env
php artisan migrate --seed
npm install
npm run build
```

### Menjalankan Server Pengembangan
```bash
composer run dev
```
Menjalankan `php artisan serve`, `php artisan queue:listen --tries=1`, dan `npm run dev` secara bersamaan.

---

## Variabel Lingkungan Penting

Selain konfigurasi standar Laravel di `.env.example`, beberapa variabel berikut digunakan oleh layanan internal dan multi-host:

```dotenv
# Multi-host (kosongkan di lokal agar otomatis mengikuti APP_URL)
ENTRY_HOST=            # default: entry.<APP_URL_HOST>
EO_HOST=               # default: eo.<APP_URL_HOST>
CERT_HOST=             # default: e-sertifikat.<APP_URL_HOST>

# Pembayaran QRIS (AutoGoPay)
AUTOGOPAY_API_KEY=
AUTOGOPAY_BASE_URL=https://v1-gateway.autogopay.site

# Data Wilayah BPS (opsional)
DATAWILAYAH_BASE_URL=https://api.datawilayah.com
```

---

## Scheduler & Background Jobs

Jadwal tugas otomatis dikonfigurasi di `routes/console.php`:
- `payment:sync-pending` — berjalan setiap menit untuk sinkronisasi transaksi QRIS AutoGoPay (jalur tanpa queue worker).
- `App\Jobs\SyncPendingPayments` — berjalan setiap 5 menit untuk rekonsiliasi transaksi *pending* dan pemulihan status pembayaran.
- `eventner:trial-expiry-warning` — berjalan harian pukul 08:00 untuk notifikasi masa tenggang trial Eventner.

Pastikan cron Laravel aktif di lingkungan produksi:
```bash
* * * * * cd /path/to/berbarisapp && php artisan schedule:run >> /dev/null 2>&1
```

---

## Pengujian & Kualitas Kode

```bash
# Menjalankan seluruh test suite (Feature & Unit)
composer test

# Menjalankan file test tertentu
php artisan test tests/Feature/TenantIsolationTest.php

# Format kode sesuai standar Laravel Pint
./vendor/bin/pint
```

---

## Struktur Direktori Utama

```text
app/
├── Console/Commands/   # Command Artisan (sinkronisasi pembayaran, migrasi data, dll.)
├── Enums/              # Status Eventner & paket SaaS (Plan)
├── Helpers/            # Helper global & generator URL event/host
├── Http/
│   ├── Controllers/    # Controller Admin, Eventner, Public, Webhook, dan API V1
│   └── Middleware/     # CheckRole, ResolveEventnerSubdomain, RedirectJudgeEntryHost
├── Jobs/               # Background job (SyncPendingPayments)
├── Livewire/           # Komponen interaktif Admin, Eventner, dan Public
├── Models/             # 51 Eloquent model domain kompetisi & SaaS
├── Observers/          # Observer Registration & Ticket
├── Policies/           # Otorisasi Eventner & Registration
└── Services/           # Logika bisnis (scoring, champion, PDF, AutoGoPay, FCM, dll.)
```

---

## Dokumentasi Terkait

- [DESIGN.md](DESIGN.md) — Sistem desain (*Vibrant Momentum*), palet warna, tipografi, dan ritme tata letak.
- [UI_GUIDELINES.md](UI_GUIDELINES.md) — Panduan komponen dan konsistensi antarmuka pengguna.
