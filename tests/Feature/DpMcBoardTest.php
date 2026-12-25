<?php

namespace Tests\Feature;

use App\Livewire\Public\Dp\McBoard;
use App\Models\CompetitionCategory;
use App\Models\Eventner;
use App\Models\Registration;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Livewire\Livewire;
use Tests\TestCase;

class DpMcBoardTest extends TestCase
{
    use RefreshDatabase;

    private function createEventWithTeams(string $dp1Role = 'absen'): array
    {
        $user = User::factory()->eventner()->create(['is_active' => true]);
        $eventner = Eventner::factory()->create([
            'user_id' => $user->id,
            'status' => 'approved',
            'dp_token' => 'test-dp-token-mc-12345',
            'dp1_role' => $dp1Role,
        ]);
        $user->update(['eventner_id' => $eventner->id]);

        $parent = CompetitionCategory::create([
            'eventner_id' => $eventner->id,
            'name' => 'LKBB Utama',
            'sort_order' => 1,
        ]);
        $child = CompetitionCategory::create([
            'eventner_id' => $eventner->id,
            'parent_id' => $parent->id,
            'name' => 'SMA/SMK Sederajat',
            'sort_order' => 1,
        ]);

        // Saat dp1_role = 'absen': dp2_at = DP 1, dp1_at = DP 2.
        // Saat dp1_role = 'foto':  dp1_at = DP 1, dp2_at = DP 2.
        $teamDp2 = Registration::factory()->create([
            'eventner_id' => $eventner->id,
            'competition_category_id' => $child->id,
            'nama_sekolah' => 'SMAN 1 Nusantara',
            'urutan_tampil' => 1,
            'danton_nama' => 'Budi Santoso',
            'nama_pelatih' => 'Coach Hendra',
            'status_berkas' => 'terverifikasi',
            'is_active' => true,
            'dp1_at' => now()->subMinutes(5),
            'dp2_at' => now()->subMinutes(10),
            'dp2_danton_status' => 'hadir',
        ]);

        $teamDp1Only = Registration::factory()->create([
            'eventner_id' => $eventner->id,
            'competition_category_id' => $child->id,
            'nama_sekolah' => 'SMAN 2 Merdeka',
            'urutan_tampil' => 2,
            'danton_nama' => 'Siti Rahma',
            'nama_pelatih' => 'Coach Agung',
            'status_berkas' => 'terverifikasi',
            'is_active' => true,
            'dp1_at' => $dp1Role === 'foto' ? now()->subMinutes(3) : null,
            'dp2_at' => $dp1Role === 'absen' ? now()->subMinutes(3) : null,
            'dp2_danton_status' => 'hadir',
        ]);

        $teamBelumDp = Registration::factory()->create([
            'eventner_id' => $eventner->id,
            'competition_category_id' => $child->id,
            'nama_sekolah' => 'SMAN 3 Belum Masuk',
            'urutan_tampil' => 3,
            'danton_nama' => 'Rizky Pratama',
            'nama_pelatih' => 'Coach Dedi',
            'status_berkas' => 'terverifikasi',
            'is_active' => true,
        ]);

        return compact('user', 'eventner', 'child', 'teamDp2', 'teamDp1Only', 'teamBelumDp');
    }

    public function test_eventner_dp_absensi_displays_mc_magic_link_and_renamed_menu(): void
    {
        $data = $this->createEventWithTeams();

        $this->actingAs($data['user'])
            ->get(route('eventner.dp-absensi.index'))
            ->assertOk()
            ->assertSee('Pos DP 1, DP 2 &amp; Layar MC', false)
            ->assertSee('Layar MC (Antrean Tampil)')
            ->assertSee($data['eventner']->dpMcUrl())
            ->assertSee('Budi Santoso')
            ->assertSee('Coach Hendra');
    }

    public function test_mc_magic_link_returns_404_for_invalid_token(): void
    {
        $this->get(route('dp.mc', ['token' => 'token-tidak-valid']))
            ->assertNotFound();
    }

    public function test_mc_board_shows_dp2_spotlight_and_dp1_queue_with_danton_and_pelatih(): void
    {
        $data = $this->createEventWithTeams('absen');

        $this->get(route('dp.mc', ['token' => $data['eventner']->dp_token]))
            ->assertOk()
            ->assertSee('Sedang / Siap Tampil')
            ->assertSee('SMAN 1 Nusantara')
            ->assertSee('Budi Santoso')
            ->assertSee('Coach Hendra')
            ->assertSee('SMAN 2 Merdeka')
            ->assertSee('Siti Rahma')
            ->assertSee('Coach Agung')
            ->assertDontSee('SMAN 3 Belum Masuk');
    }

    public function test_mc_board_respects_foto_first_dp1_role_and_toggle_called(): void
    {
        $data = $this->createEventWithTeams('foto');

        Livewire::test(McBoard::class, ['token' => $data['eventner']->dp_token])
            ->assertSee('SMAN 1 Nusantara')
            ->assertSee('SMAN 2 Merdeka')
            ->call('toggleCalled', $data['teamDp2']->id)
            ->assertSee('Sudah Dipanggil Tampil (1)')
            ->assertSee('SMAN 2 Merdeka');
    }
}
