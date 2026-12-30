<?php

namespace Tests\Feature;

use App\Models\EventDocument;
use App\Models\EventFaq;
use App\Models\Eventner;
use App\Models\EventnerWaitlist;
use App\Models\EventRundown;
use App\Models\Judge;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ApiCompleteAndSwaggerTest extends TestCase
{
    use RefreshDatabase;

    public function test_api_events_index_mengembalikan_field_lengkap_dan_filter_bekerja(): void
    {
        Eventner::factory()->create([
            'nama_event' => 'LKBB Coming Soon API',
            'tanggal' => now()->addMonths(2)->format('Y-m-d'),
            'is_coming_soon' => true,
            'coming_soon_mode' => 'teaser',
            'registration_open_at' => now()->addDays(7),
            'coming_soon_note' => 'Juknis rilis minggu depan',
            'is_verified' => true,
            'is_featured' => true,
        ]);

        Eventner::factory()->create([
            'nama_event' => 'LKBB Reguler API',
            'tanggal' => now()->addWeeks(2)->format('Y-m-d'),
            'tanggal_pendaftaran' => now()->addWeek()->format('Y-m-d'),
            'is_coming_soon' => false,
            'is_verified' => false,
            'is_featured' => false,
        ]);

        $this->getJson('/api/v1/events?status=coming_soon&featured=1&verified=1')
            ->assertOk()
            ->assertJsonCount(1, 'data')
            ->assertJsonPath('data.0.nama_event', 'LKBB Coming Soon API')
            ->assertJsonPath('data.0.is_coming_soon', true)
            ->assertJsonPath('data.0.registration_status', 'coming_soon')
            ->assertJsonPath('data.0.is_verified', true)
            ->assertJsonPath('data.0.is_featured', true)
            ->assertJsonPath('data.0.coming_soon_note', 'Juknis rilis minggu depan')
            ->assertJsonStructure([
                'data' => [[
                    'id', 'nama_event', 'slug', 'public_url', 'register_url',
                    'is_verified', 'is_featured', 'is_coming_soon', 'coming_soon_mode',
                    'registration_open_at', 'waitlists_count', 'registrations_count',
                    'tanggal', 'tanggal_pendaftaran', 'technical_meeting', 'ticket_venues',
                ]],
            ]);
    }

    public function test_api_event_show_dan_sub_endpoints_mengembalikan_data_lengkap(): void
    {
        $event = Eventner::factory()->create([
            'nama_event' => 'LKBB Lengkap API',
            'tanggal' => now()->addMonth()->format('Y-m-d'),
            'tanggal_pendaftaran' => now()->addWeeks(2)->format('Y-m-d'),
        ]);

        EventDocument::create([
            'eventner_id' => $event->id,
            'title' => 'Juknis Resmi 2026',
            'file' => 'documents/juknis.pdf',
            'original_name' => 'juknis.pdf',
            'file_size' => 1048576,
            'is_primary' => true,
            'sort_order' => 1,
        ]);

        EventRundown::create([
            'eventner_id' => $event->id,
            'title' => 'Daftar Ulang',
            'location' => 'Meja Sekretariat',
            'start_time' => '07:00',
            'end_time' => '08:00',
            'duration_minutes' => 60,
            'sort_order' => 1,
        ]);

        Judge::create([
            'eventner_id' => $event->id,
            'name' => 'Juri Nusantara',
            'pin' => '123456',
        ]);

        EventFaq::create([
            'eventner_id' => $event->id,
            'question' => 'Bagaimana cara daftar?',
            'answer' => 'Melalui website resmi.',
            'sort_order' => 1,
        ]);

        $this->getJson("/api/v1/events/{$event->slug}")
            ->assertOk()
            ->assertJsonPath('data.documents.0.title', 'Juknis Resmi 2026')
            ->assertJsonPath('data.rundowns.0.title', 'Daftar Ulang')
            ->assertJsonPath('data.judges.0.name', 'Juri Nusantara')
            ->assertJsonPath('data.faqs.0.question', 'Bagaimana cara daftar?');

        $this->getJson("/api/v1/events/{$event->slug}/documents")
            ->assertOk()
            ->assertJsonPath('data.0.title', 'Juknis Resmi 2026');

        $this->getJson("/api/v1/events/{$event->slug}/rundowns")
            ->assertOk()
            ->assertJsonPath('data.0.title', 'Daftar Ulang');

        $this->getJson("/api/v1/events/{$event->slug}/judges")
            ->assertOk()
            ->assertJsonPath('data.0.name', 'Juri Nusantara');
    }

    public function test_api_waitlist_menyimpan_dan_mencegah_duplikasi(): void
    {
        $event = Eventner::factory()->create([
            'nama_event' => 'LKBB Waitlist API',
            'is_coming_soon' => true,
            'coming_soon_mode' => 'teaser',
            'coming_soon_waitlist_enabled' => true,
            'registration_open_at' => now()->addDays(5),
        ]);

        $this->postJson("/api/v1/events/{$event->slug}/waitlist", [
            'school_name' => 'SMAN 5 Bandung',
            'whatsapp' => '0812-7777-8888',
            'category_interest' => 'SMA',
        ])
            ->assertCreated()
            ->assertJsonPath('already_registered', false)
            ->assertJsonPath('waitlists_count', 1)
            ->assertJsonPath('data.whatsapp', '6281277778888');

        // Nomor sama format +62 tidak menduplikasi
        $this->postJson("/api/v1/events/{$event->slug}/waitlist", [
            'school_name' => 'SMAN 5 Bandung',
            'whatsapp' => '+62 812 7777 8888',
        ])
            ->assertOk()
            ->assertJsonPath('already_registered', true)
            ->assertJsonPath('waitlists_count', 1);

        $this->assertSame(1, EventnerWaitlist::where('eventner_id', $event->id)->count());
    }

    public function test_swagger_ui_dan_openapi_spec_dapat_diakses(): void
    {
        $this->get('/api/docs')
            ->assertOk()
            ->assertSee('swagger-ui', false)
            ->assertSee('/api/docs/openapi.json', false);

        $this->getJson('/api/docs/openapi.json')
            ->assertOk()
            ->assertJsonPath('openapi', '3.0.3')
            ->assertJsonPath('info.title', 'BerbarisApp REST API v1')
            ->assertJsonStructure([
                'openapi',
                'info',
                'servers',
                'paths' => [
                    '/events',
                    '/events/{slug}',
                    '/events/{slug}/waitlist',
                    '/events/{slug}/documents',
                    '/events/{slug}/rundowns',
                    '/events/{slug}/judges',
                    '/qr/scan',
                    '/portal/registration',
                ],
                'components' => ['securitySchemes', 'schemas'],
            ]);
    }
}
