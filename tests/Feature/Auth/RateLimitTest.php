<?php

namespace Tests\Feature\Auth;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

/**
 * Login rate limiting regression (docs/refactor/04-testing-piramida.md
 * Tingkat 3): Fortify allows 5 login attempts per minute per
 * email+IP; the 6th must be throttled with HTTP 429.
 */
class RateLimitTest extends TestCase
{
    use RefreshDatabase;

    public function test_login_is_throttled_after_five_failed_attempts(): void
    {
        User::factory()->create([
            'email' => 'throttle@example.test',
            'password' => bcrypt('correct-password'),
        ]);

        for ($i = 0; $i < 5; $i++) {
            $this->post('/login', [
                'email' => 'throttle@example.test',
                'password' => 'wrong-password',
            ])->assertRedirect();
        }

        $this->post('/login', [
            'email' => 'throttle@example.test',
            'password' => 'wrong-password',
        ])->assertStatus(429);
    }
}
