# Konsep Magic Link & Portal Kontingen Sekolah — Referensi Arsitektur Android / Flutter

Dokumen ini menjelaskan secara utuh konsep **Magic Link Sekolah (Portal Kontingen)** pada backend **BerbarisApp (Laravel)** agar tim/AI di proyek **Android / Flutter** dapat membangun alur, state management, UI, dan integrasi **REST API v1** yang 100% konsisten dengan logika bisnis versi web.

---

## 1. Filosofi Dasar: Mengapa "Magic Link" (Tanpa Login Password)?

Di BerbarisApp, **sekolah / pelatih / kontingen tidak memiliki akun `users` (email + password)**.
Alasan desainnya:
- Pelatih dan panitia sekolah sering berganti antar-event atau dikelola bersama (pelatih, pembina, bendahara sekolah).
- Setelah mendaftar (*booking*), sekolah langsung mendapatkan **kunci akses khusus** untuk mengelola berkas, anggota pasukan, pembayaran, QR daftar ulang, nilai, hingga sertifikat.

### Perbedaan 3 Jenis Token yang Ada di Backend

> **Sangat penting untuk Android/Flutter agar tidak tertukar!**

| Token | Panjang / Format | Cakupan | Fungsi Utama |
| :--- | :--- | :--- | :--- |
| **`magic_token`** | 16 karakter acak (`registrations.magic_token`) | **Bisa dipakai bersama (*shared*)** oleh beberapa pasukan yang didaftarkan sekaligus oleh satu sekolah dalam satu kali booking web | Kredensial URL web portal (`/reg/{magic_token}` dan `/reg/{magic_token}/{pasukan}`) serta rute unduh PDF web (formulir, invoice, sertifikat). |
| **`qr_token`** | 8 karakter acak **UPPERCASE** (`registrations.qr_token`) | **Unik per 1 baris `Registration` (1 pasukan)** | Kredensial untuk login ke Portal Mobile via `POST /api/v1/qr/scan` (`{"qr_token": "ABCD1234"}`) dan kode QR daftar ulang / pos DP di venue. |
| **Sanctum Bearer Token** | `"{id}\|{plainText}"` (`personal_access_tokens`) | **Terikat ke 1 model `Registration` (1 pasukan)**, masa berlaku **30 hari** | Header `Authorization: Bearer <token>` untuk seluruh endpoint `/api/v1/portal/*`. Diperoleh dari `POST /api/v1/qr/scan` **atau** langsung dari `POST /api/v1/events/{slug}/register`. |

**Catatan Kritis Deep Link / QR Scanner:**
- `POST /api/v1/qr/scan` **hanya menerima `qr_token` (8 karakter)** — **bukan** `magic_token` (16 karakter).
- Pada `POST /api/v1/qr/scan`, token Sanctum lama milik registrasi tersebut **dicabut otomatis** (`$registration->tokens()->delete()`) lalu diterbitkan token baru berdurasi 30 hari.
- Pada `POST /api/v1/events/{slug}/register`, backend langsung mengembalikan `{ "token": "<sanctum_token>", "data": <RegistrationResource> }` sehingga aplikasi Android/Flutter **langsung masuk ke Portal Kontingen tanpa perlu scan QR ulang**.

---

## 2. Konsep Multi-Pasukan dalam Satu Sekolah (`portalSiblings`)

Satu sekolah dapat mengirim lebih dari satu pasukan pada event yang sama (misalnya `SMAN 1 Bandung — Pasukan A` dan `SMAN 1 Bandung — Pasukan B`, atau mengikuti beberapa kategori lomba berbeda).

- **Model DB:** Setiap pasukan adalah **1 baris tersendiri** di tabel `registrations`, dibedakan oleh kolom `label_pasukan` (opsional, maks 253 karakter) dan `competition_category_id`.
- **Nama Tampil (`display_name`):**
  - Jika `label_pasukan` diisi -> `"{nama_sekolah} — Pasukan {label_pasukan}"`
  - Jika kosong -> `"{nama_sekolah}"`
