<?php

namespace App\Livewire\Eventner\CommandCenter;

use App\Livewire\Concerns\MelaporKePengguna;
use App\Models\Registration;
use App\Services\EventCommandCenterService;
use Illuminate\Support\Facades\Auth;
use Livewire\Attributes\Layout;
use Livewire\Component;

#[Layout('layouts.admin')]
class Index extends Component
{
    use MelaporKePengguna;

    public $eventner;
    public string $categoryId = '';
    public string $stageFilter = 'all';
    public string $search = '';
    public bool $autoRefresh = true;

    public function mount(): void
    {
        $this->eventner = Auth::user()->eventner;

        if (! $this->eventner) {
            abort(403, 'Anda belum memiliki data Event terdaftar.');
        }
    }

    public function setStageFilter(string $stage): void
    {
        $allowed = ['all', 'belum_hadir', 'dp1', 'dp2', 'nilai_belum_lengkap', 'selesai'];
        $this->stageFilter = in_array($stage, $allowed, true) ? $stage : 'all';
    }

    public function toggleAutoRefresh(): void
    {
        $this->autoRefresh = ! $this->autoRefresh;
    }

    public function resetFilters(): void
    {
        $this->categoryId = '';
        $this->stageFilter = 'all';
        $this->search = '';
    }

    /**
     * Aksi cepat panitia untuk menandai atau membatalkan kehadiran daftar ulang langsung dari Pusat Kendali Hari H.
     */
    public function toggleDaftarUlang(int $registrationId): void
    {
        $registration = Registration::where('eventner_id', $this->eventner->id)
            ->findOrFail($registrationId);

        $registration->update([
            'daftar_ulang_at' => $registration->daftar_ulang_at ? null : now(),
        ]);

        $this->toast(
            $registration->daftar_ulang_at
                ? "{$registration->display_name} ditandai sudah daftar ulang."
                : "Status daftar ulang {$registration->display_name} dibatalkan."
        );
    }

    public function render(EventCommandCenterService $service)
    {
        $catId = $this->categoryId !== '' ? (int) $this->categoryId : null;
        $snapshot = $service->snapshot($this->eventner, $catId, $this->stageFilter, $this->search);

        return view('livewire.eventner.command-center.index', [
            'snapshot' => $snapshot,
            'mcUrl' => $this->eventner->dpMcUrl(),
            'dp1Url' => $this->eventner->dpPosUrl('dp1'),
            'dp2Url' => $this->eventner->dpPosUrl('dp2'),
            'scanUrl' => $this->eventner->daftarUlangScanUrl(),
        ])->title('Pusat Kendali Hari H - ' . $this->eventner->nama_event);
    }
}
