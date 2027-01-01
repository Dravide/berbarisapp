<?php

namespace App\Livewire\Public\Dp;

use App\Models\CompetitionCategory;
use App\Models\Eventner;
use App\Models\Registration;
use App\Services\SquadCallNotifier;
use Livewire\Attributes\Layout;
use Livewire\Component;

#[Layout('layouts.frontend')]
class McBoard extends Component
{
    public Eventner $eventner;
    public string $selectedCategoryId = '';
    public string $search = '';
    public bool $showWaiting = false;

    /** ID peserta yang dipilih manual oleh MC untuk disorot di kartu utama. */
    public ?int $pinnedRegistrationId = null;

    /** ID peserta yang sudah ditandai MC sebagai selesai dipanggil tampil. */
    public array $calledIds = [];

    /** Hasil tombol Panggil Bersiap Tampil: id => 'ok'|'none'. */
    public array $callResults = [];

    public function callStandby(int $regId): void
    {
        $reg = Registration::where('eventner_id', $this->eventner->id)->findOrFail($regId);

        $result = app(SquadCallNotifier::class)->callStandby($reg);

        $this->callResults[$regId] = $result['sent'] > 0 ? 'ok' : 'none';
    }

    /** Modal zoom foto pasukan dari Pos DP. */
    public ?string $zoomPhotoUrl = null;
    public string $zoomPhotoTitle = '';

    public function mount(string $token): void
    {
        $eventner = Eventner::where('dp_token', $token)->firstOrFail();
        if (app()->bound('current_eventner')) {
            $bound = app('current_eventner');
            abort_if($bound && (int) $bound->id !== (int) $eventner->id, 404);
        }

        $this->eventner = $eventner;
    }

    public function pinRegistration(int $regId): void
    {
        $this->pinnedRegistrationId = $regId;
    }

    public function toggleCalled(int $regId): void
    {
        if (in_array($regId, $this->calledIds, true)) {
            $this->calledIds = array_values(array_diff($this->calledIds, [$regId]));
        } else {
            $this->calledIds[] = $regId;
            if ($this->pinnedRegistrationId === $regId) {
                $this->pinnedRegistrationId = null;
            }
        }
    }

    public function resetCalled(): void
    {
        $this->calledIds = [];
        $this->pinnedRegistrationId = null;
    }

    public function openZoom(string $url, string $title): void
    {
        $this->zoomPhotoUrl = $url;
        $this->zoomPhotoTitle = $title;
    }

    public function closeZoom(): void
    {
        $this->zoomPhotoUrl = null;
        $this->zoomPhotoTitle = '';
    }

    public function render()
    {
        $dp1Role = $this->eventner->dpPosRole('dp1');

        $categories = CompetitionCategory::where('eventner_id', $this->eventner->id)
            ->whereNotNull('parent_id')
            ->with('parent')
            ->orderBy('name')
            ->get();

        $registrations = Registration::with(['participants', 'competitionCategory.parent', 'barrack'])
            ->where('eventner_id', $this->eventner->id)
            ->where('status_berkas', '!=', 'dibatalkan')
            ->when($this->selectedCategoryId !== '', fn ($q) => $q->where('competition_category_id', $this->selectedCategoryId))
            ->when(trim($this->search) !== '', function ($q) {
                $needle = '%' . trim($this->search) . '%';
                $q->where(function ($w) use ($needle) {
                    $w->where('nama_sekolah', 'like', $needle)
                        ->orWhere('label_pasukan', 'like', $needle)
                        ->orWhere('danton_nama', 'like', $needle)
                        ->orWhere('nama_pelatih', 'like', $needle)
                        ->orWhere('urutan_tampil', 'like', $needle);
                });
            })
            ->orderByRaw('CASE WHEN urutan_tampil IS NULL THEN 1 ELSE 0 END, urutan_tampil ASC, nama_sekolah ASC')
            ->get();

        // Petakan status DP 1 & DP 2 mengikuti pengaturan peran pos event ini.
        $enriched = $registrations->map(function (Registration $reg) use ($dp1Role) {
            $dp1At = $dp1Role === 'absen' ? $reg->dp2_at : $reg->dp1_at;
            $dp2At = $dp1Role === 'absen' ? $reg->dp1_at : $reg->dp2_at;
            $dp1Done = (bool) $dp1At;
            $dp2Done = (bool) $dp2At;
            $isCalled = in_array($reg->id, $this->calledIds, true);

            $hadirAnggota = $reg->participants->where('dp2_status', 'hadir')->count();
            $cadangan = $reg->participants->where('dp2_status', 'cadangan')->count();
            $dantonHadir = ($reg->dp2_danton_status ?: 'hadir') === 'hadir';
            $totalPasukan = $reg->participants->count() + 1;
            $totalHadir = $hadirAnggota + ($dantonHadir ? 1 : 0);

            return (object) [
                'reg' => $reg,
                'dp1_done' => $dp1Done,
                'dp2_done' => $dp2Done,
                'dp1_at' => $dp1At,
                'dp2_at' => $dp2At,
                'is_called' => $isCalled,
                'total_hadir' => $totalHadir,
                'total_pasukan' => $totalPasukan,
                'cadangan' => $cadangan,
                'danton_hadir' => $dantonHadir,
            ];
        });

        // Sudah masuk DP 2 (siap / sedang tampil) yang belum ditandai selesai dipanggil MC
        $readyDp2 = $enriched->filter(fn ($i) => $i->dp2_done && ! $i->is_called)->values();
        // Sudah masuk DP 1 tetapi belum DP 2 (akan tampil berikutnya)
        $upcomingDp1 = $enriched->filter(fn ($i) => $i->dp1_done && ! $i->dp2_done && ! $i->is_called)->values();
        // Sudah ditandai MC selesai dipanggil tampil
        $calledList = $enriched->filter(fn ($i) => $i->is_called)->values();
        // Belum masuk DP 1 maupun DP 2
        $waitingList = $enriched->filter(fn ($i) => ! $i->dp1_done && ! $i->dp2_done && ! $i->is_called)->values();

        // Sorotan utama MC: pin manual -> peserta pertama di DP 2 -> peserta pertama di DP 1
        $spotlight = null;
        if ($this->pinnedRegistrationId) {
            $spotlight = $enriched->first(fn ($i) => (int) $i->reg->id === (int) $this->pinnedRegistrationId);
        }
        if (! $spotlight) {
            $spotlight = $readyDp2->first() ?? $upcomingDp1->first();
        }

        // Daftar DP 2 selain yang sedang disorot
        $otherDp2 = $readyDp2->reject(fn ($i) => $spotlight && $i->reg->id === $spotlight->reg->id)->values();

        // Daftar gabungan yang sudah masuk DP 1 atau DP 2 untuk tabel lengkap MC
        $enteredDp = $enriched->filter(fn ($i) => $i->dp1_done || $i->dp2_done)->values();

        return view('livewire.public.dp.mc-board', [
            'categories' => $categories,
            'spotlight' => $spotlight,
            'otherDp2' => $otherDp2,
            'readyDp2' => $readyDp2,
            'upcomingDp1' => $upcomingDp1,
            'calledList' => $calledList,
            'waitingList' => $waitingList,
            'enteredDp' => $enteredDp,
            'dp1Label' => $this->eventner->dpPosLabel('dp1'),
            'dp2Label' => $this->eventner->dpPosLabel('dp2'),
        ])->title('Layar MC (DP 1 & DP 2) - ' . $this->eventner->nama_event);
    }
}
