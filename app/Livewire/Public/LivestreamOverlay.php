<?php

namespace App\Livewire\Public;

use App\Models\CompetitionCategory;
use App\Models\Eventner;
use App\Models\LandingPartner;
use App\Models\Registration;
use App\Models\Sponsor;
use App\Models\VoteTransaction;
use Livewire\Component;
use Livewire\Attributes\Layout;

#[Layout('layouts.livestream')]
class LivestreamOverlay extends Component
{
    public $eventner;
    public $mode = 'full';
    public $categories = [];
    public $topVote = [];
    public $totalVoteCount = 0;
    public $overlaySetting = null;
    public $overlayComments = [];
    public $currentCommentIndex = 0;
    public $selectedCategoryId = null;
    public $selectedCategory = null;
    public $activeCategory = null;
    public $vipSpotlight = null;
    public $activeRegistration = null;
    public string $stageStatus = 'hidden';
    public string $stageBreakLabel = '';
    public array $sponsorLogos = [];

    protected $queryString = [
        'mode' => ['except' => 'full'],
        'selectedCategoryId' => ['except' => null],
    ];

    protected $allowedModes = [
        'full',
        'greenscreen',
        'vote',
        'comments',
        'category',
        'kegiatan',
        'sponsor',
        'custom',
        'vertical-full',
        'vertical-greenscreen',
        'vertical-vote',
        'vertical-break',
    ];

    public function mount($slug = null)
    {
        $resolved = app()->bound('current_eventner') ? app('current_eventner') : null;
        if ($resolved) {
            $this->eventner = $resolved;
        } else {
            $this->eventner = Eventner::approved()->where('slug', $slug)->firstOrFail();
        }

        // Validate mode
        if (!in_array($this->mode, $this->allowedModes)) {
            $this->mode = 'full';
        }

        // Load competition categories (except greenscreen + comments mode)
        if (!in_array($this->mode, ['greenscreen', 'comments', 'vertical-greenscreen'])) {
            $this->loadCategories();
        }

        // Resolve kategori untuk mode category
        if ($this->mode === 'category') {
            if (!$this->selectedCategoryId && $this->categories->isNotEmpty()) {
                $this->selectedCategoryId = $this->categories->first()->id;
            }
            if ($this->selectedCategoryId) {
                $this->selectedCategory = $this->categories->firstWhere('id', $this->selectedCategoryId);
            }
        }

        // Load overlay settings (full, custom, greenscreen, comments, vertical modes)
        if (in_array($this->mode, ['full', 'custom', 'greenscreen', 'comments', 'vertical-full', 'vertical-greenscreen', 'vertical-vote', 'vertical-break'])) {
            $this->overlaySetting = \App\Models\OverlaySetting::where('eventner_id', $this->eventner->id)->first();
        }

        // Resolve active category filter & stage state for full, greenscreen, and vertical modes
        if (in_array($this->mode, ['full', 'vertical-full', 'vertical-vote'])) {
            $this->resolveActiveCategory();
            $this->resolveStageState();
        } elseif (in_array($this->mode, ['greenscreen', 'vertical-greenscreen', 'vertical-break'])) {
            $this->resolveStageState();
        }

        // Load vote data for modes that need it
        if (in_array($this->mode, ['vote', 'custom', 'comments'])) {
            $this->loadVoteData();
        } elseif (in_array($this->mode, ['full', 'vertical-full', 'vertical-vote'])) {
            $this->loadVoteData($this->activeCategory?->id);
        }

        // Load vote data per kategori untuk mode category
        if ($this->mode === 'category') {
            $this->loadVoteData($this->selectedCategoryId);
        }

        // Load comments for full + comments + custom + vertical modes
        if (in_array($this->mode, ['comments', 'custom', 'greenscreen', 'vertical-greenscreen'])) {
            $this->loadComments();
        } elseif (in_array($this->mode, ['full', 'vertical-full'])) {
            $this->loadComments($this->activeCategory?->id);
        }

        if ($this->mode === 'comments') {
            $this->overlaySetting = \App\Models\OverlaySetting::where('eventner_id', $this->eventner->id)->first();
            $this->loadVipSpotlight();
        } elseif (in_array($this->mode, ['full', 'vertical-full'])) {
            $this->loadVipSpotlight($this->activeCategory?->id);
        }

        // Load comments per kategori untuk mode category
        if ($this->mode === 'category') {
            $this->loadComments($this->selectedCategoryId);
        }

        // Load sponsors for sponsor & vertical-break modes
        if (in_array($this->mode, ['sponsor', 'vertical-break'])) {
            $this->loadSponsors();
        }
    }

