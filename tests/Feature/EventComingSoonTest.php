<?php

namespace Tests\Feature;

use App\Livewire\Eventner\Settings\Profile;
use App\Livewire\Public\EventDetail;
use App\Livewire\Public\EventnerList;
use App\Livewire\Public\Registration\Create as PublicRegistrationCreate;
use App\Models\Eventner;
use App\Models\EventnerWaitlist;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Livewire\Livewire;
use Tests\TestCase;

class EventComingSoonTest extends TestCase
{
    use RefreshDatabase;

    public function test_event_coming_soon_menghitung_status_dan_otomatis_berakhir_saat_jadwal_buka_tiba()
    {
        $ev = Eventner::factory()->create([
            'tanggal' => now()->addMonths(2)->format('Y-m-d'),
            'tanggal_pendaftaran' => now()->addMonth()->format('Y-m-d'),
            'technical_meeting' => null,
            'is_coming_soon' => true,
            'registration_open_at' => now()->addDays(5),
        ]);

        $this->assertTrue($ev->isComingSoonActive());
        $this->assertSame('coming_soon', $ev->registration_status);

        // Begitu registration_open_at sudah lewat, otomatis keluar dari Coming Soon
        $ev->update(['registration_open_at' => now()->subMinute()]);
        $ev->refresh();

        $this->assertFalse($ev->isComingSoonActive());
        $this->assertSame('open', $ev->registration_status);
    }

    public function test_landing_dan_direktori_menampilkan_badge_segera_hadir_dan_filter()
    {
        Eventner::factory()->create([
            'nama_event' => 'LKBB Garuda Teaser',
            'tanggal' => now()->addMonths(2)->format('Y-m-d'),
            'is_coming_soon' => true,
            'registration_open_at' => now()->addDays(10),
        ]);

        Eventner::factory()->create([
            'nama_event' => 'LKBB Aktif Terbuka',
            'tanggal' => now()->addWeeks(3)->format('Y-m-d'),
            'tanggal_pendaftaran' => now()->addWeeks(2)->format('Y-m-d'),
            'is_coming_soon' => false,
        ]);

        $landingHtml = $this->get('/')->assertOk()->getContent();
        $this->assertStringContainsString('LKBB Garuda Teaser', $landingHtml);
        $this->assertStringContainsString('Segera Hadir', $landingHtml);
        $this->assertStringContainsString('data-coming-soon=true', $landingHtml);

        Livewire::test(EventnerList::class)
            ->call('setFilter', 'coming_soon')
            ->assertSee('LKBB Garuda Teaser')
            ->assertDontSee('LKBB Aktif Terbuka');
    }

    public function test_halaman_event_detail_teaser_dan_lock_serta_waitlist_berfungsi()
    {
        $ev = Eventner::factory()->create([
            'nama_event' => 'LKBB Teaser Mode',
            'tanggal' => now()->addMonths(2)->format('Y-m-d'),
            'is_coming_soon' => true,
            'coming_soon_mode' => 'teaser',
            'coming_soon_waitlist_enabled' => true,
            'registration_open_at' => now()->addDays(7),
            'coming_soon_note' => 'Juknis rilis 10 Mei',
        ]);

        // Mode Teaser Lengkap (selaras subdomain biasa)
        Livewire::test(EventDetail::class, ['slug' => $ev->slug])
            ->assertSee('Alur & jadwal penting')
            ->assertSee('Juknis rilis 10 Mei')
            ->set('waitlistSchool', 'SMAN 3 Bandung')
            ->set('waitlistWhatsapp', '0812-3456-7890')
            ->call('submitWaitlist')
            ->assertSet('waitlistSubmitted', true);

        $this->assertDatabaseHas('eventner_waitlists', [
            'eventner_id' => $ev->id,
            'school_name' => 'SMAN 3 Bandung',
            'whatsapp' => '6281234567890',
        ]);

        // Submit ulang dengan nomor format +62 tidak menduplikasi baris
        Livewire::test(EventDetail::class, ['slug' => $ev->slug])
            ->set('waitlistSchool', 'SMAN 3 Bandung')
            ->set('waitlistWhatsapp', '+62 812 3456 7890')
            ->call('submitWaitlist')
            ->assertSet('waitlistSubmitted', true);

        $this->assertSame(1, EventnerWaitlist::where('eventner_id', $ev->id)->count());

        // Mode Kunci (selaras subdomain biasa)
        $ev->update(['coming_soon_mode' => 'lock']);

        Livewire::test(EventDetail::class, ['slug' => $ev->slug])
            ->assertSee('Detail lengkap acara sedang dipersiapkan')
            ->assertDontSee('Alur & jadwal penting');
    }

    public function test_halaman_daftar_publik_memblokir_event_coming_soon()
    {
        $ev = Eventner::factory()->create([
            'nama_event' => 'LKBB Belum Dibuka',
            'tanggal' => now()->addMonths(2)->format('Y-m-d'),
            'is_coming_soon' => true,
            'registration_open_at' => now()->addDays(4),
        ]);

        Livewire::test(PublicRegistrationCreate::class, ['slug' => $ev->slug])
            ->assertSee('Pendaftaran Belum Dibuka');
    }

