<?php

namespace Tests\Feature\Auth;

use App\Models\User;
use App\Models\VerificationCode;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Mail;
use Tests\TestCase;

class VerificationNotificationTest extends TestCase
{
    use RefreshDatabase;

    public function test_sends_a_new_verification_code(): void
    {
        Mail::fake();

        $user = User::factory()->unverified()->create();

        $this->actingAs($user)
            ->withSession(['verification_email' => $user->email])
            ->post(route('verification.send'))
            ->assertSessionHasNoErrors();

        $this->assertSame(1, VerificationCode::where('user_id', $user->id)->count());
    }

    public function test_does_not_send_a_code_when_the_email_is_already_verified(): void
    {
        Mail::fake();

        $user = User::factory()->create();

        $this->actingAs($user)
            ->post(route('verification.send'))
            ->assertRedirect(route('dashboard', absolute: false));

        $this->assertSame(0, VerificationCode::where('user_id', $user->id)->count());
    }
}
