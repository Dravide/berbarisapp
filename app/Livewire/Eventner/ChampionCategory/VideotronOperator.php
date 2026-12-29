<?php

namespace App\Livewire\Eventner\ChampionCategory;

use App\Models\ChampionCategory;
use App\Models\CompetitionCategory;
use App\Models\CompetitionGroup;
use App\Models\CompetitionRound;
use App\Models\CompetitionRoundRegistration;
use App\Services\ChampionCalculator;
use App\Services\ChampionVideotronState;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Auth;
use Livewire\Attributes\Layout;
use Livewire\Component;

#[Layout('layouts.admin')]
class VideotronOperator extends Component
{
    public $eventner;

    public $selectedCompetitionCategoryId = null;
    public $selectedScopeId = '';
    public $selectedChampionCategoryId = null;

    public bool $showScore = true;
    public string $announcementNote = '';

    /** @var array<string, mixed> */
    public array $liveState = [];

    public function mount(ChampionVideotronState $stateStore): void
    {
        $this->eventner = Auth::user()->eventner;

        if (! $this->eventner) {
            abort(403, 'Anda belum memiliki data Event terdaftar.');
        }

        $this->liveState = $stateStore->get($this->eventner->id);
        $this->showScore = (bool) ($this->liveState['show_score'] ?? true);
        $this->announcementNote = (string) ($this->liveState['announcement_note'] ?? '');

        $categories = $this->competitionCategories();
        $requestedCategory = request()->query('competition_category_id');
        if ($requestedCategory && $categories->contains('id', (int) $requestedCategory)) {
            $this->selectedCompetitionCategoryId = (int) $requestedCategory;
        } elseif ($this->liveState['competition_category_id'] && $categories->contains('id', (int) $this->liveState['competition_category_id'])) {
            $this->selectedCompetitionCategoryId = (int) $this->liveState['competition_category_id'];
        } else {
            $this->selectedCompetitionCategoryId = $categories->first()?->id;
        }

        $requestedScope = request()->query('scope_id');
        if (is_string($requestedScope) && $requestedScope !== '') {
            $this->selectedScopeId = $requestedScope;
        }

        $this->syncSelectedChampionCategory();
    }

    public function updatedSelectedCompetitionCategoryId(): void
    {
        $this->selectedScopeId = '';
        $this->selectedChampionCategoryId = null;
        $this->syncSelectedChampionCategory();
    }

    public function updatedSelectedScopeId(): void
    {
        $this->selectedChampionCategoryId = null;
        $this->syncSelectedChampionCategory();
    }

    public function selectChampionCategory(int $championCategoryId): void
    {
        $this->selectedChampionCategoryId = $championCategoryId;
    }

    public function showStandby(ChampionVideotronState $stateStore): void
    {
        $this->liveState = $stateStore->update($this->eventner->id, [
            'scene' => ChampionVideotronState::SCENE_STANDBY,
            'active_winner' => null,
            'announcement_note' => trim($this->announcementNote),
            'show_score' => $this->showScore,
        ]);
    }

    public function showCategoryIntro(ChampionVideotronState $stateStore): void
    {
        $context = $this->currentContext();
        if (! $context['champion']) {
            return;
        }

        $sameCategory = (int) ($this->liveState['champion_category_id'] ?? 0) === (int) $context['champion']->id
            && (int) ($this->liveState['competition_category_id'] ?? 0) === (int) $this->selectedCompetitionCategoryId
            && ($this->liveState['scope_label'] ?? null) === $context['scopeLabel'];

        $this->liveState = $stateStore->update($this->eventner->id, [
            'scene' => ChampionVideotronState::SCENE_CATEGORY_INTRO,
            'competition_category_id' => $this->selectedCompetitionCategoryId ? (int) $this->selectedCompetitionCategoryId : null,
            'competition_category_name' => $context['competitionCategory']?->full_name,
            'scope_label' => $context['scopeLabel'],
            'champion_category_id' => $context['champion']->id,
            'champion_category_name' => $context['champion']->name,
            'champion_description' => $context['champion']->description,
            'active_winner' => null,
            'revealed_winners' => $sameCategory ? ($this->liveState['revealed_winners'] ?? []) : [],
            'show_score' => $this->showScore,
            'announcement_note' => trim($this->announcementNote),
        ]);
    }

