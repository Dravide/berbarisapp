<?php

namespace App\Livewire\Admin\Eventner;

use Livewire\Component;
use App\Models\Eventner;
use App\Models\SaasPlan;
use App\Models\Registration;
use App\Models\Ticket;
use App\Services\AutoGoPay;
use Illuminate\Support\Collection;
use Illuminate\Validation\Rule;
use App\Models\VoteTransaction;
use App\Models\CompetitionCategory;
use App\Models\Judge;
use Spatie\Activitylog\Models\Activity;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;

#[Layout('layouts.admin')]
class Show extends Component
{
    public $eventnerId;
    public $eventner;
    public $totalRevenue = 0;
    public $totalRegistrations = 0;
    public $totalCategories = 0;
    public $totalJudges = 0;
    public $recentRegistrations;

    /** Paket yang sedang dipilih di kartu "Paket SaaS" ('' = legacy). */
    public $planId = '';

    // Pengaturan Berita Acara Serah Terima (Admin-only)
    public string $handover_tax_label = 'Potongan Pajak';
    public string $handover_tax_type = 'percent';
    public $handover_tax_value = 0;
    public string $handover_app_fee_label = 'Potongan Aplikasi Berbaris.app';
    public string $handover_app_fee_type = 'percent';
    public $handover_app_fee_value = 0;
    public string $handover_first_party_name = 'Tim Berbaris.app';
    public string $handover_notes = '';

    // Ringkasan transaksi voting & tiket untuk rekonsiliasi Admin
    public int $votePaidCount = 0;
    public int $votePendingCount = 0;
    public int $ticketPaidCount = 0;
    public int $ticketRevenue = 0;
    public int $ticketPendingCount = 0;

    public function mount($id)
    {
        $this->eventnerId = $id;
        $this->loadData();
    }

    public function loadData()
    {
        $this->eventner = Eventner::with(['user', 'competitionCategories', 'saasPlan.features'])
            ->findOrFail($this->eventnerId);

        $this->planId = $this->eventner->saas_plan_id ?? '';

        $this->handover_tax_label = (string) ($this->eventner->handover_tax_label ?: 'Potongan Pajak');
        $this->handover_tax_type = $this->eventner->handover_tax_type === 'nominal' ? 'nominal' : 'percent';
        $this->handover_tax_value = (float) ($this->eventner->handover_tax_value ?? 0);
        $this->handover_app_fee_label = (string) ($this->eventner->handover_app_fee_label ?: 'Potongan Aplikasi Berbaris.app');
        $this->handover_app_fee_type = $this->eventner->handover_app_fee_type === 'nominal' ? 'nominal' : 'percent';
        $this->handover_app_fee_value = (float) ($this->eventner->handover_app_fee_value ?? 0);
        $this->handover_first_party_name = (string) ($this->eventner->handover_first_party_name ?: 'Tim Berbaris.app');
        $this->handover_notes = (string) ($this->eventner->handover_notes ?? '');

        // Stats
        $this->totalRevenue = VoteTransaction::where('eventner_id', $this->eventnerId)
            ->where('status', 'PAID')
            ->sum('amount');

        $this->votePaidCount = VoteTransaction::where('eventner_id', $this->eventnerId)
            ->where('status', 'PAID')
            ->count();
        $this->votePendingCount = VoteTransaction::where('eventner_id', $this->eventnerId)
            ->whereIn('status', ['PENDING', 'EXPIRED'])
            ->whereNotNull('autogopay_transaction_id')
            ->count();

        $this->ticketPaidCount = Ticket::where('eventner_id', $this->eventnerId)
            ->whereIn('status', ['PAID', 'CHECKED_IN'])
            ->count();
        $this->ticketRevenue = (int) Ticket::where('eventner_id', $this->eventnerId)
            ->whereIn('status', ['PAID', 'CHECKED_IN'])
            ->sum('total_amount');
        $this->ticketPendingCount = Ticket::where('eventner_id', $this->eventnerId)
            ->whereIn('status', ['PENDING', 'EXPIRED'])
            ->whereNotNull('autogopay_transaction_id')
            ->count();

        $this->totalRegistrations = Registration::where('eventner_id', $this->eventnerId)->count();
        $this->totalCategories = $this->eventner->competitionCategories()->count();
        
        // Count unique judges in this eventner (through categories)
        $this->totalJudges = Judge::where('eventner_id', $this->eventnerId)->count();

        // Recent registrations
        $this->recentRegistrations = Registration::with('competitionCategory')
            ->where('eventner_id', $this->eventnerId)
            ->orderBy('created_at', 'desc')
            ->limit(10)
            ->get();
    }

