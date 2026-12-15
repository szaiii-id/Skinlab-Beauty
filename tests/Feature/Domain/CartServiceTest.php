<?php

namespace Tests\Feature\Domain;

use App\Models\Product;
use App\Models\ProductVariant;
use App\Services\CartService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Session;
use Illuminate\Validation\ValidationException;
use Tests\TestCase;

class CartServiceTest extends TestCase
{
    use RefreshDatabase;

    private function variant(int $stock): ProductVariant
    {
        $product = Product::factory()->create();

        return ProductVariant::factory()->for($product)->create([
            'price' => 50000,
            'stock' => $stock,
            'sku' => 'SKU-'.fake()->unique()->numberBetween(100000, 999999),
        ]);
    }

    public function test_add_to_cart_stores_quantity_in_session(): void
    {
        $variant = $this->variant(5);

        app(CartService::class)->addToCart($variant->id, 2);
        app(CartService::class)->addToCart($variant->id, 1);

        $this->assertSame(3, Session::get('cart.'.$variant->id.'.quantity'));
    }

    public function test_add_to_cart_rejects_quantity_above_stock(): void
    {
        $variant = $this->variant(2);

        try {
            app(CartService::class)->addToCart($variant->id, 3);
            $this->fail('Expected ValidationException.');
        } catch (ValidationException $e) {
            $this->assertArrayHasKey('quantity', $e->errors());
        }

        $this->assertNull(Session::get('cart'));
    }

    public function test_add_to_cart_rejects_cumulative_quantity_above_stock(): void
    {
        $variant = $this->variant(3);

        app(CartService::class)->addToCart($variant->id, 2);

        try {
            app(CartService::class)->addToCart($variant->id, 2);
            $this->fail('Expected ValidationException.');
        } catch (ValidationException $e) {
            $this->assertArrayHasKey('quantity', $e->errors());
        }

        // Cart keeps the previously accepted quantity only.
        $this->assertSame(2, Session::get('cart.'.$variant->id.'.quantity'));
    }

    public function test_add_unknown_variant_is_rejected(): void
    {
        $this->expectException(ValidationException::class);

        app(CartService::class)->addToCart(999999, 1);
    }
}
