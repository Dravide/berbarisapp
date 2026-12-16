<?php

namespace Tests\Feature;

use App\Livewire\Eventner\CompetitionCategory\Index as CategoryIndex;
use App\Models\AssessmentCategory;
use App\Models\AssessmentCriteria;
use App\Models\AssessmentScore;
use App\Models\CompetitionCategory;
use App\Models\CompetitionGroup;
use App\Models\CompetitionSeries;
use App\Models\Eventner;
use App\Models\Judge;
use App\Models\Registration;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Livewire\Livewire;
use Tests\TestCase;

class CompetitionCategoryMergeTest extends TestCase
{
    use RefreshDatabase;

    private function makeEventner(): array
    {
        $user = User::factory()->eventner()->create(['is_active' => true]);
        $eventner = Eventner::factory()->create(['user_id' => $user->id, 'status' => 'approved']);

        return [$user, $eventner];
    }

    public function test_gabung_tingkat_memindahkan_peserta_dan_mereset_undian_asal()
    {
        [$user, $eventner] = $this->makeEventner();

        $parent = CompetitionCategory::factory()->create(['eventner_id' => $eventner->id, 'name' => 'RUKIBRA']);
        $smp = CompetitionCategory::factory()->child($parent)->create(['name' => 'SMP / MTS Sederajat', 'kuota' => 10]);
        $sma = CompetitionCategory::factory()->child($parent)->create(['name' => 'SMA / SMK / MA Sederajat']);

        $grupSmp = CompetitionGroup::create([
            'eventner_id' => $eventner->id,
            'competition_category_id' => $smp->id,
            'name' => 'Grup A',
            'sort_order' => 0,
        ]);
        $grupSma = CompetitionGroup::create([
            'eventner_id' => $eventner->id,
            'competition_category_id' => $sma->id,
            'name' => 'Grup B',
            'sort_order' => 0,
        ]);
        $seriSma = CompetitionSeries::create([
            'eventner_id' => $eventner->id,
            'competition_category_id' => $sma->id,
            'name' => 'Seri 1',
            'sort_order' => 0,
        ]);

        $regSmp = Registration::factory()->create([
            'eventner_id' => $eventner->id,
            'competition_category_id' => $smp->id,
            'competition_group_id' => $grupSmp->id,
            'urutan_tampil' => 1,
        ]);
        $regSma = Registration::factory()->create([
            'eventner_id' => $eventner->id,
            'competition_category_id' => $sma->id,
            'competition_group_id' => $grupSma->id,
            'competition_series_id' => $seriSma->id,
            'urutan_tampil' => 1,
        ]);

        Livewire::actingAs($user)
            ->test(CategoryIndex::class)
            ->call('openMergeModal', $parent->id)
            ->set('mergeSourceIds', [(string) $smp->id, (string) $sma->id])
            ->set('mergeTargetId', (string) $smp->id)
            ->set('mergeNewName', 'UMUM')
            ->set('mergeClearKuota', true)
            ->call('executeMerge')
            ->assertHasNoErrors();

        $this->assertDatabaseHas('competition_categories', [
            'id' => $smp->id,
            'name' => 'UMUM',
            'kuota' => null,
        ]);
        $this->assertDatabaseMissing('competition_categories', ['id' => $sma->id]);

        $regSmp->refresh();
        $regSma->refresh();

        $this->assertSame($smp->id, $regSmp->competition_category_id);
        $this->assertSame(1, $regSmp->urutan_tampil);
        $this->assertSame($grupSmp->id, $regSmp->competition_group_id);

        $this->assertSame($smp->id, $regSma->competition_category_id);
        $this->assertNull($regSma->urutan_tampil);
        $this->assertNull($regSma->competition_group_id);
        $this->assertNull($regSma->competition_series_id);
    }

    public function test_gabung_tingkat_ditolak_jika_peserta_yang_dipindahkan_sudah_punya_nilai()
    {
        [$user, $eventner] = $this->makeEventner();

        $parent = CompetitionCategory::factory()->create(['eventner_id' => $eventner->id, 'name' => 'RUKIBRA']);
        $smp = CompetitionCategory::factory()->child($parent)->create(['name' => 'SMP']);
        $sma = CompetitionCategory::factory()->child($parent)->create(['name' => 'SMA']);

        $regSma = Registration::factory()->create([
            'eventner_id' => $eventner->id,
            'competition_category_id' => $sma->id,
        ]);

        $judge = Judge::factory()->create(['eventner_id' => $eventner->id]);
        $aspek = AssessmentCategory::create([
            'eventner_id' => $eventner->id,
            'competition_category_id' => $sma->id,
            'name' => 'PBB',
            'sort_order' => 0,
        ]);
        $kriteria = AssessmentCriteria::create([
            'assessment_category_id' => $aspek->id,
            'name' => 'Sikap Sempurna',
            'min_score' => 0,
            'max_score' => 10,
            'sort_order' => 0,
        ]);
        AssessmentScore::create([
            'eventner_id' => $eventner->id,
            'judge_id' => $judge->id,
            'registration_id' => $regSma->id,
            'assessment_criteria_id' => $kriteria->id,
            'score' => 8,
        ]);

        Livewire::actingAs($user)
            ->test(CategoryIndex::class)
            ->call('openMergeModal', $parent->id)
            ->set('mergeSourceIds', [(string) $smp->id, (string) $sma->id])
            ->set('mergeTargetId', (string) $smp->id)
            ->set('mergeNewName', 'UMUM')
            ->call('executeMerge')
            ->assertHasErrors('mergeSourceIds');

        $this->assertDatabaseHas('competition_categories', ['id' => $sma->id]);
        $this->assertSame($sma->id, $regSma->fresh()->competition_category_id);
    }

    public function test_gabung_tingkat_milik_eventner_lain_ditolak()
    {
        [$user] = $this->makeEventner();
        [, $eventnerLain] = $this->makeEventner();

        $parentAsing = CompetitionCategory::factory()->create(['eventner_id' => $eventnerLain->id, 'name' => 'RUKIBRA']);
        $smpAsing = CompetitionCategory::factory()->child($parentAsing)->create(['name' => 'SMP']);
        $smaAsing = CompetitionCategory::factory()->child($parentAsing)->create(['name' => 'SMA']);

        Livewire::actingAs($user)
            ->test(CategoryIndex::class)
            ->set('mergeParentId', $parentAsing->id)
            ->set('mergeSourceIds', [(string) $smpAsing->id, (string) $smaAsing->id])
            ->set('mergeTargetId', (string) $smpAsing->id)
            ->set('mergeNewName', 'UMUM')
            ->call('executeMerge')
            ->assertHasErrors(['mergeParentId', 'mergeTargetId']);

        $this->assertDatabaseHas('competition_categories', ['id' => $smaAsing->id]);
    }
}
