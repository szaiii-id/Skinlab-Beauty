<?php

namespace Tests\Feature\Domain;

use App\Models\Admin;
use App\Models\Order;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Inertia\Testing\AssertableInertia as Assert;
use Tests\TestCase;

/**
 * Locks the current listing behaviour (filters + badge counts) before the
 * query is extracted from the controller into a service.
 */
class AdminOrderListingTest extends TestCase
{
    use RefreshDatabase;

    private Admin $admin;

    protected function setUp(): void
    {
        parent::setUp();

        $this->admin = Admin::create([
            'name' => 'Warehouse',
            'email' => 'warehouse-listing@example.test',
            'password' => 'password123',
            'role' => Admin::ROLE_WAREHOUSE,
            'is_active' => true,
        ]);
    }

    private function order(User $user, string $status, array $overrides = []): Order
    {
        return Order::factory()->for($user)->create(array_merge([
            'order_status' => $status,
        ], $overrides));
    }

    public function test_index_lists_all_orders_with_counts(): void
    {
        $user = User::factory()->create();
        $this->order($user, 'pending');
        $this->order($user, 'processing');
        $this->order($user, 'shipped');

        $this->actingAs($this->admin, 'admin')
            ->get(route('admin.orders.index'))
            ->assertOk()
            ->assertInertia(fn (Assert $page) => $page
                ->component('Admin/Orders/Index')
                ->has('orders.data', 3)
                ->where('counts.pending', 1)
                ->where('counts.processing', 1)
                ->where('counts.shipped', 1)
                ->where('counts.schedule_pickup', 0)
                ->where('counts.cancellation_requested', 0)
            );
    }

    public function test_schedule_pickup_filter_matches_all_spellings(): void
    {
        $user = User::factory()->create();
        $this->order($user, 'schedule_pickup');
        $this->order($user, 'pickup_scheduled');
        $this->order($user, 'PICKUP_SCHEDULED');
        $this->order($user, 'pending');

        $this->actingAs($this->admin, 'admin')
            ->get(route('admin.orders.index', ['status' => 'schedule_pickup']))
            ->assertOk()
            ->assertInertia(fn (Assert $page) => $page
                ->component('Admin/Orders/Index')
                ->has('orders.data', 3)
                ->where('counts.schedule_pickup', 3)
            );
    }

    public function test_search_matches_order_number_and_customer_name(): void
    {
        $alice = User::factory()->create(['name' => 'Alice Listing']);
        $bob = User::factory()->create(['name' => 'Bob Listing']);

        $this->order($alice, 'pending', ['order_number' => 'ORD-ALICE-1']);
        $this->order($bob, 'pending', ['order_number' => 'ORD-BOB-2']);

        $this->actingAs($this->admin, 'admin')
            ->get(route('admin.orders.index', ['search' => 'ORD-BOB-2']))
            ->assertOk()
            ->assertInertia(fn (Assert $page) => $page
                ->has('orders.data', 1)
                ->where('orders.data.0.order_number', 'ORD-BOB-2')
            );

        $this->actingAs($this->admin, 'admin')
            ->get(route('admin.orders.index', ['search' => 'Alice Listing']))
            ->assertOk()
            ->assertInertia(fn (Assert $page) => $page
                ->has('orders.data', 1)
                ->where('orders.data.0.order_number', 'ORD-ALICE-1')
            );
    }

    public function test_date_filter_only_matches_that_day(): void
    {
        $user = User::factory()->create();
        $this->order($user, 'pending', ['created_at' => now()->startOfDay()->addHour()]);
        $this->order($user, 'pending', ['created_at' => now()->subDay()->startOfDay()->addHour()]);

        $this->actingAs($this->admin, 'admin')
            ->get(route('admin.orders.index', ['date' => now()->toDateString()]))
            ->assertOk()
            ->assertInertia(fn (Assert $page) => $page
                ->has('orders.data', 1)
            );
    }
}