- **Batas Pasukan per Sekolah:** Diatur per kategori melalui `competition_categories.max_registrations_per_school` (default `1`).
  - Jika `npsn` diisi, sistem menghitung pendaftaran aktif (`status_berkas != 'dibatalkan'`) berdasarkan `(eventner_id, competition_category_id, npsn)`.
  - Jika `npsn` kosong (opsional di API), sistem fallback mencocokkan `LOWER(nama_sekolah)` pada kategori yang sama.
- **Di Web (`/reg/{magic_token}`):**
  - Satu URL `/reg/{token}` mengenali seluruh pasukan aktif milik sekolah yang sama (`portalSiblings`: `eventner_id` + `npsn` yang sama, tidak dibatalkan).
  - Tiap pasukan punya sub-halaman terisolasi `/reg/{token}/{pasukan}` (segmen `{pasukan}` memakai `label_pasukan` jika unik & alfanumerik, jika tidak memakai `registration.id`).
- **Implikasi untuk Aplikasi Android/Flutter:**
  - Di API v1, **1 Bearer Token = 1 Pasukan (`Registration`)**.
  - Jika satu perangkat Android mengelola lebih dari 1 pasukan (misalnya pelatih mendaftarkan Pasukan A lalu Pasukan B dari HP yang sama), simpan **daftar sesi lokal** (array/SQLite/Hive berisi `{ registration_id, event_slug, display_name, token }`) agar pengguna dapat berpindah antar pasukan (*Account/Squad Switcher*) tanpa harus logout atau scan ulang.

---

## 3. Siklus Hidup Pendaftaran & 3 Gerbang Aturan (State Machine)

Setiap `Registration` memiliki 4 dimensi status yang **saling terpisah** dan tidak boleh dicampuradukkan di UI:

### 3.1 Status Event (`event.registration_status`)
Dihitung *real-time* oleh server berdasarkan tanggal:
- `coming_soon`: Event sedang tahap persiapan, pendaftaran belum dibuka (mendukung waitlist).
- `booking`: Pendaftaran sudah buka, **tetapi Technical Meeting (`technical_meeting`) belum lewat**. Peserta boleh booking slot.
- `open`: Pendaftaran buka dan Technical Meeting sudah lewat (atau tidak ada jadwal TM).
- `closed`: Batas pendaftaran (`tanggal_pendaftaran`) sudah lewat, event sudah selesai, atau panitia belum mengisi tanggal batas pendaftaran.

### 3.2 Status Berkas (`status_berkas`) & Flag Kunci (`is_finalized`)
| `status_berkas` | Arti |
| :--- | :--- |
| `booking` | Baru mendaftar / mengamankan slot. Sedang melengkapi data & pembayaran. |
| `confirmed` | Sudah difinalisasi oleh sekolah (`is_finalized = true`) dan masuk antrean verifikasi panitia. |
| `Terverifikasi` | Sudah disetujui panitia. Data terkunci permanen; Formulir PDF resmi terbuka. |
| `Ditolak` | Berkas ditolak panitia untuk direvisi. **Kunci edit terbuka kembali** walau `is_finalized` sempat `true`. |
| `dibatalkan` | Pendaftaran dibatalkan (tidak dihitung dalam kuota, tidak tampil di barak/sertifikat). |

### 3.3 Status Pembayaran (`payment_status`)
| `payment_status` | Arti |
| :--- | :--- |
| `free` | Kategori tidak berbiaya (`total_fee == null` atau `0`). |
| `unpaid` | Berbiaya, belum ada pembayaran yang terverifikasi. |
| `pending_verification` | Bukti transfer sudah diunggah, menunggu verifikasi panitia. |
| `dp_paid` | Uang muka (DP) sudah diverifikasi panitia, tetapi `sisa_tagihan > 0`. |
| `paid` | Tagihan lunas (`sisa_tagihan == 0`). |

### 3.4 Tiga Gerbang Logika (Wajib Dicerminkan di UI Android)

