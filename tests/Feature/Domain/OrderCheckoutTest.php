<?php

namespace Tests\Feature\Domain;

use App\Enums\OrderStatus;

use App\Exceptions\DomainException;
use App\Models\Order;
use App\Models\Product;
use App\Models\ProductVariant;
use App\Models\Reward;
use App\Models\User;
use App\Models\UserAddress;
use App\Models\UserReward;
use App\Services\Orders\OrderService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class OrderCheckoutTest extends TestCase
{
    use RefreshDatabase;

    private User $user;

    private UserAddress $address;

    protected function setUp(): void
    {
        parent::setUp();

        $this->user = User::factory()->create(['current_points' => 0]);
        $this->address = UserAddress::factory()->for($this->user)->create();
    }

    private function variant(int $price, int $stock): ProductVariant
    {
        $product = Product::factory()->create();

        return ProductVariant::factory()->for($product)->create([
            'price' => $price,
            'stock' => $stock,
            'sku' => 'SKU-'.fake()->unique()->numberBetween(100000, 999999),
        ]);
    }

    private function payload(array $items, array $overrides = []): array
    {
        return array_merge([
            'shipping_address_id' => $this->address->id,
            'shipping_cost' => 10000,
            'shipping_courier' => 'jne',
            'payment_method' => 'cod',
            'notes' => null,
            'items' => $items,
        ], $overrides);
    }

    public function test_creates_order_and_deducts_stock(): void
    {
        $variant = $this->variant(100000, 10);

        $order = app(OrderService::class)->createOrder($this->user, $this->payload([
            ['variant_id' => $variant->id, 'quantity' => 2],
        ]));

        $this->assertSame(OrderStatus::Pending, $order->order_status);
        $this->assertSame('unpaid', $order->payment_status);
        $this->assertEquals(200000, $order->subtotal);
        $this->assertEquals(210000, $order->total_amount);
        $this->assertSame(0.0, (float) $order->discount_amount);
        $this->assertSame(8, $variant->fresh()->stock);
        $this->assertSame(1, $order->items()->count());
        $this->assertDatabaseHas('orders', ['id' => $order->id, 'user_id' => $this->user->id]);
    }

    public function test_insufficient_stock_on_second_item_rolls_back_everything(): void
    {
        $first = $this->variant(50000, 5);
        $empty = $this->variant(75000, 0);

        try {
            app(OrderService::class)->createOrder($this->user, $this->payload([
                ['variant_id' => $first->id, 'quantity' => 1],
                ['variant_id' => $empty->id, 'quantity' => 1],
            ]));
            $this->fail('Expected DomainException for out-of-stock item.');
        } catch (DomainException $e) {
            $this->assertSame(__('errors.stock'), $e->getMessage());
        }

        $this->assertSame(0, Order::count());
        $this->assertSame(5, $first->fresh()->stock);
    }

    public function test_banned_user_cannot_checkout(): void
    {
        $banned = User::factory()->create(['is_banned' => true]);
        $bannedAddress = UserAddress::factory()->for($banned)->create();
        $variant = $this->variant(100000, 3);

        $this->expectException(DomainException::class);

        app(OrderService::class)->createOrder($banned, $this->payload(
            [['variant_id' => $variant->id, 'quantity' => 1]],
            ['shipping_address_id' => $bannedAddress->id],
        ));
    }

    public function test_fixed_voucher_discount_is_capped_at_subtotal(): void
    {
        $variant = $this->variant(100000, 5);

        $reward = Reward::factory()->create([
            'type' => 'discount_fixed',
            'value' => 500000,
            'min_spend' => 0,
        ]);
        $voucher = UserReward::factory()->for($this->user)->for($reward)->create([
            'code' => 'HEMAT50',
            'type' => 'discount_fixed',
            'value' => 500000,
            'min_spend' => 0,
        ]);

        $order = app(OrderService::class)->createOrder($this->user, $this->payload(
            [['variant_id' => $variant->id, 'quantity' => 1]],
            ['voucher_code' => 'HEMAT50'],
        ));

        // Discount never eats shipping: total is shipping only.
        $this->assertEquals(100000, $order->discount_amount);
        $this->assertEquals(10000, $order->total_amount);
        $this->assertTrue($voucher->fresh()->is_used);
    }

    public function test_percent_voucher_over_100_is_capped_at_subtotal(): void
    {
        $variant = $this->variant(80000, 5);

        $reward = Reward::factory()->create([
            'type' => 'discount_percent',
            'value' => 150,
            'min_spend' => 0,
        ]);
        UserReward::factory()->for($this->user)->for($reward)->create([
            'code' => 'PROMO150',
            'type' => 'discount_percent',
            'value' => 150,
            'min_spend' => 0,
        ]);

        $order = app(OrderService::class)->createOrder($this->user, $this->payload(
            [['variant_id' => $variant->id, 'quantity' => 1]],
            ['voucher_code' => 'PROMO150'],
        ));

        $this->assertEquals(80000, $order->discount_amount);
        $this->assertEquals(10000, $order->total_amount);
    }

    public function test_voucher_below_min_spend_is_rejected_without_side_effects(): void
    {
        $variant = $this->variant(50000, 4);

        $reward = Reward::factory()->create([
            'type' => 'discount_fixed',
            'value' => 10000,
            'min_spend' => 100000,
        ]);
        $voucher = UserReward::factory()->for($this->user)->for($reward)->create([
            'code' => 'MIN100',
            'type' => 'discount_fixed',
            'value' => 10000,
            'min_spend' => 100000,
        ]);

        try {
            app(OrderService::class)->createOrder($this->user, $this->payload(
                [['variant_id' => $variant->id, 'quantity' => 1]],
                ['voucher_code' => 'MIN100'],
            ));
            $this->fail('Expected DomainException for min-spend voucher.');
        } catch (DomainException $e) {
            $this->assertStringContainsString('minimum voucher', $e->getMessage());
        }

        $this->assertSame(0, Order::count());
        $this->assertSame(4, $variant->fresh()->stock);
        $this->assertFalse($voucher->fresh()->is_used);
    }

    public function test_unknown_voucher_code_is_rejected(): void
    {
        $variant = $this->variant(50000, 4);

        $this->expectException(DomainException::class);

        app(OrderService::class)->createOrder($this->user, $this->payload(
            [['variant_id' => $variant->id, 'quantity' => 1]],
            ['voucher_code' => 'TIDAK-ADA'],
        ));
    }

    public function test_payment_success_transitions_once_and_grants_points_once(): void
    {
        $variant = $this->variant(125000, 5);
        $service = app(OrderService::class);

        $order = $service->createOrder($this->user, $this->payload([
            ['variant_id' => $variant->id, 'quantity' => 2],
        ]));

        // Simulate the webhook being delivered twice (fresh model each time).
        $service->processPaymentSuccess($order->fresh());
        $service->processPaymentSuccess($order->fresh());

        $fresh = $order->fresh();
        $this->assertSame('paid', $fresh->payment_status);
        $this->assertSame(OrderStatus::Processing, $fresh->order_status);
        // 250000 / 10000 = 25 points, granted exactly once.
        $this->assertSame(25, (int) $this->user->fresh()->current_points);
    }

    public function test_payment_failure_restores_stock_exactly_once(): void
    {
        $variant = $this->variant(60000, 10);
        $service = app(OrderService::class);

        $order = $service->createOrder($this->user, $this->payload([
            ['variant_id' => $variant->id, 'quantity' => 3],
        ]));
        $this->assertSame(7, $variant->fresh()->stock);

        $service->processPaymentFailure($order->fresh());
        $service->processPaymentFailure($order->fresh());

        $fresh = $order->fresh();
        $this->assertSame('failed', $fresh->payment_status);
        $this->assertSame(OrderStatus::Cancelled, $fresh->order_status);
        $this->assertSame(10, $variant->fresh()->stock);
    }
}
