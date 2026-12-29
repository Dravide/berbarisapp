<?php

namespace Tests\Feature;

use App\Livewire\Admin\Eventner\Index as AdminEventnerIndex;
use App\Livewire\Admin\Eventner\Show as AdminEventnerShow;
use App\Models\Eventner;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Livewire\Livewire;
use Tests\TestCase;

class LandingFeaturedEventTest extends TestCase
{
    use RefreshDatabase;

    public function test_tanpa_featured_kartu_besar_tidak_tampil_di_landing()
    {
        Eventner::factory()->create([
            'nama_event' => 'LKBB Nusantara',
            'tanggal' => now()->addWeeks(2)->format('Y-m-d'),
            'is_featured' => false,
        ]);

        $html = $this->get('/')->assertOk()->getContent();

        $this->assertStringNotContainsString('data-featured-event="true"', $html);
        $this->assertStringContainsString('Daftar Event', $html);
        $this->assertStringContainsString('LKBB Nusantara', $html);
    }

    public function test_admin_dapat_menandai_event_featured_dari_daftar_eventner()
    {
        $admin = User::factory()->admin()->create();
        $ev1 = Eventner::factory()->create([
            'nama_event' => 'LKBB Pertama',
            'tanggal' => now()->addWeeks(1)->format('Y-m-d'),
        ]);
        $ev2 = Eventner::factory()->create([
            'nama_event' => 'LKBB Kedua',
            'tanggal' => now()->addWeeks(3)->format('Y-m-d'),
        ]);

        Livewire::actingAs($admin)
            ->test(AdminEventnerIndex::class)
            ->call('toggleFeatured', $ev2->id);

        $this->assertTrue($ev2->fresh()->is_featured);
        $this->assertFalse($ev1->fresh()->is_featured);

        $html = $this->get('/')->assertOk()->getContent();
        $this->assertStringContainsString('data-featured-event="true"', $html);
        $this->assertStringContainsString('Event Pilihan', $html);
        $this->assertStringContainsString('Event Lainnya', $html);

        // Tandai ev1 sebagai featured -> ev2 otomatis dilepas (hanya 1 featured)
        Livewire::actingAs($admin)
            ->test(AdminEventnerIndex::class)
            ->call('toggleFeatured', $ev1->id);

        $this->assertTrue($ev1->fresh()->is_featured);
        $this->assertFalse($ev2->fresh()->is_featured);
    }

    public function test_admin_dapat_toggle_featured_dari_detail_eventner()
    {
        $admin = User::factory()->admin()->create();
        $ev = Eventner::factory()->create(['nama_event' => 'LKBB Detail']);

        Livewire::actingAs($admin)
            ->test(AdminEventnerShow::class, ['id' => $ev->id])
            ->call('toggleFeatured');

        $this->assertTrue($ev->fresh()->is_featured);

        // Klik lagi untuk melepas featured
        Livewire::actingAs($admin)
            ->test(AdminEventnerShow::class, ['id' => $ev->id])
            ->call('toggleFeatured');

        $this->assertFalse($ev->fresh()->is_featured);
    }

    public function test_non_admin_tidak_boleh_mengubah_featured()
    {
        $user = User::factory()->eventner()->create();
        $ev = Eventner::factory()->create();

        Livewire::actingAs($user)
            ->test(AdminEventnerIndex::class)
            ->call('toggleFeatured', $ev->id)
            ->assertForbidden();

        $this->assertFalse($ev->fresh()->is_featured);
    }

    public function test_kartu_carousel_menampilkan_drawer_tiket_dan_vote_hanya_jika_aktif()
    {
        $evAktif = Eventner::factory()->voteAktif()->create([
            'nama_event' => 'LKBB Dengan Tiket Vote',
            'tanggal' => now()->addWeeks(2)->format('Y-m-d'),
            'ticket_active' => true,
            'ticket_price' => 25000,
        ]);
        $evBiasa = Eventner::factory()->create([
            'nama_event' => 'LKBB Tanpa Tiket Vote',
            'tanggal' => now()->addWeeks(3)->format('Y-m-d'),
            'ticket_active' => false,
            'vote_active' => false,
        ]);

        $html = $this->get('/')->assertOk()->getContent();

        $this->assertStringNotContainsString('<section id="ticket"', $html);
        $this->assertStringNotContainsString('<section id="vote"', $html);
        $this->assertSame(1, substr_count($html, 'data-ev-expandable=true'));
        $this->assertStringContainsString(event_url($evAktif, 'ticket'), $html);
        $this->assertStringContainsString(event_url($evAktif, 'vote'), $html);
        $this->assertStringNotContainsString(event_url($evBiasa, 'ticket'), $html);
        $this->assertStringNotContainsString(event_url($evBiasa, 'vote'), $html);
    }

    public function test_kartu_featured_menampilkan_strip_inline_tiket_dan_vote()
    {
        $ev = Eventner::factory()->voteAktif()->create([
            'nama_event' => 'LKBB Featured Aktif',
            'tanggal' => now()->addWeeks(2)->format('Y-m-d'),
            'is_featured' => true,
            'ticket_active' => true,
            'ticket_price' => 30000,
        ]);

        $html = $this->get('/')->assertOk()->getContent();

        $this->assertStringContainsString('data-featured-event="true"', $html);
        $this->assertStringContainsString('data-featured-tv-strip="true"', $html);
        $this->assertStringContainsString('Rp 30.000', $html);
        $this->assertStringContainsString(event_url($ev, 'ticket'), $html);
        $this->assertStringContainsString(event_url($ev, 'vote'), $html);
    }
}
