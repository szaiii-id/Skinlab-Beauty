<?php

namespace Tests\Feature\Auth;

use App\Models\User;
use App\Models\VerificationCode;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

/**
 * The application verifies email with a 6-digit code (not the default signed
 * URL), so these tests exercise the real flow: request a code, post it back,
 * then the account is verified and logged in.
 */
class EmailVerificationTest extends TestCase
{
    use RefreshDatabase;

    public function test_email_verification_screen_can_be_rendered()
    {
        $user = User::factory()->unverified()->create();

        $this->actingAs($user)
            ->withSession(['verification_email' => $user->email])
            ->get(route('verification.notice'))
            ->assertStatus(200);
    }

    public function test_email_can_be_verified_with_a_valid_code()
    {
        $user = User::factory()->unverified()->create();

        VerificationCode::create([
            'user_id' => $user->id,
            'code' => '123456',
            'expires_at' => now()->addMinutes(10),
        ]);

        $response = $this->withSession(['verification_email' => $user->email])
            ->post(route('verification.verify'), [
                'email' => $user->email,
                'code' => '123456',
            ]);

        $this->assertNotNull($user->fresh()->email_verified_at);
        $this->assertAuthenticatedAs($user->fresh());
        $response->assertRedirect(route('home', absolute: false));
        $this->assertSame(0, VerificationCode::where('user_id', $user->id)->count());
    }

    public function test_email_is_not_verified_with_an_invalid_code()
    {
        $user = User::factory()->unverified()->create();

        VerificationCode::create([
            'user_id' => $user->id,
            'code' => '123456',
            'expires_at' => now()->addMinutes(10),
        ]);

        $this->from(route('verification.notice'))
            ->post(route('verification.verify'), [
                'email' => $user->email,
                'code' => '000000',
            ])
            ->assertSessionHasErrors('code');

        $this->assertNull($user->fresh()->email_verified_at);
        $this->assertGuest();
    }

    public function test_email_is_not_verified_with_an_expired_code()
    {
        $user = User::factory()->unverified()->create();

        VerificationCode::create([
            'user_id' => $user->id,
            'code' => '123456',
            'expires_at' => now()->subMinute(),
        ]);

        $this->from(route('verification.notice'))
            ->post(route('verification.verify'), [
                'email' => $user->email,
                'code' => '123456',
            ])
            ->assertSessionHasErrors('code');

        $this->assertNull($user->fresh()->email_verified_at);
    }

    public function test_verified_user_is_redirected_away_from_the_verification_prompt(): void
    {
        $user = User::factory()->create();

        $this->actingAs($user)
            ->get(route('verification.notice'))
            ->assertRedirect(route('home', absolute: false));
    }

    public function test_verification_restarts_when_the_code_is_missing(): void
    {
        $user = User::factory()->unverified()->create();

        $this->actingAs($user)
            ->get(route('verification.notice'))
            ->assertStatus(200);

        $this->assertSame(1, VerificationCode::where('user_id', $user->id)->count());
    }

    public function test_already_verified_user_cannot_log_in_without_a_valid_code(): void
    {
        $user = User::factory()->create();

        $response = $this->withSession(['verification_email' => $user->email])
            ->from(route('verification.notice'))
            ->post(route('verification.verify'), [
                'email' => $user->email,
                'code' => '000000',
            ]);

        $response->assertSessionHasErrors('code');
        $this->assertGuest();
    }

    public function test_resending_a_code_does_not_log_in_a_verified_user(): void
    {
        $user = User::factory()->create();

        $response = $this->withSession(['verification_email' => $user->email])
            ->post(route('verification.send'));

        $response->assertRedirect(route('login', absolute: false));
        $this->assertGuest();
    }

    public function test_verification_email_comes_from_session_not_request_body(): void
    {
        $user = User::factory()->unverified()->create();
        $other = User::factory()->unverified()->create();

        VerificationCode::create([
            'user_id' => $user->id,
            'code' => '123456',
            'expires_at' => now()->addMinutes(10),
        ]);

        $this->withSession(['verification_email' => $user->email])
            ->post(route('verification.verify'), [
                'email' => $other->email,
                'code' => '123456',
            ]);

        $this->assertNotNull($user->fresh()->email_verified_at);
        $this->assertNull($other->fresh()->email_verified_at);
        $this->assertAuthenticatedAs($user->fresh());
    }

    public function test_verification_without_session_email_does_not_authenticate_anyone(): void
    {
        $user = User::factory()->unverified()->create();

        VerificationCode::create([
            'user_id' => $user->id,
            'code' => '123456',
            'expires_at' => now()->addMinutes(10),
        ]);

        $response = $this->from(route('verification.notice'))
            ->post(route('verification.verify'), [
                'email' => $user->email,
                'code' => '123456',
            ]);

        $response->assertSessionHasErrors('code');
        $this->assertGuest();
        $this->assertNull($user->fresh()->email_verified_at);
    }
}
