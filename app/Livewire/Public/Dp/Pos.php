<?php

namespace App\Livewire\Public\Dp;

use App\Models\CompetitionCategory;
use App\Models\Eventner;
use App\Models\Participant;
use App\Models\Registration;
use App\Services\SquadCallNotifier;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Livewire\Attributes\Layout;
use Livewire\Component;

#[Layout('layouts.frontend')]
class Pos extends Component
{
    public Eventner $eventner;
    public string $pos = 'dp1';
    public string $selectedCategoryId = '';
    public string $search = '';
    public ?int $activeRegistrationId = null;

    // DP 1 state
    public ?string $dp1PhotoData = null;
    public string $dp1Notes = '';

    // DP 2 state
    public string $dp2DantonStatus = 'hadir';
    public string $dp2Notes = '';
    public array $memberStatuses = [];

    public ?string $zoomPhotoUrl = null;
    public string $zoomPhotoTitle = '';

    /** Hasil tombol Panggil: null, 'ok', atau 'none'. */
    public ?string $callStatus = null;
    public int $callSent = 0;

    public function callSquad(): void
    {
        if (! $this->activeRegistrationId) {
            return;
        }

        $reg = Registration::where('eventner_id', $this->eventner->id)
            ->findOrFail($this->activeRegistrationId);

        $notifier = app(SquadCallNotifier::class);
        $result = $this->pos === 'dp1'
            ? $notifier->callDp1($reg)
            : $notifier->callDp2($reg);

        $this->callStatus = $result['sent'] > 0 ? 'ok' : 'none';
        $this->callSent = $result['sent'];
    }

    public function mount(string $pos, string $token): void
    {
        abort_unless(in_array($pos, ['dp1', 'dp2'], true), 404);

        $eventner = Eventner::where('dp_token', $token)->firstOrFail();
        if (app()->bound('current_eventner')) {
            $bound = app('current_eventner');
            abort_if($bound && (int) $bound->id !== (int) $eventner->id, 404);
        }

        $this->pos = $pos;
        $this->eventner = $eventner;

        $firstCat = CompetitionCategory::where('eventner_id', $this->eventner->id)
            ->whereNotNull('parent_id')
            ->orderBy('name')
            ->first();
        if ($firstCat) {
            $this->selectedCategoryId = (string) $firstCat->id;
        }
    }

    public function selectRegistration(int $regId): void
    {
        $reg = Registration::with('participants')
            ->where('eventner_id', $this->eventner->id)
            ->findOrFail($regId);

        $this->activeRegistrationId = $reg->id;
        $this->dp1PhotoData = null;
        $this->dp1Notes = $reg->dp1_notes ?? '';
        $this->dp2DantonStatus = $reg->dp2_danton_status ?: 'hadir';
        $this->dp2Notes = $reg->dp2_notes ?? '';
        $this->memberStatuses = [];

        foreach ($reg->participants as $p) {
            $this->memberStatuses[$p->id] = $p->dp2_status ?: 'hadir';
        }
    }

    public function lookupQr(string $code): void
    {
        $code = strtoupper(trim($code));
        if ($code === '') {
            return;
        }

        $reg = Registration::where('eventner_id', $this->eventner->id)
            ->where('qr_token', $code)
            ->first();

        if (! $reg) {
            session()->flash('error', "QR {$code} tidak ditemukan untuk event ini.");
            return;
        }

        $this->selectedCategoryId = (string) $reg->competition_category_id;
        $this->selectRegistration($reg->id);
    }

    public function saveDp1(): void
    {
        if ($this->eventner->dpPosRole($this->pos) !== 'foto' || ! $this->activeRegistrationId) {
            return;
        }

        $reg = Registration::where('eventner_id', $this->eventner->id)->findOrFail($this->activeRegistrationId);
        $posLabel = $this->pos === 'dp1' ? 'DP 1' : 'DP 2';

        $photoPath = $reg->dp1_photo_path;
        if (is_string($this->dp1PhotoData) && preg_match('/^data:image\/(jpeg|jpg|png|webp);base64,(.+)$/i', $this->dp1PhotoData, $m)) {
            $binary = base64_decode($m[2], true);
            if ($binary !== false && strlen($binary) <= 1500 * 1024) {
                $ext = strtolower($m[1]) === 'jpeg' ? 'jpg' : strtolower($m[1]);
                $newPath = 'dp1-photos/' . date('Y/m') . '/' . Str::uuid() . '.' . $ext;
                Storage::disk('public')->put($newPath, $binary);
                if ($photoPath && Storage::disk('public')->exists($photoPath)) {
                    Storage::disk('public')->delete($photoPath);
                }
                $photoPath = $newPath;
            }
        }

        if (! $photoPath) {
            session()->flash('error', "Silakan ambil atau unggah foto pasukan di {$posLabel} terlebih dahulu.");
            return;
        }

        $reg->update([
            'dp1_at' => $reg->dp1_at ?? now(),
            'dp1_photo_path' => $photoPath,
            'dp1_notes' => trim(strip_tags($this->dp1Notes)) ?: null,
        ]);

        $this->dp1PhotoData = null;
        $nextMsg = $this->pos === 'dp1' ? 'tersimpan & siap masuk ke DP 2.' : 'tersimpan & siap masuk lapangan!';
        session()->flash('success', "Foto {$posLabel} {$reg->display_name} {$nextMsg}");
    }