```
┌─────────────────────────────────────────────────────────────────────────┐
│ GERBANG 1: BOLEH MENGISI DATA (sudahBolehMengisi)                       │
│ Terbuka jika SALAH SATU terpenuhi:                                      │
│  • status_berkas != 'booking', ATAU                                     │
│  • payment_status == 'paid', ATAU                                       │
│  • sudahDp (amount_paid > 0 && sisa_tagihan > 0), ATAU                  │
│  • event.technical_meeting kosong / sudah lewat                         │
├─────────────────────────────────────────────────────────────────────────┤
│ GERBANG 2: BOLEH FINALISASI / KIRIM KE PANITIA (bolehFinalisasi)        │
│ Sengaja LEBIH KETAT dari Gerbang 1 (DP TIDAK membuka finalisasi!):      │
│ Terbuka jika SALAH SATU terpenuhi:                                      │
│  • status_berkas != 'booking', ATAU                                     │
│  • payment_status == 'paid' atau 'free', ATAU                           │
│  • event.technical_meeting kosong / sudah lewat                         │
├─────────────────────────────────────────────────────────────────────────┤
│ GERBANG 3: DATA TERKUNCI / READ-ONLY (isRegistrationLocked)             │
│ Terkunci jika SALAH SATU terpenuhi:                                     │
│  • status_berkas == 'Terverifikasi', ATAU                               │
│  • (is_finalized == true && status_berkas != 'Ditolak'), ATAU           │
│  • (event.registration_status == 'closed' && has_event_day_started)     │
└─────────────────────────────────────────────────────────────────────────┘
```

**Aturan UI Android:**
- Saat **Gerbang 3 (Terkunci)** aktif: sembunyikan/nonaktifkan tombol edit data, tambah/edit/hapus anggota, dan upload berkas (backend akan menolak dengan `403` / `400`).
- Saat `status_berkas == 'Ditolak'`: tampilkan banner revisi dan buka kembali seluruh form edit & upload.
- Saat **Gerbang 2** belum terpenuhi: tampilkan informasi yang jelas pada tombol *Finalisasi* (mis. *"Lunasi sisa tagihan Rp X atau tunggu Technical Meeting untuk finalisasi"*).

---

## 4. Sistem Pembayaran Bertahap & Gelombang Biaya

1. **Snapshot Harga (`total_fee`):**
   - Biaya pendaftaran kategori dapat berubah mengikuti gelombang (`fee_waves`: Early Bird, Gelombang 1, Reguler).
   - Di form pendaftaran (`GET /api/v1/events/{slug}/registration-form`), **selalu tampilkan `fee_saat_ini`**, bukan `registration_fee` mentah.
   - Saat kontingen berhasil daftar, nilai `fee_saat_ini` hari itu dikunci sebagai `total_fee` pada baris `registrations`. Perubahan harga gelombang di hari berikutnya tidak mengubah tagihan peserta yang sudah terdaftar.
2. **Pembayaran Bertahap (DP & Pelunasan):**
   - `RegistrationResource` selalu mengirim `total_fee`, `amount_paid` (total yang sudah diverifikasi panitia), `sisa_tagihan`, `dp_deadline`, `payments[]`, dan `payment_bank`.
   - **Jangan menghitung `sisa_tagihan` sendiri di Android** — selalu gunakan angka dari server agar sinkron dengan ledger `registration_payments`.
   - Metode pembayaran pendaftaran kontingen saat ini adalah `manual_transfer` (upload bukti transfer via `POST /api/v1/portal/upload/payment-proof`) atau `free`.

---

## 5. Field Builder Dinamis (`custom_fields` & `field_values`)

Panitia setiap event dapat mengatur sendiri kolom formulir pendaftaran (mengubah label, mengaktifkan/mematikan field, mewajibkan/mengopsionalkan, atau menambah field kustom baru).

