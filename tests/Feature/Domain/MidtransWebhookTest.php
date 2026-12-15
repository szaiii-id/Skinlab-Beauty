<?php

namespace Tests\Feature\Domain;

use App\Models\Product;
use App\Models\ProductVariant;
use App\Models\User;
use App\Models\UserAddress;
use App\Services\Orders\OrderService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

/**
 * HTTP-level tests for POST /api/midtrans-callback.
 *
 * The controller verifies the Midtrans signature manually:
 * sha512(order_id . status_code . gross_amount . server_key).
 * These tests sign payloads exactly like Midtrans does, so a
 * broken verification (or a missing one) fails here.
 */
class MidtransWebhookTest extends TestCase
{
    use RefreshDatabase;

    private const SERVER_KEY = 'test-server-key-for-webhook';

    private User $user;

    private UserAddress $address;

    protected function setUp(): void
    {
        parent::setUp();

        config(['midtrans.server_key' => self::SERVER_KEY]);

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

    private function unpaidOrder(ProductVariant $variant, int $quantity = 2)
    {
        return app(OrderService::class)->createOrder($this->user, [
            'shipping_address_id' => $this->address->id,
            'shipping_cost' => 10000,
            'shipping_courier' => 'jne',
            // 'cod' keeps createOrder away from the real Snap API;
            // the webhook is exercised over HTTP separately below.
            'payment_method' => 'cod',
            'notes' => null,
            'items' => [['variant_id' => $variant->id, 'quantity' => $quantity]],
        ]);
    }

    /**
     * Build a webhook payload signed the way Midtrans signs it.
     */
    private function signedPayload(string $orderId, string $grossAmount, array $overrides = [], ?string $serverKey = null): array
    {
        $payload = array_merge([
            'order_id' => $orderId,
            'status_code' => '200',
            'gross_amount' => $grossAmount,
            'transaction_status' => 'settlement',
            'payment_type' => 'bank_transfer',
            'transaction_id' => 'txn-'.$orderId,
        ], $overrides);

        $payload['signature_key'] = hash(
            'sha512',
            $payload['order_id'].$payload['status_code'].$payload['gross_amount'].($serverKey ?? self::SERVER_KEY)
        );

        return $payload;
    }

    private function grossAmountFor($order): string
    {
        return number_format((float) $order->fresh()->total_amount, 2, '.', '');
    }

    public function test_valid_settlement_signature_marks_order_paid_once(): void
    {
        $variant = $this->variant(125000, 5);
        $order = $this->unpaidOrder($variant);
        $payload = $this->signedPayload($order->order_number, $this->grossAmountFor($order));

        $this->postJson('/api/midtrans-callback', $payload)->assertOk();
        $this->assertSame('paid', $order->fresh()->payment_status);
        $pointsAfterFirst = (int) $this->user->fresh()->current_points;
        $this->assertGreaterThan(0, $pointsAfterFirst);

        // Duplicate delivery (Midtrans retries) must not double-grant.
        $this->postJson('/api/midtrans-callback', $payload)->assertOk();
        $this->assertSame('paid', $order->fresh()->payment_status);
        $this->assertSame($pointsAfterFirst, (int) $this->user->fresh()->current_points);
    }

    public function test_invalid_signature_is_rejected_and_order_unchanged(): void
    {
        $variant = $this->variant(125000, 5);
        $order = $this->unpaidOrder($variant);

        // Signed with the wrong server key, as an attacker without
        // the real key would have to guess.
        $payload = $this->signedPayload(
            $order->order_number,
            $this->grossAmountFor($order),
            [],
            'attacker-guessed-key'
        );

        $this->postJson('/api/midtrans-callback', $payload)
            ->assertStatus(400)
            ->assertJsonPath('message', 'Invalid notification signature');

        $this->assertNotSame('paid', $order->fresh()->payment_status);
        $this->assertSame(0, (int) $this->user->fresh()->current_points);
    }

    public function test_tampered_gross_amount_breaks_signature(): void
    {
        $variant = $this->variant(125000, 5);
        $order = $this->unpaidOrder($variant);

        $payload = $this->signedPayload($order->order_number, $this->grossAmountFor($order));
        // Attacker changes the amount after signing to pay less.
        $payload['gross_amount'] = '1000.00';

        $this->postJson('/api/midtrans-callback', $payload)->assertStatus(400);

        $this->assertNotSame('paid', $order->fresh()->payment_status);
    }

    public function test_missing_signature_key_is_rejected(): void
    {
        $variant = $this->variant(125000, 5);
        $order = $this->unpaidOrder($variant);

        $payload = $this->signedPayload($order->order_number, $this->grossAmountFor($order));
        unset($payload['signature_key']);

        $this->postJson('/api/midtrans-callback', $payload)->assertStatus(400);

        $this->assertNotSame('paid', $order->fresh()->payment_status);
    }

    public function test_unknown_order_with_valid_signature_returns_404(): void
    {
        $payload = $this->signedPayload('SLB-NOT-EXISTING', '100000.00');

        $this->postJson('/api/midtrans-callback', $payload)
            ->assertStatus(404)
            ->assertJsonPath('message', 'Order not found');
    }

    public function test_expire_restores_stock_exactly_once(): void
    {
        $variant = $this->variant(60000, 10);
        $order = $this->unpaidOrder($variant, 3);
        $this->assertSame(7, $variant->fresh()->stock);

        $payload = $this->signedPayload(
            $order->order_number,
            $this->grossAmountFor($order),
            ['transaction_status' => 'expire', 'status_code' => '407']
        );

        $this->postJson('/api/midtrans-callback', $payload)->assertOk();
        $this->assertSame('failed', $order->fresh()->payment_status);
        $this->assertSame(10, $variant->fresh()->stock);

        // Duplicate expire delivery must not restore twice.
        $this->postJson('/api/midtrans-callback', $payload)->assertOk();
        $this->assertSame(10, $variant->fresh()->stock);
    }

    public function test_missing_server_key_fails_closed(): void
    {
        config(['midtrans.server_key' => null]);

        $variant = $this->variant(125000, 5);
        $order = $this->unpaidOrder($variant);
        $payload = $this->signedPayload($order->order_number, $this->grossAmountFor($order));

        $this->postJson('/api/midtrans-callback', $payload)->assertStatus(400);

        $this->assertNotSame('paid', $order->fresh()->payment_status);
    }
}
