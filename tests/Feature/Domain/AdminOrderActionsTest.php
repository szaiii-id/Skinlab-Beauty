<?php

namespace Tests\Feature\Domain;

use App\Enums\OrderStatus;

use App\Models\Admin;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Product;
use App\Models\ProductVariant;
use App\Models\User;
use App\Services\Shipping\ShipmentBookingService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Storage;
use Mockery\MockInterface;
use Tests\TestCase;

/**
 * Locks admin order action behaviour before the logic moves from the
 * controller into AdminOrderService.
 */
class AdminOrderActionsTest extends TestCase
{
    use RefreshDatabase;

    private Admin $admin;

    protected function setUp(): void
    {
        parent::setUp();

        $this->admin = Admin::create([
            'name' => 'Warehouse',
            'email' => 'warehouse-actions@example.test',
            'password' => 'password123',
            'role' => Admin::ROLE_WAREHOUSE,
            'is_active' => true,
        ]);
    }

    private function orderWithItem(string $status, int $stock, int $quantity, array $overrides = []): array
    {
        $user = User::factory()->create();
        $order = Order::factory()->for($user)->create(array_merge([
            'order_status' => $status,
        ], $overrides));

        $product = Product::factory()->create();
        $variant = ProductVariant::factory()->for($product)->create([
            'price' => 100000,
            'stock' => $stock,
            'sku' => 'SKU-'.fake()->unique()->numberBetween(100000, 999999),
        ]);

        OrderItem::factory()->for($order)->for($variant)->create([
            'quantity' => $quantity,
        ]);

        return [$order, $variant];
    }

    public function test_update_status_transitions_pending_to_processing(): void
    {
        [$order] = $this->orderWithItem('pending', 5, 1);

        $this->actingAs($this->admin, 'admin')
            ->put(route('admin.orders.update', $order->id), ['order_status' => 'processing'])
            ->assertSessionHas('success');

        $this->assertSame(OrderStatus::Processing, $order->fresh()->order_status);
    }

    public function test_update_rejects_completing_before_shipped(): void
    {
        [$order] = $this->orderWithItem('pending', 5, 1);

        $this->actingAs($this->admin, 'admin')
            ->put(route('admin.orders.update', $order->id), ['order_status' => 'completed'])
            ->assertSessionHas('error', 'Order must be shipped before completing.');

        $this->assertSame(OrderStatus::Pending, $order->fresh()->order_status);
    }

    public function test_update_shipped_requires_pickup_and_stores_resi(): void
    {
        [$order] = $this->orderWithItem('processing', 5, 1);

        $this->actingAs($this->admin, 'admin')
            ->put(route('admin.orders.update', $order->id), ['order_status' => 'shipped'])
            ->assertSessionHas('error', 'Please schedule pickup first before marking as shipped.');

        $this->assertSame(OrderStatus::Processing, $order->fresh()->order_status);

        [$pickup] = $this->orderWithItem('pickup_scheduled', 5, 1);

        $this->actingAs($this->admin, 'admin')
            ->put(route('admin.orders.update', $pickup->id), [
                'order_status' => 'shipped',
                'resi_number' => 'RESI-123',
            ])
            ->assertSessionHas('success');

        $this->assertSame(OrderStatus::Shipped, $pickup->fresh()->order_status);
        $this->assertSame('RESI-123', $pickup->fresh()->resi_number);
    }

    public function test_admin_cancel_restores_stock_and_records_cancellation(): void
    {
        [$order, $variant] = $this->orderWithItem('pending', 3, 2);

        $this->actingAs($this->admin, 'admin')
            ->post(route('admin.orders.cancel', $order->id), ['reason' => 'stok bermasalah'])
            ->assertSessionHas('success', 'Order cancelled successfully.');

        $this->assertSame(OrderStatus::Cancelled, $order->fresh()->order_status);
        $this->assertSame(5, $variant->fresh()->stock);
        $this->assertDatabaseHas('order_cancellations', [
            'order_id' => $order->id,
            'status' => 'approved',
            'admin_note' => 'stok bermasalah',
        ]);
    }

    public function test_admin_cannot_cancel_completed_order(): void
    {
        [$order, $variant] = $this->orderWithItem('completed', 3, 1);

        $this->actingAs($this->admin, 'admin')
            ->post(route('admin.orders.cancel', $order->id), ['reason' => 'terlalu lambat'])
            ->assertSessionHas('error', 'Cannot cancel finished order.');

        $this->assertSame(OrderStatus::Completed, $order->fresh()->order_status);
        $this->assertSame(3, $variant->fresh()->stock);
    }

