<?php

namespace App\Http\Controllers\Eventner;

use App\Http\Controllers\Controller;
use App\Services\HandoverBeritaAcaraService;
use Illuminate\Support\Facades\Auth;

class HandoverBeritaAcaraController extends Controller
{
    public function downloadPdf(HandoverBeritaAcaraService $service)
    {
        $eventner = Auth::user()->eventner;
        if (! $eventner) {
            abort(403, 'Anda bukan Eventner yang sah.');
        }

        // Eventner hanya mengunduh PDF resmi dengan potongan pajak & aplikasi yang
        // telah ditetapkan oleh Admin pada profil eventner.
        $pdf = $service->generatePdf($eventner->loadMissing('user'));

        return $pdf->download($service->filename($eventner));
    }
}