    public function setDantonStatus(string $status): void
    {
        if (! in_array($status, ['hadir', 'absen'], true)) {
            return;
        }
        $this->dp2DantonStatus = $status;
    }

    public function setMemberStatus(int $participantId, string $status): void
    {
        if (! in_array($status, ['hadir', 'cadangan', 'absen'], true)) {
            return;
        }
        $this->memberStatuses[$participantId] = $status;
    }

    public function markAllPresent(): void
    {
        $this->dp2DantonStatus = 'hadir';
        foreach (array_keys($this->memberStatuses) as $pid) {
            $this->memberStatuses[$pid] = 'hadir';
        }
    }

    public function saveDp2(): void
    {
        if ($this->eventner->dpPosRole($this->pos) !== 'absen' || ! $this->activeRegistrationId) {
            return;
        }

        $reg = Registration::with('participants')
            ->where('eventner_id', $this->eventner->id)
            ->findOrFail($this->activeRegistrationId);

        foreach ($reg->participants as $p) {
            $st = $this->memberStatuses[$p->id] ?? 'hadir';
            if (in_array($st, ['hadir', 'cadangan', 'absen'], true) && $p->dp2_status !== $st) {
                $p->update(['dp2_status' => $st]);
            }
        }

        $reg->update([
            'dp2_at' => $reg->dp2_at ?? now(),
            'dp2_danton_status' => $this->dp2DantonStatus,
            'dp2_notes' => trim(strip_tags($this->dp2Notes)) ?: null,
        ]);

        $posLabel = $this->pos === 'dp1' ? 'DP 1' : 'DP 2';
        $nextMsg = $this->pos === 'dp1' ? 'tersimpan & siap masuk ke DP 2.' : 'tersimpan & siap masuk lapangan!';
        session()->flash('success', "Absensi {$posLabel} {$reg->display_name} {$nextMsg}");
    }

    public function resetDp2(): void
    {
        if ($this->eventner->dpPosRole($this->pos) !== 'absen' || ! $this->activeRegistrationId) {
            return;
        }

        $reg = Registration::with('participants')
            ->where('eventner_id', $this->eventner->id)
            ->findOrFail($this->activeRegistrationId);

        foreach ($reg->participants as $p) {
            $p->update(['dp2_status' => 'hadir']);
            $this->memberStatuses[$p->id] = 'hadir';
        }

        $reg->update([
            'dp2_at' => null,
            'dp2_danton_status' => 'hadir',
            'dp2_notes' => null,
        ]);

        $this->dp2DantonStatus = 'hadir';
        $this->dp2Notes = '';

        $posLabel = $this->pos === 'dp1' ? 'DP 1' : 'DP 2';
        session()->flash('success', "Kehadiran {$posLabel} {$reg->display_name} berhasil direset.");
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
        $categories = CompetitionCategory::where('eventner_id', $this->eventner->id)
            ->whereNotNull('parent_id')
            ->with('parent')
            ->orderBy('name')
            ->get();

        $queue = Registration::with('participants')
            ->where('eventner_id', $this->eventner->id)
            ->when($this->selectedCategoryId !== '', fn ($q) => $q->where('competition_category_id', $this->selectedCategoryId))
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

        $activeReg = $this->activeRegistrationId
            ? Registration::with(['participants', 'competitionCategory.parent'])
                ->where('eventner_id', $this->eventner->id)
                ->find($this->activeRegistrationId)
            : null;

        $activeRole = $this->eventner->dpPosRole($this->pos);
        $posNumber = $this->pos === 'dp1' ? 'DP 1' : 'DP 2';
        $posRoleLabel = $this->eventner->dpPosLabel($this->pos);
        $posTitle = "Pos {$posNumber} - {$posRoleLabel}";

        return view('livewire.public.dp.pos', [
            'categories' => $categories,
            'queue' => $queue,
            'activeReg' => $activeReg,
            'activeRole' => $activeRole,
            'posNumber' => $posNumber,
            'posRoleLabel' => $posRoleLabel,
        ])->title($posTitle . ' - ' . $this->eventner->nama_event);
    }
}
