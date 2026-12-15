<?php

namespace Tests\Feature\Domain;

use App\Models\Product;
use App\Models\ProductVariant;
use App\Models\User;
use App\Models\UserAddress;
use App\Services\Catalog\ProductService;
use App\Services\Orders\OrderService;
use Illuminate\Foundation\Testing\DatabaseMigrations;
use Tests\TestCase;

/**
 * Regression coverage for stale product stock on the storefront.
 *
 * Product detail/list pages are cached for an hour (ProductService::
 * CACHE_TTL). Stock changes made by order flows go through
 * increment()/decrement(), which fire Eloquent's `updated` event but
 * NOT `saved` — so VariantObserver must invalidate on `updated` too,
 * otherwise shoppers keep seeing the pre-order stock (and wrong
 * sold-out labels) until the TTL expires.
 *
 * DatabaseMigrations (instead of RefreshDatabase) is deliberate:
 * RefreshDatabase wraps each test in a transaction, which would defer
 * the observers' afterCommit cache flush until a commit that never
 * happens inside the test.
 */
class ProductStockCacheInvalidationTest extends TestCase
{
    use DatabaseMigrations;

    private User $user;

    private UserAddress $address;

    protected function setUp(): void
    {
        parent::setUp();

        $this->user = User::factory()->create(['current_points' => 0]);
        $this->address = UserAddress::factory()->for($this->user)->create();
    }

    private function variant(int $stock): ProductVariant
    {
        $product = Product::factory()->create();

        return ProductVariant::factory()->for($product)->create([
            'price' => 100000,
            'stock' => $stock,
            'sku' => 'SKU-'.fake()->unique()->numberBetween(100000, 999999),
        ]);
    }

    private function cachedStock(ProductVariant $variant): int
    {
        $product = app(ProductService::class)->getProductById($variant->product_id);

        return (int) $product->variants->firstWhere('id', $variant->id)->stock;
    }

    public function test_model_decrement_invalidates_cached_product_detail(): void
    {
        $variant = $this->variant(10);

        // Warm the cache the way a storefront visit does.
        $this->assertSame(10, $this->cachedStock($variant));

        $variant->decrement('stock', 3);

        $this->assertSame(7, $variant->fresh()->stock);
        $this->assertSame(7, $this->cachedStock($variant));
    }

    public function test_order_deduction_and_payment_failure_restore_invalidate_cache(): void
    {
        $variant = $this->variant(10);

        $this->assertSame(10, $this->cachedStock($variant));

        $order = app(OrderService::class)->createOrder($this->user, [
            'shipping_address_id' => $this->address->id,
            'shipping_cost' => 10000,
            'shipping_courier' => 'jne',
            'payment_method' => 'cod',
            'notes' => null,
            'items' => [['variant_id' => $variant->id, 'quantity' => 3]],
        ]);

        // Order creation deducts stock via decrement(): the cached
        // storefront detail must reflect the new stock immediately.
        $this->assertSame(7, $this->cachedStock($variant));

        // Payment failure restores stock via increment(): same rule.
        app(OrderService::class)->processPaymentFailure($order);

        $this->assertSame(10, $this->cachedStock($variant));
    }
}