    public function showSuspense(ChampionVideotronState $stateStore): void
    {
        $context = $this->currentContext();
        if (! $context['champion']) {
            return;
        }

        $sameCategory = (int) ($this->liveState['champion_category_id'] ?? 0) === (int) $context['champion']->id
            && (int) ($this->liveState['competition_category_id'] ?? 0) === (int) $this->selectedCompetitionCategoryId
            && ($this->liveState['scope_label'] ?? null) === $context['scopeLabel'];

        $this->liveState = $stateStore->update($this->eventner->id, [
            'scene' => ChampionVideotronState::SCENE_SUSPENSE,
            'competition_category_id' => $this->selectedCompetitionCategoryId ? (int) $this->selectedCompetitionCategoryId : null,
            'competition_category_name' => $context['competitionCategory']?->full_name,
            'scope_label' => $context['scopeLabel'],
            'champion_category_id' => $context['champion']->id,
            'champion_category_name' => $context['champion']->name,
            'champion_description' => $context['champion']->description,
            'active_winner' => null,
            'revealed_winners' => $sameCategory ? ($this->liveState['revealed_winners'] ?? []) : [],
            'show_score' => $this->showScore,
            'announcement_note' => trim($this->announcementNote),
        ]);
    }

    /**
     * Tahap 1 pengumuman MC: tampilkan peringkat & gelar di videotron dulu,
     * sementara nama sekolah dan nilai masih tertutup ("Diraih Oleh...").
     */
    public function cueRankTitle(int $rank, ChampionVideotronState $stateStore, ChampionCalculator $calculator): void
    {
        $context = $this->currentContext();
        if (! $context['champion']) {
            return;
        }

        $winners = $this->computeWinners($context, $calculator);
        $target = collect($winners)->firstWhere('rank', $rank);
        if (! $target) {
            return;
        }

        $sameCategory = (int) ($this->liveState['champion_category_id'] ?? 0) === (int) $context['champion']->id
            && (int) ($this->liveState['competition_category_id'] ?? 0) === (int) $this->selectedCompetitionCategoryId
            && ($this->liveState['scope_label'] ?? null) === $context['scopeLabel'];

        $revealed = $sameCategory ? ($this->liveState['revealed_winners'] ?? []) : [];

        $this->liveState = $stateStore->update($this->eventner->id, [
            'scene' => ChampionVideotronState::SCENE_REVEAL,
            'competition_category_id' => $this->selectedCompetitionCategoryId ? (int) $this->selectedCompetitionCategoryId : null,
            'competition_category_name' => $context['competitionCategory']?->full_name,
            'scope_label' => $context['scopeLabel'],
            'champion_category_id' => $context['champion']->id,
            'champion_category_name' => $context['champion']->name,
            'champion_description' => $context['champion']->description,
            'active_winner' => $target,
            'winner_name_revealed' => false,
            'revealed_winners' => $revealed,
            'show_score' => $this->showScore,
            'announcement_note' => trim($this->announcementNote),
        ]);
    }

