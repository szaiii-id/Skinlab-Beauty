<?php

namespace Tests\Feature\Security;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class SecurityHeadersTest extends TestCase
{
    use RefreshDatabase;

    public function test_web_responses_include_baseline_security_headers(): void
    {
        $response = $this->get('/');

        $response->assertOk()
            ->assertHeader('X-Content-Type-Options', 'nosniff')
            ->assertHeader('X-Frame-Options', 'SAMEORIGIN')
            ->assertHeader('Referrer-Policy', 'strict-origin-when-cross-origin')
            ->assertHeader('Content-Security-Policy-Report-Only');
    }

    public function test_csp_nonce_is_shared_with_the_blade_template(): void
    {
        $response = $this->get('/');

        $csp = $response->headers->get('Content-Security-Policy-Report-Only');
        preg_match("/'nonce-([A-Za-z0-9+\\/=]+)'/", $csp, $matches);

        $this->assertNotEmpty($matches[1]);
        $response->assertSee('nonce="'.$matches[1].'"', false);
    }

    public function test_csp_can_be_enforced_from_configuration(): void
    {
        config(['security.csp_enforce' => true]);

        $response = $this->get('/');

        $response->assertHeader('Content-Security-Policy');
        $this->assertNull($response->headers->get('Content-Security-Policy-Report-Only'));
    }
}
