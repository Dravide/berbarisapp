<?php

namespace Tests\Feature;

use App\Models\CompetitionCategory;
use App\Models\Eventner;
use App\Models\EventnerBankAccount;
use App\Models\EventnerBarrack;
use App\Models\Registration;
use App\Models\RegistrationField;
use App\Support\DeferredDeepLink;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Str;
use Tests\TestCase;

class AndroidAppLinksAndMagicLoginTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        config([
            'app.url' => 'http://berbaris.test',
            'app.android_app_package' => 'com.berbaris.app',
            'app.android_app_sha256_fingerprints' => [
                'AA:BB:CC:DD:EE:FF:00:11:22:33:44:55:66:77:88:99:AA:BB:CC:DD:EE:FF:00:11:22:33:44:55:66:77:88:99',
                '11:22:33:44:55:66:77:88:99:AA:BB:CC:DD:EE:FF:00:11:22:33:44:55:66:77:88:99:AA:BB:CC:DD:EE:FF:00',
            ],
        ]);
    }

    private function createEventAndCategory(): array
    {
        $event = Eventner::factory()->create([
            'status' => 'approved',
            'is_coming_soon' => false,
            'tanggal' => now()->addMonth()->toDateString(),
            'tanggal_pendaftaran' => now()->addWeeks(2)->toDateString(),
            'technical_meeting' => now()->subDay()->toDateString(),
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
            'kuota' => 20,
            'max_registrations_per_school' => 3,
            'registration_fee' => 350000,
        ]);

        EventnerBankAccount::create([
            'eventner_id' => $event->id,
            'bank_name' => 'BCA',
            'account_number' => '1122334455',
            'account_name' => 'Panitia Event',
            'is_active' => true,
        ]);

        return [$event, $cat];
    }

    // ─── 1. GET /.well-known/assetlinks.json ─────────────────────────────

    public function test_assetlinks_disajikan_di_domain_utama_dan_wildcard_subdomain(): void
    {
        $expected = [
            [
                'relation' => ['delegate_permission/common.handle_all_urls'],
                'target' => [
                    'namespace' => 'android_app',
                    'package_name' => 'com.berbaris.app',
                    'sha256_cert_fingerprints' => [
                        'AA:BB:CC:DD:EE:FF:00:11:22:33:44:55:66:77:88:99:AA:BB:CC:DD:EE:FF:00:11:22:33:44:55:66:77:88:99',
                        '11:22:33:44:55:66:77:88:99:AA:BB:CC:DD:EE:FF:00:11:22:33:44:55:66:77:88:99:AA:BB:CC:DD:EE:FF:00',
                    ],
                ],
            ],
        ];

        $this->get('http://berbaris.test/.well-known/assetlinks.json')
            ->assertOk()
            ->assertHeader('Content-Type', 'application/json')
            ->assertExactJson($expected);

        // Subdomain wildcard harus tetap 200 JSON tanpa redirect & tanpa tenant 404
        $this->get('http://kejurda2026.berbaris.test/.well-known/assetlinks.json')
            ->assertOk()
            ->assertHeader('Content-Type', 'application/json')
            ->assertExactJson($expected);
    }

    // ─── 2. POST /api/v1/portal/magic-login ──────────────────────────────

    public function test_magic_login_satu_pasukan_dan_multi_pasukan_dengan_segmen_pasukan_serta_multi_device(): void
    {
        [$event, $cat] = $this->createEventAndCategory();
        $barrack = EventnerBarrack::create([
            'eventner_id' => $event->id,
            'competition_category_id' => $cat->id,
            'name' => 'Barak Merpati',
            'building' => 'Gedung B',
            'floor' => 'Lantai 2',
            'capacity_teams' => 3,
            'sort_order' => 2,
        ]);

        $sharedToken = Str::random(16);

        $regA = Registration::factory()->booking()->create([
            'eventner_id' => $event->id,
            'competition_category_id' => $cat->id,
            'barrack_id' => $barrack->id,
            'nama_sekolah' => 'SMAN 3 Bandung',
            'npsn' => '20219303',
            'label_pasukan' => 'A',
            'magic_token' => $sharedToken,
            'total_fee' => 350000,
            'payment_status' => 'unpaid',
        ]);

        $regB = Registration::factory()->booking()->create([
            'eventner_id' => $event->id,
            'competition_category_id' => $cat->id,
            'nama_sekolah' => 'SMAN 3 Bandung',
            'npsn' => '20219303',
            'label_pasukan' => 'B',
            'magic_token' => $sharedToken,
            'total_fee' => 350000,
            'payment_status' => 'paid',
        ]);

        // Login tanpa segmen pasukan -> jatuh ke anchor (Pasukan A) + siblings lengkap
        $resA = $this->postJson('/api/v1/portal/magic-login', [
            'magic_token' => $sharedToken,
            'device_name' => 'Samsung Pelatih',
        ])
            ->assertOk()
            ->assertJsonStructure([
                'token',
                'data' => [
                    'id', 'nama_sekolah', 'display_name', 'barak', 'custom_fields',
                    'payment_bank', 'participants', 'event', 'competition_category',
                ],
                'siblings' => [[
                    'registration_id', 'pasukan_key', 'display_name',
                    'category_name', 'status_berkas', 'payment_status', 'is_current',
                ]],
            ])
            ->assertJsonPath('data.id', $regA->id)
            ->assertJsonPath('data.barak.name', 'Barak Merpati')
            ->assertJsonPath('data.barak.code', 'BRK-02')
            ->assertJsonCount(2, 'siblings')
            ->assertJsonPath('siblings.0.registration_id', $regA->id)
            ->assertJsonPath('siblings.0.pasukan_key', 'A')
            ->assertJsonPath('siblings.0.is_current', true)
            ->assertJsonPath('siblings.1.registration_id', $regB->id)
            ->assertJsonPath('siblings.1.pasukan_key', 'B')
            ->assertJsonPath('siblings.1.is_current', false);

        $tokenPelatih = $resA->json('token');

        // Multi-device: Pembina login dengan device_name berbeda tidak mencabut token Pelatih
        $resPembina = $this->postJson('/api/v1/portal/magic-login', [
            'magic_token' => $sharedToken,
            'device_name' => 'Xiaomi Pembina',
        ])->assertOk();

        $tokenPembina = $resPembina->json('token');
        $this->assertNotSame($tokenPelatih, $tokenPembina);

        $this->withToken($tokenPelatih)->getJson('/api/v1/portal/registration')->assertOk()->assertJsonPath('data.id', $regA->id);
        $this->withToken($tokenPembina)->getJson('/api/v1/portal/registration')->assertOk()->assertJsonPath('data.id', $regA->id);

        // Login dengan segmen pasukan "B" -> memilih Pasukan B
        $this->postJson('/api/v1/portal/magic-login', [
            'magic_token' => $sharedToken,
            'pasukan' => 'B',
            'device_name' => 'HP Danton B',
        ])
            ->assertOk()
            ->assertJsonPath('data.id', $regB->id)
            ->assertJsonPath('siblings.0.is_current', false)
            ->assertJsonPath('siblings.1.is_current', true);
    }

    public function test_magic_login_menolak_token_tidak_valid_dibatalkan_dan_rate_limit_429(): void
    {
        [$event, $cat] = $this->createEventAndCategory();
        $cancelledToken = Str::random(16);

        Registration::factory()->cancelled()->create([
            'eventner_id' => $event->id,
            'competition_category_id' => $cat->id,
            'magic_token' => $cancelledToken,
        ]);

        // Token tidak ada -> 404
        $this->postJson('/api/v1/portal/magic-login', [
            'magic_token' => Str::random(16),
        ])->assertStatus(404);

        // Registrasi dibatalkan -> 404
        $this->postJson('/api/v1/portal/magic-login', [
            'magic_token' => $cancelledToken,
        ])->assertStatus(404);

        // Habiskan kuota throttle:10,1 (sudah 2 request di atas -> kirim 8 lagi lalu ke-11 harus 429)
        for ($i = 0; $i < 8; $i++) {
            $this->postJson('/api/v1/portal/magic-login', [
                'magic_token' => Str::random(16),
            ]);
        }

        $this->postJson('/api/v1/portal/magic-login', [
            'magic_token' => Str::random(16),
        ])
            ->assertStatus(429)
            ->assertHeader('Retry-After');
    }

    // ─── 3. Deferred Deep Linking (Web Banner + POST /portal/deferred-login) ─

    public function test_deferred_deep_link_banner_web_dan_deferred_login_sekali_pakai_serta_kedaluwarsa(): void
    {
        [$event, $cat] = $this->createEventAndCategory();
        $token = Str::random(16);

        $reg = Registration::factory()->booking()->create([
            'eventner_id' => $event->id,
            'competition_category_id' => $cat->id,
            'nama_sekolah' => 'SMAN 7 Bekasi',
            'npsn' => '20229988',
            'label_pasukan' => 'Garuda',
            'magic_token' => $token,
        ]);

        // Halaman web /reg/{magic_token} merender tautan Play Store dengan dl_code dan TIDAK membocorkan magic_token di URL Play Store
        $html = $this->get("/reg/{$token}")
            ->assertOk()
            ->assertSee('Buka di Aplikasi Berbaris', false)
            ->getContent();

        $this->assertMatchesRegularExpression(
            '#https://play\.google\.com/store/apps/details\?id=com\.berbaris\.app&amp;referrer=dl_code%3D([A-Za-z0-9]+)#',
            $html
        );
        preg_match(
            '#https://play\.google\.com/store/apps/details\?id=com\.berbaris\.app&amp;referrer=dl_code%3D([A-Za-z0-9]+)#',
            $html,
            $matches
        );
        $dlCode = $matches[1];
        $this->assertNotSame($token, $dlCode);
        $this->assertStringNotContainsString($token, $matches[0]);

        // Tukar kode sekali pakai -> 200 OK identik dengan magic-login
        $deferredRes = $this->postJson('/api/v1/portal/deferred-login', [
            'code' => $dlCode,
            'device_name' => 'Android Baru',
        ])
            ->assertOk()
            ->assertJsonPath('data.id', $reg->id)
            ->assertJsonPath('siblings.0.registration_id', $reg->id)
            ->assertJsonPath('siblings.0.is_current', true);

        $this->withToken($deferredRes->json('token'))
            ->getJson('/api/v1/portal/registration')
            ->assertOk()
            ->assertJsonPath('data.id', $reg->id);

        // Dipakai ulang -> gagal 410 Gone
        $this->postJson('/api/v1/portal/deferred-login', [
            'code' => $dlCode,
        ])->assertStatus(410);

        // Kode kedaluwarsa setelah >30 menit -> gagal 410 Gone
        $expiringCode = DeferredDeepLink::issue($token, 'Garuda');
        $this->travel(DeferredDeepLink::TTL_MINUTES + 1)->minutes();

        $this->postJson('/api/v1/portal/deferred-login', [
            'code' => $expiringCode,
        ])->assertStatus(410);
    }

    // ─── 4. PUT /api/v1/portal/registration ──────────────────────────────

    public function test_put_portal_registration_simpan_no_hp_field_values_dan_terbuka_kembali_saat_ditolak(): void
    {
        [$event, $cat] = $this->createEventAndCategory();
        RegistrationField::ensureDefaults($event);

        $reg = Registration::factory()->booking()->create([
            'eventner_id' => $event->id,
            'competition_category_id' => $cat->id,
            'nama_pelatih' => 'Pelatih Lama',
            'no_hp' => '081100000001',
            'is_finalized' => false,
        ]);

        $token = $reg->createToken('flutter-test')->plainTextToken;

        // Simpan no_hp, nama_danton, danton_nisn, dan custom field_values
        $this->withToken($token)
            ->putJson('/api/v1/portal/registration', [
                'nama_pelatih' => 'Pelatih Baru',
                'no_hp' => '081299887766',
                'nama_danton' => 'Bagas Prakoso',
                'danton_nisn' => '0081234567',
                'field_values' => [
                    'nama_pembina' => 'Drs. Hendra',
                    'asal_kabupaten' => 'Kota Bandung',
                ],
            ])
            ->assertOk()
            ->assertJsonPath('data.nama_pelatih', 'Pelatih Baru')
            ->assertJsonPath('data.no_hp', '081299887766')
            ->assertJsonPath('data.danton_nama', 'Bagas Prakoso')
            ->assertJsonPath('data.danton_nisn', '0081234567')
            ->assertJsonPath('data.field_values.nama_pembina', 'Drs. Hendra')
            ->assertJsonPath('data.field_values.asal_kabupaten', 'Kota Bandung');

        // Kunci registrasi (is_finalized = true, status confirmed) -> ditolak 403
        $reg->update(['is_finalized' => true, 'status_berkas' => 'confirmed']);

        $this->withToken($token)
            ->putJson('/api/v1/portal/registration', [
                'no_hp' => '081200000099',
            ])
            ->assertStatus(403);

        // Panitia menolak berkas (status_berkas = 'Ditolak' walau is_finalized masih true) -> terbuka kembali untuk revisi
        $reg->update(['status_berkas' => 'Ditolak']);

        $this->withToken($token)
            ->putJson('/api/v1/portal/registration', [
                'no_hp' => '081200000099',
                'field_values' => [
                    'nama_pembina' => 'Drs. Hendra (Revisi)',
                ],
            ])
            ->assertOk()
            ->assertJsonPath('data.no_hp', '081200000099')
            ->assertJsonPath('data.field_values.nama_pembina', 'Drs. Hendra (Revisi)');

        // Terverifikasi -> terkunci permanen (403)
        $reg->update(['status_berkas' => 'Terverifikasi']);

        $this->withToken($token)
            ->putJson('/api/v1/portal/registration', [
                'no_hp' => '081200000000',
            ])
            ->assertStatus(403);
    }
}
