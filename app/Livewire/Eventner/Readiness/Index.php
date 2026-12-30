<?php

namespace App\Livewire\Eventner\Readiness;

use App\Services\EventReadinessService;
use Illuminate\Support\Facades\Auth;
use Livewire\Attributes\Layout;
use Livewire\Component;

#[Layout('layouts.admin')]
class Index extends Component
{
    public $eventner;
    public string $activeFilter = 'all';

    public function mount(): void
    {
        $this->eventner = Auth::user()->eventner;

        if (! $this->eventner) {
            abort(403, 'Anda belum memiliki data Event terdaftar.');
        }
    }

    public function setFilter(string $filter): void
    {
        $allowed = ['all', 'incomplete', 'critical', 'publikasi', 'pendaftaran', 'penilaian', 'hari_h', 'tambahan'];
        $this->activeFilter = in_array($filter, $allowed, true) ? $filter : 'all';
    }

    public function render(EventReadinessService $service)
    {
        $this->eventner->refresh();
        $report = $service->evaluate($this->eventner);

        $stages = collect($report['stages'])
            ->map(function (array $stage) {
                $items = collect($stage['items'])
                    ->when($this->activeFilter === 'incomplete', fn ($c) => $c->filter(fn (array $i) => in_array($i['status'], ['todo', 'partial'], true)))
                    ->when($this->activeFilter === 'critical', fn ($c) => $c->filter(fn (array $i) => $i['severity'] === 'critical' && $i['status'] !== 'na'))
                    ->values()
                    ->all();

                $stage['filtered_items'] = $items;

                return $stage;
            })
            ->when(
                in_array($this->activeFilter, ['publikasi', 'pendaftaran', 'penilaian', 'hari_h', 'tambahan'], true),
                fn ($c) => $c->where('key', $this->activeFilter)
            )
            ->filter(fn (array $stage) => count($stage['filtered_items']) > 0 || $this->activeFilter === 'all')
            ->values()
            ->all();

        return view('livewire.eventner.readiness.index', [
            'report' => $report,
            'filteredStages' => $stages,
        ])->title('Kesiapan Event - ' . $this->eventner->nama_event);
    }
}
