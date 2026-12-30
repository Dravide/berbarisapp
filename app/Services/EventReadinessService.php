<?php

namespace App\Services;

use App\Models\AssessmentCategory;
use App\Models\AssessmentCriteria;
use App\Models\AssessmentScore;
use App\Models\CertificateTemplate;
use App\Models\ChampionCategory;
use App\Models\CompetitionCategory;
use App\Models\EventDocument;
use App\Models\Eventner;
use App\Models\EventnerBankAccount;
use App\Models\EventnerBarrack;
use App\Models\EventnerSignature;
use App\Models\EventRundown;
use App\Models\EventSchedule;
use App\Models\Judge;
use App\Models\Registration;
use App\Models\RegistrationPayment;
use App\Models\Ticket;
use App\Models\VoteTransaction;
use Carbon\Carbon;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;

class EventReadinessService
{
    /**
     * Evaluasi kesiapan satu event secara menyeluruh.
     *
     * @return array<string, mixed>
     */
    public function evaluate(Eventner $eventner): array
    {
        $metrics = $this->loadBatchMetrics(collect([$eventner->id]))[$eventner->id];

        return $this->buildReport($eventner, $metrics);
    }

    /**
     * Evaluasi banyak event sekaligus dengan query agregat per tabel (tanpa N+1).
     *
     * @param  Collection<int, Eventner>  $eventners
     * @return Collection<int, array<string, mixed>>
     */
    public function evaluateMany(Collection $eventners): Collection
    {
        if ($eventners->isEmpty()) {
            return collect();
        }

        $ids = $eventners->pluck('id')->filter()->values();
        $metricsByEvent = $this->loadBatchMetrics($ids);

        return $eventners->mapWithKeys(function (Eventner $eventner) use ($metricsByEvent) {
            return [$eventner->id => $this->buildReport($eventner, $metricsByEvent[$eventner->id])];
        });
    }

    /**
     * Ringkasan datar untuk widget dashboard Eventner (kompatibel dengan bentuk lama).
     *
     * @return array{percent: int, items: array<int, array<string, mixed>>, blockers_count: int, status: string}
     */
    public function summarizeForDashboard(Eventner $eventner): array
    {
        $report = $this->evaluate($eventner);

        $flat = collect($report['stages'])
            ->flatMap(fn (array $stage) => $stage['items'])
            ->filter(fn (array $item) => $item['status'] !== 'na')
            ->sortBy(function (array $item) {
                $statusOrder = match ($item['status']) {
                    'todo' => 0,
                    'partial' => 1,
                    default => 2,
                };
                $severityOrder = $item['severity'] === 'critical' ? 0 : 1;

                return $statusOrder * 10 + $severityOrder;
            })
            ->take(8)
            ->map(fn (array $item) => [
                'key' => $item['key'],
                'label' => $item['label'],
                'detail' => $item['detail'],
                'status' => $item['status'],
                'severity' => $item['severity'],
                'route' => $item['route'],
                'action' => $item['action'],
            ])
            ->values()
            ->all();

        return [
            'percent' => $report['score'],
            'items' => $flat,
            'blockers_count' => count($report['blockers']),
            'status' => $report['status'],
        ];
    }

