<?php

namespace Tests\Feature;

use App\Livewire\Admin\Dashboard as AdminDashboard;
use App\Livewire\Admin\HealthMonitor;
use App\Livewire\Eventner\CommandCenter\Index as CommandCenterIndex;
use App\Livewire\Eventner\Dashboard as EventnerDashboard;
use App\Livewire\Eventner\Readiness\Index as ReadinessIndex;
use App\Models\AssessmentCategory;
use App\Models\AssessmentCriteria;
use App\Models\AssessmentScore;
use App\Models\AssessmentSubCategory;
use App\Models\CertificateTemplate;
use App\Models\ChampionCategory;
use App\Models\CompetitionCategory;
use App\Models\CompetitionGroup;
use App\Models\EventDocument;
use App\Models\Eventner;
use App\Models\EventnerBankAccount;
use App\Models\EventnerSignature;
use App\Models\EventRundown;
use App\Models\Judge;
use App\Models\Registration;
use App\Models\User;
use App\Services\EventCommandCenterService;
use App\Services\EventReadinessService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Livewire\Livewire;
use Tests\TestCase;

class OperationalControlSuiteTest extends TestCase
{
    use RefreshDatabase;

    public function test_event_readiness_menghitung_skor_blocker_dan_filter_tahap(): void
    {
        $owner = User::factory()->eventner()->create(['is_active' => true]);
        $eventner = Eventner::factory()->create([
            'user_id' => $owner->id,
            'nama_event' => 'LKBB Kesiapan Test',
            'diselenggarakan_oleh' => 'Paskibra Nusantara',
            'lokasi' => 'Bandung',
            'tanggal' => now()->addDays(5)->toDateString(),
            'plan' => 'paid',
            'subdomain' => null,
            'ticket_active' => false,
            'vote_active' => false,
        ]);

        // Buat kategori berbayar tanpa rekening bank dan tanpa rubrik/juri
        $parent = CompetitionCategory::create([
            'eventner_id' => $eventner->id,
            'name' => 'LKBB',
        ]);
        CompetitionCategory::create([
            'eventner_id' => $eventner->id,
            'parent_id' => $parent->id,
            'name' => 'SMA/SMK',
            'kuota' => 30,
            'registration_fee' => 350000,
        ]);

        $report = app(EventReadinessService::class)->evaluate($eventner);

        $this->assertSame('kritis', $report['status']);
        $blockerKeys = collect($report['blockers'])->pluck('key')->all();
        $this->assertContains('rekening_bank', $blockerKeys);
        $this->assertContains('format_nilai', $blockerKeys);
        $this->assertContains('penugasan_juri', $blockerKeys);

        // Modul tiket & voting yang nonaktif harus berstatus 'na'
        $tambahan = collect($report['stages'])->firstWhere('key', 'tambahan');
        $tiketItem = collect($tambahan['items'])->firstWhere('key', 'modul_tiket');
        $this->assertSame('na', $tiketItem['status']);

        Livewire::actingAs($owner)
            ->test(ReadinessIndex::class)
            ->assertSee('Pemeriksaan Kesiapan Event')
            ->assertSee('LKBB Kesiapan Test')
            ->assertSee('Format penilaian dan kriteria skor')
            ->call('setFilter', 'critical')
            ->assertSet('activeFilter', 'critical')
            ->assertSee('Rekening penerimaan biaya pendaftaran');

        // Dashboard eventner menampilkan jumlah blocker kritis dan tautan ke halaman detail
        Livewire::actingAs($owner)
            ->test(EventnerDashboard::class)
            ->assertSet('readinessBlockersCount', count($report['blockers']))
            ->assertSee('Detail Kesiapan')
            ->assertSee('Pusat Kendali Hari H');
    }

