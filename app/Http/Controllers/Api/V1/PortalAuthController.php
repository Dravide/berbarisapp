<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Http\Resources\V1\RegistrationResource;
use App\Models\Registration;
use App\Support\DeferredDeepLink;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

/**
 * Autentikasi Portal Kontingen untuk Android App Links & Deferred Deep Linking.
 *
 * Dua jalur masuk publik (throttle:10,1):
 *  - POST /api/v1/portal/magic-login    -> tukar magic_token (+ opsional pasukan) menjadi Sanctum token
 *  - POST /api/v1/portal/deferred-login -> tukar kode sekali pakai Play Install Referrer menjadi Sanctum token
 */
class PortalAuthController extends Controller
{
    private const MAX_ACTIVE_TOKENS = 5;

    public function magicLogin(Request $request): JsonResponse
    {
        $validator = Validator::make($request->all(), [
            'magic_token' => ['required', 'string', 'size:16'],
            'pasukan' => ['nullable', 'string', 'max:100'],
            'device_name' => ['nullable', 'string', 'max:100'],
        ], [
            'magic_token.required' => 'Token magic link wajib diisi.',
            'magic_token.size' => 'Format token magic link tidak valid.',
            'pasukan.max' => 'Parameter pasukan terlalu panjang.',
            'device_name.max' => 'Nama perangkat maksimal 100 karakter.',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'message' => $validator->errors()->first(),
                'errors' => $validator->errors(),
            ], 422);
        }

        $validated = $validator->validated();
        $deviceName = trim(strip_tags((string) ($validated['device_name'] ?? ''))) ?: 'mobile-app';

        return $this->authenticateByMagicToken(
            $validated['magic_token'],
            $validated['pasukan'] ?? null,
            $deviceName
        );
    }

    public function deferredLogin(Request $request): JsonResponse
    {
        $validator = Validator::make($request->all(), [
            'code' => ['required', 'string', 'min:8', 'max:128'],
            'device_name' => ['nullable', 'string', 'max:100'],
        ], [
            'code.required' => 'Kode tautan wajib diisi.',
            'code.min' => 'Format kode tautan tidak valid.',
            'device_name.max' => 'Nama perangkat maksimal 100 karakter.',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'message' => $validator->errors()->first(),
                'errors' => $validator->errors(),
            ], 422);
        }

        $validated = $validator->validated();
        $payload = DeferredDeepLink::consume($validated['code']);

        if (! $payload) {
            return response()->json([
                'message' => 'Kode tautan tidak valid, sudah digunakan, atau telah kedaluwarsa.',
            ], 410);
        }

        $deviceName = trim(strip_tags((string) ($validated['device_name'] ?? ''))) ?: 'mobile-app';

        return $this->authenticateByMagicToken(
            $payload['magic_token'],
            $payload['pasukan'],
            $deviceName
        );
    }

    private function authenticateByMagicToken(string $magicToken, ?string $pasukan, string $deviceName): JsonResponse
    {
        $anchor = Registration::where('magic_token', $magicToken)
            ->where('status_berkas', '!=', 'dibatalkan')
            ->first();

        if (! $anchor) {
            return response()->json([
                'message' => 'Magic link tidak valid atau pendaftaran sudah dibatalkan.',
            ], 404);
        }

        $siblings = $anchor->npsn
            ? $anchor->portalSiblings(['competitionCategory.parent'])
            : collect([$anchor->loadMissing('competitionCategory.parent')]);

        if (! $siblings->contains('id', $anchor->id)) {
            $siblings->prepend($anchor->loadMissing('competitionCategory.parent'));
        }

        $target = $anchor;
        $pasukanTrim = $pasukan !== null ? trim($pasukan) : '';

        if ($pasukanTrim !== '') {
            $match = $siblings->first(function (Registration $sib) use ($pasukanTrim) {
                if (ctype_digit($pasukanTrim) && (int) $sib->id === (int) $pasukanTrim) {
                    return true;
                }

                return trim((string) $sib->label_pasukan) !== ''
                    && strcasecmp(trim((string) $sib->label_pasukan), $pasukanTrim) === 0;
            });

            if (! $match || $match->status_berkas === 'dibatalkan') {
                return response()->json([
                    'message' => 'Pasukan tidak ditemukan untuk magic link ini.',
                ], 404);
            }

            $target = $match;
        }

        // Multi-device aman: jangan hapus token perangkat lain yang berbeda
        // device_name agar pelatih & pembina bisa mengakses portal bersama.
        // Hanya segarkan token perangkat bernama sama (non-default) dan jaga
        // maksimal MAX_ACTIVE_TOKENS token terbaru.
        if ($deviceName !== 'mobile-app') {
            $target->tokens()->where('name', $deviceName)->delete();
        }

        $plainToken = $target->createToken($deviceName, ['*'], now()->addDays(30))->plainTextToken;

        $keepIds = $target->tokens()
            ->orderByDesc('id')
            ->limit(self::MAX_ACTIVE_TOKENS)
            ->pluck('id');

        $target->tokens()->whereNotIn('id', $keepIds)->delete();

        $target->load([
            'eventner.activeRegistrationFields',
            'eventner.activeBankAccounts',
            'competitionCategory.parent',
            'participants',
            'paymentBankAccount',
            'barrack',
            'registrationPayments',
            'fieldValues.field',
            'voteTransactions' => fn ($q) => $q->where('status', 'PAID'),
        ]);

        $siblingsPayload = $siblings->map(fn (Registration $sib) => [
            'registration_id' => $sib->id,
            'pasukan_key' => Registration::portalPasukanKey($siblings, $sib),
            'display_name' => $sib->display_name,
            'category_name' => $sib->competitionCategory?->full_name,
            'status_berkas' => $sib->status_berkas,
            'payment_status' => $sib->payment_status,
            'is_current' => $sib->id === $target->id,
        ])->values();

        return response()->json([
            'token' => $plainToken,
            'data' => new RegistrationResource($target),
            'siblings' => $siblingsPayload,
        ]);
    }
}