    /**
     * Kumpulkan seluruh metrik dari database dalam satu batch query per tabel.
     *
     * @param  Collection<int, int>  $eventnerIds
     * @return array<int, array<string, int|bool>>
     */
    private function loadBatchMetrics(Collection $eventnerIds): array
    {
        $ids = $eventnerIds->all();

        $childCategories = CompetitionCategory::query()
            ->whereIn('eventner_id', $ids)
            ->whereNotNull('parent_id')
            ->get(['id', 'eventner_id', 'kuota', 'registration_fee']);

        $waveCategoryIds = DB::table('competition_fee_waves')
            ->whereIn('competition_category_id', $childCategories->pluck('id')->all() ?: [0])
            ->distinct()
            ->pluck('competition_category_id')
            ->flip();

        $catStats = [];
        foreach ($childCategories as $cat) {
            $eid = (int) $cat->eventner_id;
            $catStats[$eid] ??= ['total' => 0, 'with_kuota' => 0, 'has_fee' => false];
            $catStats[$eid]['total']++;
            if ((int) ($cat->kuota ?? 0) > 0) {
                $catStats[$eid]['with_kuota']++;
            }
            if (($cat->registration_fee !== null && (float) $cat->registration_fee > 0) || isset($waveCategoryIds[$cat->id])) {
                $catStats[$eid]['has_fee'] = true;
            }
        }

        $regStats = Registration::query()
            ->whereIn('eventner_id', $ids)
            ->selectRaw('eventner_id')
            ->selectRaw("SUM(CASE WHEN status_berkas != 'dibatalkan' THEN 1 ELSE 0 END) as active_total")
            ->selectRaw("SUM(CASE WHEN status_berkas IN ('Menunggu', 'booking') THEN 1 ELSE 0 END) as pending_docs")
            ->selectRaw("SUM(CASE WHEN status_berkas != 'dibatalkan' AND urutan_tampil IS NOT NULL THEN 1 ELSE 0 END) as drawn_total")
            ->selectRaw("SUM(CASE WHEN status_berkas != 'dibatalkan' AND daftar_ulang_at IS NOT NULL THEN 1 ELSE 0 END) as daftar_ulang_total")
            ->selectRaw("SUM(CASE WHEN status_berkas != 'dibatalkan' AND barrack_id IS NOT NULL THEN 1 ELSE 0 END) as barrack_assigned_total")
            ->groupBy('eventner_id')
            ->get()
            ->keyBy('eventner_id');

        $pendingPayments = RegistrationPayment::query()
            ->join('registrations', 'registrations.id', '=', 'registration_payments.registration_id')
            ->whereIn('registrations.eventner_id', $ids)
            ->where('registrations.is_active', true)
            ->where('registration_payments.status', RegistrationPayment::STATUS_PENDING)
            ->selectRaw('registrations.eventner_id, COUNT(*) as total')
            ->groupBy('registrations.eventner_id')
            ->pluck('total', 'eventner_id');

        $bankCounts = EventnerBankAccount::query()
            ->whereIn('eventner_id', $ids)
            ->where('is_active', true)
            ->selectRaw('eventner_id, COUNT(*) as total')
            ->groupBy('eventner_id')
            ->pluck('total', 'eventner_id');

        $docCounts = EventDocument::query()
            ->whereIn('eventner_id', $ids)
            ->selectRaw('eventner_id, COUNT(*) as total')
            ->groupBy('eventner_id')
            ->pluck('total', 'eventner_id');

        $judgeCounts = Judge::query()
            ->whereIn('eventner_id', $ids)
            ->selectRaw('eventner_id, COUNT(*) as total')
            ->groupBy('eventner_id')
            ->pluck('total', 'eventner_id');

        $assignedJudgeCounts = DB::table('competition_group_judge')
            ->join('judges', 'judges.id', '=', 'competition_group_judge.judge_id')
            ->whereIn('judges.eventner_id', $ids)
            ->selectRaw('judges.eventner_id, COUNT(DISTINCT competition_group_judge.judge_id) as total')
            ->groupBy('judges.eventner_id')
            ->pluck('total', 'eventner_id');

        $rubricCounts = AssessmentCategory::query()
            ->whereIn('eventner_id', $ids)
            ->selectRaw('eventner_id, COUNT(*) as total')
            ->groupBy('eventner_id')
            ->pluck('total', 'eventner_id');

        $criteriaCounts = AssessmentCriteria::query()
            ->join('assessment_sub_categories', 'assessment_sub_categories.id', '=', 'assessment_criterias.assessment_sub_category_id')
            ->join('assessment_categories', 'assessment_categories.id', '=', 'assessment_sub_categories.assessment_category_id')
            ->whereIn('assessment_categories.eventner_id', $ids)
            ->selectRaw('assessment_categories.eventner_id, COUNT(*) as total')
            ->groupBy('assessment_categories.eventner_id')
            ->pluck('total', 'eventner_id');

        $championCounts = ChampionCategory::query()
            ->whereIn('eventner_id', $ids)
            ->selectRaw('eventner_id, COUNT(*) as total')
            ->groupBy('eventner_id')
            ->pluck('total', 'eventner_id');

        $rundownCounts = EventRundown::query()
            ->whereIn('eventner_id', $ids)
            ->selectRaw('eventner_id, COUNT(*) as total')
            ->groupBy('eventner_id')
            ->pluck('total', 'eventner_id');

        $scheduleCounts = EventSchedule::query()
            ->whereIn('eventner_id', $ids)
            ->selectRaw('eventner_id, COUNT(*) as total')
            ->groupBy('eventner_id')
            ->pluck('total', 'eventner_id');

        $barrackCounts = EventnerBarrack::query()
            ->whereIn('eventner_id', $ids)
            ->selectRaw('eventner_id, COUNT(*) as total')
            ->groupBy('eventner_id')
            ->pluck('total', 'eventner_id');

        $certTemplateCounts = CertificateTemplate::query()
            ->whereIn('eventner_id', $ids)
            ->selectRaw('eventner_id, COUNT(*) as total')
            ->groupBy('eventner_id')
            ->pluck('total', 'eventner_id');

        $signatureCounts = EventnerSignature::query()
            ->whereIn('eventner_id', $ids)
            ->selectRaw('eventner_id, COUNT(*) as total')
            ->groupBy('eventner_id')
            ->pluck('total', 'eventner_id');

        $scoredRegCounts = AssessmentScore::query()
            ->whereIn('eventner_id', $ids)
            ->selectRaw('eventner_id, COUNT(DISTINCT registration_id) as total')
            ->groupBy('eventner_id')
            ->pluck('total', 'eventner_id');

        $stuckThreshold = now()->subHours(2);

        $stuckVotes = VoteTransaction::query()
            ->whereIn('eventner_id', $ids)
            ->whereIn('status', ['PENDING', 'EXPIRED'])
            ->where('created_at', '<', $stuckThreshold)
            ->selectRaw('eventner_id, COUNT(*) as total')
            ->groupBy('eventner_id')
            ->pluck('total', 'eventner_id');

        $stuckTickets = Ticket::query()
            ->whereIn('eventner_id', $ids)
            ->where('status', 'PENDING')
            ->where('created_at', '<', $stuckThreshold)
            ->selectRaw('eventner_id, COUNT(*) as total')
            ->groupBy('eventner_id')
            ->pluck('total', 'eventner_id');

        $result = [];
        foreach ($ids as $eid) {
            $reg = $regStats->get($eid);
            $cat = $catStats[$eid] ?? ['total' => 0, 'with_kuota' => 0, 'has_fee' => false];

            $result[$eid] = [
                'categories_total' => (int) $cat['total'],
                'categories_with_kuota' => (int) $cat['with_kuota'],
                'has_registration_fee' => (bool) $cat['has_fee'],
                'registrations_active' => (int) ($reg->active_total ?? 0),
                'pending_docs' => (int) ($reg->pending_docs ?? 0),
                'drawn_total' => (int) ($reg->drawn_total ?? 0),
                'daftar_ulang_total' => (int) ($reg->daftar_ulang_total ?? 0),
                'barrack_assigned_total' => (int) ($reg->barrack_assigned_total ?? 0),
                'pending_payments' => (int) ($pendingPayments[$eid] ?? 0),
                'bank_accounts' => (int) ($bankCounts[$eid] ?? 0),
                'documents' => (int) ($docCounts[$eid] ?? 0),
                'judges' => (int) ($judgeCounts[$eid] ?? 0),
                'assigned_judges' => (int) ($assignedJudgeCounts[$eid] ?? 0),
                'rubrics' => (int) ($rubricCounts[$eid] ?? 0),
                'criterias' => (int) ($criteriaCounts[$eid] ?? 0),
                'champion_categories' => (int) ($championCounts[$eid] ?? 0),
                'rundowns' => (int) ($rundownCounts[$eid] ?? 0),
                'schedules' => (int) ($scheduleCounts[$eid] ?? 0),
                'barracks' => (int) ($barrackCounts[$eid] ?? 0),
                'cert_templates' => (int) ($certTemplateCounts[$eid] ?? 0),
                'signatures' => (int) ($signatureCounts[$eid] ?? 0),
                'scored_registrations' => (int) ($scoredRegCounts[$eid] ?? 0),
                'stuck_votes' => (int) ($stuckVotes[$eid] ?? 0),
                'stuck_tickets' => (int) ($stuckTickets[$eid] ?? 0),
            ];
        }

        return $result;
    }