    public function test_book_delegates_to_shipping_service(): void
    {
        [$order] = $this->orderWithItem('processing', 5, 1);

        $this->mock(ShipmentBookingService::class, function (MockInterface $mock) {
            $mock->shouldReceive('bookShipment')->once()->andReturn(['order_no' => 'KMR-123']);
        });

        $response = $this->actingAs($this->admin, 'admin')
            ->post(route('admin.orders.book', $order->id));

        $response->assertSessionHas('success');
        $this->assertStringContainsString('KMR-123', session('success'));
    }

    public function test_book_rejects_already_booked_order_without_calling_service(): void
    {
        [$order] = $this->orderWithItem('processing', 5, 1, [
            'shipping_tracking_number' => 'KMR-EXISTING',
        ]);

        $this->mock(ShipmentBookingService::class, function (MockInterface $mock) {
            $mock->shouldNotReceive('bookShipment');
        });

        $this->actingAs($this->admin, 'admin')
            ->post(route('admin.orders.book', $order->id))
            ->assertSessionHas('error', 'Order already booked.');
    }

    public function test_schedule_pickup_delegates_and_validates_vehicle(): void
    {
        $this->mock(ShipmentBookingService::class, function (MockInterface $mock) {
            $mock->shouldReceive('schedulePickup')->once()->andReturn([]);
        });

        $this->actingAs($this->admin, 'admin')
            ->from('/skinlab-center/orders')
            ->post('/skinlab-center/orders/schedule-pickup', [
                'order_ids' => [1],
                'pickup_date' => now()->toDateString(),
                'pickup_time' => '16:00',
                'pickup_vehicle' => 'Sepeda',
            ])
            ->assertSessionHasErrors(['pickup_vehicle']);

        $this->actingAs($this->admin, 'admin')
            ->post('/skinlab-center/orders/schedule-pickup', [
                'order_ids' => [1],
                'pickup_date' => now()->toDateString(),
                'pickup_time' => '16:00',
                'pickup_vehicle' => 'Motor',
            ])
            ->assertSessionHas('success', 'Pickup scheduled successfully! AWB generated.');
    }

    public function test_bulk_cancel_counts_success_and_failed_and_restores_stock(): void
    {
        [$first, $firstVariant] = $this->orderWithItem('pending', 1, 2);
        [$second, $secondVariant] = $this->orderWithItem('processing', 0, 3);
        [$done] = $this->orderWithItem('completed', 2, 1);

        $this->actingAs($this->admin, 'admin')
            ->post(route('admin.orders.bulk-cancel'), [
                'ids' => [$first->id, $second->id, $done->id],
                'reason' => 'kendala operasional',
            ])
            ->assertSessionHas('success', '2 orders cancelled successfully. 1 failed.');

        $this->assertSame(OrderStatus::Cancelled, $first->fresh()->order_status);
        $this->assertSame(OrderStatus::Cancelled, $second->fresh()->order_status);
        $this->assertSame(OrderStatus::Completed, $done->fresh()->order_status);
        $this->assertSame(3, $firstVariant->fresh()->stock);
        $this->assertSame(3, $secondVariant->fresh()->stock);
    }

    public function test_bulk_book_only_books_processing_orders_without_tracking(): void
    {
        [$processing] = $this->orderWithItem('processing', 5, 1);
        [$pending] = $this->orderWithItem('pending', 5, 1);

        $this->mock(ShipmentBookingService::class, function (MockInterface $mock) {
            $mock->shouldReceive('bookShipment')->once()->andReturn(['order_no' => 'KMR-9']);
        });

        $this->actingAs($this->admin, 'admin')
            ->post(route('admin.orders.bulk-book'), [
                'ids' => [$processing->id, $pending->id, 999999],
            ])
            ->assertSessionHas('success', '1 orders booked successfully. 2 failed.');
    }

    public function test_print_label_serves_cached_pdf(): void
    {
        Storage::fake('public');
        Storage::disk('public')->put('labels/shipping_label_KMR-CACHED.pdf', '%PDF-1.4 fake');

        [$order] = $this->orderWithItem('processing', 5, 1, [
            'shipping_tracking_number' => 'KMR-CACHED',
        ]);

        $this->actingAs($this->admin, 'admin')
            ->get(route('admin.orders.label', $order->id))
            ->assertOk()
            ->assertHeader('Content-Type', 'application/pdf');
    }

    public function test_print_label_without_komerce_number_returns_400_page(): void
    {
        [$order] = $this->orderWithItem('processing', 5, 1);

        $this->actingAs($this->admin, 'admin')
            ->get(route('admin.orders.label', $order->id))
            ->assertStatus(400)
            ->assertSee('Cannot Print Label', false)
            ->assertSee($order->order_number, false);
    }
}
