<?php

namespace App\Services;

use App\Models\Registration;
use App\Models\RegistrationField;
use Illuminate\Support\Collection;

/**
 * Panggilan operasional hari-H dan pengingat berkas — dikirim ke perangkat
 * pasukan yang bersangkutan, bukan ke seluruh event.
 *
 * Panggilan dan kedatangan dicatat terpisah: tombol panggil hanya memberi
 * tahu pasukan untuk bergerak, sedangkan scan di pos mencatat kedatangan.
 * Satu panggilan boleh dikirim ulang (petugas menekan tombol lagi).
 */
class SquadCallNotifier
{
    public function __construct(private FcmService $fcm)
    {
    }

    /** @return array{stage: string, sent: int} */
    public function callDaftarUlang(Registration $reg): array
    {
        return $this->call(
            $reg,
            'Panggilan Daftar Ulang',
            "{$reg->display_name}, silakan menuju meja daftar ulang. Siapkan QR daftar ulang di aplikasi.",
            ['destination' => 'portal_checkin'],
        );
    }

    /** @return array{stage: string, sent: int} */
    public function callDp1(Registration $reg): array
    {
        return $this->call(
            $reg,
            'Panggilan DP 1',
            "{$reg->display_name}, silakan menuju DP 1.",
            ['destination' => 'portal_checkin'],
        );
    }

    /** @return array{stage: string, sent: int} */
    public function callDp2(Registration $reg): array
    {
        return $this->call(
            $reg,
            'Panggilan DP 2',
            "{$reg->display_name}, bersiap di DP 2 sebelum masuk lapangan.",
            ['destination' => 'portal_checkin'],
        );
    }

    /** @return array{stage: string, sent: int} */
    public function callStandby(Registration $reg): array
    {
        $urutan = $reg->urutan_tampil ? ' (nomor ' . str_pad((string) $reg->urutan_tampil, 2, '0', STR_PAD_LEFT) . ')' : '';

        return $this->call(
            $reg,
            'Bersiap Tampil',
            "{$reg->display_name}{$urutan}, pasukan berikutnya. Mohon bersiap di dekat arena.",
            ['destination' => 'portal_checkin'],
        );
    }

    /**
     * Pengingat berkas wajib yang belum diunggah, dikirim manual dari panel
     * atau otomatis oleh scheduler (SendBerkasReminders).
     *
     * @return array{stage: string, sent: int, missing: int}
     */
    public function remindMissingFiles(Registration $reg, ?string $customBody = null): array
    {
        $labels = $this->missingRequiredFileLabels($reg);

        if ($labels === []) {
            return ['stage' => 'files_complete', 'sent' => 0, 'missing' => 0];
        }

        $result = $this->call(
            $reg,
            'Berkas Belum Lengkap',
            $customBody ?: ('Berkas belum diunggah: ' . implode(', ', $labels) . '. Lengkapi lewat Portal Kontingen.'),
            ['destination' => 'portal_uploads'],
        );

        return ['stage' => $result['stage'], 'sent' => $result['sent'], 'missing' => count($labels)];
    }

    /**
     * Label field berkas wajib yang masih kosong untuk pasukan ini.
     *
     * Logika yang sama dengan portal peserta (berkasWajibBelumAda): hanya
     * field aktif bertipe berkas yang wajib dan nilainya belum ada.
     *
     * @param  Collection<RegistrationField>|null  $requiredFiles  definisi berkas
     *         wajib event, boleh dikirim pemanggil agar panel yang menampilkan
     *         banyak pasukan cukup mengambilnya satu kali.
     * @return list<string>
     */
    public function missingRequiredFileLabels(Registration $reg, ?Collection $requiredFiles = null): array
    {
        $requiredFiles ??= RegistrationField::forEventner($reg->eventner)
            ->filter(fn (RegistrationField $f) => $f->isFile() && $f->is_required);

        $reg->loadMissing('fieldValues');

        return $requiredFiles
            ->filter(function (RegistrationField $field) use ($reg) {
                $nilai = $field->builtin_source
                    ? $reg->{$field->builtin_source}
                    : $reg->fieldValues->firstWhere('registration_field_id', $field->id)?->value;

                return ! $nilai;
            })
            ->map(fn (RegistrationField $field) => $field->label)
            ->values()
            ->all();
    }

    /** @return array{stage: string, sent: int} */
    private function call(Registration $reg, string $title, string $body, array $extraData): array
    {
        $data = array_merge([
            'type' => 'squad_call',
            'destination' => 'portal_checkin',
            'event_slug' => (string) $reg->eventner->slug,
            'event_name' => (string) $reg->eventner->nama_event,
            'registration_id' => (string) $reg->id,
        ], $extraData);

        $sent = $this->fcm->sendToModel($reg, $title, $body, $data);

        return ['stage' => 'called', 'sent' => $sent];
    }
}