    /**
     * Susun laporan kesiapan terstruktur per tahap dari data event dan metrik.
     *
     * @param  array<string, int|bool>  $m
     * @return array<string, mixed>
     */
    private function buildReport(Eventner $eventner, array $m): array
    {
        $daysUntil = $this->computeDaysUntilEvent($eventner);
        $eventPhase = $this->resolveEventPhase($eventner, $daysUntil);

        $stages = [
            $this->buildStagePublikasi($eventner, $m),
            $this->buildStagePendaftaran($eventner, $m),
            $this->buildStagePenilaian($eventner, $m),
            $this->buildStageHariH($eventner, $m),
            $this->buildStagePascaDanTambahan($eventner, $m),
        ];

        $totalWeight = 0.0;
        $earnedWeight = 0.0;
        $blockers = [];
        $recommended = [];
        $doneCount = 0;
        $applicableCount = 0;

        foreach ($stages as $sIdx => $stage) {
            $stageTotal = 0.0;
            $stageEarned = 0.0;
            $stageApplicable = 0;
            $stageDone = 0;

            foreach ($stage['items'] as $item) {
                if ($item['status'] === 'na') {
                    continue;
                }

                $weight = $item['severity'] === 'critical' ? 2.0 : 1.0;
                $factor = match ($item['status']) {
                    'done' => 1.0,
                    'partial' => 0.5,
                    default => 0.0,
                };

                $stageTotal += $weight;
                $stageEarned += $weight * $factor;
                $stageApplicable++;
                if ($item['status'] === 'done') {
                    $stageDone++;
                }

                $totalWeight += $weight;
                $earnedWeight += $weight * $factor;
                $applicableCount++;
                if ($item['status'] === 'done') {
                    $doneCount++;
                }

                if ($item['status'] !== 'done') {
                    $entry = $item + ['stage_key' => $stage['key'], 'stage_title' => $stage['title']];
                    if ($item['severity'] === 'critical') {
                        $blockers[] = $entry;
                    } else {
                        $recommended[] = $entry;
                    }
                }
            }

            $stages[$sIdx]['score'] = $stageTotal > 0 ? (int) round(($stageEarned / $stageTotal) * 100) : 100;
            $stages[$sIdx]['done_count'] = $stageDone;
            $stages[$sIdx]['total_count'] = $stageApplicable;
        }

        $score = $totalWeight > 0 ? (int) round(($earnedWeight / $totalWeight) * 100) : 0;

        // Risiko operasional tambahan untuk Radar Kesehatan Admin
        $operationalFlags = $this->buildOperationalFlags($eventner, $m, $daysUntil);

        $criticalBlockersCount = count($blockers);
        $hasUrgentWindow = $daysUntil !== null && $daysUntil >= 0 && $daysUntil <= 7;

        if ($eventPhase === 'selesai') {
            $status = $score >= 80 ? 'siap' : 'perhatian';
        } elseif ($score < 55 || ($hasUrgentWindow && $criticalBlockersCount > 0)) {
            $status = 'kritis';
        } elseif ($score < 85 || $criticalBlockersCount > 0 || count($operationalFlags) > 0) {
            $status = 'perhatian';
        } else {
            $status = 'siap';
        }

        return [
            'eventner_id' => $eventner->id,
            'score' => $score,
            'status' => $status,
            'status_label' => match ($status) {
                'siap' => 'Siap',
                'perhatian' => 'Perlu Perhatian',
                default => 'Kritis',
            },
            'days_until_event' => $daysUntil,
            'event_phase' => $eventPhase,
            'done_count' => $doneCount,
            'total_count' => $applicableCount,
            'blockers' => $blockers,
            'recommended' => $recommended,
            'operational_flags' => $operationalFlags,
            'stages' => $stages,
            'counts' => $m,
        ];
    }

