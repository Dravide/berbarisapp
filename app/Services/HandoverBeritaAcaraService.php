<?php

namespace App\Services;

use App\Models\Eventner;
use App\Models\EventnerSignature;
use App\Models\Registration;
use App\Models\Ticket;
use App\Models\VoteTransaction;
use Barryvdh\DomPDF\Facade\Pdf;

class HandoverBeritaAcaraService
{
    public function generatePdf(Eventner $eventner, array $overrides = [])
    {
        $pricePerVote = $eventner->vote_price ?: 1000;

        // 1. Ringkasan Voting (status PAID)
        $voteSummary = VoteTransaction::where('eventner_id', $eventner->id)
            ->where('status', 'PAID')
            ->selectRaw('COUNT(*) as trx_count, COALESCE(SUM(votes_earned), 0) as total_votes, COALESCE(SUM(amount), 0) as total_amount')
            ->first();

        $categories = $eventner->competitionCategories()
            ->with('parent')
            ->orderBy('name')
            ->get();

        $voteRankings = [];
        foreach ($categories as $category) {
            $rows = Registration::where('eventner_id', $eventner->id)
                ->where('competition_category_id', $category->id)
                ->withSum(['voteTransactions as total_votes' => function ($query) {
                    $query->where('status', 'PAID');
                }], 'votes_earned')
                ->withSum(['voteTransactions as total_amount' => function ($query) {
                    $query->where('status', 'PAID');
                }], 'amount')
                ->orderByDesc('total_votes')
                ->get(['id', 'nama_sekolah', 'label_pasukan', 'danton_nama']);

            if ($rows->isNotEmpty()) {
                $voteRankings[$category->id] = $rows;
            }
        }

        // 2. Ringkasan Tiket (status PAID & CHECKED_IN)
        $paidTicketStatuses = ['PAID', 'CHECKED_IN'];

        $ticketSummary = Ticket::where('eventner_id', $eventner->id)
            ->whereIn('status', $paidTicketStatuses)
            ->selectRaw('COUNT(*) as order_count, COALESCE(SUM(quantity), 0) as total_qty, COALESCE(SUM(total_amount), 0) as total_amount')
            ->first();

        $ticketCheckedInQty = (int) Ticket::where('eventner_id', $eventner->id)
            ->where('status', 'CHECKED_IN')
            ->sum('quantity');

        $ticketByVenue = Ticket::where('eventner_id', $eventner->id)
            ->whereIn('status', $paidTicketStatuses)
            ->with('venue')
            ->get()
            ->groupBy(fn ($ticket) => $ticket->venue_id ?? 0)
            ->map(function ($group) {
                $first = $group->first();

                return (object) [
                    'venue_name' => $first->venue?->name ?? 'Semua Gerbang / Umum',
                    'order_count' => $group->count(),
                    'total_qty' => (int) $group->sum('quantity'),
                    'checked_in_qty' => (int) $group->where('status', 'CHECKED_IN')->sum('quantity'),
                    'total_amount' => (int) $group->sum('total_amount'),
                ];
            })
            ->values();

        $grandTotalAmount = (int) ($voteSummary->total_amount ?? 0) + (int) ($ticketSummary->total_amount ?? 0);

        // 3. Potongan Pajak & Potongan Aplikasi (dari pengaturan resmi Admin pada eventner)
        $taxType = ($overrides['tax_type'] ?? $eventner->handover_tax_type ?? 'percent') === 'nominal' ? 'nominal' : 'percent';
        $taxValue = max(0, (float) ($overrides['tax_value'] ?? $eventner->handover_tax_value ?? 0));
        $taxLabel = trim(strip_tags((string) ($overrides['tax_label'] ?? $eventner->handover_tax_label ?? 'Potongan Pajak'))) ?: 'Potongan Pajak';

        $appFeeType = ($overrides['app_fee_type'] ?? $eventner->handover_app_fee_type ?? 'percent') === 'nominal' ? 'nominal' : 'percent';
        $appFeeValue = max(0, (float) ($overrides['app_fee_value'] ?? $eventner->handover_app_fee_value ?? 0));
        $appFeeLabel = trim(strip_tags((string) ($overrides['app_fee_label'] ?? $eventner->handover_app_fee_label ?? 'Potongan Aplikasi Berbaris.app'))) ?: 'Potongan Aplikasi Berbaris.app';

        $taxAmount = $taxType === 'percent'
            ? (int) round($grandTotalAmount * min(100, $taxValue) / 100)
            : (int) round($taxValue);

        $appFeeAmount = $appFeeType === 'percent'
            ? (int) round($grandTotalAmount * min(100, $appFeeValue) / 100)
            : (int) round($appFeeValue);

        $netTotalAmount = max(0, $grandTotalAmount - $taxAmount - $appFeeAmount);

        $firstPartyName = trim(strip_tags((string) ($overrides['first_party_name'] ?? $eventner->handover_first_party_name ?? 'Tim Berbaris.app'))) ?: 'Tim Berbaris.app';
        $customNotes = trim(strip_tags((string) ($overrides['notes'] ?? $eventner->handover_notes ?? '')));

        $signature = EventnerSignature::where('eventner_id', $eventner->id)->latest()->first();

        $docNumber = sprintf(
            'BA-ST/%03d/%s/%s',
            $eventner->id,
            now()->format('m'),
            now()->format('Y')
        );

        $data = [
            'eventner' => $eventner,
            'picName' => $eventner->user?->name ?? 'Penyelenggara Acara',
            'firstPartyName' => $firstPartyName,
            'customNotes' => $customNotes,
            'docNumber' => $docNumber,
            'printedAt' => now(),
            'pricePerVote' => $pricePerVote,
            'voteSummary' => $voteSummary,
            'categories' => $categories,
            'voteRankings' => $voteRankings,
            'ticketSummary' => $ticketSummary,
            'ticketCheckedInQty' => $ticketCheckedInQty,
            'ticketByVenue' => $ticketByVenue,
            'grandTotalAmount' => $grandTotalAmount,
            'taxType' => $taxType,
            'taxValue' => $taxValue,
            'taxLabel' => $taxLabel,
            'taxAmount' => $taxAmount,
            'appFeeType' => $appFeeType,
            'appFeeValue' => $appFeeValue,
            'appFeeLabel' => $appFeeLabel,
            'appFeeAmount' => $appFeeAmount,
            'netTotalAmount' => $netTotalAmount,
            'signature' => $signature,
        ];

        return Pdf::loadView('eventner.handover.pdf_berita_acara', $data)
            ->setPaper('a4', 'portrait')
            ->setOption('margin-top', '10mm')
            ->setOption('margin-bottom', '10mm')
            ->setOption('margin-left', '8mm')
            ->setOption('margin-right', '8mm');
    }

    public function filename(Eventner $eventner): string
    {
        return 'Berita_Acara_Serah_Terima_Voting_Tiket_' . str_replace(['/', '\\', ' '], '_', $eventner->nama_event) . '.pdf';
    }
}