    /**
     * Ringkasan aktivitas untuk kartu kecil di Show — rincian di halaman
     * terpisah (admin.eventner.aktivitas).
     */
    public function getRecentActivitiesProperty(): Collection
    {
        $owner = $this->eventner->user;
        $eventnerId = $this->eventnerId;

        return Activity::with('causer')
            ->where(function ($q) use ($owner, $eventnerId) {
                // Perubahan data model yang langsung punya eventner_id
                foreach ([
                    Registration::class,
                    CompetitionCategory::class,
                    \App\Models\ChampionCategory::class,
                    \App\Models\AssessmentCategory::class,
                    Judge::class,
                ] as $type) {
                    $q->orWhere(function ($q) use ($type, $eventnerId) {
                        $q->where('subject_type', $type)
                            ->whereIn('subject_id', $type::where('eventner_id', $eventnerId)->pluck('id'));
                    });
                }

                // AssessmentSubCategory/Criteria tak punya eventner_id —
                // dilacak lewat rantai relasinya ke AssessmentCategory.
                $kategoriIds = \App\Models\AssessmentCategory::where('eventner_id', $eventnerId)->pluck('id');
                $subIds = \App\Models\AssessmentSubCategory::whereIn('assessment_category_id', $kategoriIds)->pluck('id');

                $q->orWhere(function ($q) use ($subIds) {
                    $q->where('subject_type', \App\Models\AssessmentSubCategory::class)
                        ->whereIn('subject_id', $subIds);
                })->orWhere(function ($q) use ($subIds) {
                    $q->where('subject_type', \App\Models\AssessmentCriteria::class)
                        ->whereIn('subject_id',
                            \App\Models\AssessmentCriteria::whereIn('assessment_sub_category_id', $subIds)->pluck('id'));
                });

                // Aktivitas sesi akun panitia (login/logout)
                if ($owner) {
                    $q->orWhere(function ($q) use ($owner) {
                        $q->where('causer_type', $owner::class)
                            ->where('causer_id', $owner->id)
                            ->whereIn('event', ['login', 'logout']);
                    });

                    // Aksi pada akun panitia itu sendiri
                    // (mis. approval/suspend oleh admin).
                    $q->orWhere(function ($q) use ($owner) {
                        $q->where('subject_type', $owner::class)
                            ->where('subject_id', $owner->id);
                    });
                }
            })
            ->latest()
            ->limit(5)
            ->get();
    }

    /**
     * Paket yang boleh dipasang admin.
     *
     * Paket "hubungi admin" (is_contact) IKUT ditawarkan — is_contact hanya
     * mengubah tombol di halaman harga publik, bukan fitur. Lihat catatan di
     * Admin\Eventner\Index::getPlansProperty().
     *
     * Pengecualian: paket yang sedang terpasang di event ini selalu ikut
     * ditampilkan, walau sudah dinonaktifkan. Tanpa itu, select tidak punya
     * opsi yang cocok dengan nilai saat ini dan admin terkunci — menyimpan
     * berarti memindahkan event ini ke paket lain tanpa jalan kembali.
     */
    public function getPlansProperty(): Collection
    {
        return SaasPlan::where(function ($q) {
                $q->where('is_active', true)
                  ->orWhere('id', $this->eventner->saas_plan_id);
            })
            ->orderBy('sort_order')
            ->get();
    }

