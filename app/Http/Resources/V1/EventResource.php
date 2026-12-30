<?php

namespace App\Http\Resources\V1;

use App\Support\PenugasanJuri;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class EventResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        $tglSelesai = $this->tanggal_akhir ?: $this->tanggal;
        $isPast = $tglSelesai && \Carbon\Carbon::parse($tglSelesai)->endOfDay()->isPast();
        $isComingSoon = $this->isComingSoonActive();

        return [
            'id' => $this->id,
            'nama_event' => $this->nama_event,
            'slug' => $this->slug,
            'scoring_code' => $this->scoring_code,
            'drawing_code' => $this->drawing_code,
            'subdomain' => $this->subdomain,
            'public_url' => event_url($this->resource, 'detail'),
            'register_url' => event_url($this->resource, 'register'),
            'deskripsi' => $this->deskripsi,
            'tingkat_perlombaan' => $this->tingkat_perlombaan,
            'diselenggarakan_oleh' => $this->diselenggarakan_oleh,
            'is_verified' => (bool) $this->is_verified,
            'is_featured' => (bool) $this->is_featured,
            'poster' => $this->poster ? asset('storage/' . $this->poster) : null,
            'logo_event' => $this->logo_event ? asset('storage/' . $this->logo_event) : null,
            'header_banner' => $this->header_banner ? asset('storage/' . $this->header_banner) : null,
            'venue' => $this->venue,
            'lokasi' => $this->lokasi,
            'latitude' => $this->latitude !== null ? (float) $this->latitude : null,
            'longitude' => $this->longitude !== null ? (float) $this->longitude : null,
            'tanggal' => $this->tanggal,
            'tanggal_akhir' => $this->tanggal_akhir,
            'tanggal_pendaftaran' => $this->tanggal_pendaftaran,
            'technical_meeting' => $this->technical_meeting,
            'is_past' => (bool) $isPast,
            'has_event_day_started' => $this->hasEventDayStarted(),
            'registration_status' => $this->registration_status,
            // Coming Soon & Waitlist
            'is_coming_soon' => $isComingSoon,
            'coming_soon_mode' => $this->coming_soon_mode ?: 'teaser',
            'registration_open_at' => $this->registration_open_at?->toIso8601String(),
            'coming_soon_hide_poster' => (bool) $this->coming_soon_hide_poster,
            'coming_soon_waitlist_enabled' => (bool) ($this->coming_soon_waitlist_enabled ?? true),
            'coming_soon_note' => $this->coming_soon_note,
            'waitlists_count' => $this->whenCounted('waitlists', (int) $this->waitlists_count),
            'registrations_count' => $this->whenCounted('registrations', (int) $this->registrations_count),
            // Voting
            'vote_active' => (bool) $this->vote_active,
            'vote_start' => $this->vote_start,
            'vote_end' => $this->vote_end,
            'vote_price' => $this->vote_price,
            // Batas jumlah vote satu transaksi. Dikirim ke klien supaya
            // aplikasi bisa menahan angka sebelum menabrak 422 dari server.
            'vote_max_per_order' => $this->vote_max_per_order,
            // Ticketing
            'ticket_active' => (bool) $this->ticket_active,
            'ticket_start' => $this->ticket_start,
            'ticket_end' => $this->ticket_end,
            'ticket_price' => $this->ticket_price,
            'ticket_max_per_order' => $this->ticket_max_per_order,
            'ticket_description' => $this->ticket_description,
            // Tanpa daftar ini aplikasi tidak bisa menampilkan pilihan tempat,
            // sementara `purchase` menolak (422) event multi-tempat yang tidak
            // mengirim venue_id. Dikirim juga saat kosong supaya klien bisa
            // membedakan "event tanpa tempat" dari "field belum ada".
            'ticket_venues' => $this->ticketVenues()->map(fn ($venue) => [
                'id' => $venue->id,
                'name' => $venue->name,
                'alamat' => $venue->alamat,
                'latitude' => $venue->latitude,
                'longitude' => $venue->longitude,
                'ticket_price' => $venue->effectiveTicketPrice((int) $this->ticket_price),
                'ticket_kuota' => $venue->ticket_kuota,
                'remaining' => $venue->remainingTicketSlots(),
                'is_sold_out' => $venue->isTicketSoldOut(),
            ]),
            // Tautan & Tema
            'link_instagram' => $this->link_instagram,
            'link_tiktok' => $this->link_tiktok,
            'link_whatsapp' => $this->link_whatsapp,
            'link_livestreaming' => $this->link_livestreaming,
            'theme_config' => $this->theme_config,
            // Relasi lengkap (dimuat pada detail event)
            'categories' => $this->whenLoaded('competitionCategories', function () {
                return $this->competitionCategories->map(function ($c) {
                    $totalPeserta = $c->registrations_count ?? $c->registrations()->count();
                    $kuota = $c->kuota ? (int) $c->kuota : null;

                    return [
                        'id' => $c->id,
                        'name' => $c->full_name,
                        'short_name' => $c->name,
                        'parent_id' => $c->parent_id,
                        'parent_name' => $c->parent?->name,
                        'kuota' => $kuota,
                        'total_peserta' => $totalPeserta,
                        'sisa_kuota' => $kuota !== null ? max(0, $kuota - $totalPeserta) : null,
                        // Kolom mentah tetap ada: kontrak API lama tidak boleh
                        // patah. Klien baru memakai `fee_saat_ini`, yang sama
                        // dengan angka yang benar-benar ditagih hari ini.
                        'registration_fee' => $c->registration_fee,
                        'fee_saat_ini' => $c->biayaPada(),
                        'fee_terendah' => $c->biayaTerendah(),
                        'fee_waves' => $c->gelombang->map(fn ($g) => [
                            'name' => $g->name,
                            'starts_on' => $g->starts_on->toDateString(),
                            'ends_on' => $g->ends_on->toDateString(),
                            'amount' => (float) $g->amount,
                        ])->values(),
                        'venue' => $c->relationLoaded('venue') && $c->venue ? [
                            'id' => $c->venue->id,
                            'name' => $c->venue->name,
                            'alamat' => $c->venue->alamat,
                        ] : null,
                    ];
                })->values();
            }),
            'documents' => $this->whenLoaded('documents', function () {
                return $this->documents->map(fn ($d) => [
                    'id' => $d->id,
                    'title' => $d->title,
                    'description' => $d->description,
                    'extension' => $d->extension,
                    'file_size' => $d->file_size,
                    'readable_size' => $d->ukuran_terbaca,
                    'is_primary' => (bool) $d->is_primary,
                    'previewable' => $d->bisa_dipratinjau,
                    'download_url' => event_url($this->resource, 'documents.download', ['document' => $d->id]),
                ])->values();
            }),
            'rundowns' => $this->whenLoaded('rundowns', function () {
                return $this->rundowns->map(fn ($r) => [
                    'id' => $r->id,
                    'title' => $r->title,
                    'location' => $r->location,
                    'description' => $r->description,
                    'start_time' => $r->start_time?->format('H:i'),
                    'end_time' => $r->end_time?->format('H:i'),
                    'duration_minutes' => $r->duration_minutes,
                    'category_name' => $r->relationLoaded('sourceCategory') ? $r->sourceCategory?->full_name : null,
                ])->values();
            }),
            'judges' => $this->whenLoaded('judges', function () {
                $penugasan = PenugasanJuri::perJuri($this->id);

                return $this->judges->sortBy(fn ($j) => mb_strtolower($j->name ?? ''))->values()->map(function ($j) use ($penugasan) {
                    $perTingkat = $penugasan->get($j->id, collect());

                    return [
                        'id' => $j->id,
                        'name' => $j->name,
                        'photo' => $j->photo ? asset('storage/' . $j->photo) : null,
                        'institution' => $j->institution ?? null,
                        'tugas' => PenugasanJuri::ringkas($perTingkat),
                    ];
                })->values();
            }),
            'faqs' => $this->whenLoaded('faqs', fn () => $this->faqs->map(fn ($f) => [
                'id' => $f->id,
                'question' => $f->question,
                'answer' => $f->answer,
            ])->values()),
            'sponsors' => $this->whenLoaded('sponsors', fn () => $this->sponsors->map(fn ($s) => [
                'id' => $s->id,
                'name' => $s->name,
                'logo' => $s->logo ? asset('storage/' . $s->logo) : null,
                'link' => $s->link,
                'type' => $s->type,
            ])->values()),
            'tenants' => $this->whenLoaded('tenants', fn () => $this->tenants->map(fn ($t) => [
                'id' => $t->id,
                'name' => $t->name,
                'logo' => $t->logo ? asset('storage/' . $t->logo) : null,
                'description' => $t->description,
                'type' => $t->type,
            ])->values()),
            'galleries' => $this->whenLoaded('galleries', fn () => $this->galleries->map(fn ($g) => [
                'id' => $g->id,
                'image' => asset('storage/' . $g->image),
                'caption' => $g->caption,
                'sort_order' => $g->sort_order,
            ])->values()),
        ];
    }
}