### Dua Jenis Field
1. **Field Bawaan (`is_builtin: true`, `builtin_source != null`)**: Nilai disimpan di kolom nyata tabel `registrations` (`nama_sekolah`, `npsn`, `label_pasukan`, `nama_pelatih`, `no_hp`, `school_email`, `danton_nama`, `danton_nisn`, `logo_sekolah`, `surat_tugas`, `bukti_pendaftaran`, `foto_pelatih`, `danton_foto`).
2. **Field Kustom Panitia (`is_builtin: false`, `builtin_source: null`)**: Nilai disimpan di tabel `registration_field_values` (contoh bawaan yang bisa diedit/dihapus panitia: `nama_pembina`, `asal_kabupaten`).

### Struktur Item `custom_fields` (Identik di Form Pendaftaran & Portal)
```json
{
  "id": 5,
  "field_key": "nama_pembina",
  "label": "Nama Pembina",
  "type": "text",
  "section": "umum",
  "is_required": false,
  "is_builtin": false,
  "builtin_source": null,
  "is_file": false,
  "options": null,
  "default_value": null,
  "help_text": null,
  "max_length": 255,
  "max_kb": null,
  "wilayah_level": null,
  "wilayah_depth": null,
  "sort_order": 5
}
```

### Panduan Rendering Tipe Field di Android/Flutter
| `type` | Input UI yang Disarankan | Catatan Validasi |
| :--- | :--- | :--- |
| `text` | Single-line `TextField` | Ikuti `max_length` (maks 255, khusus `label_pasukan` maks 253). |
| `textarea` | Multi-line `TextField` | Maks 5000 karakter. |
| `number` | Keyboard numerik | Harus valid angka (`numeric`). |
| `date` | Date picker (`YYYY-MM-DD`) | Format tanggal standar ISO. |
| `select` | Dropdown / BottomSheet | Ambil daftar dari `options` (`[{value, label}]`). |
| `wilayah` | Dropdown wilayah berjenjang (atau teks bebas fallback) | Kedalaman sesuai `wilayah_depth` (`1`=Provinsi, `2`=Kab/Kota, `3`=Kecamatan). Jika memakai kode BPS, format nilai: `"32 - JAWA BARAT / 32.01 - KAB. BOGOR"`. Teks biasa tanpa `" / "` tetap diterima server. |
| `image` | Image picker (kamera/galeri) | Unggah lewat `POST /api/v1/portal/upload/field` dengan `field_id` + `file` (maks `max_kb`, default 3072 KB). Hanya di Portal, tidak saat daftar awal. |
| `file` | File picker (`pdf`, `jpg`, `jpeg`, `png`) | Unggah lewat `POST /api/v1/portal/upload/field` dengan `field_id` + `file` (maks `max_kb`, default 5120 KB). Hanya di Portal, tidak saat daftar awal. |

---

## 6. Modul-Modul Portal Kontingen (Peta Fitur Web -> Android)

Di versi web, Portal Magic Link dibagi ke dalam beberapa modul/tab utama. Di Android/Flutter, struktur navigasi berikut sangat ideal untuk diterapkan:

### Tab 1: Ringkasan / Beranda Pasukan
- Identitas pasukan: `display_name`, `competition_category.name`, `status_berkas`, `payment_status`, `urutan_tampil` (jika sudah diundi).
- **Kartu Barak Istirahat (`data.barak`)**:
  - Tampilkan jika `data.barak != null`: `name`, `code` (mis. `BRK-01`), `location` (`Gedung A — Lantai 1`), `capacity`, `facility_tags` (chip fasilitas), `pic_name` (LO Barak), dan tombol **Chat WhatsApp LO** langsung ke `whatsapp_url`.
  - Jika `data.barak == null`: tampilkan status ringan *"Barak belum dibagikan oleh panitia"*.
- Ringkasan dukungan voting (`total_votes`) dan tautan ke jadwal/rundown/denah/barak publik event.

