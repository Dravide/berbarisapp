<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class LandingLogoTest extends TestCase
{
    use RefreshDatabase;

    public function test_header_merender_logo_svg_animasi_scroll_dan_footer_tetap_statis(): void
    {
        $response = $this->get('/');

        $response->assertOk();
        $html = $response->getContent();

        $this->assertSame(1, preg_match_all('/<svg\b[^>]*data-berbaris-animated-logo/s', $html));
        $this->assertStringContainsString('data-field-whistle', $html);
        $this->assertStringContainsString('data-field-leader', $html);
        $this->assertStringContainsString('prefers-reduced-motion: reduce', $html);
        $this->assertStringContainsString("window.addEventListener('scroll'", $html);
    }
}
