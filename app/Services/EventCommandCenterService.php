<?php

namespace App\Services;

use App\Models\AssessmentCategory;
use App\Models\AssessmentScore;
use App\Models\CompetitionCategory;
use App\Models\CompetitionGroup;
use App\Models\Eventner;
use App\Models\EventRundown;
use App\Models\Judge;
use App\Models\Registration;
use App\Models\RegistrationPayment;
use App\Models\Ticket;
use Carbon\Carbon;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;

class EventCommandCenterService
{
    /**
     * Kumpulkan seluruh kondisi operasional Hari-H untuk satu event.
     *
     * @return array<string, mixed>
     */
    public function snapshot(Eventner $eventner, ?int $categoryId = null, string $stageFilter = 'all', string $search = ''): array
    {
        $dp1Role = $eventner->dpPosRole('dp1');

        $categories = CompetitionCategory::query()
            ->where('eventner_id', $eventner->id)
            ->whereNotNull('parent_id')
            ->with('parent')
            ->orderBy('sort_order')
            ->orderBy('name')
            ->get();

        $registrations = Registration::query()
            ->with(['competitionCategory.parent', 'competitionGroup', 'barrack'])
            ->where('eventner_id', $eventner->id)
            ->where('status_berkas', '!=', 'dibatalkan')
            ->when($categoryId, fn ($q) => $q->where('competition_category_id', $categoryId))
            ->orderByRaw('CASE WHEN urutan_tampil IS NULL THEN 1 ELSE 0 END, urutan_tampil ASC, nama_sekolah ASC')
            ->get();

        $judges = Judge::query()
            ->where('eventner_id', $eventner->id)
            ->orderBy('name')
            ->get();

        $assignmentRows = DB::table('competition_group_judge')
            ->whereIn('judge_id', $judges->pluck('id')->all() ?: [0])
            ->get();

        $expectedJudgesMap = $this->buildExpectedJudgesMap($registrations, $judges, $assignmentRows);

        $scoreStats = AssessmentScore::query()
            ->where('eventner_id', $eventner->id)
            ->when($registrations->isNotEmpty(), fn ($q) => $q->whereIn('registration_id', $registrations->pluck('id')->all()))
            ->selectRaw('registration_id, judge_id, COUNT(*) as criteria_count, SUM(CASE WHEN is_finalized = 1 THEN 1 ELSE 0 END) as finalized_count, MAX(updated_at) as last_scored_at')
            ->groupBy('registration_id', 'judge_id')
            ->get();

        $scoresByReg = $scoreStats->groupBy('registration_id');
        $scoresByJudge = $scoreStats->groupBy('judge_id');

        $rows = $registrations->map(function (Registration $reg) use ($dp1Role, $expectedJudgesMap, $scoresByReg) {
            // Samakan pemetaan DP 1 & DP 2 dengan McBoard agar tidak tertukar.
            $dp1At = $dp1Role === 'absen' ? $reg->dp2_at : $reg->dp1_at;
            $dp2At = $dp1Role === 'absen' ? $reg->dp1_at : $reg->dp2_at;

            $expectedJudgeIds = $expectedJudgesMap[$reg->id] ?? [];
            $regScores = $scoresByReg->get($reg->id, collect());
            $scoredJudgeIds = $regScores->pluck('judge_id')->map(fn ($id) => (int) $id)->unique()->values()->all();
            $finalizedJudgeIds = $regScores
                ->filter(fn ($row) => (int) $row->finalized_count > 0)
                ->pluck('judge_id')
                ->map(fn ($id) => (int) $id)
                ->unique()
                ->values()
                ->all();

            $expectedCount = count($expectedJudgeIds);
            $scoredCount = count($scoredJudgeIds);
            $finalizedCount = count($finalizedJudgeIds);
            $scoringComplete = $expectedCount > 0
                ? count(array_diff($expectedJudgeIds, $finalizedJudgeIds)) === 0
                : $finalizedCount > 0;
            $scoringPartial = ! $scoringComplete && ($scoredCount > 0 || $finalizedCount > 0);

            $stage = $this->resolveTeamStage(
                (bool) $reg->daftar_ulang_at,
                (bool) $dp1At,
                (bool) $dp2At,
                $scoringComplete,
                $scoringPartial,
            );

            $missingJudgeIds = $expectedCount > 0
                ? array_values(array_diff($expectedJudgeIds, $finalizedJudgeIds))
                : [];

            return [
                'id' => $reg->id,
                'registration' => $reg,
                'urutan_tampil' => $reg->urutan_tampil,
                'display_name' => $reg->display_name,
                'category_name' => $reg->competitionCategory?->full_name ?? '-',
                'group_name' => $reg->competitionGroup?->name,
                'barrack_name' => $reg->barrack?->name,
                'daftar_ulang_at' => $reg->daftar_ulang_at,
                'dp1_at' => $dp1At,
                'dp2_at' => $dp2At,
                'expected_judges' => $expectedCount,
                'scored_judges' => $scoredCount,
                'finalized_judges' => $finalizedCount,
                'missing_judge_ids' => $missingJudgeIds,
                'scoring_complete' => $scoringComplete,
                'scoring_partial' => $scoringPartial,
                'stage' => $stage,
                'stage_label' => $this->stageLabel($stage),
                'last_scored_at' => $regScores->max('last_scored_at'),
            ];
        });

        $pipeline = [
            'total' => $rows->count(),
            'daftar_ulang' => $rows->filter(fn (array $r) => $r['daftar_ulang_at'] !== null)->count(),
            'belum_hadir' => $rows->filter(fn (array $r) => $r['daftar_ulang_at'] === null)->count(),
            'dp1' => $rows->filter(fn (array $r) => $r['stage'] === 'dp1')->count(),
            'dp2' => $rows->filter(fn (array $r) => $r['stage'] === 'dp2')->count(),
            'scoring_partial' => $rows->filter(fn (array $r) => $r['stage'] === 'scoring_partial')->count(),
            'selesai' => $rows->filter(fn (array $r) => $r['stage'] === 'selesai')->count(),
        ];

        $judgeMonitor = $this->buildJudgeMonitor($judges, $rows, $scoresByJudge);
        $rundownMonitor = $this->buildRundownMonitor($eventner, $categoryId, $rows);

        $pendingPayments = RegistrationPayment::query()
            ->where('status', RegistrationPayment::STATUS_PENDING)
            ->whereHas('registration', fn ($q) => $q->where('eventner_id', $eventner->id))
            ->count();

        $pendingDocs = $registrations
            ->filter(fn (Registration $reg) => in_array($reg->status_berkas, ['Menunggu', 'booking'], true))
            ->count();

        $alerts = $this->buildAlerts(
            $eventner,
            $rows,
            $judges->keyBy('id'),
            $rundownMonitor,
            $pendingPayments,
            $pendingDocs,
        );

        $filteredRows = $rows
            ->when($stageFilter !== 'all', function (Collection $collection) use ($stageFilter) {
                return match ($stageFilter) {
                    'belum_hadir' => $collection->filter(fn (array $r) => $r['daftar_ulang_at'] === null),
                    'dp1' => $collection->filter(fn (array $r) => $r['stage'] === 'dp1'),
                    'dp2' => $collection->filter(fn (array $r) => $r['stage'] === 'dp2'),
                    'nilai_belum_lengkap' => $collection->filter(fn (array $r) => $r['stage'] === 'scoring_partial' || ($r['dp2_at'] !== null && ! $r['scoring_complete'])),
                    'selesai' => $collection->filter(fn (array $r) => $r['stage'] === 'selesai'),
                    default => $collection,
                };
            })
            ->when(trim($search) !== '', function (Collection $collection) use ($search) {
                $needle = mb_strtolower(trim($search));

                return $collection->filter(function (array $r) use ($needle) {
                    return str_contains(mb_strtolower((string) $r['display_name']), $needle)
                        || str_contains((string) ($r['urutan_tampil'] ?? ''), $needle)
                        || str_contains(mb_strtolower((string) ($r['barrack_name'] ?? '')), $needle);
                });
            })
            ->values();

        $ticketSummary = null;
        if ($eventner->ticket_active) {
            $ticketSummary = [
                'sold' => (int) Ticket::where('eventner_id', $eventner->id)->whereIn('status', ['PAID', 'CHECKED_IN'])->sum('quantity'),
                'checked_in' => (int) Ticket::where('eventner_id', $eventner->id)->where('status', 'CHECKED_IN')->count(),
                'checked_in_today' => (int) Ticket::where('eventner_id', $eventner->id)->where('status', 'CHECKED_IN')->whereDate('checked_in_at', today())->count(),
            ];
        }

        return [
            'categories' => $categories,
            'pipeline' => $pipeline,
            'alerts' => $alerts,
            'rows' => $filteredRows,
            'total_rows_unfiltered' => $rows->count(),
            'judges' => $judgeMonitor,
            'rundown' => $rundownMonitor,
            'tickets' => $ticketSummary,
            'pending_payments' => $pendingPayments,
            'pending_docs' => $pendingDocs,
            'dp1_label' => $dp1Role === 'absen' ? 'DP 1 (Absen)' : 'DP 1 (Foto)',
            'dp2_label' => $dp1Role === 'absen' ? 'DP 2 (Foto)' : 'DP 2 (Absen)',
            'updated_at' => now()->format('H:i:s'),
        ];
    }

