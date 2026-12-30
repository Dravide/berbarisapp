<?php

namespace Tests\Feature;

use App\Livewire\Layout\NotificationBell;
use App\Models\Eventner;
use App\Models\EventnerWaitlist;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Livewire\Livewire;
use Tests\TestCase;

class HeaderNotificationTest extends TestCase
{
    use RefreshDatabase;

    public function test_waitlist_baru_mengirim_notifikasi_ke_panitia_dan_bisa_dibaca_dari_bell(): void
    {
        $panitia = User::factory()->eventner()->create(['is_active' => true]);
        $ev = Eventner::factory()->create([
            'user_id' => $panitia->id,
            'nama_event' => 'LKBB Notif Test',
            'is_coming_soon' => true,
            'subdomain' => null,
        ]);

        EventnerWaitlist::create([
            'eventner_id' => $ev->id,
            'school_name' => 'SMAN 1 Bandung',
            'whatsapp' => '6281234567890',
        ]);

        $this->assertSame(1, $panitia->unreadNotifications()->count());

        $notif = $panitia->unreadNotifications()->first();

        Livewire::actingAs($panitia)
            ->test(NotificationBell::class)
            ->assertSee('Pengingat Waitlist Baru')
            ->assertSee('SMAN 1 Bandung')
            ->assertSee('1 baru')
            ->call('openNotification', $notif->id)
            ->assertRedirect(route('eventner.profile.index'));

        $this->assertSame(0, $panitia->fresh()->unreadNotifications()->count());
    }

    public function test_eventner_pending_baru_mengirim_notifikasi_ke_admin_dan_tandai_semua_dibaca(): void
    {
        $admin = User::factory()->admin()->create(['is_active' => true]);
        $owner = User::factory()->eventner()->create(['is_active' => true]);

        Eventner::factory()->create([
            'user_id' => $owner->id,
            'nama_event' => 'LKBB Menunggu Approval',
            'status' => 'pending',
            'subdomain' => null,
        ]);

        $this->assertSame(1, $admin->unreadNotifications()->count());

        Livewire::actingAs($admin)
            ->test(NotificationBell::class)
            ->assertSee('Eventner Baru Menunggu Persetujuan')
            ->assertSee('LKBB Menunggu Approval')
            ->call('markAllAsRead')
            ->assertDontSee('1 baru');

        $this->assertSame(0, $admin->fresh()->unreadNotifications()->count());

        // Bersihkan notifikasi yang sudah dibaca
        Livewire::actingAs($admin)
            ->test(NotificationBell::class)
            ->call('clearRead')
            ->assertSee('Belum ada notifikasi');

        $this->assertSame(0, $admin->fresh()->notifications()->count());
    }
}
