<?php

namespace Tests\Feature;

use App\Models\CompetitionCategory;
use App\Models\Eventner;
use App\Models\Participant;
use App\Models\Registration;
use App\Models\RegistrationField;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class PortalGateSyncApiTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        Storage::fake('public');
    }

    private function createBookingScenario(): array
    {
        $tmFuture = now()->addDays(5)->setTime(10, 0, 0);

        $event = Eventner::factory()->create([
            'status' => 'approved',
            'is_coming_soon' => false,
            'tanggal' => now()->addMonth()->toDateString(),
            'tanggal_pendaftaran' => now()->addWeeks(2)->toDateString(),
            'technical_meeting' => $tmFuture->toDateTimeString(),
        ]);

        $parent = CompetitionCategory::factory()->create([
            'eventner_id' => $event->id,
            'parent_id' => null,
            'name' => 'LKBB Utama',
        ]);

        $cat = CompetitionCategory::factory()->create([
            'eventner_id' => $event->id,
            'parent_id' => $parent->id,
            'name' => 'SMA/SMK',
            'registration_fee' => 400000,
        ]);

        RegistrationField::ensureDefaults($event);

        $reg = Registration::factory()->booking()->create([
            'eventner_id' => $event->id,
            'competition_category_id' => $cat->id,
            'total_fee' => 400000,
            'amount_paid' => 0,
            'payment_status' => 'unpaid',
            'is_finalized' => false,
        ]);

        $token = $reg->createToken('flutter-gate-test')->plainTextToken;

        return [$event, $cat, $reg, $token, $tmFuture];
    }

    public function test_resource_mengirim_can_fill_data_can_finalize_dan_metadata_event_tm(): void
    {
        [$event, , $reg, $token, $tmFuture] = $this->createBookingScenario();

        // 1. Masa booking + belum bayar + TM belum lewat -> kedua gerbang tertutup
        $this->withToken($token)
            ->getJson('/api/v1/portal/registration')
            ->assertOk()
            ->assertJsonPath('data.can_fill_data', false)
            ->assertJsonPath('data.can_finalize', false)
            ->assertJsonPath('data.event.registration_status', 'booking')
            ->assertJsonPath('data.event.technical_meeting', $tmFuture->toIso8601String());

        // 2. DP terverifikasi -> Gerbang 1 terbuka, Gerbang 2 tetap tertutup
        $reg->update([
            'payment_status' => 'dp_paid',
            'amount_paid' => 150000,
        ]);

        $this->withToken($token)
            ->getJson('/api/v1/portal/registration')
            ->assertOk()
            ->assertJsonPath('data.can_fill_data', true)
            ->assertJsonPath('data.can_finalize', false);

        // 3. Lunas -> kedua gerbang terbuka
        $reg->update([
            'payment_status' => 'paid',
            'amount_paid' => 400000,
        ]);

        $this->withToken($token)
            ->getJson('/api/v1/portal/registration')
            ->assertOk()
            ->assertJsonPath('data.can_fill_data', true)
            ->assertJsonPath('data.can_finalize', true);

        // 4. Unpaid tapi TM sudah lewat -> kedua gerbang terbuka & status event jadi open
        $reg->update([
            'payment_status' => 'unpaid',
            'amount_paid' => 0,
        ]);
        $event->update([
            'technical_meeting' => now()->subHour()->toDateTimeString(),
        ]);

        $this->withToken($token)
            ->getJson('/api/v1/portal/registration')
            ->assertOk()
            ->assertJsonPath('data.can_fill_data', true)
            ->assertJsonPath('data.can_finalize', true)
            ->assertJsonPath('data.event.registration_status', 'open');
    }

    public function test_endpoint_tulis_dan_upload_non_pembayaran_ditolak_403_saat_belum_formulir_terbuka_namun_bukti_bayar_diizinkan(): void
    {
        [$event, , $reg, $token] = $this->createBookingScenario();
        $existingMember = Participant::factory()->create(['registration_id' => $reg->id]);
        $fileField = RegistrationField::bySource($event, 'surat_tugas');

        // Semua aksi tulis & upload non-pembayaran ditolak 403
        $this->withToken($token)
            ->putJson('/api/v1/portal/registration', ['nama_pelatih' => 'Pelatih Baru'])
            ->assertStatus(403)
            ->assertJsonPath('can_fill_data', false);

        $this->withToken($token)
            ->postJson('/api/v1/portal/participants', ['nama' => 'Anggota Baru'])
            ->assertStatus(403)
            ->assertJsonPath('can_fill_data', false);

        $this->withToken($token)
            ->putJson("/api/v1/portal/participants/{$existingMember->id}", ['nama' => 'Ubah Nama'])
            ->assertStatus(403);

        $this->withToken($token)
            ->deleteJson("/api/v1/portal/participants/{$existingMember->id}")
            ->assertStatus(403);

        $this->withToken($token)
            ->postJson('/api/v1/portal/upload/logo', [
                'file' => UploadedFile::fake()->image('logo.png'),
            ])
            ->assertStatus(403);

        $this->withToken($token)
            ->postJson('/api/v1/portal/upload/surat-tugas', [
                'file' => UploadedFile::fake()->create('surat.pdf', 100, 'application/pdf'),
            ])
            ->assertStatus(403);

        $this->withToken($token)
            ->postJson('/api/v1/portal/upload/pelatih-foto', [
                'file' => UploadedFile::fake()->image('pelatih.jpg'),
            ])
            ->assertStatus(403);

        $this->withToken($token)
            ->postJson('/api/v1/portal/upload/danton-foto', [
                'file' => UploadedFile::fake()->image('danton.jpg'),
            ])
            ->assertStatus(403);

        $this->withToken($token)
            ->postJson('/api/v1/portal/upload/participant-photo', [
                'participant_id' => $existingMember->id,
                'file' => UploadedFile::fake()->image('anggota.jpg'),
            ])
            ->assertStatus(403);

        $this->withToken($token)
            ->postJson('/api/v1/portal/upload/field', [
                'field_id' => $fileField->id,
                'file' => UploadedFile::fake()->create('tugas.pdf', 100, 'application/pdf'),
            ])
            ->assertStatus(403);

        // Upload bukti pembayaran HARUS tetap diizinkan (200 OK) saat booking
        $this->withToken($token)
            ->postJson('/api/v1/portal/upload/payment-proof', [
                'file' => UploadedFile::fake()->image('bukti-bayar.jpg'),
            ])
            ->assertOk();

        $this->assertNotNull($reg->fresh()->payment_proof);
    }

    public function test_endpoint_tulis_dan_upload_terbuka_kembali_setelah_dp_lunas_atau_tm_lewat(): void
    {
        [$event, , $reg, $token] = $this->createBookingScenario();

        // A. Setelah DP terverifikasi -> pengisian & upload terbuka, tetapi finalisasi masih ditolak 400
        $reg->update([
            'payment_status' => 'dp_paid',
            'amount_paid' => 150000,
        ]);

        $this->withToken($token)
            ->putJson('/api/v1/portal/registration', ['nama_pelatih' => 'Pelatih DP'])
            ->assertOk()
            ->assertJsonPath('data.nama_pelatih', 'Pelatih DP');

        $added = $this->withToken($token)
            ->postJson('/api/v1/portal/participants', ['nama' => 'Anggota DP', 'posisi' => 'Saf 1'])
            ->assertCreated();

        $this->withToken($token)
            ->postJson('/api/v1/portal/upload/logo', [
                'file' => UploadedFile::fake()->image('logo.png'),
            ])
            ->assertOk();

        // Finalisasi masih ditahan saat baru DP dan TM belum lewat
        $this->withToken($token)
            ->postJson('/api/v1/portal/confirm')
            ->assertStatus(400);

        // B. Kembalikan ke unpaid, lalu majukan waktu melewati TM -> semua terbuka termasuk finalisasi
        $reg->update([
            'payment_status' => 'unpaid',
            'amount_paid' => 0,
        ]);
        $event->update([
            'technical_meeting' => now()->subMinute()->toDateTimeString(),
        ]);

        $this->withToken($token)
            ->putJson('/api/v1/portal/registration', ['nama_pelatih' => 'Pelatih Pasca TM'])
            ->assertOk();

        $this->withToken($token)
            ->deleteJson('/api/v1/portal/participants/' . $added->json('data.id'))
            ->assertOk();

        $this->withToken($token)
            ->postJson('/api/v1/portal/confirm')
            ->assertOk();
    }
}