    public function test_event_readiness_mencapai_status_siap_saat_seluruh_kebutuhan_lengkap(): void
    {
        $owner = User::factory()->eventner()->create(['is_active' => true]);
        $eventner = Eventner::factory()->create([
            'user_id' => $owner->id,
            'nama_event' => 'LKBB Siap Tempur',
            'diselenggarakan_oleh' => 'Paskibra Jaya',
            'lokasi' => 'Bogor',
            'tanggal' => now()->addDays(3)->toDateString(),
            'tanggal_pendaftaran' => now()->addDays(1)->toDateString(),
            'technical_meeting' => now()->addDays(2),
            'logo_event' => 'logos/sample.png',
            'poster' => 'posters/sample.png',
            'daftar_ulang_token' => 'token-daftar-ulang-123',
            'plan' => 'paid',
            'subdomain' => null,
            'ticket_active' => false,
            'vote_active' => false,
        ]);

        $parent = CompetitionCategory::create([
            'eventner_id' => $eventner->id,
            'name' => 'LKBB',
        ]);
        $child = CompetitionCategory::create([
            'eventner_id' => $eventner->id,
            'parent_id' => $parent->id,
            'name' => 'SMP',
            'kuota' => 25,
            'registration_fee' => 250000,
        ]);

        EventnerBankAccount::create([
            'eventner_id' => $eventner->id,
            'bank_name' => 'BCA',
            'account_number' => '1234567890',
            'account_name' => 'Panitia LKBB',
            'is_active' => true,
        ]);

        EventDocument::create([
            'eventner_id' => $eventner->id,
            'title' => 'Juknis Resmi',
            'file' => 'docs/juknis.pdf',
            'original_name' => 'juknis.pdf',
            'file_size' => 1024,
            'sort_order' => 1,
        ]);

        $rubric = AssessmentCategory::create([
            'eventner_id' => $eventner->id,
            'competition_category_id' => $child->id,
            'name' => 'PBB',
            'sort_order' => 1,
        ]);
        $sub = AssessmentSubCategory::create([
            'assessment_category_id' => $rubric->id,
            'name' => 'Sikap Sempurna',
            'sort_order' => 1,
        ]);
        AssessmentCriteria::create([
            'assessment_sub_category_id' => $sub->id,
            'name' => 'Kerapian',
            'score_options' => [80, 85, 90],
            'weight' => 1,
            'sort_order' => 1,
        ]);

        $judge = Judge::create([
            'eventner_id' => $eventner->id,
            'name' => 'Juri PBB 1',
        ]);
        CompetitionGroup::syncJudges($child->id, CompetitionGroup::SCOPE_LEVEL, null, [$judge->id]);

        ChampionCategory::create([
            'eventner_id' => $eventner->id,
            'name' => 'Juara Utama',
            'quantity' => 3,
            'is_public' => true,
        ]);

        EventRundown::create([
            'eventner_id' => $eventner->id,
            'title' => 'Pembukaan',
            'start_time' => '08:00',
            'end_time' => '08:30',
            'sort_order' => 1,
        ]);

        CertificateTemplate::create([
            'eventner_id' => $eventner->id,
            'name' => 'Template Juara',
            'file_path' => 'certs/bg.png',
        ]);

        EventnerSignature::create([
            'eventner_id' => $eventner->id,
            'name' => 'Ketua Pelaksana',
            'image' => 'sigs/ttd.png',
        ]);

        $report = app(EventReadinessService::class)->evaluate($eventner);

        $this->assertSame('siap', $report['status']);
        $this->assertGreaterThanOrEqual(90, $report['score']);
        $this->assertCount(0, $report['blockers']);

        // Pastikan rute penuh (layout + sidebar) merespons 200 OK
        $this->actingAs($owner)
            ->get(route('eventner.readiness.index'))
            ->assertOk()
            ->assertSee('Pemeriksaan Kesiapan Event');
    }

