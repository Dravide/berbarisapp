<?php

namespace App\Livewire\Public\DaftarUlang;

use App\Models\Eventner;
use App\Models\Registration;
use App\Services\SquadCallNotifier;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;
use Livewire\Component;

#[Layout('layouts.frontend')]
#[Title('Scan Daftar Ulang')]
class Scan extends Component
{
    public Eventner $eventner;
    public string $scannedCode = '';
    public string $manualCode = '';
    public ?array $result = null;

    /** Hasil tombol Panggil Daftar Ulang untuk pasukan hasil pencarian. */
    public ?string $callStatus = null;
    public int $callSent = 0;

    public function mount(string $token): void
    {
        $eventner = Eventner::where('daftar_ulang_token', $token)->firstOrFail();

        if (app()->bound('current_eventner')) {
            $bound = app('current_eventner');
            abort_if($bound && (int) $bound->id !== (int) $eventner->id, 404);
        }

        $this->eventner = $eventner;
    }

    public function lookup(?string $code = null): void
    {
        $code = strtoupper(trim($code ?? $this->manualCode));
        $this->scannedCode = '';
        $this->manualCode = '';

        if ($code === '') {
            return;
        }

        $registration = Registration::where('qr_token', $code)->first();

        if (! $registration) {
            $this->result = ['kind' => 'not_found', 'code' => $code];
            return;
        }

        if ((int) $registration->eventner_id !== (int) $this->eventner->id) {
            $this->result = ['kind' => 'wrong_event', 'code' => $code];
            return;
        }

        $registration->loadMissing('competitionCategory.parent');

        $this->result = $registration->daftar_ulang_at
            ? ['kind' => 'already', 'registration' => $registration]
            : ['kind' => 'ready', 'registration' => $registration];
    }

    public function panggilDaftarUlang(int $registrationId): void
    {
        $registration = Registration::where('eventner_id', $this->eventner->id)->findOrFail($registrationId);

        $result = app(SquadCallNotifier::class)->callDaftarUlang($registration);

        $this->callStatus = $result['sent'] > 0 ? 'ok' : 'none';
        $this->callSent = $result['sent'];
    }

    public function tandaiHadir(int $registrationId): void
    {
        $registration = Registration::where('eventner_id', $this->eventner->id)->findOrFail($registrationId);

        if (! $registration->daftar_ulang_at) {
            $registration->update(['daftar_ulang_at' => now()]);
        }

        $registration->loadMissing('competitionCategory.parent');
        $this->result = ['kind' => 'success', 'registration' => $registration->fresh('competitionCategory.parent')];
    }

    public function batalkan(int $registrationId): void
    {
        $registration = Registration::where('eventner_id', $this->eventner->id)->findOrFail($registrationId);
        $registration->update(['daftar_ulang_at' => null]);

        $registration->loadMissing('competitionCategory.parent');
        $this->result = ['kind' => 'ready', 'registration' => $registration->fresh('competitionCategory.parent')];
    }

    public function render()
    {
        return view('livewire.public.daftar-ulang.scan')
            ->title('Scan Daftar Ulang - ' . $this->eventner->nama_event);
    }
}
