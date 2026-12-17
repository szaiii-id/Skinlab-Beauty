<?php

namespace Database\Seeders;

use App\Models\Admin;
use App\Models\Brand;
use App\Models\Category;
use App\Models\Product;
use App\Models\ProductVariant;
use App\Models\User;
use App\Models\UserAddress;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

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

        // --- Authenticated fixtures (verified customer + default
        // address, no 2FA so login lands straight on the dashboard) ---
        $customer = User::firstOrCreate(
            ['email' => 'e2e-customer@example.test'],
            [
                'name' => 'E2E Customer',
                'password' => Hash::make('password'),
                'email_verified_at' => now(),
                'two_factor_secret' => null,
                'two_factor_recovery_codes' => null,
                'two_factor_confirmed_at' => null,
            ],
        );

        UserAddress::firstOrCreate(
            ['user_id' => $customer->id, 'is_default' => true],
            [
                'receiver_name' => 'E2E Customer',
                'phone_number' => '081234567890',
                'province_code' => '31',
                'city_code' => '3171',
                'district_code' => '3171010',
                'full_address' => 'Jl. E2E Test No. 1, Jakarta',
                'postal_code' => '12110',
                'type' => 'home',
                'is_active' => true,
            ],
        );

        // Sold-out product for the negative-path journey (stock 0).
        $soldOutProduct = Product::firstOrCreate(
            ['slug' => 'e2e-soldout-product'],
            [
                'category_id' => $category->id,
                'brand_id' => $brand->id,
                'name' => 'E2E Soldout Product',
                'description' => 'Deterministic out-of-stock product for Playwright tests.',
                'thumbnail' => null,
                'suitability_tags' => [],
            ],
        );

        ProductVariant::firstOrCreate(
            ['sku' => 'E2E-000'],
            [
                'product_id' => $soldOutProduct->id,
                'volume' => '30ml',
                'color_shade' => null,
                'price' => 99000,
                'stock' => 0,
                'image_url' => null,
            ],
        );

        Admin::firstOrCreate(
            ['email' => 'e2e-warehouse@example.test'],
            [
                'name' => 'E2E Warehouse',
                'password' => Hash::make('password'),
                'role' => 'warehouse',
                'is_active' => true,
            ],
        );

        Admin::firstOrCreate(
            ['email' => 'e2e-admin@example.test'],
            [
                'name' => 'E2E Admin',
                'password' => Hash::make('password'),
                'role' => 'super_admin',
                'is_active' => true,
            ],
        );
    }
}