    public function test_pusat_kendali_hari_h_memantau_alur_peringatan_dan_aksi_cepat(): void
    {
        $owner = User::factory()->eventner()->create(['is_active' => true]);
        $otherOwner = User::factory()->eventner()->create(['is_active' => true]);

        $eventner = Eventner::factory()->create([
            'user_id' => $owner->id,
            'nama_event' => 'LKBB Command Center',
            'tanggal' => now()->toDateString(),
            'dp1_role' => 'absen',
            'plan' => 'paid',
            'subdomain' => null,
        ]);

        $otherEvent = Eventner::factory()->create([
            'user_id' => $otherOwner->id,
            'nama_event' => 'LKBB Lain',
            'subdomain' => null,
        ]);

        $parent = CompetitionCategory::create([
            'eventner_id' => $eventner->id,
            'name' => 'LKBB',
        ]);
        $child = CompetitionCategory::create([
            'eventner_id' => $eventner->id,
            'parent_id' => $parent->id,
            'name' => 'SMA',
        ]);

        $rubric = AssessmentCategory::create([
            'eventner_id' => $eventner->id,
            'competition_category_id' => $child->id,
            'name' => 'PBB',
            'sort_order' => 1,
        ]);
        $sub = AssessmentSubCategory::create([
            'assessment_category_id' => $rubric->id,
            'name' => 'Gerakan Dasar',
            'sort_order' => 1,
        ]);
        $criteria = AssessmentCriteria::create([
            'assessment_sub_category_id' => $sub->id,
            'name' => 'Langkah Tegap',
            'score_options' => [80, 90],
            'weight' => 1,
            'sort_order' => 1,
        ]);

        $judge1 = Judge::create(['eventner_id' => $eventner->id, 'name' => 'Juri Alpha']);
        $judge2 = Judge::create(['eventner_id' => $eventner->id, 'name' => 'Juri Beta']);
        CompetitionGroup::syncJudges($child->id, CompetitionGroup::SCOPE_LEVEL, null, [$judge1->id, $judge2->id]);

        // Pasukan #1 sudah selesai dinilai semua juri
        $reg1 = Registration::create([
            'eventner_id' => $eventner->id,
            'competition_category_id' => $child->id,
            'nama_sekolah' => 'SMAN 1 Juara',
            'npsn' => '10000001',
            'nama_pelatih' => 'Pelatih 1',
            'no_hp' => '0811111111',
            'status_berkas' => 'Terverifikasi',
            'urutan_tampil' => 1,
            'daftar_ulang_at' => now()->subHour(),
            'dp2_at' => now()->subMinutes(40),
            'dp1_at' => now()->subMinutes(30),
        ]);
        AssessmentScore::create([
            'eventner_id' => $eventner->id,
            'judge_id' => $judge1->id,
            'registration_id' => $reg1->id,
            'assessment_criteria_id' => $criteria->id,
            'score' => 90,
            'is_finalized' => true,
        ]);
        AssessmentScore::create([
            'eventner_id' => $eventner->id,
            'judge_id' => $judge2->id,
            'registration_id' => $reg1->id,
            'assessment_criteria_id' => $criteria->id,
            'score' => 85,
            'is_finalized' => true,
        ]);

        // Pasukan #2 penilaian baru 1 dari 2 juri (nilai belum lengkap)
        $reg2 = Registration::create([
            'eventner_id' => $eventner->id,
            'competition_category_id' => $child->id,
            'nama_sekolah' => 'SMAN 2 Parsial',
            'npsn' => '10000002',
            'nama_pelatih' => 'Pelatih 2',
            'no_hp' => '0822222222',
            'status_berkas' => 'Terverifikasi',
            'urutan_tampil' => 2,
            'daftar_ulang_at' => now()->subMinutes(45),
            'dp2_at' => now()->subMinutes(20),
            'dp1_at' => now()->subMinutes(10),
        ]);
        AssessmentScore::create([
            'eventner_id' => $eventner->id,
            'judge_id' => $judge1->id,
            'registration_id' => $reg2->id,
            'assessment_criteria_id' => $criteria->id,
            'score' => 88,
            'is_finalized' => true,
        ]);

        // Pasukan #3 belum daftar ulang padahal #2 sudah tampil/dinilai
        $reg3 = Registration::create([
            'eventner_id' => $eventner->id,
            'competition_category_id' => $child->id,
            'nama_sekolah' => 'SMAN 3 Telat',
            'npsn' => '10000003',
            'nama_pelatih' => 'Pelatih 3',
            'no_hp' => '0833333333',
            'status_berkas' => 'Terverifikasi',
            'urutan_tampil' => 3,
        ]);

        $otherParent = CompetitionCategory::create([
            'eventner_id' => $otherEvent->id,
            'name' => 'LKBB',
        ]);
        $otherCat = CompetitionCategory::create([
            'eventner_id' => $otherEvent->id,
            'parent_id' => $otherParent->id,
            'name' => 'SMA',
        ]);

        $otherReg = Registration::create([
            'eventner_id' => $otherEvent->id,
            'competition_category_id' => $otherCat->id,
            'nama_sekolah' => 'Sekolah Lain',
            'npsn' => '99999999',
            'nama_pelatih' => 'Pelatih Lain',
            'no_hp' => '0899999999',
            'status_berkas' => 'Terverifikasi',
        ]);

        $snapshot = app(EventCommandCenterService::class)->snapshot($eventner);

        $this->assertSame(3, $snapshot['pipeline']['total']);
        $this->assertSame(2, $snapshot['pipeline']['daftar_ulang']);
        $this->assertSame(1, $snapshot['pipeline']['belum_hadir']);
        $this->assertSame(1, $snapshot['pipeline']['scoring_partial']);
        $this->assertSame(1, $snapshot['pipeline']['selesai']);

        $alertTitles = collect($snapshot['alerts'])->pluck('title')->implode(' | ');
        $this->assertStringContainsString('SMAN 3 Telat', $alertTitles);
        $this->assertStringContainsString('SMAN 2 Parsial', $alertTitles);

        // Livewire page: toggle daftar ulang & pause auto-refresh
        Livewire::actingAs($owner)
            ->test(CommandCenterIndex::class)
            ->assertSee('Pusat Kendali Hari H')
            ->assertSee('SMAN 3 Telat')
            ->assertSee('Juri Beta')
            ->call('toggleAutoRefresh')
            ->assertSet('autoRefresh', false)
            ->call('toggleDaftarUlang', $reg3->id);

        $this->assertNotNull($reg3->fresh()->daftar_ulang_at);

        $this->actingAs($owner)
            ->get(route('eventner.command-center.index'))
            ->assertOk()
            ->assertSee('Pusat Kendali Hari H');

        // Pastikan tidak bisa mengubah peserta event lain (ditolak 404)
        Livewire::actingAs($owner)
            ->test(CommandCenterIndex::class)
            ->call('toggleDaftarUlang', $otherReg->id)
            ->assertStatus(404);

        $this->assertNull($otherReg->fresh()->daftar_ulang_at);
    }

