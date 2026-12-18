<?php

declare(strict_types=1);

namespace App\Services\Orders;

use App\Enums\OrderStatus;
use App\Models\Order;
use Carbon\Carbon;

/**
 * Builds the simulated shipment timeline shown to customers.
 *
 * Until the courier integration provides real tracking events, the timeline
 * is derived deterministically from the order's own timestamps and status.
 * The order's shipping address relations (city/district/province) are
 * expected to be eager loaded by the caller.
 */
class OrderTrackingService
{
    /**
     * @return array{courier: string, history: array<int, array{date: string, description: string, location: string}>}
     */
    public function timelineFor(Order $order): array
    {
        $history = [];

        // Base Time: Order Creation Time
        $t0 = Carbon::parse($order->created_at);

        // Location Data
        $districtName = $order->shippingAddress->district->name ?? null;
        $cityName = $order->shippingAddress->city->name ?? 'Destination City';
        $receiverName = $order->shippingAddress->receiver_name ?? 'Customer';
        $courierName = strtoupper($order->shipping_courier ?? 'Express Courier');

        // Logic Hub Location: "Hub [District], [City]"
        $finalHubLocation = $districtName ? "Hub {$districtName}, {$cityName}" : "Hub {$cityName}";

        // --- PHASE 1: ORDER PLACED (T0) ---
        $history[] = [
            'date' => $t0->format('Y-m-d H:i'),
            'description' => 'Order successfully placed.',
            'location' => 'System',
        ];

        // --- PHASE 2: PAYMENT (T0 + 15 Mins) ---
        if ($order->payment_status === 'paid') {
            $history[] = [
                'date' => $t0->copy()->addMinutes(15)->format('Y-m-d H:i'),
                'description' => 'Payment verified. Seller is processing order.',
                'location' => 'System',
            ];
        }

        // --- PHASE 3: PICKUP SCHEDULED (T0 + 4 Hours) ---
        if (in_array($order->order_status, [OrderStatus::PickupScheduled, OrderStatus::Shipped, OrderStatus::Completed], true)) {
            $history[] = [
                'date' => $t0->copy()->addHours(4)->format('Y-m-d H:i'),
                'description' => 'Seller has scheduled pickup.',
                'location' => 'Seller Warehouse',
            ];
            $history[] = [
                'date' => $t0->copy()->addHours(5)->format('Y-m-d H:i'),
                'description' => 'Waiting for courier to pick up.',
                'location' => 'Seller Warehouse',
            ];
        }

        // --- PHASE 4: SHIPPED (The Long Journey) ---
        if (in_array($order->order_status, [OrderStatus::Shipped, OrderStatus::Completed], true)) {

            // 1. Picked Up: Next Day (H+1) at 10:00 AM
            $t1_pickup = $t0->copy()->addDay()->setHour(10)->setMinute(rand(0, 59));
            $history[] = [
                'date' => $t1_pickup->format('Y-m-d H:i'),
                'description' => "Package picked up by {$courierName}.",
                'location' => 'Origin Gateway',
            ];

            // 2. Sorting Center: Same Day (H+1) at 08:00 PM
            $t2_sorting = $t1_pickup->copy()->setHour(20)->setMinute(rand(0, 30));
            $history[] = [
                'date' => $t2_sorting->format('Y-m-d H:i'),
                'description' => 'Arrived at Central Sorting Hub.',
                'location' => 'Sorting Center (Jakarta)',
            ];

            // 3. Depart to City: Next Day (H+2) at 04:00 AM
            $t3_transit = $t2_sorting->copy()->addDay()->setHour(4)->setMinute(0);
            $history[] = [
                'date' => $t3_transit->format('Y-m-d H:i'),
                'description' => "Departed from Transit Hub to {$cityName}.",
                'location' => 'Transit Hub',
            ];

            // 4. Arrived at District Hub: Day After (H+3) at 07:00 AM
            $t4_arrived = $t3_transit->copy()->addDay()->setHour(7)->setMinute(30);
            $history[] = [
                'date' => $t4_arrived->format('Y-m-d H:i'),
                'description' => "Arrived at Delivery Point in {$districtName}.",
                'location' => $finalHubLocation,
            ];

            // 5. Out for Delivery: Same Day (H+3) at 09:30 AM
            $t5_out = $t4_arrived->copy()->addHours(2);
            $history[] = [
                'date' => $t5_out->format('Y-m-d H:i'),
                'description' => 'Courier is out for delivery.',
                'location' => $finalHubLocation,
            ];
        }

        // --- PHASE 5: COMPLETED (H+3 Afternoon) ---
        if ($order->order_status === OrderStatus::Completed) {
            // Recalculate T5 base to prevent variable scope issues
            $tBaseForDelivery = $t0->copy()->addDays(3)->setHour(9)->setMinute(30);

            $history[] = [
                'date' => $tBaseForDelivery->addHours(4)->format('Y-m-d H:i'),
                'description' => "Delivered. Received by {$receiverName}.",
                'location' => 'Recipient Address',
            ];
        }

        return [
            'courier' => $courierName,
            'history' => array_reverse($history),
        ];
    }
}
