<?php

namespace App\Livewire\Eventner\Livestream;

use App\Models\Eventner;
use App\Traits\FeatureGatedComponent;
use App\Models\OverlaySetting;
use App\Models\VoteTransaction;
use App\Models\Registration;
use App\Models\CompetitionCategory;
use Livewire\Component;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;
use Illuminate\Support\Facades\Auth;

#[Layout('layouts.admin')]
#[Title('Livestream Overlay')]
class Manage extends Component
{
    use FeatureGatedComponent;

    protected string $requiredFeature = 'livestream';

    public $eventner;
    public $overlaySetting;
    public $totalVoteCount = 0;
    public $totalParticipants = 0;
    public $categories = [];

    // Toggle booleans for overlay components
    public $show_header = true;
    public $show_vote_leaderboard = true;
    public $show_kegiatan = true;
    public $show_footer = true;
    public $marquee_text = '';
    public $components = [];
    public $active_category_id = null;
    public $active_registration_id = null;
    public string $stage_status = 'hidden';
    public string $stage_break_label = 'Sedang Istirahat — Sesi berikutnya segera dimulai';
    public string $stageSearch = '';
    public $registrations = [];
    public $enable_vote_fancam = false;

    public function mount()
    {
        $this->bootFeatureGate();
        $this->eventner = Auth::user()->eventner;

        if (!$this->eventner) {
            abort(403, 'Anda belum memiliki data Event terdaftar.');
        }

        $this->loadSettings();
        $this->loadStats();
    }

    private function loadStats()
    {
        $this->totalVoteCount = VoteTransaction::where('eventner_id', $this->eventner->id)
            ->where('status', 'PAID')
            ->sum('votes_earned');

        $categories = CompetitionCategory::where('eventner_id', $this->eventner->id)
            ->whereNotNull('parent_id')
            ->with('parent')
            ->withCount('registrations')
            ->get();

        $this->categories = $categories;
        $this->totalParticipants = 0;
        foreach ($categories as $cat) {
            $this->totalParticipants += $cat->registrations_count ?? 0;
        }

        $this->loadRegistrations();
    }

    private function loadRegistrations(): void
    {
        if (!$this->active_category_id) {
            $this->registrations = collect();
            return;
        }

        $this->registrations = Registration::where('eventner_id', $this->eventner->id)
            ->where('competition_category_id', $this->active_category_id)
            ->with('competitionCategory.parent')
            ->orderBy('nama_sekolah')
            ->get();
    }

    private function loadSettings()
    {
        $this->overlaySetting = OverlaySetting::firstOrCreate(
            ['eventner_id' => $this->eventner->id],
            [
                'show_header' => true,
                'show_vote_leaderboard' => true,
                'show_kegiatan' => true,
                'show_footer' => true,
                'marquee_text' => null,
                'components' => [],
            ]
        );

        $this->show_header = $this->overlaySetting->show_header;
        $this->show_vote_leaderboard = $this->overlaySetting->show_vote_leaderboard;
        $this->show_kegiatan = $this->overlaySetting->show_kegiatan;
        $this->show_footer = $this->overlaySetting->show_footer;
        $this->marquee_text = $this->overlaySetting->marquee_text ?? '';
        $this->active_category_id = $this->overlaySetting->active_category_id;
        $this->active_registration_id = $this->overlaySetting->active_registration_id;
        $this->stage_status = $this->overlaySetting->stage_status ?: 'hidden';
        $this->stage_break_label = $this->overlaySetting->stage_break_label ?: 'Sedang Istirahat — Sesi berikutnya segera dimulai';
        $this->enable_vote_fancam = (bool) ($this->overlaySetting->enable_vote_fancam ?? false);
    }

    public function setStageStatus(string $status): void
    {
        if (!in_array($status, ['performing', 'break', 'hidden'], true)) {
            return;
        }
        $this->overlaySetting->update(['stage_status' => $status]);
        $this->stage_status = $status;
    }

    public function saveBreakLabel(?string $preset = null): void
    {
        if ($preset !== null) {
            $this->stage_break_label = $preset;
        }
        $label = trim($this->stage_break_label) ?: 'Sedang Istirahat — Sesi berikutnya segera dimulai';
        $this->stage_break_label = $label;
        $this->overlaySetting->update([
            'stage_status' => 'break',
            'stage_break_label' => $label,
        ]);
        $this->stage_status = 'break';
    }

    public function setActiveRegistration($registrationId = null): void
    {
        $validId = null;
        if ($registrationId !== null && $registrationId !== '' && $this->active_category_id) {
            $exists = Registration::where('eventner_id', $this->eventner->id)
                ->where('competition_category_id', $this->active_category_id)
                ->where('id', (int) $registrationId)
                ->exists();
            if ($exists) {
                $validId = (int) $registrationId;
            }
        }

        $nextStatus = $validId ? 'performing' : 'hidden';
        $this->overlaySetting->update([
            'active_registration_id' => $validId,
            'stage_status' => $nextStatus,
        ]);
        $this->active_registration_id = $validId;
        $this->stage_status = $nextStatus;
    }

    public function nextRegistration(): void
    {
        $this->loadRegistrations();
        if ($this->registrations->isEmpty()) {
            return;
        }

        $ids = $this->registrations->pluck('id')->values()->all();
        $idx = array_search((int) $this->active_registration_id, $ids, true);
        $nextId = ($idx === false || $idx + 1 >= count($ids)) ? $ids[0] : $ids[$idx + 1];

        $this->setActiveRegistration($nextId);
    }

    public function toggleFancam()
    {
        $next = ! $this->enable_vote_fancam;
        $this->overlaySetting->update(['enable_vote_fancam' => $next]);
        $this->enable_vote_fancam = $next;
    }

    public function setActiveCategory($categoryId = null)
    {
        $validId = null;
        if ($categoryId !== null && $categoryId !== '') {
            $exists = CompetitionCategory::where('eventner_id', $this->eventner->id)
                ->whereNotNull('parent_id')
                ->where('id', (int) $categoryId)
                ->exists();
            if ($exists) {
                $validId = (int) $categoryId;
            }
        }

        $updates = ['active_category_id' => $validId];
        if ((int) $this->active_category_id !== (int) $validId) {
            $updates['active_registration_id'] = null;
            $this->active_registration_id = null;
            if ($this->stage_status === 'performing') {
                $updates['stage_status'] = 'hidden';
                $this->stage_status = 'hidden';
            }
        }

        $this->overlaySetting->update($updates);
        $this->active_category_id = $validId;
        $this->loadStats();
    }

    public function saveSettings()
    {
        $this->overlaySetting->update([
            'show_header' => $this->show_header,
            'show_vote_leaderboard' => $this->show_vote_leaderboard,
            'show_kegiatan' => $this->show_kegiatan,
            'show_footer' => $this->show_footer,
            'marquee_text' => $this->marquee_text,
        ]);

        session()->flash('success', 'Pengaturan overlay berhasil disimpan.');
        $this->loadStats();
    }

    public function render()
    {
        return view('livewire.eventner.livestream.manage');
    }
}
