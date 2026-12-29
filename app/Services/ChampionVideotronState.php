<?php

namespace App\Services;

use Illuminate\Support\Facades\Cache;

/**
 * Penyimpanan state live untuk Videotron Pengumuman Juara per eventner.
 *
 * Operator menulis perintah adegan (standby, intro kategori, suspense/drumroll,
 * buka pemenang satu per satu, rekap podium, dan pemicu confetti) ke cache,
 * lalu layar videotron membacanya lewat polling cepat tanpa query hitung ulang
 * yang berat di setiap detak.
 */
class ChampionVideotronState
{
    private const TTL_HOURS = 12;

    public const SCENE_STANDBY = 'standby';
    public const SCENE_CATEGORY_INTRO = 'category_intro';
    public const SCENE_SUSPENSE = 'suspense';
    public const SCENE_REVEAL = 'reveal';
    public const SCENE_RECAP = 'recap';

    public const ALLOWED_SCENES = [
        self::SCENE_STANDBY,
        self::SCENE_CATEGORY_INTRO,
        self::SCENE_SUSPENSE,
        self::SCENE_REVEAL,
        self::SCENE_RECAP,
    ];

    public function key(int $eventnerId): string
    {
        return "champion_videotron:v1:{$eventnerId}";
    }

    /**
     * @return array<string, mixed>
     */
    public function defaultState(): array
    {
        return [
            'version' => 0,
            'scene' => self::SCENE_STANDBY,
            'competition_category_id' => null,
            'competition_category_name' => null,
            'scope_label' => null,
            'champion_category_id' => null,
            'champion_category_name' => null,
            'champion_description' => null,
            'show_score' => true,
            'winner_name_revealed' => true,
            'active_winner' => null,
            'revealed_winners' => [],
            'confetti_seq' => 0,
            'announcement_note' => '',
            'updated_at' => now()->toIso8601String(),
        ];
    }

    /**
     * @return array<string, mixed>
     */
    public function get(int $eventnerId): array
    {
        $stored = Cache::get($this->key($eventnerId));
        if (! is_array($stored)) {
            return $this->defaultState();
        }

        return array_merge($this->defaultState(), $stored);
    }

    /**
     * Perbarui sebagian state dan naikkan nomor versi agar layar videotron
     * memutar ulang animasi masuk pada setiap pergantian cue.
     *
     * @param  array<string, mixed>  $patch
     * @return array<string, mixed>
     */
    public function update(int $eventnerId, array $patch, bool $bumpVersion = true): array
    {
        $state = $this->get($eventnerId);
        $merged = array_merge($state, $patch);

        if (! in_array($merged['scene'], self::ALLOWED_SCENES, true)) {
            $merged['scene'] = self::SCENE_STANDBY;
        }

        if ($bumpVersion) {
            $merged['version'] = ((int) ($state['version'] ?? 0)) + 1;
        }

        $merged['updated_at'] = now()->toIso8601String();

        Cache::put($this->key($eventnerId), $merged, now()->addHours(self::TTL_HOURS));

        return $merged;
    }

    /**
     * Picu efek confetti di videotron tanpa mengubah adegan aktif.
     *
     * @return array<string, mixed>
     */
    public function triggerConfetti(int $eventnerId): array
    {
        $state = $this->get($eventnerId);

        return $this->update($eventnerId, [
            'confetti_seq' => ((int) ($state['confetti_seq'] ?? 0)) + 1,
        ], false);
    }

    /**
     * Reset seluruh state kembali ke layar standby.
     *
     * @return array<string, mixed>
     */
    public function reset(int $eventnerId): array
    {
        $current = $this->get($eventnerId);
        $fresh = $this->defaultState();
        $fresh['version'] = ((int) ($current['version'] ?? 0)) + 1;

        Cache::put($this->key($eventnerId), $fresh, now()->addHours(self::TTL_HOURS));

        return $fresh;
    }
}
