<?php

namespace Tests\Feature;

use App\Livewire\Eventner\ChampionCategory\VideotronOperator;
use App\Livewire\Public\ChampionVideotron;
use App\Models\AssessmentCategory;
use App\Models\AssessmentCriteria;
use App\Models\AssessmentScore;
use App\Models\AssessmentSubCategory;
use App\Models\ChampionCategory;
use App\Models\CompetitionCategory;
use App\Models\Eventner;
use App\Models\Judge;
use App\Models\Registration;
use App\Models\User;
use App\Services\ChampionVideotronState;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Livewire\Livewire;
use Tests\TestCase;

class ChampionVideotronTest extends TestCase
{
    use RefreshDatabase;

    private function buatDataEvent(): array
    {
        $user = User::factory()->create(['role' => 'Eventner']);
        $eventner = Eventner::factory()->create([
            'user_id' => $user->id,
            'nama_event' => 'LKBB Nusantara 2026',
            'slug' => 'lkbb-nusantara-2026',
            'status' => 'approved',
            'venue' => 'GOR Patriot',
        ]);

        $parent = CompetitionCategory::create([
            'eventner_id' => $eventner->id,
            'name' => 'PBB',
        ]);

        $level = CompetitionCategory::create([
            'eventner_id' => $eventner->id,
            'parent_id' => $parent->id,
            'name' => 'SMA',
        ]);

        $rubrik = AssessmentCategory::create([
            'eventner_id' => $eventner->id,
            'competition_category_id' => $level->id,
            'name' => 'PBB Murni',
        ]);

        $sub = AssessmentSubCategory::create([
            'assessment_category_id' => $rubrik->id,
            'name' => 'Sikap Sempurna',
        ]);

        $criteria = AssessmentCriteria::create([
            'assessment_sub_category_id' => $sub->id,
            'name' => 'Kerapihan',
            'weight' => 1,
            'score_options' => [80, 88, 95],
        ]);

        $champion = ChampionCategory::create([
            'eventner_id' => $eventner->id,
            'name' => 'Juara Utama',
            'description' => 'Peringkat tertinggi keseluruhan',
            'quantity' => 3,
            'is_public' => false,
        ]);
        $champion->assessmentSubCategories()->attach($sub->id);

        $judge = Judge::create([
            'eventner_id' => $eventner->id,
            'name' => 'Juri 1',
        ]);

        $regA = Registration::factory()->create([
            'eventner_id' => $eventner->id,
            'competition_category_id' => $level->id,
            'nama_sekolah' => 'SMA Negeri 1 Merdeka',
            'urutan_tampil' => 1,
        ]);
        $regB = Registration::factory()->create([
            'eventner_id' => $eventner->id,
            'competition_category_id' => $level->id,
            'nama_sekolah' => 'SMA Negeri 2 Juara',
            'urutan_tampil' => 2,
        ]);

        AssessmentScore::create([
            'eventner_id' => $eventner->id,
            'registration_id' => $regA->id,
            'assessment_criteria_id' => $criteria->id,
            'judge_id' => $judge->id,
            'score' => 95,
        ]);
        AssessmentScore::create([
            'eventner_id' => $eventner->id,
            'registration_id' => $regB->id,
            'assessment_criteria_id' => $criteria->id,
            'judge_id' => $judge->id,
            'score' => 88,
        ]);

        return [$user, $eventner, $level, $champion, $regA, $regB];
    }

    public function test_halaman_kategori_juara_menampilkan_tombol_operator_videotron(): void
    {
        [$user] = $this->buatDataEvent();

        $response = $this->actingAs($user)->get(route('eventner.champion-categories.index'));

        $response->assertOk();
        $response->assertSee('Operator Videotron');
        $response->assertSee(route('eventner.champion-categories.videotron'), false);
    }