    public function revealRank(int $rank, ChampionVideotronState $stateStore, ChampionCalculator $calculator): void
    {
        $context = $this->currentContext();
        if (! $context['champion']) {
            return;
        }

        $winners = $this->computeWinners($context, $calculator);
        $target = collect($winners)->firstWhere('rank', $rank);
        if (! $target) {
            return;
        }

        $sameCategory = (int) ($this->liveState['champion_category_id'] ?? 0) === (int) $context['champion']->id
            && (int) ($this->liveState['competition_category_id'] ?? 0) === (int) $this->selectedCompetitionCategoryId
            && ($this->liveState['scope_label'] ?? null) === $context['scopeLabel'];

        $revealed = $sameCategory ? ($this->liveState['revealed_winners'] ?? []) : [];
        $revealedByRank = collect($revealed)->keyBy('rank');
        $revealedByRank->put($target['rank'], $target);

        $patch = [
            'scene' => ChampionVideotronState::SCENE_REVEAL,
            'competition_category_id' => $this->selectedCompetitionCategoryId ? (int) $this->selectedCompetitionCategoryId : null,
            'competition_category_name' => $context['competitionCategory']?->full_name,
            'scope_label' => $context['scopeLabel'],
            'champion_category_id' => $context['champion']->id,
            'champion_category_name' => $context['champion']->name,
            'champion_description' => $context['champion']->description,
            'active_winner' => $target,
            'winner_name_revealed' => true,
            'revealed_winners' => $revealedByRank->sortKeys()->values()->all(),
            'show_score' => $this->showScore,
            'announcement_note' => trim($this->announcementNote),
        ];

        if ((int) $target['rank'] === 1) {
            $patch['confetti_seq'] = ((int) ($this->liveState['confetti_seq'] ?? 0)) + 1;
        }

        $this->liveState = $stateStore->update($this->eventner->id, $patch);
    }

    /**
     * Alur 2-tahap MC dalam satu tombol (Space):
     * 1) Jika gelar sedang tampil tapi nama masih rahasia -> langsung buka namanya.
     * 2) Jika tidak -> tampilkan gelar peringkat berikutnya dari bawah ke atas dulu.
     * 3) Jika semua peringkat sudah terbuka -> pindah ke Rekap Podium.
     */
    public function revealNext(ChampionVideotronState $stateStore, ChampionCalculator $calculator): void
    {
        $context = $this->currentContext();
        if (! $context['champion']) {
            return;
        }

        $winners = $this->computeWinners($context, $calculator);
        if (empty($winners)) {
            return;
        }

        $sameCategory = (int) ($this->liveState['champion_category_id'] ?? 0) === (int) $context['champion']->id
            && (int) ($this->liveState['competition_category_id'] ?? 0) === (int) $this->selectedCompetitionCategoryId
            && ($this->liveState['scope_label'] ?? null) === $context['scopeLabel'];

        if (
            $sameCategory
            && ($this->liveState['scene'] ?? '') === ChampionVideotronState::SCENE_REVEAL
            && ! ($this->liveState['winner_name_revealed'] ?? true)
            && ! empty($this->liveState['active_winner']['rank'])
        ) {
            $this->revealRank((int) $this->liveState['active_winner']['rank'], $stateStore, $calculator);

            return;
        }

        $revealedRanks = $sameCategory
            ? collect($this->liveState['revealed_winners'] ?? [])->pluck('rank')->map(fn ($r) => (int) $r)->all()
            : [];

        $next = collect($winners)
            ->sortByDesc('rank')
            ->first(fn ($w) => ! in_array((int) $w['rank'], $revealedRanks, true));

        if ($next) {
            $this->cueRankTitle((int) $next['rank'], $stateStore, $calculator);

            return;
        }

        $this->showRecap($stateStore, $calculator);
    }