    private function buildStagePublikasi(Eventner $eventner, array $m): array
    {
        $hasCoreInfo = filled($eventner->nama_event)
            && filled($eventner->diselenggarakan_oleh)
            && filled($eventner->lokasi)
            && filled($eventner->tanggal);
        $hasVisual = filled($eventner->logo_event) && filled($eventner->poster);
        $hasPartialVisual = filled($eventner->logo_event) || filled($eventner->poster);

        return [
            'key' => 'publikasi',
            'title' => 'Profil dan Publikasi',
            'subtitle' => 'Identitas lomba, visual promosi, dan panduan juknis bagi calon peserta.',
            'items' => [
                [
                    'key' => 'profil_dasar',
                    'label' => 'Identitas dan jadwal utama event',
                    'detail' => $hasCoreInfo
                        ? 'Nama event, penyelenggara, lokasi, dan tanggal pelaksanaan sudah lengkap.'
                        : 'Lengkapi nama event, penyelenggara, lokasi, dan tanggal pelaksanaan.',
                    'status' => $hasCoreInfo ? 'done' : 'todo',
                    'severity' => 'critical',
                    'route' => route('eventner.profile.index'),
                    'action' => 'Atur Profil',
                    'locked' => false,
                ],
                [
                    'key' => 'branding_visual',
                    'label' => 'Logo dan poster event',
                    'detail' => $hasVisual
                        ? 'Logo dan poster sudah terunggah untuk laman publik dan sertifikat.'
                        : ($hasPartialVisual ? 'Baru salah satu antara logo atau poster yang terunggah.' : 'Logo dan poster event belum diunggah.'),
                    'status' => $hasVisual ? 'done' : ($hasPartialVisual ? 'partial' : 'todo'),
                    'severity' => 'recommended',
                    'route' => route('eventner.profile.index'),
                    'action' => 'Unggah Visual',
                    'locked' => false,
                ],
                [
                    'key' => 'dokumen_juknis',
                    'label' => 'Dokumen juknis perlombaan',
                    'detail' => $m['documents'] > 0
                        ? "{$m['documents']} dokumen tersedia untuk diunduh pelatih dan peserta."
                        : 'Belum ada berkas juknis atau surat edaran yang diunggah.',
                    'status' => $m['documents'] > 0 ? 'done' : 'todo',
                    'severity' => 'recommended',
                    'route' => route('eventner.documents.index'),
                    'action' => 'Kelola Dokumen',
                    'locked' => false,
                ],
            ],
        ];
    }

