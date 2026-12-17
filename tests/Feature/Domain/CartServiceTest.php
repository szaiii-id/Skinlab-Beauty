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

    public function test_get_cart_returns_fresh_product_data(): void
    {
        $variant = $this->variant(10);
        Session::put('cart', [$variant->id => ['quantity' => 2]]);

        $cart = app(CartService::class)->getCart();

        $this->assertArrayHasKey($variant->id, $cart);
        $item = $cart[$variant->id];
        $this->assertSame($variant->product_id, $item['product_id']);
        $this->assertSame($variant->product->name, $item['name']);
        $this->assertSame($variant->volume, $item['volume']);
        $this->assertEquals(50000, $item['price']);
        $this->assertSame(10, $item['stock']);
        $this->assertSame(2, $item['quantity']);
        $this->assertSame($variant->product->brand->name, $item['brand_name']);
        $this->assertSame($variant->product->category->name, $item['category_name']);
    }

    public function test_get_cart_empty_session_returns_empty_array(): void
    {
        $this->assertSame([], app(CartService::class)->getCart());
    }

    public function test_get_cart_prunes_variants_deleted_from_db_and_rewrites_session(): void
    {
        $variant = $this->variant(5);
        $deletedId = 999998;
        Session::put('cart', [
            $variant->id => ['quantity' => 1],
            $deletedId => ['quantity' => 3],
        ]);

        $cart = app(CartService::class)->getCart();

        $this->assertArrayHasKey($variant->id, $cart);
        $this->assertArrayNotHasKey($deletedId, $cart);
        // Session is rewritten without the ghost item.
        $this->assertArrayNotHasKey($deletedId, Session::get('cart', []));
    }

    public function test_get_cart_clamps_quantity_to_current_stock_and_rewrites_session(): void
    {
        $variant = $this->variant(4);
        Session::put('cart', [$variant->id => ['quantity' => 9]]);

        $cart = app(CartService::class)->getCart();

        $this->assertSame(4, $cart[$variant->id]['quantity']);
        $this->assertSame(4, Session::get('cart.'.$variant->id.'.quantity'));
    }

    public function test_get_cart_keeps_out_of_stock_item_listed_with_fresh_stock(): void
    {
        $variant = $this->variant(0);
        Session::put('cart', [$variant->id => ['quantity' => 2]]);

        $cart = app(CartService::class)->getCart();

        // Contract: the item stays listed with fresh stock (0); the cart
        // UI disables purchase for stock <= 0 and checkout revalidates.
        $this->assertArrayHasKey($variant->id, $cart);
        $this->assertSame(0, $cart[$variant->id]['stock']);
    }

    public function test_get_cart_reflects_price_changes_from_db(): void
    {
        $variant = $this->variant(10);
        Session::put('cart', [$variant->id => ['quantity' => 1]]);

        $variant->update(['price' => 75000]);

        $cart = app(CartService::class)->getCart();

        $this->assertEquals(75000, $cart[$variant->id]['price']);
    }

    public function test_get_cart_defaults_missing_session_quantity_to_one(): void
    {
        $variant = $this->variant(10);
        Session::put('cart', [$variant->id => []]);

        $cart = app(CartService::class)->getCart();

        $this->assertSame(1, $cart[$variant->id]['quantity']);
    }

    public function test_update_quantity_changes_session_quantity(): void
    {
        $variant = $this->variant(10);
        Session::put('cart', [$variant->id => ['quantity' => 1]]);

        app(CartService::class)->updateQuantity($variant->id, 4);

        $this->assertSame(4, Session::get('cart.'.$variant->id.'.quantity'));
    }

    public function test_update_quantity_above_stock_is_rejected_and_keeps_old_value(): void
    {
        $variant = $this->variant(3);
        Session::put('cart', [$variant->id => ['quantity' => 2]]);

        try {
            app(CartService::class)->updateQuantity($variant->id, 5);
            $this->fail('Expected ValidationException.');
        } catch (ValidationException $e) {
            $this->assertArrayHasKey('quantity', $e->errors());
        }

        $this->assertSame(2, Session::get('cart.'.$variant->id.'.quantity'));
    }

    public function test_update_quantity_for_item_not_in_cart_is_a_no_op(): void
    {
        $variant = $this->variant(10);

        app(CartService::class)->updateQuantity($variant->id, 3);

        $this->assertNull(Session::get('cart'));
    }

    public function test_remove_from_cart_removes_only_that_item(): void
    {
        $first = $this->variant(10);
        $second = $this->variant(10);
        Session::put('cart', [
            $first->id => ['quantity' => 1],
            $second->id => ['quantity' => 2],
        ]);

        app(CartService::class)->removeFromCart($first->id);

        $this->assertNull(Session::get('cart.'.$first->id));
        $this->assertSame(2, Session::get('cart.'.$second->id.'.quantity'));
    }

    public function test_remove_missing_item_is_a_no_op(): void
    {
        $variant = $this->variant(10);
        Session::put('cart', [$variant->id => ['quantity' => 1]]);

        app(CartService::class)->removeFromCart(999998);

        $this->assertSame(1, Session::get('cart.'.$variant->id.'.quantity'));
    }
}