    public function savePlan()
    {
        $this->validate([
            'planId' => [
                'required',
                // Paket nonaktif ditolak, kecuali paket yang sedang terpasang:
                // tanpa pengecualian ini, menyimpan ulang event yang paketnya
                // sudah dinonaktifkan akan gagal tanpa jalan keluar.
                Rule::exists('saas_plans', 'id')->where(function ($q) {
                    $q->where('is_active', 1);

                    if ($this->eventner->saas_plan_id !== null) {
                        $q->orWhere('id', $this->eventner->saas_plan_id);
                    }
                }),
            ],
        ], [], ['planId' => 'paket']);

        $plan = SaasPlan::findOrFail($this->planId);
        $this->eventner->assignPlan($plan);

        $this->loadData();

        session()->flash('success', "Paket event berhasil diubah ke \"{$plan->name}\".");
    }

    /**
     * Status modul per fitur eventner: jumlah data + akses (sesuai paket SaaS).
     */
    public function getFeatureStatusesProperty(): array
    {
        $e = $this->eventner;

        $modules = [
            'ticket' => [
                'label' => 'Tiket Online',
                'route' => 'eventner.tickets.index',
                'feature' => 'tickets',
                'icon' => 'ti-ticket',
                'count' => $e->tickets()->count(),
                'count_label' => 'Tiket',
                'meta' => $e->ticket_active
                    ? ($e->hasTicketPrice() ? 'Aktif — Rp ' . number_format((int) $e->startingTicketPrice(), 0, ',', '.') : 'Aktif — harga belum diisi')
                    : 'Belum diaktifkan',
            ],
            'vote' => [
                'label' => 'Voting',
                'route' => 'eventner.vote-results.index',
                'feature' => 'vote_results',
                'icon' => 'ti-heart',
                'count' => $e->voteTransactions()->count(),
                'count_label' => 'Transaksi',
                'meta' => $e->vote_active ? 'Aktif — Rp ' . number_format((int) $e->vote_price, 0, ',', '.') . '/vote' : 'Belum diaktifkan',
            ],
            'champion' => [
                'label' => 'Kategori Juara',
                'route' => null,
                'feature' => 'champion_categories',
                'icon' => 'ti-trophy',
                'count' => $e->championCategories()->count(),
                'count_label' => 'Kategori',
                'meta' => null,
            ],
            'format_nilai' => [
                'label' => 'Format Penilaian',
                'route' => 'eventner.format-nilai.builder',
                'feature' => 'format_nilai',
                'icon' => 'ti-checklist',
                'count' => $e->assessmentCategories()->count(),
                'count_label' => 'Aspek',
                'meta' => null,
            ],
            'drawing' => [
                'label' => 'Drawing / Undian',
                'route' => 'eventner.drawing.index',
                'feature' => 'drawing',
                'icon' => 'ti-arrows-shuffle',
                'count' => $e->registrations()->whereNotNull('qr_token')->count(),
                'count_label' => 'Peserta',
                'meta' => $e->drawing_code ? "Kode: {$e->drawing_code}" : null,
            ],
            'rundown' => [
                'label' => 'Rundown Acara',
                'route' => 'eventner.rundown.index',
                'feature' => 'rundown',
                'icon' => 'ti-list-details',
                'count' => $e->eventRundowns()->count(),
                'count_label' => 'Agenda',
                'meta' => null,
            ],
            'livestream' => [
                'label' => 'Livestream Overlay',
                'route' => 'eventner.livestream.index',
                'feature' => 'livestream',
                'icon' => 'ti-video',
                'count' => $e->overlaySetting ? 1 : 0,
                'count_label' => 'Setting',
                'meta' => $e->link_livestreaming ? 'Stream terhubung' : 'Belum ada stream',
            ],
            'sponsors' => [
                'label' => 'Sponsor & Partner',
                'route' => 'eventner.sponsors.index',
                'feature' => 'sponsors',
                'icon' => 'ti-affiliate',
                'count' => $e->sponsors()->count(),
                'count_label' => 'Sponsor',
                'meta' => null,
            ],
            'tenants' => [
                'label' => 'Tenant / Stand',
                'route' => 'eventner.tenants.index',
                'feature' => 'tenants',
                'icon' => 'ti-building-store',
                'count' => $e->tenants()->count(),
                'count_label' => 'Tenant',
                'meta' => null,
            ],
            'certificate' => [
                'label' => 'Sertifikat',
                'route' => 'eventner.certificate.index',
                'feature' => 'certificate',
                'icon' => 'ti-certificate',
                'count' => $e->certificateTemplates()->count(),
                'count_label' => 'Template',
                'meta' => null,
            ],
            'faq' => [
                'label' => 'FAQ',
                'route' => 'eventner.faq.index',
                'feature' => null,
                'icon' => 'ti-info-circle',
                'count' => $e->faqs()->count(),
                'count_label' => 'Pertanyaan',
                'meta' => null,
            ],
            'gallery' => [
                'label' => 'Galeri',
                'route' => 'eventner.gallery.index',
                'feature' => null,
                'icon' => 'ti-photo',
                'count' => $e->galleries()->count(),
                'count_label' => 'Foto',
                'meta' => null,
            ],
            'signature' => [
                'label' => 'TTD & Stempel',
                'route' => 'eventner.signatures.index',
                'feature' => null,
                'icon' => 'ti-signature',
                'count' => $e->signatures()->count(),
                'count_label' => 'TTD',
                'meta' => null,
            ],
            'bank' => [
                'label' => 'Rekening Bank',
                'route' => 'eventner.bank-accounts.index',
                'feature' => null,
                'icon' => 'ti-building-bank',
                'count' => $e->bankAccounts()->count(),
                'count_label' => 'Rekening',
                'meta' => null,
            ],
        ];

        // Tandai akses via gate eventner
        foreach ($modules as $key => &$m) {
            $m['locked'] = $m['feature'] !== null && !$e->canAccessFeature($m['feature']);
        }

        return $modules;
    }

