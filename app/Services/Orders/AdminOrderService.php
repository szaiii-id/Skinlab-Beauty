<?php

namespace App\Services\Orders;

use App\Exceptions\DomainException;
use App\Models\Order;
use App\Models\OrderCancellation;
use App\Models\ProductVariant;
use App\Notifications\CancellationRejected;
use App\Notifications\OrderCancelled;
use App\Notifications\OrderStatusUpdated;
use App\Services\Shipping\ShipmentBookingService;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

/**
 * Read-side queries for the admin order listing.
 *
 * Extracted from AdminOrderController so the controller only deals with
 * HTTP concerns (request in, Inertia response out). The pickup-status
 * spellings handled here are legacy data variants; they collapse once
 * order statuses become a PHP enum (issue #5).
 */
class AdminOrderService
{
    public function __construct(
        protected ShipmentBookingService $shippingService,
        protected ShippingLabelService $shippingLabelService
    ) {}

    public function search(?string $search, string $status, ?string $date): LengthAwarePaginator
    {
        $query = Order::with(['user', 'items'])->latest();

        if ($search) {
            $query->where(function ($q) use ($search) {
                $q->where('order_number', 'like', "%{$search}%")
                    ->orWhere('shipping_tracking_number', 'like', "%{$search}%")
                    ->orWhere('resi_number', 'like', "%{$search}%")
                    ->orWhereHas('user', function ($u) use ($search) {
                        $u->where('name', 'like', "%{$search}%")
                            ->orWhere('email', 'like', "%{$search}%");
                    });
            });
        }

        if ($status !== 'all') {
            if ($status === 'schedule_pickup') {
                $query->where(function ($q) {
                    $q->where('order_status', 'schedule_pickup')
                        ->orWhere('order_status', 'PICKUP_SCHEDULED')
                        ->orWhere('order_status', 'pickup_scheduled')
                        ->orWhere('order_status', 'like', '%pickup%')
                        ->orWhere('order_status', 'like', '%PICKUP%');
                });
            } else {
                $query->where('order_status', $status);
            }
        }

        if ($date) {
            $query->whereDate('created_at', $date);
        }

        return $query->paginate(10)->withQueryString();
    }

    /**
     * Badge counters shown above the listing. Values are store-wide by
     * design (staff only surface).
     *
     * @return array<string, int>
     */
    public function counts(): array
    {
        return [
            'pending' => Order::where('order_status', 'pending')->count(),
            'processing' => Order::where('order_status', 'processing')->count(),
            'schedule_pickup' => Order::where(function ($q) {
                $q->where('order_status', 'schedule_pickup')
                    ->orWhere('order_status', 'pickup_scheduled')
                    ->orWhere('order_status', 'PICKUP_SCHEDULED');
            })->count(),
            'shipped' => Order::where('order_status', 'shipped')->count(),
            'cancellation_requested' => Order::where('order_status', 'cancellation_requested')->count(),
        ];
    }

    /**
     * Validates and applies a manual status transition, notifying the
     * customer inside the same transaction as the status change.
     *
     * @param  array{order_status: string, resi_number?: string|null}  $validated
     */
    public function updateStatus(Order $order, array $validated): void
    {
        $currentStatus = strtolower($order->order_status);
        $newStatus = strtolower($validated['order_status']);

        if ($newStatus === 'completed' && $currentStatus !== 'shipped') {
            throw new DomainException('Order must be shipped before completing.');
        }

        $allowedForShipped = ['schedule_pickup', 'pickup_scheduled'];
        if ($newStatus === 'shipped' && ! in_array($currentStatus, $allowedForShipped)) {
            throw new DomainException('Please schedule pickup first before marking as shipped.');
        }

        DB::transaction(function () use ($order, $validated) {
            $updateData = ['order_status' => $validated['order_status']];

            if (strtolower($validated['order_status']) === 'shipped' && ! empty($validated['resi_number'])) {
                $updateData['resi_number'] = $validated['resi_number'];
            }

            $order->update($updateData);

            if ($order->user) {
                $order->user->notify(new OrderStatusUpdated($order));
            }

            Log::info('Order updated successfully', [
                'order_id' => $order->id,
                'old_status' => $order->getOriginal('order_status'),
                'new_status' => $validated['order_status'],
            ]);
        });
    }

    /**
     * Force-cancels an order on behalf of an admin: records/approves the
     * cancellation, cancels the order, notifies the customer, restores
     * stock, and cancels any courier booking.
     */
    public function cancelByAdmin(Order $order, string $reason): void
    {
        if ($order->order_status === Order::STATUS_COMPLETED || $order->order_status === Order::STATUS_CANCELLED) {
            throw new DomainException('Cannot cancel finished order.');
        }

        DB::transaction(function () use ($order, $reason) {
            if ($order->cancellation) {
                $order->cancellation->update([
                    'status' => 'approved',
                    'admin_note' => $reason,
                ]);
            } else {
                OrderCancellation::create([
                    'order_id' => $order->id,
                    'reason' => 'Force Cancelled by Admin',
                    'status' => 'approved',
                    'admin_note' => $reason,
                ]);
            }

            $order->update([
                'order_status' => Order::STATUS_CANCELLED,
                'notes' => $order->notes."\n[Admin Cancelled]: ".$reason,
            ]);

            if ($order->user) {
                $order->user->notify(new OrderCancelled($order));
            }

            $this->restockItems($order);

            if ($order->payment_status === Order::PAYMENT_PAID) {
                Log::info("Perlu Refund Manual untuk Order #{$order->order_number}");
            }

            $this->cancelCourierBooking($order);
        });
    }

