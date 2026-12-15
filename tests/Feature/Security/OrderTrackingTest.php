<?php

namespace Tests\Feature\Security;

use App\Models\Order;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

/**
 * Tracking output contains the receiver name and delivery address, so it must
 * be readable only by the owner of the order.
 */
class OrderTrackingTest extends TestCase
{
    use RefreshDatabase;

    private function makeOrder(User $user): Order
    {
        return Order::create([
            'user_id' => $user->id,
            'order_number' => 'SLB-TEST-'.random_int(100000, 999999),
            'subtotal' => 100000,
            'shipping_cost' => 0,
            'total_amount' => 100000,
            'order_status' => 'processing',
            'payment_status' => 'paid',
        ]);
    }

    public function test_owner_can_read_tracking_data(): void
    {
        $user = User::factory()->create();
        $order = $this->makeOrder($user);

        $this->actingAs($user)
            ->getJson(route('orders.track-user', $order->id))
            ->assertOk()
            ->assertJsonPath('success', true)
            ->assertJsonStructure([
                'data' => ['waybill', 'courier', 'status', 'history'],
            ]);
    }

    public function test_another_customer_cannot_read_tracking_data(): void
    {
        $owner = User::factory()->create();
        $intruder = User::factory()->create();
        $order = $this->makeOrder($owner);

        $this->actingAs($intruder)
            ->getJson(route('orders.track-user', $order->id))
            ->assertNotFound();
    }

    public function test_guest_is_redirected_to_login(): void
    {
        $order = $this->makeOrder(User::factory()->create());

        $this->get(route('orders.track-user', $order->id))
            ->assertRedirect(route('login'));
    }

    public function test_public_tracking_endpoint_no_longer_exists(): void
    {
        $order = $this->makeOrder(User::factory()->create());

        $this->getJson('/api/orders/'.$order->id.'/track-public')->assertNotFound();
    }
}
