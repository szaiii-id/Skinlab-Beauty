<?php

namespace Tests\Feature\Domain;

use App\Models\Brand;
use App\Models\Category;
use App\Models\Product;
use App\Models\ProductVariant;
use App\Models\User;
use App\Models\UserSkinProfile;
use App\Services\Catalog\BrandService;
use App\Services\Catalog\CategoryService;
use App\Services\Catalog\ProductService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

/**
 * Catalog domain services: taxonomy CRUD + admin search,
 * product listing/search/recommendations, and product
 * create/update/delete including thumbnail & variant images.
 */
class CatalogServicesTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        Cache::flush();
        Storage::fake('public');
    }

    public function test_category_search_for_admin_filters_by_name_and_slug(): void
    {
        Category::factory()->create(['name' => 'Serum Wajah', 'slug' => 'serum-wajah']);
        Category::factory()->create(['name' => 'Pelembap', 'slug' => 'pelembap']);

        $service = app(CategoryService::class);

        $byName = $service->searchForAdmin('serum');
        $this->assertSame(1, $byName->total());
        $this->assertSame('Serum Wajah', $byName->items()[0]->name);

        $bySlug = $service->searchForAdmin('pelembap');
        $this->assertSame(1, $bySlug->total());

        $all = $service->searchForAdmin('');
        $this->assertSame(2, $all->total());
    }

    public function test_category_create_generates_slug_and_update_regenerates_on_rename(): void
    {
        $service = app(CategoryService::class);

        $created = $service->createCategory(['name' => 'Sun Screen SPF 50']);
        $this->assertSame('sun-screen-spf-50', $created->slug);

        $this->assertTrue($service->updateCategory($created->id, ['name' => 'Sunscreen Anak']));
        $this->assertSame('sunscreen-anak', $created->fresh()->slug);

        $this->assertFalse($service->updateCategory(999999, ['name' => 'Hantu']));
    }

    public function test_category_delete_and_find_by_slug(): void
    {
        $service = app(CategoryService::class);
        $category = $service->createCategory(['name' => 'Toner']);

        $this->assertSame($category->id, $service->findBySlug('toner')?->id);
        $this->assertTrue($service->deleteCategory($category->id));
        $this->assertNull($service->findBySlug('toner'));
        $this->assertFalse($service->deleteCategory(999999));
    }

    public function test_brand_search_for_admin_includes_product_count(): void
    {
        $brand = Brand::factory()->create(['name' => 'Avoskin']);
        Product::factory()->count(2)->create(['brand_id' => $brand->id]);
        Brand::factory()->create(['name' => 'Somethinc']);

        $result = app(BrandService::class)->searchForAdmin('avo');

        $this->assertSame(1, $result->total());
        $this->assertSame(2, (int) $result->items()[0]->products_count);
    }

    public function test_brand_crud_and_finders(): void
    {
        $service = app(BrandService::class);

        $created = $service->createBrand(['name' => 'Some By Mi']);
        $this->assertNotEmpty($created->slug);
        $this->assertSame($created->id, $service->findById($created->id)?->id);
        $this->assertSame($created->id, $service->findBySlug($created->slug)?->id);

        $this->assertTrue($service->updateBrand($created->id, ['name' => 'Some By Mi Update']));
        $this->assertTrue($service->deleteBrand($created->id));
        $this->assertFalse($service->deleteBrand(999999));
        $this->assertFalse($service->updateBrand(999999, ['name' => 'X']));
    }

    public function test_product_new_releases_are_latest_first_and_best_sellers_oldest_first(): void
    {
        $brand = Brand::factory()->create();
        $category = Category::factory()->create();

        $old = Product::factory()->create([
            'brand_id' => $brand->id, 'category_id' => $category->id, 'created_at' => now()->subDays(10),
        ]);
        $new = Product::factory()->create([
            'brand_id' => $brand->id, 'category_id' => $category->id, 'created_at' => now(),
        ]);

        $service = app(ProductService::class);

        $releases = $service->getNewReleases();
        $this->assertSame($new->id, $releases->first()->id);

        $best = $service->getBestSellers();
        $this->assertSame($old->id, $best->first()->id);
    }

    public function test_product_search_matches_name_description_brand_and_category(): void
    {
        $brand = Brand::factory()->create(['name' => 'Labore']);
        $category = Category::factory()->create(['name' => 'Toner Series']);
        Product::factory()->create([
            'name' => 'Gentle Cleanser', 'description' => 'Sabun wajah lembut',
            'brand_id' => $brand->id, 'category_id' => $category->id,
        ]);
        // Explicit brand/category: factory-generated lorem names can
        // randomly contain a search term (e.g. the lorem word "labore"),
        // which made the count assertions below order-dependent flakes
        // that Infection's randomized initial run exposed.
        $otherBrand = Brand::factory()->create(['name' => 'Zenora']);
        $otherCategory = Category::factory()->create(['name' => 'Bath Series']);
        Product::factory()->create([
            'name' => 'Body Lotion', 'description' => 'Losion tubuh',
            'brand_id' => $otherBrand->id, 'category_id' => $otherCategory->id,
        ]);

        $service = app(ProductService::class);

        $this->assertSame(1, $service->searchProducts('gentle')->total());
        $this->assertSame(1, $service->searchProducts('losion')->total());
        $this->assertSame(1, $service->searchProducts('labore')->total());
        $this->assertSame(1, $service->searchProducts('toner series')->total());
        $this->assertSame(0, $service->searchProducts('tidak-ada-produk-ini')->total());

        $instant = $service->getInstantSearchResult('gentle', 2);
        $this->assertCount(1, $instant);
    }

    public function test_product_listings_filter_by_category_and_brand(): void
    {
        $brandA = Brand::factory()->create();
        $brandB = Brand::factory()->create();
        $categoryA = Category::factory()->create();
        $categoryB = Category::factory()->create();

        Product::factory()->create(['brand_id' => $brandA->id, 'category_id' => $categoryA->id]);
        Product::factory()->create(['brand_id' => $brandB->id, 'category_id' => $categoryB->id]);

        $service = app(ProductService::class);

        $this->assertSame(1, $service->getProductsByCategoryId($categoryA->id)->total());
        $this->assertSame(1, $service->getProductsByBrandId($brandB->id)->total());
        $this->assertSame(0, $service->getProductsByCategoryId(999999)->total());
    }

    public function test_personalized_recommendations_match_skin_type_and_concerns(): void
    {
        $user = User::factory()->create();
        Product::factory()->create([
            'name' => 'For Oily', 'suitability_tags' => ['Oily Skin'],
        ]);
        Product::factory()->create([
            'name' => 'For Dry', 'suitability_tags' => ['Dry Skin'],
        ]);
        Product::factory()->create([
            'name' => 'For Acne', 'suitability_tags' => ['Acne'],
        ]);

        $service = app(ProductService::class);

        $guest = User::factory()->create();
        $empty = $service->getPersonalizedRecommendations($guest);
        $this->assertEmpty($empty['products']);
        $this->assertNull($empty['skin_type']);

        UserSkinProfile::create([
            'user_id' => $user->id,
            'skin_type' => 'Oily Skin',
            'skin_concerns' => ['Acne'],
        ]);

        $result = $service->getPersonalizedRecommendations($user);
        $names = collect($result['products'])->pluck('name')->all();
        $this->assertSame('Oily Skin', $result['skin_type']);
        $this->assertContains('For Oily', $names);
        $this->assertContains('For Acne', $names);
        $this->assertNotContains('For Dry', $names);
    }

    public function test_create_product_with_thumbnail_and_variants_generates_sku_and_slug(): void
    {
        $brand = Brand::factory()->create();
        $category = Category::factory()->create();
        $thumbnail = UploadedFile::fake()->image('cover.jpg');

        $product = app(ProductService::class)->createProduct([
            'name' => 'Serum Pagi Hari',
            'description' => 'Vitamin C serum',
            'brand_id' => $brand->id,
            'category_id' => $category->id,
            'suitability_tags' => ['Dry Skin'],
        ], $thumbnail, [
            ['volume' => '20ml', 'price' => 99000, 'stock' => 7, 'sku' => ''],
        ]);

        $this->assertStringStartsWith('serum-pagi-hari-', $product->slug);
        $this->assertNotEmpty($product->getRawOriginal('thumbnail'));
        Storage::disk('public')->assertExists($product->getRawOriginal('thumbnail'));

        $variant = $product->variants()->first();
        $this->assertNotEmpty($variant->sku);
        $this->assertSame(7, $variant->stock);
    }

    public function test_update_and_delete_product(): void
    {
        $product = Product::factory()->create(['name' => 'Produk Lama']);
        $variant = ProductVariant::factory()->for($product)->create(['sku' => 'OLD-001']);

        $service = app(ProductService::class);

        $updated = $service->updateProduct($product->id, [
            'name' => 'Produk Baru',
            'description' => 'Deskripsi baru',
            'brand_id' => $product->brand_id,
            'category_id' => $product->category_id,
        ], null, [[
            'id' => $variant->id,
            'volume' => '30ml',
            'price' => 55000,
            'stock' => 3,
            'sku' => 'OLD-001',
        ]]);

        $this->assertSame('Produk Baru', $updated->name);
        $this->assertSame(55000, (int) $variant->fresh()->price);

        $this->assertTrue($service->deleteProduct($product->id));
        $this->assertNull(Product::find($product->id));
        $this->assertFalse($service->deleteProduct(999999));
    }

    public function test_admin_search_matches_related_brand_and_category_names(): void
    {
        $brand = Brand::factory()->create(['name' => 'Rolex Skin']);
        $category = Category::factory()->create(['name' => 'Serum Series']);
        Product::factory()->create([
            'name' => 'Alpha', 'brand_id' => $brand->id, 'category_id' => $category->id,
        ]);
        Product::factory()->create(['name' => 'Beta']);

        $service = app(ProductService::class);

        $this->assertSame('Alpha', $service->searchForAdmin('rolex')->items()[0]->name);
        $this->assertSame('Alpha', $service->searchForAdmin('serum series')->items()[0]->name);
        $this->assertSame(1, $service->searchForAdmin('alpha')->total());
        $this->assertSame(2, $service->searchForAdmin('')->total());
    }
}
