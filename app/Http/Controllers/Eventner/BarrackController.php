<?php

namespace App\Http\Controllers\Eventner;

use App\Http\Controllers\Controller;
use App\Models\EventnerBarrack;
use App\Models\Registration;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class BarrackController extends Controller
{
    public function doorSigns(Request $request)
    {
        $eventner = Auth::user()->eventner;
        if (! $eventner) {
            abort(403, 'Anda bukan Eventner yang sah.');
        }

        $query = EventnerBarrack::where('eventner_id', $eventner->id)
            ->with([
                'competitionCategory.parent',
                'registrations' => fn ($q) => $q
                    ->with(['competitionCategory.parent'])
                    ->orderByRaw('COALESCE(urutan_tampil, 999999)')
                    ->orderBy('nama_sekolah'),
            ])
            ->orderBy('sort_order')
            ->orderBy('id');

        if ($request->filled('barrack_id')) {
            $query->where('id', (int) $request->input('barrack_id'));
        }

        $barracks = $query->get();
        if ($barracks->isEmpty()) {
            abort(404, 'Belum ada barak untuk dicetak.');
        }

        $pdf = Pdf::loadView('pdf.barrack-door-signs', [
            'eventner' => $eventner,
            'barracks' => $barracks,
        ])->setPaper('a4', 'landscape');

        $slug = \Illuminate\Support\Str::slug($eventner->nama_event ?: 'event');

        return $pdf->stream("papan-barak-{$slug}.pdf");
    }

    public function recap()
    {
        $eventner = Auth::user()->eventner;
        if (! $eventner) {
            abort(403, 'Anda bukan Eventner yang sah.');
        }

        $barracks = EventnerBarrack::where('eventner_id', $eventner->id)
            ->with([
                'competitionCategory.parent',
                'registrations' => fn ($q) => $q
                    ->with(['competitionCategory.parent'])
                    ->withCount('participants')
                    ->orderBy('nama_sekolah'),
            ])
            ->orderBy('sort_order')
            ->orderBy('id')
            ->get();

        $unassigned = Registration::where('eventner_id', $eventner->id)
            ->whereNull('barrack_id')
            ->with(['competitionCategory.parent'])
            ->withCount('participants')
            ->orderBy('nama_sekolah')
            ->get();

        $pdf = Pdf::loadView('pdf.barrack-recap', [
            'eventner' => $eventner,
            'barracks' => $barracks,
            'unassigned' => $unassigned,
        ])->setPaper('a4', 'portrait');

        $slug = \Illuminate\Support\Str::slug($eventner->nama_event ?: 'event');

        return $pdf->stream("rekap-barak-{$slug}.pdf");
    }
}