    public function test_admin_radar_kesehatan_memprioritaskan_event_kritis_dan_mengirim_pengingat(): void
    {
        $admin = User::factory()->admin()->create(['is_active' => true]);
        $ownerKritis = User::factory()->eventner()->create(['is_active' => true]);

        $eventKritis = Eventner::factory()->create([
            'user_id' => $ownerKritis->id,
            'nama_event' => 'LKBB Kritis H-2',
            'diselenggarakan_oleh' => 'Panitia Kritis',
            'lokasi' => 'Bekasi',
            'status' => 'approved',
            'tanggal' => now()->addDays(2)->toDateString(),
            'plan' => 'paid',
            'subdomain' => null,
        ]);

        // Eventner tidak boleh mengakses halaman Admin Health Monitor
        $this->actingAs($ownerKritis)
            ->get(route('admin.health-monitor'))
            ->assertForbidden();

        // Admin membuka rute penuh Radar Kesehatan (200 OK)
        $this->actingAs($admin)
            ->get(route('admin.health-monitor'))
            ->assertOk()
            ->assertSee('Radar Kesehatan Event');

        // Admin membuka Radar Kesehatan, membuka rincian, lalu mengirim pengingat in-app
        Livewire::actingAs($admin)
            ->test(HealthMonitor::class)
            ->assertSee('Radar Kesehatan Event')
            ->assertSee('LKBB Kritis H-2')
            ->assertSee('Kritis')
            ->call('openDetail', $eventKritis->id)
            ->assertSet('selectedEventnerId', $eventKritis->id)
            ->assertSee('Profil dan Publikasi')
            ->call('sendReminder', $eventKritis->id)
            ->call('closeDetail')
            ->assertSet('selectedEventnerId', null);

        $this->assertSame(1, $ownerKritis->fresh()->unreadNotifications()->count());
        $notif = $ownerKritis->fresh()->unreadNotifications()->first();
        $this->assertSame(route('eventner.readiness.index'), $notif->data['url']);
        $this->assertStringContainsString('LKBB Kritis H-2', $notif->data['body']);

        // Admin Dashboard juga menampilkan skor kesiapan dan tombol Radar Kesehatan
        Livewire::actingAs($admin)
            ->test(AdminDashboard::class)
            ->assertSee('Radar Kesehatan')
            ->assertSee('LKBB Kritis H-2');
    }
}
