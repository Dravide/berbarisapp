<?php

namespace Tests\Feature;

use App\Models\CompetitionCategory;
use App\Models\CompetitionFeeWave;
use App\Models\Eventner;
use App\Models\EventnerBankAccount;
use App\Models\EventnerBarrack;
use App\Models\Participant;
use App\Models\Registration;
use App\Models\RegistrationField;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\RateLimiter;
use Tests\TestCase;

class FlutterRegistrationPortalBarrackApiTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        RateLimiter::clear('api-public-register:127.0.0.1');
        config(['maily.enabled' => false]);
    }

    private function createOpenEvent(array $overrides = []): Eventner
    {
        return Eventner::factory()->create(array_merge([
            'status' => 'approved',
            'is_coming_soon' => false,
            'tanggal' => now()->addMonth()->toDateString(),
            'tanggal_pendaftaran' => now()->addWeeks(2)->toDateString(),
            'technical_meeting' => now()->subDay()->toDateString(),
        ], $overrides));
    }

    private function createSelectableCategory(Eventner $event, array $overrides = []): CompetitionCategory
    {
        $parent = CompetitionCategory::factory()->create([
            'eventner_id' => $event->id,
            'parent_id' => null,
            'name' => 'LKBB Utama',
            'sort_order' => 1,
        ]);

        return CompetitionCategory::factory()->create(array_merge([
            'eventner_id' => $event->id,
            'parent_id' => $parent->id,
            'name' => 'SMA/SMK',
            'kuota' => 10,
            'max_registrations_per_school' => 2,
            'registration_fee' => 450000,
            'sort_order' => 1,
        ], $overrides));
    }

    // ─── 1. GET /api/v1/events/{slug}/registration-form ──────────────────

    public function test_registration_form_mengembalikan_skema_lengkap_untuk_event_terbuka(): void
    {
        $event = $this->createOpenEvent();
        $cat = $this->createSelectableCategory($event, [
            'kuota' => 10,
            'max_registrations_per_school' => 2,
            'registration_fee' => 450000,
        ]);

        CompetitionFeeWave::create([
            'eventner_id' => $event->id,
            'competition_category_id' => $cat->id,
            'name' => 'Gelombang 1',
            'starts_on' => now()->subDays(2)->toDateString(),
            'ends_on' => now()->addDays(5)->toDateString(),
            'amount' => 350000,
        ]);

        EventnerBankAccount::create([
            'eventner_id' => $event->id,
            'bank_name' => 'BCA',
            'account_number' => '1234567890',
            'account_name' => 'Panitia LKBB Garuda',
            'is_active' => true,
        ]);

        // 1 aktif + 1 dibatalkan (dibatalkan tidak mengurangi kuota)
        Registration::factory()->create([
            'eventner_id' => $event->id,
            'competition_category_id' => $cat->id,
            'status_berkas' => 'booking',
        ]);
        Registration::factory()->cancelled()->create([
            'eventner_id' => $event->id,
            'competition_category_id' => $cat->id,
        ]);

        $response = $this->getJson("/api/v1/events/{$event->slug}/registration-form")
            ->assertOk()
            ->assertJsonPath('data.can_register', true)
            ->assertJsonPath('data.registration_status', 'open')
            ->assertJsonPath('data.reason', null)
            ->assertJsonPath('data.categories.0.id', $cat->id)
            ->assertJsonPath('data.categories.0.name', 'SMA/SMK')
            ->assertJsonPath('data.categories.0.full_name', 'LKBB Utama — SMA/SMK')
            ->assertJsonPath('data.categories.0.kuota', 10)
            ->assertJsonPath('data.categories.0.sisa_kuota', 9)
            ->assertJsonPath('data.categories.0.max_registrations_per_school', 2)
            ->assertJsonPath('data.categories.0.fee_saat_ini', 350000)
            ->assertJsonPath('data.categories.0.fee_waves.0.name', 'Gelombang 1')
            ->assertJsonPath('data.payment_method', 'manual_transfer')
            ->assertJsonPath('data.payment_bank.bank_name', 'BCA')
            ->assertJsonPath('data.payment_bank.account_number', '1234567890')
            ->assertJsonPath('data.payment_bank.account_name', 'Panitia LKBB Garuda');

        $customKeys = collect($response->json('data.custom_fields'))->pluck('field_key')->all();
        $this->assertContains('nama_pembina', $customKeys);
        $this->assertContains('asal_kabupaten', $customKeys);
    }

    public function test_registration_form_menandai_event_gratis_dan_status_coming_soon_atau_tutup(): void
    {
        $freeEvent = $this->createOpenEvent();
        $this->createSelectableCategory($freeEvent, ['registration_fee' => null]);

        $this->getJson("/api/v1/events/{$freeEvent->slug}/registration-form")
            ->assertOk()
            ->assertJsonPath('data.can_register', true)
            ->assertJsonPath('data.payment_method', 'free')
            ->assertJsonPath('data.payment_bank', null);

        $comingSoon = $this->createOpenEvent([
            'is_coming_soon' => true,
            'registration_open_at' => now()->addDays(5),
        ]);
        $this->createSelectableCategory($comingSoon);

        $this->getJson("/api/v1/events/{$comingSoon->slug}/registration-form")
            ->assertOk()
            ->assertJsonPath('data.can_register', false)
            ->assertJsonPath('data.registration_status', 'coming_soon');

        $closed = $this->createOpenEvent([
            'tanggal_pendaftaran' => now()->subDays(2)->toDateString(),
        ]);
        $this->createSelectableCategory($closed);

        $this->getJson("/api/v1/events/{$closed->slug}/registration-form")
            ->assertOk()
            ->assertJsonPath('data.can_register', false)
            ->assertJsonPath('data.registration_status', 'closed');
    }

    // ─── 2. POST /api/v1/events/{slug}/register ──────────────────────────

    public function test_register_berhasil_membuat_kontingen_dan_langsung_mengembalikan_token_portal(): void
    {
        $event = $this->createOpenEvent();
        $cat = $this->createSelectableCategory($event, ['registration_fee' => 500000]);

        CompetitionFeeWave::create([
            'eventner_id' => $event->id,
            'competition_category_id' => $cat->id,
            'name' => 'Early Bird',
            'starts_on' => now()->subDay()->toDateString(),
            'ends_on' => now()->addDays(7)->toDateString(),
            'amount' => 375000,
        ]);

        EventnerBankAccount::create([
            'eventner_id' => $event->id,
            'bank_name' => 'Mandiri',
            'account_number' => '9876543210',
            'account_name' => 'Bendahara Event',
            'is_active' => true,
        ]);

        RegistrationField::ensureDefaults($event);
        RegistrationField::where('eventner_id', $event->id)
            ->where('field_key', 'nama_pembina')
            ->update(['is_required' => true]);

        $res = $this->postJson("/api/v1/events/{$event->slug}/register", [
            'competition_category_id' => $cat->id,
            'nama_sekolah' => 'SMAN 3 Bandung',
            'npsn' => '20219301',
            'label_pasukan' => 'Pasukan A',
            'nama_pelatih' => 'Andi Wijaya',
            'no_hp' => '081234567890',
            'school_email' => 'sman3@example.com',
            'field_values' => [
                'nama_pembina' => 'Dra. Siti Aminah',
            ],
            'device_name' => 'Flutter Android',
        ])
            ->assertCreated()
            ->assertJsonStructure([
                'token',
                'data' => [
                    'id',
                    'nama_sekolah',
                    'npsn',
                    'label_pasukan',
                    'nama_pelatih',
                    'no_hp',
                    'school_email',
                    'total_fee',
                    'payment_status',
                    'event' => ['id', 'nama_event', 'slug'],
                    'competition_category' => ['id', 'name'],
                    'participants',
                    'payment_bank' => ['bank_name', 'account_number', 'account_name'],
                    'custom_fields',
                    'field_values',
                    'barak',
                ],
            ])
            ->assertJsonPath('data.total_fee', '375000.00')
            ->assertJsonPath('data.payment_status', 'unpaid')
            ->assertJsonPath('data.payment_bank.bank_name', 'Mandiri')
            ->assertJsonPath('data.field_values.nama_pembina', 'Dra. Siti Aminah')
            ->assertJsonPath('data.barak', null);

        $token = $res->json('token');
        $regId = $res->json('data.id');
        $reg = Registration::findOrFail($regId);

        $this->assertSame(8, strlen($reg->qr_token));
        $this->assertSame(16, strlen($reg->magic_token));
        $this->assertDatabaseHas('schools', ['npsn' => '20219301', 'nama_sekolah' => 'SMAN 3 Bandung']);

        // Token dari /register langsung bisa akses Portal Kontingen tanpa scan QR ulang
        $this->withToken($token)
            ->getJson('/api/v1/portal/registration')
            ->assertOk()
            ->assertJsonPath('data.id', $regId)
            ->assertJsonPath('data.field_values.nama_pembina', 'Dra. Siti Aminah');
    }

    public function test_register_validasi_422_dan_aturan_kuota_serta_batas_per_sekolah_409(): void
    {
        $event = $this->createOpenEvent();
        $cat = $this->createSelectableCategory($event, [
            'kuota' => 2,
            'max_registrations_per_school' => 1,
            'registration_fee' => null,
        ]);

        RegistrationField::ensureDefaults($event);
        RegistrationField::where('eventner_id', $event->id)
            ->where('field_key', 'nama_pembina')
            ->update(['is_required' => true]);

        // 422: field wajib kosong termasuk custom field wajib
        $this->postJson("/api/v1/events/{$event->slug}/register", [
            'competition_category_id' => $cat->id,
            'nama_sekolah' => 'SMAN 1',
            'nama_pelatih' => 'Pelatih 1',
            'no_hp' => '081200000001',
        ])
            ->assertStatus(422)
            ->assertJsonValidationErrors(['field_values.nama_pembina']);

        // Daftar pertama (tanpa npsn/email opsional) sukses
        $this->postJson("/api/v1/events/{$event->slug}/register", [
            'competition_category_id' => $cat->id,
            'nama_sekolah' => 'SMAN 1',
            'nama_pelatih' => 'Pelatih 1',
            'no_hp' => '081200000001',
            'field_values' => ['nama_pembina' => 'Pembina 1'],
        ])->assertCreated();

        // 409: sekolah yang sama melebihi max_registrations_per_school (1)
        $this->postJson("/api/v1/events/{$event->slug}/register", [
            'competition_category_id' => $cat->id,
            'nama_sekolah' => 'sman 1',
            'nama_pelatih' => 'Pelatih 1B',
            'no_hp' => '081200000002',
            'field_values' => ['nama_pembina' => 'Pembina 1'],
        ])->assertStatus(409);

        // Daftar sekolah kedua mengisi kuota 2/2
        $this->postJson("/api/v1/events/{$event->slug}/register", [
            'competition_category_id' => $cat->id,
            'nama_sekolah' => 'SMAN 2',
            'npsn' => '20219999',
            'nama_pelatih' => 'Pelatih 2',
            'no_hp' => '081200000003',
            'field_values' => ['nama_pembina' => 'Pembina 2'],
        ])->assertCreated();

        // 409: kuota penuh
        $this->postJson("/api/v1/events/{$event->slug}/register", [
            'competition_category_id' => $cat->id,
            'nama_sekolah' => 'SMAN 3',
            'npsn' => '20219998',
            'nama_pelatih' => 'Pelatih 3',
            'no_hp' => '081200000004',
            'field_values' => ['nama_pembina' => 'Pembina 3'],
        ])->assertStatus(409);
    }

    public function test_register_menolak_event_coming_soon_atau_tutup_dan_rate_limit_429(): void
    {
        $closedEvent = $this->createOpenEvent([
            'tanggal_pendaftaran' => now()->subDay()->toDateString(),
        ]);
        $cat = $this->createSelectableCategory($closedEvent);

        $this->postJson("/api/v1/events/{$closedEvent->slug}/register", [
            'competition_category_id' => $cat->id,
            'nama_sekolah' => 'SMAN 9',
            'nama_pelatih' => 'Pelatih',
            'no_hp' => '081234567890',
        ])->assertStatus(409);

        // Rate limit 429 + Retry-After header setelah 10 kali percobaan
        for ($i = 0; $i < 9; $i++) {
            $this->postJson("/api/v1/events/{$closedEvent->slug}/register", []);
        }

        $res429 = $this->postJson("/api/v1/events/{$closedEvent->slug}/register", []);
        $res429->assertStatus(429)
            ->assertHeader('Retry-After');
    }

    // ─── 3. POST & DELETE /api/v1/portal/participants ────────────────────

    public function test_portal_participants_tambah_hapus_kunci_dan_batas_maksimal(): void
    {
        $event = $this->createOpenEvent();
        $cat = $this->createSelectableCategory($event);

        // Atur batas maksimal anggota menjadi 2 untuk pengujian batas
        RegistrationField::ensureDefaults($event);
        $pesertaField = RegistrationField::bySource($event, 'peserta');
        $sub = $pesertaField->sub_fields;
        $sub['max_rows'] = 2;
        $pesertaField->update(['sub_fields' => $sub]);

        $reg = Registration::factory()->booking()->create([
            'eventner_id' => $event->id,
            'competition_category_id' => $cat->id,
            'is_finalized' => false,
        ]);
        $otherReg = Registration::factory()->booking()->create([
            'eventner_id' => $event->id,
            'competition_category_id' => $cat->id,
        ]);
        $otherParticipant = Participant::factory()->create(['registration_id' => $otherReg->id]);

        $token = $reg->createToken('test-device')->plainTextToken;

        // Tambah anggota 1
        $add1 = $this->withToken($token)
            ->postJson('/api/v1/portal/participants', [
                'nama' => 'Raka Pratama',
                'posisi' => 'Penjuru Kanan',
                'nisn' => '0071234567',
            ])
            ->assertCreated()
            ->assertJsonPath('data.nama', 'Raka Pratama')
            ->assertJsonPath('data.posisi', 'Penjuru Kanan')
            ->assertJsonPath('data.nisn', '0071234567');

        $p1Id = $add1->json('data.id');

        // Tambah anggota 2 (mencapai batas 2)
        $this->withToken($token)
            ->postJson('/api/v1/portal/participants', [
                'nama' => 'Dina Lestari',
                'posisi' => 'Saf 1',
            ])
            ->assertCreated();

        // Anggota ke-3 ditolak (400: melebihi batas)
        $this->withToken($token)
            ->postJson('/api/v1/portal/participants', [
                'nama' => 'Bima Sakti',
            ])
            ->assertStatus(400);

        // Tidak boleh menghapus anggota milik registrasi lain (404)
        $this->withToken($token)
            ->deleteJson("/api/v1/portal/participants/{$otherParticipant->id}")
            ->assertStatus(404);

        // Hapus anggota sendiri berhasil
        $this->withToken($token)
            ->deleteJson("/api/v1/portal/participants/{$p1Id}")
            ->assertOk();

        $this->assertDatabaseMissing('participants', ['id' => $p1Id]);

        // Kunci registrasi (is_finalized = true) -> POST & DELETE ditolak 403
        $reg->update(['is_finalized' => true, 'status_berkas' => 'confirmed']);
        $remaining = $reg->participants()->firstOrFail();

        $this->withToken($token)
            ->postJson('/api/v1/portal/participants', ['nama' => 'Anggota Baru'])
            ->assertStatus(403);

        $this->withToken($token)
            ->deleteJson("/api/v1/portal/participants/{$remaining->id}")
            ->assertStatus(403);
    }

    // ─── 4. Data Barak (Portal, QR Scan, dan Publik /barracks) ───────────

    public function test_data_barak_tampil_di_portal_qr_scan_dan_endpoint_publik_barracks(): void
    {
        $event = $this->createOpenEvent();
        $cat = $this->createSelectableCategory($event);

        $barrack = EventnerBarrack::create([
            'eventner_id' => $event->id,
            'competition_category_id' => $cat->id,
            'name' => 'Ruang Kelas X-1',
            'building' => 'Gedung A',
            'floor' => 'Lantai 1',
            'capacity_teams' => 3,
            'pic_name' => 'Kang Dani',
            'pic_phone' => '081299998888',
            'notes' => 'AC, Stop Kontak',
            'sort_order' => 1,
        ]);

        $reg = Registration::factory()->create([
            'eventner_id' => $event->id,
            'competition_category_id' => $cat->id,
            'barrack_id' => $barrack->id,
            'nama_sekolah' => 'SMAN 1 Cimahi',
            'label_pasukan' => 'A',
            'urutan_tampil' => 4,
            'status_berkas' => 'confirmed',
        ]);

        // Registrasi dibatalkan tidak ikut di daftar publik barak
        Registration::factory()->cancelled()->create([
            'eventner_id' => $event->id,
            'competition_category_id' => $cat->id,
            'barrack_id' => $barrack->id,
            'nama_sekolah' => 'SMAN Batal',
        ]);

        // 1. QR Scan mengembalikan objek barak + custom_fields
        $scan = $this->postJson('/api/v1/qr/scan', ['qr_token' => $reg->qr_token])
            ->assertOk()
            ->assertJsonPath('data.barak.id', $barrack->id)
            ->assertJsonPath('data.barak.name', 'Ruang Kelas X-1')
            ->assertJsonPath('data.barak.code', 'BRK-01')
            ->assertJsonPath('data.barak.location', 'Gedung A — Lantai 1')
            ->assertJsonPath('data.barak.capacity', 3)
            ->assertJsonPath('data.barak.notes', 'AC, Stop Kontak');

        $token = $scan->json('token');

        // 2. Portal /registration mengembalikan objek barak yang sama
        $this->withToken($token)
            ->getJson('/api/v1/portal/registration')
            ->assertOk()
            ->assertJsonPath('data.barak.id', $barrack->id)
            ->assertJsonPath('data.barak.name', 'Ruang Kelas X-1')
            ->assertJsonPath('data.barak.code', 'BRK-01');

        // 3. Endpoint publik /events/{slug}/barracks
        $this->getJson("/api/v1/events/{$event->slug}/barracks")
            ->assertOk()
            ->assertJsonCount(1, 'data')
            ->assertJsonPath('data.0.id', $barrack->id)
            ->assertJsonPath('data.0.name', 'Ruang Kelas X-1')
            ->assertJsonPath('data.0.code', 'BRK-01')
            ->assertJsonPath('data.0.location', 'Gedung A — Lantai 1')
            ->assertJsonPath('data.0.capacity', 3)
            ->assertJsonPath('data.0.occupied', 1)
            ->assertJsonPath('data.0.remaining', 2)
            ->assertJsonCount(1, 'data.0.teams')
            ->assertJsonPath('data.0.teams.0.nama_sekolah', 'SMAN 1 Cimahi')
            ->assertJsonPath('data.0.teams.0.label_pasukan', 'A')
            ->assertJsonPath('data.0.teams.0.urutan_tampil', 4);
    }
}