    public function test_urutan_event_lainnya_di_landing_segera_terlaksana_lalu_coming_soon_lalu_selesai()
    {
        Eventner::factory()->create([
            'nama_event' => 'LKBB Sudah Selesai',
            'tanggal' => now()->subDays(10)->format('Y-m-d'),
            'is_coming_soon' => false,
        ]);

        Eventner::factory()->create([
            'nama_event' => 'LKBB Coming Soon',
            'tanggal' => now()->addMonths(3)->format('Y-m-d'),
            'is_coming_soon' => true,
            'registration_open_at' => now()->addDays(14),
        ]);

        Eventner::factory()->create([
            'nama_event' => 'LKBB Sebulan Lagi',
            'tanggal' => now()->addDays(30)->format('Y-m-d'),
            'tanggal_pendaftaran' => now()->addDays(20)->format('Y-m-d'),
            'is_coming_soon' => false,
        ]);

        Eventner::factory()->create([
            'nama_event' => 'LKBB Minggu Depan',
            'tanggal' => now()->addDays(7)->format('Y-m-d'),
            'tanggal_pendaftaran' => now()->addDays(5)->format('Y-m-d'),
            'is_coming_soon' => false,
        ]);

        $html = $this->get('/')->assertOk()->getContent();
        $trackStart = strpos($html, 'id="landing-event-track"');
        $this->assertNotFalse($trackStart);
        $trackHtml = substr($html, $trackStart);

        $posMingguDepan = strpos($trackHtml, 'LKBB Minggu Depan');
        $posSebulanLagi = strpos($trackHtml, 'LKBB Sebulan Lagi');
        $posComingSoon = strpos($trackHtml, 'LKBB Coming Soon');
        $posSudahSelesai = strpos($trackHtml, 'LKBB Sudah Selesai');

        $this->assertNotFalse($posMingguDepan);
        $this->assertNotFalse($posSebulanLagi);
        $this->assertNotFalse($posComingSoon);
        $this->assertNotFalse($posSudahSelesai);

        $this->assertLessThan($posSebulanLagi, $posMingguDepan);
        $this->assertLessThan($posComingSoon, $posSebulanLagi);
        $this->assertLessThan($posSudahSelesai, $posComingSoon);
    }

    public function test_panitia_dapat_mengatur_mode_coming_soon_di_profil()
    {
        $user = User::factory()->eventner()->create(['is_active' => true]);
        $ev = Eventner::factory()->create([
            'user_id' => $user->id,
            'nama_event' => 'LKBB Panitia Test',
            'tanggal' => now()->addMonths(2)->format('Y-m-d'),
            'subdomain' => null,
        ]);

        Livewire::actingAs($user)
            ->test(Profile::class)
            ->set('is_coming_soon', true)
            ->set('coming_soon_mode', 'lock')
            ->set('coming_soon_hide_poster', true)
            ->set('coming_soon_note', 'Segera rilis poster resmi')
            ->call('save')
            ->assertHasNoErrors();

        $ev->refresh();
        $this->assertTrue($ev->is_coming_soon);
        $this->assertSame('lock', $ev->coming_soon_mode);
        $this->assertTrue($ev->coming_soon_hide_poster);
        $this->assertSame('coming_soon', $ev->registration_status);
    }

    public function test_coming_soon_tetap_aktif_walau_tanggal_lama_sudah_lewat_selama_toggle_nyala_dan_jadwal_buka_belum_tiba()
    {
        $ev = Eventner::factory()->create([
            'tanggal' => now()->subDays(10)->format('Y-m-d'),
            'is_coming_soon' => true,
            'coming_soon_mode' => 'lock',
            'coming_soon_waitlist_enabled' => true,
            'registration_open_at' => now()->addDays(10),
        ]);

        $this->assertTrue($ev->isComingSoonActive());

        Livewire::test(EventDetail::class, ['slug' => $ev->slug])
            ->set('waitlistSchool', 'SMAN 1 Sangkara')
            ->set('waitlistWhatsapp', '0813-9999-8888')
            ->call('submitWaitlist')
            ->assertSet('waitlistSubmitted', true);

        $this->assertDatabaseHas('eventner_waitlists', [
            'eventner_id' => $ev->id,
            'school_name' => 'SMAN 1 Sangkara',
            'whatsapp' => '6281399998888',
        ]);
    }

    public function test_panitia_dapat_melihat_menghubungi_dan_menghapus_waitlist_dari_modal_profil()
    {
        $user = User::factory()->eventner()->create(['is_active' => true]);
        $ev = Eventner::factory()->create([
            'user_id' => $user->id,
            'nama_event' => 'LKBB Waitlist Modal',
            'is_coming_soon' => true,
            'subdomain' => null,
        ]);

        $wl = EventnerWaitlist::create([
            'eventner_id' => $ev->id,
            'school_name' => 'SMKN 2 Cimahi',
            'whatsapp' => '6281211112222',
            'category_interest' => 'SMA',
        ]);

        Livewire::actingAs($user)
            ->test(Profile::class)
            ->call('openWaitlistModal')
            ->assertSee('SMKN 2 Cimahi')
            ->assertSee('wa.me/6281211112222')
            ->call('markWaitlistNotified', $wl->id)
            ->assertSee('Sudah dihubungi')
            ->call('deleteWaitlist', $wl->id)
            ->assertSet('waitlistCount', 0);

        $this->assertDatabaseMissing('eventner_waitlists', ['id' => $wl->id]);
    }
}
