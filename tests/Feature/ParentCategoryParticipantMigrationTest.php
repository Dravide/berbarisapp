<?php

namespace Tests\Feature;

use App\Livewire\Eventner\CompetitionCategory\Index as CategoryIndex;
use App\Livewire\Eventner\Participant\Index as ParticipantIndex;
use App\Models\CompetitionCategory;
use App\Models\Eventner;
use App\Models\Registration;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Livewire\Livewire;
use Tests\TestCase;

class ParentCategoryParticipantMigrationTest extends TestCase
{
    use RefreshDatabase;

    private User $user;
    private Eventner $eventner;

    protected function setUp(): void
    {
        parent::setUp();

        $this->user = User::factory()->eventner()->create(['is_active' => true]);
        $this->eventner = Eventner::factory()->create([
            'user_id' => $this->user->id,
            'status' => 'approved',
        ]);
        $this->user->update(['eventner_id' => $this->eventner->id]);
    }

    public function test_banner_muncul_dan_peserta_induk_bisa_dipindahkan_ke_tingkat(): void
    {
        $induk = CompetitionCategory::factory()->create([
            'eventner_id' => $this->eventner->id,
            'parent_id' => null,
            'name' => 'LOBB',
        ]);
        $anakSd = CompetitionCategory::factory()->create([
            'eventner_id' => $this->eventner->id,
            'parent_id' => $induk->id,
            'name' => 'SD / MI',
        ]);
        $anakSmp = CompetitionCategory::factory()->create([
            'eventner_id' => $this->eventner->id,
            'parent_id' => $induk->id,
            'name' => 'SMP / MTs',
        ]);

        // Pendaftar lama yang terlanjur menempel di parent
        $reg1 = Registration::factory()->create([
            'eventner_id' => $this->eventner->id,
            'competition_category_id' => $induk->id,
            'nama_sekolah' => 'SDN 1 Uji',
            'urutan_tampil' => 5,
        ]);
        $reg2 = Registration::factory()->create([
            'eventner_id' => $this->eventner->id,
            'competition_category_id' => $induk->id,
            'nama_sekolah' => 'SMPN 1 Uji',
            'is_active' => false,
        ]);

        $component = Livewire::actingAs($this->user)
            ->test(ParticipantIndex::class)
            ->assertViewHas('parentRegistrationsCount', 2)
            ->assertSee('2 pendaftar masih berada di Kategori Induk')
            ->call('openMigrateParentModal')
            ->assertSet('showMigrateParentModal', true)
            // Karena ada >1 anak, tidak otomatis memilih
            ->assertSet("parentMoveTargets.{$reg1->id}", '')
            ->assertSet("parentMoveTargets.{$reg2->id}", '')
            // Terapkan massal ke SD lalu override reg2 ke SMP
            ->set("bulkParentTargets.{$induk->id}", (string) $anakSd->id)
            ->call('applyBulkParentTarget', $induk->id)
            ->assertSet("parentMoveTargets.{$reg1->id}", (string) $anakSd->id)
            ->assertSet("parentMoveTargets.{$reg2->id}", (string) $anakSd->id)
            ->set("parentMoveTargets.{$reg2->id}", (string) $anakSmp->id)
            ->call('saveParentMigrations')
            ->assertSet('showMigrateParentModal', false)
            ->assertViewHas('parentRegistrationsCount', 0);

        $reg1->refresh();
        $reg2 = Registration::withoutGlobalScope('active')->find($reg2->id);

        $this->assertSame($anakSd->id, $reg1->competition_category_id);
        $this->assertNull($reg1->urutan_tampil);
        $this->assertSame($anakSmp->id, $reg2->competition_category_id);
        $this->assertFalse($reg2->is_active);
    }

    public function test_open_modal_otomatis_pilih_jika_hanya_satu_tingkat(): void
    {
        $induk = CompetitionCategory::factory()->create([
            'eventner_id' => $this->eventner->id,
            'parent_id' => null,
            'name' => 'LKBB',
        ]);
        $anakTunggal = CompetitionCategory::factory()->create([
            'eventner_id' => $this->eventner->id,
            'parent_id' => $induk->id,
            'name' => 'Umum',
        ]);

        $reg = Registration::factory()->create([
            'eventner_id' => $this->eventner->id,
            'competition_category_id' => $induk->id,
        ]);

        Livewire::actingAs($this->user)
            ->test(ParticipantIndex::class)
            ->call('openMigrateParentModal')
            ->assertSet("parentMoveTargets.{$reg->id}", (string) $anakTunggal->id)
            ->call('saveParentMigrations');

        $this->assertSame($anakTunggal->id, $reg->fresh()->competition_category_id);
    }

    public function test_migrasi_menolak_kategori_induk_dan_tenant_lain(): void
    {
        $induk = CompetitionCategory::factory()->create([
            'eventner_id' => $this->eventner->id,
            'parent_id' => null,
            'name' => 'LOBB',
        ]);
        CompetitionCategory::factory()->create([
            'eventner_id' => $this->eventner->id,
            'parent_id' => $induk->id,
            'name' => 'SD',
        ]);

        $reg = Registration::factory()->create([
            'eventner_id' => $this->eventner->id,
            'competition_category_id' => $induk->id,
        ]);

        $eventLain = Eventner::factory()->create(['status' => 'approved']);
        $kategoriLain = CompetitionCategory::factory()->child()->create([
            'eventner_id' => $eventLain->id,
        ]);

        Livewire::actingAs($this->user)
            ->test(ParticipantIndex::class)
            ->call('openMigrateParentModal')
            ->set("parentMoveTargets.{$reg->id}", (string) $kategoriLain->id)
            ->call('saveParentMigrations');

        // Tetap di induk karena target tenant lain ditolak
        $this->assertSame($induk->id, $reg->fresh()->competition_category_id);
    }

    public function test_tambah_child_pertama_otomatis_pindahkan_pendaftar_dari_parent(): void
    {
        $induk = CompetitionCategory::factory()->create([
            'eventner_id' => $this->eventner->id,
            'parent_id' => null,
            'name' => 'Kategori Lama',
        ]);

        $regAktif = Registration::factory()->create([
            'eventner_id' => $this->eventner->id,
            'competition_category_id' => $induk->id,
        ]);
        $regNonaktif = Registration::factory()->create([
            'eventner_id' => $this->eventner->id,
            'competition_category_id' => $induk->id,
            'is_active' => false,
        ]);

        Livewire::actingAs($this->user)
            ->test(CategoryIndex::class)
            ->set('parentId', $induk->id)
            ->set('name', 'Tingkat Utama')
            ->set('max_registrations_per_school', 1)
            ->call('save')
            ->assertHasNoErrors();

        $childPertama = CompetitionCategory::where('parent_id', $induk->id)->firstOrFail();

        $this->assertSame($childPertama->id, $regAktif->fresh()->competition_category_id);
        $this->assertSame(
            $childPertama->id,
            Registration::withoutGlobalScope('active')->find($regNonaktif->id)->competition_category_id
        );

        // Tambah child kedua tidak boleh memindahkan peserta child pertama
        Livewire::actingAs($this->user)
            ->test(CategoryIndex::class)
            ->set('parentId', $induk->id)
            ->set('name', 'Tingkat Madya')
            ->set('max_registrations_per_school', 1)
            ->call('save')
            ->assertHasNoErrors();

        $this->assertSame($childPertama->id, $regAktif->fresh()->competition_category_id);
    }
}