### Tab 2: Data Pasukan & Berkas
- **Identitas Pelatih & Danton:** `nama_pelatih`, `danton_nama`, `danton_nisn` -> simpan via `PUT /api/v1/portal/registration`.
- **Custom Fields:** tampilkan `field_values` (saat ini nilai custom field awal dikirim saat `POST /events/{slug}/register`, dan berkas kustom diunggah lewat `POST /api/v1/portal/upload/field`).
- **Unggahan Berkas:**
  - Logo Sekolah -> `POST /api/v1/portal/upload/logo`
  - Surat Tugas -> `POST /api/v1/portal/upload/surat-tugas`
  - Foto Pelatih -> `POST /api/v1/portal/upload/pelatih-foto`
  - Foto Danton -> `POST /api/v1/portal/upload/danton-foto`
  - Berkas Kustom / Field Builder apa pun -> `POST /api/v1/portal/upload/field` (`field_id`, `file`)
- **Finalisasi Berkas:** tombol *"Finalisasi & Kirim ke Panitia"* -> `POST /api/v1/portal/confirm` (patuhi Gerbang 2!).

### Tab 3: Daftar Anggota Pasukan (`participants`)
- Daftar anggota disimpan langsung per baris ke DB (bukan draft lokal yang hilang saat app ditutup):
  - **Lihat daftar:** `GET /api/v1/portal/participants` (atau dari `data.participants` di `/portal/registration`).
  - **Tambah anggota:** `POST /api/v1/portal/participants` (`nama` wajib, `posisi` opsional, `nisn` opsional).
    - Catatan: `nisn` anggota sangat penting karena digunakan siswa untuk mengunduh **E-Sertifikat** mandiri di subdomain `e-sertifikat`!
  - **Ubah anggota:** `PUT /api/v1/portal/participants/{id}` (`nama`, `posisi`, `nisn`).
  - **Unggah pas foto anggota:** `POST /api/v1/portal/upload/participant-photo` (`participant_id`, `file`).
  - **Hapus anggota:** `DELETE /api/v1/portal/participants/{id}`.
- **Batas & Proteksi:**
  - Ditolak `403` jika registrasi terkunci (`Terverifikasi`, `is_finalized` kecuali `Ditolak`, atau hari-H saat event `closed`).
  - Ditolak `400` jika jumlah anggota sudah mencapai batas maksimal event (`sub_fields.max_rows`, default `30`).
  - Ditolak `404` jika `id` bukan milik registrasi yang sedang login.

### Tab 4: Pembayaran
- Jika `payment_status == 'free'`, tampilkan badge *Gratis* dan sembunyikan form transfer.
- Jika berbiaya: tampilkan `total_fee`, `amount_paid`, `sisa_tagihan`, `dp_deadline`, detail rekening (`payment_bank`), riwayat verifikasi (`payments[]`), dan tombol unggah bukti transfer (`POST /api/v1/portal/upload/payment-proof`).

### Tab 5: E-Tiket, QR & Dokumen PDF
- **Kartu Peserta / QR Daftar Ulang:** ambil dari `GET /api/v1/portal/ticket`. Render `qr_token` sebagai QR Code di layar untuk dipindai panitia saat daftar ulang & Pos DP di lokasi lomba.
- **Tautan Dokumen PDF Web (menggunakan `magic_token` dari `/portal/ticket`):**
  Dokumen PDF resmi di-generate server web dengan syarat akses berikut (bisa dibuka via *Custom Tabs / In-App Browser / Download Manager*):

| Dokumen | URL Web | Cakupan | Syarat Terbuka |
| :--- | :--- | :--- | :--- |
| **Formulir Pendaftaran** | `{baseUrl}/reg/{magic_token}/pdf` atau `{baseUrl}/reg/{magic_token}/{pasukan}/pdf` | 1 Pasukan ini | `status_berkas == 'Terverifikasi'` |
| **Invoice / Kuitansi DP** | `{baseUrl}/reg/{magic_token}/invoice` | Seluruh pasukan 1 sekolah | `payment_status == 'paid'` atau sudah DP terverifikasi (`amount_paid > 0`) |
| **E-Sertifikat Pasukan** | `{baseUrl}/reg/{magic_token}/{competition_category_id}/certificate` | 1 Pasukan ini (1 halaman/anggota) | Fitur `certificate` aktif di event & panitia sudah memasang template aktif |