    public function toggleVerification()
    {
        abort_unless(auth()->user()?->role === 'Admin', 403);

        $this->eventner = Eventner::findOrFail($this->eventnerId);

        if ($this->eventner->is_verified) {
            $this->eventner->update([
                'is_verified' => false,
                'verified_at' => null,
                'verified_by' => null,
            ]);
            session()->flash('success', 'Status verifikasi penyelenggara telah dicabut.');
        } else {
            $this->eventner->update([
                'is_verified' => true,
                'verified_at' => now(),
                'verified_by' => auth()->id(),
            ]);
            session()->flash('success', 'Penyelenggara berhasil diverifikasi.');
        }

        $this->loadData();
    }

    public function toggleFeatured()
    {
        abort_unless(auth()->user()?->role === 'Admin', 403);

        $this->eventner = Eventner::findOrFail($this->eventnerId);

        if ($this->eventner->status !== 'approved') {
            session()->flash('error', 'Hanya event yang sudah disetujui yang dapat dijadikan Featured.');
            return;
        }

        $next = ! $this->eventner->is_featured;
        $this->eventner->setFeatured($next);

        session()->flash('success', $next
            ? 'Event dijadikan Featured di laman landing.'
            : 'Event dihapus dari Featured laman landing.');

        $this->loadData();
    }

