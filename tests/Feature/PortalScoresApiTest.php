<?php

namespace Tests\Feature;

use App\Models\AssessmentCategory;
use App\Models\AssessmentCriteria;
use App\Models\AssessmentScore;
use App\Models\AssessmentSubCategory;
use App\Models\CompetitionCategory;
use App\Models\CompetitionSeries;
use App\Models\Eventner;
use App\Models\Judge;
use App\Models\Registration;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class PortalScoresApiTest extends TestCase
{
    use RefreshDatabase;

    private function createRubric(
        Eventner $event,
        string $name,
        ?int $competitionCategoryId,
        ?int $seriesId,
        int $sortOrder,
        int $maxScore = 100
    ): array {
        $cat = AssessmentCategory::create([
            'eventner_id' => $event->id,
            'competition_category_id' => $competitionCategoryId,
            'competition_series_id' => $seriesId,
            'name' => $name,
            'sort_order' => $sortOrder,
        ]);

        $sub = AssessmentSubCategory::create([
            'assessment_category_id' => $cat->id,
            'name' => 'Sub ' . $name,
            'sort_order' => 1,
        ]);

        $criteria = AssessmentCriteria::create([
            'assessment_sub_category_id' => $sub->id,
            'name' => 'Kriteria ' . $name,
            'score_options' => [0, (int) ($maxScore / 2), $maxScore],
            'weight' => 1,
            'sort_order' => 1,
        ]);

        return [$cat, $sub, $criteria];
    }

    public function test_portal_scores_hanya_mengembalikan_rubrik_kategori_peserta_dan_global_tanpa_bocor_kategori_lain(): void
    {
        $event = Eventner::factory()->create(['status' => 'approved']);
        $judge1 = Judge::create([
            'eventner_id' => $event->id,
            'name' => 'Juri Alpha',
            'pin' => '123456',
        ]);
        $judge2 = Judge::create([
            'eventner_id' => $event->id,
            'name' => 'Juri Beta',
            'pin' => '234567',
        ]);

        $rukibra = CompetitionCategory::factory()->create([
            'eventner_id' => $event->id,
            'name' => 'Rukibra',
        ]);
        $lobb = CompetitionCategory::factory()->create([
            'eventner_id' => $event->id,
            'name' => 'LOBB',
        ]);

        // Rubrik Global (sort_order 1), Rubrik Rukibra (sort_order 2), dan Rubrik LOBB (tidak boleh ikut!)
        [, , $critGlobal] = $this->createRubric($event, 'Kerapian Umum', null, null, 1, 50);
        [, , $critRukibra] = $this->createRubric($event, 'Pengibaran Rukibra', $rukibra->id, null, 2, 100);
        $this->createRubric($event, 'PBB Murni LOBB', $lobb->id, null, 3, 200);

        $regRukibra = Registration::factory()->create([
            'eventner_id' => $event->id,
            'competition_category_id' => $rukibra->id,
        ]);

        // Juri 1 menilai Kerapian Umum (40/50) dan Pengibaran Rukibra (85/100)
        AssessmentScore::create([
            'eventner_id' => $event->id,
            'judge_id' => $judge1->id,
            'registration_id' => $regRukibra->id,
            'assessment_criteria_id' => $critGlobal->id,
            'score' => 40,
            'is_finalized' => true,
        ]);
        AssessmentScore::create([
            'eventner_id' => $event->id,
            'judge_id' => $judge1->id,
            'registration_id' => $regRukibra->id,
            'assessment_criteria_id' => $critRukibra->id,
            'score' => 85,
            'is_finalized' => true,
        ]);

        // Juri 2 ikut menilai Pengibaran Rukibra (90/100) -> multi-juri pada kriteria yang sama!
        AssessmentScore::create([
            'eventner_id' => $event->id,
            'judge_id' => $judge2->id,
            'registration_id' => $regRukibra->id,
            'assessment_criteria_id' => $critRukibra->id,
            'score' => 90,
            'is_finalized' => true,
        ]);

        $token = $regRukibra->createToken('flutter-test')->plainTextToken;

        // Total skor = 40 + (85 + 90) = 215; maks = 50 + (100 * 2 juri) = 250; persentase = 86%
        $response = $this->withToken($token)
            ->getJson('/api/v1/portal/scores')
            ->assertOk()
            ->assertJsonPath('data.is_finalized', true)
            ->assertJsonPath('data.total_skor', 215)
            ->assertJsonPath('data.maks_skor', 250)
            ->assertJsonPath('data.persentase', 86)
            ->assertJsonCount(2, 'data.judges')
            ->assertJsonPath('data.judges.0.id', $judge1->id)
            ->assertJsonPath('data.judges.0.nama', 'Juri Alpha')
            ->assertJsonPath('data.judges.0.total_skor', 125)
            ->assertJsonPath('data.judges.0.categories.0.nama', 'Kerapian Umum')
            ->assertJsonPath('data.judges.0.categories.0.skor', 40)
            ->assertJsonPath('data.judges.0.categories.1.nama', 'Pengibaran Rukibra')
            ->assertJsonPath('data.judges.0.categories.1.skor', 85)
            ->assertJsonPath('data.judges.1.id', $judge2->id)
            ->assertJsonPath('data.judges.1.nama', 'Juri Beta')
            ->assertJsonPath('data.judges.1.total_skor', 90)
            ->assertJsonPath('data.judges.1.categories.0.nama', 'Pengibaran Rukibra')
            ->assertJsonPath('data.judges.1.categories.0.skor', 90)
            ->assertJsonCount(2, 'data.categories')
            // Terurut berdasarkan sort_order: Global (1) lalu Rukibra (2)
            ->assertJsonPath('data.categories.0.nama', 'Kerapian Umum')
            ->assertJsonPath('data.categories.0.competition_category_id', null)
            ->assertJsonPath('data.categories.0.judges', ['Juri Alpha'])
            ->assertJsonPath('data.categories.1.nama', 'Pengibaran Rukibra')
            ->assertJsonPath('data.categories.1.competition_category_id', $rukibra->id)
            ->assertJsonPath('data.categories.1.judges', ['Juri Alpha', 'Juri Beta'])
            ->assertJsonPath('data.categories.1.skor', 175)
            ->assertJsonPath('data.categories.1.maks', 200)
            ->assertJsonPath('data.categories.1.sub_categories.0.criterias.0.judge_scores', [
                ['nama' => 'Juri Alpha', 'skor' => 85],
                ['nama' => 'Juri Beta', 'skor' => 90],
            ]);

        $names = collect($response->json('data.categories'))->pluck('nama')->all();
        $this->assertNotContains('PBB Murni LOBB', $names);
    }

    public function test_portal_scores_menyaring_rubrik_berdasarkan_seri_peserta(): void
    {
        $event = Eventner::factory()->create(['status' => 'approved']);
        $judge = Judge::create([
            'eventner_id' => $event->id,
            'name' => 'Juri Seri',
            'pin' => '654321',
        ]);

        $cat = CompetitionCategory::factory()->create([
            'eventner_id' => $event->id,
            'name' => 'SMA',
        ]);

        $seriA = CompetitionSeries::create([
            'eventner_id' => $event->id,
            'competition_category_id' => $cat->id,
            'name' => 'Seri A',
            'sort_order' => 1,
        ]);
        $seriB = CompetitionSeries::create([
            'eventner_id' => $event->id,
            'competition_category_id' => $cat->id,
            'name' => 'Seri B',
            'sort_order' => 2,
        ]);

        [, , $critSeriA] = $this->createRubric($event, 'Rubrik Seri A', $cat->id, $seriA->id, 1, 100);
        $this->createRubric($event, 'Rubrik Seri B', $cat->id, $seriB->id, 2, 100);

        $regSeriA = Registration::factory()->create([
            'eventner_id' => $event->id,
            'competition_category_id' => $cat->id,
            'competition_series_id' => $seriA->id,
        ]);

        AssessmentScore::create([
            'eventner_id' => $event->id,
            'judge_id' => $judge->id,
            'registration_id' => $regSeriA->id,
            'assessment_criteria_id' => $critSeriA->id,
            'score' => 90,
            'is_finalized' => true,
        ]);

        $token = $regSeriA->createToken('flutter-seri')->plainTextToken;

        $this->withToken($token)
            ->getJson('/api/v1/portal/scores')
            ->assertOk()
            ->assertJsonPath('data.total_skor', 90)
            ->assertJsonPath('data.maks_skor', 100)
            ->assertJsonPath('data.persentase', 90)
            ->assertJsonCount(1, 'data.categories')
            ->assertJsonPath('data.categories.0.nama', 'Rubrik Seri A')
            ->assertJsonPath('data.categories.0.competition_category_id', $cat->id);
    }
}
