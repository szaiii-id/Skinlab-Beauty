<?php

namespace Tests\Feature\Auth;

use App\Models\User;
use App\Models\VerificationCode;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Mail;
use Tests\TestCase;

class RegistrationTest extends TestCase
{
    use RefreshDatabase;

    public function test_registration_screen_can_be_rendered()
    {
        $this->get(route('register'))->assertStatus(200);
    }

    public function test_new_users_can_register_and_receive_a_verification_code()
    {
        Mail::fake();

        $response = $this->post(route('register.store'), [
            'name' => 'Test User',
            'email' => 'test@example.com',
            'password' => 'password',
            'password_confirmation' => 'password',
            'terms' => true,
        ]);

        $user = User::where('email', 'test@example.com')->first();

        $this->assertNotNull($user);
        $this->assertNull($user->email_verified_at);

        // Fortify logs the new user in, but the `verified` middleware keeps
        // every shop route closed until the emailed code is entered.
        $this->assertAuthenticatedAs($user);
        $response->assertRedirect(route('home', absolute: false));
        $this->get(route('products.index'))->assertRedirect(route('verification.notice'));

        $this->assertSame(1, VerificationCode::where('user_id', $user->id)->count());
        $this->assertSame('test@example.com', session('verification_email'));
    }

    public function test_registration_requires_a_unique_email()
    {
        User::factory()->create(['email' => 'taken@example.com']);

        $this->post(route('register.store'), [
            'name' => 'Test User',
            'email' => 'taken@example.com',
            'password' => 'password',
            'password_confirmation' => 'password',
            'terms' => true,
        ])->assertSessionHasErrors('email');
    }
}
