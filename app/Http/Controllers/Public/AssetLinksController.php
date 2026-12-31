<?php

namespace App\Http\Controllers\Public;

use App\Http\Controllers\Controller;
use Illuminate\Http\JsonResponse;

/**
 * Android Digital Asset Links (`/.well-known/assetlinks.json`).
 *
 * Disajikan langsung (HTTP 200, JSON, tanpa redirect) pada domain utama maupun
 * seluruh wildcard subdomain agar Android App Links dapat memverifikasi
 * kepemilikan domain untuk paket Flutter (`com.berbaris.app`).
 */
class AssetLinksController extends Controller
{
    public function __invoke(): JsonResponse
    {
        $packageName = (string) config('app.android_app_package', 'com.berbaris.app');
        $rawFingerprints = config('app.android_app_sha256_fingerprints', []);

        if (is_string($rawFingerprints)) {
            $fingerprints = array_values(array_filter(array_map('trim', explode(',', $rawFingerprints))));
        } elseif (is_array($rawFingerprints)) {
            $fingerprints = array_values(array_filter(array_map(
                fn ($v) => trim((string) $v),
                $rawFingerprints
            )));
        } else {
            $fingerprints = [];
        }

        return response()->json([
            [
                'relation' => ['delegate_permission/common.handle_all_urls'],
                'target' => [
                    'namespace' => 'android_app',
                    'package_name' => $packageName,
                    'sha256_cert_fingerprints' => $fingerprints,
                ],
            ],
        ], 200, [
            'Content-Type' => 'application/json',
            'Cache-Control' => 'public, max-age=3600',
        ], JSON_UNESCAPED_SLASHES);
    }
}