    /**
     * Petakan daftar ID juri yang diharapkan menilai setiap registrasi tanpa query berulang.
     *
     * @param  Collection<int, Registration>  $registrations
     * @param  Collection<int, Judge>  $judges
     * @param  Collection<int, object>  $assignmentRows
     * @return array<int, array<int, int>>
     */
    private function buildExpectedJudgesMap(Collection $registrations, Collection $judges, Collection $assignmentRows): array
    {
        $byGroup = [];
        $byUngrouped = [];
        $byLevel = [];

        foreach ($assignmentRows as $row) {
            $levelId = (int) $row->competition_category_id;
            $judgeId = (int) $row->judge_id;

            if ($row->scope === CompetitionGroup::SCOPE_GROUP && $row->competition_group_id) {
                $byGroup[$levelId][(int) $row->competition_group_id][] = $judgeId;
            } elseif ($row->scope === CompetitionGroup::SCOPE_UNGROUPED) {
                $byUngrouped[$levelId][] = $judgeId;
            } elseif ($row->scope === CompetitionGroup::SCOPE_LEVEL) {
                $byLevel[$levelId][] = $judgeId;
            }
        }

        $allJudgeIds = $judges->pluck('id')->map(fn ($id) => (int) $id)->all();
        $map = [];

        foreach ($registrations as $reg) {
            $levelId = (int) ($reg->competition_category_id ?? 0);
            $groupId = $reg->competition_group_id ? (int) $reg->competition_group_id : null;

            if ($groupId && ! empty($byGroup[$levelId][$groupId])) {
                $expected = array_values(array_unique($byGroup[$levelId][$groupId]));
            } elseif (! $groupId && ! empty($byUngrouped[$levelId])) {
                $expected = array_values(array_unique($byUngrouped[$levelId]));
            } elseif (! empty($byLevel[$levelId])) {
                $expected = array_values(array_unique($byLevel[$levelId]));
            } else {
                // Jika event belum menugaskan juri per tingkat/grup, fallback ke juri event
                $expected = $allJudgeIds;
            }

            $map[$reg->id] = $expected;
        }

        return $map;
    }

