<?php

namespace Tests\Feature;

use App\Services\MailyService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\Client\Request;
use Illuminate\Support\Facades\Http;
use Tests\TestCase;

class MailDeliverabilityTest extends TestCase
{
    use RefreshDatabase;

    public function test_maily_service_sends_via_maily_api_with_brand_name_html_text_and_reply_to(): void
    {
        config([
            'maily.enabled' => true,
            'maily.api_key' => 'ml_live_test_key',
            'maily.from' => 'noreply@berbaris.app',
            'maily.endpoint' => 'https://maily.id/api/v1/emails/send',
            'mail.from.name' => 'Laravel',
            'mail.reply_to.address' => 'halo@berbaris.app',
        ]);

        Http::fake([
            'maily.id/api/v1/emails/send' => Http::response([
                'id' => 'msg_123',
                'status' => 'queued',
                'message' => 'Email queued for delivery',
            ], 202),
        ]);

        $sent = app(MailyService::class)->sendBookingConfirmation(
            toEmail: 'pelatih@sekolah.sch.id',
            schoolName: 'SMAN 1 Nusantara',
            eventName: 'LKBB Heru Trophy 2026',
            magicLink: 'https://berbaris.app/reg/abc123',
            categories: [['name' => 'SMA/SMK Sederajat', 'teams' => 1]],
            npsn: '20201234',
            noHp: '081234567890'
        );

        $this->assertTrue($sent);

        Http::assertSent(function (Request $request) {
            return $request->url() === 'https://maily.id/api/v1/emails/send'
                && $request->hasHeader('X-API-Key', 'ml_live_test_key')
                && $request['from'] === 'Berbaris App <noreply@berbaris.app>'
                && $request['to'] === 'pelatih@sekolah.sch.id'
                && $request['reply_to'] === 'halo@berbaris.app'
                && str_contains((string) $request['html'], '<!DOCTYPE html>')
                && str_contains((string) $request['text'], 'https://berbaris.app/reg/abc123');
        });
    }
}
