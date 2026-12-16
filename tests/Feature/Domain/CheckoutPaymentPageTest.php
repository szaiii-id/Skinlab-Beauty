<?php

namespace Tests\Feature\Domain;

use App\Models\Order;
use App\Models\User;
use App\Models\UserAddress;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Inertia\Testing\AssertableInertia as Assert;
use Tests\TestCase;

class CheckoutPaymentPageTest extends TestCase
{
    use RefreshDatabase;

    private User $user;

    private UserAddress $address;

    protected function setUp(): void
    {
        parent::setUp();

        config(['midtrans.client_key' => 'SB-Mid-client-test', 'midtrans.is_production' => false]);

        $this->user = User::factory()->create();
        $this->address = UserAddress::factory()->for($this->user)->create();
    }

    private function orderFor(User $user, array $overrides = []): Order
    {
        return Order::factory()->for($user)->create(array_merge([
            'shipping_address_id' => $this->address->id,
            'payment_method' => 'online_payment',
            'payment_status' => 'unpaid',
            'order_status' => 'pending',
            'subtotal' => 150000,
            'shipping_cost' => 10000,
            'total_amount' => 160000,
            'snap_token' => 'snap-demo-token',
        ], $overrides));
    }

    public function test_owner_can_view_payment_page_for_unpaid_online_order(): void
    {
        $order = $this->orderFor($this->user);

        $this->actingAs($this->user)
            ->get(route('checkout.payment', $order))
            ->assertOk()
            ->assertInertia(fn (Assert $page) => $page
                ->component('Checkout/Payment')
                ->where('order.id', $order->id)
                ->where('order.order_number', $order->order_number)
                ->where('order.payment_method', 'online_payment')
                ->where('order.payment_status', 'unpaid')
                ->where('order.snap_token', 'snap-demo-token')
                ->where('order.total_amount', '160000.00')
                ->where('midtrans_client_key', 'SB-Mid-client-test')
                ->where('midtrans_snap_url', 'https://app.sandbox.midtrans.com/snap/snap.js'));
    }

    public function test_snap_url_switches_to_production_when_configured(): void
    {
        config(['midtrans.is_production' => true]);
        $order = $this->orderFor($this->user);

        $this->actingAs($this->user)
            ->get(route('checkout.payment', $order))
            ->assertOk()
            ->assertInertia(fn (Assert $page) => $page
                ->where('midtrans_snap_url', 'https://app.midtrans.com/snap/snap.js'));
    }

    public function test_other_users_order_is_not_found(): void
    {
        $other = User::factory()->create();
        $order = $this->orderFor($other);

        $this->actingAs($this->user)
            ->get(route('checkout.payment', $order))
            ->assertNotFound();
    }

    public function test_cod_order_payment_page_has_no_snap_token(): void
    {
        $order = $this->orderFor($this->user, [
            'payment_method' => 'cod',
            'snap_token' => null,
        ]);

        $this->actingAs($this->user)
            ->get(route('checkout.payment', $order))
            ->assertOk()
            ->assertInertia(fn (Assert $page) => $page
                ->component('Checkout/Payment')
                ->where('order.payment_method', 'cod')
                ->where('order.snap_token', null));
    }

    public function test_guest_is_redirected_to_login(): void
    {
        $order = $this->orderFor($this->user);

        $this->get(route('checkout.payment', $order))
            ->assertRedirect('/login');
    }
}
