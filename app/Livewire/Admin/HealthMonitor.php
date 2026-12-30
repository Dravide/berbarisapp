<?php

namespace App\Livewire\Admin;

use App\Livewire\Concerns\MelaporKePengguna;
use App\Models\Eventner;
use App\Services\EventReadinessService;
use App\Support\InAppNotifier;
use Carbon\Carbon;
use Livewire\Attributes\Layout;
use Livewire\Component;

#[Layout('layouts.admin')]
class HealthMonitor extends Component
{
    use MelaporKePengguna;

    public string $window = 'upcoming_30';
    public string $healthFilter = 'all';
    public string $search = '';
    public ?int $selectedEventnerId = null;

    public function setHealthFilter(string $status): void
    {
        $allowed = ['all', 'kritis', 'perhatian', 'siap'];
        $this->healthFilter = in_array($status, $allowed, true) ? $status : 'all';
    }

    public function resetFilters(): void
    {
        $this->window = 'all';
        $this->healthFilter = 'all';
        $this->search = '';
    }

    public function openDetail(int $eventnerId): void
    {
        $this->selectedEventnerId = $eventnerId;
    }

    public function closeDetail(): void
    {
        $this->selectedEventnerId = null;
    }

    /**
     * Kirim notifikasi pengingat in-app kepada Eventner berisi ringkasan blocker kritis.
     */
    public function sendReminder(int $eventnerId, EventReadinessService $service): void
    {
        $eventner = Eventner::with(['user', 'saasPlan.features'])->findOrFail($eventnerId);
        $report = $service->evaluate($eventner);

        $blockerLabels = collect($report['blockers'])
            ->pluck('label')
            ->take(3)
            ->implode(', ');

        $body = $blockerLabels !== ''
            ? "Kesiapan event {$eventner->nama_event} saat ini {$report['score']}%. Prioritas yang perlu dilengkapi: {$blockerLabels}."
            : "Kesiapan event {$eventner->nama_event} saat ini {$report['score']}%. Periksa kembali kelengkapan persiapan sebelum hari pelaksanaan.";

        InAppNotifier::notifyEventner(
            $eventner,
            'Pengingat Kesiapan Event dari Admin',
            $body,
            route('eventner.readiness.index'),
            'ti-list-check',
            $report['status'] === 'kritis' ? 'danger' : 'warning',
            'readiness_reminder',
        );

        $this->toast("Pengingat kesiapan berhasil dikirim ke panitia {$eventner->nama_event}.");
    }

    public function render(EventReadinessService $service)
    {
        $today = now()->toDateString();

        $eventners = Eventner::query()
            ->with(['user', 'saasPlan.features'])
            ->where('status', 'approved')
            ->when(trim($this->search) !== '', function ($q) {
                $needle = '%' . trim($this->search) . '%';
                $q->where(function ($w) use ($needle) {
                    $w->where('nama_event', 'like', $needle)
                        ->orWhere('diselenggarakan_oleh', 'like', $needle)
                        ->orWhere('lokasi', 'like', $needle)
                        ->orWhereHas('user', fn ($u) => $u->where('name', 'like', $needle)->orWhere('email', 'like', $needle));
                });
            })
            ->when($this->window === 'today', function ($q) use ($today) {
                $q->whereDate('tanggal', '<=', $today)
                    ->where(function ($w) use ($today) {
                        $w->whereDate('tanggal_akhir', '>=', $today)
                            ->orWhere(function ($s) use ($today) {
                                $s->whereNull('tanggal_akhir')->whereDate('tanggal', '=', $today);
                            });
                    });
            })
            ->when($this->window === 'urgent_7', function ($q) use ($today) {
                $q->whereBetween('tanggal', [$today, now()->addDays(7)->toDateString()]);
            })
            ->when($this->window === 'upcoming_30', function ($q) use ($today) {
                $q->whereBetween('tanggal', [$today, now()->addDays(30)->toDateString()]);
            })
            ->when($this->window === 'all_active', function ($q) use ($today) {
                $q->where(function ($w) use ($today) {
                    $w->whereDate('tanggal', '>=', $today)
                        ->orWhereDate('tanggal_akhir', '>=', $today)
                        ->orWhereNull('tanggal');
                });
            })
            ->orderByRaw('CASE WHEN tanggal IS NULL THEN 1 ELSE 0 END, tanggal ASC')
            ->get();

        $reports = $service->evaluateMany($eventners);

        $allEvaluated = $eventners->map(function (Eventner $eventner) use ($reports) {
            $report = $reports->get($eventner->id);

            return [
                'eventner' => $eventner,
                'report' => $report,
                'date_label' => $eventner->tanggal ? Carbon::parse($eventner->tanggal)->translatedFormat('d M Y') : 'Belum dijadwalkan',
            ];
        })->sortBy(function (array $row) {
            $statusRank = match ($row['report']['status']) {
                'kritis' => 0,
                'perhatian' => 1,
                default => 2,
            };
            $days = $row['report']['days_until_event'];
            $daysRank = $days === null ? 9999 : ($days < 0 ? 5000 + abs($days) : $days);

            return [$statusRank, $daysRank, $row['report']['score']];
        })->values();

        $summary = [
            'total' => $allEvaluated->count(),
            'kritis' => $allEvaluated->filter(fn (array $r) => $r['report']['status'] === 'kritis')->count(),
            'perhatian' => $allEvaluated->filter(fn (array $r) => $r['report']['status'] === 'perhatian')->count(),
            'siap' => $allEvaluated->filter(fn (array $r) => $r['report']['status'] === 'siap')->count(),
            'urgent_window' => $allEvaluated->filter(fn (array $r) => in_array($r['report']['event_phase'], ['berlangsung', 'mendesak'], true))->count(),
        ];

        $rows = $allEvaluated
            ->when($this->healthFilter !== 'all', fn ($c) => $c->filter(fn (array $r) => $r['report']['status'] === $this->healthFilter))
            ->values();

        $selectedDetail = null;
        if ($this->selectedEventnerId) {
            $selectedDetail = $allEvaluated->first(fn (array $r) => (int) $r['eventner']->id === (int) $this->selectedEventnerId);
            if (! $selectedDetail) {
                $ev = Eventner::with(['user', 'saasPlan.features'])->find($this->selectedEventnerId);
                if ($ev) {
                    $selectedDetail = [
                        'eventner' => $ev,
                        'report' => $service->evaluate($ev),
                        'date_label' => $ev->tanggal ? Carbon::parse($ev->tanggal)->translatedFormat('d M Y') : 'Belum dijadwalkan',
                    ];
                }
            }
        }

        return view('livewire.admin.health-monitor', [
            'rows' => $rows,
            'summary' => $summary,
            'selectedDetail' => $selectedDetail,
        ])->title('Radar Kesehatan Event - ' . app_name());
    }
}