    private function resolveTeamStage(bool $daftarUlang, bool $dp1, bool $dp2, bool $scoringComplete, bool $scoringPartial): string
    {
        if ($scoringComplete) {
            return 'selesai';
        }

        if ($scoringPartial) {
            return 'scoring_partial';
        }

        if ($dp2) {
            return 'dp2';
        }

        if ($dp1) {
            return 'dp1';
        }

        if ($daftarUlang) {
            return 'daftar_ulang';
        }

        return 'belum_hadir';
    }

    private function stageLabel(string $stage): string
    {
        return match ($stage) {
            'selesai' => 'Selesai Dinilai',
            'scoring_partial' => 'Nilai Belum Lengkap',
            'dp2' => 'Di DP 2 / Tampil',
            'dp1' => 'Di DP 1',
            'daftar_ulang' => 'Sudah Daftar Ulang',
            default => 'Belum Hadir',
        };
    }

    /**
     * Pantau progres penilaian per juri.
     *
     * @param  Collection<int, Judge>  $judges
     * @param  Collection<int, array<string, mixed>>  $rows
     * @param  Collection<int, Collection>  $scoresByJudge
     * @return array<int, array<string, mixed>>
     */
    private function buildJudgeMonitor(Collection $judges, Collection $rows, Collection $scoresByJudge): array
    {
        return $judges->map(function (Judge $judge) use ($rows, $scoresByJudge) {
            $assignedRegs = $rows->filter(fn (array $r) => in_array((int) $judge->id, $r['missing_judge_ids'], true) || in_array((int) $judge->id, $this->scoredByJudgeIds($scoresByJudge, $judge->id, $r['id']), true));

            $targetCount = $rows->filter(function (array $r) use ($judge) {
                if ($r['expected_judges'] === 0) {
                    return false;
                }

                return in_array((int) $judge->id, $r['missing_judge_ids'], true) || $r['scoring_complete'] || $r['scoring_partial'];
            })->count();

            $judgeScores = $scoresByJudge->get($judge->id, collect());
            $scoredRegCount = $judgeScores->pluck('registration_id')->unique()->count();
            $finalizedRegCount = $judgeScores->filter(fn ($s) => (int) $s->finalized_count > 0)->pluck('registration_id')->unique()->count();
            $lastScoredRaw = $judgeScores->max('last_scored_at');

            return [
                'id' => $judge->id,
                'name' => $judge->name,
                'scored_teams' => $scoredRegCount,
                'finalized_teams' => $finalizedRegCount,
                'target_teams' => max($targetCount, $scoredRegCount),
                'pending_finalization' => max(0, $scoredRegCount - $finalizedRegCount),
                'last_activity' => $lastScoredRaw ? Carbon::parse($lastScoredRaw)->diffForHumans() : 'Belum ada input',
            ];
        })->values()->all();
    }

