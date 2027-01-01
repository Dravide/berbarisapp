<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Eventner extends Model
{
    use HasFactory;
    use \App\Traits\HasFeatureGates;

    protected $fillable = [
        'user_id',
        'status',
        'is_verified',
        'is_featured',
        'verified_at',
        'verified_by',
        'approved_at',
        'approved_by',
        'rejected_at',
        'rejection_reason',
        'plan',
        'saas_plan_id',
        'registration_voucher_id',
        'voucher_discount',
        'trial_ends_at',
        'registration_source',
        'autogopay_transaction_id',
        'qr_url',
        'qr_string',
        'registration_paid_at',
        'subdomain',
        'nama_event',
        'diselenggarakan_oleh',
        'lokasi',
        'venue',
        'tanggal',
        'tanggal_akhir',
        'tanggal_pendaftaran',
        'berkas_deadline',
        'technical_meeting',
        'tingkat_perlombaan',
        'logo_event',
        'poster',
        'header_banner',
        'link_instagram',
        'link_tiktok',
        'link_whatsapp',
        'link_livestreaming',
        'slug',
        'drawing_code',
        'scoring_code',
        'format_share_code',
        'format_share_revoked_at',
        'deskripsi',
        'latitude',
        'longitude',
        'ticket_active',
        'ticket_start',
        'ticket_end',
        'ticket_price',
        'ticket_description',
        'ticket_max_per_order',
        'theme_config',
        'registration_status',
        'is_coming_soon',
        'coming_soon_mode',
        'registration_open_at',
        'coming_soon_hide_poster',
        'coming_soon_waitlist_enabled',
        'coming_soon_note',
        'vote_active',
        'vote_price',
        'vote_max_per_order',
        'vote_start',
        'vote_end',
        'surat_tugas_required',
        'kwitansi_required',
        'checkin_token',
        'checkin_pin',
        'daftar_ulang_token',
        'dp_token',
        'dp1_role',
        'panitia_token',
        'panitia_pin',
        'active_signature_id',
        'handover_tax_label',
        'handover_tax_type',
        'handover_tax_value',
        'handover_app_fee_label',
        'handover_app_fee_type',
        'handover_app_fee_value',
        'handover_first_party_name',
        'handover_notes',
        'barrack_default_capacity',
    ];

    protected $casts = [
        'theme_config' => 'array',
        'ticket_start' => 'datetime',
        'ticket_end' => 'datetime',
        'vote_start' => 'datetime',
        'vote_end' => 'datetime',
        'approved_at' => 'datetime',
        'rejected_at' => 'datetime',
        'trial_ends_at' => 'datetime',
        'registration_paid_at' => 'datetime',
        'format_share_revoked_at' => 'datetime',
        'is_verified' => 'boolean',
        'is_featured' => 'boolean',
        'is_coming_soon' => 'boolean',
        'coming_soon_hide_poster' => 'boolean',
        'coming_soon_waitlist_enabled' => 'boolean',
        'registration_open_at' => 'datetime',
        'verified_at' => 'datetime',
        'barrack_default_capacity' => 'integer',
    ];

    protected static function boot()
    {
        parent::boot();

        static::creating(function ($model) {
            if (!$model->slug && $model->nama_event) {
                $baseSlug = \Illuminate\Support\Str::slug($model->nama_event);
                $slug = $baseSlug . '-' . \Illuminate\Support\Str::random(5);

                // Retry if collision occurs
                $retryCount = 0;
                while (static::where('slug', $slug)->exists() && $retryCount < 10) {
                    $slug = $baseSlug . '-' . \Illuminate\Support\Str::random(5 + $retryCount);
                    $retryCount++;
                }

                $model->slug = $slug;
            }
        });

        static::created(function ($model) {
            // Event baru harus langsung punya definisi field pendaftaran.
            // fieldValuesForDisplay(), cetakan PDF, dan daftar placeholder
            // sertifikat membaca definisinya dari registration_fields — tanpa
            // barisnya, formulirnya tercetak kosong. Builder & portal juga
            // memanggil ensureDefaults() sebagai jaring kedua, tapi jalur
            // pendaftaran event (Public\EventnerRegister) tidak melewatinya.
            \App\Models\RegistrationField::ensureDefaults($model);

            if (($model->status ?? null) === 'pending') {
                \App\Support\InAppNotifier::notifyAdmins(
                    'Eventner Baru Menunggu Persetujuan',
                    ($model->nama_event ?: 'Event Baru') . ' — ' . ($model->diselenggarakan_oleh ?: 'Penyelenggara'),
                    route('admin.eventner.pending'),
                    'ti-calendar-plus',
                    'warning',
                    'eventner_pending',
                );
            }
        });

        static::updating(function ($model) {
            if ($model->isDirty('nama_event')) {
                $baseSlug = \Illuminate\Support\Str::slug($model->nama_event);
                $slug = $baseSlug . '-' . $model->id;

                // Although id is unique, check if somehow there's a collision
                $retryCount = 0;
                while (static::where('slug', $slug)->where('id', '!=', $model->id)->exists() && $retryCount < 10) {
                    $slug = $baseSlug . '-' . $model->id . '-' . \Illuminate\Support\Str::random(3);
                    $retryCount++;
                }

                $model->slug = $slug;
            }
        });

        static::updated(function ($model) {
            // Kolom toggle lama masih disunting langsung (pengaturan profil
            // event, data lama, seeder). Sumber kebenarannya sekarang baris
            // builder, jadi perubahan kolom itu ikut dipindahkan ke sana.
            foreach ([
                'surat_tugas_required' => 'surat_tugas',
                'kwitansi_required' => 'bukti_pendaftaran',
            ] as $kolom => $sumber) {
                if ($model->wasChanged($kolom)) {
                    \App\Models\RegistrationField::sinkronDariToggleLama($model, $sumber, (bool) $model->{$kolom});
                }
            }
        });
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function saasPlan()
    {
        return $this->belongsTo(SaasPlan::class, 'saas_plan_id');
    }

    public function registrationVoucher()
    {
        return $this->belongsTo(RegistrationVoucher::class, 'registration_voucher_id');
    }

    /**
     * Paket dianggap aktif kalau berbayar, atau sudah pernah diaktifkan admin.
     * Dipakai untuk badge status di admin, sidebar, dashboard, dan landing.
     */
    public function hasActivePlan(): bool
    {
        return $this->plan === 'paid' || $this->registration_paid_at !== null;
    }

    /**
     * Pasang paket secara manual (grant admin) — langsung aktif, tanpa QRIS.
     *
     * `plan` wajib ikut dihitung dari is_free paketnya: paket gratis tidak
     * menyimpan satu pun feature_key, jadi memasangnya sebagai 'paid' akan
     * membuat canAccessFeature() mengunci semua fitur, bukan membukanya.
     * `trial_ends_at` dinolkan supaya paket gratis langsung berlaku sebagai
     * gratis, bukan trial. `registration_paid_at` dipakai sebagai penanda
     * "diaktifkan" — nilainya dipertahankan kalau sudah pernah terisi.
     */
    public function assignPlan(SaasPlan $plan, ?string $source = null): void
    {
        $attributes = [
            'plan' => $plan->is_free ? 'free' : 'paid',
            'saas_plan_id' => $plan->id,
            'registration_paid_at' => $this->registration_paid_at ?? now(),
            'trial_ends_at' => null,
        ];

        if ($source !== null) {
            $attributes['registration_source'] = $source;
        }

        $this->update($attributes);
    }

    public function signatures()
    {
        return $this->hasMany(EventnerSignature::class);
    }

    public function activeSignature()
    {
        return $this->belongsTo(EventnerSignature::class);
    }

    public function scopeApproved($query)
    {
        return $query->where('status', 'approved');
    }

    public function scopeVerified($query)
    {
        return $query->where('is_verified', true);
    }

    public function scopeFeatured($query)
    {
        return $query->where('is_featured', true);
    }

    /**
     * Tandai atau lepas status featured di laman landing.
     * Hanya satu event yang featured pada satu waktu agar kartu unggulan
     * di landing selalu mencerminkan pilihan terakhir admin.
     */
    public function setFeatured(bool $featured): void
    {
        \Illuminate\Support\Facades\DB::transaction(function () use ($featured) {
            if ($featured) {
                static::where('is_featured', true)
                    ->where('id', '!=', $this->id)
                    ->update(['is_featured' => false]);
            }

            $this->update(['is_featured' => $featured]);
        });
    }

    public function verifiedBy()
    {
        return $this->belongsTo(User::class, 'verified_by');
    }

    public function competitionCategories()
    {
        return $this->hasMany(CompetitionCategory::class);
    }

    public function barracks()
    {
        return $this->hasMany(EventnerBarrack::class)->orderBy('sort_order')->orderBy('id');
    }

    public function competitionLayouts()
    {
        return $this->hasMany(CompetitionLayout::class);
    }

    public function competitionGroups()
    {
        return $this->hasMany(CompetitionGroup::class);
    }

    public function competitionRounds()
    {
        return $this->hasMany(CompetitionRound::class);
    }

    public function registrations()
    {
        return $this->hasMany(Registration::class);
    }

    public function waitlists()
    {
        return $this->hasMany(EventnerWaitlist::class);
    }

    /**
     * Scope event yang sedang aktif dalam mode Coming Soon.
     */
    public function scopeComingSoon($query)
    {
        return $query->where('is_coming_soon', true)
            ->where(function ($q) {
                $q->whereNull('registration_open_at')
                  ->orWhere('registration_open_at', '>', now());
            });
    }

    /**
     * Menentukan apakah event saat ini benar-benar berada pada status Coming Soon.
     * Aktif selama panitia menyalakan is_coming_soon, dan otomatis berakhir
     * jika jadwal buka pendaftaran (registration_open_at) sudah tiba.
     */
    public function isComingSoonActive(): bool
    {
        if (! (bool) ($this->attributes['is_coming_soon'] ?? $this->is_coming_soon ?? false)) {
            return false;
        }

        $openAt = $this->registration_open_at ? \Carbon\Carbon::parse($this->registration_open_at) : null;
        if ($openAt && now()->gte($openAt)) {
            return false;
        }

        return true;
    }

    public function voteTransactions()
    {
        return $this->hasMany(VoteTransaction::class);
    }

    public function assessmentScores()
    {
        return $this->hasMany(AssessmentScore::class);
    }

    public function assessmentCategories()
    {
        return $this->hasMany(AssessmentCategory::class);
    }

    public function judges()
    {
        return $this->hasMany(Judge::class);
    }

    public function tickets()
    {
        return $this->hasMany(Ticket::class);
    }

    public function deductionCategories()
    {
        return $this->hasMany(DeductionCategory::class);
    }

    public function sponsors()
    {
        return $this->hasMany(Sponsor::class);
    }

    public function venues()
    {
        return $this->hasMany(EventnerVenue::class);
    }

    /**
     * Tempat aktif berurutan. Dipakai semua view yang perlu mencetak daftar
     * tempat event (tiket, check-in, rundown).
     */
    public function activeVenues()
    {
        return $this->venues()
            ->where('is_active', true)
            ->orderBy('sort_order')
            ->orderBy('id')
            ->get();
    }

    /**
     * Apakah tiket dijual per tempat untuk event ini?
     *
     * Butuh minimal dua tempat yang benar-benar dijual. Kalau hanya satu (atau
     * nol), pemilihan tempat tidak perlu ditanyakan ke pembeli — event
     * produksi yang belum mengisi data tempat tetap berjualan seperti semula.
     */
    public function sellsTicketPerVenue(): bool
    {
        return $this->ticketVenues()->count() > 1;
    }

    /**
     * Tempat yang boleh dipilih pembeli tiket. Tempat tanpa harga dan tanpa
     * kuota dianggap belum diatur untuk tiket, jadi tidak ikut ditawarkan.
     */
    public function ticketVenues()
    {
        // Kalau relasi `venues` sudah di-eager-load, pakai itu — halaman landing
        // memanggil method ini per kartu, dan query per kartu tidak perlu.
        $venues = $this->relationLoaded('venues')
            ? $this->venues
                ->where('is_active', true)
                ->sortBy([['sort_order', 'asc'], ['id', 'asc']])
                ->values()
            : $this->activeVenues();

        return $venues
            ->filter(fn ($venue) => $venue->ticket_price !== null || $venue->ticket_kuota !== null)
            ->values();
    }

    /**
     * Apakah ada denah lapangan yang sudah diterbitkan?
     *
     * Gerbang menu Denah. Denah draf tak punya rute publik, jadi menu yang
     * tampil karena saklar pengaturan akan menuntun peserta ke 404.
     */
    public function hasPublishedLayout(): bool
    {
        return $this->competitionLayouts()->terbit()->exists();
    }

    /**
     * Apakah event ini punya harga tiket yang bisa dibayar?
     *
     * Harga bisa datang dari event (`ticket_price`) atau dari tempat
     * (`eventner_venues.ticket_price`). Memeriksa `ticket_price` saja membuat
     * halaman tiket dan menu navigasi hilang untuk event yang harganya hanya
     * diisi per tempat — jadi semua penanda "tiket dijual" harus lewat sini.
     *
     * Konvensi harga 0 disamakan dengan perilaku lama: dianggap belum diisi.
     */
    public function hasTicketPrice(): bool
    {
        if ($this->ticket_price) {
            return true;
        }

        return $this->ticketVenues()->contains(fn ($venue) => (bool) $venue->ticket_price);
    }

    /**
     * Harga tiket termurah yang bisa dibeli — untuk label "mulai dari".
     * null = tidak ada harga yang bisa ditampilkan.
     */
    public function startingTicketPrice(): ?int
    {
        $berharga = $this->ticketVenues()
            ->filter(fn ($venue) => (bool) $venue->ticket_price);

        if ($berharga->isNotEmpty()) {
            return (int) $berharga->min(fn ($venue) => (int) $venue->ticket_price);
        }

        return $this->ticket_price ? (int) $this->ticket_price : null;
    }

    public function tenants()
    {
        return $this->hasMany(Tenant::class);
    }

    public function certificateTemplates()
    {
        return $this->hasMany(CertificateTemplate::class);
    }

    public function bankAccounts()
    {
        return $this->hasMany(EventnerBankAccount::class);
    }

    public function eventRundowns()
    {
        return $this->hasMany(EventRundown::class);
    }

    public function eventSchedules()
    {
        return $this->hasMany(EventSchedule::class);
    }

    public function faqs()
    {
        return $this->hasMany(EventFaq::class);
    }

    public function galleries()
    {
        return $this->hasMany(EventGallery::class);
    }

    public function documents()
    {
        return $this->hasMany(EventDocument::class)->orderBy('sort_order');
    }

    public function rundowns()
    {
        return $this->hasMany(EventRundown::class)->orderBy('sort_order');
    }

    public function voteBoosters()
    {
        return $this->hasMany(VoteBooster::class);
    }

    public function championCategories()
    {
        return $this->hasMany(ChampionCategory::class);
    }

    /**
     * Definisi field formulir pendaftaran milik event ini (field builder).
     */
    public function registrationFields()
    {
        return $this->hasMany(RegistrationField::class)->orderBy('sort_order');
    }

    /**
     * Field pendaftaran yang aktif saja — dipakai form publik & portal.
     */
    public function activeRegistrationFields()
    {
        return $this->hasMany(RegistrationField::class)
            ->where('is_active', true)
            ->orderBy('sort_order')
            ->orderBy('id');
    }

    public function overlaySetting()
    {
        return $this->hasOne(OverlaySetting::class);
    }

    public function activeBankAccounts()
    {
        return $this->hasMany(EventnerBankAccount::class)->where('is_active', true);
    }

    /**
     * Status pendaftaran yang selalu segar — dihitung saat dibaca.
     *
     * Kolom registration_status cuma diisi ulang saat panitia menyimpan
     * profil, jadi nilainya bisa basi: deadline lewat sementara kolomnya
     * masih 'open' dan halaman publik tetap menerima pendaftar. Accessor
     * ini membuat semua pembaca (halaman publik, magic link, event detail,
     * badge profil) selalu dapat hasil hitung terkini tanpa perlu
     * sentuh file pembacanya satu per satu.
     *
     * Kolomnya tetap ditulis ke DB supaya listing admin punya nilai nyata.
     *
     * Kalau modelnya di-select sebagian tanpa kolom tanggal, nilai mentah
     * dari DB dikembalikan apa adanya — jangan menuduh 'closed' hanya
     * karena kolomnya tidak ikut di-query.
     */
    public function getRegistrationStatusAttribute($value): string
    {
        if ($this->isComingSoonActive()) {
            return 'coming_soon';
        }

        foreach (['tanggal_pendaftaran', 'tanggal', 'tanggal_akhir', 'technical_meeting'] as $kolom) {
            if (!array_key_exists($kolom, $this->attributes)) {
                return $value ?? 'open';
            }
        }

        return $this->computeRegistrationStatus();
    }

    /**
     * Hitung ulang registration_status dari tanggal — satu sumber kebenaran.
     *
     * Dipakai baik oleh halaman publik maupun pengaturan profil supaya badge
     * yang dilihat panitia persis sama dengan yang dilihat peserta.
     *
     * Deadline Pendaftaran kosong berarti panitia belum menetapkan batas
     * pendaftaran. Karena peserta biasanya diinput manual oleh panitia,
     * deadline kosong = pendaftaran publik ditutup. Panitia yang memang mau
     * membuka pendaftaran wajib mengisi deadline-nya dulu.
     */
    public function computeRegistrationStatus(): string
    {
        if ($this->isComingSoonActive()) {
            return 'coming_soon';
        }

        $tglPendaftaran = $this->parseBatasTanggal($this->tanggal_pendaftaran);

        if (!$tglPendaftaran) {
            return 'closed';
        }

        $now = now();

        if ($now->gt($tglPendaftaran)) {
            return 'closed';
        }

        // Untuk event multi-hari, batas akhir adalah tanggal_akhir; jika kosong pakai tanggal.
        $tglSelesaiEvent = $this->parseBatasTanggal($this->tanggal_akhir ?: $this->tanggal);
        if ($tglSelesaiEvent && $now->gt($tglSelesaiEvent)) {
            return 'closed';
        }

        $tm = $this->technical_meeting ? \Carbon\Carbon::parse($this->technical_meeting) : null;
        if ($tm && $now->lt($tm)) {
            return 'booking';
        }

        return 'open';
    }

    /**
     * Tanggal tanpa jam (YYYY-MM-DD) dianggap berlaku hingga akhir hari (23:59:59),
     * sehingga pendaftaran yang ditutup pada "16 Des 2026" tetap buka sepanjang tanggal 16.
     */
    private function parseBatasTanggal(mixed $nilai): ?\Carbon\Carbon
    {
        if (!$nilai) {
            return null;
        }

        if ($nilai instanceof \DateTimeInterface) {
            $carbon = \Carbon\Carbon::instance($nilai);
            return $carbon->format('H:i:s') === '00:00:00' ? $carbon->copy()->endOfDay() : $carbon;
        }

        $str = trim((string) $nilai);
        $carbon = \Carbon\Carbon::parse($str);

        return preg_match('/^\d{4}-\d{2}-\d{2}$/', $str) ? $carbon->endOfDay() : $carbon;
    }

    /**
     * Hari-H pelaksanaan event sudah dimulai/belum.
     * Hari-H = tanggal (hari pertama pelaksanaan, event multi-hari pun sama).
     */
    public function hasEventDayStarted(): bool
    {
        $start = $this->tanggal ? \Carbon\Carbon::parse($this->tanggal) : null;
        return $start !== null && now()->startOfDay()->gte($start->startOfDay());
    }

    /**
     * Batas berlakunya link/QR tablet juri — akhir hari terakhir event.
     *
     * Link juri tidak punya masa berlaku sendiri, jadi tanpa batas ini token
     * lomba yang sudah selesai tetap hidup bertahun-tahun. Yang ditutup adalah
     * kebocoran jangka panjang (QR lomba lama), bukan penyebaran token selama
     * lomba berlangsung.
     *
     * tanggal_akhir dipakai bila masuk akal, yaitu tidak lebih tua dari tanggal.
     * Kalau kosong — dan di DB ini hampir semua event belum mengisinya — batasnya
     * tanggal + 7 hari; memperlakukannya sebagai "tanpa batas" membuat fitur ini
     * tidak menutup apa pun untuk sebagian besar event.
     *
     * tanggal_akhir yang LEBIH TUA dari tanggal berarti salah isi. Mengikutinya
     * apa adanya mengunci juri di hari-H, dan panitia tak punya cara tahu
     * sebabnya dari layar juri — jadi diperlakukan sama seperti kosong.
     *
     * Akhir hari, bukan awal: lomba sering rampung lewat tengah malam, dan
     * mengunci tepat saat tanggal berganti akan memutus juri di tengah
     * penilaian terakhir.
     *
     * Null = event belum punya tanggal sama sekali. Kolomnya NOT NULL hari ini,
     * jadi cabang ini hanya jaring pengaman bagi baris yang belum tersimpan.
     */
    public function judgeAccessExpiresAt(): ?\Carbon\CarbonInterface
    {
        if (! $this->tanggal) {
            return null;
        }

        $tanggal = \Carbon\Carbon::parse($this->tanggal);
        $akhir = $this->tanggal_akhir ? \Carbon\Carbon::parse($this->tanggal_akhir) : null;

        return $akhir && $akhir->gte($tanggal)
            ? $akhir->endOfDay()
            : $tanggal->endOfDay()->addDays(6);
    }

    /**
     * Link entry nilai panitia — null selama pemilik event belum membuatnya.
     *
     * URL-nya hidup di host entry platform, jadi dibangun dari config dan bukan
     * dari host request; lihat panitia_entry_url().
     */
    public function panitiaEntryUrl(): ?string
    {
        return $this->panitia_token ? panitia_entry_url($this->panitia_token) : null;
    }

    public function getOrCreateDaftarUlangToken(): string
    {
        if (!$this->daftar_ulang_token) {
            $this->daftar_ulang_token = \Illuminate\Support\Str::random(32);
            $this->save();
        }

        return $this->daftar_ulang_token;
    }

    public function daftarUlangScanUrl(): string
    {
        $token = $this->getOrCreateDaftarUlangToken();

        if ($this->subdomain) {
            $root = parse_url(config('app.url'), PHP_URL_HOST);
            $scheme = parse_url(config('app.url'), PHP_URL_SCHEME) ?: 'http';
            return "{$scheme}://{$this->subdomain}.{$root}/daftar-ulang/scan/{$token}";
        }

        return route('daftar-ulang.scan', ['token' => $token]);
    }

    public function getOrCreateDpToken(): string
    {
        if (!$this->dp_token) {
            $this->dp_token = \Illuminate\Support\Str::random(32);
            $this->save();
        }

        return $this->dp_token;
    }

    public function dpPosUrl(string $pos = 'dp1'): string
    {
        $pos = in_array($pos, ['dp1', 'dp2'], true) ? $pos : 'dp1';
        $token = $this->getOrCreateDpToken();

        if ($this->subdomain) {
            $root = parse_url(config('app.url'), PHP_URL_HOST);
            $scheme = parse_url(config('app.url'), PHP_URL_SCHEME) ?: 'http';
            return "{$scheme}://{$this->subdomain}.{$root}/dp-pos/{$pos}/{$token}";
        }

        return route('dp.pos', ['pos' => $pos, 'token' => $token]);
    }

    /**
     * Magic link khusus MC (Pembawa Acara) untuk memantau peserta yang sudah
     * masuk DP 1 & DP 2 beserta data Danton & Pelatih secara real-time.
     */
    public function dpMcUrl(): string
    {
        $token = $this->getOrCreateDpToken();

        if ($this->subdomain) {
            $root = parse_url(config('app.url'), PHP_URL_HOST);
            $scheme = parse_url(config('app.url'), PHP_URL_SCHEME) ?: 'http';
            return "{$scheme}://{$this->subdomain}.{$root}/dp-mc/{$token}";
        }

        return route('dp.mc', ['token' => $token]);
    }

    /**
     * Peran pos DP untuk event ini ('absen' atau 'foto').
     * Default: DP 1 = Absen Siswa, DP 2 = Foto Pasukan.
     */
    public function dpPosRole(string $pos = 'dp1'): string
    {
        $dp1Role = $this->dp1_role === 'foto' ? 'foto' : 'absen';

        return $pos === 'dp1'
            ? $dp1Role
            : ($dp1Role === 'absen' ? 'foto' : 'absen');
    }

    public function dpPosLabel(string $pos = 'dp1'): string
    {
        return $this->dpPosRole($pos) === 'foto' ? 'Foto Pasukan' : 'Absen Siswa';
    }

    public function dpPosIcon(string $pos = 'dp1'): string
    {
        return $this->dpPosRole($pos) === 'foto' ? 'ti-camera' : 'ti-user-check';
    }

    public function dpPosDescription(string $pos = 'dp1'): string
    {
        return $this->dpPosRole($pos) === 'foto'
            ? 'Bagikan tautan ini kepada petugas pos dokumentasi foto pasukan.'
            : 'Bagikan tautan ini kepada petugas pos absensi wajah siswa.';
    }

    public function dpPosNumberForRole(string $role): string
    {
        return $this->dpPosRole('dp1') === $role ? 'DP 1' : 'DP 2';
    }

    public function approvedBy()
    {
        return $this->belongsTo(User::class, 'approved_by');
    }

    /**
     * Generate public URL with subdomain if set, fallback to slug route.
     */
    public function publicUrl(string $route = 'detail', array $params = []): string
    {
        if ($this->subdomain) {
            $root = parse_url(config('app.url'), PHP_URL_HOST);
            $scheme = parse_url(config('app.url'), PHP_URL_SCHEME) ?: 'http';
            $paths = [
                'detail' => '/',
                'participant' => '/peserta',
                'rundown' => '/rundown',
                'results' => '/hasil',
                'results.detail' => '/hasil',
                'vote' => '/vote',
                'ticket' => '/tiket',
                'ticket.pdf' => '/tiket',
                'register' => '/daftar',
                'drawing.spin' => '/drawing',
                'drawing.results' => '/hasil-drawing',
                'checkin.scan' => '/scan',
                'overlay' => '/overlay',
                'videotron' => '/videotron',
                'juknis' => '/juknis',
                'documents.download' => '/dokumen',
                'denah' => '/denah',
            ];
            $path = $paths[$route] ?? '/';

            // Route dengan path param (scan butuh token sebagai segmen, bukan query)
            if ($route === 'checkin.scan' && !empty($params['token'])) {
                $path .= '/' . rawurlencode($params['token']);
                unset($params['token']);
            }

            // Detail hasil per sekolah: /hasil/{registration}
            if ($route === 'results.detail' && !empty($params['registration'])) {
                $path .= '/' . rawurlencode($params['registration']);
                unset($params['registration']);
            }

            // Unduh tiket PDF: /tiket/{orderCode}/pdf
            if ($route === 'ticket.pdf' && !empty($params['orderCode'])) {
                $path .= '/' . rawurlencode($params['orderCode']) . '/pdf';
                unset($params['orderCode']);
            }

            // Unduh dokumen unggahan panitia: /dokumen/{document}
            if ($route === 'documents.download' && !empty($params['document'])) {
                $path .= '/' . rawurlencode($params['document']);
                unset($params['document']);
            }

            $nonPathParams = $params;
            $query = $nonPathParams ? '?' . http_build_query($nonPathParams) : '';

            return "{$scheme}://{$this->subdomain}.{$root}{$path}{$query}";
        }

        return route("event.{$route}", array_merge([$this->slug], $params));
    }
}
