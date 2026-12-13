<?php

namespace Tests\Feature;

use GuzzleHttp\Psr7\Response;
use Tests\TestCase;

class SecurityHeadersTest extends TestCase
{
    public function test_responses_carry_security_headers(): void
    {
        $response = $this->get('/');

        $response->assertOk();

        $csp = (string) $response->headers->get('Content-Security-Policy');

        $this->assertStringContainsString("default-src 'self'", $csp);
        $this->assertStringContainsString("frame-ancestors 'none'", $csp);
        $this->assertSame('nosniff', $response->headers->get('X-Content-Type-Options'));
        $this->assertSame('DENY', $response->headers->get('X-Frame-Options'));
        $this->assertSame('no-referrer', $response->headers->get('Referrer-Policy'));
        $this->assertStringContainsString('geolocation', (string) $response->headers->get('Permissions-Policy'));
    }

    public function test_settings_responses_carry_security_headers_too(): void
    {
        $this->fakeMotis([new Response(200, ['Content-Type' => 'application/json'], '{"rt":true,"gbfs":true}')]);

        $response = $this->get('/settings');

        $response->assertOk()->assertHeader('X-Content-Type-Options', 'nosniff');
    }
}