    private function buildStagePendaftaran(Eventner $eventner, array $m): array
    {
        $catStatus = $m['categories_total'] === 0
            ? 'todo'
            : ($m['categories_with_kuota'] === $m['categories_total'] ? 'done' : 'partial');

        $hasRegWindow = filled($eventner->tanggal_pendaftaran);
        $hasTm = filled($eventner->technical_meeting);
        $windowStatus = ($hasRegWindow && $hasTm) ? 'done' : ($hasRegWindow ? 'partial' : 'todo');

        $bankStatus = ! $m['has_registration_fee']
            ? 'na'
            : ($m['bank_accounts'] > 0 ? 'done' : 'todo');

        $antreanStatus = ($m['registrations_active'] === 0)
            ? 'na'
            : (($m['pending_payments'] === 0 && $m['pending_docs'] === 0) ? 'done' : 'partial');

        return [
            'key' => 'pendaftaran',
            'title' => 'Pendaftaran dan Keuangan',
            'subtitle' => 'Kategori lomba, kuota, batas pendaftaran, rekening, dan antrean verifikasi.',
            'items' => [
                [
                    'key' => 'kategori_lomba',
                    'label' => 'Kategori lomba dan kuota',
                    'detail' => $m['categories_total'] === 0
                        ? 'Belum ada tingkat lomba yang dibuat.'
                        : ($m['categories_with_kuota'] === $m['categories_total']
                            ? "{$m['categories_total']} tingkat lomba siap dengan kuota."
                            : "{$m['categories_with_kuota']} dari {$m['categories_total']} tingkat sudah memiliki kuota."),
                    'status' => $catStatus,
                    'severity' => 'critical',
                    'route' => route('eventner.competition-categories.index'),
                    'action' => 'Atur Kategori',
                    'locked' => false,
                ],
                [
                    'key' => 'jadwal_pendaftaran',
                    'label' => 'Batas pendaftaran dan technical meeting',
                    'detail' => $windowStatus === 'done'
                        ? 'Batas pendaftaran dan jadwal technical meeting sudah ditetapkan.'
                        : ($hasRegWindow
                            ? 'Batas pendaftaran sudah ada, jadwal technical meeting belum diisi.'
                            : 'Batas pendaftaran belum ditetapkan sehingga formulir publik masih tertutup.'),
                    'status' => $windowStatus,
                    'severity' => 'recommended',
                    'route' => route('eventner.profile.index'),
                    'action' => 'Atur Jadwal',
                    'locked' => false,
                ],
                [
                    'key' => 'rekening_bank',
                    'label' => 'Rekening penerimaan biaya pendaftaran',
                    'detail' => ! $m['has_registration_fee']
                        ? 'Tidak diperlukan karena semua kategori gratis.'
                        : ($m['bank_accounts'] > 0
                            ? "{$m['bank_accounts']} rekening bank aktif tersedia untuk peserta."
                            : 'Ada kategori berbayar tetapi belum ada rekening bank aktif.'),
                    'status' => $bankStatus,
                    'severity' => 'critical',
                    'route' => route('eventner.bank-accounts.index'),
                    'action' => 'Tambah Rekening',
                    'locked' => false,
                ],
                [
                    'key' => 'verifikasi_antrean',
                    'label' => 'Verifikasi pembayaran dan berkas peserta',
                    'detail' => $m['registrations_active'] === 0
                        ? 'Belum ada pasukan terdaftar.'
                        : ($antreanStatus === 'done'
                            ? "Seluruh {$m['registrations_active']} pasukan tidak memiliki antrean verifikasi."
                            : "{$m['pending_payments']} bukti bayar dan {$m['pending_docs']} berkas masih menunggu verifikasi."),
                    'status' => $antreanStatus,
                    'severity' => 'recommended',
                    'route' => $m['pending_payments'] > 0 ? route('eventner.finance.index') : route('eventner.participants.index'),
                    'action' => $m['pending_payments'] > 0 ? 'Verifikasi Bayar' : 'Periksa Berkas',
                    'locked' => false,
                ],
            ],
        ];
    }

