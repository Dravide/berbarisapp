<?php

namespace Tests\Feature;

use App\Livewire\Eventner\Notification\Index as NotificationIndex;
use App\Livewire\Public\DaftarUlang\Scan;
use App\Livewire\Public\Dp\McBoard;
use App\Livewire\Public\Dp\Pos;
use App\Models\Eventner;
use App\Models\Registration;
use App\Models\RegistrationField;
use App\Models\User;
use App\Services\SquadCallNotifier;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Kreait\Firebase\Contract\Messaging;
use Kreait\Firebase\Messaging\MessageTarget;
use Kreait\Firebase\Messaging\MulticastSendReport;
use Kreait\Firebase\Messaging\SendReport;
use Livewire\Livewire;
use Mockery;
use Tests\TestCase;

class SquadCallNotificationTest extends TestCase
{
    use RefreshDatabase;

    private Eventner $event;

    private Registration $squad;

    private Registration $otherSquad;

    protected function setUp(): void
    {
        parent::setUp();

        [$this->event, $this->squad, $this->otherSquad] = $this->makeEventWithTwoSquads();
    }

    /**
     * @return array{0: Eventner, 1: Registration, 2: Registration}
     */
    private function makeEventWithTwoSquads(): array
    {
        $event = Eventner::factory()->paid()->create([
            'status' => 'approved',
            'daftar_ulang_token' => 'du-token-test',
            'dp_token' => 'dp-token-test',
        ]);

        $first = Registration::factory()->create([
            'eventner_id' => $event->id,
            'nama_sekolah' => 'SMA Panggil',
            'label_pasukan' => 'A',
        ]);
        $second = Registration::factory()->create([
            'eventner_id' => $event->id,
            'nama_sekolah' => 'SMA Lain',
        ]);

        $first->deviceTokens()->create(['token' => 'device-panggil-a']);
        $second->deviceTokens()->create(['token' => 'device-lain']);

        return [$event, $first, $second];
    }

    /**
     * Pasang mock FCM sekali kirim; hasil tangkapan (token, judul, isi)
     * ditulis ke &$captured saat closure benar-benar berjalan.
     *
     * @param list<array{0: string, 1: string, 2: string}> $captured
     */
    private function stubMessagingOnce(array &$captured): void
    {
        $messaging = $this->mock(Messaging::class);
        $messaging->shouldReceive('sendAll')->once()->andReturnUsing(function (array $messages) use (&$captured) {
            foreach ($messages as $message) {
                $payload = $message->jsonSerialize();
                $captured[] = [
                    $payload['token'],
                    $payload['notification']['title'],
                    $payload['notification']['body'],
                ];
            }

            return MulticastSendReport::withItems(array_map(
                fn () => SendReport::success(MessageTarget::with('token', 'stub-token'), []),
                $captured,
            ));
        });
    }

    public function test_daftar_ulang_call_goes_only_to_the_scanned_squad(): void
    {
        $captured = [];
        $this->stubMessagingOnce($captured);

        Livewire::test(Scan::class, ['token' => 'du-token-test'])
            ->set('manualCode', $this->squad->qr_token)
            ->call('lookup')
            ->call('panggilDaftarUlang', $this->squad->id)
            ->assertSet('callStatus', 'ok');

        $this->assertCount(1, $captured);
        [$token, $title, $body] = $captured[0];

        $this->assertSame('device-panggil-a', $token);
        $this->assertSame('Panggilan Daftar Ulang', $title);
        $this->assertStringContainsString('SMA Panggil', $body);
        $this->assertStringContainsString('meja daftar ulang', $body);
    }

    public function test_dp_pos_call_reports_when_no_device_registered(): void
    {
        $this->otherSquad->deviceTokens()->delete();

        $messaging = $this->mock(Messaging::class);
        $messaging->shouldReceive('sendAll')->never();

        Livewire::test(Pos::class, ['pos' => 'dp1', 'token' => 'dp-token-test'])
            ->call('selectRegistration', $this->otherSquad->id)
            ->call('callSquad')
            ->assertSet('callStatus', 'none');
    }

