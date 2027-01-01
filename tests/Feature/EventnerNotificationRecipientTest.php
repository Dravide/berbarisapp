<?php

namespace Tests\Feature;

use App\Livewire\Eventner\Notification\Index;
use App\Models\Eventner;
use App\Models\Registration;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Kreait\Firebase\Contract\Messaging;
use Kreait\Firebase\Messaging\MessageTarget;
use Kreait\Firebase\Messaging\MulticastSendReport;
use Kreait\Firebase\Messaging\SendReport;
use Livewire\Livewire;
use Tests\TestCase;

class EventnerNotificationRecipientTest extends TestCase
{
    use RefreshDatabase;

    public function test_picker_enables_only_for_a_single_squad_and_lists_eligible_recipients(): void
    {
        $owner = User::factory()->eventner()->create();
        $event = Eventner::factory()->paid()->create(['user_id' => $owner->id]);
        $recipient = Registration::factory()->create(['eventner_id' => $event->id, 'nama_sekolah' => 'SMA Penerima']);
        Registration::factory()->create(['eventner_id' => $event->id, 'nama_sekolah' => 'SMA Tanpa Perangkat']);
        $other = Registration::factory()->create(['nama_sekolah' => 'SMA Event Lain']);
        $recipient->deviceTokens()->create(['token' => 'registered-device']);
        $recipient->deviceTokens()->create(['token' => 'second-registered-device']);
        $other->deviceTokens()->create(['token' => 'other-device']);

        $component = Livewire::actingAs($owner)->test(Index::class)
            ->assertSeeHtml('href="#penerima-push"')
            ->assertSee('Lihat peserta terdaftar untuk push (1)')
            ->assertSee('2 perangkat')
            ->assertDontSee('registered-device');
        $this->assertMatchesRegularExpression('/<select[^>]*id="notif_registration"[^>]*\bdisabled\b/', $component->html());

        $component->set('target', 'registration')
            ->assertSee('SMA Penerima')
            ->assertDontSee('SMA Tanpa Perangkat')
            ->assertDontSee('SMA Event Lain');

        $this->assertDoesNotMatchRegularExpression('/<select[^>]*id="notif_registration"[^>]*\bdisabled\b/', $component->html());
    }

    public function test_school_push_sends_once_per_device_across_its_squads_in_the_same_event(): void
    {
        $owner = User::factory()->eventner()->create();
        $event = Eventner::factory()->paid()->create(['user_id' => $owner->id]);
        $first = Registration::factory()->create(['eventner_id' => $event->id, 'nama_sekolah' => 'SMA Penerima']);
        $second = Registration::factory()->create(['eventner_id' => $event->id, 'npsn' => $first->npsn]);
        $unrelated = Registration::factory()->create(['eventner_id' => $event->id]);
        $elsewhere = Registration::factory()->create(['npsn' => $first->npsn]);
        $first->deviceTokens()->create(['token' => 'first-device']);
        $second->deviceTokens()->create(['token' => 'second-device']);
        $unrelated->deviceTokens()->create(['token' => 'other-school']);
        $elsewhere->deviceTokens()->create(['token' => 'other-event']);

        $messaging = $this->mock(Messaging::class);
        $messaging->shouldReceive('sendAll')->once()->andReturnUsing(function (array $messages) {
            $tokens = array_map(fn ($message) => $message->jsonSerialize()['token'], $messages);
            $this->assertEqualsCanonicalizing(['first-device', 'second-device'], $tokens);

            return MulticastSendReport::withItems(array_map(
                fn ($token) => SendReport::success(MessageTarget::with('token', $token), []),
                $tokens,
            ));
        });

        Livewire::actingAs($owner)->test(Index::class)
            ->set('target', 'school')
            ->set('registrationId', (string) $first->id)
            ->set('title', 'Rundown terbaru')
            ->set('body', 'Silakan periksa jadwal.')
            ->call('send')
            ->assertHasNoErrors()
            ->assertSee('Notifikasi terkirim ke SMA Penerima (2 perangkat).');
    }

    public function test_picker_explains_why_no_recipient_is_available(): void
    {
        $owner = User::factory()->eventner()->create();
        Eventner::factory()->paid()->create(['user_id' => $owner->id]);

        Livewire::actingAs($owner)->test(Index::class)
            ->assertSee('Belum ada penerima notifikasi push yang terdaftar.')
            ->set('target', 'registration')
            ->assertSee('Belum ada peserta yang mendaftarkan perangkat untuk menerima notifikasi push.');
    }
}
