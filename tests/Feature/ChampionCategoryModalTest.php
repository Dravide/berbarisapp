<?php

namespace Tests\Feature;

use App\Livewire\Eventner\ChampionCategory\Index;
use App\Models\AssessmentCategory;
use App\Models\AssessmentSubCategory;
use App\Models\ChampionCategory;
use App\Models\CompetitionCategory;
use App\Models\Eventner;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Livewire\Livewire;
use Tests\TestCase;

class ChampionCategoryModalTest extends TestCase
{
    use RefreshDatabase;

    public function test_edit_modal_pre_checks_selected_sub_categories()
    {
        $user = User::factory()->eventner()->create(['is_active' => true]);
        $eventner = Eventner::factory()->create(['user_id' => $user->id, 'status' => 'approved']);
        $level = CompetitionCategory::factory()->create(['eventner_id' => $eventner->id]);

        $ac = AssessmentCategory::create([
            'eventner_id' => $eventner->id,
            'competition_category_id' => $level->id,
            'name' => 'Kekompakan',
            'sort_order' => 1,
        ]);
        $subA = AssessmentSubCategory::create(['assessment_category_id' => $ac->id, 'name' => 'Gerakan Dasar', 'sort_order' => 1]);
        $subB = AssessmentSubCategory::create(['assessment_category_id' => $ac->id, 'name' => 'Kedisiplinan', 'sort_order' => 2]);

        $champion = ChampionCategory::create([
            'eventner_id' => $eventner->id,
            'name' => 'Juara Umum',
            'quantity' => 3,
        ]);
        $champion->assessmentSubCategories()->sync([$subA->id, $subB->id]);
        $champion->tiebreakSubCategories()->sync([$subA->id]);

        $resp = Livewire::actingAs($user)->test(Index::class)->call('edit', $champion->id);

        $html = $resp->html();

        $checkedIn = fn (string $html, string $inputId): bool => (bool) preg_match(
            '/id="'.preg_quote($inputId, '/').'"(?:\s+checked|\s*)\s*checked/i',
            $html
        );

        $this->assertTrue($checkedIn($html, 'asc_'.$subA->id), 'asc sub A harus checked');
        $this->assertTrue($checkedIn($html, 'asc_'.$subB->id), 'asc sub B harus checked');
        $this->assertTrue($checkedIn($html, 'tb_asc_'.$subA->id), 'tiebreak sub A harus checked');
    }

    public function test_edit_modal_groups_rubrik_by_level()
    {
        $user = User::factory()->eventner()->create(['is_active' => true]);
        $eventner = Eventner::factory()->create(['user_id' => $user->id, 'status' => 'approved']);
        $level1 = CompetitionCategory::factory()->create(['eventner_id' => $eventner->id, 'name' => 'PBB Putra']);
        $level2 = CompetitionCategory::factory()->create(['eventner_id' => $eventner->id, 'name' => 'PBB Putri']);

        // Dua kategori nama sama, level beda (simulasi duplikat per tingkat)
        $ac1 = AssessmentCategory::create(['eventner_id' => $eventner->id, 'competition_category_id' => $level1->id, 'name' => 'PBB', 'sort_order' => 1]);
        $ac2 = AssessmentCategory::create(['eventner_id' => $eventner->id, 'competition_category_id' => $level2->id, 'name' => 'PBB', 'sort_order' => 2]);
        AssessmentSubCategory::create(['assessment_category_id' => $ac1->id, 'name' => 'Gerakan Ditempat', 'sort_order' => 1]);
        AssessmentSubCategory::create(['assessment_category_id' => $ac2->id, 'name' => 'Gerakan Berjalan', 'sort_order' => 1]);

        $resp = Livewire::actingAs($user)->test(Index::class)->call('create');

        $html = $resp->html();
        // Rubrik difilter ke tingkat yang dipilih: hanya rubrik level1 yang tampil.
        $this->assertStringContainsString('ti-layers-subtract', $html);
        $this->assertStringContainsString('PBB Putra', $html);
        $this->assertStringNotContainsString('PBB Putri', $html);

        // Ganti filter ke level2 → rubrik level2 tampil, level1 hilang.
        $resp2 = Livewire::actingAs($user)->test(Index::class)
            ->set('selectedCompetitionCategoryId', (string) $level2->id)
            ->call('create');
        $html2 = $resp2->html();
        $this->assertStringContainsString('PBB Putri', $html2);
        $this->assertStringNotContainsString('PBB Putra', $html2);
    }