    private function loadSponsors(): void
    {
        $event = Sponsor::where('eventner_id', $this->eventner->id)
            ->where('is_active', true)
            ->orderBy('sort_order')
            ->get()
            ->map(fn ($s) => ['name' => $s->name, 'logo' => $s->logo, 'type' => $s->type]);

        $platform = LandingPartner::where('is_active', true)
            ->orderBy('sort_order')
            ->get()
            ->map(fn ($p) => ['name' => $p->name, 'logo' => $p->logo, 'type' => $p->type]);

        $this->sponsorLogos = $event->merge($platform)->values()->all();
    }

    private function loadCategories(): void
    {
        $this->categories = CompetitionCategory::where('eventner_id', $this->eventner->id)
            ->whereNotNull('parent_id')
            ->with('parent')
            ->withCount('registrations')
            ->orderBy('name')
            ->get();
    }

    private function resolveActiveCategory(): void
    {
        $this->overlaySetting = \App\Models\OverlaySetting::where('eventner_id', $this->eventner->id)->first();
        $activeId = $this->overlaySetting?->active_category_id;
        $this->activeCategory = $activeId ? $this->categories->firstWhere('id', $activeId) : null;
    }

    private function resolveStageState(): void
    {
        if (!$this->overlaySetting) {
            $this->overlaySetting = \App\Models\OverlaySetting::where('eventner_id', $this->eventner->id)->first();
        }

        $this->stageStatus = $this->overlaySetting?->stage_status ?: 'hidden';
        $this->stageBreakLabel = $this->overlaySetting?->stage_break_label ?: 'Sedang Istirahat — Sesi berikutnya segera dimulai';

        $regId = $this->overlaySetting?->active_registration_id;
        $activeCatId = $this->overlaySetting?->active_category_id;
        if ($this->stageStatus === 'performing' && $regId && $activeCatId) {
            $this->activeRegistration = Registration::where('eventner_id', $this->eventner->id)
                ->where('competition_category_id', $activeCatId)
                ->where('id', $regId)
                ->with('competitionCategory.parent')
                ->withSum(['voteTransactions as total_votes' => fn ($q) => $q->where('status', 'PAID')], 'votes_earned')
                ->first();
        } else {
            $this->activeRegistration = null;
        }
    }

    public function switchCategory($categoryId)
    {
        $this->selectedCategoryId = $categoryId;
        $this->selectedCategory = $this->categories->firstWhere('id', $categoryId);
        $this->loadVoteData($this->selectedCategoryId);
        $this->loadComments($this->selectedCategoryId);
    }

    public function refreshVoteData()
    {
        if (!in_array($this->mode, ['greenscreen', 'comments', 'vertical-greenscreen'])) {
            $this->loadCategories();
        }
        if (in_array($this->mode, ['full', 'vertical-full'])) {
            $this->resolveActiveCategory();
            $this->resolveStageState();
            $this->loadVoteData($this->activeCategory?->id);
            $this->loadComments($this->activeCategory?->id);
            $this->loadVipSpotlight($this->activeCategory?->id);
            return;
        }
        if ($this->mode === 'vertical-vote') {
            $this->resolveActiveCategory();
            $this->resolveStageState();
            $this->loadVoteData($this->activeCategory?->id);
            return;
        }
        if ($this->mode === 'vertical-break') {
            $this->overlaySetting = \App\Models\OverlaySetting::where('eventner_id', $this->eventner->id)->first();
            $this->resolveStageState();
            $this->loadSponsors();
            return;
        }
        if (in_array($this->mode, ['greenscreen', 'vertical-greenscreen'])) {
            $this->overlaySetting = \App\Models\OverlaySetting::where('eventner_id', $this->eventner->id)->first();
            $this->resolveStageState();
            $this->loadComments();
            return;
        }
        if (in_array($this->mode, ['vote', 'custom', 'comments'])) {
            $this->loadVoteData();
        }
        if (in_array($this->mode, ['comments', 'custom', 'greenscreen'])) {
            $this->loadComments();
        }
        if ($this->mode === 'comments') {
            $this->overlaySetting = \App\Models\OverlaySetting::where('eventner_id', $this->eventner->id)->first();
            $this->loadVipSpotlight();
        }
        if ($this->mode === 'category') {
            $this->loadVoteData($this->selectedCategoryId);
            $this->loadComments($this->selectedCategoryId);
        }
    }

