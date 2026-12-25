<?php

namespace App\Livewire\Eventner\MagicLinks;

use App\Models\Judge;
use App\Models\Registration;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;
use Livewire\Attributes\Layout;
use Livewire\Component;

#[Layout('layouts.admin')]
class Index extends Component
{
    public $eventner;
    public string $schoolSearch = '';

    public function mount(): void
    {
        $this->eventner = Auth::user()->eventner;

        if (! $this->eventner) {
            abort(403, 'Anda belum memiliki data Event terdaftar.');
        }

        // Pastikan token scan daftar ulang sudah tersedia
        $this->eventner->getOrCreateDaftarUlangToken();
    }

    public function generateCheckinToken(): void
    {
        $this->eventner->update(['checkin_token' => Str::random(24)]);
        $this->eventner->refresh();
        session()->flash('success', 'Magic Link Check-in Tiket berhasil dibuat/diperbarui.');
    }

    public function resetDaftarUlangToken(): void
    {
        $this->eventner->update(['daftar_ulang_token' => Str::random(32)]);
        $this->eventner->refresh();
        session()->flash('success', 'Magic Link Scan Daftar Ulang berhasil direset.');
    }

    public function render()
    {
        $this->eventner->loadMissing(['venues', 'judges']);

        $registrations = Registration::where('eventner_id', $this->eventner->id)
            ->when(trim($this->schoolSearch) !== '', function ($q) {
                $needle = '%' . trim($this->schoolSearch) . '%';
                $q->where(function ($w) use ($needle) {
                    $w->where('nama_sekolah', 'like', $needle)
                        ->orWhere('label_pasukan', 'like', $needle)
                        ->orWhere('npsn', 'like', $needle);
                });
            })
            ->with('competitionCategory.parent')
            ->orderBy('nama_sekolah')
            ->limit(30)
            ->get();

        return view('livewire.eventner.magic-links.index', [
            'registrations' => $registrations,
            'daftarUlangUrl' => $this->eventner->daftarUlangScanUrl(),
            'dp1Url' => $this->eventner->dpPosUrl('dp1'),
            'dp2Url' => $this->eventner->dpPosUrl('dp2'),
            'mcUrl' => $this->eventner->dpMcUrl(),
            'checkinUrl' => $this->eventner->checkin_token
                ? event_url($this->eventner, 'checkin.scan', ['token' => $this->eventner->checkin_token])
                : null,
            'panitiaUrl' => $this->eventner->panitiaEntryUrl(),
        ])->title('Pusat Magic Link - ' . $this->eventner->nama_event);
    }
}