    /**
     * @param  Collection<int, Collection>  $scoresByJudge
     * @return array<int, int>
     */
    private function scoredByJudgeIds(Collection $scoresByJudge, int $judgeId, int $registrationId): array
    {
        $entries = $scoresByJudge->get($judgeId, collect());

        return $entries->contains('registration_id', $registrationId) ? [$judgeId] : [];
    }

    /**
     * Pantau rundown acara dan bandingkan posisi aktual dengan jadwal (hanya bila data rundown ada).
     *
     * @param  Collection<int, array<string, mixed>>  $rows
     * @return array<string, mixed>
     */
    private function buildRundownMonitor(Eventner $eventner, ?int $categoryId, Collection $rows): array
    {
        $items = EventRundown::query()
            ->where('eventner_id', $eventner->id)
            ->when($categoryId, fn ($q) => $q->where(function ($sq) use ($categoryId) {
                $sq->where('source_category_id', $categoryId)->orWhereNull('source_category_id');
            }))
            ->orderBy('sort_order')
            ->get();

        if ($items->isEmpty()) {
            return [
                'has_rundown' => false,
                'total_items' => 0,
                'current_item' => null,
                'next_item' => null,
                'last_end_time' => null,
                'delay_minutes' => null,
                'estimated_finish' => null,
                'items' => [],
            ];
        }

        $nowHm = now()->format('H:i');
        $currentItem = null;
        $nextItem = null;

        foreach ($items as $item) {
            $start = $item->start_time?->format('H:i');
            $end = $item->end_time?->format('H:i');

            if ($start && $end && $nowHm >= $start && $nowHm <= $end && $currentItem === null) {
                $currentItem = $item;
            } elseif ($start && $start > $nowHm && $nextItem === null) {
                $nextItem = $item;
            }
        }

        // Hitung deviasi jadwal hanya jika hari ini tanggal lomba dan ada item peserta ber-timestamp DP 2.
        $delayMinutes = null;
        $estimatedFinish = null;
        $lastItem = $items->last();
        $lastEndHm = $lastItem?->end_time?->format('H:i') ?? $lastItem?->start_time?->format('H:i');

        $isEventDay = $eventner->tanggal
            && Carbon::parse($eventner->tanggal)->isToday();

        if ($isEventDay) {
            $rowsByRegId = $rows->keyBy('id');
            $latestActual = $items
                ->filter(fn (EventRundown $it) => $it->source_registration_id && $it->start_time)
                ->map(function (EventRundown $it) use ($rowsByRegId) {
                    $row = $rowsByRegId->get((int) $it->source_registration_id);
                    if (! $row || ! $row['dp2_at']) {
                        return null;
                    }

                    $scheduled = Carbon::today()->setTimeFromTimeString($it->start_time->format('H:i'));
                    $actual = Carbon::parse($row['dp2_at']);

                    return [
                        'actual' => $actual,
                        'diff' => (int) $scheduled->diffInMinutes($actual, false),
                    ];
                })
                ->filter()
                ->sortByDesc('actual')
                ->first();

            if ($latestActual !== null) {
                $delayMinutes = $latestActual['diff'];
                if ($lastEndHm) {
                    $estimatedFinish = Carbon::today()
                        ->setTimeFromTimeString($lastEndHm)
                        ->addMinutes($delayMinutes)
                        ->format('H:i');
                }
            }
        }

        return [
            'has_rundown' => true,
            'total_items' => $items->count(),
            'current_item' => $currentItem ? [
                'title' => $currentItem->title,
                'time' => trim(($currentItem->start_time?->format('H:i') ?? '') . ' - ' . ($currentItem->end_time?->format('H:i') ?? ''), ' -'),
                'location' => $currentItem->location,
            ] : null,
            'next_item' => $nextItem ? [
                'title' => $nextItem->title,
                'time' => trim(($nextItem->start_time?->format('H:i') ?? '') . ' - ' . ($nextItem->end_time?->format('H:i') ?? ''), ' -'),
                'location' => $nextItem->location,
            ] : null,
            'last_end_time' => $lastEndHm,
            'delay_minutes' => $delayMinutes,
            'estimated_finish' => $estimatedFinish,
            'items' => $items->take(8)->map(fn (EventRundown $item) => [
                'id' => $item->id,
                'title' => $item->title,
                'start' => $item->start_time?->format('H:i') ?? '-',
                'end' => $item->end_time?->format('H:i') ?? '-',
                'location' => $item->location,
            ])->all(),
        ];
    }

