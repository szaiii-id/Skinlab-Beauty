<?php

namespace Tests\Feature\Domain;

use App\Http\Resources\ProductResource;
use App\Models\Brand;
use App\Models\Category;
use App\Models\Product;
use App\Models\ProductVariant;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\Request;
use Tests\TestCase;

/**
 * API contract: the public product payload shape must not change silently.
 */
class ProductResourceContractTest extends TestCase
{
    use RefreshDatabase;

    public function test_product_resource_exposes_the_public_contract(): void
    {
        $product = Product::factory()
            ->for(Category::factory())
            ->for(Brand::factory())
            ->create(['suitability_tags' => ['Oily Skin']]);

        ProductVariant::factory()->for($product)->create([
            'price' => 150000,
            'stock' => 4,
        ]);

        $payload = (new ProductResource($product->load(['category', 'brand', 'variants', 'reviews'])))
            ->toArray(Request::create('/'));

        $this->assertSame($product->id, $payload['id']);
        $this->assertSame($product->slug, $payload['slug']);
        $this->assertSame($product->name, $payload['name']);
        $this->assertEquals(150000, $payload['price']);
        $this->assertSame(['Oily Skin'], $payload['suitability_tags']);
        $this->assertEquals(0, $payload['rating']);
        $this->assertSame(0, $payload['review_count']);
        $this->assertArrayHasKey('brand', $payload);
        $this->assertArrayHasKey('category', $payload);
        $this->assertCount(1, $payload['variants']);
    }
}
