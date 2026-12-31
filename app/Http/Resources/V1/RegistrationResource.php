<?php

namespace App\Http\Resources\V1;

use App\Models\EventnerBarrack;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class RegistrationResource extends JsonResource
{
    public static function formatBarrack(?EventnerBarrack $barrack): ?array
    {
        if (! $barrack) {
            return null;
        }

        return [
            'id' => $barrack->id,
            'name' => $barrack->name,
            'code' => sprintf('BRK-%02d', $barrack->sort_order ?: $barrack->id),
            'location' => $barrack->location_label ?: null,
            'building' => $barrack->building,
            'floor' => $barrack->floor,
            'capacity' => (int) $barrack->capacity_teams,
            'pic_name' => $barrack->pic_name,
            'pic_phone' => $barrack->pic_phone,
            'whatsapp_url' => $barrack->whatsapp_url,
            'notes' => $barrack->notes,
            'facility_tags' => $barrack->facility_tags,
        ];
    }

    public function toArray(Request $request): array
    {
        $customFields = null;
        if ($this->relationLoaded('eventner') && $this->eventner) {
            $eventner = $this->eventner;
            $fields = $eventner->relationLoaded('activeRegistrationFields')
                ? $eventner->activeRegistrationFields
                : $this->fieldDefinitionsForEvent()->where('is_active', true);

            $customFields = RegistrationFieldResource::collection(
                $fields
                    ->filter(fn ($f) => ! $f->isGroup() && ($f->builtin_source === null || $f->isFile()))
                    ->each(fn ($f) => $f->setRelation('eventner', $eventner))
                    ->values()
            )->resolve($request);
        }

        $paymentBank = $this->resolvePaymentBank();

        return [
            'id' => $this->id,
            'eventner_id' => $this->eventner_id,
            'nama_sekolah' => $this->nama_sekolah,
            'display_name' => $this->display_name,
            'npsn' => $this->npsn,
            'label_pasukan' => $this->label_pasukan,
            'nama_pelatih' => $this->nama_pelatih,
            'no_hp' => $this->no_hp,
            'school_email' => $this->school_email,
            'danton_nama' => $this->danton_nama,
            'danton_nisn' => $this->danton_nisn,
            'status_berkas' => $this->status_berkas,
            'is_finalized' => (bool) $this->is_finalized,
            'can_fill_data' => $this->formulirTerbuka(),
            'can_finalize' => $this->bolehFinalisasi(),
            'urutan_tampil' => $this->urutan_tampil,
            'payment_status' => $this->payment_status,
            'total_fee' => $this->total_fee,

            // Ringkasan pembayaran bertahap. `amount_paid` adalah uang yang
            // sudah diverifikasi; `sisa_tagihan` pasangannya. Keduanya dikirim
            // sekaligus supaya aplikasi klien tidak perlu menghitung sendiri
            // dan bisa berbeda pendapat dengan server.
            'amount_paid' => (float) $this->jumlahDibayar(),
            'sisa_tagihan' => $this->sisaTagihan(),
            'dp_deadline' => $this->dp_deadline?->toIso8601String(),

            'payments' => $this->whenLoaded('registrationPayments', fn () =>
                $this->registrationPayments->map(fn ($bayar) => [
                    'id' => $bayar->id,
                    'kind' => $bayar->kind,
                    'label' => $bayar->labelJenis(),
                    'amount' => (float) $bayar->amount,
                    'status' => $bayar->status,
                    'proof' => $bayar->proof ? asset('storage/' . $bayar->proof) : null,
                    'rejection_reason' => $bayar->rejection_reason,
                    'verified_at' => $bayar->verified_at?->toIso8601String(),
                ])
            ),

            'logo_sekolah' => $this->logo_sekolah ? asset('storage/' . $this->logo_sekolah) : null,
            'foto_pelatih' => $this->foto_pelatih ? asset('storage/' . $this->foto_pelatih) : null,
            'danton_foto' => $this->danton_foto ? asset('storage/' . $this->danton_foto) : null,
            'surat_tugas' => $this->surat_tugas ? asset('storage/' . $this->surat_tugas) : null,
            'bukti_pendaftaran' => $this->bukti_pendaftaran ? asset('storage/' . $this->bukti_pendaftaran) : null,
            'payment_proof' => $this->payment_proof ? asset('storage/' . $this->payment_proof) : null,

            'custom_fields' => $this->when($customFields !== null, $customFields),

            // Field builder: isian tambahan panitia (mis. asal kabupaten) plus
            // field bawaan yang labelnya diubah — key = field_key. Hanya
            // dikirim bila relasinya sudah di-eager-load, supaya daftar
            // registrasi tidak menembak satu query per baris.
            'field_values' => $this->whenLoaded('fieldValues', fn () =>
                $this->fieldValuesForDisplay()
                    ->mapWithKeys(fn ($f) => [$f['key'] => $f['value']])
            ),

            'event' => $this->whenLoaded('eventner', fn () => [
                'id' => $this->eventner->id,
                'nama_event' => $this->eventner->nama_event,
                'slug' => $this->eventner->slug,
                'venue' => $this->eventner->venue,
                'tanggal' => $this->eventner->tanggal,
                'registration_status' => $this->eventner->registration_status,
                'technical_meeting' => $this->eventner->technical_meeting
                    ? \Carbon\Carbon::parse($this->eventner->technical_meeting)->toIso8601String()
                    : null,
                'logo' => $this->eventner->logo_event ? asset('storage/' . $this->eventner->logo_event) : null,
                'scoring_code' => $this->eventner->scoring_code,
            ]),

            'competition_category' => $this->whenLoaded('competitionCategory', fn () => [
                'id' => $this->competitionCategory->id,
                'name' => $this->competitionCategory->full_name,
            ]),

            'participants' => $this->whenLoaded('participants', fn () =>
                $this->participants->map(fn ($p) => [
                    'id' => $p->id,
                    'nama' => $p->nama,
                    'posisi' => $p->posisi,
                    'nisn' => $p->nisn,
                    'foto' => $p->foto ? asset('storage/' . $p->foto) : null,
                ])
            ),

            'barak' => $this->whenLoaded('barrack', fn () => self::formatBarrack($this->barrack)),

            'payment_bank' => $this->when(
                $this->relationLoaded('paymentBankAccount')
                    || ($this->relationLoaded('eventner') && $this->eventner?->relationLoaded('activeBankAccounts')),
                $paymentBank
            ),

            'total_votes' => $this->when($this->relationLoaded('voteTransactions'), function () {
                return $this->voteTransactions->sum('votes_earned');
            }),
        ];
    }

    private function resolvePaymentBank(): ?array
    {
        $account = $this->relationLoaded('paymentBankAccount') ? $this->paymentBankAccount : null;

        if (! $account
            && (float) ($this->total_fee ?? 0) > 0
            && $this->relationLoaded('eventner')
            && $this->eventner?->relationLoaded('activeBankAccounts')
        ) {
            $account = $this->eventner->activeBankAccounts->first();
        }

        if (! $account) {
            return null;
        }

        return [
            'bank_name' => $account->bank_name,
            'account_number' => $account->account_number,
            'account_name' => $account->account_name,
        ];
    }
}