    /**
     * Hasilkan daftar peringatan operasional nyata yang dapat langsung ditindaklanjuti.
     *
     * @param  Collection<int, array<string, mixed>>  $rows
     * @param  Collection<int, Judge>  $judgesById
     * @param  array<string, mixed>  $rundownMonitor
     * @return array<int, array<string, string>>
     */
    private function buildAlerts(
        Eventner $eventner,
        Collection $rows,
        Collection $judgesById,
        array $rundownMonitor,
        int $pendingPayments,
        int $pendingDocs,
    ): array {
        $alerts = [];

        // 1. Pasukan belum daftar ulang padahal nomor tampil di dekatnya sudah masuk DP atau dinilai
        $highestActiveOrder = $rows
            ->filter(fn (array $r) => $r['urutan_tampil'] !== null && ($r['dp1_at'] !== null || $r['dp2_at'] !== null || $r['scored_judges'] > 0))
            ->max('urutan_tampil');

        if ($highestActiveOrder !== null) {
            $missingNear = $rows->filter(function (array $r) use ($highestActiveOrder) {
                return $r['urutan_tampil'] !== null
                    && $r['daftar_ulang_at'] === null
                    && (int) $r['urutan_tampil'] <= ((int) $highestActiveOrder + 3);
            })->take(3);

            foreach ($missingNear as $team) {
                $alerts[] = [
                    'severity' => 'danger',
                    'title' => "Nomor tampil #{$team['urutan_tampil']} ({$team['display_name']}) belum daftar ulang",
                    'detail' => "Urutan #{$highestActiveOrder} sudah masuk tahap pos atau penilaian. Segera konfirmasi kehadiran tim ini.",
                    'route' => route('eventner.daftar-ulang.index'),
                    'action' => 'Buka Daftar Ulang',
                ];
            }
        }

        // 2. Pasukan penilaian belum lengkap / belum finalisasi
        $incompleteScoring = $rows->filter(fn (array $r) => $r['stage'] === 'scoring_partial')->take(3);
        foreach ($incompleteScoring as $team) {
            $missingNames = collect($team['missing_judge_ids'])
                ->map(fn ($id) => $judgesById->get($id)?->name)
                ->filter()
                ->take(3)
                ->implode(', ');

            $orderPrefix = $team['urutan_tampil'] ? "Nomor #{$team['urutan_tampil']} " : '';
            $alerts[] = [
                'severity' => 'warning',
                'title' => "Penilaian {$orderPrefix}{$team['display_name']} belum lengkap ({$team['finalized_judges']}/{$team['expected_judges']} juri final)",
                'detail' => $missingNames !== ''
                    ? "Juri yang belum memfinalisasi: {$missingNames}."
                    : 'Sebagian nilai sudah masuk tetapi belum seluruh juri mengunci nilainya.',
                'route' => route('eventner.scoring.index'),
                'action' => 'Periksa Nilai',
            ];
        }

        // 3. Pasukan sudah masuk DP 2 tapi belum ada nilai sama sekali
        $dp2WithoutScore = $rows->filter(fn (array $r) => $r['stage'] === 'dp2' && $r['scored_judges'] === 0);
        if ($dp2WithoutScore->isNotEmpty()) {
            $first = $dp2WithoutScore->first();
            $count = $dp2WithoutScore->count();
            $alerts[] = [
                'severity' => 'info',
                'title' => "{$count} pasukan berada di DP 2 atau sedang tampil tanpa nilai juri masuk",
                'detail' => "Terdepan: {$first['display_name']}" . ($first['urutan_tampil'] ? " (#{$first['urutan_tampil']})" : '') . '.',
                'route' => route('eventner.scoring.index'),
                'action' => 'Pantau Input Nilai',
            ];
        }

        // 4. Keterlambatan rundown di hari-H
        if ($rundownMonitor['delay_minutes'] !== null && $rundownMonitor['delay_minutes'] >= 10) {
            $alerts[] = [
                'severity' => $rundownMonitor['delay_minutes'] >= 25 ? 'danger' : 'warning',
                'title' => "Pelaksanaan terlambat sekitar {$rundownMonitor['delay_minutes']} menit dari jadwal rundown",
                'detail' => $rundownMonitor['estimated_finish']
                    ? "Estimasi selesai bergeser menjadi pukul {$rundownMonitor['estimated_finish']}."
                    : 'Koordinasikan durasi jeda atau alur pemanggilan Pos DP.',
                'route' => route('eventner.rundown.index'),
                'action' => 'Lihat Rundown',
            ];
        }

        // 5. Pasukan sudah hadir tetapi belum punya nomor tampil
        $hadirTanpaUndian = $rows->filter(fn (array $r) => $r['daftar_ulang_at'] !== null && $r['urutan_tampil'] === null)->count();
        if ($hadirTanpaUndian > 0) {
            $alerts[] = [
                'severity' => 'warning',
                'title' => "{$hadirTanpaUndian} pasukan sudah daftar ulang tetapi belum memiliki nomor tampil",
                'detail' => 'Tetapkan nomor tampil di meja daftar ulang agar masuk antrean Pos DP dan Layar MC.',
                'route' => route('eventner.daftar-ulang.index'),
                'action' => 'Tetapkan Nomor',
            ];
        }

        // 6. Pembayaran atau berkas belum selesai diverifikasi
        if ($pendingPayments > 0) {
            $alerts[] = [
                'severity' => 'warning',
                'title' => "{$pendingPayments} bukti pembayaran masih menunggu verifikasi",
                'detail' => 'Selesaikan verifikasi agar status pendaftaran pasukan tercatat lunas.',
                'route' => route('eventner.finance.index'),
                'action' => 'Verifikasi Bayar',
            ];
        } elseif ($pendingDocs > 0) {
            $alerts[] = [
                'severity' => 'info',
                'title' => "{$pendingDocs} berkas pasukan masih berstatus menunggu atau booking",
                'detail' => 'Pastikan seluruh peserta yang hadir sudah terverifikasi.',
                'route' => route('eventner.participants.index'),
                'action' => 'Buka Peserta',
            ];
        }

        // 7. Belum ada rubrik atau juri
        if (! AssessmentCategory::where('eventner_id', $eventner->id)->exists()) {
            $alerts[] = [
                'severity' => 'danger',
                'title' => 'Format penilaian belum dibuat',
                'detail' => 'Juri belum dapat menginput skor sebelum rubrik dan kriteria penilaian disiapkan.',
                'route' => route('eventner.format-nilai.builder'),
                'action' => 'Buat Format Nilai',
            ];
        }

        return $alerts;
    }
}