    private function buildStagePenilaian(Eventner $eventner, array $m): array
    {
        $rubricStatus = $m['rubrics'] === 0
            ? 'todo'
            : ($m['criterias'] > 0 ? 'done' : 'partial');

        $judgeStatus = $m['judges'] === 0
            ? 'todo'
            : ($m['assigned_judges'] > 0 ? 'done' : 'partial');

        $championLocked = ! $eventner->canAccessFeature('champion_categories');
        $championStatus = $championLocked
            ? 'na'
            : ($m['champion_categories'] > 0 ? 'done' : 'todo');

        return [
            'key' => 'penilaian',
            'title' => 'Teknis dan Penilaian Juri',
            'subtitle' => 'Rubrik penilaian, kriteria skor, penugasan juri, dan kategori juara.',
            'items' => [
                [
                    'key' => 'format_nilai',
                    'label' => 'Format penilaian dan kriteria skor',
                    'detail' => $rubricStatus === 'done'
                        ? "{$m['rubrics']} rubrik penilaian dengan {$m['criterias']} kriteria aktif."
                        : ($m['rubrics'] > 0
                            ? "{$m['rubrics']} rubrik sudah dibuat tetapi belum memiliki kriteria skor."
                            : 'Format penilaian belum dibuat.'),
                    'status' => $rubricStatus,
                    'severity' => 'critical',
                    'route' => route('eventner.format-nilai.builder'),
                    'action' => 'Kelola Format',
                    'locked' => ! $eventner->canAccessFeature('format_nilai'),
                ],
                [
                    'key' => 'penugasan_juri',
                    'label' => 'Daftar juri dan penugasan ke kategori',
                    'detail' => $judgeStatus === 'done'
                        ? "{$m['assigned_judges']} dari {$m['judges']} juri sudah ditugaskan ke tingkat atau grup."
                        : ($m['judges'] > 0
                            ? "{$m['judges']} juri sudah terdaftar, tetapi belum ditugaskan ke tingkat atau grup lomba."
                            : 'Belum ada juri yang ditambahkan.'),
                    'status' => $judgeStatus,
                    'severity' => 'critical',
                    'route' => $m['judges'] > 0 ? route('eventner.competition-categories.index') : route('eventner.judges.index'),
                    'action' => $m['judges'] > 0 ? 'Tugaskan Juri' : 'Tambah Juri',
                    'locked' => false,
                ],
                [
                    'key' => 'kategori_juara',
                    'label' => 'Konfigurasi kategori juara',
                    'detail' => $championLocked
                        ? 'Modul kategori juara tidak termasuk dalam paket saat ini.'
                        : ($m['champion_categories'] > 0
                            ? "{$m['champion_categories']} kategori juara sudah dikonfigurasi."
                            : 'Kategori juara belum dikonfigurasi untuk perhitungan otomatis.'),
                    'status' => $championStatus,
                    'severity' => 'recommended',
                    'route' => route('eventner.champion-categories.index'),
                    'action' => 'Atur Juara',
                    'locked' => $championLocked,
                ],
            ],
        ];
    }

