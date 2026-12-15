<?php

namespace Tests\Feature\Domain;

use App\Enums\OrderStatus;

use App\Models\Admin;
use App\Models\Order;
use App\Models\OrderCancellation;
use App\Models\User;
use App\Services\Orders\ShippingLabelService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Mockery\MockInterface;
use Tests\TestCase;

/**
 * Locks the remaining AdminOrderController actions (bulk label printing
 * and cancellation rejection) before they move into AdminOrderService.
 */
class AdminOrderRemainingActionsTest extends TestCase
{
    use RefreshDatabase;

    private Admin $admin;

    protected function setUp(): void
    {
        parent::setUp();

        $this->admin = Admin::create([
            'name' => 'Warehouse',
            'email' => 'warehouse-remaining@example.test',
            'password' => 'password123',
            'role' => Admin::ROLE_WAREHOUSE,
            'is_active' => true,
        ]);
    }

    public function test_bulk_print_labels_only_generates_for_booked_orders(): void
    {
        $user = User::factory()->create();
        $booked = Order::factory()->for($user)->create(['shipping_tracking_number' => 'KMR-1']);
        $unbooked = Order::factory()->for($user)->create(['shipping_tracking_number' => null]);

        $this->mock(ShippingLabelService::class, function (MockInterface $mock) {
            $mock->shouldReceive('generate')->once()->andReturn('/labels/shipping_label_KMR-1.pdf');
        });

        $this->actingAs($this->admin, 'admin')
            ->post(route('admin.orders.bulk-print-labels'), [
                'order_ids' => [$booked->id, $unbooked->id],
            ])
            ->assertSessionHas('success', 'Labels generation initiated for 2 orders.');
    }

    public function test_reject_cancellation_reverts_order_to_processing(): void
    {
        $user = User::factory()->create();
        $order = Order::factory()->for($user)->create(['order_status' => 'cancellation_requested']);

        OrderCancellation::create([
            'order_id' => $order->id,
            'reason' => 'berubah pikiran',
            'status' => 'pending',
        ]);

        $this->actingAs($this->admin, 'admin')
            ->post(route('admin.orders.reject-cancellation', $order->id), [
                'admin_note' => 'pesanan tetap diproses',
            ])
            ->assertSessionHas('success', 'Cancellation request rejected. Order continued.');

        $this->assertSame(OrderStatus::Processing, $order->fresh()->order_status);
        $this->assertDatabaseHas('order_cancellations', [
            'order_id' => $order->id,
            'status' => 'rejected',
            'admin_note' => 'pesanan tetap diproses',
        ]);
    }

    public function test_reject_cancellation_without_record_still_reverts_status(): void
    {
        $user = User::factory()->create();
        $order = Order::factory()->for($user)->create(['order_status' => 'cancellation_requested']);

        $this->actingAs($this->admin, 'admin')
            ->post(route('admin.orders.reject-cancellation', $order->id), [
                'admin_note' => 'tolak tanpa catatan',
            ])
            ->assertSessionHas('success');

        $this->assertSame(OrderStatus::Processing, $order->fresh()->order_status);
        $this->assertSame(0, OrderCancellation::where('order_id', $order->id)->count());
    }

    public function test_bulk_update_status_updates_all_ids(): void
    {
        $user = User::factory()->create();
        $first = Order::factory()->for($user)->create(['order_status' => 'pending']);
        $second = Order::factory()->for($user)->create(['order_status' => 'pending']);

        $this->actingAs($this->admin, 'admin')
            ->post(route('admin.orders.bulk-update-status'), [
                'order_ids' => [$first->id, $second->id],
                'status' => 'processing',
            ])
            ->assertSessionHas('success', '2 orders updated to processing.');

        $this->assertSame(OrderStatus::Processing, $first->fresh()->order_status);
        $this->assertSame(OrderStatus::Processing, $second->fresh()->order_status);
    }
}
