<?php

namespace Tests\Feature\Domain;

use App\Enums\OrderStatus;
use App\Models\Order;
use App\Models\User;
use App\Models\UserAddress;
use App\Services\Addresses\GeocodingService;
use App\Services\Addresses\RegionService;
use App\Services\Orders\OrderTrackingService;
use Carbon\Carbon;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Http;
use Laravolt\Indonesia\Models\City;
use Laravolt\Indonesia\Models\District;
use Laravolt\Indonesia\Models\Province;
use Tests\TestCase;

/**
 * Region cascading data, external geocoding (Nominatim via
 * Http::fake), and the deterministic shipment timeline
 * builder across every order-status phase.
 */
class RegionGeocodingTrackingServicesTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        Cache::flush();
    }

    private function seedRegions(): void
    {
        Province::firstOrCreate(['code' => '32', 'name' => 'Jawa Barat']);
        Province::firstOrCreate(['code' => '31', 'name' => 'DKI Jakarta']);
        City::firstOrCreate(['code' => '3171', 'name' => 'Kota Jakarta Pusat', 'province_code' => '31']);
        City::firstOrCreate(['code' => '3273', 'name' => 'Kota Bandung', 'province_code' => '32']);
        District::firstOrCreate(['code' => '317101', 'name' => 'Menteng', 'city_code' => '3171']);
        District::firstOrCreate(['code' => '317102', 'name' => 'Tanah Abang', 'city_code' => '3171']);
    }

    public function test_provinces_are_ordered_by_name(): void
    {
        $this->seedRegions();

        $names = app(RegionService::class)->getProvinces()->pluck('name')->all();

        $this->assertSame(['DKI Jakarta', 'Jawa Barat'], $names);
    }

    public function test_cities_are_scoped_to_province_and_ordered(): void
    {
        $this->seedRegions();
        $service = app(RegionService::class);

        $jakartaCities = $service->getCities('31');
        $this->assertSame(['Kota Jakarta Pusat'], $jakartaCities->pluck('name')->all());

        $this->assertSame([], $service->getCities('99')->all());
    }

    public function test_districts_are_scoped_to_city_and_ordered(): void
    {
        $this->seedRegions();

        $names = app(RegionService::class)->getDistricts('3171')->pluck('name')->all();

        $this->assertSame(['Menteng', 'Tanah Abang'], $names);
    }

    public function test_geocoding_search_returns_nominatim_results(): void
    {
        Http::fake([
            'nominatim.openstreetmap.org/search*' => Http::response([
                ['display_name' => 'Monas, Jakarta', 'lat' => '-6.17', 'lon' => '106.82'],
            ], 200),
        ]);

        $results = app(GeocodingService::class)->search('Monas Jakarta');

        $this->assertSame('Monas, Jakarta', $results[0]['display_name']);
        Http::assertSent(fn ($request) => str_contains($request->url(), 'countrycodes=id'));
    }

    public function test_geocoding_reverse_returns_address_details(): void
    {
        Http::fake([
            'nominatim.openstreetmap.org/reverse*' => Http::response([
                'address' => ['city' => 'Jakarta Pusat', 'postcode' => '10110'],
            ], 200),
        ]);

        $result = app(GeocodingService::class)->reverse(-6.2, 106.8);

        $this->assertSame('Jakarta Pusat', $result['address']['city']);
        $this->assertSame('10110', $result['address']['postcode']);
    }

    public function test_geocoding_returns_empty_array_on_http_failure(): void
    {
        Http::fake([
            'nominatim.openstreetmap.org/*' => Http::response(null, 500),
        ]);

        $service = app(GeocodingService::class);

        $this->assertSame([], $service->search('di mana saja'));
        $this->assertSame([], $service->reverse(-6.2, 106.8));
    }

    private function orderInStatus(OrderStatus $status, string $paymentStatus = 'unpaid'): Order
    {
        $this->seedRegions();

        $user = User::factory()->create();
        $address = UserAddress::factory()->for($user)->create([
            'province_code' => '31',
            'city_code' => '3171',
            'district_code' => '317101',
            'receiver_name' => 'Penerima Uji',
        ]);

        return Order::factory()->for($user)->create([
            'order_status' => $status,
            'payment_status' => $paymentStatus,
            'shipping_address_id' => $address->id,
            'shipping_courier' => 'jne reg',
            'created_at' => Carbon::parse('2026-12-01 09:00:00'),
        ])->load('shippingAddress.district', 'shippingAddress.city');
    }

    public function test_timeline_for_unpaid_placed_order_has_only_placement_event(): void
    {
        $timeline = app(OrderTrackingService::class)->timelineFor(
            $this->orderInStatus(OrderStatus::Pending)
        );

        $this->assertSame('JNE REG', $timeline['courier']);
        $this->assertCount(1, $timeline['history']);
        $this->assertSame('Order successfully placed.', $timeline['history'][0]['description']);
    }

    public function test_timeline_grows_by_phase_and_is_newest_first(): void
    {
        $service = app(OrderTrackingService::class);

        $paid = $service->timelineFor($this->orderInStatus(OrderStatus::Processing, 'paid'));
        $this->assertCount(2, $paid['history']);
        $this->assertSame('Payment verified. Seller is processing order.', $paid['history'][0]['description']);

        $pickedUp = $service->timelineFor($this->orderInStatus(OrderStatus::PickupScheduled, 'paid'));
        $this->assertCount(4, $pickedUp['history']);

        $shipped = $service->timelineFor($this->orderInStatus(OrderStatus::Shipped, 'paid'));
        $this->assertCount(9, $shipped['history']);
        $this->assertStringContainsString('out for delivery', $shipped['history'][0]['description']);
        $this->assertSame('Order successfully placed.', $shipped['history'][8]['description']);
    }

    public function test_timeline_for_completed_order_ends_with_delivery_to_receiver(): void
    {
        $timeline = app(OrderTrackingService::class)->timelineFor(
            $this->orderInStatus(OrderStatus::Completed, 'paid')
        );

        $latest = $timeline['history'][0];
        $this->assertStringContainsString('Delivered. Received by Penerima Uji', $latest['description']);
        $this->assertSame('Recipient Address', $latest['location']);
        $this->assertCount(10, $timeline['history']);
    }

    public function test_timeline_without_address_relations_uses_fallback_labels(): void
    {
        $order = Order::factory()->create([
            'order_status' => OrderStatus::Completed,
            'payment_status' => 'paid',
            'shipping_address_id' => null,
            'shipping_courier' => null,
        ]);
        $order->setRelation('shippingAddress', null);

        $timeline = app(OrderTrackingService::class)->timelineFor($order);

        $this->assertSame('EXPRESS COURIER', $timeline['courier']);
        $this->assertStringContainsString('Received by Customer', $timeline['history'][0]['description']);
    }
}
