<?php

namespace Tests\Feature\Domain;

use App\Models\Product;
use App\Models\ProductVariant;
use App\Models\SkincareRoutine;
use App\Models\User;
use App\Models\UserAddress;
use App\Services\Addresses\AddressService;
use App\Services\KomerceService;
use App\Services\Skin\SkincareService;
use App\Services\WishlistService;
use Illuminate\Database\Eloquent\ModelNotFoundException;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Session;
use Illuminate\Validation\ValidationException;
use Laravolt\Indonesia\Models\City;
use Laravolt\Indonesia\Models\District;
use Laravolt\Indonesia\Models\Province;
use Mockery;
use Tests\TestCase;

/**
 * Skincare routines (multiple reminder slots, timezone
 * conversion, group replace, completion toggling + daily
 * bonus idempotency), session wishlist, and address CRUD
 * invariants (single default, ownership).
 */
class RoutineWishlistAddressServicesTest extends TestCase
{
    use RefreshDatabase;

    private function routineData(array $overrides = []): array
    {
        return array_merge([
            'product_id' => null,
            'custom_product_name' => 'Serum Malam',
            'step_order' => 1,
            'note' => '2 tetes',
            'reminder_times' => ['20:00'],
            'is_reminder_active' => true,
            'repeat_frequency' => 1,
            'timezone_input' => 'Asia/Jakarta',
        ], $overrides);
    }

    public function test_create_routine_with_multiple_times_creates_row_per_slot_with_period(): void
    {
        $user = User::factory()->create();
        $product = Product::factory()->create();

        app(SkincareService::class)->createRoutine($user, $this->routineData([
            'product_id' => $product->id,
            'reminder_times' => ['08:00', '20:00'],
        ]));

        $routines = SkincareRoutine::where('user_id', $user->id)->get();
        $this->assertCount(2, $routines);
        $this->assertSame(['am', 'pm'], $routines->pluck('period')->all());
    }

    public function test_create_routine_without_times_creates_single_unremindered_row(): void
    {
        $user = User::factory()->create();

        app(SkincareService::class)->createRoutine($user, $this->routineData([
            'reminder_times' => [],
        ]));

        $routine = SkincareRoutine::where('user_id', $user->id)->first();
        $this->assertNotNull($routine);
        $this->assertNull($routine->reminder_time);
    }

    public function test_create_routine_converts_timezone_to_utc(): void
    {
        $user = User::factory()->create();

        // 20:00 Asia/Jakarta (UTC+7) == 13:00 UTC.
        app(SkincareService::class)->createRoutine($user, $this->routineData([
            'reminder_times' => ['20:00'],
            'timezone_input' => 'Asia/Jakarta',
        ]));

        $routine = SkincareRoutine::where('user_id', $user->id)->first();
        $this->assertSame('13:00:00', $routine->reminder_time);
    }

    public function test_update_routine_group_replaces_all_slots_of_same_product(): void
    {
        $user = User::factory()->create();
        $product = Product::factory()->create();

        $service = app(SkincareService::class);
        $service->createRoutine($user, $this->routineData([
            'product_id' => $product->id,
            'reminder_times' => ['08:00', '20:00'],
        ]));
        $original = SkincareRoutine::where('user_id', $user->id)->first();

        $service->updateRoutineGroup($user, $original->id, $this->routineData([
            'product_id' => $product->id,
            'reminder_times' => ['07:00'],
            'note' => 'diperbarui',
        ]));

        $routines = SkincareRoutine::where('user_id', $user->id)->get();
        $this->assertCount(1, $routines);
        $this->assertSame('diperbarui', $routines->first()->note);
    }

    public function test_toggle_completion_on_off_and_daily_bonus_awarded_once(): void
    {
        $user = User::factory()->create(['current_points' => 0]);
        $routine = SkincareRoutine::factory()->create(['user_id' => $user->id]);

        $service = app(SkincareService::class);

        $service->toggleCompletion($user, $routine->id);
        $this->assertContains((int) now()->day, $routine->currentMonthCompletion->completed_days);
        $pointsAfterFirst = (int) $user->fresh()->current_points;
        $this->assertGreaterThan(0, $pointsAfterFirst);

        // Unchecking removes the day without removing the award history.
        $service->toggleCompletion($user, $routine->id);
        $this->assertNotContains((int) now()->day, $routine->currentMonthCompletion->fresh()->completed_days);

        // Re-checking the same day must not award the daily bonus twice.
        $service->toggleCompletion($user, $routine->id);
        $this->assertSame($pointsAfterFirst, (int) $user->fresh()->current_points);
    }

    public function test_toggle_completion_rejects_other_users_routine(): void
    {
        $owner = User::factory()->create();
        $stranger = User::factory()->create();
        $routine = SkincareRoutine::factory()->create(['user_id' => $owner->id]);

        $this->expectException(ModelNotFoundException::class);
        app(SkincareService::class)->toggleCompletion($stranger, $routine->id);
    }

