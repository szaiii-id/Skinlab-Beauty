<?php

namespace Tests\Feature\Security;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Cache;
use Tests\TestCase;

/**
 * Public Fortify endpoints are not throttled by Fortify itself (only login
 * and 2FA are). This suite guards the application-level limiter that stops
 * registration/enumeration and password-reset abuse.
 */
class PublicEndpointRateLimitTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        Cache::flush();

        config([
            'security.rate_limits.register' => 2,
            'security.rate_limits.forgot_password' => 2,
            'security.rate_limits.reset_password' => 2,
        ]);
    }

    public function test_registration_is_throttled(): void
    {
        for ($i = 0; $i < 2; $i++) {
            $this->post('/register', [])->assertStatus(302);
        }

        $this->post('/register', [])->assertStatus(429);
    }

    public function test_password_reset_request_is_throttled(): void
    {
        for ($i = 0; $i < 2; $i++) {
            $this->post('/forgot-password', [
                'email' => 'tidak-ada@example.test',
            ])->assertStatus(302);
        }

        $this->post('/forgot-password', [
            'email' => 'tidak-ada@example.test',
        ])->assertStatus(429);
    }

    protected function tearDown(): void
    {
        parent::tearDown();
        Cache::flush();
    }

    public function test_password_reset_submission_is_throttled(): void
    {
        for ($i = 0; $i < 2; $i++) {
            $this->post('/reset-password', [
                'token' => 'invalid',
                'email' => 'tidak-ada@example.test',
                'password' => 'password123',
                'password_confirmation' => 'password123',
            ])->assertStatus(302);
        }

        $this->post('/reset-password', [
            'token' => 'invalid',
            'email' => 'tidak-ada@example.test',
            'password' => 'password123',
            'password_confirmation' => 'password123',
        ])->assertStatus(429);
    }
}