### Tab 6: Nilai & Peringkat (Hari-H / Pasca Lomba)
- `GET /api/v1/portal/scores`: mengembalikan `is_finalized`, `total_skor`, `maks_skor`, `persentase`, dan rincian per `categories -> sub_categories -> criterias`. Jika `is_finalized: false`, tampilkan status *"Penilaian belum difinalisasi panitia"*.
- `GET /api/v1/portal/ranking`: mengembalikan `posisi`, `total_peserta`, `total_skor_saya`, dan `ranking` Top 10 dengan flag `is_me: true` pada tim sendiri.

---

## 7. Alur End-to-End di Aplikasi Android / Flutter

### Alur A — Daftar Kontingen Baru Langsung dari App
1. Pengguna membuka detail event (`GET /api/v1/events/{slug}`) lalu klik **Daftar Lomba**.
2. App memanggil `GET /api/v1/events/{slug}/registration-form`.
   - Jika `data.can_register == false`, tampilkan `data.reason` (jika `registration_status == 'coming_soon'`, tawarkan form waitlist `POST /api/v1/events/{slug}/waitlist`).
   - Jika `true`, render dropdown `categories` (tampilkan `full_name`, `sisa_kuota`, `fee_saat_ini`, `fee_waves`), input standar (`nama_sekolah`, `npsn`, `label_pasukan`, `nama_pelatih`, `no_hp`, `school_email`), serta input dinamis dari `custom_fields`.
3. Pengguna klik **Kirim Pendaftaran** -> `POST /api/v1/events/{slug}/register`.
4. Jika `201 Created`:
   - Simpan `response.token` (Sanctum Bearer Token) dan `response.data` ke *secure storage*.
   - Arahkan langsung ke halaman **Portal Kontingen**.
   - Jika `response.data.payment_status == 'unpaid'`, tampilkan kartu instruksi transfer menggunakan `response.data.payment_bank` & `response.data.total_fee`.
   - Opsional: daftarkan FCM token perangkat lewat `POST /api/v1/portal/device-token`.

### Alur B — Masuk ke Portal Pasukan yang Sudah Terdaftar (Scan QR)
1. Pengguna memindai QR peserta (berisi `qr_token` 8 karakter) atau mengetik kode 8 karakter secara manual.
2. App memanggil `POST /api/v1/qr/scan` dengan `{ "qr_token": "ABCD1234" }`.
3. Jika `200 OK`: simpan `response.token` & `response.data`, lalu masuk ke **Portal Kontingen** (bentuk respons **identik** dengan Alur A).

---

## 8. Ringkasan Endpoint API v1 Terkait Portal & Sekolah

Base URL: `https://{host}/api/v1` | Header standar: `Accept: application/json`

