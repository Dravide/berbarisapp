<?php

namespace App\Livewire\Public;

use App\Models\Eventner;
use App\Services\ChampionVideotronState;
use Livewire\Attributes\Layout;
use Livewire\Component;

/**
 * Layar Videotron Pengumuman Juara (16:9 / 1920x1080).
 *
 * Dikendalikan secara langsung dari Panel Operator di
 * /eventner/champion-categories/videotron melalui state cache.
 */
#[Layout('layouts.videotron')]
class ChampionVideotron extends Component
{
    public Eventner $eventner;

    /** @var array<string, mixed> */
    public array $state = [];

    public function mount(ChampionVideotronState $stateStore, $slug = null): void
    {
        $resolved = app()->bound('current_eventner') ? app('current_eventner') : null;
        if ($resolved) {
            $this->eventner = $resolved;
        } else {
            $this->eventner = Eventner::approved()->where('slug', $slug)->firstOrFail();
        }

        $this->state = $stateStore->get($this->eventner->id);
    }

    public function refreshState(ChampionVideotronState $stateStore): void
    {
        $this->state = $stateStore->get($this->eventner->id);
    }

    public function render()
    {
        return view('livewire.public.champion-videotron')
            ->title('Videotron Pengumuman Juara - ' . $this->eventner->nama_event);
    }
}
