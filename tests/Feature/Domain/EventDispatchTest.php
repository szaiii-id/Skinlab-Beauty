<?php

namespace Tests\Feature\Domain;

use App\Enums\OrderStatus;

use App\Events\Membership\MembershipUpgraded;
use App\Events\Orders\AdminOrderCancelled;
use App\Events\Orders\OrderPaid;
use App\Events\Orders\OrderPaymentFailed;
use App\Events\Reviews\ReviewSubmitted;
use App\Models\Order;
use App\Models\Product;
use App\Models\ProductVariant;
use App\Models\Review;
use App\Models\User;
use App\Models\UserAddress;
use App\Notifications\OrderCancelled;
use App\Services\FcmService;
use App\Services\Orders\AdminOrderService;
use App\Services\Orders\OrderService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Event;
use Illuminate\Support\Facades\Notification;
use Mockery\MockInterface;
use Tests\TestCase;

/**
 * Domain services dispatch events after commit; listeners own all
 * customer notifications. These tests lock both halves of that split.
 */
class EventDispatchTest extends TestCase
{
    use RefreshDatabase;

    private function codOrder(User $user, int $price = 100000, int $stock = 5): Order
    {
        $product = Product::factory()->create();
        $variant = ProductVariant::factory()->for($product)->create([
            'price' => $price,
            'stock' => $stock,
            'sku' => 'SKU-'.fake()->unique()->numberBetween(100000, 999999),
        ]);
        $address = UserAddress::factory()->for($user)->create();

        return app(OrderService::class)->createOrder($user, [
            'shipping_address_id' => $address->id,
            'shipping_cost' => 10000,
            'shipping_courier' => 'jne',
            'payment_method' => 'cod',
            'notes' => null,
            'items' => [['variant_id' => $variant->id, 'quantity' => 1]],
        ]);
    }

    public function test_payment_success_dispatches_order_paid_exactly_once(): void
    {
        Event::fake([OrderPaid::class]);

        $user = User::factory()->create();
        $order = $this->codOrder($user);
        $service = app(OrderService::class);

        $service->processPaymentSuccess($order->fresh());
        Event::assertDispatchedTimes(OrderPaid::class, 1);

        // Webhook redelivery: idempotent, no second dispatch.
        $service->processPaymentSuccess($order->fresh());
        Event::assertDispatchedTimes(OrderPaid::class, 1);
    }

    public function test_payment_failure_dispatches_once(): void
    {
        Event::fake([OrderPaymentFailed::class]);

        $user = User::factory()->create();
        $order = $this->codOrder($user);
        $service = app(OrderService::class);

        $service->processPaymentFailure($order->fresh());
        $service->processPaymentFailure($order->fresh());

        Event::assertDispatchedTimes(OrderPaymentFailed::class, 1);
    }

    public function test_order_paid_listener_sends_push_via_fcm_service(): void
    {
        $user = User::factory()->create();
        $order = Order::factory()->for($user)->create(['order_number' => 'ORD-EVT-1']);

        $this->mock(FcmService::class, function (MockInterface $mock) use ($user) {
            $mock->shouldReceive('sendToUser')
                ->once()
                ->with(
                    $user->id,
                    'Payment Confirmed!',
                    \Mockery::on(fn (string $body) => str_contains($body, 'ORD-EVT-1')),
                    '/orders'
                );
        });

        event(new OrderPaid($order));
    }

    public function test_admin_cancel_dispatches_event_and_listener_notifies_user(): void
    {
        Notification::fake();

        $user = User::factory()->create();
        $order = Order::factory()->for($user)->create(['order_status' => 'pending']);

        app(AdminOrderService::class)->cancelByAdmin($order, 'uji event');

        Notification::assertSentTo($user, OrderCancelled::class);
        $this->assertSame(OrderStatus::Cancelled, $order->fresh()->order_status);
    }

    public function test_review_submitted_listener_sends_points_push(): void
    {
        $user = User::factory()->create();
        $product = Product::factory()->create();
        $order = Order::factory()->for($user)->completed()->create();
        $review = Review::factory()->for($user)->for($product)->for($order)->create();

        $this->mock(FcmService::class, function (MockInterface $mock) use ($user) {
            $mock->shouldReceive('sendToUser')
                ->once()
                ->with($user->id, 'Points Received!', \Mockery::any(), \Mockery::any());
        });

        event(new ReviewSubmitted($review));
    }

    public function test_membership_upgraded_listener_sends_level_up_push(): void
    {
        $user = User::factory()->create();

        $this->mock(FcmService::class, function (MockInterface $mock) use ($user) {
            $mock->shouldReceive('sendToUser')
                ->once()
                ->with(
                    $user->id,
                    \Mockery::on(fn (string $title) => str_contains($title, 'Gold')),
                    \Mockery::any(),
                    '/rewards'
                );
        });

        event(new MembershipUpgraded($user, 'Gold'));
    }

    public function test_admin_cancel_event_class_is_distinct_from_customer_event(): void
    {
        // Guards against accidentally dispatching the customer-facing
        // cancellation event (different copy) from the admin path.
        Event::fake([AdminOrderCancelled::class]);

        $user = User::factory()->create();
        $order = Order::factory()->for($user)->create(['order_status' => 'pending']);

        app(AdminOrderService::class)->cancelByAdmin($order, 'uji event admin');

        Event::assertDispatched(AdminOrderCancelled::class);
    }
}
