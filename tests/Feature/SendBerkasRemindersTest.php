<?php

namespace Tests\Feature;

use App\Console\Commands\SendBerkasReminders;
use App\Models\Eventner;
use App\Models\Registration;
use App\Models\RegistrationField;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Artisan;
use Kreait\Firebase\Contract\Messaging;
use Kreait\Firebase\Messaging\MessageTarget;
use Kreait\Firebase\Messaging\MulticastSendReport;
use Kreait\Firebase\Messaging\SendReport;
use Mockery;
use Tests\TestCase;

class SendBerkasRemindersTest extends TestCase
{
    use RefreshDatabase;

    /** @var list<array{0: string, 1: string, 2: string, 3: string}> token, judul, isi, destination */
    private array $captured = [];

    protected function setUp(): void
    {
        parent::setUp();

        $messaging = $this->mock(Messaging::class);
        $messaging->shouldReceive('sendAll')->andReturnUsing(function (array $messages) {
            foreach ($messages as $message) {
                $payload = $message->jsonSerialize();
                $this->captured[] = [
                    $payload['token'],
                    $payload['notification']['title'],
                    $payload['notification']['body'],
                    $payload['data']['destination'] ?? '',
                ];
            }

            return MulticastSendReport::withItems(array_map(
                fn () => SendReport::success(MessageTarget::with('token', 'stub-token'), []),
                $this->captured,
            ));
        });
    }

    private function makeEvent(string $berkasDeadline): Eventner
    {
        return Eventner::factory()->create([
            'status' => 'approved',
            'tanggal' => now()->addMonth()->toDateString(),
            'tanggal_pendaftaran' => now()->addWeeks(2)->toDateString(),
            'technical_meeting' => now()->subDay()->toDateString(),
            'berkas_deadline' => $berkasDeadline,
        ]);
    }

    private function makeSquad(Eventner $event, string $label): Registration
    {
        $reg = Registration::factory()->create([
            'eventner_id' => $event->id,
            'nama_sekolah' => 'SMA ' . $label,
            'label_pasukan' => $label,
            'status_berkas' => 'confirmed',
        ]);
        $reg->deviceTokens()->create(['token' => 'device-' . strtolower($label)]);

        return $reg;
    }

    public function test_reminder_sent_h3_and_h1_but_not_other_days(): void
    {
        $event = $this->makeEvent(now()->addDays(3)->toDateString());
        RegistrationField::ensureDefaults($event);
        RegistrationField::bySource($event, 'surat_tugas')->update(['is_required' => true]);

        $this->makeSquad($event, 'H3');

        Artisan::call('eventner:berkas-reminder');
        $this->assertCapturedCount(1);
        $this->assertSame('Berkas Belum Lengkap', $this->captured[0][1]);
        $this->assertStringContainsString('Surat Tugas', $this->captured[0][2]);
        $this->assertStringContainsString(now()->addDays(3)->translatedFormat('d F'), $this->captured[0][2]);

        // H-1 juga terkirim.
        $this->captured = [];
        $event->update(['berkas_deadline' => now()->addDay()->toDateString()]);
        $this->makeSquad($event, 'H1');

        Artisan::call('eventner:berkas-reminder');
        $this->assertCapturedCount(2); // H3 squad (deadline masih kurang berkas) + H1 squad baru

        // Hari lain (H-2, H-5, lewat) tidak ada yang dikirim.
        $this->captured = [];
        $event->update(['berkas_deadline' => now()->addDays(2)->toDateString()]);
        $this->makeSquad($event, 'H2');

        Artisan::call('eventner:berkas-reminder');
        $this->assertSame([], $this->captured);
    }

    public function test_complete_squads_locked_forms_and_events_without_deadline_are_skipped(): void
    {
        $event = $this->makeEvent(now()->addDays(3)->toDateString());
        RegistrationField::ensureDefaults($event);
        RegistrationField::bySource($event, 'surat_tugas')->update(['is_required' => true]);

        $lengkap = $this->makeSquad($event, 'Lengkap');
        $lengkap->update([
            'surat_tugas' => 'registrations/surat/lengkap.pdf',
            'bukti_pendaftaran' => 'registrations/kwitansi/lengkap.pdf',
        ]);

        $terkunci = $this->makeSquad($event, 'Terkunci');
        $terkunci->update([
            'status_berkas' => 'booking',
            'technical_meeting' => null,
        ]);
        // Formulir terkunci: masa booking, belum bayar, TM masih 5 hari lagi.
        $event->update(['technical_meeting' => now()->addDays(5)->toDateTimeString()]);

        Artisan::call('eventner:berkas-reminder');
        $this->assertSame([], $this->captured);

        // Event tanpa berkas_deadline tidak pernah dijadwalkan.
        $noDeadline = $this->makeEvent(now()->addDays(3)->toDateString());
        $noDeadline->update(['berkas_deadline' => null]);
        RegistrationField::ensureDefaults($noDeadline);
        $this->makeSquad($noDeadline, 'TanpaTenggat');

        Artisan::call('eventner:berkas-reminder');
        $this->assertSame([], $this->captured);
    }

    public function test_reminder_mentions_exact_deadline_date(): void
    {
        $event = $this->makeEvent(now()->addDays(1)->toDateString());
        RegistrationField::ensureDefaults($event);
        RegistrationField::bySource($event, 'surat_tugas')->update(['is_required' => true]);

        $this->makeSquad($event, 'Besok');

        Artisan::call('eventner:berkas-reminder');

        $this->assertCapturedCount(1);
        $this->assertStringContainsString('pukul 23:59 WIB', $this->captured[0][2]);
        $this->assertSame('portal_uploads', $this->captured[0][3]);
    }

    private function assertCapturedCount(int $count): void
    {
        $this->assertCount($count, $this->captured);
    }

    protected function tearDown(): void
    {
        Mockery::close();

        parent::tearDown();
    }
}
