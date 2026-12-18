<?php

declare(strict_types=1);

namespace App\Http\Controllers;

use App\Http\Resources\ProductResource;
use App\Models\Brand;
use App\Models\Category;
use App\Models\Product;
use App\Models\ProductVariant;
use App\Models\PromoBanner;
use App\Services\Catalog\BrandService;
use App\Services\Catalog\CategoryService;
use App\Services\Catalog\ProductService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Str;
use Inertia\Inertia;
use Inertia\Response;

class ProductPageController extends Controller
{
    protected ProductService $productService;

    public function __construct(ProductService $productService)
    {
        $this->productService = $productService;
    }

    public function index(): Response
    {
        $products = $this->productService->getAllProducts();

        return Inertia::render('Catalog/Index', [
            'products' => ProductResource::collection($products),
            'filterTitle' => null,
            'seo' => $this->catalogSeo(
                'Katalog Produk',
                'Jelajahi katalog skincare SkinLab Beauty: produk perawatan wajah terkurasi dari berbagai brand dengan harga promo dan pengiriman ke seluruh Indonesia.',
                url('/catalog'),
            ),
        ]);
    }

    public function show(string $slug, string $id, Request $request): Response|RedirectResponse
    {
        $productId = (int) $id;
        $product = $this->productService->getProductById($productId);

        if (! $product) {
            abort(404);
        }

        if ($product->slug !== $slug) {
            return to_route('products.show', [
                'slug' => $product->slug,
                'id' => $product->id,
            ]);
        }

        $wishlistItems = $request->session()->get('wishlist', []);

        return Inertia::render('Catalog/Show', [
            'product' => new ProductResource($product),
            'wishlistItems' => array_keys($wishlistItems),
            'seo' => $this->productSeo($product),
        ]);
    }

    public function showByCategory(string $slug, CategoryService $categoryService): Response
    {
        $category = $categoryService->findBySlug($slug);
        if (! $category) {
            abort(404);
        }
        $products = $this->productService->getProductsByCategoryId($category->id);

        return Inertia::render('Catalog/Index', [
            'products' => ProductResource::collection($products),
            'filterTitle' => $category->name,
            'seo' => $this->catalogSeo(
                $category->name,
                "Belanja produk {$category->name} terkurasi di SkinLab Beauty dengan promo dan pengiriman ke seluruh Indonesia.",
                url('/categories/'.$category->slug),
            ),
        ]);
    }

    public function showByBrand(string $slug, BrandService $brandService): Response
    {
        $brand = $brandService->findBySlug($slug);
        if (! $brand) {
            abort(404);
        }
        $products = $this->productService->getProductsByBrandId($brand->id);

        return Inertia::render('Catalog/Index', [
            'products' => ProductResource::collection($products),
            'filterTitle' => $brand->name,
            'seo' => $this->catalogSeo(
                $brand->name,
                "Belanja produk {$brand->name} original di SkinLab Beauty dengan promo dan pengiriman ke seluruh Indonesia.",
                url('/brands/'.$brand->slug),
            ),
        ]);
    }

    public function search(Request $request): Response
    {
        try {
            $rawQuery = $request->input('q');
            $query = is_string($rawQuery) ? $rawQuery : '';

            $products = $this->productService->searchProducts($query);

            return Inertia::render('Catalog/Index', [
                'products' => ProductResource::collection($products),
                'filterTitle' => 'Search results for "'.$query.'"',
                'seo' => $this->catalogSeo(
                    'Hasil pencarian "'.$query.'"',
                    'Hasil pencarian produk skincare di SkinLab Beauty.',
                    url('/catalog'),
                ),
            ]);
        } catch (\Exception $e) {
            Log::error('Search error: '.$e->getMessage());

            return Inertia::render('Catalog/Index', [
                'products' => ProductResource::collection([]),
                'filterTitle' => 'Search results for "'.$request->input('q').'"',
            ]);
        }
    }

