<?php

declare(strict_types=1);

namespace App\Services\Shipping;

use App\Enums\OrderStatus;
use App\Models\Order;
use Exception;
use Illuminate\Support\Facades\Log;

/**
 * Shipment tracking reads and the Komerce webhook status mapping.
 */
class ShipmentTrackingService
{
    public function __construct(
        protected KomerceClient $client
    ) {}

    /**
     * Track Shipment Status
     */
    public function trackShipment(Order $order): array
    {
        if (! $order->shipping_tracking_number) {
            throw new Exception('Tracking number not found.');
        }

        $courierParts = explode(' - ', $order->shipping_courier ?? 'jne');
        $courierCode = strtolower(trim($courierParts[0]));

        $response = $this->client->bookingGet('/orders/history-airway-bill', [
            'shipping' => $courierCode,
            'airway_bill' => $order->shipping_tracking_number,
        ]);

        if ($response->successful()) {
            $result = $response->json();

            return [
                'airway_bill' => $result['data']['airway_bill'] ?? $order->shipping_tracking_number,
                'last_status' => $result['data']['last_status'] ?? 'TRACKED',
                'history' => $result['data']['history'] ?? [],
            ];
        }

        // Graceful fallback if data not found (usually means just booked)
        if ($response->status() == 400 || $response->status() == 422) {
            return [
                'airway_bill' => $order->shipping_tracking_number,
                'last_status' => 'PENDING PICKUP',
                'history' => [],
            ];
        }

        throw new Exception('Tracking Failed: '.$response->body());
    }

    /**
     * Get Order Detail from Komerce
     */
    public function getOrderDetail(Order $order): array
    {
        if (! $order->shipping_tracking_number) {
            throw new Exception("Order hasn't been booked yet (No Tracking Number).");
        }

        $response = $this->client->bookingGet('/orders/detail', [
            'order_no' => $order->shipping_tracking_number,
        ]);

        if ($response->successful()) {
            return $response->json()['data'] ?? [];
        }

        throw new Exception('Failed to fetch details: '.$response->body());
    }

    /**
     * Handle Webhook Logic
     */
    public function updateStatusFromWebhook(array $data): void
    {
        $resi = $data['cnote'] ?? $data['awb'] ?? null;
        $courierStatus = strtoupper($data['status'] ?? '');

        if ($resi) {
            $order = Order::where('shipping_tracking_number', $resi)->first();

            if ($order) {
                $newStatus = $order->order_status;

                // Map Courier Status to Local Status
                if (in_array($courierStatus, ['DELIVERED', 'POD'])) {
                    $newStatus = OrderStatus::Completed;
                } elseif (in_array($courierStatus, ['RETUR', 'RETURNED'])) {
                    $newStatus = Order::STATUS_CANCELLED;
                } elseif (in_array($courierStatus, ['ON PROCESS', 'MANIFEST'])) {
                    $newStatus = OrderStatus::Shipped;
                }

                if ($newStatus !== $order->order_status) {
                    $order->update(['order_status' => $newStatus]);
                    Log::info("Order #{$order->id} status updated to {$newStatus->value} via Webhook");
                }
            }
        }
    }
}
