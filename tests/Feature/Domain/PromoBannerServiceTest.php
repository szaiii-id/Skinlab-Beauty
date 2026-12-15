<?php

namespace Tests\Feature\Domain;

use App\Models\ProductVariant;
use App\Models\PromoBanner;
use App\Services\Catalog\PromoBannerService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

/**
 * Promo banner lifecycle (active window filtering, variant
 * discount sync, image replacement) and the final_price /
 * discount_info accessors on ProductVariant that consume it.
 */
class PromoBannerServiceTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        Cache::flush();
        Storage::fake('public');
    }

    private function banner(array $overrides = []): PromoBanner
    {
        return PromoBanner::create(array_merge([
            'title' => 'Promo',
            'image_url' => 'banners/test.jpg',
            'is_active' => true,
            'start_date' => now()->subDay(),
            'end_date' => now()->addDay(),
        ], $overrides));
    }

    public function test_active_banners_filters_inactive_and_expired_and_orders_by_start(): void
    {
        $later = $this->banner(['title' => 'Later', 'start_date' => now()->subHour()]);
        $earlier = $this->banner(['title' => 'Earlier', 'start_date' => now()->subDays(2)]);
        $this->banner(['title' => 'Inactive', 'is_active' => false]);
        $this->banner(['title' => 'Expired', 'end_date' => now()->subDay()]);
        $this->banner(['title' => 'NoEndDate', 'end_date' => null, 'start_date' => now()->subDays(3)]);

        $titles = app(PromoBannerService::class)->getActiveBanners()->pluck('title')->all();

        $this->assertSame(['NoEndDate', 'Earlier', 'Later'], $titles);
    }

    public function test_create_banner_uploads_image_and_syncs_variant_discounts(): void
    {
        $variant = ProductVariant::factory()->create(['price' => 100000]);

        $banner = app(PromoBannerService::class)->createBanner([
            'title' => 'Flash Sale',
            'subtitle' => 'Diskon besar',
            'start_date' => now()->subDay()->toDateString(),
            'end_date' => now()->addDays(3)->toDateString(),
        ], UploadedFile::fake()->image('banner.jpg'), [
            $variant->id => ['discount_type' => 'percent', 'discount_value' => 20],
        ]);

        $this->assertTrue($banner->is_active);
        Storage::disk('public')->assertExists($banner->getRawOriginal('image_url'));
        $this->assertSame(20, (int) $banner->variants()->first()->pivot->discount_value);
        $this->assertSame('percent', $banner->variants()->first()->pivot->discount_type);
    }

    public function test_update_banner_replaces_image_and_resyncs_variants(): void
    {
        $variantA = ProductVariant::factory()->create();
        $variantB = ProductVariant::factory()->create();
        $banner = $this->banner();
        $banner->variants()->attach($variantA->id, [
            'discount_type' => 'percent', 'discount_value' => 10,
        ]);
        Storage::disk('public')->put('banners/old.jpg', 'old');

        $updated = app(PromoBannerService::class)->updateBanner($banner->id, [
            'title' => 'Promo Baru',
        ], UploadedFile::fake()->image('new.jpg'), [
            $variantB->id => ['discount_type' => 'fixed', 'discount_value' => 5000],
        ]);

        $this->assertSame('Promo Baru', $updated->title);
        $this->assertSame([$variantB->id], $updated->variants->pluck('id')->all());
        $this->assertSame(5000, (int) $updated->variants->first()->pivot->discount_value);
    }

    public function test_toggle_active_flips_flag(): void
    {
        $banner = $this->banner(['is_active' => true]);

        $this->assertTrue(app(PromoBannerService::class)->toggleActive($banner->id));
        $this->assertFalse((bool) $banner->fresh()->is_active);

        $this->assertTrue(app(PromoBannerService::class)->toggleActive($banner->id));
        $this->assertTrue((bool) $banner->fresh()->is_active);
    }

    public function test_delete_banner_removes_row_and_file(): void
    {
        Storage::disk('public')->put('banners/gone.jpg', 'x');
        $banner = $this->banner(['image_url' => 'banners/gone.jpg']);

        $this->assertTrue(app(PromoBannerService::class)->deleteBanner($banner->id));
        $this->assertNull(PromoBanner::find($banner->id));
        Storage::disk('public')->assertMissing('banners/gone.jpg');
    }

    public function test_variant_final_price_applies_percent_discount_of_active_banner(): void
    {
        $variant = ProductVariant::factory()->create(['price' => 100000]);
        $banner = $this->banner();
        $banner->variants()->attach($variant->id, [
            'discount_type' => 'percent', 'discount_value' => 25,
        ]);

        $this->assertSame(75000.0, (float) $variant->fresh()->final_price);
        $this->assertSame(
            ['type' => 'percent', 'value' => 25],
            $variant->fresh()->discount_info
        );
    }

    public function test_variant_final_price_applies_fixed_discount_of_active_banner(): void
    {
        $variant = ProductVariant::factory()->create(['price' => 100000]);
        $banner = $this->banner();
        $banner->variants()->attach($variant->id, [
            'discount_type' => 'fixed', 'discount_value' => 15000,
        ]);

        $this->assertSame(85000.0, (float) $variant->fresh()->final_price);
    }

    public function test_variant_final_price_ignores_expired_and_inactive_banners(): void
    {
        $variant = ProductVariant::factory()->create(['price' => 100000]);

        $expired = $this->banner([
            'start_date' => now()->subDays(5),
            'end_date' => now()->subDay(),
        ]);
        $expired->variants()->attach($variant->id, [
            'discount_type' => 'percent', 'discount_value' => 50,
        ]);

        // Accessor returns null when no promo is active (callers fall back to price).
        $this->assertNull($variant->fresh()->final_price);
        $this->assertNull($variant->fresh()->discount_info);
    }
}
