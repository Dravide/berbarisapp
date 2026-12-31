<?php

namespace App\Support;

use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Str;

/**
 * Kode sekali pakai untuk Android Deferred Deep Linking (Play Install Referrer).
 *
 * Menyimpan pemetaan `{ magic_token, pasukan }` selama 30 menit di cache dengan
 * kunci acak sekali pakai agar `magic_token` permanen tidak pernah terekspos di
 * query string Google Play Store (`referrer=dl_code%3D...`).
 */
class DeferredDeepLink
{
    public const TTL_MINUTES = 30;

    private const CACHE_PREFIX = 'portal:deferred_dl:';

    public static function issue(string $magicToken, ?string $pasukan = null): string
    {
        $code = Str::random(32);

        Cache::put(
            self::cacheKey($code),
            [
                'magic_token' => $magicToken,
                'pasukan' => $pasukan !== null && trim($pasukan) !== '' ? trim($pasukan) : null,
            ],
            now()->addMinutes(self::TTL_MINUTES)
        );

        return $code;
    }

    /**
     * Ambil dan langsung hanguskan kode sekali pakai.
     *
     * @return array{magic_token: string, pasukan: ?string}|null
     */
    public static function consume(string $code): ?array
    {
        $trimmed = trim($code);
        if ($trimmed === '') {
            return null;
        }

        $payload = Cache::pull(self::cacheKey($trimmed));

        if (! is_array($payload) || empty($payload['magic_token'])) {
            return null;
        }

        return [
            'magic_token' => (string) $payload['magic_token'],
            'pasukan' => isset($payload['pasukan']) && $payload['pasukan'] !== ''
                ? (string) $payload['pasukan']
                : null,
        ];
    }

    public static function playStoreUrl(string $magicToken, ?string $pasukan = null): string
    {
        $package = (string) config('app.android_app_package', 'com.berbaris.app');
        $code = self::issue($magicToken, $pasukan);

        return 'https://play.google.com/store/apps/details?id='
            . rawurlencode($package)
            . '&referrer='
            . rawurlencode('dl_code=' . $code);
    }

    private static function cacheKey(string $code): string
    {
        return self::CACHE_PREFIX . $code;
    }
}