    public function test_operator_menggerakkan_adegan_dan_layar_videotron_mengikuti_state(): void
    {
        [$user, $eventner, $level, $champion] = $this->buatDataEvent();

        // 1. Operator membuka kategori intro
        $op = Livewire::actingAs($user)
            ->test(VideotronOperator::class)
            ->assertSet('selectedCompetitionCategoryId', $level->id)
            ->assertSet('selectedChampionCategoryId', $champion->id)
            ->call('showCategoryIntro');

        Livewire::test(ChampionVideotron::class, ['slug' => $eventner->slug])
            ->assertSee('Juara Utama')
            ->assertSee('Peringkat tertinggi keseluruhan');

        // 2. Operator memicu drumroll / suspense
        $op->call('showSuspense');
        Livewire::test(ChampionVideotron::class, ['slug' => $eventner->slug])
            ->assertSee('Dan Pemenangnya Adalah...');

        // 3. revealNext #1: tampilkan GELAR Juara 2 dulu, nama sekolah MASIH rahasia
        $op->call('revealNext');
        Livewire::test(ChampionVideotron::class, ['slug' => $eventner->slug])
            ->assertSee('Juara 2')
            ->assertSee('Diraih Oleh...')
            ->assertDontSee('SMA Negeri 2 Juara');

        // 4. revealNext #2: buka NAMA sekolah Juara 2
        $op->call('revealNext');
        Livewire::test(ChampionVideotron::class, ['slug' => $eventner->slug])
            ->assertSee('SMA Negeri 2 Juara')
            ->assertSee('Juara 2');

        // 5. revealNext #3: tampilkan GELAR Juara 1 dulu (nama masih rahasia)
        $op->call('revealNext');
        Livewire::test(ChampionVideotron::class, ['slug' => $eventner->slug])
            ->assertSee('Juara 1')
            ->assertSee('Diraih Oleh...')
            ->assertDontSee('SMA Negeri 1 Merdeka');

        // 6. revealNext #4: buka NAMA Juara 1 dan otomatis menaikkan confetti_seq
        $op->call('revealNext');
        $state = app(ChampionVideotronState::class)->get($eventner->id);
        $this->assertSame('reveal', $state['scene']);
        $this->assertTrue($state['winner_name_revealed']);
        $this->assertSame(1, $state['active_winner']['rank']);
        $this->assertSame('SMA Negeri 1 Merdeka', $state['active_winner']['nama']);
        $this->assertGreaterThanOrEqual(1, $state['confetti_seq']);

        Livewire::test(ChampionVideotron::class, ['slug' => $eventner->slug])
            ->assertSee('SMA Negeri 1 Merdeka')
            ->assertSee('Juara 1');

        // 7. revealNext #5: setelah semua terbuka langsung ke Rekap Podium
        $op->call('revealNext');
        Livewire::test(ChampionVideotron::class, ['slug' => $eventner->slug])
            ->assertSee('Daftar Pemenang')
            ->assertSee('SMA Negeri 1 Merdeka')
            ->assertSee('SMA Negeri 2 Juara');

        // 6. Catatan layar bawah dari operator tampil di videotron
        $op->set('announcementNote', 'Mohon Danton maju ke panggung')
            ->call('saveAnnouncementNote');
        Livewire::test(ChampionVideotron::class, ['slug' => $eventner->slug])
            ->assertSee('Mohon Danton maju ke panggung');
    }

    public function test_state_videotron_terisolasi_per_eventner(): void
    {
        [$userA, $eventnerA] = $this->buatDataEvent();
        $userB = User::factory()->create(['role' => 'Eventner']);
        $eventnerB = Eventner::factory()->create([
            'user_id' => $userB->id,
            'nama_event' => 'Event Lain',
            'slug' => 'event-lain-2026',
            'status' => 'approved',
        ]);

        Livewire::actingAs($userA)
            ->test(VideotronOperator::class)
            ->call('showCategoryIntro');

        $stateA = app(ChampionVideotronState::class)->get($eventnerA->id);
        $stateB = app(ChampionVideotronState::class)->get($eventnerB->id);

        $this->assertSame('category_intro', $stateA['scene']);
        $this->assertSame('standby', $stateB['scene']);
    }

    public function test_saat_juara_4_ditampilkan_juara_5_tidak_muncul_di_layar(): void
    {
        [$user, $eventner, $level, $champion] = $this->buatDataEvent();
        $champion->update(['quantity' => 5]);
        $criteria = AssessmentCriteria::first();
        $judge = Judge::first();

        foreach ([
            ['nama' => 'SMA Negeri 3 Harapan', 'urutan' => 3, 'score' => 84],
            ['nama' => 'SMA Negeri 4 Karya', 'urutan' => 4, 'score' => 80],
            ['nama' => 'SMA Negeri 5 Pelita', 'urutan' => 5, 'score' => 75],
        ] as $row) {
            $reg = Registration::factory()->create([
                'eventner_id' => $eventner->id,
                'competition_category_id' => $level->id,
                'nama_sekolah' => $row['nama'],
                'urutan_tampil' => $row['urutan'],
            ]);
            AssessmentScore::create([
                'eventner_id' => $eventner->id,
                'registration_id' => $reg->id,
                'assessment_criteria_id' => $criteria->id,
                'judge_id' => $judge->id,
                'score' => $row['score'],
            ]);
        }

        // Operator buka Juara 5 dulu, lalu buka Juara 4 -> di layar Spotlight hanya Juara 4 (Juara 5 tidak muncul)
        $op = Livewire::actingAs($user)
            ->test(VideotronOperator::class)
            ->call('revealRank', 5)
            ->call('revealRank', 4);

        Livewire::test(ChampionVideotron::class, ['slug' => $eventner->slug])
            ->assertSee('SMA Negeri 4 Karya')
            ->assertDontSee('SMA Negeri 5 Pelita');

        // Operator sembunyikan Juara 5, lalu tampilkan Rekap -> Juara 5 juga tidak muncul di Rekap
        $op->call('hideRank', 5)
            ->call('revealRank', 3)
            ->call('revealRank', 2)
            ->call('revealRank', 1)
            ->call('showRecap');

        Livewire::test(ChampionVideotron::class, ['slug' => $eventner->slug])
            ->assertSee('SMA Negeri 1 Merdeka')
            ->assertSee('SMA Negeri 4 Karya')
            ->assertDontSee('SMA Negeri 5 Pelita');
    }
}
