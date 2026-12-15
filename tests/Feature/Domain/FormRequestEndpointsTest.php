<?php

namespace Tests\Feature\Domain;

use App\Enums\OrderStatus;

use App\Models\Order;
use App\Models\Product;
use App\Models\ProductVariant;
use App\Models\User;
use App\Models\UserAddress;
use App\Services\Orders\OrderService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

/**
 * HTTP-level behaviour for endpoints whose validation moved into
 * FormRequest classes (cart store/update, cancel order, FCM token).
 */
class FormRequestEndpointsTest extends TestCase
{
    use RefreshDatabase;

    private User $user;

    protected function setUp(): void
    {
        parent::setUp();

        $this->user = User::factory()->create();
    }

    private function variant(int $stock): ProductVariant
    {
        $product = Product::factory()->create();

        return ProductVariant::factory()->for($product)->create([
            'price' => 50000,
            'stock' => $stock,
            'sku' => 'SKU-'.fake()->unique()->numberBetween(100000, 999999),
        ]);
    }

    public function test_cart_store_requires_variant_and_quantity(): void
    {
        $this->actingAs($this->user)
            ->from(route('cart.index'))
            ->post(route('cart.store'), [])
            ->assertSessionHasErrors(['variant_id', 'quantity']);
    }

    public function test_cart_store_adds_item_to_session(): void
    {
        $variant = $this->variant(5);

        $this->actingAs($this->user)
            ->post(route('cart.store'), [
                'variant_id' => $variant->id,
                'quantity' => 2,
            ])
            ->assertSessionHas('toast_success');

        $this->assertSame(2, session('cart.'.$variant->id.'.quantity'));
    }

    public function test_cart_update_requires_quantity(): void
    {
        $variant = $this->variant(5);

        $this->actingAs($this->user)
            ->from(route('cart.index'))
            ->patch(route('cart.update', $variant->id), [])
            ->assertSessionHasErrors(['quantity']);
    }

    public function test_fcm_token_requires_token_and_stores_it_per_user(): void
    {
        $this->actingAs($this->user)
            ->postJson('/api/fcm-token', [])
            ->assertUnprocessable()
            ->assertJsonValidationErrors(['token']);

        $this->actingAs($this->user)
            ->postJson('/api/fcm-token', ['token' => 'device-token-123'])
            ->assertOk();

        $this->assertDatabaseHas('fcm_tokens', [
            'user_id' => $this->user->id,
            'token' => 'device-token-123',
        ]);
    }

    public function test_cancel_order_validates_reason_and_restores_stock(): void
    {
        $variant = $this->variant(4);
        $address = UserAddress::factory()->for($this->user)->create();

        $order = app(OrderService::class)->createOrder($this->user, [
            'shipping_address_id' => $address->id,
            'shipping_cost' => 10000,
            'shipping_courier' => 'jne',
            'payment_method' => 'cod',
            'notes' => null,
            'items' => [['variant_id' => $variant->id, 'quantity' => 2]],
        ]);
        $this->assertSame(2, $variant->fresh()->stock);

        $this->actingAs($this->user)
            ->from(route('orders.index'))
            ->post(route('orders.cancel', $order->id), ['reason' => 'x'])
            ->assertSessionHasErrors(['reason']);

        $this->assertSame(OrderStatus::Pending, $order->fresh()->order_status);

        $this->actingAs($this->user)
            ->post(route('orders.cancel', $order->id), ['reason' => 'berubah pikiran'])
            ->assertSessionHas('toast_success');

        $fresh = $order->fresh();
        $this->assertSame(OrderStatus::Cancelled, $fresh->order_status);
        $this->assertSame(4, $variant->fresh()->stock);
        $this->assertDatabaseHas('order_cancellations', [
            'order_id' => $order->id,
            'status' => 'approved',
        ]);
    }
}
