<?php

namespace Tests\Feature\Domain;

use App\Enums\OrderStatus;

use App\Models\Order;
use App\Models\Product;
use App\Models\ProductVariant;
use App\Models\User;
use App\Models\UserAddress;
use App\Services\Orders\ShippingLabelService;
use App\Services\Shipping\ShipmentBookingService;
use App\Services\Shipping\ShipmentRatesService;
use App\Services\Shipping\ShipmentTrackingService;
use Exception;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class ShipmentServicesTest extends TestCase
{
    use RefreshDatabase;

    private User $user;

    protected function setUp(): void
    {
        parent::setUp();

        $this->user = User::factory()->create();
    }

    private function bookedOrder(array $overrides = []): Order
    {
        $address = UserAddress::factory()->for($this->user)->create([
            'komerce_destination_id' => 12345,
        ]);

        return Order::factory()->for($this->user)->create(array_merge([
            'order_status' => 'processing',
            'shipping_address_id' => $address->id,
            'shipping_courier' => 'JNE - REG',
            'shipping_cost' => 10000,
            'shipping_tracking_number' => 'KMR-EXISTING',
        ], $overrides));
    }

    public function test_calculate_rates_maps_response(): void
    {
        Http::preventStrayRequests();
        Http::fake([
            '*calculate/domestic-cost*' => Http::response([
                'data' => [
                    ['code' => 'jne', 'service' => 'REG', 'cost' => 9000, 'etd' => '2-3', 'description' => 'Regular'],
                    ['code' => 'pos', 'service' => 'Kilat', 'cost' => 8000, 'etd' => '', 'description' => 'Kilat'],
                    ['incomplete' => true],
                ],
            ], 200),
        ]);

        $product = Product::factory()->create();
        $variant = ProductVariant::factory()->for($product)->create();
        $address = UserAddress::factory()->for($this->user)->create([
            'komerce_destination_id' => 999,
        ]);

        $rates = app(ShipmentRatesService::class)->calculateRates($address, [
            ['variant_id' => $variant->id, 'quantity' => 2],
        ]);

        $this->assertCount(2, $rates);
        $this->assertSame('jne-REG', $rates[0]['id']);
        $this->assertSame('JNE', $rates[0]['courier_name']);
        $this->assertSame(9000, $rates[0]['price']);
        $this->assertSame('2-3 ', $rates[0]['duration']);
        $this->assertSame('-', $rates[1]['duration']);
    }

    public function test_calculate_rates_throws_on_api_failure(): void
    {
        Http::preventStrayRequests();
        Http::fake([
            '*calculate/domestic-cost*' => Http::response([
                'meta' => ['message' => 'Invalid key'],
            ], 401),
        ]);

        $address = UserAddress::factory()->for($this->user)->create();

        try {
            app(ShipmentRatesService::class)->calculateRates($address, [
                ['variant_id' => 1, 'quantity' => 1],
            ]);
            $this->fail('Expected Exception.');
        } catch (Exception $e) {
            $this->assertStringContainsString('API Error: Invalid key', $e->getMessage());
        }
    }

    public function test_book_shipment_stores_tracking_number(): void
    {
        Http::preventStrayRequests();
        Http::fake([
            '*orders/store*' => Http::response([
                'meta' => ['code' => 201],
                'data' => ['order_no' => 'KMR-NEW', 'order_id' => 55],
            ], 201),
        ]);

        $order = $this->bookedOrder(['shipping_tracking_number' => null]);
        $product = Product::factory()->create();
        $variant = ProductVariant::factory()->for($product)->create(['price' => 100000]);
        $order->items()->create([
            'product_variant_id' => $variant->id,
            'product_name' => $product->name,
            'variant_name' => '30ml',
            'quantity' => 1,
            'price' => 100000,
            'subtotal' => 100000,
        ]);

        $result = app(ShipmentBookingService::class)->bookShipment($order->fresh());

        $this->assertSame('KMR-NEW', $result['order_no']);
        $this->assertSame('KMR-NEW', $order->fresh()->shipping_tracking_number);
    }

    public function test_book_shipment_rejects_already_booked(): void
    {
        $order = $this->bookedOrder();

        $this->expectException(Exception::class);

        app(ShipmentBookingService::class)->bookShipment($order);
    }

    public function test_cancel_booking_clears_tracking_and_uses_canonical_cancelled(): void
    {
        Http::preventStrayRequests();
        Http::fake([
            '*orders/cancel*' => Http::response(['meta' => ['code' => 200]], 200),
        ]);

        $order = $this->bookedOrder(['shipping_label_url' => 'http://example.test/label.pdf']);

        app(ShipmentBookingService::class)->cancelBooking($order);

        $fresh = $order->fresh();
        $this->assertNull($fresh->shipping_tracking_number);
        $this->assertNull($fresh->shipping_label_url);
        $this->assertSame(OrderStatus::Cancelled, $fresh->order_status);
    }

    public function test_track_shipment_falls_back_to_pending_pickup_on_400(): void
    {
        Http::preventStrayRequests();
        Http::fake([
            '*history-airway-bill*' => Http::response(['meta' => ['message' => 'not found']], 400),
        ]);

        $order = $this->bookedOrder();

        $tracking = app(ShipmentTrackingService::class)->trackShipment($order);

        $this->assertSame('KMR-EXISTING', $tracking['airway_bill']);
        $this->assertSame('PENDING PICKUP', $tracking['last_status']);
        $this->assertSame([], $tracking['history']);
    }

    public function test_webhook_maps_delivered_and_returned_statuses(): void
    {
        $delivered = $this->bookedOrder(['shipping_tracking_number' => 'KMR-DLV']);
        $returned = $this->bookedOrder(['shipping_tracking_number' => 'KMR-RET']);

        $service = app(ShipmentTrackingService::class);
        $service->updateStatusFromWebhook(['cnote' => 'KMR-DLV', 'status' => 'DELIVERED']);
        $service->updateStatusFromWebhook(['awb' => 'KMR-RET', 'status' => 'RETUR']);
        $service->updateStatusFromWebhook(['cnote' => 'KMR-MISSING', 'status' => 'DELIVERED']);

        $this->assertSame(OrderStatus::Completed, $delivered->fresh()->order_status);
        $this->assertSame(Order::STATUS_CANCELLED, $returned->fresh()->order_status);
    }

    public function test_generate_label_stores_pdf_and_updates_order(): void
    {
        Storage::fake('public');
        Http::preventStrayRequests();
        Http::fake([
            '*orders/print-label*' => Http::response([
                'data' => ['base_64' => base64_encode('%PDF-fake')],
            ], 200),
        ]);

        $order = $this->bookedOrder();

        $url = app(ShippingLabelService::class)->generate($order);

        Storage::disk('public')->assertExists('labels/shipping_label_KMR-EXISTING.pdf');
        $this->assertSame($url, $order->fresh()->shipping_label_url);
        $this->assertStringContainsString('shipping_label_KMR-EXISTING.pdf', $url);
    }
}