    public function promo($id)
    {
        // 1. Eager Load Lengkap (Logic ini SUDAH TERBUKTI BERHASIL di debug tadi)
        $banner = PromoBanner::with([
            'variants.product.category',
            'variants.product.brand',
            'variants.product.variants.promoBanners', // Vital untuk harga diskon
            'variants.product.reviews.user',
        ])
            ->where('id', $id)
            ->where('is_active', true)
            ->firstOrFail();

        // 2. Ambil Produk Induk
        $products = $banner->variants
            ->map(fn ($v) => $v->product)
            ->filter() // Hapus null
            ->unique('id')
            ->values(); // Reset index array

        // 3. KEMBALIKAN KE INERTIA (Hapus Debug JSON)
        return Inertia::render('Catalog/Index', [
            'products' => ProductResource::collection($products),
            'filterTitle' => $banner->title,
            'bannerImage' => null,
            'seo' => $this->catalogSeo(
                $banner->title,
                $banner->title.' — belanja produk promo pilihan di SkinLab Beauty.',
                url('/promo/'.$banner->id),
            ),
        ]);
    }

    private function catalogSeo(string $title, string $description, string $canonical): array
    {
        return [
            'title' => $title.' — SkinLab Beauty',
            'description' => $description,
            'canonical' => $canonical,
            'type' => 'website',
        ];
    }

    private function productSeo(Product $product): array
    {
        $canonical = url('/products/'.$product->slug.'/'.$product->id);
        $description = Str::limit(trim(strip_tags((string) $product->description)), 160);
        if ($description === '') {
            $description = $product->name.' original di SkinLab Beauty. Belanja sekarang dengan promo dan pengiriman ke seluruh Indonesia.';
        }

        $image = $product->thumbnail
            ? (str_starts_with($product->thumbnail, '/') ? url($product->thumbnail) : $product->thumbnail)
            : null;

        $variants = $product->variants->filter(
            fn ($v) => $v instanceof ProductVariant,
        );
        $variantPrices = $variants->map(fn (ProductVariant $v) => (int) ($v->final_price ?? $v->price));
        $minPrice = $variantPrices->min();
        $inStock = $variants->contains(fn (ProductVariant $v) => (int) $v->stock > 0);

        $offer = [
            '@type' => 'Offer',
            'url' => $canonical,
            'priceCurrency' => 'IDR',
            'availability' => $inStock ? 'https://schema.org/InStock' : 'https://schema.org/OutOfStock',
            'itemCondition' => 'https://schema.org/NewCondition',
        ];
        if ($minPrice !== null) {
            $offer['price'] = (string) $minPrice;
        }

        $productLd = array_filter([
            '@context' => 'https://schema.org',
            '@type' => 'Product',
            'name' => $product->name,
            'description' => $description,
            'image' => $image ? [$image] : null,
            'brand' => $product->brand instanceof Brand ? ['@type' => 'Brand', 'name' => $product->brand->name] : null,
            'offers' => $offer,
        ], fn ($value) => $value !== null);

        $reviewCount = (int) $product->review_count;
        if ($reviewCount > 0) {
            $productLd['aggregateRating'] = [
                '@type' => 'AggregateRating',
                'ratingValue' => (string) $product->rating,
                'reviewCount' => (string) $reviewCount,
            ];
        }

        $breadcrumbItems = [
            ['@type' => 'ListItem', 'position' => 1, 'name' => 'Beranda', 'item' => url('/')],
            ['@type' => 'ListItem', 'position' => 2, 'name' => 'Katalog', 'item' => url('/catalog')],
        ];
        if ($product->category instanceof Category) {
            $breadcrumbItems[] = [
                '@type' => 'ListItem',
                'position' => count($breadcrumbItems) + 1,
                'name' => $product->category->name,
                'item' => url('/categories/'.$product->category->slug),
            ];
        }
        $breadcrumbItems[] = [
            '@type' => 'ListItem',
            'position' => count($breadcrumbItems) + 1,
            'name' => $product->name,
            'item' => $canonical,
        ];

        return [
            'title' => $product->name.' — SkinLab Beauty',
            'description' => $description,
            'canonical' => $canonical,
            'type' => 'product',
            'image' => $image,
            'jsonLd' => [
                $productLd,
                ['@context' => 'https://schema.org', '@type' => 'BreadcrumbList', 'itemListElement' => $breadcrumbItems],
            ],
        ];
    }
}