    public function test_dp1_and_dp2_calls_target_only_the_active_squad(): void
    {
        $captured = [];
        $this->stubMessagingOnce($captured);

        Livewire::test(Pos::class, ['pos' => 'dp1', 'token' => 'dp-token-test'])
            ->call('selectRegistration', $this->squad->id)
            ->call('callSquad')
            ->assertSet('callStatus', 'ok');

        $this->assertSame('device-panggil-a', $captured[0][0]);
        $this->assertSame('Panggilan DP 1', $captured[0][1]);

        $capturedDp2 = [];
        $this->stubMessagingOnce($capturedDp2);

        Livewire::test(Pos::class, ['pos' => 'dp2', 'token' => 'dp-token-test'])
            ->call('selectRegistration', $this->squad->id)
            ->call('callSquad')
            ->assertSet('callStatus', 'ok');

        $this->assertSame('Panggilan DP 2', $capturedDp2[0][1]);
    }

    public function test_mc_board_standby_call_mentions_the_display_order(): void
    {
        $this->squad->update(['urutan_tampil' => 7]);

        $captured = [];
        $this->stubMessagingOnce($captured);

        Livewire::test(McBoard::class, ['token' => 'dp-token-test'])
            ->call('callStandby', $this->squad->id)
            ->assertSet('callResults.' . $this->squad->id, 'ok');

        $this->assertSame('Bersiap Tampil', $captured[0][1]);
        $this->assertStringContainsString('nomor 07', $captured[0][2]);
    }

    public function test_file_reminder_lists_only_missing_required_files(): void
    {
        RegistrationField::ensureDefaults($this->event);

        $suratTugas = RegistrationField::bySource($this->event, 'surat_tugas');
        $this->assertNotNull($suratTugas);
        $suratTugas->update(['is_required' => true]);

        $captured = [];
        $this->stubMessagingOnce($captured);

        $panel = Livewire::actingAs($this->panitia())
            ->test(NotificationIndex::class);

        // Berkas wajib yang kurang harus terlihat di baris penerima panel.
        $this->assertStringContainsString('Kurang: Surat Tugas', $panel->html());

        $panel->call('remindFiles', $this->squad->id)
            ->assertSet('remindMessage', 'Pengingat 2 berkas terkirim ke ' . $this->squad->display_name . '.');

        // Pasukan dengan berkas lengkap tidak menerima pengingat apa pun.
        $this->squad->update([
            'surat_tugas' => 'registrations/surat/contoh.pdf',
            'bukti_pendaftaran' => 'registrations/kwitansi/contoh.pdf',
        ]);

        $messaging = $this->mock(Messaging::class);
        $messaging->shouldReceive('sendAll')->never();

        Livewire::actingAs($this->panitia())
            ->test(NotificationIndex::class)
            ->call('remindFiles', $this->squad->id)
            ->assertSet('remindMessage', 'Semua berkas wajib ' . $this->squad->display_name . ' sudah diunggah.');
    }

    public function test_notifier_service_matches_portal_missing_file_logic(): void
    {
        RegistrationField::ensureDefaults($this->event);

        $kwitansi = RegistrationField::bySource($this->event, 'bukti_pendaftaran');
        $kwitansi->update(['is_required' => true, 'is_active' => true]);

        RegistrationField::create([
            'eventner_id' => $this->event->id,
            'field_key' => 'surat_orang_tua',
            'label' => 'Surat Izin Orang Tua',
            'type' => 'file',
            'is_required' => true,
            'is_active' => true,
            'max_kb' => 2048,
            'sort_order' => 50,
        ]);

        $this->squad->surat_tugas = 'registrations/surat/ada.pdf';
        $this->squad->save();

        $labels = app(SquadCallNotifier::class)->missingRequiredFileLabels($this->squad->fresh());

        $this->assertContains('Kwitansi Pendaftaran', $labels);
        $this->assertContains('Surat Izin Orang Tua', $labels);
        $this->assertNotContains('Surat Tugas', $labels);
    }

    private function panitia(): User
    {
        $owner = User::factory()->eventner()->create(['is_active' => true]);
        $this->event->update(['user_id' => $owner->id]);

        return $owner;
    }

    protected function tearDown(): void
    {
        Mockery::close();

        parent::tearDown();
    }
}