    public function showRecap(ChampionVideotronState $stateStore, ChampionCalculator $calculator): void
    {
        $context = $this->currentContext();
        if (! $context['champion']) {
            return;
        }

        $sameCategory = (int) ($this->liveState['champion_category_id'] ?? 0) === (int) $context['champion']->id
            && (int) ($this->liveState['competition_category_id'] ?? 0) === (int) $this->selectedCompetitionCategoryId
            && ($this->liveState['scope_label'] ?? null) === $context['scopeLabel'];

        $revealed = $sameCategory ? ($this->liveState['revealed_winners'] ?? []) : [];
        if (empty($revealed)) {
            // Jangan otomatis membocorkan peringkat 5+ jika operator belum membukanya.
            $revealed = array_slice($this->computeWinners($context, $calculator), 0, 3);
        }

        $this->liveState = $stateStore->update($this->eventner->id, [
            'scene' => ChampionVideotronState::SCENE_RECAP,
            'competition_category_id' => $this->selectedCompetitionCategoryId ? (int) $this->selectedCompetitionCategoryId : null,
            'competition_category_name' => $context['competitionCategory']?->full_name,
            'scope_label' => $context['scopeLabel'],
            'champion_category_id' => $context['champion']->id,
            'champion_category_name' => $context['champion']->name,
            'champion_description' => $context['champion']->description,
            'active_winner' => null,
            'revealed_winners' => collect($revealed)->sortBy('rank')->values()->all(),
            'show_score' => $this->showScore,
            'announcement_note' => trim($this->announcementNote),
        ]);
    }

    public function hideRank(int $rank, ChampionVideotronState $stateStore): void
    {
        $revealed = collect($this->liveState['revealed_winners'] ?? [])
            ->reject(fn ($item) => (int) ($item['rank'] ?? 0) === $rank)
            ->sortBy('rank')
            ->values()
            ->all();

        $activeWinner = $this->liveState['active_winner'] ?? null;
        $scene = $this->liveState['scene'] ?? ChampionVideotronState::SCENE_STANDBY;

        if ($scene === ChampionVideotronState::SCENE_REVEAL && (int) ($activeWinner['rank'] ?? 0) === $rank) {
            $activeWinner = null;
            $scene = ChampionVideotronState::SCENE_CATEGORY_INTRO;
        }

        $this->liveState = $stateStore->update($this->eventner->id, [
            'scene' => $scene,
            'active_winner' => $activeWinner,
            'revealed_winners' => $revealed,
        ]);
    }

    public function triggerConfetti(ChampionVideotronState $stateStore): void
    {
        $this->liveState = $stateStore->triggerConfetti($this->eventner->id);
    }

    public function updatedShowScore(ChampionVideotronState $stateStore): void
    {
        $this->liveState = $stateStore->update($this->eventner->id, [
            'show_score' => $this->showScore,
        ], false);
    }

    public function saveAnnouncementNote(ChampionVideotronState $stateStore): void
    {
        $this->liveState = $stateStore->update($this->eventner->id, [
            'announcement_note' => trim($this->announcementNote),
        ], false);
    }

    public function clearRevealed(ChampionVideotronState $stateStore): void
    {
        $context = $this->currentContext();

        $this->liveState = $stateStore->update($this->eventner->id, [
            'scene' => $context['champion'] ? ChampionVideotronState::SCENE_CATEGORY_INTRO : ChampionVideotronState::SCENE_STANDBY,
            'active_winner' => null,
            'revealed_winners' => [],
        ]);
    }