    private function loadVipSpotlight($categoryId = null): void
    {
        $fancamEnabled = $this->overlaySetting ? (bool) $this->overlaySetting->enable_vote_fancam : false;

        $vip = \App\Models\VoteTransaction::where('eventner_id', $this->eventner->id)
            ->where('status', 'PAID')
            ->where('votes_earned', '>', 50)
            ->where(function ($q) {
                $q->where(function ($c) {
                    $c->whereNotNull('comment')->where('comment', '!=', '');
                })->orWhere(function ($p) {
                    $p->whereNotNull('photo_path')->where('photo_hidden', false);
                });
            })
            ->when($categoryId, fn ($q) => $q->whereHas('registration', fn ($r) => $r->where('competition_category_id', $categoryId)))
            ->with('registration')
            ->orderByDesc('paid_at')
            ->orderByDesc('id')
            ->first();

        if ($vip) {
            $arr = $vip->toArray();
            if (!$fancamEnabled || $vip->photo_hidden) {
                $arr['photo_path'] = null;
            }
            $this->vipSpotlight = $arr;
        } else {
            $this->vipSpotlight = null;
        }
    }

    private function loadComments($categoryId = null)
    {
        $this->overlayComments = \App\Models\VoteTransaction::where('eventner_id', $this->eventner->id)
            ->where('status', 'PAID')
            ->whereNotNull('comment')
            ->where('comment', '!=', '')
            ->when($categoryId, fn ($q) => $q->whereHas('registration', fn ($r) => $r->where('competition_category_id', $categoryId)))
            ->with('registration')
            ->orderByDesc('paid_at')
            ->limit(50)
            ->get()
            ->toArray();
    }

    private function loadVoteData($categoryId = null)
    {
        $this->topVote = Registration::where('eventner_id', $this->eventner->id)
            ->when($categoryId, fn ($q) => $q->where('competition_category_id', $categoryId))
            ->withSum(['voteTransactions as total_votes' => function ($q) {
                $q->where('status', 'PAID');
            }], 'votes_earned')
            ->orderByDesc('total_votes')
            ->limit(10)
            ->get()
            ->toArray();

        $this->totalVoteCount = VoteTransaction::where('eventner_id', $this->eventner->id)
            ->where('status', 'PAID')
            ->when($categoryId, fn ($q) => $q->whereHas('registration', fn ($r) => $r->where('competition_category_id', $categoryId)))
            ->sum('votes_earned');
    }

    public function render()
    {
        $categoriesData = $this->categories;
        $topVoteData = $this->topVote;

        $totalParticipants = 0;
        if ($categoriesData) {
            foreach ($categoriesData as $cat) {
                $totalParticipants += $cat->registrations_count ?? 0;
            }
        }

        $voteUrl = event_url($this->eventner, 'vote');
        $qrCategoryId = in_array($this->mode, ['full', 'vertical-full', 'vertical-vote'])
            ? $this->activeCategory?->id
            : ($this->mode === 'category' ? $this->selectedCategoryId : null);

        if ($qrCategoryId) {
            $voteUrl .= '?selectedCategoryId=' . $qrCategoryId;
        }

        $voteQrUri = qr_data_uri($voteUrl, 6, 'M');

        return view('livewire.public.livestream-overlay', [
            'categoriesData' => $categoriesData,
            'topVoteData' => $topVoteData,
            'totalParticipants' => $totalParticipants,
            'overlaySetting' => $this->overlaySetting,
            'overlayComments' => $this->overlayComments,
            'selectedCategory' => $this->selectedCategory,
            'activeCategory' => $this->activeCategory,
            'vipSpotlight' => $this->vipSpotlight,
            'activeRegistration' => $this->activeRegistration,
            'stageStatus' => $this->stageStatus,
            'stageBreakLabel' => $this->stageBreakLabel,
            'voteUrl' => $voteUrl,
            'voteQrUri' => $voteQrUri,
        ])->title('Livestream Overlay - ' . $this->eventner->nama_event);
    }
}
