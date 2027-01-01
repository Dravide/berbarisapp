<?php

namespace App\Livewire\Eventner\Notification;

use App\Models\Registration;
use App\Models\RegistrationField;
use App\Models\Setting;
use App\Services\FcmService;
use App\Services\SquadCallNotifier;
use App\Traits\FeatureGatedComponent;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;
use Livewire\Attributes\Layout;
use Livewire\Component;
use Spatie\Activitylog\Models\Activity;

#[Layout('layouts.admin')]
class Index extends Component
{
    use FeatureGatedComponent;

    protected string $requiredFeature = 'fcm_broadcast';

    public $title = '';
    public $body = '';
    public $target = 'broadcast';
    public $registrationId = null;
    public $sending = false;
    public string $destination = 'event_detail';

    /** Umpan balik terakhir tombol Ingatkan berkas di panel penerima. */
    public ?string $remindMessage = null;

    private const DESTINATIONS = [
        'event_detail' => 'Detail Event',
        'drawing' => 'Hasil Undian',
        'rundowns' => 'Jadwal Acara',
        'vote_results' => 'Hasil Vote',
        'champions' => 'Daftar Juara',
        'portal_scores' => 'Nilai Juri (Portal Kontingen)',
        'portal_ranking' => 'Peringkat (Portal Kontingen)',
    ];

    public function mount()
    {
        $this->bootFeatureGate();
    }

    public function updatedTarget(): void
    {
        $this->reset('registrationId');
        $this->resetValidation('registrationId');
    }

    public function send()
    {
        $this->validate([
            'title' => 'required|string|max:100',
            'body' => 'required|string|max:1000',
            'target' => 'required|in:broadcast,school,registration',
            'destination' => ['required', \Illuminate\Validation\Rule::in(array_keys(self::DESTINATIONS))],
            'registrationId' => 'required_if:target,school,registration|nullable|integer',
        ], [
            'title.required' => 'Judul notifikasi wajib diisi.',
            'body.required' => 'Isi pesan wajib diisi.',
            'registrationId.required_if' => 'Pilih sekolah/pasukan tujuan.',
        ]);

        $eventner = Auth::user()->eventner;
        if (!$eventner) {
            abort(403);
        }

        $reg = null;
        if ($this->target !== 'broadcast') {
            $reg = $eventner->registrations()->whereHas('deviceTokens')->find($this->registrationId);
            if (! $reg || ($this->target === 'school' && blank($reg->npsn))) {
                $this->addError('registrationId', 'Pilih penerima yang tersedia di event ini. Untuk pengiriman ke satu sekolah, NPSN harus terisi.');

                return;
            }
        }

        $dailyLimit = max(0, (int) Setting::get('fcm_daily_limit', 0));
        if ($dailyLimit > 0) {
            $sentToday = Activity::where('log_name', 'fcm_broadcast')
                ->where('subject_type', get_class($eventner))
                ->where('subject_id', $eventner->id)
                ->whereDate('created_at', today())
                ->count();

            if ($sentToday >= $dailyLimit) {
                session()->flash('error', "Batas pengiriman notifikasi harian ({$dailyLimit}x/hari) telah tercapai.");
                return;
            }
        }

        $data = [
            'type' => 'broadcast',
            'destination' => $this->destination,
            'event_slug' => (string) $eventner->slug,
            'event_id' => (string) $eventner->id,
            'event_name' => (string) $eventner->nama_event,
        ];
        if ($this->target === 'registration') {
            $data['registration_id'] = (string) $reg->id;
        }

        $this->sending = true;
        try {
            $fcm = app(FcmService::class);

            if ($this->target === 'school') {
                $sent = $fcm->sendToSchool($reg, $this->title, $this->body, $data);
                $message = "Notifikasi terkirim ke {$reg->nama_sekolah} ({$sent} perangkat).";
            } elseif ($this->target === 'registration') {
                $sent = $fcm->sendToModel($reg, $this->title, $this->body, $data);
                $message = "Notifikasi terkirim ke {$reg->display_name} ({$sent} perangkat).";
            } else {
                $sent = $fcm->sendToEvent($eventner, $this->title, $this->body, $data);
                $message = "Notifikasi broadcast terkirim ke {$sent} device peserta.";
            }

            if ($sent === 0) {
                session()->flash('error', 'Notifikasi tidak berhasil dikirim ke perangkat mana pun. Periksa penerima dan coba lagi.');

                return;
            } else {
                activity('fcm_broadcast')
                    ->performedOn($eventner)
                    ->causedBy(Auth::user())
                    ->withProperties([
                        'target' => $this->target,
                        'registration_id' => $this->registrationId,
                        'destination' => $this->destination,
                        'title' => $this->title,
                        'sent_devices' => $sent,
                    ])
                    ->log("Kirim notifikasi push ({$this->target}): {$this->title}");
            }

            $this->reset(['title', 'body', 'registrationId', 'destination']);
            session()->flash('success', $message);
        } catch (\Throwable $e) {
            Log::error('Manual FCM broadcast failed', ['error' => $e->getMessage()]);
            session()->flash('error', 'Gagal mengirim notifikasi: ' . $e->getMessage());
        } finally {
            $this->sending = false;
        }
    }

    public function remindFiles(int $registrationId): void
    {
        $this->remindMessage = null;

        $eventner = Auth::user()->eventner;
        if (! $eventner) {
            abort(403);
        }

        $reg = $eventner->registrations()->whereHas('deviceTokens')->find($registrationId);
        if (! $reg) {
            return;
        }

        $result = app(SquadCallNotifier::class)->remindMissingFiles($reg);

        $this->remindMessage = match (true) {
            $result['stage'] === 'files_complete' => "Semua berkas wajib {$reg->display_name} sudah diunggah.",
            $result['sent'] === 0 => "Pengingat tidak terkirim ke {$reg->display_name}: belum ada perangkat terdaftar.",
            default => "Pengingat {$result['missing']} berkas terkirim ke {$reg->display_name}.",
        };
    }

    public function render()
    {
        $eventner = Auth::user()->eventner;

        $requiredFiles = RegistrationField::forEventner($eventner)
            ->filter(fn (RegistrationField $f) => $f->isFile() && $f->is_required);

        $notifier = app(SquadCallNotifier::class);

        return view('livewire.eventner.notification.index', [
            'destinations' => self::DESTINATIONS,
            'registrations' => Registration::where('eventner_id', $eventner->id)
                ->whereHas('deviceTokens')
                ->with('fieldValues')
                ->withCount('deviceTokens')
                ->orderBy('nama_sekolah')
                ->orderBy('label_pasukan')
                ->get()
                ->map(function (Registration $reg) use ($notifier, $requiredFiles) {
                    $reg->missing_files = $reg->status_berkas === 'dibatalkan'
                        ? []
                        : $notifier->missingRequiredFileLabels($reg, $requiredFiles);

                    return $reg;
                }),
        ])->title('Kirim Notifikasi - ' . app_name());
    }
}