    private function makeChampion(User $user): array
    {
        $eventner = Eventner::factory()->create(['user_id' => $user->id, 'status' => 'approved']);
        $champion = ChampionCategory::create([
            'eventner_id' => $eventner->id,
            'name' => 'Juara Umum',
            'quantity' => 3,
        ]);

        return [$eventner, $champion];
    }

    /**
     * Tombol tutup/Batal/Escape modal gelar juara. Livewire hanya memanggil
     * method public; dulu view memanggil resetRankTitleForm yang private
     * sehingga tiap tutup modal melempar MethodNotFoundException.
     */
    public function test_tutup_modal_gelar_juara_tidak_melempar_method_not_found()
    {
        $user = User::factory()->eventner()->create(['is_active' => true]);
        [, $champion] = $this->makeChampion($user);

        Livewire::actingAs($user)
            ->test(Index::class)
            ->call('showAddRankTitle', $champion->id)
            ->assertSet('showRankTitleForm', true)
            ->call('cancelRankTitle')
            ->assertSet('showRankTitleForm', false);
    }

    /** Tombol di view harus menunjuk method public, bukan private. */
    public function test_view_memanggil_method_public_untuk_menutup_modal()
    {
        $user = User::factory()->eventner()->create(['is_active' => true]);
        [, $champion] = $this->makeChampion($user);

        $html = Livewire::actingAs($user)
            ->test(Index::class)
            ->call('showAddRankTitle', $champion->id)
            ->html();

        $this->assertStringContainsString('wire:click="cancelRankTitle"', $html);
        $this->assertStringNotContainsString('resetRankTitleForm', $html);
    }

    /**
     * Saat event punya kategori induk (parent_id null) dan kategori anak
     * (parent_id terisi), mount() harus memilih kategori anak pertama agar
     * cocok dengan dropdown dan kategori juara baru langsung tampil.
     */
    public function test_tambah_kategori_juara_langsung_tampil_saat_ada_parent_category()
    {
        $user = User::factory()->eventner()->create(['is_active' => true]);
        $eventner = Eventner::factory()->create(['user_id' => $user->id, 'status' => 'approved']);
        $parent = CompetitionCategory::factory()->create([
            'eventner_id' => $eventner->id,
            'parent_id' => null,
            'name' => 'SMA/SMK',
        ]);
        $child = CompetitionCategory::factory()->create([
            'eventner_id' => $eventner->id,
            'parent_id' => $parent->id,
            'name' => 'LKBB Utama',
        ]);

        $ac = AssessmentCategory::create([
            'eventner_id' => $eventner->id,
            'competition_category_id' => $child->id,
            'name' => 'PBB',
            'sort_order' => 1,
        ]);
        $sub = AssessmentSubCategory::create([
            'assessment_category_id' => $ac->id,
            'name' => 'Gerakan Ditempat',
            'sort_order' => 1,
        ]);

        $component = Livewire::actingAs($user)
            ->test(Index::class)
            ->assertSet('selectedCompetitionCategoryId', $child->id)
            ->call('create')
            ->set('name', 'Juara PBB Terbaik')
            ->set('quantity', 3)
            ->call('toggleCriteriaSub', $sub->id)
            ->call('save');

        $component->assertHasNoErrors();
        $this->assertStringContainsString('Juara PBB Terbaik', $component->html());
    }
}
