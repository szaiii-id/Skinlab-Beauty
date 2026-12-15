<?php

namespace App\Services\Orders;

use App\Models\Order;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;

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
}
