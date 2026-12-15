<?php

namespace Database\Seeders;

use App\Models\Brand;
use App\Models\Category;
use App\Models\Product;
use App\Models\ProductVariant;
use Illuminate\Database\Seeder;

/**
 * Minimal disposable catalog for the E2E smoke tests.
 *
 * The home-page spec expects at least one product link; on a freshly
 * migrated database (CI) there is none. This seeder creates exactly one
 * deterministic category/brand/product/variant and is safe to re-run.
 * Never point it at a production database.
 */
class E2ETestSeeder extends Seeder
{
    public function run(): void
    {
        $category = Category::firstOrCreate(
            ['slug' => 'e2e-skincare'],
            ['name' => 'E2E Skincare'],
        );

        $brand = Brand::firstOrCreate(
            ['slug' => 'e2e-brand'],
            ['name' => 'E2E Brand'],
        );

        $product = Product::firstOrCreate(
            ['slug' => 'e2e-product'],
            [
                'category_id' => $category->id,
                'brand_id' => $brand->id,
                'name' => 'E2E Test Product',
                'description' => 'Deterministic product for Playwright smoke tests.',
                'thumbnail' => null,
                'suitability_tags' => [],
            ],
        );

        ProductVariant::firstOrCreate(
            ['sku' => 'E2E-001'],
            [
                'product_id' => $product->id,
                'volume' => '30ml',
                'color_shade' => null,
                'price' => 150000,
                'stock' => 5,
                'image_url' => null,
            ],
        );
    }
}
