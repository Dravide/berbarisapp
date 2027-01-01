<?php

namespace App\Console\Commands;

use App\Models\Eventner;
use App\Models\Registration;
use App\Models\RegistrationField;
use App\Services\SquadCallNotifier;
use Illuminate\Console\Command;

/**
 * Pengingat otomatis berkas wajib yang belum diunggah.
 *
 * Dijalankan scheduler sekali sehari. Untuk setiap event yang mengatur
 * `berkas_deadline`, dua pengingat dikirim: H-3 dan H-1 sebelum tenggat.
 *
 * Pemeriksaan "belum diunggah" dilakukan ulang tepat sebelum kirim, jadi
 * pasukan yang melengkapi berkasnya di antara jadwal tidak pernah
 * diperingatkan. Berkas opsional dan pasukan yang formulirnya masih
 * terkunci (Gerbang 1 belum terbuka) tidak ikut diingatkan — mereka
 * memang belum bisa mengunggah.
 */
class SendBerkasReminders extends Command
{
    protected $signature = 'eventner:berkas-reminder';

    protected $description = 'Kirim pengingat berkas wajib H-3 dan H-1 sebelum tenggat unggah';

    public function handle(): int
    {
        $today = now()->startOfDay()->toDateString();

        // Tenggat yang jatuh tepat 3 hari dan 1 hari ke depan.
        $dueDates = [
            \Carbon\Carbon::parse($today)->addDays(3)->toDateString(),
            \Carbon\Carbon::parse($today)->addDays(1)->toDateString(),
        ];

        $events = Eventner::query()
            ->where('status', 'approved')
            ->whereNotNull('berkas_deadline')
            ->whereIn(\Illuminate\Support\Facades\DB::raw('DATE(berkas_deadline)'), $dueDates)
            ->get();

        if ($events->isEmpty()) {
            $this->info('No events with berkas deadline today.');

            return self::SUCCESS;
        }

        $notifier = app(SquadCallNotifier::class);
        $sent = 0;
        $skipped = 0;

        foreach ($events as $event) {
            $requiredFiles = RegistrationField::forEventner($event)
                ->filter(fn (RegistrationField $f) => $f->isFile() && $f->is_required);

            if ($requiredFiles->isEmpty()) {
                continue;
            }

            $deadline = \Carbon\Carbon::parse($event->berkas_deadline)->endOfDay();

            $registrations = Registration::where('eventner_id', $event->id)
                ->where('status_berkas', '!=', 'dibatalkan')
                ->with('fieldValues')
                ->get();

            foreach ($registrations as $reg) {
                // Gerbang 1: formulir belum terbuka berarti berkas memang belum
                // bisa diunggah — mengingatkan hanya menambah kebingungan.
                if (! $reg->formulirTerbuka()) {
                    $skipped++;
                    continue;
                }

                $labels = $notifier->missingRequiredFileLabels($reg, $requiredFiles);

                if ($labels === []) {
                    continue;
                }

                $body = 'Berkas belum diunggah: ' . implode(', ', $labels)
                    . '. Lengkapi sebelum '
                    . $deadline->translatedFormat('d F Y') . ', pukul 23:59 WIB.';

                $result = $notifier->remindMissingFiles($reg, $body);

                if ($result['sent'] > 0) {
                    $sent++;
                } else {
                    $skipped++;
                }
            }
        }

        $this->info("Berkas reminders sent to {$sent} squad(s); {$skipped} skipped.");

        return self::SUCCESS;
    }
}