    public function test_format_for_frontend_shape_for_custom_and_catalog_products(): void
    {
        $user = User::factory()->create();
        $product = Product::factory()->create(['name' => 'Toner Pagi']);
        $catalogRoutine = SkincareRoutine::factory()->create([
            'user_id' => $user->id,
            'product_id' => $product->id,
            'custom_product_name' => null,
        ]);
        $customRoutine = SkincareRoutine::factory()->create([
            'user_id' => $user->id,
            'product_id' => null,
            'custom_product_name' => 'Racikan Sendiri',
        ]);

        $service = app(SkincareService::class);

        $catalog = $service->formatForFrontend($catalogRoutine);
        $this->assertSame('Toner Pagi', $catalog['name']);
        $this->assertFalse($catalog['is_completed_today']);

        $custom = $service->formatForFrontend($customRoutine);
        $this->assertSame('Racikan Sendiri', $custom['name']);
    }

    public function test_wishlist_add_duplicate_and_missing_variant_validation(): void
    {
        $variant = ProductVariant::factory()->create();

        $service = app(WishlistService::class);
        $service->addToWishlist($variant->id);
        $this->assertSame(1, $service->getCount());

        try {
            $service->addToWishlist($variant->id);
            $this->fail('Duplicate add should throw ValidationException');
        } catch (ValidationException $e) {
            $this->assertArrayHasKey('product', $e->errors());
        }

        try {
            $service->addToWishlist(999999);
            $this->fail('Missing variant should throw ValidationException');
        } catch (ValidationException $e) {
            $this->assertArrayHasKey('product', $e->errors());
        }
    }

    public function test_wishlist_get_refreshes_from_db_and_cleans_deleted_variants(): void
    {
        $variant = ProductVariant::factory()->create(['price' => 75000, 'stock' => 4]);
        $service = app(WishlistService::class);

        $service->addToWishlist($variant->id);
        $wishlist = $service->getWishlist();
        $this->assertSame(75000, (int) $wishlist[$variant->id]['price']);
        $this->assertSame(4, $wishlist[$variant->id]['stock']);

        $variant->delete();
        $this->assertSame([], $service->getWishlist());
        $this->assertSame([], Session::get('wishlist', []));
    }

    public function test_wishlist_remove_and_count(): void
    {
        $variant = ProductVariant::factory()->create();
        $service = app(WishlistService::class);

        $service->addToWishlist($variant->id);
        $service->removeFromWishlist($variant->id);
        $this->assertSame(0, $service->getCount());

        // Removing a missing variant is a no-op, not an error.
        $service->removeFromWishlist($variant->id);
        $this->assertSame(0, $service->getCount());
    }

    private function mockKomerceDestination(): void
    {
        $komerce = Mockery::mock(KomerceService::class);
        $komerce->shouldReceive('findDestinationId')->andReturn(3171);
        $this->app->instance(KomerceService::class, $komerce);
    }

    public function test_address_create_as_default_unsets_previous_default(): void
    {
        Province::create(['code' => '31', 'name' => 'DKI Jakarta']);
        City::create(['code' => '3171', 'name' => 'Kota Jakarta Pusat', 'province_code' => '31']);
        District::create(['code' => '317101', 'name' => 'Menteng', 'city_code' => '3171']);
        $this->mockKomerceDestination();

        $user = User::factory()->create();
        $service = app(AddressService::class);

        $payload = [
            'receiver_name' => 'Penerima',
            'phone_number' => '081234567890',
            'province_code' => '31',
            'city_code' => '3171',
            'district_code' => '317101',
            'full_address' => 'Jl. Merdeka 1',
            'postal_code' => '10110',
            'type' => 'home',
        ];

        $first = $service->createAddress($user->id, $payload + ['is_default' => true]);
        $second = $service->createAddress($user->id, $payload + ['is_default' => true]);

        $this->assertFalse((bool) $first->fresh()->is_default);
        $this->assertTrue((bool) $second->fresh()->is_default);
        $this->assertSame(3171, $second->komerce_destination_id);
    }

    public function test_address_delete_and_set_default_are_scoped_to_owner(): void
    {
        $owner = User::factory()->create();
        $stranger = User::factory()->create();
        $address = UserAddress::factory()->for($owner)->create(['is_default' => false]);

        $service = app(AddressService::class);

        $this->assertFalse($service->setAsDefault($stranger->id, $address->id));
        $this->assertFalse($service->deleteAddress($stranger->id, $address->id));
        $this->assertNotNull($address->fresh());

        $this->assertTrue($service->setAsDefault($owner->id, $address->id));
        $this->assertTrue((bool) $address->fresh()->is_default);

        $this->assertTrue($service->deleteAddress($owner->id, $address->id));
        $this->assertSoftDeleted($address);
    }
}