    /**
     * Cancels many orders in bulk. Finished orders and unknown ids count
     * as failures; one failing order never stops the rest. Bulk cancel
     * deliberately does not create cancellation records or notify users.
     *
     * @param  array<int, int|string>  $ids
     * @return array{success: int, failed: int}
     */
    public function bulkCancel(array $ids, string $reason): array
    {
        $success = 0;
        $failed = 0;

        foreach ($ids as $id) {
            try {
                $order = Order::with('items')->find($id);

                if (! $order || in_array($order->order_status, ['completed', 'cancelled'])) {
                    $failed++;

                    continue;
                }

                $order->update(['order_status' => 'cancelled']);
                $order->notes = ($order->notes ?? '')."\n[Bulk Cancelled]: ".$reason;
                $order->save();

                $this->restockItems($order);
                $this->cancelCourierBooking($order);

                $success++;
            } catch (\Throwable $e) {
                Log::error('Bulk cancellation failed', ['order_id' => $id, 'exception' => $e]);
                $failed++;
            }
        }

        return ['success' => $success, 'failed' => $failed];
    }

    /**
     * Books shipments for every eligible order (processing, not yet
     * booked). Ineligible orders and per-order failures count as failed.
     *
     * @param  array<int, int|string>  $ids
     * @return array{success: int, failed: int}
     */
    public function bulkBook(array $ids): array
    {
        $success = 0;
        $failed = 0;

        foreach ($ids as $id) {
            try {
                $order = Order::with('items.productVariant', 'shippingAddress')->find($id);

                if ($order && ! $order->shipping_tracking_number && $order->order_status === 'processing') {
                    $this->shippingService->bookShipment($order);
                    $success++;
                } else {
                    $failed++;
                }
            } catch (\Throwable $e) {
                Log::error('Bulk booking failed', ['order_id' => $id, 'exception' => $e]);
                $failed++;
            }
        }

        return ['success' => $success, 'failed' => $failed];
    }

    /**
     * Books a single order with the courier, rejecting orders that
     * already have a Komerce order number.
     *
     * @return array{order_no?: string}
     */
    public function book(Order $order): array
    {
        if ($order->shipping_tracking_number) {
            throw new DomainException('Order already booked.');
        }

        return $this->shippingService->bookShipment($order);
    }

    /**
     * @param  array<int, int|string>  $orderIds
     * @return array<string, mixed>
     */
    public function schedulePickup(array $orderIds, string $date, string $time, string $vehicle): array
    {
        return $this->shippingService->schedulePickup($orderIds, $date, $time, $vehicle);
    }

    public function bulkUpdateStatus(array $ids, string $status): int
    {
        return Order::whereIn('id', $ids)->update(['order_status' => $status]);
    }

    private function restockItems(Order $order): void
    {
        foreach ($order->items as $item) {
            if ($item->product_variant_id) {
                ProductVariant::where('id', $item->product_variant_id)
                    ->increment('stock', $item->quantity);
            }
        }
    }

    private function cancelCourierBooking(Order $order): void
    {
        if (! $order->shipping_tracking_number) {
            return;
        }

        try {
            $this->shippingService->cancelBooking($order);
        } catch (\Throwable $e) {
            Log::warning('Courier cancellation failed', ['exception' => $e]);
        }
    }

    /**
     * Generates labels for every booked order in the list. Orders without
     * a Komerce number are skipped; per-order failures are logged and
     * never stop the rest of the batch.
     *
     * @param  array<int, int|string>  $orderIds
     */
    public function bulkPrintLabels(array $orderIds): void
    {
        foreach ($orderIds as $orderId) {
            try {
                $order = Order::find($orderId);

                if ($order && $order->shipping_tracking_number) {
                    $this->shippingLabelService->generate($order);
                }
            } catch (\Throwable $e) {
                Log::error('Bulk label printing failed', ['order_id' => $orderId, 'exception' => $e]);
            }
        }
    }

    /**
     * Rejects a customer's cancellation request: marks the cancellation
     * rejected (when one exists) and reverts the order to processing.
     */
    public function rejectCancellation(Order $order, string $adminNote): void
    {
        DB::transaction(function () use ($order, $adminNote) {
            if ($order->cancellation) {
                $order->cancellation->update([
                    'status' => 'rejected',
                    'admin_note' => $adminNote,
                ]);
            }

            $order->update(['order_status' => 'processing']);

            if ($order->user) {
                $order->user->notify(new CancellationRejected($order));
            }
        });
    }
}