    public function saveHandoverSettings()
    {
        abort_unless(auth()->user()?->role === 'Admin', 403);

        $this->validate([
            'handover_tax_label' => 'required|string|max:120',
            'handover_tax_type' => 'required|in:percent,nominal',
            'handover_tax_value' => 'required|numeric|min:0',
            'handover_app_fee_label' => 'required|string|max:120',
            'handover_app_fee_type' => 'required|in:percent,nominal',
            'handover_app_fee_value' => 'required|numeric|min:0',
            'handover_first_party_name' => 'required|string|max:120',
            'handover_notes' => 'nullable|string|max:1000',
        ]);

        $eventner = Eventner::findOrFail($this->eventnerId);
        $eventner->update([
            'handover_tax_label' => trim($this->handover_tax_label),
            'handover_tax_type' => $this->handover_tax_type,
            'handover_tax_value' => (float) $this->handover_tax_value,
            'handover_app_fee_label' => trim($this->handover_app_fee_label),
            'handover_app_fee_type' => $this->handover_app_fee_type,
            'handover_app_fee_value' => (float) $this->handover_app_fee_value,
            'handover_first_party_name' => trim($this->handover_first_party_name),
            'handover_notes' => trim($this->handover_notes) ?: null,
        ]);

        session()->flash('success', 'Pengaturan potongan pajak, potongan aplikasi & Berita Acara berhasil disimpan.');
        $this->loadData();
    }

    public function syncPendingTransactions()
    {
        abort_unless(auth()->user()?->role === 'Admin', 403);

        $pendingVotes = VoteTransaction::where('eventner_id', $this->eventnerId)
            ->whereIn('status', ['PENDING', 'EXPIRED'])
            ->whereNotNull('autogopay_transaction_id')
            ->orderByDesc('id')
            ->take(100)
            ->get();

        $pendingTickets = Ticket::where('eventner_id', $this->eventnerId)
            ->whereIn('status', ['PENDING', 'EXPIRED'])
            ->whereNotNull('autogopay_transaction_id')
            ->orderByDesc('id')
            ->take(50)
            ->get();

        if ($pendingVotes->isEmpty() && $pendingTickets->isEmpty()) {
            session()->flash('success', 'Tidak ada transaksi Vote atau Tiket PENDING/EXPIRED untuk disinkronkan.');
            return;
        }

        $service = new AutoGoPay();
        $txnIds = $pendingVotes->pluck('autogopay_transaction_id', 'autogopay_transaction_id')
            ->merge($pendingTickets->pluck('autogopay_transaction_id', 'autogopay_transaction_id'))
            ->all();

        $statuses = [];
        foreach (array_chunk($txnIds, 50, true) as $chunk) {
            $statuses += $service->checkStatusMany($chunk);
        }

        $synced = 0;
        $errors = 0;

        foreach ($pendingVotes as $tx) {
            $status = $statuses[$tx->autogopay_transaction_id] ?? null;
            if ($status === null) {
                $errors++;
                continue;
            }
            if ($status === 'settlement') {
                if ($tx->claimPaid()) {
                    $synced++;
                }
            } elseif ($tx->status === 'PENDING' && in_array($status, ['expire', 'cancel'])) {
                if (VoteTransaction::where('id', $tx->id)->where('status', 'PENDING')->update(['status' => AutoGoPay::mapStatus($status)])) {
                    $synced++;
                }
            }
        }

        foreach ($pendingTickets as $ticket) {
            $status = $statuses[$ticket->autogopay_transaction_id] ?? null;
            if ($status === null) {
                $errors++;
                continue;
            }
            if ($status === 'settlement') {
                if ($ticket->claimPaid()) {
                    $synced++;
                }
            } elseif ($ticket->status === 'PENDING' && in_array($status, ['expire', 'cancel'])) {
                if (Ticket::where('id', $ticket->id)->where('status', 'PENDING')->update(['status' => AutoGoPay::mapStatus($status)])) {
                    $synced++;
                }
            }
        }

        $msg = "Rekonsiliasi AutoGoPay selesai: {$synced} transaksi diperbarui";
        if ($errors > 0) {
            $msg .= ", {$errors} gagal dicek";
        }
        session()->flash('success', $msg . '.');
        $this->loadData();
    }

    public function render()
    {
        return view('livewire.admin.eventner.show')
            ->title('Detail Event: ' . $this->eventner->nama_event . ' - ' . app_name());
    }
}