    private function buildStageHariH(Eventner $eventner, array $m): array
    {
        $undianStatus = $m['registrations_active'] === 0
            ? 'na'
            : ($m['drawn_total'] >= $m['registrations_active']
                ? 'done'
                : ($m['drawn_total'] > 0 ? 'partial' : 'todo'));

        $rundownLocked = ! $eventner->canAccessFeature('rundown') && ! $eventner->canAccessFeature('schedule');
        $hasRundownOrSchedule = $m['rundowns'] > 0 || $m['schedules'] > 0;
        $rundownStatus = $rundownLocked
            ? 'na'
            : ($hasRundownOrSchedule ? 'done' : 'todo');

        $barrackStatus = $m['barracks'] === 0
            ? ($m['registrations_active'] > 0 ? 'todo' : 'na')
            : ($m['registrations_active'] === 0 || $m['barrack_assigned_total'] >= $m['registrations_active'] ? 'done' : 'partial');

        $posAccessReady = filled($eventner->daftar_ulang_token) || filled($eventner->dp_token);

        return [
            'key' => 'hari_h',
            'title' => 'Operasional Hari-H',
            'subtitle' => 'Nomor tampil, rundown lapangan, pembagian barak, dan tautan petugas pos.',
            'items' => [
                [
                    'key' => 'nomor_tampil',
                    'label' => 'Undian nomor urut tampil peserta',
                    'detail' => $m['registrations_active'] === 0
                        ? 'Menunggu pasukan terdaftar sebelum pengundian.'
                        : ($undianStatus === 'done'
                            ? "Seluruh {$m['drawn_total']} pasukan sudah mendapat nomor tampil."
                            : "{$m['drawn_total']} dari {$m['registrations_active']} pasukan sudah mendapat nomor tampil."),
                    'status' => $undianStatus,
                    'severity' => 'critical',
                    'route' => $eventner->canAccessFeature('drawing') ? route('eventner.drawing.index') : route('eventner.daftar-ulang.index'),
                    'action' => 'Atur Undian',
                    'locked' => false,
                ],
                [
                    'key' => 'rundown_jadwal',
                    'label' => 'Rundown acara atau jadwal pertandingan',
                    'detail' => $rundownLocked
                        ? 'Modul rundown tidak termasuk dalam paket saat ini.'
                        : ($hasRundownOrSchedule
                            ? "{$m['rundowns']} item rundown dan {$m['schedules']} jadwal pertandingan tersedia."
                            : 'Rundown acara maupun jadwal pertandingan belum dibuat.'),
                    'status' => $rundownStatus,
                    'severity' => 'recommended',
                    'route' => route('eventner.rundown.index'),
                    'action' => 'Susun Rundown',
                    'locked' => $rundownLocked,
                ],
                [
                    'key' => 'barak_peserta',
                    'label' => 'Pembagian barak istirahat peserta',
                    'detail' => $barrackStatus === 'na'
                        ? 'Opsional sebelum ada peserta terdaftar.'
                        : ($m['barracks'] === 0
                            ? 'Belum ada ruang barak yang disiapkan untuk pasukan.'
                            : "{$m['barracks']} barak tersedia, {$m['barrack_assigned_total']} dari {$m['registrations_active']} pasukan sudah ditempatkan."),
                    'status' => $barrackStatus,
                    'severity' => 'recommended',
                    'route' => route('eventner.barracks.index'),
                    'action' => 'Kelola Barak',
                    'locked' => false,
                ],
                [
                    'key' => 'akses_petugas',
                    'label' => 'Tautan akses petugas Daftar Ulang dan Pos DP',
                    'detail' => $posAccessReady
                        ? 'Magic link petugas meja daftar ulang atau Pos DP sudah aktif.'
                        : 'Buka halaman Pos DP atau Pusat Magic Link untuk menyiapkan akses petugas lapangan.',
                    'status' => $posAccessReady ? 'done' : 'partial',
                    'severity' => 'recommended',
                    'route' => route('eventner.magic-links.index'),
                    'action' => 'Buka Magic Link',
                    'locked' => false,
                ],
            ],
        ];
    }

