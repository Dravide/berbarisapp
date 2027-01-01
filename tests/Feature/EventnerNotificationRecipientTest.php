<?php

namespace Tests\Feature;

use App\Livewire\Eventner\Notification\Index;
use App\Models\Eventner;
use App\Models\Registration;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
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
