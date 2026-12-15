<?php

namespace Tests\Feature;

use App\Models\Admin;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Route;
use Inertia\Inertia;
use Inertia\Testing\AssertableInertia as Assert;
use Tests\TestCase;

/**
 * Shared Inertia props are sent on every page. Store-wide counters are
 * operational data for staff, never for customers.
 */
class SharedPropsTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        Route::middleware('web')->get('/__props', fn () => Inertia::render('Welcome'));
    }

    public function test_guest_receives_no_operational_counters(): void
    {
        $this->get('/__props')->assertInertia(fn (Assert $page) => $page
            ->component('Welcome')
            ->where('counts', [])
        );
    }

    public function test_customer_receives_no_operational_counters(): void
    {
        $user = User::factory()->create();

        $this->actingAs($user)->get('/__props')->assertInertia(fn (Assert $page) => $page
            ->where('counts', [])
        );
    }

    public function test_admin_receives_operational_counters(): void
    {
        $admin = Admin::create([
            'name' => 'Admin Uji',
            'email' => 'admin@example.test',
            'password' => 'password123',
            'role' => Admin::ROLE_SUPER_ADMIN,
            'is_active' => true,
        ]);

        $this->actingAs($admin, 'admin')->get('/__props')->assertInertia(fn (Assert $page) => $page
            ->has('counts.open_orders')
            ->has('counts.pending_returns')
            ->has('counts.pending_bans')
            ->has('counts.pending_reviews')
        );
    }

    public function test_quote_boilerplate_is_gone(): void
    {
        $this->get('/__props')->assertInertia(fn (Assert $page) => $page->missing('quote'));
    }
}