| Method | Endpoint | Auth | Tujuan |
| :--- | :--- | :--- | :--- |
| `GET` | `/events/{slug}/registration-form` | Publik | Skema form daftar, status buka/tutup, kategori + `sisa_kuota` + `fee_waves`, `custom_fields`, info bayar |
| `POST` | `/events/{slug}/register` | Publik (10/mnt) | Submit pendaftaran kontingen baru -> `201` `{ token, data }` |
| `GET` | `/events/{slug}/barracks` | Publik | Daftar seluruh barak event beserta daftar kontingen penghuni |
| `POST` | `/qr/scan` | Publik (10/mnt) | Tukar `qr_token` (8 char) -> `200` `{ token, data }` |
| `GET` | `/portal/registration` | Bearer | Detail lengkap pendaftaran (`event`, `competition_category`, `participants`, `barak`, `payment_bank`, `payments`, `custom_fields`, `field_values`, `total_votes`) |
| `PUT` | `/portal/registration` | Bearer | Update `nama_pelatih`, `danton_nama`, `danton_nisn` |
| `POST` | `/portal/confirm` | Bearer | Finalisasi berkas pendaftaran (`status_berkas = confirmed`, `is_finalized = true`) |
| `GET` | `/portal/participants` | Bearer | Ambil daftar anggota pasukan |
| `POST` | `/portal/participants` | Bearer | Tambah anggota (`nama`, `posisi`, `nisn`) -> `201` |
| `PUT` | `/portal/participants/{id}` | Bearer | Ubah anggota (`nama`, `posisi`, `nisn`) -> `200` |
| `DELETE` | `/portal/participants/{id}` | Bearer | Hapus anggota milik registrasi ini -> `200` |
| `POST` | `/portal/upload/logo` | Bearer | Upload logo sekolah (`multipart/form-data`, `file`) |
| `POST` | `/portal/upload/surat-tugas` | Bearer | Upload surat tugas (`file`: pdf/jpg/png, max 5MB) |
| `POST` | `/portal/upload/pelatih-foto` | Bearer | Upload foto pelatih (`file`: image, max 3MB) |
| `POST` | `/portal/upload/danton-foto` | Bearer | Upload foto danton (`file`: image, max 3MB) |
| `POST` | `/portal/upload/participant-photo` | Bearer | Upload foto anggota (`participant_id`, `file`: image, max 3MB) |
| `POST` | `/portal/upload/payment-proof` | Bearer | Upload bukti transfer (`file`: image, max 3MB) |
| `POST` | `/portal/upload/field` | Bearer | Upload berkas custom field (`field_id`, `file`) |
| `POST` | `/portal/device-token` | Bearer | Simpan FCM token (`token`, `platform`: `android`/`ios`) |
| `GET` | `/portal/scores` | Bearer | Rincian nilai juri yang sudah difinalisasi |
| `GET` | `/portal/ranking` | Bearer | Posisi peringkat & Top 10 di kategori lomba pasukan |
| `GET` | `/portal/ticket` | Bearer | Data kartu peserta + `qr_token` + `magic_token` |

---

## 9. Penanganan Kode Status HTTP & Error di Android

| HTTP Status | Makna Umum | Tindakan UI yang Disarankan |
| :--- | :--- | :--- |
| `200` / `201` | Sukses | Perbarui state lokal dari `data` atau refresh `/portal/registration`. |
| `400` | Aturan bisnis terlanggar (mis. batas maksimal anggota, belum boleh finalisasi, data sudah terverifikasi) | Tampilkan `response.message` langsung ke pengguna (sudah berbahasa Indonesia). |
| `401` | Bearer token hilang, dicabut (scan ulang di HP lain), atau kedaluwarsa (>30 hari) | Hapus sesi lokal dan arahkan ke layar Scan QR. |
| `403` | Registrasi sudah terkunci (`is_finalized` / `Terverifikasi` / hari-H) atau token bukan milik `Registration` | Tampilkan pesan `response.message` dan refresh status portal menjadi read-only. |
| `404` | Slug event / anggota tidak ditemukan (atau milik registrasi lain) | Tampilkan pesan tidak ditemukan dan sinkron ulang daftar. |
| `409` | Konflik status pendaftaran: event coming soon/tutup, kuota kategori penuh, atau batas pasukan per sekolah tercapai | Tampilkan `response.message` dan muat ulang `registration-form` untuk memperbarui sisa kuota. |
| `422` | Validasi input gagal (termasuk `custom_fields` wajib atau format `wilayah`) | Tampilkan `response.message` serta petakan `response.errors[field]` ke masing-masing input form. |
| `429` | Rate limit terlampaui (mis. spam register/scan) | Baca header `Retry-After` (detik) dan tahan tombol submit sesuai durasi tersebut. |

---

## 10. Referensi Tambahan di Backend

- Spesifikasi OpenAPI 3.0.3 interaktif: `GET /api/docs` (Swagger UI) & `GET /api/docs/openapi.json`
- Sumber kebenaran web portal: `app/Livewire/Public/MagicLink/Registration.php`
- Sumber kebenaran model & gerbang status: `app/Models/Registration.php` (`sudahBolehMengisi`, `bolehFinalisasi`, `portalSiblings`, `resolveMagicPortal`)
- Sumber kebenaran API v1: `routes/api.php`, `app/Http/Controllers/Api/V1/RegistrationController.php`, `PortalController.php`, `QrController.php`, `UploadController.php`, `EventContentController.php`.
