<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class SwaggerController extends Controller
{
    public function ui(): View
    {
        return view('api.swagger', [
            'specUrl' => route('api.docs.spec'),
            'appName' => app_name(),
        ]);
    }

    public function spec(Request $request): JsonResponse
    {
        $path = public_path('docs/openapi.json');
        abort_unless(file_exists($path), 404, 'Spesifikasi OpenAPI tidak ditemukan.');

        $decoded = json_decode(file_get_contents($path), true);
        if (! is_array($decoded)) {
            abort(500, 'Format spesifikasi OpenAPI tidak valid.');
        }

        // Suntikkan base URL server aktif agar tombol "Try it out" di Swagger UI
        // langsung mengarah ke host yang sedang dibuka (berbaris.local / produksi).
        $currentBase = rtrim($request->getSchemeAndHttpHost(), '/') . '/api/v1';
        $decoded['servers'] = [
            [
                'url' => $currentBase,
                'description' => 'Server Aktif (' . $request->getHost() . ')',
            ],
            [
                'url' => 'https://berbaris.app/api/v1',
                'description' => 'Produksi (BerbarisApp)',
            ],
        ];

        return response()->json($decoded, 200, [
            'Cache-Control' => 'no-cache, must-revalidate',
        ]);
    }
}
