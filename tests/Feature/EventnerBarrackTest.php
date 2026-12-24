<?php

namespace Tests\Feature;

use App\Livewire\Eventner\Barrack\Index as BarrackIndex;
use App\Models\CompetitionCategory;
use App\Models\Eventner;
use App\Models\EventnerBarrack;
use App\Models\Registration;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Livewire\Livewire;
use Tests\TestCase;

class EventnerBarrackTest extends TestCase
{
    use RefreshDatabase;

    private User $user;
    private Eventner $eventner;
    private CompetitionCategory $catSmp;
    private CompetitionCategory $catSma;

    protected function setUp(): void
    {
        parent::setUp();

        $this->user = User::factory()->eventner()->create(['is_active' => true]);
        $this->eventner = Eventner::factory()->create([
            'user_id' => $this->user->id,
            'status' => 'approved',
        ]);
        $this->user->update(['eventner_id' => $this->eventner->id]);

        $induk = CompetitionCategory::factory()->create([
            'eventner_id' => $this->eventner->id,
            'parent_id' => null,
            'name' => 'LOBB',
        ]);
        $this->catSmp = CompetitionCategory::factory()->create([
            'eventner_id' => $this->eventner->id,
            'parent_id' => $induk->id,
            'name' => 'SMP',
        ]);
        $this->catSma = CompetitionCategory::factory()->create([
            'eventner_id' => $this->eventner->id,
            'parent_id' => $induk->id,
            'name' => 'SMA',
        ]);
    }

    public function test_eventner_bisa_akses_halaman_barak_dan_kelola_kapasitas_fleksibel(): void
    {
        $this->actingAs($this->user)
            ->get(route('eventner.barracks.index'))
            ->assertOk();

        // Ubah default kapasitas menjadi 3 dan buat barak baru
        Livewire::actingAs($this->user)
            ->test(BarrackIndex::class)
            ->call('openSettingsModal')
            ->set('defaultCapacity', 3)
            ->call('saveSettings')
            ->call('openBarakModal')
            ->assertSet('capacity_teams', 3)
            ->set('name', 'Ruang X-1')
            ->set('building', 'Gedung A')
            ->set('floor', 'Lantai 1')
            ->set('pic_name', 'Budi')
            ->set('pic_phone', '08123456789')
            ->set('notes', 'Kipas angin, Stopkontak')
            ->call('saveBarak')
            ->assertHasNoErrors();

        $barak = EventnerBarrack::where('eventner_id', $this->eventner->id)->firstOrFail();
        $this->assertSame('Ruang X-1', $barak->name);
        $this->assertSame(3, $barak->capacity_teams);
        $this->assertSame(3, $this->eventner->fresh()->barrack_default_capacity);
    }

    public function test_buat_massal_dan_bagi_otomatis_menyatukan_sekolah_yang_sama(): void
    {
        $r1 = Registration::factory()->create([
            'eventner_id' => $this->eventner->id,
            'competition_category_id' => $this->catSmp->id,
            'nama_sekolah' => 'SMPN 1 Uji',
            'npsn' => '11111111',
            'label_pasukan' => 'A',
        ]);
        $r2 = Registration::factory()->create([
            'eventner_id' => $this->eventner->id,
            'competition_category_id' => $this->catSmp->id,
            'nama_sekolah' => 'SMPN 1 Uji',
            'npsn' => '11111111',
            'label_pasukan' => 'B',
        ]);
        $r3 = Registration::factory()->create([
            'eventner_id' => $this->eventner->id,
            'competition_category_id' => $this->catSma->id,
            'nama_sekolah' => 'SMAN 1 Uji',
            'npsn' => '22222222',
        ]);

        Livewire::actingAs($this->user)
            ->test(BarrackIndex::class)
            ->call('openBulkModal')
            ->set('bulkPrefix', 'Ruang')
            ->set('bulkStart', 1)
            ->set('bulkCount', 2)
            ->set('bulkCapacity', 3)
            ->call('createBulkBaraks')
            ->call('openAutoModal')
            ->call('runAutoAssign');

        $this->assertSame(2, EventnerBarrack::where('eventner_id', $this->eventner->id)->count());
        $this->assertNotNull($r1->fresh()->barrack_id);
        // Pasukan A & B dari sekolah yang sama harus masuk ke barak yang sama
        $this->assertSame($r1->fresh()->barrack_id, $r2->fresh()->barrack_id);
        // Kategori SMA dipisahkan ke barak kedua
        $this->assertNotSame($r1->fresh()->barrack_id, $r3->fresh()->barrack_id);
    }

    public function test_hapus_barak_tidak_menghapus_peserta_dan_menolak_kapasitas_kurang_dari_penghuni(): void
    {
        $barak = EventnerBarrack::create([
            'eventner_id' => $this->eventner->id,
            'name' => 'Ruang X-1',
            'capacity_teams' => 3,
        ]);

        $r1 = Registration::factory()->create([
            'eventner_id' => $this->eventner->id,
            'competition_category_id' => $this->catSmp->id,
            'barrack_id' => $barak->id,
        ]);
        $r2 = Registration::factory()->create([
            'eventner_id' => $this->eventner->id,
            'competition_category_id' => $this->catSmp->id,
            'barrack_id' => $barak->id,
        ]);

        // Tidak boleh turunkan kapasitas ke 1 saat penghuni ada 2
        Livewire::actingAs($this->user)
            ->test(BarrackIndex::class)
            ->call('openBarakModal', $barak->id)
            ->set('capacity_teams', 1)
            ->call('saveBarak')
            ->assertHasErrors('capacity_teams');

        // Hapus barak -> peserta tetap ada dengan barrack_id = null
        Livewire::actingAs($this->user)
            ->test(BarrackIndex::class)
            ->call('deleteBarak', $barak->id);

        $this->assertNull($r1->fresh()->barrack_id);
        $this->assertNull($r2->fresh()->barrack_id);
    }

    public function test_pdf_papan_pintu_dan_rekap_bisa_diunduh_dan_terisolasi_tenant(): void
    {
        $barak = EventnerBarrack::create([
            'eventner_id' => $this->eventner->id,
            'name' => 'Ruang X-1',
            'capacity_teams' => 3,
        ]);

        $this->actingAs($this->user)
            ->get(route('eventner.barracks.door-signs', ['barrack_id' => $barak->id]))
            ->assertOk()
            ->assertHeader('content-type', 'application/pdf');

        $this->actingAs($this->user)
            ->get(route('eventner.barracks.recap'))
            ->assertOk()
            ->assertHeader('content-type', 'application/pdf');

        // Tenant lain tidak boleh bisa mengunduh barak event ini
        $userLain = User::factory()->eventner()->create(['is_active' => true]);
        $eventLain = Eventner::factory()->create(['user_id' => $userLain->id, 'status' => 'approved']);
        $userLain->update(['eventner_id' => $eventLain->id]);

        $this->actingAs($userLain)
            ->get(route('eventner.barracks.door-signs', ['barrack_id' => $barak->id]))
            ->assertNotFound();
    }
}
