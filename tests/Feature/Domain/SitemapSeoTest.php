<?php

namespace Tests\Feature\Domain;

use App\Models\Brand;
use App\Models\Category;
use App\Models\Product;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class SitemapSeoTest extends TestCase
{
    use RefreshDatabase;

    public function test_sitemap_lists_static_category_brand_and_product_urls_with_images(): void
    {
        $category = Category::factory()->create(['slug' => 'skincare']);
        $brand = Brand::factory()->create(['slug' => 'azarine']);
        $product = Product::factory()->create([
            'slug' => 'azarine-serum',
            'thumbnail' => 'products/azarine-serum.webp',
            'category_id' => $category->id,
            'brand_id' => $brand->id,
        ]);

        $response = $this->get('/sitemap.xml');

        $response->assertOk();
        $this->assertStringContainsString('xml', (string) $response->headers->get('Content-Type'));
        $response->assertSee(url('/'), false);
        $response->assertSee(url('/categories/skincare'), false);
        $response->assertSee(url('/brands/azarine'), false);
        $response->assertSee(url("/products/azarine-serum/{$product->id}"), false);
        $response->assertSee('<image:image>', false);
        $this->assertStringEndsWith('/storage/products/azarine-serum.webp', $product->fresh()->thumbnail);
    }

    public function test_server_rendered_head_has_default_seo_meta(): void
    {
        $this->get('/')
            ->assertOk()
            ->assertSee('property="og:title"', false)
            ->assertSee('property="og:description"', false)
            ->assertSee('name="twitter:card"', false)
            ->assertSee('application/ld+json', false);
    }

    public function test_robots_txt_blocks_private_areas_and_points_to_sitemap(): void
    {
        $response = $this->get('/robots.txt');

        $response->assertOk();
        $response->assertSee('Disallow: /skinlab-center/', false);
        $response->assertSee('Disallow: /checkout', false);
        $response->assertSee('Sitemap: '.url('/sitemap.xml'), false);
    }

    public function test_private_pages_are_noindexed(): void
    {
        $this->get('/login')
            ->assertOk()
            ->assertSee('name="robots" content="noindex', false);
    }
}