    public function render(ChampionCalculator $calculator, ChampionVideotronState $stateStore)
    {
        $this->liveState = $stateStore->get($this->eventner->id);

        $competitionCategories = $this->competitionCategories();
        $context = $this->currentContext();
        $winners = $context['champion'] ? $this->computeWinners($context, $calculator) : [];

        $sameLiveCategory = $context['champion']
            && (int) ($this->liveState['champion_category_id'] ?? 0) === (int) $context['champion']->id
            && (int) ($this->liveState['competition_category_id'] ?? 0) === (int) $this->selectedCompetitionCategoryId
            && ($this->liveState['scope_label'] ?? null) === $context['scopeLabel'];

        $revealedRanks = $sameLiveCategory
            ? collect($this->liveState['revealed_winners'] ?? [])->pluck('rank')->map(fn ($r) => (int) $r)->all()
            : [];

        $nextToReveal = collect($winners)
            ->sortByDesc('rank')
            ->first(fn ($w) => ! in_array((int) $w['rank'], $revealedRanks, true));

        $pendingCueWinner = (
            $sameLiveCategory
            && ($this->liveState['scene'] ?? '') === ChampionVideotronState::SCENE_REVEAL
            && ! ($this->liveState['winner_name_revealed'] ?? true)
            && ! empty($this->liveState['active_winner'])
        ) ? $this->liveState['active_winner'] : null;

        return view('livewire.eventner.champion-category.videotron-operator', [
            'competitionCategories' => $competitionCategories,
            'scopes' => $context['scopes'],
            'selectedScope' => $context['selectedScope'],
            'championCategories' => $context['visibleChampionCategories'],
            'selectedChampion' => $context['champion'],
            'winners' => $winners,
            'revealedRanks' => $revealedRanks,
            'sameLiveCategory' => $sameLiveCategory,
            'nextToReveal' => $nextToReveal,
            'pendingCueWinner' => $pendingCueWinner,
            'videotronUrl' => route('event.videotron-juara', ['slug' => $this->eventner->slug]),
        ])->title('Operator Videotron Juara - ' . $this->eventner->nama_event);
    }

    private function competitionCategories(): Collection
    {
        return CompetitionCategory::where('eventner_id', $this->eventner->id)
            ->whereNotNull('parent_id')
            ->with('parent')
            ->withCount('registrations')
            ->orderBy('name')
            ->get();
    }

    private function syncSelectedChampionCategory(): void
    {
        $context = $this->currentContext();
        $visible = $context['visibleChampionCategories'];

        if ($this->selectedChampionCategoryId && $visible->contains('id', (int) $this->selectedChampionCategoryId)) {
            return;
        }

        if ($this->liveState['champion_category_id'] && $visible->contains('id', (int) $this->liveState['champion_category_id'])) {
            $this->selectedChampionCategoryId = (int) $this->liveState['champion_category_id'];

            return;
        }

        $this->selectedChampionCategoryId = $visible->first()?->id;
    }

    /**
     * @return array<string, mixed>
     */
    private function currentContext(): array
    {
        $competitionCategory = $this->selectedCompetitionCategoryId
            ? CompetitionCategory::where('eventner_id', $this->eventner->id)
                ->with('parent')
                ->find($this->selectedCompetitionCategoryId)
            : null;

        $rounds = $competitionCategory
            ? CompetitionRound::where('eventner_id', $this->eventner->id)
                ->where('competition_category_id', $competitionCategory->id)
                ->orderBy('sort_order')
                ->orderBy('name')
                ->get()
            : collect();

        $groups = $competitionCategory
            ? CompetitionGroup::where('eventner_id', $this->eventner->id)
                ->where('competition_category_id', $competitionCategory->id)
                ->orderBy('sort_order')
                ->orderBy('name')
                ->get()
            : collect();

        $scopes = $this->buildScopes($groups, $rounds);
        $selectedScope = $this->selectedScopeId
            ? $scopes->firstWhere('key', (string) $this->selectedScopeId)
            : null;

        $selectedRound = $selectedScope && $selectedScope['round_id'] !== ''
            ? $rounds->firstWhere('id', (int) $selectedScope['round_id'])
            : null;

        $selectedGroup = $selectedScope && $selectedScope['group_id'] !== ''
            ? $groups->firstWhere('id', (int) $selectedScope['group_id'])
            : null;

        $allChampions = ChampionCategory::with([
            'assessmentSubCategories.criterias',
            'assessmentSubCategories.category',
            'rankTitles',
            'tiebreakSubCategories.criterias',
            'tiebreakSubCategories.category',
            'criterias.subCategory.category',
            'tiebreakCriterias.subCategory.category',
        ])
            ->where('eventner_id', $this->eventner->id)
            ->orderBy('id')
            ->get();

        $visibleChampionCategories = $allChampions
            ->filter(fn ($champion) => $champion->isVisibleFor(
                $this->selectedCompetitionCategoryId,
                $selectedGroup?->id,
                $selectedRound?->id
            ))
            ->values();

        $champion = $this->selectedChampionCategoryId
            ? $visibleChampionCategories->firstWhere('id', (int) $this->selectedChampionCategoryId)
            : $visibleChampionCategories->first();

        return [
            'competitionCategory' => $competitionCategory,
            'scopes' => $scopes,
            'selectedScope' => $selectedScope,
            'selectedRound' => $selectedRound,
            'selectedGroup' => $selectedGroup,
            'scopeLabel' => $selectedScope['label'] ?? null,
            'visibleChampionCategories' => $visibleChampionCategories,
            'champion' => $champion,
        ];
    }

