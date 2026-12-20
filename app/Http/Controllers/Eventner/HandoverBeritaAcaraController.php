<?php

namespace App\Http\Controllers\Eventner;

use App\Http\Controllers\Controller;
use App\Models\EventnerSignature;
use App\Models\Registration;
use App\Models\Ticket;
use App\Models\VoteTransaction;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class HandoverBeritaAcaraController extends Controller
{
    public function downloadPdf(Request $request)
    {
        $eventner = Auth::user()->eventner;
        if (! $eventner) {
            abort(403, 'Anda bukan Eventner yang sah.');
        }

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

        $signature = EventnerSignature::where('eventner_id', $eventner->id)->latest()->first();

        $docNumber = sprintf(
            'BA-ST/%03d/%s/%s',
            $eventner->id,
            now()->format('m'),
            now()->format('Y')
        );

        $data = [
            'eventner' => $eventner,
            'picName' => Auth::user()->name,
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
            'signature' => $signature,
        ];

        $pdf = Pdf::loadView('eventner.handover.pdf_berita_acara', $data)
            ->setPaper('a4', 'portrait')
            ->setOption('margin-top', '10mm')
            ->setOption('margin-bottom', '10mm')
            ->setOption('margin-left', '8mm')
            ->setOption('margin-right', '8mm');

        $filename = 'Berita_Acara_Serah_Terima_Voting_Tiket_' . str_replace(['/', '\\', ' '], '_', $eventner->nama_event) . '.pdf';

        return $pdf->download($filename);
    }
}
