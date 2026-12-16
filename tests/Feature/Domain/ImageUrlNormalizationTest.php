<?php

namespace Tests\Feature\Domain;

use App\Models\Product;
use App\Models\ProductVariant;
use App\Models\PromoBanner;
use Tests\TestCase;

/**
 * Stored image paths must never leak a hardcoded host into markup.
 * Recovered catalog rows contain absolute URLs captured on a dev
 * machine (http://127.0.0.1:8000/storage/...); accessors must return
 * a host-agnostic path for our own host while leaving external CDN
 * URLs untouched. No database needed: accessors are pure transforms.
 */
class ImageUrlNormalizationTest extends TestCase
{
    protected function setUp(): void
    {
        parent::setUp();

        config(['app.url' => 'https://skinlab.example.test']);
    }

    public function test_product_thumbnail_strips_own_and_dev_hosts(): void
    {
        $cases = [
            'http://127.0.0.1:8000/storage/products/azarine.webp' => '/storage/products/azarine.webp',
            'http://localhost:8000/storage/products/azarine.webp' => '/storage/products/azarine.webp',
            'https://skinlab.example.test/storage/products/azarine.webp' => '/storage/products/azarine.webp',
            '/storage/products/azarine.webp' => '/storage/products/azarine.webp',
        ];

        foreach ($cases as $stored => $expected) {
            $product = new Product(['thumbnail' => $stored]);
            $this->assertSame($expected, $product->thumbnail, "stored: {$stored}");
        }
    }

    public function test_product_thumbnail_keeps_relative_and_external_values(): void
    {
        $relative = new Product(['thumbnail' => 'products/azarine.webp']);
        $this->assertStringEndsWith('/storage/products/azarine.webp', $relative->thumbnail);

        $external = new Product(['thumbnail' => 'https://cdn.images.example/storage/azarine.webp']);
        $this->assertSame('https://cdn.images.example/storage/azarine.webp', $external->thumbnail);

        $missing = new Product(['thumbnail' => null]);
        $this->assertNull($missing->thumbnail);
    }

    public function test_variant_image_url_uses_same_normalization(): void
    {
        $variant = new ProductVariant([
            'image_url' => 'http://127.0.0.1:8000/storage/products/variant.webp',
        ]);

        $this->assertSame('/storage/products/variant.webp', $variant->image_url);
        $this->assertSame('/storage/products/variant.webp', $variant->image);
    }

    public function test_promo_banner_image_uses_same_normalization(): void
    {
        $banner = new PromoBanner([
            'image_url' => 'https://skinlab.example.test/storage/banners/promo.webp',
        ]);

        $this->assertSame('/storage/banners/promo.webp', $banner->image);
    }
}
