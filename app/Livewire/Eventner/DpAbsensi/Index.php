<?php

namespace App\Livewire\Eventner\DpAbsensi;

use App\Models\CompetitionCategory;
use App\Models\Registration;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;
use Livewire\Attributes\Layout;
use Livewire\Component;

#[Layout('layouts.admin')]
class Index extends Component
{
    public $eventner;
    public string $dp1Role = 'absen';
    public string $activeCategoryId = '';
    public string $search = '';
    public ?string $previewPhotoUrl = null;
    public string $previewPhotoTitle = '';

    public function mount(): void
    {
        $this->eventner = Auth::user()->eventner;
        if (! $this->eventner) {
            abort(403, 'Anda belum memiliki data Event terdaftar.');
        }

        $this->eventner->getOrCreateDpToken();
        $this->dp1Role = $this->eventner->dpPosRole('dp1');
    }

    public function setDp1Role(string $role): void
    {
        if (! in_array($role, ['absen', 'foto'], true)) {
            return;
        }

        $this->eventner->update(['dp1_role' => $role]);
        $this->eventner->refresh();
        $this->dp1Role = $this->eventner->dpPosRole('dp1');

        $label = $role === 'absen'
            ? 'DP 1: Absen Siswa, DP 2: Foto Pasukan'
            : 'DP 1: Foto Pasukan, DP 2: Absen Siswa';
        session()->flash('success', "Pengaturan Pos DP diperbarui ({$label}).");
    }

    public function resetDpToken(): void
    {
        $this->eventner->update(['dp_token' => Str::random(32)]);
        $this->eventner->refresh();
        session()->flash('success', 'Magic Link DP 1, DP 2, dan Layar MC berhasil direset.');
    }

    public function openPhoto(string $url, string $title): void
    {
        $this->previewPhotoUrl = $url;
        $this->previewPhotoTitle = $title;
    }

    public function closePhoto(): void
    {
        $this->previewPhotoUrl = null;
        $this->previewPhotoTitle = '';
    }

    public function render()
    {
        $categories = CompetitionCategory::where('eventner_id', $this->eventner->id)
            ->whereNotNull('parent_id')
            ->with('parent')
            ->orderBy('name')
            ->get();

        $registrations = Registration::with(['participants', 'competitionCategory.parent'])
            ->where('eventner_id', $this->eventner->id)
            ->when($this->activeCategoryId !== '', fn ($q) => $q->where('competition_category_id', $this->activeCategoryId))
            ->when(trim($this->search) !== '', function ($q) {
                $needle = '%' . trim($this->search) . '%';
                $q->where(function ($w) use ($needle) {
                    $w->where('nama_sekolah', 'like', $needle)
                        ->orWhere('label_pasukan', 'like', $needle)
                        ->orWhere('urutan_tampil', 'like', $needle);
                });
            })
            ->orderByRaw('CASE WHEN urutan_tampil IS NULL THEN 1 ELSE 0 END, urutan_tampil ASC, nama_sekolah ASC')
            ->get();

        return view('livewire.eventner.dp-absensi.index', [
            'categories' => $categories,
            'registrations' => $registrations,
            'dp1Url' => $this->eventner->dpPosUrl('dp1'),
            'dp2Url' => $this->eventner->dpPosUrl('dp2'),
            'mcUrl' => $this->eventner->dpMcUrl(),
            'dp1Role' => $this->eventner->dpPosRole('dp1'),
            'dp2Role' => $this->eventner->dpPosRole('dp2'),
        ])->title('Pos DP & Layar MC - ' . $this->eventner->nama_event);
    }
}
