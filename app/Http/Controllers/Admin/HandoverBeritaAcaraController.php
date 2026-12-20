<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Eventner;
use App\Services\HandoverBeritaAcaraService;
use Illuminate\Http\Request;

class HandoverBeritaAcaraController extends Controller
{
    public function downloadPdf(Request $request, Eventner $eventner, HandoverBeritaAcaraService $service)
    {
        $overrides = array_filter([
            'tax_label' => $request->query('tax_label'),
            'tax_type' => $request->query('tax_type'),
            'tax_value' => $request->query('tax_value'),
            'app_fee_label' => $request->query('app_fee_label'),
            'app_fee_type' => $request->query('app_fee_type'),
            'app_fee_value' => $request->query('app_fee_value'),
            'first_party_name' => $request->query('first_party_name'),
            'notes' => $request->query('notes'),
        ], fn ($v) => $v !== null);

        $pdf = $service->generatePdf($eventner->loadMissing('user'), $overrides);

        return $pdf->download($service->filename($eventner));
    }
}
