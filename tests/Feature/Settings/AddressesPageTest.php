<?php

namespace Tests\Feature\Settings;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Inertia\Testing\AssertableInertia as Assert;
use Tests\TestCase;

class AddressesPageTest extends TestCase
{
    use RefreshDatabase;

    public function test_authenticated_user_can_open_addresses_settings_page(): void
    {
        $user = User::factory()->create();

        $this->actingAs($user)
            ->get('/settings/addresses')
            ->assertOk()
            ->assertInertia(fn (Assert $page) => $page->component('settings/Addresses'));
    }

    public function test_guest_is_redirected_to_login(): void
    {
        $this->get('/settings/addresses')
            ->assertRedirect('/login');
    }
}
