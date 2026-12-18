<?php

declare(strict_types=1);

namespace Tests\Feature\Performance;

use App\Http\Resources\ProductResource;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Product;
use App\Models\ProductVariant;
use App\Models\PromoBanner;
use App\Models\Review;
use App\Models\User;
use App\Repositories\Catalog\ProductRepository;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Tests\TestCase;

class QueryBudgetTest extends TestCase
{
    use RefreshDatabase;

    public function test_product_listing_resource_does_not_query_reviews_per_product(): void
    {
        $products = Product::factory()->count(5)->create();
        $variants = [];

        foreach ($products as $index => $product) {
            $variants[] = ProductVariant::factory()->for($product)->create([
                'sku' => 'QB-'.$index,
                'price' => 100000,
            ]);

            Review::factory()->for($product)->create(['rating' => 5]);
            Review::factory()->for($product)->create(['rating' => 4]);
        }

        $banner = PromoBanner::create([
            'title' => 'Query Budget Promo',
            'image_url' => 'banners/query-budget.webp',
            'is_active' => true,
            'start_date' => now()->subDay(),
            'end_date' => now()->addDay(),
        ]);

        $banner->variants()->attach(
            collect($variants)->pluck('id')->all(),
            ['discount_type' => 'percent', 'discount_value' => 10],
        );

        $paginator = app(ProductRepository::class)->getAllProductsWithVariants();

        DB::flushQueryLog();
        DB::enableQueryLog();
        $payload = json_decode(
            json_encode(
                ProductResource::collection($paginator->getCollection()->take(3)),
                JSON_THROW_ON_ERROR
            ),
            true,
            512,
            JSON_THROW_ON_ERROR
        );
        $queries = DB::getQueryLog();
        DB::disableQueryLog();

        $this->assertNotEmpty($payload);
        $this->assertCount(0, $queries, 'Resolving product cards must not run per-product queries.');

        foreach ($payload as $card) {
            $this->assertSame(2, $card['review_count']);
            $this->assertEqualsWithDelta(4.5, $card['rating'], 0.01);
            $this->assertNotEmpty($card['variants']);
            $this->assertSame('percent', $card['variants'][0]['discount_info']['type']);
            $this->assertEqualsWithDelta(90000, (float) $card['variants'][0]['final_price'], 0.01);
        }
    }

    public function test_product_rating_accessors_reuse_loaded_stats(): void
    {
        $product = Product::factory()->create();
        Review::factory()->for($product)->create(['rating' => 5]);
        Review::factory()->for($product)->create(['rating' => 3]);

        $product = Product::withCount('reviews')
            ->withAvg('reviews', 'rating')
            ->findOrFail($product->id);

        DB::flushQueryLog();
        DB::enableQueryLog();
        $rating = $product->rating;
        $count = $product->review_count;
        $queries = DB::getQueryLog();
        DB::disableQueryLog();

        $this->assertEqualsWithDelta(4.0, $rating, 0.01);
        $this->assertSame(2, $count);
        $this->assertCount(0, $queries);
    }

    public function test_order_list_checks_reviews_once_regardless_of_item_count(): void
    {
        $user = User::factory()->create(['email_verified_at' => now()]);
        $order = Order::factory()->for($user)->create();

        $addItem = function (int $index) use ($order): void {
            $variant = ProductVariant::factory()
                ->for(Product::factory()->create())
                ->create(['sku' => 'QO-'.$index]);

            OrderItem::factory()
                ->for($order)
                ->for($variant, 'productVariant')
                ->create();
        };

        $reviewQueriesFor = function () use ($user): int {
            DB::flushQueryLog();
            DB::enableQueryLog();
            $response = $this->actingAs($user)->get('/orders');
            $count = collect(DB::getQueryLog())
                ->filter(fn (array $query) => (bool) preg_match('/from [`"]?reviews/i', $query['query']))
                ->count();
            DB::disableQueryLog();

            $response->assertOk();

            return $count;
        };

        $addItem(0);
        $withOneItem = $reviewQueriesFor();

        for ($i = 1; $i < 4; $i++) {
            $addItem($i);
        }

        $withFourItems = $reviewQueriesFor();

        $this->assertSame($withOneItem, $withFourItems);
        $this->assertLessThanOrEqual(2, $withFourItems);
    }

    public function test_query_indexes_exist(): void
    {
        $orderIndexes = collect(DB::select('SHOW INDEX FROM orders'))->pluck('Key_name')->unique();
        $productIndexes = collect(DB::select('SHOW INDEX FROM products'))->pluck('Key_name')->unique();
        $notificationIndexes = collect(DB::select('SHOW INDEX FROM notifications'))->pluck('Key_name')->unique();

        $this->assertContains('orders_user_id_created_at_index', $orderIndexes);
        $this->assertContains('orders_user_id_order_status_index', $orderIndexes);
        $this->assertContains('orders_order_status_created_at_index', $orderIndexes);
        $this->assertContains('products_slug_index', $productIndexes);
        $this->assertContains('notifications_notifiable_created_at_index', $notificationIndexes);
    }
}