    private function buildStagePascaDanTambahan(Eventner $eventner, array $m): array
    {
        $certLocked = ! $eventner->canAccessFeature('certificate');
        $certStatus = $certLocked
            ? 'na'
            : (($m['cert_templates'] > 0 && $m['signatures'] > 0)
                ? 'done'
                : ($m['cert_templates'] > 0 || $m['signatures'] > 0 ? 'partial' : 'todo'));

        $ticketStatus = ! $eventner->ticket_active
            ? 'na'
            : (($eventner->hasTicketPrice() && $eventner->ticket_start && $eventner->ticket_end) ? 'done' : 'partial');

        $voteStatus = ! $eventner->vote_active
            ? 'na'
            : (($eventner->vote_price && $eventner->vote_start && $eventner->vote_end) ? 'done' : 'partial');

        return [
            'key' => 'tambahan',
            'title' => 'Sertifikat dan Modul Aktif',
            'subtitle' => 'Hanya memeriksa modul yang diaktifkan oleh penyelenggara.',
            'items' => [
                [
                    'key' => 'sertifikat_ttd',
                    'label' => 'Template sertifikat dan tanda tangan',
                    'detail' => $certLocked
                        ? 'Modul sertifikat tidak termasuk dalam paket saat ini.'
                        : ($certStatus === 'done'
                            ? "{$m['cert_templates']} template sertifikat dan {$m['signatures']} tanda tangan siap."
                            : ($m['cert_templates'] > 0
                                ? 'Template sertifikat sudah ada, tanda tangan dan stempel belum diunggah.'
                                : 'Template sertifikat belum disiapkan.')),
                    'status' => $certStatus,
                    'severity' => 'recommended',
                    'route' => $m['cert_templates'] > 0 ? route('eventner.signatures.index') : route('eventner.certificate.index'),
                    'action' => $m['cert_templates'] > 0 ? 'Atur TTD' : 'Buat Template',
                    'locked' => $certLocked,
                ],
                [
                    'key' => 'modul_tiket',
                    'label' => 'Jadwal dan harga tiket penonton',
                    'detail' => ! $eventner->ticket_active
                        ? 'Modul tiket penonton tidak diaktifkan.'
                        : ($ticketStatus === 'done'
                            ? 'Harga dan jadwal penjualan tiket penonton sudah lengkap.'
                            : 'Modul tiket aktif, namun harga atau jadwal penjualan belum lengkap.'),
                    'status' => $ticketStatus,
                    'severity' => 'recommended',
                    'route' => route('eventner.tickets.settings'),
                    'action' => 'Pengaturan Tiket',
                    'locked' => ! $eventner->canAccessFeature('ticket_settings'),
                ],
                [
                    'key' => 'modul_voting',
                    'label' => 'Jadwal dan tarif voting penonton',
                    'detail' => ! $eventner->vote_active
                        ? 'Modul voting tidak diaktifkan.'
                        : ($voteStatus === 'done'
                            ? 'Tarif dan jadwal voting sudah ditetapkan.'
                            : 'Modul voting aktif, namun tarif atau jadwal mulai dan selesai belum lengkap.'),
                    'status' => $voteStatus,
                    'severity' => 'recommended',
                    'route' => route('eventner.vote-settings.index'),
                    'action' => 'Pengaturan Vote',
                    'locked' => ! $eventner->canAccessFeature('vote_settings'),
                ],
            ],
        ];
    }

    /**
     * Sinyal risiko operasional untuk Radar Kesehatan Admin.
     *
     * @param  array<string, int|bool>  $m
     * @return array<int, array{severity: string, label: string}>
     */
    private function buildOperationalFlags(Eventner $eventner, array $m, ?int $daysUntil): array
    {
        $flags = [];

        if ($eventner->isTrialExpired()) {
            $flags[] = ['severity' => 'danger', 'label' => 'Trial berakhir dan modul premium terkunci'];
        } elseif ($eventner->isOnTrial() && $eventner->trialDaysLeft() <= 3) {
            $flags[] = ['severity' => 'warning', 'label' => "Trial tersisa {$eventner->trialDaysLeft()} hari"];
        }

        if ($m['stuck_votes'] > 0) {
            $flags[] = ['severity' => 'warning', 'label' => "{$m['stuck_votes']} transaksi vote tertahan lebih dari 2 jam"];
        }

        if ($m['stuck_tickets'] > 0) {
            $flags[] = ['severity' => 'warning', 'label' => "{$m['stuck_tickets']} transaksi tiket tertahan lebih dari 2 jam"];
        }

        if ($m['pending_payments'] > 0 && $daysUntil !== null && $daysUntil <= 3 && $daysUntil >= 0) {
            $flags[] = ['severity' => 'warning', 'label' => "{$m['pending_payments']} bukti bayar belum diverifikasi mendekati Hari-H"];
        }

        return $flags;
    }

    private function computeDaysUntilEvent(Eventner $eventner): ?int
    {
        if (! filled($eventner->tanggal)) {
            return null;
        }

        try {
            $eventDate = Carbon::parse($eventner->tanggal)->startOfDay();

            return (int) now()->startOfDay()->diffInDays($eventDate, false);
        } catch (\Throwable) {
            return null;
        }
    }

    private function resolveEventPhase(Eventner $eventner, ?int $daysUntil): string
    {
        if ($daysUntil === null) {
            return 'belum_dijadwalkan';
        }

        $endDate = filled($eventner->tanggal_akhir) ? Carbon::parse($eventner->tanggal_akhir)->endOfDay() : Carbon::parse($eventner->tanggal)->endOfDay();

        if ($daysUntil <= 0 && now()->lte($endDate)) {
            return 'berlangsung';
        }

        if (now()->gt($endDate)) {
            return 'selesai';
        }

        return $daysUntil <= 7 ? 'mendesak' : 'mendatang';
    }
}