    /**
     * @param  array<string, mixed>  $context
     * @return array<int, array<string, mixed>>
     */
    private function computeWinners(array $context, ChampionCalculator $calculator): array
    {
        /** @var ChampionCategory|null $champion */
        $champion = $context['champion'];
        if (! $champion || ! $this->selectedCompetitionCategoryId) {
            return [];
        }

        $selectedRound = $context['selectedRound'];
        $selectedGroup = $context['selectedGroup'];

        $onlyRegistrationIds = null;
        if ($selectedRound && $selectedRound->isFinal()) {
            $onlyRegistrationIds = CompetitionRoundRegistration::where('eventner_id', $this->eventner->id)
                ->where('competition_round_id', $selectedRound->id)
                ->pluck('registration_id')
                ->all();

            if (empty($onlyRegistrationIds)) {
                return [];
            }
        }

        $ranked = $calculator->rankOrdered(
            $this->eventner,
            $champion->scoringCriteriaWeights($selectedRound?->id, $selectedGroup?->id),
            $champion->tiebreakCriteriaWeights($selectedRound?->id, $selectedGroup?->id),
            $this->selectedCompetitionCategoryId,
            $selectedGroup?->id,
            $onlyRegistrationIds,
            $selectedRound?->id,
        );

        $filtered = array_values(array_filter($ranked, fn ($row) => ($row['total'] ?? 0) > 0));
        $top = array_slice($filtered, 0, (int) $champion->quantity);

        $result = [];
        foreach ($top as $index => $row) {
            $rank = $index + 1;
            $reg = $row['registration'];
            $result[] = [
                'registration_id' => $reg->id,
                'rank' => $rank,
                'title' => $champion->titleForRank($rank) ?: 'Juara ' . $rank,
                'nama' => $reg->display_name,
                'urutan_tampil' => $reg->urutan_tampil,
                'total' => $row['total'],
            ];
        }

        return $result;
    }

    private function buildScopes(Collection $groups, Collection $rounds): Collection
    {
        $scopes = collect();
        $prelim = $rounds->first(fn ($r) => ! $r->isFinal());

        if ($groups->isNotEmpty()) {
            foreach ($groups as $group) {
                $scopes->push([
                    'key' => 'group:' . $group->id,
                    'label' => $group->name,
                    'group_id' => (string) $group->id,
                    'round_id' => $prelim ? (string) $prelim->id : '',
                    'icon' => 'ti-users-group',
                ]);
            }

            foreach ($rounds->filter(fn ($r) => $r->isFinal()) as $round) {
                $scopes->push([
                    'key' => 'round:' . $round->id,
                    'label' => $round->name,
                    'group_id' => '',
                    'round_id' => (string) $round->id,
                    'icon' => 'ti-trophy',
                ]);
            }

            return $scopes;
        }

        foreach ($rounds as $round) {
            $scopes->push([
                'key' => 'round:' . $round->id,
                'label' => $round->name,
                'group_id' => '',
                'round_id' => (string) $round->id,
                'icon' => $round->isFinal() ? 'ti-trophy' : 'ti-flag',
            ]);
        }

        return $scopes;
    }
}
